<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
    <div class="page-header-left">
        <div class="page-header-icon"><i class="bi bi-people-fill"></i></div>
        <div>
            <div class="page-header-title"><?= $karyawan ? 'Edit Karyawan' : 'Tambah Karyawan' ?></div>
            <p class="page-header-sub">Lengkapi informasi karyawan di bawah ini.</p>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="post" action="<?= $karyawan ? site_url('karyawan/update/' . $karyawan['id_karyawan']) : site_url('karyawan/store') ?>">
            <?= csrf_field() ?>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kode Karyawan</label>
                    <input type="text" class="form-control" value="<?= esc($karyawan['kode_karyawan'] ?? $kodeBerikutnya) ?>" readonly>
                    <div class="form-text">Kode dibuat otomatis secara berurutan.</div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" value="<?= esc($karyawan['nama'] ?? old('nama')) ?>" required maxlength="100">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-select" required>
                        <?php $jk = $karyawan['jenis_kelamin'] ?? old('jenis_kelamin'); ?>
                        <option value="L" <?= $jk === 'L' ? 'selected' : '' ?>>Laki-laki</option>
                        <option value="P" <?= $jk === 'P' ? 'selected' : '' ?>>Perempuan</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">No. HP</label>
                    <input type="text" name="no_hp" class="form-control" value="<?= esc($karyawan['no_hp'] ?? old('no_hp')) ?>" maxlength="20">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" rows="2"><?= esc($karyawan['alamat'] ?? old('alamat')) ?></textarea>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Tanggal Masuk</label>
                    <input type="date" name="tanggal_masuk" class="form-control" value="<?= esc($karyawan['tanggal_masuk'] ?? old('tanggal_masuk')) ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <?php $st = $karyawan['status'] ?? old('status'); ?>
                        <option value="Tetap" <?= $st === 'Tetap' ? 'selected' : '' ?>>Tetap</option>
                        <option value="Kontrak" <?= $st === 'Kontrak' ? 'selected' : '' ?>>Kontrak</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Jabatan</label>
                    <select name="id_jabatan" class="form-select" required>
                        <option value="">-- Pilih Jabatan --</option>
                        <?php foreach ($jabatan as $j): ?>
                        <option value="<?= $j['id_jabatan'] ?>" <?= (isset($karyawan['id_jabatan']) && $karyawan['id_jabatan'] == $j['id_jabatan']) ? 'selected' : '' ?>>
                            <?= esc($j['nama_jabatan']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Bank</label>
                    <input type="text" name="nama_bank" class="form-control" value="<?= esc($karyawan['nama_bank'] ?? old('nama_bank')) ?>" maxlength="50">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nomor Rekening</label>
                    <input type="text" name="nomor_rekening" class="form-control" value="<?= esc($karyawan['nomor_rekening'] ?? old('nomor_rekening')) ?>" maxlength="30">
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= site_url('karyawan') ?>" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div>
</div>

<?= $this->endSection() ?>