<html>
<head>
    <style>
        .text-center { text-align: center; }
        .fw-bold { font-weight: bold; }
        .bg-light { background-color: #f8f9fa; }
        table border="1" { border-collapse: collapse; width: 100%; }
        th { background-color: #4f46e5; color: white; padding: 10px; }
        td { padding: 8px; border: 1px solid #dee2e6; }
    </style>
</head>
<body>
    <?php $kkm = isset($info['kkm']) && (int) $info['kkm'] >= 0 ? (int) $info['kkm'] : 75; ?>
    <h3>REKAP NILAI SISWA - SASTI v5</h3>
    <table>
        <tr><td>Mata Pelajaran</td><td>: <?= $info['mapel'] ?></td></tr>
        <tr><td>Kelas</td><td>: <?= $info['rombel'] ?></td></tr>
        <tr><td>Guru Pengampu</td><td>: <?= $info['nama_guru'] ?></td></tr>
        <tr><td>Materi/Topik</td><td>: <?= $info['topik_rekap'] ?: '-' ?></td></tr>
        <tr><td>KKM</td><td>: <?= $kkm ?></td></tr>
        <tr><td>Tanggal Export</td><td>: <?= date('d/m/Y H:i') ?></td></tr>
    </table>
    <br>
    <table border="1">
        <thead>
            <tr>
                <th rowspan="2">No</th>
                <th rowspan="2">NISN/NIM</th>
                <th rowspan="2">Nama Lengkap</th>
                <th colspan="4">Kategori Tugas</th>
                <th colspan="2">Ulangan Harian</th>
                <th colspan="2">Ujian</th>
                <th rowspan="2">Sikap</th>
                <th rowspan="2">Harian</th>
                <th rowspan="2">R. UTS</th>
                <th rowspan="2">Nilai Akhir</th>
                <th rowspan="2">Deskripsi / Capaian Pembelajaran</th>
            </tr>
            <tr>
                <th>T1</th><th>T2</th><th>T3</th><th>T4</th>
                <th>UH1</th><th>UH2</th>
                <th>UTS</th><th>UAS</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            $active_cols = isset($_GET['cols']) ? explode(',', $_GET['cols']) : ['tugas1','tugas2','tugas3','tugas4','uh1','uh2'];
            
            $bobot_tugas  = isset($info['bobot_tugas'])  && $info['bobot_tugas']  > 0 ? (int)$info['bobot_tugas']  : 30;
            $bobot_uh     = isset($info['bobot_uh'])     && $info['bobot_uh']     > 0 ? (int)$info['bobot_uh']     : 30;
            $bobot_ujian  = isset($info['bobot_ujian'])  && $info['bobot_ujian']  > 0 ? (int)$info['bobot_ujian']  : 40;
            $bobot_sikap  = isset($info['bobot_sikap']) ? (int)$info['bobot_sikap'] : 0;
            $jumlah_tugas = isset($info['jumlah_tugas']) && $info['jumlah_tugas'] > 0 ? (int)$info['jumlah_tugas'] : 4;
            $jumlah_uh    = isset($info['jumlah_uh'])    && $info['jumlah_uh']    > 0 ? (int)$info['jumlah_uh']    : 2;

            foreach($siswa as $s): 
                $t1 = (float)(isset($s['tugas1']) ? $s['tugas1'] : 0);
                $t2 = (float)(isset($s['tugas2']) ? $s['tugas2'] : 0);
                $t3 = (float)(isset($s['tugas3']) ? $s['tugas3'] : 0);
                $t4 = (float)(isset($s['tugas4']) ? $s['tugas4'] : 0);
                $uh1 = (float)(isset($s['uh1']) ? $s['uh1'] : 0);
                $uh2 = (float)(isset($s['uh2']) ? $s['uh2'] : 0);
                $uts = (float)(isset($s['uts']) ? $s['uts'] : 0);
                $uas = (float)(isset($s['uas']) ? $s['uas'] : 0);
                $sikap = (float)(isset($s['sikap']) ? $s['sikap'] : 0);

                // Filter rata-rata Tugas
                $v_tugas = [];
                for ($ti = 1; $ti <= $jumlah_tugas; $ti++) {
                    $key = 'tugas'.$ti;
                    if(in_array($key, $active_cols)) {
                        $v_tugas[] = (float)(isset($s[$key]) ? $s[$key] : 0);
                    }
                }
                $avg_tugas = count($v_tugas) > 0 ? array_sum($v_tugas) / count($v_tugas) : 0;

                // Filter rata-rata UH
                $v_uh = [];
                for ($ui = 1; $ui <= $jumlah_uh; $ui++) {
                    $key = 'uh'.$ui;
                    if(in_array($key, $active_cols)) {
                        $v_uh[] = (float)(isset($s[$key]) ? $s[$key] : 0);
                    }
                }
                $avg_uh = count($v_uh) > 0 ? array_sum($v_uh) / count($v_uh) : 0;

                $avg_ujian = ($uts + $uas) / 2;
                $avg_harian = ($avg_tugas + $avg_uh) / 2;
                
                $na = ($avg_tugas * $bobot_tugas + $avg_uh * $bobot_uh + $avg_ujian * $bobot_ujian + $sikap * $bobot_sikap) / 100;
                $nr_uts = round(($avg_tugas * $bobot_tugas + $avg_uh * $bobot_uh + $uts * $bobot_ujian + $sikap * $bobot_sikap) / 100);
                
                $topik = $info['topik_rekap'] ? ' pada materi ' . $info['topik_rekap'] : ' pada pembelajaran terkait';
                $desc_source = isset($_GET['source']) ? $_GET['source'] : 'uts';
                $score_for_desc = ($desc_source == 'uts') ? $nr_uts : $na;

                $deskripsi = "";
                if ($score_for_desc >= max(85, $kkm)) {
                    $deskripsi = "Sangat Baik secara keseluruhan, utamanya dalam menguasai" . $topik . ".";
                } elseif ($score_for_desc >= $kkm) {
                    $deskripsi = "Menunjukkan pemahaman yang Baik secara umum, tetapi masih memerlukan sedikit ketelitian" . $topik . ".";
                } elseif ($score_for_desc > 0) {
                    $deskripsi = "Perlu bimbingan dan pendampingan khusus (Remedial)" . $topik . ".";
                } else {
                    $deskripsi = "-";
                }
            ?>
            <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td>'<?= $s['nim'] ?></td>
                <td><?= htmlspecialchars($s['nama']) ?></td>
                <td class="text-center"><?= $t1 > 0 ? $t1 : '' ?></td>
                <td class="text-center"><?= $t2 > 0 ? $t2 : '' ?></td>
                <td class="text-center"><?= $t3 > 0 ? $t3 : '' ?></td>
                <td class="text-center"><?= $t4 > 0 ? $t4 : '' ?></td>
                <td class="text-center"><?= $uh1 > 0 ? $uh1 : '' ?></td>
                <td class="text-center"><?= $uh2 > 0 ? $uh2 : '' ?></td>
                <td class="text-center"><?= $uts > 0 ? $uts : '' ?></td>
                <td class="text-center"><?= $uas > 0 ? $uas : '' ?></td>
                <td class="text-center"><?= $sikap > 0 ? $sikap : '' ?></td>
                <td class="text-center"><?= ($avg_harian > 0) ? number_format($avg_harian, 1, ',', '') : '-' ?></td>
                <td class="text-center"><?= ($nr_uts > 0) ? $nr_uts : '-' ?></td>
                <td class="text-center fw-bold"><?= ($na > 0) ? number_format($na, 1, ',', '') : '-' ?></td>
                <td><?= $deskripsi ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
