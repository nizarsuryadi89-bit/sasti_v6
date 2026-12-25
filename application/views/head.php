<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SASTI - PATAS 2025</title>
    <link rel="icon" href="<?= base_url('assets/logo_patas.png') ?>" type="image/png">
    <?php $this->load->view('components/pwa_head'); ?>
    <!-- ===== CSS FRAMEWORKS ===== -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <!-- <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet"> -->
    <!-- ===== FONTS ===== -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Roboto:wght@300;400;500;700&family=JetBrains+Mono:wght@400;500;700&display=swap"
        rel="stylesheet">
    <!-- ===== JAVASCRIPT LIBRARIES ===== -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


    <!-- ===== MATHJAX FOR MATH SYMBOLS ===== -->
    <script id="MathJax-script" async src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>

    <!-- ===== FLASH MESSAGES ===== -->
    <?php if ($this->session->flashdata('success')): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({ icon: 'success', title: 'Berhasil!', text: '<?= $this->session->flashdata('success') ?>', confirmButtonText: 'OK', confirmButtonColor: '#10b981', background: '#f8fafc', backdrop: 'rgba(0,0,0,0.4)' });
            });
        </script>
        <?php
    endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({ icon: 'error', title: 'Oops...', text: '<?= $this->session->flashdata('error') ?>', confirmButtonText: 'OK', confirmButtonColor: '#ef4444', background: '#f8fafc', backdrop: 'rgba(0,0,0,0.4)' });
            });
        </script>
        <?php
    endif; ?>
    <?php if ($this->session->flashdata('logout')): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({ icon: 'success', title: 'Logout Berhasil!', text: '<?= $this->session->flashdata('logout') ?>', confirmButtonText: 'OK', confirmButtonColor: '#10b981', background: '#f8fafc', backdrop: 'rgba(0,0,0,0.4)' });
            });
        </script>
        <?php
    endif; ?>
    <!-- ===== CUSTOM STYLES ===== -->
    <?php if (isset($_GET['nomenu']) && $_GET['nomenu'] == 1): ?>
        <style>
            .navbar,
            nav,
            .sidebar,
            .sidebar-backdrop,
            .sidebar-overlay,
            .top-header,
            .mobile-header,
            #sidebar,
            .nav-spacer,
            .mobile-dock {
                display: none !important;
            }

            body {
                padding-left: 0 !important;
                padding-top: 0 !important;
                padding-bottom: 0 !important;
                background: #f8fafc !important;
            }

            .container-fluid,
            .content-wrapper,
            .main-content {
                padding-top: 1rem !important;
                margin-top: 0 !important;
                margin-left: 0 !important;
            }
        </style>
    <?php endif; ?>
    <style>
        :root {
            /* Theme Colors */
            --p-primary: #6366f1;
            --p-primary-light: #818cf8;
            --p-primary-soft: rgba(99, 102, 241, 0.08);
            --p-dark: #0f172a;
            --p-dark-soft: #1e293b;
            --p-success: #10b981;
            --p-warning: #f59e0b;
            --p-danger: #ef4444;
            --p-info: #06b6d4;
            --p-bg: #f8fafc;
            --p-card-bg: rgba(255, 255, 255, 0.95);
            --p-glass: rgba(255, 255, 255, 0.75);
            --p-border: rgba(226, 232, 240, 0.6);
            --p-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            --p-shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            --nav-height: 72px;

            /* Typography Scale & Fonts */
            --font-main: 'Inter', 'Roboto', 'SF Pro Text', 'Segoe UI', system-ui, -apple-system, sans-serif;
            --font-mono: 'JetBrains Mono', 'Inter', monospace;

            --text-page-title: clamp(20px, 2vw, 24px);
            --text-sub-title: clamp(14px, 1.5vw, 16px);
            --text-main: clamp(13px, 1vw, 14px);
            --text-data: clamp(11px, 1vw, 12px);
            --text-small: clamp(10px, 0.8vw, 11px);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* --- Global Typography Application --- */
        body {
            font-family: var(--font-main);
            font-size: var(--text-main);
            background: #f8fafc;
            background-image:
                radial-gradient(at 0% 0%, rgba(99, 102, 241, 0.05) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(16, 185, 129, 0.05) 0px, transparent 50%);
            min-height: 100vh;
            color: #334155;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* Page Title */
        h1,
        h2,
        .page-title {
            font-size: var(--text-page-title) !important;
            font-weight: 700 !important;
            font-family: var(--font-main);
        }

        /* Sub-title / Card Title */
        h3,
        h4,
        h5,
        h6,
        .card-title,
        .sub-title {
            font-size: var(--text-sub-title) !important;
            font-weight: 600 !important;
            font-family: var(--font-main);
        }

        /* Main Text / Form Label / Buttons */
        p,
        .form-label,
        .form-control,
        .btn,
        .nav-link,
        .dropdown-item {
            font-size: var(--text-main);
            font-family: var(--font-main);
        }

        .form-label {
            font-weight: 500;
        }

        /* Data Tables */
        table,
        .table,
        th,
        td,
        .table-data {
            font-size: var(--text-data);
        }

        th {
            font-weight: 600;
        }

        /* Small Text / Time */
        small,
        .small,
        .text-muted,
        .text-small,
        .badge {
            font-size: var(--text-small);
        }

        /* Numerics & Finances */
        .numeric,
        .financial,
        .angka,
        td.text-end,
        th.text-end {
            font-family: var(--font-mono) !important;
            font-variant-numeric: tabular-nums;
        }

        /* --- Global UI Utilities --- */
        .p-glass {
            background: var(--p-glass);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--p-border);
        }

        .p-card {
            background: white;
            border-radius: 16px;
            border: 1px solid var(--p-border);
            box-shadow: var(--p-shadow);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .p-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--p-shadow-lg);
        }

        /* --- Premium Hero Component --- */
        .global-premium-hero {
            background-color: var(--sidebar-bg);
            color: white;
            border-radius: 16px;
            padding: 0.75rem 1.5rem;
            /* Reduced height */
            margin-bottom: 1.5rem;
            box-shadow: 0 10px 30px -10px rgba(30, 41, 59, 0.4);
        }

        .global-premium-hero h2 {
            font-size: 1.5rem;
            margin-bottom: 0.25rem !important;
        }

        .global-premium-hero p {
            font-size: 0.85rem;
        }

        /* Simple breadcrumb style */
        .hero-breadcrumb {
            font-size: 0.75rem;
            margin-bottom: 0.5rem;
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }

        .hero-breadcrumb a {
            color: #64748b;
            text-decoration: none;
            transition: color 0.2s;
        }

        .hero-breadcrumb a:hover {
            color: var(--p-primary);
        }

        .hero-breadcrumb .separator {
            color: #94a3b8;
            font-size: 0.65rem;
        }

        .hero-breadcrumb .current {
            color: var(--p-dark);
            font-weight: 500;
        }

        /* --- Sidebar & Layout --- */
        :root {
            --sidebar-width: 260px;
            --sidebar-bg: #1e293b;
            /* Dark theme */
            --sidebar-hover: #334155;
            --sidebar-active: #2563eb;
            --sidebar-text: #e2e8f0;
            --sidebar-text-muted: #94a3b8;
        }

        body {
            <?php if ($this->session->userdata('user_id') && !in_array($this->session->userdata('level'), ['siswa', 'orangtua', 'kantin', 'kasir'])): ?>
                padding-left: var(--sidebar-width);
            <?php else: ?>
                padding-left: 0;
            <?php endif; ?>
            transition: padding-left 0.3s ease;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: var(--sidebar-width);
            background-color: var(--sidebar-bg);
            color: var(--sidebar-text);
            z-index: 1040;
            overflow-y: auto;
            overflow-x: hidden;
            transition: transform 0.3s ease;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }

        .sidebar-brand {
            height: 72px;
            display: flex;
            align-items: center;
            padding: 0 1.5rem;
            background-color: rgba(0, 0, 0, 0.1);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .sidebar-brand img {
            height: 35px;
            filter: brightness(0) invert(1);
        }

        .sidebar-profile {
            padding: 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .sidebar-profile .avatar-circle {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: var(--p-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            flex-shrink: 0;
        }

        .sidebar-profile .profile-info {
            overflow: hidden;
        }

        .sidebar-profile .profile-name {
            font-weight: 600;
            font-size: 0.95rem;
            color: white;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .sidebar-profile .profile-role {
            font-size: 0.75rem;
            color: var(--sidebar-text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .sidebar-nav {
            padding: 1rem 0;
            list-style: none;
            margin: 0;
        }

        .sidebar-heading {
            padding: 0.5rem 1.5rem;
            font-size: 0.7rem;
            font-weight: 700;
            color: var(--sidebar-text-muted);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-top: 10px;
        }

        .sidebar-item {
            padding: 0 1rem;
            margin-bottom: 4px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            color: var(--sidebar-text);
            text-decoration: none;
            border-radius: 10px;
            transition: all 0.2s;
            font-weight: 500;
            font-size: 0.88rem;
            border: 1px solid transparent;
        }

        .sidebar-link i.bi {
            font-size: 1.15rem;
            margin-right: 12px;
            width: 20px;
            text-align: center;
            color: var(--sidebar-text-muted);
            transition: color 0.2s;
        }

        .sidebar-link:hover,
        .sidebar-link[aria-expanded="true"] {
            background-color: rgba(255, 255, 255, 0.05);
            color: white;
        }

        .sidebar-link:hover i.bi,
        .sidebar-link[aria-expanded="true"] i.bi {
            color: white;
        }

        .sidebar-link.active {
            background-color: rgba(59, 130, 246, 0.1);
            border-color: #3b82f6;
            color: white;
        }

        .sidebar-link.active i.bi {
            color: #3b82f6;
        }

        .sidebar-dropdown .sidebar-submenu {
            list-style: none;
            padding: 0;
            margin: 0;
            background: rgba(0, 0, 0, 0.15);
            border-radius: 8px;
            margin-top: 4px;
            overflow: hidden;
        }

        .sidebar-submenu .sidebar-link {
            padding: 0.6rem 1rem 0.6rem 3rem;
            font-size: 0.85rem;
            font-weight: 400;
        }

        .sidebar-link .toggle-icon {
            margin-left: auto;
            margin-right: 0;
            transition: transform 0.3s;
            font-size: 0.8rem;
        }

        .sidebar-link[aria-expanded="true"] .toggle-icon {
            transform: rotate(180deg);
        }

        .top-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 72px;
            background: white;
            padding: 0 1.5rem;
            border-bottom: 1px solid var(--p-border);
            position: sticky;
            top: 0;
            z-index: 1020;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }

        body.sidebar-toggled {
            padding-left: 0 !important;
        }
        body.sidebar-toggled .sidebar {
            transform: translateX(-100%) !important;
        }

        /* Mobile Header */
        .mobile-header {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 60px;
            background: white;
            z-index: 1030;
            padding: 0 1rem;
            align-items: center;
            justify-content: space-between;
            box-shadow: var(--p-shadow);
        }

        /* Responsive Overrides */
        @media (max-width: 991.98px) {
            body {
                padding-left: 0;
                <?php if ($this->session->userdata('user_id') && !in_array($this->session->userdata('level'), ['siswa', 'orangtua', 'kantin', 'kasir'])): ?>
                    padding-top: 60px;
                <?php else: ?>
                    padding-top: 0;
                <?php endif; ?>
            }

            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .mobile-header {
                display: flex;
            }

            .top-header {
                display: none !important;
            }

            .sidebar-overlay {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.5);
                z-index: 1035;
                display: none;
                opacity: 0;
                transition: opacity 0.3s;
            }

            .sidebar-overlay.show {
                display: block;
                opacity: 1;
            }
        }

        /* Mobile Specifics */
        @media (max-width: 991.98px) {
            .navbar-modern {
                height: auto;
                padding: 0.6rem 0;
            }

            .navbar-collapse {
                background: white;
                border: 1px solid var(--p-border);
                border-radius: 20px;
                padding: 1.25rem;
                margin-top: 12px;
                box-shadow: var(--p-shadow-lg);
                max-height: 80vh;
                overflow-y: auto;
            }

            .navbar-nav {
                gap: 8px;
            }

            .nav-link {
                padding: 0.8rem 1.2rem !important;
                background: #f8fafc;
                border: 1px solid #f1f5f9;
            }

            .navbar-collapse .dropdown-menu {
                border: none;
                box-shadow: none;
                padding: 0 0 0 1rem;
                margin: 0;
                background: transparent;
                border-left: 2px solid var(--p-primary-soft);
                border-radius: 0;
            }

            .navbar-collapse .dropdown-item {
                padding: 0.7rem 1rem;
                background: transparent !important;
                transform: none !important;
            }

            .profile-nav-toggle {
                margin-top: 10px;
                background: var(--p-primary-soft);
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <?php
    $user_id = $this->session->userdata('user_id');
    $lvl = $this->session->userdata('level');
    $user_foto_top = '';
    if ($user_id && !in_array($lvl, ['siswa', 'orangtua', 'kantin', 'kasir'], TRUE)) {
        $CI =& get_instance();
        $guru_top = null;
        $username = $this->session->userdata('username');
        if ($username) {
            $guru_top = $CI->db->select('foto')->get_where('tbl_guru', ['guru_nip' => $username])->row();
        }
        if (!$guru_top && $this->session->userdata('guru_id')) {
            $guru_top = $CI->db->select('foto')->get_where('tbl_guru', ['guru_id' => $this->session->userdata('guru_id')])->row();
        }
        if ($guru_top && !empty($guru_top->foto)) {
            $foto_filename = basename((string) $guru_top->foto);
            $foto_path = FCPATH . 'assets/foto_guru/' . $foto_filename;
            if (is_file($foto_path)) {
                $user_foto_top = base_url('assets/foto_guru/' . rawurlencode($foto_filename));
            }
        }
    }

    if ($user_id && $lvl != 'siswa' && $lvl != 'orangtua' && $lvl != 'kantin' && $lvl != 'kasir'):
        ?>
        <?php
        $c_role = $this->session->userdata('current_role') ?: $this->session->userdata('level');
        ?>
        <!-- Mobile Header (Visible only on small screens) -->
        <div class="mobile-header">
            <a class="navbar-brand d-flex align-items-center" href="<?= base_url('home') ?>">
                <img src="<?= base_url('assets/logo_sasti_baru.png') ?>" alt="SASTI PATAS"
                    style="height: 30px; object-fit: contain;">
            </a>
            
            <div class="d-flex align-items-center gap-2 gap-sm-3">
                <!-- DM Inbox Mobile -->
                <?php $this->load->view('components/pesan_navbar_dropdown'); ?>

                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center gap-2 text-decoration-none dropdown-toggle"
                        data-bs-toggle="dropdown" aria-expanded="false" style="color: inherit;">
                        <?php if (!empty($user_foto_top)): ?>
                            <img src="<?= $user_foto_top ?>" alt="Profile" class="rounded-circle"
                                style="width: 32px; height: 32px; object-fit: cover; border: 2px solid var(--p-border);">
                        <?php else: ?>
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold"
                                style="width: 32px; height: 32px; font-size: 0.85rem;">
                                <?= strtoupper(substr($this->session->userdata('nama'), 0, 1)) ?>
                            </div>
                        <?php endif; ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="min-width: 200px; background-color: white !important;">
                        <li>
                            <h6 class="dropdown-header">
                                <?= strtoupper(str_replace('_', ' ', $c_role)) ?>
                            </h6>
                        </li>
                        <li><a class="dropdown-item py-2" href="<?= base_url('profile') ?>"><i
                                    class="bi bi-person me-2"></i> Profile</a></li>
                        <li><a class="dropdown-item py-2" href="<?= base_url('profile/edit_profil') ?>"><i
                                    class="bi bi-gear me-2"></i> Pengaturan</a></li>

                        <?php 
                        $roles = $this->session->userdata('roles');
                        if (!empty($roles) && count($roles) > 1): 
                        ?>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <h6 class="dropdown-header text-primary fw-bold"><i class="bi bi-person-lines-fill me-1"></i> Ganti Hak Akses</h6>
                            </li>
                            <?php foreach($roles as $r): ?>
                                <li>
                                    <a class="dropdown-item py-2 <?= ($c_role == $r) ? 'active bg-primary bg-opacity-10 text-primary fw-bold' : '' ?>" href="<?= base_url('auth/switch_role/'.$r) ?>">
                                        <i class="bi bi-arrow-right-short me-1"></i> <?= strtoupper(str_replace('_', ' ', $r)) ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        <?php endif; ?>

                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item py-2 text-danger btnLogoutAction" href="#"><i
                                    class="bi bi-box-arrow-right me-2"></i> Keluar</a></li>
                    </ul>
                </div>
                
                <button class="btn border-0 shadow-none p-0" type="button" id="mobileMenuToggle">
                    <i class="bi bi-list fs-1 text-dark"></i>
                </button>
            </div>
        </div>
        <div class="sidebar-overlay" id="sidebarOverlay"></div>
        <header class="top-header">
            <!-- Left Side: Toggle & Brand -->
            <div class="d-flex align-items-center gap-2 gap-md-3">
                <button class="btn border-0 shadow-none p-1 d-flex align-items-center justify-content-center" type="button"
                    id="mainMenuToggle">
                    <i class="bi bi-list fs-4 text-dark"></i>
                </button>
                <a href="<?= base_url('home') ?>" class="d-flex align-items-center gap-2 text-decoration-none">
                    <img src="<?= base_url('assets/logo_sasti_baru.png') ?>" alt="SASTI"
                        style="height: 28px; object-fit: contain;">
                    <span class="fw-bold fs-5 d-none d-sm-block text-dark">SASTI</span>
                    <span class="badge bg-primary bg-opacity-10 text-primary d-none d-sm-block">v5.0</span>
                </a>
                <div class="border-start ms-2 ps-3 d-none d-lg-block">
                    <div class="hero-breadcrumb mb-0" style="font-size: 0.85rem;">
                        <?php
                        $segments = $this->uri->segment_array();
                        $breadcrumbs = [];
                        $url = base_url();
                        if (empty($segments)) {
                            $breadcrumbs[] = ['name' => 'Dashboard', 'url' => $url, 'active' => true];
                        } else {
                            $breadcrumbs[] = ['name' => 'Dashboard', 'url' => $url, 'active' => false];
                            $current_url = base_url();
                            $total_segments = count($segments);
                            $i = 1;
                            foreach ($segments as $segment) {
                                $current_url .= $segment . '/';
                                $name = ucwords(str_replace(['_', '-'], ' ', $segment));
                                $is_active = ($i == $total_segments);
                                if (!is_numeric($segment)) {
                                    $breadcrumbs[] = [
                                        'name' => $name,
                                        'url' => $current_url,
                                        'active' => $is_active
                                    ];
                                }
                                $i++;
                            }
                        }
                        foreach ($breadcrumbs as $idx => $crumb): ?>
                            <?php if ($crumb['active']): ?>
                                <span class="current"><?= htmlspecialchars($crumb['name']) ?></span>
                            <?php else: ?>
                                <a href="<?= $crumb['url'] ?>"><?= htmlspecialchars($crumb['name']) ?></a>
                                <span class="separator"><i class="bi bi-chevron-right"></i></span>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Right Side: Actions & Profile -->
            <div class="ms-auto d-flex align-items-center gap-2 gap-md-3">

                <!-- Notifications -->
                <?php
                $notif_reset_count = 0;
                $notif_reset_list = [];
                if ($this->session->userdata('level') == 'admin' || $this->session->userdata('level') == 'superadmin' || $this->session->userdata('level') == 'guru') {
                    $CI =& get_instance();
                    
                    $guru_notif = null;
                    if ($this->session->userdata('level') == 'guru') {
                        $CI->load->model('Guru_model');
                        $guru_notif = $CI->Guru_model->get_guru_by_nip($this->session->userdata('username'));
                    }

                    $CI->db->select('tbl_reset_password.*, tbl_siswa.nama as nama_siswa, tbl_rombel.rombel_nama, tbl_guru.guru_namalengkap');
                    $CI->db->from('tbl_reset_password');
                    $CI->db->join('tbl_siswa', 'tbl_siswa.nim = tbl_reset_password.username', 'left');
                    $CI->db->join('tbl_rombel', 'tbl_rombel.rombel_id = tbl_siswa.rombel_id', 'left');
                    $CI->db->join('tbl_guru', 'tbl_guru.guru_nip = tbl_reset_password.username', 'left');
                    $CI->db->where('tbl_reset_password.status', 'pending');
                    
                    if ($this->session->userdata('level') == 'guru') {
                        if ($guru_notif) {
                            $CI->db->join('tbl_tahunajaran', 'tbl_tahunajaran.tahun_id = tbl_rombel.tahun_id');
                            $CI->db->where('tbl_rombel.walikelas_id', $guru_notif['guru_id']);
                            $CI->db->where('tbl_tahunajaran.status', 'Aktif');
                        } else {
                            $CI->db->where('1=0');
                        }
                    }
                    $notif_reset_list = $CI->db->get()->result();
                    $notif_reset_count = count($notif_reset_list);
                }
                ?>
                <div class="dropdown d-none d-md-block">
                    <button class="btn btn-light rounded-circle border p-2 position-relative d-flex align-items-center justify-content-center"
                        style="width: 38px; height: 38px;" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-bell-fill text-secondary"></i>
                        <?php if ($notif_reset_count > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                            style="font-size: 0.6rem; margin-top: 6px; margin-left: -6px;">
                            <?= $notif_reset_count ?>
                        </span>
                        <?php endif; ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-0" style="width: 320px; max-height: 400px; overflow-y: auto; border-radius: 12px;">
                        <li class="p-3 bg-light border-bottom sticky-top" style="border-radius: 12px 12px 0 0; z-index: 2;">
                            <h6 class="mb-0 fw-bold"><i class="bi bi-bell-fill me-2 text-primary"></i>Notifikasi</h6>
                        </li>
                        <?php if ($notif_reset_count > 0): ?>
                            <?php foreach ($notif_reset_list as $notif): ?>
                            <li>
                                <a class="dropdown-item py-3 border-bottom d-flex align-items-start gap-3 text-wrap" href="<?= base_url('home') ?>">
                                    <div class="bg-warning bg-opacity-10 text-warning p-2 rounded-circle mt-1" style="width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;">
                                        <i class="bi bi-key-fill fs-6"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="fw-bold text-dark" style="font-size: 0.85rem; line-height: 1.2;"><?= !empty($notif->nama_siswa) ? htmlspecialchars($notif->nama_siswa) : (!empty($notif->guru_namalengkap) ? htmlspecialchars($notif->guru_namalengkap) : 'Akun (Staff/Guru)') ?></div>
                                        <div class="text-muted mt-1" style="font-size: 0.75rem; white-space: normal;">Meminta reset password <?= $notif->rombel_nama ? '(Kelas ' . htmlspecialchars($notif->rombel_nama) . ')' : (!empty($notif->guru_namalengkap) ? '(Guru/Pendidik)' : '') ?></div>
                                        <div class="text-muted mt-1" style="font-size: 0.65rem;"><i class="bi bi-clock me-1"></i> <?= date('d/m/Y H:i', strtotime($notif->created_at)) ?></div>
                                    </div>
                                </a>
                            </li>
                            <?php endforeach; ?>
                            <li class="p-2 text-center sticky-bottom bg-white" style="border-radius: 0 0 12px 12px;">
                                <a href="<?= base_url('home') ?>" class="text-primary text-decoration-none small fw-bold">Tindak Lanjuti di Dashboard</a>
                            </li>
                        <?php else: ?>
                            <li class="p-5 text-center text-muted">
                                <i class="bi bi-bell-slash fs-1 d-block mb-3 text-black-50 opacity-50"></i>
                                <span class="small fw-medium">Tidak ada notifikasi baru</span>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>

                <!-- DM Inbox (Pesan Masuk) -->
                <?php $this->load->view('components/pesan_navbar_dropdown'); ?>

                <!-- Location -->
                <?php
                if (!isset($school_name)) {
                    $CI =& get_instance();
                    $sekolah_data = $CI->db->select('sekolah')->get('tbl_sekolah')->row();
                    $school_name = $sekolah_data ? $sekolah_data->sekolah : 'SASTI';
                }
                ?>
                <div class="dropdown d-none d-lg-block">
                    <button
                        class="btn btn-light rounded-pill border px-3 dropdown-toggle text-dark fw-medium d-flex align-items-center gap-2"
                        type="button" data-bs-toggle="dropdown" style="font-size: 0.85rem;">
                        <i class="bi bi-geo-alt-fill text-danger"></i>
                        <?= htmlspecialchars($school_name) ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li><a class="dropdown-item" href="#">Utama</a></li>
                    </ul>
                </div>

                <!-- Profile Dropdown -->
                <div class="dropdown ms-1 ms-md-2 border-start ps-2 ps-md-3">
                    <a href="#" class="d-flex align-items-center gap-2 text-decoration-none dropdown-toggle"
                        data-bs-toggle="dropdown" aria-expanded="false" style="color: inherit;">
                        <?php if (!empty($user_foto_top)): ?>
                            <img src="<?= $user_foto_top ?>" alt="Profile" class="rounded-circle"
                                style="width: 38px; height: 38px; object-fit: cover; border: 2px solid var(--p-border);">
                        <?php else: ?>
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold"
                                style="width: 38px; height: 38px;">
                                <?= strtoupper(substr($this->session->userdata('nama'), 0, 1)) ?>
                            </div>
                        <?php endif; ?>
                        <span class="text-dark fw-semibold d-none d-md-block" style="font-size: 0.9rem;">
                            <?= $this->session->userdata('nama') ?>
                        </span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="min-width: 200px; background-color: white !important;">
                        <li>
                            <h6 class="dropdown-header">
                                <?php
                                $c_role = $this->session->userdata('current_role') ?: $this->session->userdata('level');
                                echo strtoupper(str_replace('_', ' ', $c_role));
                                ?>
                            </h6>
                        </li>
                        <li><a class="dropdown-item py-2" href="<?= base_url('profile') ?>"><i
                                    class="bi bi-person me-2"></i> Profile</a></li>
                        <li><a class="dropdown-item py-2" href="<?= base_url('profile/edit_profil') ?>"><i
                                    class="bi bi-gear me-2"></i> Pengaturan</a></li>

                        <?php 
                        $roles = $this->session->userdata('roles');
                        if (!empty($roles) && count($roles) > 1): 
                        ?>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <h6 class="dropdown-header text-primary fw-bold"><i class="bi bi-person-lines-fill me-1"></i> Ganti Hak Akses</h6>
                            </li>
                            <?php foreach($roles as $r): ?>
                                <li>
                                    <a class="dropdown-item py-2 <?= ($c_role == $r) ? 'active bg-primary bg-opacity-10 text-primary fw-bold' : '' ?>" href="<?= base_url('auth/switch_role/'.$r) ?>">
                                        <i class="bi bi-arrow-right-short me-1"></i> <?= strtoupper(str_replace('_', ' ', $r)) ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        <?php endif; ?>

                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item py-2 text-danger btnLogoutAction" href="#"><i
                                    class="bi bi-box-arrow-right me-2"></i> Keluar</a></li>
                    </ul>
                </div>
            </div>
        </header>
        <aside class="sidebar" id="sidebar">
            <!-- Brand -->
            <!-- <div class="sidebar-brand">
                <a href="<?= base_url('home') ?>" class="text-decoration-none w-100 text-center">
                    <img src="<?= base_url('assets/logo_sasti_baru.png') ?>" alt="SASTI PATAS">
                </a>
            </div> -->

            <!-- Profile Section -->
            <?php if ($this->session->userdata('user_id')): ?>
                <div class="sidebar-profile">
                    <?php
                    $user_foto = $user_foto_top;
                    ?>

                    <?php if (!empty($user_foto)): ?>
                        <div class="avatar-circle" style="background: transparent; border: 2px solid rgba(255,255,255,0.2);">
                            <img src="<?= $user_foto ?>" alt="Profile"
                                style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">
                        </div>
                    <?php else: ?>
                        <div class="avatar-circle">
                            <?= strtoupper(substr($this->session->userdata('nama'), 0, 1)) ?>
                        </div>
                    <?php endif; ?>

                    <div class="profile-info">
                        <div class="profile-name"><?= $this->session->userdata('nama') ?></div>
                        <div class="profile-role">
                            <?php
                            $c_role = $this->session->userdata('current_role') ?: $this->session->userdata('level');
                            echo strtoupper(str_replace('_', ' ', $c_role));
                            ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Navigation Content -->
            <ul class="sidebar-nav accordion" id="sidebarAccordion">
                <?php
                $level = $this->session->userdata('level');
                $is_walikelas = false;
                if ($level == 'guru') {
                    $username = $this->session->userdata('username');
                    $CI =& get_instance();
                    $CI->load->model('Guru_model');
                    $guru = $CI->Guru_model->get_guru_by_nip($username);
                    if ($guru) {
                        // Dynamic walikelas check
                        $CI->db->where('walikelas_id', $guru['guru_id']);
                        $CI->db->join('tbl_tahunajaran', 'tbl_rombel.tahun_id = tbl_tahunajaran.tahun_id');
                        $CI->db->where('tbl_tahunajaran.status', 'Aktif');
                        $is_walikelas = $CI->db->get('tbl_rombel')->num_rows() > 0;

                        // Dynamically set guru_id session if missing
                        if (!$CI->session->userdata('guru_id')) {
                            $CI->session->set_userdata('guru_id', $guru['guru_id']);
                        }

                        // Dynamic BK check to ensure it is always up-to-date in session
                        $mapel = strtolower($guru['guru_mapel']);
                        $is_bk_mapel = (strpos($mapel, 'bk') !== false || strpos($mapel, 'konseling') !== false || strpos($mapel, 'bimbingan') !== false);

                        // Also check roles
                        $roles_query = $CI->db->get_where('tbl_role_akses', ['username' => $guru['guru_nip']]);
                        $has_bk_role = false;
                        foreach ($roles_query->result() as $r) {
                            if (strtolower($r->role) === 'bk') {
                                $has_bk_role = true;
                            }
                        }

                        if ($is_bk_mapel || $has_bk_role) {
                            $CI->session->set_userdata('is_bk', true);
                        }
                    }
                }
                ?>
                
<?php 
                $level = isset($level) ? $level : '';
                $current_role = $this->session->userdata('current_role') ?: $level;
                
                $user_roles = [$current_role];
                
                // 'guru_umum' di UI sama dengan 'guru' di database (tbl_menu)
                if (in_array('guru_umum', $user_roles)) {
                    $user_roles[] = 'guru';
                }
                
                // (Dihapus: Logika untuk selalu menyertakan menu guru dihapus agar menu benar-benar terisolasi sesuai peran yang dipilih)
                
                // Tambahan: Pastikan peran spesifik seperti walikelas atau bk tetap diberikan jika user sedang di peran guru_umum
                // (Ini opsional, tapi berdasarkan permintaan user, sepertinya mereka ingin menu terpisah total.
                // Jika mereka sedang di 'walikelas', mereka HANYA melihat menu walikelas.
                // Jika mereka sedang di 'guru_umum', apakah mereka melihat menu walikelas? 
                // Karena UI memiliki tombol pindah peran, lebih baik kita buat benar-benar terpisah sesuai peran aktif).
                // Maka, kita TIDAK perlu lagi auto-inject 'walikelas' atau 'bk' ke dalam $user_roles jika mereka sedang di 'guru_umum'.


                
                $current_user_id  = (string) ($this->session->userdata('user_id') ?? '');
                $current_username = (string) ($this->session->userdata('username') ?? '');

                $has_user_direct_grant = function ($item, $uid, $uname) {
                    $user_array = array_filter(array_map('trim', explode(',', (string) ($item->akses_users ?? ''))), 'strlen');
                    if ($uid !== '' && in_array($uid, $user_array, true)) {
                        return true;
                    }
                    if ($uname !== '' && in_array($uname, $user_array, true)) {
                        return true;
                    }
                    return false;
                };

                $has_menu_access = function ($item, $roles_to_check, $uid, $uname) use ($has_user_direct_grant) {
                    $akses_array = array_filter(array_map('trim', explode(',', (string) ($item->akses_role ?? ''))), 'strlen');
                    foreach ($roles_to_check as $r) {
                        if (in_array(trim((string) $r), $akses_array, true)) {
                            return true;
                        }
                    }
                    return $has_user_direct_grant($item, $uid, $uname);
                };

                // Fetch Menus
                $menus = $this->db->query("SELECT * FROM tbl_menu WHERE is_active = 1 ORDER BY urutan ASC")->result();
                
                $current_kategori = '';
                
                foreach ($menus as $m) {
                    $parent_access = $has_menu_access($m, $user_roles, $current_user_id, $current_username);

                    if ($m->url != '#') {
                        if (!$parent_access) continue;

                        if ($m->kategori != $current_kategori && !empty($m->kategori)) {
                            $current_kategori = $m->kategori;
                            if ($current_kategori == 'MAIN NAVIGATION') {
                                echo '<div class="sidebar-heading">MAIN NAVIGATION</div>';
                            } else {
                                echo '<div class="sidebar-heading mt-4">'.$current_kategori.'</div>';
                            }
                        }
                        ?>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="<?= base_url($m->url) ?>">
                                <i class="<?= $m->icon ?>"></i> <?= $m->title ?>
                            </a>
                        </li>
                        <?php
                    } else {
                        $submenus = $this->db->query("SELECT * FROM tbl_submenu WHERE menu_id = {$m->id} AND is_active = 1 ORDER BY urutan ASC")->result();
                        
                        $valid_submenus = [];
                        foreach ($submenus as $sub) {
                            if ($parent_access) {
                                if ($has_menu_access($sub, $user_roles, $current_user_id, $current_username)) {
                                    $valid_submenus[] = $sub;
                                }
                            } else {
                                // Jika parent menu tidak dibuka untuk role user, tampilkan hanya submenu yang diberi akses perorangan
                                if ($has_user_direct_grant($sub, $current_user_id, $current_username)) {
                                    $valid_submenus[] = $sub;
                                }
                            }
                        }
                        
                        if (count($valid_submenus) > 0) {
                            if ($m->kategori != $current_kategori && !empty($m->kategori)) {
                                $current_kategori = $m->kategori;
                                if ($current_kategori == 'MAIN NAVIGATION') {
                                    echo '<div class="sidebar-heading">MAIN NAVIGATION</div>';
                                } else {
                                    echo '<div class="sidebar-heading mt-4">'.$current_kategori.'</div>';
                                }
                            }
                            $collapseId = 'collapseMenu_' . $m->id;
                            ?>
                            <li class="sidebar-item sidebar-dropdown">
                                <a class="sidebar-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#<?= $collapseId ?>" aria-expanded="false">
                                    <i class="<?= $m->icon ?>"></i> <?= $m->title ?>
                                    <i class="bi bi-chevron-down toggle-icon"></i>
                                </a>
                                <ul id="<?= $collapseId ?>" class="sidebar-submenu collapse" data-bs-parent="#sidebarAccordion">
                                    <?php 
                                    $cur_sub_kat = '';
                                    foreach ($valid_submenus as $sub): 
                                        if (!empty($sub->kategori_submenu) && $sub->kategori_submenu != $cur_sub_kat) {
                                            $cur_sub_kat = $sub->kategori_submenu;
                                            echo '<div class="sidebar-heading mt-2">'.$cur_sub_kat.'</div>';
                                        }
                                        
                                        if (strtolower($sub->url) === 'divider' || $sub->title === '-' || strtolower($sub->title) === 'divider') {
                                            echo '<hr class="border-secondary opacity-25 my-2 mx-4">';
                                        } else {
                                    ?>
                                        <li><a class="sidebar-link" href="<?= base_url($sub->url) ?>"><?= $sub->title ?></a></li>
                                    <?php 
                                        }
                                    endforeach; 
                                    ?>
                                </ul>
                            </li>
                            <?php
                        }
                    }
                }
                ?>

                <?php
                // Menu Khusus: Pelaporan KBM untuk Pengurus Kelas (KM / Sekretaris)
                if ($level == 'siswa') {
                    $km_nim = $this->session->userdata('username');
                    if (!empty($km_nim)) {
                        $is_pengurus_kelas = $this->db->select('rombel_id, rombel_nama')
                            ->group_start()
                                ->where('km_nim', $km_nim)
                                ->or_where('sekretaris_nim', $km_nim)
                            ->group_end()
                            ->get('tbl_rombel')->row();
                        if ($is_pengurus_kelas) {
                            ?>
                            <div class="sidebar-heading mt-3 text-warning">PENGURUS KELAS</div>
                            <li class="sidebar-item">
                                <a class="sidebar-link <?= ($this->uri->segment(1) == 'kbm') ? 'active' : '' ?>" href="<?= base_url('kbm') ?>" style="color: #fbbf24;">
                                    <i class="bi bi-clipboard2-check-fill text-warning"></i> Presensi KBM Guru
                                </a>
                            </li>
                            <?php
                        }
                    }
                }

                // Menu Monitoring KBM Guru dikelola melalui tbl_submenu (Setting Menu)
                ?>

                <?php
                // Menu Kurikulum Center (Tampil untuk dewan guru, kurikulum, & manajemen sekolah)
                $kc_roles = ['guru', 'guru_umum', 'kurikulum', 'wakasek', 'admin', 'administrator', 'superadmin', 'kepsek'];
                $cur_role_kc = $this->session->userdata('current_role') ?: $level;
                $all_roles_kc = $this->session->userdata('roles') ?: [];

                $already_in_menus = false;
                if (!empty($menus)) {
                    foreach ($menus as $m_item) {
                        if ($m_item->url == 'kurikulum' || strtolower($m_item->title) == 'kurikulum center') {
                            $already_in_menus = true;
                            break;
                        }
                    }
                }

                if (!$already_in_menus && (in_array($cur_role_kc, $kc_roles) || in_array($level, $kc_roles) || array_intersect($all_roles_kc, $kc_roles))) {
                    $is_kc_active = ($this->uri->segment(1) == 'kurikulum');
                    ?>
                    <div class="sidebar-heading mt-3 text-primary" style="font-size: 0.72rem; letter-spacing: 0.05em;">KURIKULUM</div>
                    <li class="sidebar-item">
                        <a class="sidebar-link <?= $is_kc_active ? 'active' : '' ?>" href="<?= base_url('kurikulum') ?>">
                            <i class="bi bi-mortarboard-fill text-primary"></i> Kurikulum Center
                        </a>
                    </li>
                    <?php
                }

                // Menu Simulasi Pembelajaran Game 3D (EduQuest 3D) untuk Guru, Admin, & Siswa
                $g3d_roles = ['guru', 'guru_umum', 'walikelas', 'bk', 'kurikulum', 'wakasek', 'admin', 'administrator', 'superadmin', 'kepsek', 'siswa'];
                $g3d_already = false;
                if (!empty($menus)) {
                    foreach ($menus as $m_item) {
                        if (strpos((string)$m_item->url, 'game3d') !== false) {
                            $g3d_already = true;
                            break;
                        }
                    }
                }
                if (!$g3d_already && (in_array($cur_role_kc, $g3d_roles) || in_array($level, $g3d_roles) || array_intersect($all_roles_kc, $g3d_roles))) {
                    $is_g3d_active = ($this->uri->segment(1) == 'game3d');
                    ?>
                    <div class="sidebar-heading mt-3 text-info" style="font-size: 0.72rem; letter-spacing: 0.05em;">PEMBELAJARAN 3D</div>
                    <li class="sidebar-item">
                        <a class="sidebar-link <?= $is_g3d_active ? 'active' : '' ?>" href="<?= base_url('game3d') ?>">
                            <i class="bi bi-badge-3d-fill text-info"></i> Simulasi Game 3D
                        </a>
                    </li>
                    <?php
                }
                ?>

                <!-- Menu Sarpras dikelola dinamis melalui tbl_menu & tbl_submenu (Setting Menu) -->

                <!-- Account Actions -->
                <li class="sidebar-item">
                    <a class="sidebar-link" href="<?= base_url('profile') ?>">
                        <i class="bi bi-person-badge"></i> Lihat Profile
                    </a>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link" href="<?= base_url('profile/edit_profil') ?>">
                        <i class="bi bi-gear"></i> Pengaturan Akun
                    </a>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link text-success" href="<?= base_url('panduan') ?>">
                        <i class="bi bi-book text-success"></i> Panduan
                    </a>
                </li>
                <li class="sidebar-item mt-2 mb-5 pb-5">
                    <a class="sidebar-link text-danger" href="#" id="btnLogout">
                        <i class="bi bi-box-arrow-right text-danger"></i> Keluar Sistem
                    </a>
                </li></ul>
        </aside>

        <?php
    endif; ?>

    <!-- ===== JAVASCRIPT FUNCTIONALITY ===== -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // ===== LOGOUT CONFIRMATION =====
            const btnLogout = document.getElementById('btnLogout');
            if (btnLogout && typeof Swal !== 'undefined') {
                btnLogout.addEventListener('click', function (e) {
                    e.preventDefault();
                    Swal.fire({
                        title: 'Logout?',
                        text: 'Anda yakin ingin keluar dari sistem?',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#ef4444',
                        cancelButtonColor: '#6b7280',
                        confirmButtonText: 'Ya, Logout',
                        cancelButtonText: 'Batal',
                        background: '#f8fafc',
                        backdrop: 'rgba(0,0,0,0.4)'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = '<?= base_url('auth/logout') ?>';
                        }
                    });
                });
            }

            // Handle logout links inside dropdown (class btnLogoutAction)
            document.querySelectorAll('.btnLogoutAction').forEach(function (el) {
                el.addEventListener('click', function (e) {
                    e.preventDefault();
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            title: 'Logout?',
                            text: 'Anda yakin ingin keluar dari sistem?',
                            icon: 'question',
                            showCancelButton: true,
                            confirmButtonColor: '#ef4444',
                            cancelButtonColor: '#6b7280',
                            confirmButtonText: 'Ya, Logout',
                            cancelButtonText: 'Batal',
                            background: '#f8fafc',
                            backdrop: 'rgba(0,0,0,0.4)'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = '<?= base_url('auth/logout') ?>';
                            }
                        });
                    }
                });
            });


            // ===== SIDEBAR MOBILE TOGGLE =====
            const mobileMenuToggle = document.getElementById('mobileMenuToggle');
            const sidebar = document.getElementById('sidebar');
            const sidebarOverlay = document.getElementById('sidebarOverlay');

            if (mobileMenuToggle && sidebar && sidebarOverlay) {
                function toggleSidebar() {
                    sidebar.classList.toggle('show');
                    sidebarOverlay.classList.toggle('show');
                }

                mobileMenuToggle.addEventListener('click', toggleSidebar);
                sidebarOverlay.addEventListener('click', toggleSidebar);
            }

            // ===== SIDEBAR DESKTOP TOGGLE =====
            const mainMenuToggle = document.getElementById('mainMenuToggle');
            if (mainMenuToggle) {
                mainMenuToggle.addEventListener('click', function () {
                    document.body.classList.toggle('sidebar-toggled');
                });
            }

            // ===== ACTIVE NAVIGATION HIGHLIGHTING =====
            const currentPath = window.location.pathname;
            const baseUrl = '<?= base_url() ?>';

            function normalizeUrl(url) {
                if (!url) return '';
                let normalized = url.replace(baseUrl, '').replace(/^\/+|\/+$/g, '').toLowerCase();
                return normalized;
            }

            const normalizedPath = normalizeUrl(currentPath);

            document.querySelectorAll('.sidebar-link').forEach(link => {
                const href = link.getAttribute('href');
                if (href && href !== '#' && href.indexOf(baseUrl) !== -1) {
                    const normalizedHref = normalizeUrl(href);
                    if (normalizedPath === normalizedHref || (normalizedHref && normalizedPath.startsWith(normalizedHref))) {
                        link.classList.add('active');
                        // Activate parent dropdown / accordion
                        const dropdown = link.closest('.sidebar-dropdown');
                        if (dropdown) {
                            const toggle = dropdown.querySelector('.sidebar-link[data-bs-toggle="collapse"]');
                            if (toggle) {
                                toggle.classList.add('active');
                                toggle.setAttribute('aria-expanded', 'true');
                            }
                            const submenu = dropdown.querySelector('.sidebar-submenu');
                            if (submenu) {
                                submenu.classList.add('show');
                            }
                        }
                    }
                }
            });

            // ===== RESTORE DROPDOWN FUNCTIONALITY =====
            // Manually initialize dropdowns if they aren't working automatically
            if (typeof bootstrap !== 'undefined') {
                var dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'))
                var dropdownList = dropdownElementList.map(function (dropdownToggleEl) {
                    return new bootstrap.Dropdown(dropdownToggleEl)
                })
            }

            // ===== SMOOTH SCROLLING =====
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    const href = this.getAttribute('href');
                    if (href !== '#' && href.length > 1) {
                        e.preventDefault();
                        const target = document.querySelector(href);
                        if (target) {
                            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        }
                    }
                });
            });
        });
    </script>
