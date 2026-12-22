<?php

namespace App\Controllers;

use App\Models\TransaksiServisModel;

class Laporan extends BaseController
{
    protected $transaksiModel;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiServisModel();
    }

    public function index()
    {
        $transaksi = $this->transaksiModel->getTransaksiLengkap();

        $totalPendapatan = 0;
        $totalTagihan    = 0;
        $totalSelesai    = 0;

        foreach ($transaksi as $row) {
            $totalPendapatan += (float) $row['nominal_bayar'];
            $totalTagihan    += (float) $row['total_biaya'];
            if ($row['status'] === 'Selesai') {
                $totalSelesai++;
            }
        }

        $data = [
            'title'           => 'Laporan Servis & Pendapatan',
            'transaksi'       => $transaksi,
            'totalPendapatan' => $totalPendapatan,
            'totalTagihan'    => $totalTagihan,
            'totalTransaksi'  => count($transaksi),
            'totalSelesai'    => $totalSelesai,
        ];

        return view('laporan/index', $data);
    }
}
