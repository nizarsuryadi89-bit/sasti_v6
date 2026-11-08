<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Pas Foto 3x4 - <?= $kelas_nama ?> <?= $rombel_nama !== 'Semua' ? $rombel_nama : '' ?></title>
    <style>
        /* Standar Kertas A4 */
        @page {
            size: A4;
            margin: 15mm 15mm;
        }
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 10pt;
            margin: 0;
            padding: 0;
            background: #fff;
            color: #000;
        }
        .print-header {
            text-align: left;
            margin-bottom: 15px;
            font-weight: bold;
            font-size: 12pt;
        }
        
        /* Grid Container */
        .photo-grid {
            display: flex;
            flex-wrap: wrap;
            width: 100%;
            border-left: 1px solid #000;
            border-top: 1px solid #000;
        }
        
        /* Box (Kolom 25% untuk 4 kolom) */
        .photo-box {
            width: 25%;
            box-sizing: border-box;
            border-right: 1px solid #000;
            border-bottom: 1px solid #000;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            page-break-inside: avoid;
        }
        
        /* Wadah Foto dengan aspect ratio 3:4 */
        /* Karena lebarnya fleksibel (25% A4), kita fix-kan ukurannya agar pas 3x4cm saat diprint */
        .photo-container {
            width: 3cm;
            height: 4cm;
            margin: 10px auto;
            border: 1px solid #ccc; /* Batas samar jika tidak ada foto */
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            background-color: #f9f9f9;
        }
        
        .photo-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        
        /* Teks Nama */
        .student-name {
            font-size: 8pt;
            font-weight: bold;
            text-align: center;
            text-transform: uppercase;
            padding: 2px 4px;
            width: 100%;
            box-sizing: border-box;
            word-wrap: break-word;
            border-top: 1px solid #000;
            border-bottom: 1px solid #000;
            min-height: 25px; /* Spasi untuk 2 baris nama jika panjang */
            display: flex;
            align-items: center;
            justify-content: center;
            line-height: 1.1;
        }
        
        /* Teks Nomor */
        .student-number {
            font-size: 9pt;
            font-weight: bold;
            text-align: center;
            padding: 2px 0;
            width: 100%;
        }

        @media print {
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="print-header">
        <u>PAS PHOTO SAAT MASUK</u><br>
        <span style="font-size: 10pt; font-weight: normal;">
            <?= $kelas_nama ?> <?= $rombel_nama !== 'Semua' ? '- ' . $rombel_nama : '' ?>
        </span>
    </div>

    <div class="photo-grid">
        <?php 
        $no = 1;
        foreach ($siswa as $s): 
            $foto_path = (!empty($s->foto) && $s->foto != 'default.jpg') ? base_url('assets/foto_siswa/' . $s->foto) : '';
        ?>
            <div class="photo-box">
                <!-- Area Foto 3x4 -->
                <div class="photo-container">
                    <?php if ($foto_path): ?>
                        <img src="<?= $foto_path ?>" alt="Foto">
                    <?php endif; ?>
                </div>
                <!-- Nama Siswa -->
                <div class="student-name">
                    <?= htmlspecialchars($s->nama) ?>
                </div>
                <!-- Nomor Urut -->
                <div class="student-number">
                    <?= $no ?>
                </div>
            </div>
        <?php 
        $no++;
        endforeach; 
        
        // Isi sisa kolom agar border grid tidak bolong (kelipatan 4)
        $sisa = count($siswa) % 4;
        if ($sisa > 0) {
            $kurang = 4 - $sisa;
            for ($i = 0; $i < $kurang; $i++) {
                echo '<div class="photo-box"><div class="photo-container" style="border:none; background:transparent;"></div><div class="student-name" style="border-top:none; border-bottom:none;"></div><div class="student-number"></div></div>';
                // Note: using visibility hidden maintains border layout if we just want borders, 
                // wait, visibility hidden hides borders too. Let's render empty boxes with borders.
            }
        }
        ?>
    </div>

</body>
</html>