<style>
    :root {
        --gt-primary: #3b82f6;
        --gt-secondary: #64748b;
        --gt-success: #10b981;
        --gt-info: #06b6d4;
        --gt-danger: #ef4444;
        --gt-amber: #f59e0b;
    }

    .pengguna-body {
        background: #f8fafc;
        min-height: 100vh;
        padding: 1.5rem;
        font-family: 'Inter', sans-serif;
    }

    .p-card {
        background: white;
        border-radius: 24px;
        border: none;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
    }

    /* Premium Hero Header */
    .guru-hero {
        background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
        border-radius: 20px;
        padding: 1.25rem 2rem;
        color: white;
        margin-bottom: 1rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 20px -5px rgba(0,0,0,0.15);
    }

    .guru-hero::after {
        content: '';
        position: absolute;
        right: -30px;
        bottom: -30px;
        width: 200px;
        height: 200px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
    }

    .hero-pattern {
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
        opacity: 0.05;
        background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0);
        background-size: 24px 24px;
    }

    /* Stat Cards Premium */
    .stat-premium {
        padding: 1rem 1.25rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        border-radius: 16px;
    }

    .stat-icon-outer {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        flex-shrink: 0;
    }

    /* Search Input Premium */
    .search-wrapper-premium {
        position: relative;
        max-width: 600px;
        margin: 0 auto;
    }

    .search-wrapper-premium i {
        position: absolute;
        left: 1.25rem;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 1.1rem;
    }

    .search-input-premium {
        padding: 0.6rem 1rem 0.6rem 3rem;
        border-radius: 12px;
        border: 2px solid #f1f5f9;
        font-size: 0.95rem;
        font-weight: 500;
        transition: 0.3s;
        background: white;
    }

    .search-input-premium:focus {
        border-color: var(--gt-primary);
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        outline: none;
    }

    /* Table Styling Premium */
    .table-premium {
        width: 100% !important;
        margin-bottom: 0 !important;
    }

    .table-premium thead th {
        background: #f8fafc;
        border-bottom: 2px solid #f1f5f9;
        color: #64748b;
        font-size: 0.75rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        padding: 1.25rem 1.5rem;
    }

    .table-premium tbody td {
        padding: 1rem 1.5rem;
        vertical-align: middle;
        border-bottom: 1px solid #f8fafc;
        color: #1e293b;
        font-size: 0.95rem;
    }

    .table-premium tbody tr:hover {
        background-color: #f1f5f9;
    }

    /* GTK Photo */
    .gtk-avatar {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        object-fit: cover;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        border: 2px solid white;
    }

    .avatar-placeholder {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 1.2rem;
    }

    /* SOP Modal Styling */
    .sop-step {
        display: flex;
        gap: 1.5rem;
        margin-bottom: 2rem;
        position: relative;
    }

    .sop-step:not(:last-child)::after {
        content: '';
        position: absolute;
        left: 17px;
        top: 40px;
        bottom: -20px;
        width: 2px;
        background: #e2e8f0;
    }

    .sop-number {
        width: 36px;
        height: 36px;
        border-radius: 12px;
        background: #1e293b;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        flex-shrink: 0;
        z-index: 1;
    }

    /* Action Buttons */
    .btn-action-premium {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: 0.2s;
        border: none;
    }

    .btn-action-premium:hover {
        transform: translateY(-2px);
        filter: brightness(0.9);
    }

    @media (max-width: 768px) {
        .guru-body { padding: 1rem; }
        .guru-hero { padding: 1.5rem; text-align: center; }
        .stat-premium { padding: 1rem; }
    }

    /* Tab Styling Custom Premium */
    .nav-pills-premium {
        background: #e2e8f0;
        padding: 4px;
        border-radius: 12px;
        display: inline-flex;
        border: none;
    }
    .nav-pills-premium .nav-link {
        color: #475569;
        font-weight: 700;
        font-size: 0.85rem;
        padding: 6px 18px;
        border-radius: 8px;
        border: none;
        transition: 0.2s;
        background: transparent;
    }
    .nav-pills-premium .nav-link:hover {
        color: #0f172a;
    }
    .nav-pills-premium .nav-link.active {
        background: white !important;
        color: var(--gt-primary) !important;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03) !important;
    }
</style>

<?php
if (!function_exists('get_tgl_lahir_from_nip')) {
    function get_tgl_lahir_from_nip($nip, $tgl_lahir_db = null) {
        if (!empty($tgl_lahir_db) && $tgl_lahir_db != '0000-00-00' && $tgl_lahir_db != '1970-01-01') {
            $months = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
            $timestamp = strtotime($tgl_lahir_db);
            return date('d', $timestamp) . ' ' . $months[(int)date('m', $timestamp)] . ' ' . date('Y', $timestamp);
        }
        
        $nip = preg_replace('/[^0-9]/', '', (string)$nip);
        if (strlen($nip) >= 18) {
            $tahun = substr($nip, 0, 4);
            $bulan = substr($nip, 4, 2);
            $tanggal = substr($nip, 6, 2);
            
            if (checkdate((int)$bulan, (int)$tanggal, (int)$tahun)) {
                $months = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
                return $tanggal . ' ' . $months[(int)$bulan] . ' ' . $tahun;
            }
        }
        return 'Tidak diketahui';
    }
}

$total_guru = !empty($guru) ? count($guru) : 0;
$jumlah_laki = 0;
$jumlah_perempuan = 0;
if (!empty($guru)) {
    foreach ($guru as $row) {
        if (strtolower($row->guru_jk) == 'l' || strtolower($row->guru_jk) == 'laki-laki')
            $jumlah_laki++;
        else
            $jumlah_perempuan++;
    }
}
$all_modals_guru = array_merge(!empty($guru) ? $guru : [], !empty($guru_pensiun) ? $guru_pensiun : []);
?>

<div class="pengguna-body">
    <!-- Header Section -->
    <?php
    ob_start();
    ?>
    <?php if ($this->session->userdata('level') == 'administrator'): ?>
        <button class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm me-2 mb-2" data-bs-toggle="modal" data-bs-target="#modalTambahGuru">
            <i class="bi bi-person-plus-fill me-1"></i> Tambah GTK
        </button>
    <?php endif; ?>
    <button class="btn btn-secondary rounded-pill px-4 shadow-sm fw-bold me-2 mb-2" data-bs-toggle="modal" data-bs-target="#modalSOP">
        <i class="bi bi-info-circle-fill me-1"></i> Panduan
    </button>
    <button type="button" id="refresh-data" class="btn btn-secondary rounded-pill px-4 fw-bold shadow-sm me-2 mb-2">
        <i class="bi bi-arrow-clockwise me-1"></i> Refresh
    </button>
    <a href="<?= base_url('home') ?>" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm fw-bold mb-2 bg-white">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
    <?php
    $header_actions = ob_get_clean();

    $this->load->view('components/header', [
        'title' => 'Manajemen GTK',
        'subtitle' => 'Pusat data Guru dan Tenaga Kependidikan SMAN 4 Tasikmalaya.',
        'actions' => $header_actions
    ]);
    ?>

    <!-- Quick Stats Overview -->
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="p-card stat-premium h-100">
                <div class="stat-icon-outer bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div>
                    <h6 class="text-muted small fw-bold text-uppercase mb-0" style="letter-spacing: 0.5px; font-size: 0.75rem;">Total GTK</h6>
                    <h4 class="fw-bold text-dark mb-0"><?= $total_guru ?></h4>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-card stat-premium h-100">
                <div class="stat-icon-outer bg-info bg-opacity-10 text-info">
                    <i class="bi bi-gender-male"></i>
                </div>
                <div>
                    <h6 class="text-muted small fw-bold text-uppercase mb-0" style="letter-spacing: 0.5px; font-size: 0.75rem;">Laki-laki</h6>
                    <h4 class="fw-bold text-dark mb-0"><?= $jumlah_laki ?></h4>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-card stat-premium h-100">
                <div class="stat-icon-outer bg-danger bg-opacity-10 text-danger">
                    <i class="bi bi-gender-female"></i>
                </div>
                <div>
                    <h6 class="text-muted small fw-bold text-uppercase mb-0" style="letter-spacing: 0.5px; font-size: 0.75rem;">Perempuan</h6>
                    <h4 class="fw-bold text-dark mb-0"><?= $jumlah_perempuan ?></h4>
                </div>
            </div>
        </div>
    </div>
 
    <!-- Interface Control Hub -->
    <div class="mb-3">
        <div class="search-wrapper-premium shadow-sm">
            <i class="bi bi-search"></i>
            <input type="text" id="search-guru" class="form-control search-input-premium w-100" 
                   placeholder="Cari berdasarkan nama, NIP, atau mata pelajaran..." 
                   style="border: 1px solid #e2e8f0; background: white;">
        </div>
    </div>

    <!-- Data Table Container -->
    <div class="p-card shadow-sm mb-4">
        <div class="p-3 bg-light bg-opacity-50 border-bottom d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div class="d-flex align-items-center">
                <h6 class="fw-bold mb-0 text-dark me-3"><i class="bi bi-table me-2 text-primary"></i>Daftar Guru & Tenaga Kependidikan</h6>
                <span class="badge bg-white text-dark border shadow-sm rounded-pill px-3 py-2 fw-bold"><?= $total_guru ?> Entri</span>
            </div>
            
            <!-- Tab Navigation -->
            <ul class="nav nav-pills nav-pills-premium" id="guruTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="aktif-tab" data-bs-toggle="tab" data-bs-target="#aktif-pane" type="button" role="tab" aria-controls="aktif-pane" aria-selected="true">
                        <i class="bi bi-person-check-fill me-1"></i> Guru Aktif
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pensiun-tab" data-bs-toggle="tab" data-bs-target="#pensiun-pane" type="button" role="tab" aria-controls="pensiun-pane" aria-selected="false">
                        <i class="bi bi-person-x-fill me-1"></i> Riwayat Pensiun (<?= count($guru_pensiun) ?>)
                    </button>
                </li>
            </ul>
        </div>
        
        <div class="tab-content" id="guruTabsContent">
            <!-- Active Pane -->
            <div class="tab-pane fade show active" id="aktif-pane" role="tabpanel" aria-labelledby="aktif-tab" tabindex="0">
                <div class="table-responsive">
                    <table id="tabel-guru" class="table table-premium table-hover align-middle">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 50px;">#</th>
                                <th style="width: 80px;">Identitas</th>
                                <th>Informasi Pegawai</th>
                                <th class="text-center">Gender</th>
                                <th class="text-center">Mata Pelajaran</th>
                                <th class="text-center" style="width: 140px;">Kendali</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($guru)): ?>
                                    <?php $no = 1;
                                    foreach ($guru as $row): ?>
                                            <tr>
                                                <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                                                <td>
                                                    <?php
                                                    $default_avatar = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%2394a3b8'%3E%3Cpath d='M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z'/%3E%3C/svg%3E";
                                                    $foto_url = (!empty($row->foto) && file_exists(FCPATH . 'assets/foto_guru/' . $row->foto))
                                                        ? base_url('assets/foto_guru/' . $row->foto)
                                                        : $default_avatar;
                                                    ?>
                                                    <div class="d-flex justify-content-center">
                                                        <img src="<?= $foto_url ?>" class="gtk-avatar"
                                                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                                        <div class="avatar-placeholder" style="display:none;">
                                                            <?= strtoupper(substr($row->guru_namalengkap, 0, 1)) ?>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="fw-bold text-dark"><?= htmlspecialchars($row->guru_namalengkap) ?></div>
                                                    <span class="badge bg-primary bg-opacity-10 text-primary fw-bold" style="font-size: 11px;">NIP: <?= htmlspecialchars($row->guru_nip) ?></span>
                                                    <div class="small mt-1 text-muted"><i class="bi bi-gift text-warning me-1"></i>Lahir: <span class="fw-medium text-dark"><?= get_tgl_lahir_from_nip($row->guru_nip, isset($row->guru_tgl_lahir) ? $row->guru_tgl_lahir : null) ?></span></div>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3"><?= htmlspecialchars($row->guru_jk) ?></span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-10 rounded-pill px-3 py-2 fw-bold">
                                                        <?= htmlspecialchars($row->guru_mapel) ?>
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <div class="d-flex justify-content-center gap-2">
                                                        <button class="btn-action-premium bg-blue-100 text-blue-600" style="background:#e0f2fe; color:#0284c7;" 
                                                                data-bs-toggle="modal" data-bs-target="#modalView<?= $row->guru_id ?>" title="Detail Profile">
                                                            <i class="bi bi-eye-fill"></i>
                                                        </button>
                                                        <?php if ($this->session->userdata('level') == 'administrator'): ?>
                                                                <button class="btn-action-premium bg-amber-100 text-amber-600" style="background:#fef3c7; color:#d97706;"
                                                                        data-bs-toggle="modal" data-bs-target="#modalUpdate<?= $row->guru_id ?>" title="Edit Data">
                                                                    <i class="bi bi-pencil-square"></i>
                                                                </button>
                                                                <button class="btn-action-premium bg-red-100 text-red-600 btn-delete-guru" style="background:#fee2e2; color:#dc2626;"
                                                                        data-guru-id="<?= $row->guru_id ?>" data-guru-nama="<?= htmlspecialchars($row->guru_namalengkap) ?>" title="Hapus Permanen">
                                                                    <i class="bi bi-trash-fill"></i>
                                                                </button>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                            </tr>
                                    <?php endforeach; ?>
                            <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-5">
                                            <div class="bg-light p-4 rounded-circle d-inline-flex mb-3">
                                                <i class="bi bi-person-x fs-1 opacity-25"></i>
                                            </div>
                                            <h6 class="text-muted fw-bold">Data Pegawai Kosong</h6>
                                            <p class="text-muted small">Belum ada data GTK yang terdaftar dalam sistem.</p>
                                        </td>
                                    </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Retired Pane -->
            <div class="tab-pane fade" id="pensiun-pane" role="tabpanel" aria-labelledby="pensiun-tab" tabindex="0">
                <div class="table-responsive">
                    <table id="tabel-guru-pensiun" class="table table-premium table-hover align-middle">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 50px;">#</th>
                                <th style="width: 80px;">Identitas</th>
                                <th>Informasi Pegawai</th>
                                <th class="text-center">Gender</th>
                                <th class="text-center">Mata Pelajaran</th>
                                <th class="text-center" style="width: 140px;">Kendali</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($guru_pensiun)): ?>
                                    <?php $no = 1;
                                    foreach ($guru_pensiun as $row): ?>
                                            <tr>
                                                <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                                                <td>
                                                    <?php
                                                    $default_avatar = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%2394a3b8'%3E%3Cpath d='M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z'/%3E%3C/svg%3E";
                                                    $foto_url = (!empty($row->foto) && file_exists(FCPATH . 'assets/foto_guru/' . $row->foto))
                                                        ? base_url('assets/foto_guru/' . $row->foto)
                                                        : $default_avatar;
                                                    ?>
                                                    <div class="d-flex justify-content-center">
                                                        <img src="<?= $foto_url ?>" class="gtk-avatar"
                                                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                                        <div class="avatar-placeholder" style="display:none;">
                                                            <?= strtoupper(substr($row->guru_namalengkap, 0, 1)) ?>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="fw-bold text-dark"><?= htmlspecialchars($row->guru_namalengkap) ?></div>
                                                    <span class="badge bg-primary bg-opacity-10 text-primary fw-bold" style="font-size: 11px;">NIP: <?= htmlspecialchars($row->guru_nip) ?></span>
                                                    <div class="small mt-1 text-muted"><i class="bi bi-gift text-warning me-1"></i>Lahir: <span class="fw-medium text-dark"><?= get_tgl_lahir_from_nip($row->guru_nip, isset($row->guru_tgl_lahir) ? $row->guru_tgl_lahir : null) ?></span></div>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3"><?= htmlspecialchars($row->guru_jk) ?></span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-10 rounded-pill px-3 py-2 fw-bold">
                                                        <?= htmlspecialchars($row->guru_mapel) ?>
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <div class="d-flex justify-content-center gap-2">
                                                        <button class="btn-action-premium bg-blue-100 text-blue-600" style="background:#e0f2fe; color:#0284c7;" 
                                                                data-bs-toggle="modal" data-bs-target="#modalView<?= $row->guru_id ?>" title="Detail Profile">
                                                            <i class="bi bi-eye-fill"></i>
                                                        </button>
                                                        <?php if ($this->session->userdata('level') == 'administrator'): ?>
                                                                <button class="btn-action-premium bg-amber-100 text-amber-600" style="background:#fef3c7; color:#d97706;"
                                                                        data-bs-toggle="modal" data-bs-target="#modalUpdate<?= $row->guru_id ?>" title="Edit Data">
                                                                    <i class="bi bi-pencil-square"></i>
                                                                </button>
                                                                <button class="btn-action-premium bg-red-100 text-red-600 btn-delete-guru" style="background:#fee2e2; color:#dc2626;"
                                                                        data-guru-id="<?= $row->guru_id ?>" data-guru-nama="<?= htmlspecialchars($row->guru_namalengkap) ?>" title="Hapus Permanen">
                                                                    <i class="bi bi-trash-fill"></i>
                                                                </button>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                            </tr>
                                    <?php endforeach; ?>
                            <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-5">
                                            <div class="bg-light p-4 rounded-circle d-inline-flex mb-3">
                                                <i class="bi bi-person-x fs-1 opacity-25"></i>
                                            </div>
                                            <h6 class="text-muted fw-bold">Riwayat Pensiun Kosong</h6>
                                            <p class="text-muted small">Belum ada data GTK yang dinonaktifkan atau pensiun.</p>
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

<!-- ================= MODALS ================= -->

<!-- Modal SOP Guru -->
<div class="modal fade" id="modalSOP" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-dark text-white border-0 py-3">
                <h5 class="modal-title fw-bold"><i class="bi bi-shield-check-fill me-2 text-primary"></i>Prosedur Manajemen GTK</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="sop-step">
                    <div class="sop-number">1</div>
                    <div>
                        <h6 class="fw-bold mb-1">Pencarian & Verifikasi</h6>
                        <p class="small text-muted mb-0">Gunakan kolom pencarian pintar untuk menemukan profil guru berdasarkan <strong>Nama</strong>, <strong>NIP</strong>, atau <strong>Mapel</strong> secara instan.</p>
                    </div>
                </div>
                <div class="sop-step">
                    <div class="sop-number">2</div>
                    <div>
                        <h6 class="fw-bold mb-1">Detail Identitas</h6>
                        <p class="small text-muted mb-0">Klik ikon <i class="bi bi-eye-fill"></i> untuk melihat profil lengkap pegawai termasuk foto dan spesialisasi mata pelajaran.</p>
                    </div>
                </div>
                <div class="sop-step">
                    <div class="sop-number">3</div>
                    <div>
                        <h6 class="fw-bold mb-1">Pemutakhiran Data</h6>
                        <p class="small text-muted mb-0">Admin dapat melakukan update data berkala melalui tombol <i class="bi bi-pencil-square"></i> demi menjaga akurasi Database Pegawai.</p>
                    </div>
                </div>
                <div class="sop-step">
                    <div class="sop-number">4</div>
                    <div>
                        <h6 class="fw-bold mb-1">Penghapusan Data</h6>
                        <p class="small text-muted mb-0">Hanya gunakan fitur hapus <i class="bi bi-trash-fill"></i> jika pegawai sudah tidak aktif atau terjadi duplikasi data yang fatal.</p>
                    </div>
                </div>

                <div class="alert alert-primary bg-primary bg-opacity-10 border-0 rounded-4 p-3 mt-2">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-info-circle-fill fs-4 text-primary me-3"></i>
                        <p class="small text-primary fw-medium mb-0">Data GTK ini terintegrasi langsung dengan modul Log Absensi dan Penilaian Akademik.</p>
                    </div>
                </div>

                <button class="btn btn-dark w-100 py-3 fw-bold rounded-pill shadow-sm mt-3" data-bs-dismiss="modal">
                    Saya Mengerti
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Guru -->
<div class="modal fade" id="modalTambahGuru" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <form action="<?= site_url('guru/aksi_tambah') ?>" method="post">
                <div class="modal-header bg-primary text-white border-0 py-3" style="background: var(--gt-primary);">
                    <h5 class="modal-title fw-bold"><i class="bi bi-person-plus-fill me-2"></i>Tambah Data GTK Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small text-uppercase">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control rounded-3 py-2 bg-light border-light" name="guru_namalengkap" placeholder="Masukkan nama lengkap beserta gelar" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small text-uppercase">Nomor Induk Pegawai (NIP)</label>
                        <input type="text" class="form-control rounded-3 py-2 bg-light border-light" name="guru_nip" placeholder="Masukkan NIP (jika ada)">
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small text-uppercase">Jenis Kelamin <span class="text-danger">*</span></label>
                            <select class="form-select rounded-3 py-2 bg-light border-light" name="guru_jk" required>
                                <option value="" disabled selected>-- Pilih --</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small text-uppercase">Mata Pelajaran Utama <span class="text-danger">*</span></label>
                            <input type="text" class="form-control rounded-3 py-2 bg-light border-light" name="guru_mapel" placeholder="Cth: Matematika" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm" style="background: var(--gt-primary);">
                        <i class="bi bi-save me-1"></i> Simpan Pegawai
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Update Data Guru -->
<?php if (!empty($all_modals_guru)): ?>
        <?php foreach ($all_modals_guru as $row): ?>
                <div class="modal fade" id="modalUpdate<?= $row->guru_id ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                            <form action="<?= site_url('guru/update') ?>" method="post">
                                <div class="modal-header bg-amber-500 text-white border-0 py-3" style="background: var(--gt-amber);">
                                    <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Update Data GTK</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body p-4">
                                    <input type="hidden" name="guru_id" value="<?= $row->guru_id ?>">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold text-muted small text-uppercase">Nama Lengkap <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control rounded-3 py-2" name="guru_namalengkap" value="<?= htmlspecialchars($row->guru_namalengkap) ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold text-muted small text-uppercase">Nomor Induk Pegawai (NIP)</label>
                                        <input type="text" class="form-control rounded-3 py-2" name="guru_nip" value="<?= htmlspecialchars($row->guru_nip) ?>" required>
                                    </div>
                                    <div class="row g-3 mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold text-muted small text-uppercase">Jenis Kelamin</label>
                                            <select class="form-select rounded-3 py-2" name="guru_jk" required>
                                                <option value="Laki-laki" <?= strcasecmp(trim($row->guru_jk), 'Laki-laki') == 0 || strcasecmp(trim($row->guru_jk), 'l') == 0 ? 'selected' : '' ?>>Laki-laki</option>
                                                <option value="Perempuan" <?= strcasecmp(trim($row->guru_jk), 'Perempuan') == 0 || strcasecmp(trim($row->guru_jk), 'p') == 0 ? 'selected' : '' ?>>Perempuan</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold text-muted small text-uppercase">Mata Pelajaran Utama</label>
                                            <input type="text" class="form-control rounded-3 py-2" name="guru_mapel" value="<?= htmlspecialchars($row->guru_mapel) ?>" required>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold text-muted small text-uppercase">Status Keaktifan</label>
                                        <select class="form-select rounded-3 py-2" name="status" required>
                                            <option value="1" <?= $row->status == 1 ? 'selected' : '' ?>>Aktif</option>
                                            <option value="0" <?= $row->status == 0 ? 'selected' : '' ?>>Pensiun / Non-aktif</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="modal-footer bg-light border-0">
                                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-warning text-white rounded-pill px-4 fw-bold shadow-sm" style="background: var(--gt-amber);">
                                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
        <?php endforeach; ?>
<?php endif; ?>

<!-- Modal View Detail Guru -->
<?php if (!empty($all_modals_guru)): ?>
        <?php foreach ($all_modals_guru as $row): ?>
                <div class="modal fade" id="modalView<?= $row->guru_id ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                            <div class="modal-header bg-dark text-white border-0 py-3">
                                <h5 class="modal-title fw-bold"><i class="bi bi-person-badge me-2"></i>Profil Lengkap GTK</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body p-4">
                                <div class="text-center mb-4">
                                    <?php
                                    $default_avatar = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%2394a3b8'%3E%3Cpath d='M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z'/%3E%3C/svg%3E";
                                    $foto_url = (!empty($row->foto) && file_exists(FCPATH . 'assets/foto_guru/' . $row->foto))
                                        ? base_url('assets/foto_guru/' . $row->foto)
                                        : $default_avatar;
                                    ?>
                                    <img src="<?= $foto_url ?>" class="rounded-pill border border-4 border-light shadow-sm mb-3" style="width: 120px; height: 120px; object-fit: cover;" onerror="this.onerror=null; this.src='<?= $default_avatar ?>'">
                                    <h5 class="fw-bold text-dark mb-0"><?= htmlspecialchars($row->guru_namalengkap) ?></h5>
                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2 mt-2">NIP: <?= htmlspecialchars($row->guru_nip) ?></span>
                                </div>
                                <div class="list-group list-group-flush border-top">
                                    <div class="list-group-item bg-transparent px-0 py-3">
                                        <div class="text-muted small fw-bold text-uppercase mb-1">Tanggal Lahir</div>
                                        <div class="fw-bold text-dark fs-6 d-flex align-items-center">
                                            <i class="bi bi-gift-fill text-warning me-2"></i> <?= get_tgl_lahir_from_nip($row->guru_nip, isset($row->guru_tgl_lahir) ? $row->guru_tgl_lahir : null) ?>
                                        </div>
                                    </div>
                                    <div class="list-group-item bg-transparent px-0 py-3">
                                        <div class="text-muted small fw-bold text-uppercase mb-1">Mata Pelajaran</div>
                                        <div class="fw-bold text-dark fs-6"><?= htmlspecialchars($row->guru_mapel) ?></div>
                                    </div>
                                    <div class="list-group-item bg-transparent px-0 py-3">
                                        <div class="text-muted small fw-bold text-uppercase mb-1">Jenis Kelamin</div>
                                        <div class="fw-bold text-dark fs-6"><?= htmlspecialchars($row->guru_jk) ?></div>
                                    </div>
                                    <div class="list-group-item bg-transparent px-0 py-3">
                                        <div class="text-muted small fw-bold text-uppercase mb-1">Status Keaktifan</div>
                                        <?php if ($row->status == 1): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-10 rounded-pill px-3 py-2 fw-bold d-inline-block">Terverifikasi Aktif</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-10 rounded-pill px-3 py-2 fw-bold d-inline-block">Pensiun / Non-aktif</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer border-0">
                                <button type="button" class="btn btn-dark w-100 py-3 fw-bold rounded-pill shadow-sm" data-bs-dismiss="modal">Tutup Profil</button>
                            </div>
                        </div>
                    </div>
                </div>
        <?php endforeach; ?>
<?php endif; ?>

<script>
    (function () {
        'use strict';
        var table = null;
        var table_pensiun = null;

        function initDataTable() {
            if ($.fn.DataTable.isDataTable('#tabel-guru')) {
                $('#tabel-guru').DataTable().destroy();
            }
            if ($.fn.DataTable.isDataTable('#tabel-guru-pensiun')) {
                $('#tabel-guru-pensiun').DataTable().destroy();
            }

            var commonConfig = {
                paging: true,
                pageLength: 25,
                lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Semua"]],
                searching: true,
                info: true,
                ordering: true,
                responsive: true,
                autoWidth: false,
                columnDefs: [
                    { orderable: false, targets: [0, 1, 5] },
                    { className: "text-center", targets: [0, 1, 3, 4, 5] }
                ],
                order: [],
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ entri",
                    info: "Menampilkan _START_ hingga _END_ dari _TOTAL_ entri",
                    paginate: {
                        previous: "<i class='bi bi-chevron-left'></i>",
                        next: "<i class='bi bi-chevron-right'></i>"
                    }
                }
            };

            table = $('#tabel-guru').DataTable(commonConfig);
            if ($('#tabel-guru-pensiun').length) {
                table_pensiun = $('#tabel-guru-pensiun').DataTable(commonConfig);
            }
        }

        $(document).ready(function () {
            initDataTable();

            $('#search-guru').on('keyup', function () {
                table.search(this.value).draw();
                if (table_pensiun) {
                    table_pensiun.search(this.value).draw();
                }
            });

            $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
                if (table) table.columns.adjust().responsive.recalc();
                if (table_pensiun) table_pensiun.columns.adjust().responsive.recalc();
            });

            $('#refresh-data').on('click', function () {
                var $btn = $(this);
                var $icon = $btn.find('i');
                $icon.addClass('spinning');
                setTimeout(() => window.location.reload(), 500);
            });

            $(document).on('click', '.btn-delete-guru', function () {
                var id = $(this).data('guru-id');
                var nama = $(this).data('guru-nama');

                Swal.fire({
                    title: 'Hapus Pegawai?',
                    html: `Hapus <b>${nama}</b> secara permanen?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.post('<?= site_url("guru/delete") ?>', { guru_id: id }, function(res) {
                            if(res.success) {
                                Swal.fire('Terhapus!', res.message, 'success').then(() => location.reload());
                            } else {
                                Swal.fire('Gagal!', res.message, 'error');
                            }
                        }, 'json');
                    }
                });
            });
        });
    })();
</script>

<style>
    .spinning { animation: spin 1s linear infinite; }
    @keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
</style>