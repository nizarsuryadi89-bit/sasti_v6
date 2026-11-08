<?php
$is_admin = ($this->session->userdata('level') == 'administrator');
$is_admin_or_op = ($is_admin || $this->session->userdata('level') == 'operator');
?>

<style>
    :root {
        --p-primary: #4f46e5;
        --p-success: #10b981;
        --p-danger: #ef4444;
        --p-warning: #f59e0b;
        --p-info: #0ea5e9;
        --p-dark: #1e293b;
        --card-shadow: 0 4px 15px -1px rgba(0, 0, 0, 0.08);
    }

    .pengguna-body {
        background: #f8fafc;
        min-height: 100vh;
        padding: 1.5rem;
        font-family: 'Inter', sans-serif;
    }

    .p-card {
        background: white;
        border-radius: 20px;
        border: none;
        box-shadow: var(--card-shadow);
        transition: 0.3s ease;
        overflow: hidden;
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
    }
    
    .btn-action-open {
        background: rgba(16, 185, 129, 0.08);
        color: #10b981 !important;
        border: 1px solid rgba(16, 185, 129, 0.2);
        border-radius: 50px;
        padding: 0.45rem 1.1rem;
        font-weight: 700;
        font-size: 0.82rem;
        transition: 0.2s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-action-open:hover {
        background: #10b981;
        color: white !important;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
    }

    .btn-action-edit {
        background: rgba(14, 165, 233, 0.08);
        color: #0ea5e9 !important;
        border: 1px solid rgba(14, 165, 233, 0.2);
        border-radius: 12px;
        padding: 0.45rem 0.65rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: 0.2s;
        text-decoration: none;
    }

    .btn-action-edit:hover {
        background: #0ea5e9;
        color: white !important;
        box-shadow: 0 4px 12px rgba(14, 165, 233, 0.2);
    }

    .btn-action-delete {
        background: rgba(239, 68, 68, 0.08);
        color: #ef4444 !important;
        border: 1px solid rgba(239, 68, 68, 0.2);
        border-radius: 12px;
        padding: 0.45rem 0.65rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: 0.2s;
        text-decoration: none;
    }

    .btn-action-delete:hover {
        background: #ef4444;
        color: white !important;
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);
    }
</style>

<div class="pengguna-body">
    <?php
    ob_start();
    ?>
    <?php if ($is_admin_or_op): ?>
        <button type="button" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahGaleri">
            <i class="bi bi-plus-circle-fill me-1"></i> Tambah Galeri
        </button>
    <?php endif; ?>
    <?php
    $header_actions = ob_get_clean();

    $this->load->view('components/header', [
        'title' => 'Galeri Sekolah 🖼️',
        'subtitle' => 'Tempat penyimpanan tautan ke album Google Photos untuk galeri sekolah.',
        'actions' => $header_actions
    ]);
    ?>

    <!-- Desktop View -->
    <div class="d-none d-md-block mt-4">
        <div class="p-card table-premium shadow-sm mb-4" style="border-top: 4px solid var(--p-primary);">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0" style="width:100%">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 60px;">#</th>
                                <th>Judul Galeri / Album</th>
                                <th>Tautan Google Photos</th>
                                <th>Tgl Kegiatan</th>
                                <th>Tgl Ditambahkan</th>
                                <th>Oleh</th>
                                <th class="text-center" style="width: 150px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($galeri)): ?>
                                <?php $no = 1; foreach ($galeri as $row): ?>
                                    <tr>
                                        <td class="text-center fw-bold text-muted align-middle"><?= $no++ ?></td>
                                        <td class="align-middle fw-bold text-dark"><?= htmlspecialchars($row->judul) ?></td>
                                        <td class="align-middle"><a href="<?= htmlspecialchars($row->link) ?>" target="_blank" class="text-primary text-decoration-none text-truncate d-inline-block" style="max-width: 250px;"><?= htmlspecialchars($row->link) ?></a></td>
                                        <td class="align-middle text-muted"><?= date('d M Y', strtotime($row->tanggal_kegiatan)) ?></td>
                                        <td class="align-middle text-muted"><?= date('d M Y, H:i', strtotime($row->created_at)) ?></td>
                                        <td class="align-middle text-muted"><?= htmlspecialchars($row->created_by) ?></td>
                                        <td class="text-center align-middle">
                                            <div class="d-flex gap-2 justify-content-center">
                                                <button type="button" class="btn-action-open btn-preview-galeri border-0" data-url="<?= htmlspecialchars($row->link) ?>" data-title="<?= htmlspecialchars($row->judul) ?>" title="Pratinjau Tautan">
                                                    <i class="bi bi-eye-fill"></i> Pratinjau
                                                </button>

                                                <?php if ($is_admin_or_op): ?>
                                                    <button type="button" class="btn-action-edit btn-edit-galeri border-0" data-id="<?= $row->id ?>" data-judul="<?= htmlspecialchars($row->judul) ?>" data-tanggal="<?= $row->tanggal_kegiatan ?>" data-link="<?= htmlspecialchars($row->link) ?>" title="Edit Galeri">
                                                        <i class="bi bi-pencil-fill"></i>
                                                    </button>
                                                <?php endif; ?>

                                                <?php if ($is_admin): ?>
                                                    <a href="<?= base_url('galeri/hapus/' . $row->id) ?>" class="btn-action-delete" title="Hapus Galeri" onclick="return confirm('Apakah Anda yakin ingin menghapus tautan galeri ini?');">
                                                        <i class="bi bi-trash-fill"></i>
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <i class="bi bi-images fs-1 d-block mb-3 opacity-25"></i>
                                        <p class="text-muted mb-0">Belum ada tautan galeri yang ditambahkan.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile View -->
    <div class="d-md-none mt-4">
        <?php if (!empty($galeri)): ?>
            <?php foreach ($galeri as $row): ?>
                <div class="p-card mb-3 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h6 class="fw-bold text-dark mb-1"><?= htmlspecialchars($row->judul) ?></h6>
                            </div>
                        </div>
                        <div class="bg-light rounded-4 p-3 mb-4 small text-muted">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Tgl Kegiatan:</span>
                                <span class="fw-bold text-dark"><?= date('d M Y', strtotime($row->tanggal_kegiatan)) ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Ditambahkan:</span>
                                <span class="fw-bold text-dark"><?= date('d M Y', strtotime($row->created_at)) ?></span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Oleh:</span>
                                <span class="fw-bold text-dark"><?= htmlspecialchars($row->created_by) ?></span>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn-action-open btn-preview-galeri py-2 flex-fill fs-6 justify-content-center border-0" data-url="<?= htmlspecialchars($row->link) ?>" data-title="<?= htmlspecialchars($row->judul) ?>">
                                <i class="bi bi-eye-fill"></i> Pratinjau
                            </button>
                            
                            <?php if ($is_admin_or_op): ?>
                                <button type="button" class="btn-action-edit btn-edit-galeri border-0" data-id="<?= $row->id ?>" data-judul="<?= htmlspecialchars($row->judul) ?>" data-tanggal="<?= $row->tanggal_kegiatan ?>" data-link="<?= htmlspecialchars($row->link) ?>" title="Edit Galeri">
                                    <i class="bi bi-pencil-fill"></i>
                                </button>
                            <?php endif; ?>
                            
                            <?php if ($is_admin): ?>
                                <a href="<?= base_url('galeri/hapus/' . $row->id) ?>" class="btn-action-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus tautan galeri ini?');">
                                    <i class="bi bi-trash-fill"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="text-center py-5 bg-white rounded-4 shadow-sm mt-4">
                <i class="bi bi-images fs-1 d-block mb-3 opacity-25"></i>
                <p class="text-muted mb-0">Belum ada tautan galeri yang ditambahkan.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Tambah Galeri -->
<?php if ($is_admin_or_op): ?>
    <div class="modal fade" id="modalTambahGaleri" tabindex="-1" aria-labelledby="modalTambahGaleriLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
                <div class="modal-header bg-primary text-white border-0 p-4">
                    <h5 class="modal-title fw-bold" id="modalTambahGaleriLabel"><i class="bi bi-link-45deg me-2"></i>Tambah Tautan Galeri</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="<?= base_url('galeri/tambah') ?>" method="POST" class="needs-validation" novalidate>
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul Album / Galeri <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="judul" name="judul" placeholder="Cth: Kegiatan MPLS 2026" required>
                        </div>
                        <div class="mb-3">
                            <label for="tanggal_kegiatan" class="form-label">Tanggal Kegiatan <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="tanggal_kegiatan" name="tanggal_kegiatan" required>
                        </div>
                        <div class="mb-3">
                            <label for="link" class="form-label">Tautan Google Photos <span class="text-danger">*</span></label>
                            <input type="url" class="form-control" id="link" name="link" placeholder="Cth: https://photos.app.goo.gl/..." required>
                            <div class="form-text text-muted small">Pastikan tautan dapat diakses oleh publik.</div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-0 p-4">
                        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan Tautan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit Galeri -->
    <div class="modal fade" id="modalEditGaleri" tabindex="-1" aria-labelledby="modalEditGaleriLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
                <div class="modal-header bg-info text-white border-0 p-4">
                    <h5 class="modal-title fw-bold" id="modalEditGaleriLabel"><i class="bi bi-pencil-square me-2"></i>Edit Tautan Galeri</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="<?= base_url('galeri/edit') ?>" method="POST" class="needs-validation" novalidate>
                    <div class="modal-body p-4">
                        <input type="hidden" name="id" id="edit_id">
                        <div class="mb-3">
                            <label for="edit_judul" class="form-label">Judul Album / Galeri <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit_judul" name="judul" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_tanggal_kegiatan" class="form-label">Tanggal Kegiatan <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="edit_tanggal_kegiatan" name="tanggal_kegiatan" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_link" class="form-label">Tautan Google Photos <span class="text-danger">*</span></label>
                            <input type="url" class="form-control" id="edit_link" name="link" required>
                            <div class="form-text text-muted small">Pastikan tautan dapat diakses oleh publik.</div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-0 p-4">
                        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-info rounded-pill px-4 text-white">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Modal Preview Galeri -->
<div class="modal fade" id="modalPreviewGaleri" tabindex="-1" aria-labelledby="modalPreviewGaleriLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden; height: 85vh;">
            <div class="modal-header bg-dark text-white border-0 p-4">
                <h5 class="modal-title fw-bold" id="modalPreviewGaleriLabel">Pratinjau Galeri</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 bg-light d-flex align-items-center justify-content-center" id="previewGaleriContainer" style="overflow: hidden;">
                <!-- Iframe loaded here -->
            </div>
            <div class="modal-footer bg-light border-0 p-3 justify-content-between">
                <a href="#" target="_blank" id="btnOpenNewTab" class="btn btn-primary rounded-pill px-4"><i class="bi bi-box-arrow-up-right me-2"></i>Buka Penuh di Tab Baru</a>
                <button type="button" class="btn btn-dark rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('.btn-preview-galeri').on('click', function() {
            var url = $(this).data('url');
            var title = $(this).data('title');
            
            $('#modalPreviewGaleriLabel').text('Pratinjau: ' + title);
            $('#btnOpenNewTab').attr('href', url);
            
            var container = $('#previewGaleriContainer');
            container.empty(); 
            
            // Karena Google memblokir iframe (X-Frame-Options / 403), kita tampilkan pesan informatif
            var fallbackHtml = `
                <div class="text-center p-5">
                    <i class="bi bi-shield-lock-fill text-warning mb-3" style="font-size: 5rem;"></i>
                    <h4 class="fw-bold text-dark">Akses Pratinjau Dibatasi</h4>
                    <p class="text-muted mb-0">Kebijakan keamanan Google tidak mengizinkan Google Photos dibuka di dalam aplikasi lain (iframe).</p>
                    <p class="text-muted mt-1">Silakan klik tombol <b>"Buka Penuh di Tab Baru"</b> di bawah ini untuk melihat galeri.</p>
                </div>
            `;
            
            container.html(fallbackHtml);
            
            var previewModal = new bootstrap.Modal(document.getElementById('modalPreviewGaleri'));
            previewModal.show();
        });
        
        // Bersihkan saat modal ditutup
        $('#modalPreviewGaleri').on('hidden.bs.modal', function () {
            $('#previewGaleriContainer').empty();
        });
        
        // Trigger modal edit
        $('.btn-edit-galeri').on('click', function() {
            var id = $(this).data('id');
            var judul = $(this).data('judul');
            var tanggal = $(this).data('tanggal');
            var link = $(this).data('link');
            
            $('#edit_id').val(id);
            $('#edit_judul').val(judul);
            $('#edit_tanggal_kegiatan').val(tanggal);
            $('#edit_link').val(link);
            
            var editModal = new bootstrap.Modal(document.getElementById('modalEditGaleri'));
            editModal.show();
        });
    });

    // Form Validation bootstrap
    (function () {
        'use strict'
        var forms = document.querySelectorAll('.needs-validation')
        Array.prototype.slice.call(forms)
            .forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }
                    form.classList.add('was-validated')
                }, false)
            })
    })()
</script>
