<style>
    .profile-body {
        background: #f8fafc;
        min-height: 100vh;
        padding: 1.5rem;
        font-family: 'Inter', sans-serif;
    }

    .profile-header {
        background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
        color: white;
        border-radius: 24px;
        padding: 3rem 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.2);
        margin-bottom: 2rem;
    }

    .header-pattern {
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
        opacity: 0.05;
        background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0);
        background-size: 24px 24px;
    }

    .img-profile-lg {
        width: 130px;
        height: 130px;
        border-radius: 30px;
        object-fit: cover;
        border: 4px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 12px 24px -12px rgba(0, 0, 0, 0.5);
    }

    .nav-pills-premium {
        background: white;
        padding: 6px;
        border-radius: 16px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
        margin-bottom: 2rem;
        display: inline-flex;
        border: 1px solid #f1f5f9;
        flex-wrap: nowrap;
    }

    .nav-pills-premium .nav-link {
        border-radius: 12px;
        padding: 10px 24px;
        font-weight: 600;
        color: #64748b;
        transition: 0.2s;
        border: none;
        white-space: nowrap;
    }

    .nav-pills-premium .nav-link.active {
        background: var(--p-primary) !important;
        color: white !important;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2);
    }

    .info-label {
        color: #94a3b8;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 4px;
    }

    .info-value {
        color: #1e293b;
        font-weight: 600;
        font-size: 0.95rem;
    }

    .stat-mini-card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 20px;
        padding: 1.25rem;
        text-align: center;
        transition: 0.3s;
    }

    .stat-mini-card:hover {
        background: rgba(255, 255, 255, 0.15);
        transform: translateY(-3px);
    }

    .p-card {
        background: white;
        border-radius: 24px;
        border: none;
        box-shadow: 0 4px 20px -5px rgba(0, 0, 0, 0.05);
        transition: 0.3s;
    }

    /* Alerts Premium */
    .alert-premium {
        border: none;
        border-radius: 16px;
        padding: 1rem 1.5rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
    }

    @media (max-width: 768px) {
        .profile-body {
            padding: 1rem;
        }

        .profile-header {
            text-align: center;
            padding: 2.5rem 1.5rem;
        }

        .img-profile-lg {
            margin-bottom: 1.5rem;
        }

        .nav-pills-premium {
            display: flex;
            overflow-x: auto;
            white-space: nowrap;
            margin-bottom: 1.5rem;
        }
    }
    .student-mobile-wrapper {
        max-width: 450px;
        margin: 0 auto;
        background: #f8fafc;
        min-height: 100vh;
        box-shadow: 0 0 100px rgba(0, 0, 0, 0.1);
        position: relative;
    }
    .profile-header-container {
        padding: 3rem 1.5rem 2rem;
        background: #1e293b;
        border-radius: 24px;
        text-align: center;
        color: white;
        margin-bottom: 2rem;
        margin-top: -1.5rem;
        margin-left: -1rem;
        margin-right: -1rem;
    }

    .profile-img-box {
        position: relative;
        width: 100px;
        height: 100px;
        margin: 0 auto 1.5rem;
    }

    .profile-img-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
        border: 4px solid rgba(255, 255, 255, 0.1);
        padding: 4px;
        background: #1e293b;
    }

    .status-dot {
        position: absolute;
        bottom: 5px;
        right: 5px;
        width: 18px;
        height: 18px;
        background: #10b981;
        border: 3px solid #1e293b;
        border-radius: 50%;
    }

    .profile-name {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 0.25rem;
        letter-spacing: -0.5px;
    }

    .profile-role {
        font-size: 0.85rem;
        color: rgba(255, 255, 255, 0.6);
        margin-bottom: 1.5rem;
        font-weight: 500;
    }
</style>

<div class="profile-body">
    <button type="button" class="btn btn-outline-secondary mb-3" data-sasti-pwa-settings hidden>Pengaturan aplikasi &amp; notifikasi</button>

    <!-- Flash Messages -->
    <?php if ($this->session->flashdata('success_profile')): ?>
        <div class="alert alert-success alert-premium alert-dismissible fade show mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-check-circle-fill fs-4 me-3"></i>
                <div><?= $this->session->flashdata('success_profile') ?></div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error_profile')): ?>
        <div class="alert alert-danger alert-premium alert-dismissible fade show mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
                <div><?= $this->session->flashdata('error_profile') ?></div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($guru): ?>
        <!-- MOBILE HEADER -->
        <div class="d-block d-md-none" style="background-color: #1c2331; padding: 30px 20px 60px 20px; text-align: center; border-bottom-left-radius: 30px; border-bottom-right-radius: 30px; margin: -1.5rem -1rem 2rem -1rem;">
            <h4 class="text-white fw-bold mb-1">Teacher Profile</h4>
            <div class="text-white-50 small mb-0"><?= htmlspecialchars($guru['guru_namalengkap']) ?></div>
        </div>
        
        <!-- Action buttons for mobile -->
        <div class="d-flex d-md-none justify-content-center flex-wrap gap-2 mb-4 position-relative px-2" style="margin-top: -50px; z-index: 10;">
            <a href="<?= base_url('home') ?>" class="btn btn-sm btn-light fw-bold text-primary rounded-pill px-3 shadow-sm">
                <i class="bi bi-arrow-left me-1"></i> Dashboard
            </a>
        </div>

        <!-- ========== PROFILE GURU ========== -->
        <div class="profile-header d-none d-md-block">
            <div class="header-pattern"></div>
            <div class="d-flex align-items-center flex-wrap position-relative" style="z-index: 1;">
                <div class="text-center text-md-start mb-3 mb-md-0 me-md-4">
                    <?php
                    $foto = !empty($guru['foto']) ? $guru['foto'] : 'default.jpg';
                    $foto_path = FCPATH . 'assets/foto_guru/' . $foto;
                    if (!file_exists($foto_path) || empty($guru['foto'])) {
                        $foto = 'default.jpg';
                    }
                    ?>
                    <img src="<?= base_url('assets/foto_guru/' . $foto) ?>" alt="Foto Guru"
                        class="img-profile-lg shadow-lg">
                </div>
                <div class="flex-grow-1 text-center text-md-start">
                    <span class="badge bg-white bg-opacity-20 rounded-pill px-3 py-2 mb-2"
                        style="font-size: 0.7rem;">TEACHER PROFILE</span>
                    <h2 class="mb-2 fw-bold">
                        <?= htmlspecialchars($guru['guru_namalengkap']) ?>
                    </h2>
                    <div
                        class="d-flex flex-wrap gap-4 justify-content-center justify-content-md-start opacity-90 fw-medium">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-card-text me-2"></i>
                            <span>NIP: <?= htmlspecialchars($guru['guru_nip']) ?></span>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="bi bi-mortarboard-fill me-2"></i>
                            <span><?= htmlspecialchars($guru['guru_mapel'] ?? '-') ?></span>
                        </div>
                    </div>
                </div>
                <div class="ms-md-auto mt-3 mt-md-0">
                    <a href="<?= base_url('home') ?>" class="btn btn-white rounded-pill px-4 fw-bold text-primary shadow-sm"
                        style="background: white;">
                        <i class="bi bi-arrow-left me-1"></i> Dashboard
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mx-auto">
                <div class="p-card p-5">
                    <h5 class="mb-4 fw-bold text-dark d-flex align-items-center">
                        <span class="p-2 bg-primary bg-opacity-10 rounded-3 me-3 text-primary">
                            <i class="bi bi-shield-lock-fill"></i>
                        </span>
                        Ubah Password
                    </h5>
                    <form action="<?= base_url('auth/action_ganti_password') ?>" method="post">
                        <div class="mb-3">
                            <label for="old_password" class="info-label">Password Saat Ini</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i
                                        class="bi bi-key-fill text-muted"></i></span>
                                <input type="password" class="form-control border-start-0 ps-0" id="old_password"
                                    name="old_password" placeholder="••••••••" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="new_password" class="info-label">Password Baru</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i
                                        class="bi bi-lock-fill text-muted"></i></span>
                                <input type="password" class="form-control border-start-0 ps-0" id="new_password"
                                    name="new_password" placeholder="Minimal 6 karakter" required>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label for="confirm_password" class="info-label">Konfirmasi Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i
                                        class="bi bi-check-circle-fill text-muted"></i></span>
                                <input type="password" class="form-control border-start-0 ps-0" id="confirm_password"
                                    name="confirm_password" placeholder="Ulangi password" required>
                            </div>
                        </div>
                        <div class="d-grid shadow-sm">
                            <button type="submit" class="btn btn-primary py-3 fw-bold rounded-3">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-6 mx-auto">
                <div class="p-card p-5">
                    <div class="d-flex align-items-center mb-4">
                        <span class="p-2 bg-primary bg-opacity-10 rounded-3 me-3 text-primary">
                            <i class="bi bi-camera-fill"></i>
                        </span>
                        <div>
                            <h5 class="mb-0 fw-bold text-dark">Ubah Foto Profil</h5>
                            <p class="mb-0 text-muted small">Unggah foto baru untuk akun guru Anda.</p>
                        </div>
                    </div>

                    <form action="<?= base_url('profile/update_foto_guru') ?>" method="post"
                        enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="foto" class="info-label">Pilih Foto Baru</label>
                            <input type="file" class="form-control" id="foto" name="foto" accept="image/*" required>
                            <div class="form-text">Format yang didukung: JPG, PNG, WEBP. Maksimal 2MB.</div>
                        </div>
                        <div class="mb-4 text-center">
                            <div class="p-3 bg-light rounded-3">
                                <img src="<?= base_url('assets/foto_guru/' . $foto) ?>" alt="Preview Foto Guru"
                                    class="img-profile-lg shadow-lg" id="fotoGuruPreview">
                                <p class="mt-2 mb-0 text-muted small">Pratinjau foto baru akan muncul di sini.</p>
                            </div>
                        </div>
                        <div class="d-grid shadow-sm">
                            <button type="submit" class="btn btn-primary py-3 fw-bold rounded-3">
                                <i class="bi bi-cloud-upload-fill me-2"></i> Simpan Foto Profil
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    <?php else: ?>
        <!-- ========== PROFILE SISWA ========== -->
        <?php if ($is_siswa && !empty($siswa)): ?>
            <div class="student-mobile-wrapper pb-5">
                <?php
                    $jenis_kelamin_display = ($siswa['jenis_kelamin'] == 'l') ? 'Laki-laki' : 'Perempuan';
                    $foto = !empty($siswa['foto']) ? $siswa['foto'] : 'default.jpg';
                    $foto_path = FCPATH . 'assets/foto_siswa/' . $foto;
                    if (!file_exists($foto_path) || empty($siswa['foto'])) {
                        $foto = 'default.jpg';
                    }

                    $header_content = '
                    <div class="text-center" style="margin-top: -30px;">
                        <div class="profile-img-box mb-2">
                            <img src="' . base_url('assets/foto_siswa/' . $foto) . '" loading="lazy" alt="Profile" class="shadow-sm">
                            <div class="status-dot"></div>
                        </div>
                        <h3 class="fw-bold outfit text-white mb-1" style="letter-spacing: -0.5px;">
                            ' . htmlspecialchars($siswa['nama']) . '
                        </h3>
                        <p class="text-white-50 mb-3" style="font-size: 0.85rem;">
                            Siswa - ' . htmlspecialchars($siswa['rombel_nama'] ?? '-') . ' <br> NISN: ' . htmlspecialchars($siswa['nisn'] ?? '-') . '
                        </p>
                        <div class="d-flex gap-2 justify-content-center mt-3">
                            <a href="' . base_url('profile/edit_profil') . '" class="btn btn-sm bg-white bg-opacity-25 border-0 rounded-pill px-3 text-white shadow-sm" style="backdrop-filter: blur(5px);">
                                <i class="bi bi-pencil-square"></i> Edit Profil
                            </a>
                            <a href="' . base_url('profile/cetak_kartu/' . $siswa['nim']) . '" class="btn btn-sm bg-white bg-opacity-10 border border-white border-opacity-25 rounded-pill px-3 text-white shadow-sm" target="_blank" style="backdrop-filter: blur(5px);">
                                <i class="bi bi-printer"></i> Cetak Kartu
                            </a>
                        </div>
                    </div>';

                    $this->load->view('components/mobile_header', [
                        'header_title' => '',
                        'header_back_url' => base_url('home'),
                        'header_content' => $header_content,
                        'header_extra_styles' => 'margin-bottom: 2rem; margin-top: -1.5rem; margin-left: -1rem; margin-right: -1rem;'
                    ]);
                ?>

                <div class="px-4 mb-4 mt-n3 position-relative" style="z-index: 10;">
                    <div class="row g-2">
                        <div class="col-4">
                            <div class="card border-0 shadow-sm rounded-4 text-center p-3 h-100">
                                <h5 class="fw-bold mb-1 text-primary"><?= isset($reward) ? number_format($reward) : 0 ?></h5>
                                <span class="extra-small text-muted fw-bold text-uppercase">Reward</span>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="card border-0 shadow-sm rounded-4 text-center p-3 h-100">
                                <h5 class="fw-bold mb-1 text-danger"><?= isset($pelanggaran) ? number_format($pelanggaran) : 0 ?></h5>
                                <span class="extra-small text-muted fw-bold text-uppercase">Point</span>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="card border-0 shadow-sm rounded-4 text-center p-3 h-100">
                                <h5 class="fw-bold mb-1 text-success">Rp<?= isset($saldo_emoney) ? number_format($saldo_emoney / 1000, 0) : '0' ?>k</h5>
                                <span class="extra-small text-muted fw-bold text-uppercase">E-Money</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tab Navigation -->
                <div class="px-3 mb-3">
                    <ul class="nav nav-pills nav-pills-premium d-flex w-100 bg-white shadow-sm" id="profileTab" role="tablist" style="overflow-x: auto; padding: 6px; border-radius: 16px; flex-wrap: nowrap; -webkit-overflow-scrolling: touch;">
                        <li class="nav-item flex-fill text-center" role="presentation">
                            <button class="nav-link active w-100 px-2 py-2" id="info-tab" data-bs-toggle="tab" data-bs-target="#info" type="button" role="tab" style="font-size: 0.85rem; border-radius: 12px; white-space: nowrap;">
                                <i class="bi bi-person-badge-fill me-1"></i>Informasi
                            </button>
                        </li>
                        <li class="nav-item flex-fill text-center" role="presentation">
                            <button class="nav-link w-100 px-2 py-2" id="aktivitas-tab" data-bs-toggle="tab" data-bs-target="#aktivitas" type="button" role="tab" style="font-size: 0.85rem; border-radius: 12px; white-space: nowrap;">
                                <i class="bi bi-graph-up-arrow me-1"></i>Aktivitas
                            </button>
                        </li>
                        <li class="nav-item flex-fill text-center" role="presentation">
                            <button class="nav-link w-100 px-2 py-2" id="password-tab" data-bs-toggle="tab" data-bs-target="#password" type="button" role="tab" style="font-size: 0.85rem; border-radius: 12px; white-space: nowrap;">
                                <i class="bi bi-shield-lock-fill me-1"></i>Keamanan
                            </button>
                        </li>
                    </ul>
                </div>

                <div class="tab-content px-4" id="profileTabContent">
                    <!-- Tab Informasi -->
                    <div class="tab-pane fade show active" id="info" role="tabpanel">
                        <div class="d-flex flex-column gap-3">
                            <!-- Informasi Akademik -->
                            <div class="card border-0 shadow-sm rounded-4">
                                <div class="card-body p-4">
                                    <h6 class="fw-bold mb-3 d-flex align-items-center">
                                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-2 me-2 d-inline-flex">
                                            <i class="bi bi-mortarboard-fill"></i>
                                        </div>
                                        Informasi Akademik
                                    </h6>
                                    <div class="row g-3">
                                        <div class="col-6">
                                            <small class="text-muted text-uppercase fw-bold" style="font-size: 0.65rem;">NIM / Username</small>
                                            <div class="fw-bold text-primary" style="font-size: 0.9rem;"><?= htmlspecialchars($siswa['nim']) ?></div>
                                        </div>
                                        <div class="col-6">
                                            <small class="text-muted text-uppercase fw-bold" style="font-size: 0.65rem;">NISN</small>
                                            <div class="fw-bold" style="font-size: 0.9rem;"><?= htmlspecialchars($siswa['nisn'] ?? '-') ?></div>
                                        </div>
                                        <div class="col-6">
                                            <small class="text-muted text-uppercase fw-bold" style="font-size: 0.65rem;">Kelas Saat Ini</small>
                                            <div class="fw-bold" style="font-size: 0.9rem;"><?= htmlspecialchars($siswa['rombel_nama'] ?? '-') ?></div>
                                        </div>
                                        <div class="col-6">
                                            <small class="text-muted text-uppercase fw-bold" style="font-size: 0.65rem;">Status Akun</small>
                                            <div><span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3">Aktif</span></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Akun Pembelajaran (Belajar.id) -->
                            <?php 
                            $b_email_prof = $siswa['belajarid_email'] ?? '';
                            $b_pass_prof = $siswa['belajarid_password'] ?? '';
                            $b_status_prof = $siswa['belajarid_status'] ?? 'Tersedia';
                            $has_b_prof = !empty($b_email_prof);
                            ?>
                            <div class="card border-0 shadow-sm rounded-4 overflow-hidden position-relative">
                                <div style="height: 4px; background: linear-gradient(90deg, #4285F4 0%, #EA4335 25%, #FBBC05 50%, #34A853 75%, #4285F4 100%);"></div>
                                <div class="card-body p-4">
                                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="d-flex align-items-center justify-content-center rounded-3 shadow-sm bg-white border" style="width: 36px; height: 36px;">
                                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                                                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                                                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" fill="#FBBC05"/>
                                                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" fill="#EA4335"/>
                                                </svg>
                                            </div>
                                            <div>
                                                <h6 class="fw-bold mb-0">Akun Pembelajaran (Belajar.id)</h6>
                                                <small class="text-muted" style="font-size: 0.72rem;">Kemendikbudristek</small>
                                            </div>
                                        </div>
                                        <?php if ($has_b_prof): ?>
                                            <span class="badge rounded-pill px-3 py-1 fw-bold" style="background-color: #dcfce7; color: #15803d; font-size: 0.75rem;">
                                                <i class="bi bi-check-circle-fill me-1"></i> <?= htmlspecialchars($b_status_prof ?: 'Aktif') ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>

                                    <?php if ($has_b_prof): ?>
                                        <div class="row g-3">
                                            <div class="col-12 col-md-6">
                                                <small class="text-muted text-uppercase fw-bold" style="font-size: 0.65rem;">Email / Akun Belajar.id</small>
                                                <div class="d-flex align-items-center justify-content-between p-2.5 px-3 mt-1 rounded-3 bg-light border">
                                                    <span class="fw-bold text-dark text-truncate me-2" id="profBIdEmail" style="font-size: 0.88rem; font-family: monospace;">
                                                        <?= htmlspecialchars($b_email_prof) ?>
                                                    </span>
                                                    <button type="button" class="btn btn-sm btn-outline-primary border-0 rounded-pill px-2.5 py-0.5 d-flex align-items-center gap-1" style="font-size: 0.72rem;" onclick="copyProfText('profBIdEmail', this)">
                                                        <i class="bi bi-clipboard"></i> <span>Salin</span>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <small class="text-muted text-uppercase fw-bold" style="font-size: 0.65rem;">Password Awal</small>
                                                <div class="d-flex align-items-center justify-content-between p-2.5 px-3 mt-1 rounded-3 bg-light border">
                                                    <span class="fw-bold text-dark" id="profBIdPass" data-real-pass="<?= htmlspecialchars($b_pass_prof) ?>" style="font-size: 0.88rem; font-family: monospace; letter-spacing: 1px;">
                                                        ••••••••
                                                    </span>
                                                    <div class="d-flex align-items-center gap-1">
                                                        <button type="button" class="btn btn-sm btn-light border rounded-pill px-2 py-0.5 text-muted d-flex align-items-center gap-1" style="font-size: 0.72rem;" onclick="toggleProfPass(this)">
                                                            <i class="bi bi-eye"></i> <span class="eye-label">Lihat</span>
                                                        </button>
                                                        <button type="button" class="btn btn-sm btn-outline-primary border-0 rounded-pill px-2.5 py-0.5 d-flex align-items-center gap-1" style="font-size: 0.72rem;" onclick="copyProfPass(this)">
                                                            <i class="bi bi-clipboard"></i> <span>Salin</span>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mt-3 pt-2 border-top">
                                            <small class="text-muted" style="font-size: 0.75rem;">
                                                <i class="bi bi-shield-check text-success me-1"></i> Gunakan untuk Google Classroom, Canva Edu, Chromebook & Akun Siswa.
                                            </small>
                                            <a href="https://accounts.google.com" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-primary rounded-pill px-3 py-1.5 fw-semibold d-inline-flex align-items-center gap-1" style="font-size: 0.75rem;">
                                                <i class="bi bi-box-arrow-up-right"></i> Buka Google Login
                                            </a>
                                        </div>
                                    <?php else: ?>
                                        <div class="p-3 bg-light rounded-3 text-center">
                                            <p class="text-muted small mb-0" style="font-size: 0.8rem;">
                                                <i class="bi bi-info-circle me-1 text-warning"></i> Akun Belajar.id belum terdaftar atau masih dalam proses sinkronisasi Dapodik. Silakan hubungi admin sekolah jika memerlukan akun.
                                            </p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <script>
                            function toggleProfPass(btn) {
                                const passEl = document.getElementById('profBIdPass');
                                const eyeIcon = btn.querySelector('i');
                                const eyeLabel = btn.querySelector('.eye-label');
                                const realPass = passEl ? (passEl.getAttribute('data-real-pass') || '') : '';
                                if (!passEl) return;
                                if (passEl.textContent.trim() === '••••••••') {
                                    passEl.textContent = realPass;
                                    passEl.style.letterSpacing = '0.5px';
                                    eyeIcon.className = 'bi bi-eye-slash';
                                    eyeLabel.textContent = 'Sembunyi';
                                    btn.classList.add('btn-secondary', 'text-white');
                                    btn.classList.remove('btn-light', 'text-muted');
                                } else {
                                    passEl.textContent = '••••••••';
                                    passEl.style.letterSpacing = '1px';
                                    eyeIcon.className = 'bi bi-eye';
                                    eyeLabel.textContent = 'Lihat';
                                    btn.classList.remove('btn-secondary', 'text-white');
                                    btn.classList.add('btn-light', 'text-muted');
                                }
                            }
                            function copyProfText(elId, btn) {
                                const el = document.getElementById(elId);
                                const txt = el ? el.textContent.trim() : '';
                                doProfCopy(txt, btn);
                            }
                            function copyProfPass(btn) {
                                const passEl = document.getElementById('profBIdPass');
                                const txt = passEl ? (passEl.getAttribute('data-real-pass') || passEl.textContent.trim()) : '';
                                doProfCopy(txt, btn);
                            }
                            function doProfCopy(text, btn) {
                                if (!text) return;
                                if (navigator.clipboard && window.isSecureContext) {
                                    navigator.clipboard.writeText(text).then(showDone).catch(() => fallback(text));
                                } else {
                                    fallback(text);
                                }
                                function showDone() {
                                    const orig = btn.innerHTML;
                                    btn.innerHTML = '<i class="bi bi-check2 text-success"></i> <span class="text-success">Tersalin!</span>';
                                    setTimeout(() => { btn.innerHTML = orig; }, 2000);
                                }
                                function fallback(val) {
                                    const t = document.createElement('textarea');
                                    t.value = val;
                                    t.style.position = 'fixed';
                                    t.style.left = '-9999px';
                                    document.body.appendChild(t);
                                    t.select();
                                    try { document.execCommand('copy'); showDone(); } catch(e) {}
                                    document.body.removeChild(t);
                                }
                            }
                            </script>

                            <!-- Data Pribadi -->
                            <div class="card border-0 shadow-sm rounded-4">
                                <div class="card-body p-4">
                                    <h6 class="fw-bold mb-3 d-flex align-items-center">
                                        <div class="bg-success bg-opacity-10 text-success rounded-circle p-2 me-2 d-inline-flex">
                                            <i class="bi bi-person-vcard-fill"></i>
                                        </div>
                                        Data Pribadi
                                    </h6>
                                    <div class="row g-3">
                                        <div class="col-6">
                                            <small class="text-muted text-uppercase fw-bold" style="font-size: 0.65rem;">Jenis Kelamin</small>
                                            <div class="fw-bold" style="font-size: 0.9rem;"><?= htmlspecialchars($jenis_kelamin_display) ?></div>
                                        </div>
                                        <div class="col-6">
                                            <small class="text-muted text-uppercase fw-bold" style="font-size: 0.65rem;">Agama</small>
                                            <div class="fw-bold" style="font-size: 0.9rem;"><?= htmlspecialchars($siswa['agama'] ?? '-') ?></div>
                                        </div>
                                        <div class="col-6">
                                            <small class="text-muted text-uppercase fw-bold" style="font-size: 0.65rem;">Tempat Lahir</small>
                                            <div class="fw-bold" style="font-size: 0.9rem;"><?= htmlspecialchars($siswa['tempat_lahir'] ?? '-') ?></div>
                                        </div>
                                        <div class="col-6">
                                            <small class="text-muted text-uppercase fw-bold" style="font-size: 0.65rem;">Tanggal Lahir</small>
                                            <div class="fw-bold" style="font-size: 0.9rem;"><?= !empty($siswa['tgl_lahir']) ? date('d F Y', strtotime($siswa['tgl_lahir'])) : '-' ?></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Data Orang Tua -->
                            <div class="card border-0 shadow-sm rounded-4">
                                <div class="card-body p-4">
                                    <h6 class="fw-bold mb-3 d-flex align-items-center">
                                        <div class="bg-info bg-opacity-10 text-info rounded-circle p-2 me-2 d-inline-flex">
                                            <i class="bi bi-people-fill"></i>
                                        </div>
                                        Keluarga & Wali
                                    </h6>
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <small class="text-muted text-uppercase fw-bold" style="font-size: 0.65rem;">Nama Ayah</small>
                                            <div class="fw-bold" style="font-size: 0.9rem;"><?= htmlspecialchars($siswa['nama_ayah'] ?? '-') ?></div>
                                        </div>
                                        <div class="col-12">
                                            <small class="text-muted text-uppercase fw-bold" style="font-size: 0.65rem;">Nama Ibu</small>
                                            <div class="fw-bold" style="font-size: 0.9rem;"><?= htmlspecialchars($siswa['nama_ibu'] ?? '-') ?></div>
                                        </div>
                                        <div class="col-12">
                                            <small class="text-muted text-uppercase fw-bold" style="font-size: 0.65rem;">Nama Wali</small>
                                            <div class="fw-bold" style="font-size: 0.9rem;"><?= htmlspecialchars($siswa['nama_wali'] ?? '-') ?></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Kontak & Lokasi -->
                            <div class="card border-0 shadow-sm rounded-4">
                                <div class="card-body p-4">
                                    <h6 class="fw-bold mb-3 d-flex align-items-center">
                                        <div class="bg-warning bg-opacity-10 text-warning rounded-circle p-2 me-2 d-inline-flex">
                                            <i class="bi bi-geo-alt-fill"></i>
                                        </div>
                                        Kontak & Alamat
                                    </h6>
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <small class="text-muted text-uppercase fw-bold" style="font-size: 0.65rem;">Alamat Lengkap</small>
                                            <div class="fw-medium" style="font-size: 0.85rem; line-height: 1.4;"><?= htmlspecialchars($siswa['alamat_lengkap'] ?? '-') ?></div>
                                        </div>
                                        <div class="col-6">
                                            <small class="text-muted text-uppercase fw-bold" style="font-size: 0.65rem;">Email</small>
                                            <div class="fw-bold text-truncate" style="font-size: 0.9rem;"><?= htmlspecialchars($siswa['email'] ?? '-') ?></div>
                                        </div>
                                        <div class="col-6">
                                            <small class="text-muted text-uppercase fw-bold" style="font-size: 0.65rem;">No. WhatsApp</small>
                                            <div class="fw-bold" style="font-size: 0.9rem;"><?= htmlspecialchars($siswa['no_hp'] ?? '-') ?></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tab Aktivitas -->
                    <div class="tab-pane fade" id="aktivitas" role="tabpanel">
                        <div class="d-flex flex-column gap-3">
                            <div class="card border-0 shadow-sm rounded-4">
                                <div class="card-body p-4">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h6 class="fw-bold mb-0 d-flex align-items-center">
                                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-2 me-2 d-inline-flex">
                                                <i class="bi bi-graph-up-arrow"></i>
                                            </div>
                                            Statistik Perkembangan
                                        </h6>
                                        <form method="get" action="<?= base_url('profile') ?>" id="formTahun">
                                            <select name="tahun" class="form-select form-select-sm border-0 bg-light fw-bold rounded-pill px-2" style="width: auto; font-size: 0.75rem;" onchange="document.getElementById('formTahun').submit()">
                                                <?php for ($y = date('Y'); $y >= date('Y') - 3; $y--): ?>
                                                    <option value="<?= $y ?>" <?= ($tahun == $y) ? 'selected' : '' ?>><?= $y ?></option>
                                                <?php endfor; ?>
                                            </select>
                                        </form>
                                    </div>
                                    <div style="height: 250px;">
                                        <canvas id="chartSaya"></canvas>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-2">
                                <div class="col-6">
                                    <a href="<?= base_url('profile/detail_reward/' . $username) ?>" class="text-decoration-none">
                                        <div class="card border-0 shadow-sm rounded-4 text-center p-3 h-100">
                                            <div class="bg-success bg-opacity-10 text-success rounded-circle d-inline-flex mx-auto mb-2 p-2">
                                                <i class="bi bi-award-fill fs-5"></i>
                                            </div>
                                            <h4 class="fw-bold text-dark mb-0"><?= isset($reward) ? number_format($reward) : 0 ?></h4>
                                            <small class="text-muted fw-bold text-uppercase" style="font-size: 0.65rem;">Reward</small>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-6">
                                    <a href="<?= base_url('profile/detail_pelanggaran/' . $username) ?>" class="text-decoration-none">
                                        <div class="card border-0 shadow-sm rounded-4 text-center p-3 h-100">
                                            <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-inline-flex mx-auto mb-2 p-2">
                                                <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                                            </div>
                                            <h4 class="fw-bold text-dark mb-0"><?= isset($pelanggaran) ? number_format($pelanggaran) : 0 ?></h4>
                                            <small class="text-muted fw-bold text-uppercase" style="font-size: 0.65rem;">Pelanggaran</small>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-6">
                                    <a href="<?= base_url('profile/detail_absen/' . $siswa['nim']) ?>" class="text-decoration-none">
                                        <div class="card border-0 shadow-sm rounded-4 text-center p-3 h-100">
                                            <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-inline-flex mx-auto mb-2 p-2">
                                                <i class="bi bi-calendar-check-fill fs-5"></i>
                                            </div>
                                            <h4 class="fw-bold text-dark mb-0"><?= isset($absen) ? number_format($absen) : 0 ?></h4>
                                            <small class="text-muted fw-bold text-uppercase" style="font-size: 0.65rem;">Izin/Absen</small>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-6">
                                    <div class="card border-0 shadow-sm rounded-4 text-center p-3 h-100">
                                        <div class="bg-info bg-opacity-10 text-info rounded-circle d-inline-flex mx-auto mb-2 p-2">
                                            <i class="bi bi-lightning-charge-fill fs-5"></i>
                                        </div>
                                        <h4 class="fw-bold text-dark mb-0">
                                            <?php
                                            $total_poin = (isset($reward) ? $reward * 10 : 0) - (isset($pelanggaran) ? $pelanggaran * 5 : 0);
                                            echo number_format($total_poin);
                                            ?>
                                        </h4>
                                        <small class="text-muted fw-bold text-uppercase" style="font-size: 0.65rem;">Kredit Poin</small>
                                    </div>
                                </div>
                            </div>

                            <a class="btn btn-primary w-100 py-3 rounded-4 fw-bold shadow-sm mt-1" href="<?= base_url('profile/laporan_saya') ?>">
                                <i class="bi bi-file-earmark-bar-graph-fill me-2"></i>Buka Laporan Aktivitas
                            </a>
                        </div>
                    </div>

                    <!-- Tab Keamanan -->
                    <div class="tab-pane fade" id="password" role="tabpanel">
                        <div class="card border-0 shadow-sm rounded-4">
                            <div class="card-body p-4">
                                <h6 class="fw-bold mb-3 d-flex align-items-center">
                                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-2 me-2 d-inline-flex">
                                        <i class="bi bi-shield-lock-fill"></i>
                                    </div>
                                    Ubah Password
                                </h6>
                                <form action="<?= base_url('auth/action_ganti_password') ?>" method="post">
                                    <div class="mb-3">
                                        <small class="text-muted text-uppercase fw-bold" style="font-size: 0.65rem;">Password Saat Ini</small>
                                        <div class="input-group mt-1">
                                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-key-fill text-muted"></i></span>
                                            <input type="password" class="form-control border-start-0 ps-0" id="old_password_s" name="old_password" placeholder="••••••••" required>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <small class="text-muted text-uppercase fw-bold" style="font-size: 0.65rem;">Password Baru</small>
                                        <div class="input-group mt-1">
                                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock-fill text-muted"></i></span>
                                            <input type="password" class="form-control border-start-0 ps-0" id="new_password_s" name="new_password" placeholder="Minimal 6 karakter" required>
                                        </div>
                                    </div>
                                    <div class="mb-4">
                                        <small class="text-muted text-uppercase fw-bold" style="font-size: 0.65rem;">Konfirmasi Password</small>
                                        <div class="input-group mt-1">
                                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-check-circle-fill text-muted"></i></span>
                                            <input type="password" class="form-control border-start-0 ps-0" id="confirm_password_s" name="confirm_password" placeholder="Ulangi password baru" required>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100 py-3 fw-bold rounded-4 shadow-sm">
                                        Simpan Password Baru
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <img src="<?= base_url('assets/img/illustrations/no-data.svg') ?>" alt="No Data" class="img-fluid mb-4"
                    style="max-width: 200px;">
                <h4 class="fw-bold text-dark">Data Profil Tidak Ditemukan</h4>
                <p class="text-muted">Mohon hubungi administrator untuk verifikasi data Anda.</p>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <?php if (!$guru && !$siswa): ?>
        <div class="text-center py-5">
            <img src="<?= base_url('assets/img/illustrations/no-data.svg') ?>" alt="No Data" class="img-fluid mb-4"
                style="max-width: 200px;">
            <h4 class="fw-bold text-dark">Data Profil Tidak Ditemukan</h4>
            <p class="text-muted">Mohon hubungi administrator untuk verifikasi data Anda.</p>
        </div>
    <?php endif; ?>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    <?php if ($is_siswa && !empty($siswa)): ?>
        const lbl = <?= json_encode($bulan_labels ?? []) ?>;
        const dReward = <?= json_encode($bulan_reward ?? []) ?>;
        const dPelanggaran = <?= json_encode($bulan_pelanggaran ?? []) ?>;
        const dIzin = <?= json_encode($bulan_izin ?? []) ?>;

        if (document.getElementById('chartSaya')) {
            const ctx = document.getElementById('chartSaya').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: lbl,
                    datasets: [
                        {
                            label: 'Reward',
                            data: dReward,
                            backgroundColor: 'rgba(16, 185, 129, 0.1)',
                            borderColor: 'rgba(16, 185, 129, 1)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4,
                            pointRadius: 4,
                            pointHoverRadius: 6
                        },
                        {
                            label: 'Pelanggaran',
                            data: dPelanggaran,
                            backgroundColor: 'rgba(239, 68, 68, 0.1)',
                            borderColor: 'rgba(239, 68, 68, 1)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4,
                            pointRadius: 4,
                            pointHoverRadius: 6
                        },
                        {
                            label: 'Izin',
                            data: dIzin,
                            backgroundColor: 'rgba(245, 158, 11, 0.1)',
                            borderColor: 'rgba(245, 158, 11, 1)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4,
                            pointRadius: 4,
                            pointHoverRadius: 6
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                padding: 20,
                                usePointStyle: true,
                                boxWidth: 8,
                                font: {
                                    size: 13,
                                    family: "'Inter', sans-serif",
                                    weight: '600'
                                }
                            }
                        },
                        tooltip: {
                            padding: 12,
                            backgroundColor: 'rgba(30, 41, 59, 0.9)',
                            titleFont: { size: 14, weight: 'bold' },
                            bodyFont: { size: 13 },
                            cornerRadius: 12,
                            displayColors: true
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(0,0,0,0.03)', drawBorder: false },
                            ticks: {
                                stepSize: 1,
                                font: { family: "'Inter', sans-serif", size: 12 }
                            }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { font: { family: "'Inter', sans-serif", size: 12 } }
                        }
                    }
                }
            });
        }
    <?php endif; ?>
</script>

<script>
    const fotoInput = document.getElementById('foto');
    const fotoPreview = document.getElementById('fotoGuruPreview');

    if (fotoInput && fotoPreview) {
        fotoInput.addEventListener('change', function (event) {
            const file = event.target.files && event.target.files[0];
            if (!file) {
                return;
            }

            if (!file.type.startsWith('image/')) {
                return;
            }

            const reader = new FileReader();
            reader.onload = function (e) {
                fotoPreview.src = e.target.result;
            };
            reader.readAsDataURL(file);
        });
    }
</script>

<!-- SweetAlert untuk notifikasi -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php if ($this->session->flashdata('success_password')): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '<?= $this->session->flashdata('success_password') ?>',
            confirmButtonText: 'OK',
            confirmButtonColor: '#4f46e5',
            timer: 3000,
            customClass: {
                popup: 'rounded-4',
                confirmButton: 'btn btn-primary rounded-pill px-4'
            }
        });
    </script>
<?php endif; ?>
<?php if ($this->session->flashdata('error_password')): ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: '<?= $this->session->flashdata('error_password') ?>',
            confirmButtonText: 'OK',
            confirmButtonColor: '#ef4444',
            customClass: {
                popup: 'rounded-4',
                confirmButton: 'btn btn-danger rounded-pill px-4'
            }
        });
    </script>
<?php endif; ?>
