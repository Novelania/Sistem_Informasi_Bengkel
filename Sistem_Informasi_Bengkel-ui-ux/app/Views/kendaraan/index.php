<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="bk-welcome-bar">
    <div>
        <h2 class="bk-welcome-title">Data Kendaraan</h2>
        <p class="bk-welcome-subtitle">Kelola data kendaraan motor dan mobil milik pelanggan.</p>
    </div>
    <div>
        <button type="button" class="bk-btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-lg"></i>
            <span>Tambah Kendaraan</span>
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
            <h3 class="bk-card-title">Daftar Kendaraan</h3>
            <p class="bk-card-subtitle">Total <?= count($kendaraan) ?> kendaraan terdaftar</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table bk-table align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Plat Nomor</th>
                    <th>Pemilik</th>
                    <th>Jenis</th>
                    <th>Merek &amp; Tipe</th>
                    <th>Tahun</th>
                    <th class="text-center" style="width: 130px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($kendaraan)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Belum ada data kendaraan.</td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($kendaraan as $row): ?>
                        <?php $vehicleIcon = strtolower($row['jenis_kendaraan']) === 'motor' ? 'bi-bicycle' : 'bi-car-front'; ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>
                                <span class="bk-plate-badge"><?= esc($row['plat_nomor']) ?></span>
                            </td>
                            <td class="fw-semibold text-dark"><?= esc($row['nama_pelanggan']) ?></td>
                            <td>
                                <span class="bk-vehicle-type">
                                    <i class="bi <?= esc($vehicleIcon) ?> me-1"></i><?= esc($row['jenis_kendaraan']) ?>
                                </span>
                            </td>
                            <td><?= esc($row['merek'] . ' ' . $row['tipe']) ?></td>
                            <td class="tabular-nums"><?= esc($row['tahun']) ?></td>
                            <td class="text-center">
                                <button type="button"
                                        class="bk-action-btn text-primary"
                                        title="Edit"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEdit<?= $row['id_kendaraan'] ?>">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <form action="<?= site_url('kendaraan/delete/' . $row['id_kendaraan']) ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus kendaraan ini?');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="bk-action-btn text-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <!-- Modal Edit -->
                        <div class="modal fade bk-modal" id="modalEdit<?= $row['id_kendaraan'] ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form action="<?= site_url('kendaraan/update/' . $row['id_kendaraan']) ?>" method="post">
                                        <?= csrf_field() ?>
                                        <div class="modal-header">
                                            <h5 class="modal-title fw-bold text-dark">Edit Kendaraan</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">Pemilik (Pelanggan)</label>
                                                <select name="id_pelanggan" class="form-select" required>
                                                    <option value="">-- Pilih Pelanggan --</option>
                                                    <?php foreach ($pelanggan as $p): ?>
                                                        <option value="<?= esc($p['id_pelanggan']) ?>" <?= $p['id_pelanggan'] == $row['id_pelanggan'] ? 'selected' : '' ?>>
                                                            <?= esc($p['nama_pelanggan']) ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div class="row g-3 mb-3">
                                                <div class="col-md-6">
                                                    <label class="form-label">Plat Nomor</label>
                                                    <input type="text" name="plat_nomor" class="form-control" maxlength="15" value="<?= esc($row['plat_nomor']) ?>" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Jenis Kendaraan</label>
                                                    <select name="jenis_kendaraan" class="form-select" required>
                                                        <option value="Motor" <?= $row['jenis_kendaraan'] === 'Motor' ? 'selected' : '' ?>>Motor</option>
                                                        <option value="Mobil" <?= $row['jenis_kendaraan'] === 'Mobil' ? 'selected' : '' ?>>Mobil</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row g-3 mb-3">
                                                <div class="col-md-6">
                                                    <label class="form-label">Merek</label>
                                                    <input type="text" name="merek" class="form-control" maxlength="50" value="<?= esc($row['merek']) ?>" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Tipe</label>
                                                    <input type="text" name="tipe" class="form-control" maxlength="50" value="<?= esc($row['tipe']) ?>" required>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Tahun</label>
                                                <input type="number" name="tahun" class="form-control" min="1900" max="<?= date('Y') + 1 ?>" value="<?= esc($row['tahun']) ?>" required>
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
            <form action="<?= site_url('kendaraan/store') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h5 class="modal-title fw-bold text-dark">Tambah Kendaraan Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Pemilik (Pelanggan)</label>
                        <select name="id_pelanggan" class="form-select" required>
                            <option value="">-- Pilih Pelanggan --</option>
                            <?php foreach ($pelanggan as $p): ?>
                                <option value="<?= esc($p['id_pelanggan']) ?>"><?= esc($p['nama_pelanggan']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Plat Nomor</label>
                            <input type="text" name="plat_nomor" class="form-control" maxlength="15" placeholder="Contoh: AE 1234 XY" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jenis Kendaraan</label>
                            <select name="jenis_kendaraan" class="form-select" required>
                                <option value="Motor">Motor</option>
                                <option value="Mobil">Mobil</option>
                            </select>
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Merek</label>
                            <input type="text" name="merek" class="form-control" maxlength="50" placeholder="Contoh: Honda" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tipe</label>
                            <input type="text" name="tipe" class="form-control" maxlength="50" placeholder="Contoh: Vario 160" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tahun</label>
                        <input type="number" name="tahun" class="form-control" min="1900" max="<?= date('Y') + 1 ?>" value="<?= date('Y') ?>" required>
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