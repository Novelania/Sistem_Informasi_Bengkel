<?= $this->extend('layouts/admin') ?>

<?php
/**
 * Halaman Data Pelanggan — BengkelKu
 *
 * Panduan integrasi backend (CodeIgniter 4 Controller):
 * Kirim array data opsional berikut ke view('pelanggan/index', $data):
 * - $title      : 'Data Pelanggan'
 * - $pageTitle  : 'Data Pelanggan'
 * - $breadcrumb : 'Dashboard / Pelanggan'
 * - $activeMenu : 'pelanggan'
 * - $customers  : daftar pelanggan dari database
 */

$customers = $customers ?? [
    [
        'id'               => 1,
        'kode'             => 'PLG-001',
        'nama'             => 'Budi Santoso',
        'telepon'          => '0812-3456-7890',
        'email'            => 'budi.santoso@email.com',
        'alamat'           => 'Jl. Merdeka No. 45, Kebayoran Baru, Jakarta Selatan',
        'jumlah_kendaraan' => 2,
        'terdaftar'        => 'Jan 2026',
        'catatan'          => 'Pelanggan rutin servis berkala tiap 5.000 km.',
        'kendaraan'        => [
            ['nama' => 'Toyota Avanza 1.5 G', 'jenis' => 'Mobil', 'plat' => 'B 1842 KZT'],
            ['nama' => 'Honda Vario 125', 'jenis' => 'Motor', 'plat' => 'B 3319 PLK'],
        ],
    ],
    [
        'id'               => 2,
        'kode'             => 'PLG-002',
        'nama'             => 'Siti Rahmawati',
        'telepon'          => '0857-9988-1122',
        'email'            => 'siti.rahma@email.com',
        'alamat'           => 'Jl. Kemang Timur No. 12, Mampang Prapatan, Jakarta Selatan',
        'jumlah_kendaraan' => 1,
        'terdaftar'        => 'Feb 2026',
        'catatan'          => 'Preferensi oli sintetik resmi.',
        'kendaraan'        => [
            ['nama' => 'Honda Vario 160', 'jenis' => 'Motor', 'plat' => 'B 4412 TXR'],
        ],
    ],
    [
        'id'               => 3,
        'kode'             => 'PLG-003',
        'nama'             => 'Dimas Saputra',
        'telepon'          => '0813-7765-4321',
        'email'            => 'dimas.saputra@email.com',
        'alamat'           => 'Jl. Margonda Raya No. 108, Beji, Depok',
        'jumlah_kendaraan' => 2,
        'terdaftar'        => 'Feb 2026',
        'catatan'          => '',
        'kendaraan'        => [
            ['nama' => 'Yamaha NMAX Connected', 'jenis' => 'Motor', 'plat' => 'D 5920 UBA'],
            ['nama' => 'Honda Jazz RS', 'jenis' => 'Mobil', 'plat' => 'B 1128 ZKL'],
        ],
    ],
    [
        'id'               => 4,
        'kode'             => 'PLG-004',
        'nama'             => 'Hendra Wijaya',
        'telepon'          => '0811-2233-4455',
        'email'            => 'hendra.wijaya@email.com',
        'alamat'           => 'Jl. Raya Pondok Indah No. 78, Jakarta Selatan',
        'jumlah_kendaraan' => 3,
        'terdaftar'        => 'Mar 2026',
        'catatan'          => 'Konfirmasi via WhatsApp sebelum ganti sparepart.',
        'kendaraan'        => [
            ['nama' => 'Honda HR-V E CVT', 'jenis' => 'Mobil', 'plat' => 'B 2109 SJM'],
            ['nama' => 'Toyota Innova Zenix', 'jenis' => 'Mobil', 'plat' => 'B 8821 RTY'],
            ['nama' => 'Vespa Sprint 150', 'jenis' => 'Motor', 'plat' => 'B 6511 VSP'],
        ],
    ],
    [
        'id'               => 5,
        'kode'             => 'PLG-005',
        'nama'             => 'Nadia Putri Lestari',
        'telepon'          => '0821-6644-3322',
        'email'            => 'nadia.putri@email.com',
        'alamat'           => 'Jl. Pajajaran No. 23, Bogor Tengah, Bogor',
        'jumlah_kendaraan' => 1,
        'terdaftar'        => 'Mar 2026',
        'catatan'          => '',
        'kendaraan'        => [
            ['nama' => 'Honda Beat Street', 'jenis' => 'Motor', 'plat' => 'F 3018 KLP'],
        ],
    ],
    [
        'id'               => 6,
        'kode'             => 'PLG-006',
        'nama'             => 'Fajar Nugroho',
        'telepon'          => '0819-5500-8877',
        'email'            => 'fajar.nugroho@email.com',
        'alamat'           => 'Jl. Cempaka Putih Tengah No. 19, Jakarta Pusat',
        'jumlah_kendaraan' => 2,
        'terdaftar'        => 'Apr 2026',
        'catatan'          => 'Biasa datang pagi hari sebelum jam 09.00 WIB.',
        'kendaraan'        => [
            ['nama' => 'Daihatsu Xenia R', 'jenis' => 'Mobil', 'plat' => 'B 1504 WQH'],
            ['nama' => 'Yamaha Aerox 155', 'jenis' => 'Motor', 'plat' => 'B 4022 MXC'],
        ],
    ],
    [
        'id'               => 7,
        'kode'             => 'PLG-007',
        'nama'             => 'Rina Marlina',
        'telepon'          => '0852-1122-9900',
        'email'            => 'rina.marlina@email.com',
        'alamat'           => 'Jl. Bintaro Utama Sektor 3 No. 56, Tangerang Selatan',
        'jumlah_kendaraan' => 1,
        'terdaftar'        => 'Mei 2026',
        'catatan'          => '',
        'kendaraan'        => [
            ['nama' => 'Suzuki Ertiga GX', 'jenis' => 'Mobil', 'plat' => 'B 2776 PQR'],
        ],
    ],
    [
        'id'               => 8,
        'kode'             => 'PLG-008',
        'nama'             => 'Arif Setiawan',
        'telepon'          => '0878-4433-2211',
        'email'            => 'arif.setiawan@email.com',
        'alamat'           => 'Jl. Fatmawati Raya No. 91, Cilandak, Jakarta Selatan',
        'jumlah_kendaraan' => 2,
        'terdaftar'        => 'Mei 2026',
        'catatan'          => 'Servis khusus motor sport & injeksi.',
        'kendaraan'        => [
            ['nama' => 'Kawasaki Ninja 250', 'jenis' => 'Motor', 'plat' => 'B 6182 GHT'],
            ['nama' => 'Honda PCX 160', 'jenis' => 'Motor', 'plat' => 'B 5190 DFG'],
        ],
    ],
    [
        'id'               => 9,
        'kode'             => 'PLG-009',
        'nama'             => 'Dewi Anggraini',
        'telepon'          => '0812-9087-6543',
        'email'            => 'dewi.anggraini@email.com',
        'alamat'           => 'Jl. Tebet Barat Dalam No. 34, Jakarta Selatan',
        'jumlah_kendaraan' => 1,
        'terdaftar'        => 'Jun 2026',
        'catatan'          => '',
        'kendaraan'        => [
            ['nama' => 'Toyota Yaris Cross', 'jenis' => 'Mobil', 'plat' => 'B 1923 YRS'],
        ],
    ],
    [
        'id'               => 10,
        'kode'             => 'PLG-010',
        'nama'             => 'Agus Salim',
        'telepon'          => '0856-7788-2233',
        'email'            => 'agus.salim@email.com',
        'alamat'           => 'Jl. Kalimalang No. 67, Duren Sawit, Jakarta Timur',
        'jumlah_kendaraan' => 2,
        'terdaftar'        => 'Jul 2026',
        'catatan'          => 'Meminta nota cetak rangkap dua.',
        'kendaraan'        => [
            ['nama' => 'Mitsubishi Xpander', 'jenis' => 'Mobil', 'plat' => 'B 1344 XPN'],
            ['nama' => 'Honda Supra X 125', 'jenis' => 'Motor', 'plat' => 'B 3901 SUP'],
        ],
    ],
    [
        'id'               => 11,
        'kode'             => 'PLG-011',
        'nama'             => 'Putra Mahendra',
        'telepon'          => '0815-6677-8899',
        'email'            => 'putra.mahendra@email.com',
        'alamat'           => 'Jl. Raya Serpong Km. 7 No. 15, Tangerang',
        'jumlah_kendaraan' => 1,
        'terdaftar'        => 'Agu 2026',
        'catatan'          => '',
        'kendaraan'        => [
            ['nama' => 'Honda Civic Turbo', 'jenis' => 'Mobil', 'plat' => 'B 2480 CVC'],
        ],
    ],
    [
        'id'               => 12,
        'kode'             => 'PLG-012',
        'nama'             => 'Larasati Wulandari',
        'telepon'          => '0822-3344-5566',
        'email'            => 'larasati.w@email.com',
        'alamat'           => 'Jl. Sudirman No. 120, Bekasi Barat, Bekasi',
        'jumlah_kendaraan' => 2,
        'terdaftar'        => 'Sep 2026',
        'catatan'          => 'Pengingat servis dikirim via WhatsApp.',
        'kendaraan'        => [
            ['nama' => 'Yamaha Fazzio Hybrid', 'jenis' => 'Motor', 'plat' => 'B 4781 FZZ'],
            ['nama' => 'Daihatsu Terios R', 'jenis' => 'Mobil', 'plat' => 'B 1775 TRS'],
        ],
    ],
    [
        'id'               => 13,
        'kode'             => 'PLG-013',
        'nama'             => 'Rizky Ramadhan',
        'telepon'          => '0813-2211-4455',
        'email'            => 'rizky.ramadhan@email.com',
        'alamat'           => 'Jl. Raya Pasar Minggu No. 40, Jakarta Selatan',
        'jumlah_kendaraan' => 1,
        'terdaftar'        => 'Okt 2026',
        'catatan'          => '',
        'kendaraan'        => [
            ['nama' => 'Honda Scoopy Prestige', 'jenis' => 'Motor', 'plat' => 'B 5541 SCP'],
        ],
    ],
    [
        'id'               => 14,
        'kode'             => 'PLG-014',
        'nama'             => 'Maya Puspitasari',
        'telepon'          => '0817-9900-1122',
        'email'            => 'maya.puspita@email.com',
        'alamat'           => 'Jl. Cipete Raya No. 27, Jakarta Selatan',
        'jumlah_kendaraan' => 1,
        'terdaftar'        => 'Nov 2026',
        'catatan'          => '',
        'kendaraan'        => [
            ['nama' => 'Mazda 2 Sedan', 'jenis' => 'Mobil', 'plat' => 'B 2655 MZD'],
        ],
    ],
    [
        'id'               => 15,
        'kode'             => 'PLG-015',
        'nama'             => 'Wahyu Hidayatullah',
        'telepon'          => '0858-4455-6677',
        'email'            => 'wahyu.h@email.com',
        'alamat'           => 'Jl. Ahmad Yani No. 88, Karawaci, Tangerang',
        'jumlah_kendaraan' => 2,
        'terdaftar'        => 'Des 2026',
        'catatan'          => 'Pelanggan baru dari rekomendasi teman.',
        'kendaraan'        => [
            ['nama' => 'Toyota Raize GR Sport', 'jenis' => 'Mobil', 'plat' => 'B 1998 RZE'],
            ['nama' => 'Honda ADV 160', 'jenis' => 'Motor', 'plat' => 'B 6012 ADV'],
        ],
    ],
];

$totalPelanggan = count($customers);
$totalKendaraan = array_sum(array_map(static fn (array $c): int => (int) ($c['jumlah_kendaraan'] ?? 0), $customers));
$rataKendaraan  = $totalPelanggan > 0 ? number_format($totalKendaraan / $totalPelanggan, 1, ',', '.') : '0';
$pelangganBaru  = count(array_filter($customers, static fn (array $c): bool => str_contains($c['terdaftar'] ?? '', 'Des 2026') || str_contains($c['terdaftar'] ?? '', 'Nov 2026')));
?>

<?= $this->section('styles') ?>
<link href="<?= base_url('assets/css/pelanggan.css') ?>" rel="stylesheet">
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
            <span class="bk-breadcrumb-current" aria-current="page">Pelanggan</span>
        </nav>
        <h2 class="bk-welcome-title">Data Pelanggan</h2>
        <p class="bk-welcome-subtitle">Kelola data pelanggan, kontak, alamat, dan kendaraan terdaftar di BengkelKu.</p>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2">
        <button type="button"
                class="bk-btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#addCustomerModal">
            <i class="bi bi-plus-lg"></i>
            <span>Tambah Pelanggan</span>
        </button>
    </div>
</div>

<!-- Ringkasan KPI Pelanggan (Reusable stat_card) -->
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3" id="kpiTotalPelanggan">
        <?= view('partials/stat_card', [
            'label'     => 'Total Pelanggan',
            'value'     => number_format($totalPelanggan, 0, ',', '.'),
            'icon'      => 'bi-people-fill',
            'variant'   => 'blue',
            'trend'     => '+' . $pelangganBaru,
            'trendType' => 'up',
            'meta'      => 'periode terakhir',
        ]) ?>
    </div>
    <div class="col-12 col-sm-6 col-xl-3" id="kpiTotalKendaraan">
        <?= view('partials/stat_card', [
            'label'     => 'Kendaraan Terdaftar',
            'value'     => number_format($totalKendaraan, 0, ',', '.'),
            'icon'      => 'bi-car-front-fill',
            'variant'   => 'navy',
            'trend'     => 'Aktif',
            'trendType' => 'info',
            'meta'      => 'motor & mobil',
        ]) ?>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <?= view('partials/stat_card', [
            'label'     => 'Pelanggan Baru',
            'value'     => number_format($pelangganBaru, 0, ',', '.'),
            'icon'      => 'bi-person-plus-fill',
            'variant'   => 'emerald',
            'trend'     => '+14%',
            'trendType' => 'up',
            'meta'      => 'vs bulan lalu',
        ]) ?>
    </div>
    <div class="col-12 col-sm-6 col-xl-3" id="kpiRataKendaraan">
        <?= view('partials/stat_card', [
            'label'     => 'Rata-rata Kendaraan',
            'value'     => $rataKendaraan,
            'icon'      => 'bi-speedometer2',
            'variant'   => 'amber',
            'trend'     => 'Unit',
            'trendType' => 'info',
            'meta'      => 'per pelanggan',
        ]) ?>
    </div>
</div>

<!-- Card Tabel Data Pelanggan -->
<div class="bk-card">
    <div class="bk-card-header">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <div>
                <h3 class="bk-card-title">Daftar Pelanggan</h3>
                <p class="bk-card-subtitle">Data pelanggan yang terdaftar dalam sistem BengkelKu</p>
            </div>
            <span class="badge rounded-pill ms-1"
                  id="customerTotalBadge"
                  style="background: #eff6ff; color: #1e40af; font-size: 0.74rem; font-weight: 600;">
                <?= esc($totalPelanggan) ?> pelanggan
            </span>
        </div>

        <div class="bk-table-toolbar">
            <div class="bk-search-box">
                <i class="bi bi-search"></i>
                <input type="text"
                       id="customerSearchInput"
                       class="bk-search-input"
                       placeholder="Cari nama, telepon, alamat..."
                       aria-label="Cari pelanggan">
            </div>

            <select id="customerPageSize"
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
                    <th style="width: 64px;">No.</th>
                    <th>Nama Pelanggan</th>
                    <th>Nomor Telepon</th>
                    <th>Alamat</th>
                    <th>Jumlah Kendaraan</th>
                    <th class="text-center" style="width: 145px;">Aksi</th>
                </tr>
            </thead>
            <tbody id="customerTableBody">
                <?php foreach (array_slice($customers, 0, 8) as $index => $row): ?>
                    <?php
                    $parts    = preg_split('/\s+/', trim($row['nama']));
                    $initials = count($parts) > 1
                        ? strtoupper(substr($parts[0], 0, 1) . substr($parts[count($parts) - 1], 0, 1))
                        : strtoupper(substr($row['nama'], 0, 2));
                    $count    = (int) ($row['jumlah_kendaraan'] ?? 0);
                    ?>
                    <tr>
                        <td class="fw-semibold text-muted tabular-nums"><?= $index + 1 ?></td>
                        <td>
                            <div class="bk-customer-cell">
                                <div class="bk-customer-avatar"><?= esc($initials) ?></div>
                                <div class="min-w-0">
                                    <div class="bk-customer-name text-truncate"><?= esc($row['nama']) ?></div>
                                    <div class="bk-customer-code"><?= esc($row['kode']) ?> &bull; <?= esc($row['terdaftar'] ?? '2026') ?></div>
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
                            <div class="bk-address-text" title="<?= esc($row['alamat']) ?>"><?= esc($row['alamat']) ?></div>
                        </td>
                        <td>
                            <span class="bk-vehicle-count-badge <?= $count === 0 ? 'is-empty' : '' ?>">
                                <i class="bi bi-car-front-fill"></i>
                                <span><?= esc($count) ?> unit</span>
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="bk-action-group">
                                <button type="button" class="bk-action-btn is-detail" data-action="detail" data-id="<?= esc($row['id']) ?>" title="Lihat detail pelanggan" aria-label="Detail <?= esc($row['nama']) ?>">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button type="button" class="bk-action-btn is-edit" data-action="edit" data-id="<?= esc($row['id']) ?>" title="Edit pelanggan" aria-label="Edit <?= esc($row['nama']) ?>">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button type="button" class="bk-action-btn is-delete" data-action="delete" data-id="<?= esc($row['id']) ?>" title="Hapus pelanggan" aria-label="Hapus <?= esc($row['nama']) ?>">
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
    <div id="customerEmptyState" class="bk-empty-state d-none">
        <i class="bi bi-person-x"></i>
        <div class="fw-semibold text-dark mb-1">Data pelanggan tidak ditemukan</div>
        <div style="font-size: 0.8rem;">Coba gunakan kata kunci nama, nomor telepon, atau alamat yang berbeda.</div>
    </div>

    <!-- Footer & Pagination -->
    <div class="bk-table-footer">
        <span id="customerRangeInfo">
            Menampilkan <strong class="text-dark">1–<?= min(8, $totalPelanggan) ?></strong>
            dari <strong class="text-dark"><?= $totalPelanggan ?></strong> pelanggan
        </span>

        <nav aria-label="Navigasi halaman data pelanggan">
            <ul class="bk-pagination" id="customerPagination"></ul>
        </nav>
    </div>
</div>

<!-- ======================================================================
     Modal 1: Tambah Pelanggan
     ====================================================================== -->
<div class="modal fade bk-modal" id="addCustomerModal" tabindex="-1" aria-labelledby="addCustomerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form class="modal-content needs-validation" id="addCustomerForm" novalidate>
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold text-dark" id="addCustomerModalLabel">Tambah Pelanggan Baru</h5>
                    <div class="text-muted" style="font-size: 0.78rem;">Lengkapi informasi kontak dan alamat pelanggan.</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label for="addNama" class="form-label bk-form-label">Nama Pelanggan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control bk-form-control" id="addNama" placeholder="Contoh: Andi Gunawan" required>
                        <div class="invalid-feedback">Nama pelanggan wajib diisi.</div>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="addTelepon" class="form-label bk-form-label">Nomor Telepon <span class="text-danger">*</span></label>
                        <input type="tel" class="form-control bk-form-control" id="addTelepon" placeholder="Contoh: 0812-3456-7890" required>
                        <div class="invalid-feedback">Nomor telepon wajib diisi.</div>
                    </div>
                    <div class="col-12 col-md-8">
                        <label for="addEmail" class="form-label bk-form-label">Email <span class="text-muted fw-normal">(opsional)</span></label>
                        <input type="email" class="form-control bk-form-control" id="addEmail" placeholder="Contoh: andi@email.com">
                        <div class="invalid-feedback">Format email tidak valid.</div>
                    </div>
                    <div class="col-12 col-md-4">
                        <label for="addJumlahKendaraan" class="form-label bk-form-label">Jumlah Kendaraan</label>
                        <input type="number" class="form-control bk-form-control" id="addJumlahKendaraan" min="0" value="1">
                    </div>
                    <div class="col-12">
                        <label for="addAlamat" class="form-label bk-form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                        <textarea class="form-control bk-form-control" id="addAlamat" rows="2" placeholder="Masukkan alamat lengkap pelanggan..." required></textarea>
                        <div class="invalid-feedback">Alamat lengkap wajib diisi.</div>
                    </div>
                    <div class="col-12">
                        <label for="addCatatan" class="form-label bk-form-label">Catatan <span class="text-muted fw-normal">(opsional)</span></label>
                        <textarea class="form-control bk-form-control" id="addCatatan" rows="2" placeholder="Catatan tambahan (misal preferensi oli/servis)..."></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="bk-btn-outline" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="bk-btn-primary">
                    <i class="bi bi-check2-circle"></i> Simpan Pelanggan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ======================================================================
     Modal 2: Edit Pelanggan
     ====================================================================== -->
<div class="modal fade bk-modal" id="editCustomerModal" tabindex="-1" aria-labelledby="editCustomerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form class="modal-content needs-validation" id="editCustomerForm" novalidate>
            <input type="hidden" id="editCustomerId">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold text-dark" id="editCustomerModalLabel">Edit Data Pelanggan</h5>
                    <div class="text-muted" style="font-size: 0.78rem;">
                        Kode Pelanggan: <strong class="text-primary" id="editCustomerCodeLabel">-</strong>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label for="editNama" class="form-label bk-form-label">Nama Pelanggan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control bk-form-control" id="editNama" required>
                        <div class="invalid-feedback">Nama pelanggan wajib diisi.</div>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="editTelepon" class="form-label bk-form-label">Nomor Telepon <span class="text-danger">*</span></label>
                        <input type="tel" class="form-control bk-form-control" id="editTelepon" required>
                        <div class="invalid-feedback">Nomor telepon wajib diisi.</div>
                    </div>
                    <div class="col-12 col-md-8">
                        <label for="editEmail" class="form-label bk-form-label">Email <span class="text-muted fw-normal">(opsional)</span></label>
                        <input type="email" class="form-control bk-form-control" id="editEmail">
                        <div class="invalid-feedback">Format email tidak valid.</div>
                    </div>
                    <div class="col-12 col-md-4">
                        <label for="editJumlahKendaraan" class="form-label bk-form-label">Jumlah Kendaraan</label>
                        <input type="number" class="form-control bk-form-control" id="editJumlahKendaraan" min="0">
                    </div>
                    <div class="col-12">
                        <label for="editAlamat" class="form-label bk-form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                        <textarea class="form-control bk-form-control" id="editAlamat" rows="2" required></textarea>
                        <div class="invalid-feedback">Alamat lengkap wajib diisi.</div>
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
     Modal 3: Detail Pelanggan
     ====================================================================== -->
<div class="modal fade bk-modal" id="detailCustomerModal" tabindex="-1" aria-labelledby="detailCustomerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-dark" id="detailCustomerModalLabel">Detail Pelanggan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="bk-detail-hero">
                    <div class="bk-customer-avatar" id="detailCustInitials">PL</div>
                    <div class="flex-grow-1 min-w-0">
                        <div class="fw-bold text-dark fs-6 text-truncate" id="detailCustName">-</div>
                        <div class="text-muted" style="font-size: 0.78rem;">
                            <span id="detailCustCode">-</span> &bull; Terdaftar <span id="detailCustJoined">-</span>
                        </div>
                    </div>
                    <span class="bk-vehicle-count-badge" id="detailCustVehicleCount">0 unit</span>
                </div>

                <div class="bk-detail-grid mb-3">
                    <div>
                        <div class="bk-detail-label">Nomor Telepon</div>
                        <div class="bk-detail-value tabular-nums" id="detailCustPhone">-</div>
                    </div>
                    <div>
                        <div class="bk-detail-label">Email</div>
                        <div class="bk-detail-value text-break" id="detailCustEmail">-</div>
                    </div>
                    <div style="grid-column: 1 / -1;">
                        <div class="bk-detail-label">Alamat</div>
                        <div class="bk-detail-value fw-medium" id="detailCustAddress">-</div>
                    </div>
                    <div style="grid-column: 1 / -1;">
                        <div class="bk-detail-label">Catatan</div>
                        <div class="text-secondary" style="font-size: 0.84rem;" id="detailCustNotes">-</div>
                    </div>
                </div>

                <div>
                    <div class="bk-detail-label">Kendaraan Terdaftar</div>
                    <div class="bk-vehicle-list" id="detailCustVehicles"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="bk-btn-outline" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="bk-btn-primary" id="detailToEditBtn">
                    <i class="bi bi-pencil-square"></i> Edit Data
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ======================================================================
     Modal 4: Konfirmasi Hapus Pelanggan
     ====================================================================== -->
<div class="modal fade bk-modal" id="deleteCustomerModal" tabindex="-1" aria-labelledby="deleteCustomerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-body text-center pt-4 pb-3 px-4">
                <div class="bk-delete-icon-wrap">
                    <i class="bi bi-trash3-fill"></i>
                </div>
                <h5 class="fw-bold text-dark mb-1" id="deleteCustomerModalLabel">Hapus Pelanggan?</h5>
                <p class="text-muted mb-0" style="font-size: 0.83rem;">
                    Data <strong class="text-dark" id="deleteCustomerName">-</strong>
                    (<span id="deleteCustomerCode">-</span>) akan dihapus dari daftar tampilan.
                </p>
            </div>
            <div class="modal-footer justify-content-center border-0 pt-0 pb-4">
                <button type="button" class="bk-btn-outline" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="bk-btn-danger" id="confirmDeleteCustomerBtn">
                    <i class="bi bi-trash3"></i> Hapus
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Toast Notification -->
<div class="bk-toast-container">
    <div id="pelangganToast" class="toast bk-toast align-items-center" role="status" aria-live="polite" aria-atomic="true">
        <div class="d-flex align-items-center px-3 py-2 gap-2">
            <i class="bi bi-check-circle-fill text-success" id="pelangganToastIcon"></i>
            <div class="flex-grow-1 fw-medium" id="pelangganToastMessage">Berhasil.</div>
            <button type="button" class="btn-close btn-close-sm ms-2" data-bs-dismiss="toast" aria-label="Tutup"></button>
        </div>
    </div>
</div>

<!-- Seed Data JSON untuk Pencarian, Pagination, dan CRUD Dummy -->
<script id="customersSeedData" type="application/json">
<?= json_encode($customers, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>
</script>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/pelanggan.js') ?>"></script>
<?= $this->endSection() ?>
