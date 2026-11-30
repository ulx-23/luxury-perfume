<?php

namespace App\Controllers;

use App\Services\AuditService;
use App\Services\AuthService;

class AuthController extends BaseController
{
    private AuthService $auth;

    public function __construct()
    {
        $this->auth = new AuthService();
    }

    public function loginForm()
    {
        if ($u = current_user()) {
            return redirect()->to(base_url(is_staff_user() ? 'admin' : 'account'));
        }

        return view('auth/login', [
            'metaTitle' => 'Masuk Akun | ' . ($this->siteSettings['store_name'] ?? 'L\'ESSENCE'),
        ]);
    }

    public function loginSubmit()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[6]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $res = $this->auth->attemptLogin(
            (string) $this->request->getPost('email'),
            (string) $this->request->getPost('password')
        );

        if (! $res['success']) {
            // Redirect unverified customers straight to OTP verification after sending a fresh code
            if (! empty($res['requires_otp']) && ! empty($res['user'])) {
                $u = $res['user'];
                $this->auth->issueAndSendOtp(
                    (int) $u['id'],
                    (string) $u['email'],
                    (string) ($u['full_name'] ?? ''),
                    'register',
                    (string) $this->request->getIPAddress()
                );
                session()->set('pending_otp_register', [
                    'user_id'   => (int) $u['id'],
                    'email'     => (string) $u['email'],
                    'full_name' => (string) ($u['full_name'] ?? ''),
                ]);
                return redirect()->to(base_url('register/verify-otp'))->with('warning', $res['message']);
            }

            return redirect()->back()->withInput()->with('error', $res['message']);
        }

        $intended = session()->get('intended_url');
        session()->remove('intended_url');

        if ($intended && ! str_contains($intended, '/login')) {
            return redirect()->to($intended)->with('success', 'Selamat datang kembali, ' . $res['user']['full_name'] . '!');
        }

        $target = ($res['user']['role_name'] ?? 'customer') !== 'customer' ? 'admin' : 'account';
        return redirect()->to(base_url($target))->with('success', 'Selamat datang kembali, ' . $res['user']['full_name'] . '!');
    }

    // =========================================================================
    // REGISTRATION + GMAIL OTP VERIFICATION
    // =========================================================================
    public function registerForm()
    {
        if (current_user()) {
            return redirect()->to(base_url('account'));
        }

        return view('auth/register', [
            'metaTitle'    => 'Daftar Akun Pelanggan | ' . ($this->siteSettings['store_name'] ?? 'L\'ESSENCE'),
            'authMaxWidth' => '560px',
        ]);
    }

    public function registerSubmit()
    {
        $rules = [
            'full_name'        => 'required|min_length[3]|max_length[120]',
            'email'            => 'required|valid_email',
            'phone'            => 'required|min_length[9]|max_length[25]',
            'password'         => 'required|min_length[8]',
            'password_confirm' => 'required|matches[password]',
        ];

        $messages = [
            'password_confirm' => ['matches' => 'Konfirmasi password tidak cocok.'],
            'password'         => ['min_length' => 'Password minimal 8 karakter.'],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $res = $this->auth->registerCustomer([
            'full_name' => $this->request->getPost('full_name'),
            'email'     => $this->request->getPost('email'),
            'phone'     => $this->request->getPost('phone'),
            'password'  => $this->request->getPost('password'),
        ], (string) $this->request->getIPAddress());

        if (! $res['success']) {
            return redirect()->back()->withInput()->with('error', $res['message']);
        }

        session()->set('pending_otp_register', [
            'user_id'   => (int) $res['user_id'],
            'email'     => (string) $res['email'],
            'full_name' => trim((string) $this->request->getPost('full_name')),
        ]);

        return redirect()->to(base_url('register/verify-otp'))
            ->with('success', 'Kode OTP 6 digit telah dikirimkan ke email ' . $this->maskEmail((string) $res['email']) . '. Silakan cek kotak masuk (atau folder Spam) Gmail Anda.');
    }

    public function verifyRegisterOtpForm()
    {
        if (current_user()) {
            return redirect()->to(base_url('account'));
        }

        $pending = session()->get('pending_otp_register');
        if (! is_array($pending) || empty($pending['email'])) {
            return redirect()->to(base_url('register'))->with('warning', 'Silakan lengkapi formulir pendaftaran terlebih dahulu.');
        }

        return view('auth/verify_otp', [
            'metaTitle'   => 'Verifikasi Kode OTP Pendaftaran | ' . ($this->siteSettings['store_name'] ?? 'L\'ESSENCE'),
            'purpose'     => 'register',
            'email'       => $pending['email'],
            'maskedEmail' => $this->maskEmail($pending['email']),
            'verifyUrl'   => base_url('register/verify-otp'),
            'resendUrl'   => base_url('register/resend-otp'),
            'backUrl'     => base_url('register'),
            'backLabel'   => 'Ubah alamat email pendaftaran',
        ]);
    }

    public function verifyRegisterOtpSubmit()
    {
        $pending = session()->get('pending_otp_register');
        if (! is_array($pending) || empty($pending['email'])) {
            return redirect()->to(base_url('register'))->with('error', 'Sesi pendaftaran tidak ditemukan. Silakan daftar kembali.');
        }

        $otpCode = (string) $this->request->getPost('otp_code');
        $res     = $this->auth->verifyRegistrationOtp((string) $pending['email'], $otpCode);

        if (! $res['success']) {
            return redirect()->back()->with('error', $res['message']);
        }

        session()->remove('pending_otp_register');

        return redirect()->to(base_url('account'))
            ->with('success', 'Verifikasi OTP berhasil! Selamat datang di ' . ($this->siteSettings['store_name'] ?? 'L\'ESSENCE') . '.');
    }

    public function resendRegisterOtp()
    {
        $pending = session()->get('pending_otp_register');
        if (! is_array($pending) || empty($pending['email']) || empty($pending['user_id'])) {
            return redirect()->to(base_url('register'))->with('error', 'Sesi pendaftaran berakhir. Silakan ulangi pendaftaran.');
        }

        $res = $this->auth->issueAndSendOtp(
            (int) $pending['user_id'],
            (string) $pending['email'],
            (string) ($pending['full_name'] ?? ''),
            'register',
            (string) $this->request->getIPAddress(),
            false
        );

        if (! $res['success']) {
            return redirect()->back()->with('error', $res['message']);
        }

        return redirect()->back()->with('success', 'Kode OTP baru telah dikirimkan ke ' . $this->maskEmail((string) $pending['email']) . '.');
    }

    // =========================================================================
    // LOGOUT
    // =========================================================================
    public function logout()
    {
        $u = current_user();
        if ($u) {
            AuditService::log('logout', 'auth', 'Logout pengguna: ' . $u['email'], 'user', $u['id']);
        }
        session()->remove('auth_user');
        session()->regenerate(true);
        return redirect()->to(base_url('login'))->with('success', 'Anda telah berhasil keluar dari sesi.');
    }

    // =========================================================================
    // FORGOT PASSWORD + GMAIL OTP VERIFICATION + RESET PASSWORD
    // =========================================================================
    public function forgotPasswordForm()
    {
        return view('auth/forgot_password', [
            'metaTitle' => 'Lupa Password | ' . ($this->siteSettings['store_name'] ?? 'L\'ESSENCE'),
        ]);
    }

    public function forgotPasswordSubmit()
    {
        $email = strtolower(trim((string) $this->request->getPost('email')));
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()->withInput()->with('error', 'Masukkan alamat email yang valid.');
        }

        $res = $this->auth->requestPasswordResetOtp($email, (string) $this->request->getIPAddress(), true);
        if (! $res['success']) {
            return redirect()->back()->withInput()->with('error', $res['message']);
        }

        session()->set('pending_otp_reset', [
            'user_id' => (int) $res['user_id'],
            'email'   => (string) $res['email'],
        ]);

        return redirect()->to(base_url('forgot-password/verify-otp'))
            ->with('success', 'Kode OTP 6 digit pemulihan password telah dikirim ke ' . $this->maskEmail((string) $res['email']) . '.');
    }

    public function verifyResetOtpForm()
    {
        $pending = session()->get('pending_otp_reset');
        if (! is_array($pending) || empty($pending['email'])) {
            return redirect()->to(base_url('forgot-password'))->with('warning', 'Masukkan email terdaftar Anda terlebih dahulu untuk menerima kode OTP.');
        }

        return view('auth/verify_otp', [
            'metaTitle'   => 'Verifikasi Kode OTP Lupa Password | ' . ($this->siteSettings['store_name'] ?? 'L\'ESSENCE'),
            'purpose'     => 'reset_password',
            'email'       => $pending['email'],
            'maskedEmail' => $this->maskEmail($pending['email']),
            'verifyUrl'   => base_url('forgot-password/verify-otp'),
            'resendUrl'   => base_url('forgot-password/resend-otp'),
            'backUrl'     => base_url('forgot-password'),
            'backLabel'   => 'Gunakan alamat email lain',
        ]);
    }

    public function verifyResetOtpSubmit()
    {
        $pending = session()->get('pending_otp_reset');
        if (! is_array($pending) || empty($pending['email'])) {
            return redirect()->to(base_url('forgot-password'))->with('error', 'Sesi pemulihan password berakhir. Silakan minta kode OTP kembali.');
        }

        $otpCode = (string) $this->request->getPost('otp_code');
        $res     = $this->auth->verifyPasswordResetOtp((string) $pending['email'], $otpCode);

        if (! $res['success']) {
            return redirect()->back()->with('error', $res['message']);
        }

        session()->remove('pending_otp_reset');

        return redirect()->to(base_url('reset-password/' . $res['token']))
            ->with('success', 'Kode OTP terverifikasi! Silakan buat password baru Anda.');
    }

    public function resendResetOtp()
    {
        $pending = session()->get('pending_otp_reset');
        if (! is_array($pending) || empty($pending['email'])) {
            return redirect()->to(base_url('forgot-password'))->with('error', 'Sesi berakhir. Masukkan kembali email Anda.');
        }

        $res = $this->auth->requestPasswordResetOtp((string) $pending['email'], (string) $this->request->getIPAddress(), false);
        if (! $res['success']) {
            return redirect()->back()->with('error', $res['message']);
        }

        return redirect()->back()->with('success', 'Kode OTP pemulihan baru telah dikirim ke ' . $this->maskEmail((string) $pending['email']) . '.');
    }

    public function resetPasswordForm(string $token)
    {
        return view('auth/reset_password', [
            'metaTitle' => 'Atur Ulang Password | ' . ($this->siteSettings['store_name'] ?? 'L\'ESSENCE'),
            'token'     => $token,
        ]);
    }

    public function resetPasswordSubmit(string $token)
    {
        $rules = [
            'password'         => 'required|min_length[8]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', 'Password baru minimal 8 karakter dan konfirmasi harus sama.');
        }

        $res = $this->auth->resetPasswordWithToken($token, (string) $this->request->getPost('password'));
        if (! $res['success']) {
            return redirect()->to(base_url('forgot-password'))->with('error', $res['message']);
        }

        return redirect()->to(base_url('login'))->with('success', 'Password berhasil diperbarui! Silakan login dengan password baru Anda.');
    }

    private function maskEmail(string $email): string
    {
        $parts = explode('@', $email);
        if (count($parts) !== 2) {
            return $email;
        }
        [$local, $domain] = $parts;
        $len = strlen($local);
        if ($len <= 2) {
            return substr($local, 0, 1) . '***@' . $domain;
        }
        return substr($local, 0, 2) . str_repeat('*', min(5, $len - 2)) . '@' . $domain;
    }
}
