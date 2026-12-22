<?php

namespace App\Controllers;

use App\Models\MekanikModel;
use Throwable;

class Mekanik extends BaseController
{
    protected $mekanikModel;

    public function __construct()
    {
        $this->mekanikModel = new MekanikModel();
    }

    public function index()
    {
        $data = [
            'title'   => 'Data Mekanik',
            'mekanik' => $this->mekanikModel->orderBy('id_mekanik', 'DESC')->findAll(),
        ];

        return view('mekanik/index', $data);
    }

    public function store()
    {
        try {
            $this->mekanikModel->insert([
                'nama_mekanik'    => $this->request->getPost('nama_mekanik'),
                'keahlian'        => $this->request->getPost('keahlian'),
                'status_tersedia' => $this->request->getPost('status_tersedia') ?: 'Tersedia',
            ]);

            return redirect()->to('/mekanik')->with('success', 'Data mekanik berhasil ditambahkan.');
        } catch (Throwable $e) {
            return redirect()->to('/mekanik')->with('error', 'Gagal menyimpan data mekanik. Periksa kembali isian form.');
        }
    }

    public function update($id)
    {
        try {
            $this->mekanikModel->update($id, [
                'nama_mekanik'    => $this->request->getPost('nama_mekanik'),
                'keahlian'        => $this->request->getPost('keahlian'),
                'status_tersedia' => $this->request->getPost('status_tersedia'),
            ]);

            return redirect()->to('/mekanik')->with('success', 'Data mekanik berhasil diperbarui.');
        } catch (Throwable $e) {
            return redirect()->to('/mekanik')->with('error', 'Gagal memperbarui data mekanik.');
        }
    }

    public function delete($id)
    {
        try {
            $this->mekanikModel->delete($id);
            return redirect()->to('/mekanik')->with('success', 'Data mekanik berhasil dihapus.');
        } catch (Throwable $e) {
            return redirect()->to('/mekanik')->with('error', 'Mekanik tidak dapat dihapus karena masih tercatat di transaksi servis.');
        }
    }
}
