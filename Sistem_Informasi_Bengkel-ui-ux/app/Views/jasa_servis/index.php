<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="bk-welcome-bar">
    <div>
        <h2 class="bk-welcome-title">Data Jasa Servis</h2>
        <p class="bk-welcome-subtitle">Kelola daftar layanan dan tarif jasa servis bengkel.</p>
    </div>
    <div>
        <button type="button" class="bk-btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-lg"></i>
            <span>Tambah Jasa Servis</span>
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
            <h3 class="bk-card-title">Daftar Jasa Servis</h3>
            <p class="bk-card-subtitle">Total <?= count($jasa_servis) ?> layanan tersedia</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table bk-table align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Kode Jasa</th>
                    <th>Nama Jasa</th>
                    <th class="text-end">Tarif</th>
                    <th class="text-center" style="width: 130px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($jasa_servis)): ?>
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">Belum ada data jasa servis.</td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($jasa_servis as $row): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>
                                <span class="bk-queue-code"><?= esc($row['kode_jasa']) ?></span>
                            </td>
                            <td class="fw-semibold text-dark"><?= esc($row['nama_jasa']) ?></td>
                            <td class="text-end fw-semibold text-dark tabular-nums text-nowrap">
                                Rp <?= number_format((float) $row['tarif'], 0, ',', '.') ?>
                            </td>
                            <td class="text-center">
                                <button type="button"
                                        class="bk-action-btn text-primary"
                                        title="Edit"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEdit<?= $row['id_jasa'] ?>">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <form action="<?= site_url('jasa-servis/delete/' . $row['id_jasa']) ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus jasa servis ini?');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="bk-action-btn text-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <!-- Modal Edit -->
                        <div class="modal fade bk-modal" id="modalEdit<?= $row['id_jasa'] ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form action="<?= site_url('jasa-servis/update/' . $row['id_jasa']) ?>" method="post">
                                        <?= csrf_field() ?>
                                        <div class="modal-header">
                                            <h5 class="modal-title fw-bold text-dark">Edit Jasa Servis</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">Kode Jasa</label>
                                                <input type="text" name="kode_jasa" class="form-control" maxlength="30" value="<?= esc($row['kode_jasa']) ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Nama Jasa</label>
                                                <input type="text" name="nama_jasa" class="form-control" maxlength="100" value="<?= esc($row['nama_jasa']) ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Tarif (Rp)</label>
                                                <input type="number" name="tarif" class="form-control" min="0" step="100" value="<?= esc((float) $row['tarif']) ?>" required>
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
            <form action="<?= site_url('jasa-servis/store') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h5 class="modal-title fw-bold text-dark">Tambah Jasa Servis Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Kode Jasa</label>
                        <input type="text" name="kode_jasa" class="form-control" maxlength="30" placeholder="Contoh: JSA-001" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Jasa</label>
                        <input type="text" name="nama_jasa" class="form-control" maxlength="100" placeholder="Contoh: Servis Ringan &amp; Ganti Oli" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tarif (Rp)</label>
                        <input type="number" name="tarif" class="form-control" min="0" step="100" placeholder="Contoh: 50000" required>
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