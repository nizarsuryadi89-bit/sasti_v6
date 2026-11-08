<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Rekapitulasi Jurnal Seluruh Kelas</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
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

        .kop-title {
            font-family: Arial, Helvetica, sans-serif;
        }

        .report-title {
            text-align: center;
            margin-bottom: 30px;
            text-decoration: underline;
        }

        .stats-container {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 25px;
        }

        .stats-card {
            flex: 1;
            padding: 10px;
            border: 1px solid #333;
            text-align: center;
        }

        .stats-label {
            display: block;
            font-size: 9pt;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .stats-value {
            display: block;
            font-size: 14pt;
            font-weight: bold;
        }

        .table {
            border: 1px solid #000 !important;
            margin-bottom: 0px;
        }

        .table th,
        .table td {
            border: 1px solid #000 !important;
            padding: 8px !important;
            vertical-align: middle !important;
        }

        .table th {
            background-color: #f0f0f0 !important;
            text-transform: uppercase;
            font-size: 9pt;
            text-align: center !important;
        }

        .currency-cell {
            white-space: nowrap;
        }

        @media print {
            .no-print {
                display: none;
            }

            @page {
                size: A4;
                margin: 1cm 2cm 2cm 2cm;
            }

            .container {
                width: 100% !important;
                max-width: none !important;
                padding: 0 !important;
                margin: 0 !important;
            }
        }
    </style>
</head>

<body>
    <div class="container py-3">
        <!-- FORMAL HEADER / KOP SURAT -->
        <div class="kop-surat mb-4">
            <div class="d-flex align-items-center justify-content-between">
                <img src="<?= base_url('assets/logo_jabar.png') ?>" style="width: 75px;">
                <div class="text-uppercase mx-3 flex-grow-1 text-center kop-title">
                    <h5 class="mb-0 fw-bold" style="font-size: 12pt;">PEMERINTAH DAERAH PROVINSI JAWA BARAT</h5>
                    <h5 class="mb-0 fw-bold" style="font-size: 12pt;">DINAS PENDIDIKAN</h5>
                    <h5 class="mb-0 fw-bold" style="font-size: 11pt;">CABANG DINAS PENDIDIKAN WILAYAH XII</h5>
                    <h4 class="mb-0 fw-bold" style="font-size: 14pt;">SMA NEGERI 4 TASIKMALAYA</h4>
                    <p class="mb-0" style="font-size: 8pt; font-style: italic;">Jalan Letkol R.E. Djaelani Kel.
                        Cilembang Kec. Cihideung Kota Tasikmalaya (0265) 330015</p>
                    <p class="mb-0" style="font-size: 8pt; font-style: italic;">Website: http://sman4-tsm.sch.id &nbsp;
                        E-mail: info@sman4-tsm.sch.id</p>
                </div>
                <img src="<?= base_url('assets/logo_patas.png') ?>" style="width: 75px;">
            </div>
        </div>

        <div class="no-print mb-4 text-end">
            <button onclick="window.print()" class="btn btn-primary btn-sm">Print Laporan</button>
            <button onclick="window.close()" class="btn btn-secondary btn-sm">Tutup</button>
        </div>

        <div class="report-header">
            <h4 class="fw-bold report-title text-uppercase">REKAPITULASI KEGIATAN JURNAL RAMADHAN</h4>

            <div class="mb-3">
                <p style="text-align: justify; text-indent: 30px;">
                    Berdasarkan hasil pemantauan partisipasi siswa melalui sistem informasi Jurnal Ramadhan,
                    bersama ini kami sampaikan ringkasan rekapitulasi capaian setiap Rombongan Belajar (Rombel)
                    <?php if (!empty($filter['start_date']) || !empty($filter['end_date'])): ?>
                        periode <strong>
                            <?= !empty($filter['start_date']) ? date('d/m/Y', strtotime($filter['start_date'])) : 'Awal' ?>
                        </strong>
                        s.d <strong>
                            <?= !empty($filter['end_date']) ? date('d/m/Y', strtotime($filter['end_date'])) : 'Sekarang' ?>
                        </strong>
                    <?php else: ?>
                        untuk seluruh periode laporan
                    <?php endif; ?>:
                </p>
            </div>

            <!-- STATISTIK PARTISIPASI -->
            <!-- <div class="stats-container">
                <div class="stats-card">
                    <span class="stats-label">Jumlah Siswa</span>
                    <span class="stats-value"><?= number_format($stats['total_siswa']) ?></span>
                </div>
                <div class="stats-card">
                    <span class="stats-label">Jumlah yang Mengisi</span>
                    <span class="stats-value"
                        style="color: #198754;"><?= number_format($stats['jumlah_mengisi']) ?></span>
                </div>
                <div class="stats-card">
                    <span class="stats-label">Belum Mengisi</span>
                    <span class="stats-value"
                        style="color: #dc3545;"><?= number_format($stats['belum_mengisi']) ?></span>
                </div>
            </div> -->
        </div>

        <table class="table table-bordered align-middle">
            <thead class="text-center">
                <tr>
                    <th style="width: 4%;">No</th>
                    <th style="width: 18%;">Nama Rombel / Kelas</th>
                    <th style="width: 8%;">Siswa</th>
                    <th style="width: 6%;">Isi</th>
                    <th style="width: 8%;">Belum</th>
                    <th style="width: 14%;">Total Infak</th>
                    <th style="width: 10%;">Tanam</th>
                    <th style="width: 10%;">Bersih</th>
                    <th style="width: 10%;">Hemat</th>
                    <th style="width: 12%;">Total Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $grand_total_siswa = 0;
                $grand_mengisi = 0;
                $grand_belum = 0;
                $grand_infak = 0;
                $grand_menanam = 0;
                $grand_bersih = 0;
                $grand_hemat = 0;
                $grand_total_aksi = 0;
                $no = 1;
                foreach ($summary as $s):
                    $belum = $s['total_siswa'] - $s['jumlah_mengisi'];
                    $grand_total_siswa += $s['total_siswa'];
                    $grand_mengisi += $s['jumlah_mengisi'];
                    $grand_belum += $belum;
                    $grand_infak += $s['total_infak'];
                    $grand_menanam += $s['menanam'];
                    $grand_bersih += $s['bersih'];
                    $grand_hemat += $s['hemat'];
                    $grand_total_aksi += $s['total_aksi'];
                    ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td class="fw-bold"><?= $s['rombel_nama'] ?></td>
                        <td class="text-center"><?= number_format($s['total_siswa']) ?></td>
                        <td class="text-center fw-bold text-success"><?= number_format($s['jumlah_mengisi']) ?></td>
                        <td class="text-center text-danger"><?= number_format($belum) ?></td>
                        <td class="text-end currency-cell">
                            <?= $s['total_infak'] >= 1000 ? 'Rp ' . number_format($s['total_infak'], 0, ',', '.') : '-' ?>
                        </td>
                        <td class="text-center">
                            <?= number_format($s['menanam'], 0) ?>
                        </td>
                        <td class="text-center">
                            <?= number_format($s['bersih'], 0) ?>
                        </td>
                        <td class="text-center">
                            <?= number_format($s['hemat'], 0) ?>
                        </td>
                        <td class="text-center fw-bold bg-light">
                            <?= number_format($s['total_aksi'], 0) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot class="fw-bold text-center" style="background-color: #f0f0f0; font-size: 9pt;">
                <tr>
                    <td colspan="2">TOTAL KESELURUHAN</td>
                    <td><?= number_format($grand_total_siswa) ?></td>
                    <td><?= number_format($grand_mengisi) ?></td>
                    <td><?= number_format($grand_belum) ?></td>
                    <td class="text-end currency-cell">Rp <?= number_format($grand_infak, 0, ',', '.') ?></td>
                    <td><?= number_format($grand_menanam, 0) ?></td>
                    <td><?= number_format($grand_bersih, 0) ?></td>
                    <td><?= number_format($grand_hemat, 0) ?></td>
                    <td><?= number_format($grand_total_aksi, 0) ?></td>
                </tr>
            </tfoot>
        </table>

        <div class="mt-5">
            <div class="row">
                <div class="col-6 text-center">
                    <p class="mb-0">Mengetahui,</p>
                    <p class="mb-5">Kepala Sekolah</p>
                    <br><br>
                    <p class="fw-bold mb-0"><u>Dra. Hj. Wiwin Widaniawatti, M.Pd</u></p>
                    <p class="text-muted small">NIP. 196910301993032004</p>
                </div>
                <div class="col-6 text-center">
                    <p class="mb-0">Tasikmalaya, <?= date('d F Y') ?></p>
                    <p class="mb-5">Ketua Pelaksana,</p>
                    <br><br>
                    <p class="fw-bold mb-0"><u>INDRA NUGRAHA, S.Pd.</u></p>
                    <p class="text-muted small">NIP. 198704012010011002</p>
                </div>
            </div>
        </div>

        <div class="mt-5 pt-4 border-top text-muted small">
            <div class="d-flex justify-content-between">
                <div>&copy; <?= date('Y') ?> SMAN 4 Tasikmalaya - Jurnal Ramadhan Digital</div>
                <div>Waktu Cetak: <?= date('d/m/Y H:i:s') ?> WIB</div>
            </div>
        </div>
    </div>
</body>

</html>