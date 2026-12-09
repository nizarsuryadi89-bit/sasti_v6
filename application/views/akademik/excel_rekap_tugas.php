<html>
<head>
    <meta charset="utf-8">
    <style>
        table { border-collapse: collapse; width: 100%; font-family: Arial, sans-serif; font-size: 11px; }
        th { background-color: #1e293b; color: #ffffff; font-weight: bold; padding: 8px; border: 1px solid #94a3b8; }
        td { padding: 6px; border: 1px solid #cbd5e1; vertical-align: middle; }
        .text-center { text-align: center; }
        .done { background-color: #dcfce7; color: #166534; font-weight: bold; }
        .miss { background-color: #fee2e2; color: #991b1b; font-weight: bold; }
    </style>
</head>
<body>
    <?php $is_kuis = (isset($mode) && $mode === 'kuis'); ?>
    <h3>REKAPAN LAPORAN <?= $is_kuis ? 'ULANGAN / KUIS' : 'TUGAS &amp; MATERI' ?> SISWA - SASTI v5</h3>
    <table style="width:auto; margin-bottom:10px;">
        <tr><td style="border:none;">Mata Pelajaran</td><td style="border:none;">: <?= htmlspecialchars($info['mapel']) ?></td></tr>
        <tr><td style="border:none;">Kelas</td><td style="border:none;">: <?= htmlspecialchars($info['rombel']) ?></td></tr>
        <tr><td style="border:none;">Wali Kelas</td><td style="border:none;">: <?= htmlspecialchars($info['walikelas']) ?></td></tr>
        <tr><td style="border:none;">Guru Pengampu</td><td style="border:none;">: <?= htmlspecialchars($info['guru']) ?></td></tr>
        <tr><td style="border:none;">Tanggal Laporan</td><td style="border:none;">: <?= $tanggal ?></td></tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIS / NIM</th>
                <th>Nama Siswa</th>
                <?php foreach ($materi as $m): ?>
                    <th><?= $m->kode_singkat ?> - <?= htmlspecialchars($m->judul) ?></th>
                <?php endforeach; ?>
                <th>Total Sudah</th>
                <th>Total Belum</th>
                <th>% Tuntas</th>
                <th>Daftar <?= $is_kuis ? 'Kuis Belum Selesai' : 'Tugas Belum Dikerjakan' ?></th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($rekap_siswa as $rs): ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td>'<?= htmlspecialchars($rs['nim']) ?></td>
                    <td><?= htmlspecialchars($rs['nama']) ?></td>
                    <?php foreach ($materi as $m): ?>
                        <?php $c = $rs['cells'][$m->id]; $st_cell = $c['state'] ?? ($c['sudah'] ? 'done' : 'miss'); ?>
                        <?php if ($c['sudah']): ?>
                            <td class="text-center done">✓ Sudah</td>
                        <?php elseif ($st_cell === 'proses'): ?>
                            <td class="text-center miss">⏳ Proses</td>
                        <?php elseif ($st_cell === 'diskualifikasi'): ?>
                            <td class="text-center miss">⚠ Blokir</td>
                        <?php else: ?>
                            <td class="text-center miss">✗ Belum</td>
                        <?php endif; ?>
                    <?php endforeach; ?>
                    <td class="text-center"><?= $rs['sudah'] ?>/<?= $summary['total_materi'] ?></td>
                    <td class="text-center"><?= $rs['belum'] ?></td>
                    <td class="text-center"><?= $rs['persen'] ?>%</td>
                    <td><?= !empty($rs['belum_list']) ? htmlspecialchars(implode(', ', $rs['belum_list'])) : 'Tuntas Semua' ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
