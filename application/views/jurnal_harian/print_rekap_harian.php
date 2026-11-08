<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Print Rekap Grid Harian - <?= htmlspecialchars($rombel['rombel_nama']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @page { size: A4 landscape; margin: 1cm; }
        body { font-family: sans-serif; font-size: 11px; background: white; }
        .table-print th, .table-print td { padding: 4px 6px; text-align: center; vertical-align: middle; border: 1px solid #000; }
        @media print {
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
<div class="no-print mb-3 text-end">
    <button onclick="window.print()" class="btn btn-primary btn-sm"><i class="bi bi-printer"></i> Cetak Dokumen</button>
</div>

<div class="text-center mb-3">
    <h5 class="fw-bold mb-1">REKAPITULASI PRESENSI PENGISIAN JURNAL HARIAN (7 KEBIASAAN ANAK HEBAT)</h5>
    <h6 class="fw-bold mb-0">KELAS: <?= htmlspecialchars($rombel['rombel_nama']) ?></h6>
    <small class="text-muted">Periode: <?= $start_date ?: 'Awal' ?> s/d <?= $end_date ?: 'Sekarang' ?></small>
</div>

<table class="table table-print w-100 mb-4">
    <thead>
        <tr class="table-light">
            <th class="text-start" style="width: 30px;">No</th>
            <th class="text-start">Nama Siswa</th>
            <th class="text-start">NIM/NISN</th>
            <?php foreach ($rekap['dates'] as $d): ?>
                <th><?= date('d/m', strtotime($d)) ?></th>
            <?php endforeach; ?>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach ($rekap['students'] as $st): ?>
            <tr>
                <td class="text-start"><?= $no++ ?></td>
                <td class="text-start fw-bold"><?= htmlspecialchars($st['nama']) ?></td>
                <td class="text-start"><?= htmlspecialchars($st['nim']) ?></td>
                <?php foreach ($rekap['dates'] as $d): ?>
                    <?php $cnt = isset($rekap['entries'][$st['user_id']][$d]) ? $rekap['entries'][$st['user_id']][$d] : null; ?>
                    <td><?= $cnt !== null ? 'V' : '-' ?></td>
                <?php endforeach; ?>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div class="d-flex justify-content-between px-4 mt-5">
    <div class="text-center">
        <div>Mengetahui,</div>
        <div class="fw-bold mt-4">Wali Kelas</div>
        <div class="mt-4"><?= isset($walikelas['guru_nama']) ? htmlspecialchars($walikelas['guru_nama']) : '(............................)' ?></div>
    </div>
    <div class="text-center">
        <div>Tanggal Cetak: <?= date('d-m-Y') ?></div>
        <div class="fw-bold mt-4">Tim Pengembang Karakter</div>
        <div class="mt-4">(............................)</div>
    </div>
</div>
</body>
</html>
