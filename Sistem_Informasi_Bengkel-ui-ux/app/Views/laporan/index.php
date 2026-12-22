<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="bk-welcome-bar">
    <div>
        <h2 class="bk-welcome-title">Laporan Servis &amp; Pendapatan</h2>
        <p class="bk-welcome-subtitle">Rekapitulasi transaksi servis dan total pemasukan BengkelKu.</p>
    </div>
    <div>
        <button type="button" class="bk-btn-primary" onclick="window.print()">
            <i class="bi bi-printer"></i>
            <span>Cetak Laporan</span>
        </button>
    </div>
</div>

<!-- Ringkasan KPI -->
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="bk-card p-3">
            <div class="text-muted small">Total Transaksi</div>
            <div class="fs-4 fw-bold text-dark mt-1"><?= esc($totalTransaksi) ?></div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="bk-card p-3">
            <div class="text-muted small">Transaksi Selesai</div>
            <div class="fs-4 fw-bold text-success mt-1"><?= esc($totalSelesai) ?></div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="bk-card p-3">
            <div class="text-muted small">Total Tagihan</div>
            <div class="fs-4 fw-bold text-dark mt-1">Rp <?= number_format($totalTagihan, 0, ',', '.') ?></div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="bk-card p-3">
            <div class="text-muted small">Total Pendapatan Masuk</div>
            <div class="fs-4 fw-bold text-primary mt-1">Rp <?= number_format($totalPendapatan, 0, ',', '.') ?></div>
        </div>
    </div>
</div>

<div class="bk-card">
    <div class="bk-card-header">
        <div>
            <h3 class="bk-card-title">Rincian Transaksi Servis</h3>
            <p class="bk-card-subtitle">Diurutkan dari transaksi terbaru</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table bk-table align-middle mb-0">
            <thead>
                <tr>
                    <th>No. Nota</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Kendaraan</th>
                    <th>Mekanik</th>
                    <th class="text-end">Total Biaya</th>
                    <th class="text-end">Dibayar</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($transaksi)): ?>
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">Belum ada data untuk dilaporkan.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($transaksi as $row): ?>
                        <tr>
                            <td class="bk-queue-code"><?= esc($row['no_nota']) ?></td>
                            <td><?= date('d M Y', strtotime($row['tgl_masuk'])) ?></td>
                            <td class="fw-semibold text-dark"><?= esc($row['nama_pelanggan']) ?></td>
                            <td><?= esc($row['plat_nomor'] . ' - ' . $row['merek'] . ' ' . $row['tipe']) ?></td>
                            <td><?= esc($row['nama_mekanik']) ?></td>
                            <td class="text-end tabular-nums">Rp <?= number_format((float) $row['total_biaya'], 0, ',', '.') ?></td>
                            <td class="text-end fw-semibold text-dark tabular-nums">Rp <?= number_format((float) $row['nominal_bayar'], 0, ',', '.') ?></td>
                            <td><?= esc($row['status']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>