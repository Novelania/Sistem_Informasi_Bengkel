<?php

namespace App\Controllers;

use App\Models\TransaksiServisModel;
use Throwable;

class Pembayaran extends BaseController
{
    protected $transaksiModel;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiServisModel();
    }

    public function index()
    {
        $data = [
            'title'     => 'Pembayaran',
            'transaksi' => $this->transaksiModel->getTransaksiLengkap(),
        ];

        return view('pembayaran/index', $data);
    }

    public function bayar($id)
    {
        try {
            $nominalBayar = (float) $this->request->getPost('nominal_bayar');
            $transaksi    = $this->transaksiModel->find($id);

            if (! $transaksi) {
                return redirect()->to('/pembayaran')->with('error', 'Data transaksi tidak ditemukan.');
            }

            $totalBiaya = (float) $transaksi['total_biaya'];
            $updateData = [
                'nominal_bayar' => $nominalBayar,
            ];

            // Jika sudah lunas, otomatis tandai selesai
            if ($nominalBayar >= $totalBiaya && $totalBiaya > 0) {
                $updateData['status']      = 'Selesai';
                $updateData['tgl_selesai'] = $transaksi['tgl_selesai'] ?: date('Y-m-d H:i:s');
            }

            $this->transaksiModel->update($id, $updateData);

            return redirect()->to('/pembayaran')->with('success', 'Pembayaran berhasil dicatat.');
        } catch (Throwable $e) {
            return redirect()->to('/pembayaran')->with('error', 'Gagal memproses pembayaran.');
        }
    }
}
