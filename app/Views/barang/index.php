<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

    <h2 class="mb-3">Data Barang</h2>

    <a href="/barang/create" class="btn btn-primary mb-3">+ Tambah Barang</a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th>Jumlah</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($barang as $b): ?>
            <tr>
                <td><?= $b['kode_barang'] ?></td>
                <td><?= $b['nama_barang'] ?></td>
                <td><?= $b['jumlah'] ?></td>
                <td><?= $b['status'] ?></td>
                <td>
                    <a href="/barang/edit/<?= $b['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="/barang/delete/<?= $b['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus barang ini?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

<?= $this->endSection() ?>