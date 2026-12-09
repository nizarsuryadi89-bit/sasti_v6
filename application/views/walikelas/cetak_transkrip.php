<?php defined('BASEPATH') or exit('No direct script access allowed');
$nama_sekolah = strtoupper(trim((string) ($sekolah->sekolah ?? 'SMA NEGERI 4 TASIKMALAYA')));
$kota = trim((string) ($sekolah->kota ?? 'Tasikmalaya'));
$kepsek = trim((string) ($sekolah->kepsek ?? 'Dra. Hj. Wiwin Widaniawati, M.Pd.'));
$nip_kepsek = trim((string) ($sekolah->nip ?? '19691030 199303 2 004'));

$logo_file = (!empty($sekolah->logo) && file_exists(FCPATH . 'assets/' . $sekolah->logo))
    ? base_url('assets/' . $sekolah->logo)
    : (file_exists(FCPATH . 'assets/logo_jabar.png') ? base_url('assets/logo_jabar.png') : '');
$stempel_file = (!empty($sekolah->stempel) && file_exists(FCPATH . 'assets/' . $sekolah->stempel))
    ? base_url('assets/' . $sekolah->stempel)
    : (file_exists(FCPATH . 'assets/stempel_sma4.png') ? base_url('assets/stempel_sma4.png') : '');
$ttd_file = (!empty($sekolah->tanda_tangan) && file_exists(FCPATH . 'assets/' . $sekolah->tanda_tangan))
    ? base_url('assets/' . $sekolah->tanda_tangan)
    : (file_exists(FCPATH . 'assets/ttd_kepsek.png') ? base_url('assets/ttd_kepsek.png') : '');

$nama_siswa = $siswa['nama'] ?? '-';
$nim_siswa = $siswa['nim'] ?? '-';
$nisn_siswa = $siswa['nisn'] ?? '-';
$kelas_siswa = $siswa['rombel_nama'] ?? ($siswa['kelas'] ?? '-');
$wk_nama = $walikelas['guru_namalengkap'] ?? '____________________';
$wk_nip = $walikelas['guru_nip'] ?? '-';

$sem_totals = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0, 6 => 0];
$sem_counts = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0, 6 => 0];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transkrip Nilai Semester 1-6 — <?= htmlspecialchars($nama_siswa) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Times New Roman', Times, serif; background: #e2e8f0; color: #000; margin: 0; padding: 14px 0 32px 0; font-size: 10.5pt; }
        .toolbar { max-width: 210mm; margin: 0 auto 12px auto; background: #fff; padding: 10px 16px; border-radius: 10px; font-family: sans-serif; }
        .sheet { width: 210mm; min-height: 297mm; margin: 0 auto; background: #fff; padding: 14mm 16mm; box-shadow: 0 8px 24px rgba(15,23,42,.12); }
        .kop { position: relative; border-bottom: 3px double #000; padding-bottom: 8px; margin-bottom: 12px; min-height: 74px; text-align: center; }
        .kop-logo { position: absolute; left: 0; top: 0; width: 64px; height: 64px; object-fit: contain; }
        .tbl-tr { width: 100%; border-collapse: collapse; font-size: 9.5pt; }
        .tbl-tr th, .tbl-tr td { border: 1px solid #000; padding: 4px 6px; vertical-align: middle; }
        .tbl-tr th { background: #f1f5f9; text-align: center; }
        .ttd-space { position: relative; height: 62px; }
        .ttd-stempel { position: absolute; left: -12px; top: -4px; width: 70px; opacity: 0.85; }
        .ttd-sign { position: relative; z-index: 2; height: 58px; object-fit: contain; }
        @media print {
            body { background: #fff; padding: 0; }
            .toolbar { display: none !important; }
            .sheet { width: 100%; margin: 0; padding: 0; box-shadow: none; }
            @page { size: A4 portrait; margin: 12mm; }
        }
    </style>
</head>
<body>

<div class="toolbar d-flex justify-content-between align-items-center">
    <div class="small text-muted fw-semibold">Transkrip Nilai Semester 1 – 6 (Siap Cetak A4)</div>
    <button type="button" onclick="window.print()" class="btn btn-sm btn-success rounded-pill px-4 fw-bold">
        <i class="bi bi-printer-fill me-1"></i> Cetak / Simpan PDF
    </button>
</div>

<div class="sheet">
    <div class="kop">
        <?php if ($logo_file !== ''): ?>
            <img src="<?= $logo_file ?>" alt="Logo" class="kop-logo">
        <?php endif; ?>
        <div class="fw-bold" style="font-size: 10.5pt;">PEMERINTAH DAERAH PROVINSI JAWA BARAT &bull; DINAS PENDIDIKAN</div>
        <div class="fw-bold" style="font-size: 13.5pt;"><?= htmlspecialchars($nama_sekolah) ?></div>
        <div style="font-size: 8.5pt;"><?= htmlspecialchars($sekolah->alamat ?? 'Jl. Letkol R.E. Djaelani - Cilembang, Kota Tasikmalaya') ?></div>
    </div>

    <div class="text-center mb-3">
        <div class="fw-bold text-decoration-underline" style="font-size: 12pt;">TRANSKRIP NILAI AKADEMIK SISWA</div>
        <div style="font-size: 10pt;">Semester 1 sampai dengan Semester 6</div>
    </div>

    <table style="width: 100%; margin-bottom: 10px; font-size: 10pt;">
        <tr>
            <td style="width: 120px;">Nama Lengkap</td>
            <td style="width: 12px;">:</td>
            <td class="fw-bold"><?= htmlspecialchars($nama_siswa) ?></td>
            <td style="width: 90px;">Kelas</td>
            <td style="width: 12px;">:</td>
            <td class="fw-bold"><?= htmlspecialchars($kelas_siswa) ?></td>
        </tr>
        <tr>
            <td>NIS / NISN</td>
            <td>:</td>
            <td><?= htmlspecialchars($nim_siswa) ?> / <?= htmlspecialchars($nisn_siswa) ?></td>
            <td>Tanggal Cetak</td>
            <td>:</td>
            <td><?= date('d/m/Y') ?></td>
        </tr>
    </table>

    <table class="tbl-tr">
        <thead>
            <tr>
                <th style="width: 28px;">NO</th>
                <th>MATA PELAJARAN</th>
                <th style="width: 48px;">SMT 1</th>
                <th style="width: 48px;">SMT 2</th>
                <th style="width: 48px;">SMT 3</th>
                <th style="width: 48px;">SMT 4</th>
                <th style="width: 48px;">SMT 5</th>
                <th style="width: 48px;">SMT 6</th>
                <th style="width: 58px;">RATA2</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($mapel_list as $mk => $ml):
                $r_sum = 0;
                $r_cnt = 0;
            ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td><?= htmlspecialchars($ml) ?></td>
                    <?php for ($s = 1; $s <= 6; $s++):
                        $val = isset($nilai_arr[$mk . '_' . $s]) ? (float) $nilai_arr[$mk . '_' . $s] : 0;
                        if ($val > 0) {
                            $r_sum += $val;
                            $r_cnt++;
                            $sem_totals[$s] += $val;
                            $sem_counts[$s]++;
                        }
                    ?>
                        <td class="text-center"><?= $val > 0 ? $val : '-' ?></td>
                    <?php endfor; ?>
                    <td class="text-center fw-bold"><?= $r_cnt > 0 ? round($r_sum / $r_cnt, 1) : '-' ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr class="fw-bold" style="background: #f8fafc;">
                <td colspan="2" class="text-end">JUMLAH NILAI</td>
                <?php for ($s = 1; $s <= 6; $s++): ?>
                    <td class="text-center"><?= $sem_totals[$s] > 0 ? $sem_totals[$s] : '-' ?></td>
                <?php endfor; ?>
                <td class="text-center">-</td>
            </tr>
            <tr class="fw-bold" style="background: #f1f5f9;">
                <td colspan="2" class="text-end">RATA-RATA SEMESTER</td>
                <?php
                $all_avgs = [];
                for ($s = 1; $s <= 6; $s++):
                    $avg_s = $sem_counts[$s] > 0 ? round($sem_totals[$s] / $sem_counts[$s], 1) : 0;
                    if ($avg_s > 0) $all_avgs[] = $avg_s;
                ?>
                    <td class="text-center"><?= $avg_s > 0 ? $avg_s : '-' ?></td>
                <?php endfor; ?>
                <td class="text-center"><?= !empty($all_avgs) ? round(array_sum($all_avgs) / count($all_avgs), 1) : '-' ?></td>
            </tr>
        </tfoot>
    </table>

    <div class="d-flex justify-content-between mt-4" style="font-size: 10pt; page-break-inside: avoid;">
        <div style="width: 44%;">
            <div>Mengetahui,</div>
            <div>Kepala <?= htmlspecialchars(ucwords(strtolower($nama_sekolah))) ?></div>
            <div class="ttd-space">
                <?php if ($stempel_file !== ''): ?>
                    <img src="<?= $stempel_file ?>" alt="Stempel" class="ttd-stempel">
                <?php endif; ?>
                <?php if ($ttd_file !== ''): ?>
                    <img src="<?= $ttd_file ?>" alt="TTD" class="ttd-sign">
                <?php endif; ?>
            </div>
            <div class="fw-bold text-decoration-underline"><?= htmlspecialchars($kepsek) ?></div>
            <div>NIP. <?= htmlspecialchars($nip_kepsek) ?></div>
        </div>
        <div style="width: 44%;">
            <div><?= htmlspecialchars($kota) ?>, <?= date('d/m/Y') ?></div>
            <div>Wali Kelas <?= htmlspecialchars($kelas_siswa) ?></div>
            <div class="ttd-space"></div>
            <div class="fw-bold text-decoration-underline"><?= htmlspecialchars($wk_nama) ?></div>
            <div>NIP. <?= htmlspecialchars($wk_nip) ?></div>
        </div>
    </div>
</div>

</body>
</html>
