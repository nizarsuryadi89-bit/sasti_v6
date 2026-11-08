<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Kartu Soal -
        <?= $info['nama_mapel']?>
    </title>
    <style>
        @page {
            size: A4;
            margin: 1cm;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11pt;
            line-height: 1.3;
        }

        .header-title {
            text-align: center;
            font-weight: bold;
            font-size: 14pt;
            margin-bottom: 20px;
            text-transform: uppercase;
            border-bottom: 2px solid black;
            padding-bottom: 10px;
        }

        .meta-table {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }

        .meta-table td {
            padding: 3px 5px;
            vertical-align: top;
        }

        .meta-table .label {
            width: 150px;
        }

        .meta-table .colon {
            width: 10px;
        }

        .kartu-container {
            border: 2px solid black;
            margin-bottom: 40px;
            page-break-inside: avoid;
        }

        .main-table {
            width: 100%;
            border-collapse: collapse;
        }

        .main-table th,
        .main-table td {
            border: 1px solid black;
            padding: 8px;
            vertical-align: top;
        }

        .sidebar-title {
            font-weight: bold;
            background: #f0f0f0;
            width: 25%;
        }

        .content-area {
            width: 75%;
        }

        .question-box {
            margin-bottom: 15px;
            font-weight: bold;
        }

        .options-list {
            list-style: none;
            padding-left: 0;
        }

        .options-list li {
            margin-bottom: 5px;
            display: flex;
        }

        .options-list .letter {
            width: 25px;
            font-weight: bold;
        }

        .footer-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: -1px;
        }

        .footer-table th,
        .footer-table td {
            border: 1px solid black;
            padding: 4px;
            text-align: center;
            font-size: 9pt;
        }

        .footer-table th {
            background: #f0f0f0;
        }

        .img-soal {
            max-width: 300px;
            max-height: 200px;
            display: block;
            margin: 10px 0;
            border: 1px solid #ccc;
        }

        .content-area img {
            max-width: 100%;
            height: auto;
        }

        @media print {
            .no-print {
                display: none;
            }

            .page-break {
                page-break-after: always;
            }
        }
    </style>
</head>

<body onload="window.print()">
    <div class="header-title">
        KARTU SOAL BENTUK PILIHAN GANDA<br>
        UJIAN SEKOLAH / EVALUASI AKADEMIK
    </div>

    <table class="meta-table">
        <tr>
            <td class="label">Nama Sekolah</td>
            <td class="colon">:</td>
            <td>
                <?= $sekolah['sekolah']?>
            </td>
            <td class="label">Penyusun</td>
            <td class="colon">:</td>
            <td>
                <?= $info['nama_guru']?>
            </td>
        </tr>
        <tr>
            <td class="label">Mata Pelajaran</td>
            <td class="colon">:</td>
            <td>
                <?= $info['nama_mapel']?>
            </td>
            <!-- <td class="label">Program</td><td class="colon">:</td><td><?= $info['rombel_nama']?></td> -->
        </tr>
        <tr>
            <td class="label">Bahan Kelas/Smt</td>
            <td class="colon">:</td>
            <td>
                <?= $info['kelas']?> /
                <?= date('m') > 6 ? '1' : '2'?>
            </td>
            <td class="label">Tahun Pelajaran</td>
            <td class="colon">:</td>
            <td><?= $tahun_aktif['tahun_ajaran'] ?></td>
        </tr>
    </table>

    <?php foreach ($soal as $index => $s):
    // Logic Analisis Sederhana
    $total_mencoba = count($hasil);
    $benar_count = 0;
    $distribusi = ['A' => 0, 'B' => 0, 'C' => 0, 'D' => 0, 'E' => 0];

    foreach ($hasil as $h) {
        $jawaban_user = json_decode($h->jawaban_json, true);
        $ans = $jawaban_user[$s->id] ?? '';
        
        if (is_array($ans)) {
            foreach ($ans as $a) {
                if ($a == $s->jawaban_benar) $benar_count++;
                if (isset($distribusi[strtoupper($a)])) $distribusi[strtoupper($a)]++;
            }
        } else {
            if ($ans == $s->jawaban_benar) $benar_count++;
            if (isset($distribusi[strtoupper($ans)])) $distribusi[strtoupper($ans)]++;
        }
    }

    $tk = ($total_mencoba > 0) ? ($benar_count / $total_mencoba) : 0;
    $tk_label = $tk > 0.7 ? 'Mudah' : ($tk > 0.3 ? 'Sedang' : 'Sukar');
?>
    <div class="kartu-container">
        <table class="main-table">
            <tr>
                <td class="sidebar-title">Capaian Pembelajaran</td>
                <td style="width: 15%;">Nomor Soal</td>
                <td style="width: 15%;">Kunci Jawaban</td>
                <td>Buku Sumber</td>
            </tr>
            <tr>
                <td rowspan="2" style="font-size: 10pt;">
                    <?= $s->kd ?? '-'?>
                </td>
                <td style="text-align: center; font-weight: bold; font-size: 14pt;">
                    <?= $index + 1?>
                </td>
                <td style="text-align: center; font-weight: bold; font-size: 14pt;">
                    <?= $s->jawaban_benar?>
                </td>
                <td style="font-size: 10pt;">
                    <?= $s->buku_sumber ?? 'Buku Paket Guru'?>
                </td>
            </tr>
            <tr>
                <td colspan="3" rowspan="4" class="content-area">
                    <div class="question-box">
                        <?= $s->pertanyaan ?>
                    </div>

                    <?php if ($s->foto): ?>
                    <img src="<?= base_url('assets/kuis/' . $s->foto)?>" class="img-soal">
                    <?php
    endif; ?>

                    <?php if ($s->tipe_soal == 'pilihan_ganda' || $s->tipe_soal == 'ceklis'): ?>
                    <ul class="options-list">
                        <?php foreach (['a', 'b', 'c', 'd', 'e'] as $o):
            if (!$s->{ 'opsi_' . $o})
                continue; ?>
                        <li>
                            <span class="letter">
                                <?= strtoupper($o)?>.
                            </span>
                            <span>
                                <?= $s->{ 'opsi_' . $o} ?>
                            </span>
                        </li>
                        <?php
        endforeach; ?>
                    </ul>
                    <?php
    endif; ?>
                </td>
            </tr>
            <tr>
                <td class="sidebar-title">Materi Soal</td>
            </tr>
            <tr>
                <td style="min-height: 50px;">
                    <?= $s->materi ?? '-'?>
                </td>
            </tr>
            <tr>
                <td class="sidebar-title"> Tujuan Pembelajaran</td>
            </tr>
            <tr>
                <td style="min-height: 80px; font-size: 10pt;">
                    <?= $s->indikator ?? '-'?>
                </td>
            </tr>
        </table>

        <table class="footer-table">
            <tr>
                <th rowspan="2" style="width: 5%;">No</th>
                <th rowspan="2" style="width: 15%;">Digunakan Untuk</th>
                <th rowspan="2" style="width: 15%;">Tanggal</th>
                <th rowspan="2" style="width: 10%;">Jumlah Siswa</th>
                <th rowspan="2" style="width: 10%;">Tingkat Kesukaran</th>
                <th rowspan="2" style="width: 10%;">Daya Pembeda</th>
                <th colspan="5">Proporsi Jawaban</th>
                <th rowspan="2">KETERANGAN</th>
            </tr>
            <tr>
                <th>A</th>
                <th>B</th>
                <th>C</th>
                <th>D</th>
                <th>E</th>
            </tr>
            <tr>
                <td>
                    <?= $index + 1?>
                </td>
                <td>Evaluasi</td>
                <td>
                    <?= date('d/m/Y')?>
                </td>
                <td>
                    <?= $total_mencoba?>
                </td>
                <td>
                    <?= $tk_label?>
                </td>
                <td>-</td>
                <td>
                    <?= $distribusi['A']?>
                </td>
                <td>
                    <?= $distribusi['B']?>
                </td>
                <td>
                    <?= $distribusi['C']?>
                </td>
                <td>
                    <?= $distribusi['D']?>
                </td>
                <td>
                    <?= $distribusi['E']?>
                </td>
                <td>Otomatis by System</td>
            </tr>
        </table>
    </div>
    <?php if (($index + 1) % 2 == 0): ?>
    <div class="page-break"></div>
    <?php
    endif; ?>
    <?php
endforeach; ?>

</body>

</html>