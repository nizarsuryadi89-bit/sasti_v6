<div class="container mt-5 pt-5">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold mb-3">Daftar Guru Pengajar</h2>
            <p class="text-muted">Berikut adalah daftar guru yang mengajar di kelas Anda. Silakan berikan evaluasi anonim yang jujur dan membangun untuk meningkatkan kualitas pembelajaran.</p>
        </div>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i> <?php echo $this->session->flashdata('success'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i> <?php echo $this->session->flashdata('error'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <?php foreach ($guru_list as $g): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm border-0 rounded-4">
                <div class="card-body text-center p-4">
                    <img src="<?php echo base_url('assets/foto_guru/' . (!empty($g['foto']) ? $g['foto'] : 'default.png')); ?>" 
                         class="rounded-circle object-fit-cover border mb-3" 
                         width="100" height="100" alt="Foto Guru"
                         onerror="this.onerror=null; this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'%2394a3b8\'%3E%3Cpath d=\'M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z\'/%3E%3C/svg%3E';">
                    
                    <h5 class="fw-bold text-truncate" title="<?php echo htmlspecialchars($g['guru_namalengkap']); ?>">
                        <?php echo htmlspecialchars($g['guru_namalengkap']); ?>
                    </h5>
                    <p class="text-primary fw-medium mb-1"><i class="bi bi-book me-1"></i> <?php echo htmlspecialchars($g['mapel']); ?></p>
                    
                    <div class="mt-4">
                        <?php if ($g['sudah_dievaluasi']): ?>
                            <button class="btn btn-secondary w-100 rounded-pill" disabled>
                                <i class="bi bi-check2-circle me-1"></i> Sudah Dievaluasi
                            </button>
                        <?php else: ?>
                            <a href="<?php echo site_url('evaluasi/form/'.$g['guru_id']); ?>" class="btn btn-primary w-100 rounded-pill">
                                <i class="bi bi-pencil-square me-1"></i> Beri Ulasan
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>

        <?php if (empty($guru_list)): ?>
        <div class="col-12">
            <div class="alert alert-info border-0 rounded-4 p-4 text-center">
                <i class="bi bi-info-circle text-primary fs-1 mb-2 d-block"></i>
                Belum ada jadwal guru untuk kelas Anda.
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
