<style>
    :root {
        --k-primary: #f59e0b;
        --k-dark: #1e293b;
        --k-light: #f8fafc;
        --k-danger: #ef4444;
        --card-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
    }

    .pengguna-body {
        background: #f8fafc;
        min-height: 100vh;
        padding: 1.5rem;
        font-family: 'Inter', sans-serif;
    }

    .premium-hero {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #334155 100%);
        border-radius: 24px;
        padding: 2.5rem;
        color: white;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px -5px rgba(15, 23, 42, 0.3);
    }

    .premium-hero::after {
        content: '';
        position: absolute;
        right: -5%;
        bottom: -10%;
        width: 250px;
        height: 250px;
        background: rgba(255, 255, 255, 0.1);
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

    .stat-pill {
        display: flex;
        align-items: center;
        padding: 1.25rem;
        gap: 1rem;
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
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
        color: var(--k-dark);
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
        .pengguna-body {
            padding: 1rem;
        }

        .premium-hero {
            padding: 1.5rem;
            text-align: center;
        }
    }
</style>

<?php
$total_kesiangan_kelas = array_sum(array_column($rekap_kesiangan_per_kelas, 'jumlah_kesiangan'));
$total_kelas = count($rekap_kesiangan_per_kelas);
$kelas_bermasalah = count(array_filter($rekap_kesiangan_per_kelas, function ($item) {
    return (int) $item->jumlah_kesiangan > 0;
}));

$stat_total_kejadian = isset($ringkasan_global->total_kejadian) ? (int) $ringkasan_global->total_kejadian : (int) $total_kesiangan_kelas;
$stat_siswa_unik = isset($ringkasan_global->total_siswa_unik) ? (int) $ringkasan_global->total_siswa_unik : 0;
$stat_k10 = isset($ringkasan_global->jml_kurang_10) ? (int) $ringkasan_global->jml_kurang_10 : 0;
$stat_l10 = isset($ringkasan_global->jml_lebih_10) ? (int) $ringkasan_global->jml_lebih_10 : 0;
$stat_poin = isset($ringkasan_global->total_poin) ? (int) $ringkasan_global->total_poin : 0;
$stat_tanpa_rombel = isset($ringkasan_global->kejadian_tanpa_rombel) ? (int) $ringkasan_global->kejadian_tanpa_rombel : 0;
$qs_filter = isset($filter_query) ? $filter_query : ('tahun=' . urlencode((string) $tahun) . '&semester=' . urlencode((string) $semester));
?>

<div class="pengguna-body">
    <!-- Header Section -->
    <?php
    ob_start();
    ?>
    <button type="button" class="btn btn-outline-primary bg-white shadow-sm fw-bold rounded-pill px-3 me-2" data-bs-toggle="modal" data-bs-target="#modalSOP">
        <i class="bi bi-info-circle-fill me-1"></i> Panduan
    </button>
    <div class="btn-group me-2">
        <a href="<?= base_url('surat/cetak_rekap_kesiangan_pdf?' . $qs_filter) ?>" target="_blank" class="btn btn-danger shadow-sm fw-bold rounded-start-pill px-3">
            <i class="bi bi-file-earmark-pdf-fill me-1"></i> Cetak PDF
        </a>
        <button type="button" class="btn btn-danger shadow-sm dropdown-toggle dropdown-toggle-split rounded-end-pill pe-3" data-bs-toggle="dropdown" aria-expanded="false">
            <span class="visually-hidden">Opsi PDF</span>
        </button>
        <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3">
            <li>
                <a class="dropdown-item" href="<?= base_url('surat/cetak_rekap_kesiangan_pdf?' . $qs_filter) ?>" target="_blank">
                    <i class="bi bi-eye me-2 text-danger"></i> Pratinjau PDF (Ringkas Kelas &amp; Siswa)
                </a>
            </li>
            <li>
                <a class="dropdown-item" href="<?= base_url('surat/cetak_rekap_kesiangan_pdf?' . $qs_filter . '&detail=1') ?>" target="_blank">
                    <i class="bi bi-list-check me-2 text-primary"></i> Pratinjau PDF + Detail Kejadian
                </a>
            </li>
            <li>
                <a class="dropdown-item" href="<?= base_url('surat/cetak_rekap_kesiangan_pdf?' . $qs_filter . '&orient=landscape') ?>" target="_blank">
                    <i class="bi bi-aspect-ratio me-2 text-warning"></i> Pratinjau PDF Landscape
                </a>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
                <a class="dropdown-item fw-semibold" href="<?= base_url('surat/cetak_rekap_kesiangan_pdf?' . $qs_filter . '&download=1') ?>">
                    <i class="bi bi-download me-2 text-success"></i> Download File PDF
                </a>
            </li>
        </ul>
    </div>
    <a href="<?= base_url('surat/rekap_kesiangan?export=excel&' . $qs_filter) ?>" class="btn btn-warning shadow-sm fw-bold text-dark rounded-pill px-3 me-2">
        <i class="bi bi-file-earmark-excel-fill me-1"></i> Excel
    </a>
    <a href="javascript:history.back()" class="btn btn-dark shadow-sm fw-bold rounded-pill px-3">
        <i class="bi bi-arrow-left-circle me-1"></i> Kembali
    </a>
    <?php
    $header_actions = ob_get_clean();

    $subtitle_text = 'Analisis data keterlambatan siswa per kelas - ' . (isset($periode_label) ? $periode_label : ('Tahun ' . $tahun));
    if (!empty($selected_rombel_nama)) {
        $subtitle_text .= ' | Kelas ' . $selected_rombel_nama;
    }

    $this->load->view('components/header', [
        'title' => 'Monitoring Kesiangan ⏰',
        'subtitle' => html_escape($subtitle_text),
        'actions' => $header_actions
    ]);
    ?>

    <!-- Quick Stats -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="p-card stat-pill">
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.65rem;">Total Kejadian</small>
                    <span class="fw-bold fs-5"><?= number_format($stat_total_kejadian) ?> <small class="fs-6 fw-normal text-muted">kali</small></span>
                    <div class="text-muted" style="font-size: 0.7rem;">&lt;10m: <?= number_format($stat_k10) ?> &bull; &gt;10m: <?= number_format($stat_l10) ?></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-card stat-pill">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.65rem;">Siswa Terlambat</small>
                    <span class="fw-bold fs-5"><?= number_format($stat_siswa_unik) ?> <small class="fs-6 fw-normal text-muted">siswa</small></span>
                    <div class="text-muted" style="font-size: 0.7rem;"><?= $kelas_bermasalah ?> dari <?= $total_kelas ?> kelas terlibat</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-card stat-pill">
                <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.65rem;">Akumulasi Poin</small>
                    <span class="fw-bold fs-5"><?= number_format($stat_poin) ?></span>
                    <div class="text-muted" style="font-size: 0.7rem;">Poin pelanggaran kesiangan</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-card stat-pill">
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.65rem;">Periode Aktif</small>
                    <span class="fw-bold" style="font-size: 0.95rem;"><?= html_escape(isset($periode_label) ? $periode_label : $tahun) ?></span>
                    <?php if (!empty($selected_rombel_nama)): ?>
                        <div class="text-muted" style="font-size: 0.7rem;">Kelas: <?= html_escape($selected_rombel_nama) ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <?php if (empty($rombel_id) && $stat_tanpa_rombel > 0): ?>
        <div class="alert alert-warning border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center gap-2 small">
            <i class="bi bi-info-circle-fill fs-5 text-warning"></i>
            <div>
                <strong>Catatan Rekonsiliasi:</strong> Dari total <b><?= number_format($stat_total_kejadian) ?></b> kejadian keterlambatan siswa aktif, sebanyak <b><?= number_format($stat_tanpa_rombel) ?></b> kejadian berasal dari siswa yang belum masuk ke rombel aktif tahun ajaran berjalan (tercatat di Tab Siswa Terlambat &amp; PDF).
            </div>
        </div>
    <?php endif; ?>

    <!-- Main Content -->
    <div class="row g-4">
        <!-- Main Table & Search -->
        <div class="col-lg-8">
            <div class="p-card mb-4 p-4 border-0">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
                    <ul class="nav nav-pills gap-2" id="rekapTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active fw-bold rounded-pill px-3" id="tab-kelas-btn" data-bs-toggle="pill" data-bs-target="#tab-kelas" type="button" role="tab">
                                <i class="bi bi-building me-1"></i> Rekap Per Kelas (<?= count($rekap_kesiangan_per_kelas) ?>)
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-bold rounded-pill px-3" id="tab-siswa-btn" data-bs-toggle="pill" data-bs-target="#tab-siswa" type="button" role="tab">
                                <i class="bi bi-person-exclamation me-1"></i> Top Siswa Terlambat (<?= isset($top_siswa_kesiangan) ? count($top_siswa_kesiangan) : 0 ?>)
                            </button>
                        </li>
                    </ul>
                    <div class="input-group" style="max-width: 280px;">
                        <span class="input-group-text bg-light border-0 ps-3"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" id="searchInput" class="form-control bg-light border-0 py-2 small"
                            placeholder="Cari kelas, wali kelas, atau siswa...">
                    </div>
                </div>

                <div class="tab-content" id="rekapTabsContent">
                    <!-- TAB 1: PER KELAS -->
                    <div class="tab-pane fade show active" id="tab-kelas" role="tabpanel">
                        <div class="table-responsive">
                            <table id="tabel-rekap" class="table table-hover table-premium mb-0 align-middle">
                                <thead>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th>Informasi Rombel</th>
                                        <th class="text-center">Kesiangan</th>
                                        <th class="text-center">Siswa Unik</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($rekap_kesiangan_per_kelas)): ?>
                                        <?php $no = 1;
                                        foreach ($rekap_kesiangan_per_kelas as $row): ?>
                                            <?php
                                            $jml = (int) $row->jumlah_kesiangan;
                                            $jml_siswa = isset($row->jumlah_siswa) ? (int) $row->jumlah_siswa : 0;
                                            $tot_siswa_kelas = isset($row->total_siswa_kelas) ? (int) $row->total_siswa_kelas : 0;
                                            if ($jml == 0) {
                                                $status = 'Baik';
                                                $statusClass = 'success';
                                            } elseif ($jml <= 5) {
                                                $status = 'Ringan';
                                                $statusClass = 'warning';
                                            } elseif ($jml <= 15) {
                                                $status = 'Sedang';
                                                $statusClass = 'danger';
                                            } else {
                                                $status = 'Kritis';
                                                $statusClass = 'dark';
                                            }
                                            ?>
                                            <tr class="data-row" data-kesiangan="<?= $jml ?>">
                                                <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                                                <td>
                                                    <div class="fw-bold text-dark"><?= html_escape($row->rombel_nama) ?></div>
                                                    <small class="text-muted"><i class="bi bi-person-badge me-1"></i>
                                                        <?= html_escape(isset($row->nama_walikelas) ? $row->nama_walikelas : '-') ?></small>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-light text-dark border px-3 py-2 fw-bold"><?= number_format($jml) ?> Kali</span>
                                                    <?php if ($jml > 0): ?>
                                                        <div class="text-muted mt-1" style="font-size: 0.68rem;">
                                                            &lt;10m: <?= (int) ($row->jml_kurang_10 ?? 0) ?> | &gt;10m: <?= (int) ($row->jml_lebih_10 ?? 0) ?>
                                                        </div>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-center">
                                                    <span class="fw-bold text-dark"><?= $jml_siswa ?></span>
                                                    <small class="text-muted">/ <?= $tot_siswa_kelas ?></small>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-<?= $statusClass ?> bg-opacity-10 text-<?= $statusClass ?> rounded-pill px-3 py-2 fw-bold text-uppercase" style="font-size: 0.65rem;">
                                                        <?= $status ?>
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <div class="btn-group btn-group-sm">
                                                        <a href="<?= base_url('surat/detail_kesiangan_kelas/' . $row->rombel_id . '?' . $qs_filter) ?>"
                                                            class="btn btn-outline-warning px-3 rounded-start-pill text-dark fw-semibold" title="Lihat Detail Kelas">
                                                            <i class="bi bi-eye"></i> Detail
                                                        </a>
                                                        <a href="<?= base_url('surat/cetak_detail_kesiangan_kelas_pdf/' . $row->rombel_id . '?' . $qs_filter) ?>" target="_blank"
                                                            class="btn btn-outline-danger px-2" title="Cetak PDF Kelas">
                                                            <i class="bi bi-file-earmark-pdf"></i>
                                                        </a>
                                                        <button type="button"
                                                            class="btn btn-outline-secondary px-2 rounded-end-pill btn-quick-stats"
                                                            data-rombel="<?= html_escape($row->rombel_nama) ?>"
                                                            data-kesiangan="<?= $jml ?>"
                                                            data-siswa="<?= $jml_siswa ?>"
                                                            data-walikelas="<?= html_escape(isset($row->nama_walikelas) ? $row->nama_walikelas : '-') ?>"
                                                            title="Ringkasan Cepat">
                                                            <i class="bi bi-graph-up"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center py-4 text-muted">Tidak ada data kesiangan untuk filter ini.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- TAB 2: TOP SISWA -->
                    <div class="tab-pane fade" id="tab-siswa" role="tabpanel">
                        <div class="table-responsive">
                            <table id="tabel-top-siswa" class="table table-hover table-premium mb-0 align-middle">
                                <thead>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th>Siswa</th>
                                        <th class="text-center">Kelas</th>
                                        <th class="text-center">&lt; 10 / &gt; 10</th>
                                        <th class="text-center">Total</th>
                                        <th class="text-center">Terakhir</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($top_siswa_kesiangan)): ?>
                                        <?php $no = 1; foreach ($top_siswa_kesiangan as $sw): ?>
                                            <tr class="data-row-siswa">
                                                <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                                                <td>
                                                    <div class="fw-bold text-dark"><?= html_escape($sw->nama) ?></div>
                                                    <small class="text-muted">NIM: <?= html_escape($sw->nim) ?> &bull; <?= (int) $sw->total_poin ?> poin</small>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-light text-dark border"><?= html_escape($sw->rombel_nama) ?></span>
                                                </td>
                                                <td class="text-center small">
                                                    <?= (int) $sw->jml_kurang_10 ?> / <?= (int) $sw->jml_lebih_10 ?>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge <?= ((int)$sw->jumlah_kesiangan >= 10) ? 'bg-danger' : (((int)$sw->jumlah_kesiangan >= 5) ? 'bg-warning text-dark' : 'bg-secondary') ?> rounded-pill px-3 py-1">
                                                        <?= (int) $sw->jumlah_kesiangan ?>x
                                                    </span>
                                                </td>
                                                <td class="text-center small text-muted">
                                                    <?= !empty($sw->terakhir_terlambat) ? date('d M Y', strtotime($sw->terakhir_terlambat)) : '-' ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center py-4 text-muted">Tidak ada data keterlambatan siswa pada periode ini.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar: Filter & Trends -->
        <div class="col-lg-4">
            <!-- Filter Card -->
            <div class="p-card mb-4 p-4 bg-light border-0">
                <h6 class="fw-bold mb-3 text-dark"><i class="bi bi-funnel text-warning me-2"></i>Filter Periode &amp; Kelas</h6>
                <form action="<?= base_url('surat/rekap_kesiangan') ?>" method="get" id="filterRekapForm">
                    <div class="row g-2 mb-2">
                        <div class="col-5">
                            <label class="form-label small fw-semibold text-muted mb-1">Tahun</label>
                            <select name="tahun" id="filter_tahun" class="form-select form-select-sm border-0 shadow-sm">
                                <?php if (!empty($tahun_list)): ?>
                                    <?php foreach ($tahun_list as $th): ?>
                                        <option value="<?= $th ?>" <?= ((string) $tahun === (string) $th) ? 'selected' : '' ?>><?= $th ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                                <option value="semua" <?= ($tahun === 'semua') ? 'selected' : '' ?>>Semua Tahun</option>
                            </select>
                        </div>
                        <div class="col-7">
                            <label class="form-label small fw-semibold text-muted mb-1">Semester</label>
                            <select name="semester" id="semester" class="form-select form-select-sm border-0 shadow-sm">
                                <option value="ganjil" <?= (isset($semester) && $semester == 'ganjil') ? 'selected' : '' ?>>Ganjil (Jul - Des)</option>
                                <option value="genap" <?= (isset($semester) && $semester == 'genap') ? 'selected' : '' ?>>Genap (Jan - Jun)</option>
                                <option value="semua" <?= (isset($semester) && $semester == 'semua') ? 'selected' : '' ?>>Semua (Jan - Des)</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-semibold text-muted mb-1">Bulan Tertentu (Opsional)</label>
                        <select name="bulan" id="filter_bulan" class="form-select form-select-sm border-0 shadow-sm">
                            <option value="">-- Sesuai Semester --</option>
                            <?php if (!empty($bulan_list)): ?>
                                <?php foreach ($bulan_list as $num => $nama_bln): ?>
                                    <option value="<?= $num ?>" <?= ((string) ($bulan ?? '') === (string) $num) ? 'selected' : '' ?>><?= html_escape($nama_bln) ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-semibold text-muted mb-1">Dari Tanggal</label>
                            <input type="date" name="start_date" id="start_date" value="<?= html_escape($start_date ?? '') ?>" class="form-control form-control-sm border-0 shadow-sm">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold text-muted mb-1">Sampai Tanggal</label>
                            <input type="date" name="end_date" id="end_date" value="<?= html_escape($end_date ?? '') ?>" class="form-control form-control-sm border-0 shadow-sm">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted mb-1">Kelas / Rombel (Opsional)</label>
                        <select name="rombel_id" id="filter_rombel" class="form-select form-select-sm border-0 shadow-sm">
                            <option value="">Semua Kelas Aktif</option>
                            <?php if (!empty($rombel_list)): ?>
                                <?php foreach ($rombel_list as $rb): ?>
                                    <option value="<?= $rb->rombel_id ?>" <?= ((string) ($rombel_id ?? '') === (string) $rb->rombel_id) ? 'selected' : '' ?>>
                                        <?= html_escape($rb->rombel_nama) ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning btn-sm fw-bold rounded-pill flex-grow-1 shadow-sm">
                            <i class="bi bi-check2-circle me-1"></i> Terapkan
                        </button>
                        <a href="<?= base_url('surat/rekap_kesiangan') ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- Trends Card -->
            <div class="p-card p-4 h-100">
                <h6 class="fw-bold mb-4 text-dark"><i class="bi bi-bar-chart-fill text-warning me-2"></i>Tren Bulanan
                </h6>
                <div style="height: 250px;">
                    <canvas id="chartBulanan"></canvas>
                </div>
                <div class="mt-4 border-top pt-3">
                    <div class="alert alert-warning border-0 rounded-4 small">
                        <i class="bi bi-lightbulb me-2"></i> <b>Wawasan:</b> Bulan dengan kesiangan tertinggi memerlukan
                        perhatian khusus dari Guru BK.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal SOP Guide -->
<div class="modal fade" id="modalSOP" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
            <div class="modal-header bg-warning border-0 p-4">
                <h5 class="modal-title fw-bold text-dark"><i class="bi bi-shield-check-fill me-2"></i> SOP Monitoring
                    Kesiangan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-light rounded-4">
                            <i class="bi bi-search fs-1 text-warning mb-2"></i>
                            <h6 class="fw-bold">Pemantauan</h6>
                            <p class="small text-muted mb-0">Lakukan pemantauan rutin terhadap kelas dengan status
                                "Kritis".</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-light rounded-4">
                            <i class="bi bi-journal-text fs-1 text-warning mb-2"></i>
                            <h6 class="fw-bold">Pelaporan</h6>
                            <p class="small text-muted mb-0">Eksport data bulanan untuk dilaporkan dalam rapat
                                kedisiplinan.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-light rounded-4">
                            <i class="bi bi-people fs-1 text-warning mb-2"></i>
                            <h6 class="fw-bold">Pembinaan</h6>
                            <p class="small text-muted mb-0">Gunakan data ini sebagai basis konseling wali kelas &
                                siswa.</p>
                        </div>
                    </div>
                </div>
                <div class="bg-dark text-white p-4 rounded-4 mt-4">
                    <h6 class="fw-bold mb-2"><i class="bi bi-info-circle text-warning me-2"></i> Ambang Batas Status:
                    </h6>
                    <ul class="mb-0 small">
                        <li><b>Ringan (1-5):</b> Monitoring pasif.</li>
                        <li><b>Sedang (6-15):</b> Peringatan lisan wali kelas.</li>
                        <li><b>Kritis (>15):</b> Panggilan khusus BK & Orang Tua.</li>
                    </ul>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 pt-0">
                <button type="button" class="btn btn-warning w-100 py-3 fw-bold rounded-pill shadow"
                    data-bs-dismiss="modal">Saya Mengerti</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Quick Stats -->
<div class="modal fade" id="modalQuickStats" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div id="quickStatsContent" class="modal-body p-0">
                <!-- Loaded via JS -->
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    $(document).ready(function () {
        // Search Functionality across active tables
        $("#searchInput").on("keyup", function () {
            var value = $(this).val().toLowerCase();
            $("#tabel-rekap tbody tr.data-row").filter(function () {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
            });
            $("#tabel-top-siswa tbody tr.data-row-siswa").filter(function () {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
            });
        });

        // Quick stats modal (safe DOM rendering without XSS)
        $(document).on("click", ".btn-quick-stats", function () {
            const btn = $(this);
            showQuickStats(
                btn.data("rombel"),
                parseInt(btn.data("kesiangan"), 10) || 0,
                parseInt(btn.data("siswa"), 10) || 0,
                btn.data("walikelas")
            );
        });

        // Clear custom dates when switching year/semester/month intentionally
        $("#filter_tahun, #semester, #filter_bulan").on("change", function () {
            $("#start_date, #end_date").val("");
        });

        // Chart initialization
        <?php
        if (isset($semester) && $semester == 'ganjil') {
            $bulan_labels = ['Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
            $default_fill = array_fill(0, 6, 0);
        } elseif (isset($semester) && $semester == 'genap') {
            $bulan_labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'];
            $default_fill = array_fill(0, 6, 0);
        } else {
            $bulan_labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
            $default_fill = array_fill(0, 12, 0);
        }
        $bulan_data = isset($tren_bulanan) ? $tren_bulanan : $default_fill;
        ?>

        const ctx = document.getElementById('chartBulanan').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?= json_encode($bulan_labels) ?>,
                datasets: [{
                    label: 'Kesiangan',
                    data: <?= json_encode($bulan_data) ?>,
                    borderColor: '#f59e0b',
                    backgroundColor: 'rgba(245, 158, 11, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                    pointBackgroundColor: '#fff',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { display: false } },
                    x: { grid: { display: false } }
                }
            }
        });
    });

    function escapeHtmlText(str) {
        return $("<div>").text(str == null ? "" : String(str)).html();
    }

    function showQuickStats(namaKelas, jumlahKesiangan, jumlahSiswa, namaWalikelas) {
        let status = ''; let statusClass = ''; let recomend = '';
        if (jumlahKesiangan == 0) { status = 'BAIK'; statusClass = 'success'; recomend = 'Pertahankan disiplin!'; }
        else if (jumlahKesiangan <= 5) { status = 'RINGAN'; statusClass = 'warning'; recomend = 'Pantau perkembangan.'; }
        else if (jumlahKesiangan <= 15) { status = 'SEDANG'; statusClass = 'danger'; recomend = 'Butuh pembinaan BK.'; }
        else { status = 'KRITIS'; statusClass = 'dark'; recomend = 'Tindakan darurat diperlukan!'; }

        const html = `
        <div class="bg-${statusClass} text-white p-4 text-center">
            <h6 class="mb-1 opacity-75">Statistik Cepat</h6>
            <h4 class="fw-bold mb-0">${escapeHtmlText(namaKelas)}</h4>
        </div>
        <div class="p-4">
            <div class="row g-3 mb-4 text-center">
                <div class="col-4">
                    <div class="bg-light p-3 rounded-4">
                        <small class="text-muted d-block">Kejadian</small>
                        <h4 class="fw-bold mb-0">${jumlahKesiangan}</h4>
                    </div>
                </div>
                <div class="col-4">
                    <div class="bg-light p-3 rounded-4">
                        <small class="text-muted d-block">Siswa</small>
                        <h4 class="fw-bold mb-0">${jumlahSiswa}</h4>
                    </div>
                </div>
                <div class="col-4">
                    <div class="bg-light p-3 rounded-4">
                        <small class="text-muted d-block">Status</small>
                        <h5 class="text-${statusClass} fw-bold mb-0">${status}</h5>
                    </div>
                </div>
            </div>
            <div class="mb-4">
                <small class="text-muted d-block mb-1">Wali Kelas:</small>
                <div class="fw-bold text-dark">${escapeHtmlText(namaWalikelas)}</div>
            </div>
            <div class="alert alert-${statusClass} bg-opacity-10 border-0 rounded-4">
                <i class="bi bi-info-circle me-1"></i> ${recomend}
            </div>
            <button class="btn btn-dark w-100 py-3 rounded-pill fw-bold mt-2" data-bs-dismiss="modal">Tutup</button>
        </div>
    `;
        $("#quickStatsContent").html(html);
        const modal = new bootstrap.Modal(document.getElementById('modalQuickStats'));
        modal.show();
    }
</script>