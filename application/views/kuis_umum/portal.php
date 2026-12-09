<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Ujian Terbuka & Kuis Eksternal - SMAN 4 Tasikmalaya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Outfit:wght@400;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --brand-primary: #057a55;
            --brand-dark: #0f172a;
            --brand-surface: #f8fafc;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f1f5f9;
            color: #334155;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .outfit {
            font-family: 'Outfit', sans-serif;
        }

        .hero-banner {
            background: linear-gradient(135deg, #064e3b 0%, #057a55 50%, #0d9488 100%);
            color: white;
            padding: 3.5rem 1rem 4rem;
            position: relative;
            overflow: hidden;
        }

        .hero-banner::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            border-radius: 50%;
        }

        .card-custom {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.03);
            background: white;
            transition: all 0.25s ease;
        }

        .card-custom:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 30px -10px rgba(5, 122, 85, 0.15);
        }

        .search-box {
            margin-top: -2.5rem;
            position: relative;
            z-index: 10;
        }

        .badge-status-active {
            background: rgba(16, 185, 129, 0.12);
            color: #059669;
            border: 1px solid rgba(16, 185, 129, 0.25);
        }

        .badge-status-upcoming {
            background: rgba(245, 158, 11, 0.12);
            color: #d97706;
            border: 1px solid rgba(245, 158, 11, 0.25);
        }

        .badge-status-ended {
            background: rgba(100, 116, 139, 0.12);
            color: #64748b;
            border: 1px solid rgba(100, 116, 139, 0.25);
        }

        .btn-brand {
            background: var(--brand-primary);
            color: white;
            border-radius: 50rem;
            font-weight: 700;
            padding: 0.65rem 1.5rem;
            border: none;
            transition: all 0.2s;
        }

        .btn-brand:hover {
            background: #046c4e;
            color: white;
            box-shadow: 0 8px 15px -3px rgba(5, 122, 85, 0.35);
        }
    </style>
</head>

<body>

    <!-- Header Navbar -->
    <nav class="navbar navbar-dark" style="background: #064e3b;">
        <div class="container d-flex justify-content-between align-items-center py-2">
            <a class="navbar-brand d-flex align-items-center gap-2 m-0" href="<?= site_url('kuis_umum') ?>">
                <div class="bg-white rounded-3 p-1.5 d-flex align-items-center justify-content-center"
                    style="width: 36px; height: 36px;">
                    <i class="bi bi-award-fill text-success fs-5"></i>
                </div>
                <div>
                    <div class="fw-black outfit lh-1" style="font-size: 1.1rem; letter-spacing: -0.3px;">SMAN 4
                        TASIKMALAYA</div>
                    <div class="small opacity-75" style="font-size: 0.65rem; letter-spacing: 0.5px;">PORTAL UJIAN & KUIS
                        TERBUKA</div>
                </div>
            </a>
            <a href="<?= site_url('auth') ?>" class="btn btn-sm btn-outline-light rounded-pill px-3 fw-bold"
                style="font-size: 0.75rem;">
                <i class="bi bi-box-arrow-in-right me-1"></i> Portal Siswa / Guru SMAN 4
            </a>
        </div>
    </nav>

    <!-- Hero Banner -->
    <header class="hero-banner text-center">
        <div class="container position-relative">
            <span
                class="badge bg-white bg-opacity-20 text-white rounded-pill px-3 py-1.5 fw-semibold mb-3 border border-white border-opacity-25"
                style="font-size: 0.75rem;">
                <i class="bi bi-globe2 me-1"></i> Akses Peserta Eksternal / Calon Siswa / Umum
            </span>
            <h1 class="outfit fw-bold display-6 mb-2">Portal Kuis & Ujian Terbuka</h1>
            <p class="opacity-90 mx-auto mb-0" style="max-width: 620px; font-size: 0.95rem;">
                Fasilitas ujian online mandiri untuk peserta umum, lomba, try out, dan seleksi eksternal tanpa perlu
                akun siswa tetap SMAN 4 Tasikmalaya.
            </p>
        </div>
    </header>

    <main class="container mb-5 flex-grow-1">

        <!-- Quick Access Card -->
        <div class="row justify-content-center search-box mb-4">
            <div class="col-12 col-md-9 col-lg-7">
                <div class="card card-custom p-3 p-sm-4 shadow">
                    <form action="<?= site_url('kuis_umum/cari') ?>" method="POST" class="d-flex flex-column gap-2">
                        <label class="fw-bold small text-dark mb-0">
                            <i class="bi bi-key-fill text-warning me-1"></i> Punya Kode Kuis, Token, atau ID Ujian?
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0 ps-3">
                                <i class="bi bi-hash text-muted"></i>
                            </span>
                            <input type="text" name="kode"
                                class="form-control border-0 bg-light py-2.5 font-monospace text-uppercase"
                                placeholder="Masukkan ID Kuis atau Token (cth: 423 atau KUIS01)" required>
                            <button class="btn btn-brand px-4" type="submit">
                                <i class="bi bi-arrow-right-circle-fill me-1"></i> Buka Ujian
                            </button>
                        </div>
                        <small class="text-muted" style="font-size: 0.72rem;">
                            *Kode/link ujian biasanya dibagikan oleh guru mata pelajaran atau panitia lomba.
                        </small>
                    </form>
                </div>
            </div>
        </div>

        <!-- Flash Message -->
        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger border-0 rounded-4 shadow-sm mb-4 d-flex align-items-center gap-3">
                <i class="bi bi-exclamation-octagon-fill fs-3 text-danger"></i>
                <div class="small fw-semibold"><?= $this->session->flashdata('error') ?></div>
            </div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success border-0 rounded-4 shadow-sm mb-4 d-flex align-items-center gap-3">
                <i class="bi bi-check-circle-fill fs-3 text-success"></i>
                <div class="small fw-semibold"><?= $this->session->flashdata('success') ?></div>
            </div>
        <?php endif; ?>

        <!-- Section: Daftar Kuis Publik Aktif -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="outfit fw-bold text-dark mb-0">Kuis & Ujian Terbuka Tersedia</h4>
                <small class="text-muted">Pilih ujian di bawah ini untuk mendaftar dan mulai mengerjakan</small>
            </div>
            <span class="badge bg-white text-dark border rounded-pill px-3 py-2 fw-bold">
                <?= count($kuis_publik ?? []) ?> Ujian Terbuka
            </span>
        </div>

        <?php if (empty($kuis_publik)): ?>
            <div class="card card-custom text-center p-5">
                <div class="bg-light rounded-circle d-inline-flex p-4 mx-auto mb-3 text-muted">
                    <i class="bi bi-journal-x fs-1"></i>
                </div>
                <h5 class="fw-bold text-dark">Belum Ada Kuis Terbuka dalam Daftar</h5>
                <p class="text-muted small mx-auto mb-4" style="max-width: 480px;">
                    Ujian umum yang bersifat khusus atau menggunakan tautan langsung dapat dibuka melalui form pencarian
                    kode/ID di atas.
                </p>
                <div>
                    <a href="<?= site_url('auth') ?>" class="btn btn-outline-secondary rounded-pill px-4 fw-bold btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Halaman Login Utama
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="row g-3">
                <?php foreach ($kuis_publik as $k):
                    $now = date('Y-m-d H:i:s');
                    $is_active = (empty($k->waktu_mulai) || $now >= $k->waktu_mulai) && (empty($k->waktu_selesai) || $now <= $k->waktu_selesai);
                    $is_ended = !empty($k->waktu_selesai) && $now > $k->waktu_selesai;
                    $is_upcoming = !empty($k->waktu_mulai) && $now < $k->waktu_mulai;
                    ?>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card card-custom h-100 p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span
                                    class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill px-2.5 py-1 fw-bold"
                                    style="font-size: 0.68rem;">
                                    <i class="bi bi-globe2 me-1"></i> Terbuka Umum
                                </span>
                                <?php if ($is_active): ?>
                                    <span class="badge badge-status-active rounded-pill px-2.5 py-1 fw-bold"
                                        style="font-size: 0.68rem;">
                                        <i class="bi bi-record-fill me-1 text-success"></i> Aktif Berlangsung
                                    </span>
                                <?php elseif ($is_upcoming): ?>
                                    <span class="badge badge-status-upcoming rounded-pill px-2.5 py-1 fw-bold"
                                        style="font-size: 0.68rem;">
                                        <i class="bi bi-clock-fill me-1"></i> Segera Mulai
                                    </span>
                                <?php else: ?>
                                    <span class="badge badge-status-ended rounded-pill px-2.5 py-1 fw-bold"
                                        style="font-size: 0.68rem;">
                                        <i class="bi bi-check2-all me-1"></i> Telah Berakhir
                                    </span>
                                <?php endif; ?>
                            </div>

                            <h5 class="fw-bold text-dark mb-1 lh-sm outfit"><?= htmlspecialchars($k->judul) ?></h5>
                            <div class="text-muted small mb-3" style="font-size: 0.78rem;">
                                <i class="bi bi-book me-1"></i><?= htmlspecialchars($k->nama_mapel ?? 'Ujian Umum') ?>
                                <?php if (!empty($k->guru_namalengkap)): ?>
                                    &bull; <i class="bi bi-person me-1"></i><?= htmlspecialchars($k->guru_namalengkap) ?>
                                <?php endif; ?>
                            </div>

                            <?php if (!empty($k->deskripsi) || !empty($k->deskripsi_publik)): ?>
                                <p class="text-secondary small mb-3"
                                    style="font-size: 0.8rem; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                    <?= htmlspecialchars($k->deskripsi_publik ?: $k->deskripsi) ?>
                                </p>
                            <?php endif; ?>

                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <div class="text-muted small" style="font-size: 0.75rem;">
                                    <div><i class="bi bi-hourglass-split me-1 text-warning"></i><?= (int) $k->durasi_menit ?>
                                        Menit</div>
                                    <div><i
                                            class="bi bi-calendar-event me-1 text-secondary"></i><?= !empty($k->waktu_mulai) ? date('d M Y, H:i', strtotime($k->waktu_mulai)) : 'Bebas' ?>
                                    </div>
                                </div>
                                <?php if ($is_active): ?>
                                    <a href="<?= site_url('kuis_umum/ikut/' . $k->id) ?>" class="btn btn-brand btn-sm px-3 py-2">
                                        <i class="bi bi-play-circle me-1"></i> Ikuti Ujian
                                    </a>
                                <?php elseif ($is_upcoming): ?>
                                    <a href="<?= site_url('kuis_umum/ikut/' . $k->id) ?>" class="btn btn-outline-primary btn-sm px-3 py-2">
                                        <i class="bi bi-clock-history me-1"></i> Ruang Tunggu
                                    </a>
                                <?php else: ?>
                                    <button class="btn btn-secondary btn-sm px-3 py-2" disabled style="opacity: 0.65;">
                                        <i class="bi bi-x-circle me-1"></i> Berakhir
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </main>

    <!-- Footer -->
    <footer class="py-4 bg-white border-top text-center text-muted small mt-auto">
        <div class="container">
            <div>&copy; <?= date('Y') ?> <strong>SMAN 4 Tasikmalaya</strong>. Sistem Aplikasi Sekolah Terintegrasi
                (SASTI).</div>
            <div class="opacity-75" style="font-size: 0.75rem;">Jl. Letkol RE. Djaelani Tasikmalaya, Jawa Barat
            </div>
        </div>
    </footer>

</body>

</html>