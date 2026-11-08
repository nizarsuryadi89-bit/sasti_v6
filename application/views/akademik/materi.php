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

    <!-- Unified Header Component -->
    <?php $this->load->view('components/header', [
        'title' => '<a href="' . base_url('akademik') . '" class="text-white text-decoration-none me-2" title="Kembali"><i class="bi bi-arrow-left"></i></a> Manajemen Materi',
        'subtitle' => htmlspecialchars($info['mapel']) . ' &middot; ' . htmlspecialchars($info['rombel']),
        'actions' => '
            <div class="d-flex align-items-center gap-2 flex-wrap mt-2 mt-md-0">
                <span class="badge rounded-pill text-white fw-bold px-2 py-1" style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); font-size:0.78rem;">
                    <i class="bi bi-journals me-1"></i>' . count($materi) . ' Materi
                </span>
                <span class="badge rounded-pill text-white fw-bold px-2 py-1" style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); font-size:0.78rem;">
                    <i class="bi bi-box-seam me-1"></i>' . count($bank_materi) . ' Bank
                </span>
                <span class="badge rounded-pill text-white fw-bold px-2 py-1" style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); font-size:0.78rem;">
                    <i class="bi bi-people me-1"></i>' . $total_siswa . ' Siswa
                </span>
                <div class="vr mx-1 bg-white opacity-25 d-none d-md-block" style="height: 24px;"></div>
                <button class="btn btn-sm btn-outline-light rounded-pill fw-bold px-3" data-bs-toggle="modal" data-bs-target="#modalBankMateri" style="font-size:0.8rem;">
                    <i class="bi bi-collection me-1"></i>Bank Materi
                </button>
                <button class="btn btn-sm btn-primary rounded-pill border border-white border-opacity-25 fw-bold px-3" data-bs-toggle="modal" data-bs-target="#modalTambahMateri" style="font-size:0.8rem;">
                    <i class="bi bi-plus-lg me-1"></i>Tambah Materi
                </button>
            </div>
        '
    ]); ?>

    <!-- Main Content Grid -->
    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">
        <?php if (empty($materi)): ?>
            <div class="col-12">
                <div class="p-card text-center py-5 border-0">
                    <i class="bi bi-journal-x display-1 text-muted opacity-25 mb-3 d-block"></i>
                    <h5 class="text-muted fw-bold">Belum ada materi pelajaran.</h5>
                    <p class="text-muted">Siapkan bahan ajar terbaik Anda melalui tombol Tambah Materi di atas.</p>
                </div>
            </div>
        <?php else: 
            foreach ($materi as $m): 
                // Calculate progress
                $respon_percent = $total_siswa > 0 ? round(($m->total_respon / $total_siswa) * 100) : 0;
                $belum_respon = max(0, $total_siswa - $m->total_respon);
                
                // Strip tags for description preview
                $desc_preview = strip_tags(stripslashes(htmlspecialchars_decode($m->deskripsi)));
                $desc_preview = mb_strimwidth($desc_preview, 0, 120, '...');
        ?>
        <div class="col">
            <div class="p-card h-100 d-flex flex-column border-0" style="border-top: 4px solid <?= (isset($m->status) && $m->status == 0) ? 'var(--p-warning)' : 'var(--p-primary)' ?>;">
                
                <!-- Card Header -->
                <div class="p-3 pb-0 d-flex justify-content-between align-items-start">
                    <div class="d-flex align-items-center gap-2">
                        <div class="materi-icon-box <?= $m->file_path ? 'bg-danger bg-opacity-10 text-danger' : 'bg-primary bg-opacity-10 text-primary' ?>" style="width: 45px; height: 45px; font-size: 1.2rem; border-radius: 12px;">
                            <i class="bi bi-file-earmark-<?= $m->file_path ? 'pdf' : 'text' ?>"></i>
                        </div>
                        <div>
                            <?php if (isset($m->status) && $m->status == 0): ?>
                                <span class="badge bg-warning text-white px-2 py-1" style="font-size: 0.65rem; border-radius: 6px;"><i class="bi bi-eye-slash"></i> Draft</span>
                            <?php else: ?>
                                <span class="badge bg-success text-white px-2 py-1" style="font-size: 0.65rem; border-radius: 6px;"><i class="bi bi-check-circle"></i> Aktif</span>
                            <?php endif; ?>
                            <div class="text-muted small mt-1" style="font-size: 0.75rem;"><i class="bi bi-clock"></i> <?= date('d M Y', strtotime($m->created_at)) ?></div>
                        </div>
                    </div>
                    
                    <!-- Dropdown Action -->
                    <div class="dropdown">
                        <button class="btn btn-sm btn-light rounded-circle p-0 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;" data-bs-toggle="dropdown">
                            <i class="bi bi-three-dots-vertical"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-4 p-2" style="font-size: 0.85rem;">
                            <li><a class="dropdown-item py-2" href="javascript:void(0)" onclick='editMateri(<?= htmlspecialchars(json_encode($m), ENT_QUOTES, "UTF-8") ?>)'><i class="bi bi-pencil-square me-2 text-primary"></i> Edit Materi</a></li>
                            <li>
                                <a class="dropdown-item py-2" href="<?= base_url('akademik/toggle_materi_status/' . $m->id) ?>">
                                    <?php if (isset($m->status) && $m->status == 0): ?>
                                        <i class="bi bi-eye me-2 text-success"></i> Aktifkan Materi
                                    <?php else: ?>
                                        <i class="bi bi-eye-slash me-2 text-warning"></i> Sembunyikan (Draft)
                                    <?php endif; ?>
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item py-2 text-danger" href="<?= base_url('akademik/delete_materi/' . $m->id) ?>" onclick="return confirm('Hapus materi ini secara permanen?')"><i class="bi bi-trash3 me-2"></i> Hapus Materi</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Card Body -->
                <div class="p-3 flex-grow-1">
                    <h5 class="fw-bold text-dark mb-2 lh-sm" style="font-size: 1.1rem;"><?= htmlspecialchars($m->judul) ?></h5>
                    
                    <p class="text-muted small mb-3" style="line-height: 1.5; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; min-height: 65px;">
                        <?= $desc_preview ?: '<em>Tidak ada deskripsi/petunjuk.</em>' ?>
                    </p>

                    <!-- CP / TP Badges -->
                    <div class="d-flex flex-wrap gap-1 mb-3">
                        <?php if ($m->kd): ?>
                            <span class="badge badge-soft badge-soft-primary" style="font-size: 0.7rem;" title="<?= htmlspecialchars($m->kd) ?>">CP: <?= mb_strimwidth(htmlspecialchars($m->kd), 0, 15, '..') ?></span>
                        <?php endif; ?>
                        <?php if ($m->tp): ?>
                            <span class="badge badge-soft badge-soft-info" style="font-size: 0.7rem;" title="<?= htmlspecialchars($m->tp) ?>">TP: <?= mb_strimwidth(htmlspecialchars($m->tp), 0, 15, '..') ?></span>
                        <?php endif; ?>
                        <?php if (!$m->kd && !$m->tp): ?>
                            <span class="badge bg-light text-muted border" style="font-size: 0.7rem;">Tidak ada CP/TP</span>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Attachments -->
                    <div class="d-flex gap-2">
                        <?php if ($m->file_path): ?>
                            <button type="button" onclick="previewAttachment('pdf', '<?= base_url('assets/materi/' . $m->file_path) ?>')" class="btn btn-sm btn-outline-danger rounded-pill px-3 py-1" style="font-size:0.75rem;" title="Lihat PDF">
                                <i class="bi bi-file-earmark-pdf"></i> PDF
                            </button>
                        <?php endif; ?>
                        <?php if ($m->link_video): ?>
                            <?php 
                                $embedUrl = $m->link_video;
                                $regExp = '/^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|\&v=)([^#\&\?]*).*/';
                                if (preg_match($regExp, $m->link_video, $match) && strlen($match[2]) === 11) {
                                    $embedUrl = "https://www.youtube.com/embed/" . $match[2];
                                }
                            ?>
                            <button type="button" onclick="previewAttachment('video', '<?= $embedUrl ?>')" class="btn btn-sm btn-outline-info rounded-pill px-3 py-1" style="font-size:0.75rem;" title="Tonton Video">
                                <i class="bi bi-play-circle"></i> Video
                            </button>
                        <?php endif; ?>
                        <?php if (!empty($m->image_path)): ?>
                            <button type="button" onclick="previewAttachment('image', '<?= base_url('assets/materi/' . $m->image_path) ?>')" class="btn btn-sm btn-outline-success rounded-pill px-3 py-1" style="font-size:0.75rem;" title="Lihat Gambar">
                                <i class="bi bi-image"></i> Gambar
                            </button>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Card Footer (Progress & Action) -->
                <div class="p-3 bg-light border-top mt-auto" style="border-radius: 0 0 24px 24px;">
                    <div class="d-flex justify-content-between align-items-end mb-2">
                        <div class="small fw-bold text-dark">Respon Siswa</div>
                        <div class="small fw-bold <?= $respon_percent == 100 ? 'text-success' : 'text-primary' ?>"><?= $m->total_respon ?> / <?= $total_siswa ?> (<?= $respon_percent ?>%)</div>
                    </div>
                    <div class="progress mb-3" style="height: 8px; border-radius: 10px;">
                        <div class="progress-bar <?= $respon_percent == 100 ? 'bg-success' : 'bg-primary' ?>" role="progressbar" style="width: <?= $respon_percent ?>%" aria-valuenow="<?= $respon_percent ?>" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center">
                        <?php if ($belum_respon > 0): ?>
                            <button type="button" class="btn btn-sm btn-warning bg-opacity-10 text-dark border-0 rounded-pill px-3 fw-bold" onclick="lihatBelumRespon(<?= $m->id ?>, '<?= htmlspecialchars($m->judul, ENT_QUOTES) ?>')" data-bs-toggle="modal" data-bs-target="#modalBelumRespon" style="font-size:0.8rem;">
                                <i class="bi bi-clock-history"></i> <?= $belum_respon ?> Belum
                            </button>
                        <?php else: ?>
                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2"><i class="bi bi-check-all"></i> Tuntas</span>
                        <?php endif; ?>
                        
                        <a href="<?= base_url('akademik/respon_materi/' . $m->id) ?>" class="btn btn-sm btn-dark rounded-pill px-4 fw-bold shadow-sm" style="font-size:0.85rem;">
                            Cek Respon <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; endif; ?>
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
                            <label class="form-label fw-bold text-muted small text-uppercase">Gambar Materi (Cover)</label>
                            <input type="file" name="image_materi" class="form-control form-control-premium"
                                accept=".jpg,.jpeg,.png,.gif,.webp">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small text-uppercase">Link Video Tambahan</label>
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
                            <label class="form-label fw-bold text-muted small text-uppercase">Ganti Gambar (Cover)</label>
                            <input type="file" name="image_materi" class="form-control form-control-premium"
                                accept=".jpg,.jpeg,.png,.gif,.webp">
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

    function previewAttachment(type, url) {
        const modalBody = document.getElementById('previewAttachmentBody');
        let content = '';

        if (type === 'pdf') {
            content = `<iframe src="${url}" style="width: 100%; height: 80vh; border: none;"></iframe>`;
        } else if (type === 'video') {
            content = `<iframe src="${url}" allowfullscreen style="width: 100%; height: 60vh; border: none;"></iframe>`;
        } else if (type === 'image') {
            content = `<img src="${url}" class="img-fluid" style="max-height: 80vh; object-fit: contain;">`;
        }

        modalBody.innerHTML = content;
        const modal = new bootstrap.Modal(document.getElementById('modalPreviewAttachment'));
        modal.show();

        // Clear content when hidden to stop videos from playing
        document.getElementById('modalPreviewAttachment').addEventListener('hidden.bs.modal', function () {
            modalBody.innerHTML = '';
        }, { once: true });
    }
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

<!-- Modal Preview Attachment -->
<div class="modal fade" id="modalPreviewAttachment" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; background: transparent;">
            <div class="modal-header border-0 pb-0" style="position: absolute; right: 0; z-index: 10;">
                <button type="button" class="btn-close btn-close-white bg-dark p-2 rounded-circle shadow" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 text-center rounded-4 overflow-hidden" id="previewAttachmentBody" style="background: rgba(0,0,0,0.8); min-height: 400px; display: flex; align-items: center; justify-content: center;">
                <!-- Content will be injected via JS -->
            </div>
        </div>
    </div>
</div>