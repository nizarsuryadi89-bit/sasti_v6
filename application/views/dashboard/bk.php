<?php
/**
 * SASTI v6 - Modern School ERP Bimbingan & Konseling (BK) Dashboard
 * Enterprise Edition - Optimized for Student Welfare, High Performance & Dark Mode
 */

// Safe fallback defaults for all BK metrics
$total_siswa_binaan       = $total_siswa_binaan ?? 0;
$total_rombel_binaan      = $total_rombel_binaan ?? 0;
$rombel_binaan_list       = $rombel_binaan_list ?? [];
$total_kasus_aktif        = $total_kasus_aktif ?? 0;
$total_kasus_selesai      = $total_kasus_selesai ?? 0;
$total_kasus              = $total_kasus ?? 0;
$total_siswa_perhatian    = $total_siswa_perhatian ?? 0;
$siswa_prioritas          = $siswa_prioritas ?? [];
$kasus_terbaru            = $kasus_terbaru ?? [];
$stats_kategori           = $stats_kategori ?? [];
$stats_tahap              = $stats_tahap ?? [];
$grafik_bk_bulan          = $grafik_bk_bulan ?? [];
$grafik_bk_pelanggaran    = $grafik_bk_pelanggaran ?? [];
$grafik_bk_kasus          = $grafik_bk_kasus ?? [];
$pelanggaran_hari_ini     = $pelanggaran_hari_ini ?? 0;
$pelanggaran_terkini_list = $pelanggaran_terkini_list ?? [];
$guru_bk                  = $guru_bk ?? null;

$jam = (int)date('H');
$salam = 'Selamat Malam';
if ($jam >= 3 && $jam < 11) $salam = 'Selamat Pagi';
elseif ($jam >= 11 && $jam < 15) $salam = 'Selamat Siang';
elseif ($jam >= 15 && $jam < 18) $salam = 'Selamat Sore';

$bk_nama = !empty($guru_bk['guru_namalengkap']) ? $guru_bk['guru_namalengkap'] : ($this->session->userdata('nama') ?: 'Guru BK');
?>

<!-- ==========================================
     CORE DESIGN SYSTEM & DARK MODE STYLING (BK)
     ========================================== -->
<style>
@import url('https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap');

:root {
    --bk-bg: #f8fafc;
    --bk-card: #ffffff;
    --bk-card-subtle: #f1f5f9;
    --bk-text: #0f172a;
    --bk-muted: #64748b;
    --bk-border: #e2e8f0;
    --bk-primary: #4f46e5;
    --bk-primary-soft: rgba(79, 70, 229, 0.08);
    --bk-success: #10b981;
    --bk-warning: #f59e0b;
    --bk-danger: #ef4444;
    --bk-info: #0ea5e9;
    --bk-radius: 20px;
    --bk-shadow: 0 4px 6px -1px rgba(0,0,0,0.04), 0 2px 4px -2px rgba(0,0,0,0.03);
    --bk-shadow-hover: 0 20px 25px -5px rgba(79, 70, 229, 0.08), 0 8px 10px -6px rgba(79, 70, 229, 0.04);
    --bk-transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
}

[data-theme="dark"] {
    --bk-bg: #0b1120;
    --bk-card: #1e293b;
    --bk-card-subtle: #162032;
    --bk-text: #f8fafc;
    --bk-muted: #94a3b8;
    --bk-border: #334155;
    --bk-primary: #6366f1;
    --bk-primary-soft: rgba(99, 102, 241, 0.18);
    --bk-shadow: 0 4px 20px rgba(0, 0, 0, 0.35);
    --bk-shadow-hover: 0 12px 30px rgba(0, 0, 0, 0.5);
}

.bk-dashboard {
    font-family: 'Inter', sans-serif;
    color: var(--bk-text);
    transition: background var(--bk-transition);
}

.bk-dashboard .outfit {
    font-family: 'Outfit', sans-serif !important;
}

/* Card Modern Style */
.bk-card {
    background: var(--bk-card);
    border: 1px solid var(--bk-border);
    border-radius: var(--bk-radius);
    box-shadow: var(--bk-shadow);
    transition: var(--bk-transition);
    position: relative;
    overflow: hidden;
}

.bk-card:hover {
    box-shadow: var(--bk-shadow-hover);
    transform: translateY(-3px);
}

.bk-card-flat {
    background: var(--bk-card);
    border: 1px solid var(--bk-border);
    border-radius: var(--bk-radius);
    transition: var(--bk-transition);
}

/* KPI Cards */
.kpi-bk-card {
    border-radius: var(--bk-radius);
    border: 1px solid var(--bk-border);
    background: var(--bk-card);
    padding: 1.5rem;
    position: relative;
    overflow: hidden;
    transition: var(--bk-transition);
}

.kpi-bk-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--bk-shadow-hover);
}

.kpi-glow {
    position: absolute;
    top: -30px;
    right: -30px;
    width: 100px;
    height: 100px;
    border-radius: 50%;
    filter: blur(40px);
    opacity: 0.15;
    pointer-events: none;
}

.kpi-icon-box {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.4rem;
    color: #ffffff;
    box-shadow: 0 8px 16px -4px rgba(0,0,0,0.12);
}

/* Quick Action Tiles */
.action-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
    gap: 1rem;
}

.action-tile {
    background: var(--bk-card-subtle);
    border: 1px solid var(--bk-border);
    border-radius: 16px;
    padding: 1.1rem 0.75rem;
    text-align: center;
    text-decoration: none !important;
    transition: var(--bk-transition);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

.action-tile:hover {
    background: var(--bk-primary-soft);
    border-color: var(--bk-primary);
    transform: translateY(-3px);
}

.action-icon {
    width: 46px;
    height: 46px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    margin-bottom: 0.6rem;
    transition: transform var(--bk-transition);
}

.action-tile:hover .action-icon {
    transform: scale(1.1);
}

.action-title {
    font-size: 0.75rem;
    font-weight: 600;
    color: var(--bk-text);
    margin: 0;
    line-height: 1.25;
}

/* Custom Table */
.bk-table {
    color: var(--bk-text);
}

.bk-table thead th {
    background: var(--bk-card-subtle);
    color: var(--bk-muted);
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-bottom: 1px solid var(--bk-border);
    padding: 0.85rem 1rem;
}

.bk-table tbody td {
    padding: 0.85rem 1rem;
    border-bottom: 1px solid var(--bk-border);
    vertical-align: middle;
    font-size: 0.85rem;
}

.bk-table tbody tr:hover td {
    background: var(--bk-card-subtle);
}

/* Badges & Timeline */
.badge-soft-danger {
    background: rgba(239, 68, 68, 0.12);
    color: #ef4444;
    border: 1px solid rgba(239, 68, 68, 0.25);
}

.badge-soft-warning {
    background: rgba(245, 158, 11, 0.12);
    color: #d97706;
    border: 1px solid rgba(245, 158, 11, 0.25);
}

.badge-soft-success {
    background: rgba(16, 185, 129, 0.12);
    color: #10b981;
    border: 1px solid rgba(16, 185, 129, 0.25);
}

.badge-soft-primary {
    background: rgba(79, 70, 229, 0.12);
    color: #4f46e5;
    border: 1px solid rgba(79, 70, 229, 0.25);
}

.badge-soft-info {
    background: rgba(14, 165, 233, 0.12);
    color: #0284c7;
    border: 1px solid rgba(14, 165, 233, 0.25);
}

.extra-small {
    font-size: 0.72rem;
}

.letter-spacing-1 {
    letter-spacing: 0.05em;
}

.fade-in-up {
    animation: fadeInUp 0.45s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(12px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

<div class="bk-dashboard container-fluid px-3 px-md-4 py-3">

    <!-- ==========================================
         TOP HEADER & COUNSELOR GREETING BANNER
         ========================================== -->
    <div class="bk-card p-4 mb-4 fade-in-up border-0" 
        style="background: linear-gradient(135deg, rgba(79, 70, 229, 0.08) 0%, rgba(124, 58, 237, 0.04) 100%);">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill px-3 py-1 fw-bold extra-small">
                        <i class="bi bi-shield-heart-fill me-1"></i> PUSAT BIMBINGAN & KONSELING (BK)
                    </span>
                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-3 py-1 fw-bold extra-small">
                        <i class="bi bi-circle-fill me-1" style="font-size: 0.45rem;"></i> Layanan Aktif
                    </span>
                    <span class="badge bg-secondary bg-opacity-10 text-secondary border rounded-pill px-3 py-1 fw-bold extra-small">
                        <i class="bi bi-calendar3 me-1"></i> <?= date('d M Y') ?>
                    </span>
                </div>
                <h3 class="fw-bold outfit text-dark mb-1">
                    <?= $salam ?>, <span class="text-primary"><?= htmlspecialchars($bk_nama) ?></span>! 🌸
                </h3>
                <p class="text-muted small mb-0">
                    Sistem Manajemen & Konseling Siswa Terpadu. Pantau kesejahteraan, kedisiplinan, dan perkembangan pembinaan siswa binaan secara real-time.
                </p>
            </div>

            <!-- Header Quick Actions -->
            <div class="d-flex align-items-center gap-2">
                <a href="<?= base_url('ekonseling/tambah_kasus') ?>" class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-sm d-flex align-items-center gap-2">
                    <i class="bi bi-plus-circle-fill fs-6"></i> Input Kasus Baru
                </a>
                <button type="button" class="btn btn-outline-secondary rounded-circle d-flex align-items-center justify-content-center p-0" 
                    id="themeToggleBtn" style="width: 42px; height: 42px;" title="Ganti Mode Gelap / Terang">
                    <i class="bi bi-moon-stars-fill" id="themeIcon"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- ==========================================
         EXECUTIVE BK KPI CARDS (4 HERO CARDS)
         ========================================== -->
    <div class="row g-3 mb-4 fade-in-up">
        <!-- 1. Total Siswa Binaan -->
        <div class="col-6 col-xl-3">
            <div class="kpi-bk-card">
                <div class="kpi-glow" style="background: #4f46e5;"></div>
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="kpi-icon-box" style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div>
                        <div class="text-muted extra-small fw-bold text-uppercase letter-spacing-1">Siswa Binaan</div>
                        <h2 class="fw-bold outfit mb-0 text-dark"><?= number_format($total_siswa_binaan) ?></h2>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between pt-2 border-top border-light mt-1">
                    <span class="extra-small text-muted fw-bold">
                        👥 <?= number_format($total_rombel_binaan) ?> Rombel Binaan
                    </span>
                    <a href="<?= base_url('ekonseling/siswa_binaan') ?>" class="text-primary text-decoration-none extra-small fw-bold">
                        Daftar <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- 2. Kasus Konseling Aktif -->
        <div class="col-6 col-xl-3">
            <div class="kpi-bk-card">
                <div class="kpi-glow" style="background: #f59e0b;"></div>
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="kpi-icon-box" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
                        <i class="bi bi-journal-medical"></i>
                    </div>
                    <div>
                        <div class="text-muted extra-small fw-bold text-uppercase letter-spacing-1">Kasus Aktif</div>
                        <h2 class="fw-bold outfit mb-0 text-warning"><?= number_format($total_kasus_aktif) ?></h2>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between pt-2 border-top border-light mt-1">
                    <span class="extra-small text-muted fw-bold">
                        Dalam Penanganan
                    </span>
                    <a href="<?= base_url('ekonseling/kasus') ?>" class="text-warning text-decoration-none extra-small fw-bold">
                        Kelola <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- 3. Siswa Butuh Perhatian Khusus (High Alert) -->
        <div class="col-6 col-xl-3">
            <div class="kpi-bk-card">
                <div class="kpi-glow" style="background: #ef4444;"></div>
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="kpi-icon-box" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    </div>
                    <div>
                        <div class="text-muted extra-small fw-bold text-uppercase letter-spacing-1">Prioritas Bimbingan</div>
                        <h2 class="fw-bold outfit mb-0 text-danger"><?= number_format($total_siswa_perhatian) ?></h2>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between pt-2 border-top border-light mt-1">
                    <span class="extra-small text-danger fw-bold">
                        ⚠️ Poin &ge; 50 (High Alert)
                    </span>
                    <a href="#watchlistSection" class="text-danger text-decoration-none extra-small fw-bold">
                        Lihat <i class="bi bi-arrow-down"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- 4. Kasus Tuntas / Selesai -->
        <div class="col-6 col-xl-3">
            <div class="kpi-bk-card">
                <div class="kpi-glow" style="background: #10b981;"></div>
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="kpi-icon-box" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                        <i class="bi bi-check2-circle"></i>
                    </div>
                    <div>
                        <div class="text-muted extra-small fw-bold text-uppercase letter-spacing-1">Kasus Tuntas</div>
                        <h2 class="fw-bold outfit mb-0 text-success"><?= number_format($total_kasus_selesai) ?></h2>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between pt-2 border-top border-light mt-1">
                    <span class="extra-small text-muted fw-bold">
                        Dari total <?= number_format($total_kasus) ?> kasus
                    </span>
                    <a href="<?= base_url('ekonseling/kasus') ?>" class="text-success text-decoration-none extra-small fw-bold">
                        Riwayat <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- ==========================================
         PUSAT LAYANAN CEPAT BK (CONTROL HUB)
         ========================================== -->
    <div class="bk-card p-3 mb-4 fade-in-up">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold outfit text-dark mb-0 d-flex align-items-center">
                <i class="bi bi-grid-fill text-primary me-2"></i> Layanan Cepat & Modul Operasional BK
            </h6>
            <span class="text-muted extra-small fw-bold text-uppercase">Pusat Kendali Konseling</span>
        </div>
        <div class="action-grid">
            <a href="<?= base_url('ekonseling/tambah_kasus') ?>" class="action-tile">
                <div class="action-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-journal-plus"></i>
                </div>
                <p class="action-title">Input Kasus</p>
            </a>
            <a href="<?= base_url('ekonseling/kasus') ?>" class="action-tile">
                <div class="action-icon bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-card-checklist"></i>
                </div>
                <p class="action-title">Daftar Kasus</p>
            </a>
            <a href="<?= base_url('ekonseling/siswa_binaan') ?>" class="action-tile">
                <div class="action-icon bg-info bg-opacity-10 text-info">
                    <i class="bi bi-people"></i>
                </div>
                <p class="action-title">Siswa Binaan</p>
            </a>
            <a href="<?= base_url('ekonseling/import_pelanggaran') ?>" class="action-tile">
                <div class="action-icon bg-secondary bg-opacity-10 text-secondary">
                    <i class="bi bi-arrow-down-square"></i>
                </div>
                <p class="action-title">Import Poin</p>
            </a>
            <a href="<?= base_url('pelanggaran/tambah') ?>" class="action-tile">
                <div class="action-icon bg-danger bg-opacity-10 text-danger">
                    <i class="bi bi-exclamation-octagon"></i>
                </div>
                <p class="action-title">Catat Pelanggaran</p>
            </a>
            <a href="<?= base_url('reward/tambah') ?>" class="action-tile">
                <div class="action-icon bg-success bg-opacity-10 text-success">
                    <i class="bi bi-award"></i>
                </div>
                <p class="action-title">Beri Reward</p>
            </a>
            <a href="<?= base_url('pelanggaran_kelas') ?>" class="action-tile">
                <div class="action-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-bar-chart-line"></i>
                </div>
                <p class="action-title">Rekap Kelas</p>
            </a>
            <a href="<?= base_url('piket') ?>" class="action-tile">
                <div class="action-icon bg-dark bg-opacity-10 text-dark">
                    <i class="bi bi-clock-history"></i>
                </div>
                <p class="action-title">Presensi Piket</p>
            </a>
        </div>
    </div>

    <!-- ==========================================
         MAIN CONTENT: TWO COLUMNS
         ========================================== -->
    <div class="row g-4 mb-4">
        <!-- LEFT COLUMN (Col 8): Watchlist & Tren Chart -->
        <div class="col-xl-8">
            <!-- 1. SISWA PRIORITAS PENANGANAN & WATCHLIST -->
            <div class="bk-card mb-4 fade-in-up" id="watchlistSection">
                <div class="p-3 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <h6 class="fw-bold outfit text-dark mb-0 d-flex align-items-center">
                            <i class="bi bi-shield-exclamation text-danger me-2 fs-5"></i> 
                            Siswa Prioritas Bimbingan & Pengawasan Khusus
                        </h6>
                        <small class="text-muted extra-small">Siswa binaan dengan akumulasi poin pelanggaran tertinggi yang membutuhkan intervensi konseling.</small>
                    </div>
                    <span class="badge badge-soft-danger rounded-pill px-3 py-1 fw-bold extra-small">
                        Top 10 Watchlist
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="table bk-table mb-0 align-middle">
                        <thead>
                            <tr>
                                <th>Siswa</th>
                                <th>Kelas</th>
                                <th class="text-center">Pelanggaran</th>
                                <th class="text-center">Reward</th>
                                <th>Status Konseling</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($siswa_prioritas)): ?>
                                <?php foreach ($siswa_prioritas as $sp): 
                                    $foto_src = (!empty($sp->foto) && file_exists(FCPATH . 'assets/foto_siswa/' . $sp->foto))
                                        ? base_url('assets/foto_siswa/' . $sp->foto)
                                        : base_url('assets/foto_siswa/default.jpg');
                                    $poin_p = (int)$sp->total_pelanggaran_poin;
                                    $poin_r = (int)$sp->total_reward_poin;
                                    $status_k = !empty($sp->status_konseling) ? $sp->status_konseling : 'Belum Ada Kasus';
                                    
                                    // Badge styling based on stage
                                    $badge_class = 'badge-soft-secondary';
                                    if ($status_k == 'Teguran') $badge_class = 'badge-soft-warning';
                                    elseif (in_array($status_k, ['SP1', 'SP2', 'SP3'])) $badge_class = 'badge-soft-danger';
                                    elseif ($status_k == 'Panggilan Orang Tua') $badge_class = 'badge-soft-danger';
                                    elseif ($status_k == 'Selesai') $badge_class = 'badge-soft-success';
                                ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <img src="<?= $foto_src ?>" class="rounded-circle border" 
                                                    style="width: 38px; height: 38px; object-fit: cover;" 
                                                    onerror="this.src='<?= base_url('assets/foto_siswa/default.jpg') ?>'">
                                                <div>
                                                    <div class="fw-bold text-dark text-truncate" style="max-width: 170px;">
                                                        <?= htmlspecialchars($sp->nama) ?>
                                                    </div>
                                                    <div class="text-muted extra-small">NIS/NIM: <?= htmlspecialchars($sp->nim) ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border rounded-pill px-2 py-1 extra-small fw-semibold">
                                                <?= htmlspecialchars($sp->rombel_nama ?? '-') ?>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 rounded-pill px-2 py-1 fw-bold">
                                                <?= number_format($poin_p) ?> Poin
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-2 py-1 fw-bold">
                                                +<?= number_format($poin_r) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge <?= $badge_class ?> rounded-pill px-2 py-1 extra-small fw-bold">
                                                <?= htmlspecialchars($status_k) ?>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <?php if (!empty($sp->latest_kasus_id)): ?>
                                                <a href="<?= base_url('ekonseling/detail/' . $sp->latest_kasus_id) ?>" 
                                                    class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1 extra-small fw-bold" title="Lihat Timeline Kasus">
                                                    <i class="bi bi-clock-history me-1"></i> Timeline
                                                </a>
                                            <?php else: ?>
                                                <a href="<?= base_url('ekonseling/tambah_kasus') ?>" 
                                                    class="btn btn-sm btn-primary rounded-pill px-3 py-1 extra-small fw-bold" title="Buka Penanganan Baru">
                                                    <i class="bi bi-plus-circle me-1"></i> Buka Kasus
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        <i class="bi bi-emoji-smile fs-2 text-success opacity-50 d-block mb-2"></i>
                                        Belum ada data siswa binaan dengan pelanggaran signifikan. Siswa binaan berada dalam kondisi kondusif!
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="p-3 border-top bg-light bg-opacity-25 text-end">
                    <a href="<?= base_url('ekonseling/siswa_binaan') ?>" class="text-primary text-decoration-none fw-bold extra-small">
                        Lihat Seluruh Siswa Binaan BK <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- 2. GRAFIK TREN PENANGANAN KASUS & PELANGGARAN -->
            <div class="bk-card p-3 mb-4 fade-in-up">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h6 class="fw-bold outfit text-dark mb-0 d-flex align-items-center">
                            <i class="bi bi-graph-up-arrow text-primary me-2"></i> Tren Kasus & Pelanggaran (6 Bulan Terakhir)
                        </h6>
                        <small class="text-muted extra-small">Monitoring laju pelanggaran siswa dan efektivitas intervensi konseling.</small>
                    </div>
                    <div class="d-flex align-items-center gap-3 extra-small fw-bold">
                        <span class="d-flex align-items-center"><span class="badge rounded-circle bg-danger me-1" style="width:8px; height:8px; padding:0;"></span> Pelanggaran</span>
                        <span class="d-flex align-items-center"><span class="badge rounded-circle bg-primary me-1" style="width:8px; height:8px; padding:0;"></span> Kasus BK</span>
                    </div>
                </div>
                <div style="height: 280px; position: relative;">
                    <canvas id="chartBkTren"></canvas>
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN (Col 4): Status Breakdown, Recent Cases, Today's Violations -->
        <div class="col-xl-4">
            <!-- 1. TAHAPAN PENANGANAN KASUS (STATUS PROGRESS) -->
            <div class="bk-card p-4 mb-4 fade-in-up">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold outfit text-dark mb-0 d-flex align-items-center">
                        <i class="bi bi-pie-chart-fill text-warning me-2"></i> Tahapan Penanganan
                    </h6>
                    <span class="text-muted extra-small fw-bold"><?= number_format($total_kasus) ?> Kasus</span>
                </div>

                <?php 
                $stages = [
                    'Teguran' => ['color' => '#f59e0b', 'icon' => 'bi-chat-dots'],
                    'SP1' => ['color' => '#ea580c', 'icon' => 'bi-file-earmark-text'],
                    'SP2' => ['color' => '#dc2626', 'icon' => 'bi-file-earmark-diff'],
                    'SP3' => ['color' => '#991b1b', 'icon' => 'bi-file-earmark-x'],
                    'Panggilan Orang Tua' => ['color' => '#7c3aed', 'icon' => 'bi-telephone-outbound'],
                    'Home Visit' => ['color' => '#0ea5e9', 'icon' => 'bi-house-door'],
                    'Selesai' => ['color' => '#10b981', 'icon' => 'bi-check2-all']
                ];
                ?>
                <div class="d-flex flex-column gap-2 mb-3">
                    <?php foreach ($stages as $stage_name => $meta): 
                        $cnt = (int)($stats_tahap[$stage_name] ?? 0);
                        $pct = $total_kasus > 0 ? round(($cnt / $total_kasus) * 100) : 0;
                    ?>
                        <div>
                            <div class="d-flex justify-content-between align-items-center extra-small mb-1">
                                <span class="fw-semibold text-dark d-flex align-items-center">
                                    <i class="bi <?= $meta['icon'] ?> me-2" style="color: <?= $meta['color'] ?>;"></i>
                                    <?= $stage_name ?>
                                </span>
                                <span class="fw-bold text-muted"><?= $cnt ?> (<?= $pct ?>%)</span>
                            </div>
                            <div class="progress" style="height: 6px; border-radius: 10px; background: rgba(0,0,0,0.04);">
                                <div class="progress-bar" role="progressbar" 
                                    style="width: <?= $pct ?>%; background: <?= $meta['color'] ?>; border-radius: 10px;"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="text-center pt-2 border-top">
                    <a href="<?= base_url('ekonseling/kasus') ?>" class="btn btn-sm btn-outline-primary rounded-pill px-4 py-1 extra-small fw-bold">
                        Buka Manajemen Kasus
                    </a>
                </div>
            </div>

            <!-- 2. KASUS KONSELING TERBARU -->
            <div class="bk-card p-3 mb-4 fade-in-up">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold outfit text-dark mb-0 d-flex align-items-center">
                        <i class="bi bi-clock-history text-info me-2"></i> Kasus Konseling Baru
                    </h6>
                    <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 rounded-pill extra-small">
                        Aktivitas
                    </span>
                </div>

                <?php if (!empty($kasus_terbaru)): ?>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach ($kasus_terbaru as $kt): 
                            $k_badge = 'bg-secondary';
                            if ($kt->kategori == 'Berat') $k_badge = 'bg-danger';
                            elseif ($kt->kategori == 'Sedang') $k_badge = 'bg-warning text-dark';
                            elseif ($kt->kategori == 'Ringan') $k_badge = 'bg-info text-dark';
                        ?>
                            <div class="p-2 rounded-3 border border-light d-flex align-items-center justify-content-between" style="background: var(--bk-card-subtle);">
                                <div class="d-flex align-items-center gap-2 overflow-hidden">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary flex-shrink-0" style="width: 32px; height: 32px; font-size: 0.8rem;">
                                        <i class="bi bi-person-fill"></i>
                                    </div>
                                    <div class="text-truncate">
                                        <div class="fw-bold extra-small text-dark text-truncate"><?= htmlspecialchars($kt->nama_siswa ?? $kt->nim) ?></div>
                                        <div class="text-muted extra-small text-truncate"><?= htmlspecialchars($kt->judul_kasus) ?></div>
                                    </div>
                                </div>
                                <div class="text-end flex-shrink-0 ms-2">
                                    <span class="badge <?= $k_badge ?> rounded-pill" style="font-size: 0.6rem;">
                                        <?= htmlspecialchars($kt->kategori) ?>
                                    </span>
                                    <div class="text-muted" style="font-size: 0.6rem;"><?= date('d/m', strtotime($kt->created_at)) ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted extra-small text-center py-3 mb-0">Belum ada riwayat kasus konseling.</p>
                <?php endif; ?>
            </div>

            <!-- 3. PELANGGARAN HARI INI (PIKET ALERT) -->
            <div class="bk-card p-3 mb-4 fade-in-up">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold outfit text-dark mb-0 d-flex align-items-center">
                        <i class="bi bi-bell-fill text-danger me-2"></i> Pelanggaran Hari Ini
                    </h6>
                    <span class="badge bg-danger rounded-pill extra-small fw-bold">
                        <?= number_format($pelanggaran_hari_ini) ?> Laporan
                    </span>
                </div>

                <?php if (!empty($pelanggaran_terkini_list)): ?>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach ($pelanggaran_terkini_list as $ptl): ?>
                            <div class="p-2 rounded-3 border-start border-3 border-danger bg-light">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-bold extra-small text-dark"><?= htmlspecialchars($ptl->nama) ?></span>
                                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill" style="font-size: 0.65rem;">
                                        +<?= (int)$ptl->pelanggaran_point ?> Poin
                                    </span>
                                </div>
                                <div class="text-muted extra-small text-truncate">
                                    <?= htmlspecialchars($ptl->pelanggaran_nama ?? 'Pelanggaran') ?> (<?= htmlspecialchars($ptl->rombel_nama ?? '-') ?>)
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-3 text-muted">
                        <i class="bi bi-check-circle-fill text-success fs-3 opacity-50 d-block mb-1"></i>
                        <span class="extra-small">Tidak ada catatan pelanggaran baru hari ini.</span>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>

<!-- ==========================================
     SCRIPTS: DARK MODE & CHART.JS
     ========================================== -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Dark Mode Management
    const themeBtn = document.getElementById('themeToggleBtn');
    const themeIcon = document.getElementById('themeIcon');

    function applyTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        localStorage.setItem('sasti_theme', theme);
        if (theme === 'dark') {
            if (themeIcon) themeIcon.className = 'bi bi-sun-fill text-warning';
        } else {
            if (themeIcon) themeIcon.className = 'bi bi-moon-stars-fill text-secondary';
        }
    }

    const savedTheme = localStorage.getItem('sasti_theme') || 'light';
    applyTheme(savedTheme);

    if (themeBtn) {
        themeBtn.addEventListener('click', function () {
            const current = document.documentElement.getAttribute('data-theme') || 'light';
            const target = current === 'dark' ? 'light' : 'dark';
            applyTheme(target);
            updateChartTheme(target);
        });
    }

    // 2. Chart.js Tren Penanganan Kasus & Pelanggaran
    const chartEl = document.getElementById('chartBkTren');
    let bkChart = null;

    if (chartEl && typeof Chart !== 'undefined') {
        const isDark = (document.documentElement.getAttribute('data-theme') === 'dark');
        const gridColor = isDark ? 'rgba(255, 255, 255, 0.06)' : 'rgba(0, 0, 0, 0.05)';
        const textColor = isDark ? '#94a3b8' : '#64748b';

        bkChart = new Chart(chartEl, {
            type: 'line',
            data: {
                labels: <?= json_encode(isset($grafik_bk_bulan) ? $grafik_bk_bulan : []) ?>,
                datasets: [
                    {
                        label: 'Pelanggaran Siswa',
                        data: <?= json_encode(isset($grafik_bk_pelanggaran) ? $grafik_bk_pelanggaran : []) ?>,
                        borderColor: '#ef4444',
                        backgroundColor: 'rgba(239, 68, 68, 0.08)',
                        fill: true,
                        tension: 0.4,
                        borderWidth: 3,
                        pointBackgroundColor: '#ef4444',
                        pointRadius: 4,
                        pointHoverRadius: 6
                    },
                    {
                        label: 'Kasus Konseling BK',
                        data: <?= json_encode(isset($grafik_bk_kasus) ? $grafik_bk_kasus : []) ?>,
                        borderColor: '#4f46e5',
                        backgroundColor: 'rgba(79, 70, 229, 0.08)',
                        fill: true,
                        tension: 0.4,
                        borderWidth: 3,
                        pointBackgroundColor: '#4f46e5',
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        padding: 12,
                        cornerRadius: 10
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: textColor, font: { family: 'Inter', size: 11 } }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: gridColor },
                        ticks: { color: textColor, font: { family: 'Inter', size: 11 }, precision: 0 }
                    }
                }
            }
        });
    }

    function updateChartTheme(theme) {
        if (!bkChart) return;
        const isDark = theme === 'dark';
        const gridColor = isDark ? 'rgba(255, 255, 255, 0.06)' : 'rgba(0, 0, 0, 0.05)';
        const textColor = isDark ? '#94a3b8' : '#64748b';

        bkChart.options.scales.x.ticks.color = textColor;
        bkChart.options.scales.y.ticks.color = textColor;
        bkChart.options.scales.y.grid.color = gridColor;
        bkChart.update();
    }
});
</script>
