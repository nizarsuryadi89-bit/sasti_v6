<div class="py-4 bg-light border-bottom">
    <div class="container-xl">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="<?= base_url('web') ?>" class="text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page">Warta & Berita</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-primary mb-0">Warta & Berita SMAN 4 Tasikmalaya</h2>
    </div>
</div>

<div class="py-5">
    <div class="container-xl">
        <!-- Search & Filter Bar -->
        <div class="web-card p-3 p-md-4 mb-4">
            <form action="<?= base_url('web/berita') ?>" method="GET" class="row g-3 align-items-center">
                <div class="col-md-7">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="q" class="form-control border-start-0 shadow-none" placeholder="Cari judul berita, artikel, atau kegiatan..." value="<?= htmlspecialchars(!empty($search_keyword) ? $search_keyword : '') ?>">
                        <button class="btn btn-primary fw-bold px-4" type="submit">Cari</button>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="d-flex gap-2 overflow-x-auto pb-1">
                        <?php 
                        $cats = ['Semua', 'Berita Utama', 'Kesiswaan', 'Akademik', 'P5', 'Pojok Religi'];
                        foreach ($cats as $c): 
                        ?>
                            <a href="<?= base_url('web/berita?kategori=' . urlencode($c)) ?>" class="btn btn-sm rounded-pill text-nowrap <?= ($selected_kategori == $c) ? 'btn-primary' : 'btn-outline-secondary' ?>">
                                <?= $c ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </form>
        </div>

        <!-- News Grid -->
        <?php if (!empty($berita_list)): ?>
            <div class="row g-4">
                <?php foreach ($berita_list as $b): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="web-card h-100 d-flex flex-column">
                            <div class="position-relative overflow-hidden" style="height: 220px;">
                                <img src="<?= base_url(!empty($b->gambar) ? $b->gambar : 'assets/web/berita1.jpg') ?>" alt="<?= htmlspecialchars($b->judul) ?>" class="w-100 h-100" style="object-fit: cover;">
                                <span class="badge bg-primary position-absolute top-0 start-0 m-3 fw-bold" style="font-size: 0.72rem;"><?= htmlspecialchars($b->kategori) ?></span>
                            </div>
                            <div class="p-4 d-flex flex-column flex-grow-1">
                                <div class="text-muted small mb-2 d-flex align-items-center gap-2" style="font-size: 0.75rem;">
                                    <span><i class="bi bi-calendar-event me-1"></i> <?= date('d M Y', strtotime($b->tanggal)) ?></span>
                                    <span>&bull;</span>
                                    <span><i class="bi bi-person me-1"></i> <?= htmlspecialchars($b->penulis) ?></span>
                                </div>
                                <h5 class="fw-bold mb-2">
                                    <a href="<?= base_url('web/berita_detail/' . $b->slug) ?>" class="text-decoration-none text-dark hover-primary" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.35;">
                                        <?= htmlspecialchars($b->judul) ?>
                                    </a>
                                </h5>
                                <p class="text-muted small flex-grow-1 mb-3" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; font-size: 0.85rem;">
                                    <?= htmlspecialchars(!empty($b->ringkasan) ? $b->ringkasan : strip_tags($b->isi)) ?>
                                </p>
                                <div class="pt-2 border-top d-flex justify-content-between align-items-center">
                                    <a href="<?= base_url('web/berita_detail/' . $b->slug) ?>" class="text-primary text-decoration-none fw-bold small">
                                        Baca Lengkap <i class="bi bi-arrow-right"></i>
                                    </a>
                                    <span class="text-muted small" style="font-size: 0.7rem;"><i class="bi bi-eye me-1"></i> <?= $b->dibaca ?> hits</span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="web-card p-5 text-center my-4">
                <i class="bi bi-search fs-1 text-muted opacity-50 d-block mb-3"></i>
                <h5 class="fw-bold text-dark">Tidak ada berita yang sesuai</h5>
                <p class="text-muted small">Coba ubah kata kunci pencarian atau pilih kategori yang berbeda.</p>
                <a href="<?= base_url('web/berita') ?>" class="btn btn-primary rounded-pill px-4 btn-sm fw-bold">Kembali ke Semua Berita</a>
            </div>
        <?php endif; ?>
    </div>
</div>
