<?php

namespace App\Models;

use CodeIgniter\Model;

class SparepartModel extends Model
{
    protected $table            = 'sparepart';
    protected $primaryKey       = 'id_sparepart';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'kode_sparepart',
        'nama_sparepart',
        'harga_satuan',
        'stok',
    ];
    protected $useTimestamps    = false;
}
