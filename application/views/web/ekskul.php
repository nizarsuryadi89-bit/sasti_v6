<div class="web-hero-sub py-5" style="background: linear-gradient(135deg, #001744 0%, #002b80 100%);">
    <div class="container-xl">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2 small">
                <li class="breadcrumb-item"><a href="<?= base_url('web') ?>"
                        class="text-white text-opacity-75 text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item active text-warning" aria-current="page">Organisasi & Ekstrakurikuler</li>
            </ol>
        </nav>
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-circle bg-warning bg-opacity-20 d-flex align-items-center justify-content-center text-warning"
                style="width: 54px; height: 54px; font-size: 1.6rem;">
                <i class="bi bi-compass-fill"></i>
            </div>
            <div>
                <h1 class="text-white fw-bold display-6 mb-1">Organisasi & Ekstrakurikuler</h1>
                <p class="text-light opacity-75 mb-0">Wadah aktualisasi diri, kepemimpinan, bakat seni, olahraga, dan
                    sains siswa-siswi SMAN 4 Tasikmalaya.</p>
            </div>
        </div>
    </div>
</div>

<div class="container-xl py-5">
    <!-- Stats & Search Box -->
    <div class="web-card p-3 p-md-4 mb-5">
        <div class="row g-3 align-items-center justify-content-between">
            <div class="col-md-6">
                <div class="d-flex align-items-center gap-3">
                    <span class="badge bg-primary rounded-pill px-3 py-2 fw-bold fs-6">
                        <i class="bi bi-collection-fill me-1 text-warning"></i> <?= count($ekskul_list) ?> Unit Kegiatan
                        Aktif
                    </span>
                    <span class="text-muted small">Terdaftar & Terintegrasi di Sistem SASTI</span>
                </div>
            </div>
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 rounded-start-pill ps-3 text-muted"><i
                            class="bi bi-search"></i></span>
                    <input type="text" id="ekskulSearch"
                        class="form-control border-start-0 rounded-end-pill shadow-none"
                        placeholder="Cari nama ekskul atau pembina...">
                </div>
            </div>
        </div>
    </div>

    <!-- Ekskul Cards Grid -->
    <div class="row g-4 row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4" id="ekskulGrid">
        <?php foreach ($ekskul_list as $e):
            $nama_upper = strtoupper($e->ekskul_nama);

            // Smart Icon & Color Tagging
            $icon = 'bi-compass-fill';
            $icon_color = 'text-primary';
            $tag = 'Ekstrakurikuler';
            $tag_class = 'bg-primary';

            if (in_array($nama_upper, ['OSIS', 'MPK', 'POLSIS', 'PASKIBRA', 'PRAMUKA'])) {
                $icon = 'bi-shield-check';
                $icon_color = 'text-danger';
                $tag = 'Organisasi / Paskibra';
                $tag_class = 'bg-danger';
            } elseif (strpos($nama_upper, 'BASKET') !== false || strpos($nama_upper, 'VOLLEY') !== false || strpos($nama_upper, 'FUTSAL') !== false || strpos($nama_upper, 'TANGKIS') !== false) {
                $icon = 'bi-trophy-fill';
                $icon_color = 'text-warning';
                $tag = 'Olahraga & Prestasi';
                $tag_class = 'bg-warning text-dark';
            } elseif (in_array($nama_upper, ['BKC', 'TAEKWONDO', 'PERISAI DIRI'])) {
                $icon = 'bi-lightning-charge-fill';
                $icon_color = 'text-danger';
                $tag = 'Bela Diri';
                $tag_class = 'bg-dark text-white';
            } elseif (strpos($nama_upper, 'TARI') !== false || strpos($nama_upper, 'DIKSI') !== false || strpos($nama_upper, 'EKSKAL') !== false) {
                $icon = 'bi-palette-fill';
                $icon_color = 'text-info';
                $tag = 'Seni & Budaya';
                $tag_class = 'bg-info text-dark';
            } elseif (strpos($nama_upper, 'IRMA') !== false || strpos($nama_upper, 'PIJAR') !== false) {
                $icon = 'bi-moon-stars-fill';
                $icon_color = 'text-success';
                $tag = 'Keagamaan / Rohis';
                $tag_class = 'bg-success';
            } elseif (strpos($nama_upper, 'COMPUTER') !== false || strpos($nama_upper, 'ENGLISH') !== false || strpos($nama_upper, 'DEUTSCH') !== false || strpos($nama_upper, 'ILMIAH') !== false) {
                $icon = 'bi-cpu-fill';
                $icon_color = 'text-primary';
                $tag = 'Akademik & Bahasa';
                $tag_class = 'bg-primary';
            } elseif (strpos($nama_upper, 'SAPALA') !== false || strpos($nama_upper, 'PMR') !== false) {
                $icon = 'bi-heart-pulse-fill';
                $icon_color = 'text-danger';
                $tag = 'Kemanusiaan / Alam';
                $tag_class = 'bg-danger';
            }
            ?>
            <div class="col ekskul-item"
                data-nama="<?= strtolower(htmlspecialchars($e->ekskul_nama . ' ' . ($e->pembina_nama ?? ''))) ?>">
                <a href="<?= base_url('web/ekskul/' . $e->ekskul_id) ?>"
                    class="text-decoration-none text-dark d-block h-100 ekskul-card-link">
                    <div class="web-card p-4 text-center h-100 d-flex flex-column align-items-center transition-hover shadow-sm"
                        style="border-top: 4px solid var(--accent); cursor: pointer;">
                        <!-- Badge Kategori -->
                        <span class="badge <?= $tag_class ?> rounded-pill px-3 py-1 mb-3 small fw-bold"
                            style="font-size: 0.7rem;">
                            <?= $tag ?>
                        </span>

                        <!-- Icon / Logo Container -->
                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center p-3 mb-3 border border-2 border-primary border-opacity-25 shadow-sm"
                            style="width: 88px; height: 88px;">
                            <?php 
                            $logo_url = '';
                            if (!empty($e->logo)) {
                                if (strpos($e->logo, 'http') === 0) {
                                    $logo_url = $e->logo;
                                } elseif (strpos($e->logo, 'assets/') === 0) {
                                    $logo_url = 'https://siaga.sman4-tsm.sch.id/' . ltrim($e->logo, '/');
                                } else {
                                    $logo_url = 'https://siaga.sman4-tsm.sch.id/assets/img/ekskul/' . ltrim($e->logo, '/');
                                }
                            }
                            ?>
                            <?php if (!empty($logo_url)): ?>
                                <img src="<?= $logo_url ?>"
                                    alt="<?= htmlspecialchars($e->ekskul_nama) ?>" class="img-fluid"
                                    width="55" height="55" loading="lazy" decoding="async"
                                    style="max-height: 55px; max-width: 55px; object-fit: contain;"
                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-block';">
                                <i class="bi <?= $icon ?> fs-1 <?= $icon_color ?>" style="display: none;"></i>
                            <?php else: ?>
                                <i class="bi <?= $icon ?> fs-1 <?= $icon_color ?>"></i>
                            <?php endif; ?>
                        </div>

                        <!-- Nama Ekskul -->
                        <h5 class="fw-bold text-dark mb-2" style="font-size: 1.05rem; line-height: 1.3;">
                            <?= htmlspecialchars($e->ekskul_nama) ?>
                        </h5>

                        <!-- Status -->
                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1 mb-3 small"
                            style="font-size: 0.68rem;">
                            <i class="bi bi-check-circle-fill me-1"></i> Aktif Beroperasi
                        </span>

                        <!-- Info Pembina & Keterangan -->
                        <div class="w-100 border-top pt-3 mt-auto text-start small">
                            <?php if (!empty($e->pembina_nama)): ?>
                                <div class="mb-1 text-truncate" title="<?= htmlspecialchars($e->pembina_nama) ?>">
                                    <small class="text-muted d-block" style="font-size: 0.7rem;">Guru Pembina:</small>
                                    <strong class="text-dark" style="font-size: 0.8rem;"><i
                                            class="bi bi-person-fill text-primary me-1"></i>
                                        <?= htmlspecialchars($e->pembina_nama) ?></strong>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($e->ketua_nama)): ?>
                                <div class="mb-1 text-truncate" title="<?= htmlspecialchars($e->ketua_nama) ?>">
                                    <small class="text-muted d-block" style="font-size: 0.7rem;">Ketua Umum:</small>
                                    <span class="text-secondary" style="font-size: 0.8rem;"><i
                                            class="bi bi-person-badge text-warning me-1"></i>
                                        <?= htmlspecialchars($e->ketua_nama) ?></span>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($e->ekskul_jadwal) && $e->ekskul_jadwal !== '-'): ?>
                                <div class="mt-1">
                                    <small class="text-muted d-block" style="font-size: 0.7rem;">Jadwal Kegiatan:</small>
                                    <span class="badge bg-light text-dark border small" style="font-size: 0.72rem;"><i
                                            class="bi bi-clock me-1 text-warning"></i>
                                        <?= htmlspecialchars($e->ekskul_jadwal) ?></span>
                                </div>
                            <?php endif; ?>

                            <!-- Action Button Hint -->
                            <div class="mt-3 pt-2 border-top text-center">
                                <span
                                    class="btn btn-sm btn-outline-primary rounded-pill w-100 fw-semibold py-1 px-3 btn-detail-link"
                                    style="font-size: 0.78rem;">
                                    Lihat Profil Lengkap <i class="bi bi-box-arrow-up-right ms-1"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Empty Filter Notice -->
    <div id="noMatchEkskul" class="web-card p-5 text-center my-4 d-none">
        <i class="bi bi-search fs-1 text-muted mb-2"></i>
        <h5 class="fw-bold text-dark">Ekskul Tidak Ditemukan</h5>
        <p class="text-muted small mb-0">Tidak ada organisasi atau ekstrakurikuler yang sesuai dengan pencarian Anda.
        </p>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('ekskulSearch');
        const items = document.querySelectorAll('.ekskul-item');
        const noMatch = document.getElementById('noMatchEkskul');

        if (searchInput) {
            searchInput.addEventListener('input', function (e) {
                const query = e.target.value.toLowerCase().trim();
                let visibleCount = 0;

                items.forEach(item => {
                    const text = item.getAttribute('data-nama') || '';
                    if (text.includes(query)) {
                        item.style.display = '';
                        visibleCount++;
                    } else {
                        item.style.display = 'none';
                    }
                });

                if (visibleCount === 0) {
                    noMatch.classList.remove('d-none');
                } else {
                    noMatch.classList.add('d-none');
                }
            });
        }
    });
</script>