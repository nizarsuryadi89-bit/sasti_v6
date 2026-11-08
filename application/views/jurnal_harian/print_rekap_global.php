<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Print Rekap Global 7 Kebiasaan Anak Hebat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @page { size: A4 portrait; margin: 1.5cm; }
        body { font-family: sans-serif; font-size: 11px; background: white; }
        .table-print th, .table-print td { padding: 6px 8px; vertical-align: middle; border: 1px solid #000; }
        @media print {
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
<div class="no-print mb-3 text-end">
    <button onclick="window.print()" class="btn btn-primary btn-sm"><i class="bi bi-printer"></i> Cetak Dokumen</button>
</div>

<div class="text-center mb-4">
    <h5 class="fw-bold mb-1">LAPORAN GLOBAL GERAKAN 7 KEBIASAAN ANAK HEBAT</h5>
    <p class="text-muted mb-0">Tanggal Cetak: <?= date('d F Y') ?></p>
</div>

<table class="table table-print w-100 mb-4">
    <thead>
        <tr class="table-light">
            <th>No</th>
            <th>Kelas (Rombel)</th>
            <th>Total Siswa</th>
            <th>Siswa Mengisi</th>
            <th>Total Aksi Kebiasaan</th>
            <th>Partisipasi (%)</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach ($summary as $s): ?>
            <?php $persen = $s['total_siswa'] > 0 ? number_format(($s['jumlah_mengisi'] / $s['total_siswa']) * 100, 1) : 0; ?>
            <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td class="fw-bold"><?= htmlspecialchars($s['rombel_nama']) ?></td>
                <td class="text-center"><?= $s['total_siswa'] ?></td>
                <td class="text-center"><?= $s['jumlah_mengisi'] ?></td>
                <td class="text-center"><?= number_format($s['total_aksi']) ?></td>
                <td class="text-center fw-bold"><?= $persen ?>%</td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div class="d-flex justify-content-between px-4 mt-5">
    <div class="text-center">
        <div>Mengetahui,</div>
        <div class="fw-bold mt-4">Kepala Sekolah</div>
        <div class="mt-4">(............................)</div>
    </div>
    <div class="text-center">
        <div>Tanggal: <?= date('d-m-Y') ?></div>
        <div class="fw-bold mt-4">Koordinator Karakter</div>
        <div class="mt-4">(............................)</div>
    </div>
</div>
</body>
</html>
