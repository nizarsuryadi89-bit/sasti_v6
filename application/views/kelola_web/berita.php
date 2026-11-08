<div class="content-wrapper p-3 p-md-4">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="<?= base_url('home') ?>" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('kelola_web') ?>" class="text-decoration-none">Manajemen Web</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Berita & Warta</li>
                </ol>
            </nav>
            <h3 class="fw-bold text-dark mb-0"><i class="bi bi-newspaper text-success me-2"></i> Manajemen Berita & Warta Sekolah</h3>
            <p class="text-muted small mb-0">Kelola artikel liputan kegiatan, pengumuman kejuaraan, dan publikasi resmi.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= base_url('kelola_web/komentar') ?>" class="btn btn-outline-primary fw-bold rounded-pill px-3 btn-sm">
                <i class="bi bi-chat-left-quote me-1"></i> Moderasi Komentar
            </a>
            <a href="<?= base_url('kelola_web/tambah_berita') ?>" class="btn btn-success fw-bold rounded-pill px-4 btn-sm">
                <i class="bi bi-plus-lg me-1"></i> Tulis Berita Baru
            </a>
        </div>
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
                        <th style="width: 70px;">Gambar</th>
                        <th>Judul Berita & Slug</th>
                        <th>Kategori</th>
                        <th>Penulis</th>
                        <th>Tanggal</th>
                        <th>Hits</th>
                        <th>Status</th>
                        <th class="text-end" style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($berita_list)): ?>
                        <?php foreach ($berita_list as $b): ?>
                            <tr>
                                <td>
                                    <img src="<?= base_url(!empty($b->gambar) ? $b->gambar : 'assets/web/berita1.jpg') ?>" alt="Thumb" class="rounded-3 shadow-sm" style="width: 60px; height: 45px; object-fit: cover;">
                                </td>
                                <td>
                                    <div class="fw-bold text-dark mb-1" style="max-width: 350px;"><?= htmlspecialchars($b->judul) ?></div>
                                    <code class="small text-muted" style="font-size: 0.72rem;">slug: <?= htmlspecialchars($b->slug) ?></code>
                                </td>
                                <td>
                                    <span class="badge bg-primary bg-opacity-10 text-primary fw-semibold" style="font-size: 0.72rem;">
                                        <?= htmlspecialchars($b->kategori) ?>
                                    </span>
                                </td>
                                <td class="small text-muted"><?= htmlspecialchars($b->penulis) ?></td>
                                <td class="small text-muted"><?= date('d/m/Y', strtotime($b->tanggal)) ?></td>
                                <td class="small text-muted"><i class="bi bi-eye me-1"></i> <?= $b->dibaca ?></td>
                                <td>
                                    <span class="badge <?= ($b->status == 'publish') ? 'bg-success' : 'bg-secondary' ?> rounded-pill" style="font-size: 0.7rem;">
                                        <?= ucfirst($b->status) ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= base_url('web/berita_detail/' . $b->slug) ?>" target="_blank" class="btn btn-outline-secondary" title="Lihat"><i class="bi bi-eye"></i></a>
                                        <a href="<?= base_url('kelola_web/komentar?berita_id=' . $b->id) ?>" class="btn btn-outline-info" title="Moderasi Komentar Artikel"><i class="bi bi-chat-left-text"></i></a>
                                        <a href="<?= base_url('kelola_web/edit_berita/' . $b->id) ?>" class="btn btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                                        <a href="<?= base_url('kelola_web/hapus_berita/' . $b->id) ?>" class="btn btn-outline-danger" onclick="return confirm('Hapus berita ini?')" title="Hapus"><i class="bi bi-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="8" class="text-center text-muted p-4">Belum ada berita terdaftar.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
