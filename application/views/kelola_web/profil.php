<div class="content-wrapper p-3 p-md-4">
    <!-- Breadcrumb & Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="<?= base_url('home') ?>" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('kelola_web') ?>" class="text-decoration-none">Manajemen Web</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Profil & Sambutan</li>
                </ol>
            </nav>
            <h3 class="fw-bold text-dark mb-0"><i class="bi bi-person-badge text-primary me-2"></i> Profil & Sambutan Kepala Sekolah</h3>
            <p class="text-muted small mb-0">Atur pesan kepala sekolah, visi misi, sejarah, lambang, dan kontak sosial media.</p>
        </div>
        <a href="<?= base_url('web/profil/sambutan') ?>" target="_blank" class="btn btn-outline-primary fw-bold rounded-pill px-4 btn-sm">
            <i class="bi bi-eye me-1"></i> Pratinjau di Web
        </a>
    </div>

    <!-- Alert -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm d-flex align-items-center mb-4" role="alert">
            <i class="bi bi-check-circle-fill fs-5 me-2"></i>
            <div><?= $this->session->flashdata('success') ?></div>
            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('kelola_web/simpan_profil') ?>" method="POST" enctype="multipart/form-data">
        <div class="row g-4">
            <!-- Left Col: Sambutan Kepala Sekolah -->
            <div class="col-lg-7">
                <div class="card border-0 rounded-4 shadow-sm p-4 mb-4">
                    <h5 class="fw-bold text-primary mb-3"><i class="bi bi-chat-left-quote-fill me-2"></i> Sambutan Kepala Sekolah</h5>
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-7">
                            <label class="form-label small fw-bold">Nama Lengkap Kepala Sekolah</label>
                            <input type="text" name="nama_kepsek" class="form-control rounded-3" value="<?= htmlspecialchars(!empty($profil->nama_kepsek) ? $profil->nama_kepsek : 'Dra. Hj. Wiwin Widaniawati, M.Pd') ?>" required>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-bold">NIP Kepala Sekolah</label>
                            <input type="text" name="nip_kepsek" class="form-control rounded-3" value="<?= htmlspecialchars(!empty($profil->nip_kepsek) ? $profil->nip_kepsek : '19691030 199303 2 004') ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Foto Resmi Kepala Sekolah</label>
                        <div class="d-flex align-items-center gap-3">
                            <img src="<?= base_url(!empty($profil->foto_kepsek) ? $profil->foto_kepsek : 'assets/web/kepsek.png') ?>" alt="Kepala Sekolah" class="rounded-3 shadow-sm" style="width: 70px; height: 85px; object-fit: cover;">
                            <div class="flex-grow-1">
                                <input type="file" name="foto_kepsek" class="form-control form-control-sm" accept="image/*">
                                <small class="text-muted" style="font-size: 0.72rem;">Format: JPG, PNG, WEBP. Maks 3MB.</small>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Teks Sambutan Kepala Sekolah</label>
                        <textarea name="sambutan_kepsek" rows="8" class="form-control rounded-3 lh-base" placeholder="Tuliskan kata sambutan kepala sekolah..."><?= htmlspecialchars(!empty($profil->sambutan_kepsek) ? $profil->sambutan_kepsek : '') ?></textarea>
                    </div>

                    <div class="mb-0">
                        <label class="form-label small fw-bold">Teks Berjalan (Running Ticker Beranda)</label>
                        <input type="text" name="running_text" class="form-control rounded-3" value="<?= htmlspecialchars(!empty($profil->running_text) ? $profil->running_text : '') ?>">
                        <small class="text-muted" style="font-size: 0.72rem;">Muncul di bagian atas website utama sebagai warta kilas.</small>
                    </div>
                </div>

                <!-- Visi, Misi & Tujuan Sekolah -->
                <div class="card border-0 rounded-4 shadow-sm p-4 mb-4">
                    <h5 class="fw-bold text-primary mb-3"><i class="bi bi-bullseye me-2"></i> Visi, Misi & Tujuan Sekolah</h5>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Visi Sekolah</label>
                        <textarea name="visi" rows="3" class="form-control rounded-3" placeholder="Tuliskan Visi SMAN 4..."><?= htmlspecialchars(!empty($profil->visi) ? $profil->visi : '') ?></textarea>
                        <small class="text-muted" style="font-size: 0.72rem;">Cita-cita utama dan visi sekolah (misal: PATAS BERSINAR).</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Misi Sekolah</label>
                        <textarea name="misi" rows="6" class="form-control rounded-3 lh-base" placeholder="Tuliskan butir-butir misi sekolah..."><?= htmlspecialchars(!empty($profil->misi) ? $profil->misi : '') ?></textarea>
                        <small class="text-muted" style="font-size: 0.72rem;">Tuliskan per baris / butir untuk misi sekolah.</small>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">Tujuan Sekolah</label>
                        <textarea name="tujuan" rows="5" class="form-control rounded-3 lh-base" placeholder="Tuliskan tujuan sekolah..."><?= htmlspecialchars(!empty($profil->tujuan) ? $profil->tujuan : '') ?></textarea>
                        <small class="text-muted" style="font-size: 0.72rem;">Sasaran capaian lembaga dalam periode berjalan.</small>
                    </div>
                </div>

                <!-- Informasi Sejarah & Arti Logo -->
                <div class="card border-0 rounded-4 shadow-sm p-4">
                    <h5 class="fw-bold text-primary mb-3"><i class="bi bi-journal-text me-2"></i> Sejarah & Filosofi Lambang</h5>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Sejarah Singkat Sekolah</label>
                        <textarea name="sejarah" rows="5" class="form-control rounded-3"><?= htmlspecialchars(!empty($profil->sejarah) ? $profil->sejarah : '') ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Makna & Filosofi Lambang Patas</label>
                        <textarea name="arti_logo" rows="4" class="form-control rounded-3"><?= htmlspecialchars(!empty($profil->arti_logo) ? $profil->arti_logo : '') ?></textarea>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">Mars & Himne SMAN 4</label>
                        <textarea name="mars_himne" rows="4" class="form-control rounded-3"><?= htmlspecialchars(!empty($profil->mars_himne) ? $profil->mars_himne : '') ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Right Col: Sosmed & Kurikulum -->
            <div class="col-lg-5">
                <!-- Media Sosial & Kontak -->
                <div class="card border-0 rounded-4 shadow-sm p-4 mb-4">
                    <h5 class="fw-bold text-primary mb-3"><i class="bi bi-share-fill me-2"></i> Tautan Media Sosial & Chat</h5>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold"><i class="bi bi-facebook text-primary me-1"></i> URL Facebook</label>
                        <input type="url" name="sosmed_fb" class="form-control form-control-sm" value="<?= htmlspecialchars(!empty($profil->sosmed_fb) ? $profil->sosmed_fb : '') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold"><i class="bi bi-instagram text-danger me-1"></i> URL Instagram</label>
                        <input type="url" name="sosmed_ig" class="form-control form-control-sm" value="<?= htmlspecialchars(!empty($profil->sosmed_ig) ? $profil->sosmed_ig : '') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold"><i class="bi bi-youtube text-danger me-1"></i> URL Kanal YouTube</label>
                        <input type="url" name="sosmed_yt" class="form-control form-control-sm" value="<?= htmlspecialchars(!empty($profil->sosmed_yt) ? $profil->sosmed_yt : '') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold"><i class="bi bi-whatsapp text-success me-1"></i> Link WhatsApp Kontak</label>
                        <input type="text" name="sosmed_wa" class="form-control form-control-sm" value="<?= htmlspecialchars(!empty($profil->sosmed_wa) ? $profil->sosmed_wa : '') ?>" placeholder="https://wa.me/628...">
                    </div>

                    <div class="mb-0">
                        <label class="form-label small fw-bold"><i class="bi bi-map-fill text-danger me-1"></i> Embed Google Maps (iframe)</label>
                        <textarea name="maps_embed" rows="3" class="form-control form-control-sm"><?= htmlspecialchars(!empty($profil->maps_embed) ? $profil->maps_embed : '') ?></textarea>
                    </div>
                </div>

                <!-- Kurikulum -->
                <div class="card border-0 rounded-4 shadow-sm p-4 mb-4">
                    <h5 class="fw-bold text-primary mb-3"><i class="bi bi-book-half me-2"></i> Info Kurikulum Merdeka</h5>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">Uraian Kurikulum</label>
                        <textarea name="kurikulum_info" rows="4" class="form-control rounded-3"><?= htmlspecialchars(!empty($profil->kurikulum_info) ? $profil->kurikulum_info : '') ?></textarea>
                    </div>
                </div>

                <div class="card border-0 rounded-4 shadow-sm p-4 bg-light text-center">
                    <button type="submit" class="btn btn-primary fw-bold rounded-pill py-2 shadow-sm">
                        <i class="bi bi-save2-fill me-1"></i> Simpan Perubahan Profil
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
