<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Nilai -
        <?= $info['mapel']?>
        <?= $info['rombel']?>
    </title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            @page {
                size: A4;
                margin: 10mm;
            }

            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
                font-family: 'Times New Roman', Times, serif;
            }

            .no-print {
                display: none !important;
            }
        }

        body {
            font-size: 12pt;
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
            padding: 4px;
            font-size: 11pt;
            border: 1px solid #000 !important;
            vertical-align: middle;
        }

        .text-center {
            text-align: center;
        }

        .fw-bold {
            font-weight: bold;
        }
    </style>
</head>

<body onload="window.print()">

    <div class="container-fluid">
        <div class="header-title">
            <h4>DAFTAR NILAI SISWA</h4>
            <h5>SMAN 4 TASIKMALAYA</h5>
            <small>Tahun Pelajaran
                <?= date('Y') - 1?>/
                <?= date('Y')?>
            </small>
        </div>

        <table class="table table-borderless table-sm mb-3">
            <tr>
                <td width="15%">Mata Pelajaran</td>
                <td width="2%">:</td>
                <td width="40%">
                    <?= $info['mapel']?>
                </td>
                <td width="15%">Kelas</td>
                <td width="2%">:</td>
                <td width="26%">
                    <?= $info['rombel']?>
                </td>
            </tr>
            <tr>
                <td>Guru Pengampu</td>
                <td>:</td>
                <td>
                    <?= $info['nama_guru']?>
                </td>
                <td>Semester</td>
                <td>:</td>
                <td>Genap</td>
            </tr>
        </table>

        <table class="table table-bordered table-compact w-100">
            <thead>
                <tr class="text-center bg-light">
                    <th rowspan="2" width="5%">No</th>
                    <th rowspan="2" width="25%">Nama Siswa</th>
                    <th rowspan="2" width="5%">L/P</th>
                    <th colspan="4">Tugas (30%)</th>
                    <th colspan="2">UH (30%)</th>
                    <th rowspan="2" width="7%">UTS</th>
                    <th rowspan="2" width="7%">UAS</th>
                    <th rowspan="2" width="8%">Harian</th>
                    <th rowspan="2" width="8%">R. UTS</th>
                    <th rowspan="2" width="8%">Akhir</th>
                </tr>
                <tr class="text-center bg-light">
                    <th>1</th>
                    <th>2</th>
                    <th>3</th>
                    <th>4</th>
                    <th>1</th>
                    <th>2</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1;
foreach ($siswa as $s): ?>
                <tr>
                    <td class="text-center">
                        <?= $no++?>
                    </td>
                    <td>
                        <?= $s['nama']?>
                    </td>
                    <td class="text-center">
                        <?= $s['jk']?>
                    </td>

                    <td class="text-center">
                        <?= $s['tugas1'] != 0 ? $s['tugas1'] : ''?>
                    </td>
                    <td class="text-center">
                        <?= $s['tugas2'] != 0 ? $s['tugas2'] : ''?>
                    </td>
                    <td class="text-center">
                        <?= $s['tugas3'] != 0 ? $s['tugas3'] : ''?>
                    </td>
                    <td class="text-center">
                        <?= $s['tugas4'] != 0 ? $s['tugas4'] : ''?>
                    </td>

                    <td class="text-center">
                        <?= $s['uh1'] != 0 ? $s['uh1'] : ''?>
                    </td>
                    <td class="text-center">
                        <?= $s['uh2'] != 0 ? $s['uh2'] : ''?>
                    </td>

                    <td class="text-center">
                        <?= $s['uts'] != 0 ? $s['uts'] : ''?>
                    </td>
                    <td class="text-center">
                        <?= $s['uas'] != 0 ? $s['uas'] : ''?>
                    </td>

                    <td class="text-center">
                        <?php 
                            $active_cols = isset($_GET['cols']) ? explode(',', $_GET['cols']) : ['tugas1','tugas2','tugas3','tugas4','uh1','uh2'];
                            
                            $bobot_tugas  = isset($info['bobot_tugas'])  && $info['bobot_tugas']  > 0 ? (int)$info['bobot_tugas']  : 30;
                            $bobot_uh     = isset($info['bobot_uh'])     && $info['bobot_uh']     > 0 ? (int)$info['bobot_uh']     : 30;
                            $bobot_ujian  = isset($info['bobot_ujian'])  && $info['bobot_ujian']  > 0 ? (int)$info['bobot_ujian']  : 40;
                            $bobot_sikap  = isset($info['bobot_sikap']) ? (int)$info['bobot_sikap'] : 0;
                            $jumlah_tugas = isset($info['jumlah_tugas']) && $info['jumlah_tugas'] > 0 ? (int)$info['jumlah_tugas'] : 4;
                            $jumlah_uh    = isset($info['jumlah_uh'])    && $info['jumlah_uh']    > 0 ? (int)$info['jumlah_uh']    : 2;

                            $v_tugas = [];
                            for ($ti = 1; $ti <= $jumlah_tugas; $ti++) {
                                $key = 'tugas'.$ti;
                                if(in_array($key, $active_cols)) {
                                    $v_tugas[] = (float)(isset($s[$key]) ? $s[$key] : 0);
                                }
                            }
                            $avg_tugas = count($v_tugas) > 0 ? array_sum($v_tugas) / count($v_tugas) : 0;

                            $v_uh = [];
                            for ($ui = 1; $ui <= $jumlah_uh; $ui++) {
                                $key = 'uh'.$ui;
                                if(in_array($key, $active_cols)) {
                                    $v_uh[] = (float)(isset($s[$key]) ? $s[$key] : 0);
                                }
                            }
                            $avg_uh = count($v_uh) > 0 ? array_sum($v_uh) / count($v_uh) : 0;
                            
                            $uts = isset($s['uts']) ? (float)$s['uts'] : 0;
                            $uas = isset($s['uas']) ? (float)$s['uas'] : 0;
                            $sikap = isset($s['sikap']) ? (float)$s['sikap'] : 0;
                            $avg_ujian = ($uts + $uas) / 2;

                            $avg_harian = ($avg_tugas + $avg_uh) / 2;
                            $na = ($avg_tugas * $bobot_tugas + $avg_uh * $bobot_uh + $avg_ujian * $bobot_ujian + $sikap * $bobot_sikap) / 100;
                            $nr_uts = round(($avg_tugas * $bobot_tugas + $avg_uh * $bobot_uh + $uts * $bobot_ujian + $sikap * $bobot_sikap) / 100);

                            echo ($avg_harian > 0) ? number_format($avg_harian, 1, ',', '') : '-';
                         ?>
                    </td>
                    <td class="text-center">
                        <?php 
                            echo ($nr_uts > 0) ? number_format($nr_uts, 0, ',', '') : '-';
                         ?>
                    </td>
                    <td class="text-center fw-bold">
                        <?php
                            echo ($na > 0) ? number_format($na, 1, ',', '') : '-';
                        ?>
                    </td>
                </tr>
                <?php
endforeach; ?>
            </tbody>
        </table>

        <div class="row mt-5">
            <div class="col-8"></div>
            <div class="col-4 text-center">
                <p>Tasikmalaya,
                    <?= date('d F Y')?><br>Guru Mata Pelajaran,
                </p>
                <br><br><br>
                <p class="fw-bold text-decoration-underline">
                    <?= $info['nama_guru']?>
                </p>
            </div>
        </div>
    </div>

</body>

</html>