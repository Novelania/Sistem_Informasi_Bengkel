<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="bk-welcome-bar">
    <div>
        <h2 class="bk-welcome-title">Data Sparepart</h2>
        <p class="bk-welcome-subtitle">Kelola katalog suku cadang, harga satuan, dan stok barang bengkel.</p>
    </div>
    <div>
        <button type="button" class="bk-btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-lg"></i>
            <span>Tambah Sparepart</span>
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
            <h3 class="bk-card-title">Daftar Sparepart</h3>
            <p class="bk-card-subtitle">Total <?= count($sparepart) ?> item terdaftar</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table bk-table align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Kode</th>
                    <th>Nama Sparepart</th>
                    <th class="text-end">Harga Satuan</th>
                    <th class="text-center">Stok</th>
                    <th class="text-center" style="width: 130px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($sparepart)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada data sparepart.</td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($sparepart as $row): ?>
                        <?php
                        $stok      = (int) $row['stok'];
                        $stokStyle = $stok <= 5
                            ? 'background: #fee2e2; color: #991b1b;'
                            : 'background: #dcfce7; color: #166534;';
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>
                                <span class="bk-queue-code"><?= esc($row['kode_sparepart']) ?></span>
                            </td>
                            <td class="fw-semibold text-dark"><?= esc($row['nama_sparepart']) ?></td>
                            <td class="text-end fw-semibold text-dark tabular-nums text-nowrap">
                                Rp <?= number_format((float) $row['harga_satuan'], 0, ',', '.') ?>
                            </td>
                            <td class="text-center">
                                <span class="badge rounded-pill tabular-nums" style="<?= $stokStyle ?> font-size: 0.78rem; padding: 0.4em 0.8em;">
                                    <?= esc($stok) ?> pcs
                                </span>
                            </td>
                            <td class="text-center">
                                <button type="button"
                                        class="bk-action-btn text-primary"
                                        title="Edit"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEdit<?= $row['id_sparepart'] ?>">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <form action="<?= site_url('sparepart/delete/' . $row['id_sparepart']) ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus sparepart ini?');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="bk-action-btn text-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <!-- Modal Edit -->
                        <div class="modal fade bk-modal" id="modalEdit<?= $row['id_sparepart'] ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form action="<?= site_url('sparepart/update/' . $row['id_sparepart']) ?>" method="post">
                                        <?= csrf_field() ?>
                                        <div class="modal-header">
                                            <h5 class="modal-title fw-bold text-dark">Edit Sparepart</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">Kode Sparepart</label>
                                                <input type="text" name="kode_sparepart" class="form-control" maxlength="30" value="<?= esc($row['kode_sparepart']) ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Nama Sparepart</label>
                                                <input type="text" name="nama_sparepart" class="form-control" maxlength="100" value="<?= esc($row['nama_sparepart']) ?>" required>
                                            </div>
                                            <div class="row g-3 mb-3">
                                                <div class="col-md-6">
                                                    <label class="form-label">Harga Satuan (Rp)</label>
                                                    <input type="number" name="harga_satuan" class="form-control" min="0" step="100" value="<?= esc((float) $row['harga_satuan']) ?>" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Stok</label>
                                                    <input type="number" name="stok" class="form-control" min="0" value="<?= esc($stok) ?>" required>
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
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="<?= site_url('sparepart/store') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h5 class="modal-title fw-bold text-dark">Tambah Sparepart Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Kode Sparepart</label>
                        <input type="text" name="kode_sparepart" class="form-control" maxlength="30" placeholder="Contoh: SPR-001" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Sparepart</label>
                        <input type="text" name="nama_sparepart" class="form-control" maxlength="100" placeholder="Contoh: Oli Yamalube 0.8L" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Harga Satuan (Rp)</label>
                            <input type="number" name="harga_satuan" class="form-control" min="0" step="100" placeholder="Contoh: 55000" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Stok</label>
                            <input type="number" name="stok" class="form-control" min="0" value="0" required>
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