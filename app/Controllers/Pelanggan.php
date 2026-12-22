<?php

namespace App\Controllers;

use App\Models\PelangganModel;
use Throwable;

class Pelanggan extends BaseController
{
    protected $pelangganModel;

    public function __construct()
    {
        $this->pelangganModel = new PelangganModel();
    }

    public function index()
    {
        $data = [
            'title'     => 'Data Pelanggan',
            'pelanggan' => $this->pelangganModel->orderBy('id_pelanggan', 'DESC')->findAll(),
        ];

        return view('pelanggan/index', $data);
    }

    public function store()
    {
        $this->pelangganModel->insert([
            'nama_pelanggan' => $this->request->getPost('nama_pelanggan'),
            'no_telepon'     => $this->request->getPost('no_telepon'),
            'alamat'         => $this->request->getPost('alamat'),
        ]);

        return redirect()->to('/pelanggan')->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    public function update($id)
    {
        $this->pelangganModel->update($id, [
            'nama_pelanggan' => $this->request->getPost('nama_pelanggan'),
            'no_telepon'     => $this->request->getPost('no_telepon'),
            'alamat'         => $this->request->getPost('alamat'),
        ]);

        return redirect()->to('/pelanggan')->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function delete($id)
    {
        try {
            $this->pelangganModel->delete($id);
            return redirect()->to('/pelanggan')->with('success', 'Data pelanggan berhasil dihapus.');
        } catch (Throwable $e) {
            return redirect()->to('/pelanggan')->with('error', 'Pelanggan tidak dapat dihapus karena masih memiliki data kendaraan terkait.');
        }
    }
}
