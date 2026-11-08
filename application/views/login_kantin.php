<style>
    /* Hiding the default system navbar on the login portal to use custom Kantin Header */
    .navbar-modern {
        display: none !important;
    }

    body {
        margin-top: 0 !important;
        background-color: #fffbeb !important;
        font-family: 'Public Sans', 'Inter', sans-serif;
    }

    .kantin-login-card {
        border-radius: 24px;
        border: none;
        box-shadow: 0 25px 50px -12px rgba(245, 158, 11, 0.25);
        overflow: hidden;
    }
</style>

<div class="container d-flex align-items-center justify-content-center" style="min-height: 100vh;">
    <div class="row w-100 justify-content-center">
        <div class="col-12 col-md-6 col-lg-4">
            
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center bg-warning text-white rounded-circle shadow mb-3" style="width: 70px; height: 70px;">
                    <i class="bi bi-shop fs-1"></i>
                </div>
                <h3 class="fw-bold text-dark mb-0 outfit">E-KANTIN ADMIN</h3>
                <p class="text-muted small">Portal khusus petugas dan pengelola kantin</p>
            </div>

            <div class="card kantin-login-card bg-white">
                <div class="card-body p-4 p-md-5">
                    <?php if ($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger rounded-4 border-0 small text-center mb-4">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i> <?= $this->session->flashdata('error') ?>
                        </div>
                    <?php endif; ?>

                    <form method="post" action="<?= site_url('auth/do_login_kantin') ?>">
                        <div class="mb-4">
                            <label class="form-label fw-bold small text-uppercase opacity-75 text-warning">Username</label>
                            <div class="input-group">
                                <span class="input-group-text border-0 bg-light rounded-start-4 text-warning"><i class="bi bi-person"></i></span>
                                <input type="text" class="form-control border-0 bg-light rounded-end-4 py-3" name="username" placeholder="Username Petugas" required autofocus>
                            </div>
                        </div>
                        <div class="mb-5">
                            <label class="form-label fw-bold small text-uppercase opacity-75 text-warning">Password</label>
                            <div class="input-group">
                                <span class="input-group-text border-0 bg-light rounded-start-4 text-warning"><i class="bi bi-lock"></i></span>
                                <input type="password" class="form-control border-0 bg-light rounded-end-4 py-3" name="password" placeholder="••••••••" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-warning w-100 py-3 rounded-4 fw-bold shadow-sm mb-3 text-dark">
                            <i class="bi bi-box-arrow-in-right me-2"></i> MASUK SISTEM
                        </button>
                        
                        <div class="text-center">
                            <a href="<?= site_url('auth') ?>" class="text-secondary small fw-bold text-decoration-none">
                                <i class="bi bi-arrow-left"></i> Kembali ke Portal Utama
                            </a>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
