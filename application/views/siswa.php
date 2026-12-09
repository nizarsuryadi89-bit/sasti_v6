<?php
$roles_sess = $this->session->userdata('roles');
$roles_arr = is_array($roles_sess) ? $roles_sess : [];
$is_admin = ($this->session->userdata('level') == 'administrator');
$is_walikelas_role = in_array('walikelas', $roles_arr);
$is_bk_role = in_array('bk', $roles_arr) || $this->session->userdata('is_bk');
$my_guru_id = $this->session->userdata('guru_id');
?>
<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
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
        background: white;
        border-radius: 16px;
        padding: 1.25rem 1.5rem;
        color: var(--p-dark);
        margin-bottom: 1.5rem;
        position: relative;
        overflow: hidden;
        box-shadow: var(--card-shadow);
        border: 1px solid #f1f5f9;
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
        padding: 1rem;
        gap: 1rem;
    }

    .stat-icon-siswa {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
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

    .table-premium tbody td {
        padding: 1rem;
        vertical-align: middle;
        border-bottom: 1px solid #f8fafc;
        font-size: 0.9rem;
    }

    .nav-pills-premium {
        background: white;
        padding: 0.5rem;
        border-radius: 16px;
        display: inline-flex;
        box-shadow: var(--card-shadow);
        margin-bottom: 1.5rem;
    }

    .nav-pills-premium .nav-link {
        border-radius: 12px;
        padding: 0.75rem 1.5rem;
        color: #64748b;
        font-weight: 600;
        transition: 0.2s;
    }

    .nav-pills-premium .nav-link.active {
        background: var(--p-primary);
        color: white;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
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

    .sop-badge {
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        color: white;
        cursor: pointer;
        transition: 0.3s;
    }

    .sop-badge:hover {
        transform: scale(1.1);
    }

    /* Drag & Drop Zone Styles */
    .upload-drop-zone {
        height: 160px;
        border: 2px dashed #cbd5e1;
        border-radius: 16px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background: #f8fafc;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        margin-bottom: 1rem;
    }

    .upload-drop-zone:hover,
    .upload-drop-zone.dragover {
        border-color: var(--p-primary);
        background: rgba(79, 70, 229, 0.05);
    }

    .upload-drop-zone.dragover {
        transform: scale(1.02);
        box-shadow: 0 0 20px rgba(79, 70, 229, 0.1);
    }

    .upload-drop-zone i {
        font-size: 2.5rem;
        color: #94a3b8;
        margin-bottom: 0.5rem;
        transition: 0.3s;
    }

    .upload-drop-zone:hover i,
    .upload-drop-zone.dragover i {
        color: var(--p-primary);
        transform: translateY(-5px);
    }

    .upload-drop-zone p {
        margin: 0;
        color: #64748b;
        font-size: 0.9rem;
        font-weight: 500;
    }

    .drop-zone-preview {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: contain;
        background: white;
        display: none;
    }

    .drop-zone-remove {
        position: absolute;
        top: 10px;
        right: 10px;
        width: 28px;
        height: 28px;
        background: rgba(239, 68, 68, 0.9);
        color: white;
        border-radius: 50%;
        display: none;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 10;
        border: none;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
    }

    .drop-zone-remove:hover {
        background: #ef4444;
        transform: scale(1.1);
    }

    @media (max-width: 768px) {
        .pengguna-body {
            padding: 1rem;
        }

        .premium-hero {
            padding: 1.5rem;
            text-align: center;
        }

        .nav-pills-premium {
            display: flex;
            width: 100%;
            overflow-x: auto;
        }
    }

    /* Styling untuk Filter Combo Box & Search Box Sesuai Mockup */
    .search-box-wrapper {
        border: 1px solid #cbd5e1;
        transition: all 0.25s ease;
    }

    .search-box-wrapper:focus-within {
        border-color: #4f46e5 !important;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15) !important;
    }

    #filterKelasSelect,
    #filterRombelSelect {
        border: 1px solid #cbd5e1;
        border-radius: 50rem;
        padding: 0.5rem 2.25rem 0.5rem 1.25rem;
        font-weight: 600;
        color: #334155;
        background-color: white;
        transition: all 0.25s ease;
        cursor: pointer;
    }

    #filterKelasSelect:hover,
    #filterRombelSelect:hover {
        border-color: #94a3b8;
    }

    #filterKelasSelect:focus,
    #filterRombelSelect:focus {
        border-color: #4f46e5 !important;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15) !important;
        outline: none;
    }

    #btnResetFilter {
        border: 1px solid #cbd5e1 !important;
        border-radius: 50rem;
        transition: all 0.25s ease;
    }

    #btnResetFilter:hover {
        background-color: #f1f5f9 !important;
        border-color: #94a3b8 !important;
        color: #0f172a !important;
    }

    .dataTables_filter {
        display: none !important;
    }
</style>

<div class="pengguna-body">
    <!-- Header Section -->
    <?php
    ob_start();
    ?>
    <button type="button" class="btn btn-light bg-white border-0 shadow-sm rounded-pill px-3 py-2 fw-semibold text-dark d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modalSOP" style="font-size: 0.85rem;">
        <i class="bi bi-question-circle-fill text-primary fs-6"></i> Panduan SOP
    </button>
    <?php if ($this->session->userdata('level') == 'administrator'): ?>
        <!-- Dropdown Cetak & QR -->
        <div class="dropdown">
            <button class="btn btn-light bg-white border-0 shadow-sm rounded-pill px-3 py-2 fw-semibold text-dark dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 0.85rem;">
                <i class="bi bi-printer-fill text-primary"></i> Cetak & QR
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow rounded-4 border-0 p-2" style="font-size: 0.85rem;">
                <li><a class="dropdown-item rounded-3 py-2" href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#modalCetakQR"><i class="bi bi-qr-code text-primary me-2"></i> Cetak Data QR</a></li>
                <li><a class="dropdown-item rounded-3 py-2" href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#modalCetakPasFoto"><i class="bi bi-images text-danger me-2"></i> Cetak Pas Foto 3x4</a></li>
                <li><a class="dropdown-item rounded-3 py-2" href="javascript:void(0)" id="btnBukuIndukMasal"><i class="bi bi-journal-album text-warning me-2"></i> Cetak Buku Induk Masal</a></li>
                <li><a class="dropdown-item rounded-3 py-2" href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#modalDownloadQR"><i class="bi bi-download text-info me-2"></i> Download Semua QR</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item rounded-3 py-2" href="<?= site_url('siswa/kartu_siswa') ?>"><i class="bi bi-card-text text-success me-2"></i> Cetak Kartu Siswa</a></li>
            </ul>
        </div>

        <!-- Dropdown Data Excel -->
        <div class="dropdown">
            <button class="btn btn-light bg-white border-0 shadow-sm rounded-pill px-3 py-2 fw-semibold text-dark dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 0.85rem;">
                <i class="bi bi-file-earmark-excel-fill text-success"></i> Data Excel
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow rounded-4 border-0 p-2" style="font-size: 0.85rem;">
                <li><a class="dropdown-item rounded-3 py-2" href="<?= site_url('siswa/export_siswa_excel') ?>" id="btnExportExcel"><i class="bi bi-file-earmark-arrow-down-fill text-success me-2"></i> Export Excel</a></li>
                <li><a class="dropdown-item rounded-3 py-2" href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#modalImportSiswa"><i class="bi bi-file-earmark-arrow-up-fill text-primary me-2"></i> Import Excel</a></li>
            </ul>
        </div>

        <!-- Dropdown Fitur & Masal -->
        <div class="dropdown">
            <button class="btn btn-light bg-white border-0 shadow-sm rounded-pill px-3 py-2 fw-semibold text-dark dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 0.85rem;">
                <i class="bi bi-grid-fill text-secondary"></i> Fitur & Masal
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow rounded-4 border-0 p-2" style="font-size: 0.85rem;">
                <li><a class="dropdown-item rounded-3 py-2" href="javascript:void(0)" id="btnLuluskanMasal"><i class="bi bi-mortarboard-fill text-success me-2"></i> Luluskan Masal</a></li>
                <li><a class="dropdown-item rounded-3 py-2" href="<?= site_url('siswa/update_rfid') ?>"><i class="bi bi-credit-card-2-front text-primary me-2"></i> Update RFID</a></li>
            </ul>
        </div>

        <!-- Tambah Siswa Button -->
        <button type="button" class="btn btn-primary rounded-pill px-3 py-2 fw-bold text-white shadow-sm d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modalTambahSiswa" style="background-color: #0066ff; border-color: #0066ff; font-size: 0.85rem;">
            <i class="bi bi-plus-circle-fill"></i> Tambah Siswa
        </button>
    <?php endif; ?>
    <?php
    $header_actions = ob_get_clean();

    $this->load->view('components/header', [
        'title' => 'Manajemen Data Siswa 🎓',
        'subtitle' => 'Kelola informasi murid, presensi wajah, dan database akademik.',
        'actions' => '<div class="d-flex gap-2 flex-wrap justify-content-md-end align-items-center">' . $header_actions . '</div>'
    ]);
    ?>


    <!-- Search & Filter Bar Sesuai Mockup Gambar -->
    <div class="p-card mb-4 border-0 shadow-sm bg-white" style="border-radius: 16px;">
        <div class="card-body p-3">
            <div class="d-flex align-items-center flex-wrap gap-3">
                <!-- Search Box dengan Icon & Tombol Cari di Dalam -->
                <div class="search-box-wrapper d-flex align-items-center bg-white border rounded-pill px-2 py-1 shadow-none" style="flex: 1 1 320px; max-width: 440px; border-color: #cbd5e1 !important;">
                    <i class="bi bi-search text-primary ms-2 fs-6"></i>
                    <input type="text" id="cariSiswaInput" class="form-control border-0 bg-transparent shadow-none ps-2 pe-2" placeholder="Cari nama, NIS, NIK, alamat..." style="font-size: 0.9rem;">
                    <button class="btn btn-primary rounded-pill px-3 py-1 fw-semibold text-white d-flex align-items-center gap-1 shadow-sm" type="button" id="btnCariSiswa" style="background-color: #4338ca; border-color: #4338ca; font-size: 0.85rem;">
                        <i class="bi bi-search"></i> Cari
                    </button>
                </div>

                <!-- Dropdown Tingkat -->
                <div style="min-width: 170px;">
                    <select id="filterKelasSelect" class="form-select rounded-pill border fw-semibold text-dark shadow-none" style="border-color: #cbd5e1 !important; font-size: 0.9rem; padding: 0.5rem 2rem 0.5rem 1.25rem;">
                        <option value="semua" selected>Semua Tingkat</option>
                        <option value="x">Kelas X</option>
                        <option value="xi">Kelas XI</option>
                        <option value="xii">Kelas XII</option>
                    </select>
                </div>

                <!-- Dropdown Rombel -->
                <div style="min-width: 190px;">
                    <select id="filterRombelSelect" class="form-select rounded-pill border fw-semibold text-dark shadow-none" style="border-color: #cbd5e1 !important; font-size: 0.9rem; padding: 0.5rem 2rem 0.5rem 1.25rem;">
                        <option value="semua" selected>Semua Rombel</option>
                        <?php if (!empty($rombel)): ?>
                            <?php foreach ($rombel as $r): 
                                $opt_nama = trim($r->rombel_nama);
                                $opt_up = strtoupper($opt_nama);
                                $opt_tingkat = '';
                                if (strpos($opt_up, 'XII') === 0 || strpos($opt_up, '12') === 0) $opt_tingkat = 'xii';
                                elseif (strpos($opt_up, 'XI') === 0 || strpos($opt_up, '11') === 0) $opt_tingkat = 'xi';
                                elseif (strpos($opt_up, 'X') === 0 || strpos($opt_up, '10') === 0) $opt_tingkat = 'x';
                            ?>
                                <option value="<?= htmlspecialchars($opt_nama) ?>"
                                    data-tingkat="<?= $opt_tingkat ?>">
                                    <?= htmlspecialchars($opt_nama) ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <!-- Total Siswa Badge & Reset Button -->
                <div class="d-flex align-items-center gap-2 ms-auto">
                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill px-3 py-2 fw-bold d-flex align-items-center gap-1" style="font-size: 0.85rem;" id="badgeTotalSiswa" title="Total Siswa Terfilter">
                        <i class="bi bi-people-fill"></i> <span id="countTotalSiswa"><?= number_format(!empty($siswa) ? count($siswa) : 0, 0, ',', '.') ?></span>
                    </span>
                    <button type="button" id="btnResetFilter" class="btn btn-light bg-white border rounded-pill px-3 py-2 fw-semibold text-secondary shadow-none d-flex align-items-center gap-1" style="border-color: #cbd5e1 !important; font-size: 0.85rem;">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Unified Responsive View -->
    <div class="p-card table-premium mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="tabel-siswa" class="table table-hover mb-0" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" style="width: 40px;">
                                <input type="checkbox" class="form-check-input checkAllSiswa">
                            </th>
                            <th class="text-center" style="width: 60px;">#</th>
                            <th>NIS / NIK</th>
                            <th>Nama Lengkap</th>
                            <th class="text-center" style="width: 80px;">JK</th>
                            <th>Tempat,Tanggal Lahir</th>
                            <th class="text-center">Kelas</th>
                            <th class="text-center">No WA Ortu</th>
                            <th class="text-center">Alamat</th>
                            <th class="text-center" style="width: 200px;">Kelola</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($siswa)): ?>
                            <?php $no = 1;
                            foreach ($siswa as $row): 
                                $r_nama = trim(isset($row->rombel_nama) ? $row->rombel_nama : '');
                                $r_up = strtoupper($r_nama);
                                $r_tingkat = '';
                                if (strpos($r_up, 'XII') === 0 || strpos($r_up, '12') === 0) $r_tingkat = 'xii';
                                elseif (strpos($r_up, 'XI') === 0 || strpos($r_up, '11') === 0) $r_tingkat = 'xi';
                                elseif (strpos($r_up, 'X') === 0 || strpos($r_up, '10') === 0) $r_tingkat = 'x';
                            ?>
                                <tr data-rombel="<?= strtolower(htmlspecialchars($r_nama, ENT_QUOTES)) ?>"
                                    data-tingkat="<?= $r_tingkat ?>">
                                    <td class="text-center">
                                        <input type="checkbox" class="form-check-input check-siswa"
                                            value="<?= isset($row->nim) ? $row->nim : '' ?>">
                                    </td>
                                    <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                                    <td>
                                        <span class="badge bg-primary px-3 py-2 mb-1"><?= isset($row->nim) ? $row->nim : '' ?></span><br>
                                        <?php if(isset($row->nik) && !empty($row->nik)): ?>
                                        <small class="text-muted"><i class="bi bi-credit-card-2-front"></i> <?= $row->nik ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="me-2">
                                                <?php
                                                $has_foto = !empty($row->foto) && file_exists(FCPATH . 'assets/foto_siswa/' . $row->foto);
                                                if ($has_foto):
                                                ?>
                                                <img src="<?= base_url('assets/foto_siswa/' . $row->foto) ?>" alt="Foto"
                                                    class="rounded-circle"
                                                    style="width: 40px; height: 40px; object-fit: cover;">
                                                <?php else:
                                                    $nama = isset($row->nama) ? $row->nama : 'Unknown';
                                                    $words = explode(" ", trim($nama));
                                                    $initials = strtoupper(substr($words[0], 0, 1));
                                                    if(count($words) > 1) {
                                                        $initials .= strtoupper(substr($words[1], 0, 1));
                                                    }
                                                ?>
                                                <div class="rounded-circle d-flex align-items-center justify-content-center bg-light text-secondary fw-bold" 
                                                     style="width: 40px; height: 40px; font-size: 14px; border: 1px solid #e2e8f0; letter-spacing: 1px;">
                                                    <?= $initials ?>
                                                </div>
                                                <?php endif; ?>
                                            </div>
                                            <div>
                                                <div class="fw-semibold">
                                                    <?= htmlspecialchars(isset($row->nama) ? $row->nama : '', ENT_QUOTES) ?>
                                                </div>
                                                <?php if (!empty($row->belajarid_email)): ?>
                                                    <div class="mt-1 d-flex align-items-center gap-1">
                                                        <span class="badge bg-light text-primary border border-primary-subtle rounded-pill px-2 py-0.5 d-inline-flex align-items-center gap-1" style="font-size: 0.72rem; font-family: monospace;">
                                                            <i class="bi bi-google text-primary" style="font-size: 0.65rem;"></i> <?= htmlspecialchars($row->belajarid_email) ?>
                                                        </span>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span
                                            class="badge bg-secondary"><?= (isset($row->jenis_kelamin) ? $row->jenis_kelamin : '') == 'l' ? 'L' : 'P' ?></span>
                                    </td>
                                    <td class="text-muted">
                                        <?= htmlspecialchars(isset($row->tempat_lahir) ? $row->tempat_lahir : '', ENT_QUOTES) ?><br>
                                        <span class="small"><?= htmlspecialchars(isset($row->tgl_lahir) && !empty($row->tgl_lahir) ? date('d F Y', strtotime($row->tgl_lahir)) : '', ENT_QUOTES) ?></span>
                                    </td>
                                    <td class="text-center">
                                        <span
                                            class="badge bg-info text-dark px-3 py-2"><?= htmlspecialchars(isset($row->rombel_nama) ? $row->rombel_nama : '', ENT_QUOTES) ?></span>
                                    </td>
                                    <td class="text-center">
                                        <?php if(isset($row->no_hp_ortu) && !empty($row->no_hp_ortu)): ?>
                                            <a href="https://wa.me/<?= preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $row->no_hp_ortu)) ?>" target="_blank" class="badge bg-success text-decoration-none px-2 py-1">
                                                <i class="bi bi-whatsapp"></i> <?= htmlspecialchars($row->no_hp_ortu) ?>
                                            </a>
                                        <?php else: ?>
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary px-2 py-1">Belum Ada</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-muted small">
                                        <?= nl2br(htmlspecialchars(str_ireplace(['<br>', '<br/>', '<br />'], "\n", isset($row->alamat_lengkap) ? $row->alamat_lengkap : '-'), ENT_QUOTES)) ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="#" class="btn btn-outline-dark btn-action btn-point"
                                                data-nim="<?= isset($row->nim) ? $row->nim : '' ?>" title="Point"><i
                                                    class="bi bi-star-fill"></i></a>
                                            <a href="#" class="btn btn-outline-info btn-action btn-view"
                                                data-nim="<?= isset($row->nim) ? $row->nim : '' ?>" title="Lihat"><i
                                                    class="bi bi-eye-fill"></i></a>
                                            <a href="<?= site_url('siswa/buku_induk/'.(isset($row->nim) ? $row->nim : '')) ?>" 
                                                class="btn btn-outline-primary btn-action" target="_blank" title="Buku Induk"><i
                                                    class="bi bi-book-fill"></i></a>
                                            <?php if(isset($row->latitude) && !empty($row->latitude) && isset($row->longitude) && !empty($row->longitude)): ?>
                                                <a href="#" class="btn btn-outline-success btn-action btn-map"
                                                    data-lat="<?= $row->latitude ?>" data-lng="<?= $row->longitude ?>" data-nama="<?= htmlspecialchars(isset($row->nama) ? $row->nama : '', ENT_QUOTES) ?>" title="Lihat Peta"><i
                                                        class="bi bi-geo-alt-fill"></i></a>
                                            <?php endif; ?>
                                            <?php 
                                            $is_my_walikelas = $is_walikelas_role && (isset($row->walikelas_id) && $row->walikelas_id == $my_guru_id);
                                            $is_my_bk = $is_bk_role && (isset($row->gurubp_id) && $row->gurubp_id == $my_guru_id);
                                            $can_edit_this_row = $is_admin || $is_my_walikelas || $is_my_bk;
                                            ?>
                                            <?php if ($can_edit_this_row): ?>
                                                <a href="<?= site_url('siswa/edit/'.(isset($row->nim) ? $row->nim : '')) ?>" class="btn btn-outline-warning btn-action" title="Edit"><i class="bi bi-pencil-square"></i></a>
                                            <?php endif; ?>
                                            <?php if ($this->session->userdata('level') == 'administrator'): ?>
                                                <a href="#" class="btn btn-outline-danger btn-action btn-delete"
                                                    data-nim="<?= isset($row->nim) ? $row->nim : '' ?>"
                                                    data-nama="<?= htmlspecialchars(isset($row->nama) ? $row->nama : '', ENT_QUOTES) ?>"
                                                    title="Hapus"><i class="bi bi-trash-fill"></i></a>
                                                <?php if (strpos(strtolower(isset($row->rombel_nama) ? $row->rombel_nama : ''), 'xii') !== false): ?>
                                                    <button type="button" class="btn btn-outline-success btn-action btn-luluskan"
                                                        data-nim="<?= isset($row->nim) ? $row->nim : '' ?>"
                                                        data-nama="<?= htmlspecialchars(isset($row->nama) ? $row->nama : '', ENT_QUOTES) ?>"
                                                        title="Luluskan"><i class="bi bi-mortarboard-fill"></i></button>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<!-- Modal SOP Panduan -->
<div class="modal fade" id="modalSOP" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
            <div class="modal-header border-0 p-4"
                style="background: linear-gradient(135deg, #1e293b 0%, #334155 100%); color: white;">
                <div>
                    <h4 class="modal-title fw-bold mb-1">📖 Panduan Standar Operasional (SOP)</h4>
                    <p class="mb-0 opacity-75">Panduan lengkap pengelolaan data siswa sistem SIAGA PATAS.</p>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="row g-0">
                    <div class="col-md-3 bg-light p-4 border-end">
                        <div class="nav flex-column nav-pills gap-2" id="v-pills-tab" role="tablist"
                            aria-orientation="vertical">
                            <button class="nav-link active text-start py-3 px-4 border-0 shadow-none fw-bold"
                                data-bs-toggle="pill" data-bs-target="#sop-overview" type="button">
                                <i class="bi bi-info-circle me-2"></i> Ringkasan
                            </button>
                            <button class="nav-link text-start py-3 px-4 border-0 shadow-none fw-bold"
                                data-bs-toggle="pill" data-bs-target="#sop-tambah" type="button">
                                <i class="bi bi-person-plus me-2"></i> Tambah Data
                            </button>
                            <button class="nav-link text-start py-3 px-4 border-0 shadow-none fw-bold"
                                data-bs-toggle="pill" data-bs-target="#sop-wajah" type="button">
                                <i class="bi bi-person-bounding-box me-2"></i> Scan Wajah
                            </button>
                            <button class="nav-link text-start py-3 px-4 border-0 shadow-none fw-bold"
                                data-bs-toggle="pill" data-bs-target="#sop-rfid" type="button">
                                <i class="bi bi-credit-card me-2"></i> Update RFID
                            </button>
                            <button class="nav-link text-start py-3 px-4 border-0 shadow-none fw-bold"
                                data-bs-toggle="pill" data-bs-target="#sop-lulus" type="button">
                                <i class="bi bi-mortarboard me-2"></i> Luluskan
                            </button>
                        </div>
                    </div>
                    <div class="col-md-9 p-5">
                        <div class="tab-content">
                            <!-- Ringkasan -->
                            <div class="tab-pane fade show active" id="sop-overview">
                                <h5 class="fw-bold mb-4">Wilujeng Sumping! 👋</h5>
                                <p class="text-muted">Halaman ini digunakan untuk mengelola seluruh database siswa.
                                    Berikut adalah elemen kunci yang perlu Anda perhatikan:</p>
                                <div class="row g-4 mt-2">
                                    <div class="col-md-6">
                                        <div class="d-flex gap-3">
                                            <div class="stat-icon-siswa bg-primary bg-opacity-10 text-primary small"
                                                style="width:40px; height:40px;"><i class="bi bi-search"></i></div>
                                            <div>
                                                <h6 class="fw-bold mb-1">Filter & Cari</h6>
                                                <p class="small text-muted">Gunakan tab kelas (X, XI, XII) untuk
                                                    menyaring data dengan cepat.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="d-flex gap-3">
                                            <div class="stat-icon-siswa bg-success bg-opacity-10 text-success small"
                                                style="width:40px; height:40px;"><i class="bi bi-phone"></i></div>
                                            <div>
                                                <h6 class="fw-bold mb-1">Mode Mobile</h6>
                                                <p class="small text-muted">Tampilan akan otomatis berubah menjadi "Card
                                                    List" di handphone.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Tambah Data -->
                            <div class="tab-pane fade" id="sop-tambah">
                                <h5 class="fw-bold mb-4">Menambah Siswa Baru</h5>
                                <div class="alert alert-info border-0 shadow-sm rounded-4 mb-4">
                                    <i class="bi bi-exclamation-circle me-2"></i> Pastikan <strong>NIM/NIS</strong>
                                    tidak duplikat dengan data lama.
                                </div>
                                <ol class="list-group list-group-numbered border-0">
                                    <li class="list-group-item border-0 px-0 py-3">Klik tombol <strong>"Tambah
                                            Siswa"</strong> di pojok kanan atas.</li>
                                    <li class="list-group-item border-0 px-0 py-3">Isi formulir lengkap (Kolom bintang
                                        merah <span class="text-danger">*</span> wajib diisi).</li>
                                    <li class="list-group-item border-0 px-0 py-3">Unggah foto profil yang jelas untuk
                                        mempermudah identifikasi awal.</li>
                                    <li class="list-group-item border-0 px-0 py-3">Klik <strong>"Simpan"</strong> dan
                                        tunggu notifikasi sukses.</li>
                                </ol>
                            </div>

                            <!-- Scan Wajah (MODIFIED: Functional Interface) -->
                            <div class="tab-pane fade" id="sop-wajah">
                                <div class="text-center mb-4">
                                    <div class="stat-icon-wrapper bg-info bg-opacity-10 text-info mx-auto mb-3"
                                        style="width: 70px; height: 70px; font-size: 2rem; border-radius: 20px; display: flex; align-items: center; justify-content: center;">
                                        <i class="bi bi-person-bounding-box"></i>
                                    </div>
                                    <h5 class="fw-bold">Registrasi Biometrik Wajah</h5>
                                    <p class="text-muted small">Cari siswa dan mulai pengambilan data wajah secara
                                        langsung.</p>
                                </div>

                                <div class="p-card bg-white border shadow-sm p-4 rounded-4 mb-4"
                                    style="position: relative;">
                                    <label class="form-label fw-bold mb-2">Pilih Siswa & Mulai Scan:</label>
                                    <div class="input-group mb-3">
                                        <span class="input-group-text bg-light border-0"><i
                                                class="bi bi-search"></i></span>
                                        <input type="text" id="quick_search_face"
                                            class="form-control border-0 bg-light py-2"
                                            placeholder="Ketik Nama atau NIM..." style="border-radius: 0 10px 10px 0;">
                                    </div>

                                    <!-- Search Results Dropdown -->
                                    <div id="quick_face_results"
                                        class="list-group shadow border-0 position-absolute w-100"
                                        style="display: none; z-index: 1050; left: 0; padding: 0 1.5rem;">
                                        <!-- Results will be injected here -->
                                    </div>

                                    <div id="selected_student_area" class="d-none animate__animated animate__fadeIn">
                                        <div class="d-flex align-items-center p-3 bg-light rounded-4 border mb-3">
                                            <div class="stat-icon-sm bg-primary bg-opacity-10 text-primary me-3">
                                                <i class="bi bi-person"></i>
                                            </div>
                                            <div class="flex-grow-1">
                                                <h6 class="fw-bold mb-0" id="selected_face_name">-</h6>
                                                <small class="text-muted" id="selected_face_nim">-</small>
                                            </div>
                                            <div id="selected_face_status">
                                                <span class="badge bg-secondary">Status Unknown</span>
                                            </div>
                                        </div>
                                        <button type="button"
                                            class="btn btn-primary w-100 rounded-pill py-3 fw-bold shadow-sm"
                                            id="btnQuickScanFace">
                                            <i class="bi bi-camera-fill me-2"></i>MULAI SCAN SEKARANG
                                        </button>
                                    </div>
                                </div>

                                <div class="alert alert-warning border-0 rounded-4 small">
                                    <i class="bi bi-info-circle-fill me-2"></i>
                                    Pastikan pencahayaan cukup dan wajah terlihat jelas di kamera saat pengambilan data
                                    unik wajah.
                                </div>
                            </div>

                            <!-- Update RFID -->
                            <div class="tab-pane fade" id="sop-rfid">
                                <h5 class="fw-bold mb-4">Pengkinian Kartu RFID</h5>
                                <p class="text-muted">Jika siswa baru mendapatkan kartu atau kartunya hilang:</p>
                                <div class="p-card bg-primary bg-opacity-10 border-0 p-4">
                                    <p class="mb-0 fw-bold text-primary"><i class="bi bi-info-circle me-2"></i> Gunakan
                                        menu <strong>"Update RFID"</strong> di header. Tempelkan kartu pada reader, lalu
                                        cari NIM siswa yang bersangkutan untuk dipasangkan.</p>
                                </div>
                            </div>

                            <!-- Luluskan -->
                            <div class="tab-pane fade" id="sop-lulus">
                                <h5 class="fw-bold mb-4 text-danger">Mekanisme Kelulusan</h5>
                                <p class="text-muted">Khusus untuk siswa kelas XII yang telah menyelesaikan masa studi:
                                </p>
                                <div class="d-flex align-items-center gap-3 p-3 border rounded-4 mb-3">
                                    <div class="bg-success text-white p-3 rounded-circle"><i
                                            class="bi bi-mortarboard-fill"></i></div>
                                    <div>
                                        <h6 class="fw-bold mb-0">Tombol Toga</h6>
                                        <p class="small text-muted mb-0">Klik tombol toga hijau di kolom aksi untuk
                                            memindahkan siswa ke tabel Alumni.</p>
                                    </div>
                                </div>
                                <div class="alert alert-warning border-0">
                                    <strong>Perhatian:</strong> Siswa yang sudah diluluskan tidak akan muncul lagi di
                                    daftar siswa aktif.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 bg-light">
                <button type="button" class="btn btn-dark rounded-pill px-5" data-bs-dismiss="modal">Saya
                    Mengerti</button>
            </div>
        </div>
    </div>
</div>

<!-- Global Modal -->
<div class="modal fade" id="modalGlobal" tabindex="-1" aria-labelledby="modalGlobalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header"
                style="background: linear-gradient(135deg, #6366f1 0%, #4338ca 100%); color: white;">
                <h5 class="modal-title fw-bold" id="modalGlobalLabel">
                    <i class="bi bi-info-circle me-2"></i> Detail Informasi
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modalGlobalBody" style="min-height: 250px;">
                <div class="d-flex justify-content-center align-items-center h-100 py-5">
                    <div class="text-center">
                        <div class="spinner-border text-primary mb-3" role="status" style="width: 3rem; height: 3rem;">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="text-muted fw-bold">Sedang Menyiapkan Data...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Import Siswa -->
<div class="modal fade" id="modalImportSiswa" tabindex="-1" aria-labelledby="modalImportSiswaLabel" aria-hidden="true"
    data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 8px 32px rgba(0,0,0,0.15);">
            <div class="modal-header"
                style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; border-radius: 12px 12px 0 0;">
                <h5 class="modal-title fw-semibold" id="modalImportSiswaLabel">
                    <i class="bi bi-file-earmark-excel-fill me-2"></i>Import Siswa dari Excel
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form action="<?= site_url('siswa/import_siswa_excel') ?>" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="alert alert-info mb-4">
                        <h6 class="alert-heading fw-bold"><i class="bi bi-info-circle-fill me-2"></i>Panduan Import</h6>
                        <ol class="mb-0 small ps-3">
                            <li>Unduh template Excel dengan menekan tombol <strong>Download Template</strong> di bawah.
                            </li>
                            <li>Isi data siswa sesuai format pada template. <strong>NIM</strong> wajib diisi dan unik.
                            </li>
                            <li>Simpan file dalam format <code>.xlsx</code>.</li>
                            <li>Pilih Rombel tujuan pada kolom di bawah.</li>
                            <li>Unggah file Excel yang telah diisi.</li>
                        </ol>
                    </div>

                    <div class="mb-3 text-center">
                        <a href="<?= site_url('siswa/download_template_siswa') ?>"
                            class="btn btn-outline-success btn-sm rounded-pill px-4">
                            <i class="bi bi-download me-2"></i>Download Template .xlsx
                        </a>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Rombel Tujuan <span
                                class="text-danger">*</span></label>
                        <select class="form-select form-select-sm" name="rombel_id" required>
                            <option value="">-- Pilih Rombel --</option>
                            <?php foreach ($rombel as $r): ?>
                                <option value="<?= $r->rombel_id ?>"><?= $r->rombel_nama ?> (<?= $r->kelas ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Upload File Excel <span
                                class="text-danger">*</span></label>
                        <input type="file" class="form-control" name="file_excel" accept=".xlsx" required>
                        <small class="text-muted">Hanya menerima format .xlsx (Maks. 2MB)</small>
                    </div>
                </div>
                <div class="modal-footer" style="border-top: 1px solid #f1f5f9;">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4">
                        <i class="bi bi-cloud-arrow-up me-2"></i>Mulai Import
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Cetak Pas Foto -->
<div class="modal fade" id="modalCetakPasFoto" tabindex="-1" aria-labelledby="modalCetakPasFotoLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">
            <div class="modal-header" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white; border-radius: 16px 16px 0 0;">
                <h5 class="modal-title fw-bold" id="modalCetakPasFotoLabel">
                    <i class="bi bi-images me-2"></i>Cetak Pas Foto 3x4
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= site_url('siswa/cetak_pas_foto') ?>" method="GET" target="_blank">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="kelas_foto" class="form-label fw-bold text-muted">Pilih Kelas</label>
                        <select class="form-select" id="kelas_foto" name="kelas" required
                            style="border-radius: 10px; border: 1px solid #e5e7eb; padding: 12px 15px;">
                            <option value="">-- Pilih Kelas --</option>
                            <option value="1">X</option>
                            <option value="2">XI</option>
                            <option value="3">XII</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="rombel_foto" class="form-label fw-bold text-muted">Pilih Rombel / Jurusan</label>
                        <select class="form-select" id="rombel_foto" name="rombel" required
                            style="border-radius: 10px; border: 1px solid #e5e7eb; padding: 12px 15px;">
                            <option value="">-- Pilih Rombel --</option>
                            <?php if (!empty($rombel)): ?>
                                <?php foreach ($rombel as $r): ?>
                                    <option value="<?= $r->rombel_id ?>"><?= htmlspecialchars($r->rombel_nama) ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="alert alert-info mt-3" style="border-radius: 10px; font-size: 0.9rem;">
                        <i class="bi bi-info-circle-fill me-2"></i> Kertas akan dicetak dengan format grid berukuran persis 3x4 cm. Gunakan kertas A4.
                    </div>
                </div>
                <div class="modal-footer" style="border-top: 1px solid #f3f4f6;">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal" style="border-radius: 8px;">Batal</button>
                    <button type="submit" class="btn btn-danger px-4" style="border-radius: 8px; font-weight: 600;">
                        <i class="bi bi-printer me-2"></i>Cetak Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Cetak Data Siswa QR -->
<div class="modal fade" id="modalCetakQR" tabindex="-1" aria-labelledby="modalCetakQRLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">
            <div class="modal-header" style="background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); color: white; border-radius: 16px 16px 0 0;">
                <h5 class="modal-title fw-bold" id="modalCetakQRLabel">
                    <i class="bi bi-printer-fill me-2"></i>Cetak Data Siswa & QR Code
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= site_url('siswa/print_data') ?>" method="GET" target="_blank">
                <div class="modal-body p-4">
                    <p class="text-muted small mb-3">Pilih tingkat/kelas atau rombongan belajar (rombel) yang ingin dicetak datanya lengkap dengan QR Code NIS.</p>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark">Tingkat / Angkatan</label>
                        <select name="kelas" id="modalCetakKelas" class="form-select bg-light border-0 py-2 fw-semibold">
                            <option value="semua" selected>-- Semua Tingkat / Angkatan --</option>
                            <option value="x">Kelas X</option>
                            <option value="xi">Kelas XI</option>
                            <option value="xii">Kelas XII</option>
                        </select>
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-bold text-dark">Rombel / Kelas Spesifik</label>
                        <select name="rombel" id="modalCetakRombel" class="form-select bg-light border-0 py-2 fw-semibold">
                            <option value="semua" selected>-- Semua Rombel --</option>
                            <?php if (!empty($rombel)): ?>
                                <?php foreach ($rombel as $r): ?>
                                    <option value="<?= htmlspecialchars($r->rombel_nama) ?>"
                                        data-tingkat="<?= strtolower(substr($r->rombel_nama, 0, strpos($r->rombel_nama, ' ') !== false ? strpos($r->rombel_nama, ' ') : 3)) ?>">
                                        <?= htmlspecialchars($r->rombel_nama) ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                        <small class="text-muted" style="font-size: 0.75rem;">Biarkan opsi "Semua" jika ingin mencetak seluruh siswa di tingkat/angkatan terpilih.</small>
                    </div>
                </div>
                <div class="modal-footer bg-light p-3" style="border-radius: 0 0 16px 16px;">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">
                        <i class="bi bi-printer me-1"></i> Buka Halaman Cetak
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Download QR Code -->
<div class="modal fade" id="modalDownloadQR" tabindex="-1" aria-labelledby="modalDownloadQRLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">
            <div class="modal-header" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; border-radius: 16px 16px 0 0;">
                <h5 class="modal-title fw-bold" id="modalDownloadQRLabel">
                    <i class="bi bi-download me-2"></i>Download QR Code (.zip)
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= site_url('siswa/download_all_qr') ?>" method="GET" target="_blank">
                <div class="modal-body p-4">
                    <p class="text-muted small mb-3">Pilih tingkat/kelas atau rombongan belajar (rombel) yang ingin diunduh file QR Code (.png) nya. File akan dikompres dalam format .zip.</p>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark">Tingkat / Angkatan</label>
                        <select name="kelas" class="form-select bg-light border-0 py-2 fw-semibold">
                            <option value="semua" selected>-- Semua Tingkat / Angkatan --</option>
                            <option value="x">Kelas X</option>
                            <option value="xi">Kelas XI</option>
                            <option value="xii">Kelas XII</option>
                        </select>
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-bold text-dark">Rombel / Kelas Spesifik</label>
                        <select name="rombel" class="form-select bg-light border-0 py-2 fw-semibold">
                            <option value="semua" selected>-- Semua Rombel --</option>
                            <?php if (!empty($rombel)): ?>
                                <?php foreach ($rombel as $r): ?>
                                    <option value="<?= htmlspecialchars($r->rombel_nama) ?>"
                                        data-tingkat="<?= strtolower(substr($r->rombel_nama, 0, strpos($r->rombel_nama, ' ') !== false ? strpos($r->rombel_nama, ' ') : 3)) ?>">
                                        <?= htmlspecialchars($r->rombel_nama) ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                        <small class="text-muted" style="font-size: 0.75rem;">Biarkan opsi "Semua" jika ingin mendownload seluruh siswa di tingkat/angkatan terpilih.</small>
                    </div>
                </div>
                <div class="modal-footer bg-light p-3" style="border-radius: 0 0 16px 16px;">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold">
                        <i class="bi bi-download me-1"></i> Download ZIP
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Tambah Siswa -->
<div class="modal fade" id="modalTambahSiswa" tabindex="-1" aria-labelledby="modalTambahSiswaLabel" aria-hidden="true"
    data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 8px 32px rgba(0,0,0,0.15);">
            <div class="modal-header"
                style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; border-radius: 12px 12px 0 0;">
                <h5 class="modal-title fw-semibold" id="modalTambahSiswaLabel">
                    <i class="bi bi-plus-circle me-2"></i>Tambah Siswa Baru
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <form id="formTambahSiswa" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="row g-3">
                        <!-- NIM -->
                        <div class="col-md-6">
                            <label for="nim" class="form-label fw-bold">NIS <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nim" name="nim" required maxlength="20">
                            <div class="form-text">Nomor Induk Siswa</div>
                        </div>

                        <!-- NIK -->
                        <div class="col-md-6">
                            <label for="nik" class="form-label fw-bold">NIK (e-KTP)</label>
                            <input type="text" class="form-control" id="nik" name="nik" maxlength="16">
                            <div class="form-text">Nomor Induk Kependudukan (Opsional)</div>
                        </div>

                        <!-- Nama -->
                        <div class="col-md-6">
                            <label for="nama" class="form-label fw-bold">Nama Lengkap <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama" name="nama" required maxlength="100">
                        </div>

                        <!-- Jenis Kelamin -->
                        <div class="col-md-6">
                            <label for="jenis_kelamin" class="form-label fw-bold">Jenis Kelamin <span
                                    class="text-danger">*</span></label>
                            <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="l">Laki-laki</option>
                                <option value="p">Perempuan</option>
                            </select>
                        </div>

                        <!-- Tempat Lahir -->
                        <div class="col-md-6">
                            <label for="tempat_lahir" class="form-label fw-bold">Tempat Lahir <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" required
                                maxlength="100">
                        </div>

                        <!-- Tanggal Lahir -->
                        <div class="col-md-6">
                            <label for="tgl_lahir" class="form-label fw-bold">Tanggal Lahir <span
                                    class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="tgl_lahir" name="tgl_lahir" required>
                        </div>

                        <!-- Rombel -->
                        <div class="col-md-6">
                            <label for="rombel_id" class="form-label fw-bold">Kelas <span
                                    class="text-danger">*</span></label>
                            <select class="form-select" id="rombel_id" name="rombel_id" required>
                                <option value="">Pilih Kelas</option>
                                <?php if (!empty($rombel)): ?>
                                    <?php foreach ($rombel as $r): ?>
                                        <option value="<?= $r->rombel_id ?>"><?= htmlspecialchars($r->rombel_nama) ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <!-- No HP Ortu -->
                        <div class="col-md-6">
                            <label for="no_hp_ortu" class="form-label fw-bold">No HP/WA Ortu Aktif</label>
                            <input type="text" class="form-control" id="no_hp_ortu" name="no_hp_ortu" maxlength="20" placeholder="Contoh: 08123456789">
                        </div>

                        <!-- Alamat -->
                        <div class="col-12">
                            <label for="alamat_lengkap" class="form-label fw-bold">Alamat</label>
                            <textarea class="form-control" id="alamat_lengkap" name="alamat_lengkap" rows="3"
                                maxlength="255"></textarea>
                            <div class="mt-3">
                                <label class="form-label fw-bold small text-muted"><i class="bi bi-geo-alt-fill"></i> Pin Lokasi di Peta</label>
                                <div id="mapTambah" style="height: 250px; width: 100%; border-radius: 8px; z-index: 1;"></div>
                                <input type="hidden" id="latitude_tambah" name="latitude">
                                <input type="hidden" id="longitude_tambah" name="longitude">
                                <small class="text-muted">Klik pada peta untuk menandai lokasi rumah siswa.</small>
                            </div>
                        </div>

                        <!-- Foto -->
                        <div class="col-12">
                            <label for="foto" class="form-label fw-bold">Foto Siswa</label>
                            <div class="upload-drop-zone" id="drop-zone-tambah">
                                <i class="bi bi-cloud-arrow-up"></i>
                                <p>Klik atau Seret Foto ke Sini</p>
                                <span class="text-muted small mt-1">PNG, JPG, JPEG (Max 2MB)</span>
                                <img src="" class="drop-zone-preview" id="preview-tambah">
                                <button type="button" class="drop-zone-remove" id="remove-tambah"><i
                                        class="bi bi-x"></i></button>
                            </div>
                            <input type="file" class="form-control d-none" id="foto" name="foto" accept="image/*">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-1"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="bi bi-check-circle me-1"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Lihat Map -->
<div class="modal fade" id="modalLihatMap" tabindex="-1" aria-labelledby="modalLihatMapLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 8px 32px rgba(0,0,0,0.15);">
            <div class="modal-header" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; border-radius: 12px 12px 0 0;">
                <h5 class="modal-title fw-semibold" id="modalLihatMapLabel">
                    <i class="bi bi-geo-alt-fill me-2"></i>Lokasi Siswa
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div id="mapView" style="height: 400px; width: 100%; z-index: 1; border-radius: 0 0 12px 12px;"></div>
            </div>
        </div>
    </div>
</div>

<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        console.log('Siswa.php script loaded (Vanilla JS refactor)');

        // --- 1. Event Delegation (Register FIRST to ensure buttons work) ---
        document.addEventListener('click', function (e) {
            // Point
            const btnPoint = e.target.closest('.btn-point');
            if (btnPoint) {
                e.preventDefault();
                const nim = btnPoint.dataset.nim;
                loadModalContent(nim, 'point');
                return;
            }

            // View
            const btnView = e.target.closest('.btn-view');
            if (btnView) {
                e.preventDefault();
                const nim = btnView.dataset.nim;
                loadModalContent(nim, 'view');
                return;
            }

            // Delete
            const btnDelete = e.target.closest('.btn-delete');
            if (btnDelete) {
                e.preventDefault();
                const nim = btnDelete.dataset.nim;
                const nama = btnDelete.dataset.nama;
                handleDeleteSiswa(nim, nama);
                return;
            }

            // Luluskan
            const btnLuluskan = e.target.closest('.btn-luluskan');
            if (btnLuluskan) {
                e.preventDefault();
                const nim = btnLuluskan.dataset.nim;
                const nama = btnLuluskan.dataset.nama;
                handleLuluskanSiswa(nim, nama);
                return;
            }
        });

        // Event listener for Luluskan Masal button
        const btnLuluskanMasal = document.getElementById('btnLuluskanMasal');
        if (btnLuluskanMasal) {
            btnLuluskanMasal.addEventListener('click', function (e) {
                e.preventDefault();
                handleLuluskanMasal();
            });
        }

        const btnBukuIndukMasal = document.getElementById('btnBukuIndukMasal');
        if (btnBukuIndukMasal) {
            btnBukuIndukMasal.addEventListener('click', function (e) {
                e.preventDefault();
                const selectedSiswa = document.querySelectorAll('.check-siswa:checked');
                if (selectedSiswa.length === 0) {
                    Swal.fire('Peringatan!', 'Pilih minimal satu siswa (checkbox) untuk dicetak.', 'warning');
                    return;
                }
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '<?= site_url("siswa/buku_induk_masal") ?>';
                form.target = '_blank';
                Array.from(selectedSiswa).forEach(cb => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'nims[]';
                    input.value = cb.value;
                    form.appendChild(input);
                });
                document.body.appendChild(form);
                form.submit();
                document.body.removeChild(form);
            });
        }

        // Helper to load modal content safely
        function loadModalContent(nim, action) {
            // Check if modal exists
            const modalEl = document.getElementById('modalGlobal');
            if (!modalEl) {
                console.error('Modal Global not found!');
                Swal.fire('Error', 'Modal Global tidak ditemukan.', 'error');
                return;
            }

            // Initialize bootstrap modal if needed
            let modal;
            try {
                modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            } catch (e) {
                console.error('Bootstrap Modal error:', e);
                Swal.fire('Error', 'Gagal memuat modal bootstrap.', 'error');
                return;
            }

            const modalLabel = document.getElementById("modalGlobalLabel");
            const modalBody = document.getElementById("modalGlobalBody");
            const loadingSpinner = `<div class="d-flex justify-content-center align-items-center" style="min-height: 200px;"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>`;

            const actionTitles = {
                point: "Poin Siswa",
                view: "Detail Siswa",
                update: "Edit Siswa"
            };

            if (modalLabel) modalLabel.textContent = actionTitles[action] || 'Memuat...';
            if (modalBody) modalBody.innerHTML = loadingSpinner;

            modal.show();

            fetch(`<?= site_url('siswa/modal_') ?>${action}?nim=${nim}`)
                .then(response => {
                    if (!response.ok) throw new Error('Network response was not ok');
                    return response.text();
                })
                .then(html => {
                    if (modalBody) modalBody.innerHTML = html;
                })
                .catch(error => {
                    console.error('Fetch error:', error);
                    if (modalBody) modalBody.innerHTML = `<div class="alert alert-danger">Gagal memuat konten. Silakan coba lagi.</div>`;
                });
        }

        // --- Rombel filter state (shared by DataTables & mobile) ---
        let activeRombelFilter = 'semua';
        let activeTingkatFilter = 'semua';
        const siswaTableIds = ['tabel-siswa'];
        let siswaDataTable = null;

        if (typeof $ !== 'undefined' && $.fn.dataTable) {
            $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
                if (!siswaTableIds.includes(settings.nTable.id)) return true;
                
                let rowTingkat = '';
                let rowRombel = '';

                const row = settings.aoData && settings.aoData[dataIndex] ? settings.aoData[dataIndex].nTr : null;
                if (row) {
                    rowTingkat = (row.getAttribute('data-tingkat') || '').toLowerCase();
                    rowRombel = (row.getAttribute('data-rombel') || '').trim().toLowerCase();
                }

                if (!rowRombel && data && data[6]) {
                    rowRombel = data[6].trim().toLowerCase();
                }
                if (!rowTingkat && rowRombel) {
                    const up = rowRombel.toUpperCase();
                    if (up.startsWith('XII') || up.startsWith('12')) rowTingkat = 'xii';
                    else if (up.startsWith('XI') || up.startsWith('11')) rowTingkat = 'xi';
                    else if (up.startsWith('X') || up.startsWith('10')) rowTingkat = 'x';
                }

                const targetTingkat = (activeTingkatFilter || 'semua').toLowerCase();
                const targetRombel = (activeRombelFilter || 'semua').trim().toLowerCase();

                const matchTingkat = (targetTingkat === 'semua') || (rowTingkat === targetTingkat);
                const matchRombel = (targetRombel === 'semua') || (rowRombel === targetRombel);

                return matchTingkat && matchRombel;
            });
        }

        // --- 2. Initialize DataTables (Wrapped in Try-Catch) ---
        try {
            const commonSettings = {
                paging: true,
                pageLength: 25,
                lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Semua"]],
                order: [],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Cari siswa...",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ siswa",
                    infoEmpty: "Tidak ada data ditemukan",
                    infoFiltered: "(difilter dari _MAX_ total siswa)",
                    paginate: { first: "«", last: "»", next: "›", previous: "‹" },
                    zeroRecords: "Tidak ada data yang cocok ditemukan"
                },
                responsive: true,
                stateSave: false,
                columnDefs: [
                    { orderable: false, targets: [0, 9] }, // Checkbox and Kelola not sortable
                    { responsivePriority: 1, targets: 3 }, // Nama Lengkap
                    { responsivePriority: 2, targets: 9 }, // Kelola / Aksi
                    { responsivePriority: 3, targets: 2 }, // NIS / NIK
                    { responsivePriority: 4, targets: 6 }  // Kelas
                ]
            };

            if (typeof $ !== 'undefined') {
                if ($('#tabel-siswa').length) {
                    siswaDataTable = $('#tabel-siswa').DataTable(commonSettings);
                    siswaDataTable.on('draw', function () {
                        const info = siswaDataTable.page.info();
                        const countEl = document.getElementById('countTotalSiswa');
                        if (countEl) {
                            countEl.textContent = Number(info.recordsDisplay).toLocaleString('id-ID');
                        }
                    });
                }
            } else {
                console.warn('jQuery not loaded, skipping DataTable init');
            }

        } catch (error) {
            console.warn('DataTable initialization failed:', error);
            // Non-critical: table works without datatable features
        }

        // Handle delete siswa
        function handleDeleteSiswa(nim, nama) {
            Swal.fire({
                title: 'Konfirmasi Hapus',
                text: `Apakah Anda yakin ingin menghapus siswa "${nama}" dengan NIM ${nim}?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Proceed with deletion
                    deleteSiswa(nim);
                }
            });
        }

        // Handle luluskan siswa
        function handleLuluskanSiswa(nim, nama) {
            Swal.fire({
                title: 'Luluskan Siswa?',
                text: `Apakah Anda yakin ingin meluluskan ${nama}? Siswa ini akan dipindahkan ke data alumni.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Luluskan',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Check if jQuery is available for $.ajax
                    if (typeof $ !== 'undefined' && typeof $.ajax === 'function') {
                        $.ajax({
                            url: '<?= site_url("siswa/proses_luluskan") ?>',
                            type: 'POST',
                            data: { nim: nim },
                            dataType: 'json',
                            success: function (response) {
                                if (response.success) {
                                    Swal.fire('Berhasil!', response.message, 'success').then(() => {
                                        location.reload();
                                    });
                                } else {
                                    Swal.fire('Gagal!', response.message, 'error');
                                }
                            },
                            error: function () {
                                Swal.fire('Error!', 'Terjadi kesalahan pada server', 'error');
                            }
                        });
                    } else {
                        console.error('jQuery or $.ajax is not available. Cannot process luluskan.');
                        Swal.fire('Error!', 'Fungsi luluskan tidak tersedia. Mohon refresh halaman.', 'error');
                    }
                }
            });
        }

        // Handle luluskan masal
        function handleLuluskanMasal() {
            const selectedSiswa = document.querySelectorAll('.check-siswa:checked');
            if (selectedSiswa.length === 0) {
                Swal.fire('Peringatan!', 'Pilih minimal satu siswa untuk diluluskan.', 'warning');
                return;
            }

            const nims = Array.from(selectedSiswa).map(cb => cb.value);

            Swal.fire({
                title: 'Luluskan Siswa Terpilih?',
                text: `Apakah Anda yakin ingin meluluskan ${nims.length} siswa yang dipilih secara masal?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Luluskan',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    if (typeof $ !== 'undefined' && typeof $.ajax === 'function') {
                        $.ajax({
                            url: '<?= site_url("siswa/proses_luluskan_masal") ?>',
                            type: 'POST',
                            data: { nims: nims },
                            dataType: 'json',
                            success: function (response) {
                                if (response.success) {
                                    Swal.fire('Berhasil!', response.message, 'success').then(() => {
                                        location.reload();
                                    });
                                } else {
                                    Swal.fire('Gagal!', response.message, 'error');
                                }
                            },
                            error: function () {
                                Swal.fire('Error!', 'Terjadi kesalahan pada server', 'error');
                            }
                        });
                    } else {
                        console.error('jQuery or $.ajax is not available.');
                        Swal.fire('Error!', 'Fungsi luluskan masal tidak tersedia. Mohon refresh halaman.', 'error');
                    }
                }
            });
        }

        // Check/Uncheck all
        const checkAllSiswaList = document.querySelectorAll('.checkAllSiswa');
        checkAllSiswaList.forEach(checkbox => {
            checkbox.addEventListener('change', function () {
                const table = this.closest('table');
                if (table) {
                    const checkboxes = table.querySelectorAll('.check-siswa');
                    checkboxes.forEach(cb => {
                        cb.checked = this.checked;
                    });
                }
            });
        });

        // Delete siswa function
        function deleteSiswa(nim) {
            fetch('<?= site_url('siswa/hapus_siswa') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `nim=${nim}`
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: data.message,
                            confirmButtonText: 'OK'
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: data.message,
                            confirmButtonText: 'OK'
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Terjadi kesalahan saat menghapus data',
                        confirmButtonText: 'OK'
                    });
                });
        }

        // Global variable to track active editing
        let currentEditingNim = null;

        // Load data siswa untuk edit
        

        // Handle form tambah siswa
        const formTambah = document.getElementById('formTambahSiswa');
        if (formTambah) {
            formTambah.addEventListener('submit', function (e) {
                e.preventDefault();

                const formData = new FormData(this);
                const submitBtn = this.querySelector('button[type="submit"]');
                const originalText = submitBtn.innerHTML;

                // Disable button and show loading
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Menyimpan...';

                fetch('<?= site_url('siswa/tambah_siswa') ?>', {
                    method: 'POST',
                    body: formData
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Show success message
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: data.message,
                                confirmButtonText: 'OK'
                            }).then(() => {
                                // Close modal and reload page
                                const modal = bootstrap.Modal.getInstance(document.getElementById('modalTambahSiswa'));
                                if (modal) {
                                    modal.hide();
                                    // Wait for modal to close before reloading
                                    setTimeout(() => {
                                        location.reload();
                                    }, 150);
                                } else {
                                    location.reload();
                                }
                            });
                        } else {
                            // Show error message
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: data.message,
                                confirmButtonText: 'OK'
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Terjadi kesalahan saat menyimpan data',
                            confirmButtonText: 'OK'
                        });
                    })
                    .finally(() => {
                        // Re-enable button
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalText;
                    });
            });
        }

        // Function to update student info in UI without reload
        function updateStudentInUI(nim, data) {
            if (!nim) return;

            // 1. Update Desktop Tables
            const desktopRows = document.querySelectorAll(`table tbody tr`);
            desktopRows.forEach(tr => {
                // Find row by checking buttons inside it that have the data-nim
                const btn = tr.querySelector(`[data-nim="${nim}"]`);
                if (btn) {
                    // Update Image
                    const img = tr.querySelector('img');
                    if (img && data.new_foto) {
                        img.src = `<?= base_url('assets/foto_siswa/') ?>${data.new_foto}?t=${new Date().getTime()}`;
                    }

                    // Update Name if provided in response
                    if (data.new_nama) {
                        const nameEl = tr.querySelector('.fw-semibold');
                        if (nameEl) nameEl.textContent = data.new_nama;

                        // Also update data-nama attribute on buttons
                        const deleteBtn = tr.querySelector('.btn-delete');
                        if (deleteBtn) deleteBtn.dataset.nama = data.new_nama;
                    }
                }
            });

            // 2. Update Mobile Cards
            const mobileCards = document.querySelectorAll(`.card-mobile-siswa[data-nim="${nim}"]`);
            mobileCards.forEach(card => {
                // Update Image
                const img = card.querySelector('img');
                if (img && data.new_foto) {
                    img.src = `<?= base_url('assets/foto_siswa/') ?>${data.new_foto}?t=${new Date().getTime()}`;
                }

                // Update Name
                if (data.new_nama) {
                    const nameEl = card.querySelector('h6.fw-bold');
                    if (nameEl) nameEl.textContent = data.new_nama;
                    card.dataset.nama = data.new_nama.toLowerCase();

                    const deleteBtn = card.querySelector('.btn-delete');
                    if (deleteBtn) deleteBtn.dataset.nama = data.new_nama;
                }
            });

            console.log(`UI Updated for NIM: ${nim}`);
        }

        // Handle form edit siswa
        const formEdit = document.getElementById('formEditSiswa');
        if (formEdit) {
            formEdit.addEventListener('submit', function (e) {
                e.preventDefault();

                const formData = new FormData(this);
                const submitBtn = this.querySelector('button[type="submit"]');
                const originalText = submitBtn.innerHTML;

                // Disable button and show loading
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Mengupdate...';

                fetch('<?= site_url('siswa/update_siswa') ?>', {
                    method: 'POST',
                    body: formData
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Show success message
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: data.message,
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                // Close modal
                                const modalElement = document.getElementById('modalEditSiswa');
                                const modal = bootstrap.Modal.getInstance(modalElement);
                                if (modal) modal.hide();

                                // Update the UI in-place without reload
                                updateStudentInUI(currentEditingNim, data);
                            });
                        } else {
                            // Show error message
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: data.message,
                                confirmButtonText: 'OK'
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Terjadi kesalahan saat mengupdate data',
                            confirmButtonText: 'OK'
                        });
                    })
                    .finally(() => {
                        // Re-enable button
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalText;
                    });
            });
        }

        // --- 4. Drag & Drop Upload Logic ---
        function initDragAndDrop(dropZoneId, inputId, previewId, removeId) {
            const dropZone = document.getElementById(dropZoneId);
            const input = document.getElementById(inputId);
            const preview = document.getElementById(previewId);
            const removeBtn = document.getElementById(removeId);

            if (!dropZone || !input) return;

            // Click to upload
            dropZone.addEventListener('click', (e) => {
                if (e.target.closest('.drop-zone-remove')) return;
                input.click();
            });

            // Drag events
            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                dropZone.addEventListener(eventName, preventDefaults, false);
            });

            function preventDefaults(e) {
                e.preventDefault();
                e.stopPropagation();
            }

            ['dragenter', 'dragover'].forEach(eventName => {
                dropZone.addEventListener(eventName, () => {
                    dropZone.classList.add('dragover');
                }, false);
            });

            ['dragleave', 'drop'].forEach(eventName => {
                dropZone.addEventListener(eventName, () => {
                    dropZone.classList.remove('dragover');
                }, false);
            });

            // Handle drop
            dropZone.addEventListener('drop', (e) => {
                const dt = e.dataTransfer;
                const files = dt.files;
                if (files.length) {
                    input.files = files;
                    handleFiles(files);
                }
            }, false);

            // Handle input change
            input.addEventListener('change', function () {
                if (this.files.length) {
                    handleFiles(this.files);
                }
            });

            function handleFiles(files) {
                const file = files[0];
                if (file && file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        preview.src = e.target.result;
                        preview.style.display = 'block';
                        removeBtn.style.display = 'flex';
                        dropZone.style.borderColor = 'var(--p-primary)';
                    };
                    reader.readAsDataURL(file);
                }
            }

            // Remove file
            removeBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                input.value = '';
                preview.src = '';
                preview.style.display = 'none';
                removeBtn.style.display = 'none';
                dropZone.style.borderColor = '#cbd5e1';
            });
        }

        // Initialize for both modals
        initDragAndDrop('drop-zone-tambah', 'foto', 'preview-tambah', 'remove-tambah');
        initDragAndDrop('drop-zone-edit', 'edit_foto', 'preview-edit', 'remove-edit');

        // --- 5. Filter Combo Box & Search Box Handler ---
        const filterKelasSelect = document.getElementById('filterKelasSelect');
        const filterRombelSelect = document.getElementById('filterRombelSelect');
        const btnResetFilter = document.getElementById('btnResetFilter');
        const cariSiswaInput = document.getElementById('cariSiswaInput');
        const btnCariSiswa = document.getElementById('btnCariSiswa');

        function updateRombelDropdown() {
            if (!filterKelasSelect || !filterRombelSelect) return;
            const tingkat = (filterKelasSelect.value || 'semua').toLowerCase();
            Array.from(filterRombelSelect.options).forEach(opt => {
                if (opt.value === 'semua') {
                    opt.style.display = '';
                    opt.hidden = false;
                    opt.disabled = false;
                    return;
                }
                const optTingkat = (opt.dataset.tingkat || '').toLowerCase();
                const visible = (tingkat === 'semua') || (optTingkat === tingkat);
                opt.style.display = visible ? '' : 'none';
                opt.hidden = !visible;
                opt.disabled = !visible;
            });
            const selected = filterRombelSelect.options[filterRombelSelect.selectedIndex];
            if (selected && selected.disabled) {
                filterRombelSelect.value = 'semua';
                activeRombelFilter = 'semua';
            }
        }

        function redrawAllDataTables() {
            if (siswaDataTable) {
                siswaDataTable.draw();
            } else if (typeof $ !== 'undefined' && $.fn.DataTable.isDataTable('#tabel-siswa')) {
                $('#tabel-siswa').DataTable().draw();
            }
        }

        function applyRombelFilter() {
            activeRombelFilter = filterRombelSelect ? filterRombelSelect.value : 'semua';
            redrawAllDataTables();
        }

        function doCustomSearch() {
            const query = cariSiswaInput ? cariSiswaInput.value.trim() : '';
            if (siswaDataTable) {
                siswaDataTable.search(query).draw();
            } else if (typeof $ !== 'undefined' && $.fn.DataTable.isDataTable('#tabel-siswa')) {
                $('#tabel-siswa').DataTable().search(query).draw();
            }
        }

        if (cariSiswaInput) {
            cariSiswaInput.addEventListener('input', doCustomSearch);
            cariSiswaInput.addEventListener('keyup', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    doCustomSearch();
                }
            });
        }

        if (btnCariSiswa) {
            btnCariSiswa.addEventListener('click', function(e) {
                e.preventDefault();
                doCustomSearch();
            });
        }

        if (filterKelasSelect) {
            filterKelasSelect.addEventListener('change', function () {
                activeTingkatFilter = this.value;
                updateRombelDropdown();
                applyRombelFilter();
            });
            activeTingkatFilter = filterKelasSelect.value;
            updateRombelDropdown();
        }

        if (filterRombelSelect) {
            filterRombelSelect.addEventListener('change', applyRombelFilter);
        }

        // Handler Filter Kelas / Rombel di Modal Cetak Data QR
        const modalCetakKelas = document.getElementById('modalCetakKelas');
        const modalCetakRombel = document.getElementById('modalCetakRombel');
        if (modalCetakKelas && modalCetakRombel) {
            modalCetakKelas.addEventListener('change', function () {
                const tingkat = this.value;
                Array.from(modalCetakRombel.options).forEach(opt => {
                    if (opt.value === 'semua') {
                        opt.hidden = false;
                        opt.disabled = false;
                        return;
                    }
                    const optTingkat = opt.dataset.tingkat || '';
                    const visible = (tingkat === 'semua' || optTingkat === tingkat);
                    opt.hidden = !visible;
                    opt.disabled = !visible;
                });
                const selected = modalCetakRombel.options[modalCetakRombel.selectedIndex];
                if (selected && selected.disabled) {
                    modalCetakRombel.value = 'semua';
                }
            });
        }

        if (btnResetFilter) {
            btnResetFilter.addEventListener('click', function (e) {
                e.preventDefault();
                if (cariSiswaInput) cariSiswaInput.value = '';
                if (filterKelasSelect) filterKelasSelect.value = 'semua';
                if (filterRombelSelect) filterRombelSelect.value = 'semua';
                activeTingkatFilter = 'semua';
                activeRombelFilter = 'semua';
                updateRombelDropdown();
                if (siswaDataTable) {
                    siswaDataTable.search('').draw();
                } else if (typeof $ !== 'undefined' && $.fn.DataTable.isDataTable('#tabel-siswa')) {
                    $('#tabel-siswa').DataTable().search('').draw();
                }
            });
        }

        // Focus & Modal Management on Close / Hide
        const modalTambah = document.getElementById('modalTambahSiswa');
        if (modalTambah) {
            modalTambah.addEventListener('hidden.bs.modal', function () {
                const preview = document.getElementById('preview-tambah');
                const removeBtn = document.getElementById('remove-tambah');
                const dropZone = document.getElementById('drop-zone-tambah');
                if (preview) preview.style.display = 'none';
                if (removeBtn) removeBtn.style.display = 'none';
                if (dropZone) dropZone.style.borderColor = '#cbd5e1';
                document.getElementById('formTambahSiswa').reset();
                if (document.activeElement) {
                    document.activeElement.blur();
                }
                const triggerBtn = document.querySelector('[data-bs-target="#modalTambahSiswa"]');
                if (triggerBtn) {
                    triggerBtn.focus();
                }
            });

            modalTambah.querySelectorAll('.btn-close').forEach(btn => {
                btn.addEventListener('click', function () {
                    this.blur();
                });
                btn.addEventListener('focus', function () {
                    if (modalTambah.classList.contains('fade')) {
                        setTimeout(() => {
                            if (this === document.activeElement) {
                                this.blur();
                            }
                        }, 10);
                    }
                });
                btn.addEventListener('mousedown', function (e) {
                    e.preventDefault();
                    this.blur();
                });
            });

            modalTambah.addEventListener('shown.bs.modal', function () {
                const firstInput = this.querySelector('input, select, textarea');
                if (firstInput) {
                    firstInput.focus();
                }
                const interactiveElements = this.querySelectorAll('input, select, textarea, button, a');
                interactiveElements.forEach(element => {
                    if (element.classList.contains('btn-close')) {
                        element.addEventListener('click', function () {
                            this.blur();
                        }, { once: true });
                    }
                });
                this.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape') {
                        if (document.activeElement) {
                            document.activeElement.blur();
                        }
                    }
                });
            });

            modalTambah.addEventListener('hide.bs.modal', function () {
                const allElements = this.querySelectorAll('input, select, textarea, button, a');
                allElements.forEach(element => {
                    if (element === document.activeElement) {
                        element.blur();
                    }
                });
                const closeBtn = this.querySelector('.btn-close');
                if (closeBtn && closeBtn === document.activeElement) {
                    closeBtn.blur();
                }
            });
        }

        // Global focus management to prevent aria-hidden conflicts
        document.addEventListener('focusin', function (e) {
            // If focus is on a close button within a modal that's being hidden
            if (e.target.classList.contains('btn-close')) {
                const modal = e.target.closest('.modal');
                if (modal && modal.classList.contains('fade')) {
                    // Ensure the modal doesn't have aria-hidden when close button is focused
                    modal.removeAttribute('aria-hidden');
                }
            }
        });

        // Prevent aria-hidden conflicts by ensuring proper focus management
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                // Find any open modal
                const openModal = document.querySelector('.modal.show');
                if (openModal) {
                    // Remove focus from any focused element before closing
                    if (document.activeElement) {
                        document.activeElement.blur();
                    }
                }
            }
        });
    });


</script><!-- Face Enrollment Modal -->
<div class="modal fade" id="modalFaceEnrollment" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title"><i class="bi bi-person-bounding-box me-2"></i>Registrasi Wajah</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body text-center position-relative p-0">
                <div id="videoContainer"
                    style="position: relative; width: 100%; height: 400px; background: #000; overflow: hidden;">
                    <video id="faceVideo" autoplay muted playsinline
                        style="width: 100%; height: 100%; object-fit: cover;"></video>
                    <canvas id="faceCanvas" style="position: absolute; top: 0; left: 0;"></canvas>
                    <div id="faceLoading" class="position-absolute top-50 start-50 translate-middle text-white">
                        <div class="spinner-border mb-2" role="status"></div>
                        <div>Memuat Model AI...</div>
                    </div>
                </div>
                <div class="p-3">
                    <p class="text-muted small mb-0">Pastikan wajah terlihat jelas dan pencahayaan cukup.</p>
                </div>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-success btn-lg px-5" id="btnCaptureFace" disabled>
                    <i class="bi bi-camera me-2"></i>Ambil Data Wajah
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Face API -->
<script src="https://cdn.jsdelivr.net/npm/@vladmandic/face-api/dist/face-api.min.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const btnScanWajah = document.getElementById('btnScanWajah');
        const modalFace = new bootstrap.Modal(document.getElementById('modalFaceEnrollment'));
        const videoEl = document.getElementById('faceVideo');
        const canvasEl = document.getElementById('faceCanvas');
        const btnCapture = document.getElementById('btnCaptureFace');
        const loadingEl = document.getElementById('faceLoading');

        let stream = null;
        let isModelLoaded = false;
        let currentNim = '';

        // Load Models
        async function loadModels() {
            if (isModelLoaded) return true;
            try {
                // Fix: Force WebGL or CPU backend to avoid missing WASM files on CDN
                if (faceapi.tf) {
                    try {
                        await faceapi.tf.setBackend('webgl');
                    } catch (e) {
                        console.warn("WebGL not supported, falling back to CPU");
                        await faceapi.tf.setBackend('cpu');
                    }
                }

                // Using jsdelivr CDN for models
                const MODEL_URL = 'https://cdn.jsdelivr.net/npm/@vladmandic/face-api/model/';
                await faceapi.nets.tinyFaceDetector.loadFromUri(MODEL_URL);
                await faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL);
                await faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL);
                // await faceapi.nets.ssdMobilenetv1.loadFromUri(MODEL_URL); // Too heavy, use tiny
                isModelLoaded = true;
                if (loadingEl) loadingEl.style.display = 'none';
                return true;
            } catch (err) {
                console.error("Error loading models:", err);
                Swal.fire('Error', 'Gagal memuat model AI. Cek koneksi internet.', 'error');
                return false;
            }
        }

        // Process Profile Photo
        const btnProcessPhoto = document.getElementById('btnProcessPhoto');
        if (btnProcessPhoto) {
            btnProcessPhoto.addEventListener('click', async function () {
                const nim = document.getElementById('edit_nim').value;
                const imgSrc = this.dataset.imgSrc;

                if (!imgSrc) {
                    Swal.fire('Error', 'Foto tidak ditemukan.', 'error');
                    return;
                }

                Swal.fire({
                    title: 'Memproses Foto...',
                    html: 'Sedang mendeteksi wajah pada foto profil...',
                    didOpen: () => Swal.showLoading()
                });

                if (!isModelLoaded) {
                    await loadModels();
                }

                try {
                    const img = await faceapi.fetchImage(imgSrc);
                    const detections = await faceapi.detectSingleFace(img, new faceapi.TinyFaceDetectorOptions()).withFaceLandmarks().withFaceDescriptor();

                    if (detections) {
                        const descriptor = detections.descriptor;
                        const descriptorStr = JSON.stringify(Array.from(descriptor));
                        saveFaceData(nim, descriptorStr);
                    } else {
                        Swal.fire('Gagal', 'Wajah tidak terdeteksi pada foto profil. Pastikan foto jelas dan menampilkan wajah.', 'warning');
                    }
                } catch (err) {
                    console.error(err);
                    Swal.fire('Error', 'Gagal memproses gambar.', 'error');
                }
            });
        }

        async function startCamera() {
            try {
                stream = await navigator.mediaDevices.getUserMedia({ video: {} });
                videoEl.srcObject = stream;
            } catch (err) {
                console.error(err);
                Swal.fire('Error', 'Gagal mengakses kamera.', 'error');
            }
        }

        function stopCamera() {
            if (stream) {
                stream.getTracks().forEach(track => track.stop());
                stream = null;
            }
        }

        // Open Modal Handler (Updated to support Quick Scan)
        const btnQuickScanFace = document.getElementById('btnQuickScanFace');

        const triggerScan = async (nim) => {
            currentNim = nim;
            if (!currentNim) {
                Swal.fire('Error', 'NIM tidak valid.', 'error');
                return;
            }

            modalFace.show();
            await loadModels();
            startCamera();
        };

        if (btnScanWajah) {
            btnScanWajah.addEventListener('click', () => triggerScan(document.getElementById('edit_nim').value));
        }

        if (btnQuickScanFace) {
            btnQuickScanFace.addEventListener('click', () => triggerScan(document.getElementById('selected_face_nim').textContent));
        }

        // Quick Search for Face Scan Tab
        const quickSearchInput = document.getElementById('quick_search_face');
        const quickResults = document.getElementById('quick_face_results');
        const selectedArea = document.getElementById('selected_student_area');

        if (quickSearchInput) {
            let timeout = null;
            quickSearchInput.addEventListener('input', function () {
                clearTimeout(timeout);
                const query = this.value;
                if (query.length < 2) {
                    quickResults.style.display = 'none';
                    return;
                }

                timeout = setTimeout(() => {
                    $.get('<?= site_url("siswa/get_siswa_rfid") ?>', { nim: query }, function (res) {
                        if (res.success) {
                            // Since get_siswa_rfid currently only returns 1 student if exact nim or multiple if like, 
                            // we handle it. Note: the controller currently returns error if multiple.
                            // But we'll treat it as success for UI if found.
                            quickResults.innerHTML = `
                                <a href="javascript:void(0)" class="list-group-item list-group-item-action py-3 border-0 shadow-sm mb-1 rounded-4" 
                                   onclick="selectStudentForFace('${res.siswa.nim}', '${res.siswa.nama}', ${res.siswa.face_registered})">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="fw-bold mb-0">${res.siswa.nama}</h6>
                                            <small class="text-muted">${res.siswa.nim}</small>
                                        </div>
                                        <i class="bi bi-chevron-right text-muted"></i>
                                    </div>
                                </a>
                            `;
                            quickResults.style.display = 'block';
                        } else {
                            quickResults.innerHTML = `<div class="list-group-item text-danger rounded-4 shadow-sm border-0 small py-3"><i class="bi bi-exclamation-triangle me-2"></i>${res.message}</div>`;
                            quickResults.style.display = 'block';
                        }
                    });
                }, 300);
            });
        }

        window.selectStudentForFace = function (nim, nama, registered) {
            document.getElementById('selected_face_nim').textContent = nim;
            document.getElementById('selected_face_name').textContent = nama;
            const statusBadge = document.getElementById('selected_face_status');

            if (registered) {
                statusBadge.innerHTML = '<span class="badge bg-success">Sudah Terdaftar</span>';
            } else {
                statusBadge.innerHTML = '<span class="badge bg-secondary">Belum Terdaftar</span>';
            }

            quickResults.style.display = 'none';
            quickSearchInput.value = '';
            selectedArea.classList.remove('d-none');
        };

        document.getElementById('modalFaceEnrollment').addEventListener('hidden.bs.modal', function () {
            stopCamera();
        });

        // Face Detection Loop
        videoEl.addEventListener('play', () => {
            const displaySize = { width: videoEl.clientWidth, height: videoEl.clientHeight };
            faceapi.matchDimensions(canvasEl, displaySize);

            setInterval(async () => {
                if (!isModelLoaded || !stream) return;

                const detections = await faceapi.detectAllFaces(videoEl, new faceapi.TinyFaceDetectorOptions()).withFaceLandmarks().withFaceDescriptors();

                const resizedDetections = faceapi.resizeResults(detections, displaySize);
                const context = canvasEl.getContext('2d');
                context.clearRect(0, 0, canvasEl.width, canvasEl.height);

                faceapi.draw.drawDetections(canvasEl, resizedDetections);

                if (detections.length === 1) {
                    btnCapture.disabled = false;
                    btnCapture.classList.remove('btn-secondary');
                    btnCapture.classList.add('btn-success');
                    btnCapture.innerHTML = '<i class="bi bi-camera me-2"></i>Ambil Data Wajah';
                } else {
                    btnCapture.disabled = true;
                    btnCapture.classList.remove('btn-success');
                    btnCapture.classList.add('btn-secondary');
                    if (detections.length === 0) {
                        btnCapture.innerHTML = 'Wajah Tidak Terdeteksi';
                    } else {
                        btnCapture.innerHTML = 'Hanya Satu Wajah!';
                    }
                }
            }, 100);
        });

        // Capture Handler
        btnCapture.addEventListener('click', async function () {
            const detections = await faceapi.detectSingleFace(videoEl, new faceapi.TinyFaceDetectorOptions()).withFaceLandmarks().withFaceDescriptor();

            if (detections) {
                const descriptor = detections.descriptor; // Float32Array
                const descriptorStr = JSON.stringify(Array.from(descriptor));

                // Save to DB
                saveFaceData(currentNim, descriptorStr);
            }
        });

        function saveFaceData(nim, descriptor) {
            Swal.fire({
                title: 'Menyimpan...',
                didOpen: () => Swal.showLoading()
            });

            $.ajax({
                url: '<?= site_url("siswa/simpan_wajah") ?>',
                type: 'POST',
                data: { nim: nim, face_descriptor: descriptor },
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        Swal.fire('Berhasil', 'Data wajah berhasil disimpan!', 'success').then(() => {
                            const modal = bootstrap.Modal.getInstance(document.getElementById('modalFaceEnrollment'));
                            modal.hide();
                            updateStatusWajah(true);
                        });
                    } else {
                        Swal.fire('Gagal', response.message, 'error');
                    }
                },
                error: function () {
                    Swal.fire('Error', 'Terjadi kesalahan server.', 'error');
                }
            });
        }
    });

    // Helper to update status in Edit Modal (Moved to Global Scope)
    function updateStatusWajah(isRegistered) {
        const statusElement = document.getElementById('face_status');
        if (!statusElement) return; // Guard clause

        const badge = statusElement.querySelector('.badge');
        if (!badge) return;

        if (isRegistered) {
            badge.className = 'badge bg-success';
            badge.textContent = 'Sudah Terdaftar';
        } else {
            badge.className = 'badge bg-secondary';
            badge.textContent = 'Belum Terdaftar';
        }
    }

    // --- MAP INITIALIZATION ---
    let mapTambah, mapEdit, mapView;
    let markerTambah, markerEdit, markerView;
    const defaultCenter = [-7.3274, 108.2207]; // Tasikmalaya
    const defaultZoom = 13;

    function initMap(mapId, latInputId, lngInputId, mapObj, markerObj) {
        if (mapObj) {
            mapObj.remove();
        }
        
        mapObj = L.map(mapId).setView(defaultCenter, defaultZoom);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(mapObj);

        mapObj.on('click', function(e) {
            const lat = e.latlng.lat;
            const lng = e.latlng.lng;
            
            if (markerObj) {
                markerObj.setLatLng(e.latlng);
            } else {
                markerObj = L.marker(e.latlng).addTo(mapObj);
            }
            
            document.getElementById(latInputId).value = lat;
            document.getElementById(lngInputId).value = lng;
        });

        setTimeout(() => { mapObj.invalidateSize(); }, 300);
        return { map: mapObj, marker: markerObj };
    }

    const modalTambahEl = document.getElementById('modalTambahSiswa');
    if (modalTambahEl) {
        modalTambahEl.addEventListener('shown.bs.modal', function () {
            if(!mapTambah) {
                const res = initMap('mapTambah', 'latitude_tambah', 'longitude_tambah', mapTambah, markerTambah);
                mapTambah = res.map;
                markerTambah = res.marker;
            } else {
                setTimeout(() => { mapTambah.invalidateSize(); }, 300);
            }
        });
    }
    
    

    const modalLihatMapEl = document.getElementById('modalLihatMap');
    if (modalLihatMapEl) {
        modalLihatMapEl.addEventListener('shown.bs.modal', function () {
            if (mapView) {
                setTimeout(() => { mapView.invalidateSize(); }, 300);
            }
        });
    }

    document.addEventListener('click', function (e) {
        const btnMap = e.target.closest('.btn-map');
        if (btnMap) {
            e.preventDefault();
            const lat = parseFloat(btnMap.getAttribute('data-lat'));
            const lng = parseFloat(btnMap.getAttribute('data-lng'));
            const nama = btnMap.getAttribute('data-nama');
            
            document.getElementById('modalLihatMapLabel').innerHTML = `<i class="bi bi-geo-alt-fill me-2"></i>Lokasi: ${nama}`;
            
            const modalLihatMap = new bootstrap.Modal(document.getElementById('modalLihatMap'));
            modalLihatMap.show();

            if (mapView) {
                mapView.remove();
            }
            
            mapView = L.map('mapView').setView([lat, lng], 16);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap'
            }).addTo(mapView);
            
            L.marker([lat, lng]).addTo(mapView).bindPopup(`<b>${nama}</b>`).openPopup();
        }
    });
</script>