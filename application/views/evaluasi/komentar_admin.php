<div class="container mt-5 pt-5 mb-5">
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h2 class="fw-bold mb-1">Ulasan Tertulis Siswa</h2>
            <p class="text-muted">Melihat daftar komentar anonim yang masuk untuk guru ini.</p>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            <a href="<?php echo site_url('evaluasi'); ?>" class="btn btn-outline-secondary rounded-pill px-4">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Rekap
            </a>
        </div>
    </div>

    <div class="card shadow border-0 rounded-4 mb-4 bg-primary text-white">
        <div class="card-body p-4 d-flex align-items-center">
            <img src="<?php echo base_url('assets/foto_guru/' . (!empty($guru->foto) ? $guru->foto : 'default.png')); ?>" 
                 class="rounded-circle object-fit-cover border border-2 border-white me-4 bg-white" 
                 width="80" height="80" alt="Foto"
                 onerror="this.onerror=null; this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'%2394a3b8\'%3E%3Cpath d=\'M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z\'/%3E%3C/svg%3E';">
            <div>
                <h4 class="mb-1 fw-bold"><?php echo htmlspecialchars($guru->guru_namalengkap); ?></h4>
                <p class="mb-0 opacity-75"><i class="bi bi-person-badge me-2"></i>NIP: <?php echo htmlspecialchars($guru->guru_nip); ?></p>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <?php if (empty($komentar)): ?>
            <div class="col-12">
                <div class="alert alert-light border-0 rounded-4 p-5 text-center shadow-sm">
                    <i class="bi bi-chat-square-text text-muted fs-1 mb-3 d-block opacity-50"></i>
                    <h5 class="text-muted">Belum Ada Komentar</h5>
                    <p class="text-muted small mb-0">Belum ada siswa yang memberikan ulasan tertulis untuk guru ini pada semester aktif.</p>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($komentar as $k): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0 rounded-4">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge bg-light text-dark border">
                                    <i class="bi bi-person-fill text-muted me-1"></i> Siswa Anonim
                                </span>
                                <span class="text-muted small"><i class="bi bi-clock me-1"></i> <?php echo date('d M Y, H:i', strtotime($k['created_at'])); ?></span>
                            </div>
                            
                            <p class="mb-4 text-dark fst-italic">"<?php echo nl2br(htmlspecialchars($k['komentar'])); ?>"</p>
                            
                            <div class="border-top pt-3">
                                <div class="row text-center small text-muted">
                                    <div class="col-4 border-end" title="Kedisiplinan">
                                        <div class="fw-bold text-dark fs-6"><?php echo $k['aspek_1_skor']; ?></div>
                                        <i class="bi bi-1-circle"></i>
                                    </div>
                                    <div class="col-4 border-end" title="Profesionalisme">
                                        <div class="fw-bold text-dark fs-6"><?php echo $k['aspek_2_skor']; ?></div>
                                        <i class="bi bi-2-circle"></i>
                                    </div>
                                    <div class="col-4" title="Keadilan & Etika">
                                        <div class="fw-bold text-dark fs-6"><?php echo $k['aspek_3_skor']; ?></div>
                                        <i class="bi bi-3-circle"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
