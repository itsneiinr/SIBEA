<?php

namespace App\Models;

use CodeIgniter\Model;

class LaporanModel extends Model
{
    protected $table = 'laporan_beasiswa';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'nama_mahasiswa', 'nim', 'prodi', 'nama_beasiswa',
        'penyelenggara', 'periode', 'foto', 'status',
        'surat_generated'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';
}
