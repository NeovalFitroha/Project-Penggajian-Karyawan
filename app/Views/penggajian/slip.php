<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Slip Gaji - <?= esc($slip['kode_slip']) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand-red: #c1272d;
            --brand-red-light: #e0332f;
            --brand-red-dark: #7a1418;
            --ink: #241b1a;
            --muted: #82746f;
            --border-soft: #ece3e0;
        }

        * {
            font-family: "Plus Jakarta Sans", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }

        body {
            background: #f7f4f2;
            color: var(--ink);
        }

        .slip-sheet {
            max-width: 720px;
            margin: 2rem auto;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 20px 45px rgba(36, 27, 26, 0.1);
            overflow: hidden;
        }

        .slip-letterhead {
            background: linear-gradient(135deg, var(--brand-red-light), var(--brand-red-dark));
            color: #fdece9;
            padding: 1.75rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .slip-letterhead-brand {
            display: flex;
            align-items: center;
            gap: 0.85rem;
        }

        .slip-logo {
            width: 46px;
            height: 46px;
            border-radius: 10px;
            background: #fff;
            padding: 4px;
        }

        .slip-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .slip-letterhead-brand .name {
            font-weight: 800;
            font-size: 1.05rem;
            letter-spacing: 0.01em;
        }

        .slip-letterhead-brand .sub {
            font-size: 0.75rem;
            color: rgba(255, 236, 233, 0.8);
        }

        .slip-letterhead-kode {
            text-align: right;
            font-size: 0.78rem;
            color: rgba(255, 236, 233, 0.85);
        }

        .slip-letterhead-kode strong {
            display: block;
            font-size: 0.95rem;
            color: #fff;
        }

        .slip-body {
            padding: 2rem;
        }

        .slip-title {
            text-align: center;
            font-weight: 800;
            font-size: 1.15rem;
            letter-spacing: 0.04em;
            color: var(--ink);
            margin-bottom: 1.5rem;
        }

        .slip-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.6rem 1.5rem;
            padding: 1rem 1.15rem;
            background: #faf7f6;
            border: 1px solid var(--border-soft);
            border-radius: 12px;
            margin-bottom: 1.5rem;
        }

        .slip-info-item .label {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--muted);
            margin-bottom: 0.1rem;
        }

        .slip-info-item .value {
            font-size: 0.92rem;
            font-weight: 600;
            color: var(--ink);
        }

        .slip-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1rem;
        }

        .slip-table td {
            padding: 0.6rem 0.15rem;
            font-size: 0.92rem;
            border-bottom: 1px solid var(--border-soft);
        }

        .slip-table td:last-child {
            text-align: right;
            font-weight: 600;
        }

        .slip-table tr.potongan td {
            color: var(--brand-red-dark);
        }

        .slip-total {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(193, 39, 45, 0.06);
            border: 1px solid rgba(193, 39, 45, 0.18);
            border-radius: 12px;
            padding: 1rem 1.25rem;
            margin-top: 0.75rem;
        }

        .slip-total .label {
            font-weight: 700;
            color: var(--brand-red-dark);
            font-size: 0.92rem;
        }

        .slip-total .value {
            font-weight: 800;
            font-size: 1.3rem;
            color: var(--brand-red-dark);
            letter-spacing: -0.01em;
        }

        .slip-footnote {
            font-size: 0.8rem;
            color: var(--muted);
            margin-top: 1.25rem;
        }

        .slip-actions {
            padding: 0 2rem 2rem;
            display: flex;
            gap: 0.6rem;
        }

        .btn-brand {
            background: linear-gradient(135deg, var(--brand-red-light), var(--brand-red-dark));
            border: none;
            color: #fff;
            font-weight: 600;
        }

        .btn-brand:hover {
            color: #fff;
            box-shadow: 0 8px 18px rgba(193, 39, 45, 0.28);
        }

        @media print {
            body { background: #fff; }
            .no-print { display: none; }
            .slip-sheet { box-shadow: none; margin: 0; border-radius: 0; }
        }
    </style>
</head>
<body>
<div class="slip-sheet">
    <div class="slip-letterhead">
        <div class="slip-letterhead-brand">
            <div class="slip-logo"><img src="<?= base_url('assets/img/logo-pt-kecap.png') ?>" alt="PT Kecap"></div>
            <div>
                <div class="name">PT KECAP</div>
                <div class="sub">Sistem Informasi Penggajian</div>
            </div>
        </div>
        <div class="slip-letterhead-kode">
            Kode Slip
            <strong><?= esc($slip['kode_slip']) ?></strong>
        </div>
    </div>

    <div class="slip-body">
        <div class="slip-title">SLIP GAJI KARYAWAN</div>

        <div class="slip-info">
            <div class="slip-info-item">
                <div class="label">Nama Karyawan</div>
                <div class="value"><?= esc($slip['nama']) ?></div>
            </div>
            <div class="slip-info-item">
                <div class="label">Kode Karyawan</div>
                <div class="value"><?= esc($slip['kode_karyawan']) ?></div>
            </div>
            <div class="slip-info-item">
                <div class="label">Jabatan</div>
                <div class="value"><?= esc($slip['nama_jabatan']) ?></div>
            </div>
            <div class="slip-info-item">
                <div class="label">Periode</div>
                <div class="value"><?= esc($slip['bulan']) ?> / <?= esc($slip['tahun']) ?></div>
            </div>
            <?php if (! empty($slip['nomor_rekening'])): ?>
            <div class="slip-info-item">
                <div class="label">Bank Tujuan</div>
                <div class="value"><?= esc($slip['nama_bank']) ?></div>
            </div>
            <div class="slip-info-item">
                <div class="label">No. Rekening</div>
                <div class="value"><?= esc($slip['nomor_rekening']) ?></div>
            </div>
            <?php endif; ?>
        </div>

        <table class="slip-table">
            <tr>
                <td>Gaji Pokok</td>
                <td>Rp <?= number_format((float) $slip['gaji_pokok'], 0, ',', '.') ?></td>
            </tr>
            <tr>
                <td>Tunjangan</td>
                <td>Rp <?= number_format((float) $slip['tunjangan'], 0, ',', '.') ?></td>
            </tr>
            <tr>
                <td>Uang Lembur</td>
                <td>Rp <?= number_format((float) $slip['uang_lembur'], 0, ',', '.') ?></td>
            </tr>
            <tr class="potongan">
                <td>Potongan</td>
                <td>- Rp <?= number_format((float) $slip['potongan'], 0, ',', '.') ?></td>
            </tr>
        </table>

        <div class="slip-total">
            <div class="label">Total Gaji Diterima</div>
            <div class="value">Rp <?= number_format((float) $slip['total_gaji'], 0, ',', '.') ?></div>
        </div>

        <p class="slip-footnote">Tanggal dibayarkan: <?= esc($slip['tanggal_gaji']) ?></p>
    </div>

    <div class="slip-actions no-print">
        <button onclick="window.print()" class="btn btn-brand"><i class="bi bi-printer-fill me-1"></i>Cetak / Print</button>
        <a href="<?= site_url('dashboard') ?>" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div>
</body>
</html>
