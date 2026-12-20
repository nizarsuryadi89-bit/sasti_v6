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

    .p-card {
        background: white;
        border-radius: 20px;
        border: none;
        box-shadow: var(--card-shadow);
        transition: 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 25px -5px rgba(0, 0, 0, 0.1);
    }

    .stat-pill-siswa {
        display: flex;
        align-items: center;
        padding: 1.35rem 1.5rem;
        gap: 1.15rem;
    }

    .stat-icon-siswa {
        width: 54px;
        height: 54px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.6rem;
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
        padding: 1rem 1.1rem;
        border-bottom: 2px solid #e2e8f0;
        text-align: left;
    }

    .table-premium tbody td {
        padding: 0.9rem 1.1rem;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.85rem;
    }

    .table-premium tbody tr:hover {
        background-color: #f8fafc;
    }

    /* Fix Bootstrap 5 scrollable modal when wrapped by <form> */
    .modal-dialog-scrollable .modal-content > form {
        display: flex;
        flex-direction: column;
        max-height: 100%;
        overflow: hidden;
        width: 100%;
    }

    .modal-dialog-scrollable .modal-content > form .modal-header,
    .modal-dialog-scrollable .modal-content > form .modal-footer {
        flex-shrink: 0;
    }

    .modal-dialog-scrollable .modal-content > form .modal-body {
        overflow-y: auto;
        flex: 1 1 auto;
    }

    .modal-icon-badge {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.22);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        flex-shrink: 0;
    }

    /* Selectable Role Option Cards */
    .role-group-label {
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #64748b;
        display: flex;
        align-items: center;
        gap: 0.35rem;
        margin-bottom: 0.15rem;
    }

    .role-tile {
        display: flex;
        align-items: flex-start;
        gap: 0.65rem;
        padding: 0.7rem 0.85rem;
        border: 1.5px solid #cbd5e1;
        border-radius: 12px;
        background: #ffffff;
        cursor: pointer;
        transition: all 0.15s ease;
        height: 100%;
        user-select: none;
    }

    .role-tile:hover {
        border-color: #818cf8;
        background: #f8fafc;
    }

    .role-tile.is-selected {
        border-color: #4f46e5;
        background: #eef2ff;
        box-shadow: 0 0 0 2px rgba(79, 70, 229, 0.12);
    }

    .role-tile.role-tile-danger {
        border-color: #fecaca;
        background: #fff5f5;
    }

    .role-tile.role-tile-danger:hover {
        border-color: #f87171;
        background: #fef2f2;
    }

    .role-tile.role-tile-danger.is-selected {
        border-color: #dc2626;
        background: #fef2f2;
        box-shadow: 0 0 0 2px rgba(220, 38, 38, 0.14);
    }

    .role-tile .role-checkbox {
        width: 1.15rem;
        height: 1.15rem;
        margin-top: 0.15rem;
        flex-shrink: 0;
        border: 2px solid #94a3b8;
        cursor: pointer;
    }

    .role-tile.is-selected .role-checkbox {
        background-color: #4f46e5;
        border-color: #4f46e5;
    }

    .role-tile.role-tile-danger.is-selected .role-checkbox {
        background-color: #dc2626;
        border-color: #dc2626;
    }

    .role-tile-content {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .role-tile-title {
        font-size: 0.84rem;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.25;
    }

    .role-tile.role-tile-danger .role-tile-title {
        color: #b91c1c;
    }

    .role-tile-desc {
        font-size: 0.71rem;
        color: #64748b;
        line-height: 1.3;
        margin-top: 2px;
    }

    /* Quick filter pills */
    .filter-pill-btn {
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.35rem 0.85rem;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #475569;
        transition: all 0.15s ease;
    }

    .filter-pill-btn:hover {
        background: #f1f5f9;
        color: #0f172a;
    }

    .filter-pill-btn.active {
        background: #4f46e5;
        border-color: #4f46e5;
        color: #ffffff;
    }

    .spinning {
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    .form-switch .form-check-input {
        width: 2.85em;
        height: 1.45em;
        margin-top: 0;
        cursor: pointer;
        border-color: #cbd5e1;
    }

    .form-switch .form-check-input:checked {
        background-color: #10b981;
        border-color: #10b981;
    }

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

    @media (max-width: 768px) {
        .pengguna-body {
            padding: 1rem;
        }
    }
</style>

<?php
$users_list = !empty($users) && is_array($users) ? $users : [];
$guru_list = !empty($guru) && is_array($guru) ? $guru : [];
$total_guru = count($guru_list);
$total_aktivasi = count($users_list);
$active_usernames = array_column($users_list, 'username');
$total_belum_aktivasi = 0;
foreach ($guru_list as $g) {
    if (!in_array($g->guru_nip, $active_usernames, true)) {
        $total_belum_aktivasi++;
    }
}

$is_admin_session = ($this->session->userdata('level') == 'administrator');
$current_username = isset($current_username) ? (string) $current_username : (string) $this->session->userdata('username');
$sarpras_form_token = isset($sarpras_form_token) ? $sarpras_form_token : '';
$sarpras_role_options = isset($sarpras_role_options) && is_array($sarpras_role_options) ? $sarpras_role_options : [];

$default_role_catalog = [
    'administrator' => ['label' => 'Administrator', 'class' => 'danger', 'desc' => 'Akses penuh seluruh sistem & manajemen user'],
    'admin' => ['label' => 'Admin Reguler', 'class' => 'warning', 'desc' => 'Administrasi operasional sekolah'],
    'guru_umum' => ['label' => 'Guru Umum', 'class' => 'primary', 'desc' => 'Akses mengajar, nilai, kuis & presensi'],
    'walikelas' => ['label' => 'Wali Kelas', 'class' => 'success', 'desc' => 'Monitoring & pembinaan siswa per rombel'],
    'kepsek' => ['label' => 'Kepala Sekolah', 'class' => 'dark', 'desc' => 'Ringkasan eksekutif & supervisi sekolah'],
    'wakasek' => ['label' => 'Wakasek', 'class' => 'secondary', 'desc' => 'Koordinasi manajemen bidang wakil kepsek'],
    'wakasek_kesiswaan' => ['label' => 'Wakasek Kesiswaan', 'class' => 'secondary', 'desc' => 'Disiplin, pelanggaran, izin & kesiswaan'],
    'bk' => ['label' => 'Guru BP/BK', 'class' => 'info', 'desc' => 'Bimbingan konseling & penanganan siswa'],
    'pembina' => ['label' => 'Pembina', 'class' => 'info', 'desc' => 'Pembina ekstrakurikuler & kegiatan siswa'],
    'pelatih' => ['label' => 'Pelatih', 'class' => 'secondary', 'desc' => 'Pelatih kegiatan ekstrakurikuler'],
    'perpustakaan' => ['label' => 'Perpustakaan', 'class' => 'primary', 'desc' => 'Pengelola layanan perpustakaan'],
    'master' => ['label' => 'Master Data', 'class' => 'dark', 'desc' => 'Pengelolaan master data sekolah'],
    'operator' => ['label' => 'Operator', 'class' => 'warning', 'desc' => 'Operator administrasi & dapodik'],
    'kantin' => ['label' => 'Kantin', 'class' => 'secondary', 'desc' => 'Pengelola transaksi kantin'],
    'admin_sarpras' => ['label' => 'Admin Sarpras', 'class' => 'primary', 'desc' => 'Kelola penuh master, aset & mutasi sarpras'],
    'petugas_sarpras' => ['label' => 'Petugas Sarpras', 'class' => 'info', 'desc' => 'Input aset baru & update kondisi barang'],
    'viewer_sarpras' => ['label' => 'Viewer Sarpras', 'class' => 'secondary', 'desc' => 'Akses lihat data & laporan sarpras'],
];
$role_badge_map = isset($role_catalog) && is_array($role_catalog) ? array_merge($default_role_catalog, $role_catalog) : $default_role_catalog;

// Susun daftar peran terstruktur (tanpa duplikasi antara peran inti, tbl_hakakases, dan sarpras)
$primary_roles = ['administrator', 'admin', 'guru_umum', 'walikelas'];
$additional_roles = [];
if (!empty($hak_akses_list)) {
    foreach ($hak_akses_list as $hak) {
        $hak_val = strtolower(str_replace([' ', '/'], '_', trim((string) $hak->hak_nama)));
        if ($hak_val === 'guru') {
            $hak_val = 'guru_umum';
        } elseif ($hak_val === 'bp_bk') {
            $hak_val = 'bk';
        } elseif ($hak_val === 'kepala_sekolah') {
            $hak_val = 'kepsek';
        }
        if ($hak_val === '' || in_array($hak_val, $primary_roles, true) || isset($sarpras_role_options[$hak_val])) {
            continue;
        }
        if (!isset($additional_roles[$hak_val])) {
            $meta = isset($role_badge_map[$hak_val])
                ? $role_badge_map[$hak_val]
                : ['label' => ucwords(str_replace('_', ' ', $hak_val)), 'class' => 'secondary', 'desc' => 'Akses khusus ' . trim((string) $hak->hak_nama)];
            $additional_roles[$hak_val] = $meta;
        }
    }
}
?>

<div class="pengguna-body">
    <!-- Header Section -->
    <?php ob_start(); ?>
    <?php if ($is_admin_session): ?>
        <button type="button" class="btn btn-primary shadow-sm fw-bold rounded-pill px-3 me-2 mb-2" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-person-plus-fill me-1"></i> Tambah Pengajar
        </button>
        <button type="button" class="btn btn-outline-danger bg-white shadow-sm fw-bold rounded-pill px-3 me-2 mb-2" data-bs-toggle="modal" data-bs-target="#modalBelumAktif">
            <i class="bi bi-person-exclamation me-1"></i> Belum Punya Akun (<?= $total_belum_aktivasi ?>)
        </button>
        <button type="button" onclick="confirmAktivasiMasal('<?= base_url('user/bulk_aktivasi_guru') ?>')" class="btn btn-success shadow-sm fw-bold rounded-pill px-3 me-2 mb-2 text-white">
            <i class="bi bi-check2-all me-1"></i> Aktivasi Masal
        </button>
    <?php endif; ?>
    <button type="button" id="refresh-data" class="btn btn-secondary shadow-sm fw-bold rounded-pill px-3 me-2 mb-2">
        <i class="bi bi-arrow-clockwise me-1"></i> Refresh
    </button>
    <button type="button" class="btn btn-warning shadow-sm fw-bold rounded-pill px-3 me-2 mb-2 text-white" data-bs-toggle="modal" data-bs-target="#modalTopGuru">
        <i class="bi bi-trophy-fill me-1"></i> Top Aktivitas
    </button>
    <button type="button" class="btn btn-info shadow-sm fw-bold rounded-pill px-3 mb-2 text-white" data-bs-toggle="modal" data-bs-target="#modalSOP">
        <i class="bi bi-info-circle-fill me-1"></i> Panduan
    </button>
    <?php
    $header_actions = ob_get_clean();
    $this->load->view('components/header', [
        'title' => 'Akses Pengguna Guru 👨‍🏫',
        'subtitle' => 'Manajemen kredensial login, status aktivasi, dan pembagian peran akses bagi staf pengajar.',
        'actions' => $header_actions
    ]);
    ?>

    <!-- Statistik Pengguna -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4">
            <div class="p-card stat-card stat-pill-siswa">
                <div class="stat-icon-siswa bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-person-workspace"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.7rem;">Total Tenaga Pengajar</small>
                    <span class="fw-bold fs-4"><?= $total_guru ?> <span class="fs-6 fw-normal text-muted">Guru</span></span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="p-card stat-card stat-pill-siswa">
                <div class="stat-icon-siswa bg-success bg-opacity-10 text-success">
                    <i class="bi bi-shield-check"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.7rem;">Sudah Aktivasi</small>
                    <span class="fw-bold fs-4"><?= $total_aktivasi ?> <span class="fs-6 fw-normal text-muted">Akun</span></span>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="p-card stat-card stat-pill-siswa w-100">
                <div class="stat-icon-siswa bg-danger bg-opacity-10 text-danger">
                    <i class="bi bi-shield-slash"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.7rem;">Belum Aktivasi</small>
                    <span class="fw-bold fs-4"><?= $total_belum_aktivasi ?> <span class="fs-6 fw-normal text-muted">Akun</span></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Directory Section -->
    <div class="p-card table-premium shadow-sm mb-4" style="border-top: 4px solid var(--p-primary);">
        <div class="card-body p-4 border-bottom bg-light bg-opacity-50">
            <div class="row align-items-center g-3 mb-3">
                <div class="col-md-6">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-person-lines-fill me-2 text-primary"></i>
                        Direktori Akses Pengajar
                    </h6>
                </div>
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text border bg-white text-muted" style="border-radius: 12px 0 0 12px;">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" id="search-guru" class="form-control border border-start-0 py-2 shadow-none" placeholder="Cari Nama, NIP, Peran, atau Mata Pelajaran..." style="border-radius: 0 12px 12px 0;">
                    </div>
                </div>
            </div>

            <!-- Quick Filter Pills -->
            <div class="d-flex flex-wrap align-items-center gap-2" id="quick-filter-group">
                <span class="small text-muted fw-semibold me-1"><i class="bi bi-funnel me-1"></i>Filter Cepat:</span>
                <button type="button" class="filter-pill-btn active" data-filter="all">Semua</button>
                <button type="button" class="filter-pill-btn" data-filter="aktif">Aktif</button>
                <button type="button" class="filter-pill-btn" data-filter="nonaktif">Non-aktif</button>
                <button type="button" class="filter-pill-btn" data-filter="role:administrator">Administrator</button>
                <button type="button" class="filter-pill-btn" data-filter="role:walikelas">Wali Kelas</button>
                <button type="button" class="filter-pill-btn" data-filter="role:wakasek">Wakasek</button>
                <button type="button" class="filter-pill-btn" data-filter="role:bk">BP/BK</button>
                <?php if (!empty($sarpras_role_options)): ?>
                    <button type="button" class="filter-pill-btn" data-filter="sarpras">Sarpras</button>
                <?php endif; ?>
            </div>
        </div>

        <!-- Desktop Table -->
        <div class="d-none d-md-block">
            <div class="table-responsive">
                <table id="tabel-pengguna-guru" class="table table-hover mb-0" style="width:100%">
                    <thead>
                        <tr>
                            <th style="width: 50px;" class="text-center">#</th>
                            <th class="text-start">Informasi Pengajar</th>
                            <th class="text-center">Mata Pelajaran</th>
                            <th class="text-center">Akses &amp; Status</th>
                            <th class="text-start">Login Terakhir</th>
                            <th class="text-center">Penggunaan</th>
                            <?php if ($is_admin_session): ?>
                                <th class="text-center" style="width: 155px;">Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($users_list)): ?>
                            <?php $no = 1; foreach ($users_list as $user): ?>
                                <?php
                                $u_username = isset($user->username) ? (string) $user->username : '';
                                $u_nama = isset($user->guru_namalengkap) ? (string) $user->guru_namalengkap : '';
                                $u_mapel = isset($user->guru_mapel) ? (string) $user->guru_mapel : '';
                                $u_aktif = isset($user->aktif) && (int) $user->aktif === 1 ? 1 : 0;
                                $u_roles = !empty($user->roles) && is_array($user->roles) ? $user->roles : [($user->level === 'administrator' ? 'administrator' : 'guru_umum')];
                                $u_last_login = !empty($user->last_login) ? date('d M Y, H:i', strtotime($user->last_login)) . ' WIB' : 'Belum Pernah';
                                $roles_csv = implode(',', $u_roles);
                                ?>
                                <tr class="guru-row"
                                    data-username="<?= html_escape($u_username) ?>"
                                    data-nama="<?= html_escape($u_nama) ?>"
                                    data-mapel="<?= html_escape($u_mapel) ?>"
                                    data-aktif="<?= $u_aktif ?>"
                                    data-roles="<?= html_escape($roles_csv) ?>"
                                    data-lastlogin="<?= html_escape($u_last_login) ?>">
                                    <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                                    <td class="text-start">
                                        <div class="fw-bold text-dark mb-1" style="font-size: 0.9rem;">
                                            <?= html_escape($u_nama) ?>
                                            <?php if ($u_username === $current_username): ?>
                                                <span class="badge bg-primary bg-opacity-10 text-primary ms-1" style="font-size: 0.62rem;">Anda</span>
                                            <?php endif; ?>
                                        </div>
                                        <small class="text-muted font-monospace"><i class="bi bi-person-badge me-1"></i><?= html_escape($u_username) ?></small>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($u_mapel !== ''): ?>
                                            <span class="badge bg-info bg-opacity-10 text-info rounded-pill px-3"><?= html_escape($u_mapel) ?></span>
                                        <?php else: ?>
                                            <span class="text-muted small">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex flex-column align-items-center gap-1 access-cell">
                                            <div class="d-flex flex-wrap justify-content-center gap-1 role-badges-wrap">
                                                <?php foreach ($u_roles as $r):
                                                    $role_info = isset($role_badge_map[$r]) ? $role_badge_map[$r] : ['label' => ucwords(str_replace('_', ' ', $r)), 'class' => 'secondary'];
                                                ?>
                                                    <span class="badge bg-<?= $role_info['class'] ?> bg-opacity-10 text-<?= $role_info['class'] ?> rounded-pill px-2 py-1 text-uppercase role-badge-item" style="font-size: 0.65rem;">
                                                        <?= html_escape($role_info['label']) ?>
                                                    </span>
                                                <?php endforeach; ?>
                                            </div>
                                            <?php if ($u_aktif === 1): ?>
                                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1 account-status-badge" style="font-size: 0.65rem;"><i class="bi bi-check-circle me-1"></i>Aktif</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-1 account-status-badge" style="font-size: 0.65rem;"><i class="bi bi-x-circle me-1"></i>Non-aktif</span>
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
                                            <div class="fw-bold text-primary" style="font-size: 0.9rem;"><?= isset($user->login_count) ? (int) $user->login_count : 0 ?></div>
                                            <small class="text-muted" style="font-size: 0.7rem;">Kali</small>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <?php if ($is_admin_session): ?>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center align-items-center gap-2">
                                                <button type="button"
                                                    class="btn btn-warning btn-sm rounded-3 px-3 fw-semibold text-dark shadow-sm btn-open-edit-akses"
                                                    data-username="<?= html_escape($u_username) ?>">
                                                    <i class="bi bi-shield-lock-fill me-1"></i> Edit
                                                </button>
                                                <div class="form-check form-switch m-0" title="<?= $u_aktif === 1 ? 'Nonaktifkan Akun' : 'Aktifkan Akun' ?>">
                                                    <input class="form-check-input shadow-sm toggle-aktif-checkbox" type="checkbox" role="switch"
                                                        data-username="<?= html_escape($u_username) ?>"
                                                        <?= $u_aktif === 1 ? 'checked' : '' ?>
                                                        <?= $u_username === $current_username ? 'disabled title="Tidak dapat menonaktifkan akun sendiri"' : '' ?>>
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
                <?php if (!empty($users_list)): ?>
                    <?php $no = 1; foreach ($users_list as $user): ?>
                        <?php
                        $u_username = isset($user->username) ? (string) $user->username : '';
                        $u_nama = isset($user->guru_namalengkap) ? (string) $user->guru_namalengkap : '';
                        $u_mapel = isset($user->guru_mapel) ? (string) $user->guru_mapel : '';
                        $u_aktif = isset($user->aktif) && (int) $user->aktif === 1 ? 1 : 0;
                        $u_roles = !empty($user->roles) && is_array($user->roles) ? $user->roles : [($user->level === 'administrator' ? 'administrator' : 'guru_umum')];
                        $u_last_login = !empty($user->last_login) ? date('d M Y, H:i', strtotime($user->last_login)) . ' WIB' : 'Belum Pernah';
                        $roles_csv = implode(',', $u_roles);
                        ?>
                        <div class="p-card mb-3 border bg-white shadow-none guru-mobile-card"
                            style="border-radius: 16px;"
                            data-username="<?= html_escape($u_username) ?>"
                            data-nama="<?= html_escape($u_nama) ?>"
                            data-mapel="<?= html_escape($u_mapel) ?>"
                            data-aktif="<?= $u_aktif ?>"
                            data-roles="<?= html_escape($roles_csv) ?>"
                            data-lastlogin="<?= html_escape($u_last_login) ?>">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge bg-dark bg-opacity-10 text-dark rounded-pill px-3">#<?= $no++ ?></span>
                                    <div class="d-flex flex-column align-items-end gap-1 access-cell">
                                        <div class="d-flex flex-wrap justify-content-end gap-1 role-badges-wrap" style="max-width: 190px;">
                                            <?php foreach ($u_roles as $r):
                                                $role_info = isset($role_badge_map[$r]) ? $role_badge_map[$r] : ['label' => ucwords(str_replace('_', ' ', $r)), 'class' => 'secondary'];
                                            ?>
                                                <span class="badge bg-<?= $role_info['class'] ?> bg-opacity-10 text-<?= $role_info['class'] ?> rounded-pill px-2 text-uppercase role-badge-item" style="font-size: 0.6rem;">
                                                    <?= html_escape($role_info['label']) ?>
                                                </span>
                                            <?php endforeach; ?>
                                        </div>
                                        <?php if ($u_aktif === 1): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 account-status-badge" style="font-size: 0.65rem;"><i class="bi bi-check-circle me-1"></i>Aktif</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 account-status-badge" style="font-size: 0.65rem;"><i class="bi bi-x-circle me-1"></i>Non-aktif</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <h6 class="fw-bold text-dark mb-1"><?= html_escape($u_nama) ?></h6>
                                <div class="d-flex flex-wrap gap-2 mb-3">
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 font-monospace"><?= html_escape($u_username) ?></span>
                                    <?php if ($u_mapel !== ''): ?>
                                        <span class="badge bg-info bg-opacity-10 text-info rounded-pill px-3" style="font-size: 0.68rem;"><?= html_escape($u_mapel) ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="bg-light rounded-3 p-3 mb-3 d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="text-muted d-block mb-1" style="font-size: 0.7rem;">Login Terakhir</small>
                                        <div class="fw-bold <?= !empty($user->last_login) ? 'text-dark' : 'text-warning' ?>" style="font-size: 0.8rem;">
                                            <i class="bi <?= !empty($user->last_login) ? 'bi-clock-history' : 'bi-exclamation-triangle' ?> me-1"></i> <?= html_escape($u_last_login) ?>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <small class="text-muted d-block mb-1" style="font-size: 0.7rem;">Penggunaan</small>
                                        <div class="fw-bold text-primary" style="font-size: 0.8rem;">
                                            <i class="bi bi-bar-chart-fill me-1"></i> <?= isset($user->login_count) ? (int) $user->login_count : 0 ?> Kali
                                        </div>
                                    </div>
                                </div>
                                <?php if ($is_admin_session): ?>
                                    <div class="d-flex align-items-center justify-content-between pt-2 border-top">
                                        <button type="button" class="btn btn-warning rounded-3 fw-bold text-dark shadow-sm px-4 btn-open-edit-akses" data-username="<?= html_escape($u_username) ?>">
                                            <i class="bi bi-shield-lock-fill me-1"></i> Edit Akses
                                        </button>
                                        <div class="d-flex align-items-center gap-2">
                                            <small class="fw-bold text-muted mobile-status-text"><?= $u_aktif === 1 ? 'Aktif' : 'Non-aktif' ?></small>
                                            <div class="form-check form-switch m-0">
                                                <input class="form-check-input shadow-sm toggle-aktif-checkbox" type="checkbox" role="switch"
                                                    data-username="<?= html_escape($u_username) ?>"
                                                    <?= $u_aktif === 1 ? 'checked' : '' ?>
                                                    <?= $u_username === $current_username ? 'disabled' : '' ?>>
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

<!-- SINGLE REUSABLE MODAL: Edit Keamanan & Hak Akses Guru -->
<?php if ($is_admin_session): ?>
<div class="modal fade" id="modalEditAksesGuru" tabindex="-1" aria-labelledby="modalEditAksesGuruLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 22px; overflow: hidden;">
            <form id="formEditAksesGuru" action="<?= base_url('user/update_guru') ?>" method="post">
                <input type="hidden" name="sarpras_form_token" value="<?= html_escape($sarpras_form_token) ?>">
                <input type="hidden" name="username" id="edit_username" value="">

                <div class="modal-header border-0 px-4 py-3" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white;">
                    <div class="d-flex align-items-center gap-3">
                        <div class="modal-icon-badge">
                            <i class="bi bi-shield-lock-fill"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold mb-0" id="modalEditAksesGuruLabel">Atur Keamanan &amp; Hak Akses</h5>
                            <div class="d-flex flex-wrap align-items-center gap-2 mt-1 small" style="color: rgba(255,255,255,0.92);">
                                <span class="fw-semibold" id="edit_nama_label">-</span>
                                <span>&bull;</span>
                                <span class="font-monospace" id="edit_nip_label">-</span>
                                <span class="badge bg-dark bg-opacity-25 text-white rounded-pill" id="edit_mapel_badge" style="display: none;"></span>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-4">
                    <div id="edit_self_alert" class="alert alert-info border-0 rounded-4 py-2 px-3 small mb-3" style="display: none;">
                        <i class="bi bi-info-circle-fill me-1"></i> Anda sedang mengedit akun Anda sendiri. Peran <strong>Administrator</strong> dan status <strong>Aktif</strong> dikunci agar akses Anda tidak terputus.
                    </div>

                    <div id="edit_admin_warning" class="alert alert-danger border-0 rounded-4 py-2 px-3 small mb-3" style="display: none;">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i> <strong>Perhatian:</strong> Peran <b>Administrator (Full Access)</b> memberi akses penuh ke seluruh data, pengaturan sistem, dan manajemen user.
                    </div>

                    <!-- Section: Peran -->
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label fw-bold text-dark mb-0">Pembagian Hak Akses / Peran</label>
                        <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1" id="edit_role_counter">0 peran dipilih</span>
                    </div>

                    <div class="row g-2 mb-4" id="edit_roles_grid">
                        <!-- Group 1: Akses Utama -->
                        <div class="col-12">
                            <div class="role-group-label"><i class="bi bi-star-fill text-warning"></i> Akses Utama &amp; Administrasi</div>
                        </div>

                        <?php foreach ($primary_roles as $r_key):
                            $meta = $role_badge_map[$r_key];
                            $is_super = ($r_key === 'administrator');
                        ?>
                            <div class="<?= $is_super ? 'col-12' : 'col-12 col-sm-4' ?>">
                                <label class="role-tile <?= $is_super ? 'role-tile-danger' : '' ?>" for="edit_role_<?= html_escape($r_key) ?>">
                                    <input class="form-check-input role-checkbox" type="checkbox" name="roles[]"
                                        id="edit_role_<?= html_escape($r_key) ?>" value="<?= html_escape($r_key) ?>">
                                    <span class="role-tile-content">
                                        <span class="role-tile-title">
                                            <?= html_escape($is_super ? 'Administrator (Full Access)' : $meta['label']) ?>
                                        </span>
                                        <span class="role-tile-desc"><?= html_escape($meta['desc']) ?></span>
                                    </span>
                                </label>
                            </div>
                        <?php endforeach; ?>

                        <!-- Group 2: Struktural & Tugas Tambahan -->
                        <?php if (!empty($additional_roles)): ?>
                            <div class="col-12 mt-2">
                                <div class="role-group-label"><i class="bi bi-diagram-3-fill text-secondary"></i> Struktural &amp; Tugas Tambahan</div>
                            </div>
                            <?php foreach ($additional_roles as $r_key => $meta): ?>
                                <div class="col-12 col-sm-6 col-md-4">
                                    <label class="role-tile" for="edit_role_<?= html_escape($r_key) ?>">
                                        <input class="form-check-input role-checkbox" type="checkbox" name="roles[]"
                                            id="edit_role_<?= html_escape($r_key) ?>" value="<?= html_escape($r_key) ?>">
                                        <span class="role-tile-content">
                                            <span class="role-tile-title"><?= html_escape($meta['label']) ?></span>
                                            <span class="role-tile-desc"><?= html_escape($meta['desc']) ?></span>
                                        </span>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>

                        <!-- Group 3: Sarpras -->
                        <?php if (!empty($sarpras_role_options) && is_file(VIEWPATH . 'sarpras/partials/role_options.php')): ?>
                            <?php $this->load->view('sarpras/partials/role_options', [
                                'sarpras_role_options' => $sarpras_role_options,
                                'sarpras_selected_roles' => [],
                                'sarpras_role_prefix' => 'edit-sarpras'
                            ]); ?>
                        <?php endif; ?>
                    </div>

                    <!-- Section: Status & Password side-by-side -->
                    <div class="row g-3">
                        <div class="col-12 col-md-5">
                            <div class="p-3 bg-light border rounded-4 h-100 d-flex flex-column justify-content-center">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <label class="fw-bold text-dark d-block mb-0" for="edit_aktif_switch" style="cursor: pointer;">Status Akun</label>
                                        <small class="text-muted" id="edit_aktif_desc">Akun aktif &amp; dapat login</small>
                                    </div>
                                    <div class="form-check form-switch m-0">
                                        <input class="form-check-input" type="checkbox" role="switch" name="aktif" id="edit_aktif_switch" value="1">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-md-7">
                            <div class="p-3 bg-light border rounded-4 h-100">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label for="edit_reset_password" class="form-label fw-bold text-dark mb-0 small">Ubah Password (Opsional)</label>
                                    <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none fw-semibold" id="btn_fill_default_pw" style="font-size: 0.74rem;">
                                        <i class="bi bi-magic me-1"></i>Set Default (patasjuara)
                                    </button>
                                </div>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-key-fill text-muted"></i></span>
                                    <input type="password" class="form-control border-start-0 border-end-0 shadow-none" name="reset_password" id="edit_reset_password" placeholder="Kosongkan jika tidak diubah (min. 6 karakter)" autocomplete="new-password">
                                    <button type="button" class="btn btn-outline-secondary bg-white border-start-0" id="btn_toggle_edit_pw" title="Tampilkan / Sembunyikan Password">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-top px-4 py-3 bg-light d-flex justify-content-between align-items-center">
                    <small class="text-muted d-none d-sm-inline"><i class="bi bi-clock-history me-1"></i>Login terakhir: <strong id="edit_lastlogin_label">-</strong></small>
                    <div class="d-flex gap-2 ms-auto">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-semibold" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning rounded-pill px-4 fw-bold text-dark shadow-sm" id="btn_submit_edit_akses">
                            <i class="bi bi-check-circle-fill me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Guru Belum Aktif -->
<div class="modal fade" id="modalBelumAktif" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 22px; overflow: hidden;">
            <div class="modal-header border-0 px-4 py-3" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
                <div class="d-flex align-items-center gap-3">
                    <div class="modal-icon-badge">
                        <i class="bi bi-shield-exclamation"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0">Guru Belum Aktivasi</h5>
                        <small style="color: rgba(255,255,255,0.85);">Daftar pengajar yang belum memiliki akun akses</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <?php if ($total_belum_aktivasi > 0): ?>
                    <div class="alert alert-success bg-success bg-opacity-10 border-0 rounded-4 mb-4 d-flex flex-wrap align-items-center gap-3">
                        <i class="bi bi-info-circle-fill fs-4 text-success"></i>
                        <div class="flex-grow-1">
                            <h6 class="fw-bold mb-1">Aktivasi Masal Tersedia</h6>
                            <p class="mb-0 small text-success">Aktifkan semua akun guru sekaligus dengan password default <strong>patasjuara</strong>.</p>
                        </div>
                        <a href="<?= base_url('user/bulk_aktivasi_guru') ?>" class="btn btn-success rounded-pill fw-bold px-4">Aktivasi Semua</a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0">Nama Guru</th>
                                    <th class="border-0">NIP</th>
                                    <th class="border-0">Mapel</th>
                                    <th class="border-0 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($guru_list as $g):
                                    if (!in_array($g->guru_nip, $active_usernames, true)):
                                ?>
                                    <tr>
                                        <td class="fw-bold"><?= html_escape($g->guru_namalengkap) ?></td>
                                        <td class="font-monospace small"><?= html_escape($g->guru_nip) ?></td>
                                        <td><span class="badge bg-info bg-opacity-10 text-info px-3"><?= html_escape($g->guru_mapel) ?></span></td>
                                        <td class="text-center">
                                            <form action="<?= base_url('user/aktivasi_guru') ?>" method="post" class="d-inline">
                                                <input type="hidden" name="nip" value="<?= html_escape($g->guru_nip) ?>">
                                                <button type="submit" class="btn btn-success btn-sm rounded-pill px-3">Aktifkan</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endif; endforeach; ?>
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
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 22px; overflow: hidden;">
            <form action="<?= base_url('user/simpan_guru') ?>" method="post">
                <input type="hidden" name="sarpras_form_token" value="<?= html_escape($sarpras_form_token) ?>">
                <div class="modal-header border-0 px-4 py-3" style="background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); color: white;">
                    <div class="d-flex align-items-center gap-3">
                        <div class="modal-icon-badge">
                            <i class="bi bi-person-plus-fill"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold mb-0">Registrasi Pengajar Baru</h5>
                            <small style="color: rgba(255,255,255,0.85);">Input data guru &amp; buat akun akses sekaligus</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark small">NIP / Username</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-card-text"></i></span>
                                <input type="text" name="nip" class="form-control" placeholder="Masukkan NIP..." required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark small">Nama Lengkap</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                                <input type="text" name="nama" class="form-control" placeholder="Masukkan Nama Lengkap..." required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark small">Mata Pelajaran</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-book"></i></span>
                                <input type="text" name="mapel" class="form-control" placeholder="Contoh: Matematika, Bahasa Inggris...">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark small">Password Akses (min. 6 karakter)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-key"></i></span>
                                <input type="password" name="password" class="form-control" placeholder="Buat password login..." minlength="6" required>
                            </div>
                        </div>
                    </div>

                    <label class="form-label fw-bold text-dark mb-2">Pilih Peran / Akses</label>
                    <div class="row g-2" id="add_roles_grid">
                        <div class="col-12">
                            <div class="role-group-label"><i class="bi bi-star-fill text-warning"></i> Akses Utama &amp; Administrasi</div>
                        </div>
                        <?php foreach ($primary_roles as $r_key):
                            $meta = $role_badge_map[$r_key];
                            $is_super = ($r_key === 'administrator');
                            $is_default_checked = ($r_key === 'guru_umum');
                        ?>
                            <div class="<?= $is_super ? 'col-12' : 'col-12 col-sm-4' ?>">
                                <label class="role-tile <?= $is_super ? 'role-tile-danger' : '' ?> <?= $is_default_checked ? 'is-selected' : '' ?>" for="add_role_<?= html_escape($r_key) ?>">
                                    <input class="form-check-input role-checkbox" type="checkbox" name="roles[]"
                                        id="add_role_<?= html_escape($r_key) ?>" value="<?= html_escape($r_key) ?>"
                                        <?= $is_default_checked ? 'checked' : '' ?>>
                                    <span class="role-tile-content">
                                        <span class="role-tile-title"><?= html_escape($is_super ? 'Administrator (Full Access)' : $meta['label']) ?></span>
                                        <span class="role-tile-desc"><?= html_escape($meta['desc']) ?></span>
                                    </span>
                                </label>
                            </div>
                        <?php endforeach; ?>

                        <?php if (!empty($additional_roles)): ?>
                            <div class="col-12 mt-2">
                                <div class="role-group-label"><i class="bi bi-diagram-3-fill text-secondary"></i> Struktural &amp; Tugas Tambahan</div>
                            </div>
                            <?php foreach ($additional_roles as $r_key => $meta): ?>
                                <div class="col-12 col-sm-6 col-md-4">
                                    <label class="role-tile" for="add_role_<?= html_escape($r_key) ?>">
                                        <input class="form-check-input role-checkbox" type="checkbox" name="roles[]"
                                            id="add_role_<?= html_escape($r_key) ?>" value="<?= html_escape($r_key) ?>">
                                        <span class="role-tile-content">
                                            <span class="role-tile-title"><?= html_escape($meta['label']) ?></span>
                                            <span class="role-tile-desc"><?= html_escape($meta['desc']) ?></span>
                                        </span>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>

                        <?php if (!empty($sarpras_role_options) && is_file(VIEWPATH . 'sarpras/partials/role_options.php')): ?>
                            <?php $this->load->view('sarpras/partials/role_options', [
                                'sarpras_role_options' => $sarpras_role_options,
                                'sarpras_selected_roles' => [],
                                'sarpras_role_prefix' => 'add-sarpras'
                            ]); ?>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="modal-footer border-top px-4 py-3 bg-light">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-semibold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                        <i class="bi bi-check-circle-fill me-1"></i> Simpan Pengajar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Modal SOP Panduan -->
<div class="modal fade" id="modalSOP" tabindex="-1" aria-labelledby="modalSOPLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 22px; overflow: hidden;">
            <div class="modal-header border-0 px-4 py-3" style="background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); color: white;">
                <div class="d-flex align-items-center gap-3">
                    <div class="modal-icon-badge">
                        <i class="bi bi-journal-check"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="modalSOPLabel">SOP Manajemen Akun Guru</h5>
                        <small style="color: rgba(255,255,255,0.85);">Panduan Operasional Pengguna</small>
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
                                <p class="text-muted small">Halaman ini digunakan oleh Administrator untuk mengelola peran akses, aktivasi akun, serta mereset password guru secara aman.</p>
                                <ul class="list-unstyled small mb-0">
                                    <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i> <strong>Filter Cepat:</strong> Saring daftar guru berdasarkan status aktif atau peran tertentu.</li>
                                    <li class="mb-2"><i class="bi bi-info-circle text-primary me-2"></i> <strong>Simpan Instan:</strong> Perubahan hak akses disimpan tanpa menghilangkan posisi pencarian tabel.</li>
                                </ul>
                            </div>
                            <div class="tab-pane fade" id="v-pills-edit" role="tabpanel">
                                <h6 class="fw-bold mb-3 text-primary">Langkah Update Data</h6>
                                <ol class="small text-muted ps-3 mb-0">
                                    <li class="mb-2">Klik tombol <strong>Edit</strong> pada baris guru yang diinginkan.</li>
                                    <li class="mb-2">Centang kartu peran yang sesuai (guru dapat memiliki lebih dari satu peran).</li>
                                    <li class="mb-2">Atur switch status aktif atau masukkan password baru (opsional, minimal 6 karakter).</li>
                                    <li class="mb-2">Klik <strong>Simpan Perubahan</strong>.</li>
                                </ol>
                            </div>
                            <div class="tab-pane fade" id="v-pills-access" role="tabpanel">
                                <h6 class="fw-bold mb-3 text-primary">Pengaturan Level Hak Akses</h6>
                                <div class="bg-light p-3 rounded-4 mb-3">
                                    <div class="d-flex gap-2 mb-1">
                                        <span class="badge bg-primary px-2">Guru Umum</span>
                                        <span class="small text-dark fw-bold">Akses Dasar Pengajar</span>
                                    </div>
                                    <p class="small text-muted mb-0">Akses standar pengajar; dapat dikombinasikan dengan Wali Kelas, Wakasek, BP/BK, Pembina, maupun Sarpras.</p>
                                </div>
                                <div class="bg-light p-3 rounded-4">
                                    <div class="d-flex gap-2 mb-1">
                                        <span class="badge bg-danger px-2">Administrator</span>
                                        <span class="small text-dark fw-bold">Akses Penuh</span>
                                    </div>
                                    <p class="small text-muted mb-0">Akses penuh manajemen user, konfigurasi sekolah, dan seluruh modul SASTI.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 p-3 bg-light justify-content-center">
                <button type="button" class="btn btn-dark rounded-pill px-5 fw-bold" data-bs-dismiss="modal">Paham &amp; Mengerti</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Top Aktivitas Guru -->
<div class="modal fade" id="modalTopGuru" tabindex="-1" aria-labelledby="modalTopGuruLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 22px; overflow: hidden;">
            <div class="modal-header border-0 px-4 py-3" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white;">
                <div class="d-flex align-items-center gap-3">
                    <div class="modal-icon-badge">
                        <i class="bi bi-trophy-fill"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-white mb-0" id="modalTopGuruLabel">Top Aktivitas Guru</h5>
                        <div class="small" style="color: rgba(255,255,255,0.85);">Guru yang paling sering login dan aktif di sistem.</div>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 bg-light">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-white text-muted small text-uppercase">
                            <tr>
                                <th class="text-center py-3" style="width: 60px;">Rank</th>
                                <th class="py-3">Guru</th>
                                <th class="text-center py-3">Mata Pelajaran</th>
                                <th class="text-center py-3">Jumlah Login</th>
                                <th class="text-end py-3 pe-4">Login Terakhir</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($top_guru)): ?>
                                <?php $rank = 1; foreach ($top_guru as $tg): ?>
                                    <tr class="bg-white <?= ($rank <= 3) ? 'fw-bold' : '' ?>">
                                        <td class="text-center py-3">
                                            <?php if ($rank == 1): ?>
                                                <div class="d-inline-flex align-items-center justify-content-center bg-warning bg-opacity-25 text-warning rounded-circle" style="width: 32px; height: 32px;"><i class="bi bi-trophy-fill"></i></div>
                                            <?php elseif ($rank == 2): ?>
                                                <div class="d-inline-flex align-items-center justify-content-center bg-secondary bg-opacity-25 text-secondary rounded-circle" style="width: 32px; height: 32px;"><i class="bi bi-award-fill"></i></div>
                                            <?php elseif ($rank == 3): ?>
                                                <div class="d-inline-flex align-items-center justify-content-center bg-danger bg-opacity-10 text-danger rounded-circle" style="width: 32px; height: 32px;"><i class="bi bi-award-fill"></i></div>
                                            <?php else: ?>
                                                <span class="text-muted fw-bold"><?= $rank ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="py-3">
                                            <div class="text-dark"><?= html_escape($tg->guru_namalengkap ?? ($tg->nama ?? '')) ?></div>
                                            <div class="small text-muted font-monospace"><?= html_escape($tg->username) ?></div>
                                        </td>
                                        <td class="text-center py-3">
                                            <?php if (!empty($tg->guru_mapel)): ?>
                                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill px-3">
                                                    <?= html_escape($tg->guru_mapel) ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted small">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center py-3">
                                            <span class="fs-5 text-dark"><?= number_format((int) $tg->login_count) ?></span>
                                            <span class="small text-muted ms-1">kali</span>
                                        </td>
                                        <td class="text-end py-3 pe-4 text-muted small">
                                            <?= !empty($tg->last_login) ? date('d M Y', strtotime($tg->last_login)) . '<br>' . date('H:i', strtotime($tg->last_login)) . ' WIB' : 'Belum pernah' ?>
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

<script>
(function() {
    'use strict';

    var currentUsername = <?= json_encode($current_username) ?>;
    var isAdmin = <?= $is_admin_session ? 'true' : 'false' ?>;
    var sarprasRoleKeys = <?= json_encode(array_keys($sarpras_role_options)) ?>;
    var activeFilter = 'all';
    var table = null;
    var editModalInstance = null;

    function escapeHtml(str) {
        return $('<div>').text(str == null ? '' : String(str)).html();
    }

    function syncTileStyles($container) {
        $container.find('.role-checkbox').each(function() {
            $(this).closest('.role-tile').toggleClass('is-selected', this.checked);
        });
    }

    function updateEditRoleSummary() {
        var $grid = $('#edit_roles_grid');
        var checkedCount = $grid.find('.role-checkbox:checked').length;
        $('#edit_role_counter').text(checkedCount + ' peran dipilih');
        var isSuperChecked = $('#edit_role_administrator').is(':checked');
        $('#edit_admin_warning').toggle(isSuperChecked);
    }

    function updateAktifDesc() {
        var on = $('#edit_aktif_switch').is(':checked');
        $('#edit_aktif_desc')
            .text(on ? 'Akun aktif & dapat login' : 'Akun non-aktif (login diblokir)')
            .toggleClass('text-success', on)
            .toggleClass('text-danger', !on)
            .removeClass('text-muted');
    }

    function findDesktopRow(username) {
        return $('#tabel-pengguna-guru tbody tr.guru-row').filter(function() {
            return $(this).attr('data-username') === username;
        }).first();
    }

    function findMobileCard(username) {
        return $('#card-list-mobile-pengguna-guru .guru-mobile-card').filter(function() {
            return $(this).attr('data-username') === username;
        }).first();
    }

    function buildRoleBadgesHtml(roleItems, isMobile) {
        var fontSize = isMobile ? '0.6rem' : '0.65rem';
        var pyClass = isMobile ? '' : ' py-1';
        return roleItems.map(function(item) {
            return '<span class="badge bg-' + escapeHtml(item.class) + ' bg-opacity-10 text-' + escapeHtml(item.class) +
                ' rounded-pill px-2' + pyClass + ' text-uppercase role-badge-item" style="font-size: ' + fontSize + ';">' +
                escapeHtml(item.label) + '</span>';
        }).join('');
    }

    function buildStatusBadgeHtml(isAktif) {
        if (isAktif) {
            return '<span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1 account-status-badge" style="font-size: 0.65rem;"><i class="bi bi-check-circle me-1"></i>Aktif</span>';
        }
        return '<span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-1 account-status-badge" style="font-size: 0.65rem;"><i class="bi bi-x-circle me-1"></i>Non-aktif</span>';
    }

    function applyStatusToDom(username, isAktif) {
        var $tr = findDesktopRow(username);
        var $card = findMobileCard(username);
        var aktifStr = isAktif ? '1' : '0';

        if ($tr.length) {
            $tr.attr('data-aktif', aktifStr);
            var $cell = $tr.find('.access-cell');
            $cell.find('.account-status-badge').remove();
            $cell.append(buildStatusBadgeHtml(isAktif));
            $tr.find('.toggle-aktif-checkbox').prop('checked', isAktif);
            if (table) {
                table.row($tr).invalidate('dom');
            }
        }
        if ($card.length) {
            $card.attr('data-aktif', aktifStr);
            var $mCell = $card.find('.access-cell');
            $mCell.find('.account-status-badge').remove();
            $mCell.append(buildStatusBadgeHtml(isAktif));
            $card.find('.mobile-status-text').text(isAktif ? 'Aktif' : 'Non-aktif');
            $card.find('.toggle-aktif-checkbox').prop('checked', isAktif);
        }
    }

    function applyFullUserUpdateToDom(userData) {
        var username = userData.username;
        var isAktif = parseInt(userData.aktif, 10) === 1;
        var rolesCsv = (userData.roles || []).join(',');
        var $tr = findDesktopRow(username);
        var $card = findMobileCard(username);

        if ($tr.length) {
            $tr.attr('data-roles', rolesCsv);
            $tr.attr('data-aktif', isAktif ? '1' : '0');
            $tr.find('.role-badges-wrap').html(buildRoleBadgesHtml(userData.role_items || [], false));
            var $cell = $tr.find('.access-cell');
            $cell.find('.account-status-badge').remove();
            $cell.append(buildStatusBadgeHtml(isAktif));
            $tr.find('.toggle-aktif-checkbox').prop('checked', isAktif);
            if (table) {
                table.row($tr).invalidate('dom').draw(false);
            }
        }
        if ($card.length) {
            $card.attr('data-roles', rolesCsv);
            $card.attr('data-aktif', isAktif ? '1' : '0');
            $card.find('.role-badges-wrap').html(buildRoleBadgesHtml(userData.role_items || [], true));
            var $mCell = $card.find('.access-cell');
            $mCell.find('.account-status-badge').remove();
            $mCell.append(buildStatusBadgeHtml(isAktif));
            $card.find('.mobile-status-text').text(isAktif ? 'Aktif' : 'Non-aktif');
            $card.find('.toggle-aktif-checkbox').prop('checked', isAktif);
        }
    }

    function rowMatchesFilter(aktifVal, rolesArr) {
        if (activeFilter === 'all') return true;
        if (activeFilter === 'aktif') return aktifVal === '1';
        if (activeFilter === 'nonaktif') return aktifVal === '0';
        if (activeFilter === 'sarpras') {
            return rolesArr.some(function(r) { return sarprasRoleKeys.indexOf(r) !== -1; });
        }
        if (activeFilter.indexOf('role:') === 0) {
            var target = activeFilter.slice(5);
            if (target === 'wakasek') {
                return rolesArr.indexOf('wakasek') !== -1 || rolesArr.indexOf('wakasek_kesiswaan') !== -1;
            }
            return rolesArr.indexOf(target) !== -1;
        }
        return true;
    }

    function filterMobileCards() {
        var q = ($('#search-guru').val() || '').toLowerCase();
        $('#card-list-mobile-pengguna-guru .guru-mobile-card').each(function() {
            var $el = $(this);
            var textMatch = $el.text().toLowerCase().indexOf(q) > -1;
            var aktifVal = String($el.attr('data-aktif') || '0');
            var rolesArr = String($el.attr('data-roles') || '').split(',').filter(Boolean);
            $el.toggle(textMatch && rowMatchesFilter(aktifVal, rolesArr));
        });
    }

    function initDataTable() {
        if ($.fn.DataTable.isDataTable('#tabel-pengguna-guru')) {
            $('#tabel-pengguna-guru').DataTable().destroy();
        }

        $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
            if (settings.nTable.id !== 'tabel-pengguna-guru') return true;
            var rowNode = settings.aoData[dataIndex] ? settings.aoData[dataIndex].nTr : null;
            if (!rowNode) return true;
            var aktifVal = String(rowNode.getAttribute('data-aktif') || '0');
            var rolesArr = String(rowNode.getAttribute('data-roles') || '').split(',').filter(Boolean);
            return rowMatchesFilter(aktifVal, rolesArr);
        });

        var nonOrderableTargets = isAdmin ? [0, 6] : [0];
        var centerTargets = isAdmin ? [0, 2, 3, 5, 6] : [0, 2, 3, 5];

        table = $('#tabel-pengguna-guru').DataTable({
            paging: true,
            pageLength: 25,
            lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Semua"]],
            searching: true,
            info: true,
            ordering: true,
            responsive: false,
            autoWidth: false,
            deferRender: false,
            dom: '<"d-flex justify-content-between align-items-center px-4 py-3"l>rt<"d-flex flex-wrap justify-content-between align-items-center px-4 py-3 gap-2"ip>',
            columnDefs: [
                { orderable: false, targets: nonOrderableTargets },
                { className: "text-center", targets: centerTargets }
            ],
            order: [[1, 'asc']],
            language: {
                lengthMenu: "Tampilkan _MENU_ entri",
                info: "Menampilkan _START_ hingga _END_ dari _TOTAL_ entri",
                infoEmpty: "Menampilkan 0 hingga 0 dari 0 entri",
                infoFiltered: "(disaring dari _MAX_ total entri)",
                paginate: {
                    previous: "<i class='bi bi-chevron-left'></i>",
                    next: "<i class='bi bi-chevron-right'></i>"
                },
                emptyTable: "Tidak ada data yang tersedia",
                zeroRecords: "Tidak ada data yang cocok dengan pencarian / filter"
            }
        });
    }

    function openEditModal(username) {
        var $source = findDesktopRow(username);
        if (!$source.length) {
            $source = findMobileCard(username);
        }
        if (!$source.length) return;

        var nama = $source.attr('data-nama') || username;
        var mapel = $source.attr('data-mapel') || '';
        var aktif = String($source.attr('data-aktif') || '0') === '1';
        var roles = String($source.attr('data-roles') || '').split(',').filter(Boolean);
        var lastLogin = $source.attr('data-lastlogin') || 'Belum Pernah';
        var isSelf = (username === currentUsername);

        $('#edit_username').val(username);
        $('#edit_nama_label').text(nama);
        $('#edit_nip_label').text(username);
        $('#edit_lastlogin_label').text(lastLogin);
        if (mapel) {
            $('#edit_mapel_badge').text(mapel).show();
        } else {
            $('#edit_mapel_badge').hide();
        }

        var $grid = $('#edit_roles_grid');
        $grid.find('.role-checkbox').each(function() {
            var val = $(this).val();
            $(this).prop('checked', roles.indexOf(val) !== -1);
            $(this).prop('disabled', false);
        });

        $('#edit_aktif_switch').prop('checked', aktif).prop('disabled', false);
        $('#edit_reset_password').val('').attr('type', 'password');
        $('#btn_toggle_edit_pw i').removeClass('bi-eye-slash').addClass('bi-eye');

        // Self-lockout UI guard (tetap mengirim nilai via hidden input jika disabled)
        $('#formEditAksesGuru .self-lock-hidden').remove();
        if (isSelf) {
            $('#edit_self_alert').show();
            $('#edit_aktif_switch').prop('checked', true).prop('disabled', true);
            $('#formEditAksesGuru').append('<input type="hidden" class="self-lock-hidden" name="aktif" value="1">');
            if (roles.indexOf('administrator') !== -1) {
                $('#edit_role_administrator').prop('checked', true).prop('disabled', true);
                $('#formEditAksesGuru').append('<input type="hidden" class="self-lock-hidden" name="roles[]" value="administrator">');
            }
        } else {
            $('#edit_self_alert').hide();
        }

        syncTileStyles($grid);
        updateEditRoleSummary();
        updateAktifDesc();

        var modalEl = document.getElementById('modalEditAksesGuru');
        if (modalEl) {
            editModalInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
            editModalInstance.show();
        }
    }

    window.confirmAktivasiMasal = function(url) {
        Swal.fire({
            title: 'Konfirmasi Aktivasi Masal',
            text: "Sistem akan mengaktifkan akun guru yang non-aktif dan membuatkan akun baru (password: patasjuara) untuk guru yang belum memiliki akun. Lanjutkan?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#10b981',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Lanjutkan!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then(function(result) {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Memproses...',
                    text: 'Mohon tunggu sebentar',
                    allowOutsideClick: false,
                    didOpen: function() { Swal.showLoading(); }
                });
                window.location.href = url;
            }
        });
    };

    $(document).ready(function() {
        initDataTable();

        // Delegated click: open reusable Edit modal (works on DataTables pagination & mobile)
        $(document).on('click', '.btn-open-edit-akses', function() {
            var username = $(this).attr('data-username');
            if (username) openEditModal(username);
        });

        // Visual feedback on role checkboxes (both Edit & Tambah modal)
        $(document).on('change', '.role-checkbox', function() {
            var $grid = $(this).closest('#edit_roles_grid, #add_roles_grid');
            syncTileStyles($grid);
            if ($grid.attr('id') === 'edit_roles_grid') {
                updateEditRoleSummary();
            }
        });

        $('#edit_aktif_switch').on('change', updateAktifDesc);

        $('#btn_toggle_edit_pw').on('click', function() {
            var $inp = $('#edit_reset_password');
            var show = $inp.attr('type') === 'password';
            $inp.attr('type', show ? 'text' : 'password');
            $(this).find('i').toggleClass('bi-eye', !show).toggleClass('bi-eye-slash', show);
        });

        $('#btn_fill_default_pw').on('click', function() {
            $('#edit_reset_password').val('patasjuara').attr('type', 'text').focus();
            $('#btn_toggle_edit_pw i').removeClass('bi-eye').addClass('bi-eye-slash');
        });

        // AJAX submit for Edit Akses Guru
        $('#formEditAksesGuru').on('submit', function(e) {
            e.preventDefault();
            var $form = $(this);
            var pwVal = $('#edit_reset_password').val() || '';
            if (pwVal !== '' && pwVal.length < 6) {
                Swal.fire('Validasi', 'Password baru minimal terdiri dari 6 karakter.', 'warning');
                return;
            }

            var $btn = $('#btn_submit_edit_akses');
            var origHtml = $btn.html();
            $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...');

            $.ajax({
                url: $form.attr('action'),
                type: 'POST',
                data: $form.serialize(),
                dataType: 'json',
                success: function(res) {
                    if (res && res.success) {
                        if (res.user) {
                            applyFullUserUpdateToDom(res.user);
                        }
                        if (editModalInstance) {
                            editModalInstance.hide();
                        }
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: res.message || 'Hak akses guru berhasil diperbarui.',
                            timer: 1800,
                            showConfirmButton: false
                        });
                    } else {
                        Swal.fire('Gagal!', (res && res.message) ? res.message : 'Gagal memperbarui akun guru.', 'error');
                    }
                },
                error: function(xhr) {
                    var msg = 'Terjadi kesalahan saat menyimpan perubahan.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    Swal.fire('Gagal!', msg, 'error');
                },
                complete: function() {
                    $btn.prop('disabled', false).html(origHtml);
                }
            });
        });

        // Delegated toggle aktif switch (works across DataTables pages & preserves role badges!)
        $(document).on('change', '.toggle-aktif-checkbox', function() {
            var el = this;
            var username = $(el).attr('data-username');
            var isEnable = el.checked;
            var originalState = !isEnable;
            var actionText = isEnable ? 'Aktifkan' : 'Nonaktifkan';

            Swal.fire({
                title: actionText + ' Akun?',
                text: isEnable
                    ? 'Akun ini akan diaktifkan dan guru dapat login kembali.'
                    : 'Akun ini akan dinonaktifkan dan guru tidak dapat login.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: isEnable ? '#10b981' : '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, ' + actionText,
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then(function(result) {
                if (!result.isConfirmed) {
                    el.checked = originalState;
                    return;
                }
                $.ajax({
                    url: '<?= base_url('user/toggle_aktif_guru_ajax') ?>',
                    type: 'POST',
                    data: { username: username, status: isEnable ? '1' : '0' },
                    dataType: 'json',
                    success: function(response) {
                        if (response && response.success) {
                            applyStatusToDom(username, isEnable);
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: response.message,
                                timer: 1400,
                                showConfirmButton: false
                            });
                        } else {
                            el.checked = originalState;
                            Swal.fire('Gagal!', (response && response.message) ? response.message : 'Gagal mengubah status.', 'error');
                        }
                    },
                    error: function(xhr) {
                        el.checked = originalState;
                        var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Terjadi kesalahan jaringan.';
                        Swal.fire('Error!', msg, 'error');
                    }
                });
            });
        });

        // Search input
        $('#search-guru').on('keyup input', function() {
            if (table) table.search(this.value).draw();
            filterMobileCards();
        });

        // Quick filter pills
        $('#quick-filter-group').on('click', '.filter-pill-btn', function() {
            $('#quick-filter-group .filter-pill-btn').removeClass('active');
            $(this).addClass('active');
            activeFilter = $(this).attr('data-filter') || 'all';
            if (table) table.draw();
            filterMobileCards();
        });

        // Refresh button
        $('#refresh-data').on('click', function() {
            var $btn = $(this);
            $btn.find('i').addClass('spinning');
            $btn.prop('disabled', true);
            setTimeout(function() { window.location.reload(); }, 400);
        });
    });
})();
</script>
