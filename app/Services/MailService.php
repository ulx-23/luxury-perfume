<?php

namespace App\Services;

class MailService
{
    private SettingService $settings;

    public function __construct()
    {
        $this->settings = new SettingService();
    }

    /**
     * Send a 6-digit OTP Verification Email (Registration or Password Recovery) via Gmail SMTP.
     */
    public function sendOtpEmail(string $toEmail, string $toName, string $otpCode, string $purpose = 'register'): array
    {
        $storeName = (string) ($this->settings->get('store_name', 'L\'ESSENCE'));
        $tagline   = (string) ($this->settings->get('store_tagline', 'HAUTE PARFUMERIE'));

        $isRegister = ($purpose === 'register');
        $subject    = $isRegister
            ? "[{$storeName}] Kode OTP Verifikasi Pendaftaran: {$otpCode}"
            : "[{$storeName}] Kode OTP Pemulihan Password: {$otpCode}";

        $heading = $isRegister
            ? 'Verifikasi Pendaftaran Akun'
            : 'Pemulihan Akses Password';

        $intro = $isRegister
            ? 'Terima kasih telah mendaftar di <strong>' . esc($storeName . ' — ' . $tagline) . '</strong>. Masukkan 6 digit kode OTP di bawah ini pada halaman verifikasi untuk mengaktifkan akun Anda:'
            : 'Kami menerima permintaan pengaturan ulang password untuk akun <strong>' . esc($storeName) . '</strong> Anda. Masukkan 6 digit kode OTP berikut untuk melanjutkan pembuatan password baru:';

        $safeName = esc($toName !== '' ? $toName : 'Pelanggan Terhormat');
        $safeOtp  = esc($otpCode);
        $year     = date('Y');

        $htmlBody = <<<HTML
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{$heading}</title>
</head>
<body style="margin:0;padding:32px 16px;background-color:#F8F6F2;font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;color:#151515;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:560px;margin:0 auto;background-color:#FFFFFF;border:1px solid #E7E2DA;border-top:4px solid #C6A36B;">
        <tr>
            <td style="padding:32px 36px 20px;text-align:center;border-bottom:1px solid #EFECE6;background-color:#151515;">
                <div style="font-family:Georgia,'Times New Roman',serif;font-size:24px;font-weight:bold;letter-spacing:4px;color:#F8F6F2;">{$storeName}</div>
                <div style="font-size:10px;letter-spacing:3px;color:#C6A36B;margin-top:6px;text-transform:uppercase;">{$tagline}</div>
            </td>
        </tr>
        <tr>
            <td style="padding:36px;">
                <div style="font-size:11px;font-weight:bold;letter-spacing:2px;text-transform:uppercase;color:#C6A36B;margin-bottom:8px;">KEAMANAN AKUN</div>
                <h1 style="font-family:Georgia,'Times New Roman',serif;font-size:24px;margin:0 0 16px;color:#151515;">{$heading}</h1>
                <p style="font-size:14px;line-height:1.7;color:#3A3733;margin:0 0 12px;">Halo, <strong>{$safeName}</strong>,</p>
                <p style="font-size:14px;line-height:1.7;color:#3A3733;margin:0 0 24px;">{$intro}</p>

                <div style="background-color:#FAF8F4;border:1px solid #E2DAD0;padding:22px 16px;text-align:center;margin:0 0 24px;">
                    <div style="font-size:11px;text-transform:uppercase;letter-spacing:2px;color:#77736E;margin-bottom:8px;">Kode Verifikasi OTP Anda</div>
                    <div style="font-family:'Courier New',Courier,monospace;font-size:34px;font-weight:bold;letter-spacing:10px;color:#151515;">{$safeOtp}</div>
                </div>

                <p style="font-size:13px;line-height:1.6;color:#77736E;margin:0 0 8px;">
                    &bull; Kode OTP ini hanya berlaku selama <strong>10 menit</strong> dan bersifat rahasia.
                </p>
                <p style="font-size:13px;line-height:1.6;color:#77736E;margin:0;">
                    &bull; Jangan pernah membagikan kode ini kepada siapa pun termasuk pihak yang mengatasnamakan staf kami. Jika Anda tidak merasa melakukan permintaan ini, abaikan email ini.
                </p>
            </td>
        </tr>
        <tr>
            <td style="padding:20px 36px;background-color:#FAF8F4;border-top:1px solid #EFECE6;text-align:center;font-size:12px;color:#8A847C;">
                &copy; {$year} {$storeName} &mdash; {$tagline}. Seluruh hak cipta dilindungi.
            </td>
        </tr>
    </table>
</body>
</html>
HTML;

        return $this->sendHtmlMail($toEmail, $toName, $subject, $htmlBody);
    }

    /**
     * Deliver HTML Email via Configured Gmail SMTP (CI4 Email + Direct TLS 1.2/1.3 SMTP Socket).
     */
    public function sendHtmlMail(string $toEmail, string $toName, string $subject, string $htmlBody): array
    {
        $host     = trim((string) ($this->settings->get('smtp_host') ?: env('email.SMTPHost', 'smtp.gmail.com')));
        $user     = trim((string) ($this->settings->get('smtp_user') ?: env('email.SMTPUser', '')));
        $rawPass  = $this->settings->getSecret('smtp_pass', 'email.SMTPPass');
        // Strip spaces from 16-char Gmail App Passwords (e.g. "xxxx xxxx xxxx xxxx")
        $pass     = preg_replace('/\s+/', '', $rawPass) ?? '';
        $port     = (int) ($this->settings->get('smtp_port') ?: env('email.SMTPPort', 587));
        $crypto   = strtolower(trim((string) ($this->settings->get('smtp_crypto') ?: env('email.SMTPCrypto', 'tls'))));
        $fromMail = trim((string) ($this->settings->get('smtp_from_email') ?: env('email.fromEmail', $user)));
        $fromName = trim((string) ($this->settings->get('smtp_from_name') ?: env('email.fromName', $this->settings->get('store_name', 'L\'ESSENCE Haute Parfumerie'))));

        if ($host === '' || $user === '' || $pass === '') {
            log_message('error', 'MailService: Kredensial SMTP belum dikonfigurasi.');
            return ['success' => false, 'message' => 'Layanan email SMTP belum dikonfigurasi.'];
        }

        // Direct RFC-5321 TLS 1.2/1.3 SMTP Transport (Handles Gmail STARTTLS 587 & SSL 465 reliably on Windows & Linux)
        $res = $this->sendSmtpSocket($host, $port, $crypto, $user, $pass, $fromMail ?: $user, $fromName, $toEmail, $toName, $subject, $htmlBody);
        if ($res['success']) {
            return $res;
        }

        // Automatic fallback to implicit SSL port 465 if port 587 STARTTLS is blocked by ISP/firewall
        if ($port === 587) {
            $fallback = $this->sendSmtpSocket($host, 465, 'ssl', $user, $pass, $fromMail ?: $user, $fromName, $toEmail, $toName, $subject, $htmlBody);
            if ($fallback['success']) {
                return $fallback;
            }
        }

        log_message('error', 'MailService SMTP Error: ' . ($res['error'] ?? 'Unknown error'));
        return [
            'success' => false,
            'message' => 'Gagal mengirim email kode OTP melalui server SMTP. Silakan periksa koneksi internet atau coba beberapa saat lagi.',
            'error'   => $res['error'] ?? '',
        ];
    }

    private function sendSmtpSocket(
        string $host,
        int $port,
        string $crypto,
        string $user,
        string $pass,
        string $fromEmail,
        string $fromName,
        string $toEmail,
        string $toName,
        string $subject,
        string $htmlBody
    ): array {
        $caCandidates = [
            ini_get('openssl.cafile'),
            ini_get('curl.cainfo'),
            'D:/laragon/etc/ssl/cacert.pem',
            'D:/laragon/bin/php/php-8.1.10-Win32-vs16-x64/extras/ssl/cacert.pem',
        ];
        $caFile = '';
        foreach ($caCandidates as $cand) {
            if ($cand && is_file((string) $cand)) {
                $caFile = (string) $cand;
                break;
            }
        }

        $sslOptions = [
            'peer_name'         => $host,
            'SNI_enabled'       => true,
            'verify_peer'       => $caFile !== '',
            'verify_peer_name'  => $caFile !== '',
            'allow_self_signed' => $caFile === '',
        ];
        if ($caFile !== '') {
            $sslOptions['cafile'] = $caFile;
        }

        $context   = stream_context_create(['ssl' => $sslOptions]);
        $transport = ($crypto === 'ssl' || $port === 465) ? ('ssl://' . $host . ':' . $port) : ('tcp://' . $host . ':' . $port);

        $errno = 0;
        $errstr = '';
        $fp = @stream_socket_client($transport, $errno, $errstr, 15, STREAM_CLIENT_CONNECT, $context);
        if (! is_resource($fp)) {
            return ['success' => false, 'error' => "Connect failed ({$errno}): {$errstr}"];
        }

        stream_set_timeout($fp, 15);

        $greeting = $this->readSmtpResponse($fp);
        if (! str_starts_with($greeting, '220')) {
            fclose($fp);
            return ['success' => false, 'error' => 'Greeting error: ' . $greeting];
        }

        $ehloHost = 'lessence.local';
        $ehloResp = $this->sendCmd($fp, "EHLO {$ehloHost}");
        if (! str_starts_with($ehloResp, '250')) {
            fclose($fp);
            return ['success' => false, 'error' => 'EHLO error: ' . $ehloResp];
        }

        if ($crypto === 'tls' && $port !== 465) {
            $tlsResp = $this->sendCmd($fp, 'STARTTLS');
            if (! str_starts_with($tlsResp, '220')) {
                fclose($fp);
                return ['success' => false, 'error' => 'STARTTLS error: ' . $tlsResp];
            }
            $cryptoMethod = STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT;
            if (defined('STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT')) {
                $cryptoMethod |= STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT;
            }
            if (! @stream_socket_enable_crypto($fp, true, $cryptoMethod)) {
                fclose($fp);
                return ['success' => false, 'error' => 'Failed to enable TLS 1.2/1.3 encryption'];
            }
            $ehlo2 = $this->sendCmd($fp, "EHLO {$ehloHost}");
            if (! str_starts_with($ehlo2, '250')) {
                fclose($fp);
                return ['success' => false, 'error' => 'Post-TLS EHLO error: ' . $ehlo2];
            }
        }

        $authResp = $this->sendCmd($fp, 'AUTH LOGIN');
        if (! str_starts_with($authResp, '334')) {
            fclose($fp);
            return ['success' => false, 'error' => 'AUTH LOGIN rejected: ' . $authResp];
        }

        $uResp = $this->sendCmd($fp, base64_encode($user));
        if (! str_starts_with($uResp, '334')) {
            fclose($fp);
            return ['success' => false, 'error' => 'SMTP username rejected: ' . $uResp];
        }

        $pResp = $this->sendCmd($fp, base64_encode($pass));
        if (! str_starts_with($pResp, '235')) {
            fclose($fp);
            return ['success' => false, 'error' => 'SMTP authentication failed: ' . $pResp];
        }

        $mailFrom = $this->sendCmd($fp, "MAIL FROM:<{$fromEmail}>");
        if (! str_starts_with($mailFrom, '250')) {
            fclose($fp);
            return ['success' => false, 'error' => 'MAIL FROM error: ' . $mailFrom];
        }

        $rcptTo = $this->sendCmd($fp, "RCPT TO:<{$toEmail}>");
        if (! str_starts_with($rcptTo, '250') && ! str_starts_with($rcptTo, '251')) {
            fclose($fp);
            return ['success' => false, 'error' => 'RCPT TO error: ' . $rcptTo];
        }

        $dataResp = $this->sendCmd($fp, 'DATA');
        if (! str_starts_with($dataResp, '354')) {
            fclose($fp);
            return ['success' => false, 'error' => 'DATA error: ' . $dataResp];
        }

        $encodedFromName = '=?UTF-8?B?' . base64_encode($fromName) . '?=';
        $encodedSubject  = '=?UTF-8?B?' . base64_encode($subject) . '?=';
        $toHeader        = $toName !== '' ? ('=?UTF-8?B?' . base64_encode($toName) . "?= <{$toEmail}>") : "<{$toEmail}>";
        $msgId           = '<' . bin2hex(random_bytes(12)) . '@lessence.parfumerie>';

        $headers = [
            'Date: ' . date('r'),
            "From: {$encodedFromName} <{$fromEmail}>",
            "To: {$toHeader}",
            "Subject: {$encodedSubject}",
            "Message-ID: {$msgId}",
            'MIME-Version: 1.0',
            'Content-Type: text/html; charset=UTF-8',
            'Content-Transfer-Encoding: base64',
        ];

        $normalizedBody = chunk_split(base64_encode($htmlBody), 76, "\r\n");
        $payload        = implode("\r\n", $headers) . "\r\n\r\n" . $normalizedBody . "\r\n.";

        $sendResp = $this->sendCmd($fp, $payload);
        $this->sendCmd($fp, 'QUIT');
        fclose($fp);

        if (! str_starts_with($sendResp, '250')) {
            return ['success' => false, 'error' => 'Message body rejected: ' . $sendResp];
        }

        return ['success' => true, 'message' => 'Email OTP berhasil dikirim.'];
    }

    private function sendCmd($fp, string $cmd): string
    {
        fwrite($fp, $cmd . "\r\n");
        return $this->readSmtpResponse($fp);
    }

    private function readSmtpResponse($fp): string
    {
        $out = '';
        while (! feof($fp)) {
            $line = fgets($fp, 515);
            if ($line === false) {
                break;
            }
            $out .= $line;
            if (isset($line[3]) && $line[3] === ' ') {
                break;
            }
        }
        return trim($out);
    }
}
