<style>
    .pengguna-body {
        background: #f8fafc;
        min-height: 100vh;
        padding: 1.5rem;
        font-family: 'Inter', sans-serif;
    }
</style>

<div class="pengguna-body">
    <!-- Header Section -->
    <?php
    ob_start();
    ?>
    <a href="<?= base_url('backup/clean_base64_images') ?>" class="btn btn-sm btn-outline-danger rounded-pill fw-bold" onclick="return confirm('Proses ini akan mengekstrak semua gambar Base64 dari tbl_kuis_soal ke dalam folder fisik. Lanjutkan?')">
        <i class="bi bi-magic me-1"></i> Optimasi Tbl Kuis
    </a>
    <a href="<?= base_url('backup/optimize') ?>" class="btn btn-sm btn-outline-primary rounded-pill fw-bold ms-2" onclick="return confirm('Apakah Anda yakin ingin mengoptimasi database? Proses ini mungkin memakan waktu beberapa saat.')">
        <i class="bi bi-speedometer2 me-1"></i> Optimasi Database
    </a>
    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3 py-2 rounded-pill fw-bold ms-2">
        <i class="bi bi-shield-check me-1"></i> System Maintenance
    </span>
    <?php
    $header_actions = ob_get_clean();

    $this->load->view('components/header', [
        'title' => 'Backup & Restore Database',
        'subtitle' => 'Amankan data penting Anda secara berkala. Pilih tabel tertentu atau unduh cadangan penuh untuk keperluan pemulihan sistem.',
        'actions' => $header_actions
    ]);
    ?>

    <div class="row justify-content-center">

        <!-- Backup Card -->
        <div class="col-lg-6 mb-4">
            <div class="card p-card border-0 h-100">
                <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-1 text-dark">
                            <i class="bi bi-cloud-download text-primary me-2"></i>Backup Data
                        </h5>
                        <p class="text-muted small mb-0">Pilih tabel untuk dicadangkan</p>
                    </div>
                    <div class="dropdown">
                        <button class="btn btn-light btn-sm rounded-circle" type="button" data-bs-toggle="dropdown">
                            <i class="bi bi-three-dots-vertical"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm">
                            <li><a class="dropdown-item py-2" href="javascript:void(0)" onclick="toggleAll(true)"><i class="bi bi-check-all me-2"></i>Pilih Semua</a></li>
                            <li><a class="dropdown-item py-2" href="javascript:void(0)" onclick="toggleAll(false)"><i class="bi bi-x-circle me-2"></i>Hapus Semua</a></li>
                        </ul>
                    </div>
                </div>
                <div class="card-body px-4 pb-4">
                    <form action="<?= base_url('backup/process_backup') ?>" method="post">
                        <div class="table-selection-container mb-4" style="max-height: 400px; overflow-y: auto; overflow-x: hidden;">
                            <div class="row g-2 pe-2">
                                <?php foreach ($tables as $table): ?>
                                <div class="col-md-6">
                                    <label class="table-check-card" for="check_<?= $table['name'] ?>">
                                        <input class="form-check-input" type="checkbox" name="tables[]" 
                                               value="<?= $table['name'] ?>" id="check_<?= $table['name'] ?>" checked>
                                        <div class="table-info w-100">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="table-name"><?= $table['name'] ?></span>
                                                <a href="<?= base_url('backup/view_table/' . $table['name']) ?>" class="btn btn-sm btn-light py-0 px-2 rounded-pill" title="Lihat Isi Tabel">
                                                    <i class="bi bi-eye text-primary"></i>
                                                </a>
                                            </div>
                                            <div class="d-flex justify-content-between table-status mt-1">
                                                <span><i class="bi bi-list-ol me-1"></i><?= number_format($table['rows'], 0, ',', '.') ?> baris</span>
                                                <span><i class="bi bi-hdd me-1"></i><?= $table['size_formatted'] ?></span>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg py-3 fw-bold shadow-sm">
                                <i class="bi bi-download me-2"></i>Unduh Database (.zip)
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Restore Card -->
        <div class="col-lg-5 mb-4">
            <div class="card p-card border-0 h-100">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-1 text-dark">
                        <i class="bi bi-cloud-upload text-danger me-2"></i>Restore Data
                    </h5>
                    <p class="text-muted small mb-0">Pulihkan database dari file cadangan</p>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="alert alert-warning border-0 bg-warning-subtle text-dark small mb-4">
                        <div class="d-flex">
                            <i class="bi bi-exclamation-triangle-fill fs-4 me-3 text-warning"></i>
                            <div>
                                <strong>Peringatan Keamanan:</strong>
                                <p class="mb-0 mt-1 opacity-75">Proses restore akan menghapus data yang ada saat ini dan menggantinya dengan data dari file cadangan.</p>
                            </div>
                        </div>
                    </div>

                    <form action="<?= base_url('backup/restore') ?>" method="post" enctype="multipart/form-data" id="formRestore">
                        <div class="upload-zone mb-4" id="dropZone">
                            <input type="file" id="sql_file" name="sql_file" accept=".sql,.zip" class="d-none" required>
                            <label for="sql_file" class="upload-label">
                                <i class="bi bi-file-earmark-arrow-up display-4 text-muted mb-2"></i>
                                <span class="fw-bold d-block">Klik atau Seret File</span>
                                <span class="text-muted small">Maksimal: 10MB (.sql / .zip)</span>
                            </label>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-danger btn-lg py-3 fw-bold shadow-sm"
                                onclick="return confirm('Apakah Anda yakin? Data saat ini akan ditimpa.')">
                                <i class="bi bi-arrow-counterclockwise me-2"></i>Mulai Restore
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleAll(checked) {
        document.querySelectorAll('.form-check-input').forEach(checkbox => {
            checkbox.checked = checked;
        });
    }

    // File selection display
    const fileInput = document.getElementById('sql_file');
    const uploadLabel = document.querySelector('.upload-label');
    
    fileInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            uploadLabel.innerHTML = `
                <i class="bi bi-file-check-fill display-4 text-success mb-2"></i>
                <span class="fw-bold d-block text-success">${this.files[0].name}</span>
                <span class="text-muted small">File siap untuk diupload</span>
            `;
            uploadLabel.closest('.upload-zone').style.borderColor = 'var(--p-success)';
            uploadLabel.closest('.upload-zone').style.backgroundColor = 'rgba(16, 185, 129, 0.05)';
        }
    });
</script>

<style>
    .bg-primary-soft { background: var(--p-primary-soft); }
    
    /* Table Check Card Style */
    .table-check-card {
        display: flex;
        align-items: center;
        padding: 12px 16px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.2s ease;
        margin-bottom: 4px;
        height: 100%;
    }

    .table-check-card:hover {
        background: #f1f5f9;
        border-color: var(--p-primary);
        transform: translateX(4px);
    }

    .table-check-card .form-check-input {
        margin-top: 0;
        width: 1.2rem;
        height: 1.2rem;
        cursor: pointer;
    }

    .table-info {
        display: flex;
        flex-direction: column;
        margin-left: 12px;
        overflow: hidden;
    }

    .table-name {
        font-weight: 600;
        font-size: 0.88rem;
        color: #334155;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .table-status {
        font-size: 0.7rem;
        color: #94a3b8;
    }

    .form-check-input:checked + .table-info .table-name {
        color: var(--p-primary);
    }

    /* Upload Zone */
    .upload-zone {
        border: 2px dashed #cbd5e1;
        border-radius: 16px;
        padding: 30px;
        text-align: center;
        transition: all 0.3s ease;
        background: #f8fafc;
    }

    .upload-zone:hover {
        border-color: var(--p-primary);
        background: var(--p-primary-soft);
    }

    .upload-label {
        cursor: pointer;
        width: 100%;
        margin-bottom: 0;
    }

    .table-selection-container::-webkit-scrollbar { width: 4px; }
    .table-selection-container::-webkit-scrollbar-track { background: transparent; }
    .table-selection-container::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
</style>