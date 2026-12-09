<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Naskah Soal Ujian - <?= htmlspecialchars($kuis->judul) ?> (<?= htmlspecialchars($info['nama_mapel'] ?? '-') ?>)</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        /* ============================================================== */
        /* PRINT SPECIFIC STYLES                                          */
        /* ============================================================== */
        @page {
            size: A4;
            margin: 10mm 12mm 12mm 12mm;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            body {
                background: #fff !important;
                color: #000 !important;
                font-family: Arial, 'Helvetica Neue', Helvetica, sans-serif !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .page-break {
                page-break-before: always;
            }

            .soal-item {
                break-inside: avoid !important;
                page-break-inside: avoid !important;
            }

            .paper-sheet {
                box-shadow: none !important;
                padding: 0 !important;
                margin: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
            }
        }

        /* ============================================================== */
        /* GENERAL STYLES                                                 */
        /* ============================================================== */
        body {
            background: #e2e8f0;
            color: #111;
            font-family: Arial, 'Helvetica Neue', Helvetica, sans-serif;
            font-size: 10pt;
            line-height: 1.35;
        }

        .paper-sheet {
            background: #fff;
            width: 210mm;
            min-height: 297mm;
            margin: 20px auto;
            padding: 15mm 18mm 18mm 18mm;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            position: relative;
            box-sizing: border-box;
        }

        /* Floating Interactive Toolbar */
        .toolbar-sticky {
            position: sticky;
            top: 0;
            z-index: 9999;
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(8px);
            color: #fff;
            padding: 10px 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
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
        }

        .kop-logo {
            width: 70px;
            height: 70px;
            object-fit: contain;
        }

        .kop-instansi {
            font-size: 11pt;
            letter-spacing: 0.5px;
            line-height: 1.2;
            text-transform: uppercase;
        }

        .kop-sekolah {
            font-size: 14pt;
            font-weight: 800;
            letter-spacing: 1px;
            line-height: 1.2;
            text-transform: uppercase;
            margin: 2px 0;
        }

        .kop-alamat {
            font-size: 8pt;
            line-height: 1.25;
            color: #222;
        }

        /* Judul Dokumen Ujian */
        .exam-title-box {
            text-align: center;
            margin-bottom: 12px;
        }

        .exam-title-main {
            font-size: 11pt;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            text-decoration: underline;
            margin-bottom: 2px;
        }

        .exam-title-sub {
            font-size: 9pt;
            font-weight: 600;
            text-transform: uppercase;
            color: #333;
        }

        /* Metadata Box & Identitas Siswa */
        .meta-box {
            width: 100%;
            border: 1px solid #000;
            border-collapse: collapse;
            margin-bottom: 12px;
            font-size: 8.5pt;
        }

        .meta-box td {
            border: 1px solid #000;
            padding: 3px 6px;
            vertical-align: top;
        }

        /* Petunjuk Ujian */
        .petunjuk-box {
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            padding: 6px 10px;
            margin-bottom: 12px;
            font-size: 8pt;
            line-height: 1.3;
        }

        /* Multi-column layout for paper saving */
        .exam-columns-2 {
            column-count: 2;
            column-gap: 24px;
            column-rule: 1px solid #cbd5e1;
        }

        .exam-columns-1 {
            column-count: 1;
        }

        /* Question Item */
        .soal-item {
            margin-bottom: 14px;
            break-inside: avoid;
            page-break-inside: avoid;
            position: relative;
            text-align: justify;
        }

        .soal-header {
            display: flex;
            align-items: flex-start;
            gap: 6px;
            margin-bottom: 4px;
        }

        .soal-nomor {
            font-weight: bold;
            min-width: 22px;
            flex-shrink: 0;
        }

        .soal-pertanyaan {
            flex-grow: 1;
            font-size: 9.5pt;
            line-height: 1.35;
        }

        .soal-pertanyaan p {
            margin-bottom: 4px;
        }

        .img-soal {
            max-width: 100%;
            max-height: 160px;
            object-fit: contain;
            margin: 4px 0 6px 0;
            display: block;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            background: #fff;
        }

        /* Opsi Jawaban (Pilihan Ganda) */
        .opsi-container {
            margin-left: 22px;
            margin-top: 4px;
            font-size: 9pt;
        }

        .opsi-row {
            display: flex;
            align-items: flex-start;
            gap: 6px;
            margin-bottom: 3px;
            line-height: 1.3;
        }

        .opsi-huruf {
            font-weight: bold;
            min-width: 18px;
            flex-shrink: 0;
        }

        .opsi-teks {
            flex-grow: 1;
        }

        /* Opsi Horizontal (Hemat Tempat jika teks pendek) */
        .opsi-grid-horizontal {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 4px 12px;
            margin-left: 22px;
            margin-top: 4px;
            font-size: 9pt;
        }

        .opsi-grid-horizontal-4 {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 4px 8px;
            margin-left: 22px;
            margin-top: 4px;
            font-size: 9pt;
        }

        /* Highlighting untuk Kunci Jawaban */
        .is-kunci-jawaban {
            font-weight: bold;
            text-decoration: underline;
        }
        .mode-kunci .is-kunci-jawaban {
            background-color: #fef08a !important;
            padding: 0 4px;
            border-radius: 2px;
        }
        .badge-kunci {
            display: none;
            font-size: 7.5pt;
            font-weight: bold;
            color: #15803d;
            margin-left: 4px;
        }
        .mode-kunci .badge-kunci {
            display: inline;
        }

        /* Rubrik & Kunci Soal Esai */
        .kunci-esai-box {
            display: none;
            margin-left: 22px;
            margin-top: 4px;
            padding: 4px 8px;
            background: #fef9c3;
            border-left: 3px solid #ca8a04;
            font-size: 8.5pt;
        }
        .mode-kunci .kunci-esai-box {
            display: block;
        }

        /* Ruang Jawaban Esai Siswa (Ruled lines) */
        .ruang-jawaban-esai {
            margin-left: 22px;
            margin-top: 6px;
            border: 1px dashed #cbd5e1;
            border-radius: 4px;
            height: 48px;
            background: repeating-linear-gradient(transparent, transparent 15px, #e2e8f0 16px);
        }

        /* Tabel Menjodohkan */
        .table-matching {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.5pt;
            margin-left: 22px;
            margin-top: 4px;
        }
        .table-matching th, .table-matching td {
            border: 1px solid #94a3b8;
            padding: 3px 6px;
        }
        .table-matching th {
            background: #f1f5f9;
            text-align: center;
        }

        /* Tabel Ringkasan Kunci Jawaban Guru */
        .table-kunci-summary {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.5pt;
            margin-top: 12px;
        }
        .table-kunci-summary th, .table-kunci-summary td {
            border: 1px solid #000;
            padding: 4px;
            text-align: center;
        }
        .table-kunci-summary th {
            background: #e2e8f0;
            font-weight: bold;
        }

        /* Lembar Jawab Siswa (LJK Kertas) */
        .ljk-sheet {
            display: none;
        }
        .mode-ljk .ljk-sheet {
            display: block;
        }
        .mode-ljk .naskah-sheet {
            display: none;
        }

        .ljk-bubble {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 15px;
            height: 15px;
            border: 1px solid #000;
            border-radius: 50%;
            font-size: 7.5pt;
            font-weight: bold;
            margin: 0 1.5px;
        }

        .ljk-grid-container {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-top: 12px;
        }

        .ljk-col-box {
            border: 1px solid #000;
            padding: 4px 6px;
        }

        .ljk-row-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 2.5px 0;
            border-bottom: 1px dotted #ccc;
            font-size: 8.5pt;
        }
    </style>
</head>

<body class="mode-siswa" id="pageBody">

    <!-- ============================================================== -->
    <!-- FLOATING INTERACTIVE TOOLBAR (HIDDEN ON PRINT)                 -->
    <!-- ============================================================== -->
    <div class="toolbar-sticky no-print">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap gap-2">
            <!-- Mode Switcher -->
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-warning text-dark px-2.5 py-1.5 fw-bold rounded-pill">
                    <i class="bi bi-printer-fill me-1"></i> Mode Cetak Darurat
                </span>
                
                <div class="btn-group btn-group-sm" role="group">
                    <button type="button" class="btn btn-primary active fw-semibold" id="btnModeSiswa" onclick="setDocumentMode('siswa')">
                        <i class="bi bi-file-earmark-text me-1"></i> Naskah Siswa
                    </button>
                    <button type="button" class="btn btn-outline-light fw-semibold" id="btnModeKunci" onclick="setDocumentMode('kunci')">
                        <i class="bi bi-key-fill me-1"></i> Kunci &amp; Rubrik Guru
                    </button>
                    <button type="button" class="btn btn-outline-light fw-semibold" id="btnModeLJK" onclick="setDocumentMode('ljk')">
                        <i class="bi bi-grid-3x3-gap-fill me-1"></i> Lembar Jawab (LJK)
                    </button>
                </div>
            </div>

            <!-- Layout & Font Controls -->
            <div class="d-flex align-items-center gap-3">
                <!-- Kolom Layout -->
                <div class="d-flex align-items-center gap-1 bg-dark bg-opacity-50 p-1 rounded-pill border border-secondary border-opacity-50">
                    <button type="button" class="btn btn-xs btn-outline-light rounded-pill px-2.5 py-1 active" id="btnLayout2Col" onclick="setLayoutColumns('2')">
                        <i class="bi bi-layout-split me-1"></i> 2 Kolom (Hemat Kertas)
                    </button>
                    <button type="button" class="btn btn-xs btn-outline-light rounded-pill px-2.5 py-1 border-0" id="btnLayout1Col" onclick="setLayoutColumns('1')">
                        <i class="bi bi-file-earmark me-1"></i> 1 Kolom
                    </button>
                </div>

                <!-- Font Size -->
                <div class="btn-group btn-group-sm">
                    <button type="button" class="btn btn-outline-light py-1 px-2" onclick="adjustFontSize(-0.5)" title="Perkecil Font">A-</button>
                    <button type="button" class="btn btn-outline-light py-1 px-2" onclick="resetFontSize()" title="Reset Font">100%</button>
                    <button type="button" class="btn btn-outline-light py-1 px-2" onclick="adjustFontSize(0.5)" title="Perbesar Font">A+</button>
                </div>

                <!-- Print Button -->
                <button type="button" class="btn btn-success btn-sm rounded-pill px-4 fw-bold shadow-sm" onclick="window.print()">
                    <i class="bi bi-printer me-1"></i> Cetak / Simpan PDF
                </button>
                
                <button type="button" class="btn btn-outline-light btn-sm rounded-circle p-1" onclick="window.close()" title="Tutup Jendela" style="width:30px;height:30px;">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- LEMBAR DOKUMEN 1: NASKAH SOAL UJIAN (1 / 2 KOLOM)              -->
    <!-- ============================================================== -->
    <div class="paper-sheet naskah-sheet" id="naskahContainer">
        
        <!-- KOP SURAT SEKOLAH -->
        <table class="kop-table">
            <tr>
                <td width="80" align="center">
                    <?php 
                        $logo_path = !empty($sekolah['logo']) ? base_url('assets/' . $sekolah['logo']) : base_url('assets/login/img/logo.png');
                    ?>
                    <img src="<?= $logo_path ?>" class="kop-logo" alt="Logo Sekolah" onerror="this.src='<?= base_url('assets/login/img/logo.png') ?>'">
                </td>
                <td align="center">
                    <div class="kop-instansi">PEMERINTAH DAERAH PROVINSI JAWA BARAT<br>DINAS PENDIDIKAN</div>
                    <div class="kop-sekolah"><?= !empty($sekolah['sekolah']) ? strtoupper(htmlspecialchars($sekolah['sekolah'])) : 'SMA NEGERI 4 TASIKMALAYA' ?></div>
                    <div class="kop-alamat">
                        <?= !empty($sekolah['alamat']) ? htmlspecialchars($sekolah['alamat']) : 'Jl. Letkol RE. Djaelani, Cilembang, Kec. Cihideung, Kota Tasikmalaya' ?>
                        <?= !empty($sekolah['telepon']) ? ' &bull; Telp: ' . htmlspecialchars($sekolah['telepon']) : '' ?>
                        <?= !empty($sekolah['email']) ? ' &bull; Email: ' . htmlspecialchars($sekolah['email']) : '' ?>
                    </div>
                </td>
                <td width="80" align="center">
                    <!-- Lambang Provinsi / Logo Pendukung -->
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/a/a2/Coat_of_arms_of_West_Java.svg/150px-Coat_of_arms_of_West_Java.svg.png" class="kop-logo" alt="Logo Pemprov" onerror="this.style.display='none'">
                </td>
            </tr>
        </table>

        <!-- JUDUL EVALUASI / UJIAN -->
        <div class="exam-title-box">
            <div class="exam-title-main">NASKAH SOAL EVALUASI &amp; ASESMEN TERTULIS</div>
            <div class="exam-title-sub">
                <?= strtoupper(htmlspecialchars($kuis->judul)) ?> &bull; TAHUN PELAJARAN <?= $tahun_aktif['tahun_ajaran'] ?? (date('Y') . '/' . (date('Y')+1)) ?>
            </div>
            <div class="text-danger fw-bold small mode-kunci-notice" style="display:none; font-size: 8.5pt;">
                *** DOKUMEN PEGANGAN GURU: KUNCI JAWABAN &amp; RUBRIK PENILAIAN ***
            </div>
        </div>

        <!-- METADATA UJIAN & IDENTITAS SISWA -->
        <table class="meta-box">
            <tr>
                <td width="15%" class="fw-bold bg-light">Mata Pelajaran</td>
                <td width="35%">: <?= !empty($info['nama_mapel']) ? htmlspecialchars($info['nama_mapel']) : '-' ?></td>
                <td width="15%" class="fw-bold bg-light">Nama Peserta</td>
                <td width="35%">: ............................................................................</td>
            </tr>
            <tr>
                <td class="fw-bold bg-light">Kelas / Program</td>
                <td>: <?= !empty($info['rombel_nama']) ? htmlspecialchars($info['rombel_nama']) : (!empty($info['kelas']) ? 'Kelas ' . htmlspecialchars($info['kelas']) : '-') ?></td>
                <td class="fw-bold bg-light">No. Peserta / Absen</td>
                <td>: ............................................................................</td>
            </tr>
            <tr>
                <td class="fw-bold bg-light">Hari, Tanggal</td>
                <td>: <?= date('d F Y') ?></td>
                <td class="fw-bold bg-light">Ruang / Meja</td>
                <td>: ............................................................................</td>
            </tr>
            <tr>
                <td class="fw-bold bg-light">Alokasi Waktu</td>
                <td>: <?= (!empty($kuis->durasi_menit) ? $kuis->durasi_menit : (!empty($kuis->durasi) ? $kuis->durasi : 90)) ?> Menit (<?= count($soal) ?> Butir Soal)</td>
                <td class="fw-bold bg-light">Tanda Tangan</td>
                <td>: ............................................................................</td>
            </tr>
        </table>

        <!-- PETUNJUK PENGERJAAN -->
        <div class="petunjuk-box">
            <strong>PETUNJUK UMUM:</strong>
            <ol class="mb-0 ps-3">
                <li>Periksa dan bacalah setiap butir soal dengan teliti sebelum Anda menjawabnya.</li>
                <li>Laporkan kepada pengawas ujian apabila terdapat lembar soal yang kurang jelas, rusak, atau tidak lengkap.</li>
                <li>Untuk soal Pilihan Ganda, berilah tanda silang (X) atau hitamkan huruf pilihan jawaban (A, B, C, D, atau E) yang Anda anggap paling benar.</li>
                <li>Dahulukan menjawab soal-soal yang Anda anggap mudah. Tidak diizinkan menggunakan kalkulator atau gawai/HP.</li>
            </ol>
        </div>

        <!-- DAFTAR BUTIR SOAL (2 KOLOM ATAU 1 KOLOM) -->
        <div class="exam-columns-2" id="examColumnsWrapper">
            <?php 
                $nomor = 1;
                $kunci_summary = [];

                foreach ($soal as $s): 
                    $ts = trim($s->tipe_soal);
                    if (empty($ts)) {
                        $ts = (!empty($s->opsi_a) || !empty($s->opsi_b)) ? 'pilihan_ganda' : 'isian';
                    }
                    $jawaban_benar = trim($s->jawaban_benar ?? '');
                    $kunci_summary[$nomor] = [
                        'nomor' => $nomor,
                        'tipe' => $ts,
                        'kunci' => $jawaban_benar,
                        'bobot' => $s->bobot ?? 1
                    ];
            ?>
                <div class="soal-item" id="item_soal_<?= $nomor ?>">
                    <div class="soal-header">
                        <span class="soal-nomor"><?= $nomor ?>.</span>
                        <div class="soal-pertanyaan">
                            <?= $s->pertanyaan ?>

                            <!-- Foto Lampiran Soal Jika Ada -->
                            <?php if (!empty($s->foto)): ?>
                                <img src="<?= base_url('assets/kuis/' . $s->foto) ?>" class="img-soal" alt="Gambar Soal #<?= $nomor ?>">
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- KASUS A: SOAL PILIHAN GANDA (PG) ATAU CEKLIS -->
                    <?php if (in_array($ts, ['pilihan_ganda', 'ceklis', 'mcma', 'multiple_choice'])): ?>
                        <?php 
                            $correct_answers = ($ts === 'ceklis' || $ts === 'mcma') ? array_map('trim', explode(',', $jawaban_benar)) : [$jawaban_benar];
                            
                            // Hitung panjang opsi untuk menentukan layout horizontal/vertikal
                            $opsi_list = [];
                            $max_len = 0;
                            foreach (['a', 'b', 'c', 'd', 'e'] as $o) {
                                $txt = $s->{'opsi_' . $o};
                                if (!empty($txt)) {
                                    $opsi_list[$o] = [
                                        'huruf' => strtoupper($o),
                                        'teks' => $txt,
                                        'foto' => $s->{'opsi_' . $o . '_foto'} ?? ''
                                    ];
                                    if (strlen(strip_tags($txt)) > $max_len) {
                                        $max_len = strlen(strip_tags($txt));
                                    }
                                }
                            }

                            // Tentukan class container opsi (horizontal jika pendek)
                            $container_class = 'opsi-container';
                            if ($max_len <= 15 && count($opsi_list) == 4) {
                                $container_class = 'opsi-grid-horizontal-4';
                            } elseif ($max_len <= 28) {
                                $container_class = 'opsi-grid-horizontal';
                            }
                        ?>

                        <?php if ($ts === 'ceklis' || $ts === 'mcma'): ?>
                            <div class="text-muted fst-italic ms-3 mb-1" style="font-size: 8pt;">*(Pilihan Ganda Kompleks: Jawaban benar dapat lebih dari satu)</div>
                        <?php endif; ?>

                        <div class="<?= $container_class ?>">
                            <?php foreach ($opsi_list as $o => $opt): 
                                $is_correct = in_array($opt['huruf'], $correct_answers);
                            ?>
                                <div class="opsi-row <?= $is_correct ? 'is-kunci-jawaban' : '' ?>">
                                    <span class="opsi-huruf">
                                        <?= ($ts === 'ceklis' || $ts === 'mcma') ? '[ &nbsp; ] ' . $opt['huruf'] . '.' : $opt['huruf'] . '.' ?>
                                    </span>
                                    <span class="opsi-teks">
                                        <?= $opt['teks'] ?>
                                        <?php if (!empty($opt['foto'])): ?>
                                            <br><img src="<?= base_url('assets/kuis/' . $opt['foto']) ?>" style="max-height: 50px; margin-top: 2px;">
                                        <?php endif; ?>
                                        <?php if ($is_correct): ?>
                                            <span class="badge-kunci">(✓ Kunci)</span>
                                        <?php endif; ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        </div>

                    <!-- KASUS B: MENJODOHKAN (MATCHING) -->
                    <?php elseif ($ts === 'matching'): 
                        $mdata = json_decode($s->matching_data, true);
                    ?>
                        <div class="ms-3 mb-1 text-muted fst-italic" style="font-size: 8pt;">*(Jodohkan pernyataan pada kolom kiri dengan pasangan yang tepat pada kolom kanan)</div>
                        <?php if ($mdata && isset($mdata['pairs'])): ?>
                            <table class="table-matching">
                                <thead>
                                    <tr>
                                        <th width="45%">Pernyataan</th>
                                        <th width="15%">Pasangan</th>
                                        <th width="40%">Pilihan Jawaban</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($mdata['pairs'] as $pidx => $p): ?>
                                        <tr>
                                            <td><?= ($pidx + 1) . '. ' . htmlspecialchars($p['left']) ?></td>
                                            <td align="center">
                                                <span class="mode-kunci">[ <?= htmlspecialchars($p['right']) ?> ]</span>
                                                <span class="mode-siswa">[ &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; ]</span>
                                            </td>
                                            <td><?= chr(65 + $pidx) . '. ' . htmlspecialchars($p['right']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endif; ?>

                    <!-- KASUS C: ISIAN SINGKAT / ANGKA -->
                    <?php elseif (in_array($ts, ['isian', 'isian_singkat', 'isian singkat'])): ?>
                        <div class="ms-3 mt-1" style="font-size: 9pt;">
                            <span class="fw-semibold">Jawaban:</span> 
                            <span class="mode-siswa">..........................................................................................</span>
                            <span class="mode-kunci fw-bold text-success" style="display:none; background:#fef08a; padding: 1px 6px; border-radius:3px;">
                                [ <?= htmlspecialchars($jawaban_benar) ?> ]
                            </span>
                        </div>

                    <!-- KASUS D: ESSAI / URAIAN -->
                    <?php elseif (in_array($ts, ['essai', 'essay', 'uraian'])): ?>
                        <div class="mode-siswa ruang-jawaban-esai" title="Ruang jawaban siswa"></div>
                        <div class="kunci-esai-box">
                            <strong>Referensi Kunci / Rubrik:</strong><br>
                            <?= nl2br(htmlspecialchars($jawaban_benar ?: 'Rubrik penilaian sesuai kebijakan guru pengampu.')) ?>
                        </div>

                    <!-- DEFAULT -->
                    <?php else: ?>
                        <div class="ms-3 mt-1" style="font-size: 9pt;">
                            <span class="mode-siswa">Jawaban: ..........................................................................................</span>
                            <span class="mode-kunci fw-bold text-success" style="display:none;">[ <?= htmlspecialchars($jawaban_benar) ?> ]</span>
                        </div>
                    <?php endif; ?>

                </div>
            <?php 
                $nomor++;
                endforeach; 
            ?>
        </div>

        <!-- ============================================================== -->
        <!-- TABEL KUNCI JAWABAN & RUBRIK (KHUSUS MODE KUNCI GURU)          -->
        <!-- ============================================================== -->
        <div class="mode-kunci-section page-break" id="kunciSummarySection" style="display: none; margin-top: 25px;">
            <div class="border-top border-2 border-dark pt-3">
                <h5 class="fw-bold text-dark text-center mb-1" style="font-size: 11pt; text-transform: uppercase;">
                    TABEL REKAPITULASI KUNCI JAWABAN GURU
                </h5>
                <p class="text-center text-muted small mb-3">
                    Mata Pelajaran: <?= htmlspecialchars($info['nama_mapel'] ?? '-') ?> &bull; <?= count($soal) ?> Butir Soal
                </p>

                <!-- Grid Tabel Kunci Jawaban 10 Kolom Berurutan -->
                <table class="table-kunci-summary">
                    <thead>
                        <tr>
                            <?php for ($k = 0; $k < 10; $k++): ?>
                                <th width="5%">No</th>
                                <th width="5%">Kunci</th>
                            <?php endfor; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                            $total_soal = count($soal);
                            $rows = ceil($total_soal / 10);
                            for ($r = 0; $r < $rows; $r++): 
                        ?>
                            <tr>
                                <?php for ($c = 0; $c < 10; $c++): 
                                    $curr_no = ($c * $rows) + $r + 1;
                                    if ($curr_no <= $total_soal && isset($kunci_summary[$curr_no])):
                                        $k_item = $kunci_summary[$curr_no];
                                ?>
                                    <td class="bg-light fw-bold"><?= $curr_no ?></td>
                                    <td class="fw-bold text-primary">
                                        <?= strtoupper(htmlspecialchars(substr($k_item['kunci'], 0, 15))) ?: '-' ?>
                                    </td>
                                <?php else: ?>
                                    <td></td><td></td>
                                <?php endif; endfor; ?>
                            </tr>
                        <?php endfor; ?>
                    </tbody>
                </table>

                <div class="row mt-4 pt-3">
                    <div class="col-8">
                        <small class="text-muted d-block">
                            * Dokumen rahasia ini digunakan sebagai pedoman koreksi naskah ujian kertas pada saat terjadi kendala kelistrikan atau jaringan server LMS.
                        </small>
                    </div>
                    <div class="col-4 text-center">
                        <div class="small text-dark mb-5">Guru Mata Pelajaran,</div>
                        <div class="fw-bold text-dark text-decoration-underline"><?= htmlspecialchars($info['nama_guru'] ?? 'Guru Pengampu') ?></div>
                        <div class="small text-muted">NIP. <?= htmlspecialchars($info['nip_guru'] ?? '-') ?></div>
                    </div>
                </div>
            </div>
        </div>

    </div>


    <!-- ============================================================== -->
    <!-- LEMBAR DOKUMEN 2: LEMBAR JAWABAN SISWA / LJK MINI (1 HALAMAN)  -->
    <!-- ============================================================== -->
    <div class="paper-sheet ljk-sheet" id="ljkContainer">
        <!-- KOP LJK MINI -->
        <table class="kop-table mb-2">
            <tr>
                <td width="60" align="center">
                    <img src="<?= $logo_path ?>" style="width: 50px; height: 50px; object-fit: contain;" alt="Logo">
                </td>
                <td align="center">
                    <div style="font-size: 10pt; font-weight: bold; text-transform: uppercase;">LEMBAR JAWABAN UJIAN TERTULIS (LJK KERTAS)</div>
                    <div style="font-size: 12pt; font-weight: 800; text-transform: uppercase;"><?= !empty($sekolah['sekolah']) ? strtoupper(htmlspecialchars($sekolah['sekolah'])) : 'SMA NEGERI 4 TASIKMALAYA' ?></div>
                    <div style="font-size: 7.5pt; color: #333;"><?= strtoupper(htmlspecialchars($kuis->judul)) ?> &bull; TAHUN AJARAN <?= $tahun_aktif['tahun_ajaran'] ?? (date('Y') . '/' . (date('Y')+1)) ?></div>
                </td>
                <td width="60" align="center">
                    <div style="border: 1px solid #000; padding: 2px 6px; font-size: 8pt; text-align: center;">
                        <span class="d-block" style="font-size: 7pt;">RUANG</span>
                        <strong>.....</strong>
                    </div>
                </td>
            </tr>
        </table>

        <!-- IDENTITAS SISWA PADA LJK -->
        <table class="meta-box mb-3">
            <tr>
                <td width="16%" class="fw-bold bg-light">Nama Peserta</td>
                <td width="44%">: ............................................................................</td>
                <td width="16%" class="fw-bold bg-light">Mata Pelajaran</td>
                <td width="24%">: <?= htmlspecialchars($info['nama_mapel'] ?? '-') ?></td>
            </tr>
            <tr>
                <td class="fw-bold bg-light">Nomor Peserta</td>
                <td>: ............................................................................</td>
                <td class="fw-bold bg-light">Kelas / Rombel</td>
                <td>: <?= htmlspecialchars($info['rombel_nama'] ?? '-') ?></td>
            </tr>
            <tr>
                <td class="fw-bold bg-light">Tanda Tangan</td>
                <td>: ............................................................................</td>
                <td class="fw-bold bg-light">Hari / Tanggal</td>
                <td>: <?= date('d F Y') ?></td>
            </tr>
        </table>

        <div class="petunjuk-box py-1 px-2 mb-2" style="font-size: 7.5pt;">
            <strong>PETUNJUK PENGISIAN:</strong> Hitamkan atau berilah tanda silang (X) pada salah satu lingkaran huruf (A, B, C, D, atau E) yang Anda pilih sebagai jawaban yang benar.
        </div>

        <!-- GRID PILIHAN GANDA (4 KOLOM) -->
        <div class="ljk-grid-container">
            <?php 
                $total_items = max(count($soal), 40);
                $per_col = ceil($total_items / 4);

                for ($col = 0; $col < 4; $col++):
            ?>
                <div class="ljk-col-box">
                    <?php 
                        for ($row = 1; $row <= $per_col; $row++): 
                            $item_num = ($col * $per_col) + $row;
                            if ($item_num <= $total_items):
                    ?>
                        <div class="ljk-row-item">
                            <span class="fw-bold" style="min-width: 22px;"><?= sprintf('%02d', $item_num) ?>.</span>
                            <div>
                                <span class="ljk-bubble">A</span>
                                <span class="ljk-bubble">B</span>
                                <span class="ljk-bubble">C</span>
                                <span class="ljk-bubble">D</span>
                                <span class="ljk-bubble">E</span>
                            </div>
                        </div>
                    <?php endif; endfor; ?>
                </div>
            <?php endfor; ?>
        </div>

        <!-- RUANG SOAL URAIAN / ESSAY DI BAWAH -->
        <div class="mt-3 border border-dark p-2" style="border-radius: 4px;">
            <div class="fw-bold small mb-1" style="font-size: 8pt;">JAWABAN SOAL URAIAN / ESSAI (JIKA ADA):</div>
            <div style="height: 120px; background: repeating-linear-gradient(transparent, transparent 19px, #ccc 20px);"></div>
        </div>

        <!-- KOTAK NILAI DAN PARAF -->
        <div class="row mt-3 g-2">
            <div class="col-8">
                <table class="table table-bordered table-sm text-center mb-0" style="border: 1px solid #000; font-size: 8pt;">
                    <tr class="bg-light fw-bold">
                        <td width="33%">NILAI PILIHAN GANDA</td>
                        <td width="33%">NILAI URAIAN / ESSAI</td>
                        <td width="34%">NILAI AKHIR (TOTAL)</td>
                    </tr>
                    <tr style="height: 35px;">
                        <td></td>
                        <td></td>
                        <td class="fs-5 fw-bold"></td>
                    </tr>
                </table>
            </div>
            <div class="col-4 text-center">
                <table class="table table-bordered table-sm text-center mb-0" style="border: 1px solid #000; font-size: 8pt;">
                    <tr class="bg-light fw-bold">
                        <td>PARAF PENGAWAS / GURU</td>
                    </tr>
                    <tr style="height: 35px;">
                        <td></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>


    <!-- ============================================================== -->
    <!-- INTERACTIVE SCRIPTS: MODE SWITCHING, COLUMN, FONT SIZE         -->
    <!-- ============================================================== -->
    <script>
        let currentMode = '<?= $mode ?>'; // 'siswa', 'kunci', 'ljk'
        let currentCols = '<?= $layout === "1kolom" ? "1" : "2" ?>';
        let currentFontScale = 1.0;

        function setDocumentMode(mode) {
            currentMode = mode;
            const body = document.getElementById('pageBody');
            const btnSiswa = document.getElementById('btnModeSiswa');
            const btnKunci = document.getElementById('btnModeKunci');
            const btnLJK = document.getElementById('btnModeLJK');
            const notice = document.querySelector('.mode-kunci-notice');
            const kunciSummary = document.getElementById('kunciSummarySection');

            // Reset active classes
            btnSiswa.className = 'btn btn-outline-light fw-semibold';
            btnKunci.className = 'btn btn-outline-light fw-semibold';
            btnLJK.className = 'btn btn-outline-light fw-semibold';

            body.classList.remove('mode-siswa', 'mode-kunci', 'mode-ljk');

            if (mode === 'siswa') {
                body.classList.add('mode-siswa');
                btnSiswa.className = 'btn btn-primary active fw-semibold';
                if (notice) notice.style.display = 'none';
                if (kunciSummary) kunciSummary.style.display = 'none';
            } else if (mode === 'kunci') {
                body.classList.add('mode-kunci');
                btnKunci.className = 'btn btn-warning active fw-bold text-dark';
                if (notice) notice.style.display = 'block';
                if (kunciSummary) kunciSummary.style.display = 'block';
            } else if (mode === 'ljk') {
                body.classList.add('mode-ljk');
                btnLJK.className = 'btn btn-info active fw-bold text-dark';
            }
        }

        function setLayoutColumns(cols) {
            currentCols = cols;
            const wrapper = document.getElementById('examColumnsWrapper');
            const btn2Col = document.getElementById('btnLayout2Col');
            const btn1Col = document.getElementById('btnLayout1Col');

            if (!wrapper) return;

            if (cols === '2') {
                wrapper.className = 'exam-columns-2';
                btn2Col.className = 'btn btn-xs btn-outline-light rounded-pill px-2.5 py-1 active';
                btn1Col.className = 'btn btn-xs btn-outline-light rounded-pill px-2.5 py-1 border-0';
            } else {
                wrapper.className = 'exam-columns-1';
                btn1Col.className = 'btn btn-xs btn-outline-light rounded-pill px-2.5 py-1 active';
                btn2Col.className = 'btn btn-xs btn-outline-light rounded-pill px-2.5 py-1 border-0';
            }
        }

        function adjustFontSize(delta) {
            currentFontScale = Math.max(0.8, Math.min(1.4, Math.round((currentFontScale + (delta * 0.1)) * 10) / 10));
            const naskah = document.getElementById('naskahContainer');
            if (naskah) {
                naskah.style.fontSize = (10 * currentFontScale) + 'pt';
            }
        }

        function resetFontSize() {
            currentFontScale = 1.0;
            const naskah = document.getElementById('naskahContainer');
            if (naskah) {
                naskah.style.fontSize = '10pt';
            }
        }

        // Initialize mode based on URL parameter
        document.addEventListener('DOMContentLoaded', function() {
            setDocumentMode(currentMode);
            setLayoutColumns(currentCols);
        });
    </script>
</body>

</html>
