<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<!-- ==========================================
     HERO SUBPAGE HEADER
     ========================================== -->
<section class="position-relative text-white py-5"
    style="background: linear-gradient(135deg, #001744 0%, #002366 50%, #0a3891 100%); overflow: hidden;">
    <!-- Background Elements -->
    <div class="position-absolute top-0 end-0 rounded-circle"
        style="width: 400px; height: 400px; background: radial-gradient(circle, rgba(245, 158, 11, 0.15) 0%, transparent 70%); filter: blur(40px); transform: translate(30%, -30%); pointer-events: none;">
    </div>
    <div class="position-absolute bottom-0 start-0 rounded-circle"
        style="width: 300px; height: 300px; background: radial-gradient(circle, rgba(255, 255, 255, 0.08) 0%, transparent 70%); filter: blur(30px); transform: translate(-30%, 30%); pointer-events: none;">
    </div>

    <div class="container-xl position-relative py-3">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb small mb-0" style="background: transparent;">
                <li class="breadcrumb-item">
                    <a href="<?= base_url() ?>" class="text-white-50 text-decoration-none">
                        <i class="bi bi-house-door-fill me-1"></i> Beranda
                    </a>
                </li>
                <li class="breadcrumb-item">
                    <a href="<?= base_url('web/profil') ?>" class="text-white-50 text-decoration-none">Layanan Sekolah</a>
                </li>
                <li class="breadcrumb-item active text-warning fw-semibold" aria-current="page">E-Kantin Digital</li>
            </ol>
        </nav>

        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-3"
                    style="background: rgba(245, 158, 11, 0.18); border: 1px solid rgba(245, 158, 11, 0.35);">
                    <i class="bi bi-shop text-warning"></i>
                    <span class="small fw-semibold text-warning">Layanan Digital Sehat Bebas Antre</span>
                </div>
                <h1 class="display-5 fw-bold mb-3" style="font-family: 'Outfit', sans-serif; letter-spacing: -0.5px;">
                    E-Kantin Sehat Digital <span class="text-warning">SMAN 4</span>
                </h1>
                <p class="lead text-light opacity-90 mb-4" style="max-width: 650px; font-size: 1.05rem; line-height: 1.6;">
                    Pesan aneka menu makanan dan minuman higienis, sehat, dan lezat secara online. Praktis, bebas antre, dan terintegrasi langsung dengan kartu <strong>E-Money Siswa PATAS</strong>.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <span class="badge bg-white bg-opacity-10 text-white border border-white border-opacity-25 px-3 py-2 rounded-pill small">
                        <i class="bi bi-shield-check text-success me-1"></i> 100% Halal & Higienis
                    </span>
                    <span class="badge bg-white bg-opacity-10 text-white border border-white border-opacity-25 px-3 py-2 rounded-pill small">
                        <i class="bi bi-lightning-charge text-warning me-1"></i> Tanpa Perlu Antre
                    </span>
                    <span class="badge bg-white bg-opacity-10 text-white border border-white border-opacity-25 px-3 py-2 rounded-pill small">
                        <i class="bi bi-credit-card-2-front text-info me-1"></i> Pembayaran E-Money Otomatis
                    </span>
                </div>
            </div>

            <div class="col-lg-4 text-center text-lg-end">
                <div class="d-inline-block p-4 rounded-4 shadow-lg text-center position-relative"
                    style="background: rgba(255, 255, 255, 0.08); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.15); max-width: 320px;">
                    <div class="d-inline-flex align-items-center justify-content-center bg-warning text-dark rounded-circle mb-3 shadow-sm"
                        style="width: 64px; height: 64px; font-size: 1.8rem;">
                        <i class="bi bi-cup-hot-fill"></i>
                    </div>
                    <h5 class="fw-bold mb-1 text-white">Buka Setiap Hari Sekolah</h5>
                    <p class="small text-white-50 mb-3">Istirahat I: 09.30 - 10.00 WIB<br>Istirahat II: 12.00 - 12.45 WIB</p>
                    <button type="button" class="btn btn-warning rounded-pill px-4 py-2 fw-bold w-100 shadow-sm"
                        data-bs-toggle="modal" data-bs-target="#modalPanduanKantin">
                        <i class="bi bi-info-circle-fill me-1"></i> Panduan Pemesanan
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================
     SESSION STATUS & ACTION WIDGET
     ========================================== -->
<section class="py-4 bg-light border-bottom">
    <div class="container-xl">
        <?php if ($is_siswa && $siswa): ?>
            <!-- CARD STATUS SESI SISWA AKTIF -->
            <div class="card border-0 rounded-4 shadow-sm overflow-hidden"
                style="background: linear-gradient(135deg, #ffffff 0%, #fffdf5 100%); border: 1px solid rgba(245, 158, 11, 0.3) !important;">
                <div class="card-body p-4">
                    <div class="row align-items-center g-3">
                        <div class="col-md-5 d-flex align-items-center gap-3">
                            <div class="rounded-circle bg-warning text-dark fw-bold d-flex align-items-center justify-content-center shadow-sm flex-shrink-0"
                                style="width: 54px; height: 54px; font-size: 1.4rem;">
                                <?= strtoupper(substr($siswa['nama'], 0, 1)) ?>
                            </div>
                            <div>
                                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1 rounded-pill small mb-1">
                                    <i class="bi bi-check-circle-fill me-1"></i> Sesi Siswa Aktif
                                </span>
                                <h5 class="fw-bold text-dark mb-0 text-truncate" style="max-width: 280px;">
                                    <?= htmlspecialchars($siswa['nama']) ?>
                                </h5>
                                <small class="text-muted">
                                    NIS: <strong class="text-dark"><?= htmlspecialchars($siswa['nim']) ?></strong> | Kelas: <?= htmlspecialchars($siswa['rombel_nama'] ?? 'Siswa PATAS') ?>
                                </small>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="p-3 rounded-3 shadow-xs d-flex align-items-center justify-content-between"
                                style="background: rgba(245, 158, 11, 0.1); border: 1px solid rgba(245, 158, 11, 0.25);">
                                <div>
                                    <span class="text-muted small d-block mb-1">Saldo Kartu E-Money</span>
                                    <h4 class="fw-bold text-dark mb-0" id="displaySaldoHeader">
                                        Rp <?= number_format($saldo, 0, ',', '.') ?>
                                    </h4>
                                </div>
                                <div class="bg-warning text-dark rounded-circle p-2 d-flex align-items-center justify-content-center"
                                    style="width: 42px; height: 42px;">
                                    <i class="bi bi-wallet2 fs-5"></i>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 d-flex flex-wrap gap-2 justify-content-md-end">
                            <button type="button" class="btn btn-warning rounded-pill px-3 py-2 fw-bold shadow-sm d-flex align-items-center gap-2"
                                data-bs-toggle="modal" data-bs-target="#modalCartKantin">
                                <i class="bi bi-cart3 fs-6"></i>
                                <span>Keranjang</span>
                                <span class="badge bg-dark rounded-pill cart-count-badge"><?= $cart_count ?></span>
                            </button>
                            <button type="button" class="btn btn-outline-secondary rounded-pill px-3 py-2 fw-semibold d-flex align-items-center gap-1"
                                data-bs-toggle="modal" data-bs-target="#modalRiwayatKantin" title="Riwayat Pembelian Terakhir">
                                <i class="bi bi-clock-history"></i>
                            </button>
                            <button type="button" class="btn btn-light rounded-pill px-3 py-2 text-danger border fw-semibold btn-kantin-logout"
                                title="Tutup Sesi Siswa">
                                <i class="bi bi-box-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        <?php elseif ($is_admin): ?>
            <!-- CARD STATUS PETUGAS KANTIN / ADMIN -->
            <div class="card border-0 rounded-4 shadow-sm overflow-hidden"
                style="background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); border: 1px solid rgba(22, 163, 74, 0.3) !important;">
                <div class="card-body p-4 d-flex flex-column flex-md-row align-items-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center shadow-sm flex-shrink-0"
                            style="width: 52px; height: 52px; font-size: 1.3rem;">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <div>
                            <span class="badge bg-success text-white px-2 py-1 rounded-pill small mb-1">
                                Sesi Petugas Aktif: <?= strtoupper($user_level) ?>
                            </span>
                            <h5 class="fw-bold text-dark mb-0">Panel Pengelola E-Kantin SMAN 4</h5>
                            <small class="text-muted">Anda memiliki otorisasi untuk mengelola stok menu, penjualan, dan stok opname kasir.</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <a href="<?= base_url('kantin/admin') ?>" class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-sm d-flex align-items-center gap-2">
                            <i class="bi bi-gear-wide-connected"></i> Buka Panel Admin Kantin
                        </a>
                        <button type="button" class="btn btn-outline-danger rounded-pill px-3 py-2 fw-semibold btn-kantin-logout">
                            <i class="bi bi-box-arrow-right me-1"></i> Keluar
                        </button>
                    </div>
                </div>
            </div>

        <?php else: ?>
            <!-- BANNER GUEST / BELUM AKTIFKAN SESI -->
            <div class="card border-0 rounded-4 shadow-sm overflow-hidden"
                style="background: linear-gradient(135deg, #ffffff 0%, #f8faff 100%); border: 1px solid rgba(0, 35, 102, 0.12) !important;">
                <div class="card-body p-4">
                    <div class="row align-items-center g-3">
                        <div class="col-lg-8 d-flex align-items-center gap-3">
                            <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center shadow-sm flex-shrink-0"
                                style="width: 54px; height: 54px; font-size: 1.5rem;">
                                <i class="bi bi-key-fill text-warning"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold text-dark mb-1">Jelajahi Menu Kantin & Aktifkan Sesi</h5>
                                <p class="text-muted small mb-0" style="max-width: 600px; line-height: 1.5;">
                                    Anda dapat melihat seluruh daftar menu makanan, minuman, dan ketersediaan stok di bawah ini secara bebas. 
                                    Untuk <strong>memesan makanan dengan saldo E-Money</strong> atau <strong>masuk panel petugas kantin</strong>, silakan aktifkan sesi Anda.
                                </p>
                            </div>
                        </div>
                        <div class="col-lg-4 d-flex justify-content-lg-end gap-2 flex-wrap">
                            <button type="button" class="btn btn-warning rounded-pill px-4 py-2 fw-bold shadow-sm d-flex align-items-center gap-2"
                                data-bs-toggle="modal" data-bs-target="#modalLoginKantin">
                                <i class="bi bi-box-arrow-in-right"></i> Masuk / Aktifkan Sesi
                            </button>
                            <button type="button" class="btn btn-outline-primary rounded-pill px-3 py-2 fw-semibold"
                                data-bs-toggle="modal" data-bs-target="#modalPanduanKantin">
                                <i class="bi bi-question-circle me-1"></i> Cara Kerja
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- ==========================================
     CATALOG SECTION (SEARCH & CATEGORIES)
     ========================================== -->
<section class="py-5" style="background-color: #f8fafc; min-height: 600px;">
    <div class="container-xl">
        <!-- Search and Filter Bar -->
        <div class="row g-3 align-items-center justify-content-between mb-4">
            <!-- Search Form -->
            <div class="col-lg-5 col-md-6">
                <form action="<?= base_url('kantin') ?>" method="get" class="position-relative">
                    <?php if (!empty($kategori_aktif)): ?>
                        <input type="hidden" name="kategori" value="<?= htmlspecialchars($kategori_aktif) ?>">
                    <?php endif; ?>
                    <input type="text" name="q" class="form-control rounded-pill pe-5 py-2 ps-4 border-1 shadow-sm"
                        placeholder="Cari makanan, minuman, camilan..." value="<?= htmlspecialchars($search_query ?? '') ?>"
                        style="border-color: #cbd5e1; font-size: 0.92rem;">
                    <button type="submit" class="btn position-absolute top-50 end-0 translate-middle-y me-2 rounded-circle p-1 text-primary"
                        style="width: 32px; height: 32px;">
                        <i class="bi bi-search"></i>
                    </button>
                </form>
            </div>

            <!-- Total Menu Indicator -->
            <div class="col-lg-7 col-md-6 text-md-end text-muted small">
                Menampilkan <strong class="text-dark"><?= count($barang) ?> menu</strong> tersedia
                <?php if (!empty($kategori_aktif)): ?>
                    dalam kategori <span class="badge bg-warning text-dark"><?= htmlspecialchars($kategori_aktif) ?></span>
                <?php endif; ?>
                <?php if (!empty($search_query)): ?>
                    dengan kata kunci "<span class="text-primary fw-bold"><?= htmlspecialchars($search_query) ?></span>"
                    <a href="<?= base_url('kantin') ?>" class="text-danger ms-2 text-decoration-none small">
                        <i class="bi bi-x-circle"></i> Reset
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Categories Filter Pills -->
        <div class="mb-4">
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <a href="<?= base_url('kantin' . (!empty($search_query) ? '?q=' . urlencode($search_query) : '')) ?>"
                    class="btn btn-sm rounded-pill px-3 py-2 fw-semibold transition-all <?= empty($kategori_aktif) ? 'btn-warning text-dark shadow-sm' : 'btn-white bg-white text-secondary border' ?>"
                    style="font-size: 0.85rem;">
                    <i class="bi bi-grid-fill me-1"></i> Semua Menu
                </a>

                <?php if (!empty($kategori_list)): ?>
                    <?php foreach ($kategori_list as $kat): ?>
                        <?php 
                        $is_active = ($kategori_aktif === $kat->kategori);
                        $k_url = base_url('kantin?kategori=' . urlencode($kat->kategori) . (!empty($search_query) ? '&q=' . urlencode($search_query) : ''));
                        
                        // Icon mapping
                        $kat_lower = strtolower($kat->kategori);
                        $icon = 'tag-fill';
                        if (strpos($kat_lower, 'makan') !== false || strpos($kat_lower, 'nasi') !== false) {
                            $icon = 'egg-fried';
                        } elseif (strpos($kat_lower, 'minum') !== false || strpos($kat_lower, 'es') !== false || strpos($kat_lower, 'jus') !== false) {
                            $icon = 'cup-straw';
                        } elseif (strpos($kat_lower, 'snack') !== false || strpos($kat_lower, 'camilan') !== false || strpos($kat_lower, 'kue') !== false) {
                            $icon = 'cookie';
                        }
                        ?>
                        <a href="<?= $k_url ?>"
                            class="btn btn-sm rounded-pill px-3 py-2 fw-semibold transition-all <?= $is_active ? 'btn-warning text-dark shadow-sm' : 'btn-white bg-white text-secondary border' ?>"
                            style="font-size: 0.85rem;">
                            <i class="bi bi-<?= $icon ?> me-1"></i> <?= htmlspecialchars($kat->kategori) ?>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- PRODUCT CARDS GRID -->
        <?php if (!empty($barang)): ?>
            <div class="row g-3 g-md-4">
                <?php foreach ($barang as $item): ?>
                    <?php
                    $is_habis = ($item->stok <= 0);
                    $foto_path = FCPATH . 'assets/kantin/' . $item->foto;
                    $has_foto = (!empty($item->foto) && file_exists($foto_path) && $item->foto != 'default.jpg');
                    
                    // Fallback icons per category
                    $kat_name = strtolower($item->kategori ?? '');
                    $d_icon = 'basket2-fill';
                    $d_bg = 'warning';
                    if (strpos($kat_name, 'minum') !== false || strpos($kat_name, 'es') !== false) {
                        $d_icon = 'cup-straw';
                        $d_bg = 'info';
                    } elseif (strpos($kat_name, 'makan') !== false || strpos($kat_name, 'nasi') !== false) {
                        $d_icon = 'egg-fried';
                        $d_bg = 'danger';
                    } elseif (strpos($kat_name, 'snack') !== false || strpos($kat_name, 'camilan') !== false) {
                        $d_icon = 'cookie';
                        $d_bg = 'success';
                    }
                    ?>
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="card h-100 border-0 rounded-4 shadow-sm overflow-hidden product-card transition-all"
                            style="background: #ffffff; border: 1px solid rgba(0, 0, 0, 0.06) !important;">
                            
                            <!-- Image / Thumbnail -->
                            <div class="position-relative overflow-hidden" style="height: 160px; background: #f1f5f9;">
                                <?php if ($has_foto): ?>
                                    <img src="<?= base_url('assets/kantin/' . htmlspecialchars($item->foto)) ?>"
                                        alt="<?= htmlspecialchars($item->nama_barang) ?>"
                                        class="w-100 h-100 object-fit-cover product-img transition-all"
                                        loading="lazy">
                                <?php else: ?>
                                    <div class="w-100 h-100 bg-<?= $d_bg ?> bg-opacity-10 d-flex flex-column align-items-center justify-content-center text-<?= $d_bg ?>">
                                        <i class="bi bi-<?= $d_icon ?>" style="font-size: 3.5rem; opacity: 0.65;"></i>
                                    </div>
                                <?php endif; ?>

                                <!-- Category Badge -->
                                <div class="position-absolute top-0 start-0 m-2">
                                    <span class="badge bg-dark bg-opacity-75 backdrop-blur text-white px-2 py-1 rounded-pill small"
                                        style="font-size: 0.7rem;">
                                        <?= htmlspecialchars($item->kategori ?: 'Menu') ?>
                                    </span>
                                </div>

                                <!-- Stock Status Badge -->
                                <div class="position-absolute top-0 end-0 m-2">
                                    <?php if ($is_habis): ?>
                                        <span class="badge bg-danger text-white px-2 py-1 rounded-pill small" style="font-size: 0.7rem;">
                                            Habis
                                        </span>
                                    <?php elseif ($item->stok <= 5): ?>
                                        <span class="badge bg-warning text-dark px-2 py-1 rounded-pill small fw-bold" style="font-size: 0.7rem;">
                                            Sisa <?= $item->stok ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-success text-white px-2 py-1 rounded-pill small" style="font-size: 0.7rem;">
                                            Stok: <?= $item->stok ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Card Body -->
                            <div class="card-body p-3 d-flex flex-column justify-content-between">
                                <div>
                                    <h6 class="fw-bold text-dark mb-1 text-truncate" title="<?= htmlspecialchars($item->nama_barang) ?>"
                                        style="font-size: 0.95rem;">
                                        <?= htmlspecialchars($item->nama_barang) ?>
                                    </h6>
                                    <?php if (!empty($item->deskripsi)): ?>
                                        <p class="text-muted small mb-2 text-truncate-2" style="font-size: 0.75rem; min-height: 28px; line-height: 1.35;">
                                            <?= htmlspecialchars($item->deskripsi) ?>
                                        </p>
                                    <?php else: ?>
                                        <div class="mb-2" style="min-height: 28px;"></div>
                                    <?php endif; ?>
                                </div>

                                <div class="pt-2 border-top d-flex align-items-center justify-content-between"
                                    style="border-color: rgba(0,0,0,0.06) !important;">
                                    <div>
                                        <span class="text-muted d-block small" style="font-size: 0.68rem;">Harga Satuan</span>
                                        <span class="fw-bold text-primary" style="font-size: 1rem;">
                                            Rp <?= number_format($item->harga, 0, ',', '.') ?>
                                        </span>
                                    </div>

                                    <div>
                                        <?php if ($is_habis): ?>
                                            <button type="button" class="btn btn-sm btn-light text-muted rounded-pill px-3 py-1 small" disabled>
                                                Habis
                                            </button>
                                        <?php else: ?>
                                            <button type="button" class="btn btn-sm btn-warning text-dark rounded-pill px-3 py-1 fw-bold shadow-xs btn-order-item"
                                                data-id="<?= $item->id ?>"
                                                data-nama="<?= htmlspecialchars($item->nama_barang) ?>"
                                                data-harga="<?= $item->harga ?>"
                                                data-stok="<?= $item->stok ?>"
                                                data-is-siswa="<?= $is_siswa ? '1' : '0' ?>"
                                                style="font-size: 0.82rem;">
                                                <i class="bi bi-plus-lg me-1"></i> Pesan
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <!-- Empty State -->
            <div class="text-center py-5 bg-white rounded-4 shadow-sm border p-5">
                <div class="d-inline-flex align-items-center justify-content-center bg-light text-muted rounded-circle mb-3"
                    style="width: 80px; height: 80px; font-size: 2.2rem;">
                    <i class="bi bi-inbox"></i>
                </div>
                <h5 class="fw-bold text-dark mb-2">Menu Tidak Ditemukan</h5>
                <p class="text-muted small mx-auto mb-4" style="max-width: 400px;">
                    Belum ada menu yang cocok dengan kata kunci atau kategori yang Anda pilih. Silakan reset filter pencarian.
                </p>
                <a href="<?= base_url('kantin') ?>" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-semibold">
                    <i class="bi bi-arrow-repeat me-1"></i> Lihat Semua Menu
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- ==========================================
     FLOATING BOTTOM CART BAR (FOR LOGGED IN SISWA)
     ========================================== -->
<div id="floatingCartBar" class="position-fixed bottom-0 start-50 translate-middle-x p-3"
    style="z-index: 1040; width: 100%; max-width: 520px; display: <?= ($is_siswa && $cart_count > 0) ? 'block' : 'none' ?>;">
    <div class="card border-0 rounded-pill shadow-lg p-2 text-white"
        style="background: linear-gradient(135deg, #001744 0%, #002366 100%); border: 2px solid rgba(245, 158, 11, 0.4) !important;">
        <div class="d-flex align-items-center justify-content-between px-3">
            <div class="d-flex align-items-center gap-3">
                <div class="position-relative">
                    <div class="rounded-circle bg-warning text-dark p-2 d-flex align-items-center justify-content-center"
                        style="width: 38px; height: 38px;">
                        <i class="bi bi-bag-check-fill fs-6"></i>
                    </div>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger cart-count-badge"
                        style="font-size: 0.68rem;">
                        <?= $cart_count ?>
                    </span>
                </div>
                <div>
                    <small class="text-white-50 d-block" style="font-size: 0.72rem;">Total Pesanan:</small>
                    <strong class="text-warning fw-bold fs-6" id="floatingCartTotal">
                        Rp <?= number_format($total_cart, 0, ',', '.') ?>
                    </strong>
                </div>
            </div>

            <button type="button" class="btn btn-warning rounded-pill px-3 py-2 fw-bold text-dark shadow-sm d-flex align-items-center gap-2"
                data-bs-toggle="modal" data-bs-target="#modalCartKantin" style="font-size: 0.85rem;">
                <span>Lihat Keranjang</span>
                <i class="bi bi-arrow-right"></i>
            </button>
        </div>
    </div>
</div>

<!-- ==========================================
     MODAL LOGIN / AKTIFKAN SESI
     ========================================== -->
<div class="modal fade" id="modalLoginKantin" tabindex="-1" aria-labelledby="modalLoginKantinLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
            <!-- Modal Header -->
            <div class="modal-header text-white p-4" style="background: linear-gradient(135deg, #001744 0%, #002366 100%);">
                <div>
                    <h5 class="modal-title fw-bold outfit mb-1" id="modalLoginKantinLabel">
                        <i class="bi bi-key-fill text-warning me-2"></i> Aktifkan Sesi E-Kantin
                    </h5>
                    <small class="text-white-50">Silakan pilih jenis akun Anda untuk melanjutkan</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Modal Body Tabs -->
            <div class="modal-body p-4">
                <ul class="nav nav-pills nav-fill mb-3 p-1 rounded-pill bg-light" id="tabLoginKantin" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active rounded-pill fw-bold small py-2" id="tab-siswa-btn"
                            data-bs-toggle="pill" data-bs-target="#tab-siswa-content" type="button" role="tab">
                            <i class="bi bi-person-badge-fill me-1"></i> Siswa PATAS
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-pill fw-bold small py-2" id="tab-petugas-btn"
                            data-bs-toggle="pill" data-bs-target="#tab-petugas-content" type="button" role="tab">
                            <i class="bi bi-shop me-1"></i> Petugas / Admin
                        </button>
                    </li>
                </ul>

                <div class="tab-content pt-2" id="tabLoginKantinContent">
                    <!-- TAB 1: SISWA -->
                    <div class="tab-pane fade show active" id="tab-siswa-content" role="tabpanel">
                        <div class="alert alert-warning alert-dismissible fade show border-0 rounded-3 small p-2 mb-3" role="alert">
                            <i class="bi bi-info-circle-fill me-1"></i>
                            Gunakan <strong>NIS</strong> (Nomor Induk Siswa) Anda untuk memesan dan membayar menggunakan saldo E-Money.
                        </div>

                        <form id="formLoginSiswa">
                            <input type="hidden" name="role_type" value="siswa">
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-dark">NIS (Nomor Induk Siswa)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-card-text text-muted"></i></span>
                                    <input type="text" name="username" class="form-control border-start-0"
                                        placeholder="Contoh: 222310001" required autocomplete="username">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-dark">Kata Sandi / PIN</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock-fill text-muted"></i></span>
                                    <input type="password" name="password" id="inputPassSiswa" class="form-control border-start-0"
                                        placeholder="Default kata sandi adalah NIS Anda" required autocomplete="current-password">
                                    <button type="button" class="btn btn-light border border-start-0 text-muted btn-toggle-pass" data-target="inputPassSiswa">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                <small class="text-muted d-block mt-1" style="font-size: 0.74rem;">
                                    Catatan: Password awal adalah NIS sendiri atau akun login SASTI Anda.
                                </small>
                            </div>
                            <button type="submit" class="btn btn-warning rounded-pill w-100 py-2 fw-bold text-dark shadow-sm btn-submit-login">
                                <i class="bi bi-check2-circle me-1"></i> Aktifkan Sesi Siswa
                            </button>
                        </form>
                    </div>

                    <!-- TAB 2: PETUGAS / ADMIN -->
                    <div class="tab-pane fade" id="tab-petugas-content" role="tabpanel">
                        <div class="alert alert-info border-0 rounded-3 small p-2 mb-3" role="alert">
                            <i class="bi bi-shield-lock-fill me-1"></i>
                            Khusus kasir, pengelola stok kantin, dan administrator SASTI. Anda akan dialihkan langsung ke panel admin.
                        </div>

                        <form id="formLoginPetugas">
                            <input type="hidden" name="role_type" value="petugas">
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-dark">Username Pengelola</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-person-fill text-muted"></i></span>
                                    <input type="text" name="username" class="form-control border-start-0"
                                        placeholder="Username akun petugas / admin" required autocomplete="username">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-dark">Kata Sandi</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-key-fill text-muted"></i></span>
                                    <input type="password" name="password" id="inputPassPetugas" class="form-control border-start-0"
                                        placeholder="Masukkan kata sandi" required autocomplete="current-password">
                                    <button type="button" class="btn btn-light border border-start-0 text-muted btn-toggle-pass" data-target="inputPassPetugas">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary rounded-pill w-100 py-2 fw-bold shadow-sm btn-submit-login">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Panel Admin Kantin
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ==========================================
     MODAL KERANJANG & CHECKOUT
     ========================================== -->
<div class="modal fade" id="modalCartKantin" tabindex="-1" aria-labelledby="modalCartKantinLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
            <div class="modal-header bg-light border-bottom p-3 px-4">
                <h5 class="modal-title fw-bold text-dark outfit mb-0 d-flex align-items-center gap-2" id="modalCartKantinLabel">
                    <i class="bi bi-cart3 text-warning fs-5"></i> Keranjang Belanja E-Kantin
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4">
                <div id="cartContentWrapper">
                    <!-- Dinamis via AJAX -->
                    <div class="text-center py-4">
                        <div class="spinner-border text-warning" role="status"></div>
                        <p class="small text-muted mt-2">Memuat keranjang belanja...</p>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-light border-top p-3 px-4 d-flex justify-content-between align-items-center">
                <div>
                    <span class="small text-muted d-block">Total Pembayaran:</span>
                    <strong class="fs-5 text-primary" id="cartModalTotalDisplay">Rp 0</strong>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-light rounded-pill px-3 py-2 fw-semibold" data-bs-dismiss="modal">
                        Tambah Menu Lain
                    </button>
                    <button type="button" id="btnProsesCheckout" class="btn btn-warning rounded-pill px-4 py-2 fw-bold text-dark shadow-sm">
                        <i class="bi bi-check-circle-fill me-1"></i> Bayar Sekarang
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ==========================================
     MODAL PANDUAN PEMESANAN (SOP)
     ========================================== -->
<div class="modal fade" id="modalPanduanKantin" tabindex="-1" aria-labelledby="modalPanduanKantinLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
            <div class="modal-header text-white p-4" style="background: linear-gradient(135deg, #001744 0%, #002366 100%);">
                <div>
                    <h5 class="modal-title fw-bold outfit mb-1" id="modalPanduanKantinLabel">
                        <i class="bi bi-book-half text-warning me-2"></i> Panduan Pemesanan E-Kantin
                    </h5>
                    <small class="text-white-50">Langkah mudah pesan makanan & minuman tanpa antre</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4">
                <div class="d-flex flex-column gap-3">
                    <div class="d-flex align-items-start gap-3">
                        <div class="rounded-circle bg-warning text-dark fw-bold d-flex align-items-center justify-content-center shadow-xs flex-shrink-0"
                            style="width: 36px; height: 36px;">1</div>
                        <div>
                            <h6 class="fw-bold text-dark mb-1">Aktifkan Sesi Siswa</h6>
                            <p class="small text-muted mb-0">Klik tombol <strong>"Masuk / Aktifkan Sesi"</strong> lalu masukkan NIS dan kata sandi Anda. Saldo kartu E-Money Anda akan otomatis ditampilkan.</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start gap-3">
                        <div class="rounded-circle bg-warning text-dark fw-bold d-flex align-items-center justify-content-center shadow-xs flex-shrink-0"
                            style="width: 36px; height: 36px;">2</div>
                        <div>
                            <h6 class="fw-bold text-dark mb-1">Pilih Menu & Jumlah</h6>
                            <p class="small text-muted mb-0">Jelajahi kategori makanan, minuman, dan camilan sehat. Klik tombol <strong>"+ Pesan"</strong> untuk menambahkan ke keranjang belanja Anda.</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start gap-3">
                        <div class="rounded-circle bg-warning text-dark fw-bold d-flex align-items-center justify-content-center shadow-xs flex-shrink-0"
                            style="width: 36px; height: 36px;">3</div>
                        <div>
                            <h6 class="fw-bold text-dark mb-1">Checkout & Pembayaran E-Money</h6>
                            <p class="small text-muted mb-0">Buka keranjang belanja dan klik <strong>"Bayar Sekarang"</strong>. Saldo kartu E-Money Anda akan dipotong secara otomatis dan aman.</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start gap-3">
                        <div class="rounded-circle bg-warning text-dark fw-bold d-flex align-items-center justify-content-center shadow-xs flex-shrink-0"
                            style="width: 36px; height: 36px;">4</div>
                        <div>
                            <h6 class="fw-bold text-dark mb-1">Ambil Makanan di Kantin</h6>
                            <p class="small text-muted mb-0">Tunjukkan bukti transaksi atau kode barcode ke petugas kantin saat jam istirahat untuk mengambil pesanan Anda tanpa perlu antre uang tunai!</p>
                        </div>
                    </div>
                </div>

                <div class="alert alert-light border rounded-3 p-3 mt-4 small mb-0">
                    <i class="bi bi-shield-check text-success me-1"></i>
                    <strong>Penting:</strong> Pastikan saldo kartu E-Money Anda mencukupi. Pengisian saldo (Top-up) dapat dilakukan di loket kasir atau staf Tata Usaha sekolah.
                </div>
            </div>

            <div class="modal-footer bg-light border-top p-3 text-end">
                <button type="button" class="btn btn-warning rounded-pill px-4 fw-bold" data-bs-dismiss="modal">
                    Mengerti, Siap Pesan!
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ==========================================
     MODAL RIWAYAT TRANSAKSI SISWA
     ========================================== -->
<div class="modal fade" id="modalRiwayatKantin" tabindex="-1" aria-labelledby="modalRiwayatKantinLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
            <div class="modal-header bg-light border-bottom p-3 px-4">
                <h5 class="modal-title fw-bold text-dark outfit mb-0 d-flex align-items-center gap-2" id="modalRiwayatKantinLabel">
                    <i class="bi bi-clock-history text-primary fs-5"></i> Riwayat Pembelian E-Kantin Anda
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4">
                <?php if (!empty($riwayat_transaksi)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle small mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Kode Transaksi</th>
                                    <th>Menu</th>
                                    <th class="text-center">Jumlah</th>
                                    <th class="text-end">Total</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($riwayat_transaksi as $trx): ?>
                                    <tr>
                                        <td class="text-muted"><?= date('d/m/Y H:i', strtotime($trx->created_at)) ?></td>
                                        <td><code class="text-primary fw-bold"><?= htmlspecialchars($trx->kode_transaksi) ?></code></td>
                                        <td class="fw-semibold text-dark"><?= htmlspecialchars($trx->nama_barang) ?></td>
                                        <td class="text-center"><?= $trx->jumlah ?>x</td>
                                        <td class="text-end fw-bold text-dark">Rp <?= number_format($trx->total_harga, 0, ',', '.') ?></td>
                                        <td class="text-center">
                                            <a href="<?= base_url('kantin/bukti?kode=' . urlencode($trx->kode_transaksi)) ?>"
                                                target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-2 py-0" style="font-size: 0.75rem;">
                                                <i class="bi bi-printer me-1"></i> Bukti
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-receipt fs-1 opacity-50 d-block mb-2"></i>
                        <p class="mb-0">Belum ada riwayat transaksi pembelian di E-Kantin.</p>
                    </div>
                <?php endif; ?>
            </div>

            <div class="modal-footer bg-light border-top p-3 text-end">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- ==========================================
     CSS STYLING TAMBAHAN
     ========================================== -->
<style>
    .product-card {
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .product-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px -6px rgba(0, 0, 0, 0.1) !important;
    }
    .product-card:hover .product-img {
        transform: scale(1.05);
    }
    .product-img {
        transition: transform 0.4s ease;
    }
    .text-truncate-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .backdrop-blur {
        backdrop-filter: blur(8px);
    }
    .shadow-xs {
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.04);
    }
</style>

<!-- ==========================================
     JAVASCRIPT LOGIC E-KANTIN
     ========================================== -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const baseUrl = '<?= base_url() ?>';
    const isSiswaLoggedIn = <?= $is_siswa ? 'true' : 'false' ?>;

    // Toggle Password Visibility
    document.querySelectorAll('.btn-toggle-pass').forEach(btn => {
        btn.addEventListener('click', function () {
            const targetId = this.getAttribute('data-target');
            const targetInput = document.getElementById(targetId);
            if (targetInput) {
                const isPass = targetInput.type === 'password';
                targetInput.type = isPass ? 'text' : 'password';
                this.innerHTML = isPass ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
            }
        });
    });

    // ----------------------------------------------------
    // 1. AJAX LOGIN / AKTIVASI SESI (SISWA & PETUGAS)
    // ----------------------------------------------------
    function handleLoginSubmit(formId) {
        const form = document.getElementById(formId);
        if (!form) return;

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const btn = form.querySelector('.btn-submit-login');
            const origHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Memproses...';

            const formData = new FormData(form);

            fetch(baseUrl + 'web/kantin_login', {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(res => res.json())
            .then(data => {
                btn.disabled = false;
                btn.innerHTML = origHtml;

                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: data.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = data.redirect || window.location.href;
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Aktivasi Sesi',
                        text: data.message || 'Terjadi kesalahan saat memproses login.'
                    });
                }
            })
            .catch(err => {
                btn.disabled = false;
                btn.innerHTML = origHtml;
                console.error(err);
                Swal.fire({
                    icon: 'error',
                    title: 'Kesalahan Sistem',
                    text: 'Tidak dapat terhubung ke server. Silakan coba lagi.'
                });
            });
        });
    }

    handleLoginSubmit('formLoginSiswa');
    handleLoginSubmit('formLoginPetugas');

    // ----------------------------------------------------
    // 2. LOGOUT SESI E-KANTIN
    // ----------------------------------------------------
    document.querySelectorAll('.btn-kantin-logout').forEach(btn => {
        btn.addEventListener('click', function () {
            Swal.fire({
                title: 'Tutup Sesi E-Kantin?',
                text: 'Sesi belanja atau pengelolaan kantin Anda akan diakhiri.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Tutup Sesi',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = baseUrl + 'web/kantin_logout';
                }
            });
        });
    });

    // ----------------------------------------------------
    // 3. TAMBAH KE KERANJANG (ORDER BUTTON)
    // ----------------------------------------------------
    document.querySelectorAll('.btn-order-item').forEach(btn => {
        btn.addEventListener('click', function () {
            const isSiswa = this.getAttribute('data-is-siswa') === '1';
            const barangId = this.getAttribute('data-id');
            const namaBarang = this.getAttribute('data-nama');

            if (!isSiswa) {
                // Belum login sebagai siswa -> Tampilkan SweetAlert2 prompt & buka modal
                Swal.fire({
                    title: 'Aktifkan Sesi Siswa',
                    text: 'Silakan masukkan NIS Anda terlebih dahulu untuk memesan menu "' + namaBarang + '" dengan saldo E-Money.',
                    icon: 'info',
                    showCancelButton: true,
                    confirmButtonText: 'Masuk / Aktifkan Sesi',
                    cancelButtonText: 'Nanti Dulu',
                    confirmButtonColor: '#f59e0b'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const modalEl = document.getElementById('modalLoginKantin');
                        const modal = new bootstrap.Modal(modalEl);
                        modal.show();
                    }
                });
                return;
            }

            // Siswa login: Kirim AJAX tambah ke keranjang
            const origHtml = this.innerHTML;
            this.disabled = true;
            this.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

            const formData = new FormData();
            formData.append('barang_id', barangId);
            formData.append('jumlah', 1);

            fetch(baseUrl + 'web/kantin_add_to_cart', {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(res => res.json())
            .then(data => {
                this.disabled = false;
                this.innerHTML = origHtml;

                if (data.success) {
                    // Update badge & floating bar
                    document.querySelectorAll('.cart-count-badge').forEach(el => el.textContent = data.cart_count);
                    const floatingTotal = document.getElementById('floatingCartTotal');
                    if (floatingTotal) floatingTotal.textContent = data.total_cart_formatted;

                    const floatingBar = document.getElementById('floatingCartBar');
                    if (floatingBar) floatingBar.style.display = 'block';

                    // Toast sukses
                    const Toast = Swal.mixin({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 2000,
                        timerProgressBar: true
                    });
                    Toast.fire({
                        icon: 'success',
                        title: data.message
                    });
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Perhatian',
                        text: data.message
                    });
                }
            })
            .catch(err => {
                this.disabled = false;
                this.innerHTML = origHtml;
                console.error(err);
            });
        });
    });

    // ----------------------------------------------------
    // 4. LOAD & RENDER KERANJANG DI MODAL
    // ----------------------------------------------------
    const modalCartEl = document.getElementById('modalCartKantin');
    if (modalCartEl) {
        modalCartEl.addEventListener('show.bs.modal', function () {
            loadCartItems();
        });
    }

    function loadCartItems() {
        const wrapper = document.getElementById('cartContentWrapper');
        const btnCheckout = document.getElementById('btnProsesCheckout');
        const totalDisplay = document.getElementById('cartModalTotalDisplay');

        if (!wrapper) return;

        fetch(baseUrl + 'web/kantin_get_cart', {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(data => {
            if (!data.success) {
                wrapper.innerHTML = `
                    <div class="text-center py-4">
                        <i class="bi bi-exclamation-triangle text-warning fs-1 mb-2"></i>
                        <p class="text-muted small">${data.message || 'Silakan aktifkan sesi terlebih dahulu.'}</p>
                    </div>`;
                if (btnCheckout) btnCheckout.disabled = true;
                return;
            }

            const items = data.items || [];
            totalDisplay.textContent = data.total_formatted;

            if (items.length === 0) {
                wrapper.innerHTML = `
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-cart-x fs-1 opacity-50 d-block mb-2"></i>
                        <h6 class="fw-bold">Keranjang Belanja Masih Kosong</h6>
                        <p class="small text-muted mb-0">Silakan pilih menu favorit Anda di katalog kantin.</p>
                    </div>`;
                if (btnCheckout) btnCheckout.disabled = true;

                // Update badge & sembunyikan floating bar jika 0
                document.querySelectorAll('.cart-count-badge').forEach(el => el.textContent = '0');
                const floatingBar = document.getElementById('floatingCartBar');
                if (floatingBar) floatingBar.style.display = 'none';
                return;
            }

            if (btnCheckout) btnCheckout.disabled = false;

            // Render daftar item
            let html = `
                <div class="d-flex align-items-center justify-content-between p-3 rounded-3 mb-3 ${data.is_enough ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger'}">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi ${data.is_enough ? 'bi-wallet2' : 'bi-exclamation-octagon-fill'} fs-5"></i>
                        <div>
                            <span class="small d-block text-muted">Saldo E-Money Anda:</span>
                            <strong class="fs-6">${data.saldo_formatted}</strong>
                        </div>
                    </div>
                    <div>
                        ${data.is_enough 
                            ? '<span class="badge bg-success rounded-pill px-3 py-1">Saldo Mencukupi</span>' 
                            : '<span class="badge bg-danger rounded-pill px-3 py-1">Saldo Tidak Cukup</span>'}
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="table-light small">
                            <tr>
                                <th>Menu</th>
                                <th class="text-center">Jumlah</th>
                                <th class="text-end">Subtotal</th>
                                <th class="text-center" style="width: 40px;"></th>
                            </tr>
                        </thead>
                        <tbody>`;

            items.forEach((item, idx) => {
                html += `
                    <tr>
                        <td>
                            <strong class="d-block text-dark small">${escapeHtml(item.nama_barang)}</strong>
                            <small class="text-muted">Rp ${formatRupiah(item.harga)}</small>
                        </td>
                        <td class="text-center">
                            <div class="d-inline-flex align-items-center border rounded-pill p-1">
                                <button type="button" class="btn btn-sm btn-light rounded-circle p-0 d-flex align-items-center justify-content-center btn-cart-qty"
                                    data-idx="${idx}" data-qty="${parseInt(item.jumlah) - 1}" style="width: 24px; height: 24px;">
                                    <i class="bi bi-dash"></i>
                                </button>
                                <span class="px-2 fw-bold small">${item.jumlah}</span>
                                <button type="button" class="btn btn-sm btn-light rounded-circle p-0 d-flex align-items-center justify-content-center btn-cart-qty"
                                    data-idx="${idx}" data-qty="${parseInt(item.jumlah) + 1}" style="width: 24px; height: 24px;">
                                    <i class="bi bi-plus"></i>
                                </button>
                            </div>
                        </td>
                        <td class="text-end fw-bold text-dark small">
                            Rp ${formatRupiah(item.subtotal)}
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm text-danger p-0 btn-cart-remove" data-idx="${idx}" title="Hapus Item">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>`;
            });

            html += `
                        </tbody>
                    </table>
                </div>`;

            wrapper.innerHTML = html;

            // Bind update qty & remove events
            wrapper.querySelectorAll('.btn-cart-qty').forEach(btn => {
                btn.addEventListener('click', function () {
                    const idx = this.getAttribute('data-idx');
                    const qty = this.getAttribute('data-qty');
                    updateCartQty(idx, qty);
                });
            });

            wrapper.querySelectorAll('.btn-cart-remove').forEach(btn => {
                btn.addEventListener('click', function () {
                    const idx = this.getAttribute('data-idx');
                    removeCartItem(idx);
                });
            });
        })
        .catch(err => {
            console.error(err);
            wrapper.innerHTML = '<p class="text-danger small">Gagal memuat keranjang.</p>';
        });
    }

    function updateCartQty(idx, jumlah) {
        const formData = new FormData();
        formData.append('index', idx);
        formData.append('jumlah', jumlah);

        fetch(baseUrl + 'web/kantin_update_cart', {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                document.querySelectorAll('.cart-count-badge').forEach(el => el.textContent = data.cart_count);
                const floatingTotal = document.getElementById('floatingCartTotal');
                if (floatingTotal) floatingTotal.textContent = data.total_cart_formatted;
                loadCartItems();
            } else {
                Swal.fire({ icon: 'warning', title: 'Perhatian', text: data.message });
            }
        });
    }

    function removeCartItem(idx) {
        const formData = new FormData();
        formData.append('index', idx);

        fetch(baseUrl + 'web/kantin_remove_cart', {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                document.querySelectorAll('.cart-count-badge').forEach(el => el.textContent = data.cart_count);
                const floatingTotal = document.getElementById('floatingCartTotal');
                if (floatingTotal) floatingTotal.textContent = data.total_cart_formatted;
                loadCartItems();
            }
        });
    }

    // ----------------------------------------------------
    // 5. PROSES CHECKOUT E-MONEY
    // ----------------------------------------------------
    const btnCheckout = document.getElementById('btnProsesCheckout');
    if (btnCheckout) {
        btnCheckout.addEventListener('click', function () {
            Swal.fire({
                title: 'Konfirmasi Pembayaran E-Money',
                text: 'Saldo E-Money Anda akan otomatis dipotong untuk pesanan ini. Lanjutkan pembayaran?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#f59e0b',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Bayar Sekarang',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    const origHtml = btnCheckout.innerHTML;
                    btnCheckout.disabled = true;
                    btnCheckout.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Memproses Pembayaran...';

                    fetch(baseUrl + 'web/kantin_checkout', {
                        method: 'POST',
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    })
                    .then(res => res.json())
                    .then(data => {
                        btnCheckout.disabled = false;
                        btnCheckout.innerHTML = origHtml;

                        if (data.success) {
                            // Tutup modal keranjang
                            const modal = bootstrap.Modal.getInstance(modalCartEl);
                            if (modal) modal.hide();

                            // Sembunyikan floating bar
                            const floatingBar = document.getElementById('floatingCartBar');
                            if (floatingBar) floatingBar.style.display = 'none';

                            // Update header saldo
                            const headerSaldo = document.getElementById('displaySaldoHeader');
                            if (headerSaldo && data.saldo_sisa_formatted) {
                                headerSaldo.textContent = data.saldo_sisa_formatted;
                            }

                            // SweetAlert Sukses dengan tombol Cetak Bukti
                            Swal.fire({
                                icon: 'success',
                                title: 'Pembayaran Berhasil!',
                                html: `
                                    <p class="mb-2">Pesanan Anda telah berhasil dibayar menggunakan saldo E-Money.</p>
                                    <div class="p-3 bg-light rounded-3 my-3">
                                        <div class="small text-muted mb-1">Kode Transaksi:</div>
                                        <code class="fs-5 fw-bold text-primary">${data.kode_transaksi}</code>
                                    </div>
                                    <small class="text-muted">Tunjukkan kode transaksi atau cetak bukti untuk mengambil pesanan di kantin.</small>
                                `,
                                showCancelButton: true,
                                confirmButtonText: '<i class="bi bi-printer me-1"></i> Buka Bukti Transaksi',
                                cancelButtonText: 'Tutup',
                                confirmButtonColor: '#002366',
                                cancelButtonColor: '#64748b'
                            }).then((action) => {
                                if (action.isConfirmed && data.bukti_url) {
                                    window.open(data.bukti_url, '_blank');
                                }
                                window.location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Pembayaran Gagal',
                                text: data.message || 'Terjadi kesalahan saat memproses checkout.'
                            });
                        }
                    })
                    .catch(err => {
                        btnCheckout.disabled = false;
                        btnCheckout.innerHTML = origHtml;
                        console.error(err);
                        Swal.fire({
                            icon: 'error',
                            title: 'Kesalahan Sistem',
                            text: 'Gagal menghubungi server untuk checkout.'
                        });
                    });
                }
            });
        });
    }

    // Helper utilities
    function escapeHtml(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function formatRupiah(num) {
        return Number(num).toLocaleString('id-ID');
    }
});
</script>
