<style>
    .ekskul-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 1.5rem 1rem;
    }
    
    .info-card {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white;
        border-radius: 20px;
        padding: 1.5rem;
        box-shadow: 0 10px 30px rgba(245, 158, 11, 0.2);
    }
    
    .content-card {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        background: white;
        overflow: hidden;
        margin-bottom: 1.5rem;
    }
    
    .content-card .card-header {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 1.25rem 1.5rem;
    }
    
    .rekap-box {
        background: #f8fafc;
        border-radius: 12px;
        padding: 1.25rem;
        text-align: center;
        border: 1px solid #e2e8f0;
        transition: transform 0.2s;
    }
    
    .rekap-box:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }
    
    @media (max-width: 768px) {
        .ekskul-container {
            padding: 1rem 0.75rem;
        }
        
        .info-card {
            padding: 1.25rem 1rem;
        }
        
        .content-card .card-header {
            padding: 1rem;
        }
    }
</style>

<div class="student-mobile-wrapper pb-5 px-3 px-md-4 mt-4">
    <!-- Header -->
    <div class="mb-4 d-flex justify-content-between align-items-center reveal">
        <div>
            <h3 class="mb-1 fw-bold outfit">
                <i class="bi bi-star-fill text-warning me-2"></i>
                Nilai Ekskul
            </h3>
            <p class="text-muted mb-0 small">Rekap kehadiran & partisipasi ekskulmu</p>
        </div>
        <a href="<?= base_url('dashboard/siswa') ?>" class="btn btn-light rounded-pill border shadow-sm btn-sm px-3 fw-bold">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <!-- Info Siswa -->
    <div class="mb-4 reveal" style="animation-delay: 0.1s;">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
            <div class="card-body p-4 text-white">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px;">
                        <i class="bi bi-person-fill fs-3 text-white"></i>
                    </div>
                    <div>
                        <h5 class="mb-1 fw-bold outfit text-white"><?= html_escape($siswa['nama']) ?></h5>
                        <p class="mb-0 text-white-50 small">
                            <?= html_escape(isset($siswa['rombel_nama']) ? $siswa['rombel_nama'] : '-') ?> &bull; NIM: <?= html_escape($siswa['nim']) ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Rekap Nilai (Total Kehadiran) -->
    <div class="mb-4 reveal" style="animation-delay: 0.2s;">
        <div class="d-flex align-items-center mb-3">
            <i class="bi bi-award-fill me-2 fs-5 text-warning"></i>
            <h6 class="fw-bold mb-0 outfit text-uppercase">Rekap Kehadiran</h6>
        </div>
        
        <?php if (!empty($rekap_nilai)): ?>
            <div class="row g-3">
                <?php foreach ($rekap_nilai as $rekap): ?>
                    <div class="col-6 col-md-4">
                        <div class="bg-white rounded-4 p-3 shadow-sm border border-light-subtle h-100 text-center transition-all hover-shadow">
                            <h6 class="text-muted fw-bold mb-2 text-truncate small" title="<?= html_escape($rekap->ekskul_nama) ?>">
                                <?= html_escape($rekap->ekskul_nama) ?>
                            </h6>
                            <div class="outfit fw-bold text-dark mb-1" style="font-size: 2rem; line-height: 1;">
                                <?= $rekap->total_hadir ?>
                            </div>
                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2" style="font-size: 0.65rem;">
                                <i class="bi bi-check-circle me-1"></i> Kehadiran
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="bg-white rounded-4 p-4 shadow-sm text-center text-muted">
                <i class="bi bi-inbox fs-2 mb-2 d-block opacity-25"></i>
                <p class="small mb-0">Belum ada data kehadiran. Jangan lupa absen!</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Timeline Riwayat -->
    <div class="reveal" style="animation-delay: 0.3s;">
        <div class="d-flex align-items-center mb-3">
            <i class="bi bi-clock-history me-2 fs-5 text-primary"></i>
            <h6 class="fw-bold mb-0 outfit text-uppercase">Riwayat Absensi</h6>
        </div>
        
        <div class="bg-white rounded-4 p-4 shadow-sm">
            <?php if (!empty($riwayat_absen)): ?>
                <div class="timeline-v4">
                    <?php foreach ($riwayat_absen as $riwayat): ?>
                        <div class="d-flex gap-3 mb-4 last-child-mb-0">
                            <div class="flex-shrink-0">
                                <div class="rounded-circle d-flex align-items-center justify-content-center"
                                     style="width: 40px; height: 40px; background: rgba(16, 185, 129, 0.1); color: #10b981;">
                                    <i class="bi bi-check2-circle fs-5"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 border-bottom pb-3">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <div>
                                        <span class="fw-bold text-dark d-block" style="font-size: 0.9rem;">
                                            <?= html_escape($riwayat->ekskul_nama) ?>
                                        </span>
                                        <span class="text-muted small">
                                            <?= date('d M Y', strtotime($riwayat->tanggal)) ?> &bull; <?= date('H:i', strtotime($riwayat->waktu_absen)) ?> WIB
                                        </span>
                                    </div>
                                    <span class="badge bg-success rounded-pill" style="font-size: 0.65rem;">Hadir</span>
                                </div>
                                <div class="mt-1">
                                    <?php if(isset($riwayat->metode) && $riwayat->metode == 'qr'): ?>
                                        <span class="badge bg-light text-dark border px-2 py-1" style="font-size: 0.65rem;"><i class="bi bi-qr-code-scan"></i> Scan QR</span>
                                    <?php else: ?>
                                        <span class="badge bg-light text-dark border px-2 py-1" style="font-size: 0.65rem;"><i class="bi bi-person-badge"></i> Manual</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-4 text-muted">
                    <i class="bi bi-journal-x fs-1 mb-2 d-block opacity-25"></i>
                    <p class="small mb-0">Kamu belum pernah melakukan absensi.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
