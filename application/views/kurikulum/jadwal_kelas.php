<div class="container-fluid px-3 px-md-4 py-4">
    <?php $this->load->view('kurikulum/header_context'); ?>

    <!-- Rombel Selector & Filter Header -->
    <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
        <div class="card-body p-3 p-md-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <h5 class="fw-bold text-dark mb-1 outfit">
                        <i class="bi bi-collection text-primary me-2"></i> Jadwal Pelajaran Mingguan per Kelas
                    </h5>
                    <p class="text-muted small mb-0">Pilih rombel untuk melihat susunan jadwal belajar mengajar dari hari Senin sampai Sabtu.</p>
                </div>
                <form method="GET" action="<?= base_url('kurikulum/jadwal_kelas') ?>" class="d-flex align-items-center gap-2">
                    <label class="form-label small fw-bold text-muted mb-0 text-nowrap">Pilih Kelas:</label>
                    <select name="rombel_id" class="form-select rounded-pill form-select-sm" style="min-width: 180px;" onchange="this.form.submit()">
                        <?php foreach ($rombel_list as $r): ?>
                            <option value="<?= $r->rombel_id ?>" <?= ($selected_rombel_id == $r->rombel_id) ? 'selected' : '' ?>>
                                Kelas <?= htmlspecialchars($r->rombel_nama) ?> (Tingkat <?= htmlspecialchars($r->kelas) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </div>
        </div>
    </div>

    <!-- Info Kelas Terpilih -->
    <?php if ($selected_rombel): ?>
        <div class="alert alert-light border rounded-4 shadow-sm mb-4 p-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-primary text-white rounded-pill px-3 py-1.5 fw-bold">
                    Kelas <?= htmlspecialchars($selected_rombel->rombel_nama) ?>
                </span>
                <span class="text-muted small">Tingkat <?= htmlspecialchars($selected_rombel->kelas) ?> | Program: <?= htmlspecialchars($selected_rombel->prodi ?: 'Reguler') ?></span>
            </div>
            <div class="small text-muted">
                <i class="bi bi-info-circle me-1"></i> Jadwal berlaku untuk tahun ajaran aktif
            </div>
        </div>
    <?php endif; ?>

    <!-- WEEKLY TIMETABLE GRID (Senin - Sabtu) -->
    <div class="row g-3">
        <?php foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $hari_nama): ?>
            <div class="col-md-6 col-xl-4">
                <div class="card border-0 shadow-sm rounded-4 bg-white h-100 overflow-hidden">
                    <div class="card-header border-0 p-3 px-4 d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #f8fafc 0%, #edf2f7 100%); border-bottom: 2px solid #e2e8f0 !important;">
                        <h6 class="fw-bold mb-0 outfit text-dark">
                            <i class="bi bi-calendar3 text-primary me-2"></i> <?= $hari_nama ?>
                        </h6>
                        <span class="badge bg-white text-secondary border rounded-pill px-2.5 py-1 small">
                            <?= count($jadwal_mingguan[$hari_nama] ?? []) ?> Mapel
                        </span>
                    </div>
                    <div class="card-body p-3">
                        <?php if (empty($jadwal_mingguan[$hari_nama])): ?>
                            <div class="text-center py-4 text-muted small">
                                <i class="bi bi-cup-hot text-secondary opacity-50 fs-3 d-block mb-1"></i>
                                Tidak ada kegiatan KBM
                            </div>
                        <?php else: ?>
                            <div class="d-flex flex-column gap-2.5">
                                <?php foreach ($jadwal_mingguan[$hari_nama] as $item): ?>
                                    <div class="p-2.5 rounded-3 border bg-light position-relative hover-shadow transition-all" style="border-left: 3px solid #2563eb !important;">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="badge bg-white text-primary border rounded-pill px-2 py-0.5" style="font-size: 0.72rem;">
                                                <?= htmlspecialchars($item->jam_mulai ?: '07.00') ?> – <?= htmlspecialchars($item->jam_selesai ?: '08.30') ?>
                                            </span>
                                            <span class="text-muted" style="font-size: 0.72rem;">
                                                <i class="bi bi-door-open me-0.5"></i> <?= htmlspecialchars($item->ruangan_display) ?>
                                            </span>
                                        </div>
                                        <div class="fw-bold text-dark mb-0.5" style="font-size: 0.92rem;">
                                            <?= htmlspecialchars($item->nama_mapel) ?>
                                        </div>
                                        <div class="text-secondary small d-flex align-items-center justify-content-between" style="font-size: 0.78rem;">
                                            <span class="text-truncate me-2">
                                                <i class="bi bi-person me-0.5"></i> <?= htmlspecialchars($item->nama_guru) ?>
                                            </span>
                                            <?php if (!empty($item->jp)): ?>
                                                <span class="badge bg-secondary-subtle text-secondary rounded-pill px-1.5 py-0.5" style="font-size: 0.68rem;">
                                                    <?= htmlspecialchars($item->jp) ?> JP
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
