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

    <!-- FILTER BAR -->
    <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
        <div class="card-body p-3 p-md-4">
            <form method="GET" action="<?= base_url('kurikulum/jadwal_guru') ?>" class="row g-2 align-items-end">
                <!-- Filter Hari -->
                <div class="col-6 col-md-3 col-lg-2">
                    <label class="form-label small fw-bold text-muted mb-1">Hari</label>
                    <select name="hari" class="form-select rounded-pill form-select-sm" onchange="this.form.submit()">
                        <option value="Semua" <?= ($selected_hari == 'Semua') ? 'selected' : '' ?>>Semua Hari</option>
                        <?php foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $h): ?>
                            <option value="<?= $h ?>" <?= ($selected_hari == $h) ? 'selected' : '' ?>><?= $h ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Filter Guru (Khusus Kurikulum / Admin / Kepsek) -->
                <?php if (!empty($is_kurikulum)): ?>
                    <div class="col-6 col-md-4 col-lg-3">
                        <label class="form-label small fw-bold text-muted mb-1">Guru Pengajar</label>
                        <select name="guru_id" class="form-select rounded-pill form-select-sm" onchange="this.form.submit()">
                            <option value="">Semua Guru</option>
                            <?php foreach ($guru_list as $g): ?>
                                <option value="<?= $g->guru_id ?>" <?= ($selected_guru_id == $g->guru_id) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($g->guru_namalengkap) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endif; ?>

                <!-- Filter Kelas -->
                <div class="col-6 col-md-3 col-lg-2">
                    <label class="form-label small fw-bold text-muted mb-1">Kelas / Rombel</label>
                    <select name="rombel_id" class="form-select rounded-pill form-select-sm" onchange="this.form.submit()">
                        <option value="">Semua Kelas</option>
                        <?php foreach ($rombel_list as $r): ?>
                            <option value="<?= $r->rombel_id ?>" <?= (($filters['rombel_id'] ?? '') == $r->rombel_id) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($r->rombel_nama) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Filter Ruangan -->
                <div class="col-6 col-md-3 col-lg-2">
                    <label class="form-label small fw-bold text-muted mb-1">Ruangan</label>
                    <select name="ruangan" class="form-select rounded-pill form-select-sm" onchange="this.form.submit()">
                        <option value="">Semua Ruang</option>
                        <?php foreach ($ruangan_list as $rg): ?>
                            <option value="<?= htmlspecialchars($rg) ?>" <?= (($filters['ruangan'] ?? '') == $rg) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($rg) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Pencarian Text -->
                <div class="col-12 col-md-5 col-lg-<?= !empty($is_kurikulum) ? '2' : '3' ?>">
                    <label class="form-label small fw-bold text-muted mb-1">Cari Mapel / Guru</label>
                    <div class="input-group input-group-sm">
                        <input type="text" name="search" class="form-control rounded-start-pill" placeholder="Ketik kata kunci..." value="<?= htmlspecialchars($filters['search'] ?? '') ?>">
                        <button class="btn btn-primary rounded-end-pill px-3" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>

                <div class="col-auto">
                    <a href="<?= base_url('kurikulum/jadwal_guru') ?>" class="btn btn-sm btn-light border rounded-pill px-3" title="Reset Filter">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- DAFTAR JADWAL GURU -->
    <div class="card border-0 shadow-sm rounded-4 bg-white">
        <div class="card-header bg-transparent border-0 p-4 pb-2 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
            <div>
                <h5 class="fw-bold text-dark mb-1 outfit">
                    <i class="bi bi-calendar4-week text-primary me-2"></i> Jadwal Pelajaran (<?= $selected_hari == 'Semua' ? 'Seluruh Hari' : 'Hari ' . $selected_hari ?>)
                </h5>
                <span class="text-muted small">Ditemukan <b><?= count($jadwal_list) ?></b> jadwal pembelajaran aktif.</span>
            </div>
            <div>
                <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill">
                    <i class="bi bi-info-circle me-1"></i> Klik <b>Isi Jurnal</b> untuk mencatat materi & presensi KBM
                </span>
            </div>
        </div>

        <div class="card-body p-4 pt-2">
            <?php if (empty($jadwal_list)): ?>
                <div class="text-center py-5">
                    <div class="rounded-circle bg-light d-inline-flex p-3 mb-3 text-muted">
                        <i class="bi bi-calendar-x fs-1"></i>
                    </div>
                    <h6 class="fw-bold text-dark">Tidak Ada Jadwal Ditemukan</h6>
                    <p class="text-muted small mb-0">Silakan sesuaikan filter hari, kelas, atau nama guru di atas.</p>
                </div>
            <?php else: ?>
                <div class="row g-3">
                    <?php foreach ($jadwal_list as $j): ?>
                        <div class="col-md-6 col-xl-4">
                            <div class="card border rounded-4 p-3 h-100 hover-shadow transition-all position-relative" style="border-color: #e2e8f0 !important; background: #ffffff;">
                                <!-- Top Bar: Hari & Jam -->
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-light text-primary border rounded-pill px-2.5 py-1 fw-bold">
                                        <i class="bi bi-calendar3 me-1"></i> <?= htmlspecialchars($j->hari) ?>
                                    </span>
                                    <span class="fw-bold text-dark outfit small" style="font-size: 0.9rem;">
                                        <i class="bi bi-clock me-1 text-secondary"></i> <?= htmlspecialchars($j->jam_mulai ?: '07.00') ?> – <?= htmlspecialchars($j->jam_selesai ?: '08.30') ?>
                                    </span>
                                </div>

                                <!-- Class & Room Badges -->
                                <div class="d-flex flex-wrap gap-1.5 align-items-center mb-2">
                                    <span class="badge bg-primary text-white rounded-pill px-2.5 py-1 fw-bold">
                                        Kelas <?= htmlspecialchars($j->rombel_nama) ?>
                                    </span>
                                    <span class="badge bg-secondary-subtle text-secondary rounded-pill px-2.5 py-1">
                                        <i class="bi bi-door-open me-1"></i> <?= htmlspecialchars($j->ruangan_display) ?>
                                    </span>
                                    <?php if (!empty($j->jp)): ?>
                                        <span class="badge bg-light text-muted border rounded-pill px-2 py-1">
                                            <?= htmlspecialchars($j->jp) ?> JP
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <!-- Subject Title -->
                                <h5 class="fw-bold text-dark mb-1 outfit" style="font-size: 1.15rem;">
                                    <?= htmlspecialchars($j->nama_mapel) ?>
                                </h5>

                                <!-- Teacher Profile -->
                                <div class="d-flex align-items-center gap-2 mb-3 mt-2">
                                    <div class="rounded-circle bg-light text-primary d-flex align-items-center justify-content-center flex-shrink-0" style="width: 32px; height: 32px; font-size: 0.85rem; font-weight: bold;">
                                        <?= strtoupper(substr($j->nama_guru ?: 'G', 0, 1)) ?>
                                    </div>
                                    <div class="overflow-hidden">
                                        <div class="small fw-semibold text-dark text-truncate"><?= htmlspecialchars($j->nama_guru) ?></div>
                                        <small class="text-muted" style="font-size: 0.72rem;">NIP: <?= htmlspecialchars($j->guru_nip ?: '-') ?></small>
                                    </div>
                                </div>

                                <!-- Action Footer: Isi Jurnal -->
                                <div class="mt-auto pt-2 border-top d-flex align-items-center justify-content-between">
                                    <div>
                                        <?php if ($j->has_jurnal): ?>
                                            <span class="badge bg-success-subtle text-success rounded-pill px-2.5 py-1 fw-bold" style="font-size: 0.75rem;">
                                                <i class="bi bi-check-circle-fill me-1"></i> Jurnal Terisi
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-2.5 py-1 fw-bold" style="font-size: 0.75rem;">
                                                <i class="bi bi-exclamation-circle me-1"></i> Belum Isi Jurnal
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="d-flex gap-1.5">
                                        <a href="<?= base_url('kurikulum/isi_jurnal/' . $j->id) ?>" class="btn <?= $j->has_jurnal ? 'btn-outline-success' : 'btn-primary' ?> btn-sm rounded-pill px-3 fw-semibold shadow-sm">
                                            <i class="bi <?= $j->has_jurnal ? 'bi-pencil-square' : 'bi-plus-circle' ?> me-1"></i>
                                            <?= $j->has_jurnal ? 'Edit Jurnal' : 'Isi Jurnal' ?>
                                        </a>
                                        <a href="<?= base_url('akademik/proses_absen/' . $j->id) ?>" class="btn btn-light border btn-sm rounded-pill px-2 text-secondary" title="Presensi Siswa">
                                            <i class="bi bi-people"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
