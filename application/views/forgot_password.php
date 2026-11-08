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
    }

    .split-left {
        flex: 1;
        background: url('<?= base_url('assets/bg_sasti_navy.png') ?>') no-repeat center center;
        background-size: cover;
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
        background: linear-gradient(135deg, rgba(15, 23, 42, 0.9) 0%, rgba(15, 23, 42, 0.4) 100%);
        z-index: 1;
    }

    .split-left-content {
        position: relative;
        z-index: 2;
        max-width: 600px;
    }

    .split-right {
        width: 100%;
        max-width: 500px;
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
        max-width: 420px;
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
            background: url('<?= base_url('assets/bg_sasti_navy.png') ?>') no-repeat center center;
            background-size: cover;
        }

        .split-right::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(15, 23, 42, 0.75);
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
                <img src="<?= base_url('assets/logo_sasti_baru.png') ?>" alt="SASTI" style="height: 45px;">
            </div>

            <div class="mb-3">
                <span
                    class="badge bg-primary bg-opacity-25 text-info border border-info border-opacity-25 py-2 px-3 fw-bold rounded-pill shadow-sm"
                    style="font-size: 0.85rem; letter-spacing: 0.5px;">
                    <i class="bi bi-stars me-1"></i> Patas Teratas, Patas Berkualitas
                </span>
            </div>

            <h1 class="fw-bold display-4 text-white mb-3" style="letter-spacing: -1px;">
                Digitalisasi Sistem Edukasi Modern
            </h1>
            <p class="text-white-50 fs-5 mb-5" style="max-width: 500px; line-height: 1.6;">
                Sistem Administrasi Terpadu (SASTI) SMAN 4 Tasikmalaya. Integrasi layanan akademik, kesiswaan, dan
                presensi dalam satu portal cerdas.
            </p>
            <div class="d-flex flex-column gap-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-warning bg-opacity-25 p-3 text-warning d-flex align-items-center justify-content-center"
                        style="width: 50px; height: 50px;">
                        <i class="bi bi-key-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="fw-bold text-white">Lupa Password?</div>
                        <div class="text-white-50 small">Reset password Anda untuk memulihkan akses ke sistem.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Panel: Glassmorphism Reset Password Form -->
    <div class="split-right">
        <div class="glass-card">
            <div class="text-center mb-4 d-lg-none">
                <div class="mb-3 bg-white p-2 d-inline-block rounded-3 shadow">
                    <img src="<?= base_url('assets/logo_sasti_baru.png') ?>" alt="SASTI" style="height: 35px;">
                </div>
            </div>

            <div class="text-center mb-5">
                <h4 class="fw-bold text-white mb-1">Pengajuan Reset Password</h4>
                <p class="text-white-50 small">Masukkan username/NIS Anda untuk mengajukan reset password ke Wali Kelas / Admin</p>
            </div>

            <form method="post" action="<?= site_url('auth/request_reset') ?>" id="resetForm">
                <div class="mb-4">
                    <label class="form-label fw-semibold small text-white-50 text-uppercase">Username / NIS</label>
                    <div class="input-group">
                        <span class="input-group-text input-group-text-glass rounded-start-4"><i
                                class="bi bi-person"></i></span>
                        <input type="text" class="form-control form-control-glass rounded-end-4 py-3" name="username"
                            placeholder="NIS / Username" required autofocus>
                    </div>
                </div>

                <button type="submit" class="btn btn-warning w-100 py-3 rounded-4 fw-bold shadow-lg mb-4"
                    style="border: none;">
                    AJUKAN RESET PASSWORD <i class="bi bi-check-circle ms-2"></i>
                </button>

                <div
                    class="text-center d-flex flex-column gap-3 mt-4 border-top border-secondary border-opacity-25 pt-4">
                    <a href="<?= site_url('auth') ?>"
                        class="text-white-50 small fw-medium text-decoration-none hover-white transition-all">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Login
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<a href="#" class="portal-help-btn"
    onclick="Swal.fire('Hotline Bantuan','Jika fitur reset otomatis gagal, silakan hubungi admin IT sekolah atau Tata Usaha untuk me-reset password secara manual.','info')">
    <i class="bi bi-headset"></i> <span class="d-none d-sm-inline">Bantuan</span>
</a>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        <?php if ($this->session->flashdata('error')): ?>
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: '<?= $this->session->flashdata('error') ?>',
                background: '#1e293b',
                color: '#f8fafc',
                confirmButtonColor: '#3b82f6'
            });
        <?php endif; ?>
    });
</script>
