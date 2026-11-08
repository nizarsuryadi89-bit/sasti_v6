<div class="content-wrapper p-3 p-md-4">
    <!-- Breadcrumb & Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="<?= base_url('home') ?>" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Manajemen Website</li>
                </ol>
            </nav>
            <h3 class="fw-bold text-dark mb-0"><i class="bi bi-globe2 text-primary me-2"></i> Pusat Manajemen Website Utama SMAN 4</h3>
            <p class="text-muted small mb-0">Kelola informasi publik, berita, sambutan, slider, dan agenda sekolah secara real-time.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= base_url('web') ?>" target="_blank" class="btn btn-primary fw-bold rounded-pill px-4 shadow-sm">
                <i class="bi bi-box-arrow-up-right me-1"></i> Buka Website Utama
            </a>
        </div>
    </div>

    <!-- Alert Success / Error -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm border-0 d-flex align-items-center mb-4" role="alert">
            <i class="bi bi-check-circle-fill fs-5 me-2"></i>
            <div><?= $this->session->flashdata('success') ?></div>
            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Stat Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-4 col-sm-6">
            <div class="card border-0 rounded-4 shadow-sm p-3 border-start border-4 border-primary h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-bold text-uppercase">Banner Slider</div>
                        <h3 class="fw-bold mb-0 text-dark"><?= $total_banner ?></h3>
                    </div>
                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary p-3">
                        <i class="bi bi-images fs-4"></i>
                    </div>
                </div>
                <a href="<?= base_url('kelola_web/banner') ?>" class="small text-primary fw-bold text-decoration-none mt-2 d-inline-block">Kelola Slider <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="card border-0 rounded-4 shadow-sm p-3 border-start border-4 border-success h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-bold text-uppercase">Warta & Berita</div>
                        <h3 class="fw-bold mb-0 text-dark"><?= $total_berita ?></h3>
                    </div>
                    <div class="rounded-circle bg-success bg-opacity-10 text-success p-3">
                        <i class="bi bi-newspaper fs-4"></i>
                    </div>
                </div>
                <a href="<?= base_url('kelola_web/berita') ?>" class="small text-success fw-bold text-decoration-none mt-2 d-inline-block">Kelola Berita <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="card border-0 rounded-4 shadow-sm p-3 border-start border-4 border-warning h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-bold text-uppercase">Agenda Terjadwal</div>
                        <h3 class="fw-bold mb-0 text-dark"><?= $total_agenda ?></h3>
                    </div>
                    <div class="rounded-circle bg-warning bg-opacity-10 text-warning p-3">
                        <i class="bi bi-calendar-check fs-4"></i>
                    </div>
                </div>
                <a href="<?= base_url('kelola_web/agenda') ?>" class="small text-warning fw-bold text-decoration-none mt-2 d-inline-block">Kelola Agenda <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="card border-0 rounded-4 shadow-sm p-3 border-start border-4 border-info h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-bold text-uppercase">Fasilitas Kampus</div>
                        <h3 class="fw-bold mb-0 text-dark"><?= $total_fasilitas ?></h3>
                    </div>
                    <div class="rounded-circle bg-info bg-opacity-10 text-info p-3">
                        <i class="bi bi-buildings fs-4"></i>
                    </div>
                </div>
                <a href="<?= base_url('kelola_web/fasilitas') ?>" class="small text-info fw-bold text-decoration-none mt-2 d-inline-block">Kelola Sarana <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="card border-0 rounded-4 shadow-sm p-3 border-start border-4 border-danger h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-bold text-uppercase">Prestasi Siswa</div>
                        <h3 class="fw-bold mb-0 text-dark"><?= $total_prestasi ?></h3>
                    </div>
                    <div class="rounded-circle bg-danger bg-opacity-10 text-danger p-3">
                        <i class="bi bi-trophy fs-4"></i>
                    </div>
                </div>
                <a href="<?= base_url('kelola_web/prestasi') ?>" class="small text-danger fw-bold text-decoration-none mt-2 d-inline-block">Kelola Prestasi <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="card border-0 rounded-4 shadow-sm p-3 border-start border-4 border-dark h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-bold text-uppercase">Video Dokumentasi</div>
                        <h3 class="fw-bold mb-0 text-dark"><?= $total_video ?></h3>
                    </div>
                    <div class="rounded-circle bg-dark bg-opacity-10 text-dark p-3">
                        <i class="bi bi-youtube fs-4"></i>
                    </div>
                </div>
                <a href="<?= base_url('kelola_web/video') ?>" class="small text-dark fw-bold text-decoration-none mt-2 d-inline-block">Kelola Video <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="card border-0 rounded-4 shadow-sm p-3 border-start border-4 border-primary h-100 position-relative overflow-hidden">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-bold text-uppercase">Komentar Warta</div>
                        <div class="d-flex align-items-baseline gap-2">
                            <h3 class="fw-bold mb-0 text-dark"><?= $total_komentar ?></h3>
                            <?php if (!empty($total_komentar_pending) && $total_komentar_pending > 0): ?>
                                <span class="badge bg-warning text-dark rounded-pill fw-bold" style="font-size: 0.72rem;">
                                    <i class="bi bi-bell-fill me-1"></i><?= $total_komentar_pending ?> Pending
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary p-3">
                        <i class="bi bi-chat-left-quote fs-4"></i>
                    </div>
                </div>
                <a href="<?= base_url('kelola_web/komentar') ?>" class="small text-primary fw-bold text-decoration-none mt-2 d-inline-block">Moderasi Komentar <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>

    <!-- Quick Navigation Panels -->
    <div class="row g-4">
        <!-- Shortcut Menu Cards -->
        <div class="col-lg-6">
            <div class="card border-0 rounded-4 shadow-sm p-4 h-100">
                <h5 class="fw-bold text-dark mb-3"><i class="bi bi-sliders text-primary me-2"></i> Pengaturan Cepat Website</h5>
                <div class="list-group list-group-flush">
                    <a href="<?= base_url('kelola_web/profil') ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3 border-bottom">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle bg-primary bg-opacity-10 text-primary p-2"><i class="bi bi-person-badge fs-5"></i></div>
                            <div>
                                <h6 class="fw-bold mb-0">Profil & Sambutan Kepala Sekolah</h6>
                                <small class="text-muted">Foto kepsek, sambutan, visi misi, sejarah, lambang & sosmed</small>
                            </div>
                        </div>
                        <i class="bi bi-chevron-right text-muted"></i>
                    </a>
                    <a href="<?= base_url('kelola_web/banner') ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3 border-bottom">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle bg-warning bg-opacity-10 text-warning p-2"><i class="bi bi-images fs-5"></i></div>
                            <div>
                                <h6 class="fw-bold mb-0">Slider & Banner Hero Utama</h6>
                                <small class="text-muted">Atur gambar slide beranda, judul, dan tautan tombol</small>
                            </div>
                        </div>
                        <i class="bi bi-chevron-right text-muted"></i>
                    </a>
                    <a href="<?= base_url('kelola_web/berita') ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3 border-bottom">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle bg-success bg-opacity-10 text-success p-2"><i class="bi bi-pencil-square fs-5"></i></div>
                            <div>
                                <h6 class="fw-bold mb-0">Publikasi Berita & Warta</h6>
                                <small class="text-muted">Tulis berita baru, liputan kegiatan, dan dokumentasi artikel</small>
                            </div>
                        </div>
                        <i class="bi bi-chevron-right text-muted"></i>
                    </a>
                    <a href="<?= base_url('kelola_web/agenda') ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3 border-bottom">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle bg-info bg-opacity-10 text-info p-2"><i class="bi bi-calendar-event fs-5"></i></div>
                            <div>
                                <h6 class="fw-bold mb-0">Agenda Kalender Sekolah</h6>
                                <small class="text-muted">Jadwalkan upacara, ujian, rapat dinas, dan peringatan hari besar</small>
                            </div>
                        </div>
                        <i class="bi bi-chevron-right text-muted"></i>
                    </a>
                    <a href="<?= base_url('kelola_web/komentar') ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle bg-primary bg-opacity-10 text-primary p-2 position-relative">
                                <i class="bi bi-chat-left-dots fs-5"></i>
                                <?php if (!empty($total_komentar_pending) && $total_komentar_pending > 0): ?>
                                    <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
                                <?php endif; ?>
                            </div>
                            <div>
                                <div class="d-flex align-items-center gap-2">
                                    <h6 class="fw-bold mb-0">Moderasi Komentar Berita</h6>
                                    <?php if (!empty($total_komentar_pending) && $total_komentar_pending > 0): ?>
                                        <span class="badge bg-warning text-dark rounded-pill fw-bold" style="font-size: 0.7rem;"><?= $total_komentar_pending ?> Pending</span>
                                    <?php endif; ?>
                                </div>
                                <small class="text-muted">Tinjau, setujui (approve), tolak opini publik pada artikel berita</small>
                            </div>
                        </div>
                        <i class="bi bi-chevron-right text-muted"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Latest Articles in Admin -->
        <div class="col-lg-6">
            <div class="card border-0 rounded-4 shadow-sm p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold text-dark mb-0"><i class="bi bi-newspaper text-success me-2"></i> Warta Berita Terakhir</h5>
                    <a href="<?= base_url('kelola_web/tambah_berita') ?>" class="btn btn-sm btn-success rounded-pill fw-bold px-3">
                        <i class="bi bi-plus-lg me-1"></i> Tulis Berita
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr class="small text-muted">
                                <th>Judul Berita</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($berita_terbaru as $br): ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold small text-dark" style="max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                            <?= htmlspecialchars($br->judul) ?>
                                        </div>
                                        <small class="text-muted"><?= htmlspecialchars($br->kategori) ?></small>
                                    </td>
                                    <td class="small text-muted"><?= date('d/m/Y', strtotime($br->tanggal)) ?></td>
                                    <td>
                                        <span class="badge <?= ($br->status == 'publish') ? 'bg-success' : 'bg-secondary' ?> rounded-pill" style="font-size: 0.65rem;">
                                            <?= ucfirst($br->status) ?>
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a href="<?= base_url('kelola_web/edit_berita/' . $br->id) ?>" class="btn btn-sm btn-outline-primary p-1 px-2" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
