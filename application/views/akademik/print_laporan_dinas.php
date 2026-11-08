<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Laporan Dinas - <?= htmlspecialchars($jadwal_info->nama_mapel) ?> -
        <?= htmlspecialchars($jadwal_info->rombel_nama) ?>
    </title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            @page {
                size: A4 landscape;
                margin: 10mm;
            }

            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
                font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
                font-size: 10pt;
            }

            .no-print {
                display: none !important;
            }
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-size: 10pt;
            padding: 1.5rem;
        }

        .header-title {
            text-align: center;
            margin-bottom: 20px;
            text-transform: uppercase;
            font-weight: bold;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }

        .table-compact th,
        .table-compact td {
            padding: 5px 3px;
            font-size: 9pt;
            border: 1px solid #000 !important;
            vertical-align: middle;
            text-align: center;
        }

        .text-left {
            text-align: left !important;
        }
    </style>
</head>

<body onload="window.print()">

    <div class="container-fluid">
        <div class="d-flex align-items-center"
            style="border-bottom: 3px solid #000; padding-bottom: 10px; margin-bottom: 15px;">
            <div style="flex: 0 0 100px; text-align: center;">
                <img src="<?= base_url('assets/' . ($sekolah->logo ?? 'logo_jabar.png')) ?>" alt="Logo"
                    style="width: 85px;">
            </div>
            <div style="flex: 1; text-align: center; line-height: 1.2;">
                <div style="font-size: 13pt;">
                    <?= ucwords(strtolower($sekolah->lembaga ?? 'Pemerintah Daerah Provinsi Jawa Barat')) ?>
                </div>
                <div style="font-size: 13pt;">DINAS PENDIDIKAN</div>
                <div style="font-size: 13pt;">
                    <?= strtoupper($sekolah->domisili ?? 'CABANG DINAS PENDIDIKAN WILAYAH XII') ?>
                </div>
                <div style="font-size: 15pt; font-weight: bold; margin: 3px 0;">SMA NEGERI 4 TASIKMALAYA</div>
                <div style="font-size: 10pt; font-style: italic;">
                    <?= htmlspecialchars($sekolah->alamat ?? '') ?> &nbsp;&nbsp;
                    <?= htmlspecialchars($sekolah->telepon ?? '') ?> -
                    Faksimil : <?= htmlspecialchars($sekolah->telepon ?? '') ?> &nbsp;&nbsp;
                    Website : http://<?= htmlspecialchars($sekolah->website ?? '') ?> -
                    E-mail : <?= htmlspecialchars($sekolah->email ?? '') ?> &nbsp;&nbsp;
                    - <?= htmlspecialchars($sekolah->kota ?? '') ?> - Kode POS
                    <?= htmlspecialchars($sekolah->kode_pos ?? '') ?>
                </div>
            </div>
            <div style="flex: 0 0 100px;"></div> <!-- To balance the center text alignment -->
        </div>

        <div class="text-center mb-3">
            <h5 style="text-decoration: underline; font-weight: bold;">
                REKAPITULASI
                <?= $tab == 'absensi' ? 'KEHADIRAN' : ($tab == 'ppp' ? 'PEMBIASAAN POSITIF PAGI' : 'NILAI') ?> SISWA
            </h5>
        </div>

        <table class="table table-borderless table-sm mb-3" style="font-size: 10pt;">
            <tr>
                <td width="15%">Mata Pelajaran</td>
                <td width="2%">:</td>
                <td width="40%"><strong><?= htmlspecialchars($jadwal_info->nama_mapel) ?></strong></td>
                <td width="15%">Kelas</td>
                <td width="2%">:</td>
                <td width="26%"><strong><?= htmlspecialchars($jadwal_info->rombel_nama) ?></strong></td>
            </tr>
            <tr>
                <td>Guru Pengampu</td>
                <td>:</td>
                <td><?= htmlspecialchars($jadwal_info->guru_namalengkap ?? '-') ?></td>
                <td>Jenis Laporan</td>
                <td>:</td>
                <td><?= $tab == 'absensi' ? 'Rekap Absensi Siswa (1-20)' : 'Rekap Nilai Siswa' ?></td>
            </tr>
        </table>

        <?php if ($tab == 'absensi'): ?>
            <table class="table table-bordered table-compact w-100">
                <thead>
                    <tr class="table-light">
                        <th width="40" rowspan="2">No</th>
                        <th rowspan="2" class="text-left" style="min-width: 180px;">Nama Siswa</th>
                        <th width="40" rowspan="2">L/P</th>
                        <?php if (isset($jadwal_id) && $jadwal_id == 'semua'): ?>
                            <th rowspan="2" class="text-center">Kelas</th>
                            <th rowspan="2" class="text-center">Mata Pelajaran</th>
                        <?php endif; ?>
                        <th colspan="20">Pertemuan Ke-</th>
                        <th colspan="4">Total</th>
                    </tr>
                    <tr class="table-light">
                        <?php for ($i = 1; $i <= 20; $i++): ?>
                            <th width="28"><?= $i ?></th>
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
                            <td class="text-left"><?= htmlspecialchars($s['nama']) ?></td>
                            <td><?= strtoupper($s['jk'] ?? '') ?></td>
                            <?php if (isset($jadwal_id) && $jadwal_id == 'semua'): ?>
                                <td class="text-center" style="font-size: 8pt;">
                                    <?= htmlspecialchars($s['rombel_nama'] ?? $s['kelas']) ?>
                                </td>
                                <td class="text-center" style="font-size: 8pt;"><?= htmlspecialchars($s['nama_mapel']) ?></td>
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
                                    if ($status == 'H')
                                        $total_h++;
                                    elseif ($status == 'S')
                                        $total_s++;
                                    elseif ($status == 'I')
                                        $total_i++;
                                    elseif ($status == 'A')
                                        $total_a++;
                                }

                                $bg_color = '';
                                if ($status == 'H') {
                                    $bg_color = 'background-color: #d4edda !important;'; // Hijau pastel
                                } elseif ($status == 'S') {
                                    $bg_color = 'background-color: #fff3cd !important;'; // Kuning pastel
                                } elseif ($status == 'I') {
                                    $bg_color = 'background-color: #cce5ff !important;'; // Biru pastel
                                } elseif ($status == 'A') {
                                    $bg_color = 'background-color: #f8d7da !important;'; // Merah pastel
                                }
                                ?>
                                <td style="<?= $bg_color ?>"><?= $status ?></td>
                            <?php endfor; ?>
                            <td style="font-weight: bold;"><?= $total_h ?></td>
                            <td style="font-weight: bold;"><?= $total_s ?></td>
                            <td style="font-weight: bold;"><?= $total_i ?></td>
                            <td style="font-weight: bold;"><?= $total_a ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php elseif ($tab == 'ppp'): ?>
            <table class="table table-bordered table-compact w-100">
                <thead>
                    <tr class="table-light">
                        <th width="50" class="text-center">No</th>
                        <th>NIM</th>
                        <th class="text-left">Nama Siswa</th>
                        <th class="text-center" width="80">L/P</th>
                        <?php if (isset($rombel_id) && $rombel_id == 'semua'): ?>
                            <th class="text-center">Kelas</th>
                        <?php endif; ?>
                        <th class="text-center" width="100">Hadir PPP</th>
                        <th class="text-center" width="120">Tidak Hadir PPP</th>
                        <th class="text-center" width="100">Total Sesi</th>
                        <th class="text-center" width="120">Persentase</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    foreach ($siswa as $s):
                        $percent = $s['total_sesi'] > 0 ? ($s['total_hadir'] / $s['total_sesi']) * 100 : 0;
                        ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td><?= $s['nim'] ?></td>
                            <td class="text-left"><?= htmlspecialchars($s['nama']) ?></td>
                            <td class="text-center"><?= strtoupper($s['jk'] ?? '') ?></td>
                            <?php if (isset($rombel_id) && $rombel_id == 'semua'): ?>
                                <td class="text-center" style="font-size: 8pt;"><?= htmlspecialchars($s['kelas']) ?></td>
                            <?php endif; ?>
                            <td class="text-center"><?= $s['total_hadir'] ?></td>
                            <td class="text-center"><?= $s['total_tidak_hadir'] ?></td>
                            <td class="text-center" style="font-weight: bold;"><?= $s['total_sesi'] ?></td>
                            <td class="text-center" style="font-weight: bold;"><?= number_format($percent, 1) ?>%</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <!-- Setup Bobot Parameter -->
            <?php
            $bobot_tugas = isset($jadwal_info->bobot_tugas) && $jadwal_info->bobot_tugas > 0 ? (int) $jadwal_info->bobot_tugas : 30;
            $bobot_uh = isset($jadwal_info->bobot_uh) && $jadwal_info->bobot_uh > 0 ? (int) $jadwal_info->bobot_uh : 30;
            $bobot_ujian = isset($jadwal_info->bobot_ujian) && $jadwal_info->bobot_ujian > 0 ? (int) $jadwal_info->bobot_ujian : 40;
            $bobot_sikap = isset($jadwal_info->bobot_sikap) ? (int) $jadwal_info->bobot_sikap : 0;
            $jumlah_tugas = isset($jadwal_info->jumlah_tugas) && $jadwal_info->jumlah_tugas > 0 ? (int) $jadwal_info->jumlah_tugas : 4;
            $jumlah_uh = isset($jadwal_info->jumlah_uh) && $jadwal_info->jumlah_uh > 0 ? (int) $jadwal_info->jumlah_uh : 2;
            ?>
            <table class="table table-bordered table-compact w-100">
                <thead>
                    <tr class="table-light">
                        <th width="40" rowspan="2">No</th>
                        <th rowspan="2" class="text-left" style="min-width: 180px;">Nama Siswa</th>
                        <th width="40" rowspan="2">L/P</th>
                        <?php if (isset($jadwal_id) && $jadwal_id == 'semua'): ?>
                            <th rowspan="2" class="text-center">Kelas</th>
                            <th rowspan="2" class="text-center">Mata Pelajaran</th>
                        <?php endif; ?>
                        <th colspan="3">Ulangan Harian</th>
                        <th colspan="5">Tugas / Portofolio</th>
                        <th colspan="3">Ujian & Sikap</th>
                        <th rowspan="2" width="70">Nilai Akhir</th>
                    </tr>
                    <tr class="table-light">
                        <th>UH1</th>
                        <th>UH2</th>
                        <th>Rerata (<?= $bobot_uh ?>%)</th>
                        <th>T1</th>
                        <th>T2</th>
                        <th>T3</th>
                        <th>T4</th>
                        <th>Rerata (<?= $bobot_tugas ?>%)</th>
                        <th>UTS</th>
                        <th>UAS</th>
                        <th>Sikap (<?= $bobot_sikap ?>%)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    foreach ($siswa as $s):
                        $sum_uh = (float) ($s['uh1'] ?? 0) + (float) ($s['uh2'] ?? 0);
                        $avg_uh = $sum_uh / $jumlah_uh;
                        $sum_tugas = (float) ($s['tugas1'] ?? 0) + (float) ($s['tugas2'] ?? 0) + (float) ($s['tugas3'] ?? 0) + (float) ($s['tugas4'] ?? 0);
                        $avg_tugas = $sum_tugas / $jumlah_tugas;
                        $avg_ujian = ((float) ($s['uts'] ?? 0) + (float) ($s['uas'] ?? 0)) / 2;
                        $sikap = (float) ($s['sikap'] ?? 0);
                        $na = ($avg_tugas * $bobot_tugas + $avg_uh * $bobot_uh + $avg_ujian * $bobot_ujian + $sikap * $bobot_sikap) / 100;
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td class="text-left"><?= htmlspecialchars($s['nama']) ?></td>
                            <td><?= strtoupper($s['jk'] ?? '') ?></td>
                            <?php if (isset($jadwal_id) && $jadwal_id == 'semua'): ?>
                                <td class="text-center" style="font-size: 8pt;">
                                    <?= htmlspecialchars($s['rombel_nama'] ?? $s['kelas']) ?>
                                </td>
                                <td class="text-center" style="font-size: 8pt;"><?= htmlspecialchars($s['nama_mapel']) ?></td>
                            <?php endif; ?>
                            <td><?= $s['uh1'] ?: '-' ?></td>
                            <td><?= $s['uh2'] ?: '-' ?></td>
                            <td><?= number_format($avg_uh, 1) ?></td>
                            <td><?= $s['tugas1'] ?: '-' ?></td>
                            <td><?= $s['tugas2'] ?: '-' ?></td>
                            <td><?= $s['tugas3'] ?: '-' ?></td>
                            <td><?= $s['tugas4'] ?: '-' ?></td>
                            <td><?= number_format($avg_tugas, 1) ?></td>
                            <td><?= $s['uts'] ?: '-' ?></td>
                            <td><?= $s['uas'] ?: '-' ?></td>
                            <td><?= $s['sikap'] ?: '-' ?></td>
                            <td style="font-weight: bold;"><?= number_format($na, 1) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <div class="row mt-4" style="font-size: 10pt;">
            <div class="col-4 text-center">
                <p><br>Mengetahui / Mengesahkan,<br>Kepala Sekolah,</p>
                <br><br><br>
                <p class="fw-bold mb-0" style="text-decoration: underline;">
                    <?= htmlspecialchars($sekolah->kepsek ?? '___________________________') ?>
                </p>
                <?php if (!empty($sekolah->nip)): ?>
                    <p>NIP. <?= htmlspecialchars($sekolah->nip) ?></p>
                <?php endif; ?>
            </div>
            <div class="col-4"></div>
            <div class="col-4 text-center">
                <p><?= htmlspecialchars($sekolah->kota ?? 'Tasikmalaya') ?>, <?= date('d F Y') ?><br><br>Guru Mata
                    Pelajaran,</p>
                <br><br><br>
                <p class="fw-bold mb-0" style="text-decoration: underline;">
                    <?= htmlspecialchars($jadwal_info->guru_namalengkap ?? '___________________________') ?>
                </p>
                <?php if (!empty($jadwal_info->guru_nip)): ?>
                    <p>NIP. <?= htmlspecialchars($jadwal_info->guru_nip) ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>

</body>

</html>