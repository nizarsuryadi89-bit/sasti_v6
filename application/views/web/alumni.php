<!-- SUB-HERO HEADER -->
<div class="web-hero-sub py-5" style="background: linear-gradient(135deg, #001744 0%, #002b80 100%); position: relative; overflow: hidden;">
    <div class="position-absolute top-0 end-0 p-5 opacity-10 d-none d-lg-block">
        <i class="bi bi-mortarboard-fill text-white" style="font-size: 16rem; line-height: 1;"></i>
    </div>
    <div class="container-xl position-relative">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="<?= base_url('web') ?>" class="text-white-50 text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item text-white active" aria-current="page">E-Alumni & Tracer Study</li>
            </ol>
        </nav>
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-3" style="background: rgba(245, 158, 11, 0.15); border: 1px solid rgba(245, 158, 11, 0.3);">
                    <i class="bi bi-patch-check-fill text-warning"></i>
                    <span class="text-warning fw-bold small text-uppercase" style="letter-spacing: 0.5px;">Portal Resmi Alumni PATAS</span>
                </div>
                <h1 class="text-white fw-bold display-6 mb-2">Database E-Alumni 🎓</h1>
                <p class="text-light opacity-90 mb-0" style="font-size: 1.05rem; max-width: 620px;">
                    Rekam jejak para lulusan terbaik SMA Negeri 4 Tasikmalaya. Terhubung, berbagi inspirasi karir, dan berkontribusi untuk almamater tercinta.
                </p>
            </div>
            <div class="col-lg-5 text-lg-end">
                <?php if (!empty($alumni_logged_in) && !empty($alumni_user)): ?>
                    <div class="card border-0 rounded-4 p-3 shadow-lg" style="background: rgba(255, 255, 255, 0.12); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.2) !important;">
                        <div class="d-flex align-items-center justify-content-between gap-3 text-start mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <?php if (!empty($alumni_user->foto)): ?>
                                    <img src="https://siaga.sman4-tsm.sch.id/assets/foto_siswa/<?= rawurlencode($alumni_user->foto) ?>" class="rounded-circle border border-2 border-warning" style="width: 44px; height: 44px; object-fit: cover;" onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name=<?= urlencode($alumni_user->nama) ?>&background=002366&color=fff';">
                                <?php else: ?>
                                    <div class="rounded-circle bg-warning text-dark fw-bold d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; font-size: 1.05rem;">
                                        <?= strtoupper(substr($alumni_user->nama, 0, 2)) ?>
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <div class="text-white fw-bold text-truncate" style="max-width: 210px; font-size: 0.95rem;"><?= htmlspecialchars($alumni_user->nama) ?></div>
                                    <small class="text-warning font-monospace" style="font-size: 0.76rem;">NIS: <?= htmlspecialchars($alumni_user->nim) ?> (Lulus <?= $alumni_user->tahun_lulus_calc ?>)</small>
                                </div>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-light rounded-pill px-3 py-1 text-white-50" id="btnLogoutAlumni" title="Keluar dari akun alumni">
                                <i class="bi bi-box-arrow-right me-1"></i> Keluar
                            </button>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-warning btn-sm fw-bold rounded-pill flex-grow-1 text-dark d-flex align-items-center justify-content-center gap-1 btn-edit-alumni-logged" data-nim="<?= $alumni_user->nim ?>">
                                <i class="bi bi-pencil-square"></i> Edit Profil Saya
                            </button>
                            <button type="button" class="btn btn-outline-light btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalTracerStudy" title="Update Cepat Tracer">
                                <i class="bi bi-send-check me-1"></i> Tracer
                            </button>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                        <button type="button" class="btn btn-warning fw-bold px-3 py-2 rounded-pill shadow-sm text-dark d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modalLoginAlumni">
                            <i class="bi bi-key-fill"></i>
                            <span>Login / Edit Profil</span>
                        </button>
                        <button type="button" class="btn btn-outline-light fw-bold px-3 py-2 rounded-pill d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modalTracerStudy">
                            <i class="bi bi-pencil-square"></i>
                            <span>Tracer Study</span>
                        </button>
                        <button type="button" class="btn btn-outline-light fw-bold px-3 py-2 rounded-pill d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modalTambahAlumni">
                            <i class="bi bi-person-plus-fill text-warning"></i>
                            <span>Daftar Baru</span>
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- DATA CONTAINER -->
<section class="py-5 bg-light">
    <div class="container-xl">

        <!-- 6 STATISTIC CARDS -->
        <div class="row g-3 mb-4">
            <!-- 1. Kuliah -->
            <div class="col-lg-2 col-md-4 col-6">
                <div class="card border-0 rounded-4 shadow-sm h-100 p-3 bg-white stat-alumni-card border-start border-4 border-primary">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="small fw-bold text-muted text-uppercase" style="font-size: 0.72rem;">KULIAH</span>
                        <div class="stat-icon-circle bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-mortarboard-fill"></i>
                        </div>
                    </div>
                    <div class="fs-4 fw-bold text-primary mb-0"><?= number_format($alumni_stats['kuliah']) ?></div>
                    <small class="text-muted" style="font-size: 0.75rem;">Studi Lanjut</small>
                </div>
            </div>

            <!-- 2. Bekerja -->
            <div class="col-lg-2 col-md-4 col-6">
                <div class="card border-0 rounded-4 shadow-sm h-100 p-3 bg-white stat-alumni-card border-start border-4 border-success">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="small fw-bold text-muted text-uppercase" style="font-size: 0.72rem;">BEKERJA</span>
                        <div class="stat-icon-circle bg-success bg-opacity-10 text-success">
                            <i class="bi bi-briefcase-fill"></i>
                        </div>
                    </div>
                    <div class="fs-4 fw-bold text-success mb-0"><?= number_format($alumni_stats['kerja']) ?></div>
                    <small class="text-muted" style="font-size: 0.75rem;">Profesional / Kerja</small>
                </div>
            </div>

            <!-- 3. Wirausaha -->
            <div class="col-lg-2 col-md-4 col-6">
                <div class="card border-0 rounded-4 shadow-sm h-100 p-3 bg-white stat-alumni-card border-start border-4 border-warning">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="small fw-bold text-muted text-uppercase" style="font-size: 0.72rem;">WIRAUSAHA</span>
                        <div class="stat-icon-circle bg-warning bg-opacity-10 text-warning">
                            <i class="bi bi-shop-window"></i>
                        </div>
                    </div>
                    <div class="fs-4 fw-bold text-warning mb-0"><?= number_format($alumni_stats['wirausaha']) ?></div>
                    <small class="text-muted" style="font-size: 0.75rem;">Bisnis & Usaha</small>
                </div>
            </div>

            <!-- 4. Total Alumni -->
            <div class="col-lg-2 col-md-4 col-6">
                <div class="card border-0 rounded-4 shadow-sm h-100 p-3 bg-white stat-alumni-card border-start border-4 border-dark">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="small fw-bold text-muted text-uppercase" style="font-size: 0.72rem;">TOTAL ALUMNI</span>
                        <div class="stat-icon-circle bg-dark bg-opacity-10 text-dark">
                            <i class="bi bi-people-fill"></i>
                        </div>
                    </div>
                    <div class="fs-4 fw-bold text-dark mb-0"><?= number_format($alumni_stats['total']) ?></div>
                    <small class="text-muted" style="font-size: 0.75rem;">Jiwa Terdata</small>
                </div>
            </div>

            <!-- 5. Laki-Laki -->
            <div class="col-lg-2 col-md-4 col-6">
                <div class="card border-0 rounded-4 shadow-sm h-100 p-3 bg-white stat-alumni-card border-start border-4 border-info">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="small fw-bold text-muted text-uppercase" style="font-size: 0.72rem;">LAKI-LAKI</span>
                        <div class="stat-icon-circle bg-info bg-opacity-10 text-info">
                            <i class="bi bi-gender-male"></i>
                        </div>
                    </div>
                    <div class="fs-4 fw-bold text-info mb-0"><?= number_format($alumni_stats['laki']) ?></div>
                    <small class="text-muted" style="font-size: 0.75rem;">Alumni Pria</small>
                </div>
            </div>

            <!-- 6. Perempuan -->
            <div class="col-lg-2 col-md-4 col-6">
                <div class="card border-0 rounded-4 shadow-sm h-100 p-3 bg-white stat-alumni-card border-start border-4 border-danger">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="small fw-bold text-muted text-uppercase" style="font-size: 0.72rem;">PEREMPUAN</span>
                        <div class="stat-icon-circle bg-danger bg-opacity-10 text-danger">
                            <i class="bi bi-gender-female"></i>
                        </div>
                    </div>
                    <div class="fs-4 fw-bold text-danger mb-0"><?= number_format($alumni_stats['perempuan']) ?></div>
                    <small class="text-muted" style="font-size: 0.75rem;">Alumni Wanita</small>
                </div>
            </div>
        </div>

        <!-- FILTER BAR -->
        <div class="card border-0 rounded-4 shadow-sm p-4 bg-white mb-4">
            <div class="row g-3 align-items-end">
                <div class="col-md-5 col-sm-6">
                    <label class="form-label fw-bold text-muted small text-uppercase mb-1">
                        <i class="bi bi-mortarboard me-1 text-primary"></i> Filter Angkatan
                    </label>
                    <select id="filter_angkatan" class="form-select border rounded-3 p-2 fw-semibold">
                        <option value="">Semua Angkatan</option>
                        <?php if (!empty($list_angkatan)): ?>
                            <?php foreach ($list_angkatan as $angkatan): ?>
                                <option value="<?= htmlspecialchars($angkatan) ?>">Angkatan 20<?= htmlspecialchars($angkatan) ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="col-md-5 col-sm-6">
                    <label class="form-label fw-bold text-muted small text-uppercase mb-1">
                        <i class="bi bi-briefcase me-1 text-success"></i> Status Karir / Kesibukan
                    </label>
                    <select id="filter_status" class="form-select border rounded-3 p-2 fw-semibold">
                        <option value="">Semua Status</option>
                        <option value="kuliah">Kuliah / Studi Lanjut</option>
                        <option value="kerja">Bekerja / Profesional</option>
                        <option value="wirausaha">Berwirausaha / Bisnis</option>
                        <option value="mencari_kerja">Mencari Kerja / Persiapan</option>
                    </select>
                </div>

                <div class="col-md-2 col-12">
                    <button type="button" id="btnResetFilter" class="btn btn-outline-secondary w-100 rounded-3 py-2 fw-bold d-flex align-items-center justify-content-center gap-1">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </button>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- SIDEBAR: PERSEBARAN LULUSAN -->
            <div class="col-lg-3 col-md-4">
                <div class="card border-0 rounded-4 shadow-sm p-4 bg-white mb-4">
                    <h6 class="fw-bold text-primary mb-3 d-flex align-items-center gap-2">
                        <i class="bi bi-calendar3 text-warning"></i>
                        <span>Persebaran Lulusan</span>
                    </h6>
                    <div class="list-group list-group-flush gap-1">
                        <?php if (!empty($alumni_stats['tahun_stats'])): ?>
                            <?php foreach ($alumni_stats['tahun_stats'] as $tahun => $jumlah): ?>
                                <?php $kode = substr($tahun, 2, 2); ?>
                                <a href="javascript:void(0)" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center px-3 py-2 rounded-3 border-0 btn-filter-angkatan-sidebar" data-angkatan="<?= $kode ?>">
                                    <span class="text-dark small fw-semibold">Angkatan <?= $tahun ?></span>
                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill fw-bold"><?= $jumlah ?></span>
                                </a>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-muted small text-center py-3">Belum ada data</div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- INFO TRACER BANNER -->
                <div class="card border-0 rounded-4 shadow-sm p-4 text-white" style="background: linear-gradient(135deg, #002366 0%, #001744 100%);">
                    <div class="mb-3">
                        <span class="badge bg-warning text-dark fw-bold px-3 py-1 rounded-pill small">TRACER STUDY</span>
                    </div>
                    <h6 class="fw-bold mb-2">Alumni PATAS?</h6>
                    <p class="small text-white-50 mb-3" style="line-height: 1.5;">
                        Bantu kami memetakan karir dan persebaran alumni SMAN 4 Tasikmalaya untuk mendukung akreditasi dan jejaring karir adik kelas.
                    </p>
                    <button type="button" class="btn btn-warning btn-sm fw-bold rounded-pill w-100 text-dark" data-bs-toggle="modal" data-bs-target="#modalTracerStudy">
                        <i class="bi bi-send-check me-1"></i> Update Data Mandiri
                    </button>
                </div>
            </div>

            <!-- MAIN TABLE CONTENT -->
            <div class="col-lg-9 col-md-8">
                <!-- Desktop Table View -->
                <div class="card border-0 rounded-4 shadow-sm bg-white overflow-hidden d-none d-md-block p-3">
                    <div class="table-responsive">
                        <table id="tabel-alumni-web" class="table table-hover align-middle mb-0" style="width: 100%;">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-center" style="width: 45px;">#</th>
                                    <th>IDENTITAS</th>
                                    <th>NAMA LENGKAP</th>
                                    <th class="text-center">JK</th>
                                    <th class="text-center">LULUS</th>
                                    <th class="text-center">STATUS</th>
                                    <th class="text-center">ROMBEL</th>
                                    <th class="text-center" style="width: 90px;">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Data dimuat via AJAX -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Mobile Card List View -->
                <div class="d-md-none">
                    <div id="card-list-mobile-alumni">
                        <!-- Data card mobile dimuat via DataTables drawCallback -->
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- ========================================================
     MODAL 1: DETAIL INFORMASI ALUMNI
     ======================================================== -->
<div class="modal fade" id="modalDetailAlumni" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header text-white p-4" style="background: linear-gradient(135deg, #002366 0%, #001744 100%);">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-mortarboard-fill text-warning me-2"></i> Profil Lengkap Alumni
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0" id="modal-body-detail">
                <div class="text-center p-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 bg-light p-3">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- ========================================================
     MODAL 2: TRACER STUDY MANDIRI (TANPA LOGIN)
     ======================================================== -->
<div class="modal fade" id="modalTracerStudy" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header text-white p-4" style="background: linear-gradient(135deg, #002366 0%, #001744 100%);">
                <div>
                    <h5 class="modal-title fw-bold mb-1">
                        <i class="bi bi-patch-check-fill text-warning me-2"></i> Update Karir Alumni (Tracer Study)
                    </h5>
                    <small class="text-white-50">Perbarui data studi lanjut, pekerjaan, atau usaha Anda.</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- STEP 1: VERIFIKASI IDENTITAS -->
            <div id="tracer-step-1" class="p-4">
                <div class="alert alert-primary bg-primary bg-opacity-10 border-0 rounded-3 small mb-3">
                    <i class="bi bi-info-circle-fill me-1"></i> Masukkan <strong>NIS</strong> dan <strong>Nama Lengkap</strong> Anda saat bersekolah di SMAN 4 Tasikmalaya untuk verifikasi identitas.
                </div>
                <form id="formVerifikasiTracer">
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Nomor Induk Siswa (NIS)</label>
                        <input type="text" name="nis" id="tracer_nis" class="form-control rounded-3 p-3" placeholder="Contoh: 212210045" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold small">Nama Lengkap Siswa</label>
                        <input type="text" name="nama" id="tracer_nama" class="form-control rounded-3 p-3" placeholder="Sesuai ijazah / rapor" required>
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" id="btnSubmitVerifikasi" class="btn btn-primary rounded-pill px-4 fw-bold">
                            <span class="spinner-border spinner-border-sm me-1 d-none" id="spinnerVerif"></span>
                            <span>Verifikasi Identitas</span>
                            <i class="bi bi-arrow-right ms-1"></i>
                        </button>
                    </div>
                </form>
            </div>

            <!-- STEP 2: FORM UPDATE KARIR -->
            <div id="tracer-step-2" class="p-4 d-none">
                <div class="p-3 bg-light rounded-4 mb-3 d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold" style="width: 48px; height: 48px; font-size: 1.1rem;" id="verif_initial">AL</div>
                    <div>
                        <div class="fw-bold text-dark fs-6" id="verif_nama">Nama Alumni</div>
                        <small class="text-muted">NIS: <span id="verif_nis">-</span></small>
                    </div>
                </div>

                <form id="formSimpanTracer">
                    <input type="hidden" name="nim" id="save_nim">

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Aktivitas / Status Saat Ini</label>
                        <select name="status_alumni" id="save_status" class="form-select rounded-3 p-3 fw-semibold" required>
                            <option value="kuliah">🎓 Kuliah / Studi Lanjut</option>
                            <option value="kerja">💼 Bekerja / Karyawan / ASN</option>
                            <option value="wirausaha">🏪 Berwirausaha / Bisnis / Freelance</option>
                            <option value="mencari_kerja">🔍 Mencari Kerja / Persiapan Karir</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small" id="lbl_save_detail">Detail Kampus / Instansi / Bidang Usaha</label>
                        <input type="text" name="detail_alumni" id="save_detail" class="form-control rounded-3 p-3" placeholder="Contoh: Universitas Indonesia - Teknik Informatika, atau PT. Telkom" list="list_universitas" autocomplete="off">
                        <div class="form-text small text-muted" id="help_save_detail">Sebutkan nama universitas & prodi, atau nama perusahaan & posisi, atau jenis usaha Anda.</div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <button type="button" class="btn btn-light rounded-pill px-3" onclick="$('#tracer-step-2').addClass('d-none'); $('#tracer-step-1').removeClass('d-none');">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </button>
                        <button type="submit" id="btnSubmitTracer" class="btn btn-success rounded-pill px-4 fw-bold">
                            <span class="spinner-border spinner-border-sm me-1 d-none" id="spinnerTracer"></span>
                            <i class="bi bi-check-circle-fill me-1"></i> Simpan Data Karir
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- ========================================================
     MODAL 3: PENDAFTARAN ALUMNI BARU (ANGKATAN LAMA)
     ======================================================== -->
<div class="modal fade" id="modalTambahAlumni" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header text-white p-4" style="background: linear-gradient(135deg, #002366 0%, #001744 100%);">
                <div>
                    <h5 class="modal-title fw-bold mb-1">
                        <i class="bi bi-person-plus-fill text-warning me-2"></i> Pendaftaran Alumni Baru
                    </h5>
                    <small class="text-white-50">Khusus alumni yang datanya belum tercatat di sistem.</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formDaftarAlumni">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control rounded-3 p-3" placeholder="Nama Lengkap Sesuai Ijazah" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label class="form-label fw-bold small">NIS (Opsional)</label>
                            <input type="text" name="nis" class="form-control rounded-3 p-3" placeholder="Boleh dikosongkan">
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label fw-bold small">Jenis Kelamin <span class="text-danger">*</span></label>
                            <select name="jenis_kelamin" class="form-select rounded-3 p-3 fw-semibold" required>
                                <option value="l">Laki-laki</option>
                                <option value="p">Perempuan</option>
                            </select>
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label class="form-label fw-bold small">Tahun Lulus <span class="text-danger">*</span></label>
                            <input type="number" name="tahun_lulus" class="form-control rounded-3 p-3" placeholder="Contoh: 2022" required min="1980" max="<?= date('Y') + 1 ?>">
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label fw-bold small">Status Saat Ini <span class="text-danger">*</span></label>
                            <select name="status_alumni" class="form-select rounded-3 p-3 fw-semibold" required>
                                <option value="kuliah">Kuliah</option>
                                <option value="kerja">Bekerja</option>
                                <option value="wirausaha">Wirausaha</option>
                                <option value="mencari_kerja">Mencari Kerja</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small" id="lbl_daftar_detail">Detail Kampus / Instansi / Pekerjaan</label>
                        <input type="text" name="detail_alumni" id="daftar_detail" class="form-control rounded-3 p-3" placeholder="Contoh: Universitas Siliwangi - Manajemen" list="list_universitas" autocomplete="off">
                    </div>
                </div>
                <div class="modal-footer border-0 bg-light p-3">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="btnSubmitDaftar" class="btn btn-primary rounded-pill px-4 fw-bold">
                        <span class="spinner-border spinner-border-sm me-1 d-none" id="spinnerDaftar"></span>
                        <i class="bi bi-save me-1"></i> Daftarkan Data Saya
                    </button>
                </div>
            </form>
        </div>
</div>
</div>

<!-- ========================================================
     MODAL 4: LOGIN / VERIFIKASI ALUMNI
     ======================================================== -->
<div class="modal fade" id="modalLoginAlumni" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header text-white p-4" style="background: linear-gradient(135deg, #002366 0%, #001744 100%);">
                <div>
                    <h5 class="modal-title fw-bold mb-1">
                        <i class="bi bi-shield-lock-fill text-warning me-2"></i> Verifikasi Akun Alumni
                    </h5>
                    <small class="text-white-50">Masuk untuk mengedit profil, status karir, kontak, dan foto Anda.</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="p-3 bg-light border-bottom">
                <ul class="nav nav-pills nav-fill gap-2" id="loginAlumniTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active rounded-pill fw-bold small py-2" id="tab-pin-link" data-bs-toggle="pill" data-bs-target="#tab-login-pin" type="button" role="tab">
                            <i class="bi bi-key me-1"></i> NIS & Password
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-pill fw-bold small py-2" id="tab-tgl-link" data-bs-toggle="pill" data-bs-target="#tab-login-tgl" type="button" role="tab">
                            <i class="bi bi-calendar-check me-1"></i> Verifikasi Tgl Lahir
                        </button>
                    </li>
                </ul>
            </div>

            <div class="tab-content" id="loginAlumniTabContent">
                <!-- TAB 1: LOGIN DENGAN NIS & PASSWORD/PIN -->
                <div class="tab-pane fade show active p-4" id="tab-login-pin" role="tabpanel">
                    <div class="alert alert-primary bg-primary bg-opacity-10 border-0 rounded-3 small mb-3">
                        <i class="bi bi-info-circle-fill text-primary me-1"></i>
                        <strong>Default Sandi:</strong> Jika belum pernah mengganti sandi, gunakan <strong>NIS Anda</strong> sebagai kata sandi awal.
                    </div>
                    <form id="formLoginAlumniPassword">
                        <input type="hidden" name="mode" value="password">
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Nomor Induk Siswa (NIS)</label>
                            <input type="text" name="nis" id="login_nis" class="form-control rounded-3 p-3 font-monospace" placeholder="Contoh: 212210045" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Kata Sandi / PIN</label>
                            <div class="input-group">
                                <input type="password" name="password" id="login_password" class="form-control rounded-start-3 p-3" placeholder="Masukkan kata sandi / NIS" required>
                                <button class="btn btn-outline-secondary rounded-end-3 px-3 btn-toggle-password" type="button" data-target="#login_password">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <a href="javascript:void(0)" class="small text-decoration-none text-muted" onclick="$('#tab-tgl-link').tab('show');">
                                <i class="bi bi-question-circle me-1"></i> Lupa sandi? Verifikasi via Tgl Lahir
                            </a>
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" id="btnSubmitLoginPwd" class="btn btn-primary rounded-pill px-4 fw-bold">
                                <span class="spinner-border spinner-border-sm me-1 d-none" id="spinnerLoginPwd"></span>
                                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk & Edit Profil
                            </button>
                        </div>
                    </form>
                </div>

                <!-- TAB 2: VERIFIKASI DENGAN TANGGAL LAHIR & NAMA -->
                <div class="tab-pane fade p-4" id="tab-login-tgl" role="tabpanel">
                    <div class="alert alert-info bg-info bg-opacity-10 border-0 rounded-3 small mb-3">
                        <i class="bi bi-check2-circle text-info me-1"></i>
                        Verifikasi alternatif bagi alumni yang lupa kata sandi dengan mencocokkan data kelahiran di sistem sekolah.
                    </div>
                    <form id="formLoginAlumniTgl">
                        <input type="hidden" name="mode" value="tgl_lahir">
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Nomor Induk Siswa (NIS)</label>
                            <input type="text" name="nis" id="tgl_nis" class="form-control rounded-3 p-3 font-monospace" placeholder="Contoh: 212210045" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Tanggal Lahir</label>
                            <input type="date" name="tgl_lahir" id="tgl_lahir" class="form-control rounded-3 p-3" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold small">Nama Lengkap (Opsional / Bantuan)</label>
                            <input type="text" name="nama" id="tgl_nama" class="form-control rounded-3 p-3" placeholder="Sesuai ijazah sekolah">
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" id="btnSubmitLoginTgl" class="btn btn-info text-white rounded-pill px-4 fw-bold">
                                <span class="spinner-border spinner-border-sm me-1 d-none" id="spinnerLoginTgl"></span>
                                <i class="bi bi-patch-check me-1"></i> Verifikasi & Masuk
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ========================================================
     MODAL 5: EDIT PROFIL MANDIRI ALUMNI (FULL MULTI-FIELD)
     ======================================================== -->
<div class="modal fade" id="modalEditProfilAlumni" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <form id="formEditProfilAlumni" enctype="multipart/form-data" class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header text-white p-4" style="background: linear-gradient(135deg, #002366 0%, #001744 100%);">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon-circle bg-warning text-dark fs-5">
                        <i class="bi bi-person-gear"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0">Kelola Profil Mandiri Alumni</h5>
                        <small class="text-white-50">Perbarui informasi kontak, karir terkini, dan foto alumni Anda.</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4">
                <!-- SECTION 1: FOTO & IDENTITAS AKADEMIK -->
                <div class="p-3 bg-light rounded-4 mb-4 border">
                    <div class="row align-items-center g-3">
                        <div class="col-auto text-center">
                            <div class="position-relative d-inline-block">
                                <img id="edit_foto_preview" src="https://ui-avatars.com/api/?name=Alumni&background=002366&color=fff" 
                                     class="rounded-circle border border-3 border-primary shadow-sm" 
                                     style="width: 88px; height: 88px; object-fit: cover;" 
                                     alt="Foto Alumni">
                                    <label for="edit_input_foto" class="btn btn-primary btn-sm rounded-circle position-absolute bottom-0 end-0 p-0 d-flex align-items-center justify-content-center shadow" 
                                           style="width: 28px; height: 28px; cursor: pointer;" title="Ganti Foto Profil">
                                        <i class="bi bi-camera-fill" style="font-size: 0.8rem;"></i>
                                    </label>
                                    <input type="file" name="foto" id="edit_input_foto" class="d-none" accept="image/jpeg,image/png,image/webp">
                                </div>
                                <div class="small text-muted mt-1" style="font-size: 0.72rem;">Maks 3MB (JPG/PNG/WebP)</div>
                            </div>
                            <div class="col">
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <h5 class="fw-bold text-dark mb-0" id="edit_nama_display">Nama Siswa</h5>
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success extra-small rounded-pill">
                                        <i class="bi bi-patch-check-fill me-1"></i>Terverifikasi
                                    </span>
                                </div>
                                <div class="d-flex flex-wrap gap-2 align-items-center text-muted small">
                                    <span>NIS: <strong class="text-dark font-monospace" id="edit_nim_display">-</strong></span>
                                    <span>&bull;</span>
                                    <span>Rombel: <strong class="text-dark" id="edit_rombel_display">-</strong></span>
                                    <span>&bull;</span>
                                    <span>Lulus: <strong class="text-primary fw-bold" id="edit_lulus_display">-</strong></span>
                                </div>
                                <small class="text-muted fst-italic d-block mt-1" style="font-size: 0.75rem;">
                                    *Data akademik terkunci sesuai arsip resmi ijazah sekolah.
                                </small>
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="nim" id="edit_nim">

                    <!-- SECTION 2: STATUS KARIR / TRACER STUDY -->
                    <h6 class="fw-bold text-primary mb-3 d-flex align-items-center gap-2">
                        <i class="bi bi-briefcase-fill text-warning"></i> Status Karir & Pendidikan
                    </h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-5">
                            <label class="form-label fw-bold small">Aktivitas Saat Ini <span class="text-danger">*</span></label>
                            <select name="status_alumni" id="edit_status" class="form-select rounded-3 p-3 fw-semibold" required>
                                <option value="kuliah">🎓 Kuliah / Studi Lanjut</option>
                                <option value="kerja">💼 Bekerja / Karyawan / ASN</option>
                                <option value="wirausaha">🏪 Berwirausaha / Bisnis / Freelance</option>
                                <option value="mencari_kerja">🔍 Mencari Kerja / Persiapan Karir</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="col-md-7">
                            <label class="form-label fw-bold small" id="lbl_edit_detail">Detail Kampus / Instansi / Usaha</label>
                            <input type="text" name="detail_alumni" id="edit_detail" class="form-control rounded-3 p-3" 
                                   placeholder="Contoh: Universitas Indonesia - Ilmu Komputer, atau PT Telkom" list="list_universitas" autocomplete="off">
                            <div class="form-text small text-muted" id="help_edit_detail">Sebutkan nama kampus & jurusan, atau perusahaan & jabatan Anda.</div>
                        </div>
                    </div>

                    <!-- SECTION 3: KONTAK & DOMISILI -->
                    <h6 class="fw-bold text-primary mb-3 d-flex align-items-center gap-2">
                        <i class="bi bi-geo-alt-fill text-warning"></i> Kontak & Lokasi Domisili
                    </h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-bold small">No. WhatsApp / HP</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-success"><i class="bi bi-whatsapp"></i></span>
                                <input type="text" name="no_hp" id="edit_no_hp" class="form-control border-start-0 rounded-end-3 p-3" placeholder="08123456789">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small">Email Pribadi / Karir</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-primary"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="email" id="edit_email" class="form-control border-start-0 rounded-end-3 p-3" placeholder="alumni@email.com">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small">Kota Domisili Sekarang</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-danger"><i class="bi bi-pin-map-fill"></i></span>
                                <input type="text" name="domisili" id="edit_domisili" class="form-control border-start-0 rounded-end-3 p-3" placeholder="Contoh: Tasikmalaya / Bandung">
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 4: MEDIA SOSIAL & JEJARING KARIR -->
                    <h6 class="fw-bold text-primary mb-3 d-flex align-items-center gap-2">
                        <i class="bi bi-share-fill text-warning"></i> Jejaring Profesional & Media Sosial
                    </h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Profil LinkedIn (Opsional)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-primary"><i class="bi bi-linkedin"></i></span>
                                <input type="text" name="linkedin" id="edit_linkedin" class="form-control border-start-0 rounded-end-3 p-3" placeholder="https://linkedin.com/in/username">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Instagram (Opsional)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-danger"><i class="bi bi-instagram"></i></span>
                                <input type="text" name="instagram" id="edit_instagram" class="form-control border-start-0 rounded-end-3 p-3" placeholder="@username_alumni">
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 5: KEAMANAN AKUN (GANTI PASSWORD / PIN) -->
                    <div class="accordion border rounded-4 overflow-hidden" id="accKeamananAlumni">
                        <div class="accordion-item border-0">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed bg-light fw-bold text-dark py-3" type="button" data-bs-toggle="collapse" data-bs-target="#collapseKeamanan">
                                    <i class="bi bi-shield-lock-fill text-warning me-2"></i> Keamanan Akun: Set Sandi / PIN Baru (Opsional)
                                </button>
                            </h2>
                            <div id="collapseKeamanan" class="accordion-collapse collapse" data-bs-parent="#accKeamananAlumni">
                                <div class="accordion-body p-4 bg-white">
                                    <div class="alert alert-warning bg-warning bg-opacity-10 border-0 rounded-3 small mb-3">
                                        <i class="bi bi-shield-check text-warning me-1"></i>
                                        Buat kata sandi / PIN khusus agar data profil Anda aman dan tidak dapat diubah oleh rekan lain tanpa izin Anda. Kosongkan jika tidak ingin mengubah sandi.
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small">Kata Sandi / PIN Baru</label>
                                            <div class="input-group">
                                                <input type="password" name="new_password" id="edit_new_password" class="form-control rounded-start-3 p-3" placeholder="Min. 6 karakter">
                                                <button class="btn btn-outline-secondary rounded-end-3 px-3 btn-toggle-password" type="button" data-target="#edit_new_password">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small">Konfirmasi Sandi Baru</label>
                                            <input type="password" id="edit_confirm_password" class="form-control rounded-3 p-3" placeholder="Ketik ulang sandi baru">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 bg-light p-3">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="btnSubmitEditProfil" class="btn btn-warning fw-bold text-dark rounded-pill px-4 shadow-sm">
                        <span class="spinner-border spinner-border-sm me-1 d-none" id="spinnerEditProfil"></span>
                        <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan Profil
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ========================================================
     DATALIST REKOMENDASI KAMPUS / UNIVERSITAS (API & MASTER DATA)
     ======================================================== -->
<datalist id="list_universitas">
    <!-- Diisi otomatis secara asinkron dari master data & API universitas -->
</datalist>

<!-- ========================================================
     CSS & JS LIBRARIES (DataTables, jQuery, SweetAlert2)
     ======================================================== -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<style>
    .stat-alumni-card {
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .stat-alumni-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.06) !important;
    }
    .stat-icon-circle {
        width: 36px;
        height: 36px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
    }
    .extra-small {
        font-size: 0.72rem;
    }
    #tabel-alumni-web thead th {
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.5px;
        color: #475569;
        text-transform: uppercase;
        border-bottom: 2px solid #e2e8f0;
        padding: 12px;
    }
    #tabel-alumni-web tbody td {
        padding: 12px;
        font-size: 0.88rem;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        padding: 0 !important;
        margin: 0 2px !important;
    }
    .dataTables_wrapper .dataTables_paginate .page-link {
        border-radius: 8px !important;
    }
    .btn-filter-angkatan-sidebar.active {
        background: #002366 !important;
        color: #ffffff !important;
    }
    .btn-filter-angkatan-sidebar.active span {
        color: #ffffff !important;
    }
</style>

<!-- Load jQuery, DataTables, & SweetAlert2 -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    // ==========================================
    // AUTOCOMPLETE / SARAN PERGURUAN TINGGI (API)
    // ==========================================
    let daftarUniversitas = [];

    function populateDatalistUniversitas(list) {
        const dl = document.getElementById('list_universitas');
        if (!dl) return;
        dl.innerHTML = '';
        const uniqueSet = new Set(list);
        const sortedList = Array.from(uniqueSet).sort((a, b) => a.localeCompare(b));
        const frag = document.createDocumentFragment();
        sortedList.forEach(function(univ) {
            if (univ && univ.trim() !== '') {
                const opt = document.createElement('option');
                opt.value = univ;
                frag.appendChild(opt);
            }
        });
        dl.appendChild(frag);
    }

    async function loadUniversitasAPI() {
        if (daftarUniversitas.length > 0) return;

        // Ambil dari dataset master lokal internal (0ms, 100% aman tanpa ketergantungan API luar)
        try {
            const localRes = await fetch('<?= base_url("web/get_universitas") ?>');
            const localData = await localRes.json();
            if (localData && localData.data && localData.data.length > 0) {
                daftarUniversitas = localData.data;
                populateDatalistUniversitas(daftarUniversitas);
            }
        } catch (e) {
            try {
                const fallbackRes = await fetch('<?= base_url("assets/data/universitas.json") ?>');
                const fallbackData = await fallbackRes.json();
                if (fallbackData && fallbackData.data) {
                    daftarUniversitas = fallbackData.data;
                    populateDatalistUniversitas(daftarUniversitas);
                }
            } catch (err) {}
        }
    }

    // Inisialisasi muat universitas
    loadUniversitasAPI();

    // Helper untuk menyesuaikan label, placeholder & saran kampus berdasarkan Status Karir
    function handleStatusKarirChange(statusVal, $lbl, $input, $help) {
        if (statusVal === 'kuliah') {
            loadUniversitasAPI();
            $lbl.html('<i class="bi bi-mortarboard-fill text-primary me-1"></i> Nama Kampus & Program Studi <span class="badge bg-primary bg-opacity-10 text-primary ms-1 extra-small"><i class="bi bi-patch-check-fill me-1"></i>Saran Kampus Aktif</span>');
            $input.attr('placeholder', 'Ketik nama kampus (Contoh: Universitas Siliwangi / ITB / UI...)');
            $input.attr('list', 'list_universitas');
            if ($help && $help.length) {
                $help.text('Ketik nama universitas/institut/politeknik, lalu tambahkan jurusan/program studi.');
            }
        } else if (statusVal === 'kerja') {
            $lbl.html('<i class="bi bi-briefcase-fill text-success me-1"></i> Nama Perusahaan / Instansi & Jabatan');
            $input.attr('placeholder', 'Contoh: PT Telkom Indonesia - Software Engineer, atau ASN Guru');
            $input.removeAttr('list');
            if ($help && $help.length) {
                $help.text('Sebutkan nama perusahaan/instansi tempat bekerja serta jabatan/divisi Anda.');
            }
        } else if (statusVal === 'wirausaha') {
            $lbl.html('<i class="bi bi-shop text-warning me-1"></i> Nama Usaha / Brand & Bidang Bisnis');
            $input.attr('placeholder', 'Contoh: Kedai Kopi Patas - Owner & Barista, atau Studio Foto');
            $input.removeAttr('list');
            if ($help && $help.length) {
                $help.text('Sebutkan nama usaha, brand, atau jenis bisnis yang sedang Anda rintis/jalani.');
            }
        } else if (statusVal === 'mencari_kerja') {
            $lbl.html('<i class="bi bi-search text-secondary me-1"></i> Peminatan Karir / Fokus Persiapan');
            $input.attr('placeholder', 'Contoh: Persiapan BUMN / Fresh Graduate IT / Persiapan Seleksi CPNS');
            $input.removeAttr('list');
            if ($help && $help.length) {
                $help.text('Tuliskan fokus persiapan karir atau bidang pekerjaan yang sedang Anda tuju.');
            }
        } else {
            $lbl.html('<i class="bi bi-info-circle text-muted me-1"></i> Keterangan Kesibukan Saat Ini');
            $input.attr('placeholder', 'Tuliskan kegiatan atau kesibukan Anda saat ini');
            $input.removeAttr('list');
            if ($help && $help.length) {
                $help.text('Sebutkan aktivitas atau kegiatan yang sedang ditekuni.');
            }
        }
    }

    // Event listener perubahan status di semua form
    $('#edit_status').on('change', function() {
        handleStatusKarirChange($(this).val(), $('#lbl_edit_detail'), $('#edit_detail'), $('#help_edit_detail'));
    });

    $('#save_status').on('change', function() {
        handleStatusKarirChange($(this).val(), $('#lbl_save_detail'), $('#save_detail'), $('#help_save_detail'));
    });

    $('#formDaftarAlumni select[name="status_alumni"]').on('change', function() {
        handleStatusKarirChange($(this).val(), $('#lbl_daftar_detail'), $('#daftar_detail'), null);
    });

    // Inisialisasi awal form
    handleStatusKarirChange($('#edit_status').val(), $('#lbl_edit_detail'), $('#edit_detail'), $('#help_edit_detail'));
    // Inisialisasi DataTable Server-Side
    const table = $('#tabel-alumni-web').DataTable({
        processing: true,
        serverSide: true,
        ordering: false,
        pageLength: 10,
        lengthMenu: [10, 25, 50, 100],
        ajax: {
            url: '<?= base_url("web/get_alumni_data") ?>',
            type: 'POST',
            data: function(d) {
                d.angkatan = $('#filter_angkatan').val();
                d.status_alumni = $('#filter_status').val();
            }
        },
        columnDefs: [
            { targets: 0, className: 'text-center' },
            { targets: 1, className: 'text-start' },
            { targets: 2, className: 'text-start' },
            { targets: 3, className: 'text-center' },
            { targets: 4, className: 'text-center' },
            { targets: 5, className: 'text-center' },
            { targets: 6, className: 'text-center' },
            { targets: 7, className: 'text-center' },
            { targets: 8, visible: false } // Hidden column for mobile cards
        ],
        language: {
            sEmptyTable: "Belum ada data alumni yang sesuai",
            sProcessing: "<div class='spinner-border spinner-border-sm text-primary me-2'></div> Memuat data alumni...",
            sLengthMenu: "Tampilkan _MENU_",
            sZeroRecords: "Tidak ada data alumni ditemukan",
            sInfo: "Menampilkan _START_ - _END_ dari _TOTAL_ alumni",
            sInfoEmpty: "Menampilkan 0 alumni",
            sInfoFiltered: "(disaring dari _MAX_ total)",
            sSearch: "Cari Alumni:",
            oPaginate: {
                sFirst: "«",
                sPrevious: "‹",
                sNext: "›",
                sLast: "»"
            }
        },
        drawCallback: function(settings) {
            const api = this.api();
            const rows = api.rows({ page: 'current' }).data();
            let mobileHtml = '';

            if (rows.length === 0) {
                mobileHtml = '<div class="text-center py-5 text-muted"><i class="bi bi-mortarboard fs-1 d-block mb-2 opacity-50"></i>Tidak ada data alumni ditemukan.</div>';
            } else {
                for (let i = 0; i < rows.length; i++) {
                    mobileHtml += rows[i][8]; // Column index 8 is the mobile card HTML
                }
            }
            $('#card-list-mobile-alumni').html(mobileHtml);
        }
    });

    // Filter Trigger
    $('#filter_angkatan, #filter_status').on('change', function() {
        table.ajax.reload();
    });

    // Sidebar Angkatan Filter Click
    $('.btn-filter-angkatan-sidebar').on('click', function() {
        const angkatan = $(this).data('angkatan');
        $('.btn-filter-angkatan-sidebar').removeClass('active');
        $(this).addClass('active');
        $('#filter_angkatan').val(angkatan);
        table.ajax.reload();
    });

    // Reset Filter Button
    $('#btnResetFilter').on('click', function() {
        $('#filter_angkatan').val('');
        $('#filter_status').val('');
        $('.btn-filter-angkatan-sidebar').removeClass('active');
        table.search('').draw();
    });

    // Password visibility toggle
    $(document).on('click', '.btn-toggle-password', function() {
        const targetInput = $($(this).data('target'));
        const icon = $(this).find('i');
        if (targetInput.attr('type') === 'password') {
            targetInput.attr('type', 'text');
            icon.removeClass('bi-eye').addClass('bi-eye-slash');
        } else {
            targetInput.attr('type', 'password');
            icon.removeClass('bi-eye-slash').addClass('bi-eye');
        }
    });

    // Preview foto yang diupload
    $('#edit_input_foto').on('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            if (file.size > 3145728) {
                Swal.fire('Ukuran Terlalu Besar', 'Maksimal ukuran foto adalah 3MB.', 'warning');
                $(this).val('');
                return;
            }
            const reader = new FileReader();
            reader.onload = function(evt) {
                $('#edit_foto_preview').attr('src', evt.target.result);
            };
            reader.readAsDataURL(file);
        }
    });

    // Helper populate modal edit profil alumni
    function populateEditModal(s) {
        $('#edit_nim').val(s.nim);
        $('#edit_nim_display').text(s.nim);
        $('#edit_nama_display').text(s.nama);
        $('#edit_rombel_display').text(s.rombel_nama || '-');
        $('#edit_lulus_display').text(s.tahun_lulus_calc || '-');
        
        $('#edit_status').val(s.status_alumni || 'kuliah').trigger('change');
        $('#edit_detail').val(s.detail_alumni || '');
        $('#edit_no_hp').val(s.no_hp || '');
        $('#edit_email').val(s.email || '');
        $('#edit_domisili').val(s.domisili || '');
        $('#edit_linkedin').val(s.linkedin || '');
        $('#edit_instagram').val(s.instagram || '');
        $('#edit_new_password').val('');
        $('#edit_confirm_password').val('');

        if (s.foto) {
            const fotoUrl = 'https://siaga.sman4-tsm.sch.id/assets/foto_siswa/' + encodeURIComponent(s.foto);
            $('#edit_foto_preview').attr('src', fotoUrl).on('error', function() {
                $(this).attr('src', 'https://ui-avatars.com/api/?name=' + encodeURIComponent(s.nama) + '&background=002366&color=fff&size=128');
            });
        } else {
            $('#edit_foto_preview').attr('src', 'https://ui-avatars.com/api/?name=' + encodeURIComponent(s.nama) + '&background=002366&color=fff&size=128');
        }
    }

    // Modal View Detail Alumni
    $(document).on('click', '.btn-view-alumni', function() {
        const nim = $(this).data('nim');
        $('#modal-body-detail').html('<div class="text-center p-5"><div class="spinner-border text-primary mb-3"></div><div class="text-muted small">Mengambil data alumni...</div></div>');
        
        const modal = new bootstrap.Modal(document.getElementById('modalDetailAlumni'));
        modal.show();

        $.ajax({
            url: '<?= base_url("web/get_alumni_detail") ?>',
            type: 'POST',
            data: { nim: nim },
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    const s = res.data;
                    let imgHtml = '';
                    if (s.foto) {
                        const fotoUrl = 'https://siaga.sman4-tsm.sch.id/assets/foto_siswa/' + encodeURIComponent(s.foto);
                        imgHtml = `<img src="${fotoUrl}" class="rounded-circle shadow border border-4 border-white mb-3" style="width: 110px; height: 110px; object-fit: cover;" onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name=${encodeURIComponent(s.nama)}&background=002366&color=fff&size=128';">`;
                    } else {
                        const namaParts = s.nama.trim().split(' ');
                        let inisial = namaParts[0].charAt(0).toUpperCase();
                        if (namaParts.length > 1) {
                            inisial += namaParts[1].charAt(0).toUpperCase();
                        }
                        imgHtml = `<div class="rounded-circle shadow border border-4 border-white mb-3 mx-auto bg-primary text-white d-flex align-items-center justify-content-center fw-bold" style="width: 110px; height: 110px; font-size: 42px;">${inisial}</div>`;
                    }

                    let statusBadge = 'bg-secondary';
                    let statusText = 'Mencari Kerja';
                    if (s.status_alumni === 'kuliah') { statusBadge = 'bg-primary'; statusText = 'Kuliah / Studi Lanjut'; }
                    else if (s.status_alumni === 'kerja') { statusBadge = 'bg-success'; statusText = 'Bekerja / Karyawan'; }
                    else if (s.status_alumni === 'wirausaha') { statusBadge = 'bg-warning text-dark'; statusText = 'Berwirausaha / Bisnis'; }

                    let contactHtml = '';
                    if (s.no_hp || s.email || s.domisili || s.linkedin || s.instagram) {
                        contactHtml += '<div class="p-3 bg-light rounded-4 mb-3"><h6 class="fw-bold small text-muted text-uppercase mb-2">Kontak & Media Sosial</h6><div class="d-flex flex-wrap gap-2 align-items-center">';
                        if (s.no_hp) {
                            const cleanPhone = s.no_hp.replace(/[^0-9]/g, '');
                            const waPhone = cleanPhone.startsWith('0') ? '62' + cleanPhone.substring(1) : cleanPhone;
                            contactHtml += `<a href="https://wa.me/${waPhone}" target="_blank" class="btn btn-sm btn-success rounded-pill px-3 fw-bold"><i class="bi bi-whatsapp me-1"></i> WhatsApp</a>`;
                        }
                        if (s.email) {
                            contactHtml += `<a href="mailto:${s.email}" class="btn btn-sm btn-outline-primary rounded-pill px-3"><i class="bi bi-envelope me-1"></i> ${s.email}</a>`;
                        }
                        if (s.domisili) {
                            contactHtml += `<span class="badge bg-white text-dark border rounded-pill px-3 py-2 fw-semibold"><i class="bi bi-pin-map-fill text-danger me-1"></i> ${s.domisili}</span>`;
                        }
                        if (s.linkedin) {
                            const lkUrl = s.linkedin.startsWith('http') ? s.linkedin : 'https://' + s.linkedin;
                            contactHtml += `<a href="${lkUrl}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill px-3"><i class="bi bi-linkedin text-primary me-1"></i> LinkedIn</a>`;
                        }
                        if (s.instagram) {
                            const igUser = s.instagram.replace('@', '');
                            contactHtml += `<a href="https://instagram.com/${igUser}" target="_blank" class="btn btn-sm btn-outline-danger rounded-pill px-3"><i class="bi bi-instagram me-1"></i> @${igUser}</a>`;
                        }
                        contactHtml += '</div></div>';
                    }

                    let ownActionHtml = '';
                    if (s.is_own_profile) {
                        ownActionHtml = `
                            <button type="button" class="btn btn-warning fw-bold text-dark rounded-pill w-100 py-2 mt-2 shadow-sm btn-edit-alumni-logged" data-nim="${s.nim}">
                                <i class="bi bi-pencil-square me-1"></i> Edit Profil Saya
                            </button>
                        `;
                    }

                    const content = `
                        <div class="bg-light p-4 text-center border-bottom">
                            ${imgHtml}
                            <h5 class="fw-bold text-dark mb-1">${s.nama}</h5>
                            <span class="badge bg-primary bg-opacity-10 text-primary border rounded-pill px-3 py-1 mb-2">NIS: ${s.nim}</span>
                        </div>
                        <div class="p-4">
                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <div class="p-3 bg-light rounded-4 h-100">
                                        <small class="text-muted d-block mb-1">Status Karir</small>
                                        <span class="badge ${statusBadge} rounded-pill px-3 py-1">${statusText}</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-3 bg-light rounded-4 h-100">
                                        <small class="text-muted d-block mb-1">Tahun Kelulusan</small>
                                        <span class="fw-bold text-dark fs-6">${s.tahun_lulus_calc || '-'}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="p-3 bg-light rounded-4 mb-3">
                                <small class="text-muted d-block mb-1">Instansi / Kampus / Pekerjaan</small>
                                <span class="fw-bold text-dark">${s.detail_alumni || 'Belum mencantumkan detail'}</span>
                            </div>
                            <div class="p-3 bg-light rounded-4 mb-3">
                                <small class="text-muted d-block mb-1">Rombongan Belajar Terakhir</small>
                                <span class="fw-bold text-dark">${s.rombel_nama || '-'}</span>
                            </div>
                            ${contactHtml}
                            ${ownActionHtml}
                        </div>
                    `;
                    $('#modal-body-detail').html(content);
                } else {
                    $('#modal-body-detail').html(`<div class="alert alert-danger m-4">${res.message}</div>`);
                }
            },
            error: function() {
                $('#modal-body-detail').html('<div class="alert alert-danger m-4">Gagal memuat detail data alumni.</div>');
            }
        });
    });

    // Klik Edit di baris tabel oleh pengunjung ("Saya Alumni Ini")
    $(document).on('click', '.btn-login-to-edit', function() {
        const nim = $(this).data('nim');
        const nama = $(this).data('nama');
        
        $('#login_nis').val(nim);
        $('#tgl_nis').val(nim);
        $('#tgl_nama').val(nama);

        const modal = new bootstrap.Modal(document.getElementById('modalLoginAlumni'));
        modal.show();
        setTimeout(() => { $('#login_password').focus(); }, 400);
    });

    // Klik "Edit Profil Saya" oleh alumni yang sedang login
    $(document).on('click', '.btn-edit-alumni-logged', function() {
        const detailModal = bootstrap.Modal.getInstance(document.getElementById('modalDetailAlumni'));
        if (detailModal) detailModal.hide();

        Swal.fire({
            title: 'Memuat Profil Anda...',
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading(); }
        });

        $.ajax({
            url: '<?= base_url("web/alumni_get_my_profile") ?>',
            type: 'GET',
            dataType: 'json',
            success: function(res) {
                Swal.close();
                if (res.success) {
                    populateEditModal(res.data);
                    const editModal = new bootstrap.Modal(document.getElementById('modalEditProfilAlumni'));
                    editModal.show();
                } else {
                    Swal.fire({
                        icon: 'info',
                        title: 'Sesi Telah Berakhir',
                        text: 'Silakan verifikasi ulang akun alumni Anda.',
                        confirmButtonColor: '#002366'
                    }).then(() => {
                        const loginModal = new bootstrap.Modal(document.getElementById('modalLoginAlumni'));
                        loginModal.show();
                    });
                }
            },
            error: function() {
                Swal.fire('Error', 'Gagal memuat profil alumni dari server.', 'error');
            }
        });
    });

    // Submit Login Mode 1: NIS & Password/PIN
    $('#formLoginAlumniPassword').on('submit', function(e) {
        e.preventDefault();
        $('#spinnerLoginPwd').removeClass('d-none');
        $('#btnSubmitLoginPwd').prop('disabled', true);

        const formData = $(this).serialize();

        $.ajax({
            url: '<?= base_url("web/alumni_login") ?>',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(res) {
                $('#spinnerLoginPwd').addClass('d-none');
                $('#btnSubmitLoginPwd').prop('disabled', false);

                if (res.success) {
                    const loginModal = bootstrap.Modal.getInstance(document.getElementById('modalLoginAlumni'));
                    if (loginModal) loginModal.hide();

                    Swal.fire({
                        icon: 'success',
                        title: 'Login Berhasil!',
                        text: res.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        populateEditModal(res.data);
                        const editModal = new bootstrap.Modal(document.getElementById('modalEditProfilAlumni'));
                        editModal.show();
                        table.ajax.reload(null, false);
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Login Gagal',
                        text: res.message,
                        confirmButtonColor: '#002366'
                    });
                }
            },
            error: function() {
                $('#spinnerLoginPwd').addClass('d-none');
                $('#btnSubmitLoginPwd').prop('disabled', false);
                Swal.fire('Error', 'Terjadi kesalahan sistem saat menghubungi server.', 'error');
            }
        });
    });

    // Submit Login Mode 2: Verifikasi Tanggal Lahir
    $('#formLoginAlumniTgl').on('submit', function(e) {
        e.preventDefault();
        $('#spinnerLoginTgl').removeClass('d-none');
        $('#btnSubmitLoginTgl').prop('disabled', true);

        const formData = $(this).serialize();

        $.ajax({
            url: '<?= base_url("web/alumni_login") ?>',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(res) {
                $('#spinnerLoginTgl').addClass('d-none');
                $('#btnSubmitLoginTgl').prop('disabled', false);

                if (res.success) {
                    const loginModal = bootstrap.Modal.getInstance(document.getElementById('modalLoginAlumni'));
                    if (loginModal) loginModal.hide();

                    Swal.fire({
                        icon: 'success',
                        title: 'Verifikasi Berhasil!',
                        text: res.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        populateEditModal(res.data);
                        const editModal = new bootstrap.Modal(document.getElementById('modalEditProfilAlumni'));
                        editModal.show();
                        table.ajax.reload(null, false);
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Verifikasi Gagal',
                        text: res.message,
                        confirmButtonColor: '#002366'
                    });
                }
            },
            error: function() {
                $('#spinnerLoginTgl').addClass('d-none');
                $('#btnSubmitLoginTgl').prop('disabled', false);
                Swal.fire('Error', 'Terjadi kesalahan sistem saat menghubungi server.', 'error');
            }
        });
    });

    // Submit Form Edit Profil Alumni Mandiri (dengan upload foto)
    $('#formEditProfilAlumni').on('submit', function(e) {
        e.preventDefault();
        
        const pwd = $('#edit_new_password').val().trim();
        const confPwd = $('#edit_confirm_password').val().trim();
        if (pwd !== '' && pwd !== confPwd) {
            Swal.fire('Password Tidak Cocok', 'Konfirmasi kata sandi baru tidak cocok.', 'warning');
            return;
        }

        $('#spinnerEditProfil').removeClass('d-none');
        $('#btnSubmitEditProfil').prop('disabled', true);

        const formData = new FormData(this);

        $.ajax({
            url: '<?= base_url("web/alumni_update_profile") ?>',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(res) {
                $('#spinnerEditProfil').addClass('d-none');
                $('#btnSubmitEditProfil').prop('disabled', false);

                if (res.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Profil Berhasil Diperbarui!',
                        text: res.message,
                        confirmButtonColor: '#002366'
                    }).then(() => {
                        const editModal = bootstrap.Modal.getInstance(document.getElementById('modalEditProfilAlumni'));
                        if (editModal) editModal.hide();
                        // Refresh halaman agar state hero update atau reload table
                        window.location.reload();
                    });
                } else {
                    Swal.fire('Gagal Menyimpan', res.message, 'error');
                }
            },
            error: function(xhr, status, error) {
                $('#spinnerEditProfil').addClass('d-none');
                $('#btnSubmitEditProfil').prop('disabled', false);
                let msg = 'Terjadi kesalahan saat menyimpan perubahan profil.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                } else if (xhr.responseText) {
                    try {
                        const parsed = JSON.parse(xhr.responseText);
                        if (parsed.message) msg = parsed.message;
                    } catch(e) {}
                }
                Swal.fire('Gagal Menyimpan', msg, 'error');
            }
        });
    });

    // Logout Alumni
    $('#btnLogoutAlumni').on('click', function() {
        Swal.fire({
            title: 'Keluar Mode Alumni?',
            text: 'Anda akan keluar dari sesi edit profil alumni.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#002366',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Keluar',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '<?= base_url("web/alumni_logout") ?>',
                    type: 'GET',
                    dataType: 'json',
                    success: function() {
                        window.location.reload();
                    },
                    error: function() {
                        window.location.reload();
                    }
                });
            }
        });
    });

    // Form Tracer Study - Step 1: Verifikasi Identitas
    $('#formVerifikasiTracer').on('submit', function(e) {
        e.preventDefault();
        $('#spinnerVerif').removeClass('d-none');
        $('#btnSubmitVerifikasi').prop('disabled', true);

        const formData = $(this).serialize();

        $.ajax({
            url: '<?= base_url("web/verifikasi_tracer") ?>',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(res) {
                $('#spinnerVerif').addClass('d-none');
                $('#btnSubmitVerifikasi').prop('disabled', false);

                if (res.success) {
                    const data = res.data;
                    $('#save_nim').val(data.nim);
                    $('#verif_nama').text(data.nama);
                    $('#verif_nis').text(data.nim);

                    const initial = data.nama.substring(0, 2).toUpperCase();
                    $('#verif_initial').text(initial);

                    $('#save_status').val(data.status_alumni || 'kuliah').trigger('change');
                    $('#save_detail').val(data.detail_alumni || '');

                    $('#tracer-step-1').addClass('d-none');
                    $('#tracer-step-2').removeClass('d-none');
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Verifikasi Gagal',
                        text: res.message,
                        confirmButtonColor: '#002366'
                    });
                }
            },
            error: function() {
                $('#spinnerVerif').addClass('d-none');
                $('#btnSubmitVerifikasi').prop('disabled', false);
                Swal.fire('Error', 'Terjadi kesalahan pada server saat verifikasi.', 'error');
            }
        });
    });

    // Form Tracer Study - Step 2: Simpan Data Karir
    $('#formSimpanTracer').on('submit', function(e) {
        e.preventDefault();
        $('#spinnerTracer').removeClass('d-none');
        $('#btnSubmitTracer').prop('disabled', true);

        const formData = $(this).serialize();

        $.ajax({
            url: '<?= base_url("web/simpan_tracer_mandiri") ?>',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(res) {
                $('#spinnerTracer').addClass('d-none');
                $('#btnSubmitTracer').prop('disabled', false);

                if (res.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: res.message,
                        confirmButtonColor: '#002366'
                    }).then(() => {
                        const modal = bootstrap.Modal.getInstance(document.getElementById('modalTracerStudy'));
                        if (modal) modal.hide();
                        // Reset form
                        $('#tracer-step-2').addClass('d-none');
                        $('#tracer-step-1').removeClass('d-none');
                        $('#formVerifikasiTracer')[0].reset();
                        $('#formSimpanTracer')[0].reset();
                        table.ajax.reload(null, false);
                    });
                } else {
                    Swal.fire('Gagal', res.message, 'error');
                }
            },
            error: function() {
                $('#spinnerTracer').addClass('d-none');
                $('#btnSubmitTracer').prop('disabled', false);
                Swal.fire('Error', 'Gagal menyimpan data ke server.', 'error');
            }
        });
    });

    // Form Pendaftaran Alumni Baru
    $('#formDaftarAlumni').on('submit', function(e) {
        e.preventDefault();
        $('#spinnerDaftar').removeClass('d-none');
        $('#btnSubmitDaftar').prop('disabled', true);

        const formData = $(this).serialize();

        $.ajax({
            url: '<?= base_url("web/daftar_alumni_baru") ?>',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(res) {
                $('#spinnerDaftar').addClass('d-none');
                $('#btnSubmitDaftar').prop('disabled', false);

                if (res.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil Terdaftar!',
                        text: res.message,
                        confirmButtonColor: '#002366'
                    }).then(() => {
                        const modal = bootstrap.Modal.getInstance(document.getElementById('modalTambahAlumni'));
                        if (modal) modal.hide();
                        $('#formDaftarAlumni')[0].reset();
                        table.ajax.reload(null, false);
                    });
                } else {
                    Swal.fire('Gagal', res.message, 'error');
                }
            },
            error: function() {
                $('#spinnerDaftar').addClass('d-none');
                $('#btnSubmitDaftar').prop('disabled', false);
                Swal.fire('Error', 'Terjadi kesalahan sistem saat mendaftar.', 'error');
            }
        });
    });
});
</script>
