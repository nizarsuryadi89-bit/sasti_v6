<div class="container-fluid px-3 px-md-4 py-4">
    <?php $this->load->view('kurikulum/header_context'); ?>

    <!-- Flashdata Alerts -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> <?= $this->session->flashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= $this->session->flashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Header Periode Akademik & Blok -->
    <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
        <div class="card-body p-3 p-md-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <h5 class="fw-bold text-dark mb-1 outfit">
                        <i class="bi bi-sliders text-primary me-2"></i> Konfigurasi Konteks Akademik & Blok Pembelajaran
                    </h5>
                    <p class="text-muted small mb-0">Kelola siklus periode pembelajaran, semester, dan blok kurikulum. Sistem memastikan hanya ada <b>satu periode aktif</b> yang menjadi acuan KBM.</p>
                </div>
                <button type="button" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahPeriode">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Periode Blok Baru
                </button>
            </div>
        </div>
    </div>

    <!-- Active Context Highlight Card -->
    <?php if ($context): ?>
        <div class="card border-0 shadow-sm rounded-4 mb-4 text-white p-4" style="background: linear-gradient(135deg, #065f46 0%, #059669 50%, #10b981 100%);">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <span class="badge bg-white text-success rounded-pill px-3 py-1 fw-bold mb-2">
                        <i class="bi bi-check-circle-fill me-1"></i> PERIODE AKADEMIK SEDANG AKTIF
                    </span>
                    <h3 class="fw-bold mb-1 outfit"><?= htmlspecialchars($context->name) ?> (Semester <?= htmlspecialchars($context->semester) ?>)</h3>
                    <p class="mb-0 text-white-50 small">
                        Tahun Ajaran: <b><?= htmlspecialchars($context->tahun_ajaran ?? '2026/2027') ?></b> |
                        Rentang Waktu: <b><?= date('d-m-Y', strtotime($context->start_date)) ?></b> s.d. <b><?= date('d-m-Y', strtotime($context->end_date)) ?></b>
                    </p>
                </div>
                <div>
                    <span class="badge bg-white text-success border rounded-pill px-3 py-2 fw-bold" style="font-size: 0.9rem;">
                        <i class="bi bi-shield-check me-1"></i> Status: AKTIF
                    </span>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- DAFTAR PERIODE BLOK TABLE -->
    <div class="card border-0 shadow-sm rounded-4 bg-white">
        <div class="card-header bg-transparent border-0 p-4 pb-0">
            <h5 class="fw-bold text-dark mb-0 outfit">Riwayat & Daftar Seluruh Periode Akademik</h5>
        </div>
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="border-0 rounded-start-3 text-secondary small fw-bold">TAHUN AJARAN</th>
                            <th class="border-0 text-secondary small fw-bold">SEMESTER</th>
                            <th class="border-0 text-secondary small fw-bold">NAMA BLOK</th>
                            <th class="border-0 text-secondary small fw-bold">TANGGAL MULAI</th>
                            <th class="border-0 text-secondary small fw-bold">TANGGAL SELESAI</th>
                            <th class="border-0 text-secondary small fw-bold text-center">STATUS</th>
                            <th class="border-0 rounded-end-3 text-secondary small fw-bold text-end">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($periods as $p): ?>
                            <tr>
                                <td>
                                    <span class="fw-bold text-dark"><?= htmlspecialchars($p->tahun_ajaran ?: '2026/2027') ?></span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-secondary border rounded-pill px-2.5 py-1">
                                        <?= htmlspecialchars($p->semester) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-bold text-primary"><?= htmlspecialchars($p->name) ?></div>
                                </td>
                                <td>
                                    <span class="small text-dark"><?= date('d-m-Y', strtotime($p->start_date)) ?></span>
                                </td>
                                <td>
                                    <span class="small text-dark"><?= date('d-m-Y', strtotime($p->end_date)) ?></span>
                                </td>
                                <td class="text-center">
                                    <?php if ($p->status == 'aktif'): ?>
                                        <span class="badge bg-success text-white rounded-pill px-3 py-1.5 fw-bold">
                                            <i class="bi bi-check-circle-fill me-1"></i> Aktif
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-light text-secondary border rounded-pill px-3 py-1.5">
                                            Non Aktif
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <?php if ($p->status != 'aktif'): ?>
                                        <a href="<?= base_url('kurikulum/aktifkan_periode/' . $p->id) ?>" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold shadow-sm" onclick="return confirm('Apakah Anda yakin ingin mengaktifkan periode ini sebagai acuan aktif?')">
                                            <i class="bi bi-check2 me-1"></i> Aktifkan
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted small fw-semibold">
                                            <i class="bi bi-dot text-success fs-5"></i> Sedang Berjalan
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Periode Akademik / Blok -->
<div class="modal fade" id="modalTambahPeriode" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <form method="POST" action="<?= base_url('kurikulum/simpan_periode') ?>">
                <div class="modal-header border-0 p-4 pb-0">
                    <h5 class="modal-title fw-bold text-dark outfit">
                        <i class="bi bi-plus-circle-fill text-primary me-2"></i> Tambah Periode Akademik / Blok
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Tahun Ajaran <span class="text-danger">*</span></label>
                        <select name="academic_year_id" class="form-select rounded-pill" required>
                            <?php foreach ($tahun_ajaran as $ta): ?>
                                <option value="<?= $ta->tahun_id ?>" <?= ($ta->status == 'aktif') ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($ta->tahun_ajaran) ?> <?= ($ta->status == 'aktif') ? '(Aktif)' : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Semester <span class="text-danger">*</span></label>
                        <select name="semester" class="form-select rounded-pill" required>
                            <option value="Ganjil">Semester Ganjil</option>
                            <option value="Genap">Semester Genap</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Nama Blok / Periode <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control rounded-pill" placeholder="Contoh: Blok 2 atau Blok 3" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold text-muted">Tanggal Mulai <span class="text-danger">*</span></label>
                            <input type="date" name="start_date" class="form-control rounded-pill" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold text-muted">Tanggal Selesai <span class="text-danger">*</span></label>
                            <input type="date" name="end_date" class="form-control rounded-pill" required>
                        </div>
                    </div>
                    <div class="form-check form-switch mt-2">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="switchAktif">
                        <label class="form-check-label small fw-semibold text-dark" for="switchAktif">Jadikan sebagai Periode Aktif sekarang</label>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-semibold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                        <i class="bi bi-save me-1"></i> Simpan Periode
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
