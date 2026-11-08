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
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        border-radius: 24px;
        padding: 2.5rem;
        color: white;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px -5px rgba(245, 158, 11, 0.2);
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

    .p-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px -5px rgba(0, 0, 0, 0.1);
    }

    .btn-premium {
        border-radius: 12px;
        padding: 0.6rem 1.25rem;
        font-weight: 600;
        transition: 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        border: none;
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

    .nav-premium-tabs {
        background: white;
        padding: 0.5rem;
        border-radius: 16px;
        display: inline-flex;
        gap: 0.5rem;
        box-shadow: var(--card-shadow);
        border: none;
        margin-bottom: 2rem;
    }

    .nav-premium-tabs .nav-link {
        border: none;
        border-radius: 12px;
        padding: 0.75rem 1.5rem;
        font-weight: 700;
        color: #64748b;
        transition: 0.3s;
    }

    .nav-premium-tabs .nav-link:hover {
        background: #f1f5f9;
        color: var(--p-warning);
    }

    .nav-premium-tabs .nav-link.active {
        background: var(--p-warning);
        color: white;
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
    }

    .table-premium thead th {
        background: #f8fafc;
        color: var(--p-dark);
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.05em;
        padding: 1.25rem 1rem;
        border-bottom: 2px solid #f1f5f9;
        text-align: center;
    }

    .rank-cup {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-weight: 800;
        position: relative;
    }

    .rank-cup-1 { background: linear-gradient(135deg, #fbbf24 0%, #d97706 100%); color: white; box-shadow: 0 4px 10px rgba(217, 119, 6, 0.3); }
    .rank-cup-2 { background: linear-gradient(135deg, #94a3b8 0%, #475569 100%); color: white; box-shadow: 0 4px 10px rgba(71, 85, 105, 0.3); }
    .rank-cup-3 { background: linear-gradient(135deg, #d97706 0%, #9a3412 100%); color: white; box-shadow: 0 4px 10px rgba(154, 52, 18, 0.3); }
    .rank-cup-other { background: #f1f5f9; color: #64748b; }

    .glow-row:hover {
        background-color: rgba(245, 158, 11, 0.03) !important;
    }

    @media (max-width: 768px) {
        .pengguna-body { padding: 1rem; }
        .premium-hero { padding: 1.5rem; text-align: center; }
        .nav-premium-tabs { width: 100%; justify-content: center; flex-wrap: nowrap; overflow-x: auto; }
        .nav-premium-tabs .nav-link { padding: 0.6rem 1rem; font-size: 0.85rem; }
    }
</style>

<div class="pengguna-body">
    <!-- Header Section -->
    <?php
    ob_start();
    ?>
    <button type="button" class="btn btn-premium btn-premium-light shadow-sm" data-bs-toggle="modal" data-bs-target="#modalSOP">
        <i class="bi bi-info-circle-fill"></i> Panduan & Kriteria
    </button>
    <?php
    $header_actions = ob_get_clean();

    $this->load->view('components/header', [
        'title' => 'Rangking Paralel Siswa 🏆',
        'subtitle' => 'Daftar elit pencapaian akademik 100 siswa terbaik di seluruh angkatan.',
        'actions' => $header_actions
    ]);
    ?>

    <!-- Navigation Tabs -->
    <div class="text-center">
        <div class="nav nav-premium-tabs mx-auto" id="rankingTab" role="tablist">
            <button class="nav-link active" id="rankX-tab" data-bs-toggle="tab" data-bs-target="#rankX" type="button" role="tab">
                <i class="bi bi-mortarboard-fill me-2"></i> KELAS X
            </button>
            <button class="nav-link" id="rankXI-tab" data-bs-toggle="tab" data-bs-target="#rankXI" type="button" role="tab">
                <i class="bi bi-mortarboard-fill me-2"></i> KELAS XI
            </button>
            <button class="nav-link" id="rankXII-tab" data-bs-toggle="tab" data-bs-target="#rankXII" type="button" role="tab">
                <i class="bi bi-mortarboard-fill me-2"></i> KELAS XII
            </button>
        </div>
    </div>

    <!-- Tab Content -->
    <div class="tab-content mt-2" id="rankingTabContent">
        <?php foreach (['X', 'XI', 'XII'] as $batch): ?>
                <div class="tab-pane fade <?= $batch == 'X' ? 'show active' : '' ?>" id="rank<?= $batch ?>" role="tabpanel">
                    <div class="p-card shadow-sm border-0 mb-5" style="border-top: 5px solid var(--p-warning);">
                        <div class="card-header bg-white p-4 border-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0 fw-bold text-dark">Top 100 Angkatan <?= $batch ?></h5>
                                <span class="badge bg-warning bg-opacity-10 text-dark rounded-pill px-3 py-2 fw-bold">Live Data</span>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-premium table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th width="120">Peringkat</th>
                                            <th class="text-start">Nama Siswa</th>
                                            <th>NIS / NIM</th>
                                            <th>Kelas / Rombel</th>
                                            <th>Total Score</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($rankings[$batch])): ?>
                                                <?php foreach ($rankings[$batch] as $index => $r): ?>
                                                        <?php
                                                        $rank = $index + 1;
                                                        $cupClass = 'rank-cup-other';
                                                        if ($rank == 1)
                                                            $cupClass = 'rank-cup-1';
                                                        elseif ($rank == 2)
                                                            $cupClass = 'rank-cup-2';
                                                        elseif ($rank == 3)
                                                            $cupClass = 'rank-cup-3';
                                                        ?>
                                                        <tr class="glow-row">
                                                            <td class="text-center align-middle">
                                                                <div class="rank-cup mx-auto <?= $cupClass ?>">
                                                                    <?php if ($rank <= 3): ?>
                                                                            <i class="bi bi-trophy-fill" style="position: absolute; top: -12px; right: -5px; font-size: 0.8rem;"></i>
                                                                    <?php endif; ?>
                                                                    <?= $rank ?>
                                                                </div>
                                                            </td>
                                                            <td class="text-start align-middle">
                                                                <div class="fw-bold text-dark fs-6"><?= htmlspecialchars($r['nama'] ?? '') ?></div>
                                                                <?php if ($rank <= 3): ?>
                                                                        <small class="text-warning fw-bold"><i class="bi bi-star-fill me-1"></i> Student of the Year</small>
                                                                <?php endif; ?>
                                                            </td>
                                                            <td class="text-center align-middle text-muted fw-semibold">
                                                                <?= htmlspecialchars($r['nim'] ?? '') ?>
                                                            </td>
                                                            <td class="text-center align-middle">
                                                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2 fw-bold">
                                                                    <?= htmlspecialchars($r['rombel'] ?? '') ?>
                                                                </span>
                                                            </td>
                                                            <td class="text-center align-middle">
                                                                <div class="fw-bold text-success fs-5">
                                                                    <?= number_format($r['total'] ?? 0, 1) ?>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                <?php endforeach; ?>
                                        <?php else: ?>
                                                <tr>
                                                    <td colspan="5" class="text-center py-5">
                                                        <div class="py-5">
                                                            <i class="bi bi-database-exclamation fs-1 text-muted opacity-25"></i>
                                                            <p class="text-muted mt-3">Belum ada data nilai yang diproses untuk angkatan ini.</p>
                                                        </div>
                                                    </td>
                                                </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Modal SOP Guide (Panduan) -->
<div class="modal fade" id="modalSOP" tabindex="-1" aria-labelledby="modalSOPLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
            <div class="modal-header border-0 p-4" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white;">
                <div class="d-flex align-items-center">
                    <div class="bg-white bg-opacity-20 rounded-3 p-2 me-3">
                        <i class="bi bi-patch-check-fill fs-4"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="modalSOPLabel">SOP Rangking Paralel</h5>
                        <small class="text-white-50">Kriteria & Penentuan Elit Akademik</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="row g-0">
                    <div class="col-md-4 border-end bg-light p-4">
                        <div class="nav flex-column nav-pills gap-2" role="tablist">
                            <button class="nav-link active rounded-4 fw-bold py-3 text-start" data-bs-toggle="pill" data-bs-target="#sop-logic" type="button"><i class="bi bi-calculator-fill me-2"></i> Logika Hitung</button>
                            <button class="nav-link rounded-4 fw-bold py-3 text-start" data-bs-toggle="pill" data-bs-target="#sop-data" type="button"><i class="bi bi-database-fill-check me-2"></i> Sumber Data</button>
                            <button class="nav-link rounded-4 fw-bold py-3 text-start" data-bs-toggle="pill" data-bs-target="#sop-benefit" type="button"><i class="bi bi-gift-fill me-2"></i> Beasiswa</button>
                        </div>
                    </div>
                    <div class="col-md-8 p-4">
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="sop-logic">
                                <h6 class="fw-bold mb-3 text-warning">Penentuan Peringkat</h6>
                                <p class="text-muted small">Sistem mendaftar seluruh siswa dalam satu angkatan (lintas kelas) dan mengurutkannya berdasarkan:</p>
                                <ul class="list-unstyled small text-muted">
                                    <li class="mb-2"><i class="bi bi-1-circle-fill text-warning me-2"></i> <b>Total Akumulasi:</b> Penjumlahan seluruh nilai mata pelajaran di semester terbaru.</li>
                                    <li class="mb-2"><i class="bi bi-2-circle-fill text-warning me-2"></i> <b>Tie-Breaker:</b> Jika total nilai sama, urutan abjad atau NIM digunakan (kebijakan kurikulum).</li>
                                </ul>
                                <div class="alert alert-warning rounded-4 small py-2 mt-3">
                                    <i class="bi bi-info-circle me-2"></i> Hanya menampilkan Top 100 untuk menjaga eksklusivitas.
                                </div>
                            </div>
                            <div class="tab-pane fade" id="sop-data">
                                <h6 class="fw-bold mb-3 text-warning">Integritas Data</h6>
                                <p class="text-muted small">Data ditarik secara otomatis dari modul <b>Manajemen Nilai</b>. Peringkat akan berubah secara real-time apabila:</p>
                                <ul class="small text-muted ps-3">
                                    <li class="mb-2">Ada penginputan nilai baru oleh Guru Mata Pelajaran.</li>
                                    <li>Ada revisi nilai melalui fitur Impor CSV oleh Administrator.</li>
                                </ul>
                            </div>
                            <div class="tab-pane fade" id="sop-benefit">
                                <h6 class="fw-bold mb-3 text-warning">Manfaat & Reward</h6>
                                <p class="text-muted small">Siswa yang masuk dalam deretan Rangking Paralel berhak mendapatkan:</p>
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <span class="badge bg-warning bg-opacity-10 text-dark">Sertifikat Elit</span>
                                    <span class="small text-muted">Penghargaan resmi dari sekolah.</span>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-success bg-opacity-10 text-success">Prioritas Beasiswa</span>
                                    <span class="small text-muted">Akses awal program keringanan biaya.</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 bg-light text-center">
                <button type="button" class="btn btn-dark rounded-pill px-5 fw-bold" data-bs-dismiss="modal">Mengerti</button>
            </div>
        </div>
    </div>
</div>