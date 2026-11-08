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
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border-radius: 24px;
        padding: 2.5rem;
        color: white;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px -5px rgba(16, 185, 129, 0.2);
    }

    .p-card {
        background: white;
        border-radius: 20px;
        border: none;
        box-shadow: var(--card-shadow);
        transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-column: column;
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
    }

    .empty-state-card {
        border: 2px dashed #cbd5e1;
        border-radius: 24px;
        background: transparent;
        text-align: center;
        padding: 4rem 2rem;
    }
</style>

<div class="pengguna-body">
    <!-- Header Section -->
    <?php
    ob_start();
    ?>
    <?php if ($this->session->userdata('level') == 'administrator'): ?>
    <a href="<?= base_url('kokurikuler/penugasan') ?>" class="btn btn-light shadow-sm text-success" style="border-radius: 12px; font-weight: 600; padding: 0.6rem 1.25rem;">
        <i class="bi bi-person-badge-fill"></i> Kelola Penugasan Guru
    </a>
    <?php endif; ?>
    <?php if ($is_koordinator_any): ?>
    <a href="<?= base_url('kokurikuler/kelola_quiz') ?>" class="btn btn-primary shadow-sm text-white" style="border-radius: 12px; font-weight: 600; padding: 0.6rem 1.25rem;">
        <i class="bi bi-ui-checks"></i> Kelola Quiz Angkatan
    </a>
    <a href="<?= base_url('kokurikuler/rekap_numerasi') ?>" class="btn btn-warning shadow-sm text-dark" style="border-radius: 12px; font-weight: 600; padding: 0.6rem 1.25rem;">
        <i class="bi bi-lightbulb-fill"></i> Rekap Numerasi
    </a>
    <a href="<?= base_url('kokurikuler/rekap_literasi') ?>" class="btn btn-info shadow-sm text-white" style="border-radius: 12px; font-weight: 600; padding: 0.6rem 1.25rem;">
        <i class="bi bi-book-fill"></i> Rekap Literasi
    </a>
    <?php endif; ?>
    <?php
    $header_actions = ob_get_clean();

    $this->load->view('components/header', [
        'title' => 'Penilaian Ko-Kurikuler 📝',
        'subtitle' => 'Lakukan penilaian deskriptif berdasarkan tema pembelajaran ko-kurikuler.',
        'actions' => $header_actions
    ]);
    ?>

    <!-- Rombel Cards Grid -->
    <?php if (empty($rombels)): ?>
        <div class="empty-state-card">
            <div class="display-1 text-muted mb-3"><i class="bi bi-journal-x"></i></div>
            <h4 class="fw-bold text-dark mb-2">Belum Ada Kelas Penugasan</h4>
            <p class="text-muted mb-0">Anda belum ditugaskan sebagai Koordinator maupun Fasilitator Ko-Kurikuler di kelas mana pun.</p>
            <?php if ($this->session->userdata('level') == 'administrator'): ?>
            <a href="<?= base_url('kokurikuler/penugasan') ?>" class="btn btn-primary btn-premium mt-3">
                <i class="bi bi-plus-circle-fill"></i> Atur Penugasan Sekarang
            </a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($rombels as $r): ?>
            <div class="col-md-6 col-lg-4">
                <div class="p-card shadow-sm d-flex flex-column justify-content-between p-4" style="border-top: 4px solid var(--p-success);">
                    <div>
                        <!-- Header Card -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="fs-5 fw-extrabold text-dark"><?= htmlspecialchars($r->rombel_name) ?></span>
                            
                            <!-- Badges Role -->
                            <div class="d-flex gap-1">
                                <?php if ($r->is_coordinator): ?>
                                <span class="badge bg-indigo-subtle text-indigo rounded-pill px-2 py-1" style="font-size: 0.6rem; color: #4f46e5; background: rgba(79, 70, 229, 0.1);">Koor</span>
                                <?php endif; ?>
                                <?php if ($r->is_facilitator): ?>
                                <span class="badge bg-teal-subtle text-teal rounded-pill px-2 py-1" style="font-size: 0.6rem; color: #0d9488; background: rgba(13, 148, 136, 0.1);">Fasil</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <hr class="opacity-50 my-3">

                        <!-- Detail Staff Mapping -->
                        <div class="mb-4">
                            <div class="mb-3">
                                <small class="text-muted d-block fw-bold text-uppercase mb-1" style="font-size: 0.65rem;">Koordinator Kelas</small>
                                <?php if (!empty($r->coordinators)): ?>
                                    <?php foreach (explode('|', $r->coordinators) as $c_name): ?>
                                        <div class="small text-dark fw-semibold mb-1" style="font-size: 0.8rem; line-height: 1.2;">
                                            <i class="bi bi-person-fill me-1" style="color: #4f46e5;"></i><?= htmlspecialchars($c_name) ?>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <span class="text-danger fst-italic small" style="font-size: 0.8rem;">Belum ditunjuk</span>
                                <?php endif; ?>
                            </div>
                            <div class="mb-0">
                                <small class="text-muted d-block fw-bold text-uppercase mb-1" style="font-size: 0.65rem;">Fasilitator Kelas</small>
                                <?php if (!empty($r->facilitators)): ?>
                                    <?php foreach (explode('|', $r->facilitators) as $f_name): ?>
                                        <div class="small text-dark fw-semibold mb-1" style="font-size: 0.8rem; line-height: 1.2;">
                                            <i class="bi bi-person-fill me-1" style="color: #0d9488;"></i><?= htmlspecialchars($f_name) ?>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <span class="text-danger fst-italic small" style="font-size: 0.8rem;">Belum ditunjuk</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-column gap-2 mt-auto">
                        <a href="<?= base_url('kokurikuler/input_nilai/' . $r->rombel_id) ?>" class="btn btn-primary btn-premium py-2 justify-content-center shadow-sm">
                            <i class="bi bi-pencil-square"></i> Mulai Penilaian
                        </a>
                        <div class="row g-2">
                            <div class="col-4">
                                <a href="<?= base_url('kokurikuler/proses_absen/' . $r->rombel_id) ?>" class="btn btn-success btn-premium w-100 py-2 justify-content-center shadow-sm text-white" style="font-size: 0.75rem; background-color: var(--p-success); border: none;" title="Presensi Kehadiran">
                                    <i class="bi bi-person-check-fill d-block mb-1 fs-6"></i> Presensi
                                </a>
                            </div>
                            <div class="col-4">
                                <a href="<?= base_url('kokurikuler/jurnal/' . $r->rombel_id) ?>" class="btn btn-info btn-premium w-100 py-2 justify-content-center shadow-sm text-white" style="font-size: 0.75rem; background-color: var(--p-info); border: none;" title="Jurnal Kegiatan">
                                    <i class="bi bi-journal-text d-block mb-1 fs-6"></i> Jurnal
                                </a>
                            </div>
                            <div class="col-4">
                                <a href="<?= base_url('kokurikuler/rekap_absen/' . $r->rombel_id) ?>" class="btn btn-warning btn-premium w-100 py-2 justify-content-center shadow-sm text-white" style="font-size: 0.75rem; background-color: var(--p-warning); border: none;" title="Rekap Absensi">
                                    <i class="bi bi-table d-block mb-1 fs-6"></i> Rekap
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
