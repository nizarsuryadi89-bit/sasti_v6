<div class="d-flex flex-column gap-3">
    <!-- Header Banner Mini -->
    <div class="p-3 rounded-4 bg-light d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <span class="badge bg-primary text-white rounded-pill px-3 py-1 fw-bold">
                Kelas <?= htmlspecialchars($jurnal->rombel_nama) ?>
            </span>
            <span class="text-dark fw-bold ms-2"><?= htmlspecialchars($jurnal->nama_mapel) ?></span>
        </div>
        <div class="text-muted small">
            <i class="bi bi-calendar3 me-1"></i> <?= date('d M Y', strtotime($jurnal->tanggal)) ?> (Pertemuan ke-<?= $jurnal->pertemuan_ke ?>)
        </div>
    </div>

    <!-- Info Guru & Waktu -->
    <div class="row g-2">
        <div class="col-sm-6">
            <div class="p-2.5 rounded-3 border bg-white">
                <small class="text-muted d-block" style="font-size: 0.72rem;">GURU PENGAJAR</small>
                <div class="fw-semibold text-dark"><?= htmlspecialchars($jurnal->nama_guru) ?></div>
            </div>
        </div>
        <div class="col-sm-3 col-6">
            <div class="p-2.5 rounded-3 border bg-white">
                <small class="text-muted d-block" style="font-size: 0.72rem;">WAKTU REALISASI</small>
                <div class="fw-semibold text-dark"><?= htmlspecialchars($jurnal->jam_mulai ?: '-') ?> – <?= htmlspecialchars($jurnal->jam_selesai ?: '-') ?></div>
            </div>
        </div>
        <div class="col-sm-3 col-6">
            <div class="p-2.5 rounded-3 border bg-white">
                <small class="text-muted d-block" style="font-size: 0.72rem;">RUANGAN</small>
                <div class="fw-semibold text-dark"><?= htmlspecialchars($jurnal->ruangan ?: 'Kelas ' . $jurnal->rombel_nama) ?></div>
            </div>
        </div>
    </div>

    <!-- Presensi Siswa Badge -->
    <div class="p-3 rounded-4 border bg-white">
        <small class="text-muted fw-bold d-block mb-2" style="font-size: 0.75rem;">REKAP PRESENSI KELAS</small>
        <div class="row g-2 text-center">
            <div class="col-3">
                <div class="p-2 rounded-3 bg-success-subtle">
                    <span class="text-success fw-bold fs-5 d-block"><?= $jurnal->jumlah_hadir ?></span>
                    <small class="text-success small fw-semibold">HADIR</small>
                </div>
            </div>
            <div class="col-3">
                <div class="p-2 rounded-3 bg-warning-subtle">
                    <span class="text-warning-emphasis fw-bold fs-5 d-block"><?= $jurnal->jumlah_sakit ?></span>
                    <small class="text-warning-emphasis small fw-semibold">SAKIT</small>
                </div>
            </div>
            <div class="col-3">
                <div class="p-2 rounded-3 bg-info-subtle">
                    <span class="text-info-emphasis fw-bold fs-5 d-block"><?= $jurnal->jumlah_izin ?></span>
                    <small class="text-info-emphasis small fw-semibold">IZIN</small>
                </div>
            </div>
            <div class="col-3">
                <div class="p-2 rounded-3 bg-danger-subtle">
                    <span class="text-danger fw-bold fs-5 d-block"><?= $jurnal->jumlah_alpa ?></span>
                    <small class="text-danger small fw-semibold">ALPA</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Konten Jurnal -->
    <div class="p-3 rounded-4 border bg-white">
        <h6 class="fw-bold text-dark mb-1">Topik / Materi Pembelajaran</h6>
        <p class="text-dark mb-3"><?= nl2br(htmlspecialchars($jurnal->topik)) ?></p>

        <?php if (!empty($jurnal->tujuan_pembelajaran)): ?>
            <h6 class="fw-bold text-dark mb-1">Tujuan Pembelajaran (TP)</h6>
            <p class="text-secondary small mb-3"><?= nl2br(htmlspecialchars($jurnal->tujuan_pembelajaran)) ?></p>
        <?php endif; ?>

        <?php if (!empty($jurnal->kegiatan_pembelajaran)): ?>
            <h6 class="fw-bold text-dark mb-1">Aktivitas & Metode Pembelajaran</h6>
            <p class="text-secondary small mb-3"><?= nl2br(htmlspecialchars($jurnal->kegiatan_pembelajaran)) ?></p>
        <?php endif; ?>

        <div class="row g-3">
            <?php if (!empty($jurnal->catatan_kelas)): ?>
                <div class="col-md-6">
                    <h6 class="fw-bold text-dark mb-1">Catatan Kelas</h6>
                    <p class="text-secondary small mb-0"><?= nl2br(htmlspecialchars($jurnal->catatan_kelas)) ?></p>
                </div>
            <?php endif; ?>
            <?php if (!empty($jurnal->tindak_lanjut)): ?>
                <div class="col-md-6">
                    <h6 class="fw-bold text-dark mb-1">Tindak Lanjut</h6>
                    <p class="text-secondary small mb-0"><?= nl2br(htmlspecialchars($jurnal->tindak_lanjut)) ?></p>
                </div>
            <?php endif; ?>
        </div>

        <?php if (!empty($jurnal->lampiran)): ?>
            <div class="mt-3 pt-3 border-top d-flex justify-content-between align-items-center">
                <span class="text-muted small">File Lampiran Modul / Tugas:</span>
                <a href="<?= base_url($jurnal->lampiran) ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold">
                    <i class="bi bi-download me-1"></i> Unduh Lampiran
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>
