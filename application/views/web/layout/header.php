<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>
        <?= isset($page_title) ? htmlspecialchars($page_title) : 'SMAN 4 Tasikmalaya - Patas Teratas Patas Berkualitas' ?>
    </title>

    <meta name="description"
        content="Website Resmi SMA Negeri 4 Tasikmalaya (PATAS) - Patas Teratas Patas Berkualitas. Sekolah Penggerak dan Berkarakter di Kota Tasikmalaya.">
    <meta name="keywords"
        content="SMAN 4 Tasikmalaya, SMA Negeri 4 Tasikmalaya, PATAS, SASTI, Sekolah Tasikmalaya, Kurikulum Merdeka">
    <meta property="og:title"
        content="<?= isset($page_title) ? htmlspecialchars($page_title) : 'SMAN 4 Tasikmalaya' ?>">
    <meta property="og:description"
        content="Website Resmi SMA Negeri 4 Tasikmalaya - Terintegrasi dengan Ekosistem Digital SASTI PATAS.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= current_url() ?>">
    <meta property="og:image" content="<?= base_url('assets/web/logo_web.png') ?>">

    <!-- Favicon & PWA Icons -->
    <link rel="icon" type="image/png" href="<?= base_url('assets/web/favicon.png') ?>">
    <link rel="manifest" href="<?= base_url('manifest.json') ?>">
    <meta name="theme-color" content="#002366">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="SMAN 4 TSM">
    <link rel="apple-touch-icon" href="<?= base_url('assets/pwa/apple-touch-icon.png') ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= base_url('assets/pwa/apple-touch-icon.png') ?>">
    <link rel="apple-touch-icon" sizes="152x152" href="<?= base_url('assets/pwa/icon-192.png') ?>">
    <link rel="apple-touch-icon" sizes="192x192" href="<?= base_url('assets/pwa/icon-192.png') ?>">
    <link rel="apple-touch-icon" sizes="512x512" href="<?= base_url('assets/pwa/icon-512.png') ?>">

    <!-- Preload Primary LCP Banner -->
    <?php 
    if (!empty($banners) && isset($banners[0]->gambar)): 
        $first_banner_src = $banners[0]->gambar;
        $jpg_alt = preg_replace('/\.(png)$/i', '.jpg', $first_banner_src);
        if (file_exists(FCPATH . $jpg_alt)) {
            $first_banner_src = $jpg_alt;
        }
    ?>
    <link rel="preload" as="image" href="<?= base_url($first_banner_src) ?>" fetchpriority="high">
    <?php endif; ?>

    <!-- Google Fonts (Optimized & Non-Render-Blocking) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" media="print" onload="this.media='all'">
    <noscript>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap">
    </noscript>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons (Async Non-Blocking) -->
    <link rel="preload" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    </noscript>

    <!-- Core Theme CSS -->
    <style>
        :root {
            --primary: #002366;
            --primary-dark: #001744;
            --primary-light: #0a3d91;
            --accent: #f59e0b;
            --accent-hover: #d97706;
            --secondary: #0ea5e9;
            --dark: #0f172a;
            --light-bg: #f8fafc;
            --text-main: #334155;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --font-head: 'Outfit', sans-serif;
            --font-body: 'Plus Jakarta Sans', sans-serif;
            --header-shadow: 0 4px 20px -2px rgba(0, 23, 68, 0.08);
            --card-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.06), 0 8px 10px -6px rgba(15, 23, 42, 0.04);
            --card-hover: 0 20px 30px -10px rgba(0, 35, 102, 0.12);
        }

        body {
            font-family: var(--font-body);
            color: var(--text-main);
            background-color: var(--light-bg);
            overflow-x: hidden;
            line-height: 1.6;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        .brand-font {
            font-family: var(--font-head);
            font-weight: 700;
            color: var(--primary-dark);
        }

        /* Top Bar */
        .web-topbar {
            background: linear-gradient(90deg, #001744 0%, #002b80 100%);
            color: #ffffff;
            font-size: 0.82rem;
            padding: 8px 0;
            border-bottom: 2px solid var(--accent);
        }

        .web-topbar a {
            color: #e2e8f0;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .web-topbar a:hover {
            color: var(--accent);
        }

        .ticker-wrapper {
            display: flex;
            align-items: center;
            overflow: hidden;
        }

        .ticker-badge {
            background: var(--accent);
            color: var(--primary-dark);
            font-weight: 800;
            font-size: 0.7rem;
            padding: 2px 10px;
            border-radius: 4px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-right: 12px;
            white-space: nowrap;
        }

        .ticker-text {
            white-space: nowrap;
            overflow: hidden;
            display: inline-block;
            animation: marquee 25s linear infinite;
        }

        @keyframes marquee {
            0% {
                transform: translateX(100%);
            }

            100% {
                transform: translateX(-100%);
            }
        }

        /* Navbar Main */
        .web-navbar {
            background: #ffffff;
            padding: 12px 0;
            box-shadow: var(--header-shadow);
            position: sticky;
            top: 0;
            z-index: 1030;
            transition: all 0.3s ease;
        }

        .navbar-brand img {
            max-height: 52px;
            width: auto;
            object-fit: contain;
        }

        .nav-item .nav-link {
            font-family: var(--font-head);
            font-weight: 600;
            font-size: 0.95rem;
            color: #1e293b;
            padding: 10px 14px !important;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .nav-item .nav-link:hover,
        .nav-item .nav-link.active {
            color: var(--primary);
            background: rgba(0, 35, 102, 0.05);
        }

        .nav-item.dropdown .dropdown-menu {
            border: 1px solid var(--border-color);
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 35, 102, 0.12);
            padding: 8px;
            min-width: 225px;
            margin-top: 6px;
        }

        @media (min-width: 992px) {
            .nav-item.dropdown:hover > .dropdown-menu {
                display: block;
                opacity: 1;
                visibility: visible;
                transform: translateY(0);
            }
            .nav-item.dropdown > .dropdown-menu {
                display: block;
                opacity: 0;
                visibility: hidden;
                transform: translateY(8px);
                transition: opacity 0.2s ease, transform 0.2s ease, visibility 0.2s;
            }
            .nav-item.dropdown:hover > .nav-link {
                color: var(--primary);
                background: rgba(0, 35, 102, 0.05);
            }
        }

        .dropdown-item {
            font-size: 0.88rem;
            font-weight: 500;
            padding: 8px 14px;
            border-radius: 6px;
            color: #334155;
            transition: all 0.15s ease;
        }

        .dropdown-item:hover {
            background-color: rgba(0, 35, 102, 0.08);
            color: var(--primary);
            font-weight: 600;
            transform: translateX(4px);
        }

        /* SASTI Portal Button */
        .btn-portal-sasti {
            background: linear-gradient(135deg, #002366 0%, #0a3d91 100%);
            color: #ffffff !important;
            font-family: var(--font-head);
            font-weight: 700;
            font-size: 0.9rem;
            padding: 8px 18px;
            border-radius: 50px;
            border: 2px solid var(--accent);
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-portal-sasti:hover {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: #001744 !important;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(245, 158, 11, 0.4);
            border-color: #ffffff;
        }

        .btn-portal-sasti .badge-pulsing {
            width: 8px;
            height: 8px;
            background-color: #22c55e;
            border-radius: 50%;
            display: inline-block;
            box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7);
            animation: pulse-green 1.8s infinite;
        }

        @keyframes pulse-green {
            0% {
                transform: scale(0.95);
                box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7);
            }

            70% {
                transform: scale(1);
                box-shadow: 0 0 0 8px rgba(34, 197, 94, 0);
            }

            100% {
                transform: scale(0.95);
                box-shadow: 0 0 0 0 rgba(34, 197, 94, 0);
            }
        }

        /* General Section Styling */
        .section-header {
            margin-bottom: 35px;
        }

        .section-tag {
            font-family: var(--font-head);
            font-size: 0.8rem;
            font-weight: 800;
            color: var(--primary);
            background: rgba(0, 35, 102, 0.08);
            padding: 4px 14px;
            border-radius: 50px;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: inline-block;
            margin-bottom: 8px;
        }

        .section-title {
            font-size: clamp(1.6rem, 2.8vw, 2.2rem);
            color: var(--primary-dark);
            margin-bottom: 10px;
        }

        .section-subtitle {
            color: var(--text-muted);
            max-width: 650px;
            font-size: 0.95rem;
        }

        /* Card Styles */
        .web-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid var(--border-color);
            box-shadow: var(--card-shadow);
            transition: all 0.3s ease;
            overflow: hidden;
            height: auto;
        }

        .row > [class*="col"] > .web-card:only-child,
        .web-card.h-100 {
            height: 100%;
        }

        .web-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--card-hover);
            border-color: rgba(0, 35, 102, 0.15);
        }

        /* Footer Mobile Bar */
        .mobile-bottom-bar {
            display: none;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #ffffff;
            box-shadow: 0 -4px 15px rgba(0, 0, 0, 0.08);
            z-index: 1040;
            padding: 8px 12px;
            border-top: 1px solid var(--border-color);
        }

        @media (max-width: 991.98px) {
            .mobile-bottom-bar {
                display: flex;
                justify-content: space-around;
                align-items: center;
            }

            body {
                padding-bottom: 70px;
            }
        }

        .mobile-bottom-link {
            display: flex;
            flex-direction: column;
            align-items: center;
            font-size: 0.68rem;
            font-weight: 600;
            color: #64748b;
            text-decoration: none;
            gap: 2px;
        }

        .mobile-bottom-link i {
            font-size: 1.25rem;
        }

        .mobile-bottom-link.active,
        .mobile-bottom-link:hover {
            color: var(--primary);
        }

        .mobile-bottom-link.highlight {
            color: var(--accent);
        }

        /* PWA Install Banner & Buttons */
        .pwa-install-banner {
            bottom: 24px;
            animation: slideUpPwa 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @media (max-width: 991.98px) {
            .pwa-install-banner {
                bottom: 74px !important;
            }
        }

        @keyframes slideUpPwa {
            from {
                transform: translate(-50%, 100%);
                opacity: 0;
            }

            to {
                transform: translate(-50%, 0);
                opacity: 1;
            }
        }

        .btn-pwa-nav {
            font-size: 0.82rem;
            font-weight: 700;
            color: var(--primary);
            border: 1.5px solid rgba(0, 35, 102, 0.2);
            background: #ffffff;
            transition: all 0.25s ease;
        }

        .btn-pwa-nav:hover {
            background: var(--primary);
            color: #ffffff;
            border-color: var(--primary);
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(0, 35, 102, 0.15);
        }
    </style>
</head>

<body>

    <!-- TOPBAR -->
    <header class="web-topbar d-none d-md-block">
        <div class="container-xl">
            <div class="row align-items-center">
                <!-- Live Date & Ticker -->
                <div class="col-lg-7 col-md-6">
                    <div class="ticker-wrapper">
                        <span class="ticker-badge"><i class="bi bi-broadcast me-1"></i> Warta Patas</span>
                        <div class="ticker-text">
                            <?= !empty($profil->running_text) ? htmlspecialchars($profil->running_text) : 'Selamat Datang di Website Resmi SMAN 4 Tasikmalaya - Patas Teratas Patas Berkualitas' ?>
                        </div>
                    </div>
                </div>

                <!-- Contact & Social Links -->
                <div class="col-lg-5 col-md-6 text-end">
                    <div class="d-flex align-items-center justify-content-end gap-3">
                        <span class="text-white-50"><i class="bi bi-calendar3 me-1"></i> <?= date('l, d F Y') ?></span>
                        <span class="text-white-50">|</span>
                        <a href="tel:<?= !empty($sekolah->telepon) ? preg_replace('/[^0-9]/', '', $sekolah->telepon) : '0265330015' ?>"
                            title="Hubungi Sekolah">
                            <i class="bi bi-telephone-fill me-1 text-warning"></i>
                            <?= !empty($sekolah->telepon) ? htmlspecialchars($sekolah->telepon) : '(0265) 330015' ?>
                        </a>
                        <div class="d-inline-flex gap-2 ms-2">
                            <?php if (!empty($profil->sosmed_fb)): ?>
                                <a href="<?= htmlspecialchars($profil->sosmed_fb) ?>" target="_blank" class="text-white"
                                    title="Facebook"><i class="bi bi-facebook"></i></a>
                            <?php endif; ?>
                            <?php if (!empty($profil->sosmed_ig)): ?>
                                <a href="<?= htmlspecialchars($profil->sosmed_ig) ?>" target="_blank" class="text-white"
                                    title="Instagram"><i class="bi bi-instagram"></i></a>
                            <?php endif; ?>
                            <?php if (!empty($profil->sosmed_yt)): ?>
                                <a href="<?= htmlspecialchars($profil->sosmed_yt) ?>" target="_blank" class="text-white"
                                    title="YouTube"><i class="bi bi-youtube text-danger"></i></a>
                            <?php endif; ?>
                            <?php if (!empty($profil->sosmed_wa)): ?>
                                <a href="<?= htmlspecialchars($profil->sosmed_wa) ?>" target="_blank" class="text-white"
                                    title="WhatsApp"><i class="bi bi-whatsapp text-success"></i></a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- MAIN NAVBAR -->
    <nav class="navbar navbar-expand-lg web-navbar">
        <div class="container-xl">
            <!-- Brand Logo -->
            <a class="navbar-brand d-flex align-items-center gap-2" href="<?= base_url('web') ?>">
                <?php if (file_exists('./assets/web/logo_web.png')): ?>
                    <img src="<?= base_url('assets/web/logo_web.png') ?>" alt="SMAN 4 Tasikmalaya" width="220" height="52">
                <?php else: ?>
                    <img src="<?= base_url('assets/logo_patas.png') ?>" alt="Logo Patas" width="50" height="50">
                    <div class="lh-1">
                        <div class="fw-bold fs-5 text-primary mb-0">SMAN 4 TASIKMALAYA</div>
                        <small class="text-muted" style="font-size: 0.7rem; font-weight: 700; letter-spacing: 0.5px;">PATAS
                            TERATAS PATAS BERKUALITAS</small>
                    </div>
                <?php endif; ?>
            </a>

            <!-- Mobile Offcanvas / Collapse Button -->
            <button class="navbar-toggler border-0 p-2 shadow-none" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#navbarOffcanvas" aria-controls="navbarOffcanvas">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navbar Links -->
            <div class="offcanvas offcanvas-end" tabindex="-1" id="navbarOffcanvas">
                <div class="offcanvas-header border-bottom">
                    <h5 class="offcanvas-title fw-bold text-primary">Menu Navigasi</h5>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <div class="offcanvas-body">
                    <ul class="navbar-nav mx-auto align-items-lg-center">
                        <li class="nav-item">
                            <a class="nav-link <?= (uri_string() == '' || uri_string() == 'web') ? 'active' : '' ?>"
                                href="<?= base_url('web') ?>">Beranda</a>
                        </li>

                        <!-- 2. Profil Dropdown (Tentang Sekolah & Fasilitas) -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle <?= (strpos(uri_string(), 'profil') !== false || uri_string() == 'web/fasilitas' || uri_string() == 'fasilitas-sekolah') ? 'active' : '' ?>"
                                href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Profil
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="<?= base_url('web/profil/sambutan') ?>"><i
                                            class="bi bi-person-badge me-2 text-primary"></i> Sambutan Kepala Sekolah</a></li>
                                <li><a class="dropdown-item" href="<?= base_url('web/profil/sejarah') ?>"><i
                                            class="bi bi-clock-history me-2 text-primary"></i> Sejarah SMAN 4</a></li>
                                <li><a class="dropdown-item" href="<?= base_url('web/profil/visi_misi') ?>"><i
                                            class="bi bi-bullseye me-2 text-primary"></i> Visi, Misi & Tujuan</a></li>
                                <li><a class="dropdown-item" href="<?= base_url('web/fasilitas') ?>"><i
                                            class="bi bi-buildings me-2 text-primary"></i> Sarana & Prasarana</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="<?= base_url('web/profil/arti_logo') ?>"><i
                                            class="bi bi-shield-check me-2 text-primary"></i> Arti & Filosofi Logo</a></li>
                                <li><a class="dropdown-item" href="<?= base_url('web/profil/mars_himne') ?>"><i
                                            class="bi bi-music-note-beamed me-2 text-primary"></i> Mars & Himne Patas</a></li>
                            </ul>
                        </li>

                        <!-- 3. Akademik Dropdown (Kurikulum, Guru, Ekskul, Prestasi, SKL, Kantin) -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle <?= (in_array(uri_string(), ['web/guru', 'direktori-guru', 'web/prestasi', 'prestasi-sekolah', 'web/ekskul', 'ekskul-sekolah']) || strpos(uri_string(), 'kurikulum') !== false || strpos(uri_string(), 'kantin') !== false) ? 'active' : '' ?>"
                                href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Akademik
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="<?= base_url('web/profil/kurikulum') ?>"><i
                                            class="bi bi-book-half me-2 text-primary"></i> Struktur Kurikulum</a></li>
                                <li><a class="dropdown-item" href="<?= base_url('web/guru') ?>"><i
                                            class="bi bi-people-fill me-2 text-primary"></i> Direktori Guru & GTK</a></li>
                                <li><a class="dropdown-item" href="<?= base_url('web/ekskul') ?>"><i
                                            class="bi bi-stars me-2 text-warning"></i> Ekstrakurikuler (Ekskul)</a></li>
                                <li><a class="dropdown-item" href="<?= base_url('web/prestasi') ?>"><i
                                            class="bi bi-trophy-fill me-2 text-warning"></i> Prestasi Siswa</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item <?= (strpos(uri_string(), 'kantin') !== false) ? 'active' : '' ?>" href="<?= base_url('kantin') ?>"><i
                                            class="bi bi-shop me-2 text-warning"></i> E-Kantin Digital</a></li>
                            </ul>
                        </li>

                        <!-- 4. Informasi Dropdown (Berita, Agenda, Pengumuman, Galeri) -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle <?= (in_array(uri_string(), ['web/agenda', 'agenda-sekolah', 'web/galeri', 'galeri-sekolah', 'galeri-aksi', 'galeri-aksi-siswa']) || strpos(uri_string(), 'berita') !== false || strpos(uri_string(), 'pengumuman') !== false || strpos(uri_string(), 'galeri') !== false) ? 'active' : '' ?>"
                                href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Informasi
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="<?= base_url('web/berita') ?>"><i
                                            class="bi bi-newspaper me-2 text-primary"></i> Berita Sekolah</a></li>
                                <li><a class="dropdown-item" href="<?= base_url('web/agenda') ?>"><i
                                            class="bi bi-calendar-event me-2 text-primary"></i> Agenda Kegiatan</a></li>
                                <li><a class="dropdown-item" href="<?= base_url('web/pengumuman') ?>"><i
                                            class="bi bi-megaphone me-2 text-primary"></i> Pengumuman Resmi</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item fw-bold text-dark" href="<?= base_url('galeri-aksi') ?>"><i
                                            class="bi bi-stars me-2 text-warning"></i> Galeri Aksi Siswa <span class="badge bg-warning text-dark rounded-pill ms-1" style="font-size: 0.65rem;">Real-Time</span></a></li>
                                <li><a class="dropdown-item" href="<?= base_url('web/galeri?tab=album') ?>"><i
                                            class="bi bi-images me-2 text-primary"></i> Album Kegiatan Sekolah</a></li>
                            </ul>
                        </li>

                        <!-- 5. Alumni (Langsung ke E-Alumni & Tracer Study) -->
                        <li class="nav-item">
                            <a class="nav-link <?= (strpos(uri_string(), 'alumni') !== false || strpos(uri_string(), 'tracer') !== false) ? 'active' : '' ?>"
                                href="<?= base_url('alumni') ?>">
                                Alumni
                            </a>
                        </li>

                        <!-- 6. Kontak (Hubungi Kami) -->
                        <li class="nav-item">
                            <a class="nav-link <?= (uri_string() == 'web/kontak' || uri_string() == 'kontak-sekolah') ? 'active' : '' ?>"
                                href="<?= base_url('web/kontak') ?>">Kontak</a>
                        </li>

                        <!-- Mobile APK Download Button -->
                        <li class="nav-item d-lg-none mt-3 pt-3 border-top">
                            <a href="<?= base_url('downloads/sasti-v1.2.apk') ?>" download="sasti-v1.2.apk"
                                class="btn btn-success btn-sm w-100 rounded-pill py-2 fw-bold d-flex align-items-center justify-content-center gap-2 text-white shadow-sm">
                                <i class="bi bi-android2 fs-5"></i> Download Sasti APK Mobile (v1.2)
                            </a>
                        </li>
                    </ul>

                    <!-- Action Buttons -->
                    <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
                        <!-- Desktop APK Download Button -->
                        <a href="<?= base_url('downloads/sasti-v1.2.apk') ?>" download="sasti-v1.2.apk" 
                            class="btn btn-outline-success rounded-pill px-3 py-1 d-none d-lg-inline-flex align-items-center gap-2 fw-semibold shadow-sm"
                            title="Download Aplikasi SASTI Mobile (Android APK v1.2)" style="font-size: 0.88rem; border-width: 1.5px;">
                            <i class="bi bi-android2 text-success fs-6"></i>
                            <span>Download APK</span>
                        </a>

                        <!-- Direct SASTI SIAGA ERP Button -->
                        <a href="https://siaga.sman4-tsm.sch.id" class="btn-portal-sasti"
                            title="Masuk ke Sistem Informasi & Manajemen Terpadu SASTI">
                            <span class="badge-pulsing"></span>
                            <span>SASTI</span>
                            <i class="bi bi-arrow-right-circle-fill"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>