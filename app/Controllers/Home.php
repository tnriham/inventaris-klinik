<?php

namespace App\Controllers;

use App\Models\BarangModel;
use App\Models\PeminjamanModel;

class Home extends BaseController
{
    public function index()
    {
        $barangModel = new BarangModel();
        $peminjamanModel = new PeminjamanModel();

        $data = [
            'total_barang' => $barangModel->countAllResults(),
            'barang_tersedia' => $barangModel->where('status', 'Tersedia')->countAllResults(),
            'barang_dipinjam' => $barangModel->where('status', 'Dipinjam')->countAllResults(),
            'total_peminjaman' => $peminjamanModel->countAllResults(),
        ];

        return view('home', $data);
    }
}