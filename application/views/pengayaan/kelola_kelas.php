<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-0 fw-bold outfit">Kelola Kelas Pengayaan (TKA)</h3>
            <p class="text-muted mb-0">Manajemen kelas campuran untuk persiapan tes akademik</p>
        </div>
        <button class="btn btn-primary rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahKelas">
            <i class="bi bi-plus-lg me-2"></i>Tambah Kelas
        </button>
    </div>

    <?php if($this->session->flashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i><?= $this->session->flashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm" style="border-radius: 16px;">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="rounded-start-3 px-4">Nama Kelas</th>
                            <th>Guru Pengajar</th>
                            <th class="text-end rounded-end-3 px-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($kelas)): ?>
                        <tr>
                            <td colspan="3" class="text-center py-4 text-muted">Belum ada data kelas pengayaan.</td>
                        </tr>
                        <?php endif; ?>
                        
                        <?php foreach($kelas as $k): ?>
                        <tr>
                            <td class="px-4 fw-bold text-dark"><?= htmlspecialchars($k->nama_kelas ?? '') ?></td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                        <i class="bi bi-person-fill"></i>
                                    </div>
                                    <?= htmlspecialchars($k->nama_guru ?? '(Belum ada guru)') ?>
                                </div>
                            </td>
                            <td class="text-end px-4">
                                <a href="<?= base_url('pengayaan/kelola/'.$k->id_pengayaan_kelas) ?>" class="btn btn-sm btn-info rounded-pill px-3 text-white shadow-sm me-2">
                                    <i class="bi bi-people-fill me-1"></i> Kelola Peserta & Jadwal
                                </a>
                                <button class="btn btn-sm btn-warning rounded-pill px-3 text-white shadow-sm me-2" data-bs-toggle="modal" data-bs-target="#modalEditKelas<?= $k->id_pengayaan_kelas ?>">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <a href="<?= base_url('pengayaan/hapus_kelas/'.$k->id_pengayaan_kelas) ?>" class="btn btn-sm btn-danger rounded-pill px-3 shadow-sm" onclick="return confirm('Yakin ingin menghapus kelas ini? Semua data peserta dan jadwal akan ikut terhapus.')">
                                    <i class="bi bi-trash-fill"></i>
                                </a>
                            </td>
                        </tr>


                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambahKelas" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form action="<?= base_url('pengayaan/simpan_kelas') ?>" method="post" class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
            <div class="modal-header border-0 bg-light p-4">
                <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle-fill me-2 text-primary"></i>Tambah Kelas Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-bold">Nama Kelas TKA</label>
                    <input type="text" name="nama_kelas" class="form-control rounded-3" placeholder="Contoh: TKA Soshum 1" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Guru Pengajar</label>
                    <select name="id_guru" class="form-select rounded-3" required>
                        <option value="">Pilih Guru...</option>
                        <?php foreach($guru as $g): ?>
                        <option value="<?= $g->guru_id ?>"><?= htmlspecialchars($g->guru_namalengkap ?? '') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="modal-footer border-0 p-4">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan Kelas</button>
            </div>
        </form>
    </div>
</div>

<!-- Kumpulan Modal Edit (Ditaruh di luar tabel agar tidak terjadi bug rendering Bootstrap) -->
<?php if(!empty($kelas)): ?>
    <?php foreach($kelas as $k): ?>
    <div class="modal fade" id="modalEditKelas<?= $k->id_pengayaan_kelas ?>" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form action="<?= base_url('pengayaan/simpan_kelas') ?>" method="post" class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                <div class="modal-header border-0 bg-light p-4">
                    <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2 text-warning"></i>Edit Kelas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" name="id_pengayaan_kelas" value="<?= $k->id_pengayaan_kelas ?>">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Kelas TKA</label>
                        <input type="text" name="nama_kelas" class="form-control rounded-3" value="<?= htmlspecialchars($k->nama_kelas ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Guru Pengajar</label>
                        <select name="id_guru" class="form-select rounded-3" required>
                            <option value="">Pilih Guru...</option>
                            <?php foreach($guru as $g): ?>
                            <option value="<?= $g->guru_id ?>" <?= $g->guru_id == $k->id_guru ? 'selected' : '' ?>><?= htmlspecialchars($g->guru_namalengkap ?? '') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
    <?php endforeach; ?>
<?php endif; ?>
