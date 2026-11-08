<div class="web-hero-sub py-5" style="background: linear-gradient(135deg, #001744 0%, #002b80 100%);">
    <div class="container-xl">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2 small">
                <li class="breadcrumb-item"><a href="<?= base_url('web') ?>" class="text-white text-opacity-75 text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item active text-warning" aria-current="page">Pengumuman</li>
            </ol>
        </nav>
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-circle bg-warning bg-opacity-20 d-flex align-items-center justify-content-center text-warning" style="width: 54px; height: 54px; font-size: 1.6rem;">
                <i class="bi bi-megaphone-fill"></i>
            </div>
            <div>
                <h1 class="text-white fw-bold display-6 mb-1">Pengumuman Resmi Sekolah</h1>
                <p class="text-light opacity-75 mb-0">Informasi resmi, surat edaran, dan instruksi penting civitas akademika SMAN 4 Tasikmalaya.</p>
            </div>
        </div>
    </div>
</div>

<div class="container-xl py-5">
    <!-- Filter & Search Bar -->
    <div class="web-card p-3 p-md-4 mb-4">
        <form method="GET" action="<?= base_url('web/pengumuman') ?>" class="row g-3 align-items-center">
            <!-- Filter Kategori / Tipe -->
            <div class="col-lg-7 col-md-12">
                <div class="d-flex flex-wrap gap-2">
                    <?php 
                    $categories = [
                        'semua' => ['label' => 'Semua Pengumuman', 'icon' => 'bi-grid-fill'],
                        'akademik' => ['label' => 'Akademik & Ujian', 'icon' => 'bi-book-half'],
                        'kesiswa' => ['label' => 'Kesiswaan', 'icon' => 'bi-people-fill'],
                        'keagamaan' => ['label' => 'Keagamaan / PPP', 'icon' => 'bi-moon-stars-fill'],
                        'sistem' => ['label' => 'Sistem & Operasional', 'icon' => 'bi-gear-fill']
                    ];
                    foreach ($categories as $key => $cat): 
                        $isSelected = ($active_tipe == $key) || (empty($active_tipe) && $key == 'semua');
                    ?>
                        <a href="<?= base_url('web/pengumuman?tipe=' . $key . (!empty($keyword) ? '&q=' . urlencode($keyword) : '')) ?>" 
                           class="btn btn-sm rounded-pill px-3 fw-bold <?= $isSelected ? 'btn-primary shadow-sm' : 'btn-outline-secondary' ?>">
                            <i class="bi <?= $cat['icon'] ?> me-1"></i> <?= $cat['label'] ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Search Field -->
            <div class="col-lg-5 col-md-12">
                <div class="input-group">
                    <?php if (!empty($active_tipe) && $active_tipe !== 'semua'): ?>
                        <input type="hidden" name="tipe" value="<?= htmlspecialchars($active_tipe) ?>">
                    <?php endif; ?>
                    <input type="text" name="q" class="form-control rounded-start-pill ps-3 shadow-none border-secondary border-opacity-25" 
                           placeholder="Cari judul atau isi pengumuman..." value="<?= htmlspecialchars($keyword ?? '') ?>">
                    <button class="btn btn-primary rounded-end-pill px-4 fw-bold" type="submit">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                    <?php if (!empty($keyword) || (!empty($active_tipe) && $active_tipe !== 'semua')): ?>
                        <a href="<?= base_url('web/pengumuman') ?>" class="btn btn-outline-danger rounded-pill ms-2" title="Reset Filter">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </form>
    </div>

    <!-- Announcements List -->
    <?php if (!empty($pengumuman_list)): ?>
        <div class="row g-4">
            <?php foreach ($pengumuman_list as $p): 
                $badge_class = 'bg-primary';
                $badge_label = 'Akademik';
                if ($p->tipe == 'kesiswa') {
                    $badge_class = 'bg-success';
                    $badge_label = 'Kesiswaan';
                } elseif ($p->tipe == 'keagamaan') {
                    $badge_class = 'bg-info text-dark';
                    $badge_label = 'Keagamaan / PPP';
                } elseif ($p->tipe == 'sistem') {
                    $badge_class = 'bg-warning text-dark';
                    $badge_label = 'Sistem & Layanan';
                }

                // Bersihkan teks untuk ringkasan
                $clean_text = strip_tags(html_entity_decode($p->isi, ENT_QUOTES, 'UTF-8'));
                $clean_text = preg_replace('/\s+/', ' ', trim($clean_text));
            ?>
                <div class="col-lg-6">
                    <div class="web-card p-4 h-100 d-flex flex-column transition-hover" style="border-left: 4px solid var(--primary);">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge <?= $badge_class ?> rounded-pill px-3 py-1 fw-bold" style="font-size: 0.75rem;">
                                <?= $badge_label ?>
                            </span>
                            <span class="text-muted small" style="font-size: 0.75rem;">
                                <i class="bi bi-calendar3 me-1 text-primary"></i> <?= date('d M Y, H:i', strtotime($p->created_at)) ?> WIB
                            </span>
                        </div>

                        <h4 class="fw-bold mb-2">
                            <a href="<?= base_url('web/pengumuman_detail/' . $p->id) ?>" class="text-decoration-none text-dark hover-primary" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.35;">
                                <?= htmlspecialchars($p->judul) ?>
                            </a>
                        </h4>

                        <p class="text-secondary small mb-3 flex-grow-1" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.6;">
                            <?= htmlspecialchars(character_limiter($clean_text, 180)) ?>
                        </p>

                        <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-auto">
                            <small class="text-muted" style="font-size: 0.75rem;">
                                <i class="bi bi-person-fill text-warning me-1"></i> <?= !empty($p->created_by) ? htmlspecialchars($p->created_by) : 'Pusat Informasi SASTI' ?>
                            </small>
                            <a href="<?= base_url('web/pengumuman_detail/' . $p->id) ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold">
                                Baca Detail <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="web-card p-5 text-center my-4">
            <div class="mb-3 text-muted">
                <i class="bi bi-inbox fs-1"></i>
            </div>
            <h4 class="fw-bold text-dark mb-2">Belum Ada Pengumuman</h4>
            <p class="text-muted small mb-3">Tidak ditemukan pengumuman aktif untuk kategori atau kata kunci yang Anda cari.</p>
            <a href="<?= base_url('web/pengumuman') ?>" class="btn btn-primary rounded-pill px-4 fw-bold">
                Tampilkan Semua Pengumuman
            </a>
        </div>
    <?php endif; ?>
</div>
