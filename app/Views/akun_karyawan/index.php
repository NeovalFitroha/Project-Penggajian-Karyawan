<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
    <div class="page-header-left">
        <div class="page-header-icon"><i class="bi bi-person-vcard-fill"></i></div>
        <div>
            <div class="page-header-title">Kelola Akun Karyawan</div>
            <p class="page-header-sub">Kelola akun login dengan peran Karyawan, supaya karyawan bisa login dan lihat absensi &amp; slip gajinya sendiri.</p>
        </div>
    </div>
    <a href="<?= site_url('akun-karyawan/create') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Akun Karyawan</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Karyawan</th>
                    <th>Kode Karyawan</th>
                    <th>Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data as $row): ?>
                <tr>
                    <td><?= esc($row['username']) ?></td>
                    <td><?= esc($row['nama_karyawan'] ?? '-') ?></td>
                    <td><?= esc($row['kode_karyawan'] ?? '-') ?></td>
                    <td><?= esc($row['created_at']) ?></td>
                    <td>
                        <a href="<?= site_url('akun-karyawan/edit/' . $row['id_user']) ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                        <a href="<?= site_url('akun-karyawan/delete/' . $row['id_user']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin hapus akun ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($data)): ?>
                <tr><td colspan="5"><div class="empty-state"><i class="bi bi-person-vcard"></i>Belum ada akun karyawan.</div></td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
