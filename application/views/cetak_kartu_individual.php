<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Siswa - <?= htmlspecialchars($siswa['nama']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700;900&display=swap" rel="stylesheet">
    
    <style>
        @media print {
            body { margin: 0; }
            .no-print { display: none !important; }
            .kartu-siswa { 
                page-break-inside: avoid; 
                margin: 0;
                box-shadow: none;
            }
        }
        
        body {
            font-family: 'Lato', sans-serif;
            background: #f8f9fa;
        }
        
        .kartu-siswa {
            width: 85.6mm; /* A6 width */
            height: 54mm; /* A6 height */
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            position: relative;
            overflow: hidden;
            margin: 20px auto;
        }
        
        .kartu-header {
            background: rgba(255,255,255,0.1);
            padding: 10px 15px;
            text-align: center;
            color: white;
            font-weight: bold;
            font-size: 14px;
            border-bottom: 2px solid rgba(255,255,255,0.2);
        }
        
        .kartu-body {
            padding: 15px;
            background: white;
            height: calc(100% - 50px);
            display: flex;
            flex-direction: column;
        }
        
        .foto-siswa {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #667eea;
            position: absolute;
            top: 15px;
            right: 15px;
        }
        
        .info-siswa {
            margin-top: 10px;
        }
        
        .info-row {
            display: flex;
            margin-bottom: 8px;
            font-size: 11px;
        }
        
        .info-label {
            font-weight: bold;
            color: #495057;
            width: 80px;
            flex-shrink: 0;
        }
        
        .info-value {
            color: #212529;
            flex: 1;
        }
        
        .qr-code {
            position: absolute;
            bottom: 10px;
            right: 15px;
            width: 40px;
            height: 40px;
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 8px;
            color: #6c757d;
        }
        
        .school-logo {
            position: absolute;
            top: 15px;
            left: 15px;
            width: 30px;
            height: 30px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 16px;
        }
        
        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
        }
        
        .back-button {
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 1000;
        }
        
        @media screen and (max-width: 768px) {
            .kartu-siswa {
                width: 100%;
                max-width: 85.6mm;
                height: auto;
                min-height: 54mm;
            }
        }
    </style>
</head>
<body>
    <!-- Tombol Aksi -->
    <div class="no-print">
        <div class="print-button">
            <button onclick="window.print()" class="btn btn-primary">
                <i class="bi bi-printer"></i> Cetak Kartu
            </button>
        </div>
        <div class="back-button">
            <a href="javascript:history.back()" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali ke Halaman Sebelumnya
            </a>
        </div>
    </div>

    <!-- Kartu Siswa -->
    <div class="kartu-siswa">
        <!-- Header Kartu -->
        <div class="kartu-header">
            <div class="school-logo">
                <i class="bi bi-mortarboard"></i>
            </div>
            KARTU SISWA
            <div class="qr-code">
                <?= substr($siswa['nim'], -4) ?>
            </div>
        </div>
        
        <!-- Body Kartu -->
        <div class="kartu-body">
            <?php
            $foto = !empty($siswa['foto']) ? $siswa['foto'] : 'default.jpg';
            $foto_path = FCPATH . 'assets/foto_siswa/' . $foto;
            if (!file_exists($foto_path) || empty($siswa['foto'])) {
                $foto = 'default.jpg';
            }
            ?>
            <img src="<?= base_url('assets/foto_siswa/' . $foto) ?>" alt="Foto Siswa" class="foto-siswa">
            
            <div class="info-siswa">
                <div class="info-row">
                    <div class="info-label">Nama:</div>
                    <div class="info-value"><?= htmlspecialchars($siswa['nama']) ?></div>
                </div>
                
                <div class="info-row">
                    <div class="info-label">NIS:</div>
                    <div class="info-value"><?= htmlspecialchars($siswa['nim']) ?></div>
                </div>
                
                <div class="info-row">
                    <div class="info-label">NISN:</div>
                    <div class="info-value">00<?= htmlspecialchars($siswa['nisn']) ?></div>
                </div>
                
                <div class="info-row">
                    <div class="info-label">Kelas:</div>
                    <div class="info-value"><?= htmlspecialchars($siswa['rombel_nama']) ?></div>
                </div>
                
                <div class="info-row">
                    <div class="info-label">JK:</div>
                    <div class="info-value"><?= ($siswa['jenis_kelamin'] == 'l') ? 'Laki-laki' : 'Perempuan' ?></div>
                </div>
                
                <div class="info-row">
                    <div class="info-label">TTL:</div>
                    <div class="info-value"><?= htmlspecialchars($siswa['tempat_lahir']) ?>, <?= date('d/m/Y', strtotime($siswa['tgl_lahir'])) ?></div>
                </div>
                
                <div class="info-row">
                    <div class="info-label">Agama:</div>
                    <div class="info-value"><?= htmlspecialchars($siswa['agama'] ?? '-') ?></div>
                </div>
                
                <div class="info-row">
                    <div class="info-label">Alamat:</div>
                    <div class="info-value"><?= htmlspecialchars($siswa['alamat_lengkap']) ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Informasi Cetak -->
    <div class="container mt-4 no-print">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-info-circle"></i> Informasi Cetak</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled">
                            <li><i class="bi bi-check-circle text-success"></i> Kartu akan dicetak dalam ukuran A6</li>
                            <li><i class="bi bi-check-circle text-success"></i> Pastikan printer terhubung dan siap</li>
                            <li><i class="bi bi-check-circle text-success"></i> Gunakan kertas foto untuk hasil terbaik</li>
                            <li><i class="bi bi-check-circle text-success"></i> Kartu ini berlaku selama masa studi</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto print setelah halaman dimuat
        window.onload = function() {
            // Delay sebentar agar halaman ter-render dengan baik
            setTimeout(function() {
                // Tanya user apakah ingin langsung cetak
                if (confirm('Apakah Anda ingin langsung mencetak kartu siswa?')) {
                    window.print();
                }
            }, 1000);
        };
        
        // Keyboard shortcut untuk cetak (Ctrl+P)
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey && e.key === 'p') {
                e.preventDefault();
                window.print();
            }
        });
    </script>
</body>
</html>
