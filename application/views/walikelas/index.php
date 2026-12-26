<div class="container-fluid px-3 px-md-4 py-4">
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 rounded-4 shadow-sm mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-check-circle-fill fs-4 me-2 text-success"></i>
                <div class="fw-semibold"><?= $this->session->flashdata('success') ?></div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 rounded-4 shadow-sm mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-exclamation-octagon-fill fs-4 me-2 text-danger"></i>
                <div class="fw-semibold"><?= $this->session->flashdata('error') ?></div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- 1. HERO BANNER: INFORMASI KELAS & NAVIGASI CEPAT -->
    <?php
    $header_foto_file = !empty($rombel->header_foto) ? basename((string) $rombel->header_foto) : '';
    $header_foto_url = ($header_foto_file !== '' && file_exists(FCPATH . 'assets/uploads/header_kelas/' . $header_foto_file))
        ? base_url('assets/uploads/header_kelas/' . $header_foto_file)
        : '';
    $header_posisi_raw = !empty($rombel->header_posisi) ? (string) $rombel->header_posisi : '50%';
    $header_posisi_num = max(0, min(100, (int) str_replace('%', '', $header_posisi_raw)));
    $header_posisi_css = $header_posisi_num . '%';
    ?>
    <style>
        .wk-hero-card {
            background: radial-gradient(circle at 90% 10%, rgba(255,255,255,0.15) 0%, rgba(255,255,255,0) 50%), linear-gradient(135deg, #1e3a8a 0%, #2563eb 50%, #3b82f6 100%);
            position: relative;
            z-index: 10;
            transition: min-height 0.25s ease;
        }
        .wk-hero-card.has-cover {
            min-height: 235px;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
        }
        .wk-hero-bg-layer {
            position: absolute;
            inset: 0;
            border-radius: inherit;
            overflow: hidden;
            pointer-events: none;
            z-index: 0;
        }
        .wk-hero-bg-img {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center <?= htmlspecialchars($header_posisi_css) ?>;
            transform: scale(1.01);
            transition: background-position 0.2s ease, opacity 0.3s ease;
        }
        .wk-hero-bg-scrim {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(11, 24, 58, 0.36) 0%, rgba(11, 24, 58, 0.68) 58%, rgba(11, 24, 58, 0.9) 100%);
        }
        .wk-hero-content {
            position: relative;
            z-index: 2;
        }
        .wk-hero-card.has-cover h2,
        .wk-hero-card.has-cover p {
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.45);
        }
        .wk-header-action-pill {
            background: rgba(15, 23, 42, 0.42);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.28);
            color: #ffffff;
            transition: all 0.2s ease;
        }
        .wk-header-action-pill:hover {
            background: rgba(15, 23, 42, 0.68);
            color: #ffffff;
            border-color: rgba(255, 255, 255, 0.55);
            transform: translateY(-1px);
        }
        .wk-preview-stage {
            position: relative;
            width: 100%;
            height: 190px;
            border-radius: 16px;
            overflow: hidden;
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 50%, #3b82f6 100%);
            border: 1px solid #e2e8f0;
        }
        .wk-preview-stage-img {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center 50%;
        }
        .wk-preview-stage-scrim {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(11, 24, 58, 0.3) 0%, rgba(11, 24, 58, 0.72) 70%, rgba(11, 24, 58, 0.9) 100%);
        }
        .wk-dropzone {
            border: 2px dashed #cbd5e1;
            border-radius: 14px;
            padding: 18px;
            text-align: center;
            background: #f8fafc;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .wk-dropzone:hover,
        .wk-dropzone.is-dragover {
            border-color: #2563eb;
            background: #eff6ff;
        }
    </style>

    <div id="wkHeroCard" class="card border-0 rounded-4 shadow-sm mb-4 wk-hero-card <?= $header_foto_url !== '' ? 'has-cover' : '' ?>">
        <div class="wk-hero-bg-layer">
            <div id="wkHeroBgImg" class="wk-hero-bg-img" style="<?= $header_foto_url !== '' ? 'background-image: url(\'' . htmlspecialchars($header_foto_url, ENT_QUOTES, 'UTF-8') . '\'); background-position: center ' . htmlspecialchars($header_posisi_css, ENT_QUOTES, 'UTF-8') . ';' : 'display:none;' ?>"></div>
            <div id="wkHeroBgScrim" class="wk-hero-bg-scrim" style="<?= $header_foto_url !== '' ? '' : 'display:none;' ?>"></div>
        </div>

        <div class="card-body p-4 text-white wk-hero-content">
            <!-- Row Atas: Judul Kelas & Tombol Utama Raport + Upload Foto Header -->
            <div class="row align-items-center g-3 mb-3">
                <div class="col-md-7 col-lg-7">
                    <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                        <span class="badge bg-warning text-dark fw-bold px-3 py-1 rounded-pill shadow-sm">
                            <i class="bi bi-mortarboard-fill me-1"></i> Kelas <?= htmlspecialchars($rombel->rombel_nama) ?>
                        </span>
                        <span class="badge bg-white bg-opacity-25 text-white fw-medium px-3 py-1 rounded-pill">
                            <i class="bi bi-calendar3 me-1"></i> TA <?= htmlspecialchars($rombel->tahun_ajaran ?? '2026/2027') ?>
                        </span>
                        <span class="badge bg-white bg-opacity-25 text-white fw-medium px-3 py-1 rounded-pill">
                            Kurikulum Merdeka
                        </span>
                    </div>

                    <h2 class="fw-bold mb-1 text-white">Dashboard Wali Kelas</h2>
                    <p class="text-white text-opacity-90 mb-0 small">
                        Pusat pemantauan terpadu presensi harian, kedisiplinan, jurnal kewalikelasan, dan progres nilai raport kelas binaan.
                    </p>
                </div>

                <div class="col-md-5 col-lg-5 text-md-end">
                    <div class="d-inline-flex flex-wrap justify-content-md-end align-items-center gap-2">
                        <button type="button" id="btnLihatHeaderFoto"
                            class="btn btn-sm rounded-pill px-3 py-2 fw-semibold wk-header-action-pill <?= $header_foto_url === '' ? 'd-none' : '' ?>"
                            data-bs-toggle="modal" data-bs-target="#modalLihatHeaderKelas"
                            title="Lihat foto header kelas ukuran penuh">
                            <i class="bi bi-arrows-fullscreen"></i>
                        </button>
                        <button type="button"
                            class="btn btn-sm rounded-pill px-3 py-2 fw-semibold wk-header-action-pill d-inline-flex align-items-center gap-1"
                            data-bs-toggle="modal" data-bs-target="#modalUploadHeaderKelas">
                            <i class="bi bi-camera-fill"></i>
                            <span id="wkBtnHeaderLabel"><?= $header_foto_url !== '' ? 'Ganti Header' : 'Foto Header' ?></span>
                        </button>
                        <a href="<?= base_url('raport') ?>" class="btn btn-warning rounded-pill px-4 py-2 fw-bold shadow-sm d-inline-flex align-items-center gap-2 text-dark">
                            <i class="bi bi-file-earmark-bar-graph-fill fs-5"></i>
                            <span>Raport PSAS & PSAT</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Row Bawah: Info Wali Kelas & Navigasi Cepat Pendukung -->
            <div class="pt-3 border-top border-white border-opacity-20 d-flex flex-wrap align-items-center justify-content-between gap-3">
                <!-- Identitas Wali Kelas -->
                <div class="d-flex align-items-center gap-2">
                    <div class="bg-white rounded-circle d-flex align-items-center justify-content-center text-primary shadow-sm" style="width: 40px; height: 40px; font-weight: 700;">
                        <i class="bi bi-person-badge-fill fs-5"></i>
                    </div>
                    <div>
                        <div class="small text-white text-opacity-75" style="font-size: 0.72rem; line-height: 1;">WALI KELAS</div>
                        <div class="fw-bold text-white small"><?= htmlspecialchars($wali_guru->guru_namalengkap ?? $this->session->userdata('nama') ?? 'Wali Kelas') ?></div>
                        <div class="text-white text-opacity-75" style="font-size: 0.7rem;">NIP. <?= htmlspecialchars($wali_guru->guru_nip ?? $this->session->userdata('username') ?? '-') ?></div>
                    </div>
                </div>

                <!-- Navigasi Cepat Pendukung -->
                <div class="d-flex flex-wrap gap-2">
                    <a href="<?= base_url('walikelas/progress_nilai') ?>" class="btn btn-sm btn-outline-light rounded-pill px-3 py-1 bg-white bg-opacity-10 border-white border-opacity-25 text-white fw-medium d-inline-flex align-items-center gap-1">
                        <i class="bi bi-graph-up"></i>
                        <span>Progress Nilai</span>
                    </a>
                    <a href="<?= base_url('walikelas/portofolio') ?>" class="btn btn-sm btn-outline-light rounded-pill px-3 py-1 bg-white bg-opacity-10 border-white border-opacity-25 text-white fw-medium d-inline-flex align-items-center gap-1">
                        <i class="bi bi-collection-fill"></i>
                        <span>Rekap Portofolio</span>
                    </a>
                    <div class="btn-group">
                        <button type="button" class="btn btn-sm btn-outline-light rounded-pill px-3 py-1 bg-white bg-opacity-10 border-white border-opacity-25 text-white fw-medium dropdown-toggle d-inline-flex align-items-center gap-1" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-table"></i>
                            <span>Cek Leger</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3" style="z-index: 1060;">
                            <li><h6 class="dropdown-header small fw-bold">Pilih Leger Semester</h6></li>
                            <?php for ($ls = 1; $ls <= 6; $ls++): ?>
                                <li>
                                    <a class="dropdown-item small fw-semibold" href="<?= base_url('walikelas/leger/' . $ls) ?>">
                                        <i class="bi bi-file-earmark-spreadsheet text-primary me-2"></i>Leger Semester <?= $ls ?>
                                    </a>
                                </li>
                            <?php endfor; ?>
                        </ul>
                    </div>
                    <a href="<?= base_url('walikelas/jurnal') ?>" class="btn btn-sm btn-outline-light rounded-pill px-3 py-1 bg-white bg-opacity-10 border-white border-opacity-25 text-white fw-medium d-inline-flex align-items-center gap-1">
                        <i class="bi bi-journal-text"></i>
                        <span>Jurnal Kelas</span>
                    </a>
                    <a href="<?= base_url('walikelas/rekap_kesiangan') ?>" class="btn btn-sm btn-outline-light rounded-pill px-3 py-1 bg-white bg-opacity-10 border-white border-opacity-25 text-white fw-medium d-inline-flex align-items-center gap-1">
                        <i class="bi bi-alarm"></i>
                        <span>Kesiangan</span>
                    </a>
                    <a href="<?= base_url('walikelas/rekap_kehadiran') ?>" class="btn btn-sm btn-outline-light rounded-pill px-3 py-1 bg-white bg-opacity-10 border-white border-opacity-25 text-white fw-medium d-inline-flex align-items-center gap-1">
                        <i class="bi bi-check2-all"></i>
                        <span>Kehadiran PPP</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. TOP 5 KPI SUMMARY CARDS -->
    <div class="row g-3 mb-4">
        <!-- Card 1: Total Siswa -->
        <div class="col-12 col-sm-6 col-lg">
            <div class="card h-100 border-0 rounded-4 shadow-sm p-3 bg-white hover-elevate">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-bold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">Peserta Didik</span>
                    <div class="p-2 bg-primary bg-opacity-10 text-primary rounded-3 d-inline-flex">
                        <i class="bi bi-people-fill fs-5"></i>
                    </div>
                </div>
                <h3 class="fw-bold text-dark mb-1"><?= $stats['total_siswa'] ?> <span class="fs-6 fw-normal text-muted">Orang</span></h3>
                
                <!-- Progress Bar L/P -->
                <div class="progress mb-2" style="height: 6px; border-radius: 10px;">
                    <div class="progress-bar bg-primary" role="progressbar" style="width: <?= $stats['persen_l'] ?>%;" title="Laki-laki <?= $stats['persen_l'] ?>%"></div>
                    <div class="progress-bar bg-danger bg-opacity-75" role="progressbar" style="width: <?= $stats['persen_p'] ?>%;" title="Perempuan <?= $stats['persen_p'] ?>%"></div>
                </div>
                <div class="d-flex justify-content-between text-muted" style="font-size: 0.75rem;">
                    <span><i class="bi bi-gender-male text-primary"></i> <?= $stats['total_l'] ?> L (<?= $stats['persen_l'] ?>%)</span>
                    <span><i class="bi bi-gender-female text-danger"></i> <?= $stats['total_p'] ?> P (<?= $stats['persen_p'] ?>%)</span>
                </div>
            </div>
        </div>

        <!-- Card 2: Presensi Mapel -->
        <div class="col-12 col-sm-6 col-lg">
            <div class="card h-100 border-0 rounded-4 shadow-sm p-3 bg-white hover-elevate">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-bold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">Presensi Mapel</span>
                    <div class="p-2 bg-success bg-opacity-10 text-success rounded-3 d-inline-flex">
                        <i class="bi bi-calendar-check-fill fs-5"></i>
                    </div>
                </div>
                <h3 class="fw-bold text-dark mb-1"><?= $stats['absen']['persen_hadir'] ?>% <span class="fs-6 fw-normal text-muted">Hadir</span></h3>
                
                <div class="progress mb-2" style="height: 6px; border-radius: 10px;">
                    <div class="progress-bar bg-success" role="progressbar" style="width: <?= $stats['absen']['persen_hadir'] ?>%;"></div>
                </div>
                <div class="d-flex justify-content-between text-muted" style="font-size: 0.75rem;">
                    <span class="text-success fw-bold"><?= number_format($stats['absen']['hadir']) ?>x Hadir</span>
                    <span>S:<?= $stats['absen']['sakit'] ?> | I:<?= $stats['absen']['izin'] ?> | <span class="<?= $stats['absen']['alpa'] > 0 ? 'text-danger fw-bold' : '' ?>">A:<?= $stats['absen']['alpa'] ?></span></span>
                </div>
            </div>
        </div>

        <!-- Card 3: Rekap Kesiangan -->
        <div class="col-12 col-sm-6 col-lg">
            <div class="card h-100 border-0 rounded-4 shadow-sm p-3 bg-white hover-elevate">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-bold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">Keterlambatan</span>
                    <div class="p-2 bg-warning bg-opacity-15 text-warning-emphasis rounded-3 d-inline-flex">
                        <i class="bi bi-alarm-fill fs-5"></i>
                    </div>
                </div>
                <h3 class="fw-bold text-dark mb-1"><?= $stats['kesiangan']['total'] ?> <span class="fs-6 fw-normal text-muted">Kali</span></h3>
                
                <div class="d-flex align-items-center gap-1 mb-2">
                    <span class="badge bg-warning bg-opacity-25 text-dark rounded-pill px-2 py-1" style="font-size: 0.72rem;">
                        <i class="bi bi-person-exclamation me-1"></i> <?= $stats['kesiangan']['siswa_terlambat'] ?> Siswa Terlambat
                    </span>
                </div>
                <div class="text-muted" style="font-size: 0.75rem;">
                    <?= round(($stats['total_siswa'] > 0 ? ($stats['kesiangan']['siswa_terlambat'] / $stats['total_siswa']) * 100 : 0)) ?>% siswa pernah terlambat
                </div>
            </div>
        </div>

        <!-- Card 4: Disiplin & Siaga -->
        <div class="col-12 col-sm-6 col-lg">
            <div class="card h-100 border-0 rounded-4 shadow-sm p-3 bg-white hover-elevate">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-bold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">Catatan Disiplin</span>
                    <div class="p-2 bg-danger bg-opacity-10 text-danger rounded-3 d-inline-flex">
                        <i class="bi bi-shield-exclamation fs-5"></i>
                    </div>
                </div>
                <h3 class="fw-bold text-dark mb-1"><?= $stats['pelanggaran']['total_poin'] ?> <span class="fs-6 fw-normal text-muted">Poin</span></h3>
                
                <div class="d-flex align-items-center gap-1 mb-2">
                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-1" style="font-size: 0.72rem;">
                        <?= $stats['pelanggaran']['total_kasus'] ?> Kasus (<?= $stats['pelanggaran']['siswa_melanggar'] ?> Siswa)
                    </span>
                </div>
                <div class="text-muted" style="font-size: 0.75rem;">
                    Berdasarkan catatan Tim Siaga
                </div>
            </div>
        </div>

        <!-- Card 5: Progres Nilai Raport -->
        <div class="col-12 col-sm-6 col-lg">
            <div class="card h-100 border-0 rounded-4 shadow-sm p-3 bg-white hover-elevate">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-bold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">Progres Raport</span>
                    <div class="p-2 bg-info bg-opacity-10 text-info rounded-3 d-inline-flex">
                        <i class="bi bi-award-fill fs-5"></i>
                    </div>
                </div>
                <h3 class="fw-bold text-dark mb-1"><?= $stats['raport']['persen'] ?>% <span class="fs-6 fw-normal text-muted">Lengkap</span></h3>
                
                <div class="progress mb-2" style="height: 6px; border-radius: 10px;">
                    <div class="progress-bar bg-info" role="progressbar" style="width: <?= $stats['raport']['persen'] ?>%;"></div>
                </div>
                <div class="d-flex justify-content-between text-muted" style="font-size: 0.75rem;">
                    <span><?= $stats['raport']['lengkap'] ?> dari <?= $stats['raport']['total_mapel'] ?> Mapel</span>
                    <a href="<?= base_url('raport') ?>" class="text-primary text-decoration-none fw-semibold">Cek &rarr;</a>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. INFORMATIVE INSIGHTS: RADAR PERHATIAN KHUSUS & JURNAL TERBARU -->
    <div class="row g-3 mb-4">
        <!-- Left Column: Early Warning System -->
        <div class="col-lg-6">
            <div class="card border-0 rounded-4 shadow-sm h-100 bg-white">
                <div class="card-header bg-white border-0 pt-3 pb-0 px-3 px-md-4 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                        <span class="p-1 px-2 bg-danger bg-opacity-10 text-danger rounded-2">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                        </span>
                        Radar Perhatian Khusus
                    </h6>
                    <span class="badge bg-light text-muted fw-normal rounded-pill px-3 py-1">Tahun Ajaran Aktif</span>
                </div>
                <div class="card-body px-3 px-md-4 pt-2">
                    <!-- Nav Tabs for Warnings -->
                    <ul class="nav nav-pills nav-fill bg-light p-1 rounded-pill mb-3" id="warningTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active rounded-pill py-1 small fw-semibold" id="tab-kesiangan-nav" data-bs-toggle="tab" data-bs-target="#tab-kesiangan" type="button" role="tab">
                                Sering Terlambat (<?= count($top_kesiangan) ?>)
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link rounded-pill py-1 small fw-semibold" id="tab-alpa-nav" data-bs-toggle="tab" data-bs-target="#tab-alpa" type="button" role="tab">
                                Catatan Alpa (<?= count($top_alpa) ?>)
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link rounded-pill py-1 small fw-semibold" id="tab-poin-nav" data-bs-toggle="tab" data-bs-target="#tab-poin" type="button" role="tab">
                                Poin Siaga (<?= count($top_pelanggaran) ?>)
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content" id="warningTabContent">
                        <!-- Tab 1: Kesiangan -->
                        <div class="tab-pane fade show active" id="tab-kesiangan" role="tabpanel">
                            <?php if (!empty($top_kesiangan)): ?>
                                <div class="list-group list-group-flush">
                                    <?php foreach ($top_kesiangan as $tk): ?>
                                        <div class="list-group-item px-0 py-2 d-flex align-items-center justify-content-between border-bottom-dashed">
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="position-relative">
                                                    <?php 
                                                    $foto_tk = !empty($tk->foto) && file_exists(FCPATH . 'assets/foto_siswa/' . $tk->foto) 
                                                        ? base_url('assets/foto_siswa/' . $tk->foto) 
                                                        : 'https://ui-avatars.com/api/?name=' . urlencode($tk->nama) . '&background=random&color=fff&size=80&rounded=true';
                                                    ?>
                                                    <img src="<?= $foto_tk ?>" class="rounded-circle" style="width: 38px; height: 38px; object-fit: cover;" alt="">
                                                </div>
                                                <div>
                                                    <div class="fw-bold text-dark small mb-0"><?= htmlspecialchars($tk->nama) ?></div>
                                                    <div class="text-muted" style="font-size: 0.72rem;">NISN: <?= htmlspecialchars($tk->nim) ?></div>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="badge bg-warning bg-opacity-25 text-dark fw-bold rounded-pill px-2 py-1">
                                                    <i class="bi bi-alarm me-1"></i> <?= $tk->kesiangan ?>x Kesiangan
                                                </span>
                                                <?php if (!empty($tk->wa_phone)): ?>
                                                    <a href="https://wa.me/<?= $tk->wa_phone ?>?text=Assalamu'alaikum%20Wr.%20Wb.%20Bapak/Ibu%20Wali%20Murid%20dari%20<?= urlencode($tk->nama) ?>" 
                                                       target="_blank" 
                                                       class="btn btn-sm btn-outline-success rounded-circle p-1" 
                                                       title="Hubungi Orang Tua via WhatsApp"
                                                       style="width: 30px; height: 30px; display: inline-flex; align-items: center; justify-content: center;">
                                                        <i class="bi bi-whatsapp"></i>
                                                    </a>
                                                <?php endif; ?>
                                                <button type="button" class="btn btn-sm btn-light rounded-circle p-1 text-primary" 
                                                        onclick="openModalStudent('<?= $tk->nim ?>')" title="Lihat Detail & Jurnal"
                                                        style="width: 30px; height: 30px; display: inline-flex; align-items: center; justify-content: center;">
                                                    <i class="bi bi-chevron-right"></i>
                                                </button>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-4 text-muted small">
                                    <i class="bi bi-emoji-smile fs-2 text-success d-block mb-1"></i>
                                    Tidak ada catatan keterlambatan di kelas ini.
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Tab 2: Alpa -->
                        <div class="tab-pane fade" id="tab-alpa" role="tabpanel">
                            <?php if (!empty($top_alpa)): ?>
                                <div class="list-group list-group-flush">
                                    <?php foreach ($top_alpa as $ta): ?>
                                        <div class="list-group-item px-0 py-2 d-flex align-items-center justify-content-between border-bottom-dashed">
                                            <div class="d-flex align-items-center gap-2">
                                                <?php 
                                                $foto_ta = !empty($ta->foto) && file_exists(FCPATH . 'assets/foto_siswa/' . $ta->foto) 
                                                    ? base_url('assets/foto_siswa/' . $ta->foto) 
                                                    : 'https://ui-avatars.com/api/?name=' . urlencode($ta->nama) . '&background=random&color=fff&size=80&rounded=true';
                                                ?>
                                                <img src="<?= $foto_ta ?>" class="rounded-circle" style="width: 38px; height: 38px; object-fit: cover;" alt="">
                                                <div>
                                                    <div class="fw-bold text-dark small mb-0"><?= htmlspecialchars($ta->nama) ?></div>
                                                    <div class="text-muted" style="font-size: 0.72rem;">NISN: <?= htmlspecialchars($ta->nim) ?></div>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="badge bg-danger bg-opacity-15 text-danger fw-bold rounded-pill px-2 py-1">
                                                    <i class="bi bi-x-circle me-1"></i> <?= $ta->alpa ?>x Alpa
                                                </span>
                                                <?php if (!empty($ta->wa_phone)): ?>
                                                    <a href="https://wa.me/<?= $ta->wa_phone ?>?text=Assalamu'alaikum%20Wr.%20Wb.%20Bapak/Ibu%20Wali%20Murid%20dari%20<?= urlencode($ta->nama) ?>" 
                                                       target="_blank" 
                                                       class="btn btn-sm btn-outline-success rounded-circle p-1" 
                                                       title="Hubungi Orang Tua via WhatsApp"
                                                       style="width: 30px; height: 30px; display: inline-flex; align-items: center; justify-content: center;">
                                                        <i class="bi bi-whatsapp"></i>
                                                    </a>
                                                <?php endif; ?>
                                                <button type="button" class="btn btn-sm btn-light rounded-circle p-1 text-primary" 
                                                        onclick="openModalStudent('<?= $ta->nim ?>')" title="Lihat Detail & Jurnal"
                                                        style="width: 30px; height: 30px; display: inline-flex; align-items: center; justify-content: center;">
                                                    <i class="bi bi-chevron-right"></i>
                                                </button>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-4 text-muted small">
                                    <i class="bi bi-check-circle fs-2 text-success d-block mb-1"></i>
                                    Alhamdulillah, nihil alpa di kelas binaan Anda.
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Tab 3: Poin Siaga -->
                        <div class="tab-pane fade" id="tab-poin" role="tabpanel">
                            <?php if (!empty($top_pelanggaran)): ?>
                                <div class="list-group list-group-flush">
                                    <?php foreach ($top_pelanggaran as $tp): ?>
                                        <div class="list-group-item px-0 py-2 d-flex align-items-center justify-content-between border-bottom-dashed">
                                            <div class="d-flex align-items-center gap-2">
                                                <?php 
                                                $foto_tp = !empty($tp->foto) && file_exists(FCPATH . 'assets/foto_siswa/' . $tp->foto) 
                                                    ? base_url('assets/foto_siswa/' . $tp->foto) 
                                                    : 'https://ui-avatars.com/api/?name=' . urlencode($tp->nama) . '&background=random&color=fff&size=80&rounded=true';
                                                ?>
                                                <img src="<?= $foto_tp ?>" class="rounded-circle" style="width: 38px; height: 38px; object-fit: cover;" alt="">
                                                <div>
                                                    <div class="fw-bold text-dark small mb-0"><?= htmlspecialchars($tp->nama) ?></div>
                                                    <div class="text-muted" style="font-size: 0.72rem;">NISN: <?= htmlspecialchars($tp->nim) ?> | <?= $tp->pelanggaran_kasus ?> Kasus</div>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="badge bg-danger text-white fw-bold rounded-pill px-2 py-1">
                                                    <?= $tp->pelanggaran_poin ?> Poin
                                                </span>
                                                <?php if (!empty($tp->wa_phone)): ?>
                                                    <a href="https://wa.me/<?= $tp->wa_phone ?>?text=Assalamu'alaikum%20Wr.%20Wb.%20Bapak/Ibu%20Wali%20Murid%20dari%20<?= urlencode($tp->nama) ?>" 
                                                       target="_blank" 
                                                       class="btn btn-sm btn-outline-success rounded-circle p-1" 
                                                       title="Hubungi Orang Tua via WhatsApp"
                                                       style="width: 30px; height: 30px; display: inline-flex; align-items: center; justify-content: center;">
                                                        <i class="bi bi-whatsapp"></i>
                                                    </a>
                                                <?php endif; ?>
                                                <button type="button" class="btn btn-sm btn-light rounded-circle p-1 text-primary" 
                                                        onclick="openModalStudent('<?= $tp->nim ?>')" title="Lihat Detail & Jurnal"
                                                        style="width: 30px; height: 30px; display: inline-flex; align-items: center; justify-content: center;">
                                                    <i class="bi bi-chevron-right"></i>
                                                </button>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-4 text-muted small">
                                    <i class="bi bi-shield-check fs-2 text-success d-block mb-1"></i>
                                    Kelas aman! Tidak ada catatan pelanggaran disiplin.
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Jurnal Kewalikelasan Terbaru -->
        <div class="col-lg-6">
            <div class="card border-0 rounded-4 shadow-sm h-100 bg-white">
                <div class="card-header bg-white border-0 pt-3 pb-0 px-3 px-md-4 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                        <span class="p-1 px-2 bg-primary bg-opacity-10 text-primary rounded-2">
                            <i class="bi bi-journal-bookmark-fill"></i>
                        </span>
                        Jurnal Kewalikelasan Terbaru
                    </h6>
                    <a href="<?= base_url('walikelas/jurnal') ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1 fw-semibold" style="font-size: 0.78rem;">
                        Lihat Semua (<?= $stats['jurnal_total'] ?>) &rarr;
                    </a>
                </div>
                <div class="card-body px-3 px-md-4 pt-2">
                    <?php if (!empty($jurnal_terbaru)): ?>
                        <div class="timeline-activity">
                            <?php $jt_count = count($jurnal_terbaru); foreach ($jurnal_terbaru as $jt_idx => $jt):
                                $jt_nama = trim((string) ($jt->nama_siswa ?? 'Siswa'));
                                $jt_words = preg_split('/\s+/', $jt_nama);
                                $jt_init = strtoupper(substr($jt_words[0] ?? 'S', 0, 1) . (isset($jt_words[1]) ? substr($jt_words[1], 0, 1) : ''));
                                $jt_foto = (!empty($jt->foto_siswa) && file_exists(FCPATH . 'assets/foto_siswa/' . $jt->foto_siswa))
                                    ? base_url('assets/foto_siswa/' . $jt->foto_siswa) : '';
                                $jt_catatan_raw = trim(preg_replace('/\s+/', ' ', strip_tags((string) ($jt->catatan ?? ''))));
                                $jt_catatan = $jt_catatan_raw !== '' ? mb_strimwidth($jt_catatan_raw, 0, 150, '...') : '';
                                $is_last_jt = ($jt_idx === $jt_count - 1);
                            ?>
                                <div class="d-flex align-items-start gap-3 <?= $is_last_jt ? 'pb-1' : 'pb-3 mb-3 border-bottom' ?>" style="border-color: #f1f5f9 !important;">
                                    <div class="flex-shrink-0">
                                        <?php if ($jt_foto !== ''): ?>
                                            <img src="<?= htmlspecialchars($jt_foto) ?>" alt="" loading="lazy"
                                                 class="rounded-circle border" style="width: 38px; height: 38px; object-fit: cover;">
                                        <?php else: ?>
                                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold"
                                                 style="width: 38px; height: 38px; font-size: 0.78rem;">
                                                <?= htmlspecialchars($jt_init) ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="flex-grow-1" style="min-width: 0;">
                                        <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                                            <span class="fw-bold text-dark small text-truncate"><?= htmlspecialchars($jt_nama) ?></span>
                                            <span class="text-muted flex-shrink-0" style="font-size: 0.72rem;">
                                                <i class="bi bi-clock me-1"></i><?= !empty($jt->tanggal) ? date('d M Y, H:i', strtotime($jt->tanggal)) : '-' ?>
                                            </span>
                                        </div>
                                        <?php if ($jt_catatan !== ''): ?>
                                            <p class="text-muted mb-0" style="font-size: 0.82rem; line-height: 1.45; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;"><?= htmlspecialchars($jt_catatan) ?></p>
                                        <?php elseif (!empty($jt->file_jurnal)): ?>
                                            <a href="<?= base_url('assets/jurnal/' . $jt->file_jurnal) ?>" target="_blank" class="badge bg-info bg-opacity-10 text-info text-decoration-none rounded-pill px-2 py-1">
                                                <i class="bi bi-file-earmark-pdf-fill me-1"></i>Lampiran Jurnal PDF
                                            </a>
                                        <?php else: ?>
                                            <p class="text-muted fst-italic mb-0" style="font-size: 0.78rem;">Tidak ada ringkasan catatan.</p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5 text-muted small">
                            <i class="bi bi-journal-x fs-1 text-muted opacity-50 d-block mb-2"></i>
                            Belum ada catatan jurnal kewalikelasan yang ditulis.<br>
                            Klik pada salah satu siswa di bawah untuk menambahkan catatan jurnal pertama.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. DAFTAR SISWA KELASKU (INTERACTIVE SEARCH & DUAL VIEW TOGGLE) -->
    <div class="card border-0 rounded-4 shadow-sm bg-white mb-4">
        <div class="card-header bg-white border-0 pt-4 pb-2 px-3 px-md-4">
            <div class="row g-2 align-items-center justify-content-between">
                <div class="col-md-5">
                    <h5 class="fw-bold text-dark mb-1 d-flex align-items-center gap-2">
                        <i class="bi bi-people text-primary"></i>
                        Daftar Peserta Didik
                        <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill fs-6 px-3 py-1">
                            <?= $stats['total_siswa'] ?> Siswa
                        </span>
                    </h5>
                    <p class="text-muted small mb-0">Klik pada kartu siswa untuk melihat biodata lengkap, edit data orang tua, atau mengisi jurnal.</p>
                </div>

                <div class="col-md-7">
                    <div class="d-flex flex-wrap align-items-center justify-content-md-end gap-2">
                        <!-- Live Search Input -->
                        <div class="input-group input-group-sm" style="max-width: 240px;">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-search"></i></span>
                            <input type="text" id="filterNamaSiswa" class="form-control form-control-sm bg-light border-start-0" placeholder="Cari nama / NISN..." onkeyup="filterSiswa()">
                        </div>

                        <!-- Gender Filter Pills -->
                        <div class="btn-group btn-group-sm bg-light p-1 rounded-pill" role="group">
                            <button type="button" class="btn btn-sm rounded-pill active fw-semibold btn-filter-gender" data-gender="all" onclick="filterGender('all', this)">Semua (<?= $stats['total_siswa'] ?>)</button>
                            <button type="button" class="btn btn-sm rounded-pill fw-semibold text-muted btn-filter-gender" data-gender="l" onclick="filterGender('l', this)">👦 L (<?= $stats['total_l'] ?>)</button>
                            <button type="button" class="btn btn-sm rounded-pill fw-semibold text-muted btn-filter-gender" data-gender="p" onclick="filterGender('p', this)">👧 P (<?= $stats['total_p'] ?>)</button>
                        </div>

                        <!-- View Switcher (Grid vs Table) -->
                        <div class="btn-group btn-group-sm border rounded-pill p-1 bg-white shadow-sm" role="group">
                            <button type="button" class="btn btn-sm rounded-pill px-3 fw-bold btn-primary" id="btnViewGrid" onclick="switchView('grid')" title="Mode Kartu Foto">
                                <i class="bi bi-grid-fill me-1"></i> Kartu
                            </button>
                            <button type="button" class="btn btn-sm rounded-pill px-3 fw-bold btn-light text-muted" id="btnViewTable" onclick="switchView('table')" title="Mode Tabel Lengkap">
                                <i class="bi bi-table me-1"></i> Tabel
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-body px-3 px-md-4 pt-3">
            <!-- VIEW 1: GRID MODE (DEFAULT) -->
            <div id="viewGridContainer" class="row g-3">
                <?php if (!empty($siswa)): ?>
                    <?php foreach ($siswa as $s): ?>
                        <?php
                        $foto = !empty($s->foto) ? $s->foto : '';
                        $foto_path = FCPATH . 'assets/foto_siswa/' . $foto;
                        $default_avatar = 'https://ui-avatars.com/api/?name=' . urlencode($s->nama) . '&background=random&color=fff&size=150&rounded=true&bold=true';
                        
                        if (!empty($foto) && file_exists($foto_path)) {
                            $foto_url = base_url('assets/foto_siswa/' . $foto);
                        } else {
                            $foto_url = $default_avatar;
                        }
                        $jk = strtolower(trim($s->jenis_kelamin ?? ''));
                        ?>
                        <div class="col-6 col-sm-4 col-md-3 col-lg-2 item-siswa" 
                             data-nama="<?= strtolower(htmlspecialchars($s->nama)) ?>" 
                             data-nim="<?= htmlspecialchars($s->nim) ?>"
                             data-gender="<?= $jk ?>">
                            <div class="card h-100 border-0 rounded-4 shadow-sm text-center p-2 card-siswa position-relative hover-elevate"
                                 style="cursor: pointer; transition: all 0.25s ease;"
                                 onclick="triggerStudentModal('<?= $s->nim ?>')">

                                <!-- Gender Badge Top Left -->
                                <span class="badge rounded-pill position-absolute top-0 start-0 m-2 <?= $jk == 'l' ? 'bg-primary' : 'bg-danger bg-opacity-75' ?> text-white" 
                                      style="font-size: 0.65rem;" title="<?= $jk == 'l' ? 'Laki-laki' : 'Perempuan' ?>">
                                    <?= strtoupper($jk) ?>
                                </span>

                                <!-- Avatar Image -->
                                <div class="position-relative mx-auto mt-2">
                                    <img src="<?= $foto_url ?>" 
                                         class="rounded-circle shadow-sm" 
                                         style="width: 86px; height: 86px; object-fit: cover; border: 3px solid <?= $jk == 'l' ? '#bfdbfe' : '#fbcfe8' ?>;" 
                                         alt="<?= htmlspecialchars($s->nama) ?>"
                                         onerror="this.onerror=null; this.src='<?= $default_avatar ?>';">
                                </div>

                                <div class="card-body p-2 d-flex flex-column justify-content-between">
                                    <div>
                                        <h6 class="card-title mb-1 fw-bold text-dark text-truncate-2" style="font-size: 0.82rem; min-height: 2.2rem;" title="<?= htmlspecialchars($s->nama) ?>">
                                            <?= htmlspecialchars($s->nama) ?>
                                        </h6>
                                        <div class="text-muted small mb-2" style="font-size: 0.72rem;"><?= htmlspecialchars($s->nim) ?></div>
                                    </div>

                                    <!-- Status Pills -->
                                    <div class="d-flex flex-wrap gap-1 justify-content-center mb-2">
                                        <?php if ($s->kesiangan > 0): ?>
                                            <span class="badge bg-warning bg-opacity-25 text-dark rounded-pill px-2 py-0" style="font-size: 0.65rem;" title="Terlambat <?= $s->kesiangan ?> kali">
                                                <i class="bi bi-alarm"></i> <?= $s->kesiangan ?>x
                                            </span>
                                        <?php endif; ?>

                                        <?php if ($s->alpa > 0): ?>
                                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 rounded-pill px-2 py-0" style="font-size: 0.65rem;" title="Alpa <?= $s->alpa ?> kali">
                                                <i class="bi bi-x-circle"></i> <?= $s->alpa ?> A
                                            </span>
                                        <?php endif; ?>

                                        <?php if ($s->pelanggaran_poin > 0): ?>
                                            <span class="badge bg-danger text-white rounded-pill px-2 py-0" style="font-size: 0.65rem;" title="Poin Siaga <?= $s->pelanggaran_poin ?>">
                                                <?= $s->pelanggaran_poin ?> P
                                            </span>
                                        <?php endif; ?>

                                        <?php if ($s->kesiangan == 0 && $s->alpa == 0 && $s->pelanggaran_poin == 0): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-0" style="font-size: 0.65rem;">
                                                <i class="bi bi-check2"></i> Tertib
                                            </span>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Quick Action Icons -->
                                    <div class="pt-2 border-top d-flex justify-content-center align-items-center gap-2" onclick="event.stopPropagation();">
                                        <?php if (!empty($s->wa_phone)): ?>
                                            <a href="https://wa.me/<?= $s->wa_phone ?>?text=Assalamu'alaikum%20Wr.%20Wb.%20Bapak/Ibu%20Wali%20Murid%20dari%20<?= urlencode($s->nama) ?>" 
                                               target="_blank" 
                                               class="btn btn-xs btn-outline-success rounded-circle p-1" 
                                               title="Chat WhatsApp Ortu: <?= htmlspecialchars($s->no_hp_ortu) ?>"
                                               style="width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center;">
                                                <i class="bi bi-whatsapp" style="font-size: 0.8rem;"></i>
                                            </a>
                                        <?php endif; ?>
                                        <button type="button" class="btn btn-xs btn-outline-primary rounded-circle p-1" 
                                                onclick="triggerStudentModal('<?= $s->nim ?>')" 
                                                title="Lihat Detail & Jurnal"
                                                style="width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center;">
                                            <i class="bi bi-journal-text" style="font-size: 0.8rem;"></i>
                                        </button>
                                        <a href="<?= base_url('raport/cetak_psas/' . $s->nim . '/' . $rombel->rombel_id) ?>" 
                                           target="_blank" 
                                           class="btn btn-xs btn-outline-secondary rounded-circle p-1" 
                                           title="Cetak Raport Siswa"
                                           style="width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center;">
                                            <i class="bi bi-printer" style="font-size: 0.8rem;"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 py-5 text-center text-muted">Belum ada data siswa di kelas ini.</div>
                <?php endif; ?>
            </div>

            <!-- VIEW 2: TABLE MODE (DETAILED) -->
            <div id="viewTableContainer" class="d-none">
                <div class="table-responsive">
                    <table class="table table-hover align-middle table-sm border rounded-4 overflow-hidden mb-0" id="tableSiswa">
                        <thead class="table-light text-muted small text-uppercase">
                            <tr>
                                <th class="text-center" width="5%">No</th>
                                <th width="35%">Peserta Didik</th>
                                <th class="text-center" width="8%">L/P</th>
                                <th class="text-center" width="18%">Presensi (H / S / I / A)</th>
                                <th class="text-center" width="10%">Kesiangan</th>
                                <th class="text-center" width="10%">Poin Siaga</th>
                                <th width="14%">Kontak Ortu</th>
                                <th class="text-center" width="10%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($siswa)): ?>
                                <?php $no = 1; foreach ($siswa as $s): ?>
                                    <?php 
                                    $foto = !empty($s->foto) ? $s->foto : '';
                                    $foto_path = FCPATH . 'assets/foto_siswa/' . $foto;
                                    $default_avatar = 'https://ui-avatars.com/api/?name=' . urlencode($s->nama) . '&background=random&color=fff&size=80&rounded=true';
                                    $foto_url = (!empty($foto) && file_exists($foto_path)) ? base_url('assets/foto_siswa/' . $foto) : $default_avatar;
                                    $jk = strtolower(trim($s->jenis_kelamin ?? ''));
                                    ?>
                                    <tr class="item-siswa-row" 
                                        data-nama="<?= strtolower(htmlspecialchars($s->nama)) ?>" 
                                        data-nim="<?= htmlspecialchars($s->nim) ?>"
                                        data-gender="<?= $jk ?>">
                                        <td class="text-center text-muted small"><?= $no++ ?></td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <img src="<?= $foto_url ?>" class="rounded-circle shadow-sm" style="width: 38px; height: 38px; object-fit: cover;" alt="">
                                                <div>
                                                    <a href="javascript:void(0)" onclick="triggerStudentModal('<?= $s->nim ?>')" class="fw-bold text-dark text-decoration-none small d-block">
                                                        <?= htmlspecialchars($s->nama) ?>
                                                    </a>
                                                    <span class="text-muted" style="font-size: 0.72rem;">NISN: <?= htmlspecialchars($s->nim) ?></span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge rounded-pill <?= $jk == 'l' ? 'bg-primary' : 'bg-danger bg-opacity-75' ?> text-white" style="font-size: 0.7rem;">
                                                <?= strtoupper($jk) ?>
                                            </span>
                                        </td>
                                        <td class="text-center small">
                                            <span class="text-success fw-bold"><?= $s->hadir ?></span> /
                                            <span class="text-info"><?= $s->sakit ?></span> /
                                            <span class="text-warning"><?= $s->izin ?></span> /
                                            <span class="<?= $s->alpa > 0 ? 'text-danger fw-bold' : 'text-muted' ?>"><?= $s->alpa ?></span>
                                            <div class="text-muted" style="font-size: 0.68rem;"><?= $s->persen_hadir ?>% kehadiran</div>
                                        </td>
                                        <td class="text-center">
                                            <?php if ($s->kesiangan > 0): ?>
                                                <span class="badge bg-warning bg-opacity-25 text-dark rounded-pill px-2 py-1 small">
                                                    <?= $s->kesiangan ?>x
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted small">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <?php if ($s->pelanggaran_poin > 0): ?>
                                                <span class="badge bg-danger text-white rounded-pill px-2 py-1 small">
                                                    <?= $s->pelanggaran_poin ?> Poin
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1 small">0</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($s->no_hp_ortu)): ?>
                                                <div class="d-flex align-items-center gap-1">
                                                    <span class="small text-muted" style="font-size: 0.75rem;"><?= htmlspecialchars($s->no_hp_ortu) ?></span>
                                                    <?php if (!empty($s->wa_phone)): ?>
                                                        <a href="https://wa.me/<?= $s->wa_phone ?>?text=Assalamu'alaikum%20Wr.%20Wb.%20Bapak/Ibu%20Wali%20Murid%20dari%20<?= urlencode($s->nama) ?>" 
                                                           target="_blank" class="text-success ms-1" title="Kirim Pesan WhatsApp">
                                                            <i class="bi bi-whatsapp"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                </div>
                                            <?php else: ?>
                                                <span class="text-muted small">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sm">
                                                <button type="button" class="btn btn-outline-primary btn-sm py-1 px-2" onclick="triggerStudentModal('<?= $s->nim ?>')" title="Detail Biodata & Jurnal">
                                                    <i class="bi bi-pencil-square"></i>
                                                </button>
                                                <a href="<?= base_url('raport/cetak_psas/' . $s->nim . '/' . $rombel->rombel_id) ?>" target="_blank" class="btn btn-outline-secondary btn-sm py-1 px-2" title="Cetak Raport">
                                                    <i class="bi bi-printer"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Empty Search Results Message -->
            <div id="noSearchResults" class="d-none text-center py-5">
                <i class="bi bi-search fs-1 text-muted opacity-50 d-block mb-2"></i>
                <h6 class="fw-bold text-dark">Tidak ada siswa yang cocok</h6>
                <p class="text-muted small">Coba ubah kata kunci pencarian atau reset filter gender.</p>
            </div>
        </div>
    </div>
</div>

<!-- 5. MODAL DETAIL BIODATA, JURNAL, & PRESENSI SISWA -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
      <div class="modal-header bg-light border-0 px-4 py-3">
        <h5 class="modal-title fw-bold text-dark d-flex align-items-center gap-2" id="detailModalLabel">
            <i class="bi bi-person-lines-fill text-primary"></i>
            Profil & Jurnal Peserta Didik
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-0">
        <div class="row g-0">
            <!-- Left Info Panel -->
            <div class="col-md-4 text-center bg-light p-4 border-end">
                <img src="" id="modal-foto" class="rounded-circle mb-3 border border-3 border-white shadow-sm" style="width: 130px; height: 130px; object-fit: cover;" alt="Foto Siswa">
                <h5 class="fw-bold mb-1 text-dark" id="modal-nama"></h5>
                <p class="text-muted small mb-3" id="modal-nim"></p>

                <!-- Mini Quick Status Box -->
                <div class="p-3 bg-white rounded-3 shadow-sm text-start mb-3" style="font-size: 0.8rem;">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Kehadiran:</span>
                        <span class="fw-bold text-success" id="modal-kehadiran-stat">-</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Kesiangan:</span>
                        <span class="fw-bold text-warning" id="modal-kesiangan-stat">-</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Poin Siaga:</span>
                        <span class="fw-bold text-danger" id="modal-poin-stat">-</span>
                    </div>
                </div>

                <div id="modal-wa-container"></div>
            </div>

            <!-- Right Tabs Panel -->
            <div class="col-md-8">
                <ul class="nav nav-tabs nav-fill bg-light border-bottom" id="myTab" role="tablist">
                  <li class="nav-item" role="presentation">
                    <button class="nav-link active py-3 text-dark fw-bold border-0 border-bottom border-primary" style="border-bottom-width: 3px !important;" id="biodata-tab" data-bs-toggle="tab" data-bs-target="#biodata" type="button" role="tab">
                        <i class="bi bi-person me-1"></i> Biodata & Ortu
                    </button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link py-3 text-muted fw-semibold border-0" id="jurnal-tab" data-bs-toggle="tab" data-bs-target="#jurnal" type="button" role="tab">
                        <i class="bi bi-journal-text me-1"></i> Jurnal Wali Kelas
                    </button>
                  </li>
                </ul>

                <div class="tab-content p-4" id="myTabContent">
                  <!-- Tab 1: Biodata & Edit Orang Tua -->
                  <div class="tab-pane fade show active" id="biodata" role="tabpanel">
                      <table class="table table-borderless table-sm mb-3" style="font-size: 0.85rem;">
                          <tr><th width="35%" class="text-muted">Tempat, Tgl Lahir</th><td width="5%">:</td><td id="modal-ttl" class="fw-medium"></td></tr>
                          <tr><th class="text-muted">Alamat Lengkap</th><td>:</td><td id="modal-alamat" class="fw-medium"></td></tr>
                      </table>

                      <form action="<?= base_url('walikelas/simpan_biodata_walikelas') ?>" method="post">
                          <input type="hidden" name="nim" id="form-bio-nim">
                          <h6 class="fw-bold text-dark mb-3 border-bottom pb-2" style="font-size: 0.9rem;">
                              <i class="bi bi-pencil me-1 text-primary"></i> Data Orang Tua / Kontak (Dapat Diedit)
                          </h6>
                          <div class="row g-2 mb-2">
                              <div class="col-md-6">
                                  <label class="form-label text-muted small fw-bold mb-1">Nama Ayah</label>
                                  <input type="text" class="form-control form-control-sm bg-light" name="nama_ayah" id="form-ayah">
                              </div>
                              <div class="col-md-6">
                                  <label class="form-label text-muted small fw-bold mb-1">Pekerjaan Ayah</label>
                                  <input type="text" class="form-control form-control-sm bg-light" name="pekerjaan_ayah" id="form-pekerjaanayah">
                              </div>
                          </div>
                          <div class="row g-2 mb-2">
                              <div class="col-md-6">
                                  <label class="form-label text-muted small fw-bold mb-1">Nama Ibu</label>
                                  <input type="text" class="form-control form-control-sm bg-light" name="nama_ibu" id="form-ibu">
                              </div>
                              <div class="col-md-6">
                                  <label class="form-label text-muted small fw-bold mb-1">Pekerjaan Ibu</label>
                                  <input type="text" class="form-control form-control-sm bg-light" name="pekerjaan_ibu" id="form-pekerjaanibu">
                              </div>
                          </div>
                          <div class="mb-3">
                              <label class="form-label text-muted small fw-bold mb-1">No. HP Orang Tua / WhatsApp</label>
                              <input type="text" class="form-control form-control-sm bg-light" name="no_hp_ortu" id="form-nohportu" placeholder="Contoh: 08123456789">
                          </div>
                          <div class="text-end">
                              <button type="submit" class="btn btn-primary btn-sm px-4 rounded-pill shadow-sm">
                                  <i class="bi bi-save me-1"></i> Simpan Data Orang Tua
                              </button>
                          </div>
                      </form>
                  </div>

                  <!-- Tab 2: Jurnal Kewalikelasan -->
                  <div class="tab-pane fade" id="jurnal" role="tabpanel">
                      <div class="mb-3 pb-3 border-bottom">
                          <form id="form-jurnal-ajax">
                              <input type="hidden" name="nim" id="form-nim-jurnal">
                              <div class="mb-2">
                                  <label class="form-label text-muted small fw-bold mb-1">Tambah Catatan Jurnal Siswa Ini:</label>
                                  <textarea class="form-control form-control-sm bg-light" name="catatan_walikelas" id="form-catatan-baru" rows="3" placeholder="Tuliskan catatan observasi, konseling, bimbingan, atau perkembangan siswa..." required></textarea>
                              </div>
                              <div class="text-end">
                                  <button type="submit" class="btn btn-primary btn-sm px-4 rounded-pill shadow-sm" id="btn-simpan-jurnal">
                                      <i class="bi bi-send me-1"></i> Kirim Jurnal
                                  </button>
                              </div>
                          </form>
                      </div>
                      <h6 class="fw-bold text-dark mb-2 small"><i class="bi bi-clock-history me-1 text-primary"></i> Riwayat Jurnal Siswa Ini</h6>
                      <div id="jurnal-list" style="max-height: 220px; overflow-y: auto;" class="pe-2">
                          <div class="text-center text-muted small py-3">Memuat riwayat jurnal...</div>
                      </div>
                  </div>
                </div>
            </div>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
.hover-elevate {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.hover-elevate:hover {
    transform: translateY(-4px);
    box-shadow: 0 0.5rem 1.25rem rgba(0, 0, 0, 0.08) !important;
}
.text-truncate-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.border-bottom-dashed {
    border-bottom: 1px dashed #e2e8f0;
}
</style>

<script>
// Data store in-memory for fast lookup
var siswaDataMap = {};
<?php if (!empty($siswa)): ?>
    <?php foreach ($siswa as $s): ?>
        siswaDataMap['<?= $s->nim ?>'] = {
            nim: '<?= addslashes($s->nim) ?>',
            nama: '<?= addslashes($s->nama) ?>',
            tempat_lahir: '<?= addslashes($s->tempat_lahir ?? '') ?>',
            tgl_lahir: '<?= addslashes($s->tgl_lahir ?? '') ?>',
            alamat: '<?= addslashes($s->alamat_lengkap ?? '') ?>',
            ayah: '<?= addslashes($s->nama_ayah ?? '') ?>',
            pekerjaan_ayah: '<?= addslashes($s->pekerjaan_ayah ?? '') ?>',
            ibu: '<?= addslashes($s->nama_ibu ?? '') ?>',
            pekerjaan_ibu: '<?= addslashes($s->pekerjaan_ibu ?? '') ?>',
            no_hp_ortu: '<?= addslashes($s->no_hp_ortu ?? '') ?>',
            wa_phone: '<?= addslashes($s->wa_phone ?? '') ?>',
            foto: '<?= !empty($s->foto) && file_exists(FCPATH . "assets/foto_siswa/" . $s->foto) ? base_url("assets/foto_siswa/" . $s->foto) : "https://ui-avatars.com/api/?name=" . urlencode($s->nama) . "&background=random&color=fff&size=150&rounded=true&bold=true" ?>',
            hadir: '<?= $s->hadir ?>',
            sakit: '<?= $s->sakit ?>',
            izin: '<?= $s->izin ?>',
            alpa: '<?= $s->alpa ?>',
            kesiangan: '<?= $s->kesiangan ?>',
            poin: '<?= $s->pelanggaran_poin ?>'
        };
    <?php endforeach; ?>
<?php endif; ?>

var currentGenderFilter = 'all';

function triggerStudentModal(nim) {
    var data = siswaDataMap[nim];
    if (!data) return;

    document.getElementById('modal-nama').textContent = data.nama;
    document.getElementById('modal-nim').textContent = 'NISN: ' + data.nim;
    document.getElementById('modal-foto').src = data.foto;

    var ttl = (data.tempat_lahir ? data.tempat_lahir : '-') + ', ' + (data.tgl_lahir ? data.tgl_lahir : '-');
    document.getElementById('modal-ttl').textContent = ttl;
    document.getElementById('modal-alamat').textContent = data.alamat ? data.alamat : '-';

    // Status box
    document.getElementById('modal-kehadiran-stat').textContent = 'H:' + data.hadir + ' S:' + data.sakit + ' I:' + data.izin + ' A:' + data.alpa;
    document.getElementById('modal-kesiangan-stat').textContent = data.kesiangan + ' Kali';
    document.getElementById('modal-poin-stat').textContent = data.poin + ' Poin';

    // Form inputs
    document.getElementById('form-bio-nim').value = data.nim;
    document.getElementById('form-ayah').value = data.ayah;
    document.getElementById('form-pekerjaanayah').value = data.pekerjaan_ayah;
    document.getElementById('form-ibu').value = data.ibu;
    document.getElementById('form-pekerjaanibu').value = data.pekerjaan_ibu;
    document.getElementById('form-nohportu').value = data.no_hp_ortu;

    document.getElementById('form-nim-jurnal').value = data.nim;
    document.getElementById('form-catatan-baru').value = '';

    // WhatsApp Direct Link
    var waContainer = document.getElementById('modal-wa-container');
    if (data.wa_phone) {
        waContainer.innerHTML = '<a href="https://wa.me/' + data.wa_phone + '?text=Assalamu\'alaikum%20Wr.%20Wb.%20Bapak/Ibu%20Wali%20Murid%20dari%20' + encodeURIComponent(data.nama) + '" target="_blank" class="btn btn-sm btn-success w-100 rounded-pill shadow-sm"><i class="bi bi-whatsapp me-1"></i> WhatsApp Ortu</a>';
    } else {
        waContainer.innerHTML = '<span class="text-muted small">No HP Ortu belum diisi</span>';
    }

    // Load Jurnal
    loadJurnalList(data.nim);

    // Reset tab to first tab
    var firstTab = new bootstrap.Tab(document.querySelector('#biodata-tab'));
    firstTab.show();

    // Show modal
    var modalEl = document.getElementById('detailModal');
    var modalInstance = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
    modalInstance.show();
}

function openModalStudent(nim) {
    triggerStudentModal(nim);
}

function switchView(mode) {
    var gridContainer = document.getElementById('viewGridContainer');
    var tableContainer = document.getElementById('viewTableContainer');
    var btnGrid = document.getElementById('btnViewGrid');
    var btnTable = document.getElementById('btnViewTable');

    if (mode === 'grid') {
        gridContainer.classList.remove('d-none');
        tableContainer.classList.add('d-none');
        btnGrid.classList.add('btn-primary');
        btnGrid.classList.remove('btn-light', 'text-muted');
        btnTable.classList.remove('btn-primary');
        btnTable.classList.add('btn-light', 'text-muted');
    } else {
        gridContainer.classList.add('d-none');
        tableContainer.classList.remove('d-none');
        btnTable.classList.add('btn-primary');
        btnTable.classList.remove('btn-light', 'text-muted');
        btnGrid.classList.remove('btn-primary');
        btnGrid.classList.add('btn-light', 'text-muted');
    }
}

function filterGender(gender, btn) {
    currentGenderFilter = gender;
    
    // Toggle active state on buttons
    document.querySelectorAll('.btn-filter-gender').forEach(function(b) {
        b.classList.remove('active', 'btn-primary');
        b.classList.add('text-muted');
    });
    btn.classList.add('active', 'btn-primary');
    btn.classList.remove('text-muted');

    filterSiswa();
}

function filterSiswa() {
    var query = document.getElementById('filterNamaSiswa').value.toLowerCase().trim();
    var gridItems = document.querySelectorAll('.item-siswa');
    var tableRows = document.querySelectorAll('.item-siswa-row');
    var visibleCount = 0;

    // Filter Grid Cards
    gridItems.forEach(function(card) {
        var nama = card.getAttribute('data-nama');
        var nim = card.getAttribute('data-nim');
        var gender = card.getAttribute('data-gender');

        var matchQuery = (nama.indexOf(query) > -1 || nim.indexOf(query) > -1);
        var matchGender = (currentGenderFilter === 'all' || gender === currentGenderFilter);

        if (matchQuery && matchGender) {
            card.style.display = '';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });

    // Filter Table Rows
    tableRows.forEach(function(row) {
        var nama = row.getAttribute('data-nama');
        var nim = row.getAttribute('data-nim');
        var gender = row.getAttribute('data-gender');

        var matchQuery = (nama.indexOf(query) > -1 || nim.indexOf(query) > -1);
        var matchGender = (currentGenderFilter === 'all' || gender === currentGenderFilter);

        if (matchQuery && matchGender) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });

    // Show/Hide Empty message
    var noResults = document.getElementById('noSearchResults');
    if (visibleCount === 0) {
        noResults.classList.remove('d-none');
    } else {
        noResults.classList.add('d-none');
    }
}

function loadJurnalList(nim) {
    var listContainer = document.getElementById('jurnal-list');
    listContainer.innerHTML = '<div class="text-center text-muted small py-3"><div class="spinner-border spinner-border-sm text-primary me-1" role="status"></div> Memuat riwayat jurnal...</div>';
    
    fetch('<?= base_url('walikelas/get_jurnal_ajax') ?>?nim=' + nim)
        .then(response => response.json())
        .then(data => {
            if (data.length === 0) {
                listContainer.innerHTML = '<div class="text-center text-muted small py-3">Belum ada riwayat jurnal untuk siswa ini.</div>';
            } else {
                var html = '';
                data.forEach(function(item) {
                    var date = new Date(item.tanggal);
                    var formattedDate = date.toLocaleDateString('id-ID', {day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit'});
                    html += '<div class="card border-0 bg-light rounded-3 mb-2 shadow-2xs"><div class="card-body p-2 px-3">';
                    html += '<div class="d-flex justify-content-between align-items-center mb-1">';
                    html += '<div class="text-muted small" style="font-size: 0.72rem;"><i class="bi bi-clock me-1"></i> ' + formattedDate + '</div>';
                    html += '<button type="button" class="btn btn-sm btn-link text-danger p-0 m-0 text-decoration-none" style="font-size: 0.75rem;" onclick="deleteJurnal(' + item.id + ', \'' + item.nim + '\')" title="Hapus"><i class="bi bi-trash"></i> Hapus</button>';
                    html += '</div>';
                    html += '<p class="mb-0 small text-dark" style="white-space: pre-wrap; font-size: 0.8rem;">' + item.catatan.replace(/</g, "&lt;").replace(/>/g, "&gt;") + '</p>';
                    html += '</div></div>';
                });
                listContainer.innerHTML = html;
            }
        })
        .catch(error => {
            listContainer.innerHTML = '<div class="text-center text-danger small py-3">Gagal memuat riwayat jurnal.</div>';
        });
}

function deleteJurnal(id, nim) {
    if (confirm('Apakah Anda yakin ingin menghapus catatan jurnal ini?')) {
        var formData = new FormData();
        formData.append('id', id);
        fetch('<?= base_url('walikelas/hapus_jurnal_ajax') ?>', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if(data.status === 'success') {
                loadJurnalList(nim);
            } else {
                alert('Gagal menghapus jurnal');
            }
        })
        .catch(error => {
            alert('Terjadi kesalahan saat menghapus.');
        });
    }
}

document.addEventListener('DOMContentLoaded', function() {
    // Form Jurnal AJAX submit
    var formJurnal = document.getElementById('form-jurnal-ajax');
    if (formJurnal) {
        formJurnal.addEventListener('submit', function(e) {
            e.preventDefault();
            var btn = document.getElementById('btn-simpan-jurnal');
            var originalText = btn.innerHTML;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status"></span> Menyimpan...';
            btn.disabled = true;
            
            var formData = new FormData(this);
            fetch('<?= base_url('walikelas/simpan_catatan_walikelas') ?>', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                btn.innerHTML = originalText;
                btn.disabled = false;
                if(data.status === 'success') {
                    document.getElementById('form-catatan-baru').value = '';
                    loadJurnalList(formData.get('nim'));
                } else {
                    alert('Gagal menyimpan jurnal.');
                }
            })
            .catch(error => {
                btn.innerHTML = originalText;
                btn.disabled = false;
                alert('Terjadi kesalahan saat menyimpan.');
            });
        });
    }

    // Tab switcher style toggle in modal
    var triggerTabList = [].slice.call(document.querySelectorAll('#myTab button'));
    triggerTabList.forEach(function (triggerEl) {
      triggerEl.addEventListener('shown.bs.tab', function (event) {
        triggerTabList.forEach(function(el) {
            el.classList.remove('border-bottom', 'border-primary', 'text-dark', 'fw-bold');
            el.classList.add('text-muted');
            el.style.borderBottomWidth = '0';
        });
        event.target.classList.remove('text-muted');
        event.target.classList.add('border-bottom', 'border-primary', 'text-dark', 'fw-bold');
        event.target.style.borderBottomWidth = '3px';
      });
    });

    // ===== UPLOAD & ATUR POSISI FOTO HEADER KELAS =====
    const headerFileInput   = document.getElementById('wkHeaderFileInput');
    const headerDropzone    = document.getElementById('wkHeaderDropzone');
    const headerPosSlider   = document.getElementById('wkHeaderPosSlider');
    const headerPosLabel    = document.getElementById('wkHeaderPosLabel');
    const previewImg        = document.getElementById('wkPreviewStageImg');
    const previewScrim      = document.getElementById('wkPreviewStageScrim');
    const previewFileName   = document.getElementById('wkSelectedFileName');
    const formUploadHeader  = document.getElementById('formUploadHeaderKelas');
    const btnSimpanHeader   = document.getElementById('btnSimpanHeaderKelas');
    const btnHapusHeader    = document.getElementById('btnHapusHeaderKelas');
    const heroCard          = document.getElementById('wkHeroCard');
    const heroBgImg         = document.getElementById('wkHeroBgImg');
    const heroBgScrim       = document.getElementById('wkHeroBgScrim');
    const btnHeaderLabel    = document.getElementById('wkBtnHeaderLabel');
    const btnLihatHeader    = document.getElementById('btnLihatHeaderFoto');
    const lightboxImg       = document.getElementById('wkLightboxHeaderImg');

    let currentHeaderUrl = <?= json_encode($header_foto_url) ?>;
    let selectedFileObj  = null;

    function updatePreviewVisual(imgUrl, posVal) {
        const posStr = posVal + '%';
        if (headerPosLabel) headerPosLabel.textContent = posStr;
        if (previewImg) {
            if (imgUrl) {
                previewImg.style.backgroundImage = 'url("' + imgUrl.replace(/"/g, '\\"') + '")';
                previewImg.style.backgroundPosition = 'center ' + posStr;
                previewImg.style.display = 'block';
                if (previewScrim) previewScrim.style.display = 'block';
            } else {
                previewImg.style.backgroundImage = '';
                previewImg.style.display = 'none';
                if (previewScrim) previewScrim.style.display = 'none';
            }
        }
    }

    function applyHeroHeader(imgUrl, posStr) {
        currentHeaderUrl = imgUrl || '';
        if (currentHeaderUrl) {
            if (heroCard) heroCard.classList.add('has-cover');
            if (heroBgImg) {
                heroBgImg.style.backgroundImage = 'url("' + currentHeaderUrl.replace(/"/g, '\\"') + '")';
                heroBgImg.style.backgroundPosition = 'center ' + (posStr || '50%');
                heroBgImg.style.display = 'block';
            }
            if (heroBgScrim) heroBgScrim.style.display = 'block';
            if (btnHeaderLabel) btnHeaderLabel.textContent = 'Ganti Header';
            if (btnLihatHeader) btnLihatHeader.classList.remove('d-none');
            if (btnHapusHeader) btnHapusHeader.classList.remove('d-none');
            if (lightboxImg) lightboxImg.src = currentHeaderUrl;
        } else {
            if (heroCard) heroCard.classList.remove('has-cover');
            if (heroBgImg) {
                heroBgImg.style.backgroundImage = '';
                heroBgImg.style.display = 'none';
            }
            if (heroBgScrim) heroBgScrim.style.display = 'none';
            if (btnHeaderLabel) btnHeaderLabel.textContent = 'Foto Header';
            if (btnLihatHeader) btnLihatHeader.classList.add('d-none');
            if (btnHapusHeader) btnHapusHeader.classList.add('d-none');
            if (lightboxImg) lightboxImg.src = '';
        }
    }

    function handleChosenFile(file) {
        if (!file) return;
        const allowed = ['image/jpeg', 'image/png', 'image/webp'];
        if (allowed.indexOf(file.type) === -1) {
            if (typeof Swal !== 'undefined') {
                Swal.fire('Format Tidak Didukung', 'Pilih file foto berformat JPG, PNG, atau WEBP.', 'warning');
            } else {
                alert('Pilih file foto berformat JPG, PNG, atau WEBP.');
            }
            return;
        }
        if (file.size > 5 * 1024 * 1024) {
            if (typeof Swal !== 'undefined') {
                Swal.fire('Ukuran Terlalu Besar', 'Ukuran maksimal foto header adalah 5 MB.', 'warning');
            } else {
                alert('Ukuran maksimal foto header adalah 5 MB.');
            }
            return;
        }
        selectedFileObj = file;
        if (previewFileName) {
            const sizeKb = Math.round(file.size / 1024);
            previewFileName.textContent = file.name + ' (' + (sizeKb > 1024 ? (sizeKb / 1024).toFixed(1) + ' MB' : sizeKb + ' KB') + ')';
            previewFileName.classList.remove('d-none');
        }
        const reader = new FileReader();
        reader.onload = function (ev) {
            updatePreviewVisual(ev.target.result, headerPosSlider ? headerPosSlider.value : 50);
        };
        reader.readAsDataURL(file);
    }

    if (headerDropzone && headerFileInput) {
        headerDropzone.addEventListener('click', function () {
            headerFileInput.click();
        });
        headerDropzone.addEventListener('dragover', function (e) {
            e.preventDefault();
            headerDropzone.classList.add('is-dragover');
        });
        headerDropzone.addEventListener('dragleave', function () {
            headerDropzone.classList.remove('is-dragover');
        });
        headerDropzone.addEventListener('drop', function (e) {
            e.preventDefault();
            headerDropzone.classList.remove('is-dragover');
            if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files[0]) {
                handleChosenFile(e.dataTransfer.files[0]);
            }
        });
        headerFileInput.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                handleChosenFile(this.files[0]);
            }
        });
    }

    if (headerPosSlider) {
        headerPosSlider.addEventListener('input', function () {
            const posVal = this.value;
            if (headerPosLabel) headerPosLabel.textContent = posVal + '%';
            if (previewImg && previewImg.style.display !== 'none') {
                previewImg.style.backgroundPosition = 'center ' + posVal + '%';
            }
        });
    }

    if (formUploadHeader) {
        formUploadHeader.addEventListener('submit', function (e) {
            e.preventDefault();
            if (!selectedFileObj && !currentHeaderUrl) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire('Belum Ada Foto', 'Silakan pilih foto header kelas terlebih dahulu.', 'info');
                } else {
                    alert('Silakan pilih foto header kelas terlebih dahulu.');
                }
                return;
            }

            const origHtml = btnSimpanHeader.innerHTML;
            btnSimpanHeader.disabled = true;
            btnSimpanHeader.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...';

            const fd = new FormData();
            if (selectedFileObj) {
                fd.append('header_foto', selectedFileObj);
            }
            fd.append('header_posisi', headerPosSlider ? headerPosSlider.value : '50');

            fetch('<?= base_url('walikelas/upload_header_kelas') ?>', {
                method: 'POST',
                body: fd
            })
            .then(r => r.json())
            .then(res => {
                btnSimpanHeader.disabled = false;
                btnSimpanHeader.innerHTML = origHtml;
                if (res.status === 'success') {
                    selectedFileObj = null;
                    if (headerFileInput) headerFileInput.value = '';
                    if (previewFileName) previewFileName.classList.add('d-none');
                    const freshUrl = res.url + (res.url.indexOf('?') === -1 ? '?v=' : '&v=') + Date.now();
                    applyHeroHeader(freshUrl, res.posisi);
                    updatePreviewVisual(freshUrl, parseInt(res.posisi, 10) || 50);

                    const modalEl = document.getElementById('modalUploadHeaderKelas');
                    if (modalEl && typeof bootstrap !== 'undefined') {
                        bootstrap.Modal.getOrCreateInstance(modalEl).hide();
                    }
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({ icon: 'success', title: 'Berhasil!', text: res.message, timer: 1800, showConfirmButton: false });
                    }
                } else {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire('Gagal', res.message || 'Gagal menyimpan foto header.', 'error');
                    } else {
                        alert(res.message || 'Gagal menyimpan foto header.');
                    }
                }
            })
            .catch(() => {
                btnSimpanHeader.disabled = false;
                btnSimpanHeader.innerHTML = origHtml;
                if (typeof Swal !== 'undefined') {
                    Swal.fire('Error', 'Terjadi kesalahan koneksi saat mengunggah foto.', 'error');
                } else {
                    alert('Terjadi kesalahan koneksi saat mengunggah foto.');
                }
            });
        });
    }

    if (btnHapusHeader) {
        btnHapusHeader.addEventListener('click', function () {
            const doDelete = () => {
                btnHapusHeader.disabled = true;
                fetch('<?= base_url('walikelas/hapus_header_kelas') ?>', { method: 'POST' })
                    .then(r => r.json())
                    .then(res => {
                        btnHapusHeader.disabled = false;
                        if (res.status === 'success') {
                            selectedFileObj = null;
                            if (headerFileInput) headerFileInput.value = '';
                            if (headerPosSlider) headerPosSlider.value = 50;
                            if (previewFileName) previewFileName.classList.add('d-none');
                            applyHeroHeader('', '50%');
                            updatePreviewVisual('', 50);
                            const modalEl = document.getElementById('modalUploadHeaderKelas');
                            if (modalEl && typeof bootstrap !== 'undefined') {
                                bootstrap.Modal.getOrCreateInstance(modalEl).hide();
                            }
                            if (typeof Swal !== 'undefined') {
                                Swal.fire({ icon: 'success', title: 'Dihapus', text: res.message, timer: 1600, showConfirmButton: false });
                            }
                        } else {
                            if (typeof Swal !== 'undefined') {
                                Swal.fire('Gagal', res.message || 'Gagal menghapus foto header.', 'error');
                            }
                        }
                    })
                    .catch(() => {
                        btnHapusHeader.disabled = false;
                    });
            };

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Hapus Foto Header?',
                    text: 'Tampilan header dashboard akan dikembalikan ke tema gradien default.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal'
                }).then(result => {
                    if (result.isConfirmed) doDelete();
                });
            } else if (confirm('Hapus foto header kelas?')) {
                doDelete();
            }
        });
    }
});
</script>

<!-- Modal Upload & Atur Foto Header Kelas -->
<div class="modal fade" id="modalUploadHeaderKelas" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-0 px-4 py-3" style="background: linear-gradient(135deg, #0f172a, #1e3a8a); color: #fff;">
                <div>
                    <h6 class="modal-title fw-bold mb-0"><i class="bi bi-image-fill text-warning me-2"></i>Foto Header Kelas <?= htmlspecialchars($rombel->rombel_nama) ?></h6>
                    <div class="small text-white-50" style="font-size: 0.75rem;">Unggah foto kebersamaan kelas sebagai banner utama dashboard wali kelas</div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form id="formUploadHeaderKelas" enctype="multipart/form-data">
                <div class="modal-body p-4">
                    <!-- Live Banner Preview -->
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label small fw-bold text-muted text-uppercase mb-0">Pratinjau Tampilan Header</label>
                            <span class="small text-muted">Disarankan foto landscape (rasio 16:5 / lebar)</span>
                        </div>
                        <div class="wk-preview-stage shadow-sm">
                            <div id="wkPreviewStageImg" class="wk-preview-stage-img"
                                 style="<?= $header_foto_url !== '' ? 'background-image: url(\'' . htmlspecialchars($header_foto_url, ENT_QUOTES, 'UTF-8') . '\'); background-position: center ' . htmlspecialchars($header_posisi_css, ENT_QUOTES, 'UTF-8') . ';' : 'display:none;' ?>"></div>
                            <div id="wkPreviewStageScrim" class="wk-preview-stage-scrim"
                                 style="<?= $header_foto_url !== '' ? '' : 'display:none;' ?>"></div>
                            <div class="position-relative h-100 d-flex flex-column justify-content-end p-3 text-white" style="z-index: 2;">
                                <div class="mb-1">
                                    <span class="badge bg-warning text-dark rounded-pill fw-bold" style="font-size: 0.68rem;">
                                        Kelas <?= htmlspecialchars($rombel->rombel_nama) ?>
                                    </span>
                                </div>
                                <div class="fw-bold fs-5 lh-sm" style="text-shadow: 0 2px 8px rgba(0,0,0,0.45);">Dashboard Wali Kelas</div>
                                <div class="small text-white-50" style="font-size: 0.72rem;">
                                    Wali Kelas: <?= htmlspecialchars($wali_guru->guru_namalengkap ?? $this->session->userdata('nama') ?? 'Wali Kelas') ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Dropzone File Picker -->
                    <div class="mb-3">
                        <input type="file" id="wkHeaderFileInput" name="header_foto" accept="image/jpeg,image/png,image/webp" class="d-none">
                        <div id="wkHeaderDropzone" class="wk-dropzone">
                            <i class="bi bi-cloud-arrow-up-fill text-primary fs-2 d-block mb-1"></i>
                            <div class="fw-bold text-dark small">Klik untuk pilih foto atau seret gambar ke sini</div>
                            <div class="text-muted" style="font-size: 0.74rem;">Format JPG, PNG, atau WEBP &bull; Ukuran maksimal 5 MB</div>
                            <div id="wkSelectedFileName" class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1 mt-2 d-none"></div>
                        </div>
                    </div>

                    <!-- Slider Posisi Vertikal -->
                    <div class="p-3 rounded-3 bg-light border">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label for="wkHeaderPosSlider" class="form-label small fw-bold text-dark mb-0">
                                <i class="bi bi-arrows-vertical text-primary me-1"></i> Atur Posisi Fokus Vertikal Foto
                            </label>
                            <span class="badge bg-primary rounded-pill" id="wkHeaderPosLabel"><?= htmlspecialchars($header_posisi_css) ?></span>
                        </div>
                        <input type="range" class="form-range" id="wkHeaderPosSlider" name="header_posisi" min="0" max="100" step="5" value="<?= (int) $header_posisi_num ?>">
                        <div class="d-flex justify-content-between text-muted" style="font-size: 0.7rem;">
                            <span>Atas (0%)</span>
                            <span>Tengah (50%)</span>
                            <span>Bawah (100%)</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 bg-light px-4 py-3 d-flex justify-content-between">
                    <button type="button" id="btnHapusHeaderKelas" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-semibold <?= $header_foto_url === '' ? 'd-none' : '' ?>">
                        <i class="bi bi-trash3 me-1"></i> Hapus Foto
                    </button>
                    <div class="d-flex gap-2 ms-auto">
                        <button type="button" class="btn btn-sm btn-light border rounded-pill px-3 fw-semibold" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" id="btnSimpanHeaderKelas" class="btn btn-sm btn-primary rounded-pill px-4 fw-bold shadow-sm">
                            <i class="bi bi-check-lg me-1"></i> Simpan Header Kelas
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Lightbox Foto Header Kelas Penuh -->
<div class="modal fade" id="modalLihatHeaderKelas" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content bg-dark border-0 rounded-4 overflow-hidden shadow-lg">
            <div class="modal-header border-0 py-2 px-3 text-white">
                <h6 class="modal-title fw-bold mb-0"><i class="bi bi-image me-2 text-warning"></i>Foto Kelas <?= htmlspecialchars($rombel->rombel_nama) ?></h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-0 text-center bg-black">
                <img id="wkLightboxHeaderImg" src="<?= htmlspecialchars($header_foto_url) ?>" alt="Foto Header Kelas" class="img-fluid" style="max-height: 82vh; object-fit: contain;">
            </div>
        </div>
    </div>
</div>
