<div class="main-content p-4" style="background: #f8fafc; min-height: 100vh;">
    <div class="container-fluid">
        <!-- 1. Header Area -->
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="fw-bold mb-1" style="color: var(--p-dark);">Input Stok & Batch Obat</h2>
                <p class="text-secondary mb-0">Manajemen masuknya stok baru dan tanggal kadaluarsa (FEFO)</p>
            </div>
            <div class="d-flex gap-2">
                <a href="<?= site_url('uks') ?>" class="btn btn-outline-secondary px-4 rounded-pill">
                    <i class="bi bi-arrow-left me-2"></i> Dashboard
                </a>
                <button class="btn btn-dark px-4 rounded-pill shadow-sm" data-bs-toggle="modal"
                    data-bs-target="#modalStok">
                    <i class="bi bi-plus-circle me-2"></i> Tambah Stok Batch Baru
                </button>
            </div>
        </div>

        <!-- 2. Section: History Batches -->
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
            <div class="card-header bg-white border-0 py-3">
                <h6 class="fw-bold mb-0 text-secondary">Daftar Batch Obat Tersedia</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="px-4 py-3 border-0 text-secondary small text-uppercase">Nama Obat</th>
                                <th class="px-4 py-3 border-0 text-secondary small text-uppercase">Nomor Batch</th>
                                <th class="px-4 py-3 border-0 text-secondary small text-uppercase text-center">Stok Sisa
                                </th>
                                <th class="px-4 py-3 border-0 text-secondary small text-uppercase text-center">Tgl
                                    Kadaluarsa</th>
                                <th class="px-4 py-3 border-0 text-secondary small text-uppercase text-center">Status
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($batch)):
                                foreach ($batch as $b): ?>
                                    <tr>
                                        <td class="px-4 py-3 fw-bold text-dark">
                                            <?= $b->nama_obat ?>
                                        </td>
                                        <td class="px-4 py-3 font-monospace">
                                            <?= $b->no_batch ?>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <?= (int) $b->stok_sisa ?> /
                                            <?= (int) $b->stok_awal ?>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <span class="badge bg-light text-dark fw-normal border">
                                                <?= date('d M Y', strtotime($b->tgl_kadaluarsa)) ?>
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <?php
                                            $today = date('Y-m-d');
                                            $exp = $b->tgl_kadaluarsa;
                                            if ($exp < $today): ?>
                                                <span class="badge bg-danger p-2 rounded-pill small px-3">Sudah Kadaluarsa</span>
                                            <?php elseif ($b->stok_sisa <= 0): ?>
                                                <span class="badge bg-secondary p-2 rounded-pill small px-3">Habis</span>
                                            <?php else: ?>
                                                <span
                                                    class="badge bg-success bg-opacity-10 text-success p-2 rounded-pill small px-3 border border-success border-opacity-25">Aktif</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">Belum ada data stok batch terdaftar.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ================= MODAL TAMBAH STOK (BATCH) ================= -->
<div class="modal fade" id="modalStok" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-dark text-white border-0 p-4">
                <h5 class="modal-title fw-bold">Tambah Stok Masuk</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= site_url('uks/simpan_stok') ?>" method="post">
                <div class="modal-body p-4 bg-light">
                    <div class="row g-4">
                        <div class="col-12">
                            <label class="form-label fw-bold text-secondary">Pilih Obat</label>
                            <select name="id_obat" class="form-select shadow-sm p-3" required>
                                <option value="" disabled selected>-- Pilih Jenis Obat --</option>
                                <?php if (!empty($obat)):
                                    foreach ($obat as $o): ?>
                                        <option value="<?= $o->id_obat ?>">
                                            <?= $o->nama_obat ?>
                                        </option>
                                    <?php endforeach; endif; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary">Nomor Batch / Kode Gudang</label>
                            <input type="text" name="no_batch" class="form-control shadow-sm p-3" required
                                placeholder="Contoh: BT001">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary">Jumlah Diterima (Pcs/Tab)</label>
                            <input type="number" name="stok" class="form-control shadow-sm p-3" required min="1"
                                placeholder="99">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold text-secondary text-danger">Masa Berlaku
                                (Kadaluarsa)</label>
                            <input type="date" name="tgl_kadaluarsa" class="form-control shadow-sm p-3" required>
                            <small class="text-muted d-block mt-2">Sistem UKS memprioritaskan stok yang paling dekat
                                dengan tanggal ini (FEFO).</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-white border-0 p-4">
                    <button type="button" class="btn btn-secondary px-4 py-2" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-dark px-4 py-2 fw-bold shadow-sm">Simpan Stok Masuk</button>
                </div>
            </form>
        </div>
    </div>
</div>