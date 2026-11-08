<div class="content-wrapper p-3 p-md-4">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="<?= base_url('home') ?>" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('kelola_web') ?>" class="text-decoration-none">Manajemen Web</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Fasilitas Kampus</li>
                </ol>
            </nav>
            <h3 class="fw-bold text-dark mb-0"><i class="bi bi-building text-info me-2"></i> Sarana & Fasilitas Sekolah</h3>
            <p class="text-muted small mb-0">Publikasikan ruang kelas, laboratorium, lapangan, dan infrastruktur modern SMAN 4.</p>
        </div>
        <button type="button" class="btn btn-info text-white fw-bold rounded-pill px-4 btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahFasilitas">
            <i class="bi bi-plus-lg me-1"></i> Tambah Fasilitas Baru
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

    <!-- Table -->
    <div class="card border-0 rounded-4 shadow-sm p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr class="small text-muted">
                        <th style="width: 100px;">Foto</th>
                        <th>Nama Fasilitas</th>
                        <th>Kategori</th>
                        <th>Deskripsi</th>
                        <th style="width: 80px;">Urutan</th>
                        <th>Status</th>
                        <th class="text-end" style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($fasilitas_list)): ?>
                        <?php foreach ($fasilitas_list as $f): ?>
                            <tr>
                                <td>
                                    <div class="rounded-3 overflow-hidden shadow-sm border bg-light" style="width: 70px; height: 50px;">
                                        <img src="<?= base_url($f->gambar) ?>" alt="Foto" class="w-100 h-100" style="object-fit: cover;" onerror="if(!this.dataset.tried){this.dataset.tried='1'; this.src='https://sman4-tsm.sch.id/<?= $f->gambar ?>';}">
                                    </div>
                                </td>
                                <td class="fw-bold text-dark"><?= htmlspecialchars($f->nama_fasilitas) ?></td>
                                <td><span class="badge bg-info bg-opacity-10 text-info fw-semibold"><?= htmlspecialchars($f->kategori) ?></span></td>
                                <td class="small text-muted" style="max-width: 300px;"><?= htmlspecialchars($f->deskripsi) ?></td>
                                <td class="small fw-bold">#<?= $f->urutan ?></td>
                                <td>
                                    <div class="form-check form-switch d-inline-flex align-items-center gap-2 mb-0">
                                        <input class="form-check-input toggle-status-fasilitas shadow-none" 
                                               type="checkbox" 
                                               role="switch" 
                                               id="switch_fas_<?= $f->id ?>" 
                                               data-id="<?= $f->id ?>" 
                                               <?= ($f->status == 'aktif') ? 'checked' : '' ?>
                                               style="cursor: pointer; width: 2.8em; height: 1.45em;"
                                               title="Klik untuk mengubah status aktif / nonaktif">
                                        <label class="form-check-label mb-0" for="switch_fas_<?= $f->id ?>" id="label_fas_<?= $f->id ?>">
                                            <span class="badge <?= ($f->status == 'aktif') ? 'bg-success' : 'bg-secondary' ?> rounded-pill">
                                                <?= ucfirst($f->status) ?>
                                            </span>
                                        </label>
                                    </div>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <button type="button" class="btn btn-sm btn-outline-primary btn-edit-fas" 
                                                data-id="<?= $f->id ?>" 
                                                data-nama="<?= htmlspecialchars($f->nama_fasilitas) ?>" 
                                                data-kategori="<?= htmlspecialchars($f->kategori) ?>" 
                                                data-deskripsi="<?= htmlspecialchars($f->deskripsi) ?>" 
                                                data-urutan="<?= $f->urutan ?>" 
                                                data-status="<?= $f->status ?>" 
                                                data-gambar="<?= $f->gambar ?>" 
                                                data-gambar-url="<?= base_url($f->gambar) ?>" 
                                                title="Edit Fasilitas">
                                            <i class="bi bi-pencil-square me-1"></i> Edit
                                        </button>
                                        <a href="<?= base_url('kelola_web/hapus_fasilitas/' . $f->id) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus fasilitas ini?')" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="7" class="text-center text-muted p-4">Belum ada fasilitas terdaftar.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Fasilitas -->
<div class="modal fade" id="modalTambahFasilitas" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold text-primary"><i class="bi bi-building-add me-2"></i> Tambah Fasilitas Kampus</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('kelola_web/simpan_fasilitas') ?>" method="POST" enctype="multipart/form-data">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Fasilitas</label>
                        <input type="text" name="nama_fasilitas" class="form-control rounded-3" placeholder="Contoh: Lapang Olahraga & Basket" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Kategori</label>
                        <input type="text" name="kategori" class="form-control rounded-3" placeholder="Contoh: Olahraga / Laboratorium / Ruang Kelas" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-primary">Foto Fasilitas (JPG / PNG / WEBP)</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Deskripsi Fasilitas</label>
                        <textarea name="deskripsi" rows="2" class="form-control" placeholder="Uraian ringkas fasilitas..."></textarea>
                    </div>
                    <div class="row g-2 mb-0">
                        <div class="col-6">
                            <label class="form-label small fw-bold">No. Urut</label>
                            <input type="number" name="urutan" class="form-control form-control-sm" value="<?= count($fasilitas_list) + 1 ?>">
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
                    <button type="submit" class="btn btn-info text-white fw-bold rounded-pill px-4">Simpan Fasilitas</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Fasilitas -->
<div class="modal fade" id="modalEditFasilitas" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold text-primary"><i class="bi bi-pencil-square me-2 text-warning"></i> Edit & Update Fasilitas</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('kelola_web/simpan_fasilitas') ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" id="edit_fas_id">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold d-block">Foto Fasilitas Saat Ini</label>
                        <div class="border rounded-3 p-2 bg-light text-center">
                            <img id="edit_fas_preview" src="" alt="Preview" class="img-fluid rounded-2 shadow-sm" style="max-height: 120px; width: 100%; object-fit: cover;" onerror="if(!this.dataset.tried){this.dataset.tried='1'; this.src='https://sman4-tsm.sch.id/' + document.getElementById('edit_fas_gambar_path').value;}">
                            <input type="hidden" id="edit_fas_gambar_path">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-primary">Ganti Foto Fasilitas (Opsional)</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                        <div class="form-text small">Biarkan kosong jika tidak ingin mengubah foto.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Fasilitas</label>
                        <input type="text" name="nama_fasilitas" id="edit_fas_nama" class="form-control rounded-3" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Kategori</label>
                        <input type="text" name="kategori" id="edit_fas_kategori" class="form-control rounded-3" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Deskripsi Fasilitas</label>
                        <textarea name="deskripsi" id="edit_fas_deskripsi" rows="2" class="form-control"></textarea>
                    </div>
                    <div class="row g-2 mb-0">
                        <div class="col-6">
                            <label class="form-label small fw-bold">No. Urut</label>
                            <input type="number" name="urutan" id="edit_fas_urutan" class="form-control form-control-sm">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Status</label>
                            <select name="status" id="edit_fas_status" class="form-select form-select-sm">
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top p-3">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-bold rounded-pill px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const editBtns = document.querySelectorAll('.btn-edit-fas');
    const modalEl = document.getElementById('modalEditFasilitas');

    editBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('edit_fas_id').value = this.dataset.id;
            document.getElementById('edit_fas_nama').value = this.dataset.nama;
            document.getElementById('edit_fas_kategori').value = this.dataset.kategori;
            document.getElementById('edit_fas_deskripsi').value = this.dataset.deskripsi;
            document.getElementById('edit_fas_urutan').value = this.dataset.urutan;
            document.getElementById('edit_fas_status').value = this.dataset.status;

            const preview = document.getElementById('edit_fas_preview');
            preview.dataset.tried = '';
            preview.src = this.dataset.gambarUrl;
            document.getElementById('edit_fas_gambar_path').value = this.dataset.gambar;

            if (typeof bootstrap !== 'undefined') {
                const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                modal.show();
            } else if (typeof $ !== 'undefined') {
                $('#modalEditFasilitas').modal('show');
            }
        });
    });

    // Toggle Status Fasilitas via AJAX
    const statusToggles = document.querySelectorAll('.toggle-status-fasilitas');
    statusToggles.forEach(toggle => {
        toggle.addEventListener('change', function() {
            const fasId = this.dataset.id;
            const isChecked = this.checked;
            const labelEl = document.getElementById('label_fas_' + fasId);
            const originalChecked = !isChecked;

            this.disabled = true;

            fetch('<?= base_url("kelola_web/toggle_status_fasilitas/") ?>' + fasId, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: 'id=' + encodeURIComponent(fasId)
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
                            title: data.message || 'Status fasilitas diperbarui'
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
