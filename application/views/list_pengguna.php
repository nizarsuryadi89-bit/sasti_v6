<style>
    :root {
        --p-primary: #4f46e5;
        --p-success: #10b981;
        --p-danger: #ef4444;
        --p-warning: #f59e0b;
        --p-info: #0ea5e9;
        --p-dark: #1e293b;
        --glass: rgba(255, 255, 255, 0.8);
        --card-shadow: 0 4px 15px -1px rgba(0, 0, 0, 0.08);
    }

    .pengguna-body {
        background: #f8fafc;
        min-height: 100vh;
        padding: 1.5rem;
        font-family: 'Inter', sans-serif;
    }

    .premium-hero {
        background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%);
        border-radius: 24px;
        padding: 2.5rem;
        color: white;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px -5px rgba(79, 70, 229, 0.2);
    }

    .premium-hero::after {
        content: '';
        position: absolute;
        right: -10%;
        bottom: -20%;
        width: 300px;
        height: 300px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
    }

    .p-card {
        background: white;
        border-radius: 20px;
        border: none;
        box-shadow: var(--card-shadow);
        transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
    }

    .p-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px -5px rgba(0, 0, 0, 0.1);
    }

    .stat-pill-siswa {
        display: flex;
        align-items: center;
        padding: 1.5rem;
        gap: 1.25rem;
    }

    .stat-icon-siswa {
        width: 56px;
        height: 56px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        flex-shrink: 0;
    }

    .table-premium {
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid #f1f5f9;
        background: white;
    }

    .table-premium thead th {
        background: #f8fafc;
        color: var(--p-dark);
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.025em;
        padding: 1.25rem 1rem;
        border-bottom: 1px solid #f1f5f9;
    }

    .btn-premium {
        border-radius: 12px;
        padding: 0.6rem 1.25rem;
        font-weight: 600;
        transition: 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-premium-light {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: white;
        backdrop-filter: blur(10px);
    }

    .btn-premium-light:hover {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        transform: translateY(-2px);
    }

    @media (max-width: 768px) {
        .pengguna-body {
            padding: 1rem;
        }

        .premium-hero {
            padding: 1.5rem;
            text-align: center;
        }
    }
</style>

<div class="pengguna-body">
    <?php
    $total_siswa = !empty($siswa) ? count($siswa) : 0;
    $total_aktivasi = !empty($users) ? count($users) : 0;
    $total_belum_aktivasi = $total_siswa - $total_aktivasi;
    ?>

    <!-- Header Section -->
    <?php
    ob_start();
    ?>
    <?php if ($this->session->userdata('level') == 'administrator' && $total_belum_aktivasi > 0): ?>
        <form action="<?= base_url('user/bulk_aktivasi_siswa') ?>" method="post" onsubmit="return confirm('Apakah Anda yakin ingin mengaktivasi otomatis <?= $total_belum_aktivasi ?> akun siswa? Password default adalah patasjuara.');" class="d-inline">
            <button type="submit" class="btn btn-success shadow-sm fw-bold rounded-pill px-3 me-2">
                <i class="bi bi-lightning-fill me-1"></i> Aktivasi Massal
            </button>
        </form>
    <?php endif; ?>
    <button type="button" class="btn btn-secondary shadow-sm fw-bold rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalSOP">
        <i class="bi bi-info-circle-fill me-1"></i> Panduan SOP
    </button>
    <?php
    $header_actions = ob_get_clean();

    $this->load->view('components/header', [
        'title' => 'Akses Pengguna 🔒',
        'subtitle' => 'Kelola kredensial login dan status aktivasi akun siswa secara terpusat.',
        'actions' => $header_actions
    ]);
    ?>

    <!-- Alert System -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center gap-3">
            <i class="bi bi-check-circle-fill fs-4"></i>
            <div><?= $this->session->flashdata('success') ?></div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center gap-3">
            <i class="bi bi-exclamation-octagon-fill fs-4"></i>
            <div><?= $this->session->flashdata('error') ?></div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php
    $total_siswa = !empty($siswa) ? count($siswa) : 0;
    $total_aktivasi = !empty($users) ? count($users) : 0;
    $total_belum_aktivasi = $total_siswa - $total_aktivasi;
    ?>

    <!-- Statistik Pengguna -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4">
            <div class="p-card stat-pill-siswa">
                <div class="stat-icon-siswa bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-person-badge"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.05em;">Basis Data Siswa</small>
                    <span class="fw-bold fs-4"><?= $total_siswa ?> <span class="fs-6 fw-normal text-muted">Siswa</span></span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="p-card stat-pill-siswa">
                <div class="stat-icon-siswa bg-success bg-opacity-10 text-success">
                    <i class="bi bi-shield-check"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.05em;">Sudah Aktivasi</small>
                    <span class="fw-bold fs-4"><?= $total_aktivasi ?> <span class="fs-6 fw-normal text-muted">Akun</span></span>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4 d-none d-md-flex">
            <div class="p-card stat-pill-siswa w-100">
                <div class="stat-icon-siswa bg-danger bg-opacity-10 text-danger">
                    <i class="bi bi-shield-slash"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.05em;">Belum Aktivasi</small>
                    <span class="fw-bold fs-4"><?= $total_belum_aktivasi ?> <span class="fs-6 fw-normal text-muted">Akun</span></span>
                    <?php if ($total_belum_aktivasi > 0 && $this->session->userdata('level') == 'administrator'): ?>
                        <a href="#" class="d-block small text-danger fw-bold text-decoration-none mt-1" data-bs-toggle="modal" data-bs-target="#modalBelumAktivasi">
                            Lihat Detail <i class="bi bi-arrow-right"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart & Info Section -->
    <div class="row g-3 mb-4">
        <div class="col-lg-4">
            <div class="p-card shadow-sm p-4 h-100">
                <h6 class="fw-bold mb-4 d-flex align-items-center">
                    <i class="bi bi-pie-chart-fill me-2 text-primary"></i>
                    Rasio Aktivasi Akun
                </h6>
                <div style="height: 200px; position: relative;">
                    <canvas id="chartAktivasi"></canvas>
                </div>
                <div class="mt-4 pt-2 border-top">
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-muted">Tingkat Aktivasi</span>
                        <span class="fw-bold text-success"><?= $total_siswa > 0 ? round(($total_aktivasi / $total_siswa) * 100) : 0 ?>%</span>
                    </div>
                    <div class="progress rounded-pill" style="height: 6px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: <?= $total_siswa > 0 ? ($total_aktivasi / $total_siswa) * 100 : 0 ?>%"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="p-card shadow-sm p-4 h-100 bg-light border-0">
                <div class="d-flex align-items-center h-100">
                    <div>
                        <h5 class="fw-bold text-dark mb-3">Keamanan Data Terpusat 🛡️</h5>
                        <p class="text-muted">Seluruh data login siswa diisolasi menggunakan format NIS sebagai ID unik. Administrator memiliki kendali penuh untuk melakukan reset password seketika jika terjadi kehilangan akses atau masalah keamanan lainnya.</p>
                        <div class="d-flex gap-2 flex-wrap mt-4">
                            <div class="bg-white px-3 py-2 rounded-4 shadow-sm d-flex align-items-center gap-2">
                                <i class="bi bi-shield-lock-fill text-primary"></i>
                                <span class="small fw-semibold">Reset Instan</span>
                            </div>
                            <div class="bg-white px-3 py-2 rounded-4 shadow-sm d-flex align-items-center gap-2">
                                <i class="bi bi-hdd-network-fill text-info"></i>
                                <span class="small fw-semibold">Auto-Sync NIS</span>
                            </div>
                            <div class="bg-white px-3 py-2 rounded-4 shadow-sm d-flex align-items-center gap-2">
                                <i class="bi bi-journal-check text-success"></i>
                                <span class="small fw-semibold">Audit Login</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Desktop View -->
    <div class="d-none d-md-block">
        <div class="p-card table-premium shadow-sm mb-4" style="border-top: 4px solid var(--p-primary);">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table id="tabel-pengguna" class="table table-hover mb-0" style="width:100%">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 60px;">#</th>
                                <th>Identitas Login</th>
                                <th>Nama Lengkap</th>
                                <th class="text-center">Kelas</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Akses Terakhir</th>
                                <?php if ($this->session->userdata('level') == 'administrator'): ?>
                                    <th class="text-center" style="width: 280px;">Tindakan Keamanan</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($users)): ?>
                                <?php $no = 1;
                                foreach ($users as $user): ?>
                                    <tr>
                                        <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                                        <td>
                                            <div class="fw-bold text-dark mb-0"><?= htmlspecialchars(isset($user->username) ? $user->username : '') ?>
                                                <i class="bi bi-person-circle ms-1 text-primary opacity-50"></i>
                                            </div>
                                            <small class="text-muted text-uppercase"
                                                style="font-size: 0.65rem; letter-spacing: 0.05em;">Username/NIS</small>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark"><?= htmlspecialchars(isset($user->nama) ? $user->nama : '') ?></div>
                                        </td>
                                        <td class="text-center">
                                            <span
                                                class="badge bg-info bg-opacity-10 text-info rounded-pill px-3"><?= htmlspecialchars(isset($user->rombel_nama) ? $user->rombel_nama : '') ?></span>
                                        </td>
                                        <td class="text-center">
                                            <span
                                                class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3"><?= htmlspecialchars(isset($user->level) ? $user->level : '') ?></span>
                                        </td>
                                        <td class="text-center">
                                            <?php if (!empty($user->last_login)): ?>
                                                <div class="small fw-semibold text-dark">
                                                    <?= date('d M Y', strtotime($user->last_login)) ?></div>
                                                <div class="text-muted" style="font-size: 0.75rem;">
                                                    <?= date('H:i', strtotime($user->last_login)) ?> WIB</div>
                                            <?php else: ?>
                                                <span class="badge bg-warning bg-opacity-10 text-warning px-3 rounded-pill">Belum
                                                    Aktif</span>
                                            <?php endif; ?>
                                        </td>
                                        <?php if ($this->session->userdata('level') == 'administrator'): ?>
                                            <td class="text-center align-middle">
                                                <div class="d-flex justify-content-center align-items-center gap-3">
                                                    <form action="<?= base_url('auth/toggle_user_status') ?>" method="post" class="mb-0">
                                                        <input type="hidden" name="username" value="<?= htmlspecialchars(isset($user->username) ? $user->username : '') ?>">
                                                        <input type="hidden" name="status" value="<?= (isset($user->aktif) && $user->aktif == '1') ? '0' : '1' ?>">
                                                        <div class="form-check form-switch mb-0" title="<?= (isset($user->aktif) && $user->aktif == '1') ? 'Nonaktifkan Akun' : 'Aktifkan Akun' ?>">
                                                            <input class="form-check-input" type="checkbox" role="switch" onchange="this.form.submit()" <?= (isset($user->aktif) && $user->aktif == '1') ? 'checked' : '' ?> style="cursor: pointer; width: 2.5em; height: 1.25em;">
                                                        </div>
                                                    </form>

                                                    <form action="<?= base_url('auth/admin_reset_password') ?>" method="post" class="mb-0" onsubmit="return confirm('Apakah Anda yakin ingin mereset password untuk <?= htmlspecialchars(isset($user->nama) ? $user->nama : '') ?> ke default patasteratas?');">
                                                        <input type="hidden" name="username" value="<?= htmlspecialchars(isset($user->username) ? $user->username : '') ?>">
                                                        <button class="btn btn-danger btn-sm px-3 rounded-pill fw-semibold shadow-sm" type="submit">
                                                            <i class="bi bi-key-fill me-1"></i> Reset
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        <?php endif; ?>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile View -->
    <div class="d-md-none">
        <!-- Search Mobile -->
        <div class="mb-3">
            <div class="input-group p-card shadow-sm overflow-hidden border-0">
                <span class="input-group-text border-0 bg-white ps-3">
                    <i class="bi bi-search text-muted"></i>
                </span>
                <input type="text" id="searchMobile" class="form-control border-0 py-3 small" placeholder="Cari nama atau NIS siswa...">
            </div>
        </div>

        <div id="card-list-mobile-pengguna">
            <?php if (!empty($users)): ?>
                <?php $no = 1;
                foreach ($users as $user): ?>
                    <div class="p-card mb-3 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge bg-dark bg-opacity-10 text-dark rounded-pill px-3">#<?= $no++ ?></span>
                                <span
                                    class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3"><?= htmlspecialchars(isset($user->level) ? $user->level : '') ?></span>
                            </div>
                            <h6 class="fw-bold text-dark mb-1"><?= htmlspecialchars(isset($user->nama) ? $user->nama : '') ?></h6>
                            <div class="d-flex gap-2 mb-4">
                                <span
                                    class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3"><?= htmlspecialchars(isset($user->username) ? $user->username : '') ?></span>
                                <span
                                    class="badge bg-info bg-opacity-10 text-info rounded-pill px-3"><?= htmlspecialchars(isset($user->rombel_nama) ? $user->rombel_nama : '') ?></span>
                            </div>
                            <div class="bg-light rounded-4 p-3 mb-4">
                                <small class="text-muted d-block mb-1">Terakhir Diakses:</small>
                                <?php if (!empty($user->last_login)): ?>
                                    <div class="fw-bold text-dark small"><i class="bi bi-clock-history me-1"></i>
                                        <?= date('d F Y, H:i', strtotime($user->last_login)) ?></div>
                                <?php else: ?>
                                    <div class="text-warning small fw-bold"><i class="bi bi-exclamation-triangle me-1"></i> Belum
                                        pernah login</div>
                                <?php endif; ?>
                            </div>
                            <?php if ($this->session->userdata('level') == 'administrator'): ?>
                                <div class="d-flex justify-content-between align-items-center border-top pt-3 mt-2">
                                    <form action="<?= base_url('auth/toggle_user_status') ?>" method="post" class="mb-0">
                                        <input type="hidden" name="username" value="<?= htmlspecialchars(isset($user->username) ? $user->username : '') ?>">
                                        <input type="hidden" name="status" value="<?= (isset($user->aktif) && $user->aktif == '1') ? '0' : '1' ?>">
                                        <div class="form-check form-switch mb-0 d-flex align-items-center gap-2">
                                            <input class="form-check-input mt-0" type="checkbox" role="switch" onchange="this.form.submit()" <?= (isset($user->aktif) && $user->aktif == '1') ? 'checked' : '' ?> style="cursor: pointer; width: 2.5em; height: 1.25em;">
                                            <label class="form-check-label small fw-semibold text-muted"><?= (isset($user->aktif) && $user->aktif == '1') ? 'Aktif' : 'Non-aktif' ?></label>
                                        </div>
                                    </form>

                                    <form action="<?= base_url('auth/admin_reset_password') ?>" method="post" class="mb-0" onsubmit="return confirm('Apakah Anda yakin ingin mereset password untuk <?= htmlspecialchars(isset($user->nama) ? $user->nama : '') ?> ke default patasteratas?');">
                                        <input type="hidden" name="username" value="<?= htmlspecialchars(isset($user->username) ? $user->username : '') ?>">
                                        <button class="btn btn-danger btn-sm px-3 rounded-pill fw-semibold shadow-sm" type="submit">
                                            <i class="bi bi-key-fill me-1"></i> Reset
                                        </button>
                                    </form>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="bi bi-inbox fs-1 d-block mb-3 opacity-25"></i>
                    <p class="text-muted">Data pengguna tidak ditemukan.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal Daftar Belum Aktivasi -->
<div class="modal fade" id="modalBelumAktivasi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px;">
            <div class="modal-header border-0 p-4 bg-danger text-white">
                <h5 class="modal-title fw-bold">Siswa Belum Aktivasi ⚠️</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <p class="text-muted small mb-4">Daftar berikut adalah siswa aktif yang data akun loginnya belum dibuat di sistem users.</p>
                <div class="table-responsive" style="max-height: 400px;">
                    <table class="table table-hover align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th>NIS (User)</th>
                                <th>Nama Siswa</th>
                                <th>Kelas</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $active_usernames = !empty($users) ? array_column($users, 'username') : [];
                            foreach($siswa as $s): 
                                if(!in_array($s->nim, $active_usernames)):
                            ?>
                                <tr>
                                    <td class="fw-bold"><?= $s->nim ?></td>
                                    <td><?= htmlspecialchars($s->nama) ?></td>
                                    <td><span class="badge bg-info bg-opacity-10 text-info"><?= $s->rombel_nama ?></span></td>
                                    <td class="text-center">
                                        <form action="<?= base_url('user/aktivasi_siswa') ?>" method="post">
                                            <input type="hidden" name="nim" value="<?= $s->nim ?>">
                                            <button type="submit" class="btn btn-sm btn-success rounded-pill px-3 fw-bold">
                                                Aktivasi
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php 
                                endif;
                            endforeach; 
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal SOP Panduan -->
<div class="modal fade" id="modalSOP" tabindex="-1" aria-labelledby="modalSOPLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
            <div class="modal-header border-0 p-4" style="background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); color: white;">
                <div class="d-flex align-items-center">
                    <div class="bg-white bg-opacity-20 rounded-3 p-2 me-3">
                        <i class="bi bi-shield-lock-fill fs-4"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="modalSOPLabel">Panduan Akses Pengguna</h5>
                        <small class="text-white-50">Sistem Operasional Prosedur (SOP)</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="row g-0">
                    <div class="col-md-4 border-end bg-light p-4">
                        <div class="nav flex-column nav-pills nav-pills-premium-vertical gap-2" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                            <button class="nav-link active" id="v-pills-ringkasan-tab" data-bs-toggle="pill" data-bs-target="#v-pills-ringkasan" type="button" role="tab"><i class="bi bi-info-circle me-2"></i> Ringkasan</button>
                            <button class="nav-link" id="v-pills-keamanan-tab" data-bs-toggle="pill" data-bs-target="#v-pills-keamanan" type="button" role="tab"><i class="bi bi-key me-2"></i> Keamanan</button>
                            <button class="nav-link" id="v-pills-aktivasi-tab" data-bs-toggle="pill" data-bs-target="#v-pills-aktivasi" type="button" role="tab"><i class="bi bi-lightning me-2"></i> Aktivasi</button>
                        </div>
                    </div>
                    <div class="col-md-8 p-4">
                        <div class="tab-content" id="v-pills-tabContent">
                            <div class="tab-pane fade show active" id="v-pills-ringkasan" role="tabpanel">
                                <h6 class="fw-bold mb-3 text-primary">Manajemen Akses Siswa</h6>
                                <p class="text-muted small">Halaman ini digunakan untuk memantau siapa saja siswa yang sudah memiliki akun login dan kapan terakhir kali mereka mengakses sistem.</p>
                                <div class="alert alert-warning border-0 rounded-4 small">
                                    <i class="bi bi-exclamation-triangle me-2"></i> Username siswa secara default menggunakan <strong>NIS (Nomor Induk Siswa)</strong> mereka masing-masing.
                                </div>
                            </div>
                            <div class="tab-pane fade" id="v-pills-keamanan" role="tabpanel">
                                <h6 class="fw-bold mb-3 text-primary">Reset Password (Admin Only)</h6>
                                <p class="text-muted small">Jika siswa lupa password, Administrator dapat melakukan reset paksa melalui kolom "Tindakan Keamanan".</p>
                                <ol class="small text-muted ps-3">
                                    <li class="mb-2">Masukkan password baru pada kolom teks yang tersedia.</li>
                                    <li class="mb-2">Klik tombol <strong>"Reset"</strong> berwarna merah.</li>
                                    <li class="mb-2">Konfirmasi tindakan pada dialog yang muncul.</li>
                                </ol>
                            </div>
                            <div class="tab-pane fade" id="v-pills-aktivasi" role="tabpanel">
                                <h6 class="fw-bold mb-3 text-primary">Status Aktivasi Akun</h6>
                                <p class="text-muted small">Terdapat tiga indikator utama pada tabel:</p>
                                <ul class="list-unstyled small text-muted">
                                    <li class="mb-2"><span class="badge bg-primary me-2">Siswa</span> Akun standar untuk akses modul belajar.</li>
                                    <li class="mb-2"><span class="badge bg-warning me-2">Belum Pernah Login</span> Akun sudah ada tapi belum diakses oleh siswa.</li>
                                    <li class="mb-2"><i class="bi bi-clock-history me-2"></i> <strong>Akses Terakhir:</strong> Penanda aktivitas terakhir siswa di platform.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 bg-light">
                <button type="button" class="btn btn-dark rounded-pill px-4" data-bs-dismiss="modal">Saya Mengerti</button>
            </div>
        </div>
    </div>
</div>

<style>
    .nav-pills-premium-vertical .nav-link {
        color: var(--p-dark);
        font-weight: 600;
        border-radius: 12px;
        padding: 0.75rem 1rem;
        text-align: left;
        transition: 0.2s;
        border: 1px solid transparent;
    }
    .nav-pills-premium-vertical .nav-link:hover {
        background: rgba(79, 70, 229, 0.05);
    }
    .nav-pills-premium-vertical .nav-link.active {
        background: var(--p-primary);
        color: white;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2);
    }
    .btn-premium-small {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
</style>

<!-- Script untuk tabel datatable -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    (function () {
        'use strict';

        var isInitialized = false;
        var table = null;

        function initCharts() {
            const ctx = document.getElementById('chartAktivasi');
            if (ctx) {
                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Sudah Aktif', 'Belum Aktif'],
                        datasets: [{
                            data: [<?= $total_aktivasi ?>, <?= $total_belum_aktivasi ?>],
                            backgroundColor: ['#10b981', '#ef4444'],
                            borderWidth: 0,
                            hoverOffset: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '75%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    usePointStyle: true,
                                    padding: 20,
                                    font: { size: 11, family: "'Inter', sans-serif" }
                                }
                            }
                        }
                    }
                });
            }
        }

        function initDataTable() {
            if (isInitialized) {
                return;
            }

            if ($.fn.DataTable.isDataTable('#tabel-pengguna')) {
                $('#tabel-pengguna').DataTable().destroy();
            }

            <?php if (!empty($users)): ?>
                table = $('#tabel-pengguna').DataTable({
                    paging: true,
                    pageLength: 25,
                    lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Semua"]],
                    searching: true,
                    info: true,
                    ordering: true,
                    responsive: true,
                    autoWidth: false,
                    stateSave: false,
                    processing: false,
                    serverSide: false,
                    deferRender: true,
                    destroy: false,
                    columnDefs: [
                        { orderable: false, targets: [0<?= $this->session->userdata('level') == 'administrator' ? ', 6' : '' ?>] },
                        { className: "text-center", targets: [0, 3, 4, 5<?= $this->session->userdata('level') == 'administrator' ? ', 6' : '' ?>] }
                    ],
                    order: [[2, 'asc']],
                    language: {
                        search: "Cari:",
                        lengthMenu: "Tampilkan _MENU_ entri",
                        info: "Menampilkan _START_ hingga _END_ dari _TOTAL_ entri",
                        infoEmpty: "Menampilkan 0 hingga 0 dari 0 entri",
                        infoFiltered: "(disaring dari _MAX_ total entri)",
                        paginate: {
                            previous: "<i class='bi bi-chevron-left'></i>",
                            next: "<i class='bi bi-chevron-right'></i>"
                        },
                        emptyTable: "Tidak ada data yang tersedia",
                        zeroRecords: "Tidak ada data yang cocok dengan pencarian"
                    }
                });
            <?php endif; ?>

            isInitialized = true;
        }

        $(document).ready(function () {
            if (typeof $ === 'undefined') {
                console.error('jQuery tidak ditemukan');
                return;
            }

            setTimeout(function () {
                initDataTable();
                initCharts();
            }, 100);

            // Mobile Search Logic
            $('#searchMobile').on('keyup', function() {
                const value = $(this).val().toLowerCase();
                $('#card-list-mobile-pengguna .p-card').filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
                });
            });
        });

        $(window).on('beforeunload', function () {
            if (table && $.fn.DataTable.isDataTable('#tabel-pengguna')) {
                try {
                    table.destroy();
                } catch (e) {
                    // Ignore errors saat destroy
                }
            }
        });
    })();
</script>