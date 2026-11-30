<?php

namespace App\Services;

use App\Models\RoleModel;
use App\Models\UserModel;
use App\Models\UserOtpModel;

class AuthService
{
    private const OTP_EXPIRY_MINUTES  = 10;
    private const OTP_MAX_ATTEMPTS    = 5;
    private const OTP_RESEND_COOLDOWN = 45; // seconds

    private UserModel $users;
    private RoleModel $roles;
    private UserOtpModel $otps;

    public function __construct()
    {
        $this->users = new UserModel();
        $this->roles = new RoleModel();
        $this->otps  = new UserOtpModel();
    }

    /**
     * Step 1 of Customer Registration: Create/update unverified account & dispatch 6-digit OTP via Gmail SMTP.
     */
    public function registerCustomer(array $data, string $ipAddress = ''): array
    {
        $customerRole = $this->roles->where('name', 'customer')->first();
        $roleId       = (int) ($customerRole['id'] ?? 6);
        $email        = strtolower(trim((string) $data['email']));
        $fullName     = trim((string) $data['full_name']);
        $phone        = trim((string) ($data['phone'] ?? ''));

        $existing = $this->users->where('email', $email)->first();
        if ($existing) {
            if (! empty($existing['email_verified_at'])) {
                return ['success' => false, 'message' => 'Alamat email sudah terdaftar dan terverifikasi. Silakan login.'];
            }
            // Account exists from an earlier unverified attempt -> refresh profile & send new OTP
            $userId = (int) $existing['id'];
            $this->users->update($userId, [
                'full_name'     => $fullName,
                'phone'         => $phone,
                'password_hash' => password_hash((string) $data['password'], PASSWORD_DEFAULT),
                'is_active'     => 1,
            ]);
        } else {
            $verifyToken = bin2hex(random_bytes(24));
            $userId      = (int) $this->users->insert([
                'role_id'            => $roleId,
                'full_name'          => $fullName,
                'email'              => $email,
                'phone'              => $phone,
                'password_hash'      => password_hash((string) $data['password'], PASSWORD_DEFAULT),
                'verification_token' => $verifyToken,
                'email_verified_at'  => null,
                'is_active'          => 1,
            ]);

            if (! $userId) {
                return ['success' => false, 'message' => 'Gagal membuat akun pelanggan.'];
            }
        }

        AuditService::log('register_pending_otp', 'auth', 'Registrasi menunggu verifikasi OTP: ' . $email, 'user', $userId);

        $otpRes = $this->issueAndSendOtp($userId, $email, $fullName, 'register', $ipAddress, true);
        if (! $otpRes['success']) {
            return [
                'success' => false,
                'message' => $otpRes['message'] ?? 'Gagal mengirimkan email kode OTP. Pastikan alamat email aktif.',
            ];
        }

        return [
            'success' => true,
            'user_id' => $userId,
            'email'   => $email,
        ];
    }

    /**
     * Issue a fresh 6-digit numeric OTP, store bcrypt hash, and deliver via Gmail SMTP.
     */
    public function issueAndSendOtp(
        int $userId,
        string $email,
        string $fullName,
        string $purpose,
        string $ipAddress = '',
        bool $bypassCooldown = false
    ): array {
        $email = strtolower(trim($email));
        $now   = time();

        if (! $bypassCooldown) {
            $latest = $this->otps
                ->where('email', $email)
                ->where('purpose', $purpose)
                ->where('verified_at IS NULL', null, false)
                ->orderBy('id', 'DESC')
                ->first();

            if ($latest && ! empty($latest['created_at'])) {
                $elapsed = $now - strtotime($latest['created_at']);
                if ($elapsed < self::OTP_RESEND_COOLDOWN) {
                    $wait = self::OTP_RESEND_COOLDOWN - $elapsed;
                    return [
                        'success' => false,
                        'message' => "Mohon tunggu {$wait} detik sebelum meminta pengiriman ulang kode OTP.",
                    ];
                }
            }
        }

        // Invalidate previous unverified OTPs for this user & purpose
        $this->otps
            ->where('user_id', $userId)
            ->where('purpose', $purpose)
            ->where('verified_at IS NULL', null, false)
            ->delete();

        $otpCode = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expires = date('Y-m-d H:i:s', $now + (self::OTP_EXPIRY_MINUTES * 60));

        $otpId = $this->otps->insert([
            'user_id'     => $userId,
            'email'       => $email,
            'purpose'     => $purpose,
            'otp_hash'    => password_hash($otpCode, PASSWORD_DEFAULT),
            'attempts'    => 0,
            'expires_at'  => $expires,
            'verified_at' => null,
            'ip_address'  => $ipAddress !== '' ? substr($ipAddress, 0, 45) : null,
            'created_at'  => date('Y-m-d H:i:s', $now),
        ]);

        $mailRes = (new MailService())->sendOtpEmail($email, $fullName, $otpCode, $purpose);
        if (! $mailRes['success']) {
            if ($otpId) {
                $this->otps->delete((int) $otpId);
            }
            return [
                'success' => false,
                'message' => $mailRes['message'] ?? 'Gagal mengirim kode OTP ke email.',
            ];
        }

        AuditService::log('send_otp_' . $purpose, 'auth', "Kode OTP ({$purpose}) dikirim ke {$email}", 'user', $userId);

        return [
            'success'    => true,
            'expires_in' => self::OTP_EXPIRY_MINUTES * 60,
        ];
    }

    /**
     * Step 2 of Customer Registration: Validate 6-digit OTP, verify email, and log in customer.
     */
    public function verifyRegistrationOtp(string $email, string $otpCode): array
    {
        $check = $this->validateOtpRecord($email, $otpCode, 'register');
        if (! $check['success']) {
            return $check;
        }

        $userId = (int) $check['otp']['user_id'];
        $now    = date('Y-m-d H:i:s');

        $this->users->update($userId, [
            'email_verified_at'  => $now,
            'verification_token' => null,
        ]);

        AuditService::log('verify_register_otp', 'auth', 'Email berhasil diverifikasi dengan OTP: ' . $email, 'user', $userId);
        AuditService::notifyUser(
            $userId,
            'promo',
            'Selamat Datang di L\'ESSENCE — Haute Parfumerie',
            'Akun Anda telah terverifikasi! Gunakan kode voucher WELCOME15 untuk potongan 15% pada pesanan pertama Anda.',
            '/catalog'
        );

        $this->loginById($userId);

        return ['success' => true, 'user_id' => $userId];
    }

    /**
     * Step 1 of Forgot Password: Issue & email 6-digit OTP to registered user.
     */
    public function requestPasswordResetOtp(string $email, string $ipAddress = '', bool $bypassCooldown = false): array
    {
        $cleanEmail = strtolower(trim($email));
        $user       = $this->users->where('email', $cleanEmail)->first();

        if (! $user) {
            return ['success' => false, 'message' => 'Alamat email tidak terdaftar dalam sistem kami.'];
        }
        if ((int) ($user['is_active'] ?? 1) !== 1) {
            return ['success' => false, 'message' => 'Akun ini sedang dinonaktifkan. Silakan hubungi administrator.'];
        }

        $otpRes = $this->issueAndSendOtp(
            (int) $user['id'],
            $user['email'],
            (string) ($user['full_name'] ?? ''),
            'reset_password',
            $ipAddress,
            $bypassCooldown
        );

        if (! $otpRes['success']) {
            return $otpRes;
        }

        return [
            'success' => true,
            'user_id' => (int) $user['id'],
            'email'   => $user['email'],
        ];
    }

    /**
     * Step 2 of Forgot Password: Confirm 6-digit OTP & mint short-lived password reset token.
     */
    public function verifyPasswordResetOtp(string $email, string $otpCode): array
    {
        $check = $this->validateOtpRecord($email, $otpCode, 'reset_password');
        if (! $check['success']) {
            return $check;
        }

        $userId  = (int) $check['otp']['user_id'];
        $token   = bin2hex(random_bytes(24));
        $expires = date('Y-m-d H:i:s', strtotime('+15 minutes'));

        $this->users->update($userId, [
            'reset_token'      => $token,
            'reset_expires_at' => $expires,
        ]);

        AuditService::log('verify_reset_otp', 'auth', 'OTP lupa password terverifikasi untuk ' . $email, 'user', $userId);

        return [
            'success' => true,
            'token'   => $token,
        ];
    }

    private function validateOtpRecord(string $email, string $otpCode, string $purpose): array
    {
        $cleanEmail = strtolower(trim($email));
        $cleanCode  = preg_replace('/[^0-9]/', '', $otpCode) ?? '';

        if (strlen($cleanCode) !== 6) {
            return ['success' => false, 'message' => 'Masukkan 6 digit angka kode OTP dengan lengkap.'];
        }

        $otp = $this->otps
            ->where('email', $cleanEmail)
            ->where('purpose', $purpose)
            ->where('verified_at IS NULL', null, false)
            ->orderBy('id', 'DESC')
            ->first();

        if (! $otp) {
            return ['success' => false, 'message' => 'Kode OTP tidak ditemukan atau sudah digunakan. Silakan kirim ulang kode OTP.'];
        }

        if (strtotime($otp['expires_at']) < time()) {
            return ['success' => false, 'message' => 'Kode OTP telah kedaluwarsa (lebih dari 10 menit). Silakan klik Kirim Ulang OTP.'];
        }

        $attempts = (int) ($otp['attempts'] ?? 0);
        if ($attempts >= self::OTP_MAX_ATTEMPTS) {
            return ['success' => false, 'message' => 'Batas maksimum percobaan OTP terlampaui. Silakan klik Kirim Ulang Kode OTP baru.'];
        }

        if (! password_verify($cleanCode, $otp['otp_hash'])) {
            $newAttempts = $attempts + 1;
            $this->otps->update((int) $otp['id'], ['attempts' => $newAttempts]);
            $remaining = max(0, self::OTP_MAX_ATTEMPTS - $newAttempts);
            return [
                'success' => false,
                'message' => $remaining > 0
                    ? "Kode OTP tidak sesuai. Sisa kesempatan percobaan: {$remaining} kali."
                    : 'Kode OTP salah terlalu banyak. Silakan klik Kirim Ulang Kode OTP.',
            ];
        }

        $this->otps->update((int) $otp['id'], [
            'verified_at' => date('Y-m-d H:i:s'),
        ]);

        return ['success' => true, 'otp' => $otp];
    }

    public function attemptLogin(string $email, string $password): array
    {
        $user = $this->users->findByEmailWithRole($email);
        if (! $user || ! password_verify($password, $user['password_hash'])) {
            return ['success' => false, 'message' => 'Email atau password tidak sesuai.'];
        }

        if ((int) $user['is_active'] !== 1) {
            return ['success' => false, 'message' => 'Akun Anda sedang dinonaktifkan. Silakan hubungi administrator.'];
        }

        // Require email OTP verification for newly registered customers whose email_verified_at is null
        if (($user['role_name'] ?? '') === 'customer' && empty($user['email_verified_at'])) {
            return [
                'success'      => false,
                'requires_otp' => true,
                'user'         => $user,
                'message'      => 'Alamat email Anda belum diverifikasi. Kami telah mengirimkan kode OTP baru ke email Anda.',
            ];
        }

        $this->hydrateSession($user);

        $this->users->update((int) $user['id'], ['last_login_at' => date('Y-m-d H:i:s')]);
        AuditService::log('login', 'auth', 'Login berhasil: ' . $user['email'], 'user', $user['id']);

        if ($user['role_name'] === 'customer') {
            (new CartService())->mergeGuestCartToUser((int) $user['id']);
        }

        return ['success' => true, 'user' => session()->get('auth_user')];
    }

    public function loginById(int $userId): void
    {
        $user = $this->users->findWithRole($userId);
        if ($user) {
            $this->hydrateSession($user);
            if ($user['role_name'] === 'customer') {
                (new CartService())->mergeGuestCartToUser($userId);
            }
        }
    }

    public function refreshSessionUser(int $userId): void
    {
        $user = $this->users->findWithRole($userId);
        if ($user) {
            $this->hydrateSession($user, false);
        }
    }

    private function hydrateSession(array $user, bool $regenerate = true): void
    {
        if ($regenerate) {
            session()->regenerate();
        }
        $permissions = $this->roles->getPermissionsForRole((int) $user['role_id']);

        session()->set('auth_user', [
            'id'                => (int) $user['id'],
            'role_id'           => (int) $user['role_id'],
            'role_name'         => $user['role_name'],
            'role_display_name' => $user['role_display_name'],
            'full_name'         => $user['full_name'],
            'email'             => $user['email'],
            'phone'             => $user['phone'],
            'avatar'            => $user['avatar'],
            'permissions'       => $permissions,
        ]);
    }

    public function resetPasswordWithToken(string $token, string $newPassword): array
    {
        $user = $this->users->where('reset_token', $token)->first();
        if (! $user) {
            return ['success' => false, 'message' => 'Sesi atur ulang password tidak valid atau sudah digunakan.'];
        }

        if (empty($user['reset_expires_at']) || strtotime($user['reset_expires_at']) < time()) {
            return ['success' => false, 'message' => 'Sesi atur ulang password telah kedaluwarsa. Silakan minta kode OTP baru.'];
        }

        $this->users->update((int) $user['id'], [
            'password_hash'    => password_hash($newPassword, PASSWORD_DEFAULT),
            'reset_token'      => null,
            'reset_expires_at' => null,
            // If user verified ownership via email OTP, also mark email verified if not yet set
            'email_verified_at'=> $user['email_verified_at'] ?: date('Y-m-d H:i:s'),
        ]);

        AuditService::log('reset_password', 'auth', 'Password berhasil direset melalui verifikasi OTP untuk ' . $user['email'], 'user', $user['id']);

        return ['success' => true];
    }
}
