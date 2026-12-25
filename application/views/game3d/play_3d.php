<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?= htmlspecialchars($misi['judul']) ?> — EduQuest 3D SASTI</title>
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
            background: #0f172a;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            touch-action: none;
            user-select: none;
        }
        #canvasWrap {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
        }
        /* Top HUD */
        .hud-top {
            position: fixed;
            top: 12px;
            left: 12px;
            right: 12px;
            z-index: 20;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            pointer-events: none;
        }
        .hud-pill {
            pointer-events: auto;
            background: rgba(15, 23, 42, 0.78);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.16);
            color: #fff;
            border-radius: 999px;
            padding: 6px 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.28);
        }
        .hud-title {
            max-width: 240px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            font-weight: 700;
            font-size: 0.85rem;
        }
        .hud-btn {
            pointer-events: auto;
            background: rgba(15, 23, 42, 0.78);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff;
            border-radius: 999px;
            padding: 7px 13px;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: transform 0.15s, background 0.15s;
        }
        .hud-btn:hover { background: rgba(30, 41, 59, 0.92); color: #fff; }
        .hud-btn:active { transform: scale(0.96); }

        /* Target Checklist Drawer */
        .target-drawer {
            position: fixed;
            top: 72px;
            right: 12px;
            width: 300px;
            max-width: calc(100vw - 24px);
            max-height: calc(100vh - 210px);
            overflow-y: auto;
            z-index: 22;
            background: rgba(15, 23, 42, 0.86);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 18px;
            padding: 12px;
            color: #fff;
            box-shadow: 0 14px 36px rgba(0, 0, 0, 0.35);
            display: none;
        }
        .target-drawer.open { display: block; }
        .target-item {
            padding: 9px 10px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.07);
            margin-bottom: 8px;
            cursor: pointer;
            transition: background 0.15s;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .target-item:hover { background: rgba(255, 255, 255, 0.15); }
        .target-item.done { background: rgba(16, 185, 129, 0.2); border: 1px solid rgba(16, 185, 129, 0.45); }

        /* Bottom Controls */
        .joystick-zone {
            position: fixed;
            left: 20px;
            bottom: 24px;
            width: 124px;
            height: 124px;
            border-radius: 50%;
            background: rgba(15, 23, 42, 0.42);
            border: 2px solid rgba(255, 255, 255, 0.26);
            backdrop-filter: blur(6px);
            z-index: 20;
            touch-action: none;
        }
        .joystick-knob {
            position: absolute;
            left: 50%;
            top: 50%;
            width: 50px;
            height: 50px;
            margin-left: -25px;
            margin-top: -25px;
            border-radius: 50%;
            background: linear-gradient(135deg, #38bdf8, #6366f1);
            border: 2px solid rgba(255, 255, 255, 0.85);
            box-shadow: 0 6px 16px rgba(56, 189, 248, 0.45);
            pointer-events: none;
        }

        .action-cluster {
            position: fixed;
            right: 18px;
            bottom: 24px;
            z-index: 20;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 10px;
        }
        #btnInteract {
            display: none;
            background: linear-gradient(135deg, #10b981, #059669);
            color: #fff;
            border: 2px solid rgba(255, 255, 255, 0.85);
            border-radius: 999px;
            padding: 12px 22px;
            font-weight: 800;
            font-size: 0.92rem;
            box-shadow: 0 10px 28px rgba(16, 185, 129, 0.55);
            animation: pulseBtn 1.4s infinite;
            cursor: pointer;
        }
        @keyframes pulseBtn {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        .hint-bar {
            position: fixed;
            bottom: 14px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 15;
            background: rgba(15, 23, 42, 0.65);
            color: rgba(255, 255, 255, 0.88);
            font-size: 0.72rem;
            padding: 5px 14px;
            border-radius: 999px;
            pointer-events: none;
            white-space: nowrap;
        }
        @media (max-width: 767.98px) {
            .hint-bar { display: none; }
            .hud-title { max-width: 135px; }
        }

        /* Challenge Modal Custom */
        .choice-btn {
            text-align: left;
            border: 2px solid #e2e8f0;
            border-radius: 14px;
            padding: 11px 14px;
            background: #fff;
            width: 100%;
            transition: all 0.15s;
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
        }
        .choice-btn:hover { border-color: #6366f1; background: #f8fafc; }
        .choice-btn.selected { border-color: #4f46e5; background: #eef2ff; font-weight: 600; }
        .choice-letter {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #f1f5f9;
            color: #0f172a;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .choice-btn.selected .choice-letter { background: #4f46e5; color: #fff; }

        /* Victory Overlay */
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

        /* Fallback if WebGL unavailable */
        #webglFallback {
            position: fixed;
            inset: 0;
            z-index: 55;
            background: #0f172a;
            color: #fff;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div id="canvasWrap"></div>

    <!-- Top HUD -->
    <div class="hud-top">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="<?= htmlspecialchars($back_url) ?>" class="hud-btn" onclick="return confirmExit()">
                <i class="bi bi-arrow-left"></i> Keluar
            </a>
            <div class="hud-pill">
                <i class="bi bi-badge-3d-fill text-info fs-5"></i>
                <div>
                    <div class="hud-title"><?= htmlspecialchars($misi['judul']) ?></div>
                    <div style="font-size: 0.68rem; color: #cbd5e1;">
                        <?= $is_preview ? '<span class="text-warning fw-bold">MODE PRATINJAU GURU</span>' : htmlspecialchars($player_name) ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap">
            <div class="hud-pill">
                <span class="small"><i class="bi bi-flag-fill text-warning me-1"></i><strong id="hudProgress">0/<?= count($pos_client) ?></strong> Target</span>
                <span class="opacity-25">|</span>
                <span class="small"><i class="bi bi-star-fill text-info me-1"></i>Skor <strong id="hudScore">0</strong></span>
                <?php if ((int)$misi['waktu_menit'] > 0 && !$is_preview): ?>
                    <span class="opacity-25">|</span>
                    <span class="small text-warning fw-bold"><i class="bi bi-clock me-1"></i><span id="hudTimer">--:--</span></span>
                <?php endif; ?>
            </div>
            <button type="button" class="hud-btn" id="btnToggleTargets" onclick="toggleTargetDrawer()">
                <i class="bi bi-list-check text-success"></i> Target
            </button>
            <button type="button" class="hud-btn" id="btnToggleSound" onclick="toggleSound()" title="Suara Efek">
                <i class="bi bi-volume-up-fill" id="iconSound"></i>
            </button>
        </div>
    </div>

    <!-- Target Checklist Drawer -->
    <div class="target-drawer" id="targetDrawer">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="fw-bold small"><i class="bi bi-compass text-info me-1"></i> Daftar Pos Target</span>
            <button type="button" class="btn-close btn-close-white btn-sm" onclick="toggleTargetDrawer()"></button>
        </div>
        <div class="text-white-50 mb-2" style="font-size: 0.72rem;">
            Klik salah satu pos agar avatarmu berjalan otomatis menuju pos tersebut.
        </div>
        <div id="targetDrawerList"></div>
    </div>

    <!-- Virtual Joystick (HP & Laptop touch) -->
    <div class="joystick-zone" id="joystickZone" title="Geser untuk menggerakkan avatar">
        <div class="joystick-knob" id="joystickKnob"></div>
    </div>

    <!-- Action Buttons kanan bawah -->
    <div class="action-cluster">
        <button type="button" id="btnInteract" onclick="openNearestTarget()">
            <i class="bi bi-lightning-charge-fill me-1"></i> <span id="btnInteractLabel">Buka Target</span>
        </button>
        <button type="button" class="hud-btn" id="btnAutoGuide" onclick="autoWalkNextTarget()">
            <i class="bi bi-sign-turn-right-fill text-info"></i> Arahkan ke Target Berikutnya
        </button>
        <?php if (!$is_preview): ?>
        <button type="button" class="hud-btn d-none" id="btnFinishEarly" onclick="confirmFinishMisi()">
            <i class="bi bi-flag-fill text-warning"></i> Selesaikan Misi
        </button>
        <?php endif; ?>
    </div>

    <!-- Hint untuk Laptop -->
    <div class="hint-bar">
        <strong>WASD / Panah</strong> Jalan &bull; <strong>Drag Layar</strong> Putar Kamera &bull; <strong>Klik Pos / E</strong> Buka Target
    </div>

    <!-- Modal Tantangan Pos Target -->
    <div class="modal fade" id="modalTarget" tabindex="-1" data-bs-backdrop="static" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
            <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
                <div class="modal-header text-white border-0" id="modalTargetHeader" style="background: linear-gradient(135deg, #1e293b, #4f46e5);">
                    <div>
                        <span class="badge bg-white bg-opacity-25 rounded-pill mb-1" id="modalPosBadge">POS TARGET</span>
                        <h5 class="modal-title fw-bold mb-0" id="modalPosTitle">Judul Target</h5>
                        <div class="small text-white-50" id="modalPosKompetensi"></div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4" style="user-select: text;">
                    <!-- Materi Ringkas -->
                    <div id="modalMateriBox" class="p-3 rounded-4 bg-primary bg-opacity-10 border border-primary-subtle mb-3 d-none">
                        <div class="fw-bold small text-primary mb-1"><i class="bi bi-book-half me-1"></i> Materi Eksplorasi</div>
                        <div id="modalMateriText" class="small text-dark" style="white-space: pre-line; line-height: 1.55;"></div>
                    </div>

                    <!-- Pertanyaan / Instruksi -->
                    <div class="mb-3">
                        <div class="fw-bold text-dark mb-2" id="modalPertanyaan" style="font-size: 1rem; line-height: 1.5;"></div>
                        <div id="modalPreviewKeyHint" class="alert alert-warning py-2 px-3 small d-none"></div>
                    </div>

                    <!-- Area Input Jawaban -->
                    <div id="modalInputArea" class="mb-3"></div>

                    <!-- Feedback setelah submit -->
                    <div id="modalFeedbackBox" class="d-none rounded-4 p-3 mb-2"></div>
                </div>
                <div class="modal-footer border-0 bg-light">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Kembali ke Dunia 3D</button>
                    <button type="button" class="btn btn-primary rounded-pill px-4 fw-bold" id="btnSubmitTarget" onclick="submitCurrentTarget()">
                        <i class="bi bi-send-check-fill me-1"></i> Kirim Jawaban Target
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Victory Overlay -->
    <div id="victoryOverlay">
        <div class="card border-0 shadow-lg rounded-4 p-4 p-md-5 text-center bg-white" style="max-width: 520px; width: 100%;">
            <div class="mx-auto mb-3 rounded-circle d-flex align-items-center justify-content-center" id="vicIconWrap" style="width:84px;height:84px;background:#dcfce7;color:#16a34a;">
                <i class="bi bi-trophy-fill fs-1"></i>
            </div>
            <span class="badge rounded-pill mx-auto mb-2 px-3 py-1" id="vicStatusBadge">TUNTAS</span>
            <h3 class="fw-bold text-dark mb-1" id="vicTitle">Misi 3D Selesai!</h3>
            <p class="small text-muted mb-3" id="vicSubtitle">Seluruh target pembelajaran berhasil kamu selesaikan.</p>

            <div class="p-3 rounded-4 bg-light border mb-3">
                <div class="small text-muted">Nilai Akhir Simulasi 3D</div>
                <div class="display-4 fw-bold text-primary my-1" id="vicScore">100</div>
                <div class="small text-secondary" id="vicMeta">KKM: <?= (int)$misi['kkm'] ?> &bull; Target Selesai: 4/4</div>
            </div>

            <div id="vicPosSummary" class="text-start small mb-4" style="max-height: 160px; overflow-y: auto;"></div>

            <div class="d-flex flex-wrap gap-2 justify-content-center">
                <a href="<?= htmlspecialchars($back_url) ?>" class="btn btn-primary rounded-pill px-4 fw-bold">
                    <i class="bi bi-check2-circle me-1"></i> Selesai &amp; Kembali
                </a>
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" onclick="document.getElementById('victoryOverlay').classList.remove('show')">
                    Lihat Dunia 3D
                </button>
            </div>
        </div>
    </div>

    <!-- WebGL Fallback -->
    <div id="webglFallback">
        <div class="card border-0 rounded-4 p-4 text-dark text-center" style="max-width: 440px;">
            <i class="bi bi-exclamation-diamond-fill text-warning fs-1 mb-2"></i>
            <h5 class="fw-bold">Perangkat Tidak Mendukung WebGL 3D</h5>
            <p class="small text-muted mb-3">Browser kamu belum mendukung akselerasi 3D. Kamu tetap bisa membuka semua Pos Target melalui menu <strong>Target</strong> di kanan atas.</p>
            <button class="btn btn-primary rounded-pill" onclick="document.getElementById('webglFallback').style.display='none'; toggleTargetDrawer();">
                Buka Daftar Target
            </button>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <script>
    const GAME_CFG = {
        misi: <?= json_encode([
            'id'           => (int)$misi['id'],
            'judul'        => $misi['judul'],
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

    // =========================================================================
    // AUDIO SYNTH RINGAN (Tanpa file mp3 eksternal)
    // =========================================================================
    let soundEnabled = true;
    let audioCtx = null;
    function playTone(freqs, dur = 0.14, type = 'sine') {
        if (!soundEnabled) return;
        try {
            if (!audioCtx) audioCtx = new (window.AudioContext || window.webkitAudioContext)();
            if (audioCtx.state === 'suspended') audioCtx.resume();
            freqs.forEach((f, idx) => {
                const osc = audioCtx.createOscillator();
                const gain = audioCtx.createGain();
                osc.type = type;
                osc.frequency.value = f;
                gain.gain.setValueAtTime(0.08, audioCtx.currentTime + idx * 0.09);
                gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + idx * 0.09 + dur);
                osc.connect(gain);
                gain.connect(audioCtx.destination);
                osc.start(audioCtx.currentTime + idx * 0.09);
                osc.stop(audioCtx.currentTime + idx * 0.09 + dur);
            });
        } catch (e) {}
    }
    function toggleSound() {
        soundEnabled = !soundEnabled;
        document.getElementById('iconSound').className = soundEnabled ? 'bi bi-volume-up-fill' : 'bi bi-volume-mute-fill text-secondary';
    }

    // =========================================================================
    // STATE GAME & HUD
    // =========================================================================
    let currentTargetPos = null;
    let selectedPGChoice = '';
    let nearestPos = null;
    let autoWalkTarget = null; // { x, z, posObj }
    let victoryShown = false;
    let modalOpen = false;

    function escapeHtml(s) {
        return String(s ?? '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
    }

    function getNextRequiredPos() {
        return GAME_CFG.posList.find(p => !p.completed) || null;
    }

    function isPosLocked(pos) {
        if (GAME_CFG.misi.urutan_ketat !== 1 || pos.completed) return false;
        const nextReq = getNextRequiredPos();
        return nextReq && nextReq.id !== pos.id;
    }

    function computeLocalScore() {
        if (!GAME_CFG.isPreview && GAME_CFG.sesi) {
            return Number(GAME_CFG.sesi.nilai_akhir || GAME_CFG.sesi.skor_otomatis || 0);
        }
        let totalBobot = 0, got = 0;
        GAME_CFG.posList.forEach(p => {
            totalBobot += Math.max(1, Number(p.bobot_skor || 25));
            if (p.completed) got += Number(p.skor_diperoleh || 0);
        });
        return totalBobot > 0 ? Math.round((got / totalBobot) * 1000) / 10 : 0;
    }

    function updateHUD() {
        const doneCount = GAME_CFG.posList.filter(p => p.completed).length;
        const total = GAME_CFG.posList.length;
        document.getElementById('hudProgress').textContent = doneCount + '/' + total;
        document.getElementById('hudScore').textContent = Math.round(computeLocalScore());

        const btnFinish = document.getElementById('btnFinishEarly');
        if (btnFinish && doneCount > 0 && doneCount < total) {
            btnFinish.classList.remove('d-none');
        }

        // Render Target Drawer
        const listEl = document.getElementById('targetDrawerList');
        let html = '';
        GAME_CFG.posList.forEach(p => {
            const locked = isPosLocked(p);
            const icon = p.completed
                ? '<i class="bi bi-check-circle-fill text-success fs-5"></i>'
                : (locked ? '<i class="bi bi-lock-fill text-secondary fs-5"></i>' : '<i class="bi bi-geo-alt-fill text-info fs-5"></i>');
            html += `
                <div class="target-item ${p.completed ? 'done' : ''}" onclick="walkToPosById(${p.id})">
                    ${icon}
                    <div class="overflow-hidden flex-grow-1">
                        <div class="fw-semibold small text-truncate">Pos ${p.urutan}: ${escapeHtml(p.judul_target)}</div>
                        <div style="font-size:0.68rem; color:#cbd5e1;">
                            ${p.completed ? 'Tuntas (+' + p.skor_diperoleh + ' poin)' : (locked ? 'Selesaikan pos sebelumnya dulu' : 'Klik untuk jalan otomatis')}
                        </div>
                    </div>
                </div>`;
        });
        listEl.innerHTML = html;
    }

    function toggleTargetDrawer() {
        document.getElementById('targetDrawer').classList.toggle('open');
    }

    function confirmExit() {
        if (GAME_CFG.isPreview) return true;
        const doneCount = GAME_CFG.posList.filter(p => p.completed).length;
        if (doneCount < GAME_CFG.posList.length) {
            return confirm('Progres pos yang sudah selesai tetap tersimpan dan bisa dilanjutkan nanti. Keluar dari dunia 3D sekarang?');
        }
        return true;
    }

    // Timer
    if (GAME_CFG.misi.waktu_menit > 0 && !GAME_CFG.isPreview && GAME_CFG.sesi) {
        const startMs = new Date(GAME_CFG.sesi.waktu_mulai.replace(' ', 'T')).getTime();
        const endMs = startMs + (GAME_CFG.misi.waktu_menit * 60 * 1000);
        const timerEl = document.getElementById('hudTimer');
        const timerInt = setInterval(() => {
            if (victoryShown) { clearInterval(timerInt); return; }
            const rem = Math.max(0, Math.floor((endMs - Date.now()) / 1000));
            const mm = String(Math.floor(rem / 60)).padStart(2, '0');
            const ss = String(rem % 60).padStart(2, '0');
            if (timerEl) timerEl.textContent = mm + ':' + ss;
            if (rem <= 0) {
                clearInterval(timerInt);
                finishMisiNow(true);
            }
        }, 1000);
    }

    // =========================================================================
    // THREE.JS 3D WORLD ENGINE
    // =========================================================================
    let scene, camera, renderer;
    let playerGroup, leftLeg, rightLeg, leftArm, rightArm, compassArrow;
    let posMeshes = []; // { pos, group, coreMesh, ringMesh, labelSprite, light }
    let particles = [];
    let waterMesh = null;
    let cloudsGroup = null;
    let floatersGroup = null;

    // Kontrol Avatar & Kamera
    const playerState = { x: 0, z: 4, yaw: 0, speed: 11.5, walkCycle: 0 };
    const camState = { yaw: 0, pitch: 0.42, dist: 13.5 };
    const keys = {};
    const joyVec = { x: 0, y: 0 };
    const WORLD_LIMIT = 31;

    function init3D() {
        if (typeof THREE === 'undefined') {
            document.getElementById('webglFallback').style.display = 'flex';
            return;
        }
        const wrap = document.getElementById('canvasWrap');
        try {
            renderer = new THREE.WebGLRenderer({ antialias: true, powerPreference: 'high-performance' });
        } catch (e) {
            document.getElementById('webglFallback').style.display = 'flex';
            return;
        }
        renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
        renderer.setSize(window.innerWidth, window.innerHeight);
        renderer.shadowMap.enabled = true;
        renderer.shadowMap.type = THREE.PCFSoftShadowMap;
        wrap.appendChild(renderer.domElement);

        scene = new THREE.Scene();
        camera = new THREE.PerspectiveCamera(52, window.innerWidth / window.innerHeight, 0.3, 240);

        buildThemeEnvironment(GAME_CFG.misi.tema_dunia);
        buildPlayerAvatar();
        buildTargetCheckpoints();
        setupControls();

        window.addEventListener('resize', () => {
            camera.aspect = window.innerWidth / window.innerHeight;
            camera.updateProjectionMatrix();
            renderer.setSize(window.innerWidth, window.innerHeight);
        });

        animate();
    }

    function buildThemeEnvironment(tema) {
        const hemi = new THREE.HemisphereLight(0xffffff, 0x334155, 0.72);
        scene.add(hemi);

        const dir = new THREE.DirectionalLight(0xfffbeb, 0.95);
        dir.position.set(26, 42, 22);
        dir.castShadow = true;
        dir.shadow.mapSize.width = 1024;
        dir.shadow.mapSize.height = 1024;
        dir.shadow.camera.near = 5;
        dir.shadow.camera.far = 110;
        const d = 38;
        dir.shadow.camera.left = -d; dir.shadow.camera.right = d;
        dir.shadow.camera.top = d; dir.shadow.camera.bottom = -d;
        scene.add(dir);

        if (tema === 'pulau') {
            scene.background = new THREE.Color(0x7dd3fc);
            scene.fog = new THREE.Fog(0x7dd3fc, 50, 145);

            // Laut
            const waterGeo = new THREE.CircleGeometry(140, 32);
            const waterMat = new THREE.MeshLambertMaterial({ color: 0x0284c7, transparent: true, opacity: 0.92 });
            waterMesh = new THREE.Mesh(waterGeo, waterMat);
            waterMesh.rotation.x = -Math.PI / 2;
            waterMesh.position.y = -0.35;
            scene.add(waterMesh);

            // Pulau Pasir
            const sandGeo = new THREE.CylinderGeometry(35, 39, 1.2, 36);
            const sandMat = new THREE.MeshLambertMaterial({ color: 0xfde68a });
            const sand = new THREE.Mesh(sandGeo, sandMat);
            sand.position.y = -0.6;
            sand.receiveShadow = true;
            scene.add(sand);

            // Rumput tengah pulau
            const grassGeo = new THREE.CylinderGeometry(28, 30, 0.25, 32);
            const grassMat = new THREE.MeshLambertMaterial({ color: 0x4ade80 });
            const grass = new THREE.Mesh(grassGeo, grassMat);
            grass.position.y = 0.02;
            grass.receiveShadow = true;
            scene.add(grass);

            // Pohon kelapa di tepi pulau
            for (let i = 0; i < 14; i++) {
                const ang = (i / 14) * Math.PI * 2;
                const rad = 29 + (i % 3) * 1.5;
                addPalmTree(Math.cos(ang) * rad, Math.sin(ang) * rad);
            }
            addClouds(0xffffff);
        } else if (tema === 'lab') {
            scene.background = new THREE.Color(0x0b1120);
            scene.fog = new THREE.Fog(0x0b1120, 42, 130);

            const floorGeo = new THREE.CylinderGeometry(35, 36, 0.8, 32);
            const floorMat = new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.35, metalness: 0.4 });
            const floor = new THREE.Mesh(floorGeo, floorMat);
            floor.position.y = -0.4;
            floor.receiveShadow = true;
            scene.add(floor);

            const grid = new THREE.GridHelper(64, 32, 0x38bdf8, 0x1e3a8a);
            grid.position.y = 0.03;
            scene.add(grid);

            // Pilar futuristik bercahaya di keliling arena
            for (let i = 0; i < 12; i++) {
                const ang = (i / 12) * Math.PI * 2;
                const px = Math.cos(ang) * 32;
                const pz = Math.sin(ang) * 32;
                const pillar = new THREE.Mesh(
                    new THREE.BoxGeometry(1.6, 9, 1.6),
                    new THREE.MeshStandardMaterial({ color: 0x334155, metalness: 0.5, roughness: 0.3 })
                );
                pillar.position.set(px, 4.5, pz);
                pillar.castShadow = true;
                scene.add(pillar);

                const strip = new THREE.Mesh(
                    new THREE.BoxGeometry(1.75, 0.45, 1.75),
                    new THREE.MeshBasicMaterial({ color: 0x38bdf8 })
                );
                strip.position.set(px, 7.2, pz);
                scene.add(strip);
            }
            addFloaters(0x38bdf8, 40);
        } else if (tema === 'angkasa') {
            scene.background = new THREE.Color(0x030712);
            scene.fog = new THREE.Fog(0x030712, 55, 175);

            // Platform stasiun luar angkasa
            const deck = new THREE.Mesh(
                new THREE.CylinderGeometry(34, 31, 1.4, 8),
                new THREE.MeshStandardMaterial({ color: 0x1f2937, metalness: 0.65, roughness: 0.3 })
            );
            deck.position.y = -0.7;
            deck.receiveShadow = true;
            scene.add(deck);

            const ringEdge = new THREE.Mesh(
                new THREE.TorusGeometry(33.5, 0.35, 8, 48),
                new THREE.MeshBasicMaterial({ color: 0xa855f7 })
            );
            ringEdge.rotation.x = Math.PI / 2;
            ringEdge.position.y = 0.1;
            scene.add(ringEdge);

            const grid = new THREE.GridHelper(60, 24, 0x8b5cf6, 0x1e1b4b);
            grid.position.y = 0.04;
            scene.add(grid);

            // Bintang galaksi
            const starPos = [];
            for (let i = 0; i < 450; i++) {
                const r = 75 + Math.random() * 80;
                const theta = Math.random() * Math.PI * 2;
                const phi = Math.random() * Math.PI * 0.65;
                starPos.push(r * Math.sin(phi) * Math.cos(theta), Math.abs(r * Math.cos(phi)) + 5, r * Math.sin(phi) * Math.sin(theta));
            }
            const starGeo = new THREE.BufferGeometry();
            starGeo.setAttribute('position', new THREE.Float32BufferAttribute(starPos, 3));
            scene.add(new THREE.Points(starGeo, new THREE.PointsMaterial({ color: 0xe2e8f0, size: 0.7 })));

            // Planet bercincin di kejauhan
            const planet = new THREE.Mesh(
                new THREE.SphereGeometry(12, 24, 24),
                new THREE.MeshStandardMaterial({ color: 0x6366f1, roughness: 0.7 })
            );
            planet.position.set(-45, 30, -68);
            scene.add(planet);
            const pRing = new THREE.Mesh(
                new THREE.TorusGeometry(18, 1.4, 6, 40),
                new THREE.MeshBasicMaterial({ color: 0x38bdf8, transparent: true, opacity: 0.55 })
            );
            pRing.position.copy(planet.position);
            pRing.rotation.set(1.2, 0.3, 0.2);
            scene.add(pRing);

            addFloaters(0xc084fc, 35);
        } else {
            // Default: Kampus Hijau Sekolah
            scene.background = new THREE.Color(0xdbeafe);
            scene.fog = new THREE.Fog(0xdbeafe, 55, 145);

            const ground = new THREE.Mesh(
                new THREE.CylinderGeometry(37, 39, 1.2, 36),
                new THREE.MeshLambertMaterial({ color: 0x4ade80 })
            );
            ground.position.y = -0.6;
            ground.receiveShadow = true;
            scene.add(ground);

            // Plaza tengah (titik start)
            const plaza = new THREE.Mesh(
                new THREE.CylinderGeometry(7.2, 7.5, 0.14, 24),
                new THREE.MeshLambertMaterial({ color: 0xe2e8f0 })
            );
            plaza.position.y = 0.05;
            plaza.receiveShadow = true;
            scene.add(plaza);

            // Jalan setapak silang
            const pathMat = new THREE.MeshLambertMaterial({ color: 0xf1f5f9 });
            const p1 = new THREE.Mesh(new THREE.BoxGeometry(3.4, 0.1, 62), pathMat);
            p1.position.y = 0.03; p1.receiveShadow = true; scene.add(p1);
            const p2 = new THREE.Mesh(new THREE.BoxGeometry(62, 0.1, 3.4), pathMat);
            p2.position.y = 0.03; p2.receiveShadow = true; scene.add(p2);

            // Gedung Sekolah Dekoratif di sisi utara jauh
            const bldg = new THREE.Group();
            const wall = new THREE.Mesh(new THREE.BoxGeometry(18, 6.5, 6), new THREE.MeshLambertMaterial({ color: 0xf8fafc }));
            wall.position.y = 3.25; wall.castShadow = true; bldg.add(wall);
            const roof = new THREE.Mesh(new THREE.ConeGeometry(13.5, 3.5, 4), new THREE.MeshLambertMaterial({ color: 0xb91c1c }));
            roof.position.y = 8.2; roof.rotation.y = Math.PI / 4; roof.castShadow = true; bldg.add(roof);
            bldg.position.set(0, 0, -33);
            scene.add(bldg);

            // Pepohonan rindang melingkar
            for (let i = 0; i < 16; i++) {
                const ang = (i / 16) * Math.PI * 2;
                const tx = Math.cos(ang) * 32.5;
                const tz = Math.sin(ang) * 32.5;
                if (Math.abs(tx) < 11 && tz < -25) continue;
                addPineTree(tx, tz);
            }
            addClouds(0xffffff);
        }

        // Jalur cahaya lembut dari titik awal (0,0) ke setiap pos target
        GAME_CFG.posList.forEach(p => {
            const pts = [new THREE.Vector3(0, 0.12, 0), new THREE.Vector3(p.pos_x, 0.12, p.pos_z)];
            const lineGeo = new THREE.BufferGeometry().setFromPoints(pts);
            const lineMat = new THREE.LineBasicMaterial({ color: p.warna_marker || '#3b82f6', transparent: true, opacity: 0.38 });
            scene.add(new THREE.Line(lineGeo, lineMat));
        });
    }

    function addPineTree(x, z) {
        const g = new THREE.Group();
        const trunk = new THREE.Mesh(new THREE.CylinderGeometry(0.32, 0.45, 2.2, 6), new THREE.MeshLambertMaterial({ color: 0x78350f }));
        trunk.position.y = 1.1; trunk.castShadow = true; g.add(trunk);
        const leaf1 = new THREE.Mesh(new THREE.ConeGeometry(2.1, 3.4, 7), new THREE.MeshLambertMaterial({ color: 0x15803d }));
        leaf1.position.y = 3.5; leaf1.castShadow = true; g.add(leaf1);
        const leaf2 = new THREE.Mesh(new THREE.ConeGeometry(1.5, 2.6, 7), new THREE.MeshLambertMaterial({ color: 0x16a34a }));
        leaf2.position.y = 5.3; leaf2.castShadow = true; g.add(leaf2);
        g.position.set(x, 0, z);
        scene.add(g);
    }

    function addPalmTree(x, z) {
        const g = new THREE.Group();
        const trunk = new THREE.Mesh(new THREE.CylinderGeometry(0.24, 0.42, 4.6, 6), new THREE.MeshLambertMaterial({ color: 0x92400e }));
        trunk.position.y = 2.3; trunk.rotation.z = 0.08; g.add(trunk);
        const crown = new THREE.Mesh(new THREE.DodecahedronGeometry(1.7, 0), new THREE.MeshLambertMaterial({ color: 0x16a34a }));
        crown.position.set(0.25, 4.8, 0); crown.scale.y = 0.55; g.add(crown);
        g.position.set(x, 0, z);
        scene.add(g);
    }

    function addClouds(colorHex) {
        cloudsGroup = new THREE.Group();
        const mat = new THREE.MeshLambertMaterial({ color: colorHex, transparent: true, opacity: 0.8 });
        for (let i = 0; i < 8; i++) {
            const c = new THREE.Group();
            for (let j = 0; j < 3; j++) {
                const puff = new THREE.Mesh(new THREE.SphereGeometry(2.4 + (j === 1 ? 0.9 : 0), 8, 6), mat);
                puff.position.set((j - 1) * 2.3, j === 1 ? 0.6 : 0, 0);
                c.add(puff);
            }
            c.position.set((Math.random() - 0.5) * 90, 22 + Math.random() * 10, (Math.random() - 0.5) * 90);
            cloudsGroup.add(c);
        }
        scene.add(cloudsGroup);
    }

    function addFloaters(colorHex, count) {
        floatersGroup = new THREE.Group();
        const geo = new THREE.OctahedronGeometry(0.25, 0);
        const mat = new THREE.MeshBasicMaterial({ color: colorHex, transparent: true, opacity: 0.6 });
        for (let i = 0; i < count; i++) {
            const m = new THREE.Mesh(geo, mat);
            m.position.set((Math.random() - 0.5) * 58, 1.5 + Math.random() * 12, (Math.random() - 0.5) * 58);
            m.userData.baseY = m.position.y;
            m.userData.phase = Math.random() * Math.PI * 2;
            floatersGroup.add(m);
        }
        scene.add(floatersGroup);
    }

    function buildPlayerAvatar() {
        playerGroup = new THREE.Group();

        // Kaki
        const legGeo = new THREE.BoxGeometry(0.32, 0.78, 0.32);
        const legMat = new THREE.MeshLambertMaterial({ color: 0x1e293b });
        leftLeg = new THREE.Mesh(legGeo, legMat);
        leftLeg.position.set(-0.22, 0.39, 0); leftLeg.castShadow = true;
        rightLeg = new THREE.Mesh(legGeo, legMat);
        rightLeg.position.set(0.22, 0.39, 0); rightLeg.castShadow = true;
        playerGroup.add(leftLeg, rightLeg);

        // Badan (Jaket Pelajar SASTI)
        const body = new THREE.Mesh(
            new THREE.BoxGeometry(0.84, 0.98, 0.52),
            new THREE.MeshLambertMaterial({ color: 0x2563eb })
        );
        body.position.y = 1.25; body.castShadow = true;
        playerGroup.add(body);

        // Tas ransel
        const pack = new THREE.Mesh(
            new THREE.BoxGeometry(0.62, 0.7, 0.28),
            new THREE.MeshLambertMaterial({ color: 0xf59e0b })
        );
        pack.position.set(0, 1.28, -0.36);
        playerGroup.add(pack);

        // Tangan
        const armGeo = new THREE.BoxGeometry(0.24, 0.75, 0.24);
        const armMat = new THREE.MeshLambertMaterial({ color: 0x3b82f6 });
        leftArm = new THREE.Mesh(armGeo, armMat);
        leftArm.position.set(-0.56, 1.24, 0); leftArm.castShadow = true;
        rightArm = new THREE.Mesh(armGeo, armMat);
        rightArm.position.set(0.56, 1.24, 0); rightArm.castShadow = true;
        playerGroup.add(leftArm, rightArm);

        // Kepala
        const head = new THREE.Mesh(
            new THREE.BoxGeometry(0.66, 0.66, 0.66),
            new THREE.MeshLambertMaterial({ color: 0xfed7aa })
        );
        head.position.y = 2.12; head.castShadow = true;
        playerGroup.add(head);

        // Rambut / Topi
        const cap = new THREE.Mesh(
            new THREE.BoxGeometry(0.72, 0.22, 0.74),
            new THREE.MeshLambertMaterial({ color: 0x0f172a })
        );
        cap.position.set(0, 2.48, 0.04);
        playerGroup.add(cap);

        // Mata (menghadap +Z lokal)
        const eyeMat = new THREE.MeshBasicMaterial({ color: 0x0f172a });
        const eyeL = new THREE.Mesh(new THREE.BoxGeometry(0.1, 0.1, 0.06), eyeMat);
        eyeL.position.set(-0.16, 2.15, 0.33);
        const eyeR = eyeL.clone();
        eyeR.position.x = 0.16;
        playerGroup.add(eyeL, eyeR);

        // Panah Kompas Penunjuk Target Berikutnya
        const arrowGroup = new THREE.Group();
        const cone = new THREE.Mesh(
            new THREE.ConeGeometry(0.28, 0.75, 6),
            new THREE.MeshBasicMaterial({ color: 0xfacc15 })
        );
        cone.rotation.x = Math.PI / 2;
        cone.position.z = 1.65;
        arrowGroup.add(cone);
        arrowGroup.position.y = 0.35;
        compassArrow = arrowGroup;
        playerGroup.add(compassArrow);

        playerGroup.position.set(playerState.x, 0, playerState.z);
        scene.add(playerGroup);
    }

    function makeLabelSprite(text, bgHex, isDone) {
        const canvas = document.createElement('canvas');
        canvas.width = 512;
        canvas.height = 128;
        const ctx = canvas.getContext('2d');

        ctx.fillStyle = isDone ? 'rgba(16, 185, 129, 0.92)' : 'rgba(15, 23, 42, 0.88)';
        ctx.beginPath();
        if (typeof ctx.roundRect === 'function') {
            ctx.roundRect(14, 18, 484, 92, 28);
        } else {
            const x = 14, y = 18, w = 484, h = 92, r = 28;
            ctx.moveTo(x + r, y);
            ctx.lineTo(x + w - r, y);
            ctx.quadraticCurveTo(x + w, y, x + w, y + r);
            ctx.lineTo(x + w, y + h - r);
            ctx.quadraticCurveTo(x + w, y + h, x + w - r, y + h);
            ctx.lineTo(x + r, y + h);
            ctx.quadraticCurveTo(x, y + h, x, y + h - r);
            ctx.lineTo(x, y + r);
            ctx.quadraticCurveTo(x, y, x + r, y);
            ctx.closePath();
        }
        ctx.fill();
        ctx.lineWidth = 5;
        ctx.strokeStyle = isDone ? '#bbf7d0' : bgHex;
        ctx.stroke();

        ctx.fillStyle = '#ffffff';
        ctx.font = 'bold 30px Inter, sans-serif';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        const shortTxt = text.length > 26 ? text.slice(0, 25) + '…' : text;
        ctx.fillText(shortTxt, 256, 64);

        const tex = new THREE.CanvasTexture(canvas);
        const sprMat = new THREE.SpriteMaterial({ map: tex, transparent: true, depthTest: false });
        const spr = new THREE.Sprite(sprMat);
        spr.scale.set(6.2, 1.55, 1);
        return spr;
    }

    function buildTargetCheckpoints() {
        posMeshes = [];
        GAME_CFG.posList.forEach(p => {
            const g = new THREE.Group();
            const colorHex = p.completed ? '#10b981' : (p.warna_marker || '#3b82f6');
            const colorNum = new THREE.Color(colorHex);

            // Pedestal
            const base = new THREE.Mesh(
                new THREE.CylinderGeometry(1.7, 2.1, 0.5, 12),
                new THREE.MeshStandardMaterial({ color: 0x334155, roughness: 0.4, metalness: 0.3 })
            );
            base.position.y = 0.25;
            base.receiveShadow = true;
            base.castShadow = true;
            g.add(base);

            // Cincin area interaksi di lantai
            const ring = new THREE.Mesh(
                new THREE.RingGeometry(2.2, 2.55, 28),
                new THREE.MeshBasicMaterial({ color: colorNum, side: THREE.DoubleSide, transparent: true, opacity: 0.78 })
            );
            ring.rotation.x = -Math.PI / 2;
            ring.position.y = 0.08;
            g.add(ring);

            // Objek utama sesuai pilihan ikon_objek
            const coreMat = new THREE.MeshStandardMaterial({
                color: colorNum,
                emissive: colorNum,
                emissiveIntensity: 0.38,
                roughness: 0.2,
                metalness: 0.3
            });

            let core;
            if (p.ikon_objek === 'portal') {
                core = new THREE.Mesh(new THREE.TorusGeometry(1.35, 0.24, 10, 28), coreMat);
                core.position.y = 2.4;
            } else if (p.ikon_objek === 'terminal') {
                core = new THREE.Mesh(new THREE.BoxGeometry(1.4, 2.1, 0.9), coreMat);
                core.position.y = 1.7;
            } else if (p.ikon_objek === 'buku') {
                core = new THREE.Mesh(new THREE.BoxGeometry(1.7, 0.35, 1.3), coreMat);
                core.position.y = 2.1;
                core.rotation.x = 0.35;
            } else if (p.ikon_objek === 'monumen') {
                core = new THREE.Mesh(new THREE.CylinderGeometry(0.35, 0.75, 2.8, 6), coreMat);
                core.position.y = 1.9;
            } else {
                // default: kristal
                core = new THREE.Mesh(new THREE.OctahedronGeometry(1.15, 0), coreMat);
                core.position.y = 2.35;
            }
            core.castShadow = true;
            core.userData.posId = p.id;
            base.userData.posId = p.id;
            g.add(core);

            // Label mengambang
            const labelTxt = (p.completed ? '✓ ' : ('Pos ' + p.urutan + ': ')) + p.judul_target;
            const sprite = makeLabelSprite(labelTxt, colorHex, p.completed);
            sprite.position.y = 4.6;
            sprite.userData.posId = p.id;
            g.add(sprite);

            g.position.set(p.pos_x, 0, p.pos_z);
            scene.add(g);

            posMeshes.push({ pos: p, group: g, coreMesh: core, ringMesh: ring, labelSprite: sprite });
        });
    }

    function refreshCheckpointVisual(posId) {
        const entry = posMeshes.find(item => item.pos.id === posId);
        if (!entry) return;
        const p = entry.pos;
        const hex = p.completed ? '#10b981' : (p.warna_marker || '#3b82f6');
        const col = new THREE.Color(hex);
        entry.coreMesh.material.color.copy(col);
        entry.coreMesh.material.emissive.copy(col);
        entry.ringMesh.material.color.copy(col);

        entry.group.remove(entry.labelSprite);
        const labelTxt = (p.completed ? '✓ ' : ('Pos ' + p.urutan + ': ')) + p.judul_target;
        const newSpr = makeLabelSprite(labelTxt, hex, p.completed);
        newSpr.position.y = 4.6;
        newSpr.userData.posId = p.id;
        entry.group.add(newSpr);
        entry.labelSprite = newSpr;

        spawnCelebrationParticles(p.pos_x, 2.5, p.pos_z, 0x10b981);
    }

    function spawnCelebrationParticles(x, y, z, colorHex) {
        const geo = new THREE.SphereGeometry(0.16, 6, 6);
        for (let i = 0; i < 24; i++) {
            const mat = new THREE.MeshBasicMaterial({ color: i % 2 === 0 ? colorHex : 0xfacc15, transparent: true, opacity: 1 });
            const m = new THREE.Mesh(geo, mat);
            m.position.set(x, y, z);
            const ang = Math.random() * Math.PI * 2;
            const spd = 2.5 + Math.random() * 4.5;
            scene.add(m);
            particles.push({
                mesh: m,
                vx: Math.cos(ang) * spd,
                vy: 4 + Math.random() * 4,
                vz: Math.sin(ang) * spd,
                life: 1.0
            });
        }
    }

    // =========================================================================
    // KONTROL KEYBOARD, VIRTUAL JOYSTICK, CAMERA DRAG & TAP POS
    // =========================================================================
    function setupControls() {
        window.addEventListener('keydown', e => {
            if (modalOpen) return;
            keys[e.code] = true;
            if ((e.code === 'KeyE' || e.code === 'Space') && nearestPos) {
                e.preventDefault();
                openNearestTarget();
            }
        });
        window.addEventListener('keyup', e => { keys[e.code] = false; });

        // Virtual Joystick (Pointer Events)
        const jZone = document.getElementById('joystickZone');
        const jKnob = document.getElementById('joystickKnob');
        let joyPointerId = null;
        const maxR = 42;

        function updateJoystick(clientX, clientY) {
            const rect = jZone.getBoundingClientRect();
            const cx = rect.left + rect.width / 2;
            const cy = rect.top + rect.height / 2;
            let dx = clientX - cx;
            let dy = clientY - cy;
            const dist = Math.hypot(dx, dy);
            if (dist > maxR) {
                dx = (dx / dist) * maxR;
                dy = (dy / dist) * maxR;
            }
            jKnob.style.transform = `translate(${dx}px, ${dy}px)`;
            joyVec.x = dx / maxR;
            joyVec.y = dy / maxR;
            if (Math.hypot(joyVec.x, joyVec.y) > 0.12) autoWalkTarget = null;
        }
        jZone.addEventListener('pointerdown', e => {
            e.stopPropagation();
            joyPointerId = e.pointerId;
            jZone.setPointerCapture(e.pointerId);
            updateJoystick(e.clientX, e.clientY);
        });
        jZone.addEventListener('pointermove', e => {
            if (e.pointerId === joyPointerId) updateJoystick(e.clientX, e.clientY);
        });
        function resetJoy(e) {
            if (e.pointerId === joyPointerId) {
                joyPointerId = null;
                joyVec.x = 0; joyVec.y = 0;
                jKnob.style.transform = 'translate(0px, 0px)';
            }
        }
        jZone.addEventListener('pointerup', resetJoy);
        jZone.addEventListener('pointercancel', resetJoy);

        // Camera Orbit Drag & Tap Raycast on Canvas
        const dom = renderer.domElement;
        const raycaster = new THREE.Raycaster();
        const mouseNdc = new THREE.Vector2();
        let dragPtr = null, dragStartX = 0, dragStartY = 0, lastX = 0, lastY = 0, draggedDist = 0;

        dom.addEventListener('pointerdown', e => {
            if (modalOpen) return;
            dragPtr = e.pointerId;
            dragStartX = lastX = e.clientX;
            dragStartY = lastY = e.clientY;
            draggedDist = 0;
            dom.setPointerCapture(e.pointerId);
        });
        dom.addEventListener('pointermove', e => {
            if (e.pointerId !== dragPtr) return;
            const dx = e.clientX - lastX;
            const dy = e.clientY - lastY;
            lastX = e.clientX;
            lastY = e.clientY;
            draggedDist += Math.hypot(dx, dy);
            camState.yaw -= dx * 0.0065;
            camState.pitch = Math.max(0.18, Math.min(1.05, camState.pitch + dy * 0.005));
        });
        dom.addEventListener('pointerup', e => {
            if (e.pointerId !== dragPtr) return;
            dragPtr = null;
            // Jika tap singkat (bukan drag), cek apakah klik objek pos target
            if (draggedDist < 10) {
                mouseNdc.x = (e.clientX / window.innerWidth) * 2 - 1;
                mouseNdc.y = -(e.clientY / window.innerHeight) * 2 + 1;
                raycaster.setFromCamera(mouseNdc, camera);
                const targets = [];
                posMeshes.forEach(pm => targets.push(pm.coreMesh, pm.labelSprite));
                const hits = raycaster.intersectObjects(targets, false);
                if (hits.length > 0 && hits[0].object.userData.posId) {
                    walkToPosById(hits[0].object.userData.posId);
                }
            }
        });
        dom.addEventListener('wheel', e => {
            camState.dist = Math.max(8, Math.min(24, camState.dist + e.deltaY * 0.01));
        }, { passive: true });
    }

    function walkToPosById(posId) {
        const pos = GAME_CFG.posList.find(p => p.id === posId);
        if (!pos) return;
        document.getElementById('targetDrawer').classList.remove('open');
        const distNow = Math.hypot(pos.pos_x - playerState.x, pos.pos_z - playerState.z);
        if (distNow <= 4.3) {
            openTargetModal(pos);
            return;
        }
        autoWalkTarget = { x: pos.pos_x, z: pos.pos_z, posObj: pos };
    }

    function autoWalkNextTarget() {
        const next = getNextRequiredPos();
        if (!next) {
            if (GAME_CFG.posList.length > 0) showVictoryOverlay();
            return;
        }
        walkToPosById(next.id);
    }

    // =========================================================================
    // MAIN ANIMATION LOOP
    // =========================================================================
    let prevTime = performance.now();
    function animate() {
        requestAnimationFrame(animate);
        const now = performance.now();
        const dt = Math.min(0.05, (now - prevTime) / 1000);
        prevTime = now;
        const elapsed = now * 0.001;

        // 1. Input gerakan avatar
        let moveX = 0, moveZ = 0;
        if (!modalOpen) {
            let ix = joyVec.x;
            let iy = joyVec.y;
            if (keys['KeyW'] || keys['ArrowUp']) iy -= 1;
            if (keys['KeyS'] || keys['ArrowDown']) iy += 1;
            if (keys['KeyA'] || keys['ArrowLeft']) ix -= 1;
            if (keys['KeyD'] || keys['ArrowRight']) ix += 1;

            const mag = Math.hypot(ix, iy);
            if (mag > 0.12) {
                autoWalkTarget = null;
                ix /= Math.max(1, mag);
                iy /= Math.max(1, mag);
                // Gerak relatif terhadap sudut kamera
                const sinY = Math.sin(camState.yaw);
                const cosY = Math.cos(camState.yaw);
                moveX = ix * cosY + iy * sinY;
                moveZ = -ix * sinY + iy * cosY;
            } else if (autoWalkTarget) {
                const dx = autoWalkTarget.x - playerState.x;
                const dz = autoWalkTarget.z - playerState.z;
                const d = Math.hypot(dx, dz);
                if (d > 2.6) {
                    moveX = dx / d;
                    moveZ = dz / d;
                } else {
                    const arrivedPos = autoWalkTarget.posObj;
                    autoWalkTarget = null;
                    if (arrivedPos) openTargetModal(arrivedPos);
                }
            }
        }

        const moving = Math.hypot(moveX, moveZ) > 0.05;
        if (moving) {
            playerState.x = Math.max(-WORLD_LIMIT, Math.min(WORLD_LIMIT, playerState.x + moveX * playerState.speed * dt));
            playerState.z = Math.max(-WORLD_LIMIT, Math.min(WORLD_LIMIT, playerState.z + moveZ * playerState.speed * dt));
            const targetYaw = Math.atan2(moveX, moveZ);
            let diff = targetYaw - playerState.yaw;
            while (diff > Math.PI) diff -= Math.PI * 2;
            while (diff < -Math.PI) diff += Math.PI * 2;
            playerState.yaw += diff * Math.min(1, dt * 12);

            playerState.walkCycle += dt * 11;
            const swing = Math.sin(playerState.walkCycle) * 0.55;
            leftLeg.rotation.x = swing;
            rightLeg.rotation.x = -swing;
            leftArm.rotation.x = -swing * 0.8;
            rightArm.rotation.x = swing * 0.8;
            playerGroup.position.y = Math.abs(Math.sin(playerState.walkCycle)) * 0.12;
        } else {
            leftLeg.rotation.x *= 0.85;
            rightLeg.rotation.x *= 0.85;
            leftArm.rotation.x *= 0.85;
            rightArm.rotation.x *= 0.85;
            playerGroup.position.y *= 0.85;
        }

        playerGroup.position.x = playerState.x;
        playerGroup.position.z = playerState.z;
        playerGroup.rotation.y = playerState.yaw;

        // 2. Animasi Pos Target & Cek Kedekatan
        let bestNear = null, bestNearDist = 4.5;
        let nextIncomplete = getNextRequiredPos();
        let guideTarget = nextIncomplete;

        posMeshes.forEach((pm, idx) => {
            pm.coreMesh.rotation.y = elapsed * 1.1 + idx;
            pm.coreMesh.position.y = (pm.pos.ikon_objek === 'portal' ? 2.4 : 2.15) + Math.sin(elapsed * 2.4 + idx) * 0.22;
            const pulse = 1 + Math.sin(elapsed * 3 + idx) * 0.06;
            pm.ringMesh.scale.set(pulse, pulse, 1);

            const d = Math.hypot(pm.pos.pos_x - playerState.x, pm.pos.pos_z - playerState.z);
            if (d < bestNearDist) {
                bestNearDist = d;
                bestNear = pm.pos;
            }
        });

        // Kompas arah menuju target berikutnya
        if (guideTarget) {
            compassArrow.visible = true;
            const angToTarget = Math.atan2(guideTarget.pos_x - playerState.x, guideTarget.pos_z - playerState.z);
            compassArrow.rotation.y = angToTarget - playerState.yaw;
        } else {
            compassArrow.visible = false;
        }

        nearestPos = bestNear;
        const btnInt = document.getElementById('btnInteract');
        if (nearestPos && !modalOpen) {
            btnInt.style.display = 'inline-flex';
            document.getElementById('btnInteractLabel').textContent = (nearestPos.completed ? 'Lihat Pos ' : 'Buka Pos ') + nearestPos.urutan;
        } else {
            btnInt.style.display = 'none';
        }

        // 3. Lingkungan & Partikel
        if (cloudsGroup) {
            cloudsGroup.children.forEach((c, i) => {
                c.position.x += dt * (0.6 + (i % 3) * 0.25);
                if (c.position.x > 55) c.position.x = -55;
            });
        }
        if (floatersGroup) {
            floatersGroup.children.forEach(f => {
                f.position.y = f.userData.baseY + Math.sin(elapsed * 1.8 + f.userData.phase) * 0.5;
                f.rotation.y += dt;
            });
        }
        if (waterMesh) {
            waterMesh.position.y = -0.35 + Math.sin(elapsed * 1.4) * 0.08;
        }

        for (let i = particles.length - 1; i >= 0; i--) {
            const pt = particles[i];
            pt.life -= dt * 0.9;
            if (pt.life <= 0) {
                scene.remove(pt.mesh);
                particles.splice(i, 1);
            } else {
                pt.vy -= 9.5 * dt;
                pt.mesh.position.x += pt.vx * dt;
                pt.mesh.position.y += pt.vy * dt;
                pt.mesh.position.z += pt.vz * dt;
                pt.mesh.material.opacity = pt.life;
            }
        }

        // 4. Kamera Third-Person Smooth Follow
        const camX = playerState.x + Math.sin(camState.yaw) * Math.cos(camState.pitch) * camState.dist;
        const camY = 2.0 + Math.sin(camState.pitch) * camState.dist;
        const camZ = playerState.z + Math.cos(camState.yaw) * Math.cos(camState.pitch) * camState.dist;
        camera.position.lerp(new THREE.Vector3(camX, camY, camZ), Math.min(1, dt * 8));
        camera.lookAt(playerState.x, 1.9, playerState.z);

        renderer.render(scene, camera);
    }

    // =========================================================================
    // MODAL TANTANGAN TARGET & SUBMIT AJAX
    // =========================================================================
    function openNearestTarget() {
        if (nearestPos) openTargetModal(nearestPos);
    }

    function openTargetModal(pos) {
        if (isPosLocked(pos)) {
            playTone([240, 190], 0.14, 'sawtooth');
            alert('Misi ini memakai mode berurutan. Selesaikan Pos Target sebelumnya terlebih dahulu!');
            return;
        }
        currentTargetPos = pos;
        selectedPGChoice = pos.jawaban_siswa || '';
        modalOpen = true;
        playTone([520, 660], 0.1);

        document.getElementById('modalPosBadge').textContent = 'POS TARGET #' + pos.urutan + ' • BOBOT ' + pos.bobot_skor;
        document.getElementById('modalPosTitle').textContent = pos.judul_target;
        document.getElementById('modalPosKompetensi').textContent = pos.kompetensi ? ('TP: ' + pos.kompetensi) : '';
        document.getElementById('modalTargetHeader').style.background = `linear-gradient(135deg, #0f172a, ${pos.warna_marker || '#4f46e5'})`;

        const mBox = document.getElementById('modalMateriBox');
        if (pos.materi_ringkas && pos.materi_ringkas.trim() !== '') {
            mBox.classList.remove('d-none');
            document.getElementById('modalMateriText').textContent = pos.materi_ringkas;
        } else {
            mBox.classList.add('d-none');
        }

        document.getElementById('modalPertanyaan').textContent = pos.pertanyaan || 'Selesaikan target pembelajaran pada pos ini.';

        const keyHint = document.getElementById('modalPreviewKeyHint');
        if (GAME_CFG.isPreview && pos.preview_key) {
            keyHint.classList.remove('d-none');
            keyHint.innerHTML = '<i class="bi bi-key-fill me-1"></i> <strong>Kunci (Hanya terlihat di Pratinjau Guru):</strong> ' + escapeHtml(pos.preview_key);
        } else {
            keyHint.classList.add('d-none');
        }

        const inputArea = document.getElementById('modalInputArea');
        const disabledAttr = pos.completed ? 'disabled' : '';

        if (pos.tipe_tantangan === 'pilihan_ganda') {
            let html = '<div class="d-flex flex-column gap-2">';
            ['A', 'B', 'C', 'D'].forEach(letter => {
                const txt = pos.opsi ? (pos.opsi[letter] || '') : '';
                if (!txt) return;
                const sel = (selectedPGChoice.toUpperCase() === letter) ? 'selected' : '';
                html += `
                    <button type="button" class="choice-btn ${sel}" ${disabledAttr} onclick="pickPG('${letter}', this)">
                        <span class="choice-letter">${letter}</span>
                        <span>${escapeHtml(txt)}</span>
                    </button>`;
            });
            html += '</div>';
            inputArea.innerHTML = html;
        } else if (pos.tipe_tantangan === 'isian_singkat') {
            inputArea.innerHTML = `
                <label class="form-label small fw-semibold text-secondary">Jawaban Singkat Kamu:</label>
                <input type="text" id="inputTeksTarget" class="form-control form-control-lg rounded-3" ${disabledAttr}
                       value="${escapeHtml(pos.jawaban_siswa || '')}" placeholder="Ketik jawabanmu di sini...">`;
        } else {
            const ph = pos.tipe_tantangan === 'studi_kasus'
                ? 'Tuliskan analisis dan solusi konkretmu (minimal 15 karakter)...'
                : 'Tuliskan refleksi singkat pemahamanmu dari materi di atas...';
            inputArea.innerHTML = `
                <label class="form-label small fw-semibold text-secondary">${pos.tipe_tantangan === 'studi_kasus' ? 'Analisis Studi Kasus:' : 'Refleksi / Bukti Pemahaman:'}</label>
                <textarea id="inputTeksTarget" rows="4" class="form-control rounded-3" ${disabledAttr} placeholder="${ph}">${escapeHtml(pos.jawaban_siswa || '')}</textarea>`;
        }

        const fb = document.getElementById('modalFeedbackBox');
        const btnSub = document.getElementById('btnSubmitTarget');
        if (pos.completed) {
            btnSub.classList.add('d-none');
            showFeedbackInModal(pos.is_benar, pos.skor_diperoleh, pos.bobot_skor, pos.pembahasan);
        } else {
            btnSub.classList.remove('d-none');
            btnSub.disabled = false;
            btnSub.innerHTML = '<i class="bi bi-send-check-fill me-1"></i> Kirim Jawaban Target';
            fb.classList.add('d-none');
        }

        const modalEl = document.getElementById('modalTarget');
        const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        modal.show();
    }

    document.getElementById('modalTarget').addEventListener('hidden.bs.modal', () => {
        modalOpen = false;
        const doneCount = GAME_CFG.posList.filter(p => p.completed).length;
        if (doneCount >= GAME_CFG.posList.length && !victoryShown) {
            setTimeout(showVictoryOverlay, 350);
        }
    });

    function pickPG(letter, el) {
        selectedPGChoice = letter;
        document.querySelectorAll('#modalInputArea .choice-btn').forEach(b => b.classList.remove('selected'));
        el.classList.add('selected');
    }

    function showFeedbackInModal(isBenar, skor, maks, pembahasan) {
        const fb = document.getElementById('modalFeedbackBox');
        fb.classList.remove('d-none');
        fb.className = 'rounded-4 p-3 mb-2 ' + (isBenar ? 'bg-success bg-opacity-10 border border-success-subtle text-success-emphasis' : 'bg-danger bg-opacity-10 border border-danger-subtle text-danger-emphasis');
        fb.innerHTML = `
            <div class="fw-bold mb-1">
                <i class="bi ${isBenar ? 'bi-check-circle-fill text-success' : 'bi-x-circle-fill text-danger'} me-1"></i>
                ${isBenar ? 'Target Tuntas! (+' + skor + ' / ' + maks + ' poin)' : 'Jawaban Kurang Tepat (0 / ' + maks + ' poin)'}
            </div>
            ${pembahasan ? '<div class="small text-dark mt-1">' + escapeHtml(pembahasan) + '</div>' : ''}`;
    }

    async function submitCurrentTarget() {
        if (!currentTargetPos) return;
        let jawaban = '';
        if (currentTargetPos.tipe_tantangan === 'pilihan_ganda') {
            jawaban = selectedPGChoice;
            if (!jawaban) {
                alert('Pilih salah satu opsi A, B, C, atau D terlebih dahulu.');
                return;
            }
        } else {
            const inp = document.getElementById('inputTeksTarget');
            jawaban = inp ? inp.value.trim() : '';
            if (jawaban.length < 2) {
                alert('Isi jawabanmu terlebih dahulu sebelum mengirim.');
                return;
            }
        }

        const btnSub = document.getElementById('btnSubmitTarget');
        btnSub.disabled = true;
        btnSub.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Menilai...';

        // Mode Pratinjau Guru (simulasi lokal tanpa mengubah nilai siswa)
        if (GAME_CFG.isPreview) {
            let isBenar = true;
            const tipe = currentTargetPos.tipe_tantangan;
            if (tipe === 'pilihan_ganda') {
                isBenar = (jawaban.toUpperCase() === (currentTargetPos.preview_key || '').toUpperCase());
            } else if (tipe === 'isian_singkat') {
                const keysArr = (currentTargetPos.preview_key || '').toLowerCase().split(',').map(s => s.trim()).filter(Boolean);
                const low = jawaban.toLowerCase();
                isBenar = keysArr.some(k => low === k || (k.length >= 4 && low.includes(k)));
            }
            const skor = isBenar ? Number(currentTargetPos.bobot_skor) : 0;
            currentTargetPos.completed = true;
            currentTargetPos.is_benar = isBenar;
            currentTargetPos.skor_diperoleh = skor;
            currentTargetPos.jawaban_siswa = jawaban;

            playTone(isBenar ? [523, 659, 784] : [260, 210], 0.16);
            showFeedbackInModal(isBenar, skor, currentTargetPos.bobot_skor, currentTargetPos.pembahasan);
            btnSub.classList.add('d-none');
            refreshCheckpointVisual(currentTargetPos.id);
            updateHUD();
            return;
        }

        // Mode Siswa: Simpan & Nilai di Server
        try {
            const fd = new FormData();
            fd.append('sesi_id', GAME_CFG.sesi.id);
            fd.append('pos_id', currentTargetPos.id);
            fd.append('jawaban', jawaban);

            const res = await fetch(GAME_CFG.submitUrl, { method: 'POST', body: fd });
            const json = await res.json();
            if (!json.ok) {
                alert(json.message || 'Gagal menyimpan jawaban.');
                btnSub.disabled = false;
                btnSub.innerHTML = '<i class="bi bi-send-check-fill me-1"></i> Kirim Jawaban Target';
                return;
            }

            currentTargetPos.completed = true;
            currentTargetPos.is_benar = !!json.is_benar;
            currentTargetPos.skor_diperoleh = Number(json.skor_diperoleh || 0);
            currentTargetPos.jawaban_siswa = jawaban;
            currentTargetPos.pembahasan = json.pembahasan || '';
            if (json.sesi) GAME_CFG.sesi = json.sesi;

            playTone(json.is_benar ? [523, 659, 784] : [260, 210], 0.16);
            showFeedbackInModal(json.is_benar, currentTargetPos.skor_diperoleh, currentTargetPos.bobot_skor, currentTargetPos.pembahasan);
            btnSub.classList.add('d-none');
            refreshCheckpointVisual(currentTargetPos.id);
            updateHUD();
        } catch (err) {
            alert('Koneksi bermasalah saat menyimpan jawaban. Coba lagi.');
            btnSub.disabled = false;
            btnSub.innerHTML = '<i class="bi bi-send-check-fill me-1"></i> Kirim Jawaban Target';
        }
    }

    function confirmFinishMisi() {
        if (confirm('Masih ada pos target yang belum dikerjakan. Yakin ingin mengakhiri misi dan menyimpan nilaimu sekarang?')) {
            finishMisiNow(false);
        }
    }

    async function finishMisiNow(timeUp) {
        if (!GAME_CFG.isPreview && GAME_CFG.sesi) {
            try {
                const fd = new FormData();
                fd.append('sesi_id', GAME_CFG.sesi.id);
                const res = await fetch(GAME_CFG.finishUrl, { method: 'POST', body: fd });
                const json = await res.json();
                if (json.ok && json.sesi) GAME_CFG.sesi = json.sesi;
            } catch (e) {}
        }
        showVictoryOverlay(timeUp);
    }

    function showVictoryOverlay(timeUp = false) {
        victoryShown = true;
        const score = computeLocalScore();
        const kkm = GAME_CFG.misi.kkm;
        const tuntas = score >= kkm;
        const doneCount = GAME_CFG.posList.filter(p => p.completed).length;

        playTone([523, 659, 784, 1046], 0.22);

        document.getElementById('vicScore').textContent = Math.round(score);
        document.getElementById('vicTitle').textContent = timeUp ? 'Waktu Habis — Misi Selesai!' : (GAME_CFG.isPreview ? 'Pratinjau 3D Selesai!' : 'Misi 3D Selesai!');
        document.getElementById('vicSubtitle').textContent = GAME_CFG.isPreview
            ? 'Mode pratinjau guru tidak disimpan ke daftar nilai siswa.'
            : (tuntas ? 'Hebat! Nilai simulasi 3D kamu sudah tercatat untuk guru.' : 'Nilai sudah tercatat. Kamu masih bisa mencoba lagi jika kuota percobaan tersedia.');

        const badge = document.getElementById('vicStatusBadge');
        badge.textContent = tuntas ? 'TUNTAS (≥ KKM ' + kkm + ')' : 'BELUM TUNTAS (KKM ' + kkm + ')';
        badge.className = 'badge rounded-pill mx-auto mb-2 px-3 py-1 ' + (tuntas ? 'bg-success text-white' : 'bg-warning text-dark');

        const iconWrap = document.getElementById('vicIconWrap');
        iconWrap.style.background = tuntas ? '#dcfce7' : '#fef3c7';
        iconWrap.style.color = tuntas ? '#16a34a' : '#d97706';

        document.getElementById('vicMeta').textContent = `Target Diselesaikan: ${doneCount}/${GAME_CFG.posList.length} • KKM: ${kkm}`;

        let sumHtml = '<div class="list-group list-group-flush">';
        GAME_CFG.posList.forEach(p => {
            sumHtml += `
                <div class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                    <span class="text-truncate me-2">Pos ${p.urutan}: ${escapeHtml(p.judul_target)}</span>
                    <span class="badge rounded-pill ${p.completed ? (p.is_benar ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger') : 'bg-secondary-subtle text-secondary'}">
                        ${p.completed ? ('+' + p.skor_diperoleh + '/' + p.bobot_skor) : 'Terlewat'}
                    </span>
                </div>`;
        });
        sumHtml += '</div>';
        document.getElementById('vicPosSummary').innerHTML = sumHtml;

        document.getElementById('victoryOverlay').classList.add('show');
    }

    // Boot
    updateHUD();
    init3D();
    </script>
</body>
</html>
