<?php

namespace App\Controllers;

use App\Models\UserModel;

class Profil extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();
        $idUser    = session()->get('id_user');

        // Jika belum login, ambil user pertama sebagai fallback agar tetap bisa diakses saat demo
        $user = $idUser
            ? $userModel->find($idUser)
            : $userModel->orderBy('id_user', 'ASC')->first();

        if (! $user) {
            return redirect()->to('/dashboard')->with('error', 'Data user tidak ditemukan.');
        }

        return view('profil/index', [
            'title' => 'Profil Saya',
            'user'  => $user,
        ]);
    }

    public function update()
    {
        $userModel = new UserModel();
        $idUser    = (int) $this->request->getPost('id_user');
        $nama      = trim((string) $this->request->getPost('nama_lengkap'));
        $password  = (string) $this->request->getPost('password_baru');

        $updateData = [
            'nama_lengkap' => $nama,
        ];

        if ($password !== '') {
            $updateData['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $userModel->update($idUser, $updateData);

        if (session()->get('id_user') == $idUser) {
            session()->set('nama_lengkap', $nama);
        }

        return redirect()->to('/profil')->with('success', 'Profil berhasil diperbarui.');
    }
}
