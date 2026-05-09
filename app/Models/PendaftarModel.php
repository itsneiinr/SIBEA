<?php

namespace App\Models;

use CodeIgniter\Model;

class PendaftarModel extends Model
{
    protected $table = 'pendaftar';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'nama',
        'nim',
        'prodi',
        'beasiswa',
        'created_at'
    ];
}
