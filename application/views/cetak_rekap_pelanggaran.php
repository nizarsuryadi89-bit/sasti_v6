<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Cetak Rekap Pelanggaran</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 14px;
            color: #000;
            background: #fff;
            margin: 20px;
        }

        .header-kop {
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
            text-align: center;
        }

        .header-kop h2 {
            margin: 0;
            font-size: 20px;
            font-weight: bold;
        }

        .header-kop p {
            margin: 5px 0 0;
            font-size: 14px;
        }

        .title {
            text-align: center;
            margin-bottom: 20px;
        }

        .title h3 {
            margin: 0;
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            margin-bottom: 20px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
        }

        th {
            background-color: #f0f0f0;
            font-weight: bold;
        }

        .text-start {
            text-align: left;
        }

        .info-table {
            margin-bottom: 15px;
            width: 100%;
        }

        .info-table td {
            border: none;
            padding: 3px 0;
            text-align: left;
            vertical-align: top;
        }

        .signature {
            margin-top: 40px;
            text-align: right;
        }

        .signature p {
            margin: 0 0 70px;
        }

        @media print {
            .no-print {
                display: none;
            }

            body {
                margin: 0;
            }
        }
    </style>
</head>

<body onload="window.print()">
    <div class="no-print" style="margin-bottom: 20px; text-align: center;">
        <button onclick="window.print()" style="padding: 8px 16px; cursor: pointer;">Cetak Halaman</button>
        <button onclick="window.close()" style="padding: 8px 16px; cursor: pointer;">Tutup</button>
    </div>

    <div class="header-kop">
        <h2>LAPORAN REKAPITULASI POIN PELANGGARAN SISWA</h2>
        <p>Bagian Kesiswaan</p>
    </div>

    <table class="info-table" style="width: auto;">
        <tr>
            <td style="width: 120px;"><b>Tahun / Periode</b></td>
            <td style="width: 10px;">:</td>
            <td>
                <?= $tanggal ? html_escape($tanggal) : 'Semua Periode' ?>
            </td>
        </tr>
        <tr>
            <td><b>Kasus Terjadi</b></td>
            <td>:</td>
            <td>
                <?php
                if (!empty($min_tgl) && !empty($max_tgl)) {
                    if ($min_tgl == $max_tgl) {
                        echo date('d M Y', strtotime($min_tgl));
                    } else {
                        echo date('d M Y', strtotime($min_tgl)) . ' s/d ' . date('d M Y', strtotime($max_tgl));
                    }
                } else {
                    echo 'Belum ada kasus pada rentang ini';
                }
                ?>
            </td>
        </tr>
        <tr>
            <td><b>Kelas</b></td>
            <td>:</td>
            <td><?= $kelas ? (isset($rekap[0]) ? html_escape($rekap[0]->rombel_nama) : $kelas) : 'Semua Kelas' ?></td>
        </tr>
    </table>

    <?php
    // Hitung nilai maksimum untuk grafik
    $max_jumlah = 0;
    if (!empty($top_types)) {
        foreach ($top_types as $top) {
            if ($top->jumlah > $max_jumlah)
                $max_jumlah = $top->jumlah;
        }
    }
    ?>

    <?php if (!empty($top_types)): ?>
        <div style="margin-bottom: 40px; page-break-inside: avoid;">
            <h3 style="font-size: 16px; margin-bottom: 15px; border-bottom: 1px solid #ddd; padding-bottom: 5px;">GRAFIK
                PELANGGARAN TERBANYAK</h3>
            <table style="width: 100%; border: none; margin: 0;">
                <?php foreach ($top_types as $top):
                    $percentage = $max_jumlah > 0 ? ($top->jumlah / $max_jumlah) * 85 : 0; // Maksimal 85% lebar tabel
                    ?>
                    <tr>
                        <td style="width: 45%; text-align: right; border: none; padding: 6px 15px 6px 0; font-size: 13px;">
                            <?= html_escape($top->pelanggaran_nama) ?>
                        </td>
                        <td style="width: 55%; border: none; padding: 6px 0; text-align: left;">
                            <div style="display: flex; align-items: center; width: 100%;">
                                <div
                                    style="background-color: #ef4444; height: 18px; border-radius: 4px; width: <?= $percentage ?>%; min-width: 3px; -webkit-print-color-adjust: exact; print-color-adjust: exact;">
                                </div>
                                <span style="margin-left: 8px; font-size: 13px; font-weight: bold;"><?= $top->jumlah ?></span>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    <?php endif; ?>

    <h3 style="font-size: 16px; margin-bottom: 10px; border-bottom: 1px solid #ddd; padding-bottom: 5px;">DAFTAR POIN
        SISWA</h3>
    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 30%;" class="text-start">Nama Siswa</th>
                <th style="width: 15%;">NIS / NIM</th>
                <th style="width: 15%;">Kelas</th>
                <th style="width: 15%;">Total Poin</th>
                <th style="width: 20%;">Status / Predikat</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($rekap)): ?>
                <?php $no = 1;
                foreach ($rekap as $row): ?>
                    <?php
                    $predikat = '';
                    if ($row->total_point <= 14)
                        $predikat = 'Teguran';
                    elseif ($row->total_point <= 24)
                        $predikat = 'Penugasan';
                    elseif ($row->total_point <= 50)
                        $predikat = 'SP 1';
                    elseif ($row->total_point <= 100)
                        $predikat = 'SP 2';
                    elseif ($row->total_point <= 150)
                        $predikat = 'SP 3';
                    else
                        $predikat = 'OUT';
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td class="text-start"><?= html_escape($row->nama) ?></td>
                        <td><?= html_escape($row->nim) ?></td>
                        <td><?= html_escape($row->rombel_nama) ?></td>
                        <td><b><?= $row->total_point ?></b></td>
                        <td><?= $predikat ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">Tidak ada data pelanggaran pada periode ini.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="signature" style="float: right; width: 300px; text-align: center;">
        <p>Tasikmalaya, <?= date('d M Y') ?><br>Mengetahui,<br>Waka Kesiswaan</p>
        <p style="margin-bottom: 5px;"><b><u>NANDANG, S.Pd.</u></b></p>
        <p style="margin-top: 0;">NIP. 196801051991031012</p>
    </div>
    <div style="clear: both;"></div>
</body>

</html>