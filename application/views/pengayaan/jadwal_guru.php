<div class="container-fluid py-4">
    <div class="mb-4">
        <h3 class="fw-bold outfit">Jadwal Kelas Pengayaan Anda Hari Ini</h3>
        <p class="text-muted">Pilih jadwal di bawah ini untuk memulai absensi menggunakan QR Scanner.</p>
    </div>

    <?php if($this->session->flashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i><?= $this->session->flashdata('error') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <div class="row g-4">
        <?php if(empty($jadwal_hari_ini)): ?>
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="border-radius: 16px; background-color: #f8f9fa;">
                <div class="card-body text-center py-5">
                    <i class="bi bi-calendar-x text-muted mb-3 d-block" style="font-size: 3rem;"></i>
                    <h5 class="text-muted fw-bold">Tidak ada jadwal pengayaan hari ini.</h5>
                    <p class="text-muted small">Anda bisa bersantai atau melakukan aktivitas lain.</p>
                </div>
            </div>
        </div>
        <?php else: ?>
            <?php foreach($jadwal_hari_ini as $j): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 16px; border-left: 5px solid #0dcaf0 !important;">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h5 class="fw-bold text-dark mb-0"><?= htmlspecialchars($j->nama_kelas) ?></h5>
                            <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 rounded-pill">
                                <i class="bi bi-clock me-1"></i> <?= substr($j->jam_mulai, 0, 5) ?>
                            </span>
                        </div>
                        <div class="text-muted small mb-4">
                            Waktu: <?= substr($j->jam_mulai, 0, 5) ?> s/d <?= substr($j->jam_selesai, 0, 5) ?>
                        </div>
                        <a href="<?= base_url('pengayaan/scanner/'.$j->id_jadwal) ?>" class="btn btn-info text-white w-100 rounded-pill fw-bold shadow-sm" style="transition: transform 0.2s;">
                            <i class="bi bi-qr-code-scan me-2"></i> Buka Scanner
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<style>
    .btn-info:hover {
        transform: translateY(-2px);
    }
</style>
