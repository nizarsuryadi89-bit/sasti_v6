<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kiosk Absensi Gerbang - SASTI</title>
    <link rel="icon" href="<?= base_url('assets/logo_patas.png') ?>" type="image/png">
    
    <!-- PWA Configuration -->
    <link rel="manifest" href="<?= base_url('manifest_kiosk.json') ?>">
    <meta name="theme-color" content="#0f172a">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="SASTI Gate">
    <link rel="apple-touch-icon" href="<?= base_url('assets/pwa/apple-touch-icon.png') ?>">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --bg-dark-1: #090e17;
            --bg-dark-2: #131c2e;
            --card-bg: rgba(23, 32, 54, 0.75);
            --card-border: rgba(255, 255, 255, 0.1);
            --accent-blue: #38bdf8;
            --accent-green: #10b981;
            --accent-warning: #f59e0b;
            --accent-red: #ef4444;
        }

        body {
            background: radial-gradient(circle at 50% 20%, #1e293b 0%, #090e17 80%);
            min-height: 100vh;
            color: #f8fafc;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            overflow-x: hidden;
            user-select: none;
        }

        /* Top Kiosk Navbar */
        .kiosk-nav {
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            padding: 0.8rem 1.5rem;
        }

        .pulse-beacon {
            width: 12px;
            height: 12px;
            background-color: var(--accent-green);
            border-radius: 50%;
            display: inline-block;
            box-shadow: 0 0 0 rgba(16, 185, 129, 0.7);
            animation: pulse-green 2s infinite;
        }

        @keyframes pulse-green {
            0% {
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
            }
            70% {
                box-shadow: 0 0 0 10px rgba(16, 185, 129, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
            }
        }

        /* Scanner Radar Box */
        .scanner-card {
            background: var(--card-bg);
            backdrop-filter: blur(16px);
            border: 1px solid var(--card-border);
            border-radius: 28px;
            box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.7);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .scan-radar-zone {
            width: 100%;
            height: 380px;
            border-radius: 20px;
            background: rgba(2, 6, 23, 0.6);
            border: 2px dashed rgba(56, 189, 248, 0.35);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .laser-beam {
            position: absolute;
            left: 5%;
            width: 90%;
            height: 3px;
            background: linear-gradient(90deg, transparent, #38bdf8, #818cf8, transparent);
            box-shadow: 0 0 18px 4px rgba(56, 189, 248, 0.8);
            animation: scanLaser 2.2s ease-in-out infinite alternate;
        }

        @keyframes scanLaser {
            0% {
                top: 8%;
                opacity: 0.3;
            }
            50% {
                opacity: 1;
            }
            100% {
                top: 88%;
                opacity: 0.3;
            }
        }

        /* Result Display Card (Pop-in) */
        .student-result-card {
            display: none;
            animation: popIn 0.35s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        @keyframes popIn {
            0% {
                opacity: 0;
                transform: scale(0.92);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        .student-avatar {
            width: 150px;
            height: 180px;
            object-fit: cover;
            border-radius: 18px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5);
            border: 4px solid #38bdf8;
        }

        .status-badge-lg {
            font-size: 1.25rem;
            padding: 0.6rem 1.6rem;
            border-radius: 50rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }

        /* Stat cards */
        .stat-card {
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 18px;
            padding: 1.25rem;
            backdrop-filter: blur(10px);
            transition: transform 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
        }

        /* Recent table */
        .table-custom {
            color: #e2e8f0;
        }
        .table-custom thead th {
            background: rgba(30, 41, 59, 0.8);
            border-color: rgba(255, 255, 255, 0.08);
            color: #94a3b8;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .table-custom tbody td {
            border-color: rgba(255, 255, 255, 0.05);
            background: transparent;
            vertical-align: middle;
            padding: 0.85rem 1rem;
        }
        .table-custom tbody tr:hover {
            background: rgba(255, 255, 255, 0.03);
        }

        .timer-progress {
            height: 5px;
            width: 100%;
            background: rgba(255, 255, 255, 0.1);
            position: absolute;
            bottom: 0;
            left: 0;
        }
        .timer-progress-fill {
            height: 100%;
            width: 100%;
            background: #38bdf8;
            transition: width 2.5s linear;
        }

        /* Hidden scanner input that keeps auto-focus */
        #scannerInput {
            position: fixed;
            top: -100px;
            left: -100px;
            opacity: 0;
            pointer-events: none;
        }
    </style>
</head>

<body>
    <!-- Hidden input to trap scanner keystrokes -->
    <input type="text" id="scannerInput" autocomplete="off" autofocus>

    <!-- Top Navbar -->
    <nav class="kiosk-nav fixed-top d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-3">
            <img src="<?= base_url('assets/logo_patas.png') ?>" alt="Logo" width="42" height="42">
            <div>
                <h5 class="mb-0 fw-bold tracking-wide text-white">SASTI GATE SCANNER</h5>
                <small class="text-secondary">Sistem Absensi Gerbang Sekolah</small>
            </div>
        </div>

        <!-- Center: Status Ready -->
        <div class="d-none d-md-flex align-items-center gap-2 px-3 py-1.5 rounded-pill" style="background: rgba(16, 185, 129, 0.12); border: 1px solid rgba(16, 185, 129, 0.25);">
            <span class="pulse-beacon"></span>
            <span class="text-success fw-bold small text-uppercase" id="scannerStateLabel">Scanner QR Siaga</span>
        </div>

        <!-- Right: Time & Controls -->
        <div class="d-flex align-items-center gap-3">
            <div class="text-end d-none d-sm-block">
                <div class="fw-bold text-white fs-5" id="liveClock">--:--:-- WIB</div>
                <div class="text-secondary small" id="liveDate"><?= date('d F Y') ?></div>
            </div>

            <div class="btn-group">
                <button type="button" id="btnInstallPwa" class="btn btn-warning btn-sm rounded-pill px-3 me-2 fw-semibold shadow-sm" style="display: none;" title="Pasang sebagai Aplikasi Desktop / Tablet">
                    <i class="bi bi-download me-1"></i> <span class="d-none d-md-inline">Install PWA</span>
                </button>
                <button type="button" id="btnToggleAudio" class="btn btn-outline-light btn-sm rounded-pill px-3 me-2" title="Suara Sambutan">
                    <i class="bi bi-volume-up-fill" id="audioIcon"></i> <span class="d-none d-lg-inline ms-1">Audio</span>
                </button>
                <button type="button" class="btn btn-outline-info btn-sm rounded-pill px-3 me-2" data-bs-toggle="modal" data-bs-target="#manualModal">
                    <i class="bi bi-search"></i> <span class="d-none d-lg-inline ms-1">Cari Siswa</span>
                </button>
                <button type="button" id="btnFullscreen" class="btn btn-outline-secondary btn-sm rounded-pill px-3" title="Mode Layar Penuh">
                    <i class="bi bi-arrows-fullscreen"></i>
                </button>
            </div>
        </div>
    </nav>

    <!-- Main Container -->
    <div class="container-fluid px-3 px-md-5" style="padding-top: 5.5rem; padding-bottom: 2.5rem;">
        <?php $hari_ini = date('N'); ?>
        <?php if ($hari_ini >= 6): ?>
            <!-- Akhir Pekan Block -->
            <div class="row mt-4">
                <div class="col-12 col-md-8 mx-auto text-center py-5">
                    <div class="p-5 rounded-4 shadow-lg" style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2);">
                        <i class="bi bi-calendar-x text-danger display-1 mb-3 d-block"></i>
                        <h2 class="fw-bold text-white">SISTEM GERBANG DINONAKTIFKAN</h2>
                        <p class="text-muted fs-5">Hari ini akhir pekan (Sabtu / Minggu). Sistem absensi gerbang otomatis dinonaktifkan.</p>
                        <a href="<?= base_url('absensi/admin') ?>" class="btn btn-outline-light rounded-pill px-4 mt-2">Masuk ke Panel Admin</a>
                    </div>
                </div>
            </div>
        <?php else: ?>

            <div class="row g-4 mt-1">
                <!-- LEFT COLUMN: Main Scanner & Welcoming Result Display -->
                <div class="col-12 col-xl-7">
                    <div class="scanner-card p-4 p-md-5 h-100 d-flex flex-column justify-content-between position-relative">
                        
                        <!-- VIEW 1: STANDBY RADAR -->
                        <div id="standbyView">
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <div>
                                    <h4 class="fw-bold text-white mb-1"><i class="bi bi-qr-code-scan text-info me-2"></i>PEMINDAI KARTU GERBANG</h4>
                                    <p class="text-secondary small mb-0">Arahkan QR Code kartu pelajar ke arah laser scanner</p>
                                </div>
                                <div class="badge bg-primary bg-opacity-20 text-info border border-info border-opacity-25 px-3 py-2 rounded-pill">
                                    <i class="bi bi-broadcast me-1"></i> Mode Otomatis
                                </div>
                            </div>

                            <div class="scan-radar-zone my-3">
                                <div class="laser-beam"></div>
                                <div class="text-center position-relative" style="z-index: 2;">
                                    <div class="mb-3">
                                        <i class="bi bi-upc-scan text-info opacity-75" style="font-size: 5.5rem;"></i>
                                    </div>
                                    <h5 class="fw-bold text-white mb-2">SIAP MEMINDAI</h5>
                                    <p class="text-secondary small mb-0 px-4">Dekatkan kartu berjarak sekitar 5 - 15 cm di depan alat scan</p>
                                </div>
                            </div>

                            <div class="d-flex align-items-center justify-content-between mt-3 text-secondary small">
                                <div><i class="bi bi-check-circle-fill text-success me-1"></i> Respon Instan (< 200ms)</div>
                                <div><i class="bi bi-shield-check text-info me-1"></i> Anti-Double Tap Aktif</div>
                                <div><i class="bi bi-keyboard text-secondary me-1"></i> Focus Lock Auto</div>
                            </div>
                        </div>

                        <!-- VIEW 2: STUDENT POPUP CARD RESULT -->
                        <div id="resultView" class="student-result-card">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge bg-secondary bg-opacity-25 text-light px-3 py-1.5 rounded-pill small" id="resWaktuScan">--:-- WIB</span>
                                <span class="badge bg-primary bg-opacity-25 text-info px-3 py-1.5 rounded-pill small">Siswa Teridentifikasi</span>
                            </div>

                            <div class="row align-items-center g-4 my-2">
                                <div class="col-12 col-sm-4 text-center">
                                    <img src="<?= base_url('assets/foto_siswa/default.png') ?>" alt="Foto Siswa" id="resFotoSiswa" class="student-avatar">
                                </div>
                                <div class="col-12 col-sm-8 text-center text-sm-start">
                                    <div id="resBadgeStatus" class="mb-3">
                                        <!-- Badge injected dynamically -->
                                    </div>
                                    <h3 class="fw-bold text-white text-uppercase mb-2 text-truncate" id="resNamaSiswa">NAMA LENGKAP SISWA</h3>
                                    <div class="text-info fs-5 fw-semibold mb-1" id="resKelasSiswa">KELAS X-1</div>
                                    <div class="text-secondary font-monospace" id="resNimSiswa">NIS: 242510001</div>
                                    <div class="mt-3 text-muted small" id="resPesanKhusus">Absensi masuk berhasil disimpan ke server.</div>
                                </div>
                            </div>

                            <div class="timer-progress">
                                <div id="timerProgressFill" class="timer-progress-fill"></div>
                            </div>
                        </div>

                        <!-- Fallback / Silent Snapshot Canvas (Optional Anti-Fraud) -->
                        <video id="silentVideo" width="320" height="240" autoplay playsinline muted style="display: none;"></video>
                        <canvas id="silentCanvas" width="320" height="240" style="display: none;"></canvas>

                    </div>
                </div>

                <!-- RIGHT COLUMN: Realtime Statistics & Recent Scans -->
                <div class="col-12 col-xl-5">
                    <div class="d-flex flex-column gap-4">
                        
                        <!-- Row of Stat Boxes -->
                        <div class="row g-3">
                            <div class="col-6 col-sm-3 col-xl-6">
                                <div class="stat-card">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <span class="text-secondary small fw-bold text-uppercase">Sudah Absen</span>
                                        <i class="bi bi-person-check text-success fs-4"></i>
                                    </div>
                                    <h2 class="fw-bold text-white mt-2 mb-0" id="statSudahAbsen"><?= number_format($statistik['sudah_absen']) ?></h2>
                                    <small class="text-muted">Dari total <?= number_format($statistik['total_siswa']) ?> siswa</small>
                                </div>
                            </div>
                            <div class="col-6 col-sm-3 col-xl-6">
                                <div class="stat-card">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <span class="text-secondary small fw-bold text-uppercase">Tepat Waktu</span>
                                        <i class="bi bi-award text-info fs-4"></i>
                                    </div>
                                    <h2 class="fw-bold text-info mt-2 mb-0" id="statHadir"><?= number_format($statistik['hadir']) ?></h2>
                                    <small class="text-muted">Sebelum 06:31:00</small>
                                </div>
                            </div>
                            <div class="col-6 col-sm-3 col-xl-6">
                                <div class="stat-card">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <span class="text-secondary small fw-bold text-uppercase">Kesiangan</span>
                                        <i class="bi bi-clock-history text-warning fs-4"></i>
                                    </div>
                                    <h2 class="fw-bold text-warning mt-2 mb-0" id="statKesiangan"><?= number_format($statistik['terlambat']) ?></h2>
                                    <small class="text-muted">Tercatat terlambat</small>
                                </div>
                            </div>
                            <div class="col-6 col-sm-3 col-xl-6">
                                <div class="stat-card">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <span class="text-secondary small fw-bold text-uppercase">Persentase</span>
                                        <i class="bi bi-pie-chart text-primary fs-4"></i>
                                    </div>
                                    <h2 class="fw-bold text-primary mt-2 mb-0" id="statPersentase"><?= number_format($statistik['persentase'], 1) ?>%</h2>
                                    <small class="text-muted">Kehadiran hari ini</small>
                                </div>
                            </div>
                        </div>

                        <!-- Recent Attendance Feed Table -->
                        <div class="card border-0 shadow-lg rounded-4 overflow-hidden" style="background: var(--card-bg); border: 1px solid var(--card-border);">
                            <div class="card-header bg-transparent border-0 px-4 pt-4 pb-2 d-flex justify-content-between align-items-center">
                                <h6 class="fw-bold text-white mb-0">
                                    <i class="bi bi-activity text-info me-2"></i>Riwayat Terakhir Gerbang
                                </h6>
                                <span class="badge bg-secondary bg-opacity-25 text-secondary small">10 Terakhir</span>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive" style="max-height: 380px; overflow-y: auto;">
                                    <table class="table table-custom mb-0">
                                        <thead>
                                            <tr>
                                                <th style="width: 80px;" class="text-center">Jam</th>
                                                <th>Nama Siswa</th>
                                                <th>Kelas</th>
                                                <th class="text-center">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tbodyRecentAbsen">
                                            <?php if (!empty($absen_terbaru)): ?>
                                                <?php foreach ($absen_terbaru as $absen): ?>
                                                    <tr>
                                                        <td class="text-center text-info font-monospace fw-bold">
                                                            <?= date('H:i:s', strtotime($absen->jam)) ?>
                                                        </td>
                                                        <td>
                                                            <div class="fw-bold text-white"><?= html_escape($absen->nama ?: '-') ?></div>
                                                            <small class="text-muted"><?= html_escape($absen->nim ?: '-') ?></small>
                                                        </td>
                                                        <td class="text-light"><?= html_escape($absen->rombel_nama ?: '-') ?></td>
                                                        <td class="text-center">
                                                            <?php if ($absen->keterangan == 'terlambat' || $absen->keterangan == 'kesiangan'): ?>
                                                                <span class="badge bg-warning bg-opacity-20 text-warning border border-warning border-opacity-25 px-2 py-1 rounded-pill">
                                                                    <i class="bi bi-clock me-1"></i>Kesiangan
                                                                </span>
                                                            <?php else: ?>
                                                                <span class="badge bg-success bg-opacity-20 text-success border border-success border-opacity-25 px-2 py-1 rounded-pill">
                                                                    <i class="bi bi-check-circle me-1"></i>Hadir
                                                                </span>
                                                            <?php endif; ?>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr id="emptyRecentRow">
                                                    <td colspan="4" class="text-center text-muted py-5">
                                                        <i class="bi bi-inbox fs-2 d-block mb-2 opacity-50"></i>
                                                        Belum ada absensi tercatat hari ini
                                                    </td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        <?php endif; ?>
    </div>

    <!-- Modal Input Manual Siswa (Darurat / Kartu Ketinggalan) -->
    <div class="modal fade" id="manualModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-white" style="background: #1e293b; border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 20px;">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold"><i class="bi bi-person-badge text-info me-2"></i>Absen Manual Siswa</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="text-secondary small mb-3">Gunakan opsi ini jika kartu pelajar siswa hilang atau tertinggal.</p>
                    <div class="mb-3 position-relative">
                        <label class="form-label small text-secondary fw-semibold">Cari Nama Siswa atau NIS/NIM</label>
                        <div class="input-group">
                            <span class="input-group-text bg-dark border-secondary text-secondary"><i class="bi bi-search"></i></span>
                            <input type="text" class="form-control bg-dark text-white border-secondary" id="searchManualInput" placeholder="Ketik minimal 2 huruf..." autocomplete="off">
                        </div>
                    </div>

                    <div class="list-group rounded-3 overflow-hidden" id="searchResultList" style="max-height: 250px; overflow-y: auto;">
                        <div class="text-center text-muted small py-4">Ketik nama atau NIM siswa di atas</div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // --- 1. CLOCK LOGIC ---
        function updateClock() {
            const now = new Date();
            const h = String(now.getHours()).padStart(2, '0');
            const m = String(now.getMinutes()).padStart(2, '0');
            const s = String(now.getSeconds()).padStart(2, '0');
            const clockEl = document.getElementById('liveClock');
            if (clockEl) clockEl.textContent = `${h}:${m}:${s} WIB`;
        }
        setInterval(updateClock, 1000);
        updateClock();

        // --- 2. AUDIO SYNTHESIZER (100% Offline, Instant, Zero Lag) ---
        let isAudioEnabled = true;
        let audioCtx = null;

        function getAudioContext() {
            if (!audioCtx) {
                audioCtx = new (window.AudioContext || window.webkitAudioContext)();
            }
            if (audioCtx.state === 'suspended') {
                audioCtx.resume();
            }
            return audioCtx;
        }

        function playBeep(type = 'success') {
            if (!isAudioEnabled) return;
            try {
                const ctx = getAudioContext();
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.connect(gain);
                gain.connect(ctx.destination);

                if (type === 'success') {
                    // Cheerful High Double-Chime
                    osc.type = 'sine';
                    osc.frequency.setValueAtTime(587.33, ctx.currentTime); // D5
                    osc.frequency.setValueAtTime(880.00, ctx.currentTime + 0.08); // A5
                    gain.gain.setValueAtTime(0.3, ctx.currentTime);
                    gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.28);
                    osc.start(ctx.currentTime);
                    osc.stop(ctx.currentTime + 0.3);
                } else if (type === 'warning') {
                    // Alert Chime
                    osc.type = 'triangle';
                    osc.frequency.setValueAtTime(440, ctx.currentTime);
                    osc.frequency.setValueAtTime(349, ctx.currentTime + 0.12);
                    gain.gain.setValueAtTime(0.35, ctx.currentTime);
                    gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.35);
                    osc.start(ctx.currentTime);
                    osc.stop(ctx.currentTime + 0.36);
                } else {
                    // Error Buzzer
                    osc.type = 'sawtooth';
                    osc.frequency.setValueAtTime(220, ctx.currentTime);
                    osc.frequency.setValueAtTime(180, ctx.currentTime + 0.1);
                    gain.gain.setValueAtTime(0.3, ctx.currentTime);
                    gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.3);
                    osc.start(ctx.currentTime);
                    osc.stop(ctx.currentTime + 0.3);
                }
            } catch (e) {
                console.log("Audio not allowed yet:", e);
            }
        }

        function speakGreeting(text) {
            if (!isAudioEnabled || !('speechSynthesis' in window)) return;
            try {
                window.speechSynthesis.cancel(); // Hentikan ucapan sebelumnya jika ada
                const utterance = new SpeechSynthesisUtterance(text);
                utterance.lang = 'id-ID';
                utterance.rate = 1.25; // Cepat & natural
                utterance.pitch = 1.05;
                window.speechSynthesis.speak(utterance);
            } catch (err) {
                console.log("TTS Error:", err);
            }
        }

        // Toggle Audio Button
        const btnToggleAudio = document.getElementById('btnToggleAudio');
        const audioIcon = document.getElementById('audioIcon');
        btnToggleAudio.addEventListener('click', function () {
            isAudioEnabled = !isAudioEnabled;
            if (isAudioEnabled) {
                audioIcon.className = 'bi bi-volume-up-fill';
                btnToggleAudio.classList.remove('btn-outline-danger');
                btnToggleAudio.classList.add('btn-outline-light');
                getAudioContext();
                playBeep('success');
            } else {
                audioIcon.className = 'bi bi-volume-mute-fill';
                btnToggleAudio.classList.remove('btn-outline-light');
                btnToggleAudio.classList.add('btn-outline-danger');
            }
        });

        // --- 3. FULLSCREEN TOGGLE ---
        const btnFullscreen = document.getElementById('btnFullscreen');
        btnFullscreen.addEventListener('click', function () {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen().catch(err => {
                    console.log(`Fullscreen error: ${err.message}`);
                });
            } else {
                document.exitFullscreen();
            }
        });

        // --- 4. WEBCAM SILENT AUDIT SNAPSHOT (Optional) ---
        let silentStream = null;
        const silentVideo = document.getElementById('silentVideo');
        const silentCanvas = document.getElementById('silentCanvas');

        async function initSilentWebcam() {
            try {
                silentStream = await navigator.mediaDevices.getUserMedia({
                    video: { width: 320, height: 240, frameRate: 15 },
                    audio: false
                });
                silentVideo.srcObject = silentStream;
            } catch (err) {
                // Kamera opsional, jika tidak ada/ditolak, sistem scan QR tetap bekerja normal 100%
                console.log("Silent webcam optional not available:", err.message);
            }
        }
        initSilentWebcam();

        function captureSilentSnapshot() {
            if (!silentStream || !silentVideo.videoWidth) return null;
            try {
                const ctx = silentCanvas.getContext('2d');
                ctx.drawImage(silentVideo, 0, 0, 320, 240);
                return silentCanvas.toDataURL('image/png');
            } catch (e) {
                return null;
            }
        }

        // --- 5. ULTRA-FAST SCANNER KEYBOARD BUFFER & FOCUS LOCK ---
        const scannerInput = document.getElementById('scannerInput');
        let keyBuffer = '';
        let lastKeyTimestamp = Date.now();
        let isProcessingScan = false;
        let lastScannedCode = '';
        let lastScannedTime = 0;
        let resultDismissTimer = null;

        // Auto-focus locking: selalu pastikan fokus kembali jika user mengeklik area luar
        function keepFocus() {
            // Jangan steal focus jika user sedang mengetik di modal pencarian manual
            const manualModal = document.getElementById('manualModal');
            if (manualModal && manualModal.classList.contains('show')) {
                return;
            }
            if (document.activeElement !== scannerInput) {
                scannerInput.focus();
            }
        }
        setInterval(keepFocus, 1000);
        window.addEventListener('click', keepFocus);

        // Global Keydown Listener (Menangkap scan meskipun kursor terlepas)
        window.addEventListener('keydown', function (e) {
            // Abaikan jika sedang mengetik di modal manual
            const manualModal = document.getElementById('manualModal');
            if (manualModal && manualModal.classList.contains('show')) {
                return;
            }

            const now = Date.now();
            // Jika jeda antar karakter > 120ms, kemungkinan ketikan tangan lambat, reset buffer
            if (now - lastKeyTimestamp > 120) {
                keyBuffer = '';
            }
            lastKeyTimestamp = now;

            if (e.key === 'Enter') {
                e.preventDefault();
                const codeToProcess = (keyBuffer.length >= 3) ? keyBuffer.trim() : scannerInput.value.trim();
                scannerInput.value = '';
                keyBuffer = '';

                if (codeToProcess.length >= 3) {
                    processBarcodeScan(codeToProcess);
                }
            } else if (e.key.length === 1) {
                keyBuffer += e.key;
            }
        });

        // --- 6. CORE ATTENDANCE PROCESSOR ---
        function processBarcodeScan(barcode) {
            const now = Date.now();
            // Anti-Double Tap: Tolak scan kode yang sama dalam selang 4 detik
            if (barcode === lastScannedCode && (now - lastScannedTime) < 4000) {
                console.log("Double scan dicegah:", barcode);
                return;
            }

            if (isProcessingScan) return;
            isProcessingScan = true;
            lastScannedCode = barcode;
            lastScannedTime = now;

            // Indikator UI loading
            document.getElementById('scannerStateLabel').textContent = 'Memproses...';
            document.getElementById('scannerStateLabel').className = 'text-warning fw-bold small text-uppercase';

            // Ambil snapshot silent webcam (jika ada)
            const photoSnapshot = captureSilentSnapshot();

            const formData = new FormData();
            formData.append('rfid', barcode);
            if (photoSnapshot) {
                formData.append('foto', photoSnapshot);
            }

            fetch('<?= base_url("absensi/api_rfid_scan") ?>', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                handleScanResponse(data);
            })
            .catch(err => {
                console.error("Scan fetch error:", err);
                playBeep('error');
                showNotificationError("Koneksi Server Terputus");
            })
            .finally(() => {
                // Siap kembali menerima scan baru setelah 600ms
                setTimeout(() => {
                    isProcessingScan = false;
                    document.getElementById('scannerStateLabel').textContent = 'Scanner QR Siaga';
                    document.getElementById('scannerStateLabel').className = 'text-success fw-bold small text-uppercase';
                    keepFocus();
                }, 600);
            });
        }

        // --- 7. HANDLE SCAN RESPONSE ---
        function handleScanResponse(data) {
            const standbyView = document.getElementById('standbyView');
            const resultView = document.getElementById('resultView');
            const timerProgressFill = document.getElementById('timerProgressFill');

            clearTimeout(resultDismissTimer);

            if (data.success) {
                // SUKSES HADIR / KESIANGAN
                const isKesiangan = (data.absen.status === 'kesiangan' || data.absen.status === 'terlambat');
                
                // Sound & Audio
                if (isKesiangan) {
                    playBeep('warning');
                    speakGreeting("Perhatian " + data.siswa.nama.split(' ')[0] + ", Anda tercatat kesiangan.");
                } else {
                    playBeep('success');
                    speakGreeting("Terima kasih " + data.siswa.nama.split(' ')[0] + ", selamat belajar.");
                }

                // Render Data
                document.getElementById('resNamaSiswa').textContent = data.siswa.nama;
                document.getElementById('resKelasSiswa').textContent = data.siswa.kelas || '-';
                document.getElementById('resNimSiswa').textContent = 'NIS/NIM: ' + data.siswa.nim;
                document.getElementById('resWaktuScan').textContent = data.absen.jam + ' WIB';
                document.getElementById('resFotoSiswa').src = data.siswa.foto || '<?= base_url("assets/foto_siswa/default.png") ?>';
                document.getElementById('resFotoSiswa').style.borderColor = isKesiangan ? 'var(--accent-warning)' : 'var(--accent-green)';

                // Badge Status
                const badgeStatus = document.getElementById('resBadgeStatus');
                if (isKesiangan) {
                    badgeStatus.innerHTML = `
                        <span class="status-badge-lg bg-warning text-dark">
                            <i class="bi bi-clock-history"></i> KESIANGAN
                        </span>
                    `;
                    document.getElementById('resPesanKhusus').textContent = 'Tercatat hadir setelah batas waktu pukul 06:31:00 WIB.';
                } else {
                    badgeStatus.innerHTML = `
                        <span class="status-badge-lg bg-success text-white">
                            <i class="bi bi-check-circle-fill"></i> HADIR TEPAT WAKTU
                        </span>
                    `;
                    document.getElementById('resPesanKhusus').textContent = 'Absensi berhasil diverifikasi. Silakan masuk ke lingkungan sekolah.';
                }

                // Tambahkan ke Tabel Live Feed
                prependRecentTable({
                    jam: data.absen.jam,
                    nama: data.siswa.nama,
                    nim: data.siswa.nim,
                    kelas: data.siswa.kelas,
                    status: data.absen.status
                });

                // Update Angka Statistik Cepat (+1)
                incrementQuickStats(isKesiangan);

                // Tampilkan Result Card
                standbyView.style.display = 'none';
                resultView.style.display = 'block';

                // Progress Bar Animasi 2.5 Detik
                timerProgressFill.style.transition = 'none';
                timerProgressFill.style.width = '100%';
                setTimeout(() => {
                    timerProgressFill.style.transition = 'width 2.5s linear';
                    timerProgressFill.style.width = '0%';
                }, 50);

                // Auto Dismiss kembali ke Standby
                resultDismissTimer = setTimeout(() => {
                    resultView.style.display = 'none';
                    standbyView.style.display = 'block';
                }, 2600);

            } else if (data.is_already) {
                // SUDAH ABSEN SEBELUMNYA HARI INI
                playBeep('warning');
                speakGreeting(data.siswa.nama.split(' ')[0] + ", Anda sudah absen hari ini.");

                document.getElementById('resNamaSiswa').textContent = data.siswa.nama;
                document.getElementById('resKelasSiswa').textContent = data.siswa.kelas || '-';
                document.getElementById('resNimSiswa').textContent = 'NIS/NIM: ' + data.siswa.nim;
                document.getElementById('resWaktuScan').textContent = (data.absen_sebelumnya ? data.absen_sebelumnya.jam : '--:--') + ' WIB';
                document.getElementById('resFotoSiswa').src = data.siswa.foto || '<?= base_url("assets/foto_siswa/default.png") ?>';
                document.getElementById('resFotoSiswa').style.borderColor = 'var(--accent-blue)';

                document.getElementById('resBadgeStatus').innerHTML = `
                    <span class="status-badge-lg bg-info text-dark">
                        <i class="bi bi-info-circle-fill"></i> SUDAH ABSEN HARI INI
                    </span>
                `;
                document.getElementById('resPesanKhusus').textContent = data.message || 'Anda telah melakukan scan absensi sebelumnya hari ini.';

                standbyView.style.display = 'none';
                resultView.style.display = 'block';

                timerProgressFill.style.transition = 'none';
                timerProgressFill.style.width = '100%';
                setTimeout(() => {
                    timerProgressFill.style.transition = 'width 2.5s linear';
                    timerProgressFill.style.width = '0%';
                }, 50);

                resultDismissTimer = setTimeout(() => {
                    resultView.style.display = 'none';
                    standbyView.style.display = 'block';
                }, 2600);

            } else {
                // GAGAL: KARTU TIDAK TERDAFTAR
                playBeep('error');
                speakGreeting("Kartu tidak terdaftar.");

                Swal.fire({
                    icon: 'error',
                    title: 'Kartu Tidak Terdaftar',
                    text: data.message || 'QR Code tidak cocok dengan data siswa aktif.',
                    timer: 2500,
                    showConfirmButton: false,
                    background: '#1e293b',
                    color: '#fff'
                });
            }
        }

        // --- 8. PREPEND TABLE ROW ---
        function prependRecentTable(item) {
            const tbody = document.getElementById('tbodyRecentAbsen');
            const emptyRow = document.getElementById('emptyRecentRow');
            if (emptyRow) emptyRow.remove();

            const isKesiangan = (item.status === 'kesiangan' || item.status === 'terlambat');
            const badgeHtml = isKesiangan
                ? `<span class="badge bg-warning bg-opacity-20 text-warning border border-warning border-opacity-25 px-2 py-1 rounded-pill"><i class="bi bi-clock me-1"></i>Kesiangan</span>`
                : `<span class="badge bg-success bg-opacity-20 text-success border border-success border-opacity-25 px-2 py-1 rounded-pill"><i class="bi bi-check-circle me-1"></i>Hadir</span>`;

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td class="text-center text-info font-monospace fw-bold">${item.jam}</td>
                <td>
                    <div class="fw-bold text-white">${item.nama}</div>
                    <small class="text-muted">${item.nim}</small>
                </td>
                <td class="text-light">${item.kelas || '-'}</td>
                <td class="text-center">${badgeHtml}</td>
            `;

            tbody.insertBefore(tr, tbody.firstChild);

            // Batasi maksimal 10 baris
            while (tbody.children.length > 10) {
                tbody.removeChild(tbody.lastChild);
            }
        }

        // --- 9. INCREMENT REALTIME STATS ---
        function incrementQuickStats(isKesiangan) {
            const sudahAbsenEl = document.getElementById('statSudahAbsen');
            const hadirEl = document.getElementById('statHadir');
            const kesianganEl = document.getElementById('statKesiangan');

            if (sudahAbsenEl) {
                let cur = parseInt(sudahAbsenEl.textContent.replace(/,/g, '')) || 0;
                sudahAbsenEl.textContent = (cur + 1).toLocaleString();
            }
            if (isKesiangan && kesianganEl) {
                let cur = parseInt(kesianganEl.textContent.replace(/,/g, '')) || 0;
                kesianganEl.textContent = (cur + 1).toLocaleString();
            } else if (!isKesiangan && hadirEl) {
                let cur = parseInt(hadirEl.textContent.replace(/,/g, '')) || 0;
                hadirEl.textContent = (cur + 1).toLocaleString();
            }
        }

        // --- 10. PERIODIC STATS REFRESH (Background Sync tiap 45 detik) ---
        setInterval(function () {
            fetch('<?= base_url("absensi/api_get_stats") ?>')
                .then(r => r.json())
                .then(res => {
                    if (res.success && res.statistik) {
                        const s = res.statistik;
                        document.getElementById('statSudahAbsen').textContent = Number(s.sudah_absen).toLocaleString();
                        document.getElementById('statHadir').textContent = Number(s.hadir).toLocaleString();
                        document.getElementById('statKesiangan').textContent = Number(s.terlambat).toLocaleString();
                        document.getElementById('statPersentase').textContent = Number(s.persentase).toFixed(1) + '%';
                    }
                })
                .catch(e => console.log("Stat sync:", e));
        }, 45000);

        // --- 11. MANUAL SEARCH LOGIC (FALLBACK) ---
        const searchInput = document.getElementById('searchManualInput');
        const searchList = document.getElementById('searchResultList');
        let searchDebounce;

        searchInput.addEventListener('input', function () {
            clearTimeout(searchDebounce);
            const val = this.value.trim();
            if (val.length < 2) {
                searchList.innerHTML = '<div class="text-center text-muted small py-4">Ketik minimal 2 huruf</div>';
                return;
            }

            searchDebounce = setTimeout(() => {
                fetch('<?= base_url("absensi/api_search_siswa?keyword=") ?>' + encodeURIComponent(val))
                    .then(r => r.json())
                    .then(data => {
                        if (!data || data.length === 0) {
                            searchList.innerHTML = '<div class="text-center text-danger small py-4">Siswa tidak ditemukan</div>';
                            return;
                        }

                        let html = '';
                        data.forEach(item => {
                            html += `
                                <button type="button" class="list-group-item list-group-item-action bg-dark text-white border-secondary d-flex align-items-center justify-content-between p-3" onclick="confirmManualAbsen('${item.nim}', '${item.nama.replace(/'/g, "\\'")}')">
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="${item.foto}" class="rounded-circle" width="40" height="40" style="object-fit:cover;">
                                        <div>
                                            <div class="fw-bold">${item.nama}</div>
                                            <small class="text-muted">${item.kelas} &bull; NIS: ${item.nim}</small>
                                        </div>
                                    </div>
                                    <span class="badge bg-primary rounded-pill px-3 py-2">Pilih</span>
                                </button>
                            `;
                        });
                        searchList.innerHTML = html;
                    });
            }, 300);
        });

        function confirmManualAbsen(nim, nama) {
            Swal.fire({
                title: 'Absenkan Siswa?',
                html: `Konfirmasi kehadiran manual untuk:<br><b class="text-info">${nama}</b> (NIS: ${nim})`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Absenkan',
                cancelButtonText: 'Batal',
                background: '#1e293b',
                color: '#fff'
            }).then((result) => {
                if (result.isConfirmed) {
                    const modalEl = document.getElementById('manualModal');
                    const modal = bootstrap.Modal.getInstance(modalEl);
                    if (modal) modal.hide();

                    processBarcodeScan(nim);
                }
            });
        }

        // Error notification helper
        function showNotificationError(msg) {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'error',
                title: msg,
                showConfirmButton: false,
                timer: 3000,
                background: '#1e293b',
                color: '#fff'
            });
        }

        // --- 12. PWA SERVICE WORKER & INSTALL PROMPT ---
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('<?= base_url("sw.js") ?>')
                    .then(reg => {
                        console.log('SASTI Gate PWA ServiceWorker aktif:', reg.scope);
                    })
                    .catch(err => {
                        console.log('SASTI Gate PWA ServiceWorker gagal:', err);
                    });
            });
        }

        let deferredInstallPrompt = null;
        const btnInstallPwa = document.getElementById('btnInstallPwa');

        window.addEventListener('beforeinstallprompt', (e) => {
            // Mencegah browser menampilkan default mini-infobar
            e.preventDefault();
            deferredInstallPrompt = e;
            // Tampilkan tombol Install PWA di navbar Kiosk
            if (btnInstallPwa) {
                btnInstallPwa.style.display = 'inline-flex';
            }
        });

        if (btnInstallPwa) {
            btnInstallPwa.addEventListener('click', async () => {
                if (!deferredInstallPrompt) {
                    Swal.fire({
                        icon: 'info',
                        title: 'Aplikasi Desktop Siap Pasang',
                        text: 'Silakan klik ikon Install (komputer dengan tanda panah) di bilah kanan atas browser Chrome Anda untuk memasang SASTI Gate Scanner.',
                        background: '#1e293b',
                        color: '#fff'
                    });
                    return;
                }
                deferredInstallPrompt.prompt();
                const { outcome } = await deferredInstallPrompt.userChoice;
                if (outcome === 'accepted') {
                    btnInstallPwa.style.display = 'none';
                }
                deferredInstallPrompt = null;
            });
        }

        window.addEventListener('appinstalled', () => {
            if (btnInstallPwa) btnInstallPwa.style.display = 'none';
            Swal.fire({
                icon: 'success',
                title: 'Aplikasi Berhasil Dipasang!',
                text: 'SASTI GATE SCANNER sekarang sudah terpasang di komputer/laptop Anda dan bisa dibuka langsung dari Desktop / Taskbar tanpa browser.',
                timer: 4000,
                showConfirmButton: false,
                background: '#1e293b',
                color: '#fff'
            });
        });
    </script>
</body>

</html>
