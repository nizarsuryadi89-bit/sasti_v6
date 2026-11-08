<style>
    :root {
        --jr-primary: #10b981;
        --jr-secondary: #3b82f6;
        --jr-warning: #f59e0b;
        --jr-danger: #ef4444;
    }

    .jr-body {
        background: #f8fafc;
        min-height: 100vh;
        padding: 1.5rem;
        font-family: 'Inter', sans-serif;
    }

    .p-card {
        background: white;
        border-radius: 20px;
        border: none;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
    }

    /* Hero Header */
    .jr-hero {
        background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
        border-radius: 24px;
        padding: 2.5rem;
        color: white;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.2);
    }

    .jr-hero::after {
        content: '';
        position: absolute;
        right: -30px;
        bottom: -30px;
        width: 180px;
        height: 180px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
    }

    /* Stat Cards Premium */
    .stat-premium-card {
        padding: 1.5rem;
        position: relative;
        z-index: 1;
        color: white;
    }

    .stat-premium-card .stat-icon {
        position: absolute;
        right: 1.5rem;
        top: 1.5rem;
        font-size: 2.5rem;
        opacity: 0.2;
    }

    /* Table Styling */
    .table-premium {
        width: 100% !important;
        margin-bottom: 0 !important;
    }

    .table-premium thead th {
        background: #f8fafc;
        border-bottom: 1px solid #f1f5f9;
        color: #64748b;
        font-size: 0.75rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 1rem 1.25rem;
    }

    .table-premium tbody td {
        padding: 1rem 1.25rem;
        vertical-align: middle;
        border-bottom: 1px solid #f8fafc;
        color: #1e293b;
        font-size: 0.9rem;
    }

    /* Leaderboard Badge */
    .lb-badge {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 0.8rem;
    }

    .rank-1 {
        background: linear-gradient(135deg, #fbbf24 0%, #d97706 100%);
        color: white;
        box-shadow: 0 4px 10px rgba(217, 119, 6, 0.3);
    }

    .rank-2 {
        background: linear-gradient(135deg, #94a3b8 0%, #475569 100%);
        color: white;
    }

    .rank-3 {
        background: linear-gradient(135deg, #b45309 0%, #78350f 100%);
        color: white;
    }

    .rank-other {
        background: #f1f5f9;
        color: #64748b;
    }

    /* SOP Modal Styling */
    .sop-jr-item {
        background: #f8fafc;
        border-radius: 16px;
        padding: 1.25rem;
        margin-bottom: 1rem;
        border: 1px solid #f1f5f9;
        display: flex;
        align-items: flex-start;
        gap: 1rem;
    }

    .sop-jr-number {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: #10b981;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        flex-shrink: 0;
    }

    /* Collage Styling */
    .collage-item {
        position: relative;
        overflow: hidden;
        border-radius: 12px;
        aspect-ratio: 1/1;
        cursor: pointer;
    }

    .collage-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: 0.5s;
    }

    .collage-item:hover img {
        transform: scale(1.1);
    }

    .collage-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 1rem;
        background: linear-gradient(transparent, rgba(0, 0, 0, 0.8));
        color: white;
        opacity: 0;
        transition: 0.3s;
    }

    .collage-item:hover .collage-overlay {
        opacity: 1;
    }

    @media (max-width: 768px) {
        .jr-body {
            padding: 1rem;
        }

        .jr-hero {
            padding: 1.5rem;
            text-align: center;
        }
    }
</style>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="jr-body">
    <!-- Hero Header -->
    <div class="jr-hero">
        <div class="position-relative d-flex flex-column flex-md-row justify-content-between align-items-center"
            style="z-index: 1;">
            <div class="text-center text-md-start mb-4 mb-md-0">
                <div class="d-flex align-items-center justify-content-center justify-content-md-start mb-2">
                    <div class="bg-white bg-opacity-20 p-2 rounded-3 me-3">
                        <i class="bi bi-graph-up-arrow fs-3"></i>
                    </div>
                    <h2 class="fw-bold mb-0">Statistik Ekologi & Sosial</h2>
                </div>
                <p class="mb-3 opacity-90 fw-medium">Monitoring Aksi Ramadhan Pesantren Ekologi SMAN 4 Tasikmalaya</p>
                <div class="d-flex gap-2 justify-content-center justify-content-md-start">
                    <button class="btn btn-white bg-white text-dark rounded-pill px-4 fw-bold shadow-sm"
                        data-bs-toggle="modal" data-bs-target="#modalSOP">
                        <i class="bi bi-info-circle-fill me-1"></i> Panduan
                    </button>
                    <button class="btn btn-warning rounded-pill px-4 fw-bold shadow-sm" data-bs-toggle="modal"
                        data-bs-target="#modalGaleri">
                        <i class="bi bi-images me-1"></i> Galeri Aksi
                    </button>
                    <button class="btn btn-white bg-white bg-opacity-10 text-white rounded-pill px-4"
                        data-bs-toggle="collapse" data-bs-target="#filterPanel">
                        <i class="bi bi-filter me-1"></i> Filter Data
                    </button>
                    <a href="<?= base_url('home')?>" class="btn btn-outline-light rounded-pill px-4">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-card p-3 bg-white bg-opacity-10 text-white border-0" style="backdrop-filter: blur(10px);">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-20 p-3 rounded-circle me-3">
                            <i class="bi bi-people-fill fs-4"></i>
                        </div>
                        <div>
                            <p class="small text-uppercase fw-bold opacity-75 mb-0" style="letter-spacing: 1px;">
                                Partisipasi</p>
                            <h4 class="fw-bold mb-0">
                                <?= number_format(isset($summary['total_siswa_ikut']) ? $summary['total_siswa_ikut'] : 0)?>
                            </h4>
                            <small class="opacity-75">Siswa Terlibat</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Panel -->
    <div class="collapse mb-4 <?=($filter['start_date'] || $filter['pekan']) ? 'show' : ''?>" id="filterPanel">
        <div class="p-card shadow-sm p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-funnel me-2 text-primary"></i>Parameter Filter</h6>
            <form action="<?= base_url('jurnal_ramadhan/statistik')?>" method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted text-uppercase">Tanggal Mulai</label>
                    <input type="date" name="start_date" class="form-control rounded-3 border-light shadow-sm"
                        value="<?= $filter['start_date']?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted text-uppercase">Tanggal Selesai</label>
                    <input type="date" name="end_date" class="form-control rounded-3 border-light shadow-sm"
                        value="<?= $filter['end_date']?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted text-uppercase">Pekan Ke-</label>
                    <select name="pekan" class="form-select rounded-3 border-light shadow-sm">
                        <option value="">Semua Pekan</option>
                        <option value="1" <?=$filter['pekan']=='1' ? 'selected' : ''?>>Pekan 1</option>
                        <option value="2" <?=$filter['pekan']=='2' ? 'selected' : ''?>>Pekan 2</option>
                        <option value="3" <?=$filter['pekan']=='3' ? 'selected' : ''?>>Pekan 3</option>
                        <option value="4" <?=$filter['pekan']=='4' ? 'selected' : ''?>>Pekan 4</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold rounded-3 shadow-sm">Terapkan
                        Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="p-card stat-premium-card"
                style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                <i class="bi bi-flower1 stat-icon"></i>
                <p class="mb-1 opacity-75 small fw-bold text-uppercase">Aksi Ekologi</p>
                <h3 class="fw-bold mb-0">
                    <?= number_format((isset($summary['total_menanam']) ? $summary['total_menanam'] : 0) + (isset($summary['total_bersih']) ? $summary['total_bersih'] : 0) + (isset($summary['total_hemat']) ? $summary['total_hemat'] : 0))?>
                </h3>
                <small class="opacity-75">Tanam, Bersih, Hemat</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-card stat-premium-card"
                style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);">
                <i class="bi bi-wallet2 stat-icon"></i>
                <p class="mb-1 opacity-75 small fw-bold text-uppercase">Total Infak</p>
                <h3 class="fw-bold mb-0">Rp
                    <?= number_format(isset($summary['total_infak']) ? $summary['total_infak'] : 0, 0, ',', '.')?>
                </h3>
                <small class="opacity-75">Program Poe Ibu</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-card stat-premium-card"
                style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
                <i class="bi bi-person-check-fill stat-icon"></i>
                <p class="mb-1 opacity-75 small fw-bold text-uppercase">Partisipasi</p>
                <h3 class="fw-bold mb-0">
                    <?= number_format(isset($summary['total_siswa_ikut']) ? $summary['total_siswa_ikut'] : 0)?>
                </h3>
                <small class="opacity-75">Siswa Berkontribusi</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-card stat-premium-card"
                style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);">
                <i class="bi bi-calculator stat-icon"></i>
                <p class="mb-1 opacity-75 small fw-bold text-uppercase">Rerata Infak</p>
                <h3 class="fw-bold mb-0">Rp
                    <?= number_format(($summary['total_siswa_ikut'] ? $summary['total_infak'] / $summary['total_siswa_ikut'] : 0), 0, ',', '.')?>
                </h3>
                <small class="opacity-75">Rerata per Siswa</small>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <!-- Chart Section -->
        <div class="col-lg-8">
            <div class="p-card h-100">
                <div class="p-4 bg-light bg-opacity-50 border-bottom">
                    <h6 class="fw-bold mb-0 text-dark"><i
                            class="bi bi-bar-chart-fill me-2 text-primary"></i>Perbandingan Aksi Ekologi Antar Kelas
                    </h6>
                </div>
                <div class="p-4">
                    <div style="height: 400px;">
                        <canvas id="classChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Leaderboard Section -->
        <div class="col-lg-4">
            <div class="p-card h-100">
                <div class="p-4 bg-light bg-opacity-50 border-bottom">
                    <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-trophy-fill text-warning me-2"></i>Top 5
                        Contributors</h6>
                </div>
                <div class="p-0">
                    <div class="list-group list-group-flush">
                        <?php foreach ($leaderboard as $index => $row): ?>
                        <?php
    $rank_class = "rank-other";
    if ($index == 0)
        $rank_class = "rank-1";
    elseif ($index == 1)
        $rank_class = "rank-2";
    elseif ($index == 2)
        $rank_class = "rank-3";
?>
                        <div
                            class="list-group-item px-4 py-3 border-0 d-flex align-items-center hover-bg-light transition-200">
                            <div class="me-3">
                                <div class="lb-badge <?= $rank_class?>">
                                    <?= $index + 1?>
                                </div>
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <h6 class="mb-0 fw-bold text-dark text-truncate">
                                    <?= htmlspecialchars($row['nama'])?>
                                </h6>
                                <small class="text-muted">
                                    <?= htmlspecialchars($row['rombel_nama'])?>
                                </small>
                            </div>
                            <div class="text-end ms-2">
                                <span
                                    class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-10 rounded-pill px-3 py-2">
                                    <?= $row['point_ekologi']?> <small>Aksi</small>
                                </span>
                            </div>
                        </div>
                        <?php
endforeach; ?>
                        <?php if (empty($leaderboard)): ?>
                        <div class="text-center py-5">
                            <i class="bi bi-emoji-smile text-muted display-4 opacity-25"></i>
                            <p class="text-muted fw-bold mt-2">Belum ada data aksi.</p>
                        </div>
                        <?php
endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Participation per Angkatan (Cohort) -->
    <div class="p-card shadow-sm mb-4">
        <div class="p-4 bg-light bg-opacity-50 border-bottom d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0 text-dark">
                <i class="bi bi-person-lines-fill me-2 text-primary"></i>Partisipasi per Angkatan (Laporan Angkatan)
            </h6>
            <span class="badge bg-primary rounded-pill px-3">Real-time Data</span>
        </div>
        <div class="p-4">
            <div class="row g-4">
                <?php foreach ($angkatan_stats as $a): ?>
                <?php
    $color = "#ef4444"; // Red
    $bg_class = "bg-danger";
    if ($a['persen_partisipasi'] >= 80) {
        $color = "#10b981"; // Green
        $bg_class = "bg-success";
    }
    elseif ($a['persen_partisipasi'] >= 50) {
        $color = "#f59e0b"; // Yellow
        $bg_class = "bg-warning";
    }
?>
                <div class="col-md-4">
                    <div class="p-3 border rounded-4 bg-light bg-opacity-10">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="fw-bold mb-0">Angkatan
                                <?= htmlspecialchars($a['nama'])?>
                            </h5>
                            <span class="badge <?= $bg_class?> bg-opacity-10 text-dark fw-bold border"
                                style="color: <?= $color?> !important; border-color: <?= $color?>44 !important;">
                                <?= number_format($a['persen_partisipasi'], 1)?>%
                            </span>
                        </div>
                        <div class="progress mb-3" style="height: 10px; border-radius: 10px; background: #e2e8f0;">
                            <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar"
                                style="width: <?= $a['persen_partisipasi']?>%; background-color: <?= $color?>; border-radius: 10px;">
                            </div>
                        </div>
                        <div class="row text-center g-0">
                            <div class="col-6 border-end">
                                <small class="text-muted d-block text-uppercase fw-bold"
                                    style="font-size: 0.65rem;">Partisipasi</small>
                                <span class="fw-bold">
                                    <?= $a['jumlah_mengisi']?> /
                                    <?= $a['total_siswa']?>
                                </span>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block text-uppercase fw-bold"
                                    style="font-size: 0.65rem;">Total Aksi</small>
                                <span class="fw-bold">
                                    <?= number_format($a['total_aksi'])?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
endforeach; ?>
            </div>
            <?php if (empty($angkatan_stats)): ?>
            <div class="text-center py-4">
                <p class="text-muted mb-0">Belum ada data angkatan.</p>
            </div>
            <?php
endif; ?>
        </div>
    </div>

    <!-- Class Detail Table -->
    <div class="p-card shadow-sm">
        <div class="p-4 bg-light bg-opacity-50 border-bottom">
            <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-table me-2 text-primary"></i>Rekapitulasi Capaian Per
                Kelas</h6>
        </div>
        <div class="table-responsive">
            <table class="table table-premium table-hover align-middle">
                <thead>
                    <tr>
                        <th class="ps-4">Rombel/Kelas</th>
                        <th class="text-center">Partisipasi %</th>
                        <th class="text-center">Menanam</th>
                        <th class="text-center">Bersih</th>
                        <th class="text-center">Hemat</th>
                        <th class="text-center">Total Aksi</th>
                        <th class="pe-4 text-end">Total Infak</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($class_stats as $c): ?>
                    <tr>
                        <td class="ps-4 fw-bold text-dark">
                            <?= htmlspecialchars($c['rombel_nama'])?>
                        </td>
                        <td class="text-center">
                            <div class="d-flex flex-column align-items-center">
                                <span class="fw-bold small mb-1">
                                    <?= number_format($c['persen_partisipasi'], 1)?>%
                                </span>
                                <div class="progress w-100" style="height: 4px; max-width: 80px;">
                                    <?php
    $bar_color = "bg-danger";
    if ($c['persen_partisipasi'] >= 80)
        $bar_color = "bg-success";
    elseif ($c['persen_partisipasi'] >= 50)
        $bar_color = "bg-warning";
?>
                                    <div class="progress-bar <?= $bar_color?>"
                                        style="width: <?= $c['persen_partisipasi']?>%"></div>
                                </div>
                                <small class="text-muted" style="font-size: 0.7rem;">
                                    <?= $c['jumlah_mengisi']?>/
                                    <?= $c['total_siswa']?>
                                </small>
                            </div>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-light text-dark shadow-sm px-3">
                                <?= $c['menanam']?>
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-light text-dark shadow-sm px-3">
                                <?= $c['bersih']?>
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-light text-dark shadow-sm px-3">
                                <?= $c['hemat']?>
                            </span>
                        </td>
                        <td class="text-center">
                            <span
                                class="badge bg-success bg-opacity-10 text-success fw-bold px-3 py-2 rounded-pill border border-success border-opacity-10">
                                <?= $c['total_aksi']?> Aksi
                            </span>
                        </td>
                        <td class="pe-4 text-end fw-bold text-primary">
                            Rp
                            <?= number_format($c['total_infak'], 0, ',', '.')?>
                        </td>
                    </tr>
                    <?php
endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ================= MODALS ================= -->

<!-- Modal SOP Statistik -->
<div class="modal fade" id="modalSOP" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-dark text-white border-0 py-3">
                <h5 class="modal-title fw-bold"><i class="bi bi-shield-check-fill me-2 text-success"></i>Panduan
                    Statistik Ramadhan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="sop-jr-item">
                    <div class="sop-jr-number">1</div>
                    <div>
                        <h6 class="fw-bold mb-1">Aksi Ekologi</h6>
                        <p class="small text-muted mb-0">Rekapitulasi 3 pilar aksi: <strong>Menanam</strong> pohon,
                            <strong>Bersih</strong> lingkungan, dan <strong>Hemat</strong> energi/air.
                        </p>
                    </div>
                </div>
                <div class="sop-jr-item">
                    <div class="sop-jr-number">2</div>
                    <div>
                        <h6 class="fw-bold mb-1">Infak Poe Ibu</h6>
                        <p class="small text-muted mb-0">Monitoring dana sosial yang terkumpul dari seluruh siswa untuk
                            program kemanusiaan dan sosial.</p>
                    </div>
                </div>
                <div class="sop-jr-item">
                    <div class="sop-jr-number">3</div>
                    <div>
                        <h6 class="fw-bold mb-1">Peringkat & Kompetisi</h6>
                        <p class="small text-muted mb-0">Leaderboard menampilkan 5 siswa dengan kontribusi aksi ekologi
                            terbanyak sebagai motivasi bersama.</p>
                    </div>
                </div>
                <div class="sop-jr-item">
                    <div class="sop-jr-number">4</div>
                    <div>
                        <h6 class="fw-bold mb-1">Filter Laporan</h6>
                        <p class="small text-muted mb-0">Gunakan fitur filter untuk melihat perbandingan statistik antar
                            pekan atau rentang tanggal tertentu.</p>
                    </div>
                </div>

                <div class="alert alert-success bg-success bg-opacity-10 border-0 rounded-4 p-3 mt-3">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-patch-check-fill fs-4 text-success me-3"></i>
                        <p class="small text-success fw-medium mb-0">Data statistik ini diperbarui secara real-time
                            berdasarkan input Jurnal Ramadhan setiap siswa.</p>
                    </div>
                </div>

                <button class="btn btn-dark w-100 py-3 fw-bold rounded-pill shadow-sm mt-3" data-bs-dismiss="modal">
                    Saya Mengerti
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('classChart').getContext('2d');

        const labels = <?= json_encode(array_column($class_stats, 'rombel_nama'))?>;
        const dataAksi = <?= json_encode(array_column($class_stats, 'total_aksi'))?>;

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Total Aksi Ekologi',
                        data: dataAksi,
                        backgroundColor: 'rgba(16, 185, 129, 0.65)',
                        borderColor: '#10b981',
                        borderWidth: 2,
                        borderRadius: 10,
                        hoverBackgroundColor: '#10b981'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1e293b',
                        padding: 12,
                        cornerRadius: 10,
                        titleFont: { size: 13, weight: 'bold' },
                        bodyFont: { size: 12 }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(0,0,0,0.05)', drawBorder: false },
                        ticks: { font: { weight: '600' } },
                        title: { display: true, text: 'Jumlah Aksi' }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { weight: '600' } }
                    }
                }
            }
        });

        // Gallery AJAX Loader
        const modalGaleriEl = document.getElementById('modalGaleri');
        const filterTanggalEl = document.getElementById('filterGaleriTanggal');
        const filterKelasEl = document.getElementById('filterGaleriKelas');
        const galeriContent = document.getElementById('galeriContent');

        modalGaleriEl.addEventListener('show.bs.modal', function () {
            loadGaleri();
        });

        filterTanggalEl.addEventListener('change', function () {
            loadGaleri();
        });

        filterKelasEl.addEventListener('change', function () {
            loadGaleri();
        });

        function loadGaleri() {
            const tanggal = filterTanggalEl.value;
            const rombel_id = filterKelasEl.value;

            galeriContent.innerHTML = `<div class="text-center py-5">
                <div class="spinner-border text-primary" role="status"></div>
                <p class="mt-2 text-muted fw-bold">Memuat foto...</p>
            </div>`;

            fetch(`<?= base_url('jurnal_ramadhan/get_gallery_ajax')?>?tanggal=${tanggal}&rombel_id=${rombel_id}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest' // Helps CI3 detect is_ajax_request()
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.status) {
                        galeriContent.innerHTML = data.html;
                    } else {
                        galeriContent.innerHTML = `<div class="text-center py-5">
                        <i class="bi bi-exclamation-triangle-fill text-danger display-1 opacity-25"></i>
                        <p class="text-muted fw-bold mt-3">Gagal memuat galeri.</p>
                    </div>`;
                    }
                })
                .catch(error => {
                    galeriContent.innerHTML = `<div class="text-center py-5">
                    <i class="bi bi-wifi-off text-muted display-1 opacity-25"></i>
                    <p class="text-muted fw-bold mt-3">Koneksi terputus.</p>
                </div>`;
                });
        }
    });

    function viewPhoto(url, title) {
        document.getElementById('lightboxImg').src = url;
        document.getElementById('lightboxTitle').innerText = title;
        new bootstrap.Modal(document.getElementById('modalLightbox')).show();
    }
</script>

<!-- Modal Galeri Foto -->
<div class="modal fade" id="modalGaleri" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-dark text-white border-0 py-3 d-flex align-items-center">
                <h5 class="modal-title fw-bold mb-0"><i class="bi bi-images me-2 text-warning"></i>Galeri Aksi Siswa
                </h5>
                <div class="ms-auto d-flex gap-2">
                    <select id="filterGaleriKelas" class="form-select form-select-sm rounded-pill px-3 fw-bold border-0 shadow-sm" style="cursor: pointer; min-width: 120px;">
                        <option value="all">Semua Kelas</option>
                        <?php foreach ($class_stats as $c): ?>
                            <option value="<?= $c['rombel_id']?>"><?= htmlspecialchars($c['rombel_nama'])?></option>
                        <?php endforeach; ?>
                    </select>
                    <input type="date" id="filterGaleriTanggal"
                        class="form-control form-control-sm rounded-pill px-3 fw-bold border-0 shadow-sm"
                        value="<?= date('Y-m-d')?>" style="cursor: pointer;">
                </div>
                <button type="button" class="btn-close btn-close-white m-0" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4" id="galeriContent">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status"></div>
                    <p class="mt-2 text-muted fw-bold">Memuat galeri...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Lightbox Modal -->
<div class="modal fade" id="modalLightbox" tabindex="-1" aria-hidden="true" style="z-index: 1060;">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-body p-0 position-relative">
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3"
                    data-bs-dismiss="modal" style="z-index: 1;"></button>
                <img src="" id="lightboxImg" class="img-fluid rounded-4 shadow-lg w-100">
                <div class="p-3 bg-dark bg-opacity-75 text-white rounded-bottom-4 text-center">
                    <h6 id="lightboxTitle" class="fw-bold mb-0"></h6>
                </div>
            </div>
        </div>
    </div>
</div>