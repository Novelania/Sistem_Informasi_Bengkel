<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/sparepart.css') ?>">
<?= $this->endSection() ?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="bk-page-header">
    <div>
        <h2>Data Sparepart</h2>
        <p>Kelola data persediaan suku cadang bengkel.</p>
    </div>

    <button type="button" class="bk-btn-primary" id="btnTambahSparepart">
        + Tambah Sparepart
    </button>
</div>

<div class="bk-card">
    <div class="bk-card-header">
        <h3>Daftar Sparepart</h3>
        <input type="text" id="searchSparepart" placeholder="Cari kode atau nama sparepart...">
    </div>

    <div class="bk-table-wrapper">
        <table class="bk-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Sparepart</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Satuan</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="8" style="text-align:center;">
                        Belum ada data sparepart.
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<div class="bk-modal" id="modalSparepart">
    <div class="bk-modal-content">
        <div class="bk-modal-header">
            <h3>Tambah Sparepart</h3>
            <button type="button" id="btnTutupModal">&times;</button>
        </div>

        <form id="formSparepart">
            <div class="bk-form-group">
                <label>Kode Sparepart</label>
                <input type="text" id="kodeSparepart" readonly>
            </div>

            <div class="bk-form-group">
                <label>Nama Sparepart</label>
                <input type="text" id="namaSparepart" required>
            </div>

            <div class="bk-form-group">
                <label>Kategori</label>
                <select id="kategoriSparepart" required>
                    <option value="">Pilih Kategori</option>
                    <option value="Oli">Oli</option>
                    <option value="Rem">Rem</option>
                    <option value="Kelistrikan">Kelistrikan</option>
                    <option value="Mesin">Mesin</option>
                    <option value="Ban">Ban</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>

            <div class="bk-form-row">
                <div class="bk-form-group">
                    <label>Stok</label>
                    <input type="number" id="stokSparepart" min="0" required>
                </div>

                <div class="bk-form-group">
                    <label>Satuan</label>
                    <select id="satuanSparepart" required>
                        <option value="">Pilih Satuan</option>
                        <option value="Pcs">Pcs</option>
                        <option value="Botol">Botol</option>
                        <option value="Set">Set</option>
                        <option value="Unit">Unit</option>
                    </select>
                </div>
            </div>

            <div class="bk-form-group">
                <label>Harga</label>
                <input type="number" id="hargaSparepart" min="0" required>
            </div>

            <div class="bk-form-group">
                <label>Status</label>
                <select id="statusSparepart">
                    <option value="Aktif">Aktif</option>
                    <option value="Nonaktif">Nonaktif</option>
                </select>
            </div>

            <div class="bk-modal-actions">
                <button type="button" id="btnBatalSparepart">
                    Batal
                </button>
                <button type="submit" class="bk-btn-primary">
                    Simpan Sparepart
                </button>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/sparepart.js') ?>"></script>
<?= $this->endSection() ?>