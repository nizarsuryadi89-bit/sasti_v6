<div class="py-4 bg-light border-bottom">
    <div class="container-xl">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="<?= base_url('web') ?>" class="text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page">Fasilitas Kampus</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-primary mb-0">Sarana & Prasarana SMAN 4 Tasikmalaya</h2>
    </div>
</div>

<div class="py-5">
    <div class="container-xl">
        <div class="row g-4">
            <?php foreach ($fasilitas_list as $f): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="web-card h-100 overflow-hidden">
                        <img src="<?= base_url($f->gambar) ?>" alt="<?= htmlspecialchars($f->nama_fasilitas) ?>" class="w-100" style="height: 230px; object-fit: cover;">
                        <div class="p-4">
                            <span class="badge bg-primary bg-opacity-10 text-primary fw-bold mb-2" style="font-size: 0.72rem;"><?= htmlspecialchars($f->kategori) ?></span>
                            <h5 class="fw-bold text-dark mb-2"><?= htmlspecialchars($f->nama_fasilitas) ?></h5>
                            <p class="text-muted small mb-0 lh-base"><?= htmlspecialchars($f->deskripsi) ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
