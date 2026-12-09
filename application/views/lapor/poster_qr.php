<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($judul ?? 'Poster QR Lapor Kebersihan') ?> - SMAN 4 Tasikmalaya</title>
    <link rel="icon" type="image/png" href="<?= base_url('assets/logo_sasti_baru.png') ?>">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        @page {
            size: A4 portrait;
            margin: 1cm;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #e2e8f0;
            color: #0f172a;
            padding: 2rem 0;
            display: flex;
            justify-content: center;
        }

        .outfit { font-family: 'Outfit', sans-serif; }

        .poster-sheet {
            background: #ffffff;
            width: 210mm;
            min-height: 297mm;
            padding: 18mm 16mm;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
            border: 8px solid #059669;
        }

        .poster-sheet::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 14px;
            background: linear-gradient(90deg, #10b981 0%, #059669 50%, #047857 100%);
        }

        .qr-frame {
            background: #ffffff;
            border: 4px solid #059669;
            border-radius: 24px;
            padding: 1.5rem;
            display: inline-block;
            box-shadow: 0 15px 35px rgba(5, 150, 105, 0.2);
        }

        .icon-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
            padding: 6px 16px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.9rem;
        }

        .step-box {
            background: #f8fafc;
            border-radius: 16px;
            padding: 1rem;
            border: 1px solid #e2e8f0;
            text-align: center;
        }

        @media print {
            body {
                background: none;
                padding: 0;
            }
            .poster-sheet {
                box-shadow: none;
                border-radius: 0;
                width: 100%;
                min-height: 100%;
                margin: 0;
                padding: 10mm;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>

    <!-- Floating Print Control -->
    <div class="no-print position-fixed top-0 end-0 p-3" style="z-index: 9999;">
        <button onclick="window.print()" class="btn btn-success rounded-pill px-4 py-2.5 fw-bold shadow-lg d-flex align-items-center gap-2">
            <i class="bi bi-printer-fill fs-5"></i> Cetak Poster (A4)
        </button>
    </div>

    <!-- Printable Sheet -->
    <div class="poster-sheet text-center">
        <!-- Header -->
        <div>
            <div class="d-flex align-items-center justify-content-center gap-3 mb-2">
                <img src="<?= base_url('assets/logo_sasti_baru.png') ?>" alt="Logo SMAN 4" style="height: 52px;" onerror="this.style.display='none';">
                <div class="text-start">
                    <h5 class="fw-bold mb-0 text-dark outfit tracking-wide">SMAN 4 TASIKMALAYA</h5>
                    <small class="text-muted fw-bold">SASTI SIAGA PATAS &bull; GERAKAN SEKOLAH SEHAT</small>
                </div>
            </div>

            <div class="my-3">
                <span class="icon-badge">
                    <i class="bi bi-shield-check"></i> LAYANAN PENGADUAN &amp; SUPERVISI LINGKUNGAN
                </span>
            </div>

            <h1 class="outfit fw-black text-dark text-uppercase mt-2 mb-1" style="font-size: 2.5rem; letter-spacing: -1px; line-height: 1.15;">
                Lihat Sampah atau<br><span style="color: #059669;">Fasilitas Rusak?</span>
            </h1>
            <p class="text-secondary fw-semibold fs-5 mb-0">
                Jangan Dibiarkan! Laporkan langsung ke Tim Supervisi &amp; Kepala Sekolah
            </p>
        </div>

        <!-- Center QR Section -->
        <div class="my-4">
            <div class="qr-frame">
                <?php
                $qr_code_url = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&margin=10&data=' . urlencode($target_url);
                ?>
                <img src="<?= $qr_code_url ?>" alt="QR Code Lapor" style="width: 240px; height: 240px; display: block;">
            </div>
            <div class="mt-3">
                <span class="badge bg-dark rounded-pill px-4 py-2 fs-6 outfit fw-bold">
                    <i class="bi bi-camera me-1.5"></i> SCAN DISINI DENGAN KAMERA HP
                </span>
                <p class="text-muted extra-small mt-2 mb-0">
                    Bisa diakses langsung tanpa login &bull; Mendukung laporan foto &amp; anonim (rahasia)
                </p>
            </div>
        </div>

        <!-- 3 Simple Steps -->
        <div class="row g-2 text-start">
            <div class="col-4">
                <div class="step-box h-100">
                    <span class="fw-bold text-success outfit fs-4 d-block">01</span>
                    <strong class="text-dark d-block small mb-1">Scan QR Code</strong>
                    <small class="text-muted extra-small">Buka kamera HP dan arahkan ke barcode di atas.</small>
                </div>
            </div>
            <div class="col-4">
                <div class="step-box h-100">
                    <span class="fw-bold text-success outfit fs-4 d-block">02</span>
                    <strong class="text-dark d-block small mb-1">Foto &amp; Pilih Lokasi</strong>
                    <small class="text-muted extra-small">Ambil foto bukti kondisi sampah atau kerusakan.</small>
                </div>
            </div>
            <div class="col-4">
                <div class="step-box h-100">
                    <span class="fw-bold text-success outfit fs-4 d-block">03</span>
                    <strong class="text-dark d-block small mb-1">Kirim Laporan</strong>
                    <small class="text-muted extra-small">Laporan masuk seketika ke tim petugas sekolah.</small>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="pt-3 border-top mt-3 text-center">
            <small class="text-muted extra-small fw-semibold d-block">
                Tautan Langsung: <span class="text-dark fw-bold"><?= $target_url ?></span>
            </small>
            <small class="text-secondary extra-small">
                Mari bersama rawat dan jaga kenyamanan lingkungan SMAN 4 Tasikmalaya
            </small>
        </div>
    </div>

</body>
</html>
