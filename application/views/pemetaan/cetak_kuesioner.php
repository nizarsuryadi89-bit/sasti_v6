<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
            margin: 20px;
        }
        .text-center { text-align: center; }
        .text-left { text-align: left; }
        .fw-bold { font-weight: bold; }
        .mb-2 { margin-bottom: 10px; }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
        }
        th {
            background-color: #f2f2f2;
        }
        .text-success { color: #10b981; }
        .text-danger { color: #ef4444; }
        
        @media print {
            body { margin: 0; padding: 20px; }
            button { display: none; }
        }
        
        .summary-box {
            display: table;
            width: 100%;
            margin-bottom: 20px;
            border: 1px solid #000;
        }
        .summary-item {
            display: table-cell;
            text-align: center;
            padding: 10px;
            border-right: 1px solid #000;
            width: 33.33%;
        }
        .summary-item:last-child { border-right: none; }
        .summary-val { font-size: 16px; font-weight: bold; margin-top: 5px; }
    </style>
</head>
<body onload="window.print()">

    <div class="text-center mb-2">
        <h2 style="margin-bottom: 5px;">LAPORAN STATUS KUESIONER PEMETAAN SISWA</h2>
        <p style="margin-top: 0;">Status Filter: <strong><?= $status_filter == 'semua' ? 'SEMUA STATUS' : strtoupper($status_filter . ' ISI KUESIONER') ?></strong></p>
        <p style="margin-top: 0; margin-bottom: 20px;">Tanggal Cetak: <?= date('d-m-Y H:i:s') ?></p>
    </div>

    <div class="summary-box">
        <div class="summary-item">
            <div>Total Siswa Keseluruhan</div>
            <div class="summary-val"><?= $stat_total ?> Siswa</div>
        </div>
        <div class="summary-item text-success">
            <div>Sudah Isi Kuesioner</div>
            <div class="summary-val"><?= $stat_sudah ?> Siswa</div>
        </div>
        <div class="summary-item text-danger">
            <div>Belum Isi Kuesioner</div>
            <div class="summary-val"><?= $stat_belum ?> Siswa</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 15%;">NIM</th>
                <th style="width: 40%;" class="text-left">Nama Siswa</th>
                <th style="width: 15%;">Kelas</th>
                <th style="width: 25%;">Status Kuesioner</th>
            </tr>
        </thead>
        <tbody>
            <?php if(empty($laporan)): ?>
            <tr>
                <td colspan="5" class="text-center">Tidak ada data siswa untuk filter ini.</td>
            </tr>
            <?php else: ?>
                <?php $no=1; foreach($laporan as $row): 
                    $sudah = !empty($row->minat_mapel);
                ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td class="text-center"><?= htmlspecialchars($row->nim) ?></td>
                    <td><?= htmlspecialchars($row->nama) ?></td>
                    <td class="text-center"><?= htmlspecialchars($row->kelas) ?></td>
                    <td class="text-center fw-bold <?= $sudah ? 'text-success' : 'text-danger' ?>">
                        <?= $sudah ? 'SUDAH ISI' : 'BELUM ISI' ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>
