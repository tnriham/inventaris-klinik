<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

    <h2>Tambah Peminjaman</h2>

    <form action="/peminjaman/store" method="post">

        <div class="mb-3">
            <label>Barang</label>
            <select name="barang_id" class="form-control" required>
                <option value="">Pilih Barang</option>
                <?php foreach ($barang as $b): ?>
                    <option value="<?= $b['id'] ?>">
                        <?= $b['kode_barang'] ?> - <?= $b['nama_barang'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Peminjam</label>
            <select name="peminjam_id" class="form-control" required>
                <option value="">Pilih Peminjam</option>
                <?php foreach ($peminjam as $p): ?>
                    <option value="<?= $p['id'] ?>">
                        <?= $p['nama_peminjam'] ?> - <?= $p['unit'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Tanggal Pinjam</label>
            <input type="date" name="tanggal_pinjam" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Rencana Tanggal Kembali</label>
            <input type="date" name="tanggal_rencana_kembali" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Keterangan</label>
            <textarea name="keterangan" class="form-control"></textarea>
        </div>

        <button class="btn btn-success">Simpan</button>
        <a href="/peminjaman" class="btn btn-secondary">Kembali</a>

    </form>

<?= $this->endSection() ?>    