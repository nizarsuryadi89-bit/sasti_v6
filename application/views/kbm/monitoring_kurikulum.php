<div class="container-fluid px-3 px-md-4 py-4">
    <!-- Header Page Banner -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden" style="background: linear-gradient(135deg, #002366 0%, #1e3a8a 100%);">
        <div class="card-body p-4 text-white">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <span class="badge bg-warning text-dark fw-bold px-3 py-1 rounded-pill mb-2">
                        <i class="bi bi-shield-check me-1"></i> Tim Kurikulum & Pimpinan
                    </span>
                    <h3 class="fw-bold mb-1">Monitoring KBM & Presensi Mengajar Guru</h3>
                    <p class="mb-0 text-white-50 small">
                        Laporan real-time kehadiran guru di kelas oleh Ketua Murid (KM) dan Sekretaris Kelas SMAN 4 Tasikmalaya
                    </p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-light rounded-pill px-3 fw-semibold shadow-sm text-primary" onclick="window.location.reload();">
                        <i class="bi bi-arrow-clockwise me-1"></i> Segarkan Data
                    </button>
                    <a href="<?= site_url('kbm/export_excel?bulan=' . $bulan . '&tahun=' . $tahun) ?>" class="btn btn-success rounded-pill px-3 fw-semibold shadow-sm text-white">
                        <i class="bi bi-file-earmark-excel-fill me-1"></i> Export Rekap Excel
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary KPI Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 bg-white h-100 p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-secondary small fw-bold text-uppercase">Total Jam KBM</span>
                    <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        <i class="bi bi-calendar-week fs-5"></i>
                    </div>
                </div>
                <h3 class="fw-bold text-dark mb-0"><?= $live['summary']['total_jadwal'] ?></h3>
                <small class="text-muted">Dari <?= $live['summary']['total_rombel'] ?> rombel aktif hari ini</small>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 bg-white h-100 p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-success small fw-bold text-uppercase">Guru Masuk</span>
                    <div class="rounded-circle bg-success-subtle text-success d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        <i class="bi bi-person-check-fill fs-5"></i>
                    </div>
                </div>
                <div class="d-flex align-items-baseline gap-2">
                    <h3 class="fw-bold text-success mb-0"><?= $live['summary']['total_masuk'] ?></h3>
                    <?php 
                        $pct_masuk = $live['summary']['total_jadwal'] > 0 ? round(($live['summary']['total_masuk'] / $live['summary']['total_jadwal']) * 100, 1) : 0;
                    ?>
                    <span class="badge bg-success-subtle text-success fw-bold"><?= $pct_masuk ?>%</span>
                </div>
                <small class="text-muted">Hadir fisik mengajar</small>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 bg-white h-100 p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-warning small fw-bold text-uppercase">Ada Tugas</span>
                    <div class="rounded-circle bg-warning-subtle text-warning d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        <i class="bi bi-journal-text fs-5"></i>
                    </div>
                </div>
                <div class="d-flex align-items-baseline gap-2">
                    <h3 class="fw-bold text-warning mb-0"><?= $live['summary']['total_ada_tugas'] ?></h3>
                    <?php 
                        $pct_tugas = $live['summary']['total_jadwal'] > 0 ? round(($live['summary']['total_ada_tugas'] / $live['summary']['total_jadwal']) * 100, 1) : 0;
                    ?>
                    <span class="badge bg-warning-subtle text-warning fw-bold"><?= $pct_tugas ?>%</span>
                </div>
                <small class="text-muted">Tidak hadir fisik, ada tugas</small>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 bg-white h-100 p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-danger small fw-bold text-uppercase">Tanpa Tugas</span>
                    <div class="rounded-circle bg-danger-subtle text-danger d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        <i class="bi bi-x-circle-fill fs-5"></i>
                    </div>
                </div>
                <div class="d-flex align-items-baseline gap-2">
                    <h3 class="fw-bold text-danger mb-0"><?= $live['summary']['total_tanpa_tugas'] ?></h3>
                    <?php 
                        $pct_kosong = $live['summary']['total_jadwal'] > 0 ? round(($live['summary']['total_tanpa_tugas'] / $live['summary']['total_jadwal']) * 100, 1) : 0;
                    ?>
                    <span class="badge bg-danger-subtle text-danger fw-bold"><?= $pct_kosong ?>%</span>
                </div>
                <small class="text-muted">Kelas kosong tanpa tugas</small>
            </div>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <ul class="nav nav-pills nav-fill bg-white p-2 rounded-4 shadow-sm mb-4" id="kbmTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active rounded-pill fw-bold py-2" id="live-tab" data-bs-toggle="pill" data-bs-target="#tab-live" type="button" role="tab">
                <i class="bi bi-broadcast me-1"></i> Live Grid Hari Ini
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link rounded-pill fw-bold py-2" id="rekap-tab" data-bs-toggle="pill" data-bs-target="#tab-rekap" type="button" role="tab">
                <i class="bi bi-bar-chart-fill me-1"></i> Rekap Kehadiran Guru (Bulanan)
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link rounded-pill fw-bold py-2" id="pengurus-tab" data-bs-toggle="pill" data-bs-target="#tab-pengurus" type="button" role="tab">
                <i class="bi bi-people-fill me-1"></i> Pengurus Kelas (KM & Sekretaris)
            </button>
        </li>
    </ul>

    <!-- Tab Contents -->
    <div class="tab-content" id="kbmTabsContent">
        <!-- ================= TAB 1: LIVE GRID ================= -->
        <div class="tab-pane fade show active" id="tab-live" role="tabpanel">
            <!-- Filter Bar Live -->
            <div class="card border-0 shadow-sm rounded-4 p-3 mb-4 bg-white">
                <form method="GET" action="<?= site_url('kbm/monitoring') ?>" class="row g-2 align-items-center">
                    <div class="col-12 col-md-4">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-calendar-event"></i></span>
                            <input type="date" name="tanggal" class="form-control bg-light border-start-0" value="<?= htmlspecialchars($tanggal) ?>" onchange="this.form.submit()">
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <select name="tingkat" class="form-select bg-light" onchange="this.form.submit()">
                            <option value="">Semua Tingkat (X, XI, XII)</option>
                            <option value="X" <?= $tingkat == 'X' ? 'selected' : '' ?>>Tingkat X</option>
                            <option value="XI" <?= $tingkat == 'XI' ? 'selected' : '' ?>>Tingkat XI</option>
                            <option value="XII" <?= $tingkat == 'XII' ? 'selected' : '' ?>>Tingkat XII</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-3">
                        <button type="submit" class="btn btn-primary rounded-pill w-100 fw-semibold">
                            <i class="bi bi-funnel-fill me-1"></i> Terapkan
                        </button>
                    </div>
                    <div class="col-12 col-md-2 text-md-end text-muted small">
                        <strong>Hari:</strong> <?= htmlspecialchars($hari) ?>
                    </div>
                </form>
            </div>

            <!-- Grid Matriks Rombel -->
            <?php if (empty($live['rombels'])): ?>
                <div class="card border-0 shadow-sm rounded-4 text-center p-5 bg-white">
                    <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                    <h5 class="fw-bold mt-2 text-dark">Data Tidak Ditemukan</h5>
                    <p class="text-muted small mb-0">Tidak ada data rombel aktif pada filter tanggal ini.</p>
                </div>
            <?php else: ?>
                <div class="row g-3">
                    <?php foreach ($live['rombels'] as $r): ?>
                        <div class="col-12 col-md-6 col-xl-4">
                            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white overflow-hidden">
                                <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                                    <div>
                                        <h5 class="fw-bold mb-0 text-primary">
                                            <i class="bi bi-door-open-fill me-1"></i> <?= htmlspecialchars($r->rombel_nama) ?>
                                        </h5>
                                        <small class="text-muted d-block" style="font-size: 0.78rem;">
                                            Wali: <?= htmlspecialchars($r->nama_walikelas ?? '-') ?>
                                        </small>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-light text-dark border px-2 py-1 small">
                                            <?= $r->count_masuk ?> / <?= $r->total_jam ?> Masuk
                                        </span>
                                    </div>
                                </div>
                                <div class="card-body p-3">
                                    <!-- Petugas KM & Sekretaris -->
                                    <div class="d-flex align-items-center justify-content-between bg-light rounded-3 p-2 mb-2 small">
                                        <div class="text-truncate" style="max-width: 48%;">
                                            <span class="text-muted">KM:</span> 
                                            <strong><?= htmlspecialchars($r->nama_km ?? 'Belum diset') ?></strong>
                                        </div>
                                        <div class="text-truncate text-end" style="max-width: 48%;">
                                            <span class="text-muted">Sekretaris:</span> 
                                            <strong><?= htmlspecialchars($r->nama_sekretaris ?? 'Belum diset') ?></strong>
                                        </div>
                                    </div>

                                    <!-- List Jam Pelajaran Rombel -->
                                    <?php if (empty($r->jadwal_list)): ?>
                                        <div class="text-center py-3 text-muted small">
                                            <em>Tidak ada jadwal hari ini</em>
                                        </div>
                                    <?php else: ?>
                                        <div class="list-group list-group-flush border-top border-bottom small">
                                            <?php foreach ($r->jadwal_list as $idx => $j): 
                                                $jam_m = !empty($j->jam_efektif_mulai) ? date('H:i', strtotime($j->jam_efektif_mulai)) : '-';
                                                $jam_s = !empty($j->jam_efektif_selesai) ? date('H:i', strtotime($j->jam_efektif_selesai)) : '-';
                                                $st = $j->kbm_status ?? 'belum';
                                            ?>
                                                <div class="list-group-item px-2 py-2 d-flex justify-content-between align-items-center gap-2">
                                                    <div class="flex-grow-1 text-truncate">
                                                        <div class="d-flex align-items-center gap-1">
                                                            <span class="badge bg-light text-secondary border px-1" style="font-size: 0.7rem;"><?= $jam_m ?></span>
                                                            <strong class="text-dark text-truncate" title="<?= htmlspecialchars($j->nama_mapel) ?>"><?= htmlspecialchars($j->nama_mapel) ?></strong>
                                                        </div>
                                                        <div class="text-muted text-truncate" style="font-size: 0.75rem;">
                                                            <?= htmlspecialchars($j->guru_namalengkap ?? 'Guru Belum Diset') ?>
                                                            <?php if (!empty($j->is_auto_absen)): ?>
                                                                <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle rounded-pill px-1.5 py-0.5 ms-1" style="font-size: 0.65rem;" title="<?= htmlspecialchars($j->kbm_keterangan ?? 'Hadir terverifikasi via input absensi kelas oleh guru') ?>">
                                                                    <i class="bi bi-person-check-fill"></i> Absen Guru
                                                                </span>
                                                            <?php elseif (!empty($j->nama_reporter)): ?>
                                                                <span class="text-muted extra-small ms-1" style="font-size: 0.68rem;" title="Dilaporkan oleh <?= htmlspecialchars($j->nama_reporter) ?>">
                                                                    &bull; <?= htmlspecialchars($j->nama_reporter) ?>
                                                                </span>
                                                            <?php endif; ?>
                                                            <?php if (!empty($j->kbm_keterangan) && empty($j->is_auto_absen)): ?>
                                                                <span class="text-info" title="<?= htmlspecialchars($j->kbm_keterangan) ?>"><i class="bi bi-chat-quote-fill ms-1"></i></span>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                    <div class="flex-shrink-0">
                                                        <?php if ($st == 'masuk'): ?>
                                                            <span class="badge bg-success text-white rounded-pill px-2 py-1" style="font-size: 0.72rem;" title="<?= !empty($j->is_auto_absen) ? 'Terverifikasi hadir via input absensi guru' : 'Guru hadir di kelas' ?>">
                                                                <i class="bi bi-check-circle-fill"></i> Masuk
                                                            </span>
                                                        <?php elseif ($st == 'ada_tugas'): ?>
                                                            <span class="badge bg-warning text-dark rounded-pill px-2 py-1" style="font-size: 0.72rem;">
                                                                <i class="bi bi-journal-check"></i> Ada Tugas
                                                            </span>
                                                        <?php elseif ($st == 'tanpa_tugas'): ?>
                                                            <span class="badge bg-danger text-white rounded-pill px-2 py-1" style="font-size: 0.72rem;">
                                                                <i class="bi bi-x-circle-fill"></i> Tanpa Tugas
                                                            </span>
                                                        <?php else: ?>
                                                            <span class="badge bg-secondary-subtle text-secondary rounded-pill px-2 py-1" style="font-size: 0.72rem;">
                                                                <i class="bi bi-hourglass-split"></i> Belum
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
            <?php endif; ?>
        </div>

        <!-- ================= TAB 2: REKAP BULANAN ================= -->
        <div class="tab-pane fade" id="tab-rekap" role="tabpanel">
            <!-- Filter Bar Rekap -->
            <div class="card border-0 shadow-sm rounded-4 p-3 mb-4 bg-white">
                <form method="GET" action="<?= site_url('kbm/monitoring') ?>" class="row g-2 align-items-center">
                    <input type="hidden" name="tanggal" value="<?= htmlspecialchars($tanggal) ?>">
                    <div class="col-6 col-md-3">
                        <select name="bulan" class="form-select bg-light" onchange="this.form.submit()">
                            <?php 
                                $nama_bulan = [
                                    '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
                                    '04' => 'April',   '05' => 'Mei',      '06' => 'Juni',
                                    '07' => 'Juli',    '08' => 'Agustus',  '09' => 'September',
                                    '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
                                ];
                                foreach ($nama_bulan as $k => $v):
                            ?>
                                <option value="<?= $k ?>" <?= (int)$bulan == (int)$k ? 'selected' : '' ?>><?= $v ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-6 col-md-3">
                        <select name="tahun" class="form-select bg-light" onchange="this.form.submit()">
                            <?php for ($y = date('Y') - 1; $y <= date('Y') + 1; $y++): ?>
                                <option value="<?= $y ?>" <?= $tahun == $y ? 'selected' : '' ?>><?= $y ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-3">
                        <button type="submit" class="btn btn-primary rounded-pill w-100 fw-semibold">
                            <i class="bi bi-search me-1"></i> Tampilkan Rekap
                        </button>
                    </div>
                    <div class="col-12 col-md-3 text-md-end">
                        <a href="<?= site_url('kbm/export_excel?bulan=' . $bulan . '&tahun=' . $tahun) ?>" class="btn btn-outline-success rounded-pill px-3 fw-semibold">
                            <i class="bi bi-file-earmark-excel-fill me-1"></i> Unduh Excel
                        </a>
                    </div>
                </form>
            </div>

            <!-- Tabel Rekap Performa Guru -->
            <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="tableRekapGuru">
                        <thead class="table-light">
                            <tr class="text-uppercase small fw-bold text-secondary">
                                <th class="text-center" style="width: 50px;">No</th>
                                <th>Guru & NIP</th>
                                <th>Mata Pelajaran</th>
                                <th class="text-center">Total Laporan</th>
                                <th class="text-center">Masuk Mengajar</th>
                                <th class="text-center">Ada Tugas</th>
                                <th class="text-center">Tanpa Tugas</th>
                                <th class="text-center" style="width: 150px;">% Hadir</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($rekap_guru)): ?>
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">Belum ada data laporan KBM pada bulan ini.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($rekap_guru as $idx => $rg): 
                                    $badge_class = $rg->persen_masuk >= 90 ? 'bg-success' : ($rg->persen_masuk >= 75 ? 'bg-warning text-dark' : 'bg-danger text-white');
                                ?>
                                    <tr>
                                        <td class="text-center text-muted fw-bold"><?= $idx + 1 ?></td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="rounded-circle overflow-hidden bg-light border d-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px;">
                                                    <?php if (!empty($rg->guru_foto) && file_exists(FCPATH . 'uploads/guru/' . $rg->guru_foto)): ?>
                                                        <img src="<?= base_url('uploads/guru/' . $rg->guru_foto) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                                    <?php else: ?>
                                                        <i class="bi bi-person text-secondary"></i>
                                                    <?php endif; ?>
                                                </div>
                                                <div>
                                                    <strong class="text-dark d-block"><?= htmlspecialchars($rg->guru_namalengkap) ?></strong>
                                                    <small class="text-muted">NIP: <?= htmlspecialchars($rg->guru_nip ?? '-') ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($rg->guru_mapel ?? '-') ?></span></td>
                                        <td class="text-center fw-bold"><?= $rg->total_laporan ?> jam</td>
                                        <td class="text-center text-success fw-bold"><?= $rg->jml_masuk ?></td>
                                        <td class="text-center text-warning fw-bold"><?= $rg->jml_ada_tugas ?></td>
                                        <td class="text-center text-danger fw-bold"><?= $rg->jml_tanpa_tugas ?></td>
                                        <td class="text-center">
                                            <div class="d-flex align-items-center gap-2 justify-content-center">
                                                <div class="progress flex-grow-1" style="height: 6px; min-width: 60px;">
                                                    <div class="progress-bar <?= $badge_class ?>" role="progressbar" style="width: <?= $rg->persen_masuk ?>%"></div>
                                                </div>
                                                <span class="badge <?= $badge_class ?> rounded-pill fw-bold" style="font-size: 0.75rem;"><?= $rg->persen_masuk ?>%</span>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ================= TAB 3: KELOLA PENGURUS KELAS ================= -->
        <div class="tab-pane fade" id="tab-pengurus" role="tabpanel">
            <div class="card border-0 shadow-sm rounded-4 bg-white p-4">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
                    <div>
                        <h5 class="fw-bold text-dark mb-1">Daftar Ketua Murid (KM) & Sekretaris Kelas</h5>
                        <p class="text-muted small mb-0">Hanya siswa yang didaftarkan di sini yang dapat mengakses menu Pelaporan KBM Guru.</p>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr class="text-uppercase small fw-bold text-secondary">
                                <th class="text-center" style="width: 50px;">No</th>
                                <th>Rombel / Kelas</th>
                                <th>Wali Kelas</th>
                                <th>Ketua Murid (KM)</th>
                                <th>Sekretaris Kelas</th>
                                <th class="text-center" style="width: 120px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rombels_setting as $idx => $rs): ?>
                                <tr>
                                    <td class="text-center text-muted fw-bold"><?= $idx + 1 ?></td>
                                    <td>
                                        <strong class="text-primary fs-6"><?= htmlspecialchars($rs->rombel_nama) ?></strong>
                                    </td>
                                    <td><?= htmlspecialchars($rs->nama_walikelas ?? '-') ?></td>
                                    <td>
                                        <?php if (!empty($rs->nama_km)): ?>
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-1 rounded-pill">
                                                <i class="bi bi-person-badge me-1"></i> <?= htmlspecialchars($rs->nama_km) ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted small"><em>Belum diset</em></span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($rs->nama_sekretaris)): ?>
                                            <span class="badge bg-info-subtle text-info border border-info-subtle px-3 py-1 rounded-pill">
                                                <i class="bi bi-person-badge me-1"></i> <?= htmlspecialchars($rs->nama_sekretaris) ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted small"><em>Belum diset</em></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <button type="button" 
                                                class="btn btn-sm btn-outline-primary rounded-pill px-3"
                                                onclick="openEditPengurusModal(<?= $rs->rombel_id ?>, '<?= htmlspecialchars(addslashes($rs->rombel_nama)) ?>', '<?= $rs->km_nim ?>', '<?= $rs->sekretaris_nim ?>')">
                                            <i class="bi bi-pencil-square me-1"></i> Set Pengurus
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Pengurus Kelas (KM & Sekretaris) -->
<div class="modal fade" id="modalEditPengurus" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-dark" id="modalPengurusTitle">Set Pengurus Kelas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="formPengurusKelas">
                    <input type="hidden" name="rombel_id" id="modal_rombel_id">
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Ketua Murid (KM)</label>
                        <select name="km_nim" id="modal_km_nim" class="form-select bg-light rounded-3">
                            <option value="">-- Pilih Ketua Murid (KM) --</option>
                        </select>
                        <small class="text-muted" style="font-size: 0.75rem;">Siswa yang dipilih akan memiliki akses pelaporan KBM di kelas ini.</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted">Sekretaris Kelas</label>
                        <select name="sekretaris_nim" id="modal_sekretaris_nim" class="form-select bg-light rounded-3">
                            <option value="">-- Pilih Sekretaris Kelas --</option>
                        </select>
                        <small class="text-muted" style="font-size: 0.75rem;">Siswa cadangan jika KM berhalangan hadir.</small>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold" id="btnSimpanPengurus">
                            <i class="bi bi-save me-1"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const CSRF_TOKEN = '<?= $this->security->get_csrf_hash() ?>';
    const CSRF_NAME = '<?= $this->security->get_csrf_token_name() ?>';

    function openEditPengurusModal(rombelId, rombelNama, currentKm, currentSek) {
        document.getElementById('modal_rombel_id').value = rombelId;
        document.getElementById('modalPengurusTitle').innerHTML = '<i class="bi bi-door-open text-primary me-2"></i> Pengurus Kelas ' + rombelNama;

        const selKm = document.getElementById('modal_km_nim');
        const selSek = document.getElementById('modal_sekretaris_nim');

        selKm.innerHTML = '<option value="">Memuat data siswa...</option>';
        selSek.innerHTML = '<option value="">Memuat data siswa...</option>';

        // Fetch siswa rombel
        fetch('<?= site_url('kbm/ajax_get_siswa_rombel/') ?>' + rombelId)
            .then(res => res.json())
            .then(data => {
                let options = '<option value="">-- Pilih Siswa --</option>';
                data.forEach(s => {
                    options += `<option value="${s.nim}">${s.nama} (${s.nim})</option>`;
                });

                selKm.innerHTML = options;
                selSek.innerHTML = options;

                if (currentKm) selKm.value = currentKm;
                if (currentSek) selSek.value = currentSek;
            })
            .catch(err => {
                console.error(err);
                selKm.innerHTML = '<option value="">Gagal memuat siswa</option>';
                selSek.innerHTML = '<option value="">Gagal memuat siswa</option>';
            });

        const modal = new bootstrap.Modal(document.getElementById('modalEditPengurus'));
        modal.show();
    }

    document.getElementById('formPengurusKelas').addEventListener('submit', function (e) {
        e.preventDefault();
        const btn = document.getElementById('btnSimpanPengurus');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...';

        const formData = new FormData(this);
        formData.append(CSRF_NAME, CSRF_TOKEN);

        fetch('<?= site_url('kbm/ajax_set_pengurus') ?>', {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(data => {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-save me-1"></i> Simpan';
            if (data.status === 'success') {
                alert('Pengurus kelas berhasil disimpan!');
                window.location.reload();
            } else {
                alert(data.message || 'Gagal menyimpan');
            }
        })
        .catch(err => {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-save me-1"></i> Simpan';
            alert('Terjadi kesalahan jaringan.');
        });
    });
</script>
