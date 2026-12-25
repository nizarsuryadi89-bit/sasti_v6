<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?= htmlspecialchars($misi['judul']) ?> — Simulator Diorama 3D SASTI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; -webkit-tap-highlight-color: transparent; }
        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            background: #1e293b;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            user-select: none;
        }
        #dioramaCanvas {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
        }

        /* ===== TOP HUD (Gaya Simulator 3D Isometrik) ===== */
        .sim-hud-top {
            position: fixed;
            top: 10px;
            left: 12px;
            right: 12px;
            z-index: 25;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
            pointer-events: none;
        }
        .sim-glass {
            pointer-events: auto;
            background: rgba(18, 25, 42, 0.72);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1.5px solid rgba(255, 255, 255, 0.22);
            border-radius: 14px;
            color: #fff;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.32);
        }
        .hud-left-bar {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 7px 14px;
            flex-wrap: wrap;
        }
        .hud-clock-time {
            font-size: 1.35rem;
            font-weight: 800;
            line-height: 1;
            letter-spacing: -0.02em;
        }
        .hud-clock-date {
            font-size: 0.62rem;
            font-weight: 700;
            color: #cbd5e1;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        .hud-metric-label {
            font-size: 0.58rem;
            font-weight: 700;
            text-transform: uppercase;
            color: #cbd5e1;
            letter-spacing: 0.05em;
            margin-bottom: 2px;
        }
        .hud-stars {
            color: #fbbf24;
            font-size: 0.85rem;
            letter-spacing: 1px;
        }
        .hud-energy-track {
            width: 88px;
            height: 8px;
            background: rgba(255, 255, 255, 0.18);
            border-radius: 999px;
            overflow: hidden;
        }
        .hud-energy-fill {
            height: 100%;
            background: linear-gradient(90deg, #22c55e, #4ade80);
            border-radius: 999px;
            transition: width 0.4s ease;
        }
        .hud-rank-val {
            font-weight: 800;
            font-size: 0.95rem;
            color: #fde047;
        }

        /* Center Level + Sticky Note */
        .hud-center-col {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            pointer-events: none;
        }
        .hud-level-pill {
            pointer-events: auto;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 14px 6px 7px;
        }
        .level-badge-box {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            border: 2px solid #fef08a;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            font-size: 1.15rem;
            color: #fff;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.4);
        }
        .level-bar-track {
            width: 118px;
            height: 7px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.2);
            overflow: hidden;
        }
        .level-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, #facc15, #f59e0b);
            transition: width 0.4s ease;
        }
        .sticky-status {
            pointer-events: auto;
            background: #fef9c3;
            color: #451a03;
            font-weight: 800;
            font-size: 0.82rem;
            padding: 6px 18px;
            border-radius: 6px;
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.28);
            border: 1px solid #fde047;
            position: relative;
            cursor: pointer;
            transform: rotate(-0.8deg);
            transition: transform 0.2s;
        }
        .sticky-status:hover { transform: rotate(0deg) scale(1.03); }
        .sticky-status::before {
            content: "";
            position: absolute;
            top: -5px;
            left: 50%;
            transform: translateX(-50%);
            width: 11px;
            height: 11px;
            border-radius: 50%;
            background: #ef4444;
            border: 2px solid #fca5a5;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.35);
        }

        /* Right Score Block */
        .hud-right-score {
            pointer-events: auto;
            text-align: right;
            padding: 6px 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .hud-big-score {
            font-size: 1.55rem;
            font-weight: 900;
            line-height: 1;
            color: #4ade80;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.55);
        }
        .hud-sub-xp {
            font-size: 0.72rem;
            font-weight: 700;
            color: #e2e8f0;
        }

        /* ===== SIDE GLASS PANELS (Kiri: Target, Kanan: Materi) ===== */
        .side-panel {
            position: fixed;
            top: 94px;
            bottom: 94px;
            width: 268px;
            z-index: 20;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            transition: transform 0.25s ease, opacity 0.25s ease;
        }
        .side-panel.left { left: 12px; }
        .side-panel.right { right: 12px; }
        .side-panel.collapsed.left { transform: translateX(-290px); opacity: 0; pointer-events: none; }
        .side-panel.collapsed.right { transform: translateX(290px); opacity: 0; pointer-events: none; }

        .panel-ribbon {
            background: linear-gradient(90deg, #b45309, #d97706, #b45309);
            color: #fef9c3;
            font-weight: 800;
            font-size: 0.72rem;
            letter-spacing: 0.06em;
            text-align: center;
            text-transform: uppercase;
            padding: 6px 10px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .panel-body-scroll {
            flex: 1;
            overflow-y: auto;
            padding: 10px;
            scrollbar-width: thin;
        }

        /* Kartu Target ala Item Grid */
        .quest-card-item {
            background: rgba(255, 255, 255, 0.1);
            border: 1.5px solid rgba(255, 255, 255, 0.16);
            border-radius: 12px;
            padding: 9px 10px;
            margin-bottom: 8px;
            cursor: pointer;
            transition: all 0.18s ease;
            position: relative;
        }
        .quest-card-item:hover { background: rgba(255, 255, 255, 0.18); transform: translateY(-1px); }
        .quest-card-item.active {
            border-color: #facc15;
            background: rgba(250, 204, 21, 0.18);
            box-shadow: 0 0 0 2px rgba(250, 204, 21, 0.25);
        }
        .quest-card-item.done {
            border-color: rgba(74, 222, 128, 0.65);
            background: rgba(16, 185, 129, 0.18);
        }
        .quest-num-badge {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            font-weight: 800;
            font-size: 0.76rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: #fff;
        }

        /* ===== CENTER CHALLENGE WORKBENCH (Meja Tantangan) ===== */
        .center-challenge-wrap {
            position: fixed;
            left: 50%;
            bottom: 92px;
            transform: translateX(-50%);
            width: min(540px, calc(100vw - 24px));
            max-height: calc(100vh - 205px);
            z-index: 26;
            display: none;
            flex-direction: column;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.96);
            border-radius: 20px;
            border: 2px solid #f59e0b;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.45);
            color: #0f172a;
        }
        .center-challenge-wrap.open { display: flex; animation: popCard 0.22s ease-out; }
        @keyframes popCard {
            from { opacity: 0; transform: translate(-50%, 16px) scale(0.97); }
            to { opacity: 1; transform: translate(-50%, 0) scale(1); }
        }
        .challenge-choice {
            text-align: left;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 9px 12px;
            background: #fff;
            width: 100%;
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            font-size: 0.88rem;
            transition: all 0.14s;
        }
        .challenge-choice:hover { border-color: #4f46e5; background: #f8fafc; }
        .challenge-choice.selected { border-color: #4f46e5; background: #eef2ff; font-weight: 700; }
        .challenge-choice-key {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: #f1f5f9;
            font-weight: 800;
            font-size: 0.78rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .challenge-choice.selected .challenge-choice-key { background: #4f46e5; color: #fff; }

        /* ===== BOTTOM TOOLBAR (Kiri: HP Belajar, Kanan: Dock Ikon) ===== */
        .bottom-left-phone {
            position: fixed;
            left: 14px;
            bottom: 14px;
            z-index: 25;
            display: flex;
            align-items: flex-end;
            gap: 10px;
        }
        .phone-btn {
            width: 56px;
            height: 70px;
            border-radius: 14px;
            background: linear-gradient(160deg, #0f172a, #1e3a8a);
            border: 2.5px solid #e2e8f0;
            color: #fff;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 2px;
            cursor: pointer;
            position: relative;
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.42);
            transition: transform 0.16s;
        }
        .phone-btn:hover { transform: translateY(-3px); }
        .phone-notif {
            position: absolute;
            top: -6px;
            right: -6px;
            min-width: 20px;
            height: 20px;
            padding: 0 5px;
            border-radius: 999px;
            background: #ef4444;
            color: #fff;
            font-size: 0.68rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #fff;
        }

        .bottom-right-dock {
            position: fixed;
            right: 12px;
            bottom: 12px;
            z-index: 25;
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 7px 10px;
            border-radius: 16px;
        }
        .dock-action-btn {
            border: none;
            background: transparent;
            color: #fff;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 3px;
            padding: 4px 7px;
            border-radius: 11px;
            cursor: pointer;
            text-decoration: none;
            transition: transform 0.15s, background 0.15s;
            position: relative;
            min-width: 56px;
        }
        .dock-action-btn:hover { background: rgba(255, 255, 255, 0.14); transform: translateY(-2px); color: #fff; }
        .dock-icon-tile {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            color: #fff;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.28);
        }
        .dock-action-label {
            font-size: 0.58rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            white-space: nowrap;
        }

        /* Responsive Mobile Adjustments */
        @media (max-width: 1024px) {
            .side-panel { width: 230px; }
        }
        @media (max-width: 860px) {
            .hud-clock-time { font-size: 1.05rem; }
            .hud-big-score { font-size: 1.15rem; }
            .hud-energy-track { width: 62px; }
            .level-bar-track { width: 80px; }
            .side-panel { width: 245px; top: 116px; bottom: 86px; }
            .dock-action-btn { min-width: 46px; padding: 3px 4px; }
            .dock-icon-tile { width: 32px; height: 32px; font-size: 1rem; }
            .dock-action-label { font-size: 0.52rem; }
        }
        @media (max-width: 600px) {
            .sim-hud-top { flex-wrap: wrap; gap: 6px; top: 6px; left: 6px; right: 6px; }
            .hud-left-bar { padding: 5px 9px; gap: 8px; }
            .hud-hide-xs { display: none; }
            .phone-btn { width: 46px; height: 58px; }
            .bottom-right-dock { right: 6px; bottom: 8px; padding: 5px 6px; gap: 3px; }
            .bottom-left-phone { left: 6px; bottom: 8px; }
        }

        #victoryOverlay {
            position: fixed;
            inset: 0;
            z-index: 60;
            background: rgba(15, 23, 42, 0.86);
            backdrop-filter: blur(10px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 16px;
            overflow-y: auto;
        }
        #victoryOverlay.show { display: flex; }
    </style>
</head>
<body>
    <div id="dioramaCanvas"></div>

    <!-- ===== TOP HUD ===== -->
    <div class="sim-hud-top">
        <!-- Kiri Atas: Jam, Bintang Penguasaan, Fokus Energi, Peringkat -->
        <div class="sim-glass hud-left-bar">
            <div>
                <div class="hud-clock-time" id="hudClockTime">--.--</div>
                <div class="hud-clock-date" id="hudClockDate">HARI BELAJAR</div>
            </div>
            <div class="border-start border-white border-opacity-25 ps-2">
                <div class="hud-metric-label">Penguasaan</div>
                <div class="hud-stars" id="hudStars">☆☆☆☆☆</div>
            </div>
            <div class="hud-hide-xs border-start border-white border-opacity-25 ps-2">
                <div class="hud-metric-label">Fokus <span id="hudEnergyPct">100%</span></div>
                <div class="hud-energy-track"><div class="hud-energy-fill" id="hudEnergyFill" style="width:100%;"></div></div>
            </div>
            <div class="border-start border-white border-opacity-25 ps-2">
                <div class="hud-metric-label">Peringkat</div>
                <div class="hud-rank-val" id="hudRankVal"><i class="bi bi-trophy-fill me-1"></i><?= $my_rank ? '#' . (int)$my_rank : '#1' ?></div>
            </div>
        </div>

        <!-- Tengah Atas: Level Belajar + Progress Tugas + Sticky Note Status -->
        <div class="hud-center-col">
            <div class="sim-glass hud-level-pill">
                <div class="level-badge-box" id="hudLevelNum">1</div>
                <div>
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                        <span class="fw-bold" style="font-size:0.72rem; letter-spacing:0.04em;">LEVEL BELAJAR</span>
                        <span class="badge bg-warning text-dark rounded-pill" style="font-size:0.65rem;" id="hudTaskCount">0/<?= count($pos_client) ?> TARGET</span>
                    </div>
                    <div class="level-bar-track"><div class="level-bar-fill" id="hudLevelFill" style="width:0%;"></div></div>
                </div>
            </div>
            <div class="sticky-status" id="stickyStatus" onclick="summonNextTarget()" title="Klik untuk memanggil tantangan target berikutnya">
                Menyiapkan ruang belajar 3D...
            </div>
        </div>

        <!-- Kanan Atas: Nilai Akhir & XP -->
        <div class="sim-glass hud-right-score">
            <div>
                <div class="hud-big-score" id="hudBigScore">NILAI 0</div>
                <div class="hud-sub-xp">
                    <span id="hudXpText">0 XP</span> &bull; KKM <?= (int)$misi['kkm'] ?>
                    <?php if ((int)$misi['waktu_menit'] > 0 && !$is_preview): ?>
                        &bull; <span class="text-warning" id="hudTimer">--:--</span>
                    <?php endif; ?>
                </div>
            </div>
            <button type="button" class="btn btn-sm btn-outline-light rounded-circle p-0 d-flex align-items-center justify-content-center"
                    style="width:32px;height:32px;" onclick="toggleSound()" title="Suara Efek">
                <i class="bi bi-volume-up-fill" id="iconSound"></i>
            </button>
        </div>
    </div>

    <!-- ===== PANEL KIRI: DAFTAR TARGET PEMBELAJARAN ===== -->
    <div class="sim-glass side-panel left" id="panelLeft">
        <div class="panel-ribbon">
            <span><i class="bi bi-flag-fill me-1"></i> Target Pembelajaran</span>
            <button type="button" class="btn btn-sm p-0 text-white" onclick="togglePanel('left')" title="Sembunyikan panel">
                <i class="bi bi-chevron-left"></i>
            </button>
        </div>
        <div class="panel-body-scroll" id="leftTargetList"></div>
    </div>

    <!-- ===== PANEL KANAN: MATERI & KONSEP KUNCI ===== -->
    <div class="sim-glass side-panel right" id="panelRight">
        <div class="panel-ribbon">
            <button type="button" class="btn btn-sm p-0 text-white" onclick="togglePanel('right')" title="Sembunyikan panel">
                <i class="bi bi-chevron-right"></i>
            </button>
            <span><i class="bi bi-journal-bookmark-fill me-1"></i> Materi &amp; Konsep</span>
        </div>
        <div class="panel-body-scroll" id="rightMateriBox" style="user-select:text;">
            <div class="small text-white-50 text-center py-4">
                Pilih atau panggil target pembelajaran untuk membaca ringkasan materi &amp; indikator (TP) di sini.
            </div>
        </div>
    </div>

    <!-- ===== CENTER INTERACTIVE CHALLENGE WORKBENCH ===== -->
    <div class="center-challenge-wrap" id="challengeWorkbench">
        <div class="px-3 py-2 text-white d-flex justify-content-between align-items-center" id="wbHeader" style="background: linear-gradient(135deg, #1e293b, #4f46e5);">
            <div class="overflow-hidden">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-warning text-dark rounded-pill" style="font-size:0.65rem;" id="wbBadge">TARGET #1</span>
                    <span class="small text-white-50 text-truncate" id="wbKompetensi"></span>
                </div>
                <div class="fw-bold text-truncate" id="wbTitle">Judul Target</div>
            </div>
            <button type="button" class="btn-close btn-close-white btn-sm ms-2" onclick="closeWorkbench()" title="Tutup sementara (lihat diorama 3D)"></button>
        </div>
        <div class="p-3 overflow-auto" style="user-select:text;">
            <div id="wbPreviewHint" class="alert alert-warning py-1 px-2 small mb-2 d-none"></div>
            <div class="fw-bold text-dark mb-2" id="wbQuestion" style="font-size:0.95rem; line-height:1.45;"></div>
            <div id="wbInputArea" class="mb-2"></div>
            <div id="wbFeedback" class="d-none rounded-3 p-2.5 small mt-2"></div>
        </div>
        <div class="px-3 py-2 bg-light border-top d-flex justify-content-between align-items-center gap-2">
            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" onclick="openMateriModal()">
                <i class="bi bi-book me-1"></i> Baca Materi
            </button>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-sm btn-primary rounded-pill px-4 fw-bold" id="wbSubmitBtn" onclick="submitActiveTarget()">
                    <i class="bi bi-send-check-fill me-1"></i> Jawab Target
                </button>
                <button type="button" class="btn btn-sm btn-success rounded-pill px-4 fw-bold d-none" id="wbNextBtn" onclick="summonNextTarget()">
                    Target Berikutnya <i class="bi bi-arrow-right ms-1"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- ===== KIRI BAWAH: HP BELAJAR & TOGGLE PANEL ===== -->
    <div class="bottom-left-phone">
        <button type="button" class="phone-btn" onclick="openPhoneModal()" title="Buka HP Belajar (Peringkat Kelas & Info Misi)">
            <span class="phone-notif" id="phoneNotifCount"><?= count($pos_client) ?></span>
            <i class="bi bi-phone-fill fs-4 text-info"></i>
            <span style="font-size:0.55rem; font-weight:800;">HP</span>
        </button>
        <button type="button" class="sim-glass px-2.5 py-2 border-0 text-white small fw-bold d-flex align-items-center gap-1"
                onclick="toggleBothPanels()" title="Tampilkan / Sembunyikan Panel Samping agar 3D lebih luas">
            <i class="bi bi-layout-sidebar-inset text-warning"></i>
            <span class="d-none d-sm-inline" style="font-size:0.7rem;">Panel</span>
        </button>
    </div>

    <!-- ===== KANAN BAWAH: TOOLBAR DOCK IKON ===== -->
    <div class="sim-glass bottom-right-dock">
        <a href="<?= htmlspecialchars($back_url) ?>" class="dock-action-btn" onclick="return confirmExit()">
            <div class="dock-icon-tile" style="background: linear-gradient(135deg, #0ea5e9, #2563eb);"><i class="bi bi-box-arrow-left"></i></div>
            <span class="dock-action-label">Keluar</span>
        </a>
        <button type="button" class="dock-action-btn" onclick="summonNextTarget()">
            <div class="dock-icon-tile" style="background: linear-gradient(135deg, #f97316, #ea580c);"><i class="bi bi-megaphone-fill"></i></div>
            <span class="dock-action-label">Panggil</span>
        </button>
        <button type="button" class="dock-action-btn" onclick="openMateriModal()">
            <div class="dock-icon-tile" style="background: linear-gradient(135deg, #d97706, #b45309);"><i class="bi bi-journal-text"></i></div>
            <span class="dock-action-label">Materi</span>
        </button>
        <button type="button" class="dock-action-btn" onclick="openUpgradeModal()">
            <div class="dock-icon-tile" style="background: linear-gradient(135deg, #10b981, #059669);"><i class="bi bi-stars"></i></div>
            <span class="dock-action-label">Upgrade</span>
        </button>
        <button type="button" class="dock-action-btn" onclick="openBukuNilaiModal()">
            <div class="dock-icon-tile" style="background: linear-gradient(135deg, #6366f1, #4f46e5);"><i class="bi bi-book-half"></i></div>
            <span class="dock-action-label">Buku Nilai</span>
        </button>
        <?php if ($is_preview): ?>
        <a href="<?= base_url('game3d/main/' . (int)$misi['id'] . '?mode=eksplorasi') ?>" class="dock-action-btn" title="Pratinjau Mode Eksplorasi 3D">
            <div class="dock-icon-tile" style="background: linear-gradient(135deg, #ec4899, #be185d);"><i class="bi bi-compass-fill"></i></div>
            <span class="dock-action-label">Eksplor</span>
        </a>
        <?php endif; ?>
    </div>

    <!-- ===== MODAL: HP BELAJAR (Peringkat & Info Misi) ===== -->
    <div class="modal fade" id="modalPhone" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content rounded-4 border-0 shadow-lg">
                <div class="modal-header bg-dark text-white border-0">
                    <h6 class="modal-title fw-bold"><i class="bi bi-phone-fill text-info me-1"></i> HP Belajar — <?= htmlspecialchars($player_name) ?></h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="p-3 rounded-3 bg-light border mb-3 small">
                        <div class="fw-bold text-dark"><?= htmlspecialchars($misi['judul']) ?></div>
                        <div class="text-muted mt-1"><?= htmlspecialchars($misi['deskripsi'] ?: 'Selesaikan seluruh target pembelajaran dari guru untuk meraih nilai terbaik.') ?></div>
                        <div class="mt-2 d-flex flex-wrap gap-1">
                            <span class="badge bg-primary-subtle text-primary">Mapel: <?= htmlspecialchars($misi['nama_mapel'] ?: 'Multi-Mapel') ?></span>
                            <span class="badge bg-success-subtle text-success">KKM: <?= (int)$misi['kkm'] ?></span>
                            <span class="badge bg-dark text-white">Kode: <?= htmlspecialchars($misi['kode_misi']) ?></span>
                        </div>
                    </div>

                    <h6 class="fw-bold small text-uppercase text-secondary mb-2"><i class="bi bi-trophy-fill text-warning me-1"></i> Peringkat Kelas</h6>
                    <?php if (empty($leaderboard)): ?>
                        <div class="text-center small text-muted py-3">Belum ada peserta lain yang tercatat. Jadilah peringkat #1!</div>
                    <?php else: ?>
                        <div class="list-group list-group-flush small">
                            <?php foreach ($leaderboard as $lb): ?>
                            <div class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge rounded-pill <?= $lb['rank'] <= 3 ? 'bg-warning text-dark' : 'bg-light text-dark border' ?>">#<?= (int)$lb['rank'] ?></span>
                                    <div>
                                        <div class="fw-bold text-dark"><?= htmlspecialchars($lb['siswa_nama']) ?></div>
                                        <div class="text-muted" style="font-size:0.72rem;"><?= htmlspecialchars($lb['rombel_nama'] ?: '-') ?> &bull; <?= (int)$lb['target_selesai'] ?> target</div>
                                    </div>
                                </div>
                                <span class="fw-bold text-success fs-6"><?= number_format((float)$lb['best_nilai'], 1) ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== MODAL: SEMUA MATERI ===== -->
    <div class="modal fade" id="modalMateriAll" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content rounded-4 border-0 shadow-lg">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold"><i class="bi bi-journal-bookmark-fill text-warning me-1"></i> Modul Materi Pembelajaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="modalMateriAllBody" style="user-select:text;"></div>
            </div>
        </div>
    </div>

    <!-- ===== MODAL: UPGRADE RUANG BELAJAR 3D (Pakai XP Belajar, Non-Bisnis) ===== -->
    <div class="modal fade" id="modalUpgrade" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow-lg">
                <div class="modal-header border-0 pb-0">
                    <div>
                        <h5 class="modal-title fw-bold"><i class="bi bi-stars text-success me-1"></i> Upgrade Ruang Belajar 3D</h5>
                        <small class="text-muted">Gunakan XP dari hasil belajarmu untuk menambah fasilitas di ruang 3D!</small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-success py-2 px-3 small fw-bold d-flex justify-content-between align-items-center">
                        <span>XP Belajar Tersedia</span>
                        <span class="fs-6" id="upgradeXpAvail">0 XP</span>
                    </div>
                    <div id="upgradeList" class="d-flex flex-column gap-2"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== MODAL: BUKU NILAI & LOG JAWABAN ===== -->
    <div class="modal fade" id="modalBukuNilai" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content rounded-4 border-0 shadow-lg">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold"><i class="bi bi-book-half text-primary me-1"></i> Buku Nilai &amp; Progres Target</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="bukuNilaiBody" style="user-select:text;"></div>
                <?php if (!$is_preview): ?>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-warning btn-sm rounded-pill px-3 fw-semibold" onclick="confirmFinishEarly()">
                        <i class="bi bi-flag-fill me-1"></i> Akhiri &amp; Simpan Nilai Sekarang
                    </button>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- ===== VICTORY OVERLAY ===== -->
    <div id="victoryOverlay">
        <div class="card border-0 shadow-lg rounded-4 p-4 p-md-5 text-center bg-white" style="max-width: 520px; width: 100%;">
            <div class="mx-auto mb-3 rounded-circle d-flex align-items-center justify-content-center" id="vicIconWrap" style="width:84px;height:84px;background:#dcfce7;color:#16a34a;">
                <i class="bi bi-trophy-fill fs-1"></i>
            </div>
            <span class="badge rounded-pill mx-auto mb-2 px-3 py-1" id="vicStatusBadge">TUNTAS</span>
            <h3 class="fw-bold text-dark mb-1" id="vicTitle">Simulasi Belajar Selesai!</h3>
            <p class="small text-muted mb-3" id="vicSubtitle">Seluruh target pembelajaran berhasil diselesaikan.</p>
            <div class="p-3 rounded-4 bg-light border mb-3">
                <div class="small text-muted">Nilai Akhir Simulasi 3D</div>
                <div class="display-4 fw-bold text-primary my-1" id="vicScore">100</div>
                <div class="small text-secondary" id="vicMeta">KKM <?= (int)$misi['kkm'] ?></div>
            </div>
            <div id="vicPosSummary" class="text-start small mb-4" style="max-height:160px; overflow-y:auto;"></div>
            <div class="d-flex flex-wrap gap-2 justify-content-center">
                <a href="<?= htmlspecialchars($back_url) ?>" class="btn btn-primary rounded-pill px-4 fw-bold">
                    <i class="bi bi-check2-circle me-1"></i> Selesai &amp; Kembali
                </a>
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" onclick="document.getElementById('victoryOverlay').classList.remove('show')">
                    Lihat Ruang 3D
                </button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <script>
    const SIM_CFG = {
        misi: <?= json_encode([
            'id'           => (int)$misi['id'],
            'judul'        => $misi['judul'],
            'nama_mapel'   => $misi['nama_mapel'] ?: 'RUANG BELAJAR 3D',
            'tema_dunia'   => $misi['tema_dunia'] ?: 'kampus',
            'kkm'          => (int)$misi['kkm'],
            'waktu_menit'  => (int)$misi['waktu_menit'],
            'urutan_ketat' => (int)$misi['urutan_ketat'],
        ]) ?>,
        sesi: <?= json_encode($sesi ? [
            'id'             => (int)$sesi['id'],
            'target_selesai' => (int)$sesi['target_selesai'],
            'total_target'   => (int)$sesi['total_target'],
            'skor_otomatis'  => (float)$sesi['skor_otomatis'],
            'nilai_akhir'    => (float)$sesi['nilai_akhir'],
            'status'         => $sesi['status'],
            'waktu_mulai'    => $sesi['waktu_mulai'],
        ] : null) ?>,
        isPreview: <?= $is_preview ? 'true' : 'false' ?>,
        submitUrl: <?= json_encode(base_url('game3d/submit_pos')) ?>,
        finishUrl: <?= json_encode(base_url('game3d/selesai_sesi')) ?>,
        posList: <?= json_encode($pos_client) ?>
    };

    // ===== AUDIO SYNTH =====
    let soundOn = true, audioCtx = null;
    function playSfx(freqs, dur = 0.14, type = 'sine') {
        if (!soundOn) return;
        try {
            if (!audioCtx) audioCtx = new (window.AudioContext || window.webkitAudioContext)();
            if (audioCtx.state === 'suspended') audioCtx.resume();
            freqs.forEach((f, idx) => {
                const o = audioCtx.createOscillator(), g = audioCtx.createGain();
                o.type = type; o.frequency.value = f;
                g.gain.setValueAtTime(0.08, audioCtx.currentTime + idx * 0.08);
                g.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + idx * 0.08 + dur);
                o.connect(g); g.connect(audioCtx.destination);
                o.start(audioCtx.currentTime + idx * 0.08);
                o.stop(audioCtx.currentTime + idx * 0.08 + dur);
            });
        } catch (e) {}
    }
    function toggleSound() {
        soundOn = !soundOn;
        document.getElementById('iconSound').className = soundOn ? 'bi bi-volume-up-fill' : 'bi bi-volume-mute-fill text-secondary';
    }

    // ===== CLOCK HUD =====
    function updateClock() {
        const now = new Date();
        const days = ['MINGGU', 'SENIN', 'SELASA', 'RABU', 'KAMIS', 'JUMAT', 'SABTU'];
        const mons = ['JAN', 'FEB', 'MAR', 'APR', 'MEI', 'JUN', 'JUL', 'AGU', 'SEP', 'OKT', 'NOV', 'DES'];
        document.getElementById('hudClockTime').textContent = String(now.getHours()).padStart(2, '0') + '.' + String(now.getMinutes()).padStart(2, '0');
        document.getElementById('hudClockDate').textContent = `${days[now.getDay()]}, ${now.getDate()} ${mons[now.getMonth()]}`;
    }
    updateClock();
    setInterval(updateClock, 15000);

    // ===== STATE & UPGRADES =====
    let activePos = null;
    let selectedPG = '';
    let energyPct = 100;
    let spentXp = 0;
    let victoryShown = false;
    const upgrades = [
        { id: 'rak',   name: 'Rak Ensiklopedia 3D',  cost: 100, icon: 'bi-bookshelf',    desc: 'Menambah rak buku pintar berwarna di ruang belajar 3D', unlocked: false },
        { id: 'globe', name: 'Globe Hologram 3D',    cost: 150, icon: 'bi-globe-americas', desc: 'Menaruh globe dunia berputar bercahaya di atas meja', unlocked: false },
        { id: 'plant', name: 'Taman Indoor & Lampu', cost: 200, icon: 'bi-flower1',      desc: 'Menambah tanaman segar & lampu belajar hangat', unlocked: false },
        { id: 'trophy',name: 'Piala Prestasi Emas',  cost: 300, icon: 'bi-trophy-fill',  desc: 'Memajang piala juara kelas berkilau di lemari ruang 3D', unlocked: false },
    ];

    function escapeHtml(s) {
        return String(s ?? '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
    }

    function computeScore() {
        if (!SIM_CFG.isPreview && SIM_CFG.sesi) {
            return Number(SIM_CFG.sesi.nilai_akhir || SIM_CFG.sesi.skor_otomatis || 0);
        }
        let tot = 0, got = 0;
        SIM_CFG.posList.forEach(p => {
            tot += Math.max(1, Number(p.bobot_skor || 25));
            if (p.completed) got += Number(p.skor_diperoleh || 0);
        });
        return tot > 0 ? Math.round((got / tot) * 1000) / 10 : 0;
    }

    function computeTotalXp() {
        let xp = 0;
        SIM_CFG.posList.forEach(p => {
            if (p.completed) xp += p.is_benar ? 150 : 60;
        });
        return xp;
    }

    function getNextIncomplete() {
        return SIM_CFG.posList.find(p => !p.completed) || null;
    }

    function isPosLocked(pos) {
        if (SIM_CFG.misi.urutan_ketat !== 1 || pos.completed) return false;
        const next = getNextIncomplete();
        return next && next.id !== pos.id;
    }

    function renderPanelsAndHUD() {
        const total = SIM_CFG.posList.length;
        const doneList = SIM_CFG.posList.filter(p => p.completed);
        const doneCount = doneList.length;
        const score = computeScore();
        const xp = computeTotalXp();

        // Level & Task Progress
        const lvl = Math.min(10, 1 + doneCount);
        const pct = total > 0 ? Math.round((doneCount / total) * 100) : 0;
        document.getElementById('hudLevelNum').textContent = lvl;
        document.getElementById('hudTaskCount').textContent = `${doneCount}/${total} TARGET`;
        document.getElementById('hudLevelFill').style.width = pct + '%';

        // Score & XP
        document.getElementById('hudBigScore').textContent = 'NILAI ' + Math.round(score);
        document.getElementById('hudXpText').textContent = `${xp} XP`;

        // Bintang Penguasaan (0-5)
        const starCount = doneCount === 0 ? 1 : Math.max(1, Math.min(5, Math.round((score / 100) * 5)));
        document.getElementById('hudStars').textContent = '★'.repeat(starCount) + '☆'.repeat(5 - starCount);

        // Energi Fokus
        document.getElementById('hudEnergyPct').textContent = energyPct + '%';
        document.getElementById('hudEnergyFill').style.width = energyPct + '%';

        // Badge HP
        const rem = Math.max(0, total - doneCount);
        document.getElementById('phoneNotifCount').textContent = rem;

        // Left Panel: Target List
        const leftEl = document.getElementById('leftTargetList');
        let lHtml = '';
        SIM_CFG.posList.forEach(p => {
            const isAct = activePos && activePos.id === p.id;
            const locked = isPosLocked(p);
            const cls = p.completed ? 'done' : (isAct ? 'active' : '');
            const statusTxt = p.completed
                ? (p.is_benar ? `✓ Tuntas (+${p.skor_diperoleh})` : `• Selesai (0/${p.bobot_skor})`)
                : (locked ? '🔒 Terkunci (berurutan)' : (isAct ? '⚡ Sedang di meja' : 'Klik untuk panggil'));
            lHtml += `
                <div class="quest-card-item ${cls}" onclick="selectTargetById(${p.id})">
                    <div class="d-flex align-items-start gap-2">
                        <span class="quest-num-badge" style="background:${p.completed ? '#10b981' : (p.warna_marker || '#3b82f6')};">${p.completed ? '✓' : p.urutan}</span>
                        <div class="overflow-hidden flex-grow-1">
                            <div class="fw-bold small text-white text-truncate">${escapeHtml(p.judul_target)}</div>
                            <div style="font-size:0.68rem; color:#cbd5e1;" class="text-truncate">${escapeHtml(p.kompetensi || 'Target Pembelajaran')}</div>
                            <div class="d-flex justify-content-between align-items-center mt-1">
                                <span style="font-size:0.65rem; color:${p.completed ? '#86efac' : '#fde047'}; font-weight:700;">${statusTxt}</span>
                                <span class="badge bg-dark bg-opacity-50" style="font-size:0.6rem;">Bobot ${p.bobot_skor}</span>
                            </div>
                        </div>
                    </div>
                </div>`;
        });
        leftEl.innerHTML = lHtml;

        // Right Panel: Materi & Konsep Kunci dari target aktif / berikutnya
        const focusPos = activePos || getNextIncomplete() || SIM_CFG.posList[0];
        const rightEl = document.getElementById('rightMateriBox');
        if (focusPos) {
            rightEl.innerHTML = `
                <div class="p-2.5 rounded-3 mb-2" style="background:rgba(255,255,255,0.1); border:1px solid rgba(255,255,255,0.16);">
                    <div class="badge bg-warning text-dark rounded-pill mb-1" style="font-size:0.64rem;">TARGET #${focusPos.urutan}</div>
                    <div class="fw-bold small text-white">${escapeHtml(focusPos.judul_target)}</div>
                    ${focusPos.kompetensi ? `<div class="mt-1" style="font-size:0.72rem; color:#93c5fd;"><strong>TP:</strong> ${escapeHtml(focusPos.kompetensi)}</div>` : ''}
                </div>
                <div class="p-2.5 rounded-3" style="background:rgba(15,23,42,0.5); border:1px solid rgba(255,255,255,0.14);">
                    <div class="fw-bold mb-1" style="font-size:0.72rem; color:#fde047;"><i class="bi bi-lightbulb-fill me-1"></i> Ringkasan Materi</div>
                    <div style="font-size:0.78rem; color:#e2e8f0; white-space:pre-line; line-height:1.5;">
                        ${escapeHtml(focusPos.materi_ringkas || 'Perhatikan pertanyaan target dengan cermat lalu pilih atau tuliskan jawaban terbaikmu.')}
                    </div>
                </div>`;
        }
    }

    function togglePanel(side) {
        const el = document.getElementById(side === 'left' ? 'panelLeft' : 'panelRight');
        el.classList.toggle('collapsed');
    }
    function toggleBothPanels() {
        const pl = document.getElementById('panelLeft'), pr = document.getElementById('panelRight');
        const anyOpen = !pl.classList.contains('collapsed') || !pr.classList.contains('collapsed');
        pl.classList.toggle('collapsed', anyOpen);
        pr.classList.toggle('collapsed', anyOpen);
    }

    // Otomatis minimize panel samping pada layar HP kecil saat awal agar diorama 3D langsung terlihat lega
    if (window.innerWidth < 768) {
        document.getElementById('panelLeft').classList.add('collapsed');
        document.getElementById('panelRight').classList.add('collapsed');
    }

    // Timer
    if (SIM_CFG.misi.waktu_menit > 0 && !SIM_CFG.isPreview && SIM_CFG.sesi) {
        const startMs = new Date(SIM_CFG.sesi.waktu_mulai.replace(' ', 'T')).getTime();
        const endMs = startMs + (SIM_CFG.misi.waktu_menit * 60 * 1000);
        const tEl = document.getElementById('hudTimer');
        const tInt = setInterval(() => {
            if (victoryShown) { clearInterval(tInt); return; }
            const rem = Math.max(0, Math.floor((endMs - Date.now()) / 1000));
            if (tEl) tEl.textContent = String(Math.floor(rem / 60)).padStart(2, '0') + ':' + String(rem % 60).padStart(2, '0');
            if (rem <= 0) { clearInterval(tInt); finishSession(true); }
        }, 1000);
    }

    // =========================================================================
    // THREE.JS ISOMETRIC 3D DIORAMA ENGINE (RUANG BELAJAR & NPC PEMBAWA TARGET)
    // =========================================================================
    let scene, camera, renderer;
    let studentHost, hostHead;
    let visitorGroup, visitorLegL, visitorLegR, visitorArmL, visitorArmR, visitorShirtMat, visitorExclaim;
    let upgradeMeshes = {};
    let particles = [];
    let globeMesh = null;
    let camYaw = 0.68, camPitch = 0.62, camDist = 23.5;

    // Visitor Animation State Machine: idle | entering | waiting | celebrating | leaving
    const visitor = { state: 'idle', x: -12, z: 7.5, targetX: 0, targetZ: 3.1, walkPhase: 0, timer: 0, pendingPos: null };

    function makeSignTexture(topTxt, mainTxt, bgColor, borderColor) {
        const c = document.createElement('canvas');
        c.width = 512; c.height = 160;
        const ctx = c.getContext('2d');
        ctx.fillStyle = bgColor;
        ctx.fillRect(0, 0, 512, 160);
        ctx.strokeStyle = borderColor;
        ctx.lineWidth = 10;
        ctx.strokeRect(8, 8, 496, 144);
        ctx.fillStyle = '#fef08a';
        ctx.font = 'bold 26px Inter, sans-serif';
        ctx.textAlign = 'center';
        ctx.fillText(topTxt.toUpperCase().slice(0, 26), 256, 52);
        ctx.fillStyle = '#ffffff';
        ctx.font = '900 38px Inter, sans-serif';
        ctx.fillText(mainTxt.toUpperCase().slice(0, 20), 256, 114);
        return new THREE.CanvasTexture(c);
    }

    function createCharacter3D(shirtColor, pantsColor, hairColor) {
        const g = new THREE.Group();
        const legGeo = new THREE.BoxGeometry(0.28, 0.72, 0.28);
        const legMat = new THREE.MeshLambertMaterial({ color: pantsColor });
        const lL = new THREE.Mesh(legGeo, legMat); lL.position.set(-0.2, 0.36, 0); lL.castShadow = true;
        const lR = new THREE.Mesh(legGeo, legMat); lR.position.set(0.2, 0.36, 0); lR.castShadow = true;
        g.add(lL, lR);

        const shirtMat = new THREE.MeshLambertMaterial({ color: shirtColor });
        const body = new THREE.Mesh(new THREE.BoxGeometry(0.76, 0.88, 0.44), shirtMat);
        body.position.y = 1.16; body.castShadow = true; g.add(body);

        const armGeo = new THREE.BoxGeometry(0.22, 0.68, 0.22);
        const aL = new THREE.Mesh(armGeo, shirtMat); aL.position.set(-0.5, 1.15, 0); aL.castShadow = true;
        const aR = new THREE.Mesh(armGeo, shirtMat); aR.position.set(0.5, 1.15, 0); aR.castShadow = true;
        g.add(aL, aR);

        const head = new THREE.Mesh(new THREE.BoxGeometry(0.58, 0.58, 0.58), new THREE.MeshLambertMaterial({ color: 0xfed7aa }));
        head.position.y = 1.92; head.castShadow = true; g.add(head);

        const hair = new THREE.Mesh(new THREE.BoxGeometry(0.62, 0.22, 0.62), new THREE.MeshLambertMaterial({ color: hairColor }));
        hair.position.set(0, 2.22, -0.02); g.add(hair);

        const eyeM = new THREE.MeshBasicMaterial({ color: 0x0f172a });
        const e1 = new THREE.Mesh(new THREE.BoxGeometry(0.08, 0.08, 0.05), eyeM); e1.position.set(-0.14, 1.94, 0.29);
        const e2 = e1.clone(); e2.position.x = 0.14;
        g.add(e1, e2);

        return { group: g, legL: lL, legR: lR, armL: aL, armR: aR, head, shirtMat };
    }

    function initDiorama3D() {
        if (typeof THREE === 'undefined') return;
        const wrap = document.getElementById('dioramaCanvas');
        try {
            renderer = new THREE.WebGLRenderer({ antialias: true, powerPreference: 'high-performance' });
        } catch (e) { return; }
        renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
        renderer.setSize(window.innerWidth, window.innerHeight);
        renderer.shadowMap.enabled = true;
        renderer.shadowMap.type = THREE.PCFSoftShadowMap;
        wrap.appendChild(renderer.domElement);

        scene = new THREE.Scene();
        camera = new THREE.PerspectiveCamera(36, window.innerWidth / window.innerHeight, 0.5, 180);

        const tema = SIM_CFG.misi.tema_dunia;
        const palette = {
            kampus:  { bg: 0xcbd5e1, roof: 0xea580c, wall: 0xfef3c7, floor: 0xfde68a, yard: 0x86efac, accent: 0x2563eb },
            pulau:   { bg: 0x7dd3fc, roof: 0x0284c7, wall: 0xfffbeb, floor: 0xfef3c7, yard: 0xfde68a, accent: 0x0ea5e9 },
            lab:     { bg: 0x0f172a, roof: 0x4f46e5, wall: 0x1e293b, floor: 0x334155, yard: 0x1e293b, accent: 0x38bdf8 },
            angkasa: { bg: 0x030712, roof: 0x7c3aed, wall: 0x1f2937, floor: 0x374151, yard: 0x111827, accent: 0xa855f7 },
        }[tema] || { bg: 0xcbd5e1, roof: 0xea580c, wall: 0xfef3c7, floor: 0xfde68a, yard: 0x86efac, accent: 0x2563eb };

        scene.background = new THREE.Color(palette.bg);
        scene.fog = new THREE.Fog(palette.bg, 38, 95);

        // Pencahayaan hangat ala diorama
        scene.add(new THREE.HemisphereLight(0xfffbeb, 0x334155, 0.78));
        const sun = new THREE.DirectionalLight(0xfff7ed, 1.0);
        sun.position.set(16, 26, 18);
        sun.castShadow = true;
        sun.shadow.mapSize.width = 1024; sun.shadow.mapSize.height = 1024;
        sun.shadow.camera.left = -20; sun.shadow.camera.right = 20;
        sun.shadow.camera.top = 20; sun.shadow.camera.bottom = -20;
        scene.add(sun);

        const warmLamp = new THREE.PointLight(0xfde68a, 0.85, 18);
        warmLamp.position.set(0, 4.4, -0.5);
        scene.add(warmLamp);

        // 1. Halaman, Trotoar & Jalan Kampus
        const yard = new THREE.Mesh(new THREE.BoxGeometry(46, 0.8, 46), new THREE.MeshLambertMaterial({ color: palette.yard }));
        yard.position.y = -0.45; yard.receiveShadow = true; scene.add(yard);

        const sidewalk = new THREE.Mesh(new THREE.BoxGeometry(40, 0.14, 5.2), new THREE.MeshLambertMaterial({ color: 0xe2e8f0 }));
        sidewalk.position.set(0, 0.02, 7.6); sidewalk.receiveShadow = true; scene.add(sidewalk);

        const road = new THREE.Mesh(new THREE.BoxGeometry(46, 0.08, 7), new THREE.MeshLambertMaterial({ color: 0x334155 }));
        road.position.set(0, -0.02, 13.5); road.receiveShadow = true; scene.add(road);

        // 2. Lantai Ruang Belajar (Terbuka di depan agar isi terlihat jelas dari sudut isometrik)
        const roomFloor = new THREE.Mesh(new THREE.BoxGeometry(11.6, 0.25, 8.6), new THREE.MeshLambertMaterial({ color: palette.floor }));
        roomFloor.position.set(0, 0.12, -1.2); roomFloor.receiveShadow = true; scene.add(roomFloor);

        // Dinding belakang & kiri
        const wallMat = new THREE.MeshLambertMaterial({ color: palette.wall });
        const backWall = new THREE.Mesh(new THREE.BoxGeometry(11.6, 5.4, 0.35), wallMat);
        backWall.position.set(0, 2.8, -5.4); backWall.receiveShadow = true; backWall.castShadow = true; scene.add(backWall);

        const leftWall = new THREE.Mesh(new THREE.BoxGeometry(0.35, 5.4, 8.6), wallMat);
        leftWall.position.set(-5.7, 2.8, -1.2); leftWall.receiveShadow = true; leftWall.castShadow = true; scene.add(leftWall);

        // Pilar sudut kanan depan
        const pillarMat = new THREE.MeshLambertMaterial({ color: 0x92400e });
        const pRight = new THREE.Mesh(new THREE.BoxGeometry(0.45, 5.2, 0.45), pillarMat);
        pRight.position.set(5.5, 2.7, 2.8); pRight.castShadow = true; scene.add(pRight);
        const pLeft = pRight.clone(); pLeft.position.set(-5.5, 2.7, 2.8); scene.add(pLeft);

        // Atap Genteng Miring (cutaway depan agar interior selalu tampak terang & jelas)
        const roof = new THREE.Mesh(new THREE.BoxGeometry(13.2, 0.55, 6.4), new THREE.MeshLambertMaterial({ color: palette.roof }));
        roof.position.set(0, 5.95, -2.5);
        roof.rotation.x = 0.24;
        roof.castShadow = true;
        scene.add(roof);

        // Kanopi & Papan Nama Ruang Belajar 3D (ala papan nama di gambar)
        const signTex = makeSignTexture('SIMULATOR BELAJAR 3D', SIM_CFG.misi.nama_mapel, '#b91c1c', '#fef08a');
        const signBoard = new THREE.Mesh(
            new THREE.BoxGeometry(5.6, 1.55, 0.22),
            new THREE.MeshLambertMaterial({ map: signTex })
        );
        signBoard.position.set(0, 5.45, 2.95);
        signBoard.rotation.x = -0.14;
        signBoard.castShadow = true;
        scene.add(signBoard);

        // 3. Perabot Belajar Interior: Meja Konsultasi Utama, Papan Tulis, Rak Buku
        const deskWood = new THREE.MeshLambertMaterial({ color: 0x9a5b25 });
        const deskTop = new THREE.Mesh(new THREE.BoxGeometry(5.6, 0.22, 1.75), new THREE.MeshLambertMaterial({ color: 0xd97706 }));
        deskTop.position.set(0, 1.48, 0.9); deskTop.castShadow = true; deskTop.receiveShadow = true; scene.add(deskTop);

        const deskBody = new THREE.Mesh(new THREE.BoxGeometry(5.3, 1.35, 1.45), deskWood);
        deskBody.position.set(0, 0.78, 0.9); deskBody.castShadow = true; scene.add(deskBody);

        // Poster depan meja (Identitas Belajar, bukan jualan)
        const frontPosterTex = makeSignTexture('TARGET BELAJAR', 'SASTI EDUQUEST', '#1d4ed8', '#93c5fd');
        const frontPoster = new THREE.Mesh(
            new THREE.PlaneGeometry(3.4, 1.05),
            new THREE.MeshBasicMaterial({ map: frontPosterTex })
        );
        frontPoster.position.set(0, 0.84, 1.64);
        scene.add(frontPoster);

        // Buku & Tablet di atas meja
        const book1 = new THREE.Mesh(new THREE.BoxGeometry(0.85, 0.16, 0.62), new THREE.MeshLambertMaterial({ color: 0x2563eb }));
        book1.position.set(-1.6, 1.67, 0.9); book1.rotation.y = 0.2; scene.add(book1);
        const book2 = new THREE.Mesh(new THREE.BoxGeometry(0.75, 0.12, 0.54), new THREE.MeshLambertMaterial({ color: 0x10b981 }));
        book2.position.set(-1.55, 1.81, 0.92); book2.rotation.y = -0.15; scene.add(book2);

        const laptopBase = new THREE.Mesh(new THREE.BoxGeometry(0.95, 0.08, 0.68), new THREE.MeshLambertMaterial({ color: 0x334155 }));
        laptopBase.position.set(1.3, 1.63, 0.85); scene.add(laptopBase);
        const laptopScr = new THREE.Mesh(new THREE.BoxGeometry(0.95, 0.65, 0.06), new THREE.MeshBasicMaterial({ color: 0x38bdf8 }));
        laptopScr.position.set(1.3, 1.96, 0.54); laptopScr.rotation.x = -0.2; scene.add(laptopScr);

        // Papan Tulis Kelas di dinding belakang
        const boardFrame = new THREE.Mesh(new THREE.BoxGeometry(4.8, 2.2, 0.15), new THREE.MeshLambertMaterial({ color: 0x78350f }));
        boardFrame.position.set(1.2, 3.1, -5.15); scene.add(boardFrame);
        const boardGreen = new THREE.Mesh(new THREE.BoxGeometry(4.45, 1.9, 0.18), new THREE.MeshLambertMaterial({ color: 0x14532d }));
        boardGreen.position.set(1.2, 3.1, -5.13); scene.add(boardGreen);

        // Rak Buku Dasar di dinding belakang kiri
        const shelfBase = new THREE.Mesh(new THREE.BoxGeometry(2.6, 3.6, 0.75), new THREE.MeshLambertMaterial({ color: 0x78350f }));
        shelfBase.position.set(-3.4, 2.0, -4.8); shelfBase.castShadow = true; scene.add(shelfBase);
        const bookColors = [0xef4444, 0x3b82f6, 0xf59e0b, 0x10b981, 0x8b5cf6];
        for (let r = 0; r < 3; r++) {
            for (let c = 0; c < 5; c++) {
                const bk = new THREE.Mesh(
                    new THREE.BoxGeometry(0.38, 0.62, 0.45),
                    new THREE.MeshLambertMaterial({ color: bookColors[(r + c) % bookColors.length] })
                );
                bk.position.set(-4.2 + c * 0.42, 1.05 + r * 0.95, -4.55);
                scene.add(bk);
            }
        }

        // Pohon hias di luar bangunan
        [[-8.5, -1], [-9.2, 4.2], [8.8, -1.5], [9.4, 3.8]].forEach(([tx, tz]) => {
            const tr = new THREE.Group();
            const st = new THREE.Mesh(new THREE.CylinderGeometry(0.28, 0.38, 2.0, 6), new THREE.MeshLambertMaterial({ color: 0x78350f }));
            st.position.y = 1.0; st.castShadow = true; tr.add(st);
            const lf = new THREE.Mesh(new THREE.DodecahedronGeometry(1.65, 0), new THREE.MeshLambertMaterial({ color: 0x16a34a }));
            lf.position.y = 2.8; lf.castShadow = true; tr.add(lf);
            tr.position.set(tx, 0, tz);
            scene.add(tr);
        });

        // 4. Karakter Siswa Tuan Rumah (duduk/berdiri di belakang meja belajar)
        const hostChar = createCharacter3D(0x2563eb, 0x1e293b, 0x0f172a);
        studentHost = hostChar.group;
        hostHead = hostChar.head;
        studentHost.position.set(0, 0.25, -0.75);
        scene.add(studentHost);

        // 5. Karakter NPC Pembawa Target Pembelajaran (berjalan masuk dari trotoar)
        const visChar = createCharacter3D(0x10b981, 0x334155, 0x451a03);
        visitorGroup = visChar.group;
        visitorLegL = visChar.legL; visitorLegR = visChar.legR;
        visitorArmL = visChar.armL; visitorArmR = visChar.armR;
        visitorShirtMat = visChar.shirtMat;

        // Penanda tanda seru bercahaya di atas kepala NPC
        visitorExclaim = new THREE.Mesh(
            new THREE.OctahedronGeometry(0.32, 0),
            new THREE.MeshBasicMaterial({ color: 0xfacc15 })
        );
        visitorExclaim.position.y = 2.95;
        visitorGroup.add(visitorExclaim);
        visitorGroup.position.set(visitor.x, 0.1, visitor.z);
        scene.add(visitorGroup);

        // 6. Objek Upgrade Ruang Belajar 3D (tersembunyi sampai di-unlock dengan XP!)
        buildUpgradeObjects();

        // Interaksi Drag Kamera Ringan (untuk memutar diorama sedikit)
        const dom = renderer.domElement;
        let dragging = false, lastX = 0, lastY = 0;
        dom.addEventListener('pointerdown', e => { dragging = true; lastX = e.clientX; lastY = e.clientY; });
        window.addEventListener('pointermove', e => {
            if (!dragging) return;
            camYaw = Math.max(-0.2, Math.min(1.35, camYaw - (e.clientX - lastX) * 0.004));
            camPitch = Math.max(0.36, Math.min(0.95, camPitch + (e.clientY - lastY) * 0.004));
            lastX = e.clientX; lastY = e.clientY;
        });
        window.addEventListener('pointerup', () => { dragging = false; });

        window.addEventListener('resize', () => {
            camera.aspect = window.innerWidth / window.innerHeight;
            camera.updateProjectionMatrix();
            renderer.setSize(window.innerWidth, window.innerHeight);
        });

        animateDiorama();
    }

    function buildUpgradeObjects() {
        // Upgrade 1: Rak Ensiklopedia Kiri
        const gRak = new THREE.Group();
        const rFrame = new THREE.Mesh(new THREE.BoxGeometry(0.7, 3.2, 3.2), new THREE.MeshLambertMaterial({ color: 0x0f766e }));
        rFrame.position.set(-5.15, 1.85, -0.6); rFrame.castShadow = true; gRak.add(rFrame);
        for (let i = 0; i < 6; i++) {
            const bk = new THREE.Mesh(new THREE.BoxGeometry(0.5, 0.55, 0.35), new THREE.MeshLambertMaterial({ color: i % 2 ? 0xf59e0b : 0x38bdf8 }));
            bk.position.set(-4.95, 1.3 + (i % 2) * 1.1, -1.7 + i * 0.45); gRak.add(bk);
        }
        gRak.visible = false;
        scene.add(gRak);
        upgradeMeshes.rak = gRak;

        // Upgrade 2: Globe Hologram Berputar di Meja
        const gGlobe = new THREE.Group();
        const stand = new THREE.Mesh(new THREE.CylinderGeometry(0.28, 0.36, 0.16, 12), new THREE.MeshLambertMaterial({ color: 0x334155 }));
        stand.position.set(-0.2, 1.66, 0.9); gGlobe.add(stand);
        globeMesh = new THREE.Mesh(
            new THREE.SphereGeometry(0.42, 16, 16),
            new THREE.MeshStandardMaterial({ color: 0x38bdf8, emissive: 0x0284c7, emissiveIntensity: 0.45, roughness: 0.25 })
        );
        globeMesh.position.set(-0.2, 2.24, 0.9); gGlobe.add(globeMesh);
        gGlobe.visible = false;
        scene.add(gGlobe);
        upgradeMeshes.globe = gGlobe;

        // Upgrade 3: Tanaman Indoor & Lampu Hangat
        const gPlant = new THREE.Group();
        const pot = new THREE.Mesh(new THREE.CylinderGeometry(0.45, 0.32, 0.65, 10), new THREE.MeshLambertMaterial({ color: 0xb45309 }));
        pot.position.set(4.6, 0.55, -4.2); gPlant.add(pot);
        const leaf = new THREE.Mesh(new THREE.DodecahedronGeometry(0.85, 0), new THREE.MeshLambertMaterial({ color: 0x22c55e }));
        leaf.position.set(4.6, 1.45, -4.2); gPlant.add(leaf);
        const lamp = new THREE.PointLight(0xfef08a, 0.7, 14);
        lamp.position.set(4.2, 3.2, -3.5); gPlant.add(lamp);
        gPlant.visible = false;
        scene.add(gPlant);
        upgradeMeshes.plant = gPlant;

        // Upgrade 4: Piala Prestasi Emas
        const gTrophy = new THREE.Group();
        const ped = new THREE.Mesh(new THREE.BoxGeometry(1.1, 1.4, 1.1), new THREE.MeshLambertMaterial({ color: 0x1e293b }));
        ped.position.set(4.5, 0.95, -1.2); gTrophy.add(ped);
        const cup = new THREE.Mesh(
            new THREE.CylinderGeometry(0.45, 0.22, 0.75, 12),
            new THREE.MeshStandardMaterial({ color: 0xfacc15, emissive: 0xd97706, emissiveIntensity: 0.35, metalness: 0.7, roughness: 0.2 })
        );
        cup.position.set(4.5, 2.05, -1.2); gTrophy.add(cup);
        gTrophy.visible = false;
        scene.add(gTrophy);
        upgradeMeshes.trophy = gTrophy;
    }

    function spawnBurst(x, y, z, colorHex) {
        const geo = new THREE.SphereGeometry(0.14, 6, 6);
        for (let i = 0; i < 20; i++) {
            const mat = new THREE.MeshBasicMaterial({ color: i % 2 === 0 ? colorHex : 0xfacc15, transparent: true, opacity: 1 });
            const m = new THREE.Mesh(geo, mat);
            m.position.set(x, y, z);
            const ang = Math.random() * Math.PI * 2;
            const spd = 1.8 + Math.random() * 3.5;
            scene.add(m);
            particles.push({ mesh: m, vx: Math.cos(ang) * spd, vy: 3.5 + Math.random() * 3.5, vz: Math.sin(ang) * spd, life: 1.0 });
        }
    }

    let prevT = performance.now();
    function animateDiorama() {
        requestAnimationFrame(animateDiorama);
        const now = performance.now();
        const dt = Math.min(0.05, (now - prevT) / 1000);
        prevT = now;
        const el = now * 0.001;

        // Host idle animation
        if (studentHost) {
            studentHost.position.y = 0.25 + Math.sin(el * 2.2) * 0.04;
            hostHead.rotation.y = Math.sin(el * 1.1) * 0.18;
        }
        if (globeMesh && upgradeMeshes.globe && upgradeMeshes.globe.visible) {
            globeMesh.rotation.y += dt * 1.4;
        }

        // Visitor NPC state machine
        if (visitorGroup) {
            if (visitor.state === 'entering') {
                const dx = visitor.targetX - visitor.x;
                const dz = visitor.targetZ - visitor.z;
                const d = Math.hypot(dx, dz);
                if (d > 0.2) {
                    const spd = 6.2;
                    visitor.x += (dx / d) * spd * dt;
                    visitor.z += (dz / d) * spd * dt;
                    visitorGroup.rotation.y = Math.atan2(dx, dz);
                    visitor.walkPhase += dt * 11;
                    const sw = Math.sin(visitor.walkPhase) * 0.5;
                    visitorLegL.rotation.x = sw; visitorLegR.rotation.x = -sw;
                    visitorArmL.rotation.x = -sw; visitorArmR.rotation.x = sw;
                } else {
                    visitor.state = 'waiting';
                    visitorGroup.rotation.y = Math.PI; // Menghadap ke meja siswa
                    visitorLegL.rotation.x = visitorLegR.rotation.x = 0;
                    visitorArmL.rotation.x = visitorArmR.rotation.x = 0;
                    if (visitor.pendingPos) {
                        openWorkbenchFor(visitor.pendingPos);
                    }
                }
            } else if (visitor.state === 'waiting') {
                visitorExclaim.visible = true;
                visitorExclaim.rotation.y += dt * 2.5;
                visitorExclaim.position.y = 2.95 + Math.sin(el * 4) * 0.16;
            } else if (visitor.state === 'celebrating') {
                visitorExclaim.visible = false;
                visitor.timer -= dt;
                visitorGroup.position.y = 0.1 + Math.abs(Math.sin(el * 12)) * 0.55;
                if (visitor.timer <= 0) {
                    visitorGroup.position.y = 0.1;
                    visitor.state = 'leaving';
                }
            } else if (visitor.state === 'leaving') {
                const dx = 13 - visitor.x;
                const dz = 7.5 - visitor.z;
                const d = Math.hypot(dx, dz);
                if (d > 0.3) {
                    const spd = 6.8;
                    visitor.x += (dx / d) * spd * dt;
                    visitor.z += (dz / d) * spd * dt;
                    visitorGroup.rotation.y = Math.atan2(dx, dz);
                    visitor.walkPhase += dt * 11;
                    const sw = Math.sin(visitor.walkPhase) * 0.5;
                    visitorLegL.rotation.x = sw; visitorLegR.rotation.x = -sw;
                } else {
                    visitor.state = 'idle';
                    visitor.x = -12; visitor.z = 7.5;
                }
            } else {
                visitorExclaim.visible = false;
            }
            visitorGroup.position.x = visitor.x;
            visitorGroup.position.z = visitor.z;
        }

        // Partikel perayaan
        for (let i = particles.length - 1; i >= 0; i--) {
            const pt = particles[i];
            pt.life -= dt * 0.9;
            if (pt.life <= 0) { scene.remove(pt.mesh); particles.splice(i, 1); }
            else {
                pt.vy -= 9 * dt;
                pt.mesh.position.x += pt.vx * dt;
                pt.mesh.position.y += pt.vy * dt;
                pt.mesh.position.z += pt.vz * dt;
                pt.mesh.material.opacity = pt.life;
            }
        }

        // Kamera Isometrik Halus
        const cx = Math.sin(camYaw) * Math.cos(camPitch) * camDist;
        const cy = Math.sin(camPitch) * camDist + 1.5;
        const cz = Math.cos(camYaw) * Math.cos(camPitch) * camDist + 1.0;
        camera.position.lerp(new THREE.Vector3(cx, cy, cz), Math.min(1, dt * 6));
        camera.lookAt(0, 1.5, 0.2);

        renderer.render(scene, camera);
    }

    // =========================================================================
    // ALUR TARGET PEMBELAJARAN & NPC INTERAKSI
    // =========================================================================
    function summonTarget(pos) {
        if (!pos) return;
        if (isPosLocked(pos)) {
            playSfx([240, 190], 0.14, 'sawtooth');
            alert('Misi ini berurutan. Selesaikan target sebelumnya terlebih dahulu!');
            return;
        }
        activePos = pos;
        closeWorkbench();
        renderPanelsAndHUD();

        const sticky = document.getElementById('stickyStatus');
        sticky.textContent = `Target #${pos.urutan} datang ke meja...`;
        playSfx([440, 554], 0.1);

        if (visitorShirtMat) {
            visitorShirtMat.color.set(pos.warna_marker || '#10b981');
        }
        visitor.pendingPos = pos;
        if (visitor.state === 'waiting') {
            openWorkbenchFor(pos);
        } else {
            visitor.x = -11.5; visitor.z = 7.5;
            visitor.state = 'entering';
        }
    }

    function selectTargetById(posId) {
        const pos = SIM_CFG.posList.find(p => p.id === posId);
        if (!pos) return;
        summonTarget(pos);
    }

    function summonNextTarget() {
        const next = getNextIncomplete();
        if (!next) {
            document.getElementById('stickyStatus').textContent = 'Semua Target Pembelajaran Tuntas!';
            showVictoryOverlay();
            return;
        }
        summonTarget(next);
    }

    function openWorkbenchFor(pos) {
        activePos = pos;
        selectedPG = pos.jawaban_siswa || '';
        document.getElementById('stickyStatus').textContent = `Target #${pos.urutan}: ${pos.judul_target}`;
        renderPanelsAndHUD();

        document.getElementById('wbBadge').textContent = `TARGET #${pos.urutan} • BOBOT ${pos.bobot_skor}`;
        document.getElementById('wbTitle').textContent = pos.judul_target;
        document.getElementById('wbKompetensi').textContent = pos.kompetensi || '';
        document.getElementById('wbHeader').style.background = `linear-gradient(135deg, #0f172a, ${pos.warna_marker || '#4f46e5'})`;
        document.getElementById('wbQuestion').textContent = pos.pertanyaan || 'Selesaikan target pembelajaran ini.';

        const hint = document.getElementById('wbPreviewHint');
        if (SIM_CFG.isPreview && pos.preview_key) {
            hint.classList.remove('d-none');
            hint.innerHTML = '<i class="bi bi-key-fill me-1"></i> <strong>Kunci Pratinjau Guru:</strong> ' + escapeHtml(pos.preview_key);
        } else {
            hint.classList.add('d-none');
        }

        const area = document.getElementById('wbInputArea');
        const dis = pos.completed ? 'disabled' : '';
        if (pos.tipe_tantangan === 'pilihan_ganda') {
            let html = '<div class="row g-2">';
            ['A', 'B', 'C', 'D'].forEach(k => {
                const txt = pos.opsi ? (pos.opsi[k] || '') : '';
                if (!txt) return;
                const sel = selectedPG.toUpperCase() === k ? 'selected' : '';
                html += `<div class="col-md-6"><button type="button" class="challenge-choice ${sel}" ${dis} onclick="pickChoice('${k}', this)">
                    <span class="challenge-choice-key">${k}</span><span>${escapeHtml(txt)}</span></button></div>`;
            });
            html += '</div>';
            area.innerHTML = html;
        } else if (pos.tipe_tantangan === 'isian_singkat') {
            area.innerHTML = `<input type="text" id="wbTextInput" class="form-control rounded-3" ${dis} value="${escapeHtml(pos.jawaban_siswa || '')}" placeholder="Ketik jawaban singkatmu di sini...">`;
        } else {
            const ph = pos.tipe_tantangan === 'studi_kasus' ? 'Tuliskan analisis & solusi konkretmu (min. 15 karakter)...' : 'Tuliskan refleksi singkat pemahamanmu...';
            area.innerHTML = `<textarea id="wbTextInput" rows="3" class="form-control rounded-3" ${dis} placeholder="${ph}">${escapeHtml(pos.jawaban_siswa || '')}</textarea>`;
        }

        const fb = document.getElementById('wbFeedback');
        const btnSub = document.getElementById('wbSubmitBtn');
        const btnNext = document.getElementById('wbNextBtn');
        if (pos.completed) {
            btnSub.classList.add('d-none');
            btnNext.classList.remove('d-none');
            showWorkbenchFeedback(pos.is_benar, pos.skor_diperoleh, pos.bobot_skor, pos.pembahasan);
        } else {
            btnSub.classList.remove('d-none');
            btnSub.disabled = false;
            btnSub.innerHTML = '<i class="bi bi-send-check-fill me-1"></i> Jawab Target';
            btnNext.classList.add('d-none');
            fb.classList.add('d-none');
        }

        document.getElementById('challengeWorkbench').classList.add('open');
    }

    function closeWorkbench() {
        document.getElementById('challengeWorkbench').classList.remove('open');
    }

    function pickChoice(letter, el) {
        selectedPG = letter;
        document.querySelectorAll('#wbInputArea .challenge-choice').forEach(b => b.classList.remove('selected'));
        el.classList.add('selected');
    }

    function showWorkbenchFeedback(isBenar, skor, maks, pembahasan) {
        const fb = document.getElementById('wbFeedback');
        fb.classList.remove('d-none');
        fb.className = 'rounded-3 p-2.5 small mt-2 ' + (isBenar ? 'bg-success bg-opacity-10 border border-success-subtle text-success-emphasis' : 'bg-danger bg-opacity-10 border border-danger-subtle text-danger-emphasis');
        fb.innerHTML = `
            <div class="fw-bold"><i class="bi ${isBenar ? 'bi-check-circle-fill text-success' : 'bi-x-circle-fill text-danger'} me-1"></i>
            ${isBenar ? `Target Tuntas! (+${skor}/${maks} poin & +150 XP)` : `Belum Tepat (0/${maks} poin & +60 XP belajar)`}</div>
            ${pembahasan ? `<div class="text-dark mt-1">${escapeHtml(pembahasan)}</div>` : ''}`;
    }

    async function submitActiveTarget() {
        if (!activePos) return;
        let jawaban = '';
        if (activePos.tipe_tantangan === 'pilihan_ganda') {
            jawaban = selectedPG;
            if (!jawaban) { alert('Pilih jawaban A, B, C, atau D terlebih dahulu.'); return; }
        } else {
            const inp = document.getElementById('wbTextInput');
            jawaban = inp ? inp.value.trim() : '';
            if (jawaban.length < 2) { alert('Tulis jawabanmu terlebih dahulu.'); return; }
        }

        const btnSub = document.getElementById('wbSubmitBtn');
        btnSub.disabled = true;
        btnSub.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Menilai...';

        let isBenar = false, skor = 0, pembahasan = activePos.pembahasan || '';
        if (SIM_CFG.isPreview) {
            if (activePos.tipe_tantangan === 'pilihan_ganda') {
                isBenar = jawaban.toUpperCase() === (activePos.preview_key || '').toUpperCase();
            } else if (activePos.tipe_tantangan === 'isian_singkat') {
                const keys = (activePos.preview_key || '').toLowerCase().split(',').map(s => s.trim()).filter(Boolean);
                const low = jawaban.toLowerCase();
                isBenar = keys.some(k => low === k || (k.length >= 4 && low.includes(k)));
            } else {
                isBenar = true;
            }
            skor = isBenar ? Number(activePos.bobot_skor) : 0;
        } else {
            try {
                const fd = new FormData();
                fd.append('sesi_id', SIM_CFG.sesi.id);
                fd.append('pos_id', activePos.id);
                fd.append('jawaban', jawaban);
                const res = await fetch(SIM_CFG.submitUrl, { method: 'POST', body: fd });
                const json = await res.json();
                if (!json.ok) {
                    alert(json.message || 'Gagal menyimpan jawaban.');
                    btnSub.disabled = false;
                    btnSub.innerHTML = '<i class="bi bi-send-check-fill me-1"></i> Jawab Target';
                    return;
                }
                isBenar = !!json.is_benar;
                skor = Number(json.skor_diperoleh || 0);
                pembahasan = json.pembahasan || '';
                if (json.sesi) SIM_CFG.sesi = json.sesi;
            } catch (e) {
                alert('Koneksi bermasalah. Coba kirim ulang.');
                btnSub.disabled = false;
                btnSub.innerHTML = '<i class="bi bi-send-check-fill me-1"></i> Jawab Target';
                return;
            }
        }

        activePos.completed = true;
        activePos.is_benar = isBenar;
        activePos.skor_diperoleh = skor;
        activePos.jawaban_siswa = jawaban;
        activePos.pembahasan = pembahasan;
        if (!isBenar) energyPct = Math.max(40, energyPct - 10);

        playSfx(isBenar ? [523, 659, 784] : [260, 210], 0.16);
        spawnBurst(0, 2.5, 2.6, isBenar ? 0x10b981 : 0xf59e0b);
        visitor.state = 'celebrating';
        visitor.timer = 1.1;

        showWorkbenchFeedback(isBenar, skor, activePos.bobot_skor, pembahasan);
        btnSub.classList.add('d-none');
        const btnNext = document.getElementById('wbNextBtn');
        const allDone = !getNextIncomplete();
        btnNext.innerHTML = allDone ? '<i class="bi bi-trophy-fill me-1"></i> Lihat Nilai Akhir' : 'Target Berikutnya <i class="bi bi-arrow-right ms-1"></i>';
        btnNext.classList.remove('d-none');

        renderPanelsAndHUD();
    }

    // ===== MODALS: HP, MATERI, UPGRADE, BUKU NILAI =====
    function openPhoneModal() {
        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalPhone')).show();
    }

    function openMateriModal() {
        let html = '<div class="d-flex flex-column gap-3">';
        SIM_CFG.posList.forEach(p => {
            html += `
                <div class="border rounded-3 p-3 bg-light">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="fw-bold text-dark">Target #${p.urutan}: ${escapeHtml(p.judul_target)}</span>
                        <span class="badge ${p.completed ? 'bg-success' : 'bg-secondary'}">${p.completed ? 'Selesai' : 'Belum'}</span>
                    </div>
                    ${p.kompetensi ? `<div class="small text-primary mb-2"><strong>Indikator:</strong> ${escapeHtml(p.kompetensi)}</div>` : ''}
                    <div class="small text-dark" style="white-space:pre-line;">${escapeHtml(p.materi_ringkas || 'Tidak ada catatan materi tambahan.')}</div>
                </div>`;
        });
        html += '</div>';
        document.getElementById('modalMateriAllBody').innerHTML = html;
        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalMateriAll')).show();
    }

    function openUpgradeModal() {
        const avail = Math.max(0, computeTotalXp() - spentXp);
        document.getElementById('upgradeXpAvail').textContent = avail + ' XP';
        let html = '';
        upgrades.forEach(u => {
            const canBuy = !u.unlocked && avail >= u.cost;
            html += `
                <div class="border rounded-3 p-3 d-flex align-items-center justify-content-between gap-2 ${u.unlocked ? 'bg-success bg-opacity-10 border-success-subtle' : ''}">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-3 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width:42px;height:42px;">
                            <i class="bi ${u.icon} fs-5"></i>
                        </div>
                        <div>
                            <div class="fw-bold small text-dark">${escapeHtml(u.name)}</div>
                            <div class="text-muted" style="font-size:0.74rem;">${escapeHtml(u.desc)}</div>
                        </div>
                    </div>
                    ${u.unlocked
                        ? '<span class="badge bg-success rounded-pill px-3">Terpasang</span>'
                        : `<button class="btn btn-sm ${canBuy ? 'btn-success' : 'btn-outline-secondary'} rounded-pill px-3 fw-bold flex-shrink-0" ${canBuy ? '' : 'disabled'} onclick="buyUpgrade('${u.id}')">${u.cost} XP</button>`}
                </div>`;
        });
        document.getElementById('upgradeList').innerHTML = html;
        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalUpgrade')).show();
    }

    function buyUpgrade(id) {
        const u = upgrades.find(x => x.id === id);
        if (!u || u.unlocked) return;
        const avail = computeTotalXp() - spentXp;
        if (avail < u.cost) return;
        spentXp += u.cost;
        u.unlocked = true;
        if (upgradeMeshes[id]) {
            upgradeMeshes[id].visible = true;
            spawnBurst(0, 2.8, -1.0, 0x38bdf8);
        }
        playSfx([523, 659, 784, 1046], 0.16);
        openUpgradeModal();
    }

    function openBukuNilaiModal() {
        const score = computeScore();
        let html = `
            <div class="d-flex justify-content-between align-items-center p-3 rounded-3 bg-primary bg-opacity-10 mb-3">
                <div>
                    <div class="small text-muted">Nilai Sementara</div>
                    <div class="fs-3 fw-bold text-primary">${Math.round(score)}</div>
                </div>
                <div class="text-end small">
                    <div>KKM: <strong>${SIM_CFG.misi.kkm}</strong></div>
                    <div>Selesai: <strong>${SIM_CFG.posList.filter(p => p.completed).length}/${SIM_CFG.posList.length} Target</strong></div>
                </div>
            </div>
            <div class="d-flex flex-column gap-2">`;
        SIM_CFG.posList.forEach(p => {
            html += `
                <div class="border rounded-3 p-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="fw-bold small">Target #${p.urutan}: ${escapeHtml(p.judul_target)}</span>
                        <span class="badge ${p.completed ? (p.is_benar ? 'bg-success' : 'bg-danger') : 'bg-secondary'}">
                            ${p.completed ? `+${p.skor_diperoleh}/${p.bobot_skor}` : 'Belum Dikerjakan'}
                        </span>
                    </div>
                    ${p.completed ? `<div class="small text-muted">Jawabanmu: <strong>${escapeHtml(p.jawaban_siswa)}</strong></div>` : ''}
                    ${p.completed && p.pembahasan ? `<div class="small text-success mt-1">${escapeHtml(p.pembahasan)}</div>` : ''}
                </div>`;
        });
        html += '</div>';
        document.getElementById('bukuNilaiBody').innerHTML = html;
        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalBukuNilai')).show();
    }

    function confirmExit() {
        if (SIM_CFG.isPreview) return true;
        if (getNextIncomplete()) {
            return confirm('Target yang sudah selesai tetap tersimpan otomatis dan bisa dilanjutkan lagi. Keluar sekarang?');
        }
        return true;
    }

    function confirmFinishEarly() {
        if (confirm('Akhiri simulasi sekarang dan simpan nilai berdasarkan target yang sudah selesai?')) {
            bootstrap.Modal.getInstance(document.getElementById('modalBukuNilai')).hide();
            finishSession(false);
        }
    }

    async function finishSession(timeUp) {
        if (!SIM_CFG.isPreview && SIM_CFG.sesi) {
            try {
                const fd = new FormData();
                fd.append('sesi_id', SIM_CFG.sesi.id);
                const res = await fetch(SIM_CFG.finishUrl, { method: 'POST', body: fd });
                const json = await res.json();
                if (json.ok && json.sesi) SIM_CFG.sesi = json.sesi;
            } catch (e) {}
        }
        showVictoryOverlay(timeUp);
    }

    function showVictoryOverlay(timeUp = false) {
        victoryShown = true;
        closeWorkbench();
        const score = computeScore();
        const kkm = SIM_CFG.misi.kkm;
        const tuntas = score >= kkm;
        const doneCount = SIM_CFG.posList.filter(p => p.completed).length;

        playSfx([523, 659, 784, 1046], 0.22);
        document.getElementById('vicScore').textContent = Math.round(score);
        document.getElementById('vicTitle').textContent = timeUp ? 'Waktu Habis — Simulasi Selesai!' : (SIM_CFG.isPreview ? 'Pratinjau Diorama 3D Selesai!' : 'Simulasi Belajar Selesai!');
        document.getElementById('vicSubtitle').textContent = SIM_CFG.isPreview
            ? 'Mode pratinjau guru tidak disimpan ke rekap nilai siswa.'
            : (tuntas ? 'Hebat! Nilai simulasi 3D kamu sudah tercatat dan siap dinilai guru.' : 'Nilai sudah tercatat. Kamu masih bisa mencoba lagi jika kuota percobaan tersedia.');

        const badge = document.getElementById('vicStatusBadge');
        badge.textContent = tuntas ? `TUNTAS (≥ KKM ${kkm})` : `BELUM TUNTAS (KKM ${kkm})`;
        badge.className = 'badge rounded-pill mx-auto mb-2 px-3 py-1 ' + (tuntas ? 'bg-success text-white' : 'bg-warning text-dark');

        const iw = document.getElementById('vicIconWrap');
        iw.style.background = tuntas ? '#dcfce7' : '#fef3c7';
        iw.style.color = tuntas ? '#16a34a' : '#d97706';

        document.getElementById('vicMeta').textContent = `Target Diselesaikan: ${doneCount}/${SIM_CFG.posList.length} • Total XP: ${computeTotalXp()} XP`;
        let sHtml = '<div class="list-group list-group-flush">';
        SIM_CFG.posList.forEach(p => {
            sHtml += `<div class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                <span class="text-truncate me-2">Target #${p.urutan}: ${escapeHtml(p.judul_target)}</span>
                <span class="badge rounded-pill ${p.completed ? (p.is_benar ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger') : 'bg-secondary-subtle text-secondary'}">
                    ${p.completed ? `+${p.skor_diperoleh}/${p.bobot_skor}` : 'Terlewat'}
                </span>
            </div>`;
        });
        sHtml += '</div>';
        document.getElementById('vicPosSummary').innerHTML = sHtml;
        document.getElementById('victoryOverlay').classList.add('show');
    }

    // Boot
    renderPanelsAndHUD();
    initDiorama3D();
    // Otomatis panggil target pertama setelah diorama siap (1.2 detik)
    setTimeout(() => {
        const first = getNextIncomplete();
        if (first) {
            summonTarget(first);
        } else {
            document.getElementById('stickyStatus').textContent = 'Semua Target Selesai! Klik untuk lihat nilai';
        }
    }, 1100);
    </script>
</body>
</html>
