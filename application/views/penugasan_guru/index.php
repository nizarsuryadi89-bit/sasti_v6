<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<div class="container-fluid px-3 px-md-4 py-4">
    <!-- Hero Header -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 60%, #2563eb 100%); color: #fff;">
        <div class="card-body p-4 d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="badge bg-white bg-opacity-25 text-white rounded-pill px-3 py-1 fw-semibold">
                        <i class="bi bi-file-earmark-text me-1"></i> SK Kepala Sekolah • Permendikdasmen No. 11/2025
                    </span>
                    <span class="badge bg-warning text-dark rounded-pill px-3 py-1 fw-bold">
                        <?= htmlspecialchars($sk->semester) ?> • TP <?= htmlspecialchars($sk->tahun_pelajaran) ?>
                    </span>
                </div>
                <h3 class="fw-bold mb-1">Penugasan Guru &amp; Penerbitan SK</h3>
                <p class="mb-0 text-white-50 small">
                    Nomor SK Aktif: <strong class="text-white"><?= htmlspecialchars($sk->nomor_sk) ?></strong>
                    &bull; <?= htmlspecialchars($sk->judul_lampiran) ?>
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-light text-primary rounded-pill px-3 py-2 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalBuatSk">
                    <i class="bi bi-plus-circle-fill me-1"></i> Buat SK Baru
                </button>
                <a href="<?= base_url('penugasan_guru/export_lampiran_csv/' . $sk->id) ?>" class="btn btn-success rounded-pill px-3 py-2 fw-bold shadow-sm">
                    <i class="bi bi-file-earmark-spreadsheet me-1"></i> Export CSV
                </a>
                <a href="<?= base_url('penugasan_guru/cetak_sk/' . $sk->id) ?>" target="_blank" class="btn btn-warning text-dark rounded-pill px-4 py-2 fw-bold shadow-sm">
                    <i class="bi bi-printer-fill me-1"></i> Cetak SK Resmi (PDF)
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

    <!-- Selector SK Aktif & Statistik Ringkas -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-4 d-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary flex-shrink-0" style="width: 48px; height: 48px;">
                        <i class="bi bi-person-badge-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">Guru Wali Bertugas</div>
                        <div class="fs-4 fw-bold text-dark"><?= (int) $stats['total_guru_wali'] ?> <span class="fs-6 fw-normal text-muted">guru</span></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-4 d-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success flex-shrink-0" style="width: 48px; height: 48px;">
                        <i class="bi bi-people-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">Murid Terbagi</div>
                        <div class="fs-4 fw-bold text-dark"><?= (int) $stats['total_terbagi'] ?> <span class="fs-6 fw-normal text-muted">/ <?= (int) $stats['total_siswa_aktif'] ?></span></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-4 d-flex align-items-center justify-content-center <?= $stats['belum_terbagi'] > 0 ? 'bg-warning bg-opacity-15 text-warning' : 'bg-info bg-opacity-10 text-info' ?> flex-shrink-0" style="width: 48px; height: 48px;">
                        <i class="bi bi-person-exclamation fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">Belum Ada Guru Wali</div>
                        <div class="fs-4 fw-bold text-dark"><?= (int) $stats['belum_terbagi'] ?> <span class="fs-6 fw-normal text-muted">murid</span></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-4 d-flex align-items-center justify-content-center bg-purple bg-opacity-10 text-primary flex-shrink-0" style="width: 48px; height: 48px; background: #ede9fe; color: #6d28d9 !important;">
                        <i class="bi bi-award-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">Program &amp; Tugas Guru</div>
                        <div class="fs-4 fw-bold text-dark"><?= (int) $stats['total_tugas_lain'] ?> <span class="fs-6 fw-normal text-muted">penugasan &bull; <?= count($program_list) ?> program</span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation Pills + SK Switcher -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
        <ul class="nav nav-pills gap-2 bg-white p-2 rounded-4 shadow-sm" id="penugasanTabs">
            <li class="nav-item">
                <a class="nav-link rounded-3 fw-semibold <?= ($active_tab === 'penugasan' || $active_tab === 'tugas_tambahan') ? 'active' : '' ?>" href="<?= base_url('penugasan_guru?sk_id=' . $sk->id . '&tab=penugasan') ?>">
                    <i class="bi bi-briefcase-fill me-1"></i> Program Sekolah &amp; Tugas Guru
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link rounded-3 fw-semibold <?= $active_tab === 'guru_wali' ? 'active' : '' ?>" href="<?= base_url('penugasan_guru?sk_id=' . $sk->id . '&tab=guru_wali') ?>">
                    <i class="bi bi-diagram-3-fill me-1"></i> Guru Wali (Siswa)
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link rounded-3 fw-semibold <?= $active_tab === 'naskah' ? 'active' : '' ?>" href="<?= base_url('penugasan_guru?sk_id=' . $sk->id . '&tab=naskah') ?>">
                    <i class="bi bi-file-earmark-richtext me-1"></i> Naskah SK &amp; Konsiderans
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link rounded-3 fw-semibold <?= $active_tab === 'arsip' ? 'active' : '' ?>" href="<?= base_url('penugasan_guru?sk_id=' . $sk->id . '&tab=arsip') ?>">
                    <i class="bi bi-archive-fill me-1"></i> Arsip SK (<?= count($sk_list) ?>)
                </a>
            </li>
        </ul>

        <?php if (count($sk_list) > 1): ?>
            <div class="d-flex align-items-center gap-2 bg-white px-3 py-2 rounded-4 shadow-sm">
                <span class="small text-muted fw-semibold text-nowrap">Pilih SK:</span>
                <select class="form-select form-select-sm border-0 bg-light fw-semibold" onchange="if(this.value) window.location.href=this.value;">
                    <?php foreach ($sk_list as $item): ?>
                        <option value="<?= base_url('penugasan_guru?sk_id=' . $item->id . '&tab=' . $active_tab) ?>" <?= (int) $item->id === (int) $sk->id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($item->nomor_sk) ?> (<?= $item->semester ?> <?= $item->tahun_pelajaran ?>)<?= $item->is_active ? ' ★' : '' ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endif; ?>
    </div>

    <!-- =================================================================== -->
    <!-- TAB 1: PEMBAGIAN GURU WALI (LAMPIRAN SK)                             -->
    <!-- =================================================================== -->
    <?php if ($active_tab === 'guru_wali'): ?>
        <!-- Rekap Beban Guru Wali -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-bottom py-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                <div>
                    <h5 class="fw-bold mb-0"><i class="bi bi-person-lines-fill text-primary me-2"></i>Rekap Pembagian Guru Wali</h5>
                    <small class="text-muted">Ringkasan jumlah murid bimbingan per Guru Wali (Lampiran Keputusan Kepala Sekolah).</small>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-primary btn-sm rounded-pill px-3 fw-bold" data-bs-toggle="modal" data-bs-target="#modalAutoDistribute">
                        <i class="bi bi-magic me-1"></i> Bagi Otomatis Merata
                    </button>
                    <?php if ($stats['total_terbagi'] > 0): ?>
                        <a href="<?= base_url('penugasan_guru/reset_semua_wali/' . $sk->id) ?>"
                           class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-semibold"
                           onclick="return confirm('Kosongkan seluruh penugasan Guru Wali pada SK ini?');">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Semua
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-body p-0">
                <?php if (empty($summary_guru_wali)): ?>
                    <div class="p-4 text-center">
                        <div class="text-muted mb-2"><i class="bi bi-inbox fs-2 opacity-50"></i></div>
                        <h6 class="fw-bold text-dark">Belum Ada Pembagian Guru Wali</h6>
                        <p class="small text-muted mb-3">Gunakan tombol <b>Bagi Otomatis Merata</b> untuk mendistribusikan seluruh murid ke guru secara adil (1 klik), atau centang murid pada tabel di bawah.</p>
                        <button type="button" class="btn btn-primary rounded-pill px-4 btn-sm fw-bold" data-bs-toggle="modal" data-bs-target="#modalAutoDistribute">
                            <i class="bi bi-magic me-1"></i> Mulai Bagi Otomatis Merata
                        </button>
                    </div>
                <?php else: ?>
                    <div class="table-responsive" style="max-height: 290px; overflow-y: auto;">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th class="ps-3" width="45">No</th>
                                    <th>Nama Guru Wali</th>
                                    <th>NIP</th>
                                    <th>Sebaran Kelas</th>
                                    <th class="text-center">L</th>
                                    <th class="text-center">P</th>
                                    <th class="text-center">Total Binaan</th>
                                    <th class="text-end pe-3" width="170">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; foreach ($summary_guru_wali as $sg): ?>
                                    <tr>
                                        <td class="ps-3 text-muted fw-semibold"><?= $no++ ?></td>
                                        <td class="fw-bold text-dark"><?= htmlspecialchars($sg->guru_namalengkap) ?></td>
                                        <td><span class="small text-muted font-monospace"><?= htmlspecialchars($sg->guru_nip ?: '-') ?></span></td>
                                        <td><span class="badge bg-light text-dark border fw-normal text-wrap text-start"><?= htmlspecialchars($sg->kelas_binaan ?: '-') ?></span></td>
                                        <td class="text-center small"><?= (int) $sg->total_l ?></td>
                                        <td class="text-center small"><?= (int) $sg->total_p ?></td>
                                        <td class="text-center"><span class="badge bg-primary rounded-pill px-3"><?= (int) $sg->total_siswa ?> murid</span></td>
                                        <td class="text-end pe-3">
                                            <a href="<?= base_url('penugasan_guru?sk_id=' . $sk->id . '&tab=guru_wali&guru_id=' . $sg->guru_id) ?>" class="btn btn-outline-primary btn-sm rounded-pill px-2 py-0" title="Lihat daftar murid">
                                                <i class="bi bi-eye"></i> Lihat
                                            </a>
                                            <a href="<?= base_url('penugasan_guru/clear_guru/' . $sk->id . '/' . $sg->guru_id) ?>"
                                               class="btn btn-outline-danger btn-sm rounded-pill px-2 py-0 ms-1"
                                               onclick="return confirm('Lepas seluruh murid bimbingan <?= htmlspecialchars($sg->guru_namalengkap, ENT_QUOTES) ?>?');"
                                               title="Kosongkan binaan guru ini">
                                                <i class="bi bi-trash"></i>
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

        <!-- Filter & Daftar Murid untuk Assign Manual -->
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-bottom py-3">
                <form method="get" action="<?= base_url('penugasan_guru') ?>" class="row g-2 align-items-end">
                    <input type="hidden" name="sk_id" value="<?= (int) $sk->id ?>">
                    <input type="hidden" name="tab" value="guru_wali">
                    <div class="col-6 col-md-2">
                        <label class="form-label small fw-bold text-muted mb-1">Tingkat</label>
                        <select name="tingkat" class="form-select form-select-sm">
                            <option value="">Semua Tingkat</option>
                            <?php foreach (['X', 'XI', 'XII'] as $t): ?>
                                <option value="<?= $t ?>" <?= ($filters['tingkat'] ?? '') === $t ? 'selected' : '' ?>>Kelas <?= $t ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-6 col-md-2">
                        <label class="form-label small fw-bold text-muted mb-1">Kelas / Rombel</label>
                        <select name="rombel_id" class="form-select form-select-sm">
                            <option value="">Semua Kelas</option>
                            <?php foreach ($rombels as $rb): ?>
                                <option value="<?= $rb->rombel_id ?>" <?= (string) ($filters['rombel_id'] ?? '') === (string) $rb->rombel_id ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($rb->rombel_nama) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label small fw-bold text-muted mb-1">Filter Guru Wali</label>
                        <select name="guru_id" class="form-select form-select-sm">
                            <option value="">Semua Status</option>
                            <option value="unassigned" <?= ($filters['guru_id'] ?? '') === 'unassigned' ? 'selected' : '' ?>>-- Belum Punya Guru Wali --</option>
                            <?php foreach ($gurus as $g): ?>
                                <option value="<?= $g->guru_id ?>" <?= (string) ($filters['guru_id'] ?? '') === (string) $g->guru_id ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($g->guru_namalengkap) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label small fw-bold text-muted mb-1">Cari Murid / NIS / NISN</label>
                        <input type="text" name="q" class="form-control form-control-sm" value="<?= htmlspecialchars((string) ($filters['q'] ?? '')) ?>" placeholder="Ketik nama, NISN, NIS...">
                    </div>
                    <div class="col-12 col-md-2 d-flex gap-1">
                        <button type="submit" class="btn btn-primary btn-sm flex-grow-1 rounded-3 fw-semibold">
                            <i class="bi bi-funnel-fill me-1"></i> Filter
                        </button>
                        <a href="<?= base_url('penugasan_guru?sk_id=' . $sk->id . '&tab=guru_wali') ?>" class="btn btn-light border btn-sm rounded-3" title="Reset Filter">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    </div>
                </form>
            </div>

            <form method="post" action="<?= base_url('penugasan_guru/assign_guru_wali') ?>" id="formAssignWali">
                <input type="hidden" name="sk_id" value="<?= (int) $sk->id ?>">
                <input type="hidden" name="filter_rombel_id" value="<?= htmlspecialchars((string) ($filters['rombel_id'] ?? '')) ?>">
                <input type="hidden" name="filter_tingkat" value="<?= htmlspecialchars((string) ($filters['tingkat'] ?? '')) ?>">
                <input type="hidden" name="filter_guru_id" value="<?= htmlspecialchars((string) ($filters['guru_id'] ?? '')) ?>">
                <input type="hidden" name="filter_q" value="<?= htmlspecialchars((string) ($filters['q'] ?? '')) ?>">

                <!-- Action Bar Assign Batch -->
                <div class="p-3 bg-light border-bottom d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-primary rounded-pill px-3 py-2" id="selectedCountBadge">0 murid dipilih</span>
                        <span class="small text-muted">Menampilkan <?= count($siswa_list) ?> murid</span>
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <select name="guru_id" class="form-select form-select-sm" style="min-width: 260px;">
                            <option value="">-- Pilih Guru Wali untuk Ditetapkan --</option>
                            <?php foreach ($gurus as $g): ?>
                                <option value="<?= $g->guru_id ?>"><?= htmlspecialchars($g->guru_namalengkap) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" name="action_mode" value="assign" class="btn btn-success btn-sm rounded-pill px-3 fw-bold">
                            <i class="bi bi-check2-circle me-1"></i> Tetapkan Guru Wali
                        </button>
                        <button type="submit" name="action_mode" value="unassign" class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-semibold" onclick="return confirm('Lepas penugasan Guru Wali untuk murid yang dicentang?');">
                            <i class="bi bi-person-dash me-1"></i> Lepas Wali
                        </button>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive" style="max-height: 520px; overflow-y: auto;">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th class="ps-3" width="40">
                                        <input type="checkbox" class="form-check-input" id="checkAllSiswa">
                                    </th>
                                    <th width="45">No</th>
                                    <th>NISN</th>
                                    <th>NIS</th>
                                    <th>Nama Murid</th>
                                    <th class="text-center" width="50">JK</th>
                                    <th width="90">Kelas</th>
                                    <th>Guru Wali Saat Ini</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($siswa_list)): ?>
                                    <tr>
                                        <td colspan="8" class="text-center py-4 text-muted">Tidak ada data murid sesuai filter.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php $n = 1; foreach ($siswa_list as $sw): ?>
                                        <tr>
                                            <td class="ps-3">
                                                <input type="checkbox" class="form-check-input cb-siswa" name="siswa_nims[]" value="<?= htmlspecialchars($sw->nim) ?>">
                                            </td>
                                            <td class="text-muted small"><?= $n++ ?></td>
                                            <td class="font-monospace small"><?= htmlspecialchars($sw->nisn) ?></td>
                                            <td class="font-monospace small"><?= htmlspecialchars($sw->nim) ?></td>
                                            <td class="fw-semibold text-dark"><?= htmlspecialchars($sw->nama) ?></td>
                                            <td class="text-center">
                                                <span class="badge bg-secondary bg-opacity-10 text-dark"><?= strtoupper((string) $sw->jenis_kelamin) ?></span>
                                            </td>
                                            <td><span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25"><?= htmlspecialchars($sw->rombel_nama) ?></span></td>
                                            <td>
                                                <?php if (!empty($sw->guru_wali_nama)): ?>
                                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 fw-semibold">
                                                        <i class="bi bi-person-check-fill me-1"></i><?= htmlspecialchars($sw->guru_wali_nama) ?>
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning bg-opacity-15 text-dark fw-normal">Belum ditentukan</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </form>
        </div>

    <!-- =================================================================== -->
    <!-- TAB 2: EDITOR NASKAH SK & KONSIDERANS (HALAMAN 1 & 2)                -->
    <!-- =================================================================== -->
    <?php elseif ($active_tab === 'naskah'): ?>
        <?php
        $menimbang_list = json_decode((string) ($sk->menimbang_json ?? '[]'), true);
        if (!is_array($menimbang_list) || empty($menimbang_list)) {
            $menimbang_list = json_decode($default_template['menimbang_json'], true);
        }
        $mengingat_list = json_decode((string) ($sk->mengingat_json ?? '[]'), true);
        if (!is_array($mengingat_list) || empty($mengingat_list)) {
            $mengingat_list = json_decode($default_template['mengingat_json'], true);
        }
        ?>
        <form method="post" action="<?= base_url('penugasan_guru/simpan_sk') ?>" class="card border-0 shadow-sm rounded-4">
            <input type="hidden" name="sk_id" value="<?= (int) $sk->id ?>">
            <div class="card-header bg-white border-bottom py-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                <div>
                    <h5 class="fw-bold mb-0"><i class="bi bi-file-earmark-text-fill text-primary me-2"></i>Editor Naskah Surat Keputusan Kepala Sekolah</h5>
                    <small class="text-muted">Format konsiderans (Menimbang &amp; Mengingat) serta diktum Memutuskan mengikuti template SK yang Anda unggah.</small>
                </div>
                <button type="submit" name="reset_template" value="1" class="btn btn-outline-secondary btn-sm rounded-pill px-3" onclick="return confirm('Kembalikan teks naskah SK ke template resmi Permendikdasmen No. 11/2025?');">
                    <i class="bi bi-arrow-clockwise me-1"></i> Muat Template Permendikdasmen 11/2025
                </button>
            </div>
            <div class="card-body p-4">
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-uppercase text-muted">Nomor Surat Keputusan *</label>
                        <input type="text" name="nomor_sk" class="form-control" required value="<?= htmlspecialchars($sk->nomor_sk) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-uppercase text-muted">Semester *</label>
                        <select name="semester" class="form-select">
                            <option value="GANJIL" <?= strtoupper($sk->semester) === 'GANJIL' ? 'selected' : '' ?>>GANJIL (Semester 1)</option>
                            <option value="GENAP" <?= strtoupper($sk->semester) === 'GENAP' ? 'selected' : '' ?>>GENAP (Semester 2)</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-uppercase text-muted">Tahun Pelajaran *</label>
                        <input type="text" name="tahun_pelajaran" class="form-control" required value="<?= htmlspecialchars($sk->tahun_pelajaran) ?>" placeholder="2026/2027">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-uppercase text-muted">Tentang (Judul Halaman 1 SK) *</label>
                        <input type="text" name="tentang" class="form-control" required value="<?= htmlspecialchars($sk->tentang) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-uppercase text-muted">Judul Lampiran Guru Wali *</label>
                        <input type="text" name="judul_lampiran" class="form-control" required value="<?= htmlspecialchars($sk->judul_lampiran) ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-uppercase text-muted">Ditetapkan di</label>
                        <input type="text" name="tempat_tetap" class="form-control" value="<?= htmlspecialchars($sk->tempat_tetap) ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-uppercase text-muted">Pada Tanggal</label>
                        <input type="date" name="tanggal_tetap" class="form-control" value="<?= htmlspecialchars($sk->tanggal_tetap) ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-uppercase text-muted">Nama Kepala Sekolah</label>
                        <input type="text" name="kepsek_nama" class="form-control" value="<?= htmlspecialchars($sk->kepsek_nama) ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-uppercase text-muted">NIP Kepala Sekolah</label>
                        <input type="text" name="kepsek_nip" class="form-control" value="<?= htmlspecialchars($sk->kepsek_nip) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-uppercase text-muted">Penomoran Tabel Lampiran</label>
                        <select name="mode_nomor_lampiran" class="form-select">
                            <option value="per_guru" <?= ($sk->mode_nomor_lampiran ?? 'per_guru') === 'per_guru' ? 'selected' : '' ?>>Reset 1..N per Guru Wali (Persis Contoh SK)</option>
                            <option value="global" <?= ($sk->mode_nomor_lampiran ?? '') === 'global' ? 'selected' : '' ?>>Berurutan Global (1..Total Murid)</option>
                        </select>
                    </div>
                    <div class="col-md-6 d-flex align-items-end pb-2">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="skIsActive" <?= $sk->is_active ? 'checked' : '' ?>>
                            <label class="form-check-label fw-semibold" for="skIsActive">Jadikan SK Aktif Utama</label>
                        </div>
                    </div>
                </div>

                <!-- Menimbang -->
                <div class="mb-4 p-3 rounded-4 bg-light border">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label fw-bold mb-0">Menimbang (Poin a, b, ...)</label>
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick="addKonsideransRow('wrapMenimbang', 'menimbang[]')">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Poin
                        </button>
                    </div>
                    <div id="wrapMenimbang" class="d-flex flex-column gap-2">
                        <?php foreach ($menimbang_list as $idx => $txt): ?>
                            <div class="input-group">
                                <span class="input-group-text bg-white fw-bold"><?= chr(97 + $idx) ?>.</span>
                                <textarea name="menimbang[]" class="form-control" rows="2"><?= htmlspecialchars($txt) ?></textarea>
                                <button type="button" class="btn btn-outline-danger" onclick="this.parentElement.remove();"><i class="bi bi-trash"></i></button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Mengingat -->
                <div class="mb-4 p-3 rounded-4 bg-light border">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label fw-bold mb-0">Mengingat (Dasar Hukum a, b, ...)</label>
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick="addKonsideransRow('wrapMengingat', 'mengingat[]')">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Dasar Hukum
                        </button>
                    </div>
                    <div id="wrapMengingat" class="d-flex flex-column gap-2">
                        <?php foreach ($mengingat_list as $idx => $txt): ?>
                            <div class="input-group">
                                <span class="input-group-text bg-white fw-bold"><?= chr(97 + $idx) ?>.</span>
                                <textarea name="mengingat[]" class="form-control" rows="2"><?= htmlspecialchars($txt) ?></textarea>
                                <button type="button" class="btn btn-outline-danger" onclick="this.parentElement.remove();"><i class="bi bi-trash"></i></button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Memutuskan / Menetapkan -->
                <div class="p-3 rounded-4 bg-light border">
                    <h6 class="fw-bold mb-3">MEMUTUSKAN / Menetapkan :</h6>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small fw-bold">Pertama</label>
                            <textarea name="diktum_pertama" class="form-control" rows="2"><?= htmlspecialchars($sk->diktum_pertama) ?></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Kedua (Tugas Tambahan Utama &amp; TTLE)</label>
                            <textarea name="diktum_kedua" class="form-control" rows="2"><?= htmlspecialchars($sk->diktum_kedua) ?></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Ketiga</label>
                            <textarea name="diktum_ketiga" class="form-control" rows="2"><?= htmlspecialchars($sk->diktum_ketiga) ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Keempat</label>
                            <textarea name="diktum_keempat" class="form-control" rows="2"><?= htmlspecialchars($sk->diktum_keempat) ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Kelima</label>
                            <textarea name="diktum_kelima" class="form-control" rows="2"><?= htmlspecialchars($sk->diktum_kelima) ?></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white border-top py-3 d-flex justify-content-end gap-2">
                <a href="<?= base_url('penugasan_guru/cetak_sk/' . $sk->id . '?bagian=sk') ?>" target="_blank" class="btn btn-outline-primary rounded-pill px-4">
                    <i class="bi bi-printer me-1"></i> Pratinjau Halaman 1–2
                </a>
                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">
                    <i class="bi bi-save me-1"></i> Simpan Naskah SK
                </button>
            </div>
        </form>

    <!-- =================================================================== -->
    <!-- TAB 1: PROGRAM SEKOLAH & TUGAS GURU (MULTI-LAMPIRAN SK)             -->
    <!-- =================================================================== -->
    <?php elseif ($active_tab === 'penugasan' || $active_tab === 'tugas_tambahan'): ?>
        <!-- Bar Tarik Otomatis dari Modul SASTI -->
        <div class="card border-0 shadow-sm rounded-4 mb-3">
            <div class="card-body py-3 d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3">
                <div>
                    <div class="fw-bold text-dark"><i class="bi bi-lightning-charge-fill text-warning me-1"></i> Tarik Otomatis dari Modul SASTI</div>
                    <small class="text-muted">Ambil penugasan guru yang sudah terdaftar di sistem agar otomatis menjadi Lampiran SK per Program Sekolah.</small>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="<?= base_url('penugasan_guru/sync_sumber/' . $sk->id . '/semua') ?>" class="btn btn-primary btn-sm rounded-pill px-3 fw-bold" onclick="return confirm('Tarik semua penugasan dari Jadwal Mengajar, Wali Kelas & BK, Kokurikuler, Role Jabatan, dan Guru Wali ke SK ini?');">
                        <i class="bi bi-cloud-download-fill me-1"></i> Tarik Semua Sumber
                    </a>
                    <a href="<?= base_url('penugasan_guru/sync_sumber/' . $sk->id . '/jadwal') ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">
                        <i class="bi bi-calendar-week me-1"></i> Jadwal Mengajar
                    </a>
                    <a href="<?= base_url('penugasan_guru/sync_sumber/' . $sk->id . '/walikelas') ?>" class="btn btn-outline-info btn-sm rounded-pill px-3 fw-semibold">
                        <i class="bi bi-person-badge me-1"></i> Wali Kelas &amp; BK
                    </a>
                    <a href="<?= base_url('penugasan_guru/sync_sumber/' . $sk->id . '/kokurikuler') ?>" class="btn btn-outline-success btn-sm rounded-pill px-3 fw-semibold">
                        <i class="bi bi-stars me-1"></i> Kokurikuler / Project
                    </a>
                    <a href="<?= base_url('penugasan_guru/sync_sumber/' . $sk->id . '/role_akses') ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold">
                        <i class="bi bi-shield-check me-1"></i> Wakasek / Pembina / Piket
                    </a>
                    <a href="<?= base_url('penugasan_guru/sync_sumber/' . $sk->id . '/guru_wali') ?>" class="btn btn-outline-dark btn-sm rounded-pill px-3 fw-semibold">
                        <i class="bi bi-people me-1"></i> Rekap Guru Wali
                    </a>
                </div>
            </div>
        </div>

        <!-- Daftar Program Sekolah / Lampiran SK -->
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-bottom py-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                <div>
                    <h5 class="fw-bold mb-0"><i class="bi bi-briefcase-fill text-primary me-2"></i>Daftar Penugasan Guru per Program Sekolah</h5>
                    <small class="text-muted">Setiap nama <b>Program / Lampiran</b> otomatis dicetak sebagai satu halaman Lampiran SK Kepala Sekolah tersendiri.</small>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <?php if (!empty($tugas_tambahan_list)): ?>
                        <a href="<?= base_url('penugasan_guru/cetak_sk/' . $sk->id . '?bagian=lampiran_program' . (!empty($tugas_filters['program_nama']) ? '&program=' . urlencode($tugas_filters['program_nama']) : '')) ?>" target="_blank" class="btn btn-outline-warning text-dark btn-sm rounded-pill px-3 fw-bold">
                            <i class="bi bi-printer me-1"></i> Cetak Lampiran Program<?= !empty($tugas_filters['program_nama']) ? ' Ini' : '' ?>
                        </a>
                        <a href="<?= base_url('penugasan_guru/clear_tugas/' . $sk->id) ?>" class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-semibold" onclick="return confirm('Kosongkan seluruh daftar penugasan program pada SK ini?');">
                            <i class="bi bi-trash me-1"></i> Kosongkan
                        </a>
                    <?php endif; ?>
                    <button type="button" class="btn btn-primary btn-sm rounded-pill px-3 fw-bold" data-bs-toggle="modal" data-bs-target="#modalTambahTugas">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Penugasan Guru
                    </button>
                </div>
            </div>

            <!-- Filter Program & Kategori -->
            <div class="p-3 bg-light border-bottom">
                <form method="get" action="<?= base_url('penugasan_guru') ?>" class="row g-2 align-items-end">
                    <input type="hidden" name="sk_id" value="<?= (int) $sk->id ?>">
                    <input type="hidden" name="tab" value="penugasan">
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-bold text-muted mb-1">Program Sekolah / Lampiran</label>
                        <select name="program_nama" class="form-select form-select-sm">
                            <option value="">-- Semua Program (<?= count($program_list) ?>) --</option>
                            <?php foreach ($program_list as $prog): ?>
                                <option value="<?= htmlspecialchars($prog) ?>" <?= ($tugas_filters['program_nama'] ?? '') === $prog ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($prog) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="form-label small fw-bold text-muted mb-1">Kategori Tugas</label>
                        <select name="jenis_tugas" class="form-select form-select-sm">
                            <option value="">Semua Kategori</option>
                            <?php foreach (['Program Sekolah', 'Utama', 'TTLE', 'Mengajar'] as $jt): ?>
                                <option value="<?= $jt ?>" <?= ($tugas_filters['jenis_tugas'] ?? '') === $jt ? 'selected' : '' ?>><?= $jt ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="form-label small fw-bold text-muted mb-1">Cari Guru / Rincian / Unit</label>
                        <input type="text" name="tq" class="form-control form-control-sm" value="<?= htmlspecialchars((string) ($tugas_filters['q'] ?? '')) ?>" placeholder="Ketik nama guru, tugas, kelas...">
                    </div>
                    <div class="col-12 col-md-2 d-flex gap-1">
                        <button type="submit" class="btn btn-primary btn-sm flex-grow-1 rounded-3 fw-semibold">
                            <i class="bi bi-funnel-fill me-1"></i> Filter
                        </button>
                        <a href="<?= base_url('penugasan_guru?sk_id=' . $sk->id . '&tab=penugasan') ?>" class="btn btn-light border btn-sm rounded-3" title="Reset Filter">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    </div>
                </form>

                <?php if (!empty($program_list)): ?>
                    <div class="d-flex flex-wrap gap-1 mt-2 pt-2 border-top">
                        <a href="<?= base_url('penugasan_guru?sk_id=' . $sk->id . '&tab=penugasan') ?>" class="badge rounded-pill text-decoration-none px-2 py-1 <?= empty($tugas_filters['program_nama']) ? 'bg-primary text-white' : 'bg-white text-dark border' ?>">
                            Semua
                        </a>
                        <?php foreach ($program_list as $prog): ?>
                            <a href="<?= base_url('penugasan_guru?sk_id=' . $sk->id . '&tab=penugasan&program_nama=' . urlencode($prog)) ?>" class="badge rounded-pill text-decoration-none px-2 py-1 <?= ($tugas_filters['program_nama'] ?? '') === $prog ? 'bg-primary text-white' : 'bg-white text-dark border' ?>">
                                <?= htmlspecialchars($prog) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3" width="45">No</th>
                                <th>Program / Lampiran</th>
                                <th>Nama Guru</th>
                                <th>Kategori</th>
                                <th>Rincian Tugas / Jabatan</th>
                                <th>Unit / Kelas / Ket</th>
                                <th class="text-center">JP</th>
                                <th class="text-end pe-3" width="75">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($tugas_tambahan_list)): ?>
                                <tr>
                                    <td colspan="8" class="text-center py-5 text-muted">
                                        <i class="bi bi-folder-plus fs-2 d-block mb-2 opacity-50"></i>
                                        Belum ada penugasan program sekolah pada SK ini.<br>
                                        Klik <b>Tarik Semua Sumber</b> di atas untuk menarik data guru dari Jadwal Mengajar, Wali Kelas, Kokurikuler, &amp; Role Jabatan, atau klik <b>Tambah Penugasan Guru</b>.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php $nt = 1; foreach ($tugas_tambahan_list as $tt): ?>
                                    <tr>
                                        <td class="ps-3 text-muted"><?= $nt++ ?></td>
                                        <td>
                                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 text-wrap text-start">
                                                <?= htmlspecialchars($tt->program_nama ?: $tt->nama_tugas) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark"><?= htmlspecialchars($tt->guru_namalengkap) ?></div>
                                            <small class="text-muted font-monospace"><?= htmlspecialchars($tt->guru_nip ?: '-') ?></small>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border"><?= htmlspecialchars($tt->jenis_tugas) ?></span>
                                        </td>
                                        <td class="fw-semibold"><?= htmlspecialchars($tt->nama_tugas) ?></td>
                                        <td class="text-muted small"><?= htmlspecialchars($tt->keterangan ?: '-') ?></td>
                                        <td class="text-center fw-bold"><?= (int) $tt->ekuivalensi_jp ?></td>
                                        <td class="text-end pe-3">
                                            <a href="<?= base_url('penugasan_guru/hapus_tugas_tambahan/' . $tt->id . '/' . $sk->id) ?>"
                                               class="btn btn-sm btn-outline-danger rounded-circle"
                                               onclick="return confirm('Hapus penugasan ini?');">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    <!-- =================================================================== -->
    <!-- TAB 4: ARSIP & DAFTAR SK                                             -->
    <!-- =================================================================== -->
    <?php elseif ($active_tab === 'arsip'): ?>
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0"><i class="bi bi-archive-fill text-primary me-2"></i>Daftar Dokumen SK Penugasan</h5>
                <button type="button" class="btn btn-primary btn-sm rounded-pill px-3 fw-bold" data-bs-toggle="modal" data-bs-target="#modalBuatSk">
                    <i class="bi bi-plus-lg me-1"></i> Buat SK Baru
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Nomor SK</th>
                                <th>Tentang / Lampiran</th>
                                <th>Semester &amp; TP</th>
                                <th>Tanggal Tetap</th>
                                <th>Status</th>
                                <th class="text-end pe-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($sk_list as $item): ?>
                                <tr>
                                    <td class="ps-3 fw-bold text-primary"><?= htmlspecialchars($item->nomor_sk) ?></td>
                                    <td>
                                        <div class="fw-semibold text-dark"><?= htmlspecialchars($item->tentang) ?></div>
                                        <small class="text-muted"><?= htmlspecialchars($item->judul_lampiran) ?></small>
                                    </td>
                                    <td><?= htmlspecialchars($item->semester) ?> • <?= htmlspecialchars($item->tahun_pelajaran) ?></td>
                                    <td><?= date('d/m/Y', strtotime($item->tanggal_tetap)) ?></td>
                                    <td>
                                        <?php if ($item->is_active): ?>
                                            <span class="badge bg-success rounded-pill px-3">Aktif</span>
                                        <?php else: ?>
                                            <a href="<?= base_url('penugasan_guru/aktifkan_sk/' . $item->id) ?>" class="badge bg-light text-dark border text-decoration-none">Aktifkan</a>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end pe-3 text-nowrap">
                                        <a href="<?= base_url('penugasan_guru?sk_id=' . $item->id . '&tab=guru_wali') ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">Kelola</a>
                                        <a href="<?= base_url('penugasan_guru/cetak_sk/' . $item->id) ?>" target="_blank" class="btn btn-sm btn-warning text-dark rounded-pill px-3 ms-1"><i class="bi bi-printer"></i> Cetak</a>
                                        <?php if (count($sk_list) > 1): ?>
                                            <a href="<?= base_url('penugasan_guru/hapus_sk/' . $item->id) ?>" class="btn btn-sm btn-outline-danger rounded-circle ms-1" onclick="return confirm('Hapus dokumen SK ini beserta datanya?');"><i class="bi bi-trash"></i></a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- ======================================================================= -->
<!-- MODAL: AUTO DISTRIBUSI GURU WALI MERATA                                 -->
<!-- ======================================================================= -->
<div class="modal fade" id="modalAutoDistribute" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <form method="post" action="<?= base_url('penugasan_guru/auto_distribute') ?>" class="d-flex flex-column overflow-hidden w-100" style="min-height: 0; max-height: 100%;">
                <input type="hidden" name="sk_id" value="<?= (int) $sk->id ?>">
                <div class="modal-header bg-primary text-white border-0 py-3 flex-shrink-0">
                    <h5 class="modal-title fw-bold"><i class="bi bi-magic me-2"></i>Bagi Siswa ke Guru Wali Secara Otomatis &amp; Merata</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4" style="overflow-y: auto; flex: 1 1 auto; min-height: 0; max-height: calc(100vh - 210px);">
                    <div class="alert alert-info border-0 rounded-3 small mb-3">
                        <i class="bi bi-info-circle-fill me-1"></i>
                        Sistem akan membagi siswa secara adil ke seluruh guru yang Anda centang (sekitar 18–26 siswa per Guru Wali, tergantung jumlah siswa dan guru terpilih).
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-uppercase text-muted">Strategi Urutan Murid</label>
                            <select name="sort_mode" class="form-select">
                                <option value="urut_kelas">Urut per Kelas / Rombel (X-1 s.d. XII-11)</option>
                                <option value="urut_nis">Urut NIS Angkatan (Persis Halaman 14–32 SK)</option>
                            </select>
                        </div>
                        <div class="col-md-6 d-flex align-items-end pb-1">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="overwrite" value="1" id="autoOverwrite">
                                <label class="form-check-label small fw-semibold" for="autoOverwrite">
                                    Timpa penugasan lama di kelas terpilih (jika tidak dicentang, hanya mengisi murid yang belum punya wali)
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Pilih Cakupan Kelas -->
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label fw-bold small text-uppercase text-muted mb-0">Cakupan Kelas (Kosongkan = Semua Kelas Aktif)</label>
                            <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none" onclick="toggleGroupChecks('.cb-auto-rombel')">Pilih/Batal Semua Kelas</button>
                        </div>
                        <div class="d-flex flex-wrap gap-2 p-2 border rounded-3 bg-light" style="max-height: 115px; overflow-y: auto;">
                            <?php foreach ($rombels as $rb): ?>
                                <div class="form-check form-check-inline m-0">
                                    <input class="form-check-input cb-auto-rombel" type="checkbox" name="rombel_ids[]" value="<?= $rb->rombel_id ?>" id="rb_auto_<?= $rb->rombel_id ?>">
                                    <label class="form-check-label small" for="rb_auto_<?= $rb->rombel_id ?>"><?= htmlspecialchars($rb->rombel_nama) ?></label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Pilih Guru Wali -->
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label fw-bold small text-uppercase text-muted mb-0">
                                Pilih Guru yang Bertugas sebagai Guru Wali <span class="badge bg-primary ms-1" id="autoGuruCountBadge">0 guru</span>
                            </label>
                            <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none" onclick="toggleGroupChecks('.cb-auto-guru'); updateAutoGuruCount();">Pilih/Batal Semua Guru</button>
                        </div>
                        <input type="text" class="form-control form-control-sm mb-2" id="searchAutoGuru" placeholder="Cari nama guru...">
                        <div class="border rounded-3 p-2 bg-white" style="max-height: 210px; overflow-y: auto;" id="listAutoGuru">
                            <?php foreach ($gurus as $g): ?>
                                <div class="form-check py-1 border-bottom border-light auto-guru-item" data-name="<?= htmlspecialchars(strtolower($g->guru_namalengkap)) ?>">
                                    <input class="form-check-input cb-auto-guru" type="checkbox" name="guru_ids[]" value="<?= $g->guru_id ?>" id="g_auto_<?= $g->guru_id ?>">
                                    <label class="form-check-label small d-flex justify-content-between w-100" for="g_auto_<?= $g->guru_id ?>">
                                        <span class="fw-medium"><?= htmlspecialchars($g->guru_namalengkap) ?></span>
                                        <span class="text-muted"><?= htmlspecialchars($g->guru_mapel) ?></span>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0 flex-shrink-0">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">
                        <i class="bi bi-magic me-1"></i> Jalankan Distribusi Otomatis
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ======================================================================= -->
<!-- MODAL: TAMBAH PENUGASAN PROGRAM SEKOLAH (MULTI GURU)                    -->
<!-- ======================================================================= -->
<div class="modal fade" id="modalTambahTugas" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form method="post" action="<?= base_url('penugasan_guru/simpan_tugas_batch') ?>">
                <input type="hidden" name="sk_id" value="<?= (int) $sk->id ?>">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold"><i class="bi bi-briefcase-fill text-primary me-2"></i>Tambah Penugasan Program Sekolah</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2 mb-3">
                        <div class="col-md-8">
                            <label class="form-label fw-bold small">Program Sekolah / Judul Lampiran SK *</label>
                            <select name="program_preset" id="programPresetSelect" class="form-select" required onchange="toggleCustomProgramInput(this.value)">
                                <option value="">-- Pilih Program Sekolah --</option>
                                <optgroup label="Manajemen &amp; Pimpinan Sekolah">
                                    <option value="Wakil Kepala Sekolah &amp; Staf">Wakil Kepala Sekolah &amp; Staf</option>
                                    <option value="Kepala Lab dan Perpustakaan">Kepala Lab dan Perpustakaan</option>
                                    <option value="Wali Kelas">Wali Kelas</option>
                                    <option value="Pembagian Tugas Mengajar (KBM)">Pembagian Tugas Mengajar (KBM)</option>
                                    <option value="Ketua / Koordinator MGMP">Ketua / Koordinator MGMP</option>
                                </optgroup>
                                <optgroup label="Kesiswaan, Project &amp; Pembiasaan">
                                    <option value="Pembina Ekstrakurikuler dan OSIS">Pembina Ekstrakurikuler dan OSIS</option>
                                    <option value="Pembina Kegiatan Perlombaan">Pembina Kegiatan Perlombaan</option>
                                    <option value="Koordinator Project">Koordinator Project</option>
                                    <option value="Fasilitator Project">Fasilitator Project</option>
                                    <option value="Koordinator Kegiatan Keagamaan">Koordinator Kegiatan Keagamaan</option>
                                    <option value="Pendamping Pembiasaan Positif Pagi (PPP)">Pendamping Pembiasaan Positif Pagi (PPP)</option>
                                    <option value="Pengelola Poe Ibu">Pengelola Poe Ibu</option>
                                </optgroup>
                                <optgroup label="Tim Mutu, Satgas, TIK &amp; Piket">
                                    <option value="Satgas PPKSP (Pencegahan dan Penanganan Kekerasan)">Satgas PPKSP (Pencegahan &amp; Penanganan Kekerasan)</option>
                                    <option value="Tim Penjaminan Mutu Pendidikan Sekolah (TPMPS)">Tim Penjaminan Mutu Pendidikan Sekolah (TPMPS)</option>
                                    <option value="Tim Kreatif dan Publikasi Sekolah">Tim Kreatif dan Publikasi Sekolah</option>
                                    <option value="Koordinator Pengembangan Kompetensi Guru">Koordinator Pengembangan Kompetensi Guru</option>
                                    <option value="Koordinator Penilaian Kinerja Guru">Koordinator Penilaian Kinerja Guru</option>
                                    <option value="Operator TIK E-Rapor">Operator TIK E-Rapor</option>
                                    <option value="Pengelola Aplikasi SIAGA PATAS">Pengelola Aplikasi SIAGA PATAS</option>
                                    <option value="Proktor ANBK, OSNK dan TKA">Proktor ANBK, OSNK dan TKA</option>
                                    <option value="Operator BOS / BOPD">Operator BOS / BOPD</option>
                                    <option value="Pembagian Tugas Piket Wakasek">Pembagian Tugas Piket Wakasek</option>
                                    <option value="Guru Piket">Guru Piket</option>
                                </optgroup>
                                <option value="__custom__">+ Tulis Nama Program Custom Lainnya...</option>
                            </select>
                            <input type="text" name="program_custom" id="programCustomInput" class="form-control mt-2 d-none" placeholder="Masukkan nama program / lampiran SK custom...">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small">Kategori</label>
                            <select name="jenis_tugas" class="form-select">
                                <option value="Program Sekolah">Program Sekolah</option>
                                <option value="Utama">Tugas Tambahan Utama</option>
                                <option value="TTLE">TTLE (Ekuivalensi)</option>
                                <option value="Mengajar">Tugas Mengajar</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-5">
                            <label class="form-label fw-bold small">Rincian Tugas / Jabatan *</label>
                            <input type="text" name="nama_tugas" class="form-control" required placeholder="Cth: Wakasek Kurikulum / Pembina OSIS / Anggota">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label fw-bold small">Unit / Kelas / Hari / Bidang (KET)</label>
                            <input type="text" name="keterangan" class="form-control" placeholder="Cth: Kelas X-1 / Senin / Bidang IT / Pramuka">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-bold small">JP</label>
                            <input type="number" name="ekuivalensi_jp" class="form-control" value="2" min="0">
                        </div>
                    </div>

                    <div class="border rounded-3 p-2 bg-light">
                        <div class="d-flex justify-content-between align-items-center mb-2 gap-2">
                            <label class="form-label fw-bold small mb-0">Pilih Guru yang Ditugaskan (Bisa Banyak) *</label>
                            <div class="d-flex align-items-center gap-1">
                                <input type="text" id="searchModalGuru" class="form-control form-control-sm" style="width: 190px;" placeholder="Cari nama guru...">
                                <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none" onclick="toggleGroupChecks('.cb-modal-guru')">Pilih Semua</button>
                            </div>
                        </div>
                        <div style="max-height: 210px; overflow-y: auto;" class="bg-white rounded p-2 border">
                            <div class="row g-1">
                                <?php foreach ($gurus as $g): ?>
                                    <div class="col-md-6 modal-guru-item" data-name="<?= strtolower(htmlspecialchars($g->guru_namalengkap)) ?>">
                                        <div class="form-check">
                                            <input class="form-check-input cb-modal-guru" type="checkbox" name="guru_ids[]" value="<?= $g->guru_id ?>" id="mg_<?= $g->guru_id ?>">
                                            <label class="form-check-label small" for="mg_<?= $g->guru_id ?>">
                                                <?= htmlspecialchars($g->guru_namalengkap) ?>
                                            </label>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Simpan Penugasan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ======================================================================= -->
<!-- MODAL: BUAT SK BARU                                                     -->
<!-- ======================================================================= -->
<div class="modal fade" id="modalBuatSk" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form method="post" action="<?= base_url('penugasan_guru/buat_sk') ?>">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold"><i class="bi bi-file-earmark-plus-fill text-primary me-2"></i>Buat Dokumen SK Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Nomor SK *</label>
                        <input type="text" name="nomor_sk" class="form-control" required value="<?= htmlspecialchars($default_template['nomor_sk']) ?>">
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-bold small">Semester</label>
                            <select name="semester" class="form-select">
                                <option value="GANJIL">GANJIL</option>
                                <option value="GENAP">GENAP</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold small">Tahun Pelajaran *</label>
                            <input type="text" name="tahun_pelajaran" class="form-control" required value="<?= htmlspecialchars($default_template['tahun_pelajaran']) ?>">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Tentang *</label>
                        <input type="text" name="tentang" class="form-control" required value="<?= htmlspecialchars($default_template['tentang']) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Judul Lampiran *</label>
                        <input type="text" name="judul_lampiran" class="form-control" required value="<?= htmlspecialchars($default_template['judul_lampiran']) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Tanggal Penetapan</label>
                        <input type="date" name="tanggal_tetap" class="form-control" value="<?= date('Y-m-d') ?>">
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-bold small">Salin Data Pembagian dari SK Lain (Opsional)</label>
                        <select name="copy_from_sk_id" class="form-select">
                            <option value="">-- Mulai Kosong --</option>
                            <?php foreach ($sk_list as $item): ?>
                                <option value="<?= $item->id ?>"><?= htmlspecialchars($item->nomor_sk) ?> (<?= $item->semester ?> <?= $item->tahun_pelajaran ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Buat SK</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function toggleGroupChecks(selector) {
    const items = Array.from(document.querySelectorAll(selector));
    const visible = items.filter(el => {
        const parent = el.closest('.auto-guru-item, .modal-guru-item');
        return !parent || !parent.classList.contains('d-none');
    });
    const allChecked = visible.length > 0 && visible.every(cb => cb.checked);
    visible.forEach(cb => { cb.checked = !allChecked; });
}

function toggleCustomProgramInput(val) {
    const customInput = document.getElementById('programCustomInput');
    if (!customInput) return;
    if (val === '__custom__') {
        customInput.classList.remove('d-none');
        customInput.required = true;
        customInput.focus();
    } else {
        customInput.classList.add('d-none');
        customInput.required = false;
    }
}

function updateAutoGuruCount() {
    const count = document.querySelectorAll('.cb-auto-guru:checked').length;
    const badge = document.getElementById('autoGuruCountBadge');
    if (badge) badge.textContent = count + ' guru';
}

function addKonsideransRow(containerId, inputName) {
    const wrap = document.getElementById(containerId);
    if (!wrap) return;
    const idx = wrap.children.length;
    const letter = String.fromCharCode(97 + (idx % 26));
    const div = document.createElement('div');
    div.className = 'input-group';
    div.innerHTML = `<span class="input-group-text bg-white fw-bold">${letter}.</span>
        <textarea name="${inputName}" class="form-control" rows="2"></textarea>
        <button type="button" class="btn btn-outline-danger" onclick="this.parentElement.remove();"><i class="bi bi-trash"></i></button>`;
    wrap.appendChild(div);
}

document.addEventListener('DOMContentLoaded', function () {
    const checkAll = document.getElementById('checkAllSiswa');
    const cbs = document.querySelectorAll('.cb-siswa');
    const badge = document.getElementById('selectedCountBadge');

    function syncSelectedCount() {
        const n = document.querySelectorAll('.cb-siswa:checked').length;
        if (badge) badge.textContent = n + ' murid dipilih';
    }

    if (checkAll) {
        checkAll.addEventListener('change', function () {
            cbs.forEach(cb => { cb.checked = checkAll.checked; });
            syncSelectedCount();
        });
    }

    cbs.forEach(cb => cb.addEventListener('change', syncSelectedCount));

    document.querySelectorAll('.cb-auto-guru').forEach(cb => {
        cb.addEventListener('change', updateAutoGuruCount);
    });

    const searchAuto = document.getElementById('searchAutoGuru');
    if (searchAuto) {
        searchAuto.addEventListener('input', function () {
            const q = this.value.trim().toLowerCase();
            document.querySelectorAll('.auto-guru-item').forEach(item => {
                const name = item.getAttribute('data-name') || '';
                item.classList.toggle('d-none', q !== '' && !name.includes(q));
            });
        });
    }

    const searchModalGuru = document.getElementById('searchModalGuru');
    if (searchModalGuru) {
        searchModalGuru.addEventListener('input', function () {
            const q = this.value.trim().toLowerCase();
            document.querySelectorAll('.modal-guru-item').forEach(item => {
                const name = item.getAttribute('data-name') || '';
                item.classList.toggle('d-none', q !== '' && !name.includes(q));
            });
        });
    }
});
</script>
