<?php

namespace App\Models;

use CodeIgniter\Model;

class KendaraanModel extends Model
{
    protected $table            = 'kendaraan';
    protected $primaryKey       = 'id_kendaraan';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'id_pelanggan',
        'plat_nomor',
        'jenis_kendaraan',
        'merek',
        'tipe',
        'tahun',
    ];
    protected $useTimestamps    = false;

    public function getKendaraanWithPelanggan()
    {
        return $this->select('kendaraan.*, pelanggan.nama_pelanggan')
                    ->join('pelanggan', 'pelanggan.id_pelanggan = kendaraan.id_pelanggan')
                    ->orderBy('kendaraan.id_kendaraan', 'DESC')
                    ->findAll();
    }
}
