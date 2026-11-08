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

    /* Actions Buttons */
    .btn-action-preview {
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

    .btn-action-preview:hover {
        background: #10b981;
        color: white !important;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
    }

    .btn-action-edit {
        background: rgba(59, 130, 246, 0.08);
        color: #3b82f6 !important;
        border: 1px solid rgba(59, 130, 246, 0.2);
        border-radius: 12px;
        padding: 0.45rem 0.65rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: 0.2s;
        text-decoration: none;
    }

    .btn-action-edit:hover {
        background: #3b82f6;
        color: white !important;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.2);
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
    <!-- Header Section -->
    <?php
    ob_start();
    if ($this->session->userdata('level') == 'administrator'): ?>
        <button class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm text-nowrap" onclick="addPanduan()">
            <i class="bi bi-plus-circle me-1"></i> Tambah Panduan
        </button>
    <?php endif;
    $header_actions = ob_get_clean();

    $this->load->view('components/header', [
        'title' => 'Buku Panduan 📖',
        'subtitle' => 'Daftar buku panduan (manual book) cara penggunaan aplikasi SASTI PATAS berdasarkan masing-masing tingkatan pengguna.',
        'actions' => $header_actions
    ]);
    ?>

    <!-- Content Panel -->
    <br>
    <div class="row">
        <div class="col-12">
            <div class="card p-card table-premium shadow-sm mb-4" style="border-top: 4px solid var(--p-success);">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 60px;">#</th>
                                    <th>Judul Panduan</th>
                                    <th>Deskripsi</th>
                                    <th class="text-center" style="width: 150px;">Terakhir Update</th>
                                    <th class="text-center"
                                        style="width: <?= ($this->session->userdata('level') == 'administrator') ? '220px' : '120px' ?>;">
                                        Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($manuals)): ?>
                                    <?php $no = 1;
                                    foreach ($manuals as $m): ?>
                                        <tr>
                                            <td class="text-center fw-bold text-muted align-middle"><?= $no++ ?></td>
                                            <td class="align-middle fw-bold text-dark mb-1">
                                                <i
                                                    class="bi bi-file-earmark-pdf text-danger me-2"></i><?= htmlspecialchars($m['judul']) ?>
                                            </td>
                                            <td class="align-middle text-muted" style="font-size: 14px;">
                                                <?= htmlspecialchars($m['deskripsi']) ?>
                                            </td>
                                            <td class="text-center align-middle text-muted" style="font-size: 14px;">
                                                <?= date('d M Y', strtotime($m['updated_at'])) ?>
                                            </td>
                                            <td class="text-center align-middle">
                                                <div class="d-flex gap-2 justify-content-center">
                                                    <?php
                                                    $link = $m['link'] ?? '#';
                                                    $is_external = (strpos($link, 'http') === 0);
                                                    ?>
                                                    <button type="button" class="btn-action-preview"
                                                        onclick="previewPanduan('<?= htmlspecialchars(addslashes($m['judul'])) ?>', '<?= htmlspecialchars(addslashes($link)) ?>')"
                                                        title="Buka / Preview Dokumen">
                                                        <i class="bi bi-box-arrow-up-right"></i> Buka
                                                    </button>
                                                    <?php if ($this->session->userdata('level') == 'administrator'): ?>
                                                        <button type="button" class="btn-action-edit"
                                                            onclick="editPanduan(<?= $m['id'] ?>, '<?= htmlspecialchars(addslashes($m['judul'])) ?>', '<?= htmlspecialchars(addslashes($m['deskripsi'])) ?>', '<?= htmlspecialchars(addslashes($m['link'])) ?>')"
                                                            title="Edit Data">
                                                            <i class="bi bi-pencil-fill"></i>
                                                        </button>
                                                        <a href="<?= base_url('panduan/hapus/' . $m['id']) ?>"
                                                            class="btn-action-delete"
                                                            onclick="return confirm('Apakah Anda yakin ingin menghapus panduan ini?')"
                                                            title="Hapus Data">
                                                            <i class="bi bi-trash-fill"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">Belum ada panduan penggunaan
                                            yang tersedia.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="alert alert-info mt-4 mx-4 mb-4 rounded-4 border-0 shadow-sm" role="alert"
                        style="background-color: #f0fdf4; color: #166534;">
                        <i class="bi bi-info-circle-fill me-2 text-success"></i>
                        <strong>Catatan:</strong> Buku panduan disajikan dalam bentuk dokumen daring (contohnya
                        terhubung ke Google Drive). Klik tombol <strong>Buka</strong> untuk melihat atau mengunduh
                        dokumen.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if ($this->session->userdata('level') == 'administrator'): ?>
        <!-- Modal Tambah/Edit Panduan -->
        <div class="modal fade" id="modalPanduan" tabindex="-1" aria-labelledby="modalPanduanLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="<?= base_url('panduan/simpan') ?>" method="POST">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalPanduanLabel">Tambah Panduan</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="id" id="panduan_id">
                            <div class="mb-3">
                                <label class="form-label">Judul Panduan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="judul" id="panduan_judul" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Deskripsi</label>
                                <textarea class="form-control" name="deskripsi" id="panduan_deskripsi" rows="3"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Link Dokumen (Google Drive, dll) <span
                                        class="text-danger">*</span></label>
                                <input type="url" class="form-control" name="link" id="panduan_link"
                                    placeholder="https://..." required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <script>
            function addPanduan() {
                document.getElementById('modalPanduanLabel').innerText = 'Tambah Panduan Penggunaan';
                document.getElementById('panduan_id').value = '';
                document.getElementById('panduan_judul').value = '';
                document.getElementById('panduan_deskripsi').value = '';
                document.getElementById('panduan_link').value = '';
                var modal = new bootstrap.Modal(document.getElementById('modalPanduan'));
                modal.show();
            }

            function editPanduan(id, judul, deskripsi, link) {
                document.getElementById('modalPanduanLabel').innerText = 'Edit Panduan Penggunaan';
                document.getElementById('panduan_id').value = id;
                document.getElementById('panduan_judul').value = judul;
                document.getElementById('panduan_deskripsi').value = deskripsi;
                document.getElementById('panduan_link').value = link;
                var modal = new bootstrap.Modal(document.getElementById('modalPanduan'));
                modal.show();
            }
        </script>
    <?php endif; ?>

    <!-- Modal Preview Panduan (Untuk Semua User) -->
    <div class="modal fade" id="modalPreview" tabindex="-1" aria-labelledby="modalPreviewLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden; height: 85vh;">
                <div class="modal-header bg-dark text-white border-0 p-4">
                    <h5 class="modal-title fw-bold" id="modalPreviewLabel"><i
                            class="bi bi-file-earmark-pdf text-danger me-2"></i> Pratinjau Dokumen</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"
                        onclick="closePreview()"></button>
                </div>
                <div class="modal-body p-0 bg-secondary bg-opacity-10 d-flex align-items-center justify-content-center"
                    style="overflow: hidden;">
                    <iframe id="previewFrame" src="" width="100%" height="100%" style="border: none;"></iframe>
                </div>
                <div class="modal-footer bg-light border-0 p-3 text-end d-flex justify-content-between">
                    <a id="btnOpenExternal" href="#" target="_blank" class="btn btn-primary rounded-pill px-4"><i
                            class="bi bi-box-arrow-up-right me-1"></i> Buka di Tab Baru</a>
                    <button type="button" class="btn btn-dark rounded-pill px-4" data-bs-dismiss="modal"
                        onclick="closePreview()">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function previewPanduan(judul, link) {
            document.getElementById('modalPreviewLabel').innerHTML = '<i class="bi bi-file-earmark-pdf text-danger me-2"></i> ' + judul;

            // Optimasi link Google Drive untuk iframe (ubah /view menjadi /preview)
            let iframeLink = link;
            if (iframeLink.includes('drive.google.com') && iframeLink.includes('/view')) {
                iframeLink = iframeLink.replace('/view', '/preview');
            }

            document.getElementById('previewFrame').src = iframeLink;
            document.getElementById('btnOpenExternal').href = link;

            var modal = new bootstrap.Modal(document.getElementById('modalPreview'));
            modal.show();
        }

        function closePreview() {
            // Hapus src saat ditutup agar tidak membebani memori
            document.getElementById('previewFrame').src = '';
        }

        // Pastikan src dihapus jika modal ditutup melalui area luar modal (backdrop)
        document.addEventListener('DOMContentLoaded', function () {
            var modalPreviewEl = document.getElementById('modalPreview');
            if (modalPreviewEl) {
                modalPreviewEl.addEventListener('hidden.bs.modal', function (event) {
                    closePreview();
                });
            }
        });
    </script>

    </body>

    </html>