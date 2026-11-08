<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Orang Tua - SASTI PATAS</title>
    <link rel="icon" href="<?= base_url('assets/logo_patas.png') ?>" type="image/png">

    <!-- CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .register-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .register-header {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            padding: 2rem;
            text-align: center;
            color: white;
        }

        .register-body {
            padding: 2.5rem;
            background: white;
        }

        .form-label {
            font-weight: 500;
            color: #374151;
        }

        .form-control {
            padding: 0.75rem 1rem;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }

        .form-control:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
        }

        .btn-register {
            background: #10b981;
            border: none;
            padding: 0.875rem;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-register:hover {
            background: #059669;
            transform: translateY(-1px);
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card register-card">
                    <div class="register-header">
                        <div class="mb-3">
                            <i class="bi bi-people-fill fa-3x"></i>
                        </div>
                        <h4 class="fw-bold mb-1">Daftar Akun Orang Tua</h4>
                        <p class="mb-0 opacity-75">Verifikasi data siswa untuk membuat akun</p>
                    </div>

                    <div class="register-body">
                        <?php if ($this->session->flashdata('error')): ?>
                            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                                <i class="bi bi-exclamation-circle-fill me-2"></i>
                                <?= $this->session->flashdata('error') ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form action="<?= base_url('auth/do_register_orangtua') ?>" method="POST">
                            <h6 class="text-muted text-uppercase mb-3 small fw-bold">Verifikasi Siswa</h6>

                            <div class="mb-3">
                                <label class="form-label">NIS (Nomor Induk Siswa)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i
                                            class="bi bi-card-heading text-muted"></i></span>
                                    <input type="text" name="nim" class="form-control border-start-0"
                                        placeholder="Masukkan NIS Siswa" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Tanggal Lahir Siswa</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i
                                            class="bi bi-calendar-event text-muted"></i></span>
                                    <input type="date" name="tgl_lahir" class="form-control border-start-0" required>
                                </div>
                            </div>

                            <h6 class="text-muted text-uppercase mb-3 small fw-bold pt-2 border-top">Buat Password Akun
                            </h6>

                            <div class="mb-3">
                                <label class="form-label">Password Baru</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i
                                            class="bi bi-lock text-muted"></i></span>
                                    <input type="password" name="password" class="form-control border-start-0"
                                        placeholder="Minimal 6 karakter" minlength="6" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Konfirmasi Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i
                                            class="bi bi-lock-fill text-muted"></i></span>
                                    <input type="password" name="conf_password" class="form-control border-start-0"
                                        placeholder="Ulangi password" minlength="6" required>
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-register text-white">
                                    <i class="bi bi-person-check me-2"></i>Buat Akun
                                </button>
                                <a href="<?= base_url('auth') ?>" class="btn btn-light border text-muted">
                                    Kembali ke Login
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>