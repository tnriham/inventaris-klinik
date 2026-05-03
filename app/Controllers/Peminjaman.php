<?php

namespace App\Controllers;

use App\Models\PeminjamanModel;
use App\Models\BarangModel;
use App\Models\PeminjamModel;

class Peminjaman extends BaseController
{
    public function index()
    {
        $model = new PeminjamanModel();

        $data['peminjaman'] = $model->getPeminjaman();

        return view('peminjaman/index', $data);
    }

    public function create()
    {
        $barangModel = new BarangModel();
        $peminjamModel = new PeminjamModel();

        $data['barang'] = $barangModel->where('status', 'Tersedia')->findAll();
        $data['peminjam'] = $peminjamModel->findAll();

        return view('peminjaman/create', $data);
    }

    public function store()
    {
        $peminjamanModel = new PeminjamanModel();
        $barangModel = new BarangModel();

        $barangId = $this->request->getPost('barang_id');

        $peminjamanModel->save([
            'kode_pinjam' => 'PJM' . date('YmdHis'),
            'barang_id' => $barangId,
            'peminjam_id' => $this->request->getPost('peminjam_id'),
            'user_id' => 1,
            'tanggal_pinjam' => $this->request->getPost('tanggal_pinjam'),
            'tanggal_rencana_kembali' => $this->request->getPost('tanggal_rencana_kembali'),
            'tanggal_kembali' => null,
            'jumlah_pinjam' => 1,
            'status' => 'Dipinjam',
            'keterangan' => $this->request->getPost('keterangan')
        ]);

        $barangModel->update($barangId, [
            'status' => 'Dipinjam'
        ]);

        return redirect()->to('/peminjaman');
    }

    public function kembalikan($id)
    {
        $peminjamanModel = new PeminjamanModel();
        $barangModel = new BarangModel();

        $peminjaman = $peminjamanModel->find($id);

        $peminjamanModel->update($id, [
            'tanggal_kembali' => date('Y-m-d'),
            'status' => 'Dikembalikan'
        ]);

        $barangModel->update($peminjaman['barang_id'], [
            'status' => 'Tersedia'
        ]);

        return redirect()->to('/peminjaman');
    }
}