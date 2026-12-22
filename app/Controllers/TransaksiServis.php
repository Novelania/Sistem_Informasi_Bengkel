<?php

namespace App\Controllers;

use App\Models\KendaraanModel;
use App\Models\MekanikModel;
use App\Models\TransaksiServisModel;
use Throwable;

class TransaksiServis extends BaseController
{
    protected $transaksiModel;
    protected $kendaraanModel;
    protected $mekanikModel;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiServisModel();
        $this->kendaraanModel = new KendaraanModel();
        $this->mekanikModel   = new MekanikModel();
    }

    public function index()
    {
        $db    = \Config\Database::connect();
        $users = $db->table('users')->get()->getResultArray();

        // Generate no nota otomatis untuk placeholder/default form tambah
        $nextNoNota = 'SRV-' . date('Ymd') . '-' . str_pad((string) ($this->transaksiModel->countAll() + 1), 3, '0', STR_PAD_LEFT);

        $data = [
            'title'       => 'Transaksi Servis',
            'transaksi'   => $this->transaksiModel->getTransaksiLengkap(),
            'kendaraan'   => $this->kendaraanModel->getKendaraanWithPelanggan(),
            'mekanik'     => $this->mekanikModel->orderBy('nama_mekanik', 'ASC')->findAll(),
            'users'       => $users,
            'nextNoNota'  => $nextNoNota,
        ];

        return view('transaksi_servis/index', $data);
    }

    public function store()
    {
        try {
            $status     = $this->request->getPost('status') ?: 'Antre';
            $tglSelesai = $status === 'Selesai' ? date('Y-m-d H:i:s') : null;

            $this->transaksiModel->insert([
                'no_nota'       => strtoupper(trim((string) $this->request->getPost('no_nota'))),
                'id_kendaraan'  => $this->request->getPost('id_kendaraan'),
                'id_mekanik'    => $this->request->getPost('id_mekanik'),
                'id_user'       => $this->request->getPost('id_user'),
                'keluhan'       => $this->request->getPost('keluhan'),
                'status'        => $status,
                'total_biaya'   => (float) $this->request->getPost('total_biaya'),
                'nominal_bayar' => (float) $this->request->getPost('nominal_bayar'),
                'tgl_selesai'   => $tglSelesai,
            ]);

            return redirect()->to('/transaksi-servis')->with('success', 'Transaksi servis berhasil ditambahkan.');
        } catch (Throwable $e) {
            return redirect()->to('/transaksi-servis')->with('error', 'Gagal menyimpan transaksi. Pastikan no. nota unik dan data user/kendaraan/mekanik valid.');
        }
    }

    public function update($id)
    {
        try {
            $status     = $this->request->getPost('status');
            $existing   = $this->transaksiModel->find($id);
            $tglSelesai = $existing['tgl_selesai'] ?? null;

            if ($status === 'Selesai' && empty($tglSelesai)) {
                $tglSelesai = date('Y-m-d H:i:s');
            } elseif ($status !== 'Selesai') {
                $tglSelesai = null;
            }

            $this->transaksiModel->update($id, [
                'id_kendaraan'  => $this->request->getPost('id_kendaraan'),
                'id_mekanik'    => $this->request->getPost('id_mekanik'),
                'keluhan'       => $this->request->getPost('keluhan'),
                'status'        => $status,
                'total_biaya'   => (float) $this->request->getPost('total_biaya'),
                'nominal_bayar' => (float) $this->request->getPost('nominal_bayar'),
                'tgl_selesai'   => $tglSelesai,
            ]);

            return redirect()->to('/transaksi-servis')->with('success', 'Transaksi servis berhasil diperbarui.');
        } catch (Throwable $e) {
            return redirect()->to('/transaksi-servis')->with('error', 'Gagal memperbarui transaksi servis.');
        }
    }

    public function delete($id)
    {
        try {
            $this->transaksiModel->delete($id);
            return redirect()->to('/transaksi-servis')->with('success', 'Transaksi servis berhasil dihapus.');
        } catch (Throwable $e) {
            return redirect()->to('/transaksi-servis')->with('error', 'Gagal menghapus transaksi servis.');
        }
    }
}
