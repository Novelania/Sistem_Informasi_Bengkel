<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/login');
    }

    public function attemptLogin()
    {
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        $userModel = new UserModel();
        $user      = $userModel->where('username', $username)->first();

        if (! $user) {
            return redirect()->back()->withInput()->with('error', 'Username tidak ditemukan.');
        }

        if (! $user['is_active'] || $user['is_active'] === 'f') {
            return redirect()->back()->withInput()->with('error', 'Akun ini sedang nonaktif.');
        }

        // Cek password (mendukung hash PHP maupun teks biasa jika data awal di-insert manual)
        $isValid = password_verify($password, $user['password_hash']) || $password === $user['password_hash'];

        if (! $isValid) {
            return redirect()->back()->withInput()->with('error', 'Password salah.');
        }

        session()->set([
            'isLoggedIn'   => true,
            'id_user'      => $user['id_user'],
            'username'     => $user['username'],
            'nama_lengkap' => $user['nama_lengkap'],
            'role'         => $user['role'],
        ]);

        return redirect()->to('/dashboard');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda berhasil keluar.');
    }
}
