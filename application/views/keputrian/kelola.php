<style>
    .card-keputrian {
        border-radius: 16px;
        border: none;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        background: white;
    }
    .custom-radio {
        display: none;
    }
    .radio-label {
        display: inline-block;
        padding: 8px 16px;
        border-radius: 30px;
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        border: 2px solid #e2e8f0;
        color: #64748b;
    }
    .custom-radio:checked + .radio-label.hadir {
        background-color: #10b981;
        border-color: #10b981;
        color: white;
        box-shadow: 0 4px 10px rgba(16, 185, 129, 0.3);
    }
    .custom-radio:checked + .radio-label.tidak-hadir {
        background-color: #ef4444;
        border-color: #ef4444;
        color: white;
        box-shadow: 0 4px 10px rgba(239, 68, 68, 0.3);
    }
    .custom-checkbox-wrapper {
        display: flex;
        align-items: center;
        padding: 12px 16px;
        background: #f8fafc;
        border-radius: 12px;
        margin-bottom: 12px;
        border: 1px solid #e2e8f0;
        transition: 0.2s;
    }
    .custom-checkbox-wrapper:hover {
        background: #f1f5f9;
        border-color: #cbd5e1;
    }
    .form-check-input {
        width: 1.25em;
        height: 1.25em;
        margin-top: 0;
        cursor: pointer;
    }
    .form-check-label {
        cursor: pointer;
        font-weight: 500;
        margin-left: 10px;
        color: #334155;
    }
</style>

<style>
@media (max-width: 768px) {
    .table th, .table td {
        font-size: 0.75rem !important;
        padding: 0.5rem 0.25rem !important;
    }
    .radio-label {
        padding: 4px 8px !important;
        font-size: 0.7rem !important;
    }
    .d-inline-flex {
        gap: 0.25rem !important;
    }
}
</style>

<div class="container-fluid pt-md-4 pb-4" style="background: #f8fafc; min-height: 100vh;">
    <!-- Header Section -->
    <?php
    $header_actions = '';
    $title_html = '<a href="' . base_url('absensi_keputrian') . '" class="text-white text-decoration-none me-2 opacity-75 hover-opacity-100 transition" title="Kembali ke Daftar"><i class="bi bi-arrow-left-circle-fill"></i></a> Kegiatan Keputrian';

    $this->load->view('components/header', [
        'title' => $title_html,
        'subtitle' => 'Kelas ' . htmlspecialchars($jadwal->rombel_nama ?? 'Unknown') . ' &bull; ' . htmlspecialchars($jadwal->hari ?? 'Unknown'),
        'actions' => $header_actions
    ]);
    ?>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> <?= $this->session->flashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= $this->session->flashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Date Picker Form -->
    <div class="card card-keputrian mb-4">
        <div class="card-body p-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h5 class="fw-bold text-dark mb-1">Tanggal Pelaksanaan</h5>
                <p class="text-muted small mb-0">Pilih tanggal untuk melihat atau mengisi absensi dan jurnal keputrian.</p>
            </div>
            <form method="get" action="" class="d-flex align-items-center gap-2">
                <input type="date" name="tanggal" class="form-control form-control-lg rounded-pill" value="<?= htmlspecialchars($tanggal) ?>" required>
                <button type="submit" class="btn rounded-pill px-4" style="background-color: #ec4899; border-color: #ec4899; color: white;">Tampilkan</button>
            </form>
        </div>
    </div>

    <div class="row g-4">
        <!-- Kolom Absensi -->
        <div class="col-lg-8">
            <div class="card card-keputrian h-100">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-2 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold text-dark mb-0"><i class="bi bi-person-lines-fill me-2" style="color: #ec4899;"></i> Absensi Siswi</h5>
                    <span class="badge rounded-pill" style="background-color: #ec4899;"><?= count($siswa) ?> Siswi</span>
                </div>
                <div class="card-body p-0">
                    <form action="<?= base_url('absensi_keputrian/simpan_absen') ?>" method="post">
                        <input type="hidden" name="jadwal_id" value="<?= $jadwal->id ?>">
                        <input type="hidden" name="tanggal" value="<?= $tanggal ?>">
                        
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4">No</th>
                                        <th>Nama Siswi</th>
                                        <th class="text-center pe-4">Status Kehadiran</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(empty($siswa)): ?>
                                        <tr>
                                            <td colspan="3" class="text-center py-4 text-muted">Tidak ada data siswi di kelas ini.</td>
                                        </tr>
                                    <?php endif; ?>
                                    <?php $no=1; foreach($siswa as $s): ?>
                                    <?php 
                                        $status = isset($absensi[$s->nim]) ? $absensi[$s->nim] : 'Hadir'; // Default Hadir 
                                    ?>
                                    <tr>
                                        <td class="ps-4 fw-bold text-muted"><?= $no++ ?></td>
                                        <td>
                                            <div class="fw-bold text-dark"><?= htmlspecialchars($s->nama) ?></div>
                                            <div class="small text-muted"><?= htmlspecialchars($s->nim) ?></div>
                                        </td>
                                        <td class="text-center pe-4">
                                            <div class="d-inline-flex gap-2">
                                                <input type="radio" id="hadir_<?= $s->nim ?>" name="absensi[<?= $s->nim ?>]" value="Hadir" class="custom-radio" <?= $status == 'Hadir' ? 'checked' : '' ?>>
                                                <label for="hadir_<?= $s->nim ?>" class="radio-label hadir"><i class="bi bi-check-lg me-1"></i>Hadir</label>
                                                
                                                <input type="radio" id="alpha_<?= $s->nim ?>" name="absensi[<?= $s->nim ?>]" value="Tidak Hadir" class="custom-radio" <?= $status == 'Tidak Hadir' ? 'checked' : '' ?>>
                                                <label for="alpha_<?= $s->nim ?>" class="radio-label tidak-hadir"><i class="bi bi-x-lg me-1"></i>Tidak Hadir</label>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="p-4 border-top bg-light text-end" style="border-bottom-left-radius: 16px; border-bottom-right-radius: 16px;">
                            <button type="submit" class="btn rounded-pill px-5 fw-bold shadow-sm" style="background-color: #ec4899; color: white;">
                                <i class="bi bi-save me-2"></i> Simpan Absensi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Kolom Jurnal -->
        <div class="col-lg-4">
            <div class="card card-keputrian sticky-top" style="top: 20px;">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-2 px-4">
                    <h5 class="fw-bold text-dark mb-1"><i class="bi bi-journal-check text-success me-2"></i> Jurnal Keputrian</h5>
                    <p class="text-muted small mb-0">Ceklis kegiatan yang terlaksana hari ini.</p>
                </div>
                <div class="card-body p-4">
                    <form action="<?= base_url('absensi_keputrian/simpan_jurnal') ?>" method="post">
                        <input type="hidden" name="jadwal_id" value="<?= $jadwal->id ?>">
                        <input type="hidden" name="tanggal" value="<?= $tanggal ?>">

                        <?php 
                            $j_materi = isset($jurnal['materi_keputrian']) && $jurnal['materi_keputrian'] == 1 ? 'checked' : '';
                            $j_alquran = isset($jurnal['membaca_alquran']) && $jurnal['membaca_alquran'] == 1 ? 'checked' : '';
                            $j_diskusi = isset($jurnal['diskusi']) && $jurnal['diskusi'] == 1 ? 'checked' : '';
                            $j_dzuhur = isset($jurnal['shalat_dzuhur']) && $jurnal['shalat_dzuhur'] == 1 ? 'checked' : '';
                        ?>

                        <div class="custom-checkbox-wrapper">
                            <input class="form-check-input" type="checkbox" id="j_materi" name="materi_keputrian" value="1" <?= $j_materi ?>>
                            <label class="form-check-label w-100" for="j_materi">Materi Keputrian</label>
                        </div>
                        
                        <div class="custom-checkbox-wrapper">
                            <input class="form-check-input" type="checkbox" id="j_alquran" name="membaca_alquran" value="1" <?= $j_alquran ?>>
                            <label class="form-check-label w-100" for="j_alquran">Mengaji Surat Al-Kahfi</label>
                        </div>
                        
                        <div class="custom-checkbox-wrapper">
                            <input class="form-check-input" type="checkbox" id="j_diskusi" name="diskusi" value="1" <?= $j_diskusi ?>>
                            <label class="form-check-label w-100" for="j_diskusi">Sesi Diskusi / Tanya Jawab</label>
                        </div>

                        <div class="custom-checkbox-wrapper">
                            <input class="form-check-input" type="checkbox" id="j_dzuhur" name="shalat_dzuhur" value="1" <?= $j_dzuhur ?>>
                            <label class="form-check-label w-100" for="j_dzuhur">Shalat Dzuhur Berjamaah</label>
                        </div>

                        <div class="mt-3">
                            <label class="form-label fw-bold text-muted small">Catatan Tambahan (Opsional)</label>
                            <textarea name="keterangan" class="form-control rounded-3" rows="3" placeholder="Masukkan catatan kegiatan..."><?= isset($jurnal['keterangan']) ? htmlspecialchars($jurnal['keterangan']) : '' ?></textarea>
                        </div>

                        <div class="mt-4 pt-3 border-top text-center">
                            <button type="submit" class="btn btn-success w-100 rounded-pill py-2 fw-bold shadow-sm">
                                <i class="bi bi-check2-square me-2"></i> Simpan Jurnal
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
