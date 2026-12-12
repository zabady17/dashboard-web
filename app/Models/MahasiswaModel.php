<?php

namespace App\Models;

use CodeIgniter\Model;

class MahasiswaModel extends Model
{
    protected $DBGroup          = 'mahasiswa';
    protected $table            = 'mahasiswa';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useAutoIncrement = true;

    protected $allowedFields = [
        'nim',
        'nama',
        'jurusan',
        'email',
    ];

    // created_at is expected to be populated by the database/default or migration.
    protected $useTimestamps = false;
}
