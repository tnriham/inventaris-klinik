<?php

namespace App\Models;

use CodeIgniter\Model;

class PeminjamModel extends Model
{
    protected $table = 'peminjam';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'nama_peminjam',
        'unit',
        'no_hp'
    ];
}