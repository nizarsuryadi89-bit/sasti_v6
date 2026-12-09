<div class="container-fluid px-3 px-md-4 py-4">
    <?php $this->load->view('kurikulum/header_context'); ?>

    <!-- Flashdata Alerts -->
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

    <!-- Header Pengumuman -->
    <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
        <div class="card-body p-3 p-md-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <h5 class="fw-bold text-dark mb-1 outfit">
                        <i class="bi bi-megaphone-fill text-danger me-2"></i> Pengumuman & Agenda Kurikulum
                    </h5>
                    <p class="text-muted small mb-0">Informasi resmi seputar asesmen, jadwal evaluasi, pembagian rapor, dan kegiatan akademik SMAN 4 Tasikmalaya.</p>
                </div>
                <?php if (!empty($is_kurikulum)): ?>
                    <button type="button" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahPengumuman">
                        <i class="bi bi-plus-circle me-1"></i> Terbitkan Pengumuman Baru
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- DAFTAR PENGUMUMAN -->
    <?php if (empty($pengumuman_list)): ?>
        <div class="card border-0 shadow-sm rounded-4 bg-white p-5 text-center">
            <div class="rounded-circle bg-light d-inline-flex p-3 mb-3 text-muted">
                <i class="bi bi-bell-slash fs-1"></i>
            </div>
            <h6 class="fw-bold text-dark">Belum Ada Pengumuman Kurikulum</h6>
            <p class="text-muted small mb-0">Semua pengumuman kurikulum aktif akan dipublikasikan pada halaman ini.</p>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($pengumuman_list as $p): ?>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 bg-white h-100 hover-shadow transition-all" style="border-left: 4px solid #ef4444 !important;">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-danger-subtle text-danger rounded-pill px-2.5 py-1 fw-bold small">
                                    <i class="bi bi-tag-fill me-1"></i> <?= strtoupper($p['tipe']) ?>
                                </span>
                                <small class="text-muted">
                                    <i class="bi bi-clock me-1"></i> <?= date('d M Y H:i', strtotime($p['created_at'])) ?>
                                </small>
                            </div>
                            <h5 class="fw-bold text-dark mb-2 outfit"><?= htmlspecialchars($p['judul']) ?></h5>
                            <div class="text-secondary small mb-3" style="line-height: 1.6;">
                                <?= nl2br($p['isi']) ?>
                            </div>
                            <div class="pt-2 border-top d-flex justify-content-between align-items-center text-muted small">
                                <span><i class="bi bi-person me-1"></i> <?= htmlspecialchars($p['created_by'] ?: 'Tim Kurikulum') ?></span>
                                <span class="badge bg-light text-secondary border">Target: <?= htmlspecialchars($p['target_level'] ?: 'Semua') ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Modal Tambah Pengumuman (Kurikulum / Admin) -->
<?php if (!empty($is_kurikulum)): ?>
    <div class="modal fade" id="modalTambahPengumuman" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <form method="POST" action="<?= base_url('kurikulum/simpan_pengumuman') ?>">
                    <div class="modal-header border-0 p-4 pb-0">
                        <h5 class="modal-title fw-bold text-dark outfit">
                            <i class="bi bi-megaphone-fill text-danger me-2"></i> Terbitkan Pengumuman Kurikulum
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Judul Pengumuman <span class="text-danger">*</span></label>
                            <input type="text" name="judul" class="form-control rounded-pill" placeholder="Contoh: Jadwal Penilaian Sumatif Akhir Semester (PSAS) Ganjil" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Sasaran Target</label>
                            <select name="target_level" class="form-select rounded-pill">
                                <option value="guru">Dewan Guru Saja</option>
                                <option value="semua">Seluruh Warga Sekolah (Guru & Siswa)</option>
                                <option value="siswa">Peserta Didik Saja</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Isi Pengumuman <span class="text-danger">*</span></label>
                            <textarea name="isi" rows="5" class="form-control rounded-4" placeholder="Tuliskan isi pengumuman lengkap..." required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-4 pt-0">
                        <button type="button" class="btn btn-light rounded-pill px-4 fw-semibold" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                            <i class="bi bi-send-fill me-1"></i> Publikasikan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>
