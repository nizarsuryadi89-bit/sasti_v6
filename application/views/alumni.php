<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&family=Inter:wght@300;400;500;600&display=swap');

    :root {
        --p-primary: #334155;
        --p-accent: #d4af37;
        --p-success: #059669;
        --p-danger: #e11d48;
        --p-warning: #d97706;
        --p-info: #0284c7;
        --p-dark: #0f172a;
        --p-border: #f1f5f9;
        --card-shadow: 0 1px 3px rgba(0,0,0,0.05);
        --card-hover-shadow: 0 10px 20px -5px rgba(0, 0, 0, 0.05);
    }

    .pengguna-body {
        background: #f8fafc;
        min-height: 100vh;
        padding: 1.5rem;
        font-family: 'Inter', sans-serif;
        color: var(--p-dark);
    }

    .premium-hero {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 24px;
        padding: 1.5rem 2rem;
        color: white;
        margin-bottom: 1.5rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px -10px rgba(15, 23, 42, 0.3);
    }

    .p-card {
        background: white;
        border-radius: 20px;
        border: 1px solid var(--p-border);
        box-shadow: var(--card-shadow);
        transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
    }

    .p-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--card-hover-shadow);
    }

    .stat-pill-siswa {
        display: flex;
        align-items: center;
        padding: 1.25rem;
        gap: 1.25rem;
    }

    .stat-icon-siswa {
        width: 50px;
        height: 50px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        flex-shrink: 0;
    }

    .table-premium thead th {
        background: #f8fafc;
        color: #64748b;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.65rem;
        letter-spacing: 0.05em;
        padding: 1rem;
        border-bottom: 1px solid #f1f5f9;
    }

    .btn-premium {
        border-radius: 10px;
        padding: 0.5rem 1.25rem;
        font-weight: 600;
        transition: 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.85rem;
    }

    .btn-premium-light {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: white;
        backdrop-filter: blur(8px);
    }

    .btn-premium-light:hover {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        transform: translateY(-2px);
    }

    .outfit { font-family: 'Outfit', sans-serif; }

    .tracer-chart-wrap {
        position: relative;
        height: 300px;
    }

    @media (max-width: 768px) {
        .pengguna-body { padding: 1rem; }
        .premium-hero { padding: 1.25rem; border-radius: 20px; }
        .tracer-chart-wrap { height: 260px; }
    }
</style>

<div class="pengguna-body">
    <!-- Header Section -->
    <?php
    ob_start();
    ?>
    <div class="d-flex gap-2 flex-wrap justify-content-md-end">
        <?php if ($this->session->userdata('level') == 'administrator'): ?>
            <button type="button" class="btn btn-premium btn-light text-primary border shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahAlumni">
                <i class="bi bi-person-plus-fill"></i> Tambah Alumni
            </button>
        <?php endif; ?>
        <button type="button" class="btn btn-premium btn-light border shadow-sm" data-bs-toggle="modal" data-bs-target="#modalSOP">
            <i class="bi bi-book"></i> SOP
        </button>
        <div class="btn btn-premium border shadow-sm text-dark fw-bold" style="background: var(--p-accent);">
            <i class="bi bi-stars"></i> <?= isset($stats['total']) ? $stats['total'] : 0 ?> Alumni
        </div>
    </div>
    <?php
    $header_actions = ob_get_clean();

    $this->load->view('components/header', [
        'title' => 'Database Alumni 🎓',
        'subtitle' => 'Rekam jejak para lulusan terbaik SAS-TI',
        'actions' => $header_actions
    ]);
    ?>

    <!-- Career Path Stats Row -->
    <div class="row g-3 mb-4">
        <div class="col-4">
            <div class="p-card stat-pill-siswa" style="border-left: 4px solid var(--p-info);">
                <div class="stat-icon-siswa bg-info bg-opacity-10 text-info">
                    <i class="bi bi-mortarboard-fill"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase extra-small">KULIAH</small>
                    <span class="fw-bold fs-5 outfit"><?= isset($stats['kuliah']) ? $stats['kuliah'] : 0 ?> <small class="fw-normal text-muted" style="font-size: 0.7rem;">Alumni</small></span>
                </div>
            </div>
        </div>
        <div class="col-4">
            <div class="p-card stat-pill-siswa" style="border-left: 4px solid var(--p-success);">
                <div class="stat-icon-siswa bg-success bg-opacity-10 text-success">
                    <i class="bi bi-briefcase-fill"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase extra-small">BEKERJA</small>
                    <span class="fw-bold fs-5 outfit"><?= isset($stats['kerja']) ? $stats['kerja'] : 0 ?> <small class="fw-normal text-muted" style="font-size: 0.7rem;">Alumni</small></span>
                </div>
            </div>
        </div>
        <div class="col-4">
            <div class="p-card stat-pill-siswa" style="border-left: 4px solid var(--p-accent);">
                <div class="stat-icon-siswa bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-shop"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase extra-small">WIRAUSAHA</small>
                    <span class="fw-bold fs-5 outfit"><?= isset($stats['wirausaha']) ? $stats['wirausaha'] : 0 ?> <small class="fw-normal text-muted" style="font-size: 0.7rem;">Alumni</small></span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4">
            <div class="p-card stat-pill-siswa">
                <div class="stat-icon-siswa bg-secondary bg-opacity-10 text-secondary">
                    <i class="bi bi-mortarboard"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase extra-small">TOTAL ALUMNI</small>
                    <span class="fw-bold fs-5 outfit"><?= isset($stats['total']) ? $stats['total'] : 0 ?> <small class="fw-normal text-muted" style="font-size: 0.75rem;">Jiwa</small></span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="p-card stat-pill-siswa">
                <div class="stat-icon-siswa bg-info bg-opacity-10 text-info">
                    <i class="bi bi-gender-male"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase extra-small">LAKI-LAKI</small>
                    <span class="fw-bold fs-5 outfit"><?= isset($stats['laki']) ? $stats['laki'] : 0 ?></span>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4 d-none d-md-flex">
            <div class="p-card stat-pill-siswa w-100">
                <div class="stat-icon-siswa bg-danger bg-opacity-10 text-danger">
                    <i class="bi bi-gender-female"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase extra-small">PEREMPUAN</small>
                    <span class="fw-bold fs-5 outfit"><?= isset($stats['perempuan']) ? $stats['perempuan'] : 0 ?></span>
                </div>
            </div>
        </div>
    </div>

    <?php
    $tracer = $tracer ?? [
        'labels' => [
            'kuliah' => 'Studi lanjut',
            'kerja' => 'Bekerja',
            'wirausaha' => 'Berwirausaha',
            'mencari_kerja' => 'Mencari kerja',
            'lainnya' => 'Lainnya',
            'belum_diisi' => 'Belum terkonfirmasi'
        ],
        'counts' => [],
        'total' => 0,
        'year_labels' => [],
        'year_data' => []
    ];
    $tracer_total = (int) ($tracer['total'] ?? 0);
    $tracer_reported = $tracer_total - (int) ($tracer['counts']['belum_diisi'] ?? 0);
    $tracer_rate = $tracer_total > 0 ? round(($tracer_reported / $tracer_total) * 100) : 0;
    $tracer_statuses = [
        'kuliah' => $tracer['labels']['kuliah'],
        'kerja' => $tracer['labels']['kerja'],
        'wirausaha' => $tracer['labels']['wirausaha'],
        'mencari_kerja' => $tracer['labels']['mencari_kerja'],
        'lainnya' => $tracer['labels']['lainnya'],
        'belum_diisi' => $tracer['labels']['belum_diisi']
    ];
    $tracer_colors = [
        'kuliah' => '#2563eb',
        'kerja' => '#059669',
        'wirausaha' => '#d97706',
        'mencari_kerja' => '#7c3aed',
        'lainnya' => '#64748b',
        'belum_diisi' => '#cbd5e1'
    ];
    ?>
    <section class="p-card p-3 p-md-4 mb-4" aria-labelledby="tracer-study-title">
        <div class="d-flex flex-column flex-md-row justify-content-between gap-2 mb-3">
            <div>
                <h5 class="fw-bold outfit mb-1" id="tracer-study-title">
                    <i class="bi bi-bar-chart-line-fill text-primary me-2"></i>Tracer Study Alumni
                </h5>
                <p class="text-muted small mb-0">Ringkasan status setelah lulus dan perbandingannya antar tahun kelulusan.</p>
            </div>
            <div class="text-md-end">
                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2">
                    <?= number_format($tracer_reported) ?> dari <?= number_format($tracer_total) ?> status tercatat
                </span>
                <div class="small text-muted mt-1"><?= $tracer_rate ?>% kelengkapan data status</div>
            </div>
        </div>
        <div class="alert alert-light border small text-muted mb-4" role="note">
            Grafik menunjukkan status tracer yang tersimpan, bukan nilai atau penilaian akademik. Status “mencari kerja” tanpa detail dianggap belum terkonfirmasi karena nilai tersebut juga menjadi status awal sistem. Tahun pada grafik tren hanya memakai tahun lulus yang tercatat secara eksplisit; data tanpa tahun tidak ditampilkan di tren.
        </div>
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="border rounded-4 p-3 h-100">
                    <h6 class="fw-bold mb-3">Status alumni saat ini</h6>
                    <div class="tracer-chart-wrap">
                        <canvas id="tracerStatusChart" role="img" aria-label="Grafik distribusi status tracer alumni"></canvas>
                    </div>
                    <ul class="list-unstyled small mb-0 mt-3">
                        <?php foreach ($tracer_statuses as $key => $meta): ?>
                            <?php $count = (int) ($tracer['counts'][$key] ?? 0); ?>
                            <li class="d-flex justify-content-between align-items-center py-1">
                                <span><span class="d-inline-block rounded-circle me-2" style="width: 10px; height: 10px; background: <?= $tracer_colors[$key] ?>;"></span><?= $meta ?></span>
                                <strong><?= number_format($count) ?><?= $tracer_total > 0 ? ' (' . round(($count / $tracer_total) * 100) . '%)' : '' ?></strong>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="border rounded-4 p-3 h-100">
                    <h6 class="fw-bold mb-1">Tren status per tahun lulus</h6>
                    <p class="small text-muted mb-3">Jumlah alumni pada tiap status; gunakan legenda untuk menyembunyikan kategori.</p>
                    <?php if (!empty($tracer['year_labels'])): ?>
                        <div class="tracer-chart-wrap">
                            <canvas id="tracerYearChart" role="img" aria-label="Grafik tren status tracer berdasarkan tahun kelulusan"></canvas>
                        </div>
                    <?php else: ?>
                        <div class="d-flex align-items-center justify-content-center text-center text-muted small h-100 py-5">
                            Belum ada data tahun lulus yang dapat ditampilkan pada grafik tren.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Filter Section -->
    <div class="p-card mb-4 p-3 shadow-sm" style="border-left: 4px solid var(--p-primary);">
        <form id="filterForm" class="row g-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label fw-bold text-muted small text-uppercase">Angkatan</label>
                <select name="angkatan" id="filter_angkatan" class="form-select border-0 bg-light rounded-3 shadow-none fw-bold">
                    <option value="">Semua Angkatan</option>
                    <?php if (!empty($list_angkatan)): ?>
                        <?php foreach ($list_angkatan as $angkatan): ?>
                            <option value="<?= $angkatan ?>">Angkatan 20<?= $angkatan ?></option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label fw-bold text-muted small text-uppercase">Status Karir</label>
                <select name="status_alumni" id="filter_status" class="form-select border-0 bg-light rounded-3 shadow-none fw-bold">
                    <option value="">Semua Status</option>
                    <option value="kuliah">Kuliah</option>
                    <option value="kerja">Bekerja</option>
                    <option value="wirausaha">Wirausaha</option>
                    <option value="mencari_kerja">Mencari Kerja</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="button" id="btnResetFilter" class="btn btn-light w-100 rounded-3 text-muted border fw-bold"><i class="bi bi-arrow-clockwise me-1"></i> Reset</button>
            </div>
        </form>
    </div>

    <div class="row g-4 mb-4">
        <!-- Sidebar Stats -->
        <div class="col-md-3">
            <div class="p-card h-100 p-4">
                <h6 class="fw-bold mb-3 outfit d-flex align-items-center gap-2">
                    <i class="bi bi-calendar-event text-accent"></i> Persebaran Lulusan
                </h6>
                <div class="list-group list-group-flush gap-2">
                    <?php if (!empty($stats['tahun_stats'])): ?>
                        <?php foreach ($stats['tahun_stats'] as $tahun => $jumlah): ?>
                            <div class="d-flex justify-content-between align-items-center p-2 rounded-3 hover-bg-light" style="font-size: 0.85rem;">
                                <span class="text-muted">Angkatan <?= $tahun ?></span>
                                <span class="badge bg-light text-dark rounded-pill border fw-bold"><?= $jumlah ?></span>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted small text-center py-3">Belum ada data</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Main Table Content -->
        <div class="col-md-9 d-none d-md-block">
            <div class="p-card h-100 shadow-sm overflow-hidden" style="border-top: 3px solid var(--p-primary);">
                <div class="table-responsive">
                    <table id="tabel-alumni" class="table table-hover mb-0 table-premium" style="width:100%">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 50px;">#</th>
                                <th>IDENTITAS</th>
                                <th>NAMA LENGKAP</th>
                                <th class="text-center">JK</th>
                                <th class="text-center">LULUS</th>
                                <th class="text-center">STATUS</th>
                                <th class="text-center">ROMBEL</th>
                                <th class="text-center">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Data dimuat melalui AJAX -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile View -->
    <div class="d-md-none">
        <div id="card-list-mobile-alumni">
            <!-- Data mobile akan dimuat di sini melalui DataTables drawCallback -->
        </div>
    </div>
</div>

<!-- Modal Edit Alumni (Admin) -->
<div class="modal fade" id="modalEditAlumni" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header bg-dark text-white p-4">
                <h5 class="modal-title fw-bold outfit"><i class="bi bi-pencil-square text-warning me-2"></i> Update Karir Alumni</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEditAlumni">
                <input type="hidden" name="nim" id="edit_nim">
                <div class="modal-body p-4">
                    <div class="mb-4 text-center">
                        <h6 class="text-muted small mb-1">Nama Alumni</h6>
                        <div id="edit_nama_display" class="fw-bold fs-5 text-dark"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Status Saat Ini</label>
                        <select name="status_alumni" id="edit_status" class="form-select border-0 bg-light rounded-3 p-3 shadow-none fw-bold" required>
                            <option value="mencari_kerja">Mencari Kerja</option>
                            <option value="kuliah">Kuliah / Studi Lanjut</option>
                            <option value="kerja">Bekerja</option>
                            <option value="wirausaha">Berwirausaha / Bisnis</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Nama Instansi / Detail</label>
                        <input type="text" name="detail_alumni" id="edit_detail" class="form-control border-0 bg-light rounded-3 p-3 shadow-none" 
                               list="list_universitas"
                               placeholder="Contoh: Universitas Gadjah Mada, PT. Maju Jaya, atau Nama Usaha Anda">
                        <datalist id="list_universitas">
                            <!-- Data dari API akan masuk ke sini -->
                        </datalist>
                        <div id="loading_univ" class="extra-small mt-2 text-info d-none">
                            <div class="spinner-border spinner-border-sm me-1" role="status"></div> Mengambil daftar universitas...
                        </div>
                        <div class="form-text extra-small mt-2"><i class="bi bi-info-circle me-1"></i> Tuliskan nama kampus, tempat kerja, atau jenis usaha secara spesifik.</div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 bg-light">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-dark rounded-pill px-5 shadow">
                        <i class="bi bi-check-circle me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Tambah Alumni (Admin) -->
<div class="modal fade" id="modalTambahAlumni" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header bg-dark text-white p-4">
                <h5 class="modal-title fw-bold outfit"><i class="bi bi-person-plus-fill text-info me-2"></i> Input Data Alumni Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formTambahAlumni">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control border-0 bg-light rounded-3 p-3 shadow-none" required placeholder="Nama Lengkap Alumni">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">NIS (Opsional)</label>
                        <input type="text" name="nis" class="form-control border-0 bg-light rounded-3 p-3 shadow-none" placeholder="Kosongkan jika tidak ada">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-select border-0 bg-light rounded-3 p-3 shadow-none fw-bold" required>
                            <option value="l">Laki-laki</option>
                            <option value="p">Perempuan</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Tahun Lulus</label>
                        <input type="number" name="tahun_lulus" class="form-control border-0 bg-light rounded-3 p-3 shadow-none" required placeholder="Misal: 2025">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Status Saat Ini</label>
                        <select name="status_alumni" id="tambah_status" class="form-select border-0 bg-light rounded-3 p-3 shadow-none fw-bold" required>
                            <option value="mencari_kerja">Mencari Kerja</option>
                            <option value="kuliah">Kuliah / Studi Lanjut</option>
                            <option value="kerja">Bekerja</option>
                            <option value="wirausaha">Berwirausaha / Bisnis</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Instansi / Pekerjaan / Kampus</label>
                        <input type="text" name="detail_alumni" id="tambah_detail" class="form-control border-0 bg-light rounded-3 p-3 shadow-none" placeholder="Detail Instansi">
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 bg-light">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-dark rounded-pill px-5 shadow">
                        <i class="bi bi-save me-1"></i> Simpan Alumni
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- Modal Detail Alumni -->
<div class="modal fade" id="modalDetailAlumni" tabindex="-1" aria-labelledby="modalDetailAlumniLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header"
                style="background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%); color: white;">
                <h5 class="modal-title fw-bold" id="modalDetailAlumniLabel">
                    <i class="bi bi-person-badge-fill me-2"></i> Detail Informasi Alumni
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body p-0" id="modal-body-detail">
                <div class="text-center p-5">
                    <div class="spinner-border text-info mb-3" role="status" style="width: 3rem; height: 3rem;">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 bg-light p-3">
                <button type="button" class="btn btn-dark rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal SOP Panduan -->
<div class="modal fade" id="modalSOP" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
            <div class="modal-body p-0">
                <div class="row g-0">
                    <div class="col-md-3 bg-dark p-5 text-white">
                        <div class="text-center mb-5">
                            <i class="bi bi-mortarboard-fill text-warning mb-3 d-block" style="font-size: 4rem;"></i>
                            <h4 class="fw-bold">Panduan Alumni</h4>
                            <p class="text-white-50 small">Sistem Administrasi Santri & Siswa Terpadu</p>
                        </div>
                        <div class="nav flex-column nav-pills gap-3" id="v-pills-tab" role="tablist">
                            <button class="nav-link active text-start py-3 px-4 border-0 shadow-none fw-bold"
                                data-bs-toggle="pill" data-bs-target="#sop-overview" type="button">
                                <i class="bi bi-info-circle me-2"></i> Ringkasan
                            </button>
                            <button class="nav-link text-start py-3 px-4 border-0 shadow-none fw-bold"
                                data-bs-toggle="pill" data-bs-target="#sop-detail" type="button">
                                <i class="bi bi-eye me-2"></i> Lihat Detail
                            </button>
                            <button class="nav-link text-start py-3 px-4 border-0 shadow-none fw-bold"
                                data-bs-toggle="pill" data-bs-target="#sop-reaktivasi" type="button">
                                <i class="bi bi-arrow-counterclockwise me-2"></i> Reaktivasi
                            </button>
                            <button class="nav-link text-start py-3 px-4 border-0 shadow-none fw-bold"
                                data-bs-toggle="pill" data-bs-target="#sop-stats" type="button">
                                <i class="bi bi-bar-chart me-2"></i> Statistik
                            </button>
                        </div>
                    </div>
                    <div class="col-md-9 p-5 bg-white">
                        <div class="tab-content">
                            <!-- Ringkasan -->
                            <div class="tab-pane fade show active" id="sop-overview">
                                <h5 class="fw-bold mb-4 text-dark">Wilujeng Sumping di Database Alumni! 👋</h5>
                                <p class="text-muted">Halaman ini menyimpan data seluruh siswa yang telah menyelesaikan
                                    masa studi. Data ini penting untuk keperluan administrasi, legalisir, dan tracking
                                    karir lulusan.</p>
                                <div class="row g-4 mt-2">
                                    <div class="col-md-6">
                                        <div class="d-flex gap-3">
                                            <div class="stat-icon-siswa bg-primary bg-opacity-10 text-primary small"
                                                style="width:40px; height:40px;"><i class="bi bi-archive"></i></div>
                                            <div>
                                                <h6 class="fw-bold mb-1">Arsip Digital</h6>
                                                <p class="small text-muted">Seluruh data, foto, dan history rombel
                                                    terakhir tersimpan secara permanen.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="d-flex gap-3">
                                            <div class="stat-icon-siswa bg-success bg-opacity-10 text-success small"
                                                style="width:40px; height:40px;"><i class="bi bi-plus-slash-minus"></i>
                                            </div>
                                            <div>
                                                <h6 class="fw-bold mb-1">Auto-Graduation</h6>
                                                <p class="small text-muted">Siswa pindah ke sini otomatis saat proses
                                                    "Luluskan" dilakukan di menu Siswa.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Lihat Detail -->
                            <div class="tab-pane fade" id="sop-detail">
                                <h5 class="fw-bold mb-4 text-dark">Melihat Detail Alumni</h5>
                                <div class="alert alert-info border-0 shadow-sm rounded-4 mb-4">
                                    <i class="bi bi-lightbulb me-2"></i> Klik ikon mata <i class="bi bi-eye-fill"></i>
                                    untuk melihat profil lengkap alumni.
                                </div>
                                <ol class="list-group list-group-numbered border-0">
                                    <li class="list-group-item border-0 px-0 py-3">Cari nama alumni pada kolom pencarian
                                        tabel.</li>
                                    <li class="list-group-item border-0 px-0 py-3">Klik tombol biru <strong>"Lihat
                                            Detail"</strong> di kolom aksi.</li>
                                    <li class="list-group-item border-0 px-0 py-3">Sistem akan menampilkan data diri,
                                        foto profil terakhir, dan informasi akademik lainnya.</li>
                                </ol>
                            </div>

                            <!-- Reaktivasi -->
                            <div class="tab-pane fade" id="sop-reaktivasi">
                                <div class="text-center mb-4">
                                    <i class="bi bi-arrow-counterclockwise text-warning" style="font-size: 3rem;"></i>
                                    <h5 class="fw-bold mt-2 text-dark">Proses Reaktivasi Siswa</h5>
                                </div>
                                <p class="text-muted text-center">Terkadang terjadi kesalahan klik kelulusan atau siswa
                                    memutuskan untuk mengulang/melanjutkan kembali status aktifnya.</p>
                                <div class="bg-light p-4 rounded-4">
                                    <ul class="mb-0">
                                        <li class="mb-2">Tombol <strong>Reaktivasi</strong> (kuning) hanya tersedia
                                            untuk level <strong>Administrator</strong>.</li>
                                        <li class="mb-2">Klik tombol tersebut, periksa nama siswa yang muncul pada
                                            pop-up konfirmasi.</li>
                                        <li class="mb-2">Setelah dikonfirmasi, data akan dipindahkan kembali ke daftar
                                            <strong>Siswa Aktif</strong>.</li>
                                        <li>Status rombel akan kembali ke rombel terakhir yang tercatat.</li>
                                    </ul>
                                </div>
                            </div>

                            <!-- Statistik -->
                            <div class="tab-pane fade" id="sop-stats">
                                <h5 class="fw-bold mb-4 text-dark">Pemantauan Statistik</h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="p-3 border rounded-4">
                                            <h6 class="fw-bold mb-2"><i
                                                    class="bi bi-bar-chart-fill text-primary me-2"></i> Per Angkatan
                                            </h6>
                                            <p class="small text-muted mb-0">Tabel di sebelah kiri menunjukkan
                                                distribusi jumlah lulusan setiap tahunnya untuk memantau tren kelulusan.
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="p-3 border rounded-4">
                                            <h6 class="fw-bold mb-2"><i
                                                    class="bi bi-gender-ambiguous text-info me-2"></i> Rasio Gender</h6>
                                            <p class="small text-muted mb-0">Card di bagian atas memberikan ringkasan
                                                cepat rasio laki-laki dan perempuan di database alumni.</p>
                                        </div>
                                    </div>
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

<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/scroller/2.2.0/css/scroller.dataTables.min.css">
<script type="text/javascript" src="https://cdn.datatables.net/scroller/2.2.0/js/dataTables.scroller.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    $(document).ready(function () {
        const tracerStatusLabels = <?= json_encode(array_values($tracer_statuses), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
        const tracerStatusKeys = <?= json_encode(array_keys($tracer_statuses), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
        const tracerColors = <?= json_encode(array_values($tracer_colors), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
        const tracerCounts = <?= json_encode(array_values(array_map(
            static function ($key) use ($tracer) {
                return (int) ($tracer['counts'][$key] ?? 0);
            },
            array_keys($tracer_statuses)
        )), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
        const tracerYears = <?= json_encode($tracer['year_labels'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
        const tracerYearData = <?= json_encode($tracer['year_data'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
        const tracerStatusChart = document.getElementById('tracerStatusChart');

        if (tracerStatusChart) {
            new Chart(tracerStatusChart, {
                type: 'doughnut',
                data: {
                    labels: tracerStatusLabels,
                    datasets: [{
                        data: tracerCounts,
                        backgroundColor: tracerColors,
                        borderColor: '#ffffff',
                        borderWidth: 3
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    cutout: '62%',
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    const total = context.dataset.data.reduce(function (sum, value) { return sum + value; }, 0);
                                    const value = context.raw || 0;
                                    const percent = total ? Math.round((value / total) * 100) : 0;
                                    return context.label + ': ' + value.toLocaleString('id-ID') + ' alumni (' + percent + '%)';
                                }
                            }
                        }
                    }
                }
            });
        }

        const tracerYearChart = document.getElementById('tracerYearChart');
        if (tracerYearChart) {
            new Chart(tracerYearChart, {
                type: 'bar',
                data: {
                    labels: tracerYears,
                    datasets: tracerStatusKeys.map(function (key, index) {
                        return {
                            label: tracerStatusLabels[index],
                            data: tracerYears.map(function (year) {
                                return (tracerYearData[year] && tracerYearData[year][key]) || 0;
                            }),
                            backgroundColor: tracerColors[index],
                            borderRadius: 4
                        };
                    })
                },
                options: {
                    maintainAspectRatio: false,
                    scales: {
                        x: { stacked: true, title: { display: true, text: 'Tahun lulus' } },
                        y: { stacked: true, beginAtZero: true, ticks: { precision: 0 }, title: { display: true, text: 'Jumlah alumni' } }
                    },
                    plugins: {
                        legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8 } },
                        tooltip: { mode: 'index', intersect: false }
                    }
                }
            });
        }

        var table = $('#tabel-alumni').DataTable({
            responsive: true,
            serverSide: true,
            processing: true,
            deferRender: true,
            scrollY: 550,
            scroller: true,
            ajax: {
                url: '<?= base_url("alumni/get_alumni_data") ?>',
                type: 'POST',
                data: function(d) {
                    d.angkatan = $('#filter_angkatan').val();
                    d.status_alumni = $('#filter_status').val();
                }
            },
            columnDefs: [
                { targets: 0, className: 'text-center align-middle', orderable: false },
                { targets: 1, className: 'align-middle' },
                { targets: 2, className: 'align-middle' },
                { targets: 3, className: 'text-center align-middle', orderable: false },
                { targets: 4, className: 'text-center align-middle fw-bold text-dark' },
                { targets: 5, className: 'text-center align-middle' },
                { targets: 6, className: 'text-center align-middle', orderable: false },
                { targets: 7, className: 'text-center align-middle', orderable: false },
                { targets: 8, visible: false } // Hidden column for mobile view
            ],
            language: {
                "sEmptyTable":   "Tidak ada data yang tersedia pada tabel ini",
                "sProcessing":   "Sedang memproses...",
                "sLengthMenu":   "Tampilkan _MENU_ entri",
                "sZeroRecords":  "Tidak ditemukan data yang sesuai",
                "sInfo":         "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
                "sInfoEmpty":    "Menampilkan 0 sampai 0 dari 0 entri",
                "sInfoFiltered": "(disaring dari _MAX_ entri keseluruhan)",
                "sInfoPostFix":  "",
                "sSearch":       "Cari:",
                "sUrl":          "",
                "oPaginate": {
                    "sFirst":    "Pertama",
                    "sPrevious": "Sebelumnya",
                    "sNext":     "Selanjutnya",
                    "sLast":     "Terakhir"
                }
            },
            drawCallback: function(settings) {
                var api = this.api();
                var rows = api.rows({page: 'current'}).data();
                var mobileHtml = '';
                
                if (rows.length === 0) {
                    mobileHtml = '<div class="text-center py-5"><i class="bi bi-mortarboard fs-1 d-block mb-3 opacity-25"></i>Belum ada data alumni.</div>';
                } else {
                    for (var i = 0; i < rows.length; i++) {
                        mobileHtml += rows[i][8];
                    }
                }
                $('#card-list-mobile-alumni').html(mobileHtml);
            }
        });

        $('#filter_angkatan, #filter_status').change(function() {
            table.ajax.reload();
        });
        
        $('#btnResetFilter').click(function() {
            $('#filter_angkatan').val('');
            $('#filter_status').val('');
            table.search('').draw();
        });

        // Event delegation for dynamically loaded buttons
        $(document).on('click', '.btn-aktifkan', function () {
            const nim = $(this).data('nim');
            const nama = $(this).data('nama');

            Swal.fire({
                title: 'Aktifkan Siswa?',
                text: `Apakah Anda yakin ingin mengaktifkan kembali ${nama} sebagai siswa aktif?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#eab308',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Aktifkan',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '<?= site_url("siswa/reaktivasi") ?>',
                        type: 'POST',
                        data: { nis: nim },
                        dataType: 'json',
                        success: function(response) {
                            if(response.status) {
                                Swal.fire('Berhasil!', response.pesan, 'success').then(() => {
                                    table.ajax.reload(null, false);
                                });
                            } else {
                                Swal.fire('Gagal!', response.pesan, 'error');
                            }
                        },
                        error: function() {
                            Swal.fire('Error!', 'Terjadi kesalahan sistem', 'error');
                        }
                    });
                }
            });
        });

        $(document).on('click', '.btn-view-alumni', function () {
            const nim = $(this).data('nim');
            $('#modal-body-detail').html('<div class="text-center p-5"><div class="spinner-border text-info mb-3" role="status" style="width: 3rem; height: 3rem;"></div></div>');
            
            const modal = new bootstrap.Modal(document.getElementById('modalDetailAlumni'));
            modal.show();

            $.ajax({
                url: '<?= site_url("alumni/get_detail") ?>',
                type: 'POST',
                data: { nim: nim },
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        const s = response.data;
                        
                        let img_html = '';
                        if (s.foto) {
                            const url_foto = 'https://siaga.sman4-tsm.sch.id/assets/foto_siswa/' + encodeURIComponent(s.foto);
                            img_html = `<img src="${url_foto}" class="rounded-circle shadow-sm border border-4 border-white mb-3" style="width: 120px; height: 120px; object-fit: cover;" onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name=${encodeURIComponent(s.nama)}&background=002366&color=fff&size=128';">`;
                        } else {
                            const nama_parts = s.nama.trim().split(' ');
                            let inisial = nama_parts[0].charAt(0).toUpperCase();
                            if (nama_parts.length > 1) {
                                inisial += nama_parts[1].charAt(0).toUpperCase();
                            }
                            const colors = ['bg-primary', 'bg-success', 'bg-danger', 'bg-warning', 'bg-info', 'bg-secondary'];
                            const color = colors[s.nama.length % colors.length];
                            const text_class = (color === 'bg-warning' || color === 'bg-info') ? 'text-dark' : 'text-white';
                            img_html = `<div class="rounded-circle shadow-sm border border-4 border-white mb-3 mx-auto ${color} ${text_class} d-flex align-items-center justify-content-center fw-bold" style="width: 120px; height: 120px; font-size: 48px;">${inisial}</div>`;
                        }
                        
                        let status_badge = 'bg-secondary';
                        let status_text = 'Mencari Kerja';
                        if(s.status_alumni == 'kuliah') { status_badge = 'bg-primary'; status_text = 'Kuliah'; }
                        else if(s.status_alumni == 'kerja') { status_badge = 'bg-success'; status_text = 'Bekerja'; }
                        else if(s.status_alumni == 'wirausaha') { status_badge = 'bg-warning text-dark'; status_text = 'Wirausaha'; }

                        const html = `
                            <div class="bg-light p-4 text-center border-bottom">
                                ${img_html}
                                <h5 class="fw-bold mb-1">${s.nama}</h5>
                                <span class="badge bg-dark bg-opacity-10 text-dark rounded-pill px-3 py-2 mb-2">NIS: ${s.nim}</span>
                            </div>
                            <div class="p-4">
                                <div class="row g-4">
                                    <div class="col-6">
                                        <div class="p-3 bg-light rounded-4 h-100">
                                            <small class="text-muted d-block mb-1">Status Karir</small>
                                            <span class="badge ${status_badge} rounded-pill">${status_text}</span>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="p-3 bg-light rounded-4 h-100">
                                            <small class="text-muted d-block mb-1">Instansi / Kampus</small>
                                            <span class="fw-bold text-dark">${s.detail_alumni || '-'}</span>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="p-3 bg-light rounded-4">
                                            <small class="text-muted d-block mb-1">History Akademik</small>
                                            <div class="d-flex justify-content-between border-bottom pb-2 mb-2">
                                                <span>Rombel Terakhir</span>
                                                <span class="fw-bold">${s.rombel_nama || '-'}</span>
                                            </div>
                                            <div class="d-flex justify-content-between border-bottom pb-2 mb-2">
                                                <span>Tahun Kelulusan</span>
                                                <span class="fw-bold">${s.tahun_lulus || '-'}</span>
                                            </div>
                                            <div class="d-flex justify-content-between">
                                                <span>Jenis Kelamin</span>
                                                <span class="fw-bold">${s.jenis_kelamin == 'l' ? 'Laki-laki' : 'Perempuan'}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                        $('#modal-body-detail').html(html);
                    } else {
                        $('#modal-body-detail').html('<div class="p-5 text-center text-danger"><i class="bi bi-exclamation-triangle fs-1 d-block mb-3"></i>Data tidak ditemukan</div>');
                    }
                },
                error: function () {
                    $('#modal-body-detail').html('<div class="p-5 text-center text-danger"><i class="bi bi-x-circle fs-1 d-block mb-3"></i>Terjadi kesalahan sistem</div>');
                }
            });
        });

        $(document).on('click', '.btn-edit-alumni', function () {
            const nim = $(this).data('nim');
            const nama = $(this).data('nama');
            const status = $(this).data('status');
            const detail = $(this).data('detail');

            $('#edit_nim').val(nim);
            $('#edit_nama_display').text(nama);
            $('#edit_status').val(status);
            $('#edit_detail').val(detail);

            const modal = new bootstrap.Modal(document.getElementById('modalEditAlumni'));
            modal.show();
        });

        // Function untuk fetch universitas
        async function fetchUniversitas() {
            const datalist = document.getElementById('list_universitas');
            const loading = document.getElementById('loading_univ');
            
            // Jika sudah ada data, jangan fetch lagi
            if (datalist.options.length > 0) return;

            let univList = [];
            loading.classList.remove('d-none');

            // Ambil dari dataset master lokal internal
            try {
                const resLocal = await fetch('<?= base_url("web/get_universitas") ?>');
                const dataLocal = await resLocal.json();
                if (dataLocal && dataLocal.data) {
                    univList = dataLocal.data;
                }
            } catch (e) {
                try {
                    const resJson = await fetch('<?= base_url("assets/data/universitas.json") ?>');
                    const dataJson = await resJson.json();
                    if (dataJson && dataJson.data) univList = dataJson.data;
                } catch(err) {}
            } finally {
                loading.classList.add('d-none');
            }

            const uniqueUniv = Array.from(new Set(univList)).sort((a, b) => a.localeCompare(b));
            uniqueUniv.forEach(name => {
                const option = document.createElement('option');
                option.value = name;
                datalist.appendChild(option);
            });
        }

        // Listener untuk perubahan status di modal Admin
        $('#edit_status').change(function() {
            if ($(this).val() === 'kuliah') {
                fetchUniversitas();
            }
        });

        $('#formEditAlumni').submit(function(e) {
            e.preventDefault();
            const formData = $(this).serialize();

            Swal.fire({
                title: 'Simpan Perubahan?',
                text: "Data karir alumni akan diperbarui",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#0f172a',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Simpan',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '<?= site_url("alumni/update_admin") ?>',
                        type: 'POST',
                        data: formData,
                        dataType: 'json',
                        success: function(response) {
                            if(response.success) {
                                Swal.fire('Berhasil!', response.message, 'success').then(() => {
                                    $('#modalEditAlumni').modal('hide');
                                    table.ajax.reload(null, false);
                                });
                            } else {
                                Swal.fire('Gagal!', response.message, 'error');
                            }
                        },
                        error: function() {
                            Swal.fire('Error!', 'Terjadi kesalahan sistem', 'error');
                        }
                    });
                }
            });
        });

        $('#formTambahAlumni').submit(function(e) {
            e.preventDefault();
            const formData = $(this).serialize();

            $.ajax({
                url: '<?= site_url("alumni/simpan_baru") ?>',
                type: 'POST',
                data: formData,
                dataType: 'json',
                success: function(response) {
                    if(response.success) {
                        Swal.fire('Berhasil!', response.message, 'success').then(() => {
                            $('#modalTambahAlumni').modal('hide');
                            $('#formTambahAlumni')[0].reset();
                            table.ajax.reload();
                        });
                    } else {
                        Swal.fire('Gagal!', response.message, 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error!', 'Terjadi kesalahan sistem', 'error');
                }
            });
        });
    });
</script>