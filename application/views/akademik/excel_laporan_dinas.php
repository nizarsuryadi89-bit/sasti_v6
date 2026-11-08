<?php
// Simple HTML layout that Excel can interpret directly as a spreadsheet
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        th {
            background-color: #f1f5f9;
            font-weight: bold;
            border: 1px solid #cbd5e1;
            padding: 8px;
            text-align: center;
        }
        td {
            border: 1px solid #cbd5e1;
            padding: 8px;
            text-align: center;
        }
        .text-left {
            text-align: left;
        }
    </style>
</head>
<body>
    <?php if ($tab == 'absensi'): ?>
        <h2>Rekap Absensi Siswa</h2>
        <p>Mata Pelajaran: <?= htmlspecialchars($jadwal_info->nama_mapel) ?></p>
        <p>Kelas: <?= htmlspecialchars($jadwal_info->rombel_nama) ?></p>
        <p>Guru: <?= htmlspecialchars($jadwal_info->guru_namalengkap ?? '-') ?></p>
        
        <table>
            <thead>
                <tr>
                    <th rowspan="2">No</th>
                    <th rowspan="2">NIM</th>
                    <th rowspan="2" class="text-left">Nama Siswa</th>
                    <th rowspan="2">L/P</th>
                    <?php if (isset($jadwal_id) && $jadwal_id == 'semua'): ?>
                    <th rowspan="2">Kelas</th>
                    <th rowspan="2">Mata Pelajaran</th>
                    <?php endif; ?>
                    <th colspan="20">Pertemuan Ke-</th>
                    <th colspan="4">Total</th>
                </tr>
                <tr>
                    <?php for ($i = 1; $i <= 20; $i++): ?>
                        <th><?= $i ?></th>
                    <?php endfor; ?>
                    <th>H</th>
                    <th>S</th>
                    <th>I</th>
                    <th>A</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                foreach ($siswa as $s): 
                    $total_h = 0;
                    $total_s = 0;
                    $total_i = 0;
                    $total_a = 0;
                ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>'<?= $s['nim'] ?></td>
                        <td class="text-left"><?= htmlspecialchars($s['nama']) ?></td>
                        <td><?= strtoupper($s['jk'] ?? '') ?></td>
                        <?php if (isset($jadwal_id) && $jadwal_id == 'semua'): ?>
                        <td><?= htmlspecialchars($s['rombel_nama'] ?? $s['kelas']) ?></td>
                        <td><?= htmlspecialchars($s['nama_mapel']) ?></td>
                        <?php endif; ?>
                        <?php for ($i = 1; $i <= 20; $i++): 
                            $raw_status = isset($s['absensi'][$i]) ? strtolower(trim($s['absensi'][$i])) : '';
                            
                            $status = '';
                            if (empty($raw_status) || $raw_status == '-') {
                                $status = '-';
                            } elseif ($raw_status == 'hadir' || $raw_status == 'h' || $raw_status == 'kesiangan' || $raw_status == 'terlambat') {
                                $status = 'H';
                                $total_h++;
                            } elseif ($raw_status == 'sakit' || $raw_status == 's') {
                                $status = 'S';
                                $total_s++;
                            } elseif ($raw_status == 'izin' || $raw_status == 'i') {
                                $status = 'I';
                                $total_i++;
                            } elseif ($raw_status == 'alpa' || $raw_status == 'alpha' || $raw_status == 'alfa' || $raw_status == 'a') {
                                $status = 'A';
                                $total_a++;
                            } else {
                                $status = strtoupper(substr($raw_status, 0, 1));
                                if ($status == 'H') $total_h++;
                                elseif ($status == 'S') $total_s++;
                                elseif ($status == 'I') $total_i++;
                                elseif ($status == 'A') $total_a++;
                            }
                        ?>
                            <td><?= $status ?></td>
                        <?php endfor; ?>
                        <td><?= $total_h ?></td>
                        <td><?= $total_s ?></td>
                        <td><?= $total_i ?></td>
                        <td><?= $total_a ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php elseif ($tab == 'ppp'): ?>
        <h2>Rekap Absensi PPP Siswa</h2>
        <p>Kelas: <?= htmlspecialchars($jadwal_info->rombel_nama) ?></p>
        <p>Bulan: <?= $bulan ?>/<?= $tahun ?></p>
        
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIM</th>
                    <th class="text-left">Nama Siswa</th>
                    <th>L/P</th>
                    <?php if (isset($rombel_id) && $rombel_id == 'semua'): ?>
                    <th>Kelas</th>
                    <?php endif; ?>
                    <th>Hadir PPP</th>
                    <th>Tidak Hadir PPP</th>
                    <th>Total Sesi</th>
                    <th>Persentase Kehadiran (%)</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                foreach ($siswa as $s): 
                    $percent = $s['total_sesi'] > 0 ? ($s['total_hadir'] / $s['total_sesi']) * 100 : 0;
                ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>'<?= $s['nim'] ?></td>
                        <td class="text-left"><?= htmlspecialchars($s['nama']) ?></td>
                        <td><?= strtoupper($s['jk'] ?? '') ?></td>
                        <?php if (isset($rombel_id) && $rombel_id == 'semua'): ?>
                        <td><?= htmlspecialchars($s['kelas']) ?></td>
                        <?php endif; ?>
                        <td><?= $s['total_hadir'] ?></td>
                        <td><?= $s['total_tidak_hadir'] ?></td>
                        <td><?= $s['total_sesi'] ?></td>
                        <td><?= number_format($percent, 1) ?>%</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <!-- Setup Bobot Parameter -->
        <?php
        $bobot_tugas  = isset($jadwal_info->bobot_tugas) && $jadwal_info->bobot_tugas > 0 ? (int)$jadwal_info->bobot_tugas : 30;
        $bobot_uh     = isset($jadwal_info->bobot_uh) && $jadwal_info->bobot_uh > 0 ? (int)$jadwal_info->bobot_uh : 30;
        $bobot_ujian  = isset($jadwal_info->bobot_ujian) && $jadwal_info->bobot_ujian > 0 ? (int)$jadwal_info->bobot_ujian : 40;
        $bobot_sikap  = isset($jadwal_info->bobot_sikap) ? (int)$jadwal_info->bobot_sikap : 0;
        $jumlah_tugas = isset($jadwal_info->jumlah_tugas) && $jadwal_info->jumlah_tugas > 0 ? (int)$jadwal_info->jumlah_tugas : 4;
        $jumlah_uh    = isset($jadwal_info->jumlah_uh) && $jadwal_info->jumlah_uh > 0 ? (int)$jadwal_info->jumlah_uh : 2;
        ?>
        <h2>Rekap Nilai Siswa</h2>
        <p>Mata Pelajaran: <?= htmlspecialchars($jadwal_info->nama_mapel) ?></p>
        <p>Kelas: <?= htmlspecialchars($jadwal_info->rombel_nama) ?></p>
        <p>Guru: <?= htmlspecialchars($jadwal_info->guru_namalengkap ?? '-') ?></p>
        
        <table>
            <thead>
                <tr>
                    <th rowspan="2">No</th>
                    <th rowspan="2">NIM</th>
                    <th rowspan="2" class="text-left">Nama Siswa</th>
                    <th rowspan="2">L/P</th>
                    <?php if (isset($jadwal_id) && $jadwal_id == 'semua'): ?>
                    <th rowspan="2">Kelas</th>
                    <th rowspan="2">Mata Pelajaran</th>
                    <?php endif; ?>
                    <th colspan="3">Ulangan Harian</th>
                    <th colspan="5">Tugas / Portofolio</th>
                    <th colspan="3">Ujian & Sikap</th>
                    <th rowspan="2">Nilai Akhir</th>
                </tr>
                <tr>
                    <th>UH1</th>
                    <th>UH2</th>
                    <th>Rerata UH</th>
                    <th>T1</th>
                    <th>T2</th>
                    <th>T3</th>
                    <th>T4</th>
                    <th>Rerata Tugas</th>
                    <th>UTS</th>
                    <th>UAS</th>
                    <th>Sikap</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                foreach ($siswa as $s): 
                    $sum_uh = (float)($s['uh1'] ?? 0) + (float)($s['uh2'] ?? 0);
                    $avg_uh = $sum_uh / $jumlah_uh;
                    $sum_tugas = (float)($s['tugas1'] ?? 0) + (float)($s['tugas2'] ?? 0) + (float)($s['tugas3'] ?? 0) + (float)($s['tugas4'] ?? 0);
                    $avg_tugas = $sum_tugas / $jumlah_tugas;
                    $avg_ujian = ((float)($s['uts'] ?? 0) + (float)($s['uas'] ?? 0)) / 2;
                    $sikap = (float)($s['sikap'] ?? 0);
                    $na = ($avg_tugas * $bobot_tugas + $avg_uh * $bobot_uh + $avg_ujian * $bobot_ujian + $sikap * $bobot_sikap) / 100;
                ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>'<?= $s['nim'] ?></td>
                        <td class="text-left"><?= htmlspecialchars($s['nama']) ?></td>
                        <td><?= strtoupper($s['jk'] ?? '') ?></td>
                        <?php if (isset($jadwal_id) && $jadwal_id == 'semua'): ?>
                        <td><?= htmlspecialchars($s['rombel_nama'] ?? $s['kelas']) ?></td>
                        <td><?= htmlspecialchars($s['nama_mapel']) ?></td>
                        <?php endif; ?>
                        <td><?= $s['uh1'] ?></td>
                        <td><?= $s['uh2'] ?></td>
                        <td><?= number_format($avg_uh, 1) ?></td>
                        <td><?= $s['tugas1'] ?></td>
                        <td><?= $s['tugas2'] ?></td>
                        <td><?= $s['tugas3'] ?></td>
                        <td><?= $s['tugas4'] ?></td>
                        <td><?= number_format($avg_tugas, 1) ?></td>
                        <td><?= $s['uts'] ?></td>
                        <td><?= $s['uas'] ?></td>
                        <td><?= $s['sikap'] ?></td>
                        <td><?= number_format($na, 1) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
