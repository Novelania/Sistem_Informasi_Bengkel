<?php

namespace App\Controllers;

use App\Models\SparepartModel;
use Throwable;

class Sparepart extends BaseController
{
    protected $sparepartModel;

    public function __construct()
    {
        $this->sparepartModel = new SparepartModel();
    }

    public function index()
    {
        $data = [
            'title'     => 'Data Sparepart',
            'sparepart' => $this->sparepartModel->orderBy('id_sparepart', 'DESC')->findAll(),
        ];

        return view('sparepart/index', $data);
    }

    public function store()
    {
        try {
            $this->sparepartModel->insert([
                'kode_sparepart' => strtoupper(trim((string) $this->request->getPost('kode_sparepart'))),
                'nama_sparepart' => $this->request->getPost('nama_sparepart'),
                'harga_satuan'   => (float) $this->request->getPost('harga_satuan'),
                'stok'           => (int) $this->request->getPost('stok'),
            ]);

            return redirect()->to('/sparepart')->with('success', 'Data sparepart berhasil ditambahkan.');
        } catch (Throwable $e) {
            return redirect()->to('/sparepart')->with('error', 'Gagal menyimpan sparepart. Pastikan kode belum terdaftar serta harga dan stok tidak negatif.');
        }
    }

    public function update($id)
    {
        try {
            $this->sparepartModel->update($id, [
                'kode_sparepart' => strtoupper(trim((string) $this->request->getPost('kode_sparepart'))),
                'nama_sparepart' => $this->request->getPost('nama_sparepart'),
                'harga_satuan'   => (float) $this->request->getPost('harga_satuan'),
                'stok'           => (int) $this->request->getPost('stok'),
            ]);

            return redirect()->to('/sparepart')->with('success', 'Data sparepart berhasil diperbarui.');
        } catch (Throwable $e) {
            return redirect()->to('/sparepart')->with('error', 'Gagal memperbarui sparepart. Pastikan kode tidak duplikat serta harga dan stok tidak negatif.');
        }
    }

    public function delete($id)
    {
        try {
            $this->sparepartModel->delete($id);
            return redirect()->to('/sparepart')->with('success', 'Data sparepart berhasil dihapus.');
        } catch (Throwable $e) {
            return redirect()->to('/sparepart')->with('error', 'Sparepart tidak dapat dihapus karena masih tercatat pada detail transaksi servis.');
        }
    }
}
