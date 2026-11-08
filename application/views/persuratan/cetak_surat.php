<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($surat->nomor_surat) ?> - <?= htmlspecialchars($surat->perihal) ?></title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Times+New+Roman&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>
        body {
            background-color: #f1f5f9;
            font-family: 'Times New Roman', Times, serif;
            color: #000;
            margin: 0;
            padding: 20px 0;
            line-height: 1.45;
        }

        .paper-a4 {
            background: #fff;
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            padding: 16mm 20mm 20mm 20mm;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            position: relative;
            box-sizing: border-box;
        }

        /* KOP SURAT RESMI PEMPROV JABAR - PERSIS SAMPEL DINAS */
        .kop-header {
            position: relative;
            border-bottom: 2px solid #000;
            padding-bottom: 8px;
            margin-bottom: 22px;
            min-height: 95px;
        }

        .kop-logo-left {
            position: absolute;
            left: 0;
            top: 2px;
            width: 72px;
            height: auto;
            object-fit: contain;
        }

        .kop-text {
            text-align: center;
            width: 100%;
            padding: 0 40px;
        }

        .kop-text h4 {
            font-size: 13pt;
            font-weight: bold;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            line-height: 1.25;
        }

        .kop-text h3 {
            font-size: 14.5pt;
            font-weight: bold;
            margin: 2px 0;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            line-height: 1.25;
        }

        .kop-text p {
            font-size: 9.5pt;
            margin: 3px 0 0 0;
            line-height: 1.35;
        }

        /* JUDUL SURAT */
        .judul-surat-box {
            text-align: center;
            margin-bottom: 22px;
        }

        .judul-surat-box h4 {
            font-size: 13pt;
            font-weight: bold;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            line-height: 1.3;
        }

        .judul-surat-box p {
            font-size: 11pt;
            margin: 3px 0 0 0;
        }

        /* ISI SURAT */
        .surat-content {
            font-size: 11.5pt;
            text-align: justify;
            line-height: 1.45;
        }

        .surat-table-penerima {
            width: 100%;
            border-collapse: collapse;
            margin: 14px 0;
            font-size: 10.5pt;
        }

        .surat-table-penerima th,
        .surat-table-penerima td {
            border: 1px solid #000;
            padding: 6px 8px;
            vertical-align: top;
        }

        .surat-table-penerima th {
            background-color: #f8fafc;
            text-align: center;
            font-weight: bold;
        }

        .surat-detail-table {
            font-size: 11pt;
            margin: 8px 0;
            border-collapse: collapse;
        }

        .surat-detail-table td {
            padding: 3px 0;
            vertical-align: top;
        }

        /* TANDA TANGAN */
        .ttd-container {
            margin-top: 25px;
            display: flex;
            justify-content: flex-end;
            page-break-inside: avoid;
        }

        .ttd-box {
            width: 330px;
            font-size: 11pt;
            text-align: left;
            position: relative;
        }

        .ttd-space {
            height: 70px;
            position: relative;
        }

        .stempel-img {
            position: absolute;
            left: -35px;
            top: -15px;
            width: 125px;
            height: auto;
            opacity: 0.88;
            z-index: 1;
            pointer-events: none;
        }

        .ttd-img {
            position: absolute;
            left: 20px;
            top: -5px;
            width: 135px;
            height: auto;
            z-index: 2;
            pointer-events: none;
        }

        /* ACTION BAR (NO PRINT) */
        .action-bar-top {
            max-width: 210mm;
            margin: 0 auto 15px auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 15px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }

        @media print {
            body {
                background: none;
                padding: 0;
                margin: 0;
            }

            .no-print {
                display: none !important;
            }

            .paper-a4 {
                width: 100% !important;
                min-height: auto;
                box-shadow: none;
                padding: 0;
                margin: 0;
            }

            @page {
                size: A4;
                margin: 15mm 18mm 18mm 20mm;
            }
        }
    </style>
</head>
<body>

    <!-- ACTION BAR DI ATAS KERTAS (TIDAK AKAN DICETAK) -->
    <div class="action-bar-top no-print">
        <a href="<?= base_url('persuratan') ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-2 fw-semibold">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Arsip
        </a>
        <div class="d-flex gap-2">
            <a href="<?= base_url('persuratan/edit/' . $surat->id) ?>" class="btn btn-sm btn-light border rounded-pill px-3 py-2 fw-semibold">
                <i class="bi bi-pencil me-1"></i> Edit Data
            </a>
            <button onclick="window.print()" class="btn btn-sm btn-primary rounded-pill px-4 py-2 fw-bold shadow-sm">
                <i class="bi bi-printer-fill me-1"></i> Cetak / Simpan PDF
            </button>
        </div>
    </div>

    <!-- HALAMAN KERTAS A4 SURAT RESMI -->
    <div class="paper-a4">
        <!-- 1. KOP SURAT RESMI PERSIS SAMPEL DINAS -->
        <div class="kop-header">
            <!-- Logo Pemprov Jabar -->
            <?php if (file_exists(FCPATH . 'assets/logo_jabar.png')): ?>
                <img src="<?= base_url('assets/logo_jabar.png') ?>" alt="Logo Pemprov Jabar" class="kop-logo-left">
            <?php elseif (file_exists(FCPATH . 'assets/logo_patas.png')): ?>
                <img src="<?= base_url('assets/logo_patas.png') ?>" alt="Logo SMAN 4" class="kop-logo-left">
            <?php endif; ?>

            <!-- Teks Kop Surat Dinas Pendidikan -->
            <div class="kop-text">
                <h4>PEMERINTAH DAERAH PROVINSI JAWA BARAT</h4>
                <h4>DINAS PENDIDIKAN</h4>
                <h4>CABANG DINAS PENDIDIKAN WILAYAH XII</h4>
                <h3>SMA NEGERI 4 TASIKMALAYA</h3>
                <p>
                    Jl. Letkol R.E. Djaelani - Cilembang, (0265) 330015<br>
                    Website: http://sman4-tsm.sch.id &nbsp;&nbsp; e-mail: info@sman4-tsm.sch.id<br>
                    KOTA TASIKMALAYA - KODE POS 46123
                </p>
            </div>
        </div>

        <!-- 2. JUDUL & NOMOR SURAT -->
        <?php
        $is_keterangan = in_array($surat->jenis_surat, ['keterangan_guru', 'keterangan_siswa']);
        
        $judul_surat = 'SURAT PERINTAH TUGAS';
        if ($surat->jenis_surat === 'keterangan_guru') {
            $judul_surat = !empty($surat->perihal) ? strtoupper($surat->perihal) : "SURAT KETERANGAN AKTIF BERTUGAS<br>DAN BERKELAKUAN BAIK";
        } elseif ($surat->jenis_surat === 'keterangan_siswa') {
            $judul_surat = !empty($surat->perihal) ? strtoupper($surat->perihal) : "SURAT KETERANGAN AKTIF BELAJAR<br>DAN BERKELAKUAN BAIK";
        } elseif ($surat->jenis_surat === 'dispen_siswa') {
            $judul_surat = 'SURAT DISPENSASI';
        } elseif ($surat->jenis_surat === 'umum') {
            $judul_surat = strtoupper($surat->perihal ?: 'SURAT DINAS');
        }
        ?>
        <div class="judul-surat-box">
            <h4><?= $judul_surat ?></h4>
            <p>Nomor : <?= htmlspecialchars($surat->nomor_surat) ?></p>
        </div>

        <!-- 3. KONTEN & ISI SURAT -->
        <div class="surat-content">
            <?php if ($is_keterangan): ?>
                <!-- ==================== TAMPILAN PERSIS SURAT KETERANGAN AKTIF / BERKELAKUAN BAIK ==================== -->
                <?php
                // Kepala Sekolah / Penandatangan
                $penandatangan_nama = $surat->penandatangan_nama ?: ($sekolah->kepsek ?? 'Dra. Hj. WIWIN WIDANIAWATI, M.Pd');
                $penandatangan_nip = $surat->penandatangan_nip ?: ($sekolah->nip ?? '196910301993032004');
                $penandatangan_jabatan = $surat->penandatangan_jabatan ?: 'Kepala Sekolah';
                $unit_kerja = $sekolah->sekolah ?? 'SMA Negeri 4 Tasikmalaya';

                // Penerima Pertama (Guru atau Siswa)
                $p1 = !empty($surat->penerima[0]) ? $surat->penerima[0] : null;
                ?>
                <p style="margin-bottom: 6px;">Yang bertanda tangan di bawah ini:</p>
                <table style="width: 100%; margin-left: 8px; margin-bottom: 12px; font-size: 11pt; line-height: 1.55;">
                    <tr>
                        <td style="width: 22px; vertical-align: top;">&bull;</td>
                        <td style="width: 195px; vertical-align: top;">Nama</td>
                        <td style="width: 15px; vertical-align: top;">:</td>
                        <td style="vertical-align: top; font-weight: bold;"><?= htmlspecialchars($penandatangan_nama) ?></td>
                    </tr>
                    <tr>
                        <td style="vertical-align: top;">&bull;</td>
                        <td style="vertical-align: top;">NIP</td>
                        <td style="vertical-align: top;">:</td>
                        <td style="vertical-align: top;"><?= htmlspecialchars(str_replace(' ', '', $penandatangan_nip)) ?></td>
                    </tr>
                    <tr>
                        <td style="vertical-align: top;">&bull;</td>
                        <td style="vertical-align: top;">Jabatan</td>
                        <td style="vertical-align: top;">:</td>
                        <td style="vertical-align: top;"><?= htmlspecialchars($penandatangan_jabatan) ?></td>
                    </tr>
                    <tr>
                        <td style="vertical-align: top;">&bull;</td>
                        <td style="vertical-align: top;">Unit Kerja / Instansi</td>
                        <td style="vertical-align: top;">:</td>
                        <td style="vertical-align: top;"><?= htmlspecialchars($unit_kerja) ?></td>
                    </tr>
                </table>

                <p style="margin-bottom: 6px;">Dengan ini menerangkan bahwa:</p>
                <table style="width: 100%; margin-left: 8px; margin-bottom: 14px; font-size: 11pt; line-height: 1.55;">
                    <tr>
                        <td style="width: 22px; vertical-align: top;">&bull;</td>
                        <td style="width: 195px; vertical-align: top;">Nama</td>
                        <td style="width: 15px; vertical-align: top;">:</td>
                        <td style="vertical-align: top; font-weight: bold;"><?= htmlspecialchars($p1->nama ?? '-') ?></td>
                    </tr>
                    <tr>
                        <td style="vertical-align: top;">&bull;</td>
                        <td style="vertical-align: top;"><?= ($surat->jenis_surat === 'keterangan_siswa') ? 'NIS / NISN' : 'NIP' ?></td>
                        <td style="vertical-align: top;">:</td>
                        <td style="vertical-align: top;"><?= htmlspecialchars($p1->identitas_id ?? '-') ?></td>
                    </tr>
                    <tr>
                        <td style="vertical-align: top;">&bull;</td>
                        <td style="vertical-align: top;"><?= ($surat->jenis_surat === 'keterangan_siswa') ? 'Kelas / Rombel' : 'Jabatan / Pekerjaan' ?></td>
                        <td style="vertical-align: top;">:</td>
                        <td style="vertical-align: top;"><?= htmlspecialchars(($surat->jenis_surat === 'keterangan_siswa') ? ($p1->pangkat_gol ?? '-') : ($p1->jabatan ?? '-')) ?></td>
                    </tr>
                    <tr>
                        <td style="vertical-align: top;">&bull;</td>
                        <td style="vertical-align: top;"><?= ($surat->jenis_surat === 'keterangan_siswa') ? 'Unit Kerja / Sekolah' : 'Unit Kerja / Sekolah' ?></td>
                        <td style="vertical-align: top;">:</td>
                        <td style="vertical-align: top;"><?= htmlspecialchars($unit_kerja) ?></td>
                    </tr>
                </table>

                <!-- REDAKSI ISI & POIN-POIN KELAKUAN BAIK -->
                <div style="line-height: 1.5; margin-bottom: 12px; text-align: justify;">
                    <?= nl2br(htmlspecialchars($surat->isi_surat)) ?>
                </div>

                <!-- PENUTUP SURAT KETERANGAN -->
                <div style="line-height: 1.5; margin-bottom: 0; text-align: justify;">
                    <?php if (!empty($surat->penutup_surat)): ?>
                        <?= nl2br(htmlspecialchars($surat->penutup_surat)) ?>
                    <?php else: ?>
                        Demikian surat keterangan ini dibuat dengan sesungguhnya dan sebenar-benarnya untuk dapat dipergunakan sebagaimana mestinya.
                    <?php endif; ?>
                </div>

            <?php else: ?>
                <!-- ==================== TAMPILAN SURAT PERINTAH TUGAS / DISPENSASI / UMUM ==================== -->
                <!-- Konsiderans / Dasar Surat -->
                <?php if (!empty($surat->dasar_hukum)): ?>
                    <table style="width: 100%; margin-bottom: 12px; font-size: 11pt;">
                        <tr>
                            <td style="width: 75px; vertical-align: top; font-weight: bold;">Dasar</td>
                            <td style="width: 15px; vertical-align: top;">:</td>
                            <td style="text-align: justify; vertical-align: top;">
                                <?= nl2br(htmlspecialchars($surat->dasar_hukum)) ?>
                            </td>
                        </tr>
                    </table>
                <?php endif; ?>

                <!-- Paragraf Pengantar -->
                <p style="margin-bottom: 10px;">
                    <?php if ($surat->jenis_surat === 'tugas_guru'): ?>
                        Kepala Sekolah Menengah Atas (SMA) Negeri 4 Tasikmalaya, dengan ini memberikan tugas kepada:
                    <?php elseif ($surat->jenis_surat === 'dispen_siswa'): ?>
                        Kepala Sekolah Menengah Atas (SMA) Negeri 4 Tasikmalaya, dengan ini memberikan dispensasi belajar kepada peserta didik di bawah ini:
                    <?php else: ?>
                        <?= !empty($surat->isi_surat) ? nl2br(htmlspecialchars($surat->isi_surat)) : 'Kepala SMA Negeri 4 Tasikmalaya dengan ini menerangkan/menugaskan kepada:' ?>
                    <?php endif; ?>
                </p>

                <!-- TABEL DAFTAR PENERIMA TUGAS / SISWA -->
                <?php if (!empty($surat->penerima)): ?>
                    <table class="surat-table-penerima">
                        <thead>
                            <tr>
                                <th style="width: 35px;">No.</th>
                                <th>Nama Lengkap</th>
                                <th style="width: 150px;"><?= ($surat->jenis_surat === 'dispen_siswa') ? 'NIS / NISN' : 'NIP / NUPTK' ?></th>
                                <th style="width: 130px;"><?= ($surat->jenis_surat === 'dispen_siswa') ? 'Kelas' : 'Pangkat / Gol.' ?></th>
                                <th style="width: 140px;">Jabatan / Peran</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($surat->penerima as $p): ?>
                                <tr>
                                    <td style="text-align: center;"><?= $no++ ?>.</td>
                                    <td><strong><?= htmlspecialchars($p->nama) ?></strong></td>
                                    <td><?= htmlspecialchars($p->identitas_id ?: '-') ?></td>
                                    <td><?= htmlspecialchars($p->pangkat_gol ?: '-') ?></td>
                                    <td><?= htmlspecialchars($p->jabatan ?: ($p->peran_tugas ?: '-')) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>

                <!-- DETAIL PENUGASAN / KEPERLUAN -->
                <?php if (!empty($surat->kegiatan) || !empty($surat->waktu_pelaksanaan) || !empty($surat->tempat_pelaksanaan)): ?>
                    <p style="margin-top: 14px; margin-bottom: 6px;">Untuk melaksanakan tugas / kegiatan dengan ketentuan sebagai berikut:</p>
                    <table class="surat-detail-table" style="margin-left: 15px; width: calc(100% - 15px);">
                        <?php if (!empty($surat->kegiatan)): ?>
                            <tr>
                                <td style="width: 140px;">Kegiatan / Acara</td>
                                <td style="width: 15px;">:</td>
                                <td><strong><?= htmlspecialchars($surat->kegiatan) ?></strong></td>
                            </tr>
                        <?php endif; ?>
                        <?php if (!empty($surat->waktu_pelaksanaan)): ?>
                            <tr>
                                <td>Waktu Pelaksanaan</td>
                                <td>:</td>
                                <td><?= htmlspecialchars($surat->waktu_pelaksanaan) ?></td>
                            </tr>
                        <?php endif; ?>
                        <?php if (!empty($surat->tempat_pelaksanaan)): ?>
                            <tr>
                                <td>Tempat Pelaksanaan</td>
                                <td>:</td>
                                <td><?= htmlspecialchars($surat->tempat_pelaksanaan) ?></td>
                            </tr>
                        <?php endif; ?>
                    </table>
                <?php endif; ?>

                <!-- PARAGRAF PENUTUP -->
                <p style="margin-top: 16px; margin-bottom: 0;">
                    <?php if (!empty($surat->penutup_surat)): ?>
                        <?= nl2br(htmlspecialchars($surat->penutup_surat)) ?>
                    <?php else: ?>
                        Demikian surat ini dibuat untuk dapat dipergunakan sebagaimana mestinya dan dilaksanakan dengan penuh rasa tanggung jawab.
                    <?php endif; ?>
                </p>
            <?php endif; ?>
        </div>

        <!-- 4. TANDA TANGAN KEPALA SEKOLAH - PERSIS SAMPEL DINAS -->
        <?php
        $bulan_indo = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];
        $tgl_obj = strtotime($surat->tanggal_surat);
        $tgl_formatted = date('j', $tgl_obj) . ' ' . $bulan_indo[(int)date('n', $tgl_obj)] . ' ' . date('Y', $tgl_obj);
        
        $kepsek_nama = $surat->penandatangan_nama ?: ($sekolah->kepsek ?? 'Dra. Hj. WIWIN WIDANIAWATI, M.Pd');
        $kepsek_nip = $surat->penandatangan_nip ?: ($sekolah->nip ?? '196910301993032004');
        $kepsek_nip_clean = str_replace(' ', '', $kepsek_nip);
        ?>
        <div class="ttd-container">
            <div class="ttd-box">
                <div>Tasikmalaya, <?= $tgl_formatted ?></div>
                <div><?= htmlspecialchars($surat->penandatangan_jabatan ?: 'Kepala Sekolah') ?>,</div>
                
                <div class="ttd-space">
                    <!-- Stempel Resmi Sekolah -->
                    <?php if (file_exists(FCPATH . 'assets/stempel_sma4.png')): ?>
                        <img src="<?= base_url('assets/stempel_sma4.png') ?>" class="stempel-img" alt="Stempel">
                    <?php endif; ?>

                    <!-- Tanda Tangan Kepsek -->
                    <?php if (file_exists(FCPATH . 'assets/ttd_kepsek.png')): ?>
                        <img src="<?= base_url('assets/ttd_kepsek.png') ?>" class="ttd-img" alt="Tanda Tangan">
                    <?php endif; ?>
                </div>

                <div style="font-weight: bold;">
                    <?= htmlspecialchars($kepsek_nama) ?>
                </div>
                <div>NIP. <?= htmlspecialchars($kepsek_nip_clean) ?></div>
            </div>
        </div>

        <!-- 5. TEMBUSAN (JIKA ADA) -->
        <?php if (!empty($surat->tembusan)): ?>
            <div style="margin-top: 25px; font-size: 10pt; line-height: 1.4;">
                <strong style="text-decoration: underline;">Tembusan:</strong><br>
                <?= nl2br(htmlspecialchars($surat->tembusan)) ?>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>
