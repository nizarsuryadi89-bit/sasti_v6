<?php
// Excel Leger Nilai Export
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Leger Nilai <?= strtoupper($tipe_ujian) ?> - <?= htmlspecialchars($rombel->rombel_nama) ?></title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
            font-family: Arial, sans-serif;
            font-size: 11pt;
        }
        th, td {
            border: 1px solid #000000;
            padding: 6px;
            vertical-align: middle;
        }
        th {
            background-color: #e2e8f0;
            text-align: center;
            font-weight: bold;
        }
        .text-center { text-align: center; }
        .text-start { text-align: left; }
        .text-end { text-align: right; }
        .fw-bold { font-weight: bold; }
        .header-title {
            text-align: center;
            font-size: 14pt;
            font-weight: bold;
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    <div class="header-title">LEGER NILAI HASIL <?= strtoupper($tipe_ujian) == 'PSAT' ? 'PENILAIAN SUMATIF AKHIR TAHUN (PSAT)' : 'PENILAIAN SUMATIF AKHIR SEMESTER (PSAS)' ?></div>
    <div style="text-align: center; font-size: 12pt; font-weight: bold; margin-bottom: 15px;">SMAN 4 TASIKMALAYA - TAHUN AJARAN <?= htmlspecialchars($tahun_aktif->tahun_ajaran ?? '2026/2027') ?></div>

    <table style="border: none; margin-bottom: 10px;">
        <tr style="border: none;">
            <td style="border: none; width: 15%;"><strong>Kelas / Rombel</strong></td>
            <td style="border: none; width: 2%;">:</td>
            <td style="border: none; width: 33%;"><strong><?= htmlspecialchars($rombel->rombel_nama) ?></strong></td>
            <td style="border: none; width: 15%;"><strong>Wali Kelas</strong></td>
            <td style="border: none; width: 2%;">:</td>
            <td style="border: none; width: 33%;"><strong><?= htmlspecialchars($rombel->nama_walikelas ?? '-') ?></strong></td>
        </tr>
        <tr style="border: none;">
            <td style="border: none;"><strong>Semester</strong></td>
            <td style="border: none;">:</td>
            <td style="border: none;"><?= strtoupper($tipe_ujian) == 'PSAT' ? 'Genap (2)' : 'Ganjil (1)' ?></td>
            <td style="border: none;"><strong>NIP Wali Kelas</strong></td>
            <td style="border: none;">:</td>
            <td style="border: none;"><?= htmlspecialchars($rombel->nip_walikelas ?? '-') ?></td>
        </tr>
    </table>
    <?php if (!empty($leger['semester_sebelumnya_label'])): ?>
        <p style="font-size: 9pt;">Nilai semester sebelumnya (<?= htmlspecialchars($leger['semester_sebelumnya_label']) ?>) adalah referensi saja dan tidak masuk perhitungan PSAS/PSAT.</p>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th rowspan="2" style="width: 40px;">NO</th>
                <th rowspan="2" style="width: 70px;">PERINGKAT</th>
                <th rowspan="2" style="width: 120px;">NISN</th>
                <th rowspan="2" style="width: 100px;">NIM</th>
                <th rowspan="2" style="min-width: 250px;">NAMA PESERTA DIDIK</th>
                <th rowspan="2" style="width: 50px;">L/P</th>
                <th colspan="<?= count($leger['jadwal']) ?>">MATA PELAJARAN (NILAI AKHIR)</th>
                <th rowspan="2" style="width: 80px;">TOTAL NILAI</th>
                <th rowspan="2" style="width: 80px;">RATA-RATA</th>
            </tr>
            <tr>
                <?php foreach ($leger['jadwal'] as $j): ?>
                    <th style="font-size: 9pt;"><?= htmlspecialchars($j->nama_mapel) ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($leger['siswa'] as $s): ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td class="text-center fw-bold"><?= $s['ranking'] ?></td>
                    <td class="text-center" style="mso-number-format:'\@';"><?= htmlspecialchars($s['nisn'] ?: '-') ?></td>
                    <td class="text-center" style="mso-number-format:'\@';"><?= htmlspecialchars($s['nim']) ?></td>
                    <td class="text-start"><?= htmlspecialchars($s['nama']) ?></td>
                    <td class="text-center"><?= strtoupper($s['jk'] ?? '-') ?></td>

                    <?php foreach ($leger['jadwal'] as $j): 
                        $val = $s['nilai_per_mapel'][$j->id]['na'] ?? 0;
                        $nilai_sebelumnya = $s['nilai_sebelumnya_per_mapel'][$j->id] ?? null;
                    ?>
                        <td class="text-center <?= $val >= 75 ? 'fw-bold' : '' ?>">
                            <?= $val > 0 ? $val : '-' ?>
                            <?php if ($nilai_sebelumnya !== null && $nilai_sebelumnya !== ''): ?>
                                <br><span style="font-size: 8pt; color: #0f766e;">Lalu: <?= htmlspecialchars((string) $nilai_sebelumnya) ?></span>
                            <?php endif; ?>
                        </td>
                    <?php endforeach; ?>

                    <td class="text-center fw-bold" style="background-color: #f1f5f9;"><?= $s['total_nilai'] ?></td>
                    <td class="text-center fw-bold" style="background-color: #f1f5f9;"><?= $s['rata_rata'] ?></td>
                </tr>
            <?php endforeach; ?>

            <!-- STATISTIK -->
            <tr style="background-color: #e2e8f0; font-weight: bold;">
                <td colspan="6" class="text-end">RATA-RATA KELAS</td>
                <?php foreach ($leger['jadwal'] as $j): ?>
                    <td class="text-center"><?= $leger['mapel_stat'][$j->id]['avg'] ?? '-' ?></td>
                <?php endforeach; ?>
                <td colspan="2"></td>
            </tr>
            <tr style="background-color: #f8fafc; font-weight: bold;">
                <td colspan="6" class="text-end">NILAI TERTINGGI</td>
                <?php foreach ($leger['jadwal'] as $j): ?>
                    <td class="text-center"><?= $leger['mapel_stat'][$j->id]['max'] ?? '-' ?></td>
                <?php endforeach; ?>
                <td colspan="2"></td>
            </tr>
            <tr style="background-color: #f8fafc; font-weight: bold;">
                <td colspan="6" class="text-end">NILAI TERENDAH</td>
                <?php foreach ($leger['jadwal'] as $j): ?>
                    <td class="text-center"><?= $leger['mapel_stat'][$j->id]['min'] ?? '-' ?></td>
                <?php endforeach; ?>
                <td colspan="2"></td>
            </tr>
        </tbody>
    </table>

    <br><br>
    <table style="border: none; width: 100%;">
        <tr style="border: none;">
            <td style="border: none; width: 60%;"></td>
            <td style="border: none; width: 40%; text-align: center;">
                Tasikmalaya, <?= date('d F Y') ?><br>
                Wali Kelas <?= htmlspecialchars($rombel->rombel_nama) ?><br><br><br><br>
                <strong><u><?= htmlspecialchars($rombel->nama_walikelas ?? '.......................................') ?></u></strong><br>
                NIP. <?= htmlspecialchars($rombel->nip_walikelas ?? '-') ?>
            </td>
        </tr>
    </table>
</body>
</html>
