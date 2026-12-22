<?php

namespace App\Models;

use CodeIgniter\Model;

class JasaServisModel extends Model
{
    protected $table            = 'jasa_servis';
    protected $primaryKey       = 'id_jasa';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'kode_jasa',
        'nama_jasa',
        'tarif',
    ];
    protected $useTimestamps    = false;
}
