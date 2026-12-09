<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SASTI Live 3D — Monitoring Sekolah & Pembelajaran</title>
    <link rel="icon" href="<?= base_url('assets/logo_patas.png') ?>" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@600;700;800&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --top-h: 56px;
            --bot-h: 50px;
            --panel-w: 400px;
        }

        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            max-width: 100vw;
            overflow: hidden;
            overflow-x: hidden;
            overscroll-behavior-x: none;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #e2e8f0;
            color: #0f172a;
            height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .outfit {
            font-family: 'Outfit', sans-serif;
        }

        /* Top Bar */
        .live-topbar {
            width: 100%;
            max-width: 100%;
            height: var(--top-h);
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            overflow: hidden;
            z-index: 30;
            flex-shrink: 0;
        }

        .brand-badge {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
        }

        /* Main Split */
        .live-main {
            flex: 1;
            display: flex;
            overflow: hidden;
            position: relative;
        }

        /* 3D Viewport */
        .viewport-wrap {
            flex: 1;
            position: relative;
            background: linear-gradient(180deg, #dbeafe 0%, #eff6ff 100%);
            overflow: hidden;
        }

        #canvas3d {
            width: 100%;
            height: 100%;
            display: block;
            cursor: grab;
        }

        #canvas3d:active {
            cursor: grabbing;
        }

        /* Floating HUD */
        .hud-card {
            position: absolute;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(226, 232, 240, 0.9);
            border-radius: 14px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
            z-index: 15;
        }

        .hud-top-left {
            top: 14px;
            left: 14px;
            padding: 10px 16px;
        }

        .hud-top-right {
            top: 14px;
            right: 14px;
            padding: 10px 14px;
        }

        .hud-stat-box {
            min-width: 62px;
            padding: 6px 10px;
            border-radius: 10px;
            text-align: center;
        }

        .hud-bottom-controls {
            bottom: 10px;
            left: 50%;
            transform: translateX(-50%);
            max-width: calc(100% - 20px);
            flex-wrap: nowrap;
            overflow-x: auto;
            overflow-y: hidden;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
            justify-content: flex-start;
            padding: 5px 8px;
            border-radius: 999px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .hud-bottom-controls .btn-group {
            flex-shrink: 0;
            flex-wrap: nowrap;
        }

        .ctrl-btn {
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #334155;
            font-size: 0.72rem;
            font-weight: 600;
            padding: 5px 10px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            flex-shrink: 0;
            white-space: nowrap;
            cursor: pointer;
            transition: all 0.2s;
        }

        .ctrl-btn:hover {
            background: #f1f5f9;
        }

        .ctrl-btn.active {
            background: #0f172a;
            color: #ffffff;
            border-color: #0f172a;
        }

        .building-filter-wrap {
            position: relative;
            display: inline-flex;
        }

        .building-filter-menu {
            position: absolute;
            bottom: 58px;
            left: 50%;
            transform: translateX(-50%);
            min-width: 275px;
            max-width: calc(100% - 20px);
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(12px);
            border: 1px solid #cbd5e1;
            border-radius: 14px;
            padding: 10px 12px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.18);
            z-index: 40;
            text-align: left;
        }

        .building-filter-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 5px 4px;
            border-radius: 8px;
            font-size: 0.76rem;
        }

        .building-filter-row:hover {
            background: #f1f5f9;
        }

        .btn-solo-wing {
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #334155;
            border-radius: 999px;
            font-size: 0.65rem;
            font-weight: 700;
            padding: 1px 8px;
            cursor: pointer;
        }

        .btn-solo-wing:hover {
            background: #0f172a;
            color: #ffffff;
            border-color: #0f172a;
        }

        /* 3D Nameplate Overlay */
        #labels-layer {
            position: absolute;
            inset: 0;
            pointer-events: none;
            overflow: hidden;
            z-index: 10;
        }

        .room-label-3d {
            position: absolute;
            transform: translate(-50%, calc(-100% - 6px));
            background: rgba(15, 23, 42, 0.9);
            border: 1.5px solid #ffffff;
            border-radius: 999px;
            padding: 2px 7px;
            font-size: 0.6rem;
            font-weight: 700;
            color: #ffffff;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 3px;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.28);
            pointer-events: auto;
            cursor: pointer;
            transition: transform 0.15s;
        }

        .room-label-3d::after {
            content: '';
            position: absolute;
            left: 50%;
            bottom: -6px;
            transform: translateX(-50%);
            border-left: 5px solid transparent;
            border-right: 5px solid transparent;
            border-top: 6px solid #ffffff;
        }

        .room-label-3d.is-active {
            background: #059669;
            color: #ffffff;
            border-color: #ffffff;
        }

        .room-label-3d:hover {
            transform: translate(-50%, calc(-100% - 8px)) scale(1.1);
            z-index: 30;
        }

        /* Right Monitoring Panel */
        .monitoring-panel {
            width: var(--panel-w);
            background: #ffffff;
            border-left: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            z-index: 20;
            flex-shrink: 0;
        }

        .monitoring-panel.is-hidden {
            display: none !important;
        }

        .btn-show-panel {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            z-index: 25;
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid #cbd5e1;
            border-radius: 999px;
            padding: 8px 13px;
            font-size: 0.78rem;
            font-weight: 700;
            color: #0f172a;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.16);
            cursor: pointer;
            display: none;
        }

        .btn-show-panel.is-visible {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .panel-header {
            padding: 12px 16px;
            border-bottom: 1px solid #f1f5f9;
        }

        .panel-body {
            flex: 1;
            overflow-y: auto;
            padding: 12px;
            background: #f8fafc;
        }

        .panel-footer {
            padding: 8px 14px;
            border-top: 1px solid #e2e8f0;
            background: #ffffff;
            font-size: 0.78rem;
        }

        .class-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.2s;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .class-card:hover {
            box-shadow: 0 6px 16px rgba(15, 23, 42, 0.08);
            border-color: #94a3b8;
        }

        .class-card-img-wrap {
            position: relative;
            height: 92px;
            background: #e2e8f0;
            overflow: hidden;
        }

        .class-card-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .btn-focus-3d {
            font-size: 0.7rem;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 6px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #1e293b;
            cursor: pointer;
        }

        .btn-focus-3d:hover {
            background: #0f172a;
            color: #ffffff;
            border-color: #0f172a;
        }

        /* Bottom Replay Bar */
        .live-bottombar {
            height: var(--bot-h);
            background: #ffffff;
            border-top: 1px solid #e2e8f0;
            padding: 0 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            z-index: 30;
            flex-shrink: 0;
        }

        .timeline-range {
            flex: 1;
            accent-color: #059669;
            cursor: pointer;
        }

        .hud-bottom-controls::-webkit-scrollbar {
            display: none;
        }

        @media (max-width: 991.98px) {
            body {
                overflow: auto;
                height: auto;
            }

            .live-main {
                flex-direction: column;
                height: auto;
            }

            .viewport-wrap {
                height: 68vh;
                min-height: 410px;
            }

            .monitoring-panel {
                width: 100%;
                height: 60vh;
                border-left: 0;
                border-top: 1px solid #e2e8f0;
            }

            .live-bottombar {
                flex-wrap: wrap;
                height: auto;
                padding: 8px 12px;
            }
        }

        @media (max-width: 767.98px) {
            .live-topbar {
                padding: 0 10px;
            }

            .hud-top-left {
                top: 8px;
                left: 8px;
                max-width: calc(100% - 122px);
                padding: 6px 10px;
                border-radius: 11px;
            }

            .hud-top-left .hud-activity-sub {
                display: none;
            }

            .hud-top-left #hudJam {
                font-size: 0.95rem !important;
            }

            .btn-show-panel {
                top: 8px;
                right: 8px;
                transform: none;
                padding: 6px 10px;
                font-size: 0.72rem;
            }

            .hud-bottom-controls {
                bottom: 8px;
                left: 8px;
                right: 8px;
                transform: none;
                max-width: none;
                flex-wrap: nowrap;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
                scrollbar-width: none;
                justify-content: flex-start;
                padding: 5px 8px;
                border-radius: 999px;
                gap: 5px;
            }

            .ctrl-btn {
                font-size: 0.72rem;
                padding: 5px 10px;
                gap: 4px;
            }

            .building-filter-menu {
                bottom: 58px;
            }

            #schoolTourCard {
                top: 66px !important;
                left: 8px !important;
                width: calc(100% - 16px) !important;
                max-width: 320px;
            }
        }
    </style>
</head>

<body>

    <!-- TOP BAR -->
    <header class="live-topbar">
        <?php
            $nama_sekolah_live = !empty($sekolah->sekolah) ? $sekolah->sekolah : 'SMA Negeri 4 Tasikmalaya';
            $alamat_sekolah_live = !empty($sekolah->alamat) ? trim($sekolah->alamat) : 'Jl. Letkol R.E. Djaelani';
            if (!empty($sekolah->kota) && stripos($alamat_sekolah_live, $sekolah->kota) === false) {
                $alamat_sekolah_live .= ', ' . trim($sekolah->kota);
            }
        ?>
        <div class="d-flex align-items-center gap-2.5" style="min-width: 0; overflow: hidden;">
            <img src="<?= base_url('assets/logo_sasti_baru.png') ?>" alt="SASTI" style="height: 34px; width: auto; object-fit: contain; flex-shrink: 0;">
            <div style="min-width: 0;">
                <div class="d-flex align-items-center gap-2 text-truncate">
                    <span class="fw-bold outfit text-dark" style="font-size: 1rem;">SASTI Live 3D</span>
                    <span class="text-muted">|</span>
                    <span class="fw-semibold text-dark small text-truncate"><?= htmlspecialchars($nama_sekolah_live) ?></span>
                </div>
                <div class="text-muted text-truncate" style="font-size: 0.72rem; line-height: 1.15;">
                    <i class="bi bi-geo-alt-fill text-danger me-1"></i><?= htmlspecialchars($alamat_sekolah_live) ?> • Monitoring Pembelajaran &amp; Sekolah 3D
                </div>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2 flex-shrink-0">
            <?php if (!empty($is_internal_live)): ?>
            <div class="btn-group btn-group-sm rounded-pill p-0.5 bg-light border" role="group" aria-label="Mode Tampilan">
                <button type="button" class="btn btn-sm btn-dark rounded-pill px-3 fw-semibold" id="btnModeKbm" onclick="setViewMode('kbm')">
                    <i class="bi bi-mortarboard me-1"></i> Mode KBM
                </button>
                <button type="button" class="btn btn-sm btn-light rounded-pill px-3 fw-semibold text-secondary" id="btnModeSarana" onclick="setViewMode('sarana')">
                    <i class="bi bi-boxes me-1"></i> Mode Sarana
                </button>
            </div>
            <button type="button" class="btn btn-sm rounded-pill px-3 fw-semibold text-white shadow-sm d-inline-flex align-items-center gap-1.5"
                style="background: linear-gradient(135deg, #4f46e5 0%, #0ea5e9 100%); border: 0;"
                onclick="openKantorAiModal()">
                <i class="bi bi-cpu-fill"></i> Kantor AI
            </button>
            <?php endif; ?>
            <span
                class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1.5 d-none d-md-inline-flex align-items-center gap-1.5">
                <span class="spinner-grow spinner-grow-sm" style="width: 7px; height: 7px;"></span>
                <?= !empty($is_internal_live) ? 'MODE INTERNAL' : 'MONITORING PUBLIK' ?>
            </span>
            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-2.5 fw-semibold d-inline-flex align-items-center gap-1"
                onclick="openWelcomeModeModal()" title="Pilih Aktivitas / Menu Utama">
                <i class="bi bi-grid-fill"></i><span class="d-none d-lg-inline">Menu Mode</span>
            </button>
            <button type="button" class="btn btn-sm btn-light border rounded-pill px-2.5" id="btnFullscreen"
                title="Layar Penuh">
                <i class="bi bi-arrows-fullscreen"></i>
            </button>
            <?php if ($is_logged_in): ?>
                <button type="button" class="btn btn-sm <?= !empty($my_active_checkin) ? 'btn-success' : 'btn-outline-primary' ?> rounded-pill px-3 fw-semibold d-inline-flex align-items-center gap-1"
                    id="btnTopCheckin" onclick="openCheckinModal()">
                    <i class="bi bi-qr-code-scan"></i>
                    <span id="btnTopCheckinText"><?= !empty($my_active_checkin) ? 'Di ' . htmlspecialchars($my_active_checkin['ruangan_nama']) : 'Check-in Ruangan' ?></span>
                </button>
            <?php endif; ?>
            <?php if ($is_logged_in): ?>
                <a href="<?= base_url('kurikulum') ?>" class="btn btn-sm btn-dark rounded-pill px-3 fw-semibold">
                    Kurikulum Center <i class="bi bi-arrow-up-right ms-1"></i>
                </a>
                <a href="<?= base_url('auth/logout?return_to=live') ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-semibold">
                    <i class="bi bi-box-arrow-right me-1"></i>Logout
                </a>
            <?php else: ?>
                <button type="button" class="btn btn-sm btn-outline-dark rounded-pill px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#liveLoginModal">
                    Login <i class="bi bi-arrow-up-right ms-1"></i>
                </button>
            <?php endif; ?>
        </div>
    </header>

    <?php if (!$is_logged_in): ?>
    <div class="modal fade" id="liveLoginModal" tabindex="-1" aria-labelledby="liveLoginTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-0 pb-0">
                    <div>
                        <h5 class="modal-title fw-bold" id="liveLoginTitle">Login</h5>
                        <div class="small text-muted">Masuk untuk membuka fitur internal.</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form method="post" action="<?= base_url('auth/login') ?>">
                    <input type="hidden" name="login_source" value="live">
                    <div class="modal-body pt-3">
                        <?php if (!empty($login_error)): ?>
                        <div class="alert alert-danger py-2 small" role="alert"><?= htmlspecialchars(strip_tags($login_error), ENT_QUOTES, 'UTF-8') ?></div>
                        <?php endif; ?>
                        <div class="mb-3">
                            <label for="liveLoginUsername" class="form-label small fw-semibold">Username / NIP / NIS</label>
                            <input type="text" class="form-control" id="liveLoginUsername" name="username" autocomplete="username" required autofocus>
                        </div>
                        <div class="mb-1">
                            <label for="liveLoginPassword" class="form-label small fw-semibold">Password</label>
                            <input type="password" class="form-control" id="liveLoginPassword" name="password" autocomplete="current-password" required>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">Masuk</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- MAIN SPLIT -->
    <main class="live-main">
        <!-- LEFT 3D VIEWPORT -->
        <section class="viewport-wrap">
            <canvas id="canvas3d"></canvas>
            <div id="labels-layer"></div>

            <!-- HUD Top Left -->
            <div class="hud-card hud-top-left">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="badge bg-success-subtle text-success rounded-2 p-1.5"><i
                            class="bi bi-activity"></i></span>
                    <div>
                        <div class="fw-bold text-dark" style="font-size: 0.82rem; line-height: 1.1;">Aktivitas Sekolah
                        </div>
                        <div class="text-muted hud-activity-sub" style="font-size: 0.7rem;">Kegiatan pembelajaran SMAN 4</div>
                    </div>
                </div>
                <div class="d-flex align-items-baseline flex-wrap gap-1.5 mt-1 pt-1 border-top">
                    <span class="text-muted small fw-medium" id="hudTanggal"><?= date('d M Y') ?></span>
                    <span class="fw-bold outfit text-dark" style="font-size: 1.15rem;"
                        id="hudJam"><?= date('H:i:s') ?></span>
                    <span class="badge bg-light text-dark border rounded-pill" id="hudDayPhase" style="font-size: 0.65rem;"></span>
                    <span class="badge bg-light text-dark border rounded-pill" id="hudWeather" style="font-size: 0.65rem;">☀️ Cerah</span>
                </div>
            </div>

            <!-- HUD Top Right -->
            <div class="hud-card hud-top-right d-none d-sm-block">
                <div class="d-flex justify-content-between align-items-center mb-1.5 gap-3">
                    <span class="text-muted fw-semibold" style="font-size: 0.74rem;" id="hudStatTitle">Statistik JP berlangsung</span>
                    <span class="badge bg-light text-dark border fw-bold" style="font-size: 0.7rem;" id="hudActiveJp">JP
                        -</span>
                </div>
                <div class="d-flex gap-1.5">
                    <div class="hud-stat-box bg-primary-subtle text-primary">
                        <div class="fw-bold outfit fs-5" id="statTotal">0</div>
                        <div style="font-size: 0.65rem; font-weight: 600;" id="lblStat1">Kelas</div>
                    </div>
                    <div class="hud-stat-box bg-success-subtle text-success">
                        <div class="fw-bold outfit fs-5" id="statCheckin">0</div>
                        <div style="font-size: 0.65rem; font-weight: 600;" id="lblStat2">Check-in</div>
                    </div>
                    <div class="hud-stat-box bg-warning-subtle text-warning-emphasis">
                        <div class="fw-bold outfit fs-5" id="statBelum">0</div>
                        <div style="font-size: 0.65rem; font-weight: 600;" id="lblStat3">Belum</div>
                    </div>
                    <div class="hud-stat-box bg-info-subtle text-info-emphasis" id="boxStat4">
                        <div class="fw-bold outfit fs-5" id="statTugas">0</div>
                        <div style="font-size: 0.65rem; font-weight: 600;" id="lblStat4">Tugas</div>
                    </div>
                </div>
            </div>

            <!-- HUD Bottom Controls -->
            <div class="hud-card hud-bottom-controls">
                <button type="button" class="ctrl-btn" id="btnResetCam" title="Reset Sudut Kamera">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </button>
                <button type="button" class="ctrl-btn" id="btnZoomIn" title="Perbesar (Zoom In)">
                    <i class="bi bi-zoom-in"></i>
                </button>
                <button type="button" class="ctrl-btn" id="btnZoomOut" title="Perkecil (Zoom Out)">
                    <i class="bi bi-zoom-out"></i>
                </button>
                <button type="button" class="ctrl-btn" id="btnRotateLeft" title="Putar Kiri">
                    <i class="bi bi-arrow-90deg-left"></i>
                </button>
                <button type="button" class="ctrl-btn" id="btnRotateRight" title="Putar Kanan">
                    <i class="bi bi-arrow-90deg-right"></i>
                </button>
                <button type="button" class="ctrl-btn" id="btnFrontGate" title="Lihat dari Depan Gerbang Utama">
                    <i class="bi bi-door-open-fill text-danger"></i> Depan Gerbang
                </button>
                <div class="btn-group btn-group-sm" role="group" aria-label="Pilih Lantai">
                    <button type="button" class="ctrl-btn active" data-floor="0" onclick="setFloorFilter(0, this)">Semua
                        Lt.</button>
                    <button type="button" class="ctrl-btn" data-floor="1" onclick="setFloorFilter(1, this)">Lt.
                        1</button>
                    <button type="button" class="ctrl-btn" data-floor="2" onclick="setFloorFilter(2, this)">Lt.
                        2</button>
                </div>
                <div class="building-filter-wrap" id="buildingFilterWrap">
                    <button type="button" class="ctrl-btn" id="btnBuildingFilter" onclick="toggleBuildingMenu(event)" title="Sembunyikan / Tampilkan Gedung Tertentu">
                        <i class="bi bi-building"></i> <span id="lblBuildingFilter">Gedung (Semua)</span>
                    </button>
                </div>
                <button type="button" class="ctrl-btn" id="btnToggleRoof">
                    <i class="bi bi-layers"></i> Buka Atap
                </button>
                <button type="button" class="ctrl-btn" id="btnAutoTour">
                    <i class="bi bi-compass"></i> Tur Otomatis
                </button>
                <button type="button" class="ctrl-btn" id="btnSchoolTour" onclick="toggleSchoolTour()" title="Tur Virtual Terpandu SMAN 4 Tasikmalaya">
                    <i class="bi bi-signpost-split-fill"></i> School Tour
                </button>
                <button type="button" class="ctrl-btn" id="btnToggleLabels">
                    <i class="bi bi-tags"></i> Label Kelas
                </button>
                <button type="button" class="ctrl-btn" id="btnWeather" onclick="cycleWeather()" title="Ubah Cuaca (Auto / Cerah / Berawan / Hujan / Petir)">
                    <i class="bi bi-cloud-sun"></i> Cuaca: Auto
                </button>
            </div>
            <div class="building-filter-menu" id="buildingFilterMenu" style="display: none;" onclick="event.stopPropagation();">
                <div class="d-flex justify-content-between align-items-center mb-2 pb-1 border-bottom">
                    <span class="fw-bold text-dark" style="font-size: 0.75rem;">Tampilkan Gedung</span>
                    <button type="button" class="btn-solo-wing" onclick="showAllBuildings()">Semua</button>
                </div>
                <div class="building-filter-row">
                    <label class="d-flex align-items-center gap-2 mb-0 flex-grow-1" style="cursor:pointer;">
                        <input type="checkbox" class="form-check-input mt-0 bld-chk" data-wing="utara" checked onchange="toggleBuildingWing('utara', this.checked)">
                        <span><b>Utara</b> <small class="text-muted">(Server, TU, X1–6, XI1–7, XII4–7)</small></span>
                    </label>
                    <button type="button" class="btn-solo-wing" onclick="soloBuildingWing('utara')">Fokus</button>
                </div>
                <div class="building-filter-row">
                    <label class="d-flex align-items-center gap-2 mb-0 flex-grow-1" style="cursor:pointer;">
                        <input type="checkbox" class="form-check-input mt-0 bld-chk" data-wing="barat" checked onchange="toggleBuildingWing('barat', this.checked)">
                        <span><b>Barat</b> <small class="text-muted">(UKS, XI8–11, XII1–3)</small></span>
                    </label>
                    <button type="button" class="btn-solo-wing" onclick="soloBuildingWing('barat')">Fokus</button>
                </div>
                <div class="building-filter-row">
                    <label class="d-flex align-items-center gap-2 mb-0 flex-grow-1" style="cursor:pointer;">
                        <input type="checkbox" class="form-check-input mt-0 bld-chk" data-wing="tengah" checked onchange="toggleBuildingWing('tengah', this.checked)">
                        <span><b>Tengah</b> <small class="text-muted">(Kepsek, Guru, AI, X7–8)</small></span>
                    </label>
                    <button type="button" class="btn-solo-wing" onclick="soloBuildingWing('tengah')">Fokus</button>
                </div>
                <div class="building-filter-row">
                    <label class="d-flex align-items-center gap-2 mb-0 flex-grow-1" style="cursor:pointer;">
                        <input type="checkbox" class="form-check-input mt-0 bld-chk" data-wing="selatan" checked onchange="toggleBuildingWing('selatan', this.checked)">
                        <span><b>Selatan</b> <small class="text-muted">(Perpus, Lab Fis, X9–12, XII8–11)</small></span>
                    </label>
                    <button type="button" class="btn-solo-wing" onclick="soloBuildingWing('selatan')">Fokus</button>
                </div>
                <div class="building-filter-row">
                    <label class="d-flex align-items-center gap-2 mb-0 flex-grow-1" style="cursor:pointer;">
                        <input type="checkbox" class="form-check-input mt-0 bld-chk" data-wing="lainnya" checked onchange="toggleBuildingWing('lainnya', this.checked)">
                        <span><b>Mesjid &amp; Kantin</b></span>
                    </label>
                    <button type="button" class="btn-solo-wing" onclick="soloBuildingWing('lainnya')">Fokus</button>
                </div>
            </div>
            <button type="button" class="btn-show-panel is-visible" id="btnShowPanel" onclick="toggleMonitoringPanel()" title="Tampilkan Panel Monitoring">
                <i class="bi bi-layout-sidebar-inset-reverse"></i> Panel Kelas
            </button>

            <!-- Floating Card School Tour Terpandu (posisi kiri atas di bawah HUD agar tidak menghalangi pandangan 3D) -->
            <div id="schoolTourCard" class="hud-card" style="position:absolute; top:108px; left:16px; z-index:26; width:min(90%, 330px); display:none; padding:12px 14px;">
                <div class="d-flex justify-content-between align-items-center mb-1.5">
                    <span class="badge bg-primary-subtle text-primary rounded-pill fw-bold" id="tourStepBadge" style="font-size:0.68rem;">DESTINASI 1 / 8</span>
                    <div class="d-flex align-items-center gap-1">
                        <span class="badge bg-success-subtle text-success rounded-pill" id="tourCharBadge" style="font-size:0.65rem;">🎓 Siswa</span>
                        <button type="button" class="btn btn-sm btn-primary border rounded-circle p-0" style="width:26px;height:26px;" id="btnTourFollow" onclick="toggleSchoolTourFollow()" title="Kamera Ikuti Karakter">
                            <i class="bi bi-camera-video-fill" style="font-size:0.72rem;"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-light border rounded-circle p-0" style="width:26px;height:26px;" id="btnTourVoice" onclick="toggleSchoolTourVoice()" title="Narasi Suara">
                            <i class="bi bi-volume-up-fill" style="font-size:0.75rem;"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-light border rounded-circle p-0" style="width:26px;height:26px;" onclick="stopSchoolTour()" title="Tutup School Tour">
                            <i class="bi bi-x-lg" style="font-size:0.7rem;"></i>
                        </button>
                    </div>
                </div>
                <h6 class="fw-bold outfit text-dark mb-1" id="tourStepTitle">-</h6>
                <select id="tourStopSelect" class="form-select form-select-sm mb-2" onchange="selectSchoolTourStop(this.value); this.blur();" title="Pilih tujuan School Tour"></select>
                <p class="text-muted small mb-2" id="tourStepDesc" style="font-size:0.76rem; line-height:1.45;"></p>
                <div id="tourGameControls" class="d-none mb-2 p-2 rounded-3 bg-light border text-center">
                    <div class="small fw-semibold text-dark mb-1" style="font-size:0.7rem;">Jalan: <b>W A S D</b> / <b>Panah</b> &bull; <b>Shift</b>: Lari</div>
                    <div class="d-inline-flex flex-column align-items-center gap-1">
                        <button type="button" class="btn btn-sm btn-outline-dark px-2.5 py-0.5" onmousedown="tourMoveHold(0,-1)" onmouseup="tourMoveRelease()" onmouseleave="tourMoveRelease()" ontouchstart="event.preventDefault();tourMoveHold(0,-1)" ontouchend="tourMoveRelease()" ontouchcancel="tourMoveRelease()">▲</button>
                        <div class="d-flex gap-1">
                            <button type="button" class="btn btn-sm btn-outline-dark px-2.5 py-0.5" onmousedown="tourMoveHold(-1,0)" onmouseup="tourMoveRelease()" onmouseleave="tourMoveRelease()" ontouchstart="event.preventDefault();tourMoveHold(-1,0)" ontouchend="tourMoveRelease()" ontouchcancel="tourMoveRelease()">◀</button>
                            <button type="button" class="btn btn-sm btn-outline-dark px-2.5 py-0.5" onmousedown="tourMoveHold(0,1)" onmouseup="tourMoveRelease()" onmouseleave="tourMoveRelease()" ontouchstart="event.preventDefault();tourMoveHold(0,1)" ontouchend="tourMoveRelease()" ontouchcancel="tourMoveRelease()">▼</button>
                            <button type="button" class="btn btn-sm btn-outline-dark px-2.5 py-0.5" onmousedown="tourMoveHold(1,0)" onmouseup="tourMoveRelease()" onmouseleave="tourMoveRelease()" ontouchstart="event.preventDefault();tourMoveHold(1,0)" ontouchend="tourMoveRelease()" ontouchcancel="tourMoveRelease()">▶</button>
                        </div>
                    </div>
                    <div class="d-flex justify-content-center align-items-center gap-1 mt-1.5">
                        <span class="text-muted" style="font-size:0.68rem;">Lantai:</span>
                        <button type="button" class="btn btn-sm btn-primary rounded-pill px-2 py-0" style="font-size:0.68rem;" id="btnCharFloor1" onclick="tourSetFloor(1)">Lt. 1 [1]</button>
                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-2 py-0" style="font-size:0.68rem;" id="btnCharFloor2" onclick="tourSetFloor(2)">Lt. 2 [2]</button>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center gap-1">
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-2.5" onclick="prevSchoolTourStep()">
                        <i class="bi bi-chevron-left"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-primary rounded-pill px-2.5 fw-semibold" id="btnTourPlayPause" onclick="toggleSchoolTourAuto()">
                        <i class="bi bi-pause-fill me-1"></i> Jeda
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-dark rounded-pill px-2.5" onclick="openTourSetupModal()" title="Ganti Karakter & Misi">
                        <i class="bi bi-controller"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-2.5" onclick="nextSchoolTourStep()">
                        <i class="bi bi-chevron-right"></i>
                    </button>
                </div>
            </div>

            <!-- Floating Bar Deteksi Ruangan Terdekat (Check-in / Check-out Virtual) -->
            <div id="tourProximityBar" class="hud-card" style="position:absolute; bottom:66px; left:50%; transform:translateX(-50%); z-index:26; display:none; padding:8px 14px; border-radius:999px; white-space:nowrap;">
                <div class="d-flex align-items-center gap-2.5">
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-2 py-1" id="proxRoomFloor" style="font-size:0.68rem;">LT. 1</span>
                    <div class="d-flex flex-column" style="line-height:1.15;">
                        <span class="fw-bold text-dark small" id="proxRoomName">Lab. Komputer</span>
                        <span class="text-muted" id="proxRoomStatus" style="font-size:0.66rem;">Dekat lokasi • Tekan <b>[E]</b></span>
                    </div>
                    <button type="button" class="btn btn-sm btn-success rounded-pill px-3 fw-semibold" id="btnProximityAction" onclick="triggerVirtualProximityCheck()">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Check-in Virtual
                    </button>
                </div>
            </div>

            <!-- Toast Notifikasi Check-in / Check-out Virtual -->
            <div id="virtualCheckToast" class="hud-card" style="position:absolute; top:16px; left:50%; transform:translateX(-50%); z-index:30; display:none; padding:8px 16px; border-radius:999px; background:#0f172a; color:#fff; font-size:0.78rem; font-weight:600; box-shadow:0 8px 24px rgba(15,23,42,.3);"></div>
        </section>

        <!-- RIGHT MONITORING PANEL -->
        <aside class="monitoring-panel is-hidden" id="monitoringPanel">
            <div class="panel-header">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <div class="text-muted fw-bold" style="font-size: 0.66rem; letter-spacing: 0.06em;">MONITORING
                            PEMBELAJARAN</div>
                        <h6 class="fw-bold outfit mb-0 text-dark">
                            <i class="bi bi-soundwave text-success me-1"></i> Monitoring Kelas
                        </h6>
                    </div>
                    <div class="d-flex align-items-center gap-1.5">
                        <span class="badge bg-light text-secondary border rounded-pill" id="panelCountBadge">0 kelas</span>
                        <button type="button" class="btn btn-sm btn-light border rounded-circle p-0 d-inline-flex align-items-center justify-content-center"
                            style="width: 26px; height: 26px;" onclick="toggleMonitoringPanel()" title="Sembunyikan Panel">
                            <i class="bi bi-chevron-right"></i>
                        </button>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0"><i
                                class="bi bi-search text-muted"></i></span>
                        <input type="text" id="filterSearch" class="form-control border-start-0"
                            placeholder="Cari kelas, mapel, guru...">
                    </div>
                    <select id="filterTingkat" class="form-select form-select-sm" style="width: 115px;">
                        <option value="">Semua kelas</option>
                        <option value="X">Kelas X</option>
                        <option value="XI">Kelas XI</option>
                        <option value="XII">Kelas XII</option>
                    </select>
                </div>
            </div>

            <div class="panel-body">
                <div class="row g-2" id="classCardsContainer">
                    <div class="col-12 text-center py-5 text-muted small">
                        <div class="spinner-border spinner-border-sm text-success mb-2"></div>
                        <div>Memuat data pemantauan kelas...</div>
                    </div>
                </div>
            </div>

            <div class="panel-footer d-flex justify-content-between align-items-center text-muted">
                <span><b class="text-success" id="footMasuk">0</b> kelas sudah masuk</span>
                <span><b class="text-warning-emphasis" id="footBelum">0</b> belum terpantau</span>
            </div>
        </aside>
    </main>

    <!-- BOTTOM REPLAY / LIVE BAR -->
    <footer class="live-bottombar">
        <span class="badge rounded-pill px-2.5 py-1 fw-bold" id="modeBadge"
            style="background: #dc2626; color: #fff; font-size: 0.7rem;">
            ● LIVE
        </span>
        <input type="date" id="replayDate" class="form-control form-control-sm" style="width: 135px;"
            value="<?= $today ?>">
        <span class="fw-bold outfit text-dark small" id="replayTimeDisplay"
            style="min-width: 52px;"><?= $now_time ?></span>
        <select id="replayJpSelect" class="form-select form-select-sm d-none d-md-block" style="width: 165px;">
            <option value="">Pilih Slot JP...</option>
        </select>
        <input type="range" id="timeSlider" class="timeline-range" min="0" max="1435" step="5" value="540"
            title="Geser waktu untuk mode Replay">
        <button type="button" class="btn btn-sm btn-outline-secondary rounded-circle" id="btnPlayReplay"
            style="width: 32px; height: 32px; padding: 0;" title="Putar Replay">
            <i class="bi bi-play-fill"></i>
        </button>
        <button type="button" class="btn btn-sm btn-success rounded-pill px-3 fw-semibold" id="btnBackLive">
            <i class="bi bi-broadcast me-1"></i> Kembali LIVE
        </button>
    </footer>

    <!-- Modal Selamat Datang: Pilih Aktivitas Saat Pertama Kali Membuka Halaman -->
    <div class="modal fade" id="modalWelcomeMode" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header border-0 p-4 pb-3" style="background: linear-gradient(135deg, #0f172a 0%, #1d4ed8 55%, #0ea5e9 100%); color: #fff;">
                    <div>
                        <span class="badge bg-warning text-dark rounded-pill px-2.5 py-0.5 mb-1 fw-bold" style="font-size: 0.7rem;">
                            <i class="bi bi-stars me-1"></i>SASTI LIVE 3D • SMAN 4 TASIKMALAYA
                        </span>
                        <h4 class="modal-title fw-bold outfit mb-0">Mau Melakukan Apa Hari Ini?</h4>
                        <div class="opacity-75 small mt-1">Pilih mode pengalaman 3D sesuai kebutuhan Anda</div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-4 bg-light">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <button type="button" onclick="selectWelcomeMode('tour')" class="w-100 text-start p-3 rounded-4 border bg-white shadow-sm h-100 d-flex gap-3 align-items-start" style="transition: transform .15s;">
                                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0 text-white" style="width:46px;height:46px;background:linear-gradient(135deg,#2563eb,#4f46e5);font-size:1.3rem;">
                                    <i class="bi bi-controller"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark">1. School Tour 3D (Mode Game)</div>
                                    <div class="text-muted small mt-0.5">Pilih karakter (Siswa, Tamu/Ortu, Guru, Pramuka) lalu ikuti tur terpandu atau jalan bebas pakai WASD/Panah.</div>
                                </div>
                            </button>
                        </div>
                        <div class="col-md-6">
                            <button type="button" onclick="selectWelcomeMode('kbm')" class="w-100 text-start p-3 rounded-4 border bg-white shadow-sm h-100 d-flex gap-3 align-items-start">
                                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0 text-white" style="width:46px;height:46px;background:linear-gradient(135deg,#059669,#10b981);font-size:1.3rem;">
                                    <i class="bi bi-mortarboard-fill"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark">2. Lihat Kegiatan Sekolah (Live KBM)</div>
                                    <div class="text-muted small mt-0.5">Pantau 34 kelas secara real-time, status check-in guru, jadwal JP berlangsung, dan isi ruangan.</div>
                                </div>
                            </button>
                        </div>
                        <div class="col-md-6">
                            <button type="button" onclick="selectWelcomeMode('sarpras')" class="w-100 text-start p-3 rounded-4 border bg-white shadow-sm h-100 d-flex gap-3 align-items-start">
                                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0 text-white" style="width:46px;height:46px;background:linear-gradient(135deg,#d97706,#f59e0b);font-size:1.3rem;">
                                    <i class="bi bi-building-gear"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark">3. Cek Sarana &amp; Fasilitas 3D</div>
                                    <div class="text-muted small mt-0.5">Lihat Lab Komputer, Lab IPA, Multimedia, Perpustakaan, Ruang Server AI, Mesjid, &amp; Lapang Basket.</div>
                                </div>
                            </button>
                        </div>
                        <div class="col-md-6">
                            <button type="button" onclick="selectWelcomeMode('ppdb')" class="w-100 text-start p-3 rounded-4 border bg-white shadow-sm h-100 d-flex gap-3 align-items-start">
                                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0 text-white" style="width:46px;height:46px;background:linear-gradient(135deg,#0284c7,#06b6d4);font-size:1.3rem;">
                                    <i class="bi bi-person-badge-fill"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark">4. Layanan Tamu &amp; Info PPDB</div>
                                    <div class="text-muted small mt-0.5">Panduan langsung ke Gerbang Utama, Ruang Tata Usaha (TU), Kepala Sekolah, &amp; Ruang BP/BK.</div>
                                </div>
                            </button>
                        </div>
                        <div class="col-md-6">
                            <button type="button" onclick="selectWelcomeMode('cinematic')" class="w-100 text-start p-3 rounded-4 border bg-white shadow-sm h-100 d-flex gap-3 align-items-start">
                                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0 text-white" style="width:46px;height:46px;background:linear-gradient(135deg,#7c3aed,#ec4899);font-size:1.3rem;">
                                    <i class="bi bi-compass-fill"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark">5. Tur Udara Sinematik (Lobby)</div>
                                    <div class="text-muted small mt-0.5">Kamera berputar otomatis mengelilingi seluruh gedung sekolah, cocok untuk tampilan layar lobby/pameran.</div>
                                </div>
                            </button>
                        </div>
                        <div class="col-md-6">
                            <button type="button" onclick="selectWelcomeMode('explore')" class="w-100 text-start p-3 rounded-4 border bg-white shadow-sm h-100 d-flex gap-3 align-items-start">
                                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0 text-white" style="width:46px;height:46px;background:linear-gradient(135deg,#334155,#64748b);font-size:1.3rem;">
                                    <i class="bi bi-arrows-move"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark">6. Jelajah Bebas (Drone View)</div>
                                    <div class="text-muted small mt-0.5">Masuk langsung ke kanvas 3D untuk zoom, putar, buka atap, filter gedung, dan klik ruangan mana saja.</div>
                                </div>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 bg-white px-4 py-2.5 d-flex justify-content-between align-items-center">
                    <span class="text-muted" style="font-size:0.75rem;"><i class="bi bi-info-circle me-1"></i>Anda bisa membuka menu ini lagi lewat tombol <b>Menu Mode</b> di atas.</span>
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Pilih Karakter & Misi School Tour (Mode Game) -->
    <div class="modal fade" id="modalTourSetup" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header border-0 p-4 pb-3" style="background: linear-gradient(135deg, #0f172a 0%, #2563eb 100%); color: #fff;">
                    <div>
                        <span class="badge bg-warning text-dark rounded-pill px-2.5 py-0.5 mb-1 fw-bold" style="font-size: 0.7rem;">
                            <i class="bi bi-controller me-1"></i>SCHOOL TOUR INTERAKTIF
                        </span>
                        <h5 class="modal-title fw-bold outfit mb-0">Pilih Karakter &amp; Tujuan Tamu</h5>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">1. Pilih Karakter Anda</label>
                        <div class="row g-2" id="tourCharChoices">
                            <?php if (!empty($is_logged_in)): ?>
                            <div class="col-12">
                                <label class="d-flex align-items-center gap-2.5 p-2.5 rounded-3 border border-primary bg-primary-subtle" style="cursor:pointer;">
                                    <input type="radio" name="tourChar" value="self" checked class="form-check-input mt-0">
                                    <?php if (!empty($user_foto)): ?>
                                        <img src="<?= htmlspecialchars($user_foto) ?>" alt="Foto" class="rounded-circle object-fit-cover border border-primary" style="width:32px;height:32px;">
                                    <?php else: ?>
                                        <span class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width:32px;height:32px;"><i class="bi bi-person-fill"></i></span>
                                    <?php endif; ?>
                                    <div>
                                        <div class="fw-bold small text-primary-emphasis">👤 Akun Saya: <?= htmlspecialchars($user_nama ?? 'Pengguna') ?></div>
                                        <div class="text-primary-emphasis opacity-75" style="font-size:0.68rem;">Gunakan karakter &amp; foto akun login (<?= htmlspecialchars(ucfirst($user_level ?? 'user')) ?>)</div>
                                    </div>
                                </label>
                            </div>
                            <?php endif; ?>
                            <div class="col-6">
                                <label class="d-flex align-items-center gap-2 p-2.5 rounded-3 border bg-light" style="cursor:pointer;">
                                    <input type="radio" name="tourChar" value="siswa" <?= empty($is_logged_in) ? 'checked' : '' ?> class="form-check-input mt-0">
                                    <div><div class="fw-bold small">🎓 Siswa SMA</div><div class="text-muted" style="font-size:0.68rem;">Seragam Putih Abu</div></div>
                                </label>
                            </div>
                            <div class="col-6">
                                <label class="d-flex align-items-center gap-2 p-2.5 rounded-3 border bg-light" style="cursor:pointer;">
                                    <input type="radio" name="tourChar" value="ortu" class="form-check-input mt-0">
                                    <div><div class="fw-bold small">👔 Orang Tua / Tamu</div><div class="text-muted" style="font-size:0.68rem;">Kemeja Biru Formal</div></div>
                                </label>
                            </div>
                            <div class="col-6">
                                <label class="d-flex align-items-center gap-2 p-2.5 rounded-3 border bg-light" style="cursor:pointer;">
                                    <input type="radio" name="tourChar" value="guru" class="form-check-input mt-0">
                                    <div><div class="fw-bold small">👨‍🏫 Guru / Dinas</div><div class="text-muted" style="font-size:0.68rem;">Seragam Guru Teal</div></div>
                                </label>
                            </div>
                            <div class="col-6">
                                <label class="d-flex align-items-center gap-2 p-2.5 rounded-3 border bg-light" style="cursor:pointer;">
                                    <input type="radio" name="tourChar" value="pramuka" class="form-check-input mt-0">
                                    <div><div class="fw-bold small">🧢 Pramuka / Ekskul</div><div class="text-muted" style="font-size:0.68rem;">Seragam Cokelat</div></div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">2. Tamu Akan Melakukan Apa?</label>
                        <select id="tourMissionSelect" class="form-select">
                            <option value="all">🗺️ Jelajah Seluruh Sekolah (Tur Otomatis 8 Area)</option>
                            <option value="ppdb">📋 Kunjungan PPDB / Administrasi (TU, Kepsek, BP/BK)</option>
                            <option value="lab">🔬 Kunjungi Laboratorium &amp; Perpustakaan</option>
                            <option value="ekskul">🏀 Lihat Area Olahraga, OSIS &amp; Mesjid</option>
                            <option value="free">🎮 Bebas Jalan Sendiri (Kontrol WASD / Panah)</option>
                        </select>
                    </div>

                    <div class="d-grid">
                        <button type="button" class="btn btn-primary rounded-pill py-2 fw-bold" onclick="launchSchoolTourWithConfig()">
                            <i class="bi bi-play-circle-fill me-1"></i> Mulai Masuk Sekolah!
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Pilih Mode / Detail Sarana -->
    <div class="modal fade" id="modalSaranaRuangan" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header border-0 p-4 pb-2" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%); color: #fff;">
                    <div>
                        <span class="badge bg-warning text-dark rounded-pill px-2.5 py-0.5 mb-1 fw-bold" style="font-size: 0.7rem;">SARANA & PRASARANA RUANGAN</span>
                        <h5 class="modal-title fw-bold outfit mb-0" id="saranaModalTitle">Detail Ruangan</h5>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4" id="saranaModalBody">
                    <div class="text-center py-4"><div class="spinner-border text-primary"></div></div>
                </div>
                <div class="modal-footer border-0 bg-light px-4 py-3 d-flex justify-content-between">
                    <button type="button" class="btn btn-sm btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Tutup</button>
                    <div class="d-flex gap-2" id="saranaModalActions"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Kantor AI (Command Center Kepsek / Admin / Kurikulum) -->
    <div class="modal fade" id="modalKantorAi" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header border-0 p-4 pb-3" style="background: linear-gradient(135deg, #312e81 0%, #4f46e5 55%, #0ea5e9 100%); color: #fff;">
                    <div>
                        <span class="badge bg-info text-dark rounded-pill px-2.5 py-0.5 mb-1 fw-bold" style="font-size: 0.7rem;">
                            <i class="bi bi-cpu-fill me-1"></i>KANTOR AI • COMMAND CENTER
                        </span>
                        <h5 class="modal-title fw-bold outfit mb-0">Asisten AI Kepsek, Admin &amp; Kurikulum</h5>
                        <div class="small opacity-75" id="kantorAiSub">Memantau KBM, Kuis, Absensi, Pelanggaran &amp; Sarana secara real-time</div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div id="kantorAiSummaryGrid" class="row g-2 mb-3">
                        <div class="col-12 text-center py-3"><div class="spinner-border text-primary spinner-border-sm"></div> Memuat analitik Kantor AI...</div>
                    </div><!--  -->

                    <div class="mb-2 small fw-semibold text-secondary">Tanya Cepat Kantor AI:</div>
                    <div class="d-flex flex-wrap gap-1.5 mb-3">
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-2.5" onclick="askKantorAi('Ringkasan KBM hari ini')">Ringkasan KBM</button>
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-2.5" onclick="askKantorAi('Kelas mana yang sedang kuis?')">Kelas Sedang Kuis</button>
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-2.5" onclick="askKantorAi('Kelas yang kosong atau belum ada guru')">Kelas Kosong / Belum</button>
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-2.5" onclick="askKantorAi('Rekap absensi siswa dan pelanggaran')">Absensi &amp; Pelanggaran</button>
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-2.5" onclick="askKantorAi('Cek sarana rusak')">Sarana Rusak</button>
                    </div>

                    <div id="kantorAiAnswerBox" class="p-3 rounded-3 border bg-light small mb-3" style="min-height: 76px; line-height: 1.55;">
                        Pilih pertanyaan cepat di atas atau ketik pertanyaan untuk menganalisis kondisi sekolah saat ini.
                    </div>

                    <form onsubmit="event.preventDefault(); askKantorAi(document.getElementById('kantorAiInput').value);" class="input-group">
                        <input type="text" id="kantorAiInput" class="form-control" placeholder="Tanyakan kondisi KBM, kuis, absensi, pelanggaran, atau sarana...">
                        <button class="btn btn-primary fw-semibold px-3" type="submit">
                            <i class="bi bi-send-fill me-1"></i> Tanya AI
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Check-in / Check-out Ruangan (Guru & Siswa) -->
    <div class="modal fade" id="modalCheckinRuangan" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header border-0 p-4 pb-3" style="background: linear-gradient(135deg, #059669 0%, #0d9488 100%); color: #fff;">
                    <div>
                        <span class="badge bg-light text-success rounded-pill px-2.5 py-0.5 mb-1 fw-bold" style="font-size: 0.7rem;">
                            <i class="bi bi-geo-alt-fill me-1"></i>CHECK-IN RUANGAN REAL-TIME
                        </span>
                        <h5 class="modal-title fw-bold outfit mb-0">Lapor Keberadaan di Ruangan</h5>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div id="myCheckinStatusBanner" class="alert alert-success d-none justify-content-between align-items-center py-2 px-3 mb-3">
                        <div class="small">
                            Sedang berada di: <b id="myCheckinRoomLabel">-</b><br>
                            <span class="text-muted" id="myCheckinExpLabel" style="font-size:0.72rem;"></span>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-semibold" onclick="submitCheckout()">Checkout</button>
                    </div>
                    <form onsubmit="event.preventDefault(); submitCheckin();">
                        <div class="mb-2.5">
                            <label class="form-label small fw-semibold">Pilih Ruangan (Kelas / Lab / Fasilitas)</label>
                            <select id="checkinRoomSelect" class="form-select" required onchange="updateCheckinQrPreview()"></select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Keperluan / Aktivitas</label>
                            <div class="d-flex flex-wrap gap-1 mb-1.5">
                                <button type="button" class="btn btn-xs btn-outline-secondary rounded-pill px-2 py-0" style="font-size:0.7rem;" onclick="document.getElementById('checkinKeperluan').value='KBM / Belajar'">KBM / Belajar</button>
                                <button type="button" class="btn btn-xs btn-outline-secondary rounded-pill px-2 py-0" style="font-size:0.7rem;" onclick="document.getElementById('checkinKeperluan').value='Praktikum Lab'">Praktikum Lab</button>
                                <button type="button" class="btn btn-xs btn-outline-secondary rounded-pill px-2 py-0" style="font-size:0.7rem;" onclick="document.getElementById('checkinKeperluan').value='Baca Buku / Tugas'">Baca Buku / Tugas</button>
                                <button type="button" class="btn btn-xs btn-outline-secondary rounded-pill px-2 py-0" style="font-size:0.7rem;" onclick="document.getElementById('checkinKeperluan').value='Rapat / Organisasi'">Rapat / OSIS</button>
                                <button type="button" class="btn btn-xs btn-outline-secondary rounded-pill px-2 py-0" style="font-size:0.7rem;" onclick="document.getElementById('checkinKeperluan').value='Ekstrakurikuler'">Ekskul</button>
                            </div>
                            <input type="text" id="checkinKeperluan" class="form-control" value="KBM / Belajar" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Estimasi Durasi</label>
                            <select id="checkinDurasi" class="form-select form-select-sm">
                                <option value="45">45 Menit (1 JP)</option>
                                <option value="90" selected>90 Menit (2 JP)</option>
                                <option value="135">135 Menit (3 JP)</option>
                                <option value="180">180 Menit</option>
                            </select>
                        </div>
                        <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill" onclick="toggleCheckinQrBox()">
                                <i class="bi bi-qr-code me-1"></i> QR Pintu Ruangan
                            </button>
                            <button type="submit" class="btn btn-success rounded-pill px-4 fw-semibold">
                                <i class="bi bi-check-circle me-1"></i> Check-in Sekarang
                            </button>
                        </div>
                    </form>
                    <div id="checkinQrBox" class="d-none mt-3 p-3 rounded-3 bg-light border text-center">
                        <div class="small fw-bold mb-1">QR Code Check-in: <span id="qrRoomTitle">-</span></div>
                        <img id="qrRoomImg" src="" alt="QR Ruangan" class="rounded border bg-white p-1 mb-1" style="width:140px;height:140px;">
                        <div class="text-muted" style="font-size:0.68rem;">Tempel QR ini di pintu ruangan agar guru &amp; siswa cukup scan untuk check-in.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Penghuni Ruangan -->
    <div class="modal fade" id="modalRoomOccupants" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header border-0 bg-dark text-white p-3 px-4">
                    <h6 class="modal-title fw-bold mb-0" id="occModalTitle">Penghuni Ruangan</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-3" id="occModalBody"></div>
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle + Three.js & OrbitControls -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/controls/OrbitControls.js"></script>
    <script>
        (function () {
            const API_URL = '<?= base_url("live/api_state") ?>';
            const SARANA_API_URL = '<?= base_url("live/api_room_sarana") ?>';
            const KANTOR_AI_API_URL = '<?= base_url("live/api_kantor_ai") ?>';
            const WEATHER_API_URL = '<?= base_url("live/api_weather") ?>';
            const CHECKIN_API_URL = '<?= base_url("live/api_checkin") ?>';
            const CHECKOUT_API_URL = '<?= base_url("live/api_checkout") ?>';
            const OCCUPANTS_API_URL = '<?= base_url("live/api_room_occupants") ?>';
            const CHECKIN_TARGET_ROOM = <?= json_encode($checkin_target_room ?? '') ?>;
            let myActiveCheckin = <?= json_encode($my_active_checkin ?? null) ?>;
            const IS_INTERNAL_LIVE = <?= !empty($is_internal_live) ? 'true' : 'false' ?>;
            const LOGGED_USER = <?= json_encode([
                'loggedIn' => !empty($is_logged_in),
                'nama'     => $user_nama ?? 'Pengunjung Publik',
                'level'    => $user_level ?? 'publik',
                'foto'     => $user_foto ?? ''
            ]) ?>;

            // State
            let viewMode = 'kbm'; // 'kbm' | 'sarana'
            let lastDataPayload = null;
            let isLiveMode = true;
            let isRoofOpen = false;
            let isAutoTour = false;
            let showLabels = true;
            let replayTimer = null;
            let currentRooms = [];
            let roomMeshes = {}; // rombel_id => { group, statusMat, avatarGroup, worldPos }
            let roofGroup = null;
            let flyTarget = null;
            let schoolTourActive = false, schoolTourIdx = 0, schoolTourAuto = true, schoolTourTimer = null, schoolTourVoice = true, tourFollowCam = true;
            let selectedTourChar = 'siswa', selectedTourMission = 'all';
            let activeTourStops = [];
            const tourKeys = { w: false, a: false, s: false, d: false, shift: false };
            let tourHoldVec = { x: 0, z: 0 };
            let isManualTourMoving = false;
            let tourTargetY = 0;
            let nearestProximityRoom = null;
            let virtualGuestRoom = null;
            let lastProximitySig = '';
            let virtualToastTimer = null;

            // ==========================================================
            // 1. CEK DUKUNGAN WEBGL & INISIALISASI VIEWPORT (3D / 2.5D FALLBACK)
            // ==========================================================
            const canvas = document.getElementById('canvas3d');
            const container = canvas.parentElement;

            let webglAvailable = false;
            let scene, camera, renderer, controls;
            let campusGateGroup = null;
            let campusKubah = null;

            if (typeof THREE !== 'undefined') {
                const glAttempts = [
                    { canvas: canvas, antialias: true, powerPreference: 'default', failIfMajorPerformanceCaveat: false },
                    { canvas: canvas, antialias: false, failIfMajorPerformanceCaveat: false },
                    { canvas: canvas, antialias: false, powerPreference: 'low-power', failIfMajorPerformanceCaveat: false }
                ];
                for (let i = 0; i < glAttempts.length; i++) {
                    try {
                        renderer = new THREE.WebGLRenderer(glAttempts[i]);
                        webglAvailable = true;
                        break;
                    } catch (eGl) {
                        console.warn('WebGL init attempt ' + (i + 1) + ' failed:', eGl);
                    }
                }
            }
            if (!webglAvailable) {
                console.warn('WebGL tidak tersedia di browser ini, beralih ke mode fallback 2.5D.');
            }

            // State Fallback 2.5D Canvas (default langsung menghadap Depan Gerbang Utama)
            let ctx2d = null;
            let cam2d = { x: 0, y: 20, zoom: 1.15, angle: Math.PI * 0.85, pitch: 0.44, targetX: 0, targetY: 20, targetZoom: 1.15, targetAngle: Math.PI * 0.85, targetPitch: 0.44 };
            let dragMode2d = null; // 'pan' | 'rotate'
            let lastMouse2d = { x: 0, y: 0 };

            // Benteng Keliling Kampus SMAN 4 Tasikmalaya (sisi Barat lurus dari Gerbang Utama menempel Tugu PATAS lalu belok ke Gerbang Depan dekat Mesjid)
            const wallSegmentsDef = [
                { x1: -31.5, z1: -32.8, x2: 23,    z2: -32.8 },
                { x1: 23,    z1: -32.8, x2: 23,    z2: -2.5 },
                { x1: 23.3,  z1: -2.5,  x2: -2.2,  z2: -2.5 },
                { x1: -2.2,  z1: -2.8,  x2: -2.2,  z2: 14.8 },
                { x1: -2.2,  z1: 14.5,  x2: 12.8,  z2: 14.5 },
                { x1: 12.5,  z1: 14.5,  x2: 12.5,  z2: 30.9 },
                { x1: 12.8,  z1: 30.6,  x2: -43,   z2: 30.6 },
                { x1: -38.7, z1: -31.5, x2: -38.7, z2: 9.8 },
                { x1: -38.4, z1: 9.5,   x2: -43.3, z2: 9.5 },
                { x1: -43,   z1: 15.5,  x2: -43,   z2: 30.9 },
            ];
            const wallSegments = [];
            wallSegmentsDef.forEach(seg => {
                const dx = seg.x2 - seg.x1, dz = seg.z2 - seg.z1;
                const len = Math.hypot(dx, dz);
                const steps = Math.max(1, Math.round(len / 9));
                for (let i = 0; i < steps; i++) {
                    const t0 = i / steps, t1 = (i + 1) / steps;
                    const cx = seg.x1 + dx * ((t0 + t1) / 2);
                    const cz = seg.z1 + dz * ((t0 + t1) / 2);
                    const w = Math.abs(dx) > Math.abs(dz) ? (len / steps) : 0.65;
                    const d = Math.abs(dz) > Math.abs(dx) ? (len / steps) : 0.65;
                    wallSegments.push({ x: cx, z: cz, w: w, d: d });
                }
            });

            let envAmbientLight = null, envDirLight = null, envGroundMat = null, nightLightsGroup = null;
            let rainSystem = null, rainGeo = null, rainDrops2d = [];
            let walkAgentsGroup = null, walkAgents = [], prevCheckinCounts = {}, hasLoadedCheckinsOnce = false;
            let trafficVehicles = [], trafficGroup = null;
            let weatherMode = 'auto'; // 'auto' | 'cerah' | 'berawan' | 'hujan' | 'petir'
            let activeWeather = 'cerah';
            let weatherTemp = null;
            let lightningTimer = 0, lightningFlash = 0;

            if (webglAvailable) {
                roofGroup = new THREE.Group();
                scene = new THREE.Scene();
                scene.background = new THREE.Color(0xdbeafe);
                scene.fog = new THREE.Fog(0xdbeafe, 80, 220);

                camera = new THREE.PerspectiveCamera(45, container.clientWidth / container.clientHeight, 0.5, 400);
                camera.position.set(-44, 15, -52);

                renderer.setSize(container.clientWidth, container.clientHeight);
                renderer.setPixelRatio(Math.min(window.devicePixelRatio, 1.5));
                renderer.shadowMap.enabled = true;
                renderer.shadowMap.type = THREE.PCFShadowMap;
                if (THREE.ACESFilmicToneMapping) {
                    renderer.toneMapping = THREE.ACESFilmicToneMapping;
                    renderer.toneMappingExposure = 1.04;
                }

                controls = new THREE.OrbitControls(camera, renderer.domElement);
                controls.enableDamping = true;
                controls.dampingFactor = 0.06;
                controls.maxPolarAngle = Math.PI / 2 - 0.05;
                controls.minDistance = 14;
                controls.maxDistance = 120;
                controls.target.set(-24, 3, -10);

                // Lighting
                const ambientLight = new THREE.AmbientLight(0xffffff, 0.52);
                scene.add(ambientLight);
                envAmbientLight = ambientLight;

                const hemiLight = new THREE.HemisphereLight(0xe0f2fe, 0x3f6212, 0.42);
                hemiLight.position.set(0, 50, 0);
                scene.add(hemiLight);

                const dirLight = new THREE.DirectionalLight(0xfffbeb, 0.85);
                dirLight.position.set(45, 70, 35);
                dirLight.castShadow = true;
                dirLight.shadow.mapSize.width = 1024;
                dirLight.shadow.mapSize.height = 1024;
                dirLight.shadow.camera.near = 10;
                dirLight.shadow.camera.far = 160;
                const d = 55;
                dirLight.shadow.camera.left = -d;
                dirLight.shadow.camera.right = d;
                dirLight.shadow.camera.top = d;
                dirLight.shadow.camera.bottom = -d;
                scene.add(dirLight);
                envDirLight = dirLight;

                // Lampu Kampus Malam Hari (2 PointLight ringan + bola lampu emissive)
                nightLightsGroup = new THREE.Group();
                const bulbGeo = new THREE.SphereGeometry(0.32, 6, 6);
                const bulbMat = new THREE.MeshBasicMaterial({ color: 0xfef08a });
                [[-30, 5.5, -10], [-10, 5.5, 10]].forEach(([px, py, pz]) => {
                    const pl = new THREE.PointLight(0xfde68a, 0.9, 55, 1.4);
                    pl.position.set(px, py, pz);
                    nightLightsGroup.add(pl);
                });
                const lampPositions = [
                    [-35, 4.2, -29], [-42, 4.2, 12.5], [-38.7, 4.5, -2],
                    [-22, 5.0, 22], [-7, 4.5, -7], [17.5, 4.5, 0], [0, 4.5, 18]
                ];
                lampPositions.forEach(([lx, ly, lz]) => {
                    const bulb = new THREE.Mesh(bulbGeo, bulbMat);
                    bulb.position.set(lx, ly, lz);
                    nightLightsGroup.add(bulb);
                });
                nightLightsGroup.visible = false;
                scene.add(nightLightsGroup);

                // Partikel Hujan 3D (ringan)
                const rainCount = 450;
                const rainPositions = new Float32Array(rainCount * 6);
                for (let i = 0; i < rainCount; i++) {
                    const rx = (Math.random() - 0.5) * 95 - 5;
                    const ry = Math.random() * 42;
                    const rz = (Math.random() - 0.5) * 85;
                    const idx = i * 6;
                    rainPositions[idx] = rx;
                    rainPositions[idx + 1] = ry;
                    rainPositions[idx + 2] = rz;
                    rainPositions[idx + 3] = rx - 0.25;
                    rainPositions[idx + 4] = ry - 1.35;
                    rainPositions[idx + 5] = rz - 0.15;
                }
                rainGeo = new THREE.BufferGeometry();
                rainGeo.setAttribute('position', new THREE.BufferAttribute(rainPositions, 3));
                const rainMat = new THREE.LineBasicMaterial({ color: 0xbae6fd, transparent: true, opacity: 0.55 });
                rainSystem = new THREE.LineSegments(rainGeo, rainMat);
                rainSystem.visible = false;
                scene.add(rainSystem);

                walkAgentsGroup = new THREE.Group();
                scene.add(walkAgentsGroup);

                // Awan Bergerak Lembut di Langit
                window._cloudsGroup = new THREE.Group();
                const cloudMat = new THREE.MeshLambertMaterial({ color: 0xffffff, transparent: true, opacity: 0.72 });
                const cloudGeo = new THREE.SphereGeometry(2.6, 8, 6);
                for (let ci = 0; ci < 6; ci++) {
                    const cg = new THREE.Group();
                    for (let p = 0; p < 3; p++) {
                        const puff = new THREE.Mesh(cloudGeo, cloudMat);
                        puff.position.set((p - 1) * 2.2, (p === 1 ? 0.6 : 0), (p % 2) * 0.6);
                        puff.scale.set(1.2, 0.55, 0.9);
                        cg.add(puff);
                    }
                    cg.position.set(-55 + ci * 22, 34 + (ci % 3) * 3, -32 + (ci % 2) * 36);
                    cg.userData = { speed: 0.018 + (ci % 3) * 0.006 };
                    window._cloudsGroup.add(cg);
                }
                scene.add(window._cloudsGroup);

                // Ground (Lahan Kampus SMAN 4 Tasikmalaya: Jl. Riung Asih di Utara, Jl. Letkol R.E. Djaelani / Jalan Utama di Barat, Jl. Sireret 2 di Barat Daya)
                const groundGeo = new THREE.PlaneGeometry(150, 124);
                const groundMat = new THREE.MeshLambertMaterial({ color: 0xa3b18a });
                envGroundMat = groundMat;
                const ground = new THREE.Mesh(groundGeo, groundMat);
                ground.rotation.x = -Math.PI / 2;
                ground.position.x = -8;
                ground.receiveShadow = true;
                scene.add(ground);

                // Jl. Riung Asih (Utara, Z = -37.8)
                const roadUtara = new THREE.Mesh(
                    new THREE.PlaneGeometry(136, 7),
                    new THREE.MeshLambertMaterial({ color: 0x334155 })
                );
                roadUtara.rotation.x = -Math.PI / 2;
                roadUtara.position.set(-5, 0.02, -37.8);
                scene.add(roadUtara);

                // Jalan Utama Barat yang ramai (Jl. Letkol R.E. Djaelani / depan Gerbang Barat & Tugu PATAS)
                const roadBarat = new THREE.Mesh(
                    new THREE.PlaneGeometry(9.2, 98),
                    new THREE.MeshLambertMaterial({ color: 0x334155 })
                );
                roadBarat.rotation.x = -Math.PI / 2;
                roadBarat.position.set(-50.5, 0.03, 0);
                scene.add(roadBarat);

                // Trotoar depan gerbang & bahu jalan di sisi Barat benteng sekolah
                const sidewalkMat = new THREE.MeshLambertMaterial({ color: 0xcbd5e1 });
                const sidewalkBarat = new THREE.Mesh(new THREE.BoxGeometry(2.6, 0.08, 76), sidewalkMat);
                sidewalkBarat.position.set(-44.6, 0.04, 0);
                const apronGerbang = new THREE.Mesh(new THREE.BoxGeometry(3.2, 0.06, 6.4), sidewalkMat);
                apronGerbang.position.set(-44.6, 0.04, 12.5);
                scene.add(sidewalkBarat, apronGerbang);

                // Marka jalan putih putus-putus & Zebra Cross depan Gerbang Barat
                const markaMat = new THREE.MeshBasicMaterial({ color: 0xf8fafc });
                for (let mz = -45; mz <= 45; mz += 4.2) {
                    if (mz > 9 && mz < 16) continue;
                    const dash = new THREE.Mesh(new THREE.PlaneGeometry(0.18, 2.1), markaMat);
                    dash.rotation.x = -Math.PI / 2;
                    dash.position.set(-50.5, 0.045, mz);
                    scene.add(dash);
                }
                for (let mx = -56; mx <= 54; mx += 4.5) {
                    if (mx > -55 && mx < -46) continue;
                    const dashU = new THREE.Mesh(new THREE.PlaneGeometry(2.2, 0.18), markaMat);
                    dashU.rotation.x = -Math.PI / 2;
                    dashU.position.set(mx, 0.04, -37.8);
                    scene.add(dashU);
                }
                for (let zz = 10.1; zz <= 14.9; zz += 0.95) {
                    const stripe = new THREE.Mesh(new THREE.PlaneGeometry(3.8, 0.42), markaMat);
                    stripe.rotation.x = -Math.PI / 2;
                    stripe.position.set(-47.9, 0.048, zz);
                    scene.add(stripe);
                }

                // Jl. Sireret 2 (Barat Daya)
                const roadSelatan = new THREE.Mesh(
                    new THREE.PlaneGeometry(75, 5),
                    new THREE.MeshLambertMaterial({ color: 0x475569 })
                );
                roadSelatan.rotation.x = -Math.PI / 2;
                roadSelatan.rotation.z = -0.18;
                roadSelatan.position.set(-22, 0.02, 39);
                scene.add(roadSelatan);

                // Lalu Lintas Kendaraan Jalan Utama (Mobil, Angkot, Truk, Motor, Becak, Delman, Sepeda)
                trafficGroup = new THREE.Group();
                scene.add(trafficGroup);

                function createTrafficWheel(r, w) {
                    const geo = new THREE.CylinderGeometry(r, r, w, 12);
                    geo.rotateZ(Math.PI / 2);
                    const tire = new THREE.Mesh(geo, new THREE.MeshLambertMaterial({ color: 0x0f172a }));
                    const rim = new THREE.Mesh(
                        new THREE.CylinderGeometry(r * 0.55, r * 0.55, w + 0.02, 8).rotateZ(Math.PI / 2),
                        new THREE.MeshLambertMaterial({ color: 0xd1d5db })
                    );
                    tire.add(rim);
                    return tire;
                }

                function buildTrafficVehicleMesh(type, bodyHex) {
                    const g = new THREE.Group();
                    const wheels = [];
                    const darkMat = new THREE.MeshLambertMaterial({ color: 0x1e293b });
                    const bodyMat = new THREE.MeshLambertMaterial({ color: bodyHex });
                    const glassMat = new THREE.MeshLambertMaterial({ color: 0xbae6fd, transparent: true, opacity: 0.78 });
                    const headMat = new THREE.MeshBasicMaterial({ color: 0xfef08a });
                    const tailMat = new THREE.MeshBasicMaterial({ color: 0xef4444 });

                    if (type === 'mobil' || type === 'angkot' || type === 'truk') {
                        const isVan = type === 'angkot';
                        const isTruck = type === 'truk';
                        const len = isTruck ? 4.1 : (isVan ? 3.3 : 3.2);
                        const wid = isTruck ? 1.65 : 1.48;
                        const chassis = new THREE.Mesh(
                            new THREE.BoxGeometry(wid, isTruck ? 0.55 : 0.62, len),
                            isTruck ? new THREE.MeshLambertMaterial({ color: 0x334155 }) : bodyMat
                        );
                        chassis.position.y = 0.56;
                        chassis.castShadow = true;
                        g.add(chassis);

                        if (isTruck) {
                            const cab = new THREE.Mesh(new THREE.BoxGeometry(wid * 0.94, 1.05, 1.15), bodyMat);
                            cab.position.set(0, 1.10, len * 0.30);
                            const wind = new THREE.Mesh(new THREE.BoxGeometry(wid * 0.86, 0.52, 0.12), glassMat);
                            wind.position.set(0, 1.25, len * 0.30 + 0.54);
                            const cargo = new THREE.Mesh(new THREE.BoxGeometry(wid, 1.38, len * 0.62), new THREE.MeshLambertMaterial({ color: 0xf8fafc }));
                            cargo.position.set(0, 1.42, -len * 0.16);
                            g.add(cab, wind, cargo);
                        } else {
                            const cab = new THREE.Mesh(new THREE.BoxGeometry(wid * 0.88, isVan ? 0.86 : 0.56, isVan ? 2.55 : 1.72), bodyMat);
                            cab.position.set(0, isVan ? 1.22 : 1.10, isVan ? -0.10 : -0.12);
                            const win = new THREE.Mesh(new THREE.BoxGeometry(wid * 0.90, isVan ? 0.48 : 0.38, isVan ? 2.30 : 1.50), glassMat);
                            win.position.set(0, isVan ? 1.28 : 1.12, isVan ? -0.05 : -0.10);
                            g.add(cab, win);
                        }

                        [[-wid * 0.48, len * 0.32], [wid * 0.48, len * 0.32], [-wid * 0.48, -len * 0.32], [wid * 0.48, -len * 0.32]].forEach(([wx, wz]) => {
                            const w = createTrafficWheel(0.30, 0.22);
                            w.position.set(wx, 0.30, wz);
                            g.add(w);
                            wheels.push(w);
                        });
                        [-wid * 0.32, wid * 0.32].forEach(lx => {
                            const hl = new THREE.Mesh(new THREE.BoxGeometry(0.22, 0.14, 0.06), headMat);
                            hl.position.set(lx, 0.58, len / 2 + 0.02);
                            const tl = new THREE.Mesh(new THREE.BoxGeometry(0.22, 0.14, 0.06), tailMat);
                            tl.position.set(lx, 0.58, -len / 2 - 0.02);
                            g.add(hl, tl);
                        });
                    } else if (type === 'motor') {
                        const frame = new THREE.Mesh(new THREE.BoxGeometry(0.34, 0.42, 1.35), bodyMat);
                        frame.position.set(0, 0.54, 0);
                        const handle = new THREE.Mesh(new THREE.BoxGeometry(0.62, 0.06, 0.08), darkMat);
                        handle.position.set(0, 0.96, 0.46);
                        const hl = new THREE.Mesh(new THREE.SphereGeometry(0.08, 6, 6), headMat);
                        hl.position.set(0, 0.82, 0.66);
                        const riderTorso = new THREE.Mesh(new THREE.BoxGeometry(0.36, 0.56, 0.24), new THREE.MeshLambertMaterial({ color: 0x0f172a }));
                        riderTorso.position.set(0, 1.04, -0.08);
                        riderTorso.rotation.x = 0.22;
                        const helmet = new THREE.Mesh(new THREE.SphereGeometry(0.16, 8, 8), new THREE.MeshLambertMaterial({ color: bodyHex }));
                        helmet.position.set(0, 1.44, 0.02);
                        g.add(frame, handle, hl, riderTorso, helmet);
                        [0.54, -0.54].forEach(wz => {
                            const w = createTrafficWheel(0.26, 0.12);
                            w.position.set(0, 0.26, wz);
                            g.add(w);
                            wheels.push(w);
                        });
                    } else if (type === 'sepeda') {
                        const frame = new THREE.Mesh(new THREE.BoxGeometry(0.08, 0.36, 1.22), bodyMat);
                        frame.position.set(0, 0.52, 0);
                        const handle = new THREE.Mesh(new THREE.BoxGeometry(0.52, 0.05, 0.06), darkMat);
                        handle.position.set(0, 0.92, 0.42);
                        const rider = new THREE.Mesh(new THREE.BoxGeometry(0.32, 0.54, 0.20), new THREE.MeshLambertMaterial({ color: 0x0284c7 }));
                        rider.position.set(0, 1.02, -0.06);
                        rider.rotation.x = 0.32;
                        const head = new THREE.Mesh(new THREE.SphereGeometry(0.13, 8, 8), new THREE.MeshLambertMaterial({ color: 0xf1c27d }));
                        head.position.set(0, 1.38, 0.05);
                        g.add(frame, handle, rider, head);
                        [0.54, -0.54].forEach(wz => {
                            const w = createTrafficWheel(0.28, 0.06);
                            w.position.set(0, 0.28, wz);
                            g.add(w);
                            wheels.push(w);
                        });
                    } else if (type === 'beca') {
                        // Becak khas Indonesia: bak penumpang + kap warna-warni di depan, pengayuh di belakang
                        const tub = new THREE.Mesh(new THREE.BoxGeometry(0.95, 0.54, 0.95), bodyMat);
                        tub.position.set(0, 0.58, 0.48);
                        const canopy = new THREE.Mesh(new THREE.BoxGeometry(1.02, 0.58, 0.72), new THREE.MeshLambertMaterial({ color: 0xfacc15 }));
                        canopy.position.set(0, 1.18, 0.24);
                        const roof = new THREE.Mesh(new THREE.BoxGeometry(1.04, 0.08, 0.92), bodyMat);
                        roof.position.set(0, 1.48, 0.38);
                        const rearBar = new THREE.Mesh(new THREE.BoxGeometry(0.12, 0.42, 0.85), darkMat);
                        rearBar.position.set(0, 0.52, -0.45);
                        const driver = new THREE.Mesh(new THREE.BoxGeometry(0.34, 0.52, 0.22), new THREE.MeshLambertMaterial({ color: 0x334155 }));
                        driver.position.set(0, 1.04, -0.62);
                        driver.rotation.x = 0.24;
                        const cap = new THREE.Mesh(new THREE.SphereGeometry(0.14, 8, 8), new THREE.MeshLambertMaterial({ color: 0xf1c27d }));
                        cap.position.set(0, 1.40, -0.56);
                        g.add(tub, canopy, roof, rearBar, driver, cap);
                        [[-0.54, 0.52], [0.54, 0.52], [0, -0.82]].forEach(([wx, wz]) => {
                            const w = createTrafficWheel(0.30, 0.07);
                            w.position.set(wx, 0.30, wz);
                            g.add(w);
                            wheels.push(w);
                        });
                    } else if (type === 'delman') {
                        // Delman / Dokar: kereta berkanopi di belakang + kuda coklat dengan 4 kaki berjalan di depan
                        const woodMat = new THREE.MeshLambertMaterial({ color: 0x78350f });
                        const horseMat = new THREE.MeshLambertMaterial({ color: 0x92400e });
                        const cartBody = new THREE.Mesh(new THREE.BoxGeometry(1.12, 0.72, 1.55), woodMat);
                        cartBody.position.set(0, 0.78, -0.75);
                        const cartCanopy = new THREE.Mesh(new THREE.BoxGeometry(1.18, 0.12, 1.65), new THREE.MeshLambertMaterial({ color: bodyHex }));
                        cartCanopy.position.set(0, 1.72, -0.78);
                        [[-0.52, -1.48], [0.52, -1.48], [-0.52, -0.05], [0.52, -0.05]].forEach(([px, pz]) => {
                            const post = new THREE.Mesh(new THREE.BoxGeometry(0.06, 0.85, 0.06), darkMat);
                            post.position.set(px, 1.35, pz);
                            g.add(post);
                        });
                        const kusir = new THREE.Mesh(new THREE.BoxGeometry(0.34, 0.48, 0.24), new THREE.MeshLambertMaterial({ color: 0x0f766e }));
                        kusir.position.set(0, 1.28, -0.25);
                        const kusirHead = new THREE.Mesh(new THREE.SphereGeometry(0.13, 8, 8), new THREE.MeshLambertMaterial({ color: 0xf1c27d }));
                        kusirHead.position.set(0, 1.62, -0.25);
                        // Batang penarik (shafts) & kuda
                        [-0.36, 0.36].forEach(sx => {
                            const shaft = new THREE.Mesh(new THREE.BoxGeometry(0.05, 0.05, 1.45), woodMat);
                            shaft.position.set(sx, 0.82, 0.65);
                            g.add(shaft);
                        });
                        const horseGroup = new THREE.Group();
                        horseGroup.position.set(0, 0, 1.22);
                        const hBody = new THREE.Mesh(new THREE.BoxGeometry(0.52, 0.56, 1.15), horseMat);
                        hBody.position.set(0, 0.90, 0);
                        const hNeck = new THREE.Mesh(new THREE.BoxGeometry(0.26, 0.56, 0.28), horseMat);
                        hNeck.position.set(0, 1.25, 0.46);
                        hNeck.rotation.x = 0.42;
                        const hHead = new THREE.Mesh(new THREE.BoxGeometry(0.24, 0.28, 0.46), horseMat);
                        hHead.position.set(0, 1.46, 0.72);
                        const hTail = new THREE.Mesh(new THREE.BoxGeometry(0.10, 0.46, 0.12), darkMat);
                        hTail.position.set(0, 0.82, -0.62);
                        hTail.rotation.x = 0.35;
                        horseGroup.add(hBody, hNeck, hHead, hTail);

                        const hLegs = [];
                        [[-0.18, 0.42], [0.18, 0.42], [-0.18, -0.42], [0.18, -0.42]].forEach(([lx, lz]) => {
                            const leg = new THREE.Mesh(new THREE.BoxGeometry(0.11, 0.68, 0.12), horseMat);
                            leg.position.set(lx, 0.34, lz);
                            horseGroup.add(leg);
                            hLegs.push(leg);
                        });
                        g.userData.horseLegs = hLegs;
                        g.add(cartBody, cartCanopy, kusir, kusirHead, horseGroup);
                        [-0.64, 0.64].forEach(wx => {
                            const w = createTrafficWheel(0.46, 0.08);
                            w.position.set(wx, 0.46, -0.78);
                            g.add(w);
                            wheels.push(w);
                        });
                    }

                    g.userData.wheels = wheels;
                    return g;
                }

                (function initTrafficVehicles() {
                    const westLaneConfigs = [
                        // Lajur Barat (x = -52.8, mengarah ke Selatan +Z)
                        { type: 'mobil',  col: 0xe2e8f0, lane: -52.8, z: -42, dir: 1, spd: 0.14 },
                        { type: 'motor',  col: 0xdc2626, lane: -52.2, z: -31, dir: 1, spd: 0.17 },
                        { type: 'angkot', col: 0x06b6d4, lane: -52.9, z: -20, dir: 1, spd: 0.12 },
                        { type: 'delman', col: 0xb91c1c, lane: -53.2, z: -8,  dir: 1, spd: 0.065 },
                        { type: 'sepeda', col: 0x16a34a, lane: -51.8, z: 3,   dir: 1, spd: 0.055 },
                        { type: 'mobil',  col: 0x1e293b, lane: -52.8, z: 16,  dir: 1, spd: 0.15 },
                        { type: 'beca',   col: 0x2563eb, lane: -52.0, z: 27,  dir: 1, spd: 0.06 },
                        { type: 'motor',  col: 0x2563eb, lane: -53.1, z: 39,  dir: 1, spd: 0.18 },
                        // Lajur Timur (x = -48.2, mengarah ke Utara -Z)
                        { type: 'angkot', col: 0x0ea5e9, lane: -48.2, z: 42,  dir: -1, spd: 0.12 },
                        { type: 'motor',  col: 0x0f172a, lane: -47.6, z: 30,  dir: -1, spd: 0.17 },
                        { type: 'beca',   col: 0xef4444, lane: -48.0, z: 18,  dir: -1, spd: 0.058 },
                        { type: 'mobil',  col: 0x64748b, lane: -48.4, z: 5,   dir: -1, spd: 0.14 },
                        { type: 'truk',   col: 0xd97706, lane: -48.5, z: -9,  dir: -1, spd: 0.105 },
                        { type: 'sepeda', col: 0xeab308, lane: -47.4, z: -22, dir: -1, spd: 0.055 },
                        { type: 'delman', col: 0x1d4ed8, lane: -48.3, z: -34, dir: -1, spd: 0.068 },
                        { type: 'motor',  col: 0xf97316, lane: -47.7, z: -44, dir: -1, spd: 0.16 },
                    ];
                    westLaneConfigs.forEach((cfg, idx) => {
                        const mesh = buildTrafficVehicleMesh(cfg.type, cfg.col);
                        mesh.position.set(cfg.lane, 0.04, cfg.z);
                        mesh.rotation.y = cfg.dir > 0 ? 0 : Math.PI;
                        trafficGroup.add(mesh);
                        trafficVehicles.push({
                            axis: 'z',
                            type: cfg.type,
                            colHex: '#' + cfg.col.toString(16).padStart(6, '0'),
                            lane: cfg.lane,
                            pos: cfg.z,
                            minB: -48,
                            maxB: 48,
                            dir: cfg.dir,
                            spd: cfg.spd,
                            phase: idx * 0.9,
                            mesh: mesh
                        });
                    });

                    // Tambahan arus kendaraan di Jl. Riung Asih Utara (Z = -36.4 & -39.2)
                    const northConfigs = [
                        { type: 'mobil',  col: 0xef4444, lane: -36.4, x: -40, dir: 1, spd: 0.15 },
                        { type: 'motor',  col: 0x334155, lane: -36.1, x: -10, dir: 1, spd: 0.18 },
                        { type: 'angkot', col: 0x06b6d4, lane: -39.2, x: 32,  dir: -1, spd: 0.13 },
                        { type: 'beca',   col: 0x16a34a, lane: -39.4, x: -18, dir: -1, spd: 0.062 },
                    ];
                    northConfigs.forEach((cfg, idx) => {
                        const mesh = buildTrafficVehicleMesh(cfg.type, cfg.col);
                        mesh.position.set(cfg.x, 0.03, cfg.lane);
                        mesh.rotation.y = cfg.dir > 0 ? Math.PI / 2 : -Math.PI / 2;
                        trafficGroup.add(mesh);
                        trafficVehicles.push({
                            axis: 'x',
                            type: cfg.type,
                            colHex: '#' + cfg.col.toString(16).padStart(6, '0'),
                            lane: cfg.lane,
                            pos: cfg.x,
                            minB: -64,
                            maxB: 58,
                            dir: cfg.dir,
                            spd: cfg.spd,
                            phase: idx * 1.1,
                            mesh: mesh
                        });
                    });
                })();

                // Lapangan Basket Biru + Kuning (Barat Daya sesuai citra satelit, beri ruang selasar selatan untuk Gazebo & pohon sudut)
                const courtGroup = new THREE.Group();
                const courtBase = new THREE.Mesh(
                    new THREE.BoxGeometry(17.5, 0.12, 13.0),
                    new THREE.MeshLambertMaterial({ color: 0x2563eb })
                );
                courtBase.receiveShadow = true;
                courtGroup.add(courtBase);

                const courtCenterLine = new THREE.Mesh(
                    new THREE.PlaneGeometry(0.25, 12.2),
                    new THREE.MeshBasicMaterial({ color: 0xfacc15 })
                );
                courtCenterLine.rotation.x = -Math.PI / 2;
                courtCenterLine.position.y = 0.078;
                courtGroup.add(courtCenterLine);

                const courtCenter = new THREE.Mesh(
                    new THREE.CircleGeometry(2.15, 24),
                    new THREE.MeshBasicMaterial({ color: 0xfacc15 })
                );
                courtCenter.rotation.x = -Math.PI / 2;
                courtCenter.position.y = 0.08;
                courtGroup.add(courtCenter);

                [-6.6, 6.6].forEach(rx => {
                    const keyArea = new THREE.Mesh(
                        new THREE.BoxGeometry(3.5, 0.04, 4.4),
                        new THREE.MeshBasicMaterial({ color: 0xeab308 })
                    );
                    keyArea.position.set(rx, 0.075, 0);
                    courtGroup.add(keyArea);
                });
                // Tiang ring basket merah di tepi timur & barat lapangan + gawang futsal sisi mesjid
                const hoopMat = new THREE.MeshLambertMaterial({ color: 0xdc2626 });
                [-8.55, 8.55].forEach(hx => {
                    const post = new THREE.Mesh(new THREE.CylinderGeometry(0.09, 0.09, 3.1, 8), hoopMat);
                    post.position.set(hx, 1.55, 0);
                    const board = new THREE.Mesh(new THREE.BoxGeometry(0.08, 0.85, 1.25), new THREE.MeshLambertMaterial({ color: 0xf8fafc }));
                    board.position.set(hx > 0 ? hx - 0.35 : hx + 0.35, 2.85, 0);
                    courtGroup.add(post, board);
                });
                courtGroup.position.set(-23.2, 0.05, 21.0);
                scene.add(courtGroup);

                // Pohon Rindang
                function createTree(x, z, scale = 1) {
                    const tree = new THREE.Group();
                    const trunk = new THREE.Mesh(
                        new THREE.CylinderGeometry(0.35 * scale, 0.5 * scale, 2.6 * scale, 8),
                        new THREE.MeshLambertMaterial({ color: 0x78350f })
                    );
                    trunk.position.y = 1.3 * scale;
                    trunk.castShadow = true;
                    tree.add(trunk);

                    const leaves = new THREE.Mesh(
                        new THREE.DodecahedronGeometry(2.2 * scale, 1),
                        new THREE.MeshLambertMaterial({ color: 0x15803d })
                    );
                    leaves.position.y = 3.6 * scale;
                    leaves.castShadow = true;
                    tree.add(leaves);
                    tree.position.set(x, 0, z);
                    scene.add(tree);
                }
                createTree(-19, 11.2, 1.3);
                createTree(-26, -12.4, 0.78);
                createTree(18, -12, 0.95);
                createTree(-15.5, 28.9, 0.92);

                // Gazebo, tempat duduk pohon sudut, mural dinding olahraga, & jaring pengaman di sisi Selatan Lapangan Basket
                (() => {
                    const southCourtGrp = new THREE.Group();
                    const logDarkMat = new THREE.MeshLambertMaterial({ color: 0x1e293b });
                    const logTanMat = new THREE.MeshLambertMaterial({ color: 0xd6b08c });
                    const roofSlateMat = new THREE.MeshLambertMaterial({ color: 0x1f3a3d });
                    const padMat = new THREE.MeshLambertMaterial({ color: 0x94a3b8 });

                    // Bangku lingkar beton-kayu mengelilingi pohon rindang di pojok sebelah WC Selatan
                    const treeBenchRing = new THREE.Mesh(new THREE.CylinderGeometry(1.05, 1.12, 0.44, 12), logDarkMat);
                    treeBenchRing.position.set(-15.5, 0.22, 28.9);
                    const treeBenchTop = new THREE.Mesh(new THREE.CylinderGeometry(1.08, 1.08, 0.08, 12), logTanMat);
                    treeBenchTop.position.set(-15.5, 0.46, 28.9);
                    southCourtGrp.add(treeBenchRing, treeBenchTop);

                    // Gazebo utama di samping Selatan Lapangan Basket (x = -21.2, z = 28.9)
                    const gx = -21.2, gz = 28.9;
                    const gazPad = new THREE.Mesh(new THREE.BoxGeometry(5.80, 0.14, 2.35), padMat);
                    gazPad.position.set(gx, 0.07, gz);
                    const gazStep = new THREE.Mesh(new THREE.BoxGeometry(1.45, 0.12, 0.42), logDarkMat);
                    gazStep.position.set(gx, 0.06, gz - 1.25);
                    southCourtGrp.add(gazPad, gazStep);

                    // 6 Pilar kayu-batu beraksen krem & palang atas penyangga atap gazebo
                    [-2.65, 0, 2.65].forEach(ox => {
                        [-0.95, 0.95].forEach(oz => {
                            const pBase = new THREE.Mesh(new THREE.CylinderGeometry(0.14, 0.19, 2.25, 8), logDarkMat);
                            pBase.position.set(gx + ox, 1.20, gz + oz);
                            const pKnot = new THREE.Mesh(new THREE.BoxGeometry(0.32, 0.34, 0.32), logTanMat);
                            pKnot.position.set(gx + ox, 1.35, gz + oz);
                            southCourtGrp.add(pBase, pKnot);
                        });
                    });
                    const gazEave = new THREE.Mesh(new THREE.BoxGeometry(6.10, 0.14, 2.65), logDarkMat);
                    gazEave.position.set(gx, 2.36, gz);
                    const gazRoof = new THREE.Mesh(new THREE.ConeGeometry(3.20, 1.15, 4), roofSlateMat);
                    gazRoof.rotation.y = Math.PI / 4;
                    gazRoof.scale.set(1.36, 1.0, 0.62);
                    gazRoof.position.set(gx, 2.98, gz);
                    gazRoof.castShadow = true;
                    southCourtGrp.add(gazEave, gazRoof);

                    // 2 Sayap bangku berundak di dalam Gazebo menghadap lapangan (-Z)
                    [-1.55, 1.55].forEach(bx => {
                        const benchLow = new THREE.Mesh(new THREE.BoxGeometry(2.15, 0.38, 0.42), logDarkMat);
                        benchLow.position.set(gx + bx, 0.32, gz - 0.55);
                        const benchHigh = new THREE.Mesh(new THREE.BoxGeometry(2.15, 0.62, 0.44), logDarkMat);
                        benchHigh.position.set(gx + bx, 0.44, gz + 0.15);
                        const seatTrim1 = new THREE.Mesh(new THREE.BoxGeometry(2.18, 0.07, 0.45), logTanMat);
                        seatTrim1.position.set(gx + bx, 0.52, gz - 0.55);
                        const seatTrim2 = new THREE.Mesh(new THREE.BoxGeometry(2.18, 0.07, 0.46), logTanMat);
                        seatTrim2.position.set(gx + bx, 0.76, gz + 0.15);
                        southCourtGrp.add(benchLow, benchHigh, seatTrim1, seatTrim2);
                    });

                    // Mural olahraga berwarna-warni & jaring pengaman bola tinggi di benteng Selatan belakang Gazebo
                    [
                        { x: -15.2, w: 2.3, col: 0x0d9488 },
                        { x: -17.6, w: 2.1, col: 0xeab308 },
                        { x: -21.2, w: 4.8, col: 0x1d4ed8 },
                        { x: -25.4, w: 3.1, col: 0x3b82f6 },
                        { x: -28.8, w: 3.2, col: 0x16a34a }
                    ].forEach(m => {
                        const panel = new THREE.Mesh(new THREE.BoxGeometry(m.w, 1.55, 0.08), new THREE.MeshLambertMaterial({ color: m.col }));
                        panel.position.set(m.x, 0.92, 30.22);
                        southCourtGrp.add(panel);
                    });
                    const netMat = new THREE.MeshBasicMaterial({ color: 0x1e293b, wireframe: true, transparent: true, opacity: 0.32 });
                    const ballNet = new THREE.Mesh(new THREE.PlaneGeometry(18.0, 2.8, 22, 5), netMat);
                    ballNet.position.set(-22.2, 3.45, 30.25);
                    southCourtGrp.add(ballNet);
                    for (let nx = -31.0; nx <= -13.4; nx += 3.5) {
                        const netPost = new THREE.Mesh(new THREE.CylinderGeometry(0.05, 0.05, 3.1, 6), logDarkMat);
                        netPost.position.set(nx, 3.35, 30.25);
                        southCourtGrp.add(netPost);
                    }

                    scene.add(southCourtGrp);
                })();

                // Tiang Bendera Merah Putih & detail teralis/rangka besi depan UKS di sudut Barat Laut Lapangan Basket
                (() => {
                    const cornerGrp = new THREE.Group();
                    const blueSteelMat = new THREE.MeshLambertMaterial({ color: 0x0284c7 });
                    const wireMeshMat = new THREE.MeshBasicMaterial({ color: 0x38bdf8, wireframe: true, transparent: true, opacity: 0.42 });
                    const concreteMat = new THREE.MeshLambertMaterial({ color: 0x94a3b8 });
                    const poleMetalMat = new THREE.MeshLambertMaterial({ color: 0xe2e8f0 });
                    const greyIronMat = new THREE.MeshLambertMaterial({ color: 0x64748b });

                    // Tiang Bendera Merah Putih berdiri dekat sudut depan kiri UKS (tepi utara pelataran lapangan)
                    const fx = -29.6, fz = 9.65;
                    const plinthBase = new THREE.Mesh(new THREE.BoxGeometry(0.90, 0.26, 0.90), concreteMat);
                    plinthBase.position.set(fx, 0.13, fz);
                    const plinthCap = new THREE.Mesh(new THREE.BoxGeometry(0.56, 0.18, 0.56), poleMetalMat);
                    plinthCap.position.set(fx, 0.35, fz);
                    const flagPole = new THREE.Mesh(new THREE.CylinderGeometry(0.045, 0.07, 8.6, 10), poleMetalMat);
                    flagPole.position.set(fx, 4.74, fz);
                    flagPole.castShadow = true;
                    const finial = new THREE.Mesh(new THREE.SphereGeometry(0.10, 8, 8), new THREE.MeshLambertMaterial({ color: 0xfacc15 }));
                    finial.position.set(fx, 9.08, fz);
                    const flagRed = new THREE.Mesh(
                        new THREE.BoxGeometry(1.45, 0.44, 0.04),
                        new THREE.MeshLambertMaterial({ color: 0xdc2626 })
                    );
                    flagRed.position.set(fx + 0.76, 8.65, fz);
                    const flagWhite = new THREE.Mesh(
                        new THREE.BoxGeometry(1.45, 0.44, 0.04),
                        new THREE.MeshLambertMaterial({ color: 0xf8fafc })
                    );
                    flagWhite.position.set(fx + 0.76, 8.21, fz);
                    cornerGrp.add(plinthBase, plinthCap, flagPole, finial, flagRed, flagWhite);

                    // Teralis kawat ram biru jendela Selatan UKS & rangka net besi di depan UKS
                    [-27.5, -24.5].forEach(wx => {
                        const grillFrame = new THREE.Mesh(new THREE.BoxGeometry(2.15, 1.35, 0.05), blueSteelMat);
                        grillFrame.position.set(wx, 1.72, 8.86);
                        const grillWire = new THREE.Mesh(new THREE.PlaneGeometry(2.05, 1.25, 6, 4), wireMeshMat);
                        grillWire.position.set(wx, 1.72, 8.89);
                        cornerGrp.add(grillFrame, grillWire);
                    });
                    [-27.2, -25.8, -24.4].forEach(px => {
                        const framePost = new THREE.Mesh(new THREE.CylinderGeometry(0.03, 0.03, 1.75, 6), greyIronMat);
                        framePost.position.set(px, 0.88, 9.15);
                        cornerGrp.add(framePost);
                    });
                    const frameTopBar = new THREE.Mesh(new THREE.BoxGeometry(2.86, 0.05, 0.05), greyIronMat);
                    frameTopBar.position.set(-25.8, 1.74, 9.15);
                    cornerGrp.add(frameTopBar);

                    scene.add(cornerGrp);
                })();

                // Helper tekstur papan nama & signage 3D berbasis canvas (Pos Satpam & Pos Piket)
                function makeGateSignTexture(w, h, drawFn) {
                    const c = document.createElement('canvas');
                    c.width = w;
                    c.height = h;
                    const ctx = c.getContext('2d');
                    drawFn(ctx, w, h);
                    const tex = new THREE.CanvasTexture(c);
                    tex.needsUpdate = true;
                    return tex;
                }

                // Gerbang Utama SMAN 4 Tasikmalaya (Lantai 1 tepat di bawah Ruang Server, x=-35, z=-28)
                const gateGroup = new THREE.Group();
                const pillarMat = new THREE.MeshLambertMaterial({ color: 0x1e293b });
                const whiteWallMat = new THREE.MeshLambertMaterial({ color: 0xf8fafc });
                const darkFrameMat = new THREE.MeshLambertMaterial({ color: 0x0f172a });
                const louverMat = new THREE.MeshLambertMaterial({ color: 0x334155 });
                const glassTintedMat = new THREE.MeshLambertMaterial({ color: 0x1e293b, transparent: true, opacity: 0.78 });
                const woodDeskMat = new THREE.MeshLambertMaterial({ color: 0x92400e });
                const chairBlackMat = new THREE.MeshLambertMaterial({ color: 0x111827 });
                const tileApronMat = new THREE.MeshLambertMaterial({ color: 0xe2e8f0 });

                // Pilar Barat gerbang utama (-X) (+1m lebih tinggi dari bangunan lain -> menopang Ruang Server di y = 4.80)
                const pLeft = new THREE.Mesh(new THREE.BoxGeometry(0.95, 4.55, 6.1), pillarMat);
                pLeft.position.set(-2.95, 2.275, 0);
                gateGroup.add(pLeft);

                // Balok atas penumpu Ruang Server (+1m) & kanopi merah depan gerbang
                const pLintel = new THREE.Mesh(new THREE.BoxGeometry(6.95, 0.45, 6.15), pillarMat);
                pLintel.position.set(0, 4.575, 0);
                gateGroup.add(pLintel);
                const canopy = new THREE.Mesh(new THREE.BoxGeometry(7.2, 0.35, 1.6), new THREE.MeshLambertMaterial({ color: 0xb91c1c }));
                canopy.position.set(0, 4.25, -3.15);
                gateGroup.add(canopy);

                // === POS PIKET & POS SATPAM (Sisi Timur lorong gerbang, menghadap Barat/-X ke jalan masuk) ===
                const posGroup = new THREE.Group();

                // Lantai apron keramik di bawah Pos Piket, Pos Satpam & Meja Lapor
                const posApron = new THREE.Mesh(new THREE.BoxGeometry(1.45, 0.10, 8.70), tileApronMat);
                posApron.position.set(2.78, 0.05, 1.38);
                posGroup.add(posApron);

                // Dinding latar putih menerus dari Pos Piket s/d area Meja Piket (berbatasan dengan R. TU di +X)
                const rearWall = new THREE.Mesh(new THREE.BoxGeometry(0.24, 4.45, 8.55), whiteWallMat);
                rearWall.position.set(3.38, 2.225, 1.38);
                posGroup.add(rearWall);

                // Pilar hitam depan gerbang (z = -2.77) & pilar sudut tengah (z = +2.75)
                [-2.77, 2.75].forEach(pz => {
                    const gateCorner = new THREE.Mesh(new THREE.BoxGeometry(0.86, 4.55, 0.56), pillarMat);
                    gateCorner.position.set(2.96, 2.275, pz);
                    posGroup.add(gateCorner);
                });

                // Atap teras sambungan area meja piket & tamu lapor (z = 2.65 .. 5.65) sejajar dek selasar BP/BK (3.80)
                const piketVerandaRoof = new THREE.Mesh(new THREE.BoxGeometry(1.48, 0.24, 3.05), pillarMat);
                piketVerandaRoof.position.set(2.78, 3.68, 4.15);
                posGroup.add(piketVerandaRoof);

                // --- 1. POS PIKET (RUANG PIKET, z = -2.14 .. +0.16) ---
                const piketBay = new THREE.Mesh(new THREE.BoxGeometry(0.68, 4.45, 2.25), whiteWallMat);
                piketBay.position.set(3.02, 2.225, -0.98);
                posGroup.add(piketBay);

                // Jendela kaca besar Ruang Piket + stiker "RUANG PIKET" & logo bulat "SAGA SAKOLA"
                const piketFrame = new THREE.Mesh(new THREE.BoxGeometry(0.10, 1.62, 1.48), darkFrameMat);
                piketFrame.position.set(2.67, 1.48, -0.98);
                const piketGlassTex = makeGateSignTexture(256, 256, (ctx, w, h) => {
                    ctx.fillStyle = '#1e293b';
                    ctx.fillRect(0, 0, w, h);
                    ctx.fillStyle = '#e2e8f0';
                    ctx.font = 'bold 28px sans-serif';
                    ctx.textAlign = 'center';
                    ctx.fillText('RUANG', w / 2, 72);
                    ctx.font = 'bold 34px sans-serif';
                    ctx.fillText('PIKET', w / 2, 110);
                    ctx.beginPath();
                    ctx.arc(w / 2, 178, 44, 0, Math.PI * 2);
                    ctx.fillStyle = '#ffffff';
                    ctx.fill();
                    ctx.beginPath();
                    ctx.arc(w / 2, 178, 38, 0, Math.PI * 2);
                    ctx.fillStyle = '#0284c7';
                    ctx.fill();
                    ctx.fillStyle = '#ffffff';
                    ctx.font = 'bold 12px sans-serif';
                    ctx.fillText('SAGA SAKOLA', w / 2, 206);
                });
                const piketGlass = new THREE.Mesh(
                    new THREE.PlaneGeometry(1.36, 1.48),
                    new THREE.MeshBasicMaterial({ map: piketGlassTex })
                );
                piketGlass.rotation.y = -Math.PI / 2;
                piketGlass.position.set(2.615, 1.48, -0.98);
                // Roster ventilasi & topi kanopi hitam di atas Ruang Piket
                const piketVent = new THREE.Mesh(new THREE.BoxGeometry(0.12, 0.34, 1.48), louverMat);
                piketVent.position.set(2.67, 2.52, -0.98);
                const piketHood = new THREE.Mesh(new THREE.BoxGeometry(0.46, 0.09, 1.66), darkFrameMat);
                piketHood.position.set(2.50, 2.75, -0.98);
                posGroup.add(piketFrame, piketGlass, piketVent, piketHood);

                // Sekat & kisi-kisi vertikal hitam antara Ruang Piket dan Ruang Satpam
                for (let lz = 0.22; lz <= 0.42; lz += 0.10) {
                    const slat = new THREE.Mesh(new THREE.BoxGeometry(0.24, 2.25, 0.05), darkFrameMat);
                    slat.position.set(2.74, 1.45, lz);
                    posGroup.add(slat);
                }

                // --- 2. POS SATPAM (05 RUANG SATPAM, z = +0.50 .. +2.38) ---
                const satpamBay = new THREE.Mesh(new THREE.BoxGeometry(0.68, 4.45, 1.88), whiteWallMat);
                satpamBay.position.set(3.02, 2.225, 1.44);
                posGroup.add(satpamBay);

                // Kusen & pintu terbuka gelap Ruang Satpam
                const satpamFrame = new THREE.Mesh(new THREE.BoxGeometry(0.12, 2.22, 1.05), darkFrameMat);
                satpamFrame.position.set(2.67, 1.15, 1.44);
                const satpamVoid = new THREE.Mesh(new THREE.BoxGeometry(0.16, 2.08, 0.88), glassTintedMat);
                satpamVoid.position.set(2.65, 1.10, 1.44);
                // Plang nomor "05" + "RUANG SATPAM" & topi kanopi di atas pintu
                const satpamSignTex = makeGateSignTexture(256, 128, (ctx, w, h) => {
                    ctx.fillStyle = '#f8fafc';
                    ctx.fillRect(0, 0, w, h);
                    ctx.strokeStyle = '#0f172a';
                    ctx.lineWidth = 6;
                    ctx.strokeRect(4, 4, w - 8, h - 8);
                    ctx.fillStyle = '#0f172a';
                    ctx.font = 'bold 34px sans-serif';
                    ctx.textAlign = 'center';
                    ctx.fillText('05', w / 2, 42);
                    ctx.font = 'bold 28px sans-serif';
                    ctx.fillText('RUANG SATPAM', w / 2, 92);
                });
                const satpamSign = new THREE.Mesh(
                    new THREE.PlaneGeometry(0.76, 0.36),
                    new THREE.MeshBasicMaterial({ map: satpamSignTex })
                );
                satpamSign.rotation.y = -Math.PI / 2;
                satpamSign.position.set(2.605, 2.38, 1.44);
                const satpamVent = new THREE.Mesh(new THREE.BoxGeometry(0.12, 0.32, 1.05), louverMat);
                satpamVent.position.set(2.67, 2.60, 1.44);
                const satpamHood = new THREE.Mesh(new THREE.BoxGeometry(0.46, 0.09, 1.32), darkFrameMat);
                satpamHood.position.set(2.50, 2.82, 1.44);
                posGroup.add(satpamFrame, satpamVoid, satpamSign, satpamVent, satpamHood);

                // --- 3. AREA MEJA PIKET & PILAR "TAMU WAJIB LAPOR SATPAM" + JAM DINDING (z = 2.85 .. 5.55) ---
                // Pilar hitam depan meja jaga
                const dutyPillar = new THREE.Mesh(new THREE.BoxGeometry(0.56, 3.40, 0.56), pillarMat);
                dutyPillar.position.set(2.42, 1.70, 4.45);
                posGroup.add(dutyPillar);

                // Jam dinding bulat putih pada pilar hitam
                const clockTex = makeGateSignTexture(128, 128, (ctx, w, h) => {
                    ctx.fillStyle = '#f8fafc';
                    ctx.beginPath();
                    ctx.arc(64, 64, 58, 0, Math.PI * 2);
                    ctx.fill();
                    ctx.strokeStyle = '#334155';
                    ctx.lineWidth = 6;
                    ctx.stroke();
                    ctx.strokeStyle = '#0f172a';
                    ctx.lineWidth = 4;
                    ctx.beginPath();
                    ctx.moveTo(64, 64); ctx.lineTo(64, 28);
                    ctx.moveTo(64, 64); ctx.lineTo(94, 64);
                    ctx.stroke();
                });
                const wallClock = new THREE.Mesh(
                    new THREE.CylinderGeometry(0.22, 0.22, 0.06, 16),
                    [pillarMat, new THREE.MeshBasicMaterial({ map: clockTex }), pillarMat]
                );
                wallClock.rotation.z = Math.PI / 2;
                wallClock.position.set(2.12, 2.65, 4.45);
                posGroup.add(wallClock);

                // Papan "TAMU WAJIB LAPOR SATPAM" di pilar
                const wajibLaporTex = makeGateSignTexture(256, 256, (ctx, w, h) => {
                    ctx.fillStyle = '#ffffff';
                    ctx.fillRect(0, 0, w, h);
                    ctx.strokeStyle = '#0f172a';
                    ctx.lineWidth = 10;
                    ctx.strokeRect(8, 8, w - 16, h - 16);
                    ctx.fillStyle = '#0f172a';
                    ctx.font = 'bold 34px sans-serif';
                    ctx.textAlign = 'center';
                    ctx.fillText('TAMU WAJIB', w / 2, 72);
                    ctx.fillText('LAPOR', w / 2, 122);
                    ctx.fillText('SATPAM', w / 2, 172);
                    ctx.fillStyle = '#dc2626';
                    ctx.fillRect(28, 198, w - 56, 24);
                });
                const wajibSignWest = new THREE.Mesh(
                    new THREE.PlaneGeometry(0.46, 0.46),
                    new THREE.MeshBasicMaterial({ map: wajibLaporTex })
                );
                wajibSignWest.rotation.y = -Math.PI / 2;
                wajibSignWest.position.set(2.13, 1.65, 4.45);
                const wajibSignNorth = new THREE.Mesh(
                    new THREE.PlaneGeometry(0.46, 0.46),
                    new THREE.MeshBasicMaterial({ map: wajibLaporTex })
                );
                wajibSignNorth.rotation.y = Math.PI;
                wajibSignNorth.position.set(2.42, 1.65, 4.16);
                posGroup.add(wajibSignWest, wajibSignNorth);

                // Meja jaga kayu coklat Pos Piket/Satpam + kursi hitam di belakang meja
                const deskBody = new THREE.Mesh(new THREE.BoxGeometry(0.70, 0.84, 1.40), woodDeskMat);
                deskBody.position.set(2.58, 0.52, 3.55);
                const deskTop = new THREE.Mesh(new THREE.BoxGeometry(0.76, 0.06, 1.48), woodDeskMat);
                deskTop.position.set(2.58, 0.96, 3.55);
                const logBook = new THREE.Mesh(new THREE.BoxGeometry(0.24, 0.04, 0.32), whiteWallMat);
                logBook.position.set(2.55, 1.01, 3.45);
                const chairSeat = new THREE.Mesh(new THREE.BoxGeometry(0.44, 0.08, 0.44), chairBlackMat);
                chairSeat.position.set(3.04, 0.54, 3.55);
                const chairBack = new THREE.Mesh(new THREE.BoxGeometry(0.08, 0.52, 0.44), chairBlackMat);
                chairBack.position.set(3.22, 0.80, 3.55);
                const chairLeg = new THREE.Mesh(new THREE.CylinderGeometry(0.04, 0.04, 0.46, 8), louverMat);
                chairLeg.position.set(3.04, 0.28, 3.55);
                posGroup.add(deskBody, deskTop, logBook, chairSeat, chairBack, chairLeg);

                // Poster informasi dinding di belakang meja piket
                [3.25, 3.90].forEach((pz, pi) => {
                    const poster = new THREE.Mesh(
                        new THREE.BoxGeometry(0.04, 0.52, 0.38),
                        new THREE.MeshLambertMaterial({ color: pi === 0 ? 0x3b82f6 : 0xef4444 })
                    );
                    poster.position.set(3.25, 1.92, pz);
                    posGroup.add(poster);
                });

                gateGroup.add(posGroup);
                gateGroup.position.set(-35, 0, -28.35);
                scene.add(gateGroup);
                campusGateGroup = gateGroup;

                // Koridor masuk keramik dari Gerbang Utama ke selatan
                const walkway = new THREE.Mesh(
                    new THREE.PlaneGeometry(4.2, 44),
                    new THREE.MeshLambertMaterial({ color: 0xcbd5e1 })
                );
                walkway.rotation.x = -Math.PI / 2;
                walkway.position.set(-35, 0.03, -8);
                scene.add(walkway);

                // Gerbang Kedua (Sebelah Mesjid — Papan Hijau & Atap Joglo)
                const gate2Group = new THREE.Group();
                const g2PillarMat = new THREE.MeshLambertMaterial({ color: 0xfde68a });
                const g2P1 = new THREE.Mesh(new THREE.BoxGeometry(1.1, 3.6, 1.0), g2PillarMat);
                g2P1.position.set(0, 1.8, -2.4); gate2Group.add(g2P1);
                const g2P2 = new THREE.Mesh(new THREE.BoxGeometry(1.1, 3.6, 1.0), g2PillarMat);
                g2P2.position.set(0, 1.8, 2.4); gate2Group.add(g2P2);
                const g2Sign = new THREE.Mesh(new THREE.BoxGeometry(1.3, 1.0, 6.0), new THREE.MeshLambertMaterial({ color: 0x15803d }));
                g2Sign.position.set(0, 3.6, 0); gate2Group.add(g2Sign);
                const g2Roof = new THREE.Mesh(new THREE.ConeGeometry(4.2, 1.8, 4), new THREE.MeshLambertMaterial({ color: 0x9a3412 }));
                g2Roof.rotation.y = Math.PI / 4;
                g2Roof.position.set(0, 4.9, 0); gate2Group.add(g2Roof);
                gate2Group.position.set(-43, 0, 12.5);
                scene.add(gate2Group);

                // Kubah & bangunan Mesjid 2 lantai dirender detail pada buildMesjidGroup()
                campusKubah = null;

                // Render Benteng Keliling (WebGL)
                const bWallMat = new THREE.MeshLambertMaterial({ color: 0xfef3c7 });
                const bTopMat = new THREE.MeshLambertMaterial({ color: 0xb91c1c });
                wallSegments.forEach(ws => {
                    const wm = new THREE.Mesh(new THREE.BoxGeometry(ws.w, 1.8, ws.d), bWallMat);
                    wm.position.set(ws.x, 0.9, ws.z);
                    wm.castShadow = true; wm.receiveShadow = true;
                    scene.add(wm);
                    const wt = new THREE.Mesh(new THREE.BoxGeometry(ws.w + 0.08, 0.2, ws.d + 0.08), bTopMat);
                    wt.position.set(ws.x, 1.9, ws.z);
                    scene.add(wt);
                });

                // Tugu PATAS SMAN 4 Tasikmalaya (sepanjang lebar XII-3 s/d UKS, tinggi ~6m, tangga podium, & teks PATAS TERATAS / PATAS BERKUALITAS)
                const tuguGroup = new THREE.Group();
                const slateMat = new THREE.MeshLambertMaterial({ color: 0x475569 });
                const slateDarkMat = new THREE.MeshLambertMaterial({ color: 0x334155 });
                const colDarkMat = new THREE.MeshLambertMaterial({ color: 0x0f172a });
                const redCapMat = new THREE.MeshLambertMaterial({ color: 0xb91c1c });
                const stepStoneMat = new THREE.MeshLambertMaterial({ color: 0xcbd5e1 });
                const planterGreenMat = new THREE.MeshLambertMaterial({ color: 0x15803d });

                // Dinding sayap batu sepanjang 13.5m (-4.75 .. +8.75 -> dari ujung Utara XII-3 ke ujung Selatan UKS) & menara tengah 6m
                const tuguWingWall = new THREE.Mesh(new THREE.BoxGeometry(0.85, 4.6, 13.5), slateMat);
                tuguWingWall.position.set(0, 2.3, 0);
                tuguWingWall.castShadow = true;
                const tuguWingCap = new THREE.Mesh(new THREE.BoxGeometry(1.00, 0.22, 13.7), redCapMat);
                tuguWingCap.position.set(0, 4.68, 0);

                const tuguCenterWall = new THREE.Mesh(new THREE.BoxGeometry(0.95, 6.0, 7.6), slateDarkMat);
                tuguCenterWall.position.set(0, 3.0, 0);
                tuguCenterWall.castShadow = true;
                const tuguCenterCap = new THREE.Mesh(new THREE.BoxGeometry(1.12, 0.26, 7.8), redCapMat);
                tuguCenterCap.position.set(0, 6.08, 0);

                // Pilar hitam vertikal utama + emblem biru-emas di atas
                const tuguCol = new THREE.Mesh(new THREE.BoxGeometry(1.25, 6.45, 1.35), colDarkMat);
                tuguCol.position.set(0.08, 3.225, 0);
                tuguCol.castShadow = true;
                const tuguLogo = new THREE.Mesh(new THREE.CylinderGeometry(0.62, 0.62, 0.28, 16), new THREE.MeshLambertMaterial({ color: 0x0ea5e9 }));
                tuguLogo.rotation.z = Math.PI / 2;
                tuguLogo.position.set(0.66, 5.55, 0);
                const tuguLogoRing = new THREE.Mesh(new THREE.CylinderGeometry(0.70, 0.70, 0.16, 16), new THREE.MeshLambertMaterial({ color: 0xfacc15 }));
                tuguLogoRing.rotation.z = Math.PI / 2;
                tuguLogoRing.position.set(0.60, 5.55, 0);
                tuguGroup.add(tuguWingWall, tuguWingCap, tuguCenterWall, tuguCenterCap, tuguCol, tuguLogo, tuguLogoRing);

                // Tangga podium beton di depan tugu (4 undakan menghadap Timur +X) & bak tanaman hijau sayap kiri-kanan
                for (let si = 0; si < 4; si++) {
                    const stepW = 1.65 - si * 0.28;
                    const stepY = 0.16 + si * 0.20;
                    const step = new THREE.Mesh(new THREE.BoxGeometry(stepW, 0.20, 6.2 - si * 0.35), stepStoneMat);
                    step.position.set(0.55 + (3 - si) * 0.14, stepY, 0);
                    step.receiveShadow = true;
                    tuguGroup.add(step);
                }
                [-4.85, 4.85].forEach(pz => {
                    const planter = new THREE.Mesh(new THREE.BoxGeometry(1.05, 0.55, 3.5), planterGreenMat);
                    planter.position.set(0.95, 0.275, pz);
                    tuguGroup.add(planter);
                });

                // Papan teks marun 3D "PATAS TERATAS / PATAS BERKUALITAS" menghadap ke halaman sekolah (+X)
                const patasTex = makeGateSignTexture(512, 180, (ctx, w, h) => {
                    ctx.fillStyle = '#7f1d1d';
                    ctx.fillRect(0, 0, w, h);
                    ctx.strokeStyle = '#ef4444';
                    ctx.lineWidth = 8;
                    ctx.strokeRect(8, 8, w - 16, h - 16);
                    ctx.fillStyle = '#ffffff';
                    ctx.font = 'bold 42px sans-serif';
                    ctx.textAlign = 'center';
                    ctx.fillText('PATAS TERATAS', w / 2, 74);
                    ctx.font = 'bold 40px sans-serif';
                    ctx.fillText('PATAS BERKUALITAS', w / 2, 134);
                });
                [2.65, -2.65].forEach((sz, idx) => {
                    if (idx === 1) {
                        const smanTex = makeGateSignTexture(512, 180, (ctx, w, h) => {
                            ctx.fillStyle = '#1e293b';
                            ctx.fillRect(0, 0, w, h);
                            ctx.strokeStyle = '#dc2626';
                            ctx.lineWidth = 8;
                            ctx.strokeRect(8, 8, w - 16, h - 16);
                            ctx.fillStyle = '#facc15';
                            ctx.font = 'bold 38px sans-serif';
                            ctx.textAlign = 'center';
                            ctx.fillText('TUGU PATAS', w / 2, 74);
                            ctx.fillStyle = '#ffffff';
                            ctx.font = 'bold 34px sans-serif';
                            ctx.fillText('SMAN 4 TASIKMALAYA', w / 2, 134);
                        });
                        const signN = new THREE.Mesh(new THREE.BoxGeometry(0.18, 1.45, 3.65), new THREE.MeshBasicMaterial({ map: smanTex }));
                        signN.position.set(0.56, 3.85, sz);
                        tuguGroup.add(signN);
                    } else {
                        const signSBacking = new THREE.Mesh(new THREE.BoxGeometry(0.22, 1.55, 3.85), redCapMat);
                        signSBacking.position.set(0.56, 3.85, sz);
                        const signSFace = new THREE.Mesh(
                            new THREE.PlaneGeometry(3.65, 1.38),
                            new THREE.MeshBasicMaterial({ map: patasTex })
                        );
                        signSFace.rotation.y = Math.PI / 2;
                        signSFace.position.set(0.68, 3.85, sz);
                        tuguGroup.add(signSBacking, signSFace);
                    }
                });

                tuguGroup.position.set(-38.7, 0, 2.0);
                scene.add(tuguGroup);

                scene.add(roofGroup);
            } else {
                // Mode Fallback 2.5D Isometric Canvas (jika browser menonaktifkan akselerasi WebGL)
                ctx2d = canvas.getContext('2d');
                canvas.width = container.clientWidth;
                canvas.height = container.clientHeight;

                container.addEventListener('contextmenu', e => e.preventDefault());
                container.addEventListener('mousedown', e => {
                    if (e.target.closest('.hud-card') || e.target.closest('.room-label-3d')) return;
                    // Klik Kiri = Rotasi 360°, Klik Kanan / Tengah / Alt+Klik = Geser (Pan)
                    dragMode2d = (e.button === 2 || e.button === 1 || e.altKey || e.shiftKey) ? 'pan' : 'rotate';
                    lastMouse2d = { x: e.clientX, y: e.clientY };
                });
                window.addEventListener('mouseup', () => { dragMode2d = null; });
                window.addEventListener('mousemove', e => {
                    if (!dragMode2d || webglAvailable) return;
                    isAutoTour = false;
                    document.getElementById('btnAutoTour').classList.remove('active');
                    if (dragMode2d === 'rotate') {
                        cam2d.targetAngle += (e.clientX - lastMouse2d.x) * 0.0075;
                        cam2d.targetPitch = Math.min(0.78, Math.max(0.24, cam2d.targetPitch + (e.clientY - lastMouse2d.y) * 0.0025));
                    } else {
                        cam2d.targetX += (e.clientX - lastMouse2d.x) / cam2d.zoom;
                        cam2d.targetY += (e.clientY - lastMouse2d.y) / cam2d.zoom;
                    }
                    lastMouse2d = { x: e.clientX, y: e.clientY };
                });
                container.addEventListener('wheel', e => {
                    if (webglAvailable || e.target.closest('.hud-card')) return;
                    e.preventDefault();
                    isAutoTour = false;
                    document.getElementById('btnAutoTour').classList.remove('active');
                    if (e.shiftKey) {
                        const dRot = Math.abs(e.deltaX) > Math.abs(e.deltaY) ? e.deltaX : e.deltaY;
                        cam2d.targetAngle -= dRot * 0.004;
                    } else if (e.deltaY !== 0) {
                        const factor = Math.pow(0.997, e.deltaY);
                        cam2d.targetZoom = Math.min(4.5, Math.max(0.45, cam2d.targetZoom * factor));
                    }
                }, { passive: false });

                // Dukungan Touch (1 jari = rotasi, 2 jari = pinch zoom)
                let lastPinchDist = null;
                container.addEventListener('touchstart', e => {
                    if (webglAvailable || e.target.closest('.hud-card') || e.target.closest('.room-label-3d')) return;
                    if (e.touches.length === 1) {
                        dragMode2d = 'rotate';
                        lastMouse2d = { x: e.touches[0].clientX, y: e.touches[0].clientY };
                    } else if (e.touches.length === 2) {
                        dragMode2d = null;
                        lastPinchDist = Math.hypot(e.touches[0].clientX - e.touches[1].clientX, e.touches[0].clientY - e.touches[1].clientY);
                    }
                }, { passive: true });
                container.addEventListener('touchmove', e => {
                    if (webglAvailable || e.target.closest('.hud-card')) return;
                    if (e.touches.length === 1 && dragMode2d === 'rotate') {
                        cam2d.targetAngle += (e.touches[0].clientX - lastMouse2d.x) * 0.008;
                        lastMouse2d = { x: e.touches[0].clientX, y: e.touches[0].clientY };
                    } else if (e.touches.length === 2 && lastPinchDist) {
                        const dist = Math.hypot(e.touches[0].clientX - e.touches[1].clientX, e.touches[0].clientY - e.touches[1].clientY);
                        cam2d.targetZoom = Math.min(4.5, Math.max(0.45, cam2d.targetZoom * (dist / lastPinchDist)));
                        lastPinchDist = dist;
                    }
                }, { passive: true });
                container.addEventListener('touchend', () => { dragMode2d = null; lastPinchDist = null; });
            }

            // ==========================================================
            // 2. PEMBUATAN BLOK GEDUNG & RUANG KELAS (DENAH RESMI 2026-2027)
            // ==========================================================
            let activeFloor = 0; // 0 = Semua Lantai, 1 = Lantai 1, 2 = Lantai 2
            let currentFacilities = [];
            let facilityMeshes = [];
            let wingBounds2d = {};

            window.setFloorFilter = function (fl, btnEl) {
                activeFloor = fl;
                document.querySelectorAll('[data-floor]').forEach(b => b.classList.remove('active'));
                if (btnEl) btnEl.classList.add('active');
                buildCampusRooms(currentRooms, currentFacilities);
            };

            const visibleBuildings = { utara: true, barat: true, tengah: true, selatan: true, lainnya: true };

            function getFacilityWing(fac) {
                const lbl = String((fac && fac.label) || '');
                if (['Ruang Server', 'R. Tata Usaha', 'Gudang TU', 'Ruang BP/BK', 'Lab. Kimia', 'Lab. Komputer', 'Lab. Biologi', 'WC Siswa Lt. 1', 'WC Siswa Lt. 2', 'WC Utara Lt. 2'].includes(lbl)) {
                    return 'utara';
                }
                if (lbl === 'UKS') return 'barat';
                if (['R. Wakasek', 'R. Kepsek', 'R. Rapat', 'Ruang Guru', 'Lab. Multimedia', 'Ruang OSIS', 'Kantor AI'].includes(lbl)) {
                    return 'tengah';
                }
                if (['Lab. Fisika', 'Perpustakaan', 'WC Selatan', 'WC Selatan Lt. 1', 'WC Selatan Lt. 2'].includes(lbl)) return 'selatan';
                return 'lainnya';
            }

            function isFacilityVisible(fac) {
                return visibleBuildings[getFacilityWing(fac)] !== false;
            }

            function isRoomVisible(room) {
                const g = (room && room.gedung) ? room.gedung : 'selatan';
                return visibleBuildings[g] !== false;
            }

            function syncBuildingFilterUI() {
                document.querySelectorAll('.bld-chk').forEach(chk => {
                    const w = chk.dataset.wing;
                    chk.checked = visibleBuildings[w] !== false;
                });
                const keys = Object.keys(visibleBuildings);
                const onCount = keys.filter(k => visibleBuildings[k]).length;
                const btn = document.getElementById('btnBuildingFilter');
                const lbl = document.getElementById('lblBuildingFilter');
                if (lbl) lbl.textContent = onCount === keys.length ? 'Gedung (Semua)' : 'Gedung (' + onCount + '/' + keys.length + ')';
                if (btn) btn.classList.toggle('active', onCount < keys.length);
            }

            window.toggleBuildingMenu = function (e) {
                if (e) e.stopPropagation();
                const menu = document.getElementById('buildingFilterMenu');
                if (!menu) return;
                menu.style.display = (menu.style.display === 'none' || !menu.style.display) ? 'block' : 'none';
            };

            window.toggleBuildingWing = function (wing, checked) {
                visibleBuildings[wing] = !!checked;
                syncBuildingFilterUI();
                buildCampusRooms(currentRooms, currentFacilities);
            };

            window.soloBuildingWing = function (wing) {
                Object.keys(visibleBuildings).forEach(k => { visibleBuildings[k] = (k === wing); });
                syncBuildingFilterUI();
                buildCampusRooms(currentRooms, currentFacilities);
            };

            window.showAllBuildings = function () {
                Object.keys(visibleBuildings).forEach(k => { visibleBuildings[k] = true; });
                syncBuildingFilterUI();
                buildCampusRooms(currentRooms, currentFacilities);
            };

            document.addEventListener('click', function (e) {
                const wrap = document.getElementById('buildingFilterWrap');
                const menu = document.getElementById('buildingFilterMenu');
                if (menu && wrap && !wrap.contains(e.target) && !menu.contains(e.target)) {
                    menu.style.display = 'none';
                }
            });

            // Cache Foto & Tekstur Avatar Guru (dimuat 1x per foto guru)
            const avatarImgCache = {};
            const avatarTexCache = {};
            const SIAGA_DEFAULT_FOTO = 'https://siaga.sman4-tsm.sch.id/assets/foto_guru/default.jpg';
            const DEFAULT_GURU_FOTO = '<?= base_url("assets/foto_guru/default.jpg") ?>';
            const GURU_FOTO_PROXY = '<?= base_url("live/foto_guru") ?>';

            function getAvatarImage(url) {
                const key = url || SIAGA_DEFAULT_FOTO;
                if (!avatarImgCache[key]) {
                    const img = new Image();
                    img.crossOrigin = 'anonymous';
                    img.onerror = function () {
                        if (!img.dataset.proxyTried && key.indexOf('/assets/foto_guru/') !== -1) {
                            img.dataset.proxyTried = '1';
                            img.removeAttribute('crossorigin');
                            const fname = key.split('/assets/foto_guru/').pop().split('?')[0];
                            let cleanFname = fname;
                            try { cleanFname = decodeURIComponent(fname); } catch (e) {}
                            img.src = GURU_FOTO_PROXY + '?f=' + encodeURIComponent(cleanFname);
                        } else if (!img.dataset.defaultTried && img.src !== DEFAULT_GURU_FOTO) {
                            img.dataset.defaultTried = '1';
                            img.removeAttribute('crossorigin');
                            img.src = DEFAULT_GURU_FOTO;
                        }
                    };
                    img.src = key;
                    avatarImgCache[key] = img;
                }
                return avatarImgCache[key];
            }

            const humanAssets = {};
            function getHumanAssets() {
                if (humanAssets.ready) return humanAssets;
                humanAssets.skinMat = new THREE.MeshLambertMaterial({ color: 0xf1c27d });
                humanAssets.hairMat = new THREE.MeshLambertMaterial({ color: 0x1e293b });
                humanAssets.shoeMat = new THREE.MeshLambertMaterial({ color: 0x0f172a });
                humanAssets.pantsMat = new THREE.MeshLambertMaterial({ color: 0x334155 });
                humanAssets.shirtGuruM = new THREE.MeshLambertMaterial({ color: 0xb89660 });
                humanAssets.shirtGuruF = new THREE.MeshLambertMaterial({ color: 0xc29e68 });
                humanAssets.hijabGuruMat = new THREE.MeshLambertMaterial({ color: 0x1e3a5f });
                humanAssets.tabletMat = new THREE.MeshLambertMaterial({ color: 0x1e293b });
                humanAssets.stuShirtMat = new THREE.MeshLambertMaterial({ color: 0xf8fafc });
                humanAssets.stuHijabMat = new THREE.MeshLambertMaterial({ color: 0xf1f5f9 });

                // Teacher shared geometries
                humanAssets.shoeGeo = new THREE.BoxGeometry(0.14, 0.08, 0.22);
                humanAssets.legGeo = new THREE.CylinderGeometry(0.08, 0.07, 0.62, 8);
                humanAssets.skirtGeo = new THREE.CylinderGeometry(0.18, 0.24, 0.62, 10);
                humanAssets.torsoGeo = new THREE.BoxGeometry(0.42, 0.56, 0.24);
                humanAssets.armGeo = new THREE.CylinderGeometry(0.065, 0.055, 0.48, 8);
                humanAssets.handGeo = new THREE.SphereGeometry(0.06, 8, 8);
                humanAssets.neckGeo = new THREE.CylinderGeometry(0.06, 0.07, 0.1, 8);
                humanAssets.headGeo = new THREE.SphereGeometry(0.16, 12, 10);
                humanAssets.hairGeo = new THREE.SphereGeometry(0.17, 10, 8, 0, Math.PI * 2, 0, Math.PI * 0.58);
                humanAssets.hijabTopGeo = new THREE.SphereGeometry(0.185, 12, 10);
                humanAssets.hijabDrapeGeo = new THREE.CylinderGeometry(0.15, 0.21, 0.30, 10);
                humanAssets.tabletGeo = new THREE.BoxGeometry(0.22, 0.03, 0.16);

                // Student shared geometries
                humanAssets.stuTorsoGeo = new THREE.BoxGeometry(0.24, 0.30, 0.14);
                humanAssets.stuHeadGeo = new THREE.SphereGeometry(0.105, 10, 8);
                humanAssets.stuHairGeo = new THREE.SphereGeometry(0.112, 8, 8, 0, Math.PI * 2, 0, Math.PI * 0.55);
                humanAssets.stuHijabGeo = new THREE.ConeGeometry(0.125, 0.25, 10);

                // Classroom furniture shared geometries & materials (Meja + Kursi minimal 36)
                humanAssets.deskGeo = new THREE.BoxGeometry(0.56, 0.44, 0.34);
                humanAssets.deskMat = new THREE.MeshLambertMaterial({ color: 0xb45309 });
                humanAssets.chairSeatGeo = new THREE.BoxGeometry(0.36, 0.07, 0.28);
                humanAssets.chairBackGeo = new THREE.BoxGeometry(0.36, 0.30, 0.06);
                humanAssets.chairMat = new THREE.MeshLambertMaterial({ color: 0x334155 });
                humanAssets.teacherDeskGeo = new THREE.BoxGeometry(1.10, 0.54, 0.50);
                humanAssets.teacherDeskMat = new THREE.MeshLambertMaterial({ color: 0x92400e });

                humanAssets.ready = true;
                return humanAssets;
            }

            function buildHumanTeacher(room) {
                const a = getHumanAssets();
                const isFemale = (room.guru_jk === 'P');
                const g = new THREE.Group();

                // Sepatu
                const shoeL = new THREE.Mesh(a.shoeGeo, a.shoeMat);
                shoeL.position.set(-0.10, 0.04, 0.03);
                const shoeR = new THREE.Mesh(a.shoeGeo, a.shoeMat);
                shoeR.position.set(0.10, 0.04, 0.03);
                g.add(shoeL, shoeR);

                // Kaki / Rok Dinas
                if (isFemale) {
                    const skirt = new THREE.Mesh(a.skirtGeo, a.pantsMat);
                    skirt.position.set(0, 0.39, 0);
                    g.add(skirt);
                } else {
                    const legL = new THREE.Mesh(a.legGeo, a.pantsMat);
                    legL.position.set(-0.10, 0.39, 0);
                    const legR = new THREE.Mesh(a.legGeo, a.pantsMat);
                    legR.position.set(0.10, 0.39, 0);
                    g.add(legL, legR);
                }

                // Badan / Seragam Guru
                const torso = new THREE.Mesh(a.torsoGeo, isFemale ? a.shirtGuruF : a.shirtGuruM);
                torso.position.set(0, 0.96, 0);
                torso.castShadow = true;
                g.add(torso);

                // Lengan Kiri (memegang tablet/buku absensi)
                const armLGroup = new THREE.Group();
                armLGroup.position.set(-0.27, 1.18, 0);
                const armL = new THREE.Mesh(a.armGeo, isFemale ? a.shirtGuruF : a.shirtGuruM);
                armL.position.set(0, -0.20, 0);
                const handL = new THREE.Mesh(a.handGeo, a.skinMat);
                handL.position.set(0, -0.45, 0);
                const tablet = new THREE.Mesh(a.tabletGeo, a.tabletMat);
                tablet.position.set(0.06, -0.44, 0.12);
                armLGroup.add(armL, handL, tablet);
                armLGroup.rotation.x = -0.55;
                g.add(armLGroup);

                // Lengan Kanan (pose mengajar / menunjuk)
                const armRGroup = new THREE.Group();
                armRGroup.position.set(0.27, 1.18, 0);
                const armR = new THREE.Mesh(a.armGeo, isFemale ? a.shirtGuruF : a.shirtGuruM);
                armR.position.set(0, -0.20, 0);
                const handR = new THREE.Mesh(a.handGeo, a.skinMat);
                handR.position.set(0, -0.45, 0);
                armRGroup.add(armR, handR);
                armRGroup.rotation.x = -0.85;
                armRGroup.rotation.z = 0.18;
                g.add(armRGroup);

                // Leher & Kepala 3D
                const neck = new THREE.Mesh(a.neckGeo, a.skinMat);
                neck.position.set(0, 1.28, 0);
                const head = new THREE.Mesh(a.headGeo, a.skinMat);
                head.position.set(0, 1.44, 0);
                g.add(neck, head);

                if (isFemale) {
                    const hijabTop = new THREE.Mesh(a.hijabTopGeo, a.hijabGuruMat);
                    hijabTop.position.set(0, 1.46, -0.02);
                    const hijabDrape = new THREE.Mesh(a.hijabDrapeGeo, a.hijabGuruMat);
                    hijabDrape.position.set(0, 1.27, -0.02);
                    g.add(hijabTop, hijabDrape);
                } else {
                    const hair = new THREE.Mesh(a.hairGeo, a.hairMat);
                    hair.position.set(0, 1.46, -0.01);
                    g.add(hair);
                }

                return g;
            }

            function buildHumanStudent(isHijab) {
                const a = getHumanAssets();
                const g = new THREE.Group();

                const torso = new THREE.Mesh(a.stuTorsoGeo, a.stuShirtMat);
                torso.position.set(0, 0.36, 0);
                g.add(torso);

                const head = new THREE.Mesh(a.stuHeadGeo, a.skinMat);
                head.position.set(0, 0.65, 0);
                g.add(head);

                if (isHijab) {
                    const hijab = new THREE.Mesh(a.stuHijabGeo, a.stuHijabMat);
                    hijab.position.set(0, 0.62, -0.01);
                    g.add(hijab);
                } else {
                    const hair = new THREE.Mesh(a.stuHairGeo, a.hairMat);
                    hair.position.set(0, 0.67, -0.01);
                    g.add(hair);
                }

                return g;
            }

            function getCircularAvatarSprite(url, ringColor) {
                const key = (url || DEFAULT_GURU_FOTO) + '|' + ringColor;
                if (!avatarTexCache[key]) {
                    const c = document.createElement('canvas');
                    c.width = 128; c.height = 128;
                    const g = c.getContext('2d');
                    const tex = new THREE.CanvasTexture(c);

                    const drawPortrait = (imgEl) => {
                        g.clearRect(0, 0, 128, 128);
                        g.save();
                        g.beginPath();
                        g.arc(64, 64, 56, 0, Math.PI * 2);
                        g.clip();
                        if (imgEl && imgEl.complete && imgEl.naturalWidth > 0) {
                            g.drawImage(imgEl, 8, 8, 112, 112);
                        } else {
                            g.fillStyle = '#e2e8f0';
                            g.fillRect(8, 8, 112, 112);
                        }
                        g.restore();
                        g.beginPath();
                        g.arc(64, 64, 56, 0, Math.PI * 2);
                        g.lineWidth = 8;
                        g.strokeStyle = ringColor || '#10b981';
                        g.stroke();
                        tex.needsUpdate = true;
                    };

                    drawPortrait(null);
                    const img = getAvatarImage(url);
                    if (img.complete && img.naturalWidth > 0) {
                        drawPortrait(img);
                    } else {
                        img.addEventListener('load', () => drawPortrait(img));
                    }
                    avatarTexCache[key] = tex;
                }
                const mat = new THREE.SpriteMaterial({ map: avatarTexCache[key], transparent: true });
                const sprite = new THREE.Sprite(mat);
                sprite.scale.set(1.35, 1.35, 1);
                return sprite;
            }

            function buildGableRoofGroup(cx, topY, cz, w, d, opts) {
                opts = opts || {};
                const ridgeAlongX = opts.forceAlongX !== undefined ? opts.forceAlongX : (w >= d);
                const len = ridgeAlongX ? w : d;
                const span = ridgeAlongX ? d : w;
                const halfS = span / 2;
                const ridgeH = opts.ridgeH || Math.min(2.55, Math.max(1.25, span * 0.21));
                const tileMat = new THREE.MeshLambertMaterial({ color: opts.tileColor || 0xb45309 });
                const ridgeMat = new THREE.MeshLambertMaterial({ color: opts.ridgeColor || 0x7c2d12 });
                const gableMat = new THREE.MeshLambertMaterial({ color: opts.gableColor || 0xf8fafc });
                const fasciaMat = new THREE.MeshLambertMaterial({ color: opts.fasciaColor || 0x475569 });

                const roofWrap = new THREE.Group();
                roofWrap.position.set(cx, topY, cz);
                if (!ridgeAlongX) {
                    roofWrap.rotation.y = Math.PI / 2;
                }

                if (opts.addFascia) {
                    const fascia = new THREE.Mesh(new THREE.BoxGeometry(len + 0.35, 0.32, span + 0.35), fasciaMat);
                    fascia.position.y = -0.10;
                    roofWrap.add(fascia);
                }

                // Dua bidang miring atap genteng pelana tengah bertemu di bubungan tengah (z = 0, y = ridgeH)
                const baseSlopeLen = Math.hypot(halfS, ridgeH);
                const eaveExtend = 0.42;
                const totalSlopeLen = baseSlopeLen + eaveExtend;
                const midRatio = (totalSlopeLen / 2) / baseSlopeLen;
                const midZ = halfS * midRatio;
                const midY = ridgeH - ridgeH * midRatio;
                const slopeAng = Math.atan2(ridgeH, halfS);

                const slopePosZ = new THREE.Mesh(new THREE.BoxGeometry(len + 0.65, 0.14, totalSlopeLen), tileMat);
                slopePosZ.position.set(0, midY + 0.06, midZ);
                slopePosZ.rotation.x = slopeAng;
                slopePosZ.castShadow = true;

                const slopeNegZ = new THREE.Mesh(new THREE.BoxGeometry(len + 0.65, 0.14, totalSlopeLen), tileMat);
                slopeNegZ.position.set(0, midY + 0.06, -midZ);
                slopeNegZ.rotation.x = -slopeAng;
                slopeNegZ.castShadow = true;

                // Bubungan / wuwung tengah memanjang di puncak atap
                const ridgeCap = new THREE.Mesh(new THREE.BoxGeometry(len + 0.72, 0.20, 0.36), ridgeMat);
                ridgeCap.position.set(0, ridgeH + 0.10, 0);

                // Dinding segitiga sopi-sopi putih di kedua ujung gedung
                const gShape = new THREE.Shape();
                gShape.moveTo(-halfS, 0);
                gShape.lineTo(0, ridgeH);
                gShape.lineTo(halfS, 0);
                gShape.closePath();
                const gGeo = new THREE.ExtrudeGeometry(gShape, { depth: 0.16, bevelEnabled: false });
                [-len / 2 + 0.18, len / 2 - 0.34].forEach(gx => {
                    const gableWall = new THREE.Mesh(gGeo, gableMat);
                    gableWall.rotation.y = Math.PI / 2;
                    gableWall.position.set(gx, 0, 0);
                    roofWrap.add(gableWall);
                });

                roofWrap.add(slopePosZ, slopeNegZ, ridgeCap);

                if (opts.addLightningRod) {
                    const rod = new THREE.Mesh(
                        new THREE.CylinderGeometry(0.03, 0.04, 0.75, 6),
                        new THREE.MeshLambertMaterial({ color: 0x475569 })
                    );
                    rod.position.set(0, ridgeH + 0.52, 0);
                    roofWrap.add(rod);
                }

                return roofWrap;
            }

            function buildRuangServerGroup(fac, floorY) {
                const a = getHumanAssets();
                const fw = fac.w || 7.0;
                const fd = fac.d || 5.5;
                const wallH = 3.60;
                const serverFloorY = floorY + 1.0; // Lantai 2 Ruang Server & Gerbang utama +1m lebih tinggi dari bangunan lain (y = 4.80)
                const grp = new THREE.Group();
                grp.position.set(fac.x, serverFloorY, fac.z);

                // Lantai keramik mengkilap krem/putih seperti foto Ruang Server
                const floorMesh = new THREE.Mesh(
                    new THREE.BoxGeometry(fw, 0.25, fd),
                    new THREE.MeshLambertMaterial({ color: 0xf8fafc })
                );
                floorMesh.position.y = 0.125;
                floorMesh.receiveShadow = true;
                grp.add(floorMesh);

                // Dinding putih bersih (atau tint sarana saat Mode Sarana)
                let wallCol = 0xf1f5f9;
                let wallOp = 0.68;
                if (viewMode === 'sarana') {
                    wallCol = fac.sarana_status === 'baik' ? 0x10b981 : (fac.sarana_status === 'perawatan' ? 0xf59e0b : (fac.sarana_status === 'rusak' ? 0xef4444 : 0x93c5fd));
                    wallOp = 0.72;
                }
                const wallMat = new THREE.MeshLambertMaterial({ color: wallCol, transparent: true, opacity: wallOp });
                const frameMat = new THREE.MeshLambertMaterial({ color: 0x1e293b });
                const whiteExtMat = new THREE.MeshLambertMaterial({ color: 0xf8fafc });

                // Dinding belakang Utara (-Z, menghadap jalan Jl. Riung Asih + logo & tulisan SMA Negeri 4 Tasikmalaya), Barat (-X), dan Timur (+X dengan bukaan akses langsung ke Ruang BP/BK)
                const northWall = new THREE.Mesh(new THREE.BoxGeometry(fw, wallH, 0.18), wallMat);
                northWall.position.set(0, wallH / 2 + 0.2, -fd / 2 + 0.09);
                grp.add(northWall);

                [-fw / 2 + 0.22, fw / 2 - 0.22].forEach(px => {
                    const northPil = new THREE.Mesh(new THREE.BoxGeometry(0.40, wallH, 0.24), frameMat);
                    northPil.position.set(px, wallH / 2 + 0.2, -fd / 2 + 0.06);
                    grp.add(northPil);
                });

                const signCanvas = document.createElement('canvas');
                signCanvas.width = 640;
                signCanvas.height = 240;
                const sCtx = signCanvas.getContext('2d');
                const signTex = new THREE.CanvasTexture(signCanvas);
                const drawNorthSign = (logoImg) => {
                    const cw = signCanvas.width, ch = signCanvas.height;
                    sCtx.fillStyle = '#f8fafc';
                    sCtx.fillRect(0, 0, cw, ch);
                    sCtx.strokeStyle = '#1e293b';
                    sCtx.lineWidth = 10;
                    sCtx.strokeRect(5, 5, cw - 10, ch - 10);
                    sCtx.strokeStyle = '#b91c1c';
                    sCtx.lineWidth = 4;
                    sCtx.strokeRect(14, 14, cw - 28, ch - 28);

                    if (logoImg && logoImg.complete && logoImg.naturalWidth > 0) {
                        const logoSz = 114;
                        sCtx.drawImage(logoImg, cw / 2 - logoSz / 2, 24, logoSz, logoSz);
                    } else {
                        sCtx.beginPath();
                        sCtx.arc(cw / 2, 81, 52, 0, Math.PI * 2);
                        sCtx.fillStyle = '#0284c7';
                        sCtx.fill();
                        sCtx.strokeStyle = '#facc15';
                        sCtx.lineWidth = 6;
                        sCtx.stroke();
                        sCtx.fillStyle = '#ffffff';
                        sCtx.font = 'bold 26px sans-serif';
                        sCtx.textAlign = 'center';
                        sCtx.fillText('SMAN 4', cw / 2, 90);
                    }

                    sCtx.fillStyle = '#0f172a';
                    sCtx.font = 'bold 34px sans-serif';
                    sCtx.textAlign = 'center';
                    sCtx.fillText('SMA NEGERI 4 TASIKMALAYA', cw / 2, 188);
                    sCtx.fillStyle = '#b91c1c';
                    sCtx.fillRect(cw / 2 - 190, 200, 380, 4);
                    signTex.needsUpdate = true;
                };
                drawNorthSign(null);
                const smanLogoImg = new Image();
                smanLogoImg.onload = () => drawNorthSign(smanLogoImg);
                smanLogoImg.src = '<?= base_url("assets/logo_patas.png") ?>';

                const northSignBacking = new THREE.Mesh(new THREE.BoxGeometry(5.60, 2.08, 0.10), frameMat);
                northSignBacking.position.set(0, 2.12, -fd / 2 - 0.03);
                const northSignFace = new THREE.Mesh(
                    new THREE.PlaneGeometry(5.48, 1.96),
                    new THREE.MeshBasicMaterial({ map: signTex })
                );
                northSignFace.rotation.y = Math.PI;
                northSignFace.position.set(0, 2.12, -fd / 2 - 0.09);
                grp.add(northSignBacking, northSignFace);

                const leftWall = new THREE.Mesh(new THREE.BoxGeometry(0.18, wallH, fd), wallMat);
                leftWall.position.set(-fw / 2 + 0.09, wallH / 2 + 0.2, 0);
                grp.add(leftWall);

                const rightWallNorth = new THREE.Mesh(new THREE.BoxGeometry(0.18, wallH, fd - 2.40), wallMat);
                rightWallNorth.position.set(fw / 2 - 0.09, wallH / 2 + 0.2, -1.20);
                const rightHeader = new THREE.Mesh(new THREE.BoxGeometry(0.18, 1.15, 2.40), wallMat);
                rightHeader.position.set(fw / 2 - 0.09, 3.22, fd / 2 - 1.20);
                grp.add(rightWallNorth, rightHeader);

                // === FASAD BALKON SELATAN (+Z, menghadap koridor gerbang masuk sesuai foto nyata) ===
                const balZ = fd / 2 - 0.12;
                const partZ = fd / 2 - 0.90;

                // Pilar sudut gelap di kedua ujung balkon (+Z)
                [-fw / 2 + 0.22, fw / 2 - 0.22].forEach(px => {
                    const colMesh = new THREE.Mesh(new THREE.BoxGeometry(0.40, 3.60, 0.40), frameMat);
                    colMesh.position.set(px, 1.92, balZ);
                    grp.add(colMesh);
                });

                // Dinding parapet balkon putih dengan pola lubang hitam khas (terbuka di sudut kanan untuk akses ke selasar BP/BK)
                const parapetW = fw - 2.35;
                const parapet = new THREE.Mesh(new THREE.BoxGeometry(parapetW, 0.92, 0.16), whiteExtMat);
                parapet.position.set(-0.75, 0.71, balZ);
                grp.add(parapet);

                const slotMat = new THREE.MeshBasicMaterial({ color: 0x1e293b });
                [
                    { x: -2.45, y: 0.82, w: 0.22, h: 0.18 },
                    { x: -1.85, y: 0.62, w: 0.22, h: 0.18 },
                    { x: -1.05, y: 0.72, w: 0.14, h: 0.42 },
                    { x: -0.35, y: 0.72, w: 0.14, h: 0.42 },
                    { x:  0.35, y: 0.72, w: 0.14, h: 0.42 },
                    { x:  1.05, y: 0.72, w: 0.14, h: 0.42 }
                ].forEach(s => {
                    const cut = new THREE.Mesh(new THREE.BoxGeometry(s.w, s.h, 0.18), slotMat);
                    cut.position.set(s.x, s.y, balZ);
                    grp.add(cut);
                });

                // Dinding partisi belakang balkon (z = partZ): Kiri 2 Jendela Blind, Kanan Pintu Balkon
                const partHeader = new THREE.Mesh(new THREE.BoxGeometry(fw - 0.36, 1.05, 0.14), wallMat);
                partHeader.position.set(0, 2.90, partZ);
                grp.add(partHeader);
                const partLowerLeft = new THREE.Mesh(new THREE.BoxGeometry(fw * 0.62, 0.85, 0.14), wallMat);
                partLowerLeft.position.set(-fw * 0.17, 0.67, partZ);
                grp.add(partLowerLeft);

                const blindMat = new THREE.MeshLambertMaterial({ color: 0xf1f5f9 });
                const glassMat = new THREE.MeshLambertMaterial({ color: 0x93c5fd, transparent: true, opacity: 0.45 });
                [-1.95, -0.35].forEach(wx => {
                    const wFrame = new THREE.Mesh(new THREE.BoxGeometry(1.30, 1.25, 0.10), frameMat);
                    wFrame.position.set(wx, 1.72, partZ);
                    const wPane = new THREE.Mesh(new THREE.BoxGeometry(1.14, 1.10, 0.12), blindMat);
                    wPane.position.set(wx, 1.72, partZ);
                    grp.add(wFrame, wPane);
                });
                const doorFrame = new THREE.Mesh(new THREE.BoxGeometry(1.20, 2.15, 0.10), frameMat);
                doorFrame.position.set(1.75, 1.32, partZ);
                const doorGlass = new THREE.Mesh(new THREE.BoxGeometry(1.04, 2.00, 0.12), glassMat);
                doorGlass.position.set(1.75, 1.32, partZ);
                grp.add(doorFrame, doorGlass);

                // AC Split di dinding atas sisi balkon (+Z menghadap ke dalam ruang)
                const acUnit = new THREE.Mesh(
                    new THREE.BoxGeometry(1.10, 0.26, 0.22),
                    new THREE.MeshLambertMaterial({ color: 0xffffff })
                );
                acUnit.position.set(-0.95, 2.72, partZ - 0.16);
                grp.add(acUnit);

                // Bangku rendah dekat jendela (seperti di foto)
                const bench = new THREE.Mesh(
                    new THREE.BoxGeometry(1.45, 0.28, 0.55),
                    new THREE.MeshLambertMaterial({ color: 0xcbd5e1 })
                );
                bench.position.set(-1.10, 0.39, partZ - 0.45);
                grp.add(bench);

                // Rack Server gantung hitam di pojok kanan saat menghadap jendela (-X, +Z) + monitor kecil di atasnya
                const wallRack = new THREE.Mesh(new THREE.BoxGeometry(0.66, 0.72, 0.55), frameMat);
                wallRack.position.set(-fw / 2 + 0.52, 2.08, partZ - 0.42);
                const rackLed = new THREE.Mesh(
                    new THREE.BoxGeometry(0.05, 0.42, 0.05),
                    new THREE.MeshBasicMaterial({ color: 0x22d3ee })
                );
                rackLed.position.set(-fw / 2 + 0.86, 2.08, partZ - 0.42);
                const topMiniMon = new THREE.Mesh(new THREE.BoxGeometry(0.36, 0.26, 0.06), frameMat);
                topMiniMon.position.set(-fw / 2 + 0.52, 2.60, partZ - 0.42);
                grp.add(wallRack, rackLed, topMiniMon);

                // Cermin panjang di dinding kiri saat menghadap jendela (+X)
                const mirror = new THREE.Mesh(
                    new THREE.BoxGeometry(0.06, 1.35, 0.55),
                    new THREE.MeshLambertMaterial({ color: 0xbae6fd })
                );
                mirror.position.set(fw / 2 - 0.20, 1.35, -0.85);
                grp.add(mirror);

                // Material workstation (5 Meja Guru kayu krem/maple + masing-masing 1 Komputer PC & Kursi)
                const deskTopMat = new THREE.MeshLambertMaterial({ color: 0xe2c391 });
                const deskBodyMat = new THREE.MeshLambertMaterial({ color: 0xc89d66 });
                const pcCaseMat = new THREE.MeshLambertMaterial({ color: 0x0f172a });
                const screenMat = new THREE.MeshBasicMaterial({ color: 0x38bdf8 });
                const kbdMat = new THREE.MeshLambertMaterial({ color: 0x334155 });

                const workstations = [
                    // 3 Meja Guru berjajar di sisi -X (tampak kanan saat menghadap jendela seperti foto)
                    { x: -fw / 2 + 0.78, z: -1.75, rotY:  Math.PI / 2, hasPrinter: false },
                    { x: -fw / 2 + 0.78, z: -0.45, rotY:  Math.PI / 2, hasPrinter: true },
                    { x: -fw / 2 + 0.78, z:  0.85, rotY:  Math.PI / 2, hasPrinter: false },
                    // 2 Meja Guru di sisi seberang +X
                    { x:  fw / 2 - 0.78, z: -1.75, rotY: -Math.PI / 2, hasPrinter: false },
                    { x:  fw / 2 - 0.78, z: -0.45, rotY: -Math.PI / 2, hasPrinter: false }
                ];

                workstations.forEach(ws => {
                    const wsGrp = new THREE.Group();
                    wsGrp.position.set(ws.x, 0.25, ws.z);
                    wsGrp.rotation.y = ws.rotY;

                    const deskBody = new THREE.Mesh(new THREE.BoxGeometry(1.12, 0.54, 0.56), deskBodyMat);
                    deskBody.position.y = 0.27;
                    const deskTop = new THREE.Mesh(new THREE.BoxGeometry(1.20, 0.06, 0.64), deskTopMat);
                    deskTop.position.y = 0.57;
                    wsGrp.add(deskBody, deskTop);

                    // 1 Komputer: Monitor + Stand + Layar menyala + CPU Tower + Keyboard
                    const monStand = new THREE.Mesh(new THREE.BoxGeometry(0.14, 0.10, 0.10), pcCaseMat);
                    monStand.position.set(-0.08, 0.65, -0.08);
                    const monFrame = new THREE.Mesh(new THREE.BoxGeometry(0.46, 0.30, 0.04), pcCaseMat);
                    monFrame.position.set(-0.08, 0.83, -0.08);
                    const monScreen = new THREE.Mesh(new THREE.BoxGeometry(0.42, 0.26, 0.01), screenMat);
                    monScreen.position.set(-0.08, 0.83, -0.055);
                    const cpuTower = new THREE.Mesh(new THREE.BoxGeometry(0.18, 0.38, 0.36), pcCaseMat);
                    cpuTower.position.set(0.36, 0.79, -0.04);
                    const cpuLed = new THREE.Mesh(new THREE.BoxGeometry(0.03, 0.03, 0.02), new THREE.MeshBasicMaterial({ color: 0x22d3ee }));
                    cpuLed.position.set(0.36, 0.90, 0.145);
                    const kbd = new THREE.Mesh(new THREE.BoxGeometry(0.34, 0.02, 0.12), kbdMat);
                    kbd.position.set(-0.08, 0.61, 0.12);
                    wsGrp.add(monStand, monFrame, monScreen, cpuTower, cpuLed, kbd);

                    if (ws.hasPrinter) {
                        const printer = new THREE.Mesh(new THREE.BoxGeometry(0.28, 0.16, 0.24), pcCaseMat);
                        printer.position.set(-0.42, 0.68, -0.06);
                        wsGrp.add(printer);
                    }

                    const chSeat = new THREE.Mesh(a.chairSeatGeo, a.chairMat);
                    chSeat.position.set(-0.05, 0.34, 0.56);
                    const chBack = new THREE.Mesh(a.chairBackGeo, a.chairMat);
                    chBack.position.set(-0.05, 0.52, 0.69);
                    wsGrp.add(chSeat, chBack);

                    grp.add(wsGrp);
                });

                // Atap genteng pelana tengah + lis abu-abu + penangkal petir di roofGroup (+1m lebih tinggi)
                roofGroup.add(buildGableRoofGroup(fac.x, serverFloorY + 3.65, fac.z, fw, fd, {
                    ridgeH: 1.75,
                    tileColor: 0xc2410c,
                    addFascia: true,
                    addLightningRod: true
                }));

                return grp;
            }

            // Ruang BP/BK Lantai 2 (bersebelahan Ruang Server, dilengkapi foyer pintu 07 di Selatan-Barat & lubang tangga Utara-Selatan di sepanjang batas Ruang Server)
            function buildRuangBpBkGroup(fac, floorY) {
                const fw = fac.w || 7.0;
                const fd = fac.d || 5.5;
                const wallH = 3.60;
                const grp = new THREE.Group();
                grp.position.set(fac.x, floorY, fac.z);

                const floorSlabMat = new THREE.MeshLambertMaterial({ color: 0xf8fafc });
                const foyerD = fd / 2 - 0.55;
                // Lantai dibagi rapi: blok utama Timur (x = -1.75..+3.50) + foyer Selatan-Barat (x = -3.50..-1.75, z = +0.55..+fd/2), menyisakan lubang tangga Utara-Selatan di x = -3.45..-1.75
                const floorEast = new THREE.Mesh(new THREE.BoxGeometry(5.25, 0.25, fd), floorSlabMat);
                floorEast.position.set(0.875, 0.125, 0);
                const floorFoyer = new THREE.Mesh(new THREE.BoxGeometry(1.75, 0.25, foyerD), floorSlabMat);
                floorFoyer.position.set(-2.625, 0.125, 0.55 + foyerD / 2);
                [floorEast, floorFoyer].forEach(m => {
                    m.receiveShadow = true;
                    grp.add(m);
                });

                let wallCol = 0xfce7f3;
                let wallOp = 0.72;
                if (viewMode === 'sarana') {
                    wallCol = fac.sarana_status === 'baik' ? 0x10b981 : (fac.sarana_status === 'perawatan' ? 0xf59e0b : (fac.sarana_status === 'rusak' ? 0xef4444 : 0xfbcfe8));
                    wallOp = 0.76;
                }
                const wallMat = new THREE.MeshLambertMaterial({ color: wallCol, transparent: true, opacity: wallOp });
                const darkMat = new THREE.MeshLambertMaterial({ color: 0x1e293b });
                const rosterRedMat = new THREE.MeshLambertMaterial({ color: 0x991b1b });
                const metalMat = new THREE.MeshLambertMaterial({ color: 0xcbd5e1 });
                const railGlassMat = new THREE.MeshLambertMaterial({ color: 0xbae6fd, transparent: true, opacity: 0.42 });

                // Dinding Utara (-Z) & Timur (+X ke XI-1); sisi Barat (-X ke Ruang Server) memiliki 4 anak tangga transisi naik +1m (3.80 -> 4.80)
                const backWall = new THREE.Mesh(new THREE.BoxGeometry(fw, wallH, 0.18), wallMat);
                backWall.position.set(0, wallH / 2 + 0.2, -fd / 2 + 0.09);
                const eastWall = new THREE.Mesh(new THREE.BoxGeometry(0.18, wallH, fd), wallMat);
                eastWall.position.set(fw / 2 - 0.09, wallH / 2 + 0.2, 0);
                const westPierN = new THREE.Mesh(new THREE.BoxGeometry(0.16, wallH, fd - 2.40), wallMat);
                westPierN.position.set(-fw / 2 + 0.08, wallH / 2 + 0.2, -1.20);
                const westHeader = new THREE.Mesh(new THREE.BoxGeometry(0.16, 1.35, 2.40), wallMat);
                westHeader.position.set(-fw / 2 + 0.08, 3.92, fd / 2 - 1.20);
                grp.add(backWall, eastWall, westPierN, westHeader);
                for (let ts = 0; ts < 4; ts++) {
                    const stepH = (ts + 1) * 0.25;
                    const tStep = new THREE.Mesh(new THREE.BoxGeometry(0.28, stepH, 1.80), floorSlabMat);
                    tStep.position.set(-2.35 - ts * 0.28, stepH / 2 + 0.12, fd / 2 - 1.15);
                    grp.add(tStep);
                }

                addCorridorFrontFacade(grp, fw, fd, 0xfdf2f8);

                // Sekat pemisah foyer & Ruang BP/BK: Pintu 07 di Selatan + dinding roster di sisi Timur lubang tangga
                const door07CenterZ = (0.75 + fd / 2 - 0.70) / 2;
                const divPostS = new THREE.Mesh(new THREE.BoxGeometry(0.18, 2.45, 0.18), darkMat);
                divPostS.position.set(-1.75, 1.40, fd / 2 - 0.73);
                const divPostN = divPostS.clone();
                divPostN.position.z = 0.75;
                const divHeader = new THREE.Mesh(new THREE.BoxGeometry(0.16, 1.10, fd - 0.2), wallMat);
                divHeader.position.set(-1.75, 3.15, 0);
                const door07Glass = new THREE.Mesh(new THREE.BoxGeometry(0.06, 2.15, 1.25), railGlassMat);
                door07Glass.position.set(-1.75, 1.30, door07CenterZ);
                const transomRoster = new THREE.Mesh(new THREE.BoxGeometry(0.18, 0.24, 1.30), rosterRedMat);
                transomRoster.position.set(-1.75, 2.60, door07CenterZ);
                const stairSideRoster = new THREE.Mesh(new THREE.BoxGeometry(0.12, 1.75, 1.35), rosterRedMat);
                stairSideRoster.position.set(-1.75, 1.05, -0.35);
                grp.add(divPostS, divPostN, divHeader, door07Glass, transomRoster, stairSideRoster);

                // Railing tangga stainless & kaca bening di sisi mulut & samping Timur lubang tangga Utara-Selatan
                const railSideLen = fd / 2 + 0.45;
                const railSideZ = (-fd / 2 + 0.10 + 0.55) / 2;
                const railTopFront = new THREE.Mesh(new THREE.BoxGeometry(1.15, 0.07, 0.07), metalMat);
                railTopFront.position.set(-2.35, 1.18, 0.55);
                const railGlassFront = new THREE.Mesh(new THREE.BoxGeometry(1.10, 0.78, 0.04), railGlassMat);
                railGlassFront.position.set(-2.35, 0.74, 0.55);
                const railTopSide = new THREE.Mesh(new THREE.BoxGeometry(0.07, 0.07, railSideLen), metalMat);
                railTopSide.position.set(-1.75, 1.18, railSideZ);
                const railGlassSide = new THREE.Mesh(new THREE.BoxGeometry(0.04, 0.78, railSideLen - 0.10), railGlassMat);
                railGlassSide.position.set(-1.75, 0.74, railSideZ);
                grp.add(railTopFront, railGlassFront, railTopSide, railGlassSide);
                [-fd / 2 + 0.28, -1.65, -0.50, 0.55].forEach(rz => {
                    const post = new THREE.Mesh(new THREE.BoxGeometry(0.07, 0.98, 0.07), metalMat);
                    post.position.set(-1.75, 0.72, rz);
                    grp.add(post);
                });

                // Furnitur Ruang BP/BK di sisi Timur ruang (meja konseling, sofa tamu, & lemari arsip)
                const woodMat = new THREE.MeshLambertMaterial({ color: 0x92400e });
                const desk = new THREE.Mesh(new THREE.BoxGeometry(1.45, 0.72, 0.75), woodMat);
                desk.position.set(1.65, 0.58, -0.95);
                const sofa = new THREE.Mesh(new THREE.BoxGeometry(1.65, 0.65, 0.72), darkMat);
                sofa.position.set(0.85, 0.54, 0.95);
                const cabinet = new THREE.Mesh(new THREE.BoxGeometry(0.55, 1.85, 1.15), darkMat);
                cabinet.position.set(fw / 2 - 0.50, 1.12, -1.55);
                grp.add(desk, sofa, cabinet);

                return grp;
            }

            // R. Tata Usaha Lantai 1 (tepat di bawah Ruang BP/BK, dilengkapi tangga keramik Utara-Selatan di x = -3.40..-1.75 menuju foyer Server/BK)
            function buildRuangTuGroup(fac, floorY) {
                const fw = fac.w || 7.0;
                const fd = fac.d || 5.5;
                const wallH = 3.60;
                const grp = new THREE.Group();
                grp.position.set(fac.x, floorY, fac.z);

                const floorMesh = new THREE.Mesh(
                    new THREE.BoxGeometry(fw, 0.25, fd),
                    new THREE.MeshLambertMaterial({ color: 0xf8fafc })
                );
                floorMesh.position.y = 0.125;
                floorMesh.receiveShadow = true;
                grp.add(floorMesh);

                let wallCol = 0xf1f5f9;
                if (viewMode === 'sarana') {
                    wallCol = fac.sarana_status === 'baik' ? 0x10b981 : (fac.sarana_status === 'perawatan' ? 0xf59e0b : (fac.sarana_status === 'rusak' ? 0xef4444 : 0xcbd5e1));
                }
                const wallMat = new THREE.MeshLambertMaterial({ color: wallCol, transparent: true, opacity: 0.74 });
                const darkMat = new THREE.MeshLambertMaterial({ color: 0x1e293b });
                const stepWhiteMat = new THREE.MeshLambertMaterial({ color: 0xf8fafc });
                const metalMat = new THREE.MeshLambertMaterial({ color: 0xcbd5e1 });
                const rosterRedMat = new THREE.MeshLambertMaterial({ color: 0x991b1b });
                const glassMat = new THREE.MeshLambertMaterial({ color: 0xbae6fd, transparent: true, opacity: 0.42 });
                const woodMat = new THREE.MeshLambertMaterial({ color: 0x92400e });

                const backWall = new THREE.Mesh(new THREE.BoxGeometry(fw, wallH, 0.18), wallMat);
                backWall.position.set(0, wallH / 2 + 0.2, -fd / 2 + 0.09);
                const leftWall = new THREE.Mesh(new THREE.BoxGeometry(0.18, wallH, fd), wallMat);
                leftWall.position.set(-fw / 2 + 0.09, wallH / 2 + 0.2, 0);
                const rightWall = new THREE.Mesh(new THREE.BoxGeometry(0.18, wallH, fd), wallMat);
                rightWall.position.set(fw / 2 - 0.09, wallH / 2 + 0.2, 0);
                grp.add(backWall, leftWall, rightWall);

                addCorridorFrontFacade(grp, fw, fd, 0xf8fafc);

                // Tangga keramik hitam-putih Utara-Selatan di sepanjang tepi Barat R. TU (x = -2.55, turun dari z = +0.40 menuju bordes Utara z = -2.20)
                const stepCount = 12;
                for (let si = 0; si < stepCount; si++) {
                    const sz = 0.40 - si * 0.21;
                    const sy = 3.55 - si * 0.295;
                    const stepBlock = new THREE.Mesh(
                        new THREE.BoxGeometry(1.50, 0.22, 0.24),
                        si % 2 === 0 ? darkMat : stepWhiteMat
                    );
                    stepBlock.position.set(-2.55, sy, sz);
                    grp.add(stepBlock);
                }
                // Bordes catur hitam-putih di kaki tangga + railing stainless kaca miring + jendela & roster merah di sisi Utara tangga
                const botTileA = new THREE.Mesh(new THREE.BoxGeometry(0.70, 0.03, 0.55), darkMat);
                botTileA.position.set(-2.90, 0.265, -2.35);
                const botTileB = new THREE.Mesh(new THREE.BoxGeometry(0.70, 0.03, 0.55), darkMat);
                botTileB.position.set(-2.15, 0.265, -2.35);
                const stairRailSlope = new THREE.Mesh(new THREE.BoxGeometry(0.06, 0.06, 3.05), metalMat);
                stairRailSlope.position.set(-1.80, 2.35, -0.75);
                stairRailSlope.rotation.x = 0.94;
                const stairGlassSlope = new THREE.Mesh(new THREE.BoxGeometry(0.04, 0.68, 2.95), glassMat);
                stairGlassSlope.position.set(-1.80, 1.95, -0.75);
                stairGlassSlope.rotation.x = 0.94;
                const westRoster = new THREE.Mesh(new THREE.BoxGeometry(0.14, 0.24, 2.80), rosterRedMat);
                westRoster.position.set(-fw / 2 + 0.18, 2.75, -0.85);
                const northBotWin = new THREE.Mesh(new THREE.BoxGeometry(1.10, 0.72, 0.10), glassMat);
                northBotWin.position.set(-2.55, 0.95, -fd / 2 + 0.16);
                const northBotRoster = new THREE.Mesh(new THREE.BoxGeometry(1.15, 0.22, 0.14), rosterRedMat);
                northBotRoster.position.set(-2.55, 1.48, -fd / 2 + 0.16);
                grp.add(botTileA, botTileB, stairRailSlope, stairGlassSlope, westRoster, northBotWin, northBotRoster);

                // Meja layanan administrasi TU & komputer staf di area Timur-Selatan
                [
                    [1.65, -0.60],
                    [1.65,  1.15],
                    [-0.45, 1.15]
                ].forEach(([tx, tz]) => {
                    const tuDesk = new THREE.Mesh(new THREE.BoxGeometry(1.35, 0.72, 0.68), woodMat);
                    tuDesk.position.set(tx, 0.58, tz);
                    const mon = new THREE.Mesh(new THREE.BoxGeometry(0.45, 0.30, 0.06), darkMat);
                    mon.position.set(tx, 1.08, tz);
                    grp.add(tuDesk, mon);
                });

                return grp;
            }

            function addCorridorFrontFacade(group, rw, rd, wallColorHex) {
                const trimMat = new THREE.MeshLambertMaterial({ color: 0x1e293b });
                const baseCol = wallColorHex || 0xf8fafc;
                const baseMat = new THREE.MeshLambertMaterial({ color: baseCol, transparent: true, opacity: 0.78 });
                const winGlassMat = new THREE.MeshLambertMaterial({ color: 0xbae6fd, transparent: true, opacity: 0.28 });
                const frontZ = rd / 2 - 0.08;

                // Dinding bawah koridor (y = 0.25 .. 1.10) + ambang atas menyatu rapat hingga dak lantai atas (y = 3.80)
                const lowerW = rw - 1.35;
                const lowerWall = new THREE.Mesh(new THREE.BoxGeometry(lowerW, 0.85, 0.12), baseMat);
                lowerWall.position.set(-0.58, 0.675, frontZ);
                const topLintel = new THREE.Mesh(new THREE.BoxGeometry(rw, 0.54, 0.14), trimMat);
                topLintel.position.set(0, 3.53, frontZ);
                const winHeader = new THREE.Mesh(new THREE.BoxGeometry(rw, 0.88, 0.12), baseMat);
                winHeader.position.set(0, 2.86, frontZ);
                group.add(lowerWall, topLintel, winHeader);

                // Kusen jendela gelap + kaca bening agar isi kelas tetap terlihat jelas
                const winFrame = new THREE.Mesh(new THREE.BoxGeometry(lowerW, 0.08, 0.14), trimMat);
                winFrame.position.set(-0.58, 1.12, frontZ);
                const winPane = new THREE.Mesh(new THREE.BoxGeometry(lowerW - 0.15, 1.28, 0.06), winGlassMat);
                winPane.position.set(-0.58, 1.78, frontZ);
                group.add(winFrame, winPane);

                // Pilar pemisah gelap & pintu masuk di sisi kanan fasad
                [-rw / 2 + 0.12, -rw / 2 + 2.35, rw / 2 - 1.28, rw / 2 - 0.12].forEach(px => {
                    const pil = new THREE.Mesh(new THREE.BoxGeometry(0.18, 3.55, 0.18), trimMat);
                    pil.position.set(px, 1.98, frontZ);
                    group.add(pil);
                });
                const doorPanel = new THREE.Mesh(new THREE.BoxGeometry(0.96, 2.15, 0.08), winGlassMat);
                doorPanel.position.set(rw / 2 - 0.70, 1.32, frontZ);
                group.add(doorPanel);
            }

            function buildGudangTuGroup(fac, floorY) {
                const fw = fac.w || 7.0;
                const fd = fac.d || 5.5;
                const grp = new THREE.Group();
                grp.position.set(fac.x, floorY, fac.z);

                const floorMesh = new THREE.Mesh(
                    new THREE.BoxGeometry(fw, 0.25, fd),
                    new THREE.MeshLambertMaterial({ color: 0xf1f5f9 })
                );
                floorMesh.position.y = 0.125;
                grp.add(floorMesh);

                let wallCol = 0xe2e8f0;
                if (viewMode === 'sarana') {
                    wallCol = fac.sarana_status === 'baik' ? 0x10b981 : (fac.sarana_status === 'perawatan' ? 0xf59e0b : (fac.sarana_status === 'rusak' ? 0xef4444 : 0x93c5fd));
                }
                const wallMat = new THREE.MeshLambertMaterial({ color: wallCol, transparent: true, opacity: 0.72 });
                const backWall = new THREE.Mesh(new THREE.BoxGeometry(fw, 3.60, 0.18), wallMat);
                backWall.position.set(0, 2.00, -fd / 2 + 0.09);
                const leftWall = new THREE.Mesh(new THREE.BoxGeometry(0.18, 3.60, fd), wallMat);
                leftWall.position.set(-fw / 2 + 0.09, 2.00, 0);
                const rightWall = new THREE.Mesh(new THREE.BoxGeometry(0.18, 3.60, fd), wallMat);
                rightWall.position.set(fw / 2 - 0.09, 2.00, 0);
                grp.add(backWall, leftWall, rightWall);

                addCorridorFrontFacade(grp, fw, fd, 0xf8fafc);

                // Isi gudang TU (rak arsip & tumpukan kardus/meja cadangan)
                const boxMat = new THREE.MeshLambertMaterial({ color: 0xb45309 });
                const crateMat = new THREE.MeshLambertMaterial({ color: 0x92400e });
                [[-2.0, 0.65, -1.3], [-1.0, 0.65, -1.3], [0.4, 0.65, -1.2], [1.8, 0.65, -1.1]].forEach(p => {
                    const crate = new THREE.Mesh(new THREE.BoxGeometry(0.85, 0.9, 0.75), crateMat);
                    crate.position.set(p[0], p[1], p[2]);
                    grp.add(crate);
                });
                const innerShelf = new THREE.Mesh(new THREE.BoxGeometry(1.4, 1.8, 0.55), boxMat);
                innerShelf.position.set(-1.5, 1.15, 0.4);
                grp.add(innerShelf);

                return grp;
            }

            function buildNorthCorridorProps() {
                const grp = new THREE.Group();
                const pillarMat = new THREE.MeshLambertMaterial({ color: 0x1e293b });
                const beamMat = new THREE.MeshLambertMaterial({ color: 0x94a3b8 });
                const canopyMat = new THREE.MeshLambertMaterial({ color: 0x64748b, transparent: true, opacity: 0.42 });

                // Lantai koridor paving di antara baris Gudang TU/X-6/X-5/X-4/X-3 (-28) dan XII-5/XII-6/XII-7 (-19)
                const alleyFloor = new THREE.Mesh(
                    new THREE.PlaneGeometry(45, 3.55),
                    new THREE.MeshLambertMaterial({ color: 0xcbd5e1 })
                );
                alleyFloor.rotation.x = -Math.PI / 2;
                alleyFloor.position.set(-9.0, 0.035, -23.5);
                grp.add(alleyFloor);

                // Atap kanopi teras koridor & balok memanjang menyatu hingga dak Lantai 2 (y = 3.80)
                const verandaBeam = new THREE.Mesh(new THREE.BoxGeometry(40.5, 0.34, 0.30), beamMat);
                verandaBeam.position.set(-9.0, 3.63, -23.62);
                const canopyRoof = new THREE.Mesh(new THREE.BoxGeometry(40.5, 0.12, 1.95), canopyMat);
                canopyRoof.position.set(-9.0, 3.74, -24.25);
                grp.add(verandaBeam, canopyRoof);

                // Barisan tiang persegi hitam teras depan Gudang TU, X-6, X-5, X-4, X-3
                for (let px = -24.5; px <= 10.5; px += 3.5) {
                    if (px > -3.2 && px < -0.2) continue; // bukaan lorong tengah ke selatan
                    const pil = new THREE.Mesh(new THREE.BoxGeometry(0.28, 3.60, 0.28), pillarMat);
                    pil.position.set(px, 1.80, -23.62);
                    grp.add(pil);
                }

                // Rak helm/barang kayu coklat + meja kecil di depan dinding Gudang TU (kiri foto)
                const woodMat = new THREE.MeshLambertMaterial({ color: 0x78350f });
                const rackOutside = new THREE.Mesh(new THREE.BoxGeometry(1.45, 1.95, 0.48), woodMat);
                rackOutside.position.set(-22.8, 1.00, -24.95);
                const sideSmallDesk = new THREE.Mesh(new THREE.BoxGeometry(0.85, 0.72, 0.45), woodMat);
                sideSmallDesk.position.set(-20.9, 0.38, -24.95);
                grp.add(rackOutside, sideSmallDesk);

                // Parkiran motor di bawah teras depan Gudang TU, X-6, X-5
                const wheelGeo = new THREE.CylinderGeometry(0.23, 0.23, 0.12, 10);
                const wheelMat = new THREE.MeshLambertMaterial({ color: 0x0f172a });
                const seatMat = new THREE.MeshLambertMaterial({ color: 0x1e293b });
                const bikeColors = [0x1e293b, 0xdc2626, 0xf8fafc, 0x2563eb, 0x475569, 0x0f172a, 0xe2e8f0, 0x334155, 0xb91c1c];
                const bikeSlots = [
                    { x: -22.2, z: -23.35, rot: -0.45 },
                    { x: -20.8, z: -23.85, rot: -0.50 },
                    { x: -19.2, z: -23.30, rot: -0.42 },
                    { x: -17.6, z: -23.90, rot: -0.48 },
                    { x: -15.8, z: -23.40, rot: -0.40 },
                    { x: -14.2, z: -23.95, rot: -0.45 },
                    { x: -12.1, z: -23.50, rot: -0.44 },
                    { x: -10.3, z: -23.90, rot: -0.46 },
                    { x:  -8.4, z: -23.60, rot: -0.42 }
                ];
                bikeSlots.forEach((bs, bi) => {
                    const moto = new THREE.Group();
                    moto.position.set(bs.x, 0.04, bs.z);
                    moto.rotation.y = bs.rot;
                    const wF = new THREE.Mesh(wheelGeo, wheelMat);
                    wF.rotation.z = Math.PI / 2; wF.position.set(0, 0.23, 0.44);
                    const wR = new THREE.Mesh(wheelGeo, wheelMat);
                    wR.rotation.z = Math.PI / 2; wR.position.set(0, 0.23, -0.42);
                    const body = new THREE.Mesh(
                        new THREE.BoxGeometry(0.32, 0.34, 0.95),
                        new THREE.MeshLambertMaterial({ color: bikeColors[bi % bikeColors.length] })
                    );
                    body.position.set(0, 0.44, 0);
                    const seat = new THREE.Mesh(new THREE.BoxGeometry(0.26, 0.10, 0.48), seatMat);
                    seat.position.set(0, 0.64, -0.14);
                    const handlebar = new THREE.Mesh(new THREE.BoxGeometry(0.48, 0.06, 0.12), seatMat);
                    handlebar.position.set(0, 0.84, 0.34);
                    const helmet = new THREE.Mesh(
                        new THREE.SphereGeometry(0.14, 8, 8),
                        new THREE.MeshLambertMaterial({ color: bi % 2 === 0 ? 0x1e293b : 0xf8fafc })
                    );
                    helmet.position.set(0, 0.96, 0.28);
                    moto.add(wF, wR, body, seat, handlebar, helmet);
                    grp.add(moto);
                });

                // Pot tanaman hijau berjajar di sisi kanan koridor (seberang XII-5 / XII-6 / XII-7)
                const potMat = new THREE.MeshLambertMaterial({ color: 0x78350f });
                const plantMat = new THREE.MeshLambertMaterial({ color: 0x15803d });
                for (let px = -24; px <= 9; px += 2.6) {
                    if (px > -3.5 && px < -0.3) continue;
                    const pot = new THREE.Mesh(new THREE.BoxGeometry(0.45, 0.36, 0.40), potMat);
                    pot.position.set(px, 0.18, -22.85);
                    const foliage = new THREE.Mesh(new THREE.DodecahedronGeometry(0.28, 0), plantMat);
                    foliage.position.set(px, 0.48, -22.85);
                    grp.add(pot, foliage);
                }

                return grp;
            }

            function buildExecutiveBlockGroup(fac, floorY) {
                const a = getHumanAssets();
                const fw = fac.w || 6.2;
                const fd = 4.0; // menyambung rapi antar Wakasek (-11), Kepsek (-7), Rapat (-3)
                const wallH = 3.60;
                const grp = new THREE.Group();
                grp.position.set(fac.x, floorY, fac.z);

                const floorMesh = new THREE.Mesh(
                    new THREE.BoxGeometry(fw, 0.25, fd),
                    new THREE.MeshLambertMaterial({ color: 0xf1f5f9 })
                );
                floorMesh.position.y = 0.125;
                grp.add(floorMesh);

                let wallCol = 0xf8fafc;
                let wallOp = 0.72;
                if (viewMode === 'sarana') {
                    wallCol = fac.sarana_status === 'baik' ? 0x10b981 : (fac.sarana_status === 'perawatan' ? 0xf59e0b : (fac.sarana_status === 'rusak' ? 0xef4444 : 0x93c5fd));
                    wallOp = 0.75;
                }
                const wallMat = new THREE.MeshLambertMaterial({ color: wallCol, transparent: true, opacity: wallOp });
                const trimMat = new THREE.MeshLambertMaterial({ color: 0x1e293b });
                const glassMat = new THREE.MeshLambertMaterial({ color: 0xbae6fd, transparent: true, opacity: 0.38 });

                // Dinding belakang Timur (+X), Utara (-Z), Selatan (+Z)
                const eastWall = new THREE.Mesh(new THREE.BoxGeometry(0.18, wallH, fd), wallMat);
                eastWall.position.set(fw / 2 - 0.09, wallH / 2 + 0.2, 0);
                const northWall = new THREE.Mesh(new THREE.BoxGeometry(fw, wallH, 0.14), wallMat);
                northWall.position.set(0, wallH / 2 + 0.2, -fd / 2 + 0.07);
                const southWall = new THREE.Mesh(new THREE.BoxGeometry(fw, wallH, 0.14), wallMat);
                southWall.position.set(0, wallH / 2 + 0.2, fd / 2 - 0.07);
                grp.add(eastWall, northWall, southWall);

                // Fasad depan Barat (-X) menghadap teras & halaman sesuai foto: putih + kusen hitam + jendela & pintu kaca
                const frontX = -fw / 2 + 0.08;
                const upperWall = new THREE.Mesh(new THREE.BoxGeometry(0.14, 1.24, fd), wallMat);
                upperWall.position.set(frontX, 3.18, 0);
                const lowerWinWall = new THREE.Mesh(new THREE.BoxGeometry(0.14, 0.95, 2.10), wallMat);
                lowerWinWall.position.set(frontX, 0.72, -0.75);
                const winGlass = new THREE.Mesh(new THREE.BoxGeometry(0.06, 1.25, 1.95), glassMat);
                winGlass.position.set(frontX, 1.80, -0.75);
                const winSill = new THREE.Mesh(new THREE.BoxGeometry(0.16, 0.08, 2.05), trimMat);
                winSill.position.set(frontX, 1.18, -0.75);
                const doorGlass = new THREE.Mesh(new THREE.BoxGeometry(0.08, 2.15, 0.92), glassMat);
                doorGlass.position.set(frontX, 1.32, 1.15);
                const doorTopBar = new THREE.Mesh(new THREE.BoxGeometry(0.16, 0.08, 1.00), trimMat);
                doorTopBar.position.set(frontX, 2.40, 1.15);
                grp.add(upperWall, lowerWinWall, winGlass, winSill, doorGlass, doorTopBar);

                [-fd / 2 + 0.14, 0.45, fd / 2 - 0.14].forEach(pz => {
                    const pil = new THREE.Mesh(new THREE.BoxGeometry(0.22, wallH, 0.22), trimMat);
                    pil.position.set(frontX - 0.02, wallH / 2 + 0.2, pz);
                    grp.add(pil);
                });

                // Furnitur interior sesuai fungsi ruangan
                const woodMat = new THREE.MeshLambertMaterial({ color: 0x92400e });
                if (fac.label === 'R. Rapat') {
                    const tbl = new THREE.Mesh(new THREE.BoxGeometry(2.6, 0.52, 1.3), woodMat);
                    tbl.position.set(0.3, 0.51, 0);
                    grp.add(tbl);
                    [-0.8, 0, 0.8].forEach(cx => {
                        [-0.88, 0.88].forEach(cz => {
                            const ch = new THREE.Mesh(a.chairSeatGeo, a.chairMat);
                            ch.position.set(cx + 0.3, 0.34, cz);
                            grp.add(ch);
                        });
                    });
                } else if (fac.label === 'R. Kepsek') {
                    const execDesk = new THREE.Mesh(new THREE.BoxGeometry(1.0, 0.56, 1.6), woodMat);
                    execDesk.position.set(1.1, 0.53, 0);
                    const execChair = new THREE.Mesh(a.chairBackGeo, a.chairMat);
                    execChair.position.set(1.9, 0.52, 0);
                    const sofa = new THREE.Mesh(new THREE.BoxGeometry(0.75, 0.48, 1.8), new THREE.MeshLambertMaterial({ color: 0x334155 }));
                    sofa.position.set(-0.7, 0.49, -0.5);
                    grp.add(execDesk, execChair, sofa);
                } else {
                    [-0.9, 0.9].forEach(dz => {
                        const wkDesk = new THREE.Mesh(new THREE.BoxGeometry(0.85, 0.54, 1.15), woodMat);
                        wkDesk.position.set(0.6, 0.52, dz);
                        const mon = new THREE.Mesh(new THREE.BoxGeometry(0.06, 0.28, 0.42), trimMat);
                        mon.position.set(0.75, 0.92, dz);
                        grp.add(wkDesk, mon);
                    });
                }

                return grp;
            }

            function buildCentralVerandaProps() {
                const grp = new THREE.Group();
                const a = getHumanAssets();
                const trimMat = new THREE.MeshLambertMaterial({ color: 0x1e293b });
                const verandaMat = new THREE.MeshLambertMaterial({ color: 0xcbd5e1 });
                const canopyMat = new THREE.MeshLambertMaterial({ color: 0x334155, transparent: true, opacity: 0.52 });
                const stoneMat = new THREE.MeshLambertMaterial({ color: 0x64748b });
                const potMat = new THREE.MeshLambertMaterial({ color: 0xf8fafc });
                const leafMat = new THREE.MeshLambertMaterial({ color: 0x15803d });

                // Dek teras depan R. Wakasek, R. Kepsek, R. Rapat (x = -11.6 .. -10.1, z = -13 .. -1)
                const verandaFloor = new THREE.Mesh(new THREE.BoxGeometry(1.55, 0.28, 12.0), verandaMat);
                verandaFloor.position.set(-10.85, 0.14, -7.0);
                grp.add(verandaFloor);

                // Batu alam berjajar di tepi bawah dek teras (seperti di foto)
                for (let sz = -12.6; sz <= -1.4; sz += 0.85) {
                    if (sz > -6.5 && sz < -5.2) continue;
                    const stone = new THREE.Mesh(new THREE.BoxGeometry(0.45, 0.24, 0.62), stoneMat);
                    stone.position.set(-11.78, 0.12, sz);
                    grp.add(stone);
                }

                // Pagar besi hitam teras + pot bunga keramik putih berjajar
                const railTop1 = new THREE.Mesh(new THREE.BoxGeometry(0.06, 0.05, 5.8), trimMat);
                railTop1.position.set(-11.55, 0.78, -9.6);
                const railTop2 = new THREE.Mesh(new THREE.BoxGeometry(0.06, 0.05, 4.0), trimMat);
                railTop2.position.set(-11.55, 0.78, -3.2);
                grp.add(railTop1, railTop2);
                for (let pz = -12.4; pz <= -1.4; pz += 0.75) {
                    if (pz > -6.5 && pz < -5.3) continue;
                    const post = new THREE.Mesh(new THREE.BoxGeometry(0.05, 0.54, 0.05), trimMat);
                    post.position.set(-11.55, 0.54, pz);
                    grp.add(post);
                }
                for (let fz = -12.1; fz <= -1.8; fz += 1.05) {
                    if (fz > -6.6 && fz < -5.2) continue;
                    const pot = new THREE.Mesh(new THREE.CylinderGeometry(0.14, 0.10, 0.24, 8), potMat);
                    pot.position.set(-11.32, 0.40, fz);
                    const plant = new THREE.Mesh(new THREE.DodecahedronGeometry(0.18, 0), leafMat);
                    plant.position.set(-11.32, 0.58, fz);
                    grp.add(pot, plant);
                }

                // Kursi tunggu 4 dudukan di teras depan R. Kepsek
                for (let ci = 0; ci < 4; ci++) {
                    const cSeat = new THREE.Mesh(a.chairSeatGeo, a.chairMat);
                    cSeat.position.set(-10.45, 0.52, -8.3 + ci * 0.48);
                    const cBack = new THREE.Mesh(a.chairBackGeo, a.chairMat);
                    cBack.position.set(-10.30, 0.70, -8.3 + ci * 0.48);
                    grp.add(cSeat, cBack);
                }

                // Kanopi baja gelap memayungi teras & parkiran mobil (x = -13.4 .. -10.1)
                const canopyTop = new THREE.Mesh(new THREE.BoxGeometry(3.4, 0.08, 12.2), canopyMat);
                canopyTop.position.set(-11.75, 3.30, -7.0);
                const canopyBeam = new THREE.Mesh(new THREE.BoxGeometry(0.18, 0.24, 12.2), trimMat);
                canopyBeam.position.set(-13.38, 3.18, -7.0);
                grp.add(canopyTop, canopyBeam);
                [-12.8, -9.2, -5.2, -1.2].forEach(pz => {
                    const col = new THREE.Mesh(new THREE.BoxGeometry(0.18, 3.20, 0.18), trimMat);
                    col.position.set(-13.35, 1.60, pz);
                    grp.add(col);
                });

                // Pipa talang putih vertikal & papan bundar biru/merah di bawah kanopi (khas di foto)
                const pipe = new THREE.Mesh(
                    new THREE.CylinderGeometry(0.06, 0.06, 3.15, 8),
                    new THREE.MeshLambertMaterial({ color: 0xf8fafc })
                );
                pipe.position.set(-11.62, 1.60, -4.6);
                const signBlue = new THREE.Mesh(new THREE.CylinderGeometry(0.28, 0.28, 0.05, 14), new THREE.MeshLambertMaterial({ color: 0x1d4ed8 }));
                signBlue.rotation.z = Math.PI / 2;
                signBlue.position.set(-11.5, 2.35, -10.1);
                const signRed = new THREE.Mesh(new THREE.CylinderGeometry(0.28, 0.28, 0.05, 14), new THREE.MeshLambertMaterial({ color: 0x991b1b }));
                signRed.rotation.z = Math.PI / 2;
                signRed.position.set(-11.5, 2.35, -4.8);
                grp.add(pipe, signBlue, signRed);

                // Mobil dinas silver (minivan) terparkir di depan R. Wakasek sesuai foto
                const car = new THREE.Group();
                car.position.set(-12.75, 0.05, -10.7);
                const carBody = new THREE.Mesh(new THREE.BoxGeometry(2.85, 0.72, 1.42), new THREE.MeshLambertMaterial({ color: 0x94a3b8 }));
                carBody.position.y = 0.62;
                const carCabin = new THREE.Mesh(new THREE.BoxGeometry(1.95, 0.62, 1.32), new THREE.MeshLambertMaterial({ color: 0xcbd5e1 }));
                carCabin.position.set(0.20, 1.24, 0);
                const carWin = new THREE.Mesh(new THREE.BoxGeometry(1.75, 0.44, 1.36), trimMat);
                carWin.position.set(0.20, 1.24, 0);
                const wGeo = new THREE.CylinderGeometry(0.28, 0.28, 0.18, 12);
                [[-0.85, -0.70], [-0.85, 0.70], [0.85, -0.70], [0.85, 0.70]].forEach(wp => {
                    const wh = new THREE.Mesh(wGeo, trimMat);
                    wh.rotation.x = Math.PI / 2;
                    wh.position.set(wp[0], 0.28, wp[1]);
                    car.add(wh);
                });
                const tailL = new THREE.Mesh(new THREE.BoxGeometry(0.06, 0.22, 0.22), new THREE.MeshBasicMaterial({ color: 0xef4444 }));
                tailL.position.set(-1.43, 0.68, -0.52);
                const tailR = tailL.clone();
                tailR.position.z = 0.52;
                car.add(carBody, carCabin, carWin, tailL, tailR);
                grp.add(car);

                // Semak tanaman hijau di sudut depan Ruang Guru
                const cornerBush = new THREE.Mesh(new THREE.DodecahedronGeometry(0.45, 1), new THREE.MeshLambertMaterial({ color: 0x65a30d }));
                cornerBush.position.set(-10.55, 0.45, -0.45);
                grp.add(cornerBush);

                // === TANGGA DEPAN R. WAKASEK KE LANTAI 2 (NAIK KE UTARA LALU BELOK KIRI KE LAB. KOMPUTER) ===
                const stCreamMat = new THREE.MeshLambertMaterial({ color: 0xf1f5f9 });
                const stWallMat = new THREE.MeshLambertMaterial({ color: 0xf8fafc, transparent: true, opacity: 0.85 });
                const stWoodWinMat = new THREE.MeshLambertMaterial({ color: 0x78350f });
                const stRedBeamMat = new THREE.MeshLambertMaterial({ color: 0xb91c1c });

                // Flight 1: 10 anak tangga keramik krem berjalur hitam tengah, menanjak ke Utara (-Z) dari z = -11.9 .. -15.0
                for (let s = 0; s < 10; s++) {
                    const sh = 0.24 + (s + 1) * 0.18;
                    const sz = -11.95 - s * 0.32;
                    const stepCream = new THREE.Mesh(new THREE.BoxGeometry(1.28, sh, 0.34), stCreamMat);
                    stepCream.position.set(-10.85, sh / 2, sz);
                    const centerRunner = new THREE.Mesh(new THREE.BoxGeometry(0.46, sh + 0.02, 0.35), trimMat);
                    centerRunner.position.set(-10.85, sh / 2 + 0.01, sz);
                    grp.add(stepCream, centerRunner);
                }
                // Railing miring sisi kiri & kanan tangga bawah
                const railL1 = new THREE.Mesh(new THREE.BoxGeometry(0.10, 0.72, 3.35), trimMat);
                railL1.rotation.x = 0.48;
                railL1.position.set(-11.48, 1.55, -13.45);
                grp.add(railL1);

                // Bordes & Dinding belakang bordes dengan jendela kaca bingkai coklat + balok aksen merah
                const bordes = new THREE.Mesh(new THREE.BoxGeometry(1.42, 0.24, 1.35), stCreamMat);
                bordes.position.set(-10.85, 2.02, -15.55);
                const bordesBackWall = new THREE.Mesh(new THREE.BoxGeometry(1.55, 3.65, 0.14), stWallMat);
                bordesBackWall.position.set(-10.85, 1.85, -16.18);
                const bordesWin = new THREE.Mesh(new THREE.BoxGeometry(1.15, 0.36, 0.16), stWoodWinMat);
                bordesWin.position.set(-10.85, 2.95, -16.18);
                const beamRed = new THREE.Mesh(new THREE.BoxGeometry(1.60, 0.16, 1.65), stRedBeamMat);
                beamRed.position.set(-10.85, 3.48, -14.2);
                grp.add(bordes, bordesBackWall, bordesWin, beamRed);

                // Flight 2: BELOK KE KIRI (Barat -X) menuju dek Lantai 2 Lab. Komputer
                for (let u = 0; u < 8; u++) {
                    const uh = 2.15 + (u + 1) * 0.20;
                    const ux = -11.65 - u * 0.38;
                    const uStep = new THREE.Mesh(new THREE.BoxGeometry(0.40, 0.22, 1.24), stCreamMat);
                    uStep.position.set(ux, uh, -15.55);
                    const uRunner = new THREE.Mesh(new THREE.BoxGeometry(0.41, 0.24, 0.44), trimMat);
                    uRunner.position.set(ux, uh + 0.01, -15.55);
                    grp.add(uStep, uRunner);
                }
                const upperRampWall = new THREE.Mesh(new THREE.BoxGeometry(3.25, 0.72, 0.10), stWallMat);
                upperRampWall.rotation.z = -0.46;
                upperRampWall.position.set(-13.0, 3.05, -14.92);
                const topBridge = new THREE.Mesh(new THREE.BoxGeometry(2.6, 0.24, 2.4), verandaMat);
                topBridge.position.set(-15.6, 3.78, -16.2);
                grp.add(upperRampWall, topBridge);

                return grp;
            }

            function addWestDoubleDoorFacade(group, rw, rd, hasWestDoor, withNoticeBoard) {
                const trimMat = new THREE.MeshLambertMaterial({ color: 0x1e293b });
                const whiteMat = new THREE.MeshLambertMaterial({ color: 0xf8fafc, transparent: true, opacity: 0.78 });
                const glassMat = new THREE.MeshLambertMaterial({ color: 0xbae6fd, transparent: true, opacity: 0.30 });
                const curtainMat = new THREE.MeshLambertMaterial({ color: 0x2563eb, transparent: true, opacity: 0.85 });
                const frontZ = rd / 2 - 0.08;

                // Dinding bawah koridor selatan (+Z) + jendela kusen hitam & pintu kaca ganda
                const lowerW = rw - 2.35;
                const lowerWall = new THREE.Mesh(new THREE.BoxGeometry(lowerW, 0.85, 0.12), whiteMat);
                lowerWall.position.set(0.95, 0.675, frontZ);
                const winFrame = new THREE.Mesh(new THREE.BoxGeometry(lowerW, 0.08, 0.14), trimMat);
                winFrame.position.set(0.95, 1.12, frontZ);
                const winGlass = new THREE.Mesh(new THREE.BoxGeometry(lowerW - 0.16, 1.24, 0.06), glassMat);
                winGlass.position.set(0.95, 1.76, frontZ);
                const hdrWall = new THREE.Mesh(new THREE.BoxGeometry(rw, 0.92, 0.12), whiteMat);
                hdrWall.position.set(0, 2.94, frontZ);
                const topLintel = new THREE.Mesh(new THREE.BoxGeometry(rw, 0.48, 0.16), trimMat);
                topLintel.position.set(0, 3.56, frontZ);
                group.add(lowerWall, winFrame, winGlass, hdrWall, topLintel);

                // Pintu kaca ganda kusen aluminium hitam (kiri + daun pintu terbuka)
                const doorL = new THREE.Mesh(new THREE.BoxGeometry(0.95, 2.15, 0.07), glassMat);
                doorL.position.set(-rw / 2 + 0.75, 1.32, frontZ);
                const doorLBar = new THREE.Mesh(new THREE.BoxGeometry(0.95, 0.08, 0.10), trimMat);
                doorLBar.position.set(-rw / 2 + 0.75, 1.25, frontZ);
                const doorROpen = new THREE.Mesh(new THREE.BoxGeometry(0.92, 2.15, 0.07), glassMat);
                doorROpen.rotation.y = -0.85;
                doorROpen.position.set(-rw / 2 + 1.92, 1.32, frontZ + 0.34);
                const doorWarn = new THREE.Mesh(new THREE.BoxGeometry(0.28, 0.30, 0.08), new THREE.MeshBasicMaterial({ color: 0xef4444 }));
                doorWarn.position.set(-rw / 2 + 0.75, 1.75, frontZ + 0.04);
                group.add(doorL, doorLBar, doorROpen, doorWarn);

                [-rw / 2 + 0.14, -rw / 2 + 2.28, rw / 2 - 0.14].forEach(px => {
                    const pil = new THREE.Mesh(new THREE.BoxGeometry(0.20, 3.55, 0.20), trimMat);
                    pil.position.set(px, 1.98, frontZ);
                    group.add(pil);
                });

                if (withNoticeBoard) {
                    const boardFrame = new THREE.Mesh(new THREE.BoxGeometry(0.42, 0.56, 0.04), whiteMat);
                    boardFrame.position.set(-rw / 2 + 2.28, 1.72, frontZ + 0.12);
                    const boardInner = new THREE.Mesh(new THREE.BoxGeometry(0.32, 0.44, 0.05), new THREE.MeshLambertMaterial({ color: 0x94a3b8 }));
                    boardInner.position.set(-rw / 2 + 2.28, 1.72, frontZ + 0.125);
                    group.add(boardFrame, boardInner);
                }

                if (hasWestDoor) {
                    const westTopBar = new THREE.Mesh(new THREE.BoxGeometry(0.16, 0.36, rd), trimMat);
                    westTopBar.position.set(-rw / 2 + 0.08, 3.62, 0);
                    group.add(westTopBar);
                }
            }

            function addWestNorthBackFacade(group, rw, rd, statusMat, isEastRoom, floorNo) {
                const wallH = 3.60;
                const backZ = -rd / 2 + 0.10;
                const pilMat = new THREE.MeshLambertMaterial({ color: 0xf8fafc });
                const darkFrameMat = new THREE.MeshLambertMaterial({ color: 0x1e293b });
                const glassMat = new THREE.MeshLambertMaterial({ color: 0x94a3b8, transparent: true, opacity: 0.36 });
                const curtainMat = new THREE.MeshLambertMaterial({
                    color: isEastRoom ? 0xe2e8f0 : 0x1d4ed8,
                    transparent: true,
                    opacity: 0.85
                });

                // Dinding bawah & ambang atas berjendela di sisi belakang Utara (-Z) seperti foto XI-8 & XI-9
                const lowerWall = new THREE.Mesh(new THREE.BoxGeometry(rw, 1.18, 0.16), statusMat);
                lowerWall.position.set(0, 0.80, backZ);
                const hdrWall = new THREE.Mesh(new THREE.BoxGeometry(rw, 1.14, 0.16), statusMat);
                hdrWall.position.set(0, 3.22, backZ);
                group.add(lowerWall, hdrWall);

                // Pilaster vertikal putih menonjol antar bay jendela
                [-rw / 2 + 0.12, -1.12, 0.92, rw / 2 - 0.12].forEach(px => {
                    const pil = new THREE.Mesh(new THREE.BoxGeometry(0.24, wallH, 0.24), pilMat);
                    pil.position.set(px, wallH / 2 + 0.2, backZ - 0.03);
                    group.add(pil);
                });

                // 3 set jendela horizontal berkusen hitam + gorden putih (kiri/XI-8) atau biru (kanan/XI-9)
                const winCenters = isEastRoom ? [-1.98, -0.05, 1.98] : [-1.98, 0.05, 1.98];
                winCenters.forEach((wx, wi) => {
                    const wWidth = 1.62;
                    const wGlass = new THREE.Mesh(new THREE.BoxGeometry(wWidth, 1.18, 0.06), glassMat);
                    wGlass.position.set(wx, 2.02, backZ);
                    const fTop = new THREE.Mesh(new THREE.BoxGeometry(wWidth + 0.08, 0.07, 0.14), darkFrameMat);
                    fTop.position.set(wx, 2.62, backZ);
                    const fBot = fTop.clone(); fBot.position.y = 1.42;
                    const fL = new THREE.Mesh(new THREE.BoxGeometry(0.07, 1.24, 0.14), darkFrameMat);
                    fL.position.set(wx - wWidth / 2, 2.02, backZ);
                    const fR = fL.clone(); fR.position.x = wx + wWidth / 2;
                    const fMid = new THREE.Mesh(new THREE.BoxGeometry(0.05, 1.20, 0.12), darkFrameMat);
                    fMid.position.set(wx, 2.02, backZ);
                    const curtain = new THREE.Mesh(new THREE.BoxGeometry(0.65, 1.06, 0.06), curtainMat);
                    curtain.position.set(wx + (wi % 2 === 0 ? -0.35 : 0.35), 2.02, backZ + 0.12);
                    group.add(wGlass, fTop, fBot, fL, fR, fMid, curtain);
                });

                // Sepasang jendela kecil horizontal di bagian tengah pemisah XI-8 dan XI-9
                const tinySideX = isEastRoom ? (-rw / 2 + 0.56) : (rw / 2 - 0.56);
                const tinyFrame = new THREE.Mesh(new THREE.BoxGeometry(0.66, 0.36, 0.14), darkFrameMat);
                tinyFrame.position.set(tinySideX, 2.38, backZ);
                const tinyGlass = new THREE.Mesh(new THREE.BoxGeometry(0.56, 0.26, 0.06), glassMat);
                tinyGlass.position.set(tinySideX, 2.38, backZ - 0.02);
                group.add(tinyFrame, tinyGlass);

                // Dak kanopi / lis beton menonjol berwarna gelap pemisah Lantai 1 & Lantai 2 sepanjang sisi belakang (hindari duplikat saat Semua Lt.)
                if (floorNo === 2 || activeFloor === 1) {
                    const ledgeY = floorNo === 2 ? -0.14 : 3.66;
                    const ledgeTop = new THREE.Mesh(new THREE.BoxGeometry(rw + 0.10, 0.14, 0.85), pilMat);
                    ledgeTop.position.set(0, ledgeY, -rd / 2 - 0.34);
                    const ledgeFascia = new THREE.Mesh(new THREE.BoxGeometry(rw + 0.12, 0.26, 0.18), darkFrameMat);
                    ledgeFascia.position.set(0, ledgeY - 0.04, -rd / 2 - 0.72);
                    group.add(ledgeTop, ledgeFascia);
                }
            }

            // Fasad dinding tertutup sisi Selatan (+Z) untuk XI-10, XI-11, dan XII-1 yang menghadap Lapangan Basket: tembok solid putih dengan jendela berkusen gelap
            function addWestSouthWindowWall(group, rw, rd, statusMat, floorNo) {
                const wallH = 3.60;
                const frontZ = rd / 2 - 0.09;
                const solidWhiteMat = viewMode === 'sarana'
                    ? statusMat
                    : new THREE.MeshLambertMaterial({ color: 0xf8fafc });
                const darkFrameMat = new THREE.MeshLambertMaterial({ color: 0x1e293b });
                const glassMat = new THREE.MeshLambertMaterial({ color: 0x334155, transparent: true, opacity: 0.72 });
                const blueSteelMat = new THREE.MeshLambertMaterial({ color: 0x0284c7 });
                const wireMeshMat = new THREE.MeshBasicMaterial({ color: 0x38bdf8, wireframe: true, transparent: true, opacity: 0.42 });

                // Dinding penuh bagian bawah & atas (menutup seluruh area kelas dari luar)
                const lowerWall = new THREE.Mesh(new THREE.BoxGeometry(rw, 1.20, 0.18), solidWhiteMat);
                lowerWall.position.set(0, 0.80, frontZ);
                const hdrWall = new THREE.Mesh(new THREE.BoxGeometry(rw, 1.20, 0.18), solidWhiteMat);
                hdrWall.position.set(0, 3.20, frontZ);
                group.add(lowerWall, hdrWall);

                const winCenters = floorNo === 1 ? [-1.65, 1.65] : [-1.98, 0, 1.98];
                const wWidth = floorNo === 1 ? 2.05 : 1.56;
                const wHeight = 1.20;
                const wMidY = 2.00;

                // Pilar dinding solid di kiri, kanan, dan antar jendela agar tidak ada celah terbuka
                const boundaries = [-rw / 2];
                winCenters.forEach(cx => {
                    boundaries.push(cx - wWidth / 2, cx + wWidth / 2);
                });
                boundaries.push(rw / 2);
                for (let i = 0; i < boundaries.length; i += 2) {
                    const segW = boundaries[i + 1] - boundaries[i];
                    if (segW > 0.04) {
                        const pier = new THREE.Mesh(new THREE.BoxGeometry(segW, wallH, 0.18), solidWhiteMat);
                        pier.position.set((boundaries[i] + boundaries[i + 1]) / 2, wallH / 2 + 0.2, frontZ);
                        group.add(pier);
                    }
                }

                // Pilaster vertikal hitam pemisah bay + jendela berkusen gelap
                [-rw / 2 + 0.12, 0, rw / 2 - 0.12].forEach(px => {
                    if (floorNo === 2 && Math.abs(px) < 0.1) return;
                    const pil = new THREE.Mesh(new THREE.BoxGeometry(0.22, wallH, 0.24), darkFrameMat);
                    pil.position.set(px, wallH / 2 + 0.2, frontZ + 0.03);
                    group.add(pil);
                });

                winCenters.forEach(wx => {
                    const wGlass = new THREE.Mesh(new THREE.BoxGeometry(wWidth, wHeight, 0.08), glassMat);
                    wGlass.position.set(wx, wMidY, frontZ);
                    const fTop = new THREE.Mesh(new THREE.BoxGeometry(wWidth + 0.08, 0.07, 0.16), darkFrameMat);
                    fTop.position.set(wx, wMidY + wHeight / 2, frontZ);
                    const fBot = fTop.clone();
                    fBot.position.y = wMidY - wHeight / 2;
                    const fL = new THREE.Mesh(new THREE.BoxGeometry(0.07, wHeight + 0.06, 0.16), darkFrameMat);
                    fL.position.set(wx - wWidth / 2, wMidY, frontZ);
                    const fR = fL.clone();
                    fR.position.x = wx + wWidth / 2;
                    const fMid = new THREE.Mesh(new THREE.BoxGeometry(0.05, wHeight, 0.12), darkFrameMat);
                    fMid.position.set(wx, wMidY, frontZ);
                    group.add(wGlass, fTop, fBot, fL, fR, fMid);

                    if (floorNo === 1) {
                        const grillFrame = new THREE.Mesh(new THREE.BoxGeometry(wWidth + 0.04, wHeight + 0.04, 0.04), blueSteelMat);
                        grillFrame.position.set(wx, wMidY, frontZ + 0.11);
                        const grillWire = new THREE.Mesh(new THREE.PlaneGeometry(wWidth - 0.06, wHeight - 0.06, 6, 4), wireMeshMat);
                        grillWire.position.set(wx, wMidY, frontZ + 0.14);
                        group.add(grillFrame, grillWire);
                    }
                });

                // Kanopi lis beton gelap pemisah Lantai 1 & Lantai 2 menghadap Lapangan Basket
                if (floorNo === 2 || activeFloor === 1) {
                    const ledgeY = floorNo === 2 ? -0.14 : 3.66;
                    const ledgeTop = new THREE.Mesh(new THREE.BoxGeometry(rw + 0.10, 0.16, 0.72), darkFrameMat);
                    ledgeTop.position.set(0, ledgeY, rd / 2 + 0.30);
                    const ledgeFascia = new THREE.Mesh(new THREE.BoxGeometry(rw + 0.12, 0.28, 0.20), darkFrameMat);
                    ledgeFascia.position.set(0, ledgeY - 0.04, rd / 2 + 0.62);
                    group.add(ledgeTop, ledgeFascia);
                }
            }

            function buildWestWingProps() {
                const grp = new THREE.Group();
                const tileMat = new THREE.MeshLambertMaterial({ color: 0xe2e8f0 });
                const pillarMat = new THREE.MeshLambertMaterial({ color: 0x334155 });
                const whiteMat = new THREE.MeshLambertMaterial({ color: 0xf8fafc });
                const aluMat = new THREE.MeshLambertMaterial({ color: 0x94a3b8 });
                const glassMat = new THREE.MeshLambertMaterial({ color: 0xdbeafe, transparent: true, opacity: 0.40 });
                const goldMat = new THREE.MeshLambertMaterial({ color: 0xfacc15 });

                // Lantai teras keramik Sayap Barat (depan & lorong tengah antara XII-3/XII-2 dan UKS/XII-1)
                const midAlley = new THREE.Mesh(new THREE.BoxGeometry(15.6, 0.16, 2.5), tileMat);
                midAlley.position.set(-23.4, 0.08, 2.0);
                const westApron = new THREE.Mesh(new THREE.BoxGeometry(2.0, 0.16, 14.0), tileMat);
                westApron.position.set(-30.5, 0.08, 2.0);
                grp.add(midAlley, westApron);

                // Tiang teras Sayap Barat
                [-4.5, -0.5, 3.0, 6.2, 8.6].forEach(pz => {
                    const col = new THREE.Mesh(new THREE.BoxGeometry(0.28, 3.25, 0.28), pillarMat);
                    col.position.set(-31.2, 1.62, pz);
                    grp.add(col);
                });

                // 2 Lemari Kaca Piala Prestasi dipisahkan tiang gelap (persis sisi kanan foto XII-3 & XII-2)
                const midPillar = new THREE.Mesh(new THREE.BoxGeometry(0.32, 3.20, 0.32), pillarMat);
                midPillar.position.set(-25.8, 1.60, 2.85);
                grp.add(midPillar);

                [-27.5, -24.1].forEach(cx => {
                    const cab = new THREE.Group();
                    cab.position.set(cx, 0.16, 2.80);
                    const stand = new THREE.Mesh(new THREE.BoxGeometry(1.55, 0.58, 0.52), whiteMat);
                    stand.position.y = 0.29;
                    const glassBox = new THREE.Mesh(new THREE.BoxGeometry(1.55, 1.55, 0.52), glassMat);
                    glassBox.position.y = 1.35;
                    const frameTop = new THREE.Mesh(new THREE.BoxGeometry(1.60, 0.08, 0.56), aluMat);
                    frameTop.position.y = 2.14;
                    const shelfMid = new THREE.Mesh(new THREE.BoxGeometry(1.50, 0.04, 0.48), aluMat);
                    shelfMid.position.y = 1.32;
                    cab.add(stand, glassBox, frameTop, shelfMid);

                    // Deretan piala emas di rak atas & bawah
                    [-0.50, -0.18, 0.16, 0.48].forEach(tx => {
                        [0.76, 1.48].forEach(ty => {
                            const cup = new THREE.Mesh(new THREE.ConeGeometry(0.09, 0.28, 8), goldMat);
                            cup.rotation.x = Math.PI;
                            cup.position.set(tx, ty, 0);
                            cab.add(cup);
                        });
                    });
                    grp.add(cab);
                });

                // Rak sepatu besi & sepatu siswa di depan pintu XII-3 & XII-2
                [-26.2, -19.2].forEach(sx => {
                    const rack = new THREE.Mesh(new THREE.BoxGeometry(0.62, 0.95, 0.28), pillarMat);
                    rack.position.set(sx + 1.45, 0.62, 0.95);
                    grp.add(rack);
                    [-0.2, 0.05, 0.3].forEach(dx => {
                        const shoe = new THREE.Mesh(new THREE.BoxGeometry(0.14, 0.08, 0.22), pillarMat);
                        shoe.position.set(sx - 1.5 + dx, 0.20, 1.02);
                        grp.add(shoe);
                    });
                });

                // Trotoar beton belakang XII-3 & XII-2 (-Z = -5.2) + pot tanaman hias (seperti bagian bawah foto belakang XI-8/XI-9)
                const backApron = new THREE.Mesh(new THREE.BoxGeometry(14.2, 0.12, 1.15), tileMat);
                backApron.position.set(-22.5, 0.06, -5.32);
                grp.add(backApron);
                [-26.2, -23.0, -21.2, -17.8].forEach((px, pi) => {
                    const pot = new THREE.Mesh(new THREE.CylinderGeometry(0.14, 0.11, 0.26, 8), new THREE.MeshLambertMaterial({ color: 0x451a03 }));
                    pot.position.set(px, 0.25, -5.05);
                    const plant = new THREE.Mesh(
                        new THREE.DodecahedronGeometry(0.24, 0),
                        new THREE.MeshLambertMaterial({ color: pi % 2 === 0 ? 0x15803d : 0x4d7c0f })
                    );
                    plant.position.set(px, 0.56, -5.05);
                    grp.add(pot, plant);
                });

                return grp;
            }

            // Lorong Penghubung Lantai 2 antara XI-9 / XI-8 (z = -2) dan XI-10 / XI-11 (z = +6)
            function buildWestCorridorL2Props() {
                const grp = new THREE.Group();
                const tileMat = new THREE.MeshLambertMaterial({ color: 0xf1f5f9 });
                const whiteMat = new THREE.MeshLambertMaterial({ color: 0xf8fafc });
                const greyMat = new THREE.MeshLambertMaterial({ color: 0x475569 });
                const darkMat = new THREE.MeshLambertMaterial({ color: 0x1e293b });
                const redTrimMat = new THREE.MeshLambertMaterial({ color: 0xb91c1c });
                const doorGlassMat = new THREE.MeshLambertMaterial({ color: 0x93c5fd, transparent: true, opacity: 0.45 });
                const doorWoodMat = new THREE.MeshLambertMaterial({ color: 0x7c2d12 });
                const baseY = 3.8;
                const midX = -22.5;
                const midZ = 2.0;

                // Dek lantai keramik lorong Lantai 2 selebar penuh bangunan Barat (x = -29.6 .. -15.4, z = 0.65 .. 3.35)
                const corrFloor = new THREE.Mesh(new THREE.BoxGeometry(14.2, 0.22, 2.75), tileMat);
                corrFloor.position.set(midX, baseY + 0.11, midZ);
                corrFloor.receiveShadow = true;
                grp.add(corrFloor);

                // Parapet pembatas ujung Barat & sisi non-jembatan di ujung Timur lorong
                const westEndWall = new THREE.Mesh(new THREE.BoxGeometry(0.18, 0.92, 2.68), whiteMat);
                westEndWall.position.set(-29.45, baseY + 0.66, midZ);
                const westEndCap = new THREE.Mesh(new THREE.BoxGeometry(0.24, 0.08, 2.74), redTrimMat);
                westEndCap.position.set(-29.45, baseY + 1.15, midZ);
                const eastStubWall = new THREE.Mesh(new THREE.BoxGeometry(0.18, 0.92, 0.95), whiteMat);
                eastStubWall.position.set(-15.55, baseY + 0.66, 2.88);
                const eastStubCap = new THREE.Mesh(new THREE.BoxGeometry(0.24, 0.08, 0.98), redTrimMat);
                eastStubCap.position.set(-15.55, baseY + 1.15, 2.88);
                grp.add(westEndWall, westEndCap, eastStubWall, eastStubCap);

                // Tiang struktur Lantai 2 & balok melintang atas (menopang lorong tanpa menghalangi view saat Buka Atap)
                [-29.45, -22.5, -15.55].forEach(cx => {
                    [0.90, 3.10].forEach(cz => {
                        const colL2 = new THREE.Mesh(new THREE.BoxGeometry(0.26, 3.25, 0.26), greyMat);
                        colL2.position.set(cx, baseY + 1.72, cz);
                        grp.add(colL2);
                        // Tiang penopang dari Lantai 1 ke dek lorong Lantai 2
                        const colL1 = new THREE.Mesh(new THREE.BoxGeometry(0.26, 3.80, 0.26), greyMat);
                        colL1.position.set(cx, 1.90, cz);
                        grp.add(colL1);
                    });
                    const crossBeam = new THREE.Mesh(new THREE.BoxGeometry(0.24, 0.24, 2.76), greyMat);
                    crossBeam.position.set(cx, baseY + 3.28, midZ);
                    const beamTrim = new THREE.Mesh(new THREE.BoxGeometry(0.26, 0.06, 2.78), redTrimMat);
                    beamTrim.position.set(cx, baseY + 3.41, midZ);
                    grp.add(crossBeam, beamTrim);
                });

                // Balok longitudinal kiri-kanan atas lorong (z = 0.90 & z = 3.10)
                [0.90, 3.10].forEach(bz => {
                    const longBeam = new THREE.Mesh(new THREE.BoxGeometry(14.1, 0.22, 0.22), darkMat);
                    longBeam.position.set(midX, baseY + 3.30, bz);
                    grp.add(longBeam);
                });

                // Kusen & pintu akses XI-10 (-26) serta XI-11 (-19) menghadap ke lorong Lantai 2 (z = 3.25)
                [-26.0, -19.0].forEach(dx => {
                    const frame = new THREE.Mesh(new THREE.BoxGeometry(1.55, 2.18, 0.24), darkMat);
                    frame.position.set(dx, baseY + 1.29, 3.26);
                    const door = new THREE.Mesh(new THREE.BoxGeometry(1.32, 2.02, 0.26), doorWoodMat);
                    door.position.set(dx, baseY + 1.22, 3.26);
                    const winSide = new THREE.Mesh(new THREE.BoxGeometry(1.65, 1.05, 0.25), doorGlassMat);
                    winSide.position.set(dx + 1.85, baseY + 1.68, 3.26);
                    grp.add(frame, door, winSide);
                });

                // Lampu plafon lorong & pot tanaman hias sudut lorong Lantai 2
                [-26.0, -22.5, -19.0].forEach(lx => {
                    const lamp = new THREE.Mesh(new THREE.SphereGeometry(0.09, 8, 8), new THREE.MeshBasicMaterial({ color: 0xfef08a }));
                    lamp.position.set(lx, baseY + 3.25, midZ);
                    grp.add(lamp);
                });
                [[-28.9, 1.35], [-16.1, 2.65]].forEach(([px, pz]) => {
                    const pot = new THREE.Mesh(new THREE.CylinderGeometry(0.16, 0.12, 0.28, 8), new THREE.MeshLambertMaterial({ color: 0x78350f }));
                    pot.position.set(px, baseY + 0.36, pz);
                    const leaf = new THREE.Mesh(new THREE.DodecahedronGeometry(0.24, 0), new THREE.MeshLambertMaterial({ color: 0x16a34a }));
                    leaf.position.set(px, baseY + 0.65, pz);
                    grp.add(pot, leaf);
                });

                return grp;
            }

            function buildNorthSouthVerandaProps() {
                const grp = new THREE.Group();
                const tileMat = new THREE.MeshLambertMaterial({ color: 0xf8fafc });
                const trimMat = new THREE.MeshLambertMaterial({ color: 0x1e293b });
                const roofRedMat = new THREE.MeshLambertMaterial({ color: 0xb91c1c });
                const potMat = new THREE.MeshLambertMaterial({ color: 0xf1f5f9 });
                const shrubMat = new THREE.MeshLambertMaterial({ color: 0x84cc16 });
                const deepLeafMat = new THREE.MeshLambertMaterial({ color: 0x15803d });
                const gardenSoilMat = new THREE.MeshLambertMaterial({ color: 0x4d7c0f });

                // Teras keramik putih & lis rendah sepanjang XII-4, XII-5, XII-6, XII-7, X-1, X-2 (z = -16.25 .. -14.85)
                const verandaFloor = new THREE.Mesh(new THREE.BoxGeometry(45.5, 0.26, 1.40), tileMat);
                verandaFloor.position.set(-9.0, 0.13, -15.55);
                grp.add(verandaFloor);

                // Tembok rendah berkeramik putih di tepi depan teras
                for (let px = -30.5; px <= 12.5; px += 7.0) {
                    const lowCurb = new THREE.Mesh(new THREE.BoxGeometry(4.2, 0.26, 0.18), tileMat);
                    lowCurb.position.set(px + 1.0, 0.39, -14.92);
                    grp.add(lowCurb);
                }

                // Kolom persegi hitam teras & dek balkon abu-abu gelap lantai 2 menyatu mulus (y = 0 .. 3.80)
                const topBeam = new THREE.Mesh(new THREE.BoxGeometry(45.5, 0.34, 0.30), trimMat);
                topBeam.position.set(-9.0, 3.55, -14.95);
                const roofLip = new THREE.Mesh(new THREE.BoxGeometry(45.5, 0.30, 1.55), new THREE.MeshLambertMaterial({ color: 0x334155 }));
                roofLip.position.set(-9.0, 3.66, -15.55);
                grp.add(topBeam, roofLip);

                for (let cx = -31.2; cx <= 13.4; cx += 3.5) {
                    if (cx > -2.5 && cx < -0.5) continue;
                    const col = new THREE.Mesh(new THREE.BoxGeometry(0.32, 3.55, 0.32), trimMat);
                    col.position.set(cx, 1.85, -14.95);
                    grp.add(col);
                }

                // Taman hijau & barisan pot keramik putih dengan tanaman hias kuning-hijau sepanjang teras (z = -14.5 .. -13.5)
                const lawnStrip = new THREE.Mesh(new THREE.BoxGeometry(45.0, 0.06, 1.45), gardenSoilMat);
                lawnStrip.position.set(-9.0, 0.03, -14.05);
                grp.add(lawnStrip);

                for (let gz = 0, gx = -30.5; gx <= 12.5; gx += 1.65, gz++) {
                    if (gx > -2.8 && gx < -0.2) continue;
                    const pot = new THREE.Mesh(new THREE.CylinderGeometry(0.18, 0.14, 0.36, 8), potMat);
                    pot.position.set(gx, 0.20, -14.48);
                    const plant = new THREE.Mesh(
                        new THREE.DodecahedronGeometry(0.34, 0),
                        gz % 2 === 0 ? shrubMat : deepLeafMat
                    );
                    plant.position.set(gx, 0.56, -14.48);
                    grp.add(pot, plant);
                }

                // 2 Mobil terparkir di pelataran depan Lab. Kimia / XII-4 / XII-5 (1 sedan hitam & 1 merah)
                const wGeo = new THREE.CylinderGeometry(0.24, 0.24, 0.16, 10);
                [
                    { x: -23.6, z: -11.3, col: 0x1e293b, rot: -0.08 },
                    { x: -19.8, z: -11.3, col: 0xb91c1c, rot: -0.05 }
                ].forEach(cSpec => {
                    const car = new THREE.Group();
                    car.position.set(cSpec.x, 0.04, cSpec.z);
                    car.rotation.y = cSpec.rot;
                    const cBody = new THREE.Mesh(new THREE.BoxGeometry(2.75, 0.58, 1.32), new THREE.MeshLambertMaterial({ color: cSpec.col }));
                    cBody.position.y = 0.52;
                    const cCab = new THREE.Mesh(new THREE.BoxGeometry(1.55, 0.48, 1.22), new THREE.MeshLambertMaterial({ color: cSpec.col }));
                    cCab.position.set(-0.15, 1.02, 0);
                    const cGlass = new THREE.Mesh(new THREE.BoxGeometry(1.38, 0.36, 1.26), trimMat);
                    cGlass.position.set(-0.15, 1.02, 0);
                    [[-0.85, -0.64], [-0.85, 0.64], [0.85, -0.64], [0.85, 0.64]].forEach(wp => {
                        const wh = new THREE.Mesh(wGeo, trimMat);
                        wh.rotation.x = Math.PI / 2;
                        wh.position.set(wp[0], 0.24, wp[1]);
                        car.add(wh);
                    });
                    car.add(cBody, cCab, cGlass);
                    grp.add(car);
                });

                return grp;
            }

            function buildNorthSouthBalconyL2Props() {
                const grp = new THREE.Group();
                const whiteMat = new THREE.MeshLambertMaterial({ color: 0xf8fafc });
                const trimMat = new THREE.MeshLambertMaterial({ color: 0x1e293b });
                const fasciaMat = new THREE.MeshLambertMaterial({ color: 0x475569 });
                const baseY = 3.8;

                // Balkon lantai 2 sepanjang sayap Utara: Lab. Kimia (-28), Lab. Komputer (-17.5), XI-7 (-4), XI-6 (3), s/d Lab. Biologi (10)
                const redTrimMat = new THREE.MeshLambertMaterial({ color: 0xb91c1c });
                const creamWallMat = new THREE.MeshLambertMaterial({ color: 0xf1ede4 });
                const balFloor = new THREE.Mesh(new THREE.BoxGeometry(45.3, 0.22, 1.45), creamWallMat);
                balFloor.position.set(-9.0, baseY + 0.11, -15.55);
                // Parapet dibagi 3 segmen agar terbuka di mulut lorong ke Lab. Multimedia (-11.48..-10.04) dan lorong ke WC (-3.94..-2.86)
                const parapetWest = new THREE.Mesh(new THREE.BoxGeometry(20.15, 0.82, 0.16), whiteMat);
                parapetWest.position.set(-21.56, baseY + 0.62, -14.90);
                const parapetMid = new THREE.Mesh(new THREE.BoxGeometry(6.10, 0.82, 0.16), whiteMat);
                parapetMid.position.set(-6.99, baseY + 0.62, -14.90);
                const parapetEast = new THREE.Mesh(new THREE.BoxGeometry(16.52, 0.86, 0.16), whiteMat);
                parapetEast.position.set(5.40, baseY + 0.64, -14.90);
                // Topi merah parapet balkon sisi Timur (depan XI-6 & Lab. Biologi) + dinding ujung Timur balkon
                const parapetEastCap = new THREE.Mesh(new THREE.BoxGeometry(14.20, 0.08, 0.22), redTrimMat);
                parapetEastCap.position.set(6.55, baseY + 1.09, -14.90);
                const eastEndWall = new THREE.Mesh(new THREE.BoxGeometry(0.16, 0.86, 1.45), whiteMat);
                eastEndWall.position.set(13.58, baseY + 0.64, -15.55);
                const eastEndCap = new THREE.Mesh(new THREE.BoxGeometry(0.22, 0.08, 1.48), redTrimMat);
                eastEndCap.position.set(13.58, baseY + 1.09, -15.55);
                const eastEndPlaque = new THREE.Mesh(new THREE.BoxGeometry(0.05, 0.42, 0.48), trimMat);
                eastEndPlaque.position.set(13.48, baseY + 0.72, -15.55);
                const endBench = new THREE.Mesh(new THREE.BoxGeometry(0.42, 0.44, 0.75), new THREE.MeshLambertMaterial({ color: 0x7c2d12 }));
                endBench.position.set(13.15, baseY + 0.44, -15.85);
                // Lis atap abu-abu gelap lantai 2 menonjol ke luar
                const upperFascia = new THREE.Mesh(new THREE.BoxGeometry(45.5, 0.34, 1.65), fasciaMat);
                upperFascia.position.set(-9.0, baseY + 3.48, -15.55);
                grp.add(balFloor, parapetWest, parapetMid, parapetEast, parapetEastCap, eastEndWall, eastEndCap, eastEndPlaque, endBench, upperFascia);

                // Barisan tiang persegi lantai 2 sepanjang balkon Utara + plint merah di bagian XI-6 / Lab. Biologi
                for (let cx = -31.2; cx <= 13.6; cx += 4.2) {
                    if ((cx > -11.4 && cx < -10.1) || (cx > -4.05 && cx < -2.75)) continue;
                    const useGreyCol = cx >= -0.5;
                    const col = new THREE.Mesh(new THREE.BoxGeometry(0.28, 3.60, 0.28), useGreyCol ? fasciaMat : trimMat);
                    col.position.set(cx, baseY + 1.90, -14.95);
                    grp.add(col);
                    if (useGreyCol) {
                        const redPlinth = new THREE.Mesh(new THREE.BoxGeometry(0.36, 0.10, 0.36), redTrimMat);
                        redPlinth.position.set(cx, baseY + 1.10, -14.95);
                        grp.add(redPlinth);
                    }
                }
                const endCol = new THREE.Mesh(new THREE.BoxGeometry(0.28, 3.60, 0.28), fasciaMat);
                endCol.position.set(13.52, baseY + 1.90, -14.95);
                const endPlinth = new THREE.Mesh(new THREE.BoxGeometry(0.36, 0.10, 0.36), redTrimMat);
                endPlinth.position.set(13.52, baseY + 1.10, -14.95);
                grp.add(endCol, endPlinth);
                const toa = new THREE.Mesh(new THREE.ConeGeometry(0.18, 0.32, 10), whiteMat);
                toa.rotation.z = -Math.PI / 4;
                toa.position.set(-30.9, baseY + 2.85, -14.85);
                const balPot = new THREE.Mesh(new THREE.CylinderGeometry(0.14, 0.10, 0.28, 8), new THREE.MeshLambertMaterial({ color: 0x78350f }));
                balPot.position.set(-30.2, baseY + 1.15, -14.90);
                const balFlower = new THREE.Mesh(new THREE.DodecahedronGeometry(0.20, 0), new THREE.MeshLambertMaterial({ color: 0xea580c }));
                balFlower.position.set(-30.2, baseY + 1.42, -14.90);
                grp.add(toa, balPot, balFlower);

                return grp;
            }

            function buildNorthCorridorL2Props() {
                const grp = new THREE.Group();
                const whiteMat = new THREE.MeshLambertMaterial({ color: 0xf8fafc });
                const creamFloorMat = new THREE.MeshLambertMaterial({ color: 0xf1ede4 });
                const redTrimMat = new THREE.MeshLambertMaterial({ color: 0xb91c1c });
                const fasciaMat = new THREE.MeshLambertMaterial({ color: 0x475569 });
                const trimMat = new THREE.MeshLambertMaterial({ color: 0x1e293b });
                const baseY = 3.8;

                // 1. Selasar / balkon lantai 2 sepanjang barisan Utara (Ruang BP/BK, XI-1 s/d XI-5) + akses sambungan Timur ke WC Utara Lt. 2
                const northBalFloor = new THREE.Mesh(new THREE.BoxGeometry(46.10, 0.22, 1.75), creamFloorMat);
                northBalFloor.position.set(-8.45, baseY + 0.11, -24.375);
                const northUpperFascia = new THREE.Mesh(new THREE.BoxGeometry(46.30, 0.32, 1.90), fasciaMat);
                northUpperFascia.position.set(-8.45, baseY + 3.48, -24.375);
                grp.add(northBalFloor, northUpperFascia);

                // Parapet Selatan selasar Utara (terbuka di mulut jembatan lorong x = -10.1..-7.9 dan x = 5.3..7.7, nyambung ke akses WC Utara Lt. 2)
                [
                    [-31.50, -10.10],
                    [-7.90, 5.30],
                    [7.70, 14.58]
                ].forEach(([xStart, xEnd]) => {
                    const segW = xEnd - xStart;
                    const cx = (xStart + xEnd) / 2;
                    const wall = new THREE.Mesh(new THREE.BoxGeometry(segW, 0.86, 0.16), whiteMat);
                    wall.position.set(cx, baseY + 0.64, -23.56);
                    const cap = new THREE.Mesh(new THREE.BoxGeometry(segW + 0.04, 0.08, 0.22), redTrimMat);
                    cap.position.set(cx, baseY + 1.09, -23.56);
                    grp.add(wall, cap);
                });

                // Penutup ujung Barat (-31.42 sebelum Gerbang Utama +1m) serta pengaman lorong sambungan XI-5 -> WC Utara Lt. 2 (x = 13.5..14.58)
                const westEndWall = new THREE.Mesh(new THREE.BoxGeometry(0.16, 0.86, 1.75), whiteMat);
                westEndWall.position.set(-31.42, baseY + 0.64, -24.375);
                const westEndCap = new THREE.Mesh(new THREE.BoxGeometry(0.22, 0.08, 1.80), redTrimMat);
                westEndCap.position.set(-31.42, baseY + 1.09, -24.375);
                const wcLinkNorthWall = new THREE.Mesh(new THREE.BoxGeometry(1.10, 0.86, 0.16), whiteMat);
                wcLinkNorthWall.position.set(14.03, baseY + 0.64, -25.20);
                const wcLinkNorthCap = new THREE.Mesh(new THREE.BoxGeometry(1.14, 0.08, 0.22), redTrimMat);
                wcLinkNorthCap.position.set(14.03, baseY + 1.09, -25.20);
                const wcLinkEastSouthWall = new THREE.Mesh(new THREE.BoxGeometry(0.16, 0.86, 0.60), whiteMat);
                wcLinkEastSouthWall.position.set(14.52, baseY + 0.64, -23.80);
                const wcLinkEastSouthCap = new THREE.Mesh(new THREE.BoxGeometry(0.22, 0.08, 0.64), redTrimMat);
                wcLinkEastSouthCap.position.set(14.52, baseY + 1.09, -23.80);
                grp.add(westEndWall, westEndCap, wcLinkNorthWall, wcLinkNorthCap, wcLinkEastSouthWall, wcLinkEastSouthCap);

                // Barisan tiang selasar lantai 2 barisan Utara
                for (let cx = -31.2; cx <= 13.4; cx += 3.5) {
                    if ((cx > -10.05 && cx < -7.95) || (cx > 5.35 && cx < 7.65)) continue;
                    const col = new THREE.Mesh(new THREE.BoxGeometry(0.28, 3.60, 0.28), fasciaMat);
                    col.position.set(cx, baseY + 1.90, -23.62);
                    const plinth = new THREE.Mesh(new THREE.BoxGeometry(0.36, 0.10, 0.36), redTrimMat);
                    plinth.position.set(cx, baseY + 1.10, -23.62);
                    grp.add(col, plinth);
                }
                const eastEndCol = new THREE.Mesh(new THREE.BoxGeometry(0.28, 3.60, 0.28), fasciaMat);
                eastEndCol.position.set(14.50, baseY + 1.90, -23.62);
                const eastEndPlinth = new THREE.Mesh(new THREE.BoxGeometry(0.36, 0.10, 0.36), redTrimMat);
                eastEndPlinth.position.set(14.50, baseY + 1.10, -23.62);
                grp.add(eastEndCol, eastEndPlinth);

                // 2. Jembatan lorong lantai 2 langsung di tengah antara XI-4 / XI-5 dan XI-6 / Lab. Biologi (x = 5.3 .. 7.7)
                const eastBridgeFloor = new THREE.Mesh(new THREE.BoxGeometry(2.40, 0.22, 1.24), creamFloorMat);
                eastBridgeFloor.position.set(6.50, baseY + 0.11, -22.95);
                grp.add(eastBridgeFloor);
                [5.38, 7.62].forEach(bx => {
                    const sideWall = new THREE.Mesh(new THREE.BoxGeometry(0.16, 0.86, 1.24), whiteMat);
                    sideWall.position.set(bx, baseY + 0.64, -22.95);
                    const sideCap = new THREE.Mesh(new THREE.BoxGeometry(0.22, 0.08, 1.28), redTrimMat);
                    sideCap.position.set(bx, baseY + 1.09, -22.95);
                    const beamTop = new THREE.Mesh(new THREE.BoxGeometry(0.26, 0.32, 1.32), fasciaMat);
                    beamTop.position.set(bx, baseY + 3.48, -22.95);
                    const supportPil = new THREE.Mesh(new THREE.BoxGeometry(0.26, 3.80, 0.26), trimMat);
                    supportPil.position.set(bx, 1.90, -22.52);
                    grp.add(sideWall, sideCap, beamTop, supportPil);
                    [-23.50, -22.52].forEach(bz => {
                        const bCol = new THREE.Mesh(new THREE.BoxGeometry(0.28, 3.60, 0.28), fasciaMat);
                        bCol.position.set(bx, baseY + 1.90, bz);
                        const bPlinth = new THREE.Mesh(new THREE.BoxGeometry(0.36, 0.10, 0.36), redTrimMat);
                        bPlinth.position.set(bx, baseY + 1.10, bz);
                        grp.add(bCol, bPlinth);
                    });
                });

                // 3. Lorong penghubung utama Utara-Selatan lantai 2 di celah Lab. Komputer & XI-7 (x = -10.1 .. -7.9, z = -23.55 .. -15.55)
                const mainBridgeFloor = new THREE.Mesh(new THREE.BoxGeometry(2.20, 0.22, 8.05), creamFloorMat);
                mainBridgeFloor.position.set(-9.0, baseY + 0.11, -19.55);
                grp.add(mainBridgeFloor);
                [-10.02, -7.98].forEach(bx => {
                    const sideWall = new THREE.Mesh(new THREE.BoxGeometry(0.16, 0.86, 7.50), whiteMat);
                    sideWall.position.set(bx, baseY + 0.64, -19.80);
                    const sideCap = new THREE.Mesh(new THREE.BoxGeometry(0.22, 0.08, 7.55), redTrimMat);
                    sideCap.position.set(bx, baseY + 1.09, -19.80);
                    const beamTop = new THREE.Mesh(new THREE.BoxGeometry(0.26, 0.32, 8.15), fasciaMat);
                    beamTop.position.set(bx, baseY + 3.48, -19.55);
                    const supportPil = new THREE.Mesh(new THREE.BoxGeometry(0.26, 3.80, 0.26), trimMat);
                    supportPil.position.set(bx, 1.90, -22.52);
                    grp.add(sideWall, sideCap, beamTop, supportPil);
                    [-23.50, -21.0, -18.5, -16.25].forEach(bz => {
                        const bCol = new THREE.Mesh(new THREE.BoxGeometry(0.28, 3.60, 0.28), fasciaMat);
                        bCol.position.set(bx, baseY + 1.90, bz);
                        const bPlinth = new THREE.Mesh(new THREE.BoxGeometry(0.36, 0.10, 0.36), redTrimMat);
                        bPlinth.position.set(bx, baseY + 1.10, bz);
                        grp.add(bCol, bPlinth);
                    });
                });

                return grp;
            }

            function buildKantinOutdoorProps() {
                const grp = new THREE.Group();
                const paveMat = new THREE.MeshLambertMaterial({ color: 0xe2e8f0 });
                const curbMat = new THREE.MeshLambertMaterial({ color: 0x94a3b8 });
                const frameMat = new THREE.MeshLambertMaterial({ color: 0x1e293b });
                const roofMat = new THREE.MeshLambertMaterial({ color: 0x334155 });
                const woodMat = new THREE.MeshLambertMaterial({ color: 0xb45309 });
                const counterMat = new THREE.MeshLambertMaterial({ color: 0xd97706 });
                const whiteMat = new THREE.MeshLambertMaterial({ color: 0xf8fafc });
                const innerBoothMat = new THREE.MeshLambertMaterial({ color: 0x0f172a });
                const glassMat = new THREE.MeshLambertMaterial({ color: 0xbae6fd, transparent: true, opacity: 0.48 });

                // 1. Pelataran paving kantin outdoor tepat di depan kelas X-1 & X-2 (x = 2.9 .. 15.1, z = -12.7 .. -3.9)
                const patio = new THREE.Mesh(new THREE.BoxGeometry(12.2, 0.08, 8.8), paveMat);
                patio.position.set(9.0, 0.04, -8.3);
                patio.receiveShadow = true;
                grp.add(patio);

                const curbFront = new THREE.Mesh(new THREE.BoxGeometry(12.3, 0.10, 0.14), curbMat);
                curbFront.position.set(9.0, 0.05, -12.7);
                const curbBack = new THREE.Mesh(new THREE.BoxGeometry(12.3, 0.10, 0.14), curbMat);
                curbBack.position.set(9.0, 0.05, -3.9);
                grp.add(curbFront, curbBack);

                // 2. Deretan 4 container pedagang di sisi Selatan (z = -5.0) menghadap Utara (-Z) ke area meja & kelas X-1/X-2
                const boothSpecs = [
                    { x: 4.4,  col: 0xea580c, sign: 0xfef08a },
                    { x: 7.3,  col: 0x0284c7, sign: 0xf8fafc },
                    { x: 10.2, col: 0x16a34a, sign: 0xfef08a },
                    { x: 13.1, col: 0xdc2626, sign: 0xf8fafc }
                ];
                boothSpecs.forEach(spec => {
                    const booth = new THREE.Group();
                    booth.position.set(spec.x, 0.08, -5.0);
                    const bodyMat = new THREE.MeshLambertMaterial({ color: spec.col });

                    // Bodi container, atap baja bergelombang, dan dinding belakang/samping
                    const backWall = new THREE.Mesh(new THREE.BoxGeometry(2.35, 2.38, 0.16), bodyMat);
                    backWall.position.set(0, 1.24, 0.78);
                    const leftWall = new THREE.Mesh(new THREE.BoxGeometry(0.14, 2.38, 1.72), bodyMat);
                    leftWall.position.set(-1.10, 1.24, 0);
                    const rightWall = new THREE.Mesh(new THREE.BoxGeometry(0.14, 2.38, 1.72), bodyMat);
                    rightWall.position.set(1.10, 1.24, 0);
                    const lowerFront = new THREE.Mesh(new THREE.BoxGeometry(2.35, 0.92, 0.16), bodyMat);
                    lowerFront.position.set(0, 0.51, -0.78);
                    const upperHeader = new THREE.Mesh(new THREE.BoxGeometry(2.35, 0.44, 0.18), bodyMat);
                    upperHeader.position.set(0, 2.21, -0.78);
                    const roofTop = new THREE.Mesh(new THREE.BoxGeometry(2.46, 0.12, 1.84), roofMat);
                    roofTop.position.set(0, 2.48, 0);
                    const interiorBack = new THREE.Mesh(new THREE.BoxGeometry(2.04, 1.28, 0.08), innerBoothMat);
                    interiorBack.position.set(0, 1.45, 0.66);
                    booth.add(backWall, leftWall, rightWall, lowerFront, upperHeader, roofTop, interiorBack);

                    // Papan nama menu di atas bukaan jendela container
                    const signBoard = new THREE.Mesh(
                        new THREE.BoxGeometry(1.75, 0.26, 0.06),
                        new THREE.MeshLambertMaterial({ color: spec.sign })
                    );
                    signBoard.position.set(0, 2.22, -0.89);
                    booth.add(signBoard);

                    // Kanopi lipat terbuka di depan + meja saji kayu + etalase jajanan
                    const awning = new THREE.Mesh(new THREE.BoxGeometry(2.26, 0.07, 0.85), bodyMat);
                    awning.position.set(0, 2.06, -1.18);
                    awning.rotation.x = 0.24;
                    const counterTop = new THREE.Mesh(new THREE.BoxGeometry(2.22, 0.08, 0.44), counterMat);
                    counterTop.position.set(0, 0.97, -0.96);
                    const etalase = new THREE.Mesh(new THREE.BoxGeometry(0.65, 0.34, 0.28), glassMat);
                    etalase.position.set(-0.55, 1.18, -0.92);
                    const drinkJar = new THREE.Mesh(new THREE.CylinderGeometry(0.11, 0.11, 0.28, 8), new THREE.MeshLambertMaterial({ color: 0xfacc15 }));
                    drinkJar.position.set(0.55, 1.15, -0.92);
                    booth.add(awning, counterTop, etalase, drinkJar);

                    // 2 kursi bar di depan counter pedagang
                    [-0.48, 0.48].forEach(sx => {
                        const stoolSeat = new THREE.Mesh(new THREE.CylinderGeometry(0.15, 0.15, 0.06, 8), frameMat);
                        stoolSeat.position.set(sx, 0.56, -1.35);
                        const stoolLeg = new THREE.Mesh(new THREE.CylinderGeometry(0.04, 0.05, 0.54, 6), roofMat);
                        stoolLeg.position.set(sx, 0.27, -1.35);
                        booth.add(stoolSeat, stoolLeg);
                    });

                    // Rusuk vertikal kontainer (efek plat bergelombang samping)
                    [-0.55, 0, 0.55].forEach(rz => {
                        const ribL = new THREE.Mesh(new THREE.BoxGeometry(0.04, 2.22, 0.08), frameMat);
                        ribL.position.set(-1.18, 1.24, rz);
                        const ribR = new THREE.Mesh(new THREE.BoxGeometry(0.04, 2.22, 0.08), frameMat);
                        ribR.position.set(1.18, 1.24, rz);
                        booth.add(ribL, ribR);
                    });

                    grp.add(booth);
                });

                // 3. 6 Set meja makan kantin outdoor + bangku panjang & payung warna-warni (2 baris x 3 kolom di depan X-1 & X-2)
                const umbrellaColors = [0xdc2626, 0x2563eb, 0xd97706, 0x16a34a, 0x0284c7, 0xea580c];
                const tablePositions = [
                    { x: 4.8,  z: -11.0 },
                    { x: 8.8,  z: -11.0 },
                    { x: 12.8, z: -11.0 },
                    { x: 4.8,  z: -8.3  },
                    { x: 8.8,  z: -8.3  },
                    { x: 12.8, z: -8.3  }
                ];
                tablePositions.forEach((tp, ti) => {
                    const setGrp = new THREE.Group();
                    setGrp.position.set(tp.x, 0.08, tp.z);

                    // Meja kayu & rangka kaki besi
                    const tTop = new THREE.Mesh(new THREE.BoxGeometry(1.70, 0.08, 0.85), woodMat);
                    tTop.position.y = 0.72;
                    tTop.castShadow = true;
                    setGrp.add(tTop);
                    [-0.68, 0.68].forEach(lx => {
                        [-0.32, 0.32].forEach(lz => {
                            const leg = new THREE.Mesh(new THREE.BoxGeometry(0.06, 0.70, 0.06), frameMat);
                            leg.position.set(lx, 0.35, lz);
                            setGrp.add(leg);
                        });
                    });

                    // 2 Bangku panjang (Utara & Selatan meja)
                    [-0.60, 0.60].forEach(bz => {
                        const benchTop = new THREE.Mesh(new THREE.BoxGeometry(1.60, 0.06, 0.28), counterMat);
                        benchTop.position.set(0, 0.42, bz);
                        [-0.62, 0.62].forEach(blx => {
                            const bLeg = new THREE.Mesh(new THREE.BoxGeometry(0.05, 0.40, 0.22), frameMat);
                            bLeg.position.set(blx, 0.20, bz);
                            setGrp.add(bLeg);
                        });
                        setGrp.add(benchTop);
                    });

                    // Payung taman peneduh meja makan
                    const pole = new THREE.Mesh(new THREE.CylinderGeometry(0.035, 0.035, 2.28, 8), whiteMat);
                    pole.position.y = 1.48;
                    const canopy = new THREE.Mesh(
                        new THREE.ConeGeometry(1.08, 0.44, 8),
                        new THREE.MeshLambertMaterial({ color: umbrellaColors[ti % umbrellaColors.length] })
                    );
                    canopy.position.y = 2.48;
                    canopy.castShadow = true;
                    setGrp.add(pole, canopy);

                    // Piring & gelas minuman di atas meja
                    const tray = new THREE.Mesh(new THREE.BoxGeometry(0.28, 0.03, 0.20), whiteMat);
                    tray.position.set(-0.36, 0.78, 0.10);
                    const cup = new THREE.Mesh(new THREE.CylinderGeometry(0.04, 0.03, 0.11, 8), new THREE.MeshLambertMaterial({ color: 0x38bdf8 }));
                    cup.position.set(0.35, 0.82, -0.08);
                    setGrp.add(tray, cup);

                    grp.add(setGrp);
                });

                // 4. Tempat sampah pilah & pot tanaman pembatas area kantin outdoor
                [
                    { x: 14.55, z: -5.4, col: 0x16a34a },
                    { x: 14.55, z: -4.7, col: 0xeab308 }
                ].forEach(bin => {
                    const body = new THREE.Mesh(new THREE.BoxGeometry(0.38, 0.68, 0.38), new THREE.MeshLambertMaterial({ color: bin.col }));
                    body.position.set(bin.x, 0.42, bin.z);
                    const lid = new THREE.Mesh(new THREE.BoxGeometry(0.42, 0.08, 0.42), frameMat);
                    lid.position.set(bin.x, 0.79, bin.z);
                    grp.add(body, lid);
                });
                [
                    { x: 3.15,  z: -12.35 },
                    { x: 14.80, z: -12.35 }
                ].forEach(p => {
                    const pot = new THREE.Mesh(new THREE.CylinderGeometry(0.20, 0.15, 0.38, 8), whiteMat);
                    pot.position.set(p.x, 0.27, p.z);
                    const plant = new THREE.Mesh(new THREE.DodecahedronGeometry(0.32, 0), new THREE.MeshLambertMaterial({ color: 0x15803d }));
                    plant.position.set(p.x, 0.60, p.z);
                    grp.add(pot, plant);
                });

                return grp;
            }

            function buildNorthLabGroup(fac, floorY) {
                const fw = fac.w || 7.0;
                const fd = fac.d || 5.5;
                const wallH = 3.60;
                const grp = new THREE.Group();
                grp.position.set(fac.x, floorY, fac.z);

                const floorMesh = new THREE.Mesh(
                    new THREE.BoxGeometry(fw, 0.25, fd),
                    new THREE.MeshLambertMaterial({ color: 0xf1f5f9 })
                );
                floorMesh.position.y = 0.125;
                grp.add(floorMesh);

                let wallCol = 0xf8fafc;
                let wallOp = 0.72;
                if (viewMode === 'sarana') {
                    wallCol = fac.sarana_status === 'baik' ? 0x10b981 : (fac.sarana_status === 'perawatan' ? 0xf59e0b : (fac.sarana_status === 'rusak' ? 0xef4444 : 0xa5f3fc));
                    wallOp = 0.76;
                }
                const wallMat = new THREE.MeshLambertMaterial({ color: wallCol, transparent: true, opacity: wallOp });
                const trimMat = new THREE.MeshLambertMaterial({ color: 0x1e293b });
                const glassMat = new THREE.MeshLambertMaterial({ color: 0xbae6fd, transparent: true, opacity: 0.34 });

                // Dinding belakang (-Z), kanan (+X), dan dinding Barat putih (-X) khas sisi Lab. Kimia
                const backWall = new THREE.Mesh(new THREE.BoxGeometry(fw, wallH, 0.18), wallMat);
                backWall.position.set(0, wallH / 2 + 0.2, -fd / 2 + 0.09);
                const rightWall = new THREE.Mesh(new THREE.BoxGeometry(0.18, wallH, fd), wallMat);
                rightWall.position.set(fw / 2 - 0.09, wallH / 2 + 0.2, 0);
                const leftWall = new THREE.Mesh(new THREE.BoxGeometry(0.18, wallH, fd), fac.label === 'Lab. Kimia' ? new THREE.MeshLambertMaterial({ color: 0xf8fafc, transparent: true, opacity: 0.90 }) : wallMat);
                leftWall.position.set(-fw / 2 + 0.09, wallH / 2 + 0.2, 0);
                grp.add(backWall, rightWall, leftWall);

                // Fasad Selatan (+Z) menghadap balkon lantai 2
                const frontZ = fd / 2 - 0.08;
                if (fac.label === 'Lab. Biologi') {
                    // Exterior khas Lab. Biologi (sesuai foto nyata): pintu kaca ganda kusen gelap berpegangan besar + 3 set jendela + pilaster abu + roster merah atas
                    const bioGreyMat = new THREE.MeshLambertMaterial({ color: 0x475569 });
                    const bioRedMat = new THREE.MeshLambertMaterial({ color: 0xb91c1c });
                    const bioDarkFrameMat = new THREE.MeshLambertMaterial({ color: 0x292524 });
                    const bioFrostGlassMat = new THREE.MeshLambertMaterial({ color: 0xcbd5e1, transparent: true, opacity: 0.48 });

                    // Pintu kaca ganda di sisi Barat (-X) dengan rangka tengah & gagang pintu kotak besar
                    const dCenter = -fw / 2 + 1.05;
                    const dTopHdr = new THREE.Mesh(new THREE.BoxGeometry(1.75, 1.22, 0.14), wallMat);
                    dTopHdr.position.set(dCenter, 3.14, frontZ);
                    const dTopBar = new THREE.Mesh(new THREE.BoxGeometry(1.62, 0.08, 0.16), bioDarkFrameMat);
                    dTopBar.position.set(dCenter, 2.52, frontZ);
                    const dFrameL = new THREE.Mesh(new THREE.BoxGeometry(0.08, 2.25, 0.14), bioDarkFrameMat);
                    dFrameL.position.set(dCenter - 0.78, 1.38, frontZ);
                    const dFrameR = dFrameL.clone(); dFrameR.position.x = dCenter + 0.78;
                    const dMidStile = new THREE.Mesh(new THREE.BoxGeometry(0.10, 2.25, 0.14), bioDarkFrameMat);
                    dMidStile.position.set(dCenter, 1.38, frontZ);
                    const dMidCross = new THREE.Mesh(new THREE.BoxGeometry(1.56, 0.07, 0.12), bioDarkFrameMat);
                    dMidCross.position.set(dCenter, 1.32, frontZ);
                    const dLeafGlass = new THREE.Mesh(new THREE.BoxGeometry(1.48, 2.16, 0.06), bioFrostGlassMat);
                    dLeafGlass.position.set(dCenter, 1.36, frontZ);
                    const handleL = new THREE.Mesh(new THREE.BoxGeometry(0.08, 0.34, 0.10), bioDarkFrameMat);
                    handleL.position.set(dCenter - 0.14, 1.32, frontZ + 0.08);
                    const handleR = handleL.clone(); handleR.position.x = dCenter + 0.14;
                    grp.add(dTopHdr, dTopBar, dFrameL, dFrameR, dMidStile, dMidCross, dLeafGlass, handleL, handleR);

                    // 3 set jendela kaca kusen gelap bersekat pilaster abu-abu + roster merah di atas & pintu ujung kanan
                    const winAreaW = fw - 2.1;
                    const lowerWall = new THREE.Mesh(new THREE.BoxGeometry(winAreaW - 0.9, 0.90, 0.12), wallMat);
                    lowerWall.position.set(0.55, 0.68, frontZ);
                    const hdrWall = new THREE.Mesh(new THREE.BoxGeometry(winAreaW, 1.12, 0.12), wallMat);
                    hdrWall.position.set(1.00, 3.14, frontZ);
                    grp.add(lowerWall, hdrWall);

                    [-0.45, 1.05, 2.35].forEach(wx => {
                        const wPane = new THREE.Mesh(new THREE.BoxGeometry(1.22, 1.32, 0.06), glassMat);
                        wPane.position.set(wx, 1.84, frontZ);
                        const wTop = new THREE.Mesh(new THREE.BoxGeometry(1.28, 0.07, 0.14), bioDarkFrameMat);
                        wTop.position.set(wx, 2.50, frontZ);
                        const wBot = wTop.clone(); wBot.position.y = 1.16;
                        const wMul = new THREE.Mesh(new THREE.BoxGeometry(0.06, 1.34, 0.12), bioDarkFrameMat);
                        wMul.position.set(wx, 1.84, frontZ);
                        // Roster ventilasi merah bata di bawah plafon
                        const roster = new THREE.Mesh(new THREE.BoxGeometry(1.15, 0.24, 0.14), bioRedMat);
                        roster.position.set(wx, 2.92, frontZ);
                        grp.add(wPane, wTop, wBot, wMul, roster);
                    });

                    // Pintu samping ujung Timur (+X) sedikit terbuka seperti di foto
                    const sideDoor = new THREE.Mesh(new THREE.BoxGeometry(0.75, 2.15, 0.07), bioFrostGlassMat);
                    sideDoor.position.set(fw / 2 - 0.45, 1.32, frontZ + 0.18);
                    sideDoor.rotation.y = -0.35;
                    grp.add(sideDoor);

                    [-fw / 2 + 0.16, -fw / 2 + 1.98, 0.30, 1.72, fw / 2 - 0.16].forEach(px => {
                        const pil = new THREE.Mesh(new THREE.BoxGeometry(0.22, wallH, 0.22), bioGreyMat);
                        pil.position.set(px, 1.75, frontZ);
                        const pilTopCap = new THREE.Mesh(new THREE.BoxGeometry(0.26, 0.07, 0.26), bioRedMat);
                        pilTopCap.position.set(px, 3.36, frontZ);
                        grp.add(pil, pilTopCap);
                    });
                } else {
                    const lowerWall = new THREE.Mesh(new THREE.BoxGeometry(fw - 1.3, 0.88, 0.12), wallMat);
                    lowerWall.position.set(0.45, 0.68, frontZ);
                    const hdrWall = new THREE.Mesh(new THREE.BoxGeometry(fw, 0.72, 0.12), wallMat);
                    hdrWall.position.set(0, 2.90, frontZ);
                    const winGlass = new THREE.Mesh(new THREE.BoxGeometry(fw - 1.4, 1.30, 0.06), glassMat);
                    winGlass.position.set(0.45, 1.82, frontZ);
                    const winSill = new THREE.Mesh(new THREE.BoxGeometry(fw - 1.3, 0.08, 0.14), trimMat);
                    winSill.position.set(0.45, 1.15, frontZ);
                    const doorGlass = new THREE.Mesh(new THREE.BoxGeometry(0.95, 2.15, 0.07), glassMat);
                    doorGlass.position.set(-fw / 2 + 0.70, 1.32, frontZ);
                    grp.add(lowerWall, hdrWall, winGlass, winSill, doorGlass);

                    const numBays = Math.max(2, Math.round(fw / 3.5));
                    for (let bi = 0; bi <= numBays; bi++) {
                        const px = -fw / 2 + 0.14 + (bi * (fw - 0.28) / numBays);
                        const pil = new THREE.Mesh(new THREE.BoxGeometry(0.20, wallH, 0.20), trimMat);
                        pil.position.set(px, 1.75, frontZ);
                        grp.add(pil);
                    }
                }

                // Interior spesifik: Lab Komputer, Lab Biologi (meja praktikum + mikroskop + lemari spesimen), atau Lab Kimia
                if (fac.label === 'Lab. Komputer') {
                    const deskMat = new THREE.MeshLambertMaterial({ color: 0xc28e5c });
                    const pcMat = new THREE.MeshLambertMaterial({ color: 0x0f172a });
                    const scrMat = new THREE.MeshBasicMaterial({ color: 0x38bdf8 });
                    for (let c = -2; c <= 2; c++) {
                        [-1.1, 0.9].forEach(lz => {
                            const dx = c * 2.2;
                            const dsk = new THREE.Mesh(new THREE.BoxGeometry(1.65, 0.56, 0.58), deskMat);
                            dsk.position.set(dx, 0.52, lz);
                            const mon = new THREE.Mesh(new THREE.BoxGeometry(0.46, 0.30, 0.05), pcMat);
                            mon.position.set(dx - 0.35, 0.96, lz);
                            const scr = new THREE.Mesh(new THREE.BoxGeometry(0.40, 0.24, 0.02), scrMat);
                            scr.position.set(dx - 0.35, 0.96, lz + 0.03);
                            const mon2 = mon.clone(); mon2.position.x = dx + 0.35;
                            const scr2 = scr.clone(); scr2.position.x = dx + 0.35;
                            grp.add(dsk, mon, scr, mon2, scr2);
                        });
                    }
                } else if (fac.label === 'Lab. Biologi') {
                    const bioTblMat = new THREE.MeshLambertMaterial({ color: 0x0f766e });
                    const scopeMat = new THREE.MeshLambertMaterial({ color: 0xf8fafc });
                    const cabMat = new THREE.MeshLambertMaterial({ color: 0x94a3b8 });
                    [-1.5, 1.3].forEach(lx => {
                        [-0.8, 1.0].forEach(lz => {
                            const tbl = new THREE.Mesh(new THREE.BoxGeometry(1.85, 0.68, 1.05), bioTblMat);
                            tbl.position.set(lx, 0.58, lz);
                            const scopeBase = new THREE.Mesh(new THREE.BoxGeometry(0.16, 0.06, 0.20), trimMat);
                            scopeBase.position.set(lx - 0.35, 0.95, lz);
                            const scopeArm = new THREE.Mesh(new THREE.CylinderGeometry(0.03, 0.04, 0.24, 8), scopeMat);
                            scopeArm.position.set(lx - 0.35, 1.10, lz);
                            grp.add(tbl, scopeBase, scopeArm);
                        });
                    });
                    const specCab = new THREE.Mesh(new THREE.BoxGeometry(1.95, 1.85, 0.45), cabMat);
                    specCab.position.set(0.4, 1.18, -fd / 2 + 0.45);
                    grp.add(specCab);
                } else {
                    const chemTblMat = new THREE.MeshLambertMaterial({ color: 0x0f766e });
                    [-1.5, 1.5].forEach(lx => {
                        [-1.0, 1.0].forEach(lz => {
                            const tbl = new THREE.Mesh(new THREE.BoxGeometry(1.85, 0.68, 1.10), chemTblMat);
                            tbl.position.set(lx, 0.58, lz);
                            grp.add(tbl);
                        });
                    });
                }

                return grp;
            }

            function buildLabMultimediaGroup(fac, floorY) {
                const a = getHumanAssets();
                const fw = fac.w || 6.2;
                const fd = fac.d || 8.5;
                const wallH = 3.25;
                const grp = new THREE.Group();
                grp.position.set(fac.x, floorY, fac.z);

                const floorMesh = new THREE.Mesh(
                    new THREE.BoxGeometry(fw, 0.25, fd),
                    new THREE.MeshLambertMaterial({ color: 0xf1f5f9 })
                );
                floorMesh.position.y = 0.125;
                grp.add(floorMesh);

                let wallCol = 0xf8fafc;
                let wallOp = 0.72;
                if (viewMode === 'sarana') {
                    wallCol = fac.sarana_status === 'baik' ? 0x10b981 : (fac.sarana_status === 'perawatan' ? 0xf59e0b : (fac.sarana_status === 'rusak' ? 0xef4444 : 0x99f6e4));
                    wallOp = 0.76;
                }
                const wallMat = new THREE.MeshLambertMaterial({ color: wallCol, transparent: true, opacity: wallOp });
                const trimMat = new THREE.MeshLambertMaterial({ color: 0x1e293b });
                const glassMat = new THREE.MeshLambertMaterial({ color: 0xbae6fd, transparent: true, opacity: 0.34 });
                const whiteMat = new THREE.MeshLambertMaterial({ color: 0xf8fafc });

                // Dinding Timur (+X), Utara (-Z), Selatan (+Z)
                const eastWall = new THREE.Mesh(new THREE.BoxGeometry(0.18, wallH, fd), wallMat);
                eastWall.position.set(fw / 2 - 0.09, wallH / 2 + 0.2, 0);
                const northWall = new THREE.Mesh(new THREE.BoxGeometry(fw, wallH, 0.16), wallMat);
                northWall.position.set(0, wallH / 2 + 0.2, -fd / 2 + 0.08);
                const southWall = new THREE.Mesh(new THREE.BoxGeometry(fw, wallH, 0.16), wallMat);
                southWall.position.set(0, wallH / 2 + 0.2, fd / 2 - 0.08);
                grp.add(eastWall, northWall, southWall);

                // Kusen jendela coklat kayu + kaca transparan & pintu kayu di fasad Barat (-X) sesuai foto lorong Lt. 2
                const woodFrameMat = new THREE.MeshLambertMaterial({ color: 0x7c2d12 });
                const greyColMat = new THREE.MeshLambertMaterial({ color: 0x475569 });
                const redTrimMat = new THREE.MeshLambertMaterial({ color: 0xb91c1c });
                const frontX = -fw / 2 + 0.08;
                const upperWall = new THREE.Mesh(new THREE.BoxGeometry(0.14, 0.78, fd), wallMat);
                upperWall.position.set(frontX, 2.95, 0);
                const lowerWall = new THREE.Mesh(new THREE.BoxGeometry(0.14, 0.90, fd - 1.35), wallMat);
                lowerWall.position.set(frontX, 0.68, -0.58);
                const winGlass = new THREE.Mesh(new THREE.BoxGeometry(0.06, 1.38, fd - 1.45), glassMat);
                winGlass.position.set(frontX, 1.84, -0.58);
                const winSill = new THREE.Mesh(new THREE.BoxGeometry(0.16, 0.08, fd - 1.35), woodFrameMat);
                winSill.position.set(frontX, 1.14, -0.58);
                const winTopBar = new THREE.Mesh(new THREE.BoxGeometry(0.16, 0.08, fd - 1.35), woodFrameMat);
                winTopBar.position.set(frontX, 2.52, -0.58);
                const doorWood = new THREE.Mesh(new THREE.BoxGeometry(0.08, 2.18, 0.96), woodFrameMat);
                doorWood.position.set(frontX, 1.34, fd / 2 - 0.68);
                const doorTopBar = new THREE.Mesh(new THREE.BoxGeometry(0.16, 0.08, 1.05), trimMat);
                doorTopBar.position.set(frontX, 2.45, fd / 2 - 0.68);
                grp.add(upperWall, lowerWall, winGlass, winSill, winTopBar, doorWood, doorTopBar);

                [-fd / 2 + 0.14, -1.45, 1.35, fd / 2 - 1.25, fd / 2 - 0.14].forEach(pz => {
                    const pil = new THREE.Mesh(new THREE.BoxGeometry(0.22, wallH, 0.22), greyColMat);
                    pil.position.set(frontX - 0.02, wallH / 2 + 0.2, pz);
                    grp.add(pil);
                });

                // Lorong selasar lantai 2 sisi Barat (-X) tepat di luar Lab Multimedia: lantai keramik, parapet putih topi merah, kolom & balok abu-abu
                const balW = 1.44;
                const balX = -fw / 2 - balW / 2;
                const balFloor = new THREE.Mesh(new THREE.BoxGeometry(balW, 0.22, fd + 0.35), new THREE.MeshLambertMaterial({ color: 0xf1f5f9 }));
                balFloor.position.set(balX, 0.11, 0);
                const balParapet = new THREE.Mesh(new THREE.BoxGeometry(0.16, 0.88, fd + 0.35), whiteMat);
                balParapet.position.set(-fw / 2 - balW + 0.08, 0.64, 0);
                const balParapetCap = new THREE.Mesh(new THREE.BoxGeometry(0.20, 0.08, fd + 0.35), redTrimMat);
                balParapetCap.position.set(-fw / 2 - balW + 0.08, 1.10, 0);
                const balCeiling = new THREE.Mesh(new THREE.BoxGeometry(balW + 0.16, 0.14, fd + 0.35), whiteMat);
                balCeiling.position.set(balX, 3.44, 0);
                const balFascia = new THREE.Mesh(new THREE.BoxGeometry(0.18, 0.24, fd + 0.35), greyColMat);
                balFascia.position.set(-fw / 2 - balW + 0.09, 3.34, 0);
                grp.add(balFloor, balParapet, balParapetCap, balCeiling, balFascia);

                [-fd / 2 + 0.15, -1.45, 1.35, fd / 2 - 0.15].forEach(pz => {
                    const col = new THREE.Mesh(new THREE.BoxGeometry(0.26, 3.25, 0.26), greyColMat);
                    col.position.set(-fw / 2 - balW + 0.13, 1.72, pz);
                    const beam = new THREE.Mesh(new THREE.BoxGeometry(balW, 0.24, 0.24), greyColMat);
                    beam.position.set(balX, 3.26, pz);
                    const beamTrim = new THREE.Mesh(new THREE.BoxGeometry(balW, 0.06, 0.26), redTrimMat);
                    beamTrim.position.set(balX, 3.38, pz);
                    grp.add(col, beam, beamTrim);
                });

                // Rak sepatu stainless besi di lorong luar Lab. Multimedia (khas di foto lorong Lt. 2)
                const rackMat = new THREE.MeshLambertMaterial({ color: 0x94a3b8 });
                const shoeRack = new THREE.Mesh(new THREE.BoxGeometry(0.32, 1.05, 1.10), rackMat);
                shoeRack.position.set(frontX - 0.22, 0.72, 1.95);
                grp.add(shoeRack);

                // Unit outdoor AC di atas jendela fasad Barat
                [-2.2, 0.4].forEach(az => {
                    const ac = new THREE.Mesh(new THREE.BoxGeometry(0.28, 0.42, 0.62), whiteMat);
                    ac.position.set(frontX - 0.18, 2.86, az);
                    const fan = new THREE.Mesh(new THREE.CylinderGeometry(0.14, 0.14, 0.04, 12), trimMat);
                    fan.rotation.z = Math.PI / 2;
                    fan.position.set(frontX - 0.32, 2.86, az - 0.10);
                    grp.add(ac, fan);
                });

                // Interior Lab Multimedia: Layar Proyektor Utara (-Z), Meja Operator/Guru, & 2 Baris PC Editing Siswa
                const projScreen = new THREE.Mesh(new THREE.BoxGeometry(2.65, 1.45, 0.06), whiteMat);
                projScreen.position.set(-0.2, 2.05, -fd / 2 + 0.24);
                const projBorder = new THREE.Mesh(new THREE.BoxGeometry(2.75, 0.10, 0.10), trimMat);
                projBorder.position.set(-0.2, 2.80, -fd / 2 + 0.25);
                const studioBackdrop = new THREE.Mesh(new THREE.BoxGeometry(1.45, 2.15, 0.06), new THREE.MeshLambertMaterial({ color: 0x16a34a }));
                studioBackdrop.position.set(fw / 2 - 0.95, 1.32, -fd / 2 + 0.28);
                grp.add(projScreen, projBorder, studioBackdrop);

                const deskBodyMat = new THREE.MeshLambertMaterial({ color: 0x92400e });
                const deskTopMat = new THREE.MeshLambertMaterial({ color: 0xd97706 });
                const pcMat = new THREE.MeshLambertMaterial({ color: 0x0f172a });
                const screenMat = new THREE.MeshBasicMaterial({ color: 0x38bdf8 });

                // Meja Instruktur Multimedia + Dual Monitor + Audio Mixer di bagian depan
                const opDesk = new THREE.Mesh(new THREE.BoxGeometry(1.75, 0.62, 0.68), deskBodyMat);
                opDesk.position.set(-0.35, 0.56, -2.55);
                const opTop = new THREE.Mesh(new THREE.BoxGeometry(1.82, 0.06, 0.74), deskTopMat);
                opTop.position.set(-0.35, 0.90, -2.55);
                grp.add(opDesk, opTop);
                [-0.65, -0.10].forEach(mx => {
                    const mon = new THREE.Mesh(new THREE.BoxGeometry(0.46, 0.30, 0.04), pcMat);
                    mon.position.set(mx, 1.12, -2.58);
                    const scr = new THREE.Mesh(new THREE.BoxGeometry(0.40, 0.24, 0.02), screenMat);
                    scr.position.set(mx, 1.12, -2.55);
                    grp.add(mon, scr);
                });

                // 2 Baris Meja Komputer Siswa Multimedia (kiri & kanan, total 8 workstation)
                [-1.35, 1.35].forEach(colX => {
                    [-1.05, 0.45, 1.95, 3.25].forEach(rowZ => {
                        const dsk = new THREE.Mesh(new THREE.BoxGeometry(1.50, 0.56, 0.56), deskBodyMat);
                        dsk.position.set(colX, 0.52, rowZ);
                        const dTop = new THREE.Mesh(new THREE.BoxGeometry(1.56, 0.05, 0.62), deskTopMat);
                        dTop.position.set(colX, 0.82, rowZ);
                        const mon = new THREE.Mesh(new THREE.BoxGeometry(0.48, 0.30, 0.04), pcMat);
                        mon.position.set(colX - 0.15, 1.04, rowZ - 0.12);
                        const scr = new THREE.Mesh(new THREE.BoxGeometry(0.42, 0.24, 0.02), screenMat);
                        scr.position.set(colX - 0.15, 1.04, rowZ - 0.09);
                        const tower = new THREE.Mesh(new THREE.BoxGeometry(0.18, 0.34, 0.32), pcMat);
                        tower.position.set(colX + 0.42, 1.01, rowZ - 0.06);
                        const chSeat = new THREE.Mesh(a.chairSeatGeo, a.chairMat);
                        chSeat.position.set(colX, 0.34, rowZ + 0.45);
                        const chBack = new THREE.Mesh(a.chairBackGeo, a.chairMat);
                        chBack.position.set(colX, 0.52, rowZ + 0.58);
                        grp.add(dsk, dTop, mon, scr, tower, chSeat, chBack);
                    });
                });

                // Tripod kamera studio di sudut Timur Laut
                const camTripod = new THREE.Mesh(new THREE.CylinderGeometry(0.06, 0.22, 1.25, 6), trimMat);
                camTripod.position.set(fw / 2 - 0.95, 0.86, -fd / 2 + 1.35);
                const camBody = new THREE.Mesh(new THREE.BoxGeometry(0.24, 0.20, 0.34), pcMat);
                camBody.position.set(fw / 2 - 0.95, 1.56, -fd / 2 + 1.35);
                grp.add(camTripod, camBody);

                return grp;
            }

            function buildMultimediaCorridorProps() {
                const grp = new THREE.Group();
                const whiteMat = new THREE.MeshLambertMaterial({ color: 0xf8fafc });
                const tileMat = new THREE.MeshLambertMaterial({ color: 0xf1f5f9 });
                const greyMat = new THREE.MeshLambertMaterial({ color: 0x475569 });
                const redTrimMat = new THREE.MeshLambertMaterial({ color: 0xb91c1c });
                const panelMat = new THREE.MeshLambertMaterial({ color: 0x1e293b });
                const baseY = 3.8;

                // 1. Jembatan Lorong Penghubung Lantai 2 antara Balkon XI-7 (z = -15.0) dan Lab. Multimedia (z = -11.25)
                const cx = -10.82;
                const bridgeW = 1.44;
                const bridgeZ1 = -14.95;
                const bridgeZ2 = -11.20;
                const bridgeLen = bridgeZ2 - bridgeZ1;
                const bridgeMidZ = (bridgeZ1 + bridgeZ2) / 2;

                const bridgeFloor = new THREE.Mesh(new THREE.BoxGeometry(bridgeW, 0.22, bridgeLen + 0.25), tileMat);
                bridgeFloor.position.set(cx, baseY + 0.11, bridgeMidZ);
                const bridgeCeiling = new THREE.Mesh(new THREE.BoxGeometry(bridgeW + 0.20, 0.16, bridgeLen + 0.30), whiteMat);
                bridgeCeiling.position.set(cx, baseY + 3.44, bridgeMidZ);
                grp.add(bridgeFloor, bridgeCeiling);

                // Parapet putih + topi merah & kolom abu-abu di kedua sisi lorong penghubung
                [cx - bridgeW / 2 + 0.08, cx + bridgeW / 2 - 0.08].forEach((sideX, si) => {
                    const pWall = new THREE.Mesh(new THREE.BoxGeometry(0.16, 0.88, bridgeLen), whiteMat);
                    pWall.position.set(sideX, baseY + 0.64, bridgeMidZ);
                    const pCap = new THREE.Mesh(new THREE.BoxGeometry(0.20, 0.08, bridgeLen + 0.05), redTrimMat);
                    pCap.position.set(sideX, baseY + 1.10, bridgeMidZ);
                    const topBeam = new THREE.Mesh(new THREE.BoxGeometry(0.20, 0.24, bridgeLen + 0.25), greyMat);
                    topBeam.position.set(sideX, baseY + 3.34, bridgeMidZ);
                    grp.add(pWall, pCap, topBeam);

                    [-14.6, -12.9, -11.45].forEach(pz => {
                        const col = new THREE.Mesh(new THREE.BoxGeometry(0.26, 3.25, 0.26), greyMat);
                        col.position.set(sideX, baseY + 1.72, pz);
                        grp.add(col);
                    });

                    // Tiang penyangga jembatan turun menyatu ke dek teras Lantai 1 (x = -11.5 .. -10.1, z = -13.0)
                    if (si === 0 || si === 1) {
                        const leg = new THREE.Mesh(new THREE.BoxGeometry(0.26, 3.65, 0.26), greyMat);
                        leg.position.set(sideX, 1.98, -13.0);
                        grp.add(leg);
                    }
                });

                // Balok melintang abu-abu + lis merah + panel listrik indikator (khas kanan foto lorong Lt. 2)
                [-14.6, -12.9, -11.45].forEach(bz => {
                    const crossBeam = new THREE.Mesh(new THREE.BoxGeometry(bridgeW, 0.24, 0.22), greyMat);
                    crossBeam.position.set(cx, baseY + 3.26, bz);
                    const beamTrim = new THREE.Mesh(new THREE.BoxGeometry(bridgeW, 0.06, 0.24), redTrimMat);
                    beamTrim.position.set(cx, baseY + 3.38, bz);
                    grp.add(crossBeam, beamTrim);
                });

                // Box panel listrik KWH dengan lampu indikator hijau/kuning/merah di kolom kanan lorong
                const kwhBox = new THREE.Mesh(new THREE.BoxGeometry(0.18, 0.62, 0.42), greyMat);
                kwhBox.position.set(cx - bridgeW / 2 + 0.26, baseY + 1.95, -12.90);
                grp.add(kwhBox);
                [0x22c55e, 0xfacc15, 0xef4444].forEach((ledCol, li) => {
                    const led = new THREE.Mesh(new THREE.BoxGeometry(0.04, 0.04, 0.04), new THREE.MeshBasicMaterial({ color: ledCol }));
                    led.position.set(cx - bridgeW / 2 + 0.36, baseY + 2.15 - li * 0.08, -12.82);
                    grp.add(led);
                });

                // Lampu plafon lorong penghubung
                [-13.8, -12.1].forEach(lz => {
                    const lamp = new THREE.Mesh(new THREE.SphereGeometry(0.08, 8, 8), new THREE.MeshBasicMaterial({ color: 0xfef08a }));
                    lamp.position.set(cx, baseY + 3.30, lz);
                    grp.add(lamp);
                });

                // 2. Kelanjutan Selasar Lantai 2 ke Selatan melewati depan X-7, X-8, Tangga, Ruang OSIS, hingga menyambung rata ke Perpustakaan (z = 20.10)
                const extZ1 = -2.55;
                const extZ2 = 20.10;
                const extLen = extZ2 - extZ1;
                const extMidZ = (extZ1 + extZ2) / 2;
                const extFloor = new THREE.Mesh(new THREE.BoxGeometry(bridgeW, 0.22, extLen), tileMat);
                extFloor.position.set(cx, baseY + 0.11, extMidZ);
                // Parapet selasar dibagi 2 segmen agar terbuka di mulut jembatan penyeberangan depan X-7 (z = 0.90 .. 2.40)
                const extParapetN = new THREE.Mesh(new THREE.BoxGeometry(0.16, 0.88, 3.45), whiteMat);
                extParapetN.position.set(cx - bridgeW / 2 + 0.08, baseY + 0.64, -0.825);
                const extCapN = new THREE.Mesh(new THREE.BoxGeometry(0.20, 0.08, 3.45), redTrimMat);
                extCapN.position.set(cx - bridgeW / 2 + 0.08, baseY + 1.10, -0.825);
                const extParapetS = new THREE.Mesh(new THREE.BoxGeometry(0.16, 0.88, 17.70), whiteMat);
                extParapetS.position.set(cx - bridgeW / 2 + 0.08, baseY + 0.64, 11.25);
                const extCapS = new THREE.Mesh(new THREE.BoxGeometry(0.20, 0.08, 17.70), redTrimMat);
                extCapS.position.set(cx - bridgeW / 2 + 0.08, baseY + 1.10, 11.25);
                const extCeiling = new THREE.Mesh(new THREE.BoxGeometry(bridgeW + 0.16, 0.14, extLen), whiteMat);
                extCeiling.position.set(cx, baseY + 3.44, extMidZ);
                const extFascia = new THREE.Mesh(new THREE.BoxGeometry(0.18, 0.24, extLen), greyMat);
                extFascia.position.set(cx - bridgeW / 2 + 0.09, baseY + 3.34, extMidZ);
                grp.add(extFloor, extParapetN, extCapN, extParapetS, extCapS, extCeiling, extFascia);

                // Tiang penopang Lantai 1 untuk jembatan Lantai 2 Ruang OSIS <-> Perpustakaan & atap pelana jembatan
                [15.6, 17.8, 19.8].forEach(sz => {
                    const legW = new THREE.Mesh(new THREE.BoxGeometry(0.24, 3.80, 0.24), greyMat);
                    legW.position.set(cx - bridgeW / 2 + 0.13, 1.90, sz);
                    const subBeam = new THREE.Mesh(new THREE.BoxGeometry(bridgeW + 0.15, 0.22, 0.22), greyMat);
                    subBeam.position.set(cx + 0.08, 3.68, sz);
                    grp.add(legW, subBeam);
                });
                [15.2, 17.6].forEach(lz => {
                    const lamp = new THREE.Mesh(new THREE.SphereGeometry(0.08, 8, 8), new THREE.MeshBasicMaterial({ color: 0xfef08a }));
                    lamp.position.set(cx, baseY + 3.28, lz);
                    grp.add(lamp);
                });
                roofGroup.add(buildGableRoofGroup(cx, baseY + 3.55, 17.05, 2.35, 6.0, {
                    forceAlongX: false,
                    ridgeH: 0.95
                }));

                // 2B. Jembatan Penghubung Lantai 2 dari depan kelas X-7 (x = -11.45) ke Gedung Barat / XI-8 & XI-11 (x = -15.55)
                const wbX1 = -15.55;
                const wbX2 = -11.45;
                const wbLen = wbX2 - wbX1;
                const wbMidX = (wbX1 + wbX2) / 2;
                const wbZ = 1.65;
                const wbW = 1.50;

                const wbFloor = new THREE.Mesh(new THREE.BoxGeometry(wbLen + 0.25, 0.22, wbW), tileMat);
                wbFloor.position.set(wbMidX, baseY + 0.11, wbZ);
                wbFloor.receiveShadow = true;
                grp.add(wbFloor);

                [wbZ - wbW / 2 + 0.08, wbZ + wbW / 2 - 0.08].forEach(sideZ => {
                    const pWall = new THREE.Mesh(new THREE.BoxGeometry(wbLen, 0.88, 0.16), whiteMat);
                    pWall.position.set(wbMidX, baseY + 0.64, sideZ);
                    const pCap = new THREE.Mesh(new THREE.BoxGeometry(wbLen + 0.05, 0.08, 0.20), redTrimMat);
                    pCap.position.set(wbMidX, baseY + 1.10, sideZ);
                    const topBeam = new THREE.Mesh(new THREE.BoxGeometry(wbLen + 0.25, 0.24, 0.20), greyMat);
                    topBeam.position.set(wbMidX, baseY + 3.34, sideZ);
                    grp.add(pWall, pCap, topBeam);

                    [-15.35, -13.50, -11.65].forEach(px => {
                        const col = new THREE.Mesh(new THREE.BoxGeometry(0.24, 3.25, 0.24), greyMat);
                        col.position.set(px, baseY + 1.72, sideZ);
                        grp.add(col);
                    });
                });

                [-15.35, -13.50, -11.65].forEach(px => {
                    const cBeam = new THREE.Mesh(new THREE.BoxGeometry(0.22, 0.24, wbW), greyMat);
                    cBeam.position.set(px, baseY + 3.26, wbZ);
                    const cTrim = new THREE.Mesh(new THREE.BoxGeometry(0.24, 0.06, wbW), redTrimMat);
                    cTrim.position.set(px, baseY + 3.38, wbZ);
                    grp.add(cBeam, cTrim);
                });

                [-15.35, -11.65].forEach(sx => {
                    [wbZ - wbW / 2 + 0.08, wbZ + wbW / 2 - 0.08].forEach(sz => {
                        const leg = new THREE.Mesh(new THREE.BoxGeometry(0.24, 3.80, 0.24), greyMat);
                        leg.position.set(sx, 1.90, sz);
                        grp.add(leg);
                    });
                });

                const wbLamp = new THREE.Mesh(new THREE.SphereGeometry(0.08, 8, 8), new THREE.MeshBasicMaterial({ color: 0xfef08a }));
                wbLamp.position.set(wbMidX, baseY + 3.28, wbZ);
                grp.add(wbLamp);

                roofGroup.add(buildGableRoofGroup(wbMidX, baseY + 3.55, wbZ, wbLen + 0.4, 2.25, {
                    forceAlongX: true,
                    ridgeH: 0.95
                }));

                [-1.6, 1.2, 4.0, 6.8, 9.6, 11.9, 14.2, 15.8, 17.2].forEach(pz => {
                    const col = new THREE.Mesh(new THREE.BoxGeometry(0.26, 3.25, 0.26), greyMat);
                    col.position.set(cx - bridgeW / 2 + 0.13, baseY + 1.72, pz);
                    const cBeam = new THREE.Mesh(new THREE.BoxGeometry(bridgeW, 0.24, 0.22), greyMat);
                    cBeam.position.set(cx, baseY + 3.26, pz);
                    const cTrim = new THREE.Mesh(new THREE.BoxGeometry(bridgeW, 0.06, 0.24), redTrimMat);
                    cTrim.position.set(cx, baseY + 3.38, pz);
                    grp.add(col, cBeam, cTrim);
                });

                // Atap genteng pelana untuk lorong jembatan XI-7 <-> Lab. Multimedia di roofGroup
                roofGroup.add(buildGableRoofGroup(cx, baseY + 3.55, bridgeMidZ, 2.35, bridgeLen + 0.8, {
                    forceAlongX: false,
                    ridgeH: 1.05
                }));

                // 3. Lorong Penghubung dari Depan XI-7 (z = -14.95) menuju Pintu Masuk WC Siswa Lt. 2 (x = -2.9, z = -13.0 .. -9.2)
                const wcX = -3.40;
                const wcW = 1.08;
                const wcZ1 = -14.95;
                const wcZ2 = -9.20;
                const wcLen = wcZ2 - wcZ1;
                const wcMidZ = (wcZ1 + wcZ2) / 2;
                const creamParapetMat = new THREE.MeshLambertMaterial({ color: 0xe7dfc8 });
                const darkBrownColMat = new THREE.MeshLambertMaterial({ color: 0x451a03 });
                const spandekMat = new THREE.MeshLambertMaterial({ color: 0x94a3b8 });

                const wcFloor = new THREE.Mesh(new THREE.BoxGeometry(wcW + 0.14, 0.22, wcLen + 0.2), tileMat);
                wcFloor.position.set(wcX, baseY + 0.11, wcMidZ);
                grp.add(wcFloor);

                // Sisi kanan (-X = -3.92): tembok parapet krem rendah + tiang beton coklat gelap (persis kanan foto)
                const wcWestParapet = new THREE.Mesh(new THREE.BoxGeometry(0.16, 0.88, 3.65), creamParapetMat);
                wcWestParapet.position.set(wcX - wcW / 2 + 0.08, baseY + 0.64, -13.10);
                grp.add(wcWestParapet);
                [-14.5, -12.6, -10.8].forEach(pz => {
                    const col = new THREE.Mesh(new THREE.BoxGeometry(0.22, 3.10, 0.22), darkBrownColMat);
                    col.position.set(wcX - wcW / 2 + 0.11, baseY + 1.65, pz);
                    grp.add(col);
                });

                // Sisi kiri (+X = -2.88): parapet putih bertopi merah (z = -14.95..-13.0) + tiang besi hitam ramping + jendela atas WC
                const wcEastParapet = new THREE.Mesh(new THREE.BoxGeometry(0.16, 0.88, 1.95), whiteMat);
                wcEastParapet.position.set(wcX + wcW / 2 - 0.08, baseY + 0.64, -13.98);
                const wcEastCap = new THREE.Mesh(new THREE.BoxGeometry(0.20, 0.08, 1.98), redTrimMat);
                wcEastCap.position.set(wcX + wcW / 2 - 0.08, baseY + 1.10, -13.98);
                const steelPost = new THREE.Mesh(new THREE.BoxGeometry(0.08, 2.25, 0.08), panelMat);
                steelPost.position.set(wcX + wcW / 2 - 0.08, baseY + 2.22, -14.35);
                const wcEastCol = new THREE.Mesh(new THREE.BoxGeometry(0.22, 3.10, 0.22), darkBrownColMat);
                wcEastCol.position.set(wcX + wcW / 2 - 0.11, baseY + 1.65, -13.05);
                // Dinding atas WC sisi kiri + jendela bouvenlight gelap memanjang
                const wcUpperWin = new THREE.Mesh(new THREE.BoxGeometry(0.10, 0.44, 1.25), panelMat);
                wcUpperWin.position.set(wcX + wcW / 2 + 0.02, baseY + 2.35, -12.25);
                grp.add(wcEastParapet, wcEastCap, steelPost, wcEastCol, wcUpperWin);

                // Tiang penyangga jembatan ke halaman bawah
                const wcLeg = new THREE.Mesh(new THREE.BoxGeometry(0.22, 3.65, 0.22), greyMat);
                wcLeg.position.set(wcX - wcW / 2 + 0.11, 1.98, -13.10);
                grp.add(wcLeg);

                // Atap kanopi spandek/galvalume miring + rangka besi hitam & lampu plafon lorong WC
                const wcCanopy = new THREE.Mesh(new THREE.BoxGeometry(wcW + 0.55, 0.08, wcLen + 0.35), spandekMat);
                wcCanopy.position.set(wcX, baseY + 3.24, wcMidZ);
                wcCanopy.rotation.z = -0.10;
                grp.add(wcCanopy);
                [-14.6, -13.0, -11.4, -9.8].forEach(rz => {
                    const rafter = new THREE.Mesh(new THREE.BoxGeometry(wcW + 0.45, 0.08, 0.08), panelMat);
                    rafter.position.set(wcX, baseY + 3.18, rz);
                    rafter.rotation.z = -0.10;
                    grp.add(rafter);
                });
                const wcBulb = new THREE.Mesh(new THREE.SphereGeometry(0.07, 8, 8), new THREE.MeshBasicMaterial({ color: 0xfef08a }));
                wcBulb.position.set(wcX, baseY + 3.10, -12.1);
                grp.add(wcBulb);

                return grp;
            }

            function buildRuangGuruGroup(fac, floorY) {
                const a = getHumanAssets();
                const fw = fac.w || 6.2;
                const fd = fac.d || 9.0;
                const wallH = 3.60;
                const grp = new THREE.Group();
                grp.position.set(fac.x, floorY, fac.z);

                const floorMesh = new THREE.Mesh(
                    new THREE.BoxGeometry(fw, 0.25, fd),
                    new THREE.MeshLambertMaterial({ color: 0xf1f5f9 })
                );
                floorMesh.position.y = 0.125;
                grp.add(floorMesh);

                let wallCol = 0xf8fafc;
                let wallOp = 0.72;
                if (viewMode === 'sarana') {
                    wallCol = fac.sarana_status === 'baik' ? 0x10b981 : (fac.sarana_status === 'perawatan' ? 0xf59e0b : (fac.sarana_status === 'rusak' ? 0xef4444 : 0xddd6fe));
                    wallOp = 0.75;
                }
                const wallMat = new THREE.MeshLambertMaterial({ color: wallCol, transparent: true, opacity: wallOp });
                const trimMat = new THREE.MeshLambertMaterial({ color: 0x1e293b });
                const glassMat = new THREE.MeshLambertMaterial({ color: 0xbae6fd, transparent: true, opacity: 0.36 });

                // Dinding Timur (+X) & Selatan (+Z)
                const eastWall = new THREE.Mesh(new THREE.BoxGeometry(0.18, wallH, fd), wallMat);
                eastWall.position.set(fw / 2 - 0.09, wallH / 2 + 0.2, 0);
                const southWall = new THREE.Mesh(new THREE.BoxGeometry(fw, wallH, 0.16), wallMat);
                southWall.position.set(0, wallH / 2 + 0.2, fd / 2 - 0.08);
                grp.add(eastWall, southWall);

                // Dinding Utara (-Z) menghadap R. Rapat dengan jendela berkusen hitam (tampak di kanan foto Pimpinan)
                const northZ = -fd / 2 + 0.08;
                const nLower = new THREE.Mesh(new THREE.BoxGeometry(fw, 1.05, 0.14), wallMat);
                nLower.position.set(0, 0.77, northZ);
                const nHeader = new THREE.Mesh(new THREE.BoxGeometry(fw, 1.22, 0.14), wallMat);
                nHeader.position.set(0, 3.19, northZ);
                const nWin = new THREE.Mesh(new THREE.BoxGeometry(fw - 0.9, 1.32, 0.06), glassMat);
                nWin.position.set(0, 1.88, northZ);
                const nSill = new THREE.Mesh(new THREE.BoxGeometry(fw - 0.8, 0.08, 0.16), trimMat);
                nSill.position.set(0, 1.24, northZ);
                grp.add(nLower, nHeader, nWin, nSill);

                // Fasad Barat (-X) menghadap koridor Ruang Guru: 2 jendela besar + pintu kaca ganda kusen gelap
                const westX = -fw / 2 + 0.08;
                const wUpper = new THREE.Mesh(new THREE.BoxGeometry(0.14, 1.24, fd), wallMat);
                wUpper.position.set(westX, 3.18, 0);
                const wLowerWin = new THREE.Mesh(new THREE.BoxGeometry(0.14, 0.95, 5.4), wallMat);
                wLowerWin.position.set(westX, 0.72, -1.55);
                grp.add(wUpper, wLowerWin);

                [-2.95, -0.35].forEach(wz => {
                    const winGlass = new THREE.Mesh(new THREE.BoxGeometry(0.06, 1.28, 2.15), glassMat);
                    winGlass.position.set(westX, 1.82, wz);
                    const winFrame = new THREE.Mesh(new THREE.BoxGeometry(0.16, 0.08, 2.25), trimMat);
                    winFrame.position.set(westX, 1.20, wz);
                    grp.add(winGlass, winFrame);
                });

                // Pintu kaca ganda buram (frosted) di bagian depan selatan Ruang Guru
                const dblDoor = new THREE.Mesh(new THREE.BoxGeometry(0.08, 2.15, 1.80), glassMat);
                dblDoor.position.set(westX, 1.32, 2.55);
                const doorBar = new THREE.Mesh(new THREE.BoxGeometry(0.14, 0.08, 1.86), trimMat);
                doorBar.position.set(westX, 1.25, 2.55);
                const doorTop = new THREE.Mesh(new THREE.BoxGeometry(0.14, 0.08, 1.86), trimMat);
                doorTop.position.set(westX, 2.40, 2.55);
                grp.add(dblDoor, doorBar, doorTop);

                [-fd / 2 + 0.16, -1.65, 1.35, 3.65, fd / 2 - 0.16].forEach(pz => {
                    const pil = new THREE.Mesh(new THREE.BoxGeometry(0.24, wallH, 0.24), trimMat);
                    pil.position.set(westX - 0.02, wallH / 2 + 0.2, pz);
                    grp.add(pil);
                });

                // Meja & kursi kerja guru di dalam Ruang Guru
                const deskMat = new THREE.MeshLambertMaterial({ color: 0xb45309 });
                [-1.1, 1.1].forEach(dx => {
                    [-2.8, -0.9, 1.0, 2.8].forEach(dz => {
                        const gd = new THREE.Mesh(new THREE.BoxGeometry(1.10, 0.54, 0.65), deskMat);
                        gd.position.set(dx + 0.3, 0.52, dz);
                        const ch = new THREE.Mesh(a.chairSeatGeo, a.chairMat);
                        ch.position.set(dx + 0.3, 0.34, dz + 0.52);
                        grp.add(gd, ch);
                    });
                });

                // Teras & koridor luar Ruang Guru (bersambung lurus dengan kanopi R. Wakasek - Kepsek - Rapat)
                const corrFloor = new THREE.Mesh(
                    new THREE.BoxGeometry(3.2, 0.24, fd + 0.6),
                    new THREE.MeshLambertMaterial({ color: 0xcbd5e1 })
                );
                corrFloor.position.set(-fw / 2 - 1.6, 0.12, 0);
                const corrCanopy = new THREE.Mesh(
                    new THREE.BoxGeometry(3.3, 0.08, fd + 0.6),
                    new THREE.MeshLambertMaterial({ color: 0x334155, transparent: true, opacity: 0.48 })
                );
                corrCanopy.position.set(-fw / 2 - 1.65, 3.30, 0);
                const corrBeam = new THREE.Mesh(new THREE.BoxGeometry(0.18, 0.24, fd + 0.6), trimMat);
                corrBeam.position.set(-fw / 2 - 3.25, 3.18, 0);
                grp.add(corrFloor, corrCanopy, corrBeam);

                // Barisan pilar teras koridor + pagar besi + kursi sofa tamu di teras depan jendela Ruang Guru
                [-3.9, -1.3, 1.3, 3.9].forEach(pz => {
                    const col = new THREE.Mesh(new THREE.BoxGeometry(0.24, 3.60, 0.24), trimMat);
                    col.position.set(-fw / 2 - 1.55, 1.80, pz);
                    grp.add(col);
                });
                const porchRail = new THREE.Mesh(new THREE.BoxGeometry(0.06, 0.05, 5.1), trimMat);
                porchRail.position.set(-fw / 2 - 1.45, 0.78, -1.3);
                grp.add(porchRail);
                for (let rz = -3.8; rz <= 1.2; rz += 0.65) {
                    const post = new THREE.Mesh(new THREE.BoxGeometry(0.05, 0.55, 0.05), trimMat);
                    post.position.set(-fw / 2 - 1.45, 0.52, rz);
                    grp.add(post);
                }

                // Sofa & kursi tamu kayu + meja tamu di teras depan Ruang Guru (persis di foto)
                const woodGuestMat = new THREE.MeshLambertMaterial({ color: 0x92400e });
                const cushionMat = new THREE.MeshLambertMaterial({ color: 0x1e293b });
                [-2.4, -0.5].forEach(sz => {
                    const seat = new THREE.Mesh(new THREE.BoxGeometry(0.62, 0.36, 1.05), cushionMat);
                    seat.position.set(-fw / 2 - 0.65, 0.42, sz);
                    const arm = new THREE.Mesh(new THREE.BoxGeometry(0.68, 0.50, 0.12), woodGuestMat);
                    arm.position.set(-fw / 2 - 0.65, 0.48, sz + 0.54);
                    grp.add(seat, arm);
                });
                const coffeeTbl = new THREE.Mesh(new THREE.BoxGeometry(0.55, 0.38, 0.75), woodGuestMat);
                coffeeTbl.position.set(-fw / 2 - 0.80, 0.40, -1.45);
                grp.add(coffeeTbl);

                return grp;
            }

            function buildCenterStairAndPolsisProps() {
                const grp = new THREE.Group();
                const whiteMat = new THREE.MeshLambertMaterial({ color: 0xf8fafc });
                const trimMat = new THREE.MeshLambertMaterial({ color: 0x1e293b });
                const stepMat = new THREE.MeshLambertMaterial({ color: 0x475569 });
                const nosingMat = new THREE.MeshLambertMaterial({ color: 0xd6d3d1 });
                const woodDoorMat = new THREE.MeshLambertMaterial({ color: 0x7c2d12 });
                const floorMat = new THREE.MeshLambertMaterial({ color: 0xcbd5e1 });

                // Dek koridor penyambung depan Tangga & Ruang Polsis (z = 8.5 .. 10.8)
                const apron = new THREE.Mesh(new THREE.BoxGeometry(3.2, 0.24, 2.4), floorMat);
                apron.position.set(-11.7, 0.12, 9.7);
                const canopy = new THREE.Mesh(
                    new THREE.BoxGeometry(3.3, 0.08, 2.5),
                    new THREE.MeshLambertMaterial({ color: 0x334155, transparent: true, opacity: 0.48 })
                );
                canopy.position.set(-11.75, 3.30, 9.7);
                grp.add(apron, canopy);

                // === TANGGA KE LANTAI 2 (samping selatan Ruang Guru, z = 8.55 .. 9.75) ===
                const stairZ = 9.15;
                const stairW = 1.15;
                const wallL = new THREE.Mesh(new THREE.BoxGeometry(6.2, 3.45, 0.14), whiteMat);
                wallL.position.set(-7.0, 1.72, 8.52);
                const wallR = new THREE.Mesh(new THREE.BoxGeometry(6.2, 3.45, 0.14), whiteMat);
                wallR.position.set(-7.0, 1.72, 9.80);
                const headBeam = new THREE.Mesh(new THREE.BoxGeometry(0.28, 0.42, 1.32), trimMat);
                headBeam.position.set(-10.05, 3.22, stairZ);
                grp.add(wallL, wallR, headBeam);

                // 10 anak tangga keramik abu-abu gelap menanjak ke Timur (+X) menuju bordes lantai 2
                for (let s = 0; s < 10; s++) {
                    const h = (s + 1) * 0.22;
                    const sx = -9.95 + s * 0.44;
                    const step = new THREE.Mesh(new THREE.BoxGeometry(0.46, h, stairW), stepMat);
                    step.position.set(sx, h / 2 + 0.06, stairZ);
                    const nose = new THREE.Mesh(new THREE.BoxGeometry(0.06, 0.04, stairW), nosingMat);
                    nose.position.set(sx - 0.20, h + 0.06, stairZ);
                    grp.add(step, nose);
                }
                // Bordes tangga & lanjutan naik hingga lantai 2 + pagar pengaman lubang tangga di lantai 2 (memisahkan X-8 & R. OSIS)
                const landing = new THREE.Mesh(new THREE.BoxGeometry(1.55, 0.22, 1.45), stepMat);
                landing.position.set(-4.75, 2.25, stairZ);
                const rampUp = new THREE.Mesh(new THREE.BoxGeometry(2.8, 0.22, 1.15), stepMat);
                rampUp.rotation.z = 0.50;
                rampUp.position.set(-6.2, 3.02, stairZ);
                const topCol = new THREE.Mesh(new THREE.BoxGeometry(0.24, 1.5, 0.24), trimMat);
                topCol.position.set(-4.15, 2.95, 8.65);
                const topLandingDeck = new THREE.Mesh(new THREE.BoxGeometry(1.9, 0.20, 1.32), floorMat);
                topLandingDeck.position.set(-9.15, 3.88, stairZ);
                const stairRailTop = new THREE.Mesh(new THREE.BoxGeometry(1.85, 0.06, 0.06), trimMat);
                stairRailTop.position.set(-8.15, 4.75, 8.58);
                grp.add(landing, rampUp, topCol, topLandingDeck, stairRailTop);

                // === RUANG POLSIS (pintu kayu coklat kemerahan tepat di kanan tangga, z = 9.85 .. 10.75) ===
                const polsisWall = new THREE.Mesh(new THREE.BoxGeometry(0.18, 3.60, 1.05), whiteMat);
                polsisWall.position.set(-10.08, 1.90, 10.30);
                const polsisDoor = new THREE.Mesh(new THREE.BoxGeometry(0.08, 2.15, 0.82), woodDoorMat);
                polsisDoor.position.set(-10.16, 1.25, 10.30);
                const polsisTransom = new THREE.Mesh(new THREE.BoxGeometry(0.08, 0.42, 0.82), trimMat);
                polsisTransom.position.set(-10.16, 2.55, 10.30);
                const polsisSign = new THREE.Mesh(new THREE.BoxGeometry(0.06, 0.22, 0.55), whiteMat);
                polsisSign.position.set(-10.20, 2.78, 10.30);
                const polsisPillar = new THREE.Mesh(new THREE.BoxGeometry(0.26, 3.60, 0.26), trimMat);
                polsisPillar.position.set(-10.12, 1.90, 10.92);
                grp.add(polsisWall, polsisDoor, polsisTransom, polsisSign, polsisPillar);

                return grp;
            }

            // Ruang OSIS Lantai 2 (bersebelahan di selatan Tangga L1-L2, memakai eksterior & selasar Lantai 2 yang sama dengan X-8)
            function buildRuangOsisGroup(fac, floorY) {
                const fw = fac.w || 6.2;
                const fd = fac.d || 4.2;
                const wallH = 3.60;
                const grp = new THREE.Group();
                grp.position.set(fac.x, floorY, fac.z);

                const floorMesh = new THREE.Mesh(
                    new THREE.BoxGeometry(fw, 0.25, fd),
                    new THREE.MeshLambertMaterial({ color: 0xf1f5f9 })
                );
                floorMesh.position.y = 0.125;
                floorMesh.receiveShadow = true;
                grp.add(floorMesh);

                let wallColor = 0xe2e8f0;
                let wallOpacity = 0.72;
                if (viewMode === 'sarana') {
                    wallColor = fac.sarana_status === 'baik' ? 0x10b981 : (fac.sarana_status === 'perawatan' ? 0xf59e0b : (fac.sarana_status === 'rusak' ? 0xef4444 : 0xe2e8f0));
                    wallOpacity = 0.75;
                }
                const wallMat = new THREE.MeshLambertMaterial({ color: wallColor, transparent: true, opacity: wallOpacity });
                const darkMat = new THREE.MeshLambertMaterial({ color: 0x1e293b });
                const woodMat = new THREE.MeshLambertMaterial({ color: 0x7c2d12 });
                const glassMat = new THREE.MeshLambertMaterial({ color: 0x93c5fd, transparent: true, opacity: 0.45 });

                // Dinding Timur (+X), Selatan (+Z), Utara (-Z berbatasan langsung dengan Tangga L1-L2)
                const eastWall = new THREE.Mesh(new THREE.BoxGeometry(0.20, wallH, fd), wallMat);
                eastWall.position.set(fw / 2 - 0.10, wallH / 2 + 0.2, 0);
                const southWall = new THREE.Mesh(new THREE.BoxGeometry(fw, wallH, 0.20), wallMat);
                southWall.position.set(0, wallH / 2 + 0.2, fd / 2 - 0.10);
                const northWall = new THREE.Mesh(new THREE.BoxGeometry(fw, wallH, 0.20), wallMat);
                northWall.position.set(0, wallH / 2 + 0.2, -fd / 2 + 0.10);
                grp.add(eastWall, southWall, northWall);

                // Fasad Barat (-X) menghadap selasar Lantai 2: pintu kayu + kaca jendela serasi dengan X-7 & X-8
                const westX = -fw / 2 + 0.10;
                const sill = new THREE.Mesh(new THREE.BoxGeometry(0.18, 0.95, fd), wallMat);
                sill.position.set(westX, 0.65, 0);
                const transom = new THREE.Mesh(new THREE.BoxGeometry(0.18, 1.15, fd), wallMat);
                transom.position.set(westX, 3.22, 0);
                const doorFrame = new THREE.Mesh(new THREE.BoxGeometry(0.22, 2.25, 1.15), darkMat);
                doorFrame.position.set(westX, 1.32, -1.25);
                const doorLeaf = new THREE.Mesh(new THREE.BoxGeometry(0.24, 2.12, 0.95), woodMat);
                doorLeaf.position.set(westX, 1.26, -1.25);
                const glassStrip = new THREE.Mesh(new THREE.BoxGeometry(0.10, 1.40, 2.55), glassMat);
                glassStrip.position.set(westX, 1.85, 0.68);
                grp.add(sill, transom, doorFrame, doorLeaf, glassStrip);

                // Interior OSIS: meja rapat panjang + kursi + papan program kerja + bendera Merah Putih & OSIS
                const a = getHumanAssets();
                const tableTop = new THREE.Mesh(new THREE.BoxGeometry(1.45, 0.08, 2.45), new THREE.MeshLambertMaterial({ color: 0x92400e }));
                tableTop.position.set(0.25, 0.80, 0.15);
                const tableBase = new THREE.Mesh(new THREE.BoxGeometry(1.15, 0.65, 2.15), darkMat);
                tableBase.position.set(0.25, 0.45, 0.15);
                grp.add(tableTop, tableBase);

                [-0.65, 0.15, 0.95].forEach(cz => {
                    [-0.68, 1.18].forEach(cx => {
                        const seat = new THREE.Mesh(a.chairSeatGeo, a.chairMat);
                        seat.position.set(cx, 0.42, cz);
                        grp.add(seat);
                    });
                });

                const board = new THREE.Mesh(new THREE.BoxGeometry(0.08, 1.15, 2.10), new THREE.MeshLambertMaterial({ color: 0xf8fafc }));
                board.position.set(fw / 2 - 0.24, 1.85, 0.1);
                const boardFrame = new THREE.Mesh(new THREE.BoxGeometry(0.10, 1.25, 2.20), darkMat);
                boardFrame.position.set(fw / 2 - 0.25, 1.85, 0.1);
                grp.add(boardFrame, board);

                // Tiang bendera Merah Putih & bendera OSIS di sudut Tenggara
                [[fw / 2 - 0.55, fd / 2 - 0.55, 0xef4444], [fw / 2 - 0.55, fd / 2 - 0.95, 0xfacc15]].forEach(([fx, fz, col]) => {
                    const pole = new THREE.Mesh(new THREE.CylinderGeometry(0.03, 0.03, 2.25, 6), new THREE.MeshLambertMaterial({ color: 0x94a3b8 }));
                    pole.position.set(fx, 1.35, fz);
                    const flag = new THREE.Mesh(new THREE.BoxGeometry(0.04, 0.52, 0.72), new THREE.MeshLambertMaterial({ color: col }));
                    flag.position.set(fx, 2.18, fz - 0.28);
                    grp.add(pole, flag);
                });

                return grp;
            }

            function buildKantinSouthGroup(fac, floorY) {
                const fw = fac.w || 6.2;
                const fd = fac.d || 4.2;
                const grp = new THREE.Group();
                grp.position.set(fac.x, floorY, fac.z);

                const floorMesh = new THREE.Mesh(
                    new THREE.BoxGeometry(fw, 0.25, fd),
                    new THREE.MeshLambertMaterial({ color: 0xf1f5f9 })
                );
                floorMesh.position.y = 0.125;
                grp.add(floorMesh);

                let wallCol = 0xf8fafc;
                if (viewMode === 'sarana') {
                    wallCol = fac.sarana_status === 'baik' ? 0x10b981 : (fac.sarana_status === 'perawatan' ? 0xf59e0b : (fac.sarana_status === 'rusak' ? 0xef4444 : 0xfde68a));
                }
                const wallMat = new THREE.MeshLambertMaterial({ color: wallCol, transparent: true, opacity: 0.78 });
                const trimMat = new THREE.MeshLambertMaterial({ color: 0x1e293b });
                const aluMat = new THREE.MeshLambertMaterial({ color: 0x94a3b8 });
                const glassMat = new THREE.MeshLambertMaterial({ color: 0xbae6fd, transparent: true, opacity: 0.45 });
                const woodMat = new THREE.MeshLambertMaterial({ color: 0xd97706 });

                // Dinding belakang (+X), sisi kanan (+Z), dan pembatas utara berbatasan dengan Polsis (-Z) hingga dak Ruang OSIS
                const backWall = new THREE.Mesh(new THREE.BoxGeometry(0.18, 3.60, fd), wallMat);
                backWall.position.set(fw / 2 - 0.09, 2.00, 0);
                const southWall = new THREE.Mesh(new THREE.BoxGeometry(fw, 3.60, 0.18), wallMat);
                southWall.position.set(0, 2.00, fd / 2 - 0.09);
                const northDivider = new THREE.Mesh(new THREE.BoxGeometry(fw, 3.60, 0.20), wallMat);
                northDivider.position.set(0, 2.00, -fd / 2 + 0.10);
                grp.add(backWall, southWall, northDivider);

                // Fasad depan Koperasi SMAN 4 (-X): balok dinding putih atas, papan merah "KOPERASI SMAN 4", rolling door & tiang tengah
                const frontX = -fw / 2 + 0.09;
                const headerWall = new THREE.Mesh(new THREE.BoxGeometry(0.18, 1.30, fd), wallMat);
                headerWall.position.set(frontX, 3.15, 0);
                const redBanner = new THREE.Mesh(
                    new THREE.BoxGeometry(0.06, 0.56, 1.55),
                    new THREE.MeshLambertMaterial({ color: 0xdc2626 })
                );
                redBanner.position.set(frontX - 0.10, 3.05, 0.25);
                const bannerTag = new THREE.Mesh(new THREE.BoxGeometry(0.08, 0.14, 0.28), new THREE.MeshLambertMaterial({ color: 0xf8fafc }));
                bannerTag.position.set(frontX - 0.10, 2.66, 0.25);
                const centerPost = new THREE.Mesh(new THREE.BoxGeometry(0.08, 2.25, 0.08), aluMat);
                centerPost.position.set(frontX, 1.35, 0.25);
                // Rolling door abu-abu setengah terbuka di bilik kanan (+Z)
                const rollingDoor = new THREE.Mesh(new THREE.BoxGeometry(0.08, 0.85, 1.75), aluMat);
                rollingDoor.position.set(frontX + 0.15, 2.05, 1.15);
                const rightPillar = new THREE.Mesh(new THREE.BoxGeometry(0.24, 3.60, 0.24), trimMat);
                rightPillar.position.set(frontX, 2.00, fd / 2 - 0.12);
                grp.add(headerWall, redBanner, bannerTag, centerPost, rollingDoor, rightPillar);

                // 2 Kulkas minuman kaca di sisi kiri dalam + Freezer es krim kuning (Joyday) di depannya
                [-0.95, -0.35].forEach((cz, ci) => {
                    const coolerBody = new THREE.Mesh(new THREE.BoxGeometry(0.58, 1.65, 0.54), new THREE.MeshLambertMaterial({ color: 0xf8fafc }));
                    coolerBody.position.set(-1.35, 1.05, cz);
                    const coolerGlass = new THREE.Mesh(new THREE.BoxGeometry(0.06, 1.30, 0.46), new THREE.MeshLambertMaterial({ color: ci === 0 ? 0x38bdf8 : 0xbae6fd }));
                    coolerGlass.position.set(-1.65, 1.05, cz);
                    grp.add(coolerBody, coolerGlass);
                });
                const freezerYellow = new THREE.Mesh(
                    new THREE.BoxGeometry(0.65, 0.78, 0.92),
                    new THREE.MeshLambertMaterial({ color: 0xfacc15 })
                );
                freezerYellow.position.set(-2.35, 0.62, -0.88);
                grp.add(freezerYellow);

                // Etalase kaca jajanan & rak display merah (GoPay) di sisi kanan
                const etalaseBase = new THREE.Mesh(new THREE.BoxGeometry(0.68, 0.52, 1.65), aluMat);
                etalaseBase.position.set(-1.45, 0.50, 0.95);
                const etalaseGlass = new THREE.Mesh(new THREE.BoxGeometry(0.62, 0.68, 1.60), glassMat);
                etalaseGlass.position.set(-1.45, 1.10, 0.95);
                const redStand = new THREE.Mesh(new THREE.BoxGeometry(0.42, 1.15, 0.45), new THREE.MeshLambertMaterial({ color: 0xef4444 }));
                redStand.position.set(-2.30, 0.80, 1.65);
                grp.add(etalaseBase, etalaseGlass, redStand);

                // Pelataran depan & 2 set Meja Makan Kayu + Bangku Kantin berkaki besi hitam
                const frontPad = new THREE.Mesh(new THREE.BoxGeometry(3.2, 0.22, fd + 1.8), new THREE.MeshLambertMaterial({ color: 0xcbd5e1 }));
                frontPad.position.set(-fw / 2 - 1.55, 0.11, 0.75);
                grp.add(frontPad);

                [-fw / 2 - 0.95, -fw / 2 - 2.05].forEach(tx => {
                    const tblTop = new THREE.Mesh(new THREE.BoxGeometry(0.56, 0.06, 2.35), woodMat);
                    tblTop.position.set(tx, 0.82, 0.95);
                    const legA = new THREE.Mesh(new THREE.BoxGeometry(0.48, 0.58, 0.06), trimMat);
                    legA.position.set(tx, 0.50, -0.08);
                    const legB = legA.clone();
                    legB.position.z = 1.98;
                    const benchTop = new THREE.Mesh(new THREE.BoxGeometry(0.32, 0.05, 2.35), woodMat);
                    benchTop.position.set(tx + 0.44, 0.48, 0.95);
                    grp.add(tblTop, legA, legB, benchTop);
                });

                // Lorong sisi kanan Kantin (+Z): dinding lorong, mading biru PATAS rata dinding, bangku beton & pot tanaman
                const madingFrame = new THREE.Mesh(new THREE.BoxGeometry(1.52, 1.18, 0.08), trimMat);
                madingFrame.position.set(0.35, 1.65, fd / 2 + 0.04);
                const mading = new THREE.Mesh(new THREE.BoxGeometry(1.40, 1.06, 0.10), new THREE.MeshLambertMaterial({ color: 0x1d4ed8 }));
                mading.position.set(0.35, 1.65, fd / 2 + 0.05);
                const concreteBench = new THREE.Mesh(new THREE.BoxGeometry(1.65, 0.42, 0.48), new THREE.MeshLambertMaterial({ color: 0xe2e8f0 }));
                concreteBench.position.set(0.35, 0.36, fd / 2 + 0.34);
                const potMat = new THREE.MeshLambertMaterial({ color: 0x475569 });
                const leafMat = new THREE.MeshLambertMaterial({ color: 0x15803d });
                [-0.65, 1.35].forEach(px => {
                    const pot = new THREE.Mesh(new THREE.BoxGeometry(0.32, 0.32, 0.32), potMat);
                    pot.position.set(px, 0.28, fd / 2 + 0.32);
                    const leaf = new THREE.Mesh(new THREE.DodecahedronGeometry(0.24, 0), leafMat);
                    leaf.position.set(px, 0.56, fd / 2 + 0.32);
                    grp.add(pot, leaf);
                });
                grp.add(madingFrame, mading, concreteBench);

                return grp;
            }

            function buildSouthHallwayProps() {
                const grp = new THREE.Group();
                const tileHallMat = new THREE.MeshLambertMaterial({ color: 0xc2a385 }); // keramik coklat motif lorong kantin -> lab fisika
                const roofSlabMat = new THREE.MeshLambertMaterial({ color: 0x94a3b8, transparent: true, opacity: 0.72 });
                const trimMat = new THREE.MeshLambertMaterial({ color: 0x1e293b });

                // 1. Lorong beratap penghubung Kantin (z=14.1) -> Lab. Fisika / Gedung Selatan (z=17.25) & belok ke XII-8, XII-10, XII-9, XII-11
                const mainWalk = new THREE.Mesh(new THREE.BoxGeometry(4.4, 0.16, 3.4), tileHallMat);
                mainWalk.position.set(-7.9, 0.08, 15.7);
                const mainRoof = new THREE.Mesh(new THREE.BoxGeometry(4.6, 0.16, 3.4), roofSlabMat);
                mainRoof.position.set(-7.9, 3.30, 15.7);
                grp.add(mainWalk, mainRoof);

                // Tiang lorong di tepi menghadap lapangan basket & sambungan XII-8
                [15.4, 17.0].forEach(pz => {
                    const colL = new THREE.Mesh(new THREE.BoxGeometry(0.26, 3.22, 0.26), trimMat);
                    colL.position.set(-10.0, 1.61, pz);
                    const colR = new THREE.Mesh(new THREE.BoxGeometry(0.26, 3.22, 0.26), trimMat);
                    colR.position.set(-5.85, 1.61, pz);
                    grp.add(colL, colR);
                });

                // 2. Selasar penghubung dari Lab. Fisika/Kantin ke lorong lebar Utara XII-8/9 & koridor tengah menuju XII-10/11
                const branchNorth = new THREE.Mesh(new THREE.BoxGeometry(17.5, 0.16, 1.85), tileHallMat);
                branchNorth.position.set(2.8, 0.08, 16.2);
                const northWideHallL1 = new THREE.Mesh(new THREE.BoxGeometry(7.30, 0.16, 3.60), tileHallMat);
                northWideHallL1.position.set(-2.00, 0.08, 17.60);
                const branchNorthRoof = new THREE.Mesh(new THREE.BoxGeometry(17.5, 0.24, 1.95), roofSlabMat);
                branchNorthRoof.position.set(2.8, 3.68, 16.2);
                const centerCourtyardFloor = new THREE.Mesh(new THREE.BoxGeometry(3.85, 0.14, 13.6), tileHallMat);
                centerCourtyardFloor.position.set(3.0, 0.07, 23.2);
                const centerBreezeway = new THREE.Mesh(new THREE.BoxGeometry(10.0, 0.16, 2.10), tileHallMat);
                centerBreezeway.position.set(6.4, 0.08, 23.2);
                const westLink = new THREE.Mesh(new THREE.BoxGeometry(1.10, 0.16, 12.2), tileHallMat);
                westLink.position.set(-5.65, 0.08, 22.8);
                grp.add(branchNorth, northWideHallL1, branchNorthRoof, centerCourtyardFloor, centerBreezeway, westLink);

                [-2.2, 1.4, 4.8, 8.2, 11.2].forEach(px => {
                    const col = new THREE.Mesh(new THREE.BoxGeometry(0.24, 3.60, 0.24), trimMat);
                    col.position.set(px, 1.80, 15.4);
                    grp.add(col);
                });

                return grp;
            }

            function buildSouthStairAndBalconyL2Props(includeFloor2Balcony) {
                const grp = new THREE.Group();
                const stairMat = new THREE.MeshLambertMaterial({ color: 0xe2e8f0 });
                const creamFloorMat = new THREE.MeshLambertMaterial({ color: 0xf1ede4 });
                const whiteMat = new THREE.MeshLambertMaterial({ color: 0xf8fafc });
                const redTrimMat = new THREE.MeshLambertMaterial({ color: 0xb91c1c });
                const fasciaMat = new THREE.MeshLambertMaterial({ color: 0x475569 });
                const railMat = new THREE.MeshLambertMaterial({ color: 0x1e293b });

                // A. Tangga Naik Lantai 2 tepat di celah antara kelas XII-10 (z=17.1..22.1) & XII-11 (z=24.3..29.3)
                const stairMidZ = 23.20;
                // Flight bawah: naik ke Timur (+X) dari x=4.9 (y=0) menuju bordes tengah di x=9.7..11.1 (y=1.90) di sisi Selatan (z=23.68)
                for (let i = 0; i < 8; i++) {
                    const sx = 5.15 + i * 0.56;
                    const sy = (i + 0.5) * 0.235;
                    const step = new THREE.Mesh(new THREE.BoxGeometry(0.56, 0.24, 0.92), stairMat);
                    step.position.set(sx, sy, 23.68);
                    grp.add(step);
                }
                const midLanding = new THREE.Mesh(new THREE.BoxGeometry(1.55, 0.22, 2.02), stairMat);
                midLanding.position.set(10.35, 1.88, stairMidZ);
                const landingSupport = new THREE.Mesh(new THREE.BoxGeometry(0.22, 1.88, 0.22), railMat);
                landingSupport.position.set(10.95, 0.94, 22.30);
                const landingSupport2 = new THREE.Mesh(new THREE.BoxGeometry(0.22, 1.88, 0.22), railMat);
                landingSupport2.position.set(10.95, 0.94, 24.10);
                grp.add(midLanding, landingSupport, landingSupport2);

                // Flight atas: berbalik naik ke Barat (-X) dari bordes (x=9.5, y=1.90) ke lantai 2 di x=4.7 (y=3.80) di sisi Utara (z=22.72)
                for (let i = 0; i < 8; i++) {
                    const sx = 9.35 - i * 0.58;
                    const sy = 1.98 + (i + 0.5) * 0.235;
                    const step = new THREE.Mesh(new THREE.BoxGeometry(0.58, 0.24, 0.92), stairMat);
                    step.position.set(sx, sy, 22.72);
                    grp.add(step);
                }
                const stairTopPlatform = new THREE.Mesh(new THREE.BoxGeometry(0.95, 0.22, 2.04), creamFloorMat);
                stairTopPlatform.position.set(4.90, 3.91, stairMidZ);
                grp.add(stairTopPlatform);

                // Pegangan railing tangga kiri/kanan + tiang tengah bordes
                const lowerRail = new THREE.Mesh(new THREE.BoxGeometry(4.65, 0.06, 0.06), railMat);
                lowerRail.position.set(7.25, 1.75, 24.12);
                lowerRail.rotation.z = 0.39;
                const upperRail = new THREE.Mesh(new THREE.BoxGeometry(4.80, 0.06, 0.06), railMat);
                upperRail.position.set(7.15, 3.65, 22.28);
                upperRail.rotation.z = -0.39;
                const centerRail = new THREE.Mesh(new THREE.BoxGeometry(4.40, 0.06, 0.06), railMat);
                centerRail.position.set(7.35, 2.75, stairMidZ);
                const midWallDivider = new THREE.Mesh(new THREE.BoxGeometry(4.55, 0.65, 0.08), whiteMat);
                midWallDivider.position.set(7.25, 2.30, stairMidZ);
                const endSafetyRail = new THREE.Mesh(new THREE.BoxGeometry(0.08, 0.85, 2.02), whiteMat);
                endSafetyRail.position.set(11.06, 2.38, stairMidZ);
                const endSafetyCap = new THREE.Mesh(new THREE.BoxGeometry(0.14, 0.08, 2.06), redTrimMat);
                endSafetyCap.position.set(11.06, 2.82, stairMidZ);
                grp.add(lowerRail, upperRail, centerRail, midWallDivider, endSafetyRail, endSafetyCap);

                // B. Lorong / Koridor Lantai 2 Sayap Selatan menyatu penuh tanpa sekat tengah (X-9/X-10 berhadapan langsung dengan X-11/X-12)
                if (includeFloor2Balcony) {
                    const baseY = 3.8;
                    const hallFloor = new THREE.Mesh(new THREE.BoxGeometry(3.60, 0.22, 13.40), creamFloorMat);
                    hallFloor.position.set(3.00, baseY + 0.11, 22.60);
                    hallFloor.receiveShadow = true;
                    grp.add(hallFloor);

                    // Penutup ujung Selatan lorong (z = 29.22) agar aman + jembatan Utara ke arah Perpustakaan (x = -6.0..+4.8)
                    const southEndPar = new THREE.Mesh(new THREE.BoxGeometry(3.60, 0.86, 0.16), whiteMat);
                    southEndPar.position.set(3.00, baseY + 0.64, 29.22);
                    const southEndCap = new THREE.Mesh(new THREE.BoxGeometry(3.64, 0.08, 0.22), redTrimMat);
                    southEndCap.position.set(3.00, baseY + 1.09, 29.22);

                    // Lantai penyambung utuh Ruang OSIS <-> Perpustakaan <-> Lorong lebar Utara X-9 <-> X-10 <-> X-11 <-> X-12
                    const junctionOsisFloor = new THREE.Mesh(new THREE.BoxGeometry(6.30, 0.22, 5.95), creamFloorMat);
                    junctionOsisFloor.position.set(-7.00, baseY + 0.11, 17.075);
                    const junctionStepParE = new THREE.Mesh(new THREE.BoxGeometry(0.16, 0.86, 1.95), whiteMat);
                    junctionStepParE.position.set(-3.93, baseY + 0.64, 15.00);
                    const junctionStepCapE = new THREE.Mesh(new THREE.BoxGeometry(0.22, 0.08, 2.00), redTrimMat);
                    junctionStepCapE.position.set(-3.93, baseY + 1.09, 15.00);
                    const junctionSupCol = new THREE.Mesh(new THREE.BoxGeometry(0.24, 3.80, 0.24), fasciaMat);
                    junctionSupCol.position.set(-5.65, 1.90, 16.20);

                    // Sisa ruang Utara dari X-9/X-10 (z = 15.90 .. 19.35) menjadi lorong lebar penghubung dari Perpustakaan menuju X-9, X-10, X-11, X-12
                    const northLinkFloor = new THREE.Mesh(new THREE.BoxGeometry(6.60, 0.22, 3.55), creamFloorMat);
                    northLinkFloor.position.set(-1.90, baseY + 0.11, 17.60);
                    const westAccessFloorL2 = new THREE.Mesh(new THREE.BoxGeometry(1.15, 0.22, 12.60), creamFloorMat);
                    westAccessFloorL2.position.set(-5.65, baseY + 0.11, 22.80);
                    const westAccessEndPar = new THREE.Mesh(new THREE.BoxGeometry(1.15, 0.86, 0.16), whiteMat);
                    westAccessEndPar.position.set(-5.65, baseY + 0.64, 29.02);
                    const westAccessEndCap = new THREE.Mesh(new THREE.BoxGeometry(1.20, 0.08, 0.22), redTrimMat);
                    westAccessEndCap.position.set(-5.65, baseY + 1.09, 29.02);
                    const northLinkParN = new THREE.Mesh(new THREE.BoxGeometry(8.80, 0.86, 0.16), whiteMat);
                    northLinkParN.position.set(0.40, baseY + 0.64, 15.90);
                    const northLinkCapN = new THREE.Mesh(new THREE.BoxGeometry(8.84, 0.08, 0.22), redTrimMat);
                    northLinkCapN.position.set(0.40, baseY + 1.09, 15.90);
                    grp.add(
                        southEndPar, southEndCap, junctionOsisFloor, junctionStepParE, junctionStepCapE,
                        junctionSupCol, northLinkFloor, westAccessFloorL2,
                        westAccessEndPar, westAccessEndCap, northLinkParN, northLinkCapN
                    );

                    // Lis balok atas L1 & L2 di tepi koridor + tiang penopang utuh L1-L2 agar sambungan menyatu mulus
                    [1.34, 4.66].forEach(ex => {
                        const l1Beam = new THREE.Mesh(new THREE.BoxGeometry(0.28, 0.30, 13.45), fasciaMat);
                        l1Beam.position.set(ex, baseY - 0.15, 22.60);
                        const edgeFascia = new THREE.Mesh(new THREE.BoxGeometry(0.28, 0.32, 13.45), fasciaMat);
                        edgeFascia.position.set(ex, baseY + 3.55, 22.60);
                        grp.add(l1Beam, edgeFascia);
                    });
                    [16.2, 19.6, 22.1, 24.3, 26.8, 29.1].forEach(pz => {
                        const tieBeam = new THREE.Mesh(new THREE.BoxGeometry(3.60, 0.24, 0.22), fasciaMat);
                        tieBeam.position.set(3.00, baseY + 3.56, pz);
                        grp.add(tieBeam);
                        [1.34, 4.66].forEach(px => {
                            const colL1 = new THREE.Mesh(new THREE.BoxGeometry(0.24, 3.80, 0.24), fasciaMat);
                            colL1.position.set(px, 1.90, pz);
                            const col = new THREE.Mesh(new THREE.BoxGeometry(0.24, 3.60, 0.24), fasciaMat);
                            col.position.set(px, baseY + 1.90, pz);
                            grp.add(colL1, col);
                        });
                    });
                }

                return grp;
            }

            function buildPanggungSeniGroup() {
                const grp = new THREE.Group();
                const stageX = -13.15;
                const stageZ = 20.6;
                const whiteTileMat = new THREE.MeshLambertMaterial({ color: 0xf8fafc });
                const woodDeckMat = new THREE.MeshLambertMaterial({ color: 0x92400e });
                const woodBoxMat = new THREE.MeshLambertMaterial({ color: 0xb45309 });
                const trimMat = new THREE.MeshLambertMaterial({ color: 0x1e293b });
                const aluMat = new THREE.MeshLambertMaterial({ color: 0xd1d5db });
                const blueFenceMat = new THREE.MeshLambertMaterial({ color: 0x38bdf8, transparent: true, opacity: 0.65 });
                const canopyMat = new THREE.MeshLambertMaterial({ color: 0xfef3c7, transparent: true, opacity: 0.58, side: THREE.DoubleSide });

                // Panggung Apresiasi Seni antara Lapangan Basket (-14.45) dan Lab. Fisika (-12.0), sisi Utara dari Taman Hidroponik
                const stageBase = new THREE.Mesh(new THREE.BoxGeometry(2.35, 0.72, 4.3), whiteTileMat);
                stageBase.position.set(stageX, 0.36, stageZ);
                const stageDeck = new THREE.Mesh(new THREE.BoxGeometry(2.42, 0.08, 4.38), woodDeckMat);
                stageDeck.position.set(stageX, 0.76, stageZ);
                grp.add(stageBase, stageDeck);

                // Tangga aluminium horizontal & kotak kayu pijakan di tepi depan panggung menghadap lapangan
                const ladderRail = new THREE.Mesh(new THREE.BoxGeometry(0.06, 0.22, 3.6), aluMat);
                ladderRail.position.set(stageX - 1.24, 0.36, stageZ - 0.10);
                const stepBox = new THREE.Mesh(new THREE.BoxGeometry(0.55, 0.36, 0.65), woodBoxMat);
                stepBox.position.set(stageX - 1.38, 0.18, stageZ + 1.85);
                grp.add(ladderRail, stepBox);

                // Papan tulis putih pengumuman di belakang sisi kiri panggung
                const wb = new THREE.Mesh(new THREE.BoxGeometry(0.08, 1.05, 1.45), whiteTileMat);
                wb.position.set(stageX + 0.85, 1.30, stageZ - 1.55);
                grp.add(wb);

                // Gerbang kawat biru di sisi utara panggung dekat lorong kantin
                const blueGate = new THREE.Mesh(new THREE.BoxGeometry(0.08, 2.25, 1.35), blueFenceMat);
                blueGate.position.set(stageX - 1.15, 1.15, 17.65);
                grp.add(blueGate);

                // Kanopi lengkung khas panggung apresiasi seni + tiang besi gelap
                const archGeo = new THREE.CylinderGeometry(3.45, 3.45, 3.10, 18, 1, true, -0.78, 1.56);
                const archRoof = new THREE.Mesh(archGeo, canopyMat);
                archRoof.rotation.z = Math.PI / 2;
                archRoof.position.set(stageX - 0.15, 1.15, stageZ);
                grp.add(archRoof);

                // Tiang penyangga depan kanopi panggung
                [stageZ - 2.30, stageZ + 2.30].forEach(pz => {
                    const col = new THREE.Mesh(new THREE.BoxGeometry(0.14, 3.55, 0.14), trimMat);
                    col.position.set(stageX - 1.35, 1.78, pz);
                    grp.add(col);
                });
                const frontTruss = new THREE.Mesh(new THREE.BoxGeometry(0.10, 0.12, 4.7), trimMat);
                frontTruss.position.set(stageX - 1.35, 3.52, stageZ);
                grp.add(frontTruss);

                return grp;
            }

            function buildLabFisikaGroup(fac, floorY) {
                const fw = fac.w || 6.0;
                const fd = fac.d || 6.0;
                const grp = new THREE.Group();
                grp.position.set(fac.x, floorY, fac.z);

                const floorMesh = new THREE.Mesh(
                    new THREE.BoxGeometry(fw, 0.25, fd),
                    new THREE.MeshLambertMaterial({ color: 0xf1f5f9 })
                );
                floorMesh.position.y = 0.125;
                grp.add(floorMesh);

                let wallCol = 0xf8fafc;
                if (viewMode === 'sarana') {
                    wallCol = fac.sarana_status === 'baik' ? 0x10b981 : (fac.sarana_status === 'perawatan' ? 0xf59e0b : (fac.sarana_status === 'rusak' ? 0xef4444 : 0xa5f3fc));
                }
                const wallMat = new THREE.MeshLambertMaterial({ color: wallCol, transparent: true, opacity: 0.72 });
                const trimMat = new THREE.MeshLambertMaterial({ color: 0x1e293b });
                const glassMat = new THREE.MeshLambertMaterial({ color: 0xbae6fd, transparent: true, opacity: 0.36 });

                const eastWall = new THREE.Mesh(new THREE.BoxGeometry(0.18, 3.60, fd), wallMat);
                eastWall.position.set(fw / 2 - 0.09, 2.00, 0);
                const southWall = new THREE.Mesh(new THREE.BoxGeometry(fw, 3.60, 0.18), wallMat);
                southWall.position.set(0, 2.00, fd / 2 - 0.09);
                const northWall = new THREE.Mesh(new THREE.BoxGeometry(fw, 3.60, 0.18), wallMat);
                northWall.position.set(0, 2.00, -fd / 2 + 0.09);
                grp.add(eastWall, southWall, northWall);

                // Fasad Barat (-X) tepat di belakang Panggung Apresiasi Seni: kusen jendela & pintu kaca gelap
                const frontX = -fw / 2 + 0.09;
                const hdrWall = new THREE.Mesh(new THREE.BoxGeometry(0.14, 1.24, fd), wallMat);
                hdrWall.position.set(frontX, 3.18, 0);
                const lowerWin = new THREE.Mesh(new THREE.BoxGeometry(0.14, 0.95, 2.4), wallMat);
                lowerWin.position.set(frontX, 0.72, 0.6);
                const winPane = new THREE.Mesh(new THREE.BoxGeometry(0.06, 1.25, 2.2), glassMat);
                winPane.position.set(frontX, 1.80, 0.6);
                const dblDoor = new THREE.Mesh(new THREE.BoxGeometry(0.08, 2.15, 1.45), glassMat);
                dblDoor.position.set(frontX, 1.32, -1.65);
                grp.add(hdrWall, lowerWin, winPane, dblDoor);

                [-fd / 2 + 0.2, -0.75, 2.0, fd / 2 - 0.2].forEach(pz => {
                    const pil = new THREE.Mesh(new THREE.BoxGeometry(0.24, 3.60, 0.24), trimMat);
                    pil.position.set(frontX - 0.02, 2.00, pz);
                    grp.add(pil);
                });

                // Meja praktikum Lab Fisika di dalam ruangan
                const labTblMat = new THREE.MeshLambertMaterial({ color: 0x0f766e });
                [-1.1, 1.1].forEach(lx => {
                    [-1.2, 1.2].forEach(lz => {
                        const tbl = new THREE.Mesh(new THREE.BoxGeometry(1.15, 0.68, 1.25), labTblMat);
                        tbl.position.set(lx + 0.2, 0.58, lz);
                        grp.add(tbl);
                    });
                });

                return grp;
            }

            // Perpustakaan Lantai 2 (tepat di atas Lab. Fisika, terhubung langsung lewat jembatan selasar Lantai 2 dari Ruang OSIS)
            function buildPerpustakaanGroup(fac, floorY) {
                const fw = fac.w || 6.0;
                const fd = fac.d || 6.0;
                const wallH = 3.60;
                const grp = new THREE.Group();
                grp.position.set(fac.x, floorY, fac.z);

                const floorMesh = new THREE.Mesh(
                    new THREE.BoxGeometry(fw, 0.25, fd),
                    new THREE.MeshLambertMaterial({ color: 0xf1f5f9 })
                );
                floorMesh.position.y = 0.125;
                floorMesh.receiveShadow = true;
                grp.add(floorMesh);

                let wallCol = 0xe2e8f0;
                let wallOp = 0.72;
                if (viewMode === 'sarana') {
                    wallCol = fac.sarana_status === 'baik' ? 0x10b981 : (fac.sarana_status === 'perawatan' ? 0xf59e0b : (fac.sarana_status === 'rusak' ? 0xef4444 : 0xfde68a));
                    wallOp = 0.75;
                }
                const wallMat = new THREE.MeshLambertMaterial({ color: wallCol, transparent: true, opacity: wallOp });
                const trimMat = new THREE.MeshLambertMaterial({ color: 0x1e293b });
                const woodMat = new THREE.MeshLambertMaterial({ color: 0x7c2d12 });
                const glassMat = new THREE.MeshLambertMaterial({ color: 0xbae6fd, transparent: true, opacity: 0.42 });

                // Dinding Timur (+X) & Selatan (+Z)
                const eastWall = new THREE.Mesh(new THREE.BoxGeometry(0.18, wallH, fd), wallMat);
                eastWall.position.set(fw / 2 - 0.09, wallH / 2 + 0.2, 0);
                const southWall = new THREE.Mesh(new THREE.BoxGeometry(fw, wallH, 0.18), wallMat);
                southWall.position.set(0, wallH / 2 + 0.2, fd / 2 - 0.09);
                grp.add(eastWall, southWall);

                // Fasad Utara (-Z) tepat di ujung jembatan selasar Lantai 2 (cx = -10.82 -> lokal x = -2.22): pintu masuk kaca + jendela baca
                const northZ = -fd / 2 + 0.09;
                const nHdr = new THREE.Mesh(new THREE.BoxGeometry(fw, 0.85, 0.16), wallMat);
                nHdr.position.set(0, 2.88, northZ);
                const nLowerRight = new THREE.Mesh(new THREE.BoxGeometry(3.2, 0.95, 0.16), wallMat);
                nLowerRight.position.set(1.4, 0.72, northZ);
                const nGlassRight = new THREE.Mesh(new THREE.BoxGeometry(3.0, 1.35, 0.08), glassMat);
                nGlassRight.position.set(1.4, 1.82, northZ);
                const doorFrame = new THREE.Mesh(new THREE.BoxGeometry(1.48, 2.25, 0.22), trimMat);
                doorFrame.position.set(-2.22, 1.32, northZ);
                const doorGlass = new THREE.Mesh(new THREE.BoxGeometry(1.30, 2.12, 0.10), glassMat);
                doorGlass.position.set(-2.22, 1.26, northZ);
                grp.add(nHdr, nLowerRight, nGlassRight, doorFrame, doorGlass);

                // Fasad Barat (-X) Perpustakaan sesuai foto: huruf PERPUSTAKAAN + logo, roster merah atas/bawah, pintu kaca, jendela 3 bilik, & rak sepatu
                const westX = -fw / 2 + 0.09;
                const whiteWallMat = new THREE.MeshLambertMaterial({ color: 0xf8fafc });
                const rosterRedMat = new THREE.MeshLambertMaterial({ color: 0x991b1b });
                const pillarGreyMat = new THREE.MeshLambertMaterial({ color: 0x475569 });
                const wSignWall = new THREE.Mesh(new THREE.BoxGeometry(0.16, wallH, 1.95), whiteWallMat);
                wSignWall.position.set(westX, wallH / 2 + 0.2, -fd / 2 + 0.98);
                const perpusCanvas = document.createElement('canvas');
                perpusCanvas.width = 256; perpusCanvas.height = 128;
                const pCtx = perpusCanvas.getContext('2d');
                pCtx.fillStyle = '#f8fafc'; pCtx.fillRect(0, 0, 256, 128);
                pCtx.fillStyle = '#1e293b'; pCtx.font = 'bold 24px sans-serif'; pCtx.textAlign = 'center';
                pCtx.fillText('PERPUSTAKAAN', 128, 34);
                pCtx.beginPath(); pCtx.arc(128, 78, 28, 0, Math.PI * 2); pCtx.fillStyle = '#0284c7'; pCtx.fill();
                pCtx.beginPath(); pCtx.arc(128, 78, 16, 0, Math.PI * 2); pCtx.fillStyle = '#facc15'; pCtx.fill();
                const perpusSignMesh = new THREE.Mesh(
                    new THREE.PlaneGeometry(1.45, 0.72),
                    new THREE.MeshBasicMaterial({ map: new THREE.CanvasTexture(perpusCanvas) })
                );
                perpusSignMesh.rotation.y = -Math.PI / 2;
                perpusSignMesh.position.set(westX - 0.10, 2.25, -fd / 2 + 0.98);
                const rosterLowSign = new THREE.Mesh(new THREE.BoxGeometry(0.18, 0.26, 1.65), rosterRedMat);
                rosterLowSign.position.set(westX, 0.48, -fd / 2 + 0.98);
                // Rak sepatu besi hitam 3 susun di depan tulisan Perpustakaan
                const rackFrame = new THREE.Mesh(new THREE.BoxGeometry(0.40, 0.72, 1.25), trimMat);
                rackFrame.position.set(westX - 0.42, 0.56, -fd / 2 + 0.98);
                // Pintu masuk kaca tengah + jendela kaca 3 daun sisi Selatan
                const wDoorFrame = new THREE.Mesh(new THREE.BoxGeometry(0.18, 2.20, 1.15), trimMat);
                wDoorFrame.position.set(westX, 1.32, -0.35);
                const wDoorPane = new THREE.Mesh(new THREE.BoxGeometry(0.08, 2.02, 0.95), glassMat);
                wDoorPane.position.set(westX, 1.28, -0.35);
                const wHdr = new THREE.Mesh(new THREE.BoxGeometry(0.16, 0.85, fd - 1.95), whiteWallMat);
                wHdr.position.set(westX, 2.88, 0.98);
                const wLower = new THREE.Mesh(new THREE.BoxGeometry(0.16, 0.95, 2.65), whiteWallMat);
                wLower.position.set(westX, 0.72, 1.55);
                const wPane = new THREE.Mesh(new THREE.BoxGeometry(0.06, 1.32, 2.35), glassMat);
                wPane.position.set(westX, 1.80, 1.55);
                const rosterTop = new THREE.Mesh(new THREE.BoxGeometry(0.18, 0.24, 2.35), rosterRedMat);
                rosterTop.position.set(westX, 2.74, 1.55);
                const rosterWinLow = new THREE.Mesh(new THREE.BoxGeometry(0.18, 0.24, 2.35), rosterRedMat);
                rosterWinLow.position.set(westX, 0.48, 1.55);
                grp.add(wSignWall, perpusSignMesh, rosterLowSign, rackFrame, wDoorFrame, wDoorPane, wHdr, wLower, wPane, rosterTop, rosterWinLow);

                // Selasar depan Perpustakaan (x = -fw/2 - 1.25 .. -fw/2) lengkap dengan kolom abu, lis atap merah, pot gantung, & terpal sudut
                const verFloor = new THREE.Mesh(new THREE.BoxGeometry(1.30, 0.20, fd), whiteWallMat);
                verFloor.position.set(-fw / 2 - 0.65, 0.10, 0);
                const verFascia = new THREE.Mesh(new THREE.BoxGeometry(1.42, 0.28, fd + 0.2), pillarGreyMat);
                verFascia.position.set(-fw / 2 - 0.65, wallH - 0.08, 0);
                const verRedSoffit = new THREE.Mesh(new THREE.BoxGeometry(0.16, 0.10, fd), rosterRedMat);
                verRedSoffit.position.set(-fw / 2 - 1.24, wallH - 0.22, 0);
                const tarpBox = new THREE.Mesh(new THREE.BoxGeometry(0.95, 0.85, 0.85), new THREE.MeshLambertMaterial({ color: 0x15803d }));
                tarpBox.position.set(-fw / 2 - 0.55, 0.62, fd / 2 - 0.55);
                grp.add(verFloor, verFascia, verRedSoffit, tarpBox);
                [-fd / 2 + 0.2, -1.0, 0.35, fd / 2 - 0.2].forEach(pz => {
                    const pil = new THREE.Mesh(new THREE.BoxGeometry(0.24, wallH - 0.12, 0.24), pillarGreyMat);
                    pil.position.set(-fw / 2 - 1.18, (wallH - 0.12) / 2 + 0.12, pz);
                    const wallPil = new THREE.Mesh(new THREE.BoxGeometry(0.20, wallH - 0.12, 0.20), pillarGreyMat);
                    wallPil.position.set(westX - 0.03, (wallH - 0.12) / 2 + 0.12, pz);
                    grp.add(pil, wallPil);
                });

                // === TAMAN HIDROPONIK MENGHADAP KE LAPANGAN BASKET (sisi Selatan Panggung Seni, depan Perpustakaan z = 23..26) ===
                const gravelMat = new THREE.MeshLambertMaterial({ color: 0x334155 });
                const leafDarkMat = new THREE.MeshLambertMaterial({ color: 0x15803d });
                const leafBrightMat = new THREE.MeshLambertMaterial({ color: 0x22c55e });
                const potBlackMat = new THREE.MeshLambertMaterial({ color: 0x111827 });
                const roofClearMat = new THREE.MeshLambertMaterial({ color: 0xe0f2fe, transparent: true, opacity: 0.45, side: THREE.DoubleSide });
                // Dak taman kerikil gelap di depan koridor Perpustakaan menghadap lapangan (-X = -14.45 .. -13.25, z = 23.0 .. 26.0)
                const hidroDeck = new THREE.Mesh(new THREE.BoxGeometry(1.30, 0.24, 3.00), gravelMat);
                hidroDeck.position.set(-fw / 2 - 1.90, 0.08, 1.50);
                const hidroFascia = new THREE.Mesh(new THREE.BoxGeometry(1.42, 0.28, 3.10), pillarGreyMat);
                hidroFascia.position.set(-fw / 2 - 1.92, -0.14, 1.50);
                // Dinding Lantai 1 bermural olahraga di bawah Taman Hidroponik + penopang dak
                const muralLower = new THREE.Mesh(new THREE.BoxGeometry(0.18, 3.55, 2.95), new THREE.MeshLambertMaterial({ color: 0x1e293b }));
                muralLower.position.set(-fw / 2 - 2.42, -1.98, 1.50);
                const muralGold = new THREE.Mesh(new THREE.BoxGeometry(0.20, 2.40, 0.90), new THREE.MeshLambertMaterial({ color: 0xeab308 }));
                muralGold.position.set(-fw / 2 - 2.43, -1.90, 0.60);
                const muralBlue = new THREE.Mesh(new THREE.BoxGeometry(0.20, 2.40, 1.55), new THREE.MeshLambertMaterial({ color: 0x2563eb }));
                muralBlue.position.set(-fw / 2 - 2.43, -1.90, 1.95);
                grp.add(hidroDeck, hidroFascia, muralLower, muralGold, muralBlue);

                // Rak instalasi pipa hidroponik putih + atap polycarbonate bening di tepi kiri Taman Hidroponik
                const hidroRack = new THREE.Mesh(new THREE.BoxGeometry(0.75, 1.45, 1.25), whiteWallMat);
                hidroRack.position.set(-fw / 2 - 1.85, 0.92, 0.55);
                const hidroCanopy = new THREE.Mesh(new THREE.BoxGeometry(1.05, 0.06, 1.45), roofClearMat);
                hidroCanopy.position.set(-fw / 2 - 1.85, 1.88, 0.55);
                hidroCanopy.rotation.z = 0.16;
                // Pohon hias tinggi ramping + deretan pot tanaman & tanaman menjuntai menghadap lapangan
                const tTrunk = new THREE.Mesh(new THREE.CylinderGeometry(0.07, 0.09, 3.10, 8), woodMat);
                tTrunk.position.set(-fw / 2 - 2.15, 1.72, 2.05);
                const tCrown = new THREE.Mesh(new THREE.DodecahedronGeometry(0.75, 0), leafDarkMat);
                tCrown.position.set(-fw / 2 - 2.15, 3.45, 2.05);
                grp.add(hidroRack, hidroCanopy, tTrunk, tCrown);
                for (let pi = 0; pi < 5; pi++) {
                    const pz = 0.25 + pi * 0.62;
                    const pot = new THREE.Mesh(new THREE.CylinderGeometry(0.18, 0.14, 0.30, 8), potBlackMat);
                    pot.position.set(-fw / 2 - 2.38, 0.34, pz);
                    const plant = new THREE.Mesh(
                        new THREE.DodecahedronGeometry(0.26, 0),
                        pi % 2 === 0 ? leafBrightMat : leafDarkMat
                    );
                    plant.position.set(-fw / 2 - 2.38, 0.62, pz);
                    const drape = new THREE.Mesh(new THREE.BoxGeometry(0.08, 1.35, 0.24), leafBrightMat);
                    drape.position.set(-fw / 2 - 2.55, -0.45, pz);
                    grp.add(pot, plant, drape);
                }

                // Interior Perpustakaan sepanjang X-9 & X-10: Rak buku bertingkat, buku warna-warni, & meja baca
                const bookColors = [0xef4444, 0x3b82f6, 0x10b981, 0xf59e0b, 0x8b5cf6];
                [[-1.8, 3.2], [0.1, 3.2], [1.9, 3.2], [1.9, 0.4], [1.9, -2.5], [-1.8, 0.6]].forEach(([sx, sz], ri) => {
                    const shelf = new THREE.Mesh(new THREE.BoxGeometry(0.46, 1.75, 1.85), woodMat);
                    shelf.position.set(sx, 1.12, sz);
                    grp.add(shelf);
                    [0.85, 1.35].forEach((by, bi) => {
                        const row = new THREE.Mesh(
                            new THREE.BoxGeometry(0.50, 0.26, 1.58),
                            new THREE.MeshLambertMaterial({ color: bookColors[(ri + bi) % bookColors.length] })
                        );
                        row.position.set(sx, by, sz);
                        grp.add(row);
                    });
                });

                const a = getHumanAssets();
                [[-0.6, -2.8], [0.8, -2.8], [-0.4, -0.2]].forEach(([tx, tz]) => {
                    const rTable = new THREE.Mesh(new THREE.BoxGeometry(0.95, 0.08, 1.95), new THREE.MeshLambertMaterial({ color: 0xd97706 }));
                    rTable.position.set(tx, 0.80, tz);
                    const rLeg = new THREE.Mesh(new THREE.BoxGeometry(0.75, 0.56, 1.65), trimMat);
                    rLeg.position.set(tx, 0.48, tz);
                    grp.add(rTable, rLeg);
                    [-0.5, 0.5].forEach(dz => {
                        const ch = new THREE.Mesh(a.chairSeatGeo, a.chairMat);
                        ch.position.set(tx + 0.65, 0.42, tz + dz);
                        grp.add(ch);
                    });
                });

                return grp;
            }

            function buildWcBlockGroup(fac, floorY) {
                const fw = fac.w || 5.6;
                const fd = fac.d || 4.2;
                const grp = new THREE.Group();
                grp.position.set(fac.x, floorY, fac.z);
                const isSouthCornerWc = (fac.label === 'WC Selatan Lt. 1' || fac.label === 'WC Selatan Lt. 2');
                const innerGrp = new THREE.Group();
                if (isSouthCornerWc) innerGrp.rotation.y = Math.PI;
                grp.add(innerGrp);

                const floorMesh = new THREE.Mesh(
                    new THREE.BoxGeometry(fw, 0.25, fd),
                    new THREE.MeshLambertMaterial({ color: 0xe0f2fe })
                );
                floorMesh.position.y = 0.125;
                innerGrp.add(floorMesh);

                let wallCol = 0xf8fafc;
                if (viewMode === 'sarana') {
                    wallCol = fac.sarana_status === 'baik' ? 0x10b981 : (fac.sarana_status === 'perawatan' ? 0xf59e0b : (fac.sarana_status === 'rusak' ? 0xef4444 : 0xbae6fd));
                }
                const wallMat = new THREE.MeshLambertMaterial({ color: wallCol, transparent: true, opacity: isSouthCornerWc ? 0.86 : 0.78 });
                const tileBlueMat = new THREE.MeshLambertMaterial({ color: 0x7dd3fc, transparent: true, opacity: 0.75 });
                const doorMat = new THREE.MeshLambertMaterial({ color: 0x334155 });
                const whiteCerMat = new THREE.MeshLambertMaterial({ color: 0xffffff });

                // Dinding luar WC menyatu penuh hingga dak Lantai 2 (y = 3.80)
                const backWall = new THREE.Mesh(new THREE.BoxGeometry(0.18, 3.60, fd), wallMat);
                backWall.position.set(fw / 2 - 0.09, 2.00, 0);
                const southWall = new THREE.Mesh(new THREE.BoxGeometry(fw, 3.60, 0.18), wallMat);
                southWall.position.set(0, 2.00, fd / 2 - 0.09);
                const northWall = new THREE.Mesh(new THREE.BoxGeometry(fw, 3.60, 0.18), wallMat);
                northWall.position.set(0, 2.00, -fd / 2 + 0.09);
                const frontHeader = new THREE.Mesh(new THREE.BoxGeometry(0.16, 1.15, fd), wallMat);
                frontHeader.position.set(-fw / 2 + 0.08, 3.22, 0);
                innerGrp.add(backWall, southWall, northWall, frontHeader);

                // Sekat bilik WC (3 bilik) + pintu bilik & kloset/bak air di dalam
                const spanZ = fd - 0.8;
                const stepZ = spanZ / 3;
                for (let bi = 0; bi < 3; bi++) {
                    const bz = -spanZ / 2 + stepZ * (bi + 0.5);
                    if (bi > 0) {
                        const div = new THREE.Mesh(new THREE.BoxGeometry(fw * 0.52, 2.10, 0.10), tileBlueMat);
                        div.position.set(fw * 0.18, 1.25, bz - stepZ / 2);
                        innerGrp.add(div);
                    }
                    const cubicleDoor = new THREE.Mesh(new THREE.BoxGeometry(0.06, 1.95, stepZ * 0.65), doorMat);
                    cubicleDoor.position.set(-0.25, 1.18, bz);
                    const toilet = new THREE.Mesh(new THREE.BoxGeometry(0.42, 0.42, 0.46), whiteCerMat);
                    toilet.position.set(fw / 2 - 0.65, 0.44, bz);
                    innerGrp.add(cubicleDoor, toilet);
                }

                // Meja wastafel di area depan kiri
                const sinkCounter = new THREE.Mesh(new THREE.BoxGeometry(0.55, 0.78, fd * 0.55), tileBlueMat);
                sinkCounter.position.set(-fw / 2 + 0.55, 0.55, 0);
                const sinkBasin = new THREE.Mesh(new THREE.BoxGeometry(0.36, 0.14, 0.46), whiteCerMat);
                sinkBasin.position.set(-fw / 2 + 0.55, 0.98, 0);
                innerGrp.add(sinkCounter, sinkBasin);

                if (isSouthCornerWc) {
                    // Eksterior tampak Barat (-X menghadap Lapangan Basket & samping Taman Hidroponik sesuai foto nyata)
                    const darkPilMat = new THREE.MeshLambertMaterial({ color: 0x1e293b });
                    const fasciaGreenMat = new THREE.MeshLambertMaterial({ color: 0x115e59 });
                    [-fd / 2 + 0.14, -0.35, fd / 2 - 0.14].forEach(pz => {
                        const pil = new THREE.Mesh(new THREE.BoxGeometry(0.22, 3.15, 0.20), darkPilMat);
                        pil.position.set(-fw / 2 - 0.02, 1.70, pz);
                        grp.add(pil);
                    });
                    [-1.05, 0.45, 1.15].forEach(wz => {
                        const bouven = new THREE.Mesh(new THREE.BoxGeometry(0.10, 0.28, 0.55), darkPilMat);
                        bouven.position.set(-fw / 2 - 0.04, 2.48, wz);
                        grp.add(bouven);
                    });
                    if (fac.label === 'WC Selatan Lt. 2') {
                        const fasciaBar = new THREE.Mesh(new THREE.BoxGeometry(0.28, 0.26, fd + 0.24), fasciaGreenMat);
                        fasciaBar.position.set(-fw / 2 - 0.05, 3.22, 0);
                        grp.add(fasciaBar);

                        // Pot tanaman gantung vertikal pada dinding Utara (-Z) WC menghadap Taman Hidroponik sesuai foto
                        const leafMat = new THREE.MeshLambertMaterial({ color: 0x15803d });
                        const leafGoldMat = new THREE.MeshLambertMaterial({ color: 0x84cc16 });
                        [-2.35, -1.65, -0.95].forEach((px, hi) => {
                            const wallStrip = new THREE.Mesh(new THREE.BoxGeometry(0.38, 1.25, 0.08), leafMat);
                            wallStrip.position.set(px, 1.55, -fd / 2 - 0.06);
                            const wallPot = new THREE.Mesh(new THREE.CylinderGeometry(0.12, 0.09, 0.20, 8), whiteCerMat);
                            wallPot.position.set(px, 1.25, -fd / 2 - 0.14);
                            const wallPlant = new THREE.Mesh(new THREE.DodecahedronGeometry(0.18, 0), hi % 2 === 0 ? leafGoldMat : leafMat);
                            wallPlant.position.set(px, 1.44, -fd / 2 - 0.14);
                            grp.add(wallStrip, wallPot, wallPlant);
                        });
                    } else {
                        // Lantai 1 bawah WC + rak pipa hidroponik putih & aksen mural di sampingnya
                        const framePipe = new THREE.Mesh(new THREE.BoxGeometry(0.75, 1.55, 1.35), whiteCerMat);
                        framePipe.position.set(-fw / 2 - 0.52, 0.82, 0.15);
                        const muralBoard = new THREE.Mesh(new THREE.BoxGeometry(0.08, 2.10, fd - 0.4), new THREE.MeshLambertMaterial({ color: 0x0f172a }));
                        muralBoard.position.set(-fw / 2 - 0.06, 1.25, 0);
                        const muralAccent = new THREE.Mesh(new THREE.BoxGeometry(0.09, 1.35, 0.95), new THREE.MeshLambertMaterial({ color: 0xea580c }));
                        muralAccent.position.set(-fw / 2 - 0.07, 1.32, -0.55);
                        const yellowBin = new THREE.Mesh(new THREE.BoxGeometry(0.38, 0.68, 0.38), new THREE.MeshLambertMaterial({ color: 0xeab308 }));
                        yellowBin.position.set(-fw / 2 - 0.45, 0.36, -0.85);
                        grp.add(framePipe, muralBoard, muralAccent, yellowBin);
                    }
                }

                if (fac.label === 'WC Utara Lt. 2') {
                    // Dak beton & tiang penopang setengah utara di atas atap Kantin Utara, serta pintu akses dari selasar XI-5 (-X Selatan)
                    const slabMat = new THREE.MeshLambertMaterial({ color: 0x64748b });
                    const deckSlab = new THREE.Mesh(new THREE.BoxGeometry(fw + 0.22, 0.28, fd + 0.22), slabMat);
                    deckSlab.position.set(0, -0.14, 0);
                    grp.add(deckSlab);
                    [
                        [-fw / 2 + 0.16, -fd / 2 + 0.16],
                        [fw / 2 - 0.16,  -fd / 2 + 0.16],
                        [-fw / 2 + 0.16, fd / 2 - 0.16],
                        [fw / 2 - 0.16,  fd / 2 - 0.16]
                    ].forEach(([px, pz]) => {
                        const supCol = new THREE.Mesh(new THREE.BoxGeometry(0.28, 3.80, 0.28), slabMat);
                        supCol.position.set(px, -1.90, pz);
                        grp.add(supCol);
                    });
                    // Tutup dinding Barat sisi Utara (sisakan bukaan pintu masuk di sisi Selatan z = +0.75..+fd/2 menghadap selasar XI-5)
                    const westSolidH = 1.95;
                    const westNorthLen = fd - 2.15;
                    const westNorthWall = new THREE.Mesh(new THREE.BoxGeometry(0.16, westSolidH, westNorthLen), wallMat);
                    westNorthWall.position.set(-fw / 2 + 0.08, westSolidH / 2 + 0.20, -fd / 2 + westNorthLen / 2);
                    const westDoorPost = new THREE.Mesh(new THREE.BoxGeometry(0.20, 2.35, 0.14), doorMat);
                    westDoorPost.position.set(-fw / 2 + 0.08, 1.32, -fd / 2 + westNorthLen);
                    const louverBar = new THREE.Mesh(new THREE.BoxGeometry(0.10, 0.35, westNorthLen - 0.4), doorMat);
                    louverBar.position.set(-fw / 2 + 0.08, 2.32, -fd / 2 + westNorthLen / 2);
                    grp.add(westNorthWall, westDoorPost, louverBar);
                }

                return grp;
            }

            function buildUksGroup(fac, floorY) {
                const fw = fac.w || 7.0;
                const fd = fac.d || 5.5;
                const grp = new THREE.Group();
                grp.position.set(fac.x, floorY, fac.z);

                const floorMesh = new THREE.Mesh(
                    new THREE.BoxGeometry(fw, 0.25, fd),
                    new THREE.MeshLambertMaterial({ color: 0xf8fafc })
                );
                floorMesh.position.y = 0.125;
                grp.add(floorMesh);

                let wallCol = 0xfef9c3;
                if (viewMode === 'sarana') {
                    wallCol = fac.sarana_status === 'baik' ? 0x10b981 : (fac.sarana_status === 'perawatan' ? 0xf59e0b : (fac.sarana_status === 'rusak' ? 0xef4444 : 0xfecaca));
                }
                const wallMat = new THREE.MeshLambertMaterial({ color: wallCol, transparent: true, opacity: 0.78 });
                const whiteMat = new THREE.MeshLambertMaterial({ color: 0xf8fafc, transparent: true, opacity: 0.92 });
                const solidSouthMat = viewMode === 'sarana'
                    ? wallMat
                    : new THREE.MeshLambertMaterial({ color: 0xf8fafc });
                const trimMat = new THREE.MeshLambertMaterial({ color: 0x1e293b });

                // Dinding Barat (-X) krem-putih tampak luar UKS, dinding Selatan (+Z) tertutup solid, dinding Timur (+X)
                const westWall = new THREE.Mesh(new THREE.BoxGeometry(0.18, 3.60, fd), solidSouthMat);
                westWall.position.set(-fw / 2 + 0.09, 2.00, 0);
                const southWall = new THREE.Mesh(new THREE.BoxGeometry(fw, 3.60, 0.18), solidSouthMat);
                southWall.position.set(0, 2.00, fd / 2 - 0.09);
                const eastWall = new THREE.Mesh(new THREE.BoxGeometry(0.18, 3.60, fd), wallMat);
                eastWall.position.set(fw / 2 - 0.09, 2.00, 0);
                grp.add(westWall, southWall, eastWall);
                [-fw / 2 + 0.12, fw / 2 - 0.12].forEach(px => {
                    const pil = new THREE.Mesh(new THREE.BoxGeometry(0.22, 3.60, 0.24), trimMat);
                    pil.position.set(px, 2.00, fd / 2 - 0.06);
                    grp.add(pil);
                });
                if (activeFloor === 1) {
                    const uksLedge = new THREE.Mesh(new THREE.BoxGeometry(fw + 0.10, 0.24, 0.72), trimMat);
                    uksLedge.position.set(0, 3.66, fd / 2 + 0.30);
                    grp.add(uksLedge);
                }

                // Pagar besi rendah & pot tanaman rimbun menempel dinding barat UKS (-X)
                const railTop = new THREE.Mesh(new THREE.BoxGeometry(0.06, 0.05, fd - 1.2), trimMat);
                railTop.position.set(-fw / 2 - 0.42, 0.78, 0.2);
                grp.add(railTop);
                for (let pz = -fd / 2 + 0.9; pz <= fd / 2 - 0.5; pz += 0.65) {
                    const post = new THREE.Mesh(new THREE.BoxGeometry(0.04, 0.56, 0.04), trimMat);
                    post.position.set(-fw / 2 - 0.42, 0.50, pz);
                    grp.add(post);
                }
                const leafMat = new THREE.MeshLambertMaterial({ color: 0x15803d });
                [-1.6, 0.1, 1.8].forEach(bz => {
                    const bush = new THREE.Mesh(new THREE.DodecahedronGeometry(0.45, 0), leafMat);
                    bush.position.set(-fw / 2 - 0.30, 0.95, bz);
                    grp.add(bush);
                });

                // Wastafel putih di sudut tiang kiri depan UKS (-X, -Z) persis seperti di foto
                const sink = new THREE.Mesh(new THREE.BoxGeometry(0.36, 0.16, 0.42), new THREE.MeshLambertMaterial({ color: 0xffffff }));
                sink.position.set(-fw / 2 - 0.25, 0.85, -fd / 2 + 0.35);
                const sinkLeg = new THREE.Mesh(new THREE.BoxGeometry(0.10, 0.75, 0.12), trimMat);
                sinkLeg.position.set(-fw / 2 - 0.20, 0.42, -fd / 2 + 0.35);
                grp.add(sink, sinkLeg);

                // Kanopi atap miring seng kuning-zaitun memayungi teras depan UKS
                const awning = new THREE.Mesh(
                    new THREE.BoxGeometry(2.15, 0.08, fd + 0.3),
                    new THREE.MeshLambertMaterial({ color: 0xca8a04, transparent: true, opacity: 0.85 })
                );
                awning.rotation.z = 0.16;
                awning.position.set(-fw / 2 - 1.05, 2.85, 0);
                grp.add(awning);

                // Barisan motor terparkir di bawah kanopi depan UKS (persis di foto)
                const wheelGeo = new THREE.CylinderGeometry(0.22, 0.22, 0.10, 10);
                [-1.7, -0.5, 0.7, 1.8].forEach((mz, mi) => {
                    const moto = new THREE.Group();
                    moto.position.set(-fw / 2 - 1.28, 0.04, mz);
                    moto.rotation.y = Math.PI / 2 - 0.25;
                    const w1 = new THREE.Mesh(wheelGeo, trimMat);
                    w1.rotation.z = Math.PI / 2; w1.position.set(0, 0.22, 0.40);
                    const w2 = new THREE.Mesh(wheelGeo, trimMat);
                    w2.rotation.z = Math.PI / 2; w2.position.set(0, 0.22, -0.40);
                    const body = new THREE.Mesh(
                        new THREE.BoxGeometry(0.30, 0.34, 0.90),
                        new THREE.MeshLambertMaterial({ color: mi === 0 ? 0xb91c1c : 0x1e293b })
                    );
                    body.position.y = 0.42;
                    moto.add(w1, w2, body);
                    grp.add(moto);
                });

                // Isi dalam ruang UKS: 3 ranjang periksa putih + selimut merah/hijau & lemari obat
                const bedMat = new THREE.MeshLambertMaterial({ color: 0xffffff });
                const blankMat = new THREE.MeshLambertMaterial({ color: 0xef4444 });
                [-1.4, 0, 1.4].forEach(bx => {
                    const bed = new THREE.Mesh(new THREE.BoxGeometry(0.85, 0.48, 1.85), bedMat);
                    bed.position.set(bx, 0.42, 1.0);
                    const blanket = new THREE.Mesh(new THREE.BoxGeometry(0.86, 0.10, 1.15), blankMat);
                    blanket.position.set(bx, 0.67, 1.30);
                    grp.add(bed, blanket);
                });
                const medCab = new THREE.Mesh(new THREE.BoxGeometry(1.4, 1.65, 0.45), bedMat);
                medCab.position.set(1.8, 1.05, -1.8);
                grp.add(medCab);

                return grp;
            }

            function buildMesjidGroup(fac, floorY) {
                const fw = fac.w || 8.0;
                const fd = fac.d || 13.0;
                const grp = new THREE.Group();
                grp.position.set(fac.x, floorY, fac.z);

                let whiteWallCol = 0xf8fafc;
                let wallOp = 0.88;
                if (viewMode === 'sarana') {
                    whiteWallCol = fac.sarana_status === 'baik' ? 0x10b981 : (fac.sarana_status === 'perawatan' ? 0xf59e0b : (fac.sarana_status === 'rusak' ? 0xef4444 : 0xfef08a));
                    wallOp = 0.78;
                }
                const whiteMat = new THREE.MeshLambertMaterial({ color: whiteWallCol, transparent: true, opacity: wallOp });
                const crispWhiteMat = new THREE.MeshLambertMaterial({ color: 0xffffff });
                const winGlassMat = new THREE.MeshLambertMaterial({ color: 0x1e293b, transparent: true, opacity: 0.72 });
                const silverMat = new THREE.MeshLambertMaterial({ color: 0xd1d5db });
                const vineMat = new THREE.MeshLambertMaterial({ color: 0x15803d });
                const blueFenceMat = new THREE.MeshLambertMaterial({ color: 0x2563eb, transparent: true, opacity: 0.45 });
                const domeGreenMat = new THREE.MeshLambertMaterial({ color: 0x10b981 });
                const goldMat = new THREE.MeshLambertMaterial({ color: 0xfacc15 });

                // Lantai dasar & Sajadah hijau di dalam
                const floorMesh = new THREE.Mesh(new THREE.BoxGeometry(fw, 0.28, fd), crispWhiteMat);
                floorMesh.position.y = 0.14;
                const carpet = new THREE.Mesh(
                    new THREE.BoxGeometry(fw - 1.2, 0.04, fd - 1.8),
                    new THREE.MeshLambertMaterial({ color: 0x059669 })
                );
                carpet.position.y = 0.30;
                grp.add(floorMesh, carpet);

                // Badan Masjid 2 Lantai putih megah (Lantai 1: 0.3..3.1, Lantai 2: 3.1..6.0)
                const bodyBox = new THREE.Mesh(new THREE.BoxGeometry(fw, 5.85, fd), whiteMat);
                bodyBox.position.y = 3.15;
                bodyBox.castShadow = true;
                bodyBox.receiveShadow = true;
                grp.add(bodyBox);

                // Lis dak beton pemisah Lantai 1 & 2 serta cornice atap Lantai 2
                const midSlab = new THREE.Mesh(new THREE.BoxGeometry(fw + 0.45, 0.24, fd + 0.45), crispWhiteMat);
                midSlab.position.y = 3.15;
                const roofSlab = new THREE.Mesh(new THREE.BoxGeometry(fw + 0.75, 0.32, fd + 0.75), crispWhiteMat);
                roofSlab.position.y = 6.18;
                grp.add(midSlab, roofSlab);

                // Fasad Timur (+X menghadap Lapangan Basket): Jendela vertikal 3 bilik & Balkon Lantai 2 berpagar silver
                const eastX = fw / 2 + 0.02;
                [-3.9, 3.9].forEach(wz => {
                    [-0.45, 0, 0.45].forEach(off => {
                        const win2 = new THREE.Mesh(new THREE.BoxGeometry(0.08, 1.35, 0.32), winGlassMat);
                        win2.position.set(eastX, 4.65, wz + off);
                        const win1 = new THREE.Mesh(new THREE.BoxGeometry(0.08, 1.35, 0.32), winGlassMat);
                        win1.position.set(eastX, 1.65, wz + off);
                        grp.add(win2, win1);
                    });
                });

                // Pilar pengapit balkon & Balkon Lantai 2 berpagar stainless silver di tengah (+X)
                [-2.05, 2.05].forEach(pz => {
                    const col = new THREE.Mesh(new THREE.BoxGeometry(0.45, 5.95, 0.42), crispWhiteMat);
                    col.position.set(eastX + 0.35, 3.15, pz);
                    grp.add(col);
                });
                const balDeck = new THREE.Mesh(new THREE.BoxGeometry(1.05, 0.18, 4.1), crispWhiteMat);
                balDeck.position.set(eastX + 0.48, 3.15, 0);
                const balRailTop = new THREE.Mesh(new THREE.BoxGeometry(0.06, 0.06, 4.0), silverMat);
                balRailTop.position.set(eastX + 0.96, 4.02, 0);
                const balDoor = new THREE.Mesh(new THREE.BoxGeometry(0.08, 1.65, 1.45), winGlassMat);
                balDoor.position.set(eastX, 4.05, 0);
                grp.add(balDeck, balRailTop, balDoor);
                for (let rz = -1.8; rz <= 1.8; rz += 0.45) {
                    const post = new THREE.Mesh(new THREE.BoxGeometry(0.05, 0.85, 0.05), silverMat);
                    post.position.set(eastX + 0.96, 3.60, rz);
                    grp.add(post);
                }

                // Kanopi pergola tanaman rambat hijau sepanjang teras Timur Lantai 1 & pagar kawat biru ke lapangan
                const pergola = new THREE.Mesh(new THREE.BoxGeometry(1.55, 0.32, fd + 0.6), vineMat);
                pergola.position.set(eastX + 0.65, 2.78, 0);
                const wireFence = new THREE.Mesh(new THREE.BoxGeometry(0.08, 2.45, fd + 1.2), blueFenceMat);
                wireFence.position.set(eastX + 1.15, 1.25, -0.4);
                grp.add(pergola, wireFence);

                // Kubah Hijau dengan aksen cincin & belah ketupat Emas + Puncak Emas di atap tengah
                const drum = new THREE.Mesh(new THREE.CylinderGeometry(2.55, 2.65, 0.58, 24), domeGreenMat);
                drum.position.y = 6.58;
                const goldBand = new THREE.Mesh(new THREE.CylinderGeometry(2.68, 2.68, 0.16, 24), goldMat);
                goldBand.position.y = 6.38;
                const dome = new THREE.Mesh(
                    new THREE.SphereGeometry(2.52, 24, 16, 0, Math.PI * 2, 0, Math.PI / 2),
                    domeGreenMat
                );
                dome.position.y = 6.84;
                const goldTrim = new THREE.Mesh(new THREE.TorusGeometry(2.12, 0.09, 8, 24), goldMat);
                goldTrim.rotation.x = Math.PI / 2;
                goldTrim.position.y = 7.65;
                const spire = new THREE.Mesh(new THREE.CylinderGeometry(0.04, 0.10, 1.15, 8), goldMat);
                spire.position.y = 9.75;
                const spireTip = new THREE.Mesh(new THREE.SphereGeometry(0.14, 10, 10), goldMat);
                spireTip.position.y = 10.35;
                grp.add(drum, goldBand, dome, goldTrim, spire, spireTip);

                return grp;
            }

            function buildCampusRooms(rooms, facilities) {
                if (webglAvailable) {
                    Object.values(roomMeshes).forEach(rm => rm.group && scene.remove(rm.group));
                    facilityMeshes.forEach(fm => scene.remove(fm));
                    while (roofGroup.children.length > 0) {
                        roofGroup.remove(roofGroup.children[0]);
                    }
                    if (campusGateGroup) campusGateGroup.visible = visibleBuildings.utara !== false;
                    if (campusKubah) campusKubah.visible = visibleBuildings.lainnya !== false;
                }
                roomMeshes = {};
                facilityMeshes = [];
                wingBounds2d = {};

                if (webglAvailable && (activeFloor === 0 || activeFloor === 1) && visibleBuildings.utara !== false) {
                    const northCorridor = buildNorthCorridorProps();
                    scene.add(northCorridor);
                    facilityMeshes.push(northCorridor);
                    const northSouthVeranda = buildNorthSouthVerandaProps();
                    scene.add(northSouthVeranda);
                    facilityMeshes.push(northSouthVeranda);
                    const kantinOutdoor = buildKantinOutdoorProps();
                    scene.add(kantinOutdoor);
                    facilityMeshes.push(kantinOutdoor);
                }
                if (webglAvailable && (activeFloor === 0 || activeFloor === 2) && visibleBuildings.utara !== false) {
                    const northSouthBalconyL2 = buildNorthSouthBalconyL2Props();
                    scene.add(northSouthBalconyL2);
                    facilityMeshes.push(northSouthBalconyL2);
                    const northCorridorL2 = buildNorthCorridorL2Props();
                    scene.add(northCorridorL2);
                    facilityMeshes.push(northCorridorL2);
                }
                if (webglAvailable && (activeFloor === 0 || activeFloor === 2) && (visibleBuildings.tengah !== false || visibleBuildings.utara !== false)) {
                    const multimediaCorridor = buildMultimediaCorridorProps();
                    scene.add(multimediaCorridor);
                    facilityMeshes.push(multimediaCorridor);
                }
                if (webglAvailable && (activeFloor === 0 || activeFloor === 1) && visibleBuildings.tengah !== false) {
                    const centralVeranda = buildCentralVerandaProps();
                    scene.add(centralVeranda);
                    facilityMeshes.push(centralVeranda);
                    const centerStair = buildCenterStairAndPolsisProps();
                    scene.add(centerStair);
                    facilityMeshes.push(centerStair);
                }
                if (webglAvailable && (activeFloor === 0 || activeFloor === 1) && (visibleBuildings.selatan !== false || visibleBuildings.tengah !== false)) {
                    const southHallway = buildSouthHallwayProps();
                    scene.add(southHallway);
                    facilityMeshes.push(southHallway);
                }
                if (webglAvailable && visibleBuildings.selatan !== false) {
                    const southStairBalL2 = buildSouthStairAndBalconyL2Props(activeFloor === 0 || activeFloor === 2);
                    scene.add(southStairBalL2);
                    facilityMeshes.push(southStairBalL2);
                }
                if (webglAvailable && (activeFloor === 0 || activeFloor === 1) && visibleBuildings.selatan !== false) {
                    const panggungSeni = buildPanggungSeniGroup();
                    scene.add(panggungSeni);
                    facilityMeshes.push(panggungSeni);
                }
                if (webglAvailable && (activeFloor === 0 || activeFloor === 1) && visibleBuildings.barat !== false) {
                    const westProps = buildWestWingProps();
                    scene.add(westProps);
                    facilityMeshes.push(westProps);
                }
                if (webglAvailable && (activeFloor === 0 || activeFloor === 2) && visibleBuildings.barat !== false) {
                    const westCorrL2 = buildWestCorridorL2Props();
                    scene.add(westCorrL2);
                    facilityMeshes.push(westCorrL2);
                }

                // 1. Render Fasilitas (TU, R. Kepsek, R. Guru, Lab, Mesjid, Perpus, Ruang Server, dll.)
                (facilities || []).forEach(fac => {
                    if (activeFloor !== 0 && fac.lantai !== activeFloor) return;
                    if (!isFacilityVisible(fac)) return;
                    const floorY = (fac.lantai - 1) * 3.8;

                    const addWingBound = (key) => {
                        if (!wingBounds2d[key]) {
                            wingBounds2d[key] = {
                                minX: fac.x - fac.w / 2, maxX: fac.x + fac.w / 2,
                                minZ: fac.z - fac.d / 2, maxZ: fac.z + fac.d / 2,
                                maxFloor: fac.lantai
                            };
                        } else {
                            const b = wingBounds2d[key];
                            b.minX = Math.min(b.minX, fac.x - fac.w / 2);
                            b.maxX = Math.max(b.maxX, fac.x + fac.w / 2);
                            b.minZ = Math.min(b.minZ, fac.z - fac.d / 2);
                            b.maxZ = Math.max(b.maxZ, fac.z + fac.d / 2);
                            b.maxFloor = Math.max(b.maxFloor, fac.lantai);
                        }
                    };
                    if (['Ruang BP/BK', 'R. Tata Usaha', 'Gudang TU'].includes(fac.label)) {
                        addWingBound('utara_atas');
                    } else if (['Lab. Kimia', 'Lab. Komputer', 'Lab. Biologi'].includes(fac.label)) {
                        addWingBound('utara_bawah');
                    } else if (fac.label === 'WC Siswa Lt. 1' || fac.label === 'WC Siswa Lt. 2') {
                        addWingBound('wc');
                    } else if (fac.label === 'WC Utara Lt. 2') {
                        addWingBound('wc_kantin_utara');
                    } else if (['R. Wakasek', 'R. Kepsek', 'R. Rapat', 'Ruang Guru', 'Kantin', 'Lab. Multimedia', 'Ruang OSIS'].includes(fac.label)) {
                        addWingBound('tengah');
                    } else if (fac.label === 'UKS') {
                        addWingBound('barat_selatan');
                    } else if (['Lab. Fisika', 'Perpustakaan'].includes(fac.label)) {
                        addWingBound('selatan');
                    } else if (fac.label === 'WC Selatan' || fac.label === 'WC Selatan Lt. 1' || fac.label === 'WC Selatan Lt. 2') {
                        addWingBound('wc_selatan');
                    } else if (fac.label === 'Kantin Utara') {
                        // Setengah Utara (z = -30..-24) ditumpangi WC Utara Lt. 2; atap lantai 1 Kantin Utara hanya menutup setengah Selatan saat lantai 2 ikut tampil
                        wingBounds2d['kantin_utara'] = {
                            minX: fac.x - fac.w / 2,
                            maxX: fac.x + fac.w / 2,
                            minZ: activeFloor === 1 ? (fac.z - fac.d / 2) : (fac.z + 0.55),
                            maxZ: fac.z + fac.d / 2,
                            maxFloor: 1
                        };
                    } else if (fac.label === 'Kantor AI') {
                        addWingBound('kantor_ai');
                    }

                    if (webglAvailable) {
                        if (fac.label === 'Ruang Server') {
                            const grp = buildRuangServerGroup(fac, floorY);
                            scene.add(grp);
                            facilityMeshes.push(grp);
                        } else if (fac.label === 'Ruang BP/BK') {
                            const grp = buildRuangBpBkGroup(fac, floorY);
                            scene.add(grp);
                            facilityMeshes.push(grp);
                        } else if (fac.label === 'R. Tata Usaha') {
                            const grp = buildRuangTuGroup(fac, floorY);
                            scene.add(grp);
                            facilityMeshes.push(grp);
                        } else if (fac.label === 'Gudang TU') {
                            const grp = buildGudangTuGroup(fac, floorY);
                            scene.add(grp);
                            facilityMeshes.push(grp);
                        } else if (['R. Wakasek', 'R. Kepsek', 'R. Rapat'].includes(fac.label)) {
                            const grp = buildExecutiveBlockGroup(fac, floorY);
                            scene.add(grp);
                            facilityMeshes.push(grp);
                        } else if (fac.label === 'Ruang Guru') {
                            const grp = buildRuangGuruGroup(fac, floorY);
                            scene.add(grp);
                            facilityMeshes.push(grp);
                        } else if (fac.label === 'Kantin') {
                            const grp = buildKantinSouthGroup(fac, floorY);
                            scene.add(grp);
                            facilityMeshes.push(grp);
                        } else if (fac.label === 'Lab. Fisika') {
                            const grp = buildLabFisikaGroup(fac, floorY);
                            scene.add(grp);
                            facilityMeshes.push(grp);
                        } else if (fac.label === 'Perpustakaan') {
                            const grp = buildPerpustakaanGroup(fac, floorY);
                            scene.add(grp);
                            facilityMeshes.push(grp);
                        } else if (fac.label === 'WC Selatan' || fac.label === 'WC Selatan Lt. 1' || fac.label === 'WC Selatan Lt. 2' || fac.label === 'WC Siswa Lt. 1' || fac.label === 'WC Siswa Lt. 2' || fac.label === 'WC Utara Lt. 2') {
                            const grp = buildWcBlockGroup(fac, floorY);
                            scene.add(grp);
                            facilityMeshes.push(grp);
                        } else if (fac.label === 'UKS') {
                            const grp = buildUksGroup(fac, floorY);
                            scene.add(grp);
                            facilityMeshes.push(grp);
                        } else if (fac.label === 'Mesjid') {
                            const grp = buildMesjidGroup(fac, floorY);
                            scene.add(grp);
                            facilityMeshes.push(grp);
                        } else if (['Lab. Kimia', 'Lab. Komputer', 'Lab. Biologi'].includes(fac.label)) {
                            const grp = buildNorthLabGroup(fac, floorY);
                            scene.add(grp);
                            facilityMeshes.push(grp);
                        } else if (fac.label === 'Lab. Multimedia') {
                            const grp = buildLabMultimediaGroup(fac, floorY);
                            scene.add(grp);
                            facilityMeshes.push(grp);
                        } else if (fac.label === 'Ruang OSIS') {
                            const grp = buildRuangOsisGroup(fac, floorY);
                            scene.add(grp);
                            facilityMeshes.push(grp);
                        } else {
                            const grp = new THREE.Group();
                            grp.position.set(fac.x, floorY, fac.z);
                            const boxH = fac.lantai === 1 ? 3.60 : 3.20;
                            const box = new THREE.Mesh(
                                new THREE.BoxGeometry(fac.w, boxH, fac.d),
                                new THREE.MeshLambertMaterial({ color: fac.color, transparent: true, opacity: 0.78 })
                            );
                            box.position.y = boxH / 2;
                            box.castShadow = true;
                            box.receiveShadow = true;
                            grp.add(box);
                            scene.add(grp);
                            facilityMeshes.push(grp);
                        }
                    } else {
                        facilityMeshes.push({ data: fac, posX: fac.x, floorY: floorY, posZ: fac.z });
                    }
                });

                // 2. Render Ruang Kelas (X-1..X-12, XI-1..XI-11, XII-1..XII-11)
                rooms.forEach(room => {
                    if (activeFloor !== 0 && room.lantai !== activeFloor) return;
                    if (!isRoomVisible(room)) return;
                    const rw = room.w || 6.2;
                    const rd = room.d || 5.2;
                    const floorY = (room.lantai - 1) * 3.8;
                    const posX = room.x || 0;
                    const posZ = room.z || 0;
                    const isSouthWestRow = (room.gedung === 'selatan' && posX < 2);
                    const isSouthEastRow = (room.gedung === 'selatan' && posX >= 2);
                    const isRotatedSouth = isSouthWestRow || isSouthEastRow;
                    const boxW = isRotatedSouth ? rd : rw;
                    const boxD = isRotatedSouth ? rw : rd;

                    if (webglAvailable) {
                        const group = new THREE.Group();
                        group.position.set(posX, floorY, posZ);
                        if (isSouthWestRow) group.rotation.y = Math.PI / 2;
                        else if (isSouthEastRow) group.rotation.y = -Math.PI / 2;

                        const floorMesh = new THREE.Mesh(
                            new THREE.BoxGeometry(boxW, 0.25, boxD),
                            new THREE.MeshLambertMaterial({ color: 0xf1f5f9 })
                        );
                        floorMesh.position.y = 0.125;
                        floorMesh.receiveShadow = true;
                        group.add(floorMesh);

                        let wallColor = room.status === 'kuis' ? 0x8b5cf6 : (room.status === 'mengajar' ? 0x10b981 : (room.status === 'tugas' ? 0x3b82f6 : 0xe2e8f0));
                        let wallOpacity = (room.status === 'mengajar' || room.status === 'kuis') ? 0.55 : 0.72;
                        if (viewMode === 'sarana') {
                            wallColor = room.sarana_status === 'baik' ? 0x10b981 : (room.sarana_status === 'perawatan' ? 0xf59e0b : (room.sarana_status === 'rusak' ? 0xef4444 : 0xe2e8f0));
                            wallOpacity = room.sarana_status === 'kosong' ? 0.65 : 0.75;
                        }
                        const statusMat = new THREE.MeshLambertMaterial({ color: wallColor, transparent: true, opacity: wallOpacity });

                        const wallH = 3.60;
                        const isWestBackRow = (room.gedung === 'barat' && posZ === -2);
                        const isWestSouthRow = (room.gedung === 'barat' && posZ === 6);
                        const sideWallMat = (isWestSouthRow && viewMode !== 'sarana')
                            ? new THREE.MeshLambertMaterial({ color: 0xf8fafc })
                            : statusMat;
                        if (!isWestBackRow) {
                            const backWall = new THREE.Mesh(new THREE.BoxGeometry(boxW, wallH, 0.2), statusMat);
                            backWall.position.set(0, wallH / 2 + 0.2, -boxD / 2 + 0.1);
                            backWall.castShadow = true;
                            group.add(backWall);
                        }

                        const leftWall = new THREE.Mesh(new THREE.BoxGeometry(0.2, wallH, boxD), sideWallMat);
                        leftWall.position.set(-boxW / 2 + 0.1, wallH / 2 + 0.2, 0);
                        group.add(leftWall);

                        const rightWall = new THREE.Mesh(new THREE.BoxGeometry(0.2, wallH, boxD), sideWallMat);
                        rightWall.position.set(boxW / 2 - 0.1, wallH / 2 + 0.2, 0);
                        group.add(rightWall);

                        const isNorthUpper = (room.gedung === 'utara' && posZ < -24);
                        const isNorthLower = (room.gedung === 'utara' && posZ > -24);
                        if (isNorthUpper || isRotatedSouth) {
                            addCorridorFrontFacade(group, boxW, boxD, 0xf8fafc);
                        } else if (isWestBackRow || isNorthLower) {
                            addWestDoubleDoorFacade(group, boxW, boxD, posX === -26 && posZ === -2, isNorthLower);
                            if (isWestBackRow) {
                                addWestNorthBackFacade(group, boxW, boxD, statusMat, posX === -19, room.lantai);
                            }
                        } else if (isWestSouthRow) {
                            addWestSouthWindowWall(group, boxW, boxD, statusMat, room.lantai);
                            if (posX === -26 && room.lantai === 2) {
                                // Strip hitam tengah & ventilasi atas sisi Barat XI-10 (segitiga sopi-sopi menyatu dengan atap pelana gedung Barat)
                                const gableDark = new THREE.MeshLambertMaterial({ color: 0x1e293b });
                                const vStripe = new THREE.Mesh(new THREE.BoxGeometry(0.18, 2.35, 0.22), gableDark);
                                vStripe.position.set(-boxW / 2 + 0.04, 1.95, 0);
                                const ventMat = new THREE.MeshLambertMaterial({ color: 0x94a3b8 });
                                [-0.28, 0.28].forEach(vz => {
                                    const v = new THREE.Mesh(new THREE.BoxGeometry(0.18, 0.24, 0.34), ventMat);
                                    v.position.set(-boxW / 2 + 0.04, wallH + 0.72, vz);
                                    group.add(v);
                                });
                                group.add(vStripe);
                            }
                        }

                        const a = getHumanAssets();
                        const seatStudent = (room.status === 'mengajar' || room.status === 'kuis');
                        const seatCount = Math.max(36, Number(room.sarana_kursi || 0), Number(room.sarana_meja || 0));
                        const cols = 6;
                        const rows = Math.ceil(seatCount / cols);
                        const usableW = Math.max(3.6, boxW - 1.1);
                        const stepX = usableW / cols;
                        const startX = -((cols - 1) * stepX) / 2;
                        const zFront = -boxD / 2 + 1.65;
                        const zBack = boxD / 2 - 0.55;
                        const stepZ = rows > 1 ? (zBack - zFront) / (rows - 1) : 0;

                        // Meja & Kursi Guru di depan kelas
                        const teacherDesk = new THREE.Mesh(a.teacherDeskGeo, a.teacherDeskMat);
                        teacherDesk.position.set(-Math.min(1.35, boxW * 0.22), 0.49, -boxD / 2 + 0.95);
                        const teacherChairSeat = new THREE.Mesh(a.chairSeatGeo, a.chairMat);
                        teacherChairSeat.position.set(-Math.min(1.35, boxW * 0.22), 0.34, -boxD / 2 + 0.62);
                        const teacherChairBack = new THREE.Mesh(a.chairBackGeo, a.chairMat);
                        teacherChairBack.position.set(-Math.min(1.35, boxW * 0.22), 0.51, -boxD / 2 + 0.50);
                        group.add(teacherDesk, teacherChairSeat, teacherChairBack);

                        // Minimal 36 Meja + 36 Kursi Siswa (InstancedMesh agar ringan di WebGL)
                        const deskInst = new THREE.InstancedMesh(a.deskGeo, a.deskMat, seatCount);
                        const chairSeatInst = new THREE.InstancedMesh(a.chairSeatGeo, a.chairMat, seatCount);
                        const chairBackInst = new THREE.InstancedMesh(a.chairBackGeo, a.chairMat, seatCount);
                        const dummy = new THREE.Object3D();

                        let hijabCount = 0;
                        let hairCount = 0;
                        if (seatStudent) {
                            for (let idx = 0; idx < seatCount; idx++) {
                                if (idx % 2 === 1) hijabCount++;
                                else hairCount++;
                            }
                        }
                        const stuTorsoInst = seatStudent ? new THREE.InstancedMesh(a.stuTorsoGeo, a.stuShirtMat, seatCount) : null;
                        const stuHeadInst = seatStudent ? new THREE.InstancedMesh(a.stuHeadGeo, a.skinMat, seatCount) : null;
                        const stuHijabInst = (seatStudent && hijabCount > 0) ? new THREE.InstancedMesh(a.stuHijabGeo, a.stuHijabMat, hijabCount) : null;
                        const stuHairInst = (seatStudent && hairCount > 0) ? new THREE.InstancedMesh(a.stuHairGeo, a.hairMat, hairCount) : null;

                        let hiIdx = 0;
                        let haIdx = 0;
                        for (let idx = 0; idx < seatCount; idx++) {
                            const r = Math.floor(idx / cols);
                            const c = idx % cols;
                            const dx = startX + c * stepX;
                            const dz = zFront + r * stepZ;

                            dummy.position.set(dx, 0.44, dz);
                            dummy.updateMatrix();
                            deskInst.setMatrixAt(idx, dummy.matrix);

                            dummy.position.set(dx, 0.30, dz + 0.22);
                            dummy.updateMatrix();
                            chairSeatInst.setMatrixAt(idx, dummy.matrix);

                            dummy.position.set(dx, 0.47, dz + 0.34);
                            dummy.updateMatrix();
                            chairBackInst.setMatrixAt(idx, dummy.matrix);

                            if (seatStudent) {
                                dummy.position.set(dx, 0.49, dz + 0.22);
                                dummy.updateMatrix();
                                stuTorsoInst.setMatrixAt(idx, dummy.matrix);

                                dummy.position.set(dx, 0.72, dz + 0.22);
                                dummy.updateMatrix();
                                stuHeadInst.setMatrixAt(idx, dummy.matrix);

                                if (idx % 2 === 1 && stuHijabInst) {
                                    dummy.position.set(dx, 0.69, dz + 0.23);
                                    dummy.updateMatrix();
                                    stuHijabInst.setMatrixAt(hiIdx++, dummy.matrix);
                                } else if (stuHairInst) {
                                    dummy.position.set(dx, 0.74, dz + 0.23);
                                    dummy.updateMatrix();
                                    stuHairInst.setMatrixAt(haIdx++, dummy.matrix);
                                }
                            }
                        }
                        deskInst.instanceMatrix.needsUpdate = true;
                        chairSeatInst.instanceMatrix.needsUpdate = true;
                        chairBackInst.instanceMatrix.needsUpdate = true;
                        group.add(deskInst, chairSeatInst, chairBackInst);
                        if (seatStudent) {
                            stuTorsoInst.instanceMatrix.needsUpdate = true;
                            stuHeadInst.instanceMatrix.needsUpdate = true;
                            group.add(stuTorsoInst, stuHeadInst);
                            if (stuHijabInst) {
                                stuHijabInst.instanceMatrix.needsUpdate = true;
                                group.add(stuHijabInst);
                            }
                            if (stuHairInst) {
                                stuHairInst.instanceMatrix.needsUpdate = true;
                                group.add(stuHairInst);
                            }
                        }

                        if (room.status === 'mengajar' || room.status === 'tugas' || room.status === 'kuis') {
                            const avatar = buildHumanTeacher(room);
                            const ringCol = room.status === 'kuis' ? '#8b5cf6' : (room.status === 'mengajar' ? '#10b981' : '#3b82f6');
                            const headSprite = getCircularAvatarSprite(room.guru_foto || room.foto, ringCol);
                            headSprite.position.y = 2.42;
                            avatar.add(headSprite);

                            avatar.position.set(0, 0.25, -boxD / 2 + 1.0);
                            group.add(avatar);
                        }

                        scene.add(group);
                        roomMeshes[room.rombel_id] = {
                            group: group,
                            data: room,
                            worldPos: new THREE.Vector3(posX, floorY + 1.65, posZ)
                        };
                    } else {
                        roomMeshes[room.rombel_id] = {
                            data: room,
                            cfg: { width: rw, depth: rd },
                            posX: posX,
                            floorY: floorY,
                            posZ: posZ,
                            worldPos: { x: posX, y: floorY + 1.65, z: posZ }
                        };
                    }

                    const wingKey = room.gedung === 'utara'
                        ? (posZ < -24 ? 'utara_atas' : 'utara_bawah')
                        : (room.gedung === 'barat' ? (posZ < 2 ? 'barat_utara' : 'barat_selatan') : room.gedung);
                    if (!wingBounds2d[wingKey]) {
                        wingBounds2d[wingKey] = {
                            minX: posX - rw / 2, maxX: posX + rw / 2,
                            minZ: posZ - rd / 2, maxZ: posZ + rd / 2,
                            maxFloor: room.lantai
                        };
                    } else {
                        const b = wingBounds2d[wingKey];
                        b.minX = Math.min(b.minX, posX - rw / 2);
                        b.maxX = Math.max(b.maxX, posX + rw / 2);
                        b.minZ = Math.min(b.minZ, posZ - rd / 2);
                        b.maxZ = Math.max(b.maxZ, posZ + rd / 2);
                        b.maxFloor = Math.max(b.maxFloor, room.lantai);
                    }
                });

                if (webglAvailable) {
                    Object.entries(wingBounds2d).forEach(([key, b]) => {
                        let minZ = b.minZ;
                        let maxZ = b.maxZ;
                        let padZ = 1.2;
                        if (key === 'utara_atas') {
                            maxZ = Math.max(maxZ, -23.90);
                            padZ = 0.8;
                        } else if (key === 'utara_bawah') {
                            maxZ = Math.max(maxZ, -15.25);
                            padZ = 0.8;
                        } else if (key === 'barat_utara' || key === 'barat_selatan') {
                            padZ = 0.8;
                        }
                        const w = (b.maxX - b.minX) + 1.2;
                        const d = (maxZ - minZ) + padZ;
                        const cx = (b.minX + b.maxX) / 2;
                        const cz = (minZ + maxZ) / 2;
                        const topY = b.maxFloor * 3.8 - 0.14;

                        roofGroup.add(buildGableRoofGroup(cx, topY, cz, w, d));
                    });
                    roofGroup.visible = !isRoofOpen;
                }

                render3DLabels();
            }

            // ==========================================================
            // 2B. RENDERER FALLBACK 2.5D ISOMETRIC (SAAT WEBGL OFF)
            // ==========================================================
            function isoProject(wx, wy, wz) {
                const w = canvas.width;
                const h = canvas.height;
                const scale = 8.5 * cam2d.zoom;
                const rad = cam2d.angle;
                // Putar mengelilingi pusat kampus (-10, 0) agar tidak melenceng saat rotasi 360°
                const px = wx + 10;
                const pz = wz;
                const rx = px * Math.cos(rad) - pz * Math.sin(rad);
                const rz = px * Math.sin(rad) + pz * Math.cos(rad);
                const sx = w / 2 + (rx - rz) * 0.86 * scale + cam2d.x * cam2d.zoom;
                const sy = h / 2 + ((rx + rz) * cam2d.pitch - wy * 0.95) * scale + cam2d.y * cam2d.zoom;
                return { x: sx, y: sy };
            }

            function drawIsoBox(cx, cy, cz, w, h, d, fillTop, fillLeft, fillRight, stroke) {
                const hw = w / 2, hd = d / 2;
                const p0 = isoProject(cx - hw, cy + h, cz - hd);
                const p1 = isoProject(cx + hw, cy + h, cz - hd);
                const p2 = isoProject(cx + hw, cy + h, cz + hd);
                const p3 = isoProject(cx - hw, cy + h, cz + hd);
                const b0 = isoProject(cx - hw, cy, cz - hd);
                const b1 = isoProject(cx + hw, cy, cz - hd);
                const b2 = isoProject(cx + hw, cy, cz + hd);
                const b3 = isoProject(cx - hw, cy, cz + hd);

                const drawFace = (pts, fill) => {
                    ctx2d.beginPath();
                    ctx2d.moveTo(pts[0].x, pts[0].y);
                    for (let i = 1; i < pts.length; i++) ctx2d.lineTo(pts[i].x, pts[i].y);
                    ctx2d.closePath();
                    ctx2d.fillStyle = fill;
                    ctx2d.fill();
                    if (stroke) { ctx2d.strokeStyle = stroke; ctx2d.lineWidth = 1; ctx2d.stroke(); }
                };

                // Back-face culling 2D: gambar sisi vertikal yang menghadap kamera saja
                const faces = [
                    { pts: [p0, p1, b1, b0], fill: fillRight }, // North
                    { pts: [p1, p2, b2, b1], fill: fillRight }, // East
                    { pts: [p2, p3, b3, b2], fill: fillLeft },  // South
                    { pts: [p3, p0, b0, b3], fill: fillLeft },  // West
                ];
                faces.forEach(f => {
                    const a = f.pts[0], b = f.pts[1], c = f.pts[2];
                    const cross = (b.x - a.x) * (c.y - a.y) - (b.y - a.y) * (c.x - a.x);
                    if (cross < 0) drawFace(f.pts, f.fill);
                });

                // Top face
                drawFace([p0, p1, p2, p3], fillTop);
            }

            function drawFacadeOpenings(cx, fy, cz, w, d, side, withDoor, isTeach) {
                const hw = w / 2, hd = d / 2;
                const zPlane = side === 'south' ? (cz + hd + 0.03) : (cz - hd - 0.03);
                const a = side === 'south' ? isoProject(cx + hw, fy + 3, zPlane) : isoProject(cx - hw, fy + 3, zPlane);
                const b = side === 'south' ? isoProject(cx - hw, fy + 3, zPlane) : isoProject(cx + hw, fy + 3, zPlane);
                const c = side === 'south' ? isoProject(cx - hw, fy, zPlane) : isoProject(cx + hw, fy, zPlane);
                const cross = (b.x - a.x) * (c.y - a.y) - (b.y - a.y) * (c.x - a.x);
                if (cross >= 0) return;

                const drawQuad = (x1, y1, x2, y2, fill, strokeCol) => {
                    const q0 = isoProject(x1, y2, zPlane);
                    const q1 = isoProject(x2, y2, zPlane);
                    const q2 = isoProject(x2, y1, zPlane);
                    const q3 = isoProject(x1, y1, zPlane);
                    ctx2d.beginPath();
                    ctx2d.moveTo(q0.x, q0.y); ctx2d.lineTo(q1.x, q1.y); ctx2d.lineTo(q2.x, q2.y); ctx2d.lineTo(q3.x, q3.y);
                    ctx2d.closePath();
                    ctx2d.fillStyle = fill;
                    ctx2d.fill();
                    if (strokeCol) { ctx2d.strokeStyle = strokeCol; ctx2d.lineWidth = 1; ctx2d.stroke(); }
                };

                const winFill = isTeach ? '#065f46' : '#334155';
                if (withDoor) {
                    // Pintu di sebelah kanan kelas dilihat dari depan (+X untuk sisi selatan)
                    const doorOffset = side === 'south' ? (cx + hw - 1.0) : (cx - hw + 1.0);
                    drawQuad(doorOffset - 0.52, fy + 0.05, doorOffset + 0.52, fy + 2.25, '#78350f', '#451a03');
                    const winOffsets = side === 'south' ? [-2.3, -1.1, 0.1] : [-0.1, 1.1, 2.3];
                    winOffsets.forEach(ox => {
                        drawQuad(cx + ox - 0.45, fy + 1.15, cx + ox + 0.45, fy + 2.35, winFill, '#1e293b');
                    });
                } else {
                    [-1.8, 0, 1.8].forEach(ox => {
                        drawQuad(cx + ox - 0.5, fy + 1.15, cx + ox + 0.5, fy + 2.35, winFill, '#1e293b');
                    });
                }
            }

            function draw2DCampus() {
                const w = canvas.width, h = canvas.height;
                const grad = ctx2d.createLinearGradient(0, 0, 0, h);
                grad.addColorStop(0, '#dbeafe');
                grad.addColorStop(1, '#eff6ff');
                ctx2d.fillStyle = grad;
                ctx2d.fillRect(0, 0, w, h);

                // Ground
                drawIsoBox(-4, -0.4, 2, 104, 0.4, 86, '#b7c6a3', '#94a382', '#849474', '#94a3b8');
                // Jl. Riung Asih (Utara)
                drawIsoBox(-4, 0.02, -36, 104, 0.05, 6, '#475569', '#334155', '#334155');
                // Koridor masuk dari Gerbang Utama (Barat Laut, x=-35) ke arah Selatan
                drawIsoBox(-35, 0.03, -8, 4.2, 0.04, 44, '#e2e8f0', '#cbd5e1', '#94a3b8');
                // Lapangan Basket Biru + Kuning (Barat Daya sesuai Denah)
                drawIsoBox(-22, 0.05, 22, 19, 0.12, 14, '#2563eb', '#1d4ed8', '#1e40af', '#facc15');
                // Area key kiri & kanan + lingkaran tengah kuning
                drawIsoBox(-29.2, 0.16, 22, 4.2, 0.02, 5.2, '#facc15', '#eab308', '#ca8a04');
                drawIsoBox(-14.8, 0.16, 22, 4.2, 0.02, 5.2, '#facc15', '#eab308', '#ca8a04');
                const cLine1 = isoProject(-22, 0.19, 15.2);
                const cLine2 = isoProject(-22, 0.19, 28.8);
                ctx2d.beginPath();
                ctx2d.moveTo(cLine1.x, cLine1.y);
                ctx2d.lineTo(cLine2.x, cLine2.y);
                ctx2d.strokeStyle = '#facc15';
                ctx2d.lineWidth = Math.max(1.5, 2 * cam2d.zoom);
                ctx2d.stroke();
                const cMid = isoProject(-22, 0.19, 22);
                ctx2d.beginPath();
                ctx2d.ellipse(cMid.x, cMid.y, 12 * cam2d.zoom, 6.5 * cam2d.zoom, 0, 0, Math.PI * 2);
                ctx2d.fillStyle = '#facc15';
                ctx2d.fill();
                ctx2d.strokeStyle = '#ffffff';
                ctx2d.lineWidth = 1.2;
                ctx2d.stroke();

                // Gabungkan fasilitas, gerbang, & ruang kelas agar terurut painter's algorithm (belakang ke depan)
                const allDrawItems = [];
                wallSegments.forEach(ws => {
                    allDrawItems.push({ kind: 'wall', posX: ws.x, floorY: 0, posZ: ws.z, w: ws.w, d: ws.d });
                });
                allDrawItems.push({ kind: 'gate1', posX: -35, floorY: 0, posZ: -28.35 });
                allDrawItems.push({ kind: 'gate2', posX: -43, floorY: 0, posZ: 12.5 });
                allDrawItems.push({ kind: 'tugu', posX: -38.7, floorY: 0, posZ: 2.0 });
                facilityMeshes.forEach(fm => {
                    allDrawItems.push({ kind: 'fac', posX: fm.posX, floorY: fm.floorY, posZ: fm.posZ, data: fm.data });
                });
                Object.values(roomMeshes).forEach(rm => {
                    allDrawItems.push({ kind: 'room', posX: rm.posX, floorY: rm.floorY, posZ: rm.posZ, cfg: rm.cfg, data: rm.data });
                });

                const rotDepth = (x, z, fy) => {
                    const rad = cam2d.angle;
                    const rx = x * Math.cos(rad) - z * Math.sin(rad);
                    const rz = x * Math.sin(rad) + z * Math.cos(rad);
                    return rx + rz + fy * 0.5;
                };
                allDrawItems.sort((a, b) => rotDepth(a.posX, a.posZ, a.floorY) - rotDepth(b.posX, b.posZ, b.floorY));

                allDrawItems.forEach(item => {
                    if (item.kind === 'wall') {
                        drawIsoBox(item.posX, 0, item.posZ, item.w, 1.65, item.d, '#fef3c7', '#fde68a', '#d97706', 'rgba(120,53,15,0.2)');
                        drawIsoBox(item.posX, 1.65, item.posZ, item.w + 0.08, 0.2, item.d + 0.08, '#dc2626', '#b91c1c', '#991b1b');
                        return;
                    }
                    if (item.kind === 'tugu') {
                        // Tugu PATAS SMAN 4 sepanjang XII-3 s/d UKS (tinggi ~6m + tangga podium)
                        drawIsoBox(-38.7, 0, 2.0, 0.85, 4.6, 13.5, '#64748b', '#475569', '#334155', 'rgba(0,0,0,0.2)');
                        drawIsoBox(-38.7, 0, 2.0, 0.95, 6.0, 7.6, '#475569', '#334155', '#1e293b', 'rgba(0,0,0,0.2)');
                        drawIsoBox(-38.7, 6.0, 2.0, 1.12, 0.26, 7.8, '#ef4444', '#dc2626', '#b91c1c');
                        drawIsoBox(-38.6, 0, 2.0, 1.25, 6.45, 1.35, '#334155', '#1e293b', '#0f172a');
                        drawIsoBox(-37.8, 0, 2.0, 1.35, 0.7, 6.2, '#e2e8f0', '#cbd5e1', '#94a3b8');
                        drawIsoBox(-37.8, 0, -2.85, 1.05, 0.55, 3.5, '#22c55e', '#15803d', '#166534');
                        drawIsoBox(-37.8, 0, 6.85, 1.05, 0.55, 3.5, '#22c55e', '#15803d', '#166534');
                        const lg = isoProject(-38.2, 5.55, 2.0);
                        ctx2d.beginPath();
                        ctx2d.arc(lg.x, lg.y, Math.max(4, 5.5 * cam2d.zoom), 0, Math.PI * 2);
                        ctx2d.fillStyle = '#0ea5e9';
                        ctx2d.fill();
                        ctx2d.strokeStyle = '#eab308';
                        ctx2d.lineWidth = 1.5;
                        ctx2d.stroke();
                        const tp = isoProject(-38.7, 6.9, 2.0);
                        ctx2d.font = '700 8px Inter, sans-serif';
                        ctx2d.fillStyle = '#1e293b';
                        ctx2d.textAlign = 'center';
                        ctx2d.fillText('PATAS TERATAS • PATAS BERKUALITAS', tp.x, tp.y);
                        return;
                    }
                    if (item.kind === 'gate1') {
                        // Gerbang Utama di Lantai 1 (x=-35, z=-28, tepat di bawah Ruang Server)
                        drawIsoBox(-37.9, 0, -28, 1.1, 3.25, 5.4, '#475569', '#334155', '#1e293b', 'rgba(0,0,0,0.2)');
                        drawIsoBox(-32.1, 0, -28, 1.1, 3.25, 5.4, '#475569', '#334155', '#1e293b', 'rgba(0,0,0,0.2)');
                        drawIsoBox(-35, 3.1, -30.8, 7.2, 0.35, 1.4, '#dc2626', '#b91c1c', '#991b1b');
                        const gp = isoProject(-35, 2.2, -31.6);
                        ctx2d.font = '700 8.5px Inter, sans-serif';
                        ctx2d.fillStyle = '#b91c1c';
                        ctx2d.textAlign = 'center';
                        ctx2d.fillText('GERBANG UTAMA', gp.x, gp.y);
                        return;
                    }
                    if (item.kind === 'gate2') {
                        drawIsoBox(-43, 0, 10.2, 1.1, 3.3, 1.0, '#fef08a', '#fde68a', '#d97706');
                        drawIsoBox(-43, 0, 14.8, 1.1, 3.3, 1.0, '#fef08a', '#fde68a', '#d97706');
                        drawIsoBox(-43, 3.2, 12.5, 1.3, 0.9, 5.8, '#22c55e', '#15803d', '#166534');
                        drawIsoBox(-43, 4.1, 12.5, 2.8, 1.1, 6.2, '#c2410c', '#9a3412', '#7c2d12');
                        const gp2 = isoProject(-43, 5.8, 12.5);
                        ctx2d.font = '700 8.5px Inter, sans-serif';
                        ctx2d.fillStyle = '#15803d';
                        ctx2d.textAlign = 'center';
                        ctx2d.fillText('GERBANG DEPAN', gp2.x, gp2.y);
                        return;
                    }
                    if (item.kind === 'fac') {
                        const f = item.data;
                        const isNorthBlock = ['Ruang Server', 'Ruang BP/BK', 'R. Tata Usaha', 'Gudang TU', 'Lab. Kimia', 'Lab. Komputer', 'Lab. Biologi'].includes(f.label);
                        let topC = isNorthBlock ? '#f8fafc' : (f.color || '#cbd5e1');
                        let leftC = isNorthBlock ? '#f1f5f9' : '#94a3b8';
                        let rightC = isNorthBlock ? '#e2e8f0' : '#64748b';
                        if (viewMode === 'sarana') {
                            if (f.sarana_status === 'baik') { topC = '#6ee7b7'; leftC = '#10b981'; rightC = '#059669'; }
                            else if (f.sarana_status === 'perawatan') { topC = '#fde68a'; leftC = '#f59e0b'; rightC = '#d97706'; }
                            else if (f.sarana_status === 'rusak') { topC = '#fca5a5'; leftC = '#ef4444'; rightC = '#dc2626'; }
                        }
                        drawIsoBox(item.posX, item.floorY, item.posZ, f.w, 3.25, f.d, topC, leftC, rightC, 'rgba(71,85,105,0.2)');
                        if (f.lantai === 1 && (isNorthBlock || f.label === 'WC Siswa Lt. 1')) {
                            drawIsoBox(item.posX, item.floorY + 3.25, item.posZ, f.w + 0.12, 0.48, f.d + 0.12, '#94a3b8', '#64748b', '#475569');
                        }
                        if (isNorthBlock) {
                            drawFacadeOpenings(item.posX, item.floorY, item.posZ, f.w, f.d, 'south', true, false);
                            drawFacadeOpenings(item.posX, item.floorY, item.posZ, f.w, f.d, 'north', false, false);
                        }
                        if (f.label === 'Mesjid') {
                            const kp = isoProject(item.posX, item.floorY + 3.1, item.posZ);
                            const kr = 14 * cam2d.zoom;
                            ctx2d.beginPath();
                            ctx2d.arc(kp.x, kp.y, kr, Math.PI, 0);
                            ctx2d.closePath();
                            ctx2d.fillStyle = '#15803d';
                            ctx2d.fill();
                            ctx2d.strokeStyle = '#eab308';
                            ctx2d.lineWidth = 2;
                            ctx2d.stroke();
                        }
                        if (viewMode !== 'sarana') {
                            const lp = isoProject(item.posX, item.floorY + (f.label === 'Mesjid' ? 4.6 : 2.9), item.posZ);
                            ctx2d.font = '600 9px Inter, sans-serif';
                            ctx2d.fillStyle = '#334155';
                            ctx2d.textAlign = 'center';
                            ctx2d.fillText(f.label, lp.x, lp.y);
                        }
                        return;
                    }
                    const r = item.data;
                    const isQuiz = r.status === 'kuis';
                    const isTeach = r.status === 'mengajar' || isQuiz;
                    const isTask = r.status === 'tugas';
                    let topCol = isQuiz ? '#c4b5fd' : (isTeach ? '#6ee7b7' : (isTask ? '#93c5fd' : '#f8fafc'));
                    let leftCol = isQuiz ? '#8b5cf6' : (isTeach ? '#10b981' : (isTask ? '#3b82f6' : '#f1f5f9'));
                    let rightCol = isQuiz ? '#7c3aed' : (isTeach ? '#059669' : (isTask ? '#2563eb' : '#e2e8f0'));
                    if (viewMode === 'sarana') {
                        if (r.sarana_status === 'baik') { topCol = '#6ee7b7'; leftCol = '#10b981'; rightCol = '#059669'; }
                        else if (r.sarana_status === 'perawatan') { topCol = '#fde68a'; leftCol = '#f59e0b'; rightCol = '#d97706'; }
                        else if (r.sarana_status === 'rusak') { topCol = '#fca5a5'; leftCol = '#ef4444'; rightCol = '#dc2626'; }
                        else { topCol = '#f8fafc'; leftCol = '#f1f5f9'; rightCol = '#e2e8f0'; }
                    }
                    drawIsoBox(item.posX, item.floorY, item.posZ, item.cfg.width, 3.25, item.cfg.depth, topCol, leftCol, rightCol, 'rgba(71,85,105,0.22)');

                    // Lis beton pemisah lantai 1 & lantai 2 (seperti foto tampak jalan)
                    if (r.lantai === 1) {
                        drawIsoBox(item.posX, item.floorY + 3.25, item.posZ, item.cfg.width + 0.12, 0.48, item.cfg.depth + 0.12, '#94a3b8', '#64748b', '#475569');
                    }

                    // Pintu (sebelah kanan kelas) & Jendela perspektif isometrik (hanya digambar jika sisi menghadap kamera)
                    drawFacadeOpenings(item.posX, item.floorY, item.posZ, item.cfg.width, item.cfg.depth, 'south', true, isTeach);
                    drawFacadeOpenings(item.posX, item.floorY, item.posZ, item.cfg.width, item.cfg.depth, 'north', false, isTeach);

                    if (isTeach || isTask) {
                        const av = isoProject(item.posX, item.floorY + 3.6, item.posZ);
                        const rad = Math.max(9, 11 * cam2d.zoom);
                        const ringCol = isQuiz ? '#8b5cf6' : (isTeach ? '#10b981' : '#3b82f6');
                        const outfitCol = r.guru_jk === 'P' ? '#b48a5a' : '#9a7b56';

                        // Badan avatar seragam guru
                        ctx2d.beginPath();
                        ctx2d.ellipse(av.x, av.y + rad * 1.05, rad * 0.65, rad * 0.55, 0, Math.PI, 0);
                        ctx2d.fillStyle = outfitCol;
                        ctx2d.fill();

                        // Kepala foto guru bulat
                        const img = getAvatarImage(r.guru_foto || r.foto);
                        ctx2d.save();
                        ctx2d.beginPath();
                        ctx2d.arc(av.x, av.y, rad, 0, Math.PI * 2);
                        ctx2d.clip();
                        if (img.complete && img.naturalWidth > 0) {
                            ctx2d.drawImage(img, av.x - rad, av.y - rad, rad * 2, rad * 2);
                        } else {
                            ctx2d.fillStyle = '#e2e8f0';
                            ctx2d.fillRect(av.x - rad, av.y - rad, rad * 2, rad * 2);
                        }
                        ctx2d.restore();

                        ctx2d.beginPath();
                        ctx2d.arc(av.x, av.y, rad, 0, Math.PI * 2);
                        ctx2d.strokeStyle = ringCol;
                        ctx2d.lineWidth = 2.2;
                        ctx2d.stroke();
                    }
                });

                if (!isRoofOpen) {
                    Object.values(wingBounds2d).forEach(b => {
                        const rw = (b.maxX - b.minX) + 1.0;
                        const rd = (b.maxZ - b.minZ) + 1.0;
                        const cx = (b.minX + b.maxX) / 2;
                        const cz = (b.minZ + b.maxZ) / 2;
                        const ry = b.maxFloor * 3.8;
                        drawIsoBox(cx, ry, cz, rw, 0.7, rd, '#c2410c', '#9a3412', '#7c2d12', 'rgba(0,0,0,0.2)');
                    });
                }
            }

            // ==========================================================
            // 3. PROYEKSI LABEL 3D KE LAYAR 2D
            // ==========================================================
            const labelsLayer = document.getElementById('labels-layer');
            let labelElements = {};
            let facLabelElements = [];

            function render3DLabels() {
                labelsLayer.innerHTML = '';
                labelElements = {};
                facLabelElements = [];
                if (!showLabels) return;

                Object.entries(roomMeshes).forEach(([id, item]) => {
                    const el = document.createElement('div');
                    if (viewMode === 'sarana') {
                        const sar = item.data.sarana_status;
                        el.className = 'room-label-3d' + (sar === 'baik' ? ' is-active' : '');
                        if (sar === 'perawatan') { el.style.background = '#f59e0b'; el.style.color = '#fff'; }
                        else if (sar === 'rusak') { el.style.background = '#ef4444'; el.style.color = '#fff'; }
                        else if (sar !== 'baik') { el.style.background = '#334155'; el.style.color = '#fff'; }
                        el.innerHTML = '<i class="bi bi-geo-alt-fill"></i>' + item.data.rombel_nama + (item.data.sarana_total > 0 ? ' (' + item.data.sarana_total + ')' : '');
                        el.title = item.data.rombel_nama + ' • Total Aset: ' + (item.data.sarana_total || 0);
                        el.onclick = () => openSaranaModal(item.data.rombel_nama, id);
                    } else {
                        const isRoomActive = item.data.status === 'mengajar' || item.data.status === 'kuis';
                        el.className = 'room-label-3d' + (isRoomActive ? ' is-active' : '');
                        if (item.data.status === 'kuis') {
                            el.style.background = '#7c3aed';
                        } else if (item.data.status === 'tugas') {
                            el.style.background = '#2563eb';
                        } else if ((item.data.checkin_count || 0) > 0 && !isRoomActive) {
                            el.style.background = '#0d9488';
                        }
                        const occBadge = (item.data.checkin_count || 0) > 0 ? ' • ' + item.data.checkin_count : '';
                        el.innerHTML = '<i class="bi bi-geo-alt-fill"></i>' + item.data.rombel_nama + occBadge;
                        el.title = item.data.rombel_nama + ' • ' + item.data.status_label + (isRoomActive ? ' (' + item.data.guru.split(',')[0] + ')' : '');
                        el.onclick = () => focusRoom(id);
                    }
                    labelsLayer.appendChild(el);
                    labelElements[id] = el;
                });

                if (viewMode === 'sarana') {
                    (currentFacilities || []).forEach(fac => {
                        if (activeFloor !== 0 && fac.lantai !== activeFloor) return;
                        if (!isFacilityVisible(fac)) return;
                        const el = document.createElement('div');
                        el.className = 'room-label-3d';
                        if (fac.sarana_status === 'baik') { el.style.background = '#059669'; }
                        else if (fac.sarana_status === 'perawatan') { el.style.background = '#f59e0b'; }
                        else if (fac.sarana_status === 'rusak') { el.style.background = '#ef4444'; }
                        else { el.style.background = '#334155'; }
                        el.innerHTML = '<i class="bi bi-geo-alt-fill"></i>' + fac.label + (fac.sarana_total > 0 ? ' (' + fac.sarana_total + ')' : '');
                        el.onclick = () => openSaranaModal(fac.label, 0);
                        labelsLayer.appendChild(el);
                        const fy = (fac.lantai - 1) * 3.8 + (fac.label === 'Mesjid' ? 6.5 : (fac.label === 'Ruang Server' ? 2.7 : 1.7));
                        facLabelElements.push({ el: el, x: fac.x, y: fy, z: fac.z });
                    });
                } else {
                    (currentFacilities || []).filter(fac => fac.is_ai_office || fac.label === 'Ruang Server' || (fac.checkin_count || 0) > 0).forEach(fac => {
                        if (activeFloor !== 0 && fac.lantai !== activeFloor) return;
                        if (!isFacilityVisible(fac)) return;
                        const el = document.createElement('div');
                        el.className = 'room-label-3d is-active';
                        const occTxt = (fac.checkin_count || 0) > 0 ? ' • ' + fac.checkin_count : '';
                        if (fac.is_ai_office || fac.label === 'Ruang Server') {
                            el.style.background = 'linear-gradient(135deg, #0f172a, #4f46e5)';
                            el.innerHTML = '<i class="bi bi-geo-alt-fill"></i>' + (IS_INTERNAL_LIVE ? 'Ruang Server • AI' : 'Ruang Server') + occTxt;
                            el.onclick = () => {
                                if (IS_INTERNAL_LIVE) openKantorAiModal();
                                focusFacility(fac.label);
                            };
                        } else {
                            el.style.background = '#0d9488';
                            el.innerHTML = '<i class="bi bi-geo-alt-fill"></i>' + fac.label + ' • ' + fac.checkin_count;
                            el.onclick = () => {
                                openOccupantsModal(fac.label);
                                focusFacility(fac.label);
                            };
                        }
                        labelsLayer.appendChild(el);
                        facLabelElements.push({ el: el, x: fac.x, y: (fac.lantai - 1) * 3.8 + (fac.label === 'Ruang Server' ? 2.7 : 1.7), z: fac.z });
                    });
                }
            }

            let _labelFrame = 0;
            const _projVec = (typeof THREE !== 'undefined') ? new THREE.Vector3() : null;
            function updateLabelPositions() {
                if (!showLabels) return;
                _labelFrame++;
                if (_labelFrame % 2 !== 0) return;
                const w = container.clientWidth;
                const h = container.clientHeight;
                const placeLabel = (el, wx, wy, wz) => {
                    let nx, ny, vis = true;
                    if (webglAvailable) {
                        _projVec.set(wx, wy, wz).project(camera);
                        if (_projVec.z > 1) {
                            vis = false;
                        } else {
                            nx = Math.round((_projVec.x * 0.5 + 0.5) * w);
                            ny = Math.round((-(_projVec.y * 0.5) + 0.5) * h);
                        }
                    } else {
                        const p = isoProject(wx, wy, wz);
                        nx = Math.round(p.x);
                        ny = Math.round(p.y);
                    }
                    if (!vis) {
                        if (el._vis !== false) { el.style.display = 'none'; el._vis = false; }
                        return;
                    }
                    if (el._vis !== true) { el.style.display = 'block'; el._vis = true; }
                    if (el._lx !== nx) { el.style.left = nx + 'px'; el._lx = nx; }
                    if (el._ly !== ny) { el.style.top = ny + 'px'; el._ly = ny; }
                };
                Object.entries(roomMeshes).forEach(([id, item]) => {
                    const el = labelElements[id];
                    if (el) placeLabel(el, item.worldPos.x, item.worldPos.y + (webglAvailable ? 0 : 1.2), item.worldPos.z);
                });
                facLabelElements.forEach(f => {
                    placeLabel(f.el, f.x, f.y, f.z);
                });
            }

            // Fly-To Camera ke kelas tertentu
            window.focusRoom = function (rombelId) {
                let item = roomMeshes[rombelId];
                if (!item) {
                    const targetRoom = (currentRooms || []).find(r => String(r.rombel_id) === String(rombelId));
                    if (targetRoom) {
                        const g = targetRoom.gedung || 'selatan';
                        visibleBuildings[g] = true;
                        syncBuildingFilterUI();
                        buildCampusRooms(currentRooms, currentFacilities);
                        item = roomMeshes[rombelId];
                    }
                }
                if (!item) return;
                isAutoTour = false;
                document.getElementById('btnAutoTour').classList.remove('active');

                if (!isRoofOpen) {
                    isRoofOpen = true;
                    if (roofGroup) roofGroup.visible = false;
                    document.getElementById('btnToggleRoof').classList.add('active');
                }

                if (webglAvailable) {
                    flyTarget = {
                        lookAt: item.worldPos.clone(),
                        camPos: new THREE.Vector3(item.worldPos.x - 10, item.worldPos.y + 10, item.worldPos.z + 14)
                    };
                } else {
                    const p = isoProject(item.worldPos.x, item.worldPos.y, item.worldPos.z);
                    cam2d.targetX += (container.clientWidth / 2 - p.x) / cam2d.zoom;
                    cam2d.targetY += (container.clientHeight / 2 - p.y) / cam2d.zoom;
                    cam2d.targetZoom = 1.45;
                }
            };

            window.focusFacility = function (label) {
                const fac = (currentFacilities || []).find(f => f.label === label);
                if (!fac) return;
                isAutoTour = false;
                document.getElementById('btnAutoTour').classList.remove('active');

                if (activeFloor !== 0 && activeFloor !== fac.lantai) {
                    activeFloor = 0;
                    document.querySelectorAll('.btn-floor').forEach(b => b.classList.toggle('active', b.dataset.floor === '0'));
                    buildCampusRooms(currentRooms, currentFacilities);
                }

                if (!isRoofOpen && fac.lantai === 1) {
                    isRoofOpen = true;
                    if (roofGroup) roofGroup.visible = false;
                    document.getElementById('btnToggleRoof').classList.add('active');
                }

                const wy = (fac.lantai - 1) * 3.8 + 1.5;
                if (webglAvailable) {
                    flyTarget = {
                        lookAt: new THREE.Vector3(fac.x, wy, fac.z),
                        camPos: new THREE.Vector3(fac.x - 10, wy + 10, fac.z + 14)
                    };
                } else {
                    const p = isoProject(fac.x, wy, fac.z);
                    cam2d.targetX += (container.clientWidth / 2 - p.x) / cam2d.zoom;
                    cam2d.targetY += (container.clientHeight / 2 - p.y) / cam2d.zoom;
                    cam2d.targetZoom = 1.45;
                }
            };

            // ==========================================================
            // 4. ANIMATION LOOP
            // ==========================================================
            function animate() {
                requestAnimationFrame(animate);
                if (webglAvailable) {
                    if (isAutoTour) {
                        controls.autoRotate = true;
                        controls.autoRotateSpeed = 1.1;
                    } else {
                        controls.autoRotate = false;
                    }

                    if (flyTarget) {
                        camera.position.lerp(flyTarget.camPos, 0.08);
                        controls.target.lerp(flyTarget.lookAt, 0.08);
                        if (camera.position.distanceTo(flyTarget.camPos) < 0.25) {
                            flyTarget = null;
                        }
                    }

                    controls.update();
                    updateWeather3D();
                    updateWalkAgents3D();
                    if (typeof updateTrafficVehicles3D === 'function') updateTrafficVehicles3D();
                    if (typeof updateTourFreeMove === 'function') updateTourFreeMove();
                    if (typeof updateTourFollowCamera === 'function') updateTourFollowCamera();
                    if (typeof updateTourProximity === 'function') updateTourProximity();
                    if (window._cloudsGroup) {
                        window._cloudsGroup.children.forEach(cg => {
                            cg.position.x += cg.userData.speed;
                            if (cg.position.x > 65) cg.position.x = -65;
                        });
                    }
                    renderer.render(scene, camera);
                } else if (ctx2d) {
                    if (isAutoTour) cam2d.targetAngle += 0.004;
                    cam2d.x += (cam2d.targetX - cam2d.x) * 0.16;
                    cam2d.y += (cam2d.targetY - cam2d.y) * 0.16;
                    cam2d.zoom += (cam2d.targetZoom - cam2d.zoom) * 0.16;
                    cam2d.angle += (cam2d.targetAngle - cam2d.angle) * 0.16;
                    cam2d.pitch += (cam2d.targetPitch - cam2d.pitch) * 0.16;
                    draw2DCampus();
                    drawWalkAgents2D();
                    if (typeof drawTrafficVehicles2D === 'function') drawTrafficVehicles2D();
                    if (typeof updateTourFollowCamera === 'function') updateTourFollowCamera();
                    if (typeof updateTourProximity === 'function') updateTourProximity();
                    drawWeather2D();
                }
                updateLabelPositions();
            }
            animate();

            window.scrollTo(0, 0);
            window.addEventListener('resize', () => {
                window.scrollTo(0, 0);
                if (webglAvailable) {
                    camera.aspect = container.clientWidth / container.clientHeight;
                    camera.updateProjectionMatrix();
                    renderer.setSize(container.clientWidth, container.clientHeight);
                } else {
                    canvas.width = container.clientWidth;
                    canvas.height = container.clientHeight;
                }
            });

            // ==========================================================
            // 5. FETCH API & RENDER PANEL MONITORING KANAN
            // ==========================================================
            function loadLiveState() {
                const tgl = document.getElementById('replayDate').value;
                const jam = isLiveMode ? '' : minutesToHHMM(document.getElementById('timeSlider').value);
                const url = API_URL + '?tanggal=' + encodeURIComponent(tgl) + (jam ? '&jam=' + encodeURIComponent(jam) : '');

                fetch(url)
                    .then(res => res.json())
                    .then(data => {
                        if (data.status !== 'ok') return;

                        document.getElementById('hudTanggal').textContent = data.tanggal_fmt;
                        document.getElementById('hudActiveJp').textContent = data.active_jp.label;

                        document.getElementById('statTotal').textContent = data.summary.total_kelas;
                        document.getElementById('statCheckin').textContent = data.summary.checkin;
                        document.getElementById('statBelum').textContent = data.summary.belum;
                        document.getElementById('statTugas').textContent = data.summary.ada_tugas;

                        document.getElementById('footMasuk').textContent = data.summary.checkin;
                        document.getElementById('footBelum').textContent = data.summary.belum;

                        // Populate / sync JP dropdown sesuai hari (Senin-Kamis / Jumat)
                        const jpSel = document.getElementById('replayJpSelect');
                        if (data.jp_slots && data.jp_slots.length) {
                            const jpSig = data.jp_slots.map(s => s.jp + ':' + s.start + '-' + s.end).join('|');
                            if (jpSel.dataset.sig !== jpSig) {
                                jpSel.dataset.sig = jpSig;
                                jpSel.innerHTML = '<option value="">Pilih Slot JP...</option>';
                                data.jp_slots.forEach(s => {
                                    const opt = document.createElement('option');
                                    opt.value = s.start;
                                    opt.textContent = s.label;
                                    jpSel.appendChild(opt);
                                });
                                const sliderEl = document.getElementById('timeSlider');
                                const [fh, fm] = data.jp_slots[0].start.split(':').map(Number);
                                const [lh, lm] = data.jp_slots[data.jp_slots.length - 1].end.split(':').map(Number);
                                if (!isNaN(fh) && !isNaN(fm)) sliderEl.min = String(fh * 60 + fm);
                                if (!isNaN(lh) && !isNaN(lm)) sliderEl.max = String(lh * 60 + lm);
                            }
                            if (data.active_jp && data.active_jp.jp !== '-' && data.active_jp.start) {
                                jpSel.value = data.active_jp.start;
                            } else {
                                jpSel.value = '';
                            }
                        }
                        if (isLiveMode && data.jam) {
                            document.getElementById('replayTimeDisplay').textContent = data.jam;
                            const [ch, cm] = data.jam.split(':').map(Number);
                            if (!isNaN(ch) && !isNaN(cm)) {
                                const sliderEl = document.getElementById('timeSlider');
                                const mins = ch * 60 + cm;
                                if (mins >= parseInt(sliderEl.min, 10) && mins <= parseInt(sliderEl.max, 10)) {
                                    sliderEl.value = String(mins);
                                }
                            }
                        }

                        lastDataPayload = data;
                        currentRooms = data.rooms || [];
                        currentFacilities = data.facilities || [];
                        updateHudMetrics();
                        buildCampusRooms(currentRooms, currentFacilities);
                        syncCheckinAgents(currentRooms, currentFacilities);
                        renderClassCards();
                    })
                    .catch(err => console.error('Gagal memuat status live:', err));
            }

            window.setViewMode = function(mode) {
                if (!IS_INTERNAL_LIVE && mode === 'sarana') {
                    window.location.href = '<?= base_url("auth") ?>';
                    return;
                }
                viewMode = mode;
                const btnKbm = document.getElementById('btnModeKbm');
                const btnSar = document.getElementById('btnModeSarana');
                if (mode === 'sarana') {
                    btnSar.className = 'btn btn-sm btn-primary rounded-pill px-3 fw-semibold';
                    btnKbm.className = 'btn btn-sm btn-light rounded-pill px-3 fw-semibold text-secondary';
                } else {
                    btnKbm.className = 'btn btn-sm btn-dark rounded-pill px-3 fw-semibold';
                    btnSar.className = 'btn btn-sm btn-light rounded-pill px-3 fw-semibold text-secondary';
                }
                updateHudMetrics();
                buildCampusRooms(currentRooms, currentFacilities);
                renderClassCards();
            };

            function updateHudMetrics() {
                if (!lastDataPayload) return;
                const data = lastDataPayload;
                document.getElementById('hudTanggal').textContent = data.tanggal_fmt;

                if (viewMode === 'sarana' && data.sarana_summary) {
                    const s = data.sarana_summary;
                    document.getElementById('hudStatTitle').textContent = 'Statistik Kondisi Sarana';
                    document.getElementById('hudActiveJp').textContent = s.total_ruangan + ' Ruangan';
                    document.getElementById('statTotal').textContent = s.total_ruangan;
                    document.getElementById('statCheckin').textContent = s.baik;
                    document.getElementById('statBelum').textContent = s.perawatan;
                    document.getElementById('statTugas').textContent = s.rusak;
                    document.getElementById('lblStat1').textContent = 'Ruang';
                    document.getElementById('lblStat2').textContent = 'Baik';
                    document.getElementById('lblStat3').textContent = 'Rawat';
                    document.getElementById('lblStat4').textContent = 'Rusak';
                    document.getElementById('footMasuk').textContent = s.baik + ' ruang baik';
                    document.getElementById('footBelum').textContent = (s.perawatan + s.rusak) + ' perlu perhatian';
                } else {
                    document.getElementById('hudStatTitle').textContent = 'Statistik JP berlangsung';
                    document.getElementById('hudActiveJp').textContent = data.active_jp.label;
                    document.getElementById('statTotal').textContent = data.summary.total_kelas;
                    document.getElementById('statCheckin').textContent = data.summary.checkin;
                    document.getElementById('statBelum').textContent = data.summary.belum;
                    document.getElementById('statTugas').textContent = data.summary.ada_tugas;
                    document.getElementById('lblStat1').textContent = 'Kelas';
                    document.getElementById('lblStat2').textContent = 'Check-in';
                    document.getElementById('lblStat3').textContent = 'Belum';
                    document.getElementById('lblStat4').textContent = 'Tugas';
                    document.getElementById('footMasuk').textContent = data.summary.checkin;
                    document.getElementById('footBelum').textContent = data.summary.belum;
                }
            }

            window.toggleMonitoringPanel = function() {
                const panel = document.getElementById('monitoringPanel');
                const btnShow = document.getElementById('btnShowPanel');
                if (!panel) return;
                const hidden = panel.classList.toggle('is-hidden');
                if (btnShow) btnShow.classList.toggle('is-visible', hidden);
                setTimeout(() => window.dispatchEvent(new Event('resize')), 30);
            };

            window.openCheckinModal = function(preselectRoom) {
                const sel = document.getElementById('checkinRoomSelect');
                if (sel) {
                    const opts = [];
                    (currentRooms || []).forEach(r => {
                        opts.push({ name: r.rombel_nama, id: r.rombel_id, group: 'Kelas' });
                    });
                    (currentFacilities || []).forEach(f => {
                        opts.push({ name: f.label, id: 0, group: 'Fasilitas / Ruangan Lain' });
                    });
                    sel.innerHTML = opts.map(o => `<option value="${escapeHtml(o.name)}" data-rombel="${o.id}">${escapeHtml(o.group)}: ${escapeHtml(o.name)}</option>`).join('');
                    if (preselectRoom) {
                        for (let i = 0; i < sel.options.length; i++) {
                            if (sel.options[i].value.toLowerCase() === preselectRoom.toLowerCase()) {
                                sel.selectedIndex = i;
                                break;
                            }
                        }
                    } else if (myActiveCheckin && myActiveCheckin.ruangan_nama) {
                        sel.value = myActiveCheckin.ruangan_nama;
                    }
                    updateCheckinQrPreview();
                }

                const banner = document.getElementById('myCheckinStatusBanner');
                if (banner) {
                    if (myActiveCheckin && myActiveCheckin.ruangan_nama) {
                        banner.classList.remove('d-none');
                        banner.classList.add('d-flex');
                        document.getElementById('myCheckinRoomLabel').textContent = myActiveCheckin.ruangan_nama + ' (' + (myActiveCheckin.keperluan || '') + ')';
                        document.getElementById('myCheckinExpLabel').textContent = 'Aktif sejak ' + String(myActiveCheckin.checkin_at || '').slice(11, 16);
                    } else {
                        banner.classList.add('d-none');
                        banner.classList.remove('d-flex');
                    }
                }
                bootstrap.Modal.getOrCreateInstance(document.getElementById('modalCheckinRuangan')).show();
            };

            window.updateCheckinQrPreview = function() {
                const sel = document.getElementById('checkinRoomSelect');
                if (!sel || !sel.value) return;
                const qrUrl = '<?= base_url("live/checkin?room=") ?>' + encodeURIComponent(sel.value);
                document.getElementById('qrRoomTitle').textContent = sel.value;
                document.getElementById('qrRoomImg').src = 'https://api.qrserver.com/v1/create-qr-code/?size=160x160&data=' + encodeURIComponent(qrUrl);
            };

            window.toggleCheckinQrBox = function() {
                document.getElementById('checkinQrBox').classList.toggle('d-none');
                updateCheckinQrPreview();
            };

            window.submitCheckin = function() {
                const sel = document.getElementById('checkinRoomSelect');
                const opt = sel.options[sel.selectedIndex];
                const body = new URLSearchParams({
                    ruangan_nama: sel.value,
                    rombel_id: opt ? (opt.getAttribute('data-rombel') || 0) : 0,
                    keperluan: document.getElementById('checkinKeperluan').value,
                    durasi: document.getElementById('checkinDurasi').value,
                });
                fetch(CHECKIN_API_URL, { method: 'POST', body: body })
                    .then(r => r.json())
                    .then(res => {
                        if (res.status === 'ok') {
                            const prevRoom = (myActiveCheckin && myActiveCheckin.ruangan_nama) ? myActiveCheckin.ruangan_nama : (res.data.prev_room || 'GERBANG_DEPAN');
                            myActiveCheckin = res.data;
                            const txt = document.getElementById('btnTopCheckinText');
                            const btn = document.getElementById('btnTopCheckin');
                            if (txt) txt.textContent = 'Di ' + res.data.ruangan_nama;
                            if (btn) { btn.classList.remove('btn-outline-primary'); btn.classList.add('btn-success'); }
                            bootstrap.Modal.getOrCreateInstance(document.getElementById('modalCheckinRuangan')).hide();
                            // Hapus 1 agen lama dari ruangan sebelumnya jika pindah ruangan
                            if (prevRoom !== 'GERBANG_DEPAN') {
                                removeOneAgentFromRoom(prevRoom);
                            }
                            spawnWalkAgent(prevRoom, res.data.ruangan_nama, IS_INTERNAL_LIVE, false, res.data.foto || null);
                            const k = String(res.data.ruangan_nama || '').toUpperCase();
                            prevCheckinCounts[k] = (prevCheckinCounts[k] || 0) + 1;
                            loadLiveState();
                        } else {
                            alert(res.message || 'Gagal check-in.');
                        }
                    })
                    .catch(() => alert('Gagal menghubungi server.'));
            };

            window.submitCheckout = function() {
                fetch(CHECKOUT_API_URL, { method: 'POST' })
                    .then(r => r.json())
                    .then(res => {
                        if (res.status === 'ok') {
                            myActiveCheckin = null;
                            const txt = document.getElementById('btnTopCheckinText');
                            const btn = document.getElementById('btnTopCheckin');
                            if (txt) txt.textContent = 'Check-in Ruangan';
                            if (btn) { btn.classList.add('btn-outline-primary'); btn.classList.remove('btn-success'); }
                            bootstrap.Modal.getOrCreateInstance(document.getElementById('modalCheckinRuangan')).hide();
                            loadLiveState();
                        }
                    });
            };

            window.openOccupantsModal = function(ruanganNama) {
                const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalRoomOccupants'));
                document.getElementById('occModalTitle').textContent = 'Check-in Aktif: ' + ruanganNama;
                const bodyEl = document.getElementById('occModalBody');
                bodyEl.innerHTML = '<div class="text-center py-3"><div class="spinner-border spinner-border-sm text-primary"></div></div>';
                modal.show();
                fetch(OCCUPANTS_API_URL + '?ruangan=' + encodeURIComponent(ruanganNama))
                    .then(r => r.json())
                    .then(res => {
                        if (!res.is_internal) {
                            bodyEl.innerHTML = `<div class="text-center py-3">
                                <div class="fs-3 fw-bold text-primary">${res.count || 0} orang</div>
                                <div class="small text-muted">sedang check-in di ruangan ini.</div>
                                <div class="small text-muted mt-2">Login akun internal untuk melihat detail nama penghuni.</div>
                            </div>`;
                            return;
                        }
                        if (!res.occupants || res.occupants.length === 0) {
                            bodyEl.innerHTML = '<div class="text-center py-3 text-muted small">Belum ada yang check-in di ruangan ini.</div>';
                            return;
                        }
                        bodyEl.innerHTML = res.occupants.map(o => `
                            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                <div>
                                    <div class="fw-semibold small text-dark">${escapeHtml(o.nama)} <span class="badge bg-light text-secondary border ms-1">${escapeHtml(o.role)}</span></div>
                                    <div class="text-muted" style="font-size:0.72rem;">${escapeHtml(o.keperluan)}</div>
                                </div>
                                <span class="badge bg-success-subtle text-success rounded-pill">${escapeHtml(o.checkin_at)}</span>
                            </div>`).join('');
                    });
            };

            window.openKantorAiModal = function() {
                if (!IS_INTERNAL_LIVE) {
                    window.location.href = '<?= base_url("auth") ?>';
                    return;
                }
                const modalEl = document.getElementById('modalKantorAi');
                const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                modal.show();
                askKantorAi('Ringkasan KBM hari ini');
            };

            window.askKantorAi = function(q) {
                const gridEl = document.getElementById('kantorAiSummaryGrid');
                const ansEl = document.getElementById('kantorAiAnswerBox');
                const tanggal = document.getElementById('replayDate').value || '<?= $today ?>';
                const jam = isLiveMode ? new Date().toTimeString().slice(0, 5) : minutesToHHMM(document.getElementById('timeSlider').value);

                ansEl.innerHTML = '<span class="spinner-border spinner-border-sm text-primary me-2"></span>Kantor AI sedang menganalisis data sekolah...';

                const url = KANTOR_AI_API_URL + '?tanggal=' + encodeURIComponent(tanggal) + '&jam=' + encodeURIComponent(jam) + '&q=' + encodeURIComponent(q || '');
                fetch(url)
                    .then(r => r.json())
                    .then(res => {
                        if (res.status !== 'ok') {
                            ansEl.innerHTML = '<span class="text-danger">Gagal memuat data Kantor AI.</span>';
                            return;
                        }
                        const k = res.kbm || {};
                        const ab = res.absensi || {};
                        const sr = res.sarana || {};
                        document.getElementById('kantorAiSub').textContent = (res.tanggal_fmt || tanggal) + ' • ' + (res.jam || jam) + ' WIB' + (res.active_jp ? ' • ' + res.active_jp.label : '');
                        gridEl.innerHTML = `
                            <div class="col-6 col-md-3">
                                <div class="p-2.5 rounded-3 border bg-success-subtle text-success">
                                    <div style="font-size:0.68rem;" class="fw-bold text-uppercase">KBM &amp; Kuis</div>
                                    <div class="fs-5 fw-bold outfit">${k.checkin || 0}/${k.total_kelas || 0}</div>
                                    <div style="font-size:0.68rem;">${k.kuis || 0} sedang kuis</div>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="p-2.5 rounded-3 border bg-primary-subtle text-primary">
                                    <div style="font-size:0.68rem;" class="fw-bold text-uppercase">Absensi Siswa</div>
                                    <div class="fs-5 fw-bold outfit">${ab.hadir || 0}</div>
                                    <div style="font-size:0.68rem;">S:${ab.sakit || 0} I:${ab.izin || 0} A:${ab.alpa || 0}</div>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="p-2.5 rounded-3 border bg-warning-subtle text-warning-emphasis">
                                    <div style="font-size:0.68rem;" class="fw-bold text-uppercase">Pelanggaran</div>
                                    <div class="fs-5 fw-bold outfit">${res.pelanggaran_hari_ini || 0}</div>
                                    <div style="font-size:0.68rem;">Catatan hari ini</div>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="p-2.5 rounded-3 border bg-info-subtle text-info-emphasis">
                                    <div style="font-size:0.68rem;" class="fw-bold text-uppercase">Sarana Rusak</div>
                                    <div class="fs-5 fw-bold outfit">${sr.rusak || 0}</div>
                                    <div style="font-size:0.68rem;">${sr.perawatan || 0} perawatan</div>
                                </div>
                            </div>`;
                        ansEl.innerHTML = res.answer || 'Data berhasil dimuat.';
                    })
                    .catch(() => {
                        ansEl.innerHTML = '<span class="text-danger">Terjadi kesalahan jaringan saat menghubungi Kantor AI.</span>';
                    });
            };

            window.openSaranaModal = function(nama, rombelId) {
                if (!IS_INTERNAL_LIVE) {
                    window.location.href = '<?= base_url("auth") ?>';
                    return;
                }
                const modalEl = document.getElementById('modalSaranaRuangan');
                const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                document.getElementById('saranaModalTitle').textContent = 'Sarana: ' + nama;
                const bodyEl = document.getElementById('saranaModalBody');
                const actEl = document.getElementById('saranaModalActions');
                bodyEl.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary"></div><div class="small text-muted mt-2">Memuat data sarana ruangan...</div></div>';
                actEl.innerHTML = '';
                modal.show();

                const url = SARANA_API_URL + '?nama=' + encodeURIComponent(nama) + (rombelId ? '&rombel_id=' + encodeURIComponent(rombelId) : '');
                fetch(url)
                    .then(r => r.json())
                    .then(res => {
                        if (res.status !== 'ok') {
                            bodyEl.innerHTML = '<div class="alert alert-danger mb-0">Gagal memuat data sarana.</div>';
                            return;
                        }
                        const d = res.data;
                        const laporUrl = '<?= base_url("lapor") ?>?lokasi=' + encodeURIComponent(d.nama_ruangan) + (rombelId ? '&rombel_id=' + encodeURIComponent(rombelId) : '');
                        let btns = `<a href="${laporUrl}" target="_blank" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-semibold"><i class="bi bi-exclamation-triangle me-1"></i> Lapor Kerusakan</a>`;
                        actEl.innerHTML = btns;

                        const itemsHtml = d.items.length === 0
                            ? `<div class="text-center py-4 bg-light rounded-4 border">
                                   <i class="bi bi-inbox fs-2 text-muted d-block mb-1"></i>
                                   <div class="fw-semibold text-dark small">Belum ada inventaris barang terdata di ruangan ini</div>
                                   <small class="text-muted">Data diambil otomatis dari modul Sarpras (<code>sarpras_ruangan</code> &amp; <code>sarpras_aset</code>).</small>
                               </div>`
                            : `<div class="table-responsive">
                                   <table class="table table-sm table-hover align-middle mb-0">
                                       <thead class="table-light">
                                           <tr>
                                               <th class="small text-secondary">Barang</th>
                                               <th class="small text-secondary">Kategori</th>
                                               <th class="small text-secondary text-center">Jumlah</th>
                                               <th class="small text-secondary text-end">Kondisi</th>
                                           </tr>
                                       </thead>
                                       <tbody>
                                           ${d.items.map(it => {
                                               const kBadge = (it.kondisi === 'SANGAT_BAIK' || it.kondisi === 'BAIK')
                                                   ? 'bg-success-subtle text-success'
                                                   : ((it.kondisi === 'PERLU_PERAWATAN' || it.kondisi === 'RUSAK_RINGAN') ? 'bg-warning-subtle text-warning-emphasis' : 'bg-danger-subtle text-danger');
                                               return `<tr>
                                                   <td><div class="fw-semibold text-dark small">${escapeHtml(it.nama_barang)}</div><small class="text-muted">${escapeHtml(it.merk)}</small></td>
                                                   <td><span class="badge bg-light text-secondary border">${escapeHtml(it.kategori)}</span></td>
                                                   <td class="text-center fw-bold">${it.qty} ${escapeHtml(it.satuan)}</td>
                                                   <td class="text-end"><span class="badge ${kBadge} rounded-pill">${escapeHtml(it.kondisi.replace(/_/g, ' '))}</span></td>
                                               </tr>`;
                                           }).join('')}
                                       </tbody>
                                   </table>
                               </div>`;

                        bodyEl.innerHTML = `
                            <div class="row g-2 mb-3">
                                <div class="col-md-4"><div class="p-2.5 rounded-3 bg-light border"><small class="text-muted d-block" style="font-size:0.7rem;">PENANGGUNG JAWAB</small><span class="fw-bold text-dark small">${escapeHtml(d.penanggung_jawab)}</span></div></div>
                                <div class="col-4 col-md-4"><div class="p-2.5 rounded-3 bg-light border"><small class="text-muted d-block" style="font-size:0.7rem;">KODE / KAPASITAS</small><span class="fw-bold text-dark small">${escapeHtml(d.kode_ruangan)} • ${d.kapasitas || d.jumlah_siswa || '-'} org</span></div></div>
                                <div class="col-8 col-md-4"><div class="p-2.5 rounded-3 bg-light border"><small class="text-muted d-block" style="font-size:0.7rem;">LUAS RUANGAN</small><span class="fw-bold text-dark small">${d.luas_ruangan ? d.luas_ruangan + ' m²' : '-'}</span></div></div>
                            </div>
                            <div class="row g-2 text-center mb-3">
                                <div class="col-3"><div class="p-2 rounded-3 bg-primary-subtle text-primary"><div class="fw-bold fs-5">${d.counts.total}</div><small class="fw-semibold" style="font-size:0.7rem;">Total Aset</small></div></div>
                                <div class="col-3"><div class="p-2 rounded-3 bg-success-subtle text-success"><div class="fw-bold fs-5">${d.counts.baik}</div><small class="fw-semibold" style="font-size:0.7rem;">Baik</small></div></div>
                                <div class="col-3"><div class="p-2 rounded-3 bg-warning-subtle text-warning-emphasis"><div class="fw-bold fs-5">${d.counts.perawatan}</div><small class="fw-semibold" style="font-size:0.7rem;">Perawatan</small></div></div>
                                <div class="col-3"><div class="p-2 rounded-3 bg-danger-subtle text-danger"><div class="fw-bold fs-5">${d.counts.rusak}</div><small class="fw-semibold" style="font-size:0.7rem;">Rusak</small></div></div>
                            </div>
                            ${itemsHtml}`;
                    })
                    .catch(() => {
                        bodyEl.innerHTML = '<div class="alert alert-danger mb-0">Terjadi kesalahan saat menghubungi server.</div>';
                    });
            };

            function renderClassCards() {
                const containerEl = document.getElementById('classCardsContainer');
                const q = document.getElementById('filterSearch').value.toLowerCase();
                const tingkat = document.getElementById('filterTingkat').value;

                const filtered = currentRooms.filter(r => {
                    if (tingkat && r.tingkat !== tingkat) return false;
                    if (q) {
                        const itemNames = (r.sarana_items || []).map(it => it.nama).join(' ');
                        const hay = (r.rombel_nama + ' ' + r.mapel + ' ' + r.guru + ' ' + itemNames).toLowerCase();
                        if (!hay.includes(q)) return false;
                    }
                    return true;
                });

                const facFiltered = (viewMode === 'sarana' && !tingkat)
                    ? (currentFacilities || []).filter(f => {
                        if (!q) return true;
                        const itemNames = (f.sarana_items || []).map(it => it.nama).join(' ');
                        return (f.label + ' ' + itemNames).toLowerCase().includes(q);
                    })
                    : [];

                document.getElementById('panelCountBadge').textContent = viewMode === 'sarana'
                    ? (filtered.length + facFiltered.length) + ' ruang'
                    : filtered.length + ' kelas';

                if (filtered.length === 0 && facFiltered.length === 0) {
                    containerEl.innerHTML = '<div class="col-12 text-center py-4 text-muted small">Tidak ada ruangan yang cocok dengan filter.</div>';
                    return;
                }

                const renderItemsPreview = (items) => {
                    if (!items || items.length === 0) {
                        return '<div class="text-muted fst-italic" style="font-size:0.68rem;">Belum ada barang terdata</div>';
                    }
                    const shown = items.slice(0, 4).map(it => {
                        const dotCol = (it.kondisi === 'SANGAT_BAIK' || it.kondisi === 'BAIK') ? '#10b981' : ((it.kondisi === 'PERLU_PERAWATAN' || it.kondisi === 'RUSAK_RINGAN') ? '#f59e0b' : '#ef4444');
                        return `<div class="d-flex justify-content-between align-items-center text-truncate" style="font-size:0.68rem; line-height:1.35;">
                            <span class="text-truncate text-dark"><span style="display:inline-block;width:6px;height:6px;border-radius:50%;background:${dotCol};margin-right:4px;"></span>${escapeHtml(it.nama)}</span>
                            <span class="fw-bold text-primary ms-1">${it.qty}</span>
                        </div>`;
                    }).join('');
                    const extra = items.length > 4 ? `<div class="text-primary fw-semibold mt-0.5" style="font-size:0.65rem;">+${items.length - 4} barang lainnya...</div>` : '';
                    return shown + extra;
                };

                const roomCardsHtml = filtered.map(r => {
                    let badgeClass = r.status === 'kuis'
                        ? 'text-white'
                        : (r.status === 'mengajar'
                            ? 'bg-success-subtle text-success'
                            : (r.status === 'tugas' ? 'bg-info-subtle text-info-emphasis' : 'bg-light text-secondary border'));
                    let badgeStyle = r.status === 'kuis' ? 'background:#7c3aed;' : '';
                    let badgeText = r.status_label;
                    if (viewMode === 'sarana') {
                        badgeClass = r.sarana_status === 'baik'
                            ? 'bg-success-subtle text-success'
                            : (r.sarana_status === 'perawatan' ? 'bg-warning-subtle text-warning-emphasis' : (r.sarana_status === 'rusak' ? 'bg-danger-subtle text-danger' : 'bg-light text-secondary border'));
                        badgeStyle = '';
                        badgeText = r.sarana_status === 'baik' ? 'Baik' : (r.sarana_status === 'perawatan' ? 'Perawatan' : (r.sarana_status === 'rusak' ? 'Rusak' : 'Belum Data'));
                    }
                    return `
                <div class="col-6">
                    <div class="class-card" ${viewMode === 'sarana' ? `style="cursor:pointer;" onclick="openSaranaModal('${escapeHtml(r.rombel_nama)}', ${r.rombel_id})"` : ''}>
                        <div class="d-flex justify-content-between align-items-center px-2 py-1.5 border-bottom">
                            <span class="fw-bold outfit text-dark" style="font-size: 0.85rem;">${escapeHtml(r.rombel_nama)}</span>
                            <span class="badge ${badgeClass} rounded-pill" style="font-size: 0.65rem;${badgeStyle}">${escapeHtml(badgeText)}</span>
                        </div>
                        ${viewMode !== 'sarana' ? `
                        <div class="class-card-img-wrap">
                            <img src="${r.foto}" class="class-card-img" alt="${escapeHtml(r.guru)}" onerror="if(!this.dataset.siagaFallback){this.dataset.siagaFallback='1';this.src='https://siaga.sman4-tsm.sch.id/assets/foto_guru/default.jpg';}else{this.onerror=null;this.src='<?= base_url('assets/foto_guru/default.jpg') ?>';}">
                        </div>` : ''}
                        <div class="p-2 d-flex flex-column flex-grow-1">
                            ${viewMode === 'sarana' ? `
                                <div class="d-flex justify-content-between align-items-center mb-1 pb-1 border-bottom">
                                    <span class="fw-bold text-dark" style="font-size:0.72rem;">Aset: ${r.sarana_total || 0}</span>
                                    <span class="text-muted" style="font-size:0.65rem;">B:${r.sarana_baik || 0} R:${(r.sarana_perawatan || 0) + (r.sarana_rusak || 0)}</span>
                                </div>
                                <div class="mb-1">${renderItemsPreview(r.sarana_items)}</div>
                            ` : `
                                <div class="fw-bold text-dark text-truncate" style="font-size: 0.78rem;" title="${escapeHtml(r.mapel)}">${escapeHtml(r.mapel)}</div>
                                <div class="text-muted text-truncate" style="font-size: 0.7rem;" title="${escapeHtml(r.guru)}">${escapeHtml(r.guru)}</div>
                                ${r.is_kuis ? `<div class="text-truncate mt-1" style="font-size: 0.66rem; color:#6d28d9; font-weight:600;" title="${escapeHtml(r.kuis_judul || '')}"><i class="bi bi-ui-checks-grid"></i> ${escapeHtml(r.kuis_judul || 'Kuis Aktif')}${r.kuis_peserta > 0 ? ' (' + r.kuis_peserta + ' siswa)' : ''}</div>` : ''}
                            `}
                            <div class="mt-auto pt-2 d-flex justify-content-between align-items-center gap-1">
                                <span class="text-muted" style="font-size: 0.66rem;">
                                    ${r.waktu_checkin && viewMode !== 'sarana' ? 'Masuk ' + r.waktu_checkin : 'Lt. ' + r.lantai}
                                    ${(r.checkin_count || 0) > 0 ? `<a href="javascript:void(0)" onclick="event.stopPropagation(); openOccupantsModal('${escapeHtml(r.rombel_nama)}')" class="badge bg-success-subtle text-success text-decoration-none ms-1">👥 ${r.checkin_count}</a>` : ''}
                                </span>
                                <div class="d-flex gap-1" onclick="event.stopPropagation();">
                                    ${IS_INTERNAL_LIVE ? `<button type="button" class="btn-focus-3d" onclick="openSaranaModal('${escapeHtml(r.rombel_nama)}', ${r.rombel_id})" title="Lihat Sarana Ruangan">
                                        <i class="bi bi-box-seam"></i>
                                    </button>` : ''}
                                    <button type="button" class="btn-focus-3d" onclick="focusRoom(${r.rombel_id})">
                                        <i class="bi bi-geo-alt"></i> 3D
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>`;
                }).join('');

                const facCardsHtml = facFiltered.map(f => {
                    const badgeClass = f.sarana_status === 'baik'
                        ? 'bg-success-subtle text-success'
                        : (f.sarana_status === 'perawatan' ? 'bg-warning-subtle text-warning-emphasis' : (f.sarana_status === 'rusak' ? 'bg-danger-subtle text-danger' : 'bg-light text-secondary border'));
                    const badgeText = f.sarana_status === 'baik' ? 'Baik' : (f.sarana_status === 'perawatan' ? 'Perawatan' : (f.sarana_status === 'rusak' ? 'Rusak' : 'Belum Data'));
                    return `
                <div class="col-6">
                    <div class="class-card" style="cursor:pointer;" onclick="openSaranaModal('${escapeHtml(f.label)}', 0)">
                        <div class="d-flex justify-content-between align-items-center px-2 py-1.5 border-bottom bg-light">
                            <span class="fw-bold outfit text-dark text-truncate" style="font-size: 0.8rem;" title="${escapeHtml(f.label)}">${escapeHtml(f.label)}</span>
                            <span class="badge ${badgeClass} rounded-pill" style="font-size: 0.62rem;">${escapeHtml(badgeText)}</span>
                        </div>
                        <div class="p-2 d-flex flex-column flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center mb-1 pb-1 border-bottom">
                                <span class="fw-bold text-dark" style="font-size:0.72rem;">Aset: ${f.sarana_total || 0}</span>
                                <span class="text-muted" style="font-size:0.65rem;">Lt. ${f.lantai}</span>
                            </div>
                            <div class="mb-1">${renderItemsPreview(f.sarana_items)}</div>
                            <div class="mt-auto pt-2 d-flex justify-content-between align-items-center gap-1">
                                <span class="text-muted" style="font-size: 0.66rem;">Lt. ${f.lantai}</span>
                                <div class="d-flex gap-1" onclick="event.stopPropagation();">
                                    <button type="button" class="btn-focus-3d" onclick="openSaranaModal('${escapeHtml(f.label)}', 0)" title="Lihat Sarana Ruangan">
                                        <i class="bi bi-box-seam"></i>
                                    </button>
                                    <button type="button" class="btn-focus-3d" onclick="focusFacility('${escapeHtml(f.label)}')" title="Fokus ke Ruangan di 3D">
                                        <i class="bi bi-geo-alt"></i> 3D
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>`;
                }).join('');

                containerEl.innerHTML = roomCardsHtml + facCardsHtml;
            }

            // Helpers & Event Listeners
            function minutesToHHMM(mins) {
                const h = Math.floor(mins / 60);
                const m = mins % 60;
                return String(h).padStart(2, '0') + ':' + String(m).padStart(2, '0');
            }
            function escapeHtml(str) {
                return String(str || '').replace(/[&<>"']/g, s => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[s]));
            }

            function lerpHexColor(hexA, hexB, t) {
                const c = Math.max(0, Math.min(1, t));
                const r1 = (hexA >> 16) & 255, g1 = (hexA >> 8) & 255, b1 = hexA & 255;
                const r2 = (hexB >> 16) & 255, g2 = (hexB >> 8) & 255, b2 = hexB & 255;
                const r = Math.round(r1 + (r2 - r1) * c);
                const g = Math.round(g1 + (g2 - g1) * c);
                const b = Math.round(b1 + (b2 - b1) * c);
                return (r << 16) | (g << 8) | b;
            }

            function updateEnvironmentByTime(minutesOfDay) {
                const m = ((Number(minutesOfDay) || 0) % 1440 + 1440) % 1440;
                let skyHex, ambHex, ambInt, dirHex, dirInt, gndHex, sunPos;
                let phaseText = '☀️ Siang';
                let phaseClass = 'bg-info-subtle text-info-emphasis border-info-subtle';
                let isNightOrDusk = false;

                if (m < 330 || m >= 1110) {
                    // Malam (18:30 - 05:30)
                    skyHex = 0x0b1120; ambHex = 0x475569; ambInt = 0.34;
                    dirHex = 0x93c5fd; dirInt = 0.28; gndHex = 0x3f4c39;
                    sunPos = [-35, 55, -25];
                    phaseText = '🌙 Malam';
                    phaseClass = 'bg-dark text-white border-secondary';
                    isNightOrDusk = true;
                } else if (m < 420) {
                    // Subuh / Pagi (05:30 - 07:00)
                    const t = (m - 330) / 90;
                    skyHex = t < 0.45 ? lerpHexColor(0x0b1120, 0xfdba74, t / 0.45) : lerpHexColor(0xfdba74, 0xdbeafe, (t - 0.45) / 0.55);
                    ambHex = lerpHexColor(0x64748b, 0xffffff, t);
                    ambInt = 0.36 + 0.36 * t;
                    dirHex = lerpHexColor(0xfb923c, 0xfffbeb, t);
                    dirInt = 0.35 + 0.50 * t;
                    gndHex = lerpHexColor(0x4b5842, 0xa3b18a, t);
                    sunPos = [60 - 15 * t, 20 + 40 * t, 30];
                    phaseText = '🌅 Pagi';
                    phaseClass = 'bg-warning-subtle text-warning-emphasis border-warning-subtle';
                    isNightOrDusk = t < 0.35;
                } else if (m < 990) {
                    // Siang (07:00 - 16:30)
                    const t = (m - 420) / 570;
                    skyHex = 0xdbeafe; ambHex = 0xffffff; ambInt = 0.72;
                    dirHex = 0xfffbeb; dirInt = 0.85; gndHex = 0xa3b18a;
                    sunPos = [45 - 85 * t, 65 + Math.sin(t * Math.PI) * 15, 35];
                    phaseText = '☀️ Siang';
                    phaseClass = 'bg-info-subtle text-info-emphasis border-info-subtle';
                } else {
                    // Sore / Senja menuju Malam (16:30 - 18:30)
                    const t = (m - 990) / 120;
                    skyHex = t < 0.55 ? lerpHexColor(0xdbeafe, 0xfb923c, t / 0.55) : lerpHexColor(0xfb923c, 0x0b1120, (t - 0.55) / 0.45);
                    ambHex = lerpHexColor(0xffffff, 0x475569, t);
                    ambInt = 0.72 - 0.38 * t;
                    dirHex = t < 0.55 ? lerpHexColor(0xfffbeb, 0xf97316, t / 0.55) : lerpHexColor(0xf97316, 0x93c5fd, (t - 0.55) / 0.45);
                    dirInt = 0.85 - 0.57 * t;
                    gndHex = lerpHexColor(0xa3b18a, 0x3f4c39, t);
                    sunPos = [-40, 55 - 35 * t, -20];
                    phaseText = t < 0.75 ? '🌇 Sore' : '🌙 Malam';
                    phaseClass = t < 0.75 ? 'bg-warning-subtle text-warning-emphasis border-warning-subtle' : 'bg-dark text-white border-secondary';
                    isNightOrDusk = t >= 0.6;
                }

                const isRain = activeWeather === 'hujan' || activeWeather === 'petir';
                const isCloudy = activeWeather === 'berawan';
                if (isRain) {
                    skyHex = lerpHexColor(skyHex, 0x1e293b, 0.58);
                    ambInt *= 0.72;
                    dirInt *= 0.45;
                    gndHex = lerpHexColor(gndHex, 0x334155, 0.25);
                    if (m >= 1020 || m < 390) isNightOrDusk = true;
                } else if (isCloudy) {
                    skyHex = lerpHexColor(skyHex, 0x94a3b8, 0.35);
                    dirInt *= 0.72;
                }

                const phaseEl = document.getElementById('hudDayPhase');
                if (phaseEl) {
                    phaseEl.textContent = phaseText;
                    phaseEl.className = 'badge border rounded-pill ' + phaseClass;
                }

                const cssHex = '#' + skyHex.toString(16).padStart(6, '0');
                container.style.background = isNightOrDusk
                    ? `linear-gradient(180deg, ${cssHex} 0%, #1e293b 100%)`
                    : `linear-gradient(180deg, ${cssHex} 0%, #f1f5f9 100%)`;

                if (webglAvailable && scene) {
                    scene.background.setHex(skyHex);
                    if (scene.fog) scene.fog.color.setHex(skyHex);
                    if (envAmbientLight) {
                        envAmbientLight.color.setHex(ambHex);
                        envAmbientLight.intensity = ambInt;
                    }
                    if (envDirLight) {
                        envDirLight.color.setHex(dirHex);
                        envDirLight.intensity = dirInt;
                        envDirLight.position.set(sunPos[0], sunPos[1], sunPos[2]);
                    }
                    if (envGroundMat) {
                        envGroundMat.color.setHex(gndHex);
                    }
                    if (nightLightsGroup) {
                        nightLightsGroup.visible = isNightOrDusk;
                    }
                    if (rainSystem) {
                        rainSystem.visible = isRain;
                    }
                }
            }

            function findRoomCoordsByName(name) {
                if (!name || name === 'GERBANG_DEPAN') {
                    return { x: -43, y: 0, z: 12.5 };
                }
                const target = String(name).trim().toLowerCase();
                const rm = (currentRooms || []).find(r => String(r.rombel_nama || '').trim().toLowerCase() === target);
                if (rm) return { x: rm.x || 0, y: ((rm.lantai || 1) - 1) * 3.8, z: rm.z || 0 };
                const fc = (currentFacilities || []).find(f => String(f.label || '').trim().toLowerCase() === target);
                if (fc) return { x: fc.x || 0, y: ((fc.lantai || 1) - 1) * 3.8, z: fc.z || 0 };
                return { x: -43, y: 0, z: 12.5 };
            }

            let _personShared = null;
            function getPersonShared() {
                if (_personShared) return _personShared;
                _personShared = {
                    skinMat: new THREE.MeshLambertMaterial({ color: 0xf6c79c }),
                    hairMat: new THREE.MeshLambertMaterial({ color: 0x1e293b }),
                    shoeMat: new THREE.MeshLambertMaterial({ color: 0x0f172a }),
                    whiteMat: new THREE.MeshLambertMaterial({ color: 0xf8fafc }),
                    tieMat: new THREE.MeshLambertMaterial({ color: 0x1e3a8a }),
                    teacherShirtMat: new THREE.MeshLambertMaterial({ color: 0x0f766e }),
                    teacherPantsMat: new THREE.MeshLambertMaterial({ color: 0x1e293b }),
                    studentShirtMat: new THREE.MeshLambertMaterial({ color: 0xf8fafc }),
                    studentPantsMat: new THREE.MeshLambertMaterial({ color: 0x64748b }),
                    shadowMat: new THREE.MeshBasicMaterial({ color: 0x000000, transparent: true, opacity: 0.22 }),
                    legGeo: new THREE.CylinderGeometry(0.085, 0.068, 0.58, 8),
                    shoeGeo: new THREE.BoxGeometry(0.14, 0.09, 0.24),
                    torsoGeo: new THREE.CylinderGeometry(0.21, 0.18, 0.58, 10),
                    collarGeo: new THREE.CylinderGeometry(0.12, 0.15, 0.08, 8),
                    tieGeo: new THREE.BoxGeometry(0.06, 0.28, 0.03),
                    armGeo: new THREE.CylinderGeometry(0.065, 0.052, 0.44, 8),
                    handGeo: new THREE.SphereGeometry(0.055, 8, 8),
                    neckGeo: new THREE.CylinderGeometry(0.065, 0.075, 0.12, 8),
                    headGeo: new THREE.SphereGeometry(0.19, 14, 12),
                    hairGeo: new THREE.SphereGeometry(0.198, 12, 10, 0, Math.PI * 2, 0, Math.PI * 0.58),
                    eyeGeo: new THREE.SphereGeometry(0.022, 6, 6),
                    shadowGeo: new THREE.CircleGeometry(0.32, 14),
                };
                return _personShared;
            }

            function createPersonMesh3D(isTeacher, photoUrl, charVariant) {
                const grp = new THREE.Group();
                const sh = getPersonShared();
                let shirtMat = isTeacher ? sh.teacherShirtMat : sh.studentShirtMat;
                let pantsMat = isTeacher ? sh.teacherPantsMat : sh.studentPantsMat;
                if (charVariant === 'ortu') {
                    shirtMat = new THREE.MeshLambertMaterial({ color: 0x2563eb });
                    pantsMat = sh.teacherPantsMat;
                } else if (charVariant === 'pramuka') {
                    shirtMat = new THREE.MeshLambertMaterial({ color: 0x92400e });
                    pantsMat = new THREE.MeshLambertMaterial({ color: 0x451a03 });
                }

                // Bayangan lembut di lantai
                const footShadow = new THREE.Mesh(sh.shadowGeo, sh.shadowMat);
                footShadow.rotation.x = -Math.PI / 2;
                footShadow.position.y = 0.02;
                grp.add(footShadow);

                // Kaki kiri & kanan berporos di pinggul (y = 0.66)
                const makeLeg = (xOff) => {
                    const pivot = new THREE.Group();
                    pivot.position.set(xOff, 0.66, 0);
                    const legMesh = new THREE.Mesh(sh.legGeo, pantsMat);
                    legMesh.position.y = -0.29;
                    legMesh.castShadow = true;
                    const shoe = new THREE.Mesh(sh.shoeGeo, sh.shoeMat);
                    shoe.position.set(0, -0.60, 0.04);
                    pivot.add(legMesh, shoe);
                    grp.add(pivot);
                    return pivot;
                };
                const leftLeg = makeLeg(-0.105);
                const rightLeg = makeLeg(0.105);

                // Badan, kerah, & dasi/aksen
                const torso = new THREE.Mesh(sh.torsoGeo, shirtMat);
                torso.position.set(0, 0.96, 0);
                torso.scale.set(1.12, 1, 0.72);
                torso.castShadow = true;
                grp.add(torso);

                const collar = new THREE.Mesh(sh.collarGeo, sh.whiteMat);
                collar.position.set(0, 1.25, 0);
                grp.add(collar);

                if (!isTeacher) {
                    const tie = new THREE.Mesh(sh.tieGeo, sh.tieMat);
                    tie.position.set(0, 1.04, 0.145);
                    grp.add(tie);
                }

                // Tangan kiri & kanan berporos di bahu (y = 1.21)
                const makeArm = (xOff) => {
                    const pivot = new THREE.Group();
                    pivot.position.set(xOff, 1.21, 0);
                    const armMesh = new THREE.Mesh(sh.armGeo, shirtMat);
                    armMesh.position.y = -0.22;
                    armMesh.castShadow = true;
                    const hand = new THREE.Mesh(sh.handGeo, sh.skinMat);
                    hand.position.y = -0.45;
                    pivot.add(armMesh, hand);
                    grp.add(pivot);
                    return pivot;
                };
                const leftArm = makeArm(-0.27);
                const rightArm = makeArm(0.27);

                // Leher & Kepala
                const neck = new THREE.Mesh(sh.neckGeo, sh.skinMat);
                neck.position.set(0, 1.31, 0);
                grp.add(neck);

                if (IS_INTERNAL_LIVE && isTeacher && photoUrl) {
                    const headSprite = getCircularAvatarSprite(photoUrl, '#10b981');
                    headSprite.scale.set(0.85, 0.85, 1);
                    headSprite.position.set(0, 1.66, 0);
                    grp.add(headSprite);
                } else {
                    const head = new THREE.Mesh(sh.headGeo, sh.skinMat);
                    head.position.set(0, 1.50, 0);
                    head.castShadow = true;
                    const hair = new THREE.Mesh(sh.hairGeo, sh.hairMat);
                    hair.position.set(0, 1.515, -0.01);
                    const eyeL = new THREE.Mesh(sh.eyeGeo, sh.hairMat);
                    eyeL.position.set(-0.065, 1.51, 0.165);
                    const eyeR = new THREE.Mesh(sh.eyeGeo, sh.hairMat);
                    eyeR.position.set(0.065, 1.51, 0.165);
                    grp.add(head, hair, eyeL, eyeR);
                }

                grp.userData = { leftLeg, rightLeg, leftArm, rightArm };
                return grp;
            }

            function removeOneAgentFromRoom(roomName) {
                const key = String(roomName || '').trim().toUpperCase();
                const idx = walkAgents.findIndex(a => a.roomKey === key);
                if (idx !== -1) {
                    const ag = walkAgents[idx];
                    if (walkAgentsGroup && ag.mesh) walkAgentsGroup.remove(ag.mesh);
                    walkAgents.splice(idx, 1);
                }
            }

            function spawnWalkAgent(fromName, toName, isTeacher, immediate, photoUrl) {
                const start = findRoomCoordsByName(fromName);
                const endBase = findRoomCoordsByName(toName);
                const key = String(toName || '').trim().toUpperCase();
                const existingInRoom = walkAgents.filter(a => a.roomKey === key).length;
                if (existingInRoom >= 5) return;

                const offsetAngle = (existingInRoom * 1.25);
                const end = {
                    x: endBase.x + Math.cos(offsetAngle) * 1.1,
                    y: endBase.y,
                    z: endBase.z + Math.sin(offsetAngle) * 1.1,
                };

                // Rute lewat koridor tengah agar jalan kaki terlihat alami di halaman kampus
                const waypoints = immediate ? [end] : [
                    { x: start.x, y: start.y, z: start.z },
                    { x: (start.x + end.x) * 0.5, y: 0, z: Math.max(-14, Math.min(16, (start.z + end.z) * 0.5)) },
                    end
                ];

                let mesh = null;
                if (webglAvailable && walkAgentsGroup) {
                    mesh = createPersonMesh3D(isTeacher, photoUrl);
                    const initP = immediate ? end : start;
                    mesh.position.set(initP.x, initP.y + 0.15, initP.z);
                    walkAgentsGroup.add(mesh);
                }

                let totalDist = 0;
                for (let i = 1; i < waypoints.length; i++) {
                    totalDist += Math.hypot(waypoints[i].x - waypoints[i - 1].x, waypoints[i].z - waypoints[i - 1].z);
                }
                const walkSpeed = Math.min(0.0022, 0.042 / Math.max(8, totalDist));

                walkAgents.push({
                    roomKey: key,
                    isTeacher: !!isTeacher,
                    photoUrl: photoUrl || null,
                    waypoints: waypoints,
                    walkSpeed: walkSpeed,
                    progress: immediate ? 1 : 0,
                    curX: immediate ? end.x : start.x,
                    curY: immediate ? end.y : start.y,
                    curZ: immediate ? end.z : start.z,
                    stepPhase: Math.random() * Math.PI * 2,
                    mesh: mesh,
                });
            }

            function syncCheckinAgents(rooms, facilities) {
                const allTargets = [];
                (rooms || []).forEach(r => allTargets.push({ name: r.rombel_nama, count: r.checkin_count || 0, guru: r.checkin_guru || 0, photos: r.checkin_photos || [], froms: r.checkin_froms || [] }));
                (facilities || []).forEach(f => allTargets.push({ name: f.label, count: f.checkin_count || 0, guru: f.checkin_guru || 0, photos: f.checkin_photos || [], froms: f.checkin_froms || [] }));

                const removedRooms = [];
                allTargets.forEach(t => {
                    const key = String(t.name || '').trim().toUpperCase();
                    const prev = prevCheckinCounts[key] || 0;
                    if (hasLoadedCheckinsOnce && t.count < prev) {
                        for (let i = 0; i < (prev - t.count); i++) removedRooms.push(t.name);
                        const desiredVisible = Math.min(5, t.count);
                        while (walkAgents.filter(a => a.roomKey === key).length > desiredVisible) {
                            removeOneAgentFromRoom(t.name);
                        }
                    }
                });

                allTargets.forEach(t => {
                    const key = String(t.name || '').trim().toUpperCase();
                    const prev = prevCheckinCounts[key] || 0;
                    const desiredVisible = Math.min(5, t.count);
                    const curVisible = walkAgents.filter(a => a.roomKey === key).length;

                    if (!hasLoadedCheckinsOnce) {
                        for (let i = 0; i < desiredVisible; i++) {
                            spawnWalkAgent(t.name, t.name, i < t.guru, true, t.photos[i] || null);
                        }
                    } else if (t.count > prev && curVisible < desiredVisible) {
                        const addCnt = Math.min(desiredVisible - curVisible, t.count - prev);
                        for (let i = 0; i < addCnt; i++) {
                            const startRoom = t.froms[i] || (removedRooms.length > 0 ? removedRooms.shift() : 'GERBANG_DEPAN');
                            spawnWalkAgent(startRoom, t.name, i < t.guru, false, t.photos[i] || null);
                        }
                    }
                    prevCheckinCounts[key] = t.count;
                });
                hasLoadedCheckinsOnce = true;
            }

            function updateWalkAgents3D() {
                walkAgents.forEach(ag => {
                    if (ag.progress < 1 && ag.waypoints.length >= 2) {
                        ag.progress = Math.min(1, ag.progress + (ag.walkSpeed || 0.0014));
                        const segs = ag.waypoints.length - 1;
                        const scaled = ag.progress * segs;
                        const segIdx = Math.min(segs - 1, Math.floor(scaled));
                        const localT = scaled - segIdx;
                        const p0 = ag.waypoints[segIdx];
                        const p1 = ag.waypoints[segIdx + 1];
                        const nx = p0.x + (p1.x - p0.x) * localT;
                        const ny = p0.y + (p1.y - p0.y) * localT;
                        const nz = p0.z + (p1.z - p0.z) * localT;
                        const dx = nx - ag.curX, dz = nz - ag.curZ;
                        ag.curX = nx; ag.curY = ny; ag.curZ = nz;
                        ag.stepPhase += 0.14;

                        if (ag.mesh) {
                            ag.mesh.position.set(nx, ny + 0.15 + Math.abs(Math.sin(ag.stepPhase)) * 0.08, nz);
                            if (Math.hypot(dx, dz) > 0.001) {
                                ag.mesh.rotation.y = Math.atan2(dx, dz);
                            }
                            if (ag.mesh.userData.leftLeg && ag.mesh.userData.rightLeg) {
                                ag.mesh.userData.leftLeg.rotation.x = Math.sin(ag.stepPhase) * 0.55;
                                ag.mesh.userData.rightLeg.rotation.x = -Math.sin(ag.stepPhase) * 0.55;
                            }
                            if (ag.mesh.userData.leftArm && ag.mesh.userData.rightArm) {
                                ag.mesh.userData.leftArm.rotation.x = -Math.sin(ag.stepPhase) * 0.48;
                                ag.mesh.userData.rightArm.rotation.x = Math.sin(ag.stepPhase) * 0.48;
                            }
                        }
                    } else if (ag.mesh) {
                        ag.stepPhase += 0.035;
                        ag.mesh.position.set(ag.curX, ag.curY + 0.15 + Math.sin(ag.stepPhase) * 0.025, ag.curZ);
                        if (ag.mesh.userData.leftLeg && ag.mesh.userData.rightLeg) {
                            ag.mesh.userData.leftLeg.rotation.x = 0;
                            ag.mesh.userData.rightLeg.rotation.x = 0;
                        }
                        if (ag.mesh.userData.leftArm && ag.mesh.userData.rightArm) {
                            ag.mesh.userData.leftArm.rotation.x = Math.sin(ag.stepPhase) * 0.04;
                            ag.mesh.userData.rightArm.rotation.x = -Math.sin(ag.stepPhase) * 0.04;
                        }
                    }
                });
            }

            function drawWalkAgents2D() {
                if (!ctx2d || walkAgents.length === 0) return;
                walkAgents.forEach(ag => {
                    if (ag.progress < 1 && ag.waypoints.length >= 2) {
                        ag.progress = Math.min(1, ag.progress + (ag.walkSpeed || 0.0014));
                        const segs = ag.waypoints.length - 1;
                        const scaled = ag.progress * segs;
                        const segIdx = Math.min(segs - 1, Math.floor(scaled));
                        const localT = scaled - segIdx;
                        const p0 = ag.waypoints[segIdx];
                        const p1 = ag.waypoints[segIdx + 1];
                        ag.curX = p0.x + (p1.x - p0.x) * localT;
                        ag.curY = p0.y + (p1.y - p0.y) * localT;
                        ag.curZ = p0.z + (p1.z - p0.z) * localT;
                        ag.stepPhase += 0.14;
                    }
                    const bob = ag.progress < 1 ? Math.abs(Math.sin(ag.stepPhase)) * 3 : 0;
                    const pt = isoProject(ag.curX, ag.curY + 0.6, ag.curZ);
                    const sc = Math.max(0.75, cam2d.zoom);
                    ctx2d.save();
                    ctx2d.fillStyle = ag.isTeacher ? '#10b981' : '#0ea5e9';
                    ctx2d.beginPath();
                    ctx2d.arc(pt.x, pt.y - 5 * sc - bob, 3.6 * sc, 0, Math.PI * 2);
                    ctx2d.fill();
                    ctx2d.fillStyle = '#fde68a';
                    ctx2d.beginPath();
                    ctx2d.arc(pt.x, pt.y - 10 * sc - bob, 2.7 * sc, 0, Math.PI * 2);
                    ctx2d.fill();
                    ctx2d.restore();
                });
            }

            function updateTrafficVehicles3D() {
                if (!trafficVehicles.length) return;
                for (let i = 0; i < trafficVehicles.length; i++) {
                    const v = trafficVehicles[i];
                    v.pos += v.dir * v.spd;
                    if (v.pos > v.maxB) v.pos = v.minB;
                    if (v.pos < v.minB) v.pos = v.maxB;
                    v.phase += v.spd * 2.2;

                    if (v.mesh) {
                        const bob = (v.type === 'delman')
                            ? Math.abs(Math.sin(v.phase * 1.4)) * 0.04
                            : (v.type === 'sepeda' || v.type === 'beca' ? Math.abs(Math.sin(v.phase)) * 0.02 : 0);
                        if (v.axis === 'z') {
                            v.mesh.position.set(v.lane, 0.04 + bob, v.pos);
                        } else {
                            v.mesh.position.set(v.pos, 0.03 + bob, v.lane);
                        }
                        if (v.mesh.userData && v.mesh.userData.wheels) {
                            const ws = v.mesh.userData.wheels;
                            for (let wi = 0; wi < ws.length; wi++) {
                                ws[wi].rotation.x += v.spd * 1.6;
                            }
                        }
                        if (v.mesh.userData && v.mesh.userData.horseLegs) {
                            const hl = v.mesh.userData.horseLegs;
                            const sw = Math.sin(v.phase * 1.8) * 0.45;
                            if (hl[0]) hl[0].rotation.x = sw;
                            if (hl[1]) hl[1].rotation.x = -sw;
                            if (hl[2]) hl[2].rotation.x = -sw;
                            if (hl[3]) hl[3].rotation.x = sw;
                        }
                    }
                }
            }

            function drawTrafficVehicles2D() {
                if (!ctx2d) return;
                if (trafficVehicles.length === 0) {
                    const seed = [
                        { axis: 'z', type: 'mobil',  colHex: '#e2e8f0', lane: -52.8, pos: -35, minB: -48, maxB: 48, dir: 1,  spd: 0.14 },
                        { axis: 'z', type: 'motor',  colHex: '#dc2626', lane: -52.2, pos: -12, minB: -48, maxB: 48, dir: 1,  spd: 0.17 },
                        { axis: 'z', type: 'delman', colHex: '#b91c1c', lane: -53.0, pos: 8,   minB: -48, maxB: 48, dir: 1,  spd: 0.065 },
                        { axis: 'z', type: 'beca',   colHex: '#2563eb', lane: -52.0, pos: 26,  minB: -48, maxB: 48, dir: 1,  spd: 0.06 },
                        { axis: 'z', type: 'angkot', colHex: '#0ea5e9', lane: -48.2, pos: 36,  minB: -48, maxB: 48, dir: -1, spd: 0.12 },
                        { axis: 'z', type: 'sepeda', colHex: '#16a34a', lane: -47.5, pos: 10,  minB: -48, maxB: 48, dir: -1, spd: 0.055 },
                        { axis: 'z', type: 'mobil',  colHex: '#334155', lane: -48.3, pos: -18, minB: -48, maxB: 48, dir: -1, spd: 0.14 }
                    ];
                    seed.forEach((s, idx) => trafficVehicles.push(Object.assign({ phase: idx, mesh: null }, s)));
                }
                const sc = Math.max(0.7, cam2d.zoom);
                trafficVehicles.forEach(v => {
                    v.pos += v.dir * v.spd;
                    if (v.pos > v.maxB) v.pos = v.minB;
                    if (v.pos < v.minB) v.pos = v.maxB;
                    const wx = v.axis === 'z' ? v.lane : v.pos;
                    const wz = v.axis === 'z' ? v.pos : v.lane;
                    const pt = isoProject(wx, 0.5, wz);
                    ctx2d.save();
                    ctx2d.fillStyle = v.colHex || '#3b82f6';
                    const rw = (v.type === 'mobil' || v.type === 'angkot' || v.type === 'truk') ? 10 * sc : 6 * sc;
                    const rh = (v.type === 'mobil' || v.type === 'angkot' || v.type === 'truk') ? 6 * sc : 4 * sc;
                    ctx2d.fillRect(pt.x - rw / 2, pt.y - rh / 2, rw, rh);
                    ctx2d.restore();
                });
            }

            function updateWeather3D() {
                if (!rainSystem || !rainSystem.visible || !rainGeo) return;
                const pos = rainGeo.attributes.position.array;
                const speed = activeWeather === 'petir' ? 0.95 : 0.72;
                for (let i = 0; i < pos.length; i += 6) {
                    pos[i] -= 0.12;
                    pos[i + 1] -= speed;
                    pos[i + 2] -= 0.06;
                    pos[i + 3] = pos[i] - 0.25;
                    pos[i + 4] = pos[i + 1] - 1.35;
                    pos[i + 5] = pos[i + 2] - 0.15;
                    if (pos[i + 1] < 0) {
                        const rx = (Math.random() - 0.5) * 95 - 5;
                        const rz = (Math.random() - 0.5) * 85;
                        pos[i] = rx;
                        pos[i + 1] = 42;
                        pos[i + 2] = rz;
                        pos[i + 3] = rx - 0.25;
                        pos[i + 4] = 40.65;
                        pos[i + 5] = rz - 0.15;
                    }
                }
                rainGeo.attributes.position.needsUpdate = true;

                if (activeWeather === 'petir' && envAmbientLight) {
                    lightningTimer++;
                    if (lightningTimer > 220 && Math.random() < 0.025) {
                        lightningFlash = 1.0;
                        lightningTimer = 0;
                    }
                    if (lightningFlash > 0.01) {
                        envAmbientLight.intensity = 0.5 + lightningFlash * 1.4;
                        lightningFlash *= 0.84;
                    }
                }
            }

            function drawWeather2D() {
                if (!ctx2d || (activeWeather !== 'hujan' && activeWeather !== 'petir')) return;
                const w = canvas.width, h = canvas.height;
                if (rainDrops2d.length === 0) {
                    for (let i = 0; i < 160; i++) {
                        rainDrops2d.push({ x: Math.random() * w, y: Math.random() * h, l: 10 + Math.random() * 14, s: 9 + Math.random() * 6 });
                    }
                }
                ctx2d.save();
                ctx2d.strokeStyle = 'rgba(186, 230, 253, 0.55)';
                ctx2d.lineWidth = 1.2;
                ctx2d.beginPath();
                rainDrops2d.forEach(d => {
                    ctx2d.moveTo(d.x, d.y);
                    ctx2d.lineTo(d.x - 4, d.y + d.l);
                    d.x -= 2.5;
                    d.y += d.s;
                    if (d.y > h) { d.y = -15; d.x = Math.random() * w; }
                    if (d.x < 0) d.x = w;
                });
                ctx2d.stroke();
                ctx2d.restore();
            }

            function updateWeatherUI() {
                const map = {
                    cerah:   { icon: '☀️', text: 'Cerah' },
                    berawan: { icon: '⛅', text: 'Berawan' },
                    hujan:   { icon: '🌧️', text: 'Hujan' },
                    petir:   { icon: '⛈️', text: 'Hujan Petir' },
                };
                const info = map[activeWeather] || map.cerah;
                const hudW = document.getElementById('hudWeather');
                if (hudW) {
                    hudW.textContent = info.icon + ' ' + info.text + (weatherTemp !== null && weatherMode === 'auto' ? ' ' + weatherTemp + '°C' : '');
                }
                const btnW = document.getElementById('btnWeather');
                if (btnW) {
                    const modeLbl = weatherMode === 'auto' ? 'Auto (' + info.text + ')' : info.text;
                    btnW.innerHTML = '<span>' + info.icon + '</span> ' + modeLbl;
                    btnW.classList.toggle('active', activeWeather === 'hujan' || activeWeather === 'petir');
                }
                const curM = isLiveMode ? (new Date().getHours() * 60 + new Date().getMinutes()) : parseInt(document.getElementById('timeSlider').value || 540, 10);
                updateEnvironmentByTime(curM);
            }

            window.cycleWeather = function () {
                const order = ['auto', 'cerah', 'berawan', 'hujan', 'petir'];
                const next = order[(order.indexOf(weatherMode) + 1) % order.length];
                weatherMode = next;
                if (next === 'auto') {
                    fetchAutoWeather();
                } else {
                    activeWeather = next;
                    updateWeatherUI();
                }
            };

            function fetchAutoWeather() {
                fetch(WEATHER_API_URL)
                    .then(r => r.json())
                    .then(res => {
                        if (weatherMode === 'auto' && res.status === 'ok') {
                            activeWeather = res.weather || 'cerah';
                            weatherTemp = res.temp !== undefined ? res.temp : null;
                            updateWeatherUI();
                        }
                    })
                    .catch(() => {
                        if (weatherMode === 'auto') {
                            activeWeather = 'cerah';
                            updateWeatherUI();
                        }
                    });
            }

            // Live Clock + Real-Time Environment (update lingkungan hanya saat menit berubah)
            let _lastEnvMins = -1;
            setInterval(() => {
                if (isLiveMode) {
                    const now = new Date();
                    document.getElementById('hudJam').textContent = now.toTimeString().slice(0, 8);
                    const curMins = now.getHours() * 60 + now.getMinutes();
                    if (curMins !== _lastEnvMins) {
                        _lastEnvMins = curMins;
                        document.getElementById('replayTimeDisplay').textContent = now.toTimeString().slice(0, 5);
                        if (document.getElementById('timeSlider')) {
                            document.getElementById('timeSlider').value = Math.floor(curMins / 5) * 5;
                        }
                        updateEnvironmentByTime(curMins);
                    }
                }
            }, 1000);

            // Auto-refresh polling setiap 30 detik (berhenti otomatis jika tab tidak aktif)
            setInterval(() => {
                if (isLiveMode && !document.hidden) loadLiveState();
            }, 30000);

            // Controls
            document.getElementById('btnResetCam').onclick = () => {
                isAutoTour = false;
                document.getElementById('btnAutoTour').classList.remove('active');
                if (webglAvailable) {
                    flyTarget = { lookAt: new THREE.Vector3(-24, 3, -10), camPos: new THREE.Vector3(-44, 15, -52) };
                } else {
                    cam2d.targetX = 0; cam2d.targetY = 30; cam2d.targetZoom = 1.25; cam2d.targetAngle = Math.PI * 0.85;
                }
            };
            document.getElementById('btnZoomIn').onclick = () => {
                if (webglAvailable) {
                    const offset = camera.position.clone().sub(controls.target).multiplyScalar(0.8);
                    flyTarget = { lookAt: controls.target.clone(), camPos: controls.target.clone().add(offset) };
                } else {
                    cam2d.targetZoom = Math.min(4.5, cam2d.targetZoom * 1.25);
                }
            };
            document.getElementById('btnZoomOut').onclick = () => {
                if (webglAvailable) {
                    const offset = camera.position.clone().sub(controls.target).multiplyScalar(1.25);
                    flyTarget = { lookAt: controls.target.clone(), camPos: controls.target.clone().add(offset) };
                } else {
                    cam2d.targetZoom = Math.max(0.45, cam2d.targetZoom * 0.8);
                }
            };
            document.getElementById('btnRotateLeft').onclick = () => {
                isAutoTour = false;
                document.getElementById('btnAutoTour').classList.remove('active');
                if (webglAvailable) {
                    const offset = camera.position.clone().sub(controls.target);
                    offset.applyAxisAngle(new THREE.Vector3(0, 1, 0), Math.PI / 4);
                    flyTarget = { lookAt: controls.target.clone(), camPos: controls.target.clone().add(offset) };
                } else {
                    cam2d.targetAngle -= Math.PI / 4;
                }
            };
            document.getElementById('btnRotateRight').onclick = () => {
                isAutoTour = false;
                document.getElementById('btnAutoTour').classList.remove('active');
                if (webglAvailable) {
                    const offset = camera.position.clone().sub(controls.target);
                    offset.applyAxisAngle(new THREE.Vector3(0, 1, 0), -Math.PI / 4);
                    flyTarget = { lookAt: controls.target.clone(), camPos: controls.target.clone().add(offset) };
                } else {
                    cam2d.targetAngle += Math.PI / 4;
                }
            };
            document.getElementById('btnFrontGate').onclick = () => {
                isAutoTour = false;
                document.getElementById('btnAutoTour').classList.remove('active');
                if (webglAvailable) {
                    flyTarget = {
                        lookAt: new THREE.Vector3(-24, 3, -10),
                        camPos: new THREE.Vector3(-44, 15, -52)
                    };
                } else {
                    cam2d.targetAngle = Math.PI * 0.85;
                    cam2d.targetZoom = 1.25;
                    cam2d.targetX = 0;
                    cam2d.targetY = 30;
                }
            };
            document.getElementById('btnToggleRoof').onclick = function () {
                isRoofOpen = !isRoofOpen;
                if (roofGroup) roofGroup.visible = !isRoofOpen;
                this.classList.toggle('active', isRoofOpen);
            };
            document.getElementById('btnAutoTour').onclick = function () {
                if (typeof stopSchoolTour === 'function') stopSchoolTour();
                isAutoTour = !isAutoTour;
                this.classList.toggle('active', isAutoTour);
            };

            // ==========================================================
            // SCHOOL TOUR TERPANDU SMAN 4 TASIKMALAYA
            // ==========================================================
            const SCHOOL_TOUR_STOPS = [
                {
                    title: 'Gerbang Utama & Ruang Server',
                    desc: 'Akses masuk utama SMAN 4 Tasikmalaya di Jl. Riung Asih. Di Lantai 2 tepat di atas gerbang terdapat Ruang Server & Pusat Kontrol AI SASTI.',
                    look: [-35, 3, -28], cam: [-46, 14, -46], roofOpen: false
                },
                {
                    title: 'Gerbang Depan & Tugu PATAS',
                    desc: 'Gerbang sisi barat bersebelahan dengan Mesjid serta Tugu PATAS sebagai ikon kebanggaan dan prestasi warga sekolah.',
                    look: [-40, 2, 5], cam: [-56, 12, 16], roofOpen: false
                },
                {
                    title: 'Gedung Utara & Laboratorium',
                    desc: 'Gedung pembelajaran utama 2 lantai yang menaungi kelas X dan XI serta Lab. Komputer, Lab. Kimia, Lab. Biologi, R. Tata Usaha, dan BP/BK.',
                    look: [-10, 4, -23], cam: [-16, 20, -48], roofOpen: true
                },
                {
                    title: 'Gedung Barat & Unit Kesehatan (UKS)',
                    desc: 'Sayap barat berisi ruang kelas XI & XII yang menghadap langsung ke halaman tengah serta layanan Unit Kesehatan Sekolah (UKS).',
                    look: [-22, 3, 2], cam: [-36, 14, 14], roofOpen: true
                },
                {
                    title: 'Pusat Pimpinan, Ruang Guru & Multimedia',
                    desc: 'Area sentral sekolah yang mencakup Ruang Kepala Sekolah, Ruang Wakasek, Ruang Rapat, Ruang Guru, dan Lab. Multimedia di Lantai 2.',
                    look: [-7, 2.5, -2], cam: [-20, 14, 10], roofOpen: true
                },
                {
                    title: 'Lapang Basket & Area Olahraga',
                    desc: 'Lapangan olahraga serbaguna bernuansa biru-kuning tempat pelaksanaan upacara, olahraga, dan berbagai kegiatan ekstrakurikuler.',
                    look: [-22, 1, 22], cam: [-10, 15, 42], roofOpen: false
                },
                {
                    title: 'Mesjid Sekolah',
                    desc: 'Mesjid 2 lantai berkubah hijau-emas sebagai pusat pembinaan keagamaan, shalat berjamaah, dan karakter religius siswa.',
                    look: [-37, 4, 22], cam: [-22, 15, 38], roofOpen: false
                },
                {
                    title: 'Gedung Selatan & Perpustakaan',
                    desc: 'Sayap selatan berisi Perpustakaan, Lab. Fisika, Ruang OSIS, serta ruang belajar kelas X dan XII.',
                    look: [2, 3, 23], cam: [18, 16, 42], roofOpen: true
                }
            ];
            activeTourStops = SCHOOL_TOUR_STOPS;

            const TOUR_MISSIONS = {
                all: SCHOOL_TOUR_STOPS,
                ppdb: [
                    SCHOOL_TOUR_STOPS[0],
                    { title: 'Ruang Tata Usaha (TU)', desc: 'Pusat layanan administrasi siswa baru, PPDB, dan persuratan sekolah.', look: [-28, 2, -28], cam: [-36, 12, -40], roofOpen: true },
                    { title: 'Ruang Kepala Sekolah', desc: 'Ruang pimpinan sekolah di poros tengah lantai 1.', look: [-7, 2, -7], cam: [-18, 12, 4], roofOpen: true },
                    { title: 'Ruang BP / BK', desc: 'Layanan bimbingan konseling dan konsultasi siswa di lantai 2.', look: [-28, 5, -28], cam: [-36, 14, -40], roofOpen: true },
                ],
                lab: [
                    { title: 'Lab. Komputer', desc: 'Laboratorium komputer untuk praktik informatika dan asesmen digital.', look: [-17.5, 5, -19], cam: [-22, 14, -34], roofOpen: true },
                    { title: 'Lab. Kimia & Biologi', desc: 'Fasilitas praktikum IPA terpadu di Gedung Utara lantai 2.', look: [10, 5, -19], cam: [18, 14, -34], roofOpen: true },
                    { title: 'Lab. Multimedia', desc: 'Studio kreatif & pembelajaran berbasis multimedia di lantai 2.', look: [-7, 5, -7], cam: [-18, 14, 6], roofOpen: true },
                    { title: 'Lab. Fisika & Perpustakaan', desc: 'Gedung selatan lantai 1 & 2 untuk praktikum fisika dan literasi siswa.', look: [-9, 4, 23], cam: [-20, 14, 36], roofOpen: true },
                ],
                ekskul: [
                    SCHOOL_TOUR_STOPS[1],
                    SCHOOL_TOUR_STOPS[5],
                    { title: 'Ruang OSIS', desc: 'Pusat kegiatan organisasi dan kreativitas siswa di lantai 2.', look: [-7, 5, 12], cam: [-18, 14, 24], roofOpen: true },
                    SCHOOL_TOUR_STOPS[6],
                ],
                free: [
                    { title: 'Mode Jelajah Bebas', desc: 'Gunakan tombol W A S D / Panah untuk berjalan bebas mengelilingi sekolah, atau pilih ruangan tujuan di dropdown.', look: [-35, 2, -22], cam: [-46, 14, -38], roofOpen: false }
                ]
            };

            window.openTourSetupModal = function() {
                bootstrap.Modal.getOrCreateInstance(document.getElementById('modalTourSetup')).show();
            };

            window.launchSchoolTourWithConfig = function() {
                const ch = document.querySelector('input[name="tourChar"]:checked');
                selectedTourChar = ch ? ch.value : 'siswa';
                selectedTourMission = document.getElementById('tourMissionSelect').value || 'all';
                activeTourStops = TOUR_MISSIONS[selectedTourMission] || SCHOOL_TOUR_STOPS;
                bootstrap.Modal.getOrCreateInstance(document.getElementById('modalTourSetup')).hide();
                removeTourGuide();
                startSchoolTour();
            };

            window.tourMoveHold = function(dx, dz) { tourHoldVec = { x: dx, z: dz }; };
            window.tourMoveRelease = function() { tourHoldVec = { x: 0, z: 0 }; };

            document.addEventListener('keydown', (e) => {
                if (!schoolTourActive) return;
                const tag = (e.target && e.target.tagName) ? e.target.tagName.toLowerCase() : '';
                if (tag === 'input' || tag === 'textarea') return;
                if (tag === 'select' && e.key.startsWith('Arrow')) {
                    e.target.blur();
                }
                const k = e.key.toLowerCase();
                if (k === '1' && !e.repeat) { tourSetFloor(1); return; }
                if (k === '2' && !e.repeat) { tourSetFloor(2); return; }
                if (k === 'e' && !e.repeat && nearestProximityRoom) {
                    e.preventDefault();
                    triggerVirtualProximityCheck();
                    return;
                }
                if (k === 'shift' || e.shiftKey) tourKeys.shift = true;
                let handled = false;
                if (k === 'w' || e.key === 'ArrowUp') { tourKeys.w = true; handled = true; }
                if (k === 's' || e.key === 'ArrowDown') { tourKeys.s = true; handled = true; }
                if (k === 'a' || e.key === 'ArrowLeft') { tourKeys.a = true; handled = true; }
                if (k === 'd' || e.key === 'ArrowRight') { tourKeys.d = true; handled = true; }
                if (handled) {
                    if (e.key.startsWith('Arrow')) e.preventDefault();
                    if (schoolTourAuto) {
                        schoolTourAuto = false;
                        const btnPP = document.getElementById('btnTourPlayPause');
                        if (btnPP) btnPP.innerHTML = '<i class="bi bi-play-fill me-1"></i> Lanjut';
                        scheduleTourAdvance();
                    }
                }
            });
            document.addEventListener('keyup', (e) => {
                const k = e.key.toLowerCase();
                if (k === 'shift' || !e.shiftKey) tourKeys.shift = false;
                if (k === 'w' || e.key === 'ArrowUp') tourKeys.w = false;
                if (k === 's' || e.key === 'ArrowDown') tourKeys.s = false;
                if (k === 'a' || e.key === 'ArrowLeft') tourKeys.a = false;
                if (k === 'd' || e.key === 'ArrowRight') tourKeys.d = false;
            });
            window.addEventListener('blur', () => {
                tourKeys.w = tourKeys.a = tourKeys.s = tourKeys.d = tourKeys.shift = false;
                tourHoldVec = { x: 0, z: 0 };
            });

            function syncTourFloorButtons(fl) {
                const b1 = document.getElementById('btnCharFloor1');
                const b2 = document.getElementById('btnCharFloor2');
                if (b1) {
                    b1.classList.toggle('btn-primary', fl === 1);
                    b1.classList.toggle('btn-outline-secondary', fl !== 1);
                }
                if (b2) {
                    b2.classList.toggle('btn-primary', fl === 2);
                    b2.classList.toggle('btn-outline-secondary', fl !== 2);
                }
            }

            window.tourSetFloor = function(floor) {
                const fl = floor === 2 ? 2 : 1;
                tourTargetY = (fl - 1) * 3.8;
                syncTourFloorButtons(fl);
                if (fl === 2 && !isRoofOpen) {
                    isRoofOpen = true;
                    if (roofGroup) roofGroup.visible = false;
                    document.getElementById('btnToggleRoof')?.classList.add('active');
                }
                const ag = walkAgents.find(a => a.roomKey === '__TOUR_GUIDE__');
                if (ag) {
                    ag.waypoints = ag.waypoints.map(w => ({ x: w.x, y: tourTargetY, z: w.z }));
                }
                lastProximitySig = '';
                showVirtualCheckToast('🪜 Karakter pindah ke Lantai ' + fl);
            };

            function updateTourFreeMove() {
                if (!schoolTourActive) { isManualTourMoving = false; return; }
                const ag = walkAgents.find(a => a.roomKey === '__TOUR_GUIDE__');
                if (ag && ag.progress >= 1 && Math.abs(tourTargetY - ag.curY) > 0.02) {
                    const dyStep = (tourTargetY - ag.curY) * 0.16;
                    ag.curY += dyStep;
                    if (ag.mesh) ag.mesh.position.y = ag.curY + 0.15;
                    if (tourFollowCam && webglAvailable && controls && camera) {
                        controls.target.y += dyStep;
                        camera.position.y += dyStep;
                    }
                }
                const strafe = (tourKeys.d ? 1 : 0) - (tourKeys.a ? 1 : 0) + tourHoldVec.x;
                const fwdInput = (tourKeys.w ? 1 : 0) - (tourKeys.s ? 1 : 0) - tourHoldVec.z;
                if (strafe === 0 && fwdInput === 0) {
                    isManualTourMoving = false;
                    return;
                }
                if (!ag) { isManualTourMoving = false; return; }

                isManualTourMoving = true;
                flyTarget = null;

                let moveX = strafe;
                let moveZ = -fwdInput;
                if (webglAvailable && camera) {
                    const fwd = new THREE.Vector3();
                    camera.getWorldDirection(fwd);
                    fwd.y = 0;
                    if (fwd.lengthSq() > 0.0001) fwd.normalize();
                    else fwd.set(0, 0, -1);
                    const right = new THREE.Vector3(-fwd.z, 0, fwd.x);
                    moveX = fwd.x * fwdInput + right.x * strafe;
                    moveZ = fwd.z * fwdInput + right.z * strafe;
                } else if (ctx2d) {
                    const ang = cam2d.angle;
                    const fx = -Math.sin(ang), fz = -Math.cos(ang);
                    const rx = Math.cos(ang), rz = -Math.sin(ang);
                    moveX = fx * fwdInput + rx * strafe;
                    moveZ = fz * fwdInput + rz * strafe;
                }

                const len = Math.hypot(moveX, moveZ) || 1;
                const spd = tourKeys.shift ? 0.42 : 0.25;
                const stepX = (moveX / len) * spd;
                const stepZ = (moveZ / len) * spd;

                ag.progress = 1;
                const oldX = ag.curX, oldZ = ag.curZ;
                ag.curX = Math.max(-42, Math.min(22, ag.curX + stepX));
                ag.curZ = Math.max(-31, Math.min(31, ag.curZ + stepZ));
                const dx = ag.curX - oldX, dz = ag.curZ - oldZ;

                ag.stepPhase += tourKeys.shift ? 0.32 : 0.22;
                if (ag.mesh) {
                    ag.mesh.position.set(ag.curX, ag.curY + 0.15 + Math.abs(Math.sin(ag.stepPhase)) * 0.07, ag.curZ);
                    const targetYaw = Math.atan2(moveX, moveZ);
                    let diff = targetYaw - ag.mesh.rotation.y;
                    while (diff > Math.PI) diff -= Math.PI * 2;
                    while (diff < -Math.PI) diff += Math.PI * 2;
                    ag.mesh.rotation.y += diff * 0.25;
                    if (ag.mesh.userData.leftLeg && ag.mesh.userData.rightLeg) {
                        ag.mesh.userData.leftLeg.rotation.x = Math.sin(ag.stepPhase) * 0.6;
                        ag.mesh.userData.rightLeg.rotation.x = -Math.sin(ag.stepPhase) * 0.6;
                    }
                    if (ag.mesh.userData.leftArm && ag.mesh.userData.rightArm) {
                        ag.mesh.userData.leftArm.rotation.x = -Math.sin(ag.stepPhase) * 0.52;
                        ag.mesh.userData.rightArm.rotation.x = Math.sin(ag.stepPhase) * 0.52;
                    }
                }
                if (tourFollowCam && webglAvailable && controls && camera) {
                    controls.target.x += dx;
                    controls.target.z += dz;
                    controls.target.y += (ag.curY + 1.5 - controls.target.y) * 0.12;
                    camera.position.x += dx;
                    camera.position.z += dz;
                } else if (tourFollowCam && ctx2d) {
                    const p = isoProject(ag.curX, ag.curY + 1.2, ag.curZ);
                    cam2d.targetX += ((container.clientWidth / 2 - p.x) * 0.2) / cam2d.zoom;
                    cam2d.targetY += ((container.clientHeight / 2 - p.y) * 0.2) / cam2d.zoom;
                }
            }

            function updateTourFollowCamera() {
                if (!schoolTourActive || !tourFollowCam || isManualTourMoving) return;
                const ag = walkAgents.find(a => a.roomKey === '__TOUR_GUIDE__');
                if (!ag) return;
                if (ag.progress >= 1) return;

                if (webglAvailable && controls) {
                    flyTarget = null;
                    const yaw = ag.mesh ? ag.mesh.rotation.y : 0;
                    const targetVec = new THREE.Vector3(ag.curX, ag.curY + 1.6, ag.curZ);
                    controls.target.lerp(targetVec, 0.12);
                    const desiredCam = new THREE.Vector3(
                        ag.curX - Math.sin(yaw) * 11,
                        ag.curY + 8.5,
                        ag.curZ - Math.cos(yaw) * 11
                    );
                    camera.position.lerp(desiredCam, 0.06);
                } else if (ctx2d) {
                    const p = isoProject(ag.curX, ag.curY + 1.2, ag.curZ);
                    cam2d.targetX += ((container.clientWidth / 2 - p.x) * 0.12) / cam2d.zoom;
                    cam2d.targetY += ((container.clientHeight / 2 - p.y) * 0.12) / cam2d.zoom;
                }
            }

            window.toggleSchoolTourFollow = function() {
                tourFollowCam = !tourFollowCam;
                const btn = document.getElementById('btnTourFollow');
                if (btn) {
                    btn.classList.toggle('btn-primary', tourFollowCam);
                    btn.classList.toggle('btn-light', !tourFollowCam);
                    btn.title = tourFollowCam ? 'Kamera Ikuti Karakter (Aktif)' : 'Kamera Ikuti Karakter (Nonaktif)';
                }
            };

            function showVirtualCheckToast(msg) {
                const toast = document.getElementById('virtualCheckToast');
                if (!toast) return;
                toast.textContent = msg;
                toast.style.display = 'block';
                if (virtualToastTimer) clearTimeout(virtualToastTimer);
                virtualToastTimer = setTimeout(() => {
                    toast.style.display = 'none';
                }, 3200);
            }

            function isCheckedInRoom(roomName) {
                if (!roomName) return false;
                const target = String(roomName).toLowerCase();
                if (LOGGED_USER.loggedIn) {
                    return !!(myActiveCheckin && String(myActiveCheckin.ruangan_nama || '').toLowerCase() === target);
                }
                return !!(virtualGuestRoom && String(virtualGuestRoom).toLowerCase() === target);
            }

            function updateTourProximity() {
                const bar = document.getElementById('tourProximityBar');
                if (!schoolTourActive || !bar) {
                    nearestProximityRoom = null;
                    if (bar && bar.style.display !== 'none') bar.style.display = 'none';
                    lastProximitySig = '';
                    return;
                }
                const ag = walkAgents.find(a => a.roomKey === '__TOUR_GUIDE__');
                if (!ag) {
                    nearestProximityRoom = null;
                    if (bar.style.display !== 'none') bar.style.display = 'none';
                    lastProximitySig = '';
                    return;
                }

                const charFloor = ag.curY >= 1.9 ? 2 : 1;
                let best = null;
                let bestScore = 7.5;
                (currentRooms || []).forEach(r => {
                    const fl = parseInt(r.lantai || 1, 10);
                    const score = Math.hypot(ag.curX - r.x, ag.curZ - r.z) + (fl === charFloor ? 0 : 9.0);
                    if (score < bestScore) {
                        bestScore = score;
                        best = { nama: r.rombel_nama, rombel_id: r.rombel_id || 0, lantai: fl, x: r.x, z: r.z, kind: 'Kelas' };
                    }
                });
                (currentFacilities || []).forEach(f => {
                    const fl = parseInt(f.lantai || 1, 10);
                    const score = Math.hypot(ag.curX - f.x, ag.curZ - f.z) + (fl === charFloor ? 0 : 9.0);
                    if (score < bestScore) {
                        bestScore = score;
                        best = { nama: f.label, rombel_id: 0, lantai: fl, x: f.x, z: f.z, kind: 'Fasilitas' };
                    }
                });

                nearestProximityRoom = best;
                if (!best) {
                    if (bar.style.display !== 'none') bar.style.display = 'none';
                    lastProximitySig = '';
                    return;
                }

                const checkedHere = isCheckedInRoom(best.nama);
                const sig = best.nama + '|' + best.lantai + '|' + (checkedHere ? '1' : '0') + '|' + (LOGGED_USER.loggedIn ? 'u' : 'g');
                if (sig === lastProximitySig) return;
                lastProximitySig = sig;

                document.getElementById('proxRoomFloor').textContent = 'LT. ' + best.lantai;
                document.getElementById('proxRoomName').textContent = best.nama;
                const statusEl = document.getElementById('proxRoomStatus');
                const btnEl = document.getElementById('btnProximityAction');

                if (checkedHere) {
                    statusEl.innerHTML = 'Status: <b class="text-success">Sedang Check-in</b> &bull; Tekan <b>[E]</b>';
                    btnEl.className = 'btn btn-sm btn-danger rounded-pill px-3 fw-semibold';
                    btnEl.innerHTML = '<i class="bi bi-box-arrow-left me-1"></i> Check-out';
                } else {
                    statusEl.innerHTML = (LOGGED_USER.loggedIn ? 'Check-in Live Virtual' : 'Kunjungan Virtual Tamu') + ' &bull; Tekan <b>[E]</b>';
                    btnEl.className = 'btn btn-sm btn-success rounded-pill px-3 fw-semibold';
                    btnEl.innerHTML = '<i class="bi bi-box-arrow-in-right me-1"></i> Check-in Virtual';
                }
                bar.style.display = 'block';
            }

            window.triggerVirtualProximityCheck = function() {
                if (!nearestProximityRoom) return;
                const room = nearestProximityRoom;
                const checkedHere = isCheckedInRoom(room.nama);

                if (LOGGED_USER.loggedIn) {
                    if (checkedHere) {
                        fetch(CHECKOUT_API_URL, { method: 'POST' })
                            .then(r => r.json())
                            .then(res => {
                                if (res.status === 'ok') {
                                    myActiveCheckin = null;
                                    const txt = document.getElementById('btnTopCheckinText');
                                    const btn = document.getElementById('btnTopCheckin');
                                    if (txt) txt.textContent = 'Check-in Ruangan';
                                    if (btn) { btn.classList.add('btn-outline-primary'); btn.classList.remove('btn-success'); }
                                    removeOneAgentFromRoom(room.nama);
                                    lastProximitySig = '';
                                    updateTourProximity();
                                    loadLiveState();
                                    showVirtualCheckToast('👋 Check-out virtual dari ' + room.nama);
                                    speakTourText('Check out dari ' + room.nama);
                                }
                            })
                            .catch(() => showVirtualCheckToast('⚠️ Gagal menghubungi server'));
                    } else {
                        const prevRoom = (myActiveCheckin && myActiveCheckin.ruangan_nama) ? myActiveCheckin.ruangan_nama : 'GERBANG_DEPAN';
                        const body = new URLSearchParams({
                            ruangan_nama: room.nama,
                            rombel_id: room.rombel_id || 0,
                            keperluan: 'Virtual Check-in 3D',
                            durasi: 60
                        });
                        fetch(CHECKIN_API_URL, { method: 'POST', body: body })
                            .then(r => r.json())
                            .then(res => {
                                if (res.status === 'ok') {
                                    myActiveCheckin = res.data;
                                    const txt = document.getElementById('btnTopCheckinText');
                                    const btn = document.getElementById('btnTopCheckin');
                                    if (txt) txt.textContent = 'Di ' + res.data.ruangan_nama;
                                    if (btn) { btn.classList.remove('btn-outline-primary'); btn.classList.add('btn-success'); }
                                    if (prevRoom !== 'GERBANG_DEPAN') removeOneAgentFromRoom(prevRoom);
                                    const k = String(res.data.ruangan_nama || '').toUpperCase();
                                    prevCheckinCounts[k] = (prevCheckinCounts[k] || 0) + 1;
                                    lastProximitySig = '';
                                    updateTourProximity();
                                    loadLiveState();
                                    showVirtualCheckToast('✅ Check-in Virtual berhasil di ' + res.data.ruangan_nama);
                                    speakTourText('Check in virtual di ' + res.data.ruangan_nama);
                                } else {
                                    showVirtualCheckToast('⚠️ ' + (res.message || 'Gagal check-in'));
                                }
                            })
                            .catch(() => showVirtualCheckToast('⚠️ Gagal menghubungi server'));
                    }
                } else {
                    if (checkedHere) {
                        virtualGuestRoom = null;
                        lastProximitySig = '';
                        updateTourProximity();
                        showVirtualCheckToast('👋 Selesai berkunjung (Check-out) dari ' + room.nama);
                        speakTourText('Check out kunjungan virtual dari ' + room.nama);
                    } else {
                        virtualGuestRoom = room.nama;
                        lastProximitySig = '';
                        updateTourProximity();
                        showVirtualCheckToast('📍 Check-in Kunjungan Virtual: ' + room.nama + ' (Lt. ' + room.lantai + ')');
                        speakTourText('Selamat datang di ' + room.nama);
                    }
                }
            };

            function populateTourSelect() {
                const sel = document.getElementById('tourStopSelect');
                if (!sel) return;
                let html = '<optgroup label="Destinasi Utama">';
                SCHOOL_TOUR_STOPS.forEach((s, i) => {
                    html += `<option value="stop:${i}">${i + 1}. ${escapeHtml(s.title)}</option>`;
                });
                html += '</optgroup>';
                if ((currentFacilities || []).length > 0) {
                    html += '<optgroup label="Fasilitas &amp; Ruangan">';
                    currentFacilities.forEach(f => {
                        html += `<option value="fac:${escapeHtml(f.label)}">${escapeHtml(f.label)} (Lt. ${f.lantai})</option>`;
                    });
                    html += '</optgroup>';
                }
                if ((currentRooms || []).length > 0) {
                    html += '<optgroup label="Ruang Kelas">';
                    currentRooms.forEach(r => {
                        html += `<option value="room:${r.rombel_id}">${escapeHtml(r.rombel_nama)} (Lt. ${r.lantai})</option>`;
                    });
                    html += '</optgroup>';
                }
                sel.innerHTML = html;
            }

            function moveTourGuideTo(tx, ty, tz) {
                let ag = walkAgents.find(a => a.roomKey === '__TOUR_GUIDE__');
                let startX = ag ? ag.curX : -43;
                let startY = ag ? ag.curY : 0;
                let startZ = ag ? ag.curZ : 12.5;
                if (!ag && selectedTourChar === 'self' && LOGGED_USER.loggedIn && myActiveCheckin && myActiveCheckin.ruangan_nama) {
                    const ckName = String(myActiveCheckin.ruangan_nama).toLowerCase();
                    const ckRoom = (currentRooms || []).find(r => String(r.rombel_nama || '').toLowerCase() === ckName);
                    const ckFac = (currentFacilities || []).find(f => String(f.label || '').toLowerCase() === ckName);
                    const origin = ckRoom || ckFac;
                    if (origin) {
                        startX = origin.x;
                        startY = ((origin.lantai || 1) - 1) * 3.8;
                        startZ = origin.z;
                    }
                }
                tourTargetY = ty;
                syncTourFloorButtons(ty >= 1.9 ? 2 : 1);
                if (ty >= 1.9 && !isRoofOpen) {
                    isRoofOpen = true;
                    if (roofGroup) roofGroup.visible = false;
                    document.getElementById('btnToggleRoof')?.classList.add('active');
                }
                const midX = (startX + tx) * 0.5;
                const midY = (startY + ty) * 0.5;
                const midZ = Math.max(-14, Math.min(16, (startZ + tz) * 0.5));
                const waypoints = [
                    { x: startX, y: startY, z: startZ },
                    { x: midX, y: midY, z: midZ },
                    { x: tx, y: ty, z: tz }
                ];
                let dist = 0;
                for (let i = 1; i < waypoints.length; i++) {
                    dist += Math.hypot(waypoints[i].x - waypoints[i - 1].x, waypoints[i].z - waypoints[i - 1].z);
                }
                const walkSpeed = Math.min(0.0028, 0.045 / Math.max(8, dist));

                if (!ag) {
                    let mesh = null;
                    if (webglAvailable && walkAgentsGroup) {
                        if (selectedTourChar === 'self' && LOGGED_USER.loggedIn) {
                            const isTeacherRole = !['siswa', 'murid', 'peserta_didik'].includes(String(LOGGED_USER.level || '').toLowerCase());
                            mesh = createPersonMesh3D(isTeacherRole, LOGGED_USER.foto || null, isTeacherRole ? 'guru' : 'siswa');
                        } else {
                            mesh = createPersonMesh3D(selectedTourChar === 'guru', null, selectedTourChar);
                        }
                        mesh.position.set(startX, startY + 0.15, startZ);
                        walkAgentsGroup.add(mesh);
                    }
                    ag = {
                        roomKey: '__TOUR_GUIDE__',
                        isTeacher: true,
                        photoUrl: null,
                        waypoints: waypoints,
                        walkSpeed: walkSpeed,
                        progress: 0,
                        curX: startX, curY: startY, curZ: startZ,
                        stepPhase: 0,
                        mesh: mesh
                    };
                    walkAgents.push(ag);
                } else {
                    ag.waypoints = waypoints;
                    ag.walkSpeed = walkSpeed;
                    ag.progress = 0;
                }
            }

            function removeTourGuide() {
                const idx = walkAgents.findIndex(a => a.roomKey === '__TOUR_GUIDE__');
                if (idx !== -1) {
                    const ag = walkAgents[idx];
                    if (walkAgentsGroup && ag.mesh) walkAgentsGroup.remove(ag.mesh);
                    walkAgents.splice(idx, 1);
                }
            }

            function speakTourText(txt) {
                if (!schoolTourVoice || !('speechSynthesis' in window)) return;
                try {
                    window.speechSynthesis.cancel();
                    const u = new SpeechSynthesisUtterance(txt);
                    u.lang = 'id-ID';
                    u.rate = 1.02;
                    window.speechSynthesis.speak(u);
                } catch (e) {}
            }

            window.goSchoolTourStep = function(idx) {
                if (!activeTourStops.length) return;
                schoolTourIdx = ((idx % activeTourStops.length) + activeTourStops.length) % activeTourStops.length;
                const s = activeTourStops[schoolTourIdx];

                document.getElementById('tourStepBadge').textContent = selectedTourMission === 'free'
                    ? 'MODE BEBAS'
                    : ('DESTINASI ' + (schoolTourIdx + 1) + ' / ' + activeTourStops.length);
                document.getElementById('tourStepTitle').textContent = s.title;
                document.getElementById('tourStepDesc').textContent = s.desc;
                const sel = document.getElementById('tourStopSelect');
                if (sel && selectedTourMission === 'all') sel.value = 'stop:' + schoolTourIdx;

                isRoofOpen = !!s.roofOpen;
                if (roofGroup) roofGroup.visible = !isRoofOpen;
                document.getElementById('btnToggleRoof').classList.toggle('active', isRoofOpen);

                moveTourGuideTo(s.look[0], s.look[1] >= 4 ? 3.8 : 0, s.look[2]);

                if (webglAvailable) {
                    flyTarget = {
                        lookAt: new THREE.Vector3(s.look[0], s.look[1], s.look[2]),
                        camPos: new THREE.Vector3(s.cam[0], s.cam[1], s.cam[2])
                    };
                } else {
                    const p = isoProject(s.look[0], s.look[1], s.look[2]);
                    cam2d.targetX += (container.clientWidth / 2 - p.x) / cam2d.zoom;
                    cam2d.targetY += (container.clientHeight / 2 - p.y) / cam2d.zoom;
                    cam2d.targetZoom = 1.35;
                }
                speakTourText(s.title + '. ' + s.desc);
            };

            window.selectSchoolTourStop = function(val) {
                if (!val) return;
                if (val.startsWith('stop:')) {
                    goSchoolTourStep(parseInt(val.slice(5), 10) || 0);
                    scheduleTourAdvance();
                    return;
                }
                // Mode manual saat memilih ruangan/fasilitas spesifik
                schoolTourAuto = false;
                document.getElementById('btnTourPlayPause').innerHTML = '<i class="bi bi-play-fill me-1"></i> Lanjut';
                scheduleTourAdvance();

                if (val.startsWith('fac:')) {
                    const lbl = val.slice(4);
                    const fac = (currentFacilities || []).find(f => f.label === lbl);
                    if (!fac) return;
                    document.getElementById('tourStepBadge').textContent = 'FASILITAS • LT. ' + fac.lantai;
                    document.getElementById('tourStepTitle').textContent = fac.label;
                    document.getElementById('tourStepDesc').textContent = 'Pemandu berjalan menuju ' + fac.label + ' (Lantai ' + fac.lantai + ').';
                    moveTourGuideTo(fac.x, (fac.lantai - 1) * 3.8, fac.z);
                    focusFacility(fac.label);
                    speakTourText('Menuju ' + fac.label + ', lantai ' + fac.lantai);
                } else if (val.startsWith('room:')) {
                    const rid = val.slice(5);
                    const rm = (currentRooms || []).find(r => String(r.rombel_id) === String(rid));
                    if (!rm) return;
                    document.getElementById('tourStepBadge').textContent = 'KELAS • LT. ' + rm.lantai;
                    document.getElementById('tourStepTitle').textContent = 'Kelas ' + rm.rombel_nama;
                    document.getElementById('tourStepDesc').textContent = 'Pemandu berjalan menuju Ruang Kelas ' + rm.rombel_nama + ' (' + (rm.mapel || 'Ruang Belajar') + ').';
                    moveTourGuideTo(rm.x, (rm.lantai - 1) * 3.8, rm.z);
                    focusRoom(rm.rombel_id);
                    speakTourText('Menuju kelas ' + rm.rombel_nama);
                }
            };

            function scheduleTourAdvance() {
                if (schoolTourTimer) { clearInterval(schoolTourTimer); schoolTourTimer = null; }
                if (schoolTourActive && schoolTourAuto) {
                    schoolTourTimer = setInterval(() => {
                        goSchoolTourStep(schoolTourIdx + 1);
                    }, 7500);
                }
            }

            window.startSchoolTour = function() {
                isAutoTour = false;
                document.getElementById('btnAutoTour').classList.remove('active');
                schoolTourActive = true;
                schoolTourAuto = selectedTourMission !== 'free';
                populateTourSelect();
                const charLabels = {
                    self: '👤 ' + (LOGGED_USER.nama || 'Akun Saya'),
                    siswa: '🎓 Siswa',
                    ortu: '👔 Tamu/Ortu',
                    guru: '👨‍🏫 Guru',
                    pramuka: '🧢 Pramuka'
                };
                const cb = document.getElementById('tourCharBadge');
                if (cb) cb.textContent = charLabels[selectedTourChar] || '🎓 Siswa';
                const gc = document.getElementById('tourGameControls');
                if (gc) gc.classList.remove('d-none');
                document.getElementById('btnSchoolTour').classList.add('active');
                document.getElementById('schoolTourCard').style.display = 'block';
                document.getElementById('btnTourPlayPause').innerHTML = schoolTourAuto
                    ? '<i class="bi bi-pause-fill me-1"></i> Jeda'
                    : '<i class="bi bi-play-fill me-1"></i> Lanjut';
                goSchoolTourStep(0);
                scheduleTourAdvance();
            };

            window.stopSchoolTour = function() {
                schoolTourActive = false;
                removeTourGuide();
                if (schoolTourTimer) { clearInterval(schoolTourTimer); schoolTourTimer = null; }
                if ('speechSynthesis' in window) { try { window.speechSynthesis.cancel(); } catch (e) {} }
                const btn = document.getElementById('btnSchoolTour');
                const card = document.getElementById('schoolTourCard');
                const prox = document.getElementById('tourProximityBar');
                if (btn) btn.classList.remove('active');
                if (card) card.style.display = 'none';
                if (prox) prox.style.display = 'none';
                nearestProximityRoom = null;
            };

            window.toggleSchoolTour = function() {
                if (schoolTourActive) stopSchoolTour();
                else openTourSetupModal();
            };

            window.nextSchoolTourStep = function() {
                goSchoolTourStep(schoolTourIdx + 1);
                scheduleTourAdvance();
            };

            window.prevSchoolTourStep = function() {
                goSchoolTourStep(schoolTourIdx - 1);
                scheduleTourAdvance();
            };

            window.toggleSchoolTourAuto = function() {
                schoolTourAuto = !schoolTourAuto;
                document.getElementById('btnTourPlayPause').innerHTML = schoolTourAuto
                    ? '<i class="bi bi-pause-fill me-1"></i> Jeda'
                    : '<i class="bi bi-play-fill me-1"></i> Lanjut';
                scheduleTourAdvance();
            };

            window.toggleSchoolTourVoice = function() {
                schoolTourVoice = !schoolTourVoice;
                const b = document.getElementById('btnTourVoice');
                b.innerHTML = schoolTourVoice
                    ? '<i class="bi bi-volume-up-fill" style="font-size:0.75rem;"></i>'
                    : '<i class="bi bi-volume-mute-fill text-muted" style="font-size:0.75rem;"></i>';
                if (!schoolTourVoice && 'speechSynthesis' in window) {
                    try { window.speechSynthesis.cancel(); } catch (e) {}
                }
            };
            document.getElementById('btnToggleLabels').onclick = function () {
                showLabels = !showLabels;
                this.classList.toggle('active', showLabels);
                render3DLabels();
            };
            document.getElementById('btnFullscreen').onclick = () => {
                if (!document.fullscreenElement) document.documentElement.requestFullscreen();
                else document.exitFullscreen();
            };

            document.getElementById('filterSearch').addEventListener('input', renderClassCards);
            document.getElementById('filterTingkat').addEventListener('change', renderClassCards);

            // Replay Controls
            const slider = document.getElementById('timeSlider');
            const modeBadge = document.getElementById('modeBadge');
            function enterReplayMode() {
                isLiveMode = false;
                modeBadge.style.background = '#f59e0b';
                modeBadge.textContent = '↺ REPLAY';
                const hhmm = minutesToHHMM(slider.value);
                document.getElementById('replayTimeDisplay').textContent = hhmm;
                document.getElementById('hudJam').textContent = hhmm + ':00';
                updateEnvironmentByTime(parseInt(slider.value, 10));
                loadLiveState();
            }
            slider.addEventListener('input', enterReplayMode);
            document.getElementById('replayDate').addEventListener('change', enterReplayMode);
            document.getElementById('replayJpSelect').addEventListener('change', function () {
                if (!this.value) return;
                const [h, m] = this.value.split(':').map(Number);
                slider.value = h * 60 + m;
                enterReplayMode();
            });
            document.getElementById('btnBackLive').onclick = () => {
                isLiveMode = true;
                if (replayTimer) { clearInterval(replayTimer); replayTimer = null; }
                document.getElementById('btnPlayReplay').innerHTML = '<i class="bi bi-play-fill"></i>';
                modeBadge.style.background = '#dc2626';
                modeBadge.textContent = '● LIVE';
                document.getElementById('replayDate').value = '<?= $today ?>';
                document.getElementById('replayJpSelect').value = '';
                document.getElementById('replayTimeDisplay').textContent = new Date().toTimeString().slice(0, 5);
                const nowLive = new Date();
                updateEnvironmentByTime(nowLive.getHours() * 60 + nowLive.getMinutes());
                loadLiveState();
            };
            document.getElementById('btnPlayReplay').onclick = function () {
                if (replayTimer) {
                    clearInterval(replayTimer);
                    replayTimer = null;
                    this.innerHTML = '<i class="bi bi-play-fill"></i>';
                } else {
                    this.innerHTML = '<i class="bi bi-pause-fill"></i>';
                    replayTimer = setInterval(() => {
                        let v = parseInt(slider.value, 10) + 15;
                        if (v > parseInt(slider.max, 10)) v = parseInt(slider.min, 10);
                        slider.value = v;
                        enterReplayMode();
                    }, 2000);
                }
            };

            // Initial Load + Sinkron Lingkungan Real-Time
            window.openWelcomeModeModal = function() {
                const el = document.getElementById('modalWelcomeMode');
                if (el && window.bootstrap) {
                    bootstrap.Modal.getOrCreateInstance(el).show();
                }
            };

            window.selectWelcomeMode = function(mode) {
                try { sessionStorage.setItem('sasti_welcome_seen', '1'); } catch (e) {}
                const el = document.getElementById('modalWelcomeMode');
                if (el && window.bootstrap) {
                    bootstrap.Modal.getOrCreateInstance(el).hide();
                }
                const panel = document.getElementById('monitoringPanel');
                const btnShow = document.getElementById('btnShowPanel');

                if (mode === 'tour') {
                    setTimeout(() => openTourSetupModal(), 250);
                } else if (mode === 'kbm') {
                    if (typeof stopSchoolTour === 'function') stopSchoolTour();
                    isAutoTour = false;
                    document.getElementById('btnAutoTour')?.classList.remove('active');
                    if (panel && panel.classList.contains('is-hidden')) toggleMonitoringPanel();
                    if (!isRoofOpen) document.getElementById('btnToggleRoof')?.click();
                    if (typeof setViewMode === 'function') setViewMode('kbm');
                } else if (mode === 'sarpras') {
                    if (typeof stopSchoolTour === 'function') stopSchoolTour();
                    isAutoTour = false;
                    document.getElementById('btnAutoTour')?.classList.remove('active');
                    if (panel && !panel.classList.contains('is-hidden')) toggleMonitoringPanel();
                    if (!isRoofOpen) document.getElementById('btnToggleRoof')?.click();
                    if (typeof setViewMode === 'function') setViewMode('sarana');
                    if (typeof launchSchoolTourWithConfig === 'function') {
                        const sel = document.getElementById('tourMissionSelect');
                        if (sel) sel.value = 'lab';
                        setTimeout(() => launchSchoolTourWithConfig(), 200);
                    }
                } else if (mode === 'ppdb') {
                    const sel = document.getElementById('tourMissionSelect');
                    if (sel) sel.value = 'ppdb';
                    const ortuRadio = document.querySelector('input[name="tourChar"][value="ortu"]');
                    if (ortuRadio) ortuRadio.checked = true;
                    setTimeout(() => launchSchoolTourWithConfig(), 200);
                } else if (mode === 'cinematic') {
                    if (typeof stopSchoolTour === 'function') stopSchoolTour();
                    if (panel && !panel.classList.contains('is-hidden')) toggleMonitoringPanel();
                    isAutoTour = true;
                    document.getElementById('btnAutoTour')?.classList.add('active');
                } else if (mode === 'explore') {
                    if (typeof stopSchoolTour === 'function') stopSchoolTour();
                    isAutoTour = false;
                    document.getElementById('btnAutoTour')?.classList.remove('active');
                    if (panel && !panel.classList.contains('is-hidden')) toggleMonitoringPanel();
                }
            };

            const initNow = new Date();
            const initMins = initNow.getHours() * 60 + initNow.getMinutes();
            slider.value = Math.floor(initMins / 5) * 5;
            updateEnvironmentByTime(initMins);
            fetchAutoWeather();
            loadLiveState();
            if (CHECKIN_TARGET_ROOM) {
                setTimeout(() => openCheckinModal(CHECKIN_TARGET_ROOM), 600);
            } else {
                let seenWelcome = false;
                try { seenWelcome = sessionStorage.getItem('sasti_welcome_seen') === '1'; } catch (e) {}
                if (!seenWelcome) {
                    setTimeout(() => openWelcomeModeModal(), 450);
                }
            }
        })();
    </script>
    <?php if (!empty($show_login_modal) && !$is_logged_in): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.getElementById('liveLoginModal');
            if (modal && window.bootstrap) bootstrap.Modal.getOrCreateInstance(modal).show();
        });
    </script>
    <?php endif; ?>
</body>

</html>
