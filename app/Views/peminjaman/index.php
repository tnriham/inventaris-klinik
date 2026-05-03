<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

    <h2 class="mb-3">Data Peminjaman</h2>

    <a href="/barang" class="btn btn-secondary mb-3">Data Barang</a>
    <a href="/peminjaman/create" class="btn btn-primary mb-3">+ Tambah Peminjaman</a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Kode Pinjam</th>
                <th>Barang</th>
                <th>Peminjam</th>
                <th>Tanggal Pinjam</th>
                <th>Rencana Kembali</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($peminjaman as $p): ?>
            <tr>
                <td><?= $p['kode_pinjam'] ?></td>
                <td><?= $p['kode_barang'] ?> - <?= $p['nama_barang'] ?></td>
                <td><?= $p['nama_peminjam'] ?></td>
                <td><?= $p['tanggal_pinjam'] ?></td>
                <td><?= $p['tanggal_rencana_kembali'] ?></td>
                <td><?= $p['tanggal_kembali'] ?? '-' ?></td>
                <td><?= $p['status'] ?></td>
                <td>
                    <?php if ($p['status'] == 'Dipinjam'): ?>
                        <a href="/peminjaman/kembalikan/<?= $p['id'] ?>" class="btn btn-success btn-sm" onclick="return confirm('Kembalikan barang ini?')">Kembalikan</a>
                    <?php else: ?>
                        <span class="badge bg-secondary">Selesai</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

<?= $this->endSection() ?>