<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
    <div class="page-header-left">
        <div class="page-header-icon"><i class="bi bi-person-badge-fill"></i></div>
        <div>
            <div class="page-header-title"><?= $akun ? 'Edit Akun Karyawan' : 'Tambah Akun Karyawan' ?></div>
            <p class="page-header-sub">Lengkapi informasi akun login Karyawan di bawah ini.</p>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="post" action="<?= $akun ? site_url('akun-admin/update/' . $akun['id_user']) : site_url('akun-admin/store') ?>">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" id="username" class="form-control" value="<?= esc($akun['username'] ?? old('username')) ?>" required maxlength="50">
            </div>
            <div class="mb-3">
                <label class="form-label">Password <?= $akun ? '(kosongkan jika tidak ingin mengubah)' : '' ?></label>
                <input type="password" name="password" class="form-control" <?= $akun ? '' : 'required' ?>>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= site_url('akun-admin') ?>" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div>
</div>

<?= $this->endSection() ?>