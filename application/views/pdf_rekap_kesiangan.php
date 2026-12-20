<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Rekap Kesiangan Siswa - <?= htmlspecialchars($sekolah->sekolah ?? 'SMAN 4 Tasikmalaya', ENT_QUOTES, 'UTF-8') ?></title>
    <style>
        @page {
            size: A4;
            margin: 14mm 14mm 16mm 14mm;
        }
        body {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 9pt;
            line-height: 1.38;
            color: #1e293b;
            margin: 0;
            padding: 0;
        }
        .page-footer {
            position: fixed;
            bottom: -11mm;
            left: 0;
            right: 0;
            height: 9mm;
            font-size: 7.5pt;
            color: #64748b;
            border-top: 0.5pt solid #cbd5e1;
            padding-top: 2mm;
        }
        .page-footer table {
            width: 100%;
            border-collapse: collapse;
        }
        .page-number:after {
            content: counter(page);
        }

        /* Kop Surat */
        .kop-wrapper {
            width: 100%;
            border-bottom: 2.5pt solid #0f172a;
            padding-bottom: 6px;
            margin-bottom: 10px;
        }
        .kop-table {
            width: 100%;
            border-collapse: collapse;
        }
        .kop-table td {
            vertical-align: middle;
        }
        .kop-logo {
            max-height: 62px;
            max-width: 68px;
        }
        .kop-text {
            text-align: center;
            line-height: 1.25;
        }
        .kop-lembaga {
            font-size: 9.5pt;
            font-weight: bold;
            text-transform: uppercase;
            color: #0f172a;
        }
        .kop-dinas {
            font-size: 9.5pt;
            font-weight: bold;
            text-transform: uppercase;
            color: #0f172a;
        }
        .kop-sekolah {
            font-size: 13pt;
            font-weight: bold;
            text-transform: uppercase;
            color: #0f172a;
            margin: 2px 0;
        }
        .kop-alamat {
            font-size: 7.8pt;
            color: #334155;
        }

        /* Judul Laporan */
        .doc-title {
            text-align: center;
            margin: 8px 0 10px 0;
        }
        .doc-title h1 {
            font-size: 11.5pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #0f172a;
            margin: 0 0 2px 0;
        }
        .doc-subtitle {
            font-size: 8.5pt;
            color: #475569;
        }

        /* Metadata Box */
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            background-color: #f8fafc;
            border: 0.75pt solid #cbd5e1;
        }
        .meta-table td {
            padding: 4px 7px;
            font-size: 8.2pt;
            vertical-align: top;
            border: 0.5pt solid #e2e8f0;
        }
        .meta-label {
            color: #475569;
            font-weight: bold;
            width: 16%;
        }
        .meta-val {
            color: #0f172a;
            width: 34%;
        }

        /* KPI Summary */
        .kpi-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 6px 0;
            margin: 0 -6px 10px -6px;
        }
        .kpi-cell {
            width: 25%;
            background-color: #f8fafc;
            border: 0.75pt solid #cbd5e1;
            border-top: 2.5pt solid #3b82f6;
            padding: 6px 8px;
            text-align: center;
        }
        .kpi-cell.kpi-danger { border-top-color: #dc2626; }
        .kpi-cell.kpi-warning { border-top-color: #d97706; }
        .kpi-cell.kpi-indigo { border-top-color: #4f46e5; }
        .kpi-num {
            font-size: 13pt;
            font-weight: bold;
            color: #0f172a;
            line-height: 1.2;
        }
        .kpi-lbl {
            font-size: 7.3pt;
            text-transform: uppercase;
            color: #64748b;
            font-weight: bold;
            margin-top: 2px;
        }
        .kpi-sub {
            font-size: 7pt;
            color: #475569;
            margin-top: 1px;
        }

        /* Section Title */
        .section-heading {
            font-size: 9.5pt;
            font-weight: bold;
            color: #0f172a;
            text-transform: uppercase;
            border-left: 3pt solid #0f172a;
            padding-left: 6px;
            margin: 12px 0 6px 0;
        }
        .note-box {
            background-color: #fffbeb;
            border: 0.75pt solid #fde68a;
            color: #92400e;
            font-size: 7.8pt;
            padding: 5px 8px;
            margin-bottom: 8px;
        }

        /* Data Tables */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        .data-table thead {
            display: table-header-group;
        }
        .data-table tr {
            page-break-inside: avoid;
        }
        .data-table th {
            background-color: #1e293b;
            color: #ffffff;
            font-size: 7.8pt;
            font-weight: bold;
            text-align: center;
            padding: 5px 5px;
            border: 0.6pt solid #334155;
        }
        .data-table td {
            font-size: 8pt;
            padding: 4px 5px;
            border: 0.6pt solid #cbd5e1;
            vertical-align: middle;
        }
        .data-table tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .data-table tbody tr.row-high {
            background-color: #fef2f2;
        }
        .data-table tfoot td {
            background-color: #e2e8f0;
            font-weight: bold;
            font-size: 8.2pt;
            color: #0f172a;
            border: 0.75pt solid #94a3b8;
            padding: 5px;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .fw-bold { font-weight: bold; }
        .text-muted { color: #64748b; }

        .badge {
            display: inline-block;
            padding: 1.5px 5px;
            font-size: 7pt;
            font-weight: bold;
            border-radius: 3px;
        }
        .badge-danger { background-color: #fee2e2; color: #991b1b; }
        .badge-warning { background-color: #fef3c7; color: #92400e; }
        .badge-info { background-color: #e0f2fe; color: #075985; }
        .badge-success { background-color: #dcfce7; color: #166534; }
        .badge-neutral { background-color: #f1f5f9; color: #475569; }

        /* Signature */
        .signature-wrapper {
            width: 100%;
            margin-top: 18px;
            page-break-inside: avoid;
        }
        .signature-table {
            width: 100%;
            border-collapse: collapse;
        }
        .signature-table td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            font-size: 8.5pt;
            padding: 0 12px;
        }
        .sig-space {
            height: 52px;
        }
        .sig-name {
            font-weight: bold;
            text-decoration: underline;
            color: #0f172a;
        }
        .sig-nip {
            font-size: 7.8pt;
            color: #334155;
        }
        .nowrap { white-space: nowrap; }
        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>

<?php
    $esc = function ($v) {
        return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
    };
    $bulan_indo = array(
        '01' => 'Jan', '02' => 'Feb', '03' => 'Mar', '04' => 'Apr',
        '05' => 'Mei', '06' => 'Jun', '07' => 'Jul', '08' => 'Agu',
        '09' => 'Sep', '10' => 'Okt', '11' => 'Nov', '12' => 'Des',
    );
    $fmt_tgl = function ($tgl) use ($bulan_indo) {
        if (empty($tgl) || $tgl === '0000-00-00') {
            return '-';
        }
        $ts = strtotime($tgl);
        if (!$ts) {
            return $tgl;
        }
        $m = date('m', $ts);
        return date('d', $ts) . ' ' . ($bulan_indo[$m] ?? $m) . ' ' . date('Y', $ts);
    };

    $total_siswa_terkelas = 0;
    $total_kejadian_terkelas = 0;
    $total_siswa_unik_kelas = 0;
    $total_k10_kelas = 0;
    $total_l10_kelas = 0;
    $total_poin_kelas = 0;
    $kelas_dengan_kasus = 0;

    foreach ($rekap_per_kelas as $rk) {
        $total_siswa_terkelas += (int) $rk->total_siswa_kelas;
        $total_kejadian_terkelas += (int) $rk->jumlah_kesiangan;
        $total_siswa_unik_kelas += (int) $rk->jumlah_siswa;
        $total_k10_kelas += (int) $rk->jml_kurang_10;
        $total_l10_kelas += (int) $rk->jml_lebih_10;
        $total_poin_kelas += (int) $rk->total_poin;
        if ((int) $rk->jumlah_kesiangan > 0) {
            $kelas_dengan_kasus++;
        }
    }

    $scope_label = 'Seluruh Kelas Aktif (' . count($rekap_per_kelas) . ' Rombel)';
    if ($mode === 'kelas' && $rombel_info) {
        $scope_label = 'Kelas ' . $rombel_info->rombel_nama . ' (Wali Kelas: ' . ($rombel_info->nama_walikelas ?: '-') . ')';
    } elseif (!empty($target_rombel) && !empty($rekap_per_kelas)) {
        $scope_label = 'Kelas ' . $rekap_per_kelas[0]->rombel_nama;
    }
?>

<div class="page-footer">
    <table>
        <tr>
            <td class="text-left">
                SASTI - Sistem Informasi Kesiswaan <?= $esc($sekolah->sekolah ?? 'SMAN 4 Tasikmalaya') ?> | Dicetak: <?= $esc($waktu_cetak) ?>
            </td>
            <td class="text-right">
                Halaman <span class="page-number"></span>
            </td>
        </tr>
    </table>
</div>

<!-- KOP SURAT -->
<div class="kop-wrapper">
    <?php if (!empty($kop_img_data)): ?>
        <div class="text-center">
            <img src="<?= $kop_img_data ?>" alt="Kop Surat Sekolah" style="max-width: 100%; max-height: 92px; height: auto;">
        </div>
    <?php else: ?>
        <table class="kop-table">
            <tr>
                <td style="width: 14%; text-align: center;">
                    <?php if (!empty($logo_kiri_data)): ?>
                        <img src="<?= $logo_kiri_data ?>" class="kop-logo" alt="Logo Daerah">
                    <?php endif; ?>
                </td>
                <td style="width: 72%;" class="kop-text">
                    <?php if (!empty($sekolah->lembaga)): ?>
                        <div class="kop-lembaga"><?= $esc($sekolah->lembaga) ?></div>
                    <?php endif; ?>
                    <?php if (!empty($sekolah->domisili)): ?>
                        <div class="kop-dinas"><?= $esc($sekolah->domisili) ?></div>
                    <?php endif; ?>
                    <div class="kop-sekolah"><?= $esc($sekolah->sekolah ?? 'SMAN 4 TASIKMALAYA') ?></div>
                    <div class="kop-alamat">
                        <?= $esc($sekolah->alamat ?? '') ?><?= !empty($sekolah->kota) ? ' - ' . $esc($sekolah->kota) : '' ?><?= !empty($sekolah->kode_pos) ? ' ' . $esc($sekolah->kode_pos) : '' ?>
                        <?php if (!empty($sekolah->telepon)): ?>
                            &bull; Telp. <?= $esc($sekolah->telepon) ?>
                        <?php endif; ?>
                        <br>
                        <?php if (!empty($sekolah->website)): ?>
                            Website: <?= $esc($sekolah->website) ?>
                        <?php endif; ?>
                        <?php if (!empty($sekolah->email)): ?>
                            | Email: <?= $esc($sekolah->email) ?>
                        <?php endif; ?>
                    </div>
                </td>
                <td style="width: 14%; text-align: center;">
                    <?php if (!empty($logo_kanan_data)): ?>
                        <img src="<?= $logo_kanan_data ?>" class="kop-logo" alt="Logo Sekolah">
                    <?php endif; ?>
                </td>
            </tr>
        </table>
    <?php endif; ?>
</div>

<!-- JUDUL DOKUMEN -->
<div class="doc-title">
    <h1>
        <?= ($mode === 'kelas' && $rombel_info)
            ? 'LAPORAN DETAIL KETERLAMBATAN SISWA KELAS ' . $esc(strtoupper($rombel_info->rombel_nama))
            : 'LAPORAN REKAPITULASI KETERLAMBATAN SISWA (KESIANGAN)' ?>
    </h1>
    <div class="doc-subtitle">Rekap Disiplin Kedatangan Peserta Didik &bull; <?= $esc($periode_label) ?></div>
</div>

<!-- METADATA FILTER -->
<table class="meta-table">
    <tr>
        <td class="meta-label">Tahun Ajaran</td>
        <td class="meta-val">: <?= $esc($tahun_ajaran) ?></td>
        <td class="meta-label">Periode Data</td>
        <td class="meta-val">: <strong><?= $esc($periode_label) ?></strong></td>
    </tr>
    <tr>
        <td class="meta-label">Lingkup / Scope</td>
        <td class="meta-val">: <?= $esc($scope_label) ?></td>
        <td class="meta-label">Petugas Cetak</td>
        <td class="meta-val">: <?= $esc($pencetak) ?> (<?= $esc($waktu_cetak) ?>)</td>
    </tr>
</table>

<!-- KPI SUMMARY -->
<table class="kpi-table">
    <tr>
        <td class="kpi-cell kpi-danger">
            <div class="kpi-num"><?= number_format((int) $ringkasan_global->total_kejadian) ?></div>
            <div class="kpi-lbl">Total Kejadian</div>
            <div class="kpi-sub">Akumulasi keterlambatan</div>
        </td>
        <td class="kpi-cell">
            <div class="kpi-num"><?= number_format((int) $ringkasan_global->total_siswa_unik) ?></div>
            <div class="kpi-lbl">Siswa Terlibat</div>
            <div class="kpi-sub"><?= ($mode === 'sekolah') ? $kelas_dengan_kasus . ' dari ' . count($rekap_per_kelas) . ' kelas' : 'Siswa unik di kelas' ?></div>
        </td>
        <td class="kpi-cell kpi-warning">
            <div class="kpi-num"><?= number_format((int) $ringkasan_global->jml_kurang_10) ?> / <?= number_format((int) $ringkasan_global->jml_lebih_10) ?></div>
            <div class="kpi-lbl">&lt; 10 Mnt / &gt; 10 Mnt</div>
            <div class="kpi-sub">Komposisi durasi terlambat</div>
        </td>
        <td class="kpi-cell kpi-indigo">
            <div class="kpi-num"><?= number_format((int) $ringkasan_global->total_poin) ?></div>
            <div class="kpi-lbl">Total Poin Sanksi</div>
            <div class="kpi-sub">Akumulasi poin pelanggaran</div>
        </td>
    </tr>
</table>

<?php if ($mode === 'sekolah' && empty($target_rombel) && (int) $ringkasan_global->kejadian_tanpa_rombel > 0): ?>
    <div class="note-box">
        <strong>Catatan Rekonsiliasi Data:</strong> Terdapat <strong><?= (int) $ringkasan_global->kejadian_tanpa_rombel ?></strong> kejadian keterlambatan milik siswa aktif yang belum terpetakan ke rombel aktif tahun berjalan (sehingga tidak muncul pada tabel kelas, namun tetap masuk ke total global &amp; rekap siswa).
    </div>
<?php endif; ?>

<?php if ($mode === 'sekolah'): ?>
    <!-- TABEL REKAP PER KELAS -->
    <div class="section-heading">A. Rekapitulasi Keterlambatan per Kelas (Rombel)</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 11%;">Kelas</th>
                <th style="width: 30%;">Wali Kelas</th>
                <th style="width: 8%;">Siswa Aktif</th>
                <th style="width: 9%;">Siswa Terlambat</th>
                <th style="width: 7%;">&lt; 10<br>Mnt</th>
                <th style="width: 7%;">&gt; 10<br>Mnt</th>
                <th style="width: 10%;">Total Kesiangan</th>
                <th style="width: 7%;">Poin</th>
                <th style="width: 7%;">Rasio</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($rekap_per_kelas)): ?>
                <?php $no = 1; foreach ($rekap_per_kelas as $row): ?>
                    <?php
                        $jml = (int) $row->jumlah_kesiangan;
                        $jsw = (int) $row->jumlah_siswa;
                        $tot_cls = (int) $row->total_siswa_kelas;
                        $rasio = ($tot_cls > 0) ? round(($jsw / $tot_cls) * 100, 1) : 0;
                        $row_class = ($jml >= 80) ? 'row-high' : '';
                    ?>
                    <tr class="<?= $row_class ?>">
                        <td class="text-center"><?= $no++ ?></td>
                        <td class="fw-bold"><?= $esc($row->rombel_nama) ?></td>
                        <td><?= $esc($row->nama_walikelas) ?></td>
                        <td class="text-center"><?= number_format($tot_cls) ?></td>
                        <td class="text-center"><?= number_format($jsw) ?></td>
                        <td class="text-center"><?= number_format((int) $row->jml_kurang_10) ?></td>
                        <td class="text-center"><?= number_format((int) $row->jml_lebih_10) ?></td>
                        <td class="text-center fw-bold">
                            <?php if ($jml >= 80): ?>
                                <span class="badge badge-danger"><?= number_format($jml) ?></span>
                            <?php elseif ($jml >= 30): ?>
                                <span class="badge badge-warning"><?= number_format($jml) ?></span>
                            <?php elseif ($jml > 0): ?>
                                <span class="badge badge-info"><?= number_format($jml) ?></span>
                            <?php else: ?>
                                <span class="badge badge-success">0</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center"><?= number_format((int) $row->total_poin) ?></td>
                        <td class="text-center"><?= $rasio ?>%</td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="10" class="text-center text-muted">Tidak ada data kelas untuk filter yang dipilih.</td>
                </tr>
            <?php endif; ?>
        </tbody>
        <?php if (!empty($rekap_per_kelas)): ?>
            <tfoot>
                <tr>
                    <td colspan="3" class="text-center">TOTAL PER KELAS AKTIF</td>
                    <td class="text-center"><?= number_format($total_siswa_terkelas) ?></td>
                    <td class="text-center"><?= number_format($total_siswa_unik_kelas) ?></td>
                    <td class="text-center"><?= number_format($total_k10_kelas) ?></td>
                    <td class="text-center"><?= number_format($total_l10_kelas) ?></td>
                    <td class="text-center"><?= number_format($total_kejadian_terkelas) ?></td>
                    <td class="text-center"><?= number_format($total_poin_kelas) ?></td>
                    <td class="text-center">
                        <?= ($total_siswa_terkelas > 0) ? round(($total_siswa_unik_kelas / $total_siswa_terkelas) * 100, 1) : 0 ?>%
                    </td>
                </tr>
            </tfoot>
        <?php endif; ?>
    </table>
<?php else: ?>
    <!-- TABEL MINGGUAN UNTUK MODE DETAIL KELAS -->
    <div class="section-heading">A. Tren Keterlambatan Mingguan Kelas <?= $esc($rombel_info ? $rombel_info->rombel_nama : '-') ?></div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 6%;">No</th>
                <th style="width: 14%;">Kode Minggu</th>
                <th style="width: 44%;">Rentang Tanggal Kejadian</th>
                <th style="width: 18%;">Siswa Terlibat</th>
                <th style="width: 18%;">Total Kesiangan</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($kesiangan_per_minggu)): ?>
                <?php $no = 1; foreach ($kesiangan_per_minggu as $m): ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td class="text-center fw-bold"><?= $esc($m->tahun_minggu) ?></td>
                        <td><?= $esc($fmt_tgl($m->tgl_mulai ?? '')) ?> s.d. <?= $esc($fmt_tgl($m->tgl_selesai ?? '')) ?></td>
                        <td class="text-center"><?= number_format((int) ($m->jumlah_siswa ?? 0)) ?> siswa</td>
                        <td class="text-center fw-bold"><?= number_format((int) $m->jumlah_kesiangan) ?> kali</td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center text-muted">Tidak ada data kesiangan mingguan pada periode ini.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
<?php endif; ?>

<!-- BAGIAN B: REKAP SISWA -->
<div class="section-heading">
    <?= ($mode === 'sekolah' && empty($target_rombel))
        ? 'B. Daftar Siswa dengan Frekuensi Keterlambatan Terbanyak (Top ' . count($rekap_per_siswa) . ')'
        : 'B. Rekapitulasi Keterlambatan per Siswa' ?>
</div>
<table class="data-table">
    <thead>
        <tr>
            <th style="width: 4%;">No</th>
            <th style="width: 11%;">NIM</th>
            <th style="<?= ($mode === 'sekolah') ? 'width: 24%;' : 'width: 32%;' ?>">Nama Siswa</th>
            <?php if ($mode === 'sekolah'): ?>
                <th style="width: 9%;">Kelas</th>
            <?php endif; ?>
            <th style="width: 6%;">&lt; 10</th>
            <th style="width: 6%;">&gt; 10</th>
            <th style="width: 7%;">Total</th>
            <th style="width: 6%;">Poin</th>
            <th style="width: 12%;">Terakhir</th>
            <th style="width: 15%;">Tindak Lanjut</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($rekap_per_siswa)): ?>
            <?php $no = 1; foreach ($rekap_per_siswa as $sw): ?>
                <?php
                    $cnt = (int) $sw->jumlah_kesiangan;
                    if ($cnt >= 10) {
                        $status_badge = '<span class="badge badge-danger">Panggilan Ortu / BK</span>';
                    } elseif ($cnt >= 5) {
                        $status_badge = '<span class="badge badge-warning">Pembinaan WK</span>';
                    } elseif ($cnt >= 3) {
                        $status_badge = '<span class="badge badge-info">Peringatan Lisan</span>';
                    } else {
                        $status_badge = '<span class="badge badge-neutral">Pantauan</span>';
                    }
                ?>
                <tr class="<?= ($cnt >= 10) ? 'row-high' : '' ?>">
                    <td class="text-center"><?= $no++ ?></td>
                    <td class="text-center"><?= $esc($sw->nim) ?></td>
                    <td class="fw-bold"><?= $esc($sw->nama) ?></td>
                    <?php if ($mode === 'sekolah'): ?>
                        <td class="text-center"><?= $esc($sw->rombel_nama) ?></td>
                    <?php endif; ?>
                    <td class="text-center"><?= (int) $sw->jml_kurang_10 ?></td>
                    <td class="text-center"><?= (int) $sw->jml_lebih_10 ?></td>
                    <td class="text-center fw-bold"><?= $cnt ?>x</td>
                    <td class="text-center"><?= (int) $sw->total_poin ?></td>
                    <td class="text-center nowrap"><?= $esc($fmt_tgl($sw->terakhir_terlambat)) ?></td>
                    <td class="text-center nowrap"><?= $status_badge ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="<?= ($mode === 'sekolah') ? 10 : 9 ?>" class="text-center text-muted">Tidak ada siswa yang tercatat terlambat pada periode ini.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<?php if (!empty($detail_kejadian)): ?>
    <div class="section-heading">C. Rincian Riwayat Kejadian Keterlambatan (<?= count($detail_kejadian) ?> Data)</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 12%;">Tanggal</th>
                <th style="width: 11%;">NIM</th>
                <th style="<?= ($mode === 'sekolah') ? 'width: 20%;' : 'width: 25%;' ?>">Nama Siswa</th>
                <?php if ($mode === 'sekolah'): ?>
                    <th style="width: 9%;">Kelas</th>
                <?php endif; ?>
                <th style="width: 23%;">Jenis Keterlambatan</th>
                <th style="width: 5%;">Poin</th>
                <th style="width: 16%;">Pencatat</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($detail_kejadian as $dk): ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td class="text-center nowrap"><?= $esc($fmt_tgl($dk->pelanggaran_tgl)) ?></td>
                    <td class="text-center"><?= $esc($dk->nim) ?></td>
                    <td class="fw-bold"><?= $esc($dk->nama) ?></td>
                    <?php if ($mode === 'sekolah'): ?>
                        <td class="text-center"><?= $esc($dk->rombel_nama) ?></td>
                    <?php endif; ?>
                    <td><?= $esc($dk->pelanggaran_nama ?? 'Terlambat') ?></td>
                    <td class="text-center"><?= (int) ($dk->pelanggaran_point ?? 0) ?></td>
                    <td><?= $esc($dk->nama_pencatat ?? '-') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<!-- BLOK TANDA TANGAN -->
<div class="signature-wrapper">
    <table class="signature-table">
        <tr>
            <td>
                Mengetahui,<br>
                Kepala <?= $esc($sekolah->sekolah ?? 'SMAN 4 Tasikmalaya') ?>
                <div class="sig-space"></div>
                <div class="sig-name"><?= $esc($sekolah->kepsek ?? '........................................') ?></div>
                <div class="sig-nip">NIP. <?= $esc($sekolah->nip ?? '..............................') ?></div>
            </td>
            <td>
                <?= $esc($sekolah->kota ?? 'Tasikmalaya') ?>, <?= $esc($tgl_cetak) ?><br>
                <?= ($mode === 'kelas' && $rombel_info) ? 'Wali Kelas ' . $esc($rombel_info->rombel_nama) : 'Wakasek Kesiswaan / Petugas Piket' ?>
                <div class="sig-space"></div>
                <?php if ($mode === 'kelas' && $rombel_info): ?>
                    <div class="sig-name"><?= $esc($rombel_info->nama_walikelas ?: '........................................') ?></div>
                    <div class="sig-nip">NIP. <?= $esc($rombel_info->nip_walikelas ?: '..............................') ?></div>
                <?php else: ?>
                    <div class="sig-name"><?= $esc($pencetak) ?></div>
                    <div class="sig-nip">SASTI - Bidang Kesiswaan</div>
                <?php endif; ?>
            </td>
        </tr>
    </table>
</div>

</body>
</html>
