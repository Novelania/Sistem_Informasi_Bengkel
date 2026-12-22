<?php

namespace App\Models;

use CodeIgniter\Model;

class PelangganModel extends Model
{
    protected $table            = 'pelanggan';
    protected $primaryKey       = 'id_pelanggan';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['nama_pelanggan', 'no_telepon', 'alamat'];

    // Tidak perlu $useTimestamps = true karena di PostgreSQL sudah ada DEFAULT CURRENT_TIMESTAMP
    protected $useTimestamps    = false;
}
