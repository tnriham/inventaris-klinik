<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Inventaris Klinik' ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php $uri = service('uri'); ?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">Inventaris Klinik</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link <?= $uri->getSegment(1) == '' ? 'active' : '' ?>" href="/">Dashboard</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $uri->getSegment(1) == 'barang' ? 'active' : '' ?>" href="/barang">Data Barang</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $uri->getSegment(1) == 'peminjaman' ? 'active' : '' ?>" href="/peminjaman">Peminjaman</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $uri->getSegment(1) == 'laporan' ? 'active' : '' ?>" href="/laporan">Laporan</a>
                </li>

            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4">

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>

</div>

<footer class="text-center mt-5 mb-3 text-muted">
    <small>© <?= date('Y') ?> Inventaris Klinik</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>