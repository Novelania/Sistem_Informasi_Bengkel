<?= $this->extend('layouts/admin') ?>

<?php
$serviceCatalog = $serviceCatalog ?? [
    [
        'id' => 1,
        'kode' => 'JS-001',
        'nama' => 'Servis Ringan Motor',
        'kategori' => 'Motor',
        'durasi' => '30 Menit',
        'harga' => 50000,
        'status' => 'Aktif',
    ],
    [
        'id' => 2,
        'kode' => 'JS-002',
        'nama' => 'Servis Lengkap Motor',
        'kategori' => 'Motor',
        'durasi' => '90 Menit',
        'harga' => 150000,
        'status' => 'Aktif',
    ],
    [
        'id' => 3,
        'kode' => 'JS-003',
        'nama' => 'Ganti Oli Motor',
        'kategori' => 'Motor',
        'durasi' => '15 Menit',
        'harga' => 25000,
        'status' => 'Aktif',
    ],
    [
        'id' => 4,
        'kode' => 'JS-004',
        'nama' => 'Servis Berkala Mobil',
        'kategori' => 'Mobil',
        'durasi' => '120 Menit',
        'harga' => 350000,
        'status' => 'Aktif',
    ],
    [
        'id' => 5,
        'kode' => 'JS-005',
        'nama' => 'Tune Up Mobil',
        'kategori' => 'Mobil',
        'durasi' => '90 Menit',
        'harga' => 250000,
        'status' => 'Aktif',
    ],
    [
        'id' => 6,
        'kode' => 'JS-006',
        'nama' => 'Pemeriksaan Rem',
        'kategori' => 'Motor & Mobil',
        'durasi' => '45 Menit',
        'harga' => 75000,
        'status' => 'Nonaktif',
    ],
];

$totalJasa = count($serviceCatalog);
$totalAktif = count(array_filter($serviceCatalog, fn($s) => $s['status'] === 'Aktif'));
$totalNonaktif = count(array_filter($serviceCatalog, fn($s) => $s['status'] === 'Nonaktif'));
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
            Kelola katalog layanan, kategori kendaraan, durasi, dan harga jasa bengkel.
        </p>
    </div>

    <button type="button" class="bk-btn-primary" data-bs-toggle="modal" data-bs-target="#addServiceModal">
        <i class="bi bi-plus-lg"></i>
        <span>Tambah Jasa</span>
    </button>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-4" id="kpiJasaTotal">
        <?= view('partials/stat_card', [
            'label' => 'Total Jasa',
            'value' => $totalJasa,
            'icon' => 'bi-clipboard2-check-fill',
            'variant' => 'navy',
            'trend' => 'Katalog',
            'trendType' => 'info',
            'meta' => 'seluruh layanan',
        ]) ?>
    </div>

    <div class="col-12 col-sm-6 col-xl-4" id="kpiJasaAktif">
        <?= view('partials/stat_card', [
            'label' => 'Jasa Aktif',
            'value' => $totalAktif,
            'icon' => 'bi-check-circle-fill',
            'variant' => 'emerald',
            'trend' => 'Tersedia',
            'trendType' => 'up',
            'meta' => 'dapat digunakan',
        ]) ?>
    </div>

    <div class="col-12 col-sm-6 col-xl-4" id="kpiJasaNonaktif">
        <?= view('partials/stat_card', [
            'label' => 'Jasa Nonaktif',
            'value' => $totalNonaktif,
            'icon' => 'bi-pause-circle-fill',
            'variant' => 'amber',
            'trend' => 'Dinonaktifkan',
            'trendType' => 'down',
            'meta' => 'tidak tersedia',
        ]) ?>
    </div>
</div>

<div class="bk-card">
    <div class="bk-card-header">
        <div>
            <h3 class="bk-card-title">Daftar Katalog Jasa</h3>
            <p class="bk-card-subtitle">
                Daftar layanan servis motor dan mobil BengkelKu.
            </p>
        </div>

        <div class="bk-table-toolbar">
            <div class="bk-search-box">
                <i class="bi bi-search"></i>
                <input type="text" id="serviceSearchInput" class="bk-search-input"
                    placeholder="Cari nama atau kode jasa...">
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table bk-table align-middle mb-0">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode Jasa</th>
                    <th>Nama Jasa</th>
                    <th>Kategori Kendaraan</th>
                    <th>Durasi</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody id="serviceTableBody">
                <?php foreach ($serviceCatalog as $index => $service): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>

                        <td>
                            <span class="bk-service-code">
                                <?= esc($service['kode']) ?>
                            </span>
                        </td>

                        <td class="fw-semibold">
                            <?= esc($service['nama']) ?>
                        </td>

                        <td>
                            <span
                                class="bk-cat-badge <?= $service['kategori'] === 'Motor' ? 'is-motor' : ($service['kategori'] === 'Mobil' ? 'is-mobil' : 'is-both') ?>">
                                <i class="bi bi-tools"></i>
                                <?= esc($service['kategori']) ?>
                            </span>
                        </td>

                        <td>
                            <span class="bk-duration-badge">
                                <i class="bi bi-clock"></i>
                                <?= esc($service['durasi']) ?>
                            </span>
                        </td>

                        <td>
                            <span class="bk-price-text">
                                Rp <?= number_format($service['harga'], 0, ',', '.') ?>
                            </span>
                        </td>

                        <td>
                            <span
                                class="bk-active-badge <?= $service['status'] === 'Aktif' ? 'is-aktif' : 'is-nonaktif' ?>">
                                <span class="dot"></span>
                                <?= esc($service['status']) ?>
                            </span>
                        </td>

                        <td class="text-center">
                            <div class="bk-action-group">
                                <button type="button" class="bk-action-btn is-edit" title="Edit jasa">
                                    <i class="bi bi-pencil"></i>
                                </button>

                                <button type="button" class="bk-action-btn is-delete" title="Hapus jasa">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (empty($serviceCatalog)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            Belum ada katalog jasa servis.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Jasa Servis -->
<div class="modal fade bk-modal" id="addServiceModal" tabindex="-1" aria-labelledby="addServiceModalLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content needs-validation" id="addServiceForm" novalidate>

            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold text-dark" id="addServiceModalLabel">
                        Tambah Jasa Servis
                    </h5>
                    <p class="text-muted mb-0" style="font-size: 0.78rem;">
                        Masukkan informasi layanan servis baru.
                    </p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body">
                <div class="row g-3">

                    <div class="col-12">
                        <label class="form-label bk-form-label" for="addServiceCode">
                            Kode Jasa
                        </label>
                        <input type="text" class="form-control bk-form-control" id="addServiceCode" value="Otomatis"
                            readonly>
                    </div>

                    <div class="col-12">
                        <label class="form-label bk-form-label" for="addServiceName">
                            Nama Jasa <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control bk-form-control" id="addServiceName"
                            placeholder="Contoh: Servis Ringan Motor" required>
                        <div class="invalid-feedback">Nama jasa wajib diisi.</div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label bk-form-label" for="addServiceCategory">
                            Kategori Kendaraan <span class="text-danger">*</span>
                        </label>
                        <select class="form-select bk-form-control" id="addServiceCategory" required>
                            <option value="">Pilih kategori</option>
                            <option value="Motor">Motor</option>
                            <option value="Mobil">Mobil</option>
                            <option value="Motor & Mobil">Motor & Mobil</option>
                        </select>
                        <div class="invalid-feedback">Pilih kategori kendaraan.</div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label bk-form-label" for="addServiceDuration">
                            Durasi <span class="text-danger">*</span>
                        </label>
                        <input type="number" class="form-control bk-form-control" id="addServiceDuration" min="1"
                            placeholder="Contoh: 30" required>
                        <div class="invalid-feedback">Masukkan durasi pengerjaan.</div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label bk-form-label" for="addServicePrice">
                            Harga Jasa (Rp) <span class="text-danger">*</span>
                        </label>
                        <input type="number" class="form-control bk-form-control" id="addServicePrice" min="0"
                            placeholder="Contoh: 50000" required>
                        <div class="invalid-feedback">Masukkan harga jasa.</div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label bk-form-label" for="addServiceStatus">
                            Status
                        </label>
                        <select class="form-select bk-form-control" id="addServiceStatus">
                            <option value="Aktif">Aktif</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                    </div>

                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="bk-btn-outline" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="bk-btn-primary">
                    <i class="bi bi-check2-circle"></i>
                    Simpan Jasa
                </button>
            </div>

        </form>
    </div>
</div>


<!-- Modal Detail Jasa Servis -->
<div class="modal fade bk-modal" id="detailServiceModal" tabindex="-1" aria-labelledby="detailServiceModalLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold text-dark" id="detailServiceModalLabel">
                        Detail Jasa Servis
                    </h5>
                    <p class="text-muted mb-0" style="font-size: 0.78rem;">
                        Informasi lengkap layanan bengkel.
                    </p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body">
                <div class="bk-detail-hero">
                    <div class="bk-customer-avatar">
                        <i class="bi bi-tools"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-bold text-dark" id="detailJasaNama">-</div>
                        <div class="text-muted" id="detailJasaKode">-</div>
                    </div>
                    <span class="bk-active-badge is-aktif" id="detailJasaStatusBadge">
                        <span class="dot"></span>
                        <span>Aktif</span>
                    </span>
                </div>

                <div class="bk-detail-grid mt-4">
                    <div>
                        <div class="bk-detail-label">Kategori Kendaraan</div>
                        <div class="bk-detail-value" id="detailJasaKategori">-</div>
                    </div>

                    <div>
                        <div class="bk-detail-label">Durasi Pengerjaan</div>
                        <div class="bk-detail-value" id="detailJasaEstimasi">-</div>
                    </div>

                    <div>
                        <div class="bk-detail-label">Harga Jasa</div>
                        <div class="bk-detail-value text-primary" id="detailJasaHarga">-</div>
                    </div>

                    <div style="grid-column: 1 / -1;">
                        <div class="bk-detail-label">Deskripsi</div>
                        <div class="text-secondary" id="detailJasaDeskripsi">
                            Tidak ada deskripsi tambahan.
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="bk-btn-outline" data-bs-dismiss="modal">Tutup</button>

                <button type="button" class="bk-btn-primary" id="detailServiceToEditBtn">
                    <i class="bi bi-pencil-square"></i>
                    Edit Jasa
                </button>
            </div>

        </div>
    </div>
</div>


<!-- Modal Edit Jasa Servis -->
<div class="modal fade bk-modal" id="editServiceModal" tabindex="-1" aria-labelledby="editServiceModalLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content needs-validation" id="editServiceForm" novalidate>

            <input type="hidden" id="editServiceId">

            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold text-dark" id="editServiceModalLabel">
                        Edit Jasa Servis
                    </h5>
                    <p class="text-muted mb-0" style="font-size: 0.78rem;">
                        Perbarui informasi layanan servis.
                    </p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body">
                <div class="row g-3">

                    <div class="col-12">
                        <label class="form-label bk-form-label">Kode Jasa</label>
                        <input type="text" class="form-control bk-form-control" id="editKode" readonly>
                    </div>

                    <div class="col-12">
                        <label class="form-label bk-form-label">Nama Jasa *</label>
                        <input type="text" class="form-control bk-form-control" id="editNama" required>
                        <div class="invalid-feedback">Nama jasa wajib diisi.</div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label bk-form-label">Kategori Kendaraan *</label>
                        <select class="form-select bk-form-control" id="editKategori" required>
                            <option value="Motor">Motor</option>
                            <option value="Mobil">Mobil</option>
                            <option value="Motor & Mobil">Motor & Mobil</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label bk-form-label">Durasi (Menit) *</label>
                        <input type="number" class="form-control bk-form-control" id="editEstimasi" min="1" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label bk-form-label">Harga Jasa (Rp) *</label>
                        <input type="number" class="form-control bk-form-control" id="editHarga" min="0" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label bk-form-label">Status</label>
                        <select class="form-select bk-form-control" id="editStatus">
                            <option value="Aktif">Aktif</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label bk-form-label">Deskripsi</label>
                        <textarea class="form-control bk-form-control" id="editDeskripsi" rows="3"
                            placeholder="Deskripsi layanan servis..."></textarea>
                    </div>

                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="bk-btn-outline" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="bk-btn-primary">
                    <i class="bi bi-check2-circle"></i>
                    Simpan Perubahan
                </button>
            </div>

        </form>
    </div>
</div>


<!-- Modal Hapus Jasa Servis -->
<div class="modal fade bk-modal" id="deleteServiceModal" tabindex="-1" aria-labelledby="deleteServiceModalLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="deleteServiceModalLabel">
                    Hapus Jasa Servis
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body text-center">
                <div class="mb-3 text-danger">
                    <i class="bi bi-trash3" style="font-size: 2.5rem;"></i>
                </div>

                <p class="mb-1">Apakah kamu yakin ingin menghapus jasa ini?</p>

                <div class="fw-bold text-dark" id="deleteServiceName">-</div>
                <div class="text-muted small" id="deleteServiceCode">-</div>

                <p class="text-muted small mt-3 mb-0">
                    Tindakan ini tidak dapat dibatalkan.
                </p>
            </div>

            <div class="modal-footer justify-content-center">
                <button type="button" class="bk-btn-outline" data-bs-dismiss="modal">Batal</button>

                <button type="button" class="btn btn-danger" id="confirmDeleteServiceBtn">
                    <i class="bi bi-trash3"></i>
                    Hapus Jasa
                </button>
            </div>

        </div>
    </div>
</div>

<script id="servicesSeedData" type="application/json">
<?= json_encode($serviceCatalog, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>
</script>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/jasa-servis.js') ?>"></script>
<?= $this->endSection() ?>