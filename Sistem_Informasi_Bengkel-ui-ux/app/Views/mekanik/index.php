<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="bk-welcome-bar">
    <div>
        <h2 class="bk-welcome-title">Data Mekanik</h2>
        <p class="bk-welcome-subtitle">Kelola data teknisi dan status ketersediaan mekanik bengkel.</p>
    </div>
    <div>
        <button type="button" class="bk-btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-lg"></i>
            <span>Tambah Mekanik</span>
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
            <h3 class="bk-card-title">Daftar Mekanik</h3>
            <p class="bk-card-subtitle">Total <?= count($mekanik) ?> mekanik terdaftar</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table bk-table align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Nama Mekanik</th>
                    <th>Keahlian</th>
                    <th>Status</th>
                    <th class="text-center" style="width: 130px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($mekanik)): ?>
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">Belum ada data mekanik.</td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($mekanik as $row): ?>
                        <?php
                        $badgeStyle = match ($row['status_tersedia']) {
                            'Tersedia' => 'background: #dcfce7; color: #166534;',
                            'Sibuk'    => 'background: #fef3c7; color: #92400e;',
                            default    => 'background: #f1f5f9; color: #475569;',
                        };
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td class="fw-semibold text-dark"><?= esc($row['nama_mekanik']) ?></td>
                            <td><?= esc($row['keahlian']) ?></td>
                            <td>
                                <span class="badge rounded-pill" style="<?= $badgeStyle ?> font-size: 0.78rem; padding: 0.4em 0.8em;">
                                    <?= esc($row['status_tersedia']) ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <button type="button"
                                        class="bk-action-btn text-primary"
                                        title="Edit"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEdit<?= $row['id_mekanik'] ?>">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <form action="<?= site_url('mekanik/delete/' . $row['id_mekanik']) ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus mekanik ini?');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="bk-action-btn text-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <!-- Modal Edit -->
                        <div class="modal fade bk-modal" id="modalEdit<?= $row['id_mekanik'] ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form action="<?= site_url('mekanik/update/' . $row['id_mekanik']) ?>" method="post">
                                        <?= csrf_field() ?>
                                        <div class="modal-header">
                                            <h5 class="modal-title fw-bold text-dark">Edit Mekanik</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">Nama Mekanik</label>
                                                <input type="text" name="nama_mekanik" class="form-control" maxlength="100" value="<?= esc($row['nama_mekanik']) ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Keahlian</label>
                                                <input type="text" name="keahlian" class="form-control" maxlength="50" value="<?= esc($row['keahlian']) ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Status Ketersediaan</label>
                                                <select name="status_tersedia" class="form-select" required>
                                                    <option value="Tersedia" <?= $row['status_tersedia'] === 'Tersedia' ? 'selected' : '' ?>>Tersedia</option>
                                                    <option value="Sibuk" <?= $row['status_tersedia'] === 'Sibuk' ? 'selected' : '' ?>>Sibuk</option>
                                                    <option value="Nonaktif" <?= $row['status_tersedia'] === 'Nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                                                </select>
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
            <form action="<?= site_url('mekanik/store') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h5 class="modal-title fw-bold text-dark">Tambah Mekanik Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Mekanik</label>
                        <input type="text" name="nama_mekanik" class="form-control" maxlength="100" placeholder="Contoh: Andi Pratama" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Keahlian</label>
                        <input type="text" name="keahlian" class="form-control" maxlength="50" placeholder="Contoh: Spesialis Mesin Motor" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status Ketersediaan</label>
                        <select name="status_tersedia" class="form-select" required>
                            <option value="Tersedia">Tersedia</option>
                            <option value="Sibuk">Sibuk</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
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