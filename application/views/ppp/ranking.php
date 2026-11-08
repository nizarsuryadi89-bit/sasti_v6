<style>
    .card-ranking {
        border-radius: 20px;
        border: none;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        background: white;
        overflow: hidden;
    }

    .rank-row {
        transition: 0.2s;
        border-bottom: 1px solid #f1f5f9;
    }

    .rank-row:hover {
        background: #f8fafc;
        transform: scale(1.01);
    }

    .rank-badge {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 1.1rem;
        background: #f1f5f9;
        color: #64748b;
    }

    .rank-1 .rank-badge {
        background: #fef08a;
        color: #a16207;
        box-shadow: 0 0 15px rgba(250, 204, 21, 0.5);
        border: 2px solid #facc15;
    }

    .rank-2 .rank-badge {
        background: #e2e8f0;
        color: #475569;
        box-shadow: 0 0 15px rgba(148, 163, 184, 0.5);
        border: 2px solid #94a3b8;
    }

    .rank-3 .rank-badge {
        background: #fed7aa;
        color: #9a3412;
        box-shadow: 0 0 15px rgba(249, 115, 22, 0.3);
        border: 2px solid #fb923c;
    }

    .rank-1 .student-name {
        color: #a16207;
        font-weight: 800;
        font-size: 1.1rem;
    }

    .rank-2 .student-name {
        color: #334155;
        font-weight: 700;
    }

    .rank-3 .student-name {
        color: #7c2d12;
        font-weight: 700;
    }
</style>

<div class="container-fluid pt-md-4 pb-4" style="background: #f8fafc; min-height: 100vh;">
    <!-- Header Section -->
    <?php
    $header_actions = '';
    $title_html = '<a href="' . base_url('absensi_ppp') . '" class="text-white text-decoration-none me-2 opacity-75 hover-opacity-100 transition" title="Kembali ke Dashboard"><i class="bi bi-arrow-left-circle-fill"></i></a> Leaderboard PPP';

    $this->load->view('components/header', [
        'title' => $title_html,
        'subtitle' => 'Akumulasi Peringkat Siswa Terajin & Termalas pada Pembiasaan Positif Pagi',
        'actions' => $header_actions
    ]);
    ?>

    <div class="row g-4">
        <!-- Terajin -->
        <div class="col-lg-6">
            <div class="card card-ranking h-100">
                <div class="card-header bg-white border-bottom-0 p-4 text-center pb-2">
                    <div class="d-inline-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success rounded-circle mb-3"
                        style="width: 70px; height: 70px;">
                        <i class="bi bi-trophy-fill" style="font-size: 2rem;"></i>
                    </div>
                    <h3 class="fw-bold text-dark mb-1">Top 50 Siswa Terajin</h3>
                    <p class="text-muted small">Berdasarkan akumulasi kehadiran PPP terbanyak</p>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($terajin)): ?>
                        <div class="text-center py-5 text-muted">Belum ada data absensi PPP.</div>
                    <?php else: ?>
                        <?php $no = 1;
                        foreach ($terajin as $r): ?>
                            <div class="rank-row p-3 d-flex align-items-center rank-<?= $no ?>">
                                <div class="me-4 ms-2">
                                    <div class="rank-badge"><?= $no ?></div>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="student-name text-dark fw-bold"><?= htmlspecialchars($r['nama']) ?></div>
                                    <div class="small text-muted"><i class="bi bi-geo-alt me-1"></i>Kelas
                                        <?= htmlspecialchars($r['kelas']) ?> &bull; <?= htmlspecialchars($r['nim']) ?>
                                    </div>
                                </div>
                                <div class="text-end pe-3">
                                    <div class="fs-4 fw-bold text-success"><?= $r['total_hadir'] ?></div>
                                    <div class="small text-muted"
                                        style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1px;">Kehadiran
                                    </div>
                                </div>
                            </div>
                            <?php $no++; endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Termalas -->
        <div class="col-lg-6">
            <div class="card card-ranking h-100">
                <div class="card-header bg-white border-bottom-0 p-4 text-center pb-2">
                    <div class="d-inline-flex align-items-center justify-content-center bg-danger bg-opacity-10 text-danger rounded-circle mb-3"
                        style="width: 70px; height: 70px;">
                        <i class="bi bi-exclamation-octagon-fill" style="font-size: 2rem;"></i>
                    </div>
                    <h3 class="fw-bold text-dark mb-1">Siswa Termalas</h3>
                    <p class="text-muted small">Berdasarkan ketidakhadiran (Alpha) PPP terbanyak</p>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($termalas)): ?>
                        <div class="text-center py-5 text-muted">Belum ada data absensi PPP.</div>
                    <?php else: ?>
                        <?php $no = 1;
                        foreach ($termalas as $r): ?>
                            <div class="rank-row p-3 d-flex align-items-center">
                                <div class="me-4 ms-2">
                                    <div class="rank-badge bg-danger text-white border-0 shadow-sm"><?= $no ?></div>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="text-danger fw-bold fs-6"><?= htmlspecialchars($r['nama']) ?></div>
                                    <div class="small text-muted"><i class="bi bi-geo-alt me-1"></i>Kelas
                                        <?= htmlspecialchars($r['kelas']) ?> &bull; <?= htmlspecialchars($r['nim']) ?>
                                    </div>
                                </div>
                                <div class="text-end pe-3">
                                    <div class="fs-4 fw-bold text-danger"><?= $r['total_tidak_hadir'] ?></div>
                                    <div class="small text-muted"
                                        style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1px;">Alpha</div>
                                </div>
                            </div>
                            <?php $no++; endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>