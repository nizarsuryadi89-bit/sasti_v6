<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Print Rekap Jurnal -
        <?= $rombel['rombel_nama'] ?>
    </title>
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
            margin-bottom: 10px;
            text-decoration: underline;
        }

        .report-subtitle {
            text-align: center;
            margin-bottom: 30px;
            font-style: italic;
            font-size: 10pt;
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

        .thumbnail {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border: 1px solid #000;
        }

        @media print {
            .no-print {
                display: none;
            }

            .page-break {
                page-break-before: always;
            }

            @page {
                size: A4;
                margin: 1cm 2cm 2cm 2cm;
            }

            .container-fluid {
                padding: 0 !important;
                margin: 0 !important;
            }
        }
    </style>
</head>

<body>
    <div class="container-fluid py-3">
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
            <button onclick="window.print()" class="btn btn-primary btn-sm me-2">Print Laporan</button>
            <button onclick="window.close()" class="btn btn-secondary btn-sm">Tutup</button>
        </div>

        <div class="report-header">
            <h4 class="fw-bold report-title text-uppercase">LAPORAN RINCIAN JURNAL RAMADHAN SISWA</h4>
            <p class="report-subtitle">Kelas: <strong><?= $rombel['rombel_nama'] ?></strong> | Dicetak pada:
                <?= date('d/m/Y H:i') ?> WIB
            </p>

            <div class="mb-3">
                <p style="text-align: justify; text-indent: 30px;">Berikut adalah rincian pengisian jurnal kegiatan
                    harian siswa melalui sistem informasi digital SMA Negeri 4 Tasikmalaya selama bulan Ramadhan:</p>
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

        <table class="table table-bordered table-sm">
            <thead class="bg-light text-center">
                <tr>
                    <th style="width: 5%">No</th>
                    <th style="width: 15%">Siswa / NIM</th>
                    <th style="width: 10%">Tanggal</th>
                    <th style="width: 10%">Infak</th>
                    <th style="width: 20%">Aksi Ekologi</th>
                    <th style="width: 25%">Refleksi</th>
                    <th style="width: 15%">Dokumentasi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($details)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted small italic">Tidak ada data untuk kelas ini.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1;
                    foreach ($details as $d): ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td>
                                <div class="fw-bold"><?= $d['nama'] ?></div>
                                <div class="small text-muted"><?= $d['nim'] ?> | <?= $d['rombel_nama'] ?></div>
                            </td>
                            <td class="text-center">
                                <?= date('d/m/Y', strtotime($d['tanggal'])) ?>
                            </td>
                            <td class="text-end fw-bold" style="white-space: nowrap;">
                                <?= $d['infak'] >= 1000 ? 'Rp ' . number_format($d['infak'], 0, ',', '.') : '-' ?>
                            </td>
                            <td>
                                <ul class="ps-3 mb-0 small">
                                    <?php if ($d['ekologi_menanam'])
                                        echo "<li>Menanam Pohon/Tanaman</li>"; ?>
                                    <?php if ($d['ekologi_bersih_lingkungan'])
                                        echo "<li>Membersihkan Lingkungan</li>"; ?>
                                    <?php if ($d['ekologi_hemat_energi'])
                                        echo "<li>Menghemat Energi</li>"; ?>
                                </ul>
                            </td>
                            <td>
                                <div class="small" style="max-height: 100px; overflow: hidden;">
                                    <?= $d['refleksi_cageur'] ?>
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="d-flex flex-wrap justify-content-center gap-1">
                                    <?php if ($d['foto_infak']): ?>
                                        <img src="<?= base_url('assets/uploads/jurnal/' . $d['foto_infak']) ?>" class="thumbnail">
                                    <?php endif; ?>
                                    <?php if ($d['foto_ekologi']): ?>
                                        <img src="<?= base_url('assets/uploads/jurnal/' . $d['foto_ekologi']) ?>" class="thumbnail">
                                    <?php endif; ?>
                                    <?php if (!$d['foto_infak'] && !$d['foto_ekologi']): ?>
                                        <span class="text-muted small">Tanpa Foto</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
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