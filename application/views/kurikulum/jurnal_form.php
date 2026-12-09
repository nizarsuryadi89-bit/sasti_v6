<div class="container-fluid px-3 px-md-4 py-4">
    <?php $this->load->view('kurikulum/header_context'); ?>

    <!-- Header Breadcrumb & Back -->
    <div class="d-flex align-items-center justify-content-between mb-3">
        <a href="<?= base_url('kurikulum/jadwal_guru') ?>" class="btn btn-sm btn-light border rounded-pill px-3 fw-semibold text-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Jadwal
        </a>
        <span class="badge bg-primary-subtle text-primary border rounded-pill px-3 py-1.5 fw-bold">
            <i class="bi bi-journal-plus me-1"></i> <?= $jurnal ? 'Edit Jurnal KBM' : 'Input Jurnal KBM Baru' ?>
        </span>
    </div>

    <!-- Alert Flashdata -->
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= $this->session->flashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= base_url('kurikulum/simpan_jurnal') ?>" enctype="multipart/form-data">
        <input type="hidden" name="jadwal_id" value="<?= $jadwal->id ?>">
        <input type="hidden" name="jurnal_id" value="<?= $jurnal ? $jurnal->id : '' ?>">
        <input type="hidden" name="lampiran_lama" value="<?= $jurnal ? $jurnal->lampiran : '' ?>">

        <div class="row g-4">
            <!-- Kolom Kiri: Detail Jadwal Terpilih (Otomatis & Readonly) + Rekap Presensi -->
            <div class="col-lg-4">
                <!-- Info Jadwal Otomatis Card -->
                <div class="card border-0 shadow-sm rounded-4 bg-white mb-4 overflow-hidden">
                    <div class="card-header border-0 p-3 px-4" style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);">
                        <div class="d-flex align-items-center justify-content-between text-white">
                            <span class="small text-white-50 fw-semibold text-uppercase">Data Jadwal Terpilih</span>
                            <span class="badge bg-white text-primary rounded-pill px-2.5 py-1 fw-bold" style="font-size: 0.72rem;">
                                ID #<?= $jadwal->id ?>
                            </span>
                        </div>
                        <h5 class="fw-bold text-white mb-0 mt-1 outfit"><?= htmlspecialchars($jadwal->nama_mapel) ?></h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-flex flex-column gap-3">
                            <div class="d-flex justify-content-between align-items-center border-bottom pb-2">
                                <span class="text-muted small">Kelas / Rombel</span>
                                <span class="fw-bold text-dark badge bg-light border text-primary px-3 py-1.5 rounded-pill">
                                    Kelas <?= htmlspecialchars($jadwal->rombel_nama) ?>
                                </span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center border-bottom pb-2">
                                <span class="text-muted small">Guru Pengajar</span>
                                <span class="fw-semibold text-dark text-end small"><?= htmlspecialchars($jadwal->nama_guru) ?></span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center border-bottom pb-2">
                                <span class="text-muted small">Hari & Jadwal Waktu</span>
                                <span class="fw-semibold text-dark text-end small">
                                    <?= htmlspecialchars($jadwal->hari) ?>, <?= htmlspecialchars($jadwal->jam_mulai ?: '07.00') ?> – <?= htmlspecialchars($jadwal->jam_selesai ?: '08.30') ?>
                                </span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center border-bottom pb-2">
                                <span class="text-muted small">Ruangan</span>
                                <span class="fw-semibold text-secondary text-end small">
                                    <i class="bi bi-door-open me-1"></i> <?= htmlspecialchars($jadwal->ruangan_display) ?>
                                </span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted small">Alokasi JP</span>
                                <span class="badge bg-secondary-subtle text-secondary rounded-pill px-2.5 py-1">
                                    <?= htmlspecialchars($jadwal->jp ?: '2') ?> Jam Pelajaran
                                </span>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-top">
                            <a href="<?= base_url('akademik/proses_absen/' . $jadwal->id) ?>" target="_blank" class="btn btn-outline-primary rounded-pill w-100 btn-sm fw-semibold">
                                <i class="bi bi-people-fill me-1"></i> Buka / Cek Presensi Siswa Kelas
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Otomatisasi Presensi Siswa Card -->
                <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
                    <div class="card-header bg-transparent border-0 p-3 px-4 pb-0">
                        <div class="d-flex align-items-center justify-content-between">
                            <h6 class="fw-bold text-dark mb-0 outfit">
                                <i class="bi bi-person-check-fill text-success me-1"></i> Rekap Presensi Siswa
                            </h6>
                            <?php if ($presensi_auto['is_auto']): ?>
                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1 small" title="Data dihitung otomatis dari modul presensi kelas">
                                    <i class="bi bi-check-circle-fill me-1"></i> Auto-Calculated
                                </span>
                            <?php else: ?>
                                <span class="badge bg-light text-secondary border rounded-pill px-2.5 py-1 small">
                                    Manual / Default
                                </span>
                            <?php endif; ?>
                        </div>
                        <small class="text-muted" style="font-size: 0.75rem;">
                            <?= htmlspecialchars($presensi_auto['source']) ?>
                        </small>
                    </div>
                    <div class="card-body p-4 pt-3">
                        <div class="row g-2">
                            <div class="col-6">
                                <div class="p-2.5 rounded-3 bg-success-subtle text-center">
                                    <small class="text-success fw-bold d-block">HADIR</small>
                                    <input type="number" name="jumlah_hadir" class="form-control form-control-sm text-center fw-bold bg-white border-0 mt-1" value="<?= $jurnal ? $jurnal->jumlah_hadir : $presensi_auto['jumlah_hadir'] ?>" required min="0">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-2.5 rounded-3 bg-warning-subtle text-center">
                                    <small class="text-warning-emphasis fw-bold d-block">SAKIT</small>
                                    <input type="number" name="jumlah_sakit" class="form-control form-control-sm text-center fw-bold bg-white border-0 mt-1" value="<?= $jurnal ? $jurnal->jumlah_sakit : $presensi_auto['jumlah_sakit'] ?>" min="0">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-2.5 rounded-3 bg-info-subtle text-center">
                                    <small class="text-info-emphasis fw-bold d-block">IZIN</small>
                                    <input type="number" name="jumlah_izin" class="form-control form-control-sm text-center fw-bold bg-white border-0 mt-1" value="<?= $jurnal ? $jurnal->jumlah_izin : $presensi_auto['jumlah_izin'] ?>" min="0">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-2.5 rounded-3 bg-danger-subtle text-center">
                                    <small class="text-danger fw-bold d-block">ALPA</small>
                                    <input type="number" name="jumlah_alpa" class="form-control form-control-sm text-center fw-bold bg-white border-0 mt-1" value="<?= $jurnal ? $jurnal->jumlah_alpa : $presensi_auto['jumlah_alpa'] ?>" min="0">
                                </div>
                            </div>
                        </div>
                        <small class="text-muted d-block mt-2" style="font-size: 0.72rem;">
                            * Total siswa di kelas ini: <b><?= $presensi_auto['total_siswa'] ?></b> siswa. Angka dapat disesuaikan jika diperlukan.
                        </small>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Form Konten Pembelajaran KBM -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
                    <div class="card-header bg-transparent border-0 p-4 pb-0">
                        <h5 class="fw-bold text-dark mb-1 outfit">
                            <i class="bi bi-pencil-square text-primary me-2"></i> Form Jurnal Mengajar Digital
                        </h5>
                        <p class="text-muted small mb-0">Catat topik materi, tujuan pembelajaran, skenario aktivitas belajar, catatan kelas, dan tindak lanjut KBM.</p>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <!-- Tanggal KBM & Pertemuan Ke -->
                            <div class="col-md-5">
                                <label class="form-label small fw-bold text-muted">Tanggal KBM <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal" class="form-control rounded-pill" value="<?= htmlspecialchars($jurnal ? $jurnal->tanggal : $tanggal_kbm) ?>" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold text-muted">Pertemuan Ke-</label>
                                <input type="number" name="pertemuan_ke" class="form-control rounded-pill text-center fw-bold" value="<?= $jurnal ? $jurnal->pertemuan_ke : $pertemuan_ke_auto ?>" min="1" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold text-muted">Jam Realisasi</label>
                                <div class="input-group">
                                    <input type="text" name="jam_mulai" class="form-control rounded-start-pill text-center form-control-sm" placeholder="07:00" value="<?= htmlspecialchars($jurnal ? $jurnal->jam_mulai : ($jadwal->jam_mulai ?: '07:00')) ?>">
                                    <span class="input-group-text bg-light text-muted small px-2">–</span>
                                    <input type="text" name="jam_selesai" class="form-control rounded-end-pill text-center form-control-sm" placeholder="08:30" value="<?= htmlspecialchars($jurnal ? $jurnal->jam_selesai : ($jadwal->jam_selesai ?: '08:30')) ?>">
                                </div>
                            </div>

                            <!-- Topik / Materi Pembelajaran -->
                            <div class="col-12">
                                <label class="form-label small fw-bold text-muted">Topik / Materi Pokok Pembelajaran <span class="text-danger">*</span></label>
                                <input type="text" name="topik" class="form-control rounded-4" placeholder="Contoh: Analisis Data dan Algoritma Pencarian Linear" value="<?= htmlspecialchars($jurnal ? $jurnal->topik : ($jadwal->topik_rekap ?: '')) ?>" required>
                            </div>

                            <!-- Tujuan Pembelajaran (TP) -->
                            <div class="col-12">
                                <label class="form-label small fw-bold text-muted">Tujuan Pembelajaran (TP)</label>
                                <textarea name="tujuan_pembelajaran" rows="3" class="form-control rounded-4" placeholder="Peserta didik mampu memahami konsep dasar dan menerapkan langkah algoritma..."><?= htmlspecialchars($jurnal ? $jurnal->tujuan_pembelajaran : '') ?></textarea>
                            </div>

                            <!-- Kegiatan Pembelajaran -->
                            <div class="col-12">
                                <label class="form-label small fw-bold text-muted">Kegiatan & Metode Pembelajaran</label>
                                <textarea name="kegiatan_pembelajaran" rows="3" class="form-control rounded-4" placeholder="Aktivitas KBM: Eksplorasi materi, diskusi kelompok, praktikum di Lab Komputer..."><?= htmlspecialchars($jurnal ? $jurnal->kegiatan_pembelajaran : '') ?></textarea>
                            </div>

                            <!-- Catatan Kelas & Karakter Peserta Didik -->
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Catatan Kelas / Kejadian Khusus</label>
                                <textarea name="catatan_kelas" rows="3" class="form-control rounded-4" placeholder="Catatan keaktifan siswa, kendala perangkat laboratorium, dsb..."><?= htmlspecialchars($jurnal ? $jurnal->catatan_kelas : '') ?></textarea>
                            </div>

                            <!-- Tindak Lanjut -->
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Rencana Tindak Lanjut / Penugasan</label>
                                <textarea name="tindak_lanjut" rows="3" class="form-control rounded-4" placeholder="Pemberian tugas mandiri via Portal SASTI, remedial konsep, pengayaan..."><?= htmlspecialchars($jurnal ? $jurnal->tindak_lanjut : '') ?></textarea>
                            </div>

                            <!-- Lampiran Dokumen / Foto KBM -->
                            <div class="col-12">
                                <label class="form-label small fw-bold text-muted">Lampiran Modul / Foto Dokumentasi / Tugas (Opsional)</label>
                                <input type="file" name="lampiran" class="form-control rounded-pill">
                                <small class="text-muted" style="font-size: 0.72rem;">Format didukung: PDF, DOCX, PPTX, JPG, PNG, ZIP. Maks. 20MB.</small>
                                <?php if ($jurnal && !empty($jurnal->lampiran)): ?>
                                    <div class="mt-2">
                                        <a href="<?= base_url($jurnal->lampiran) ?>" target="_blank" class="badge bg-light text-primary border text-decoration-none px-3 py-1.5 rounded-pill">
                                            <i class="bi bi-paperclip me-1"></i> Unduh Lampiran Tersimpan
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Status Jurnal -->
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Status Jurnal</label>
                                <select name="status" class="form-select rounded-pill">
                                    <option value="selesai" <?= ($jurnal && $jurnal->status == 'selesai') ? 'selected' : '' ?>>Selesai (Final)</option>
                                    <option value="draft" <?= ($jurnal && $jurnal->status == 'draft') ? 'selected' : '' ?>>Draft (Belum Selesai)</option>
                                </select>
                            </div>
                        </div>

                        <!-- Tombol Submit & Aksi -->
                        <div class="mt-4 pt-3 border-top d-flex align-items-center justify-content-between">
                            <a href="<?= base_url('kurikulum/jadwal_guru') ?>" class="btn btn-light rounded-pill px-4 fw-semibold text-secondary">
                                Batal
                            </a>
                            <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm">
                                <i class="bi bi-save me-1"></i> Simpan Jurnal KBM
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
