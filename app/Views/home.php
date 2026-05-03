<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<h2 class="mb-4">Dashboard Monitoring Inventaris Klinik</h2>

<div class="row mb-4">

    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h6>Total Barang</h6>
                <h2><?= $total_barang ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h6>Barang Tersedia</h6>
                <h2><?= $barang_tersedia ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-warning text-dark">
            <div class="card-body">
                <h6>Barang Dipinjam</h6>
                <h2><?= $barang_dipinjam ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-dark text-white">
            <div class="card-body">
                <h6>Total Peminjaman</h6>
                <h2><?= $total_peminjaman ?></h2>
            </div>
        </div>
    </div>

</div>

<a href="/barang" class="btn btn-primary">Kelola Barang</a>
<a href="/peminjaman" class="btn btn-success">Kelola Peminjaman</a>

<?= $this->endSection() ?>