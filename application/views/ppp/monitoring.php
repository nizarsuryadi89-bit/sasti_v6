<div class="container-fluid py-4" style="background: #f8fafc; min-height: 100vh;">
    <!-- Top Action Bar -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div class="d-flex align-items-center gap-2">
            <a href="<?= base_url('absensi_ppp') ?>" class="btn btn-white bg-white border shadow-sm rounded-pill fw-bold text-dark px-3 py-2">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
            </a>
            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill px-3 py-2">
                <i class="bi bi-calendar-event me-1"></i> <?= htmlspecialchars($hari_ini) ?>, <?= date('d M Y', strtotime($tanggal_ini ?? date('Y-m-d'))) ?>
            </span>
        </div>
        
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <button type="button" class="btn btn-success rounded-pill shadow-sm fw-bold px-3 py-2" onclick="openRekapModal()">
                <i class="bi bi-table me-1"></i> Rekap MBG Seluruh Kelas
            </button>
            <button type="button" class="btn btn-outline-success bg-white rounded-pill shadow-sm fw-bold px-3 py-2" onclick="copyWaRekap()">
                <i class="bi bi-whatsapp me-1"></i> Salin Rekap (WA)
            </button>
            <form method="GET" action="" class="d-flex gap-2 align-items-center m-0">
                <input type="date" name="tanggal" class="form-control rounded-pill shadow-sm" style="width: auto;" value="<?= htmlspecialchars($tanggal_ini ?? date('Y-m-d')) ?>" onchange="this.form.submit()">
            </form>
        </div>
    </div>

    <!-- Page Title -->
    <div class="mb-4">
        <h2 class="fw-bold mb-1 text-dark">
            <i class="bi bi-egg-fried text-warning me-2"></i> Monitoring Kehadiran PPP & Rekap MBG
        </h2>
        <p class="text-muted mb-0">
            Deteksi kehadiran siswa di Pembiasaan Positif Pagi (PPP) dan verifikasi siswa terlambat di piket untuk penentuan kuota <strong>Makan Bergizi Gratis (MBG)</strong>.
        </p>
    </div>

    <!-- Summary KPI Cards -->
    <div class="row g-3 mb-4">
        <!-- 1. Total Porsi MBG -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 position-relative overflow-hidden" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%);">
                <div class="card-body p-4 text-white">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <span class="text-white text-opacity-75 small fw-semibold text-uppercase tracking-wider">Total Porsi MBG Sekolah</span>
                            <h2 class="display-5 fw-bold mb-1 mt-1 text-white"><?= number_format($grand_total_mbg ?? 0) ?></h2>
                            <div class="small text-white text-opacity-90">
                                <span class="badge bg-white text-success rounded-pill fw-bold px-2 py-1 me-1">
                                    <i class="bi bi-check-circle-fill"></i> <?= $persen_mbg ?? 0 ?>%
                                </span>
                                dari <?= number_format($grand_total_siswa ?? 0) ?> total siswa
                            </div>
                        </div>
                        <div class="bg-white bg-opacity-20 p-3 rounded-circle text-white">
                            <i class="bi bi-egg-fried" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Hadir PPP di Kelas -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <span class="text-muted small fw-semibold text-uppercase">Hadir di PPP (Kelas)</span>
                            <h2 class="display-5 fw-bold mb-1 mt-1 text-primary"><?= number_format($grand_hadir_ppp ?? 0) ?></h2>
                            <div class="small text-muted">
                                Siswa diabsen hadir di kelas
                            </div>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded-circle text-primary">
                            <i class="bi bi-people-fill" style="font-size: 1.8rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Tertahan di Piket / Kesiangan (Berhak MBG) -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white border-start border-warning border-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <span class="text-muted small fw-semibold text-uppercase">Tertahan Piket / Kesiangan</span>
                            <h2 class="display-5 fw-bold mb-1 mt-1 text-warning"><?= number_format($grand_tertahan_piket ?? 0) ?></h2>
                            <div class="small text-dark fw-semibold">
                                <span class="badge bg-warning text-dark rounded-pill px-2 py-0">+<?= number_format($grand_tertahan_piket ?? 0) ?></span>
                                Hadir sekolah (Berhak MBG)
                            </div>
                        </div>
                        <div class="bg-warning bg-opacity-15 p-3 rounded-circle text-warning">
                            <i class="bi bi-clock-history" style="font-size: 1.8rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. Tidak Hadir / Absen -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <span class="text-muted small fw-semibold text-uppercase">Tidak Hadir / Absen</span>
                            <h2 class="display-5 fw-bold mb-1 mt-1 text-danger"><?= number_format($grand_tidak_hadir ?? 0) ?></h2>
                            <div class="small text-muted">
                                Sakit, izin, atau tanpa keterangan
                            </div>
                        </div>
                        <div class="bg-danger bg-opacity-10 p-3 rounded-circle text-danger">
                            <i class="bi bi-person-x-fill" style="font-size: 1.8rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Informational MBG Banner & Progress Input -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
        <div class="card-body p-4">
            <div class="row align-items-center g-3">
                <div class="col-lg-7">
                    <div class="d-flex align-items-start gap-3">
                        <div class="bg-success bg-opacity-10 p-3 rounded-4 text-success flex-shrink-0">
                            <i class="bi bi-info-circle-fill fs-3"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-1">Ketentuan Deteksi MBG (Makan Bergizi Gratis):</h6>
                            <p class="text-muted small mb-0">
                                Siswa yang berhak menerima MBG adalah <strong>Siswa Hadir di PPP</strong> ditambah <strong>Siswa Tertahan di Piket / Kesiangan</strong>. Meskipun siswa terlambat dan tidak sempat diabsen di kelas PPP, mereka tercatat berada di lingkungan sekolah sehingga tetap mendapatkan jatah MBG.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="bg-light p-3 rounded-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-bold small text-dark"><i class="bi bi-journal-check me-1 text-primary"></i> Progres Input Guru PPP:</span>
                            <span class="badge bg-primary rounded-pill"><?= $grand_sudah_input ?? 0 ?> / <?= count($monitoring_hari_ini ?? []) ?> Kelas</span>
                        </div>
                        <div class="progress" style="height: 10px; border-radius: 6px;">
                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary" role="progressbar" style="width: <?= $persen_input ?? 0 ?>%;" aria-valuenow="<?= $persen_input ?? 0 ?>" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-2 small text-muted">
                            <span><?= $persen_input ?? 0 ?>% Selesai Diinput</span>
                            <span><?= $grand_belum_input ?? 0 ?> Kelas Belum</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if(empty($monitoring_hari_ini)): ?>
        <div class="alert alert-light border-0 shadow-sm rounded-4 text-center py-5">
            <i class="bi bi-calendar-x text-muted" style="font-size: 3rem;"></i>
            <h5 class="fw-bold mt-3 text-dark">Tidak Ada Jadwal PPP</h5>
            <p class="text-muted mb-0">Tidak ada jadwal kegiatan Pembiasaan Positif Pagi untuk hari <?= htmlspecialchars($hari_ini) ?>.</p>
        </div>
    <?php else: 
        $kelas_x = [];
        $kelas_xi = [];
        $kelas_xii = [];
        $kelas_lain = [];

        foreach ($monitoring_hari_ini as $m) {
            if (strpos($m->rombel_nama, 'XII') === 0) {
                $kelas_xii[] = $m;
            } elseif (strpos($m->rombel_nama, 'XI') === 0) {
                $kelas_xi[] = $m;
            } elseif (strpos($m->rombel_nama, 'X') === 0) {
                $kelas_x[] = $m;
            } else {
                $kelas_lain[] = $m;
            }
        }
    ?>
        
        <div class="row g-4">
            <?php 
            // Fungsi helper untuk merender tabel kartu per tingkat
            function render_tabel_tingkat_mbg($judul, $data, $bg_header = 'bg-primary') {
                if (empty($data)) return;
                
                $total_mbg_tingkat = 0;
                $total_siswa_tingkat = 0;
                $total_hadir_ppp = 0;
                $total_piket = 0;
                foreach ($data as $d) {
                    $total_mbg_tingkat += $d->total_mbg;
                    $total_siswa_tingkat += $d->total_siswa;
                    $total_hadir_ppp += $d->hadir_ppp;
                    $total_piket += $d->tertahan_piket;
                }
            ?>
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm h-100" style="border-radius: 20px; overflow: hidden;">
                        <div class="card-header <?= $bg_header ?> text-white py-3 px-4 border-0 d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-0 fw-bold"><?= $judul ?></h5>
                                <small class="text-white text-opacity-75" style="font-size: 0.75rem;"><?= count($data) ?> Rombel Terjadwal</small>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-white text-dark rounded-pill px-3 py-1 fw-bold" style="font-size: 0.85rem;">
                                    <i class="bi bi-egg-fried text-success me-1"></i> <?= number_format($total_mbg_tingkat) ?> MBG
                                </span>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0 align-middle" style="font-size: 0.85rem;">
                                    <thead class="bg-light text-muted">
                                        <tr>
                                            <th class="ps-3 py-2 border-0">Kelas & Guru</th>
                                            <th class="py-2 border-0 text-center">Status</th>
                                            <th class="pe-3 py-2 border-0 text-end">Penerima MBG</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($data as $m): ?>
                                        <tr>
                                            <td class="ps-3 py-3">
                                                <div class="d-flex align-items-center gap-2">
                                                    <div>
                                                        <div class="fw-bold text-dark fs-6"><?= htmlspecialchars($m->rombel_nama) ?></div>
                                                        <div class="text-muted small text-truncate" style="max-width: 140px;" title="<?= htmlspecialchars($m->nama_guru ?: 'Belum Ditugaskan') ?>">
                                                            <i class="bi bi-person me-1"></i><?= htmlspecialchars($m->nama_guru ?: 'Belum Ditugaskan') ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="py-3 text-center">
                                                <?php if($m->sudah_input > 0): ?>
                                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1 border border-success" title="Guru sudah input absensi & jurnal">
                                                        <i class="bi bi-check-circle-fill"></i> Selesai
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-1 border border-danger" title="Guru belum menginput">
                                                        <i class="bi bi-clock"></i> Belum
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="pe-3 py-3 text-end">
                                                <div class="d-flex flex-column align-items-end gap-1">
                                                    <div class="d-flex align-items-center gap-1">
                                                        <span class="badge bg-success rounded-pill px-2 py-1 fw-bold" style="font-size: 0.85rem;" title="Total Penerima MBG = Hadir PPP (<?= $m->hadir_ppp ?>) + Tertahan Piket (<?= $m->tertahan_piket ?>)">
                                                            <?= $m->total_mbg ?> MBG
                                                        </span>
                                                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-circle p-1" style="width: 26px; height: 26px; line-height: 1;" onclick="openDetailModal('<?= $m->jadwal_id ?>')" title="Lihat Daftar Siswa">
                                                            <i class="bi bi-eye"></i>
                                                        </button>
                                                    </div>
                                                    <div class="text-muted small" style="font-size: 0.7rem;">
                                                        <span class="text-primary" title="Hadir di PPP Kelas">H: <?= $m->hadir_ppp ?></span>
                                                        <?php if ($m->tertahan_piket > 0): ?>
                                                            &bull; <span class="badge bg-warning bg-opacity-25 text-dark border border-warning px-1 py-0" title="Tertahan di Piket / Kesiangan">+<?= $m->tertahan_piket ?> Piket</span>
                                                        <?php endif; ?>
                                                        &bull; <span class="text-danger" title="Tidak Hadir / Absen">Abs: <?= $m->tidak_hadir ?></span>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                    <tfoot class="bg-light fw-bold border-top">
                                        <tr>
                                            <td class="ps-3 py-2 text-dark">Total <?= $judul ?></td>
                                            <td class="py-2 text-center text-muted small"><?= count($data) ?> Kelas</td>
                                            <td class="pe-3 py-2 text-end text-success">
                                                <strong><?= number_format($total_mbg_tingkat) ?> MBG</strong>
                                                <div class="small text-muted fw-normal" style="font-size: 0.7rem;">
                                                    H: <?= $total_hadir_ppp ?><?= $total_piket > 0 ? " &bull; +$total_piket Piket" : "" ?> / <?= $total_siswa_tingkat ?> Siswa
                                                </div>
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            <?php 
            } 
            ?>

            <!-- Render Kelas X (Warna Biru / Indigo) -->
            <?php render_tabel_tingkat_mbg('Tingkat X', $kelas_x, 'bg-primary'); ?>
            
            <!-- Render Kelas XI (Warna Kuning/Orange Modern) -->
            <?php render_tabel_tingkat_mbg('Tingkat XI', $kelas_xi, 'bg-warning text-dark'); ?>
            
            <!-- Render Kelas XII (Warna Merah/Rose) -->
            <?php render_tabel_tingkat_mbg('Tingkat XII', $kelas_xii, 'bg-danger'); ?>

            <!-- Render Kelas Lain jika ada (Warna Secondary) -->
            <?php render_tabel_tingkat_mbg('Lainnya', $kelas_lain, 'bg-secondary'); ?>
        </div>
        
    <?php endif; ?>
</div>

<!-- ================= MODAL DETAIL SISWA PER KELAS ================= -->
<div class="modal fade" id="modalDetailSiswa" tabindex="-1" aria-labelledby="modalDetailSiswaLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom py-3 px-4 bg-light">
                <div>
                    <h5 class="modal-title fw-bold text-dark" id="modalDetailSiswaLabel">
                        <i class="bi bi-people-fill text-primary me-2"></i> Detail Kehadiran & Penerima MBG
                    </h5>
                    <div class="small text-muted" id="modalDetailSubHeader">-</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body p-4">
                <!-- Summary Badges in Modal -->
                <div class="row g-2 mb-3 text-center" id="modalStatCards">
                    <div class="col">
                        <div class="p-2 rounded-3 bg-light border">
                            <div class="small text-muted">Total Siswa</div>
                            <div class="fw-bold fs-5 text-dark" id="modalTotalSiswa">0</div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="p-2 rounded-3 bg-success bg-opacity-10 border border-success border-opacity-25">
                            <div class="small text-success fw-bold">Penerima MBG</div>
                            <div class="fw-bold fs-5 text-success" id="modalTotalMbg">0</div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="p-2 rounded-3 bg-primary bg-opacity-10 border border-primary border-opacity-25">
                            <div class="small text-primary">Hadir PPP</div>
                            <div class="fw-bold fs-5 text-primary" id="modalHadirPpp">0</div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="p-2 rounded-3 bg-warning bg-opacity-10 border border-warning border-opacity-25">
                            <div class="small text-warning fw-bold">Tertahan Piket</div>
                            <div class="fw-bold fs-5 text-dark" id="modalTertahanPiket">0</div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="p-2 rounded-3 bg-danger bg-opacity-10 border border-danger border-opacity-25">
                            <div class="small text-danger">Tidak Hadir</div>
                            <div class="fw-bold fs-5 text-danger" id="modalTidakHadir">0</div>
                        </div>
                    </div>
                </div>

                <!-- Filter & Search Controls -->
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <div class="btn-group btn-group-sm" role="group" id="filterStatusGroup">
                        <button type="button" class="btn btn-outline-primary active" onclick="filterSiswaModal('semua', this)">Semua</button>
                        <button type="button" class="btn btn-outline-success" onclick="filterSiswaModal('mbg', this)">Penerima MBG</button>
                        <button type="button" class="btn btn-outline-warning" onclick="filterSiswaModal('piket', this)">Tertahan Piket</button>
                        <button type="button" class="btn btn-outline-danger" onclick="filterSiswaModal('absen', this)">Tidak Hadir</button>
                    </div>
                    <div style="max-width: 220px; width: 100%;">
                        <input type="text" id="searchSiswaInput" class="form-control form-control-sm rounded-pill" placeholder="Cari nama / NIS..." oninput="searchSiswaModal(this.value)">
                    </div>
                </div>

                <!-- Table of Students -->
                <div class="table-responsive" style="max-height: 400px;">
                    <table class="table table-hover align-middle mb-0" style="font-size: 0.85rem;" id="modalSiswaTable">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th class="ps-3" style="width: 40px;">No</th>
                                <th>NIS/NIM</th>
                                <th>Nama Siswa</th>
                                <th>L/P</th>
                                <th>Status PPP</th>
                                <th>Piket / Kesiangan</th>
                                <th class="text-end pe-3">Kelayakan MBG</th>
                            </tr>
                        </thead>
                        <tbody id="modalSiswaTbody">
                            <!-- Populated via JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="modal-footer border-top py-2 px-4 bg-light d-flex justify-content-between">
                <span class="small text-muted" id="modalCountFiltered">Menampilkan 0 siswa</span>
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- ================= MODAL REKAP SELURUH KELAS (PRINT READY) ================= -->
<div class="modal fade" id="modalRekapSekolah" tabindex="-1" aria-labelledby="modalRekapSekolahLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom py-3 px-4 bg-light d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="modal-title fw-bold text-dark" id="modalRekapSekolahLabel">
                        <i class="bi bi-file-earmark-spreadsheet text-success me-2"></i> Rekapitulasi Penerima Makan Bergizi Gratis (MBG)
                    </h5>
                    <div class="small text-muted">
                        SMAN 4 Tasikmalaya &bull; Tanggal: <?= htmlspecialchars($hari_ini) ?>, <?= date('d M Y', strtotime($tanggal_ini ?? date('Y-m-d'))) ?>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-outline-success rounded-pill px-3 py-1 btn-sm fw-bold" onclick="copyWaRekap()">
                        <i class="bi bi-whatsapp me-1"></i> Salin Teks (WA)
                    </button>
                    <button type="button" class="btn btn-primary rounded-pill px-3 py-1 btn-sm fw-bold" onclick="printRekapMbg()">
                        <i class="bi bi-printer me-1"></i> Cetak Rekap
                    </button>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>
            
            <div class="modal-body p-4" id="printAreaMbg">
                <!-- Print Header (Visible only on print or export) -->
                <div class="text-center mb-4 d-none d-print-block">
                    <h4 class="fw-bold mb-0 text-uppercase">PEMERINTAH DAERAH PROVINSI JAWA BARAT</h4>
                    <h3 class="fw-bold mb-0">SMA NEGERI 4 TASIKMALAYA</h3>
                    <p class="mb-2 small text-muted">Jalan Noenoeng Tisnasaputra, Kahuripan, Tawang, Kota Tasikmalaya</p>
                    <hr style="border-top: 2px solid #000;">
                    <h5 class="fw-bold text-uppercase mt-2">REKAPITULASI PENERIMA MAKAN BERGIZI GRATIS (MBG)</h5>
                    <p class="small mb-3">Hari / Tanggal: <?= htmlspecialchars($hari_ini) ?>, <?= date('d F Y', strtotime($tanggal_ini ?? date('Y-m-d'))) ?></p>
                </div>

                <!-- Grand Summary Box -->
                <div class="card bg-light border-0 rounded-4 mb-4 p-3">
                    <div class="row text-center g-3">
                        <div class="col-md-3 col-6">
                            <span class="text-muted small">Total Porsi MBG Sekolah</span>
                            <div class="fs-4 fw-bold text-success"><?= number_format($grand_total_mbg ?? 0) ?> Porsi</div>
                        </div>
                        <div class="col-md-3 col-6">
                            <span class="text-muted small">Siswa Hadir di PPP</span>
                            <div class="fs-4 fw-bold text-primary"><?= number_format($grand_hadir_ppp ?? 0) ?> Siswa</div>
                        </div>
                        <div class="col-md-3 col-6">
                            <span class="text-muted small">Tertahan Piket (Dapat MBG)</span>
                            <div class="fs-4 fw-bold text-warning"><?= number_format($grand_tertahan_piket ?? 0) ?> Siswa</div>
                        </div>
                        <div class="col-md-3 col-6">
                            <span class="text-muted small">Tidak Hadir / Absen</span>
                            <div class="fs-4 fw-bold text-danger"><?= number_format($grand_tidak_hadir ?? 0) ?> Siswa</div>
                        </div>
                    </div>
                </div>

                <!-- Complete Table -->
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle" style="font-size: 0.85rem;">
                        <thead class="table-dark text-center">
                            <tr>
                                <th style="width: 40px;">No</th>
                                <th>Kelas / Rombel</th>
                                <th>Guru Pendamping PPP</th>
                                <th>Total Siswa</th>
                                <th>Hadir PPP</th>
                                <th>Tertahan Piket (+)</th>
                                <th class="bg-success text-white">TOTAL PORSI MBG</th>
                                <th>Tidak Hadir</th>
                                <th>Status Input Guru</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach($monitoring_hari_ini as $m): ?>
                            <tr>
                                <td class="text-center fw-bold"><?= $no++ ?></td>
                                <td class="fw-bold text-dark"><?= htmlspecialchars($m->rombel_nama) ?></td>
                                <td><?= htmlspecialchars($m->nama_guru ?: 'Belum Ditugaskan') ?></td>
                                <td class="text-center"><?= $m->total_siswa ?></td>
                                <td class="text-center text-primary fw-semibold"><?= $m->hadir_ppp ?></td>
                                <td class="text-center text-warning fw-semibold">
                                    <?= $m->tertahan_piket > 0 ? "+{$m->tertahan_piket}" : "0" ?>
                                </td>
                                <td class="text-center fw-bold fs-6 bg-success bg-opacity-10 text-success">
                                    <?= $m->total_mbg ?>
                                </td>
                                <td class="text-center text-danger"><?= $m->tidak_hadir ?></td>
                                <td class="text-center">
                                    <?php if($m->sudah_input > 0): ?>
                                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1 border border-success">Selesai</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-1 border border-danger">Belum</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-secondary fw-bold text-center">
                            <tr>
                                <td colspan="3" class="text-end">TOTAL KESELURUHAN:</td>
                                <td><?= number_format($grand_total_siswa ?? 0) ?></td>
                                <td class="text-primary"><?= number_format($grand_hadir_ppp ?? 0) ?></td>
                                <td class="text-warning">+<?= number_format($grand_tertahan_piket ?? 0) ?></td>
                                <td class="bg-success text-white fs-5"><?= number_format($grand_total_mbg ?? 0) ?> Porsi</td>
                                <td class="text-danger"><?= number_format($grand_tidak_hadir ?? 0) ?></td>
                                <td><?= $grand_sudah_input ?? 0 ?> / <?= count($monitoring_hari_ini) ?> Kelas</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Print Footer with Signature area -->
                <div class="row mt-5 d-none d-print-flex">
                    <div class="col-6 text-center">
                        <p class="mb-1">Petugas Piket / Kesiswaan,</p>
                        <br><br><br>
                        <p class="mb-0 fw-bold">_________________________</p>
                    </div>
                    <div class="col-6 text-center">
                        <p class="mb-1">Tasikmalaya, <?= date('d F Y', strtotime($tanggal_ini ?? date('Y-m-d'))) ?><br>Koordinator MBG / Kepala Sekolah,</p>
                        <br><br><br>
                        <p class="mb-0 fw-bold">Dra. Hj. Wiwin Widaniawatti, M.Pd<br><small class="fw-normal">NIP. 196904121995122002</small></p>
                    </div>
                </div>
            </div>

            <div class="modal-footer border-top py-2 px-4 bg-light">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
    // Data JSON Monitoring yang dipassing dari controller
    const monitoringData = <?= json_encode($monitoring_hari_ini ?? []) ?>;
    const hariIni = <?= json_encode($hari_ini ?? '') ?>;
    const tanggalIni = <?= json_encode($tanggal_ini ?? date('Y-m-d')) ?>;
    const tanggalFormatted = <?= json_encode(date('d F Y', strtotime($tanggal_ini ?? date('Y-m-d')))) ?>;
    const grandTotalMbg = <?= json_encode($grand_total_mbg ?? 0) ?>;
    const grandHadirPpp = <?= json_encode($grand_hadir_ppp ?? 0) ?>;
    const grandTertahanPiket = <?= json_encode($grand_tertahan_piket ?? 0) ?>;
    const grandTidakHadir = <?= json_encode($grand_tidak_hadir ?? 0) ?>;
    const grandTotalSiswa = <?= json_encode($grand_total_siswa ?? 0) ?>;
    const grandSudahInput = <?= json_encode($grand_sudah_input ?? 0) ?>;
    const persenMbg = <?= json_encode($persen_mbg ?? 0) ?>;
    const totalKelas = <?= json_encode(count($monitoring_hari_ini ?? [])) ?>;

    let currentClassData = null;
    let currentFilter = 'semua';
    let currentSearch = '';

    // Buka Modal Detail Siswa untuk Jadwal ID tertentu
    function openDetailModal(jadwalId) {
        const item = monitoringData.find(m => m.jadwal_id == jadwalId);
        if (!item) return;

        currentClassData = item;
        currentFilter = 'semua';
        currentSearch = '';

        // Reset search input
        const searchInput = document.getElementById('searchSiswaInput');
        if (searchInput) searchInput.value = '';

        // Reset filter button active state
        document.querySelectorAll('#filterStatusGroup .btn').forEach(btn => btn.classList.remove('active'));
        const defaultBtn = document.querySelector('#filterStatusGroup .btn:first-child');
        if (defaultBtn) defaultBtn.classList.add('active');

        // Populate header & numbers
        document.getElementById('modalDetailSiswaLabel').innerHTML = `<i class="bi bi-people-fill text-primary me-2"></i> Detail Kehadiran Kelas ${escapeHtml(item.rombel_nama)}`;
        document.getElementById('modalDetailSubHeader').innerText = `Guru: ${item.nama_guru || 'Belum Ditugaskan'} • Tanggal: ${hariIni}, ${tanggalFormatted}`;
        document.getElementById('modalTotalSiswa').innerText = item.total_siswa;
        document.getElementById('modalTotalMbg').innerText = item.total_mbg;
        document.getElementById('modalHadirPpp').innerText = item.hadir_ppp;
        document.getElementById('modalTertahanPiket').innerText = item.tertahan_piket;
        document.getElementById('modalTidakHadir').innerText = item.tidak_hadir;

        renderSiswaModalTable();

        const modalEl = document.getElementById('modalDetailSiswa');
        const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        modal.show();
    }

    // Filter status di dalam modal
    function filterSiswaModal(filterType, btnEl) {
        currentFilter = filterType;
        document.querySelectorAll('#filterStatusGroup .btn').forEach(btn => btn.classList.remove('active'));
        if (btnEl) btnEl.classList.add('active');
        renderSiswaModalTable();
    }

    // Search di dalam modal
    function searchSiswaModal(keyword) {
        currentSearch = keyword.trim().toLowerCase();
        renderSiswaModalTable();
    }

    // Render tabel siswa di dalam modal
    function renderSiswaModalTable() {
        if (!currentClassData || !currentClassData.detail_siswa) return;

        const tbody = document.getElementById('modalSiswaTbody');
        tbody.innerHTML = '';

        let filtered = currentClassData.detail_siswa.filter(s => {
            // Filter by type
            if (currentFilter === 'mbg' && !s.is_mbg) return false;
            if (currentFilter === 'piket' && s.kategori_mbg !== 'tertahan_piket') return false;
            if (currentFilter === 'absen' && s.is_mbg) return false;

            // Filter by keyword
            if (currentSearch) {
                const matchNama = s.nama && s.nama.toLowerCase().includes(currentSearch);
                const matchNim = s.nim && s.nim.toLowerCase().includes(currentSearch);
                if (!matchNama && !matchNim) return false;
            }

            return true;
        });

        document.getElementById('modalCountFiltered').innerText = `Menampilkan ${filtered.length} dari ${currentClassData.detail_siswa.length} siswa`;

        if (filtered.length === 0) {
            tbody.innerHTML = `<tr><td colspan="7" class="text-center py-4 text-muted"><i class="bi bi-inbox me-1"></i> Tidak ada siswa yang sesuai filter.</td></tr>`;
            return;
        }

        filtered.forEach((s, idx) => {
            let statusPppBadge = '';
            if (s.status_ppp === 'Hadir') {
                statusPppBadge = `<span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill px-2 py-1"><i class="bi bi-check-lg me-1"></i>Hadir</span>`;
            } else if (s.status_ppp === 'Tidak Hadir') {
                statusPppBadge = `<span class="badge bg-danger bg-opacity-10 text-danger border border-danger rounded-pill px-2 py-1"><i class="bi bi-x-lg me-1"></i>Tidak Hadir</span>`;
            } else {
                statusPppBadge = `<span class="badge bg-secondary bg-opacity-10 text-secondary border rounded-pill px-2 py-1"><i class="bi bi-dash me-1"></i>Belum Diabsen</span>`;
            }

            let piketInfo = '-';
            if (s.catatan_piket) {
                piketInfo = `<span class="badge bg-warning bg-opacity-25 text-dark border border-warning rounded-pill px-2 py-1" style="font-size: 0.72rem;"><i class="bi bi-clock-history text-warning me-1"></i>${escapeHtml(s.catatan_piket)}</span>`;
            }

            let mbgBadge = '';
            if (s.kategori_mbg === 'hadir_ppp') {
                mbgBadge = `<span class="badge bg-success rounded-pill px-3 py-1"><i class="bi bi-check-circle-fill me-1"></i>Berhak MBG</span>`;
            } else if (s.kategori_mbg === 'tertahan_piket') {
                mbgBadge = `<span class="badge bg-warning text-dark border border-warning rounded-pill px-3 py-1" title="Tertahan di piket namun hadir di sekolah"><i class="bi bi-clock-history me-1"></i>Berhak MBG (Piket)</span>`;
            } else {
                mbgBadge = `<span class="badge bg-light text-muted border rounded-pill px-3 py-1"><i class="bi bi-x-circle me-1"></i>Tidak Dapat</span>`;
            }

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td class="ps-3 text-muted fw-bold">${idx + 1}</td>
                <td class="font-monospace small text-muted">${escapeHtml(s.nim)}</td>
                <td class="fw-semibold text-dark">${escapeHtml(s.nama)}</td>
                <td class="text-center">${escapeHtml(s.jenis_kelamin ? s.jenis_kelamin.substring(0, 1).toUpperCase() : '-')}</td>
                <td>${statusPppBadge}</td>
                <td>${piketInfo}</td>
                <td class="text-end pe-3">${mbgBadge}</td>
            `;
            tbody.appendChild(tr);
        });
    }

    // Buka Modal Rekap Seluruh Kelas
    function openRekapModal() {
        const modalEl = document.getElementById('modalRekapSekolah');
        const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        modal.show();
    }

    // Fungsi Cetak Rekap MBG
    function printRekapMbg() {
        const printContent = document.getElementById('printAreaMbg').innerHTML;
        const originalContent = document.body.innerHTML;

        window.print();
    }

    // Fungsi Salin Rekap WhatsApp
    function copyWaRekap() {
        let text = "*REKAPITULASI PENERIMA MAKAN BERGIZI GRATIS (MBG)*\n";
        text += "*SMAN 4 TASIKMALAYA*\n";
        text += "Hari, Tanggal: " + hariIni + ", " + tanggalFormatted + "\n";
        text += "Waktu Rekap: " + new Date().toLocaleTimeString('id-ID', {hour: '2-digit', minute:'2-digit'}) + " WIB\n";
        text += "====================================\n\n";
        text += "🍱 *TOTAL PORSI MBG SEKOLAH:* *" + grandTotalMbg + " Porsi* (" + persenMbg + "%)\n";
        text += "• Siswa Hadir di PPP Kelas: " + grandHadirPpp + " Siswa\n";
        text += "• Tertahan di Piket/Kesiangan: " + grandTertahanPiket + " Siswa (Tetap Berhak MBG)\n";
        text += "• Tidak Hadir / Absen: " + grandTidakHadir + " Siswa\n";
        text += "• Total Seluruh Siswa: " + grandTotalSiswa + " Siswa\n";
        text += "• Progres Input Guru: " + grandSudahInput + " dari " + totalKelas + " Kelas\n\n";
        text += "📋 *RINCIAN PORSI MBG PER KELAS:*\n";
        text += "------------------------------------\n";

        let currentTingkat = '';
        monitoringData.forEach(m => {
            let tingkat = 'Lainnya';
            if (m.rombel_nama.startsWith('X -')) tingkat = 'Tingkat X';
            else if (m.rombel_nama.startsWith('XI -')) tingkat = 'Tingkat XI';
            else if (m.rombel_nama.startsWith('XII -')) tingkat = 'Tingkat XII';

            if (tingkat !== currentTingkat) {
                currentTingkat = tingkat;
                text += `\n*── ${currentTingkat} ──*\n`;
            }

            let piketStr = m.tertahan_piket > 0 ? ` (+${m.tertahan_piket} piket)` : '';
            text += `• *${m.rombel_nama}:* *${m.total_mbg} Porsi* [H: ${m.hadir_ppp}${piketStr} | Abs: ${m.tidak_hadir}]\n`;
        });

        text += "\n====================================\n";
        text += "_Catatan: Data otomatis menggabungkan absensi PPP kelas dan verifikasi pos piket keterlambatan sekolah._";

        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(text).then(() => {
                alert("✅ Data Rekapitulasi MBG berhasil disalin!\nSiap ditempelkan (paste) ke WhatsApp.");
            }).catch(err => {
                prompt("Salin teks di bawah ini secara manual:", text);
            });
        } else {
            prompt("Salin teks di bawah ini secara manual:", text);
        }
    }

    // Helper escapeHtml
    function escapeHtml(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }
</script>

<style>
@media print {
    body * {
        visibility: hidden;
    }
    #modalRekapSekolah, #modalRekapSekolah * {
        visibility: visible;
    }
    #modalRekapSekolah {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        margin: 0;
        padding: 0;
    }
    .modal-header, .modal-footer, .btn, .btn-close {
        display: none !important;
    }
    .modal-content {
        border: none !important;
        box-shadow: none !important;
    }
    .d-print-none {
        display: none !important;
    }
    .d-print-block {
        display: block !important;
    }
    .d-print-flex {
        display: flex !important;
    }
}
</style>
