<?php

namespace App\Models;

use CodeIgniter\Model;

class MekanikModel extends Model
{
    protected $table            = 'mekanik';
    protected $primaryKey       = 'id_mekanik';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'nama_mekanik',
        'keahlian',
        'status_tersedia',
    ];
    protected $useTimestamps    = false;
}
