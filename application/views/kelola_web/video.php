<div class="content-wrapper p-3 p-md-4">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="<?= base_url('home') ?>" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('kelola_web') ?>" class="text-decoration-none">Manajemen Web</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Video YouTube</li>
                </ol>
            </nav>
            <h3 class="fw-bold text-dark mb-0"><i class="bi bi-youtube text-danger me-2"></i> Kelola Video YouTube Website</h3>
            <p class="text-muted small mb-0">Embed tayangan video dokumentasi dan profil sekolah dari YouTube.</p>
        </div>
        <button type="button" class="btn btn-dark fw-bold rounded-pill px-4 btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahVideo">
            <i class="bi bi-plus-lg me-1"></i> Tambah Video YouTube
        </button>
    </div>

    <!-- Alert -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm d-flex align-items-center mb-4" role="alert">
            <i class="bi bi-check-circle-fill fs-5 me-2"></i>
            <div><?= $this->session->flashdata('success') ?></div>
            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card border-0 rounded-4 shadow-sm p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr class="small text-muted">
                        <th style="width: 140px;">Video Player</th>
                        <th>Judul Video</th>
                        <th>URL / ID YouTube</th>
                        <th>Urutan</th>
                        <th>Status</th>
                        <th class="text-end" style="width: 100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($video_list)): ?>
                        <?php foreach ($video_list as $v): ?>
                            <tr>
                                <td>
                                    <div class="rounded-3 overflow-hidden shadow-sm" style="width: 120px; height: 68px;">
                                        <iframe src="https://www.youtube.com/embed/<?= htmlspecialchars($v->youtube_id) ?>" width="100%" height="100%" frameborder="0" allowfullscreen></iframe>
                                    </div>
                                </td>
                                <td class="fw-bold text-dark"><?= htmlspecialchars($v->judul) ?></td>
                                <td><code class="small"><?= htmlspecialchars($v->youtube_url) ?></code></td>
                                <td class="small fw-bold">#<?= $v->urutan ?></td>
                                <td>
                                    <span class="badge <?= ($v->status == 'aktif') ? 'bg-success' : 'bg-secondary' ?> rounded-pill">
                                        <?= ucfirst($v->status) ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="<?= base_url('kelola_web/hapus_video/' . $v->id) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus video ini?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="text-center text-muted p-4">Belum ada video terdaftar.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Video -->
<div class="modal fade" id="modalTambahVideo" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold text-primary"><i class="bi bi-play-btn me-2"></i> Tambah Video YouTube</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('kelola_web/simpan_video') ?>" method="POST">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Judul Video</label>
                        <input type="text" name="judul" class="form-control rounded-3" placeholder="Contoh: Upacara Peringatan HARDIKNAS SMAN 4" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">URL Lengkap / ID YouTube</label>
                        <input type="text" name="youtube_url" class="form-control rounded-3" placeholder="https://www.youtube.com/watch?v=AOp3-qDVZA0" required>
                        <small class="text-muted" style="font-size: 0.72rem;">Bisa memasukkan link youtube biasa, link pendek youtu.be, atau ID 11 karakter.</small>
                    </div>
                    <div class="row g-2 mb-0">
                        <div class="col-6">
                            <label class="form-label small fw-bold">No. Urut</label>
                            <input type="number" name="urutan" class="form-control form-control-sm" value="<?= count($video_list) + 1 ?>">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Status</label>
                            <select name="status" class="form-select form-select-sm">
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top p-3">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger fw-bold rounded-pill px-4">Simpan Video</button>
                </div>
            </form>
        </div>
    </div>
</div>
