<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

    <h2>Tambah Barang</h2>

    <form action="/barang/store" method="post">
        <div class="mb-3">
            <label>Kode Barang</label>
            <input type="text" name="kode_barang" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Jumlah</label>
            <input type="number" name="jumlah" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option>Tersedia</option>
                <option>Dipinjam</option>
            </select>
        </div>

        <button class="btn btn-success">Simpan</button>
        <a href="/barang" class="btn btn-secondary">Kembali</a>
    </form>
<?= $this->endSection() ?>