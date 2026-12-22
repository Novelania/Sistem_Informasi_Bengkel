<?php

namespace App\Controllers;

use App\Models\JasaServisModel;
use Throwable;

class JasaServis extends BaseController
{
    protected $jasaServisModel;

    public function __construct()
    {
        $this->jasaServisModel = new JasaServisModel();
    }

    public function index()
    {
        $data = [
            'title'       => 'Data Jasa Servis',
            'jasa_servis' => $this->jasaServisModel->orderBy('id_jasa', 'DESC')->findAll(),
        ];

        return view('jasa_servis/index', $data);
    }

    public function store()
    {
        try {
            $this->jasaServisModel->insert([
                'kode_jasa' => strtoupper(trim((string) $this->request->getPost('kode_jasa'))),
                'nama_jasa' => $this->request->getPost('nama_jasa'),
                'tarif'     => (float) $this->request->getPost('tarif'),
            ]);

            return redirect()->to('/jasa-servis')->with('success', 'Data jasa servis berhasil ditambahkan.');
        } catch (Throwable $e) {
            return redirect()->to('/jasa-servis')->with('error', 'Gagal menyimpan jasa servis. Pastikan kode jasa belum terdaftar dan tarif tidak negatif.');
        }
    }

    public function update($id)
    {
        try {
            $this->jasaServisModel->update($id, [
                'kode_jasa' => strtoupper(trim((string) $this->request->getPost('kode_jasa'))),
                'nama_jasa' => $this->request->getPost('nama_jasa'),
                'tarif'     => (float) $this->request->getPost('tarif'),
            ]);

            return redirect()->to('/jasa-servis')->with('success', 'Data jasa servis berhasil diperbarui.');
        } catch (Throwable $e) {
            return redirect()->to('/jasa-servis')->with('error', 'Gagal memperbarui jasa servis. Pastikan kode jasa tidak duplikat dan tarif tidak negatif.');
        }
    }

    public function delete($id)
    {
        try {
            $this->jasaServisModel->delete($id);
            return redirect()->to('/jasa-servis')->with('success', 'Data jasa servis berhasil dihapus.');
        } catch (Throwable $e) {
            return redirect()->to('/jasa-servis')->with('error', 'Jasa servis tidak dapat dihapus karena masih digunakan pada transaksi servis.');
        }
    }
}
