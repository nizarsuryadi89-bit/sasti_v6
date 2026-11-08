<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Raport SIAGA PATAS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            font-size: 12px;
        }

        .logo-header {
            height: 70px;
        }

        .kop-sekolah {
            font-size: 12px;
            text-align: center;
            line-height: 1.4;
        }

        .ttd-space {
            height: 60px;
        }

        .ttd {
            text-align: center;
            font-size: 12px;
        }

        @media print {
            .no-print {
                display: none;
            }

            .page-break {
                page-break-after: always;
                border: none;
                margin: 0;
            }

            body {
                margin: 0;
            }
        }
    </style>
</head>

<body>
    <div class="container mt-4 mb-5">

        <?php foreach ($datasiswa as $d): ?>
            <?php
            // Hanya tampilkan jika ada pelanggaran atau reward
            $has_pelanggaran = isset($d['pelanggaran_siswa']) && count($d['pelanggaran_siswa']) > 0;
            $has_reward = isset($d['reward_siswa']) && count($d['reward_siswa']) > 0;

            // Skip jika tidak ada pelanggaran dan tidak ada reward
            if (!$has_pelanggaran && !$has_reward) {
                continue;
            }
            ?>
            <!-- KOP SEKOLAH -->
            <div class="text-center border-bottom pb-2 mb-3">
                <img src="<?= site_url('assets/logo_patas.png') ?>" class="logo-header mb-2">
                <div class="kop-sekolah">
                    <strong>PEMERINTAH PROVINSI JAWA BARAT</strong><br>
                    DINAS PENDIDIKAN CABANG DINAS WILAYAH XII<br>
                    <strong>SMA NEGERI 4 TASIKMALAYA</strong><br>
                    Jl. Letkol R.E. Djaelani, Cilembang - Tasikmalaya <br>
                    Website: sman4tsm.sch.id | Email: info@sman4-tsm.sch.id
                </div>
                <br>
                <h6 class="fw-bold mt-2">📘 RAPORT SIAGA PATAS - TAHUN <?= isset($tahun) ? $tahun : date('Y') ?></h6>
            </div>

            <!-- DATA SISWA -->
            <div class="mb-3">
                <table class="table table-sm borderless">
                    <tr>
                        <td rowspan="4">
                            <?php
                            $foto = !empty($d['siswa']->foto) && file_exists(FCPATH . 'assets/foto_siswa/' . $d['siswa']->foto)
                                ? base_url('assets/foto_siswa/' . $d['siswa']->foto)
                                : base_url('assets/foto_siswa/default.jpg');
                            ?>

                            <img width="100px" src="<?= $foto ?>" class="img img-responsive img-thumbnail">

                        </td>
                        <td width="25%"><strong>Nama Lengkap</strong></td>
                        <td>:</td>
                        <td> <?= $d['siswa']->nama ?></td>
                    </tr>
                    <tr>
                        <td><strong>NIM | NISN</strong></td>
                        <td>:</td>
                        <td><?= $d['siswa']->nim ?> | 00<?= $d['siswa']->nisn ?></td>
                    </tr>

                    <tr>
                        <td><strong>Kelas</strong></td>
                        <td>:</td>
                        <td><?= $d['siswa']->rombel_nama ?></td>
                    </tr>
                    <tr>
                        <td><strong>Wali Kelas <br> BP/BK</strong></td>
                        <td>:<br>:</td>
                        <td> <?= $d['walikelas']['guru_namalengkap'] ?? '-' ?> <br>
                            <?= !empty($d['bp']) && isset($d['bp']['guru_namalengkap']) ? $d['bp']['guru_namalengkap'] : '-' ?>
                        </td>
                    </tr>

                </table>
            </div>

            <!-- PELANGGARAN -->
            <?php if ($has_pelanggaran): ?>
                <h6 class="fw-bold">📌 Pelanggaran:</h6>
                <ul class="mb-2">
                    <?php foreach ($d['pelanggaran_siswa'] as $p): ?>
                        <li><?= $p->pelanggaran_nama ?> (<?= date('d M Y', strtotime($p->pelanggaran_tgl)) ?>)</li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <!-- REWARD -->
            <?php if ($has_reward): ?>
                <h6 class="fw-bold <?= $has_pelanggaran ? 'mt-3' : '' ?>">🏅 Reward:</h6>
                <ul class="mb-2">
                    <?php foreach ($d['reward_siswa'] as $r): ?>
                        <li><?= $r->reward_nama ?> (<?= date('d M Y', strtotime($r->reward_tgl)) ?>)</li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <!-- TANDA TANGAN -->
            <div class="row text-center mt-5">
                <div class="col-4 ttd">
                    <p>Mengetahui,<br>Orang Tua/Wali</p>
                    <div class="ttd-space"></div>
                    <p>(....................................)</p>
                </div>
                <div class="col-4 ttd">
                    <p>Mengetahui,<br>Wali Kelas</p>
                    <div class="ttd-space"></div>
                    <p><strong><?= $d['walikelas']['guru_namalengkap'] ?? '-' ?></strong><br>
                        NIP. <?= $d['walikelas']['guru_nip'] ?? '-' ?></p>
                </div>
                <div class="col-4 ttd">
                    <p>Tasikmalaya, 24 Juni 2026<br>Guru BP/BK</p>
                    <div class="ttd-space"></div>
                    <p><strong><?= !empty($d['bp']) && isset($d['bp']['guru_namalengkap']) ? $d['bp']['guru_namalengkap'] : '-' ?></strong><br>
                        NIP. <?= !empty($d['bp']) && isset($d['bp']['guru_nip']) ? $d['bp']['guru_nip'] : '-' ?></p>
                </div>
            </div>
            <div class="text-center mt-5">
                <small class="text-muted">
                    Dokumen ini dicetak di aplikasi: <strong>siaga.sman4-tsm.sch.id</strong><br>
                    pada Hari: <?= date('d F Y | H:i:s') ?>
                </small>
            </div>
            <hr class="page-break">

        <?php endforeach; ?>

        <!-- TOMBOL CETAK -->
        <div class="text-center mt-4 no-print">
            <button onclick="window.print()" class="btn btn-primary btn-sm"><i class="bi bi-printer"></i> Cetak
                Semua</button>
        </div>

    </div>
</body>

</html>