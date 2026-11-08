<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sertifikat Penghargaan - <?= html_escape($siswa->nama) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }

        .certificate-container {
            max-width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            background: linear-gradient(135deg, #fff9e6 0%, #ffffff 50%, #fff9e6 100%);
            border: 8px solid #d4af37;
            box-shadow: 0 0 30px rgba(0,0,0,0.3);
            position: relative;
            padding: 40px;
            page-break-after: always;
        }

        /* Border Ornament */
        .certificate-container::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 20px;
            right: 20px;
            bottom: 20px;
            border: 3px solid #d4af37;
            border-style: double;
            pointer-events: none;
        }

        /* Corner Decorations */
        .corner-decoration {
            position: absolute;
            width: 80px;
            height: 80px;
            border: 3px solid #d4af37;
        }

        .corner-top-left {
            top: 30px;
            left: 30px;
            border-right: none;
            border-bottom: none;
        }

        .corner-top-right {
            top: 30px;
            right: 30px;
            border-left: none;
            border-bottom: none;
        }

        .corner-bottom-left {
            bottom: 30px;
            left: 30px;
            border-right: none;
            border-top: none;
        }

        .corner-bottom-right {
            bottom: 30px;
            right: 30px;
            border-left: none;
            border-top: none;
        }

        .header-section {
            text-align: center;
            margin-bottom: 30px;
            position: relative;
            z-index: 1;
        }

        .logo-section {
            margin-bottom: 20px;
        }

        .logo-section img {
            max-width: 100px;
            height: auto;
        }

        .school-name {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            font-weight: 900;
            color: #1a1a1a;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .school-address {
            font-size: 12px;
            color: #666;
            margin-bottom: 10px;
        }

        .certificate-title {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            font-weight: 700;
            color: #d4af37;
            text-transform: uppercase;
            letter-spacing: 4px;
            margin: 30px 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }

        .award-badge {
            display: inline-block;
            font-size: 48px;
            margin: 20px 0;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        .main-content {
            text-align: center;
            margin: 40px 0;
            position: relative;
            z-index: 1;
        }

        .presented-text {
            font-size: 16px;
            color: #333;
            margin-bottom: 20px;
            font-style: italic;
        }

        .student-name {
            font-family: 'Playfair Display', serif;
            font-size: 42px;
            font-weight: 700;
            color: #1a1a1a;
            margin: 30px 0;
            text-transform: uppercase;
            letter-spacing: 3px;
            border-bottom: 3px solid #d4af37;
            display: inline-block;
            padding-bottom: 10px;
        }

        .award-level {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            font-weight: 700;
            color: #d4af37;
            margin: 20px 0;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .award-description {
            font-size: 18px;
            color: #555;
            margin: 20px 0;
            line-height: 1.6;
        }

        .achievement-details {
            background: rgba(212, 175, 55, 0.1);
            border-left: 4px solid #d4af37;
            padding: 20px;
            margin: 30px 0;
            text-align: left;
            display: inline-block;
        }

        .achievement-details p {
            margin: 8px 0;
            font-size: 14px;
            color: #333;
        }

        .achievement-details strong {
            color: #d4af37;
        }

        .signature-section {
            margin-top: 60px;
            display: flex;
            justify-content: space-between;
            position: relative;
            z-index: 1;
        }

        .signature-box {
            text-align: center;
            width: 45%;
        }

        .signature-line {
            border-top: 2px solid #333;
            width: 200px;
            margin: 60px auto 10px;
        }

        .signature-name {
            font-weight: 600;
            font-size: 14px;
            color: #333;
        }

        .signature-title {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }

        .certificate-number {
            position: absolute;
            bottom: 20px;
            right: 40px;
            font-size: 10px;
            color: #999;
            z-index: 1;
        }

        .print-button {
            text-align: center;
            margin: 20px 0;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .print-button {
                display: none;
            }

            .certificate-container {
                margin: 0;
                box-shadow: none;
                page-break-after: always;
            }
        }

        @media screen {
            .certificate-container {
                margin-bottom: 30px;
            }
        }
    </style>
</head>
<body>
    <!-- Print Button -->
    <div class="print-button no-print">
        <button onclick="window.print()" class="btn btn-primary btn-lg">
            <i class="bi bi-printer"></i> Cetak Sertifikat
        </button>
        <a href="javascript:history.back()" class="btn btn-secondary btn-lg ms-2">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <!-- Certificate -->
    <div class="certificate-container">
        <!-- Corner Decorations -->
        <div class="corner-decoration corner-top-left"></div>
        <div class="corner-decoration corner-top-right"></div>
        <div class="corner-decoration corner-bottom-left"></div>
        <div class="corner-decoration corner-bottom-right"></div>

        <!-- Header -->
        <?php $this->load->view('components/header', [
    'title' => '',
    'subtitle' => '',
    'actions' => ''
]); ?>

        <!-- Certificate Title -->
        <div class="certificate-title">
            Sertifikat Penghargaan
        </div>

        <!-- Award Badge -->
        <div class="award-badge">
            🏆
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="presented-text">
                Dengan ini diberikan kepada:
            </div>

            <div class="student-name">
                <?= html_escape($siswa->nama) ?>
            </div>

            <div class="award-level">
                Penghargaan <?= $level_penghargaan ?>
            </div>

            <div class="award-description">
                <?= $deskripsi ?>
            </div>

            <div class="achievement-details">
                <p><strong>NIM:</strong> <?= html_escape($siswa->nim) ?></p>
                <p><strong>Kelas:</strong> <?= html_escape($siswa->rombel_nama ?? '-') ?></p>
                <p><strong>Total Poin Reward:</strong> <?= number_format($total_poin) ?> Poin</p>
                <p><strong>Jumlah Reward:</strong> <?= $jumlah_reward ?> Kasus</p>
                <p><strong>Tahun Ajaran:</strong> <?= $tanggal ?></p>
            </div>

            <div class="award-description" style="margin-top: 30px;">
                Atas prestasi dan dedikasi yang luar biasa dalam mengumpulkan poin reward 
                selama tahun ajaran <?= $tanggal ?>, kami memberikan penghargaan ini sebagai 
                bentuk apresiasi atas kontribusi positif yang telah diberikan.
            </div>
        </div>

        <!-- Signature Section -->
        <div class="signature-section">
            <div class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-name">
                    <?= isset($sekolah['kepsek']) ? html_escape($sekolah['kepsek']) : 'Kepala Sekolah' ?>
                </div>
                <div class="signature-title">
                    Kepala <?= isset($sekolah['sekolah']) ? html_escape($sekolah['sekolah'] . ' ' . $sekolah['lokasi']) : 'SMA Negeri 4 Tasikmalaya' ?>
                </div>
            </div>

            <div class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-name">
                    Wali Kelas
                </div>
                <div class="signature-title">
                    <?= html_escape($siswa->rombel_nama ?? 'Kelas') ?>
                </div>
            </div>
        </div>

        <!-- Certificate Number -->
        <div class="certificate-number">
            No. Sertifikat: CERT-<?= strtoupper(substr(md5($siswa->nim . $tanggal), 0, 8)) ?>-<?= date('Y', strtotime('now')) ?>
        </div>
    </div>

    <script>
        // Auto print jika diakses langsung (opsional)
        // window.onload = function() {
        //     setTimeout(function() {
        //         window.print();
        //     }, 500);
        // }
    </script>
</body>
</html>

