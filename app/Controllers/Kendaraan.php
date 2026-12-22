<?php

namespace App\Controllers;

use App\Models\KendaraanModel;
use App\Models\PelangganModel;
use Throwable;

class Kendaraan extends BaseController
{
    protected $kendaraanModel;
    protected $pelangganModel;

    public function __construct()
    {
        $this->kendaraanModel = new KendaraanModel();
        $this->pelangganModel = new PelangganModel();
    }

    public function index()
    {
        $data = [
            'title'     => 'Data Kendaraan',
            'kendaraan' => $this->kendaraanModel->getKendaraanWithPelanggan(),
            'pelanggan' => $this->pelangganModel->orderBy('nama_pelanggan', 'ASC')->findAll(),
        ];

        return view('kendaraan/index', $data);
    }

    public function store()
    {
        try {
            $this->kendaraanModel->insert([
                'id_pelanggan'    => $this->request->getPost('id_pelanggan'),
                'plat_nomor'      => strtoupper(trim((string) $this->request->getPost('plat_nomor'))),
                'jenis_kendaraan' => $this->request->getPost('jenis_kendaraan'),
                'merek'           => $this->request->getPost('merek'),
                'tipe'            => $this->request->getPost('tipe'),
                'tahun'           => (int) $this->request->getPost('tahun'),
            ]);

            return redirect()->to('/kendaraan')->with('success', 'Data kendaraan berhasil ditambahkan.');
        } catch (Throwable $e) {
            return redirect()->to('/kendaraan')->with('error', 'Gagal menyimpan kendaraan. Pastikan plat nomor belum terdaftar dan tahun valid.');
        }
    }

    public function update($id)
    {
        try {
            $this->kendaraanModel->update($id, [
                'id_pelanggan'    => $this->request->getPost('id_pelanggan'),
                'plat_nomor'      => strtoupper(trim((string) $this->request->getPost('plat_nomor'))),
                'jenis_kendaraan' => $this->request->getPost('jenis_kendaraan'),
                'merek'           => $this->request->getPost('merek'),
                'tipe'            => $this->request->getPost('tipe'),
                'tahun'           => (int) $this->request->getPost('tahun'),
            ]);

            return redirect()->to('/kendaraan')->with('success', 'Data kendaraan berhasil diperbarui.');
        } catch (Throwable $e) {
            return redirect()->to('/kendaraan')->with('error', 'Gagal memperbarui kendaraan. Pastikan plat nomor tidak duplikat dan tahun valid.');
        }
    }

    public function delete($id)
    {
        try {
            $this->kendaraanModel->delete($id);
            return redirect()->to('/kendaraan')->with('success', 'Data kendaraan berhasil dihapus.');
        } catch (Throwable $e) {
            return redirect()->to('/kendaraan')->with('error', 'Kendaraan tidak dapat dihapus karena masih memiliki riwayat transaksi servis.');
        }
    }
}
