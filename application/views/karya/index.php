<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap');

    :root {
        --k-primary: #4f46e5;
        --k-primary-light: #eef2ff;
        --k-accent: #f59e0b;
        --k-dark: #0f172a;
        --k-card: #ffffff;
        --k-border: #e2e8f0;
        --k-radius: 20px;
        --k-shadow: 0 10px 25px -5px rgba(0,0,0,0.05), 0 8px 10px -6px rgba(0,0,0,0.03);
        --k-shadow-hover: 0 20px 25px -5px rgba(79, 70, 229, 0.12), 0 8px 10px -6px rgba(79, 70, 229, 0.06);
    }

    .karya-wrapper {
        background: #f8fafc;
        min-height: 100vh;
        padding: 2rem 1.5rem;
        font-family: 'Inter', sans-serif;
        color: var(--k-dark);
    }

    .outfit { font-family: 'Outfit', sans-serif !important; }

    /* Hero Banner */
    .karya-hero {
        background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #4338ca 100%);
        border-radius: 28px;
        padding: 2.5rem 2rem;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 15px 35px rgba(49, 46, 129, 0.25);
        margin-bottom: 2rem;
    }

    .karya-hero::after {
        content: '✨';
        position: absolute;
        right: 40px;
        top: 20px;
        font-size: 8rem;
        opacity: 0.12;
        pointer-events: none;
    }

    /* Stats Chips */
    .karya-stat-card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 18px;
        padding: 1rem 1.25rem;
        color: #ffffff;
        transition: transform 0.2s ease;
    }
    .karya-stat-card:hover { transform: translateY(-3px); }

    /* Filter Chips */
    .filter-chip {
        padding: 0.5rem 1.25rem;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.82rem;
        text-decoration: none;
        transition: all 0.2s ease;
        border: 1px solid var(--k-border);
        background: #ffffff;
        color: #64748b;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        white-space: nowrap;
    }
    .filter-chip:hover {
        background: var(--k-primary-light);
        color: var(--k-primary);
        border-color: var(--k-primary);
    }
    .filter-chip.active {
        background: var(--k-primary);
        color: #ffffff;
        border-color: var(--k-primary);
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
    }

    /* Karya Cards */
    .karya-card {
        background: var(--k-card);
        border: 1px solid var(--k-border);
        border-radius: var(--k-radius);
        overflow: hidden;
        box-shadow: var(--k-shadow);
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        flex-direction: column;
        height: 100%;
        position: relative;
    }
    .karya-card:hover {
        transform: translateY(-6px);
        box-shadow: var(--k-shadow-hover);
        border-color: rgba(79, 70, 229, 0.3);
    }

    .karya-preview-box {
        height: 180px;
        width: 100%;
        background: #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }
    .karya-preview-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    .karya-card:hover .karya-preview-box img {
        transform: scale(1.05);
    }

    .badge-kategori {
        position: absolute;
        top: 12px;
        left: 12px;
        z-index: 2;
        border-radius: 50px;
        padding: 4px 12px;
        font-weight: 700;
        font-size: 0.68rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    }

    .badge-featured-star {
        position: absolute;
        top: 12px;
        right: 12px;
        z-index: 2;
        background: #f59e0b;
        color: #000;
        border-radius: 50px;
        padding: 4px 10px;
        font-weight: 800;
        font-size: 0.68rem;
        box-shadow: 0 2px 8px rgba(245, 158, 11, 0.4);
    }

    .student-avatar-mini {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        object-fit: cover;
        flex-shrink: 0;
    }

    .source-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 8px;
        border-radius: 8px;
        font-size: 0.68rem;
        font-weight: 600;
        background: #f1f5f9;
        color: #475569;
    }
</style>

<div class="karya-wrapper">

    <!-- 1. HERO HEADER STATION -->
    <div class="karya-hero">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge bg-warning text-dark rounded-pill px-3 py-1 fw-bold mb-2 shadow-sm" style="font-size: 0.72rem;">
                    <i class="bi bi-stars me-1"></i> ETALASE DIGITAL SMAN 4
                </span>
                <h1 class="fw-bold outfit text-white mb-2" style="font-size: 2.2rem; letter-spacing: -0.5px;">
                    Inventaris & Galeri Karya Siswa
                </h1>
                <p class="text-white text-opacity-80 mb-4" style="font-size: 0.95rem; line-height: 1.6; max-width: 600px;">
                    Dokumentasi dan kurasi karya kreatif, proyek P5, riset, artikel, dan produk belajar terbaik siswa yang dihimpun dari penugasan materi serta inovasi mandiri.
                </p>
                
                <div class="d-flex flex-wrap gap-2">
                    <?php if ($is_staff): ?>
                        <a href="<?= base_url('karya/tarik_materi') ?>" class="btn btn-warning rounded-pill px-4 py-2.5 fw-bold text-dark shadow-sm">
                            <i class="bi bi-box-arrow-in-down-right me-1"></i> Tarik Karya dari Tugas Lama
                        </a>
                    <?php endif; ?>
                    <?php if ($this->session->userdata('level') == 'siswa'): ?>
                        <a href="<?= base_url('karya?saya=1') ?>" class="btn btn-outline-light rounded-pill px-4 py-2.5 fw-bold">
                            <i class="bi bi-person-workspace me-1"></i> Karyaku Sendiri
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Stats Chips Grid -->
            <div class="col-lg-5">
                <div class="row g-2">
                    <div class="col-6">
                        <div class="karya-stat-card">
                            <small class="text-white text-opacity-75 d-block extra-small fw-bold">TOTAL KARYA</small>
                            <h3 class="fw-bold outfit text-white mb-0"><?= number_format($stat_total) ?></h3>
                            <small class="text-white-50 extra-small">Terkurasi di SASTI</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="karya-stat-card" style="background: rgba(245, 158, 11, 0.2);">
                            <small class="text-warning d-block extra-small fw-bold">PROYEK P5</small>
                            <h3 class="fw-bold outfit text-white mb-0"><?= number_format($stat_p5) ?></h3>
                            <small class="text-white-50 extra-small">Kearifan & Inovasi</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="karya-stat-card">
                            <small class="text-white text-opacity-75 d-block extra-small fw-bold">KARYA PILIHAN</small>
                            <h3 class="fw-bold outfit text-white mb-0"><?= number_format($stat_featured) ?></h3>
                            <small class="text-white-50 extra-small">Featured Showcase</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="karya-stat-card">
                            <small class="text-white text-opacity-75 d-block extra-small fw-bold">KONTRIBUTOR</small>
                            <h3 class="fw-bold outfit text-white mb-0"><?= number_format($stat_kontributor) ?></h3>
                            <small class="text-white-50 extra-small">Siswa Berbakat</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. FILTER & PENCARIAN BAR -->
    <div class="bg-white p-3 rounded-4 shadow-sm border mb-4">
        <div class="row align-items-center g-3">
            <!-- Search bar -->
            <div class="col-lg-5">
                <form action="<?= base_url('karya') ?>" method="GET" class="position-relative">
                    <?php if (!empty($kategori_aktif) && $kategori_aktif != 'semua'): ?>
                        <input type="hidden" name="kategori" value="<?= htmlspecialchars($kategori_aktif) ?>">
                    <?php endif; ?>
                    <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                    <input type="text" name="search" class="form-control rounded-pill ps-5 bg-light border-0 py-2 small"
                           placeholder="Cari judul karya, siswa, mapel, atau guru..." 
                           value="<?= htmlspecialchars($search ?? '') ?>">
                </form>
            </div>

            <!-- Filter Kelas & Tahun -->
            <div class="col-lg-7">
                <form action="<?= base_url('karya') ?>" method="GET" class="d-flex flex-wrap align-items-center justify-content-lg-end gap-2">
                    <?php if (!empty($kategori_aktif) && $kategori_aktif != 'semua'): ?>
                        <input type="hidden" name="kategori" value="<?= htmlspecialchars($kategori_aktif) ?>">
                    <?php endif; ?>
                    
                    <select name="rombel_id" class="form-select form-select-sm rounded-pill border bg-light py-2 px-3 small fw-bold" style="width: 170px;" onchange="this.form.submit()">
                        <option value="">-- Semua Kelas --</option>
                        <?php foreach($rombel_list as $rb): ?>
                            <option value="<?= $rb->rombel_id ?>" <?= $this->input->get('rombel_id') == $rb->rombel_id ? 'selected' : '' ?>>
                                <?= htmlspecialchars($rb->rombel_nama) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <select name="tahun_id" class="form-select form-select-sm rounded-pill border bg-light py-2 px-3 small fw-bold" style="width: 150px;" onchange="this.form.submit()">
                        <option value="">-- Semua Tahun --</option>
                        <?php foreach($tahun_list as $th): ?>
                            <option value="<?= $th->tahun_id ?>" <?= $this->input->get('tahun_id') == $th->tahun_id ? 'selected' : '' ?>>
                                T.A <?= htmlspecialchars($th->tahun_ajaran) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <?php if (!empty($search) || !empty($this->input->get('rombel_id')) || !empty($this->input->get('tahun_id'))): ?>
                        <a href="<?= base_url('karya') ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3 py-2 fw-bold" title="Reset filter">
                            <i class="bi bi-x-circle me-1"></i> Reset
                        </a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <!-- Category Pills Navigation -->
        <hr class="my-3 opacity-10">
        <div class="d-flex align-items-center gap-2 overflow-x-auto pb-1" style="-webkit-overflow-scrolling: touch;">
            <?php
            $categories = [
                'semua'             => ['label' => 'Semua Karya', 'icon' => 'grid-fill', 'color' => '#4f46e5'],
                'proyek_p5'         => ['label' => 'Proyek P5', 'icon' => 'stars', 'color' => '#f59e0b'],
                'seni_desain'       => ['label' => 'Seni & Desain', 'icon' => 'palette-fill', 'color' => '#ec4899'],
                'teknologi_coding'  => ['label' => 'Teknologi & Coding', 'icon' => 'code-slash', 'color' => '#0ea5e9'],
                'esai_literasi'     => ['label' => 'Esai & Literasi', 'icon' => 'journal-text', 'color' => '#8b5cf6'],
                'video_multimedia'  => ['label' => 'Video & Animasi', 'icon' => 'play-circle-fill', 'color' => '#ef4444'],
                'karya_ilmiah'      => ['label' => 'Karya Ilmiah / Riset', 'icon' => 'flask-fill', 'color' => '#10b981'],
                'proyek_tugas'      => ['label' => 'Tugas Pembelajaran', 'icon' => 'book-half', 'color' => '#64748b'],
            ];
            foreach ($categories as $cat_key => $cat_info):
                $is_active = ($kategori_aktif == $cat_key) || ($kategori_aktif == 'semua' && $cat_key == 'semua');
                $url_params = $_GET;
                if ($cat_key == 'semua') unset($url_params['kategori']);
                else $url_params['kategori'] = $cat_key;
                $cat_url = base_url('karya') . (!empty($url_params) ? '?' . http_build_query($url_params) : '');
            ?>
                <a href="<?= $cat_url ?>" class="filter-chip <?= $is_active ? 'active' : '' ?>">
                    <i class="bi bi-<?= $cat_info['icon'] ?>"></i> <?= $cat_info['label'] ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- 3. KARYA GRID SHOWCASE -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold outfit text-dark mb-0">
            <i class="bi bi-collection-fill text-primary me-2"></i> 
            Daftar Karya Siswa (<?= number_format($total_karya) ?> karya ditemukan)
        </h6>
    </div>

    <?php if (empty($karya_list)): ?>
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white my-4">
            <div class="mb-3">
                <i class="bi bi-folder-x display-3 text-muted opacity-50"></i>
            </div>
            <h5 class="fw-bold outfit text-dark mb-1">Belum Ada Karya yang Diinventarisasi</h5>
            <p class="text-muted small mb-4" style="max-width: 480px; margin: 0 auto;">
                Karya siswa dari tugas materi pembelajaran dapat langsung ditarik ke dalam etalase ini.
            </p>
            <?php if ($is_staff): ?>
                <div>
                    <a href="<?= base_url('karya/tarik_materi') ?>" class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-sm">
                        <i class="bi bi-box-arrow-in-down-right me-1"></i> Tarik Karya dari Tugas Sebelumnya Sekarang
                    </a>
                </div>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($karya_list as $k): 
                $ext = strtolower(pathinfo($k->file_karya, PATHINFO_EXTENSION));
                $is_img = in_array($ext, ['jpg', 'jpeg', 'png', 'webp']);
                $is_pdf = ($ext === 'pdf');
                $file_url = !empty($k->file_karya) ? base_url('assets/materi_respon/' . rawurlencode($k->file_karya)) : null;
                $has_link = !empty($k->link_eksternal);

                // Category theme
                $cat_themes = [
                    'proyek_p5'        => ['bg' => '#fef3c7', 'text' => '#b45309', 'label' => 'Proyek P5'],
                    'seni_desain'      => ['bg' => '#fce7f3', 'text' => '#be185d', 'label' => 'Seni & Desain'],
                    'teknologi_coding' => ['bg' => '#e0f2fe', 'text' => '#0369a1', 'label' => 'Coding / IT'],
                    'esai_literasi'    => ['bg' => '#ede9fe', 'text' => '#6d28d9', 'label' => 'Literasi'],
                    'video_multimedia' => ['bg' => '#fee2e2', 'text' => '#b91c1c', 'label' => 'Video / Audio'],
                    'karya_ilmiah'     => ['bg' => '#dcfce7', 'text' => '#15803d', 'label' => 'Karya Ilmiah'],
                    'proyek_tugas'     => ['bg' => '#f1f5f9', 'text' => '#475569', 'label' => 'Tugas Belajar'],
                ];
                $theme = $cat_themes[$k->kategori] ?? ['bg' => '#f1f5f9', 'text' => '#475569', 'label' => ucfirst($k->kategori)];
            ?>
                <div class="col-12 col-md-6 col-lg-4 col-xl-3" id="card_karya_<?= $k->id ?>">
                    <div class="karya-card">
                        
                        <!-- Badges -->
                        <span class="badge-kategori" style="background: <?= $theme['bg'] ?>; color: <?= $theme['text'] ?>;">
                            <?= $theme['label'] ?>
                        </span>

                        <?php if ($k->status == 'featured'): ?>
                            <span class="badge-featured-star" id="featured_badge_<?= $k->id ?>" title="Karya Pilihan Utama">
                                <i class="bi bi-star-fill me-1"></i> FEATURED
                            </span>
                        <?php endif; ?>

                        <!-- Preview Media Box -->
                        <div class="karya-preview-box" style="cursor: pointer;" onclick="bukaDetailKarya(<?= $k->id ?>)">
                            <?php if ($is_img && $file_url): ?>
                                <img src="<?= $file_url ?>" loading="lazy" alt="<?= htmlspecialchars($k->judul_karya) ?>">
                            <?php elseif ($is_pdf): ?>
                                <div class="text-center p-3 text-danger">
                                    <i class="bi bi-file-earmark-pdf-fill display-4"></i>
                                    <span class="d-block small fw-bold text-dark mt-1">Dokumen PDF</span>
                                </div>
                            <?php elseif ($has_link && strpos($k->link_eksternal, 'youtube') !== false): ?>
                                <div class="text-center p-3 text-danger">
                                    <i class="bi bi-youtube display-4"></i>
                                    <span class="d-block small fw-bold text-dark mt-1">Video YouTube</span>
                                </div>
                            <?php elseif ($has_link && strpos($k->link_eksternal, 'canva') !== false): ?>
                                <div class="text-center p-3 text-info">
                                    <i class="bi bi-palette2 display-4"></i>
                                    <span class="d-block small fw-bold text-dark mt-1">Proyek Canva</span>
                                </div>
                            <?php elseif ($has_link): ?>
                                <div class="text-center p-3 text-primary">
                                    <i class="bi bi-link-45deg display-4"></i>
                                    <span class="d-block small fw-bold text-dark mt-1">Tautan Karya Eksternal</span>
                                </div>
                            <?php else: ?>
                                <div class="text-center p-3 text-muted">
                                    <i class="bi bi-journal-text display-4"></i>
                                    <span class="d-block small fw-bold text-dark mt-1">Artikel / Esai Belajar</span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Card Body -->
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <div class="d-flex align-items-center gap-1.5 mb-2">
                                <span class="source-pill">
                                    <?php if ($k->tipe_sumber == 'file_upload'): ?>
                                        <i class="bi bi-file-earmark-arrow-up"></i> Berkas
                                    <?php elseif ($k->tipe_sumber == 'link_eksternal'): ?>
                                        <i class="bi bi-link-45deg"></i> Link Luar
                                    <?php elseif ($k->tipe_sumber == 'kombinasi'): ?>
                                        <i class="bi bi-paperclip"></i> Berkas & Link
                                    <?php else: ?>
                                        <i class="bi bi-card-text"></i> Tulisan
                                    <?php endif; ?>
                                </span>
                                <?php if (!empty($k->skor)): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill fw-bold" style="font-size: 0.68rem;">
                                        Nilai: <?= $k->skor ?>
                                    </span>
                                <?php endif; ?>
                                <small class="text-muted extra-small ms-auto">
                                    <i class="bi bi-eye me-1"></i><?= $k->dilihat ?>
                                </small>
                            </div>

                            <h6 class="fw-bold text-dark mb-1 text-truncate-2" style="font-size: 0.9rem; line-height: 1.35; height: 38px;" title="<?= htmlspecialchars($k->judul_karya) ?>">
                                <a href="javascript:void(0)" onclick="bukaDetailKarya(<?= $k->id ?>)" class="text-dark text-decoration-none">
                                    <?= htmlspecialchars($k->judul_karya) ?>
                                </a>
                            </h6>

                            <div class="text-muted extra-small mb-3 text-truncate">
                                <i class="bi bi-book me-1 text-primary"></i> <?= htmlspecialchars($k->mapel_nama ?? 'Akademik') ?>
                            </div>

                            <!-- Student Info Footer -->
                            <div class="mt-auto pt-2 border-top d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-2 overflow-hidden">
                                    <?php 
                                    $foto_siswa = (!empty($k->foto_siswa) && file_exists(FCPATH . 'assets/foto_siswa/' . $k->foto_siswa))
                                        ? base_url('assets/foto_siswa/' . $k->foto_siswa)
                                        : base_url('assets/foto_siswa/default.jpg');
                                    ?>
                                    <img src="<?= $foto_siswa ?>" class="student-avatar-mini" alt="<?= htmlspecialchars($k->nama_siswa ?? '') ?>" onerror="this.src='<?= base_url('assets/foto_siswa/default.jpg') ?>'">
                                    <div class="overflow-hidden">
                                        <div class="fw-bold text-dark extra-small text-truncate"><?= htmlspecialchars($k->nama_siswa ?? 'Siswa') ?></div>
                                        <div class="text-muted extra-small" style="font-size: 0.65rem;"><?= htmlspecialchars($k->rombel_nama ?? 'Kelas') ?></div>
                                    </div>
                                </div>

                                <div class="dropdown">
                                    <button class="btn btn-sm btn-light rounded-circle p-0 d-flex align-items-center justify-content-center" style="width: 28px; height: 28px;" data-bs-toggle="dropdown">
                                        <i class="bi bi-three-dots-vertical text-muted"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2" style="border-radius: 14px; font-size: 0.8rem;">
                                        <li>
                                            <a class="dropdown-item rounded-3 py-1.5" href="javascript:void(0)" onclick="bukaDetailKarya(<?= $k->id ?>)">
                                                <i class="bi bi-eye me-2 text-primary"></i> Lihat Detail
                                            </a>
                                        </li>
                                        <?php if ($is_staff): ?>
                                            <li>
                                                <a class="dropdown-item rounded-3 py-1.5" href="javascript:void(0)" onclick="toggleFeaturedKarya(<?= $k->id ?>)">
                                                    <i class="bi bi-star me-2 text-warning"></i> Toggle Featured
                                                </a>
                                            </li>
                                            <li><hr class="dropdown-divider my-1"></li>
                                            <li>
                                                <a class="dropdown-item rounded-3 py-1.5 text-danger" href="javascript:void(0)" onclick="hapusKarya(<?= $k->id ?>)">
                                                    <i class="bi bi-trash me-2"></i> Hapus dari Galeri
                                                </a>
                                            </li>
                                        <?php endif; ?>
                                    </ul>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>

<!-- MODAL PREVIEW DETAIL KARYA -->
<div class="modal fade" id="modalDetailKarya" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-0 bg-light p-4 pb-3">
                <div>
                    <span id="mdl_kategori_badge" class="badge rounded-pill px-3 py-1.5 mb-2 fw-bold" style="font-size:0.72rem;">KATEGORI</span>
                    <h5 class="modal-title fw-bold text-dark outfit mb-0" id="mdl_judul">Judul Karya Siswa</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body p-4 pt-2">
                <!-- Creator & Subject bar -->
                <div class="d-flex align-items-center justify-content-between p-3 rounded-4 bg-light mb-3">
                    <div class="d-flex align-items-center gap-3">
                        <img id="mdl_avatar" src="<?= base_url('assets/foto_siswa/default.jpg') ?>" class="rounded-circle border" style="width: 44px; height: 44px; object-fit: cover;">
                        <div>
                            <div class="fw-bold text-dark" id="mdl_nama_siswa">Nama Siswa</div>
                            <div class="text-muted extra-small" id="mdl_subinfo">NIS &bull; Rombel</div>
                        </div>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold text-primary small" id="mdl_mapel">Mata Pelajaran</div>
                        <div class="text-muted extra-small" id="mdl_guru">Guru Pembimbing</div>
                    </div>
                </div>

                <!-- Preview Media Container -->
                <div id="mdl_media_container" class="mb-4 text-center">
                    <!-- Dynamic Preview (Image / PDF iframe / Link Embed) -->
                </div>

                <!-- Deskripsi / Catatan Jawaban -->
                <div class="mb-3">
                    <h6 class="fw-bold text-dark small text-uppercase mb-2"><i class="bi bi-chat-left-quote text-primary me-2"></i>Rangkuman & Deskripsi Karya</h6>
                    <div class="p-3 rounded-4 bg-light border text-dark" id="mdl_deskripsi" style="font-size: 0.9rem; line-height: 1.7; white-space: pre-wrap; word-break: break-word;"></div>
                </div>

                <!-- Feedback & Nilai -->
                <div id="mdl_feedback_box" class="p-3 rounded-4 bg-warning bg-opacity-10 border border-warning border-opacity-25 mb-3" style="display: none;">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <div class="fw-bold text-dark small"><i class="bi bi-award-fill text-warning me-1"></i> Apresiasi & Catatan Guru</div>
                        <span class="badge bg-warning text-dark fw-bold rounded-pill" id="mdl_skor_badge">Nilai: 100</span>
                    </div>
                    <div class="small text-muted" id="mdl_feedback_text"></div>
                </div>
            </div>

            <div class="modal-footer border-0 bg-light p-3 px-4 d-flex justify-content-between">
                <div id="mdl_external_btn_box"></div>
                <button type="button" class="btn btn-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- SCRIPT HANDLER -->
<script>
function bukaDetailKarya(id) {
    fetch('<?= base_url("karya/ajax_detail/") ?>' + id)
        .then(r => r.json())
        .then(res => {
            if(!res.status) {
                alert(res.message);
                return;
            }
            const d = res.data;
            document.getElementById('mdl_judul').textContent = d.judul_karya;
            document.getElementById('mdl_nama_siswa').textContent = d.nama_siswa || d.siswa_nim;
            document.getElementById('mdl_subinfo').textContent = (d.siswa_nim || '') + ' • ' + (d.rombel_terbaru || d.rombel_nama || 'Kelas');
            document.getElementById('mdl_mapel').textContent = d.mapel_nama || 'Akademik';
            document.getElementById('mdl_guru').textContent = d.guru_nama ? ('Guru: ' + d.guru_nama) : '';
            document.getElementById('mdl_deskripsi').textContent = d.deskripsi || 'Tidak ada deskripsi.';

            // Category badge
            const catBadge = document.getElementById('mdl_kategori_badge');
            catBadge.textContent = d.kategori.toUpperCase().replace('_', ' ');
            catBadge.className = 'badge rounded-pill px-3 py-1.5 mb-2 fw-bold bg-primary text-white';

            // Avatar
            if(d.foto_siswa) {
                document.getElementById('mdl_avatar').src = '<?= base_url("assets/foto_siswa/") ?>' + d.foto_siswa;
            } else {
                document.getElementById('mdl_avatar').src = '<?= base_url("assets/foto_siswa/default.jpg") ?>';
            }

            // Media Container
            const mediaCont = document.getElementById('mdl_media_container');
            const extBtnBox = document.getElementById('mdl_external_btn_box');
            mediaCont.innerHTML = '';
            extBtnBox.innerHTML = '';

            if(d.file_karya) {
                const ext = d.file_karya.split('.').pop().toLowerCase();
                const fileUrl = '<?= base_url("assets/materi_respon/") ?>' + encodeURIComponent(d.file_karya);
                
                if(['jpg', 'jpeg', 'png', 'webp'].includes(ext)) {
                    mediaCont.innerHTML = `<img src="${fileUrl}" class="img-fluid rounded-4 shadow-sm border" style="max-height: 440px; object-fit: contain;">`;
                } else if(ext === 'pdf') {
                    mediaCont.innerHTML = `<iframe src="${fileUrl}#toolbar=0" class="w-100 rounded-4 border shadow-sm" style="height: 480px;"></iframe>`;
                } else {
                    mediaCont.innerHTML = `<div class="p-4 rounded-4 bg-light border"><i class="bi bi-file-earmark-arrow-down display-4 text-primary"></i><p class="mt-2 mb-0 fw-bold">${d.file_karya}</p></div>`;
                }

                extBtnBox.innerHTML = `<a href="${fileUrl}" target="_blank" class="btn btn-outline-primary rounded-pill px-3 fw-bold"><i class="bi bi-download me-1"></i> Unduh / Buka Berkas</a>`;
            }

            if(d.link_eksternal) {
                extBtnBox.innerHTML += `<a href="${d.link_eksternal}" target="_blank" class="btn btn-primary rounded-pill px-3 fw-bold ms-2"><i class="bi bi-box-arrow-up-right me-1"></i> Buka Link Eksternal</a>`;
            }

            // Feedback box
            const fbBox = document.getElementById('mdl_feedback_box');
            if(d.feedback || d.skor) {
                fbBox.style.display = 'block';
                document.getElementById('mdl_skor_badge').textContent = d.skor ? ('Nilai: ' + d.skor) : 'Telah Diapresiasi';
                document.getElementById('mdl_feedback_text').textContent = d.feedback || 'Karya ini telah diapresiasi oleh guru pengampu.';
            } else {
                fbBox.style.display = 'none';
            }

            const modal = new bootstrap.Modal(document.getElementById('modalDetailKarya'));
            modal.show();
        })
        .catch(err => {
            console.error(err);
            alert('Gagal mengambil data detail karya.');
        });
}

function toggleFeaturedKarya(id) {
    const formData = new FormData();
    formData.append('id', id);

    fetch('<?= base_url("karya/ajax_toggle_featured") ?>', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(res => {
        if(res.status) {
            alert(res.message);
            location.reload();
        } else {
            alert(res.message);
        }
    });
}

function hapusKarya(id) {
    if(!confirm('Apakah Anda yakin ingin menghapus karya ini dari galeri inventaris? (File tugas siswa tetap aman)')) {
        return;
    }

    const formData = new FormData();
    formData.append('karya_id', id);

    fetch('<?= base_url("karya/ajax_hapus") ?>', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(res => {
        if(res.status) {
            const card = document.getElementById('card_karya_' + id);
            if(card) card.remove();
        } else {
            alert(res.message);
        }
    });
}
</script>
