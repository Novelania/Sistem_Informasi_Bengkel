<?php

namespace App\Models;

use CodeIgniter\Model;

class TransaksiServisModel extends Model
{
    protected $table            = 'transaksi_servis';
    protected $primaryKey       = 'id_transaksi';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'no_nota',
        'id_kendaraan',
        'id_mekanik',
        'id_user',
        'keluhan',
        'status',
        'total_biaya',
        'nominal_bayar',
        'tgl_selesai',
    ];
    protected $useTimestamps    = false;

    public function getTransaksiLengkap()
    {
        return $this->select('transaksi_servis.*, kendaraan.plat_nomor, kendaraan.merek, kendaraan.tipe, kendaraan.jenis_kendaraan, pelanggan.nama_pelanggan, mekanik.nama_mekanik')
                    ->join('kendaraan', 'kendaraan.id_kendaraan = transaksi_servis.id_kendaraan')
                    ->join('pelanggan', 'pelanggan.id_pelanggan = kendaraan.id_pelanggan')
                    ->join('mekanik', 'mekanik.id_mekanik = transaksi_servis.id_mekanik')
                    ->orderBy('transaksi_servis.id_transaksi', 'DESC')
                    ->findAll();
    }
}
