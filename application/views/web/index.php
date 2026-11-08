<style>
/* ========================================================
   HERO BANNER RESPONSIVE SYSTEM (ZERO CLS)
   ======================================================== */
.web-hero {
    background-color: #001744;
    overflow: hidden;
    position: relative;
    width: 100%;
}

#heroCarousel {
    width: 100%;
}

#heroCarousel .carousel-inner {
    width: 100%;
}

#heroCarousel .carousel-item {
    background-color: #001744;
    position: relative;
    overflow: hidden;
    text-align: center;
    aspect-ratio: 1024 / 342;
}

#heroCarousel .hero-banner-img {
    width: 100%;
    height: 100%;
    aspect-ratio: 1024 / 342;
    display: block;
    margin: 0 auto;
    object-fit: cover;
    object-position: center;
}

/* Desktop (>= 992px) */
@media (min-width: 992px) {
    #heroCarousel .carousel-item {
        max-height: 480px;
    }
    #heroCarousel .hero-banner-img {
        max-height: 480px;
        object-fit: cover;
        object-position: center;
    }
    .hero-stats-section {
        margin-top: -35px;
    }
}

/* Tablet (768px - 991.98px) */
@media (min-width: 768px) and (max-width: 991.98px) {
    #heroCarousel .carousel-item {
        max-height: 380px;
    }
    #heroCarousel .hero-banner-img {
        max-height: 380px;
        object-fit: contain;
    }
    .hero-stats-section {
        margin-top: -15px;
    }
}

/* Mobile (< 768px): TAMPILAN PENUH TANPA TERPOTONG */
@media (max-width: 767.98px) {
    #heroCarousel .carousel-item {
        aspect-ratio: 1024 / 342;
        height: auto;
        background-color: #001744;
    }
    #heroCarousel .hero-banner-img {
        width: 100% !important;
        height: auto !important;
        aspect-ratio: 1024 / 342;
        object-fit: contain !important;
    }
    /* Controls tombol geser lebih compact */
    #heroCarousel .carousel-control-prev,
    #heroCarousel .carousel-control-next {
        width: 32px;
        opacity: 0.6;
    }
    #heroCarousel .carousel-control-prev:hover,
    #heroCarousel .carousel-control-next:hover {
        opacity: 0.95;
    }
    #heroCarousel .carousel-control-prev-icon,
    #heroCarousel .carousel-control-next-icon {
        width: 24px !important;
        height: 24px !important;
        padding: 5px !important;
        background-size: 50% 50%;
    }
    /* Indicators slim di bawah */
    #heroCarousel .carousel-indicators {
        margin-bottom: 2px;
    }
    #heroCarousel .carousel-indicators [data-bs-target] {
        width: 14px;
        height: 3px;
        border-radius: 2px;
        margin: 0 2px;
    }
    /* Jarak kartu statistik agar tidak menutupi tulisan banner bawah */
    .hero-stats-section {
        margin-top: 14px !important;
    }
}
</style>

<!-- HERO BANNER CAROUSEL -->
<section class="web-hero position-relative">
    <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">
        <div class="carousel-indicators">
            <?php foreach ($banners as $idx => $b): ?>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="<?= $idx ?>" class="<?= $idx === 0 ? 'active' : '' ?>" aria-current="<?= $idx === 0 ? 'true' : 'false' ?>" aria-label="Slide <?= $idx + 1 ?>"></button>
            <?php endforeach; ?>
        </div>
        <div class="carousel-inner">
            <?php foreach ($banners as $idx => $b): ?>
                <?php
                $banner_src = $b->gambar;
                $jpg_candidate = preg_replace('/\.(png)$/i', '.jpg', $banner_src);
                if (file_exists(FCPATH . $jpg_candidate)) {
                    $banner_src = $jpg_candidate;
                }
                ?>
                <div class="carousel-item <?= $idx === 0 ? 'active' : '' ?>">
                    <img src="<?= base_url($banner_src) ?>" 
                         class="hero-banner-img" 
                         alt="<?= htmlspecialchars(!empty($b->judul) ? $b->judul : 'Banner SMAN 4 Tasikmalaya') ?>"
                         width="1024"
                         height="342"
                         <?= $idx === 0 ? 'fetchpriority="high" decoding="async"' : 'loading="lazy" decoding="async"' ?>>
                    <?php if (!empty($b->judul) && trim($b->judul) !== ''): ?>
                    <div class="carousel-caption d-none d-md-block text-start p-4 rounded-4" style="background: rgba(0, 23, 68, 0.75); backdrop-filter: blur(8px); max-width: 650px; bottom: 40px; left: 8%; border-left: 5px solid var(--accent);">
                        <span class="badge bg-warning text-dark fw-bold mb-2 text-uppercase" style="letter-spacing: 1px;">PATAS BERSINAR</span>
                        <h2 class="text-white fw-bold display-6 mb-2"><?= htmlspecialchars($b->judul) ?></h2>
                        <?php if (!empty($b->subjudul)): ?>
                            <p class="text-light opacity-90 fs-6 mb-3"><?= htmlspecialchars($b->subjudul) ?></p>
                        <?php endif; ?>
                        <div class="d-flex gap-2 flex-wrap">
                            <a href="<?= base_url('web/profil/sejarah') ?>" class="btn btn-warning fw-bold px-4 rounded-pill text-dark shadow-sm">
                                <i class="bi bi-info-circle me-1"></i> Profil Sekolah
                            </a>
                            <a href="https://siaga.sman4-tsm.sch.id" target="_blank" class="btn btn-outline-light fw-bold px-4 rounded-pill">
                                <i class="bi bi-grid-fill me-1 text-warning"></i> Akses SASTI
                            </a>
                            <a href="<?= base_url('downloads/sasti-v1.2.apk') ?>" download="sasti-v1.2.apk" class="btn btn-success fw-bold px-4 rounded-pill shadow-sm text-white">
                                <i class="bi bi-android2 me-1"></i> Download APK
                            </a>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon rounded-circle bg-dark bg-opacity-50" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon rounded-circle bg-dark bg-opacity-50" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</section>

<!-- STATS FLOATING BAR -->
<section class="position-relative hero-stats-section" style="z-index: 10;">
    <div class="container-xl">
        <div class="row g-3">
            <div class="col-md-3 col-6">
                <div class="web-card p-3 p-md-4 text-center border-bottom border-4 border-primary">
                    <div class="fs-2 fw-bold text-primary mb-1"><?= number_format($stats['total_siswa']) ?>+</div>
                    <div class="text-muted small fw-semibold text-uppercase">Peserta Didik Aktif</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="web-card p-3 p-md-4 text-center border-bottom border-4 border-warning">
                    <div class="fs-2 fw-bold text-warning mb-1"><?= $stats['total_guru'] ?></div>
                    <div class="text-muted small fw-semibold text-uppercase">Guru & Tenaga Kependidikan</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="web-card p-3 p-md-4 text-center border-bottom border-4 border-info">
                    <div class="fs-2 fw-bold text-info mb-1"><?= $stats['total_rombel'] ?></div>
                    <div class="text-muted small fw-semibold text-uppercase">Rombongan Belajar</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="web-card p-3 p-md-4 text-center border-bottom border-4 border-success">
                    <div class="fs-2 fw-bold text-success mb-1"><?= $stats['total_ekskul'] ?>+</div>
                    <div class="text-muted small fw-semibold text-uppercase">Ekstrakurikuler & Organisasi</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 1: SAMBUTAN KEPSEK & AGENDA/PENGUMUMAN -->
<section class="py-5 mt-2">
    <div class="container-xl">
        <div class="row g-4 align-items-stretch">
            <!-- Left Col: Sambutan Kepsek -->
            <div class="col-lg-7">
                <div class="web-card p-4 p-md-5 h-100 position-relative" style="background: linear-gradient(135deg, #ffffff 0%, #f0f7ff 100%);">
                    <span class="section-tag"><i class="bi bi-chat-quote-fill me-1"></i> Editorial Pimpinan</span>
                    <h3 class="fw-bold text-primary mb-4">Sambutan Kepala Sekolah</h3>
                    
                    <div class="row g-4 align-items-center mb-4">
                        <div class="col-sm-4 text-center">
                            <div class="position-relative d-inline-block">
                                <img src="<?= base_url(!empty($profil->foto_kepsek) ? $profil->foto_kepsek : 'assets/web/kepsek.png') ?>" alt="Kepala Sekolah" class="img-fluid rounded-4 shadow-sm" width="220" height="220" loading="lazy" decoding="async" style="max-height: 220px; object-fit: cover; border: 3px solid #ffffff;">
                                <span class="badge bg-warning text-dark position-absolute bottom-0 start-50 translate-middle-x mb-2 fw-bold px-3 py-1 shadow-sm" style="font-size: 0.72rem;">Kepala Sekolah</span>
                            </div>
                        </div>
                        <div class="col-sm-8">
                            <h5 class="fw-bold text-dark mb-1"><?= !empty($profil->nama_kepsek) ? htmlspecialchars($profil->nama_kepsek) : 'Dra. Hj. Wiwin Widaniawati, M.Pd' ?></h5>
                            <div class="text-muted small mb-3">NIP. <?= !empty($profil->nip_kepsek) ? htmlspecialchars($profil->nip_kepsek) : '19691030 199303 2 004' ?></div>
                            <div class="text-secondary small fst-italic lh-lg">
                                &ldquo;<?= character_limiter(strip_tags(!empty($profil->sambutan_kepsek) ? $profil->sambutan_kepsek : 'Selamat Datang di Website Resmi SMA Negeri 4 Tasikmalaya. Melalui integrasi teknologi dan penguatan karakter, mari kita wujudkan Generasi Patas yang Teratas dan Berkualitas.'), 260) ?>&rdquo;
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                        <span class="small text-muted"><i class="bi bi-shield-check text-success me-1"></i> SMAN 4 Tasikmalaya</span>
                        <a href="<?= base_url('web/profil/sambutan') ?>" class="btn btn-sm btn-primary rounded-pill px-4 fw-bold">
                            Baca Selengkapnya <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Right Col: Agenda & Pengumuman -->
            <div class="col-lg-5">
                <div class="d-flex flex-column gap-4 h-100">
                    <!-- Agenda Box -->
                    <div class="web-card p-4 flex-fill">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fw-bold mb-0 text-primary"><i class="bi bi-calendar-event text-warning me-2"></i> Agenda Mendatang</h5>
                            <a href="<?= base_url('web/agenda') ?>" class="small text-decoration-none fw-semibold">Lihat Semua <i class="bi bi-chevron-right"></i></a>
                        </div>
                        <?php if (!empty($agendas)): ?>
                            <div class="d-flex flex-column gap-3">
                                <?php foreach ($agendas as $ag): ?>
                                    <div class="d-flex align-items-start gap-3 p-2 rounded-3 bg-light">
                                        <div class="text-center rounded-3 bg-primary text-white p-2" style="min-width: 50px;">
                                            <div class="fw-bold fs-5 lh-1"><?= date('d', strtotime($ag->tanggal_mulai)) ?></div>
                                            <small style="font-size: 0.65rem; text-transform: uppercase;"><?= date('M', strtotime($ag->tanggal_mulai)) ?></small>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="fw-bold mb-1 small text-dark"><?= htmlspecialchars($ag->judul) ?></h6>
                                            <div class="text-muted" style="font-size: 0.72rem;">
                                                <i class="bi bi-clock me-1 text-warning"></i> <?= htmlspecialchars($ag->waktu ?: '07.30 WIB') ?>
                                                &bull; <i class="bi bi-geo-alt me-1 text-danger"></i> <?= htmlspecialchars($ag->lokasi ?: 'Kampus SMAN 4') ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="p-3 text-center text-muted small bg-light rounded-3">Tidak ada agenda dalam waktu dekat.</div>
                        <?php endif; ?>
                    </div>

                    <!-- Pengumuman Box -->
                    <div class="web-card p-4 flex-fill">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fw-bold mb-0 text-primary"><i class="bi bi-megaphone-fill text-danger me-2"></i> Pengumuman</h5>
                            <a href="<?= base_url('web/pengumuman') ?>" class="badge bg-danger bg-opacity-10 text-danger rounded-pill fw-bold text-decoration-none px-2 py-1">
                                Lihat Semua <i class="bi bi-chevron-right"></i>
                            </a>
                        </div>
                        <?php if (!empty($pengumuman)): ?>
                            <div class="d-flex flex-column gap-2">
                                <?php foreach ($pengumuman as $p): ?>
                                    <div class="border-bottom pb-2">
                                        <a href="<?= base_url('web/pengumuman_detail/' . $p->id) ?>" class="text-decoration-none text-dark fw-semibold small hover-primary d-block mb-1">
                                            <i class="bi bi-file-earmark-text text-primary me-1"></i> <?= htmlspecialchars($p->judul) ?>
                                        </a>
                                        <small class="text-muted" style="font-size: 0.68rem;"><i class="bi bi-calendar3 me-1"></i> <?= date('d M Y', strtotime($p->created_at)) ?></small>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="p-3 text-center text-muted small bg-light rounded-3">Belum ada pengumuman publik.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 2: WARTA & BERITA TERBARU -->
<section class="py-5 bg-white border-top border-bottom">
    <div class="container-xl">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span class="section-tag"><i class="bi bi-newspaper me-1"></i> Kabar Patas</span>
                <h2 class="section-title">Warta & Berita Terbaru</h2>
                <p class="section-subtitle mb-0">Informasi dan dokumentasi kegiatan pembelajaran, prestasi, dan pembiasaan positif di SMAN 4 Tasikmalaya.</p>
            </div>
            <a href="<?= base_url('web/berita') ?>" class="btn btn-outline-primary rounded-pill px-4 fw-bold d-none d-md-inline-block">
                Semua Berita <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            <?php foreach ($berita_terbaru as $b): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="web-card h-100 d-flex flex-column">
                        <div class="position-relative overflow-hidden" style="height: 210px;">
                            <img src="<?= base_url(!empty($b->gambar) ? $b->gambar : 'assets/web/berita1.jpg') ?>" alt="<?= htmlspecialchars($b->judul) ?>" class="w-100 h-100" width="380" height="210" loading="lazy" decoding="async" style="object-fit: cover; transition: transform 0.4s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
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
                            <p class="text-muted small flex-grow-1 mb-3" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; font-size: 0.84rem;">
                                <?= htmlspecialchars(!empty($b->ringkasan) ? $b->ringkasan : strip_tags($b->isi)) ?>
                            </p>
                            <div class="pt-2 border-top d-flex justify-content-between align-items-center">
                                <a href="<?= base_url('web/berita_detail/' . $b->slug) ?>" class="text-primary text-decoration-none fw-bold small">
                                    Baca Lengkap <i class="bi bi-arrow-right"></i>
                                </a>
                                <span class="text-muted small" style="font-size: 0.7rem;"><i class="bi bi-eye me-1"></i> <?= $b->dibaca ?> pembaca</span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-4 d-md-none">
            <a href="<?= base_url('web/berita') ?>" class="btn btn-outline-primary rounded-pill px-4 fw-bold">
                Semua Berita <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</section>

<!-- SECTION 3: DIREKTORI GURU & GTK -->
<section class="py-5" style="background: linear-gradient(180deg, #f8fafc 0%, #edf2f7 100%);">
    <div class="container-xl">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span class="section-tag"><i class="bi bi-people-fill me-1"></i> Pendidik Unggul</span>
                <h2 class="section-title">Guru & Tenaga Kependidikan</h2>
                <p class="section-subtitle mb-0">Tenaga pendidik profesional dan berdedikasi tinggi membimbing siswa-siswi SMAN 4 Tasikmalaya.</p>
            </div>
            <a href="<?= base_url('web/guru') ?>" class="btn btn-primary rounded-pill px-4 fw-bold d-none d-md-inline-block">
                Lihat Semua Guru (<?= $stats['total_guru'] ?>) <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <!-- Guru Horizontal Carousel / Grid -->
        <div class="row g-3 row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-6">
            <?php foreach (array_slice($guru_list, 0, 12) as $g): ?>
                <div class="col">
                    <div class="web-card text-center p-3 h-100">
                        <div class="mb-2 position-relative d-inline-block mx-auto" style="width: 90px; height: 90px;">
                            <?php 
                            $foto_src = !empty($g->foto) ? 'https://siaga.sman4-tsm.sch.id/assets/foto_guru/' . $g->foto : '';
                            ?>
                            <?php if (!empty($foto_src)): ?>
                                <img src="<?= $foto_src ?>" alt="<?= htmlspecialchars($g->guru_namalengkap) ?>" class="rounded-circle shadow-sm w-100 h-100" width="90" height="90" loading="lazy" decoding="async" style="object-fit: cover; border: 2px solid var(--accent);" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <div class="rounded-circle bg-primary text-white align-items-center justify-content-center fw-bold fs-4 w-100 h-100 shadow-sm border border-2 border-warning" style="display: none;">
                                    <?= strtoupper(substr($g->guru_namalengkap, 0, 1)) ?>
                                </div>
                            <?php else: ?>
                                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold fs-4 w-100 h-100 shadow-sm border border-2 border-warning">
                                    <?= strtoupper(substr($g->guru_namalengkap, 0, 1)) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <h6 class="fw-bold mb-1 small text-dark" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; font-size: 0.8rem; line-height: 1.25;">
                            <?= htmlspecialchars($g->guru_namalengkap) ?>
                        </h6>
                        <span class="badge bg-primary bg-opacity-10 text-primary small" style="font-size: 0.68rem;">
                            <?= htmlspecialchars(!empty($g->guru_mapel) ? $g->guru_mapel : 'Guru Mata Pelajaran') ?>
                        </span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- SECTION 4: PRESTASI SEKOLAH -->
<section class="py-5 bg-white border-top">
    <div class="container-xl">
        <div class="row g-4 align-items-center">
            <div class="col-lg-4">
                <span class="section-tag"><i class="bi bi-award-fill me-1"></i> Jejak Kejuaraan</span>
                <h2 class="section-title">Prestasi Siswa SMAN 4</h2>
                <p class="section-subtitle mb-4">Membanggakan almamater di tingkat Kota, Priangan Timur, Jawa Barat hingga Tingkat Nasional.</p>
                <a href="<?= base_url('web/prestasi') ?>" class="btn btn-warning rounded-pill px-4 py-2 fw-bold text-dark shadow-sm">
                    Lihat Galeri Prestasi <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="col-lg-8">
                <div class="row g-3">
                    <?php foreach ($prestasi as $pr): ?>
                        <div class="col-md-4 col-sm-6">
                            <div class="web-card p-3 h-100 border-start border-4 border-warning">
                                <span class="badge bg-warning text-dark fw-bold mb-2" style="font-size: 0.68rem;"><?= htmlspecialchars($pr->tingkat) ?> &bull; <?= $pr->tahun ?></span>
                                <h6 class="fw-bold text-primary mb-1" style="font-size: 0.88rem; line-height: 1.3;"><?= htmlspecialchars($pr->judul_prestasi) ?></h6>
                                <div class="text-muted small" style="font-size: 0.75rem;"><i class="bi bi-person-fill text-warning me-1"></i> <?= htmlspecialchars($pr->peraih) ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 5: FASILITAS & SARANA PRASARANA -->
<section class="py-5" style="background: #f1f5f9;">
    <div class="container-xl">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span class="section-tag"><i class="bi bi-buildings-fill me-1"></i> Sarana Belajar</span>
                <h2 class="section-title">Fasilitas Kampus SMAN 4</h2>
                <p class="section-subtitle mb-0">Didukung sarana prasarana yang memadai dan modern untuk menunjang kegiatan akademik dan non-akademik.</p>
            </div>
            <a href="<?= base_url('web/fasilitas') ?>" class="btn btn-outline-primary rounded-pill px-4 fw-bold d-none d-md-inline-block">
                Semua Fasilitas <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            <?php foreach ($fasilitas as $f): ?>
                <div class="col-lg-3 col-md-6 col-6">
                    <div class="web-card h-100">
                        <img src="<?= base_url($f->gambar) ?>" alt="<?= htmlspecialchars($f->nama_fasilitas) ?>" class="w-100" width="280" height="160" loading="lazy" decoding="async" style="height: 160px; object-fit: cover;">
                        <div class="p-3">
                            <h6 class="fw-bold text-dark mb-1 small"><?= htmlspecialchars($f->nama_fasilitas) ?></h6>
                            <p class="text-muted mb-0" style="font-size: 0.75rem;"><?= htmlspecialchars($f->kategori) ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- SECTION: GALERI AKSI SISWA REAL-TIME -->
<?php if (!empty($galeri_aksi_terbaru)): ?>
<section class="py-5" style="background: linear-gradient(180deg, #ffffff 0%, #f0fdf4 100%);">
    <div class="container-xl">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span class="section-tag" style="background: rgba(16, 185, 129, 0.1); color: #059669;">
                    <i class="bi bi-stars me-1 text-warning"></i> Dokumentasi Aksi Nyata
                </span>
                <h2 class="section-title">Galeri Aksi Siswa SMAN 4</h2>
                <p class="section-subtitle mb-0">Potret pembiasaan positif, kepedulian lingkungan (Aksi Ekologi), dan kedermawanan sosial (Infak Poe Ibu) siswa secara real-time.</p>
            </div>
            <a href="<?= base_url('galeri-aksi') ?>" class="btn btn-outline-success rounded-pill px-4 fw-bold d-none d-md-inline-block">
                Jelajahi Semua Aksi <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-2 g-md-3">
            <?php foreach (array_slice($galeri_aksi_terbaru, 0, 8) as $item): ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <a href="<?= base_url('galeri-aksi') ?>" class="text-decoration-none d-block">
                        <div class="position-relative overflow-hidden rounded-4 shadow-sm" style="aspect-ratio: 1/1; background-color: #e2e8f0;">
                            <img src="<?= $item['url'] ?>" alt="<?= htmlspecialchars($item['nama']) ?>" class="w-100 h-100" width="280" height="280" loading="lazy" decoding="async" style="object-fit: cover; transition: transform 0.4s ease;" onerror="if(this.src!=='<?= $item['fallback_url'] ?>'){this.src='<?= $item['fallback_url'] ?>';}">
                            <div class="position-absolute d-flex flex-column justify-content-between p-2 p-md-3" style="background: linear-gradient(180deg, rgba(0,0,0,0.15) 0%, rgba(0,0,0,0.85) 100%); top: 0; bottom: 0; left: 0; right: 0;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="badge bg-<?= $item['badge_color'] ?> rounded-pill px-2 py-1" style="font-size: 0.65rem;">
                                        <i class="bi <?= $item['badge_icon'] ?> me-1"></i><?= $item['label_tipe'] ?>
                                    </span>
                                    <span class="badge bg-dark bg-opacity-60 text-white rounded-pill px-2 py-1" style="font-size: 0.6rem;">
                                        <?= $item['tanggal_formatted'] ?>
                                    </span>
                                </div>
                                <div class="text-truncate text-white">
                                    <div class="fw-bold small text-truncate text-white" style="font-size: 0.82rem; text-shadow: 0 1px 2px rgba(0,0,0,0.8);"><?= htmlspecialchars($item['nama']) ?></div>
                                    <small class="text-white-50 text-truncate d-block" style="font-size: 0.7rem;"><?= htmlspecialchars($item['rombel']) ?></small>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-4 d-md-none">
            <a href="<?= base_url('galeri-aksi') ?>" class="btn btn-outline-success rounded-pill px-4 fw-bold">
                Jelajahi Semua Aksi Siswa <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- SECTION 6: VIDEO YOUTUBE KEGIATAN (HIGH-PERFORMANCE FACADE) -->
<section class="py-5 bg-white border-top">
    <div class="container-xl">
        <div class="section-header text-center mx-auto" style="max-width: 650px;">
            <span class="section-tag"><i class="bi bi-play-circle-fill me-1"></i> Video Profil</span>
            <h2 class="section-title">Dokumentasi Video SMAN 4</h2>
            <p class="section-subtitle mx-auto">Kilas rekaman upacara, panen karya projek P5, dan ekspresi kreasi santri berkarakter.</p>
        </div>

        <div class="row g-4 justify-content-center">
            <?php foreach ($videos as $v): ?>
                <div class="col-lg-6 col-md-6">
                    <div class="web-card overflow-hidden">
                        <div class="ratio ratio-16x9 position-relative bg-dark yt-facade-box" 
                             data-yt-id="<?= htmlspecialchars($v->youtube_id) ?>" 
                             data-yt-title="<?= htmlspecialchars($v->judul) ?>"
                             style="cursor: pointer;">
                            <img src="https://i.ytimg.com/vi/<?= htmlspecialchars($v->youtube_id) ?>/hqdefault.jpg" 
                                 alt="<?= htmlspecialchars($v->judul) ?>" 
                                 class="w-100 h-100" 
                                 width="640" height="360"
                                 loading="lazy" decoding="async"
                                 style="object-fit: cover; transition: transform 0.3s ease;">
                            <div class="position-absolute top-50 start-50 translate-middle" style="pointer-events: none;">
                                <div class="d-flex align-items-center justify-content-center rounded-4 shadow-lg" 
                                     style="width: 68px; height: 48px; background: rgba(239, 68, 68, 0.95); transition: transform 0.2s ease;">
                                    <i class="bi bi-play-fill text-white fs-1" style="margin-left: 4px;"></i>
                                </div>
                            </div>
                        </div>
                        <div class="p-3 bg-light">
                            <h6 class="fw-bold mb-0 text-dark small"><i class="bi bi-youtube text-danger me-2"></i> <?= htmlspecialchars($v->judul) ?></h6>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.yt-facade-box').forEach(function(box) {
        box.addEventListener('click', function() {
            var ytId = this.getAttribute('data-yt-id');
            var ytTitle = this.getAttribute('data-yt-title') || 'Video SMAN 4';
            this.innerHTML = '<iframe src="https://www.youtube.com/embed/' + encodeURIComponent(ytId) + '?autoplay=1" title="' + ytTitle.replace(/"/g, '&quot;') + '" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen class="w-100 h-100" style="border:0;"></iframe>';
        });
    });
});
</script>

<!-- SECTION 7: SASTI / SIAGA BANNER CALL TO ACTION -->
<section class="py-5 text-white position-relative" style="background: linear-gradient(135deg, #001744 0%, #002b80 100%); border-top: 4px solid var(--accent);">
    <div class="container-xl text-center py-4">
        <span class="badge bg-warning text-dark px-3 py-1 rounded-pill fw-bold text-uppercase mb-3" style="letter-spacing: 1px;">Sistem Informasi Terpadu</span>
        <h2 class="display-6 fw-bold text-white mb-3">Portal Digital SASTI SMAN 4 Tasikmalaya</h2>
        <p class="lead opacity-90 mx-auto mb-4" style="max-width: 720px; font-size: 1.05rem;">
            Akses presensi siswa, jurnal pembiasaan positif pagi (PPP), keputrian, nilai akademik, monitoring sarpras, hingga laporan kesiswaan dalam satu genggaman.
        </p>
        <div class="d-inline-flex gap-3 flex-wrap justify-content-center">
            <a href="<?= base_url('auth') ?>" class="btn btn-warning btn-lg rounded-pill px-5 fw-bold text-dark shadow">
                <i class="bi bi-box-arrow-in-right me-2"></i> Masuk ke SASTI PATAS
            </a>
            <a href="<?= base_url('downloads/sasti-v1.2.apk') ?>" download="sasti-v1.2.apk" class="btn btn-success btn-lg rounded-pill px-4 fw-bold text-white shadow">
                <i class="bi bi-android2 me-2"></i> Download APK v1.2
            </a>
            <a href="https://wa.me/6285129697470" target="_blank" class="btn btn-outline-light btn-lg rounded-pill px-4 fw-bold">
                <i class="bi bi-whatsapp me-2 text-success"></i> Layanan Bantuan
            </a>
        </div>
    </div>
</section>
