<?php defined('BASEPATH') or exit('No direct script access allowed');

$bulan_indo = [
    1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
];
$tgl_ts = strtotime($sk->tanggal_tetap ?: date('Y-m-d'));
$tgl_tetap_indo = date('j', $tgl_ts) . ' ' . $bulan_indo[(int) date('n', $tgl_ts)] . ' ' . date('Y', $tgl_ts);

$lembaga_line = $sekolah->lembaga ?? 'PEMERINTAH DAERAH PROVINSI JAWA BARAT';
$domisili_line = $sekolah->domisili ?? 'CABANG DINAS PENDIDIKAN WILAYAH XII';
$raw_sekolah = strtoupper(trim((string) ($sekolah->sekolah ?? 'SMA NEGERI 4 TASIKMALAYA')));
$lokasi_sek = strtoupper(trim((string) ($sekolah->lokasi ?? 'TASIKMALAYA')));
$nama_sekolah_upper = (strpos($raw_sekolah, 'TASIKMALAYA') === false && $lokasi_sek !== '')
    ? trim($raw_sekolah . ' ' . $lokasi_sek)
    : $raw_sekolah;
$nama_sekolah_title = ucwords(strtolower($nama_sekolah_upper));
$nama_sekolah_title = str_replace(['Sma ', 'Sman '], ['SMA ', 'SMAN '], $nama_sekolah_title);

$kepsek_nama = trim((string) ($sk->kepsek_nama ?: ($sekolah->kepsek ?? 'Dra. Hj. Wiwin Widaniawati, M.Pd.')));
$kepsek_nip = trim((string) ($sk->kepsek_nip ?: ($sekolah->nip ?? '19691030 199303 2 004')));
$tempat_tetap = trim((string) ($sk->tempat_tetap ?: ($sekolah->kota ?? 'Tasikmalaya')));

$menimbang_list = json_decode((string) ($sk->menimbang_json ?? '[]'), true);
if (!is_array($menimbang_list)) $menimbang_list = [];
$mengingat_list = json_decode((string) ($sk->mengingat_json ?? '[]'), true);
if (!is_array($mengingat_list)) $mengingat_list = [];

$show_sk = in_array($bagian, ['semua', 'sk'], true);
$show_lampiran_program = in_array($bagian, ['lampiran_program', 'lampiran_tugas'], true) || ($bagian === 'semua' && !empty($tugas_tambahan_list));
$show_lampiran_wali = ($bagian === 'lampiran_wali') || ($bagian === 'semua' && !empty($lampiran_wali));

$grouped_programs = [];
if (!empty($tugas_tambahan_list)) {
    foreach ($tugas_tambahan_list as $tt) {
        $prog_key = trim((string) ($tt->program_nama ?? ''));
        if ($prog_key === '') {
            $prog_key = trim((string) ($tt->nama_tugas ?? 'Tugas Tambahan'));
        }
        $grouped_programs[$prog_key][] = $tt;
    }
}

$logo_file = (!empty($sekolah->logo) && file_exists(FCPATH . 'assets/' . $sekolah->logo))
    ? base_url('assets/' . $sekolah->logo)
    : (file_exists(FCPATH . 'assets/logo_jabar.png') ? base_url('assets/logo_jabar.png') : '');
$stempel_file = (!empty($sekolah->stempel) && file_exists(FCPATH . 'assets/' . $sekolah->stempel))
    ? base_url('assets/' . $sekolah->stempel)
    : (file_exists(FCPATH . 'assets/stempel_sma4.png') ? base_url('assets/stempel_sma4.png') : '');
$ttd_file = (!empty($sekolah->tanda_tangan) && file_exists(FCPATH . 'assets/' . $sekolah->tanda_tangan))
    ? base_url('assets/' . $sekolah->tanda_tangan)
    : (file_exists(FCPATH . 'assets/ttd_kepsek.png') ? base_url('assets/ttd_kepsek.png') : '');

$kepala_sekolah_upper = 'KEPALA ' . preg_replace('/^SMA\s+/i', 'SEKOLAH MENENGAH ATAS ', $nama_sekolah_upper);

$render_ttd_block = function ($with_meta = false, $font_sans = false) use ($tempat_tetap, $tgl_tetap_indo, $nama_sekolah_title, $stempel_file, $ttd_file, $kepsek_nama, $kepsek_nip) {
    $box_style = $font_sans ? 'font-family: Calibri, \'Segoe UI\', Arial, sans-serif; font-size: 10pt;' : '';
    ?>
    <div class="ttd-wrap" style="<?= $with_meta ? '' : 'margin-top: 22px;' ?>">
        <div class="ttd-box" style="<?= $box_style ?>">
            <?php if ($with_meta): ?>
                <table class="ttd-meta-tbl">
                    <tr>
                        <td style="width: 100px;">Ditetapkan di</td>
                        <td style="width: 12px;">:</td>
                        <td><?= htmlspecialchars($tempat_tetap) ?></td>
                    </tr>
                    <tr>
                        <td>Pada Tanggal</td>
                        <td>:</td>
                        <td><?= htmlspecialchars($tgl_tetap_indo) ?></td>
                    </tr>
                </table>
            <?php else: ?>
                <div><?= htmlspecialchars($tempat_tetap) ?>, <?= htmlspecialchars($tgl_tetap_indo) ?></div>
            <?php endif; ?>
            <div>Kepala <?= htmlspecialchars($nama_sekolah_title) ?></div>
            <div class="ttd-space">
                <?php if ($stempel_file !== ''): ?>
                    <img src="<?= $stempel_file ?>" alt="Stempel" class="ttd-stempel">
                <?php endif; ?>
                <?php if ($ttd_file !== ''): ?>
                    <img src="<?= $ttd_file ?>" alt="TTD Kepsek" class="ttd-sign">
                <?php endif; ?>
            </div>
            <div class="ttd-name"><?= htmlspecialchars($kepsek_nama) ?></div>
            <div>NIP. <?= htmlspecialchars($kepsek_nip) ?></div>
        </div>
    </div>
    <?php
};
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SK Penugasan Guru - <?= htmlspecialchars($sk->nomor_sk) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        body {
            background: #e2e8f0;
            font-family: 'Times New Roman', Times, serif;
            color: #000;
            margin: 0;
            padding: 16px 0 40px 0;
            font-size: 11pt;
            line-height: 1.42;
        }
        .no-print-toolbar {
            max-width: 210mm;
            margin: 0 auto 14px auto;
            background: #fff;
            border-radius: 12px;
            padding: 10px 16px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.08);
            font-family: system-ui, -apple-system, sans-serif;
        }
        .sheet-a4 {
            width: 210mm;
            margin: 0 auto 16px auto;
            background: #fff;
            padding: 14mm 18mm 16mm 18mm;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.12);
            box-sizing: border-box;
        }
        .page-break {
            page-break-before: always;
            break-before: page;
        }
        /* Kop Surat Resmi */
        .kop-wrap {
            position: relative;
            border-bottom: 2.5px solid #000;
            padding-bottom: 7px;
            margin-bottom: 16px;
            min-height: 88px;
        }
        .kop-logo {
            position: absolute;
            left: 6px;
            top: 2px;
            width: 68px;
            height: auto;
        }
        .kop-center {
            text-align: center;
            padding: 0 36px;
        }
        .kop-center .line-sm {
            font-size: 12pt;
            line-height: 1.2;
            letter-spacing: 0.3px;
        }
        .kop-center .line-school {
            font-size: 16pt;
            font-weight: bold;
            line-height: 1.25;
            margin: 2px 0;
        }
        .kop-center .line-addr {
            font-size: 9pt;
            font-style: italic;
            line-height: 1.3;
        }
        /* Judul SK */
        .sk-title {
            text-align: center;
            margin-bottom: 14px;
            line-height: 1.35;
        }
        .sk-title .upper-bold {
            font-size: 11.5pt;
            text-transform: uppercase;
        }
        .sk-motto {
            text-align: center;
            font-weight: bold;
            margin: 14px 0 16px 0;
            line-height: 1.35;
        }
        /* Konsiderans & Diktum Tables */
        .sk-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        .sk-table td {
            vertical-align: top;
            padding: 2px 0;
            text-align: justify;
        }
        .sk-col-label { width: 105px; }
        .sk-col-colon { width: 18px; text-align: center !important; }
        .sk-col-letter { width: 22px; }
        .sk-memutuskan {
            text-align: center;
            font-weight: bold;
            letter-spacing: 0.5px;
            margin: 8px 0 12px 0;
            font-size: 11.5pt;
        }
        /* TTD & Stempel */
        .ttd-wrap {
            margin-top: 26px;
            display: flex;
            justify-content: flex-end;
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .ttd-box {
            width: 280px;
            position: relative;
            line-height: 1.35;
        }
        .ttd-meta-tbl {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 4px;
        }
        .ttd-meta-tbl td {
            padding: 1px 0;
            vertical-align: top;
        }
        .ttd-space {
            height: 68px;
            position: relative;
        }
        .ttd-stempel {
            position: absolute;
            left: -42px;
            top: -12px;
            width: 115px;
            opacity: 0.88;
            z-index: 1;
            pointer-events: none;
        }
        .ttd-sign {
            position: absolute;
            left: 16px;
            top: -8px;
            width: 135px;
            z-index: 2;
            pointer-events: none;
        }
        .ttd-name {
            font-weight: bold;
            text-decoration: underline;
        }
        /* Lampiran */
        .lampiran-header {
            font-family: Calibri, 'Segoe UI', Arial, sans-serif;
            font-size: 10pt;
            line-height: 1.35;
            margin-bottom: 10px;
        }
        .tbl-lampiran {
            width: 100%;
            border-collapse: collapse;
            font-family: Calibri, 'Segoe UI', Arial, sans-serif;
            font-size: 8.5pt;
        }
        .tbl-lampiran thead {
            display: table-header-group;
        }
        .tbl-lampiran th,
        .tbl-lampiran td {
            border: 1px solid #000;
            padding: 2.5px 5px;
            vertical-align: middle;
        }
        .tbl-lampiran th {
            text-align: center;
            font-weight: bold;
            font-size: 9pt;
            background: #f8fafc;
            padding: 5px 5px;
        }
        .tbl-lampiran tr {
            page-break-inside: avoid;
            break-inside: avoid;
        }
        @media print {
            body {
                background: #fff;
                padding: 0;
            }
            .no-print-toolbar {
                display: none !important;
            }
            .sheet-a4 {
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                box-shadow: none !important;
            }
            @page {
                size: A4 portrait;
                margin: 14mm 16mm 14mm 16mm;
            }
        }
    </style>
</head>
<body>

<div class="no-print-toolbar d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div class="d-flex align-items-center gap-2">
        <a href="<?= base_url('penugasan_guru?sk_id=' . $sk->id) ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-semibold">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
        <div class="btn-group btn-group-sm" role="group">
            <a href="<?= base_url('penugasan_guru/cetak_sk/' . $sk->id . '?bagian=semua&nomor=' . $nomor_mode) ?>" class="btn <?= $bagian === 'semua' ? 'btn-primary' : 'btn-outline-primary' ?>">SK Lengkap</a>
            <a href="<?= base_url('penugasan_guru/cetak_sk/' . $sk->id . '?bagian=sk&nomor=' . $nomor_mode) ?>" class="btn <?= $bagian === 'sk' ? 'btn-primary' : 'btn-outline-primary' ?>">Naskah SK</a>
            <a href="<?= base_url('penugasan_guru/cetak_sk/' . $sk->id . '?bagian=lampiran_program&nomor=' . $nomor_mode) ?>" class="btn <?= in_array($bagian, ['lampiran_program', 'lampiran_tugas'], true) ? 'btn-primary' : 'btn-outline-primary' ?>">Lampiran Program (<?= count($grouped_programs) ?>)</a>
            <a href="<?= base_url('penugasan_guru/cetak_sk/' . $sk->id . '?bagian=lampiran_wali&nomor=' . $nomor_mode) ?>" class="btn <?= $bagian === 'lampiran_wali' ? 'btn-primary' : 'btn-outline-primary' ?>">Lampiran Guru Wali</a>
        </div>
        <?php if (!empty($program_list)): ?>
            <select class="form-select form-select-sm" style="width: auto; max-width: 240px;" onchange="if(this.value) window.location.href=this.value;">
                <option value="<?= base_url('penugasan_guru/cetak_sk/' . $sk->id . '?bagian=lampiran_program&nomor=' . $nomor_mode) ?>">Semua Program</option>
                <?php foreach ($program_list as $prog): ?>
                    <option value="<?= base_url('penugasan_guru/cetak_sk/' . $sk->id . '?bagian=lampiran_program&program=' . urlencode($prog) . '&nomor=' . $nomor_mode) ?>" <?= ($program_filter ?? '') === $prog ? 'selected' : '' ?>>
                        <?= htmlspecialchars($prog) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        <?php endif; ?>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="<?= base_url('penugasan_guru/cetak_sk/' . $sk->id . '?bagian=' . $bagian . '&nomor=' . ($nomor_mode === 'per_guru' ? 'global' : 'per_guru')) ?>"
           class="btn btn-sm btn-light border rounded-pill px-3">
            No: <?= $nomor_mode === 'per_guru' ? 'Reset per Guru' : 'Urut Global' ?>
        </a>
        <button type="button" onclick="window.print()" class="btn btn-sm btn-primary rounded-pill px-4 fw-bold">
            <i class="bi bi-printer-fill me-1"></i> Cetak / Simpan PDF A4
        </button>
    </div>
</div>

<div class="sheet-a4">
    <?php if ($show_sk): ?>
        <!-- ===================== HALAMAN 1: KOP & KONSIDERANS ===================== -->
        <div class="kop-wrap">
            <?php if ($logo_file !== ''): ?>
                <img src="<?= $logo_file ?>" alt="Logo" class="kop-logo">
            <?php endif; ?>
            <div class="kop-center">
                <div class="line-sm"><?= htmlspecialchars($lembaga_line) ?></div>
                <div class="line-sm">DINAS PENDIDIKAN</div>
                <div class="line-sm"><?= htmlspecialchars($domisili_line) ?></div>
                <div class="line-school"><?= htmlspecialchars($nama_sekolah_upper) ?></div>
                <div class="line-addr">
                    <?= htmlspecialchars($sekolah->alamat ?? 'Jalan Letkol R.E. Djaelani - Cilembang') ?>
                    <?php if (!empty($sekolah->telepon)): ?> &#9742; <?= htmlspecialchars($sekolah->telepon) ?><?php endif; ?><br>
                    <?php if (!empty($sekolah->website)): ?>Website : <?= htmlspecialchars($sekolah->website) ?> &nbsp;&nbsp;<?php endif; ?>
                    <?php if (!empty($sekolah->email)): ?>E-mail : <?= htmlspecialchars($sekolah->email) ?><?php endif; ?><br>
                    <?= htmlspecialchars($tempat_tetap) ?> <?= htmlspecialchars($sekolah->kode_pos ?? '46123') ?>
                </div>
            </div>
        </div>

        <div class="sk-title">
            <div class="upper-bold">SURAT KEPUTUSAN</div>
            <div class="upper-bold"><?= htmlspecialchars($kepala_sekolah_upper) ?></div>
            <div>Nomor : <?= htmlspecialchars($sk->nomor_sk) ?></div>
            <div>Tentang</div>
            <div class="upper-bold"><?= htmlspecialchars($sk->tentang) ?></div>
            <div class="upper-bold">SEMESTER <?= htmlspecialchars(strtoupper($sk->semester)) ?> TAHUN PELAJARAN <?= htmlspecialchars($sk->tahun_pelajaran) ?></div>
        </div>

        <div class="sk-motto">
            <div>Dengan Rahmat Tuhan Yang Maha Esa</div>
            <div>Kepala Sekolah <?= htmlspecialchars($nama_sekolah_title) ?> Provinsi Jawa Barat</div>
        </div>

        <table class="sk-table" style="margin-bottom: 14px;">
            <?php foreach ($menimbang_list as $idx => $txt): ?>
                <tr>
                    <td class="sk-col-label"><?= $idx === 0 ? 'Menimbang' : '' ?></td>
                    <td class="sk-col-colon"><?= $idx === 0 ? ':' : '' ?></td>
                    <td class="sk-col-letter"><?= chr(97 + $idx) ?>.</td>
                    <td><?= nl2br(htmlspecialchars($txt)) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>

        <table class="sk-table">
            <?php foreach ($mengingat_list as $idx => $txt): ?>
                <tr>
                    <td class="sk-col-label"><?= $idx === 0 ? 'Mengingat' : '' ?></td>
                    <td class="sk-col-colon"><?= $idx === 0 ? ':' : '' ?></td>
                    <td class="sk-col-letter"><?= chr(97 + $idx) ?>.</td>
                    <td><?= nl2br(htmlspecialchars($txt)) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>

        <!-- ===================== HALAMAN 2: MEMUTUSKAN & TTD ===================== -->
        <div class="page-break"></div>
        <div class="sk-memutuskan">MEMUTUSKAN :</div>

        <table class="sk-table">
            <tr>
                <td class="sk-col-label">Menetapkan</td>
                <td class="sk-col-colon">:</td>
                <td colspan="2"></td>
            </tr>
            <?php
            $diktums = [
                'Pertama' => $sk->diktum_pertama,
                'Kedua'   => $sk->diktum_kedua,
                'Ketiga'  => $sk->diktum_ketiga,
                'Keempat' => $sk->diktum_keempat,
                'Kelima'  => $sk->diktum_kelima,
            ];
            foreach ($diktums as $label => $isi):
                if (trim((string) $isi) === '') continue;
            ?>
                <tr>
                    <td class="sk-col-label" style="padding-top: 4px;"><?= $label ?></td>
                    <td class="sk-col-colon" style="padding-top: 4px;">:</td>
                    <td colspan="2" style="padding-top: 4px;"><?= nl2br(htmlspecialchars($isi)) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>

        <?php $render_ttd_block(true, false); ?>
    <?php endif; ?>

    <?php
    $has_rendered_section = $show_sk;
    if ($show_lampiran_program && !empty($grouped_programs)):
        $prog_idx = 0;
        foreach ($grouped_programs as $prog_title => $prog_rows):
            $prog_idx++;
            if ($has_rendered_section): ?>
                <div class="page-break"></div>
            <?php endif;
            $has_rendered_section = true;
            $tentang_lampiran = (stripos($prog_title, 'pembagian') === 0 || stripos($prog_title, 'daftar') === 0)
                ? strtoupper($prog_title)
                : 'PEMBAGIAN TUGAS TAMBAHAN GURU SEBAGAI ' . strtoupper($prog_title);
    ?>
        <!-- ===================== LAMPIRAN PROGRAM: <?= htmlspecialchars($prog_title) ?> ===================== -->
        <div class="lampiran-header">
            <div class="fw-bold">LAMPIRAN KEPUTUSAN KEPALA SEKOLAH</div>
            <div>Nomor : <?= htmlspecialchars($sk->nomor_sk) ?></div>
            <div>Tanggal : <?= htmlspecialchars($tgl_tetap_indo) ?></div>
            <div>TENTANG :</div>
            <div class="fw-bold"><?= htmlspecialchars($tentang_lampiran) ?></div>
            <div>Semester <?= strtoupper($sk->semester) === 'GENAP' ? '2 (Genap)' : '1 (Ganjil)' ?> Tahun Pelajaran <?= htmlspecialchars($sk->tahun_pelajaran) ?></div>
        </div>

        <table class="tbl-lampiran">
            <thead>
                <tr>
                    <th style="width: 30px;">NO</th>
                    <th>NAMA GURU</th>
                    <th style="width: 125px;">NIP</th>
                    <th>RINCIAN TUGAS</th>
                    <th style="width: 145px;">KET</th>
                </tr>
            </thead>
            <tbody>
                <?php $nt = 1; foreach ($prog_rows as $tt): ?>
                    <tr>
                        <td class="text-center"><?= $nt++ ?></td>
                        <td><?= htmlspecialchars($tt->guru_namalengkap) ?></td>
                        <td class="text-center"><?= htmlspecialchars($tt->guru_nip ?: '-') ?></td>
                        <td><?= htmlspecialchars($tt->nama_tugas) ?></td>
                        <td><?= htmlspecialchars($tt->keterangan ?: '-') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php $render_ttd_block(false, true); ?>
    <?php
        endforeach;
    elseif ($show_lampiran_program && empty($grouped_programs)):
        if ($has_rendered_section): ?>
            <div class="page-break"></div>
        <?php endif;
        $has_rendered_section = true; ?>
        <div class="lampiran-header">
            <div class="fw-bold">LAMPIRAN KEPUTUSAN KEPALA SEKOLAH</div>
            <div>Nomor : <?= htmlspecialchars($sk->nomor_sk) ?></div>
            <div>Tanggal : <?= htmlspecialchars($tgl_tetap_indo) ?></div>
        </div>
        <p class="text-center py-4">Belum ada data penugasan program sekolah pada SK ini.</p>
    <?php endif; ?>

    <?php if ($show_lampiran_wali): ?>
        <?php if ($has_rendered_section): ?>
            <div class="page-break"></div>
        <?php endif; ?>

        <!-- ===================== LAMPIRAN: GURU WALI ===================== -->
        <div class="lampiran-header">
            <div class="fw-bold">LAMPIRAN KEPUTUSAN KEPALA SEKOLAH</div>
            <div>Nomor : <?= htmlspecialchars($sk->nomor_sk) ?></div>
            <div>Tanggal : <?= htmlspecialchars($tgl_tetap_indo) ?></div>
            <div>TENTANG :</div>
            <div class="fw-bold"><?= htmlspecialchars($sk->judul_lampiran) ?></div>
            <div>Semester <?= strtoupper($sk->semester) === 'GENAP' ? '2 (Genap)' : '1 (Ganjil)' ?> Tahun Pelajaran <?= htmlspecialchars($sk->tahun_pelajaran) ?></div>
        </div>

        <table class="tbl-lampiran">
            <thead>
                <tr>
                    <th style="width: 30px;">NO</th>
                    <th style="width: 82px;">NISN</th>
                    <th style="width: 76px;">NIS</th>
                    <th>NAMA MURID</th>
                    <th style="width: 24px;">JK</th>
                    <th style="width: 52px;">KELAS</th>
                    <th style="width: 185px;">GURU WALI</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($lampiran_wali)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-4">Belum ada data pembagian Guru Wali pada SK ini.</td>
                    </tr>
                <?php else: ?>
                    <?php
                    $global_no = 0;
                    $per_guru_no = 0;
                    $prev_guru_id = null;
                    foreach ($lampiran_wali as $lw):
                        $global_no++;
                        if ($prev_guru_id !== (int) $lw->guru_id) {
                            $per_guru_no = 1;
                            $prev_guru_id = (int) $lw->guru_id;
                        } else {
                            $per_guru_no++;
                        }
                        $no = ($nomor_mode === 'global') ? $global_no : $per_guru_no;
                    ?>
                        <tr>
                            <td class="text-center"><?= $no ?></td>
                            <td class="text-center"><?= htmlspecialchars($lw->nisn) ?></td>
                            <td class="text-center"><?= htmlspecialchars($lw->nim) ?></td>
                            <td><?= htmlspecialchars($lw->nama_murid) ?></td>
                            <td class="text-center"><?= strtoupper((string) $lw->jenis_kelamin) ?></td>
                            <td class="text-center"><?= htmlspecialchars($lw->rombel_nama) ?></td>
                            <td><?= htmlspecialchars($lw->guru_wali) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <?php $render_ttd_block(false, true); ?>
    <?php endif; ?>
</div>

</body>
</html>
