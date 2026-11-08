<div class="py-4 bg-light border-bottom">
    <div class="container-xl">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="<?= base_url('web') ?>" class="text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page">Prestasi Siswa</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-primary mb-0">Galeri Prestasi SMAN 4 Tasikmalaya</h2>
    </div>
</div>

<div class="py-5">
    <div class="container-xl">
        <div class="row g-4">
            <?php foreach ($prestasi_list as $p): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="web-card h-100 p-4 border-top border-4 border-warning">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-warning text-dark fw-bold" style="font-size: 0.72rem;"><?= htmlspecialchars($p->tingkat) ?></span>
                            <span class="badge bg-light text-muted border" style="font-size: 0.72rem;">Tahun <?= htmlspecialchars($p->tahun) ?></span>
                        </div>
                        <h5 class="fw-bold text-primary mb-2" style="line-height: 1.35;"><?= htmlspecialchars($p->judul_prestasi) ?></h5>
                        <div class="p-2 bg-light rounded-3 mb-3 small">
                            <i class="bi bi-person-fill text-warning me-1"></i> Peraih: <strong><?= htmlspecialchars($p->peraih) ?></strong>
                        </div>
                        <?php if (!empty($p->deskripsi)): ?>
                            <p class="text-muted small mb-0"><?= htmlspecialchars($p->deskripsi) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
