<?php

namespace App\Models;

use CodeIgniter\Model;

class PeminjamanModel extends Model
{
    protected $table = 'peminjaman';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'kode_pinjam',
        'barang_id',
        'peminjam_id',
        'user_id',
        'tanggal_pinjam',
        'tanggal_rencana_kembali',
        'tanggal_kembali',
        'jumlah_pinjam',
        'status',
        'keterangan'
    ];

    public function getPeminjaman()
    {
        return $this->select('peminjaman.*, barang.nama_barang, barang.kode_barang, peminjam.nama_peminjam')
            ->join('barang', 'barang.id = peminjaman.barang_id')
            ->join('peminjam', 'peminjam.id = peminjaman.peminjam_id')
            ->orderBy('peminjaman.id', 'DESC')
            ->findAll();
    }
}