<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<div class="container-fluid px-3 px-md-4 py-4">
    <!-- Hero Header -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden" style="background: linear-gradient(135deg, #0f172a 0%, #1e40af 55%, #0284c7 100%); color: #fff;">
        <div class="card-body p-4 d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="badge bg-white bg-opacity-25 text-white rounded-pill px-3 py-1 fw-semibold">
                        <i class="bi bi-diagram-3-fill me-1"></i> Kurikulum Merdeka • BSKAP Kemendikdasmen
                    </span>
                    <span class="badge bg-warning text-dark rounded-pill px-3 py-1 fw-bold">
                        Fase E (Kelas X) &amp; Fase F (Kelas XI–XII)
                    </span>
                </div>
                <h3 class="fw-bold mb-1">Bagan Administrasi Guru: CP, ATP &amp; TP</h3>
                <p class="mb-0 text-white-50 small">
                    Alur perencanaan pembelajaran resmi dari Capaian Pembelajaran (CP) Kementerian &rarr; Alur Tujuan Pembelajaran (ATP) &rarr; Tujuan Pembelajaran (TP).
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= base_url('dok_akademik/sync_kementerian') ?>" class="btn btn-light text-primary rounded-pill px-3 py-2 fw-bold shadow-sm" onclick="return confirm('Sinkronkan template CP, ATP & TP Referensi Kementerian ke seluruh mata pelajaran yang cocok?');">
                    <i class="bi bi-cloud-download-fill me-1"></i> Muat Referensi Kementerian
                </a>
                <button type="button" class="btn btn-info text-white rounded-pill px-3 py-2 fw-bold shadow-sm" onclick="openCpModal()">
                    <i class="bi bi-plus-circle-fill me-1"></i> Tambah CP
                </button>
                <a href="<?= base_url('dok_akademik/cetak?mapel_id=' . urlencode((string) $filter_mapel_id) . '&fase=' . urlencode((string) $filter_fase) . '&sumber=' . urlencode((string) $filter_sumber)) ?>" target="_blank" class="btn btn-warning text-dark rounded-pill px-4 py-2 fw-bold shadow-sm">
                    <i class="bi bi-printer-fill me-1"></i> Cetak Bagan (PDF)
                </a>
            </div>
        </div>
    </div>

    <!-- Flash Alerts -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i><?= $this->session->flashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i><?= $this->session->flashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Statistik Bagan -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100" style="border-left: 4px solid #2563eb !important;">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-4 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="bi bi-bullseye fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">Capaian Pembelajaran (CP)</div>
                        <div class="fs-4 fw-bold text-dark"><?= (int) $stats['cp'] ?> <span class="fs-6 fw-normal text-muted">elemen</span></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100" style="border-left: 4px solid #0ea5e9 !important;">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-4 bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="bi bi-signpost-split-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">Alur Tujuan Pembelajaran (ATP)</div>
                        <div class="fs-4 fw-bold text-dark"><?= (int) $stats['atp'] ?> <span class="fs-6 fw-normal text-muted">alur</span></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100" style="border-left: 4px solid #10b981 !important;">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-4 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="bi bi-check2-square fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">Tujuan Pembelajaran (TP)</div>
                        <div class="fs-4 fw-bold text-dark"><?= (int) $stats['tp'] ?> <span class="fs-6 fw-normal text-muted">tujuan</span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <form method="get" action="<?= base_url('dok_akademik') ?>" class="row g-2 align-items-end">
                <div class="col-12 col-md-4">
                    <label class="form-label small fw-bold text-muted mb-1">Mata Pelajaran</label>
                    <select name="mapel_id" class="form-select form-select-sm">
                        <option value="">-- Semua Mata Pelajaran --</option>
                        <?php foreach ($mapels as $m): ?>
                            <option value="<?= $m->id ?>" <?= (string) $filter_mapel_id === (string) $m->id ? 'selected' : '' ?>>
                                <?= htmlspecialchars($m->nama_mapel) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label small fw-bold text-muted mb-1">Fase</label>
                    <select name="fase" class="form-select form-select-sm">
                        <option value="">Semua Fase (E &amp; F)</option>
                        <option value="Fase E" <?= $filter_fase === 'Fase E' ? 'selected' : '' ?>>Fase E (Kelas X)</option>
                        <option value="Fase F" <?= $filter_fase === 'Fase F' ? 'selected' : '' ?>>Fase F (Kelas XI &amp; XII)</option>
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label small fw-bold text-muted mb-1">Sumber Perangkat</label>
                    <select name="sumber" class="form-select form-select-sm">
                        <option value="semua" <?= $filter_sumber === 'semua' ? 'selected' : '' ?>>Semua (Kementerian &amp; Guru)</option>
                        <option value="kementerian" <?= $filter_sumber === 'kementerian' ? 'selected' : '' ?>>Referensi Kementerian Saja</option>
                        <option value="pribadi" <?= $filter_sumber === 'pribadi' ? 'selected' : '' ?>>Perangkat Pribadi Saya</option>
                    </select>
                </div>
                <div class="col-12 col-md-2 d-flex gap-1">
                    <button type="submit" class="btn btn-primary btn-sm flex-grow-1 rounded-3 fw-semibold">
                        <i class="bi bi-funnel-fill me-1"></i> Tampilkan
                    </button>
                    <a href="<?= base_url('dok_akademik') ?>" class="btn btn-light border btn-sm rounded-3" title="Reset Filter">
                        <i class="bi bi-x-lg"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- BAGAN ALUR CP -> ATP -> TP -->
    <?php if (empty($bagan)): ?>
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body text-center py-5">
                <i class="bi bi-journal-x fs-1 text-muted opacity-50 d-block mb-2"></i>
                <h5 class="fw-bold text-dark">Belum Ada Data CP, ATP &amp; TP untuk Filter Ini</h5>
                <p class="text-muted small mb-3">Klik <b>Muat Referensi Kementerian</b> untuk mengisi CP, ATP &amp; TP standar Kurikulum Merdeka SMA secara otomatis, atau klik <b>Tambah CP</b>.</p>
                <a href="<?= base_url('dok_akademik/sync_kementerian') ?>" class="btn btn-primary rounded-pill px-4 fw-bold">
                    <i class="bi bi-cloud-download-fill me-1"></i> Muat Referensi Kementerian
                </a>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($bagan as $cp):
            $can_edit_cp = $is_admin_kurikulum || ($guru_id > 0 && (int) $cp->guru_id === $guru_id);
        ?>
            <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
                <!-- LEVEL 1: CAPAIAN PEMBELAJARAN (CP) -->
                <div class="card-header border-0 p-3 p-md-4" style="background: linear-gradient(90deg, #eff6ff 0%, #f8fafc 100%); border-bottom: 2px solid #dbeafe !important;">
                    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-start gap-3">
                        <div class="flex-grow-1">
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                <span class="badge bg-primary rounded-pill px-3 py-1">1. CAPAIAN PEMBELAJARAN (CP)</span>
                                <span class="badge bg-dark rounded-pill px-3 py-1"><?= htmlspecialchars($cp->nama_mapel ?: 'Mapel') ?></span>
                                <span class="badge bg-info text-dark rounded-pill px-3 py-1"><?= htmlspecialchars($cp->fase) ?></span>
                                <?php if ((int) $cp->guru_id === 0): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-2 py-1">
                                        <i class="bi bi-patch-check-fill me-1"></i> Referensi Kementerian
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-warning bg-opacity-15 text-dark border rounded-pill px-2 py-1">
                                        <i class="bi bi-person-fill me-1"></i> <?= htmlspecialchars($cp->guru_namalengkap ?: 'Perangkat Guru') ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            <h6 class="fw-bold text-primary mb-1">Elemen: <?= htmlspecialchars($cp->elemen) ?></h6>
                            <p class="mb-0 text-dark small" style="line-height: 1.6;"><?= nl2br(htmlspecialchars($cp->deskripsi_cp)) ?></p>
                        </div>
                        <div class="d-flex flex-wrap gap-1 flex-shrink-0">
                            <?php if ((int) $cp->guru_id === 0 && $guru_id > 0): ?>
                                <a href="<?= base_url('dok_akademik/adopsi_cp/' . $cp->id) ?>" class="btn btn-outline-success btn-sm rounded-pill px-3 fw-semibold" title="Salin CP, ATP & TP ini ke perangkat pribadi saya">
                                    <i class="bi bi-copy me-1"></i> Adopsi
                                </a>
                            <?php endif; ?>
                            <?php if ($can_edit_cp): ?>
                                <button type="button" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold" onclick="openAtpModal(<?= (int) $cp->id ?>, <?= (int) $cp->mapel_id ?>)">
                                    <i class="bi bi-plus-lg me-1"></i> ATP
                                </button>
                                <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-2"
                                    onclick='editCpModal(<?= json_encode([
                                        "id" => $cp->id,
                                        "mapel_id" => $cp->mapel_id,
                                        "fase" => $cp->fase,
                                        "elemen" => $cp->elemen,
                                        "deskripsi_cp" => $cp->deskripsi_cp,
                                        "sumber" => $cp->sumber ?? "Kementerian",
                                        "referensi_regulasi" => $cp->referensi_regulasi ?? "",
                                    ], JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <a href="<?= base_url('dok_akademik/hapus_cp/' . $cp->id) ?>" class="btn btn-outline-danger btn-sm rounded-pill px-2" onclick="return confirm('Hapus CP ini beserta seluruh ATP dan TP di dalamnya?');">
                                    <i class="bi bi-trash"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- LEVEL 2 & 3: ATP -> TP -->
                <div class="card-body p-3 p-md-4 bg-white">
                    <?php if (empty($cp->atps)): ?>
                        <div class="text-muted small fst-italic">
                            Belum ada Alur Tujuan Pembelajaran (ATP) untuk CP ini.
                            <?php if ($can_edit_cp): ?>
                                <button type="button" class="btn btn-link btn-sm p-0 ms-1" onclick="openAtpModal(<?= (int) $cp->id ?>, <?= (int) $cp->mapel_id ?>)">+ Tambah ATP</button>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="ps-2 ps-md-3" style="border-left: 3px solid #bae6fd;">
                            <?php foreach ($cp->atps as $atp):
                                $can_edit_atp = $is_admin_kurikulum || ($guru_id > 0 && (int) $atp->guru_id === $guru_id);
                            ?>
                                <div class="border rounded-4 p-3 mb-3 bg-light bg-opacity-50">
                                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-2 mb-2">
                                        <div>
                                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                                <span class="badge bg-info text-dark rounded-pill px-2">2. ATP: <?= htmlspecialchars($atp->kode_atp ?: '-') ?></span>
                                                <span class="badge bg-white text-dark border rounded-pill">Kelas <?= htmlspecialchars($atp->kelas) ?> • Sem <?= htmlspecialchars($atp->semester) ?></span>
                                                <?php if (!empty($atp->alokasi_waktu)): ?>
                                                    <span class="badge bg-white text-primary border rounded-pill"><i class="bi bi-clock me-1"></i><?= htmlspecialchars($atp->alokasi_waktu) ?></span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="fw-bold text-dark"><?= htmlspecialchars($atp->materi_pokok) ?></div>
                                            <div class="small text-muted mt-1"><strong>Alur Pembelajaran:</strong> <?= nl2br(htmlspecialchars($atp->alur_pembelajaran)) ?></div>
                                        </div>
                                        <?php if ($can_edit_atp): ?>
                                            <div class="d-flex gap-1 flex-shrink-0">
                                                <button type="button" class="btn btn-success btn-sm rounded-pill px-2 py-0 fw-semibold" onclick="openTpModal(<?= (int) $atp->id ?>, <?= (int) $cp->id ?>, <?= (int) $cp->mapel_id ?>, '<?= htmlspecialchars($atp->kelas, ENT_QUOTES) ?>', '<?= htmlspecialchars($atp->semester, ENT_QUOTES) ?>')">
                                                    <i class="bi bi-plus"></i> TP
                                                </button>
                                                <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-2 py-0"
                                                    onclick='editAtpModal(<?= json_encode([
                                                        "id" => $atp->id,
                                                        "cp_id" => $atp->cp_id,
                                                        "mapel_id" => $atp->mapel_id,
                                                        "kode_atp" => $atp->kode_atp,
                                                        "materi_pokok" => $atp->materi_pokok,
                                                        "alur_pembelajaran" => $atp->alur_pembelajaran,
                                                        "alokasi_waktu" => $atp->alokasi_waktu,
                                                        "kelas" => $atp->kelas,
                                                        "semester" => $atp->semester,
                                                    ], JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <a href="<?= base_url('dok_akademik/hapus_atp/' . $atp->id) ?>" class="btn btn-outline-danger btn-sm rounded-pill px-2 py-0" onclick="return confirm('Hapus ATP ini beserta TP di dalamnya?');">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <!-- LEVEL 3: TUJUAN PEMBELAJARAN (TP) -->
                                    <?php if (!empty($atp->tps)): ?>
                                        <div class="table-responsive mt-2">
                                            <table class="table table-sm table-bordered bg-white mb-0 align-middle">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th width="110" class="small">3. Kode TP</th>
                                                        <th class="small">Tujuan Pembelajaran (TP)</th>
                                                        <th class="small">Indikator / KKTP</th>
                                                        <?php if ($can_edit_atp): ?>
                                                            <th width="80" class="text-center small">Aksi</th>
                                                        <?php endif; ?>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($atp->tps as $tp): ?>
                                                        <tr>
                                                            <td class="fw-bold text-success small font-monospace"><?= htmlspecialchars($tp->kode_tp ?: '-') ?></td>
                                                            <td class="small"><?= nl2br(htmlspecialchars($tp->deskripsi_tp)) ?></td>
                                                            <td class="small text-muted"><?= nl2br(htmlspecialchars($tp->indikator_ketercapaian ?: '-')) ?></td>
                                                            <?php if ($can_edit_atp): ?>
                                                                <td class="text-center">
                                                                    <button type="button" class="btn btn-link btn-sm p-0 text-secondary me-1"
                                                                        onclick='editTpModal(<?= json_encode([
                                                                            "id" => $tp->id,
                                                                            "cp_id" => $tp->cp_id,
                                                                            "atp_id" => $tp->atp_id,
                                                                            "mapel_id" => $tp->mapel_id,
                                                                            "kode_tp" => $tp->kode_tp,
                                                                            "deskripsi_tp" => $tp->deskripsi_tp,
                                                                            "indikator_ketercapaian" => $tp->indikator_ketercapaian,
                                                                            "kelas" => $tp->kelas,
                                                                            "semester" => $tp->semester,
                                                                        ], JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                                                                        <i class="bi bi-pencil-square"></i>
                                                                    </button>
                                                                    <a href="<?= base_url('dok_akademik/hapus_tp/' . $tp->id) ?>" class="text-danger" onclick="return confirm('Hapus TP ini?');">
                                                                        <i class="bi bi-trash"></i>
                                                                    </a>
                                                                </td>
                                                            <?php endif; ?>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- MODAL CP -->
<div class="modal fade" id="modalCp" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form method="post" action="<?= base_url('dok_akademik/simpan_cp') ?>">
                <input type="hidden" name="id" id="cp_id">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold" id="modalCpTitle">Tambah Capaian Pembelajaran (CP)</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Mata Pelajaran *</label>
                            <select name="mapel_id" id="cp_mapel_id" class="form-select" required>
                                <option value="">-- Pilih Mapel --</option>
                                <?php foreach ($mapels as $m): ?>
                                    <option value="<?= $m->id ?>"><?= htmlspecialchars($m->nama_mapel) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">Fase *</label>
                            <select name="fase" id="cp_fase" class="form-select">
                                <option value="Fase E">Fase E (Kelas X)</option>
                                <option value="Fase F">Fase F (Kelas XI-XII)</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">Sumber</label>
                            <select name="sumber" id="cp_sumber" class="form-select">
                                <?php if ($is_admin_kurikulum): ?>
                                    <option value="Kementerian">Kementerian</option>
                                <?php endif; ?>
                                <option value="Adopsi Guru">Perangkat Guru</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Elemen CP *</label>
                        <input type="text" name="elemen" id="cp_elemen" class="form-control" required placeholder="Cth: Aljabar dan Fungsi / Menyimak dan Berbicara">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Deskripsi Capaian Pembelajaran (CP) *</label>
                        <textarea name="deskripsi_cp" id="cp_deskripsi" class="form-control" rows="4" required></textarea>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">Referensi Regulasi</label>
                        <input type="text" name="referensi_regulasi" id="cp_regulasi" class="form-control" value="Kurikulum Merdeka SMA (BSKAP Kemendikdasmen)">
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Simpan CP</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL ATP -->
<div class="modal fade" id="modalAtp" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form method="post" action="<?= base_url('dok_akademik/simpan_atp') ?>">
                <input type="hidden" name="id" id="atp_id">
                <input type="hidden" name="cp_id" id="atp_cp_id">
                <input type="hidden" name="mapel_id" id="atp_mapel_id">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold" id="modalAtpTitle">Tambah Alur Tujuan Pembelajaran (ATP)</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2 mb-3">
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">Kode ATP *</label>
                            <input type="text" name="kode_atp" id="atp_kode" class="form-control" required placeholder="Cth: MAT-E.1">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">Kelas</label>
                            <select name="kelas" id="atp_kelas" class="form-select">
                                <option value="X">Kelas X</option>
                                <option value="XI">Kelas XI</option>
                                <option value="XII">Kelas XII</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">Semester</label>
                            <select name="semester" id="atp_semester" class="form-select">
                                <option value="1">1 (Ganjil)</option>
                                <option value="2">2 (Genap)</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">Alokasi Waktu</label>
                            <input type="text" name="alokasi_waktu" id="atp_alokasi" class="form-control" placeholder="Cth: 12 JP">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Materi Pokok / Lingkup Materi *</label>
                        <input type="text" name="materi_pokok" id="atp_materi" class="form-control" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">Alur Pembelajaran *</label>
                        <textarea name="alur_pembelajaran" id="atp_alur" class="form-control" rows="3" required placeholder="Tahapan alur pembelajaran dari awal hingga asesmen..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Simpan ATP</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL TP -->
<div class="modal fade" id="modalTp" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form method="post" action="<?= base_url('dok_akademik/simpan_tp') ?>">
                <input type="hidden" name="id" id="tp_id">
                <input type="hidden" name="cp_id" id="tp_cp_id">
                <input type="hidden" name="atp_id" id="tp_atp_id">
                <input type="hidden" name="mapel_id" id="tp_mapel_id">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold" id="modalTpTitle">Tambah Tujuan Pembelajaran (TP)</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Kode TP *</label>
                            <input type="text" name="kode_tp" id="tp_kode" class="form-control" required placeholder="Cth: MAT-E.1.1">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Kelas</label>
                            <select name="kelas" id="tp_kelas" class="form-select">
                                <option value="X">Kelas X</option>
                                <option value="XI">Kelas XI</option>
                                <option value="XII">Kelas XII</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Semester</label>
                            <select name="semester" id="tp_semester" class="form-select">
                                <option value="1">1 (Ganjil)</option>
                                <option value="2">2 (Genap)</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Deskripsi Tujuan Pembelajaran (TP) *</label>
                        <textarea name="deskripsi_tp" id="tp_deskripsi" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">Indikator Ketercapaian (KKTP)</label>
                        <textarea name="indikator_ketercapaian" id="tp_indikator" class="form-control" rows="2" placeholder="Kriteria ketercapaian tujuan pembelajaran..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold">Simpan TP</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openCpModal() {
    document.getElementById('modalCpTitle').textContent = 'Tambah Capaian Pembelajaran (CP)';
    document.getElementById('cp_id').value = '';
    document.getElementById('cp_elemen').value = '';
    document.getElementById('cp_deskripsi').value = '';
    new bootstrap.Modal(document.getElementById('modalCp')).show();
}

function editCpModal(data) {
    document.getElementById('modalCpTitle').textContent = 'Edit Capaian Pembelajaran (CP)';
    document.getElementById('cp_id').value = data.id || '';
    document.getElementById('cp_mapel_id').value = data.mapel_id || '';
    document.getElementById('cp_fase').value = data.fase || 'Fase E';
    document.getElementById('cp_elemen').value = data.elemen || '';
    document.getElementById('cp_deskripsi').value = data.deskripsi_cp || '';
    if (document.getElementById('cp_sumber') && data.sumber) {
        document.getElementById('cp_sumber').value = data.sumber;
    }
    document.getElementById('cp_regulasi').value = data.referensi_regulasi || '';
    new bootstrap.Modal(document.getElementById('modalCp')).show();
}

function openAtpModal(cpId, mapelId) {
    document.getElementById('modalAtpTitle').textContent = 'Tambah Alur Tujuan Pembelajaran (ATP)';
    document.getElementById('atp_id').value = '';
    document.getElementById('atp_cp_id').value = cpId;
    document.getElementById('atp_mapel_id').value = mapelId;
    document.getElementById('atp_kode').value = '';
    document.getElementById('atp_materi').value = '';
    document.getElementById('atp_alur').value = '';
    document.getElementById('atp_alokasi').value = '';
    new bootstrap.Modal(document.getElementById('modalAtp')).show();
}

function editAtpModal(data) {
    document.getElementById('modalAtpTitle').textContent = 'Edit Alur Tujuan Pembelajaran (ATP)';
    document.getElementById('atp_id').value = data.id || '';
    document.getElementById('atp_cp_id').value = data.cp_id || '';
    document.getElementById('atp_mapel_id').value = data.mapel_id || '';
    document.getElementById('atp_kode').value = data.kode_atp || '';
    document.getElementById('atp_materi').value = data.materi_pokok || '';
    document.getElementById('atp_alur').value = data.alur_pembelajaran || '';
    document.getElementById('atp_alokasi').value = data.alokasi_waktu || '';
    document.getElementById('atp_kelas').value = data.kelas || 'X';
    document.getElementById('atp_semester').value = data.semester || '1';
    new bootstrap.Modal(document.getElementById('modalAtp')).show();
}

function openTpModal(atpId, cpId, mapelId, kelas, semester) {
    document.getElementById('modalTpTitle').textContent = 'Tambah Tujuan Pembelajaran (TP)';
    document.getElementById('tp_id').value = '';
    document.getElementById('tp_atp_id').value = atpId;
    document.getElementById('tp_cp_id').value = cpId;
    document.getElementById('tp_mapel_id').value = mapelId;
    document.getElementById('tp_kode').value = '';
    document.getElementById('tp_deskripsi').value = '';
    document.getElementById('tp_indikator').value = '';
    document.getElementById('tp_kelas').value = kelas || 'X';
    document.getElementById('tp_semester').value = semester || '1';
    new bootstrap.Modal(document.getElementById('modalTp')).show();
}

function editTpModal(data) {
    document.getElementById('modalTpTitle').textContent = 'Edit Tujuan Pembelajaran (TP)';
    document.getElementById('tp_id').value = data.id || '';
    document.getElementById('tp_cp_id').value = data.cp_id || '';
    document.getElementById('tp_atp_id').value = data.atp_id || '';
    document.getElementById('tp_mapel_id').value = data.mapel_id || '';
    document.getElementById('tp_kode').value = data.kode_tp || '';
    document.getElementById('tp_deskripsi').value = data.deskripsi_tp || '';
    document.getElementById('tp_indikator').value = data.indikator_ketercapaian || '';
    document.getElementById('tp_kelas').value = data.kelas || 'X';
    document.getElementById('tp_semester').value = data.semester || '1';
    new bootstrap.Modal(document.getElementById('modalTp')).show();
}
</script>
