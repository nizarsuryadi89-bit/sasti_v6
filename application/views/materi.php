<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap');

    :root {
        --p-primary: #4f46e5;
        --p-primary-soft: #eef2ff;
        --p-success: #10b981;
        --p-success-soft: #ecfdf5;
        --p-danger: #ef4444;
        --p-danger-soft: #fef2f2;
        --p-warning: #f59e0b;
        --p-warning-soft: #fffbeb;
        --p-info: #0ea5e9;
        --p-info-soft: #f0f9ff;
        --p-dark: #0f172a;
        --p-gray: #64748b;
        --p-border: #e2e8f0;
        --glass: rgba(255, 255, 255, 0.7);
        --card-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.04), 0 8px 10px -6px rgba(0, 0, 0, 0.04);
        --card-hover-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }

    .pengguna-body {
        background: #f8fafc;
        min-height: 100vh;
        padding: 2rem;
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: var(--p-dark);
    }
.p-card {
        background: white;
        border-radius: 24px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        box-shadow: var(--card-shadow);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }

    .p-card:hover {
        transform: translateY(-8px);
        box-shadow: var(--card-hover-shadow);
    }

    .stat-pill {
        display: flex;
        align-items: center;
        padding: 1.75rem;
        gap: 1.5rem;
        height: 100%;
    }

    .stat-icon-wrapper {
        width: 64px;
        height: 64px;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        flex-shrink: 0;
        transition: 0.3s;
    }

    .p-card:hover .stat-icon-wrapper {
        transform: scale(1.1) rotate(-5deg);
    }

    .btn-premium {
        border-radius: 16px;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        border: none;
        font-size: 0.95rem;
    }

    .btn-premium-light {
        background: rgba(255, 255, 255, 0.15);
        color: white;
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .btn-premium-light:hover {
        background: rgba(255, 255, 255, 0.25);
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 8px 20px -5px rgba(0, 0, 0, 0.2);
    }

    .materi-card-inner {
        padding: 1.75rem;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .materi-icon-box {
        width: 52px;
        height: 52px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        transition: 0.3s;
    }

    .materi-description-preview {
        color: var(--p-gray);
        font-size: 0.9rem;
        line-height: 1.6;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        margin-bottom: 1.5rem;
        min-height: 4.8rem;
    }

    .badge-soft {
        padding: 0.5rem 0.85rem;
        border-radius: 10px;
        font-weight: 600;
        letter-spacing: -0.01em;
    }

    .badge-soft-primary {
        background: var(--p-primary-soft);
        color: var(--p-primary);
    }

    .badge-soft-info {
        background: var(--p-info-soft);
        color: var(--p-info);
    }

    .badge-soft-success {
        background: var(--p-success-soft);
        color: var(--p-success);
    }

    .dropdown-menu {
        border-radius: 18px;
        border: none;
        box-shadow: 0 15px 35px -5px rgba(0, 0, 0, 0.1);
        padding: 0.6rem;
    }

    .dropdown-item {
        border-radius: 12px;
        padding: 0.7rem 1rem;
        font-weight: 500;
        transition: 0.2s;
    }

    .dropdown-item:hover {
        background: var(--p-primary-soft);
        color: var(--p-primary);
    }

    .table thead th {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 1.25rem 1rem;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--p-gray);
        font-weight: 700;
    }

    .table tbody td {
        padding: 1.25rem 1rem;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
    }

    .badge-soft-warning {
        background: var(--p-warning-soft);
        color: var(--p-warning);
    }

    @media (max-width: 768px) {
        .pengguna-body {
            padding: 1rem;
        }
.premium-hero .d-flex {
            flex-direction: column;
        }
    }

    /* Form Styles */
    .form-control-premium {
        background: #f1f5f9;
        border: 2px solid transparent;
        border-radius: 14px;
        padding: 0.8rem 1.2rem;
        transition: 0.3s;
        font-weight: 500;
    }

    .form-control-premium:focus {
        background: white;
        border-color: var(--p-primary);
        box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
    }

    /* CKEditor Custom Styling */
    .ck-editor__content {
        min-height: 200px;
        border-bottom-left-radius: 14px !important;
        border-bottom-right-radius: 14px !important;
    }

    .ck-toolbar {
        border-top-left-radius: 14px !important;
        border-top-right-radius: 14px !important;
    }
</style>

<div class="pengguna-body">
    <!-- Header Section -->
    <?php ob_start(); ?>
<div class="d-flex gap-2 flex-wrap">
            <button class="btn-premium btn-premium-light" data-bs-toggle="modal" data-bs-target="#modalBankMateri">
                <i class="bi bi-collection"></i> Bank
            </button>
            <button class="btn-premium btn-premium-light" data-bs-toggle="modal" data-bs-target="#modalTambahMateri">
                <i class="bi bi-plus-lg"></i> Baru
            </button>
            <a href="<?= base_url('akademik') ?>" class="btn-premium btn-premium-light px-3"><i class="bi bi-arrow-left"></i></a>
        </div>
<?php $actions = ob_get_clean(); ?>
<?php $this->load->view('components/header', [
    'title' => 'Manajemen Materi 📚',
    'subtitle' => '<?= $info[\'mapel\'] ?> - <?= $info[\'rombel\'] ?>',
    'actions' => $actions
]); ?>

    <!-- Statistik Section -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4">
            <div class="p-card stat-pill">
                <div class="stat-icon-wrapper bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-journals"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase extra-small mb-0">TOTAL MATERI</small>
                    <div class="fw-bold fs-4"><?= count($materi) ?> <small class="text-muted fw-normal" style="font-size: 0.7rem;">Items</small></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="p-card stat-pill">
                <div class="stat-icon-wrapper bg-success bg-opacity-10 text-success">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase extra-small mb-0">BANK MATERI</small>
                    <div class="fw-bold fs-4"><?= count($bank_materi) ?> <small class="text-muted fw-normal" style="font-size: 0.7rem;">Ready</small></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4 d-none d-md-flex">
            <div class="p-card stat-pill w-100 bg-white" style="border: 2px dashed #f1f5f9; box-shadow: none;">
                <div class="stat-icon-wrapper bg-info bg-opacity-10 text-info">
                    <i class="bi bi-people"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase extra-small mb-0">TARGET KELAS</small>
                    <div class="fw-bold fs-4"><?= $info['rombel'] ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Table -->
    <div class="p-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4" width="60">No</th>
                        <th>Materi Pelajaran</th>
                        <th class="text-center" width="120">Lampiran</th>
                        <th class="text-center" width="220">Status Respon</th>
                        <th class="text-end pe-4" width="200">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($materi)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="bi bi-journal-x display-4 text-muted opacity-25 mb-3 d-block"></i>
                                <h6 class="text-muted fw-bold">Belum ada materi pelajaran.</h6>
                                <p class="text-muted small">Siapkan bahan ajar terbaik Anda melalui tombol di atas.</p>
                            </td>
                        </tr>
                    <?php else: 
                        $no = 1;
                        foreach ($materi as $m): ?>
                        <tr>
                            <td class="ps-4 text-center">
                                <span class="fw-bold text-muted"><?= $no++ ?></span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="materi-icon-box <?= $m->file_path ? 'bg-danger bg-opacity-10 text-danger' : 'bg-primary bg-opacity-10 text-primary' ?>" style="width: 40px; height: 40px; font-size: 1.1rem; border-radius: 12px;">
                                        <i class="bi bi-file-earmark-<?= $m->file_path ? 'pdf' : 'text' ?>"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark mb-1 d-flex align-items-center flex-wrap gap-2">
                                            <span><?= htmlspecialchars($m->judul) ?></span>
                                            <?php if (isset($m->status) && $m->status == 0): ?>
                                                <span class="badge bg-warning text-white py-1 px-2" style="font-size: 0.6rem; border-radius: 6px;">Draft (Nonaktif)</span>
                                            <?php else: ?>
                                                <span class="badge bg-success text-white py-1 px-2" style="font-size: 0.6rem; border-radius: 6px;">Aktif</span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="d-flex flex-wrap gap-1 align-items-center">
                                            <?php if ($m->kd): ?>
                                                <span class="badge badge-soft badge-soft-primary" style="font-size: 0.65rem;" title="CP: <?= htmlspecialchars($m->kd) ?>">CP: <?= mb_strimwidth(htmlspecialchars($m->kd), 0, 20, '..') ?></span>
                                            <?php endif; ?>
                                            <?php if ($m->tp): ?>
                                                <span class="badge badge-soft badge-soft-info" style="font-size: 0.65rem;" title="TP: <?= htmlspecialchars($m->tp) ?>">TP: <?= mb_strimwidth(htmlspecialchars($m->tp), 0, 20, '..') ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <?php if ($m->file_path): ?>
                                        <a href="<?= base_url('assets/materi/' . $m->file_path) ?>" target="_blank" class="btn btn-sm btn-outline-danger rounded-circle p-0 d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px;" title="Unduh/Lihat PDF">
                                            <i class="bi bi-file-earmark-pdf"></i>
                                        </a>
                                    <?php endif; ?>
                                    <?php if ($m->link_video): ?>
                                        <a href="<?= $m->link_video ?>" target="_blank" class="btn btn-sm btn-outline-info rounded-circle p-0 d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px;" title="Tonton Video">
                                            <i class="bi bi-play-circle"></i>
                                        </a>
                                    <?php endif; ?>
                                    <?php if (!$m->file_path && !$m->link_video): ?>
                                        <span class="text-muted small">-</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center align-items-center gap-2">
                                    <span class="badge badge-soft badge-soft-success py-1.5 px-2.5" style="font-size: 0.75rem;" title="Siswa yang sudah merespon">
                                        <i class="bi bi-chat-left-check-fill me-1"></i> Respon: <strong class="text-dark"><?= $m->total_respon ?></strong> / <?= $total_siswa ?>
                                    </span>
                                    <?php 
                                        $belum_respon = max(0, $total_siswa - $m->total_respon);
                                    ?>
                                    <?php if ($belum_respon > 0): ?>
                                    <button type="button"
                                        class="badge badge-soft badge-soft-warning py-1.5 px-2.5 border-0 btn-belum-respon"
                                        style="font-size: 0.75rem; cursor: pointer;"
                                        title="Klik untuk lihat siapa saja yang belum merespon"
                                        onclick="lihatBelumRespon(<?= $m->id ?>, '<?= htmlspecialchars($m->judul, ENT_QUOTES) ?>')"
                                        data-bs-toggle="modal" data-bs-target="#modalBelumRespon">
                                        <i class="bi bi-clock-history me-1"></i> Belum: <strong class="text-warning"><?= $belum_respon ?></strong>
                                    </button>
                                    <?php else: ?>
                                    <span class="badge badge-soft badge-soft-success py-1.5 px-2.5" style="font-size: 0.75rem;" title="Semua sudah merespon">
                                        <i class="bi bi-check-circle-fill me-1"></i> Semua Merespon
                                    </span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-flex align-items-center justify-content-end gap-2">
                                    <a href="<?= base_url('akademik/respon_materi/' . $m->id) ?>" class="btn btn-sm btn-dark rounded-pill fw-bold px-3">
                                        <i class="bi bi-chat-left-dots me-1"></i> Respon
                                    </a>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-secondary rounded-pill p-0 d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;" data-bs-toggle="dropdown">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-4 p-2" style="font-size: 0.8rem;">
                                            <li><a class="dropdown-item py-2" href="javascript:void(0)" onclick='editMateri(<?= htmlspecialchars(json_encode($m), ENT_QUOTES, "UTF-8") ?>)'><i class="bi bi-pencil-square me-2 text-primary"></i> Edit</a></li>
                                            <li>
                                                <a class="dropdown-item py-2" href="<?= base_url('akademik/toggle_materi_status/' . $m->id) ?>">
                                                    <?php if (isset($m->status) && $m->status == 0): ?>
                                                        <i class="bi bi-eye me-2 text-success"></i> Aktifkan
                                                    <?php else: ?>
                                                        <i class="bi bi-eye-slash me-2 text-warning"></i> Nonaktifkan
                                                    <?php endif; ?>
                                                </a>
                                            </li>
                                            <li><a class="dropdown-item py-2 text-danger" href="<?= base_url('akademik/delete_materi/' . $m->id) ?>" onclick="return confirm('Hapus materi ini?')"><i class="bi bi-trash3 me-2"></i> Hapus</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Materi -->
<div class="modal fade" id="modalTambahMateri" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 30px;">
            <form action="<?= base_url('akademik/simpan_materi') ?>" method="post" enctype="multipart/form-data">
                <div class="modal-header border-0 px-4 py-4 bg-primary text-white"
                    style="border-radius: 30px 30px 0 0;">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-white bg-opacity-20 rounded-4 p-3 shadow-sm">
                            <i class="bi bi-cloud-arrow-up fs-3"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold mb-0">Publikasikan Materi</h5>
                            <p class="mb-0 small text-white-50">Tambahkan materi instruksional untuk siswa</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 p-md-5">
                    <input type="hidden" name="jadwal_id" value="<?= $jadwal->id ?>">
                    <div class="row g-4">
                        <div class="col-12">
                            <label class="form-label fw-bold text-muted small text-uppercase">Judul Materi
                                Pelajaran</label>
                            <input type="text" name="judul" class="form-control form-control-premium" required
                                placeholder="Contoh: Pengenalan Dasar Cloud Computing">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold text-muted small text-uppercase">Isi Materi /
                                Petunjuk</label>
                            <textarea name="deskripsi" id="editor_tambah" class="form-control" rows="5"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small text-uppercase">Capaian Pembelajaran
                                (CP)</label>
                            <input type="text" name="kd" list="list_cp" class="form-control form-control-premium"
                                placeholder="Pilih atau ketik CP...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small text-uppercase">Tujuan Pelajaran
                                (TP)</label>
                            <input type="text" name="tp" list="list_tp" class="form-control form-control-premium"
                                placeholder="Pilih atau ketik TP...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small text-uppercase">Dokumen PDF/E-Book</label>
                            <input type="file" name="file_materi" class="form-control form-control-premium"
                                accept=".pdf,.doc,.docx,.ppt,.pptx,.zip">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small text-uppercase">Link Video
                                Tambahan</label>
                            <input type="url" name="link_video" class="form-control form-control-premium"
                                placeholder="https://youtube.com/...">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 bg-light bg-opacity-50" style="border-radius: 0 0 30px 30px;">
                    <button type="button" class="btn btn-light rounded-pill px-4 py-2"
                        data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 fw-bold shadow-sm">
                        <i class="bi bi-check2-circle me-2"></i> Publikasi Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Materi -->
<div class="modal fade" id="modalEditMateri" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 30px;">
            <form action="<?= base_url('akademik/update_materi') ?>" method="post" enctype="multipart/form-data">
                <div class="modal-header border-0 px-4 py-4 bg-dark text-white" style="border-radius: 30px 30px 0 0;">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-white bg-opacity-20 rounded-4 p-3 shadow-sm">
                            <i class="bi bi-pencil-square fs-3"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold mb-0">Sesuaikan Materi</h5>
                            <p class="mb-0 small text-white-50">Perbarui konten materi ini</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 p-md-5">
                    <input type="hidden" name="id" id="edit_id">
                    <input type="hidden" name="jadwal_id" value="<?= $jadwal->id ?>">
                    <div class="row g-4">
                        <div class="col-12">
                            <label class="form-label fw-bold text-muted small text-uppercase">Judul Materi</label>
                            <input type="text" name="judul" id="edit_judul" class="form-control form-control-premium"
                                required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold text-muted small text-uppercase">Isi Materi</label>
                            <textarea name="deskripsi" id="edit_deskripsi" class="form-control" rows="5"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small text-uppercase">CP (Capaian)</label>
                            <input type="text" name="kd" id="edit_kd" list="list_cp"
                                class="form-control form-control-premium">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small text-uppercase">TP (Tujuan)</label>
                            <input type="text" name="tp" id="edit_tp" list="list_tp"
                                class="form-control form-control-premium">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small text-uppercase">Ganti Berkas
                                Materi</label>
                            <input type="file" name="file_materi" class="form-control form-control-premium"
                                accept=".pdf,.doc,.docx,.ppt,.pptx,.zip">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small text-uppercase">Tautan Video</label>
                            <input type="url" name="link_video" id="edit_link_video"
                                class="form-control form-control-premium">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 bg-light" style="border-radius: 0 0 30px 30px;">
                    <button type="button" class="btn btn-light rounded-pill px-4 py-2"
                        data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-dark rounded-pill px-5 py-2 fw-bold shadow-sm">
                        <i class="bi bi-save2 me-2"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Bank Materi -->
<div class="modal fade" id="modalBankMateri" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 30px;">
            <div class="modal-header border-0 px-4 py-4 bg-info text-white" style="border-radius: 30px 30px 0 0;">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-white bg-opacity-20 rounded-4 p-3 shadow-sm">
                        <i class="bi bi-intersect fs-3"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0">Koleksi Materi Guru</h5>
                        <p class="mb-0 small text-white-50">Impor materi dari rombel Anda yang lain</p>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 p-md-5">
                <form action="<?= base_url('akademik/impor_materi') ?>" method="post">
                    <input type="hidden" name="jadwal_id" value="<?= $jadwal->id ?>">

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-list-ul me-2"></i> Daftar Materi Tersedia
                        </h6>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                            <i class="bi bi-download me-2"></i> Impor Terpilih
                        </button>
                    </div>

                    <div class="table-responsive" style="max-height: 400px;">
                        <table class="table table-hover align-middle">
                            <thead class="sticky-top bg-white shadow-sm" style="z-index: 1;">
                                <tr class="extra-small fw-bold text-muted text-uppercase">
                                    <th width="50" class="text-center pt-3 pb-3">
                                        <div class="form-check d-flex justify-content-center">
                                            <input type="checkbox" id="checkAllMateri" class="form-check-input"
                                                style="width: 20px; height: 20px;">
                                        </div>
                                    </th>
                                    <th class="pt-3 pb-3">Materi & Deskripsi</th>
                                    <th width="140" class="text-center pt-3 pb-3">Rombel Asal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($bank_materi)): ?>
                                    <tr>
                                        <td colspan="3" class="text-center py-5">
                                            <div class="opacity-25 mb-3"><i class="bi bi-inbox display-4"></i></div>
                                            <p class="text-muted fw-medium">Belum ada materi di rombel lain.</p>
                                        </td>
                                    </tr>
                                <?php else:
                                    foreach ($bank_materi as $bm): ?>
                                        <tr>
                                            <td class="text-center">
                                                <div class="form-check d-flex justify-content-center">
                                                    <input type="checkbox" name="ids[]" value="<?= $bm->id ?>"
                                                        class="form-check-input check-item-materi"
                                                        style="width: 20px; height: 20px;">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="fw-bold text-dark mb-1"><?= htmlspecialchars($bm->judul) ?></div>
                                                <div class="small text-muted text-truncate" style="max-width: 350px;">
                                                    <?php echo strip_tags(stripslashes(htmlspecialchars_decode($bm->deskripsi))); ?>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge badge-soft-info px-3 py-2 rounded-pill">
                                                    <?= $bm->nama_kelas ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<datalist id="list_cp">
    <?php if (!empty($bank_cp)):
        foreach ($bank_cp as $cp): ?>
            <option value="<?= htmlspecialchars($cp->isi) ?>">
            <?php endforeach; endif; ?>
</datalist>

<datalist id="list_tp">
    <?php if (!empty($bank_tp)):
        foreach ($bank_tp as $tp): ?>
            <option value="<?= htmlspecialchars($tp->isi) ?>">
            <?php endforeach; endif; ?>
</datalist>

<script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>
<script>
    let editorTambah, editorEdit;

    ClassicEditor
        .create(document.querySelector('#editor_tambah'), {
            toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', 'insertTable', 'undo', 'redo']
        })
        .then(editor => { editorTambah = editor; })
        .catch(error => { console.error(error); });

    ClassicEditor
        .create(document.querySelector('#edit_deskripsi'), {
            toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', 'insertTable', 'undo', 'redo']
        })
        .then(editor => { editorEdit = editor; })
        .catch(error => { console.error(error); });

    function editMateri(data) {
        $('#edit_id').val(data.id);
        $('#edit_judul').val(data.judul);
        $('#edit_kd').val(data.kd);
        $('#edit_tp').val(data.tp);
        $('#edit_link_video').val(data.link_video);

        if (editorEdit) {
            editorEdit.setData(data.deskripsi || '');
        } else {
            document.querySelector('#edit_deskripsi').value = data.deskripsi || '';
        }

        const modal = new bootstrap.Modal(document.getElementById('modalEditMateri'));
        modal.show();
    }

    // Check All Bank Materi
    document.getElementById('checkAllMateri')?.addEventListener('change', function () {
        const checkboxes = document.querySelectorAll('.check-item-materi');
        checkboxes.forEach(cb => cb.checked = this.checked);
    });

    function updateSkor(responId) {
        const input = document.getElementById('skor_' + responId);
        if (!input) return;

        const skor = input.value;
        const btn = input.nextElementSibling;

        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

        const formData = new FormData();
        formData.append('respon_id', responId);
        formData.append('skor', skor);

        fetch('<?= base_url("akademik/update_skor_materi") ?>', {
            method: 'POST',
            body: formData
        })
            .then(r => r.json())
            .then(res => {
                if (res.status) {
                    btn.className = 'btn btn-success';
                    btn.innerHTML = '<i class="bi bi-check-lg"></i>';
                    setTimeout(() => {
                        btn.className = 'btn btn-primary';
                        btn.disabled = false;
                        btn.innerHTML = '<i class="bi bi-check-lg"></i>';
                    }, 2000);
                } else {
                    alert(res.message);
                    btn.disabled = false;
                    btn.innerHTML = '<i class="bi bi-check-lg"></i>';
                }
            })
            .catch(() => {
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-check-lg"></i>';
            });
    }

    // ===== Modal Belum Respon =====
    function lihatBelumRespon(materiId, judulMateri) {
        const modalTitle = document.getElementById('belumResponTitle');
        const modalBody  = document.getElementById('belumResponBody');
        const modalCount = document.getElementById('belumResponCount');
        const btnPdf     = document.getElementById('btnCetakPdf');

        // Set PDF link
        if (btnPdf) {
            btnPdf.setAttribute('data-print-url', `<?= base_url('akademik/print_belum_respon/') ?>` + materiId);
        }

        modalTitle.textContent = judulMateri;
        modalBody.innerHTML = `
            <div class="text-center py-4">
                <div class="spinner-border text-warning" role="status"></div>
                <p class="mt-2 text-muted small">Memuat data siswa...</p>
            </div>`;
        modalCount.textContent = '';

        fetch(`<?= base_url('akademik/ajax_belum_respon/') ?>` + materiId)
            .then(r => r.json())
            .then(res => {
                if (!res.success) {
                    modalBody.innerHTML = `<div class="alert alert-danger">${res.message}</div>`;
                    return;
                }
                const siswa = res.data;
                modalCount.textContent = siswa.length + ' siswa';

                if (siswa.length === 0) {
                    modalBody.innerHTML = `
                        <div class="text-center py-5">
                            <div class="mb-3" style="font-size:3rem;">🎉</div>
                            <h6 class="fw-bold text-success">Semua Siswa Sudah Merespon!</h6>
                            <p class="text-muted small">Tidak ada siswa yang tertinggal untuk materi ini.</p>
                        </div>`;
                    return;
                }

                let html = '<div class="list-group list-group-flush" id="belumResponList">';
                siswa.forEach((s, idx) => {
                    const inisial = s.nama ? s.nama.charAt(0).toUpperCase() : '?';
                    const colors  = ['#4f46e5','#10b981','#f59e0b','#ef4444','#0ea5e9','#8b5cf6'];
                    const color   = colors[idx % colors.length];
                    html += `
                        <div class="list-group-item list-group-item-action border-0 px-2 py-2 rounded-3 mb-1 d-flex align-items-center gap-3" style="background:#f8fafc;">
                            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white flex-shrink-0"
                                style="width:38px;height:38px;background:${color};font-size:0.85rem;">${inisial}</div>
                            <div class="flex-grow-1">
                                <div class="fw-semibold text-dark" style="font-size:0.88rem;">${s.nama}</div>
                                <div class="text-muted" style="font-size:0.75rem;">NIM: ${s.nim}</div>
                            </div>
                            <span class="badge rounded-pill" style="background:#fff3cd;color:#856404;font-size:0.7rem;">
                                <i class="bi bi-clock-history me-1"></i>Belum
                            </span>
                        </div>`;
                });
                html += '</div>';
                modalBody.innerHTML = html;
            })
            .catch(() => {
                modalBody.innerHTML = `<div class="alert alert-danger">Gagal memuat data. Coba lagi.</div>`;
            });
    }

    // Search filter inside modal
    document.getElementById('belumResponSearch')?.addEventListener('input', function() {
        const q = this.value.toLowerCase();
        document.querySelectorAll('#belumResponList .list-group-item').forEach(item => {
            item.style.display = item.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
    });
</script>

<!-- Modal: Siswa Belum Respon -->
<div class="modal fade" id="modalBelumRespon" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="max-width: 480px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">

            <!-- Header -->
            <div class="modal-header border-0 px-4 py-4" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
                <div class="d-flex align-items-center gap-3 flex-grow-1">
                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                        style="width:46px;height:46px;background:rgba(255,255,255,0.2);font-size:1.4rem;">⏳</div>
                    <div>
                        <h6 class="modal-title fw-bold text-white mb-0">Belum Merespon</h6>
                        <p class="text-white-50 mb-0 small" id="belumResponTitle">—</p>
                    </div>
                </div>
                <span class="badge rounded-pill ms-2 fw-bold" id="belumResponCount"
                    style="background:rgba(255,255,255,0.25);color:#fff;font-size:0.75rem;"></span>
                <button type="button" class="btn-close btn-close-white ms-2" data-bs-dismiss="modal"></button>
            </div>

            <!-- Search -->
            <div class="px-4 py-3 border-bottom" style="background:#fffbeb;">
                <div class="input-group input-group-sm">
                    <span class="input-group-text border-0" style="background:#fef3c7;"><i class="bi bi-search text-warning"></i></span>
                    <input type="text" id="belumResponSearch" class="form-control border-0"
                        placeholder="Cari nama siswa..." style="background:#fef3c7;font-size:0.85rem;">
                </div>
            </div>

            <!-- Body -->
            <div class="modal-body px-4 py-3" id="belumResponBody" style="min-height: 200px; max-height: 420px; overflow-y: auto;">
                <div class="text-center py-4 text-muted">Klik materi untuk memuat data.</div>
            </div>

            <!-- Footer -->
            <div class="modal-footer border-0 px-4 py-3" style="background:#fafafa;">
                <small class="text-muted me-auto"><i class="bi bi-info-circle me-1"></i>Siswa yang belum submit respon sama sekali</small>
                <button id="btnCetakPdf" type="button"
                    class="btn btn-sm fw-bold rounded-pill px-3"
                    style="background:linear-gradient(135deg,#f59e0b,#d97706);color:#fff;border:none;"
                    title="Buka halaman cetak / simpan PDF"
                    onclick="var u=this.getAttribute('data-print-url'); if(u) window.open(u,'_blank');">
                    <i class="bi bi-file-earmark-pdf me-1"></i> Cetak PDF
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">Tutup</button>
            </div>

        </div>
    </div>
</div>