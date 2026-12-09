<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title><?= htmlspecialchars($judul ?? 'Laporan Berhasil Terkirim') ?> - SMAN 4 Tasikmalaya</title>
    <link rel="icon" type="image/png" href="<?= base_url('assets/logo_sasti_baru.png') ?>">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 & Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        * {
            -webkit-tap-highlight-color: transparent;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #f1f5f9;
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem 1rem;
            margin: 0;
        }

        .outfit { font-family: 'Outfit', sans-serif; }

        .sukses-card {
            background: #ffffff;
            border-radius: 26px;
            border: 1px solid rgba(226, 232, 240, 0.9);
            box-shadow: 0 15px 35px -10px rgba(16, 185, 129, 0.2);
            max-width: 480px;
            width: 100%;
            padding: 2rem 1.4rem;
            text-align: center;
        }

        @media (min-width: 576px) {
            .sukses-card {
                padding: 2.5rem 2rem;
            }
        }

        .icon-circle {
            width: 76px;
            height: 76px;
            border-radius: 50%;
            background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
            color: #059669;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 2.6rem;
            margin-bottom: 1.15rem;
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.25);
            animation: popCheck 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        @keyframes popCheck {
            0% { transform: scale(0.5); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }

        .ref-box {
            background: #f8fafc;
            border: 1.5px dashed #cbd5e1;
            border-radius: 16px;
            padding: 1rem 1.15rem;
            margin: 1.25rem 0;
        }

        .btn-action-primary {
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
            color: #ffffff;
            border: none;
            font-weight: 800;
            border-radius: 50px;
            padding: 0.9rem 1.5rem;
            transition: all 0.2s;
            font-size: 1rem;
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.35);
        }
        .btn-action-primary:active {
            transform: scale(0.98);
        }
        .btn-action-primary:hover {
            color: #ffffff;
            box-shadow: 0 10px 24px rgba(16, 185, 129, 0.45);
        }
    </style>
</head>
<body>

    <div class="sukses-card">
        <div class="icon-circle">
            <i class="bi bi-check-lg"></i>
        </div>

        <h2 class="fw-bold mb-1 outfit text-dark fs-3">Laporan Terkirim!</h2>
        <p class="text-muted small mb-3" style="font-size: 0.82rem; line-height: 1.45;">
            Terima kasih atas kepedulian Anda. Laporan telah otomatis masuk ke sistem supervisi dan dashboard Kepala Sekolah.
        </p>

        <?php if (!empty($info_lapor)): ?>
        <div class="ref-box text-start">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-muted extra-small text-uppercase fw-bold" style="font-size: 0.68rem;">ID Laporan</span>
                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2.5 py-1 fw-bold" style="font-size: 0.75rem;">
                    <?= htmlspecialchars($info_lapor['ref'] ?? 'LAP-' . date('mdHis')) ?>
                </span>
            </div>
            <div class="d-flex align-items-center justify-content-between mb-1.5">
                <span class="text-muted extra-small" style="font-size: 0.75rem;">Area / Lokasi:</span>
                <span class="fw-bold text-dark extra-small text-end" style="font-size: 0.8rem;">
                    <?= htmlspecialchars($info_lapor['area'] ?? 'Area Sekolah') ?>
                </span>
            </div>
            <div class="d-flex align-items-center justify-content-between">
                <span class="text-muted extra-small" style="font-size: 0.75rem;">Pelapor:</span>
                <span class="text-secondary extra-small fw-semibold" style="font-size: 0.8rem;">
                    <?= htmlspecialchars($info_lapor['nama'] ?? 'Warga Sekolah') ?>
                </span>
            </div>
        </div>
        <?php endif; ?>

        <div class="d-grid gap-2 mt-4">
            <a href="<?= base_url('lapor') ?>" class="btn btn-action-primary outfit">
                <i class="bi bi-plus-circle me-1.5"></i> Buat Laporan Baru
            </a>
            <a href="<?= base_url() ?>" class="btn btn-outline-secondary rounded-pill py-2.5 fw-semibold small">
                <i class="bi bi-house me-1"></i> Kembali ke Beranda
            </a>
        </div>

        <p class="text-muted extra-small mt-4 mb-0" style="font-size: 0.72rem;">
            SMAN 4 Tasikmalaya &bull; SASTI SIAGA PATAS
        </p>
    </div>

</body>
</html>