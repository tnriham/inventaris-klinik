<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<h2 class="mb-3">Laporan Peminjaman Barang</h2>

<button onclick="window.print()" class="btn btn-primary mb-3">
    Cetak Laporan
</button>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Kode Pinjam</th>
            <th>Barang</th>
            <th>Peminjam</th>
            <th>Tanggal Pinjam</th>
            <th>Rencana Kembali</th>
            <th>Tanggal Kembali</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>
        <?php $no = 1; ?>
        <?php foreach ($laporan as $l): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $l['kode_pinjam'] ?></td>
            <td><?= $l['kode_barang'] ?> - <?= $l['nama_barang'] ?></td>
            <td><?= $l['nama_peminjam'] ?></td>
            <td><?= $l['tanggal_pinjam'] ?></td>
            <td><?= $l['tanggal_rencana_kembali'] ?></td>
            <td><?= $l['tanggal_kembali'] ?? '-' ?></td>
            <td><?= $l['status'] ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?= $this->endSection() ?>