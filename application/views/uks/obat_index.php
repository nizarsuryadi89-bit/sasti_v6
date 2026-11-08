<div class="main-content p-4" style="background: #f8fafc; min-height: 100vh;">
    <div class="container-fluid">
        <!-- 1. Header Area -->
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="fw-bold mb-1" style="color: var(--p-dark);">Master Data Obat</h2>
                <p class="text-secondary mb-0">Kelola daftar obat-obatan yang tersedia di UKS</p>
            </div>
            <div class="d-flex gap-2">
                <a href="<?= site_url('uks') ?>" class="btn btn-outline-secondary px-4 rounded-pill">
                    <i class="bi bi-arrow-left me-2"></i> Dashboard
                </a>
                <button class="btn btn-primary px-4 rounded-pill shadow-sm" data-bs-toggle="modal"
                    data-bs-target="#modalObat" onclick="resetForm()">
                    <i class="bi bi-plus-lg me-2"></i> Tambah Obat Baru
                </button>
            </div>
        </div>

        <!-- 2. Table Area -->
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="px-4 py-3 border-0 text-secondary small text-uppercase">Nama Obat</th>
                                <th class="px-4 py-3 border-0 text-secondary small text-uppercase">Jenis</th>
                                <th class="px-4 py-3 border-0 text-secondary small text-uppercase">Satuan</th>
                                <th class="px-4 py-3 border-0 text-secondary small text-uppercase">Total Stok</th>
                                <th class="px-4 py-3 border-0 text-secondary small text-uppercase text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($obat)):
                                foreach ($obat as $o): ?>
                                    <tr>
                                        <td class="px-4 py-3">
                                            <div class="fw-bold text-dark">
                                                <?= $o->nama_obat ?>
                                            </div>
                                            <div class="text-muted small">
                                                <?= $o->keterangan ?>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <?= $o->jenis_obat ?>
                                        </td>
                                        <td class="px-4 py-3">
                                            <?= $o->satuan ?>
                                        </td>
                                        <td class="px-4 py-3 font-monospace">
                                            <span
                                                class="badge <?= $o->total_stok > 0 ? 'bg-success' : 'bg-danger' ?> bg-opacity-10 text-<?= $o->total_stok > 0 ? 'success' : 'danger' ?> px-3 py-2 rounded-pill">
                                                <?= (int) $o->total_stok ?>
                                                <?= $o->satuan ?>
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <div class="btn-group gap-2">
                                                <button class="btn btn-sm btn-light border-0 rounded-3"
                                                    onclick='editObat(<?= json_encode($o) ?>)' data-bs-toggle="modal"
                                                    data-bs-target="#modalObat">
                                                    <i class="bi bi-pencil-square text-primary"></i>
                                                </button>
                                                <a href="<?= site_url('uks/hapus_obat/' . $o->id_obat) ?>"
                                                    class="btn btn-sm btn-light border-0 rounded-3"
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus data obat ini?')">
                                                    <i class="bi bi-trash3 text-danger"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">Belum ada data obat terdaftar.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ================= MODAL TAMBAH/EDIT OBAT ================= -->
<div class="modal fade" id="modalObat" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-primary text-white border-0 p-4">
                <h5 class="modal-title fw-bold" id="modalTitle">Tambah Obat Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= site_url('uks/simpan_obat') ?>" method="post" id="formObat">
                <input type="hidden" name="id_obat" id="id_obat">
                <div class="modal-body p-4 bg-light">
                    <div class="row g-4">
                        <div class="col-12">
                            <label class="form-label fw-bold text-secondary">Nama Obat</label>
                            <input type="text" name="nama_obat" id="nama_obat" class="form-control shadow-sm p-3"
                                required placeholder="Contoh: Paracetamol 500mg">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary">Jenis Obat</label>
                            <select name="jenis_obat" id="jenis_obat" class="form-select shadow-sm p-3">
                                <option value="Tablet">Tablet</option>
                                <option value="Kapsul">Kapsul</option>
                                <option value="Sirup">Sirup</option>
                                <option value="Salep">Salep</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary">Satuan</label>
                            <input type="text" name="satuan" id="satuan" class="form-control shadow-sm p-3" required
                                placeholder="Tablet, Pcs, Botol">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold text-secondary">Keterangan / Indikasi</label>
                            <textarea name="keterangan" id="keterangan" class="form-control shadow-sm p-3" rows="3"
                                placeholder="Gunakan untuk meredakan nyeri dan demam..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-white border-0 p-4">
                    <button type="button" class="btn btn-secondary px-4 py-2" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4 py-2 fw-bold shadow-sm">Simpan Data Obat</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function resetForm() {
        $('#formObat')[0].reset();
        $('#id_obat').val('');
        $('#modalTitle').text('Tambah Obat Baru');
    }

    function editObat(data) {
        $('#id_obat').val(data.id_obat);
        $('#nama_obat').val(data.nama_obat);
        $('#jenis_obat').val(data.jenis_obat);
        $('#satuan').val(data.satuan);
        $('#keterangan').val(data.keterangan);
        $('#modalTitle').text('Edit Data Obat');
    }
</script>