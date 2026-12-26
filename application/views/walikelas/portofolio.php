<?php defined('BASEPATH') or exit('No direct script access allowed');
$rombel_nama = $rombel->rombel_nama ?? 'Kelas Perwalian';
$tahun_ajaran = $rombel->tahun_ajaran ?? '';
$wali_nama = $wali_guru->guru_namalengkap ?? ($this->session->userdata('nama') ?? 'Wali Kelas');
$wali_nip = $wali_guru->guru_nip ?? ($this->session->userdata('username') ?? '-');
$summary = $summary ?? [];
$portofolios = $portofolios ?? [];
$cluster_dist = $summary['cluster_dist'] ?? [];
$dominant_cluster = $summary['dominant_cluster'] ?? null;
$class_sem_avg = $summary['class_sem_avg'] ?? [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0, 6 => 0];
$porto_header_file = !empty($rombel->header_foto) ? basename((string) $rombel->header_foto) : '';
$porto_header_url = ($porto_header_file !== '' && file_exists(FCPATH . 'assets/uploads/header_kelas/' . $porto_header_file))
    ? base_url('assets/uploads/header_kelas/' . $porto_header_file)
    : '';
$porto_header_pos = !empty($rombel->header_posisi) ? (string) $rombel->header_posisi : '50%';

$resolve_siswa_foto = function ($foto) {
    $foto = trim((string) $foto);
    if ($foto === '') {
        return '';
    }
    if (file_exists(FCPATH . 'assets/foto_siswa/' . $foto)) {
        return base_url('assets/foto_siswa/' . $foto);
    }
    if (file_exists(FCPATH . 'assets/images/siswa/' . $foto)) {
        return base_url('assets/images/siswa/' . $foto);
    }
    return '';
};
?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>

<style>
    .porto-rekap-wrap {
        padding-top: 1.25rem;
        padding-bottom: 3rem;
    }

    .porto-hero {
        background: linear-gradient(135deg, #0b1f44 0%, #1e3a8a 58%, #0284c7 100%);
        color: #fff;
        border-radius: 20px;
        position: relative;
        overflow: hidden;
    }

    .porto-hero::after {
        content: '';
        position: absolute;
        width: 280px;
        height: 280px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(56, 189, 248, 0.25) 0%, transparent 70%);
        right: -70px;
        top: -90px;
        pointer-events: none;
    }

    .porto-kpi-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 16px 18px;
        height: 100%;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .porto-kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.07);
    }

    .porto-kpi-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        flex-shrink: 0;
    }

    .porto-panel {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04);
    }

    .porto-toolbar {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 14px 16px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
    }

    .porto-view-switch {
        background: #f1f5f9;
        padding: 4px;
        border-radius: 12px;
        display: inline-flex;
        gap: 4px;
    }

    .porto-view-btn {
        border: none;
        background: transparent;
        color: #475569;
        font-weight: 600;
        font-size: 0.8rem;
        padding: 7px 14px;
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .porto-view-btn.active {
        background: #ffffff;
        color: #1d4ed8;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
    }

    .porto-avatar {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        object-fit: cover;
        flex-shrink: 0;
        border: 2px solid #e2e8f0;
    }

    .porto-avatar-init {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: linear-gradient(135deg, #dbeafe, #e0e7ff);
        color: #1d4ed8;
        font-weight: 800;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .porto-table thead th {
        background: #f8fafc;
        color: #475569;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        border-bottom: 1px solid #e2e8f0;
        white-space: nowrap;
        padding: 11px 10px;
    }

    .porto-table tbody td {
        padding: 11px 10px;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.82rem;
    }

    .porto-table tbody tr:hover {
        background: #f8fafc;
    }

    .porto-sem-pill {
        display: inline-block;
        min-width: 36px;
        text-align: center;
        padding: 3px 6px;
        border-radius: 7px;
        font-size: 0.72rem;
        font-weight: 700;
    }

    .porto-student-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }

    .porto-student-card:hover {
        transform: translateY(-2px);
        border-color: #bfdbfe;
        box-shadow: 0 12px 24px rgba(15, 23, 42, 0.08);
    }

    .porto-student-card-head {
        padding: 14px 16px;
        background: linear-gradient(135deg, #f8fafc 0%, #eff6ff 100%);
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .porto-sem-mini-grid {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 6px;
    }

    .porto-sem-mini-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        padding: 5px 4px;
        text-align: center;
    }

    .porto-sem-mini-box .s-lbl {
        font-size: 0.62rem;
        color: #64748b;
        font-weight: 700;
        display: block;
    }

    .porto-sem-mini-box .s-val {
        font-size: 0.78rem;
        font-weight: 800;
        color: #0f172a;
    }

    .porto-rank-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 30px;
        height: 26px;
        padding: 0 8px;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 800;
    }

    .porto-rank-1 { background: #fef3c7; color: #b45309; border: 1px solid #fcd34d; }
    .porto-rank-2 { background: #e2e8f0; color: #334155; border: 1px solid #cbd5e1; }
    .porto-rank-3 { background: #ffedd5; color: #c2410c; border: 1px solid #fdba74; }
    .porto-rank-other { background: #f1f5f9; color: #475569; }

    .porto-print-header {
        display: none;
    }

    @media print {
        .sidebar,
        .top-header,
        .mobile-header,
        .mobile-dock,
        .no-print {
            display: none !important;
        }

        body {
            padding: 0 !important;
            margin: 0 !important;
            background: #ffffff !important;
        }

        .porto-rekap-wrap {
            padding: 0 !important;
        }

        .porto-hero {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
            border-radius: 10px;
            padding: 14px 18px !important;
            margin-bottom: 12px !important;
        }

        .porto-kpi-card,
        .porto-panel,
        .porto-student-card {
            box-shadow: none !important;
            break-inside: avoid;
        }

        .porto-table tbody td,
        .porto-table thead th {
            padding: 6px 6px !important;
            font-size: 10px !important;
        }
    }
</style>

<div class="container-fluid px-3 px-md-4 porto-rekap-wrap">
    <!-- Hero Header Rekap Portofolio Kelas -->
    <div class="porto-hero p-3 p-md-4 mb-3 shadow-sm"
         <?php if ($porto_header_url !== ''): ?>
             style="background: linear-gradient(180deg, rgba(11, 24, 58, 0.45) 0%, rgba(11, 24, 58, 0.82) 100%), url('<?= htmlspecialchars($porto_header_url, ENT_QUOTES, 'UTF-8') ?>') center <?= htmlspecialchars($porto_header_pos, ENT_QUOTES, 'UTF-8') ?> / cover no-repeat;"
         <?php endif; ?>>
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 position-relative" style="z-index: 2;">
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="badge bg-warning text-dark rounded-pill fw-bold px-3">
                        <i class="bi bi-collection-fill me-1"></i> REKAP PORTOFOLIO SEMUA SISWA
                    </span>
                    <span class="badge bg-white bg-opacity-20 text-white rounded-pill px-3">
                        Kelas <?= htmlspecialchars($rombel_nama) ?>
                    </span>
                    <?php if ($tahun_ajaran !== ''): ?>
                        <span class="badge bg-white bg-opacity-15 text-white rounded-pill px-3">
                            TA <?= htmlspecialchars($tahun_ajaran) ?>
                        </span>
                    <?php endif; ?>
                </div>
                <h4 class="fw-bold mb-1 text-white">Portofolio Akademik, Potensi &amp; Prestasi Kelas <?= htmlspecialchars($rombel_nama) ?></h4>
                <div class="small text-white-50">
                    Wali Kelas: <strong class="text-white"><?= htmlspecialchars($wali_nama) ?></strong>
                    (NIP. <?= htmlspecialchars($wali_nip) ?>)
                    &bull; Total <strong class="text-white"><?= (int) ($summary['total_siswa'] ?? count($portofolios)) ?> Siswa</strong> dalam 1 halaman
                </div>
            </div>
            <div class="no-print d-flex flex-wrap gap-2">
                <a href="<?= base_url('walikelas') ?>" class="btn btn-sm btn-outline-light rounded-pill px-3 fw-semibold">
                    <i class="bi bi-arrow-left me-1"></i> Dashboard
                </a>
                <button type="button" id="btnExportExcelPorto" class="btn btn-sm btn-success rounded-pill px-3 fw-semibold shadow-sm">
                    <i class="bi bi-file-earmark-excel-fill me-1"></i> Export Excel
                </button>
                <button type="button" onclick="window.print()" class="btn btn-sm btn-light text-primary rounded-pill px-3 fw-bold shadow-sm">
                    <i class="bi bi-printer-fill me-1"></i> Cetak / PDF
                </button>
            </div>
        </div>
    </div>

    <!-- 4 KPI Ringkasan Kelas -->
    <div class="row g-3 mb-3">
        <div class="col-6 col-xl-3">
            <div class="porto-kpi-card d-flex align-items-center gap-3">
                <div class="porto-kpi-icon" style="background: rgba(37, 99, 235, 0.12); color: #2563eb;">
                    <i class="bi bi-mortarboard-fill"></i>
                </div>
                <div class="overflow-hidden">
                    <div class="small text-muted fw-semibold">Rata-rata Kelas (S1–S6)</div>
                    <div class="fs-4 fw-bold text-primary lh-sm">
                        <?= ($summary['class_overall_avg'] ?? 0) > 0 ? $summary['class_overall_avg'] : '-' ?>
                    </div>
                    <small class="text-muted"><?= (int) ($summary['graded_siswa'] ?? 0) ?> / <?= (int) ($summary['total_siswa'] ?? 0) ?> siswa terdata</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="porto-kpi-card d-flex align-items-center gap-3">
                <div class="porto-kpi-icon" style="background: rgba(16, 185, 129, 0.12); color: #059669;">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
                <div class="overflow-hidden">
                    <div class="small text-muted fw-semibold">Tren Perkembangan Nilai</div>
                    <div class="d-flex flex-wrap gap-1 mt-1">
                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill">
                            <i class="bi bi-arrow-up-short"></i><?= (int) ($summary['trend_up'] ?? 0) ?> Naik
                        </span>
                        <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill">
                            <?= (int) ($summary['trend_stable'] ?? 0) ?> Stabil
                        </span>
                        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill">
                            <i class="bi bi-arrow-down-short"></i><?= (int) ($summary['trend_down'] ?? 0) ?> Turun
                        </span>
                    </div>
                    <small class="text-muted">Perbandingan awal s.d. akhir</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="porto-kpi-card d-flex align-items-center gap-3">
                <div class="porto-kpi-icon" style="background: rgba(245, 158, 11, 0.14); color: #d97706;">
                    <i class="bi bi-trophy-fill"></i>
                </div>
                <div class="overflow-hidden">
                    <div class="small text-muted fw-semibold">Prestasi &amp; Reward Kelas</div>
                    <div class="fs-4 fw-bold text-warning lh-sm">
                        <?= number_format((int) ($summary['total_reward_count'] ?? 0)) ?>
                        <span class="fs-6 fw-normal text-muted">catatan</span>
                    </div>
                    <small class="text-muted">Total <?= number_format((int) ($summary['total_reward_points'] ?? 0)) ?> poin prestasi</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="porto-kpi-card d-flex align-items-center gap-3">
                <div class="porto-kpi-icon" style="background: rgba(14, 165, 233, 0.12); color: #0284c7;">
                    <i class="bi bi-bullseye"></i>
                </div>
                <div class="overflow-hidden">
                    <div class="small text-muted fw-semibold">Klaster Potensi Dominan</div>
                    <div class="fw-bold text-dark text-truncate mt-1" style="font-size: 0.92rem;"
                         title="<?= htmlspecialchars($dominant_cluster['nama'] ?? 'Belum cukup data') ?>">
                        <?= htmlspecialchars($dominant_cluster['label'] ?? 'Belum cukup data') ?>
                    </div>
                    <small class="text-success fw-semibold">
                        <?= $dominant_cluster ? ((int) $dominant_cluster['count'] . ' siswa dominan') : '-' ?>
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik Ringkasan Kelas (Collapsible) -->
    <div class="collapse show mb-3" id="collapsePortoCharts">
        <div class="row g-3">
            <div class="col-lg-7">
                <div class="porto-panel p-3 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <h6 class="fw-bold mb-0"><i class="bi bi-activity text-primary me-1"></i> Tren Rata-rata Nilai Kelas (Semester 1 – 6)</h6>
                            <small class="text-muted">Akumulasi rerata rapor seluruh siswa kelas <?= htmlspecialchars($rombel_nama) ?></small>
                        </div>
                    </div>
                    <div style="height: 210px;">
                        <canvas id="chartKelasSem"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="porto-panel p-3 h-100">
                    <div class="mb-2">
                        <h6 class="fw-bold mb-0"><i class="bi bi-pie-chart-fill text-info me-1"></i> Sebaran Klaster Potensi Siswa</h6>
                        <small class="text-muted">Pemetaan kekuatan bidang studi utama siswa</small>
                    </div>
                    <div style="height: 210px;">
                        <canvas id="chartKelasCluster"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Toolbar Filter & Switch Mode Tampilan -->
    <div class="porto-toolbar mb-3 no-print">
        <div class="row g-2 align-items-center">
            <div class="col-12 col-lg-auto">
                <div class="porto-view-switch" role="tablist">
                    <button type="button" class="porto-view-btn active" id="btnModeTable" data-mode="table">
                        <i class="bi bi-table"></i> Tabel Rekap 1 Halaman
                    </button>
                    <button type="button" class="porto-view-btn" id="btnModeCards" data-mode="cards">
                        <i class="bi bi-grid-1x2-fill"></i> Kartu Portofolio Semua Siswa
                    </button>
                </div>
            </div>
            <div class="col-12 col-md-4 col-lg-3">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" id="portoSearch" class="form-control border-start-0" placeholder="Cari nama, NIS, mapel, ekskul...">
                </div>
            </div>
            <div class="col-6 col-md-3 col-lg-2">
                <select id="portoFilterCluster" class="form-select form-select-sm">
                    <option value="">Semua Klaster Potensi</option>
                    <?php foreach ($cluster_dist as $ck => $cd): ?>
                        <option value="<?= htmlspecialchars($ck) ?>"><?= htmlspecialchars($cd['label']) ?> (<?= (int) $cd['count'] ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-md-2 col-lg-2">
                <select id="portoFilterTrend" class="form-select form-select-sm">
                    <option value="">Semua Tren</option>
                    <option value="up">Tren Naik</option>
                    <option value="stable">Tren Stabil</option>
                    <option value="down">Tren Turun</option>
                </select>
            </div>
            <div class="col-6 col-md-3 col-lg-auto ms-lg-auto d-flex align-items-center gap-2">
                <select id="portoSortBy" class="form-select form-select-sm" style="min-width: 150px;">
                    <option value="nama">Urut: Nama A–Z</option>
                    <option value="avg_desc">Urut: Rata-rata Tertinggi</option>
                    <option value="reward_desc">Urut: Prestasi Tertinggi</option>
                    <option value="trend_desc">Urut: Tren Terbaik</option>
                </select>
                <button type="button" class="btn btn-sm btn-outline-secondary rounded-3 text-nowrap"
                        data-bs-toggle="collapse" data-bs-target="#collapsePortoCharts" title="Tampilkan/Sembunyikan Grafik">
                    <i class="bi bi-bar-chart"></i>
                </button>
            </div>
        </div>
        <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top small text-muted">
            <span>Menampilkan <strong class="text-dark" id="portoVisibleCount"><?= count($portofolios) ?></strong> dari <?= count($portofolios) ?> siswa</span>
            <span class="d-none d-md-inline">Klik <strong>Detail</strong> pada siswa untuk membuka portofolio lengkap + grafik individu</span>
        </div>
    </div>

    <?php if (empty($portofolios)): ?>
        <div class="porto-panel p-5 text-center text-muted">
            <i class="bi bi-people fs-1 d-block mb-2 opacity-50"></i>
            Belum ada data siswa terdaftar pada kelas <?= htmlspecialchars($rombel_nama) ?>.
        </div>
    <?php else: ?>
        <!-- ===== MODE 1: TABEL REKAP SEMUA SISWA (1 HALAMAN) ===== -->
        <div id="portoTableView" class="porto-panel overflow-hidden mb-3">
            <div class="table-responsive">
                <table class="table porto-table mb-0" id="tableRekapPortofolio">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 48px;">No</th>
                            <th class="text-center" style="width: 64px;">Rank</th>
                            <th style="min-width: 210px;">Identitas Siswa</th>
                            <th class="text-center">S1</th>
                            <th class="text-center">S2</th>
                            <th class="text-center">S3</th>
                            <th class="text-center">S4</th>
                            <th class="text-center">S5</th>
                            <th class="text-center">S6</th>
                            <th class="text-center">Rata2</th>
                            <th class="text-center">Tren</th>
                            <th style="min-width: 195px;">Klaster Potensi &amp; Arah Kuliah</th>
                            <th style="min-width: 175px;">Mapel Unggulan</th>
                            <th style="min-width: 140px;">Ekskul &amp; Prestasi</th>
                            <th class="text-center no-print" style="width: 100px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="portoTableBody">
                        <?php $row_no = 1; foreach ($portofolios as $p):
                            $s = $p['siswa'];
                            $nim = (string) ($s->nim ?? '');
                            $nama = trim((string) ($s->nama ?? 'Siswa'));
                            $nisn = trim((string) ($s->nisn ?? '-'));
                            $jk = strtoupper(trim((string) ($s->jenis_kelamin ?? '-')));
                            $foto_url = $resolve_siswa_foto($s->foto ?? '');
                            $words = preg_split('/\s+/', $nama);
                            $init = strtoupper(substr($words[0] ?? 'S', 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));

                            $best_cl = $p['best_cluster'];
                            $cl_key = $best_cl['key'] ?? '';
                            $trend_val = (float) $p['trend_delta'];
                            $trend_cat = ($p['filled_sem_cnt'] < 2) ? 'none' : ($trend_val > 0 ? 'up' : ($trend_val < 0 ? 'down' : 'stable'));
                            $rank = $p['rank_kelas'];
                            $rank_cls = $rank === 1 ? 'porto-rank-1' : ($rank === 2 ? 'porto-rank-2' : ($rank === 3 ? 'porto-rank-3' : 'porto-rank-other'));

                            $top3 = array_slice($p['top_mapels'], 0, 3);
                            $top3_text = implode(', ', array_map(function ($m) { return $m['label']; }, $top3));
                            $ekskul_text = implode(', ', array_map(function ($e) { return $e->nama_ekskul ?? ''; }, $p['ekskul_list']));
                            $search_blob = strtolower($nama . ' ' . $nim . ' ' . $nisn . ' ' . ($best_cl['nama'] ?? '') . ' ' . ($best_cl['kuliah'] ?? '') . ' ' . $top3_text . ' ' . $ekskul_text);
                        ?>
                            <tr class="porto-item"
                                data-search="<?= htmlspecialchars($search_blob) ?>"
                                data-cluster="<?= htmlspecialchars($cl_key) ?>"
                                data-trend="<?= htmlspecialchars($trend_cat) ?>"
                                data-nama="<?= htmlspecialchars(strtolower($nama)) ?>"
                                data-avg="<?= (float) $p['overall_avg'] ?>"
                                data-reward="<?= (int) $p['reward_points'] ?>"
                                data-trendval="<?= $trend_val ?>">
                                <td class="text-center text-muted fw-semibold porto-row-no"><?= $row_no++ ?></td>
                                <td class="text-center">
                                    <?php if ($rank !== null): ?>
                                        <span class="porto-rank-badge <?= $rank_cls ?>">#<?= (int) $rank ?></span>
                                    <?php else: ?>
                                        <span class="text-muted small">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <?php if ($foto_url !== ''): ?>
                                            <img src="<?= htmlspecialchars($foto_url) ?>" alt="" loading="lazy" class="porto-avatar">
                                        <?php else: ?>
                                            <span class="porto-avatar-init"><?= htmlspecialchars($init) ?></span>
                                        <?php endif; ?>
                                        <div class="overflow-hidden">
                                            <div class="fw-bold text-dark text-truncate" style="max-width: 190px;" title="<?= htmlspecialchars($nama) ?>">
                                                <?= htmlspecialchars($nama) ?>
                                            </div>
                                            <div class="text-muted" style="font-size: 0.72rem;">
                                                NIS: <?= htmlspecialchars($nim) ?> &bull; <?= htmlspecialchars($jk) ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <?php for ($si = 1; $si <= 6; $si++):
                                    $sv = $p['sem_avg'][$si] ?? 0;
                                    $pill_style = $sv >= 90
                                        ? 'background:#dcfce7;color:#15803d;'
                                        : ($sv >= 80 ? 'background:#dbeafe;color:#1d4ed8;'
                                        : ($sv > 0 ? 'background:#fef3c7;color:#b45309;' : 'background:#f1f5f9;color:#94a3b8;'));
                                ?>
                                    <td class="text-center">
                                        <span class="porto-sem-pill" style="<?= $pill_style ?>">
                                            <?= $sv > 0 ? number_format($sv, 1) : '-' ?>
                                        </span>
                                    </td>
                                <?php endfor; ?>
                                <td class="text-center">
                                    <span class="badge rounded-pill <?= $p['overall_avg'] > 0 ? 'bg-dark' : 'bg-secondary bg-opacity-50' ?> px-2 py-1" style="font-size: 0.76rem;">
                                        <?= $p['overall_avg'] > 0 ? number_format($p['overall_avg'], 2) : '-' ?>
                                    </span>
                                </td>
                                <td class="text-center text-nowrap">
                                    <?php if ($p['filled_sem_cnt'] < 2): ?>
                                        <span class="text-muted small">-</span>
                                    <?php elseif ($trend_val > 0): ?>
                                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2">
                                            <i class="bi bi-arrow-up-short"></i>+<?= $trend_val ?>
                                        </span>
                                    <?php elseif ($trend_val < 0): ?>
                                        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2">
                                            <i class="bi bi-arrow-down-short"></i><?= $trend_val ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-2">Stabil</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($best_cl): ?>
                                        <span class="badge rounded-pill mb-1" style="background: <?= htmlspecialchars($best_cl['color']) ?>; font-size: 0.68rem;">
                                            <?= htmlspecialchars($best_cl['short']) ?> (<?= $best_cl['avg'] ?>)
                                        </span>
                                        <div class="text-muted" style="font-size: 0.7rem; line-height: 1.35;">
                                            <?= htmlspecialchars($best_cl['kuliah']) ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted small">Belum cukup data</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($top3)): ?>
                                        <div class="d-flex flex-column gap-1">
                                            <?php foreach ($top3 as $tm): ?>
                                                <div class="d-flex justify-content-between align-items-center gap-2" style="font-size: 0.72rem;">
                                                    <span class="text-truncate" style="max-width: 130px;" title="<?= htmlspecialchars($tm['label']) ?>"><?= htmlspecialchars($tm['label']) ?></span>
                                                    <strong class="text-primary"><?= $tm['avg'] ?></strong>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted small">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1 mb-1">
                                        <?php if ($p['reward_count'] > 0): ?>
                                            <span class="badge bg-warning bg-opacity-20 text-dark border border-warning border-opacity-50 rounded-pill" style="font-size: 0.68rem;">
                                                <i class="bi bi-trophy-fill text-warning me-1"></i><?= (int) $p['reward_count'] ?> (+<?= (int) $p['reward_points'] ?> pt)
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted" style="font-size: 0.7rem;">0 prestasi</span>
                                        <?php endif; ?>
                                        <?php if ($p['jurnal_count'] > 0): ?>
                                            <span class="badge bg-info bg-opacity-10 text-info rounded-pill" style="font-size: 0.66rem;">
                                                <i class="bi bi-journal-text me-1"></i><?= (int) $p['jurnal_count'] ?> catatan
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <?php if (!empty($p['ekskul_list'])): ?>
                                        <div class="text-success text-truncate" style="font-size: 0.7rem; max-width: 160px;" title="<?= htmlspecialchars($ekskul_text) ?>">
                                            <i class="bi bi-award me-1"></i><?= htmlspecialchars($ekskul_text) ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center no-print">
                                    <div class="d-inline-flex gap-1">
                                        <button type="button"
                                                class="btn btn-sm btn-primary rounded-pill px-2.5 py-1 fw-semibold btn-open-porto"
                                                data-nim="<?= htmlspecialchars($nim) ?>"
                                                data-nama="<?= htmlspecialchars($nama) ?>"
                                                title="Lihat Portofolio Lengkap">
                                            <i class="bi bi-folder2-open"></i> Detail
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ===== MODE 2: KARTU PORTOFOLIO LENGKAP SEMUA SISWA (1 HALAMAN) ===== -->
        <div id="portoCardsView" class="row g-3 d-none">
            <?php foreach ($portofolios as $p):
                $s = $p['siswa'];
                $nim = (string) ($s->nim ?? '');
                $nama = trim((string) ($s->nama ?? 'Siswa'));
                $nisn = trim((string) ($s->nisn ?? '-'));
                $jk = strtoupper(trim((string) ($s->jenis_kelamin ?? '-')));
                $foto_url = $resolve_siswa_foto($s->foto ?? '');
                $words = preg_split('/\s+/', $nama);
                $init = strtoupper(substr($words[0] ?? 'S', 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));

                $best_cl = $p['best_cluster'];
                $cl_key = $best_cl['key'] ?? '';
                $trend_val = (float) $p['trend_delta'];
                $trend_cat = ($p['filled_sem_cnt'] < 2) ? 'none' : ($trend_val > 0 ? 'up' : ($trend_val < 0 ? 'down' : 'stable'));
                $rank = $p['rank_kelas'];
                $rank_cls = $rank === 1 ? 'porto-rank-1' : ($rank === 2 ? 'porto-rank-2' : ($rank === 3 ? 'porto-rank-3' : 'porto-rank-other'));

                $top3 = array_slice($p['top_mapels'], 0, 3);
                $top3_text = implode(', ', array_map(function ($m) { return $m['label']; }, $top3));
                $ekskul_text = implode(', ', array_map(function ($e) { return $e->nama_ekskul ?? ''; }, $p['ekskul_list']));
                $search_blob = strtolower($nama . ' ' . $nim . ' ' . $nisn . ' ' . ($best_cl['nama'] ?? '') . ' ' . ($best_cl['kuliah'] ?? '') . ' ' . $top3_text . ' ' . $ekskul_text);
            ?>
                <div class="col-12 col-xl-6 porto-card-col"
                     data-search="<?= htmlspecialchars($search_blob) ?>"
                     data-cluster="<?= htmlspecialchars($cl_key) ?>"
                     data-trend="<?= htmlspecialchars($trend_cat) ?>"
                     data-nama="<?= htmlspecialchars(strtolower($nama)) ?>"
                     data-avg="<?= (float) $p['overall_avg'] ?>"
                     data-reward="<?= (int) $p['reward_points'] ?>"
                     data-trendval="<?= $trend_val ?>">
                    <div class="porto-student-card">
                        <div class="porto-student-card-head">
                            <div class="d-flex align-items-center gap-3 overflow-hidden">
                                <?php if ($foto_url !== ''): ?>
                                    <img src="<?= htmlspecialchars($foto_url) ?>" alt="" loading="lazy" class="porto-avatar" style="width: 48px; height: 48px;">
                                <?php else: ?>
                                    <span class="porto-avatar-init" style="width: 48px; height: 48px; font-size: 0.95rem;"><?= htmlspecialchars($init) ?></span>
                                <?php endif; ?>
                                <div class="overflow-hidden">
                                    <div class="d-flex align-items-center gap-2 flex-wrap">
                                        <h6 class="fw-bold mb-0 text-dark text-truncate"><?= htmlspecialchars($nama) ?></h6>
                                        <?php if ($rank !== null): ?>
                                            <span class="porto-rank-badge <?= $rank_cls ?>">Rank #<?= (int) $rank ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="small text-muted">
                                        NIS: <?= htmlspecialchars($nim) ?> &bull; NISN: <?= htmlspecialchars($nisn) ?> &bull; <?= htmlspecialchars($jk) ?>
                                    </div>
                                </div>
                            </div>
                            <div class="text-end flex-shrink-0">
                                <div class="fs-5 fw-bold text-primary lh-1">
                                    <?= $p['overall_avg'] > 0 ? number_format($p['overall_avg'], 2) : '-' ?>
                                </div>
                                <div style="font-size: 0.68rem;">
                                    <?php if ($p['filled_sem_cnt'] < 2): ?>
                                        <span class="text-muted">Rata-rata S1–S6</span>
                                    <?php elseif ($trend_val > 0): ?>
                                        <span class="text-success fw-bold"><i class="bi bi-arrow-up-short"></i>Naik +<?= $trend_val ?></span>
                                    <?php elseif ($trend_val < 0): ?>
                                        <span class="text-danger fw-bold"><i class="bi bi-arrow-down-short"></i>Turun <?= $trend_val ?></span>
                                    <?php else: ?>
                                        <span class="text-secondary fw-semibold">Stabil</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="p-3 d-flex flex-column gap-3 flex-grow-1">
                            <!-- Nilai S1-S6 -->
                            <div>
                                <div class="small fw-bold text-muted mb-1"><i class="bi bi-bar-chart-line text-primary me-1"></i> Rerata Rapor Semester 1 – 6</div>
                                <div class="porto-sem-mini-grid">
                                    <?php for ($si = 1; $si <= 6; $si++):
                                        $sv = $p['sem_avg'][$si] ?? 0;
                                    ?>
                                        <div class="porto-sem-mini-box">
                                            <span class="s-lbl">S<?= $si ?></span>
                                            <span class="s-val <?= $sv >= 90 ? 'text-success' : ($sv >= 80 ? 'text-primary' : ($sv > 0 ? 'text-warning' : 'text-muted')) ?>">
                                                <?= $sv > 0 ? number_format($sv, 1) : '-' ?>
                                            </span>
                                        </div>
                                    <?php endfor; ?>
                                </div>
                            </div>

                            <!-- Potensi & Arah Kuliah -->
                            <div class="p-2.5 rounded-3" style="background: #f8fafc; border: 1px solid #e2e8f0; padding: 10px 12px;">
                                <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                                    <span class="small fw-bold text-dark"><i class="bi bi-bullseye text-info me-1"></i> Klaster Potensi Utama</span>
                                    <?php if ($best_cl): ?>
                                        <span class="badge rounded-pill" style="background: <?= htmlspecialchars($best_cl['color']) ?>; font-size: 0.68rem;">
                                            <?= htmlspecialchars($best_cl['short']) ?> (<?= $best_cl['avg'] ?>)
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <?php if ($best_cl): ?>
                                    <div class="small text-dark mb-1" style="font-size: 0.76rem;">
                                        <strong>Prodi Kuliah:</strong> <?= htmlspecialchars($best_cl['kuliah']) ?>
                                    </div>
                                    <div class="text-muted" style="font-size: 0.73rem;">
                                        <strong>Potensi Karir:</strong> <?= htmlspecialchars($best_cl['karir']) ?>
                                    </div>
                                <?php else: ?>
                                    <div class="small text-muted">Data nilai belum mencukupi untuk pemetaan potensi.</div>
                                <?php endif; ?>
                            </div>

                            <!-- Mapel Unggulan & Prestasi/Ekskul -->
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <div class="small fw-bold text-dark mb-1"><i class="bi bi-star-fill text-warning me-1"></i> Mapel Unggulan</div>
                                    <?php if (!empty($top3)): ?>
                                        <?php foreach ($top3 as $tm): ?>
                                            <div class="mb-1">
                                                <div class="d-flex justify-content-between" style="font-size: 0.74rem;">
                                                    <span class="text-truncate me-2"><?= htmlspecialchars($tm['label']) ?></span>
                                                    <strong class="text-primary"><?= $tm['avg'] ?></strong>
                                                </div>
                                                <div class="progress" style="height: 5px;">
                                                    <div class="progress-bar bg-primary" style="width: <?= min(100, $tm['avg']) ?>%;"></div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div class="small text-muted">Belum ada data nilai.</div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <div class="small fw-bold text-dark mb-1">
                                        <i class="bi bi-trophy-fill text-warning me-1"></i> Prestasi &amp; Ekskul
                                    </div>
                                    <?php if (!empty($p['reward_list'])): ?>
                                        <div class="mb-1">
                                            <span class="badge bg-warning text-dark rounded-pill mb-1" style="font-size: 0.68rem;">
                                                <?= (int) $p['reward_count'] ?> Prestasi &bull; +<?= (int) $p['reward_points'] ?> Poin
                                            </span>
                                            <ul class="ps-3 mb-1 text-muted" style="font-size: 0.72rem;">
                                                <?php foreach (array_slice($p['reward_list'], 0, 2) as $rw): ?>
                                                    <li><?= htmlspecialchars($rw->reward_nama ?? ($rw->nama_reward ?? 'Prestasi Siswa')) ?> (+<?= (int) ($rw->reward_point ?? ($rw->point ?? 0)) ?>)</li>
                                                <?php endforeach; ?>
                                            </ul>
                                        </div>
                                    <?php else: ?>
                                        <div class="text-muted mb-1" style="font-size: 0.73rem;">Belum ada catatan prestasi.</div>
                                    <?php endif; ?>

                                    <?php if (!empty($p['ekskul_list'])): ?>
                                        <div class="d-flex flex-wrap gap-1 mt-1">
                                            <?php foreach ($p['ekskul_list'] as $ek): ?>
                                                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill" style="font-size: 0.66rem;">
                                                    <?= htmlspecialchars($ek->nama_ekskul) ?><?= !empty($ek->jabatan) ? ' (' . htmlspecialchars($ek->jabatan) . ')' : '' ?>
                                                </span>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Catatan Pembinaan Terbaru (Jika ada) -->
                            <?php if (!empty($p['jurnal_list'])): $last_jw = $p['jurnal_list'][0]; ?>
                                <div class="p-2 rounded-3 bg-info bg-opacity-10 border border-info border-opacity-25" style="font-size: 0.73rem;">
                                    <div class="d-flex justify-content-between fw-semibold text-dark">
                                        <span><i class="bi bi-journal-text text-info me-1"></i><?= htmlspecialchars($last_jw->kategori ?? 'Catatan Wali Kelas') ?></span>
                                        <span class="text-muted"><?= !empty($last_jw->tanggal) ? date('d M Y', strtotime($last_jw->tanggal)) : '' ?></span>
                                    </div>
                                    <div class="text-muted text-truncate"><?= htmlspecialchars($last_jw->catatan ?? ($last_jw->keterangan ?? '-')) ?></div>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="px-3 py-2 bg-light border-top d-flex justify-content-between align-items-center no-print">
                            <span class="small text-muted">
                                <?php if ($p['pelanggaran_count'] > 0): ?>
                                    <i class="bi bi-exclamation-circle text-danger me-1"></i><?= (int) $p['pelanggaran_count'] ?> catatan disiplin (<?= (int) $p['pelanggaran_points'] ?> pt)
                                <?php else: ?>
                                    <i class="bi bi-shield-check text-success me-1"></i>Catatan disiplin baik
                                <?php endif; ?>
                            </span>
                            <div class="d-flex gap-1">
                                <a href="<?= base_url('walikelas/portofolio_siswa/' . $nim) ?>" target="_blank"
                                   class="btn btn-sm btn-outline-secondary rounded-pill px-2.5 py-1" style="font-size: 0.73rem;">
                                    <i class="bi bi-box-arrow-up-right"></i> Tab Baru
                                </a>
                                <button type="button"
                                        class="btn btn-sm btn-primary rounded-pill px-3 py-1 fw-semibold btn-open-porto"
                                        style="font-size: 0.73rem;"
                                        data-nim="<?= htmlspecialchars($nim) ?>"
                                        data-nama="<?= htmlspecialchars($nama) ?>">
                                    <i class="bi bi-folder2-open me-1"></i> Buka Portofolio
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Empty filter state -->
        <div id="portoEmptyFilter" class="porto-panel p-5 text-center text-muted d-none">
            <i class="bi bi-funnel fs-1 d-block mb-2 opacity-50"></i>
            Tidak ada siswa yang cocok dengan filter atau kata kunci pencarian.
        </div>
    <?php endif; ?>
</div>

<!-- Modal Pratinjau Portofolio Individu -->
<div class="modal fade" id="modalPortoIndividu" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" style="max-width: 96vw;">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-dark text-white py-2.5 px-3">
                <h6 class="modal-title fw-bold mb-0">
                    <i class="bi bi-folder2-open text-warning me-2"></i>
                    <span id="modalPortoTitle">Portofolio Siswa</span>
                </h6>
                <div class="d-flex align-items-center gap-2 ms-auto me-2">
                    <a href="#" id="modalPortoNewTab" target="_blank" class="btn btn-sm btn-outline-light rounded-pill px-3" style="font-size: 0.75rem;">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Buka Penuh
                    </a>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-0 bg-light position-relative" style="height: 82vh;">
                <div id="modalPortoLoader" class="position-absolute top-50 start-50 translate-middle text-center">
                    <div class="spinner-border text-primary mb-2" role="status"></div>
                    <div class="small text-muted fw-semibold">Memuat portofolio siswa...</div>
                </div>
                <iframe id="modalPortoIframe" src="about:blank" style="width: 100%; height: 100%; border: 0; display: none;"></iframe>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Charts
    const kelasSemCtx = document.getElementById('chartKelasSem');
    if (kelasSemCtx && typeof Chart !== 'undefined') {
        const kelasSemVals = <?= json_encode(array_values($class_sem_avg)) ?>;
        new Chart(kelasSemCtx, {
            type: 'line',
            data: {
                labels: ['Semester 1', 'Semester 2', 'Semester 3', 'Semester 4', 'Semester 5', 'Semester 6'],
                datasets: [{
                    label: 'Rata-rata Kelas',
                    data: kelasSemVals.map(v => v > 0 ? v : null),
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37, 99, 235, 0.14)',
                    borderWidth: 3,
                    pointRadius: 5,
                    pointBackgroundColor: '#1e3a8a',
                    fill: true,
                    tension: 0.3,
                    spanGaps: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { min: 65, max: 100, ticks: { stepSize: 5 } } }
            }
        });
    }

    const kelasClusterCtx = document.getElementById('chartKelasCluster');
    if (kelasClusterCtx && typeof Chart !== 'undefined') {
        const cLabels = <?= json_encode(array_map(function ($c) { return $c['label']; }, array_values($cluster_dist))) ?>;
        const cCounts = <?= json_encode(array_map(function ($c) { return (int) $c['count']; }, array_values($cluster_dist))) ?>;
        const cColors = <?= json_encode(array_map(function ($c) { return $c['color']; }, array_values($cluster_dist))) ?>;
        new Chart(kelasClusterCtx, {
            type: 'doughnut',
            data: {
                labels: cLabels,
                datasets: [{
                    data: cCounts,
                    backgroundColor: cColors,
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '58%',
                plugins: {
                    legend: {
                        position: 'right',
                        labels: { boxWidth: 12, font: { size: 11 } }
                    }
                }
            }
        });
    }

    // 2. View Mode Switch (Table vs Cards)
    const tableView = document.getElementById('portoTableView');
    const cardsView = document.getElementById('portoCardsView');
    const modeButtons = document.querySelectorAll('.porto-view-btn');

    modeButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            const mode = this.getAttribute('data-mode');
            modeButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            if (mode === 'cards') {
                if (tableView) tableView.classList.add('d-none');
                if (cardsView) cardsView.classList.remove('d-none');
            } else {
                if (cardsView) cardsView.classList.add('d-none');
                if (tableView) tableView.classList.remove('d-none');
            }
        });
    });

    // 3. Filter, Search, and Sort across both Table and Cards
    const searchInput = document.getElementById('portoSearch');
    const clusterFilter = document.getElementById('portoFilterCluster');
    const trendFilter = document.getElementById('portoFilterTrend');
    const sortSelect = document.getElementById('portoSortBy');
    const visibleCountEl = document.getElementById('portoVisibleCount');
    const emptyFilterEl = document.getElementById('portoEmptyFilter');
    const tableBody = document.getElementById('portoTableBody');

    function compareItems(a, b, sortKey) {
        if (sortKey === 'avg_desc') {
            return parseFloat(b.dataset.avg || 0) - parseFloat(a.dataset.avg || 0);
        }
        if (sortKey === 'reward_desc') {
            return parseInt(b.dataset.reward || 0, 10) - parseInt(a.dataset.reward || 0, 10);
        }
        if (sortKey === 'trend_desc') {
            return parseFloat(b.dataset.trendval || -999) - parseFloat(a.dataset.trendval || -999);
        }
        return (a.dataset.nama || '').localeCompare(b.dataset.nama || '');
    }

    function applyFilterAndSort() {
        const q = (searchInput ? searchInput.value : '').trim().toLowerCase();
        const cl = clusterFilter ? clusterFilter.value : '';
        const tr = trendFilter ? trendFilter.value : '';
        const sortKey = sortSelect ? sortSelect.value : 'nama';

        let visible = 0;

        if (tableBody) {
            const rows = Array.from(tableBody.querySelectorAll('tr.porto-item'));
            rows.sort((a, b) => compareItems(a, b, sortKey));
            let rowIdx = 1;
            rows.forEach(row => {
                tableBody.appendChild(row);
                const matchQ = !q || (row.dataset.search || '').includes(q);
                const matchCl = !cl || row.dataset.cluster === cl;
                const matchTr = !tr || row.dataset.trend === tr;
                const show = matchQ && matchCl && matchTr;
                row.style.display = show ? '' : 'none';
                if (show) {
                    visible++;
                    const noCell = row.querySelector('.porto-row-no');
                    if (noCell) noCell.textContent = rowIdx++;
                }
            });
        }

        if (cardsView) {
            const cards = Array.from(cardsView.querySelectorAll('.porto-card-col'));
            cards.sort((a, b) => compareItems(a, b, sortKey));
            cards.forEach(card => {
                cardsView.appendChild(card);
                const matchQ = !q || (card.dataset.search || '').includes(q);
                const matchCl = !cl || card.dataset.cluster === cl;
                const matchTr = !tr || card.dataset.trend === tr;
                card.style.display = (matchQ && matchCl && matchTr) ? '' : 'none';
            });
        }

        if (visibleCountEl) visibleCountEl.textContent = visible;
        if (emptyFilterEl) emptyFilterEl.classList.toggle('d-none', visible > 0);
    }

    [searchInput, clusterFilter, trendFilter, sortSelect].forEach(el => {
        if (el) {
            el.addEventListener('input', applyFilterAndSort);
            el.addEventListener('change', applyFilterAndSort);
        }
    });

    // 4. Individual Portfolio Modal Preview
    const modalEl = document.getElementById('modalPortoIndividu');
    const modalTitle = document.getElementById('modalPortoTitle');
    const modalNewTab = document.getElementById('modalPortoNewTab');
    const modalIframe = document.getElementById('modalPortoIframe');
    const modalLoader = document.getElementById('modalPortoLoader');
    const portoBaseUrl = <?= json_encode(base_url('walikelas/portofolio_siswa/')) ?>;

    if (modalIframe && modalLoader) {
        modalIframe.addEventListener('load', function () {
            if (modalIframe.src && modalIframe.src !== 'about:blank') {
                modalLoader.style.display = 'none';
                modalIframe.style.display = 'block';
            }
        });
    }

    document.querySelectorAll('.btn-open-porto').forEach(btn => {
        btn.addEventListener('click', function () {
            const nim = this.getAttribute('data-nim');
            const nama = this.getAttribute('data-nama') || 'Siswa';
            const fullUrl = portoBaseUrl + encodeURIComponent(nim);
            if (modalTitle) modalTitle.textContent = 'Portofolio Siswa — ' + nama;
            if (modalNewTab) modalNewTab.href = fullUrl;
            if (modalLoader) modalLoader.style.display = 'block';
            if (modalIframe) {
                modalIframe.style.display = 'none';
                modalIframe.src = fullUrl + '?nomenu=1';
            }
            if (modalEl && typeof bootstrap !== 'undefined') {
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            }
        });
    });

    // 5. Export visible recap table to Excel (.xls)
    const exportBtn = document.getElementById('btnExportExcelPorto');
    if (exportBtn && tableBody) {
        exportBtn.addEventListener('click', function () {
            const table = document.getElementById('tableRekapPortofolio');
            if (!table) return;
            const clone = table.cloneNode(true);
            // Remove hidden rows and Aksi column
            clone.querySelectorAll('tbody tr').forEach(tr => {
                if (tr.style.display === 'none') tr.remove();
            });
            clone.querySelectorAll('.no-print').forEach(el => el.remove());

            const html = '<html xmlns:o="urn:schemas-microsoft-com:office:office" ' +
                'xmlns:x="urn:schemas-microsoft-com:office:excel" ' +
                'xmlns="http://www.w3.org/TR/REC-html40"><head><meta charset="UTF-8"></head><body>' +
                '<h3>Rekap Portofolio Semua Siswa — Kelas ' + <?= json_encode(htmlspecialchars($rombel_nama, ENT_QUOTES, 'UTF-8')) ?> + '</h3>' +
                '<p>Wali Kelas: ' + <?= json_encode(htmlspecialchars($wali_nama, ENT_QUOTES, 'UTF-8')) ?> + '</p>' +
                clone.outerHTML + '</body></html>';

            const blob = new Blob(['\ufeff' + html], { type: 'application/vnd.ms-excel;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'Rekap_Portofolio_<?= preg_replace('/[^A-Za-z0-9_-]/', '_', $rombel_nama) ?>.xls';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
        });
    }
});
</script>
