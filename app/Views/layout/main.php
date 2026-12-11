<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->renderSection('judul') ?> · Aset IT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/tema.css') ?>?v=<?= filemtime(FCPATH . 'css/tema.css') ?>">
    <link rel="icon" href="<?= base_url('img/logo.png') ?>">
</head>
<body>
    <nav class="navbar navbar-aset">
        <div class="container">
            <a class="navbar-brand fw-semibold d-flex align-items-center gap-2" href="<?= site_url('/') ?>">
                <img class="logo-nav" src="<?= base_url('img/logo.png') ?>" alt="Logo" width="42" height="42">
                <span>Unit IT Rumah Sakit</span>
            </a>
            <span class="navbar-text">Inventaris aset</span>
        </div>
    </nav>

    <main class="container py-3 py-md-4">
        <?php $sukses = session()->getFlashdata('success'); ?>
        <?php $gagal = session()->getFlashdata('error'); ?>

        <?php if ($sukses): ?>
            <div class="alert alert-success" role="status"><?= esc($sukses) ?></div>
        <?php endif ?>

        <?php if ($gagal): ?>
            <div class="alert alert-danger" role="alert"><?= esc($gagal) ?></div>
        <?php endif ?>

        <?= $this->renderSection('isi') ?>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('js/app.js') ?>?v=<?= filemtime(FCPATH . 'js/app.js') ?>"></script>
</body>
</html>
