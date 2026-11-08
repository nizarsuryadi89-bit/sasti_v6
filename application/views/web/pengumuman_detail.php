<div class="web-hero-sub py-4" style="background: linear-gradient(135deg, #001744 0%, #002b80 100%);">
    <div class="container-xl">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="<?= base_url('web') ?>" class="text-white text-opacity-75 text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item"><a href="<?= base_url('web/pengumuman') ?>" class="text-white text-opacity-75 text-decoration-none">Pengumuman</a></li>
                <li class="breadcrumb-item active text-warning text-truncate" style="max-width: 320px;" aria-current="page"><?= htmlspecialchars($p->judul) ?></li>
            </ol>
        </nav>
    </div>
</div>

<div class="container-xl py-5">
    <div class="row g-4">
        <!-- Main Content -->
        <div class="col-lg-8">
            <div class="web-card p-4 p-md-5 mb-4">
                <?php 
                $badge_class = 'bg-primary';
                $badge_label = 'Akademik & Ujian';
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

                $target_badge = 'Semua Civitas';
                if ($p->target_level == 'siswa') {
                    $target_badge = 'Khusus Siswa';
                } elseif ($p->target_level == 'guru') {
                    $target_badge = 'Khusus Guru/GTK';
                }
                ?>

                <!-- Badges & Meta -->
                <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
                    <span class="badge <?= $badge_class ?> rounded-pill px-3 py-1 fw-bold"><?= $badge_label ?></span>
                    <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 py-1"><?= $target_badge ?></span>
                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1 fw-bold"><i class="bi bi-check-circle-fill me-1"></i> Pengumuman Resmi</span>
                </div>

                <!-- Judul -->
                <h1 class="fw-bold text-dark mb-3" style="line-height: 1.35; font-size: 1.9rem;">
                    <?= htmlspecialchars($p->judul) ?>
                </h1>

                <!-- Meta Penulis & Tanggal -->
                <div class="d-flex flex-wrap align-items-center gap-3 py-3 border-top border-bottom mb-4 text-muted small">
                    <div>
                        <i class="bi bi-person-circle text-primary me-1 fs-6"></i>
                        <span>Diterbitkan oleh: <strong class="text-dark"><?= !empty($p->created_by) ? htmlspecialchars($p->created_by) : 'Pusat Informasi SASTI' ?></strong></span>
                    </div>
                    <span>&bull;</span>
                    <div>
                        <i class="bi bi-calendar3 text-warning me-1"></i>
                        <span><?= date('l, d F Y - H:i', strtotime($p->created_at)) ?> WIB</span>
                    </div>
                </div>

                <!-- Isi Pengumuman -->
                <div class="pengumuman-body mb-5" style="line-height: 1.85; font-size: 1.02rem; color: #334155;">
                    <?= $p->isi ?>
                </div>

                <!-- Share & Actions Bar -->
                <div class="p-3 bg-light rounded-4 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3">
                    <a href="<?= base_url('web/pengumuman') ?>" class="btn btn-outline-secondary rounded-pill px-4 fw-bold">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Pengumuman
                    </a>
                    
                    <div class="d-flex align-items-center gap-2">
                        <span class="small fw-semibold text-muted">Bagikan:</span>
                        <a href="https://api.whatsapp.com/send?text=<?= urlencode($p->judul . ' - ' . current_url()) ?>" target="_blank" class="btn btn-success btn-sm rounded-circle shadow-sm" title="Bagikan ke WhatsApp" style="width: 36px; height: 36px; display: inline-flex; align-items: center; justify-content: center;">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                        <button class="btn btn-primary btn-sm rounded-circle shadow-sm" onclick="navigator.clipboard.writeText(window.location.href); alert('Tautan pengumuman berhasil disalin!');" title="Salin Tautan" style="width: 36px; height: 36px; display: inline-flex; align-items: center; justify-content: center;">
                            <i class="bi bi-link-45deg fs-5"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <div class="d-flex flex-column gap-4 sticky-top" style="top: 90px;">
                <!-- SASTI Portal Direct Access -->
                <div class="web-card p-4 text-white text-center" style="background: linear-gradient(135deg, #001744 0%, #002b80 100%); border-left: 5px solid var(--accent);">
                    <img src="<?= base_url('assets/logo_patas.png') ?>" alt="Logo Patas" style="width: 55px; height: 55px;" class="mb-3">
                    <h5 class="fw-bold text-white mb-2">Ekosistem SASTI SMAN 4</h5>
                    <p class="small text-light opacity-90 mb-3">Pengumuman terbit langsung dari sistem informasi dan presensi terpadu SASTI.</p>
                    <a href="<?= base_url('auth') ?>" class="btn btn-warning rounded-pill px-4 fw-bold text-dark w-100 shadow-sm">
                        Masuk Portal SASTI <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>

                <!-- Recent Announcements Widget -->
                <div class="web-card p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold text-primary mb-0"><i class="bi bi-megaphone me-2 text-warning"></i> Pengumuman Lainnya</h5>
                        <a href="<?= base_url('web/pengumuman') ?>" class="text-decoration-none small fw-bold text-primary">Semua</a>
                    </div>
                    <div class="d-flex flex-column gap-3">
                        <?php foreach ($pengumuman_terbaru as $pt): 
                            if ($pt->id == $p->id) continue;
                        ?>
                            <div class="border-bottom pb-2">
                                <a href="<?= base_url('web/pengumuman_detail/' . $pt->id) ?>" class="text-decoration-none text-dark fw-semibold small hover-primary d-block mb-1" style="line-height: 1.35;">
                                    <i class="bi bi-file-earmark-text text-primary me-1"></i> <?= htmlspecialchars($pt->judul) ?>
                                </a>
                                <small class="text-muted" style="font-size: 0.7rem;"><i class="bi bi-calendar3 me-1"></i> <?= date('d M Y', strtotime($pt->created_at)) ?></small>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
