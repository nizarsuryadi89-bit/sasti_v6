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
            font-size: 13px;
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
            .no-print { display: none; }
            .page-break { page-break-after: always; border: none; margin: 0; }
            body { margin: 0; }
        }
    </style>
</head>
<body>
<div class="container mt-4 mb-5">

<?php foreach ($datasiswa as $d): ?>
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
        <h6 class="fw-bold mt-2">📘 RAPORT SIAGA PATAS</h6>
    </div>

    <!-- DATA SISWA -->
    <div class="mb-3">
        <table class="table table-sm borderless">
            <tr><td><strong>Nama</strong></td><td>: <?= $d['siswa']->nama ?></td></tr>
            <tr><td><strong>NIM</strong></td><td>: <?= $d['siswa']->nim ?></td></tr>
            <tr><td><strong>Kelas</strong></td><td>: <?= $d['siswa']->rombel_nama ?></td></tr>
            <tr><td><strong>Wali Kelas</strong></td><td>: <?= $d['walikelas']['guru_namalengkap'] ?? '-' ?></td></tr>
        </table>
    </div>

    <!-- PELANGGARAN -->
    <h6 class="fw-bold">📌 Pelanggaran:</h6>
    <?php if (count($d['pelanggaran_siswa']) > 0): ?>
        <ul class="mb-2">
            <?php foreach ($d['pelanggaran_siswa'] as $p): ?>
                <li><?= $p->pelanggaran_nama ?> (<?= date('d M Y', strtotime($p->pelanggaran_tgl)) ?>)</li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p class="text-muted">Tidak ada pelanggaran.</p>
    <?php endif; ?>

    <!-- REWARD -->
    <h6 class="fw-bold mt-3">🏅 Reward:</h6>
    <?php if (count($d['reward_siswa']) > 0): ?>
        <ul class="mb-2">
            <?php foreach ($d['reward_siswa'] as $r): ?>
                <li><?= $r->reward_nama ?> (<?= date('d M Y', strtotime($r->reward_tgl)) ?>)</li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p class="text-muted">Tidak ada reward.</p>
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
            <p>Tasikmalaya, <?= date('d F Y') ?><br>Guru BP/BK</p>
            <div class="ttd-space"></div>
            <p><strong><?= $d['bp']['guru_namalengkap'] ?? '-' ?></strong><br>
            <?= $d['bp']['guru_nip'] ?? '-' ?></p>
        </div>
    </div>

    <hr class="page-break">
<?php endforeach; ?>

<!-- TOMBOL CETAK -->
<div class="text-center mt-4 no-print">
    <button onclick="window.print()" class="btn btn-primary btn-sm"><i class="bi bi-printer"></i> Cetak Semua</button>
</div>

</div>
</body>
</html>
