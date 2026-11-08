<!DOCTYPE html>
<html>
<head>
    <meta charset='UTF-8'>
    <title>Cetak Data Siswa & QR Code</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            background: #f8fafc;
        }
        .print-container {
            background: white;
            padding: 30px;
            margin: 20px auto;
            max-width: 210mm; /* A4 width */
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .header-kop {
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header-kop img {
            max-height: 80px;
        }
        .table-data {
            width: 100%;
            border-collapse: collapse;
        }
        .table-data th, .table-data td {
            border: 1px solid #000;
            padding: 8px;
            vertical-align: middle;
        }
        .table-data th {
            background-color: #f1f5f9 !important;
            -webkit-print-color-adjust: exact;
            text-align: center;
        }
        .qr-cell {
            text-align: center;
            width: 80px;
        }
        @media print {
            body {
                background: white;
                margin: 0;
            }
            .print-container {
                box-shadow: none;
                margin: 0;
                padding: 0;
                width: 100%;
                max-width: 100%;
            }
            .no-print {
                display: none !important;
            }
            .table-data th {
                background-color: #e2e8f0 !important;
            }
        }
    </style>
</head>
<body onload="setTimeout(function(){ window.print(); }, 1000)">
    
    <div class="no-print text-center my-3">
        <a href="javascript:history.back()" class="btn btn-secondary">
            &larr; Kembali
        </a>
        <button onclick="window.print()" class="btn btn-primary">
            Cetak Sekarang
        </button>
    </div>

    <div class="print-container">
        <!-- KOP Surat -->
        <table width="100%" class="header-kop">
            <tr>
                <td width="15%" class="text-center">
                    <img src="<?= base_url('assets/logo_patas.png') ?>" alt="Logo PATAS" style="max-height: 100px;">
                </td>
                <td width="85%" class="text-center">
                    <h5 class="mb-1 text-uppercase fw-bold"><?= $sekolah['lembaga'] ?></h5>
                    <h4 class="mb-1 text-uppercase fw-bold"><?= $sekolah['sekolah'] ?> </h4>
                    <small><?= $sekolah['alamat'] ?> Telp. <?= $sekolah['telepon'] ?></small><br>
                    <small>Website: <?= $sekolah['website'] ?> | Email: <?= $sekolah['email'] ?></small>
                </td>
                
            </tr>
        </table>

        <div class="text-center mb-4">
            <h5 class="fw-bold mb-1">DATA SISWA & QR CODE (NIS)</h5>
            <?php if (!empty($selected_rombel) && strtolower($selected_rombel) !== 'semua'): ?>
                <span class="badge bg-light text-dark border px-3 py-1">Rombel: <?= htmlspecialchars($selected_rombel) ?></span>
            <?php elseif (!empty($selected_kelas) && strtolower($selected_kelas) !== 'semua'): ?>
                <span class="badge bg-light text-dark border px-3 py-1">Kelas / Tingkat: <?= strtoupper($selected_kelas) ?></span>
            <?php else: ?>
                <span class="badge bg-light text-dark border px-3 py-1">Semua Siswa</span>
            <?php endif; ?>
        </div>

        <table class="table-data">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="15%">NIS</th>
                    <th width="30%">Nama Lengkap</th>
                    <th width="10%">JK</th>
                    <th width="15%">Rombel</th>
                    <th width="15%">QR Code</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($siswa)): ?>
                    <?php $no=1; foreach($siswa as $s): ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td class="text-center fw-bold">
                            <?= htmlspecialchars($s->nim) ?><br>
                            <?php if(!empty($s->nik)): ?>
                            <small class="fw-normal text-muted"><?= htmlspecialchars($s->nik) ?></small>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($s->nama) ?></td>
                        <td class="text-center"><?= strtoupper($s->jenis_kelamin) == 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
                        <td class="text-center"> <?= htmlspecialchars($s->rombel_nama) ?></td>
                        <td class="qr-cell">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=60x60&data=<?= urlencode($s->nim) ?>&margin=0" 
                                 width="60" height="60" alt="QR <?= htmlspecialchars($s->nim) ?>"
                                 style="border: 1px solid #ddd; padding: 2px;">
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center py-4">Data siswa tidak ditemukan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="mt-4 text-end" style="font-size: 11px; color: #555; border-top: 1px solid #ddd; padding-top: 15px; font-style: italic;">
            * Data ini dicetak dari sistem aplikasi <strong>SASTI v5.0</strong> pada tanggal <?= date('d F Y') ?> pukul <?= date('H:i') ?> WIB.
        </div>

    </div>
                    
</body>
</html>
