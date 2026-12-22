<?php
/**
 * Sidebar Partial — BengkelKu Admin Panel
 *
 * Variabel opsional dari controller:
 * - $activeMenu (string) : kunci menu aktif (default: 'dashboard')
 * - $queueCount (int)    : badge jumlah antrean aktif (default: 14)
 * - $adminUser  (array)  : info bengkel/cabang jika diperlukan
 */
$activeMenu = $activeMenu ?? 'dashboard';
$queueCount = $queueCount ?? 14;

$menuGroups = [
    'Utama' => [
        [
            'key'   => 'dashboard',
            'label' => 'Dashboard',
            'icon'  => 'bi-grid-1x2-fill',
            'url'   => site_url('dashboard'),
        ],
    ],
    'Master Data' => [
        [
            'key'   => 'pelanggan',
            'label' => 'Pelanggan',
            'icon'  => 'bi-people-fill',
            'url'   => site_url('pelanggan'),
        ],
        [
            'key'   => 'kendaraan',
            'label' => 'Kendaraan',
            'icon'  => 'bi-car-front-fill',
            'url'   => site_url('kendaraan'),
        ],
        [
            'key'   => 'mekanik',
            'label' => 'Mekanik',
            'icon'  => 'bi-person-badge-fill',
            'url'   => site_url('mekanik'),
        ],
        [
            'key'   => 'jasa-servis',
            'label' => 'Jasa Servis',
            'icon'  => 'bi-tools',
            'url'   => site_url('jasa-servis'),
        ],
        [
            'key'   => 'sparepart',
            'label' => 'Sparepart',
            'icon'  => 'bi-box-seam-fill',
            'url'   => site_url('sparepart'),
        ],
    ],
    'Operasional' => [
        [
            'key'   => 'transaksi-servis',
            'label' => 'Transaksi Servis',
            'icon'  => 'bi-clipboard2-check-fill',
            'url'   => site_url('transaksi-servis'),
            'badge' => $queueCount > 0 ? (string) $queueCount : null,
        ],
        [
            'key'   => 'pembayaran',
            'label' => 'Pembayaran',
            'icon'  => 'bi-credit-card-2-front-fill',
            'url'   => site_url('pembayaran'),
        ],
    ],
    'Analisis' => [
        [
            'key'   => 'laporan',
            'label' => 'Laporan',
            'icon'  => 'bi-bar-chart-line-fill',
            'url'   => site_url('laporan'),
        ],
    ],
];
?>
<aside class="bk-sidebar" id="bkSidebar" aria-label="Navigasi Utama BengkelKu">
    <!-- Logo BengkelKu -->
    <div class="bk-sidebar-brand">
        <a href="<?= site_url('dashboard') ?>" class="bk-brand-link" title="BengkelKu">
            <div class="bk-brand-logo" aria-hidden="true">
                <svg width="23" height="23" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76Z"
                          stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="bk-brand-text">
                <span class="bk-brand-name">BengkelKu</span>
                <span class="bk-brand-tagline">Motor &amp; Mobil Service</span>
            </div>
        </a>
        <button type="button" class="bk-sidebar-close d-lg-none" id="sidebarClose" aria-label="Tutup sidebar">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <!-- Menu Navigasi -->
    <nav class="bk-sidebar-nav">
        <?php foreach ($menuGroups as $groupLabel => $items): ?>
            <div class="bk-nav-section-label"><?= esc($groupLabel) ?></div>
            <ul class="bk-nav-list">
                <?php foreach ($items as $item): ?>
                    <?php $isActive = ($activeMenu === $item['key']); ?>
                    <li>
                        <a href="<?= esc($item['url']) ?>"
                           class="bk-nav-link <?= $isActive ? 'active' : '' ?>"
                           title="<?= esc($item['label']) ?>"
                           <?= $isActive ? 'aria-current="page"' : '' ?>>
                            <i class="bi <?= esc($item['icon']) ?>"></i>
                            <span class="bk-nav-text"><?= esc($item['label']) ?></span>
                            <?php if (! empty($item['badge'])): ?>
                                <span class="bk-nav-badge"><?= esc($item['badge']) ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endforeach; ?>
    </nav>

    <!-- Status Bengkel -->
    <div class="bk-sidebar-footer">
        <div class="bk-workshop-card">
            <span class="bk-workshop-dot" aria-hidden="true"></span>
            <div class="bk-workshop-info">
                <div class="bk-workshop-title">Bengkel Operasional</div>
                <div class="bk-workshop-meta">08.00 – 17.00 WIB</div>
            </div>
        </div>
    </div>
</aside>
