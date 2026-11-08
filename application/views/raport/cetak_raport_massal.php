<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Raport Massal <?= strtoupper($tipe_ujian) ?> - Kelas <?= htmlspecialchars($rombel->rombel_nama) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        @page {
            size: A4 portrait;
            margin: 10mm 12mm 12mm 12mm;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 10.5pt;
            color: #000;
            background: #cbd5e1;
            line-height: 1.35;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .raport-page {
            max-width: 210mm;
            min-height: 297mm;
            margin: 20px auto;
            background: #fff;
            padding: 12mm 15mm;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
            position: relative;
            box-sizing: border-box;
            page-break-after: always;
            break-after: page;
        }

        .raport-page:last-child {
            page-break-after: avoid;
            break-after: avoid;
        }

        /* Kop Surat Resmi */
        .kop-table {
            width: 100%;
            border-bottom: 3px double #000;
            padding-bottom: 6px;
            margin-bottom: 12px;
        }

        .kop-table td {
            vertical-align: middle;
            border: none;
        }

        .kop-logo {
            width: 75px;
            height: auto;
            max-height: 85px;
            object-fit: contain;
        }

        .kop-text {
            text-align: center;
            line-height: 1.2;
        }

        .kop-text h6 {
            font-size: 11pt;
            font-weight: normal;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .kop-text h5 {
            font-size: 12pt;
            font-weight: bold;
            margin: 2px 0;
            text-transform: uppercase;
        }

        .kop-text h4 {
            font-size: 14pt;
            font-weight: 900;
            margin: 3px 0;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        .kop-text p {
            font-size: 8.5pt;
            margin: 0;
            font-style: italic;
        }

        /* Judul Raport */
        .judul-raport {
            text-align: center;
            margin: 10px 0 14px 0;
        }

        .judul-raport h5 {
            font-size: 12pt;
            font-weight: bold;
            text-transform: uppercase;
            margin: 0;
            letter-spacing: 0.5px;
            text-decoration: underline;
        }

        .judul-raport span {
            font-size: 10pt;
            font-weight: bold;
            display: block;
            margin-top: 2px;
        }

        /* Identitas Siswa */
        .identitas-table {
            width: 100%;
            margin-bottom: 14px;
            font-size: 10pt;
        }

        .identitas-table td {
            padding: 2px 4px;
            vertical-align: top;
            border: none;
        }

        /* Tabel Raport */
        .table-raport {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
            font-size: 9.5pt;
        }

        .table-raport th, 
        .table-raport td {
            border: 1px solid #000;
            padding: 4px 6px;
            vertical-align: middle;
        }

        .table-raport thead th {
            background-color: #f2f2f2 !important;
            text-align: center;
            font-weight: bold;
            font-size: 9.5pt;
        }

        .section-header {
            font-size: 10.5pt;
            font-weight: bold;
            margin: 12px 0 6px 0;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* Kotak Catatan */
        .box-catatan {
            border: 1px solid #000;
            padding: 8px 10px;
            min-height: 48px;
            font-size: 9.5pt;
            margin-bottom: 12px;
            background-color: #fff;
        }

        /* Tanda Tangan */
        .ttd-table {
            width: 100%;
            margin-top: 15px;
            font-size: 9.5pt;
            border: none;
        }

        .ttd-table td {
            border: none;
            padding: 2px;
            vertical-align: top;
            text-align: center;
        }

        .ttd-space {
            height: 60px;
        }

        /* Floating Action Bar */
        .print-bar {
            position: fixed;
            top: 15px;
            right: 20px;
            z-index: 9999;
            background: #fff;
            padding: 10px 18px;
            border-radius: 50rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        @media print {
            body {
                background: #fff;
                padding: 0;
            }

            .raport-page {
                box-shadow: none;
                margin: 0;
                padding: 0;
                width: 100%;
                min-height: auto;
            }

            .print-bar {
                display: none !important;
            }
        }
    </style>
</head>
<body>

    <!-- Floating Print Control Bar -->
    <div class="print-bar no-print">
        <span class="badge bg-primary rounded-pill px-3 py-2 fw-semibold">
            <?= count($raport_list) ?> Siswa Siap Cetak
        </span>
        <button onclick="window.print()" class="btn btn-sm btn-primary rounded-pill px-3 fw-bold shadow-sm">
            <i class="bi bi-printer-fill me-1"></i> Cetak Semua (A4)
        </button>
        <button onclick="window.close()" class="btn btn-sm btn-light border rounded-pill px-3 text-muted">
            Tutup
        </button>
    </div>

    <!-- LOOPING SELURUH SISWA DALAM SATU KELAS -->
    <?php foreach ($raport_list as $raport): ?>
        <div class="raport-page">
            <!-- KOP SURAT DINAS -->
            <table class="kop-table">
                <tr>
                    <td style="width: 15%; text-align: center;">
                        <img src="<?= base_url('assets/logo_jabar.png') ?>" alt="Logo Jabar" class="kop-logo">
                    </td>
                    <td style="width: 70%;" class="kop-text">
                        <h6>Pemerintah Daerah Provinsi Jawa Barat</h6>
                        <h6>Dinas Pendidikan</h6>
                        <h5>Cabang Dinas Pendidikan Wilayah XII</h5>
                        <h4>SMAN 4 TASIKMALAYA</h4>
                        <p>Jalan Letkol. RE. Djaelani, Cilembang, Kec. Cihideung, Kota Tasikmalaya 46123</p>
                        <p>Telepon: (0265) 330015 | Website: sman4-tsm.sch.id | Email: info@sman4-tsm.sch.id</p>
                    </td>
                    <td style="width: 15%; text-align: center;">
                        <img src="<?= base_url('assets/logo_patas.png') ?>" alt="Logo SMAN 4" class="kop-logo">
                    </td>
                </tr>
            </table>

            <!-- JUDUL LAPORAN -->
            <div class="judul-raport">
                <h5>
                    <?php if (strtolower($tipe_ujian) == 'psat'): ?>
                        LAPORAN HASIL PENILAIAN SUMATIF AKHIR TAHUN (PSAT)
                    <?php else: ?>
                        LAPORAN HASIL PENILAIAN SUMATIF AKHIR SEMESTER (PSAS)
                    <?php endif; ?>
                </h5>
                <span>KURIKULUM MERDEKA</span>
            </div>

            <!-- IDENTITAS SISWA -->
            <table class="identitas-table">
                <tr>
                    <td style="width: 18%;">Nama Peserta Didik</td>
                    <td style="width: 2%;">:</td>
                    <td style="width: 38%;"><strong><?= htmlspecialchars(strtoupper($raport['siswa']->nama)) ?></strong></td>
                    <td style="width: 18%;">Kelas / Rombel</td>
                    <td style="width: 2%;">:</td>
                    <td style="width: 22%;"><strong><?= htmlspecialchars($raport['rombel']->rombel_nama) ?></strong></td>
                </tr>
                <tr>
                    <td>NISN / NIS</td>
                    <td>:</td>
                    <td><?= htmlspecialchars($raport['siswa']->nisn ?: '-') ?> / <?= htmlspecialchars($raport['siswa']->nim) ?></td>
                    <td>Fase</td>
                    <td>:</td>
                    <td><?= htmlspecialchars($raport['fase']) ?></td>
                </tr>
                <tr>
                    <td>Nama Sekolah</td>
                    <td>:</td>
                    <td>SMAN 4 TASIKMALAYA</td>
                    <td>Semester</td>
                    <td>:</td>
                    <td><?= htmlspecialchars($raport['semester_label']) ?></td>
                </tr>
                <tr>
                    <td>Alamat Sekolah</td>
                    <td>:</td>
                    <td>Jl. Letkol RE. Djaelani, Kota Tasikmalaya</td>
                    <td>Tahun Pelajaran</td>
                    <td>:</td>
                    <td><?= htmlspecialchars($raport['tahun_aktif']->tahun_ajaran ?? '2026/2027') ?></td>
                </tr>
            </table>

            <!-- A. NILAI AKADEMIK & CAPAIAN PEMBELAJARAN -->
            <div class="section-header">
                A. NILAI AKADEMIK & CAPAIAN PEMBELAJARAN
            </div>
            <table class="table-raport">
                <thead>
                    <tr>
                        <th style="width: 5%;">No</th>
                        <th style="width: 28%;" class="text-start">Mata Pelajaran</th>
                        <th style="width: 9%;">Nilai Akhir</th>
                        <th style="width: 8%;">Predikat</th>
                        <th style="width: 50%;" class="text-start">Capaian Kompetensi / Keterangan Belajar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    foreach ($raport['mapel_raport'] as $m): 
                    ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td>
                                <strong><?= htmlspecialchars($m['nama_mapel']) ?></strong>
                            </td>
                            <td class="text-center fw-bold">
                                <?= $m['nilai_akhir'] > 0 ? $m['nilai_akhir'] : '-' ?>
                            </td>
                            <td class="text-center fw-bold">
                                <?= $m['predikat'] ?>
                            </td>
                            <td style="font-size: 8.8pt; line-height: 1.25; text-align: justify;">
                                <?= htmlspecialchars($m['deskripsi']) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <!-- Rerata Nilai -->
                    <tr style="background-color: #fafafa; font-weight: bold;">
                        <td colspan="2" class="text-center">RATA-RATA NILAI AKHIR (NA)</td>
                        <td class="text-center"><?= $raport['rata_rata_na'] ?></td>
                        <td class="text-center"><?= $raport['rata_rata_na'] >= 85 ? 'A' : ($raport['rata_rata_na'] >= 75 ? 'B' : ($raport['rata_rata_na'] >= 65 ? 'C' : 'D')) ?></td>
                        <td style="font-size: 8.5pt;">
                            Peringkat ke-<strong><?= $raport['ranking'] ?></strong> dari <?= $raport['total_siswa'] ?> peserta didik di kelas.
                        </td>
                    </tr>
                </tbody>
            </table>

            <!-- B. KEGIATAN EKSTRAKURIKULER & C. KETIDAKHADIRAN -->
            <div class="row g-2 mb-2">
                <!-- Ekstrakurikuler -->
                <div class="col-8">
                    <div class="section-header" style="margin-top: 4px;">
                        B. KEGIATAN EKSTRAKURIKULER
                    </div>
                    <table class="table-raport mb-0">
                        <thead>
                            <tr>
                                <th style="width: 8%;">No</th>
                                <th style="width: 40%;" class="text-start">Kegiatan Ekstrakurikuler</th>
                                <th style="width: 15%;">Predikat</th>
                                <th style="width: 37%;" class="text-start">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $catatan = $raport['catatan'];
                            $ekskul_count = 0;
                            for ($i = 1; $i <= 3; $i++):
                                $nama_key = "ekskul_" . $i;
                                $pred_key = "ekskul_" . $i . "_predikat";
                                $ket_key  = "ekskul_" . $i . "_keterangan";
                                if ($catatan && !empty($catatan->$nama_key)):
                                    $ekskul_count++;
                            ?>
                                <tr>
                                    <td class="text-center"><?= $ekskul_count ?></td>
                                    <td><?= htmlspecialchars($catatan->$nama_key) ?></td>
                                    <td class="text-center fw-bold"><?= htmlspecialchars($catatan->$pred_key ?: 'B') ?></td>
                                    <td style="font-size: 8.5pt;"><?= htmlspecialchars($catatan->$ket_key ?: 'Aktif mengikuti kegiatan') ?></td>
                                </tr>
                            <?php 
                                endif;
                            endfor; 
                            if ($ekskul_count == 0):
                            ?>
                                <tr>
                                    <td class="text-center">1</td>
                                    <td>Pramuka Wajib</td>
                                    <td class="text-center fw-bold">A</td>
                                    <td style="font-size: 8.5pt;">Aktif dan berpartisipasi dalam kepramukaan</td>
                                </tr>
                                <tr>
                                    <td class="text-center">2</td>
                                    <td>-</td>
                                    <td class="text-center">-</td>
                                    <td class="text-center">-</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Ketidakhadiran -->
                <div class="col-4">
                    <div class="section-header" style="margin-top: 4px;">
                        C. KETIDAKHADIRAN
                    </div>
                    <table class="table-raport mb-0">
                        <thead>
                            <tr>
                                <th style="width: 65%;" class="text-start">Keterangan</th>
                                <th style="width: 35%;">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Sakit (S)</td>
                                <td class="text-center fw-bold"><?= $raport['sakit'] ?> hari</td>
                            </tr>
                            <tr>
                                <td>Izin (I)</td>
                                <td class="text-center fw-bold"><?= $raport['izin'] ?> hari</td>
                            </tr>
                            <tr>
                                <td>Tanpa Keterangan (A)</td>
                                <td class="text-center fw-bold"><?= $raport['alpa'] ?> hari</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- D. CATATAN WALI KELAS -->
            <div class="section-header" style="margin-top: 4px;">
                D. CATATAN WALI KELAS
            </div>
            <div class="box-catatan">
                <?= htmlspecialchars($raport['catatan_walikelas']) ?>
            </div>

            <?php if (strtolower($tipe_ujian) == 'psat'): ?>
                <!-- E. KEPUTUSAN KENAIKAN KELAS (Khusus PSAT) -->
                <div class="section-header" style="margin-top: 4px;">
                    E. KEPUTUSAN KENAIKAN KELAS
                </div>
                <div class="box-catatan fw-bold text-center py-2" style="background-color: #f8fafc; border: 1.5px solid #000;">
                    Berdasarkan hasil pencapaian kompetensi peserta didik selama tahun ajaran, ditetapkan :<br>
                    <span class="fs-6 mt-1 d-inline-block text-uppercase" style="letter-spacing: 0.5px;">
                        <?= !empty($raport['kenaikan_kelas']) ? htmlspecialchars($raport['kenaikan_kelas']) : 'NAIK KE KELAS BERIKUTNYA' ?>
                    </span>
                </div>
            <?php endif; ?>

            <!-- TANDA TANGAN RESMI -->
            <table class="ttd-table">
                <tr>
                    <td style="width: 33%;">
                        Mengetahui,<br>
                        Orang Tua / Wali Peserta Didik
                        <div class="ttd-space"></div>
                        <strong style="text-decoration: underline;">..................................................</strong>
                    </td>
                    <td style="width: 34%;">
                        Mengetahui,<br>
                        Kepala Sekolah
                        <div class="ttd-space"></div>
                        <strong style="text-decoration: underline;"><?= htmlspecialchars($raport['sekolah']->kepsek ?? 'Dra. Hj. Wiwin Widaniawati, M.Pd') ?></strong><br>
                        NIP. <?= htmlspecialchars($raport['sekolah']->nip ?? '19691030 199303 2 004') ?>
                    </td>
                    <td style="width: 33%;">
                        Tasikmalaya, <?= htmlspecialchars($tanggal_cetak) ?><br>
                        Wali Kelas
                        <div class="ttd-space"></div>
                        <strong style="text-decoration: underline;"><?= htmlspecialchars($raport['rombel']->nama_walikelas ?? '..................................') ?></strong><br>
                        NIP. <?= htmlspecialchars($raport['rombel']->nip_walikelas ?? '-') ?>
                    </td>
                </tr>
            </table>
        </div>
    <?php endforeach; ?>

</body>
</html>
