<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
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

    /* Select2 Custom Premium Styling */
    .select2-container--default .select2-selection--single {
        background-color: #f8fafc;
        border: 1px solid #e2e8f0 !important;
        border-radius: 12px !important;
        height: calc(2.5rem + 2px) !important;
        padding: 6px 12px;
        display: flex;
        align-items: center;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #1e293b;
        line-height: normal;
        padding-left: 0;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 100%;
        right: 10px;
    }
    .select2-dropdown {
        border: none !important;
        border-radius: 12px !important;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1) !important;
        overflow: hidden;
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

    .stat-pill-rombel {
        display: flex;
        align-items: center;
        padding: 1.5rem;
        gap: 1.25rem;
    }

    .stat-icon-wrapper {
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
        text-align: center;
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
    <!-- Header Section -->
    <?php
    ob_start();
    ?>
    <?php if ($this->session->userdata('level') == 'administrator'): ?>
        <button class="btn btn-premium btn-premium-light shadow-sm" data-bs-toggle="modal"
            data-bs-target="#modalTambahRombel">
            <i class="bi bi-plus-circle-fill"></i> Tambah Rombel
        </button>
    <?php endif; ?>
    <button type="button" class="btn btn-premium btn-premium-light shadow-sm" data-bs-toggle="modal"
        data-bs-target="#modalSOP">
        <i class="bi bi-info-circle-fill"></i> Panduan SOP
    </button>
    <?php
    $header_actions = ob_get_clean();

    $this->load->view('components/header', [
        'title' => 'Rombongan Belajar 🎒',
        'subtitle' => 'Manajemen struktur kelas, penetapan wali kelas, dan pemantauan jumlah siswa secara efisien.',
        'actions' => $header_actions
    ]);
    ?>

    <!-- Statistik Pengguna -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4">
            <div class="p-card stat-pill-rombel">
                <div class="stat-icon-wrapper bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-collection"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.7rem;">Total
                        Rombel</small>
                    <span class="fw-bold fs-4"><?= $jumlah_rombel ?? 0 ?> <span
                            class="fs-6 fw-normal text-muted">Kelas</span></span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="p-card stat-pill-rombel">
                <div class="stat-icon-wrapper bg-success bg-opacity-10 text-success">
                    <i class="bi bi-people"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.7rem;">Siswa
                        Aktif</small>
                    <span class="fw-bold fs-4"><?= $jumlah_siswa ?? 0 ?> <span
                            class="fs-6 fw-normal text-muted">Siswa</span></span>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4 d-none d-md-flex">
            <div class="p-card stat-pill-rombel w-100">
                <div class="stat-icon-wrapper bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-person-badge"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.7rem;">Wali
                        Kelas</small>
                    <span class="fw-bold fs-4"><?= $jumlah_guru ?? 0 ?> <span
                            class="fs-6 fw-normal text-muted">Guru</span></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Table -->
    <div class="p-card table-premium shadow-sm mb-4" style="border-top: 4px solid var(--p-primary);">
        <div class="card-body p-0">
            <!-- Tampilan Desktop -->
            <div class="table-responsive d-none d-md-block">
                <table id="tabel-rombel" class="table table-hover mb-0" style="width:100%">
                    <thead>
                        <tr>
                            <th class="text-center" rowspan="2" style="width: 50px;">#</th>
                            <th rowspan="2" class="text-start">Informasi Rombel</th>
                            <th rowspan="2" class="text-start">Wali Kelas</th>
                            <th rowspan="2" class="text-start">Guru BK</th>
                            <th class="text-center" colspan="3">Statistik Siswa</th>
                            <th class="text-center" rowspan="2" style="width: 150px;">Aksi & Kelola</th>
                        </tr>
                        <tr>
                            <th class="text-center" style="font-size: 0.65rem;">L</th>
                            <th class="text-center" style="font-size: 0.65rem;">P</th>
                            <th class="text-center" style="font-size: 0.65rem;">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($rombel)): ?>
                            <?php $no = 1;
                            foreach ($rombel as $row): ?>
                                <tr>
                                    <td class="text-center fw-bold text-muted"><?= $no ?></td>
                                    <td class="text-start" data-order="<?= $no++ ?>">
                                        <div class="fw-bold text-dark fs-6"><?= html_escape($row->rombel_nama) ?></div>
                                        <small class="text-muted"><i class="bi bi-tag-fill me-1"></i> Rombongan Belajar</small>
                                    </td>
                                    <td class="text-start">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary bg-opacity-10 text-primary p-1 rounded-circle me-2"
                                                style="width: 24px; height: 24px; display: flex; align-items: center; justify-content: center;">
                                                <i class="bi bi-person-badge" style="font-size: 0.75rem;"></i>
                                            </div>
                                            <span
                                                class="small fw-semibold"><?= html_escape($row->guru_namalengkap ?? 'Belum Ditentukan') ?></span>
                                        </div>
                                    </td>
                                    <td class="text-start">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-success bg-opacity-10 text-success p-1 rounded-circle me-2"
                                                style="width: 24px; height: 24px; display: flex; align-items: center; justify-content: center;">
                                                <i class="bi bi-person-check" style="font-size: 0.75rem;"></i>
                                            </div>
                                            <?php if ($this->session->userdata('level') == 'administrator'): ?>
                                                <a href="#" class="text-decoration-none small text-primary fw-bold btn-edit-guru-bk"
                                                    data-rombel-id="<?= $row->rombel_id ?>"
                                                    data-rombel-nama="<?= html_escape($row->rombel_nama) ?>"
                                                    data-guru-bk-id="<?= $row->guru_bk_id ?? '' ?>">
                                                    <?= html_escape($row->guru_bk_nama ?? 'Atur Guru BK') ?>
                                                </a>
                                            <?php else: ?>
                                                <span
                                                    class="small"><?= html_escape($row->guru_bk_nama ?? 'Belum Ditentukan') ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="text-center text-muted"><?= $row->jumlah_siswa_laki ?? 0 ?></td>
                                    <td class="text-center text-muted"><?= $row->jumlah_siswa_perempuan ?? 0 ?></td>
                                    <td class="text-center">
                                        <span class="badge bg-primary rounded-pill px-3"><?= $row->jumlah_siswa ?? 0 ?></span>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm shadow-sm">
                                            <a href="<?= site_url('akademik?kelas=' . $row->rombel_id) ?>"
                                                class="btn btn-info text-white px-3 rounded-pill-start" title="Struktur Kurikulum / Mapel">
                                                <i class="bi bi-book-half me-1"></i> Mapel
                                            </a>
                                            <a href="<?= site_url('nilai/nilai_kelas/' . $row->rombel_id) ?>"
                                                class="btn btn-primary px-3">
                                                <i class="bi bi-journal-text me-1"></i> Nilai
                                            </a>
                                            <button type="button"
                                                class="btn btn-primary dropdown-toggle dropdown-toggle-split rounded-pill-end"
                                                data-bs-toggle="dropdown" aria-expanded="false">
                                                <span class="visually-hidden">Menu</span>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0"
                                                style="border-radius: 12px;">
                                                <li class="px-3 py-2 small fw-bold text-uppercase text-muted"
                                                    style="font-size: 0.65rem;">Laporan & Rekap</li>
                                                <li><a class="dropdown-item btn-portofolio-trigger" href="#"
                                                        data-rombel-id="<?= $row->rombel_id ?>">
                                                        <i class="bi bi-pie-chart-fill text-primary me-2"></i>Portofolio
                                                    </a></li>
                                                <li><a class="dropdown-item"
                                                        href="<?= site_url('rombel/rekap_pelanggaran/' . $row->rombel_id) ?>">
                                                        <i class="bi bi-exclamation-triangle text-danger me-2"></i>Pelanggaran
                                                    </a></li>
                                                <li><a class="dropdown-item"
                                                        href="<?= site_url('rombel/rekap_reward/' . $row->rombel_id) ?>">
                                                        <i class="bi bi-award text-success me-2"></i>Penghargaan (Reward)
                                                    </a></li>
                                                <?php if ($this->session->userdata('level') == 'administrator'): ?>
                                                    <li>
                                                        <hr class="dropdown-divider opacity-50">
                                                    </li>
                                                    <li class="px-3 py-2 small fw-bold text-uppercase text-muted"
                                                        style="font-size: 0.65rem;">Administrasi</li>
                                                    <li><a class="dropdown-item btn-edit-rombel-trigger" href="#"
                                                            data-rombel-id="<?= $row->rombel_id ?>"
                                                            data-rombel-nama="<?= html_escape($row->rombel_nama) ?>"
                                                            data-walikelas-id="<?= $row->walikelas_id ?>"
                                                            data-guru-bk-id="<?= $row->guru_bk_id ?? '0' ?>">
                                                            <i class="bi bi-pencil-square text-warning me-2"></i>Edit Rombel
                                                        </a></li>
                                                    <li><a class="dropdown-item text-primary" href="<?= site_url('rombel/anggota/' . $row->rombel_id) ?>">
                                                            <i class="bi bi-people-fill me-2"></i>Atur Anggota
                                                        </a></li>
                                                    <li><a class="dropdown-item btn-kenaikan-tingkat" href="#"
                                                            data-bs-toggle="modal" data-bs-target="#modalKenaikanTingkat"
                                                            data-rombel-id="<?= $row->rombel_id ?>"
                                                            data-rombel-nama="<?= html_escape($row->rombel_nama) ?>"
                                                            data-walikelas-id="<?= $row->walikelas_id ?>"
                                                            data-guru-bk-id="<?= $row->guru_bk_id ?? '' ?>">
                                                            <i class="bi bi-arrow-up-circle text-info me-2"></i>Kenaikan Tingkat
                                                        </a></li>
                                                    <li><a class="dropdown-item text-danger"
                                                            href="<?= site_url('rombel/delete/' . $row->rombel_id) ?>"
                                                            onclick="return confirm('Yakin ingin menghapus rombel ini?')">
                                                            <i class="bi bi-trash3-fill me-2"></i>Hapus
                                                        </a></li>
                                                <?php endif; ?>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="bi bi-inbox" style="font-size: 3rem; opacity: 0.2;"></i>
                                    <p class="text-muted mt-3 mb-0">Belum ada data rombongan belajar</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Tampilan Mobile -->
            <div class="d-block d-md-none p-3 bg-light">
                <?php if (!empty($rombel)): ?>
                    <?php $no = 1;
                    foreach ($rombel as $row): ?>
                        <div class="p-card mb-3 shadow-sm border-0">
                            <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center py-3">
                                <h6 class="mb-0 fw-bold text-primary"><?= html_escape($row->rombel_nama) ?></h6>
                                <span class="badge bg-light text-dark rounded-pill shadow-sm">#<?= $no++ ?></span>
                            </div>
                            <div class="card-body pt-0">
                                <div class="d-flex flex-column gap-3 mb-4">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="small text-muted"><i class="bi bi-person-badge me-1"></i> Wali Kelas</div>
                                        <div class="small fw-bold"><?= html_escape($row->guru_namalengkap ?? '-') ?></div>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="small text-muted"><i class="bi bi-people me-1"></i> Total Siswa</div>
                                        <div class="badge bg-primary rounded-pill"><?= $row->jumlah_siswa ?? 0 ?> Siswa</div>
                                    </div>
                                </div>
                                <div class="d-grid gap-2">
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <a href="<?= site_url('akademik?kelas=' . $row->rombel_id) ?>"
                                                class="btn btn-info text-white w-100 rounded-pill btn-sm py-2">
                                                <i class="bi bi-book-half me-1"></i> Mapel
                                            </a>
                                        </div>
                                        <div class="col-6">
                                            <a href="<?= site_url('nilai/nilai_kelas/' . $row->rombel_id) ?>"
                                                class="btn btn-primary w-100 rounded-pill btn-sm py-2">
                                                <i class="bi bi-journal-text me-1"></i> Kelola Nilai
                                            </a>
                                        </div>
                                    </div>
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <a href="<?= site_url('rombel/rekap_pelanggaran/' . $row->rombel_id) ?>"
                                                class="btn btn-outline-danger w-100 rounded-pill btn-sm py-2">
                                                <i class="bi bi-exclamation-triangle"></i> Pelanggaran
                                            </a>
                                        </div>
                                        <div class="col-6">
                                            <a href="<?= site_url('rombel/rekap_reward/' . $row->rombel_id) ?>"
                                                class="btn btn-outline-success w-100 rounded-pill btn-sm py-2">
                                                <i class="bi bi-award"></i> Reward
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="bi bi-inbox" style="font-size: 3rem; opacity: 0.2;"></i>
                        <p class="text-muted mt-3 mb-0">Belum ada data rombel</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal SOP Guide (Panduan) -->
<div class="modal fade" id="modalSOP" tabindex="-1" aria-labelledby="modalSOPLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
            <div class="modal-header border-0 p-4"
                style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
                <div class="d-flex align-items-center">
                    <div class="bg-white bg-opacity-20 rounded-3 p-2 me-3">
                        <i class="bi bi-journal-check fs-4"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="modalSOPLabel">SOP Manajemen Rombel</h5>
                        <small class="text-white-50">Sistem Informasi Kurikulum</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="row g-0">
                    <div class="col-md-4 border-end bg-light p-4">
                        <div class="nav flex-column nav-pills gap-2" id="v-pills-tab" role="tablist"
                            aria-orientation="vertical">
                            <button class="nav-link active rounded-4 fw-bold py-3" id="v-pills-setup-tab"
                                data-bs-toggle="pill" data-bs-target="#v-pills-setup" type="button" role="tab"><i
                                    class="bi bi-gear-fill me-2"></i> Pengaturan</button>
                            <button class="nav-link rounded-4 fw-bold py-3" id="v-pills-siswa-tab" data-bs-toggle="pill"
                                data-bs-target="#v-pills-siswa" type="button" role="tab"><i
                                    class="bi bi-people-fill me-2"></i> Kelola Siswa</button>
                            <button class="nav-link rounded-4 fw-bold py-3" id="v-pills-bk-tab" data-bs-toggle="pill"
                                data-bs-target="#v-pills-bk" type="button" role="tab"><i
                                    class="bi bi-person-check-fill me-2"></i> Guru BK</button>
                        </div>
                    </div>
                    <div class="col-md-8 p-4">
                        <div class="tab-content" id="v-pills-tabContent">
                            <div class="tab-pane fade show active" id="v-pills-setup" role="tabpanel">
                                <h6 class="fw-bold mb-3 text-success">Inisialisasi Rombel</h6>
                                <p class="text-muted small">Wali kelas harus ditetapkan saat pembuatan rombel agar
                                    laporan nilai dan monitoring siswa dapat ditampilkan secara tepat di dashboard
                                    masing-masing guru.</p>
                                <ul class="list-unstyled small mb-0">
                                    <li class="mb-2"><i class="bi bi-info-circle text-primary me-2"></i> Gunakan format
                                        penamaan kelas yang konsisten (Contoh: X MIPA 1).</li>
                                    <li><i class="bi bi-info-circle text-primary me-2"></i> Wali kelas hanya bisa
                                        dipilih dari daftar guru yang belum dinonaktifkan.</li>
                                </ul>
                            </div>
                            <div class="tab-pane fade" id="v-pills-siswa" role="tabpanel">
                                <h6 class="fw-bold mb-3 text-success">Manajemen Anggota</h6>
                                <p class="text-muted small">Data jumlah siswa dihitung secara otomatis berdasarkan
                                    status rombel pada profil siswa. Gunakan fitur "Kenaikan Tingkat" di akhir tahun
                                    ajaran.</p>
                                <div class="alert alert-warning rounded-4 small py-2">
                                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                    Berhati-hatilah saat mengubah nama rombel karena akan mempengaruhi filter data
                                    nilai.
                                </div>
                            </div>
                            <div class="tab-pane fade" id="v-pills-bk" role="tabpanel">
                                <h6 class="fw-bold mb-3 text-success">Penetapan Guru BK</h6>
                                <ol class="small text-muted ps-3 mb-0">
                                    <li class="mb-2">Gunakan fitur "Atur Guru BK" untuk menugaskan pembimbing.</li>
                                    <li class="mb-2">Guru BK yang ditetapkan akan mendapatkan akses laporan poin
                                        pelanggaran.</li>
                                    <li>Monitoring poin siswa akan jauh lebih efektif dengan kolaborasi Wali Kelas & BK.
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 bg-light text-center">
                <button type="button" class="btn btn-dark rounded-pill px-5 fw-bold" data-bs-dismiss="modal">Saya
                    Mengerti</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah/Edit Rombel -->
<div class="modal fade" id="modalTambahRombel" tabindex="-1" aria-labelledby="modalRombelLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
            <form action="<?= site_url('rombel/aksi_tambah') ?>" method="post" id="formRombel">
                <div class="modal-header border-0 p-4"
                    style="background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); color: white;">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-20 rounded-3 p-2 me-3">
                            <i class="bi bi-collection fs-4"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold mb-0" id="modalRombelLabel">Tambah Rombel Baru</h5>
                            <small class="text-white-50">Inisialisasi Struktur Kelas</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" name="rombel_id" id="rombel_id">
                    <div class="mb-4">
                        <label for="rombel_nama" class="form-label fw-bold text-dark">Nama Rombel <span
                                class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i
                                    class="bi bi-alphabet-uppercase"></i></span>
                            <input type="text" class="form-control border-light bg-light py-2" id="rombel_nama"
                                name="rombel_nama" placeholder="Contoh: X MIPA 1" required
                                style="border-radius: 0 12px 12px 0;">
                        </div>
                    </div>
                    <div class="mb-0">
                        <label for="walikelas_id" class="form-label fw-bold text-dark">Wali Kelas <span
                                class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="bi bi-person-badge"></i></span>
                            <select class="form-select border-light bg-light py-2" id="walikelas_id" name="walikelas_id"
                                required style="border-radius: 0 12px 12px 0;">
                                <option value="" disabled selected>-- Pilih Wali Kelas --</option>
                                <?php if (!empty($guru_list)): ?>
                                    <?php foreach ($guru_list as $guru): ?>
                                        <?php if (isset($assigned_walikelas_ids) && in_array($guru->guru_id, $assigned_walikelas_ids)) continue; ?>
                                        <option value="<?= $guru->guru_id ?>"><?= html_escape($guru->guru_namalengkap) ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 bg-light">
                    <button type="button" class="btn btn-secondary rounded-pill px-4 fw-bold"
                        data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                        <i class="bi bi-save-fill me-1"></i> Simpan Rombel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Rombel -->
<div class="modal fade" id="modalEditRombel" tabindex="-1" aria-labelledby="modalEditRombelLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
            <form action="<?= site_url('rombel/aksi_edit') ?>" method="post" id="formEditRombel">
                <?php if (isset($this->security)): ?>
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>"
                        value="<?= $this->security->get_csrf_hash() ?>">
                <?php endif; ?>
                <div class="modal-header border-0 p-4"
                    style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white;">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-20 rounded-3 p-2 me-3">
                            <i class="bi bi-pencil-square fs-4"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold mb-0" id="modalEditRombelLabel">Edit Rombel</h5>
                            <small class="text-white-50">Pembaruan Struktur Kelas</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" name="rombel_id" id="edit_rombel_id_val">
                    
                    <div class="mb-4">
                        <label for="edit_rombel_nama_val" class="form-label fw-bold text-dark">Nama Rombel <span
                                class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i
                                    class="bi bi-alphabet-uppercase"></i></span>
                            <input type="text" class="form-control border-light bg-light py-2" id="edit_rombel_nama_val"
                                name="rombel_nama" placeholder="Contoh: X MIPA 1" required
                                style="border-radius: 0 12px 12px 0;">
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="edit_walikelas_id_val" class="form-label fw-bold text-dark">Wali Kelas <span
                                class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="bi bi-person-badge"></i></span>
                            <select class="form-select border-light bg-light py-2" id="edit_walikelas_id_val" name="walikelas_id"
                                required style="border-radius: 0 12px 12px 0;">
                                <option value="" disabled selected>-- Pilih Wali Kelas --</option>
                                <?php if (!empty($guru_list)): ?>
                                    <?php foreach ($guru_list as $guru): ?>
                                        <option value="<?= $guru->guru_id ?>"><?= html_escape($guru->guru_namalengkap) ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-0">
                        <label for="edit_guru_bk_id_val" class="form-label fw-bold text-dark">Guru BK (BP/BK)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="bi bi-person-check"></i></span>
                            <select class="form-select border-light bg-light py-2" id="edit_guru_bk_id_val" name="guru_bk_id"
                                style="border-radius: 0 12px 12px 0;">
                                <option value="0">-- Kosongkan / Tanpa BK --</option>
                                <?php if (!empty($guru_list)): ?>
                                    <?php foreach ($guru_list as $guru): ?>
                                        <option value="<?= $guru->guru_id ?>"><?= html_escape($guru->guru_namalengkap) ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 bg-light">
                    <button type="button" class="btn btn-secondary rounded-pill px-4 fw-bold"
                        data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning rounded-pill px-4 fw-bold shadow-sm text-white">
                        <i class="bi bi-save-fill me-1"></i> Perbarui Rombel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Guru BK -->
<div class="modal fade" id="modalEditGuruBK" tabindex="-1" aria-labelledby="modalEditGuruBKLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
            <form action="<?= site_url('rombel/aksi_edit_guru_bk') ?>" method="post" id="formEditGuruBK">
                <?php if (isset($this->security)): ?>
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>"
                        value="<?= $this->security->get_csrf_hash() ?>">
                <?php endif; ?>
                <div class="modal-header border-0 p-4"
                    style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-20 rounded-3 p-2 me-3">
                            <i class="bi bi-person-check fs-4"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold mb-0" id="modalEditGuruBKLabel">Edit Guru BK</h5>
                            <small class="text-white-50">Penetapan Pembimbing Rombel</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" name="rombel_id" id="edit_rombel_id">
                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark">Target Rombel</label>
                        <input type="text" class="form-control border-0 bg-light fw-bold text-primary py-2"
                            id="edit_rombel_nama" readonly style="border-radius: 12px;">
                    </div>
                    <div class="mb-0">
                        <label for="edit_guru_bk_id" class="form-label fw-bold text-dark">Pilih Guru BK <span
                                class="text-danger">*</span></label>
                        <select class="form-select border-light bg-light py-2" id="edit_guru_bk_id" name="guru_bk_id"
                            required style="border-radius: 12px;">
                            <option value="" disabled selected>-- Pilih Guru BK --</option>
                            <option value="0">-- Hapus Guru BK --</option>
                            <?php if (!empty($guru_list)): ?>
                                <?php foreach ($guru_list as $guru): ?>
                                    <option value="<?= $guru->guru_id ?>"><?= html_escape($guru->guru_namalengkap) ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 bg-light">
                    <button type="button" class="btn btn-secondary rounded-pill px-4 fw-bold"
                        data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold shadow-sm">
                        <i class="bi bi-check-circle-fill me-1"></i> Update Guru BK
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Portofolio -->
<div class="modal fade" id="modalPortofolio" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
            <div class="modal-header border-0 p-4"
                style="background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%); color: white;">
                <div class="d-flex align-items-center">
                    <div class="bg-white bg-opacity-20 rounded-3 p-2 me-3">
                        <i class="bi bi-pie-chart-fill fs-4"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="porto_nama_rombel">Portofolio Kelas</h5>
                        <small class="text-white-50">Tahun Ajaran <span id="porto_tahun"></span></small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-light">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="p-3 bg-white rounded-4 shadow-sm border border-primary border-opacity-10 text-center">
                            <i class="bi bi-people-fill text-primary fs-3 mb-2 d-block"></i>
                            <h4 class="fw-bold mb-0" id="porto_siswa">0</h4>
                            <small class="text-muted">Total Siswa</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-white rounded-4 shadow-sm border border-warning border-opacity-25 text-center">
                            <i class="bi bi-clock-history text-warning fs-3 mb-2 d-block"></i>
                            <h4 class="fw-bold mb-0" id="porto_kesiangan">0</h4>
                            <small class="text-muted">Jml Kesiangan</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-white rounded-4 shadow-sm border border-danger border-opacity-25 text-center">
                            <i class="bi bi-exclamation-triangle-fill text-danger fs-3 mb-2 d-block"></i>
                            <h4 class="fw-bold mb-0" id="porto_pelanggaran">0</h4>
                            <small class="text-muted">Jml Pelanggaran</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-white rounded-4 shadow-sm border border-success border-opacity-25 text-center">
                            <i class="bi bi-award-fill text-success fs-3 mb-2 d-block"></i>
                            <h4 class="fw-bold mb-0" id="porto_prestasi">0</h4>
                            <small class="text-muted">Jml Prestasi</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 p-3 bg-white justify-content-center">
                <button type="button" class="btn btn-secondary rounded-pill px-4 fw-bold"
                    data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Kenaikan Tingkat -->
<div class="modal fade" id="modalKenaikanTingkat" tabindex="-1" aria-labelledby="modalKenaikanTingkatLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
            <form action="<?= site_url('rombel/aksi_kenaikan_tingkat') ?>" method="post" id="formKenaikanTingkat">
                <?php if (isset($this->security)): ?>
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>"
                        value="<?= $this->security->get_csrf_hash() ?>">
                <?php endif; ?>
                <div class="modal-header border-0 p-4"
                    style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); color: white;">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-20 rounded-3 p-2 me-3">
                            <i class="bi bi-arrow-up-circle fs-4"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold mb-0" id="modalKenaikanTingkatLabel">Kenaikan Tingkat</h5>
                            <small class="text-white-50">Transisi Masa Ajaran Baru</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" name="rombel_id" id="naik_rombel_id">
                    <div
                        class="p-3 bg-info bg-opacity-10 border border-info border-opacity-20 rounded-4 mb-4 small text-info d-flex align-items-start shadow-sm">
                        <i class="bi bi-info-circle-fill me-2 mt-1"></i>
                        <div>Siswa di rombel ini tetap sama, namun <strong>Nama Rombel</strong>, <strong>Wali
                                Kelas</strong>, dan <strong>Guru BK</strong> akan diperbarui ke masa ajaran baru.</div>
                    </div>
                    <div class="mb-3">
                        <label for="naik_rombel_nama" class="form-label fw-bold text-dark">Nama Rombel Baru <span
                                class="text-danger">*</span></label>
                        <input type="text" class="form-control border-light bg-light py-2" id="naik_rombel_nama"
                            name="rombel_nama" placeholder="Contoh: XI MIPA 1" required style="border-radius: 12px;">
                    </div>
                    <div class="mb-3">
                        <label for="naik_tahun_id" class="form-label fw-bold text-dark">Tahun Ajaran Tujuan <span
                                class="text-danger">*</span></label>
                        <select class="form-select border-light bg-light py-2" id="naik_tahun_id"
                            name="tahun_id" required style="border-radius: 12px;">
                            <option value="" disabled selected>-- Pilih Tahun Ajaran Tujuan --</option>
                            <?php if (!empty($tahunajaran_list)): ?>
                                <?php foreach ($tahunajaran_list as $ta): ?>
                                    <option value="<?= $ta->tahun_id ?>"><?= html_escape($ta->tahun_ajaran) ?> (<?= html_escape($ta->status) ?>)</option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="naik_walikelas_id" class="form-label fw-bold text-dark">Wali Kelas Baru</label>
                            <select class="form-select border-light bg-light py-2" id="naik_walikelas_id"
                                name="walikelas_id" required style="border-radius: 12px;">
                                <option value="" disabled selected>-- Pilih --</option>
                                <?php if (!empty($guru_list)): ?>
                                    <?php foreach ($guru_list as $guru): ?>
                                        <option value="<?= $guru->guru_id ?>"><?= html_escape($guru->guru_namalengkap) ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="naik_guru_bk_id" class="form-label fw-bold text-dark">Guru BK Baru</label>
                            <select class="form-select border-light bg-light py-2" id="naik_guru_bk_id"
                                name="guru_bk_id" required style="border-radius: 12px;">
                                <option value="" disabled selected>-- Pilih --</option>
                                <option value="0">-- Kosongkan --</option>
                                <?php if (!empty($guru_list)): ?>
                                    <?php foreach ($guru_list as $guru): ?>
                                        <option value="<?= $guru->guru_id ?>"><?= html_escape($guru->guru_namalengkap) ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 bg-light">
                    <button type="button" class="btn btn-secondary rounded-pill px-4 fw-bold"
                        data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm"
                        style="background-color: #7c3aed; border: none;">
                        <i class="bi bi-rocket-takeoff-fill me-1"></i> Proses Kenaikan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<script>
    $(document).ready(function () {
        // Initialize DataTable with Premium Configuration
        const table = $('#tabel-rombel').DataTable({
            paging: true,
            pageLength: 10,
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Semua"]],
            language: {
                search: "Cari Rombel:",
                lengthMenu: "Tampilkan _MENU_ entri",
                info: "Menampilkan _START_ hingga _END_ dari _TOTAL_ entri",
                paginate: {
                    previous: "<i class='bi bi-chevron-left'></i>",
                    next: "<i class='bi bi-chevron-right'></i>"
                },
                zeroRecords: "<div class='py-4'><i class='bi bi-search fs-2 opacity-25'></i><br>Tidak ditemukan data yang cocok</div>"
            },
            responsive: true,
            order: [[1, 'asc']],
            columnDefs: [
                { orderable: false, targets: [6] },
                { className: "dt-center", targets: [0, 3, 4, 5, 6] }
            ]
        });

        // Handle Klik Edit Guru BK
        $(document).on('click', '.btn-edit-guru-bk', function (e) {
            e.preventDefault();
            const rombelId = $(this).data('rombel-id');
            const rombelNama = $(this).data('rombel-nama');
            const guruBkId = $(this).data('guru-bk-id') || '';

            $('#edit_rombel_id').val(rombelId);
            $('#edit_rombel_nama').val(rombelNama);
            $('#edit_guru_bk_id').val(guruBkId).trigger('change');

            $('#modalEditGuruBK').modal('show');
        });

        // AJAX Handler for Edit Guru BK
        $('#formEditGuruBK').on('submit', function (e) {
            e.preventDefault();
            const form = $(this);
            const submitBtn = form.find('button[type="submit"]');
            const originalContent = submitBtn.html();

            submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Memproses...');

            $.ajax({
                url: form.attr('action'),
                type: 'POST',
                data: form.serialize(),
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        $('#modalEditGuruBK').modal('hide');
                        Swal.fire({
                            icon: 'success',
                            title: 'Terupdate!',
                            text: response.message || 'Data Guru BK berhasil diperbarui.',
                            timer: 2000,
                            showConfirmButton: false,
                            background: '#ffffff',
                            customClass: { popup: 'rounded-4' }
                        });
                        setTimeout(function(){ location.reload(); }, 2000);
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: response.message || 'Terjadi kesalahan sistem.',
                            confirmButtonColor: '#ef4444'
                        });
                        submitBtn.prop('disabled', false).html(originalContent);
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    Swal.fire({ icon: 'error', title: 'Error!', text: 'Gagal menghubungi server: ' + textStatus, confirmButtonColor: '#ef4444' });
                    submitBtn.prop('disabled', false).html(originalContent);
                }
            });
        });

        // Handle Kenaikan Tingkat Modal Data
        $(document).on('click', '.btn-kenaikan-tingkat', function () {
            const rombelId = $(this).data('rombel-id');
            const rombelNama = $(this).data('rombel-nama');
            const walikelasId = $(this).data('walikelas-id');
            const guruBkId = $(this).data('guru-bk-id') || '';

            $('#naik_rombel_id').val(rombelId);
            $('#naik_rombel_nama').val(rombelNama);
            $('#naik_walikelas_id').val(walikelasId).trigger('change');
            $('#naik_guru_bk_id').val(guruBkId);
        });

        // Handle Klik Edit Rombel
        $(document).on('click', '.btn-edit-rombel-trigger', function (e) {
            e.preventDefault();
            const rombelId = $(this).data('rombel-id');
            const rombelNama = $(this).data('rombel-nama');
            const walikelasId = $(this).data('walikelas-id');
            const guruBkId = $(this).data('guru-bk-id') || '0';

            $('#edit_rombel_id_val').val(rombelId);
            $('#edit_rombel_nama_val').val(rombelNama);
            
            const assigned_ids = <?= json_encode(isset($assigned_walikelas_ids) ? $assigned_walikelas_ids : []) ?>;
            
            // Enable all options first
            $('#edit_walikelas_id_val option').prop('disabled', false);
            $('#edit_walikelas_id_val option[value=""]').prop('disabled', true); // Keep placeholder disabled
            
            // Disable options that are assigned to OTHER rombels
            $('#edit_walikelas_id_val option').each(function() {
                const val = $(this).val();
                if (val && val != walikelasId && assigned_ids.includes(val)) {
                    $(this).prop('disabled', true);
                }
            });

            $('#edit_walikelas_id_val').val(walikelasId).trigger('change');
            $('#edit_guru_bk_id_val').val(guruBkId).trigger('change');

            $('#modalEditRombel').modal('show');
        });

        // Portofolio click handler
        $(document).on('click', '.btn-portofolio-trigger', function(e) {
            e.preventDefault();
            const rombelId = $(this).data('rombel-id');
            const btn = $(this);
            const originalIcon = btn.find('i').attr('class');
            
            btn.find('i').attr('class', 'spinner-border spinner-border-sm me-2');
            
            $.ajax({
                url: '<?= site_url("rombel/get_portofolio/") ?>' + rombelId,
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    btn.find('i').attr('class', originalIcon);
                    if (response.success) {
                        $('#porto_nama_rombel').text('Kelas ' + response.data.nama_rombel);
                        $('#porto_tahun').text(response.data.tahun);
                        $('#porto_siswa').text(response.data.siswa);
                        $('#porto_kesiangan').text(response.data.kesiangan);
                        $('#porto_pelanggaran').text(response.data.pelanggaran);
                        $('#porto_prestasi').text(response.data.prestasi);
                        $('#modalPortofolio').modal('show');
                    } else {
                        Swal.fire({icon: 'error', title: 'Oops...', text: 'Gagal mengambil data portofolio'});
                    }
                },
                error: function() {
                    btn.find('i').attr('class', originalIcon);
                    Swal.fire({icon: 'error', title: 'Oops...', text: 'Terjadi kesalahan server'});
                }
            });
        });
    });
</script>
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        if($.fn.select2) {
            $('#edit_guru_bk_id').select2({
                dropdownParent: $('#modalEditGuruBK'),
                width: '100%',
                placeholder: "-- Pilih Guru BK --",
                language: { noResults: function() { return "Guru tidak ditemukan"; } }
            });

            $('#walikelas_id').select2({
                dropdownParent: $('#modalTambahRombel'),
                width: '100%',
                placeholder: "-- Pilih Wali Kelas --",
                language: { noResults: function() { return "Guru tidak ditemukan"; } }
            });

            $('#edit_walikelas_id_val').select2({
                dropdownParent: $('#modalEditRombel'),
                width: '100%',
                placeholder: "-- Pilih Wali Kelas --",
                language: { noResults: function() { return "Guru tidak ditemukan"; } }
            });

            $('#naik_walikelas_id').select2({
                dropdownParent: $('#modalKenaikanTingkat'),
                width: '100%',
                placeholder: "-- Pilih Wali Kelas Baru --",
                language: { noResults: function() { return "Guru tidak ditemukan"; } }
            });
        }
    });
</script>