<div class="py-4 bg-light border-bottom">
    <div class="container-xl">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="<?= base_url('web') ?>" class="text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page">Agenda Sekolah</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-primary mb-0">Kalender & Agenda Kegiatan Sekolah</h2>
    </div>
</div>

<div class="py-5">
    <div class="container-xl">
        <div class="row g-4 justify-content-center">
            <div class="col-lg-9">
                <?php if (!empty($agenda_list)): ?>
                    <div class="d-flex flex-column gap-3">
                        <?php foreach ($agenda_list as $ag): ?>
                            <div class="web-card p-4 d-flex align-items-start gap-4">
                                <div class="text-center rounded-4 bg-primary text-white p-3 shadow-sm" style="min-width: 80px;">
                                    <div class="fw-bold fs-3 lh-1"><?= date('d', strtotime($ag->tanggal_mulai)) ?></div>
                                    <div class="small fw-bold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;"><?= date('M Y', strtotime($ag->tanggal_mulai)) ?></div>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <span class="badge <?= ($ag->status == 'aktif') ? 'bg-success' : 'bg-secondary' ?> rounded-pill" style="font-size: 0.68rem;">
                                            <?= ucfirst($ag->status) ?>
                                        </span>
                                        <?php if (!empty($ag->tanggal_selesai) && $ag->tanggal_selesai != $ag->tanggal_mulai): ?>
                                            <small class="text-muted" style="font-size: 0.72rem;">s/d <?= date('d M Y', strtotime($ag->tanggal_selesai)) ?></small>
                                        <?php endif; ?>
                                    </div>
                                    <h5 class="fw-bold text-dark mb-2"><?= htmlspecialchars($ag->judul) ?></h5>
                                    <p class="text-muted small mb-2"><?= htmlspecialchars($ag->keterangan) ?></p>
                                    <div class="d-flex flex-wrap gap-3 small text-secondary">
                                        <span><i class="bi bi-clock-fill text-warning me-1"></i> <?= htmlspecialchars($ag->waktu ?: 'Sesuai Jadwal') ?></span>
                                        <span><i class="bi bi-geo-alt-fill text-danger me-1"></i> <?= htmlspecialchars($ag->lokasi ?: 'Kampus SMAN 4 Tasikmalaya') ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="web-card p-5 text-center">
                        <i class="bi bi-calendar-x fs-1 text-muted opacity-50 d-block mb-3"></i>
                        <h5 class="fw-bold text-dark">Belum ada agenda terjadwal</h5>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
