<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Print Rekap Harian -
        <?= $rombel['rombel_nama'] ?>
    </title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            background: #fff;
            color: #000;
        }

        .kop-surat {
            border-bottom: 3px double #000;
            padding-bottom: 5px;
            margin-bottom: 20px;
        }

        .report-title {
            text-align: center;
            margin-bottom: 5px;
            text-decoration: underline;
            font-weight: bold;
        }

        .report-subtitle {
            text-align: center;
            margin-bottom: 20px;
            font-style: italic;
            font-size: 10pt;
        }

        .table-grid {
            border: 1px solid #000 !important;
            font-size: 8pt;
        }

        .table-grid th,
        .table-grid td {
            border: 1px solid #000 !important;
            padding: 4px !important;
            vertical-align: middle !important;
        }

        .table-grid th {
            background-color: #f0f0f0 !important;
            text-align: center !important;
            font-weight: bold;
        }

        .text-check {
            color: #198754;
            font-weight: bold;
        }

        .text-cross {
            color: #dc3545;
            opacity: 0.3;
        }

        @media print {
            .no-print {
                display: none;
            }

            @page {
                size: A4 landscape;
                margin: 1cm;
            }
        }
    </style>
</head>

<body>
    <div class="container-fluid py-2">
        <!-- FORMAL HEADER / KOP SURAT -->
        <div class="kop-surat mb-3">
            <div class="d-flex align-items-center justify-content-between">
                <img src="<?= base_url('assets/logo_jabar.png') ?>" style="width: 60px;">
                <div class="text-uppercase mx-3 flex-grow-1 text-center">
                    <h6 class="mb-0 fw-bold">PEMERINTAH DAERAH PROVINSI JAWA BARAT</h6>
                    <h6 class="mb-0 fw-bold">DINAS PENDIDIKAN</h6>
                    <h6 class="mb-0 fw-bold">CABANG DINAS PENDIDIKAN WILAYAH XII</h6>
                    <h5 class="mb-0 fw-bold">SMA NEGERI 4 TASIKMALAYA</h5>
                    <p class="mb-0" style="font-size: 7pt; font-style: italic;">Jalan Letkol R.E. Djaelani Kel.
                        Cilembang Kec. Cihideung Kota Tasikmalaya (0265) 330015</p>
                </div>
                <img src="<?= base_url('assets/logo_patas.png') ?>" style="width: 60px;">
            </div>
        </div>

        <div class="no-print mb-3 text-end">
            <button onclick="window.print()" class="btn btn-primary btn-sm">Print Laporan</button>
            <button onclick="window.close()" class="btn btn-secondary btn-sm">Tutup</button>
        </div>

        <h5 class="report-title text-uppercase">REKAPITULASI PARTISIPASI HARIAN JURNAL RAMADHAN</h5>
        <p class="report-subtitle">
            Kelas: <strong><?= $rombel['rombel_nama'] ?></strong> |
            Periode: <strong><?= $start_date ? date('d/m/Y', strtotime($start_date)) : '-' ?> s/d
                <?= $end_date ? date('d/m/Y', strtotime($end_date)) : '-' ?></strong>
        </p>
        <div class="mb-3 fw-bold">
            Jumlah Perolehan POE Ibu : Rp
            <?= number_format(array_sum(array_column($rekap['students'], 'total_infak')), 0, ',', '.') ?>
        </div>

        <table class="table table-grid table-sm mt-3">
            <thead>
                <tr>
                    <th rowspan="2" style="width: 50px;">No</th>
                    <th rowspan="2" style="width: 100px;">NIM</th>
                    <th rowspan="2">Nama Siswa</th>
                    <th rowspan="2" style="width: 100px;">Kelas</th>
                    <th rowspan="2" style="width: 100px;">Total Poe Ibu</th>
                    <th colspan="<?= count($rekap['dates']) ?>" class="text-center">Tanggal Pelaporan (Tgl/Bln)</th>
                </tr>
                <tr>
                    <?php foreach ($rekap['dates'] as $date): ?>
                        <th class="text-center" style="min-width: 30px; font-size: 7pt;">
                            <?= date('d/m', strtotime($date)) ?>
                        </th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($rekap['students'])): ?>
                    <tr>
                        <td colspan="<?= count($rekap['dates']) + 4 ?>" class="text-center py-4">Tidak ada data.</td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1;
                    foreach ($rekap['students'] as $s): ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td class="text-center"><?= $s['nim'] ?></td>
                            <td style="white-space: nowrap;">
                                <?php
                                $filled_count = isset($rekap['entries'][$s['user_id']]) ? count($rekap['entries'][$s['user_id']]) : 0;
                                $reward = '';
                                if ($filled_count >= 16) $reward = '⭐⭐⭐⭐⭐';
                                elseif ($filled_count >= 14) $reward = '⭐⭐⭐⭐';
                                elseif ($filled_count >= 11) $reward = '⭐⭐⭐';
                                elseif ($filled_count >= 8) $reward = '⭐⭐';
                                elseif ($filled_count >= 5) $reward = '⭐';
                                else $reward = '🙁';
                                ?>
                                <span class="fw-bold"><?= $s['nama'] ?></span>
                                <span style="font-size: 8pt; margin-left: 5px;"><?= $reward ?> <small class="text-muted">(<?= $filled_count ?>)</small></span>
                            </td>
                            <td class="text-center">
                                <?= $s['rombel_nama'] ?>
                            </td>
                            <td class="text-end fw-bold">
                                Rp <?= number_format(isset($s['total_infak']) ? $s['total_infak'] : 0, 0, ',', '.') ?>
                            </td>
                            <?php foreach ($rekap['dates'] as $date): ?>
                                <td class="text-center">
                                    <?php if (isset($rekap['entries'][$s['user_id']][$date])): ?>
                                        <span class="text-check">v</span>
                                    <?php else: ?>
                                        <span class="text-cross">x</span>
                                    <?php endif; ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Summary Footer Info -->
        <div class="mt-2 small italic text-muted">* v: Sudah Mengisi, x: Tidak Mengisi</div>

        <!-- Tanda Tangan -->
        <div class="mt-4">
            <div class="row">
                <div class="col-4 text-center">
                    <p class="mb-0">Mengetahui,</p>
                    <p class="mb-5">Kepala Sekolah</p>
                    <br><br>
                    <p class="fw-bold mb-0"><u>Dra. Hj. Wiwin Widaniawatti, M.Pd</u></p>
                    <p class="text-muted small" style="font-size: 8pt;">NIP. 196910301993032004</p>
                </div>

                <div class="col-4 text-center">
                    <p class="mb-0">Mengetahui,</p>
                    <p class="mb-5">Ketua Pelaksana,</p>
                    <br><br>
                    <p class="fw-bold mb-0"><u>INDRA NUGRAHA, S.Pd.</u></p>
                    <p class="text-muted small" style="font-size: 8pt;">NIP. 198704012010011002</p>
                </div>
                <div class="col-4 text-center">
                    <p class="mb-0">Tasikmalaya,
                        <?= date('d F Y') ?>
                    </p>
                    <p class="mb-5">Wali Kelas</p>
                    <br><br>
                    <?php if ($walikelas): ?>
                        <p class="fw-bold mb-0"><u>
                                <?= $walikelas['guru_namalengkap'] ?>
                            </u></p>
                        <p class="text-muted small" style="font-size: 8pt;">NIP.
                            <?= $walikelas['guru_nip'] ?: '-' ?>
                        </p>
                    <?php else: ?>
                        <p class="fw-bold mb-0"><u>................................................</u></p>
                        <p class="text-muted small" style="font-size: 8pt;">NIP. ........................................
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    </div>
</body>

</html>