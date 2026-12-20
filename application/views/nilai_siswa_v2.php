<!-- Import Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
    :root {
        --ac-primary: #6366f1;
        --ac-primary-dark: #4f46e5;
        --primary-gradient: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    }

    body {
        background-color: #f8fafc;
    }

    .outfit {
        font-family: 'Outfit', sans-serif;
    }

    .student-mobile-wrapper {
        max-width: 450px;
        margin: 0 auto;
        background: #f8fafc;
        min-height: 100vh;
        padding-bottom: 100px;
        position: relative;
        box-shadow: 0 0 40px rgba(0, 0, 0, 0.05);
    }

    .profile-header-premium {
        background: var(--primary-gradient);
        padding: 30px 20px 40px;
        border-radius: 0 0 30px 30px;
        position: relative;
        overflow: hidden;
    }

    .profile-header-premium::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(16, 185, 129, 0.15) 0%, transparent 70%);
        border-radius: 50%;
    }

    .profile-image-container {
        position: relative;
        width: 55px;
        height: 55px;
        border-radius: 18px;
        padding: 2px;
        background: linear-gradient(45deg, #10b981, transparent);
    }

    .profile-image-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 16px;
        border: 2px solid #1e293b;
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

    /* Modern Tabs Nav */
    .nav-pills-premium {
        background: white;
        padding: 6px;
        border-radius: 16px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        margin-bottom: 2rem;
        display: inline-flex;
        border: 1px solid #f1f5f9;
        gap: 5px;
    }

    .nav-pills-premium .nav-link {
        border-radius: 12px;
        padding: 0.75rem 1.5rem;
        color: #64748b;
        font-weight: 700;
        font-size: 0.9rem;
        transition: 0.3s;
        border: none;
    }

    .nav-pills-premium .nav-link.active {
        background: var(--ac-primary);
        color: white;
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
    }

    .nav-pills-premium .nav-link:hover:not(.active) {
        background: #f8fafc;
        color: var(--ac-primary);
    }

    /* Table & Card Inner Styling */
    .semester-header {
        background: #f8fafc;
        border-bottom: 1px solid #f1f5f9;
        padding: 1.25rem 1.5rem;
    }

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
        padding: 1rem 1.5rem;
    }

    .table-premium tbody td {
        padding: 1rem 1.5rem;
        vertical-align: middle;
        border-bottom: 1px solid #f8fafc;
        color: #1e293b;
        font-size: 0.9rem;
    }

    .grade-badge {
        padding: 0.5rem 1rem;
        border-radius: 10px;
        font-weight: 800;
        display: inline-block;
        min-width: 50px;
        text-align: center;
    }

    .trend-indicator {
        font-size: 0.75rem;
        font-weight: 700;
        padding: 0.35rem 0.75rem;
        border-radius: 20px;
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
        width: 32px; height: 32px;
        border-radius: 50%;
        background: var(--ac-primary);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        flex-shrink: 0;
    }

    @media (max-width: 768px) {
        .akademik-body { padding: 1rem; }
        .akademik-hero { padding: 1.5rem; text-align: center; }
        .nav-pills-premium { display: flex; overflow-x: auto; white-space: nowrap; width: 100%; }
    }
</style>

<div class="student-mobile-wrapper pb-5">
    <div class="profile-header-premium">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div class="d-flex align-items-center gap-3">
                <div class="profile-image-container">
                    <img src="<?= base_url('assets/foto_siswa/' . (isset($siswa['foto']) ? $siswa['foto'] : 'default.png')) ?>" alt="Profile">
                </div>
                <div style="z-index: 1;">
                    <div class="text-white-50 small mb-0 text-uppercase fw-bold" style="font-size: 0.65rem; letter-spacing: 1px;">Siswa</div>
                    <h5 class="text-white fw-bold mb-0 outfit" style="font-size: 1.1rem;"><?= isset($siswa['nama']) ? htmlspecialchars($siswa['nama']) : 'Siswa' ?></h5>
                    <p class="text-white-50 small mb-0" style="font-size: 0.8rem;"><?= isset($siswa['rombel_nama']) ? htmlspecialchars($siswa['rombel_nama']) : 'Kelas' ?></p>
                </div>
            </div>
            <a href="<?= base_url('home') ?>" class="bg-white bg-opacity-10 rounded-circle p-2 text-white" style="z-index: 1; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; text-decoration: none;">
                <i class="bi bi-x-lg"></i>
            </a>
        </div>

        <div class="d-flex align-items-center justify-content-between bg-white bg-opacity-10 rounded-4 p-3 border border-white border-opacity-10" style="z-index: 1; position: relative;">
            <div>
                <h4 class="text-white fw-bold mb-0 outfit" style="font-size: 1.1rem;">Transkrip Nilai</h4>
                <p class="text-white-50 mb-0" style="font-size: 0.75rem;">Capaian Akademik</p>
            </div>
            <button class="btn btn-sm btn-light bg-opacity-25 text-white rounded-pill px-3 fw-bold flex-shrink-0 border-0" data-bs-toggle="modal" data-bs-target="#modalSOP">
                <i class="bi bi-question-circle me-1"></i> Panduan
            </button>
        </div>
    </div>

    <div class="px-3 mt-4">
    <?php $hide_nilai_sementara = true; ?>
    <?php if ($hide_nilai_sementara): ?>
        <div class="card border-0 shadow-sm rounded-4 text-center p-4 p-md-5 bg-white">
            <div class="mx-auto mb-3 rounded-circle bg-warning bg-opacity-15 text-warning d-flex align-items-center justify-content-center" style="width: 68px; height: 68px;">
                <i class="bi bi-hourglass-split fs-2"></i>
            </div>
            <h5 class="fw-bold text-dark mb-1">Nilai Belum Update, tunggu</h5>
            <p class="text-muted small mb-0">Data nilai rapor belum ditampilkan karena pembagian rapor belum dilaksanakan.</p>
        </div>
    <?php else: ?>
    <!-- Grade Level Navigation -->
    <div class="text-center">
        <div class="nav nav-pills nav-pills-premium" id="gradeLevelTab" role="tablist">
            <button class="nav-link active" id="kelas10-tab" data-bs-toggle="pill" data-bs-target="#kelas10" type="button" role="tab">
                Kelas X <span class="ms-1 opacity-50 small">(Smt 1-2)</span>
            </button>
            <button class="nav-link" id="kelas11-tab" data-bs-toggle="pill" data-bs-target="#kelas11" type="button" role="tab">
                Kelas XI <span class="ms-1 opacity-50 small">(Smt 3-4)</span>
            </button>
            <button class="nav-link" id="kelas12-tab" data-bs-toggle="pill" data-bs-target="#kelas12" type="button" role="tab">
                Kelas XII <span class="ms-1 opacity-50 small">(Smt 5-6)</span>
            </button>
        </div>
    </div>

    <!-- Tab Content -->
    <div class="tab-content mt-2" id="gradeLevelTabContent">
        <?php
        $grade_levels = [
            ['id' => 'kelas10', 'semesters' => [1, 2], 'active' => true],
            ['id' => 'kelas11', 'semesters' => [3, 4], 'active' => false],
            ['id' => 'kelas12', 'semesters' => [5, 6], 'active' => false],
        ];

        foreach ($grade_levels as $level):
            ?>
                <div class="tab-pane fade <?= $level['active'] ? 'show active' : '' ?>" id="<?= $level['id'] ?>" role="tabpanel">
                    <div class="row g-4">
                        <?php foreach ($level['semesters'] as $sem): ?>
                                <div class="col-lg-6">
                                    <div class="p-card">
                                        <div class="semester-header d-flex justify-content-between align-items-center">
                                            <h6 class="mb-0 fw-bold text-dark">
                                                <i class="bi bi-bookmarks-fill me-2 text-primary opacity-50"></i>Semester <?= $sem ?>
                                            </h6>
                                            <i class="bi bi-clock-history text-muted"></i>
                                        </div>
                                        <div class="table-responsive">
                                            <table class="table table-premium align-middle mb-0">
                                                <thead>
                                                    <tr>
                                                        <th class="text-center" width="50">#</th>
                                                        <th>Mata Pelajaran</th>
                                                        <th class="text-center">Nilai</th>
                                                        <th class="text-center">Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $no = 1;
                                                    $sum = 0;
                                                    $count = 0;
                                                    foreach ($mapel_list as $key => $label):
                                                        $val = isset($nilai[$key . '_' . $sem]) ? (float) $nilai[$key . '_' . $sem] : 0;
                                                        if ($val > 0):
                                                            $sum += $val;
                                                            $count++;
                                                            $prev_sem = $sem - 1;
                                                            $prev_val = ($prev_sem > 0 && isset($nilai[$key . '_' . $prev_sem])) ? (float) $nilai[$key . '_' . $prev_sem] : 0;

                                                            $trend = '';
                                                            if ($prev_val > 0) {
                                                                if ($val > $prev_val)
                                                                    $trend = '<span class="trend-indicator bg-success bg-opacity-10 text-success"><i class="bi bi-arrow-up"></i> Naik</span>';
                                                                elseif ($val < $prev_val)
                                                                    $trend = '<span class="trend-indicator bg-danger bg-opacity-10 text-danger"><i class="bi bi-arrow-down"></i> Turun</span>';
                                                                else
                                                                    $trend = '<span class="trend-indicator bg-light text-muted">Stabil</span>';
                                                            } else {
                                                                $trend = '<span class="text-muted small">Baru</span>';
                                                            }
                                                            ?>
                                                                    <tr>
                                                                        <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                                                                        <td class="fw-bold text-dark"><?= $label ?></td>
                                                                        <td class="text-center">
                                                                            <div class="grade-badge <?= $val >= 75 ? 'bg-indigo bg-opacity-10 text-indigo' : 'bg-warning bg-opacity-10 text-warning' ?>" style="color: #6366f1;">
                                                                                <?= $val ?>
                                                                            </div>
                                                                        </td>
                                                                        <td class="text-center"><?= $trend ?></td>
                                                                    </tr>
                                                        <?php endif; endforeach; ?>

                                                    <?php if ($count == 0): ?>
                                                            <tr>
                                                                <td colspan="4" class="text-center py-5">
                                                                    <div class="bg-light p-3 rounded-circle d-inline-flex mb-3">
                                                                        <i class="bi bi-journal-x fs-2 opacity-50"></i>
                                                                    </div>
                                                                    <p class="text-muted fw-bold mb-0">Belum ada data nilai</p>
                                                                </td>
                                                            </tr>
                                                    <?php endif; ?>
                                                </tbody>
                                                <?php if ($count > 0): ?>
                                                        <tfoot class="bg-light bg-opacity-50">
                                                            <tr>
                                                                <td colspan="2" class="text-end py-3 text-muted small text-uppercase fw-bold">RATA-RATA TOTAL</td>
                                                                <td class="text-center py-3">
                                                                    <?php $avg = round($sum / $count, 1); ?>
                                                                    <span class="fw-bold fs-6 text-primary"><?= $avg ?></span>
                                                                </td>
                                                                <td class="text-center py-3 text-muted small fw-bold">Σ <?= $sum ?></td>
                                                            </tr>
                                                        </tfoot>
                                                <?php endif; ?>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                        <?php endforeach; ?>
                    </div>
                </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<!-- ================= MODALS ================= -->

<!-- Modal SOP Nilai Transkrip -->
<div class="modal fade" id="modalSOP" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-dark text-white border-0 py-3">
                <h5 class="modal-title fw-bold"><i class="bi bi-mortarboard-fill me-2 text-warning"></i>Panduan Transkrip Nilai</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="sop-academic-item">
                    <div class="sop-academic-number">1</div>
                    <div>
                        <h6 class="fw-bold mb-1">Navigasi Tingkat Kelas</h6>
                        <p class="small text-muted mb-0">Gunakan tab Kelas X, XI, atau XII di atas untuk melihat riwayat nilai pada tahun ajaran tertentu.</p>
                    </div>
                </div>
                <div class="sop-academic-item">
                    <div class="sop-academic-number">2</div>
                    <div>
                        <h6 class="fw-bold mb-1">Analisis Tren Belajar</h6>
                        <p class="small text-muted mb-0">Kolom status menunjukkan progres belajar Anda dibandingkan dengan semester sebelumnya.</p>
                    </div>
                </div>
                <div class="sop-academic-item">
                    <div class="sop-academic-number">3</div>
                    <div>
                        <h6 class="fw-bold mb-1">Ambang Batas Nilai</h6>
                        <p class="small text-muted mb-0">Nilai berwarna biru menunjukkan Anda berada di zona aman, sementara warna jingga memerlukan perhatian lebih.</p>
                    </div>
                </div>
                <div class="sop-academic-item">
                    <div class="sop-academic-number">4</div>
                    <div>
                        <h6 class="fw-bold mb-1">Pencetakan Hasil</h6>
                        <p class="small text-muted mb-0">Halaman ini bersifat reskapitulasi. Untuk raport resmi, hubungi bagian administrasi kurikulum.</p>
                    </div>
                </div>

                <div class="alert alert-primary bg-primary bg-opacity-10 border-0 rounded-4 p-3 mt-3">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-patch-check-fill fs-4 text-primary me-3"></i>
                        <p class="small text-primary fw-medium mb-0">Transkrip digital ini sinkron langsung dengan Database Akademik SIAGA PATAS.</p>
                    </div>
                </div>

                <button class="btn btn-dark w-100 py-3 fw-bold rounded-pill shadow-sm mt-3" data-bs-dismiss="modal">
                    Saya Mengerti
                </button>
            </div>
        </div>
    </div>
</div>