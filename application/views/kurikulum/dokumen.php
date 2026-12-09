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

    <!-- Header & Filter Dokumen -->
    <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
        <div class="card-body p-3 p-md-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <h5 class="fw-bold text-dark mb-1 outfit">
                        <i class="bi bi-folder-fill text-warning me-2"></i> Pusat Dokumen Kurikulum
                    </h5>
                    <p class="text-muted small mb-0">Arsip perangkat ajar resmi, silabus/ATP, modul ajar, kalender pendidikan, dan SK kurikulum SMAN 4 Tasikmalaya.</p>
                </div>
                <?php if (!empty($is_kurikulum)): ?>
                    <button type="button" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm btn-sm" data-bs-toggle="modal" data-bs-target="#modalUploadDokumen">
                        <i class="bi bi-cloud-arrow-up-fill me-1"></i> Unggah Dokumen Baru
                    </button>
                <?php endif; ?>
            </div>

            <hr class="my-3 opacity-25">

            <!-- Filter Kategori & Pencarian -->
            <form method="GET" action="<?= base_url('kurikulum/dokumen') ?>" class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="d-flex flex-wrap gap-1">
                        <?php foreach ($kategori_opsi as $k): ?>
                            <a href="<?= base_url('kurikulum/dokumen?kategori=' . urlencode($k) . '&search=' . urlencode($search)) ?>" class="btn btn-sm rounded-pill <?= ($kategori_filter == $k) ? 'btn-primary' : 'btn-light border' ?> px-3">
                                <?= $k ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="input-group input-group-sm">
                        <input type="hidden" name="kategori" value="<?= htmlspecialchars($kategori_filter) ?>">
                        <input type="text" name="search" class="form-control rounded-start-pill" placeholder="Cari judul dokumen atau nomor SK..." value="<?= htmlspecialchars($search) ?>">
                        <button class="btn btn-primary rounded-end-pill px-3" type="submit">
                            <i class="bi bi-search me-1"></i> Cari
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- BAGAN CP, TP & ATP (REFERENSI KEMENDIKDASMEN & GURU) -->
    <?php if (in_array($kategori_filter, ['Semua', 'CP, TP & ATP', 'Silabus/ATP'], true)): ?>
        <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
            <div class="card-header bg-white border-bottom py-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                <div>
                    <h6 class="fw-bold text-dark mb-0 outfit">
                        <i class="bi bi-diagram-3-fill text-primary me-2"></i> Dokumen Digital CP, ATP &amp; TP (Kurikulum Merdeka)
                    </h6>
                    <small class="text-muted">Perangkat resmi Capaian Pembelajaran, Alur Tujuan Pembelajaran, dan Tujuan Pembelajaran per Mata Pelajaran.</small>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="<?= base_url('dok_akademik') ?>" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold">
                        <i class="bi bi-pencil-square me-1"></i> Kelola Bagan CP-TP-ATP
                    </a>
                    <a href="<?= base_url('dok_akademik/cetak') ?>" target="_blank" class="btn btn-outline-warning text-dark btn-sm rounded-pill px-3 fw-bold">
                        <i class="bi bi-printer-fill me-1"></i> Cetak Semua (PDF)
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <?php if (empty($cp_bagan)): ?>
                    <div class="text-center py-4 text-muted small">
                        Belum ada data CP, TP &amp; ATP yang cocok dengan pencarian.
                        <a href="<?= base_url('dok_akademik/sync_kementerian') ?>" class="fw-semibold">Muat Referensi Kementerian</a>.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 border-0 text-secondary small fw-bold">MATA PELAJARAN &amp; FASE</th>
                                    <th class="border-0 text-secondary small fw-bold">ELEMEN &amp; CAPAIAN PEMBELAJARAN (CP)</th>
                                    <th class="border-0 text-secondary small fw-bold text-center">JUMLAH ATP / TP</th>
                                    <th class="pe-4 border-0 text-secondary small fw-bold text-end">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cp_bagan as $cp):
                                    $jml_atp = count($cp->atps ?? []);
                                    $jml_tp = count($cp->orphan_tps ?? []);
                                    foreach (($cp->atps ?? []) as $atp_item) {
                                        $jml_tp += count($atp_item->tps ?? []);
                                    }
                                ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-bold text-dark"><?= htmlspecialchars($cp->nama_mapel ?: 'Mapel') ?></div>
                                            <div class="d-flex flex-wrap gap-1 mt-1">
                                                <span class="badge bg-info text-dark rounded-pill"><?= htmlspecialchars($cp->fase) ?></span>
                                                <?php if ((int) $cp->guru_id === 0): ?>
                                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill">Kemendikdasmen</span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning bg-opacity-15 text-dark border rounded-pill"><?= htmlspecialchars($cp->guru_namalengkap ?: 'Guru') ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="fw-semibold text-primary small"><?= htmlspecialchars($cp->elemen) ?></div>
                                            <div class="small text-muted" style="max-width: 520px;"><?= htmlspecialchars(mb_substr($cp->deskripsi_cp, 0, 140)) ?><?= mb_strlen($cp->deskripsi_cp) > 140 ? '...' : '' ?></div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2"><?= $jml_atp ?> ATP</span>
                                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2"><?= $jml_tp ?> TP</span>
                                        </td>
                                        <td class="pe-4 text-end text-nowrap">
                                            <a href="<?= base_url('dok_akademik?mapel_id=' . $cp->mapel_id . '&fase=' . urlencode($cp->fase)) ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold">
                                                <i class="bi bi-eye me-1"></i> Lihat
                                            </a>
                                            <a href="<?= base_url('dok_akademik/cetak?mapel_id=' . $cp->mapel_id . '&fase=' . urlencode($cp->fase)) ?>" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill px-2 ms-1" title="Cetak PDF">
                                                <i class="bi bi-printer"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- DAFTAR DOKUMEN TABLE -->
    <div class="card border-0 shadow-sm rounded-4 bg-white">
        <div class="card-body p-4">
            <?php if (empty($dokumen_list)): ?>
                <div class="text-center py-5">
                    <div class="rounded-circle bg-light d-inline-flex p-3 mb-3 text-muted">
                        <i class="bi bi-folder-x fs-1"></i>
                    </div>
                    <h6 class="fw-bold text-dark">Tidak Ada Dokumen Ditemukan</h6>
                    <p class="text-muted small mb-0">Dokumen untuk kategori atau pencarian ini belum tersedia.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="border-0 rounded-start-3 text-secondary small fw-bold">DOKUMEN</th>
                                <th class="border-0 text-secondary small fw-bold">KATEGORI</th>
                                <th class="border-0 text-secondary small fw-bold">NOMOR SK</th>
                                <th class="border-0 text-secondary small fw-bold">UKURAN</th>
                                <th class="border-0 text-secondary small fw-bold">PENGUNGGAH</th>
                                <th class="border-0 rounded-end-3 text-secondary small fw-bold text-end">UNDUH</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($dokumen_list as $dok): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="rounded-3 bg-danger-subtle text-danger p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                <i class="bi bi-file-earmark-pdf fs-4"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark"><?= htmlspecialchars($dok->judul) ?></div>
                                                <small class="text-muted"><?= htmlspecialchars($dok->file_name) ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-primary border rounded-pill px-3 py-1 fw-bold">
                                            <?= htmlspecialchars($dok->kategori) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="small text-secondary"><?= htmlspecialchars($dok->nomor_sk ?: '-') ?></span>
                                    </td>
                                    <td>
                                        <span class="small text-muted"><?= round($dok->file_size / 1024, 1) ?> KB</span>
                                    </td>
                                    <td>
                                        <div class="small fw-semibold text-dark"><?= htmlspecialchars($dok->uploaded_by_nama) ?></div>
                                        <small class="text-muted" style="font-size: 0.72rem;"><?= date('d M Y H:i', strtotime($dok->uploaded_at)) ?></small>
                                    </td>
                                    <td class="text-end">
                                        <a href="<?= base_url($dok->file_path) ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold shadow-sm" download>
                                            <i class="bi bi-download me-1"></i> Unduh
                                        </a>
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

<!-- Modal Upload Dokumen Kurikulum (Kurikulum / Admin) -->
<?php if (!empty($is_kurikulum)): ?>
    <div class="modal fade" id="modalUploadDokumen" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <form method="POST" action="<?= base_url('kurikulum/upload_dokumen') ?>" enctype="multipart/form-data">
                    <div class="modal-header border-0 p-4 pb-0">
                        <h5 class="modal-title fw-bold text-dark outfit">
                            <i class="bi bi-cloud-arrow-up-fill text-primary me-2"></i> Unggah Dokumen Kurikulum
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Judul Dokumen <span class="text-danger">*</span></label>
                            <input type="text" name="judul" class="form-control rounded-pill" placeholder="Contoh: Kalender Pendidikan Tahun Ajaran 2026/2027" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Kategori Dokumen <span class="text-danger">*</span></label>
                            <select name="kategori" class="form-select rounded-pill" required>
                                <option value="Silabus/ATP">Silabus / ATP</option>
                                <option value="Modul Ajar">Modul Ajar</option>
                                <option value="Kalender Pendidikan">Kalender Pendidikan</option>
                                <option value="SK Kurikulum">SK Kurikulum / Pembagian Tugas</option>
                                <option value="Panduan Akademik">Panduan Akademik & Penilaian</option>
                                <option value="Kurikulum">Kurikulum Umum</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Nomor Surat Keputusan (SK) / Dokumen (Opsional)</label>
                            <input type="text" name="nomor_sk" class="form-control rounded-pill" placeholder="Contoh: 421.3/089-SMAN4/2026">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Pilih Berkas Dokumen <span class="text-danger">*</span></label>
                            <input type="file" name="file_dokumen" class="form-control rounded-pill" required>
                            <small class="text-muted" style="font-size: 0.72rem;">Format: PDF, DOC, DOCX, XLS, XLSX, PPTX, ZIP. Maks. 100MB.</small>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-4 pt-0">
                        <button type="button" class="btn btn-light rounded-pill px-4 fw-semibold" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                            <i class="bi bi-upload me-1"></i> Unggah Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>
