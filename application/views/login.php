<?php if (isset($dashboard_mode) && $dashboard_mode == 'ranking_paralel'): ?>
    <!-- Modal Apresiasi Juara Paralel (Loaded early for ranking mode) -->
    <div class="modal fade" id="modalApresiasiJuara" tabindex="-1" aria-hidden="true">
        <!-- ... modal content ... -->
    </div>
<?php endif; ?>

<?php 
$bg_url = base_url('assets/bg_sasti_navy.png');
$logo_url = base_url('assets/logo_sasti_baru.png');
$nama_sekolah = 'SMAN 4 Tasikmalaya';
$alamat_sekolah = 'Jl. Letkol RE. Djaelani Kota Tasikmalaya';

if (isset($sekolah)) {
    if (!empty($sekolah->bg_login)) $bg_url = base_url('assets/' . $sekolah->bg_login);
    if (!empty($sekolah->sekolah)) $nama_sekolah = $sekolah->sekolah;
    if (!empty($sekolah->alamat)) $alamat_sekolah = $sekolah->alamat . (!empty($sekolah->kota) ? ' ' . $sekolah->kota : '');
}
$deskripsi = 'Sistem Administrasi Terpadu (SASTI) ' . $nama_sekolah . '. Integrasi layanan akademik, kesiswaan, dan presensi dalam satu portal cerdas.';
?>

<style>
    /* Hiding the default system navbar and sidebar on the login portal */
    .navbar-modern,
    .mobile-dock,
    .sidebar {
        display: none !important;
    }

    body,
    html {
        margin: 0 !important;
        padding: 0 !important;
        height: 100%;
        font-family: 'Public Sans', 'Inter', sans-serif;
        background-color: #0f172a;
        overflow-x: hidden;
    }

    .split-layout {
        display: flex;
        min-height: 100vh;
        width: 100%;
        background: url('<?= $bg_url ?>') no-repeat center center fixed;
        background-size: cover;
        position: relative;
    }

    .split-left {
        flex: 1;
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 4rem;
        color: white;
    }

    .split-left::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(15, 23, 42, 0.95) 0%, rgba(15, 23, 42, 0.5) 100%);
        z-index: 1;
    }

    .split-left-content {
        position: relative;
        z-index: 2;
        max-width: 600px;
    }

    .split-right {
        width: 100%;
        max-width: 650px;
        background: rgba(15, 23, 42, 0.6);
        backdrop-filter: blur(25px);
        -webkit-backdrop-filter: blur(25px);
        border-left: 1px solid rgba(255, 255, 255, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
        position: relative;
        z-index: 10;
    }

    .glass-card {
        width: 100%;
        max-width: 520px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 24px;
        padding: 2.5rem;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
    }

    .form-control-glass {
        background: rgba(255, 255, 255, 0.05) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        color: #f8fafc !important;
    }

    .form-control-glass:focus {
        background: rgba(255, 255, 255, 0.1) !important;
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.25) !important;
    }

    .form-control-glass::placeholder {
        color: rgba(255, 255, 255, 0.4);
    }

    .input-group-text-glass {
        background: rgba(255, 255, 255, 0.05) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        border-right: none !important;
        color: rgba(255, 255, 255, 0.6) !important;
    }

    .form-control-glass {
        border-left: none !important;
    }

    .portal-help-btn {
        position: fixed;
        bottom: 2rem;
        right: 2rem;
        background: rgba(59, 130, 246, 0.2);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(59, 130, 246, 0.5);
        color: #60a5fa;
        padding: 0.75rem 1.5rem;
        border-radius: 100px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
        z-index: 999;
        transition: 0.3s;
    }

    .portal-help-btn:hover {
        background: rgba(59, 130, 246, 0.4);
        color: #ffffff;
    }

    .hover-white:hover {
        color: #ffffff !important;
    }

    /* Mobile Responsive */
    @media (max-width: 991.98px) {
        .split-left {
            display: none;
        }

        .split-right {
            max-width: 100%;
            background: transparent;
        }

        .split-right::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(15px);
            z-index: 0;
        }

        .glass-card {
            z-index: 1;
        }
    }
</style>

<div class="split-layout">
    <!-- Left Panel: Branding & Visuals -->
    <div class="split-left d-none d-lg-flex">
        <div class="split-left-content">
            <div class="mb-4 bg-white p-3 d-inline-block rounded-4 shadow-lg">
                <img src="<?= $logo_url ?>" alt="Logo Sekolah" style="height: 45px;">
            </div>

            <div class="mb-3">
                <span
                    class="badge bg-primary bg-opacity-25 text-info border border-info border-opacity-25 py-2 px-3 fw-bold rounded-pill shadow-sm"
                    style="font-size: 0.85rem; letter-spacing: 0.5px;">
                    <i class="bi bi-stars me-1"></i> Mudahkan Proses Belajar Mengajar
                </span>
            </div>

            <h1 class="text-white mb-3" style="font-weight: 800; font-size: 3.5rem; letter-spacing: -1.5px; text-shadow: 2px 4px 10px rgba(0,0,0,0.7); line-height: 1.2;">
                Digitalisasi Sistem Edukasi Modern
            </h1>
            <p class="text-white mb-5" style="max-width: 550px; line-height: 1.6; font-size: 1.25rem; font-weight: 500; text-shadow: 1px 2px 8px rgba(0,0,0,0.8);">
                <?= html_escape($deskripsi) ?>
            </p>
            <div class="d-flex flex-column gap-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-primary bg-opacity-25 p-3 text-primary d-flex align-items-center justify-content-center shadow-sm"
                        style="width: 50px; height: 50px;">
                        <i class="bi bi-shield-check fs-4"></i>
                    </div>
                    <div>
                        <div class="text-white" style="font-weight: 700; font-size: 1.15rem; text-shadow: 1px 1px 5px rgba(0,0,0,0.8);">Keamanan Tinggi & Akses Cepat</div>
                        <div class="text-white" style="font-size: 0.95rem; text-shadow: 1px 1px 5px rgba(0,0,0,0.8); opacity: 0.9;">Enkripsi Data, RFID, & Sinkronisasi Real-time</div>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-danger bg-opacity-25 p-3 text-danger d-flex align-items-center justify-content-center shadow-sm"
                        style="width: 50px; height: 50px;">
                        <i class="bi bi-geo-alt-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="text-white" style="font-weight: 700; font-size: 1.15rem; text-shadow: 1px 1px 5px rgba(0,0,0,0.8); text-transform: uppercase;"><?= html_escape($nama_sekolah) ?></div>
                        <div class="text-white" style="font-size: 0.95rem; text-shadow: 1px 1px 5px rgba(0,0,0,0.8); opacity: 0.9;"><?= html_escape($alamat_sekolah) ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Panel: Glassmorphism Login Form -->
    <div class="split-right">
        <div class="glass-card">
            <div class="text-center mb-4 d-lg-none">
                <div class="mb-3 bg-white p-2 d-inline-block rounded-3 shadow">
                    <img src="<?= $logo_url ?>" alt="Logo Sekolah" style="height: 35px;">
                </div>
            </div>

            <div class="text-center mb-5">
                <h2 class="fw-bold text-white mb-2" style="font-size: 2.2rem; letter-spacing: -0.5px;">Selamat Datang</h2>
                <p class="text-white-50 fs-6">Silakan masuk menggunakan akun Anda</p>
            </div>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger bg-danger bg-opacity-25 border-danger border-opacity-50 text-white d-flex align-items-center mb-4" role="alert">
                    <i class="bi bi-exclamation-triangle-fill flex-shrink-0 me-2"></i>
                    <div><?= $this->session->flashdata('error') ?></div>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= site_url('auth/login') ?>" id="loginForm">
                <div class="mb-4">
                    <label class="form-label fw-semibold small text-white-50 text-uppercase">Username / NIS</label>
                    <div class="input-group">
                        <span class="input-group-text input-group-text-glass rounded-start-4"><i
                                class="bi bi-person"></i></span>
                        <input type="text" class="form-control form-control-glass rounded-end-4 py-3" name="username"
                            placeholder="NIS / Username" required autofocus>
                    </div>
                </div>

                <div class="mb-5">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label fw-semibold small text-white-50 text-uppercase mb-0">Password</label>
                        <a href="<?= site_url('auth/forgot_password') ?>" tabindex="-1" class="text-primary small text-decoration-none fw-semibold hover-white transition-all">Lupa Password?</a>
                    </div>
                    <div class="input-group">
                        <span class="input-group-text input-group-text-glass rounded-start-4"><i
                                class="bi bi-lock"></i></span>
                        <input type="password" class="form-control form-control-glass rounded-end-4 py-3"
                            name="password" placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-3 rounded-4 fw-bold shadow-lg mb-4"
                    style="background: linear-gradient(135deg, #3b82f6, #2563eb); border: none;">
                    MASUK SEKARANG <i class="bi bi-arrow-right ms-2"></i>
                </button>

                <div
                    class="text-center d-flex flex-column gap-3 mt-4 border-top border-secondary border-opacity-25 pt-4">
                    <a href="<?= base_url('bilik') ?>"
                        class="text-info small fw-bold text-decoration-none hover-white transition-all">
                        <i class="bi bi-display me-1"></i> Buka Layar KIOSK Pilketos
                    </a>
                    <a href="<?= site_url('auth/register') ?>"
                        class="text-white-50 small fw-medium text-decoration-none hover-white transition-all">Daftar
                        Akun Siswa Baru</a>
                    <a href="<?= site_url('auth/register_orangtua') ?>"
                        class="text-white-50 small fw-medium text-decoration-none hover-white transition-all">Daftar
                        Akun Orang Tua</a>
                </div>
            </form>
        </div>
    </div>
</div>

<a href="#" class="portal-help-btn"
    onclick="Swal.fire('Hotline Bantuan','Silakan hubungi admin IT sekolah atau kesiswaan untuk bantuan akses.','info')">
    <i class="bi bi-headset"></i> <span class="d-none d-sm-inline">Bantuan</span>
</a>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Initialization if needed
    });
</script>