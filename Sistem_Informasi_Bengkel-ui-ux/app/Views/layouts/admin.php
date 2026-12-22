<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="BengkelKu — Sistem Informasi Manajemen Kendaraan Bengkel Motor & Mobil">
    <title><?= esc($title ?? 'Dashboard Admin') ?> | BengkelKu</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- BengkelKu Admin Stylesheet -->
    <link href="<?= base_url('assets/css/dashboard.css') ?>" rel="stylesheet">

    <?= $this->renderSection('styles') ?>
</head>
<body>
    <div class="bk-app" id="bkApp">
        <!-- Sidebar Backdrop (Mobile) -->
        <div class="bk-sidebar-backdrop" id="bkSidebarBackdrop"></div>

        <!-- Sidebar Navigation -->
        <?= $this->include('partials/sidebar') ?>

        <!-- Main Workspace -->
        <div class="bk-main">
            <!-- Top Navbar -->
            <?= $this->include('partials/navbar') ?>

            <!-- Page Content -->
            <main class="bk-content">
                <?= $this->renderSection('content') ?>
            </main>

            <!-- Footer -->
            <?= $this->include('partials/footer') ?>
        </div>
    </div>

    <!-- Bootstrap 5.3 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Chart.js 4 -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>

    <!-- BengkelKu Dashboard JS -->
    <script src="<?= base_url('assets/js/dashboard.js') ?>"></script>

    <?= $this->renderSection('scripts') ?>
</body>
</html>
