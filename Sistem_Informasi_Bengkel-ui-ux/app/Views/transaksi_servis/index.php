<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="bk-welcome-bar">
    <div>
        <h2 class="bk-welcome-title">Transaksi Servis</h2>
        <p class="bk-welcome-subtitle">Kelola antrean masuk, pengerjaan mekanik, biaya, dan status pembayaran servis.</p>
    </div>
    <div>
        <button type="button" class="bk-btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-lg"></i>
            <span>Servis Baru</span>
        </button>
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
            <h3 class="bk-card-title">Daftar Transaksi Servis</h3>
            <p class="bk-card-subtitle">Total <?= count($transaksi) ?> transaksi tercatat</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table bk-table align-middle mb-0">
            <thead>
                <tr>
                    <th>No. Nota</th>
                    <th>Pelanggan &amp; Kendaraan</th>
                    <th>Keluhan</th>
                    <th>Mekanik</th>
                    <th class="text-end">Total Biaya</th>
                    <th class="text-end">Bayar</th>
                    <th>Status</th>
                    <th class="text-center" style="width: 120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($transaksi)): ?>
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">Belum ada data transaksi servis.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($transaksi as $row): ?>
                        <?php
                        $badgeStyle = match ($row['status']) {
                            'Selesai'    => 'background: #dcfce7; color: #166534;',
                            'Dikerjakan' => 'background: #dbeafe; color: #1e40af;',
                            default      => 'background: #fef3c7; color: #92400e;',
                        };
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
                                    <span class="text-muted" style="font-size: 0.78rem;"><?= esc($row['merek'] . ' ' . $row['tipe']) ?></span>
                                </div>
                            </td>
                            <td style="max-width: 220px;"><?= esc($row['keluhan']) ?></td>
                            <td><?= esc($row['nama_mekanik']) ?></td>
                            <td class="text-end fw-semibold text-dark tabular-nums text-nowrap">
                                Rp <?= number_format((float) $row['total_biaya'], 0, ',', '.') ?>
                            </td>
                            <td class="text-end tabular-nums text-nowrap text-muted">
                                Rp <?= number_format((float) $row['nominal_bayar'], 0, ',', '.') ?>
                            </td>
                            <td>
                                <span class="badge rounded-pill" style="<?= $badgeStyle ?> font-size: 0.78rem; padding: 0.4em 0.8em;">
                                    <?= esc($row['status']) ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <button type="button"
                                        class="bk-action-btn text-primary"
                                        title="Edit"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEdit<?= $row['id_transaksi'] ?>">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <form action="<?= site_url('transaksi-servis/delete/' . $row['id_transaksi']) ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus transaksi ini?');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="bk-action-btn text-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <!-- Modal Edit -->
                        <div class="modal fade bk-modal" id="modalEdit<?= $row['id_transaksi'] ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content">
                                    <form action="<?= site_url('transaksi-servis/update/' . $row['id_transaksi']) ?>" method="post">
                                        <?= csrf_field() ?>
                                        <div class="modal-header">
                                            <h5 class="modal-title fw-bold text-dark">Edit Transaksi: <?= esc($row['no_nota']) ?></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row g-3 mb-3">
                                                <div class="col-md-6">
                                                    <label class="form-label">Kendaraan</label>
                                                    <select name="id_kendaraan" class="form-select" required>
                                                        <?php foreach ($kendaraan as $k): ?>
                                                            <option value="<?= esc($k['id_kendaraan']) ?>" <?= $k['id_kendaraan'] == $row['id_kendaraan'] ? 'selected' : '' ?>>
                                                                <?= esc($k['plat_nomor'] . ' - ' . $k['nama_pelanggan'] . ' (' . $k['merek'] . ')') ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Mekanik</label>
                                                    <select name="id_mekanik" class="form-select" required>
                                                        <?php foreach ($mekanik as $m): ?>
                                                            <option value="<?= esc($m['id_mekanik']) ?>" <?= $m['id_mekanik'] == $row['id_mekanik'] ? 'selected' : '' ?>>
                                                                <?= esc($m['nama_mekanik'] . ' (' . $m['status_tersedia'] . ')') ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Keluhan / Layanan</label>
                                                <textarea name="keluhan" class="form-control" rows="2" required><?= esc($row['keluhan']) ?></textarea>
                                            </div>
                                            <div class="row g-3">
                                                <div class="col-md-4">
                                                    <label class="form-label">Status</label>
                                                    <select name="status" class="form-select" required>
                                                        <option value="Antre" <?= $row['status'] === 'Antre' ? 'selected' : '' ?>>Antre</option>
                                                        <option value="Dikerjakan" <?= $row['status'] === 'Dikerjakan' ? 'selected' : '' ?>>Dikerjakan</option>
                                                        <option value="Selesai" <?= $row['status'] === 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">Total Biaya (Rp)</label>
                                                    <input type="number" name="total_biaya" class="form-control" min="0" step="100" value="<?= esc((float) $row['total_biaya']) ?>" required>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">Nominal Bayar (Rp)</label>
                                                    <input type="number" name="nominal_bayar" class="form-control" min="0" step="100" value="<?= esc((float) $row['nominal_bayar']) ?>" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="bk-btn-outline" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="bk-btn-primary">Simpan Perubahan</button>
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

<!-- Modal Tambah -->
<div class="modal fade bk-modal" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form action="<?= site_url('transaksi-servis/store') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h5 class="modal-title fw-bold text-dark">Tambah Transaksi Servis Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">No. Nota</label>
                            <input type="text" name="no_nota" class="form-control" maxlength="30" value="<?= esc($nextNoNota) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Admin / Kasir</label>
                            <select name="id_user" class="form-select" required>
                                <?php foreach ($users as $u): ?>
                                    <option value="<?= esc($u['id_user']) ?>">
                                        <?= esc($u['nama_lengkap'] ?? $u['username'] ?? ('User #' . $u['id_user'])) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Kendaraan</label>
                            <select name="id_kendaraan" class="form-select" required>
                                <option value="">-- Pilih Kendaraan --</option>
                                <?php foreach ($kendaraan as $k): ?>
                                    <option value="<?= esc($k['id_kendaraan']) ?>">
                                        <?= esc($k['plat_nomor'] . ' - ' . $k['nama_pelanggan'] . ' (' . $k['merek'] . ')') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Mekanik</label>
                            <select name="id_mekanik" class="form-select" required>
                                <option value="">-- Pilih Mekanik --</option>
                                <?php foreach ($mekanik as $m): ?>
                                    <option value="<?= esc($m['id_mekanik']) ?>">
                                        <?= esc($m['nama_mekanik'] . ' (' . $m['status_tersedia'] . ')') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Keluhan / Layanan</label>
                        <textarea name="keluhan" class="form-control" rows="2" placeholder="Contoh: Ganti oli &amp; servis ringan" required></textarea>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="Antre">Antre</option>
                                <option value="Dikerjakan">Dikerjakan</option>
                                <option value="Selesai">Selesai</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Total Biaya (Rp)</label>
                            <input type="number" name="total_biaya" class="form-control" min="0" step="100" value="0" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Nominal Bayar (Rp)</label>
                            <input type="number" name="nominal_bayar" class="form-control" min="0" step="100" value="0" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="bk-btn-outline" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="bk-btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>