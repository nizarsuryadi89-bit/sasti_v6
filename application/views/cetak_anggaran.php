<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Pengajuan Anggaran - <?= htmlspecialchars($proker ? $proker->judul_proker : 'Pengajuan RAB') ?></title>
    <style>
        @page {
            size: A4;
            margin: 2cm;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            line-height: 1.5;
            color: #000;
        }
        .text-center { text-align: center; }
        .fw-bold { font-weight: bold; }
        .text-uppercase { text-transform: uppercase; }
        .mb-1 { margin-bottom: 0.25rem; }
        .mb-2 { margin-bottom: 0.5rem; }
        .mb-3 { margin-bottom: 1rem; }
        .mb-4 { margin-bottom: 1.5rem; }
        .mt-4 { margin-top: 1.5rem; }
        .mt-5 { margin-top: 3rem; }
        .w-100 { width: 100%; }
        
        /* Kop Surat */
        .kop-surat {
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .kop-surat h3, .kop-surat h4, .kop-surat p {
            margin: 0;
            padding: 0;
        }
        
        /* Tabel Data */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .table-bordered th, .table-bordered td {
            border: 1px solid #000;
            padding: 6px 8px;
        }
        .table-bordered th {
            background-color: #f2f2f2;
            text-align: center;
        }
        
        /* Info Pengajuan */
        .info-table {
            width: 100%;
            margin-bottom: 20px;
        }
        .info-table td {
            padding: 4px;
            vertical-align: top;
        }
        .info-table td:first-child {
            width: 150px;
            font-weight: bold;
        }

        /* Tanda Tangan */
        .signature-area {
            width: 100%;
            margin-top: 50px;
        }
        .signature-box {
            width: 45%;
            display: inline-block;
            text-align: center;
            vertical-align: top;
        }
        .signature-box.right {
            float: right;
        }
        .signature-name {
            margin-top: 80px;
            font-weight: bold;
            text-decoration: underline;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
        
        .print-btn {
            position: fixed;
            bottom: 20px;
            right: 20px;
            padding: 10px 20px;
            background-color: #0d6efd;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .print-btn:hover {
            background-color: #0b5ed7;
        }
    </style>
</head>
<body>

    <button onclick="window.print()" class="no-print print-btn">🖨️ Cetak Dokumen</button>

    <div class="kop-surat text-center">
        <h3 class="fw-bold text-uppercase">PEMERINTAH PROVINSI JAWA BARAT</h3>
        <h3 class="fw-bold text-uppercase">DINAS PENDIDIKAN</h3>
        <h2 class="fw-bold text-uppercase mb-1">SMAN 4 TASIKMALAYA</h2>
        <p>Jl. Letkol R.E. Djaelani, Cilembang, Kec. Cihideung, Kab. Tasikmalaya, Jawa Barat 46123</p>
    </div>

    <div class="text-center mb-4 mt-4">
        <h4 class="fw-bold text-uppercase" style="text-decoration: underline; margin-bottom: 5px;">PENGAJUAN RENCANA ANGGARAN BIAYA (RAB)</h4>
        <span>Ekstrakurikuler: <?= htmlspecialchars($ekskul->ekskul_nama) ?></span>
    </div>

    <table class="info-table">
        <tr>
            <td>Judul Pengajuan</td>
            <td>:</td>
            <td><?= htmlspecialchars($proker ? $proker->judul_proker : 'Terkait Proker') ?></td>
        </tr>
        <tr>
            <td>Tanggal Pengajuan</td>
            <td>:</td>
            <td><?= date('d F Y', strtotime($anggaran->created_at)) ?></td>
        </tr>
        <tr>
            <td>Status Pengajuan</td>
            <td>:</td>
            <td class="text-uppercase"><?= htmlspecialchars($anggaran->status) ?></td>
        </tr>
    </table>

    <table class="table-bordered">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="35%">Nama Barang / Jasa</th>
                <th width="15%">Harga Satuan</th>
                <th width="10%">Volume</th>
                <th width="15%">Satuan</th>
                <th width="20%">Jumlah (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            foreach ($rincian as $r): 
            ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td><?= htmlspecialchars($r->uraian) ?></td>
                    <td style="text-align: right;"><?= number_format($r->harga_satuan, 0, ',', '.') ?></td>
                    <td class="text-center"><?= $r->volume ?></td>
                    <td class="text-center"><?= htmlspecialchars($r->satuan) ?></td>
                    <td style="text-align: right;"><?= number_format($r->total, 0, ',', '.') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="5" style="text-align: right;">TOTAL ANGGARAN (Rp)</th>
                <th style="text-align: right; font-size: 14pt;"><?= number_format($anggaran->total_anggaran, 0, ',', '.') ?></th>
            </tr>
        </tfoot>
    </table>

    <div class="signature-area">
        <div class="signature-box">
            Mengetahui,<br>
            <strong>Kepala SMAN 4 Tasikmalaya</strong>
            <div class="signature-name">......................................................</div>
            <div>NIP. .........................................</div>
        </div>
        <div class="signature-box right">
            Tasikmalaya, <?= date('d F Y') ?><br>
            <strong>Pembina Ekstrakurikuler</strong>
            <div class="signature-name"><?= htmlspecialchars($ekskul->guru_namalengkap ?: '......................................................') ?></div>
            <?php if(!empty($ekskul->guru_nip) && $ekskul->guru_nip != '-' && strlen($ekskul->guru_nip) > 5): ?>
                <div>NIP. <?= htmlspecialchars($ekskul->guru_nip) ?></div>
            <?php else: ?>
                <div>NIP. .........................................</div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Otomatis memanggil dialog print ketika halaman dimuat
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500);
        }
    </script>
</body>
</html>
