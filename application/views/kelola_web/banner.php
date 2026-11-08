<div class="content-wrapper p-3 p-md-4">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="<?= base_url('home') ?>" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('kelola_web') ?>" class="text-decoration-none">Manajemen Web</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Slider Banner</li>
                </ol>
            </nav>
            <h3 class="fw-bold text-dark mb-0"><i class="bi bi-images text-warning me-2"></i> Kelola Slider Hero Beranda</h3>
            <p class="text-muted small mb-0">Atur gambar banner beranda website dengan gambar tajam dan teks inspiratif.</p>
        </div>
        <button type="button" class="btn btn-primary fw-bold rounded-pill px-4 btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahBanner">
            <i class="bi bi-plus-lg me-1"></i> Tambah Banner Baru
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
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm d-flex align-items-center mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill fs-5 me-2"></i>
            <div><?= $this->session->flashdata('error') ?></div>
            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Banner Table -->
    <div class="card border-0 rounded-4 shadow-sm p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr class="small text-muted">
                        <th style="width: 80px;">Urutan</th>
                        <th style="width: 180px;">Pratinjau</th>
                        <th>Judul & Subjudul</th>
                        <th>Link Aksi</th>
                        <th>Status</th>
                        <th class="text-end" style="width: 220px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($banners)): ?>
                        <?php foreach ($banners as $b): ?>
                            <tr>
                                <td class="fw-bold text-center">
                                    <span class="badge bg-light text-dark border px-2 py-1">#<?= $b->urutan ?></span>
                                </td>
                                <td>
                                    <div class="rounded-3 overflow-hidden shadow-sm border bg-light d-flex align-items-center justify-content-center position-relative" style="height: 75px; width: 150px;">
                                        <img src="<?= base_url($b->gambar) ?>" alt="<?= htmlspecialchars($b->judul) ?>" class="w-100 h-100" style="object-fit: cover;" onerror="if(!this.dataset.tried){this.dataset.tried='1'; this.src='https://sman4-tsm.sch.id/<?= $b->gambar ?>';} else { this.style.display='none'; this.nextElementSibling.style.display='flex'; }">
                                        <div class="position-absolute top-0 start-0 w-100 h-100 bg-light flex-column align-items-center justify-content-center text-muted" style="display: none;">
                                            <i class="bi bi-image fs-4"></i>
                                            <span style="font-size: 10px;">Belum Ada Gambar</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($b->judul) ?></div>
                                    <small class="text-muted"><?= htmlspecialchars($b->subjudul) ?></small>
                                </td>
                                <td>
                                    <code class="small text-primary"><?= htmlspecialchars($b->link_url) ?></code>
                                </td>
                                <td>
                                    <div class="form-check form-switch d-inline-flex align-items-center gap-2 mb-0">
                                        <input class="form-check-input toggle-status-banner shadow-none" 
                                               type="checkbox" 
                                               role="switch" 
                                               id="switch_banner_<?= $b->id ?>" 
                                               data-id="<?= $b->id ?>" 
                                               <?= ($b->status == 'aktif') ? 'checked' : '' ?>
                                               style="cursor: pointer; width: 2.8em; height: 1.45em;"
                                               title="Klik untuk mengubah status aktif / nonaktif">
                                        <label class="form-check-label mb-0" for="switch_banner_<?= $b->id ?>" id="label_banner_<?= $b->id ?>">
                                            <span class="badge <?= ($b->status == 'aktif') ? 'bg-success' : 'bg-secondary' ?> rounded-pill">
                                                <?= ucfirst($b->status) ?>
                                            </span>
                                        </label>
                                    </div>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex align-items-center gap-1">
                                        <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 btn-edit-banner" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#modalEditBanner"
                                                data-id="<?= $b->id ?>" 
                                                data-judul="<?= htmlspecialchars($b->judul) ?>" 
                                                data-subjudul="<?= htmlspecialchars($b->subjudul) ?>" 
                                                data-gambar="<?= $b->gambar ?>" 
                                                data-gambar-url="<?= base_url($b->gambar) ?>" 
                                                data-link="<?= htmlspecialchars($b->link_url) ?>" 
                                                data-urutan="<?= $b->urutan ?>" 
                                                data-status="<?= $b->status ?>" 
                                                title="Edit & Ganti Gambar Banner">
                                            <i class="bi bi-pencil-square me-1"></i> Edit & Ganti Gambar
                                        </button>
                                        <a href="<?= base_url('kelola_web/hapus_banner/' . $b->id) ?>" class="btn btn-sm btn-outline-danger rounded-circle" onclick="return confirm('Hapus banner ini?')" title="Hapus Banner" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="text-center text-muted p-4">Belum ada banner terdaftar.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Banner -->
<div class="modal fade" id="modalTambahBanner" tabindex="-1" aria-labelledby="modalBannerLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom bg-light">
                <h5 class="modal-title fw-bold text-primary" id="modalBannerLabel"><i class="bi bi-image me-2"></i> Tambah Banner Hero Baru</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('kelola_web/simpan_banner') ?>" method="POST" enctype="multipart/form-data">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Judul Banner</label>
                        <input type="text" name="judul" class="form-control rounded-3" placeholder="Contoh: SMAN 4 TASIKMALAYA" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Subjudul / Deskripsi Singkat</label>
                        <input type="text" name="subjudul" class="form-control rounded-3" placeholder="Contoh: Patas Teratas, Patas Berkualitas">
                    </div>
                    <div class="mb-3 p-3 bg-light rounded-3 border">
                        <label class="form-label small fw-bold text-primary"><i class="bi bi-cloud-arrow-up-fill me-1"></i> Pilih Gambar Banner (PNG / JPG / WEBP)</label>
                        <input type="file" name="gambar" class="form-control" accept="image/png, image/jpeg, image/jpg, image/webp" required onchange="previewTambahBanner(this)">
                        <div class="form-text small text-muted">Rekomendasi resolusi banner: 1600 x 600 px (Rasio ~16:6 atau 16:9).</div>
                        <div id="tambah_banner_preview_box" class="mt-2 text-center" style="display: none;">
                            <img id="tambah_banner_preview" src="" alt="Pratinjau" class="img-fluid rounded-2 border shadow-sm" style="max-height: 120px; width: 100%; object-fit: cover;">
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-8">
                            <label class="form-label small fw-bold">Link Tombol (Opsional)</label>
                            <input type="text" name="link_url" class="form-control form-control-sm" value="#">
                        </div>
                        <div class="col-4">
                            <label class="form-label small fw-bold">No. Urut</label>
                            <input type="number" name="urutan" class="form-control form-control-sm" value="<?= count($banners) + 1 ?>">
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">Status Tayang</label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="aktif">Aktif (Ditampilkan)</option>
                            <option value="nonaktif">Nonaktif (Disembunyikan)</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-top p-3">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-bold rounded-pill px-4">Upload Banner</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit / Update Banner & Ganti Gambar -->
<div class="modal fade" id="modalEditBanner" tabindex="-1" aria-labelledby="modalEditBannerLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom bg-light">
                <h5 class="modal-title fw-bold text-primary" id="modalEditBannerLabel"><i class="bi bi-pencil-square me-2 text-warning"></i> Edit Banner & Upload Gambar</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('kelola_web/simpan_banner') ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" id="edit_banner_id">
                <div class="modal-body p-4">
                    <!-- Preview Banner Saat Ini -->
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label small fw-bold mb-0 text-muted">Gambar Banner Saat Ini</label>
                            <span id="edit_banner_preview_badge"></span>
                        </div>
                        <div class="border rounded-3 p-2 bg-light text-center">
                            <img id="edit_banner_preview" src="" alt="Preview" class="img-fluid rounded-2 shadow-sm" style="max-height: 130px; width: 100%; object-fit: cover;" onerror="if(!this.dataset.tried){this.dataset.tried='1'; this.src='https://sman4-tsm.sch.id/' + document.getElementById('edit_banner_gambar_path').value;}">
                            <input type="hidden" id="edit_banner_gambar_path">
                            <div class="small text-muted mt-1 font-monospace" id="edit_banner_filename" style="font-size: 11px;"></div>
                        </div>
                    </div>

                    <!-- Input Ganti Gambar Baru -->
                    <div class="mb-3 p-3 bg-light rounded-3 border">
                        <label class="form-label small fw-bold text-primary mb-1"><i class="bi bi-cloud-arrow-up-fill me-1"></i> Upload / Ganti Gambar Banner Baru (PNG / JPG / WEBP)</label>
                        <input type="file" name="gambar" class="form-control" accept="image/png, image/jpeg, image/jpg, image/webp" onchange="previewEditBanner(this)">
                        <div class="form-text small text-muted mt-1">Biarkan kosong jika tetap menggunakan gambar lama di atas.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Judul Banner</label>
                        <input type="text" name="judul" id="edit_banner_judul" class="form-control rounded-3" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Subjudul / Deskripsi Singkat</label>
                        <input type="text" name="subjudul" id="edit_banner_subjudul" class="form-control rounded-3">
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-8">
                            <label class="form-label small fw-bold">Link Tombol (Opsional)</label>
                            <input type="text" name="link_url" id="edit_banner_link" class="form-control form-control-sm">
                        </div>
                        <div class="col-4">
                            <label class="form-label small fw-bold">No. Urut</label>
                            <input type="number" name="urutan" id="edit_banner_urutan" class="form-control form-control-sm">
                        </div>
                    </div>

                    <div class="mb-0">
                        <label class="form-label small fw-bold">Status Tayang</label>
                        <select name="status" id="edit_banner_status" class="form-select form-select-sm">
                            <option value="aktif">Aktif (Ditampilkan)</option>
                            <option value="nonaktif">Nonaktif (Disembunyikan)</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-top p-3">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-bold rounded-pill px-4 shadow-sm"><i class="bi bi-check-lg me-1"></i> Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function previewTambahBanner(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('tambah_banner_preview').src = e.target.result;
            document.getElementById('tambah_banner_preview_box').style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function previewEditBanner(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('edit_banner_preview');
            preview.src = e.target.result;
            document.getElementById('edit_banner_preview_badge').innerHTML = '<span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Gambar Baru Dipilih (' + Math.round(input.files[0].size/1024) + ' KB)</span>';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const editBtns = document.querySelectorAll('.btn-edit-banner');

    editBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('edit_banner_id').value = this.dataset.id;
            document.getElementById('edit_banner_judul').value = this.dataset.judul;
            document.getElementById('edit_banner_subjudul').value = this.dataset.subjudul;
            document.getElementById('edit_banner_link').value = this.dataset.link;
            document.getElementById('edit_banner_urutan').value = this.dataset.urutan;
            document.getElementById('edit_banner_status').value = this.dataset.status;
            
            const preview = document.getElementById('edit_banner_preview');
            preview.dataset.tried = '';
            preview.src = this.dataset.gambarUrl;
            document.getElementById('edit_banner_gambar_path').value = this.dataset.gambar;
            document.getElementById('edit_banner_filename').textContent = this.dataset.gambar;
            document.getElementById('edit_banner_preview_badge').innerHTML = '';
        });
    });

    // Toggle Status Aktif / Nonaktif via AJAX
    const statusToggles = document.querySelectorAll('.toggle-status-banner');
    statusToggles.forEach(toggle => {
        toggle.addEventListener('change', function() {
            const bannerId = this.dataset.id;
            const isChecked = this.checked;
            const labelEl = document.getElementById('label_banner_' + bannerId);
            const originalChecked = !isChecked;

            // Visual feedback pending
            this.disabled = true;

            fetch('<?= base_url("kelola_web/toggle_status_banner/") ?>' + bannerId, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: 'id=' + encodeURIComponent(bannerId)
            })
            .then(res => res.json())
            .then(data => {
                this.disabled = false;
                if (data.status === 'success') {
                    if (labelEl && data.badge_html) {
                        labelEl.innerHTML = data.badge_html;
                    }
                    if (typeof Swal !== 'undefined') {
                        const Toast = Swal.mixin({
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 2000,
                            timerProgressBar: true
                        });
                        Toast.fire({
                            icon: 'success',
                            title: data.message || 'Status banner diperbarui'
                        });
                    }
                } else {
                    this.checked = originalChecked;
                    alert(data.message || 'Gagal mengubah status');
                }
            })
            .catch(err => {
                this.disabled = false;
                this.checked = originalChecked;
                console.error(err);
                alert('Terjadi kendala jaringan saat memperbarui status.');
            });
        });
    });
});
</script>
