<div class="container-fluid px-3 px-md-4 py-4">
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success border-0 rounded-3 shadow-sm"><?= html_escape($this->session->flashdata('success')) ?></div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger border-0 rounded-3 shadow-sm"><?= html_escape($this->session->flashdata('error')) ?></div>
    <?php endif; ?>

    <!-- Breadcrumb & Top Bar -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 text-muted small">
                    <li class="breadcrumb-item"><a href="<?= base_url('home') ?>" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('akademik') ?>" class="text-decoration-none">Akademik</a></li>
                    <li class="breadcrumb-item active fw-semibold" aria-current="page">Raport <?= strtoupper($tipe_ujian) ?></li>
                </ol>
            </nav>
            <h3 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                <span class="p-2 bg-primary bg-opacity-10 text-primary rounded-3 d-inline-flex">
                    <i class="bi bi-file-earmark-bar-graph-fill fs-5"></i>
                </span>
                Raport & Leger Nilai <?= strtoupper($tipe_ujian) ?>
                <?php if ($rombel_selected): ?>
                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill fs-6 px-3 py-1">
                        <?= htmlspecialchars($rombel_selected->rombel_nama) ?>
                    </span>
                <?php endif; ?>
            </h3>
        </div>

        <!-- Controls: Semester & Kelas Filter -->
        <div class="d-flex flex-wrap align-items-center gap-2">
            <!-- Tipe Ujian Selector (PSAS / PSAT) -->
            <div class="btn-group p-1 bg-white border rounded-pill shadow-sm" role="group">
                <a href="<?= base_url('raport?rombel_id=' . ($rombel_selected ? $rombel_selected->rombel_id : '') . '&tipe=psas&tab=' . $active_tab) ?>" 
                   class="btn btn-sm rounded-pill px-3 fw-bold <?= $tipe_ujian == 'psas' ? 'btn-primary shadow-sm' : 'btn-light text-muted' ?>">
                   <i class="bi bi-calendar-event me-1"></i> PSAS (Ganjil)
                </a>
                <a href="<?= base_url('raport?rombel_id=' . ($rombel_selected ? $rombel_selected->rombel_id : '') . '&tipe=psat&tab=' . $active_tab) ?>" 
                   class="btn btn-sm rounded-pill px-3 fw-bold <?= $tipe_ujian == 'psat' ? 'btn-success shadow-sm' : 'btn-light text-muted' ?>">
                   <i class="bi bi-award me-1"></i> PSAT (Genap)
                </a>
            </div>

            <!-- Rombel Selector / Badge Kelas -->
            <?php if (!empty($rombel_list) && (count($rombel_list) > 1 || $is_admin)): ?>
                <form action="<?= base_url('raport') ?>" method="get" class="d-inline-flex m-0">
                    <input type="hidden" name="tipe" value="<?= $tipe_ujian ?>">
                    <input type="hidden" name="tab" value="<?= $active_tab ?>">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-building"></i></span>
                        <select name="rombel_id" class="form-select form-select-sm border-start-0 fw-semibold" onchange="this.form.submit()" style="min-width: 150px; border-radius: 0 50rem 50rem 0;">
                            <?php foreach ($rombel_list as $rb): ?>
                                <option value="<?= $rb->rombel_id ?>" <?= ($rombel_selected && $rombel_selected->rombel_id == $rb->rombel_id) ? 'selected' : '' ?>>
                                    Kelas <?= htmlspecialchars($rb->rombel_nama) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </form>
            <?php elseif ($rombel_selected): ?>
                <div class="d-inline-flex align-items-center bg-white border border-primary border-opacity-25 rounded-pill px-3 py-1 text-primary fw-bold shadow-sm" style="font-size: 0.85rem;">
                    <i class="bi bi-mortarboard-fill me-2 text-warning"></i> Kelas <?= htmlspecialchars($rombel_selected->rombel_nama) ?>
                </div>
            <?php endif; ?>

            <?php if ($rombel_selected): ?>
                <!-- Export Leger Excel -->
                <a href="<?= base_url('raport/export_excel_leger/' . $rombel_selected->rombel_id . '/' . $tipe_ujian) ?>" 
                   class="btn btn-sm btn-outline-success rounded-pill px-3 shadow-sm d-inline-flex align-items-center gap-1"
                   title="Export Rekap Nilai ke Excel">
                    <i class="bi bi-file-earmark-excel-fill"></i>
                    <span class="d-none d-sm-inline">Export Leger</span>
                </a>

                <!-- Cetak Massal 1 Kelas -->
                <a href="<?= base_url('raport/cetak_massal/' . $rombel_selected->rombel_id . '/' . $tipe_ujian) ?>" 
                   target="_blank"
                   class="btn btn-sm btn-primary rounded-pill px-3 shadow-sm d-inline-flex align-items-center gap-1">
                    <i class="bi bi-printer-fill"></i>
                    <span>Cetak Semua Raport</span>
                </a>

                <form action="<?= base_url('raport/arsipkan_nilai_semester/' . $rombel_selected->rombel_id . '/' . $tipe_ujian) ?>"
                      method="post" class="m-0"
                      onsubmit="return confirm('Simpan atau perbarui arsip nilai akhir <?= strtoupper($tipe_ujian) ?> untuk kelas ini? Arsip ini menjadi referensi semester berikutnya.');">
                    <button type="submit" class="btn btn-sm btn-outline-primary rounded-pill px-3 shadow-sm d-inline-flex align-items-center gap-1">
                        <i class="bi bi-archive-fill"></i>
                        <span>Arsipkan Nilai <?= strtoupper($tipe_ujian) ?></span>
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <?php if (!empty($pesan_error)): ?>
        <div class="alert alert-warning border-0 rounded-4 p-4 shadow-sm text-center">
            <i class="bi bi-exclamation-triangle-fill text-warning fs-1 mb-2 d-block"></i>
            <h5 class="fw-bold mb-1">Akses Terbatas</h5>
            <p class="text-muted mb-0"><?= $pesan_error ?></p>
        </div>
    <?php elseif (!$rombel_selected): ?>
        <div class="alert alert-info border-0 rounded-4 p-4 shadow-sm text-center">
            <i class="bi bi-info-circle-fill fs-1 mb-2 d-block text-primary"></i>
            <h5 class="fw-bold mb-1">Pilih Kelas</h5>
            <p class="text-muted mb-0">Silakan pilih kelas perwalian di atas untuk melihat monitoring nilai dan mencetak raport.</p>
        </div>
    <?php else: ?>

        <!-- KPI Statistic Cards -->
        <?php
        $siswa_rank = $leger['siswa_rank'] ?? [];
        $total_siswa = count($siswa_rank);
        $siswa_dengan_nilai = array_values(array_filter($siswa_rank, function ($siswa) {
            return !empty($siswa['mapel_terisi']);
        }));
        $jumlah_siswa_dengan_nilai = count($siswa_dengan_nilai);
        $nilai_rerata_siswa = array_column($siswa_dengan_nilai, 'rata_rata');
        $avg_kelas = $jumlah_siswa_dengan_nilai > 0 ? round(array_sum($nilai_rerata_siswa) / $jumlah_siswa_dengan_nilai, 1) : 0;
        $max_kelas = $jumlah_siswa_dengan_nilai > 0 ? max($nilai_rerata_siswa) : 0;
        $min_kelas = $jumlah_siswa_dengan_nilai > 0 ? min($nilai_rerata_siswa) : 0;
        $nilai_kelas_lengkap = $total_mapel > 0 && $mapel_lengkap === $total_mapel;
        ?>
        <div class="row g-3 mb-4">
            <!-- Wali Kelas Info -->
            <div class="col-12 col-md-4 col-xl-3">
                <div class="card border-0 rounded-4 shadow-sm h-100 p-3 bg-white" style="border-left: 4px solid #6366f1 !important;">
                    <div class="d-flex align-items-center gap-3">
                        <div class="p-3 bg-primary bg-opacity-10 text-primary rounded-4">
                            <i class="bi bi-person-workspace fs-3"></i>
                        </div>
                        <div class="overflow-hidden">
                            <small class="text-muted text-uppercase fw-bold" style="font-size: 0.75rem;">Wali Kelas</small>
                            <h6 class="fw-bold text-dark text-truncate mb-0" title="<?= htmlspecialchars($rombel_selected->nama_walikelas ?? '-') ?>">
                                <?= htmlspecialchars($rombel_selected->nama_walikelas ?? 'Belum Ditentukan') ?>
                            </h6>
                            <small class="text-muted d-block" style="font-size: 0.8rem;">
                                NIP. <?= htmlspecialchars($rombel_selected->nip_walikelas ?? '-') ?>
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Siswa -->
            <div class="col-6 col-md-2 col-xl-2">
                <div class="card border-0 rounded-4 shadow-sm h-100 p-3 bg-white" style="border-left: 4px solid #06b6d4 !important;">
                    <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Total Siswa</small>
                    <div class="d-flex align-items-baseline gap-2 mt-1">
                        <h3 class="fw-bold text-dark mb-0"><?= $total_siswa ?></h3>
                        <span class="text-muted small">orang</span>
                    </div>
                    <small class="text-muted mt-1 d-block" style="font-size: 0.75rem;">
                        <i class="bi bi-mortarboard me-1 text-info"></i><?= htmlspecialchars($rombel_selected->rombel_nama) ?>
                    </small>
                </div>
            </div>

            <!-- Rata-rata Kelas -->
            <div class="col-6 col-md-2 col-xl-2">
                <div class="card border-0 rounded-4 shadow-sm h-100 p-3 bg-white" style="border-left: 4px solid #10b981 !important;">
                    <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;" title="Rerata mapel yang sudah memiliki nilai; nilai masih sementara jika pengisian belum lengkap.">Rerata Kelas (Mapel Terisi)</small>
                    <div class="d-flex align-items-baseline gap-2 mt-1">
                        <h3 class="fw-bold text-success mb-0"><?= $avg_kelas ?></h3>
                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill" style="font-size: 0.7rem;">
                            <?= !$nilai_kelas_lengkap ? 'Sementara' : ($avg_kelas >= 85 ? 'Sangat Baik' : ($avg_kelas >= 75 ? 'Baik' : 'Cukup')) ?>
                        </span>
                    </div>
                    <small class="text-muted mt-1 d-block" style="font-size: 0.75rem;">
                        <?= $jumlah_siswa_dengan_nilai ?> siswa memiliki nilai · Tertinggi: <strong class="text-dark"><?= $max_kelas ?></strong>
                    </small>
                </div>
            </div>

            <!-- Keterisian Nilai Mapel -->
            <div class="col-12 col-md-4 col-xl-5">
                <div class="card border-0 rounded-4 shadow-sm h-100 p-3 bg-white" style="border-left: 4px solid #f59e0b !important;">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Kelengkapan Nilai Guru Mapel</small>
                        <span class="fw-bold text-dark small"><?= $mapel_lengkap ?> / <?= $total_mapel ?> Mapel Lengkap</span>
                    </div>
                    <div class="progress rounded-pill my-1" style="height: 10px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: <?= $persen_lengkap ?>%;" aria-valuenow="<?= $persen_lengkap ?>" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-2 small text-muted" style="font-size: 0.75rem;">
                        <span><i class="bi bi-check-circle-fill text-success me-1"></i><?= $mapel_lengkap ?> Lengkap</span>
                        <span><i class="bi bi-clock-history text-warning me-1"></i><?= $mapel_sebagian ?> Sebagian</span>
                        <span><i class="bi bi-x-circle-fill text-danger me-1"></i><?= $mapel_belum ?> Belum</span>
                        <strong class="text-primary"><?= $persen_lengkap ?>% Siap</strong>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Navigation Tabs -->
        <div class="card border-0 rounded-4 shadow-sm bg-white overflow-hidden mb-4">
            <div class="card-header bg-white border-bottom border-light px-4 pt-3 pb-0">
                <ul class="nav nav-tabs border-bottom-0 gap-2" id="raportTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold px-4 py-2.5 rounded-top-3 <?= $active_tab == 'leger' ? 'active text-primary border-bottom-0' : 'text-muted border-0' ?>" 
                                id="leger-tab" data-bs-toggle="tab" data-bs-target="#tab-leger" type="button" role="tab">
                            <i class="bi bi-table me-2"></i>Leger Nilai Kelas (Matrix)
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold px-4 py-2.5 rounded-top-3 <?= $active_tab == 'siswa' ? 'active text-primary border-bottom-0' : 'text-muted border-0' ?>" 
                                id="siswa-tab" data-bs-toggle="tab" data-bs-target="#tab-siswa" type="button" role="tab">
                            <i class="bi bi-people-fill me-2"></i>Daftar Siswa & Cetak Raport
                            <span class="badge bg-primary rounded-pill ms-1"><?= $total_siswa ?></span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold px-4 py-2.5 rounded-top-3 <?= $active_tab == 'guru' ? 'active text-primary border-bottom-0' : 'text-muted border-0' ?>" 
                                id="guru-tab" data-bs-toggle="tab" data-bs-target="#tab-guru" type="button" role="tab">
                            <i class="bi bi-check2-square me-2"></i>Status Guru Mapel
                            <?php if ($mapel_belum > 0): ?>
                                <span class="badge bg-danger rounded-pill ms-1"><?= $mapel_belum ?> Belum</span>
                            <?php endif; ?>
                        </button>
                    </li>
                </ul>
            </div>

            <div class="card-body p-4">
                <div class="tab-content" id="raportTabContent">

                    <!-- ================= TAB 1: LEGER NILAI ================= -->
                    <div class="tab-pane fade <?= $active_tab == 'leger' ? 'show active' : '' ?>" id="tab-leger" role="tabpanel">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                            <div>
                                <h5 class="fw-bold text-dark mb-1">Leger Nilai Akhir <?= strtoupper($tipe_ujian) ?></h5>
                                <p class="text-muted small mb-0">
                                    Rekapitulasi Nilai Akhir (NA) berdasarkan bobot kurikulum.
                                    <?php if (!empty($leger['semester_sebelumnya_label'])): ?>
                                        Nilai kecil berwarna biru adalah referensi <?= htmlspecialchars($leger['semester_sebelumnya_label']) ?> dan tidak masuk perhitungan PSAT/PSAS.
                                    <?php endif; ?>
                                </p>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-light text-dark border px-2 py-1 small">
                                    <span class="d-inline-block rounded-circle bg-success me-1" style="width: 8px; height: 8px;"></span> &ge; 85 (A)
                                </span>
                                <span class="badge bg-light text-dark border px-2 py-1 small">
                                    <span class="d-inline-block rounded-circle bg-primary me-1" style="width: 8px; height: 8px;"></span> 75 - 84 (B)
                                </span>
                                <span class="badge bg-light text-dark border px-2 py-1 small">
                                    <span class="d-inline-block rounded-circle bg-warning me-1" style="width: 8px; height: 8px;"></span> 65 - 74 (C)
                                </span>
                                <span class="badge bg-light text-dark border px-2 py-1 small">
                                    <span class="d-inline-block rounded-circle bg-danger me-1" style="width: 8px; height: 8px;"></span> &lt; 65 (D)
                                </span>
                            </div>
                        </div>

                        <div class="table-responsive border rounded-4 shadow-sm" style="max-height: 600px;">
                            <table class="table table-hover align-middle mb-0 text-center" style="font-size: 0.85rem;">
                                <thead class="table-light sticky-top shadow-sm" style="z-index: 2;">
                                    <tr>
                                        <th class="text-center" style="width: 40px;" rowspan="2">No</th>
                                        <th class="text-center" style="width: 60px;" rowspan="2">Rank</th>
                                        <th class="text-start" style="min-width: 180px;" rowspan="2">Nama Peserta Didik</th>
                                        <th class="text-center" style="width: 40px;" rowspan="2">L/P</th>
                                        <!-- Header Mapel -->
                                        <th colspan="<?= count($leger['jadwal']) ?>" class="bg-primary bg-opacity-10 text-primary border-bottom-0">
                                            MATA PELAJARAN
                                        </th>
                                        <th class="text-center bg-light" style="width: 70px;" rowspan="2">Total</th>
                                        <th class="text-center bg-light" style="width: 85px;" rowspan="2" title="Rata-rata hanya dari mata pelajaran yang sudah memiliki nilai akhir">Rerata*</th>
                                        <th class="text-center bg-light" style="width: 90px;" rowspan="2">Aksi</th>
                                    </tr>
                                    <tr class="table-light">
                                        <?php foreach ($leger['jadwal'] as $j): ?>
                                            <th class="text-center text-nowrap px-2" title="<?= htmlspecialchars($j->nama_mapel) . ' (' . htmlspecialchars($j->nama_guru) . ')' ?>" style="max-width: 80px; font-size: 0.78rem;">
                                                <?= htmlspecialchars($j->kode_mapel ?: substr($j->nama_mapel, 0, 7)) ?>
                                            </th>
                                        <?php endforeach; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($leger['siswa'])): ?>
                                        <tr>
                                            <td colspan="<?= 7 + count($leger['jadwal']) ?>" class="text-center py-5 text-muted">
                                                <i class="bi bi-inbox fs-2 d-block text-muted opacity-50 mb-2"></i>
                                                Belum ada data siswa di kelas ini.
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php $no = 1; foreach ($leger['siswa'] as $s): ?>
                                            <tr>
                                                <td class="text-muted fw-semibold"><?= $no++ ?></td>
                                                <td>
                                                    <span class="badge rounded-pill <?= $s['ranking'] <= 3 ? 'bg-warning text-dark fw-bold' : ($s['ranking'] <= 10 ? 'bg-primary text-white' : 'bg-light text-muted border') ?>">
                                                        #<?= $s['ranking'] ?>
                                                    </span>
                                                </td>
                                                <td class="text-start">
                                                    <a href="javascript:void(0)" onclick="lihatDetailSiswa('<?= $s['nim'] ?>')" class="text-dark fw-bold text-decoration-none hover-primary">
                                                        <?= htmlspecialchars($s['nama']) ?>
                                                    </a>
                                                    <small class="text-muted d-block" style="font-size: 0.72rem;">NISN: <?= htmlspecialchars($s['nisn'] ?: '-') ?></small>
                                                </td>
                                                <td><span class="badge bg-light text-muted border"><?= strtoupper($s['jk'] ?? '-') ?></span></td>

                                                <!-- Nilai Mapel -->
                                                <?php foreach ($leger['jadwal'] as $j): 
                                                    $val = $s['nilai_per_mapel'][$j->id]['na'] ?? 0;
                                                    $nilai_sebelumnya = $s['nilai_sebelumnya_per_mapel'][$j->id] ?? null;
                                                    $badge_color = 'text-muted';
                                                    if ($val >= 85) $badge_color = 'text-success fw-bold';
                                                    elseif ($val >= 75) $badge_color = 'text-primary fw-bold';
                                                    elseif ($val >= 65) $badge_color = 'text-warning fw-bold';
                                                    elseif ($val > 0) $badge_color = 'text-danger fw-bold';
                                                ?>
                                                    <td class="<?= $badge_color ?>">
                                                        <?= $val > 0 ? $val : '-' ?>
                                                        <?php if ($nilai_sebelumnya !== null && $nilai_sebelumnya !== ''): ?>
                                                            <small class="d-block text-info fw-normal" title="Nilai semester sebelumnya; hanya referensi">
                                                                Lalu: <?= htmlspecialchars((string) $nilai_sebelumnya) ?>
                                                            </small>
                                                        <?php endif; ?>
                                                    </td>
                                                <?php endforeach; ?>

                                                <td class="fw-bold text-dark bg-light"><?= $s['total_nilai'] ?></td>
                                                <td class="fw-bold text-primary bg-light"><?= $s['rata_rata'] ?></td>
                                                <td>
                                                    <div class="dropdown">
                                                        <button class="btn btn-sm btn-light border rounded-pill px-2 py-0.5 dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                            <i class="bi bi-printer"></i>
                                                        </button>
                                                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                                            <li>
                                                                <a class="dropdown-item small" href="<?= base_url('raport/cetak_psas/' . $s['nim'] . '/' . $rombel_selected->rombel_id) ?>" target="_blank">
                                                                    <i class="bi bi-printer text-primary me-2"></i>Cetak Raport PSAS
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a class="dropdown-item small" href="<?= base_url('raport/cetak_psat/' . $s['nim'] . '/' . $rombel_selected->rombel_id) ?>" target="_blank">
                                                                    <i class="bi bi-award text-success me-2"></i>Cetak Raport PSAT
                                                                </a>
                                                            </li>
                                                            <li><hr class="dropdown-divider"></li>
                                                            <li>
                                                                <a class="dropdown-item small" href="javascript:void(0)" onclick="bukaModalCatatan('<?= $s['nim'] ?>', '<?= htmlspecialchars(addslashes($s['nama'])) ?>')">
                                                                    <i class="bi bi-pencil-square text-warning me-2"></i>Edit Catatan & Presensi
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>

                                        <!-- Summary Statistics Rows -->
                                        <tr class="table-light fw-bold">
                                            <td colspan="4" class="text-end">RATA-RATA MAPEL</td>
                                            <?php foreach ($leger['jadwal'] as $j): ?>
                                                <td class="text-primary"><?= $leger['mapel_stat'][$j->id]['avg'] ?? '-' ?></td>
                                            <?php endforeach; ?>
                                            <td colspan="3" class="bg-light"></td>
                                        </tr>
                                        <tr class="table-light fw-bold text-muted small">
                                            <td colspan="4" class="text-end">NILAI TERTINGGI</td>
                                            <?php foreach ($leger['jadwal'] as $j): ?>
                                                <td class="text-success"><?= $leger['mapel_stat'][$j->id]['max'] ?? '-' ?></td>
                                            <?php endforeach; ?>
                                            <td colspan="3" class="bg-light"></td>
                                        </tr>
                                        <tr class="table-light fw-bold text-muted small">
                                            <td colspan="4" class="text-end">NILAI TERENDAH</td>
                                            <?php foreach ($leger['jadwal'] as $j): ?>
                                                <td class="text-danger"><?= $leger['mapel_stat'][$j->id]['min'] ?? '-' ?></td>
                                            <?php endforeach; ?>
                                            <td colspan="3" class="bg-light"></td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- ================= TAB 2: DAFTAR SISWA & KELOLA RAPORT ================= -->
                    <div class="tab-pane fade <?= $active_tab == 'siswa' ? 'show active' : '' ?>" id="tab-siswa" role="tabpanel">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                            <div>
                                <h5 class="fw-bold text-dark mb-1">Daftar Siswa & Pengelolaan Raport</h5>
                                <p class="text-muted small mb-0">Kelola Catatan Wali Kelas, Presensi (Sakit/Izin/Alpa), Ekstrakurikuler, dan Cetak Raport Personal.</p>
                            </div>
                            <div class="d-flex gap-2">
                                <input type="text" id="cariSiswaInput" class="form-control form-control-sm rounded-pill px-3" placeholder="Cari nama atau NISN..." style="max-width: 240px;">
                            </div>
                        </div>

                        <div class="table-responsive border rounded-4 shadow-sm">
                            <table class="table table-hover align-middle mb-0" id="tabelSiswaRaport" style="font-size: 0.88rem;">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-center" style="width: 50px;">No</th>
                                        <th style="min-width: 220px;">Siswa</th>
                                        <th class="text-center" style="width: 80px;">Peringkat</th>
                                        <th class="text-center" style="width: 90px;">Rerata NA</th>
                                        <th class="text-center" style="width: 140px;">Presensi (S/I/A)</th>
                                        <th>Catatan Wali Kelas</th>
                                        <th class="text-center" style="width: 180px;">Cetak Raport</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; foreach ($leger['siswa'] as $s): ?>
                                        <tr>
                                            <td class="text-center text-muted"><?= $no++ ?></td>
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    <?php
                                                    $foto_url = !empty($s['foto']) && file_exists(FCPATH . 'assets/foto_siswa/' . $s['foto'])
                                                        ? base_url('assets/foto_siswa/' . $s['foto'])
                                                        : base_url('assets/foto_siswa/default.jpg');
                                                    ?>
                                                    <img src="<?= $foto_url ?>" alt="Foto" class="rounded-circle border" style="width: 36px; height: 36px; object-fit: cover;">
                                                    <div>
                                                        <a href="javascript:void(0)" onclick="lihatDetailSiswa('<?= $s['nim'] ?>')" class="text-dark fw-bold text-decoration-none hover-primary">
                                                            <?= htmlspecialchars($s['nama']) ?>
                                                        </a>
                                                        <div class="text-muted small" style="font-size: 0.75rem;">
                                                            NISN: <?= htmlspecialchars($s['nisn'] ?: '-') ?> | NIM: <?= htmlspecialchars($s['nim']) ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge rounded-pill <?= $s['ranking'] <= 3 ? 'bg-warning text-dark' : 'bg-light text-muted border' ?>">
                                                    Juara <?= $s['ranking'] ?>
                                                </span>
                                            </td>
                                            <td class="text-center fw-bold text-primary">
                                                <?= $s['rata_rata'] ?>
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-sm btn-light border rounded-pill px-2 py-0.5" 
                                                        onclick="bukaModalCatatan('<?= $s['nim'] ?>', '<?= htmlspecialchars(addslashes($s['nama'])) ?>')" 
                                                        title="Kelola Kehadiran & Ekskul">
                                                    <i class="bi bi-calendar-check text-info me-1"></i>
                                                    <span id="badge-presensi-<?= $s['nim'] ?>">Presensi</span>
                                                </button>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center justify-content-between gap-2">
                                                    <span class="text-muted small text-truncate" style="max-width: 250px;" id="preview-catatan-<?= $s['nim'] ?>">
                                                        Klik tombol pensil untuk mengisi...
                                                    </span>
                                                    <button type="button" class="btn btn-sm btn-outline-primary rounded-circle p-1" 
                                                            style="width: 28px; height: 28px;"
                                                            onclick="bukaModalCatatan('<?= $s['nim'] ?>', '<?= htmlspecialchars(addslashes($s['nama'])) ?>')"
                                                            title="Edit Catatan Wali Kelas">
                                                        <i class="bi bi-pencil" style="font-size: 0.75rem;"></i>
                                                    </button>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <a href="<?= base_url('raport/cetak_psas/' . $s['nim'] . '/' . $rombel_selected->rombel_id) ?>" 
                                                       target="_blank" 
                                                       class="btn btn-outline-primary rounded-start-pill px-2.5" 
                                                       title="Cetak Raport PSAS (Ganjil)">
                                                        <i class="bi bi-printer me-1"></i>PSAS
                                                    </a>
                                                    <a href="<?= base_url('raport/cetak_psat/' . $s['nim'] . '/' . $rombel_selected->rombel_id) ?>" 
                                                       target="_blank" 
                                                       class="btn btn-outline-success rounded-end-pill px-2.5" 
                                                       title="Cetak Raport PSAT (Genap)">
                                                        <i class="bi bi-award me-1"></i>PSAT
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- ================= TAB 3: STATUS PENGISIAN GURU MAPEL ================= -->
                    <div class="tab-pane fade <?= $active_tab == 'guru' ? 'show active' : '' ?>" id="tab-guru" role="tabpanel">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                            <div>
                                <h5 class="fw-bold text-dark mb-1">Status Keterisian Nilai Mata Pelajaran</h5>
                                <p class="text-muted small mb-0">Pantau guru pengampu yang sudah tuntas menginput nilai, sebagian terisi, atau belum menginput nilai sama sekali.</p>
                            </div>
                        </div>

                        <div class="table-responsive border rounded-4 shadow-sm">
                            <table class="table table-hover align-middle mb-0" style="font-size: 0.88rem;">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-center" style="width: 50px;">No</th>
                                        <th>Mata Pelajaran</th>
                                        <th>Guru Pengampu</th>
                                        <th class="text-center" style="width: 180px;">Progres Input Nilai</th>
                                        <th class="text-center" style="width: 140px;">Status</th>
                                        <th class="text-center" style="width: 120px;">Kontak Guru</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($status_mapel)): ?>
                                        <tr>
                                            <td colspan="6" class="text-center py-4 text-muted">Belum ada jadwal mata pelajaran untuk kelas ini.</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php $no = 1; foreach ($status_mapel as $sm): ?>
                                            <tr>
                                                <td class="text-center text-muted"><?= $no++ ?></td>
                                                <td>
                                                    <strong class="text-dark"><?= htmlspecialchars($sm->nama_mapel) ?></strong>
                                                    <small class="text-muted d-block" style="font-size: 0.75rem;">Kode: <?= htmlspecialchars($sm->kode_mapel ?: '-') ?></small>
                                                </td>
                                                <td>
                                                    <span class="text-dark fw-semibold"><?= htmlspecialchars($sm->nama_guru) ?></span>
                                                    <small class="text-muted d-block" style="font-size: 0.75rem;">NIP. <?= htmlspecialchars($sm->nip_guru) ?></small>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <div class="progress flex-grow-1 rounded-pill" style="height: 8px;">
                                                            <div class="progress-bar bg-<?= $sm->badge_class ?>" style="width: <?= $sm->percent ?>%;"></div>
                                                        </div>
                                                        <small class="fw-bold text-muted" style="font-size: 0.75rem;"><?= $sm->dinilai ?>/<?= $sm->total_siswa ?></small>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-<?= $sm->badge_class ?> bg-opacity-10 text-<?= $sm->badge_class ?> border border-<?= $sm->badge_class ?> border-opacity-25 rounded-pill px-3 py-1">
                                                        <?= htmlspecialchars($sm->status_label) ?>
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <?php if (!empty($sm->no_hp)): 
                                                        $clean_hp = preg_replace('/[^0-9]/', '', $sm->no_hp);
                                                        if (substr($clean_hp, 0, 1) === '0') $clean_hp = '62' . substr($clean_hp, 1);
                                                        $wa_msg = urlencode("Halo Bapak/Ibu " . $sm->nama_guru . ", mohon konfirmasi untuk pengisian nilai mapel " . $sm->nama_mapel . " di kelas " . $rombel_selected->rombel_nama . " untuk persiapan cetak Raport " . strtoupper($tipe_ujian) . ". Terima kasih.");
                                                    ?>
                                                        <a href="https://wa.me/<?= $clean_hp ?>?text=<?= $wa_msg ?>" target="_blank" class="btn btn-sm btn-outline-success rounded-pill px-2.5" title="Kirim Pengingat via WhatsApp">
                                                            <i class="bi bi-whatsapp me-1"></i>Hubungi
                                                        </a>
                                                    <?php else: ?>
                                                        <span class="text-muted small">-</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    <?php endif; ?>
</div>

<!-- ================= MODAL DETAIL NILAI SISWA ================= -->
<div class="modal fade" id="modalDetailSiswa" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom bg-light px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="p-2 bg-primary bg-opacity-10 text-primary rounded-circle">
                        <i class="bi bi-person-lines-fill"></i>
                    </span>
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-0" id="detailNamaSiswa">-</h5>
                        <small class="text-muted" id="detailSubInfo">Rincian Komponen Nilai Peserta Didik</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4" id="detailSiswaBody">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status"></div>
                    <p class="text-muted mt-2 small">Memuat rincian nilai...</p>
                </div>
            </div>
            <div class="modal-footer bg-light px-4 py-2 border-top">
                <button type="button" class="btn btn-secondary rounded-pill px-4 btn-sm" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- ================= MODAL KELOLA CATATAN WALI KELAS & PRESENSI ================= -->
<div class="modal fade" id="modalCatatanRaport" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <form id="formSimpanCatatan" onsubmit="simpanCatatanSiswa(event)">
                <input type="hidden" name="nim" id="catatan_nim">
                <input type="hidden" name="tipe_ujian" value="<?= $tipe_ujian ?>">
                
                <div class="modal-header border-bottom bg-light px-4 py-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="p-2 bg-warning bg-opacity-10 text-warning rounded-circle">
                            <i class="bi bi-pencil-square"></i>
                        </span>
                        <div>
                            <h5 class="modal-title fw-bold text-dark mb-0">Kelola Catatan & Presensi Raport</h5>
                            <small class="text-muted" id="catatanNamaSiswa">-</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-4">
                    <!-- Catatan Wali Kelas -->
                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark d-flex align-items-center justify-content-between">
                            <span><i class="bi bi-chat-quote-fill text-primary me-1"></i>Catatan Perkembangan Wali Kelas</span>
                            <small class="text-muted fw-normal" style="font-size: 0.75rem;">Akan tercetak di raport</small>
                        </label>
                        <textarea class="form-control rounded-3" name="catatan_walikelas" id="catatan_walikelas" rows="3" placeholder="Tuliskan catatan apresiasi, motivasi, atau evaluasi perkembangan belajar siswa..."></textarea>
                    </div>

                    <!-- Presensi Siswa -->
                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark">
                            <i class="bi bi-calendar-check-fill text-success me-1"></i>Ketidakhadiran (Presensi) Semester Ini
                        </label>
                        <div class="row g-2">
                            <div class="col-4">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light text-muted fw-semibold">Sakit</span>
                                    <input type="number" min="0" class="form-control text-center fw-bold" name="sakit" id="catatan_sakit" value="0">
                                    <span class="input-group-text bg-light text-muted">hari</span>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light text-muted fw-semibold">Izin</span>
                                    <input type="number" min="0" class="form-control text-center fw-bold" name="izin" id="catatan_izin" value="0">
                                    <span class="input-group-text bg-light text-muted">hari</span>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light text-muted fw-semibold">Alpa</span>
                                    <input type="number" min="0" class="form-control text-center fw-bold" name="alpa" id="catatan_alpa" value="0">
                                    <span class="input-group-text bg-light text-muted">hari</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Ekstrakurikuler -->
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark">
                            <i class="bi bi-trophy-fill text-warning me-1"></i>Kegiatan Ekstrakurikuler (Maksimal 3)
                        </label>
                        <!-- Ekskul 1 -->
                        <div class="row g-2 mb-2">
                            <div class="col-5">
                                <input type="text" class="form-control form-control-sm" name="ekskul_1" id="ekskul_1" placeholder="Nama Ekskul (cth: Pramuka)">
                            </div>
                            <div class="col-2">
                                <select class="form-select form-select-sm text-center fw-bold" name="ekskul_1_predikat" id="ekskul_1_predikat">
                                    <option value="A">A (Sangat Baik)</option>
                                    <option value="B" selected>B (Baik)</option>
                                    <option value="C">C (Cukup)</option>
                                </select>
                            </div>
                            <div class="col-5">
                                <input type="text" class="form-control form-control-sm" name="ekskul_1_keterangan" id="ekskul_1_keterangan" placeholder="Keterangan singkat...">
                            </div>
                        </div>

                        <!-- Ekskul 2 -->
                        <div class="row g-2 mb-2">
                            <div class="col-5">
                                <input type="text" class="form-control form-control-sm" name="ekskul_2" id="ekskul_2" placeholder="Ekskul 2 (Opsional)">
                            </div>
                            <div class="col-2">
                                <select class="form-select form-select-sm text-center fw-bold" name="ekskul_2_predikat" id="ekskul_2_predikat">
                                    <option value="">-</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                </select>
                            </div>
                            <div class="col-5">
                                <input type="text" class="form-control form-control-sm" name="ekskul_2_keterangan" id="ekskul_2_keterangan" placeholder="Keterangan...">
                            </div>
                        </div>

                        <!-- Ekskul 3 -->
                        <div class="row g-2">
                            <div class="col-5">
                                <input type="text" class="form-control form-control-sm" name="ekskul_3" id="ekskul_3" placeholder="Ekskul 3 (Opsional)">
                            </div>
                            <div class="col-2">
                                <select class="form-select form-select-sm text-center fw-bold" name="ekskul_3_predikat" id="ekskul_3_predikat">
                                    <option value="">-</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                </select>
                            </div>
                            <div class="col-5">
                                <input type="text" class="form-control form-control-sm" name="ekskul_3_keterangan" id="ekskul_3_keterangan" placeholder="Keterangan...">
                            </div>
                        </div>
                    </div>

                    <?php if ($tipe_ujian == 'psat'): ?>
                        <!-- Khusus PSAT: Keterangan Kenaikan Kelas -->
                        <div class="mt-4 p-3 bg-light rounded-3 border">
                            <label class="form-label fw-bold text-success mb-1">
                                <i class="bi bi-award-fill me-1"></i>Keputusan Kenaikan Kelas (Khusus PSAT)
                            </label>
                            <input type="text" class="form-control form-control-sm" name="kenaikan_kelas" id="catatan_kenaikan_kelas" placeholder="Contoh: Naik ke Kelas XI / Naik ke Kelas XII / Lulus">
                        </div>
                    <?php endif; ?>
                </div>

                <div class="modal-footer bg-light px-4 py-2.5 border-top">
                    <button type="button" class="btn btn-light rounded-pill px-3 btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 btn-sm shadow-sm" id="btnSimpanCatatan">
                        <i class="bi bi-save me-1"></i>Simpan Catatan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Fitur pencarian siswa di Tab 2
    const searchInput = document.getElementById('cariSiswaInput');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const query = this.value.toLowerCase();
            const rows = document.querySelectorAll('#tabelSiswaRaport tbody tr');
            rows.forEach(function(row) {
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(query) ? '' : 'none';
            });
        });
    }
});

// Modal Detail Nilai Siswa (Cek Nilai Komponen)
function lihatDetailSiswa(nim) {
    const rombelId = '<?= $rombel_selected ? $rombel_selected->rombel_id : '' ?>';
    const tipeUjian = '<?= $tipe_ujian ?>';
    
    $('#modalDetailSiswa').modal('show');
    $('#detailNamaSiswa').text('Memuat...');
    $('#detailSiswaBody').html(`
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status"></div>
            <p class="text-muted mt-2 small">Memuat rincian nilai komponen...</p>
        </div>
    `);

    $.ajax({
        url: '<?= base_url("raport/ajax_detail_nilai_siswa") ?>',
        type: 'POST',
        data: { nim: nim, rombel_id: rombelId, tipe_ujian: tipeUjian },
        dataType: 'json',
        success: function(res) {
            if (res.success && res.data) {
                const d = res.data;
                $('#detailNamaSiswa').text(d.siswa.nama);
                $('#detailSubInfo').text(`NISN: ${d.siswa.nisn || '-'} | Kelas: ${d.rombel.rombel_nama} | Peringkat: #${d.ranking} (Rata-rata NA: ${d.rata_rata_na})`);

                let tableHtml = `
                    <div class="table-responsive border rounded-3">
                        <table class="table table-sm table-hover align-middle mb-0 text-center" style="font-size: 0.82rem;">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-start">Mata Pelajaran</th>
                                    <th>R. Tugas</th>
                                    <th>R. UH</th>
                                    <th>UTS</th>
                                    <th>UAS</th>
                                    <th>R. Ujian</th>
                                    <th>Sikap</th>
                                    <th class="bg-primary text-white">NA</th>
                                    <th>Predikat</th>
                                </tr>
                            </thead>
                            <tbody>
                `;

                d.mapel_raport.forEach(function(m) {
                    const r = m.rincian;
                    tableHtml += `
                        <tr>
                            <td class="text-start">
                                <strong>${m.nama_mapel}</strong><br>
                                <small class="text-muted">${m.nama_guru || '-'}</small>
                            </td>
                            <td>${r.avg_tugas}</td>
                            <td>${r.avg_uh}</td>
                            <td>${r.uts || '-'}</td>
                            <td>${r.uas || '-'}</td>
                            <td>${r.avg_ujian}</td>
                            <td>${r.sikap || '-'}</td>
                            <td class="fw-bold bg-primary bg-opacity-10 text-primary">${m.nilai_akhir}</td>
                            <td><span class="badge bg-light text-dark border">${m.predikat}</span></td>
                        </tr>
                    `;
                });

                tableHtml += `
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-end gap-2 mt-3">
                        <a href="<?= base_url('raport/cetak_psas/') ?>${nim}/${rombelId}" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                            <i class="bi bi-printer me-1"></i> Cetak Raport PSAS
                        </a>
                        <a href="<?= base_url('raport/cetak_psat/') ?>${nim}/${rombelId}" target="_blank" class="btn btn-sm btn-outline-success rounded-pill px-3">
                            <i class="bi bi-award me-1"></i> Cetak Raport PSAT
                        </a>
                    </div>
                `;

                $('#detailSiswaBody').html(tableHtml);
            } else {
                $('#detailSiswaBody').html(`<div class="alert alert-danger">${res.message || 'Gagal memuat data.'}</div>`);
            }
        },
        error: function() {
            $('#detailSiswaBody').html(`<div class="alert alert-danger">Terjadi kesalahan pada server.</div>`);
        }
    });
}

// Modal Kelola Catatan Wali Kelas
function bukaModalCatatan(nim, nama) {
    const tipeUjian = '<?= $tipe_ujian ?>';
    $('#catatan_nim').val(nim);
    $('#catatanNamaSiswa').text(nama + ' (NIM: ' + nim + ')');
    $('#formSimpanCatatan')[0].reset();

    $.ajax({
        url: '<?= base_url("raport/ajax_get_catatan_siswa") ?>',
        type: 'GET',
        data: { nim: nim, tipe_ujian: tipeUjian },
        dataType: 'json',
        success: function(res) {
            if (res.success && res.catatan) {
                const c = res.catatan;
                $('#catatan_walikelas').val(c.catatan_walikelas || '');
                $('#catatan_sakit').val(c.sakit || 0);
                $('#catatan_izin').val(c.izin || 0);
                $('#catatan_alpa').val(c.alpa || 0);
                $('#ekskul_1').val(c.ekskul_1 || '');
                $('#ekskul_1_predikat').val(c.ekskul_1_predikat || 'B');
                $('#ekskul_1_keterangan').val(c.ekskul_1_keterangan || '');
                $('#ekskul_2').val(c.ekskul_2 || '');
                $('#ekskul_2_predikat').val(c.ekskul_2_predikat || '');
                $('#ekskul_2_keterangan').val(c.ekskul_2_keterangan || '');
                $('#ekskul_3').val(c.ekskul_3 || '');
                $('#ekskul_3_predikat').val(c.ekskul_3_predikat || '');
                $('#ekskul_3_keterangan').val(c.ekskul_3_keterangan || '');
                if ($('#catatan_kenaikan_kelas').length) {
                    $('#catatan_kenaikan_kelas').val(c.kenaikan_kelas || '');
                }
            }
            $('#modalCatatanRaport').modal('show');
        }
    });
}

// Simpan Catatan Siswa via AJAX
function simpanCatatanSiswa(e) {
    e.preventDefault();
    const btn = $('#btnSimpanCatatan');
    btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Menyimpan...');

    $.ajax({
        url: '<?= base_url("raport/ajax_simpan_catatan_siswa") ?>',
        type: 'POST',
        data: $('#formSimpanCatatan').serialize(),
        dataType: 'json',
        success: function(res) {
            btn.prop('disabled', false).html('<i class="bi bi-save me-1"></i>Simpan Catatan');
            if (res.success) {
                const nim = $('#catatan_nim').val();
                const catatanText = $('#catatan_walikelas').val();
                const s = $('#catatan_sakit').val();
                const i = $('#catatan_izin').val();
                const a = $('#catatan_alpa').val();

                if ($('#preview-catatan-' + nim).length) {
                    $('#preview-catatan-' + nim).text(catatanText ? catatanText.substring(0, 45) + '...' : '-');
                }
                if ($('#badge-presensi-' + nim).length) {
                    $('#badge-presensi-' + nim).text(`S:${s} I:${i} A:${a}`);
                }

                $('#modalCatatanRaport').modal('hide');
                alert(res.message);
            } else {
                alert(res.message || 'Gagal menyimpan.');
            }
        },
        error: function() {
            btn.prop('disabled', false).html('<i class="bi bi-save me-1"></i>Simpan Catatan');
            alert('Terjadi kesalahan jaringan.');
        }
    });
}
</script>
