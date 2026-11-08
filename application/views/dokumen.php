<?php
$is_admin = ($this->session->userdata('level') == 'administrator');
$is_admin_or_op = ($is_admin || $this->session->userdata('level') == 'operator');

// File size formatter helper
if (!function_exists('formatSize')) {
    function formatSize($bytes) {
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 1) . ' KB';
        } else {
            return $bytes . ' B';
        }
    }
}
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

    .premium-hero {
        background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%);
        border-radius: 24px;
        padding: 2.5rem;
        color: white;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px -5px rgba(79, 70, 229, 0.2);
    }

    .premium-hero::after {
        content: '';
        position: absolute;
        right: -50px;
        bottom: -50px;
        width: 250px;
        height: 250px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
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

    .btn-premium {
        border-radius: 12px;
        padding: 0.6rem 1.25rem;
        font-weight: 600;
        transition: 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-premium-light {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: white;
        backdrop-filter: blur(10px);
    }

    .btn-premium-light:hover {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        transform: translateY(-2px);
    }

    /* Elegant Pills for Categories */
    .pills-container {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
        margin-bottom: 1.5rem;
    }

    .category-pill {
        border-radius: 50px;
        padding: 0.5rem 1.25rem;
        font-weight: 600;
        font-size: 0.85rem;
        color: #64748b;
        background: white;
        border: 1px solid #e2e8f0;
        transition: 0.2s ease;
        text-decoration: none;
    }

    .category-pill:hover, .category-pill.active {
        background: var(--p-primary);
        color: white !important;
        border-color: var(--p-primary);
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2);
    }

    /* Actions Buttons */
    .btn-action-download {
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

    .btn-action-download:hover {
        background: #10b981;
        color: white !important;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
    }

    .btn-action-preview {
        background: rgba(79, 70, 229, 0.08);
        color: #4f46e5 !important;
        border: 1px solid rgba(79, 70, 229, 0.2);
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

    .btn-action-preview:hover {
        background: #4f46e5;
        color: white !important;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2);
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

    .badge-category {
        font-size: 0.7rem;
        font-weight: 700;
        padding: 0.25rem 0.6rem;
        border-radius: 6px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .bg-sk-mengajar { background: rgba(79, 70, 229, 0.1); color: var(--p-primary); }
    .bg-sk-kepanitiaan { background: rgba(245, 158, 11, 0.1); color: var(--p-warning); }
    .bg-sop { background: rgba(16, 185, 129, 0.1); color: var(--p-success); }
    .bg-akreditasi { background: rgba(14, 165, 233, 0.1); color: var(--p-info); }
    .bg-lainnya { background: rgba(100, 116, 139, 0.1); color: #64748b; }
</style>

<div class="pengguna-body">
    <!-- Header Section -->
    <?php
    ob_start();
    ?>
    <?php if ($is_admin_or_op): ?>
        <button type="button" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalUploadDokumen">
            <i class="bi bi-cloud-arrow-up-fill me-1"></i> Unggah Dokumen
        </button>
    <?php endif; ?>
    <?php
    $header_actions = ob_get_clean();

    $this->load->view('components/header', [
        'title' => 'Dokumen & SK Sekolah 📂',
        'subtitle' => 'Tempat penyimpanan dokumen penting, surat keputusan (SK), dan arsip sekolah.',
        'actions' => $header_actions
    ]);
    ?>

    <!-- Filter & Search Panel -->
    <div class="row g-3 align-items-center mb-4">
        <!-- Categories Filters -->
        <div class="col-lg-8">
            <div class="pills-container">
                <?php
                $categories = array(
                    'Semua' => 'Semua',
                    'sk_mengajar' => 'SK Mengajar',
                    'sk_kepanitiaan' => 'SK Kepanitiaan',
                    'sop' => 'SOP',
                    'akreditasi' => 'Akreditasi',
                    'lainnya' => 'Lainnya'
                );
                foreach ($categories as $val => $label):
                    $active = ($kategori == $val) ? 'active' : '';
                    $search_param = $search ? '&search=' . urlencode($search) : '';
                ?>
                    <a href="<?= base_url('dokumen?kategori=' . $val . $search_param) ?>" class="category-pill <?= $active ?>">
                        <?= $label ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="col-lg-4 text-end">
            <form action="<?= base_url('dokumen') ?>" method="GET" class="d-flex gap-2">
                <input type="hidden" name="kategori" value="<?= htmlspecialchars($kategori) ?>">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted" style="border-radius: 12px 0 0 12px;">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Cari judul / nomor SK..." value="<?= htmlspecialchars($search) ?>" style="border-radius: 0 12px 12px 0;">
                </div>
                <button type="submit" class="btn btn-primary px-4" style="border-radius: 12px;">Cari</button>
            </form>
        </div>
    </div>

    <!-- Desktop Documents Table -->
    <div class="d-none d-md-block">
        <div class="p-card table-premium shadow-sm mb-4" style="border-top: 4px solid var(--p-primary);">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0" style="width:100%">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 60px;">#</th>
                                <th>Nama Dokumen</th>
                                <th>Nomor SK</th>
                                <th>Ukuran</th>
                                <th>Tgl Unggah</th>
                                <th>Pengunggah</th>
                                <th class="text-center" style="width: 250px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($dokumen)): ?>
                                <?php $no = 1; foreach ($dokumen as $row): ?>
                                    <tr>
                                        <td class="text-center fw-bold text-muted align-middle"><?= $no++ ?></td>
                                        <td class="align-middle">
                                            <div>
                                                <div class="fw-bold text-dark mb-1"><?= htmlspecialchars($row->judul) ?></div>
                                                <span class="badge badge-category bg-<?= str_replace('_', '-', $row->kategori) ?>">
                                                    <?= $categories[$row->kategori] ?? $row->kategori ?>
                                                </span>
                                            </div>
                                        </td>
                                        <td class="align-middle fw-semibold text-dark"><?= htmlspecialchars($row->nomor_sk ?: '-') ?></td>
                                        <td class="align-middle text-muted"><?= formatSize($row->file_size) ?></td>
                                        <td class="align-middle text-muted"><?= date('d M Y', strtotime($row->uploaded_at)) ?></td>
                                        <td class="align-middle text-muted"><?= htmlspecialchars($row->uploaded_by_nama) ?></td>
                                        <td class="text-center align-middle">
                                            <div class="d-flex gap-2 justify-content-center">
                                                <!-- Preview Button (only for pdf & images) -->
                                                <?php 
                                                $ext = strtolower(pathinfo($row->file_name, PATHINFO_EXTENSION));
                                                $previewable = in_array($ext, ['pdf', 'jpg', 'jpeg', 'png', 'webp']);
                                                if ($previewable):
                                                ?>
                                                    <button type="button" class="btn-action-preview btn-preview-trigger" 
                                                            data-url="<?= base_url($row->file_path) ?>" 
                                                            data-title="<?= htmlspecialchars($row->judul) ?>"
                                                            data-ext="<?= $ext ?>"
                                                            title="Pratinjau Dokumen">
                                                        <i class="bi bi-eye-fill"></i> Lihat
                                                    </button>
                                                <?php endif; ?>

                                                <a href="<?= base_url('dokumen/download/' . $row->id) ?>" class="btn-action-download" title="Unduh File">
                                                    <i class="bi bi-cloud-arrow-down-fill"></i> Unduh
                                                </a>

                                                <?php if ($is_admin): ?>
                                                    <a href="<?= base_url('dokumen/hapus/' . $row->id) ?>" class="btn-action-delete" title="Hapus Dokumen" onclick="return confirm('Apakah Anda yakin ingin menghapus dokumen ini? Tindakan ini tidak dapat dibatalkan.');">
                                                        <i class="bi bi-trash-fill"></i>
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <i class="bi bi-folder2-open fs-1 d-block mb-3 opacity-25"></i>
                                        <p class="text-muted mb-0">Tidak ada dokumen ditemukan.</p>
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
    <div class="d-md-none">
        <?php if (!empty($dokumen)): ?>
            <?php foreach ($dokumen as $row): ?>
                <div class="p-card mb-3 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h6 class="fw-bold text-dark mb-1"><?= htmlspecialchars($row->judul) ?></h6>
                                <span class="badge badge-category bg-<?= str_replace('_', '-', $row->kategori) ?>">
                                    <?= $categories[$row->kategori] ?? $row->kategori ?>
                                </span>
                            </div>
                        </div>
                        <div class="bg-light rounded-4 p-3 mb-4 small text-muted">
                            <div class="d-flex justify-content-between mb-2">
                                <span>No. SK:</span>
                                <span class="fw-bold text-dark"><?= htmlspecialchars($row->nomor_sk ?: '-') ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Ukuran:</span>
                                <span class="fw-bold text-dark"><?= formatSize($row->file_size) ?></span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Tgl Unggah:</span>
                                <span class="fw-bold text-dark"><?= date('d M Y', strtotime($row->uploaded_at)) ?></span>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <?php 
                            $ext = strtolower(pathinfo($row->file_name, PATHINFO_EXTENSION));
                            $previewable = in_array($ext, ['pdf', 'jpg', 'jpeg', 'png', 'webp']);
                            if ($previewable):
                            ?>
                                <button type="button" class="btn-action-preview py-2 flex-fill fs-6 justify-content-center btn-preview-trigger" 
                                        data-url="<?= base_url($row->file_path) ?>" 
                                        data-title="<?= htmlspecialchars($row->judul) ?>"
                                        data-ext="<?= $ext ?>">
                                    <i class="bi bi-eye-fill"></i> Lihat
                                </button>
                            <?php endif; ?>
                            
                            <a href="<?= base_url('dokumen/download/' . $row->id) ?>" class="btn-action-download py-2 flex-fill fs-6 justify-content-center">
                                <i class="bi bi-cloud-arrow-down-fill"></i> Unduh
                            </a>
                            
                            <?php if ($is_admin): ?>
                                <a href="<?= base_url('dokumen/hapus/' . $row->id) ?>" class="btn-action-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus dokumen ini?');">
                                    <i class="bi bi-trash-fill"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="text-center py-5 bg-white rounded-4 shadow-sm">
                <i class="bi bi-folder2-open fs-1 d-block mb-3 opacity-25"></i>
                <p class="text-muted mb-0">Tidak ada dokumen ditemukan.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Upload Dokumen -->
<?php if ($is_admin_or_op): ?>
    <div class="modal fade" id="modalUploadDokumen" tabindex="-1" aria-labelledby="modalUploadDokumenLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
                <div class="modal-header bg-primary text-white border-0 p-4">
                    <h5 class="modal-title fw-bold" id="modalUploadDokumenLabel"><i class="bi bi-cloud-arrow-up-fill me-2"></i>Unggah Dokumen Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="<?= base_url('dokumen/tambah') ?>" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                    <div class="modal-body p-4">
                        <!-- Judul Dokumen -->
                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul Dokumen <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="judul" name="judul" placeholder="Cth: SK Pembagian Tugas Mengajar Ganjil" required>
                        </div>

                        <!-- Nomor SK -->
                        <div class="mb-3">
                            <label for="nomor_sk" class="form-label">Nomor SK / Dokumen</label>
                            <input type="text" class="form-control" id="nomor_sk" name="nomor_sk" placeholder="Cth: 800/102/SMAN4-Cad/2026">
                        </div>

                        <!-- Kategori -->
                        <div class="mb-3">
                            <label for="kategori" class="form-label">Kategori Dokumen <span class="text-danger">*</span></label>
                            <select class="form-select" id="kategori" name="kategori" required>
                                <option value="" disabled selected>Pilih Kategori</option>
                                <option value="sk_mengajar">SK Mengajar</option>
                                <option value="sk_kepanitiaan">SK Kepanitiaan</option>
                                <option value="sop">SOP / Panduan</option>
                                <option value="akreditasi">Akreditasi</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>

                        <!-- File upload -->
                        <div class="mb-3">
                            <label for="file_dokumen" class="form-label">Pilih File <span class="text-danger">*</span></label>
                            <input class="form-control" type="file" id="file_dokumen" name="file_dokumen" required>
                            <div class="form-text text-muted small">Maksimal file 100MB. Format: PDF, Word, Excel, JPG, WebP, ZIP.</div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-0 p-4">
                        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">Unggah Dokumen</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Modal Preview Dokumen -->
<div class="modal fade" id="modalPreviewDokumen" tabindex="-1" aria-labelledby="modalPreviewDokumenLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden; height: 85vh;">
            <div class="modal-header bg-dark text-white border-0 p-4">
                <h5 class="modal-title fw-bold" id="modalPreviewDokumenLabel">Pratinjau Dokumen</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 bg-secondary bg-opacity-10 d-flex align-items-center justify-content-center" id="previewContainer" style="overflow: hidden;">
                <!-- Iframe or Image dynamically loaded here -->
            </div>
            <div class="modal-footer bg-light border-0 p-3 text-end">
                <button type="button" class="btn btn-dark rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Trigger pratinjau dokumen
        $('.btn-preview-trigger').on('click', function() {
            var url = $(this).data('url');
            var title = $(this).data('title');
            var ext = $(this).data('ext');
            
            $('#modalPreviewDokumenLabel').text('Pratinjau: ' + title);
            
            var container = $('#previewContainer');
            container.empty(); // Kosongkan pratinjau sebelumnya
            
            if (ext === 'pdf') {
                // Gunakan iframe langsung ke file lokal agar bisa berjalan di localhost (tanpa internet / ketergantungan server google)
                var iframe = $('<iframe>', {
                    src: url,
                    style: 'width: 100%; height: 100%; border: none;',
                    frameborder: 0
                });
                container.append(iframe);
            } else if (['jpg', 'jpeg', 'png', 'webp'].includes(ext)) {
                // Tampilkan gambar responsif
                var img = $('<img>', {
                    src: url,
                    style: 'max-width: 100%; max-height: 100%; object-fit: contain; padding: 1rem;'
                });
                container.append(img);
            }
            
            // Tampilkan modal
            var previewModal = new bootstrap.Modal(document.getElementById('modalPreviewDokumen'));
            previewModal.show();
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
