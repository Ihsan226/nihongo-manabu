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
        if ($user === null || !password_verify($password, (string) $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }

        session()->set([
            'user_id'    => (int) $user['id'],
            'user_name'  => $user['nama'],
            'user_email' => $user['email'],
        ]);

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

        if ($nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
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

        session()->set([
            'user_id'    => (int) $userId,
            'user_name'  => $nama,
            'user_email' => $email,
        ]);

        return redirect()->to(site_url('/'))->with('success', 'Akun berhasil dibuat! Selamat belajar di Nihongo Manabu.');
    }

    public function logout(): RedirectResponse
    {
        session()->destroy();
        return redirect()->to(site_url('/'));
    }
}
