<?php
// ============================================================
// DASHBOARD GURU — SASTI v6
// Semua business logic sudah dipindah ke controller.
// View ini hanya untuk presentasi.
// ============================================================

// Fallback safe defaults
$guru_foto_display = $guru_foto_display ?? 'default.jpg';
$is_walikelas = $is_walikelas ?? false;
$jadwal_guru = $jadwal_guru ?? [];
$kokurikuler_tugas = $kokurikuler_tugas ?? [];
$kehadiran_hari_ini = $kehadiran_hari_ini ?? [];
$pending_kuis = $pending_kuis ?? [];
$guru_ultah_hari_ini = $guru_ultah_hari_ini ?? [];
$siswa_ultah_hari_ini = $siswa_ultah_hari_ini ?? [];
$siswa_ultah_kelas_guru = $siswa_ultah_kelas_guru ?? [];
$pengumuman_list = $pengumuman_list ?? [];
$pesan_masuk_guru = $pesan_masuk_guru ?? [];
$unread_pesan_guru = $unread_pesan_guru ?? 0;

// Daftar NIM siswa di kelas yang diajar guru untuk penanda khusus
$my_class_nims = [];
if (!empty($siswa_ultah_kelas_guru)) {
    foreach ($siswa_ultah_kelas_guru as $sug) {
        $my_class_nims[] = $sug->nim;
    }
}
$ada_ultah = (!empty($guru_ultah_hari_ini) || !empty($siswa_ultah_hari_ini) || !empty($siswa_ultah_kelas_guru));

// ============================================================
// FORMAT TEKS UCAPAN ULANG TAHUN UNTUK COPY & WHATSAPP
// ============================================================
$ultah_names_list = [];
if (!empty($guru_ultah_hari_ini)) {
    foreach ($guru_ultah_hari_ini as $gu) {
        $ultah_names_list[] = trim($gu->guru_namalengkap) . ' (Guru)';
    }
}
$list_siswa_ultah_all = !empty($siswa_ultah_hari_ini) ? $siswa_ultah_hari_ini : ($siswa_ultah_kelas_guru ?? []);
if (!empty($list_siswa_ultah_all)) {
    foreach ($list_siswa_ultah_all as $su) {
        $r_nama = trim($su->rombel_nama ?? 'Siswa');
        $ultah_names_list[] = trim($su->nama) . (!empty($r_nama) ? ' (' . $r_nama . ')' : '');
    }
}
$nama_akun_ttd = $this->session->userdata('nama') ?? $this->session->userdata('username') ?? 'Guru';
$default_teks_ucapan = "Assalamualaikum\nSeluruh warga PATAS mengucapkan\nSelamat Ulang Tahun \n" . implode("\n", $ultah_names_list) . "\nSemoga di usia yg baru ini, semakin semangat belajar, dimudahkan dalam  menggapai cita2 dan terus menjadi pribadi yg membanggakan. Aamiin...";

// Informasi mapel guru
$informasi_guru = "Guru / Staf";
if (!empty($jadwal_guru)) {
    $mapel_unik = [];
    foreach ($jadwal_guru as $j) {
        if (!in_array($j->nama_mapel, $mapel_unik))
            $mapel_unik[] = $j->nama_mapel;
    }
    $informasi_guru = "Guru " . implode(' & ', array_slice($mapel_unik, 0, 2));
}

// Hari ini
$hari_map_view = [
    'Monday' => 'Senin',
    'Tuesday' => 'Selasa',
    'Wednesday' => 'Rabu',
    'Thursday' => 'Kamis',
    'Friday' => 'Jumat',
    'Saturday' => 'Sabtu',
    'Sunday' => 'Minggu'
];
$hari_ini_str = $hari_map_view[date('l')] ?? date('l');
?>

<!-- ============================
     DARK MODE & CORE STYLES
     ============================ -->
<style>
    /* ---- Google Fonts ---- */
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

    :root {
        --dg-bg: #f1f5f9;
        --dg-card: #ffffff;
        --dg-text: #1e293b;
        --dg-muted: #64748b;
        --dg-border: #e2e8f0;
        --dg-primary: #6366f1;
        --dg-success: #22c55e;
        --dg-warning: #f59e0b;
        --dg-danger: #ef4444;
        --dg-info: #06b6d4;
        --dg-header-bg: #1e1b4b;
        --dg-sidebar: #1e1b4b;
        --dg-shadow: 0 1px 3px rgba(0, 0, 0, .08), 0 4px 16px rgba(0, 0, 0, .06);
        --dg-shadow-hover: 0 8px 24px rgba(99, 102, 241, .18);
        --dg-radius: 14px;
        --dg-transition: .25s cubic-bezier(.4, 0, .2, 1);
    }

    [data-theme="dark"] {
        --dg-bg: #0f172a;
        --dg-card: #1e293b;
        --dg-text: #f1f5f9;
        --dg-muted: #94a3b8;
        --dg-border: #334155;
        --dg-shadow: 0 1px 3px rgba(0, 0, 0, .4), 0 4px 16px rgba(0, 0, 0, .3);
    }

    .dg-wrap * {
        font-family: 'Inter', sans-serif !important;
    }

    .dg-wrap {
        background: var(--dg-bg);
        color: var(--dg-text);
        min-height: 100vh;
        transition: background var(--dg-transition);
    }

    /* --- Cards --- */
    .dg-card {
        background: var(--dg-card);
        border-radius: var(--dg-radius);
        box-shadow: var(--dg-shadow);
        border: 1px solid var(--dg-border);
        transition: box-shadow var(--dg-transition), transform var(--dg-transition);
    }

    .dg-card:hover {
        box-shadow: var(--dg-shadow-hover);
        transform: translateY(-2px);
    }

    .dg-card-flat {
        background: var(--dg-card);
        border-radius: var(--dg-radius);
        border: 1px solid var(--dg-border);
    }

    /* --- Stat Cards --- */
    .dg-stat {
        position: relative;
        overflow: hidden;
    }

    .dg-stat .dg-stat-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        flex-shrink: 0;
    }

    .dg-stat .dg-stat-glow {
        position: absolute;
        width: 120px;
        height: 120px;
        border-radius: 50%;
        top: -20px;
        right: -20px;
        opacity: .08;
    }

    /* --- Section Header --- */
    .dg-section-header {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 14px;
    }

    .dg-section-header .dg-badge-pill {
        font-size: .65rem;
        background: var(--dg-primary);
        color: #fff;
        border-radius: 50px;
        padding: 2px 8px;
        font-weight: 700;
    }

    .dg-section-title {
        font-size: .75rem;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: var(--dg-muted);
    }

    /* --- Action buttons table --- */
    .action-group {
        display: flex;
        gap: 4px;
        justify-content: center;
        flex-wrap: nowrap;
    }

    .btn-action-sm {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        font-size: .9rem;
        transition: .2s;
        border: none;
        text-decoration: none;
    }

    .btn-action-sm:hover {
        transform: translateY(-2px);
        filter: brightness(1.1);
        color: #fff;
    }

    /* --- Badge NEW --- */
    .badge-new {
        position: absolute;
        top: -8px;
        right: -8px;
        background: #ef4444;
        color: white;
        font-size: .55rem;
        padding: 2px 5px;
        border-radius: 50px;
        font-weight: 800;
        text-transform: uppercase;
        box-shadow: 0 0 10px rgba(239, 68, 68, .4);
        border: 2px solid white;
    }

    /* --- Dark Mode Toggle --- */
    #dg-darkmode-btn {
        position: fixed;
        bottom: 80px;
        right: 18px;
        z-index: 9999;
        width: 44px;
        height: 44px;
        border-radius: 50%;
        border: none;
        background: var(--dg-primary);
        color: #fff;
        font-size: 1.1rem;
        box-shadow: 0 4px 12px rgba(99, 102, 241, .4);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: var(--dg-transition);
    }

    #dg-darkmode-btn:hover {
        transform: scale(1.12);
    }

    /* --- Mobile Bottom Nav compatibility --- */
    @media(max-width:767px) {
        .dg-wrap {
            padding-bottom: 80px;
        }
    }

    /* --- Table in dark mode --- */
    [data-theme="dark"] .table {
        color: var(--dg-text) !important;
    }

    [data-theme="dark"] .table-light th {
        background: #1e293b !important;
        color: var(--dg-muted) !important;
    }

    [data-theme="dark"] .card {
        background: var(--dg-card) !important;
        border-color: var(--dg-border) !important;
    }

    [data-theme="dark"] .modal-content {
        background: var(--dg-card) !important;
    }

    [data-theme="dark"] .form-control {
        background: #1e293b !important;
        color: var(--dg-text) !important;
        border-color: var(--dg-border) !important;
    }

    [data-theme="dark"] .list-group-item {
        background: var(--dg-card) !important;
        border-color: var(--dg-border) !important;
        color: var(--dg-text) !important;
    }

    [data-theme="dark"] .dropdown-menu {
        background: #1e293b !important;
        border-color: var(--dg-border) !important;
    }

    [data-theme="dark"] .dropdown-item {
        color: var(--dg-text) !important;
    }

    [data-theme="dark"] .dropdown-item:hover {
        background: #334155 !important;
    }

    [data-theme="dark"] .text-dark {
        color: var(--dg-text) !important;
    }

    [data-theme="dark"] .text-muted {
        color: var(--dg-muted) !important;
    }

    [data-theme="dark"] .bg-light {
        background: #1e293b !important;
    }

    [data-theme="dark"] .bg-white,
    [data-theme="dark"] .card-header.bg-white {
        background: var(--dg-card) !important;
    }

    [data-theme="dark"] .table-hover>tbody>tr:hover>* {
        background: rgba(255, 255, 255, .03) !important;
    }

    /* --- Timeline --- */
    .dg-timeline {
        list-style: none;
        padding: 0;
        margin: 0;
        position: relative;
    }

    .dg-timeline::before {
        content: '';
        position: absolute;
        left: 20px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: var(--dg-border);
    }

    .dg-timeline-item {
        position: relative;
        padding: 0 0 16px 50px;
    }

    .dg-timeline-dot {
        position: absolute;
        left: 12px;
        top: 4px;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: .6rem;
        color: #fff;
        font-weight: 700;
        border: 2px solid var(--dg-card);
    }

    /* --- Kehadiran progress --- */
    .dg-hadir-bar {
        height: 6px;
        border-radius: 50px;
        background: var(--dg-border);
        overflow: hidden;
    }

    .dg-hadir-bar-fill {
        height: 100%;
        border-radius: 50px;
        transition: width .8s ease;
    }

    /* --- Kuis card --- */
    .dg-kuis-card {
        border-left: 4px solid var(--dg-warning);
        background: var(--dg-card);
        border-radius: 12px;
        padding: 12px 14px;
        margin-bottom: 10px;
    }

    /* --- Pengumuman --- */
    .dg-pengumuman-item {
        border-left: 3px solid var(--dg-primary);
        padding: 10px 14px;
        background: var(--dg-card);
        border-radius: 0 10px 10px 0;
        margin-bottom: 8px;
    }

    /* --- Inbox --- */
    .dg-inbox-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 10px 0;
        border-bottom: 1px solid var(--dg-border);
    }

    .dg-inbox-item:last-child {
        border-bottom: none;
    }

    /* --- Gradient header mobile --- */
    .dg-mobile-header {
        background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #4338ca 100%);
    }

    /* --- Chart container --- */
    .dg-chart-wrap {
        position: relative;
        height: 200px;
    }

    /* --- Animations --- */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(16px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .dg-animate {
        animation: fadeInUp .4s ease both;
    }

    .dg-animate-1 {
        animation-delay: .05s;
    }

    .dg-animate-2 {
        animation-delay: .1s;
    }

    .dg-animate-3 {
        animation-delay: .15s;
    }

    .dg-animate-4 {
        animation-delay: .2s;
    }

    .dg-animate-5 {
        animation-delay: .25s;
    }

    /* --- Scrollable table fix --- */
    .dg-table-scroll {
        max-height: 320px;
        overflow-y: auto;
    }

    .dg-table-scroll thead th {
        position: sticky;
        top: 0;
        z-index: 2;
        background: var(--dg-card);
    }

    /* --- Quick Search Dropdown Floating Fix --- */
    .dg-search-card-wrapper {
        position: relative !important;
        z-index: 100 !important;
    }

    #quickSearchResults,
    #quickSearchResultsMobile {
        background: #ffffff !important;
        border: 1px solid var(--dg-border, #e2e8f0) !important;
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.2) !important;
    }

    [data-theme="dark"] #quickSearchResults,
    [data-theme="dark"] #quickSearchResultsMobile {
        background: #1e293b !important;
        border-color: #334155 !important;
    }

    .quick-search-item {
        transition: background 0.15s ease;
    }

    .quick-search-item:hover,
    .quick-search-item:active {
        background: rgba(99, 102, 241, 0.08) !important;
    }
</style>

<!-- ================================================
     DARK MODE TOGGLE BUTTON (Floating)
     ================================================ -->
<button id="dg-darkmode-btn" title="Toggle Dark Mode">
    <i class="bi bi-moon-fill" id="dg-darkmode-icon"></i>
</button>

<!-- ================================================
     MOBILE LAYOUT
     ================================================ -->
<div class="dg-wrap d-block d-md-none" id="dg-mobile-root">
    <!-- Dark Gradient Header -->
    <div class="dg-mobile-header"
        style="padding: 30px 20px 60px; text-align: center; border-bottom-left-radius: 28px; border-bottom-right-radius: 28px;">
        <div class="position-relative d-inline-block mt-3">
            <img src="<?= base_url('assets/foto_guru/' . $guru_foto_display) ?>"
                class="rounded-circle border border-4 border-white shadow-sm"
                style="width: 88px; height: 88px; object-fit: cover; background:#fff;"
                onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name=<?= urlencode($this->session->userdata('nama') ?? $this->session->userdata('username')) ?>&background=6366f1&color=fff';">
            <div class="position-absolute bg-success rounded-circle border border-2 border-white"
                style="width:14px;height:14px;bottom:6px;right:6px;"></div>
        </div>
        <h4 class="text-white fw-bold mt-3 mb-1">
            <?= htmlspecialchars($this->session->userdata('nama') ?? $this->session->userdata('username')) ?></h4>
        <div class="text-white-50 small mb-2"><?= htmlspecialchars($informasi_guru) ?></div>
        <div class="d-flex gap-2 justify-content-center flex-wrap">
            <span class="badge rounded-pill"
                style="background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.3);padding:5px 14px;">
                <i class="bi bi-shield-check me-1"></i><?= ucfirst($this->session->userdata('level')) ?>
            </span>
            <?php if ($is_walikelas): ?>
                <span class="badge rounded-pill"
                    style="background:rgba(34,197,94,.2);border:1px solid rgba(34,197,94,.4);padding:5px 14px;">
                    <i class="bi bi-person-badge me-1"></i>Wali Kelas
                </span>
            <?php endif; ?>
        </div>
    </div>

    <div class="container-fluid px-3" style="margin-top:-32px;">

        <!-- Mobile Check-in / Check-out Ruangan (Scan QR) -->
        <div class="dg-card border-0 p-3 mb-3 dg-animate shadow-sm"
            style="background: linear-gradient(135deg, #ecfdf5 0%, #f0f9ff 100%); border-left: 4px solid #059669 !important; border-radius: 16px;">
            <div class="d-flex align-items-center gap-2.5 mb-2">
                <span class="d-inline-flex align-items-center justify-content-center rounded-3 text-white flex-shrink-0"
                    style="width: 38px; height: 38px; background: linear-gradient(135deg, #059669, #0d9488); font-size: 1.1rem;">
                    <i class="bi bi-qr-code-scan"></i>
                </span>
                <div>
                    <div class="fw-bold text-dark" style="font-size: 0.9rem;">Check-in / Check-out Ruangan</div>
                    <div class="text-muted" id="dgCheckinStatusTextMobile" style="font-size: 0.76rem;">Memeriksa status ruangan...</div>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-sm btn-success rounded-pill px-3 fw-semibold flex-grow-1" onclick="openGuruQrCheckin()">
                    <i class="bi bi-qr-code-scan me-1"></i> Scan QR Check-in
                </button>
                <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-semibold d-none" id="dgBtnCheckoutMobile" onclick="guruCheckoutRoom()">
                    <i class="bi bi-box-arrow-right me-1"></i> Checkout
                </button>
            </div>
        </div>

        <!-- Notif Ulang Tahun Guru & Siswa -->
        <?php if ($ada_ultah): ?>
            <div class="dg-card border-0 p-3 mb-3 dg-animate shadow-sm"
                style="background:linear-gradient(135deg,#fdf2f8,#fce7f3);border-left:4px solid #ec4899 !important; border-radius: 16px;">
                <div class="d-flex align-items-start gap-3">
                    <span style="font-size:2rem; line-height: 1;">🎂</span>
                    <div class="flex-grow-1">
                        <div class="d-flex align-items-center gap-2 mb-1.5">
                            <span class="fw-bold" style="color:#be185d; font-size: 0.9rem;">Ulang Tahun Hari Ini! 🎉</span>
                            <span class="badge rounded-pill"
                                style="background:#fce7f3; color:#be185d; font-size:0.65rem;">Keluarga SMAN 4</span>
                        </div>
                        <div class="d-flex flex-wrap gap-1.5 align-items-center mb-2.5">
                            <?php if (!empty($guru_ultah_hari_ini)): ?>
                                <?php foreach ($guru_ultah_hari_ini as $gu): ?>
                                    <span
                                        class="badge bg-white text-dark border border-warning-subtle rounded-pill px-2.5 py-1 small fw-bold shadow-sm d-inline-flex align-items-center gap-1">
                                        <span>👨‍🏫</span> <?= htmlspecialchars($gu->guru_namalengkap) ?> <span
                                            class="text-warning-emphasis">(Guru)</span>
                                    </span>
                                <?php endforeach; ?>
                            <?php endif; ?>

                            <?php
                            $list_siswa_ultah_m = !empty($siswa_ultah_hari_ini) ? $siswa_ultah_hari_ini : $siswa_ultah_kelas_guru;
                            foreach ($list_siswa_ultah_m as $su):
                                $is_my_class = in_array($su->nim, $my_class_nims);
                                ?>
                                <a href="<?= base_url('siswa/detail/' . $su->nim) ?>" class="text-decoration-none">
                                    <span
                                        class="badge bg-white text-dark <?= $is_my_class ? 'border border-danger border-opacity-50' : 'border border-primary-subtle' ?> rounded-pill px-2.5 py-1 small fw-bold shadow-sm d-inline-flex align-items-center gap-1">
                                        <span>🎓</span> <span
                                            style="color: <?= $is_my_class ? '#be185d' : 'inherit' ?>;"><?= htmlspecialchars($su->nama) ?></span>
                                        <span
                                            class="badge <?= $is_my_class ? 'bg-danger bg-opacity-10 text-danger' : 'bg-primary bg-opacity-10 text-primary' ?> rounded-pill"
                                            style="font-size: 0.65rem;">
                                            <?= htmlspecialchars($su->rombel_nama ?? '') ?>        <?= $is_my_class ? ' • Kelas Anda ⭐' : '' ?>
                                        </span>
                                    </span>
                                </a>
                            <?php endforeach; ?>
                        </div>

                        <!-- Action Buttons Mobile -->
                        <div class="d-flex align-items-center gap-2 pt-2 border-top" style="border-color: rgba(236,72,153,0.2) !important;">
                            <button type="button" class="btn btn-sm btn-light border shadow-sm fw-bold rounded-pill px-3 py-1 d-inline-flex align-items-center gap-1.5 btn-copy-ultah-action" onclick="copyUcapanUltah()" style="color: #be185d; border-color: #fbcfe8; background: #fff; font-size: 0.78rem;">
                                <i class="bi bi-clipboard-check-fill" style="color: #be185d;"></i>
                                <span>Salin Ucapan</span>
                            </button>
                            <button type="button" class="btn btn-sm text-white fw-bold rounded-pill px-3 py-1 shadow-sm d-inline-flex align-items-center gap-1.5" onclick="openModalUcapanUltah()" style="background: #25D366; border: none; font-size: 0.78rem;">
                                <i class="bi bi-whatsapp"></i>
                                <span>Kirim / Pratinjau</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Pencarian Cepat Siswa -->
        <div class="dg-card border-0 mb-3 dg-animate dg-animate-1 dg-search-card-wrapper"
            style="border-left:5px solid #ef4444 !important;">
            <div class="card-body p-3">
                <div class="d-flex align-items-center mb-2">
                    <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-flex align-items-center justify-content-center me-2"
                        style="width:40px;height:40px;flex-shrink:0;">
                        <i class="bi bi-search"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0" style="font-size:.9rem;">Pencarian Cepat Siswa</h6>
                        <div class="text-muted" style="font-size:.75rem;">Reward, Kasus, Izin</div>
                    </div>
                </div>
                <div class="position-relative" style="z-index: 101;">
                    <input type="text" id="quickSearchStudentMobile" class="form-control border-0 shadow-none"
                        style="background:var(--dg-bg);border-radius:8px;padding-right:40px;height:42px;"
                        placeholder="Ketik nama/NIS..." autocomplete="off">
                    <button type="button" id="btnClearSearchMobile"
                        class="btn btn-link text-muted position-absolute end-0 top-50 translate-middle-y"
                        style="display:none;z-index:10;"><i class="bi bi-x-lg"></i></button>
                    <div id="quickSearchResultsMobile" class="list-group position-absolute w-100 shadow-lg border"
                        style="z-index: 1050; display:none; max-height:280px; overflow-y:auto; top:100%; border-radius:12px; margin-top:4px; -webkit-overflow-scrolling: touch;">
                    </div>
                </div>
                <div id="quickActionsContainerMobile" class="mt-3 pt-3 border-top" style="display:none;">
                    <div class="d-flex align-items-center mb-2">
                        <img id="qa-student-photo-mobile" src="" class="rounded-circle me-2 border"
                            style="width:40px;height:40px;object-fit:cover;">
                        <div>
                            <div id="qa-student-name-mobile" class="fw-bold" style="font-size:.9rem;"></div>
                            <small id="qa-student-kelas-mobile" class="text-muted"></small>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a id="qa-btn-reward-mobile" href="javascript:void(0)"
                            class="btn btn-sm btn-success rounded-pill px-3"><i class="bi bi-trophy me-1"></i>Reward</a>
                        <a id="qa-btn-pelanggaran-mobile" href="javascript:void(0)"
                            class="btn btn-sm btn-danger rounded-pill px-3"><i
                                class="bi bi-exclamation-triangle me-1"></i>Kasus</a>
                        <a id="qa-btn-surat-input-mobile" href="javascript:void(0)"
                            class="btn btn-sm btn-warning rounded-pill px-3 text-dark"><i
                                class="bi bi-pencil-square me-1"></i>Izin</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- PPP Kedisiplinan -->
        <div class="dg-card border-0 mb-3 dg-animate dg-animate-2"
            style="background:linear-gradient(135deg,#1e1b4b,#312e81);color:#fff;">
            <div class="card-body p-3">
                <div class="d-flex align-items-center mb-3">
                    <div class="position-relative me-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                            style="width:66px;height:66px;background:conic-gradient(#f59e0b <?= $ppp_score ?? 0 ?>%,rgba(255,255,255,.1) 0);position:relative;">
                            <div class="rounded-circle d-flex align-items-center justify-content-center"
                                style="width:52px;height:52px;background:#312e81;">
                                <span class="fw-bold text-white"
                                    style="font-size:.95rem;"><?= $ppp_score ?? 0 ?>%</span>
                            </div>
                        </div>
                    </div>
                    <div>
                        <div style="font-size:.6rem;font-weight:700;letter-spacing:1px;color:rgba(255,255,255,.5);">
                            KEDISIPLINAN INPUT PPP</div>
                        <h5 class="fw-bold text-warning mb-0" style="font-size:1rem;">
                            <?= $ppp_label ?? 'BELUM ADA DATA' ?></h5>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <span class="badge rounded-pill px-2 py-1"
                        style="background:rgba(255,255,255,.1);font-size:.7rem;"><i
                            class="bi bi-check-circle text-success me-1"></i><?= $ppp_actual ?? 0 ?>/<?= $ppp_target ?? 0 ?>
                        Sesi</span>
                    <span class="badge rounded-pill px-2 py-1"
                        style="background:rgba(255,255,255,.1);font-size:.7rem;"><i
                            class="bi bi-calendar text-warning me-1"></i><?= count($jadwal_guru) ?> Jadwal</span>
                </div>
            </div>
        </div>

        <!-- Kehadiran Hari Ini (Mobile) -->
        <?php if (!empty($kehadiran_hari_ini)): ?>
            <div class="dg-section-header"><span class="dg-section-title"><i class="bi bi-person-check me-1"></i>Kehadiran
                    Hari Ini</span></div>
            <div class="dg-card border-0 mb-3 dg-animate dg-animate-3 p-0" style="overflow:hidden;">
                <?php foreach ($kehadiran_hari_ini as $kh):
                    $pct = $kh['total'] > 0 ? round($kh['hadir'] / $kh['total'] * 100) : 0;
                    $col = $pct >= 85 ? '#22c55e' : ($pct >= 60 ? '#f59e0b' : '#ef4444');
                    ?>
                    <div class="px-3 py-2 border-bottom" style="border-color:var(--dg-border) !important;">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <div class="fw-bold" style="font-size:.85rem;">
                                Kelas <?= htmlspecialchars($kh['rombel_nama']) ?>
                                <?php if ($kh['hari_ini']): ?><span class="badge ms-1 rounded-pill"
                                        style="background:rgba(99,102,241,.15);color:#6366f1;font-size:.6rem;">Hari
                                        Ini</span><?php endif; ?>
                            </div>
                            <span class="fw-bold" style="color:<?= $col ?>;font-size:.85rem;"><?= $pct ?>%</span>
                        </div>
                        <div class="dg-hadir-bar mb-1">
                            <div class="dg-hadir-bar-fill" style="width:<?= $pct ?>%;background:<?= $col ?>;"></div>
                        </div>
                        <div class="d-flex gap-3" style="font-size:.7rem;color:var(--dg-muted);">
                            <span><i class="bi bi-check-circle text-success me-1"></i><?= $kh['hadir'] ?> Hadir</span>
                            <span><i class="bi bi-thermometer text-warning me-1"></i><?= $kh['sakit'] ?> Sakit</span>
                            <span><i class="bi bi-card-checklist text-info me-1"></i><?= $kh['izin'] ?> Izin</span>
                            <span><i class="bi bi-x-circle text-danger me-1"></i><?= $kh['alpa'] ?> Alpa</span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Kuis Aktif (Mobile) -->
        <?php if (!empty($pending_kuis)): ?>
            <div class="dg-section-header"><span class="dg-section-title"><i class="bi bi-lightning me-1"></i>Kuis Sedang
                    Berjalan</span></div>
            <div class="mb-3 dg-animate dg-animate-4">
                <?php foreach ($pending_kuis as $kq):
                    $pct_kq = $kq->total_siswa > 0 ? round($kq->sudah_kerjakan / $kq->total_siswa * 100) : 0;
                    ?>
                    <div class="dg-kuis-card">
                        <div class="fw-bold mb-1" style="font-size:.85rem;"><?= htmlspecialchars($kq->judul) ?></div>
                        <div class="text-muted mb-1" style="font-size:.72rem;"><?= htmlspecialchars($kq->nama_mapel) ?> —
                            <?= htmlspecialchars($kq->rombel_nama) ?></div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div style="font-size:.72rem;color:var(--dg-muted);">
                                <i class="bi bi-people me-1"></i><?= $kq->sudah_kerjakan ?>/<?= $kq->total_siswa ?> mengerjakan
                            </div>
                            <span class="badge rounded-pill"
                                style="background:<?= $pct_kq >= 80 ? '#22c55e' : '#f59e0b' ?>;font-size:.65rem;"><?= $pct_kq ?>%</span>
                        </div>
                        <div class="dg-hadir-bar mt-1">
                            <div class="dg-hadir-bar-fill" style="width:<?= $pct_kq ?>%;background:var(--dg-warning);"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Layanan Guru (Grid Icon) -->
        <div class="dg-section-header mt-1"><span class="dg-section-title"><i class="bi bi-grid me-1"></i>Layanan
                Guru</span></div>
        <div class="row g-2 mb-3 dg-animate dg-animate-5">
            <?php
            $menus = [
                ['url' => 'akademik', 'icon' => 'bi-book', 'color' => '#6366f1', 'bg' => 'rgba(99,102,241,.1)', 'label' => 'Mapel'],
                ['url' => 'akademik/semua_materi', 'icon' => 'bi-journal-text', 'color' => '#22c55e', 'bg' => 'rgba(34,197,94,.1)', 'label' => 'Materi'],
                ['url' => 'akademik/semua_kuis', 'icon' => 'bi-lightning-fill', 'color' => '#ef4444', 'bg' => 'rgba(239,68,68,.1)', 'label' => 'Kuis'],
                ['url' => 'nilai', 'icon' => 'bi-pencil-square', 'color' => '#f59e0b', 'bg' => 'rgba(245,158,11,.1)', 'label' => 'Nilai'],
                ['url' => 'reward', 'icon' => 'bi-star-fill', 'color' => '#22c55e', 'bg' => 'rgba(34,197,94,.1)', 'label' => 'Reward'],
                ['url' => 'pelanggaran', 'icon' => 'bi-exclamation-triangle', 'color' => '#ef4444', 'bg' => 'rgba(239,68,68,.1)', 'label' => 'Funishment'],
                ['url' => 'absensi_ppp', 'icon' => 'bi-sun', 'color' => '#06b6d4', 'bg' => 'rgba(6,182,212,.1)', 'label' => 'PPP'],
                ['url' => 'surat', 'icon' => 'bi-envelope-open', 'color' => '#8b5cf6', 'bg' => 'rgba(139,92,246,.1)', 'label' => 'Izin Siswa'],
            ];
            if ($is_walikelas) {
                $menus[] = ['url' => 'walikelas', 'icon' => 'bi-person-badge', 'color' => '#0ea5e9', 'bg' => 'rgba(14,165,233,.1)', 'label' => 'Wali Kelas'];
            }
            foreach ($menus as $m):
                ?>
                <div class="col-3">
                    <a href="<?= base_url($m['url']) ?>"
                        class="dg-card d-flex flex-column align-items-center justify-content-center text-decoration-none py-3 px-1 h-100"
                        style="gap:6px;">
                        <div class="d-flex align-items-center justify-content-center rounded-4"
                            style="width:44px;height:44px;background:<?= $m['bg'] ?>;">
                            <i class="bi <?= $m['icon'] ?>" style="font-size:1.2rem;color:<?= $m['color'] ?>;"></i>
                        </div>
                        <span
                            style="font-size:.62rem;font-weight:700;color:var(--dg-text);text-align:center;"><?= $m['label'] ?></span>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Jadwal Mengajar (Mobile) -->
        <div class="dg-section-header"><span class="dg-section-title"><i class="bi bi-calendar3 me-1"></i>Jadwal
                Mengajar</span></div>
        <?php if (!empty($jadwal_guru)): ?>
            <div class="dg-card border-0 mb-3 p-0" style="overflow:hidden;">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size:.8rem;">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Jadwal & Kelas</th>
                                <th class="text-center pe-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($jadwal_guru as $j):
                                $is_ppp = (strtolower(trim($j->nama_mapel)) == 'ppp' || strpos(strtolower($j->nama_mapel), 'pembiasaan') !== false);
                                $is_kep = (strtolower(trim($j->nama_mapel)) == 'keputrian');
                                $url_abs = base_url('akademik/proses_absen/' . $j->id);
                                if ($is_ppp)
                                    $url_abs = base_url('absensi_ppp/kelola/' . $j->id);
                                if ($is_kep)
                                    $url_abs = base_url('absensi_keputrian/kelola/' . $j->id);
                                $is_today_m = strtolower($j->hari) == strtolower($hari_ini_str);
                                ?>
                                <tr class="<?= $is_today_m ? 'table-primary' : '' ?>">
                                    <td class="ps-3">
                                        <div class="fw-bold" style="font-size:.9rem;color:var(--dg-primary);">
                                            <?= htmlspecialchars($j->nama_mapel) ?></div>
                                        <div class="fw-bold" style="font-size:.8rem;">Kelas
                                            <?= htmlspecialchars($j->rombel_nama) ?></div>
                                        <div style="font-size:.72rem;color:var(--dg-muted);">
                                            <span
                                                class="badge bg-secondary rounded-pill me-1"><?= htmlspecialchars($j->hari) ?></span>
                                            <i class="bi bi-clock me-1"></i><?= htmlspecialchars($j->jam_mulai) ?>
                                            <?php if ($is_today_m): ?><span class="badge ms-1 rounded-pill"
                                                    style="background:rgba(99,102,241,.15);color:#6366f1;">Hari
                                                    Ini</span><?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="text-center pe-3">
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-primary rounded-pill px-3" type="button"
                                                data-bs-toggle="dropdown">
                                                Aksi <i class="bi bi-chevron-down ms-1"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4"
                                                style="font-size:.85rem;">
                                                <li><a class="dropdown-item py-2" href="<?= $url_abs ?>"><i
                                                            class="bi bi-qr-code-scan text-danger me-2"></i>Absen</a></li>
                                                <?php if (!$is_ppp): ?>
                                                    <li><a class="dropdown-item py-2"
                                                            href="<?= base_url('akademik/rekap_nilai/' . $j->id) ?>"><i
                                                                class="bi bi-star-fill text-warning me-2"></i>Nilai</a></li>
                                                    <li><a class="dropdown-item py-2"
                                                            href="<?= base_url('akademik/materi/' . $j->id) ?>"><i
                                                                class="bi bi-journal-bookmark text-success me-2"></i>Materi</a></li>
                                                    <li><a class="dropdown-item py-2"
                                                            href="<?= base_url('akademik/kuis/' . $j->id) ?>"><i
                                                                class="bi bi-lightning-fill text-warning me-2"></i>Kuis</a></li>
                                                <?php endif; ?>
                                                <li>
                                                    <hr class="dropdown-divider">
                                                </li>
                                                <li><a class="dropdown-item py-2"
                                                        href="<?= base_url('akademik/detail_jadwal/' . $j->id) ?>"><i
                                                            class="bi bi-search text-secondary me-2"></i>Detail</a></li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php else: ?>
            <div class="dg-card border-0 mb-3 text-center p-4"><i class="bi bi-calendar-x fs-1 text-muted"></i>
                <p class="mt-2 text-muted">Belum ada jadwal.</p>
            </div>
        <?php endif; ?>

    </div><!-- /container-fluid mobile -->
</div><!-- /mobile wrap -->


<!-- ================================================
     DESKTOP LAYOUT
     ================================================ -->
<div class="dg-wrap d-none d-md-block pengguna-body" id="dg-desktop-root" style="padding:1.5rem;">

    <!-- HEADER -->
    <?php $this->load->view('components/header', [
        'title' => 'Dashboard Guru',
        'subtitle' => 'Selamat datang, ' . htmlspecialchars($this->session->userdata('nama') ?? $this->session->userdata('username')) . '! Berikut ringkasan kelas & aktivitas Anda.'
    ]); ?>

    <!-- WIDGET CHECK-IN / CHECK-OUT RUANGAN (SCAN QR) -->
    <div class="dg-animate dg-card border-0 mb-3 p-3 d-flex flex-wrap align-items-center justify-content-between gap-3 shadow-sm"
        style="background: linear-gradient(135deg, #ecfdf5 0%, #f0f9ff 100%); border-left: 5px solid #059669 !important; border-radius: 16px;">
        <div class="d-flex align-items-center gap-3">
            <span class="d-inline-flex align-items-center justify-content-center rounded-3 text-white flex-shrink-0"
                style="width: 44px; height: 44px; background: linear-gradient(135deg, #059669, #0d9488); font-size: 1.3rem;">
                <i class="bi bi-qr-code-scan"></i>
            </span>
            <div>
                <div class="fw-bold text-dark" style="font-size: 0.95rem;">Check-in / Check-out Ruangan Real-Time</div>
                <div class="text-muted small" id="dgCheckinStatusText">Memeriksa status ruangan aktif Anda...</div>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-sm btn-success rounded-pill px-3 fw-semibold shadow-sm" onclick="openGuruQrCheckin()">
                <i class="bi bi-qr-code-scan me-1"></i> Scan QR Check-in
            </button>
            <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-semibold d-none" id="dgBtnCheckout" onclick="guruCheckoutRoom()">
                <i class="bi bi-box-arrow-right me-1"></i> Checkout
            </button>
        </div>
    </div>

    <!-- BIRTHDAY BANNER (GURU & SISWA) -->
    <?php if ($ada_ultah): ?>
        <div class="dg-animate dg-card border-0 mb-3 p-3 d-flex align-items-center gap-3 shadow-sm"
            style="background: linear-gradient(135deg, #fdf2f8 0%, #fff1f2 40%, #fef3c7 100%); border-left: 5px solid #ec4899 !important; border-radius: 16px;">
            <span style="font-size: 2.2rem; line-height: 1;" class="flex-shrink-0">🎂</span>
            <div class="flex-grow-1 overflow-hidden">
                <div class="d-flex align-items-center justify-content-between gap-2 mb-2 flex-wrap">
                    <div class="d-flex align-items-center gap-2">
                        <span class="fw-bold" style="color: #9d174d; font-size: 0.95rem;">Ulang Tahun Hari Ini! 🎉</span>
                        <span class="badge rounded-pill px-2.5 py-1"
                            style="background: #fce7f3; color: #be185d; font-size: 0.72rem; font-weight: 600;">
                            Keluarga SMAN 4
                        </span>
                    </div>
                    <!-- Action Buttons Desktop -->
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="btn btn-sm btn-light border shadow-sm fw-bold rounded-pill px-3 py-1.5 d-inline-flex align-items-center gap-1.5 btn-copy-ultah-action" onclick="copyUcapanUltah()" title="Salin teks ucapan ke clipboard" style="color: #be185d; border-color: #fbcfe8; background: #fff; font-size: 0.82rem;">
                            <i class="bi bi-clipboard-check-fill" style="color: #be185d;"></i>
                            <span>Salin Ucapan</span>
                        </button>
                        <button type="button" class="btn btn-sm text-white fw-bold rounded-pill px-3 py-1.5 shadow-sm d-inline-flex align-items-center gap-1.5" onclick="openModalUcapanUltah()" title="Lihat pratinjau teks & kirim via WhatsApp" style="background: #25D366; border: none; font-size: 0.82rem;">
                            <i class="bi bi-whatsapp"></i>
                            <span>Kirim / Pratinjau</span>
                        </button>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <!-- Bapak/Ibu Guru & Staf -->
                    <?php if (!empty($guru_ultah_hari_ini)): ?>
                        <?php foreach ($guru_ultah_hari_ini as $gu): ?>
                            <span
                                class="badge bg-white text-dark border border-warning-subtle rounded-pill px-3 py-1.5 fw-bold shadow-sm d-inline-flex align-items-center gap-1.5"
                                style="font-size: 0.82rem;">
                                <span>👨‍🏫</span>
                                <span style="color: #1e293b;"><?= htmlspecialchars($gu->guru_namalengkap) ?></span>
                                <span class="badge bg-warning bg-opacity-20 text-warning-emphasis px-2 py-0.5 rounded-pill"
                                    style="font-size: 0.68rem; font-weight: 600;">Guru</span>
                            </span>
                        <?php endforeach; ?>
                    <?php endif; ?>

                    <!-- Siswa/i -->
                    <?php
                    $list_siswa_ultah = !empty($siswa_ultah_hari_ini) ? $siswa_ultah_hari_ini : $siswa_ultah_kelas_guru;
                    foreach ($list_siswa_ultah as $su):
                        $is_my_class = in_array($su->nim, $my_class_nims);
                        ?>
                        <a href="<?= base_url('siswa/detail/' . $su->nim) ?>" class="text-decoration-none">
                            <span
                                class="badge bg-white text-dark <?= $is_my_class ? 'border border-danger border-opacity-50' : 'border border-primary-subtle' ?> rounded-pill px-3 py-1.5 fw-bold shadow-sm d-inline-flex align-items-center gap-1.5"
                                style="font-size: 0.82rem;">
                                <span>🎓</span>
                                <span
                                    style="color: <?= $is_my_class ? '#be185d' : '#1e293b' ?>;"><?= htmlspecialchars($su->nama) ?></span>
                                <span
                                    class="badge <?= $is_my_class ? 'bg-danger bg-opacity-10 text-danger' : 'bg-primary bg-opacity-10 text-primary' ?> px-2 py-0.5 rounded-pill"
                                    style="font-size: 0.68rem; font-weight: 600;">
                                    <?= htmlspecialchars($su->rombel_nama ?? 'Siswa') ?>
                                    <?= $is_my_class ? ' • Kelas Anda ⭐' : '' ?>
                                </span>
                            </span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- QUICK STATS ROW -->
    <div class="row g-3 mb-3">
        <div class="col-md-6 col-lg-3 dg-animate dg-animate-1">
            <div class="dg-card dg-stat p-3 d-flex align-items-center gap-3" style="cursor:pointer;"
                data-bs-toggle="modal" data-bs-target="#modal-reward">
                <div class="dg-stat-icon" style="background:rgba(34,197,94,.12);color:#22c55e;"><i
                        class="bi bi-trophy-fill"></i></div>
                <div>
                    <div class="text-muted small">Total Data Reward</div>
                    <div class="fw-bold fs-4"><?= number_format(count($master_reward ?? [])) ?></div>
                </div>
                <div class="dg-stat-glow" style="background:#22c55e;"></div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 dg-animate dg-animate-2">
            <div class="dg-card dg-stat p-3 d-flex align-items-center gap-3" style="cursor:pointer;"
                data-bs-toggle="modal" data-bs-target="#modal-pelanggaran">
                <div class="dg-stat-icon" style="background:rgba(239,68,68,.12);color:#ef4444;"><i
                        class="bi bi-exclamation-triangle-fill"></i></div>
                <div>
                    <div class="text-muted small">Pelanggaran Aktif</div>
                    <div class="fw-bold fs-4"><?= number_format($jumlah_pelanggaran_aktif ?? 0) ?></div>
                </div>
                <div class="dg-stat-glow" style="background:#ef4444;"></div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 dg-animate dg-animate-3">
            <div class="dg-card dg-stat p-3 d-flex align-items-center gap-3">
                <div class="dg-stat-icon" style="background:rgba(6,182,212,.12);color:#06b6d4;"><i
                        class="bi bi-people-fill"></i></div>
                <div>
                    <div class="text-muted small">Total Siswa Aktif</div>
                    <div class="fw-bold fs-4"><?= number_format($jumlah_siswa ?? 0) ?></div>
                </div>
                <div class="dg-stat-glow" style="background:#06b6d4;"></div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 dg-animate dg-animate-4">
            <div class="dg-card dg-stat p-3 d-flex align-items-center gap-3">
                <div class="dg-stat-icon" style="background:rgba(99,102,241,.12);color:#6366f1;"><i
                        class="bi bi-book-fill"></i></div>
                <div>
                    <div class="text-muted small">Jadwal Mapel (Anda)</div>
                    <div class="fw-bold fs-4"><?= count($jadwal_guru) ?></div>
                </div>
                <div class="dg-stat-glow" style="background:#6366f1;"></div>
            </div>
        </div>
    </div>

    <!-- QUICK SEARCH SISWA (DESKTOP) -->
    <div class="dg-card border-0 mb-3 dg-animate dg-search-card-wrapper"
        style="background:linear-gradient(135deg,#f8fafc 0%,#f1f5f9 100%);">
        <div class="card-body p-3">
            <div class="d-flex align-items-center">
                <i class="bi bi-search text-primary me-2 ms-1 fs-5"></i>
                <div class="position-relative flex-grow-1" style="z-index: 101;">
                    <input type="text" id="quickSearchStudent" class="form-control border-0 shadow-none bg-transparent"
                        style="padding-right:35px;font-size:1rem;"
                        placeholder="Pencarian cepat nama atau NIS/NISN siswa..." autocomplete="off">
                    <button type="button" id="btnClearSearch"
                        class="btn btn-link text-muted position-absolute end-0 top-50 translate-middle-y"
                        style="display:none;z-index:10;padding:0 10px;"><i class="bi bi-x-lg"></i></button>
                    <div id="quickSearchResults" class="list-group position-absolute w-100 shadow-lg border"
                        style="z-index: 1050; display:none; max-height:300px; overflow-y:auto; top:100%; margin-top:5px; border-radius:12px;">
                    </div>
                </div>
            </div>
            <div id="quickActionsContainer" class="mt-4" style="display:none;">
                <div class="d-flex align-items-center mb-3 p-3 bg-white rounded-3 shadow-sm border">
                    <img id="qa-student-photo" src="" class="rounded-circle me-3 border"
                        style="width:50px;height:50px;object-fit:cover;">
                    <div>
                        <h6 id="qa-student-name" class="fw-bold mb-0"></h6><small id="qa-student-kelas"
                            class="text-muted"></small>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" id="qa-btn-photo" class="btn btn-sm btn-outline-secondary rounded-pill"><i
                            class="bi bi-image me-1"></i>Lihat Foto</button>
                    <a id="qa-btn-reward" href="javascript:void(0)"
                        class="btn btn-sm btn-outline-success rounded-pill"><i class="bi bi-trophy me-1"></i>Input
                        Reward</a>
                    <a id="qa-btn-reward-cek" href="javascript:void(0)"
                        class="btn btn-sm btn-outline-primary rounded-pill"><i class="bi bi-star me-1"></i>Cek Pengajuan
                        Reward</a>
                    <a id="qa-btn-pelanggaran" href="javascript:void(0)"
                        class="btn btn-sm btn-outline-danger rounded-pill"><i
                            class="bi bi-exclamation-triangle me-1"></i>Input Pelanggaran</a>
                    <a id="qa-btn-surat-input" href="javascript:void(0)"
                        class="btn btn-sm btn-outline-warning rounded-pill"><i
                            class="bi bi-pencil-square me-1"></i>Input Izin/Sakit</a>
                    <a id="qa-btn-surat-cek" href="javascript:void(0)"
                        class="btn btn-sm btn-outline-secondary rounded-pill"><i
                            class="bi bi-card-checklist me-1"></i>Cek Pengajuan Izin</a>
                </div>
            </div>
            <form id="form-qa-reward" action="<?= base_url('reward/pilih_reward') ?>" method="post"
                style="display:none;"><input type="hidden" name="siswa_id" id="qa-reward-siswa-id"></form>
            <form id="form-qa-pelanggaran" action="<?= base_url('pelanggaran/pilih_pelanggaran') ?>" method="post"
                style="display:none;"><input type="hidden" name="siswa_id" id="qa-pelanggaran-siswa-id"></form>
            <form id="form-qa-surat-input" action="<?= base_url('surat/proses_surat_izin') ?>" method="post"
                style="display:none;"><input type="hidden" name="nim[]" id="qa-surat-input-nim"></form>
        </div>
    </div>

    <!-- MAIN GRID: 3 COLUMN -->
    <div class="row g-3">

        <!-- ===== COL LEFT (Jadwal + Kokurikuler + Demografi) ===== -->
        <div class="col-lg-5">

            <!-- Jadwal Mengajar -->
            <div class="dg-card border-0 mb-3 dg-animate dg-animate-1">
                <div
                    class="card-header bg-transparent border-bottom-0 pt-3 pb-0 d-flex align-items-center justify-content-between">
                    <h6 class="fw-bold mb-0"><i class="bi bi-calendar3 text-primary me-2"></i>Jadwal Mengajar</h6>
                    <span class="badge rounded-pill"
                        style="background:rgba(99,102,241,.12);color:#6366f1;font-size:.7rem;"><?= $hari_ini_str ?>,
                        <?= date('d M Y') ?></span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive dg-table-scroll">
                        <table class="table table-hover align-middle mb-0" style="font-size:.82rem;">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Hari/Jam</th>
                                    <th>Mapel & Kelas</th>
                                    <th class="text-center pe-3" style="min-width:160px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($jadwal_guru)): ?>
                                    <?php foreach ($jadwal_guru as $j):
                                        $is_ppp = (strtolower(trim($j->nama_mapel)) == 'ppp' || strpos(strtolower($j->nama_mapel), 'pembiasaan') !== false);
                                        $is_kep = (strtolower(trim($j->nama_mapel)) == 'keputrian');
                                        $url_abs = base_url('akademik/proses_absen/' . $j->id);
                                        if ($is_ppp)
                                            $url_abs = base_url('absensi_ppp/kelola/' . $j->id);
                                        if ($is_kep)
                                            $url_abs = base_url('absensi_keputrian/kelola/' . $j->id);
                                        $is_today = strtolower($j->hari) == strtolower($hari_ini_str);
                                        ?>
                                        <tr class="<?= $is_today ? 'table-primary' : '' ?>">
                                            <td class="ps-3">
                                                <span class="badge bg-secondary rounded-pill"
                                                    style="font-size:.65rem;"><?= htmlspecialchars($j->hari) ?></span>
                                                <div class="text-muted mt-1" style="font-size:.7rem;"><i
                                                        class="bi bi-clock me-1"></i><?= htmlspecialchars($j->jam_mulai ?? '') ?>-<?= htmlspecialchars($j->jam_selesai ?? '') ?>
                                                </div>
                                                <?php if ($is_today): ?><span class="badge rounded-pill mt-1"
                                                        style="background:rgba(99,102,241,.15);color:#6366f1;font-size:.6rem;">Hari
                                                        Ini</span><?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="fw-bold" style="color:var(--dg-primary);font-size:.85rem;">
                                                    <?= htmlspecialchars($j->nama_mapel) ?></div>
                                                <div class="text-muted" style="font-size:.75rem;">Kelas
                                                    <?= htmlspecialchars($j->rombel_nama) ?></div>
                                            </td>
                                            <td class="pe-3">
                                                <div class="action-group">
                                                    <a href="<?= $url_abs ?>" class="btn-action-sm bg-primary text-white"
                                                        title="Input Absensi"><i class="bi bi-qr-code-scan"></i></a>
                                                    <?php if (!$is_ppp && !$is_kep): ?>
                                                        <a href="<?= base_url('akademik/rekap_nilai/' . $j->id) ?>"
                                                            class="btn-action-sm bg-warning text-white" title="Nilai"><i
                                                                class="bi bi-star-fill"></i></a>
                                                        <a href="<?= base_url('akademik/materi/' . $j->id) ?>"
                                                            class="btn-action-sm bg-info text-white" title="Materi"><i
                                                                class="bi bi-journal-bookmark"></i></a>
                                                        <a href="<?= base_url('akademik/kuis/' . $j->id) ?>"
                                                            class="btn-action-sm bg-danger text-white" title="Kuis"><i
                                                                class="bi bi-lightning-fill"></i></a>
                                                        <a href="<?= base_url('akademik/kelompok/' . $j->id) ?>"
                                                            class="btn-action-sm text-white position-relative"
                                                            style="background:#6366f1;" title="Kelompok">
                                                            <i class="bi bi-people-fill"></i><span class="badge-new">NEW</span>
                                                        </a>
                                                    <?php endif; ?>
                                                    <div class="dropdown">
                                                        <button class="btn-action-sm bg-light text-dark" type="button"
                                                            data-bs-toggle="dropdown"><i
                                                                class="bi bi-three-dots-vertical"></i></button>
                                                        <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4"
                                                            style="font-size:.83rem;">
                                                            <?php if ($is_ppp): ?>
                                                                <li><a class="dropdown-item py-2"
                                                                        href="<?= base_url('absensi_ppp/rekap_ranking') ?>"><i
                                                                            class="bi bi-trophy me-2 text-warning"></i>Rekap Ranking
                                                                        PPP</a></li>
                                                            <?php else: ?>
                                                                <li><a class="dropdown-item py-2"
                                                                        href="<?= base_url('akademik/rekap_absen/' . $j->id) ?>"><i
                                                                            class="bi bi-clipboard2-check me-2 text-success"></i>Rekap
                                                                        Absensi</a></li>
                                                                <li><a class="dropdown-item py-2"
                                                                        href="<?= base_url('akademik/portofolio_pembelajaran/' . $j->id) ?>"><i
                                                                            class="bi bi-briefcase me-2 text-dark"></i>Portofolio &
                                                                        Ketuntasan</a></li>
                                                            <?php endif; ?>
                                                            <li>
                                                                <hr class="dropdown-divider">
                                                            </li>
                                                            <li><a class="dropdown-item py-2"
                                                                    href="<?= base_url('akademik/detail_jadwal/' . $j->id) ?>"><i
                                                                        class="bi bi-search me-2 text-primary"></i>Detail
                                                                    Lengkap</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-4">Belum ada jadwal mengajar.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Kokurikuler -->
            <?php if (!empty($kokurikuler_tugas)): ?>
                <div class="dg-card border-0 mb-3 dg-animate dg-animate-2">
                    <div class="card-header bg-transparent border-bottom-0 pt-3 pb-0">
                        <h6 class="fw-bold mb-0"><i class="bi bi-compass text-info me-2"></i>Tugas Ko-Kurikuler</h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" style="font-size:.82rem;">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3">Kelas</th>
                                        <th>Peran</th>
                                        <th class="text-center pe-3">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($kokurikuler_tugas as $kt): ?>
                                        <tr>
                                            <td class="ps-3 fw-bold">Kelas <?= htmlspecialchars($kt->rombel_nama) ?></td>
                                            <td>
                                                <?php if ($kt->peran == 'koordinator'): ?>
                                                    <span class="badge rounded-pill px-3 py-2"
                                                        style="font-size:.68rem;color:#4f46e5;background:rgba(79,70,229,.1);">
                                                        <i class="bi bi-shield-shaded me-1"></i>Koordinator
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge rounded-pill px-3 py-2"
                                                        style="font-size:.68rem;color:#0d9488;background:rgba(13,148,136,.1);">
                                                        <i class="bi bi-people-fill me-1"></i>Fasilitator
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="pe-3">
                                                <div class="action-group">
                                                    <a href="<?= base_url('kokurikuler/input_nilai/' . $kt->rombel_id) ?>"
                                                        class="btn-action-sm text-white" style="background:#6366f1;"
                                                        title="Input Nilai"><i class="bi bi-pencil-square"></i></a>
                                                    <a href="<?= base_url('kokurikuler/proses_absen/' . $kt->rombel_id) ?>"
                                                        class="btn-action-sm bg-success text-white" title="Input Presensi"><i
                                                            class="bi bi-person-check-fill"></i></a>
                                                    <a href="<?= base_url('kokurikuler/jurnal/' . $kt->rombel_id) ?>"
                                                        class="btn-action-sm bg-info text-white" title="Jurnal"><i
                                                            class="bi bi-journal-text"></i></a>
                                                    <a href="<?= base_url('kokurikuler/rekap_absen/' . $kt->rombel_id) ?>"
                                                        class="btn-action-sm bg-warning text-white" title="Rekap Absen"><i
                                                            class="bi bi-table"></i></a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Demografi Siswa -->
            <div class="dg-card border-0 dg-animate dg-animate-3">
                <div class="card-header bg-transparent border-bottom-0 pt-3 pb-0">
                    <h6 class="fw-bold mb-0"><i class="bi bi-pie-chart-fill text-info me-2"></i>Demografi Siswa per
                        Kelas</h6>
                </div>
                <div class="card-body p-2">
                    <?php
                    $demo = [];
                    if (!empty($demografi_siswa)) {
                        foreach ($demografi_siswa as $d) {
                            $kelas = $d->rombel_nama;
                            $jk = strtolower(trim($d->jenis_kelamin));
                            if (!isset($demo[$kelas]))
                                $demo[$kelas] = ['l' => 0, 'p' => 0, 'total' => 0];
                            if ($jk === 'l' || strpos($jk, 'laki') !== false)
                                $demo[$kelas]['l'] += $d->jumlah;
                            elseif ($jk === 'p' || strpos($jk, 'perempuan') !== false)
                                $demo[$kelas]['p'] += $d->jumlah;
                            $demo[$kelas]['total'] += $d->jumlah;
                        }
                    }
                    ?>
                    <div class="table-responsive dg-table-scroll">
                        <table class="table table-bordered table-hover text-center align-middle mb-0"
                            style="font-size:.8rem;">
                            <thead class="table-light">
                                <tr>
                                    <th rowspan="2" class="align-middle text-start ps-3">Kelas</th>
                                    <th colspan="2">Jenis Kelamin</th>
                                    <th rowspan="2" class="align-middle"
                                        style="background:var(--dg-primary);color:#fff;">Total</th>
                                </tr>
                                <tr>
                                    <th style="color:var(--dg-primary);">Laki (L)</th>
                                    <th style="color:var(--dg-danger);">Perempuan (P)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($demo)):
                                    $gl = 0;
                                    $gp = 0;
                                    $gt = 0;
                                    foreach ($demo as $k => $v):
                                        $gl += $v['l'];
                                        $gp += $v['p'];
                                        $gt += $v['total'];
                                        ?>
                                        <tr>
                                            <td class="fw-bold text-start ps-3"><?= htmlspecialchars($k) ?></td>
                                            <td><?= $v['l'] ?></td>
                                            <td><?= $v['p'] ?></td>
                                            <td class="fw-bold"><?= $v['total'] ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <tr class="table-active fw-bold">
                                        <td class="text-start ps-3">Total</td>
                                        <td style="color:var(--dg-primary);"><?= $gl ?></td>
                                        <td style="color:var(--dg-danger);"><?= $gp ?></td>
                                        <td><?= $gt ?></td>
                                    </tr>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-muted py-4">Data belum tersedia.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div><!-- /col left -->

        <!-- ===== COL MIDDLE (Kehadiran + Kuis + Inbox + Pengumuman) ===== -->
        <div class="col-lg-4">

            <!-- PPP Score Card -->
            <div class="dg-card border-0 mb-3 dg-animate dg-animate-1"
                style="background:linear-gradient(135deg,#1e1b4b,#4338ca);color:#fff;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div style="font-size:.65rem;font-weight:700;letter-spacing:1px;color:rgba(255,255,255,.5);">
                            KEDISIPLINAN INPUT PPP — <?= date('F Y') ?></div>
                        <a href="<?= base_url('absensi_ppp') ?>" class="btn btn-sm rounded-pill text-white"
                            style="background:rgba(255,255,255,.15);font-size:.7rem;border:none;">Detail</a>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div class="position-relative" style="flex-shrink:0;">
                            <div class="rounded-circle d-flex align-items-center justify-content-center"
                                style="width:72px;height:72px;background:conic-gradient(#f59e0b <?= $ppp_score ?? 0 ?>%,rgba(255,255,255,.1) 0);">
                                <div class="rounded-circle d-flex align-items-center justify-content-center"
                                    style="width:56px;height:56px;background:#1e1b4b;">
                                    <span class="fw-bold text-white fs-5"><?= $ppp_score ?? 0 ?>%</span>
                                </div>
                            </div>
                        </div>
                        <div>
                            <h5 class="fw-bold text-warning mb-1"><?= $ppp_label ?? 'BELUM ADA DATA' ?></h5>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="badge rounded-pill px-2"
                                    style="background:rgba(255,255,255,.1);font-size:.68rem;"><i
                                        class="bi bi-check-circle text-success me-1"></i><?= $ppp_actual ?? 0 ?>/<?= $ppp_target ?? 0 ?>
                                    Sesi</span>
                                <span class="badge rounded-pill px-2"
                                    style="background:rgba(255,255,255,.1);font-size:.68rem;"><i
                                        class="bi bi-calendar text-warning me-1"></i><?= count($jadwal_guru) ?>
                                    Jadwal</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kehadiran Hari Ini -->
            <?php if (!empty($kehadiran_hari_ini)): ?>
                <div class="dg-card border-0 mb-3 dg-animate dg-animate-2">
                    <div
                        class="card-header bg-transparent border-bottom-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0"><i class="bi bi-person-check-fill text-success me-2"></i>Kehadiran Hari Ini
                        </h6>
                        <span class="badge rounded-pill"
                            style="background:rgba(34,197,94,.12);color:#22c55e;font-size:.68rem;"><?= $hari_ini_str ?></span>
                    </div>
                    <div class="card-body py-2 px-3">
                        <?php foreach ($kehadiran_hari_ini as $kh):
                            $pct_d = $kh['total'] > 0 ? round($kh['hadir'] / $kh['total'] * 100) : 0;
                            $col_d = $pct_d >= 85 ? '#22c55e' : ($pct_d >= 60 ? '#f59e0b' : '#ef4444');
                            ?>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-bold" style="font-size:.82rem;">
                                        Kelas <?= htmlspecialchars($kh['rombel_nama']) ?>
                                        <?php if ($kh['hari_ini']): ?><span class="badge ms-1 rounded-pill"
                                                style="background:rgba(99,102,241,.12);color:#6366f1;font-size:.6rem;">Hari
                                                Ini</span><?php endif; ?>
                                    </span>
                                    <span class="fw-bold" style="color:<?= $col_d ?>;font-size:.82rem;"><?= $pct_d ?>%
                                        (<?= $kh['hadir'] ?>/<?= $kh['total'] ?>)</span>
                                </div>
                                <div class="dg-hadir-bar mb-1">
                                    <div class="dg-hadir-bar-fill" style="width:<?= $pct_d ?>%;background:<?= $col_d ?>;"></div>
                                </div>
                                <div class="d-flex gap-3" style="font-size:.7rem;color:var(--dg-muted);">
                                    <span><i class="bi bi-thermometer text-warning me-1"></i><?= $kh['sakit'] ?> Sakit</span>
                                    <span><i class="bi bi-card-checklist text-info me-1"></i><?= $kh['izin'] ?> Izin</span>
                                    <span><i class="bi bi-x-circle text-danger me-1"></i><?= $kh['alpa'] ?> Alpa</span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Kuis Aktif -->
            <?php if (!empty($pending_kuis)): ?>
                <div class="dg-card border-0 mb-3 dg-animate dg-animate-3">
                    <div
                        class="card-header bg-transparent border-bottom-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0"><i class="bi bi-lightning-fill text-warning me-2"></i>Kuis Sedang Berjalan
                        </h6>
                        <span class="badge rounded-pill"
                            style="background:rgba(245,158,11,.12);color:#f59e0b;font-size:.68rem;"><?= count($pending_kuis) ?>
                            Aktif</span>
                    </div>
                    <div class="card-body py-2 px-3">
                        <?php foreach ($pending_kuis as $kq):
                            $pct_kq = $kq->total_siswa > 0 ? round($kq->sudah_kerjakan / $kq->total_siswa * 100) : 0;
                            $sisa_hari = max(0, (int) ((strtotime($kq->tanggal_selesai) - time()) / 86400));
                            ?>
                            <div class="mb-3 pb-2 border-bottom" style="border-color:var(--dg-border)!important;">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <div class="fw-bold" style="font-size:.83rem;"><?= htmlspecialchars($kq->judul) ?></div>
                                    <span class="badge rounded-pill ms-1 flex-shrink-0"
                                        style="font-size:.62rem;background:<?= $sisa_hari <= 1 ? '#ef4444' : '#f59e0b' ?>;color:#fff;"><?= $sisa_hari ?>h
                                        lagi</span>
                                </div>
                                <div class="text-muted mb-1" style="font-size:.72rem;"><?= htmlspecialchars($kq->nama_mapel) ?>
                                    — <?= htmlspecialchars($kq->rombel_nama) ?></div>
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span style="font-size:.72rem;color:var(--dg-muted);"><i
                                            class="bi bi-people me-1"></i><?= $kq->sudah_kerjakan ?>/<?= $kq->total_siswa ?>
                                        mengerjakan</span>
                                    <span class="fw-bold"
                                        style="font-size:.75rem;color:<?= $pct_kq >= 80 ? '#22c55e' : '#f59e0b' ?>;"><?= $pct_kq ?>%</span>
                                </div>
                                <div class="dg-hadir-bar">
                                    <div class="dg-hadir-bar-fill"
                                        style="width:<?= $pct_kq ?>%;background:<?= $pct_kq >= 80 ? '#22c55e' : '#f59e0b' ?>;"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Pengumuman Sekolah -->
            <?php if (!empty($pengumuman_list)): ?>
                <div class="dg-card border-0 mb-3 dg-animate dg-animate-4">
                    <div class="card-header bg-transparent border-bottom-0 pt-3 pb-0">
                        <h6 class="fw-bold mb-0"><i class="bi bi-megaphone-fill text-primary me-2"></i>Pengumuman Sekolah
                        </h6>
                    </div>
                    <div class="card-body py-2 px-3">
                        <?php foreach (array_slice($pengumuman_list, 0, 4) as $pg): ?>
                            <div class="dg-pengumuman-item mb-2">
                                <div class="fw-bold" style="font-size:.82rem;"><?= htmlspecialchars($pg->judul ?? '') ?></div>
                                <div class="text-muted" style="font-size:.72rem;">
                                    <?= htmlspecialchars(substr($pg->konten ?? '', 0, 80)) ?>...</div>
                                <div class="text-muted" style="font-size:.68rem;"><i
                                        class="bi bi-clock me-1"></i><?= date('d M Y', strtotime($pg->created_at ?? 'now')) ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Inbox Pesan -->
            <?php if (!empty($pesan_masuk_guru)): ?>
                <div class="dg-card border-0 mb-3 dg-animate dg-animate-5">
                    <div
                        class="card-header bg-transparent border-bottom-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0"><i class="bi bi-envelope-fill text-primary me-2"></i>Pesan Masuk</h6>
                        <?php if ($unread_pesan_guru > 0): ?>
                            <span class="badge rounded-pill bg-danger"><?= $unread_pesan_guru ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="card-body py-2 px-3">
                        <?php foreach (array_slice($pesan_masuk_guru, 0, 4) as $pm): ?>
                            <div class="dg-inbox-item">
                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                                    style="width:36px;height:36px;background:rgba(99,102,241,.12);color:#6366f1;font-size:.8rem;">
                                    <?= strtoupper(substr($pm->nama_pengirim ?? '?', 0, 1)) ?>
                                </div>
                                <div class="flex-grow-1 overflow-hidden">
                                    <div class="fw-bold" style="font-size:.82rem;">
                                        <?= htmlspecialchars($pm->nama_pengirim ?? '-') ?></div>
                                    <div class="text-muted text-truncate" style="font-size:.73rem;">
                                        <?= htmlspecialchars($pm->pesan ?? '') ?></div>
                                    <div class="text-muted" style="font-size:.68rem;">
                                        <?= date('d M H:i', strtotime($pm->created_at ?? 'now')) ?></div>
                                </div>
                                <?php if (!($pm->is_read ?? 1)): ?><span class="badge rounded-circle bg-primary"
                                        style="width:8px;height:8px;padding:0;flex-shrink:0;align-self:center;"></span><?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                        <a href="<?= base_url('pesan') ?>" class="btn btn-sm w-100 rounded-pill mt-2"
                            style="background:rgba(99,102,241,.1);color:#6366f1;border:none;font-size:.75rem;">Lihat Semua
                            Pesan</a>
                    </div>
                </div>
            <?php endif; ?>

        </div><!-- /col middle -->

        <!-- ===== COL RIGHT (Chart + Top 10) ===== -->
        <div class="col-lg-3">

            <!-- Chart Tren 6 Bulan -->
            <div class="dg-card border-0 mb-3 dg-animate dg-animate-1">
                <div class="card-header bg-transparent border-bottom-0 pt-3 pb-0">
                    <h6 class="fw-bold mb-0"><i class="bi bi-graph-up-arrow text-primary me-2"></i>Tren Kelas Anda (6
                        Bln)</h6>
                </div>
                <div class="card-body py-2 px-3">
                    <div class="dg-chart-wrap"><canvas id="chartGuruTren"></canvas></div>
                    <div class="d-flex justify-content-center gap-3 mt-2" style="font-size:.7rem;">
                        <span><span class="d-inline-block rounded-circle me-1"
                                style="width:10px;height:10px;background:#ef4444;"></span>Pelanggaran</span>
                        <span><span class="d-inline-block rounded-circle me-1"
                                style="width:10px;height:10px;background:#22c55e;"></span>Reward</span>
                    </div>
                </div>
            </div>

            <!-- Top 10 Reward -->
            <div class="dg-card border-0 mb-3 dg-animate dg-animate-2">
                <div class="card-header bg-transparent border-bottom-0 pt-3 pb-0">
                    <h6 class="fw-bold mb-0"><i class="bi bi-star-fill text-warning me-2"></i>10 Besar Prestasi</h6>
                </div>
                <div class="card-body py-1 px-2">
                    <ul class="list-group list-group-flush">
                        <?php if (!empty($top_10_reward_siswa)):
                            $no = 1;
                            foreach ($top_10_reward_siswa as $r):
                                $foto_r = !empty($r->foto) && file_exists(FCPATH . 'assets/foto_siswa/' . $r->foto) ? $r->foto : '';
                                $words = explode(' ', trim($r->nama));
                                $init = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                                ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center px-1 py-2 border-bottom"
                                    style="border-color:var(--dg-border)!important;">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="fw-bold <?= $no <= 3 ? 'text-warning' : 'text-muted' ?>"
                                            style="width:20px;font-size:.85rem;">#<?= $no++ ?></span>
                                        <?php if ($foto_r): ?>
                                            <img src="<?= base_url('assets/foto_siswa/' . $foto_r) ?>" class="rounded-circle"
                                                style="width:28px;height:28px;object-fit:cover;">
                                        <?php else: ?>
                                            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold"
                                                style="width:28px;height:28px;background:rgba(34,197,94,.1);color:#22c55e;font-size:.7rem;">
                                                <?= htmlspecialchars($init) ?></div>
                                        <?php endif; ?>
                                        <div>
                                            <a href="<?= base_url('siswa/detail/' . $r->nim) ?>"
                                                class="text-decoration-none fw-bold"
                                                style="font-size:.78rem;color:var(--dg-text);"><?= htmlspecialchars($r->nama) ?></a>
                                            <div style="font-size:.68rem;color:var(--dg-muted);">
                                                <?= htmlspecialchars($r->rombel_nama) ?></div>
                                        </div>
                                    </div>
                                    <span class="badge bg-success rounded-pill" style="font-size:.68rem;"><?= $r->total_point ?>
                                        Pts</span>
                                </li>
                            <?php endforeach; else: ?>
                            <li class="list-group-item text-center text-muted py-3 border-0" style="font-size:.82rem;">Belum
                                ada data prestasi.</li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>

            <!-- Top 10 Pelanggaran -->
            <div class="dg-card border-0 dg-animate dg-animate-3">
                <div class="card-header bg-transparent border-bottom-0 pt-3 pb-0">
                    <h6 class="fw-bold mb-0"><i class="bi bi-emoji-frown-fill text-danger me-2"></i>10 Besar Pelanggaran
                    </h6>
                </div>
                <div class="card-body py-1 px-2">
                    <ul class="list-group list-group-flush">
                        <?php if (!empty($top_10_pelanggaran_siswa)):
                            $no = 1;
                            foreach ($top_10_pelanggaran_siswa as $p):
                                $foto_p = !empty($p->foto) && file_exists(FCPATH . 'assets/foto_siswa/' . $p->foto) ? $p->foto : '';
                                $words = explode(' ', trim($p->nama));
                                $init = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                                ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center px-1 py-2 border-bottom"
                                    style="border-color:var(--dg-border)!important;">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="fw-bold <?= $no <= 3 ? 'text-danger' : 'text-muted' ?>"
                                            style="width:20px;font-size:.85rem;">#<?= $no++ ?></span>
                                        <?php if ($foto_p): ?>
                                            <img src="<?= base_url('assets/foto_siswa/' . $foto_p) ?>" class="rounded-circle"
                                                style="width:28px;height:28px;object-fit:cover;">
                                        <?php else: ?>
                                            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold"
                                                style="width:28px;height:28px;background:rgba(239,68,68,.1);color:#ef4444;font-size:.7rem;">
                                                <?= htmlspecialchars($init) ?></div>
                                        <?php endif; ?>
                                        <div>
                                            <a href="<?= base_url('siswa/detail/' . $p->nim) ?>"
                                                class="text-decoration-none fw-bold"
                                                style="font-size:.78rem;color:var(--dg-text);"><?= htmlspecialchars($p->nama) ?></a>
                                            <div style="font-size:.68rem;color:var(--dg-muted);">
                                                <?= htmlspecialchars($p->rombel_nama) ?></div>
                                        </div>
                                    </div>
                                    <span class="badge bg-danger rounded-pill" style="font-size:.68rem;"><?= $p->total_point ?>
                                        Pts</span>
                                </li>
                            <?php endforeach; else: ?>
                            <li class="list-group-item text-center text-muted py-3 border-0" style="font-size:.82rem;">Belum
                                ada data pelanggaran.</li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>

        </div><!-- /col right -->
    </div><!-- /row main grid -->
</div><!-- /desktop wrap -->


<!-- ============================================================
     MODALS
     ============================================================ -->

<!-- Modal Master Reward -->
<div class="modal fade" id="modal-reward" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow" style="border-radius:16px;">
            <div class="modal-header border-bottom-0" style="background:rgba(34,197,94,.08);">
                <h5 class="modal-title fw-bold text-success"><i class="bi bi-trophy-fill me-2"></i>Daftar Prestasi
                    (Reward)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">No</th>
                                <th>Nama Prestasi</th>
                                <th class="text-center pe-4">Poin</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($master_reward)):
                                $nr = 1;
                                foreach ($master_reward as $mr): ?>
                                    <tr>
                                        <td class="ps-4 text-muted fw-bold"><?= $nr++ ?></td>
                                        <td class="fw-bold"><?= htmlspecialchars($mr->reward_nama) ?></td>
                                        <td class="text-center pe-4"><span
                                                class="badge bg-success rounded-pill px-3">+<?= $mr->reward_point ?></span></td>
                                    </tr>
                                <?php endforeach; else: ?>
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">Belum ada data.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer border-top-0 bg-light rounded-bottom-4">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Master Pelanggaran -->
<div class="modal fade" id="modal-pelanggaran" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow" style="border-radius:16px;">
            <div class="modal-header border-bottom-0" style="background:rgba(239,68,68,.08);">
                <h5 class="modal-title fw-bold text-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i>Daftar
                    Pelanggaran Aktif</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Kode</th>
                                <th>Bentuk Pelanggaran</th>
                                <th class="text-center pe-4">Poin</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($master_pelanggaran)):
                                foreach ($master_pelanggaran as $mp): ?>
                                    <tr>
                                        <td class="ps-4 text-muted fw-bold"><?= htmlspecialchars($mp->pelanggaran_id) ?></td>
                                        <td class="fw-bold"><?= htmlspecialchars($mp->pelanggaran_nama) ?></td>
                                        <td class="text-center pe-4">
                                            <?php if (!empty($mp->pelanggaran_point) && $mp->pelanggaran_point > 0): ?>
                                                <span
                                                    class="badge bg-danger rounded-pill px-3">-<?= $mp->pelanggaran_point ?></span>
                                            <?php else: ?>
                                                <div class="d-flex justify-content-center gap-1">
                                                    <span class="badge bg-danger rounded-pill px-2">-<?= $mp->point_1 ?? 0 ?></span>
                                                    <span class="badge bg-danger rounded-pill px-2">-<?= $mp->point_2 ?? 0 ?></span>
                                                    <span class="badge bg-danger rounded-pill px-2">-<?= $mp->point_3 ?? 0 ?></span>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; else: ?>
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">Belum ada data.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer border-top-0 bg-light rounded-bottom-4">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Notif Piket -->
<?php if (isset($is_piket_hari_ini) && $is_piket_hari_ini): ?>
    <div class="modal fade" id="modalNotifPiket" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow" style="border-radius:16px;overflow:hidden;">
                <div class="modal-header bg-primary text-white border-0 py-3">
                    <h5 class="modal-title fw-bold"><i class="bi bi-bell-fill me-2 text-warning"></i>Pengingat Jadwal Piket
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center p-4">
                    <i class="bi bi-calendar-check text-primary" style="font-size:4rem;"></i>
                    <h5 class="fw-bold mt-3 mb-2">Anda Memiliki Jadwal Piket Hari Ini!</h5>
                    <p class="text-muted mb-4">Silakan buka Jurnal Piket Harian untuk mencatat kejadian, absensi guru, dan
                        absensi siswa.</p>
                    <div class="d-grid gap-2">
                        <a href="<?= base_url('piket/jurnal') ?>" class="btn btn-primary btn-lg rounded-pill fw-bold"><i
                                class="bi bi-journal-check me-2"></i>Buka Jurnal Piket</a>
                        <button type="button" class="btn btn-light rounded-pill fw-bold" data-bs-dismiss="modal">Nanti
                            Saja</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function () {
            if (!sessionStorage.getItem('piket_modal_shown')) {
                new bootstrap.Modal(document.getElementById('modalNotifPiket')).show();
                sessionStorage.setItem('piket_modal_shown', '1');
            }
        });
    </script>
<?php endif; ?>

<?php $this->load->view('dashboard/modal_petugas'); ?>

<?php if ($ada_ultah): ?>
<!-- ============================================================
     MODAL PRATINJAU & KIRIM UCAPAN ULANG TAHUN
     ============================================================ -->
<div class="modal fade" id="modalUcapanUltah" tabindex="-1" aria-labelledby="modalUcapanUltahLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header border-0 p-3 px-4" style="background: linear-gradient(135deg, #fdf2f8 0%, #fff1f2 100%); border-bottom: 1px solid #fce7f3 !important;">
                <div class="d-flex align-items-center gap-2">
                    <span style="font-size: 1.6rem; line-height: 1;">🎂</span>
                    <div>
                        <h6 class="modal-title fw-bold mb-0" id="modalUcapanUltahLabel" style="color: #9d174d;">Ucapan Ulang Tahun Hari Ini</h6>
                        <small class="text-muted" style="font-size: 0.75rem;">Siap disalin atau dikirimkan ke WhatsApp / Grup</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-2 d-flex align-items-center justify-content-between">
                    <label class="form-label small fw-bold text-muted mb-0 text-uppercase">
                        <i class="bi bi-pencil-square me-1"></i> Format Teks Ucapan
                    </label>
                    <button type="button" class="btn btn-link text-decoration-none p-0 text-muted extra-small" onclick="resetUcapanUltah()" style="font-size: 0.75rem;">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset Teks
                    </button>
                </div>
                <textarea id="textareaUcapanUltah" class="form-control p-3 mb-3" rows="8" style="font-size: 0.9rem; line-height: 1.6; border-radius: 12px; border: 1.5px solid #fce7f3; background: #fffdfd; font-family: inherit; resize: vertical;"><?= htmlspecialchars($default_teks_ucapan) ?></textarea>
                <div class="alert alert-light border small p-2.5 mb-0 text-muted d-flex align-items-center gap-2" style="border-radius: 10px; font-size: 0.78rem;">
                    <i class="bi bi-info-circle-fill text-primary fs-6"></i>
                    <div>Teks sudah diformat otomatis. Anda dapat menyesuaikan isi pesan di atas sebelum menyalin atau mengirimkannya.</div>
                </div>
            </div>
            <div class="modal-footer border-0 p-3 px-4 bg-light d-flex justify-content-between">
                <button type="button" class="btn btn-secondary rounded-pill px-4 btn-sm fw-bold" data-bs-dismiss="modal">Tutup</button>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-light border rounded-pill px-3 py-1.5 btn-sm fw-bold shadow-sm btn-copy-ultah-action" onclick="copyUcapanUltah()" style="color: #be185d; border-color: #fbcfe8; background: #fff;">
                        <i class="bi bi-clipboard-check-fill me-1" style="color: #be185d;"></i> Salin Teks
                    </button>
                    <button type="button" class="btn btn-success text-white rounded-pill px-3 py-1.5 btn-sm fw-bold shadow-sm" onclick="sendWhatsAppUcapanUltah()" style="background: #25D366; border: none;">
                        <i class="bi bi-whatsapp me-1"></i> Kirim ke WhatsApp
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const DEFAULT_TEKS_UCAPAN_ULTAH = <?= json_encode($default_teks_ucapan) ?>;

    function resetUcapanUltah() {
        const textarea = document.getElementById('textareaUcapanUltah');
        if (textarea) {
            textarea.value = DEFAULT_TEKS_UCAPAN_ULTAH;
        }
    }

    function openModalUcapanUltah() {
        const modalEl = document.getElementById('modalUcapanUltah');
        if (modalEl && typeof bootstrap !== 'undefined') {
            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.show();
        }
    }

    function sendWhatsAppUcapanUltah() {
        const textarea = document.getElementById('textareaUcapanUltah');
        const text = textarea ? textarea.value : DEFAULT_TEKS_UCAPAN_ULTAH;
        const url = 'https://api.whatsapp.com/send?text=' + encodeURIComponent(text);
        window.open(url, '_blank');
    }

    function copyUcapanUltah() {
        const textarea = document.getElementById('textareaUcapanUltah');
        const text = textarea ? textarea.value : DEFAULT_TEKS_UCAPAN_ULTAH;

        function showSuccessFeedback() {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'success',
                    title: 'Ucapan Berhasil Disalin!',
                    text: 'Teks ucapan ulang tahun sudah disalin ke clipboard dan siap dikirim ke WhatsApp / Grup.',
                    timer: 2000,
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-end'
                });
            } else {
                alert('Teks ucapan berhasil disalin ke clipboard!');
            }

            const buttons = document.querySelectorAll('.btn-copy-ultah-action');
            buttons.forEach(btn => {
                const orig = btn.innerHTML;
                btn.innerHTML = '<i class="bi bi-check2-circle text-success me-1"></i> <span class="text-success">Tersalin!</span>';
                setTimeout(() => { btn.innerHTML = orig; }, 2000);
            });
        }

        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(showSuccessFeedback).catch(() => {
                fallbackCopyUltah(text, showSuccessFeedback);
            });
        } else {
            fallbackCopyUltah(text, showSuccessFeedback);
        }
    }

    function fallbackCopyUltah(text, callback) {
        const ta = document.createElement('textarea');
        ta.value = text;
        ta.style.position = 'fixed';
        ta.style.left = '-9999px';
        ta.style.top = '0';
        document.body.appendChild(ta);
        ta.focus();
        ta.select();
        try {
            const successful = document.execCommand('copy');
            if (successful && callback) callback();
        } catch (e) {
            console.error('Copy failed', e);
            alert('Gagal menyalin otomatis. Silakan buka menu Pratinjau dan salin teks secara manual.');
        }
        document.body.removeChild(ta);
    }
</script>
<?php endif; ?>


<!-- ============================================================
     SCRIPTS
     ============================================================ -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>

<script>
    /* ---- Flash Messages ---- */
    <?php if ($this->session->flashdata('error')): ?>
        Swal.fire({ icon: 'error', title: 'Gagal', text: '<?= $this->session->flashdata('error') ?>', timer: 3000, confirmButtonText: 'OK' });
    <?php endif; ?>
    <?php if ($this->session->flashdata('success')): ?>
        Swal.fire({ icon: 'success', title: 'Berhasil', text: '<?= $this->session->flashdata('success') ?>', timer: 3000, confirmButtonText: 'OK' });
    <?php endif; ?>

        /* ---- Dark Mode ---- */
        (function () {
            const root = document.documentElement;
            const btn = document.getElementById('dg-darkmode-btn');
            const icon = document.getElementById('dg-darkmode-icon');
            const saved = localStorage.getItem('sasti_theme') || 'light';
            if (saved === 'dark') {
                root.setAttribute('data-theme', 'dark');
                icon.className = 'bi bi-sun-fill';
            }
            btn.addEventListener('click', () => {
                const isDark = root.getAttribute('data-theme') === 'dark';
                root.setAttribute('data-theme', isDark ? 'light' : 'dark');
                icon.className = isDark ? 'bi bi-moon-fill' : 'bi bi-sun-fill';
                localStorage.setItem('sasti_theme', isDark ? 'light' : 'dark');
            });
        })();

    /* ---- Chart: Tren 6 Bulan Kelas Guru ---- */
    (function () {
        const canvas = document.getElementById('chartGuruTren');
        if (!canvas) return;
        const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        const gridColor = isDark ? 'rgba(255,255,255,.06)' : 'rgba(0,0,0,.05)';
        const tickColor = isDark ? '#94a3b8' : '#64748b';

        const labels = <?= json_encode($grafik_guru_bulan ?? []) ?>;
        const dataPel = <?= json_encode($grafik_guru_pelanggaran ?? []) ?>;
        const dataRew = <?= json_encode($grafik_guru_reward ?? []) ?>;

        new Chart(canvas.getContext('2d'), {
            type: 'bar',
            data: {
                labels,
                datasets: [
                    {
                        label: 'Pelanggaran',
                        data: dataPel,
                        backgroundColor: 'rgba(239,68,68,.7)',
                        borderRadius: 6,
                        borderSkipped: false,
                    },
                    {
                        label: 'Reward',
                        data: dataRew,
                        backgroundColor: 'rgba(34,197,94,.7)',
                        borderRadius: 6,
                        borderSkipped: false,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false }, tooltip: { cornerRadius: 8 } },
                scales: {
                    x: { grid: { color: gridColor }, ticks: { color: tickColor, font: { size: 9 } } },
                    y: { grid: { color: gridColor }, ticks: { color: tickColor, font: { size: 9 }, stepSize: 1 }, beginAtZero: true }
                }
            }
        });
    })();

    /* ---- Quick Search Siswa ---- */
    let searchTimer;

    $('#quickSearchStudent, #quickSearchStudentMobile').on('input', function () {
        clearTimeout(searchTimer);
        const query = $(this).val();
        const isMobile = $(this).attr('id') === 'quickSearchStudentMobile';
        const resultsContainer = isMobile ? $('#quickSearchResultsMobile') : $('#quickSearchResults');
        if (query.length < 2) { resultsContainer.hide(); return; }

        searchTimer = setTimeout(() => {
            $.ajax({
                url: '<?= base_url("home/search_siswa_ajax") ?>',
                data: { q: query },
                dataType: 'json',
                success: function (res) {
                    resultsContainer.empty();
                    if (res.length > 0) {
                        res.forEach(item => {
                            const fotoUrl = item.foto
                                ? `<?= base_url('assets/foto_siswa/') ?>${item.foto}`
                                : `https://ui-avatars.com/api/?name=${encodeURIComponent(item.nama)}&background=6366f1&color=fff`;
                            const html = `
                            <a href="#" class="list-group-item list-group-item-action quick-search-item"
                                data-nim="${item.nim}" data-nama="${item.nama}"
                                data-kelas="${item.rombel_nama || 'Tidak ada kelas'}" data-foto="${fotoUrl}">
                                <div class="d-flex align-items-center">
                                    <img src="${fotoUrl}" class="rounded-circle me-3" style="width:38px;height:38px;object-fit:cover;">
                                    <div>
                                        <h6 class="mb-0 fw-bold" style="font-size:.88rem;">${item.nama}</h6>
                                        <small class="text-muted" style="font-size:.72rem;">${item.nim} — ${item.rombel_nama || 'Belum ada kelas'}</small>
                                    </div>
                                </div>
                            </a>`;
                            resultsContainer.append(html);
                        });
                        resultsContainer.show();
                    } else {
                        resultsContainer.html('<div class="list-group-item text-muted text-center py-3">Siswa tidak ditemukan</div>').show();
                    }
                }
            });
        }, 300);
    });

    function selectStudent(nim, nama, kelas, foto) {
        $('#quickSearchResults, #quickSearchResultsMobile').hide();
        $('#quickSearchStudent, #quickSearchStudentMobile').val(nama);
        $('#btnClearSearch, #btnClearSearchMobile').show();
        $('#quickActionsContainer').slideDown();
        $('#quickActionsContainerMobile').slideDown();

        $('#qa-student-name, #qa-student-name-mobile').text(nama);
        $('#qa-student-kelas, #qa-student-kelas-mobile').text(kelas);
        $('#qa-student-photo, #qa-student-photo-mobile').attr('src', foto);

        $('#qa-btn-photo, #qa-student-photo-mobile').off('click').on('click', function () {
            Swal.fire({ title: nama, text: kelas, imageUrl: foto, imageWidth: 200, imageHeight: 200, imageAlt: 'Foto', confirmButtonText: 'Tutup', customClass: { image: 'rounded-circle shadow' } });
        });

        $('#qa-btn-reward, #qa-btn-reward-mobile').off('click').on('click', function () {
            $('#qa-reward-siswa-id').val(nim); $('#form-qa-reward').submit();
        });
        $('#qa-btn-reward-cek').attr('href', `<?= base_url('reward/approval?nim=') ?>${nim}`);
        $('#qa-btn-pelanggaran, #qa-btn-pelanggaran-mobile').off('click').on('click', function () {
            $('#qa-pelanggaran-siswa-id').val(nim); $('#form-qa-pelanggaran').submit();
        });
        $('#qa-btn-surat-input, #qa-btn-surat-input-mobile').off('click').on('click', function () {
            $('#qa-surat-input-nim').val(nim); $('#form-qa-surat-input').submit();
        });
        $('#qa-btn-surat-cek').attr('href', `<?= base_url('surat/daftar_pengajuan?nim=') ?>${nim}`);
    }

    $(document).on('click', '.quick-search-item', function (e) {
        e.preventDefault();
        const nim = $(this).data('nim'), nama = $(this).data('nama'), kelas = $(this).data('kelas'), foto = $(this).data('foto');
        sessionStorage.setItem('sasti_last_student', JSON.stringify({ nim, nama, kelas, foto }));
        selectStudent(nim, nama, kelas, foto);
    });

    $(document).ready(function () {
        const saved = sessionStorage.getItem('sasti_last_student');
        if (saved) {
            try {
                const d = JSON.parse(saved);
                if (d.nim && d.nama) {
                    $('#quickSearchStudent, #quickSearchStudentMobile').val(d.nama);
                    $('#btnClearSearch, #btnClearSearchMobile').show();
                    selectStudent(d.nim, d.nama, d.kelas, d.foto);
                }
            } catch (e) { console.error(e); }
        }
    });

    $(document).on('click', function (e) {
        if (!$(e.target).closest('.position-relative').length) {
            $('#quickSearchResults, #quickSearchResultsMobile').hide();
        }
    });

    $('#btnClearSearch, #btnClearSearchMobile').on('click', function () {
        $('#quickSearchStudent, #quickSearchStudentMobile').val('');
        $('#quickActionsContainer, #quickActionsContainerMobile').slideUp();
        $('#btnClearSearch, #btnClearSearchMobile').hide();
        sessionStorage.removeItem('sasti_last_student');
    });
</script>

<!-- Modal Scan QR Check-in Ruangan (Dashboard Guru) -->
<div class="modal fade" id="modalQrScannerGuru" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-0 p-3 px-4 text-white" style="background: linear-gradient(135deg, #059669, #0d9488);">
                <h6 class="modal-title fw-bold mb-0"><i class="bi bi-qr-code-scan me-2"></i>Scan QR Check-in Ruangan</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" onclick="stopGuruQrScanner()"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Keperluan / Aktivitas</label>
                    <input type="text" id="dgCheckinKeperluan" class="form-control form-control-sm" value="KBM / Mengajar">
                </div>
                <div id="dgQrReaderWrap" class="rounded-3 overflow-hidden border bg-dark mb-3" style="min-height: 220px;">
                    <div id="dgQrReader" style="width:100%;"></div>
                </div>
                <div id="dgQrScanMsg" class="small text-muted text-center mb-3">Arahkan kamera ke QR Code pintu ruangan untuk check-in otomatis.</div>
                <div class="border-top pt-3">
                    <div class="small fw-semibold text-muted mb-1">Atau pilih ruangan manual:</div>
                    <div class="input-group input-group-sm">
                        <select id="dgManualRoomSelect" class="form-select"></select>
                        <button type="button" class="btn btn-success fw-semibold px-3" onclick="submitGuruManualCheckin()">Check-in</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
    let dgQrScanner = null;

    function loadGuruCheckinStatus() {
        fetch('<?= base_url("live/api_my_checkin") ?>')
            .then(r => r.json())
            .then(res => {
                const targets = [
                    { txt: document.getElementById('dgCheckinStatusText'), btn: document.getElementById('dgBtnCheckout') },
                    { txt: document.getElementById('dgCheckinStatusTextMobile'), btn: document.getElementById('dgBtnCheckoutMobile') }
                ];
                targets.forEach(({ txt, btn }) => {
                    if (!txt) return;
                    if (res.status === 'ok' && res.data) {
                        txt.innerHTML = 'Sedang berada di <b class="text-success">' + res.data.ruangan_nama + '</b> (' + (res.data.keperluan || 'Aktif') + ') • sejak ' + String(res.data.checkin_at || '').slice(11, 16);
                        if (btn) btn.classList.remove('d-none');
                    } else {
                        txt.textContent = 'Anda belum check-in di ruangan manapun saat ini.';
                        if (btn) btn.classList.add('d-none');
                    }
                });
            }).catch(() => {});
    }

    function populateGuruRoomsDropdown() {
        const sel = document.getElementById('dgManualRoomSelect');
        if (!sel || sel.options.length > 0) return;
        fetch('<?= base_url("live/api_state") ?>')
            .then(r => r.json())
            .then(res => {
                const opts = [];
                (res.rooms || []).forEach(r => opts.push({ name: r.rombel_nama, id: r.rombel_id }));
                (res.facilities || []).forEach(f => opts.push({ name: f.label, id: 0 }));
                sel.innerHTML = opts.map(o => `<option value="${o.name}" data-rombel="${o.id}">${o.name}</option>`).join('');
            }).catch(() => {});
    }

    function sendGuruCheckin(roomName, rombelId) {
        const kep = document.getElementById('dgCheckinKeperluan').value || 'KBM / Mengajar';
        const body = new URLSearchParams({
            ruangan_nama: roomName,
            rombel_id: rombelId || 0,
            keperluan: kep,
            durasi: 90
        });
        fetch('<?= base_url("live/api_checkin") ?>', { method: 'POST', body: body })
            .then(r => r.json())
            .then(res => {
                if (res.status === 'ok') {
                    stopGuruQrScanner();
                    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalQrScannerGuru')).hide();
                    loadGuruCheckinStatus();
                } else {
                    alert(res.message || 'Gagal check-in.');
                }
            })
            .catch(() => alert('Gagal menghubungi server.'));
    }

    function submitGuruManualCheckin() {
        const sel = document.getElementById('dgManualRoomSelect');
        if (!sel || !sel.value) return;
        const opt = sel.options[sel.selectedIndex];
        sendGuruCheckin(sel.value, opt ? opt.getAttribute('data-rombel') : 0);
    }

    function guruCheckoutRoom() {
        fetch('<?= base_url("live/api_checkout") ?>', { method: 'POST' })
            .then(r => r.json())
            .then(res => {
                if (res.status === 'ok') loadGuruCheckinStatus();
            });
    }

    function stopGuruQrScanner() {
        if (dgQrScanner) {
            dgQrScanner.stop().then(() => { dgQrScanner.clear(); dgQrScanner = null; }).catch(() => { dgQrScanner = null; });
        }
    }

    function openGuruQrCheckin() {
        populateGuruRoomsDropdown();
        const modalEl = document.getElementById('modalQrScannerGuru');
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
        modalEl.addEventListener('hidden.bs.modal', stopGuruQrScanner, { once: true });

        if (typeof Html5Qrcode !== 'undefined') {
            setTimeout(() => {
                if (dgQrScanner) return;
                dgQrScanner = new Html5Qrcode('dgQrReader');
                dgQrScanner.start(
                    { facingMode: 'environment' },
                    { fps: 10, qrbox: { width: 200, height: 200 } },
                    (decodedText) => {
                        let roomName = decodedText;
                        try {
                            const u = new URL(decodedText);
                            if (u.searchParams.get('room')) roomName = u.searchParams.get('room');
                        } catch (e) {}
                        document.getElementById('dgQrScanMsg').innerHTML = '<span class="text-success fw-bold">QR Terbaca: ' + roomName + '</span>';
                        sendGuruCheckin(roomName, 0);
                    }
                ).catch(() => {
                    document.getElementById('dgQrScanMsg').textContent = 'Kamera tidak tersedia/diizinkan. Silakan pilih ruangan manual di bawah.';
                });
            }, 300);
        }
    }

    document.addEventListener('DOMContentLoaded', loadGuruCheckinStatus);
</script>