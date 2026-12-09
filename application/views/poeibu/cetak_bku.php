<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BKU Gerakan Poe Ibu — <?= htmlspecialchars($tgl_awal) ?> s/d <?= htmlspecialchars($tgl_akhir) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        @page {
            size: A4 landscape;
            margin: 12mm 14mm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            background: #e2e8f0;
            color: #0f172a;
            margin: 0;
            padding: 20px;
            font-size: 12px;
        }
        .bku-toolbar {
            max-width: 1080px;
            margin: 0 auto 14px auto;
            background: #ffffff;
            border-radius: 12px;
            padding: 10px 16px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.08);
            font-family: system-ui, -apple-system, sans-serif;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .bku-sheet {
            max-width: 1080px;
            margin: 0 auto;
            background: #ffffff;
            padding: 24px 28px;
            box-shadow: 0 6px 24px rgba(15, 23, 42, 0.1);
        }
        .kop-header {
            border-bottom: 3px double #0f172a;
            padding-bottom: 10px;
            margin-bottom: 14px;
            text-align: center;
        }
        .kop-header img {
            max-height: 92px;
            max-width: 100%;
            object-fit: contain;
        }
        .bku-title {
            text-align: center;
            margin-bottom: 14px;
        }
        .bku-title h4 {
            font-weight: 700;
            letter-spacing: 0.04em;
            margin: 0;
            font-size: 16px;
        }
        .bku-meta {
            width: 100%;
            margin-bottom: 10px;
            font-size: 12px;
        }
        .bku-meta td {
            padding: 2px 4px;
            vertical-align: top;
        }
        .tbl-bku {
            width: 100%;
            border-collapse: collapse;
            font-size: 11.5px;
        }
        .tbl-bku th, .tbl-bku td {
            border: 1px solid #1e293b;
            padding: 5px 7px;
            vertical-align: top;
        }
        .tbl-bku thead th {
            background: #f1f5f9 !important;
            text-align: center;
            font-weight: 700;
            vertical-align: middle;
        }
        .tbl-bku tfoot td, .tbl-bku tfoot th {
            background: #f8fafc !important;
            font-weight: 700;
        }
        .num {
            text-align: right;
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }
        .closing-box {
            margin-top: 12px;
            border: 1px solid #334155;
            padding: 8px 12px;
            font-size: 11.5px;
            background: #fafafa;
        }
        .ttd-grid {
            margin-top: 22px;
            display: flex;
            justify-content: space-between;
            page-break-inside: avoid;
        }
        .ttd-col {
            width: 38%;
            text-align: center;
            font-size: 12px;
        }
        .ttd-space {
            height: 62px;
        }
        [contenteditable="true"] {
            border-bottom: 1px dashed #94a3b8;
            padding: 0 3px;
        }
        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }
            .bku-toolbar {
                display: none !important;
            }
            .bku-sheet {
                box-shadow: none;
                max-width: 100%;
                padding: 0;
            }
            [contenteditable="true"] {
                border-bottom: none;
            }
        }
    </style>
</head>
<body>
<?php
$nama_sekolah = !empty($sekolah->sekolah) ? $sekolah->sekolah : 'SMA NEGERI 4 TASIKMALAYA';
$npsn = !empty($sekolah->npsn) ? $sekolah->npsn : '-';
$alamat = !empty($sekolah->alamat) ? $sekolah->alamat : 'Jl. Letkol R.E. Djaelani, Tasikmalaya';
$kota = !empty($sekolah->kota) ? $sekolah->kota : 'Tasikmalaya';
$kepsek = !empty($sekolah->kepsek) ? $sekolah->kepsek : '........................................';
$nip_kepsek = !empty($sekolah->nip) ? $sekolah->nip : '................................';
$qs = '?tgl_awal=' . urlencode($tgl_awal) . '&tgl_akhir=' . urlencode($tgl_akhir) . (!empty($rombel_id) ? '&rombel_id=' . (int) $rombel_id : '');

function bku_terbilang($angka) {
    $angka = abs((int) $angka);
    $baca = ['', 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima', 'Enam', 'Tujuh', 'Delapan', 'Sembilan', 'Sepuluh', 'Sebelas'];
    if ($angka < 12) return ' ' . $baca[$angka];
    if ($angka < 20) return bku_terbilang($angka - 10) . ' Belas';
    if ($angka < 100) return bku_terbilang(intdiv($angka, 10)) . ' Puluh' . bku_terbilang($angka % 10);
    if ($angka < 200) return ' Seratus' . bku_terbilang($angka - 100);
    if ($angka < 1000) return bku_terbilang(intdiv($angka, 100)) . ' Ratus' . bku_terbilang($angka % 100);
    if ($angka < 2000) return ' Seribu' . bku_terbilang($angka - 1000);
    if ($angka < 1000000) return bku_terbilang(intdiv($angka, 1000)) . ' Ribu' . bku_terbilang($angka % 1000);
    if ($angka < 1000000000) return bku_terbilang(intdiv($angka, 1000000)) . ' Juta' . bku_terbilang($angka % 1000000);
    return ' ' . number_format($angka, 0, ',', '.');
}
$saldo_akhir = (int) ($buku_kas['saldo_akhir_periode'] ?? 0);
$terbilang_str = $saldo_akhir === 0 ? 'Nol Rupiah' : trim(bku_terbilang($saldo_akhir)) . ' Rupiah';
?>

<div class="bku-toolbar">
    <div class="d-flex align-items-center gap-2">
        <a href="<?= base_url('poeibu' . $qs) ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-semibold">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Poe Ibu
        </a>
        <span class="small text-muted">Tips: Nama penandatangan bisa diklik untuk diedit sebelum cetak PDF.</span>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('poeibu/export_saldo_csv' . $qs) ?>" class="btn btn-sm btn-success rounded-pill px-3 fw-semibold">
            <i class="bi bi-file-earmark-spreadsheet me-1"></i> Export CSV BKU
        </a>
        <button type="button" onclick="window.print()" class="btn btn-sm btn-primary rounded-pill px-4 fw-bold">
            <i class="bi bi-printer-fill me-1"></i> Cetak / Simpan PDF (A4 Landscape)
        </button>
    </div>
</div>

<div class="bku-sheet">
    <!-- Kop Surat -->
    <div class="kop-header">
        <?php if (!empty($sekolah->kop_surat) && file_exists(FCPATH . 'assets/' . $sekolah->kop_surat)): ?>
            <img src="<?= base_url('assets/' . $sekolah->kop_surat) ?>" alt="Kop Surat Sekolah">
        <?php else: ?>
            <div style="font-size: 13px; font-weight: 700;">PEMERINTAH DAERAH PROVINSI JAWA BARAT</div>
            <div style="font-size: 13px; font-weight: 700;">DINAS PENDIDIKAN</div>
            <div style="font-size: 17px; font-weight: 700; margin: 2px 0;"><?= strtoupper(htmlspecialchars($nama_sekolah)) ?></div>
            <div style="font-size: 11px;"><?= htmlspecialchars($alamat) ?> &bull; NPSN: <?= htmlspecialchars($npsn) ?></div>
        <?php endif; ?>
    </div>

    <!-- Judul BKU -->
    <div class="bku-title">
        <h4>BUKU KAS UMUM (BKU)</h4>
        <div style="font-size: 13px; font-weight: 700;">GERAKAN REREONGAN SAPOE SAREBU (POE IBU)</div>
        <div style="font-size: 11px; color: #334155;">Berdasarkan SE Gubernur Jawa Barat No. 149/PMD.03.04/KESRA</div>
    </div>

    <!-- Identitas BKU -->
    <table class="bku-meta">
        <tr>
            <td style="width: 14%;">Nama Satuan Pendidikan</td>
            <td style="width: 2%;">:</td>
            <td style="width: 38%;"><b><?= htmlspecialchars($nama_sekolah) ?></b></td>
            <td style="width: 14%;">Periode Laporan</td>
            <td style="width: 2%;">:</td>
            <td style="width: 30%;"><b><?= date('d/m/Y', strtotime($tgl_awal)) ?> s/d <?= date('d/m/Y', strtotime($tgl_akhir)) ?></b></td>
        </tr>
        <tr>
            <td>Sumber Dana</td>
            <td>:</td>
            <td>Partisipasi Sukarela Gerakan Rereongan Poe Ibu (PPP)</td>
            <td>Lingkup Kelas</td>
            <td>:</td>
            <td><?= htmlspecialchars($kelas_label) ?></td>
        </tr>
    </table>

    <!-- Tabel Standar BKU -->
    <table class="tbl-bku">
        <thead>
            <tr>
                <th style="width: 4%;">No.</th>
                <th style="width: 9%;">Tanggal</th>
                <th style="width: 13%;">No. Bukti</th>
                <th style="width: 29%;">Uraian Transaksi</th>
                <th style="width: 11%;">Kategori</th>
                <th style="width: 11%;">Penerimaan<br>(Debit) Rp</th>
                <th style="width: 11%;">Pengeluaran<br>(Kredit) Rp</th>
                <th style="width: 12%;">Saldo<br>(Rp)</th>
            </tr>
            <tr style="font-size: 10px; color: #475569;">
                <th>1</th><th>2</th><th>3</th><th>4</th><th>5</th><th>6</th><th>7</th><th>8</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="text-center">1</td>
                <td class="text-center"><?= date('d/m/Y', strtotime($tgl_awal)) ?></td>
                <td class="text-center">SA-<?= date('Ymd', strtotime($tgl_awal)) ?></td>
                <td><b>Saldo Awal Kas Poe Ibu</b> (Sebelum <?= date('d/m/Y', strtotime($tgl_awal)) ?>)</td>
                <td class="text-center">Saldo Awal</td>
                <td class="num"><?= $buku_kas['saldo_awal'] > 0 ? number_format($buku_kas['saldo_awal'], 0, ',', '.') : '-' ?></td>
                <td class="num">-</td>
                <td class="num"><b><?= number_format($buku_kas['saldo_awal'], 0, ',', '.') ?></b></td>
            </tr>
            <?php
            $no = 2;
            foreach ($buku_kas['mutasi'] as $m):
                $ymd = date('Ymd', strtotime($m['tanggal']));
                $kode_bukti = ($m['jenis'] === 'masuk' ? 'PBM-' : 'PGU-') . $ymd . '-' . str_pad((string) $m['id'], 3, '0', STR_PAD_LEFT);
            ?>
            <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td class="text-center"><?= date('d/m/Y', strtotime($m['tanggal'])) ?></td>
                <td class="text-center"><?= htmlspecialchars($kode_bukti) ?></td>
                <td>
                    <div><b><?= htmlspecialchars($m['judul']) ?></b></div>
                    <?php if (!empty($m['uraian']) && $m['uraian'] !== '-'): ?>
                        <div style="font-size: 10.5px; color: #334155;"><?= htmlspecialchars($m['uraian']) ?> (Oleh: <?= htmlspecialchars($m['pencatat']) ?>)</div>
                    <?php endif; ?>
                </td>
                <td class="text-center"><?= htmlspecialchars($m['kategori']) ?></td>
                <td class="num"><?= $m['debit'] > 0 ? number_format($m['debit'], 0, ',', '.') : '-' ?></td>
                <td class="num"><?= $m['kredit'] > 0 ? number_format($m['kredit'], 0, ',', '.') : '-' ?></td>
                <td class="num"><?= number_format($m['saldo_berjalan'], 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5" class="text-end">JUMLAH MUTASI PERIODE INI</td>
                <td class="num"><?= number_format($buku_kas['total_masuk_periode'], 0, ',', '.') ?></td>
                <td class="num"><?= number_format($buku_kas['total_keluar_periode'], 0, ',', '.') ?></td>
                <td class="num"></td>
            </tr>
            <tr>
                <td colspan="5" class="text-end">SALDO AKHIR KAS POE IBU PER <?= date('d/m/Y', strtotime($tgl_akhir)) ?></td>
                <td class="num"><?= number_format($buku_kas['saldo_awal'] + $buku_kas['total_masuk_periode'], 0, ',', '.') ?></td>
                <td class="num"><?= number_format($buku_kas['total_keluar_periode'], 0, ',', '.') ?></td>
                <td class="num" style="font-size: 13px;">Rp <?= number_format($saldo_akhir, 0, ',', '.') ?></td>
            </tr>
        </tfoot>
    </table>

    <!-- Penutupan Kas BKU -->
    <div class="closing-box">
        <div><b>Penutupan Buku Kas Umum:</b> Pada hari ini tanggal <b><?= date('d/m/Y', strtotime($tgl_akhir)) ?></b> Buku Kas Umum Gerakan Poe Ibu ditutup dengan keadaan sebagai berikut:</div>
        <div class="mt-1">
            Saldo Awal: <b>Rp <?= number_format($buku_kas['saldo_awal'], 0, ',', '.') ?></b> &bull;
            Jumlah Penerimaan: <b>Rp <?= number_format($buku_kas['total_masuk_periode'], 0, ',', '.') ?></b> &bull;
            Jumlah Pengeluaran: <b>Rp <?= number_format($buku_kas['total_keluar_periode'], 0, ',', '.') ?></b> &bull;
            <b>Saldo Akhir Kas: Rp <?= number_format($saldo_akhir, 0, ',', '.') ?></b>
            (<i><?= htmlspecialchars($terbilang_str) ?></i>)
        </div>
    </div>

    <!-- Pengesahan -->
    <div class="ttd-grid">
        <div class="ttd-col">
            <div>Mengetahui,</div>
            <div>Kepala <?= htmlspecialchars($nama_sekolah) ?></div>
            <div class="ttd-space"></div>
            <div><b><u contenteditable="true"><?= htmlspecialchars($kepsek) ?></u></b></div>
            <div>NIP. <span contenteditable="true"><?= htmlspecialchars($nip_kepsek) ?></span></div>
        </div>
        <div class="ttd-col">
            <div><span contenteditable="true"><?= htmlspecialchars($kota) ?></span>, <?= date('d F Y') ?></div>
            <div>Pengelola / Bendahara Poe Ibu</div>
            <div class="ttd-space"></div>
            <div><b><u contenteditable="true"><?= htmlspecialchars($pengelola) ?></u></b></div>
            <div>NIP. <span contenteditable="true">................................</span></div>
        </div>
    </div>
</div>
</body>
</html>
