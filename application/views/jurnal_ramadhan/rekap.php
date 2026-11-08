<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<div class="container-fluid py-4">
    <!-- Header Hero Section -->
    <div class="jr-hero mb-4"
        style="background: linear-gradient(135deg, #1e293b 0%, #334155 100%); border-radius: 24px; padding: 2rem; color: white;">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
            <div>
                <h3 class="fw-bold mb-1"><i class="bi bi-journal-check me-2 text-success"></i>Rekap Jurnal Ramadhan</h3>
                <p class="mb-0 opacity-75">Monitoring & Persetujuan Jurnal Siswa</p>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-white bg-white text-dark rounded-pill px-4 fw-bold shadow-sm"
                    data-bs-toggle="modal" data-bs-target="#modalSOPGuru">
                    <i class="bi bi-info-circle-fill me-1"></i> Panduan Guru
                </button>
                <?php if ($is_admin): ?>
                <a href="<?= base_url('jurnal_ramadhan/print_rekap_global')?>" target="_blank"
                    class="btn btn-warning rounded-pill px-4 fw-bold shadow-sm">
                    <i class="bi bi-printer-fill me-1"></i> Print Rekap Semua Kelas
                </a>
                <?php
endif; ?>
                <a href="<?= base_url('jurnal_ramadhan/rekap_harian')?>"
                    class="btn btn-success rounded-pill px-4 fw-bold shadow-sm">
                    <i class="bi bi-calendar3 me-1"></i> Rekap Harian
                </a>
                <?php if ($selected_rombel && $selected_rombel != 'all'): ?>
                <a href="<?= base_url('jurnal_ramadhan/sertifikat_masal/' . $selected_rombel)?>" target="_blank"
                    class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                    <i class="bi bi-patch-check-fill me-1"></i> Cetak Masal Sertifikat
                </a>
                <?php
elseif ($is_admin): ?>
                <a href="<?= base_url('jurnal_ramadhan/sertifikat_masal/all')?>" target="_blank"
                    class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                    <i class="bi bi-patch-check-fill me-1"></i> Cetak Semua Sertifikat
                </a>
                <?php
endif; ?>
                <a href="<?= base_url('jurnal_ramadhan/statistik')?>" class="btn btn-outline-light rounded-pill px-4">
                    <i class="bi bi-graph-up me-1"></i> Lihat Grafik
                </a>
            </div>
        </div>
    </div>

    <!-- Filter Class Section -->
    <?php if ($is_admin || count($rombel_list) > 1): ?>
    <div class="card p-card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <form action="<?= base_url('jurnal_ramadhan/rekap')?>" method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted text-uppercase">Pilih Rombel / Kelas</label>
                    <select name="rombel_id" class="form-select rounded-3 border-light shadow-sm"
                        onchange="this.form.submit()">
                        <?php if ($is_admin): ?>
                        <option value="all" <?= $selected_rombel == 'all' ? 'selected' : '' ?>>-- Semua Kelas --</option>
                        <?php
    else: ?>
                        <option value="">-- Pilih Kelas --</option>
                        <?php
    endif; ?>

                        <?php foreach ($rombel_list as $r): ?>
                        <option value="<?= $r['rombel_id']?>" <?= $selected_rombel == $r['rombel_id'] ? 'selected' : '' ?>
                            >
                            <?= $r['rombel_nama']?>
                        </option>
                        <?php
    endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted text-uppercase">Mulai Tanggal</label>
                    <input type="date" name="start_date" class="form-select rounded-3 border-light shadow-sm"
                        value="<?= isset($start_date) ? $start_date : ''?>" onchange="this.form.submit()">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted text-uppercase">Sampai Tanggal</label>
                    <input type="date" name="end_date" class="form-select rounded-3 border-light shadow-sm"
                        value="<?= isset($end_date) ? $end_date : ''?>" onchange="this.form.submit()">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted text-uppercase">Status Pengisian</label>
                    <select name="status_isi" class="form-select rounded-3 border-light shadow-sm"
                        onchange="this.form.submit()">
                        <option value="" <?= empty($selected_status) ? 'selected' : '' ?>>-- Semua Status --</option>
                        <option value="sudah" <?= $selected_status == 'sudah' ? 'selected' : '' ?>>Sudah Mengisi</option>
                        <option value="belum" <?= $selected_status == 'belum' ? 'selected' : '' ?>>Belum Mengisi</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-muted text-uppercase">Cari Siswa</label>
                    <div class="input-group shadow-sm rounded-3 overflow-hidden border">
                        <span class="input-group-text bg-white border-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" id="searchSiswa" class="form-control border-0 px-2"
                            placeholder="Cari nama atau NIM...">
                    </div>
                </div>
            </form>
        </div>
    </div>
    <?php
endif; ?>

    <!-- Student List Table -->
    <?php if ($selected_rombel): ?>
    <div class="card p-card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table id="mainStudentTable" class="table table-hover align-middle mb-0">
                <thead>
                <tr>
                    <th class="ps-4 py-3" style="width: 50px;">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="checkAll">
                        </div>
                    </th>
                    <th class="py-3">Username / NIM</th>
                    <th class="py-3">Nama Lengkap</th>
                    <?php if ($selected_rombel == 'all'): ?>
                    <th class="py-3">Kelas</th>
                    <?php
    endif; ?>
                    <th class="text-center py-3">Total Jurnal</th>
                    <th>Total Tidak Hadir Luring</th>
                    <th class="text-center py-3">Total Poe Ibu</th>
                    <th class="text-center py-3">Grade</th>
                    <th class="text-center py-3">Pending</th>
                    <th class="pe-4 text-end py-3">Aksi</th>
                </tr>
                </thead>
                <tbody>
                    <?php if (empty($students)): ?>
                    <tr>
                        <td colspan="<?= $selected_rombel == 'all' ? '9' : '8'?>"
                            class="text-center py-5 text-muted italic">Tidak ada data siswa.</td>
                    </tr>
                    <?php
    else: ?>
                    <?php foreach ($students as $s): ?>
                    <tr>
                        <td class="ps-4">
                            <?php if ($s['pending_approval'] > 0): ?>
                            <div class="form-check">
                                <input class="form-check-input student-check" type="checkbox" value="<?= $s['nim']?>">
                            </div>
                            <?php
            else: ?>
                            <i class="bi bi-dash text-muted opacity-25 ps-1"></i>
                            <?php
            endif; ?>
                        </td>
                        <td>
                            <code class="bg-light px-2 py-1 rounded text-dark"><?= $s['nim']?></code>
                        </td>
                        <td>
                            <div class="fw-bold text-dark">
                                <?= $s['nama']?>
                            </div>
                        </td>
                        <?php if ($selected_rombel == 'all'): ?>
                        <td><span class="small text-muted">
                                <?= $s['rombel_nama']?>
                            </span></td>
                        <?php
            endif; ?>
                        <td class="text-center">
                            <span
                                class="badge <?= $s['total_isi'] > 0 ? 'bg-success bg-opacity-10 text-success' : 'bg-light text-muted border'?> rounded-pill px-3">
                                <?= $s['total_isi']?> Hari
                            </span>
                        </td>
                        <td class="text-center" style="min-width: 150px;">
                            <?php
                                $hadir = $s['jumlah_hadir'];
                                $total_isi = $s['total_isi'];
                                $absen = 5 - $hadir;
                            ?>
                            <div id="status-absen-<?= $s['nim'] ?>" class="d-flex flex-column align-items-center gap-1">
                                <span class="badge status-badge border rounded-pill px-3 <?= $hadir == 5 ? 'bg-success bg-opacity-10 text-success' : ($hadir >= 3 ? 'bg-warning bg-opacity-10 text-warning' : 'bg-danger bg-opacity-10 text-danger')?>">
                                    <?= $hadir?>/5 Hari
                                </span>
                                <div class="punishment-box">
                                    <?php if ($absen > 0): ?>
                                    <span class="badge bg-danger rounded-pill extra-small px-2">Sub: <?= $absen?> Juz</span>
                                    <?php endif; ?>
                                </div>
                                <div class="quick-picker-group d-flex gap-1 mt-1">
                                    <?php for($i=0; $i<=5; $i++): ?>
                                    <button type="button" 
                                        onclick="directUpdateAbsen('<?= $s['nim']?>', <?= $i ?>, <?= $total_isi ?>, this)"
                                        class="btn btn-xs q-btn-<?= $i ?> <?= $hadir == $i ? 'btn-dark' : 'btn-outline-secondary' ?> p-0"
                                        style="width:20px; height:20px; font-size:9px; border-radius:4px; font-weight:bold;">
                                        <?= $i ?>
                                    </button>
                                    <?php endfor; ?>
                                </div>
                            </div>
                        </td>
                        <td class="text-center">
                            <div class="fw-bold text-success small">
                                Rp <?= number_format($s['total_infak'], 0, ',', '.')?>
                            </div>
                        </td>
                        <td class="text-center" id="grade-cell-<?= $s['nim'] ?>">
                            <?php
                                if(!function_exists('get_grade_display')) {
                                    function get_grade_display($total_isi, $jumlah_hadir) {
                                        $pj = ($total_isi >= 13) ? 3 : (($total_isi >= 5) ? 2 : 1);
                                        $pl = ($jumlah_hadir >= 4) ? 3 : (($jumlah_hadir >= 2) ? 2 : (($jumlah_hadir >= 1) ? 1 : 0));
                                        $avg = ($pj + $pl) / 2;
                                        $grade = 'C'; $color = 'text-muted opacity-50';
                                        if ($avg == 3) { $grade = 'A+'; $color = 'text-success'; }
                                        elseif ($avg >= 2.5) { $grade = 'A'; $color = 'text-success'; }
                                        elseif ($avg >= 1.5) { $grade = 'B'; $color = 'text-primary'; }
                                        return "<div class='fw-bold $color'>$grade</div>";
                                    }
                                }
                                echo get_grade_display($s['total_isi'], $s['jumlah_hadir']);
                            ?>
                        </td>
                        <td class="text-center">
                            <?php if ($s['pending_approval'] > 0): ?>
                            <span class="badge bg-danger rounded-pill px-2">
                                <?= $s['pending_approval']?>
                            </span>
                            <?php
            elseif ($s['total_isi'] > 0): ?>
                            <i class="bi bi-check-circle-fill text-success"></i>
                            <?php
            else: ?>
                            <span class="text-muted opacity-25">-</span>
                            <?php
            endif; ?>
                        </td>
                        <td class="pe-4 text-end">
                            <?php if ($s['total_isi'] > 0): ?>
                            <a href="<?= base_url('jurnal_ramadhan/rekap_siswa/' . $s['nim'])?>"
                                class="btn btn-sm btn-dark rounded-pill px-4 fw-bold">
                                Periksa <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                            <button type="button"
                                class="btn btn-sm btn-info rounded-pill px-4 fw-bold text-white shadow-sm"
                                onclick="cekCepat('<?= $s['nim']?>', '<?= htmlspecialchars(addslashes($s['nama']), ENT_QUOTES)?>')">
                                Cek Cepat <i class="bi bi-lightning-fill ms-1"></i>
                            </button>
                            <a href="<?= base_url('jurnal_ramadhan/sertifikat/' . $s['nim'])?>" target="_blank"
                                class="btn btn-sm btn-outline-primary rounded-pill px-4 fw-bold shadow-sm">
                                Sertifikat <i class="bi bi-patch-check-fill ms-1"></i>
                            </a>
                            <a href="<?= base_url('portfolio/index/' . $s['nim'])?>"
                                class="btn btn-sm btn-outline-dark rounded-pill px-4 fw-bold shadow-sm">
                                Portofolio <i class="bi bi-person-badge ms-1"></i>
                            </a>
                            <?php
            else: ?>
                            <button class="btn btn-sm btn-light rounded-pill px-4 fw-bold disabled border opacity-50">
                                Belum Isi
                            </button>
                            <?php
            endif; ?>
                        </td>
                    </tr>
                    <?php
        endforeach; ?>
                    <?php
    endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php
else: ?>
    <div class="text-center py-5">
        <div class="p-5 bg-white rounded-4 shadow-sm d-inline-block">
            <i class="bi bi-search text-muted display-1 opacity-25"></i>
            <h5 class="mt-4 text-muted">Pilih kelas terlebih dahulu untuk melihat rekapitulasi.</h5>
        </div>
    </div>
    <?php
endif; ?>
</div>

<!-- Modal SOP Guru -->
<div class="modal fade" id="modalSOPGuru" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-dark text-white border-0 py-3">
                <h5 class="modal-title fw-bold"><i class="bi bi-shield-check-fill me-2 text-success"></i>Panduan Guru
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="sop-item d-flex align-items-start gap-3 mb-4">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                        style="width: 30px; height: 30px; font-weight: 800;">1</div>
                    <div>
                        <h6 class="fw-bold mb-1">Pilih Kelas</h6>
                        <p class="small text-muted mb-0">Gunakan filter untuk menampilkan daftar siswa di kelas Anda.
                        </p>
                    </div>
                </div>
                <div class="sop-item d-flex align-items-start gap-3 mb-4">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                        style="width: 30px; height: 30px; font-weight: 800;">2</div>
                    <div>
                        <h6 class="fw-bold mb-1">Periksa Jurnal</h6>
                        <p class="small text-muted mb-0">Klik tombol "Periksa" untuk melihat detail laporan harian siswa
                            termasuk foto bukti.</p>
                    </div>
                </div>
                <div class="sop-item d-flex align-items-start gap-3 mb-4">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                        style="width: 30px; height: 30px; font-weight: 800;">3</div>
                    <div>
                        <h6 class="fw-bold mb-1">Beri Nilai & Approve</h6>
                        <p class="small text-muted mb-0">Berikan grading (0-100) dan klik "Approve" untuk memvalidasi
                            laporan mereka.</p>
                    </div>
                </div>
                <div class="sop-item d-flex align-items-start gap-3">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                        style="width: 30px; height: 30px; font-weight: 800;">4</div>
                    <div>
                        <h6 class="fw-bold mb-1">Feedback</h6>
                        <p class="small text-muted mb-0">Berikan catatan atau motivasi pada kolom keterangan untuk
                            setiap laporan.</p>
                    </div>
                </div>

                <div class="alert alert-info border-0 rounded-4 p-3 mt-4">
                    <small>Catatan: Laporan yang <strong>Sudah Di-Approve</strong> akan muncul sebagai poin valid pada
                        statistik sekolah.</small>
                </div>

                <button class="btn btn-dark w-100 py-3 fw-bold rounded-pill shadow-sm mt-3" data-bs-dismiss="modal">
                    Saya Mengerti
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    .p-card {
        transition: 0.3s;
    }

    .p-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05) !important;
    }

    .btn-white:hover {
        background: #f8fafc !important;
    }
</style>

<!-- Bulk Action Toolbar -->
<div id="bulkToolbar"
    class="position-fixed bottom-0 start-50 translate-middle-x mb-4 bg-dark text-white p-3 rounded-pill shadow-lg d-none animate__animated animate__fadeInUp"
    style="z-index: 1050; min-width: 300px;">
    <div class="d-flex align-items-center justify-content-between px-3">
        <div>
            <span id="selectedCount" class="fw-bold me-2">0</span>
            <span class="small opacity-75">Siswa Terpilih</span>
        </div>
        <div class="d-flex gap-2">
            <button type="button" onclick="bulkSetHadir(5)"
                class="btn btn-primary btn-sm rounded-pill px-4 fw-bold shadow-sm">
                <i class="bi bi-calendar-check me-1"></i> Jadi 5 Hari
            </button>
            <button type="button" onclick="bulkApprove()"
                class="btn btn-success btn-sm rounded-pill px-4 fw-bold shadow-sm">
                <i class="bi bi-check-all me-1"></i> Approve Semua
            </button>
            <button type="button" onclick="cancelSelection()"
                class="btn btn-outline-light btn-sm rounded-pill px-3 fw-bold">
                Batal
            </button>
        </div>
    </div>
</div>


<!-- Modal Cek Cepat -->
<div class="modal fade" id="modalCekCepat" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div
                class="modal-header bg-info text-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
                <h5 class="modal-title fw-bold mb-0" id="cekCepatTitle">
                    <i class="bi bi-lightning-fill me-2"></i>Cek Cepat Jurnal
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div id="cekCepatLoading" class="text-center py-5">
                    <div class="spinner-border text-info" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2 text-muted fw-bold">Mengambil data jurnal...</p>
                </div>
                <div id="cekCepatContent" class="table-responsive" style="display:none; max-height: 70vh;">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light sticky-top">
                            <tr>
                                <th class="ps-4">Waktu Input</th>
                                <th>Infak</th>
                                <th>Aksi Ekologi</th>
                                <th>Refleksi</th>
                                <th>Dokumentasi</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody id="cekCepatTableBody">
                            <!-- Data will be injected here -->
                        </tbody>
                    </table>
                </div>
                <div id="cekCepatEmpty" class="text-center py-5 d-none">
                    <i class="bi bi-clipboard-x display-1 text-muted opacity-25"></i>
                    <p class="mt-3 text-muted fw-bold">Belum ada data jurnal untuk siswa ini.</p>
                </div>
            </div>
            <div class="modal-footer border-0 p-3 pt-0">
                <button type="button" id="btnApproveModal" onclick="approveFromModal()"
                    class="btn btn-success py-2 rounded-pill fw-bold" style="display:none;">
                    <i class="bi bi-check-all me-1"></i> Setujui Semua Jurnal Siswa Ini
                </button>
                <button type="button" class="btn btn-light py-2 rounded-pill fw-bold flex-grow-1"
                    data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Manage Absen -->
<div class="modal fade" id="modalManageAbsen" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-dark text-white border-0 py-3">
                <h5 class="modal-title fw-bold" id="manageAbsenTitle" style="font-size: 1rem;">
                    <i class="bi bi-calendar-check me-2"></i>Kehadiran Luring
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <p class="small text-muted mb-3" id="namaSiswaAbsen"></p>
                <div class="mb-4">
                    <label class="form-label small fw-bold d-block mb-3">Jumlah Kehadiran (0-5 Hari)</label>
                    <div class="d-flex justify-content-center gap-2">
                        <?php for ($i = 0; $i <= 5; $i++): ?>
                        <input type="radio" class="btn-check" name="btnHadir" id="btnHadir<?= $i?>" value="<?= $i?>"
                            autocomplete="off">
                        <label class="btn btn-outline-primary rounded-circle" for="btnHadir<?= $i?>"
                            style="width: 40px; height: 40px; padding: 0.5rem 0;">
                            <?= $i?>
                        </label>
                        <?php
endfor; ?>
                    </div>
                </div>

                <div id="punishmentPreview"
                    class="p-3 bg-danger bg-opacity-10 rounded-4 border border-danger border-opacity-25 mb-4"
                    style="display:none;">
                    <small class="text-danger fw-bold d-block mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i>
                        Punnisment</small>
                    <span class="fw-bold text-danger" id="punishmentText">Menulis Quran - Juz</span>
                </div>

                <button type="button" onclick="saveAbsen()" id="btnSaveKehadiran"
                    class="btn btn-primary w-100 rounded-pill py-2 fw-bold shadow-sm">
                    Simpan Perubahan
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function directUpdateAbsen(nim, val, totalIsi, btn) {
        const container = document.getElementById('status-absen-' + nim);
        const group = container.querySelector('.quick-picker-group');
        const oldVal = group.querySelector('.btn-dark').innerText.trim();

        // 1. UI Fast Feedback
        group.querySelectorAll('button').forEach(b => {
            b.classList.remove('btn-dark');
            b.classList.add('btn-outline-secondary');
        });
        btn.classList.remove('btn-outline-secondary');
        btn.classList.add('btn-dark');

        // 2. AJAX Request
        const formData = new FormData();
        formData.append('nim', nim);
        formData.append('jumlah_hadir', val);

        fetch('<?= base_url('jurnal_ramadhan/save_kehadiran_ajax')?>', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(res => {
                if (res.status) {
                    // Update Local Badges
                    const badge = container.querySelector('.status-badge');
                    badge.innerText = val + '/5 Hari';
                    badge.className = 'badge status-badge border rounded-pill px-3 ' + 
                                     (val == 5 ? 'bg-success bg-opacity-10 text-success' : (val >= 3 ? 'bg-warning bg-opacity-10 text-warning' : 'bg-danger bg-opacity-10 text-danger'));
                    
                    const punBox = container.querySelector('.punishment-box');
                    const missed = 5 - val;
                    if (missed > 0) {
                        punBox.innerHTML = `<span class="badge bg-danger rounded-pill extra-small px-2">Sub: ${missed} Juz</span>`;
                    } else {
                        punBox.innerHTML = '';
                    }

                    // Update Grade Dynamically
                    updateGradeLocal(nim, totalIsi, val);
                } else {
                    alert('Gagal update: ' + res.message);
                    location.reload(); // Fallback on error
                }
            });
    }

    function updateGradeLocal(nim, totalIsi, jumlahHadir) {
        let pj = (totalIsi >= 13) ? 3 : ((totalIsi >= 5) ? 2 : 1);
        let pl = (jumlahHadir >= 4) ? 3 : ((jumlahHadir >= 2) ? 2 : ((jumlahHadir >= 1) ? 1 : 0));
        let avg = (pj + pl) / 2;
        
        let grade = 'C';
        let color = 'text-muted opacity-50';
        if (avg == 3) { grade = 'A+'; color = 'text-success'; }
        else if (avg >= 2.5) { grade = 'A'; color = 'text-success'; }
        else if (avg >= 1.5) { grade = 'B'; color = 'text-primary'; }

        document.getElementById('grade-cell-' + nim).innerHTML = `<div class="fw-bold ${color}">${grade}</div>`;
    }

    let currentAbsenNim = '';

    function manageAbsen(nim, nama) {
        currentAbsenNim = nim;
        document.getElementById('namaSiswaAbsen').innerText = nama;

        // Reset and Load
        fetch('<?= base_url('jurnal_ramadhan/get_kehadiran_ajax/')?>' + nim)
            .then(response => response.json())
            .then(res => {
                if (res.status) {
                    const radios = document.getElementsByName('btnHadir');
                    radios.forEach(r => {
                        if (r.value == res.jumlah_hadir) r.checked = true;
                    });
                    updatePunishmentPreview(res.jumlah_hadir);

                    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalManageAbsen')).show();
                }
            });
    }

    // Add event listeners to radios
    document.addEventListener('change', function (e) {
        if (e.target.name === 'btnHadir') {
            updatePunishmentPreview(e.target.value);
        }
    });

    function updatePunishmentPreview(val) {
        const missed = 5 - val;
        const div = document.getElementById('punishmentPreview');
        if (missed > 0) {
            div.style.display = 'block';
            document.getElementById('punishmentText').innerText = 'Menulis Quran ' + missed + ' Juz';
        } else {
            div.style.display = 'none';
        }
    }

    function saveAbsen() {
        const selected = document.querySelector('input[name="btnHadir"]:checked');
        if (!selected) return alert('Pilih jumlah kehadiran!');

        const btn = document.getElementById('btnSaveKehadiran');
        btn.disabled = true;
        btn.innerText = 'Menyimpan...';

        const formData = new FormData();
        formData.append('nim', currentAbsenNim);
        formData.append('jumlah_hadir', selected.value);

        fetch('<?= base_url('jurnal_ramadhan/save_kehadiran_ajax')?>', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(res => {
                if (res.status) {
                    location.reload(); // Reload for simplicity to update the whole table
                } else {
                    alert(res.message);
                    btn.disabled = false;
                    btn.innerText = 'Simpan Perubahan';
                }
            });
    }

    let currentModalNim = '';

    function cekCepat(nim, nama) {
        currentModalNim = nim;
        document.getElementById('cekCepatTitle').innerHTML = `<i class="bi bi-lightning-fill me-2"></i> Jurnal: ${nama}`;

        // Reset state
        document.getElementById('cekCepatLoading').classList.remove('d-none');
        document.getElementById('cekCepatContent').style.display = 'none';
        document.getElementById('cekCepatEmpty').classList.add('d-none');
        document.getElementById('cekCepatTableBody').innerHTML = '';
        document.getElementById('btnApproveModal').style.display = 'none';

        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalCekCepat')).show();

        // Fetch data
        fetch('<?= base_url('jurnal_ramadhan/get_jurnal_siswa_ajax/')?>' + nim)
            .then(response => response.json())
            .then(res => {
                document.getElementById('cekCepatLoading').classList.add('d-none');

                if (res.status && res.data.length > 0) {
                    let html = '';
                    let hasPending = false;
                    res.data.forEach(j => {
                        if (j.is_approved == 0) hasPending = true;
                        let actions = [];
                        if (j.ekologi_menanam == 1) actions.push('<span class="badge bg-success-subtle text-success me-1">Menanam</span>');
                        if (j.ekologi_bersih_lingkungan == 1) actions.push('<span class="badge bg-primary-subtle text-primary me-1">Bersih</span>');
                        if (j.ekologi_hemat_energi == 1) actions.push('<span class="badge bg-warning-subtle text-warning me-1">Hemat</span>');

                        let status = j.is_approved == 1
                            ? '<span class="badge bg-success rounded-pill px-3">Approved</span>'
                            : '<span class="badge bg-danger rounded-pill px-3">Pending</span>';

                        let actions_btn = '';
                    <?php if ($this->session->userdata('level') == 'administrator'): ?>
                            actions_btn = `<button type="button" class="btn btn-sm btn-outline-danger border-0" onclick="deleteEntry(${j.id}, '${j.tanggal}')" title="Hapus Jurnal">
                                        <i class="bi bi-trash-fill"></i>
                                       </button>`;
                    <?php
endif; ?>

                            let photos = '';
                        const uploadPath = '<?= base_url('assets/uploads/jurnal/')?>';
                        if (j.foto_infak) {
                            photos += `<a href="${uploadPath + j.foto_infak}" target="_blank" class="d-inline-block me-1 mb-1">
                                    <img src="${uploadPath + j.foto_infak}" class="rounded shadow-sm border" style="width: 40px; height: 40px; object-fit: cover;" title="Foto Infak">
                                   </a>`;
                        }
                        if (j.foto_ekologi) {
                            photos += `<a href="${uploadPath + j.foto_ekologi}" target="_blank" class="d-inline-block me-1 mb-1">
                                    <img src="${uploadPath + j.foto_ekologi}" class="rounded shadow-sm border" style="width: 40px; height: 40px; object-fit: cover;" title="Foto Ekologi">
                                   </a>`;
                        }

                        const dateObj = new Date(j.created_at);
                        const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                        const tglIndo = dateObj.getDate() + ' ' + months[dateObj.getMonth()] + ' ' + dateObj.getFullYear();
                        const jamIndo = String(dateObj.getHours()).padStart(2, '0') + ':' + String(dateObj.getMinutes()).padStart(2, '0');

                        html += `
                        <tr>
                            <td class="ps-4 fw-bold text-dark">
                                ${tglIndo}<br>
                                <small class="text-muted fw-normal">${jamIndo} WIB</small>
                            </td>
                            <td><span class="text-primary fw-bold">Rp ${parseInt(j.infak).toLocaleString()}</span></td>
                            <td>${actions.join('')}</td>
                            <td><div class="text-truncate" style="max-width: 200px;" title="${j.refleksi_cageur}">${j.refleksi_cageur}</div></td>
                            <td>${photos || '<span class="text-muted small italic">No Photo</span>'}</td>
                            <td class="text-center">${status} ${actions_btn}</td>
                        </tr>
                    `;
                    });
                    document.getElementById('cekCepatTableBody').innerHTML = html;
                    document.getElementById('cekCepatContent').style.display = 'block';

                    if (hasPending) {
                        document.getElementById('btnApproveModal').style.display = 'block';
                    }
                } else {
                    document.getElementById('cekCepatEmpty').classList.remove('d-none');
                }
            })
            .catch(err => {
                console.error(err);
                alert('Gagal mengambil data.');
            });
    }

    function deleteEntry(id, tanggal) {
        if (confirm(`Hapus jurnal tanggal ${tanggal}? Tindakan ini tidak dapat dibatalkan.`)) {
            fetch('<?= base_url('jurnal_ramadhan/delete_ajax/')?>' + id)
                .then(response => response.json())
                .then(res => {
                    if (res.status) {
                        alert(res.message);
                        // Reload the modal content or refresh page
                        location.reload();
                    } else {
                        alert(res.message);
                    }
                })
                .catch(err => {
                    console.error(err);
                    alert('Gagal menghapus data.');
                });
        }
    }


    function approveFromModal() {
        if (!currentModalNim) return;

        if (confirm('Setujui semua jurnal pending untuk siswa ini?')) {
            const formData = new FormData();
            formData.append('nims[]', currentModalNim);

            fetch('<?= base_url('jurnal_ramadhan/approve_bulk_ajax')?>', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(res => {
                    if (res.status) {
                        alert(res.message);
                        location.reload();
                    } else {
                        alert(res.message);
                    }
                })
                .catch(err => {
                    console.error(err);
                    alert('Gagal melakukan approval.');
                });
        }
    }

    // Bulk Selection Logic
    const checkAll = document.getElementById('checkAll');
    const studentChecks = document.querySelectorAll('.student-check');
    const bulkToolbar = document.getElementById('bulkToolbar');
    const selectedCount = document.getElementById('selectedCount');

    if (checkAll) {
        checkAll.addEventListener('change', function () {
            studentChecks.forEach(c => c.checked = this.checked);
            updateToolbarStatus();
        });
    }

    studentChecks.forEach(c => {
        c.addEventListener('change', updateToolbarStatus);
    });

    function updateToolbarStatus() {
        const checked = document.querySelectorAll('.student-check:checked');
        const count = checked.length;

        if (count > 0) {
            bulkToolbar.classList.remove('d-none');
            selectedCount.innerText = count;
        } else {
            bulkToolbar.classList.add('d-none');
            if (checkAll) checkAll.checked = false;
        }
    }

    function cancelSelection() {
        studentChecks.forEach(c => c.checked = false);
        if (checkAll) checkAll.checked = false;
        updateToolbarStatus();
    }

    function bulkApprove() {
        const checked = document.querySelectorAll('.student-check:checked');
        const nims = Array.from(checked).map(c => c.value);

        if (confirm('Setujui semua jurnal pending untuk ' + nims.length + ' siswa terpilih?')) {
            const formData = new FormData();
            nims.forEach(nim => formData.append('nims[]', nim));

            fetch('<?= base_url('jurnal_ramadhan/approve_bulk_ajax')?>', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(res => {
                    if (res.status) {
                        alert(res.message);
                        location.reload();
                    } else {
                        alert(res.message);
                    }
                })
                .catch(err => {
                    console.error(err);
                    alert('Gagal melakukan bulk approval.');
                });
        }
    }

    // Search Functionality
    const searchInput = document.getElementById('searchSiswa');
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const query = this.value.toLowerCase().trim();
            const table = document.getElementById('mainStudentTable');
            const rows = table.querySelectorAll('tbody tr:not(.no-results)');
            let foundCount = 0;

            rows.forEach(row => {
                const nim = row.cells[1].innerText.toLowerCase();
                const name = row.cells[2].innerText.toLowerCase();

                if (name.includes(query) || nim.includes(query)) {
                    row.style.display = '';
                    foundCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            // Toggle "No Results" row if it exists
            let noResultsRow = table.querySelector('.no-results');
            if (foundCount === 0) {
                if (!noResultsRow) {
                    const colspan = table.querySelectorAll('thead th').length;
                    noResultsRow = document.createElement('tr');
                    noResultsRow.className = 'no-results';
                    noResultsRow.innerHTML = `<td colspan="${colspan}" class="text-center py-5 text-muted">Siswa tidak ditemukan.</td>`;
                    table.querySelector('tbody').appendChild(noResultsRow);
                }
            } else if (noResultsRow) {
                noResultsRow.remove();
            }
        });
    }
    function bulkSetHadir(val) {
        const checked = document.querySelectorAll('.student-check:checked');
        const nims = Array.from(checked).map(c => c.value);
        if (nims.length === 0) return;

        if (confirm(`Set kehadiran ${nims.length} siswa terpilih menjadi ${val} hari?`)) {
            Swal.fire({ title: 'Memproses...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });

            // Using sequential promises to avoid overloading or handling concurrency
            const process = async () => {
                for (const nim of nims) {
                    const formData = new FormData();
                    formData.append('nim', nim);
                    formData.append('jumlah_hadir', val);
                    
                    try {
                        await fetch('<?= base_url('jurnal_ramadhan/save_kehadiran_ajax')?>', {
                            method: 'POST',
                            body: formData
                        });
                        // Optional: Update UI locally if you don't want to reload
                    } catch (e) {
                        console.error("Error updating " + nim, e);
                    }
                }
                Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Kehadiran diperbarui.', showConfirmButton: false, timer: 1500 });
                setTimeout(() => location.reload(), 1500);
            };
            process();
        }
    }
</script>