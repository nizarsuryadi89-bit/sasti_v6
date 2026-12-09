<?php
// Prepare Data for Grid View
$jadwal_grid = [];
foreach ($jadwal as $j) {
    if (!isset($jadwal_grid[$j->rombel_id])) {
        $jadwal_grid[$j->rombel_id] = [];
    }
    if (!isset($jadwal_grid[$j->rombel_id][$j->hari])) {
        $jadwal_grid[$j->rombel_id][$j->hari] = [];
    }
    $jadwal_grid[$j->rombel_id][$j->hari][] = $j;

    // Support pertemuan kedua (hari_2) jika ada
    if (!empty($j->hari_2) && !empty($j->jam_mulai_2) && !empty($j->jam_selesai_2)) {
        if (!isset($jadwal_grid[$j->rombel_id][$j->hari_2])) {
            $jadwal_grid[$j->rombel_id][$j->hari_2] = [];
        }
        $j2 = clone $j;
        $j2->hari = $j->hari_2;
        $j2->jam_mulai = $j->jam_mulai_2;
        $j2->jam_selesai = $j->jam_selesai_2;
        $jadwal_grid[$j->rombel_id][$j->hari_2][] = $j2;
    }
}

// Sort each day's schedules by jam_mulai
foreach ($jadwal_grid as $rombel_id => &$days) {
    foreach ($days as $hari => &$schedules) {
        usort($schedules, function($a, $b) {
            $time_a = !empty($a->jam_mulai) ? strtotime((string)$a->jam_mulai) : 0;
            $time_b = !empty($b->jam_mulai) ? strtotime((string)$b->jam_mulai) : 0;
            return $time_a - $time_b;
        });
    }
}
unset($days, $schedules);

// Assign pastel colors to each mapel
$unique_mapel = [];
foreach ($jadwal as $j) {
    if (!isset($unique_mapel[$j->mapel_id])) {
        $unique_mapel[$j->mapel_id] = $j->nama_mapel;
    }
}
$pastel_colors = [
    '#fce4ec', '#f3e5f5', '#e8eaf6', '#e3f2fd', '#e0f7fa', 
    '#e0f2f1', '#e8f5e9', '#f1f8e9', '#f9fbe7', '#fffde7', 
    '#fff8e1', '#fff3e0', '#fbe9e7', '#efebe9', '#fafafa',
    '#ffcdd2', '#f8bbd0', '#e1bee7', '#d1c4e9', '#c5cae9',
    '#bbdefb', '#b3e5fc', '#b2ebf2', '#b2dfdb', '#c8e6c9',
    '#dcedc8', '#f0f4c3', '#ffecb3', '#ffe082', '#ffcc80'
];
$mapel_colors = [];
$c_idx = 0;
foreach ($unique_mapel as $mid => $mname) {
    $mapel_colors[$mid] = $pastel_colors[$c_idx % count($pastel_colors)];
    $c_idx++;
}

$waktu_cfg = $this->Jadwal_model->get_waktu_pembelajaran();
$time_slots = $waktu_cfg['slots'];
$hari_list = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
$is_guru_view = in_array($level, ['guru', 'guru_umum']);

// Get the active academic year
$tahun_aktif = $this->db->get_where('tbl_tahunajaran', ['status' => 'aktif'])->row();
$tahun_label = $tahun_aktif ? $tahun_aktif->tahun_ajaran : date('Y').'/'.(date('Y')+1);
$semester_label = 'SEMESTER-1';

// Build walikelas name lookup per rombel_id from jadwal data
$rombel_walikelas_map = [];
foreach ($jadwal as $j) {
    if (!empty($j->wali_nama) && !isset($rombel_walikelas_map[$j->rombel_id])) {
        $rombel_walikelas_map[$j->rombel_id] = $j->wali_nama;
    }
}
?>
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
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 24px;
        padding: 3rem;
        color: white;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px -5px rgba(30, 41, 59, 0.2);
    }

    .premium-hero::after {
        content: '';
        position: absolute;
        right: -5%;
        bottom: -15%;
        width: 350px;
        height: 350px;
        background: rgba(255, 255, 255, 0.03);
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

    .stat-pill {
        display: flex;
        align-items: center;
        padding: 1.75rem;
        gap: 1.25rem;
    }

    .stat-icon-wrapper {
        width: 60px;
        height: 60px;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        flex-shrink: 0;
    }

    .action-card {
        padding: 1.5rem;
        text-align: center;
        cursor: pointer;
        text-decoration: none !important;
        display: block;
        height: 100%;
    }

    .action-icon {
        width: 50px;
        height: 50px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        font-size: 1.5rem;
        transition: 0.3s;
    }

    .action-card:hover .action-icon {
        transform: scale(1.1) rotate(5deg);
    }

    @media (max-width: 768px) {
        .pengguna-body {
            padding: 1rem;
        }

        .premium-hero {
            padding: 2rem 1.5rem;
            text-align: center;
        }

        .stat-pill {
            padding: 1.25rem;
        }
    }

    .progress-compact {
        height: 6px;
        background-color: #f1f5f9;
        border-radius: 10px;
        overflow: hidden;
        display: flex;
    }

    .progress-compact .progress-bar {
        display: flex;
        flex-direction: column;
        justify-content: center;
        overflow: hidden;
        color: #fff;
        text-align: center;
        white-space: nowrap;
        transition: width .6s ease;
    }

    .mini-stat-card {
        padding: 1rem 1.25rem;
        background: white;
        border-radius: 16px;
        border: 1px solid rgba(0, 0, 0, 0.05);
        display: flex;
        align-items: center;
        gap: 1rem;
        transition: 0.3s;
    }

    .mini-stat-card:hover {
        background: #fdfdfd;
        border-color: var(--p-primary);
    }

    .stat-icon-sm {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }

    .btn-utility {
        background: white;
        border: 1px solid #e2e8f0;
        color: var(--p-dark);
        padding: 0.5rem 1rem;
        border-radius: 12px;
        font-weight: 600;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: 0.2s;
    }

    .btn-utility:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
        transform: translateY(-1px);
    }

    .badge-new {
        position: absolute;
        top: -10px;
        right: -10px;
        background: var(--p-danger);
        color: white;
        font-size: 0.55rem;
        padding: 3px 6px;
        border-radius: 50px;
        font-weight: 800;
        text-transform: uppercase;
        box-shadow: 0 0 12px rgba(239, 68, 68, 0.4);
        z-index: 10;
        border: 2px solid white;
    }

    .pulse-animation {
        animation: pulse-red 2s infinite;
    }

    @keyframes pulse-red {
        0% {
            transform: scale(1);
            box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7);
        }

        70% {
            transform: scale(1.02);
            box-shadow: 0 0 0 8px rgba(239, 68, 68, 0);
        }

        100% {
            transform: scale(1);
            box-shadow: 0 0 0 0 rgba(239, 68, 68, 0);
        }
    }

    .progress-compact {
        height: 6px;
        background-color: #f1f5f9;
        border-radius: 10px;
        overflow: hidden;
    }

    .table-premium thead th {
        text-transform: uppercase;
        font-size: 0.7rem;
        letter-spacing: 0.05em;
        font-weight: 700;
        color: #64748b;
        background: #f8fafc;
        border-top: none;
        padding: 1rem;
    }

    .table-premium tbody td {
        padding: 1.25rem 1rem;
        border-bottom: 1px solid #f1f5f9;
    }

    .action-group {
        display: flex;
        gap: 4px;
        justify-content: center;
    }

    .btn-action-sm {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        font-size: 0.9rem;
        transition: 0.2s;
        border: none;
    }

    .btn-action-sm:hover {
        transform: translateY(-2px);
        filter: brightness(1.1);
    }

    .status-indicator {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
    }
    .card-kpi {
        border-left: 4px solid var(--p-primary);
    }
    /* Print Styles for Grid View */
    @media print {
        body * {
            visibility: hidden;
        }
        #view-grid, #view-grid * {
            visibility: visible;
        }
        #view-grid {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
        .jadwal-page {
            page-break-after: always;
            box-shadow: none !important;
            border: none !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        .no-print {
            display: none !important;
        }
    }
    .jadwal-page {
        background: white;
        padding: 30px;
        margin-bottom: 40px;
        border: 2px solid #000;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        color: #000;
        font-family: 'Inter', sans-serif;
    }
    .jadwal-header {
        display: flex;
        align-items: center;
        margin-bottom: 10px;
    }
    .jadwal-header img {
        width: 100px;
        height: auto;
        margin-right: 20px;
    }
    .jadwal-header .title-area {
        flex-grow: 1;
    }
    .jadwal-header h2 {
        margin: 0;
        font-size: 32px;
        font-weight: bold;
        color: #333;
        letter-spacing: 1px;
    }
    .jadwal-header h3 {
        margin: 0;
        font-size: 20px;
        color: #666;
        font-weight: 500;
    }
    .jadwal-header .kelas-box {
        background: #a5b4fc;
        padding: 10px 40px;
        font-size: 28px;
        font-weight: bold;
        border: 2px solid #000;
        align-self: flex-end;
    }
    .semester-text {
        text-align: right;
        font-weight: 600;
        font-size: 14px;
        margin-bottom: 5px;
        color: #444;
    }
    .jadwal-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 10px;
        border: 2px solid #000;
        -webkit-print-color-adjust: exact; 
        print-color-adjust: exact;
    }
    .jadwal-table th, .jadwal-table td {
        border: 1px solid #000;
        padding: 8px;
    }
    .jadwal-table th {
        background: #c7d2fe;
        font-weight: normal;
        font-size: 18px;
        text-align: center;
        padding: 12px;
    }
    .jadwal-table td.waktu-col {
        width: 120px;
        text-align: center;
        font-size: 14px;
    }
    .jadwal-table td.istirahat-row {
        text-align: center;
        font-weight: normal;
        font-size: 18px;
        padding: 10px;
        letter-spacing: 1px;
    }
    .jadwal-table td.cell-data {
        width: 17%;
        vertical-align: top;
        height: 65px;
    }
    .cell-content {
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    .cell-guru {
        font-size: 10px;
        font-style: normal;
        color: #444;
        margin-bottom: 3px;
        line-height: 1.2;
    }
    .cell-mapel {
        font-weight: 600;
        font-size: 14px;
        text-align: center;
        flex-grow: 1;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .signature-area {
        float: right;
        text-align: center;
        margin-top: 20px;
        width: 300px;
    }
    .signature-area img {
        width: 150px;
        height: auto;
    }
</style>

<div class="pengguna-body">
    <!-- Announcement Bar -->
    <!-- <div class="alert alert-primary border-0 rounded-4 shadow-sm mb-4 d-flex align-items-center justify-content-between pulse-animation" style="background: linear-gradient(90deg, #4f46e5, #818cf8); color: white;">
        <div class="d-flex align-items-center gap-3">
            <div class="bg-white bg-opacity-20 rounded-circle p-2">
                <i class="bi bi-megaphone-fill"></i>
            </div>
            <div>
                <h6 class="fw-bold mb-0">Fitur Baru Tersedia! 🚀</h6>
                <small class="opacity-75">Sekarang Anda bisa membagi kelompok secara otomatis (Heterogen) & Manual Checklist.</small>
            </div>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
    </div> -->

    <!-- Modern Page Header -->
    <?php
    ob_start();
    ?>
    <a href="<?= base_url('akademik/semua_materi') ?>" class="btn-utility text-decoration-none">
        <i class="bi bi-collection-fill text-primary"></i> Bank Materi
    </a>
    <a href="<?= base_url('akademik/semua_kuis') ?>" class="btn-utility text-decoration-none">
        <i class="bi bi-lightning-charge-fill text-warning"></i> Bank Kuis
    </a>
    <?php
    $header_actions = ob_get_clean();

    $this->load->view('components/header', [
        'title' => 'Dashboard Akademik',
        'subtitle' => 'Selamat datang kembali, <b>' . $this->session->userdata('nama') . '</b>. Pantau progres akademik hari ini.',
        'actions' => $header_actions
    ]);
    ?>
    
    <?php if (!$is_guru_view): ?>
    <!-- Mini KPI Section (Prioritas Utama) -->
    <?php if (isset($user_stats)): ?>
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="mini-stat-card shadow-sm">
                    <div class="stat-icon-sm bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-qr-code-scan"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block extra-small fw-bold text-uppercase">Absensi</small>
                        <span class="fw-bold text-dark"><?= $user_stats['absensi_percent'] ?>%</span>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="mini-stat-card shadow-sm">
                    <div class="stat-icon-sm bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-star-half"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block extra-small fw-bold text-uppercase">Nilai</small>
                        <span class="fw-bold text-dark"><?= $user_stats['nilai_percent'] ?>%</span>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="mini-stat-card shadow-sm">
                    <div class="stat-icon-sm bg-success bg-opacity-10 text-success">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block extra-small fw-bold text-uppercase">Total Jadwal</small>
                        <span class="fw-bold text-dark"><?= $user_stats['total_jadwal'] ?></span>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="mini-stat-card shadow-sm">
                    <div class="stat-icon-sm bg-info bg-opacity-10 text-info">
                        <i class="bi bi-check2-all"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block extra-small fw-bold text-uppercase">Selesai</small>
                        <span class="fw-bold text-dark"><?= $user_stats['absensi_filled_count'] ?></span>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Mini KPI Section (Live Kuis Activity) -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-6">
                <div class="mini-stat-card shadow-sm" style="border-left: 4px solid var(--p-warning);">
                    <div class="stat-icon-sm bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block extra-small fw-bold text-uppercase">Siswa Sedang Kuis</small>
                        <span class="fw-bold text-dark fs-5"><?= isset($total_siswa_kuis) ? $total_siswa_kuis : 0 ?></span>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-6">
                <div class="mini-stat-card shadow-sm" style="border-left: 4px solid var(--p-info);">
                    <div class="stat-icon-sm bg-info bg-opacity-10 text-info">
                        <i class="bi bi-journal-code"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block extra-small fw-bold text-uppercase">Mapel Sedang Kuis</small>
                        <span class="fw-bold text-dark fs-5"><?= isset($total_mapel_kuis) ? $total_mapel_kuis : 0 ?></span>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

        <div class="row align-items-stretch mb-3">
            <!-- Kolom Kiri: Laporan SSP & Kuis Reguler -->
            <div class="col-lg-12 d-flex flex-column">
                <!-- SSP Summary Trigger Button -->
                <?php if ($is_guru_view && !empty($ssp_summary)): ?>
                    <div class="p-card shadow-sm border-0 d-flex align-items-center justify-content-between <?= !empty($active_regular_quizzes) ? 'mb-3' : 'mb-0' ?> p-2 p-md-3" style="border-left: 4px solid var(--p-success); background: #f8fafc;">
                        <div class="me-2">
                            <h6 class="fw-bold text-dark mb-0" style="font-size: 0.9rem;"><i class="bi bi-shield-check text-success me-1"></i> <span class="d-none d-md-inline">Laporan Syarat Standar Penilaian (SSP)</span><span class="d-inline d-md-none">Laporan SSP</span></h6>
                            <p class="text-muted mb-0 d-none d-md-block" style="font-size: 0.75rem; margin-top: 2px;">Klik tombol di samping untuk melihat detail laporan pencapaian nilai siswa sesuai standar SMAN 4.</p>
                        </div>
                        <button type="button" class="btn btn-sm btn-success text-white fw-bold rounded-pill shadow-sm px-3 flex-shrink-0" data-bs-toggle="modal" data-bs-target="#sspModal" style="font-size: 0.8rem;">
                            <i class="bi bi-search me-1 d-none d-md-inline"></i> Laporan
                        </button>
                    </div>

                    <!-- Modal SSP -->
                    <div class="modal fade" id="sspModal" tabindex="-1" aria-labelledby="sspModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                            <div class="modal-content border-0 shadow">
                                <div class="modal-header bg-success text-white border-0">
                                    <div>
                                        <h5 class="modal-title fw-bold mb-0" id="sspModalLabel"><i class="bi bi-shield-check me-2"></i> Laporan Syarat Standar Penilaian (SSP)</h5>
                                        <small class="text-white-50">Siswa dengan nilai &ge;90 minimal 10 Orang, Rerata minimal 83</small>
                                    </div>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body bg-light">
                                    <div class="row g-2">
                                        <?php foreach ($ssp_summary as $ssp): ?>
                                            <div class="col-12 col-sm-6 col-md-4 col-xl-3">
                                                <div class="p-2 bg-white border rounded shadow-sm h-100 d-flex flex-column justify-content-between" style="border-color: #e2e8f0 !important;">
                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                        <span class="badge bg-primary bg-opacity-10 text-primary fw-bold px-2 py-1" style="font-size: 0.75rem; border-radius: 6px;">
                                                            <?= htmlspecialchars($ssp['kelas']) ?>
                                                        </span>
                                                        <?php if ($ssp['jumlah_siswa'] == 0 || $ssp['rerata'] == 0): ?>
                                                            <span class="badge bg-light text-muted border fw-normal" style="font-size: 0.65rem;"><i class="bi bi-hourglass-bottom"></i> Menunggu</span>
                                                        <?php elseif ($ssp['is_sesuai']): ?>
                                                            <span class="badge bg-success fw-normal" style="font-size: 0.65rem;"><i class="bi bi-check-circle-fill"></i> Sesuai</span>
                                                        <?php else: ?>
                                                            <span class="badge bg-danger fw-normal" style="font-size: 0.65rem;"><i class="bi bi-x-circle-fill"></i> Tdk Sesuai</span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="d-flex justify-content-between align-items-center text-muted" style="font-size: 0.7rem;">
                                                        <span class="d-flex align-items-center"><i class="bi bi-arrow-up-circle me-1 text-success"></i> >90: <strong class="text-dark ms-1"><?= $ssp['nilai_90_keatas'] ?></strong></span>
                                                        <span class="d-flex align-items-center"><i class="bi bi-calculator me-1 text-info"></i> Rerata: <strong class="text-dark ms-1"><?= $ssp['jumlah_siswa'] > 0 && $ssp['rerata'] > 0 ? number_format($ssp['rerata'], 2, ',', '.') : '-' ?></strong></span>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <div class="modal-footer border-0 bg-white">
                                    <button type="button" class="btn btn-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Tutup</button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <!-- Kolom Bawah: Kuis Reguler Aktif -->
            <div class="col-lg-12 d-flex flex-column">
                <!-- Active Regular Quizzes Section -->
                <?php if (!empty($active_regular_quizzes)): ?>
                    <div class="mb-0 d-flex flex-column h-100">
                        <div style="min-height: 65px;">
                            <h6 class="fw-bold text-dark mb-1"><i class="bi bi-journal-check text-warning me-2"></i> Kuis
                                Reguler Sedang Dikerjakan</h6>
                            <p class="text-muted small mb-3">Pantau progres kuis reguler yang sedang aktif dikerjakan siswa.
                            </p>
                        </div>

                        <div class="p-card shadow-sm border-0 p-0 flex-grow-1"
                            style="border-top: 3px solid var(--p-warning);">
                            <div class="table-responsive">
                                <table class="table table-hover table-borderless align-middle mb-0"
                                    style="font-size: 0.85rem;">
                                    <thead class="bg-light">
                                        <tr>
                                            <th class="ps-4">Judul Kuis</th>
                                            <th>Mata Pelajaran (Kelas)</th>
                                            <th class="text-center">Token</th>
                                            <th class="text-center">Siswa Aktif</th>
                                            <th class="text-end pe-4">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($active_regular_quizzes as $rq): ?>
                                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                                <td class="ps-4">
                                                    <span
                                                        class="badge bg-warning text-dark rounded-pill px-2 py-1 extra-small fw-bold mb-1 d-inline-block"><i
                                                            class="bi bi-clock-history small me-1"></i> AKTIF</span><br>
                                                    <strong class="text-dark"><?= htmlspecialchars($rq->kuis_judul) ?></strong><br>
                                                    <small class="text-muted"><i class="bi bi-calendar-event me-1"></i> <?= isset($rq->waktu_mulai) ? date('d M Y, H:i', strtotime($rq->waktu_mulai)) : 'Waktu tidak ditentukan' ?> - <?= isset($rq->waktu_selesai) ? date('H:i', strtotime($rq->waktu_selesai)) : 'Selesai' ?></small>
                                                </td>
                                                <td>
                                                    <span class="text-muted"><i class="bi bi-journal-text me-1"></i>
                                                        <?= $rq->nama_mapel ?></span><br>
                                                    <small class="text-muted fw-bold"><?= $rq->rombel_nama ?></small><br>
                                                    <small class="text-muted"><i class="bi bi-person me-1"></i> <?= htmlspecialchars($rq->guru_namalengkap ?? 'Guru Tidak Diketahui') ?></small>
                                                </td>
                                                <td class="text-center">
                                                    <?php if (!empty($rq->token)): ?>
                                                        <span class="badge rounded-pill px-3 py-2 fw-bold"
                                                            style="background:#fef3c7;color:#92400e;border:1.5px solid #fcd34d;font-size:0.9rem;letter-spacing:2px;font-family:monospace;"
                                                            title="Token kuis">
                                                            <i class="bi bi-key-fill me-1"></i><?= htmlspecialchars(strtoupper($rq->token)) ?>
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="badge bg-light text-muted rounded-pill px-3 py-2" style="font-size:0.78rem;">
                                                            <i class="bi bi-unlock me-1"></i>Tanpa Token
                                                        </span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-center">
                                                    <button type="button"
                                                        class="btn btn-sm bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold border-0 btn-lihat-siswa-kuis"
                                                        data-kuis-id="<?= (int) $rq->id ?>"
                                                        title="Klik untuk melihat daftar siswa yang sedang ujian">
                                                        <i class="bi bi-person-workspace me-1"></i>
                                                        <?= (int) $rq->total_peserta_aktif ?> Siswa
                                                    </button>
                                                </td>
                                                <td class="text-end pe-4">
                                                    <a href="<?= base_url('akademik/lihat_hasil_kuis/' . $rq->id) ?>"
                                                        class="btn btn-sm btn-warning text-dark rounded-pill fw-bold px-3">
                                                        Pantau <i class="bi bi-arrow-right ms-1"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>

                                </table>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>


        <!-- Quick Actions Grid -->
        <?php if (!$is_guru_view): ?>
            <div class="row g-3 mb-3">
                <div class="col-6 col-md-3">
                    <a href="<?= base_url('akademik/mapel') ?>" class="p-card mini-stat-card text-decoration-none w-100">
                        <div class="stat-icon-sm bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-book-half"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-0" style="font-size: 0.9rem;">Mapel</h6>
                            <small class="text-muted" style="font-size: 0.75rem;">Kelola Kurikulum</small>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="<?= base_url('akademik/jadwal') ?>" class="p-card mini-stat-card text-decoration-none w-100">
                        <div class="stat-icon-sm bg-info bg-opacity-10 text-info">
                            <i class="bi bi-calendar-check-fill"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-0" style="font-size: 0.9rem;">Jadwal</h6>
                            <small class="text-muted" style="font-size: 0.75rem;">Akses Kelas</small>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="<?= base_url('rombel') ?>" class="p-card mini-stat-card text-decoration-none w-100">
                        <div class="stat-icon-sm bg-success bg-opacity-10 text-success">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-0" style="font-size: 0.9rem;">Rombel</h6>
                            <small class="text-muted" style="font-size: 0.75rem;">Grouping Kelas</small>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="<?= base_url('akademik/absensi_mapel') ?>" target="_blank" class="p-card mini-stat-card text-decoration-none w-100">
                        <div class="stat-icon-sm bg-dark bg-opacity-10 text-dark">
                            <i class="bi bi-qr-code"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-0" style="font-size: 0.9rem;">Scan Absen</h6>
                            <small class="text-muted" style="font-size: 0.75rem;">Public Form</small>
                        </div>
                    </a>
                </div>
            </div>
        <?php endif; ?>

        <!-- Jadwal Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="p-card shadow-sm border-0">
                    <div
                        class="p-4 bg-white border-bottom d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                        <div>
                            <h5 class="fw-bold mb-1 text-dark"><i class="bi bi-calendar3 text-primary me-2"></i>Jadwal
                                Pelajaran</h5>
                            <p class="text-muted small mb-0">
                                <?= $is_guru_view ? 'Daftar mata pelajaran & kelas yang Anda ampu' : 'Seluruh jadwal pelajaran aktif' ?>
                                <?php if (!empty($selected_kelas)): ?>
                                    <span class="fw-bold text-primary">- difilter menurut kelas</span>
                                <?php endif; ?>
                            </p>
                        </div>
                        <div class="d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center gap-2">
                            <form method="get" action="<?= base_url('akademik') ?>"
                                class="d-flex align-items-center gap-2 w-100 m-0">
                                <div class="input-group input-group-sm shadow-sm w-100" style="border-radius: 50px; overflow: hidden; border: 1px solid #e2e8f0;">
                                    <span class="input-group-text bg-light border-0 text-muted fw-bold px-3">Kelas</span>
                                    <select name="kelas" id="filter-kelas" class="form-select border-0 fw-semibold bg-white" onchange="this.form.submit()" style="box-shadow: none;">
                                        <option value="">Semua Kelas</option>
                                        <?php if (!empty($kelas_options)): ?>
                                            <?php foreach ($kelas_options as $kelas): ?>
                                                <option value="<?= $kelas->rombel_id ?>" <?= (string) $selected_kelas === (string) $kelas->rombel_id ? 'selected' : '' ?>>
                                                    <?= html_escape($kelas->rombel_nama) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                    <?php if (!empty($selected_kelas)): ?>
                                        <a href="<?= base_url('akademik') ?>" class="btn btn-light border-0 text-danger" title="Reset filter" style="background: white;">
                                            <i class="bi bi-x-circle-fill"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </form>
                            <a href="<?= base_url('akademik/semua_kuis') ?>"
                                class="btn btn-sm btn-danger rounded-pill px-3 fw-bold text-nowrap mt-2 mt-sm-0">
                                <i class="bi bi-lightning-fill me-1"></i> Semua Kuis
                            </a>
                            <a href="<?= base_url('akademik/jadwal_guru') ?>"
                                class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold text-nowrap mt-2 mt-sm-0">
                                <i class="bi bi-calendar-week me-1"></i> Rekap Jadwal Guru
                            </a>
                            <?php if ($level == 'administrator'): ?>
                                <a href="<?= base_url('akademik/jadwal') ?>"
                                    class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-bold text-nowrap mt-2 mt-sm-0">
                                    Kelola Jadwal
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- RESPONSIVE CARD VIEW FOR GURU (HP, TAB, CHROMEBOOK, LAPTOP) -->
                    <?php if ($is_guru_view): ?>
                        <?php
                        // Gabungkan jadwal mapel yang sama pada kelas yang sama agar kartu ringkas
                        $guru_cards = [];
                        foreach ($jadwal as $j) {
                            $is_special = stripos($j->nama_mapel, 'Pembiasaan') !== false || stripos($j->nama_mapel, 'PPP') !== false || stripos($j->nama_mapel, 'Keputrian') !== false;
                            $key = $is_special ? ($j->rombel_id . '_' . $j->mapel_id . '_' . $j->hari) : ($j->rombel_id . '_' . $j->mapel_id);
                            $sesi_label = !empty($j->hari) ? ($j->hari . (!empty($j->jam_mulai) ? ' ' . substr($j->jam_mulai, 0, 5) . '–' . substr($j->jam_selesai, 0, 5) : '')) : '';
                            if (!isset($guru_cards[$key])) {
                                $clone = clone $j;
                                $clone->sesi_labels = $sesi_label ? [$sesi_label] : [];
                                if (!empty($j->hari_2)) {
                                    $clone->sesi_labels[] = $j->hari_2 . (!empty($j->jam_mulai_2) ? ' ' . substr($j->jam_mulai_2, 0, 5) . '–' . substr($j->jam_selesai_2, 0, 5) : '');
                                }
                                $guru_cards[$key] = $clone;
                            } else {
                                if ($sesi_label && !in_array($sesi_label, $guru_cards[$key]->sesi_labels)) {
                                    $guru_cards[$key]->sesi_labels[] = $sesi_label;
                                }
                                if ($j->has_nilai > 0 && $guru_cards[$key]->has_nilai == 0) {
                                    $guru_cards[$key]->id = $j->id;
                                    $guru_cards[$key]->has_nilai = $j->has_nilai;
                                } elseif ($j->has_nilai > 0) {
                                    $guru_cards[$key]->has_nilai = max($guru_cards[$key]->has_nilai, $j->has_nilai);
                                }
                                $guru_cards[$key]->jml_absen = max($guru_cards[$key]->jml_absen, $j->jml_absen);
                            }
                        }

                        $day_order = ['Senin' => 1, 'Selasa' => 2, 'Rabu' => 3, 'Kamis' => 4, 'Jumat' => 5, 'Sabtu' => 6, 'Minggu' => 7];
                        usort($guru_cards, function ($a, $b) use ($day_order) {
                            $cmp_kelas = strnatcasecmp((string) ($a->rombel_nama ?? ''), (string) ($b->rombel_nama ?? ''));
                            if ($cmp_kelas !== 0) {
                                return $cmp_kelas;
                            }
                            $cmp_mapel = strnatcasecmp((string) ($a->nama_mapel ?? ''), (string) ($b->nama_mapel ?? ''));
                            if ($cmp_mapel !== 0) {
                                return $cmp_mapel;
                            }
                            $da = $day_order[$a->hari ?? ''] ?? 99;
                            $db = $day_order[$b->hari ?? ''] ?? 99;
                            return $da <=> $db;
                        });
                        ?>
                        <div class="p-3 p-md-4 pt-3">
                            <div class="d-flex flex-column flex-md-row justify-content-between align-items-stretch align-items-md-center gap-2 mb-3">
                                <ul class="nav nav-pills gap-2 no-print" id="guruViewTab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active rounded-pill fw-bold px-3 py-2" id="guru-cards-tab" data-bs-toggle="pill" data-bs-target="#guru-view-cards" type="button" role="tab">
                                            <i class="bi bi-grid-fill me-1"></i> Kartu Kelas Saya
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link rounded-pill fw-bold px-3 py-2" id="guru-grid-tab" data-bs-toggle="pill" data-bs-target="#guru-view-grid" type="button" role="tab">
                                            <i class="bi bi-calendar3 me-1"></i> Jadwal Mingguan
                                        </button>
                                    </li>
                                </ul>
                                <div class="input-group input-group-sm shadow-sm" style="max-width: 300px; border-radius: 50px; overflow: hidden; border: 1px solid #e2e8f0;">
                                    <span class="input-group-text bg-white border-0 text-muted ps-3"><i class="bi bi-search"></i></span>
                                    <input type="text" id="searchGuruJadwal" class="form-control border-0 bg-white" placeholder="Cari mapel, kelas, atau hari..." style="box-shadow: none;">
                                </div>
                            </div>

                            <div class="tab-content">
                                <!-- Tab 1: Kartu Kelas & Mapel (Mobile/Tab/Chromebook/Laptop Friendly) -->
                                <div class="tab-pane fade show active" id="guru-view-cards" role="tabpanel">
                                    <?php if (!empty($guru_cards)): ?>
                                        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3" id="guruCardsContainer">
                                            <?php foreach ($guru_cards as $j): ?>
                                                <?php
                                                $absen_prog = min(100, round(($j->jml_absen / 21) * 100));
                                                $is_ppp = stripos($j->nama_mapel, 'Pembiasaan') !== false || stripos($j->nama_mapel, 'PPP') !== false;
                                                $search_str = strtolower($j->nama_mapel . ' ' . $j->rombel_nama . ' ' . implode(' ', $j->sesi_labels));
                                                ?>
                                                <div class="col guru-jadwal-card" data-search="<?= htmlspecialchars($search_str) ?>">
                                                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden" style="border: 1px solid #e2e8f0 !important;">
                                                        <div class="px-3 py-2" style="background: linear-gradient(135deg, #eff6ff 0%, #e0f2fe 100%); border-bottom: 1px solid #bae6fd; color: #0f172a;">
                                                            <div class="d-flex justify-content-between align-items-center gap-2">
                                                                <div class="d-flex align-items-center gap-2 overflow-hidden">
                                                                    <span class="rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px; background: rgba(14, 165, 233, 0.14);">
                                                                        <i class="bi bi-door-open-fill fs-5 text-primary"></i>
                                                                    </span>
                                                                    <div class="overflow-hidden">
                                                                        <div class="fw-bold text-dark text-truncate" style="font-size: 1.25rem; line-height: 1.15; letter-spacing: -0.3px;">
                                                                            <?= htmlspecialchars($j->rombel_nama) ?>
                                                                        </div>
                                                                        <div class="fw-semibold text-primary text-truncate" style="font-size: 0.85rem; line-height: 1.2;" title="<?= htmlspecialchars($j->nama_mapel) ?>">
                                                                            <?= htmlspecialchars($j->nama_mapel) ?>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <?php if (!$is_ppp): ?>
                                                                    <span class="badge <?= $j->has_nilai > 0 ? 'bg-success' : 'bg-warning text-dark' ?> rounded-pill px-2.5 py-1 fw-bold shadow-sm flex-shrink-0" style="font-size: 0.7rem;">
                                                                        <?= $j->has_nilai > 0 ? 'Nilai Terisi' : 'Belum Nilai' ?>
                                                                    </span>
                                                                <?php else: ?>
                                                                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill px-2.5 py-1 fw-bold flex-shrink-0" style="font-size: 0.7rem;">PPP</span>
                                                                <?php endif; ?>
                                                            </div>
                                                            <?php if (!empty($j->sesi_labels)): ?>
                                                                <div class="d-flex flex-wrap gap-1 mt-2">
                                                                    <?php foreach ($j->sesi_labels as $sl): ?>
                                                                        <span class="badge bg-white bg-opacity-75 text-dark border border-primary border-opacity-10 fw-medium" style="font-size: 0.68rem;">
                                                                            <i class="bi bi-clock text-primary me-1"></i><?= htmlspecialchars($sl) ?>
                                                                        </span>
                                                                    <?php endforeach; ?>
                                                                </div>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div class="card-body p-3 d-flex flex-column">
                                                            <?php
                                                            $wali_nama = !empty($j->wali_nama) ? $j->wali_nama : 'Belum Diatur';
                                                            $wali_foto = (!empty($j->wali_foto) && file_exists('./assets/foto_guru/' . $j->wali_foto))
                                                                ? base_url('assets/foto_guru/' . $j->wali_foto)
                                                                : base_url('assets/foto_siswa/Default.jpg');
                                                            $bk_nama = !empty($j->bk_nama) ? $j->bk_nama : 'Belum Diatur';
                                                            $bk_foto = (!empty($j->bk_foto) && file_exists('./assets/foto_guru/' . $j->bk_foto))
                                                                ? base_url('assets/foto_guru/' . $j->bk_foto)
                                                                : base_url('assets/foto_siswa/Default.jpg');
                                                            ?>
                                                            <div class="row g-2 mb-2">
                                                                <div class="col-6 d-flex align-items-center gap-2 overflow-hidden">
                                                                    <img src="<?= $wali_foto ?>" alt="Wali Kelas" class="rounded-circle object-fit-cover flex-shrink-0" width="28" height="28" style="border: 1.5px solid #cbd5e1;">
                                                                    <div class="overflow-hidden">
                                                                        <div class="text-muted" style="font-size: 0.65rem; line-height: 1.1;">Wali Kelas</div>
                                                                        <div class="fw-semibold text-dark text-truncate" style="font-size: 0.75rem;" title="<?= htmlspecialchars($wali_nama) ?>"><?= htmlspecialchars($wali_nama) ?></div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-6 d-flex align-items-center gap-2 overflow-hidden">
                                                                    <img src="<?= $bk_foto ?>" alt="Guru BK" class="rounded-circle object-fit-cover flex-shrink-0" width="28" height="28" style="border: 1.5px solid #cbd5e1;">
                                                                    <div class="overflow-hidden">
                                                                        <div class="text-muted" style="font-size: 0.65rem; line-height: 1.1;">Guru BK</div>
                                                                        <div class="fw-semibold text-dark text-truncate" style="font-size: 0.75rem;" title="<?= htmlspecialchars($bk_nama) ?>"><?= htmlspecialchars($bk_nama) ?></div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <?php if ($is_ppp): ?>
                                                                <div class="p-2 bg-light rounded-3 text-center text-muted small fst-italic mb-3 mt-auto">
                                                                    Kegiatan Pembiasaan Positif Pagi (PPP)
                                                                </div>
                                                                <?php
                                                                $hari_ini_num = date('N');
                                                                $is_hari_aktif = ($hari_ini_num <= 5);
                                                                $days_map = [1=>'Senin', 2=>'Selasa', 3=>'Rabu', 4=>'Kamis', 5=>'Jumat', 6=>'Sabtu', 7=>'Minggu'];
                                                                if (!empty($j->hari) && $j->hari != $days_map[$hari_ini_num]) {
                                                                    $is_hari_aktif = false;
                                                                }
                                                                ?>
                                                                <a href="<?= $is_hari_aktif ? base_url('absensi_ppp/kelola/' . $j->id) : 'javascript:void(0);' ?>"
                                                                   class="btn btn-primary rounded-pill fw-bold w-100 py-2 <?= !$is_hari_aktif ? 'disabled opacity-50' : '' ?>">
                                                                    <i class="bi bi-clipboard2-check me-1"></i> Rekap Absen PPP
                                                                </a>
                                                            <?php else: ?>
                                                                <div class="bg-light p-2 rounded-3 mb-3">
                                                                    <div class="d-flex justify-content-between mb-1">
                                                                        <small class="fw-bold text-muted" style="font-size: 0.7rem;">Absensi: <?= (int)$j->jml_absen ?>/21</small>
                                                                        <small class="fw-bold <?= $absen_prog >= 80 ? 'text-success' : 'text-primary' ?>" style="font-size: 0.7rem;"><?= $absen_prog ?>%</small>
                                                                    </div>
                                                                    <div class="progress-compact">
                                                                        <div class="progress-bar <?= $absen_prog >= 80 ? 'bg-success' : 'bg-primary' ?>" style="width: <?= $absen_prog ?>%"></div>
                                                                    </div>
                                                                </div>

                                                                <div class="row g-2 mt-auto">
                                                                    <div class="col-6">
                                                                        <a href="<?= base_url('akademik/proses_absen/' . $j->id) ?>" class="btn btn-primary btn-sm w-100 rounded-3 fw-semibold py-2 d-flex align-items-center justify-content-center gap-1">
                                                                            <i class="bi bi-qr-code-scan"></i> <span>Absen</span>
                                                                        </a>
                                                                    </div>
                                                                    <div class="col-6">
                                                                        <a href="<?= base_url('akademik/rekap_nilai/' . $j->id) ?>" class="btn btn-warning text-dark btn-sm w-100 rounded-3 fw-semibold py-2 d-flex align-items-center justify-content-center gap-1">
                                                                            <i class="bi bi-star-fill"></i> <span>Nilai</span>
                                                                        </a>
                                                                    </div>
                                                                    <div class="col-6">
                                                                        <a href="<?= base_url('akademik/materi/' . $j->id) ?>" class="btn btn-info text-white btn-sm w-100 rounded-3 fw-semibold py-2 d-flex align-items-center justify-content-center gap-1">
                                                                            <i class="bi bi-journal-bookmark"></i> <span>Materi</span>
                                                                        </a>
                                                                    </div>
                                                                    <div class="col-6">
                                                                        <a href="<?= base_url('akademik/kuis/' . $j->id) ?>" class="btn btn-danger btn-sm w-100 rounded-3 fw-semibold py-2 d-flex align-items-center justify-content-center gap-1">
                                                                            <i class="bi bi-lightning-fill"></i> <span>Kuis</span>
                                                                        </a>
                                                                    </div>
                                                                    <div class="col-6">
                                                                        <a href="<?= base_url('akademik/rekap_absen/' . $j->id) ?>" class="btn btn-outline-success btn-sm w-100 rounded-3 fw-semibold py-2 d-flex align-items-center justify-content-center gap-1">
                                                                            <i class="bi bi-clipboard2-check"></i> <span>Rekap</span>
                                                                        </a>
                                                                    </div>
                                                                    <div class="col-6">
                                                                        <a href="<?= base_url('akademik/kelompok/' . $j->id) ?>" class="btn btn-outline-primary btn-sm w-100 rounded-3 fw-semibold py-2 d-flex align-items-center justify-content-center gap-1">
                                                                            <i class="bi bi-people-fill"></i> <span>Kelompok</span>
                                                                        </a>
                                                                    </div>
                                                                    <div class="col-6">
                                                                        <a href="<?= base_url('akademik/portofolio_pembelajaran/' . $j->id) ?>" class="btn btn-outline-dark btn-sm w-100 rounded-3 fw-semibold py-2 d-flex align-items-center justify-content-center gap-1">
                                                                            <i class="bi bi-briefcase"></i> <span>Portofolio</span>
                                                                        </a>
                                                                    </div>
                                                                    <div class="col-6">
                                                                        <a href="<?= base_url('akademik/detail_jadwal/' . $j->id) ?>" class="btn btn-outline-secondary btn-sm w-100 rounded-3 fw-semibold py-2 d-flex align-items-center justify-content-center gap-1">
                                                                            <i class="bi bi-search"></i> <span>Detail</span>
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                        <script>
                                            document.addEventListener('DOMContentLoaded', function() {
                                                var inp = document.getElementById('searchGuruJadwal');
                                                if (inp) {
                                                    inp.addEventListener('input', function() {
                                                        var q = this.value.toLowerCase().trim();
                                                        document.querySelectorAll('.guru-jadwal-card').forEach(function(card) {
                                                            var txt = card.getAttribute('data-search') || '';
                                                            card.style.display = txt.indexOf(q) !== -1 ? '' : 'none';
                                                        });
                                                    });
                                                }
                                            });
                                        </script>
                                    <?php else: ?>
                                        <div class="text-center py-5">
                                            <i class="bi bi-calendar-x display-4 text-muted opacity-25"></i>
                                            <p class="text-muted mt-3 small">Belum ada jadwal yang tersedia untuk Anda.</p>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <!-- Tab 2: Jadwal Mingguan Ringkas -->
                                <div class="tab-pane fade" id="guru-view-grid" role="tabpanel">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <small class="text-muted">Geser tabel ke samping pada layar kecil untuk melihat hari Senin–Jumat.</small>
                                        <a href="<?= base_url('akademik/jadwal_guru') ?>" class="btn btn-primary btn-sm rounded-pill px-3 fw-bold">
                                            <i class="bi bi-printer-fill me-1"></i> Cetak 1 Halaman A4
                                        </a>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-sm align-middle text-center mb-0" style="min-width: 680px; font-size: 0.78rem;">
                                            <thead class="table-light">
                                                <tr>
                                                    <th style="width: 110px;">Jam</th>
                                                    <?php foreach ($hari_list as $h): ?>
                                                        <th><?= $h ?></th>
                                                    <?php endforeach; ?>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($time_slots as $slot_idx => $ts): ?>
                                                    <tr>
                                                        <td class="bg-light fw-bold">
                                                            Jam <?= $slot_idx ?>
                                                            <div class="text-muted fw-normal" style="font-size: 0.68rem;">
                                                                <?= $ts['start'] ?>–<?= $ts['end'] ?><br>(Jum: <?= $ts['j_start'] ?>–<?= $ts['j_end'] ?>)
                                                            </div>
                                                        </td>
                                                        <?php foreach ($hari_list as $h): ?>
                                                            <?php
                                                            $s_start = strtotime(str_replace('.', ':', $h === 'Jumat' ? $ts['j_start'] : $ts['start']));
                                                            $s_end = strtotime(str_replace('.', ':', $h === 'Jumat' ? $ts['j_end'] : $ts['end']));
                                                            $found_item = null;
                                                            foreach ($jadwal as $jj) {
                                                                $sessions = [['hari' => $jj->hari, 'jm' => $jj->jam_mulai, 'js' => $jj->jam_selesai]];
                                                                if (!empty($jj->hari_2)) {
                                                                    $sessions[] = ['hari' => $jj->hari_2, 'jm' => $jj->jam_mulai_2, 'js' => $jj->jam_selesai_2];
                                                                }
                                                                foreach ($sessions as $ss) {
                                                                    if ($ss['hari'] === $h && !empty($ss['jm']) && !empty($ss['js'])) {
                                                                        $jm = strtotime($ss['jm']);
                                                                        $js = strtotime($ss['js']);
                                                                        if ($jm < ($s_end - 60) && $js > ($s_start + 60)) {
                                                                            $found_item = $jj;
                                                                            break 2;
                                                                        }
                                                                    }
                                                                }
                                                            }
                                                            ?>
                                                            <td>
                                                                <?php if ($found_item): ?>
                                                                    <div class="p-1 rounded bg-primary bg-opacity-10">
                                                                        <div class="fw-bold text-primary"><?= htmlspecialchars($found_item->rombel_nama) ?></div>
                                                                        <div class="text-dark" style="font-size: 0.72rem;"><?= htmlspecialchars($found_item->nama_mapel) ?></div>
                                                                    </div>
                                                                <?php else: ?>
                                                                    <span class="text-muted opacity-25">-</span>
                                                                <?php endif; ?>
                                                            </td>
                                                        <?php endforeach; ?>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="<?= $is_guru_view ? 'd-none' : '' ?>">
                        <!-- Tabs for View Mode -->
                        <ul class="nav nav-pills mb-4 gap-2 no-print p-4 pb-0 align-items-center" id="jadwalViewTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active rounded-pill fw-bold px-4" id="list-tab" data-bs-toggle="pill" data-bs-target="#view-list" type="button" role="tab" aria-selected="true"><i class="bi bi-list-ul me-2"></i>Tampilan List</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link rounded-pill fw-bold px-4" id="grid-tab" data-bs-toggle="pill" data-bs-target="#view-grid" type="button" role="tab" aria-selected="false"><i class="bi bi-grid-3x3 me-2"></i>Tampilan Cetak / Grid</button>
                            </li>
                            <li class="nav-item ms-md-auto" role="presentation">
                                <a href="<?= base_url('akademik/jadwal_guru') ?>" class="btn btn-outline-primary rounded-pill fw-bold px-3 shadow-sm" style="font-size: 0.88rem;">
                                    <i class="bi bi-calendar-week me-1"></i> Rekap Jadwal Guru (1 Halaman)
                                </a>
                            </li>
                        </ul>
                        
                        <div class="tab-content" id="jadwalViewTabContent">
                            <div class="tab-pane fade show active p-4 pt-0" id="view-list" role="tabpanel" aria-labelledby="list-tab">
                                <div class="accordion accordion-flush" id="accordionRombel">
                            <?php if (!empty($jadwal)): ?>
                                <?php 
                                $grouped_jadwal = [];
                                foreach ($jadwal as $j) {
                                    $grouped_jadwal[$j->rombel_nama][] = $j;
                                }
                                
                                // Urutkan nama kelas secara natural (X-1, XI-1, XII-11)
                                uksort($grouped_jadwal, 'strnatcmp');
                                $sorted_grouped = $grouped_jadwal;
                                
                                $acc_idx = 0;
                                foreach ($sorted_grouped as $rombel_nama => $mapels):

                                    $acc_idx++;
                                    $collapse_id = "collapseRombel" . $acc_idx;

                                    // Gabungkan jadwal mapel yang sama & guru sama untuk tampilan List
                                    $display_mapels = [];
                                    foreach ($mapels as $m_item) {
                                        $is_special = stripos($m_item->nama_mapel, 'Pembiasaan') !== false || stripos($m_item->nama_mapel, 'PPP') !== false || stripos($m_item->nama_mapel, 'Keputrian') !== false;
                                        $m_key = $is_special ? ($m_item->mapel_id . '_' . $m_item->guru_id . '_' . $m_item->hari) : ($m_item->mapel_id . '_' . $m_item->guru_id);
                                        if (!isset($display_mapels[$m_key])) {
                                            $display_mapels[$m_key] = clone $m_item;
                                        } else {
                                            if ($m_item->has_nilai > 0 && $display_mapels[$m_key]->has_nilai == 0) {
                                                $display_mapels[$m_key]->id = $m_item->id;
                                                $display_mapels[$m_key]->has_nilai = $m_item->has_nilai;
                                            } elseif ($m_item->has_nilai > 0) {
                                                $display_mapels[$m_key]->has_nilai = max($display_mapels[$m_key]->has_nilai, $m_item->has_nilai);
                                            }
                                            $display_mapels[$m_key]->jml_absen = max($display_mapels[$m_key]->jml_absen, $m_item->jml_absen);
                                        }
                                    }
                                    $display_mapels = array_values($display_mapels);
                                ?>
                                <div class="accordion-item border-0 mb-3 shadow-sm p-card" style="border-radius: 16px; overflow: hidden; background: white;">
                                    <h2 class="accordion-header" id="heading<?= $acc_idx ?>">
                                        <button class="accordion-button collapsed fw-bold py-3 px-4 text-dark bg-white" type="button" data-bs-toggle="collapse" data-bs-target="#<?= $collapse_id ?>" aria-expanded="false" aria-controls="<?= $collapse_id ?>" style="box-shadow: none;">
                                            <div class="d-flex align-items-center justify-content-between w-100 pe-3">
                                                <div class="d-flex align-items-center gap-3">
                                                    <div class="bg-primary bg-opacity-10 text-primary p-2 rounded">
                                                        <i class="bi bi-inboxes-fill fs-5"></i>
                                                    </div>
                                                    <div>
                                                        <h5 class="fw-bold mb-0 text-dark"><?= htmlspecialchars($rombel_nama) ?>
                                                        </h5>
                                                        <small class="text-muted"><i class="bi bi-book me-1"></i> <?= count($display_mapels) ?> Mata Pelajaran</small>
                                                    </div>
                                                </div>
                                                
                                                <?php
                                                    $wali_nama = !empty($mapels[0]->wali_nama) ? htmlspecialchars($mapels[0]->wali_nama) : 'Belum Diatur';
                                                    $wali_foto = !empty($mapels[0]->wali_foto) && file_exists('./assets/foto_guru/' . $mapels[0]->wali_foto) ? base_url('assets/foto_guru/' . $mapels[0]->wali_foto) : base_url('assets/foto_siswa/Default.jpg');
                                                    $bk_nama = !empty($mapels[0]->bk_nama) ? htmlspecialchars($mapels[0]->bk_nama) : 'Belum Diatur';
                                                    $bk_foto = !empty($mapels[0]->bk_foto) && file_exists('./assets/foto_guru/' . $mapels[0]->bk_foto) ? base_url('assets/foto_guru/' . $mapels[0]->bk_foto) : base_url('assets/foto_siswa/Default.jpg');
                                                ?>
                                                <div class="d-none d-md-flex align-items-center gap-4 text-start">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <img src="<?= $wali_foto ?>" alt="Walikelas" class="rounded-circle object-fit-cover" width="36" height="36" style="border: 2px solid #e2e8f0;">
                                                        <div>
                                                            <small class="text-muted d-block" style="font-size: 0.7rem; line-height: 1;">Wali Kelas</small>
                                                            <span class="fw-bold text-dark d-block text-truncate" style="font-size: 0.85rem; max-width: 150px; line-height: 1.2; margin-top: 2px;" title="<?= $wali_nama ?>"><?= $wali_nama ?></span>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center gap-2" style="border-left: 1px solid #e2e8f0; padding-left: 1rem;">
                                                        <img src="<?= $bk_foto ?>" alt="Guru BK" class="rounded-circle object-fit-cover" width="36" height="36" style="border: 2px solid #e2e8f0;">
                                                        <div>
                                                            <small class="text-muted d-block" style="font-size: 0.7rem; line-height: 1;">Guru BK</small>
                                                            <span class="fw-bold text-dark d-block text-truncate" style="font-size: 0.85rem; max-width: 150px; line-height: 1.2; margin-top: 2px;" title="<?= $bk_nama ?>"><?= $bk_nama ?></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </button>
                                    </h2>
                                    <div id="<?= $collapse_id ?>" class="accordion-collapse collapse" aria-labelledby="heading<?= $acc_idx ?>" data-bs-parent="#accordionRombel">
                                        <div class="accordion-body p-0">
                                            <div class="table-responsive">
                                                <table class="table table-premium align-middle mb-0" style="border-top: 1px solid #f1f5f9; border-radius: 0;">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-center" style="width: 50px;">No</th>
                                                            <th>Mata Pelajaran</th>
                                                            <th>Guru Pengampu</th>
                                                            <th class="text-center">Progres Akademik</th>
                                                            <th class="text-center">Aksi Cepat</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php $no = 1; foreach ($display_mapels as $j): ?>
                                                            <?php
                                                            $row_bg = ($no % 2 == 0) ? 'background-color: #ffffff;' : 'background-color: #f8fafc;';
                                                            $absen_prog = min(100, round(($j->jml_absen / 21) * 100));
                                                            ?>
                                                            <tr style="<?= $row_bg ?>">
                                                                <td class="text-center text-muted fw-bold"><?= $no++ ?></td>
                                                                <td>
                                                                    <div class="d-flex align-items-center gap-3">
                                                                        <div class="bg-info bg-opacity-10 text-info rounded-3 d-flex align-items-center justify-content-center fw-bold"
                                                                            style="width: 40px; height: 40px; font-size: 1rem;">
                                                                            <i class="bi bi-journal-text"></i>
                                                                        </div>
                                                                        <div>
                                                                            <div class="fw-bold text-dark mb-0"><?= $j->nama_mapel ?></div>
                                                                            <div class="text-muted extra-small d-flex align-items-center gap-1">
                                                                                <i class="bi bi-hash"></i> <?= $j->kode_mapel ?>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div class="d-flex align-items-center gap-2">
                                                                        <?php 
                                                                        $foto_path = './assets/foto_guru/' . $j->guru_foto;
                                                                        if(!empty($j->guru_foto) && file_exists($foto_path)): 
                                                                        ?>
                                                                            <img src="<?= base_url('assets/foto_guru/' . $j->guru_foto) ?>" alt="Guru" class="rounded-circle object-fit-cover shadow-sm" width="30" height="30" style="border: 1px solid #e2e8f0;">
                                                                        <?php else: ?>
                                                                            <div class="avatar-sm bg-secondary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center"
                                                                                style="width: 30px; height: 30px;">
                                                                                <i class="bi bi-person text-secondary small"></i>
                                                                            </div>
                                                                        <?php endif; ?>
                                                                        <span class="small fw-medium text-dark"><?= $j->nama_guru ?: '-' ?></span>
                                                                    </div>
                                                                </td>
                                                                <td style="width: 250px;">
                                                                    <?php $is_ppp = stripos($j->nama_mapel, 'Pembiasaan') !== false || stripos($j->nama_mapel, 'PPP') !== false; ?>
                                                                    <?php if ($is_ppp): ?>
                                                                        <div class="px-2 text-center text-muted fst-italic small">
                                                                            Mata pelajaran khusus pembiasaan
                                                                        </div>
                                                                    <?php else: ?>
                                                                        <div class="px-2">
                                                                            <div class="d-flex justify-content-between mb-1">
                                                                                <small class="extra-small fw-bold text-muted uppercase">Absensi:
                                                                                    <?= $j->jml_absen ?>/21</small>
                                                                                <small
                                                                                    class="extra-small fw-bold <?= $absen_prog >= 80 ? 'text-success' : 'text-primary' ?>"><?= $absen_prog ?>%</small>
                                                                            </div>
                                                                            <div class="progress-compact mb-2">
                                                                                <div class="progress-bar <?= $absen_prog >= 80 ? 'bg-success' : 'bg-primary' ?>"
                                                                                    style="width: <?= $absen_prog ?>%"></div>
                                                                            </div>
                                                                            <div class="d-flex align-items-center gap-2">
                                                                                <span
                                                                                    class="status-indicator <?= $j->has_nilai > 0 ? 'bg-success' : 'bg-warning' ?>"></span>
                                                                                <small class="extra-small fw-bold text-dark">Status Nilai:
                                                                                    <?= $j->has_nilai > 0 ? 'LENGKAP' : 'BELUM TERISI' ?></small>
                                                                            </div>
                                                                        </div>
                                                                    <?php endif; ?>
                                                                </td>
                                                                <td>
                                                                    <div class="action-group justify-content-center">
                                                                        <?php if ($is_ppp): ?>
                                                                            <?php 
                                                                                $hari_ini_num = date('N'); // 1 = Senin, ..., 7 = Minggu
                                                                                $is_hari_aktif = ($hari_ini_num <= 5); // Aktif Senin - Jumat
                                                                                // Opsional: jika mapel punya hari spesifik, pastikan cocok dengan hari ini
                                                                                $days_map = [1=>'Senin', 2=>'Selasa', 3=>'Rabu', 4=>'Kamis', 5=>'Jumat', 6=>'Sabtu', 7=>'Minggu'];
                                                                                if (!empty($j->hari) && $j->hari != $days_map[$hari_ini_num]) {
                                                                                    $is_hari_aktif = false;
                                                                                }
                                                                            ?>
                                                                            <!-- Only show Rekap Absen for PPP -->
                                                                            <a href="<?= $is_hari_aktif ? base_url('absensi_ppp/kelola/' . $j->id) : 'javascript:void(0);' ?>" 
                                                                               class="btn btn-sm btn-outline-primary rounded-pill fw-bold px-3 <?= !$is_hari_aktif ? 'disabled text-muted border-secondary' : '' ?>"
                                                                               <?= !$is_hari_aktif ? 'title="Hanya dapat diakses pada hari aktif / jadwal yang sesuai"' : '' ?>>
                                                                                <i class="bi bi-clipboard2-check me-1"></i> Rekap Absen PPP
                                                                            </a>
                                                                        <?php else: ?>
                                                                            <!-- Group: Input -->
                                                                            <a href="<?= base_url('akademik/proses_absen/' . $j->id) ?>"
                                                                                class="btn-action-sm bg-primary text-white" title="Input Absensi">
                                                                                <i class="bi bi-qr-code-scan"></i>
                                                                            </a>
                                                                            <a href="<?= base_url('akademik/rekap_nilai/' . $j->id) ?>"
                                                                                class="btn-action-sm bg-warning text-white" title="Penilaian">
                                                                                <i class="bi bi-star-fill"></i>
                                                                            </a>
                                                                            
                                                                            <!-- Group: Content -->
                                                                            <a href="<?= base_url('akademik/materi/' . $j->id) ?>"
                                                                                class="btn-action-sm bg-info text-white" title="Materi">
                                                                                <i class="bi bi-journal-bookmark"></i>
                                                                            </a>
                                                                            <a href="<?= base_url('akademik/kuis/' . $j->id) ?>"
                                                                                class="btn-action-sm bg-danger text-white" title="Kuis">
                                                                                <i class="bi bi-lightning-fill"></i>
                                                                            </a>
                                                                            
                                                                            <!-- Group: Advanced -->
                                                                            <a href="<?= base_url('akademik/kelompok/' . $j->id) ?>"
                                                                                class="btn-action-sm bg-indigo text-white position-relative"
                                                                                style="background-color: #6366f1;" title="Kelompok Heterogen">
                                                                                <i class="bi bi-people-fill"></i>
                                                                            </a>
                                                                            
                                                                            <a href="<?= base_url('akademik/rekap_absen/' . $j->id) ?>" class="btn-action-sm bg-success text-white" title="Rekap Absensi">
                                                                                <i class="bi bi-clipboard2-check"></i>
                                                                            </a>
                                                                            <a href="<?= base_url('akademik/portofolio_pembelajaran/' . $j->id) ?>" class="btn-action-sm bg-dark text-white" title="Portofolio">
                                                                                <i class="bi bi-briefcase"></i>
                                                                            </a>
                                                                            <a href="<?= base_url('akademik/detail_jadwal/' . $j->id) ?>" class="btn-action-sm bg-secondary text-white" title="Detail Kelas Lengkap">
                                                                                <i class="bi bi-search"></i>
                                                                            </a>
                                                                        <?php endif; ?>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="text-center py-5 p-card">
                                    <i class="bi bi-calendar-x display-4 text-muted opacity-25"></i>
                                    <p class="text-muted mt-3 small">Belum ada jadwal yang tersedia untuk Anda.</p>
                                </div>
                            <?php endif; ?>
                                </div>
                            </div> <!-- End List View Tab -->
                            
                            <!-- Grid View Tab -->
                            <div class="tab-pane fade p-4 pt-0" id="view-grid" role="tabpanel" aria-labelledby="grid-tab">
                                <div class="d-flex justify-content-end mb-3 no-print">
                                    <button class="btn btn-primary rounded-pill fw-bold" onclick="window.print()"><i class="bi bi-printer-fill me-2"></i>Cetak Semua Jadwal</button>
                                </div>
                                
                                <?php if ($level == 'guru'): ?>
                                    <!-- TEACHER SCHEDULE VIEW -->
                                    <?php
                                    $matrix = [];
                                    foreach ($hari_list as $h) {
                                        for ($i = 1; $i <= 10; $i++) {
                                            $matrix[$h][$i] = null;
                                        }
                                    }

                                    foreach ($jadwal as $j) {
                                        $sessions = [
                                            ['hari' => $j->hari, 'jam_mulai' => $j->jam_mulai, 'jam_selesai' => $j->jam_selesai]
                                        ];
                                        if (!empty($j->hari_2) && !empty($j->jam_mulai_2) && !empty($j->jam_selesai_2)) {
                                            $sessions[] = ['hari' => $j->hari_2, 'jam_mulai' => $j->jam_mulai_2, 'jam_selesai' => $j->jam_selesai_2];
                                        }

                                        foreach ($sessions as $sess) {
                                            $start_time = !empty($sess['jam_mulai']) ? strtotime((string)$sess['jam_mulai']) : 0;
                                            $end_time = !empty($sess['jam_selesai']) ? strtotime((string)$sess['jam_selesai']) : 0;
                                            $h = $sess['hari'];
                                            if (!$start_time || !$end_time || empty($h)) continue;
                                            
                                            $start_slot = null;
                                            $end_slot = null;
                                            
                                            foreach ($time_slots as $idx => $ts) {
                                                $slot_start = strtotime(str_replace('.', ':', $h == 'Jumat' ? $ts['j_start'] : $ts['start']));
                                                $slot_end = strtotime(str_replace('.', ':', $h == 'Jumat' ? $ts['j_end'] : $ts['end']));
                                                
                                                // Add 1 minute tolerance to avoid edge overlap issues
                                                if ($start_time < ($slot_end - 60) && $end_time > ($slot_start + 60)) {
                                                    if ($start_slot === null) $start_slot = $idx;
                                                    $end_slot = $idx;
                                                }
                                            }
                                            
                                            if ($start_slot !== null && $end_slot !== null) {
                                                // Handle cross-istirahat
                                                if ($start_slot <= 4 && $end_slot >= 5) $end_slot = 4;
                                                if ($start_slot <= 6 && $end_slot >= 7) $end_slot = 6;
                                                
                                                $rowspan = $end_slot - $start_slot + 1;
                                                $matrix[$h][$start_slot] = [
                                                    'type' => 'cell',
                                                    'rowspan' => $rowspan,
                                                    'data' => $j
                                                ];
                                                for ($s = $start_slot + 1; $s <= $end_slot; $s++) {
                                                    $matrix[$h][$s] = 'skip';
                                                }
                                            }
                                        }
                                    }
                                    ?>
                                        <style>
                                        .jadwal-table-guru {
                                            width: 100%;
                                            border-collapse: collapse;
                                            border: 2px solid #000;
                                            -webkit-print-color-adjust: exact; 
                                            print-color-adjust: exact;
                                            font-family: 'Arial', sans-serif;
                                        }
                                        .jadwal-table-guru th, .jadwal-table-guru td {
                                            border: 1px solid #000;
                                        }
                                        .jadwal-table-guru th {
                                            background-color: #f39c12 !important; /* Orange */
                                            color: #000;
                                            font-weight: bold;
                                            text-align: center;
                                            padding: 8px;
                                            font-size: 14px;
                                            text-transform: uppercase;
                                        }
                                        .jadwal-table-guru .waktu-col {
                                            width: 120px;
                                            text-align: center;
                                            font-weight: bold;
                                            font-size: 12px;
                                            padding: 5px;
                                        }
                                        .jadwal-table-guru .istirahat-row {
                                            background-color: #e0e0e0 !important;
                                            text-align: center;
                                            font-weight: bold;
                                            font-size: 12px;
                                            padding: 5px;
                                            letter-spacing: 1px;
                                        }
                                        .jadwal-table-guru .cell-data {
                                            text-align: center;
                                            vertical-align: middle;
                                            position: relative;
                                            padding: 5px;
                                        }
                                        .jadwal-table-guru .mapel-kode {
                                            position: absolute;
                                            top: 2px;
                                            left: 4px;
                                            font-size: 10px;
                                            color: #333;
                                        }
                                        .jadwal-table-guru .rombel-nama {
                                            font-size: 18px;
                                            font-weight: bold;
                                            color: #000;
                                        }
                                        .jadwal-table-guru .mapel-nama {
                                            font-size: 11px;
                                            color: #444;
                                            margin-top: 2px;
                                        }
                                    </style>
                                    <div class="jadwal-page">
                                        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 10px; border-bottom: 2px solid #000; padding-bottom: 5px;">
                                            <div style="display: flex; align-items: center;">
                                                <img src="<?= base_url('assets/' . ($sekolah['logo'] ?? 'logo_sasti_baru.png')) ?>" alt="Logo" style="width: 70px; margin-right: 15px;">
                                                <div>
                                                    <div style="font-family: 'Times New Roman', Times, serif; font-size: 24px; color: #333;"><?= htmlspecialchars($sekolah['sekolah'] ?? 'SMA Negeri 4') ?> <?= htmlspecialchars($sekolah['kota'] ?? 'Tasikmalaya') ?></div>
                                                    <div style="font-family: 'Times New Roman', Times, serif; font-size: 14px; font-style: italic; color: #333;">Jadwal Pelajaran Semester <?= strpos(strtolower($semester_label), '1') !== false || strpos(strtolower($semester_label), 'ganjil') !== false ? 'Ganjil' : 'Genap' ?> Tahun Pelajaran <?= $tahun_label ?></div>
                                                </div>
                                            </div>
                                            <div style="font-family: 'Times New Roman', Times, serif; font-size: 20px; font-weight: bold; font-style: italic; color: #1e3a8a; background: #e0e0e0; padding: 5px 20px; border-top-left-radius: 20px; margin-bottom: -5px;">
                                                <?= htmlspecialchars($this->session->userdata('nama')) ?>
                                            </div>
                                        </div>

                                        <table class="jadwal-table-guru">
                                            <thead>
                                                <tr>
                                                    <th></th>
                                                    <?php foreach ($hari_list as $h): ?>
                                                        <th><?= $h ?></th>
                                                    <?php endforeach; ?>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($time_slots as $slot_idx => $slot): ?>
                                                    <?php if ($slot_idx == 5): ?>
                                                        <tr>
                                                            <td colspan="6" class="istirahat-row">Istirahat Ke-1</td>
                                                        </tr>
                                                    <?php endif; ?>
                                                    <?php if ($slot_idx == 7): ?>
                                                        <tr>
                                                            <td colspan="6" class="istirahat-row">Istirahat Ke-2</td>
                                                        </tr>
                                                    <?php endif; ?>
                                                    
                                                    <tr>
                                                        <td class="waktu-col">
                                                            <?= $slot_idx ?>) <?= $slot['start'] ?> - <?= $slot['end'] ?>
                                                        </td>
                                                        <?php foreach ($hari_list as $h): ?>
                                                            <?php 
                                                            $cell = $matrix[$h][$slot_idx];
                                                            if ($cell === 'skip') {
                                                                continue;
                                                            } elseif ($cell === null) {
                                                                echo "<td></td>";
                                                            } else {
                                                                $j = $cell['data'];
                                                                $rowspan = $cell['rowspan'];
                                                                echo "<td class='cell-data' rowspan='{$rowspan}'>";
                                                                echo "<div class='mapel-kode'>" . htmlspecialchars($j->kode_mapel ?? (stripos($j->nama_mapel, 'Pembiasaan') !== false ? 'PPP' : '')) . "</div>";
                                                                echo "<div class='rombel-nama'>" . htmlspecialchars($j->rombel_nama) . "</div>";
                                                                echo "<div class='mapel-nama'>" . htmlspecialchars($j->nama_mapel) . "</div>";
                                                                echo "</td>";
                                                            }
                                                            ?>
                                                        <?php endforeach; ?>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                        <div style="font-family: Arial; font-size: 9px; margin-top: 5px; color: #666; display: flex; justify-content: space-between;">
                                            <span>JADWAL KELAS VER 4. Juli</span>
                                            <span>aSc Timetables</span>
                                        </div>
                                    </div>
                                
                                <?php else: ?>
                                
                                <?php foreach ($kelas_options as $r): ?>
                                    <div class="jadwal-page">
                                        <div class="semester-text"><?= $semester_label ?></div>
                                        <div class="jadwal-header">
                                            <img src="<?= base_url('assets/' . ($sekolah['logo'] ?? 'logo_sasti_baru.png')) ?>" alt="Logo" style="width:100px; height:auto;">
                                            <div class="title-area">
                                                <h2>JADWAL PELAJARAN</h2>
                                                <h3><?= htmlspecialchars($sekolah['sekolah'] ?? 'SMA Negeri 4') ?> <?= htmlspecialchars($sekolah['kota'] ?? 'Tasikmalaya') ?> Tahun Pelajaran <?= $tahun_label ?></h3>
                                            </div>
                                            <div class="kelas-box">
                                                <?= htmlspecialchars($r->rombel_nama) ?>
                                            </div>
                                        </div>

                                        <table class="jadwal-table">
                                            <thead>
                                                <tr>
                                                    <th style="width:120px; font-weight:600;">WAKTU</th>
                                                    <?php foreach ($hari_list as $h): ?>
                                                        <th><?= $h ?></th>
                                                    <?php endforeach; ?>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($time_slots as $slot_idx => $slot): ?>
                                                    <?php if ($slot_idx == 5): ?>
                                                        <tr>
                                                            <td colspan="6" class="istirahat-row">Istirahat Ke-1</td>
                                                        </tr>
                                                    <?php endif; ?>
                                                    <?php if ($slot_idx == 7): ?>
                                                        <tr>
                                                            <td colspan="6" class="istirahat-row">Istirahat Ke-2</td>
                                                        </tr>
                                                    <?php endif; ?>
                                                    
                                                    <tr>
                                                        <td class="waktu-col">
                                                            <?= $slot_idx ?>) <?= $slot['start'] ?> - <?= $slot['end'] ?><br>
                                                            <small style="color: #666; font-size: 11px;">(Jumat: <?= $slot['j_start'] ?> - <?= $slot['j_end'] ?>)</small>
                                                        </td>
                                                        <?php foreach ($hari_list as $h): ?>
                                                            <?php
                                                            // Find a schedule for this slot based on time overlap
                                                            $schedules = isset($jadwal_grid[$r->rombel_id][$h]) ? $jadwal_grid[$r->rombel_id][$h] : [];
                                                            if ($h == 'Jumat') {
                                                                $slot_start_time = strtotime(str_replace('.', ':', $slot['j_start']));
                                                                $slot_end_time = strtotime(str_replace('.', ':', $slot['j_end']));
                                                            } else {
                                                                $slot_start_time = strtotime(str_replace('.', ':', $slot['start']));
                                                                $slot_end_time = strtotime(str_replace('.', ':', $slot['end']));
                                                            }
                                                            
                                                            $matched_schedules = [];
                                                            foreach ($schedules as $s) {
                                                                $s_start = !empty($s->jam_mulai) ? strtotime((string)$s->jam_mulai) : 0;
                                                                $s_end = !empty($s->jam_selesai) ? strtotime((string)$s->jam_selesai) : 0;
                                                                
                                                                if ($s_start && $s_end) {
                                                                    if ($slot_start_time < $s_end && $slot_end_time > $s_start) {
                                                                        $matched_schedules[] = $s;
                                                                    }
                                                                } elseif ($s_start) {
                                                                    if ($slot_start_time <= $s_start && $s_start < $slot_end_time) {
                                                                        $matched_schedules[] = $s;
                                                                    }
                                                                }
                                                            }
                                                            ?>
                                                            <td class="cell-data p-1">
                                                                <?php 
                                                                $printed_mapels = [];
                                                                foreach ($matched_schedules as $sched): 
                                                                    $sched_cell_key = $sched->mapel_id . '_' . $sched->guru_id;
                                                                    if (isset($printed_mapels[$sched_cell_key])) continue;
                                                                    $printed_mapels[$sched_cell_key] = true;
                                                                    
                                                                    $bg_color = '';
                                                                    if (isset($mapel_colors[$sched->mapel_id])) {
                                                                        $bg_color = 'background-color: ' . $mapel_colors[$sched->mapel_id] . ' !important;';
                                                                    }
                                                                    
                                                                    $is_walikelas = stripos($sched->nama_mapel, 'Kewalikelasan') !== false;
                                                                    if ($is_walikelas) {
                                                                        // Ambil wali kelas sesuai rombel, bukan guru pengampu jadwal
                                                                        $nama_guru_cell = $rombel_walikelas_map[$r->rombel_id] 
                                                                            ?? ($sched->wali_nama ?? ($sched->nama_guru ?? ''));
                                                                    } else {
                                                                        $nama_guru_cell = $sched->nama_guru ?? '';
                                                                    }
                                                                ?>
                                                                    <div class="cell-content mb-1 p-2 rounded" style="<?= $bg_color ?>">
                                                                        <?php if ($nama_guru_cell): ?>
                                                                        <div class="cell-guru text-dark" style="font-weight: 600;"><?= htmlspecialchars($nama_guru_cell) ?></div>
                                                                        <?php endif; ?>
                                                                        <div class="cell-mapel text-dark"><?= htmlspecialchars($sched->nama_mapel) ?></div>
                                                                    </div>
                                                                <?php endforeach; ?>
                                                            </td>
                                                        <?php endforeach; ?>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                        
                                        <!-- <div class="signature-area">
                                            <p style="margin-bottom: 60px; font-weight: bold;">Kepala <?= htmlspecialchars($sekolah['sekolah'] ?? 'SMAN 4') ?> <?= htmlspecialchars($sekolah['kota'] ?? 'Tasikmalaya') ?></p>
                                            <img src="<?= base_url('assets/' . ($sekolah['tanda_tangan'] ?? 'ttd_kepsek.png')) ?>" alt="Tanda Tangan" style="width:150px; height:auto;">
                                            <p style="margin: 0; font-weight: bold; text-decoration: underline;"><?= htmlspecialchars($sekolah['kepsek'] ?? 'Dra. Hj. IWIN WIDANIAWATI, M.Pd.') ?></p>
                                            <p style="margin: 0; font-weight: bold;">NIP. <?= htmlspecialchars($sekolah['nip'] ?? '19691030 199303 2 004') ?></p>
                                        </div> -->
                                        <div style="clear: both;"></div>
                                    </div>
                                <?php endforeach; ?>
                                <?php endif; ?>
                                
                            </div> <!-- End Grid View Tab -->
                        </div> <!-- End Tab Content -->
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- Modal Siswa Sedang Ujian -->
<div class="modal fade" id="modalSiswaAktifKuis" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 bg-primary text-white p-4 rounded-top-4">
                <div>
                    <h5 class="modal-title fw-bold mb-0"><i class="bi bi-person-workspace me-2"></i>Siswa Sedang Ujian</h5>
                    <small class="opacity-75" id="modalSiswaAktifSubtitle">Memuat info kuis...</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4" id="modalSiswaAktifBody"></div>
            <div class="modal-footer border-0 bg-light p-3 rounded-bottom-4 d-flex justify-content-between">
                <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-bold" id="btnRefreshSiswaAktifKuis">
                    <i class="bi bi-arrow-clockwise me-1"></i> Refresh
                </button>
                <div class="d-flex gap-2">
                    <a href="#" id="btnLinkHasilKuisModal" class="btn btn-warning text-dark btn-sm rounded-pill px-3 fw-bold">
                        <i class="bi bi-bar-chart-line me-1"></i> Pantau Lengkap
                    </a>
                    <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        let activeModalKuisId = null;

        function loadSiswaAktifKuis(kuisId) {
            activeModalKuisId = kuisId;
            $('#modalSiswaAktifBody').html('<div class="text-center py-4 text-muted"><span class="spinner-border spinner-border-sm me-2"></span>Memuat daftar siswa...</div>');
            $('#btnLinkHasilKuisModal').attr('href', '<?= base_url('akademik/lihat_hasil_kuis/') ?>' + kuisId);

            $.getJSON('<?= base_url('akademik/ajax_siswa_aktif_kuis/') ?>' + kuisId, function(res) {
                if (!res.success) {
                    $('#modalSiswaAktifBody').html('<div class="alert alert-danger mb-0">' + (res.message || 'Gagal memuat data.') + '</div>');
                    return;
                }
                const k = res.kuis || {};
                $('#modalSiswaAktifSubtitle').text((k.judul || 'Kuis') + (k.nama_mapel ? ' • ' + k.nama_mapel : '') + (k.rombel_nama ? ' (' + k.rombel_nama + ')' : ''));

                const list = res.students || [];
                if (!list.length) {
                    $('#modalSiswaAktifBody').html('<div class="text-center py-4 text-muted"><i class="bi bi-check2-circle fs-2 d-block mb-2 text-success"></i>Tidak ada siswa yang sedang mengerjakan saat ini.</div>');
                    return;
                }

                let html = '<div class="list-group list-group-flush">';
                list.forEach(function(s, idx) {
                    const nama = $('<div>').text(s.nama || s.siswa_nim || '-').html();
                    const nim = $('<div>').text(s.siswa_nim || '-').html();
                    const kelas = $('<div>').text(s.rombel_nama || '-').html();
                    const mulai = s.waktu_mulai ? s.waktu_mulai.substring(11, 16) + ' WIB' : '-';
                    html += '<div class="list-group-item px-0 py-2 d-flex align-items-center justify-content-between gap-2">';
                    html += '  <div class="d-flex align-items-center gap-2 overflow-hidden">';
                    html += '    <span class="badge bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width:28px;height:28px;">' + (idx + 1) + '</span>';
                    html += '    <div class="overflow-hidden">';
                    html += '      <div class="fw-bold text-dark text-truncate" style="font-size:0.86rem;">' + nama + '</div>';
                    html += '      <div class="text-muted" style="font-size:0.74rem;">NIS/NIM: ' + nim + ' &bull; ' + kelas + '</div>';
                    html += '    </div>';
                    html += '  </div>';
                    html += '  <span class="badge bg-warning bg-opacity-10 text-dark border border-warning border-opacity-25 rounded-pill flex-shrink-0" style="font-size:0.72rem;"><i class="bi bi-clock me-1"></i>Mulai ' + mulai + '</span>';
                    html += '</div>';
                });
                html += '</div>';
                $('#modalSiswaAktifBody').html(html);
            }).fail(function() {
                $('#modalSiswaAktifBody').html('<div class="alert alert-danger mb-0">Gagal menghubungi server.</div>');
            });
        }

        $(document).on('click', '.btn-lihat-siswa-kuis', function() {
            const kuisId = $(this).data('kuis-id');
            bootstrap.Modal.getOrCreateInstance(document.getElementById('modalSiswaAktifKuis')).show();
            loadSiswaAktifKuis(kuisId);
        });

        $('#btnRefreshSiswaAktifKuis').on('click', function() {
            if (activeModalKuisId) loadSiswaAktifKuis(activeModalKuisId);
        });
    });
</script>