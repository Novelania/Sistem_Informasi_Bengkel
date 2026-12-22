<?php
/**
 * Top Navbar Partial — BengkelKu Admin Panel
 *
 * Variabel opsional:
 * - $pageTitle      (string) : judul halaman aktif
 * - $breadcrumb     (string) : teks breadcrumb singkat
 * - $adminUser      (array)  : ['name' => ..., 'role' => ..., 'initials' => ...]
 * - $notifications  (array)  : daftar notifikasi dummy/dinamis
 */
$pageTitle  = $pageTitle ?? 'Dashboard Admin';
$breadcrumb = $breadcrumb ?? 'BengkelKu / Dashboard';

$sessionName = session()->get('nama_lengkap') ?: 'Admin Bengkel';
$sessionRole = session()->get('role') ?: 'Administrator';
$words       = explode(' ', trim($sessionName));
$initials    = '';
foreach (array_slice($words, 0, 2) as $w) {
    $initials .= strtoupper(substr($w, 0, 1));
}

$adminUser = $adminUser ?? [
    'name'     => $sessionName,
    'role'     => $sessionRole,
    'initials' => $initials ?: 'AB',
];

$notifications = $notifications ?? [
    [
        'icon'  => 'bi-wrench-adjustable',
        'bg'    => '#dbeafe',
        'color' => '#2563eb',
        'title' => 'Servis SRV-2026-0139 selesai',
        'time'  => '10 menit lalu',
    ],
    [
        'icon'  => 'bi-box-seam',
        'bg'    => '#fef3c7',
        'color' => '#d97706',
        'title' => 'Stok Oli Mesin MPX2 menipis',
        'time'  => '35 menit lalu',
    ],
    [
        'icon'  => 'bi-person-plus',
        'bg'    => '#dcfce7',
        'color' => '#16a34a',
        'title' => '3 antrean servis baru masuk',
        'time'  => '1 jam lalu',
    ],
];
?>
<header class="bk-navbar">
    <div class="bk-navbar-left">
        <button type="button" class="bk-icon-btn" id="sidebarToggle" aria-label="Buka atau tutup menu navigasi">
            <i class="bi bi-list"></i>
        </button>
        <div class="bk-page-heading">
            <h1 class="bk-page-title"><?= esc($pageTitle) ?></h1>
            <p class="bk-page-breadcrumb">
                <i class="bi bi-house-door text-primary"></i>
                <span><?= esc($breadcrumb) ?></span>
            </p>
        </div>
    </div>

    <div class="bk-navbar-right">
        <!-- Quick Info Badge (Desktop) -->
        <span class="d-none d-md-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-light border text-secondary" style="font-size: 0.76rem; font-weight: 500;">
            <i class="bi bi-shield-check text-primary"></i>
            Sistem Aktif
        </span>

        <!-- Notifikasi Dropdown -->
        <div class="dropdown">
            <button type="button"
                    class="bk-icon-btn bk-notif-btn"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                    aria-label="Notifikasi">
                <i class="bi bi-bell"></i>
                <?php if (! empty($notifications)): ?>
                    <span class="bk-notif-dot" aria-hidden="true"></span>
                <?php endif; ?>
            </button>
            <div class="dropdown-menu dropdown-menu-end bk-dropdown-menu bk-notif-menu">
                <div class="d-flex align-items-center justify-content-between px-3 py-2 border-bottom">
                    <span class="fw-semibold text-dark" style="font-size: 0.85rem;">Notifikasi</span>
                    <span class="badge rounded-pill" style="background: #eff6ff; color: #2563eb;">
                        <?= count($notifications) ?> baru
                    </span>
                </div>
                <?php foreach ($notifications as $notif): ?>
                    <a href="<?= site_url('transaksi-servis') ?>" class="bk-notif-item text-decoration-none">
                        <span class="bk-notif-icon" style="background: <?= esc($notif['bg']) ?>; color: <?= esc($notif['color']) ?>;">
                            <i class="bi <?= esc($notif['icon']) ?>"></i>
                        </span>
                        <div>
                            <div class="fw-semibold text-dark" style="font-size: 0.8rem;"><?= esc($notif['title']) ?></div>
                            <div class="text-muted" style="font-size: 0.72rem;"><?= esc($notif['time']) ?></div>
                        </div>
                    </a>
                <?php endforeach; ?>
                <div class="px-3 py-2 text-center border-top bg-light">
                    <a href="<?= site_url('transaksi-servis') ?>" class="fw-semibold text-primary" style="font-size: 0.76rem;">
                        Lihat semua aktivitas
                    </a>
                </div>
            </div>
        </div>

        <span class="bk-divider-v d-none d-sm-block" aria-hidden="true"></span>

        <!-- Profil Admin Dropdown -->
        <div class="dropdown">
            <button type="button"
                    class="bk-profile-trigger"
                    data-bs-toggle="dropdown"
                    aria-expanded="false">
                <div class="bk-avatar"><?= esc($adminUser['initials'] ?? 'AB') ?></div>
                <div class="bk-profile-meta d-none d-sm-block">
                    <div class="bk-profile-name"><?= esc($adminUser['name'] ?? 'Admin Bengkel') ?></div>
                    <div class="bk-profile-role"><?= esc($adminUser['role'] ?? 'Administrator') ?></div>
                </div>
                <i class="bi bi-chevron-down text-muted ms-1 d-none d-sm-inline" style="font-size: 0.72rem;"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end bk-dropdown-menu">
                <li class="px-3 py-2 border-bottom mb-1 d-sm-none">
                    <div class="fw-semibold text-dark"><?= esc($adminUser['name'] ?? 'Admin Bengkel') ?></div>
                    <div class="text-muted" style="font-size: 0.74rem;"><?= esc($adminUser['role'] ?? 'Administrator') ?></div>
                </li>
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-2" href="<?= site_url('profil') ?>">
                        <i class="bi bi-person"></i> Profil Saya
                    </a>
                </li>
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-2" href="<?= site_url('profil') ?>">
                        <i class="bi bi-gear"></i> Pengaturan
                    </a>
                </li>
                <li><hr class="dropdown-divider my-1"></li>
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-2 text-danger" href="<?= site_url('logout') ?>">
                        <i class="bi bi-box-arrow-right"></i> Keluar
                    </a>
                </li>
            </ul>
        </div>
    </div>
</header>