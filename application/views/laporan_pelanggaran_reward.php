<style>
    .profile-header-card {
        background: linear-gradient(135deg, #1e293b 0%, #3b82f6 100%);
        color: white;
        border-radius: 12px;
        padding: 1.25rem 1.5rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        position: relative;
        overflow: hidden;
        margin-bottom: 1.5rem;
    }
    .profile-header-card::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -5%;
        width: 150px;
        height: 150px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
    }
    .card {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        background: white;
    }
    .card-header {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 1rem 1.25rem;
        color: #1f2937;
    }
    .table-premium thead th {
        background: #f8fafc;
        border-bottom: 1px solid #f1f5f9;
        color: #64748b;
        font-size: 0.75rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 1rem 1.5rem;
    }
    .table-premium tbody td {
        padding: 1rem 1.5rem;
        vertical-align: middle;
        border-bottom: 1px solid #f8fafc;
        color: #1e293b;
        font-size: 0.9rem;
    }
    .badge-point {
        padding: 0.4rem 0.8rem;
        border-radius: 8px;
        font-weight: 800;
        font-size: 0.85rem;
    }
    .form-control-premium, .form-select-premium {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 0.75rem 1rem;
        font-size: 0.9rem;
        transition: 0.3s;
    }
    .form-control-premium:focus, .form-select-premium:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
    }
    /* SOP Modal Styling */
    .sop-item {
        display: flex;
        gap: 1.25rem;
        margin-bottom: 1.5rem;
    }
    .sop-number {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #1e293b;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        flex-shrink: 0;
    }
</style>

<div class="container-fluid py-4">
    <!-- Hero Header -->
    <div class="profile-header-card">
        
        <div class="position-relative d-flex flex-column flex-md-row justify-content-between align-items-center" style="z-index: 1;">
            <div class="text-center text-md-start mb-4 mb-md-0">
                <div class="d-flex align-items-center justify-content-center justify-content-md-start mb-2">
                    <div class="bg-white bg-opacity-20 p-2 rounded-3 me-3">
                        <i class="bi bi-file-earmark-bar-graph fs-3"></i>
                    </div>
                    <h2 class="fw-bold mb-0">Laporan Kedisiplinan & Prestasi</h2>
                </div>
                <p class="mb-3 opacity-90 fw-medium">Monitor rekapitulasi poin pelanggaran dan reward siswa secara terpadu.</p>
                <div class="d-flex gap-2 justify-content-center justify-content-md-start">
                    <button class="btn btn-white bg-white text-primary rounded-pill px-4 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalSOP">
                        <i class="bi bi-question-circle-fill me-1"></i> Panduan
                    </button>
                    <a href="<?= base_url('home') ?>" class="btn btn-outline-light rounded-pill px-4">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card p-3 bg-white bg-opacity-10 text-white border-0" style="backdrop-filter: blur(10px);">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-20 p-3 rounded-circle me-3">
                            <i class="bi bi-funnel-fill fs-4"></i>
                        </div>
                        <div>
                            <p class="small text-uppercase fw-bold opacity-75 mb-0" style="letter-spacing: 1px;">Status Filter</p>
                            <h6 class="fw-bold mb-0"><?= ($kelas || $tahun_id) ? 'Filter Aktif' : 'Menampilkan Semua' ?></h6>
                            <small class="opacity-75"><?= $kelas ? 'Kelas Terpilih' : 'Semua Kelas' ?></small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="mb-4">
        <div class="card shadow-lg border-0">
            <div class="p-4">
                <form action="<?= base_url('pelanggaran/laporan_pelanggaran_reward') ?>" method="get" class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label fw-bold text-muted small text-uppercase" style="letter-spacing: 1px;">Pilih Kelas</label>
                        <select name="kelas" id="kelas" class="form-select-premium w-100">
                            <option value="">Semua Kelas</option>
                            <?php if (!empty($rombel)): ?>
                                    <?php foreach ($rombel as $r): ?>
                                            <option value="<?= htmlspecialchars($r->rombel_id) ?>" <?= ($r->rombel_id == $kelas) ? 'selected' : '' ?>><?= htmlspecialchars($r->rombel_nama) ?></option>
                                    <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-muted small text-uppercase" style="letter-spacing: 1px;">Tahun Ajaran</label>
                        <select name="tahun_id" id="tahun_id" class="form-select-premium w-100" onchange="this.form.submit()">
                            <?php if (!empty($tahunajaran_list)): ?>
                                <?php foreach ($tahunajaran_list as $t): ?>
                                    <option value="<?= $t->tahun_id ?>" <?= ($t->tahun_id == $tahun_id) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($t->tahun_ajaran) ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <option value="">Belum ada Tahun Ajaran</option>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100 py-3 rounded-3 fw-bold shadow-sm">
                            <i class="bi bi-search me-2"></i> Tampilkan Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Tables Section -->
    <div class="row g-4">
        <!-- Pelanggaran Table -->
        <div class="col-lg-6">
            <div class="card h-100 border-top border-4 border-danger">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-danger"><i class="bi bi-exclamation-octagon-fill me-2"></i>Rekap Pelanggaran</h5>
                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 fw-bold"><?= count($rekap_pelanggaran) ?> Siswa</span>
                </div>
                <div class="p-0">
                    <div class="table-responsive">
                        <table class="table table-premium table-hover">
                            <thead>
                                <tr>
                                    <th class="text-center">#</th>
                                    <th>NIM / Nama</th>
                                    <th>Kelas</th>
                                    <th class="text-center">Poin</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($rekap_pelanggaran)):
                                    $no = 1;
                                    foreach ($rekap_pelanggaran as $row): ?>
                                            <tr style="cursor: pointer;" class="student-row" data-nim="<?= htmlspecialchars($row->nim) ?>" onclick="showDetailSiswa(this)">
                                                <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                                                <td>
                                                    <div class="fw-bold text-dark"><?= htmlspecialchars($row->nama ?? '-') ?></div>
                                                    <small class="text-muted"><?= htmlspecialchars($row->nim ?? '-') ?></small>
                                                </td>
                                                <td><?= htmlspecialchars($row->rombel_nama ?? '-') ?></td>
                                                <td class="text-center">
                                                    <span class="badge-point bg-danger bg-opacity-10 text-danger border border-danger border-opacity-10">
                                                        <?= number_format($row->total_point ?? 0) ?>
                                                    </span>
                                                </td>
                                            </tr>
                                    <?php endforeach; else: ?>
                                        <tr>
                                            <td colspan="4" class="text-center py-5">
                                                <i class="bi bi-shield-check fs-1 text-muted opacity-25 mb-2 d-block"></i>
                                                <p class="text-muted fw-bold mb-0">Tidak ada pelanggaran tercatat</p>
                                            </td>
                                        </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reward Table -->
        <div class="col-lg-6">
            <div class="card h-100 border-top border-4 border-success">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-success"><i class="bi bi-trophy-fill me-2"></i>Rekap Reward</h5>
                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 fw-bold"><?= count($rekap_reward) ?> Siswa</span>
                </div>
                <div class="p-0">
                    <div class="table-responsive">
                        <table class="table table-premium table-hover">
                            <thead>
                                <tr>
                                    <th class="text-center">#</th>
                                    <th>NIM / Nama</th>
                                    <th>Kelas</th>
                                    <th class="text-center">Poin</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($rekap_reward)):
                                    $no = 1;
                                    foreach ($rekap_reward as $row): ?>
                                            <tr style="cursor: pointer;" class="student-row" data-nim="<?= htmlspecialchars($row->nim) ?>" onclick="showDetailSiswa(this)">
                                                <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                                                <td>
                                                    <div class="fw-bold text-dark"><?= htmlspecialchars($row->nama ?? '-') ?></div>
                                                    <small class="text-muted"><?= htmlspecialchars($row->nim ?? '-') ?></small>
                                                </td>
                                                <td><?= htmlspecialchars($row->rombel_nama ?? '-') ?></td>
                                                <td class="text-center">
                                                    <span class="badge-point bg-success bg-opacity-10 text-success border border-success border-opacity-10">
                                                        <?= number_format($row->total_point ?? 0) ?>
                                                    </span>
                                                </td>
                                            </tr>
                                    <?php endforeach; else: ?>
                                        <tr>
                                            <td colspan="4" class="text-center py-5">
                                                <i class="bi bi-star fs-1 text-muted opacity-25 mb-2 d-block"></i>
                                                <p class="text-muted fw-bold mb-0">Belum ada reward tercatat</p>
                                            </td>
                                        </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart Section -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-top border-4 border-warning">
                <div class="card-header">
                    <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-bar-chart-fill me-2 text-warning"></i>Tingkat Pelanggaran Dominan</h5>
                </div>
                <div class="p-4">
                    <div style="height: 350px;">
                        <canvas id="chartTopPelanggaran"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ================= MODALS ================= -->

<!-- Modal SOP Laporan -->
<div class="modal fade" id="modalSOP" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-dark text-white border-0 py-3">
                <h5 class="modal-title fw-bold"><i class="bi bi-shield-check-fill me-2 text-primary"></i>Panduan Laporan Poin</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="sop-item">
                    <div class="sop-number">1</div>
                    <div>
                        <h6 class="fw-bold mb-1">Gunakan Filter</h6>
                        <p class="small text-muted mb-0">Saring data berdasarkan kelas atau rentang tanggal tertentu untuk mendapatkan laporan yang lebih spesifik.</p>
                    </div>
                </div>
                <div class="sop-item">
                    <div class="sop-number">2</div>
                    <div>
                        <h6 class="fw-bold mb-1">Analisis Poin Siswa</h6>
                        <p class="small text-muted mb-0">Pantau siswa dengan akumulasi poin pelanggaran tinggi untuk segera diberikan pembinaan (konseling).</p>
                    </div>
                </div>
                <div class="sop-item">
                    <div class="sop-number">3</div>
                    <div>
                        <h6 class="fw-bold mb-1">Apresiasi Prestasi</h6>
                        <p class="small text-muted mb-0">Gunakan rekap reward untuk mengidentifikasi siswa berprestasi yang berhak mendapatkan apresiasi sekolah.</p>
                    </div>
                </div>
                <div class="sop-item">
                    <div class="sop-number">4</div>
                    <div>
                        <h6 class="fw-bold mb-1">Evaluasi Tren</h6>
                        <p class="small text-muted mb-0">Gunakan diagram batang untuk mengevaluasi jenis pelanggaran apa yang paling sering terjadi di sekolah.</p>
                    </div>
                </div>

                <div class="alert alert-primary bg-primary bg-opacity-10 border-0 rounded-4 p-3 mt-3">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-info-circle-fill fs-4 text-primary me-3"></i>
                        <p class="small text-primary fw-medium mb-0">Data laporan ini bersifat real-time dan disinkronkan langsung dari input Guru Bimbingan Konseling.</p>
                    </div>
                </div>

                <button class="btn btn-dark w-100 py-3 fw-bold rounded-pill shadow-sm mt-3" data-bs-dismiss="modal">
                    Saya Mengerti
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail Siswa -->
<div class="modal fade" id="detailSiswaModal" tabindex="-1" aria-labelledby="detailSiswaModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" id="detailSiswaContent">
            <!-- Modal body will be loaded here via AJAX -->
            <div class="modal-body text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <div class="mt-2 text-muted">Memuat data...</div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    function showDetailSiswa(element) {
        let nim = $(element).data('nim');
        let tahun_id = '<?= $tahun_id ?>';
        
        // Tampilkan loading state
        $('#detailSiswaContent').html(`
            <div class="modal-body text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <div class="mt-2 text-muted">Memuat data...</div>
            </div>
        `);
        
        let detailModal = new bootstrap.Modal(document.getElementById('detailSiswaModal'));
        detailModal.show();
        
        // Fetch data via AJAX
        $.ajax({
            url: '<?= base_url("pelanggaran/ajax_detail_siswa/") ?>' + nim,
            type: 'GET',
            data: { tahun_id: tahun_id },
            dataType: 'json',
            success: function(res) {
                if(res.status) {
                    $('#detailSiswaContent').html(res.html);
                } else {
                    $('#detailSiswaContent').html('<div class="modal-body py-5 text-center text-danger"><i class="bi bi-x-circle fs-1"></i><br>' + res.message + '</div>');
                }
            },
            error: function() {
                $('#detailSiswaContent').html('<div class="modal-body py-5 text-center text-danger"><i class="bi bi-x-circle fs-1"></i><br>Terjadi kesalahan saat memuat data.</div>');
            }
        });
    }

(function() {
    'use strict';
    
    <?php
    $labels = [];
    $dataPts = [];
    if (!empty($top_types) && is_array($top_types)) {
        $labels = array_map(function ($t) {
            return htmlspecialchars($t->pelanggaran_nama ?? '-'); }, $top_types);
        $dataPts = array_map(function ($t) {
            return (int) ($t->jumlah ?? 0); }, $top_types);
    }
    ?>
    const tpLabels = <?= json_encode($labels) ?>;
    const tpData = <?= json_encode($dataPts) ?>;
    
    const ctxEl = document.getElementById('chartTopPelanggaran');
    if (ctxEl && tpLabels.length > 0) {
        const ctx = ctxEl.getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: tpLabels,
                datasets: [{
                    label: 'Jumlah Kejadian',
                    data: tpData,
                    backgroundColor: 'rgba(239, 68, 68, 0.65)',
                    borderColor: 'rgba(239, 68, 68, 1)',
                    borderWidth: 2,
                    borderRadius: 8,
                    hoverBackgroundColor: 'rgba(239, 68, 68, 0.85)'
                }]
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
                        grid: { color: 'rgba(0, 0, 0, 0.05)', drawBorder: false },
                        ticks: { font: { weight: '600' } }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { weight: '600' } }
                    }
                }
            }
        });
    }
})();
</script>
