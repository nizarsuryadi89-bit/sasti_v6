<div class="container-fluid px-3 px-md-4 py-4">
    <?php $this->load->view('kurikulum/header_context'); ?>

    <!-- Flashdata Alerts -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> <?= $this->session->flashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- FILTER BAR -->
    <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
        <div class="card-body p-3 p-md-4">
            <form method="GET" action="<?= base_url('kurikulum/monitoring_jurnal') ?>" class="row g-2 align-items-end">
                <div class="col-6 col-md-3">
                    <label class="form-label small fw-bold text-muted mb-1">Tanggal Pemantauan</label>
                    <input type="date" name="tanggal" class="form-control rounded-pill form-control-sm" value="<?= htmlspecialchars($selected_tanggal) ?>" onchange="this.form.submit()">
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label small fw-bold text-muted mb-1">Tingkat Kelas</label>
                    <select name="tingkat" class="form-select rounded-pill form-select-sm" onchange="this.form.submit()">
                        <option value="">Semua Tingkat</option>
                        <option value="X" <?= (($filters['tingkat'] ?? '') == 'X') ? 'selected' : '' ?>>Kelas X</option>
                        <option value="XI" <?= (($filters['tingkat'] ?? '') == 'XI') ? 'selected' : '' ?>>Kelas XI</option>
                        <option value="XII" <?= (($filters['tingkat'] ?? '') == 'XII') ? 'selected' : '' ?>>Kelas XII</option>
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label small fw-bold text-muted mb-1">Guru Pengajar</label>
                    <select name="guru_id" class="form-select rounded-pill form-select-sm" onchange="this.form.submit()">
                        <option value="">Semua Guru</option>
                        <?php foreach ($guru_list as $g): ?>
                            <option value="<?= $g->guru_id ?>" <?= (($filters['guru_id'] ?? '') == $g->guru_id) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($g->guru_namalengkap) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label small fw-bold text-muted mb-1">Status Pengisian</label>
                    <select name="status_jurnal" class="form-select rounded-pill form-select-sm" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        <option value="terisi" <?= (($filters['status_jurnal'] ?? '') == 'terisi') ? 'selected' : '' ?>>Sudah Mengisi</option>
                        <option value="belum" <?= (($filters['status_jurnal'] ?? '') == 'belum') ? 'selected' : '' ?>>Belum Mengisi</option>
                    </select>
                </div>
                <div class="col-auto">
                    <a href="<?= base_url('kurikulum/monitoring_jurnal') ?>" class="btn btn-sm btn-light border rounded-pill px-3">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- SUMMARY KPI CARDS -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 bg-white p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-bold text-uppercase">Total Jadwal</span>
                    <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                        <i class="bi bi-calendar-event fs-5"></i>
                    </div>
                </div>
                <h3 class="fw-bold text-dark mb-0 outfit"><?= $monitoring_data['summary']['total_jadwal'] ?></h3>
                <small class="text-muted">Jadwal aktif hari ini</small>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 bg-white p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-bold text-uppercase">Jurnal Terisi</span>
                    <div class="rounded-circle bg-success-subtle text-success d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                        <i class="bi bi-check-circle fs-5"></i>
                    </div>
                </div>
                <h3 class="fw-bold text-success mb-0 outfit"><?= $monitoring_data['summary']['total_terisi'] ?></h3>
                <small class="text-muted">Guru sudah input jurnal</small>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 bg-white p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-bold text-uppercase">Belum Terisi</span>
                    <div class="rounded-circle bg-danger-subtle text-danger d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                        <i class="bi bi-hourglass-split fs-5"></i>
                    </div>
                </div>
                <h3 class="fw-bold text-danger mb-0 outfit"><?= $monitoring_data['summary']['total_belum'] ?></h3>
                <small class="text-muted">Belum lapor jurnal</small>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 bg-white p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-bold text-uppercase">Kepatuhan</span>
                    <div class="rounded-circle bg-info-subtle text-info d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                        <i class="bi bi-percent fs-5"></i>
                    </div>
                </div>
                <h3 class="fw-bold text-info mb-0 outfit"><?= $monitoring_data['summary']['persen'] ?>%</h3>
                <small class="text-muted">Tingkat kepatuhan</small>
            </div>
        </div>
    </div>

    <!-- MONITORING TABLE CARD -->
    <div class="card border-0 shadow-sm rounded-4 bg-white">
        <div class="card-header bg-transparent border-0 p-4 pb-2 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h5 class="fw-bold text-dark mb-0 outfit">
                    <i class="bi bi-broadcast text-danger me-2"></i> Rekap Monitoring Kepatuhan Jurnal KBM
                </h5>
                <span class="text-muted small">Hari <b><?= $monitoring_data['hari'] ?></b>, Tanggal <?= date('d M Y', strtotime($monitoring_data['tanggal'])) ?></span>
            </div>
            <div>
                <button type="button" class="btn btn-light border rounded-pill px-3 btn-sm fw-semibold" onclick="window.print()">
                    <i class="bi bi-printer me-1"></i> Cetak Rekap
                </button>
            </div>
        </div>

        <div class="card-body p-4 pt-2">
            <?php if (empty($monitoring_data['items'])): ?>
                <div class="text-center py-5">
                    <div class="rounded-circle bg-light d-inline-flex p-3 mb-3 text-muted">
                        <i class="bi bi-calendar-x fs-1"></i>
                    </div>
                    <h6 class="fw-bold text-dark">Tidak Ada Jadwal KBM Pada Tanggal Ini</h6>
                    <p class="text-muted small mb-0">Pastikan tanggal yang dipilih merupakan hari sekolah aktif.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="border-0 rounded-start-3 text-secondary small fw-bold">WAKTU</th>
                                <th class="border-0 text-secondary small fw-bold">KELAS</th>
                                <th class="border-0 text-secondary small fw-bold">MATA PELAJARAN</th>
                                <th class="border-0 text-secondary small fw-bold">GURU PENGAJAR</th>
                                <th class="border-0 text-secondary small fw-bold text-center">STATUS JURNAL</th>
                                <th class="border-0 rounded-end-3 text-secondary small fw-bold text-end">DETAIL</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($monitoring_data['items'] as $item): ?>
                                <tr>
                                    <td>
                                        <span class="fw-bold text-dark outfit">
                                            <?= htmlspecialchars($item->jam_mulai ?: '07.00') ?> – <?= htmlspecialchars($item->jam_selesai ?: '08.30') ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary text-white rounded-pill px-2.5 py-1">
                                            Kelas <?= htmlspecialchars($item->rombel_nama) ?>
                                        </span>
                                        <div class="text-muted small" style="font-size: 0.72rem;">
                                            <i class="bi bi-door-open me-0.5"></i> <?= htmlspecialchars($item->ruangan_display) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-dark"><?= htmlspecialchars($item->nama_mapel) ?></div>
                                        <?php if ($item->status_jurnal == 'terisi' && $item->jurnal): ?>
                                            <small class="text-muted text-truncate d-block" style="max-width: 250px;">
                                                Topik: <?= htmlspecialchars($item->jurnal->topik) ?>
                                            </small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-dark"><?= htmlspecialchars($item->nama_guru) ?></div>
                                        <small class="text-muted" style="font-size: 0.72rem;">NIP: <?= htmlspecialchars($item->guru_nip ?: '-') ?></small>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($item->status_jurnal == 'terisi'): ?>
                                            <span class="badge bg-success text-white rounded-pill px-3 py-1.5 fw-bold">
                                                <i class="bi bi-check-circle-fill me-1"></i> Terisi
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-1.5 fw-bold">
                                                <i class="bi bi-x-circle-fill me-1"></i> Belum Mengisi
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end">
                                        <?php if ($item->status_jurnal == 'terisi' && $item->jurnal): ?>
                                            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold" onclick="showDetailJurnal(<?= $item->jurnal->id ?>)">
                                                <i class="bi bi-eye me-1"></i> Lihat Jurnal
                                            </button>
                                        <?php else: ?>
                                            <a href="https://api.whatsapp.com/send?text=Halo%20Bapak/Ibu%20<?= urlencode($item->nama_guru) ?>.%20Mengingatkan%20untuk%20mengisi%20Jurnal%20KBM%20hari%20ini%20pada%20mata%20pelajaran%20<?= urlencode($item->nama_mapel) ?>%20di%20kelas%20<?= urlencode($item->rombel_nama) ?>.%20Terima%20kasih." target="_blank" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold" title="Ingatkan via WhatsApp">
                                                <i class="bi bi-whatsapp me-1"></i> Ingatkan
                                            </a>
                                        <?php endif; ?>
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
