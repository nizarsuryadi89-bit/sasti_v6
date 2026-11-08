<div class="container-fluid py-4 px-md-4">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold mb-1 text-primary">
                <i class="bi bi-journal-bookmark-fill me-2"></i>Dokumen Akademik
            </h3>
            <p class="text-muted mb-0">Kelola Capaian Pembelajaran (CP), Alur Tujuan Pembelajaran (ATP), dan Tujuan Pembelajaran (TP) per Mata Pelajaran</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <label class="fw-semibold text-nowrap mb-0"><i class="bi bi-filter me-1"></i>Pilih Mapel:</label>
            <select class="form-select shadow-sm fw-medium border-primary-subtle" id="select_mapel_filter" onchange="changeMapelFilter(this.value)">
                <?php if (!empty($mapel_list)): ?>
                    <?php foreach ($mapel_list as $m): ?>
                        <option value="<?= $m->id ?>" <?= ($m->id == $selected_mapel_id) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($m->nama_mapel) ?> (<?= htmlspecialchars($m->kode_mapel ?? '-') ?>)
                        </option>
                    <?php endforeach; ?>
                <?php else: ?>
                    <option value="">-- Belum ada Mapel --</option>
                <?php endif; ?>
            </select>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-header bg-white border-0 pt-3 px-4">
            <ul class="nav nav-pills nav-fill card-header-pills gap-2" id="dokAkademikTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link text-start py-2.5 px-3 fw-bold <?= ($tab_active == 'cp') ? 'active' : '' ?>" id="cp-tab" data-bs-toggle="pill" data-bs-target="#cp-content" type="button" role="tab">
                        <i class="bi bi-layers me-2"></i>1. Capaian Pembelajaran (CP)
                        <span class="badge bg-primary-subtle text-primary rounded-pill float-end ms-2"><?= count($cp_list) ?></span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link text-start py-2.5 px-3 fw-bold <?= ($tab_active == 'atp') ? 'active' : '' ?>" id="atp-tab" data-bs-toggle="pill" data-bs-target="#atp-content" type="button" role="tab">
                        <i class="bi bi-diagram-3 me-2"></i>2. Alur Tujuan Pembelajaran (ATP)
                        <span class="badge bg-success-subtle text-success rounded-pill float-end ms-2"><?= count($atp_list) ?></span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link text-start py-2.5 px-3 fw-bold <?= ($tab_active == 'tp') ? 'active' : '' ?>" id="tp-tab" data-bs-toggle="pill" data-bs-target="#tp-content" type="button" role="tab">
                        <i class="bi bi-check2-square me-2"></i>3. Tujuan Pembelajaran (TP)
                        <span class="badge bg-info-subtle text-info rounded-pill float-end ms-2"><?= count($tp_list) ?></span>
                    </button>
                </li>
            </ul>
        </div>

        <div class="card-body p-4">
            <div class="tab-content" id="dokAkademikTabsContent">
                
                <!-- TAB 1: CAPAIAN PEMBELAJARAN (CP) -->
                <div class="tab-pane fade <?= ($tab_active == 'cp') ? 'show active' : '' ?>" id="cp-content" role="tabpanel">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold text-dark mb-0">Daftar Capaian Pembelajaran (CP)</h5>
                        <button class="btn btn-primary rounded-3 px-3 shadow-sm" onclick="openModalCP()">
                            <i class="bi bi-plus-lg me-1"></i>Tambah CP Baru
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle border text-nowrap rounded-3" id="tableCP">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 50px;">No</th>
                                    <th>Fase</th>
                                    <th>Elemen</th>
                                    <th style="white-space: normal; min-width: 300px;">Deskripsi CP</th>
                                    <?php if ($is_admin): ?><th>Dibuat Oleh</th><?php endif; ?>
                                    <th class="text-center" style="width: 120px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($cp_list)): ?>
                                    <?php $no = 1; foreach ($cp_list as $cp): ?>
                                        <tr>
                                            <td class="fw-semibold text-center"><?= $no++ ?></td>
                                            <td><span class="badge bg-primary text-white rounded-pill px-3 py-1"><?= htmlspecialchars($cp->fase) ?></span></td>
                                            <td class="fw-bold text-secondary"><?= htmlspecialchars($cp->elemen ?: '-') ?></td>
                                            <td style="white-space: normal; line-height: 1.5;"><?= nl2br(htmlspecialchars($cp->deskripsi_cp)) ?></td>
                                            <?php if ($is_admin): ?>
                                                <td class="text-muted small"><i class="bi bi-person me-1"></i><?= htmlspecialchars($cp->guru_namalengkap ?: 'Admin') ?></td>
                                            <?php endif; ?>
                                            <td class="text-center">
                                                <div class="btn-group btn-group-sm">
                                                    <button class="btn btn-outline-warning" onclick="editCP(<?= $cp->id ?>)" title="Edit">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </button>
                                                    <button class="btn btn-outline-danger" onclick="confirmDelete('<?= base_url('dok_akademik/hapus_cp/' . $cp->id) ?>', 'Capaian Pembelajaran')" title="Hapus">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="<?= $is_admin ? 6 : 5 ?>" class="text-center py-4 text-muted">
                                            <i class="bi bi-inbox fs-2 d-block mb-2 text-secondary"></i>
                                            Belum ada data Capaian Pembelajaran (CP) untuk mata pelajaran ini.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- TAB 2: ALUR TUJUAN PEMBELAJARAN (ATP) -->
                <div class="tab-pane fade <?= ($tab_active == 'atp') ? 'show active' : '' ?>" id="atp-content" role="tabpanel">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold text-dark mb-0">Daftar Alur Tujuan Pembelajaran (ATP)</h5>
                        <button class="btn btn-success rounded-3 px-3 shadow-sm" onclick="openModalATP()">
                            <i class="bi bi-plus-lg me-1"></i>Tambah ATP Baru
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle border rounded-3" id="tableATP">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 50px;">No</th>
                                    <th>Kode ATP</th>
                                    <th>Kelas / Sem</th>
                                    <th>Materi Pokok</th>
                                    <th>Elemen CP</th>
                                    <th style="min-width: 250px;">Alur Pembelajaran</th>
                                    <th>Alokasi Waktu</th>
                                    <th class="text-center" style="width: 120px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($atp_list)): ?>
                                    <?php $no = 1; foreach ($atp_list as $atp): ?>
                                        <tr>
                                            <td class="fw-semibold text-center"><?= $no++ ?></td>
                                            <td><span class="badge bg-dark rounded-2"><?= htmlspecialchars($atp->kode_atp) ?></span></td>
                                            <td>
                                                <span class="badge bg-secondary">Kls <?= htmlspecialchars($atp->kelas) ?></span>
                                                <span class="badge bg-outline-secondary border text-dark">Sem <?= htmlspecialchars($atp->semester) ?></span>
                                            </td>
                                            <td class="fw-semibold text-dark"><?= htmlspecialchars($atp->materi_pokok) ?></td>
                                            <td class="text-muted small"><?= htmlspecialchars($atp->elemen_cp ?: '-') ?></td>
                                            <td style="line-height: 1.5;"><?= nl2br(htmlspecialchars($atp->alur_pembelajaran)) ?></td>
                                            <td><span class="badge bg-success-subtle text-success px-2 py-1"><i class="bi bi-clock me-1"></i><?= htmlspecialchars($atp->alokasi_waktu ?: '-') ?></span></td>
                                            <td class="text-center">
                                                <div class="btn-group btn-group-sm">
                                                    <button class="btn btn-outline-warning" onclick="editATP(<?= $atp->id ?>)" title="Edit">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </button>
                                                    <button class="btn btn-outline-danger" onclick="confirmDelete('<?= base_url('dok_akademik/hapus_atp/' . $atp->id) ?>', 'Alur Tujuan Pembelajaran')" title="Hapus">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="text-center py-4 text-muted">
                                            <i class="bi bi-inbox fs-2 d-block mb-2 text-secondary"></i>
                                            Belum ada data Alur Tujuan Pembelajaran (ATP) untuk mata pelajaran ini.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- TAB 3: TUJUAN PEMBELAJARAN (TP) -->
                <div class="tab-pane fade <?= ($tab_active == 'tp') ? 'show active' : '' ?>" id="tp-content" role="tabpanel">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold text-dark mb-0">Daftar Tujuan Pembelajaran (TP)</h5>
                        <button class="btn btn-info text-white rounded-3 px-3 shadow-sm" onclick="openModalTP()">
                            <i class="bi bi-plus-lg me-1"></i>Tambah TP Baru
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle border rounded-3" id="tableTP">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 50px;">No</th>
                                    <th>Kode TP</th>
                                    <th>Kelas / Sem</th>
                                    <th>Kode ATP</th>
                                    <th style="min-width: 250px;">Deskripsi TP</th>
                                    <th style="min-width: 200px;">Indikator Ketercapaian</th>
                                    <th class="text-center" style="width: 120px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($tp_list)): ?>
                                    <?php $no = 1; foreach ($tp_list as $tp): ?>
                                        <tr>
                                            <td class="fw-semibold text-center"><?= $no++ ?></td>
                                            <td><span class="badge bg-info text-white rounded-2"><?= htmlspecialchars($tp->kode_tp) ?></span></td>
                                            <td>
                                                <span class="badge bg-secondary">Kls <?= htmlspecialchars($tp->kelas) ?></span>
                                                <span class="badge bg-outline-secondary border text-dark">Sem <?= htmlspecialchars($tp->semester) ?></span>
                                            </td>
                                            <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($tp->kode_atp ?: '-') ?></span></td>
                                            <td style="line-height: 1.5;"><?= nl2br(htmlspecialchars($tp->deskripsi_tp)) ?></td>
                                            <td class="text-muted small" style="line-height: 1.5;"><?= nl2br(htmlspecialchars($tp->indikator_ketercapaian ?: '-')) ?></td>
                                            <td class="text-center">
                                                <div class="btn-group btn-group-sm">
                                                    <button class="btn btn-outline-warning" onclick="editTP(<?= $tp->id ?>)" title="Edit">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </button>
                                                    <button class="btn btn-outline-danger" onclick="confirmDelete('<?= base_url('dok_akademik/hapus_tp/' . $tp->id) ?>', 'Tujuan Pembelajaran')" title="Hapus">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted">
                                            <i class="bi bi-inbox fs-2 d-block mb-2 text-secondary"></i>
                                            Belum ada data Tujuan Pembelajaran (TP) untuk mata pelajaran ini.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- ============================================================== -->
<!-- MODAL FORM CP -->
<!-- ============================================================== -->
<div class="modal fade" id="modalCP" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <form action="<?= base_url('dok_akademik/simpan_cp') ?>" method="POST">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold" id="modalCPTitle"><i class="bi bi-journal-plus me-2"></i>Tambah Capaian Pembelajaran (CP)</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" name="id" id="cp_id">
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Mata Pelajaran <span class="text-danger">*</span></label>
                            <select class="form-select" name="mapel_id" id="cp_mapel_id" required>
                                <?php foreach ($mapel_list as $m): ?>
                                    <option value="<?= $m->id ?>" <?= ($m->id == $selected_mapel_id) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($m->nama_mapel) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Fase Kurikulum <span class="text-danger">*</span></label>
                            <select class="form-select" name="fase" id="cp_fase" required>
                                <option value="Fase E">Fase E (Kelas X)</option>
                                <option value="Fase F">Fase F (Kelas XI & XII)</option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Elemen CP</label>
                            <input type="text" class="form-placeholder form-control" name="elemen" id="cp_elemen" placeholder="Contoh: Pemahaman Konsep / Keterampilan Proses / Reading / Writing">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Deskripsi Capaian Pembelajaran (CP) <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="deskripsi_cp" id="cp_deskripsi_cp" rows="5" required placeholder="Tuliskan rumusan Capaian Pembelajaran di sini..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4 shadow-sm"><i class="bi bi-save me-1"></i>Simpan CP</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================================== -->
<!-- MODAL FORM ATP -->
<!-- ============================================================== -->
<div class="modal fade" id="modalATP" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <form action="<?= base_url('dok_akademik/simpan_atp') ?>" method="POST">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title fw-bold" id="modalATPTitle"><i class="bi bi-diagram-3 me-2"></i>Tambah Alur Tujuan Pembelajaran (ATP)</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" name="id" id="atp_id">
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Mata Pelajaran <span class="text-danger">*</span></label>
                            <select class="form-select" name="mapel_id" id="atp_mapel_id" onchange="loadCPByMapel(this.value, 'atp_cp_id')" required>
                                <?php foreach ($mapel_list as $m): ?>
                                    <option value="<?= $m->id ?>" <?= ($m->id == $selected_mapel_id) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($m->nama_mapel) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Capaian Pembelajaran (Terikat)</label>
                            <select class="form-select" name="cp_id" id="atp_cp_id">
                                <option value="">-- Pilih CP (Opsional) --</option>
                                <?php foreach ($cp_options as $cp): ?>
                                    <option value="<?= $cp->id ?>">
                                        [<?= $cp->fase ?>] <?= htmlspecialchars($cp->elemen ?: substr($cp->deskripsi_cp, 0, 40)) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kode ATP <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="kode_atp" id="atp_kode_atp" placeholder="Contoh: ATP 1.1" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kelas <span class="text-danger">*</span></label>
                            <select class="form-select" name="kelas" id="atp_kelas" required>
                                <option value="X">Kelas X</option>
                                <option value="XI">Kelas XI</option>
                                <option value="XII">Kelas XII</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Semester <span class="text-danger">*</span></label>
                            <select class="form-select" name="semester" id="atp_semester" required>
                                <option value="1">Semester 1 (Ganjil)</option>
                                <option value="2">Semester 2 (Genap)</option>
                            </select>
                        </div>

                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Materi Pokok / Lingkup Materi <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="materi_pokok" id="atp_materi_pokok" placeholder="Contoh: Persamaan & Pertidaksamaan Linear" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Alokasi Waktu</label>
                            <input type="text" class="form-control" name="alokasi_waktu" id="atp_alokasi_waktu" placeholder="Contoh: 8 JP (4 Pertemuan)">
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Alur & Urutan Pembelajaran</label>
                            <textarea class="form-control" name="alur_pembelajaran" id="atp_alur_pembelajaran" rows="4" placeholder="Tuliskan tahapan alur pembelajaran secara rinci..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success px-4 shadow-sm"><i class="bi bi-save me-1"></i>Simpan ATP</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================================== -->
<!-- MODAL FORM TP -->
<!-- ============================================================== -->
<div class="modal fade" id="modalTP" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <form action="<?= base_url('dok_akademik/simpan_tp') ?>" method="POST">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title fw-bold" id="modalTPTitle"><i class="bi bi-check2-square me-2"></i>Tambah Tujuan Pembelajaran (TP)</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" name="id" id="tp_id">
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Mata Pelajaran <span class="text-danger">*</span></label>
                            <select class="form-select" name="mapel_id" id="tp_mapel_id" onchange="loadCPandATPByMapel(this.value)" required>
                                <?php foreach ($mapel_list as $m): ?>
                                    <option value="<?= $m->id ?>" <?= ($m->id == $selected_mapel_id) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($m->nama_mapel) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Alur Tujuan Pembelajaran (ATP Terikat)</label>
                            <select class="form-select" name="atp_id" id="tp_atp_id">
                                <option value="">-- Pilih ATP (Opsional) --</option>
                                <?php foreach ($atp_options as $atp): ?>
                                    <option value="<?= $atp->id ?>">
                                        [<?= $atp->kode_atp ?>] <?= htmlspecialchars($atp->materi_pokok) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kode TP <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="kode_tp" id="tp_kode_tp" placeholder="Contoh: TP 1.1" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kelas <span class="text-danger">*</span></label>
                            <select class="form-select" name="kelas" id="tp_kelas" required>
                                <option value="X">Kelas X</option>
                                <option value="XI">Kelas XI</option>
                                <option value="XII">Kelas XII</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Semester <span class="text-danger">*</span></label>
                            <select class="form-select" name="semester" id="tp_semester" required>
                                <option value="1">Semester 1 (Ganjil)</option>
                                <option value="2">Semester 2 (Genap)</option>
                            </select>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Rumusan Tujuan Pembelajaran (TP) <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="deskripsi_tp" id="tp_deskripsi_tp" rows="3" placeholder="Peserta didik mampu..." required></textarea>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Indikator Ketercapaian TP (IKTP)</label>
                            <textarea class="form-control" name="indikator_ketercapaian" id="tp_indikator_ketercapaian" rows="3" placeholder="Tuliskan indikator keberhasilan siswa dalam mencapai TP..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info text-white px-4 shadow-sm"><i class="bi bi-save me-1"></i>Simpan TP</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Initialize DataTables
        if ($('#tableCP').length) $('#tableCP').DataTable({ language: { search: "Cari:", lengthMenu: "Tampil _MENU_" } });
        if ($('#tableATP').length) $('#tableATP').DataTable({ language: { search: "Cari:", lengthMenu: "Tampil _MENU_" } });
        if ($('#tableTP').length) $('#tableTP').DataTable({ language: { search: "Cari:", lengthMenu: "Tampil _MENU_" } });

        // Maintain active tab state in URL query
        $('#dokAkademikTabs button[data-bs-toggle="pill"]').on('shown.bs.tab', function(e) {
            var targetTab = $(e.target).attr('id').replace('-tab', '');
            var currentUrl = new URL(window.location.href);
            currentUrl.searchParams.set('tab', targetTab);
            window.history.replaceState(null, null, currentUrl.toString());
        });
    });

    function changeMapelFilter(mapelId) {
        var currentUrl = new URL(window.location.href);
        currentUrl.searchParams.set('mapel_id', mapelId);
        window.location.href = currentUrl.toString();
    }

    // =====================================
    // CP MODAL FUNCTIONS
    // =====================================
    function openModalCP() {
        $('#cp_id').val('');
        $('#cp_elemen').val('');
        $('#cp_deskripsi_cp').val('');
        $('#cp_fase').val('Fase E');
        $('#modalCPTitle').html('<i class="bi bi-journal-plus me-2"></i>Tambah Capaian Pembelajaran (CP)');
        $('#modalCP').modal('show');
    }

    function editCP(id) {
        $.getJSON('<?= base_url('dok_akademik/get_cp_json/') ?>' + id, function(data) {
            if (data) {
                $('#cp_id').val(data.id);
                $('#cp_mapel_id').val(data.mapel_id);
                $('#cp_fase').val(data.fase);
                $('#cp_elemen').val(data.elemen);
                $('#cp_deskripsi_cp').val(data.deskripsi_cp);
                $('#modalCPTitle').html('<i class="bi bi-pencil-square me-2"></i>Edit Capaian Pembelajaran (CP)');
                $('#modalCP').modal('show');
            }
        });
    }

    // =====================================
    // ATP MODAL FUNCTIONS
    // =====================================
    function openModalATP() {
        $('#atp_id').val('');
        $('#atp_kode_atp').val('');
        $('#atp_materi_pokok').val('');
        $('#atp_alur_pembelajaran').val('');
        $('#atp_alokasi_waktu').val('');
        $('#atp_kelas').val('X');
        $('#atp_semester').val('1');
        $('#modalATPTitle').html('<i class="bi bi-diagram-3 me-2"></i>Tambah Alur Tujuan Pembelajaran (ATP)');
        $('#modalATP').modal('show');
    }

    function editATP(id) {
        $.getJSON('<?= base_url('dok_akademik/get_atp_json/') ?>' + id, function(data) {
            if (data) {
                $('#atp_id').val(data.id);
                $('#atp_mapel_id').val(data.mapel_id);
                $('#atp_kode_atp').val(data.kode_atp);
                $('#atp_materi_pokok').val(data.materi_pokok);
                $('#atp_alur_pembelajaran').val(data.alur_pembelajaran);
                $('#atp_alokasi_waktu').val(data.alokasi_waktu);
                $('#atp_kelas').val(data.kelas);
                $('#atp_semester').val(data.semester);

                // Load CP by mapel and select cp_id
                loadCPByMapel(data.mapel_id, 'atp_cp_id', data.cp_id);
                
                $('#modalATPTitle').html('<i class="bi bi-pencil-square me-2"></i>Edit Alur Tujuan Pembelajaran (ATP)');
                $('#modalATP').modal('show');
            }
        });
    }

    // =====================================
    // TP MODAL FUNCTIONS
    // =====================================
    function openModalTP() {
        $('#tp_id').val('');
        $('#tp_kode_tp').val('');
        $('#tp_deskripsi_tp').val('');
        $('#tp_indikator_ketercapaian').val('');
        $('#tp_kelas').val('X');
        $('#tp_semester').val('1');
        $('#modalTPTitle').html('<i class="bi bi-check2-square me-2"></i>Tambah Tujuan Pembelajaran (TP)');
        $('#modalTP').modal('show');
    }

    function editTP(id) {
        $.getJSON('<?= base_url('dok_akademik/get_tp_json/') ?>' + id, function(data) {
            if (data) {
                $('#tp_id').val(data.id);
                $('#tp_mapel_id').val(data.mapel_id);
                $('#tp_kode_tp').val(data.kode_tp);
                $('#tp_deskripsi_tp').val(data.deskripsi_tp);
                $('#tp_indikator_ketercapaian').val(data.indikator_ketercapaian);
                $('#tp_kelas').val(data.kelas);
                $('#tp_semester').val(data.semester);

                // Load ATP by mapel and select atp_id
                loadATPByMapel(data.mapel_id, 'tp_atp_id', data.atp_id);

                $('#modalTPTitle').html('<i class="bi bi-pencil-square me-2"></i>Edit Tujuan Pembelajaran (TP)');
                $('#modalTP').modal('show');
            }
        });
    }

    // Dynamic dropdown helper functions
    function loadCPByMapel(mapelId, targetSelectId, selectedValue = '') {
        if (!mapelId) return;
        $.getJSON('<?= base_url('dok_akademik/get_cp_by_mapel_json/') ?>' + mapelId, function(data) {
            var $el = $('#' + targetSelectId);
            $el.empty().append('<option value="">-- Pilih CP (Opsional) --</option>');
            $.each(data, function(i, item) {
                var isSelected = (item.id == selectedValue) ? 'selected' : '';
                var label = '[' + item.fase + '] ' + (item.elemen ? item.elemen : item.deskripsi_cp.substring(0, 40));
                $el.append('<option value="' + item.id + '" ' + isSelected + '>' + label + '</option>');
            });
        });
    }

    function loadATPByMapel(mapelId, targetSelectId, selectedValue = '') {
        if (!mapelId) return;
        $.getJSON('<?= base_url('dok_akademik/get_atp_by_mapel_json/') ?>' + mapelId, function(data) {
            var $el = $('#' + targetSelectId);
            $el.empty().append('<option value="">-- Pilih ATP (Opsional) --</option>');
            $.each(data, function(i, item) {
                var isSelected = (item.id == selectedValue) ? 'selected' : '';
                var label = '[' + item.kode_atp + '] ' + item.materi_pokok;
                $el.append('<option value="' + item.id + '" ' + isSelected + '>' + label + '</option>');
            });
        });
    }

    function loadCPandATPByMapel(mapelId) {
        loadATPByMapel(mapelId, 'tp_atp_id');
    }

    function confirmDelete(deleteUrl, title) {
        Swal.fire({
            title: 'Apakah Anda Yakin?',
            text: "Data " + title + " akan dihapus permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = deleteUrl;
            }
        });
    }
</script>
