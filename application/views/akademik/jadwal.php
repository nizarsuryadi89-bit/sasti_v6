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
$breaks_reg = $waktu_cfg['breaks']['reguler'] ?? [];
$breaks_jum = $waktu_cfg['breaks']['jumat'] ?? [];
$waktu_raw = $waktu_cfg['raw'] ?? ['reguler' => [], 'jumat' => []];
$hari_list = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];

$kode_guru = [];
$kode = 1;
foreach ($guru as $g) {
    // Generate code like 01, 02...
    $kode_guru[$g->guru_id] = str_pad($kode++, 2, '0', STR_PAD_LEFT);
}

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
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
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
        right: -10%;
        bottom: -20%;
        width: 300px;
        height: 300px;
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

    .stat-pill-jadwal {
        display: flex;
        align-items: center;
        padding: 1.5rem;
        gap: 1.25rem;
    }

    .stat-icon-wrapper {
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
        text-align: center;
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
        .pengguna-body {
            padding: 1rem;
        }

        .premium-hero {
            padding: 1.5rem;
            text-align: center;
        }
    }

    /* Select2 Custom Premium Styling */
    .select2-container--default .select2-selection--single {
        background-color: #f8fafc;
        border: none !important;
        border-radius: 0 12px 12px 0 !important;
        height: calc(2.25rem + 12px) !important;
        padding: 6px 12px;
        display: flex;
        align-items: center;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #1e293b;
        line-height: normal;
        padding-left: 0;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 100%;
        right: 10px;
    }
    .select2-dropdown {
        border: none !important;
        border-radius: 12px !important;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1) !important;
        overflow: hidden;
    }
    .select2-search__field {
        border-radius: 8px !important;
        border: 1px solid #e2e8f0 !important;
        padding: 8px 12px !important;
    }
    .select2-results__option {
        padding: 8px 12px;
        font-size: 0.9rem;
    }
    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: var(--p-primary);
        color: white;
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
        .jadwal-page {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            margin-bottom: 40px;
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
        scroll-margin-top: 100px;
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
        min-height: 100%;
    }
    .cell-data.has-conflict {
        background: #fff7ed;
        min-width: 190px;
    }
    .conflict-summary {
        background: #dc2626;
        color: #fff;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 700;
        line-height: 1.2;
        margin-bottom: 4px;
        padding: 4px 6px;
        text-align: center;
    }
    .cell-data.has-conflict .schedule-conflict-item {
        border: 2px solid #ef4444;
        min-height: 74px;
        height: auto;
        position: relative;
    }
    .schedule-conflict-meta {
        align-items: center;
        display: flex;
        gap: 4px;
        justify-content: space-between;
        margin-top: 5px;
        pointer-events: auto;
    }
    .schedule-conflict-meta .badge {
        font-size: 9px;
    }
    .schedule-conflict-delete {
        font-size: 9px;
        padding: 2px 6px;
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
    .jadwal-clickable {
        cursor: pointer;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .jadwal-clickable:hover {
        transform: scale(1.03);
        box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        z-index: 10;
        position: relative;
    }
    .jadwal-clickable-empty {
        cursor: pointer;
        transition: all 0.2s;
    }
    .jadwal-clickable-empty:hover {
        background: rgba(79, 70, 229, 0.1) !important;
        border-color: #4f46e5 !important;
        transform: scale(1.03);
    }
    .jadwal-clickable-empty:hover i {
        color: #4f46e5 !important;
        opacity: 1 !important;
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
    <!-- Header Section -->
    <?php
    $header_actions = '
    <a href="' . base_url('akademik/jadwal_guru') . '" class="btn btn-light text-primary rounded-pill fw-bold shadow-sm px-3" style="font-size:0.8rem;">
        <i class="bi bi-calendar-week me-1"></i> Rekap Jadwal Guru
    </a>
    <a href="' . base_url('akademik/semua_materi') . '" class="btn btn-light text-primary rounded-pill fw-bold shadow-sm px-3" style="font-size:0.8rem;">
        <i class="bi bi-collection-play-fill me-1"></i> Bank Materi
    </a>
    <a href="' . base_url('akademik/semua_kuis') . '" class="btn btn-light text-danger rounded-pill fw-bold shadow-sm px-3" style="font-size:0.8rem;">
        <i class="bi bi-lightning-fill me-1"></i> Semua Kuis
    </a>';

    if ($this->session->userdata('level') == 'administrator') {
        $header_actions .= '
        <button class="btn btn-warning text-dark rounded-pill fw-bold shadow-sm px-3" data-bs-toggle="modal" data-bs-target="#modalJadwal" style="font-size:0.8rem;">
            <i class="bi bi-plus-circle-fill me-1"></i> Tambah Jadwal
        </button>
        <button type="button" class="btn btn-light text-dark rounded-pill fw-bold shadow-sm px-3 ms-1" data-bs-toggle="modal" data-bs-target="#modalSettingWaktu" style="font-size:0.8rem;">
            <i class="bi bi-clock-history me-1 text-primary"></i> Setting Waktu
        </button>
        <button type="button" class="btn btn-success text-white rounded-pill fw-bold shadow-sm px-3 ms-1" id="btnGeneratePPP" style="font-size:0.8rem;">
            <i class="bi bi-calendar-plus me-1"></i> Generate PPP (Senin–Kamis)
        </button>
        <button type="button" class="btn btn-light text-primary rounded-pill fw-bold shadow-sm px-3 ms-1" id="btnBukaModalMerge" style="font-size:0.8rem;">
            <i class="bi bi-intersect me-1 text-primary"></i> Auto-Merge Jadwal Ganda
        </button>';
    }

    $header_actions .= '
    <button type="button" class="btn btn-outline-light rounded-pill fw-bold shadow-sm px-3" data-bs-toggle="modal" data-bs-target="#modalSOP" style="font-size:0.8rem;">
        <i class="bi bi-info-circle-fill me-1"></i> Panduan SOP
    </button>';

    $this->load->view('components/header', [
        'title' => 'Jadwal Mata Pelajaran',
        'subtitle' => 'Manajemen jadwal, pengampu mata pelajaran, dan monitoring kehadiran siswa.',
        'actions' => $header_actions
    ]);
    ?>

    <!-- Statistik Section -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4">
            <div class="p-card stat-pill-jadwal">
                <div class="stat-icon-wrapper bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.7rem;">Total
                        Jadwal</small>
                    <span class="fw-bold fs-4">
                        <?= count($jadwal)?> <span class="fs-6 fw-normal text-muted">Items</span>
                    </span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="p-card stat-pill-jadwal">
                <div class="stat-icon-wrapper bg-success bg-opacity-10 text-success">
                    <i class="bi bi-book"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.7rem;">Mata
                        Pelajaran</small>
                    <span class="fw-bold fs-4">
                        <?= count($mapel)?> <span class="fs-6 fw-normal text-muted">Mapel</span>
                    </span>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4 d-none d-md-flex">
            <div class="p-card stat-pill-jadwal w-100">
                <div class="stat-icon-wrapper bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-person-workspace"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.7rem;">Total
                        Guru</small>
                    <span class="fw-bold fs-4">
                        <?= count($guru)?> <span class="fs-6 fw-normal text-muted">Pengampu</span>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabs for View Mode -->
    <ul class="nav nav-pills mb-4 gap-2 no-print" id="jadwalViewTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link rounded-pill fw-bold px-4" id="list-tab" data-bs-toggle="pill" data-bs-target="#view-list" type="button" role="tab" aria-selected="false"><i class="bi bi-list-ul me-2"></i>Tampilan List</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link active rounded-pill fw-bold px-4" id="grid-tab" data-bs-toggle="pill" data-bs-target="#view-grid" type="button" role="tab" aria-selected="true"><i class="bi bi-grid-3x3 me-2"></i>Tampilan Cetak / Grid</button>
        </li>
    </ul>

    <div class="tab-content" id="jadwalViewTabContent">
        <!-- List View -->
        <div class="tab-pane fade" id="view-list" role="tabpanel" aria-labelledby="list-tab">

            <!-- Filter Section -->
            <div class="p-card shadow-sm mb-4" style="border-top: 4px solid var(--p-info);">
        <div class="card-body p-3">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-bold text-muted small"><i class="bi bi-door-open me-1"></i> Filter Kelas</label>
                    <select id="filterKelas" class="form-select form-select-sm border-0 bg-light py-2" style="border-radius: 10px;">
                        <option value="">Semua Kelas</option>
                        <?php foreach ($rombel as $r): ?>
                        <option value="<?= htmlspecialchars($r->rombel_nama) ?>"><?= htmlspecialchars($r->rombel_nama) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold text-muted small"><i class="bi bi-book me-1"></i> Filter Mata Pelajaran</label>
                    <select id="filterMapel" class="form-select form-select-sm border-0 bg-light py-2" style="border-radius: 10px;">
                        <option value="">Semua Mata Pelajaran</option>
                        <?php foreach ($mapel as $m): ?>
                        <option value="<?= htmlspecialchars($m->nama_mapel) ?>"><?= htmlspecialchars($m->nama_mapel) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold text-muted small"><i class="bi bi-person-badge me-1"></i> Filter Guru</label>
                    <select id="filterGuru" class="form-select form-select-sm border-0 bg-light py-2" style="border-radius: 10px;">
                        <option value="">Semua Guru</option>
                        <?php foreach ($guru as $g): ?>
                        <option value="<?= htmlspecialchars($g->guru_namalengkap) ?>"><?= htmlspecialchars($g->guru_namalengkap) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Table -->
    <div class="p-card table-premium shadow-sm mb-4" style="border-top: 4px solid var(--p-primary);">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="tableJadwal" class="table table-hover mb-0" style="width:100%">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 50px;">#</th>
                            <th class="text-start">Kelas & Rombel</th>
                            <th class="text-start">Mata Pelajaran</th>
                            <th class="text-start">Guru Pengampu</th>
                            <th class="text-center">Aksi & Kelola</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
foreach ($jadwal as $j): ?>
                        <tr>
                            <td class="text-center fw-bold text-muted">
                                <?= $no++?>
                            </td>
                            <td class="text-start">
                                <div class="fw-bold text-dark fs-6">
                                    <?= htmlspecialchars($j->rombel_nama)?>
                                </div>
                                <div class="d-flex flex-column gap-1">
                                    <small class="text-muted"><i class="bi bi-door-open-fill me-1"></i> Ruang Kelas</small>
                                    <small class="text-muted">
                                        <i class="bi bi-calendar-event me-1"></i>
                                        <?= !empty($j->hari) ? htmlspecialchars((string)$j->hari) . ' (' . htmlspecialchars((string)$j->jam_mulai) . ' - ' . htmlspecialchars((string)$j->jam_selesai) . ')' : '<span class="text-warning fst-italic">Hari/Jam belum diatur</span>' ?>
                                    </small>
                                </div>
                            </td>
                            <td class="text-start">
                                <div class="d-flex align-items-center">
                                    <div class="bg-info bg-opacity-10 text-info p-1 rounded-3 me-2"
                                        style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                                        <i class="bi bi-book-half"></i>
                                    </div>
                                    <span class="fw-semibold">
                                        <?= htmlspecialchars($j->nama_mapel)?>
                                    </span>
                                </div>
                            </td>
                            <td class="text-start">
                                <div class="d-flex align-items-center">
                                    <div class="bg-success bg-opacity-10 text-success p-1 rounded-circle me-2"
                                        style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                                        <i class="bi bi-person-video3"></i>
                                    </div>
                                    <span class="small fw-bold">
                                        <?= isset($j->nama_guru) ? $j->nama_guru : '<span class="text-danger fst-italic">Belum ditunjuk</span>'?>
                                    </span>
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm gap-1">
                                    <a href="<?= base_url('akademik/detail_jadwal/' . $j->id)?>"
                                        class="btn btn-light-info rounded-3" title="Detail Siswa">
                                        <i class="bi bi-people-fill text-info"></i>
                                    </a>
                                    <a href="<?= base_url('akademik/proses_absen/' . $j->id)?>"
                                        class="btn btn-light-success rounded-3" title="Absensi Siswa">
                                        <i class="bi bi-check-all text-success"></i>
                                    </a>
                                    <a href="<?= base_url('akademik/rekap_absen/' . $j->id)?>"
                                        class="btn btn-light-warning rounded-3" title="Rekap Absen">
                                        <i class="bi bi-layout-text-sidebar-reverse text-warning"></i>
                                    </a>
                                    <a href="<?= base_url('akademik/rekap_nilai/' . $j->id)?>"
                                        class="btn btn-light-info rounded-3" title="Rekap Nilai">
                                        <i class="bi bi-clipboard-data text-info"></i>
                                    </a>
                                    <a href="<?= base_url('akademik/materi/' . $j->id)?>"
                                        class="btn btn-light-primary rounded-3" title="Kelola Materi">
                                        <i class="bi bi-journal-bookmark-fill text-primary"></i>
                                    </a>
                                    <a href="<?= base_url('akademik/kuis/' . $j->id)?>"
                                        class="btn btn-light-warning rounded-3" title="Kelola Kuis">
                                        <i class="bi bi-lightning-charge-fill text-warning"></i>
                                    </a>
                                    <?php if ($this->session->userdata('level') == 'administrator'): ?>
                                    <button class="btn btn-light-primary rounded-3 btn-edit" data-id="<?= $j->id?>"
                                        data-mapel="<?= $j->mapel_id?>" data-rombel="<?= $j->rombel_id?>"
                                        data-guru="<?= $j->guru_id?>"
                                        data-has-nilai="<?= !empty($j->has_nilai) ? 1 : 0 ?>"
                                        data-hari="<?= htmlspecialchars($j->hari ?? '') ?>"
                                        data-mulai="<?= htmlspecialchars($j->jam_mulai ?? '') ?>"
                                        data-selesai="<?= htmlspecialchars($j->jam_selesai ?? '') ?>" title="Edit Jadwal">
                                        <i class="bi bi-pencil-square text-primary"></i>
                                    </button>
                                    <a href="<?= base_url('akademik/delete_jadwal/' . $j->id)?>"
                                        class="btn btn-light-danger rounded-3 btn-delete" title="Hapus">
                                        <i class="bi bi-trash3 text-danger"></i>
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php
endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
        </div> <!-- End of List View Tab -->

        <!-- Grid View Tab -->
        <div class="tab-pane fade show active" id="view-grid" role="tabpanel" aria-labelledby="grid-tab">
            <div class="p-card shadow-sm mb-3 no-print" style="border-top: 4px solid var(--p-primary);">
                <div class="card-body p-3">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-5">
                            <label class="form-label fw-bold text-muted small">
                                <i class="bi bi-book me-1"></i> Mata Pelajaran
                            </label>
                            <select id="gridFilterMapel" class="form-select" multiple="multiple">
                                <?php foreach ($mapel as $m): ?>
                                    <option value="<?= (int) $m->id ?>"><?= htmlspecialchars($m->nama_mapel) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label fw-bold text-muted small">
                                <i class="bi bi-person-badge me-1"></i> Guru Pengampu
                            </label>
                            <select id="gridFilterGuru" class="form-select" multiple="multiple">
                                <?php foreach ($guru as $g): ?>
                                    <option value="<?= (int) $g->guru_id ?>"><?= htmlspecialchars($g->guru_namalengkap) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2 d-grid">
                            <button type="button" id="resetGridFilter" class="btn btn-outline-secondary rounded-pill">
                                <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                            </button>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-3">
                        <small id="gridFilterResult" class="text-muted">Menampilkan semua jadwal.</small>
                        <button class="btn btn-primary rounded-pill fw-bold" onclick="window.print()">
                            <i class="bi bi-printer-fill me-2"></i>Cetak Jadwal Ditampilkan
                        </button>
                    </div>
                </div>
            </div>

            <div id="gridFilterEmpty" class="alert alert-warning text-center d-none no-print">
                <i class="bi bi-search me-2"></i>Tidak ada jadwal yang sesuai dengan filter.
            </div>
            
            <?php foreach ($rombel as $r): ?>
                <div class="jadwal-page" id="rombel-<?= $r->rombel_id ?>">
                    <div class="semester-text"><?= $semester_label ?></div>
                    <div class="jadwal-header">
                        <img src="<?= base_url('assets/logo_sasti_baru.png') ?>" alt="Logo" style="width:100px; height:auto;">
                        <div class="title-area">
                            <h2>JADWAL PELAJARAN</h2>
                            <h3>SMA Negeri 4 Tasikmalaya Tahun Pelajaran <?= $tahun_label ?></h3>
                        </div>
                        <div class="kelas-box">
                            <?= htmlspecialchars($r->rombel_nama) ?>
                        </div>
                    </div>

                    <table class="jadwal-table">
                        <thead>
                            <tr>
                                <th style="width:120px; font-style:italic;">WAKTU</th>
                                <?php foreach ($hari_list as $h): ?>
                                    <th><?= $h ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($time_slots as $slot_idx => $slot): ?>
                                <?php
                                $has_reg_break = !empty($breaks_reg[$slot_idx]);
                                $has_jum_break = !empty($breaks_jum[$slot_idx]);
                                ?>
                                <?php if ($has_reg_break && $has_jum_break): ?>
                                    <?php
                                    $parts = [];
                                    foreach ($breaks_reg[$slot_idx] as $br) {
                                        $parts[] = 'Senin-Kamis: ' . htmlspecialchars($br['label']) . ' (' . htmlspecialchars($br['waktu']) . ')';
                                    }
                                    foreach ($breaks_jum[$slot_idx] as $bj) {
                                        $parts[] = 'Jumat: ' . htmlspecialchars($bj['label']) . ' (' . htmlspecialchars($bj['waktu']) . ')';
                                    }
                                    ?>
                                    <tr>
                                        <td colspan="6" class="istirahat-row"><?= implode(' &nbsp;|&nbsp; ', $parts) ?></td>
                                    </tr>
                                <?php elseif ($has_reg_break): ?>
                                    <?php foreach ($breaks_reg[$slot_idx] as $br): ?>
                                        <tr>
                                            <td colspan="5" class="istirahat-row"><?= htmlspecialchars($br['label']) ?> (<?= htmlspecialchars($br['waktu']) ?>)</td>
                                            <td class="bg-white" style="border-top: none; border-bottom: none;"></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php elseif ($has_jum_break): ?>
                                    <?php foreach ($breaks_jum[$slot_idx] as $bj): ?>
                                        <tr>
                                            <td colspan="5" class="bg-white" style="border-top: none; border-bottom: none;"></td>
                                            <td class="istirahat-row" style="font-size: 11px;"><?= htmlspecialchars($bj['label']) ?><br><small>(<?= htmlspecialchars($bj['waktu']) ?>)</small></td>
                                        </tr>
                                    <?php endforeach; ?>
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
                                        <?php $has_conflict = count($matched_schedules) > 1; ?>
                                        <td class="cell-data p-1 <?= $has_conflict ? 'has-conflict' : '' ?>">
                                            <?php if ($has_conflict): ?>
                                                <div class="conflict-summary">
                                                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                                                    <?= count($matched_schedules) ?> jadwal bentrok — pilih salah satu
                                                </div>
                                            <?php endif; ?>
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
                                            <?php 
                                                $is_admin = ($this->session->userdata('level') == 'administrator');
                                            ?>
                                                <div class="cell-content schedule-card mb-1 p-2 rounded <?= $has_conflict ? 'schedule-conflict-item' : '' ?> <?= $is_admin ? 'btn-edit jadwal-clickable' : '' ?>" 
                                                     style="<?= $bg_color ?>"
                                                     data-filter-id="<?= (int) $sched->id ?>"
                                                     data-filter-mapel="<?= (int) $sched->mapel_id ?>"
                                                     data-filter-guru="<?= (int) $sched->guru_id ?>"
                                                     <?= $is_admin ? 'data-id="'.$sched->id.'" data-mapel="'.$sched->mapel_id.'" data-rombel="'.$sched->rombel_id.'" data-guru="'.$sched->guru_id.'" data-has-nilai="'.(!empty($sched->has_nilai) ? 1 : 0).'" data-hari="'.htmlspecialchars($sched->hari ?? '').'" data-mulai="'.htmlspecialchars($sched->jam_mulai ?? '').'" data-selesai="'.htmlspecialchars($sched->jam_selesai ?? '').'" title="Klik untuk Edit"' : '' ?>
                                                >
                                                    <?php if ($nama_guru_cell): ?>
                                                    <div class="cell-guru text-dark" style="font-weight: 600; pointer-events: none;"><?= htmlspecialchars($nama_guru_cell) ?></div>
                                                    <?php endif; ?>
                                                    <div class="cell-mapel text-dark" style="pointer-events: none;"><?= htmlspecialchars($sched->nama_mapel) ?></div>
                                                    <?php if ($has_conflict && $is_admin): ?>
                                                        <div class="schedule-conflict-meta">
                                                            <span class="badge <?= !empty($sched->has_nilai) ? 'bg-primary' : 'bg-success' ?>">
                                                                ID <?= (int) $sched->id ?> · <?= (int) $sched->has_nilai ?> nilai
                                                            </span>
                                                            <?php if (empty($sched->has_nilai)): ?>
                                                                <a href="<?= base_url('akademik/delete_jadwal/' . $sched->id) ?>"
                                                                   class="btn btn-danger btn-sm schedule-conflict-delete btn-delete"
                                                                   title="Hapus jadwal kosong ini">
                                                                    <i class="bi bi-trash3"></i> Hapus
                                                                </a>
                                                            <?php else: ?>
                                                                <span class="badge bg-secondary" title="Jadwal dengan nilai dilindungi">
                                                                    <i class="bi bi-shield-lock"></i> Dilindungi
                                                                </span>
                                                            <?php endif; ?>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endforeach; ?>
                                            
                                            <?php if (empty($matched_schedules) && ($this->session->userdata('level') == 'administrator')): 
                                                $t_mulai = ($h == 'Jumat') ? $slot['j_start'] : $slot['start'];
                                                $t_selesai = ($h == 'Jumat') ? $slot['j_end'] : $slot['end'];
                                            ?>
                                                <div class="cell-content mb-1 p-2 rounded btn-add-grid jadwal-clickable-empty d-flex align-items-center justify-content-center" 
                                                     data-rombel="<?= $r->rombel_id ?>" data-hari="<?= $h ?>" 
                                                     data-mulai="<?= str_replace('.', ':', $t_mulai) ?>" 
                                                     data-selesai="<?= str_replace('.', ':', $t_selesai) ?>" 
                                                     title="Klik untuk Tambah Jadwal" style="height: 100%; min-height: 50px; border: 2px dashed #e2e8f0; background: #f8fafc;">
                                                    <i class="bi bi-plus-lg text-muted" style="font-size: 1.2rem; pointer-events: none; opacity: 0.5;"></i>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    
                </div>
            <?php endforeach; ?>
            
        </div> <!-- End of Grid View Tab -->
    </div> <!-- End of Tab Content -->
</div>

<!-- Modal SOP Guide (Panduan) -->
<div class="modal fade" id="modalSOP" tabindex="-1" aria-labelledby="modalSOPLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
            <div class="modal-header border-0 p-4"
                style="background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); color: white;">
                <div class="d-flex align-items-center">
                    <div class="bg-white bg-opacity-20 rounded-3 p-2 me-3">
                        <i class="bi bi-journal-check fs-4"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="modalSOPLabel">SOP Manajemen Jadwal</h5>
                        <small class="text-white-50">Sistem Akademik & Penjadwalan</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="row g-0">
                    <div class="col-md-4 border-end bg-light p-4">
                        <div class="nav flex-column nav-pills gap-2" role="tablist">
                            <button class="nav-link active rounded-4 fw-bold py-3 text-start" data-bs-toggle="pill"
                                data-bs-target="#sop-input" type="button"><i class="bi bi-calendar-plus-fill me-2"></i>
                                Input Jadwal</button>
                            <button class="nav-link rounded-4 fw-bold py-3 text-start" data-bs-toggle="pill"
                                data-bs-target="#sop-presensi" type="button"><i
                                    class="bi bi-person-check-fill me-2"></i> Presensi</button>
                            <button class="nav-link rounded-4 fw-bold py-3 text-start" data-bs-toggle="pill"
                                data-bs-target="#sop-monitoring" type="button"><i class="bi bi-display-fill me-2"></i>
                                Monitoring</button>
                        </div>
                    </div>
                    <div class="col-md-8 p-4">
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="sop-input">
                                <h6 class="fw-bold mb-3 text-primary">Penentuan Jadwal</h6>
                                <ol class="small text-muted ps-3">
                                    <li class="mb-2">Pastikan Mata Pelajaran dan Rombongan Belajar sudah terdaftar di
                                        Master Data.</li>
                                    <li class="mb-2">Admin menentukan Guru Pengampu untuk setiap kombinasi Mapel &
                                        Kelas.</li>
                                    <li class="mb-2">Satu kombinasi Mapel & Kelas menjadi satu entitas jadwal unik.</li>
                                </ol>
                            </div>
                            <div class="tab-pane fade" id="sop-presensi">
                                <h6 class="fw-bold mb-3 text-primary">Alur Presensi Siswa</h6>
                                <p class="text-muted small">Guru pengampu dapat melakukan presensi melalui tombol
                                    <b>Proses Absen</b>:
                                </p>
                                <ul class="list-unstyled small text-muted">
                                    <li class="mb-2"><i class="bi bi-check2-all text-success me-2"></i> Klik ikon
                                        centang hijau untuk membuka daftar siswa.</li>
                                    <li class="mb-2"><i class="bi bi-check2-all text-success me-2"></i> Tentukan status
                                        (Hadir, Izin, Sakit, Alfa) untuk setiap siswa.</li>
                                    <li><i class="bi bi-check2-all text-success me-2"></i> Data absen akan otomatis
                                        masuk ke rekapitulasi nilai akhir.</li>
                                </ul>
                            </div>
                            <div class="tab-pane fade" id="sop-monitoring">
                                <h6 class="fw-bold mb-3 text-primary">Rekapitulasi & Laporan</h6>
                                <p class="text-muted small">Fitur rekapitulasi memungkinkan wali kelas dan admin
                                    melihat:</p>
                                <div class="alert alert-info rounded-4 small py-2">
                                    <i class="bi bi-info-circle me-2"></i> Persentase kehadiran bulanan dan akumulasi
                                    nilai harian.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 bg-light text-center">
                <button type="button" class="btn btn-dark rounded-pill px-5 fw-bold"
                    data-bs-dismiss="modal">Mengerti</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Auto-Merge Jadwal Ganda -->
<div class="modal fade" id="modalMergeDuplikat" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
            <div class="modal-header border-0 p-4" style="background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); color: white;">
                <div class="d-flex align-items-center">
                    <div class="bg-warning bg-opacity-20 text-warning rounded-3 p-2 me-3">
                        <i class="bi bi-intersect fs-3"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0 text-white">Penyatuan Jadwal Ganda (Smart Auto-Merge)</h5>
                        <small class="text-white-50">Deteksi & satukan nilai siswa dari mata pelajaran yang memiliki jadwal ganda</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4" style="background: #f8fafc; min-height: 380px;">
                <!-- Loading State -->
                <div id="mergeLoading" class="text-center py-5">
                    <div class="spinner-border text-primary mb-3" style="width: 3rem; height: 3rem;" role="status"></div>
                    <h6 class="fw-bold text-dark">Memindai Jadwal Ganda...</h6>
                    <small class="text-muted">Sistem sedang memeriksa jadwal dan data nilai di seluruh kelas...</small>
                </div>

                <!-- Empty State (No duplicates) -->
                <div id="mergeEmpty" class="text-center py-5 d-none">
                    <div class="bg-success bg-opacity-10 text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                        <i class="bi bi-check-circle-fill fs-1"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-1">Semua Jadwal Rapi & Optimal</h5>
                    <p class="text-muted small mb-0">Tidak ditemukan mata pelajaran yang memiliki jadwal ganda di tahun ajaran aktif.</p>
                </div>

                <!-- Content State (Duplicates Found) -->
                <div id="mergeContent" class="d-none">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3 p-3 bg-white rounded-4 shadow-sm border">
                        <div class="d-flex align-items-center">
                            <span class="badge bg-danger rounded-pill px-3 py-2 me-2 fs-6" id="badgeTotalGanda">0</span>
                            <div>
                                <h6 class="fw-bold mb-0 text-dark">Mata Pelajaran Ganda Ditemukan</h6>
                                <small class="text-muted">Nilai siswa (Tugas, UH, UTS, UAS, Sikap), materi & kuis akan disatukan tanpa ada yang hilang.</small>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-secondary rounded-pill px-3 btn-sm" id="btnRefreshScan">
                                <i class="bi bi-arrow-clockwise me-1"></i> Pindai Ulang
                            </button>
                            <button type="button" class="btn btn-primary rounded-pill px-4 btn-sm fw-bold shadow-sm" id="btnMergeAll">
                                <i class="bi bi-magic me-1"></i> Gabungkan Semua Otomatis
                            </button>
                        </div>
                    </div>

                    <div id="mergeListContainer" class="d-flex flex-column gap-3">
                        <!-- Kartu-kartu mapel ganda akan dirender via JS di sini -->
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 p-3 bg-white d-flex justify-content-between">
                <small class="text-muted"><i class="bi bi-shield-check text-success me-1"></i> Nilai aman 100%: sistem memindahkan nilai yang kosong dan mengambil nilai terbaik jika terjadi tumpang tindih.</small>
                <button type="button" class="btn btn-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah/Edit Jadwal -->
<div class="modal fade" id="modalJadwal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
            <form action="<?= base_url('akademik/simpan_jadwal')?>" method="post" id="formJadwal">
                <div class="modal-header border-0 p-4"
                    style="background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); color: white;">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-20 rounded-3 p-2 me-3">
                            <i class="bi bi-calendar-range fs-4"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold mb-0" id="modalTitle">Tambah Jadwal Baru</h5>
                            <small class="text-white-50">Mapping Pengampu Mata Pelajaran</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" name="id" id="jadwal_id">
                    <input type="hidden" name="rombel_id" id="locked_rombel_id" disabled>
                    <input type="hidden" name="mapel_id" id="locked_mapel_id" disabled>

                    <div id="nilaiLockInfo" class="alert alert-info border-0 rounded-3 mb-4 d-none" role="alert">
                        <i class="bi bi-shield-lock me-2"></i>
                        Jadwal ini sudah memiliki nilai. Kelas dan mata pelajaran dikunci, tetapi hari, jam,
                        dan guru pengampu tetap dapat diubah.
                    </div>

                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Target Kelas (Rombel)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0"><i class="bi bi-door-open"></i></span>
                                <select name="rombel_id[]" id="rombel_id" class="form-select border-0 bg-light py-2"
                                    multiple="multiple" required style="border-radius: 0 12px 12px 0;">
                                    <option value="">-- Pilih Kelas --</option>
                                    <?php foreach ($rombel as $r): ?>
                                    <option value="<?= $r->rombel_id?>">
                                        <?= $r->rombel_nama?>
                                    </option>
                                    <?php
endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Mata Pelajaran</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0"><i class="bi bi-book"></i></span>
                                <select name="mapel_id" id="mapel_id" class="form-select border-0 bg-light py-2"
                                    required style="border-radius: 0 12px 12px 0;">
                                    <option value="">-- Pilih Mapel --</option>
                                    <?php foreach ($mapel as $m): ?>
                                    <option value="<?= $m->id?>">
                                        <?= $m->nama_mapel?>
                                    </option>
                                    <?php
endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Guru Pengampu</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0"><i
                                        class="bi bi-person-badge"></i></span>
                                <select name="guru_id" id="guru_id" class="form-select border-0 bg-light py-2" required
                                    style="border-radius: 0 12px 12px 0;">
                                    <option value="">-- Pilih Guru --</option>
                                    <?php foreach ($guru as $g): ?>
                                    <option value="<?= $g->guru_id?>">
                                        <?= $g->guru_namalengkap?>
                                    </option>
                                    <?php
endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Hari</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0"><i class="bi bi-calendar-day"></i></span>
                                <select name="hari" id="hari" class="form-select border-0 bg-light py-2"
                                    style="border-radius: 0 12px 12px 0;" onchange="applyJamSlot()">
                                    <option value="">-- Pilih Hari --</option>
                                    <option value="Senin">Senin</option>
                                    <option value="Selasa">Selasa</option>
                                    <option value="Rabu">Rabu</option>
                                    <option value="Kamis">Kamis</option>
                                    <option value="Jumat">Jumat</option>
                                    <option value="Sabtu">Sabtu</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Jam Mulai (Ke-)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0"><i class="bi bi-clock"></i></span>
                                <select id="jam_ke_mulai" class="form-select border-0 bg-light py-2" style="border-radius: 0 12px 12px 0;" onchange="applyJamSlot()">
                                    <option value="">-- Pilih --</option>
                                    <?php for($i=1; $i<=10; $i++): ?>
                                    <option value="<?= $i ?>"><?= $i ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Jam Selesai (Ke-)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0"><i class="bi bi-clock"></i></span>
                                <select id="jam_ke_selesai" class="form-select border-0 bg-light py-2" style="border-radius: 0 12px 12px 0;" onchange="applyJamSlot()">
                                    <option value="">-- Pilih --</option>
                                    <?php for($i=1; $i<=10; $i++): ?>
                                    <option value="<?= $i ?>"><?= $i ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 mt-2">
                            <div class="alert alert-info rounded-4 small py-2 border-0 bg-opacity-10 text-info" id="waktuInfo" style="display:none;">
                                <i class="bi bi-info-circle me-2"></i> Waktu Asli: <span id="waktuText" class="fw-bold"></span>
                            </div>
                            <!-- Hidden time fields that get submitted -->
                            <input type="hidden" name="jam_mulai" id="jam_mulai">
                            <input type="hidden" name="jam_selesai" id="jam_selesai">
                        </div>
                    </div>

                    <div class="alert alert-warning rounded-4 small py-2 mt-4 border-0 bg-opacity-10 text-warning">
                        <i class="bi bi-info-circle me-2"></i> Slot yang sudah terisi tidak akan ditimpa sehingga
                        jadwal dan nilai tetap aman.
                    </div>

                    <div id="swapScheduleOption" class="border rounded-4 p-3 mt-3 d-none">
                        <div class="form-check form-switch mb-1">
                            <input class="form-check-input" type="checkbox" role="switch"
                                   name="swap_if_conflict" id="swap_if_conflict" value="1">
                            <label class="form-check-label fw-bold" for="swap_if_conflict">
                                Tukar jadwal jika slot tujuan sudah terisi
                            </label>
                        </div>
                        <small class="text-muted d-block ms-4">
                            Kedua pelajaran akan bertukar hari dan jam. Jadwal ID, siswa, materi, dan seluruh nilai
                            masing-masing tetap terhubung dan tidak dihapus.
                        </small>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 bg-light d-flex">
                    <a href="javascript:void(0)" id="btnDeleteJadwal" class="btn btn-danger rounded-pill px-4 fw-bold me-auto d-none" onclick="return confirm('Yakin ingin menghapus jadwal ini?')">
                        <i class="bi bi-trash-fill"></i> Hapus
                    </a>
                    <button type="button" class="btn btn-secondary rounded-pill px-4 fw-bold"
                        data-bs-dismiss="modal">Batalkan</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm">
                        <i class="bi bi-save2-fill me-2"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function () {
        // Data jadwal untuk validasi duplikasi di frontend
        <?php
        $jadwal_map = [];
        foreach ($jadwal as $j) {
            if (!isset($jadwal_map[$j->rombel_id])) {
                $jadwal_map[$j->rombel_id] = [];
            }
            $jadwal_map[$j->rombel_id][] = [
                'mapel_id' => $j->mapel_id,
                'jadwal_id' => $j->id
            ];
        }
        ?>
        const existingJadwal = <?= json_encode($jadwal_map) ?>;

        // Initialize Select2 for modal inputs
        function initSelect2() {
            $('#rombel_id, #mapel_id, #guru_id').select2({
                dropdownParent: $('#modalJadwal'),
                width: '100%',
                placeholder: $(this).data('placeholder')
            });
        }
        initSelect2();

        // Jadwal yang sudah memiliki nilai tetap boleh dipindahkan hari/jam/gurunya.
        // Rombel dan mapel dikunci agar relasi nilai tidak berubah. Hidden input memastikan
        // nilai aslinya tetap terkirim walaupun select dalam keadaan disabled.
        function setNilaiProtectedFields(isProtected, rombelId = '', mapelId = '') {
            $('#rombel_id, #mapel_id').prop('disabled', isProtected).trigger('change.select2');
            $('#locked_rombel_id').prop('disabled', !isProtected).val(isProtected ? rombelId : '');
            $('#locked_mapel_id').prop('disabled', !isProtected).val(isProtected ? mapelId : '');
            $('#nilaiLockInfo').toggleClass('d-none', !isProtected);
        }

        // Filter multi-select untuk tampilan grid. Filter hanya mengubah tampilan;
        // seluruh data jadwal tetap utuh dan dapat dikembalikan melalui tombol Reset.
        $('#gridFilterMapel').select2({
            width: '100%',
            closeOnSelect: false,
            placeholder: 'Pilih satu atau beberapa mata pelajaran'
        });
        $('#gridFilterGuru').select2({
            width: '100%',
            closeOnSelect: false,
            placeholder: 'Pilih satu atau beberapa guru'
        });

        function applyGridFilter() {
            const selectedMapel = ($('#gridFilterMapel').val() || []).map(String);
            const selectedGuru = ($('#gridFilterGuru').val() || []).map(String);
            const filterActive = selectedMapel.length > 0 || selectedGuru.length > 0;
            const matchedIds = new Set();
            let visibleRombel = 0;

            $('.schedule-card').each(function () {
                const card = $(this);
                const mapelMatch = selectedMapel.length === 0 || selectedMapel.includes(String(card.attr('data-filter-mapel')));
                const guruMatch = selectedGuru.length === 0 || selectedGuru.includes(String(card.attr('data-filter-guru')));
                const visible = mapelMatch && guruMatch;

                card.toggle(visible);
                if (visible) {
                    matchedIds.add(String(card.attr('data-filter-id')));
                }
            });

            $('.jadwal-page').each(function () {
                const page = $(this);
                const hasMatch = page.find('.schedule-card:visible').length > 0;
                page.toggleClass('d-none', filterActive && !hasMatch);
                if (!filterActive || hasMatch) {
                    visibleRombel++;
                }
            });

            $('.btn-add-grid').toggle(!filterActive);
            $('.cell-data').each(function () {
                const cell = $(this);
                const visibleConflictItems = cell.find('.schedule-conflict-item:visible').length;
                cell.toggleClass('has-conflict', visibleConflictItems > 1);
                cell.find('.conflict-summary').toggle(visibleConflictItems > 1);
            });

            $('#gridFilterEmpty').toggleClass('d-none', !filterActive || matchedIds.size > 0);
            $('#gridFilterResult').text(
                filterActive
                    ? `${matchedIds.size} jadwal ditemukan pada ${visibleRombel} rombel.`
                    : 'Menampilkan semua jadwal.'
            );
        }

        $('#gridFilterMapel, #gridFilterGuru').on('change', applyGridFilter);
        $('#resetGridFilter').on('click', function () {
            $('#gridFilterMapel, #gridFilterGuru').val(null).trigger('change');
        });

        const jadwalWaktu = {
            'default': [
                <?php foreach ($time_slots as $idx => $ts): ?>
                { jam: <?= (int) $idx ?>, mulai: '<?= $ts['start_colon'] ?>', selesai: '<?= $ts['end_colon'] ?>' },
                <?php endforeach; ?>
            ],
            'Jumat': [
                <?php foreach ($time_slots as $idx => $ts): ?>
                { jam: <?= (int) $idx ?>, mulai: '<?= $ts['j_start_colon'] ?>', selesai: '<?= $ts['j_end_colon'] ?>' },
                <?php endforeach; ?>
            ]
        };

        window.applyJamSlot = function() {
            const hari = $('#hari').val();
            const jamMulai = parseInt($('#jam_ke_mulai').val());
            const jamSelesai = parseInt($('#jam_ke_selesai').val());

            if (hari && jamMulai && jamSelesai) {
                if (jamSelesai < jamMulai) {
                    $('#jam_ke_selesai').val(jamMulai);
                    return applyJamSlot();
                }

                const jadwalList = jadwalWaktu[hari === 'Jumat' ? 'Jumat' : 'default'];
                
                const startItem = jadwalList.find(x => x.jam === jamMulai);
                const endItem = jadwalList.find(x => x.jam === jamSelesai);

                if (startItem && endItem) {
                    $('#jam_mulai').val(startItem.mulai);
                    $('#jam_selesai').val(endItem.selesai);
                    
                    $('#waktuText').text(startItem.mulai + ' s.d ' + endItem.selesai);
                    $('#waktuInfo').show();
                } else {
                    $('#waktuInfo').hide();
                }
            } else {
                $('#waktuInfo').hide();
            }
        };


        // Ensure Select2 works well with the edit button
        // When edit button is clicked, we need to trigger 'change' so Select2 updates its UI

        // Initialize DataTable with Premium Configuration
        var tableJadwal = $('#tableJadwal').DataTable({
            paging: true,
            pageLength: 25,
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Semua"]],
            language: {
                search: "Cari Jadwal:",
                lengthMenu: "_MENU_",
                info: "Showing _TOTAL_ schedule items",
                paginate: {
                    previous: "<i class='bi bi-chevron-left'></i>",
                    next: "<i class='bi bi-chevron-right'></i>"
                }
            },
            responsive: true,
            columnDefs: [
                { orderable: false, targets: [4] }
            ]
        });

        // Filter event listeners
        $('#filterKelas').on('change', function () {
            tableJadwal.column(1).search(this.value).draw();
        });
        
        $('#filterMapel').on('change', function () {
            tableJadwal.column(2).search(this.value).draw();
        });
        
        $('#filterGuru').on('change', function () {
            tableJadwal.column(3).search(this.value).draw();
        });

        // Edit Button Handler
        $(document).on('click', '.btn-edit', function () {
            const id = $(this).data('id');
            const rombelId = $(this).data('rombel');
            const mapelId = $(this).data('mapel');
            const hasNilai = Number($(this).data('has-nilai')) > 0;
            $('#modalTitle').text('Edit Jadwal Pelajaran');
            $('#swapScheduleOption').removeClass('d-none');
            $('#swap_if_conflict').prop('checked', false);
            $('#btnDeleteJadwal').attr('href', '<?= base_url('akademik/delete_jadwal/') ?>' + id).removeClass('d-none');
            $('#jadwal_id').val(id);
            setNilaiProtectedFields(false);
            $('#rombel_id').val([rombelId]).trigger('change');
            $('#mapel_id').val(mapelId).trigger('change');
            $('#guru_id').val($(this).data('guru')).trigger('change');
            $('#hari').val($(this).data('hari'));
            setNilaiProtectedFields(hasNilai, rombelId, mapelId);

            // Pre-select jam slot based on existing times
            const mulai = $(this).data('mulai');
            const selesai = $(this).data('selesai');
            $('#jam_mulai').val(mulai);
            $('#jam_selesai').val(selesai);
            
            const hari = $(this).data('hari');
            const jadwalList = jadwalWaktu[hari === 'Jumat' ? 'Jumat' : 'default'];
            
            let foundMulai = '';
            let foundSelesai = '';
            
            if (jadwalList) {
                // Remove seconds if present in data, e.g., '07:15:00' -> '07:15'
                const parseTime = (t) => t ? t.substring(0, 5) : '';
                
                const startItem = jadwalList.find(x => x.mulai === parseTime(mulai));
                if (startItem) foundMulai = startItem.jam;
                
                const endItem = jadwalList.find(x => x.selesai === parseTime(selesai));
                if (endItem) foundSelesai = endItem.jam;
            }
            
            $('#jam_ke_mulai').val(foundMulai);
            $('#jam_ke_selesai').val(foundSelesai);
            applyJamSlot();
            
            $('#modalJadwal').modal('show');
        });

        // Grid Empty Cell Add Button Handler
        $(document).on('click', '.btn-add-grid', function () {
            $('#modalTitle').text('Tambah Jadwal Pelajaran');
            $('#swapScheduleOption').addClass('d-none');
            $('#swap_if_conflict').prop('checked', false);
            $('#btnDeleteJadwal').addClass('d-none');
            $('#jadwal_id').val('');
            setNilaiProtectedFields(false);
            $('#formJadwal')[0].reset();
            
            $('#rombel_id').val([$(this).data('rombel')]).trigger('change');
            $('#mapel_id').val('').trigger('change');
            $('#guru_id').val('').trigger('change');
            $('#hari').val($(this).data('hari'));

            const mulai = $(this).data('mulai');
            const selesai = $(this).data('selesai');
            $('#jam_mulai').val(mulai);
            $('#jam_selesai').val(selesai);
            
            const hari = $(this).data('hari');
            const jadwalList = jadwalWaktu[hari === 'Jumat' ? 'Jumat' : 'default'];
            
            let foundMulai = '';
            let foundSelesai = '';
            
            if (jadwalList) {
                const parseTime = (t) => t ? t.substring(0, 5) : '';
                
                const startItem = jadwalList.find(x => x.mulai === parseTime(mulai));
                if (startItem) foundMulai = startItem.jam;
                
                const endItem = jadwalList.find(x => x.selesai === parseTime(selesai));
                if (endItem) foundSelesai = endItem.jam;
            }
            
            $('#jam_ke_mulai').val(foundMulai);
            $('#jam_ke_selesai').val(foundSelesai);
            applyJamSlot();
            
            $('#modalJadwal').modal('show');
        });

        // Reset Modal on Hidden
        $('#modalJadwal').on('hidden.bs.modal', function () {
            $('#modalTitle').text('Tambah Jadwal Baru');
            $('#swapScheduleOption').addClass('d-none');
            $('#swap_if_conflict').prop('checked', false);
            $('#jadwal_id').val('');
            setNilaiProtectedFields(false);
            $('#formJadwal')[0].reset();
            $('#rombel_id, #mapel_id, #guru_id, #hari, #jam_ke_mulai, #jam_ke_selesai').val('').trigger('change');
            $('#waktuInfo').hide();
        });

        // Custom Delete Confirmation
        $(document).on('click', '.btn-delete', function (e) {
            e.preventDefault();
            e.stopPropagation();
            const href = $(this).attr('href');
            Swal.fire({
                title: 'Hapus Jadwal?',
                text: "Mapping pengampu dan jadwal ini akan dihapus secara permanen.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                background: '#ffffff',
                customClass: {
                    popup: 'rounded-4',
                    confirmButton: 'rounded-pill px-4',
                    cancelButton: 'rounded-pill px-4'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = href;
                }
            });
        });

        // ==========================================
        // AUTO-MERGE JADWAL GANDA
        // ==========================================
        $('#btnBukaModalMerge').on('click', function() {
            $('#modalMergeDuplikat').modal('show');
            loadDuplikatJadwal();
        });

        $('#btnRefreshScan').on('click', function() {
            loadDuplikatJadwal();
        });

        function loadDuplikatJadwal() {
            $('#mergeLoading').removeClass('d-none');
            $('#mergeEmpty').addClass('d-none');
            $('#mergeContent').addClass('d-none');

            $.ajax({
                url: '<?= base_url("akademik/api_scan_duplikat_jadwal") ?>',
                type: 'GET',
                dataType: 'json',
                success: function(res) {
                    $('#mergeLoading').addClass('d-none');
                    if (!res.status) {
                        Swal.fire({
                            title: 'Perhatian',
                            text: res.message || 'Gagal memindai jadwal ganda.',
                            icon: 'warning',
                            confirmButtonText: 'Tutup'
                        });
                        return;
                    }
                    if (!res.data || res.data.length === 0) {
                        $('#mergeEmpty').removeClass('d-none');
                        return;
                    }

                    $('#badgeTotalGanda').text(res.total_duplikat);
                    renderMergeList(res.data);
                    $('#mergeContent').removeClass('d-none');
                },
                error: function(xhr, status, error) {
                    $('#mergeLoading').addClass('d-none');
                    let errMsg = 'Gagal memindai jadwal ganda.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errMsg = xhr.responseJSON.message;
                    } else if (xhr.responseText) {
                        errMsg += '<br><small class="text-danger text-start d-block mt-2" style="max-height:120px;overflow:auto;font-family:monospace;font-size:11px;">Status: ' + xhr.status + ' ' + error + '<br>' + $('<div>').text(xhr.responseText).html() + '</small>';
                    }
                    Swal.fire({
                        title: 'Error',
                        html: errMsg,
                        icon: 'error',
                        confirmButtonText: 'Tutup'
                    });
                }
            });
        }

        function renderMergeList(groups) {
            let html = '';
            groups.forEach((g, idx) => {
                const groupDataStr = encodeURIComponent(JSON.stringify(g));
                html += `
                <div class="card border-0 shadow-sm rounded-4 merge-card" style="overflow: hidden;">
                    <div class="card-header bg-white border-bottom p-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-primary rounded-pill px-3 py-1 fs-6">${escapeHtml(g.rombel_nama)}</span>
                            <h6 class="fw-bold mb-0 text-dark">${escapeHtml(g.nama_mapel)}</h6>
                            ${g.kode_mapel ? `<span class="badge bg-light text-muted border">${escapeHtml(g.kode_mapel)}</span>` : ''}
                        </div>
                        <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 fw-bold btn-merge-single shadow-sm"
                                data-group="${groupDataStr}">
                            <i class="bi bi-intersect me-1"></i> Gabungkan Mapel Ini
                        </button>
                    </div>
                    <div class="card-body p-3 bg-light bg-opacity-50">
                        <small class="text-muted fw-bold d-block mb-2">PILIH JADWAL YANG DIPERTAHANKAN (JADWAL UTAMA):</small>
                        <div class="row g-2">`;

                const colWidth = Math.max(4, Math.floor(12 / g.jadwal_items.length));
                g.jadwal_items.forEach((item) => {
                    const isRecommended = (item.id === g.recommended_utama_id);
                    html += `
                    <div class="col-md-${colWidth}">
                        <label class="d-block p-3 rounded-3 border bg-white h-100 position-relative" style="cursor: pointer;">
                            <div class="d-flex align-items-start gap-2">
                                <input type="radio" name="utama_${g.rombel_id}_${g.mapel_id}" value="${item.id}"
                                       class="form-check-input mt-1" ${isRecommended ? 'checked' : ''}>
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center justify-content-between mb-1">
                                        <span class="fw-bold text-dark">${escapeHtml(item.hari)} (${escapeHtml(item.jam_mulai)} - ${escapeHtml(item.jam_selesai)})</span>
                                        ${isRecommended ? '<span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill small">Rekomendasi</span>' : ''}
                                    </div>
                                    <div class="small text-muted mb-2"><i class="bi bi-person me-1"></i>${escapeHtml(item.nama_guru)}</div>
                                    <div class="d-flex flex-wrap gap-1">
                                        <span class="badge bg-light text-dark border">
                                            <i class="bi bi-people me-1"></i>${item.total_siswa} Siswa (${item.siswa_ada_nilai} dinilai)
                                        </span>
                                        <span class="badge ${item.total_cell_nilai > 0 ? 'bg-primary bg-opacity-10 text-primary' : 'bg-light text-muted'}">
                                            <i class="bi bi-award me-1"></i>${item.total_cell_nilai} Kolom Nilai
                                        </span>
                                        ${item.total_materi > 0 ? `<span class="badge bg-info bg-opacity-10 text-info"><i class="bi bi-journal me-1"></i>${item.total_materi} Materi</span>` : ''}
                                        ${item.total_kuis > 0 ? `<span class="badge bg-warning bg-opacity-10 text-warning"><i class="bi bi-lightning me-1"></i>${item.total_kuis} Kuis</span>` : ''}
                                    </div>
                                </div>
                            </div>
                        </label>
                    </div>`;
                });

                html += `
                        </div>
                    </div>
                </div>`;
            });

            $('#mergeListContainer').html(html);
        }

        function escapeHtml(text) {
            if (!text) return '';
            return $('<div>').text(text).html();
        }

        // Single Merge Handler
        $(document).on('click', '.btn-merge-single', function() {
            const groupData = JSON.parse(decodeURIComponent($(this).data('group')));
            const selectedUtamaId = parseInt($('input[name="utama_' + groupData.rombel_id + '_' + groupData.mapel_id + '"]:checked').val());

            if (!selectedUtamaId) {
                Swal.fire('Perhatian', 'Pilih salah satu jadwal yang ingin dipertahankan sebagai Jadwal Utama.', 'warning');
                return;
            }

            const dupItems = groupData.jadwal_items.filter(it => it.id !== selectedUtamaId);
            const utamaItem = groupData.jadwal_items.find(it => it.id === selectedUtamaId);

            Swal.fire({
                title: 'Gabungkan Jadwal?',
                html: `Gabungkan jadwal <b>${escapeHtml(groupData.nama_mapel)}</b> di kelas <b>${escapeHtml(groupData.rombel_nama)}</b>?<br><br>
                       Jadwal utama yang dipertahankan: <b>${escapeHtml(utamaItem.hari)} (${escapeHtml(utamaItem.jam_mulai)} - ${escapeHtml(utamaItem.jam_selesai)})</b>.<br>
                       <small class="text-success d-block mt-2"><i class="bi bi-shield-check"></i> Seluruh data nilai, materi, dan kuis akan disatukan tanpa ada yang hilang.</small>`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#4f46e5',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Gabungkan!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Memproses...',
                        text: 'Sedang menyatukan data nilai dan jadwal...',
                        allowOutsideClick: false,
                        didOpen: () => { Swal.showLoading(); }
                    });

                    let promises = dupItems.map(dup => {
                        return $.ajax({
                            url: '<?= base_url("akademik/merge_jadwal") ?>',
                            type: 'POST',
                            data: {
                                mode: 'single',
                                utama_id: selectedUtamaId,
                                dup_id: dup.id
                            },
                            dataType: 'json'
                        });
                    });

                    Promise.all(promises).then((responses) => {
                        let totalNilai = 0;
                        responses.forEach(r => {
                            if (r.status && r.merged_nilai_count) {
                                totalNilai += r.merged_nilai_count;
                            }
                        });

                        Swal.fire({
                            title: 'Berhasil!',
                            text: `Jadwal berhasil digabungkan. Nilai siswa berhasil disatukan dan diamankan.`,
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            loadDuplikatJadwal();
                        });
                    }).catch(() => {
                        Swal.fire('Error', 'Terjadi kesalahan saat menggabungkan jadwal.', 'error');
                    });
                }
            });
        });

        // Batch Merge All Handler
        $('#btnMergeAll').on('click', function() {
            Swal.fire({
                title: 'Gabungkan Semua Jadwal Ganda?',
                html: 'Sistem akan secara otomatis menyatukan nilai seluruh mata pelajaran ganda ke jadwal utama terbaik dan membersihkan jadwal duplikat.<br><br><span class="text-success"><i class="bi bi-shield-check"></i> Nilai siswa 100% aman dan tidak ada yang hilang.</span>',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#4f46e5',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Gabungkan Semua!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Memproses Penggabungan...',
                        text: 'Sedang menyatukan seluruh nilai siswa dan jadwal...',
                        allowOutsideClick: false,
                        didOpen: () => { Swal.showLoading(); }
                    });

                    $.ajax({
                        url: '<?= base_url("akademik/merge_jadwal") ?>',
                        type: 'POST',
                        data: { mode: 'all' },
                        dataType: 'json',
                        success: function(res) {
                            if (res.status) {
                                Swal.fire({
                                    title: 'Selesai!',
                                    text: res.message,
                                    icon: 'success',
                                    confirmButtonText: 'Muat Ulang Halaman'
                                }).then(() => {
                                    window.location.reload();
                                });
                            } else {
                                Swal.fire('Gagal', res.message || 'Gagal menggabungkan jadwal.', 'error');
                            }
                        },
                        error: function() {
                            Swal.fire('Error', 'Terjadi kesalahan server saat menggabungkan jadwal.', 'error');
                        }
                    });
                }
            });
        });

        <?php if ($this->session->userdata('level') == 'administrator'): ?>
        $('#btnGeneratePPP').on('click', function() {
            Swal.fire({
                title: 'Generate Jadwal PPP Semua Kelas?',
                html: 'Sistem akan mengisi jadwal <b>Pembiasaan Positif Pagi (PPP)</b> untuk <b>semua kelas aktif</b> di hari <b>Senin – Kamis</b> pada <b>Jam ke-1 &amp; ke-2</b> dengan pengampu <b>Wali Kelas masing-masing</b>.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                confirmButtonText: 'Ya, Generate Sekarang',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({ title: 'Memproses Jadwal PPP...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
                    $.post('<?= base_url("akademik/generate_jadwal_ppp") ?>', {}, function(res) {
                        if (res.status) {
                            Swal.fire({ icon: 'success', title: 'Selesai!', text: res.message })
                                .then(() => window.location.reload());
                        } else {
                            Swal.fire('Gagal', res.message || 'Gagal generate jadwal PPP.', 'error');
                        }
                    }, 'json').fail(function() {
                        Swal.fire('Error', 'Terjadi kesalahan server.', 'error');
                    });
                }
            });
        });

        $('#formSettingWaktu').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: '<?= base_url("akademik/simpan_waktu_pembelajaran") ?>',
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(res) {
                    if (res.status) {
                        Swal.fire({ icon: 'success', title: 'Tersimpan!', text: res.message, timer: 1500, showConfirmButton: false })
                            .then(() => window.location.reload());
                    } else {
                        Swal.fire('Gagal', res.message || 'Gagal menyimpan pengaturan waktu.', 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error', 'Terjadi kesalahan server.', 'error');
                }
            });
        });

        $('#btnResetWaktu').on('click', function() {
            Swal.fire({
                title: 'Reset ke Jadwal Standar?',
                text: 'Semua jam pelajaran & istirahat Senin-Kamis dan Jumat akan dikembalikan ke pengaturan awal.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Reset',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.post('<?= base_url("akademik/reset_waktu_pembelajaran") ?>', {}, function(res) {
                        if (res.status) {
                            Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 1400, showConfirmButton: false })
                                .then(() => window.location.reload());
                        }
                    }, 'json');
                }
            });
        });
        <?php endif; ?>
    });
</script>

<?php if ($this->session->userdata('level') == 'administrator'): ?>
<!-- Modal Setting Waktu Pembelajaran -->
<div class="modal fade" id="modalSettingWaktu" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form id="formSettingWaktu">
                <div class="modal-header border-0 bg-primary text-white p-4 rounded-top-4">
                    <div>
                        <h5 class="modal-title fw-bold mb-0"><i class="bi bi-clock-history me-2"></i>Pengaturan Waktu Pembelajaran</h5>
                        <small class="opacity-75">Atur jam pelajaran &amp; jam istirahat untuk Senin–Kamis dan hari Jumat</small>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <ul class="nav nav-pills mb-3 gap-2" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active rounded-pill fw-bold px-4" data-bs-toggle="pill" data-bs-target="#tab-reguler" type="button">Senin – Kamis</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link rounded-pill fw-bold px-4" data-bs-toggle="pill" data-bs-target="#tab-jumat" type="button">Jumat</button>
                        </li>
                    </ul>

                    <div class="tab-content">
                        <?php foreach (['reguler' => 'Senin – Kamis', 'jumat' => 'Jumat'] as $ht_key => $ht_title): ?>
                        <div class="tab-pane fade <?= $ht_key === 'reguler' ? 'show active' : '' ?>" id="tab-<?= $ht_key ?>">
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width: 90px;">Tipe</th>
                                            <th>Label</th>
                                            <th style="width: 130px;">Jam Mulai</th>
                                            <th style="width: 130px;">Jam Selesai</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($waktu_raw[$ht_key] as $wr): ?>
                                        <tr class="<?= $wr->tipe === 'istirahat' ? 'table-secondary' : '' ?>">
                                            <td class="text-center small fw-bold">
                                                <?= $wr->tipe === 'istirahat' ? '<span class="badge bg-secondary">Istirahat</span>' : '<span class="badge bg-primary">Jam ' . (int)$wr->jam_ke . '</span>' ?>
                                            </td>
                                            <td>
                                                <input type="text" name="waktu[<?= (int)$wr->id ?>][label]" class="form-control form-control-sm" value="<?= htmlspecialchars($wr->label) ?>" required>
                                            </td>
                                            <td>
                                                <input type="time" name="waktu[<?= (int)$wr->id ?>][jam_mulai]" class="form-control form-control-sm" value="<?= htmlspecialchars($wr->jam_mulai) ?>" required>
                                            </td>
                                            <td>
                                                <input type="time" name="waktu[<?= (int)$wr->id ?>][jam_selesai]" class="form-control form-control-sm" value="<?= htmlspecialchars($wr->jam_selesai) ?>" required>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="modal-footer border-0 bg-light p-3 rounded-bottom-4 d-flex justify-content-between">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-3" id="btnResetWaktu">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Standar
                    </button>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-light border rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">
                            <i class="bi bi-save2 me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>
