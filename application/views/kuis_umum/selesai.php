<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ujian Selesai - <?= htmlspecialchars($kuis->judul) ?></title>
    <link rel="icon" href="<?= base_url('assets/logo_patas.png') ?>" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #002366 50%, #1e3a8a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            color: #334155;
        }
        .selesai-card {
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
            max-width: 620px;
            width: 100%;
            overflow: hidden;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .selesai-header {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #ffffff;
            padding: 36px 24px;
            position: relative;
        }
        .skor-box {
            background: #f8fafc;
            border: 2px dashed #cbd5e1;
            border-radius: 20px;
            padding: 24px;
            margin: 24px 0;
        }
        .skor-value {
            font-family: 'JetBrains Mono', monospace;
            font-size: 3.5rem;
            font-weight: 800;
            color: #002366;
            line-height: 1;
        }
    </style>
</head>
<body>

<div class="selesai-card">
    <div class="selesai-header">
        <div class="d-inline-flex align-items-center justify-content-center bg-white text-success rounded-circle shadow mb-3" style="width: 72px; height: 72px;">
            <i class="bi bi-check2-circle fs-1"></i>
        </div>
        <h3 class="fw-bold text-white mb-1">Ujian Selesai!</h3>
        <p class="small text-white-50 mb-0">Jawaban Anda berhasil dikirim ke server CBT SMAN 4 Tasikmalaya</p>
    </div>

    <div class="p-4 p-md-5">
        <!-- Informasi Peserta -->
        <div class="card border-0 bg-light rounded-4 p-3 mb-4 text-start">
            <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-2">
                <span class="small text-muted fw-bold text-uppercase">Data Peserta Ujian</span>
                <span class="badge bg-primary rounded-pill"><?= htmlspecialchars($peserta->nomor_peserta) ?></span>
            </div>
            <div class="row g-2 small">
                <div class="col-sm-6">
                    <span class="text-muted d-block">Nama Lengkap:</span>
                    <strong class="text-dark"><?= htmlspecialchars($peserta->nama_lengkap) ?></strong>
                </div>
                <div class="col-sm-6">
                    <span class="text-muted d-block">Asal Sekolah:</span>
                    <strong class="text-dark"><?= htmlspecialchars($peserta->asal_sekolah) ?></strong>
                </div>
                <div class="col-12 mt-2">
                    <span class="text-muted d-block">Kuis Diikuti:</span>
                    <strong class="text-dark"><?= htmlspecialchars($kuis->judul) ?></strong>
                </div>
            </div>
        </div>

        <!-- TAMPILKAN NILAI (JIKA DIIZINKAN OLEH GURU) -->
        <?php if ($tampilkan_nilai): ?>
            <div class="skor-box">
                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1 fw-bold text-uppercase mb-2">
                    Perolehan Skor Akhir
                </span>
                <div class="skor-value my-2">
                    <?= number_format((float)($hasil->skor ?? 0), 1) ?>
                </div>
                <div class="small text-muted">
                    Total Jawaban Benar: <strong><?= $hasil->jawaban_benar ?? 0 ?> Soal</strong>
                </div>
            </div>
        <?php else: ?>
            <!-- NILAI DISEMBUNYIKAN -->
            <div class="alert alert-info rounded-4 border-0 p-4 mb-4 text-start d-flex align-items-start gap-3">
                <i class="bi bi-shield-check fs-3 text-info flex-shrink-0"></i>
                <div class="small">
                    <strong class="text-dark d-block mb-1">Pengumuman Skor & Hasil Akhir</strong>
                    Hasil pengerjaan Anda telah tersimpan dengan aman. Nilai/skor ujian disembunyikan oleh pihak panitia dan akan diumumkan secara resmi pada waktu yang telah ditentukan.
                </div>
            </div>
        <?php endif; ?>

        <a href="<?= base_url('kuis_umum/logout/' . $kuis->id) ?>" class="btn btn-outline-secondary w-100 py-3 rounded-pill fw-bold">
            <i class="bi bi-box-arrow-right me-1"></i> Keluar dari Sesi
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

