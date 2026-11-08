<div class="content-wrapper p-3 p-md-4">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="<?= base_url('home') ?>" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('kelola_web') ?>" class="text-decoration-none">Manajemen Web</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Prestasi Sekolah</li>
                </ol>
            </nav>
            <h3 class="fw-bold text-dark mb-0"><i class="bi bi-trophy text-danger me-2"></i> Kelola Prestasi Siswa & Sekolah</h3>
            <p class="text-muted small mb-0">Catatan raihan medali, juara olimpiade, olahraga, dan seni.</p>
        </div>
        <button type="button" class="btn btn-danger fw-bold rounded-pill px-4 btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahPrestasi">
            <i class="bi bi-plus-lg me-1"></i> Tambah Prestasi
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
                        <th style="width: 70px;">Foto</th>
                        <th>Nama Kejuaraan / Prestasi</th>
                        <th>Peraih</th>
                        <th>Tingkat</th>
                        <th>Tahun</th>
                        <th>Kategori</th>
                        <th class="text-end" style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($prestasi_list)): ?>
                        <?php foreach ($prestasi_list as $p): ?>
                            <tr>
                                <td>
                                    <div class="rounded-3 overflow-hidden shadow-sm border bg-light d-flex align-items-center justify-content-center" style="height: 50px; width: 65px;">
                                        <?php if (!empty($p->gambar)): ?>
                                            <img src="<?= base_url($p->gambar) ?>" alt="<?= htmlspecialchars($p->judul_prestasi) ?>" class="w-100 h-100" style="object-fit: cover;" onerror="if(!this.dataset.tried){this.dataset.tried='1'; this.src='https://sman4-tsm.sch.id/<?= $p->gambar ?>';}">
                                        <?php else: ?>
                                            <i class="bi bi-trophy text-danger fs-5"></i>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold text-primary mb-1"><?= htmlspecialchars($p->judul_prestasi) ?></div>
                                    <?php if (!empty($p->deskripsi)): ?>
                                        <small class="text-muted"><?= htmlspecialchars($p->deskripsi) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-semibold text-dark"><i class="bi bi-person me-1 text-warning"></i> <?= htmlspecialchars($p->peraih) ?></td>
                                <td><span class="badge bg-warning text-dark fw-bold"><?= htmlspecialchars($p->tingkat) ?></span></td>
                                <td class="small fw-bold"><?= htmlspecialchars($p->tahun) ?></td>
                                <td><span class="badge bg-light text-muted border"><?= htmlspecialchars($p->kategori) ?></span></td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <button type="button" class="btn btn-sm btn-outline-primary btn-edit-pres" 
                                                data-id="<?= $p->id ?>" 
                                                data-judul="<?= htmlspecialchars($p->judul_prestasi) ?>" 
                                                data-peraih="<?= htmlspecialchars($p->peraih) ?>" 
                                                data-tingkat="<?= htmlspecialchars($p->tingkat) ?>" 
                                                data-tahun="<?= htmlspecialchars($p->tahun) ?>" 
                                                data-kategori="<?= htmlspecialchars($p->kategori) ?>" 
                                                data-deskripsi="<?= htmlspecialchars($p->deskripsi) ?>" 
                                                data-gambar="<?= $p->gambar ?>" 
                                                data-gambar-url="<?= !empty($p->gambar) ? base_url($p->gambar) : '' ?>" 
                                                title="Edit Prestasi">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <a href="<?= base_url('kelola_web/hapus_prestasi/' . $p->id) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus prestasi ini?')" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="7" class="text-center text-muted p-4">Belum ada prestasi terdaftar.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Prestasi -->
<div class="modal fade" id="modalTambahPrestasi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom bg-light">
                <h5 class="modal-title fw-bold text-primary"><i class="bi bi-award me-2"></i> Tambah Prestasi Baru</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('kelola_web/simpan_prestasi') ?>" method="POST" enctype="multipart/form-data">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Judul Prestasi / Kejuaraan</label>
                        <input type="text" name="judul_prestasi" class="form-control rounded-3" placeholder="Contoh: Juara 1 O2SN Cabor Taekwondo" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Peraih (Siswa / Tim)</label>
                        <input type="text" name="peraih" class="form-control rounded-3" placeholder="Nama siswa atau tim ekstrakurikuler..." required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Tingkat</label>
                            <select name="tingkat" class="form-select form-select-sm">
                                <option value="Kota Tasikmalaya">Kota Tasikmalaya</option>
                                <option value="Priangan Timur">Priangan Timur</option>
                                <option value="Jawa Barat">Jawa Barat</option>
                                <option value="Nasional">Nasional</option>
                                <option value="Internasional">Internasional</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Tahun</label>
                            <input type="text" name="tahun" class="form-control form-control-sm" value="<?= date('Y') ?>" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Kategori</label>
                        <select name="kategori" class="form-select form-select-sm">
                            <option value="Olahraga">Olahraga</option>
                            <option value="Sains & Akademik">Sains & Akademik</option>
                            <option value="Seni & Budaya">Seni & Budaya</option>
                            <option value="Keagamaan">Keagamaan</option>
                            <option value="Non-Akademik">Non-Akademik Lainnya</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-primary"><i class="bi bi-camera me-1"></i> Foto Piagam / Dokumentasi (Opsional)</label>
                        <input type="file" name="gambar" class="form-control" accept="image/png, image/jpeg, image/jpg, image/webp">
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">Deskripsi Tambahan</label>
                        <textarea name="deskripsi" rows="2" class="form-control" placeholder="Penyelenggara, medali yang didapat..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top p-3">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger fw-bold rounded-pill px-4">Simpan Prestasi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Prestasi -->
<div class="modal fade" id="modalEditPrestasi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom bg-light">
                <h5 class="modal-title fw-bold text-primary"><i class="bi bi-pencil-square me-2 text-warning"></i> Edit Prestasi Siswa</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('kelola_web/simpan_prestasi') ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" id="edit_pres_id">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Judul Prestasi / Kejuaraan</label>
                        <input type="text" name="judul_prestasi" id="edit_pres_judul" class="form-control rounded-3" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Peraih (Siswa / Tim)</label>
                        <input type="text" name="peraih" id="edit_pres_peraih" class="form-control rounded-3" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Tingkat</label>
                            <select name="tingkat" id="edit_pres_tingkat" class="form-select form-select-sm">
                                <option value="Kota Tasikmalaya">Kota Tasikmalaya</option>
                                <option value="Priangan Timur">Priangan Timur</option>
                                <option value="Jawa Barat">Jawa Barat</option>
                                <option value="Nasional">Nasional</option>
                                <option value="Internasional">Internasional</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Tahun</label>
                            <input type="text" name="tahun" id="edit_pres_tahun" class="form-control form-control-sm" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Kategori</label>
                        <select name="kategori" id="edit_pres_kategori" class="form-select form-select-sm">
                            <option value="Olahraga">Olahraga</option>
                            <option value="Sains & Akademik">Sains & Akademik</option>
                            <option value="Seni & Budaya">Seni & Budaya</option>
                            <option value="Keagamaan">Keagamaan</option>
                            <option value="Non-Akademik">Non-Akademik Lainnya</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-primary"><i class="bi bi-camera me-1"></i> Ganti Foto Piagam / Dokumentasi</label>
                        <input type="file" name="gambar" class="form-control" accept="image/png, image/jpeg, image/jpg, image/webp">
                        <div class="form-text small text-muted">Biarkan kosong jika tidak ingin mengubah foto.</div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">Deskripsi Tambahan</label>
                        <textarea name="deskripsi" id="edit_pres_deskripsi" rows="2" class="form-control"></textarea>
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
    const editBtns = document.querySelectorAll('.btn-edit-pres');
    const modalEl = document.getElementById('modalEditPrestasi');

    editBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('edit_pres_id').value = this.dataset.id;
            document.getElementById('edit_pres_judul').value = this.dataset.judul;
            document.getElementById('edit_pres_peraih').value = this.dataset.peraih;
            document.getElementById('edit_pres_tingkat').value = this.dataset.tingkat;
            document.getElementById('edit_pres_tahun').value = this.dataset.tahun;
            document.getElementById('edit_pres_kategori').value = this.dataset.kategori;
            document.getElementById('edit_pres_deskripsi').value = this.dataset.deskripsi;

            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                modal.show();
            } else if (typeof $ !== 'undefined') {
                $('#modalEditPrestasi').modal('show');
            }
        });
    });
});
</script>
