<div class="container-fluid px-3 px-md-4 py-4">
    <?php $this->load->view('kurikulum/header_context'); ?>

    <!-- Alert Flashdata -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> <?= $this->session->flashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= $this->session->flashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- 5 QUICK ACTION CARDS -->
    <div class="row g-3 mb-4">
        <!-- 1. Jadwal Saya -->
        <div class="col-6 col-md-4 col-xl">
            <a href="<?= base_url('kurikulum/jadwal_guru') ?>" class="card border-0 shadow-sm rounded-4 text-decoration-none h-100 hover-elevate transition-all" style="background: #ffffff; border-left: 4px solid #3b82f6 !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-muted small fw-bold text-uppercase">Jadwal Saya</span>
                        <div class="rounded-3 bg-primary-subtle text-primary p-2 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                            <i class="bi bi-calendar-event fs-5"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold text-dark mb-0 outfit"><?= (int) ($stats['jadwal_hari_ini'] ?? 0) ?></h3>
                    <small class="text-muted">Jadwal hari <?= $today_hari ?></small>
                </div>
            </a>
        </div>

        <!-- 2. Jurnal KBM -->
        <div class="col-6 col-md-4 col-xl">
            <a href="<?= base_url('kurikulum/jurnal') ?>" class="card border-0 shadow-sm rounded-4 text-decoration-none h-100 hover-elevate transition-all" style="background: #ffffff; border-left: 4px solid #10b981 !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-muted small fw-bold text-uppercase">Jurnal KBM</span>
                        <div class="rounded-3 bg-success-subtle text-success p-2 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                            <i class="bi bi-journal-check fs-5"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold text-dark mb-0 outfit"><?= (int) ($stats['jurnal_terisi_today'] ?? 0) ?></h3>
                    <small class="text-muted">Terisi hari ini</small>
                </div>
            </a>
        </div>

        <!-- 3. Monitoring Jurnal -->
        <div class="col-6 col-md-4 col-xl">
            <a href="<?= $is_kurikulum ? base_url('kurikulum/monitoring_jurnal') : base_url('kurikulum/jurnal') ?>" class="card border-0 shadow-sm rounded-4 text-decoration-none h-100 hover-elevate transition-all" style="background: #ffffff; border-left: 4px solid #f59e0b !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-muted small fw-bold text-uppercase">Monitoring</span>
                        <div class="rounded-3 bg-warning-subtle text-warning p-2 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                            <i class="bi bi-graph-up-arrow fs-5"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold text-dark mb-0 outfit"><?= (int) ($stats['jurnal_bulan_ini'] ?? 0) ?></h3>
                    <small class="text-muted">Total jurnal bulan ini</small>
                </div>
            </a>
        </div>

        <!-- 4. Dokumen Kurikulum -->
        <div class="col-6 col-md-6 col-xl">
            <a href="<?= base_url('kurikulum/dokumen') ?>" class="card border-0 shadow-sm rounded-4 text-decoration-none h-100 hover-elevate transition-all" style="background: #ffffff; border-left: 4px solid #8b5cf6 !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-muted small fw-bold text-uppercase">Dokumen</span>
                        <div class="rounded-3 bg-purple-subtle text-purple p-2 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background: rgba(139, 92, 246, 0.15); color: #7c3aed;">
                            <i class="bi bi-file-earmark-text fs-5"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold text-dark mb-0 outfit"><?= (int) ($stats['total_dokumen'] ?? 0) ?></h3>
                    <small class="text-muted">File & pedoman resmi</small>
                </div>
            </a>
        </div>

        <!-- 5. Pengumuman -->
        <div class="col-12 col-md-6 col-xl">
            <a href="<?= base_url('kurikulum/pengumuman') ?>" class="card border-0 shadow-sm rounded-4 text-decoration-none h-100 hover-elevate transition-all" style="background: #ffffff; border-left: 4px solid #ef4444 !important;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-muted small fw-bold text-uppercase">Pengumuman</span>
                        <div class="rounded-3 bg-danger-subtle text-danger p-2 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                            <i class="bi bi-bell fs-5"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold text-dark mb-0 outfit"><?= (int) ($stats['total_pengumuman'] ?? 0) ?></h3>
                    <small class="text-muted">Informasi akademik aktif</small>
                </div>
            </a>
        </div>
    </div>

    <!-- MAIN DASHBOARD CONTENT -->
    <div class="row g-4">
        <!-- Kolom Kiri: Jadwal Mengajar Hari Ini -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
                <div class="card-header bg-transparent border-0 p-4 pb-2 d-flex align-items-center justify-content-between">
                    <div>
                        <h5 class="fw-bold text-dark mb-1 outfit">
                            <i class="bi bi-calendar-day text-primary me-2"></i> Jadwal Mengajar Hari Ini (<?= $today_hari ?>)
                        </h5>
                        <p class="text-muted small mb-0">Daftar kelas dan mata pelajaran yang terjadwal. Klik <b>Isi Jurnal</b> setelah menyelesaikan KBM.</p>
                    </div>
                    <a href="<?= base_url('kurikulum/jadwal_guru') ?>" class="btn btn-sm btn-light border rounded-pill px-3 fw-semibold">
                        Semua Jadwal <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="card-body p-4 pt-2">
                    <?php if (empty($jadwal_hari_ini)): ?>
                        <div class="text-center py-5">
                            <div class="rounded-circle bg-light d-inline-flex p-3 mb-3 text-muted">
                                <i class="bi bi-calendar-x fs-1"></i>
                            </div>
                            <h6 class="fw-bold text-dark">Tidak Ada Jadwal Mengajar Hari Ini</h6>
                            <p class="text-muted small mb-0">Selamat menikmati waktu luang atau gunakan untuk mempersiapkan perangkat ajar.</p>
                        </div>
                    <?php else: ?>
                        <div class="list-group list-group-flush gap-3">
                            <?php foreach ($jadwal_hari_ini as $j): ?>
                                <div class="card border rounded-4 p-3 hover-shadow transition-all" style="border-color: #e2e8f0 !important;">
                                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                                        <div class="d-flex align-items-start gap-3">
                                            <div class="rounded-4 bg-primary text-white d-flex flex-column align-items-center justify-content-center p-2 flex-shrink-0" style="min-width: 90px; background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);">
                                                <small class="text-white-50" style="font-size: 0.7rem; font-weight: 600;">PUKUL</small>
                                                <span class="fw-bold" style="font-size: 0.95rem;"><?= htmlspecialchars($j->jam_mulai ?: '07.00') ?></span>
                                                <span style="font-size: 0.75rem;">s.d.</span>
                                                <span class="fw-bold" style="font-size: 0.95rem;"><?= htmlspecialchars($j->jam_selesai ?: '08.30') ?></span>
                                            </div>
                                            <div>
                                                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                                    <span class="badge bg-primary text-white rounded-pill px-2.5 py-1 fw-bold">
                                                        <?= htmlspecialchars($j->rombel_nama) ?>
                                                    </span>
                                                    <span class="badge bg-light text-secondary border rounded-pill px-2.5 py-1">
                                                        <i class="bi bi-door-open me-1"></i> <?= htmlspecialchars($j->ruangan_display) ?>
                                                    </span>
                                                    <?php if ($j->has_jurnal): ?>
                                                        <span class="badge bg-success-subtle text-success rounded-pill px-2.5 py-1 fw-bold">
                                                            <i class="bi bi-check2-circle me-1"></i> Jurnal Terisi
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-2.5 py-1 fw-bold">
                                                            <i class="bi bi-hourglass-split me-1"></i> Belum Isi Jurnal
                                                        </span>
                                                    <?php endif; ?>
                                                </div>
                                                <h5 class="fw-bold text-dark mb-1 outfit"><?= htmlspecialchars($j->nama_mapel) ?></h5>
                                                <div class="text-muted small">
                                                    <i class="bi bi-person me-1"></i> <?= htmlspecialchars($j->nama_guru) ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                            <a href="<?= base_url('kurikulum/isi_jurnal/' . $j->id) ?>" class="btn <?= $j->has_jurnal ? 'btn-outline-success' : 'btn-primary' ?> rounded-pill px-4 fw-semibold shadow-sm btn-sm">
                                                <i class="bi <?= $j->has_jurnal ? 'bi-pencil-square' : 'bi-plus-circle-fill' ?> me-1"></i>
                                                <?= $j->has_jurnal ? 'Edit Jurnal' : 'Isi Jurnal' ?>
                                            </a>
                                            <a href="<?= base_url('akademik/proses_absen/' . $j->id) ?>" class="btn btn-light border rounded-pill px-3 fw-semibold btn-sm text-secondary" title="Buka Presensi Siswa">
                                                <i class="bi bi-people-fill"></i> Presensi
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Monitoring Live Card jika tim Kurikulum / Pimpinan -->
            <?php if (!empty($is_kurikulum) && !empty($monitoring_live)): ?>
                <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
                    <div class="card-header bg-transparent border-0 p-4 pb-2 d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="fw-bold text-dark mb-1 outfit">
                                <i class="bi bi-broadcast text-danger me-2"></i> Monitoring KBM & Jurnal Real-time
                            </h5>
                            <p class="text-muted small mb-0">Status kepatuhan pengisian Jurnal KBM oleh seluruh guru hari ini</p>
                        </div>
                        <a href="<?= base_url('kurikulum/monitoring_jurnal') ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold">
                            Lihat Rekap Lengkap <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                    <div class="card-body p-4 pt-2">
                        <div class="row align-items-center g-3 mb-3">
                            <div class="col-md-4">
                                <div class="p-3 rounded-4 bg-light text-center">
                                    <div class="h2 fw-bold text-primary mb-0 outfit"><?= $monitoring_live['summary']['persen'] ?>%</div>
                                    <small class="text-muted fw-bold">Persentase Terisi</small>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="d-flex justify-content-between small text-muted mb-1">
                                    <span>Kemajuan Pengisian Jurnal</span>
                                    <span><b><?= $monitoring_live['summary']['total_terisi'] ?></b> dari <?= $monitoring_live['summary']['total_jadwal'] ?> Jadwal</span>
                                </div>
                                <div class="progress rounded-pill" style="height: 12px;">
                                    <div class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" style="width: <?= $monitoring_live['summary']['persen'] ?>%;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Kolom Kanan: Pengumuman & Dokumen Terkini -->
        <div class="col-lg-4">
            <!-- Pengumuman Kurikulum -->
            <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
                <div class="card-header bg-transparent border-0 p-3 px-4 pb-0 d-flex align-items-center justify-content-between">
                    <h6 class="fw-bold text-dark mb-0 outfit">
                        <i class="bi bi-megaphone-fill text-danger me-2"></i> Pengumuman Kurikulum
                    </h6>
                    <a href="<?= base_url('kurikulum/pengumuman') ?>" class="small text-decoration-none fw-semibold">Lihat Semua</a>
                </div>
                <div class="card-body p-3 px-4">
                    <?php if (empty($pengumuman_list)): ?>
                        <p class="text-muted small text-center my-3">Belum ada pengumuman kurikulum aktif saat ini.</p>
                    <?php else: ?>
                        <div class="d-flex flex-column gap-3">
                            <?php foreach ($pengumuman_list as $p): ?>
                                <div class="border-bottom pb-2">
                                    <h6 class="fw-bold text-dark mb-1 small"><?= htmlspecialchars($p['judul']) ?></h6>
                                    <p class="text-muted mb-1" style="font-size: 0.8rem; line-height: 1.4;">
                                        <?= htmlspecialchars(substr(strip_tags($p['isi']), 0, 100)) ?>...
                                    </p>
                                    <small class="text-secondary opacity-75" style="font-size: 0.72rem;">
                                        <i class="bi bi-clock me-1"></i> <?= date('d M Y', strtotime($p['created_at'])) ?>
                                    </small>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Pusat Dokumen Kurikulum Terkini -->
            <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
                <div class="card-header bg-transparent border-0 p-3 px-4 pb-0 d-flex align-items-center justify-content-between">
                    <h6 class="fw-bold text-dark mb-0 outfit">
                        <i class="bi bi-folder-fill text-warning me-2"></i> Dokumen Kurikulum Terkini
                    </h6>
                    <a href="<?= base_url('kurikulum/dokumen') ?>" class="small text-decoration-none fw-semibold">Buka Folder</a>
                </div>
                <div class="card-body p-3 px-4">
                    <?php if (empty($dokumen_terbaru)): ?>
                        <p class="text-muted small text-center my-3">Belum ada dokumen kurikulum diunggah.</p>
                    <?php else: ?>
                        <div class="d-flex flex-column gap-2">
                            <?php foreach ($dokumen_terbaru as $dok): ?>
                                <div class="d-flex align-items-center justify-content-between p-2 rounded-3 bg-light">
                                    <div class="d-flex align-items-center gap-2 overflow-hidden">
                                        <i class="bi bi-file-earmark-pdf-fill text-danger fs-5 flex-shrink-0"></i>
                                        <div class="overflow-hidden">
                                            <div class="fw-semibold text-dark text-truncate" style="font-size: 0.82rem;" title="<?= htmlspecialchars($dok->judul) ?>">
                                                <?= htmlspecialchars($dok->judul) ?>
                                            </div>
                                            <small class="text-muted" style="font-size: 0.72rem;">
                                                <span class="badge bg-white text-secondary border me-1"><?= htmlspecialchars($dok->kategori) ?></span>
                                                <?= round($dok->file_size / 1024, 1) ?> KB
                                            </small>
                                        </div>
                                    </div>
                                    <a href="<?= base_url($dok->file_path) ?>" target="_blank" class="btn btn-sm btn-white border rounded-pill flex-shrink-0 ms-2" download>
                                        <i class="bi bi-download text-primary"></i>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- RANGKING PARALEL PER ANGKATAN (KELAS X, XI, XII) -->
    <div class="card border-0 shadow-sm rounded-4 bg-white mt-4">
        <div class="card-header bg-white border-bottom py-3 px-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
            <div>
                <h6 class="fw-bold text-dark mb-0 outfit">
                    <i class="bi bi-trophy-fill text-warning me-2"></i> Rangking Paralel per Angkatan (Kelas X, XI, XII)
                </h6>
                <small class="text-muted">Peringkat akademik kumulatif siswa aktif per tingkat angkatan (dapat dilihat oleh seluruh guru).</small>
            </div>
            <ul class="nav nav-pills gap-1" id="paralelTabs" role="tablist">
                <?php foreach (['X' => 'Kelas X', 'XI' => 'Kelas XI', 'XII' => 'Kelas XII'] as $tk_key => $tk_label):
                    $tk_total = $paralel_angkatan[$tk_key]['total'] ?? 0;
                ?>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link btn-sm rounded-pill px-3 py-1 fw-semibold <?= $tk_key === 'X' ? 'active' : '' ?>"
                                id="tab-paralel-<?= $tk_key ?>" data-bs-toggle="pill" data-bs-target="#pane-paralel-<?= $tk_key ?>" type="button" role="tab">
                            <?= $tk_label ?> <span class="badge bg-white bg-opacity-25 text-reset ms-1"><?= (int) $tk_total ?></span>
                        </button>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="card-body p-0">
            <div class="tab-content">
                <?php foreach (['X', 'XI', 'XII'] as $tk_key):
                    $top_list = $paralel_angkatan[$tk_key]['top'] ?? [];
                    $tk_total = $paralel_angkatan[$tk_key]['total'] ?? 0;
                ?>
                    <div class="tab-pane fade <?= $tk_key === 'X' ? 'show active' : '' ?>" id="pane-paralel-<?= $tk_key ?>" role="tabpanel">
                        <?php if (empty($top_list)): ?>
                            <div class="text-center py-4 text-muted small">
                                Belum ada data nilai rapor untuk siswa aktif Kelas <?= $tk_key ?>.
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-4 text-center" width="75">Peringkat</th>
                                            <th>Nama Siswa</th>
                                            <th width="120">NIS</th>
                                            <th width="110">Kelas</th>
                                            <th class="text-center" width="120">Semester Terisi</th>
                                            <th class="pe-4 text-center" width="130">Rata-rata</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($top_list as $p): ?>
                                            <tr>
                                                <td class="ps-4 text-center">
                                                    <?php if ($p->rank <= 3): ?>
                                                        <span class="badge bg-warning text-dark rounded-pill px-3 fw-bold">#<?= (int) $p->rank ?></span>
                                                    <?php else: ?>
                                                        <span class="badge bg-light text-dark border rounded-pill px-3">#<?= (int) $p->rank ?></span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="fw-bold text-dark"><?= htmlspecialchars($p->nama) ?></td>
                                                <td class="small text-muted font-monospace"><?= htmlspecialchars($p->nim) ?></td>
                                                <td><span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2"><?= htmlspecialchars($p->rombel_nama) ?></span></td>
                                                <td class="text-center small text-muted"><?= (int) $p->jml_semester ?> smt</td>
                                                <td class="pe-4 text-center">
                                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-3 fw-bold">
                                                        <?= number_format((float) $p->rata_rata, 2) ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="px-4 py-2 bg-light border-top small text-muted">
                                Menampilkan <?= count($top_list) ?> peringkat teratas dari total <strong><?= (int) $tk_total ?></strong> siswa aktif Kelas <?= $tk_key ?> yang memiliki nilai.
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
