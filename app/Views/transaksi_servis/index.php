<?= $this->extend('layouts/admin') ?>

<?php
$services = $services ?? [
    [
        'id' => 1,
        'invoice' => 'INV-2026-001',
        'pelanggan' => 'Andi Saputra',
        'kendaraan' => 'Honda Beat - AD 1234 XX',
        'keluhan' => 'Mesin sulit dinyalakan',
        'mekanik' => 'Rizal Hidayat',
        'tanggal' => '2026-12-22',
        'status' => 'Antre',
    ],
    [
        'id' => 2,
        'invoice' => 'INV-2026-002',
        'pelanggan' => 'Budi Santoso',
        'kendaraan' => 'Toyota Avanza - AD 5678 YY',
        'keluhan' => 'Servis berkala dan ganti oli',
        'mekanik' => 'Andi Pratama',
        'tanggal' => '2026-12-22',
        'status' => 'Dikerjakan',
    ],
    [
        'id' => 3,
        'invoice' => 'INV-2026-003',
        'pelanggan' => 'Citra Lestari',
        'kendaraan' => 'Yamaha NMAX - AD 9012 ZZ',
        'keluhan' => 'Rem belakang berbunyi',
        'mekanik' => 'Taufik Rahman',
        'tanggal' => '2026-12-21',
        'status' => 'Selesai',
    ],
];

$totalServis = count($services);
$totalAntre = count(array_filter($services, fn($s) => $s['status'] === 'Antre'));
$totalDikerjakan = count(array_filter($services, fn($s) => $s['status'] === 'Dikerjakan'));
$totalSelesai = count(array_filter($services, fn($s) => $s['status'] === 'Selesai'));
?>

<?= $this->section('styles') ?>
<link href="<?= base_url('assets/css/jasa-servis.css') ?>" rel="stylesheet">
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="bk-welcome-bar">
    <div>
        <nav class="bk-breadcrumb-nav" aria-label="Breadcrumb">
            <a href="<?= site_url('dashboard') ?>">
                <i class="bi bi-house-door me-1"></i>Dashboard
            </a>
            <span class="bk-breadcrumb-sep">/</span>
            <span class="bk-breadcrumb-current">Jasa Servis</span>
        </nav>
        <h2 class="bk-welcome-title">Data Jasa Servis</h2>
        <p class="bk-welcome-subtitle">
            Kelola transaksi servis, keluhan pelanggan, mekanik, dan status pengerjaan.
        </p>
    </div>

    <button type="button" class="bk-btn-primary">
        <i class="bi bi-plus-lg"></i>
        <span>Tambah Servis</span>
    </button>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <?= view('partials/stat_card', [
            'label' => 'Total Servis',
            'value' => $totalServis,
            'icon' => 'bi-clipboard-data',
            'variant' => 'navy',
            'trend' => 'Semua',
            'trendType' => 'info',
            'meta' => 'transaksi servis',
        ]) ?>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <?= view('partials/stat_card', [
            'label' => 'Antrean',
            'value' => $totalAntre,
            'icon' => 'bi-hourglass-split',
            'variant' => 'amber',
            'trend' => 'Menunggu',
            'trendType' => 'down',
            'meta' => 'belum dikerjakan',
        ]) ?>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <?= view('partials/stat_card', [
            'label' => 'Dikerjakan',
            'value' => $totalDikerjakan,
            'icon' => 'bi-tools',
            'variant' => 'blue',
            'trend' => 'Proses',
            'trendType' => 'info',
            'meta' => 'sedang ditangani',
        ]) ?>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <?= view('partials/stat_card', [
            'label' => 'Selesai',
            'value' => $totalSelesai,
            'icon' => 'bi-check-circle-fill',
            'variant' => 'emerald',
            'trend' => 'Selesai',
            'trendType' => 'up',
            'meta' => 'servis selesai',
        ]) ?>
    </div>
</div>

<div class="bk-card">
    <div class="bk-card-header">
        <div>
            <h3 class="bk-card-title">Daftar Transaksi Servis</h3>
            <p class="bk-card-subtitle">
                Informasi servis kendaraan pelanggan BengkelKu.
            </p>
        </div>

        <div class="bk-table-toolbar">
            <div class="bk-search-box">
                <i class="bi bi-search"></i>
                <input type="text" id="serviceSearch" class="bk-search-input"
                    placeholder="Cari invoice atau pelanggan...">
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table bk-table align-middle mb-0">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>No. Invoice</th>
                    <th>Pelanggan</th>
                    <th>Kendaraan</th>
                    <th>Keluhan</th>
                    <th>Mekanik</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($services as $index => $service): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td class="fw-semibold"><?= esc($service['invoice']) ?></td>
                        <td><?= esc($service['pelanggan']) ?></td>
                        <td><?= esc($service['kendaraan']) ?></td>
                        <td><?= esc($service['keluhan']) ?></td>
                        <td><?= esc($service['mekanik']) ?></td>
                        <td><?= esc($service['tanggal']) ?></td>
                        <td>
                            <?php
                            $statusClass = match ($service['status']) {
                                'Antre' => 'bg-warning-subtle text-warning-emphasis',
                                'Dikerjakan' => 'bg-primary-subtle text-primary-emphasis',
                                'Selesai' => 'bg-success-subtle text-success-emphasis',
                                default => 'bg-secondary-subtle text-secondary-emphasis',
                            };
                            ?>
                            <span class="badge rounded-pill <?= $statusClass ?>">
                                <?= esc($service['status']) ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <button type="button" class="bk-action-btn is-detail" title="Lihat detail">
                                <i class="bi bi-eye"></i>
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (empty($services)): ?>
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">
                            Belum ada transaksi servis.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>