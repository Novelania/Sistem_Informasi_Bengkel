<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="bk-welcome-bar">
    <div>
        <h2 class="bk-welcome-title">Pembayaran Servis</h2>
        <p class="bk-welcome-subtitle">Pantau tagihan, sisa pembayaran, dan pelunasan transaksi servis.</p>
    </div>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= esc(session()->getFlashdata('success')) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= esc(session()->getFlashdata('error')) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
<?php endif; ?>

<div class="bk-card">
    <div class="bk-card-header">
        <div>
            <h3 class="bk-card-title">Daftar Tagihan &amp; Pembayaran</h3>
            <p class="bk-card-subtitle">Total <?= count($transaksi) ?> transaksi tercatat</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table bk-table align-middle mb-0">
            <thead>
                <tr>
                    <th>No. Nota</th>
                    <th>Pelanggan &amp; Kendaraan</th>
                    <th class="text-end">Total Biaya</th>
                    <th class="text-end">Sudah Dibayar</th>
                    <th class="text-end">Sisa Tagihan</th>
                    <th>Status Bayar</th>
                    <th class="text-center" style="width: 120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($transaksi)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Belum ada data pembayaran.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($transaksi as $row): ?>
                        <?php
                        $total = (float) $row['total_biaya'];
                        $bayar = (float) $row['nominal_bayar'];
                        $sisa  = max(0, $total - $bayar);
                        $lunas = $total > 0 && $bayar >= $total;

                        $statusBadge = $lunas
                            ? 'background: #dcfce7; color: #166534;'
                            : 'background: #fee2e2; color: #991b1b;';
                        $statusText = $lunas ? 'Lunas' : 'Belum Lunas';
                        ?>
                        <tr>
                            <td>
                                <div class="bk-queue-code"><?= esc($row['no_nota']) ?></div>
                                <div class="bk-queue-time"><?= date('d M Y H:i', strtotime($row['tgl_masuk'])) ?></div>
                            </td>
                            <td>
                                <div class="bk-customer-name"><?= esc($row['nama_pelanggan']) ?></div>
                                <div class="mt-1">
                                    <span class="bk-plate-badge"><?= esc($row['plat_nomor']) ?></span>
                                </div>
                            </td>
                            <td class="text-end fw-semibold text-dark tabular-nums">Rp <?= number_format($total, 0, ',', '.') ?></td>
                            <td class="text-end text-muted tabular-nums">Rp <?= number_format($bayar, 0, ',', '.') ?></td>
                            <td class="text-end fw-semibold tabular-nums <?= $sisa > 0 ? 'text-danger' : 'text-success' ?>">
                                Rp <?= number_format($sisa, 0, ',', '.') ?>
                            </td>
                            <td>
                                <span class="badge rounded-pill" style="<?= $statusBadge ?> font-size: 0.78rem; padding: 0.4em 0.8em;">
                                    <?= $statusText ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <button type="button"
                                        class="btn btn-sm btn-primary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalBayar<?= $row['id_transaksi'] ?>">
                                    <i class="bi bi-cash-coin me-1"></i> Bayar
                                </button>
                            </td>
                        </tr>

                        <!-- Modal Bayar -->
                        <div class="modal fade bk-modal" id="modalBayar<?= $row['id_transaksi'] ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form action="<?= site_url('pembayaran/bayar/' . $row['id_transaksi']) ?>" method="post">
                                        <?= csrf_field() ?>
                                        <div class="modal-header">
                                            <h5 class="modal-title fw-bold text-dark">Pembayaran: <?= esc($row['no_nota']) ?></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <div class="text-muted small">Pelanggan</div>
                                                <div class="fw-semibold text-dark"><?= esc($row['nama_pelanggan']) ?> (<?= esc($row['plat_nomor']) ?>)</div>
                                            </div>
                                            <div class="mb-3">
                                                <div class="text-muted small">Total Tagihan</div>
                                                <div class="fs-5 fw-bold text-primary">Rp <?= number_format($total, 0, ',', '.') ?></div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Nominal Dibayar (Rp)</label>
                                                <input type="number" name="nominal_bayar" class="form-control" min="0" step="100" value="<?= esc($total) ?>" required>
                                                <div class="form-text">Jika nominal &ge; total tagihan, status servis otomatis menjadi <strong>Selesai</strong>.</div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="bk-btn-outline" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="bk-btn-primary">Simpan Pembayaran</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>