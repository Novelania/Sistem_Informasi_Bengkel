<?= $this->extend('layouts/admin') ?>

<?php
/**
 * Halaman Data Kendaraan — BengkelKu
 *
 * Panduan integrasi backend (CodeIgniter 4 Controller):
 * Kirim array data opsional berikut ke view('kendaraan/index', $data):
 * - $title      : 'Data Kendaraan'
 * - $pageTitle  : 'Data Kendaraan'
 * - $breadcrumb : 'Dashboard / Kendaraan'
 * - $activeMenu : 'kendaraan'
 * - $vehicles   : daftar kendaraan dari database
 */

$vehicles = $vehicles ?? [
    [
        'id'           => 1,
        'plat'         => 'B 1842 KZT',
        'pemilik'      => 'Budi Santoso',
        'telepon'      => '0812-3456-7890',
        'jenis'        => 'Mobil',
        'merek'        => 'Toyota',
        'tipe'         => 'Avanza 1.5 G',
        'tahun'        => 2022,
        'warna'        => 'Hitam Metalik',
        'aktif_servis' => true,
        'catatan'      => 'Servis berkala & ganti oli mesin.',
    ],
    [
        'id'           => 2,
        'plat'         => 'B 4412 TXR',
        'pemilik'      => 'Siti Rahmawati',
        'telepon'      => '0857-9988-1122',
        'jenis'        => 'Motor',
        'merek'        => 'Honda',
        'tipe'         => 'Vario 160 ABS',
        'tahun'        => 2023,
        'warna'        => 'Merah Matte',
        'aktif_servis' => true,
        'catatan'      => 'Tune up & pengecekan CVT.',
    ],
    [
        'id'           => 3,
        'plat'         => 'D 5920 UBA',
        'pemilik'      => 'Dimas Saputra',
        'telepon'      => '0813-7765-4321',
        'jenis'        => 'Motor',
        'merek'        => 'Yamaha',
        'tipe'         => 'NMAX Connected',
        'tahun'        => 2024,
        'warna'        => 'Biru Matte',
        'aktif_servis' => true,
        'catatan'      => 'Antre ganti kampas rem depan.',
    ],
    [
        'id'           => 4,
        'plat'         => 'B 2109 SJM',
        'pemilik'      => 'Hendra Wijaya',
        'telepon'      => '0811-2233-4455',
        'jenis'        => 'Mobil',
        'merek'        => 'Honda',
        'tipe'         => 'HR-V E CVT',
        'tahun'        => 2021,
        'warna'        => 'Putih Mutiara',
        'aktif_servis' => false,
        'catatan'      => 'Spooring, balancing, dan AC selesai.',
    ],
    [
        'id'           => 5,
        'plat'         => 'F 3018 KLP',
        'pemilik'      => 'Nadia Putri Lestari',
        'telepon'      => '0821-6644-3322',
        'jenis'        => 'Motor',
        'merek'        => 'Honda',
        'tipe'         => 'Beat Street',
        'tahun'        => 2020,
        'warna'        => 'Silver',
        'aktif_servis' => true,
        'catatan'      => 'Ganti oli dan aki.',
    ],
    [
        'id'           => 6,
        'plat'         => 'B 1504 WQH',
        'pemilik'      => 'Fajar Nugroho',
        'telepon'      => '0819-5500-8877',
        'jenis'        => 'Mobil',
        'merek'        => 'Daihatsu',
        'tipe'         => 'Xenia R 1.3',
        'tahun'        => 2019,
        'warna'        => 'Abu-abu Metalik',
        'aktif_servis' => true,
        'catatan'      => 'Overhaul rem & cek radiator.',
    ],
    [
        'id'           => 7,
        'plat'         => 'B 2776 PQR',
        'pemilik'      => 'Rina Marlina',
        'telepon'      => '0852-1122-9900',
        'jenis'        => 'Mobil',
        'merek'        => 'Suzuki',
        'tipe'         => 'Ertiga GX',
        'tahun'        => 2022,
        'warna'        => 'Putih',
        'aktif_servis' => false,
        'catatan'      => '',
    ],
    [
        'id'           => 8,
        'plat'         => 'B 6182 GHT',
        'pemilik'      => 'Arif Setiawan',
        'telepon'      => '0878-4433-2211',
        'jenis'        => 'Motor',
        'merek'        => 'Kawasaki',
        'tipe'         => 'Ninja 250 Fi',
        'tahun'        => 2021,
        'warna'        => 'Hijau',
        'aktif_servis' => false,
        'catatan'      => 'Servis injeksi dan rantai rutin.',
    ],
    [
        'id'           => 9,
        'plat'         => 'B 1923 YRS',
        'pemilik'      => 'Dewi Anggraini',
        'telepon'      => '0812-9087-6543',
        'jenis'        => 'Mobil',
        'merek'        => 'Toyota',
        'tipe'         => 'Yaris Cross Hybrid',
        'tahun'        => 2024,
        'warna'        => 'Putih',
        'aktif_servis' => false,
        'catatan'      => '',
    ],
    [
        'id'           => 10,
        'plat'         => 'B 1344 XPN',
        'pemilik'      => 'Agus Salim',
        'telepon'      => '0856-7788-2233',
        'jenis'        => 'Mobil',
        'merek'        => 'Mitsubishi',
        'tipe'         => 'Xpander Ultimate',
        'tahun'        => 2023,
        'warna'        => 'Hitam',
        'aktif_servis' => true,
        'catatan'      => 'Pengecekan kaki-kaki depan.',
    ],
    [
        'id'           => 11,
        'plat'         => 'B 3319 PLK',
        'pemilik'      => 'Budi Santoso',
        'telepon'      => '0812-3456-7890',
        'jenis'        => 'Motor',
        'merek'        => 'Honda',
        'tipe'         => 'Vario 125 CBS',
        'tahun'        => 2019,
        'warna'        => 'Hitam',
        'aktif_servis' => false,
        'catatan'      => '',
    ],
    [
        'id'           => 12,
        'plat'         => 'B 4781 FZZ',
        'pemilik'      => 'Larasati Wulandari',
        'telepon'      => '0822-3344-5566',
        'jenis'        => 'Motor',
        'merek'        => 'Yamaha',
        'tipe'         => 'Fazzio Hybrid',
        'tahun'        => 2023,
        'warna'        => 'Cyan',
        'aktif_servis' => false,
        'catatan'      => 'Pengingat servis dikirim via WhatsApp.',
    ],
    [
        'id'           => 13,
        'plat'         => 'B 2480 CVC',
        'pemilik'      => 'Putra Mahendra',
        'telepon'      => '0815-6677-8899',
        'jenis'        => 'Mobil',
        'merek'        => 'Honda',
        'tipe'         => 'Civic RS Turbo',
        'tahun'        => 2022,
        'warna'        => 'Merah',
        'aktif_servis' => false,
        'catatan'      => '',
    ],
    [
        'id'           => 14,
        'plat'         => 'B 5541 SCP',
        'pemilik'      => 'Rizky Ramadhan',
        'telepon'      => '0813-2211-4455',
        'jenis'        => 'Motor',
        'merek'        => 'Honda',
        'tipe'         => 'Scoopy Prestige',
        'tahun'        => 2024,
        'warna'        => 'Putih Cream',
        'aktif_servis' => false,
        'catatan'      => '',
    ],
    [
        'id'           => 15,
        'plat'         => 'B 1998 RZE',
        'pemilik'      => 'Wahyu Hidayatullah',
        'telepon'      => '0858-4455-6677',
        'jenis'        => 'Mobil',
        'merek'        => 'Toyota',
        'tipe'         => 'Raize GR Sport',
        'tahun'        => 2023,
        'warna'        => 'Kuning Two Tone',
        'aktif_servis' => false,
        'catatan'      => '',
    ],
];

$totalKendaraan = count($vehicles);
$totalMotor     = count(array_filter($vehicles, static fn (array $v): bool => strtolower($v['jenis'] ?? '') === 'motor'));
$totalMobil     = count(array_filter($vehicles, static fn (array $v): bool => strtolower($v['jenis'] ?? '') === 'mobil'));
$aktifServis    = count(array_filter($vehicles, static fn (array $v): bool => ! empty($v['aktif_servis'])));
?>

<?= $this->section('styles') ?>
<link href="<?= base_url('assets/css/pelanggan.css') ?>" rel="stylesheet">
<link href="<?= base_url('assets/css/kendaraan.css') ?>" rel="stylesheet">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<!-- Header Halaman & Breadcrumb -->
<div class="bk-welcome-bar">
    <div>
        <nav class="bk-breadcrumb-nav" aria-label="Breadcrumb">
            <a href="<?= site_url('dashboard') ?>">
                <i class="bi bi-house-door me-1"></i>Dashboard
            </a>
            <span class="bk-breadcrumb-sep" aria-hidden="true">/</span>
            <span class="bk-breadcrumb-current" aria-current="page">Kendaraan</span>
        </nav>
        <h2 class="bk-welcome-title">Data Kendaraan</h2>
        <p class="bk-welcome-subtitle">Kelola daftar kendaraan motor dan mobil pelanggan yang terdaftar di BengkelKu.</p>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2">
        <button type="button"
                class="bk-btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#addVehicleModal">
            <i class="bi bi-plus-lg"></i>
            <span>Tambah Kendaraan</span>
        </button>
    </div>
</div>

<!-- Ringkasan Statistik Kendaraan (Reusable stat_card) -->
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3" id="kpiKendaraanTotal">
        <?= view('partials/stat_card', [
            'label'     => 'Total Kendaraan',
            'value'     => number_format($totalKendaraan, 0, ',', '.'),
            'icon'      => 'bi-grid-fill',
            'variant'   => 'blue',
            'trend'     => 'Terdaftar',
            'trendType' => 'info',
            'meta'      => 'motor & mobil',
        ]) ?>
    </div>
    <div class="col-12 col-sm-6 col-xl-3" id="kpiKendaraanMotor">
        <?= view('partials/stat_card', [
            'label'     => 'Motor',
            'value'     => number_format($totalMotor, 0, ',', '.'),
            'icon'      => 'bi-bicycle',
            'variant'   => 'emerald',
            'trend'     => $totalKendaraan > 0 ? round(($totalMotor / $totalKendaraan) * 100) . '%' : '0%',
            'trendType' => 'up',
            'meta'      => 'dari total unit',
        ]) ?>
    </div>
    <div class="col-12 col-sm-6 col-xl-3" id="kpiKendaraanMobil">
        <?= view('partials/stat_card', [
            'label'     => 'Mobil',
            'value'     => number_format($totalMobil, 0, ',', '.'),
            'icon'      => 'bi-car-front-fill',
            'variant'   => 'navy',
            'trend'     => $totalKendaraan > 0 ? round(($totalMobil / $totalKendaraan) * 100) . '%' : '0%',
            'trendType' => 'info',
            'meta'      => 'dari total unit',
        ]) ?>
    </div>
    <div class="col-12 col-sm-6 col-xl-3" id="kpiKendaraanAktif">
        <?= view('partials/stat_card', [
            'label'     => 'Aktif Servis',
            'value'     => number_format($aktifServis, 0, ',', '.'),
            'icon'      => 'bi-tools',
            'variant'   => 'amber',
            'trend'     => 'Berjalan',
            'trendType' => 'info',
            'meta'      => 'di bengkel hari ini',
        ]) ?>
    </div>
</div>

<!-- Card Tabel Data Kendaraan -->
<div class="bk-card">
    <div class="bk-card-header">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <div>
                <h3 class="bk-card-title">Daftar Kendaraan</h3>
                <p class="bk-card-subtitle">Cari berdasarkan plat nomor, nama pemilik, merek, atau tipe kendaraan</p>
            </div>
            <span class="badge rounded-pill ms-1"
                  id="vehicleTotalBadge"
                  style="background: #eff6ff; color: #1e40af; font-size: 0.74rem; font-weight: 600;">
                <?= esc($totalKendaraan) ?> kendaraan
            </span>
        </div>

        <div class="bk-table-toolbar">
            <div class="bk-search-box">
                <i class="bi bi-search"></i>
                <input type="text"
                       id="vehicleSearchInput"
                       class="bk-search-input"
                       placeholder="Cari plat, pemilik, merek, tipe..."
                       aria-label="Cari kendaraan">
            </div>

            <div class="bk-vehicle-filter-group" role="group" aria-label="Filter jenis kendaraan">
                <button type="button" class="bk-vehicle-filter-btn active" data-type-filter="all" aria-pressed="true">Semua</button>
                <button type="button" class="bk-vehicle-filter-btn" data-type-filter="motor" aria-pressed="false">Motor</button>
                <button type="button" class="bk-vehicle-filter-btn" data-type-filter="mobil" aria-pressed="false">Mobil</button>
            </div>

            <select id="vehiclePageSize"
                    class="form-select bk-page-size-select"
                    aria-label="Jumlah data per halaman">
                <option value="5">5 / hal</option>
                <option value="8" selected>8 / hal</option>
                <option value="10">10 / hal</option>
            </select>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table bk-table align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 64px;">Nomor</th>
                    <th>Plat Nomor</th>
                    <th>Nama Pemilik</th>
                    <th>Jenis Kendaraan</th>
                    <th>Merek</th>
                    <th>Tipe</th>
                    <th>Tahun</th>
                    <th class="text-center" style="width: 145px;">Aksi</th>
                </tr>
            </thead>
            <tbody id="vehicleTableBody">
                <?php foreach (array_slice($vehicles, 0, 8) as $index => $row): ?>
                    <?php
                    $isMotor   = strtolower($row['jenis'] ?? '') === 'motor';
                    $typeClass = $isMotor ? 'is-motor' : 'is-mobil';
                    $typeIcon  = $isMotor ? 'bi-bicycle' : 'bi-car-front-fill';
                    ?>
                    <tr>
                        <td class="fw-semibold text-muted tabular-nums"><?= $index + 1 ?></td>
                        <td>
                            <div class="bk-plate-pill"><?= esc($row['plat']) ?></div>
                            <?php if (! empty($row['aktif_servis'])): ?>
                                <div class="bk-service-indicator"><span class="dot"></span><span>Sedang servis</span></div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="bk-customer-name"><?= esc($row['pemilik']) ?></div>
                            <div class="bk-customer-code"><?= esc($row['telepon'] ?? '-') ?></div>
                        </td>
                        <td>
                            <span class="bk-type-badge <?= esc($typeClass) ?>">
                                <i class="bi <?= esc($typeIcon) ?>"></i>
                                <span><?= esc($row['jenis']) ?></span>
                            </span>
                        </td>
                        <td class="bk-brand-cell"><?= esc($row['merek']) ?></td>
                        <td><?= esc($row['tipe']) ?></td>
                        <td><span class="bk-year-badge"><?= esc($row['tahun']) ?></span></td>
                        <td class="text-center">
                            <div class="bk-action-group">
                                <button type="button" class="bk-action-btn is-detail" data-action="detail" data-id="<?= esc($row['id']) ?>" title="Lihat detail kendaraan" aria-label="Detail <?= esc($row['plat']) ?>">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button type="button" class="bk-action-btn is-edit" data-action="edit" data-id="<?= esc($row['id']) ?>" title="Edit kendaraan" aria-label="Edit <?= esc($row['plat']) ?>">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button type="button" class="bk-action-btn is-delete" data-action="delete" data-id="<?= esc($row['id']) ?>" title="Hapus kendaraan" aria-label="Hapus <?= esc($row['plat']) ?>">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Empty State -->
    <div id="vehicleEmptyState" class="bk-empty-state d-none">
        <i class="bi bi-car-front"></i>
        <div class="fw-semibold text-dark mb-1">Data kendaraan tidak ditemukan</div>
        <div style="font-size: 0.8rem;">Coba ubah kata kunci pencarian atau pilih filter jenis kendaraan lain.</div>
    </div>

    <!-- Footer & Pagination -->
    <div class="bk-table-footer">
        <span id="vehicleRangeInfo">
            Menampilkan <strong class="text-dark">1–<?= min(8, $totalKendaraan) ?></strong>
            dari <strong class="text-dark"><?= $totalKendaraan ?></strong> kendaraan
        </span>

        <nav aria-label="Navigasi halaman data kendaraan">
            <ul class="bk-pagination" id="vehiclePagination"></ul>
        </nav>
    </div>
</div>

<!-- ======================================================================
     Modal 1: Tambah Kendaraan
     ====================================================================== -->
<div class="modal fade bk-modal" id="addVehicleModal" tabindex="-1" aria-labelledby="addVehicleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form class="modal-content needs-validation" id="addVehicleForm" novalidate>
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold text-dark" id="addVehicleModalLabel">Tambah Kendaraan Baru</h5>
                    <div class="text-muted" style="font-size: 0.78rem;">Masukkan detail plat nomor, pemilik, dan spesifikasi kendaraan.</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12 col-md-4">
                        <label for="addPlat" class="form-label bk-form-label">Plat Nomor <span class="text-danger">*</span></label>
                        <input type="text" class="form-control bk-form-control text-uppercase" id="addPlat" placeholder="Contoh: B 1234 XYZ" required>
                        <div class="invalid-feedback">Plat nomor wajib diisi.</div>
                    </div>
                    <div class="col-12 col-md-5">
                        <label for="addPemilik" class="form-label bk-form-label">Nama Pemilik <span class="text-danger">*</span></label>
                        <input type="text" class="form-control bk-form-control" id="addPemilik" placeholder="Contoh: Budi Santoso" required>
                        <div class="invalid-feedback">Nama pemilik wajib diisi.</div>
                    </div>
                    <div class="col-12 col-md-3">
                        <label for="addJenis" class="form-label bk-form-label">Jenis <span class="text-danger">*</span></label>
                        <select class="form-select bk-form-control" id="addJenis" required>
                            <option value="Motor">Motor</option>
                            <option value="Mobil">Mobil</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label for="addMerek" class="form-label bk-form-label">Merek <span class="text-danger">*</span></label>
                        <input type="text" class="form-control bk-form-control" id="addMerek" placeholder="Contoh: Honda / Toyota" required>
                        <div class="invalid-feedback">Merek wajib diisi.</div>
                    </div>
                    <div class="col-12 col-md-5">
                        <label for="addTipe" class="form-label bk-form-label">Tipe / Model <span class="text-danger">*</span></label>
                        <input type="text" class="form-control bk-form-control" id="addTipe" placeholder="Contoh: Vario 160 / Avanza" required>
                        <div class="invalid-feedback">Tipe kendaraan wajib diisi.</div>
                    </div>
                    <div class="col-12 col-md-3">
                        <label for="addTahun" class="form-label bk-form-label">Tahun <span class="text-danger">*</span></label>
                        <input type="number" class="form-control bk-form-control" id="addTahun" min="1980" max="2030" value="2024" required>
                        <div class="invalid-feedback">Tahun tidak valid.</div>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="addTelepon" class="form-label bk-form-label">No. Telepon Pemilik <span class="text-muted fw-normal">(opsional)</span></label>
                        <input type="tel" class="form-control bk-form-control" id="addTelepon" placeholder="Contoh: 0812-3456-7890">
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="addWarna" class="form-label bk-form-label">Warna <span class="text-muted fw-normal">(opsional)</span></label>
                        <input type="text" class="form-control bk-form-control" id="addWarna" placeholder="Contoh: Hitam Metalik">
                    </div>
                    <div class="col-12">
                        <label for="addCatatan" class="form-label bk-form-label">Catatan <span class="text-muted fw-normal">(opsional)</span></label>
                        <textarea class="form-control bk-form-control" id="addCatatan" rows="2" placeholder="Catatan kondisi kendaraan atau riwayat singkat..."></textarea>
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="addAktifServis">
                            <label class="form-check-label fw-medium text-dark" for="addAktifServis" style="font-size: 0.84rem;">
                                Tandai sedang aktif servis di bengkel
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="bk-btn-outline" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="bk-btn-primary">
                    <i class="bi bi-check2-circle"></i> Simpan Kendaraan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ======================================================================
     Modal 2: Edit Kendaraan
     ====================================================================== -->
<div class="modal fade bk-modal" id="editVehicleModal" tabindex="-1" aria-labelledby="editVehicleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form class="modal-content needs-validation" id="editVehicleForm" novalidate>
            <input type="hidden" id="editVehicleId">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold text-dark" id="editVehicleModalLabel">Edit Data Kendaraan</h5>
                    <div class="text-muted" style="font-size: 0.78rem;">
                        Plat Nomor: <strong class="text-primary" id="editVehiclePlateLabel">-</strong>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12 col-md-4">
                        <label for="editPlat" class="form-label bk-form-label">Plat Nomor <span class="text-danger">*</span></label>
                        <input type="text" class="form-control bk-form-control text-uppercase" id="editPlat" required>
                        <div class="invalid-feedback">Plat nomor wajib diisi.</div>
                    </div>
                    <div class="col-12 col-md-5">
                        <label for="editPemilik" class="form-label bk-form-label">Nama Pemilik <span class="text-danger">*</span></label>
                        <input type="text" class="form-control bk-form-control" id="editPemilik" required>
                        <div class="invalid-feedback">Nama pemilik wajib diisi.</div>
                    </div>
                    <div class="col-12 col-md-3">
                        <label for="editJenis" class="form-label bk-form-label">Jenis <span class="text-danger">*</span></label>
                        <select class="form-select bk-form-control" id="editJenis" required>
                            <option value="Motor">Motor</option>
                            <option value="Mobil">Mobil</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label for="editMerek" class="form-label bk-form-label">Merek <span class="text-danger">*</span></label>
                        <input type="text" class="form-control bk-form-control" id="editMerek" required>
                        <div class="invalid-feedback">Merek wajib diisi.</div>
                    </div>
                    <div class="col-12 col-md-5">
                        <label for="editTipe" class="form-label bk-form-label">Tipe / Model <span class="text-danger">*</span></label>
                        <input type="text" class="form-control bk-form-control" id="editTipe" required>
                        <div class="invalid-feedback">Tipe kendaraan wajib diisi.</div>
                    </div>
                    <div class="col-12 col-md-3">
                        <label for="editTahun" class="form-label bk-form-label">Tahun <span class="text-danger">*</span></label>
                        <input type="number" class="form-control bk-form-control" id="editTahun" min="1980" max="2030" required>
                        <div class="invalid-feedback">Tahun tidak valid.</div>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="editTelepon" class="form-label bk-form-label">No. Telepon Pemilik <span class="text-muted fw-normal">(opsional)</span></label>
                        <input type="tel" class="form-control bk-form-control" id="editTelepon">
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="editWarna" class="form-label bk-form-label">Warna <span class="text-muted fw-normal">(opsional)</span></label>
                        <input type="text" class="form-control bk-form-control" id="editWarna">
                    </div>
                    <div class="col-12">
                        <label for="editCatatan" class="form-label bk-form-label">Catatan <span class="text-muted fw-normal">(opsional)</span></label>
                        <textarea class="form-control bk-form-control" id="editCatatan" rows="2"></textarea>
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="editAktifServis">
                            <label class="form-check-label fw-medium text-dark" for="editAktifServis" style="font-size: 0.84rem;">
                                Sedang aktif servis di bengkel
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="bk-btn-outline" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="bk-btn-primary">
                    <i class="bi bi-save2"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ======================================================================
     Modal 3: Detail Kendaraan
     ====================================================================== -->
<div class="modal fade bk-modal" id="detailVehicleModal" tabindex="-1" aria-labelledby="detailVehicleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-dark" id="detailVehicleModalLabel">Detail Kendaraan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="bk-vehicle-hero">
                    <div class="d-flex align-items-center gap-3 min-w-0">
                        <div class="bk-vehicle-hero-icon" id="detailVehIcon">
                            <i class="bi bi-car-front-fill"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="fw-bold text-dark fs-6 text-truncate" id="detailVehName">-</div>
                            <span class="bk-plate-pill mt-1" id="detailVehPlate">-</span>
                        </div>
                    </div>
                    <span class="bk-status-badge bk-status-selesai" id="detailVehServiceBadge">
                        <span class="bk-status-dot"></span>
                        <span>Tidak dalam Servis</span>
                    </span>
                </div>

                <div class="bk-detail-grid">
                    <div>
                        <div class="bk-detail-label">Nama Pemilik</div>
                        <div class="bk-detail-value" id="detailVehOwner">-</div>
                    </div>
                    <div>
                        <div class="bk-detail-label">No. Telepon</div>
                        <div class="bk-detail-value tabular-nums" id="detailVehPhone">-</div>
                    </div>
                    <div>
                        <div class="bk-detail-label">Jenis Kendaraan</div>
                        <div class="bk-detail-value" id="detailVehType">-</div>
                    </div>
                    <div>
                        <div class="bk-detail-label">Merek</div>
                        <div class="bk-detail-value" id="detailVehBrand">-</div>
                    </div>
                    <div>
                        <div class="bk-detail-label">Tipe / Model</div>
                        <div class="bk-detail-value" id="detailVehModel">-</div>
                    </div>
                    <div>
                        <div class="bk-detail-label">Tahun / Warna</div>
                        <div class="bk-detail-value"><span id="detailVehYear">-</span> &bull; <span id="detailVehColor">-</span></div>
                    </div>
                    <div style="grid-column: 1 / -1;">
                        <div class="bk-detail-label">Catatan</div>
                        <div class="text-secondary" style="font-size: 0.84rem;" id="detailVehNotes">-</div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="bk-btn-outline" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="bk-btn-primary" id="detailVehicleToEditBtn">
                    <i class="bi bi-pencil-square"></i> Edit Data
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ======================================================================
     Modal 4: Konfirmasi Hapus Kendaraan
     ====================================================================== -->
<div class="modal fade bk-modal" id="deleteVehicleModal" tabindex="-1" aria-labelledby="deleteVehicleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-body text-center pt-4 pb-3 px-4">
                <div class="bk-delete-icon-wrap">
                    <i class="bi bi-trash3-fill"></i>
                </div>
                <h5 class="fw-bold text-dark mb-1" id="deleteVehicleModalLabel">Hapus Kendaraan?</h5>
                <p class="text-muted mb-0" style="font-size: 0.83rem;">
                    Kendaraan <strong class="text-dark" id="deleteVehiclePlate">-</strong>
                    (<span id="deleteVehicleName">-</span>) akan dihapus dari daftar tampilan.
                </p>
            </div>
            <div class="modal-footer justify-content-center border-0 pt-0 pb-4">
                <button type="button" class="bk-btn-outline" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="bk-btn-danger" id="confirmDeleteVehicleBtn">
                    <i class="bi bi-trash3"></i> Hapus
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Toast Notification -->
<div class="bk-toast-container">
    <div id="kendaraanToast" class="toast bk-toast align-items-center" role="status" aria-live="polite" aria-atomic="true">
        <div class="d-flex align-items-center px-3 py-2 gap-2">
            <i class="bi bi-check-circle-fill text-success" id="kendaraanToastIcon"></i>
            <div class="flex-grow-1 fw-medium" id="kendaraanToastMessage">Berhasil.</div>
            <button type="button" class="btn-close btn-close-sm ms-2" data-bs-dismiss="toast" aria-label="Tutup"></button>
        </div>
    </div>
</div>

<!-- Seed Data JSON untuk Pencarian, Filter, Pagination, dan CRUD Dummy -->
<script id="vehiclesSeedData" type="application/json">
<?= json_encode($vehicles, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>
</script>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/kendaraan.js') ?>"></script>
<?= $this->endSection() ?>
