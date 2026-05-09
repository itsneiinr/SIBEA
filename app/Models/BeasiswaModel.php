<?php

namespace App\Models;

use CodeIgniter\Model;

class BeasiswaModel extends Model
{
    protected $table = 'beasiswa';
    protected $primaryKey = 'id_beasiswa';

    protected $allowedFields = [
        'nama_beasiswa',
        'deskripsi',
        'penyelenggara',
        'deadline',
        'video_profile',
        'link_pendaftaran'
    ];
}
