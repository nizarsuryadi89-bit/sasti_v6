<style>
    :root {
        --p-primary: #4f46e5;
        --p-success: #10b981;
        --p-danger: #ef4444;
        --p-warning: #f59e0b;
        --p-info: #0ea5e9;
        --p-dark: #1e293b;
        --glass: rgba(255, 255, 255, 0.8);
        --card-shadow: 0 4px 15px -1px rgba(0, 0, 0, 0.08);
    }

    .pengguna-body {
        background: #f8fafc;
        min-height: 100vh;
        padding: 1.5rem;
        font-family: 'Inter', sans-serif;
    }

    .premium-hero {
        background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%);
        border-radius: 24px;
        padding: 2.5rem;
        color: white;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px -5px rgba(79, 70, 229, 0.2);
    }

    .premium-hero::after {
        content: '';
        position: absolute;
        right: -50px;
        bottom: -50px;
        width: 250px;
        height: 250px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
    }

    .p-card {
        background: white;
        border-radius: 20px;
        border: none;
        box-shadow: var(--card-shadow);
        transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
    }

    .p-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px -5px rgba(0, 0, 0, 0.1);
    }

    .stat-pill-siswa {
        display: flex;
        align-items: center;
        padding: 1.5rem;
        gap: 1.25rem;
    }

    .stat-icon-siswa {
        width: 56px;
        height: 56px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        flex-shrink: 0;
    }

    .table-premium {
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid #f1f5f9;
        background: white;
    }

    .table-premium thead th {
        background: #f8fafc;
        color: var(--p-dark);
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.025em;
        padding: 1.25rem 1rem;
        border-bottom: 1px solid #f1f5f9;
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

    .btn-premium-light {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: white;
        backdrop-filter: blur(10px);
    }

    .btn-premium-light:hover {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        transform: translateY(-2px);
    }

    @media (max-width: 768px) {
        .ekskul-body {
            padding: 1rem;
        }

        .premium-hero {
            padding: 1.5rem;
            text-align: center;
        }
    }

    .btn-elegant-member {
        background: rgba(79, 70, 229, 0.08);
        color: #4f46e5 !important;
        border: 1px solid rgba(79, 70, 229, 0.15);
        border-radius: 50px;
        padding: 0.45rem 1.1rem;
        font-weight: 700;
        font-size: 0.82rem;
        transition: all 0.2s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-elegant-member:hover {
        background: #4f46e5;
        color: white !important;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2);
    }

    .btn-action-absen {
        background: rgba(16, 185, 129, 0.08);
        color: #10b981 !important;
        border: 1px solid rgba(16, 185, 129, 0.2);
        border-radius: 50px;
        padding: 0.45rem 1.1rem;
        font-weight: 700;
        font-size: 0.82rem;
        transition: all 0.2s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-action-absen:hover {
        background: #10b981;
        color: white !important;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
    }
    
    .btn-action-detail {
        background: rgba(14, 165, 233, 0.08);
        color: #0ea5e9 !important;
        border: 1px solid rgba(14, 165, 233, 0.2);
        border-radius: 50px;
        padding: 0.45rem 1.1rem;
        font-weight: 700;
        font-size: 0.82rem;
        transition: all 0.2s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-action-detail:hover {
        background: #0ea5e9;
        color: white !important;
        box-shadow: 0 4px 12px rgba(14, 165, 233, 0.2);
    }

    .btn-action-edit {
        background: rgba(245, 158, 11, 0.08);
        color: #f59e0b !important;
        border: 1px solid rgba(245, 158, 11, 0.2);
        border-radius: 12px;
        padding: 0.45rem 0.65rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        text-decoration: none;
    }

    .btn-action-edit:hover {
        background: #f59e0b;
        color: white !important;
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.2);
    }

    .btn-action-delete {
        background: rgba(239, 68, 68, 0.08);
        color: #ef4444 !important;
        border: 1px solid rgba(239, 68, 68, 0.2);
        border-radius: 12px;
        padding: 0.45rem 0.65rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        text-decoration: none;
    }

    .btn-action-delete:hover {
        background: #ef4444;
        color: white !important;
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);
    }

    /* Badge Color Palette & Fallbacks */
    .bg-indigo-subtle { background-color: #e0e7ff !important; }
    .text-indigo { color: #4338ca !important; }
    .border-indigo-subtle { border-color: #c7d2fe !important; }

    .bg-purple-subtle { background-color: #f3e8ff !important; }
    .text-purple { color: #7e22ce !important; }
    .border-purple-subtle { border-color: #e9d5ff !important; }

    .bg-teal-subtle { background-color: #ccfbf1 !important; }
    .text-teal { color: #0f766e !important; }
    .border-teal-subtle { border-color: #99f6e4 !important; }

    .bg-primary-subtle { background-color: #e0e7ff !important; }
    .border-primary-subtle { border-color: #c7d2fe !important; }
    .bg-success-subtle { background-color: #d1fae5 !important; }
    .border-success-subtle { border-color: #a7f3d0 !important; }
    .bg-warning-subtle { background-color: #fef3c7 !important; }
    .border-warning-subtle { border-color: #fde68a !important; }
    .bg-danger-subtle { background-color: #fee2e2 !important; }
    .border-danger-subtle { border-color: #fecaca !important; }
    .bg-info-subtle { background-color: #e0f2fe !important; }
    .border-info-subtle { border-color: #bae6fd !important; }

    /* Logo Box & Avatar */
    .ekskul-logo-box {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        flex-shrink: 0;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .ekskul-logo-box:hover {
        transform: scale(1.08);
        box-shadow: 0 6px 14px rgba(0, 0, 0, 0.1);
    }
    .ekskul-logo-img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 4px;
        background: #ffffff;
    }
    .ekskul-avatar-fallback {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-size: 1.25rem;
        font-weight: 700;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
    }

    /* Pelatih & Guru avatars */
    .pelatih-avatar-badge {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        background: rgba(14, 165, 233, 0.1);
        color: #0284c7;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.95rem;
    }
    .guru-avatar-mini {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        object-fit: cover;
        border: 1.5px solid #cbd5e1;
        background: #f1f5f9;
    }
    .guru-avatar-fallback {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: rgba(79, 70, 229, 0.1);
        color: #4f46e5;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
        font-weight: 700;
        border: 1.5px solid #e0e7ff;
    }

    /* Count Badges (Proker & RAB) */
    .badge-count-interactive {
        display: inline-flex;
        align-items: center;
        padding: 0.35rem 0.75rem;
        border-radius: 50px;
        font-size: 0.78rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .badge-count-interactive:hover {
        transform: translateY(-1px);
        box-shadow: 0 3px 8px rgba(0, 0, 0, 0.08);
    }
    .ekskul-title-link {
        font-size: 0.96rem;
        letter-spacing: -0.01em;
        transition: color 0.15s ease;
    }
    .ekskul-title-link:hover {
        color: var(--p-primary) !important;
    }
</style>

<div class="pengguna-body">
    <!-- Header Section -->
    <?php
    ob_start();
    ?>
    <button type="button" class="btn btn-outline-primary bg-white shadow-sm fw-bold rounded-pill px-3 me-2" data-bs-toggle="modal" data-bs-target="#modalSOP">
        <i class="bi bi-info-circle-fill me-1"></i> Panduan SOP
    </button>
    <?php if ($this->session->userdata('level') == 'administrator'): ?>
        <div class="dropdown d-inline-block me-2">
            <button class="btn btn-outline-danger bg-white shadow-sm fw-bold rounded-pill px-3 dropdown-toggle" type="button" id="lockDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-lock-fill me-1"></i> Pengaturan Kunci
            </button>
            <ul class="dropdown-menu border-0 shadow-lg" aria-labelledby="lockDropdown" style="border-radius: 12px; min-width: 220px;">
                <li><a class="dropdown-item py-2 text-danger fw-semibold" href="<?= base_url('ekskul/set_lock_all/1') ?>" onclick="return confirm('Kunci semua pengisian Ekskul secara massal?')"><i class="bi bi-lock-fill me-2"></i> Kunci Semua Ekskul</a></li>
                <li><a class="dropdown-item py-2 text-success fw-semibold" href="<?= base_url('ekskul/set_lock_all/0') ?>" onclick="return confirm('Buka kunci semua pengisian Ekskul?')"><i class="bi bi-unlock-fill me-2"></i> Buka Semua Kunci</a></li>
            </ul>
        </div>
        <a href="<?= base_url('ekskul/tambah') ?>" class="btn btn-primary shadow-sm fw-bold rounded-pill px-3">
            <i class="bi bi-plus-circle-fill me-1"></i> Tambah Ekskul
        </a>
    <?php endif; ?>
    <?php
    $header_actions = ob_get_clean();

    $this->load->view('components/header', [
        'title' => 'Manajemen Ekskul 🏆',
        'subtitle' => 'Kembangkan bakat dan minat siswa melalui kegiatan ekstrakurikuler.',
        'actions' => $header_actions
    ]);
    ?>

    <?php
    // Hitung statistik
    $total_ekskul = !empty($ekskul) ? count($ekskul) : 0;
    $total_anggota = 0;
    if (!empty($ekskul)) {
        foreach ($ekskul as $row) {
            $total_anggota += (int) $row->jumlah_anggota;
        }
    }
    $rata_anggota = $total_ekskul > 0 ? round($total_anggota / $total_ekskul, 1) : 0;

    // Helper untuk info ekstrakurikuler: logo, icon, kategori, warna
    $get_ekskul_meta = function($row) {
        $nama_upper = strtoupper($row->ekskul_nama ?? '');

        // 1. Logo URL Resolution
        $logo_url = '';
        if (!empty($row->logo)) {
            if (strpos($row->logo, 'http') === 0) {
                $logo_url = $row->logo;
            } elseif (file_exists(FCPATH . 'assets/img/ekskul/' . $row->logo)) {
                $logo_url = base_url('assets/img/ekskul/' . $row->logo);
            } elseif (file_exists(FCPATH . ltrim($row->logo, '/'))) {
                $logo_url = base_url(ltrim($row->logo, '/'));
            } else {
                $logo_url = 'https://siaga.sman4-tsm.sch.id/assets/img/ekskul/' . ltrim($row->logo, '/');
            }
        }

        // 2. Kategori, Icon, Warna & Gradient
        $kategori = 'Ekstrakurikuler';
        $icon = 'bi-compass-fill';
        $badge_class = 'bg-primary-subtle text-primary border border-primary-subtle';
        $gradient = 'linear-gradient(135deg, #4f46e5, #3730a3)';

        if (preg_match('/(BASKET|VOLLEY|VOLI|FUTSAL|SEPAK|TANGKIS|BADMINTON|ATLETIK|CATUR|RENANG|TENIS)/i', $nama_upper)) {
            $kategori = 'Olahraga & Prestasi';
            $icon = 'bi-trophy-fill';
            $badge_class = 'bg-warning-subtle text-warning-emphasis border border-warning-subtle';
            $gradient = 'linear-gradient(135deg, #f59e0b, #d97706)';
        } elseif (preg_match('/(BKC|TAEKWONDO|BOXER|BOXING|SILAT|PERISAI DIRI|KARATE|BELA DIRI)/i', $nama_upper)) {
            $kategori = 'Bela Diri';
            $icon = 'bi-lightning-charge-fill';
            $badge_class = 'bg-danger-subtle text-danger border border-danger-subtle';
            $gradient = 'linear-gradient(135deg, #ef4444, #b91c1c)';
        } elseif (preg_match('/(OSIS|MPK|POLSIS|PASKIBRA|PRAMUKA)/i', $nama_upper)) {
            $kategori = 'Kepemimpinan & Disiplin';
            $icon = 'bi-shield-check';
            $badge_class = 'bg-indigo-subtle text-indigo border border-indigo-subtle';
            $gradient = 'linear-gradient(135deg, #6366f1, #4338ca)';
        } elseif (preg_match('/(TARI|DIKSI|EKSKAL|MUSIK|BAND|PADUAN SUARA|SENI|TEATER|FOTOGRAFI)/i', $nama_upper)) {
            $kategori = 'Seni & Budaya';
            $icon = 'bi-palette-fill';
            $badge_class = 'bg-purple-subtle text-purple border border-purple-subtle';
            $gradient = 'linear-gradient(135deg, #a855f7, #7e22ce)';
        } elseif (preg_match('/(COMPUTER|KOMPUTER|ENGLISH|DEUTSCH|ILMIAH|KIR|ROBOTIK|JURNALISTIK|BAHASA)/i', $nama_upper)) {
            $kategori = 'Akademik & Bahasa';
            $icon = 'bi-translate';
            $badge_class = 'bg-info-subtle text-info-emphasis border border-info-subtle';
            $gradient = 'linear-gradient(135deg, #0ea5e9, #0284c7)';
        } elseif (preg_match('/(IRMA|PIJAR|ROHIS|ISLAM|KEAGAMAAN)/i', $nama_upper)) {
            $kategori = 'Keagamaan & Rohis';
            $icon = 'bi-moon-stars-fill';
            $badge_class = 'bg-success-subtle text-success border border-success-subtle';
            $gradient = 'linear-gradient(135deg, #10b981, #047857)';
        } elseif (preg_match('/(SAPALA|PMR|KSR|PALA|ALAM|KEMANUSIAAN)/i', $nama_upper)) {
            $kategori = 'Kemanusiaan / Alam';
            $icon = 'bi-heart-pulse-fill';
            $badge_class = 'bg-teal-subtle text-teal border border-teal-subtle';
            $gradient = 'linear-gradient(135deg, #14b8a6, #0f766e)';
        }

        // Initials (untuk fallback avatar)
        $words = explode(' ', trim($row->ekskul_nama ?? ''));
        $initials = '';
        foreach ($words as $w) {
            if (!empty($w)) {
                $initials .= strtoupper(mb_substr($w, 0, 1));
            }
            if (strlen($initials) >= 2) break;
        }
        if (empty($initials)) $initials = 'EK';

        return (object)[
            'logo_url' => $logo_url,
            'kategori' => $kategori,
            'icon' => $icon,
            'badge_class' => $badge_class,
            'gradient' => $gradient,
            'initials' => $initials
        ];
    };
    ?>

    <!-- Statistik Ekskul -->
    <div class="row g-3 mb-4">
        <div class="<?= isset($is_admin_view) && $is_admin_view ? 'col-6 col-lg-3' : 'col-6 col-lg-4' ?>">
            <div class="p-card stat-pill-siswa">
                <div class="stat-icon-siswa bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-trophy-fill"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.7rem;">Total
                        Ekskul</small>
                    <span class="fw-bold fs-4"><?= $total_ekskul ?> <span
                            class="fs-6 fw-normal text-muted">Item</span></span>
                </div>
            </div>
        </div>
        <div class="<?= isset($is_admin_view) && $is_admin_view ? 'col-6 col-lg-3' : 'col-6 col-lg-4' ?>">
            <div class="p-card stat-pill-siswa">
                <div class="stat-icon-siswa bg-info bg-opacity-10 text-info">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.7rem;">Total
                        Anggota</small>
                    <span class="fw-bold fs-4"><?= $total_anggota ?> <span
                            class="fs-6 fw-normal text-muted">Siswa</span></span>
                </div>
            </div>
        </div>
        
        <?php if (isset($is_admin_view) && $is_admin_view): ?>
        <div class="col-6 col-lg-3">
            <div class="p-card stat-pill-siswa w-100">
                <div class="stat-icon-siswa bg-success bg-opacity-10 text-success">
                    <i class="bi bi-calendar-check-fill"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.7rem;">Ekskul Ber-Proker</small>
                    <span class="fw-bold fs-4"><?= isset($ekskul_ber_proker) ? $ekskul_ber_proker : 0 ?> <span
                            class="fs-6 fw-normal text-muted">Ekskul</span></span>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="p-card stat-pill-siswa w-100">
                <div class="stat-icon-siswa bg-danger bg-opacity-10 text-danger">
                    <i class="bi bi-cash-stack"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.7rem;">RAB Menunggu</small>
                    <span class="fw-bold fs-4"><?= isset($ajuan_anggaran_menunggu) ? $ajuan_anggaran_menunggu : 0 ?> <span
                            class="fs-6 fw-normal text-muted">Pengajuan</span></span>
                </div>
            </div>
        </div>
        <?php else: ?>
        <div class="col-6 col-lg-4 d-none d-lg-flex">
            <div class="p-card stat-pill-siswa w-100">
                <div class="stat-icon-siswa bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.7rem;">Rata-rata
                        Anggota</small>
                    <span class="fw-bold fs-4"><?= $rata_anggota ?> <span
                            class="fs-6 fw-normal text-muted">Siswa/Ekskul</span></span>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Desktop View -->
    <div class="d-none d-md-block">
        <div class="p-card table-premium shadow-sm mb-4" style="border-top: 4px solid var(--p-primary);">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table id="tabel-ekskul" class="table table-hover align-middle mb-0" style="width:100%">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 55px;">#</th>
                                <th>Nama Ekskul</th>
                                <th>Tim Pelatih</th>
                                <th>Pembina Internal</th>
                                <th class="text-center" style="width: 80px;">Proker</th>
                                <th class="text-center" style="width: 80px;">RAB</th>
                                <th class="text-center" style="width: 130px;">Member</th>
                                <?php if ($this->session->userdata('level') == 'administrator' || $this->session->userdata('level') == 'guru'): ?>
                                    <th class="text-center" style="width: 220px;">Aksi</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($ekskul)): ?>
                                <?php $no = 1;
                                foreach ($ekskul as $row): 
                                    $meta = $get_ekskul_meta($row);

                                    // Resolve Guru Foto
                                    $guru_foto_url = '';
                                    if (!empty($row->guru_foto)) {
                                        if (file_exists(FCPATH . 'assets/foto_guru/' . $row->guru_foto)) {
                                            $guru_foto_url = base_url('assets/foto_guru/' . $row->guru_foto);
                                        } elseif (file_exists(FCPATH . 'uploads/guru/' . $row->guru_foto)) {
                                            $guru_foto_url = base_url('uploads/guru/' . $row->guru_foto);
                                        } else {
                                            $guru_foto_url = 'https://siaga.sman4-tsm.sch.id/assets/foto_guru/' . $row->guru_foto;
                                        }
                                    }
                                ?>
                                    <tr>
                                        <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <!-- Logo Ekskul dengan Smart Fallback -->
                                                <div class="ekskul-logo-box me-3 position-relative">
                                                    <?php if (!empty($meta->logo_url)): ?>
                                                        <img src="<?= $meta->logo_url ?>" 
                                                             alt="<?= htmlspecialchars($row->ekskul_nama) ?>" 
                                                             class="ekskul-logo-img" 
                                                             loading="lazy" 
                                                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                                        <div class="ekskul-avatar-fallback" style="display:none; background: <?= $meta->gradient ?>;">
                                                            <i class="bi <?= $meta->icon ?>"></i>
                                                        </div>
                                                    <?php else: ?>
                                                        <div class="ekskul-avatar-fallback" style="background: <?= $meta->gradient ?>;">
                                                            <i class="bi <?= $meta->icon ?>"></i>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>

                                                <!-- Detail Informasi Ekskul -->
                                                <div class="flex-grow-1 min-w-0">
                                                    <div class="d-flex align-items-center flex-wrap gap-1.5 mb-1">
                                                        <a href="<?= base_url('ekskul/detail/' . $row->ekskul_id) ?>" 
                                                           class="fw-bold text-dark text-decoration-none ekskul-title-link">
                                                            <?= htmlspecialchars($row->ekskul_nama) ?>
                                                        </a>

                                                        <!-- Badge Status -->
                                                        <?php if (isset($row->ekskul_status) && $row->ekskul_status == '0'): ?>
                                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2 py-0.5" style="font-size: 0.68rem;">
                                                                <i class="bi bi-x-circle me-1"></i>Non-Aktif
                                                            </span>
                                                        <?php else: ?>
                                                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-0.5" style="font-size: 0.68rem;">
                                                                <i class="bi bi-check-circle-fill me-1"></i>Aktif
                                                            </span>
                                                        <?php endif; ?>

                                                        <!-- Badge Prestasi -->
                                                        <?php if (!empty($row->jumlah_prestasi) && $row->jumlah_prestasi > 0): ?>
                                                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-2 py-0.5" style="font-size: 0.68rem;" title="<?= $row->jumlah_prestasi ?> Prestasi Tercatat">
                                                                <i class="bi bi-trophy-fill text-warning me-1"></i><?= $row->jumlah_prestasi ?> Prestasi
                                                            </span>
                                                        <?php endif; ?>
                                                    </div>

                                                    <div class="d-flex align-items-center flex-wrap gap-2 text-muted" style="font-size: 0.78rem;">
                                                        <span class="badge <?= $meta->badge_class ?> rounded-pill px-2 py-0.5" style="font-size: 0.68rem;">
                                                            <i class="bi <?= $meta->icon ?> me-1"></i><?= $meta->kategori ?>
                                                        </span>
                                                        <span class="d-inline-flex align-items-center" title="Jadwal Latihan Rutin">
                                                            <i class="bi bi-calendar-event me-1 text-primary"></i>
                                                            <?= htmlspecialchars($row->ekskul_jadwal ?: 'Jadwal belum diset') ?>
                                                        </span>
                                                        <?php if (!empty($row->ekskul_tempat)): ?>
                                                            <span class="d-inline-flex align-items-center text-secondary" title="Lokasi">
                                                                • <i class="bi bi-geo-alt-fill mx-1 text-danger"></i>
                                                                <?= htmlspecialchars($row->ekskul_tempat) ?>
                                                            </span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <?php if (!empty($row->nama_pelatih) && $row->nama_pelatih != '-'): ?>
                                                <div class="d-flex align-items-center">
                                                    <div class="pelatih-avatar-badge me-2 flex-shrink-0" title="Pelatih Eksternal / Coach">
                                                        <i class="bi bi-person-badge-fill"></i>
                                                    </div>
                                                    <div class="min-w-0">
                                                        <div class="fw-semibold text-dark text-truncate mb-0" style="max-width: 160px;" title="<?= htmlspecialchars($row->nama_pelatih) ?>">
                                                            <?= htmlspecialchars($row->nama_pelatih) ?>
                                                        </div>
                                                        <small class="text-muted" style="font-size: 0.72rem;">Coach</small>
                                                    </div>
                                                </div>
                                            <?php else: ?>
                                                <span class="badge bg-light text-muted border border-light-subtle rounded-pill px-2.5 py-1 fw-normal" style="font-size: 0.75rem;">
                                                    <i class="bi bi-person-dash me-1 text-secondary"></i>Belum ada pelatih
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($row->guru_namalengkap) && $row->guru_namalengkap != '-'): ?>
                                                <div class="d-flex align-items-center">
                                                    <div class="me-2 position-relative flex-shrink-0">
                                                        <?php if (!empty($guru_foto_url)): ?>
                                                            <img src="<?= $guru_foto_url ?>" 
                                                                 alt="Pembina" 
                                                                 class="guru-avatar-mini" 
                                                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                                            <div class="guru-avatar-fallback" style="display:none;">
                                                                <i class="bi bi-person-fill"></i>
                                                            </div>
                                                        <?php else: ?>
                                                            <div class="guru-avatar-fallback">
                                                                <i class="bi bi-person-fill"></i>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="min-w-0">
                                                        <div class="fw-semibold text-dark text-truncate mb-0" style="max-width: 180px;" title="<?= htmlspecialchars($row->guru_namalengkap) ?>">
                                                            <?= htmlspecialchars($row->guru_namalengkap) ?>
                                                        </div>
                                                        <small class="text-muted" style="font-size: 0.72rem;">Pembina Internal</small>
                                                    </div>
                                                </div>
                                            <?php else: ?>
                                                <span class="badge bg-light text-muted border border-light-subtle rounded-pill px-2.5 py-1 fw-normal" style="font-size: 0.75rem;">
                                                    <i class="bi bi-person-dash me-1 text-secondary"></i>Belum diset
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center align-middle">
                                            <?php if (!empty($row->jumlah_proker) && $row->jumlah_proker > 0): ?>
                                                <a href="<?= base_url('ekskul/detail/' . $row->ekskul_id . '#proker') ?>" 
                                                   class="badge-count-interactive bg-success-subtle text-success border border-success-subtle" 
                                                   title="Lihat <?= $row->jumlah_proker ?> Program Kerja">
                                                    <i class="bi bi-journal-check me-1"></i><?= $row->jumlah_proker ?>
                                                </a>
                                            <?php else: ?>
                                                <span class="badge-count-interactive bg-light text-muted border border-light-subtle" title="Belum ada program kerja">
                                                    0
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center align-middle">
                                            <?php if (!empty($row->jumlah_rab) && $row->jumlah_rab > 0): ?>
                                                <a href="<?= base_url('ekskul/detail/' . $row->ekskul_id . '#anggaran') ?>" 
                                                   class="badge-count-interactive bg-warning-subtle text-warning-emphasis border border-warning-subtle" 
                                                   title="Lihat <?= $row->jumlah_rab ?> Pengajuan Anggaran / RAB">
                                                    <i class="bi bi-cash-stack me-1 text-warning"></i><?= $row->jumlah_rab ?>
                                                </a>
                                            <?php else: ?>
                                                <span class="badge-count-interactive bg-light text-muted border border-light-subtle" title="Belum ada pengajuan RAB">
                                                    0
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center align-middle">
                                            <a href="<?= base_url('ekskul/detail/' . $row->ekskul_id) ?>"
                                                class="btn-elegant-member shadow-sm"
                                                title="Lihat daftar <?= (int)$row->jumlah_anggota ?> siswa">
                                                <i class="bi bi-people-fill"></i>
                                                <span><strong><?= (int)$row->jumlah_anggota ?></strong> Siswa</span>
                                            </a>
                                        </td>
                                        <?php if ($this->session->userdata('level') == 'administrator' || $this->session->userdata('level') == 'guru'): ?>
                                            <td class="text-center align-middle">
                                                <div class="d-flex gap-1.5 justify-content-center align-items-center">
                                                    <a href="<?= base_url('ekskul/detail/' . $row->ekskul_id) ?>"
                                                        class="btn-action-detail"
                                                        title="Buka Halaman Kelola Ekskul (Anggota, Proker, RAB, Struktur)">
                                                        <i class="bi bi-gear-fill"></i> Kelola
                                                    </a>
                                                    <a href="<?= base_url('ekskul/monitoring_absen/' . $row->ekskul_id) ?>"
                                                        class="btn-action-absen"
                                                        title="Buka Absensi QR & Rekap">
                                                        <i class="bi bi-qr-code-scan"></i> Absen
                                                    </a>
                                                    <?php if ($this->session->userdata('level') == 'administrator'): ?>
                                                        <a href="<?= base_url('ekskul/edit/' . $row->ekskul_id) ?>"
                                                            class="btn-action-edit"
                                                            title="Edit Ekskul">
                                                            <i class="bi bi-pencil-square"></i>
                                                        </a>
                                                        <a href="<?= base_url('ekskul/hapus/' . $row->ekskul_id) ?>"
                                                            class="btn-action-delete"
                                                            title="Hapus Ekskul"
                                                            onclick="return confirm('Apakah Anda yakin ingin menghapus ekskul <?= addslashes(htmlspecialchars($row->ekskul_nama)) ?>?');">
                                                            <i class="bi bi-trash-fill"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        <?php endif; ?>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile View -->
    <div class="d-md-none">
        <div id="card-list-mobile-ekskul">
            <?php if (!empty($ekskul)): ?>
                <?php foreach ($ekskul as $row): 
                    $meta = $get_ekskul_meta($row);

                    // Resolve Guru Foto
                    $guru_foto_url = '';
                    if (!empty($row->guru_foto)) {
                        if (file_exists(FCPATH . 'assets/foto_guru/' . $row->guru_foto)) {
                            $guru_foto_url = base_url('assets/foto_guru/' . $row->guru_foto);
                        } elseif (file_exists(FCPATH . 'uploads/guru/' . $row->guru_foto)) {
                            $guru_foto_url = base_url('uploads/guru/' . $row->guru_foto);
                        } else {
                            $guru_foto_url = 'https://siaga.sman4-tsm.sch.id/assets/foto_guru/' . $row->guru_foto;
                        }
                    }
                ?>
                    <div class="p-card mb-3 border-0 shadow-sm">
                        <div class="card-body p-3.5">
                            <div class="d-flex align-items-center mb-3">
                                <!-- Logo Ekskul -->
                                <div class="ekskul-logo-box me-3 position-relative" style="width: 52px; height: 52px; border-radius: 16px;">
                                    <?php if (!empty($meta->logo_url)): ?>
                                        <img src="<?= $meta->logo_url ?>" 
                                             alt="<?= htmlspecialchars($row->ekskul_nama) ?>" 
                                             class="ekskul-logo-img" 
                                             loading="lazy" 
                                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                        <div class="ekskul-avatar-fallback" style="display:none; background: <?= $meta->gradient ?>;">
                                            <i class="bi <?= $meta->icon ?> fs-4"></i>
                                        </div>
                                    <?php else: ?>
                                        <div class="ekskul-avatar-fallback" style="background: <?= $meta->gradient ?>;">
                                            <i class="bi <?= $meta->icon ?> fs-4"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="flex-grow-1 min-w-0">
                                    <div class="d-flex align-items-center justify-content-between mb-1">
                                        <h6 class="fw-bold mb-0 text-dark text-truncate me-2" style="font-size: 1.02rem;">
                                            <?= htmlspecialchars($row->ekskul_nama) ?>
                                        </h6>
                                        <?php if (isset($row->ekskul_status) && $row->ekskul_status == '0'): ?>
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2 py-0.5" style="font-size: 0.68rem;">
                                                Non-Aktif
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-0.5" style="font-size: 0.68rem;">
                                                Aktif
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="d-flex flex-wrap gap-1">
                                        <span class="badge <?= $meta->badge_class ?> rounded-pill px-2 py-0.5" style="font-size: 0.68rem;">
                                            <i class="bi <?= $meta->icon ?> me-1"></i><?= $meta->kategori ?>
                                        </span>
                                        <?php if ($row->jumlah_prestasi > 0): ?>
                                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-2 py-0.5" style="font-size: 0.68rem;">
                                                <i class="bi bi-award-fill me-1 text-warning"></i><?= $row->jumlah_prestasi ?> Prestasi
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Ringkasan Anggota, Proker & RAB -->
                            <div class="d-flex gap-2 mb-3">
                                <div class="flex-fill bg-light rounded-3 p-2 text-center border border-light-subtle">
                                    <small class="text-muted d-block" style="font-size: 0.7rem;">Anggota</small>
                                    <strong class="text-primary fs-6"><?= (int)$row->jumlah_anggota ?></strong>
                                </div>
                                <div class="flex-fill bg-light rounded-3 p-2 text-center border border-light-subtle">
                                    <small class="text-muted d-block" style="font-size: 0.7rem;">Proker</small>
                                    <strong class="text-success fs-6"><?= (int)$row->jumlah_proker ?></strong>
                                </div>
                                <div class="flex-fill bg-light rounded-3 p-2 text-center border border-light-subtle">
                                    <small class="text-muted d-block" style="font-size: 0.7rem;">RAB</small>
                                    <strong class="text-warning-emphasis fs-6"><?= (int)$row->jumlah_rab ?></strong>
                                </div>
                            </div>

                            <!-- Detail Jadwal & Pembina -->
                            <div class="bg-light rounded-4 p-3 mb-3 small text-muted border border-light-subtle">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span><i class="bi bi-calendar-event me-1 text-primary"></i>Jadwal:</span>
                                    <span class="fw-bold text-dark text-end"><?= htmlspecialchars($row->ekskul_jadwal ?: '-') ?></span>
                                </div>
                                <?php if (!empty($row->ekskul_tempat)): ?>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span><i class="bi bi-geo-alt-fill me-1 text-danger"></i>Lokasi:</span>
                                        <span class="fw-bold text-dark text-end"><?= htmlspecialchars($row->ekskul_tempat) ?></span>
                                    </div>
                                <?php endif; ?>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span><i class="bi bi-person-badge me-1 text-info"></i>Pelatih:</span>
                                    <span class="fw-bold text-dark text-end"><?= htmlspecialchars(isset($row->nama_pelatih) && $row->nama_pelatih != '-' ? $row->nama_pelatih : 'Belum ada') ?></span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span><i class="bi bi-person-check-fill me-1 text-indigo"></i>Pembina:</span>
                                    <span class="fw-bold text-dark text-end text-truncate ms-2" style="max-width: 180px;"><?= htmlspecialchars(isset($row->guru_namalengkap) && $row->guru_namalengkap != '-' ? $row->guru_namalengkap : 'Belum diset') ?></span>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-flex gap-2">
                                <a href="<?= base_url('ekskul/detail/' . $row->ekskul_id) ?>"
                                    class="btn-elegant-member py-2 flex-fill fs-6 justify-content-center">
                                    <i class="bi bi-gear-fill"></i> Kelola
                                </a>
                                <?php if ($this->session->userdata('level') == 'administrator' || $this->session->userdata('level') == 'guru'): ?>
                                    <a href="<?= base_url('ekskul/monitoring_absen/' . $row->ekskul_id) ?>"
                                        class="btn-action-absen py-2 flex-fill fs-6 justify-content-center" title="Buka Absensi QR">
                                        <i class="bi bi-qr-code-scan"></i> Absen
                                    </a>
                                <?php endif; ?>
                                <?php if ($this->session->userdata('level') == 'administrator'): ?>
                                    <a href="<?= base_url('ekskul/edit/' . $row->ekskul_id) ?>"
                                        class="btn-action-edit py-2 px-3 fs-6 justify-content-center" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="<?= base_url('ekskul/hapus/' . $row->ekskul_id) ?>"
                                        class="btn-action-delete py-2 px-3 fs-6 justify-content-center"
                                        title="Hapus"
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus ekskul <?= addslashes(htmlspecialchars($row->ekskul_nama)) ?>?');">
                                        <i class="bi bi-trash-fill"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="bi bi-inbox fs-1 d-block mb-3 opacity-25"></i>
                    <p class="text-muted">Tidak ada data ekstrakurikuler.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Chart Section -->
    <?php if (!empty($ekskul) && $this->session->userdata('level') == 'administrator'): ?>
        <div class="mt-4">
            <div class="p-card shadow-sm" style="border-top: 4px solid var(--p-info);">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4 d-flex align-items-center">
                        <span class="stat-icon-siswa bg-info bg-opacity-10 text-info me-3"
                            style="width: 40px; height: 40px; font-size: 1.2rem;">
                            <i class="bi bi-bar-chart-line-fill"></i>
                        </span>
                        Distribusi Anggota Per Ekskul
                    </h5>
                    <div style="position: relative; height: 300px;">
                        <canvas id="grafikEkskul"></canvas>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Modal SOP Panduan -->
<div class="modal fade" id="modalSOP" tabindex="-1" aria-labelledby="modalSOPLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
            <div class="modal-header border-0 p-4"
                style="background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); color: white;">
                <div class="d-flex align-items-center">
                    <div class="bg-white bg-opacity-20 rounded-3 p-2 me-3">
                        <i class="bi bi-book-half fs-4"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="modalSOPLabel">Panduan Penggunaan Ekskul</h5>
                        <small class="text-white-50">Sistem Operasional Prosedur (SOP)</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="row g-0">
                    <div class="col-md-4 border-end bg-light p-4">
                        <div class="nav flex-column nav-pills nav-pills-premium-vertical gap-2" id="v-pills-tab"
                            role="tablist" aria-orientation="vertical">
                            <button class="nav-link active" id="v-pills-ringkasan-tab" data-bs-toggle="pill"
                                data-bs-target="#v-pills-ringkasan" type="button" role="tab"><i
                                    class="bi bi-info-circle me-2"></i> Ringkasan</button>
                            <button class="nav-link" id="v-pills-manajemen-tab" data-bs-toggle="pill"
                                data-bs-target="#v-pills-manajemen" type="button" role="tab"><i
                                    class="bi bi-gear me-2"></i> Manajemen</button>
                            <button class="nav-link" id="v-pills-member-tab" data-bs-toggle="pill"
                                data-bs-target="#v-pills-member" type="button" role="tab"><i
                                    class="bi bi-people me-2"></i> Member</button>
                            <button class="nav-link" id="v-pills-grafik-tab" data-bs-toggle="pill"
                                data-bs-target="#v-pills-grafik" type="button" role="tab"><i
                                    class="bi bi-bar-chart me-2"></i> Grafik</button>
                        </div>
                    </div>
                    <div class="col-md-8 p-4">
                        <div class="tab-content" id="v-pills-tabContent">
                            <div class="tab-pane fade show active" id="v-pills-ringkasan" role="tabpanel">
                                <h6 class="fw-bold mb-3 text-primary">Apa itu Manajemen Ekskul?</h6>
                                <p class="text-muted small">Modul ini digunakan untuk mendata seluruh kegiatan
                                    ekstrakurikuler yang ada di sekolah, termasuk data pelatih, pembina, dan jumlah
                                    anggota aktif.</p>
                                <div class="alert alert-info border-0 rounded-4 small">
                                    <i class="bi bi-lightbulb me-2"></i> Data ini digunakan untuk laporan kesiswaan dan
                                    penilaian rapor siswa pada bagian ekstrakurikuler.
                                </div>
                            </div>
                            <div class="tab-pane fade" id="v-pills-manajemen" role="tabpanel">
                                <h6 class="fw-bold mb-3 text-primary">Cara Mengelola Data</h6>
                                <ul class="list-unstyled small text-muted">
                                    <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i>
                                        <strong>Tambah:</strong> Gunakan tombol "Tambah Ekskul" untuk memasukkan data
                                        baru.</li>
                                    <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i>
                                        <strong>Edit:</strong> Klik ikon pensil kuning untuk memperbarui nama ekskul
                                        atau pembina.</li>
                                    <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i>
                                        <strong>Hapus:</strong> Gunakan ikon tempat sampah merah untuk menghapus ekskul
                                        yang sudah tidak aktif.</li>
                                </ul>
                            </div>
                            <div class="tab-pane fade" id="v-pills-member" role="tabpanel">
                                <h6 class="fw-bold mb-3 text-primary">Melihat Detail Member</h6>
                                <p class="text-muted small">Anda dapat melihat siapa saja siswa yang tergabung dalam
                                    ekskul tertentu dengan mengklik tombol <strong>"X Siswa"</strong> di kolom Member.
                                </p>
                                <div class="p-3 bg-light rounded-4 small text-dark border-start border-4 border-info">
                                    Sistem akan mengarahkan Anda ke halaman detail yang menampilkan daftar nama, kelas,
                                    dan status anggota.
                                </div>
                            </div>
                            <div class="tab-pane fade" id="v-pills-grafik" role="tabpanel">
                                <h6 class="fw-bold mb-3 text-primary">Visualisasi Data</h6>
                                <p class="text-muted small">Grafik di bagian bawah menunjukkan perbandingan jumlah
                                    peminat antar ekstrakurikuler secara visual.</p>
                                <ul class="list-unstyled small text-muted">
                                    <li><i class="bi bi-dot me-1"></i> Membantu pengambilan keputusan penambahan
                                        fasilitas.</li>
                                    <li><i class="bi bi-dot me-1"></i> Memantau ekskul mana yang paling populer tahun
                                        ini.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 bg-light">
                <button type="button" class="btn btn-dark rounded-pill px-4" data-bs-dismiss="modal">Mengerti</button>
            </div>
        </div>
    </div>
</div>

<style>
    .nav-pills-premium-vertical .nav-link {
        color: var(--p-dark);
        font-weight: 600;
        border-radius: 12px;
        padding: 0.75rem 1rem;
        text-align: left;
        transition: 0.2s;
        border: 1px solid transparent;
    }

    .nav-pills-premium-vertical .nav-link:hover {
        background: rgba(79, 70, 229, 0.05);
    }

    .nav-pills-premium-vertical .nav-link.active {
        background: var(--p-primary);
        color: white;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2);
    }
</style>

<?php
if (!empty($ekskul)) {
    $labels = array_map(function ($e) {
        return $e->ekskul_nama; }, $ekskul);
    $data_anggota = array_map(function ($e) {
        return $e->jumlah_anggota; }, $ekskul);
} else {
    $labels = [];
    $data_anggota = [];
}
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    (function() {
        'use strict';

        var isInitialized = false;
        var table = null;

        function initDataTable() {
        if (isInitialized) {
            return;
        }

        if ($.fn.DataTable.isDataTable('#tabel-ekskul')) {
            $('#tabel-ekskul').DataTable().destroy();
        }

        <?php if (!empty($ekskul)): ?>
            <?php
            $has_aksi = ($this->session->userdata('level') == 'administrator' || $this->session->userdata('level') == 'guru');
            ?>
            table = $('#tabel-ekskul').DataTable({
                paging: true,
                pageLength: 25,
                lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Semua"]],
                searching: true,
                info: true,
                ordering: true,
                responsive: true,
                autoWidth: false,
                stateSave: false,
                processing: false,
                serverSide: false,
                deferRender: true,
                destroy: false,
                columnDefs: [
                    {orderable: false, targets: [0<?= $has_aksi ? ', 7' : '' ?>] },
                    {className: "text-center", targets: [0, 4, 5, 6<?= $has_aksi ? ', 7' : '' ?>] }
                ],
                order: [[1, 'asc']],
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ entri",
                    info: "Menampilkan _START_ hingga _END_ dari _TOTAL_ entri",
                    infoEmpty: "Menampilkan 0 hingga 0 dari 0 entri",
                    infoFiltered: "(disaring dari _MAX_ total entri)",
                    paginate: {
                        previous: "<i class='bi bi-chevron-left'></i>",
                        next: "<i class='bi bi-chevron-right'></i>"
                    },
                    emptyTable: "Tidak ada data yang tersedia",
                    zeroRecords: "Tidak ada data yang cocok dengan pencarian"
                }
            });

            // Urutan nomor # otomatis tetap rapi saat di-sort / di-filter
            table.on('order.dt search.dt', function () {
                let i = 1;
                table.cells(null, 0, { search: 'applied', order: 'applied' }).every(function (cell) {
                    this.data('<span class="fw-bold text-muted fs-6">' + (i++) + '</span>');
                });
            });
        <?php endif; ?>

        isInitialized = true;
    }

        $(document).ready(function() {
        if (typeof $ === 'undefined' || typeof $.fn.DataTable === 'undefined') {
            console.error('jQuery atau DataTable tidak ditemukan');
        return;
        }

        setTimeout(function() {
            initDataTable();
        }, 100);
    });

        $(window).on('beforeunload', function() {
        if (table && $.fn.DataTable.isDataTable('#tabel-ekskul')) {
            try {
            table.destroy();
            } catch(e) {
            // Ignore errors saat destroy
        }
        }
    });
})();
</script>

<script>
    $(document).ready(function() {

        // Chart
        <?php if (!empty($ekskul) && $this->session->userdata('level') == 'administrator'): ?>
        const ekskulLabels = <?= json_encode($labels) ?>;
        const ekskulData = <?= json_encode($data_anggota) ?>;
        const ctxEkskul = document.getElementById('grafikEkskul');

        if (ctxEkskul) {
            new Chart(ctxEkskul, {
                type: 'bar',
                data: {
                    labels: ekskulLabels,
                    datasets: [{
                        label: 'Jumlah Anggota',
                        data: ekskulData,
                        backgroundColor: 'rgba(79, 70, 229, 0.8)',
                        borderColor: '#4f46e5',
                        borderWidth: 2,
                        borderRadius: 12,
                        borderSkipped: false,
                        hoverBackgroundColor: '#4f46e5'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: '#1e293b',
                            padding: 12,
                            titleFont: { size: 14, weight: 'bold', family: "'Inter', sans-serif" },
                            bodyFont: { size: 13, family: "'Inter', sans-serif" },
                            cornerRadius: 12,
                            displayColors: false,
                            callbacks: {
                                label: function (context) {
                                    return `🔥 ${context.raw} Siswa Terdaftar`;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                display: true,
                                drawBorder: false,
                                color: '#f1f5f9'
                            },
                            ticks: {
                                stepSize: 1,
                                font: { size: 11, family: "'Inter', sans-serif" },
                                color: '#64748b'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                font: { size: 11, family: "'Inter', sans-serif" },
                                color: '#64748b'
                            }
                        }
                    }
                }
            });
        }
    <?php endif; ?>
});
</script>