<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<!-- HERO / BREADCRUMB SECTION -->
<div class="web-hero-galeri py-4 py-lg-5 text-white position-relative overflow-hidden"
    style="background: linear-gradient(135deg, #001744 0%, #002b80 60%, #064e3b 100%);">
    <div class="position-absolute top-0 end-0 opacity-10 p-5 d-none d-md-block pointer-events-none">
        <i class="bi bi-camera-reels display-1 text-white"></i>
    </div>
    <div class="container-xl position-relative">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2 small">
                <li class="breadcrumb-item"><a href="<?= base_url('web') ?>" class="text-white-50 text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item"><a href="<?= base_url('web/galeri') ?>" class="text-white-50 text-decoration-none">Galeri</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">
                    <?= ($tab_active === 'album') ? 'Album Kegiatan' : 'Galeri Aksi Siswa' ?>
                </li>
            </ol>
        </nav>

        <div class="row align-items-center g-3">
            <div class="col-lg-8">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-white bg-opacity-10 border border-white border-opacity-20 mb-2">
                    <span class="badge bg-warning text-dark rounded-pill px-2 py-1 fw-bold" style="font-size: 0.7rem;">Real-Time</span>
                    <small class="text-white fw-semibold" style="font-size: 0.8rem;">Dokumentasi Pembiasaan & Karakter Peserta Didik</small>
                </div>
                <h1 class="fw-bold mb-2 text-white display-6">Galeri Aksi & Dokumentasi</h1>
                <p class="text-white-50 mb-0" style="max-width: 650px; font-size: 0.95rem;">
                    Jendela visual keterlibatan aktif siswa SMAN 4 Tasikmalaya dalam aksi nyata peduli lingkungan (Aksi Ekologi), kedermawanan sosial (Infak Poe Ibu), serta pembiasaan karakter positif setiap hari.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <!-- Nav Tabs Pill Switcher -->
                <div class="d-inline-flex p-1 bg-white bg-opacity-10 rounded-pill border border-white border-opacity-20 shadow-sm">
                    <a href="<?= base_url('web/galeri?tab=aksi') ?>"
                        class="btn btn-sm rounded-pill px-3 py-2 fw-bold <?= ($tab_active === 'aksi') ? 'btn-warning text-dark shadow' : 'text-white' ?>"
                        style="font-size: 0.85rem;">
                        <i class="bi bi-stars me-1"></i> Aksi Siswa
                    </a>
                    <a href="<?= base_url('web/galeri?tab=album') ?>"
                        class="btn btn-sm rounded-pill px-3 py-2 fw-bold <?= ($tab_active === 'album') ? 'btn-warning text-dark shadow' : 'text-white' ?>"
                        style="font-size: 0.85rem;">
                        <i class="bi bi-images me-1"></i> Album Sekolah
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Styling Galeri Aksi Siswa */
    .stat-aksi-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid rgba(0, 35, 102, 0.08);
        padding: 16px 20px;
        box-shadow: 0 4px 15px rgba(0, 35, 102, 0.04);
        transition: all 0.3s ease;
    }
    .stat-aksi-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 35, 102, 0.08);
    }

    /* Grid Kartu Foto Persegi (Collage Grid) */
    .galeri-grid-item {
        position: relative;
        aspect-ratio: 1 / 1;
        border-radius: 14px;
        overflow: hidden;
        cursor: pointer;
        background-color: #f1f5f9;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
        transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.3s ease;
    }
    .galeri-grid-item:hover {
        transform: translateY(-4px) scale(1.02);
        box-shadow: 0 12px 28px rgba(0, 23, 68, 0.18);
        z-index: 2;
    }
    .galeri-grid-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    .galeri-grid-item:hover img {
        transform: scale(1.08);
    }
    
    /* Overlay Keterangan Foto */
    .galeri-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(0,0,0,0.1) 0%, rgba(0,0,0,0) 40%, rgba(0,0,0,0.85) 100%);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 10px 12px;
        color: #ffffff;
        pointer-events: none;
        transition: background 0.3s ease;
    }
    .galeri-grid-item:hover .galeri-overlay {
        background: linear-gradient(180deg, rgba(0,0,0,0.2) 0%, rgba(0,0,0,0.1) 30%, rgba(0,0,0,0.92) 100%);
    }

    /* Badge Pojok Kartu */
    .badge-aksi-pill {
        backdrop-filter: blur(8px);
        font-size: 0.68rem;
        font-weight: 700;
        padding: 4px 8px;
        border-radius: 50px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    }

    /* Filter Toolbar Sticky */
    .filter-aksi-wrapper {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid rgba(0, 35, 102, 0.1);
        box-shadow: 0 6px 20px rgba(0, 35, 102, 0.06);
        padding: 14px 20px;
        margin-top: -30px;
        position: relative;
        z-index: 10;
    }

    /* Lightbox Modal Custom */
    .modal-lightbox-photo {
        max-height: 75vh;
        width: auto;
        max-width: 100%;
        object-fit: contain;
        border-radius: 12px;
        margin: 0 auto;
        display: block;
        box-shadow: 0 10px 30px rgba(0,0,0,0.4);
    }
</style>

<div class="py-4 bg-light min-vh-100">
    <div class="container-xl">

        <?php if ($tab_active === 'aksi'): ?>
            <!-- ========================================== -->
            <!-- TAB 1: GALERI AKSI SISWA (REAL-TIME) -->
            <!-- ========================================== -->

            <!-- FILTER TOOLBAR (FLOATING) -->
            <div class="filter-aksi-wrapper mb-4">
                <form id="formFilterAksi" method="GET" action="<?= base_url('web/galeri') ?>" class="row g-2 align-items-center">
                    <input type="hidden" name="tab" value="aksi">
                    
                    <!-- Kategori Pills -->
                    <div class="col-12 col-lg-4">
                        <div class="btn-group w-100 p-1 bg-light rounded-pill border" role="group">
                            <input type="radio" class="btn-check" name="kategori" id="kat_all" value="all" <?= ($filters['kategori'] === 'all') ? 'checked' : '' ?> onchange="applyFilterLive()">
                            <label class="btn btn-sm rounded-pill fw-bold" for="kat_all" style="font-size: 0.78rem;">Semua</label>

                            <input type="radio" class="btn-check" name="kategori" id="kat_ekologi" value="ekologi" <?= ($filters['kategori'] === 'ekologi') ? 'checked' : '' ?> onchange="applyFilterLive()">
                            <label class="btn btn-sm rounded-pill fw-bold text-success" for="kat_ekologi" style="font-size: 0.78rem;">
                                <i class="bi bi-tree-fill me-1"></i>Ekologi
                            </label>

                            <input type="radio" class="btn-check" name="kategori" id="kat_infak" value="infak" <?= ($filters['kategori'] === 'infak') ? 'checked' : '' ?> onchange="applyFilterLive()">
                            <label class="btn btn-sm rounded-pill fw-bold text-danger" for="kat_infak" style="font-size: 0.78rem;">
                                <i class="bi bi-heart-fill me-1"></i>Infak
                            </label>
                        </div>
                    </div>

                    <!-- Dropdown Kelas -->
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white border-end-0 text-muted rounded-start-pill ps-3">
                                <i class="bi bi-mortarboard"></i>
                            </span>
                            <select name="rombel_id" id="filterRombel" class="form-select border-start-0 rounded-end-pill fw-semibold" onchange="applyFilterLive()">
                                <option value="all">Semua Kelas</option>
                                <?php foreach ($rombel_list as $r): ?>
                                    <option value="<?= $r->rombel_id ?>" <?= ($filters['rombel_id'] == $r->rombel_id) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($r->rombel_nama) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Input Tanggal -->
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white border-end-0 text-muted rounded-start-pill ps-3">
                                <i class="bi bi-calendar3"></i>
                            </span>
                            <input type="date" name="tanggal" id="filterTanggal" class="form-control border-start-0 rounded-end-pill fw-semibold"
                                value="<?= htmlspecialchars($filters['tanggal']) ?>" placeholder="Pilih Tanggal" onchange="applyFilterLive()">
                        </div>
                    </div>

                    <!-- Cari Nama Siswa -->
                    <div class="col-12 col-md-4 col-lg-3">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white border-end-0 text-muted rounded-start-pill ps-3">
                                <i class="bi bi-search"></i>
                            </span>
                            <input type="text" name="q" id="filterKeyword" class="form-control border-start-0 rounded-end-pill"
                                value="<?= htmlspecialchars($filters['q']) ?>" placeholder="Cari nama siswa..." autocomplete="off">
                            <?php if (!empty($filters['tanggal']) || !empty($filters['rombel_id']) || !empty($filters['q']) || $filters['kategori'] !== 'all'): ?>
                                <a href="<?= base_url('web/galeri?tab=aksi') ?>" class="btn btn-light border-start rounded-pill ms-1" title="Reset Filter">
                                    <i class="bi bi-x-circle text-danger"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>
            </div>

            <!-- STATISTIK RINGKAS CARDS -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="stat-aksi-card d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary" style="width: 44px; height: 44px; flex-shrink: 0;">
                            <i class="bi bi-camera-fill fs-5"></i>
                        </div>
                        <div>
                            <div class="fw-bold fs-5 text-dark lh-1" id="statTotalAksi"><?= number_format($stats_aksi['total_aksi'], 0, ',', '.') ?></div>
                            <small class="text-muted extra-small">Total Aksi Terverifikasi</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-aksi-card d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success" style="width: 44px; height: 44px; flex-shrink: 0;">
                            <i class="bi bi-tree-fill fs-5"></i>
                        </div>
                        <div>
                            <div class="fw-bold fs-5 text-success lh-1"><?= number_format($stats_aksi['total_ekologi'], 0, ',', '.') ?></div>
                            <small class="text-muted extra-small">Aksi Peduli Lingkungan</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-aksi-card d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center bg-danger bg-opacity-10 text-danger" style="width: 44px; height: 44px; flex-shrink: 0;">
                            <i class="bi bi-heart-fill fs-5"></i>
                        </div>
                        <div>
                            <div class="fw-bold fs-5 text-danger lh-1"><?= number_format($stats_aksi['total_infak'], 0, ',', '.') ?></div>
                            <small class="text-muted extra-small">Gerakan Infak Poe Ibu</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-aksi-card d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center bg-warning bg-opacity-10 text-warning" style="width: 44px; height: 44px; flex-shrink: 0;">
                            <i class="bi bi-people-fill fs-5"></i>
                        </div>
                        <div>
                            <div class="fw-bold fs-5 text-dark lh-1">34 Rombel</div>
                            <small class="text-muted extra-small">Seluruh Kelas X - XII</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TANGGAL POPULER QUICK FILTER PILLS -->
            <?php if (!empty($tanggal_list)): ?>
                <div class="d-flex align-items-center gap-2 overflow-x-auto pb-2 mb-3" style="scrollbar-width: thin;">
                    <span class="small text-muted fw-bold text-nowrap"><i class="bi bi-clock-history me-1"></i>Tanggal Aksi:</span>
                    <button type="button" class="btn btn-sm rounded-pill px-3 py-1 fw-bold text-nowrap <?= empty($filters['tanggal']) ? 'btn-primary' : 'btn-light border' ?>"
                        onclick="setQuickDate('')">
                        Semua Tanggal
                    </button>
                    <?php foreach (array_slice($tanggal_list, 0, 7) as $tgl): ?>
                        <button type="button" class="btn btn-sm rounded-pill px-3 py-1 fw-semibold text-nowrap <?= ($filters['tanggal'] == $tgl->tanggal) ? 'btn-primary' : 'btn-white border bg-white' ?>"
                            onclick="setQuickDate('<?= $tgl->tanggal ?>')">
                            <?= date('d M Y', strtotime($tgl->tanggal)) ?> <span class="badge bg-secondary rounded-pill ms-1"><?= $tgl->total ?></span>
                        </button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- STATUS INFORMASI HASIL -->
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="small text-muted">
                    Menampilkan <strong class="text-primary" id="textTotalTampil"><?= count($galeri_aksi) ?></strong> foto aksi siswa
                    <?php if (!empty($filters['tanggal'])): ?>
                        pada tanggal <strong><?= date('d M Y', strtotime($filters['tanggal'])) ?></strong>
                    <?php endif; ?>
                    <?php if (!empty($filters['q'])): ?>
                        pencarian "<em><?= htmlspecialchars($filters['q']) ?></em>"
                    <?php endif; ?>
                </div>
                <div class="small text-muted d-none d-md-block">
                    <i class="bi bi-info-circle me-1"></i> Klik foto untuk melihat detail aksi
                </div>
            </div>

            <!-- GRID FOTO AKSI SISWA -->
            <div id="gridGaleriAksi" class="row g-2 g-md-3">
                <?php if (empty($galeri_aksi)): ?>
                    <div class="col-12 py-5 text-center">
                        <div class="py-5 bg-white rounded-4 shadow-sm border p-4">
                            <i class="bi bi-camera-fill text-muted display-3 opacity-25"></i>
                            <h5 class="fw-bold text-muted mt-3">Belum Ada Foto Aksi</h5>
                            <p class="text-muted small mb-3">Tidak ditemukan dokumentasi aksi siswa pada kriteria filter yang Anda pilih.</p>
                            <a href="<?= base_url('web/galeri?tab=aksi') ?>" class="btn btn-outline-primary btn-sm rounded-pill px-4 fw-bold">
                                <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Filter
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <?php foreach ($galeri_aksi as $index => $item): ?>
                        <div class="col-6 col-md-4 col-lg-3 col-xl-2 galeri-col-item" data-index="<?= $index ?>">
                            <div class="galeri-grid-item" onclick="openLightboxIndex(<?= $index ?>)">
                                <img src="<?= $item['url'] ?>"
                                    alt="<?= htmlspecialchars($item['nama']) ?>"
                                    loading="lazy"
                                    onerror="if(this.src!=='<?= $item['fallback_url'] ?>'){this.src='<?= $item['fallback_url'] ?>';}">
                                
                                <div class="galeri-overlay">
                                    <!-- Top Bar: Badge Tipe -->
                                    <div class="d-flex justify-content-between align-items-center w-100">
                                        <span class="badge-aksi-pill bg-<?= $item['badge_color'] ?> text-white">
                                            <i class="bi <?= $item['badge_icon'] ?> me-1"></i><?= $item['label_tipe'] ?>
                                        </span>
                                        <span class="badge-aksi-pill bg-dark bg-opacity-60 text-white" style="font-size: 0.62rem;">
                                            <?= $item['tanggal_formatted'] ?>
                                        </span>
                                    </div>

                                    <!-- Bottom Info -->
                                    <div class="w-100 text-truncate">
                                        <h6 class="fw-bold mb-0 text-white text-truncate" style="font-size: 0.82rem; text-shadow: 0 1px 3px rgba(0,0,0,0.8);">
                                            <?= htmlspecialchars($item['nama']) ?>
                                        </h6>
                                        <div class="extra-small text-white-50 text-truncate" style="font-size: 0.72rem;">
                                            <?= htmlspecialchars($item['rombel']) ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- BUTTON LOAD MORE -->
            <div class="text-center mt-4 pt-2 mb-5">
                <button type="button" id="btnLoadMore" class="btn btn-white border rounded-pill px-4 py-2 shadow-sm fw-bold text-primary"
                    style="display: <?= ($total_aksi_filtered > count($galeri_aksi)) ? 'inline-flex' : 'none' ?>; align-items: center; gap: 8px;"
                    onclick="loadMoreAksi()">
                    <span id="spinnerLoadMore" class="spinner-border spinner-border-sm d-none" role="status"></span>
                    <i class="bi bi-chevron-down" id="iconLoadMore"></i>
                    <span>Muat Lebih Banyak Foto</span>
                </button>
            </div>

        <?php else: ?>
            <!-- ========================================== -->
            <!-- TAB 2: ALBUM FOTO SEKOLAH (GOOGLE PHOTOS) -->
            <!-- ========================================== -->
            <div class="row g-4 mt-2 mb-5">
                <?php if (empty($galeri_list)): ?>
                    <div class="col-12 py-5 text-center">
                        <div class="py-5 bg-white rounded-4 shadow-sm border p-4">
                            <i class="bi bi-images text-muted display-3 opacity-25"></i>
                            <h5 class="fw-bold text-muted mt-3">Belum Ada Album Foto</h5>
                            <p class="text-muted small">Album kegiatan resmi sekolah belum tersedia saat ini.</p>
                        </div>
                    </div>
                <?php else: ?>
                    <?php foreach ($galeri_list as $g): ?>
                        <div class="col-lg-4 col-md-6">
                            <div class="web-card h-100 p-4 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1" style="font-size: 0.75rem;">
                                            <i class="bi bi-calendar-event me-1"></i> <?= date('d M Y', strtotime($g->tanggal_kegiatan)) ?>
                                        </span>
                                        <small class="text-muted" style="font-size: 0.75rem;">
                                            <i class="bi bi-person me-1"></i> <?= htmlspecialchars($g->created_by ?: 'Humas Patas') ?>
                                        </small>
                                    </div>
                                    <h5 class="fw-bold text-dark mb-3" style="font-size: 1.05rem; line-height: 1.4;">
                                        <?= htmlspecialchars($g->judul) ?>
                                    </h5>
                                </div>
                                <?php if (!empty($g->link)): ?>
                                    <div class="pt-3 border-top mt-auto">
                                        <a href="<?= htmlspecialchars($g->link) ?>" target="_blank"
                                            class="btn btn-outline-primary btn-sm rounded-pill w-100 fw-bold py-2 d-flex align-items-center justify-content-center gap-2">
                                            <i class="bi bi-google"></i>
                                            <span>Buka Album Google Photos</span>
                                            <i class="bi bi-box-arrow-up-right small"></i>
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>

    </div>
</div>

<!-- ========================================== -->
<!-- LIGHTBOX MODAL (PREVIEW FOTO DETAIL) -->
<!-- ========================================== -->
<div class="modal fade" id="modalLightboxAksi" tabindex="-1" aria-hidden="true" style="backdrop-filter: blur(5px);">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden bg-dark text-white">
            <div class="modal-header border-0 bg-black bg-opacity-40 py-2 px-3 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <span id="lbBadge" class="badge rounded-pill bg-success fw-bold px-3 py-1" style="font-size: 0.75rem;">
                        Aksi Ekologi
                    </span>
                    <span id="lbTanggal" class="small text-white-50"></span>
                </div>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body p-0 position-relative bg-black d-flex align-items-center justify-content-center" style="min-height: 380px;">
                <img id="lbImage" src="" alt="Foto Aksi Siswa" class="modal-lightbox-photo img-fluid">
                
                <!-- Navigation Prev/Next Overlay Buttons -->
                <button type="button" class="btn btn-dark bg-opacity-50 text-white rounded-circle position-absolute start-0 top-50 translate-middle-y ms-3 d-flex align-items-center justify-content-center shadow"
                    style="width: 44px; height: 44px; z-index: 5;" onclick="prevLightboxPhoto()">
                    <i class="bi bi-chevron-left fs-5"></i>
                </button>
                <button type="button" class="btn btn-dark bg-opacity-50 text-white rounded-circle position-absolute end-0 top-50 translate-middle-y me-3 d-flex align-items-center justify-content-center shadow"
                    style="width: 44px; height: 44px; z-index: 5;" onclick="nextLightboxPhoto()">
                    <i class="bi bi-chevron-right fs-5"></i>
                </button>
            </div>

            <div class="modal-footer border-0 bg-dark p-3 p-md-4 d-block">
                <div class="d-flex align-items-start justify-content-between gap-3">
                    <div class="flex-grow-1">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <h5 id="lbNama" class="fw-bold text-white mb-0 fs-5"></h5>
                            <span id="lbRombel" class="badge bg-warning text-dark rounded-pill px-2 py-0 fw-bold"></span>
                        </div>
                        <p id="lbDetail" class="text-white-50 small mb-2"></p>
                        <div id="lbRefleksiBox" class="p-2 rounded-3 bg-white bg-opacity-10 border border-white border-opacity-10 extra-small text-light d-none">
                            <i class="bi bi-quote text-warning me-1"></i><span id="lbRefleksi"></span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <a id="lbDownloadBtn" href="" target="_blank" download class="btn btn-sm btn-outline-light rounded-pill px-3 fw-bold" title="Buka Gambar Resolusi Penuh">
                            <i class="bi bi-arrows-fullscreen me-1"></i> Buka Full
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JAVASCRIPT LOGIC UNTUK GALERI AKSI -->
<script>
    // Inisialisasi data galeri aksi dari PHP
    let galeriData = <?= json_encode(!empty($galeri_aksi) ? $galeri_aksi : []) ?>;
    let currentLightboxIdx = 0;
    let currentOffset = <?= count($galeri_aksi) ?>;
    const limitPerBatch = 24;
    let isLoadingMore = false;

    // Instance Lightbox Bootstrap
    let modalLbInstance = null;
    document.addEventListener('DOMContentLoaded', function() {
        const lbEl = document.getElementById('modalLightboxAksi');
        if (lbEl) {
            modalLbInstance = new bootstrap.Modal(lbEl);
        }

        // Live Search debouncing
        const kwInput = document.getElementById('filterKeyword');
        if (kwInput) {
            let debounceTimer;
            kwInput.addEventListener('input', function() {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => {
                    document.getElementById('formFilterAksi').submit();
                }, 600);
            });
        }
    });

    // Quick Date setter
    function setQuickDate(dateVal) {
        document.getElementById('filterTanggal').value = dateVal;
        document.getElementById('formFilterAksi').submit();
    }

    // Live trigger filter on change
    function applyFilterLive() {
        document.getElementById('formFilterAksi').submit();
    }

    // Buka Lightbox berdasarkan index
    function openLightboxIndex(idx) {
        if (!galeriData || !galeriData[idx]) return;
        currentLightboxIdx = idx;
        renderLightboxItem(galeriData[idx]);
        if (modalLbInstance) modalLbInstance.show();
    }

    // Render data item pada lightbox
    function renderLightboxItem(item) {
        const imgEl = document.getElementById('lbImage');
        imgEl.src = item.url;
        imgEl.onerror = function() {
            if (this.src !== item.fallback_url) {
                this.src = item.fallback_url;
            }
        };

        document.getElementById('lbNama').innerText = item.nama;
        document.getElementById('lbRombel').innerText = item.rombel;
        document.getElementById('lbTanggal').innerText = item.tanggal_formatted;
        document.getElementById('lbDetail').innerText = item.detail;

        const badgeEl = document.getElementById('lbBadge');
        badgeEl.className = 'badge rounded-pill px-3 py-1 fw-bold bg-' + item.badge_color;
        badgeEl.innerHTML = `<i class="bi ${item.badge_icon} me-1"></i> ${item.label_tipe}`;

        const reflBox = document.getElementById('lbRefleksiBox');
        const reflText = document.getElementById('lbRefleksi');
        if (item.refleksi && item.refleksi.trim() !== '') {
            reflText.innerText = item.refleksi;
            reflBox.classList.remove('d-none');
        } else {
            reflBox.classList.add('d-none');
        }

        document.getElementById('lbDownloadBtn').href = item.url;
    }

    function prevLightboxPhoto() {
        if (currentLightboxIdx > 0) {
            currentLightboxIdx--;
        } else {
            currentLightboxIdx = galeriData.length - 1;
        }
        renderLightboxItem(galeriData[currentLightboxIdx]);
    }

    function nextLightboxPhoto() {
        if (currentLightboxIdx < galeriData.length - 1) {
            currentLightboxIdx++;
        } else {
            currentLightboxIdx = 0;
        }
        renderLightboxItem(galeriData[currentLightboxIdx]);
    }

    // Keyboard navigation (Panah kiri / kanan)
    document.addEventListener('keydown', function(e) {
        const lbEl = document.getElementById('modalLightboxAksi');
        if (lbEl && lbEl.classList.contains('show')) {
            if (e.key === 'ArrowLeft') prevLightboxPhoto();
            if (e.key === 'ArrowRight') nextLightboxPhoto();
        }
    });

    // Load More Aksi via AJAX
    function loadMoreAksi() {
        if (isLoadingMore) return;
        isLoadingMore = true;

        const btn = document.getElementById('btnLoadMore');
        const spinner = document.getElementById('spinnerLoadMore');
        const icon = document.getElementById('iconLoadMore');

        spinner.classList.remove('d-none');
        icon.classList.add('d-none');
        btn.disabled = true;

        const form = document.getElementById('formFilterAksi');
        const formData = new FormData(form);
        const params = new URLSearchParams(formData);
        params.set('offset', currentOffset);
        params.set('limit', limitPerBatch);

        fetch(`<?= base_url('web/api_galeri_aksi') ?>?${params.toString()}`)
            .then(res => res.json())
            .then(res => {
                if (res.status && res.data && res.data.length > 0) {
                    const grid = document.getElementById('gridGaleriAksi');
                    const startIdx = galeriData.length;

                    res.data.forEach((item, i) => {
                        const globalIdx = startIdx + i;
                        galeriData.push(item);

                        const col = document.createElement('div');
                        col.className = 'col-6 col-md-4 col-lg-3 col-xl-2 galeri-col-item';
                        col.innerHTML = `
                            <div class="galeri-grid-item" onclick="openLightboxIndex(${globalIdx})">
                                <img src="${item.url}" alt="${item.nama}" loading="lazy" onerror="if(this.src!=='${item.fallback_url}'){this.src='${item.fallback_url}';}">
                                <div class="galeri-overlay">
                                    <div class="d-flex justify-content-between align-items-center w-100">
                                        <span class="badge-aksi-pill bg-${item.badge_color} text-white">
                                            <i class="bi ${item.badge_icon} me-1"></i>${item.label_tipe}
                                        </span>
                                        <span class="badge-aksi-pill bg-dark bg-opacity-60 text-white" style="font-size: 0.62rem;">
                                            ${item.tanggal_formatted}
                                        </span>
                                    </div>
                                    <div class="w-100 text-truncate">
                                        <h6 class="fw-bold mb-0 text-white text-truncate" style="font-size: 0.82rem; text-shadow: 0 1px 3px rgba(0,0,0,0.8);">
                                            ${item.nama}
                                        </h6>
                                        <div class="extra-small text-white-50 text-truncate" style="font-size: 0.72rem;">
                                            ${item.rombel}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                        grid.appendChild(col);
                    });

                    currentOffset += res.data.length;
                    document.getElementById('textTotalTampil').innerText = galeriData.length;

                    if (!res.has_more) {
                        btn.style.display = 'none';
                    }
                } else {
                    btn.style.display = 'none';
                }
            })
            .catch(err => {
                console.error('Gagal memuat foto aksi:', err);
            })
            .finally(() => {
                isLoadingMore = false;
                spinner.classList.add('d-none');
                icon.classList.remove('d-none');
                btn.disabled = false;
            });
    }
</script>
