<style>
    :root {
        --ac-primary: #6366f1;
        --ac-primary-dark: #4f46e5;
    }

    .akademik-body {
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
    .akademik-hero {
        background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
        border-radius: 24px;
        padding: 2.5rem;
        color: white;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px -10px rgba(0,0,0,0.2);
    }

    .akademik-hero::after {
        content: '';
        position: absolute;
        right: -30px;
        bottom: -30px;
        width: 180px;
        height: 180px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
    }

    .akademik-hero-pattern {
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
        opacity: 0.05;
        background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0);
        background-size: 24px 24px;
    }

    /* Stats Overview */
    .stat-academic-card {
        padding: 1.5rem;
        display: flex;
        align-items: center;
        gap: 1.25rem;
    }

    .stat-circle-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        flex-shrink: 0;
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
        padding: 1.25rem 1rem;
    }

    .table-premium tbody td {
        padding: 1rem;
        vertical-align: middle;
        border-bottom: 1px solid #f8fafc;
        color: #1e293b;
        font-size: 0.9rem;
    }

    .semester-badge {
        padding: 0.4rem 0.8rem;
        border-radius: 8px;
        font-weight: 800;
        font-size: 0.85rem;
    }

    /* SOP Modal Styling */
    .sop-academic-item {
        background: #f8fafc;
        border-radius: 16px;
        padding: 1.25rem;
        margin-bottom: 1rem;
        border: 1px solid #f1f5f9;
        display: flex;
        align-items: flex-start;
        gap: 1rem;
    }

    .sop-academic-number {
        width: 28px; height: 28px;
        border-radius: 50%;
        background: var(--ac-primary);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 12px;
        flex-shrink: 0;
        margin-top: 2px;
    }

    @media (max-width: 768px) {
        .akademik-body { padding: 1rem; }
        .akademik-hero { padding: 1.5rem; text-align: center; }
    }
</style>

<div class="akademik-body">
    <!-- Hero Header -->
    <div class="akademik-hero">
        <div class="akademik-hero-pattern"></div>
        <div class="position-relative d-flex flex-column flex-md-row justify-content-between align-items-center" style="z-index: 1;">
            <div class="text-center text-md-start mb-4 mb-md-0">
                <div class="d-flex align-items-center justify-content-center justify-content-md-start mb-2">
                    <div class="bg-white bg-opacity-20 p-2 rounded-3 me-3">
                        <i class="bi bi-mortarboard-fill fs-3"></i>
                    </div>
                    <h2 class="fw-bold mb-0">E-Nilai Akademik</h2>
                </div>
                <p class="mb-3 opacity-90 fw-medium">Monitor transparan pencapaian nilai dan progres akademik Anda.</p>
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
                <div class="p-card p-3 bg-white bg-opacity-10 text-white border-0" style="backdrop-filter: blur(10px);">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-20 p-3 rounded-circle me-3">
                            <i class="bi bi-graph-up-arrow fs-4"></i>
                        </div>
                        <div>
                            <p class="small text-uppercase fw-bold opacity-75 mb-0" style="letter-spacing: 1px;">Rata-rata Gabungan</p>
                            <h4 class="fw-bold mb-0"><?= number_format(($rata / 100) * 100, 1) ?></h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats Overview -->
    <div class="row g-4 mb-4">
        <div class="col-6 col-lg-3">
            <div class="p-card stat-academic-card">
                <div class="stat-circle-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-star-fill"></i>
                </div>
                <div>
                    <h6 class="text-muted small fw-bold text-uppercase mb-0" style="letter-spacing: 0.5px;">Avg Sem 1</h6>
                    <h4 class="fw-bold text-dark mb-0"><?= isset($data['rata_rata_1']) ? number_format($data['rata_rata_1'], 1) : 0 ?></h4>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="p-card stat-academic-card">
                <div class="stat-circle-icon bg-info bg-opacity-10 text-info">
                    <i class="bi bi-award-fill"></i>
                </div>
                <div>
                    <h6 class="text-muted small fw-bold text-uppercase mb-0" style="letter-spacing: 0.5px;">Avg Sem 2</h6>
                    <h4 class="fw-bold text-dark mb-0"><?= isset($data['rata_rata_2']) ? number_format($data['rata_rata_2'], 1) : 0 ?></h4>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="p-card stat-academic-card">
                <div class="stat-circle-icon bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-trophy-fill"></i>
                </div>
                <div>
                    <h6 class="text-muted small fw-bold text-uppercase mb-0" style="letter-spacing: 0.5px;">Rank Kelas</h6>
                    <h4 class="fw-bold text-dark mb-0">#<?= isset($data['ranking_kelas2']) ? $data['ranking_kelas2'] : (isset($data['ranking_kelas']) ? $data['ranking_kelas'] : 0) ?></h4>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="p-card stat-academic-card">
                <div class="stat-circle-icon bg-success bg-opacity-10 text-success">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div>
                    <h6 class="text-muted small fw-bold text-uppercase mb-0" style="letter-spacing: 0.5px;">Rank Paralel</h6>
                    <h4 class="fw-bold text-dark mb-0">#<?= isset($data['ranking_paralel2']) ? $data['ranking_paralel2'] : (isset($data['ranking_paralel']) ? $data['ranking_paralel'] : 0) ?></h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Grades Table -->
    <div class="p-card">
        <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0 text-dark">Rincian Nilai per Mata Pelajaran</h6>
        </div>
        <div class="table-responsive">
            <table class="table table-premium align-middle">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 60px;">#</th>
                        <th>Mata Pelajaran</th>
                        <th class="text-center">Smt 1</th>
                        <th class="text-center">Smt 2</th>
                        <th class="text-center">Progres / Tren</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($mapel as $nama => $kode_base): ?>
                        <?php 
                            // Standardizing logic for S1 and S2 keys
                            // Normally mapel array would provide the base key, assuming suffix _1 and _2
                            $s1_key = $kode_base . "_1";
                            $s2_key = $kode_base . "_2";
                            
                            $val1 = isset($data[$s1_key]) ? (float)$data[$s1_key] : 0;
                            $val2 = isset($data[$s2_key]) ? (float)$data[$s2_key] : 0;
                            
                            if ($val2 > $val1 && $val1 > 0) {
                                $tren = '<span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3"><i class="bi bi-graph-up me-1"></i> Naik</span>';
                            } elseif ($val2 < $val1 && $val2 > 0) {
                                $tren = '<span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3"><i class="bi bi-graph-down me-1"></i> Turun</span>';
                            } else {
                                $tren = '<span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3">Stabil</span>';
                            }
                        ?>
                        <tr>
                            <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                            <td>
                                <div class="fw-bold text-dark"><?= htmlspecialchars($nama) ?></div>
                                <small class="text-muted text-uppercase" style="font-size: 10px; letter-spacing: 0.5px;"><?= $kode_base ?></small>
                            </td>
                            <td class="text-center">
                                <span class="semester-badge bg-light text-dark shadow-sm border"><?= $val1 ?></span>
                            </td>
                            <td class="text-center">
                                <span class="semester-badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-10"><?= $val2 ?></span>
                            </td>
                            <td class="text-center">
                                <?= $tren ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot class="bg-light bg-opacity-50">
                    <tr class="fw-bold">
                        <td colspan="2" class="text-end py-3">RATA-RATA TOTAL</td>
                        <td class="text-center fs-6"><?= isset($data['rata_rata_1']) ? number_format($data['rata_rata_1'], 2) : '0' ?></td>
                        <td class="text-center fs-6 text-primary"><?= isset($data['rata_rata_2']) ? number_format($data['rata_rata_2'], 2) : '0' ?></td>
                        <td class="text-center"><?= $rata ?></td>
                    </tr>
                    <tr class="fw-bold">
                        <td colspan="2" class="text-end py-3">JUMLAH NILAI</td>
                        <td class="text-center"><?= isset($data['jumlah_1']) ? $data['jumlah_1'] : '0' ?></td>
                        <td class="text-center"><?= isset($data['jumlah_2']) ? $data['jumlah_2'] : '0' ?></td>
                        <td class="text-center"><?= $jmlah ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<!-- ================= MODALS ================= -->

<!-- Modal SOP Nilai -->
<div class="modal fade" id="modalSOP" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-dark text-white border-0 py-3">
                <h5 class="modal-title fw-bold"><i class="bi bi-mortarboard-fill me-2 text-warning"></i>Panduan Monitoring Nilai</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="sop-academic-item">
                    <div class="sop-academic-number">1</div>
                    <div>
                        <h6 class="fw-bold mb-1">Cek Perbandingan Semester</h6>
                        <p class="small text-muted mb-0">Lihat kolom tren untuk mengetahui apakah pencapaian mata pelajaran Anda mengalami peningkatan atau penurunan.</p>
                    </div>
                </div>
                <div class="sop-academic-item">
                    <div class="sop-academic-number">2</div>
                    <div>
                        <h6 class="fw-bold mb-1">Pantau Rata-Rata</h6>
                        <p class="small text-muted mb-0">Pastikan rata-rata nilai Anda tetap terjaga di atas KKM (Kriteria Ketuntasan Minimal) yang ditetapkan sekolah.</p>
                    </div>
                </div>
                <div class="sop-academic-item">
                    <div class="sop-academic-number">3</div>
                    <div>
                        <h6 class="fw-bold mb-1">Verifikasi Ranking</h6>
                        <p class="small text-muted mb-0">Gunakan data ranking kelas dan paralel sebagai tolak ukur kompetisi sehat antar rekan sejawat.</p>
                    </div>
                </div>
                <div class="sop-academic-item">
                    <div class="sop-academic-number">4</div>
                    <div>
                        <h6 class="fw-bold mb-1">Lapor Jika Selisih</h6>
                        <p class="small text-muted mb-0">Jika terdapat perbedaan antara nilai di sistem dengan fisik, segera hubungi wali kelas atau guru mata pelajaran terkait.</p>
                    </div>
                </div>

                <div class="alert alert-info bg-info bg-opacity-10 border-0 rounded-4 p-3 mt-3">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-info-circle-fill fs-4 text-info me-3"></i>
                        <p class="small text-info fw-medium mb-0">Data nilai ini diperbarui secara berkala oleh guru bidang studi melalui sistem akademik terpadu.</p>
                    </div>
                </div>

                <button class="btn btn-dark w-100 py-3 fw-bold rounded-pill shadow-sm mt-3" data-bs-dismiss="modal">
                    Saya Mengerti
                </button>
            </div>
        </div>
    </div>
</div>