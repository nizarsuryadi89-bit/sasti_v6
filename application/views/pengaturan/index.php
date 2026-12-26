<?php
// Ensure variables exist
$active_tab = isset($active_tab) ? $active_tab : 'sekolah';
$sekolah = isset($sekolah) ? $sekolah : (object)[];
$menus = isset($menus) ? $menus : [];
$submenus = isset($submenus) ? $submenus : [];
$hak_akses = isset($hak_akses) ? $hak_akses : [];
$available_roles = isset($available_roles) ? $available_roles : [
    'administrator', 'superadmin', 'admin', 'guru', 'operator', 
    'kasir', 'siswa', 'orangtua', 'walikelas', 'bk', 'kepsek', 'wakasek'
];
$tahun_ajaran = isset($tahun_ajaran) ? $tahun_ajaran : [];
$active_ta = isset($active_ta) ? $active_ta : '-';
$system_info = isset($system_info) ? $system_info : [];
?>

<style>
    :root {
        --erp-bg: #f8fafc;
        --erp-card: #ffffff;
        --erp-primary: #4f46e5;
        --erp-primary-hover: #4338ca;
        --erp-primary-soft: rgba(79, 70, 229, 0.08);
        --erp-dark: #0f172a;
        --erp-text: #1e293b;
        --erp-muted: #64748b;
        --erp-border: #e2e8f0;
        --erp-radius: 16px;
    }

    .erp-container {
        background: var(--erp-bg);
        min-height: 100vh;
        padding: 1.5rem;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }

    /* Hero Banner */
    .erp-hero {
        background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #4338ca 100%);
        color: white;
        border-radius: var(--erp-radius);
        padding: 2rem;
        position: relative;
        overflow: hidden;
        margin-bottom: 1.75rem;
        box-shadow: 0 10px 30px -10px rgba(67, 56, 202, 0.3);
    }
    .erp-hero::after {
        content: '';
        position: absolute;
        right: -60px;
        top: -60px;
        width: 240px;
        height: 240px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(255,255,255,0.12) 0%, rgba(255,255,255,0) 70%);
        pointer-events: none;
    }

    /* KPI Summary Cards */
    .kpi-card {
        background: var(--erp-card);
        border: 1px solid var(--erp-border);
        border-radius: var(--erp-radius);
        padding: 1.25rem 1.5rem;
        transition: all 0.25s ease;
        position: relative;
        overflow: hidden;
    }
    .kpi-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 24px -8px rgba(15, 23, 42, 0.08);
        border-color: #cbd5e1;
    }
    .kpi-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
    }

    /* ERP Tab Navigation */
    .erp-tabs-wrapper {
        background: #ffffff;
        padding: 0.5rem;
        border-radius: var(--erp-radius);
        border: 1px solid var(--erp-border);
        margin-bottom: 1.75rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.02);
    }
    .erp-tabs {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
        border: none;
        margin: 0;
        padding: 0;
    }
    .erp-tab-btn {
        flex: 1 1 auto;
        min-width: 170px;
        padding: 0.85rem 1.25rem;
        border-radius: 12px;
        border: 1px solid transparent;
        background: transparent;
        color: var(--erp-muted);
        font-weight: 600;
        font-size: 0.92rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.6rem;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        text-decoration: none;
    }
    .erp-tab-btn:hover {
        color: var(--erp-primary);
        background: var(--erp-primary-soft);
    }
    .erp-tab-btn.active {
        background: var(--erp-primary);
        color: #ffffff !important;
        box-shadow: 0 4px 14px rgba(79, 70, 229, 0.35);
    }
    .erp-tab-btn .badge {
        font-size: 0.72rem;
        padding: 0.3em 0.6em;
    }
    .erp-tab-btn.active .badge {
        background: rgba(255,255,255,0.25) !important;
        color: #ffffff !important;
    }

    /* Section Cards */
    .erp-section-card {
        background: #ffffff;
        border: 1px solid var(--erp-border);
        border-radius: var(--erp-radius);
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        margin-bottom: 1.75rem;
        overflow: hidden;
    }
    .erp-section-header {
        padding: 1.25rem 1.75rem;
        border-bottom: 1px solid var(--erp-border);
        background: #fafafa;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
    }

    /* Image Preview Box */
    .img-upload-box {
        border: 2px dashed #cbd5e1;
        border-radius: 12px;
        padding: 1rem;
        text-align: center;
        background: #f8fafc;
        transition: all 0.2s ease;
        position: relative;
    }
    .img-upload-box:hover {
        border-color: var(--erp-primary);
        background: #f1f5f9;
    }
    .img-preview-thumb {
        width: 100%;
        height: 90px;
        object-fit: contain;
        border-radius: 8px;
        background: #ffffff;
        padding: 4px;
        border: 1px solid #e2e8f0;
        margin-bottom: 0.5rem;
    }

    /* Form Controls */
    .form-label {
        font-size: 0.85rem;
        font-weight: 600;
        color: #334155;
        margin-bottom: 0.4rem;
    }
    .form-control, .form-select {
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        padding: 0.65rem 0.95rem;
        font-size: 0.9rem;
        transition: all 0.15s ease;
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--erp-primary);
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }

    /* Custom Switch */
    .form-switch .form-check-input {
        width: 2.7em;
        height: 1.45em;
        cursor: pointer;
    }

    /* Tree View Item */
    .menu-tree-parent {
        background: #f8fafc;
        border-left: 4px solid var(--erp-primary);
    }
    .menu-tree-child {
        background: #ffffff;
    }
    .menu-indent-line {
        width: 24px;
        height: 2px;
        background: #cbd5e1;
        display: inline-block;
        margin-right: 8px;
        vertical-align: middle;
    }

    /* Badges */
    .badge-role {
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #cbd5e1;
        font-weight: 500;
        font-size: 0.75rem;
        border-radius: 6px;
        padding: 0.25rem 0.55rem;
        display: inline-block;
        margin: 2px;
    }

    /* Floating Save Bar */
    .save-action-bar {
        position: sticky;
        bottom: 1rem;
        z-index: 100;
        background: rgba(15, 23, 42, 0.9);
        backdrop-filter: blur(10px);
        color: white;
        border-radius: 16px;
        padding: 0.9rem 1.5rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.25);
    }
</style>

<div class="erp-container">
    <!-- HERO HEADER -->
    <div class="erp-hero">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-white bg-opacity-20 text-white rounded-pill px-3 py-1">
                        <i class="bi bi-shield-lock-fill me-1"></i> Control Panel Administrator
                    </span>
                    <span class="badge bg-success bg-opacity-25 text-white border border-success border-opacity-50 rounded-pill px-3 py-1">
                        <i class="bi bi-check-circle-fill me-1"></i> Sistem Normal
                    </span>
                    <?php if (!empty($system_info['web_server'])): ?>
                    <span class="badge bg-white bg-opacity-15 text-white border border-white border-opacity-25 rounded-pill px-3 py-1">
                        <i class="bi bi-hdd-network-fill me-1"></i> <?= html_escape($system_info['web_server']) ?> &bull; PHP <?= html_escape($system_info['php_version']) ?>
                    </span>
                    <?php endif; ?>
                </div>
                <h2 class="fw-bold mb-1 text-white">
                    <i class="bi bi-sliders2-vertical me-2"></i> Pusat Konfigurasi & Pengaturan ERP
                </h2>
                <p class="text-white-50 mb-0" style="font-size: 0.95rem;">
                    Kelola konfigurasi sistem terpadu: Identitas Sekolah, Hak Akses & Role, Struktur Menu Navigasi, dan Preferensi Antarmuka ERP.
                </p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="<?= base_url('pengaturan/clear_cache') ?>" class="btn btn-outline-light rounded-pill px-3 py-2 btn-sm fw-medium" title="Hapus temporary dan cache data">
                    <i class="bi bi-arrow-repeat me-1"></i> Bersihkan Cache
                </a>
                <a href="<?= base_url('home') ?>" class="btn btn-light text-dark fw-bold rounded-pill px-3 py-2 btn-sm shadow-sm">
                    <i class="bi bi-house-door-fill me-1 text-primary"></i> Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- FLASH MESSAGES -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success border-0 shadow-sm rounded-4 alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
            <div class="bg-success text-white rounded-circle p-2 d-flex align-items-center justify-content-center me-3" style="width: 38px; height: 38px;">
                <i class="bi bi-check-lg fs-5"></i>
            </div>
            <div>
                <strong class="d-block fw-bold text-success">Berhasil!</strong>
                <span class="text-dark small"><?= $this->session->flashdata('success'); ?></span>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger border-0 shadow-sm rounded-4 alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
            <div class="bg-danger text-white rounded-circle p-2 d-flex align-items-center justify-content-center me-3" style="width: 38px; height: 38px;">
                <i class="bi bi-exclamation-triangle-fill fs-5"></i>
            </div>
            <div>
                <strong class="d-block fw-bold text-danger">Peringatan / Error!</strong>
                <span class="text-dark small"><?= $this->session->flashdata('error'); ?></span>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- 4 KPI SUMMARY CARDS -->
    <div class="row g-3 mb-4">
        <!-- 1. Identitas Sekolah -->
        <div class="col-sm-6 col-xl-3">
            <a href="javascript:void(0)" onclick="switchTab('sekolah')" class="text-decoration-none">
                <div class="kpi-card h-100">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <span class="text-muted small fw-semibold text-uppercase">Identitas Sekolah</span>
                            <h5 class="fw-bold text-dark mt-1 mb-1 text-truncate" style="max-width: 170px;">
                                <?= html_escape($sekolah->sekolah ?? 'SMAN 4') ?>
                            </h5>
                            <span class="text-muted small"><i class="bi bi-geo-alt me-1 text-danger"></i><?= html_escape($sekolah->kota ?? 'Tasikmalaya') ?></span>
                        </div>
                        <div class="kpi-icon bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-building"></i>
                        </div>
                    </div>
                    <div class="mt-3 pt-2 border-top d-flex justify-content-between align-items-center">
                        <span class="small text-muted">Kepsek: <?= html_escape(substr($sekolah->kepsek ?? '-', 0, 18)) ?>...</span>
                        <i class="bi bi-chevron-right text-muted small"></i>
                    </div>
                </div>
            </a>
        </div>

        <!-- 2. Tahun Ajaran Aktif -->
        <div class="col-sm-6 col-xl-3">
            <a href="javascript:void(0)" onclick="switchTab('sekolah')" class="text-decoration-none">
                <div class="kpi-card h-100">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <span class="text-muted small fw-semibold text-uppercase">Tahun Ajaran Aktif</span>
                            <h5 class="fw-bold text-success mt-1 mb-1">
                                <?= html_escape($active_ta) ?>
                            </h5>
                            <span class="badge bg-success bg-opacity-10 text-success fw-medium">Status Berjalan</span>
                        </div>
                        <div class="kpi-icon bg-success bg-opacity-10 text-success">
                            <i class="bi bi-calendar-check"></i>
                        </div>
                    </div>
                    <div class="mt-3 pt-2 border-top d-flex justify-content-between align-items-center">
                        <span class="small text-muted"><?= count($tahun_ajaran) ?> Riwayat TA Tersedia</span>
                        <i class="bi bi-chevron-right text-muted small"></i>
                    </div>
                </div>
            </a>
        </div>

        <!-- 3. Role & Hak Akses -->
        <div class="col-sm-6 col-xl-3">
            <a href="javascript:void(0)" onclick="switchTab('role')" class="text-decoration-none">
                <div class="kpi-card h-100">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <span class="text-muted small fw-semibold text-uppercase">Role & Hak Akses</span>
                            <h5 class="fw-bold text-dark mt-1 mb-1">
                                <?= count($hak_akses) ?> Role
                            </h5>
                            <span class="text-muted small"><?= $total_users ?> Akun Terdaftar</span>
                        </div>
                        <div class="kpi-icon bg-warning bg-opacity-10 text-warning">
                            <i class="bi bi-shield-lock"></i>
                        </div>
                    </div>
                    <div class="mt-3 pt-2 border-top d-flex justify-content-between align-items-center">
                        <span class="small text-muted"><?= $total_guru ?> Guru | <?= $total_siswa ?> Siswa</span>
                        <i class="bi bi-chevron-right text-muted small"></i>
                    </div>
                </div>
            </a>
        </div>

        <!-- 4. Navigasi & Menu -->
        <div class="col-sm-6 col-xl-3">
            <a href="javascript:void(0)" onclick="switchTab('menu')" class="text-decoration-none">
                <div class="kpi-card h-100">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <span class="text-muted small fw-semibold text-uppercase">Navigasi Menu</span>
                            <h5 class="fw-bold text-dark mt-1 mb-1">
                                <?= count($menus) ?> Menu Utama
                            </h5>
                            <span class="text-muted small"><?= count($submenus) ?> Sub Menu</span>
                        </div>
                        <div class="kpi-icon bg-info bg-opacity-10 text-info">
                            <i class="bi bi-diagram-3"></i>
                        </div>
                    </div>
                    <div class="mt-3 pt-2 border-top d-flex justify-content-between align-items-center">
                        <span class="small text-muted">Akses Terkoneksi RBAC</span>
                        <i class="bi bi-chevron-right text-muted small"></i>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- ERP TAB NAVIGATION -->
    <div class="erp-tabs-wrapper">
        <ul class="erp-tabs" id="erpTabNav" role="tablist">
            <li class="flex-grow-1">
                <button class="erp-tab-btn w-100 <?= $active_tab == 'sekolah' ? 'active' : '' ?>" id="tab-btn-sekolah" onclick="switchTab('sekolah')">
                    <i class="bi bi-bank2 fs-5"></i>
                    <span>Setting Sekolah</span>
                    <span class="badge bg-secondary rounded-pill">Identitas</span>
                </button>
            </li>
            <li class="flex-grow-1">
                <button class="erp-tab-btn w-100 <?= $active_tab == 'role' ? 'active' : '' ?>" id="tab-btn-role" onclick="switchTab('role')">
                    <i class="bi bi-shield-check fs-5"></i>
                    <span>Setting Role</span>
                    <span class="badge bg-secondary rounded-pill"><?= count($hak_akses) ?></span>
                </button>
            </li>
            <li class="flex-grow-1">
                <button class="erp-tab-btn w-100 <?= $active_tab == 'menu' ? 'active' : '' ?>" id="tab-btn-menu" onclick="switchTab('menu')">
                    <i class="bi bi-menu-button-wide-fill fs-5"></i>
                    <span>Setting Menu</span>
                    <span class="badge bg-secondary rounded-pill"><?= count($menus) ?></span>
                </button>
            </li>
            <li class="flex-grow-1">
                <button class="erp-tab-btn w-100 <?= $active_tab == 'halaman' ? 'active' : '' ?>" id="tab-btn-halaman" onclick="switchTab('halaman')">
                    <i class="bi bi-sliders2-vertical fs-5"></i>
                    <span>Halaman & Fitur Lainnya</span>
                    <span class="badge bg-secondary rounded-pill">ERP Config</span>
                </button>
            </li>
            <li class="flex-grow-1">
                <button class="erp-tab-btn w-100 <?= $active_tab == 'wa' ? 'active' : '' ?>" id="tab-btn-wa" onclick="switchTab('wa')">
                    <i class="bi bi-whatsapp fs-5 text-success"></i>
                    <span>WhatsApp Gateway</span>
                    <span class="badge <?= (($sekolah->wa_status ?? 'aktif') == 'aktif') ? 'bg-success' : 'bg-secondary' ?> rounded-pill">
                        <?= ucfirst($sekolah->wa_status ?? 'Aktif') ?>
                    </span>
                </button>
            </li>
        </ul>
    </div>

    <!-- ========================================================================= -->
    <!-- TAB 1: SETTING SEKOLAH (IDENTITAS & LOGO) -->
    <!-- ========================================================================= -->
    <div class="tab-pane-content <?= $active_tab == 'sekolah' ? '' : 'd-none' ?>" id="pane-sekolah">
        <form action="<?= base_url('pengaturan/update_sekolah') ?>" method="post" enctype="multipart/form-data" id="formSettingSekolah">
            
            <div class="row g-4">
                <!-- Kolom Kiri: Profil & Kontak -->
                <div class="col-lg-8">
                    <!-- Identitas Lembaga -->
                    <div class="erp-section-card">
                        <div class="erp-section-header">
                            <div>
                                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-building me-2 text-primary"></i> Profil Lembaga & Sekolah</h5>
                                <small class="text-muted">Informasi resmi yang tercantum di header surat dan kartu.</small>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Nama Sekolah <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="sekolah" value="<?= html_escape($sekolah->sekolah ?? '') ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Lembaga / Yayasan / Instansi Induk</label>
                                    <input type="text" class="form-control" name="lembaga" value="<?= html_escape($sekolah->lembaga ?? '') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Domisili / Cabang Dinas Pendidikan</label>
                                    <input type="text" class="form-control" name="domisili" value="<?= html_escape($sekolah->domisili ?? '') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Wilayah / Lokasi Kabupaten / Kota</label>
                                    <input type="text" class="form-control" name="lokasi" value="<?= html_escape($sekolah->lokasi ?? '') ?>">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Alamat Lengkap</label>
                                    <textarea class="form-control" name="alamat" rows="2"><?= html_escape($sekolah->alamat ?? '') ?></textarea>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Kota / Kabupaten</label>
                                    <input type="text" class="form-control" name="kota" value="<?= html_escape($sekolah->kota ?? '') ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Kode Pos</label>
                                    <input type="text" class="form-control" name="kode_pos" value="<?= html_escape($sekolah->kode_pos ?? '') ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Telepon / Fax</label>
                                    <input type="text" class="form-control" name="telepon" value="<?= html_escape($sekolah->telepon ?? '') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email Resmi</label>
                                    <input type="email" class="form-control" name="email" value="<?= html_escape($sekolah->email ?? '') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Website Resmi</label>
                                    <input type="text" class="form-control" name="website" value="<?= html_escape($sekolah->website ?? '') ?>">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pimpinan & Pengesahan -->
                    <div class="erp-section-card">
                        <div class="erp-section-header">
                            <div>
                                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-person-badge-fill me-2 text-primary"></i> Kepala Sekolah & Pengesahan</h5>
                                <small class="text-muted">Data penandatangan rapor, kartu pelajar, dan dokumen resmi.</small>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-md-7">
                                    <label class="form-label">Nama Kepala Sekolah Beserta Gelar</label>
                                    <input type="text" class="form-control" name="kepsek" value="<?= html_escape($sekolah->kepsek ?? '') ?>">
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label">NIP Kepala Sekolah</label>
                                    <input type="text" class="form-control" name="nip" value="<?= html_escape($sekolah->nip ?? '') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Tanda Tangan Digital (PNG Transparan)</label>
                                    <div class="img-upload-box">
                                        <img src="<?= !empty($sekolah->tanda_tangan) ? base_url('assets/' . $sekolah->tanda_tangan) : base_url('assets/ttd_kepsek.png') ?>" 
                                             class="img-preview-thumb" id="preview_ttd" alt="TTD Kepsek" onerror="this.src='https://placehold.co/200x80?text=Belum+Ada+TTD'">
                                        <input type="file" class="form-control form-control-sm mt-2" name="tanda_tangan" accept="image/*" onchange="previewImage(this, 'preview_ttd')">
                                        <small class="text-muted d-block mt-1">Disarankan format PNG transparan.</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Stempel Resmi Sekolah</label>
                                    <div class="img-upload-box">
                                        <img src="<?= !empty($sekolah->stempel) ? base_url('assets/' . $sekolah->stempel) : base_url('assets/stempel_sma4.png') ?>" 
                                             class="img-preview-thumb" id="preview_stempel" alt="Stempel Sekolah" onerror="this.src='https://placehold.co/200x80?text=Belum+Ada+Stempel'">
                                        <input type="file" class="form-control form-control-sm mt-2" name="stempel" accept="image/*" onchange="previewImage(this, 'preview_stempel')">
                                        <small class="text-muted d-block mt-1">Disarankan PNG transparan 300x300.</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Ketentuan / Visi Misi Kartu Pelajar -->
                    <div class="erp-section-card">
                        <div class="erp-section-header">
                            <div>
                                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-card-text me-2 text-primary"></i> Ketentuan Belakang Kartu Pelajar</h5>
                                <small class="text-muted">Teks aturan tata tertib pada cetak kartu pelajar siswa.</small>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <textarea class="form-control font-monospace" name="visi_misi" rows="5"><?= html_escape($sekolah->visi_misi ?? '') ?></textarea>
                            <small class="text-muted mt-2 d-block">
                                <i class="bi bi-info-circle me-1"></i> Mendukung tag HTML sederhana seperti <code>&lt;li&gt;Aturan 1&lt;/li&gt;</code>.
                            </small>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Visual Branding & Aset Gambar -->
                <div class="col-lg-4">
                    <div class="erp-section-card">
                        <div class="erp-section-header">
                            <h5 class="fw-bold text-dark mb-0"><i class="bi bi-images me-2 text-primary"></i> Aset Branding</h5>
                        </div>
                        <div class="card-body p-4">
                            <!-- Logo Sekolah -->
                            <div class="mb-4">
                                <label class="form-label d-flex justify-content-between">
                                    <span>Logo Sekolah</span>
                                    <span class="badge bg-light text-muted border">Utama</span>
                                </label>
                                <div class="img-upload-box">
                                    <img src="<?= !empty($sekolah->logo) ? base_url('assets/' . $sekolah->logo) : base_url('assets/logo_patas.png') ?>" 
                                         class="img-preview-thumb" id="preview_logo" alt="Logo Sekolah">
                                    <input type="file" class="form-control form-control-sm" name="logo" accept="image/*" onchange="previewImage(this, 'preview_logo')">
                                </div>
                            </div>

                            <!-- Logo Dinas / Yayasan -->
                            <div class="mb-4">
                                <label class="form-label d-flex justify-content-between">
                                    <span>Logo Dinas / Yayasan</span>
                                    <span class="badge bg-light text-muted border">Kop Surat</span>
                                </label>
                                <div class="img-upload-box">
                                    <img src="<?= !empty($sekolah->dinas) ? base_url('assets/' . $sekolah->dinas) : base_url('assets/logo_jabar.png') ?>" 
                                         class="img-preview-thumb" id="preview_dinas" alt="Logo Dinas">
                                    <input type="file" class="form-control form-control-sm" name="dinas" accept="image/*" onchange="previewImage(this, 'preview_dinas')">
                                </div>
                            </div>

                            <!-- Kop Surat Lengkap -->
                            <div class="mb-4">
                                <label class="form-label d-flex justify-content-between">
                                    <span>Header Kop Surat Laporan</span>
                                    <span class="badge bg-light text-muted border">Banner</span>
                                </label>
                                <div class="img-upload-box">
                                    <img src="<?= !empty($sekolah->kop_surat) ? base_url('assets/' . $sekolah->kop_surat) : 'https://placehold.co/400x100?text=Header+Kop+Surat' ?>" 
                                         class="img-preview-thumb" style="height: 60px;" id="preview_kop" alt="Kop Surat">
                                    <input type="file" class="form-control form-control-sm" name="kop_surat" accept="image/*" onchange="previewImage(this, 'preview_kop')">
                                </div>
                            </div>

                            <!-- Background Login Portal -->
                            <div class="mb-3">
                                <label class="form-label d-flex justify-content-between">
                                    <span>Background Login Portal</span>
                                    <span class="badge bg-light text-muted border">Wallpaper</span>
                                </label>
                                <div class="img-upload-box">
                                    <img src="<?= !empty($sekolah->bg_login) ? base_url('assets/' . $sekolah->bg_login) : base_url('assets/bg_login_default.jpg') ?>" 
                                         class="img-preview-thumb" style="height: 80px;" id="preview_bg_login" alt="Background Login" onerror="this.src='https://placehold.co/400x200?text=Background+Login'">
                                    <input type="file" class="form-control form-control-sm" name="bg_login" accept="image/*" onchange="previewImage(this, 'preview_bg_login')">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Switch Tahun Ajaran & Semester Aktif -->
                    <?php
                    $this->load->helper('semester');
                    $semester_aktif_sekarang = get_semester_aktif($this);
                    ?>
                    <div class="erp-section-card">
                        <div class="erp-section-header d-flex justify-content-between align-items-center">
                            <h5 class="fw-bold text-dark mb-0"><i class="bi bi-calendar-event me-2 text-primary"></i> Tahun Ajaran &amp; Semester</h5>
                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3">Semester <?= htmlspecialchars($semester_aktif_sekarang) ?></span>
                        </div>
                        <div class="card-body p-4">
                            <!-- Switch Semester Aktif (Ganjil / Genap) -->
                            <div class="p-3 rounded-3 border bg-light mb-3">
                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                                    <div>
                                        <div class="fw-bold text-dark small"><i class="bi bi-layers-half text-primary me-1"></i> Semester Aktif Berjalan</div>
                                        <div class="text-muted" style="font-size: 0.75rem;">Memisahkan input nilai mapel, absensi mapel, dan default cetak raport (PSAS/PSAT).</div>
                                    </div>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="<?= base_url('pengaturan/set_semester_aktif/Ganjil?ref=sekolah') ?>"
                                           class="btn <?= $semester_aktif_sekarang === 'Ganjil' ? 'btn-primary fw-bold' : 'btn-outline-primary bg-white' ?> px-3">
                                            <?= $semester_aktif_sekarang === 'Ganjil' ? '<i class="bi bi-check-circle-fill me-1"></i>' : '' ?>Ganjil
                                        </a>
                                        <a href="<?= base_url('pengaturan/set_semester_aktif/Genap?ref=sekolah') ?>"
                                           class="btn <?= $semester_aktif_sekarang === 'Genap' ? 'btn-success fw-bold' : 'btn-outline-success bg-white' ?> px-3">
                                            <?= $semester_aktif_sekarang === 'Genap' ? '<i class="bi bi-check-circle-fill me-1"></i>' : '' ?>Genap
                                        </a>
                                    </div>
                                </div>
                                <div class="small text-muted" style="font-size: 0.72rem;">
                                    <i class="bi bi-info-circle text-info me-1"></i>
                                    Untuk berganti dari Ganjil ke Genap pada TA yang sama, cukup klik <strong>Genap</strong> di atas tanpa membuat Tahun Ajaran baru agar seluruh rombel &amp; jadwal tetap utuh.
                                </div>
                            </div>

                            <p class="small text-muted mb-2">Tahun ajaran aktif saat ini menentukan kalender akademik dan rombel yang sedang berjalan.</p>
                            <div class="list-group list-group-flush rounded-3 border">
                                <?php foreach($tahun_ajaran as $ta): ?>
                                    <div class="list-group-item d-flex justify-content-between align-items-center py-2 px-3 <?= $ta->status == 'aktif' ? 'bg-success bg-opacity-10 border-success' : '' ?>">
                                        <div>
                                            <span class="fw-bold <?= $ta->status == 'aktif' ? 'text-success' : 'text-dark' ?>"><?= $ta->tahun_ajaran ?></span>
                                            <?php if ($ta->status == 'aktif'): ?>
                                                <span class="badge bg-success ms-2">Aktif</span>
                                            <?php endif; ?>
                                        </div>
                                        <?php if ($ta->status != 'aktif'): ?>
                                            <a href="<?= base_url('pengaturan/set_tahun_ajaran_aktif/' . $ta->tahun_id . '?ref=sekolah') ?>" 
                                               class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1">
                                                Aktifkan
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Button Save -->
                <div class="col-12">
                    <div class="d-flex justify-content-end gap-2 p-3 bg-white border rounded-4 shadow-sm">
                        <button type="reset" class="btn btn-light rounded-pill px-4">Reset Form</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">
                            <i class="bi bi-check2-circle me-1"></i> Simpan Identitas Sekolah
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- ========================================================================= -->
    <!-- TAB 2: SETTING ROLE & HAK AKSES -->
    <!-- ========================================================================= -->
    <div class="tab-pane-content <?= $active_tab == 'role' ? '' : 'd-none' ?>" id="pane-role">
        <!-- Overview Level Pengguna -->
        <div class="erp-section-card mb-4">
            <div class="erp-section-header">
                <div>
                    <h5 class="fw-bold text-dark mb-0"><i class="bi bi-people-fill me-2 text-primary"></i> Level Akun & Distribusi Pengguna</h5>
                    <small class="text-muted">Statistik jumlah akun pengguna terdaftar berdasarkan level otentikasi sistem.</small>
                </div>
                <a href="<?= base_url('user') ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                    <i class="bi bi-person-gear me-1"></i> Manajemen Akun User
                </a>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <?php 
                    $role_colors = [
                        'administrator' => ['bg' => 'bg-danger bg-opacity-10', 'text' => 'text-danger', 'icon' => 'bi-shield-shaded'],
                        'superadmin'    => ['bg' => 'bg-danger bg-opacity-10', 'text' => 'text-danger', 'icon' => 'bi-shield-shaded'],
                        'admin'         => ['bg' => 'bg-danger bg-opacity-10', 'text' => 'text-danger', 'icon' => 'bi-shield-fill-check'],
                        'guru'          => ['bg' => 'bg-primary bg-opacity-10', 'text' => 'text-primary', 'icon' => 'bi-mortarboard-fill'],
                        'operator'      => ['bg' => 'bg-info bg-opacity-10', 'text' => 'text-info', 'icon' => 'bi-headset'],
                        'siswa'         => ['bg' => 'bg-success bg-opacity-10', 'text' => 'text-success', 'icon' => 'bi-person-badge'],
                        'orangtua'      => ['bg' => 'bg-warning bg-opacity-10', 'text' => 'text-warning', 'icon' => 'bi-house-heart-fill'],
                        'kantin'        => ['bg' => 'bg-secondary bg-opacity-10', 'text' => 'text-secondary', 'icon' => 'bi-cup-hot-fill'],
                        'kasir'         => ['bg' => 'bg-secondary bg-opacity-10', 'text' => 'text-secondary', 'icon' => 'bi-cash-coin']
                    ];
                    foreach($user_level_counts as $uc):
                        $lvl = strtolower($uc->level ?: 'guest');
                        $color = $role_colors[$lvl] ?? ['bg' => 'bg-light', 'text' => 'text-dark', 'icon' => 'bi-person'];
                    ?>
                        <div class="col-sm-6 col-md-4 col-xl-3">
                            <div class="p-3 rounded-4 border d-flex align-items-center gap-3 <?= $color['bg'] ?>">
                                <div class="rounded-circle p-2 d-flex align-items-center justify-content-center bg-white shadow-sm" style="width: 44px; height: 44px;">
                                    <i class="bi <?= $color['icon'] ?> <?= $color['text'] ?> fs-5"></i>
                                </div>
                                <div>
                                    <div class="small fw-semibold text-uppercase <?= $color['text'] ?>"><?= html_escape($uc->level ?: 'Lainnya') ?></div>
                                    <h4 class="fw-bold mb-0 text-dark"><?= number_format($uc->total) ?> <small class="fs-6 text-muted fw-normal">akun</small></h4>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Tabel Hak Akses (tbl_hakakases) -->
        <div class="erp-section-card">
            <div class="erp-section-header">
                <div>
                    <h5 class="fw-bold text-dark mb-0"><i class="bi bi-key-fill me-2 text-primary"></i> Matriks Hak Akses Tambahan (Role Spesifik)</h5>
                    <small class="text-muted">Daftar peranan struktural khusus seperti Walikelas, BP/BK, Kepala Sekolah, Wakasek, Pembina, Koordinator.</small>
                </div>
                <button class="btn btn-primary rounded-pill px-3 shadow-sm btn-sm fw-bold" data-bs-toggle="modal" data-bs-target="#modalTambahHakAkses">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Role / Hak Akses Baru
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" width="8%">ID</th>
                                <th width="25%">Nama Role / Hak Akses</th>
                                <th>Keterangan / Fungsi</th>
                                <th width="20%">Status Penggunaan</th>
                                <th class="text-center" width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($hak_akses)): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">Belum ada role tambahan terdefinisi.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($hak_akses as $ha): ?>
                                    <tr>
                                        <td class="ps-4 fw-bold text-muted">#<?= $ha->hak_id ?></td>
                                        <td>
                                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3 py-2 fs-6 rounded-pill fw-bold">
                                                <i class="bi bi-shield-check me-1"></i> <?= html_escape($ha->hak_nama) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-dark fw-medium"><?= html_escape($ha->hak_keterangan) ?></span>
                                        </td>
                                        <td>
                                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1">
                                                <i class="bi bi-check-circle me-1"></i> Terdaftar di Sistem
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-light text-primary rounded-circle shadow-sm" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#modalEditHakAkses<?= $ha->hak_id ?>" 
                                                    title="Edit Hak Akses">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            <button class="btn btn-sm btn-light text-danger rounded-circle shadow-sm ms-1 btn-delete-action" 
                                                    data-url="<?= base_url('pengaturan/hapus_hak_akses/' . $ha->hak_id) ?>" 
                                                    title="Hapus Hak Akses">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>

                                    <!-- Modal Edit Hak Akses -->
                                    <div class="modal fade" id="modalEditHakAkses<?= $ha->hak_id ?>" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content border-0 shadow-lg rounded-4">
                                                <form action="<?= base_url('pengaturan/edit_hak_akses/' . $ha->hak_id) ?>" method="post">
                                                    <div class="modal-header border-bottom-0 pb-0">
                                                        <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2 text-primary"></i> Edit Role / Hak Akses</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label">Nama Role / Hak Akses <span class="text-danger">*</span></label>
                                                            <input type="text" class="form-control" name="hak_nama" value="<?= html_escape($ha->hak_nama) ?>" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Keterangan / Peran</label>
                                                            <input type="text" class="form-control" name="hak_keterangan" value="<?= html_escape($ha->hak_keterangan) ?>" required>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-top-0 pt-0">
                                                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan Perubahan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Role Architecture Explanation -->
        <div class="erp-section-card bg-light border-0">
            <div class="card-body p-4">
                <h6 class="fw-bold text-dark mb-2"><i class="bi bi-info-circle-fill me-2 text-primary"></i> Cara Kerja Role-Based Access Control (RBAC) pada ERP SASTI</h6>
                <p class="text-muted small mb-2">
                    Sistem SASTI menggunakan arsitektur peran ganda dinamis:
                </p>
                <ul class="text-muted small mb-0">
                    <li><b>Level Akun (users.level)</b>: Mengatur dashboard utama dan ruang lingkup otentikasi login dasar (Contoh: Administrator, Guru, Siswa, Operator, dsb).</li>
                    <li><b>Role Khusus (tbl_role_akses)</b>: Menetapkan penugasan tugas tambahan seperti Walikelas, Guru BP/BK, Pembina Ekskul, atau Tim Piket tanpa mengubah akun dasar guru.</li>
                    <li><b>Hak Akses Menu (tbl_menu & tbl_submenu)</b>: Setiap menu dapat diatur role mana saja maupun akun perorangan mana saja yang diizinkan membukanya.</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- TAB 3: SETTING MENU & SUBMENU NAVIGASI -->
    <!-- ========================================================================= -->
    <div class="tab-pane-content <?= $active_tab == 'menu' ? '' : 'd-none' ?>" id="pane-menu">
        <div class="erp-section-card">
            <div class="erp-section-header">
                <div>
                    <h5 class="fw-bold text-dark mb-0"><i class="bi bi-diagram-3-fill me-2 text-primary"></i> Struktur Navigasi Menu & Sub Menu</h5>
                    <small class="text-muted">Atur urutan, hierarki, dan hak akses visibilitas menu sidebar secara terpusat.</small>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-primary shadow-sm rounded-pill px-3 btn-sm fw-bold" data-bs-toggle="modal" data-bs-target="#modalTambahMenu">
                        <i class="bi bi-folder-plus me-1"></i> Tambah Menu Utama
                    </button>
                    <button class="btn btn-info text-white shadow-sm rounded-pill px-3 btn-sm fw-bold" data-bs-toggle="modal" data-bs-target="#modalTambahSubmenu">
                        <i class="bi bi-file-plus me-1"></i> Tambah Sub Menu
                    </button>
                </div>
            </div>

            <!-- Search and Filter Bar -->
            <div class="p-3 bg-light border-bottom d-flex flex-column flex-md-row gap-3 justify-content-between align-items-center">
                <div class="input-group" style="max-width: 380px;">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" class="form-control border-start-0 ps-0" id="searchMenuInput" placeholder="Cari menu, submenu, atau URL...">
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="text-muted small fw-medium">Keterangan:</span>
                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25">Menu Utama</span>
                    <span class="badge bg-white text-dark border">Sub Menu</span>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="tableMenu">
                        <thead class="table-light">
                            <tr>
                                <th width="32%" class="ps-4">Navigasi (Menu & Sub)</th>
                                <th width="14%">Kategori</th>
                                <th width="16%">Target URL</th>
                                <th>Hak Akses (Role & Akun)</th>
                                <th class="text-center" width="8%">Urutan</th>
                                <th class="text-center" width="8%">Status</th>
                                <th class="text-center" width="12%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $akun_map = $akun_map ?? [];
                            $render_access_badges = function ($roles_csv, $users_csv) use ($akun_map) {
                                $roles = array_filter(array_map('trim', explode(',', (string) $roles_csv)), 'strlen');
                                $users = array_filter(array_map('intval', explode(',', (string) $users_csv)), function ($id) { return $id > 0; });

                                if (empty($roles) && empty($users)) {
                                    echo '<span class="text-muted small fst-italic">Belum ada akses</span>';
                                    return;
                                }

                                foreach ($roles as $r) {
                                    echo '<span class="badge-role">' . html_escape($r) . '</span> ';
                                }

                                foreach ($users as $uid) {
                                    if (isset($akun_map[$uid])) {
                                        $ak = $akun_map[$uid];
                                        $label = $ak->display_name;
                                        $title = '@' . $ak->username . ' • ' . ucfirst((string) $ak->level);
                                    } else {
                                        $label = 'Akun #' . $uid;
                                        $title = 'User ID #' . $uid;
                                    }
                                    echo '<span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 fw-semibold me-1 mb-1" title="' . html_escape($title) . '">'
                                        . '<i class="bi bi-person-check-fill me-1"></i>' . html_escape($label)
                                        . '</span>';
                                }
                            };
                            ?>
                            <?php foreach ($menus as $m): ?>
                                <!-- PARENT ROW -->
                                <tr class="menu-tree-parent">
                                    <td class="ps-4 fw-bold text-primary">
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="<?= $m->icon ?: 'bi bi-folder' ?> fs-5 text-primary"></i>
                                            <span><?= html_escape($m->title) ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary"><?= html_escape($m->kategori ?: 'General') ?></span>
                                    </td>
                                    <td>
                                        <?php if($m->url == '#'): ?>
                                            <span class="badge bg-light text-dark border"><i class="bi bi-chevron-expand me-1"></i>Dropdown</span>
                                        <?php else: ?>
                                            <code class="text-primary"><?= html_escape($m->url) ?></code>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php $render_access_badges($m->akses_role ?? '', $m->akses_users ?? ''); ?>
                                    </td>
                                    <td class="text-center fw-bold text-muted"><?= $m->urutan ?></td>
                                    <td class="text-center">
                                        <div class="form-check form-switch d-inline-block m-0">
                                            <input class="form-check-input toggle-menu-status cursor-pointer" type="checkbox" data-id="<?= $m->id ?>" <?= $m->is_active ? 'checked' : '' ?>>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-light text-primary rounded-circle shadow-sm" data-bs-toggle="modal" data-bs-target="#modalEditMenu<?= $m->id ?>" title="Edit Menu Utama">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <button class="btn btn-sm btn-light text-danger rounded-circle shadow-sm ms-1 btn-delete-action" data-url="<?= base_url('pengaturan/hapus_menu/'.$m->id) ?>" title="Hapus Menu beserta Submenunya">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>

                                <!-- CHILD ROWS -->
                                <?php 
                                foreach ($submenus as $s): 
                                    if ($s->menu_id == $m->id): 
                                ?>
                                    <tr class="menu-tree-child">
                                        <td class="ps-5">
                                            <span class="menu-indent-line"></span>
                                            <span class="fw-semibold text-dark"><?= html_escape($s->title) ?></span>
                                        </td>
                                        <td>
                                            <?php if (!empty($s->kategori_submenu)): ?>
                                                <span class="badge bg-light text-dark border"><?= html_escape($s->kategori_submenu) ?></span>
                                            <?php else: ?>
                                                <span class="text-muted small">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if (strtolower($s->url) == 'divider'): ?>
                                                <span class="badge bg-secondary bg-opacity-25 text-muted">--- Garis Pemisah ---</span>
                                            <?php else: ?>
                                                <code><?= html_escape($s->url) ?></code>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php $render_access_badges($s->akses_role ?? '', $s->akses_users ?? ''); ?>
                                        </td>
                                        <td class="text-center text-muted small"><?= $s->urutan ?></td>
                                        <td class="text-center">
                                            <div class="form-check form-switch d-inline-block m-0">
                                                <input class="form-check-input toggle-submenu-status cursor-pointer" type="checkbox" data-id="<?= $s->id ?>" <?= $s->is_active ? 'checked' : '' ?>>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-light text-primary rounded-circle shadow-sm" data-bs-toggle="modal" data-bs-target="#modalEditSub<?= $s->id ?>" title="Edit Submenu">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            <button class="btn btn-sm btn-light text-danger rounded-circle shadow-sm ms-1 btn-delete-action" data-url="<?= base_url('pengaturan/hapus_submenu/'.$s->id) ?>" title="Hapus Submenu">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php 
                                    endif; 
                                endforeach; 
                                ?>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- TAB 4: SETTING HALAMAN-HALAMAN LAINNYA & PREFERENSI SISTEM ERP -->
    <!-- ========================================================================= -->
    <div class="tab-pane-content <?= $active_tab == 'halaman' ? '' : 'd-none' ?>" id="pane-halaman">
        <form action="<?= base_url('pengaturan/update_halaman_settings') ?>" method="post">
            <div class="row g-4">
                
                <!-- 1. Antarmuka Dashboard per Level -->
                <div class="col-lg-6">
                    <div class="erp-section-card h-100">
                        <div class="erp-section-header">
                            <div>
                                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-grid-1x2-fill me-2 text-primary"></i> Versi Antarmuka Dashboard</h5>
                                <small class="text-muted">Pilih tampilan dashboard sesuai masing-masing peran.</small>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Dashboard Admin</label>
                                    <select class="form-select" name="dash_admin">
                                        <option value="v4" <?= ($sekolah->dash_admin ?? 'v4') == 'v4' ? 'selected' : '' ?>>v4 (Modern Premium)</option>
                                        <option value="v3" <?= ($sekolah->dash_admin ?? '') == 'v3' ? 'selected' : '' ?>>v3 (Classic Standard)</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Dashboard Guru</label>
                                    <select class="form-select" name="dash_guru">
                                        <option value="v4" <?= ($sekolah->dash_guru ?? 'v4') == 'v4' ? 'selected' : '' ?>>v4 (Modern Premium)</option>
                                        <option value="v3" <?= ($sekolah->dash_guru ?? '') == 'v3' ? 'selected' : '' ?>>v3 (Classic Standard)</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Dashboard Siswa</label>
                                    <select class="form-select" name="dash_siswa">
                                        <option value="v4" <?= ($sekolah->dash_siswa ?? 'v4') == 'v4' ? 'selected' : '' ?>>v4 (Ultimate Mobile)</option>
                                        <option value="v3" <?= ($sekolah->dash_siswa ?? '') == 'v3' ? 'selected' : '' ?>>v3 (Classic Web)</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Dashboard Operator</label>
                                    <select class="form-select" name="dash_operator">
                                        <option value="v4" <?= ($sekolah->dash_operator ?? 'v4') == 'v4' ? 'selected' : '' ?>>v4 (Cashier Optimized)</option>
                                        <option value="v3" <?= ($sekolah->dash_operator ?? '') == 'v3' ? 'selected' : '' ?>>v3 (Classic Stats)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="alert alert-light border mt-4 mb-0 small text-muted">
                                <i class="bi bi-info-circle me-1 text-primary"></i> Versi <b>v4</b> dirancang responsif dengan kartu interaktif dan analitik real-time. Versi <b>v3</b> fokus pada tabel data klasik.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. Mode Widget Dashboard & Ramadhan -->
                <div class="col-lg-6">
                    <div class="erp-section-card h-100">
                        <div class="erp-section-header">
                            <div>
                                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-moon-stars-fill me-2 text-primary"></i> Mode Widget & Musiman</h5>
                                <small class="text-muted">Konfigurasi widget utama dashboard (Ranking / Ramadhan).</small>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <label class="form-label">Mode Dashboard Utama</label>
                                <select class="form-select" name="dashboard_mode">
                                    <option value="default" <?= (!empty($sekolah->dashboard_mode) && $sekolah->dashboard_mode == 'default') ? 'selected' : '' ?>>Default (Statistik Umum Akademik)</option>
                                    <option value="ranking_paralel" <?= (!empty($sekolah->dashboard_mode) && $sekolah->dashboard_mode == 'ranking_paralel') ? 'selected' : '' ?>>Ranking Paralel (Top 3 Prestasi)</option>
                                    <option value="ramadhan" <?= (!empty($sekolah->dashboard_mode) && $sekolah->dashboard_mode == 'ramadhan') ? 'selected' : '' ?>>Ramadhan (Manual Aktif)</option>
                                </select>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Mulai Ramadhan (Otomatis)</label>
                                    <input type="date" class="form-control" name="ramadhan_start" value="<?= html_escape($sekolah->ramadhan_start ?? '') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Selesai Ramadhan (Otomatis)</label>
                                    <input type="date" class="form-control" name="ramadhan_end" value="<?= html_escape($sekolah->ramadhan_end ?? '') ?>">
                                </div>
                            </div>
                            <div class="mt-3">
                                <label class="form-label">Jadwal Buka Pengumuman Kelulusan</label>
                                <input type="datetime-local" class="form-control" name="kelulusan_buka" 
                                       value="<?= !empty($sekolah->kelulusan_buka) ? date('Y-m-d\TH:i', strtotime($sekolah->kelulusan_buka)) : '' ?>">
                                <small class="text-muted">Siswa hanya dapat melihat status kelulusan setelah tanggal & jam ini.</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. Palet Tema ERP & Warna Aksen -->
                <div class="col-lg-6">
                    <div class="erp-section-card h-100">
                        <div class="erp-section-header">
                            <div>
                                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-palette-fill me-2 text-primary"></i> Aksen Warna & Tema ERP</h5>
                                <small class="text-muted">Kustomisasi palet warna tombol dan elemen visual.</small>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <label class="form-label">Primary Color</label>
                                    <div class="input-group">
                                        <input type="color" class="form-control form-control-color" name="theme_primary" value="<?= html_escape($sekolah->theme_primary ?: '#4f46e5') ?>">
                                        <input type="text" class="form-control" value="<?= html_escape($sekolah->theme_primary ?: '#4f46e5') ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label">Dark Theme</label>
                                    <div class="input-group">
                                        <input type="color" class="form-control form-control-color" name="theme_dark" value="<?= html_escape($sekolah->theme_dark ?: '#0f172a') ?>">
                                        <input type="text" class="form-control" value="<?= html_escape($sekolah->theme_dark ?: '#0f172a') ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label">Success Accent</label>
                                    <div class="input-group">
                                        <input type="color" class="form-control form-control-color" name="theme_success" value="<?= html_escape($sekolah->theme_success ?: '#10b981') ?>">
                                        <input type="text" class="form-control" value="<?= html_escape($sekolah->theme_success ?: '#10b981') ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label">Warning Accent</label>
                                    <div class="input-group">
                                        <input type="color" class="form-control form-control-color" name="theme_warning" value="<?= html_escape($sekolah->theme_warning ?: '#f59e0b') ?>">
                                        <input type="text" class="form-control" value="<?= html_escape($sekolah->theme_warning ?: '#f59e0b') ?>" readonly>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 4. Utilitas Pemeliharaan & Informasi Server Sistem -->
                <div class="col-lg-6">
                    <div class="erp-section-card h-100">
                        <div class="erp-section-header d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-hdd-stack-fill me-2 text-primary"></i> Informasi Server & Diagnostik</h5>
                                <small class="text-muted">Spesifikasi runtime environment, database, dan pemeliharaan.</small>
                            </div>
                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-2.5 py-1 small">
                                <i class="bi bi-activity me-1"></i> Online
                            </span>
                        </div>
                        <div class="card-body p-4">
                            <!-- Highlights Server Banner -->
                            <div class="p-3 mb-3 rounded-3" style="background: linear-gradient(135deg, rgba(79, 70, 229, 0.08) 0%, rgba(99, 102, 241, 0.03) 100%); border: 1px solid rgba(79, 70, 229, 0.15);">
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="rounded-3 p-2 bg-primary text-white d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px;">
                                            <i class="bi bi-hdd-network-fill fs-5"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark"><?= html_escape($system_info['web_server'] ?? 'Web Server') ?></div>
                                            <small class="text-muted" style="font-size: 0.78rem;">Host: <?= html_escape($system_info['server_host'] ?? 'localhost') ?> (<?= html_escape($system_info['server_ip'] ?? '127.0.0.1') ?>)</small>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-primary rounded-pill px-3 py-1 fw-bold" style="font-size: 0.8rem;">PHP <?= html_escape($system_info['php_version'] ?? PHP_VERSION) ?></span>
                                        <small class="text-muted d-block mt-1" style="font-size: 0.72rem;"><?= html_escape($system_info['php_sapi'] ?? '') ?></small>
                                    </div>
                                </div>
                            </div>

                            <!-- Spec Grid -->
                            <div class="row g-2 mb-3">
                                <div class="col-sm-6">
                                    <div class="p-2 border rounded-3 bg-light">
                                        <small class="text-muted d-block" style="font-size: 0.75rem;"><i class="bi bi-database me-1 text-primary"></i> Database Server</small>
                                        <span class="fw-bold text-dark text-truncate d-block" title="<?= html_escape($system_info['db_host'] ?? 'localhost') ?>">
                                            <?= html_escape($system_info['db_host'] ?? 'localhost') ?>
                                        </span>
                                        <small class="text-muted" style="font-size: 0.72rem;">MySQL <?= html_escape($system_info['mysql_version'] ?? '') ?></small>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="p-2 border rounded-3 bg-light">
                                        <small class="text-muted d-block" style="font-size: 0.75rem;"><i class="bi bi-motherboard me-1 text-primary"></i> Sistem Operasi</small>
                                        <span class="fw-bold text-dark text-truncate d-block" title="<?= html_escape($system_info['server_os'] ?? '') ?>">
                                            <?= html_escape($system_info['server_os'] ?? '') ?>
                                        </span>
                                        <small class="text-muted" style="font-size: 0.72rem;">CI Framework v<?= html_escape($system_info['ci_version'] ?? '') ?></small>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="p-2 border rounded-3 bg-light">
                                        <small class="text-muted d-block" style="font-size: 0.75rem;"><i class="bi bi-memory me-1 text-primary"></i> Memory Usage</small>
                                        <span class="fw-bold text-dark"><?= html_escape($system_info['memory_usage'] ?? '-') ?></span>
                                        <small class="text-muted" style="font-size: 0.72rem;">/ Limit <?= html_escape($system_info['memory_limit'] ?? '-') ?></small>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="p-2 border rounded-3 bg-light">
                                        <small class="text-muted d-block" style="font-size: 0.75rem;"><i class="bi bi-clock-history me-1 text-primary"></i> Timezone & Execution</small>
                                        <span class="fw-bold text-dark"><?= html_escape($system_info['timezone'] ?? '-') ?></span>
                                        <small class="text-muted" style="font-size: 0.72rem;">Max Exec: <?= html_escape($system_info['max_execution_time'] ?? '-') ?></small>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="p-2 border rounded-3 bg-light">
                                        <small class="text-muted d-block" style="font-size: 0.75rem;"><i class="bi bi-cloud-arrow-up me-1 text-primary"></i> Max Upload File</small>
                                        <span class="fw-bold text-dark"><?= html_escape($system_info['upload_max_filesize'] ?? '-') ?></span>
                                        <small class="text-muted" style="font-size: 0.72rem;">Post Max: <?= html_escape($system_info['post_max_size'] ?? '-') ?></small>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="p-2 border rounded-3 bg-light">
                                        <small class="text-muted d-block" style="font-size: 0.75rem;"><i class="bi bi-file-earmark-code me-1 text-primary"></i> Database Name</small>
                                        <span class="fw-bold text-dark text-truncate d-block" title="<?= html_escape($system_info['db_name'] ?? '-') ?>">
                                            <?= html_escape($system_info['db_name'] ?? '-') ?>
                                        </span>
                                        <small class="text-muted" style="font-size: 0.72rem;">Driver: <?= strtoupper(html_escape($system_info['db_driver'] ?? 'mysqli')) ?></small>
                                    </div>
                                </div>
                            </div>

                            <!-- Ekstensi PHP Aktif -->
                            <?php if (!empty($system_info['extensions'])): ?>
                            <div class="mb-3">
                                <small class="text-muted d-block fw-semibold mb-1" style="font-size: 0.75rem;">Status Ekstensi PHP:</small>
                                <div class="d-flex flex-wrap gap-1">
                                    <?php foreach ($system_info['extensions'] as $ext => $loaded): ?>
                                        <span class="badge <?= $loaded ? 'bg-success bg-opacity-10 text-success border border-success border-opacity-25' : 'bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25' ?> rounded-pill px-2 py-1" style="font-size: 0.7rem;">
                                            <i class="bi <?= $loaded ? 'bi-check-circle-fill' : 'bi-x-circle-fill' ?> me-1"></i><?= strtoupper($ext) ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <?php endif; ?>

                            <!-- Action Buttons -->
                            <div class="d-flex gap-2 flex-wrap pt-2 border-top">
                                <a href="<?= base_url('backup') ?>" class="btn btn-outline-secondary rounded-pill btn-sm px-3">
                                    <i class="bi bi-database-down me-1"></i> Backup Database
                                </a>
                                <a href="<?= base_url('activity_log') ?>" class="btn btn-outline-secondary rounded-pill btn-sm px-3">
                                    <i class="bi bi-journal-text me-1"></i> Log Aktivitas
                                </a>
                                <a href="<?= base_url('pengaturan/clear_cache') ?>" class="btn btn-outline-danger rounded-pill btn-sm px-3">
                                    <i class="bi bi-trash3 me-1"></i> Hapus Cache
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Button Save -->
                <div class="col-12">
                    <div class="d-flex justify-content-end gap-2 p-3 bg-white border rounded-4 shadow-sm">
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">
                            <i class="bi bi-check2-circle me-1"></i> Simpan Konfigurasi Halaman & Sistem
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- ========================================================================= -->
    <!-- TAB 5: SETTING WHATSAPP GATEWAY (FONNTE API) -->
    <!-- ========================================================================= -->
    <div class="tab-pane-content <?= $active_tab == 'wa' ? '' : 'd-none' ?>" id="pane-wa">
        <div class="row g-4">
            <!-- Kolom Kiri: Form Konfigurasi Kredensial -->
            <div class="col-lg-7">
                <form action="<?= base_url('pengaturan/update_wa_settings') ?>" method="post" id="formSettingWA">
                    <div class="erp-section-card">
                        <div class="erp-section-header">
                            <div>
                                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-whatsapp me-2 text-success"></i> Konfigurasi WhatsApp Gateway</h5>
                                <small class="text-muted">Kredensial API & Otomasi Pengiriman Pesan WhatsApp Resmi Sekolah.</small>
                            </div>
                            <span class="badge <?= (($sekolah->wa_status ?? 'aktif') == 'aktif') ? 'bg-success' : 'bg-secondary' ?> px-3 py-2 rounded-pill">
                                <i class="bi bi-broadcast me-1"></i> <?= (($sekolah->wa_status ?? 'aktif') == 'aktif') ? 'Gateway Aktif' : 'Gateway Nonaktif' ?>
                            </span>
                        </div>
                        <div class="card-body p-4">
                            <!-- Status Gateway -->
                            <div class="mb-4">
                                <label class="form-label fw-bold text-dark d-block">Status Notifikasi WhatsApp</label>
                                <div class="d-flex gap-3">
                                    <div class="form-check form-check-inline p-3 border rounded-3 bg-light flex-fill cursor-pointer">
                                        <input class="form-check-input" type="radio" name="wa_status" id="wa_status_aktif" value="aktif" 
                                               <?= (($sekolah->wa_status ?? 'aktif') == 'aktif') ? 'checked' : '' ?>>
                                        <label class="form-check-label fw-bold text-success cursor-pointer ms-1" for="wa_status_aktif">
                                            <i class="bi bi-check-circle-fill me-1"></i> Aktif (Kirim Notifikasi)
                                        </label>
                                        <small class="d-block text-muted mt-1 ps-4">Sistem akan otomatis mengirim pesan WA ke orang tua/siswa saat ada presensi atau pelanggaran.</small>
                                    </div>
                                    <div class="form-check form-check-inline p-3 border rounded-3 bg-light flex-fill cursor-pointer">
                                        <input class="form-check-input" type="radio" name="wa_status" id="wa_status_nonaktif" value="nonaktif" 
                                               <?= (($sekolah->wa_status ?? '') == 'nonaktif') ? 'checked' : '' ?>>
                                        <label class="form-check-label fw-bold text-secondary cursor-pointer ms-1" for="wa_status_nonaktif">
                                            <i class="bi bi-pause-circle-fill me-1"></i> Nonaktif (Jeda Kirim)
                                        </label>
                                        <small class="d-block text-muted mt-1 ps-4">Otomasi pesan dihentikan sementara tanpa menghapus token yang tersimpan.</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Fonnte API Token -->
                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="form-label fw-bold text-dark mb-0">
                                        Fonnte API Token (Device Token) <span class="text-danger">*</span>
                                    </label>
                                    <a href="https://md.fonnte.com" target="_blank" class="small text-primary text-decoration-none">
                                        <i class="bi bi-box-arrow-up-right me-1"></i> Buka Dashboard Fonnte
                                    </a>
                                </div>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-key-fill text-muted"></i></span>
                                    <input type="password" class="form-control border-start-0 border-end-0 font-monospace" name="wa_token" id="input_wa_token" 
                                           value="<?= html_escape($sekolah->wa_token ?? 'P4ohzcsCqmN3EKT5VTGM') ?>" required placeholder="Masukkan Fonnte API Token">
                                    <button class="btn btn-outline-secondary border-start-0" type="button" id="btnToggleToken">
                                        <i class="bi bi-eye-fill" id="iconToggleToken"></i>
                                    </button>
                                </div>
                                <small class="text-muted mt-1 d-block">
                                    Token otentikasi dari perangkat WA yang sudah di-scan QR di <b>md.fonnte.com</b>. Token bawaan: <code>P4ohzcsCqmN3EKT5VTGM</code>.
                                </small>
                            </div>

                            <!-- Nomor WhatsApp Pengirim (Sender / Label) -->
                            <div class="mb-4">
                                <label class="form-label fw-bold text-dark">Nomor Pengirim / Perangkat Resmi (Opsional)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-telephone-fill text-muted"></i></span>
                                    <input type="text" class="form-control border-start-0" name="wa_sender" 
                                           value="<?= html_escape($sekolah->wa_sender ?? '') ?>" placeholder="Contoh: 08123456789 atau Hotline SMAN 4">
                                </div>
                                <small class="text-muted mt-1 d-block">Sebagai catatan identitas nomor WhatsApp atau nama gateway yang sedang terhubung.</small>
                            </div>

                            <!-- Tombol Simpan -->
                            <div class="d-flex justify-content-end pt-3 border-top">
                                <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold shadow-sm">
                                    <i class="bi bi-check2-circle me-1"></i> Simpan Pengaturan WhatsApp
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Kolom Kanan: Live Testing & Info Alur -->
            <div class="col-lg-5">
                <!-- Panel Uji Coba Pengiriman Langsung -->
                <div class="erp-section-card mb-4">
                    <div class="erp-section-header bg-success bg-opacity-10">
                        <div>
                            <h6 class="fw-bold text-success mb-0"><i class="bi bi-send-check-fill me-2"></i> Uji Coba Pengiriman Pesan (Live Test)</h6>
                            <small class="text-muted">Pastikan token valid & perangkat WA siap mengirim pesan.</small>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-dark">Nomor WhatsApp Tujuan</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-phone text-muted"></i></span>
                                <input type="text" class="form-control border-start-0" id="test_target_no" placeholder="Contoh: 08123456789 atau 62812...">
                            </div>
                            <small class="text-muted">Masukkan nomor WhatsApp aktif Anda untuk menerima pesan uji coba.</small>
                        </div>

                        <button type="button" class="btn btn-outline-success w-100 rounded-pill fw-bold" id="btnTestSendWA">
                            <i class="bi bi-whatsapp me-1"></i> Kirim Pesan Uji Coba Sekarang
                        </button>

                        <div id="testResultBox" class="mt-3 d-none"></div>
                    </div>
                </div>

                <!-- Info Modul Terintegrasi -->
                <div class="erp-section-card bg-light border-0">
                    <div class="card-body p-4">
                        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-diagram-3-fill me-2 text-primary"></i> Modul Terintegrasi Notifikasi WA</h6>
                        <ul class="list-unstyled mb-0 d-flex flex-column gap-2 small">
                            <li class="d-flex align-items-start gap-2">
                                <i class="bi bi-check-circle-fill text-success mt-1"></i>
                                <div>
                                    <span class="fw-bold text-dark">Piket & Keterlambatan</span>
                                    <div class="text-muted">Otomatis mengirim pesan pemberitahuan ke Orang Tua saat siswa tercatat kesiangan.</div>
                                </div>
                            </li>
                            <li class="d-flex align-items-start gap-2">
                                <i class="bi bi-check-circle-fill text-success mt-1"></i>
                                <div>
                                    <span class="fw-bold text-dark">Catatan Pelanggaran Siswa</span>
                                    <div class="text-muted">Notifikasi langsung ke Orang Tua saat ada catatan pelanggaran disiplin dan akumulasi poin.</div>
                                </div>
                            </li>
                            <li class="d-flex align-items-start gap-2">
                                <i class="bi bi-check-circle-fill text-success mt-1"></i>
                                <div>
                                    <span class="fw-bold text-dark">Apresiasi & Poin Reward</span>
                                    <div class="text-muted">Apresiasi positif prestasi siswa yang diteruskan ke orang tua.</div>
                                </div>
                            </li>
                            <li class="d-flex align-items-start gap-2">
                                <i class="bi bi-check-circle-fill text-success mt-1"></i>
                                <div>
                                    <span class="fw-bold text-dark">Portal Kuis Umum & Eksternal</span>
                                    <div class="text-muted">Kirim kredensial nomor peserta & kata sandi ke peserta umum luar sekolah.</div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Baris Kedua: Riwayat Pengiriman Pesan WhatsApp (Outbox History) -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="erp-section-card">
                    <div class="erp-section-header flex-wrap gap-2">
                        <div>
                            <h5 class="fw-bold text-dark mb-0"><i class="bi bi-clock-history me-2 text-primary"></i> Riwayat Pengiriman WhatsApp (Outbox Log)</h5>
                            <small class="text-muted">Daftar pesan notifikasi yang dikirimkan oleh sistem SASTI ke siswa dan orang tua.</small>
                        </div>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3 py-2 rounded-pill">
                                Total: <b><?= number_format($wa_total_all ?? 0) ?></b>
                            </span>
                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2 rounded-pill">
                                Sukses: <b><?= number_format($wa_total_sukses ?? 0) ?></b>
                            </span>
                            <?php if (($wa_total_gagal ?? 0) > 0): ?>
                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-3 py-2 rounded-pill">
                                Gagal: <b><?= number_format($wa_total_gagal ?? 0) ?></b>
                            </span>
                            <?php endif; ?>
                            <a href="https://md.fonnte.com" target="_blank" class="btn btn-outline-secondary btn-sm rounded-pill px-3" title="Lihat Outbox Cloud di Dashboard Fonnte">
                                <i class="bi bi-box-arrow-up-right me-1"></i> Fonnte Cloud
                            </a>
                            <?php if (!empty($wa_history)): ?>
                            <button class="btn btn-outline-danger btn-sm rounded-pill px-3 btn-delete-action" data-url="<?= base_url('pengaturan/clear_wa_history') ?>" title="Bersihkan Seluruh Riwayat Lokal">
                                <i class="bi bi-trash3 me-1"></i> Bersihkan Log
                            </button>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Filter & Search -->
                    <div class="p-3 bg-light border-bottom d-flex flex-column flex-md-row gap-3 justify-content-between align-items-center">
                        <div class="input-group" style="max-width: 380px;">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" class="form-control border-start-0 ps-0" id="searchWaLogInput" placeholder="Cari nomor tujuan, pesan, atau modul...">
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="text-muted small">Menampilkan maksimal 100 riwayat terbaru yang tercatat di sistem.</span>
                        </div>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" id="tableWaHistory">
                                <thead class="table-light">
                                    <tr>
                                        <th width="5%" class="text-center">No</th>
                                        <th width="16%">Waktu Kirim</th>
                                        <th width="15%">Modul</th>
                                        <th width="16%">Nomor Tujuan</th>
                                        <th width="30%">Cuplikan Pesan</th>
                                        <th width="10%" class="text-center">Status</th>
                                        <th width="8%" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($wa_history)): ?>
                                        <tr>
                                            <td colspan="7" class="text-center py-5 text-muted">
                                                <i class="bi bi-chat-left-dots fs-1 d-block mb-2 text-secondary opacity-50"></i>
                                                <b>Belum ada riwayat pengiriman WhatsApp tercatat.</b>
                                                <p class="small mb-0 mt-1">Pesan yang dikirim melalui uji coba atau modul sekolah (Piket, Pelanggaran, Reward) akan otomatis tercatat di sini.</p>
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php $no = 1; foreach ($wa_history as $row): ?>
                                            <tr class="wa-log-row">
                                                <td class="text-center text-muted fw-bold"><?= $no++ ?></td>
                                                <td>
                                                    <span class="fw-semibold text-dark d-block">
                                                        <?= date('d M Y', strtotime($row->created_at)) ?>
                                                    </span>
                                                    <small class="text-muted"><i class="bi bi-clock me-1"></i><?= date('H:i:s', strtotime($row->created_at)) ?> WIB</small>
                                                </td>
                                                <td>
                                                    <span class="badge bg-light text-dark border">
                                                        <?= html_escape($row->modul ?: 'Umum') ?>
                                                    </span>
                                                    <small class="text-muted d-block mt-1">Oleh: <?= html_escape($row->sent_by ?: 'Sistem') ?></small>
                                                </td>
                                                <td>
                                                    <?php 
                                                        $wa_clean = preg_replace('/[^0-9]/', '', $row->target);
                                                        if (substr($wa_clean, 0, 1) === '0') $wa_clean = '62' . substr($wa_clean, 1);
                                                    ?>
                                                    <a href="https://wa.me/<?= $wa_clean ?>" target="_blank" class="fw-bold text-success text-decoration-none">
                                                        <i class="bi bi-whatsapp me-1"></i><?= html_escape($row->target) ?>
                                                    </a>
                                                </td>
                                                <td>
                                                    <div class="text-truncate text-dark small" style="max-width: 320px;" title="<?= html_escape($row->pesan) ?>">
                                                        <?= html_escape(mb_strimwidth($row->pesan, 0, 80, '...')) ?>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <?php if ($row->status === 'sukses'): ?>
                                                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-3 py-1">
                                                            <i class="bi bi-check-circle-fill me-1"></i> Sukses
                                                        </span>
                                                    <?php elseif ($row->status === 'dilewati'): ?>
                                                        <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 rounded-pill px-3 py-1">
                                                            <i class="bi bi-pause-circle-fill me-1"></i> Dilewati
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 rounded-pill px-3 py-1">
                                                            <i class="bi bi-x-circle-fill me-1"></i> Gagal
                                                        </span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-sm btn-light text-primary rounded-circle shadow-sm btn-view-wa" 
                                                            data-target="<?= html_escape($row->target) ?>"
                                                            data-modul="<?= html_escape($row->modul) ?>"
                                                            data-waktu="<?= date('d M Y H:i:s', strtotime($row->created_at)) ?>"
                                                            data-status="<?= html_escape($row->status) ?>"
                                                            data-by="<?= html_escape($row->sent_by) ?>"
                                                            data-pesan="<?= html_escape($row->pesan) ?>"
                                                            data-response="<?= html_escape($row->response_api) ?>"
                                                            title="Lihat Detail Pesan">
                                                        <i class="bi bi-eye"></i>
                                                    </button>
                                                    <button class="btn btn-sm btn-light text-danger rounded-circle shadow-sm ms-1 btn-delete-action" 
                                                            data-url="<?= base_url('pengaturan/hapus_wa_history/'.$row->id) ?>" 
                                                            title="Hapus Catatan Ini">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MODAL-MODAL TAMBAH & EDIT -->
<!-- ========================================================================= -->

<!-- Modal Detail Pesan WhatsApp -->
<div class="modal fade" id="modalDetailWA" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold text-dark"><i class="bi bi-whatsapp me-2 text-success"></i> Detail Pesan WhatsApp</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3 mb-3 p-3 bg-light rounded-3 border">
                    <div class="col-sm-6">
                        <small class="text-muted d-block">Nomor Tujuan</small>
                        <span class="fw-bold text-dark" id="modalWaTarget">-</span>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block">Modul / Pengirim</small>
                        <span class="fw-bold text-dark" id="modalWaModul">-</span>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block">Waktu Pengiriman</small>
                        <span class="fw-bold text-dark" id="modalWaWaktu">-</span>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block">Status Pengiriman</small>
                        <span id="modalWaStatus">-</span>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-dark">Isi Pesan WhatsApp</label>
                    <div class="p-3 rounded-3 border bg-white font-monospace small" id="modalWaPesan" style="white-space: pre-wrap; line-height: 1.6; max-height: 250px; overflow-y: auto;">
                    </div>
                </div>

                <div>
                    <label class="form-label small fw-bold text-dark">Respon Gateway Fonnte</label>
                    <div class="p-2 rounded-3 border bg-light text-muted font-monospace small" id="modalWaResponse" style="max-height: 100px; overflow-y: auto; word-break: break-all;">
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top-0 pt-0">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Role / Hak Akses Baru -->
<div class="modal fade" id="modalTambahHakAkses" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form action="<?= base_url('pengaturan/tambah_hak_akses') ?>" method="post">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle-fill me-2 text-primary"></i> Tambah Role / Hak Akses Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Role (Singkat / Kode) <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="hak_nama" placeholder="Contoh: koordinator_p5, kepala_lab" required>
                        <small class="text-muted">Gunakan huruf kecil atau underscore tanpa spasi bila untuk hak akses teknis.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Keterangan / Fungsi Lengkap</label>
                        <input type="text" class="form-control" name="hak_keterangan" placeholder="Contoh: Koordinator Projek Penguatan Profil Pelajar Pancasila">
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan Role</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$render_user_access_picker = function ($selected_csv, $prefix) {
    $selected_ids = array_values(array_unique(array_filter(array_map('intval', explode(',', (string) $selected_csv)), function ($id) {
        return $id > 0;
    })));
    $count_selected = count($selected_ids);
    ?>
    <div class="mb-3">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <label class="form-label mb-0">
                Hak Akses Perorangan (Akun)
                <span class="badge <?= $count_selected > 0 ? 'bg-info bg-opacity-10 text-info border border-info border-opacity-25' : 'bg-secondary bg-opacity-10 text-secondary border' ?> ms-1 user-picker-count"><?= $count_selected ?> dipilih</span>
            </label>
            <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none text-danger user-picker-clear <?= $count_selected === 0 ? 'd-none' : '' ?>" style="font-size: 0.78rem;">
                Reset Pilihan
            </button>
        </div>
        <div class="user-access-picker border rounded-3 bg-light p-2"
             data-prefix="<?= html_escape($prefix) ?>"
             data-selected-users="<?= html_escape(implode(',', $selected_ids)) ?>">
            <div class="user-selected-chips d-flex flex-wrap gap-1 mb-2 <?= $count_selected === 0 ? 'd-none' : '' ?>"></div>
            <div class="input-group input-group-sm mb-2">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" class="form-control border-start-0 ps-0 user-picker-search" placeholder="Cari nama, username/NIP, atau level akun...">
            </div>
            <div class="user-picker-list bg-white border rounded-2 p-2" style="max-height: 155px; overflow-y: auto;">
                <?php foreach ($selected_ids as $uid): ?>
                    <input type="hidden" class="user-picker-fallback" name="akses_users[]" value="<?= (int) $uid ?>">
                <?php endforeach; ?>
                <div class="text-muted small py-2 text-center">Membuka daftar akun...</div>
            </div>
        </div>
        <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">Pilih akun tertentu untuk memberikan akses khusus secara perorangan meskipun role utamanya tidak dicentang.</small>
    </div>
    <?php
};
?>

<!-- Modal Tambah Menu Utama -->
<div class="modal fade" id="modalTambahMenu" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form action="<?= base_url('pengaturan/tambah_menu') ?>" method="post">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold"><i class="bi bi-folder-plus me-2 text-primary"></i> Tambah Menu Utama</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Kategori / Header Navigasi</label>
                        <input type="text" class="form-control" name="kategori" placeholder="Contoh: MAIN NAVIGATION, KESISWAAN">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Judul Menu <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="title" required placeholder="Contoh: Kesiswaan & Kedisiplinan">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Icon Bootstrap (bi-*) <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="icon" required placeholder="Contoh: bi bi-person-check-fill" value="bi bi-folder">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">URL Target (Ketik # jika memiliki Submenu) <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="url" required value="#">
                    </div>
                    <div class="mb-3">
                        <label class="form-label d-block">Hak Akses Role <small class="text-muted fw-normal">(Opsional jika pilih perorangan)</small></label>
                        <div class="d-flex flex-wrap gap-2 p-2 border rounded-3 bg-light" style="max-height: 140px; overflow-y: auto;">
                            <?php foreach($available_roles as $role): ?>
                                <div class="form-check form-check-inline m-0">
                                    <input class="form-check-input" type="checkbox" name="akses_role[]" value="<?= $role ?>" id="role_new_<?= $role ?>" 
                                           <?= in_array($role, ['administrator', 'superadmin', 'admin']) ? 'checked' : '' ?>>
                                    <label class="form-check-label text-capitalize small" for="role_new_<?= $role ?>"><?= $role ?></label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php $render_user_access_picker('', 'menu_new'); ?>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Urutan</label>
                            <input type="number" class="form-control" name="urutan" value="0">
                        </div>
                        <div class="col-md-6 mb-3 d-flex align-items-end pb-2">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" checked id="switchNewMenuActive">
                                <label class="form-check-label ms-1" for="switchNewMenuActive">Menu Aktif</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan Menu</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Tambah Sub Menu -->
<div class="modal fade" id="modalTambahSubmenu" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form action="<?= base_url('pengaturan/tambah_submenu') ?>" method="post">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold"><i class="bi bi-file-plus me-2 text-info"></i> Tambah Sub Menu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Parent Menu Utama <span class="text-danger">*</span></label>
                        <select class="form-select" name="menu_id" required>
                            <option value="">-- Pilih Menu Utama --</option>
                            <?php foreach($menus as $m): if($m->url == '#'): ?>
                                <option value="<?= $m->id ?>"><?= html_escape($m->title) ?></option>
                            <?php endif; endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Label Sub-Kategori (Opsional)</label>
                        <input type="text" class="form-control" name="kategori_submenu" placeholder="Contoh: Laporan Harian">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Judul Sub Menu <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="title" required placeholder="Contoh: Rekap Nilai Siswa">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">URL Target <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="url" required placeholder="Contoh: akademik/rekap_nilai">
                        <small class="text-muted">Ketik <code>divider</code> jika ingin membuat garis pemisah antar submenu.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label d-block">Hak Akses Role <small class="text-muted fw-normal">(Opsional jika pilih perorangan)</small></label>
                        <div class="d-flex flex-wrap gap-2 p-2 border rounded-3 bg-light" style="max-height: 140px; overflow-y: auto;">
                            <?php foreach($available_roles as $role): ?>
                                <div class="form-check form-check-inline m-0">
                                    <input class="form-check-input" type="checkbox" name="akses_role[]" value="<?= $role ?>" id="sub_new_<?= $role ?>" 
                                           <?= in_array($role, ['administrator', 'superadmin', 'admin']) ? 'checked' : '' ?>>
                                    <label class="form-check-label text-capitalize small" for="sub_new_<?= $role ?>"><?= $role ?></label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php $render_user_access_picker('', 'sub_new'); ?>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Urutan</label>
                            <input type="number" class="form-control" name="urutan" value="0">
                        </div>
                        <div class="col-md-6 mb-3 d-flex align-items-end pb-2">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" checked id="switchNewSubActive">
                                <label class="form-check-label ms-1" for="switchNewSubActive">Submenu Aktif</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info text-white rounded-pill px-4">Simpan Submenu</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Menu Utama -->
<?php foreach ($menus as $m): ?>
<div class="modal fade" id="modalEditMenu<?= $m->id ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form action="<?= base_url('pengaturan/edit_menu/'.$m->id) ?>" method="post">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2 text-primary"></i> Edit Menu Utama</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Kategori / Header Navigasi</label>
                        <input type="text" class="form-control" name="kategori" value="<?= html_escape($m->kategori) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Judul Menu <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="title" required value="<?= html_escape($m->title) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Icon (bi-*) <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="icon" required value="<?= html_escape($m->icon) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">URL Target <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="url" required value="<?= html_escape($m->url) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label d-block">Hak Akses Role <small class="text-muted fw-normal">(Opsional jika pilih perorangan)</small></label>
                        <div class="d-flex flex-wrap gap-2 p-2 border rounded-3 bg-light" style="max-height: 140px; overflow-y: auto;">
                            <?php 
                            $curr_roles = array_map('trim', explode(',', $m->akses_role));
                            foreach($available_roles as $role): 
                            ?>
                                <div class="form-check form-check-inline m-0">
                                    <input class="form-check-input" type="checkbox" name="akses_role[]" value="<?= $role ?>" id="role_m_<?= $m->id ?>_<?= $role ?>" 
                                           <?= in_array($role, $curr_roles) ? 'checked' : '' ?>>
                                    <label class="form-check-label text-capitalize small" for="role_m_<?= $m->id ?>_<?= $role ?>"><?= $role ?></label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php $render_user_access_picker($m->akses_users ?? '', 'menu_m_' . $m->id); ?>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Urutan</label>
                            <input type="number" class="form-control" name="urutan" value="<?= $m->urutan ?>">
                        </div>
                        <div class="col-md-6 mb-3 d-flex align-items-end pb-2">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" <?= $m->is_active ? 'checked' : '' ?> id="m_act_<?= $m->id ?>">
                                <label class="form-check-label ms-1" for="m_act_<?= $m->id ?>">Menu Aktif</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>

<!-- Modal Edit Sub Menu -->
<?php foreach ($submenus as $s): ?>
<div class="modal fade" id="modalEditSub<?= $s->id ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form action="<?= base_url('pengaturan/edit_submenu/'.$s->id) ?>" method="post">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2 text-info"></i> Edit Sub Menu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Parent Menu Utama <span class="text-danger">*</span></label>
                        <select class="form-select" name="menu_id" required>
                            <?php foreach($menus as $m): if($m->url == '#'): ?>
                                <option value="<?= $m->id ?>" <?= $m->id == $s->menu_id ? 'selected' : '' ?>><?= html_escape($m->title) ?></option>
                            <?php endif; endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Label Sub-Kategori</label>
                        <input type="text" class="form-control" name="kategori_submenu" value="<?= html_escape($s->kategori_submenu) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Judul Sub Menu <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="title" required value="<?= html_escape($s->title) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">URL Target <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="url" required value="<?= html_escape($s->url) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label d-block">Hak Akses Role <small class="text-muted fw-normal">(Opsional jika pilih perorangan)</small></label>
                        <div class="d-flex flex-wrap gap-2 p-2 border rounded-3 bg-light" style="max-height: 140px; overflow-y: auto;">
                            <?php 
                            $curr_sub_roles = array_map('trim', explode(',', $s->akses_role));
                            foreach($available_roles as $role): 
                            ?>
                                <div class="form-check form-check-inline m-0">
                                    <input class="form-check-input" type="checkbox" name="akses_role[]" value="<?= $role ?>" id="sub_r_<?= $s->id ?>_<?= $role ?>" 
                                           <?= in_array($role, $curr_sub_roles) ? 'checked' : '' ?>>
                                    <label class="form-check-label text-capitalize small" for="sub_r_<?= $s->id ?>_<?= $role ?>"><?= $role ?></label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php $render_user_access_picker($s->akses_users ?? '', 'sub_s_' . $s->id); ?>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Urutan</label>
                            <input type="number" class="form-control" name="urutan" value="<?= $s->urutan ?>">
                        </div>
                        <div class="col-md-6 mb-3 d-flex align-items-end pb-2">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" <?= $s->is_active ? 'checked' : '' ?> id="s_act_<?= $s->id ?>">
                                <label class="form-check-label ms-1" for="s_act_<?= $s->id ?>">Submenu Aktif</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info text-white rounded-pill px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>

<script>
// Tab Switching logic
function switchTab(tabId) {
    // Hide all panes
    document.querySelectorAll('.tab-pane-content').forEach(pane => {
        pane.classList.add('d-none');
    });

    // Remove active from buttons
    document.querySelectorAll('.erp-tab-btn').forEach(btn => {
        btn.classList.remove('active');
    });

    // Show target pane
    const targetPane = document.getElementById('pane-' + tabId);
    const targetBtn = document.getElementById('tab-btn-' + tabId);
    if (targetPane) targetPane.classList.remove('d-none');
    if (targetBtn) targetBtn.classList.add('active');

    // Update URL hash without full reload
    history.replaceState(null, null, '?tab=' + tabId);
}

// Live Image Preview helper
function previewImage(input, previewId) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById(previewId).src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}

document.addEventListener('DOMContentLoaded', function() {
    // Check URL query param or hash on load
    const urlParams = new URLSearchParams(window.location.search);
    const tabParam = urlParams.get('tab');
    if (tabParam && ['sekolah', 'role', 'menu', 'halaman', 'wa'].includes(tabParam)) {
        switchTab(tabParam);
    }

    // SweetAlert Confirmation for Delete
    document.querySelectorAll('.btn-delete-action').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const targetUrl = this.getAttribute('data-url');
            
            Swal.fire({
                title: 'Konfirmasi Hapus',
                text: 'Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = targetUrl;
                }
            });
        });
    });

    // Toggle Menu Status via AJAX
    document.querySelectorAll('.toggle-menu-status').forEach(toggle => {
        toggle.addEventListener('change', function() {
            const id = this.getAttribute('data-id');
            const status = this.checked ? 1 : 0;
            
            fetch('<?= base_url('pengaturan/toggle_menu_status') ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({ 'id': id, 'status': status })
            }).then(r => r.json())
            .then(data => {
                if(data.status === 'success') {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: 'Status Menu berhasil diubah',
                        showConfirmButton: false,
                        timer: 1800
                    });
                }
            });
        });
    });

    // Toggle Submenu Status via AJAX
    document.querySelectorAll('.toggle-submenu-status').forEach(toggle => {
        toggle.addEventListener('change', function() {
            const id = this.getAttribute('data-id');
            const status = this.checked ? 1 : 0;
            
            fetch('<?= base_url('pengaturan/toggle_submenu_status') ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({ 'id': id, 'status': status })
            }).then(r => r.json())
            .then(data => {
                if(data.status === 'success') {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: 'Status Submenu berhasil diubah',
                        showConfirmButton: false,
                        timer: 1800
                    });
                }
            });
        });
    });

    // Menu Live Search
    const searchInput = document.getElementById('searchMenuInput');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase();
            const rows = document.querySelectorAll('#tableMenu tbody tr');
            
            rows.forEach(row => {
                const text = row.innerText.toLowerCase();
                if (text.includes(query)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }

    // Toggle WA Token Visibility
    const btnToggleToken = document.getElementById('btnToggleToken');
    const inputWaToken = document.getElementById('input_wa_token');
    const iconToggleToken = document.getElementById('iconToggleToken');
    if (btnToggleToken && inputWaToken) {
        btnToggleToken.addEventListener('click', function() {
            if (inputWaToken.type === 'password') {
                inputWaToken.type = 'text';
                iconToggleToken.className = 'bi bi-eye-slash-fill';
            } else {
                inputWaToken.type = 'password';
                iconToggleToken.className = 'bi bi-eye-fill';
            }
        });
    }

    // Live Test Send WA
    const btnTestSendWA = document.getElementById('btnTestSendWA');
    const testTargetNo = document.getElementById('test_target_no');
    const testResultBox = document.getElementById('testResultBox');
    if (btnTestSendWA && testTargetNo) {
        btnTestSendWA.addEventListener('click', function() {
            const target = testTargetNo.value.trim();
            const token = inputWaToken ? inputWaToken.value.trim() : '';

            if (!target) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Nomor Belum Diisi',
                        text: 'Silakan masukkan nomor WhatsApp tujuan uji coba.'
                    });
                } else {
                    alert('Silakan masukkan nomor WhatsApp tujuan uji coba.');
                }
                testTargetNo.focus();
                return;
            }

            // Set loading state
            btnTestSendWA.disabled = true;
            const originalHtml = btnTestSendWA.innerHTML;
            btnTestSendWA.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Mengirim ke Fonnte...';
            
            if (testResultBox) {
                testResultBox.className = 'mt-3 alert alert-info';
                testResultBox.innerHTML = '<i class="bi bi-hourglass-split me-1"></i> Sedang menghubungi gateway Fonnte...';
            }

            fetch('<?= base_url('pengaturan/test_send_wa') ?>', {
                method: 'POST',
                headers: { 
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: new URLSearchParams({
                    'target_no': target,
                    'wa_token': token
                })
            })
            .then(r => r.json())
            .then(res => {
                btnTestSendWA.disabled = false;
                btnTestSendWA.innerHTML = originalHtml;

                const isSuccess = (res && (res.status === true || res.status === 'true'));
                const detailMsg = res.detail || res.message || res.reason || JSON.stringify(res);

                if (testResultBox) {
                    testResultBox.className = isSuccess ? 'mt-3 alert alert-success' : 'mt-3 alert alert-danger';
                    testResultBox.innerHTML = isSuccess 
                        ? '<strong><i class="bi bi-check-circle-fill me-1"></i> Berhasil Terkirim!</strong><br><small>' + detailMsg + '</small>'
                        : '<strong><i class="bi bi-x-circle-fill me-1"></i> Gagal Kirim:</strong><br><small>' + detailMsg + '</small>';
                }

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: isSuccess ? 'success' : 'error',
                        title: isSuccess ? 'Pesan Terkirim!' : 'Pengiriman Gagal',
                        html: isSuccess 
                            ? 'Pesan uji coba berhasil diteruskan ke WhatsApp <b>' + target + '</b>.<br><small class="text-muted">' + detailMsg + '</small>'
                            : 'Gagal mengirim pesan: <br><span class="text-danger">' + detailMsg + '</span><br><small class="text-muted">Pastikan token Fonnte aktif dan nomor WA terhubung.</small>'
                    });
                }
            })
            .catch(err => {
                btnTestSendWA.disabled = false;
                btnTestSendWA.innerHTML = originalHtml;

                if (testResultBox) {
                    testResultBox.className = 'mt-3 alert alert-danger';
                    testResultBox.innerHTML = '<strong><i class="bi bi-exclamation-triangle-fill me-1"></i> Terjadi Kesalahan Jaringan:</strong><br><small>' + err + '</small>';
                }

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error Koneksi',
                        text: 'Terjadi kesalahan saat menghubungi server: ' + err
                    });
                }
            });
        });
    }

    // Search WA History Log
    const searchWaInput = document.getElementById('searchWaLogInput');
    if (searchWaInput) {
        searchWaInput.addEventListener('input', function() {
            const query = this.value.toLowerCase();
            const rows = document.querySelectorAll('#tableWaHistory tbody tr.wa-log-row');
            
            rows.forEach(row => {
                const text = row.innerText.toLowerCase();
                if (text.includes(query)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }

    // View WA Detail Modal
    document.querySelectorAll('.btn-view-wa').forEach(btn => {
        btn.addEventListener('click', function() {
            const target = this.getAttribute('data-target') || '-';
            const modul = this.getAttribute('data-modul') || '-';
            const waktu = this.getAttribute('data-waktu') || '-';
            const status = this.getAttribute('data-status') || '-';
            const by = this.getAttribute('data-by') || '-';
            const pesan = this.getAttribute('data-pesan') || '';
            const response = this.getAttribute('data-response') || '-';

            document.getElementById('modalWaTarget').innerText = target;
            document.getElementById('modalWaModul').innerText = modul + ' (Oleh: ' + by + ')';
            document.getElementById('modalWaWaktu').innerText = waktu + ' WIB';
            
            let statusBadge = '<span class="badge bg-secondary">Unknown</span>';
            if (status === 'sukses') {
                statusBadge = '<span class="badge bg-success rounded-pill px-3 py-1"><i class="bi bi-check-circle-fill me-1"></i> Sukses</span>';
            } else if (status === 'dilewati') {
                statusBadge = '<span class="badge bg-secondary rounded-pill px-3 py-1"><i class="bi bi-pause-circle-fill me-1"></i> Dilewati</span>';
            } else {
                statusBadge = '<span class="badge bg-danger rounded-pill px-3 py-1"><i class="bi bi-x-circle-fill me-1"></i> Gagal</span>';
            }
            document.getElementById('modalWaStatus').innerHTML = statusBadge;
            document.getElementById('modalWaPesan').innerText = pesan;
            document.getElementById('modalWaResponse').innerText = response;

            const modal = new bootstrap.Modal(document.getElementById('modalDetailWA'));
            modal.show();
        });
    });

    // Per-Account Menu Access Picker
    const MENU_USER_OPTIONS = <?= json_encode(array_map(function($u) {
        return [
            'id'       => (int) $u->id,
            'username' => (string) $u->username,
            'name'     => (string) $u->display_name,
            'level'    => (string) $u->level
        ];
    }, $akun_list ?? []), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;

    const MENU_USER_BY_ID = new Map(MENU_USER_OPTIONS.map(u => [u.id, u]));

    function initUserAccessPicker(picker) {
        if (!picker || picker.dataset.pickerReady === '1') return;
        picker.dataset.pickerReady = '1';

        const listEl   = picker.querySelector('.user-picker-list');
        const searchEl = picker.querySelector('.user-picker-search');
        const chipsEl  = picker.querySelector('.user-selected-chips');
        const wrapEl   = picker.closest('.mb-3');
        const countEl  = wrapEl ? wrapEl.querySelector('.user-picker-count') : null;
        const clearBtn = wrapEl ? wrapEl.querySelector('.user-picker-clear') : null;
        const prefix   = picker.getAttribute('data-prefix') || 'uap';

        const initialSelected = new Set(
            (picker.getAttribute('data-selected-users') || '')
                .split(',')
                .map(v => parseInt(v.trim(), 10))
                .filter(v => !isNaN(v) && v > 0)
        );

        listEl.innerHTML = '';

        if (MENU_USER_OPTIONS.length === 0) {
            const emptyMsg = document.createElement('div');
            emptyMsg.className = 'text-muted small py-2 text-center';
            emptyMsg.textContent = 'Tidak ada akun pengguna yang tersedia.';
            listEl.appendChild(emptyMsg);
            return;
        }

        const frag = document.createDocumentFragment();
        MENU_USER_OPTIONS.forEach(user => {
            const row = document.createElement('div');
            row.className = 'form-check py-1 border-bottom border-light user-picker-item m-0';
            row.setAttribute('data-search', (user.name + ' ' + user.username + ' ' + user.level).toLowerCase());

            const cb = document.createElement('input');
            cb.type = 'checkbox';
            cb.className = 'form-check-input user-picker-checkbox ms-0 me-2';
            cb.name = 'akses_users[]';
            cb.value = String(user.id);
            cb.id = prefix + '_u_' + user.id;
            cb.checked = initialSelected.has(user.id);

            const lbl = document.createElement('label');
            lbl.className = 'form-check-label d-flex justify-content-between align-items-center w-100 small cursor-pointer';
            lbl.setAttribute('for', cb.id);

            const nameSpan = document.createElement('span');
            nameSpan.className = 'fw-medium text-dark text-truncate pe-2';
            nameSpan.textContent = user.name;

            const metaSpan = document.createElement('span');
            metaSpan.className = 'text-muted flex-shrink-0';
            metaSpan.style.fontSize = '0.72rem';
            metaSpan.textContent = '@' + user.username + ' • ' + user.level;

            lbl.appendChild(nameSpan);
            lbl.appendChild(metaSpan);
            row.appendChild(cb);
            row.appendChild(lbl);
            frag.appendChild(row);
        });
        listEl.appendChild(frag);

        function syncPickerUI() {
            const checkedBoxes = Array.from(listEl.querySelectorAll('.user-picker-checkbox:checked'));
            const selectedIds = checkedBoxes.map(cb => parseInt(cb.value, 10));

            if (countEl) {
                countEl.textContent = selectedIds.length + ' dipilih';
                countEl.className = selectedIds.length > 0
                    ? 'badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 ms-1 user-picker-count'
                    : 'badge bg-secondary bg-opacity-10 text-secondary border ms-1 user-picker-count';
            }

            if (clearBtn) {
                clearBtn.classList.toggle('d-none', selectedIds.length === 0);
            }

            if (chipsEl) {
                chipsEl.innerHTML = '';
                chipsEl.classList.toggle('d-none', selectedIds.length === 0);
                selectedIds.forEach(uid => {
                    const user = MENU_USER_BY_ID.get(uid);
                    const chip = document.createElement('span');
                    chip.className = 'badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 d-inline-flex align-items-center gap-1 py-1 px-2';

                    const txt = document.createElement('span');
                    txt.textContent = user ? user.name : ('Akun #' + uid);

                    const rmBtn = document.createElement('button');
                    rmBtn.type = 'button';
                    rmBtn.className = 'btn-close';
                    rmBtn.style.fontSize = '0.52rem';
                    rmBtn.setAttribute('aria-label', 'Hapus');
                    rmBtn.addEventListener('click', function() {
                        const targetCb = listEl.querySelector('.user-picker-checkbox[value="' + uid + '"]');
                        if (targetCb) {
                            targetCb.checked = false;
                            syncPickerUI();
                        }
                    });

                    chip.appendChild(txt);
                    chip.appendChild(rmBtn);
                    chipsEl.appendChild(chip);
                });
            }
        }

        listEl.addEventListener('change', function(e) {
            if (e.target && e.target.classList.contains('user-picker-checkbox')) {
                syncPickerUI();
            }
        });

        if (searchEl) {
            searchEl.addEventListener('input', function() {
                const q = this.value.trim().toLowerCase();
                listEl.querySelectorAll('.user-picker-item').forEach(item => {
                    const hay = item.getAttribute('data-search') || '';
                    item.classList.toggle('d-none', q !== '' && !hay.includes(q));
                });
            });
        }

        if (clearBtn) {
            clearBtn.addEventListener('click', function() {
                listEl.querySelectorAll('.user-picker-checkbox:checked').forEach(cb => {
                    cb.checked = false;
                });
                syncPickerUI();
            });
        }

        syncPickerUI();
    }

    document.querySelectorAll('.modal').forEach(modalEl => {
        if (!modalEl.querySelector('.user-access-picker')) return;
        modalEl.addEventListener('show.bs.modal', function() {
            this.querySelectorAll('.user-access-picker').forEach(initUserAccessPicker);
        });
    });
});
</script>
