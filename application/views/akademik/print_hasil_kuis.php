<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Hasil Evaluasi & Rekomendasi - <?= htmlspecialchars($kuis->judul) ?></title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            @page {
                size: A4;
                margin: 12mm 15mm 15mm 15mm;
            }

            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
                font-family: 'Times New Roman', Times, serif;
                background: #fff;
            }

            .no-print {
                display: none !important;
            }

            .page-break {
                page-break-before: always;
            }
        }

        body {
            font-size: 10pt;
            color: #000;
            background: #fff;
            font-family: 'Times New Roman', Times, serif;
        }

        .header-box {
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 8px;
            margin-bottom: 18px;
        }

        .school-name {
            font-size: 15pt;
            font-weight: bold;
            margin-bottom: 2px;
            letter-spacing: 0.05em;
        }

        .school-sub {
            font-size: 9pt;
            margin-bottom: 0;
            color: #333;
        }

        .report-title {
            font-size: 13pt;
            font-weight: bold;
            margin-top: 8px;
            text-decoration: underline;
            text-transform: uppercase;
        }

        .table-custom {
            border: 1px solid #000 !important;
            font-size: 9.5pt;
        }

        .table-custom th {
            background: #f0f0f0 !important;
            border: 1px solid #000 !important;
            font-weight: bold;
            text-align: center;
            vertical-align: middle;
            padding: 6px 4px;
        }

        .table-custom td {
            border: 1px solid #000 !important;
            padding: 5px 6px;
            vertical-align: middle;
        }

        .info-table td {
            padding: 2px 0;
            font-size: 9.5pt;
        }

        .section-heading {
            font-weight: bold;
            font-size: 10pt;
            margin-bottom: 6px;
            text-transform: uppercase;
        }

        .footer-sign {
            margin-top: 30px;
            page-break-inside: avoid;
        }
    </style>
</head>

<body onload="window.print()">

    <div class="container-fluid px-3 py-2">
        <!-- Header / Kop Surat -->
        <div class="header-box">
            <h2 class="school-name"><?= !empty($sekolah['sekolah']) ? strtoupper(htmlspecialchars($sekolah['sekolah'])) : 'SMAN 4 TASIKMALAYA' ?></h2>
            <p class="school-sub">
                <?= !empty($sekolah['alamat']) ? htmlspecialchars($sekolah['alamat']) : 'Jl. Letkol RE. Djaelani Kota Tasikmalaya' ?>
                <?= !empty($sekolah['telepon']) ? ' • Telp: ' . htmlspecialchars($sekolah['telepon']) : '' ?>
                <?= !empty($sekolah['email']) ? ' • Email: ' . htmlspecialchars($sekolah['email']) : '' ?>
            </p>
            <h4 class="report-title">LAPORAN HASIL EVALUASI PEMBELAJARAN & REKOMENDASI TINDAK LANJUT</h4>
        </div>

        <!-- Info Kuis & Identitas -->
        <div class="row mb-3">
            <div class="col-7">
                <table class="table table-borderless table-sm info-table mb-0">
                    <tr>
                        <td width="140">Mata Pelajaran</td>
                        <td width="10">:</td>
                        <td class="fw-bold"><?= !empty($info['nama_mapel']) ? htmlspecialchars($info['nama_mapel']) : '-' ?></td>
                    </tr>
                    <tr>
                        <td>Kelas / Rombel</td>
                        <td>:</td>
                        <td class="fw-bold"><?= !empty($info['rombel_nama']) ? htmlspecialchars($info['rombel_nama']) : '-' ?></td>
                    </tr>
                    <tr>
                        <td>Nama Evaluasi / Kuis</td>
                        <td>:</td>
                        <td><?= htmlspecialchars($kuis->judul) ?></td>
                    </tr>
                    <tr>
                        <td>Guru Pengampu</td>
                        <td>:</td>
                        <td><?= !empty($info['nama_guru']) ? htmlspecialchars($info['nama_guru']) : '-' ?></td>
                    </tr>
                </table>
            </div>
            <div class="col-5 text-end">
                <table class="table table-borderless table-sm info-table mb-0">
                    <tr>
                        <td width="130" class="text-start">Kriteria Ketuntasan (KKM)</td>
                        <td width="10">:</td>
                        <td class="fw-bold text-end">75</td>
                    </tr>
                    <tr>
                        <td class="text-start">Jumlah Soal</td>
                        <td>:</td>
                        <td class="text-end"><?= !empty($soal) ? count($soal) : '-' ?> Butir</td>
                    </tr>
                    <tr>
                        <td class="text-start">Tahun Ajaran / Semester</td>
                        <td>:</td>
                        <td class="text-end"><?= htmlspecialchars($tahun_ajaran_aktif ?? '') ?> (<?= htmlspecialchars($semester_aktif ?? '') ?>)</td>
                    </tr>
                    <tr>
                        <td class="text-start">Tanggal Dokumen</td>
                        <td>:</td>
                        <td class="text-end"><?= date('d F Y') ?></td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Perhitungan Statistik -->
        <?php
        $kkm = isset($kuis->kkm) && $kuis->kkm > 0 ? (float)$kuis->kkm : 75;
        $hasil = isset($hasil) && is_array($hasil) ? $hasil : [];
        $hasil_umum = isset($hasil_umum) && is_array($hasil_umum) ? $hasil_umum : [];

        $all_print_participants = [];
        foreach ($hasil as $h) {
            $p = clone $h;
            $p->is_umum = false;
            $p->nama_tampil = $h->nama_siswa;
            $p->identitas_tampil = $h->siswa_nim;
            $all_print_participants[] = $p;
        }
        foreach ($hasil_umum as $hu) {
            $p = new stdClass();
            $p->id = $hu->id ?? 0;
            $p->siswa_nim = $hu->nomor_peserta;
            $p->nama_siswa = $hu->nama_lengkap;
            $p->nama_tampil = $hu->nama_lengkap . ' (Umum)';
            $p->identitas_tampil = $hu->nomor_peserta;
            $p->skor = (float)($hu->skor ?? 0);
            $p->status = $hu->status ?? '';
            $p->waktu_mulai = $hu->waktu_mulai ?? null;
            $p->waktu_selesai = $hu->waktu_selesai ?? null;
            $p->jawaban_json = $hu->jawaban_json ?? '[]';
            $p->is_umum = true;
            $all_print_participants[] = $p;
        }

        $total = count($all_print_participants);
        $skor_list = [];
        $lulus = 0;
        $remidi = 0;

        foreach ($all_print_participants as $h) {
            $skor_val = (float)$h->skor;
            $skor_list[] = $skor_val;
            if ($skor_val >= $kkm) {
                $lulus++;
            } else {
                $remidi++;
            }
        }

        $persen_lulus = $total > 0 ? round(($lulus / $total) * 100, 1) : 0;
        $persen_remidi = $total > 0 ? round(($remidi / $total) * 100, 1) : 0;
        $avg = $total > 0 ? round(array_sum($skor_list) / $total, 1) : 0;
        $max = !empty($skor_list) ? max($skor_list) : 0;
        $min = !empty($skor_list) ? min($skor_list) : 0;
        $daya_serap = $avg;

        if ($persen_lulus < 50) {
            $status_klasikal = 'Belum Tuntas Klasikal (< 50%)';
            $rekomendasi_guru = 'Ketuntasan belajar klasikal belum tercapai (' . $persen_lulus . '% tuntas). Guru wajib melakukan PEMBELAJARAN ULANG SECARA KLASIKAL (Re-teaching) di kelas untuk membedah butir soal yang paling banyak salah sebelum dilakukan tes remedial.';
        } elseif ($persen_lulus < 85) {
            $status_klasikal = 'Ketuntasan Menengah (50% - 84%)';
            $rekomendasi_guru = 'Ketuntasan klasikal belum mencapai target 85%. Guru direkomendasikan membentuk BIMBINGAN KELOMPOK TERARAH bagi ' . $remidi . ' siswa yang belum tuntas dengan memanfaatkan ' . $lulus . ' siswa yang tuntas sebagai TUTOR SEBAYA, lalu memberikan remedial terfokus.';
        } else {
            $status_klasikal = 'Tuntas Klasikal (≥ 85%)';
            $rekomendasi_guru = 'Standar ketuntasan klasikal telah tercapai (' . $persen_lulus . '% tuntas). Pembelajaran dapat DILANJUTKAN KE KOMPETENSI DASAR / MATERI BERIKUTNYA. Siswa tuntas diberikan materi pengayaan (HOTS), dan siswa belum tuntas diberikan remedial mandiri.';
        }

        // Analisis Butir Soal jika $soal tersedia
        $soal_kritis = [];
        if (!empty($soal)) {
            foreach ($soal as $idx => $s) {
                $benar_cnt = 0;
                $total_jwb = 0;
                foreach ($hasil as $h) {
                    $jwb_arr = json_decode((string) ($h->jawaban_json ?? '[]'), true) ?? [];
                    if (!$jwb_arr) continue;

                    // Lewati siswa jika tidak ditugaskan butir soal ini (komposisi/random)
                    $terpilih_siswa = !empty($h->soal_terpilih) ? json_decode($h->soal_terpilih, true) : null;
                    if (is_array($terpilih_siswa) && !empty($terpilih_siswa)) {
                        if (!in_array((int)$s->id, array_map('intval', $terpilih_siswa), true)) {
                            continue;
                        }
                    }

                    $total_jwb++;
                    $u_ans = $jwb_arr[$s->id] ?? null;
                    if ($s->tipe_soal == 'pilihan_ganda') {
                        if (strtoupper(trim((string)$u_ans)) === strtoupper(trim((string)$s->jawaban_benar))) $benar_cnt++;
                    } elseif ($s->tipe_soal == 'ceklis') {
                        if (is_array($u_ans)) {
                            $u_clean = array_map(function($x){ return strtoupper(trim((string)$x)); }, $u_ans);
                            sort($u_clean);
                            $k_clean = array_map('trim', explode(',', strtoupper($s->jawaban_benar)));
                            sort($k_clean);
                            if (implode(',', $u_clean) === implode(',', $k_clean)) $benar_cnt++;
                        }
                    } elseif ($s->tipe_soal == 'isian' || $s->tipe_soal == '') {
                        if (is_string($u_ans) && trim(strtolower($u_ans)) == trim(strtolower($s->jawaban_benar))) {
                            $benar_cnt++;
                        }
                    }
                }
                $pct = $total_jwb > 0 ? round(($benar_cnt / $total_jwb) * 100, 1) : 0;
                $soal_kritis[] = [
                    'no' => $idx + 1,
                    'pertanyaan' => strip_tags($s->pertanyaan),
                    'kunci' => $s->jawaban_benar,
                    'benar' => $benar_cnt,
                    'total' => $total_jwb,
                    'persen' => $pct
                ];
            }
            usort($soal_kritis, function($a, $b) {
                return $a['persen'] <=> $b['persen'];
            });
        }
        ?>

        <!-- Bagian 1: Rekapitulasi Ketuntasan Belajar Klasikal -->
        <div class="mb-3">
            <div class="section-heading">I. Rekapitulasi Ketuntasan Belajar Klasikal</div>
            <table class="table table-bordered table-custom text-center mb-2">
                <thead>
                    <tr>
                        <th rowspan="2" width="90">Jumlah Siswa</th>
                        <th colspan="2">Tuntas Belajar (≥ <?= $kkm ?>)</th>
                        <th colspan="2">Belum Tuntas (< <?= $kkm ?>)</th>
                        <th colspan="3">Statistik Nilai</th>
                        <th rowspan="2">Status Ketuntasan Kelas</th>
                    </tr>
                    <tr>
                        <th>Jumlah</th>
                        <th>Persentase</th>
                        <th>Jumlah</th>
                        <th>Persentase</th>
                        <th>Rata-rata</th>
                        <th>Tertinggi</th>
                        <th>Terendah</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="fw-bold"><?= $total ?> Siswa</td>
                        <td class="fw-bold"><?= $lulus ?></td>
                        <td class="fw-bold"><?= $persen_lulus ?>%</td>
                        <td class="fw-bold"><?= $remidi ?></td>
                        <td class="fw-bold"><?= $persen_remidi ?>%</td>
                        <td class="fw-bold"><?= $avg ?></td>
                        <td class="fw-bold"><?= $max ?></td>
                        <td class="fw-bold"><?= $min ?></td>
                        <td class="fw-bold"><?= $status_klasikal ?></td>
                    </tr>
                </tbody>
            </table>
            <div class="p-2 border bg-light small" style="line-height: 1.5;">
                <strong>Rekomendasi Tindak Lanjut Guru:</strong> <?= $rekomendasi_guru ?>
            </div>
        </div>

        <!-- Bagian 2: Diagnosis Butir Soal Kritis (Top Soal Tersulit) -->
        <?php if (!empty($soal_kritis)): ?>
        <div class="mb-3">
            <div class="section-heading">II. Diagnosis Butir Soal Kritis (Daya Serap Rendah)</div>
            <table class="table table-bordered table-custom mb-0">
                <thead>
                    <tr>
                        <th width="40">No</th>
                        <th width="60">Butir</th>
                        <th>Ringkasan Pertanyaan</th>
                        <th width="70">Kunci</th>
                        <th width="100">Daya Serap</th>
                        <th width="240">Tindak Lanjut Pembelajaran Guru</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $top_kritis_print = array_slice($soal_kritis, 0, 3);
                    foreach ($top_kritis_print as $k_i => $sk): 
                    ?>
                    <tr>
                        <td class="text-center"><?= $k_i + 1 ?></td>
                        <td class="text-center fw-bold">#<?= $sk['no'] ?></td>
                        <td><?= mb_strimwidth($sk['pertanyaan'], 0, 85, '...') ?></td>
                        <td class="text-center fw-bold"><?= htmlspecialchars($sk['kunci']) ?></td>
                        <td class="text-center fw-bold"><?= $sk['persen'] ?>% (<?= $sk['benar'] ?>/<?= $sk['total'] ?>)</td>
                        <td class="small">
                            <?= $sk['persen'] < 50 ? 'Materi kritis: wajib diajarkan & dibedah ulang di kelas.' : 'Perlu penguatan konsep & latihan soal sejenis.' ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>

        <!-- Bagian 3: Daftar Nilai & Rekomendasi Tiap Siswa -->
        <div class="mb-3">
            <div class="section-heading">III. Rincian Capaian Nilai & Rekomendasi Siswa</div>
            <table class="table table-bordered table-custom w-100">
                <thead>
                    <tr>
                        <th width="35">NO</th>
                        <th width="110">NIS / NIM</th>
                        <th>NAMA SISWA</th>
                        <th width="65">SKOR</th>
                        <th width="85">STATUS</th>
                        <th width="260">REKOMENDASI TINDAK LANJUT SISWA</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($all_print_participants)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-3">Tidak ada data pengerjaan kuis.</td>
                        </tr>
                    <?php else:
                        $no = 1;
                        foreach ($all_print_participants as $h): 
                            $is_tuntas = ($h->skor >= $kkm);
                            $is_diskualifikasi = (($h->status ?? '') === 'diskualifikasi');
                            if ($is_diskualifikasi) {
                                $status_label = 'DISKUALIFIKASI';
                                $status_class = 'text-danger fw-bold';
                                $rek_siswa = 'Menghadap guru untuk klarifikasi kendala pengerjaan & tes susulan.';
                            } elseif ($is_tuntas) {
                                $status_label = 'TUNTAS';
                                $status_class = 'text-success fw-bold';
                                $rek_siswa = 'Tuntas KKM: Diberikan modul Pengayaan (HOTS) & ditunjuk Tutor Sebaya.';
                            } elseif ($h->skor >= 60) {
                                $status_label = 'REMIDI';
                                $status_class = 'text-danger fw-bold';
                                $rek_siswa = 'Remedial Mandiri: Pelajari materi butir soal yang salah & ikuti tes remedial.';
                            } else {
                                $status_label = 'REMIDI';
                                $status_class = 'text-danger fw-bold';
                                $rek_siswa = 'Remedial Intensif: Wajib menyimak bimbingan pembelajaran ulang guru & tes ulang.';
                            }
                        ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td class="text-center"><?= $h->siswa_nim ?></td>
                                <td class="fw-bold"><?= strtoupper(htmlspecialchars($h->nama_tampil)) ?></td>
                                <td class="text-center fw-bold"><?= $h->skor ?></td>
                                <td class="text-center <?= $status_class ?>"><?= $status_label ?></td>
                                <td class="small"><?= $rek_siswa ?></td>
                            </tr>
                        <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Footer / Lembar Pengesahan Resmi -->
        <div class="row footer-sign">
            <div class="col-6 text-center">
                <p class="mb-1">Mengetahui,</p>
                <p class="fw-bold mb-5">Kepala Sekolah</p>
                <p class="fw-bold text-decoration-underline mb-0"><?= !empty($sekolah['kepsek']) ? htmlspecialchars($sekolah['kepsek']) : 'Kepala Sekolah' ?></p>
                <small>NIP. <?= !empty($sekolah['nip']) ? htmlspecialchars($sekolah['nip']) : '_________________________' ?></small>
            </div>
            <div class="col-6 text-center">
                <p class="mb-1">Tasikmalaya, <?= date('d F Y') ?></p>
                <p class="fw-bold mb-5">Guru Mata Pelajaran</p>
                <p class="fw-bold text-decoration-underline mb-0"><?= !empty($info['nama_guru']) ? htmlspecialchars($info['nama_guru']) : 'Guru Pengampu' ?></p>
                <small>NIP. <?= !empty($info['nip_guru']) ? htmlspecialchars($info['nip_guru']) : '_________________________' ?></small>
            </div>
        </div>

        <!-- Print Button (Only visible on web) -->
        <div class="no-print mt-4 mb-3 text-center">
            <button class="btn btn-secondary px-4 rounded-pill me-2" onclick="window.close()">Tutup Halaman</button>
            <button class="btn btn-primary px-4 rounded-pill fw-bold" onclick="window.print()">Cetak Dokumen</button>
        </div>
    </div>

</body>

</html>