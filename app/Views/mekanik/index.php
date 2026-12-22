<?= $this->extend('layouts/admin') ?>

<?php
/**
 * Halaman Data Mekanik — BengkelKu
 *
 * Panduan integrasi backend (CodeIgniter 4 Controller):
 * Kirim array data opsional berikut ke view('mekanik/index', $data):
 * - $title      : 'Data Mekanik'
 * - $pageTitle  : 'Data Mekanik'
 * - $breadcrumb : 'Dashboard / Mekanik'
 * - $activeMenu : 'mekanik'
 * - $mechanics  : daftar mekanik dari database
 */

$mechanics = $mechanics ?? [
    [
        'id'            => 1,
        'kode'          => 'MKN-001',
        'nama'          => 'Andi Pratama',
        'telepon'       => '0812-8800-1122',
        'keahlian'      => 'Mobil',
        'spesialisasi'  => 'Mesin & Tune Up Mobil',
        'status'        => 'Sedang Bekerja',
        'jumlah_servis' => 148,
        'pengalaman'    => '7 Tahun',
        'shift'         => '08.00 – 17.00 WIB',
        'catatan'       => 'Kepala mekanik divisi mobil bensin & diesel.',
    ],
    [
        'id'            => 2,
        'kode'          => 'MKN-002',
        'nama'          => 'Rizal Hidayat',
        'telepon'       => '0857-2211-4433',
        'keahlian'      => 'Motor',
        'spesialisasi'  => 'Injeksi & CVT Motor',
        'status'        => 'Sedang Bekerja',
        'jumlah_servis' => 214,
        'pengalaman'    => '5 Tahun',
        'shift'         => '08.00 – 17.00 WIB',
        'catatan'       => 'Spesialis motor matic Honda & Yamaha.',
    ],
    [
        'id'            => 3,
        'kode'          => 'MKN-003',
        'nama'          => 'Dedi Kurniawan',
        'telepon'       => '0813-9900-5566',
        'keahlian'      => 'Mobil',
        'spesialisasi'  => 'Kaki-kaki & Sistem AC',
        'status'        => 'Tersedia',
        'jumlah_servis' => 132,
        'pengalaman'    => '6 Tahun',
        'shift'         => '08.00 – 17.00 WIB',
        'catatan'       => 'Menangani spooring, balancing, dan servis AC.',
    ],
    [
        'id'            => 4,
        'kode'          => 'MKN-004',
        'nama'          => 'Taufik Rahman',
        'telepon'       => '0821-3344-7788',
        'keahlian'      => 'Motor',
        'spesialisasi'  => 'Kelistrikan & Aki Motor',
        'status'        => 'Tersedia',
        'jumlah_servis' => 96,
        'pengalaman'    => '4 Tahun',
        'shift'         => '09.00 – 18.00 WIB',
        'catatan'       => '',
    ],
    [
        'id'            => 5,
        'kode'          => 'MKN-005',
        'nama'          => 'Eko Prasetyo',
        'telepon'       => '0819-6655-2211',
        'keahlian'      => 'Motor & Mobil',
        'spesialisasi'  => 'Servis Berkala & Rem',
        'status'        => 'Sedang Bekerja',
        'jumlah_servis' => 179,
        'pengalaman'    => '8 Tahun',
        'shift'         => '08.00 – 17.00 WIB',
        'catatan'       => 'Dapat menangani kedua divisi saat antrean padat.',
    ],
    [
        'id'            => 6,
        'kode'          => 'MKN-006',
        'nama'          => 'Ilham Fauzi',
        'telepon'       => '0852-7788-9900',
        'keahlian'      => 'Motor',
        'spesialisasi'  => 'Overhaul & Rantai Motor Sport',
        'status'        => 'Tersedia',
        'jumlah_servis' => 84,
        'pengalaman'    => '3 Tahun',
        'shift'         => '08.00 – 17.00 WIB',
        'catatan'       => '',
    ],
    [
        'id'            => 7,
        'kode'          => 'MKN-007',
        'nama'          => 'Gunawan Wibowo',
        'telepon'       => '0811-4455-6677',
        'keahlian'      => 'Mobil',
        'spesialisasi'  => 'Transmisi Matic & CVT',
        'status'        => 'Tidak Aktif',
        'jumlah_servis' => 112,
        'pengalaman'    => '9 Tahun',
        'shift'         => '08.00 – 17.00 WIB',
        'catatan'       => 'Sedang cuti tahunan hingga akhir bulan.',
    ],
    [
        'id'            => 8,
        'kode'          => 'MKN-008',
        'nama'          => 'Yoga Permana',
        'telepon'       => '0878-1122-3344',
        'keahlian'      => 'Motor',
        'spesialisasi'  => 'Ganti Oli & Tune Up Cepat',
        'status'        => 'Tersedia',
        'jumlah_servis' => 121,
        'pengalaman'    => '4 Tahun',
        'shift'         => '09.00 – 18.00 WIB',
        'catatan'       => '',
    ],
    [
        'id'            => 9,
        'kode'          => 'MKN-009',
        'nama'          => 'Bayu Anggara',
        'telepon'       => '0815-9988-7766',
        'keahlian'      => 'Mobil',
        'spesialisasi'  => 'Diagnostik Scanner & ECU',
        'status'        => 'Sedang Bekerja',
        'jumlah_servis' => 105,
        'pengalaman'    => '5 Tahun',
        'shift'         => '08.00 – 17.00 WIB',
        'catatan'       => '',
    ],
    [
        'id'            => 10,
        'kode'          => 'MKN-010',
        'nama'          => 'Surya Saputra',
        'telepon'       => '0856-3322-1100',
        'keahlian'      => 'Motor & Mobil',
        'spesialisasi'  => 'Pengecekan Radiator & Rem',
        'status'        => 'Tidak Aktif',
        'jumlah_servis' => 67,
        'pengalaman'    => '2 Tahun',
        'shift'         => '09.00 – 18.00 WIB',
        'catatan'       => 'Sedang mengikuti pelatihan sertifikasi teknisi.',
    ],
    [
        'id'            => 11,
        'kode'          => 'MKN-011',
        'nama'          => 'Hafiz Maulana',
        'telepon'       => '0822-6677-8899',
        'keahlian'      => 'Motor',
        'spesialisasi'  => 'Karburator & Servis Ringan',
        'status'        => 'Tersedia',
        'jumlah_servis' => 91,
        'pengalaman'    => '3 Tahun',
        'shift'         => '08.00 – 17.00 WIB',
        'catatan'       => '',
    ],
    [
        'id'            => 12,
        'kode'          => 'MKN-012',
        'nama'          => 'Rama Wijaya',
        'telepon'       => '0817-5544-3322',
        'keahlian'      => 'Mobil',
        'spesialisasi'  => 'Suspensi & Pengereman ABS',
        'status'        => 'Tersedia',
        'jumlah_servis' => 118,
        'pengalaman'    => '6 Tahun',
        'shift'         => '08.00 – 17.00 WIB',
        'catatan'       => '',
    ],
];

$totalMekanik = count($mechanics);
$tersedia     = count(array_filter($mechanics, static fn (array $m): bool => strtolower($m['status'] ?? '') === 'tersedia'));
$bekerja      = count(array_filter($mechanics, static fn (array $m): bool => strtolower($m['status'] ?? '') === 'sedang bekerja'));
$tidakAktif   = count(array_filter($mechanics, static fn (array $m): bool => strtolower($m['status'] ?? '') === 'tidak aktif'));
?>

<?= $this->section('styles') ?>
<link href="<?= base_url('assets/css/pelanggan.css') ?>" rel="stylesheet">
<link href="<?= base_url('assets/css/kendaraan.css') ?>" rel="stylesheet">
<link href="<?= base_url('assets/css/mekanik.css') ?>" rel="stylesheet">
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
            <span class="bk-breadcrumb-current" aria-current="page">Mekanik</span>
        </nav>
        <h2 class="bk-welcome-title">Data Mekanik</h2>
        <p class="bk-welcome-subtitle">Kelola tim teknisi motor &amp; mobil, keahlian, ketersediaan, serta jumlah servis yang ditangani.</p>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2">
        <button type="button"
                class="bk-btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#addMechanicModal">
            <i class="bi bi-plus-lg"></i>
            <span>Tambah Mekanik</span>
        </button>
    </div>
</div>

<!-- Ringkasan Statistik Mekanik (Reusable stat_card) -->
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3" id="kpiMekanikTotal">
        <?= view('partials/stat_card', [
            'label'     => 'Total Mekanik',
            'value'     => number_format($totalMekanik, 0, ',', '.'),
            'icon'      => 'bi-person-badge-fill',
            'variant'   => 'navy',
            'trend'     => 'Tim Aktif',
            'trendType' => 'info',
            'meta'      => 'motor & mobil',
        ]) ?>
    </div>
    <div class="col-12 col-sm-6 col-xl-3" id="kpiMekanikTersedia">
        <?= view('partials/stat_card', [
            'label'     => 'Mekanik Tersedia',
            'value'     => number_format($tersedia, 0, ',', '.'),
            'icon'      => 'bi-check-circle-fill',
            'variant'   => 'emerald',
            'trend'     => 'Siap',
            'trendType' => 'up',
            'meta'      => 'siap bertugas',
        ]) ?>
    </div>
    <div class="col-12 col-sm-6 col-xl-3" id="kpiMekanikBekerja">
        <?= view('partials/stat_card', [
            'label'     => 'Sedang Bekerja',
            'value'     => number_format($bekerja, 0, ',', '.'),
            'icon'      => 'bi-tools',
            'variant'   => 'blue',
            'trend'     => 'Aktif',
            'trendType' => 'info',
            'meta'      => 'menangani servis',
        ]) ?>
    </div>
    <div class="col-12 col-sm-6 col-xl-3" id="kpiMekanikNonaktif">
        <?= view('partials/stat_card', [
            'label'     => 'Tidak Aktif',
            'value'     => number_format($tidakAktif, 0, ',', '.'),
            'icon'      => 'bi-pause-circle-fill',
            'variant'   => 'amber',
            'trend'     => 'Off',
            'trendType' => 'down',
            'meta'      => 'cuti / pelatihan',
        ]) ?>
    </div>
</div>

<!-- Card Tabel Data Mekanik -->
<div class="bk-card">
    <div class="bk-card-header">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <div>
                <h3 class="bk-card-title">Daftar Mekanik</h3>
                <p class="bk-card-subtitle">Pantau keahlian, status ketersediaan, dan beban kerja mekanik BengkelKu</p>
            </div>
            <span class="badge rounded-pill ms-1"
                  id="mechanicTotalBadge"
                  style="background: #eff6ff; color: #1e40af; font-size: 0.74rem; font-weight: 600;">
                <?= esc($totalMekanik) ?> mekanik
            </span>
        </div>

        <div class="bk-table-toolbar">
            <div class="bk-search-box">
                <i class="bi bi-search"></i>
                <input type="text"
                       id="mechanicSearchInput"
                       class="bk-search-input"
                       placeholder="Cari nama atau no. telepon..."
                       aria-label="Cari mekanik">
            </div>

            <div class="bk-vehicle-filter-group" role="group" aria-label="Filter keahlian mekanik">
                <button type="button" class="bk-vehicle-filter-btn active" data-skill-filter="all" aria-pressed="true">Semua</button>
                <button type="button" class="bk-vehicle-filter-btn" data-skill-filter="motor" aria-pressed="false">Motor</button>
                <button type="button" class="bk-vehicle-filter-btn" data-skill-filter="mobil" aria-pressed="false">Mobil</button>
            </div>

            <select id="mechanicPageSize"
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
                    <th>Nama Mekanik</th>
                    <th>Nomor Telepon</th>
                    <th>Keahlian</th>
                    <th>Status Ketersediaan</th>
                    <th>Jumlah Servis</th>
                    <th class="text-center" style="width: 145px;">Aksi</th>
                </tr>
            </thead>
            <tbody id="mechanicTableBody">
                <?php foreach (array_slice($mechanics, 0, 8) as $index => $row): ?>
                    <?php
                    $parts    = preg_split('/\s+/', trim($row['nama']));
                    $initials = count($parts) > 1
                        ? strtoupper(substr($parts[0], 0, 1) . substr($parts[count($parts) - 1], 0, 1))
                        : strtoupper(substr($row['nama'], 0, 2));
                    $skillKey = strtolower($row['keahlian'] ?? '');
                    [$skillCls, $skillIcon] = match ($skillKey) {
                        'motor' => ['is-motor', 'bi-bicycle'],
                        'mobil' => ['is-mobil', 'bi-car-front-fill'],
                        default => ['is-both', 'bi-tools'],
                    };
                    $statusKey = strtolower($row['status'] ?? '');
                    $statusCls = match ($statusKey) {
                        'sedang bekerja' => 'bk-avail-bekerja',
                        'tidak aktif'    => 'bk-avail-nonaktif',
                        default          => 'bk-avail-tersedia',
                    };
                    ?>
                    <tr>
                        <td class="fw-semibold text-muted tabular-nums"><?= $index + 1 ?></td>
                        <td>
                            <div class="bk-customer-cell">
                                <div class="bk-customer-avatar"><?= esc($initials) ?></div>
                                <div class="min-w-0">
                                    <div class="bk-customer-name text-truncate"><?= esc($row['nama']) ?></div>
                                    <div class="bk-customer-code"><?= esc($row['kode']) ?> &bull; <?= esc($row['spesialisasi'] ?? 'Umum') ?></div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <a href="tel:<?= esc($row['telepon']) ?>" class="bk-phone-link">
                                <i class="bi bi-telephone text-primary"></i>
                                <span><?= esc($row['telepon']) ?></span>
                            </a>
                        </td>
                        <td>
                            <span class="bk-skill-badge <?= esc($skillCls) ?>">
                                <i class="bi <?= esc($skillIcon) ?>"></i>
                                <span><?= esc($row['keahlian']) ?></span>
                            </span>
                        </td>
                        <td>
                            <span class="bk-avail-badge <?= esc($statusCls) ?>">
                                <span class="dot"></span>
                                <span><?= esc($row['status']) ?></span>
                            </span>
                        </td>
                        <td>
                            <span class="bk-service-count-pill">
                                <i class="bi bi-clipboard2-check text-primary"></i>
                                <span><?= number_format((int) ($row['jumlah_servis'] ?? 0), 0, ',', '.') ?> servis</span>
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="bk-action-group">
                                <button type="button" class="bk-action-btn is-detail" data-action="detail" data-id="<?= esc($row['id']) ?>" title="Lihat detail mekanik" aria-label="Detail <?= esc($row['nama']) ?>">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button type="button" class="bk-action-btn is-edit" data-action="edit" data-id="<?= esc($row['id']) ?>" title="Edit mekanik" aria-label="Edit <?= esc($row['nama']) ?>">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button type="button" class="bk-action-btn is-delete" data-action="delete" data-id="<?= esc($row['id']) ?>" title="Hapus mekanik" aria-label="Hapus <?= esc($row['nama']) ?>">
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
    <div id="mechanicEmptyState" class="bk-empty-state d-none">
        <i class="bi bi-person-badge"></i>
        <div class="fw-semibold text-dark mb-1">Data mekanik tidak ditemukan</div>
        <div style="font-size: 0.8rem;">Coba ubah kata kunci pencarian atau pilih filter keahlian lain.</div>
    </div>

    <!-- Footer & Pagination -->
    <div class="bk-table-footer">
        <span id="mechanicRangeInfo">
            Menampilkan <strong class="text-dark">1–<?= min(8, $totalMekanik) ?></strong>
            dari <strong class="text-dark"><?= $totalMekanik ?></strong> mekanik
        </span>

        <nav aria-label="Navigasi halaman data mekanik">
            <ul class="bk-pagination" id="mechanicPagination"></ul>
        </nav>
    </div>
</div>

<!-- ======================================================================
     Modal 1: Tambah Mekanik
     ====================================================================== -->
<div class="modal fade bk-modal" id="addMechanicModal" tabindex="-1" aria-labelledby="addMechanicModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form class="modal-content needs-validation" id="addMechanicForm" novalidate>
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold text-dark" id="addMechanicModalLabel">Tambah Mekanik Baru</h5>
                    <div class="text-muted" style="font-size: 0.78rem;">Masukkan identitas, keahlian, dan status ketersediaan mekanik.</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label for="addNama" class="form-label bk-form-label">Nama Mekanik <span class="text-danger">*</span></label>
                        <input type="text" class="form-control bk-form-control" id="addNama" placeholder="Contoh: Hendri Kurniawan" required>
                        <div class="invalid-feedback">Nama mekanik wajib diisi.</div>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="addTelepon" class="form-label bk-form-label">Nomor Telepon <span class="text-danger">*</span></label>
                        <input type="tel" class="form-control bk-form-control" id="addTelepon" placeholder="Contoh: 0812-3456-7890" required>
                        <div class="invalid-feedback">Nomor telepon wajib diisi.</div>
                    </div>
                    <div class="col-12 col-md-4">
                        <label for="addKeahlian" class="form-label bk-form-label">Keahlian <span class="text-danger">*</span></label>
                        <select class="form-select bk-form-control" id="addKeahlian" required>
                            <option value="Motor">Motor</option>
                            <option value="Mobil">Mobil</option>
                            <option value="Motor & Mobil">Motor &amp; Mobil</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label for="addStatus" class="form-label bk-form-label">Status Ketersediaan <span class="text-danger">*</span></label>
                        <select class="form-select bk-form-control" id="addStatus" required>
                            <option value="Tersedia">Tersedia</option>
                            <option value="Sedang Bekerja">Sedang Bekerja</option>
                            <option value="Tidak Aktif">Tidak Aktif</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label for="addJumlahServis" class="form-label bk-form-label">Jumlah Servis</label>
                        <input type="number" class="form-control bk-form-control" id="addJumlahServis" min="0" value="0">
                    </div>
                    <div class="col-12 col-md-4">
                        <label for="addSpesialisasi" class="form-label bk-form-label">Spesialisasi</label>
                        <input type="text" class="form-control bk-form-control" id="addSpesialisasi" placeholder="Misal: Injeksi & CVT">
                    </div>
                    <div class="col-12 col-md-4">
                        <label for="addPengalaman" class="form-label bk-form-label">Pengalaman</label>
                        <input type="text" class="form-control bk-form-control" id="addPengalaman" placeholder="Misal: 5 Tahun">
                    </div>
                    <div class="col-12 col-md-4">
                        <label for="addShift" class="form-label bk-form-label">Shift Kerja</label>
                        <input type="text" class="form-control bk-form-control" id="addShift" placeholder="08.00 – 17.00 WIB">
                    </div>
                    <div class="col-12">
                        <label for="addCatatan" class="form-label bk-form-label">Catatan <span class="text-muted fw-normal">(opsional)</span></label>
                        <textarea class="form-control bk-form-control" id="addCatatan" rows="2" placeholder="Catatan sertifikasi, jadwal, atau keterangan tambahan..."></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="bk-btn-outline" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="bk-btn-primary">
                    <i class="bi bi-check2-circle"></i> Simpan Mekanik
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ======================================================================
     Modal 2: Edit Mekanik
     ====================================================================== -->
<div class="modal fade bk-modal" id="editMechanicModal" tabindex="-1" aria-labelledby="editMechanicModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form class="modal-content needs-validation" id="editMechanicForm" novalidate>
            <input type="hidden" id="editMechanicId">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold text-dark" id="editMechanicModalLabel">Edit Data Mekanik</h5>
                    <div class="text-muted" style="font-size: 0.78rem;">
                        Kode Mekanik: <strong class="text-primary" id="editMechanicCodeLabel">-</strong>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label for="editNama" class="form-label bk-form-label">Nama Mekanik <span class="text-danger">*</span></label>
                        <input type="text" class="form-control bk-form-control" id="editNama" required>
                        <div class="invalid-feedback">Nama mekanik wajib diisi.</div>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="editTelepon" class="form-label bk-form-label">Nomor Telepon <span class="text-danger">*</span></label>
                        <input type="tel" class="form-control bk-form-control" id="editTelepon" required>
                        <div class="invalid-feedback">Nomor telepon wajib diisi.</div>
                    </div>
                    <div class="col-12 col-md-4">
                        <label for="editKeahlian" class="form-label bk-form-label">Keahlian <span class="text-danger">*</span></label>
                        <select class="form-select bk-form-control" id="editKeahlian" required>
                            <option value="Motor">Motor</option>
                            <option value="Mobil">Mobil</option>
                            <option value="Motor & Mobil">Motor &amp; Mobil</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label for="editStatus" class="form-label bk-form-label">Status Ketersediaan <span class="text-danger">*</span></label>
                        <select class="form-select bk-form-control" id="editStatus" required>
                            <option value="Tersedia">Tersedia</option>
                            <option value="Sedang Bekerja">Sedang Bekerja</option>
                            <option value="Tidak Aktif">Tidak Aktif</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label for="editJumlahServis" class="form-label bk-form-label">Jumlah Servis</label>
                        <input type="number" class="form-control bk-form-control" id="editJumlahServis" min="0">
                    </div>
                    <div class="col-12 col-md-4">
                        <label for="editSpesialisasi" class="form-label bk-form-label">Spesialisasi</label>
                        <input type="text" class="form-control bk-form-control" id="editSpesialisasi">
                    </div>
                    <div class="col-12 col-md-4">
                        <label for="editPengalaman" class="form-label bk-form-label">Pengalaman</label>
                        <input type="text" class="form-control bk-form-control" id="editPengalaman">
                    </div>
                    <div class="col-12 col-md-4">
                        <label for="editShift" class="form-label bk-form-label">Shift Kerja</label>
                        <input type="text" class="form-control bk-form-control" id="editShift">
                    </div>
                    <div class="col-12">
                        <label for="editCatatan" class="form-label bk-form-label">Catatan <span class="text-muted fw-normal">(opsional)</span></label>
                        <textarea class="form-control bk-form-control" id="editCatatan" rows="2"></textarea>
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
     Modal 3: Detail Mekanik
     ====================================================================== -->
<div class="modal fade bk-modal" id="detailMechanicModal" tabindex="-1" aria-labelledby="detailMechanicModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-dark" id="detailMechanicModalLabel">Detail Mekanik</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="bk-detail-hero flex-wrap">
                    <div class="bk-customer-avatar" id="detailMechInitials">MK</div>
                    <div class="flex-grow-1 min-w-0">
                        <div class="fw-bold text-dark fs-6 text-truncate" id="detailMechName">-</div>
                        <div class="text-muted" style="font-size: 0.78rem;" id="detailMechCode">-</div>
                    </div>
                    <span class="bk-avail-badge bk-avail-tersedia" id="detailMechStatusBadge">
                        <span class="dot"></span>
                        <span>Tersedia</span>
                    </span>
                </div>

                <div class="bk-detail-grid">
                    <div>
                        <div class="bk-detail-label">Nomor Telepon</div>
                        <div class="bk-detail-value tabular-nums" id="detailMechPhone">-</div>
                    </div>
                    <div>
                        <div class="bk-detail-label">Keahlian</div>
                        <div class="bk-detail-value" id="detailMechSkill">-</div>
                    </div>
                    <div>
                        <div class="bk-detail-label">Spesialisasi</div>
                        <div class="bk-detail-value" id="detailMechSpec">-</div>
                    </div>
                    <div>
                        <div class="bk-detail-label">Pengalaman</div>
                        <div class="bk-detail-value" id="detailMechExp">-</div>
                    </div>
                    <div>
                        <div class="bk-detail-label">Jumlah Servis</div>
                        <div class="bk-detail-value text-primary tabular-nums" id="detailMechServices">-</div>
                    </div>
                    <div>
                        <div class="bk-detail-label">Shift Kerja</div>
                        <div class="bk-detail-value" id="detailMechShift">-</div>
                    </div>
                    <div style="grid-column: 1 / -1;">
                        <div class="bk-detail-label">Catatan</div>
                        <div class="text-secondary" style="font-size: 0.84rem;" id="detailMechNotes">-</div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="bk-btn-outline" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="bk-btn-primary" id="detailMechanicToEditBtn">
                    <i class="bi bi-pencil-square"></i> Edit Data
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ======================================================================
     Modal 4: Konfirmasi Hapus Mekanik
     ====================================================================== -->
<div class="modal fade bk-modal" id="deleteMechanicModal" tabindex="-1" aria-labelledby="deleteMechanicModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-body text-center pt-4 pb-3 px-4">
                <div class="bk-delete-icon-wrap">
                    <i class="bi bi-trash3-fill"></i>
                </div>
                <h5 class="fw-bold text-dark mb-1" id="deleteMechanicModalLabel">Hapus Mekanik?</h5>
                <p class="text-muted mb-0" style="font-size: 0.83rem;">
                    Data <strong class="text-dark" id="deleteMechanicName">-</strong>
                    (<span id="deleteMechanicCode">-</span>) akan dihapus dari daftar tampilan.
                </p>
            </div>
            <div class="modal-footer justify-content-center border-0 pt-0 pb-4">
                <button type="button" class="bk-btn-outline" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="bk-btn-danger" id="confirmDeleteMechanicBtn">
                    <i class="bi bi-trash3"></i> Hapus
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Toast Notification -->
<div class="bk-toast-container">
    <div id="mekanikToast" class="toast bk-toast align-items-center" role="status" aria-live="polite" aria-atomic="true">
        <div class="d-flex align-items-center px-3 py-2 gap-2">
            <i class="bi bi-check-circle-fill text-success" id="mekanikToastIcon"></i>
            <div class="flex-grow-1 fw-medium" id="mekanikToastMessage">Berhasil.</div>
            <button type="button" class="btn-close btn-close-sm ms-2" data-bs-dismiss="toast" aria-label="Tutup"></button>
        </div>
    </div>
</div>

<!-- Seed Data JSON untuk Pencarian, Filter, Pagination, dan CRUD Dummy -->
<script id="mechanicsSeedData" type="application/json">
<?= json_encode($mechanics, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>
</script>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/mekanik.js') ?>"></script>
<?= $this->endSection() ?>
