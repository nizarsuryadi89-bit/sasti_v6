<div class="container bg-white p-4 shadow rounded" id="raport-content">
    <div class="mb-4">
        <h3><i class="bi bi-journal-text"></i> LAPORAN PROGRESS SISWA</h3>
        <span class="text-muted">Perbandingan Semester 1 dan Semester 2</span>
    </div>
         
    <div class="mb-4">
        <div class="row mb-3">
            <div class="col-sm-2">
                <?php
                    $foto = isset($siswa['foto']) && $siswa['foto'] ? $siswa['foto'] : 'default.jpg';
                ?>
                <img src="<?= base_url('assets/foto_siswa/' . $foto) ?>" alt="Foto Siswa" class="img-thumbnail" style="width:100px; height:100px; object-fit:cover;">
            </div>
            <div class="col-sm-10">
                <div class="row">
                    <div class="col-sm-3"><strong>Nama Lengkap</strong></div>
                    <div class="col-sm-9"><?= isset($siswa['nama']) ? $siswa['nama'] : (isset($siswa['nama_siswa']) ? $siswa['nama_siswa'] : '-') ?></div>
                </div>
                <div class="row">
                    <div class="col-sm-3"><strong>NISN</strong></div>
                    <div class="col-sm-9">00<?= isset($siswa['nisn']) ? $siswa['nisn'] : '-' ?></div>
                </div>
                <div class="row">
                    <div class="col-sm-3"><strong>NIS</strong></div>
                    <div class="col-sm-9"><?= isset($siswa['nim']) ? $siswa['nim'] : '-' ?></div>
                </div>
                <div class="row">
                    <div class="col-sm-3"><strong>Kelas</strong></div>
                    <div class="col-sm-9"><?= isset($siswa['rombel_nama']) ? $siswa['rombel_nama'] : '-' ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="table-responsive mb-4 d-none d-md-block">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Mata Pelajaran</th>
                    <th>Semester 1</th>
                    <th>Semester 2</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($mapel as $nama => $kode): ?>
                    <?php 
                        $s1 = $kode[0];
                        $s2 = $kode[1];
                        $nilai1 = isset($nilai[$s1]) ? $nilai[$s1] : 0;
                        $nilai2 = isset($nilai[$s2]) ? $nilai[$s2] : 0;
                        if ($nilai2 > $nilai1) {
                            $keterangan = "✅ Peningkatan";
                        } elseif ($nilai2 < $nilai1) {
                            $keterangan = "🔻 Penurunan";
                        } else {
                            $keterangan = "⬅️ Tetap / Stabil";
                        }
                        // Hitung jumlah semester 1
                        if (!isset($jumlah1)) $jumlah1 = 0;
                        $jumlah1 += $nilai1;
                        // Hitung jumlah semester 2
                        if (!isset($jumlah2)) $jumlah2 = 0;
                        $jumlah2 += $nilai2;
                        // Hitung rata-rata
                        $rata1 = $jumlah1 / count($mapel);
                        $rata2 = $jumlah2 / count($mapel);

                         

                    ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $nama ?></td>
                    <td><?= $nilai1 ?></td>
                    <td><?= $nilai2 ?></td>
                    <td><?= $keterangan ?></td>
                </tr>
                <?php
                        
                ?>


                <?php endforeach; ?>
                <tr class="table-primary fw-bold">
                   <td colspan="2" class="text-end">Jumlah</td>
                    <td><?= $jumlah1 ?></td>
                    <td><?= $jumlah2 ?></td>
                    <td>
                        <?php

                            if ($jumlah2 > $jumlah1) echo "✅ Peningkatan";
                            elseif ($jumlah2 < $jumlah1) echo "🔻 Penurunan";
                            else echo "⬅️ Tetap / Stabil";
                       
                        ?>
                    </td>
                </tr>
                <tr class="table-success fw-bold">
                    <td colspan="2" class="text-end">Rata - Rata Semester</td>
                    <td><?= round($rata1) ?></td>
                    <td><?= round($rata2) ?></td>
                    <td>
                        <?php
                        if (isset($rata2) && isset($rata1)) {
                            if ($rata2 > $rata1) echo "✅ Peningkatan";
                            elseif ($rata2 < $rata1) echo "🔻 Penurunan";
                            else echo "⬅️ Tetap / Stabil";
                        }
                        ?>
                    </td>
                </tr>
               <tr>
                <td colspan="5" class="text-center">
                     <?php
                            if ($jumlah2 > $jumlah1) {
                                echo "<h4>Selamat <span style='font-size:1.5em;'>🥳🎉</span></h4> Ananda <strong>{$siswa['nama']}</strong> telah mengalami peningkatan nilai semester 2 dibandingkan semester 1.";
                                echo "<p>Terus tingkatkan prestasimu! <span style='font-size:1.2em;'>👍👏</span></p>";
                            } elseif ($jumlah2 < $jumlah1) {
                                echo "<h4>Sayang <span style='font-size:1.5em;'>😢😔</span></h4> Ananda <strong>{$siswa['nama']}</strong> telah mengalami penurunan nilai semester 2 dibandingkan semester 1.";
                                echo "<p>Perbaiki dan tingkatkan lagi di semester berikutnya. <span style='font-size:1.2em;'>💪</span></p>";
                            } else {
                                echo "<h4>Stabil <span style='font-size:1.5em;'>🙂👌</span></h4> Ananda <strong>{$siswa['nama']}</strong> telah mempertahankan nilai yang stabil antara semester 1 dan semester 2.";
                                echo "<p>Bagus, terus pertahankan! <span style='font-size:1.2em;'>✨</span></p>";
                            }
                        ?>
                </td>
               </tr>
            </tbody>
        </table>
    </div>
    <!-- Versi mobile: Card -->
    <div class="d-block d-md-none">
        <?php $no = 1; foreach ($mapel as $nama => $kode): ?>
            <?php 
                $s1 = $kode[0];
                $s2 = $kode[1];
                $nilai1 = isset($nilai[$s1]) ? $nilai[$s1] : 0;
                $nilai2 = isset($nilai[$s2]) ? $nilai[$s2] : 0;
                if ($nilai2 > $nilai1) {
                    $keterangan = "✅ Peningkatan";
                } elseif ($nilai2 < $nilai1) {
                    $keterangan = "🔻 Penurunan";
                } else {
                    $keterangan = "⬅️ Tetap / Stabil";
                }
                if (!isset($jumlah1_m)) $jumlah1_m = 0;
                if (!isset($jumlah2_m)) $jumlah2_m = 0;
                $jumlah1_m += $nilai1;
                $jumlah2_m += $nilai2;
            ?>
            <div class="card mb-3 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge bg-dark">#<?= $no++ ?></span>
                        <h2 class="badge bg-primary"><?= $nama ?></h2>
                    </div>
                    <div class="mb-2">
                        <span class="badge bg-info">Semester 1: <?= $nilai1 ?></span>
                        <span class="badge bg-success">Semester 2: <?= $nilai2 ?></span>
                    </div>
                    <div>
                        <span><?= $keterangan ?></span>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        <div class="card mb-3 shadow-sm border-primary">
            <div class="card-body">
                <div class="fw-bold mb-2">Jumlah</div>
                <div class="mb-2">
                    <span class="badge bg-info">Semester 1: <?= isset($jumlah1_m) ? $jumlah1_m : 0 ?></span>
                    <span class="badge bg-success">Semester 2: <?= isset($jumlah2_m) ? $jumlah2_m : 0 ?></span>
                </div>
                <div>
                    <?php
                        if ($jumlah2_m > $jumlah1_m) echo "✅ Peningkatan";
                        elseif ($jumlah2_m < $jumlah1_m) echo "🔻 Penurunan";
                        else echo "⬅️ Tetap / Stabil";
                    ?>
                </div>
            </div>
        </div>
        <div class="card mb-3 shadow-sm border-success">
            <div class="card-body">
                <div class="fw-bold mb-2">Rata - Rata Semester</div>
                <div class="mb-2">
                    <span class="badge bg-info">Semester 1: <?= isset($jumlah1_m) ? round($jumlah1_m/count($mapel)) : 0 ?></span>
                    <span class="badge bg-success">Semester 2: <?= isset($jumlah2_m) ? round($jumlah2_m/count($mapel)) : 0 ?></span>
                </div>
                <div>
                    <?php
                        $rata1_m = isset($jumlah1_m) ? $jumlah1_m/count($mapel) : 0;
                        $rata2_m = isset($jumlah2_m) ? $jumlah2_m/count($mapel) : 0;
                        if ($rata2_m > $rata1_m) echo "✅ Peningkatan";
                        elseif ($rata2_m < $rata1_m) echo "🔻 Penurunan";
                        else echo "⬅️ Tetap / Stabil";
                    ?>
                </div>
            </div>
        </div>
        <div class="card mb-3 shadow-sm border-info">
            <div class="card-body text-center">
                <?php
                    $nama_siswa = isset($siswa['nama']) ? $siswa['nama'] : (isset($siswa['nama_siswa']) ? $siswa['nama_siswa'] : '-');
                    if ($jumlah2_m > $jumlah1_m) {
                        echo "<h4>Selamat <span style='font-size:1.5em;'>🥳🎉</span></h4> Ananda <strong>{$nama_siswa}</strong> telah mengalami peningkatan nilai semester 2 dibandingkan semester 1.";
                        echo "<p>Terus tingkatkan prestasimu! <span style='font-size:1.2em;'>👍👏</span></p>";
                    } elseif ($jumlah2_m < $jumlah1_m) {
                        echo "<h4>Sayang <span style='font-size:1.5em;'>😢😔</span></h4> Ananda <strong>{$nama_siswa}</strong> telah mengalami penurunan nilai semester 2 dibandingkan semester 1.";
                        echo "<p>Perbaiki dan tingkatkan lagi di semester berikutnya. <span style='font-size:1.2em;'>💪</span></p>";
                    } else {
                        echo "<h4>Stabil <span style='font-size:1.5em;'>🙂👌</span></h4> Ananda <strong>{$nama_siswa}</strong> telah mempertahankan nilai yang stabil antara semester 1 dan semester 2.";
                        echo "<p>Bagus, terus pertahankan! <span style='font-size:1.2em;'>✨</span></p>";
                    }
                ?>
            </div>
        </div>
    </div>
</div>
