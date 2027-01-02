<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class AuthController extends BaseController
{
    public function loginForm(): string|RedirectResponse
    {
        if (session()->get('user_id')) {
            return redirect()->to(site_url('/'));
        }
        return view('auth/login');
    }

    public function login(): RedirectResponse
    {
        $email = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');

        $user = (new UserModel())->findByEmail($email);
        if ($user === null) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }

        if (empty($user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Akun ini terdaftar melalui Google. Silakan masuk dengan Google atau gunakan Lupa Password untuk membuat password.');
        }

        if (! password_verify($password, (string) $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }

        $this->setUserSession($user);

        return redirect()->to(site_url('/'))->with('success', 'Selamat datang kembali, ' . $user['nama'] . '!');
    }

    public function registerForm(): string|RedirectResponse
    {
        if (session()->get('user_id')) {
            return redirect()->to(site_url('/'));
        }
        return view('auth/register');
    }

    public function register(): RedirectResponse
    {
        $nama = trim((string) $this->request->getPost('nama'));
        $email = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');
        $targetJlpt = strtoupper((string) ($this->request->getPost('target_jlpt') ?? 'N5'));

        if ($nama === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
            return redirect()->back()->withInput()->with('error', 'Isi nama, email valid, dan password minimal 6 karakter.');
        }

        $model = new UserModel();
        if ($model->findByEmail($email) !== null) {
            return redirect()->back()->withInput()->with('error', 'Email sudah terdaftar. Silakan login.');
        }

        $validJlpt = in_array($targetJlpt, ['N5', 'N4', 'N3', 'N2', 'N1'], true) ? $targetJlpt : 'N5';
        $userId = $model->insert([
            'nama'                => $nama,
            'email'               => $email,
            'password_hash'       => password_hash($password, PASSWORD_DEFAULT),
            'target_jlpt'         => $validJlpt,
            'target_menit_harian' => 15,
            'total_xp'            => 0,
            'level_user'          => 1,
            'created_at'          => date('Y-m-d H:i:s'),
        ], true);

        $this->setUserSession([
            'id'     => (int) $userId,
            'nama'   => $nama,
            'email'  => $email,
            'avatar' => null,
        ]);

        return redirect()->to(site_url('/'))->with('success', 'Akun berhasil dibuat! Selamat belajar di Nihongo Step.');
    }

    public function googleRedirect(): RedirectResponse
    {
        if (session()->get('user_id')) {
            return redirect()->to(site_url('/'));
        }

        $config = $this->getGoogleOAuthConfig();
        if ($config['client_id'] === '' || $config['client_secret'] === '') {
            return redirect()->to(site_url('login'))
                ->with('error', 'Login dengan Google belum dikonfigurasi. Hubungi administrator atau gunakan login email.');
        }

        $state = bin2hex(random_bytes(24));
        session()->set('google_oauth_state', $state);

        $params = http_build_query([
            'client_id'     => $config['client_id'],
            'redirect_uri'  => $config['redirect_uri'],
            'response_type' => 'code',
            'scope'         => 'openid email profile',
            'state'         => $state,
            'prompt'        => 'select_account',
        ]);

        return redirect()->to('https://accounts.google.com/o/oauth2/v2/auth?' . $params);
    }

    public function googleCallback(): RedirectResponse
    {
        $oauthError = (string) $this->request->getGet('error');
        if ($oauthError !== '') {
            log_message('info', '[GoogleOAuth] Login dibatalkan/gagal: {err}', ['err' => $oauthError]);
            return redirect()->to(site_url('login'))
                ->with('error', 'Login dengan Google dibatalkan.');
        }

        $state = (string) $this->request->getGet('state');
        $expectedState = (string) session()->get('google_oauth_state');
        session()->remove('google_oauth_state');

        if ($state === '' || $expectedState === '' || ! hash_equals($expectedState, $state)) {
            return redirect()->to(site_url('login'))
                ->with('error', 'Sesi otentikasi Google tidak valid atau kedaluwarsa. Silakan coba lagi.');
        }

        $code = (string) $this->request->getGet('code');
        if ($code === '') {
            return redirect()->to(site_url('login'))
                ->with('error', 'Kode otentikasi Google tidak ditemukan.');
        }

        $config = $this->getGoogleOAuthConfig();
        if ($config['client_id'] === '' || $config['client_secret'] === '') {
            return redirect()->to(site_url('login'))
                ->with('error', 'Login dengan Google belum dikonfigurasi.');
        }

        $tokenRes = $this->curlRequest('https://oauth2.googleapis.com/token', 'POST', [
            'code'          => $code,
            'client_id'     => $config['client_id'],
            'client_secret' => $config['client_secret'],
            'redirect_uri'  => $config['redirect_uri'],
            'grant_type'    => 'authorization_code',
        ]);

        if (! $tokenRes['ok'] || empty($tokenRes['data']['access_token'])) {
            log_message('error', '[GoogleOAuth] Gagal menukar token: HTTP {code} - {msg}', [
                'code' => $tokenRes['http_code'],
                'msg'  => $tokenRes['error'],
            ]);
            return redirect()->to(site_url('login'))
                ->with('error', 'Gagal terhubung ke layanan Google. Silakan coba beberapa saat lagi.');
        }

        $accessToken = (string) $tokenRes['data']['access_token'];
        $userRes = $this->curlRequest('https://www.googleapis.com/oauth2/v3/userinfo', 'GET', null, [
            'Authorization: Bearer ' . $accessToken,
        ]);

        if (! $userRes['ok'] || empty($userRes['data']['email']) || empty($userRes['data']['sub'])) {
            log_message('error', '[GoogleOAuth] Gagal mengambil profil user: HTTP {code}', [
                'code' => $userRes['http_code'],
            ]);
            return redirect()->to(site_url('login'))
                ->with('error', 'Tidak dapat mengambil informasi akun Google Anda.');
        }

        $profile  = $userRes['data'];
        $googleId = trim((string) $profile['sub']);
        $email    = strtolower(trim((string) $profile['email']));
        $nama     = trim((string) ($profile['name'] ?? ''));
        $avatar   = trim((string) ($profile['picture'] ?? ''));

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->to(site_url('login'))
                ->with('error', 'Email akun Google tidak valid.');
        }

        $model = new UserModel();
        $user  = $model->findByGoogleId($googleId);
        if ($user === null) {
            $user = $model->findByEmail($email);
        }

        if ($user !== null) {
            $updates = [];
            if (empty($user['google_id'])) {
                $updates['google_id'] = $googleId;
            }
            if ($avatar !== '' && empty($user['avatar'])) {
                $updates['avatar'] = $avatar;
            }
            if ($updates !== []) {
                $model->update((int) $user['id'], $updates);
                $user = $model->find((int) $user['id']);
            }
        } else {
            $fallbackName = $nama !== '' ? $nama : explode('@', $email)[0];
            $userId = $model->insert([
                'nama'                => $fallbackName,
                'email'               => $email,
                'google_id'           => $googleId,
                'avatar'              => $avatar !== '' ? $avatar : null,
                'password_hash'       => null,
                'target_jlpt'         => 'N5',
                'target_menit_harian' => 15,
                'total_xp'            => 0,
                'level_user'          => 1,
                'created_at'          => date('Y-m-d H:i:s'),
            ], true);
            $user = $model->find((int) $userId);
        }

        if (! $user) {
            return redirect()->to(site_url('login'))
                ->with('error', 'Gagal memproses akun Anda. Silakan coba lagi.');
        }

        $this->setUserSession($user);

        return redirect()->to(site_url('/'))
            ->with('success', 'Selamat datang, ' . $user['nama'] . '!');
    }

    public function forgotPasswordForm(): string|RedirectResponse
    {
        if (session()->get('user_id')) {
            return redirect()->to(site_url('/'));
        }
        return view('auth/forgot_password');
    }

    public function forgotPasswordSubmit(): RedirectResponse
    {
        $email = strtolower(trim((string) $this->request->getPost('email')));
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()->withInput()->with('error', 'Masukkan alamat email yang valid.');
        }

        $genericMsg = 'Jika email terdaftar, tautan reset password telah dikirim. Periksa kotak masuk atau folder spam Anda.';
        $user = (new UserModel())->findByEmail($email);

        if ($user !== null) {
            $rawToken    = bin2hex(random_bytes(32));
            $hashedToken = hash('sha256', $rawToken);
            $now         = date('Y-m-d H:i:s');
            $expiresAt   = date('Y-m-d H:i:s', time() + 3600);

            $db = \Config\Database::connect();
            $db->table('password_resets')->where('email', $email)->delete();
            $db->table('password_resets')->insert([
                'email'      => $email,
                'token'      => $hashedToken,
                'expires_at' => $expiresAt,
                'created_at' => $now,
            ]);

            $resetUrl = site_url('reset-password') . '?token=' . urlencode($rawToken) . '&email=' . urlencode($email);
            log_message('info', '[PasswordReset] Tautan reset untuk {email}: {url}', [
                'email' => $email,
                'url'   => $resetUrl,
            ]);

            $this->sendResetEmail($email, (string) ($user['nama'] ?? 'Pembelajar'), $resetUrl);

            if (ENVIRONMENT === 'development') {
                return redirect()->to(site_url('forgot-password'))
                    ->with('success', $genericMsg)
                    ->with('dev_reset_link', $resetUrl);
            }
        }

        return redirect()->to(site_url('forgot-password'))->with('success', $genericMsg);
    }

    public function resetPasswordForm(): string|RedirectResponse
    {
        if (session()->get('user_id')) {
            return redirect()->to(site_url('/'));
        }

        $token = trim((string) $this->request->getGet('token'));
        $email = strtolower(trim((string) $this->request->getGet('email')));
        $valid = $this->findValidResetRecord($email, $token) !== null;

        return view('auth/reset_password', [
            'token' => $token,
            'email' => $email,
            'valid' => $valid,
        ]);
    }

    public function resetPasswordSubmit(): RedirectResponse
    {
        $token           = trim((string) $this->request->getPost('token'));
        $email           = strtolower(trim((string) $this->request->getPost('email')));
        $password        = (string) $this->request->getPost('password');
        $passwordConfirm = (string) $this->request->getPost('password_confirm');

        if (! filter_var($email, FILTER_VALIDATE_EMAIL) || $token === '') {
            return redirect()->to(site_url('forgot-password'))
                ->with('error', 'Tautan reset password tidak valid.');
        }

        if (strlen($password) < 6) {
            return redirect()->back()->withInput()
                ->with('error', 'Password baru minimal harus 6 karakter.');
        }

        if ($password !== $passwordConfirm) {
            return redirect()->back()->withInput()
                ->with('error', 'Konfirmasi password tidak cocok.');
        }

        $record = $this->findValidResetRecord($email, $token);
        if ($record === null) {
            return redirect()->to(site_url('forgot-password'))
                ->with('error', 'Tautan reset password tidak valid atau sudah kedaluwarsa. Silakan ajukan ulang.');
        }

        $model = new UserModel();
        $user  = $model->findByEmail($email);
        if ($user === null) {
            return redirect()->to(site_url('forgot-password'))
                ->with('error', 'Akun tidak ditemukan.');
        }

        $model->update((int) $user['id'], [
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        ]);

        $db = \Config\Database::connect();
        $db->table('password_resets')->where('email', $email)->delete();

        return redirect()->to(site_url('login'))
            ->with('success', 'Password berhasil diperbarui. Silakan masuk dengan password baru Anda.');
    }

    public function logout(): RedirectResponse
    {
        session()->destroy();
        return redirect()->to(site_url('/'));
    }

    private function setUserSession(array $user): void
    {
        session()->set([
            'user_id'     => (int) $user['id'],
            'user_name'   => (string) ($user['nama'] ?? ''),
            'user_email'  => (string) ($user['email'] ?? ''),
            'user_avatar' => $user['avatar'] ?? null,
        ]);
    }

    private function getGoogleOAuthConfig(): array
    {
        $trimEnv = static fn (string $key): string => trim((string) env($key, ''), " \t\n\r\0\x0B\"'");
        $redirectUri = $trimEnv('GOOGLE_REDIRECT_URI');
        if ($redirectUri === '') {
            $redirectUri = site_url('auth/google/callback');
        }

        return [
            'client_id'     => $trimEnv('GOOGLE_CLIENT_ID'),
            'client_secret' => $trimEnv('GOOGLE_CLIENT_SECRET'),
            'redirect_uri'  => $redirectUri,
        ];
    }

    private function findValidResetRecord(string $email, string $rawToken): ?array
    {
        if (! filter_var($email, FILTER_VALIDATE_EMAIL) || $rawToken === '') {
            return null;
        }

        $db = \Config\Database::connect();
        $row = $db->table('password_resets')
            ->where('email', $email)
            ->where('token', hash('sha256', $rawToken))
            ->where('expires_at >=', date('Y-m-d H:i:s'))
            ->get()
            ->getRowArray();

        return $row ?: null;
    }

    private function sendResetEmail(string $toEmail, string $nama, string $resetUrl): void
    {
        $emailConfig = config('Email');
        if (empty($emailConfig->SMTPHost) && empty($emailConfig->fromEmail)) {
            return;
        }

        try {
            $mailer = \Config\Services::email();
            $fromEmail = ! empty($emailConfig->fromEmail) ? $emailConfig->fromEmail : ($emailConfig->SMTPUser ?: 'noreply@nihongostep.local');
            $fromName  = ! empty($emailConfig->fromName) ? $emailConfig->fromName : 'Nihongo Step';

            $mailer->setFrom($fromEmail, $fromName);
            $mailer->setTo($toEmail);
            $mailer->setSubject('Reset Password Akun Nihongo Step');
            $mailer->setMailType('html');

            $safeName = esc($nama);
            $safeUrl  = esc($resetUrl);
            $body = "<p>Halo <strong>{$safeName}</strong>,</p>"
                . "<p>Kami menerima permintaan untuk mengatur ulang password akun Nihongo Step Anda.</p>"
                . "<p><a href=\"{$safeUrl}\" style=\"display:inline-block;padding:10px 18px;background:#b91c1c;color:#ffffff;text-decoration:none;border-radius:8px;font-weight:bold;\">Atur Ulang Password</a></p>"
                . "<p>Atau salin tautan berikut ke browser Anda:<br><a href=\"{$safeUrl}\">{$safeUrl}</a></p>"
                . "<p>Tautan ini berlaku selama <strong>60 menit</strong>. Abaikan email ini jika Anda tidak merasa mengajukan reset password.</p>";

            $mailer->setMessage($body);
            if (! $mailer->send(false)) {
                log_message('warning', '[PasswordReset] Email gagal dikirim ke {email}', ['email' => $toEmail]);
            }
        } catch (\Throwable $e) {
            log_message('warning', '[PasswordReset] Exception saat kirim email: {msg}', ['msg' => $e->getMessage()]);
        }
    }

    private function curlRequest(string $url, string $method = 'GET', ?array $postFields = null, array $headers = []): array
    {
        $ch = curl_init($url);
        if ($ch === false) {
            return ['ok' => false, 'http_code' => 0, 'data' => [], 'error' => 'curl_init failed'];
        }

        $options = [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 8,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_HTTPHEADER     => $headers,
        ];

        if ($method === 'POST') {
            $options[CURLOPT_POST] = true;
            $options[CURLOPT_POSTFIELDS] = http_build_query($postFields ?? []);
        }

        $cainfo = ini_get('curl.cainfo');
        $xamppCert = 'C:\\xampp\\php\\extras\\ssl\\cacert.pem';
        if (is_string($cainfo) && $cainfo !== '' && is_file($cainfo)) {
            $options[CURLOPT_CAINFO] = $cainfo;
            $options[CURLOPT_SSL_VERIFYPEER] = true;
        } elseif (is_file($xamppCert)) {
            $options[CURLOPT_CAINFO] = $xamppCert;
            $options[CURLOPT_SSL_VERIFYPEER] = true;
        } elseif (ENVIRONMENT === 'development') {
            $options[CURLOPT_SSL_VERIFYPEER] = false;
            $options[CURLOPT_SSL_VERIFYHOST] = 0;
        } else {
            $options[CURLOPT_SSL_VERIFYPEER] = true;
        }

        curl_setopt_array($ch, $options);
        $raw      = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err      = curl_error($ch);
        curl_close($ch);

        if ($raw === false || $err !== '') {
            return ['ok' => false, 'http_code' => $httpCode, 'data' => [], 'error' => $err ?: 'cURL error'];
        }

        $decoded = json_decode((string) $raw, true);
        return [
            'ok'        => $httpCode >= 200 && $httpCode < 300 && is_array($decoded),
            'http_code' => $httpCode,
            'data'      => is_array($decoded) ? $decoded : [],
            'error'     => $httpCode >= 400 ? ('HTTP ' . $httpCode) : '',
        ];
    }
}
