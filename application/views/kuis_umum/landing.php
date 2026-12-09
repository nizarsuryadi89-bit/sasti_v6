<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($kuis->judul) ?> - CBT Terbuka SMAN 4 Tasikmalaya</title>
    <link rel="icon" href="<?= base_url('assets/logo_patas.png') ?>" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #002366 50%, #1e3a8a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px 12px;
            color: #334155;
        }
        .cbt-card {
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
            max-width: 600px;
            width: 100%;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .cbt-header {
            background: linear-gradient(135deg, #002366 0%, #0d47a1 100%);
            color: #ffffff;
            padding: 28px 24px;
            text-align: center;
            position: relative;
        }
        .cbt-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, #f59e0b, #38bdf8, #10b981);
        }
        .nav-pills .nav-link {
            border-radius: 50px;
            font-weight: 700;
            color: #64748b;
            padding: 10px 20px;
            font-size: 0.9rem;
            transition: all 0.2s ease;
        }
        .nav-pills .nav-link.active {
            background: #002366;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(0, 35, 102, 0.25);
        }
        .form-control {
            border-radius: 14px;
            padding: 12px 16px;
            font-size: 0.95rem;
            border: 1.5px solid #e2e8f0;
            transition: all 0.2s ease;
        }
        .form-control:focus {
            border-color: #002366;
            box-shadow: 0 0 0 4px rgba(0, 35, 102, 0.1);
        }
        .btn-cbt {
            background: linear-gradient(135deg, #002366 0%, #1e40af 100%);
            color: #ffffff;
            border-radius: 14px;
            padding: 14px 20px;
            font-weight: 700;
            font-size: 1rem;
            border: none;
            transition: all 0.2s ease;
        }
        .btn-cbt:hover {
            background: linear-gradient(135deg, #0d47a1 0%, #1d4ed8 100%);
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(0, 35, 102, 0.3);
        }
        .badge-pill {
            border-radius: 50px;
            padding: 6px 14px;
            font-weight: 700;
            font-size: 0.8rem;
        }
    </style>
</head>
<body>

<div class="cbt-card">
    <!-- Header -->
    <div class="cbt-header">
        <div class="d-flex align-items-center justify-content-center gap-2 mb-2">
            <img src="<?= base_url('assets/logo_patas.png') ?>" alt="Logo SMAN 4" style="height: 48px;">
            <div class="text-start">
                <span class="badge bg-warning text-dark badge-pill text-uppercase">CBT Siswa Umum / Eksternal</span>
                <div class="small opacity-75">SMA Negeri 4 Tasikmalaya</div>
            </div>
        </div>
        <h4 class="fw-bold mb-1 mt-2 text-white"><?= htmlspecialchars($kuis->judul) ?></h4>
        <?php if (!empty($kuis->deskripsi)): ?>
            <p class="small text-white-50 mb-3"><?= htmlspecialchars($kuis->deskripsi) ?></p>
        <?php endif; ?>

        <!-- Info Badges -->
        <div class="d-flex justify-content-center gap-2 flex-wrap mt-2">
            <span class="badge bg-white bg-opacity-10 text-white border border-white border-opacity-25 badge-pill">
                <i class="bi bi-clock me-1"></i> Durasi: <?= $kuis->durasi_menit ?> Menit
            </span>
            <span class="badge bg-white bg-opacity-10 text-white border border-white border-opacity-25 badge-pill">
                <i class="bi bi-question-circle me-1"></i> <?= $total_soal ?> Butir Soal
            </span>
            <span class="badge bg-white bg-opacity-10 text-white border border-white border-opacity-25 badge-pill">
                <i class="bi bi-people me-1"></i> <?= $total_peserta ?> Peserta
            </span>
        </div>
    </div>

    <div class="p-4 p-md-5">
        <!-- Flash Alerts -->
        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger rounded-4 border-0 shadow-sm d-flex align-items-center mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill fs-5 me-2 flex-shrink-0"></i>
                <div class="small"><?= $this->session->flashdata('error') ?></div>
            </div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success rounded-4 border-0 shadow-sm d-flex align-items-center mb-4" role="alert">
                <i class="bi bi-check-circle-fill fs-5 me-2 flex-shrink-0"></i>
                <div class="small"><?= $this->session->flashdata('success') ?></div>
            </div>
        <?php endif; ?>

        <!-- Banner Info Jadwal Pelaksanaan Ujian -->
        <?php if (!$is_started && !empty($kuis->waktu_mulai)): ?>
            <div class="alert alert-primary border-0 rounded-4 shadow-sm mb-4 d-flex align-items-center" style="background: #eff6ff; border-left: 4px solid #3b82f6 !important;">
                <i class="bi bi-clock-history fs-3 text-primary me-3 flex-shrink-0"></i>
                <div class="small">
                    <strong class="text-dark d-block">Ujian Dijadwalkan Mulai: <?= date('d M Y, H:i', strtotime($kuis->waktu_mulai)) ?> WIB</strong>
                    <span class="text-secondary">Anda dapat mendaftar sekarang untuk mengamankan Nomor Peserta. Ruang pengerjaan akan dibuka sesuai jadwal di atas.</span>
                </div>
            </div>
        <?php elseif ($is_ended): ?>
            <div class="alert alert-danger border-0 rounded-4 shadow-sm mb-4 d-flex align-items-center">
                <i class="bi bi-x-circle-fill fs-3 text-danger me-3 flex-shrink-0"></i>
                <div class="small">
                    <strong class="d-block">Pendaftaran Ujian Ditutup</strong>
                    <span>Pelaksanaan kuis ini telah berakhir pada <?= date('d M Y, H:i', strtotime($kuis->waktu_selesai)) ?> WIB. Pendaftaran peserta baru tidak lagi tersedia.</span>
                </div>
            </div>
        <?php endif; ?>

        <!-- Nav Pills (Daftar / Masuk) -->
        <ul class="nav nav-pills nav-fill bg-light p-1 rounded-pill mb-4" id="cbtTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="daftar-tab" data-bs-toggle="pill" data-bs-target="#daftar-pane" type="button" role="tab" aria-selected="true">
                    <i class="bi bi-person-plus-fill me-1"></i> Daftar Peserta Baru
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="masuk-tab" data-bs-toggle="pill" data-bs-target="#masuk-pane" type="button" role="tab" aria-selected="false">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Sudah Punya Akun
                </button>
            </li>
        </ul>

        <div class="tab-content" id="cbtTabContent">
            <!-- TAB 1: FORM PENDAFTARAN -->
            <div class="tab-pane fade show active" id="daftar-pane" role="tabpanel" tabindex="0">
                <form action="<?= base_url('kuis_umum/daftar') ?>" method="POST">
                    <input type="hidden" name="kuis_id" value="<?= $kuis->id ?>">

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Nama Lengkap Peserta <span class="text-danger">*</span></label>
                        <input type="text" name="nama_lengkap" class="form-control" placeholder="Contoh: Muhammad Fajar" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Asal Sekolah / SMP / MTs <span class="text-danger">*</span></label>
                        <input type="text" name="asal_sekolah" class="form-control" placeholder="Contoh: SMP Negeri 1 Tasikmalaya" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-7">
                            <label class="form-label small fw-bold text-dark">No. WhatsApp Aktif <span class="text-danger">*</span></label>
                            <input type="tel" name="no_wa" class="form-control" placeholder="08xxxxxxxxxx" required>
                            <small class="text-muted" style="font-size: 0.72rem;">Digunakan untuk login & pengumuman</small>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-bold text-dark">Email (Opsional)</label>
                            <input type="email" name="email" class="form-control" placeholder="nama@email.com">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-dark">Buat Kata Sandi / PIN <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control" placeholder="Ketik kata sandi untuk masuk kembali" required>
                    </div>

                    <?php if ($is_ended): ?>
                        <button type="button" class="btn btn-secondary w-100 shadow-sm" disabled style="opacity: 0.65; cursor: not-allowed;">
                            <span>Pendaftaran Ditutup (Waktu Berakhir)</span>
                        </button>
                    <?php else: ?>
                        <button type="submit" class="btn btn-cbt w-100 shadow-sm d-flex align-items-center justify-content-center gap-2">
                            <span>Daftar & Lanjut ke Ruang Kuis</span>
                            <i class="bi bi-arrow-right"></i>
                        </button>
                    <?php endif; ?>
                </form>
            </div>

            <!-- TAB 2: FORM LOGIN -->
            <div class="tab-pane fade" id="masuk-pane" role="tabpanel" tabindex="0">
                <form action="<?= base_url('kuis_umum/login') ?>" method="POST">
                    <input type="hidden" name="kuis_id" value="<?= $kuis->id ?>">

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">No. WhatsApp / Nomor Peserta <span class="text-danger">*</span></label>
                        <input type="text" name="identitas" class="form-control" placeholder="Masukkan No. WA atau Nomor Peserta" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-dark">Kata Sandi / PIN <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan kata sandi saat mendaftar" required>
                    </div>

                    <button type="submit" class="btn btn-cbt w-100 shadow-sm d-flex align-items-center justify-content-center gap-2">
                        <span>Masuk ke Ruang Kuis</span>
                        <i class="bi bi-box-arrow-in-right"></i>
                    </button>
                </form>
            </div>
        </div>

        <div class="text-center mt-4 pt-3 border-top">
            <small class="text-muted">
                &copy; <?= date('Y') ?> SMAN 4 Tasikmalaya &bull; SASTI Smart School
            </small>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

