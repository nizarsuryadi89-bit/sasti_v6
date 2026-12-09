<?php
// =========================================================================
// DASHBOARD LAPORAN & COMMAND CENTER KEPALA SEKOLAH - SASTI v6
// Fully Responsive Mobile-First Architecture (Ultra Modern, Clean & Unified)
// =========================================================================

// Fallback & Data Normalization
$foto_user = $this->session->userdata('foto') ?: 'default.jpg';
$foto_path_user = FCPATH . 'assets/foto_guru/' . $foto_user;
if (!file_exists($foto_path_user) || empty($foto_user)) {
    $foto_user = 'default.jpg';
}

$nama_user = $this->session->userdata('nama') ?: ($this->session->userdata('username') ?: 'Kepala Sekolah');
$level_user = strtoupper($this->session->userdata('level') ?: 'KEPSEK');

// Salam Waktu
$jam = (int) date('H');
$salam = 'Selamat Malam';
if ($jam >= 3 && $jam < 11)
    $salam = 'Selamat Pagi';
elseif ($jam >= 11 && $jam < 15)
    $salam = 'Selamat Siang';
elseif ($jam >= 15 && $jam < 18)
    $salam = 'Selamat Sore';

// Metrics Calculation
$total_pelanggaran = (int) ($pelanggaran->total_pelanggaran ?? 0);
$total_poin_pelanggaran = (int) ($pelanggaran->total_poin ?? 0);

$total_reward = (int) ($reward->total_reward ?? 0);
$total_poin_reward = (int) ($reward->total_poin ?? 0);

$total_guru = (int) ($penggunaan_app['total_guru'] ?? 0);
$guru_sudah_app = (int) ($penggunaan_app['sudah_menggunakan'] ?? 0);
$guru_belum_app = (int) ($penggunaan_app['belum_menggunakan'] ?? 0);
$pct_app = $total_guru > 0 ? round(($guru_sudah_app / $total_guru) * 100) : 0;

$siswa_hadir = (int) ($kehadiran_siswa['hadir'] ?? 0);
$siswa_sakit = (int) ($kehadiran_siswa['sakit'] ?? 0);
$siswa_izin = (int) ($kehadiran_siswa['izin'] ?? 0);
$siswa_alpa = (int) ($kehadiran_siswa['alpa'] ?? 0);
$total_siswa_absen = $siswa_sakit + $siswa_izin + $siswa_alpa;
$total_siswa_log = $siswa_hadir + $total_siswa_absen;
$pct_hadir_siswa = $total_siswa_log > 0 ? round(($siswa_hadir / $total_siswa_log) * 100, 1) : 100;

$guru_sakit_izin = (int) ($kehadiran_guru['sakit'] ?? 0) + (int) ($kehadiran_guru['izin'] ?? 0);
$guru_dinas = (int) ($kehadiran_guru['dinas luar'] ?? 0);
$guru_alpha = (int) ($kehadiran_guru['tanpa keterangan'] ?? 0);
$total_guru_absen = $guru_sakit_izin + $guru_dinas + $guru_alpha;

$periode_label = ($periode_awal ?? date('d M Y', strtotime('-7 days'))) . ' — ' . ($periode_akhir ?? date('d M Y'));

// Status Live PPP & KBM Hari Ini
$status_ppp = $status_ppp_today ?? [
    'hari' => 'Hari Ini',
    'total_kelas' => 0,
    'sudah_input' => 0,
    'belum_input' => 0,
    'persen' => 0
];
$status_kbm = $status_kbm_today ?? [
    'hari' => 'Hari Ini',
    'total_jadwal' => 0,
    'terlaksana' => 0,
    'belum' => 0,
    'persen' => 0
];

// Data Laporan Kebersihan & Kerapihan Kelas
$kebersihan_data = $laporan_kebersihan ?? [
    'total_catatan' => 0,
    'total_bersih_reward' => 0,
    'total_kotor_pelanggaran' => 0,
    'poin_reward' => 0,
    'poin_pelanggaran' => 0,
    'kelas_terbersih' => [],
    'kelas_perlu_perhatian' => [],
    'recent_logs' => [],
    'lapor_publik' => [],
    'total_lapor_publik' => 0,
    'total_lapor_menunggu' => 0,
    'total_lapor_proses' => 0,
    'total_lapor_selesai' => 0
];

// Data Ulang Tahun Guru & Siswa Hari Ini
$guru_ultah_hari_ini = $guru_ultah_hari_ini ?? [];
$siswa_ultah_hari_ini = $siswa_ultah_hari_ini ?? [];
$ada_ultah = (!empty($guru_ultah_hari_ini) || !empty($siswa_ultah_hari_ini));

// Format Teks Ucapan Ulang Tahun untuk Copy & WhatsApp
$ultah_names_list = [];
if (!empty($guru_ultah_hari_ini)) {
    foreach ($guru_ultah_hari_ini as $gu) {
        $ultah_names_list[] = trim($gu->guru_namalengkap) . ' (Guru)';
    }
}
if (!empty($siswa_ultah_hari_ini)) {
    foreach ($siswa_ultah_hari_ini as $su) {
        $r_nama = trim($su->rombel_nama ?? 'Siswa');
        $ultah_names_list[] = trim($su->nama) . (!empty($r_nama) ? ' (' . $r_nama . ')' : '');
    }
}
$nama_akun_ttd = $nama_user ?: 'Kepala Sekolah';
$default_teks_ucapan = "Assalamualaikum\nSeluruh warga PATAS mengucapkan\nSelamat Ulang Tahun \n" . implode("\n", $ultah_names_list) . "\nSemoga di usia yg baru ini, semakin semangat belajar, dimudahkan dalam  menggapai cita2 dan terus menjadi pribadi yg membanggakan. Aamiin...";
?>

<style>
    /* Google Fonts */
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap');

    .kp-wrapper {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        background-color: #f8fafc;
        min-height: 100vh;
        color: #1e293b;
    }

    .outfit {
        font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif;
    }

    /* Executive Hero Banner */
    .kp-header-card {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #312e81 100%);
        border-radius: 22px;
        padding: 1.5rem;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px -8px rgba(15, 23, 42, 0.35);
        margin-bottom: 1.5rem;
    }

    .kp-header-card::before {
        content: '';
        position: absolute;
        top: -60px;
        right: -60px;
        width: 260px;
        height: 260px;
        background: radial-gradient(circle, rgba(99, 102, 241, 0.25) 0%, rgba(99, 102, 241, 0) 70%);
        border-radius: 50%;
        pointer-events: none;
    }

    .kp-header-card::after {
        content: '';
        position: absolute;
        bottom: -50px;
        left: 20%;
        width: 180px;
        height: 180px;
        background: radial-gradient(circle, rgba(56, 189, 248, 0.15) 0%, rgba(56, 189, 248, 0) 70%);
        border-radius: 50%;
        pointer-events: none;
    }

    .kp-avatar-wrap {
        position: relative;
        display: inline-block;
        flex-shrink: 0;
    }

    .kp-avatar-img {
        width: 76px;
        height: 76px;
        object-fit: cover;
        border-radius: 50%;
        border: 3px solid rgba(255, 255, 255, 0.85);
        background: #ffffff;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
    }

    .kp-status-dot {
        position: absolute;
        width: 14px;
        height: 14px;
        border-radius: 50%;
        background-color: #22c55e;
        border: 2.5px solid #0f172a;
        bottom: 4px;
        right: 4px;
    }

    /* Core Card Style */
    .kp-card {
        background: #ffffff;
        border-radius: 18px;
        border: 1px solid rgba(226, 232, 240, 0.9);
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.03);
        transition: transform 0.2s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }

    .kp-card:hover {
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.06);
    }

    /* Live Supervision Hub Banner */
    .kp-live-hub {
        background: linear-gradient(135deg, #ffffff 0%, #f0fdf4 100%);
        border: 1.5px solid #bbf7d0;
        border-radius: 18px;
        padding: 1.25rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 4px 15px rgba(16, 185, 129, 0.06);
    }

    /* Menu Navigation Cards */
    .kp-menu-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid rgba(226, 232, 240, 0.85);
        padding: 0.85rem 0.6rem;
        text-align: center;
        text-decoration: none;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 100%;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
        transition: all 0.2s ease;
    }

    .kp-menu-card:hover,
    .kp-menu-card:active {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
        border-color: rgba(99, 102, 241, 0.4);
    }

    .kp-menu-icon {
        width: 44px;
        height: 44px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        margin-bottom: 0.45rem;
        transition: transform 0.2s ease;
    }

    .kp-menu-card:hover .kp-menu-icon {
        transform: scale(1.1);
    }

    .kp-menu-title {
        font-size: 0.76rem;
        font-weight: 700;
        color: #1e293b;
        line-height: 1.2;
    }

    /* KPI Stat Cards */
    .kp-kpi-card {
        padding: 1.2rem;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .kp-kpi-val {
        font-size: clamp(1.6rem, 2.8vw, 2.1rem);
        font-weight: 800;
        line-height: 1.1;
        letter-spacing: -0.5px;
    }

    .kp-kpi-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 0.5px;
        color: #64748b;
        margin-top: 0.25rem;
    }

    .kp-kpi-icon {
        width: 46px;
        height: 46px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        flex-shrink: 0;
    }

    /* Top Guru Leaderboard */
    .kp-leaderboard-item {
        padding: 0.75rem 0.85rem;
        border-radius: 12px;
        transition: background 0.15s ease;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 0.35rem;
    }

    .kp-leaderboard-item:hover {
        background-color: #f8fafc;
    }

    .kp-rank-badge {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.8rem;
        flex-shrink: 0;
    }

    .rank-1 {
        background: linear-gradient(135deg, #fef08a 0%, #eab308 100%);
        color: #713f12;
        box-shadow: 0 2px 6px rgba(234, 179, 8, 0.4);
    }

    .rank-2 {
        background: linear-gradient(135deg, #e2e8f0 0%, #94a3b8 100%);
        color: #1e293b;
        box-shadow: 0 2px 6px rgba(148, 163, 184, 0.4);
    }

    .rank-3 {
        background: linear-gradient(135deg, #fed7aa 0%, #f97316 100%);
        color: #7c2d12;
        box-shadow: 0 2px 6px rgba(249, 115, 22, 0.4);
    }

    .rank-default {
        background-color: #f1f5f9;
        color: #64748b;
    }

    /* Progress Custom */
    .kp-prog-wrap {
        height: 8px;
        border-radius: 6px;
        background-color: #e2e8f0;
        overflow: hidden;
        display: flex;
    }

    .kp-prog-segment {
        height: 100%;
        transition: width 0.4s ease;
    }

    /* Breakdowns List */
    .kp-breakdown-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.65rem 0;
        border-bottom: 1px dashed #e2e8f0;
        font-size: 0.88rem;
    }

    .kp-breakdown-row:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    /* Pulse dot */
    .kp-pulse-dot {
        display: inline-block;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background-color: #22c55e;
        box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7);
        animation: kpPulse 1.8s infinite;
    }

    @keyframes kpPulse {
        0% {
            transform: scale(0.95);
            box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7);
        }

        70% {
            transform: scale(1);
            box-shadow: 0 0 0 7px rgba(34, 197, 94, 0);
        }

        100% {
            transform: scale(0.95);
            box-shadow: 0 0 0 0 rgba(34, 197, 94, 0);
        }
    }

    /* Desktop Adjustments */
    @media (min-width: 768px) {
        .kp-header-card {
            padding: 2rem 2.25rem;
        }

        .kp-avatar-img {
            width: 86px;
            height: 86px;
        }

        .kp-status-dot {
            width: 16px;
            height: 16px;
        }

        .kp-menu-card {
            padding: 1.1rem 0.8rem;
        }

        .kp-menu-icon {
            width: 50px;
            height: 50px;
            font-size: 1.5rem;
            margin-bottom: 0.6rem;
        }

        .kp-menu-title {
            font-size: 0.82rem;
        }
    }

    /* Print Preview Friendly */
    @media print {
        .kp-no-print {
            display: none !important;
        }

        .kp-card,
        .kp-live-hub {
            border: 1px solid #cbd5e1 !important;
            box-shadow: none !important;
        }

        .kp-header-card {
            background: #0f172a !important;
            color: #fff !important;
            box-shadow: none !important;
        }
    }
</style>

<div class="kp-wrapper py-3 py-md-4">
    <div class="container-fluid px-3 px-md-4 max-w-7xl">

        <!-- ============================================================== -->
        <!-- 1. EXECUTIVE HERO HEADER                                       -->
        <!-- ============================================================== -->
        <div class="kp-header-card">
            <div class="row align-items-center g-3">
                <div class="col-12 col-md-auto text-center text-md-start">
                    <div class="kp-avatar-wrap">
                        <img src="<?= base_url('assets/foto_guru/' . $foto_user) ?>" alt="Foto Profil"
                            class="kp-avatar-img"
                            onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name=<?= urlencode($nama_user) ?>&background=3b82f6&color=fff';">
                        <div class="kp-status-dot"></div>
                    </div>
                </div>
                <div class="col-12 col-md text-center text-md-start">
                    <div
                        class="d-flex align-items-center justify-content-center justify-content-md-start gap-2 flex-wrap mb-1">
                        <span class="badge rounded-pill px-2.5 py-1 text-white"
                            style="background: rgba(255, 255, 255, 0.2); border: 1px solid rgba(255, 255, 255, 0.35); font-size: 0.72rem; letter-spacing: 0.5px;">
                            <i class="bi bi-shield-check me-1"></i> <?= $level_user ?>
                        </span>
                        <!-- Quick Period Filter Pills in Hero Header -->
                        <div class="btn-group btn-group-sm p-0.5 rounded-pill shadow-xs"
                            style="background: rgba(255, 255, 255, 0.15); border: 1px solid rgba(255, 255, 255, 0.3);">
                            <a href="<?= base_url('kepsek?filter=harian') ?>"
                                class="btn btn-xs rounded-pill px-2.5 py-0.5 fw-semibold <?= ($filter_aktif ?? 'mingguan') === 'harian' ? 'btn-light text-primary fw-bold shadow-xs' : 'text-white' ?>"
                                style="font-size: 0.72rem;">
                                Harian
                            </a>
                            <a href="<?= base_url('kepsek?filter=mingguan') ?>"
                                class="btn btn-xs rounded-pill px-2.5 py-0.5 fw-semibold <?= ($filter_aktif ?? 'mingguan') === 'mingguan' ? 'btn-light text-primary fw-bold shadow-xs' : 'text-white' ?>"
                                style="font-size: 0.72rem;">
                                Mingguan
                            </a>
                            <a href="<?= base_url('kepsek?filter=bulanan') ?>"
                                class="btn btn-xs rounded-pill px-2.5 py-0.5 fw-semibold <?= ($filter_aktif ?? 'mingguan') === 'bulanan' ? 'btn-light text-primary fw-bold shadow-xs' : 'text-white' ?>"
                                style="font-size: 0.72rem;">
                                Bulanan
                            </a>
                            <a href="<?= base_url('kepsek?filter=semua') ?>"
                                class="btn btn-xs rounded-pill px-2.5 py-0.5 fw-semibold <?= ($filter_aktif ?? 'mingguan') === 'semua' ? 'btn-light text-primary fw-bold shadow-xs' : 'text-white' ?>"
                                style="font-size: 0.72rem;">
                                Semua
                            </a>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-0 text-white outfit fs-3">
                        <?= $salam ?>, <?= htmlspecialchars($nama_user) ?>
                    </h3>
                    <p class="mb-0 text-white text-opacity-75 small mt-1">
                        Pusat Kendali &amp; Supervisi Terpadu Kepala Sekolah &bull; Periode:
                        <strong><?= $periode_label ?></strong>
                    </p>
                </div>
                <div class="col-12 col-md-auto text-center text-md-end kp-no-print">
                    <div class="d-inline-flex flex-wrap justify-content-center gap-2">
                        <!-- DIRECT SHORTCUT MONITORING PPP IN HEADER -->
                        <a href="<?= base_url('absensi_ppp/monitoring') ?>"
                            class="btn btn-sm rounded-pill px-3 py-1.5 shadow-sm fw-bold d-inline-flex align-items-center gap-1.5 text-dark"
                            style="background-color: #fbbf24; border: 1px solid #f59e0b;">
                            <span class="kp-pulse-dot"></span>
                            <i class="bi bi-sun-fill text-warning-emphasis"></i> Monitoring PPP
                        </a>
                        <a href="<?= base_url('kbm/monitoring') ?>"
                            class="btn btn-sm rounded-pill px-3 py-1.5 shadow-sm fw-bold d-inline-flex align-items-center gap-1.5 text-white"
                            style="background: rgba(255, 255, 255, 0.18); border: 1px solid rgba(255, 255, 255, 0.35);">
                            <i class="bi bi-broadcast"></i> Live KBM
                        </a>
                        <a href="#section-kebersihan"
                            class="btn btn-sm rounded-pill px-3 py-1.5 shadow-sm fw-bold d-inline-flex align-items-center gap-1.5 text-white"
                            style="background: rgba(255, 255, 255, 0.18); border: 1px solid rgba(255, 255, 255, 0.35);">
                            <i class="bi bi-brush-fill text-warning"></i> Kebersihan Kelas
                        </a>
                        <button type="button" class="btn btn-sm rounded-pill px-3 py-1.5 shadow-sm text-white"
                            style="background: rgba(255, 255, 255, 0.18); border: 1px solid rgba(255, 255, 255, 0.35);"
                            onclick="location.reload()" title="Segarkan Data">
                            <i class="bi bi-arrow-clockwise"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- NOTIFIKASI ULANG TAHUN HARI INI (GURU & SISWA)                -->
        <!-- ============================================================== -->
        <?php if ($ada_ultah): ?>
            <div class="card border-0 mb-4 p-3 shadow-sm"
                style="background: linear-gradient(135deg, #fdf2f8 0%, #fff1f2 40%, #fef3c7 100%); border-left: 5px solid #ec4899 !important; border-radius: 18px;">
                <div class="d-flex align-items-center gap-3">
                    <span style="font-size: 2.3rem; line-height: 1;" class="flex-shrink-0">🎂</span>
                    <div class="flex-grow-1 overflow-hidden">
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-2 flex-wrap">
                            <div class="d-flex align-items-center gap-2">
                                <span class="fw-bold" style="color: #9d174d; font-size: 0.95rem;">Ulang Tahun Hari Ini!
                                    🎉</span>
                                <span class="badge rounded-pill px-2.5 py-1"
                                    style="background: #fce7f3; color: #be185d; font-size: 0.72rem; font-weight: 600;">
                                    Keluarga SMAN 4
                                </span>
                            </div>
                            <!-- Action Buttons Desktop & Mobile -->
                            <div class="d-flex align-items-center gap-2">
                                <button type="button"
                                    class="btn btn-sm btn-light border shadow-sm fw-bold rounded-pill px-3 py-1.5 d-inline-flex align-items-center gap-1.5 btn-copy-ultah-action"
                                    onclick="copyUcapanUltah()" title="Salin teks ucapan ke clipboard"
                                    style="color: #be185d; border-color: #fbcfe8; background: #fff; font-size: 0.82rem;">
                                    <i class="bi bi-clipboard-check-fill" style="color: #be185d;"></i>
                                    <span>Salin Ucapan</span>
                                </button>
                                <button type="button"
                                    class="btn btn-sm text-white fw-bold rounded-pill px-3 py-1.5 shadow-sm d-inline-flex align-items-center gap-1.5"
                                    onclick="openModalUcapanUltah()" title="Lihat pratinjau teks & kirim via WhatsApp"
                                    style="background: #25D366; border: none; font-size: 0.82rem;">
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
                            <?php if (!empty($siswa_ultah_hari_ini)): ?>
                                <?php foreach ($siswa_ultah_hari_ini as $su): ?>
                                    <a href="<?= base_url('siswa/detail/' . $su->nim) ?>" class="text-decoration-none">
                                        <span
                                            class="badge bg-white text-dark border border-primary-subtle rounded-pill px-3 py-1.5 fw-bold shadow-sm d-inline-flex align-items-center gap-1.5"
                                            style="font-size: 0.82rem;">
                                            <span>🎓</span>
                                            <span style="color: #1e293b;"><?= htmlspecialchars($su->nama) ?></span>
                                            <span class="badge bg-primary bg-opacity-10 text-primary px-2 py-0.5 rounded-pill"
                                                style="font-size: 0.68rem; font-weight: 600;">
                                                <?= htmlspecialchars($su->rombel_nama ?? 'Siswa') ?>
                                            </span>
                                        </span>
                                    </a>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- ============================================================== -->
        <!-- 2. SHORTCUT KHUSUS: LIVE MONITORING PPP & KBM HARI INI         -->
        <!-- ============================================================== -->
        <div class="row g-3 mb-4">
            <!-- Card Monitoring PPP Realtime -->
            <div class="col-12 col-md-6">
                <div class="kp-live-hub h-100"
                    style="background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 50%, #ffffff 100%); border-color: #fde68a;">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="d-flex align-items-center gap-2">
                            <div class="bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center"
                                style="width: 38px; height: 38px; font-size: 1.2rem;">
                                ☀️
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0 text-dark outfit">Monitoring PPP Hari Ini</h6>
                                <small class="text-muted" style="font-size: 0.72rem;"><?= $status_ppp['hari'] ?>,
                                    <?= date('d M Y') ?> &bull; Pembiasaan Karakter</small>
                            </div>
                        </div>
                        <span class="badge bg-warning bg-opacity-20 text-dark rounded-pill px-2.5 py-1 fw-bold"
                            style="font-size: 0.72rem;">
                            <span class="kp-pulse-dot me-1"></span> Live Status
                        </span>
                    </div>

                    <div class="row g-2 my-2 text-center">
                        <div class="col-4">
                            <div class="bg-white p-2 rounded-3 border border-warning border-opacity-25 shadow-sm">
                                <span class="text-muted extra-small d-block text-uppercase fw-bold"
                                    style="font-size: 0.65rem;">Total Jadwal</span>
                                <span class="fw-bold fs-5 text-dark outfit"><?= $status_ppp['total_kelas'] ?></span>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="bg-white p-2 rounded-3 border border-success border-opacity-25 shadow-sm">
                                <span class="text-success extra-small d-block text-uppercase fw-bold"
                                    style="font-size: 0.65rem;">Sudah Input</span>
                                <span class="fw-bold fs-5 text-success outfit"><?= $status_ppp['sudah_input'] ?></span>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="bg-white p-2 rounded-3 border border-danger border-opacity-25 shadow-sm">
                                <span class="text-danger extra-small d-block text-uppercase fw-bold"
                                    style="font-size: 0.65rem;">Belum Input</span>
                                <span class="fw-bold fs-5 text-danger outfit"><?= $status_ppp['belum_input'] ?></span>
                            </div>
                        </div>
                    </div>

                    <div
                        class="d-flex align-items-center justify-content-between pt-2 border-top border-warning border-opacity-25 mt-2">
                        <div class="extra-small text-muted" style="font-size: 0.74rem;">
                            Capaian Sesi: <strong><?= $status_ppp['persen'] ?>% Selesai</strong>
                        </div>
                        <a href="<?= base_url('absensi_ppp/monitoring') ?>"
                            class="btn btn-sm btn-dark text-warning rounded-pill px-3 py-1 fw-bold"
                            style="font-size: 0.78rem;">
                            Buka Monitoring PPP <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Card Live Monitoring KBM Realtime -->
            <div class="col-12 col-md-6">
                <div class="kp-live-hub h-100"
                    style="background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 50%, #ffffff 100%); border-color: #bfdbfe;">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="d-flex align-items-center gap-2">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                                style="width: 38px; height: 38px; font-size: 1.2rem;">
                                📡
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0 text-dark outfit">Live Monitoring KBM Hari Ini</h6>
                                <small class="text-muted" style="font-size: 0.72rem;"><?= $status_kbm['hari'] ?>,
                                    <?= date('d M Y') ?> &bull; KBM Tatap Muka</small>
                            </div>
                        </div>
                        <span class="badge rounded-pill px-2.5 py-1 fw-bold"
                            style="background-color: #dbeafe; color: #1d4ed8; border: 1px solid #bfdbfe; font-size: 0.72rem;">
                            <i class="bi bi-broadcast me-1"></i> Real-time
                        </span>
                    </div>

                    <div class="row g-2 my-2 text-center">
                        <div class="col-4">
                            <div class="bg-white p-2 rounded-3 border border-primary border-opacity-25 shadow-sm">
                                <span class="text-muted extra-small d-block text-uppercase fw-bold"
                                    style="font-size: 0.65rem;">Jadwal KBM</span>
                                <span class="fw-bold fs-5 text-dark outfit"><?= $status_kbm['total_jadwal'] ?></span>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="bg-white p-2 rounded-3 border border-success border-opacity-25 shadow-sm">
                                <span class="text-success extra-small d-block text-uppercase fw-bold"
                                    style="font-size: 0.65rem;">Terlaksana</span>
                                <span class="fw-bold fs-5 text-success outfit"><?= $status_kbm['terlaksana'] ?></span>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="bg-white p-2 rounded-3 border border-secondary border-opacity-25 shadow-sm">
                                <span class="text-muted extra-small d-block text-uppercase fw-bold"
                                    style="font-size: 0.65rem;">Belum Absen</span>
                                <span class="fw-bold fs-5 text-muted outfit"><?= $status_kbm['belum'] ?></span>
                            </div>
                        </div>
                    </div>

                    <div
                        class="d-flex align-items-center justify-content-between pt-2 border-top border-primary border-opacity-25 mt-2">
                        <div class="extra-small text-muted" style="font-size: 0.74rem;">
                            Keterlaksanaan KBM: <strong><?= $status_kbm['persen'] ?>%</strong>
                        </div>
                        <a href="<?= base_url('kbm/monitoring') ?>"
                            class="btn btn-sm btn-primary rounded-pill px-3 py-1 fw-bold" style="font-size: 0.78rem;">
                            Pantau Kelas Live <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- 3. PUSAT KENDALI & KEBUTUHAN UTAMA KEPALA SEKOLAH             -->
        <!-- ============================================================== -->
        <div class="mb-4">
            <div class="d-flex align-items-center justify-content-between mb-2.5 px-1">
                <div class="d-flex align-items-center gap-2">
                    <div style="width: 4px; height: 18px; background: #4f46e5; border-radius: 4px;"></div>
                    <span class="fw-bold text-dark small text-uppercase letter-spacing-1">Pusat Supervisi &amp;
                        Kebutuhan Kepsek</span>
                </div>
                <span class="text-muted extra-small" style="font-size: 0.75rem;">Akses Langsung Seluruh Modul</span>
            </div>

            <!-- Group 1: Supervisi Pembiasaan, Karakter & Piket -->
            <div class="row g-2 g-sm-3 mb-3">
                <!-- 1. Monitoring PPP -->
                <div class="col-6 col-md-3">
                    <a href="<?= base_url('absensi_ppp/monitoring') ?>" class="kp-menu-card"
                        style="border-left: 4px solid #f59e0b !important;">
                        <div class="kp-menu-icon" style="background: rgba(245, 158, 11, 0.12); color: #d97706;">
                            <i class="bi bi-sun-fill"></i>
                        </div>
                        <span class="kp-menu-title">Monitoring PPP</span>
                        <small class="text-muted extra-small mt-0.5" style="font-size: 0.65rem;">Cek Input Karakter Hari
                            Ini</small>
                    </a>
                </div>

                <!-- 2. Live Monitoring KBM -->
                <div class="col-6 col-md-3">
                    <a href="<?= base_url('kbm/monitoring') ?>" class="kp-menu-card"
                        style="border-left: 4px solid #3b82f6 !important;">
                        <div class="kp-menu-icon" style="background: rgba(59, 130, 246, 0.12); color: #2563eb;">
                            <i class="bi bi-broadcast"></i>
                        </div>
                        <span class="kp-menu-title">Monitoring KBM</span>
                        <small class="text-muted extra-small mt-0.5" style="font-size: 0.65rem;">Pantau Kelas &amp;
                            Guru</small>
                    </a>
                </div>

                <!-- 3. Jurnal Piket Harian -->
                <div class="col-6 col-md-3">
                    <a href="<?= base_url('piket/jurnal') ?>" class="kp-menu-card"
                        style="border-left: 4px solid #8b5cf6 !important;">
                        <div class="kp-menu-icon" style="background: rgba(139, 92, 246, 0.12); color: #7c3aed;">
                            <i class="bi bi-journal-check"></i>
                        </div>
                        <span class="kp-menu-title">Jurnal Piket</span>
                        <small class="text-muted extra-small mt-0.5" style="font-size: 0.65rem;">Absen Guru &amp;
                            Ketertiban</small>
                    </a>
                </div>

                <!-- 4. Monitoring Jumat & Keputrian -->
                <div class="col-6 col-md-3">
                    <a href="<?= base_url('absensi_keputrian/monitoring') ?>" class="kp-menu-card"
                        style="border-left: 4px solid #10b981 !important;">
                        <div class="kp-menu-icon" style="background: rgba(16, 185, 129, 0.12); color: #059669;">
                            <i class="bi bi-moon-stars-fill"></i>
                        </div>
                        <span class="kp-menu-title">Jumat &amp; Keputrian</span>
                        <small class="text-muted extra-small mt-0.5" style="font-size: 0.65rem;">Monitoring Ibadah
                            Jumat</small>
                    </a>
                </div>

                <!-- 5. Monitoring Nilai & Rapor -->
                <div class="col-6 col-md-3">
                    <a href="<?= base_url('raport') ?>" class="kp-menu-card"
                        style="border-left: 4px solid #06b6d4 !important;">
                        <div class="kp-menu-icon" style="background: rgba(6, 182, 212, 0.12); color: #0891b2;">
                            <i class="bi bi-pie-chart-fill"></i>
                        </div>
                        <span class="kp-menu-title">Monitoring Rapor</span>
                        <small class="text-muted extra-small mt-0.5" style="font-size: 0.65rem;">Progres Nilai Wali
                            Kelas</small>
                    </a>
                </div>

                <!-- 6. Evaluasi Kinerja Guru (PKG) -->
                <div class="col-6 col-md-3">
                    <a href="<?= base_url('evaluasi') ?>" class="kp-menu-card"
                        style="border-left: 4px solid #ec4899 !important;">
                        <div class="kp-menu-icon" style="background: rgba(236, 72, 153, 0.12); color: #db2777;">
                            <i class="bi bi-clipboard-data-fill"></i>
                        </div>
                        <span class="kp-menu-title">Evaluasi Guru (PKG)</span>
                        <small class="text-muted extra-small mt-0.5" style="font-size: 0.65rem;">Rekap Penilaian
                            Kinerja</small>
                    </a>
                </div>

                <!-- 7. Kebersihan Kelas -->
                <div class="col-6 col-md-3">
                    <a href="#section-kebersihan" class="kp-menu-card"
                        style="border-left: 4px solid #10b981 !important;">
                        <div class="kp-menu-icon" style="background: rgba(16, 185, 129, 0.12); color: #059669;">
                            <i class="bi bi-brush-fill"></i>
                        </div>
                        <span class="kp-menu-title">Kebersihan Kelas</span>
                        <small class="text-muted extra-small mt-0.5" style="font-size: 0.65rem;">Poin &amp; Peringkat
                            Rombel</small>
                    </a>
                </div>

                <!-- 8. Projek P5 / Kokurikuler -->
                <div class="col-6 col-md-3">
                    <a href="<?= base_url('kokurikuler') ?>" class="kp-menu-card"
                        style="border-left: 4px solid #14b8a6 !important;">
                        <div class="kp-menu-icon" style="background: rgba(20, 184, 166, 0.12); color: #0d9488;">
                            <i class="bi bi-stars"></i>
                        </div>
                        <span class="kp-menu-title">Projek P5</span>
                        <small class="text-muted extra-small mt-0.5" style="font-size: 0.65rem;">Kokurikuler
                            Pancasila</small>
                    </a>
                </div>
            </div>

            <!-- Group 2: Data Pokok, Disiplin & Administrasi -->
            <div class="row g-2 g-sm-3">
                <div class="col-6 col-md-3">
                    <a href="<?= base_url('siswa') ?>" class="kp-menu-card">
                        <div class="kp-menu-icon" style="background: rgba(59, 130, 246, 0.1); color: #2563eb;">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <span class="kp-menu-title">Data Siswa</span>
                        <small class="text-muted extra-small mt-0.5" style="font-size: 0.65rem;">Induk &amp; Profil
                            Siswa</small>
                    </a>
                </div>

                <div class="col-6 col-md-3">
                    <a href="<?= base_url('guru') ?>" class="kp-menu-card">
                        <div class="kp-menu-icon" style="background: rgba(16, 185, 129, 0.1); color: #059669;">
                            <i class="bi bi-person-badge-fill"></i>
                        </div>
                        <span class="kp-menu-title">Data Guru</span>
                        <small class="text-muted extra-small mt-0.5" style="font-size: 0.65rem;">GTK &amp; Tenaga
                            Pendidik</small>
                    </a>
                </div>

                <div class="col-6 col-md-3">
                    <a href="<?= base_url('pelanggaran') ?>" class="kp-menu-card">
                        <div class="kp-menu-icon" style="background: rgba(239, 68, 68, 0.1); color: #dc2626;">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                        </div>
                        <span class="kp-menu-title">Pelanggaran Siswa</span>
                        <small class="text-muted extra-small mt-0.5" style="font-size: 0.65rem;">Catatan Disiplin
                            Individu</small>
                    </a>
                </div>

                <div class="col-6 col-md-3">
                    <a href="<?= base_url('reward') ?>" class="kp-menu-card">
                        <div class="kp-menu-icon" style="background: rgba(245, 158, 11, 0.1); color: #d97706;">
                            <i class="bi bi-trophy-fill"></i>
                        </div>
                        <span class="kp-menu-title">Prestasi Siswa</span>
                        <small class="text-muted extra-small mt-0.5" style="font-size: 0.65rem;">Reward &amp;
                            Prestasi</small>
                    </a>
                </div>

                <div class="col-6 col-md-3">
                    <a href="<?= base_url('sarpras/Module') ?>" class="kp-menu-card">
                        <div class="kp-menu-icon" style="background: rgba(14, 165, 233, 0.1); color: #0284c7;">
                            <i class="bi bi-building"></i>
                        </div>
                        <span class="kp-menu-title">Sarpras &amp; Ruangan</span>
                        <small class="text-muted extra-small mt-0.5" style="font-size: 0.65rem;">Fasilitas &amp; Kondisi
                            Fisik</small>
                    </a>
                </div>

                <div class="col-6 col-md-3">
                    <a href="<?= base_url('laporan/penggunaan_aplikasi') ?>" class="kp-menu-card">
                        <div class="kp-menu-icon" style="background: rgba(99, 102, 241, 0.1); color: #4f46e5;">
                            <i class="bi bi-laptop-fill"></i>
                        </div>
                        <span class="kp-menu-title">Laporan Aplikasi</span>
                        <small class="text-muted extra-small mt-0.5" style="font-size: 0.65rem;">Aktivitas Input
                            Pengajar</small>
                    </a>
                </div>

                <div class="col-6 col-md-3">
                    <a href="<?= base_url('surat/daftar_pengajuan') ?>" class="kp-menu-card">
                        <div class="kp-menu-icon" style="background: rgba(100, 116, 139, 0.1); color: #475569;">
                            <i class="bi bi-envelope-paper-fill"></i>
                        </div>
                        <span class="kp-menu-title">Persuratan</span>
                        <small class="text-muted extra-small mt-0.5" style="font-size: 0.65rem;">Pengajuan &amp;
                            Arsip</small>
                    </a>
                </div>

                <div class="col-6 col-md-3">
                    <a href="<?= base_url('uks') ?>" class="kp-menu-card">
                        <div class="kp-menu-icon" style="background: rgba(239, 68, 68, 0.1); color: #e11d48;">
                            <i class="bi bi-heart-pulse-fill"></i>
                        </div>
                        <span class="kp-menu-title">Layanan UKS</span>
                        <small class="text-muted extra-small mt-0.5" style="font-size: 0.65rem;">Kesehatan Siswa</small>
                    </a>
                </div>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- 4. RINGKASAN METRIK UTAMA (4 EXECUTIVE KPI HERO CARDS)         -->
        <!-- ============================================================== -->
        <div class="mb-4">
            <div class="d-flex align-items-center justify-content-between mb-2.5 px-1">
                <div class="d-flex align-items-center gap-2">
                    <div style="width: 4px; height: 18px; background: #0ea5e9; border-radius: 4px;"></div>
                    <span class="fw-bold text-dark small text-uppercase letter-spacing-1">Indikator Kinerja 7
                        Hari</span>
                </div>
                <span class="badge bg-light text-muted border rounded-pill px-2.5 py-1" style="font-size: 0.72rem;">Live
                    Summary</span>
            </div>

            <div class="row g-2 g-md-3">
                <!-- KPI 1: Pelanggaran Siswa -->
                <div class="col-6 col-lg-3">
                    <div class="kp-card kp-kpi-card" style="border-top: 4px solid #ef4444;">
                        <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                            <div>
                                <span class="kp-kpi-label">Pelanggaran</span>
                                <div class="kp-kpi-val text-danger outfit mt-1"><?= number_format($total_pelanggaran) ?>
                                </div>
                            </div>
                            <div class="kp-kpi-icon" style="background: #fef2f2; color: #ef4444;">
                                <i class="bi bi-exclamation-octagon-fill"></i>
                            </div>
                        </div>
                        <div
                            class="d-flex align-items-center justify-content-between pt-2 border-top border-light mt-1 flex-wrap gap-1">
                            <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-0.5"
                                style="font-size: 0.72rem; font-weight: 600;">
                                <?= number_format($total_poin_pelanggaran) ?> Poin Total
                            </span>
                            <a href="<?= base_url('pelanggaran') ?>"
                                class="text-decoration-none extra-small text-danger fw-bold"
                                style="font-size: 0.72rem;">
                                Detail <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- KPI 2: Reward & Prestasi -->
                <div class="col-6 col-lg-3">
                    <div class="kp-card kp-kpi-card" style="border-top: 4px solid #10b981;">
                        <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                            <div>
                                <span class="kp-kpi-label">Reward Prestasi</span>
                                <div class="kp-kpi-val text-success outfit mt-1"><?= number_format($total_reward) ?>
                                </div>
                            </div>
                            <div class="kp-kpi-icon" style="background: #f0fdf4; color: #10b981;">
                                <i class="bi bi-trophy-fill"></i>
                            </div>
                        </div>
                        <div
                            class="d-flex align-items-center justify-content-between pt-2 border-top border-light mt-1 flex-wrap gap-1">
                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-0.5"
                                style="font-size: 0.72rem; font-weight: 600;">
                                +<?= number_format($total_poin_reward) ?> Poin Prestasi
                            </span>
                            <a href="<?= base_url('reward') ?>"
                                class="text-decoration-none extra-small text-success fw-bold"
                                style="font-size: 0.72rem;">
                                Detail <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- KPI 3: Keaktifan Guru di Aplikasi -->
                <div class="col-6 col-lg-3">
                    <div class="kp-card kp-kpi-card" style="border-top: 4px solid #3b82f6;">
                        <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                            <div>
                                <span class="kp-kpi-label">Guru Aktif Input</span>
                                <div class="kp-kpi-val text-primary outfit mt-1">
                                    <?= $guru_sudah_app ?> <span class="fs-6 text-muted fw-normal">/
                                        <?= $total_guru ?></span>
                                </div>
                            </div>
                            <div class="kp-kpi-icon" style="background: #eff6ff; color: #3b82f6;">
                                <i class="bi bi-laptop-fill"></i>
                            </div>
                        </div>
                        <div class="pt-2 border-top border-light mt-1">
                            <div class="d-flex justify-content-between extra-small text-muted mb-1"
                                style="font-size: 0.72rem;">
                                <span>Partisipasi Aplikasi</span>
                                <strong class="text-primary"><?= $pct_app ?>%</strong>
                            </div>
                            <div class="progress" style="height: 5px; border-radius: 4px;">
                                <div class="progress-bar bg-primary" role="progressbar"
                                    style="width: <?= $pct_app ?>%;"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KPI 4: Tingkat Kehadiran Siswa -->
                <div class="col-6 col-lg-3">
                    <div class="kp-card kp-kpi-card" style="border-top: 4px solid #06b6d4;">
                        <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                            <div>
                                <span class="kp-kpi-label">Kehadiran Siswa</span>
                                <div class="kp-kpi-val text-info outfit mt-1"><?= $pct_hadir_siswa ?>%</div>
                            </div>
                            <div class="kp-kpi-icon" style="background: #ecfeff; color: #0891b2;">
                                <i class="bi bi-person-check-fill"></i>
                            </div>
                        </div>
                        <div
                            class="d-flex align-items-center justify-content-between pt-2 border-top border-light mt-1 flex-wrap gap-1">
                            <span class="badge bg-info bg-opacity-10 text-info rounded-pill px-2 py-0.5"
                                style="font-size: 0.72rem; font-weight: 600;">
                                <?= number_format($siswa_hadir) ?> Masuk
                            </span>
                            <span class="text-muted extra-small" style="font-size: 0.72rem;">
                                <?= $total_siswa_absen ?> Absen
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- 5. ANALISIS MENDALAM & LEADERBOARD (3 COLUMNS / STACKED)       -->
        <!-- ============================================================== -->
        <div class="row g-3">
            <!-- Kolom 1: Ketidakhadiran Siswa -->
            <div class="col-12 col-lg-4">
                <div class="kp-card h-100 p-3 p-md-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <div class="kp-menu-icon mb-0"
                                style="width: 36px; height: 36px; background: rgba(56, 189, 248, 0.15); color: #0284c7; font-size: 1.1rem; border-radius: 10px;">
                                <i class="bi bi-people-fill"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0 text-dark outfit">Ketidakhadiran Siswa</h6>
                                <small class="text-muted" style="font-size: 0.72rem;">Akumulasi 7 Hari Terakhir</small>
                            </div>
                        </div>
                        <span class="badge bg-light text-dark rounded-pill border px-2.5 py-1"
                            style="font-size: 0.72rem;">
                            Total: <?= number_format($total_siswa_absen) ?>
                        </span>
                    </div>

                    <!-- Visual Segmented Bar -->
                    <div class="kp-prog-wrap mb-3" title="Visualisasi Rasio Ketidakhadiran">
                        <?php
                        $pct_sakit = $total_siswa_absen > 0 ? ($siswa_sakit / $total_siswa_absen) * 100 : 0;
                        $pct_izin = $total_siswa_absen > 0 ? ($siswa_izin / $total_siswa_absen) * 100 : 0;
                        $pct_alpa = $total_siswa_absen > 0 ? ($siswa_alpa / $total_siswa_absen) * 100 : 0;
                        ?>
                        <div class="kp-prog-segment bg-warning" style="width: <?= $pct_sakit ?>%;"
                            title="Sakit: <?= $siswa_sakit ?>"></div>
                        <div class="kp-prog-segment bg-info" style="width: <?= $pct_izin ?>%;"
                            title="Izin: <?= $siswa_izin ?>"></div>
                        <div class="kp-prog-segment bg-danger" style="width: <?= $pct_alpa ?>%;"
                            title="Alpa: <?= $siswa_alpa ?>"></div>
                    </div>

                    <div class="kp-breakdown-row">
                        <div class="d-flex align-items-center gap-2">
                            <span class="rounded-circle"
                                style="width: 10px; height: 10px; background-color: #f59e0b;"></span>
                            <span class="fw-semibold text-secondary">Sakit (S)</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span
                                class="badge bg-warning bg-opacity-15 text-warning-emphasis rounded-pill px-3 py-1 fw-bold">
                                <?= number_format($siswa_sakit) ?>
                            </span>
                        </div>
                    </div>

                    <div class="kp-breakdown-row">
                        <div class="d-flex align-items-center gap-2">
                            <span class="rounded-circle"
                                style="width: 10px; height: 10px; background-color: #06b6d4;"></span>
                            <span class="fw-semibold text-secondary">Izin (I)</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-info bg-opacity-15 text-info-emphasis rounded-pill px-3 py-1 fw-bold">
                                <?= number_format($siswa_izin) ?>
                            </span>
                        </div>
                    </div>

                    <div class="kp-breakdown-row">
                        <div class="d-flex align-items-center gap-2">
                            <span class="rounded-circle"
                                style="width: 10px; height: 10px; background-color: #ef4444;"></span>
                            <span class="fw-semibold text-secondary">Tanpa Keterangan / Alpa (A)</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-danger bg-opacity-15 text-danger rounded-pill px-3 py-1 fw-bold">
                                <?= number_format($siswa_alpa) ?>
                            </span>
                        </div>
                    </div>

                    <div class="mt-3 pt-3 border-top bg-light p-2.5 rounded-3 text-center">
                        <span class="text-muted small">Tingkat Disiplin Kehadiran Kelas:</span>
                        <div class="fs-5 fw-bold text-success outfit mt-0.5">
                            <i class="bi bi-shield-check me-1"></i> <?= $pct_hadir_siswa ?>% Hadir Tepat Waktu
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom 2: Ketidakhadiran Guru & Dinas Luar -->
            <div class="col-12 col-lg-4">
                <div class="kp-card h-100 p-3 p-md-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <div class="kp-menu-icon mb-0"
                                style="width: 36px; height: 36px; background: rgba(239, 68, 68, 0.12); color: #dc2626; font-size: 1.1rem; border-radius: 10px;">
                                <i class="bi bi-person-x-fill"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0 text-dark outfit">Ketidakhadiran Guru</h6>
                                <small class="text-muted" style="font-size: 0.72rem;">Catatan Piket 7 Hari</small>
                            </div>
                        </div>
                        <span class="badge bg-light text-dark rounded-pill border px-2.5 py-1"
                            style="font-size: 0.72rem;">
                            Total: <?= number_format($total_guru_absen) ?>
                        </span>
                    </div>

                    <!-- Visual Segmented Bar -->
                    <div class="kp-prog-wrap mb-3" title="Visualisasi Ketidakhadiran Guru">
                        <?php
                        $pct_g_sakit = $total_guru_absen > 0 ? ($guru_sakit_izin / $total_guru_absen) * 100 : 0;
                        $pct_g_dinas = $total_guru_absen > 0 ? ($guru_dinas / $total_guru_absen) * 100 : 0;
                        $pct_g_alpha = $total_guru_absen > 0 ? ($guru_alpha / $total_guru_absen) * 100 : 0;
                        ?>
                        <div class="kp-prog-segment bg-warning" style="width: <?= $pct_g_sakit ?>%;"
                            title="Sakit/Izin: <?= $guru_sakit_izin ?>"></div>
                        <div class="kp-prog-segment bg-primary" style="width: <?= $pct_g_dinas ?>%;"
                            title="Dinas Luar: <?= $guru_dinas ?>"></div>
                        <div class="kp-prog-segment bg-danger" style="width: <?= $pct_g_alpha ?>%;"
                            title="Alpha: <?= $guru_alpha ?>"></div>
                    </div>

                    <div class="kp-breakdown-row">
                        <div class="d-flex align-items-center gap-2">
                            <span class="rounded-circle"
                                style="width: 10px; height: 10px; background-color: #f59e0b;"></span>
                            <span class="fw-semibold text-secondary">Sakit &amp; Izin Resmi</span>
                        </div>
                        <span
                            class="badge bg-warning bg-opacity-15 text-warning-emphasis rounded-pill px-3 py-1 fw-bold">
                            <?= number_format($guru_sakit_izin) ?>
                        </span>
                    </div>

                    <div class="kp-breakdown-row">
                        <div class="d-flex align-items-center gap-2">
                            <span class="rounded-circle"
                                style="width: 10px; height: 10px; background-color: #3b82f6;"></span>
                            <span class="fw-semibold text-secondary">Tugas Dinas Luar (DL)</span>
                        </div>
                        <span class="badge bg-primary bg-opacity-15 text-primary rounded-pill px-3 py-1 fw-bold">
                            <?= number_format($guru_dinas) ?>
                        </span>
                    </div>

                    <div class="kp-breakdown-row">
                        <div class="d-flex align-items-center gap-2">
                            <span class="rounded-circle"
                                style="width: 10px; height: 10px; background-color: #ef4444;"></span>
                            <span class="fw-semibold text-secondary">Tanpa Keterangan (Alpha)</span>
                        </div>
                        <span class="badge bg-danger bg-opacity-15 text-danger rounded-pill px-3 py-1 fw-bold">
                            <?= number_format($guru_alpha) ?>
                        </span>
                    </div>

                    <div class="mt-3 pt-3 border-top bg-light p-2.5 rounded-3 text-center">
                        <span class="text-muted small">Status Pelaksanaan KBM Guru:</span>
                        <div class="fs-5 fw-bold text-primary outfit mt-0.5">
                            <?php if ($total_guru_absen == 0): ?>
                                <i class="bi bi-check-all text-success me-1"></i> 100% Guru Hadir Penuh
                            <?php else: ?>
                                <i class="bi bi-info-circle me-1"></i> <?= $total_guru_absen ?> Izin Terkelola Piket
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom 3: Top Guru Input PPP (Profil Pelajar Pancasila) -->
            <div class="col-12 col-lg-4">
                <div class="kp-card h-100 p-3 p-md-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="d-flex align-items-center gap-2">
                                <div class="kp-menu-icon mb-0"
                                    style="width: 36px; height: 36px; background: rgba(16, 185, 129, 0.12); color: #059669; font-size: 1.1rem; border-radius: 10px;">
                                    <i class="bi bi-award-fill"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-0 text-dark outfit">Top Guru Input PPP</h6>
                                    <small class="text-muted" style="font-size: 0.72rem;">Profil Pelajar
                                        Pancasila</small>
                                </div>
                            </div>
                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2.5 py-1 fw-bold"
                                style="font-size: 0.72rem;">
                                Leaderboard
                            </span>
                        </div>

                        <?php if (empty($absensi_ppp)): ?>
                            <div class="text-center py-4 px-2">
                                <div class="text-muted opacity-50 mb-2" style="font-size: 2.5rem;">
                                    <i class="bi bi-clipboard2-x"></i>
                                </div>
                                <h6 class="fw-bold text-dark mb-1">Belum Ada Sesi PPP</h6>
                                <p class="text-muted extra-small mb-0">Belum ada catatan absensi karakter PPP yang diinput
                                    guru dalam 7 hari terakhir.</p>
                            </div>
                        <?php else: ?>
                            <div class="kp-leaderboard-list">
                                <?php
                                $rank = 0;
                                foreach ($absensi_ppp as $ppp):
                                    $rank++;
                                    $rank_class = ($rank == 1) ? 'rank-1' : (($rank == 2) ? 'rank-2' : (($rank == 3) ? 'rank-3' : 'rank-default'));
                                    $medal = ($rank == 1) ? '🥇' : (($rank == 2) ? '🥈' : (($rank == 3) ? '🥉' : '#' . $rank));
                                    ?>
                                    <div class="kp-leaderboard-item">
                                        <div class="d-flex align-items-center gap-2.5 overflow-hidden">
                                            <div class="kp-rank-badge <?= $rank_class ?>">
                                                <?= $medal ?>
                                            </div>
                                            <div class="overflow-hidden">
                                                <div class="fw-bold text-dark text-truncate small" style="max-width: 170px;"
                                                    title="<?= htmlspecialchars($ppp->guru_namalengkap ?? '') ?>">
                                                    <?= htmlspecialchars($ppp->guru_namalengkap ?: 'Guru') ?>
                                                </div>
                                                <span class="text-muted extra-small d-block" style="font-size: 0.68rem;">Guru
                                                    Pengampu</span>
                                            </div>
                                        </div>
                                        <span
                                            class="badge bg-primary bg-opacity-10 text-primary fw-bold rounded-pill px-2.5 py-1"
                                            style="font-size: 0.75rem;">
                                            <?= $ppp->total_sesi ?> Sesi
                                        </span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Direct link to full Monitoring PPP -->
                    <div class="pt-3 border-top mt-3">
                        <a href="<?= base_url('absensi_ppp/monitoring') ?>"
                            class="btn btn-sm btn-outline-primary rounded-pill w-100 fw-bold d-flex align-items-center justify-content-center gap-1.5"
                            style="font-size: 0.78rem;">
                            <i class="bi bi-sun-fill text-warning"></i> Lihat Monitoring Seluruh Kelas <i
                                class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- 6. LAPORAN & MONITORING KEBERSIHAN KELAS TERPADU               -->
        <!-- ============================================================== -->
        <div id="section-kebersihan" class="mt-4 mb-3">
            <div class="kp-card p-3 p-md-4" style="border-top: 4px solid #10b981;">
                <!-- Section Header -->
                <div
                    class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4 pb-3 border-bottom">
                    <div class="d-flex align-items-center gap-3">
                        <div class="kp-menu-icon mb-0"
                            style="width: 46px; height: 46px; background: rgba(16, 185, 129, 0.15); color: #059669; font-size: 1.35rem; border-radius: 12px;">
                            <i class="bi bi-brush-fill"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <h5 class="fw-bold mb-0 text-dark outfit">Laporan Kebersihan &amp; Pengaduan Fasilitas
                                </h5>
                                <span class="badge rounded-pill px-2.5 py-1"
                                    style="background: rgba(16, 185, 129, 0.15); color: #047857; font-size: 0.72rem; font-weight: 600;">
                                    <i class="bi bi-check-circle-fill me-1"></i> QR Publik &amp; Supervisi Lingkungan
                                </span>
                            </div>
                            <small class="text-muted" style="font-size: 0.75rem;">
                                Rekapitulasi pengaduan kebersihan masuk via QR, evaluasi fasilitas, serta juara
                                kebersihan rombel
                            </small>
                        </div>
                    </div>
                    <!-- Action Buttons -->
                    <div class="d-flex align-items-center gap-2 flex-wrap kp-no-print">
                        <a href="<?= base_url('lapor') ?>" target="_blank"
                            class="btn btn-sm btn-outline-success rounded-pill px-3 py-1.5 fw-bold d-inline-flex align-items-center gap-1.5"
                            style="font-size: 0.8rem;">
                            <i class="bi bi-megaphone-fill"></i>
                            <span>Buka Form Lapor (QR)</span>
                        </a>
                        <a href="<?= base_url('lapor/poster_qr') ?>" target="_blank"
                            class="btn btn-sm btn-outline-dark rounded-pill px-3 py-1.5 fw-bold d-inline-flex align-items-center gap-1.5"
                            style="font-size: 0.8rem;">
                            <i class="bi bi-qr-code-scan"></i>
                            <span>Cetak Poster QR</span>
                        </a>
                        <a href="<?= base_url('pelanggaran_kelas/input') ?>"
                            class="btn btn-sm btn-success rounded-pill px-3 py-1.5 fw-bold shadow-sm d-inline-flex align-items-center gap-1.5"
                            style="font-size: 0.8rem; background-color: #059669; border-color: #059669;">
                            <i class="bi bi-plus-circle-fill"></i>
                            <span>Input Penilaian Kelas</span>
                        </a>
                        <a href="<?= base_url('pelanggaran_kelas') ?>"
                            class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-1.5 fw-bold d-inline-flex align-items-center gap-1.5"
                            style="font-size: 0.8rem;">
                            <span>Log Kelas</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <!-- Toolbar Filter Periode Laporan Kebersihan -->
                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 p-2.5 px-3 mb-4 rounded-3"
                    style="background: #f0fdf4; border: 1px solid #bbf7d0;">
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <span
                            class="d-inline-flex align-items-center justify-content-center rounded-circle text-success bg-white shadow-xs"
                            style="width: 28px; height: 28px; border: 1px solid #86efac;">
                            <i class="bi bi-funnel-fill fs-6"></i>
                        </span>
                        <span class="small fw-bold text-dark">Filter Periode Kebersihan:</span>
                        <span class="badge rounded-pill px-2.5 py-1 fw-bold"
                            style="background: #dcfce7; color: #15803d; font-size: 0.75rem;">
                            <i class="bi bi-calendar3 me-1"></i>
                            <?= htmlspecialchars($periode_label ?? '7 Hari Terakhir') ?>
                        </span>
                    </div>
                    <div class="btn-group btn-group-sm rounded-pill p-0.5 bg-white shadow-sm border" role="group">
                        <a href="<?= base_url('kepsek?filter=harian#section-kebersihan') ?>"
                            class="btn rounded-pill px-3 py-1 fw-bold <?= ($filter_aktif ?? 'mingguan') === 'harian' ? 'btn-success text-white shadow-xs' : 'btn-light text-secondary' ?>"
                            style="font-size: 0.78rem;">
                            <i class="bi bi-calendar-event me-1"></i> Harian
                        </a>
                        <a href="<?= base_url('kepsek?filter=mingguan#section-kebersihan') ?>"
                            class="btn rounded-pill px-3 py-1 fw-bold <?= ($filter_aktif ?? 'mingguan') === 'mingguan' ? 'btn-success text-white shadow-xs' : 'btn-light text-secondary' ?>"
                            style="font-size: 0.78rem;">
                            <i class="bi bi-calendar-week me-1"></i> Mingguan
                        </a>
                        <a href="<?= base_url('kepsek?filter=bulanan#section-kebersihan') ?>"
                            class="btn rounded-pill px-3 py-1 fw-bold <?= ($filter_aktif ?? 'mingguan') === 'bulanan' ? 'btn-success text-white shadow-xs' : 'btn-light text-secondary' ?>"
                            style="font-size: 0.78rem;">
                            <i class="bi bi-calendar-month me-1"></i> Bulanan
                        </a>
                        <a href="<?= base_url('kepsek?filter=semua#section-kebersihan') ?>"
                            class="btn rounded-pill px-3 py-1 fw-bold <?= ($filter_aktif ?? 'mingguan') === 'semua' ? 'btn-success text-white shadow-xs' : 'btn-light text-secondary' ?>"
                            style="font-size: 0.78rem;">
                            <i class="bi bi-collection me-1"></i> Semua
                        </a>
                    </div>
                </div>

                <!-- KPI Mini Strip -->
                <div class="row g-2 g-md-3 mb-4 text-center">
                    <div class="col-6 col-md-3">
                        <div class="p-3 rounded-3 border h-100"
                            style="background: #fffbeb; border-color: #fde68a !important;">
                            <span class="text-warning-emphasis extra-small d-block text-uppercase fw-bold mb-1"
                                style="font-size: 0.68rem;">Pengaduan QR Masuk</span>
                            <span
                                class="fs-4 fw-bold text-dark outfit"><?= number_format($kebersihan_data['total_lapor_publik'] ?? count($kebersihan_data['lapor_publik'] ?? [])) ?></span>
                            <small class="text-warning-emphasis d-block extra-small mt-0.5 fw-semibold">
                                <i class="bi bi-bell-fill me-0.5"></i>
                                <?= number_format($kebersihan_data['total_lapor_menunggu'] ?? 0) ?> Perlu Tindakan
                            </small>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 rounded-3 bg-light border border-secondary border-opacity-10 h-100">
                            <span class="text-muted extra-small d-block text-uppercase fw-bold mb-1"
                                style="font-size: 0.68rem;">Penilaian Kelas Rombel</span>
                            <span
                                class="fs-4 fw-bold text-dark outfit"><?= number_format($kebersihan_data['total_catatan']) ?></span>
                            <small class="text-muted d-block extra-small mt-0.5">Catatan Evaluasi Lingkungan</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 rounded-3 border h-100"
                            style="background: #f0fdf4; border-color: #bbf7d0 !important;">
                            <span class="text-success extra-small d-block text-uppercase fw-bold mb-1"
                                style="font-size: 0.68rem;">Apresiasi / Bersih</span>
                            <span
                                class="fs-4 fw-bold text-success outfit">+<?= number_format($kebersihan_data['poin_reward']) ?></span>
                            <small
                                class="text-success d-block extra-small mt-0.5"><?= number_format($kebersihan_data['total_bersih_reward']) ?>
                                Rombel Diapresiasi</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-3 rounded-3 border h-100"
                            style="background: #f8fafc; border-color: #e2e8f0 !important;">
                            <span class="text-secondary extra-small d-block text-uppercase fw-bold mb-1"
                                style="font-size: 0.68rem;">Juara Kebersihan</span>
                            <span class="fs-5 fw-bold text-dark outfit text-truncate d-block"
                                title="<?= htmlspecialchars($kebersihan_data['kelas_terbersih'][0]['rombel_nama'] ?? 'Belum ada data') ?>">
                                <?= !empty($kebersihan_data['kelas_terbersih']) ? htmlspecialchars($kebersihan_data['kelas_terbersih'][0]['rombel_nama']) : '-' ?>
                            </span>
                            <small class="text-success d-block extra-small mt-0.5 fw-semibold">
                                <?= !empty($kebersihan_data['kelas_terbersih']) ? 'Poin: +' . $kebersihan_data['kelas_terbersih'][0]['net_poin'] : 'Menunggu Penilaian' ?>
                            </small>
                        </div>
                    </div>
                </div>

                <!-- Dedicated Card: Laporan Pengaduan Masuk (QR Code & Warga) -->
                <div class="border rounded-3 p-3 mb-4 bg-white shadow-sm"
                    style="border-left: 4px solid #059669 !important;">
                    <div
                        class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 mb-3 pb-2 border-bottom">
                        <div class="d-flex align-items-center gap-2">
                            <span class="fs-5">📸</span>
                            <div>
                                <h6 class="fw-bold mb-0 text-dark outfit">Laporan Pengaduan Masuk (Scan QR &amp; Warga
                                    Sekolah)</h6>
                                <small class="text-muted" style="font-size: 0.72rem;">Laporan area kotor, sampah, atau
                                    toilet dari siswa, guru, &amp; tamu melalui QR code poster</small>
                            </div>
                        </div>
                        <!-- Filter Tabs / Pills -->
                        <div class="d-flex align-items-center gap-1.5 flex-wrap">
                            <button type="button"
                                class="btn btn-xs rounded-pill px-2.5 py-1 fw-bold btn-dark btn-filter-kebersihan active"
                                onclick="filterLaporanKebersihan('all', this)" style="font-size: 0.72rem;">
                                Semua (<?= count($kebersihan_data['lapor_publik'] ?? []) ?>)
                            </button>
                            <button type="button"
                                class="btn btn-xs rounded-pill px-2.5 py-1 fw-bold btn-light border btn-filter-kebersihan"
                                onclick="filterLaporanKebersihan('menunggu', this)" style="font-size: 0.72rem;">
                                <i class="bi bi-clock-history text-warning me-1"></i> Menunggu
                                (<?= $kebersihan_data['total_lapor_menunggu'] ?? 0 ?>)
                            </button>
                            <button type="button"
                                class="btn btn-xs rounded-pill px-2.5 py-1 fw-bold btn-light border btn-filter-kebersihan"
                                onclick="filterLaporanKebersihan('proses', this)" style="font-size: 0.72rem;">
                                <i class="bi bi-gear-wide-connected text-primary me-1"></i> Diproses
                                (<?= $kebersihan_data['total_lapor_proses'] ?? 0 ?>)
                            </button>
                            <button type="button"
                                class="btn btn-xs rounded-pill px-2.5 py-1 fw-bold btn-light border btn-filter-kebersihan"
                                onclick="filterLaporanKebersihan('selesai', this)" style="font-size: 0.72rem;">
                                <i class="bi bi-check2-circle text-success me-1"></i> Selesai
                                (<?= $kebersihan_data['total_lapor_selesai'] ?? 0 ?>)
                            </button>
                        </div>
                    </div>

                    <?php if (empty($kebersihan_data['lapor_publik'])): ?>
                        <div class="text-center py-4 text-muted">
                            <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2"
                                style="width: 52px; height: 52px;">
                                <i class="bi bi-qr-code text-success fs-3"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-1 small">Belum Ada Pengaduan Masuk pada Periode Ini</h6>
                            <p class="text-muted extra-small mb-3"
                                style="max-width: 440px; margin: 0 auto; font-size: 0.75rem;">
                                Tidak ada laporan kebersihan pada periode
                                <strong><?= htmlspecialchars($periode_label ?? 'Pilihan') ?></strong>. Silakan ubah filter
                                periode atau klik tombol di bawah untuk melihat seluruh arsip laporan.
                            </p>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="<?= base_url('kepsek?filter=semua#section-kebersihan') ?>"
                                    class="btn btn-sm btn-outline-success rounded-pill px-3 py-1 fw-bold"
                                    style="font-size: 0.78rem;">
                                    <i class="bi bi-collection me-1"></i> Tampilkan Semua Riwayat
                                    (<?= $kebersihan_data['total_lapor_semua'] ?? '7' ?>)
                                </a>
                                <a href="<?= base_url('lapor') ?>" target="_blank"
                                    class="btn btn-sm btn-success rounded-pill px-3 py-1 fw-bold"
                                    style="font-size: 0.78rem;">
                                    <i class="bi bi-plus-lg me-1"></i> Input Laporan Baru
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="d-flex flex-column gap-2.5" id="containerLaporPublik">
                            <?php foreach ($kebersihan_data['lapor_publik'] as $lp):
                                $foto_name = trim($lp->foto ?? '');
                                $has_foto = !empty($foto_name);
                                $local_foto_path = FCPATH . 'assets/uploads/kebersihan/' . $foto_name;
                                if ($has_foto) {
                                    if (file_exists($local_foto_path)) {
                                        $foto_url = base_url('assets/uploads/kebersihan/' . $foto_name);
                                    } else {
                                        $foto_url = 'https://siaga.sman4-tsm.sch.id/assets/uploads/kebersihan/' . $foto_name;
                                    }
                                } else {
                                    $foto_url = '';
                                }
                                $pelapor_display = !empty($lp->petugas_nama) ? htmlspecialchars($lp->petugas_nama) : 'Anonim (Warga Sekolah)';
                                $area_title = htmlspecialchars($lp->area_nama ?? 'Area Sekolah');
                                $status_val = !empty($lp->status) ? $lp->status : 'menunggu';
                                ?>
                                <div class="p-3 rounded-3 border item-lapor-publik transition-all" id="lapor-row-<?= $lp->id ?>"
                                    data-status="<?= $status_val ?>" style="background: #fafafa;">
                                    <div
                                        class="d-flex flex-column flex-md-row align-items-md-start justify-content-between gap-3">
                                        <!-- Photo Thumbnail + Details -->
                                        <div class="d-flex align-items-start gap-3">
                                            <!-- Foto / Icon -->
                                            <div class="position-relative flex-shrink-0"
                                                style="width: 82px; height: 82px; border-radius: 12px; overflow: hidden; background: #f1f5f9; border: 1.5px solid #e2e8f0;">
                                                <?php if ($has_foto): ?>
                                                    <img src="<?= $foto_url ?>" alt="Foto Bukti"
                                                        class="w-100 h-100 object-fit-cover" style="cursor: pointer;"
                                                        onclick="previewFotoKebersihan('<?= $foto_url ?>', '<?= addslashes($area_title) ?>')"
                                                        onerror="this.onerror=null; this.src='https://siaga.sman4-tsm.sch.id/assets/uploads/kebersihan/<?= htmlspecialchars($foto_name) ?>';"
                                                        title="Klik untuk memperbesar foto bukti">
                                                    <span
                                                        class="position-absolute bottom-0 end-0 bg-dark bg-opacity-75 text-white px-1.5 py-0.5"
                                                        style="font-size: 0.65rem; border-top-left-radius: 6px; cursor: pointer;"
                                                        onclick="previewFotoKebersihan('<?= $foto_url ?>', '<?= addslashes($area_title) ?>')">
                                                        <i class="bi bi-zoom-in"></i> Foto
                                                    </span>
                                                <?php else: ?>
                                                    <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-muted"
                                                        style="font-size: 0.65rem;">
                                                        <i class="bi bi-image fs-4 opacity-40"></i>
                                                        <span class="text-secondary extra-small" style="font-size: 0.62rem;">Tanpa
                                                            Foto</span>
                                                    </div>
                                                <?php endif; ?>
                                            </div>

                                            <!-- Content Detail -->
                                            <div>
                                                <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                                    <span class="fw-bold text-dark small"><?= $area_title ?></span>
                                                    <?php if (!empty($lp->rombel_nama)): ?>
                                                        <span
                                                            class="badge bg-secondary bg-opacity-10 text-secondary border fw-semibold rounded-pill px-2 py-0.5"
                                                            style="font-size: 0.68rem;">
                                                            <i class="bi bi-door-open me-0.5"></i>
                                                            <?= htmlspecialchars($lp->rombel_nama) ?>
                                                        </span>
                                                    <?php endif; ?>
                                                    <?php if ($has_foto): ?>
                                                        <span
                                                            class="badge bg-success bg-opacity-10 text-success border border-success-subtle fw-semibold rounded-pill px-2 py-0.5"
                                                            style="font-size: 0.68rem; cursor: pointer;"
                                                            onclick="previewFotoKebersihan('<?= $foto_url ?>', '<?= addslashes($area_title) ?>')">
                                                            <i class="bi bi-camera-fill me-0.5 text-success"></i> Ada Foto Bukti
                                                        </span>
                                                    <?php endif; ?>
                                                    <span class="text-muted extra-small" style="font-size: 0.68rem;">
                                                        <i class="bi bi-calendar3 me-0.5"></i>
                                                        <?= date('d M Y, H:i', strtotime($lp->created_at ?: $lp->tanggal)) ?>
                                                    </span>
                                                </div>
                                                <p class="text-secondary small mb-1.5 lh-sm" style="font-size: 0.83rem;">
                                                    <?= nl2br(htmlspecialchars($lp->keterangan ?: 'Tidak ada rincian keterangan.')) ?>
                                                </p>
                                                <div class="d-flex align-items-center gap-2 flex-wrap text-muted extra-small"
                                                    style="font-size: 0.72rem;">
                                                    <span><i class="bi bi-person-fill text-muted me-0.5"></i> Pelapor:
                                                        <strong><?= $pelapor_display ?></strong></span>
                                                    <?php if (!empty($lp->skor)): ?>
                                                        <span>&bull;</span>
                                                        <span>Prioritas:
                                                            <strong><?= ($lp->skor <= 2 ? 'Tinggi (Kotor/Rusak)' : 'Sedang') ?></strong></span>
                                                    <?php endif; ?>
                                                    <?php if ($has_foto): ?>
                                                        <span>&bull;</span>
                                                        <a href="javascript:void(0)"
                                                            class="text-success fw-bold text-decoration-none d-inline-flex align-items-center gap-1"
                                                            onclick="previewFotoKebersihan('<?= $foto_url ?>', '<?= addslashes($area_title) ?>')">
                                                            <i class="bi bi-eye-fill"></i> Lihat Foto Bukti
                                                        </a>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Right: Status Badge & Change Action -->
                                        <div
                                            class="d-flex flex-row flex-md-column align-items-end justify-content-between gap-2 flex-shrink-0 ms-md-auto">
                                            <div class="status-badge-container">
                                                <?php if ($status_val === 'selesai'): ?>
                                                    <span class="badge bg-success text-white px-2.5 py-1 rounded-pill fw-bold"
                                                        style="font-size: 0.72rem;">
                                                        <i class="bi bi-check2-circle me-1"></i> Selesai Ditangani
                                                    </span>
                                                <?php elseif ($status_val === 'proses'): ?>
                                                    <span class="badge bg-primary text-white px-2.5 py-1 rounded-pill fw-bold"
                                                        style="font-size: 0.72rem;">
                                                        <i class="bi bi-gear-wide-connected me-1"></i> Sedang Ditangani
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning text-dark px-2.5 py-1 rounded-pill fw-bold"
                                                        style="font-size: 0.72rem;">
                                                        <i class="bi bi-clock-history me-1"></i> Menunggu Tindakan
                                                    </span>
                                                <?php endif; ?>
                                            </div>

                                            <div class="dropdown kp-no-print">
                                                <button
                                                    class="btn btn-sm btn-white bg-white border rounded-pill shadow-xs dropdown-toggle px-2.5 py-1 fw-bold text-dark"
                                                    type="button" data-bs-toggle="dropdown" style="font-size: 0.72rem;">
                                                    <i class="bi bi-sliders me-1 text-muted"></i> Tindak Lanjuti
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end shadow border-0"
                                                    style="border-radius: 12px; font-size: 0.8rem;">
                                                    <li>
                                                        <a class="dropdown-item py-1.5" href="javascript:void(0)"
                                                            onclick="ubahStatusLaporanKebersihan(<?= $lp->id ?>, 'menunggu')">
                                                            <i class="bi bi-clock-history text-warning me-2"></i> Set: Menunggu
                                                            Tindakan
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item py-1.5" href="javascript:void(0)"
                                                            onclick="ubahStatusLaporanKebersihan(<?= $lp->id ?>, 'proses')">
                                                            <i class="bi bi-gear-wide-connected text-primary me-2"></i> Set:
                                                            Sedang Ditangani
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item py-1.5" href="javascript:void(0)"
                                                            onclick="ubahStatusLaporanKebersihan(<?= $lp->id ?>, 'selesai')">
                                                            <i class="bi bi-check2-circle text-success me-2"></i> Set: Selesai
                                                            Ditangani
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div id="emptyFilterLaporPublik" class="text-center py-4 text-muted" style="display: none;">
                            <i class="bi bi-funnel fs-4 d-block opacity-50 mb-1"></i>
                            <small class="extra-small">Tidak ada laporan dengan status yang dipilih.</small>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- 2 Columns: Leaderboard & Recent Logs -->
                <div class="row g-3">
                    <!-- Left Column: Leaderboard Kelas Terbersih & Perlu Perhatian -->
                    <div class="col-12 col-lg-5">
                        <!-- Top Classes Cleanliness -->
                        <div class="border rounded-3 p-3 mb-3 bg-white shadow-sm">
                            <div class="d-flex align-items-center justify-content-between mb-2 pb-2 border-bottom">
                                <div class="d-flex align-items-center gap-2">
                                    <span style="font-size: 1.1rem;">🏆</span>
                                    <h6 class="fw-bold mb-0 text-dark outfit small">Peringkat Kelas Terbersih &amp; Rapi
                                    </h6>
                                </div>
                                <span
                                    class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-0.5 fw-bold"
                                    style="font-size: 0.68rem;">Top Poin</span>
                            </div>

                            <?php if (empty($kebersihan_data['kelas_terbersih'])): ?>
                                <div class="text-center py-3 text-muted">
                                    <i class="bi bi-stars fs-4 d-block opacity-50 mb-1"></i>
                                    <small class="extra-small">Belum ada data penilaian kebersihan kelas.</small>
                                </div>
                            <?php else: ?>
                                <div class="d-flex flex-column gap-2 mt-2">
                                    <?php
                                    $rk = 0;
                                    foreach ($kebersihan_data['kelas_terbersih'] as $kt):
                                        $rk++;
                                        $badge_icon = ($rk == 1) ? '🥇' : (($rk == 2) ? '🥈' : (($rk == 3) ? '🥉' : '#' . $rk));
                                        $badge_style = ($rk == 1) ? 'background:#fef9c3;color:#854d0e;' : (($rk == 2) ? 'background:#f1f5f9;color:#334155;' : (($rk == 3) ? 'background:#ffedd5;color:#9a3412;' : 'background:#f8fafc;color:#64748b;'));
                                        ?>
                                        <div class="d-flex align-items-center justify-content-between p-2 rounded-2 border border-light"
                                            style="background: #fafafa;">
                                            <div class="d-flex align-items-center gap-2">
                                                <span
                                                    class="rounded-circle d-flex align-items-center justify-content-center fw-bold"
                                                    style="width: 28px; height: 28px; font-size: 0.8rem; <?= $badge_style ?>">
                                                    <?= $badge_icon ?>
                                                </span>
                                                <div>
                                                    <span
                                                        class="fw-bold text-dark small d-block"><?= htmlspecialchars($kt['rombel_nama']) ?></span>
                                                    <span class="text-muted extra-small"
                                                        style="font-size: 0.68rem;"><?= $kt['count_reward'] ?>x Apresiasi
                                                        Bersih</span>
                                                </div>
                                            </div>
                                            <span
                                                class="badge bg-success bg-opacity-15 text-success rounded-pill px-2.5 py-1 fw-bold"
                                                style="font-size: 0.75rem;">
                                                +<?= $kt['net_poin'] ?> Poin
                                            </span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Classes Needing Cleanup / Attention -->
                        <?php if (!empty($kebersihan_data['kelas_perlu_perhatian'])): ?>
                            <div class="border rounded-3 p-3 bg-white shadow-sm"
                                style="border-left: 4px solid #ef4444 !important;">
                                <div class="d-flex align-items-center justify-content-between mb-2 pb-2 border-bottom">
                                    <div class="d-flex align-items-center gap-2">
                                        <span style="font-size: 1.1rem;">⚠️</span>
                                        <h6 class="fw-bold mb-0 text-danger outfit small">Perlu Pembinaan Kebersihan</h6>
                                    </div>
                                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-0.5 fw-bold"
                                        style="font-size: 0.68rem;">Perhatian</span>
                                </div>
                                <div class="d-flex flex-column gap-2 mt-2">
                                    <?php foreach ($kebersihan_data['kelas_perlu_perhatian'] as $kp): ?>
                                        <div
                                            class="d-flex align-items-center justify-content-between p-2 rounded-2 border border-danger-subtle bg-danger bg-opacity-10">
                                            <div>
                                                <span
                                                    class="fw-bold text-dark small d-block"><?= htmlspecialchars($kp['rombel_nama']) ?></span>
                                                <span class="text-danger extra-small"
                                                    style="font-size: 0.68rem;"><?= $kp['count_pelanggaran'] ?>x Teguran
                                                    Sampah/Kotor</span>
                                            </div>
                                            <span class="badge bg-danger text-white rounded-pill px-2.5 py-1 fw-bold"
                                                style="font-size: 0.72rem;">
                                                -<?= $kp['pelanggaran_poin'] ?> Poin
                                            </span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Right Column: Recent Cleanliness Inspection Logs -->
                    <div class="col-12 col-lg-7">
                        <div
                            class="border rounded-3 p-3 bg-white shadow-sm h-100 d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex align-items-center justify-content-between mb-2 pb-2 border-bottom">
                                    <div class="d-flex align-items-center gap-2">
                                        <span style="font-size: 1.1rem;">📋</span>
                                        <h6 class="fw-bold mb-0 text-dark outfit small">Catatan Pemeriksaan Kebersihan
                                            Terkini</h6>
                                    </div>
                                    <span class="text-muted extra-small" style="font-size: 0.72rem;">Update
                                        Real-Time</span>
                                </div>

                                <?php if (empty($kebersihan_data['recent_logs'])): ?>
                                    <div class="text-center py-5">
                                        <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                                            style="width: 56px; height: 56px;">
                                            <i class="bi bi-brush text-success fs-3"></i>
                                        </div>
                                        <h6 class="fw-bold text-dark mb-1">Belum Ada Catatan Kebersihan</h6>
                                        <p class="text-muted extra-small mb-3" style="max-width: 320px; margin: 0 auto;">
                                            Bapak/Ibu guru piket atau penilai belum menginput catatan kebersihan kelas.
                                        </p>
                                        <a href="<?= base_url('pelanggaran_kelas/input') ?>"
                                            class="btn btn-sm btn-outline-success rounded-pill px-3 py-1 fw-bold"
                                            style="font-size: 0.78rem;">
                                            <i class="bi bi-plus-lg me-1"></i> Input Penilaian Pertama
                                        </a>
                                    </div>
                                <?php else: ?>
                                    <div class="d-flex flex-column gap-2.5 mt-2">
                                        <?php foreach ($kebersihan_data['recent_logs'] as $log):
                                            $is_reward = ($log->tipe === 'reward');
                                            ?>
                                            <div class="p-2.5 rounded-3 border transition-all"
                                                style="background: <?= $is_reward ? '#f0fdf4' : '#fff5f5' ?>; border-color: <?= $is_reward ? '#dcfce7' : '#fee2e2' ?> !important;">
                                                <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                                                    <div class="d-flex align-items-center gap-2 flex-wrap">
                                                        <span
                                                            class="badge bg-white text-dark border fw-bold rounded-pill px-2.5 py-0.5 shadow-sm"
                                                            style="font-size: 0.72rem;">
                                                            <?= htmlspecialchars($log->rombel_nama ?: 'Kelas #' . $log->rombel_id) ?>
                                                        </span>
                                                        <span class="text-muted extra-small" style="font-size: 0.68rem;">
                                                            <i class="bi bi-calendar3 me-0.5"></i>
                                                            <?= date('d M Y', strtotime($log->tanggal)) ?>
                                                        </span>
                                                    </div>
                                                    <span
                                                        class="badge <?= $is_reward ? 'bg-success text-white' : 'bg-danger text-white' ?> rounded-pill px-2.5 py-0.5 fw-bold"
                                                        style="font-size: 0.72rem;">
                                                        <?= $is_reward ? '+' : '-' ?>         <?= $log->point ?> Poin
                                                    </span>
                                                </div>
                                                <p class="text-dark small mb-1 fw-medium lh-sm" style="font-size: 0.8rem;">
                                                    <?= htmlspecialchars($log->keterangan ?? '-') ?>
                                                </p>
                                                <div class="d-flex align-items-center justify-content-between text-muted extra-small pt-1 border-top"
                                                    style="border-color: rgba(0,0,0,0.05) !important; font-size: 0.68rem;">
                                                    <span>Dinilai oleh:
                                                        <strong><?= htmlspecialchars($log->guru_namalengkap ?: ($log->guru_nip ?: 'Piket / Pengajar')) ?></strong></span>
                                                    <span
                                                        class="badge <?= $is_reward ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' ?> rounded-pill px-2 py-0.2"
                                                        style="font-size: 0.62rem;">
                                                        <?= strtoupper($log->tipe) ?>
                                                    </span>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Link to full class logs -->
                            <div class="pt-3 border-top mt-3 text-end">
                                <a href="<?= base_url('pelanggaran_kelas') ?>"
                                    class="text-decoration-none fw-bold text-success small d-inline-flex align-items-center gap-1">
                                    Lihat Seluruh Log &amp; Rekapitulasi Rombel <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- ============================================================
     MODAL PREVIEW FOTO BUKTI PENGADUAN KEBERSIHAN
     ============================================================ -->
<div class="modal fade" id="modalPreviewFotoKebersihan" tabindex="-1" aria-labelledby="modalPreviewFotoKebersihanLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg"
            style="border-radius: 16px; overflow: hidden; background: #0f172a;">
            <div class="modal-header border-0 p-3 px-4 text-white d-flex align-items-center justify-content-between"
                style="border-bottom: 1px solid rgba(255,255,255,0.1) !important;">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-image text-success fs-5"></i>
                    <div>
                        <h6 class="modal-title fw-bold mb-0 text-white" id="modalPreviewFotoKebersihanLabel">Foto Bukti
                            Kebersihan / Kerusakan</h6>
                        <small class="text-white-50 extra-small" id="captionModalPreviewFoto">Area Sekolah</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body p-2 text-center" style="background: #020617;">
                <img id="imgModalPreviewFoto" src="" alt="Bukti Foto" class="img-fluid rounded"
                    style="max-height: 78vh; object-fit: contain;">
            </div>
            <div
                class="modal-footer border-0 p-2.5 px-4 bg-dark bg-opacity-75 d-flex justify-content-between align-items-center">
                <a id="linkDownloadFotoKebersihan" href="" target="_blank" download
                    class="btn btn-sm btn-outline-light rounded-pill px-3 fw-bold" style="font-size: 0.78rem;">
                    <i class="bi bi-download me-1"></i> Buka Gambar Asli
                </a>
                <button type="button" class="btn btn-secondary btn-sm rounded-pill px-4 fw-bold"
                    data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
    /**
     * Preview Foto Bukti Pengaduan Kebersihan
     */
    function previewFotoKebersihan(src, caption) {
        const modalEl = document.getElementById('modalPreviewFotoKebersihan');
        const imgEl = document.getElementById('imgModalPreviewFoto');
        const captionEl = document.getElementById('captionModalPreviewFoto');
        const linkEl = document.getElementById('linkDownloadFotoKebersihan');

        if (imgEl && modalEl) {
            imgEl.src = src;
            if (captionEl) captionEl.innerText = caption || 'Area Sekolah';
            if (linkEl) linkEl.href = src;
            if (typeof bootstrap !== 'undefined') {
                const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                modal.show();
            }
        }
    }

    /**
     * Filter Kategori Status Pengaduan Kebersihan (Tab Filter)
     */
    function filterLaporanKebersihan(status, btn) {
        document.querySelectorAll('.btn-filter-kebersihan').forEach(b => {
            b.classList.remove('active', 'btn-dark');
            b.classList.add('btn-light');
        });
        if (btn) {
            btn.classList.add('active', 'btn-dark');
            btn.classList.remove('btn-light');
        }

        const items = document.querySelectorAll('.item-lapor-publik');
        let visibleCount = 0;
        items.forEach(el => {
            if (status === 'all' || el.getAttribute('data-status') === status) {
                el.style.display = '';
                visibleCount++;
            } else {
                el.style.display = 'none';
            }
        });

        const emptyNotice = document.getElementById('emptyFilterLaporPublik');
        if (emptyNotice) {
            emptyNotice.style.display = (visibleCount === 0) ? 'block' : 'none';
        }
    }

    /**
     * Ubah Status Pengaduan Kebersihan via AJAX (Real-Time)
     */
    function ubahStatusLaporanKebersihan(id, statusBaru) {
        const statusBadges = {
            'menunggu': '<span class="badge bg-warning text-dark px-2.5 py-1 rounded-pill fw-bold" style="font-size: 0.72rem;"><i class="bi bi-clock-history me-1"></i> Menunggu Tindakan</span>',
            'proses': '<span class="badge bg-primary text-white px-2.5 py-1 rounded-pill fw-bold" style="font-size: 0.72rem;"><i class="bi bi-gear-wide-connected me-1"></i> Sedang Ditangani</span>',
            'selesai': '<span class="badge bg-success text-white px-2.5 py-1 rounded-pill fw-bold" style="font-size: 0.72rem;"><i class="bi bi-check2-circle me-1"></i> Selesai Ditangani</span>'
        };

        fetch('<?= base_url('kepsek/update_status_lapor_kebersihan') ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: 'id=' + encodeURIComponent(id) + '&status=' + encodeURIComponent(statusBaru)
        })
            .then(res => res.json())
            .then(data => {
                if (data.status) {
                    const row = document.getElementById('lapor-row-' + id);
                    if (row) {
                        row.setAttribute('data-status', statusBaru);
                        const container = row.querySelector('.status-badge-container');
                        if (container && statusBadges[statusBaru]) {
                            container.innerHTML = statusBadges[statusBaru];
                        }
                    }

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Status Diperbarui',
                            text: data.message || 'Status laporan berhasil disimpan.',
                            timer: 1600,
                            showConfirmButton: false,
                            toast: true,
                            position: 'top-end'
                        });
                    } else {
                        alert(data.message || 'Status laporan berhasil diperbarui.');
                    }
                } else {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire('Gagal', data.message || 'Gagal mengubah status', 'error');
                    } else {
                        alert(data.message || 'Gagal mengubah status');
                    }
                }
            })
            .catch(err => {
                console.error('Error update status:', err);
                alert('Terjadi kesalahan koneksi saat memperbarui status.');
            });
    }
</script>

<?php if ($ada_ultah): ?>
    <!-- ============================================================
     MODAL PRATINJAU & KIRIM UCAPAN ULANG TAHUN
     ============================================================ -->
    <div class="modal fade" id="modalUcapanUltah" tabindex="-1" aria-labelledby="modalUcapanUltahLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                <div class="modal-header border-0 p-3 px-4"
                    style="background: linear-gradient(135deg, #fdf2f8 0%, #fff1f2 100%); border-bottom: 1px solid #fce7f3 !important;">
                    <div class="d-flex align-items-center gap-2">
                        <span style="font-size: 1.6rem; line-height: 1;">🎂</span>
                        <div>
                            <h6 class="modal-title fw-bold mb-0" id="modalUcapanUltahLabel" style="color: #9d174d;">Ucapan
                                Ulang Tahun Hari Ini</h6>
                            <small class="text-muted" style="font-size: 0.75rem;">Siap disalin atau dikirimkan ke WhatsApp /
                                Grup</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-2 d-flex align-items-center justify-content-between">
                        <label class="form-label small fw-bold text-muted mb-0 text-uppercase">
                            <i class="bi bi-pencil-square me-1"></i> Format Teks Ucapan
                        </label>
                        <button type="button" class="btn btn-link text-decoration-none p-0 text-muted extra-small"
                            onclick="resetUcapanUltah()" style="font-size: 0.75rem;">
                            <i class="bi bi-arrow-counterclockwise"></i> Reset Teks
                        </button>
                    </div>
                    <textarea id="textareaUcapanUltah" class="form-control p-3 mb-3" rows="8"
                        style="font-size: 0.9rem; line-height: 1.6; border-radius: 12px; border: 1.5px solid #fce7f3; background: #fffdfd; font-family: inherit; resize: vertical;"><?= htmlspecialchars($default_teks_ucapan) ?></textarea>
                    <div class="alert alert-light border small p-2.5 mb-0 text-muted d-flex align-items-center gap-2"
                        style="border-radius: 10px; font-size: 0.78rem;">
                        <i class="bi bi-info-circle-fill text-primary fs-6"></i>
                        <div>Teks sudah diformat otomatis dengan tanda tangan akun Anda. Anda dapat menyesuaikan isi pesan
                            di atas sebelum menyalin atau mengirimkannya.</div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-3 px-4 bg-light d-flex justify-content-between">
                    <button type="button" class="btn btn-secondary rounded-pill px-4 btn-sm fw-bold"
                        data-bs-dismiss="modal">Tutup</button>
                    <div class="d-flex gap-2">
                        <button type="button"
                            class="btn btn-light border rounded-pill px-3 py-1.5 btn-sm fw-bold shadow-sm btn-copy-ultah-action"
                            onclick="copyUcapanUltah()" style="color: #be185d; border-color: #fbcfe8; background: #fff;">
                            <i class="bi bi-clipboard-check-fill me-1" style="color: #be185d;"></i> Salin Teks
                        </button>
                        <button type="button"
                            class="btn btn-success text-white rounded-pill px-3 py-1.5 btn-sm fw-bold shadow-sm"
                            onclick="sendWhatsAppUcapanUltah()" style="background: #25D366; border: none;">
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