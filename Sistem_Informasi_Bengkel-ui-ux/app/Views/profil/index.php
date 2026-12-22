<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="bk-welcome-bar">
    <div>
        <h2 class="bk-welcome-title">Profil Saya</h2>
        <p class="bk-welcome-subtitle">Kelola informasi akun dan keamanan kata sandi Anda.</p>
    </div>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= esc(session()->getFlashdata('success')) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
<?php endif; ?>

<div class="bk-card" style="max-width: 600px;">
    <div class="bk-card-header">
        <div>
            <h3 class="bk-card-title">Informasi Akun</h3>
            <p class="bk-card-subtitle">Role: <?= esc($user['role']) ?></p>
        </div>
    </div>
    <div class="bk-card-body">
        <form action="<?= site_url('profil/update') ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="id_user" value="<?= esc($user['id_user']) ?>">

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" class="form-control" value="<?= esc($user['username']) ?>" disabled>
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="form-control" value="<?= esc($user['nama_lengkap']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password Baru</label>
                <input type="password" name="password_baru" class="form-control" placeholder="Kosongkan jika tidak ingin mengganti password">
            </div>
            <button type="submit" class="bk-btn-primary">Simpan Perubahan</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>