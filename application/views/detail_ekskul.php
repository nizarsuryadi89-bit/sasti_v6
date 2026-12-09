<?php
$pembina_2_nama = '-';
if (!empty($ekskul->pembina_2)) {
    $guru2 = $this->db->get_where('tbl_guru', ['guru_id' => $ekskul->pembina_2])->row();
    if ($guru2) {
        $pembina_2_nama = $guru2->guru_namalengkap;
    }
}
$level = $this->session->userdata('level');
$username = $this->session->userdata('username');
$is_admin = ($level == 'administrator');
$is_guru = ($level == 'guru');
$is_siswa = ($level == 'siswa');
$is_locked = (isset($ekskul->is_locked) && $ekskul->is_locked == '1');

// Cek apakah siswa saat ini adalah Ketua/Pengurus ekskul ini
$is_ketua_or_pengurus = false;
$role_badge_title = '';
if ($is_siswa && !empty($username)) {
    if (!empty($ekskul->ketua_nis) && $ekskul->ketua_nis == $username) {
        $is_ketua_or_pengurus = true;
        $role_badge_title = 'Ketua Ekskul';
    } elseif (!empty($ekskul->wakil_nis) && $ekskul->wakil_nis == $username) {
        $is_ketua_or_pengurus = true;
        $role_badge_title = 'Wakil Ketua';
    } elseif (!empty($ekskul->sekretaris_nis) && $ekskul->sekretaris_nis == $username) {
        $is_ketua_or_pengurus = true;
        $role_badge_title = 'Sekretaris';
    } elseif (!empty($ekskul->bendahara_nis) && $ekskul->bendahara_nis == $username) {
        $is_ketua_or_pengurus = true;
        $role_badge_title = 'Bendahara';
    } else {
        $rombel_check = $this->db->get_where('tbl_ekskul_rombel', [
            'ekskul_id' => $ekskul->ekskul_id,
            'nis' => $username,
            'status' => 'approved'
        ])->row();
        if ($rombel_check && in_array(strtolower(trim($rombel_check->jabatan_id)), ['ketua', 'ketua ekskul', 'wakil ketua', 'sekretaris', 'bendahara', 'pengurus'])) {
            $is_ketua_or_pengurus = true;
            $role_badge_title = (!empty($rombel_check->jabatan_id) && $rombel_check->jabatan_id != 'Anggota') ? $rombel_check->jabatan_id : 'Pengurus Ekskul';
        }
    }
}

// Hak kelola / edit: Admin selalu bisa. Guru dan Ketua/Pengurus bisa jika ekskul tidak sedang dikunci oleh Admin.
$can_manage = isset($can_edit) ? $can_edit : ($is_admin || (($is_guru || $is_ketua_or_pengurus) && !$is_locked));
$is_admin_or_guru = $can_manage;
$can_absen = ($is_admin || $is_guru || $is_ketua_or_pengurus);
?>

<style>
    :root {
        --p-primary: #4f46e5;
        --p-success: #10b981;
        --p-danger: #ef4444;
        --p-warning: #f59e0b;
        --p-info: #0ea5e9;
        --p-dark: #1e293b;
        --glass: rgba(255, 255, 255, 0.85);
        --card-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.05);
    }

    .detail-body {
        background: #f8fafc;
        min-height: 100vh;
        padding: 2rem 1.5rem;
        font-family: 'Inter', sans-serif;
    }
.p-card {
        background: white;
        border-radius: 20px;
        border: none;
        box-shadow: var(--card-shadow);
        overflow: hidden;
        margin-bottom: 1.5rem;
    }

    .p-card-header {
        background: #f8fafc;
        border-bottom: 1px solid #f1f5f9;
        padding: 1.25rem 1.5rem;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.05em;
        color: var(--p-dark);
    }

    .nav-tabs-premium {
        border-bottom: none;
        gap: 0.5rem;
        background: #f1f5f9;
        padding: 0.5rem;
        border-radius: 16px;
        display: inline-flex;
        margin-bottom: 1rem;
    }

    .nav-tabs-premium .nav-link {
        border: none;
        color: #64748b;
        font-weight: 600;
        padding: 0.75rem 1.5rem;
        border-radius: 12px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        align-items: center;
    }

    .nav-tabs-premium .nav-link:hover {
        color: var(--p-primary);
        background: rgba(79, 70, 229, 0.05);
    }

    .nav-tabs-premium .nav-link.active {
        color: white;
        background: var(--p-primary);
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
    }

    .nav-tabs-premium .nav-link i {
        margin-right: 0.5rem;
        font-size: 1.1rem;
    }

    /* Left Panel Info Styles */
    .info-item {
        display: flex;
        align-items: flex-start;
        margin-bottom: 1.25rem;
    }
    .info-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--p-primary);
        font-size: 1.1rem;
        margin-right: 1rem;
        flex-shrink: 0;
    }
    .info-content small {
        display: block;
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #94a3b8;
        font-weight: 700;
        margin-bottom: 0.25rem;
    }
    .info-content span {
        font-size: 0.95rem;
        font-weight: 600;
        color: var(--p-dark);
    }

    /* Empty State Illustration */
    .empty-state {
        padding: 3rem 1.5rem;
        text-align: center;
    }
    .empty-state-icon {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        color: #cbd5e1;
        font-size: 2.5rem;
    }
    
    .btn-gradient {
        background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);
        color: white;
        border: none;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .btn-gradient:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 15px rgba(79, 70, 229, 0.3);
        color: white;
    }

    .timeline-premium {
        position: relative;
        padding-left: 2rem;
        border-left: 2px solid #e2e8f0;
    }

    .timeline-item {
        position: relative;
        margin-bottom: 2rem;
    }

    .timeline-item::before {
        content: '';
        position: absolute;
        left: -2.5rem;
        top: 0.25rem;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background: var(--p-primary);
        border: 4px solid white;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.2);
    }

    .badge-tingkat {
        background: rgba(79, 70, 229, 0.1);
        color: var(--p-primary);
        font-weight: 700;
        font-size: 0.75rem;
        padding: 0.35rem 0.75rem;
        border-radius: 8px;
    }

    .badge-tahun {
        background: var(--p-dark);
        color: white;
        font-weight: 700;
        font-size: 0.75rem;
        padding: 0.35rem 0.75rem;
        border-radius: 8px;
    }

    .table-premium {
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #f1f5f9;
    }

    .table-premium thead th {
        background: #f8fafc;
        color: var(--p-dark);
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.75rem;
        padding: 1rem;
    }

    .btn-premium {
        border-radius: 12px;
        padding: 0.6rem 1.25rem;
        font-weight: 600;
        transition: 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-premium-primary {
        background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%);
        color: white;
        border: none;
    }

    .btn-premium-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2);
        color: white;
    }

    .ekskul-hero-header {
        position: relative;
        height: 250px;
        border-radius: 24px;
        background-size: cover;
        background-position: center;
        margin-bottom: 2rem;
        overflow: hidden;
        box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.1);
    }
    
    .ekskul-logo-wrapper {
        width: 100px;
        height: 100px;
        border-radius: 20px;
        background: white;
        padding: 5px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .ekskul-logo-img {
        max-width: 100%;
        max-height: 100%;
        border-radius: 15px;
        object-fit: contain;
    }
</style>

<div class="detail-body">
    <!-- Back Navigation -->
    <div class="mb-4">
        <a href="<?= ($is_siswa) ? base_url('ekskul/pendaftaran') : base_url('ekskul') ?>" class="text-decoration-none text-muted fw-semibold">
            <i class="bi bi-arrow-left me-2"></i> <?= ($is_siswa) ? 'Kembali ke Ekskul Saya' : 'Kembali ke Manajemen Ekskul' ?>
        </a>
    </div>

    <!-- Hero Title Card -->
    <?php ob_start(); ?>
<div>
    <div class="d-flex align-items-center flex-wrap gap-2">
        <?php if ($ekskul->ekskul_status == '1'): ?>
            <span class="badge bg-success rounded-pill px-3 py-2 fs-6 shadow-sm"><i class="bi bi-check-circle me-1"></i> Ekskul Aktif</span>
        <?php else: ?>
            <span class="badge bg-danger rounded-pill px-3 py-2 fs-6 shadow-sm"><i class="bi bi-x-circle me-1"></i> Ekskul Non-Aktif</span>
        <?php endif; ?>

        <?php if ($is_ketua_or_pengurus): ?>
            <span class="badge rounded-pill px-3 py-2 fs-6 shadow-sm fw-bold text-dark" style="background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);">
                <i class="bi bi-shield-check me-1"></i> Mode: <?= $role_badge_title ?: 'Ketua Ekskul' ?>
            </span>
        <?php endif; ?>

        <?php if ($is_locked): ?>
            <span class="badge bg-secondary rounded-pill px-3 py-2 fs-6 shadow-sm">
                <i class="bi bi-lock-fill me-1"></i> Terkunci Admin
            </span>
        <?php endif; ?>

        <?php if ($is_admin_or_guru): ?>
            <button class="btn btn-outline-light rounded-pill px-4 py-2 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalEditProfilEkskul">
                <i class="bi bi-pencil-square me-2"></i> Edit Profil
            </button>
        <?php endif; ?>
        <?php if ($can_absen): ?>
            <a href="<?= base_url('ekskul/monitoring_absen/' . $ekskul->ekskul_id) ?>" class="btn rounded-pill px-4 py-2 fw-bold shadow-sm text-dark" style="background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%); border: none;">
                <i class="bi bi-qr-code-scan me-2"></i> Absensi Latihan
            </a>
        <?php endif; ?>
        <?php if ($is_admin): ?>
            <a href="<?= base_url('ekskul/toggle_lock/' . $ekskul->ekskul_id) ?>" class="btn <?= $is_locked ? 'btn-danger' : 'btn-outline-danger' ?> rounded-pill px-4 py-2 fw-bold shadow-sm" style="<?= !$is_locked ? 'background-color: rgba(255,255,255,0.9);' : '' ?>" onclick="return confirm('<?= $is_locked ? 'Buka kunci pengisian ekskul ini?' : 'Kunci ekskul ini agar pembina/ketua tidak dapat menambah/mengedit data lagi?' ?>')">
                <i class="bi <?= $is_locked ? 'bi-lock-fill' : 'bi-unlock-fill' ?> me-2"></i> <?= $is_locked ? 'Buka Kunci' : 'Kunci Pengisian' ?>
            </a>
        <?php endif; ?>
    </div>
</div>
<?php $actions = ob_get_clean(); ?>
<?php 
// Fallback images
$default_header = base_url('assets/bg_sasti_navy.png');
$default_logo = base_url('assets/logo_patas.png');

$bg_header = !empty($ekskul->foto_header) ? base_url('assets/img/ekskul/' . $ekskul->foto_header) : $default_header;
$img_logo = !empty($ekskul->logo) ? base_url('assets/img/ekskul/' . $ekskul->logo) : $default_logo;
?>
<div class="ekskul-hero-header" style="background-image: linear-gradient(to right, rgba(15, 23, 42, 0.9), rgba(15, 23, 42, 0.6)), url('<?= $bg_header ?>');">
    <div class="container-fluid h-100 d-flex flex-column justify-content-end p-4">
        <div class="d-flex align-items-end flex-wrap gap-4">
            <div class="ekskul-logo-wrapper">
                <img src="<?= $img_logo ?>" alt="Logo <?= htmlspecialchars($ekskul->ekskul_nama) ?>" class="ekskul-logo-img">
            </div>
            <div class="ekskul-title-area text-white pb-2 flex-grow-1">
                <h1 class="fw-bold mb-2 display-6"><?= htmlspecialchars($ekskul->ekskul_nama) ?> <i class="bi bi-patch-check-fill text-primary ms-2 fs-4"></i></h1>
                <p class="mb-0 fs-6 text-light opacity-75" style="max-width: 600px;"><?= htmlspecialchars($ekskul->ekskul_deskripsi ?: 'Kembangkan bakat dan minat melalui ekstrakurikuler.') ?></p>
            </div>
            <div class="ms-auto pb-2">
                 <?= $actions ?>
            </div>
        </div>
    </div>
</div>
    <div class="row g-4">
        <!-- Left Column: Informasi Ekskul (More Informative Panel) -->
        <div class="col-lg-4">
            <div class="card p-card">
                <div class="p-card-header">
                    <i class="bi bi-info-circle-fill me-2 text-primary"></i> Detail Kegiatan
                </div>
                <div class="card-body p-4">
                    <!-- Summary Mini Cards -->
                    <div class="row g-2 mb-4">
                        <div class="col-6">
                            <div class="bg-light rounded-4 p-3 text-center border h-100 d-flex flex-column justify-content-center">
                                <h3 class="fw-bold text-primary mb-0"><?= count($anggota) ?></h3>
                                <small class="text-muted text-uppercase" style="font-size: 0.65rem; font-weight: 700;">Anggota</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-light rounded-4 p-3 text-center border h-100 d-flex flex-column justify-content-center">
                                <h3 class="fw-bold text-success mb-0"><?= count($prestasi) ?></h3>
                                <small class="text-muted text-uppercase" style="font-size: 0.65rem; font-weight: 700;">Prestasi</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="bg-light rounded-4 p-2 text-center border h-100 d-flex flex-column justify-content-center">
                                <h4 class="fw-bold text-info mb-0"><?= count($proker) ?></h4>
                                <small class="text-muted text-uppercase" style="font-size: 0.6rem; font-weight: 700;">Proker</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="bg-light rounded-4 p-2 text-center border h-100 d-flex flex-column justify-content-center">
                                <h4 class="fw-bold text-warning mb-0"><?= count($anggaran) ?></h4>
                                <small class="text-muted text-uppercase" style="font-size: 0.6rem; font-weight: 700;">RAB</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="bg-light rounded-4 p-2 text-center border h-100 d-flex flex-column justify-content-center">
                                <h4 class="fw-bold text-danger mb-0"><?= count($lpj) ?></h4>
                                <small class="text-muted text-uppercase" style="font-size: 0.6rem; font-weight: 700;">LPJ</small>
                            </div>
                        </div>
                    </div>

                    <!-- Schedule -->
                    <div class="info-item">
                        <div class="info-icon" style="color: #4f46e5; background: rgba(79, 70, 229, 0.1);">
                            <i class="bi bi-calendar-event"></i>
                        </div>
                        <div class="info-content">
                            <small>Jadwal Latihan</small>
                            <span><?= htmlspecialchars($ekskul->ekskul_jadwal ?: 'Belum ditentukan') ?></span>
                        </div>
                    </div>

                    <!-- Pembina Utama -->
                    <div class="info-item">
                        <div class="info-icon" style="color: #10b981; background: rgba(16, 185, 129, 0.1);">
                            <i class="bi bi-person-check-fill"></i>
                        </div>
                        <div class="info-content">
                            <small>Pembina Utama</small>
                            <span><?= htmlspecialchars($ekskul->guru_namalengkap ?: '-') ?></span>
                        </div>
                    </div>

                    <!-- Pembina Pendamping -->
                    <div class="info-item">
                        <div class="info-icon" style="color: #64748b; background: #f1f5f9;">
                            <i class="bi bi-person"></i>
                        </div>
                        <div class="info-content">
                            <small>Pembina Pendamping</small>
                            <span><?= htmlspecialchars($pembina_2_nama) ?></span>
                        </div>
                    </div>

                    <!-- Pelatih -->
                    <div class="info-item">
                        <div class="info-icon" style="color: #f59e0b; background: rgba(245, 158, 11, 0.1);">
                            <i class="bi bi-person-badge-fill"></i>
                        </div>
                        <div class="info-content">
                            <small>Pelatih (Coach)</small>
                            <span><?= htmlspecialchars($ekskul->nama_pelatih ?: 'Guru Internal / Mandiri') ?></span>
                        </div>
                    </div>

                    <!-- Dokumen SK -->
                    <div class="info-item">
                        <div class="info-icon" style="color: #e11d48; background: rgba(225, 29, 72, 0.1);">
                            <i class="bi bi-file-earmark-pdf-fill"></i>
                        </div>
                        <div class="info-content">
                            <small>SK Ekskul (Aktif <?= date('Y') ?>)</small>
                            <?php if(!empty($ekskul->sk_ekskul)): ?>
                                <a href="<?= base_url('assets/img/ekskul/' . $ekskul->sk_ekskul) ?>" target="_blank" class="btn btn-sm btn-outline-danger py-0 px-2 mt-1" style="font-size: 0.75rem;"><i class="bi bi-download me-1"></i> Download SK</a>
                            <?php else: ?>
                                <span class="text-muted fst-italic" style="font-size: 0.8rem;">Belum ada SK</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Dokumen Proker -->
                    <div class="info-item">
                        <div class="info-icon" style="color: #0284c7; background: rgba(2, 132, 199, 0.1);">
                            <i class="bi bi-file-earmark-text-fill"></i>
                        </div>
                        <div class="info-content">
                            <small>Proker PDF (Aktif <?= date('Y') ?>)</small>
                            <?php if(!empty($ekskul->proker_pdf)): ?>
                                <a href="<?= base_url('assets/img/ekskul/' . $ekskul->proker_pdf) ?>" target="_blank" class="btn btn-sm btn-outline-primary py-0 px-2 mt-1" style="font-size: 0.75rem;"><i class="bi bi-download me-1"></i> Download Proker</a>
                            <?php else: ?>
                                <span class="text-muted fst-italic" style="font-size: 0.8rem;">Belum ada Proker PDF</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Deskripsi Lengkap -->
                    <div>
                        <small class="text-muted d-block text-uppercase fw-bold mb-1" style="font-size: 0.7rem;">Program Kerja / Detail</small>
                        <p class="text-muted small mb-0" style="line-height: 1.5;">
                            <?= nl2br(htmlspecialchars($ekskul->deskripsi ?: 'Tidak ada program kerja tertulis.')) ?>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Struktur Organisasi Card -->
            <div class="card p-card mt-4">
                <div class="p-card-header d-flex justify-content-between align-items-center">
                    <div><i class="bi bi-diagram-3-fill me-2 text-primary"></i> Struktur Organisasi</div>
                    <?php if ($is_admin_or_guru): ?>
                        <button class="btn btn-sm btn-outline-primary rounded-pill py-1 px-3" data-bs-toggle="modal" data-bs-target="#modalEditPengurus">
                            <i class="bi bi-pencil-fill"></i> Edit
                        </button>
                    <?php endif; ?>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="info-item">
                                <div class="info-icon" style="color: #4f46e5; background: rgba(79, 70, 229, 0.1);">
                                    <i class="bi bi-person-star"></i>
                                </div>
                                <div class="info-content">
                                    <small>Ketua</small>
                                    <span class="fw-bold text-dark d-block text-truncate" style="max-width: 100%;"><?= isset($pengurus->ketua) ? htmlspecialchars($pengurus->ketua->nama) : '<span class="text-muted fw-normal fst-italic">Belum diisi</span>' ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="info-item">
                                <div class="info-icon" style="color: #0ea5e9; background: rgba(14, 165, 233, 0.1);">
                                    <i class="bi bi-person-up"></i>
                                </div>
                                <div class="info-content">
                                    <small>Wakil Ketua</small>
                                    <span class="fw-bold text-dark d-block text-truncate" style="max-width: 100%;"><?= isset($pengurus->wakil) ? htmlspecialchars($pengurus->wakil->nama) : '<span class="text-muted fw-normal fst-italic">Belum diisi</span>' ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="info-item">
                                <div class="info-icon" style="color: #10b981; background: rgba(16, 185, 129, 0.1);">
                                    <i class="bi bi-journal-text"></i>
                                </div>
                                <div class="info-content">
                                    <small>Sekretaris</small>
                                    <span class="fw-bold text-dark d-block text-truncate" style="max-width: 100%;"><?= isset($pengurus->sekretaris) ? htmlspecialchars($pengurus->sekretaris->nama) : '<span class="text-muted fw-normal fst-italic">Belum diisi</span>' ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="info-item">
                                <div class="info-icon" style="color: #f59e0b; background: rgba(245, 158, 11, 0.1);">
                                    <i class="bi bi-cash-coin"></i>
                                </div>
                                <div class="info-content">
                                    <small>Bendahara</small>
                                    <span class="fw-bold text-dark d-block text-truncate" style="max-width: 100%;"><?= isset($pengurus->bendahara) ? htmlspecialchars($pengurus->bendahara->nama) : '<span class="text-muted fw-normal fst-italic">Belum diisi</span>' ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Tabbed Area (Members and Achievements) -->
        <div class="col-lg-8">
            <div class="card p-card">
                <div class="card-body p-0">
                    <!-- Navigation Tabs -->
                    <ul class="nav nav-tabs nav-tabs-premium px-4 pt-3" id="ekskulTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="anggota-tab" data-bs-toggle="tab" data-bs-target="#anggota" type="button" role="tab" aria-controls="anggota" aria-selected="true">
                                <i class="bi bi-people-fill me-2"></i>Anggota (<?= count($anggota) ?>)
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="proker-tab" data-bs-toggle="tab" data-bs-target="#proker" type="button" role="tab" aria-controls="proker" aria-selected="false">
                                <i class="bi bi-calendar2-check-fill me-2"></i>Program Kerja
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="anggaran-tab" data-bs-toggle="tab" data-bs-target="#anggaran" type="button" role="tab" aria-controls="anggaran" aria-selected="false">
                                <i class="bi bi-wallet2 me-2"></i>Anggaran
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="lpj-tab" data-bs-toggle="tab" data-bs-target="#lpj" type="button" role="tab" aria-controls="lpj" aria-selected="false">
                                <i class="bi bi-file-earmark-check-fill me-2"></i>Pelaporan (LPJ)
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="prestasi-tab" data-bs-toggle="tab" data-bs-target="#prestasi" type="button" role="tab" aria-controls="prestasi" aria-selected="false">
                                <i class="bi bi-award-fill me-2"></i>Prestasi Ekskul (<?= count($prestasi) ?>)
                            </button>
                        </li>
                    </ul>

                    <!-- Tab Contents -->
                    <div class="tab-content p-4" id="ekskulTabsContent">
                        <!-- Tab 1: Daftar Anggota -->
                        <div class="tab-pane fade show active" id="anggota" role="tabpanel" aria-labelledby="anggota-tab">
                            <?php if ($is_admin_or_guru): ?>
                                <div class="d-flex justify-content-end mb-4">
                                    <button type="button" class="btn btn-gradient rounded-pill px-4 py-2 fw-bold" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);" data-bs-toggle="modal" data-bs-target="#modalTambahAnggota">
                                        <i class="bi bi-person-plus-fill me-2"></i> Tambah Anggota
                                    </button>
                                </div>
                            <?php endif; ?>

                            <div class="table-responsive">
                                <table class="table table-hover table-premium mb-0">
                                    <thead>
                                        <tr>
                                            <th class="text-center" style="width: 60px;">#</th>
                                            <th>NIS</th>
                                            <th>Nama Siswa</th>
                                            <th>Kelas</th>
                                            <?php if ($is_admin_or_guru): ?>
                                                <th class="text-center">Aksi</th>
                                            <?php endif; ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($anggota)): ?>
                                            <?php $no = 1; foreach ($anggota as $row): ?>
                                                <tr>
                                                    <td class="text-center align-middle fw-semibold text-muted"><?= $no++ ?></td>
                                                    <td class="align-middle fw-semibold"><?= htmlspecialchars($row->nim) ?></td>
                                                    <td class="align-middle">
                                                        <div class="d-flex align-items-center">
                                                            <img src="<?= base_url('assets/foto_siswa/' . ($row->foto ?? 'default.png')) ?>"
                                                                 alt="Foto <?= htmlspecialchars($row->nama) ?>"
                                                                 class="rounded-circle me-3"
                                                                 width="38"
                                                                 height="38"
                                                                 onerror="this.onerror=null;this.src='<?= base_url('assets/foto_siswa/default.png') ?>';">
                                                            <div class="fw-bold text-dark d-flex align-items-center flex-wrap gap-1">
                                                                <?= htmlspecialchars($row->nama) ?>
                                                                <?php if ($row->nim == $ekskul->ketua_nis): ?>
                                                                    <span class="badge bg-warning text-dark font-monospace" style="font-size: 0.65rem;"><i class="bi bi-star-fill me-1"></i>Ketua</span>
                                                                <?php elseif ($row->nim == $ekskul->wakil_nis): ?>
                                                                    <span class="badge bg-info text-dark font-monospace" style="font-size: 0.65rem;">Wakil</span>
                                                                <?php elseif ($row->nim == $ekskul->sekretaris_nis): ?>
                                                                    <span class="badge bg-success font-monospace" style="font-size: 0.65rem;">Sekretaris</span>
                                                                <?php elseif ($row->nim == $ekskul->bendahara_nis): ?>
                                                                    <span class="badge bg-primary font-monospace" style="font-size: 0.65rem;">Bendahara</span>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="align-middle text-muted"><?= htmlspecialchars($row->rombel_nama) ?></td>
                                                    <?php if ($is_admin_or_guru): ?>
                                                        <td class="text-center align-middle">
                                                            <?php if ($is_siswa && $row->nim == $username && $row->nim == $ekskul->ketua_nis): ?>
                                                                <span class="badge bg-light text-muted border">Ketua (Aktif)</span>
                                                            <?php else: ?>
                                                                <a href="<?= base_url('ekskul/hapus_anggota/' . $ekskul->ekskul_id . '/' . $row->nim) ?>" class="btn btn-sm btn-outline-danger rounded-pill" onclick="return confirm('Yakin ingin mengeluarkan siswa ini dari ekskul?')" title="Keluarkan Anggota">
                                                                <i class="bi bi-person-x-fill"></i> Hapus
                                                            </a>
                                                            <?php endif; ?>
                                                        </td>
                                                    <?php endif; ?>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="<?= $is_admin_or_guru ? '5' : '4' ?>" class="text-center py-5">
                                                    <i class="bi bi-inbox fs-1 d-block mb-3 opacity-25"></i>
                                                    <span class="text-muted">Belum ada anggota terdaftar.</span>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!-- Tab: Program Kerja -->
                        <div class="tab-pane fade" id="proker" role="tabpanel" aria-labelledby="proker-tab">
                            <?php if ($is_admin_or_guru): ?>
                                <div class="d-flex justify-content-end mb-4">
                                    <button type="button" class="btn btn-gradient rounded-pill px-4 py-2 fw-bold" data-bs-toggle="modal" data-bs-target="#modalTambahProker">
                                        <i class="bi bi-plus-circle-fill me-2"></i> Buat Program Kerja
                                    </button>
                                </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($proker)): ?>
                                <div class="table-responsive">
                                    <table class="table table-hover table-premium mb-0">
                                        <thead>
                                            <tr>
                                                <th class="text-center" style="width: 60px;">#</th>
                                                <th>Judul Kegiatan / Proker</th>
                                                <th>Tanggal Pelaksanaan</th>
                                                <th>Status</th>
                                                <?php if ($is_admin_or_guru): ?>
                                                    <th class="text-center">Aksi</th>
                                                <?php endif; ?>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $no = 1; foreach ($proker as $p): ?>
                                                <tr>
                                                    <td class="text-center align-middle fw-semibold text-muted"><?= $no++ ?></td>
                                                    <td class="align-middle">
                                                        <div class="fw-bold text-dark mb-1"><?= htmlspecialchars($p->judul_proker) ?></div>
                                                        <small class="text-muted"><?= nl2br(htmlspecialchars($p->deskripsi ?: 'Tidak ada deskripsi rinci.')) ?></small>
                                                    </td>
                                                    <td class="align-middle fw-semibold text-primary">
                                                        <i class="bi bi-calendar-event me-2"></i>
                                                        <?= $p->tanggal_pelaksanaan ? date('d M Y', strtotime($p->tanggal_pelaksanaan)) : 'Belum ditentukan' ?>
                                                    </td>
                                                    <td class="align-middle">
                                                        <?php 
                                                        $badge_color = 'secondary';
                                                        if ($p->status == 'rencana') $badge_color = 'warning';
                                                        if ($p->status == 'berjalan') $badge_color = 'info';
                                                        if ($p->status == 'selesai') $badge_color = 'success';
                                                        if ($p->status == 'batal') $badge_color = 'danger';
                                                        ?>
                                                        <span class="badge bg-<?= $badge_color ?> rounded-pill px-3 py-2 text-uppercase" style="font-size: 0.7rem;">
                                                            <?= htmlspecialchars($p->status) ?>
                                                        </span>
                                                    </td>
                                                    <?php if ($is_admin_or_guru): ?>
                                                        <td class="text-center align-middle">
                                                            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill me-1" onclick="editProker(<?= $p->id ?>)" title="Edit Proker">
                                                                <i class="bi bi-pencil-square"></i>
                                                            </button>
                                                            <a href="<?= base_url('ekskul/hapus_proker/' . $ekskul->ekskul_id . '/' . $p->id) ?>" class="btn btn-sm btn-outline-danger rounded-pill" onclick="return confirm('Yakin ingin menghapus program kerja ini?')" title="Hapus Proker">
                                                                <i class="bi bi-trash"></i>
                                                            </a>
                                                        </td>
                                                    <?php endif; ?>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="empty-state">
                                    <div class="empty-state-icon">
                                        <i class="bi bi-rocket-takeoff-fill"></i>
                                    </div>
                                    <h4 class="fw-bold text-dark mb-2">Belum ada Program Kerja</h4>
                                    <p class="text-muted mx-auto" style="max-width: 400px;">Susun jadwal kegiatan, target pencapaian, dan proker ekskul di sini agar terpantau dengan baik.</p>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Tab: Anggaran -->
                        <div class="tab-pane fade" id="anggaran" role="tabpanel" aria-labelledby="anggaran-tab">
                            <?php if ($is_admin_or_guru): ?>
                                <div class="d-flex justify-content-end mb-4">
                                    <button type="button" class="btn btn-gradient rounded-pill px-4 py-2 fw-bold" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);" data-bs-toggle="modal" data-bs-target="#modalTambahAnggaran">
                                        <i class="bi bi-cash-stack me-2"></i> Ajukan Anggaran (RAB)
                                    </button>
                                </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($anggaran)): ?>
                                <div class="table-responsive">
                                    <table class="table table-hover table-premium mb-0">
                                        <thead>
                                            <tr>
                                                <th class="text-center" style="width: 60px;">#</th>
                                                <th>Program Kerja / Kegiatan</th>
                                                <th>Total RAB (Rp)</th>
                                                <th>Tanggal Pengajuan</th>
                                                <th>Status</th>
                                                <?php if ($is_admin_or_guru): ?>
                                                    <th class="text-center">Aksi</th>
                                                <?php endif; ?>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $no = 1; foreach ($anggaran as $a): ?>
                                                <tr>
                                                    <td class="text-center align-middle fw-semibold text-muted"><?= $no++ ?></td>
                                                    <td class="align-middle">
                                                        <div class="fw-bold text-dark mb-1"><?= htmlspecialchars($a->judul_proker ?: 'Proker Dihapus') ?></div>
                                                        <small class="text-muted"><?= nl2br(htmlspecialchars($a->keterangan ?: 'Tidak ada keterangan tambahan.')) ?></small>
                                                    </td>
                                                    <td class="align-middle fw-bold text-success">
                                                        Rp <?= number_format($a->total_anggaran, 0, ',', '.') ?>
                                                    </td>
                                                    <td class="align-middle fw-semibold text-primary">
                                                        <?= date('d M Y', strtotime($a->created_at)) ?>
                                                    </td>
                                                    <td class="align-middle">
                                                        <?php 
                                                        $badge_color = 'secondary';
                                                        if ($a->status == 'menunggu') $badge_color = 'warning';
                                                        if ($a->status == 'disetujui') $badge_color = 'success';
                                                        if ($a->status == 'ditolak') $badge_color = 'danger';
                                                        ?>
                                                        <span class="badge bg-<?= $badge_color ?> rounded-pill px-3 py-2 text-uppercase" style="font-size: 0.7rem;">
                                                            <?= htmlspecialchars($a->status) ?>
                                                        </span>
                                                    </td>
                                                    <?php if ($is_admin_or_guru): ?>
                                                        <td class="text-center align-middle">
                                                            <a href="<?= base_url('ekskul/cetak_anggaran/' . $ekskul->ekskul_id . '/' . $a->id) ?>" target="_blank" class="btn btn-sm btn-outline-info rounded-pill me-1" title="Cetak Pengajuan RAB (PDF/Print)">
                                                                <i class="bi bi-printer"></i>
                                                            </a>
                                                            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill me-1" onclick="editAnggaran(<?= $a->id ?>)" title="Edit Anggaran">
                                                                <i class="bi bi-pencil-square"></i>
                                                            </button>
                                                            <a href="<?= base_url('ekskul/hapus_anggaran/' . $ekskul->ekskul_id . '/' . $a->id) ?>" class="btn btn-sm btn-outline-danger rounded-pill" onclick="return confirm('Yakin ingin menghapus pengajuan anggaran ini?')" title="Hapus Anggaran">
                                                                <i class="bi bi-trash"></i>
                                                            </a>
                                                        </td>
                                                    <?php endif; ?>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="empty-state">
                                    <div class="empty-state-icon">
                                        <i class="bi bi-wallet2"></i>
                                    </div>
                                    <h4 class="fw-bold text-dark mb-2">Belum ada Pengajuan Anggaran</h4>
                                    <p class="text-muted mx-auto" style="max-width: 400px;">Gunakan fitur ini untuk mengajukan Rencana Anggaran Biaya (RAB) berdasarkan program kerja yang telah dibuat.</p>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Tab LPJ -->
                        <div class="tab-pane fade" id="lpj" role="tabpanel" aria-labelledby="lpj-tab">
                            <?php if ($is_admin_or_guru): ?>
                                <div class="d-flex justify-content-end mb-4">
                                    <button type="button" class="btn btn-gradient rounded-pill px-4 py-2 fw-bold" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);" data-bs-toggle="modal" data-bs-target="#modalTambahLPJ">
                                        <i class="bi bi-file-earmark-plus me-2"></i> Buat Laporan Kegiatan (LPJ)
                                    </button>
                                </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($lpj)): ?>
                                <div class="table-responsive">
                                    <table class="table table-hover table-premium mb-0">
                                        <thead>
                                            <tr>
                                                <th class="text-center" style="width: 60px;">#</th>
                                                <th>Judul Laporan & Proker</th>
                                                <th>Tanggal</th>
                                                <th>Realisasi (Rp)</th>
                                                <th>Status</th>
                                                <?php if ($is_admin_or_guru): ?>
                                                    <th class="text-center">Aksi</th>
                                                <?php endif; ?>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $no = 1; foreach ($lpj as $l): ?>
                                                <tr>
                                                    <td class="text-center align-middle fw-semibold text-muted"><?= $no++ ?></td>
                                                    <td class="align-middle">
                                                        <div class="fw-bold text-dark mb-1"><?= htmlspecialchars($l->judul_laporan) ?></div>
                                                        <small class="text-muted"><i class="bi bi-calendar2-check text-primary me-1"></i><?= htmlspecialchars($l->judul_proker ?: 'Proker Tidak Ditemukan') ?></small>
                                                    </td>
                                                    <td class="align-middle fw-semibold text-primary">
                                                        <?= date('d M Y', strtotime($l->tanggal_laporan)) ?>
                                                    </td>
                                                    <td class="align-middle fw-bold text-success">
                                                        Rp <?= number_format($l->realisasi_anggaran, 0, ',', '.') ?>
                                                    </td>
                                                    <td class="align-middle">
                                                        <?php 
                                                        $badge_color = 'secondary';
                                                        if ($l->status == 'menunggu') $badge_color = 'warning';
                                                        if ($l->status == 'diterima') $badge_color = 'success';
                                                        if ($l->status == 'revisi') $badge_color = 'danger';
                                                        ?>
                                                        <span class="badge bg-<?= $badge_color ?> rounded-pill px-3 py-2 text-uppercase mb-2 d-inline-block" style="font-size: 0.7rem;">
                                                            <?= htmlspecialchars($l->status) ?>
                                                        </span>
                                                        <?php 
                                                        $bukti_files = [];
                                                        if (!empty($l->foto_kegiatan)) {
                                                            $decoded = json_decode($l->foto_kegiatan, true);
                                                            if (is_array($decoded)) {
                                                                $bukti_files = array_values(array_filter($decoded));
                                                            } elseif (strpos($l->foto_kegiatan, ',') !== false) {
                                                                $bukti_files = array_values(array_filter(array_map('trim', explode(',', $l->foto_kegiatan))));
                                                            } else {
                                                                $bukti_files = [trim($l->foto_kegiatan)];
                                                            }
                                                        }
                                                        ?>
                                                        <?php if (!empty($bukti_files)): ?>
                                                            <div class="d-flex align-items-center gap-1 flex-wrap mt-1">
                                                                <?php foreach ($bukti_files as $idx => $bf): 
                                                                    $ext = strtolower(pathinfo($bf, PATHINFO_EXTENSION));
                                                                    $is_pdf = ($ext === 'pdf');
                                                                ?>
                                                                    <?php if ($is_pdf): ?>
                                                                        <a href="<?= base_url('assets/img/ekskul/' . $bf) ?>" target="_blank" class="badge bg-danger text-decoration-none rounded-pill px-2.5 py-1.5 shadow-xs" title="Buka Dokumen PDF <?= $idx + 1 ?>">
                                                                            <i class="bi bi-file-earmark-pdf me-1"></i>PDF
                                                                        </a>
                                                                    <?php else: ?>
                                                                        <a href="<?= base_url('assets/img/ekskul/' . $bf) ?>" target="_blank" class="d-inline-block rounded-2 border overflow-hidden shadow-xs" title="Foto <?= $idx + 1 ?> (Klik untuk melihat)" style="width: 32px; height: 32px;">
                                                                            <img src="<?= base_url('assets/img/ekskul/' . $bf) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                                                        </a>
                                                                    <?php endif; ?>
                                                                <?php endforeach; ?>
                                                            </div>
                                                            <small class="text-muted d-block mt-1" style="font-size: 0.68rem;">
                                                                <i class="bi bi-paperclip me-0.5"></i><?= count($bukti_files) ?> Berkas
                                                            </small>
                                                        <?php endif; ?>
                                                    </td>
                                                    <?php if ($is_admin_or_guru): ?>
                                                        <td class="text-center align-middle">
                                                            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill me-1" onclick="editLPJ(<?= $l->id ?>)" title="Edit LPJ">
                                                                <i class="bi bi-pencil-square"></i>
                                                            </button>
                                                            <a href="<?= base_url('ekskul/hapus_lpj/' . $ekskul->ekskul_id . '/' . $l->id) ?>" class="btn btn-sm btn-outline-danger rounded-pill" onclick="return confirm('Yakin ingin menghapus laporan ini?')" title="Hapus LPJ">
                                                                <i class="bi bi-trash"></i>
                                                            </a>
                                                        </td>
                                                    <?php endif; ?>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="empty-state">
                                    <div class="empty-state-icon">
                                        <i class="bi bi-file-earmark-check"></i>
                                    </div>
                                    <h4 class="fw-bold text-dark mb-2">Belum ada Laporan (LPJ)</h4>
                                    <p class="text-muted mx-auto" style="max-width: 400px;">Unggah laporan pertanggungjawaban kegiatan, dokumentasi, dan realisasi anggaran di sini.</p>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Tab 4: Prestasi Ekskul -->
                        <div class="tab-pane fade" id="prestasi" role="tabpanel" aria-labelledby="prestasi-tab">
                            <!-- Action Header for authorized users -->
                            <?php if ($is_admin_or_guru): ?>
                                <div class="d-flex justify-content-end mb-4">
                                    <button type="button" class="btn btn-premium btn-premium-primary" data-bs-toggle="modal" data-bs-target="#modalTambahPrestasi">
                                        <i class="bi bi-plus-circle-fill"></i> Tambah Prestasi
                                    </button>
                                </div>
                            <?php endif; ?>

                            <!-- Achievements Timeline -->
                            <?php if (!empty($prestasi)): ?>
                                <div class="timeline-premium">
                                    <?php foreach ($prestasi as $p): ?>
                                        <div class="timeline-item">
                                            <div class="p-card border shadow-sm p-4 mb-0">
                                                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                                                    <h5 class="fw-bold text-dark mb-0"><?= htmlspecialchars($p->prestasi_nama) ?></h5>
                                                    <div class="d-flex gap-2">
                                                        <span class="badge-tahun"><i class="bi bi-calendar-check me-1"></i><?= htmlspecialchars($p->tahun) ?></span>
                                                        <span class="badge-tingkat"><i class="bi bi-globe me-1"></i><?= htmlspecialchars($p->tingkat) ?></span>
                                                    </div>
                                                </div>
                                                <p class="text-muted small mb-0"><?= nl2br(htmlspecialchars($p->deskripsi ?: 'Tidak ada deskripsi pencapaian.')) ?></p>

                                                <!-- Delete button -->
                                                <?php if ($is_admin_or_guru): ?>
                                                    <div class="d-flex justify-content-end mt-3">
                                                        <a href="<?= base_url('ekskul/hapus_prestasi/' . $p->id) ?>" 
                                                           class="btn btn-sm btn-outline-danger border-0 rounded-pill px-3"
                                                           onclick="return confirm('Apakah Anda yakin ingin menghapus prestasi ini?');">
                                                            <i class="bi bi-trash3-fill me-1"></i> Hapus
                                                        </a>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="empty-state">
                                    <div class="empty-state-icon">
                                        <i class="bi bi-award-fill"></i>
                                    </div>
                                    <h4 class="fw-bold text-dark mb-2">Belum ada Prestasi</h4>
                                    <p class="text-muted mx-auto" style="max-width: 400px;">Tambahkan riwayat kejuaraan dan pencapaian ekskul di sini untuk membangun portofolio ekskul yang membanggakan.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Prestasi -->
<?php if ($is_admin_or_guru): ?>
    <div class="modal fade" id="modalTambahPrestasi" tabindex="-1" aria-labelledby="modalTambahPrestasiLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
                <div class="modal-header bg-primary text-white border-0 p-4">
                    <h5 class="modal-title fw-bold" id="modalTambahPrestasiLabel"><i class="bi bi-trophy me-2"></i>Tambah Prestasi Ekskul</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="<?= base_url('ekskul/tambah_prestasi/' . $ekskul->ekskul_id) ?>" method="POST" class="needs-validation" novalidate>
                    <div class="modal-body p-4">
                        <!-- Nama Prestasi -->
                        <div class="mb-3">
                            <label for="prestasi_nama" class="form-label">Nama Prestasi / Juara <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="prestasi_nama" name="prestasi_nama" placeholder="Cth: Juara 1 Kejuaraan Paskibra Jawa Barat" required>
                        </div>

                        <div class="row g-3 mb-3">
                            <!-- Tahun -->
                            <div class="col-6">
                                <label for="tahun" class="form-label">Tahun <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="tahun" name="tahun" min="2000" max="<?= date('Y') ?>" value="<?= date('Y') ?>" required>
                            </div>
                            <!-- Tingkat -->
                            <div class="col-6">
                                <label for="tingkat" class="form-label">Tingkat <span class="text-danger">*</span></label>
                                <select class="form-select" id="tingkat" name="tingkat" required>
                                    <option value="" disabled selected>Pilih Tingkat</option>
                                    <option value="Sekolah">Sekolah</option>
                                    <option value="Kecamatan">Kecamatan</option>
                                    <option value="Kabupaten/Kota">Kabupaten / Kota</option>
                                    <option value="Provinsi">Provinsi</option>
                                    <option value="Nasional">Nasional</option>
                                    <option value="Internasional">Internasional</option>
                                </select>
                            </div>
                        </div>

                        <!-- Deskripsi -->
                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Keterangan / Deskripsi</label>
                            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" placeholder="Masukkan detail perolehan prestasi (cth: diselenggarakan oleh Kemenpora)"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-0 p-4">
                        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan Prestasi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Modal Tambah Program Kerja -->
<?php if ($is_admin_or_guru): ?>
    <div class="modal fade" id="modalTambahProker" tabindex="-1" aria-labelledby="modalTambahProkerLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
                <div class="modal-header bg-primary text-white border-0 p-4">
                    <h5 class="modal-title fw-bold" id="modalTambahProkerLabel"><i class="bi bi-calendar-plus me-2"></i>Buat Program Kerja</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="<?= base_url('ekskul/tambah_proker') ?>" method="POST" class="needs-validation" novalidate>
                    <input type="hidden" name="ekskul_id" value="<?= $ekskul->ekskul_id ?>">
                    <div class="modal-body p-4">
                        <!-- Judul Proker -->
                        <div class="mb-3">
                            <label for="judul_proker" class="form-label">Judul Kegiatan / Proker <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="judul_proker" name="judul_proker" placeholder="Cth: Latihan Dasar Kepemimpinan" required>
                        </div>

                        <!-- Tanggal Pelaksanaan -->
                        <div class="mb-3">
                            <label for="tanggal_pelaksanaan" class="form-label">Rencana Tanggal Pelaksanaan</label>
                            <input type="date" class="form-control" id="tanggal_pelaksanaan" name="tanggal_pelaksanaan">
                            <small class="text-muted">Kosongkan jika belum ditentukan.</small>
                        </div>

                        <!-- Deskripsi -->
                        <div class="mb-3">
                            <label for="deskripsi_proker" class="form-label">Deskripsi & Target Pencapaian</label>
                            <textarea class="form-control" id="deskripsi_proker" name="deskripsi" rows="3" placeholder="Masukkan detail kegiatan, tempat, target anggota, dll..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-0 p-4">
                        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan Proker</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Modal Edit Program Kerja -->
<?php if ($is_admin_or_guru): ?>
    <div class="modal fade" id="modalEditProker" tabindex="-1" aria-labelledby="modalEditProkerLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
                <div class="modal-header bg-primary text-white border-0 p-4">
                    <h5 class="modal-title fw-bold" id="modalEditProkerLabel"><i class="bi bi-pencil-square me-2"></i>Edit Program Kerja</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="<?= base_url('ekskul/edit_proker') ?>" method="POST" class="needs-validation" novalidate>
                    <input type="hidden" name="ekskul_id" value="<?= $ekskul->ekskul_id ?>">
                    <input type="hidden" name="proker_id" id="edit_proker_id_field">
                    <div class="modal-body p-4">
                        <!-- Judul Proker -->
                        <div class="mb-3">
                            <label for="edit_judul_proker" class="form-label">Judul Kegiatan / Proker <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit_judul_proker" name="judul_proker" required>
                        </div>

                        <!-- Tanggal Pelaksanaan -->
                        <div class="mb-3">
                            <label for="edit_tanggal_pelaksanaan" class="form-label">Rencana Tanggal Pelaksanaan</label>
                            <input type="date" class="form-control" id="edit_tanggal_pelaksanaan" name="tanggal_pelaksanaan">
                            <small class="text-muted">Kosongkan jika belum ditentukan.</small>
                        </div>

                        <!-- Deskripsi -->
                        <div class="mb-3">
                            <label for="edit_deskripsi_proker" class="form-label">Deskripsi & Target Pencapaian</label>
                            <textarea class="form-control" id="edit_deskripsi_proker" name="deskripsi" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-0 p-4">
                        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Modal Tambah Anggaran -->
<?php if ($is_admin_or_guru): ?>
    <div class="modal fade" id="modalTambahAnggaran" tabindex="-1" aria-labelledby="modalTambahAnggaranLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
                <div class="modal-header text-white border-0 p-4" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                    <h5 class="modal-title fw-bold" id="modalTambahAnggaranLabel"><i class="bi bi-cash-coin me-2"></i>Pengajuan Anggaran (Format ARKAS)</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="<?= base_url('ekskul/tambah_anggaran') ?>" method="POST" class="needs-validation" novalidate>
                    <input type="hidden" name="ekskul_id" value="<?= $ekskul->ekskul_id ?>">
                    <div class="modal-body p-4 bg-light">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="card border-0 shadow-sm rounded-4 mb-3">
                                    <div class="card-body">
                                        <h6 class="fw-bold mb-3">Informasi Utama</h6>
                                        <!-- Pilih Proker -->
                                        <div class="mb-3">
                                            <label for="proker_id" class="form-label text-muted small fw-bold">Terkait Program Kerja <span class="text-danger">*</span></label>
                                            <?php if (empty($proker)): ?>
                                                <div class="alert alert-warning small py-2 px-3">Belum ada Program Kerja.</div>
                                                <select class="form-select bg-light" id="proker_id" name="proker_id" required disabled>
                                                    <option value="" disabled selected>-- Belum ada proker --</option>
                                                </select>
                                            <?php else: ?>
                                                <select class="form-select bg-light" id="proker_id" name="proker_id" required>
                                                    <option value="" disabled selected>-- Pilih Program Kerja --</option>
                                                    <?php foreach ($proker as $p): ?>
                                                        <option value="<?= $p->id ?>"><?= htmlspecialchars($p->judul_proker) ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            <?php endif; ?>
                                        </div>
                                        <!-- Deskripsi -->
                                        <div class="mb-0">
                                            <label for="keterangan_anggaran" class="form-label text-muted small fw-bold">Keterangan / Tujuan</label>
                                            <textarea class="form-control bg-light" id="keterangan_anggaran" name="keterangan" rows="3" placeholder="Tujuan pengajuan anggaran..." <?= empty($proker) ? 'disabled' : '' ?>></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="card border-0 shadow-sm rounded-4 mb-3">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h6 class="fw-bold mb-0">Rincian Anggaran (RAB)</h6>
                                            <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3" onclick="tambahBarisAnggaran()" <?= empty($proker) ? 'disabled' : '' ?>>
                                                <i class="bi bi-plus-circle me-1"></i> Tambah Baris
                                            </button>
                                        </div>
                                        <div class="table-responsive">
                                            <table class="table table-bordered mb-0" id="table-rincian-anggaran">
                                                <thead class="bg-light text-muted small">
                                                    <tr>
                                                        <th>Uraian Barang/Jasa</th>
                                                        <th style="width: 100px;">Volume</th>
                                                        <th style="width: 120px;">Satuan</th>
                                                        <th style="width: 150px;">Harga Satuan (Rp)</th>
                                                        <th style="width: 150px;">Total (Rp)</th>
                                                        <th style="width: 50px;"></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td><input type="text" name="uraian[]" class="form-control form-control-sm" required <?= empty($proker) ? 'disabled' : '' ?>></td>
                                                        <td><input type="number" step="0.01" name="volume[]" class="form-control form-control-sm vol-input" onkeyup="hitungTotalAnggaran()" required <?= empty($proker) ? 'disabled' : '' ?>></td>
                                                        <td>
                                                            <select name="satuan[]" class="form-select form-select-sm" required <?= empty($proker) ? 'disabled' : '' ?>>
                                                                <option value="" disabled selected>Pilih</option>
                                                                <option value="Orang">Orang</option>
                                                                <option value="OH">OH (Orang/Hari)</option>
                                                                <option value="OJ">OJ (Orang/Jam)</option>
                                                                <option value="Pcs">Pcs</option>
                                                                <option value="Unit">Unit</option>
                                                                <option value="Box">Box</option>
                                                                <option value="Kotak">Kotak</option>
                                                                <option value="Dus">Dus</option>
                                                                <option value="Rim">Rim</option>
                                                                <option value="Lembar">Lembar</option>
                                                                <option value="Meter">Meter</option>
                                                                <option value="Paket">Paket</option>
                                                                <option value="Set">Set</option>
                                                                <option value="Lusin">Lusin</option>
                                                                <option value="Kodi">Kodi</option>
                                                            </select>
                                                        </td>
                                                        <td><input type="text" name="harga_satuan[]" class="form-control form-control-sm hrg-input" onkeyup="formatRupiah(this); hitungTotalAnggaran()" required <?= empty($proker) ? 'disabled' : '' ?>></td>
                                                        <td><input type="text" class="form-control form-control-sm subtotal-input bg-light" readonly></td>
                                                        <td class="text-center"><button type="button" class="btn btn-sm btn-danger px-2 py-0" onclick="hapusBarisAnggaran(this)"><i class="bi bi-x"></i></button></td>
                                                    </tr>
                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <th colspan="4" class="text-end">Total RAB:</th>
                                                        <th colspan="2" class="fs-5 text-success fw-bold">Rp <span id="grand_total_label">0</span></th>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-white border-top p-4">
                        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success rounded-pill px-4" <?= empty($proker) ? 'disabled' : '' ?>><i class="bi bi-send-check me-2"></i> Ajukan Anggaran</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Modal Edit Anggaran -->
<?php if ($is_admin_or_guru): ?>
    <div class="modal fade" id="modalEditAnggaran" tabindex="-1" aria-labelledby="modalEditAnggaranLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
                <div class="modal-header text-white border-0 p-4" style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);">
                    <h5 class="modal-title fw-bold" id="modalEditAnggaranLabel"><i class="bi bi-pencil-square me-2"></i>Edit Anggaran (Format ARKAS)</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="<?= base_url('ekskul/edit_anggaran') ?>" method="POST" class="needs-validation" novalidate>
                    <input type="hidden" name="ekskul_id" value="<?= $ekskul->ekskul_id ?>">
                    <input type="hidden" name="anggaran_id" id="edit_anggaran_id">
                    <div class="modal-body p-4 bg-light">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="card border-0 shadow-sm rounded-4 mb-3">
                                    <div class="card-body">
                                        <h6 class="fw-bold mb-3">Informasi Utama</h6>
                                        <!-- Pilih Proker -->
                                        <div class="mb-3">
                                            <label for="edit_proker_id" class="form-label text-muted small fw-bold">Terkait Program Kerja <span class="text-danger">*</span></label>
                                            <select class="form-select bg-light" id="edit_proker_id" name="proker_id" required>
                                                <option value="" disabled selected>-- Pilih Program Kerja --</option>
                                                <?php foreach ($proker as $p): ?>
                                                    <option value="<?= $p->id ?>"><?= htmlspecialchars($p->judul_proker) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <!-- Deskripsi -->
                                        <div class="mb-0">
                                            <label for="edit_keterangan_anggaran" class="form-label text-muted small fw-bold">Keterangan / Tujuan</label>
                                            <textarea class="form-control bg-light" id="edit_keterangan_anggaran" name="keterangan" rows="3" placeholder="Tujuan pengajuan anggaran..."></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="card border-0 shadow-sm rounded-4 mb-3">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h6 class="fw-bold mb-0">Rincian Anggaran (RAB)</h6>
                                            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick="tambahBarisAnggaranEdit()">
                                                <i class="bi bi-plus-circle me-1"></i> Tambah Baris
                                            </button>
                                        </div>
                                        <div class="table-responsive">
                                            <table class="table table-bordered mb-0" id="edit-table-rincian-anggaran">
                                                <thead class="bg-light text-muted small">
                                                    <tr>
                                                        <th>Uraian Barang/Jasa</th>
                                                        <th style="width: 100px;">Volume</th>
                                                        <th style="width: 120px;">Satuan</th>
                                                        <th style="width: 150px;">Harga Satuan (Rp)</th>
                                                        <th style="width: 150px;">Total (Rp)</th>
                                                        <th style="width: 50px;"></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <!-- Injected via AJAX -->
                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <th colspan="4" class="text-end">Total RAB:</th>
                                                        <th colspan="2" class="fs-5 text-primary fw-bold">Rp <span id="edit_grand_total_label">0</span></th>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-white border-top p-4">
                        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4"><i class="bi bi-save me-2"></i> Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Modal Tambah LPJ -->
<?php if ($is_admin_or_guru): ?>
    <div class="modal fade" id="modalTambahLPJ" tabindex="-1" aria-labelledby="modalTambahLPJLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
                <div class="modal-header text-white border-0 p-4" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
                    <h5 class="modal-title fw-bold" id="modalTambahLPJLabel"><i class="bi bi-file-earmark-plus me-2"></i>Buat Laporan Kegiatan (LPJ)</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="<?= base_url('ekskul/tambah_lpj') ?>" method="POST" class="needs-validation" enctype="multipart/form-data" novalidate>
                    <input type="hidden" name="ekskul_id" value="<?= $ekskul->ekskul_id ?>">
                    <div class="modal-body p-4">
                        <!-- Pilih Proker -->
                        <div class="mb-3">
                            <label for="proker_id_lpj" class="form-label">Terkait Program Kerja <span class="text-danger">*</span></label>
                            <?php if (empty($proker)): ?>
                                <div class="alert alert-warning small">
                                    Belum ada Program Kerja. Silakan buat Program Kerja terlebih dahulu!
                                </div>
                                <select class="form-select" id="proker_id_lpj" name="proker_id" required disabled>
                                    <option value="" disabled selected>-- Belum ada proker --</option>
                                </select>
                            <?php else: ?>
                                <select class="form-select" id="proker_id_lpj" name="proker_id" required>
                                    <option value="" disabled selected>-- Pilih Program Kerja yang Dilaporkan --</option>
                                    <?php foreach ($proker as $p): ?>
                                        <option value="<?= $p->id ?>"><?= htmlspecialchars($p->judul_proker) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            <?php endif; ?>
                        </div>

                        <!-- Judul Laporan -->
                        <div class="mb-3">
                            <label for="judul_laporan" class="form-label">Judul Laporan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="judul_laporan" name="judul_laporan" placeholder="Cth: LPJ Latihan Dasar Kepemimpinan 2026" required <?= empty($proker) ? 'disabled' : '' ?>>
                        </div>

                        <!-- Tanggal Laporan -->
                        <div class="mb-3">
                            <label for="tanggal_laporan" class="form-label">Tanggal Pelaporan <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="tanggal_laporan" name="tanggal_laporan" value="<?= date('Y-m-d') ?>" required <?= empty($proker) ? 'disabled' : '' ?>>
                        </div>
                        
                        <!-- Realisasi Anggaran -->
                        <div class="mb-3">
                            <label for="realisasi_anggaran" class="form-label">Realisasi Anggaran (Rp) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">Rp</span>
                                <input type="text" class="form-control border-start-0 ps-0" id="realisasi_anggaran" name="realisasi_anggaran" placeholder="Cth: 1.450.000" onkeyup="formatRupiah(this)" required <?= empty($proker) ? 'disabled' : '' ?>>
                            </div>
                            <small class="text-muted">Masukkan 0 jika tidak menggunakan anggaran.</small>
                        </div>

                        <!-- Deskripsi Kegiatan -->
                        <div class="mb-3">
                            <label for="deskripsi_kegiatan" class="form-label">Catatan Singkat Kegiatan</label>
                            <textarea class="form-control" id="deskripsi_kegiatan" name="deskripsi_kegiatan" rows="3" placeholder="Bagaimana jalannya kegiatan? Apakah ada kendala?" <?= empty($proker) ? 'disabled' : '' ?>></textarea>
                        </div>

                        <!-- Bukti Kegiatan (Foto / PDF) -->
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="foto_kegiatan" class="form-label fw-bold mb-0">Bukti Kegiatan (Foto Timestamp / PDF) <span class="text-danger">*</span></label>
                                <span class="badge bg-warning bg-opacity-10 text-dark border border-warning rounded-pill px-2 py-0.5" style="font-size: 0.72rem;">
                                    <i class="bi bi-images me-1"></i> Maks. 6 Foto / Berkas
                                </span>
                            </div>
                            <input type="file" class="form-control" id="foto_kegiatan" name="foto_kegiatan[]" accept="image/*,application/pdf" multiple required <?= empty($proker) ? 'disabled' : '' ?> onchange="previewMultiLPJ(this, 'tambah_preview_grid')">
                            <small class="text-muted d-block mt-1">
                                Anda dapat memilih hingga <strong>maksimal 6 foto</strong> (gunakan kamera timestamp) atau dokumen PDF. Maks. 10MB per berkas.
                            </small>
                            <div id="tambah_preview_grid" class="d-flex align-items-center gap-2 flex-wrap mt-2 p-2 bg-light rounded-3 border" style="display:none;"></div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-0 p-4">
                        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); border: none;" <?= empty($proker) ? 'disabled' : '' ?>>Kirim LPJ</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Modal Edit LPJ -->
<?php if ($is_admin_or_guru): ?>
    <div class="modal fade" id="modalEditLPJ" tabindex="-1" aria-labelledby="modalEditLPJLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
                <div class="modal-header text-white border-0 p-4" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
                    <h5 class="modal-title fw-bold" id="modalEditLPJLabel"><i class="bi bi-pencil-square me-2"></i>Edit Laporan Kegiatan (LPJ)</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="<?= base_url('ekskul/edit_lpj') ?>" method="POST" class="needs-validation" enctype="multipart/form-data" novalidate>
                    <input type="hidden" name="ekskul_id" value="<?= $ekskul->ekskul_id ?>">
                    <input type="hidden" name="lpj_id" id="edit_lpj_id_field">
                    <div class="modal-body p-4">
                        <!-- Pilih Proker -->
                        <div class="mb-3">
                            <label for="edit_proker_id_lpj" class="form-label">Terkait Program Kerja <span class="text-danger">*</span></label>
                            <select class="form-select" id="edit_proker_id_lpj" name="proker_id" required>
                                <option value="" disabled selected>-- Pilih Program Kerja yang Dilaporkan --</option>
                                <?php foreach ($proker as $p): ?>
                                    <option value="<?= $p->id ?>"><?= htmlspecialchars($p->judul_proker) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Judul Laporan -->
                        <div class="mb-3">
                            <label for="edit_judul_laporan" class="form-label">Judul Laporan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit_judul_laporan" name="judul_laporan" required>
                        </div>

                        <!-- Tanggal Laporan -->
                        <div class="mb-3">
                            <label for="edit_tanggal_laporan" class="form-label">Tanggal Pelaporan <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="edit_tanggal_laporan" name="tanggal_laporan" required>
                        </div>
                        
                        <!-- Realisasi Anggaran -->
                        <div class="mb-3">
                            <label for="edit_realisasi_anggaran" class="form-label">Realisasi Anggaran (Rp) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">Rp</span>
                                <input type="text" class="form-control border-start-0 ps-0" id="edit_realisasi_anggaran" name="realisasi_anggaran" onkeyup="formatRupiah(this)" required>
                            </div>
                            <small class="text-muted">Masukkan 0 jika tidak menggunakan anggaran.</small>
                        </div>

                        <!-- Deskripsi Kegiatan -->
                        <div class="mb-3">
                            <label for="edit_deskripsi_kegiatan" class="form-label">Catatan Singkat Kegiatan</label>
                            <textarea class="form-control" id="edit_deskripsi_kegiatan" name="deskripsi_kegiatan" rows="3"></textarea>
                        </div>

                        <!-- Bukti Kegiatan (Foto / PDF) -->
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="edit_foto_kegiatan" class="form-label fw-bold mb-0">Bukti Kegiatan (Foto Timestamp / PDF)</label>
                                <span class="badge bg-warning bg-opacity-10 text-dark border border-warning rounded-pill px-2 py-0.5" style="font-size: 0.72rem;">
                                    <i class="bi bi-images me-1"></i> Maks. 6 Foto / Berkas
                                </span>
                            </div>
                            <input type="file" class="form-control" id="edit_foto_kegiatan" name="foto_kegiatan[]" accept="image/*,application/pdf" multiple onchange="previewMultiLPJ(this, 'edit_new_preview_grid')">
                            <small class="text-muted d-block mt-1">Biarkan kosong jika tidak ingin mengganti berkas sebelumnya. Jika memilih berkas baru, akan menggantikan berkas lama (Maksimal 6 foto/berkas).</small>
                            
                            <!-- Preview File Baru yang Dipilih -->
                            <div id="edit_new_preview_grid" class="d-flex align-items-center gap-2 flex-wrap mt-2 p-2 bg-light rounded-3 border" style="display:none;"></div>

                            <!-- List File Saat Ini di Database -->
                            <div id="foto_kegiatan_preview_container" class="mt-3 p-3 border rounded-3 bg-light" style="display:none;">
                                <div class="small fw-bold text-secondary mb-2 d-flex align-items-center justify-content-between">
                                    <span><i class="bi bi-paperclip me-1"></i> Bukti Kegiatan Tersimpan Saat Ini:</span>
                                    <span class="badge bg-secondary rounded-pill" id="count_existing_badge">0 Berkas</span>
                                </div>
                                <div id="foto_kegiatan_preview_list" class="d-flex align-items-center gap-2 flex-wrap"></div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-0 p-4">
                        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); border: none;">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Modal Edit Profil Ekskul -->
<?php if ($is_admin_or_guru): ?>
    <div class="modal fade" id="modalEditProfilEkskul" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
                <div class="modal-header text-white border-0 p-4" style="background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%);">
                    <h5 class="modal-title fw-bold"><i class="bi bi-image me-2"></i>Edit Profil & Tampilan Ekskul</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="<?= base_url('ekskul/edit_profil_ekskul') ?>" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="ekskul_id" value="<?= $ekskul->ekskul_id ?>">
                    <div class="modal-body p-4">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-dark">Logo Ekskul</label>
                                <div class="mb-2">
                                    <img src="<?= $img_logo ?>" class="img-thumbnail rounded-4 shadow-sm" style="width: 120px; height: 120px; object-fit: contain;">
                                </div>
                                <input type="file" class="form-control" name="logo" accept="image/png, image/jpeg">
                                <small class="text-muted">Biarkan kosong jika tidak ingin mengubah. Maks. 2MB. Rasio 1:1.</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-dark">Foto Header (Banner)</label>
                                <div class="mb-2">
                                    <img src="<?= $bg_header ?>" class="img-thumbnail rounded-4 shadow-sm" style="width: 100%; height: 120px; object-fit: cover;">
                                </div>
                                <input type="file" class="form-control" name="foto_header" accept="image/png, image/jpeg">
                                <small class="text-muted">Biarkan kosong jika tidak ingin mengubah. Maks. 2MB. Rasio Landscape (16:9).</small>
                            </div>
                            
                            <div class="col-12 mt-4">
                                <label class="form-label fw-bold text-dark">Slogan Singkat</label>
                                <input type="text" class="form-control" name="ekskul_deskripsi" value="<?= htmlspecialchars($ekskul->ekskul_deskripsi) ?>" placeholder="Slogan atau ringkasan ekskul (maks 150 karakter)" maxlength="150">
                            </div>
                            
                            <div class="col-md-6 mt-3">
                                <label class="form-label fw-bold text-dark">Upload SK Ekskul (PDF)</label>
                                <?php if(!empty($ekskul->sk_ekskul)): ?>
                                    <div class="mb-2"><a href="<?= base_url('assets/img/ekskul/' . $ekskul->sk_ekskul) ?>" target="_blank" class="badge bg-danger text-decoration-none"><i class="bi bi-file-pdf"></i> Lihat SK Saat Ini</a></div>
                                <?php endif; ?>
                                <input type="file" class="form-control" name="sk_ekskul" accept="application/pdf">
                                <small class="text-muted">Biarkan kosong jika tidak ingin mengubah. Pastikan SK untuk tahun berjalan.</small>
                            </div>
                            
                            <div class="col-md-6 mt-3">
                                <label class="form-label fw-bold text-dark">Upload Proker (PDF)</label>
                                <?php if(!empty($ekskul->proker_pdf)): ?>
                                    <div class="mb-2"><a href="<?= base_url('assets/img/ekskul/' . $ekskul->proker_pdf) ?>" target="_blank" class="badge bg-primary text-decoration-none"><i class="bi bi-file-pdf"></i> Lihat Proker Saat Ini</a></div>
                                <?php endif; ?>
                                <input type="file" class="form-control" name="proker_pdf" accept="application/pdf">
                                <small class="text-muted">Biarkan kosong jika tidak ingin mengubah. Pastikan Proker untuk tahun berjalan.</small>
                            </div>

                            <div class="col-12 mt-3">
                                <label class="form-label fw-bold text-dark">Deskripsi Lengkap / Visi Misi</label>
                                <textarea class="form-control" name="deskripsi" rows="5" placeholder="Jelaskan secara detail mengenai ekskul ini..."><?= htmlspecialchars($ekskul->deskripsi) ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-0 p-4">
                        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4" style="background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); border: none;">Simpan Profil</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Modal Edit Pengurus -->
<?php if ($is_admin_or_guru): ?>
    <div class="modal fade" id="modalEditPengurus" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                <div class="modal-header text-white border-0 p-4" style="background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%);">
                    <h5 class="modal-title fw-bold"><i class="bi bi-diagram-3-fill me-2"></i>Edit Struktur Organisasi</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="<?= base_url('ekskul/edit_pengurus') ?>" method="POST">
                    <input type="hidden" name="ekskul_id" value="<?= $ekskul->ekskul_id ?>">
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold text-dark">Ketua</label>
                            <select class="form-select select2-pengurus" name="ketua_nis">
                                <option value="">-- Pilih Ketua --</option>
                                <?php foreach ($anggota as $a): ?>
                                    <option value="<?= $a->nim ?>" <?= ($ekskul->ketua_nis == $a->nim) ? 'selected' : '' ?>><?= htmlspecialchars($a->nama ?? '') ?> (<?= htmlspecialchars($a->rombel_nama ?? '') ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold text-dark">Wakil Ketua</label>
                            <select class="form-select select2-pengurus" name="wakil_nis">
                                <option value="">-- Pilih Wakil Ketua --</option>
                                <?php foreach ($anggota as $a): ?>
                                    <option value="<?= $a->nim ?>" <?= ($ekskul->wakil_nis == $a->nim) ? 'selected' : '' ?>><?= htmlspecialchars($a->nama ?? '') ?> (<?= htmlspecialchars($a->rombel_nama ?? '') ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold text-dark">Sekretaris</label>
                            <select class="form-select select2-pengurus" name="sekretaris_nis">
                                <option value="">-- Pilih Sekretaris --</option>
                                <?php foreach ($anggota as $a): ?>
                                    <option value="<?= $a->nim ?>" <?= ($ekskul->sekretaris_nis == $a->nim) ? 'selected' : '' ?>><?= htmlspecialchars($a->nama ?? '') ?> (<?= htmlspecialchars($a->rombel_nama ?? '') ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold text-dark">Bendahara</label>
                            <select class="form-select select2-pengurus" name="bendahara_nis">
                                <option value="">-- Pilih Bendahara --</option>
                                <?php foreach ($anggota as $a): ?>
                                    <option value="<?= $a->nim ?>" <?= ($ekskul->bendahara_nis == $a->nim) ? 'selected' : '' ?>><?= htmlspecialchars($a->nama ?? '') ?> (<?= htmlspecialchars($a->rombel_nama ?? '') ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-0 p-4">
                        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4" style="background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); border: none;">Simpan Pengurus</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Modal Tambah Anggota -->
<?php if ($is_admin_or_guru): ?>
    <div class="modal fade" id="modalTambahAnggota" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                <div class="modal-header text-white border-0 p-4" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                    <h5 class="modal-title fw-bold"><i class="bi bi-person-plus-fill me-2"></i>Tambah Anggota Ekskul</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="<?= base_url('ekskul/tambah_anggota') ?>" method="POST">
                    <input type="hidden" name="ekskul_id" value="<?= $ekskul->ekskul_id ?>">
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold text-dark">Pilih Siswa <span class="text-danger">*</span></label>
                            <select class="form-select select2-siswa" name="nis">
                                <option value="">-- Cari Nama atau NIS Siswa --</option>
                                <?php foreach ($all_siswa as $s): ?>
                                    <option value="<?= $s->nim ?>"><?= htmlspecialchars($s->nama) ?><?php if (!empty($s->rombel_nama)): ?> - <?= htmlspecialchars($s->rombel_nama) ?><?php endif; ?> (NIS: <?= htmlspecialchars($s->nim) ?>)</option>
                                <?php endforeach; ?>
                            </select>
                            <small class="text-muted mt-2 d-block">Ketik nama atau NIS untuk mencari.</small>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-0 p-4">
                        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success rounded-pill px-4" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); border: none;">Tambahkan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>

<script>
    // Format Rupiah Input
    function formatRupiah(obj) {
        var number_string = obj.value.replace(/[^,\d]/g, '').toString(),
        split   = number_string.split(','),
        sisa    = split[0].length % 3,
        rupiah  = split[0].substr(0, sisa),
        ribuan  = split[0].substr(sisa).match(/\d{3}/gi);

        if(ribuan){
            separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }

        rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
        obj.value = rupiah;
    }

    // Dinamis Baris Anggaran
    function formatRupiahJs(angka) {
        var number_string = angka.toString().replace(/[^,\d]/g, ''),
        split   = number_string.split(','),
        sisa    = split[0].length % 3,
        rupiah  = split[0].substr(0, sisa),
        ribuan  = split[0].substr(sisa).match(/\d{3}/gi);
        if(ribuan){
            separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }
        return split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
    }

    function hitungTotalAnggaran() {
        let total = 0;
        let tbody = document.querySelector('#table-rincian-anggaran tbody');
        let rows = tbody.querySelectorAll('tr');
        
        rows.forEach(row => {
            let vol = row.querySelector('.vol-input').value;
            let hrg = row.querySelector('.hrg-input').value;
            
            vol = vol ? parseFloat(vol.replace(',', '.')) : 0;
            hrg = hrg ? parseFloat(hrg.replace(/[^0-9]/g, '')) : 0;
            
            let sub = vol * hrg;
            row.querySelector('.subtotal-input').value = formatRupiahJs(sub);
            total += sub;
        });
        
        document.getElementById('grand_total_label').innerText = formatRupiahJs(total);
    }

    function tambahBarisAnggaran() {
        let tbody = document.querySelector('#table-rincian-anggaran tbody');
        let tr = document.createElement('tr');
        tr.innerHTML = `
            <td><input type="text" name="uraian[]" class="form-control form-control-sm" required></td>
            <td><input type="number" step="0.01" name="volume[]" class="form-control form-control-sm vol-input" onkeyup="hitungTotalAnggaran()" required></td>
            <td>
                <select name="satuan[]" class="form-select form-select-sm" required>
                    <option value="" disabled selected>Pilih</option>
                    <option value="Orang">Orang</option>
                    <option value="OH">OH (Orang/Hari)</option>
                    <option value="OJ">OJ (Orang/Jam)</option>
                    <option value="Pcs">Pcs</option>
                    <option value="Unit">Unit</option>
                    <option value="Box">Box</option>
                    <option value="Kotak">Kotak</option>
                    <option value="Dus">Dus</option>
                    <option value="Rim">Rim</option>
                    <option value="Lembar">Lembar</option>
                    <option value="Meter">Meter</option>
                    <option value="Paket">Paket</option>
                    <option value="Set">Set</option>
                    <option value="Lusin">Lusin</option>
                    <option value="Kodi">Kodi</option>
                </select>
            </td>
            <td><input type="text" name="harga_satuan[]" class="form-control form-control-sm hrg-input" onkeyup="formatRupiah(this); hitungTotalAnggaran()" required></td>
            <td><input type="text" class="form-control form-control-sm subtotal-input bg-light" readonly></td>
            <td class="text-center"><button type="button" class="btn btn-sm btn-danger px-2 py-0" onclick="hapusBarisAnggaran(this)"><i class="bi bi-x"></i></button></td>
        `;
        tbody.appendChild(tr);
    }

    function hapusBarisAnggaran(btn) {
        let tbody = document.querySelector('#table-rincian-anggaran tbody');
        if(tbody.querySelectorAll('tr').length > 1) {
            btn.closest('tr').remove();
            hitungTotalAnggaran();
        } else {
            alert('Minimal harus ada 1 baris rincian anggaran.');
        }
    }

    // Edit Anggaran
    function editAnggaran(id) {
        fetch(`<?= base_url('ekskul/get_anggaran_detail/') ?>${id}`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('edit_anggaran_id').value = data.anggaran.id;
                document.getElementById('edit_proker_id').value = data.anggaran.proker_id;
                document.getElementById('edit_keterangan_anggaran').value = data.anggaran.keterangan;
                
                let tbody = document.querySelector('#edit-table-rincian-anggaran tbody');
                tbody.innerHTML = ''; // clear existing rows
                
                if (data.rincian && data.rincian.length > 0) {
                    data.rincian.forEach(item => {
                        let vol = item.volume.toString().replace('.', ',');
                        let hrg = formatRupiahJs(item.harga_satuan);
                        let sub = formatRupiahJs(item.total);
                        let tr = document.createElement('tr');
                        tr.innerHTML = `
                            <td><input type="text" name="uraian[]" class="form-control form-control-sm" value="${item.uraian}" required></td>
                            <td><input type="number" step="0.01" name="volume[]" class="form-control form-control-sm vol-input-edit" onkeyup="hitungTotalAnggaranEdit()" value="${vol}" required></td>
                            <td>
                                <select name="satuan[]" class="form-select form-select-sm" required>
                                    <option value="" disabled>Pilih</option>
                                    <option value="Orang" ${item.satuan=='Orang'?'selected':''}>Orang</option>
                                    <option value="OH" ${item.satuan=='OH'?'selected':''}>OH (Orang/Hari)</option>
                                    <option value="OJ" ${item.satuan=='OJ'?'selected':''}>OJ (Orang/Jam)</option>
                                    <option value="Pcs" ${item.satuan=='Pcs'?'selected':''}>Pcs</option>
                                    <option value="Unit" ${item.satuan=='Unit'?'selected':''}>Unit</option>
                                    <option value="Box" ${item.satuan=='Box'?'selected':''}>Box</option>
                                    <option value="Kotak" ${item.satuan=='Kotak'?'selected':''}>Kotak</option>
                                    <option value="Dus" ${item.satuan=='Dus'?'selected':''}>Dus</option>
                                    <option value="Rim" ${item.satuan=='Rim'?'selected':''}>Rim</option>
                                    <option value="Lembar" ${item.satuan=='Lembar'?'selected':''}>Lembar</option>
                                    <option value="Meter" ${item.satuan=='Meter'?'selected':''}>Meter</option>
                                    <option value="Paket" ${item.satuan=='Paket'?'selected':''}>Paket</option>
                                    <option value="Set" ${item.satuan=='Set'?'selected':''}>Set</option>
                                    <option value="Lusin" ${item.satuan=='Lusin'?'selected':''}>Lusin</option>
                                    <option value="Kodi" ${item.satuan=='Kodi'?'selected':''}>Kodi</option>
                                </select>
                            </td>
                            <td><input type="text" name="harga_satuan[]" class="form-control form-control-sm hrg-input-edit" onkeyup="formatRupiah(this); hitungTotalAnggaranEdit()" value="${hrg}" required></td>
                            <td><input type="text" class="form-control form-control-sm subtotal-input-edit bg-light" value="${sub}" readonly></td>
                            <td class="text-center"><button type="button" class="btn btn-sm btn-danger px-2 py-0" onclick="hapusBarisAnggaranEdit(this)"><i class="bi bi-x"></i></button></td>
                        `;
                        tbody.appendChild(tr);
                    });
                } else {
                    tambahBarisAnggaranEdit();
                }
                hitungTotalAnggaranEdit();
                
                var modal = new bootstrap.Modal(document.getElementById('modalEditAnggaran'));
                modal.show();
            })
            .catch(error => console.error('Error fetching anggaran detail:', error));
    }

    function hitungTotalAnggaranEdit() {
        let total = 0;
        let tbody = document.querySelector('#edit-table-rincian-anggaran tbody');
        let rows = tbody.querySelectorAll('tr');
        
        rows.forEach(row => {
            let vol = row.querySelector('.vol-input-edit').value;
            let hrg = row.querySelector('.hrg-input-edit').value;
            
            vol = vol ? parseFloat(vol.replace(',', '.')) : 0;
            hrg = hrg ? parseFloat(hrg.replace(/[^0-9]/g, '')) : 0;
            
            let sub = vol * hrg;
            row.querySelector('.subtotal-input-edit').value = formatRupiahJs(sub);
            total += sub;
        });
        
        document.getElementById('edit_grand_total_label').innerText = formatRupiahJs(total);
    }

    function tambahBarisAnggaranEdit() {
        let tbody = document.querySelector('#edit-table-rincian-anggaran tbody');
        let tr = document.createElement('tr');
        tr.innerHTML = `
            <td><input type="text" name="uraian[]" class="form-control form-control-sm" required></td>
            <td><input type="number" step="0.01" name="volume[]" class="form-control form-control-sm vol-input-edit" onkeyup="hitungTotalAnggaranEdit()" required></td>
            <td>
                <select name="satuan[]" class="form-select form-select-sm" required>
                    <option value="" disabled selected>Pilih</option>
                    <option value="Orang">Orang</option>
                    <option value="OH">OH (Orang/Hari)</option>
                    <option value="OJ">OJ (Orang/Jam)</option>
                    <option value="Pcs">Pcs</option>
                    <option value="Unit">Unit</option>
                    <option value="Box">Box</option>
                    <option value="Kotak">Kotak</option>
                    <option value="Dus">Dus</option>
                    <option value="Rim">Rim</option>
                    <option value="Lembar">Lembar</option>
                    <option value="Meter">Meter</option>
                    <option value="Paket">Paket</option>
                    <option value="Set">Set</option>
                    <option value="Lusin">Lusin</option>
                    <option value="Kodi">Kodi</option>
                </select>
            </td>
            <td><input type="text" name="harga_satuan[]" class="form-control form-control-sm hrg-input-edit" onkeyup="formatRupiah(this); hitungTotalAnggaranEdit()" required></td>
            <td><input type="text" class="form-control form-control-sm subtotal-input-edit bg-light" readonly></td>
            <td class="text-center"><button type="button" class="btn btn-sm btn-danger px-2 py-0" onclick="hapusBarisAnggaranEdit(this)"><i class="bi bi-x"></i></button></td>
        `;
        tbody.appendChild(tr);
    }

    function hapusBarisAnggaranEdit(btn) {
        let tbody = document.querySelector('#edit-table-rincian-anggaran tbody');
        if(tbody.querySelectorAll('tr').length > 1) {
            btn.closest('tr').remove();
            hitungTotalAnggaranEdit();
        } else {
            alert('Minimal harus ada 1 baris rincian anggaran.');
        }
    }

    // Edit Proker
    function editProker(id) {
        fetch(`<?= base_url('ekskul/get_proker_detail/') ?>${id}`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('edit_proker_id_field').value = data.proker.id;
                document.getElementById('edit_judul_proker').value = data.proker.judul_proker;
                document.getElementById('edit_tanggal_pelaksanaan').value = data.proker.tanggal_pelaksanaan;
                document.getElementById('edit_deskripsi_proker').value = data.proker.deskripsi;
                
                var modal = new bootstrap.Modal(document.getElementById('modalEditProker'));
                modal.show();
            })
            .catch(error => console.error('Error fetching proker detail:', error));
    }

    // Preview Multiple Foto / PDF LPJ
    function previewMultiLPJ(input, targetGridId) {
        const container = document.getElementById(targetGridId);
        if (!container) return;
        container.innerHTML = '';
        
        if (!input.files || input.files.length === 0) {
            container.style.display = 'none';
            return;
        }

        if (input.files.length > 6) {
            alert('Perhatian: Anda memilih ' + input.files.length + ' berkas. Maksimal yang diizinkan adalah 6 foto / berkas per kegiatan.');
            input.value = '';
            container.style.display = 'none';
            return;
        }

        container.style.display = 'flex';

        for (let i = 0; i < input.files.length; i++) {
            const file = input.files[i];
            const isPdf = file.type === 'application/pdf' || file.name.toLowerCase().endsWith('.pdf');

            const item = document.createElement('div');
            item.className = 'position-relative rounded-2 border overflow-hidden bg-white text-center shadow-xs p-1';
            item.style.width = '64px';
            item.style.height = '64px';

            if (isPdf) {
                item.innerHTML = `
                    <div class="d-flex flex-column align-items-center justify-content-center h-100">
                        <i class="bi bi-file-earmark-pdf-fill text-danger fs-4 mb-0"></i>
                        <span class="text-truncate d-block text-muted" style="font-size:0.58rem; max-width:55px;">PDF</span>
                    </div>
                `;
            } else {
                const img = document.createElement('img');
                img.style.width = '100%';
                img.style.height = '100%';
                img.style.objectFit = 'cover';
                img.className = 'rounded-1';
                const reader = new FileReader();
                reader.onload = function(e) {
                    img.src = e.target.result;
                };
                reader.readAsDataURL(file);
                item.appendChild(img);
            }
            container.appendChild(item);
        }
    }

    // Edit LPJ
    function editLPJ(id) {
        fetch(`<?= base_url('ekskul/get_lpj_detail/') ?>${id}`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('edit_lpj_id_field').value = data.lpj.id;
                document.getElementById('edit_proker_id_lpj').value = data.lpj.proker_id;
                document.getElementById('edit_judul_laporan').value = data.lpj.judul_laporan;
                document.getElementById('edit_tanggal_laporan').value = data.lpj.tanggal_laporan;
                document.getElementById('edit_realisasi_anggaran').value = formatRupiahJs(data.lpj.realisasi_anggaran);
                document.getElementById('edit_deskripsi_kegiatan').value = data.lpj.deskripsi_kegiatan;
                
                // Reset file input & preview baru
                document.getElementById('edit_foto_kegiatan').value = '';
                const newPreview = document.getElementById('edit_new_preview_grid');
                if (newPreview) {
                    newPreview.style.display = 'none';
                    newPreview.innerHTML = '';
                }

                // Parse berkas tersimpan
                let files = [];
                if (data.lpj.foto_kegiatan) {
                    try {
                        const parsed = JSON.parse(data.lpj.foto_kegiatan);
                        if (Array.isArray(parsed)) {
                            files = parsed;
                        } else if (typeof parsed === 'string') {
                            files = [parsed];
                        }
                    } catch (e) {
                        if (data.lpj.foto_kegiatan.includes(',')) {
                            files = data.lpj.foto_kegiatan.split(',').map(s => s.trim());
                        } else {
                            files = [data.lpj.foto_kegiatan.trim()];
                        }
                    }
                }

                const listContainer = document.getElementById('foto_kegiatan_preview_list');
                const boxContainer = document.getElementById('foto_kegiatan_preview_container');
                if (listContainer && boxContainer) {
                    listContainer.innerHTML = '';
                    if (files.length > 0) {
                        document.getElementById('count_existing_badge').innerText = files.length + ' Berkas';
                        files.forEach((f, idx) => {
                            const isPdf = f.toLowerCase().endsWith('.pdf');
                            const url = '<?= base_url('assets/img/ekskul/') ?>' + f;
                            const el = document.createElement('a');
                            el.href = url;
                            el.target = '_blank';
                            el.className = 'd-inline-block rounded-2 border overflow-hidden shadow-xs text-decoration-none bg-white';
                            el.style.width = '60px';
                            el.style.height = '60px';
                            el.title = isPdf ? 'Buka Dokumen PDF' : 'Foto ' + (idx + 1) + ' (Klik untuk melihat)';

                            if (isPdf) {
                                el.innerHTML = `
                                    <div class="d-flex flex-column align-items-center justify-content-center h-100 p-1">
                                        <i class="bi bi-file-earmark-pdf-fill text-danger fs-4 mb-0"></i>
                                        <span class="text-truncate d-block text-dark" style="font-size:0.58rem; max-width:52px;">PDF</span>
                                    </div>
                                `;
                            } else {
                                el.innerHTML = `<img src="${url}" style="width:100%; height:100%; object-fit:cover;">`;
                            }
                            listContainer.appendChild(el);
                        });
                        boxContainer.style.display = 'block';
                    } else {
                        boxContainer.style.display = 'none';
                    }
                }
                
                var modal = new bootstrap.Modal(document.getElementById('modalEditLPJ'));
                modal.show();
            })
            .catch(error => console.error('Error fetching lpj detail:', error));
    }

    // Bootstrap validation trigger
    (function () {
        'use strict'
        var forms = document.querySelectorAll('.needs-validation')
        Array.prototype.slice.call(forms)
            .forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }
                    form.classList.add('was-validated')
                }, false)
            })
    })()

    // Initialize Select2 if available
    if (typeof jQuery !== 'undefined' && typeof jQuery.fn.select2 !== 'undefined') {
        $(document).ready(function() {
            $('.select2-siswa').select2({
                dropdownParent: $('#modalTambahAnggota'),
                placeholder: "-- Cari Nama atau NIS Siswa --",
                allowClear: true,
                width: '100%'
            });
            
            $('.select2-pengurus').select2({
                dropdownParent: $('#modalEditPengurus'),
                allowClear: true,
                width: '100%'
            });
        });
    }
</script>
