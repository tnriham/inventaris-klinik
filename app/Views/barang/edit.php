<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

    <h2>Edit Barang</h2>

    <form action="/barang/update/<?= $barang['id'] ?>" method="post">
        <div class="mb-3">
            <label>Kode Barang</label>
            <input type="text" name="kode_barang" value="<?= $barang['kode_barang'] ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" value="<?= $barang['nama_barang'] ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Jumlah</label>
            <input type="number" name="jumlah" value="<?= $barang['jumlah'] ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option <?= $barang['status'] == 'Tersedia' ? 'selected' : '' ?>>Tersedia</option>
                <option <?= $barang['status'] == 'Dipinjam' ? 'selected' : '' ?>>Dipinjam</option>
            </select>
        </div>

        <button class="btn btn-success">Update</button>
        <a href="/barang" class="btn btn-secondary">Kembali</a>
    </form>

<?= $this->endSection() ?>