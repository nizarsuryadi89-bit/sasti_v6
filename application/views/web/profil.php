<div class="py-4 bg-light border-bottom">
    <div class="container-xl">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="<?= base_url('web') ?>" class="text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item"><a href="<?= base_url('web/profil') ?>" class="text-decoration-none">Profil</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= ucfirst(str_replace('_', ' ', $active_section)) ?></li>
            </ol>
        </nav>
        <h2 class="fw-bold text-primary mb-0">Profil SMAN 4 Tasikmalaya</h2>
    </div>
</div>

<div class="py-5">
    <div class="container-xl">
        <div class="row g-4">
            <!-- Sidebar Navigation Tabs -->
            <div class="col-lg-3">
                <div class="web-card p-3 sticky-top" style="top: 100px;">
                    <h6 class="fw-bold text-primary px-3 pt-2 mb-2">Daftar Menu Profil</h6>
                    <div class="nav flex-column nav-pills">
                        <a class="nav-link <?= $active_section == 'sejarah' ? 'active bg-primary text-white' : 'text-dark' ?> fw-semibold py-2 px-3 rounded-3 mb-1" href="<?= base_url('web/profil/sejarah') ?>">
                            <i class="bi bi-clock-history me-2"></i> Sejarah SMAN 4
                        </a>
                        <a class="nav-link <?= $active_section == 'visi_misi' ? 'active bg-primary text-white' : 'text-dark' ?> fw-semibold py-2 px-3 rounded-3 mb-1" href="<?= base_url('web/profil/visi_misi') ?>">
                            <i class="bi bi-bullseye me-2"></i> Visi, Misi & Tujuan
                        </a>
                        <a class="nav-link <?= $active_section == 'arti_logo' ? 'active bg-primary text-white' : 'text-dark' ?> fw-semibold py-2 px-3 rounded-3 mb-1" href="<?= base_url('web/profil/arti_logo') ?>">
                            <i class="bi bi-shield-check me-2"></i> Arti & Filosofi Logo
                        </a>
                        <a class="nav-link <?= $active_section == 'sambutan' ? 'active bg-primary text-white' : 'text-dark' ?> fw-semibold py-2 px-3 rounded-3 mb-1" href="<?= base_url('web/profil/sambutan') ?>">
                            <i class="bi bi-person-badge me-2"></i> Sambutan Kepala Sekolah
                        </a>
                        <a class="nav-link <?= $active_section == 'mars_himne' ? 'active bg-primary text-white' : 'text-dark' ?> fw-semibold py-2 px-3 rounded-3 mb-1" href="<?= base_url('web/profil/mars_himne') ?>">
                            <i class="bi bi-music-note-beamed me-2"></i> Mars & Himne Patas
                        </a>
                        <a class="nav-link <?= $active_section == 'kurikulum' ? 'active bg-primary text-white' : 'text-dark' ?> fw-semibold py-2 px-3 rounded-3 mb-1" href="<?= base_url('web/profil/kurikulum') ?>">
                            <i class="bi bi-book-half me-2"></i> Struktur Kurikulum
                        </a>
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="col-lg-9">
                <div class="web-card p-4 p-md-5">
                    <?php if ($active_section == 'sejarah'): ?>
                        <span class="section-tag">Jejak Langkah</span>
                        <h3 class="fw-bold text-primary mb-3">Sejarah Singkat SMAN 4 Tasikmalaya</h3>
                        <hr class="mb-4">
                        <div class="lh-lg text-secondary">
                            <?= !empty($profil->sejarah) ? nl2br($profil->sejarah) : 'SMA Negeri 4 Tasikmalaya didirikan dengan tekad mencerdaskan kehidupan bangsa di Kota Tasikmalaya.' ?>
                        </div>

                    <?php elseif ($active_section == 'visi_misi'): ?>
                        <span class="section-tag">Arah & Sasaran</span>
                        <h3 class="fw-bold text-primary mb-3">Visi, Misi, dan Tujuan Sekolah</h3>
                        <hr class="mb-4">
                        <div class="mb-4">
                            <h5 class="fw-bold text-dark"><i class="bi bi-gem text-warning me-2"></i> VISI SEKOLAH</h5>
                            <div class="p-3 bg-light rounded-3 border-start border-4 border-warning fw-semibold text-primary lh-base">
                                &ldquo;<?= !empty($profil->visi) ? nl2br(htmlspecialchars($profil->visi)) : 'Terwujudnya Lulusan yang Beriman, Bertaqwa, Berkarakter Unggul, Berwawasan Global, serta Peduli Lingkungan (PATAS BERSINAR).' ?>&rdquo;
                            </div>
                        </div>
                        <div class="mb-4">
                            <h5 class="fw-bold text-dark mb-3"><i class="bi bi-list-check text-primary me-2"></i> MISI SEKOLAH</h5>
                            <div class="lh-lg text-secondary ps-2">
                                <?= !empty($profil->misi) ? nl2br(htmlspecialchars($profil->misi)) : 'Belum ada data misi.' ?>
                            </div>
                        </div>
                        <?php if (!empty($profil->tujuan)): ?>
                        <div>
                            <h5 class="fw-bold text-dark mb-3"><i class="bi bi-trophy text-success me-2"></i> TUJUAN SEKOLAH</h5>
                            <div class="lh-lg text-secondary ps-2">
                                <?= nl2br(htmlspecialchars($profil->tujuan)) ?>
                            </div>
                        </div>
                        <?php endif; ?>

                    <?php elseif ($active_section == 'arti_logo'): ?>
                        <span class="section-tag">Identitas Lambang</span>
                        <h3 class="fw-bold text-primary mb-3">Arti & Makna Logo SMAN 4 Tasikmalaya</h3>
                        <hr class="mb-4">
                        <div class="row g-4 align-items-center mb-4">
                            <div class="col-md-4 text-center">
                                <img src="<?= base_url('assets/logo_patas.png') ?>" alt="Logo Patas" class="img-fluid" style="max-height: 200px;">
                            </div>
                            <div class="col-md-8 lh-lg text-secondary">
                                <?= !empty($profil->arti_logo) ? nl2br($profil->arti_logo) : 'Lambang SMAN 4 Tasikmalaya memadukan nilai kearifan lokal Sunda, kejujuran, semangat pembelajar, dan keteguhan iman.' ?>
                            </div>
                        </div>

                    <?php elseif ($active_section == 'sambutan'): ?>
                        <span class="section-tag">Pesan & Arahan</span>
                        <h3 class="fw-bold text-primary mb-3">Sambutan Lengkap Kepala Sekolah</h3>
                        <hr class="mb-4">
                        <div class="row g-4 mb-4">
                            <div class="col-md-4 text-center">
                                <img src="<?= base_url(!empty($profil->foto_kepsek) ? $profil->foto_kepsek : 'assets/web/kepsek.png') ?>" alt="Kepala Sekolah" class="img-fluid rounded-4 shadow-sm" style="max-height: 260px; object-fit: cover;">
                                <h6 class="fw-bold text-dark mt-3 mb-1"><?= !empty($profil->nama_kepsek) ? htmlspecialchars($profil->nama_kepsek) : 'Dra. Hj. Wiwin Widaniawati, M.Pd' ?></h6>
                                <small class="text-muted">Kepala SMAN 4 Tasikmalaya</small>
                            </div>
                            <div class="col-md-8 lh-lg text-secondary">
                                <?= !empty($profil->sambutan_kepsek) ? nl2br($profil->sambutan_kepsek) : 'Assalamualaikum Warahmatullahi Wabarakatuh. Selamat Datang di Website Resmi SMAN 4 Tasikmalaya.' ?>
                            </div>
                        </div>

                    <?php elseif ($active_section == 'mars_himne'): ?>
                        <span class="section-tag">Semangat Almamater</span>
                        <h3 class="fw-bold text-primary mb-3">Mars & Himne SMAN 4 Tasikmalaya</h3>
                        <hr class="mb-4">
                        <div class="lh-lg text-secondary">
                            <?= !empty($profil->mars_himne) ? nl2br($profil->mars_himne) : 'Mars & Himne SMAN 4 Tasikmalaya menggemakan tekad para civitas akademika untuk terus berjuang menuntut ilmu dan berbakti kepada nusa dan bangsa.' ?>
                        </div>

                    <?php elseif ($active_section == 'kurikulum'): ?>
                        <span class="section-tag">Akademik & Pembelajaran</span>
                        <h3 class="fw-bold text-primary mb-3">Struktur Kurikulum & Pembelajaran Merdeka</h3>
                        <hr class="mb-4">
                        <div class="lh-lg text-secondary">
                            <?= !empty($profil->kurikulum_info) ? nl2br($profil->kurikulum_info) : 'SMAN 4 Tasikmalaya mengimplementasikan Kurikulum Merdeka secara menyeluruh dengan penguatan Projek Penguatan Profil Pelajar Pancasila (P5), moving class pengayaan, dan pembiasaan positif pagi (PPP).' ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
