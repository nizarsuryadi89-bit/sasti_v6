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
        background: #f1f5f9;
        color: #475569;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.7rem;
        letter-spacing: 0.05em;
        padding: 1rem 1.25rem;
        border-bottom: 2px solid #e2e8f0;
        text-align: left;
    }
    .table-premium tbody td {
        padding: 1rem 1.25rem;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.85rem;
    }
    .table-premium tbody tr:hover {
        background-color: #f8fafc;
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

    .search-pill {
        border-radius: 18px;
        padding: 0.8rem 1.5rem;
        border: 1px solid #e2e8f0;
        transition: 0.3s;
        font-size: 0.95rem;
    }

    .search-pill:focus {
        border-color: var(--p-primary);
        box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
    }

    .spinning {
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        from {
            transform: rotate(0deg);
        }

        to {
            transform: rotate(360deg);
        }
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
    
    /* Modern Toggle Switch Override */
    .form-switch .form-check-input {
        width: 3em;
        height: 1.5em;
        margin-top: 0;
        cursor: pointer;
    }
    .form-switch .form-check-input:checked {
        background-color: #10b981;
        border-color: #10b981;
    }
</style>

<div class="pengguna-body">
    <?php
    $total_guru = !empty($guru) ? count($guru) : 0;
    $total_aktivasi = !empty($users) ? count($users) : 0;
    $active_usernames = array_column(is_array($users) ? $users : [], 'username'); $total_belum_aktivasi = 0; if(!empty($guru)) { foreach($guru as $g) { if(!in_array($g->guru_nip, $active_usernames)) { $total_belum_aktivasi++; } } }
    ?>
    <!-- Header Section -->
    <?php
    ob_start();
    ?>
    <button type="button" class="btn btn-secondary shadow-sm fw-bold rounded-pill px-3 me-2 mb-2" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="bi bi-person-plus-fill me-1"></i> Tambah Pengajar Baru
    </button>
    <button type="button" class="btn btn-secondary shadow-sm fw-bold rounded-pill px-3 me-2 mb-2" data-bs-toggle="modal" data-bs-target="#modalBelumAktif">
        <i class="bi bi-person-exclamation me-1"></i> Belum Punya Akun (<?= $total_belum_aktivasi ?>)
    </button>
    <button type="button" onclick="confirmAktivasiMasal('<?= base_url('user/bulk_aktivasi_guru') ?>')" class="btn btn-success shadow-sm fw-bold rounded-pill px-3 me-2 mb-2 text-white">
        <i class="bi bi-check2-all me-1"></i> Aktivasi Masal (Semua)
    </button>
    <button type="button" id="refresh-data" class="btn btn-secondary shadow-sm fw-bold rounded-pill px-3 me-2 mb-2">
        <i class="bi bi-arrow-clockwise me-1"></i> Refresh Data
    </button>
    <button type="button" class="btn btn-warning shadow-sm fw-bold rounded-pill px-3 me-2 mb-2 text-white" data-bs-toggle="modal" data-bs-target="#modalTopGuru">
        <i class="bi bi-trophy-fill me-1"></i> Top Aktivitas
    </button>
    <button type="button" class="btn btn-info shadow-sm fw-bold rounded-pill px-3 mb-2 text-white" data-bs-toggle="modal" data-bs-target="#modalSOP">
        <i class="bi bi-info-circle-fill me-1"></i> Panduan SOP
    </button>
    <?php
    $header_actions = ob_get_clean();

    $this->load->view('components/header', [
        'title' => 'Akses Pengguna Guru 👨‍🏫',
        'subtitle' => 'Manajemen kredensial login, status aktivasi, dan level akses bagi staf pengajar.',
        'actions' => $header_actions
    ]);
    ?>

    <!-- Modal Guru Belum Aktif -->
    <div class="modal fade" id="modalBelumAktif" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
                <div class="modal-header border-0 p-4" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-20 rounded-3 p-2 me-3">
                            <i class="bi bi-shield-exclamation fs-4"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold mb-0">Guru Belum Aktivasi</h5>
                            <small class="text-white-50">Daftar pengajar yang belum memiliki akun akses</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <?php if($total_belum_aktivasi > 0): ?>
                        <div class="alert alert-success bg-success bg-opacity-10 border-0 rounded-4 mb-4 d-flex align-items-center">
                            <i class="bi bi-info-circle-fill me-3 fs-4 text-success"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Aktivasi Masal Tersedia</h6>
                                <p class="mb-0 small text-success">Anda dapat mengaktifkan semua akun guru sekaligus dengan password default <strong>patasjuara</strong>.</p>
                            </div>
                            <a href="<?= base_url('user/bulk_aktivasi_guru') ?>" class="btn btn-success rounded-pill ms-auto fw-bold px-4">Aktivasi Semua</a>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="border-0">Nama Guru</th>
                                        <th class="border-0">NIP</th>
                                        <th class="border-0">Mapel</th>
                                        <th class="border-0 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $active_usernames = array_column($users, 'username');
                                    foreach($guru as $g): 
                                        if(!in_array($g->guru_nip, $active_usernames)):
                                    ?>
                                        <tr>
                                            <td class="fw-bold"><?= $g->guru_namalengkap ?></td>
                                            <td><?= $g->guru_nip ?></td>
                                            <td><span class="badge bg-info bg-opacity-10 text-info px-3"><?= $g->guru_mapel ?></span></td>
                                            <td class="text-center">
                                                <form action="<?= base_url('user/aktivasi_guru') ?>" method="post" class="d-inline">
                                                    <input type="hidden" name="nip" value="<?= $g->guru_nip ?>">
                                                    <button type="submit" class="btn btn-success btn-sm rounded-pill px-3">Aktifkan</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php 
                                        endif;
                                    endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="bi bi-check-circle-fill fs-1 text-success opacity-25"></i>
                            <p class="mt-3 fw-bold text-muted">Semua guru sudah memiliki akun aktif.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Guru -->
    <div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
                <form action="<?= base_url('user/simpan_guru') ?>" method="post">
                    <input type="hidden" name="sarpras_form_token" value="<?= html_escape($sarpras_form_token) ?>">
                    <div class="modal-header border-0 p-4" style="background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); color: white;">
                        <div class="d-flex align-items-center">
                            <div class="bg-white bg-opacity-20 rounded-3 p-2 me-3">
                                <i class="bi bi-person-plus-fill fs-4"></i>
                            </div>
                            <div>
                                <h5 class="modal-title fw-bold mb-0">Registrasi Pengajar Baru</h5>
                                <small class="text-white-50">Input data guru & buat akun akses</small>
                            </div>
                        </div>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-bold text-dark">NIP / Username</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="bi bi-card-text"></i></span>
                                    <input type="text" name="nip" class="form-control border-0 bg-light" placeholder="Masukkan NIP..." required>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold text-dark">Nama Lengkap</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="bi bi-person"></i></span>
                                    <input type="text" name="nama" class="form-control border-0 bg-light" placeholder="Masukkan Nama Lengkap..." required>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold text-dark">Mata Pelajaran</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="bi bi-book"></i></span>
                                    <input type="text" name="mapel" class="form-control border-0 bg-light" placeholder="Contoh: Matematika, Bahasa Inggris...">
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold text-dark">Password Akses</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="bi bi-key"></i></span>
                                    <input type="password" name="password" class="form-control border-0 bg-light" placeholder="Buat password login..." required>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold text-dark">Pilih Peran / Akses</label>
                                <div class="row g-2">
                                    <?php 
                                    // Manual additions for system-critical roles that might not be in tbl_hakakases
                                    $critical_roles = [
                                        'administrator' => 'Administrator (Full Access)',
                                        'admin' => 'Admin Reguler',
                                        'walikelas' => 'Wali Kelas'
                                    ];
                                    foreach ($critical_roles as $val => $label):
                                    ?>
                                    <div class="<?= $val == 'administrator' ? 'col-12' : 'col-6' ?>">
                                        <div class="form-check p-card bg-white border p-2 rounded-3" style="box-shadow: none;">
                                            <input class="form-check-input ms-0 me-2" type="checkbox" name="roles[]" id="add_role_<?= $val ?>" value="<?= $val ?>" <?= $val == 'guru_umum' ? 'checked' : '' ?> style="cursor: pointer;">
                                            <label class="form-check-label small fw-bold <?= $val == 'administrator' ? 'text-danger' : 'text-dark' ?>" for="add_role_<?= $val ?>" style="cursor: pointer;"><?= $label ?></label>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                    
                                    <!-- Dynamic roles from tbl_hakakases -->
                                    <?php if(isset($hak_akses_list)): foreach ($hak_akses_list as $hak): 
                                        // Handle special cases to map them to the existing system logic
                                        $hak_val = strtolower(str_replace([' ', '/'], '_', $hak->hak_nama));
                                        if ($hak_val == 'guru') $hak_val = 'guru_umum';
                                        if ($hak_val == 'bp_bk') $hak_val = 'bk';
                                        if ($hak_val == 'kepala_sekolah') $hak_val = 'kepsek';
                                        if (isset($sarpras_role_options[$hak_val])) continue;
                                    ?>
                                    <div class="col-6">
                                        <div class="form-check p-card bg-white border p-2 rounded-3" style="box-shadow: none;">
                                            <input class="form-check-input ms-0 me-2" type="checkbox" name="roles[]" id="add_role_<?= $hak_val ?>" value="<?= $hak_val ?>" <?= $hak_val == 'guru_umum' ? 'checked' : '' ?> style="cursor: pointer;">
                                            <label class="form-check-label small fw-bold text-dark" for="add_role_<?= $hak_val ?>" style="cursor: pointer;"><?= $hak->hak_nama ?></label>
                                        </div>
                                    </div>
                                    <?php endforeach; endif; ?>
                                    <?php $this->load->view('sarpras/partials/role_options', [
                                        'sarpras_role_options' => $sarpras_role_options,
                                        'sarpras_selected_roles' => [],
                                        'sarpras_role_prefix' => 'add-sarpras'
                                    ]); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-4 bg-light">
                        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                            <i class="bi bi-check-circle-fill me-1"></i> Simpan Pengajar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Statistik Pengguna -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4">
            <div class="p-card stat-pill-siswa">
                <div class="stat-icon-siswa bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-person-workspace"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.7rem;">Total Tenaga
                        Pengajar</small>
                    <span class="fw-bold fs-4"><?= $total_guru ?> <span
                            class="fs-6 fw-normal text-muted">Guru</span></span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="p-card stat-pill-siswa">
                <div class="stat-icon-siswa bg-success bg-opacity-10 text-success">
                    <i class="bi bi-shield-check"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.7rem;">Sudah
                        Aktivasi</small>
                    <span class="fw-bold fs-4"><?= $total_aktivasi ?> <span
                            class="fs-6 fw-normal text-muted">Akun</span></span>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4 d-none d-md-flex">
            <div class="p-card stat-pill-siswa w-100">
                <div class="stat-icon-siswa bg-danger bg-opacity-10 text-danger">
                    <i class="bi bi-shield-slash"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.7rem;">Belum
                        Aktivasi</small>
                    <span class="fw-bold fs-4"><?= $total_belum_aktivasi ?> <span
                            class="fs-6 fw-normal text-muted">Akun</span></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Directory Section -->
    <div class="p-card table-premium shadow-sm mb-4" style="border-top: 4px solid var(--p-primary);">
        <div class="card-body p-4 border-bottom bg-light bg-opacity-50">
            <div class="row align-items-center g-3">
                <div class="col-md-6">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-person-lines-fill me-2 text-primary"></i>
                        Direktori Akses Pengajar
                    </h6>
                </div>
                <div class="col-md-6">
                    <div class="input-group search-input-wrapper">
                        <span class="input-group-text border-0 ps-3 bg-white" style="border-radius: 12px 0 0 12px;">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text" id="search-guru" class="form-control border-0 py-2 shadow-none" placeholder="Cari Nama, NIP, atau Mata Pelajaran..." style="border-radius: 0 12px 12px 0;">
                    </div>
                </div>
            </div>
        </div>

        <div class="d-none d-md-block">
            <div class="table-responsive">
                <table id="tabel-pengguna-guru" class="table table-hover mb-0" style="width:100%">
                    <thead>
                        <tr>
                            <th style="width: 50px;" class="text-center">#</th>
                            <th class="text-start">Informasi Pengajar</th>
                            <th class="text-center">Mata Pelajaran</th>
                            <th class="text-center">Akses & Status</th>
                            <th class="text-start">Login Terakhir</th>
                            <th class="text-center">Penggunaan</th>
                            <?php if ($this->session->userdata('level') == 'administrator'): ?>
                                    <th class="text-center" style="width: 100px;">Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($users)): ?>
                                <?php $no = 1;
                                foreach ($users as $user): ?>
                                        <tr>
                                            <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                                            <td class="text-start">
                                                <div class="fw-bold text-dark mb-1" style="font-size: 0.9rem;"><?= htmlspecialchars(isset($user->guru_namalengkap) ? $user->guru_namalengkap : '') ?></div>
                                                <small class="text-muted"><i class="bi bi-person-badge me-1"></i><?= htmlspecialchars(isset($user->username) ? $user->username : '') ?></small>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-info bg-opacity-10 text-info rounded-pill px-3"><?= htmlspecialchars(isset($user->guru_mapel) ? $user->guru_mapel : '') ?></span>
                                            </td>
                                            <td class="text-center">
                                                <div class="d-flex flex-column align-items-center gap-1">
                                                    <?php
                                                    $role_badge_map = [
                                                        'administrator' => ['label' => 'Administrator', 'class' => 'danger'],
                                                        'admin' => ['label' => 'Admin', 'class' => 'warning'],
                                                        'kepsek' => ['label' => 'Kepsek', 'class' => 'dark'],
                                                        'wakasek' => ['label' => 'Wakasek', 'class' => 'secondary'],
                                                        'walikelas' => ['label' => 'Wali Kelas', 'class' => 'success'],
                                                        'bk' => ['label' => 'Guru BK', 'class' => 'info'],
                                                        'guru_umum' => ['label' => 'Guru', 'class' => 'primary']
                                                    ];
                                                    if(!empty($user->roles)):
                                                        foreach($user->roles as $r):
                                                            $role_info = isset($role_badge_map[$r]) ? $role_badge_map[$r] : ['label' => strtoupper($r), 'class' => 'secondary'];
                                                    ?>
                                                            <span class="badge bg-<?= $role_info['class'] ?> bg-opacity-10 text-<?= $role_info['class'] ?> rounded-pill px-2 py-1 text-uppercase mb-1" style="font-size: 0.65rem;">
                                                                <?= htmlspecialchars($role_info['label']) ?>
                                                            </span>
                                                    <?php 
                                                        endforeach;
                                                    endif; 
                                                    ?>
                                                    <?php if(isset($user->aktif) && $user->aktif == 1): ?>
                                                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1" style="font-size: 0.65rem;"><i class="bi bi-check-circle me-1"></i>Aktif</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-1" style="font-size: 0.65rem;"><i class="bi bi-x-circle me-1"></i>Non-aktif</span>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            <td class="text-start">
                                                <?php if (!empty($user->last_login)): ?>
                                                    <div class="fw-semibold text-dark" style="font-size: 0.8rem;">
                                                        <i class="bi bi-clock-history text-muted me-1"></i> <?= date('d M Y', strtotime($user->last_login)) ?>
                                                    </div>
                                                    <small class="text-muted" style="font-size: 0.7rem;"><?= date('H:i', strtotime($user->last_login)) ?> WIB</small>
                                                <?php else: ?>
                                                    <span class="text-warning fw-bold" style="font-size: 0.8rem;"><i class="bi bi-exclamation-triangle-fill me-1"></i> Belum Pernah</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <?php if (!empty($user->last_login)): ?>
                                                    <div class="fw-bold text-primary" style="font-size: 0.9rem;"><?= isset($user->login_count) ? $user->login_count : 0 ?></div>
                                                    <small class="text-muted" style="font-size: 0.7rem;">Kali</small>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <?php if ($this->session->userdata('level') == 'administrator'): ?>
                                                <td class="text-center">
                                                    <div class="d-flex justify-content-center align-items-center gap-3">
                                                        <button type="button" class="btn btn-warning btn-sm rounded-3 px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalUpdate<?= isset($user->username) ? $user->username : '' ?>">
                                                            <i class="bi bi-shield-lock-fill me-1"></i> Edit
                                                        </button>
                                                        <div class="form-check form-switch m-0" title="<?= isset($user->aktif) && $user->aktif == 1 ? 'Nonaktifkan Akun' : 'Aktifkan Akun' ?>">
                                                            <input class="form-check-input shadow-sm toggle-aktif-checkbox" type="checkbox" role="switch" 
                                                                   data-username="<?= isset($user->username) ? $user->username : '' ?>"
                                                                   <?= isset($user->aktif) && $user->aktif == 1 ? 'checked' : '' ?>
                                                                   onchange="confirmToggleAktif(this, '<?= isset($user->username) ? $user->username : '' ?>')">
                                                        </div>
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

        <!-- Mobile View -->
        <div class="d-md-none p-3">
            <div id="card-list-mobile-pengguna-guru">
                <?php if (!empty($users)): ?>
                        <?php $no = 1;
                        foreach ($users as $user): ?>
                                <div class="p-card mb-3 border bg-white shadow-none" style="border-radius: 16px;">
                                    <div class="card-body p-3">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <span class="badge bg-dark bg-opacity-10 text-dark rounded-pill px-3">#<?= $no++ ?></span>
                                            <div class="d-flex flex-column align-items-end gap-1">
                                                <div class="d-flex flex-wrap justify-content-end gap-1" style="max-width: 150px;">
                                                    <?php
                                                    if(!empty($user->roles)):
                                                        foreach($user->roles as $r):
                                                            $role_info = isset($role_badge_map[$r]) ? $role_badge_map[$r] : ['label' => strtoupper($r), 'class' => 'secondary'];
                                                    ?>
                                                            <span class="badge bg-<?= $role_info['class'] ?> bg-opacity-10 text-<?= $role_info['class'] ?> rounded-pill px-2 text-uppercase" style="font-size: 0.6rem;">
                                                                <?= htmlspecialchars($role_info['label']) ?>
                                                            </span>
                                                    <?php 
                                                        endforeach;
                                                    endif; 
                                                    ?>
                                                </div>
                                                <?php if(isset($user->aktif) && $user->aktif == 1): ?>
                                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2" style="font-size: 0.65rem;"><i class="bi bi-check-circle me-1"></i>Aktif</span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2" style="font-size: 0.65rem;"><i class="bi bi-x-circle me-1"></i>Non-aktif</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <h6 class="fw-bold text-dark mb-1"><?= htmlspecialchars(isset($user->guru_namalengkap) ? $user->guru_namalengkap : '') ?></h6>
                                        <div class="d-flex gap-2 mb-3">
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3"><?= htmlspecialchars(isset($user->username) ? $user->username : '') ?></span>
                                            <span class="badge bg-info bg-opacity-10 text-info rounded-pill px-3 text-uppercase" style="font-size: 0.65rem;"><?= htmlspecialchars(isset($user->guru_mapel) ? $user->guru_mapel : '') ?></span>
                                        </div>
                                        <div class="bg-light rounded-3 p-3 mb-3 d-flex justify-content-between align-items-center">
                                            <div>
                                                <small class="text-muted d-block mb-1" style="font-size: 0.7rem;">Login Terakhir</small>
                                                <?php if (!empty($user->last_login)): ?>
                                                        <div class="fw-bold text-dark" style="font-size: 0.8rem;">
                                                            <i class="bi bi-clock-history me-1"></i> <?= date('d M Y, H:i', strtotime($user->last_login)) ?>
                                                        </div>
                                                <?php else: ?>
                                                        <div class="text-warning fw-bold" style="font-size: 0.8rem;">
                                                            <i class="bi bi-exclamation-triangle me-1"></i> Belum pernah
                                                        </div>
                                                <?php endif; ?>
                                            </div>
                                            <div class="text-end">
                                                <small class="text-muted d-block mb-1" style="font-size: 0.7rem;">Penggunaan</small>
                                                <div class="fw-bold text-primary" style="font-size: 0.8rem;">
                                                    <i class="bi bi-bar-chart-fill me-1"></i> <?= isset($user->login_count) ? $user->login_count : 0 ?> Kali
                                                </div>
                                            </div>
                                        </div>
                                        <?php if ($this->session->userdata('level') == 'administrator'): ?>
                                                <div class="d-flex align-items-center justify-content-between mt-3 pt-3 border-top">
                                                    <button type="button" class="btn btn-warning rounded-3 fw-bold shadow-sm px-4" data-bs-toggle="modal" data-bs-target="#modalUpdate<?= $user->username ?>">
                                                        <i class="bi bi-shield-lock-fill me-1"></i> Edit
                                                    </button>
                                                    
                                                    <div class="d-flex align-items-center gap-2">
                                                        <small class="fw-bold text-muted status-text-<?= isset($user->username) ? $user->username : '' ?>"><?= isset($user->aktif) && $user->aktif == 1 ? 'Aktif' : 'Non-aktif' ?></small>
                                                        <div class="form-check form-switch m-0">
                                                            <input class="form-check-input shadow-sm toggle-aktif-checkbox" type="checkbox" role="switch" 
                                                                   data-username="<?= isset($user->username) ? $user->username : '' ?>"
                                                                   <?= isset($user->aktif) && $user->aktif == 1 ? 'checked' : '' ?>
                                                                   onchange="confirmToggleAktif(this, '<?= isset($user->username) ? $user->username : '' ?>')">
                                                        </div>
                                                    </div>
                                                </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                        <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal Update Data Pengguna Guru -->
<?php if (!empty($users)): ?>
        <?php foreach ($users as $user): ?>
            <div class="modal fade" id="modalUpdate<?= $user->username ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
                        <form action="<?= base_url('user/update_guru') ?>" method="post">
                            <input type="hidden" name="sarpras_form_token" value="<?= html_escape($sarpras_form_token) ?>">
                            <div class="modal-header border-0 p-4" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white;">
                                <div class="d-flex align-items-center">
                                    <div class="bg-white bg-opacity-20 rounded-3 p-2 me-3">
                                        <i class="bi bi-shield-lock-fill fs-4"></i>
                                    </div>
                                    <div>
                                        <h5 class="modal-title fw-bold mb-0">Atur Keamanan Akun</h5>
                                        <small class="text-white-50"><?= htmlspecialchars(isset($user->guru_namalengkap) ? $user->guru_namalengkap : '') ?></small>
                                    </div>
                                </div>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-4">
                                <input type="hidden" name="username" value="<?= htmlspecialchars($user->username) ?>">
                        
                                <div class="mb-4">
                                    <label class="form-label fw-bold text-dark">Pembagian Hak Akses / Peran</label>
                                    <div class="row g-2">
                                        <?php 
                                        // Manual additions for system-critical roles that might not be in tbl_hakakases
                                        $critical_roles = [
                                            'administrator' => 'Administrator (Full Access)',
                                            'admin' => 'Admin Reguler',
                                            'walikelas' => 'Wali Kelas'
                                        ];
                                        foreach ($critical_roles as $val => $label):
                                        ?>
                                        <div class="<?= $val == 'administrator' ? 'col-12' : 'col-6' ?>">
                                            <div class="form-check p-card bg-light border-0 p-3 rounded-4" style="cursor: pointer; box-shadow: none;">
                                                <input class="form-check-input ms-0 me-2" type="checkbox" name="roles[]" id="role_<?= $val ?><?= $user->username ?>" value="<?= $val ?>" <?= in_array($val, $user->roles) ? 'checked' : '' ?> style="cursor: pointer;">
                                                <label class="form-check-label fw-bold <?= $val == 'administrator' ? 'text-danger' : 'text-dark' ?>" for="role_<?= $val ?><?= $user->username ?>" style="cursor: pointer;"><?= $label ?></label>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>

                                        <!-- Dynamic roles from tbl_hakakases -->
                                        <?php if(isset($hak_akses_list)): foreach ($hak_akses_list as $hak): 
                                            // Handle special cases to map them to the existing system logic
                                            $hak_val = strtolower(str_replace([' ', '/'], '_', $hak->hak_nama));
                                            if ($hak_val == 'guru') $hak_val = 'guru_umum';
                                            if ($hak_val == 'bp_bk') $hak_val = 'bk';
                                            if ($hak_val == 'kepala_sekolah') $hak_val = 'kepsek';
                                        if (isset($sarpras_role_options[$hak_val])) continue;
                                        ?>
                                        <div class="col-6">
                                            <div class="form-check p-card bg-light border-0 p-3 rounded-4" style="cursor: pointer; box-shadow: none;">
                                                <input class="form-check-input ms-0 me-2" type="checkbox" name="roles[]" id="role_<?= $hak_val ?><?= $user->username ?>" value="<?= $hak_val ?>" <?= in_array($hak_val, $user->roles) ? 'checked' : '' ?> style="cursor: pointer;">
                                                <label class="form-check-label fw-bold text-dark" for="role_<?= $hak_val ?><?= $user->username ?>" style="cursor: pointer;"><?= $hak->hak_nama ?></label>
                                            </div>
                                        </div>
                                        <?php endforeach; endif; ?>
                                        <?php $this->load->view('sarpras/partials/role_options', [
                                            'sarpras_role_options' => $sarpras_role_options,
                                            'sarpras_selected_roles' => $user->roles,
                                            'sarpras_role_prefix' => 'edit-sarpras-' . (int) $user->id
                                        ]); ?>
                                    </div>
                                </div>

                                <div class="p-card bg-light border-0 p-3 mb-4 rounded-4">
                                    <div class="form-check form-switch d-flex justify-content-between align-items-center p-0">
                                        <label class="fw-bold text-dark m-0" for="aktif<?= $user->username ?>">Status Akun Aktif</label>
                                        <input class="form-check-input ms-0" type="checkbox" name="aktif" id="aktif<?= $user->username ?>" style="width: 3rem; height: 1.5rem;" <?= (int) (isset($user->aktif) ? $user->aktif : 1) ? 'checked' : '' ?>>
                                    </div>
                                </div>

                                <div class="mb-0">
                                    <label for="reset_password<?= $user->username ?>" class="form-label fw-bold text-dark">Ubah Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white border-end-0" style="border-radius: 12px 0 0 12px;">
                                            <i class="bi bi-key-fill text-muted"></i>
                                        </span>
                                        <input type="password" class="form-control border-start-0 ps-0" name="reset_password" id="reset_password<?= $user->username ?>" placeholder="Ketik password baru..." style="border-radius: 0 12px 12px 0;">
                                    </div>
                                    <small class="text-muted d-block mt-2">Biarkan kosong jika tidak ingin mengubah password.</small>
                                </div>
                            </div>
                            <div class="modal-footer border-0 p-4 bg-light">
                                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-warning rounded-pill px-4 fw-bold text-white shadow-sm">
                                    <i class="bi bi-check-circle-fill me-1"></i> Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
<?php endif; ?>

<!-- Modal SOP Panduan -->
<div class="modal fade" id="modalSOP" tabindex="-1" aria-labelledby="modalSOPLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
            <div class="modal-header border-0 p-4" style="background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); color: white;">
                <div class="d-flex align-items-center">
                    <div class="bg-white bg-opacity-20 rounded-3 p-2 me-3">
                        <i class="bi bi-journal-check fs-4"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="modalSOPLabel">SOP Manajemen Akun Guru</h5>
                        <small class="text-white-50">Panduan Operasional Pengguna</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="row g-0">
                    <div class="col-md-4 border-end bg-light p-4">
                        <div class="nav flex-column nav-pills nav-pills-premium-vertical gap-2" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                            <button class="nav-link active" id="v-pills-overview-tab" data-bs-toggle="pill" data-bs-target="#v-pills-overview" type="button" role="tab"><i class="bi bi-grid-fill me-2"></i> Ringkasan</button>
                            <button class="nav-link" id="v-pills-edit-tab" data-bs-toggle="pill" data-bs-target="#v-pills-edit" type="button" role="tab"><i class="bi bi-pencil-square me-2"></i> Edit Akun</button>
                            <button class="nav-link" id="v-pills-access-tab" data-bs-toggle="pill" data-bs-target="#v-pills-access" type="button" role="tab"><i class="bi bi-shield-lock me-2"></i> Hak Akses</button>
                        </div>
                    </div>
                    <div class="col-md-8 p-4">
                        <div class="tab-content" id="v-pills-tabContent">
                            <div class="tab-pane fade show active" id="v-pills-overview" role="tabpanel">
                                <h6 class="fw-bold mb-3 text-primary">Monitoring Guru</h6>
                                <p class="text-muted small">Halaman ini digunakan oleh Administrator untuk memantau status aktivasi akun guru. Anda dapat melihat kapan terakhir kali seorang guru mengakses sistem dan mengelola identitas digital mereka.</p>
                                <ul class="list-unstyled small mb-0">
                                    <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i> <strong>Aktivasi:</strong> Ditandai dengan munculnya tanggal login terakhir.</li>
                                    <li class="mb-2"><i class="bi bi-info-circle text-primary me-2"></i> <strong>Pencarian:</strong> Gunakan kolom cari untuk memfilter berdasarkan mapel atau NIP.</li>
                                </ul>
                            </div>
                            <div class="tab-pane fade" id="v-pills-edit" role="tabpanel">
                                <h6 class="fw-bold mb-3 text-primary">Langkah Update Data</h6>
                                <ol class="small text-muted ps-3 mb-0">
                                    <li class="mb-2">Klik tombol "Edit" pada baris guru yang diinginkan.</li>
                                    <li class="mb-2">Gunakan fitur switch untuk mengaktifkan/menonaktifkan akun secara instan.</li>
                                    <li class="mb-2">Masukkan password baru jika guru yang bersangkutan lupa kredensial mereka.</li>
                                    <li class="mb-2">Klik "Simpan Perubahan" untuk menerapkan update.</li>
                                </ol>
                            </div>
                            <div class="tab-pane fade" id="v-pills-access" role="tabpanel">
                                <h6 class="fw-bold mb-3 text-primary">Pengaturan Level Hak Akses</h6>
                                <p class="text-muted small">Terdapat dua tingkatan keamanan dalam sistem ini:</p>
                                <div class="bg-light p-3 rounded-4 mb-3">
                                    <div class="d-flex gap-2 mb-2">
                                        <span class="badge bg-primary px-2">Guru</span>
                                        <span class="small text-dark fw-bold">Akses Standar</span>
                                    </div>
                                    <p class="small text-muted mb-0">Dapat mengelola nilai, jadwal, dan e-card masing-masing.</p>
                                </div>
                                <div class="bg-light p-3 rounded-4">
                                    <div class="d-flex gap-2 mb-2">
                                        <span class="badge bg-danger px-2">Administrator</span>
                                        <span class="small text-dark fw-bold">Akses Penuh</span>
                                    </div>
                                    <p class="small text-muted mb-0">Dapat mengelola seluruh database, report, dan user management.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 bg-light text-center">
                <button type="button" class="btn btn-dark rounded-pill px-5 fw-bold" data-bs-dismiss="modal">Paham & Mengerti</button>
            </div>
        </div>
    </div>
</div>


<!-- Modal Top Aktivitas Guru -->
<div class="modal fade" id="modalTopGuru" tabindex="-1" aria-labelledby="modalTopGuruLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius: 20px; border: none; overflow: hidden; box-shadow: 0 15px 35px rgba(0,0,0,0.2);">
            <div class="modal-header border-0 bg-gradient" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); padding: 1.5rem 2rem;">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-white text-warning rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 48px; height: 48px; font-size: 1.5rem;">
                        <i class="bi bi-trophy-fill"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-white mb-0" id="modalTopGuruLabel">Top Aktivitas Guru</h5>
                        <div class="text-white-50 small mt-1">Guru yang paling sering login dan aktif di sistem.</div>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 bg-light">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-white text-muted small text-uppercase" style="letter-spacing: 0.5px;">
                            <tr>
                                <th class="text-center py-3" style="width: 60px;">Rank</th>
                                <th class="py-3">Guru</th>
                                <th class="text-center py-3">Mata Pelajaran</th>
                                <th class="text-center py-3">Jumlah Login</th>
                                <th class="text-end py-3 pe-4">Login Terakhir</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($top_guru)): ?>
                                <?php $rank = 1; foreach($top_guru as $tg): ?>
                                <tr class="bg-white <?php if($rank <= 3) echo 'fw-bold'; ?>">
                                    <td class="text-center py-3">
                                        <?php if($rank == 1): ?>
                                            <div class="d-inline-flex align-items-center justify-content-center bg-warning bg-opacity-25 text-warning rounded-circle" style="width: 32px; height: 32px;"><i class="bi bi-trophy-fill"></i></div>
                                        <?php elseif($rank == 2): ?>
                                            <div class="d-inline-flex align-items-center justify-content-center bg-secondary bg-opacity-25 text-secondary rounded-circle" style="width: 32px; height: 32px;"><i class="bi bi-award-fill"></i></div>
                                        <?php elseif($rank == 3): ?>
                                            <div class="d-inline-flex align-items-center justify-content-center bg-danger bg-opacity-10 text-danger rounded-circle" style="width: 32px; height: 32px;" style="color: #cd7f32 !important;"><i class="bi bi-award-fill"></i></div>
                                        <?php else: ?>
                                            <span class="text-muted fw-bold"><?= $rank ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-3">
                                        <div class="text-dark"><?= htmlspecialchars($tg->guru_namalengkap ?? $tg->nama) ?></div>
                                        <div class="small text-muted font-monospace"><?= htmlspecialchars($tg->username) ?></div>
                                    </td>
                                    <td class="text-center py-3">
                                        <?php if(!empty($tg->guru_mapel)): ?>
                                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill px-3">
                                                <?= htmlspecialchars($tg->guru_mapel) ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted small">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center py-3">
                                        <span class="fs-5 text-dark"><?= number_format($tg->login_count) ?></span>
                                        <span class="small text-muted ms-1">kali</span>
                                    </td>
                                    <td class="text-end py-3 pe-4 text-muted small">
                                        <?php 
                                            if(!empty($tg->last_login)) {
                                                echo date('d M Y', strtotime($tg->last_login)) . '<br>' . date('H:i', strtotime($tg->last_login)) . ' WIB';
                                            } else {
                                                echo 'Belum pernah';
                                            }
                                        ?>
                                    </td>
                                </tr>
                                <?php $rank++; endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox-fill fs-1 text-black-50 mb-3 d-block"></i>
                                        Belum ada data login yang tercatat.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer border-0 bg-white justify-content-center py-3">
                <button type="button" class="btn btn-light rounded-pill px-4 shadow-sm" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<style>
    .nav-pills-premium-vertical .nav-link {
        color: var(--p-dark);
        font-weight: 600;
        border-radius: 12px;
        padding: 0.8rem 1.25rem;
        transition: 0.3s;
        border: 1px solid transparent;
        text-align: left;
    }
    .nav-pills-premium-vertical .nav-link:hover {
        background: rgba(79, 70, 229, 0.05);
    }
    .nav-pills-premium-vertical .nav-link.active {
        background: var(--p-primary);
        color: white !important;
        box-shadow: 0 8px 20px -5px rgba(79, 70, 229, 0.4);
    }
</style>

<!-- Script untuk tabel datatable -->
<script>
(function() {
    'use strict';
    
    var isInitialized = false;
    var table = null;
    
    function initDataTable() {
        if (isInitialized) return;
        
        if ($.fn.DataTable.isDataTable('#tabel-pengguna-guru')) {
            $('#tabel-pengguna-guru').DataTable().destroy();
        }
        
        table = $('#tabel-pengguna-guru').DataTable({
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
                { orderable: false, targets: [0<?= $this->session->userdata('level') == 'administrator' ? ', 5' : '' ?>] },
                { className: "text-center", targets: [0, 2, 3, 4, 5<?= $this->session->userdata('level') == 'administrator' ? ', 5' : '' ?>] }
            ],
            order: [[1, 'asc']],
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
        
        isInitialized = true;
    }
    
    window.confirmAktivasiMasal = function(url) {
        Swal.fire({
            title: 'Konfirmasi Aktivasi Masal',
            text: "Sistem akan mendeteksi akun guru yang non-aktif dan mengaktifkannya kembali, serta membuatkan akun baru (password: patasjuara) untuk guru yang belum memiliki akun. Anda yakin?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#10b981',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Lanjutkan!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Tampilkan loading spinner
                Swal.fire({
                    title: 'Memproses...',
                    text: 'Mohon tunggu sebentar',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                window.location.href = url;
            }
        });
    };

    window.confirmToggleAktif = function(element, username) {
        let isEnable = element.checked;
        let actionText = isEnable ? 'Aktifkan' : 'Nonaktifkan';
        let targetStatus = isEnable ? '1' : '0';
        let originalState = !element.checked; // Menyimpan status asli sebelum di-toggle
        
        Swal.fire({
            title: actionText + ' Akun?',
            text: isEnable ? "Akun ini akan diaktifkan dan bisa digunakan untuk login kembali." : "Akun ini akan dinonaktifkan (diblokir) dan guru tidak bisa login.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: isEnable ? '#10b981' : '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, ' + actionText,
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Gunakan AJAX agar tidak mereload halaman (menjaga state pencarian dan paginasi)
                $.ajax({
                    url: '<?= base_url('user/toggle_aktif_guru_ajax') ?>',
                    type: 'POST',
                    data: { username: username, status: targetStatus },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: response.message,
                                timer: 1500,
                                showConfirmButton: false
                            });
                            
                            // Update badge di tabel agar langsung berubah
                            let row = $(element).closest('tr');
                            let badgeContainer = row.find('td:nth-child(4) .d-flex.flex-column');
                            let badgeHtml = isEnable 
                                ? '<span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1 status-badge" style="font-size: 0.65rem;"><i class="bi bi-check-circle me-1"></i>Aktif</span>'
                                : '<span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-1 status-badge" style="font-size: 0.65rem;"><i class="bi bi-x-circle me-1"></i>Non-aktif</span>';
                            
                            badgeContainer.find('.status-badge').remove();
                            // Jika belum ada class status-badge, remove badge spesifik
                            badgeContainer.find('.bg-success').remove();
                            badgeContainer.find('.bg-danger').remove();
                            badgeContainer.append(badgeHtml);
                            
                            // Update text di mobile view
                            $('.status-text-' + username).text(isEnable ? 'Aktif' : 'Non-aktif');
                            
                            // Sinkronkan semua checkbox dengan username yang sama (desktop vs mobile)
                            $('.toggle-aktif-checkbox[data-username="'+username+'"]').prop('checked', isEnable);
                            
                        } else {
                            element.checked = originalState;
                            Swal.fire('Gagal!', response.message, 'error');
                        }
                    },
                    error: function() {
                        element.checked = originalState;
                        Swal.fire('Error!', 'Terjadi kesalahan jaringan.', 'error');
                    }
                });
            } else {
                // Jika batal, kembalikan posisi toggle ke semula
                element.checked = originalState;
            }
        });
    };

    function initSearchHandlers() {
        $('#search-guru').on('keyup', function() {
            if (table) table.search(this.value).draw();
            
            // Mobile Filtering
            const value = this.value.toLowerCase();
            $('#card-list-mobile-pengguna-guru .p-card').filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
            });
        });
    }
    
    function initRefreshHandler() {
        $('#refresh-data').on('click', function() {
            const $btn = $(this);
            const $icon = $btn.find('i');
            $icon.addClass('spinning');
            $btn.prop('disabled', true);
            setTimeout(() => window.location.reload(), 500);
        });
    }
    
    $(document).ready(function() {
        setTimeout(function() {
            initDataTable();
            initSearchHandlers();
            initRefreshHandler();
        }, 100);
    });

    $(window).on('beforeunload', function() {
        if (table && $.fn.DataTable.isDataTable('#tabel-pengguna-guru')) {
            table.destroy();
        }
    });
})();
</script>

