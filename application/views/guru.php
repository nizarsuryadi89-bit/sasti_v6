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
    <?php if ($this->session->userdata('level') == 'administrator' || in_array($this->session->userdata('level'), ['admin', 'kurikulum'])): ?>
        <button type="button" class="btn btn-success rounded-pill px-4 fw-bold shadow-sm me-2 mb-2" id="btnOpenBroadcastWA" style="background:#10b981; border-color:#10b981;">
            <i class="bi bi-broadcast me-1"></i> Broadcast Jadwal WA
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
                                                    <?php if (!empty($row->guru_nohp)): ?>
                                                        <?php 
                                                            $wa_clean = preg_replace('/[^0-9]/', '', $row->guru_nohp);
                                                            if (substr($wa_clean, 0, 1) === '0') $wa_clean = '62' . substr($wa_clean, 1);
                                                        ?>
                                                        <div class="small mt-1">
                                                            <a href="https://wa.me/<?= $wa_clean ?>" target="_blank" class="badge bg-success bg-opacity-10 text-success text-decoration-none border border-success border-opacity-25 rounded-pill px-2 py-1" title="Kirim Pesan WhatsApp">
                                                                <i class="bi bi-whatsapp me-1"></i><?= htmlspecialchars($row->guru_nohp) ?>
                                                            </a>
                                                        </div>
                                                    <?php else: ?>
                                                        <div class="small mt-1">
                                                            <span class="badge bg-secondary bg-opacity-10 text-muted rounded-pill px-2 py-1" style="font-size: 10px;">
                                                                <i class="bi bi-telephone-x me-1"></i>No WA Belum Diisi
                                                            </span>
                                                        </div>
                                                    <?php endif; ?>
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
                                                        <button class="btn-action-premium bg-emerald-100 text-emerald-600 btn-kirim-jadwal-wa" 
                                                                style="background:#dcfce7; color:#15803d;"
                                                                data-guru-id="<?= $row->guru_id ?>" 
                                                                data-guru-nama="<?= htmlspecialchars($row->guru_namalengkap) ?>"
                                                                data-guru-nohp="<?= htmlspecialchars($row->guru_nohp ?? '') ?>"
                                                                title="Kirim Jadwal Mengajar via WhatsApp">
                                                            <i class="bi bi-whatsapp"></i>
                                                        </button>
                                                        <button class="btn-action-premium bg-blue-100 text-blue-600" style="background:#e0f2fe; color:#0284c7;" 
                                                                data-bs-toggle="modal" data-bs-target="#modalView<?= $row->guru_id ?>" title="Detail Profile">
                                                            <i class="bi bi-eye-fill"></i>
                                                        </button>
                                                        <?php if ($this->session->userdata('level') == 'administrator'): ?>
                                                                <button type="button" class="btn-action-premium bg-amber-100 text-amber-600 btn-edit-guru" style="background:#fef3c7; color:#d97706;"
                                                                        data-guru-id="<?= $row->guru_id ?>" title="Update Data Lengkap & Foto">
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
                                                    <?php if (!empty($row->guru_nohp)): ?>
                                                        <?php 
                                                            $wa_clean = preg_replace('/[^0-9]/', '', $row->guru_nohp);
                                                            if (substr($wa_clean, 0, 1) === '0') $wa_clean = '62' . substr($wa_clean, 1);
                                                        ?>
                                                        <div class="small mt-1">
                                                            <a href="https://wa.me/<?= $wa_clean ?>" target="_blank" class="badge bg-success bg-opacity-10 text-success text-decoration-none border border-success border-opacity-25 rounded-pill px-2 py-1" title="Kirim Pesan WhatsApp">
                                                                <i class="bi bi-whatsapp me-1"></i><?= htmlspecialchars($row->guru_nohp) ?>
                                                            </a>
                                                        </div>
                                                    <?php else: ?>
                                                        <div class="small mt-1">
                                                            <span class="badge bg-secondary bg-opacity-10 text-muted rounded-pill px-2 py-1" style="font-size: 10px;">
                                                                <i class="bi bi-telephone-x me-1"></i>No WA Belum Diisi
                                                            </span>
                                                        </div>
                                                    <?php endif; ?>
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
                                                        <button class="btn-action-premium bg-emerald-100 text-emerald-600 btn-kirim-jadwal-wa" 
                                                                style="background:#dcfce7; color:#15803d;"
                                                                data-guru-id="<?= $row->guru_id ?>" 
                                                                data-guru-nama="<?= htmlspecialchars($row->guru_namalengkap) ?>"
                                                                data-guru-nohp="<?= htmlspecialchars($row->guru_nohp ?? '') ?>"
                                                                title="Kirim Jadwal Mengajar via WhatsApp">
                                                            <i class="bi bi-whatsapp"></i>
                                                        </button>
                                                        <button class="btn-action-premium bg-blue-100 text-blue-600" style="background:#e0f2fe; color:#0284c7;" 
                                                                data-bs-toggle="modal" data-bs-target="#modalView<?= $row->guru_id ?>" title="Detail Profile">
                                                            <i class="bi bi-eye-fill"></i>
                                                        </button>
                                                        <?php if ($this->session->userdata('level') == 'administrator'): ?>
                                                                <button type="button" class="btn-action-premium bg-amber-100 text-amber-600 btn-edit-guru" style="background:#fef3c7; color:#d97706;"
                                                                        data-guru-id="<?= $row->guru_id ?>" title="Update Data Lengkap & Foto">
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

<?php
$default_gtk_avatar = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%2394a3b8'%3E%3Cpath d='M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z'/%3E%3C/svg%3E";

$render_gtk_form_fields = function ($mode) use ($default_gtk_avatar) {
    $is_edit = ($mode === 'edit');
    ?>
    <!-- Foto Profil -->
    <div class="p-3 bg-light rounded-4 border mb-4">
        <div class="d-flex flex-column flex-sm-row align-items-center gap-3">
            <div class="position-relative flex-shrink-0">
                <img src="<?= $default_gtk_avatar ?>"
                     id="<?= $mode ?>_foto_preview"
                     alt="Foto Profil GTK"
                     class="rounded-circle border border-3 border-white shadow-sm bg-white"
                     style="width: 96px; height: 96px; object-fit: cover;"
                     onerror="this.onerror=null; this.src='<?= $default_gtk_avatar ?>';">
            </div>
            <div class="flex-grow-1 w-100">
                <label class="form-label fw-bold text-dark small text-uppercase mb-1">
                    <i class="bi bi-camera-fill me-1 text-primary"></i>Foto Profil GTK
                </label>
                <div class="d-flex gap-2 align-items-center">
                    <input type="file"
                           class="form-control form-control-sm rounded-3 gtk-foto-input"
                           id="<?= $mode ?>_foto_input"
                           data-mode="<?= $mode ?>"
                           name="foto"
                           accept="image/jpeg,image/png,image/webp,image/gif">
                    <button type="button"
                            class="btn btn-sm btn-outline-secondary rounded-3 d-none gtk-foto-reset-btn"
                            id="<?= $mode ?>_foto_reset_btn"
                            data-mode="<?= $mode ?>"
                            title="Batal pilih foto baru">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
                <small class="text-muted d-block mt-1" style="font-size: 11px;">
                    Format: JPG, PNG, WEBP, GIF • Maksimal 2 MB.
                </small>
                <?php if ($is_edit): ?>
                    <div class="form-check mt-2 d-none" id="edit_hapus_foto_wrap">
                        <input class="form-check-input" type="checkbox" name="hapus_foto" value="1" id="edit_hapus_foto">
                        <label class="form-check-label small text-danger fw-semibold" for="edit_hapus_foto">
                            Hapus foto profil saat ini (gunakan avatar default)
                        </label>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Identitas Pribadi -->
    <div class="small fw-bold text-primary text-uppercase border-bottom pb-2 mb-3">
        <i class="bi bi-person-vcard me-1"></i> Identitas Pribadi
    </div>
    <div class="row g-3 mb-4">
        <div class="col-md-7">
            <label class="form-label fw-bold text-muted small text-uppercase">Nama Lengkap &amp; Gelar <span class="text-danger">*</span></label>
            <input type="text" class="form-control rounded-3 py-2" id="<?= $mode ?>_guru_namalengkap" name="guru_namalengkap" placeholder="Contoh: Drs. Ahmad Fauzi, M.Pd." required>
        </div>
        <div class="col-md-5">
            <label class="form-label fw-bold text-muted small text-uppercase">Jenis Kelamin <span class="text-danger">*</span></label>
            <select class="form-select rounded-3 py-2" id="<?= $mode ?>_guru_jk" name="guru_jk" required>
                <option value="" disabled <?= $is_edit ? '' : 'selected' ?>>-- Pilih --</option>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-bold text-muted small text-uppercase">NIP</label>
            <input type="text" class="form-control rounded-3 py-2" id="<?= $mode ?>_guru_nip" name="guru_nip" placeholder="Nomor Induk Pegawai">
        </div>
        <div class="col-md-4">
            <label class="form-label fw-bold text-muted small text-uppercase">NUPTK</label>
            <input type="text" class="form-control rounded-3 py-2" id="<?= $mode ?>_guru_nuptk" name="guru_nuptk" placeholder="16 digit NUPTK">
        </div>
        <div class="col-md-4">
            <label class="form-label fw-bold text-muted small text-uppercase">NIK (No. KTP)</label>
            <input type="text" class="form-control rounded-3 py-2" id="<?= $mode ?>_guru_nik" name="guru_nik" placeholder="16 digit NIK">
        </div>
        <div class="col-md-5">
            <label class="form-label fw-bold text-muted small text-uppercase">Tempat Lahir</label>
            <input type="text" class="form-control rounded-3 py-2" id="<?= $mode ?>_guru_tempat_lahir" name="guru_tempat_lahir" placeholder="Kota/Kabupaten lahir">
        </div>
        <div class="col-md-4">
            <label class="form-label fw-bold text-muted small text-uppercase">Tanggal Lahir</label>
            <input type="date" class="form-control rounded-3 py-2" id="<?= $mode ?>_guru_tgl_lahir" name="guru_tgl_lahir">
        </div>
        <div class="col-md-3">
            <label class="form-label fw-bold text-muted small text-uppercase">Pendidikan</label>
            <select class="form-select rounded-3 py-2" id="<?= $mode ?>_guru_pendidikan" name="guru_pendidikan">
                <option value="">-- Pilih --</option>
                <option value="SMA/SMK">SMA/SMK</option>
                <option value="D3">D3</option>
                <option value="D4">D4</option>
                <option value="S1">S1</option>
                <option value="S2">S2</option>
                <option value="S3">S3</option>
                <option value="Lainnya">Lainnya</option>
            </select>
        </div>
    </div>

    <!-- Data Kepegawaian & Tugas -->
    <div class="small fw-bold text-primary text-uppercase border-bottom pb-2 mb-3">
        <i class="bi bi-briefcase-fill me-1"></i> Kepegawaian &amp; Tugas
    </div>
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <label class="form-label fw-bold text-muted small text-uppercase">Mata Pelajaran / Bidang <span class="text-danger">*</span></label>
            <input type="text" class="form-control rounded-3 py-2" id="<?= $mode ?>_guru_mapel" name="guru_mapel" placeholder="Cth: Guru Fisika / Staf TU" required>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-bold text-muted small text-uppercase">Jabatan / Tugas Tambahan</label>
            <input type="text" class="form-control rounded-3 py-2" id="<?= $mode ?>_guru_jabatan" name="guru_jabatan" placeholder="Cth: Guru Mapel, Wakasek, Kepala Lab">
        </div>
        <div class="col-md-4">
            <label class="form-label fw-bold text-muted small text-uppercase">Status Kepegawaian</label>
            <select class="form-select rounded-3 py-2" id="<?= $mode ?>_guru_status_kepegawaian" name="guru_status_kepegawaian">
                <option value="">-- Pilih --</option>
                <option value="PNS">PNS</option>
                <option value="PPPK">PPPK</option>
                <option value="GTT / Honorer">GTT / Honorer</option>
                <option value="GTY">GTY</option>
                <option value="PTT / Tenaga Kependidikan">PTT / Tenaga Kependidikan</option>
                <option value="Lainnya">Lainnya</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-bold text-muted small text-uppercase">Pangkat / Golongan</label>
            <input type="text" class="form-control rounded-3 py-2" id="<?= $mode ?>_guru_golongan" name="guru_golongan" placeholder="Cth: III/b, IV/a, IX">
        </div>
        <?php if ($is_edit): ?>
            <div class="col-md-4">
                <label class="form-label fw-bold text-muted small text-uppercase">Status Keaktifan</label>
                <select class="form-select rounded-3 py-2" id="edit_status" name="status" required>
                    <option value="1">Aktif</option>
                    <option value="0">Pensiun / Non-aktif</option>
                </select>
            </div>
        <?php endif; ?>
    </div>

    <!-- Kontak & Alamat -->
    <div class="small fw-bold text-primary text-uppercase border-bottom pb-2 mb-3">
        <i class="bi bi-geo-alt-fill me-1"></i> Kontak &amp; Alamat
    </div>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label fw-bold text-muted small text-uppercase">Nomor WhatsApp / HP Aktif</label>
            <div class="input-group">
                <span class="input-group-text bg-light text-success"><i class="bi bi-whatsapp"></i></span>
                <input type="text" class="form-control rounded-end-3 py-2" id="<?= $mode ?>_guru_nohp" name="guru_nohp" placeholder="Contoh: 08123456789">
            </div>
            <small class="text-muted" style="font-size: 11px;">Untuk pengiriman jadwal mengajar &amp; notifikasi via WA Gateway.</small>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-bold text-muted small text-uppercase">Email</label>
            <div class="input-group">
                <span class="input-group-text bg-light text-primary"><i class="bi bi-envelope"></i></span>
                <input type="email" class="form-control rounded-end-3 py-2" id="<?= $mode ?>_guru_email" name="guru_email" placeholder="nama@sekolah.sch.id">
            </div>
        </div>
        <div class="col-12">
            <label class="form-label fw-bold text-muted small text-uppercase">Alamat Lengkap</label>
            <textarea class="form-control rounded-3 py-2" id="<?= $mode ?>_guru_alamat" name="guru_alamat" rows="2" placeholder="Jalan, RT/RW, Desa/Kelurahan, Kecamatan, Kota/Kabupaten"></textarea>
        </div>
    </div>
    <?php
};
?>

<!-- Modal Tambah Guru -->
<div class="modal fade" id="modalTambahGuru" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <form action="<?= site_url('guru/aksi_tambah') ?>" method="post" enctype="multipart/form-data" class="d-flex flex-column overflow-hidden w-100" style="min-height: 0; max-height: 100%;">
                <div class="modal-header bg-primary text-white border-0 py-3 flex-shrink-0" style="background: var(--gt-primary);">
                    <h5 class="modal-title fw-bold"><i class="bi bi-person-plus-fill me-2"></i>Tambah Data GTK Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 gtk-modal-scroll" style="overflow-y: auto; flex: 1 1 auto; min-height: 0; max-height: calc(100vh - 200px);">
                    <?php $render_gtk_form_fields('tambah'); ?>
                </div>
                <div class="modal-footer bg-light border-0 flex-shrink-0">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm" style="background: var(--gt-primary);">
                        <i class="bi bi-save me-1"></i> Simpan Pegawai
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Update Data Guru (Shared Dynamic Modal) -->
<div class="modal fade" id="modalUpdateGuru" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <form action="<?= site_url('guru/update') ?>" method="post" enctype="multipart/form-data" class="d-flex flex-column overflow-hidden w-100" style="min-height: 0; max-height: 100%;">
                <div class="modal-header bg-amber-500 text-white border-0 py-3 flex-shrink-0" style="background: var(--gt-amber);">
                    <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Update Data Lengkap &amp; Foto GTK</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 gtk-modal-scroll" style="overflow-y: auto; flex: 1 1 auto; min-height: 0; max-height: calc(100vh - 200px);">
                    <input type="hidden" name="guru_id" id="edit_guru_id" value="">
                    <?php $render_gtk_form_fields('edit'); ?>
                </div>
                <div class="modal-footer bg-light border-0 flex-shrink-0">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning text-white rounded-pill px-4 fw-bold shadow-sm" style="background: var(--gt-amber);">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal View Detail Guru -->
<?php if (!empty($all_modals_guru)): ?>
        <?php foreach ($all_modals_guru as $row): ?>
                <div class="modal fade" id="modalView<?= $row->guru_id ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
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
                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2 mt-2">NIP: <?= !empty($row->guru_nip) ? htmlspecialchars($row->guru_nip) : '-' ?></span>
                                </div>
                                <div class="list-group list-group-flush border-top">
                                    <div class="list-group-item bg-transparent px-0 py-3">
                                        <div class="text-muted small fw-bold text-uppercase mb-1">Tempat, Tanggal Lahir</div>
                                        <div class="fw-bold text-dark fs-6 d-flex align-items-center">
                                            <i class="bi bi-gift-fill text-warning me-2"></i>
                                            <?= !empty($row->guru_tempat_lahir) ? htmlspecialchars($row->guru_tempat_lahir) . ', ' : '' ?>
                                            <?= get_tgl_lahir_from_nip($row->guru_nip, isset($row->guru_tgl_lahir) ? $row->guru_tgl_lahir : null) ?>
                                        </div>
                                    </div>
                                    <?php if (!empty($row->guru_nuptk) || !empty($row->guru_nik)): ?>
                                        <div class="list-group-item bg-transparent px-0 py-3">
                                            <div class="row g-2">
                                                <div class="col-6">
                                                    <div class="text-muted small fw-bold text-uppercase mb-1">NUPTK</div>
                                                    <div class="fw-semibold text-dark"><?= !empty($row->guru_nuptk) ? htmlspecialchars($row->guru_nuptk) : '-' ?></div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="text-muted small fw-bold text-uppercase mb-1">NIK</div>
                                                    <div class="fw-semibold text-dark"><?= !empty($row->guru_nik) ? htmlspecialchars($row->guru_nik) : '-' ?></div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    <div class="list-group-item bg-transparent px-0 py-3">
                                        <div class="text-muted small fw-bold text-uppercase mb-1">Mata Pelajaran / Bidang</div>
                                        <div class="fw-bold text-dark fs-6"><?= htmlspecialchars($row->guru_mapel) ?></div>
                                    </div>
                                    <?php if (!empty($row->guru_jabatan) || !empty($row->guru_status_kepegawaian) || !empty($row->guru_golongan) || !empty($row->guru_pendidikan)): ?>
                                        <div class="list-group-item bg-transparent px-0 py-3">
                                            <div class="row g-2">
                                                <div class="col-6">
                                                    <div class="text-muted small fw-bold text-uppercase mb-1">Jabatan / Tugas</div>
                                                    <div class="fw-semibold text-dark"><?= !empty($row->guru_jabatan) ? htmlspecialchars($row->guru_jabatan) : '-' ?></div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="text-muted small fw-bold text-uppercase mb-1">Kepegawaian &amp; Gol.</div>
                                                    <div class="fw-semibold text-dark">
                                                        <?= !empty($row->guru_status_kepegawaian) ? htmlspecialchars($row->guru_status_kepegawaian) : '-' ?>
                                                        <?= !empty($row->guru_golongan) ? ' (' . htmlspecialchars($row->guru_golongan) . ')' : '' ?>
                                                    </div>
                                                </div>
                                                <?php if (!empty($row->guru_pendidikan)): ?>
                                                    <div class="col-6 mt-2">
                                                        <div class="text-muted small fw-bold text-uppercase mb-1">Pendidikan Terakhir</div>
                                                        <div class="fw-semibold text-dark"><?= htmlspecialchars($row->guru_pendidikan) ?></div>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    <div class="list-group-item bg-transparent px-0 py-3">
                                        <div class="text-muted small fw-bold text-uppercase mb-1">Jenis Kelamin</div>
                                        <div class="fw-bold text-dark fs-6"><?= htmlspecialchars($row->guru_jk) ?></div>
                                    </div>
                                    <div class="list-group-item bg-transparent px-0 py-3">
                                        <div class="text-muted small fw-bold text-uppercase mb-1">Nomor WhatsApp / HP &amp; Email</div>
                                        <?php if (!empty($row->guru_nohp)): ?>
                                            <?php
                                                $wa_num = preg_replace('/[^0-9]/', '', $row->guru_nohp);
                                                if (substr($wa_num, 0, 1) === '0') $wa_num = '62' . substr($wa_num, 1);
                                            ?>
                                            <div class="d-flex align-items-center gap-2 mb-1">
                                                <span class="fw-bold text-dark fs-6"><?= htmlspecialchars($row->guru_nohp) ?></span>
                                                <a href="https://wa.me/<?= $wa_num ?>" target="_blank" class="btn btn-sm btn-success rounded-pill px-3 py-1 fw-bold">
                                                    <i class="bi bi-whatsapp me-1"></i> Chat WA
                                                </a>
                                            </div>
                                        <?php else: ?>
                                            <span class="badge bg-secondary bg-opacity-10 text-muted rounded-pill px-3 py-2">Belum Diisi</span>
                                        <?php endif; ?>
                                        <?php if (!empty($row->guru_email)): ?>
                                            <div class="small text-muted mt-1"><i class="bi bi-envelope me-1"></i><?= htmlspecialchars($row->guru_email) ?></div>
                                        <?php endif; ?>
                                    </div>
                                    <?php if (!empty($row->guru_alamat)): ?>
                                        <div class="list-group-item bg-transparent px-0 py-3">
                                            <div class="text-muted small fw-bold text-uppercase mb-1">Alamat Lengkap</div>
                                            <div class="text-dark"><?= nl2br(htmlspecialchars($row->guru_alamat)) ?></div>
                                        </div>
                                    <?php endif; ?>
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
                            <div class="modal-footer border-0 d-flex gap-2">
                                <?php if ($this->session->userdata('level') == 'administrator'): ?>
                                    <button type="button" class="btn btn-warning text-white fw-bold rounded-pill px-4 py-2 btn-jump-edit-gtk" data-guru-id="<?= $row->guru_id ?>" data-bs-dismiss="modal">
                                        <i class="bi bi-pencil-square me-1"></i> Edit Data
                                    </button>
                                <?php endif; ?>
                                <button type="button" class="btn btn-dark flex-grow-1 py-2 fw-bold rounded-pill shadow-sm" data-bs-dismiss="modal">Tutup Profil</button>
                            </div>
                        </div>
                    </div>
                </div>
        <?php endforeach; ?>
<?php endif; ?>

<!-- Modal Kirim Jadwal Mengajar via WhatsApp Gateway -->
<div class="modal fade" id="modalKirimJadwalWA" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header text-white border-0 py-3" style="background: #10b981;">
                <h5 class="modal-title fw-bold"><i class="bi bi-whatsapp me-2"></i>Kirim Jadwal Mengajar via WhatsApp Gateway</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <input type="hidden" id="waJadwalGuruId">
                
                <!-- Info Guru Singkat -->
                <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-3 border mb-3">
                    <div class="bg-success bg-opacity-10 text-success p-3 rounded-circle fs-3 d-flex align-items-center justify-content-center" style="width: 55px; height: 55px;">
                        <i class="bi bi-person-workspace"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-1 fs-6" id="waJadwalGuruNama">-</h6>
                        <span class="badge bg-primary bg-opacity-10 text-primary me-2" id="waJadwalGuruNip">-</span>
                        <span class="badge bg-success bg-opacity-10 text-success" id="waJadwalCount">-</span>
                    </div>
                </div>

                <!-- Input Nomor WhatsApp Tujuan -->
                <div class="mb-3">
                    <label class="form-label fw-bold text-dark small text-uppercase">Nomor WhatsApp Guru <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-success"><i class="bi bi-whatsapp"></i></span>
                        <input type="text" class="form-control" id="waJadwalTargetNo" placeholder="Contoh: 08123456789 atau 62812...">
                        <button class="btn btn-outline-secondary" type="button" id="btnSimpanNoHpQuick" title="Simpan sebagai No HP resmi guru">
                            <i class="bi bi-save me-1"></i> Simpan ke Profil
                        </button>
                    </div>
                    <small class="text-muted" style="font-size: 11px;">Nomor WA guru otomatis tersimpan ke profil bila baru diinputkan.</small>
                </div>

                <!-- Preview Pesan WhatsApp -->
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label fw-bold text-dark small text-uppercase mb-0">Pratinjau Pesan Jadwal (Bisa Diedit Sebelum Dikirim)</label>
                        <small class="text-muted"><i class="bi bi-pencil-fill me-1"></i>Dapat disesuaikan</small>
                    </div>
                    <textarea class="form-control font-monospace small bg-white" id="waJadwalPesanPreview" rows="10" style="line-height: 1.6;"></textarea>
                </div>

                <div id="waJadwalAlertBox" class="alert d-none"></div>
            </div>
            <div class="modal-footer bg-light border-0">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-success rounded-pill px-4 fw-bold shadow-sm" id="btnSubmitKirimJadwalWA">
                    <i class="bi bi-send-fill me-1"></i> Kirim Jadwal Sekarang
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Broadcast Jadwal Mengajar ke Semua Guru via WA Gateway -->
<div class="modal fade" id="modalBroadcastJadwalWA" tabindex="-1" aria-labelledby="modalBroadcastJadwalWALabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%);">
                <div class="d-flex align-items-center">
                    <div class="bg-white bg-opacity-25 rounded-circle p-2 me-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                        <i class="bi bi-broadcast fs-4 text-white"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="modalBroadcastJadwalWALabel">Broadcast Jadwal Mengajar ke Seluruh Guru</h5>
                        <p class="small text-white-50 mb-0">Otomasi pengiriman jadwal mengajar resmi semester aktif via WhatsApp Gateway</p>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" id="btnDismissBroadcastModal"></button>
            </div>
            
            <div class="modal-body p-4 bg-light">
                <!-- Stat Cards -->
                <div class="row g-3 mb-4">
                    <div class="col-md-3 col-6">
                        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white h-100 border-start border-4 border-success">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <span class="text-muted small fw-bold text-uppercase d-block" style="font-size: 11px;">Siap Kirim</span>
                                    <h3 class="fw-bold text-success mb-0" id="bcTotalReady">0</h3>
                                    <small class="text-muted" style="font-size: 11px;">Ada No. WA & Jadwal</small>
                                </div>
                                <div class="bg-success bg-opacity-10 text-success p-2 rounded-circle">
                                    <i class="bi bi-check-circle-fill fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white h-100 border-start border-4 border-warning">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <span class="text-muted small fw-bold text-uppercase d-block" style="font-size: 11px;">Belum Ada WA</span>
                                    <h3 class="fw-bold text-warning mb-0" id="bcTotalNoNohp">0</h3>
                                    <small class="text-muted" style="font-size: 11px;">Bisa diisi langsung di tabel</small>
                                </div>
                                <div class="bg-warning bg-opacity-10 text-warning p-2 rounded-circle">
                                    <i class="bi bi-telephone-x-fill fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white h-100 border-start border-4 border-secondary">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <span class="text-muted small fw-bold text-uppercase d-block" style="font-size: 11px;">Belum Ada Jadwal</span>
                                    <h3 class="fw-bold text-secondary mb-0" id="bcTotalNoJadwal">0</h3>
                                    <small class="text-muted" style="font-size: 11px;">Jadwal semester belum diplot</small>
                                </div>
                                <div class="bg-secondary bg-opacity-10 text-secondary p-2 rounded-circle">
                                    <i class="bi bi-calendar-x-fill fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white h-100 border-start border-4 border-primary">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <span class="text-muted small fw-bold text-uppercase d-block" style="font-size: 11px;">Total Guru Aktif</span>
                                    <h3 class="fw-bold text-primary mb-0" id="bcTotalGuru">0</h3>
                                    <small class="text-muted" style="font-size: 11px;">Data GTK terdaftar</small>
                                </div>
                                <div class="bg-primary bg-opacity-10 text-primary p-2 rounded-circle">
                                    <i class="bi bi-people-fill fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pengaturan Tambahan Pesan & Kecepatan Kirim -->
                <div class="card border-0 shadow-sm rounded-3 p-3 bg-white mb-4">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-bold text-dark small mb-1">
                                <i class="bi bi-chat-quote-fill me-1 text-primary"></i> Catatan / Pesan Pengantar Tambahan Kurikulum (Opsional)
                            </label>
                            <textarea class="form-control form-control-sm" id="bcCatatanTambahan" rows="2" placeholder="Contoh: Mohon periksa kembali jadwal KBM Bapak/Ibu di atas. Jika terdapat bentrok jam atau ketidaksesuaian, harap segera hubungi tim Kurikulum sebelum hari Senin."></textarea>
                            <small class="text-muted" style="font-size: 11px;">Catatan ini akan otomatis disisipkan di bagian bawah rincian jadwal sebelum salam penutup.</small>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold text-dark small mb-1">
                                <i class="bi bi-speedometer2 me-1 text-primary"></i> Jeda Antar Pesan (Anti-Spam Delay)
                            </label>
                            <select class="form-select form-select-sm" id="bcDelayInterval">
                                <option value="1000">1 Detik per guru (Cepat)</option>
                                <option value="2000" selected>2 Detik per guru (Disarankan / Aman)</option>
                                <option value="3000">3 Detik per guru (Sangat Aman)</option>
                            </select>
                            <small class="text-muted" style="font-size: 11px;">Memberi jeda waktu agar akun WhatsApp sekolah tetap aman dan tidak terdeteksi spam oleh sistem WA.</small>
                        </div>
                    </div>
                </div>

                <!-- Live Progress Bar Container (Hidden by default) -->
                <div id="bcProgressSection" class="card border-0 shadow-sm rounded-3 p-3 bg-white mb-4 d-none">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <span class="fw-bold text-dark small" id="bcProgressTitle"><i class="bi bi-send-check me-1 text-success"></i> Mengirim Broadcast WhatsApp...</span>
                            <div class="small text-muted" id="bcCurrentStatusText" style="font-size: 12px;">Menyiapkan pengiriman...</div>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-success px-2 py-1 me-1"><i class="bi bi-check-lg me-1"></i><span id="bcCountSuccess">0</span> Terkirim</span>
                            <span class="badge bg-danger px-2 py-1 me-1"><i class="bi bi-x-lg me-1"></i><span id="bcCountFailed">0</span> Gagal</span>
                            <span class="badge bg-secondary px-2 py-1"><i class="bi bi-hourglass-split me-1"></i><span id="bcCountPending">0</span> Menunggu</span>
                        </div>
                    </div>
                    <div class="progress" style="height: 12px; border-radius: 6px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-success" id="bcProgressBar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>

                <!-- Table Controls & Filter Toolbar -->
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                    <div class="btn-group btn-group-sm" role="group">
                        <button type="button" class="btn btn-outline-primary active btn-bc-filter" data-filter="all">Semua (<span id="bcBadgeFilterAll">0</span>)</button>
                        <button type="button" class="btn btn-outline-success btn-bc-filter" data-filter="ready">Siap Kirim (<span id="bcBadgeFilterReady">0</span>)</button>
                        <button type="button" class="btn btn-outline-warning btn-bc-filter" data-filter="no_nohp">Belum Ada WA (<span id="bcBadgeFilterNoNohp">0</span>)</button>
                        <button type="button" class="btn btn-outline-secondary btn-bc-filter" data-filter="no_jadwal">Tanpa Jadwal (<span id="bcBadgeFilterNoJadwal">0</span>)</button>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        <input type="text" class="form-control form-control-sm" id="bcSearchTable" placeholder="Cari nama guru..." style="max-width: 220px;">
                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" id="btnBcSelectAll">
                            <i class="bi bi-check-square me-1"></i> Pilih Semua
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" id="btnBcDeselectAll">
                            <i class="bi bi-square me-1"></i> Hapus Centang
                        </button>
                    </div>
                </div>

                <!-- Interactive Queue Table -->
                <div class="card border-0 shadow-sm rounded-3 overflow-hidden bg-white">
                    <div class="table-responsive" style="max-height: 380px;">
                        <table class="table table-hover align-middle mb-0" id="bcQueueTable">
                            <thead class="table-light sticky-top" style="z-index: 10;">
                                <tr class="text-uppercase small" style="font-size: 11px; letter-spacing: 0.5px;">
                                    <th class="text-center" style="width: 40px;">
                                        <input class="form-check-input" type="checkbox" id="bcMasterCheckbox">
                                    </th>
                                    <th>Guru / Pegawai</th>
                                    <th style="min-width: 220px;">No. WhatsApp (Bisa Diedit & Disimpan)</th>
                                    <th>Mata Pelajaran</th>
                                    <th class="text-center">Jml Jadwal</th>
                                    <th class="text-center" style="min-width: 130px;">Status</th>
                                </tr>
                            </thead>
                            <tbody id="bcQueueTbody">
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        <div class="spinner-border spinner-border-sm text-primary me-2"></div> Memuat data antrean guru...
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-white border-top d-flex justify-content-between align-items-center p-3">
                <div class="small text-muted">
                    <i class="bi bi-info-circle me-1 text-primary"></i> <span id="bcSelectedSummary">0 guru terpilih</span> untuk dikirimi jadwal.
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal" id="btnBcClose">Tutup</button>
                    <button type="button" class="btn btn-warning rounded-pill px-4 fw-bold shadow-sm d-none" id="btnBcStop">
                        <i class="bi bi-pause-fill me-1"></i> Jeda / Hentikan
                    </button>
                    <button type="button" class="btn btn-success rounded-pill px-4 fw-bold shadow-sm" id="btnBcStart" style="background:#10b981; border-color:#10b981;">
                        <i class="bi bi-broadcast me-1"></i> Mulai Broadcast Sekarang
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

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

            // Handler Kirim Jadwal via WA Gateway
            $(document).on('click', '.btn-kirim-jadwal-wa', function () {
                var $btn = $(this);
                var guruId = $btn.data('guru-id');
                var guruNama = $btn.data('guru-nama');
                var guruNohp = $btn.data('guru-nohp');

                $('#waJadwalGuruId').val(guruId);
                $('#waJadwalGuruNama').text(guruNama);
                $('#waJadwalGuruNip').text('Memuat NIP...');
                $('#waJadwalCount').text('Memuat jadwal...');
                $('#waJadwalTargetNo').val(guruNohp || '');
                $('#waJadwalPesanPreview').val('Sedang memuat jadwal dari database...');
                $('#waJadwalAlertBox').addClass('d-none').empty();

                var modal = new bootstrap.Modal(document.getElementById('modalKirimJadwalWA'));
                modal.show();

                $.post('<?= site_url("guru/preview_jadwal_wa") ?>', { guru_id: guruId }, function (res) {
                    if (res.status) {
                        $('#waJadwalGuruNama').text(res.guru_nama);
                        $('#waJadwalGuruNip').text('NIP: ' + (res.guru_nip || '-'));
                        $('#waJadwalCount').text(res.jadwal_count + ' Jadwal Mengajar');
                        if (res.guru_nohp) {
                            $('#waJadwalTargetNo').val(res.guru_nohp);
                        }
                        $('#waJadwalPesanPreview').val(res.pesan);
                    } else {
                        $('#waJadwalAlertBox').removeClass('d-none alert-success').addClass('alert-warning').html(
                            '<i class="bi bi-exclamation-triangle-fill me-2"></i>' + res.message
                        );
                        $('#waJadwalPesanPreview').val(res.message);
                    }
                }, 'json').fail(function () {
                    $('#waJadwalAlertBox').removeClass('d-none alert-success').addClass('alert-danger').html(
                        '<i class="bi bi-x-circle-fill me-2"></i>Gagal memuat jadwal dari server.'
                    );
                });
            });

            // Simpan No HP Cepat dari Modal
            $('#btnSimpanNoHpQuick').on('click', function () {
                var guruId = $('#waJadwalGuruId').val();
                var nohp = $('#waJadwalTargetNo').val().trim();

                if (!nohp) {
                    Swal.fire('Perhatian', 'Nomor WhatsApp tidak boleh kosong.', 'warning');
                    return;
                }

                var $btn = $(this);
                $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...');

                $.post('<?= site_url("guru/update_nohp_ajax") ?>', { guru_id: guruId, guru_nohp: nohp }, function (res) {
                    $btn.prop('disabled', false).html('<i class="bi bi-save me-1"></i> Simpan ke Profil');
                    if (res.status) {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: res.message,
                            showConfirmButton: false,
                            timer: 2000
                        });
                        // Update data attribute in button
                        $('.btn-kirim-jadwal-wa[data-guru-id="' + guruId + '"]').data('guru-nohp', nohp);
                    } else {
                        Swal.fire('Gagal', res.message, 'error');
                    }
                }, 'json').fail(function () {
                    $btn.prop('disabled', false).html('<i class="bi bi-save me-1"></i> Simpan ke Profil');
                    Swal.fire('Error', 'Gagal menghubungi server.', 'error');
                });
            });

            // Submit Kirim Jadwal via WA
            $('#btnSubmitKirimJadwalWA').on('click', function () {
                var guruId = $('#waJadwalGuruId').val();
                var targetNo = $('#waJadwalTargetNo').val().trim();
                var pesan = $('#waJadwalPesanPreview').val().trim();

                if (!targetNo) {
                    Swal.fire('Nomor Kosong', 'Silakan masukkan nomor WhatsApp guru tujuan.', 'warning');
                    $('#waJadwalTargetNo').focus();
                    return;
                }

                if (!pesan) {
                    Swal.fire('Pesan Kosong', 'Isi pesan jadwal tidak boleh kosong.', 'warning');
                    return;
                }

                var $btn = $(this);
                var originalHtml = $btn.html();
                $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Mengirim via WA Gateway...');
                $('#waJadwalAlertBox').removeClass('d-none alert-success alert-danger alert-warning').addClass('alert-info').html(
                    '<span class="spinner-border spinner-border-sm me-2"></span>Sedang mengirim pesan ke WhatsApp ' + targetNo + '...'
                );

                $.post('<?= site_url("guru/kirim_jadwal_wa") ?>', {
                    guru_id: guruId,
                    target_nohp: targetNo,
                    pesan: pesan
                }, function (res) {
                    $btn.prop('disabled', false).html(originalHtml);
                    if (res.status) {
                        $('#waJadwalAlertBox').removeClass('alert-info alert-danger alert-warning').addClass('alert-success').html(
                            '<i class="bi bi-check-circle-fill me-2"></i>' + res.message
                        );
                        Swal.fire({
                            icon: 'success',
                            title: 'Pesan Terkirim!',
                            text: res.message,
                            confirmButtonColor: '#10b981'
                        }).then(() => {
                            var modalEl = document.getElementById('modalKirimJadwalWA');
                            var modal = bootstrap.Modal.getInstance(modalEl);
                            if (modal) modal.hide();
                            location.reload();
                        });
                    } else {
                        $('#waJadwalAlertBox').removeClass('alert-info alert-success').addClass('alert-danger').html(
                            '<i class="bi bi-x-circle-fill me-2"></i>' + res.message
                        );
                        Swal.fire({
                            icon: 'error',
                            title: 'Pengiriman Gagal',
                            text: res.message
                        });
                    }
                }, 'json').fail(function () {
                    $btn.prop('disabled', false).html(originalHtml);
                    $('#waJadwalAlertBox').removeClass('alert-info alert-success').addClass('alert-danger').html(
                        '<i class="bi bi-x-circle-fill me-2"></i>Terjadi kesalahan komunikasi dengan server.'
                    );
                    Swal.fire('Error', 'Terjadi kesalahan jaringan atau server.', 'error');
                });
            });

            // ==========================================
            // BROADCAST JADWAL WA KE SELURUH GURU
            // ==========================================
            var broadcastData = [];
            var isBroadcasting = false;
            var cancelBroadcast = false;

            function escapeHtml(text) {
                if (!text) return '';
                return String(text)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            // Buka Modal Broadcast
            $('#btnOpenBroadcastWA').on('click', function () {
                var modalEl = document.getElementById('modalBroadcastJadwalWA');
                var modal = new bootstrap.Modal(modalEl);
                modal.show();
                loadBroadcastQueue();
            });

            function loadBroadcastQueue() {
                $('#bcQueueTbody').html(`
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <div class="spinner-border spinner-border-sm text-success me-2"></div> Memuat data antrean jadwal seluruh guru...
                        </td>
                    </tr>
                `);
                $('#btnBcStart').prop('disabled', true);
                $('#btnBcStop').addClass('d-none');
                $('#bcProgressSection').addClass('d-none');

                $.post('<?= site_url("guru/get_broadcast_queue") ?>', {}, function (res) {
                    if (!res.status) {
                        $('#bcQueueTbody').html(`<tr><td colspan="6" class="text-center text-danger py-4">${res.message || 'Gagal memuat antrean.'}</td></tr>`);
                        return;
                    }

                    broadcastData = res.queue || [];
                    $('#bcTotalReady').text(res.total_ready);
                    $('#bcTotalNoNohp').text(res.total_no_nohp);
                    $('#bcTotalNoJadwal').text(res.total_no_jadwal);
                    $('#bcTotalGuru').text(res.total_guru);

                    $('#bcBadgeFilterAll').text(res.total_guru);
                    $('#bcBadgeFilterReady').text(res.total_ready);
                    $('#bcBadgeFilterNoNohp').text(res.total_no_nohp);
                    $('#bcBadgeFilterNoJadwal').text(res.total_no_jadwal);

                    renderBroadcastTable(broadcastData);
                    $('#btnBcStart').prop('disabled', false);
                    updateSelectedSummary();
                }, 'json').fail(function () {
                    $('#bcQueueTbody').html(`<tr><td colspan="6" class="text-center text-danger py-4"><i class="bi bi-x-circle me-1"></i>Gagal terhubung ke server.</td></tr>`);
                });
            }

            function renderBroadcastTable(data) {
                if (!data || data.length === 0) {
                    $('#bcQueueTbody').html('<tr><td colspan="6" class="text-center py-4 text-muted">Tidak ada data guru aktif.</td></tr>');
                    return;
                }

                var html = '';
                data.forEach(function (g) {
                    var isReady = (g.status === 'ready');
                    var checkedAttr = isReady ? 'checked' : '';
                    var disabledAttr = (g.jadwal_count === 0 && !g.guru_nohp) ? 'disabled' : '';

                    var statusBadge = '';
                    if (g.status === 'ready') {
                        statusBadge = '<span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-1"><i class="bi bi-check2-circle me-1"></i>Siap Kirim</span>';
                    } else if (g.status === 'no_nohp') {
                        statusBadge = '<span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-2 py-1"><i class="bi bi-telephone-x me-1"></i>No WA Kosong</span>';
                    } else if (g.status === 'no_jadwal') {
                        statusBadge = '<span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill px-2 py-1"><i class="bi bi-calendar-x me-1"></i>Tanpa Jadwal</span>';
                    } else {
                        statusBadge = '<span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2 py-1"><i class="bi bi-x-circle me-1"></i>Belum Siap</span>';
                    }

                    html += `
                    <tr class="bc-row" data-status="${g.status}" data-guru-id="${g.guru_id}">
                        <td class="text-center">
                            <input class="form-check-input bc-item-check" type="checkbox" value="${g.guru_id}" ${checkedAttr} ${disabledAttr}>
                        </td>
                        <td>
                            <div class="fw-bold text-dark">${escapeHtml(g.guru_nama)}</div>
                            <small class="text-muted" style="font-size: 11px;">NIP: ${escapeHtml(g.guru_nip || '-')}</small>
                        </td>
                        <td>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light text-success"><i class="bi bi-whatsapp"></i></span>
                                <input type="text" class="form-control bc-input-nohp" 
                                       data-guru-id="${g.guru_id}" 
                                       value="${escapeHtml(g.guru_nohp || '')}" 
                                       placeholder="08123456789">
                                <button class="btn btn-outline-secondary btn-save-inline-nohp" type="button" data-guru-id="${g.guru_id}" title="Simpan No WA ke profil">
                                    <i class="bi bi-check-lg"></i>
                                </button>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border small">${escapeHtml(g.guru_mapel || '-')}</span>
                        </td>
                        <td class="text-center">
                            <span class="badge ${g.jadwal_count > 0 ? 'bg-primary-subtle text-primary border border-primary-subtle' : 'bg-secondary-subtle text-secondary'} rounded-pill px-2 py-1 fw-bold">
                                ${g.jadwal_count} Sesi
                            </span>
                        </td>
                        <td class="text-center bc-status-cell">
                            ${statusBadge}
                        </td>
                    </tr>
                    `;
                });

                $('#bcQueueTbody').html(html);
            }

            // Simpan Inline No HP
            $(document).on('click', '.btn-save-inline-nohp', function () {
                var guruId = $(this).data('guru-id');
                var $input = $(`.bc-input-nohp[data-guru-id="${guruId}"]`);
                saveInlineNoHp(guruId, $input.val().trim(), $(this));
            });

            $(document).on('keypress', '.bc-input-nohp', function (e) {
                if (e.which === 13) {
                    var guruId = $(this).data('guru-id');
                    var $btn = $(this).siblings('.btn-save-inline-nohp');
                    saveInlineNoHp(guruId, $(this).val().trim(), $btn);
                }
            });

            function saveInlineNoHp(guruId, nohp, $btn) {
                if (!nohp) {
                    Swal.fire({ toast: true, position: 'top-end', icon: 'warning', title: 'Nomor WA tidak boleh kosong', timer: 1500, showConfirmButton: false });
                    return;
                }
                $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');

                $.post('<?= site_url("guru/update_nohp_ajax") ?>', { guru_id: guruId, guru_nohp: nohp }, function (res) {
                    $btn.prop('disabled', false).html('<i class="bi bi-check-lg"></i>');
                    if (res.status) {
                        Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'No WA tersimpan ke profil', timer: 1500, showConfirmButton: false });
                        
                        var targetGuru = broadcastData.find(g => g.guru_id == guruId);
                        if (targetGuru) {
                            targetGuru.guru_nohp = nohp;
                            if (targetGuru.jadwal_count > 0) {
                                targetGuru.status = 'ready';
                                var $row = $(`.bc-row[data-guru-id="${guruId}"]`);
                                $row.attr('data-status', 'ready');
                                $row.find('.bc-status-cell').html('<span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-1"><i class="bi bi-check2-circle me-1"></i>Siap Kirim</span>');
                                $row.find('.bc-item-check').prop('disabled', false).prop('checked', true);
                            }
                        }
                        recalculateStats();
                        updateSelectedSummary();
                    } else {
                        Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: res.message, timer: 2000, showConfirmButton: false });
                    }
                }, 'json').fail(function () {
                    $btn.prop('disabled', false).html('<i class="bi bi-check-lg"></i>');
                    Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: 'Gagal menghubungi server', timer: 1500, showConfirmButton: false });
                });
            }

            function recalculateStats() {
                var ready = 0, noNohp = 0, noJadwal = 0;
                broadcastData.forEach(function (g) {
                    var hasNohp = g.guru_nohp && g.guru_nohp.replace(/[^0-9]/g, '').length >= 8;
                    if (hasNohp && g.jadwal_count > 0) {
                        ready++;
                    } else if (!hasNohp) {
                        noNohp++;
                    } else if (g.jadwal_count === 0) {
                        noJadwal++;
                    }
                });
                $('#bcTotalReady').text(ready);
                $('#bcTotalNoNohp').text(noNohp);
                $('#bcTotalNoJadwal').text(noJadwal);

                $('#bcBadgeFilterReady').text(ready);
                $('#bcBadgeFilterNoNohp').text(noNohp);
                $('#bcBadgeFilterNoJadwal').text(noJadwal);
            }

            // Filter Tabs
            $('.btn-bc-filter').on('click', function () {
                $('.btn-bc-filter').removeClass('active');
                $(this).addClass('active');
                var filter = $(this).data('filter');
                applyFilter(filter);
            });

            function applyFilter(filter) {
                var search = $('#bcSearchTable').val().toLowerCase();
                $('.bc-row').each(function () {
                    var status = $(this).attr('data-status');
                    var text = $(this).text().toLowerCase();
                    var matchFilter = (filter === 'all' || status === filter);
                    var matchSearch = (!search || text.indexOf(search) > -1);

                    if (matchFilter && matchSearch) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });
                updateSelectedSummary();
            }

            // Live Search di Tabel Antrean
            $('#bcSearchTable').on('keyup', function () {
                var activeFilter = $('.btn-bc-filter.active').data('filter') || 'all';
                applyFilter(activeFilter);
            });

            // Checkbox Controls
            $('#bcMasterCheckbox').on('change', function () {
                var checked = $(this).is(':checked');
                $('.bc-row:visible .bc-item-check:not(:disabled)').prop('checked', checked);
                updateSelectedSummary();
            });

            $(document).on('change', '.bc-item-check', function () {
                updateSelectedSummary();
            });

            $('#btnBcSelectAll').on('click', function () {
                $('.bc-row:visible .bc-item-check:not(:disabled)').prop('checked', true);
                $('#bcMasterCheckbox').prop('checked', true);
                updateSelectedSummary();
            });

            $('#btnBcDeselectAll').on('click', function () {
                $('.bc-row:visible .bc-item-check').prop('checked', false);
                $('#bcMasterCheckbox').prop('checked', false);
                updateSelectedSummary();
            });

            function updateSelectedSummary() {
                var count = $('.bc-item-check:checked').length;
                $('#bcSelectedSummary').text(count + ' guru terpilih');
            }

            // Jalankan Broadcast
            $('#btnBcStart').on('click', function () {
                var selectedIds = [];
                $('.bc-item-check:checked').each(function () {
                    selectedIds.push($(this).val());
                });

                if (selectedIds.length === 0) {
                    Swal.fire('Belum Ada Guru Dipilih', 'Silakan centang guru yang ingin dikirimi jadwal mengajar.', 'warning');
                    return;
                }

                var itemsToBroadcast = [];
                selectedIds.forEach(function (id) {
                    var item = broadcastData.find(g => g.guru_id == id);
                    if (item) {
                        var inputVal = $(`.bc-input-nohp[data-guru-id="${id}"]`).val().trim();
                        itemsToBroadcast.push({
                            guru_id: item.guru_id,
                            guru_nama: item.guru_nama,
                            nohp: inputVal || item.guru_nohp,
                            jadwal_count: item.jadwal_count
                        });
                    }
                });

                // Validasi nomor WA
                var invalidNoHp = itemsToBroadcast.filter(i => !i.nohp || i.nohp.replace(/[^0-9]/g, '').length < 8);
                if (invalidNoHp.length > 0) {
                    Swal.fire({
                        title: 'Nomor WA Belum Lengkap',
                        text: `Terdapat ${invalidNoHp.length} guru terpilih yang belum memiliki nomor WhatsApp valid (minimal 8 digit). Harap lengkapi nomor WA atau hilangkan centang guru tersebut.`,
                        icon: 'warning'
                    });
                    return;
                }

                var delayMs = parseInt($('#bcDelayInterval').val(), 10) || 2000;
                var catatan = $('#bcCatatanTambahan').val().trim();

                Swal.fire({
                    title: 'Mulai Broadcast Jadwal?',
                    html: `Akan mengirim jadwal mengajar resmi ke <b>${itemsToBroadcast.length} guru</b> terpilih via WhatsApp Gateway.<br><small class="text-muted"><i class="bi bi-clock-history me-1"></i>Jeda aman antar pesan: ${delayMs/1000} detik</small>`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#10b981',
                    confirmButtonText: '<i class="bi bi-broadcast me-1"></i> Ya, Mulai Sekarang!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then(async (result) => {
                    if (result.isConfirmed) {
                        runBroadcastQueue(itemsToBroadcast, delayMs, catatan);
                    }
                });
            });

            $('#btnBcStop').on('click', function () {
                cancelBroadcast = true;
                $(this).prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Menghentikan...');
            });

            async function runBroadcastQueue(items, delayMs, catatan) {
                isBroadcasting = true;
                cancelBroadcast = false;

                $('#btnBcStart').addClass('d-none');
                $('#btnBcStop').removeClass('d-none').prop('disabled', false).html('<i class="bi bi-pause-fill me-1"></i> Jeda / Hentikan');
                $('#btnBcClose').prop('disabled', true);
                $('#btnDismissBroadcastModal').prop('disabled', true);
                $('.bc-item-check').prop('disabled', true);
                $('.bc-input-nohp').prop('disabled', true);
                $('.btn-save-inline-nohp').prop('disabled', true);

                $('#bcProgressSection').removeClass('d-none');
                var total = items.length;
                var successCount = 0;
                var failCount = 0;

                $('#bcProgressBar').css('width', '0%').attr('aria-valuenow', 0).text('0%');
                $('#bcCountSuccess').text(0);
                $('#bcCountFailed').text(0);
                $('#bcCountPending').text(total);

                for (var i = 0; i < total; i++) {
                    if (cancelBroadcast) {
                        $('#bcCurrentStatusText').html('<span class="text-warning fw-bold"><i class="bi bi-exclamation-triangle-fill me-1"></i> Broadcast dihentikan oleh pengguna.</span>');
                        break;
                    }

                    var item = items[i];
                    var currentIndex = i + 1;
                    var percent = Math.round((currentIndex / total) * 100);

                    $('#bcCurrentStatusText').html(`<i class="bi bi-arrow-repeat spinning me-1 text-primary"></i> [${currentIndex}/${total}] Mengirim jadwal ke <b>${escapeHtml(item.guru_nama)}</b> (${escapeHtml(item.nohp)})...`);

                    var $row = $(`.bc-row[data-guru-id="${item.guru_id}"]`);
                    $row.find('.bc-status-cell').html('<span class="badge bg-info-subtle text-info border border-info-subtle rounded-pill px-2 py-1"><i class="bi bi-hourglass-split me-1"></i>Mengirim...</span>');

                    try {
                        var response = await $.ajax({
                            url: '<?= site_url("guru/kirim_jadwal_wa") ?>',
                            type: 'POST',
                            data: {
                                guru_id: item.guru_id,
                                target_nohp: item.nohp,
                                catatan_tambahan: catatan
                            },
                            dataType: 'json'
                        });

                        if (response && response.status) {
                            successCount++;
                            $row.find('.bc-status-cell').html('<span class="badge bg-success rounded-pill px-2 py-1 text-white shadow-sm"><i class="bi bi-check-circle-fill me-1"></i>Terkirim ✅</span>');
                        } else {
                            failCount++;
                            var errMsg = response ? (response.detail || response.message || 'Gagal') : 'Gagal';
                            $row.find('.bc-status-cell').html(`<span class="badge bg-danger rounded-pill px-2 py-1 text-white shadow-sm" title="${escapeHtml(errMsg)}"><i class="bi bi-x-circle-fill me-1"></i>Gagal ❌</span>`);
                        }
                    } catch (err) {
                        failCount++;
                        $row.find('.bc-status-cell').html('<span class="badge bg-danger rounded-pill px-2 py-1 text-white shadow-sm"><i class="bi bi-x-circle-fill me-1"></i>Error Koneksi</span>');
                    }

                    $('#bcCountSuccess').text(successCount);
                    $('#bcCountFailed').text(failCount);
                    $('#bcCountPending').text(total - currentIndex);
                    $('#bcProgressBar').css('width', percent + '%').attr('aria-valuenow', percent).text(percent + '%');

                    if (i < total - 1 && !cancelBroadcast) {
                        await new Promise(resolve => setTimeout(resolve, delayMs));
                    }
                }

                isBroadcasting = false;
                $('#btnBcStart').removeClass('d-none');
                $('#btnBcStop').addClass('d-none');
                $('#btnBcClose').prop('disabled', false);
                $('#btnDismissBroadcastModal').prop('disabled', false);
                $('.bc-item-check').prop('disabled', false);
                $('.bc-input-nohp').prop('disabled', false);
                $('.btn-save-inline-nohp').prop('disabled', false);

                if (cancelBroadcast) {
                    Swal.fire({
                        title: 'Broadcast Dijeda / Dihentikan',
                        html: `Pengiriman dihentikan oleh pengguna.<br><br><b>${successCount}</b> berhasil dikirim, <b>${failCount}</b> gagal, <b>${total - successCount - failCount}</b> belum diproses.`,
                        icon: 'info'
                    });
                } else {
                    $('#bcCurrentStatusText').html('<span class="text-success fw-bold"><i class="bi bi-check-all me-1"></i> Seluruh antrean pengiriman broadcast telah selesai diproses!</span>');
                    Swal.fire({
                        title: 'Broadcast Selesai!',
                        html: `Pengiriman jadwal mengajar resmi ke seluruh guru telah selesai diproses.<br><br><span class="badge bg-success px-3 py-2 fs-6 mb-2"><i class="bi bi-check-circle-fill me-1"></i> ${successCount} Terkirim Berhasil</span><br><span class="badge bg-danger px-3 py-2 fs-6"><i class="bi bi-x-circle-fill me-1"></i> ${failCount} Gagal</span>`,
                        icon: successCount > 0 ? 'success' : 'warning',
                        confirmButtonColor: '#10b981'
                    });
                }
            }
        });
    })();

    // GTK Data Map & Dynamic Edit / Photo Preview Logic
    (function () {
        <?php
        $gtk_map = [];
        $base_foto_url = base_url('assets/foto_guru/');
        if (!empty($all_modals_guru)) {
            foreach ($all_modals_guru as $g) {
                $has_custom_foto = !empty($g->foto)
                    && $g->foto !== 'default.png'
                    && $g->foto !== 'default.jpg';
                $foto_src = (!empty($g->foto) && file_exists(FCPATH . 'assets/foto_guru/' . $g->foto))
                    ? $base_foto_url . $g->foto
                    : $default_gtk_avatar;

                $jk_raw = strtolower(trim((string) ($g->guru_jk ?? '')));
                $jk_norm = ($jk_raw === 'p' || $jk_raw === 'perempuan') ? 'Perempuan' : 'Laki-laki';

                $tgl_raw = (string) ($g->guru_tgl_lahir ?? '');
                $tgl_val = ($tgl_raw !== '' && $tgl_raw !== '0000-00-00' && $tgl_raw !== '1970-01-01')
                    ? date('Y-m-d', strtotime($tgl_raw))
                    : '';

                $gtk_map[(string) $g->guru_id] = [
                    'guru_id'                 => (int) $g->guru_id,
                    'guru_namalengkap'        => (string) ($g->guru_namalengkap ?? ''),
                    'guru_nip'                => (string) ($g->guru_nip ?? ''),
                    'guru_nuptk'              => (string) ($g->guru_nuptk ?? ''),
                    'guru_nik'                => (string) ($g->guru_nik ?? ''),
                    'guru_jk'                 => $jk_norm,
                    'guru_tempat_lahir'       => (string) ($g->guru_tempat_lahir ?? ''),
                    'guru_tgl_lahir'          => $tgl_val,
                    'guru_pendidikan'         => (string) ($g->guru_pendidikan ?? ''),
                    'guru_mapel'              => (string) ($g->guru_mapel ?? ''),
                    'guru_jabatan'            => (string) ($g->guru_jabatan ?? ''),
                    'guru_status_kepegawaian' => (string) ($g->guru_status_kepegawaian ?? ''),
                    'guru_golongan'           => (string) ($g->guru_golongan ?? ''),
                    'guru_nohp'               => (string) ($g->guru_nohp ?? ''),
                    'guru_email'              => (string) ($g->guru_email ?? ''),
                    'guru_alamat'             => (string) ($g->guru_alamat ?? ''),
                    'status'                  => isset($g->status) ? (string) $g->status : '1',
                    'foto_url'                => $foto_src,
                    'has_custom_foto'         => $has_custom_foto
                ];
            }
        }
        ?>
        const GTK_DEFAULT_AVATAR = <?= json_encode($default_gtk_avatar, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
        const GTK_DATA_MAP = <?= json_encode($gtk_map, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
        let activeEditCurrentFotoUrl = GTK_DEFAULT_AVATAR;

        function openEditGtkModal(guruId) {
            const d = GTK_DATA_MAP[String(guruId)];
            if (!d) return;

            document.getElementById('edit_guru_id').value = d.guru_id;
            document.getElementById('edit_guru_namalengkap').value = d.guru_namalengkap;
            document.getElementById('edit_guru_nip').value = d.guru_nip;
            document.getElementById('edit_guru_nuptk').value = d.guru_nuptk;
            document.getElementById('edit_guru_nik').value = d.guru_nik;
            document.getElementById('edit_guru_jk').value = d.guru_jk;
            document.getElementById('edit_guru_tempat_lahir').value = d.guru_tempat_lahir;
            document.getElementById('edit_guru_tgl_lahir').value = d.guru_tgl_lahir;
            document.getElementById('edit_guru_pendidikan').value = d.guru_pendidikan;
            document.getElementById('edit_guru_mapel').value = d.guru_mapel;
            document.getElementById('edit_guru_jabatan').value = d.guru_jabatan;
            document.getElementById('edit_guru_status_kepegawaian').value = d.guru_status_kepegawaian;
            document.getElementById('edit_guru_golongan').value = d.guru_golongan;
            document.getElementById('edit_status').value = d.status;
            document.getElementById('edit_guru_nohp').value = d.guru_nohp;
            document.getElementById('edit_guru_email').value = d.guru_email;
            document.getElementById('edit_guru_alamat').value = d.guru_alamat;

            activeEditCurrentFotoUrl = d.foto_url || GTK_DEFAULT_AVATAR;
            const editPreview = document.getElementById('edit_foto_preview');
            const editInput = document.getElementById('edit_foto_input');
            const editReset = document.getElementById('edit_foto_reset_btn');
            const hapusWrap = document.getElementById('edit_hapus_foto_wrap');
            const hapusCheck = document.getElementById('edit_hapus_foto');

            if (editPreview) editPreview.src = activeEditCurrentFotoUrl;
            if (editInput) editInput.value = '';
            if (editReset) editReset.classList.add('d-none');
            if (hapusCheck) hapusCheck.checked = false;
            if (hapusWrap) hapusWrap.classList.toggle('d-none', !d.has_custom_foto);

            const modalEl = document.getElementById('modalUpdateGuru');
            if (modalEl) {
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            }
        }

        $(document).on('click', '.btn-edit-guru', function () {
            openEditGtkModal($(this).data('guru-id'));
        });

        $(document).on('click', '.btn-jump-edit-gtk', function () {
            const guruId = $(this).data('guru-id');
            setTimeout(function () { openEditGtkModal(guruId); }, 250);
        });

        // Live preview saat pilih file foto baru
        $(document).on('change', '.gtk-foto-input', function () {
            const mode = $(this).data('mode');
            const previewEl = document.getElementById(mode + '_foto_preview');
            const resetBtn = document.getElementById(mode + '_foto_reset_btn');
            const file = this.files && this.files[0];

            if (!file) {
                if (previewEl) {
                    previewEl.src = (mode === 'edit') ? activeEditCurrentFotoUrl : GTK_DEFAULT_AVATAR;
                }
                if (resetBtn) resetBtn.classList.add('d-none');
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                this.value = '';
                if (resetBtn) resetBtn.classList.add('d-none');
                if (typeof Swal !== 'undefined') {
                    Swal.fire('Ukuran Foto Terlalu Besar', 'Maksimal ukuran file foto adalah 2 MB.', 'warning');
                } else {
                    alert('Maksimal ukuran file foto adalah 2 MB.');
                }
                return;
            }

            const reader = new FileReader();
            reader.onload = function (ev) {
                if (previewEl) previewEl.src = ev.target.result;
            };
            reader.readAsDataURL(file);

            if (resetBtn) resetBtn.classList.remove('d-none');
            if (mode === 'edit') {
                const hapusCheck = document.getElementById('edit_hapus_foto');
                if (hapusCheck) hapusCheck.checked = false;
            }
        });

        $(document).on('click', '.gtk-foto-reset-btn', function () {
            const mode = $(this).data('mode');
            const inputEl = document.getElementById(mode + '_foto_input');
            const previewEl = document.getElementById(mode + '_foto_preview');
            if (inputEl) inputEl.value = '';
            if (previewEl) previewEl.src = (mode === 'edit') ? activeEditCurrentFotoUrl : GTK_DEFAULT_AVATAR;
            $(this).addClass('d-none');
        });

        $('#edit_hapus_foto').on('change', function () {
            const previewEl = document.getElementById('edit_foto_preview');
            const inputEl = document.getElementById('edit_foto_input');
            const resetBtn = document.getElementById('edit_foto_reset_btn');
            if (this.checked) {
                if (inputEl) inputEl.value = '';
                if (resetBtn) resetBtn.classList.add('d-none');
                if (previewEl) previewEl.src = GTK_DEFAULT_AVATAR;
            } else if (previewEl) {
                previewEl.src = activeEditCurrentFotoUrl;
            }
        });
    })();
</script>

<style>
    .spinning { animation: spin 1s linear infinite; }
    @keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
    .gtk-modal-scroll::-webkit-scrollbar { width: 8px; }
    .gtk-modal-scroll::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 8px; }
    .gtk-modal-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 8px; }
    .gtk-modal-scroll::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
</style>