<?= $this->extend('layouts/admin') ?>

<?php
/**
 * Dashboard Admin — BengkelKu
 *
 * Panduan integrasi backend (CodeIgniter 4 Controller):
 * Kirim array data opsional berikut ke view('dashboard/index', $data).
 * Jika belum dikirim, view akan otomatis memakai data dummy di bawah.
 *
 * - $stats           : array berisi ringkasan 4 kartu KPI
 * - $revenueChart    : array data grafik pendapatan ('7d', '30d', '12m')
 * - $statusBreakdown : array jumlah antrean per status ['antre', 'dikerjakan', 'selesai']
 * - $activeMechanics : array daftar mekanik aktif
 * - $recentQueues    : array daftar antrean servis terbaru
 */

$stats = $stats ?? [
    'total_pelanggan'     => 1284,
    'pelanggan_trend'     => '+12%',
    'total_kendaraan'     => 1642,
    'kendaraan_trend'     => '+8%',
    'antrean_servis'      => 14,
    'antrean_dikerjakan'  => 6,
    'pendapatan_hari_ini' => 4850000,
    'pendapatan_trend'    => '+18%',
];

$revenueChart = $revenueChart ?? [
    '7d' => [
        'labels' => ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
        'values' => [3250000, 4120000, 3890000, 5240000, 4680000, 6150000, 4850000],
    ],
    '30d' => [
        'labels' => ['Mg 1', 'Mg 2', 'Mg 3', 'Mg 4'],
        'values' => [24600000, 28950000, 31400000, 32180000],
    ],
    '12m' => [
        'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
        'values' => [
            72500000, 68900000, 81200000, 77400000, 85600000, 91300000,
            88700000, 94500000, 90200000, 98400000, 102800000, 114600000,
        ],
    ],
];

$recentQueues = $recentQueues ?? [
    [
        'kode'      => 'SRV-2026-0142',
        'waktu'     => '10:45 WIB',
        'pelanggan' => 'Budi Santoso',
        'telepon'   => '0812-3456-7890',
        'kendaraan' => 'Toyota Avanza 1.5 G',
        'jenis'     => 'Mobil',
        'plat'      => 'B 1842 KZT',
        'layanan'   => 'Servis Berkala & Ganti Oli',
        'mekanik'   => 'Andi Pratama',
        'estimasi'  => 650000,
        'status'    => 'Dikerjakan',
    ],
    [
        'kode'      => 'SRV-2026-0141',
        'waktu'     => '10:20 WIB',
        'pelanggan' => 'Siti Rahmawati',
        'telepon'   => '0857-9988-1122',
        'kendaraan' => 'Honda Vario 160',
        'jenis'     => 'Motor',
        'plat'      => 'B 4412 TXR',
        'layanan'   => 'Tune Up & Cek CVT',
        'mekanik'   => 'Rizal Hidayat',
        'estimasi'  => 185000,
        'status'    => 'Dikerjakan',
    ],
    [
        'kode'      => 'SRV-2026-0140',
        'waktu'     => '10:05 WIB',
        'pelanggan' => 'Dimas Saputra',
        'telepon'   => '0813-7765-4321',
        'kendaraan' => 'Yamaha NMAX Connected',
        'jenis'     => 'Motor',
        'plat'      => 'D 5920 UBA',
        'layanan'   => 'Ganti Kampas Rem Depan',
        'mekanik'   => 'Menunggu',
        'estimasi'  => 140000,
        'status'    => 'Antre',
    ],
    [
        'kode'      => 'SRV-2026-0139',
        'waktu'     => '09:40 WIB',
        'pelanggan' => 'Hendra Wijaya',
        'telepon'   => '0811-2233-4455',
        'kendaraan' => 'Honda HR-V E CVT',
        'jenis'     => 'Mobil',
        'plat'      => 'B 2109 SJM',
        'layanan'   => 'Spooring, Balancing & AC',
        'mekanik'   => 'Dedi Kurniawan',
        'estimasi'  => 890000,
        'status'    => 'Selesai',
    ],
    [
        'kode'      => 'SRV-2026-0138',
        'waktu'     => '09:15 WIB',
        'pelanggan' => 'Nadia Putri Lestari',
        'telepon'   => '0821-6644-3322',
        'kendaraan' => 'Honda Beat Street',
        'jenis'     => 'Motor',
        'plat'      => 'F 3018 KLP',
        'layanan'   => 'Ganti Oli & Aki',
        'mekanik'   => 'Menunggu',
        'estimasi'  => 310000,
        'status'    => 'Antre',
    ],
    [
        'kode'      => 'SRV-2026-0137',
        'waktu'     => '08:50 WIB',
        'pelanggan' => 'Fajar Nugroho',
        'telepon'   => '0819-5500-8877',
        'kendaraan' => 'Daihatsu Xenia R',
        'jenis'     => 'Mobil',
        'plat'      => 'B 1504 WQH',
        'layanan'   => 'Overhaul Rem & Radiator',
        'mekanik'   => 'Andi Pratama',
        'estimasi'  => 1250000,
        'status'    => 'Dikerjakan',
    ],
    [
        'kode'      => 'SRV-2026-0136',
        'waktu'     => '08:30 WIB',
        'pelanggan' => 'Rina Marlina',
        'telepon'   => '0852-1122-9900',
        'kendaraan' => 'Suzuki Ertiga GX',
        'jenis'     => 'Mobil',
        'plat'      => 'B 2776 PQR',
        'layanan'   => 'Ganti Filter Udara & Oli',
        'mekanik'   => 'Dedi Kurniawan',
        'estimasi'  => 540000,
        'status'    => 'Selesai',
    ],
    [
        'kode'      => 'SRV-2026-0135',
        'waktu'     => '08:10 WIB',
        'pelanggan' => 'Arif Setiawan',
        'telepon'   => '0878-4433-2211',
        'kendaraan' => 'Kawasaki Ninja 250',
        'jenis'     => 'Motor',
        'plat'      => 'B 6182 GHT',
        'layanan'   => 'Servis Injeksi & Rantai',
        'mekanik'   => 'Rizal Hidayat',
        'estimasi'  => 420000,
        'status'    => 'Selesai',
    ],
];

$statusBreakdown = $statusBreakdown ?? [
    'antre'      => 4,
    'dikerjakan' => 6,
    'selesai'    => 12,
];

$activeMechanics = $activeMechanics ?? [
    [
        'initials' => 'AP',
        'name'     => 'Andi Pratama',
        'role'     => 'Spesialis Mesin Mobil',
        'tasks'    => '2 unit aktif',
    ],
    [
        'initials' => 'RH',
        'name'     => 'Rizal Hidayat',
        'role'     => 'Teknisi Motor & Injeksi',
        'tasks'    => '2 unit aktif',
    ],
    [
        'initials' => 'DK',
        'name'     => 'Dedi Kurniawan',
        'role'     => 'Spesialis Kaki-kaki & AC',
        'tasks'    => '2 unit aktif',
    ],
];

$totalBreakdown = max(1, array_sum($statusBreakdown));
$todayLabel     = date('d M Y');
?>

<?= $this->section('content') ?>
<!-- Welcome Header Bar -->
<div class="bk-welcome-bar">
    <div>
        <h2 class="bk-welcome-title">Ringkasan Operasional Bengkel</h2>
        <p class="bk-welcome-subtitle">Pantau statistik pelanggan, kendaraan, antrean servis, dan pendapatan BengkelKu hari ini.</p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <span class="bk-date-chip">
            <i class="bi bi-calendar3 text-primary"></i>
            <?= esc($todayLabel) ?>
        </span>
        <a href="<?= site_url('transaksi-servis') ?>" class="bk-btn-primary">
            <i class="bi bi-plus-lg"></i>
            <span>Servis Baru</span>
        </a>
    </div>
</div>

<!-- Row 1: KPI Statistic Cards -->
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <?= view('partials/stat_card', [
            'label'     => 'Total Pelanggan',
            'value'     => number_format((int) $stats['total_pelanggan'], 0, ',', '.'),
            'icon'      => 'bi-people-fill',
            'variant'   => 'blue',
            'trend'     => $stats['pelanggan_trend'],
            'trendType' => 'up',
            'meta'      => 'vs bulan lalu',
        ]) ?>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <?= view('partials/stat_card', [
            'label'     => 'Total Kendaraan',
            'value'     => number_format((int) $stats['total_kendaraan'], 0, ',', '.'),
            'icon'      => 'bi-car-front-fill',
            'variant'   => 'navy',
            'trend'     => $stats['kendaraan_trend'],
            'trendType' => 'up',
            'meta'      => 'motor & mobil',
        ]) ?>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <?= view('partials/stat_card', [
            'label'     => 'Antrean Servis',
            'value'     => number_format((int) $stats['antrean_servis'], 0, ',', '.'),
            'icon'      => 'bi-hourglass-split',
            'variant'   => 'amber',
            'trend'     => (int) $stats['antrean_dikerjakan'] . ' dikerjakan',
            'trendType' => 'info',
            'meta'      => 'hari ini',
        ]) ?>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <?= view('partials/stat_card', [
            'label'     => 'Pendapatan Hari Ini',
            'value'     => 'Rp ' . number_format((int) $stats['pendapatan_hari_ini'], 0, ',', '.'),
            'icon'      => 'bi-wallet2',
            'variant'   => 'emerald',
            'trend'     => $stats['pendapatan_trend'],
            'trendType' => 'up',
            'meta'      => 'vs kemarin',
        ]) ?>
    </div>
</div>

<!-- Row 2: Revenue Chart + Status Breakdown / Mechanics -->
<div class="row g-3 mb-4">
    <!-- Grafik Pendapatan -->
    <div class="col-12 col-xl-8">
        <div class="bk-card h-100">
            <div class="bk-card-header">
                <div>
                    <h3 class="bk-card-title">Grafik Pendapatan</h3>
                    <p class="bk-card-subtitle">Tren pemasukan servis jasa &amp; sparepart</p>
                </div>
                <div class="bk-period-pills" role="group" aria-label="Pilih periode grafik pendapatan">
                    <button type="button" class="bk-period-btn active" data-chart-period="7d" aria-pressed="true">7 Hari</button>
                    <button type="button" class="bk-period-btn" data-chart-period="30d" aria-pressed="false">30 Hari</button>
                    <button type="button" class="bk-period-btn" data-chart-period="12m" aria-pressed="false">12 Bulan</button>
                </div>
            </div>
            <div class="bk-card-body">
                <div class="bk-chart-summary">
                    <div class="bk-chart-metric">
                        <div class="bk-chart-metric-label">Total Periode</div>
                        <div class="bk-chart-metric-value" id="chartTotalValue">-</div>
                    </div>
                    <div class="bk-chart-metric">
                        <div class="bk-chart-metric-label">Rata-rata</div>
                        <div class="bk-chart-metric-value" id="chartAvgValue">-</div>
                    </div>
                    <div class="bk-chart-metric">
                        <div class="bk-chart-metric-label">Tertinggi</div>
                        <div class="bk-chart-metric-value" id="chartPeakValue">-</div>
                    </div>
                </div>
                <div class="bk-chart-container">
                    <canvas id="revenueChart" aria-label="Grafik pendapatan BengkelKu"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Status Antrean & Mekanik Aktif -->
    <div class="col-12 col-xl-4">
        <div class="d-flex flex-column gap-3 h-100">
            <div class="bk-card">
                <div class="bk-card-header">
                    <div>
                        <h3 class="bk-card-title">Status Antrean Hari Ini</h3>
                        <p class="bk-card-subtitle">Distribusi pengerjaan kendaraan</p>
                    </div>
                    <span class="badge rounded-pill" style="background: #eff6ff; color: #1e40af; font-size: 0.75rem;">
                        <?= esc($totalBreakdown) ?> unit
                    </span>
                </div>
                <div class="bk-card-body">
                    <?php
                    $breakdownItems = [
                        ['label' => 'Antre', 'count' => (int) $statusBreakdown['antre'], 'color' => '#f59e0b'],
                        ['label' => 'Dikerjakan', 'count' => (int) $statusBreakdown['dikerjakan'], 'color' => '#2563eb'],
                        ['label' => 'Selesai', 'count' => (int) $statusBreakdown['selesai'], 'color' => '#16a34a'],
                    ];
                    foreach ($breakdownItems as $item):
                        $pct = round(($item['count'] / $totalBreakdown) * 100);
                    ?>
                        <div class="bk-breakdown-row">
                            <div class="bk-breakdown-head">
                                <span class="fw-semibold text-dark"><?= esc($item['label']) ?></span>
                                <span class="text-muted tabular-nums">
                                    <strong class="text-dark"><?= esc($item['count']) ?></strong> unit (<?= esc($pct) ?>%)
                                </span>
                            </div>
                            <div class="bk-progress">
                                <div class="bk-progress-bar" style="width: <?= esc($pct) ?>%; background-color: <?= esc($item['color']) ?>;"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="bk-card flex-grow-1">
                <div class="bk-card-header">
                    <div>
                        <h3 class="bk-card-title">Mekanik Aktif</h3>
                        <p class="bk-card-subtitle">Beban pengerjaan saat ini</p>
                    </div>
                    <a href="<?= site_url('mekanik') ?>" class="text-primary fw-semibold" style="font-size: 0.78rem;">
                        Semua
                    </a>
                </div>
                <div class="bk-card-body pt-2 pb-3">
                    <?php foreach ($activeMechanics as $mech): ?>
                        <div class="bk-mechanic-item">
                            <div class="d-flex align-items-center gap-2 min-w-0">
                                <div class="bk-mechanic-avatar"><?= esc($mech['initials']) ?></div>
                                <div class="text-truncate">
                                    <div class="bk-mechanic-name text-truncate"><?= esc($mech['name']) ?></div>
                                    <div class="bk-mechanic-role text-truncate"><?= esc($mech['role']) ?></div>
                                </div>
                            </div>
                            <span class="bk-mechanic-load"><?= esc($mech['tasks']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Row 3: Tabel Antrean Servis Terbaru -->
<div class="bk-card">
    <div class="bk-card-header">
        <div>
            <h3 class="bk-card-title">Antrean Servis Terbaru</h3>
            <p class="bk-card-subtitle">Daftar kendaraan yang masuk bengkel hari ini</p>
        </div>

        <div class="bk-table-toolbar">
            <div class="bk-search-box">
                <i class="bi bi-search"></i>
                <input type="text"
                       id="queueSearchInput"
                       class="bk-search-input"
                       placeholder="Cari pelanggan, plat, kode..."
                       aria-label="Cari antrean servis">
            </div>

            <div class="bk-filter-group" role="group" aria-label="Filter status servis">
                <button type="button" class="bk-filter-btn active" data-status-filter="all">Semua</button>
                <button type="button" class="bk-filter-btn" data-status-filter="antre">Antre</button>
                <button type="button" class="bk-filter-btn" data-status-filter="dikerjakan">Dikerjakan</button>
                <button type="button" class="bk-filter-btn" data-status-filter="selesai">Selesai</button>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table bk-table align-middle mb-0">
            <thead>
                <tr>
                    <th>No. Antrean</th>
                    <th>Pelanggan</th>
                    <th>Kendaraan</th>
                    <th>Layanan / Keluhan</th>
                    <th>Mekanik</th>
                    <th class="text-end">Estimasi</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody id="queueTableBody">
                <?php foreach ($recentQueues as $row): ?>
                    <?php
                    $statusKey    = strtolower($row['status']);
                    $formattedFee = 'Rp ' . number_format((int) $row['estimasi'], 0, ',', '.');
                    $vehicleIcon  = strtolower($row['jenis']) === 'motor' ? 'bi-bicycle' : 'bi-car-front';
                    ?>
                    <tr data-status="<?= esc($statusKey) ?>">
                        <td>
                            <div class="bk-queue-code"><?= esc($row['kode']) ?></div>
                            <div class="bk-queue-time"><i class="bi bi-clock me-1"></i><?= esc($row['waktu']) ?></div>
                        </td>
                        <td>
                            <div class="bk-customer-name"><?= esc($row['pelanggan']) ?></div>
                            <div class="bk-customer-phone"><?= esc($row['telepon']) ?></div>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark"><?= esc($row['kendaraan']) ?></div>
                            <div>
                                <span class="bk-plate-badge"><?= esc($row['plat']) ?></span>
                                <span class="bk-vehicle-type">
                                    <i class="bi <?= esc($vehicleIcon) ?>"></i><?= esc($row['jenis']) ?>
                                </span>
                            </div>
                        </td>
                        <td style="min-width: 190px;"><?= esc($row['layanan']) ?></td>
                        <td>
                            <?php if (strtolower($row['mekanik']) === 'menunggu'): ?>
                                <span class="text-muted fst-italic">Belum ditugaskan</span>
                            <?php else: ?>
                                <span class="fw-medium text-dark"><?= esc($row['mekanik']) ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end fw-semibold text-dark tabular-nums text-nowrap">
                            <?= esc($formattedFee) ?>
                        </td>
                        <td>
                            <?= view('partials/status_badge', ['status' => $row['status']]) ?>
                        </td>
                        <td class="text-center">
                            <button type="button"
                                    class="bk-action-btn"
                                    title="Lihat detail servis"
                                    aria-label="Lihat detail <?= esc($row['kode']) ?>"
                                    data-bs-toggle="modal"
                                    data-bs-target="#serviceDetailModal"
                                    data-kode="<?= esc($row['kode']) ?>"
                                    data-waktu="<?= esc($row['waktu']) ?>"
                                    data-pelanggan="<?= esc($row['pelanggan']) ?>"
                                    data-telepon="<?= esc($row['telepon']) ?>"
                                    data-kendaraan="<?= esc($row['kendaraan']) ?>"
                                    data-jenis="<?= esc($row['jenis']) ?>"
                                    data-plat="<?= esc($row['plat']) ?>"
                                    data-layanan="<?= esc($row['layanan']) ?>"
                                    data-mekanik="<?= esc($row['mekanik']) ?>"
                                    data-estimasi="<?= esc($formattedFee) ?>"
                                    data-status="<?= esc($row['status']) ?>">
                                <i class="bi bi-eye"></i>
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Empty State saat hasil pencarian kosong -->
    <div id="queueEmptyState" class="bk-empty-state d-none">
        <i class="bi bi-inbox"></i>
        <div class="fw-semibold text-dark mb-1">Tidak ada antrean ditemukan</div>
        <div style="font-size: 0.8rem;">Coba ubah kata kunci pencarian atau pilih filter status lain.</div>
    </div>

    <div class="bk-table-footer">
        <span>
            Menampilkan <strong class="text-dark" id="queueVisibleCount"><?= count($recentQueues) ?></strong>
            dari <strong class="text-dark"><?= count($recentQueues) ?></strong> antrean terbaru
        </span>
        <a href="<?= site_url('transaksi-servis') ?>" class="bk-btn-outline">
            <span>Lihat Semua Transaksi</span>
            <i class="bi bi-arrow-right"></i>
        </a>
    </div>
</div>

<!-- Modal Detail Antrean Servis (Frontend Preview) -->
<div class="modal fade bk-modal" id="serviceDetailModal" tabindex="-1" aria-labelledby="serviceDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold text-dark" id="serviceDetailModalLabel">Detail Antrean Servis</h5>
                    <div class="text-muted" style="font-size: 0.78rem;">
                        <span id="detailKode">-</span> &bull; <span id="detailWaktu">-</span>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex align-items-center justify-content-between p-3 rounded-3 mb-3" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                    <div>
                        <div class="bk-detail-label">Status Pengerjaan</div>
                        <span class="bk-status-badge bk-status-antre mt-1" id="detailStatusBadge">
                            <span class="bk-status-dot"></span>
                            <span id="detailStatusText">Antre</span>
                        </span>
                    </div>
                    <div class="text-end">
                        <div class="bk-detail-label">Estimasi Biaya</div>
                        <div class="fw-bold text-primary fs-6 tabular-nums" id="detailEstimasi">-</div>
                    </div>
                </div>

                <div class="bk-detail-grid">
                    <div>
                        <div class="bk-detail-label">Pelanggan</div>
                        <div class="bk-detail-value" id="detailPelanggan">-</div>
                    </div>
                    <div>
                        <div class="bk-detail-label">No. Telepon</div>
                        <div class="bk-detail-value" id="detailTelepon">-</div>
                    </div>
                    <div>
                        <div class="bk-detail-label">Kendaraan</div>
                        <div class="bk-detail-value" id="detailKendaraan">-</div>
                    </div>
                    <div>
                        <div class="bk-detail-label">Nomor Plat / Jenis</div>
                        <div class="bk-detail-value"><span id="detailPlat">-</span> (<span id="detailJenis">-</span>)</div>
                    </div>
                    <div>
                        <div class="bk-detail-label">Mekanik</div>
                        <div class="bk-detail-value" id="detailMekanik">-</div>
                    </div>
                    <div>
                        <div class="bk-detail-label">Layanan / Keluhan</div>
                        <div class="bk-detail-value" id="detailLayanan">-</div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="bk-btn-outline" data-bs-dismiss="modal">Tutup</button>
                <a href="<?= site_url('transaksi-servis') ?>" class="bk-btn-primary">
                    <i class="bi bi-pencil-square"></i> Kelola Transaksi
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Data JSON untuk Grafik Pendapatan (Chart.js) -->
<script id="revenueChartData" type="application/json">
<?= json_encode($revenueChart, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>
</script>
<?= $this->endSection() ?>
