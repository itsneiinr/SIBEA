<?php

namespace App\Models;

use CodeIgniter\Model;

class MahasiswaModel extends Model
{
    protected $table = 'mahasiswa';
    protected $primaryKey = 'id_mahasiswa';
    protected $allowedFields = [
        'nama_mahasiswa',
        'nim',
        'password',
        'prodi',
        'tahun_masuk',
        'created_at'
    ];

    public function getByNIM($nim)
    {
        return $this->where('nim', $nim)->first();
    }
}
