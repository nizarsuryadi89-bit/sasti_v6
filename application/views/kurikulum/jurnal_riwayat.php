<div class="container-fluid px-3 px-md-4 py-4">
    <?php $this->load->view('kurikulum/header_context'); ?>

    <!-- Flashdata Alerts -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> <?= $this->session->flashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Filter Riwayat Jurnal -->
    <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
        <div class="card-body p-3 p-md-4">
            <form method="GET" action="<?= base_url('kurikulum/jurnal') ?>" class="row g-2 align-items-end">
                <div class="col-6 col-md-3">
                    <label class="form-label small fw-bold text-muted mb-1">Tanggal KBM</label>
                    <input type="date" name="tanggal" class="form-control rounded-pill form-control-sm" value="<?= htmlspecialchars($filters['tanggal'] ?? '') ?>" onchange="this.form.submit()">
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label small fw-bold text-muted mb-1">Kelas</label>
                    <select name="rombel_id" class="form-select rounded-pill form-select-sm" onchange="this.form.submit()">
                        <option value="">Semua Kelas</option>
                        <?php foreach ($rombel_list as $r): ?>
                            <option value="<?= $r->rombel_id ?>" <?= (($filters['rombel_id'] ?? '') == $r->rombel_id) ? 'selected' : '' ?>>
                                Kelas <?= htmlspecialchars($r->rombel_nama) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label small fw-bold text-muted mb-1">Mata Pelajaran</label>
                    <select name="mapel_id" class="form-select rounded-pill form-select-sm" onchange="this.form.submit()">
                        <option value="">Semua Mapel</option>
                        <?php foreach ($mapel_list as $m): ?>
                            <option value="<?= $m->id ?>" <?= (($filters['mapel_id'] ?? '') == $m->id) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($m->nama_mapel) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php if (!empty($is_kurikulum)): ?>
                    <div class="col-6 col-md-3">
                        <label class="form-label small fw-bold text-muted mb-1">Guru</label>
                        <select name="guru_id" class="form-select rounded-pill form-select-sm" onchange="this.form.submit()">
                            <option value="">Semua Guru</option>
                            <?php foreach ($guru_list as $g): ?>
                                <option value="<?= $g->guru_id ?>" <?= ($selected_guru == $g->guru_id) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($g->guru_namalengkap) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endif; ?>
                <div class="col-auto">
                    <a href="<?= base_url('kurikulum/jurnal') ?>" class="btn btn-sm btn-light border rounded-pill px-3">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Riwayat Jurnal Table Card -->
    <div class="card border-0 shadow-sm rounded-4 bg-white">
        <div class="card-header bg-transparent border-0 p-4 pb-2 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h5 class="fw-bold text-dark mb-0 outfit">
                    <i class="bi bi-journal-text text-primary me-2"></i> Riwayat Jurnal KBM Digital
                </h5>
                <span class="text-muted small">Total <b><?= count($jurnal_list) ?></b> jurnal tercatat.</span>
            </div>
            <div>
                <a href="<?= base_url('kurikulum/jadwal_guru') ?>" class="btn btn-primary rounded-pill px-3 btn-sm fw-semibold shadow-sm">
                    <i class="bi bi-plus-circle me-1"></i> Input Jurnal Baru dari Jadwal
                </a>
            </div>
        </div>

        <div class="card-body p-4 pt-2">
            <?php if (empty($jurnal_list)): ?>
                <div class="text-center py-5">
                    <div class="rounded-circle bg-light d-inline-flex p-3 mb-3 text-muted">
                        <i class="bi bi-journal-x fs-1"></i>
                    </div>
                    <h6 class="fw-bold text-dark">Belum Ada Riwayat Jurnal KBM</h6>
                    <p class="text-muted small mb-0">Jurnal KBM yang telah Anda simpan akan muncul di sini.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="tableRiwayatJurnal">
                        <thead class="bg-light">
                            <tr>
                                <th class="border-0 rounded-start-3 text-secondary small fw-bold">TANGGAL & WAKTU</th>
                                <th class="border-0 text-secondary small fw-bold">KELAS & MAPEL</th>
                                <th class="border-0 text-secondary small fw-bold">TOPIK / MATERI</th>
                                <th class="border-0 text-secondary small fw-bold">PRESENSI</th>
                                <th class="border-0 text-secondary small fw-bold">GURU</th>
                                <th class="border-0 rounded-end-3 text-secondary small fw-bold text-end">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($jurnal_list as $row): ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold text-dark"><?= date('d M Y', strtotime($row->tanggal)) ?></div>
                                        <small class="text-muted">
                                            Pertemuan ke-<?= $row->pertemuan_ke ?> (<?= htmlspecialchars($row->jam_mulai ?: '-') ?> s.d. <?= htmlspecialchars($row->jam_selesai ?: '-') ?>)
                                        </small>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-primary">Kelas <?= htmlspecialchars($row->rombel_nama) ?></div>
                                        <div class="small text-dark fw-semibold"><?= htmlspecialchars($row->nama_mapel) ?></div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-dark text-truncate" style="max-width: 250px;" title="<?= htmlspecialchars($row->topik) ?>">
                                            <?= htmlspecialchars($row->topik) ?>
                                        </div>
                                        <?php if (!empty($row->lampiran)): ?>
                                            <a href="<?= base_url($row->lampiran) ?>" target="_blank" class="badge bg-light text-primary border text-decoration-none mt-1">
                                                <i class="bi bi-paperclip me-0.5"></i> Lampiran
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <span class="badge bg-success-subtle text-success" title="Hadir">H: <?= $row->jumlah_hadir ?></span>
                                            <span class="badge bg-warning-subtle text-warning-emphasis" title="Sakit">S: <?= $row->jumlah_sakit ?></span>
                                            <span class="badge bg-info-subtle text-info-emphasis" title="Izin">I: <?= $row->jumlah_izin ?></span>
                                            <span class="badge bg-danger-subtle text-danger" title="Alpa">A: <?= $row->jumlah_alpa ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="small fw-semibold text-secondary"><?= htmlspecialchars($row->nama_guru) ?></div>
                                    </td>
                                    <td class="text-end">
                                        <div class="d-flex justify-content-end gap-1">
                                            <button type="button" class="btn btn-sm btn-light border rounded-pill px-2.5 text-primary" onclick="showDetailJurnal(<?= $row->id ?>)" title="Lihat Detail">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            <a href="<?= base_url('kurikulum/isi_jurnal/' . $row->jadwal_id . '?tanggal=' . $row->tanggal) ?>" class="btn btn-sm btn-light border rounded-pill px-2.5 text-secondary" title="Edit Jurnal">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal Detail Jurnal KBM -->
<div class="modal fade" id="modalDetailJurnal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-0 p-4 pb-0">
                <h5 class="modal-title fw-bold text-dark outfit">
                    <i class="bi bi-journal-richtext text-primary me-2"></i> Detail Jurnal KBM Digital
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4" id="modalDetailJurnalBody">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function showDetailJurnal(id) {
    const modalEl = document.getElementById('modalDetailJurnal');
    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    modal.show();

    const body = document.getElementById('modalDetailJurnalBody');
    body.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary" role="status"></div></div>';

    fetch('<?= base_url('kurikulum/ajax_detail_jurnal/') ?>' + id)
        .then(response => response.text())
        .then(html => {
            body.innerHTML = html;
        })
        .catch(err => {
            body.innerHTML = '<div class="alert alert-danger">Gagal memuat rincian jurnal.</div>';
        });
}
</script>
