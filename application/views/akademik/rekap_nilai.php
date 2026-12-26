<style>
    :root {
        --p-primary: #4f46e5;
        --p-success: #10b981;
        --p-danger: #ef4444;
        --p-warning: #f59e0b;
        --p-info: #0ea5e9;
        --p-dark: #1e293b;
        --glass: rgba(255, 255, 255, 0.8);
        --card-shadow: 0 4px 15px -1px rgba(0, 0, 0, 0.08);
    }

    .pengguna-body {
        background: #f8fafc;
        min-height: 100vh;
        padding: 1rem;
        font-family: 'Inter', sans-serif;
    }

    .p-card {
        background: white;
        border-radius: 20px;
        border: none;
        box-shadow: var(--card-shadow);
        overflow: hidden;
    }

    /* Fixed height container for "One Screen" feel */
    .table-container-fixed {
        max-height: calc(100vh - 320px);
        overflow-y: auto;
    }

    .table-premium {
        border-collapse: separate;
        border-spacing: 0;
    }

    .table-premium thead th {
        position: sticky;
        top: 0;
        background: #ffffff;
        color: var(--p-dark);
        z-index: 10;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.65rem;
        letter-spacing: 0.025em;
        padding: 0.5rem 0.25rem;
        border-bottom: 1px solid #e2e8f0;
        text-align: center;
        box-shadow: 0 1px 2px rgba(0,0,0,0.02);
    }

    .col-check {
        width: 14px;
        height: 14px;
        cursor: pointer;
        accent-color: var(--p-primary);
    }

    .row-label-group th {
        font-size: 0.55rem !important;
        padding: 4px 0 !important;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        border: none !important;
    }

    .input-nilai {
        width: 100%;
        min-width: 45px; /* Prevent shrinking on many columns */
        border: 1px solid transparent;
        background: transparent;
        text-align: center;
        font-weight: 600;
        color: var(--p-dark);
        padding: 0.4rem 0.25rem;
        border-radius: 6px;
        transition: all 0.2s;
        font-size: 0.9rem;
    }

    .input-nilai:focus {
        background: white;
        border-color: var(--p-primary);
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        outline: none;
        color: var(--p-primary);
    }

    .input-nilai::placeholder {
        color: #cbd5e1;
        font-weight: 400;
    }

    .progress-badge {
        font-weight: 700;
        font-size: 0.8rem;
        color: var(--p-dark);
        padding: 0.3rem 0.6rem;
        border-radius: 8px;
        background: #f1f5f9;
        display: inline-block;
        min-width: 45px;
    }

    .badge-harian { background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; }
    .badge-uts-rp { background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; }

    .table-premium thead th.attendance-reference-header {
        background-color: #e0f2fe !important;
        color: #0c4a6e !important;
        border-left: 1px solid #93c5fd !important;
        border-right: 1px solid #93c5fd !important;
    }

    .table-premium tbody td.attendance-reference-cell {
        background-color: #eff6ff !important;
        border-left: 1px solid #bfdbfe;
        border-right: 1px solid #bfdbfe;
    }

    .table-premium thead th.previous-grade-reference-header {
        width: 82px;
        min-width: 82px;
        max-width: 82px;
        background-color: #f3e8ff !important;
        color: #581c87 !important;
        border-left: 1px solid #c084fc !important;
        border-right: 1px solid #c084fc !important;
        white-space: normal;
        overflow-wrap: anywhere;
        line-height: 1.15;
    }

    .table-premium tbody td.previous-grade-reference-cell {
        width: 82px;
        min-width: 82px;
        max-width: 82px;
        background-color: #faf5ff !important;
        border-left: 1px solid #e9d5ff;
        border-right: 1px solid #e9d5ff;
        color: #581c87;
        font-weight: 700;
        white-space: normal;
    }

    .attendance-percent-badge {
        display: inline-block;
        min-width: 58px;
        padding: 0.3rem 0.45rem;
        border: 1px solid #2563eb;
        border-radius: 999px;
        background-color: #ffffff;
        color: #1e3a8a;
        font-size: 0.72rem;
        font-weight: 800;
        line-height: 1.2;
    }

    .btn-premium {
        border-radius: 12px;
        padding: 0.5rem 1.25rem;
        font-weight: 600;
        transition: 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        border: none;
    }

    .btn-premium-light {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: white;
        backdrop-filter: blur(10px);
    }

    .btn-premium-light:hover {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        transform: translateY(-2px);
    }

    .siswa-info {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        min-width: unset;
    }

    .siswa-avatar {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        object-fit: cover;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .siswa-initial {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: var(--p-info);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.75rem;
    }

    @media (max-width: 768px) {
        .premium-hero { padding: 1.25rem; }
        .table-container-fixed { max-height: 60vh; }
    }

    /* Transition & Collapsed States */
    .global-premium-hero {
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        max-height: 500px;
        opacity: 1;
        transform: translateY(0);
    }

    .header-collapsed .global-premium-hero {
        max-height: 0;
        opacity: 0;
        margin-bottom: 0 !important;
        padding-top: 0 !important;
        padding-bottom: 0 !important;
        transform: translateY(-20px);
        overflow: hidden;
        pointer-events: none;
    }

    .table-container-fixed {
        transition: max-height 0.4s ease;
    }

    .header-collapsed .table-container-fixed {
        max-height: calc(100vh - 160px);
    }

    #btn-toggle-header {
        transition: 0.2s;
        border: 1px solid #e2e8f0;
        background: white;
        color: #64748b;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.025em;
    }
    #btn-toggle-header:hover {
        background: #f8fafc;
        color: var(--p-primary);
        border-color: var(--p-primary);
    }

    /* Styling untuk Input Number di Modal Bobot */
    .form-control-lg {
        padding: 0.75rem 1rem !important;
        font-size: 1.1rem !important;
        font-weight: 600 !important;
        border-width: 2px !important;
    }

    .border-primary {
        border-color: var(--p-primary) !important;
    }

    .border-success {
        border-color: var(--p-success) !important;
    }

    .border-info {
        border-color: var(--p-info) !important;
    }

    #bobot_tugas:focus, #bobot_uh:focus {
        box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.15) !important;
        background-color: #f0f9ff !important;
    }

    #bobot_ujian:focus {
        box-shadow: 0 0 0 4px rgba(6, 182, 212, 0.15) !important;
    }

    /* Spinner Hide untuk Input Number (opsional) */
    .form-control::-webkit-outer-spin-button,
    .form-control::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    .form-control[type=number] {
        -moz-appearance: textfield;
    }

    @media (max-width: 768px) {
        .table-premium th, .table-premium td {
            font-size: 0.7rem !important;
            padding: 0.25rem 0.15rem !important;
        }
        .input-nilai {
            font-size: 0.75rem !important;
            padding: 0.25rem 0.1rem !important;
            min-width: 30px;
        }
        .siswa-initial {
            width: 24px;
            height: 24px;
            font-size: 0.6rem;
        }
        .siswa-avatar {
            width: 24px;
            height: 24px;
        }
        .progress-badge {
            font-size: 0.7rem;
            padding: 0.2rem 0.4rem;
            min-width: 35px;
        }
        .row-label-group th {
            font-size: 0.45rem !important;
        }
    }
</style>

<?php
$kkm = isset($kkm) ? (int) $kkm : (isset($jadwal->kkm) ? (int) $jadwal->kkm : 75);
$semester_selected = isset($semester_selected) ? $semester_selected : 'Ganjil';
$semester_aktif = isset($semester_aktif) ? $semester_aktif : $semester_selected;
?>
<div class="pengguna-body">
    <form action="<?= base_url('akademik/simpan_nilai') ?>" method="post">
        <input type="hidden" name="jadwal_id" value="<?= $info['id'] ?>">
        <input type="hidden" name="semester" value="<?= htmlspecialchars($semester_selected) ?>">



        <!-- MOBILE HEADER -->
        <div class="d-block d-md-none" style="background-color: #1c2331; padding: 30px 20px 60px 20px; text-align: center; border-bottom-left-radius: 30px; border-bottom-right-radius: 30px; margin: -1.5rem -1rem 2rem -1rem;">
            <h4 class="text-white fw-bold mb-1">Input Rekap Nilai</h4>
            <div class="text-white-50 small mb-0">
                <?= htmlspecialchars($info['mapel']) ?> &bull; <?= htmlspecialchars($info['rombel']) ?>
            </div>
        </div>

        <!-- Action buttons for mobile -->
        <div class="d-flex d-md-none justify-content-center flex-wrap gap-2 mb-4 position-relative px-2" style="margin-top: -50px; z-index: 10;">
            <div class="btn-group btn-group-sm shadow-sm rounded-pill overflow-hidden">
                <a href="<?= base_url('akademik/rekap_nilai/' . $info['id'] . '?semester=Ganjil') ?>"
                   class="btn <?= $semester_selected === 'Ganjil' ? 'btn-primary fw-bold' : 'btn-light text-dark' ?> px-3">Ganjil</a>
                <a href="<?= base_url('akademik/rekap_nilai/' . $info['id'] . '?semester=Genap') ?>"
                   class="btn <?= $semester_selected === 'Genap' ? 'btn-success fw-bold' : 'btn-light text-dark' ?> px-3">Genap</a>
            </div>
            <button type="submit" class="btn btn-sm btn-warning fw-bold text-dark rounded-pill px-3 shadow-sm">
                <i class="bi bi-save-fill me-1"></i> Simpan
            </button>
            <a href="<?= base_url('akademik') ?>" class="btn btn-sm btn-light fw-bold text-primary rounded-pill px-3 shadow-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <!-- Header Hero (Desktop) -->
        <?php
        ob_start();
        ?>
        <div class="btn-group btn-group-sm shadow-sm rounded-pill overflow-hidden me-1" role="group" title="Pilih Semester Rekap Nilai">
            <a href="<?= base_url('akademik/rekap_nilai/' . $info['id'] . '?semester=Ganjil') ?>"
               class="btn <?= $semester_selected === 'Ganjil' ? 'btn-warning text-dark fw-bold' : 'btn-premium-light text-white' ?> px-3 py-2">
                Ganjil
            </a>
            <a href="<?= base_url('akademik/rekap_nilai/' . $info['id'] . '?semester=Genap') ?>"
               class="btn <?= $semester_selected === 'Genap' ? 'btn-success text-white fw-bold' : 'btn-premium-light text-white' ?> px-3 py-2">
                Genap
            </a>
        </div>
        <button type="button" class="btn btn-premium btn-premium-light shadow-sm" data-bs-toggle="modal" data-bs-target="#modalSetupBobot">
            <i class="bi bi-sliders"></i> Setup Bobot &amp; KKM
        </button>
        <button type="button" class="btn btn-premium btn-premium-light shadow-sm" data-bs-toggle="modal" data-bs-target="#modalSOP">
            <i class="bi bi-info-circle"></i> SOP
        </button>
        <a id="btn-excel-nilai" href="<?= base_url('akademik/export_excel_nilai/' . $info['id'] . '?semester=' . urlencode($semester_selected)) ?>" class="btn btn-premium btn-premium-light shadow-sm">
            <i class="bi bi-file-earmark-excel"></i> Excel
        </a>
        <a id="btn-print-nilai" href="<?= base_url('akademik/print_hasil_nilai/' . $info['id'] . '?semester=' . urlencode($semester_selected)) ?>" target="_blank" class="btn btn-premium btn-premium-light shadow-sm">
            <i class="bi bi-printer"></i> Print
        </a>
        <button type="submit" class="btn btn-premium btn-warning shadow-sm px-4">
            <i class="bi bi-save-fill"></i> Simpan Nilai
        </button>
         <a href="<?= base_url('akademik') ?>" class="btn btn-premium btn-premium-light shadow-sm">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
        <?php
        $actions_html = ob_get_clean();

        // Menyembunyikan header di layar kecil agar sesuai behavior asli d-none d-md-flex
        echo '<div class="d-none d-md-block">';
        $this->load->view('components/header', [
            'title' => 'Input Rekap Nilai (Semester ' . htmlspecialchars($semester_selected) . ') ✍️',
            'subtitle' => htmlspecialchars($info['mapel']) . ' &bull; <span class="fw-bold text-white">' . htmlspecialchars($info['rombel']) . '</span> &bull; ' . htmlspecialchars($info['guru']),
            'actions' => $actions_html
        ]);
        echo '</div>';
        ?>

        <!-- Kalibrasi Topik untuk Deskripsi Rapor -->
        <div class="p-card shadow-sm border-0 mb-3 px-4 py-3 d-none d-md-flex flex-md-row flex-column align-items-center justify-content-between gap-3 bg-white">
            <div class="d-flex align-items-center gap-3 text-primary">
                <div class="bg-primary bg-opacity-10 p-2 rounded-3 text-primary"><i class="bi bi-text-paragraph fs-4"></i></div>
                <div>
                    <h6 class="fw-bold mb-0 text-dark">Konteks Topik / Materi</h6>
                    <small class="text-muted" style="font-size: 0.75rem;">Tambahkan referensi topik agar deskripsi tercetak lebih tajam dan cocok untuk di-copy ke E-Rapor.</small>
                </div>
            </div>
            <div class="flex-grow-1" style="max-width: 400px; width: 100%;">
                <input type="text" id="topikPembelajaran" name="topik_rekap" value="<?= isset($info['topik_rekap']) ? htmlspecialchars($info['topik_rekap']) : '' ?>" class="form-control form-control-sm px-3 py-2 border-primary border-opacity-25 fw-bold" placeholder="Contoh: Kesebangunan dan Kekongruenan Segitiga..." style="color: var(--p-primary); background: var(--p-primary-soft);">
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="d-flex align-items-center gap-2 bg-light p-2 rounded-3 border">
                    <small class="fw-bold text-muted me-1">Sumber Deskripsi:</small>
                    <div class="btn-group btn-group-sm" role="group">
                        <input type="radio" class="btn-check desc-source-toggle" name="desc_source" id="sourceUTS" value="uts" checked>
                        <label class="btn btn-outline-info px-3" for="sourceUTS">R. UTS</label>
                        
                        <input type="radio" class="btn-check desc-source-toggle" name="desc_source" id="sourceAkhir" value="akhir">
                        <label class="btn btn-outline-warning px-3" for="sourceAkhir">Akhir</label>
                    </div>
                </div>
                <button type="submit" class="btn btn-warning fw-bold shadow-sm rounded-pill px-4">
                    <i class="bi bi-save-fill me-1"></i> Simpan
                </button>
            </div>
        </div>

        <!-- Grade Input Table -->
        <section class="p-card shadow-sm border-start border-4 border-primary mb-3 p-3" aria-label="Ringkasan Standar Penilaian SSP">
            <div class="row align-items-center g-3">
                <div class="col-6 col-lg-4">
                    <small class="d-block text-muted fw-bold text-uppercase">Rerata Kelas (Nilai Akhir)</small>
                    <div class="d-flex align-items-center gap-2">
                        <strong id="ssp-class-average" class="fs-4 text-dark" aria-live="polite">-</strong>
                        <span id="ssp-average-result" class="badge bg-secondary">Menunggu nilai</span>
                    </div>
                    <small id="ssp-score-coverage" class="text-muted">0 dari <?= count($siswa) ?> siswa memiliki nilai</small>
                </div>
                <div class="col-6 col-lg-4">
                    <small class="d-block text-muted fw-bold text-uppercase">Siswa dengan Nilai ≥ 90</small>
                    <div class="d-flex align-items-center gap-2">
                        <strong id="ssp-score-90-count" class="fs-4 text-dark" aria-live="polite">0</strong>
                        <span class="text-muted">siswa</span>
                        <span id="ssp-count-result" class="badge bg-secondary">Menunggu nilai</span>
                    </div>
                    <small class="text-muted">Syarat minimal 10 siswa</small>
                </div>
                <div class="col-12 col-lg-4 text-lg-end">
                    <small class="d-block text-muted fw-bold text-uppercase">Status SSP Kelas</small>
                    <span id="ssp-overall-result" class="badge bg-secondary fs-6 mt-1" aria-live="polite">Menunggu nilai</span>
                    <small class="d-block text-muted mt-1">Memenuhi jika rerata ≥ 83 dan minimal 10 siswa mendapat nilai ≥ 90.</small>
                </div>
            </div>
            <small class="d-block text-muted mt-2">Rerata dihitung dari nilai AKHIR yang sudah terisi; nilai kosong atau 0 tidak dihitung. Ringkasan diperbarui saat nilai diubah.</small>
        </section>

        <div class="p-card shadow-sm border-0">
            <div class="table-responsive table-container-fixed">
                <table class="table table-hover table-premium mb-0">
                    <?php
                        // Ambil bobot dari jadwal (fallback ke default jika belum diset)
                        $bobot_tugas  = isset($jadwal->bobot_tugas)  && $jadwal->bobot_tugas  > 0 ? (int)$jadwal->bobot_tugas  : 30;
                        $bobot_uh     = isset($jadwal->bobot_uh)     && $jadwal->bobot_uh     > 0 ? (int)$jadwal->bobot_uh     : 30;
                        $bobot_ujian  = isset($jadwal->bobot_ujian)  && $jadwal->bobot_ujian  > 0 ? (int)$jadwal->bobot_ujian  : 40;
                        $jumlah_tugas = isset($jadwal->jumlah_tugas) && $jadwal->jumlah_tugas > 0 ? (int)$jadwal->jumlah_tugas : 4;
                        $jumlah_uh    = isset($jadwal->jumlah_uh)    && $jadwal->jumlah_uh    > 0 ? (int)$jadwal->jumlah_uh    : 2;
                    ?>
                    <thead>
                        <tr class="row-label-group">
                            <th colspan="3" class="bg-white"></th>
                            <th colspan="<?= $jumlah_tugas ?>" class="bg-primary text-white text-center opacity-75" id="th-group-tugas">Tugas (<?= $bobot_tugas ?>%)</th>
                            <th colspan="<?= $jumlah_uh ?>" class="bg-success text-white text-center opacity-75" id="th-group-uh">UH (<?= $bobot_uh ?>%)</th>
                            <th colspan="2" class="bg-info text-white text-center opacity-75" id="th-group-ujian">Ujian (<?= $bobot_ujian ?>%)</th>
                            <th class="bg-warning text-white text-center opacity-75" id="th-group-sikap">Sikap (<span id="display-bobot-sikap"><?= isset($jadwal->bobot_sikap) ? $jadwal->bobot_sikap : 0 ?></span>%)</th>
                            <th rowspan="2" class="attendance-reference-header text-center align-middle" style="min-width: 85px;" title="Referensi nilai sikap; tidak termasuk bobot nilai">Kehadiran<br><small class="fw-normal">(Info)</small></th>
                            <th rowspan="2" class="previous-grade-reference-header text-center align-middle" title="Referensi nilai akhir rapor semester sebelumnya; tidak termasuk bobot nilai">
                                Nilai<br>Sebelumnya<br><small class="fw-normal"><?= html_escape($semester_sebelumnya_label ?: 'Belum ada arsip') ?></small>
                            </th>
                            <th colspan="3" class="bg-dark text-white text-center opacity-75">Rekap Report</th>
                            <th class="bg-secondary text-white text-center opacity-75" style="border-left: 2px solid white;">Capaian Pembelajaran</th>
                        </tr>
                        <tr>
                            <th class="align-middle text-center" style="min-width: 40px;">#</th>
                            <th class="text-start align-middle" style="min-width: 250px;">Siswa / Identitas</th>
                            <th class="align-middle text-center" style="min-width: 45px;">L/P</th>
                            
                            <?php for($i=1; $i<=15; $i++): ?>
                            <th class="text-center bg-primary bg-opacity-10 th-tugas" style="min-width: 55px; padding-bottom: 8px !important;" data-tugas-index="<?= $i ?>">
                                T<?= $i ?>
                                <div class="mt-1"><input type="checkbox" class="col-check" data-col="tugas<?= $i ?>" checked title="Gunakan T<?= $i ?>"></div>
                            </th>
                            <?php endfor; ?>
                            
                            <th class="text-center bg-success bg-opacity-10 th-uh" style="min-width: 55px; padding-bottom: 8px !important;" data-uh-index="1">
                                H1
                                <div class="mt-1"><input type="checkbox" class="col-check" data-col="uh1" checked title="Gunakan H1"></div>
                            </th>
                            <th class="text-center bg-success bg-opacity-10 th-uh" style="min-width: 55px; padding-bottom: 8px !important;" data-uh-index="2">
                                H2
                                <div class="mt-1"><input type="checkbox" class="col-check" data-col="uh2" checked title="Gunakan H2"></div>
                            </th>
                            
                            <th class="text-center bg-info bg-opacity-10" style="min-width: 65px;">UTS</th>
                            <th class="text-center bg-info bg-opacity-10" style="min-width: 65px;">UAS</th>
                            
                            <th class="text-center bg-warning bg-opacity-10" style="min-width: 65px;">SIKAP</th>
                            
                            <th class="text-center bg-secondary bg-opacity-10 fw-bold" style="min-width: 65px; color: #475569;">HARIAN</th>
                            <th class="text-center bg-info bg-opacity-10 fw-bold" style="min-width: 70px; color: #0891b2;">R. UTS</th>
                            <th class="text-center bg-warning bg-opacity-25 fw-bold" style="min-width: 85px; color: #92400e;">AKHIR</th>
                            
                            <th class="bg-light fw-bold text-center px-3" style="min-width: 320px; color: var(--p-gray);">Deskripsi / Predikat</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($siswa as $s): ?>
                                <tr>
                                    <?php 
                                        // Auto Kalkulasi Rekomendasi Sikap
                                        $base_sikap = 85; // Nilai dasar (Baik)
                                        $poin_prestasi = isset($s['total_prestasi']) ? $s['total_prestasi'] * 3 : 0; // +3 tiap prestasi
                                        $poin_pelanggaran = isset($s['total_pelanggaran']) ? $s['total_pelanggaran'] * 3 : 0; // -3 tiap pelanggaran
                                        
                                        $rekomendasi_sikap = $base_sikap + $poin_prestasi - $poin_pelanggaran;
                                        if ($rekomendasi_sikap > 100) $rekomendasi_sikap = 100;
                                        if ($rekomendasi_sikap < 60) $rekomendasi_sikap = 60; // Batas bawah
                                    ?>
                                    <td class="text-center align-middle text-muted fw-bold"><?= $no++ ?></td>
                                    <td class="align-middle">
                                        <div class="siswa-info p-1 rounded-3 transition-all" style="cursor: pointer;" onmouseenter="hoverKedisiplinan(this, '<?= $s['nim'] ?>', '<?= htmlspecialchars(addslashes($s['nama'])) ?>', <?= $rekomendasi_sikap ?>)" onmouseleave="leaveKedisiplinan()">
                                            <?php if (!empty($s['foto']) && file_exists(FCPATH . 'assets/foto_siswa/' . $s['foto'])): ?>
                                                    <img src="<?= base_url('assets/foto_siswa/' . $s['foto']) ?>" class="siswa-avatar view-photo" 
                                                         data-nama="<?= $s['nama'] ?>" data-foto="<?= base_url('assets/foto_siswa/' . $s['foto']) ?>" style="cursor: zoom-in;" onclick="event.stopPropagation();">
                                            <?php else: ?>
                                                    <div class="siswa-initial"><?= strtoupper(substr($s['nama'], 0, 1)) ?></div>
                                            <?php endif; ?>
                                            <div class="text-truncate" style="max-width: 180px;">
                                                <div class="d-flex align-items-center gap-1">
                                                    <div class="fw-bold text-dark small mb-0 text-truncate flex-grow-1"><?= htmlspecialchars($s['nama']) ?></div>
                                                    <?php if (!empty($show_ranking_paralel) && $s['ranking_paralel'] !== null): ?>
                                                        <span class="badge rounded-pill flex-shrink-0" style="font-size: 0.58rem; padding: 2px 4px; background: #dcfce7; color: #166534; border: 1px solid #86efac;"
                                                            title="Peringkat paralel berdasarkan rerata seluruh mapel <?= html_escape($semester_sebelumnya_label ?: 'semester lalu') ?> (rerata <?= number_format((float) $s['rerata_semester_sebelumnya_paralel'], 2) ?>): #<?= (int) $s['ranking_paralel'] ?> dari <?= (int) $ranking_paralel_eligible_count ?> siswa eligible">
                                                            P#<?= (int) $s['ranking_paralel'] ?>
                                                        </span>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="d-flex align-items-center gap-1">
                                                    <div class="text-muted smaller" style="font-size: 0.75rem;"><?= $s['nim'] ?></div>
                                                    
                                                    <?php if (isset($s['total_prestasi']) && $s['total_prestasi'] > 0): ?>
                                                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 ms-1" style="font-size: 0.6rem; padding: 2px 4px;">
                                                            <i class="bi bi-trophy-fill"></i> <?= $s['total_prestasi'] ?>
                                                        </span>
                                                    <?php endif; ?>
                                                    
                                                    <?php if (isset($s['total_pelanggaran']) && $s['total_pelanggaran'] > 0): ?>
                                                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 ms-1" style="font-size: 0.6rem; padding: 2px 4px;">
                                                            <i class="bi bi-exclamation-triangle-fill"></i> <?= $s['total_pelanggaran'] ?>
                                                        </span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center align-middle fw-bold text-muted"><?= $s['jk'] ?></td>

                                    <?php for($i=1; $i<=15; $i++): ?>
                                    <td class="p-1 align-middle"><input type="number" name="nilai[<?= $s['nim'] ?>][tugas<?= $i ?>]" class="input-nilai" value="<?= isset($s['tugas'.$i]) && $s['tugas'.$i] != 0 ? $s['tugas'.$i] : '' ?>" placeholder="-"></td>
                                    <?php endfor; ?>

                                    <td class="p-1 align-middle"><input type="number" name="nilai[<?= $s['nim'] ?>][uh1]" class="input-nilai" value="<?= $s['uh1'] != 0 ? $s['uh1'] : '' ?>" placeholder="-"></td>
                                    <td class="p-1 align-middle"><input type="number" name="nilai[<?= $s['nim'] ?>][uh2]" class="input-nilai" value="<?= $s['uh2'] != 0 ? $s['uh2'] : '' ?>" placeholder="-"></td>

                                    <td class="p-1 align-middle"><input type="number" name="nilai[<?= $s['nim'] ?>][uts]" class="input-nilai fw-bold text-primary" value="<?= $s['uts'] != 0 ? $s['uts'] : '' ?>" placeholder="-"></td>
                                    <td class="p-1 align-middle"><input type="number" name="nilai[<?= $s['nim'] ?>][uas]" class="input-nilai fw-bold text-primary" value="<?= $s['uas'] != 0 ? $s['uas'] : '' ?>" placeholder="-"></td>

                                    <?php 
                                        // Gunakan nilai sikap yang ada, jika belum ada (0) gunakan rekomendasi
                                        $nilai_sikap_tampil = $s['sikap'] != 0 ? $s['sikap'] : $rekomendasi_sikap;
                                    ?>
                                    <td class="p-1 align-middle" title="Rekomendasi sistem berdasarkan kedisiplinan: <?= $rekomendasi_sikap ?>">
                                        <input type="number" name="nilai[<?= $s['nim'] ?>][sikap]" class="input-nilai fw-bold text-warning" value="<?= $nilai_sikap_tampil ?>" placeholder="<?= $rekomendasi_sikap ?>" style="<?= $s['sikap'] == 0 ? 'background: #fffbeb; border-color: #fde68a;' : '' ?>">
                                    </td>

                                    <td class="text-center align-middle attendance-reference-cell">
                                        <?php if ($s['kehadiran_persen'] !== null): ?>
                                            <span class="attendance-percent-badge" title="Hadir <?= $s['kehadiran_hadir'] ?> dari <?= $s['kehadiran_total'] ?> pertemuan">
                                                <?= number_format((float) $s['kehadiran_persen'], 1) ?>%
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted" title="Belum ada data absensi">-</span>
                                        <?php endif; ?>
                                    </td>

                                    <td class="text-center align-middle previous-grade-reference-cell"
                                        title="Referensi saja; tidak masuk ke perhitungan nilai semester ini">
                                        <?php if ($s['nilai_semester_sebelumnya'] !== null): ?>
                                            <?= number_format((float) $s['nilai_semester_sebelumnya'], 0) ?>
                                        <?php else: ?>
                                            <span class="text-muted fw-normal">-</span>
                                        <?php endif; ?>
                                    </td>

                                    <td class="text-center align-middle bg-light bg-opacity-50">
                                        <?php
                                        // Kumpulkan nilai tugas aktif
                                        $val_tugas_php = [];
                                        for ($ti = 1; $ti <= $jumlah_tugas; $ti++) {
                                            $key = 'tugas' . $ti;
                                            $v = isset($s[$key]) ? (float)$s[$key] : 0;
                                            $val_tugas_php[] = $v;
                                        }
                                        $avg_tugas_php = count($val_tugas_php) > 0 ? array_sum($val_tugas_php) / count($val_tugas_php) : 0;

                                        // Kumpulkan nilai UH aktif
                                        $val_uh_php = [];
                                        for ($ui = 1; $ui <= $jumlah_uh; $ui++) {
                                            $key = 'uh' . $ui;
                                            $v = isset($s[$key]) ? (float)$s[$key] : 0;
                                            $val_uh_php[] = $v;
                                        }
                                        $avg_uh_php = count($val_uh_php) > 0 ? array_sum($val_uh_php) / count($val_uh_php) : 0;

                                        $uts_php = isset($s['uts']) ? (float)$s['uts'] : 0;
                                        $uas_php = isset($s['uas']) ? (float)$s['uas'] : 0;
                                        $avg_ujian_php = ($uts_php + $uas_php) / 2;

                                        $sikap_php = isset($s['sikap']) ? (float)$s['sikap'] : 0;
                                        $bobot_sikap = isset($jadwal->bobot_sikap) ? (int)$jadwal->bobot_sikap : 0;

                                        // Rata-rata harian (gabung tugas + uh)
                                        $avg_harian_php = ($avg_tugas_php + $avg_uh_php) / 2;

                                        // Nilai Rapor UTS = (avg_tugas * bobot_tugas + avg_uh * bobot_uh + uts * bobot_ujian + sikap * bobot_sikap) / 100
                                        $nr_uts_php = round(($avg_tugas_php * $bobot_tugas + $avg_uh_php * $bobot_uh + $uts_php * $bobot_ujian + $sikap_php * $bobot_sikap) / 100);

                                        // Nilai Akhir dengan bobot dinamis termasuk sikap
                                        $na_php = ($avg_tugas_php * $bobot_tugas + $avg_uh_php * $bobot_uh + $avg_ujian_php * $bobot_ujian + $sikap_php * $bobot_sikap) / 100;

                                        $na_class = '';
                                        if ($na_php >= max(85, $kkm))
                                            $na_class = 'final-score-high';
                                        elseif ($na_php >= $kkm)
                                            $na_class = 'final-score-med';
                                        elseif ($na_php > 0)
                                            $na_class = 'final-score-low';
                                        ?>
                                        <div class="progress-badge badge-harian" data-harian>
                                            <?= ($avg_harian_php > 0) ? number_format($avg_harian_php, 1) : '-' ?>
                                        </div>
                                    </td>
                                    <td class="text-center align-middle bg-info bg-opacity-5">
                                        <div class="progress-badge badge-uts-rp" data-uts-rp>
                                            <?= ($nr_uts_php > 0) ? number_format($nr_uts_php, 0) : '-' ?>
                                        </div>
                                    </td>
                                    <td class="text-center align-middle bg-warning bg-opacity-5">
                                        <div class="final-score-badge <?= $na_class ?>" data-na data-score="<?= $na_php > 0 ? number_format($na_php, 4, '.', '') : '' ?>">
                                            <?= ($na_php > 0) ? number_format($na_php, 1) : '<span class="text-muted fw-normal">-</span>' ?>
                                        </div>
                                    </td>
                                    
                                    <!-- Auto Generated Description -->
                                    <td class="align-middle px-3 border-start">
                                        <?php if ($na_php >= max(85, $kkm)): ?>
                                            <div class="deskripsi-text fw-medium small text-success">Sangat Baik dalam menguasai seluruh ruang lingkup materi dan indikator capaian kompetensi dasar.</div>
                                        <?php elseif ($na_php >= $kkm): ?>
                                            <div class="deskripsi-text fw-medium small text-dark">Baik dalam menguasai kompetensi yang diharapkan, namun masih perlu sedikit peningkatan fokus.</div>
                                        <?php elseif ($na_php > 0): ?>
                                            <div class="deskripsi-text fw-bold small text-danger"><i class="bi bi-exclamation-square-fill"></i> Memerlukan bimbingan lebih lanjut serta pendekatan Remedial untuk mencapai standar minimal KKM.</div>
                                        <?php else: ?>
                                            <div class="deskripsi-text fw-medium small text-muted fst-italic">Data capaian belum memadai.</div>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </form>
</div>

<!-- Modal SOP Guide -->
<div class="modal fade" id="modalSOP" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
            <div class="modal-header border-0 p-4" style="background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); color: white;">
                <div class="d-flex align-items-center">
                    <div class="bg-white bg-opacity-20 rounded-3 p-2 me-3">
                        <i class="bi bi-journal-check fs-4"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0">SOP Penilaian Akademik</h5>
                        <small class="text-white-50">Kriteria & Logika Pembobotan</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="row g-0">
                    <div class="col-md-5 border-end bg-light p-4">
                        <h6 class="fw-bold mb-3 text-primary">Pembobotan Nilai Akhir</h6>
                        <div class="d-flex flex-column gap-3">
                            <div class="p-3 bg-white rounded-4 shadow-sm">
                                <span class="badge bg-primary px-2 mb-2">30%</span>
                                <div class="small fw-bold">Rata-rata Tugas (1-4)</div>
                                <div class="smaller text-muted">Input 4 nilai untuk hasil tugas maksimal.</div>
                            </div>
                            <div class="p-3 bg-white rounded-4 shadow-sm">
                                <span class="badge bg-success px-2 mb-2">30%</span>
                                <div class="small fw-bold">Ulangan Harian (1-2)</div>
                                <div class="smaller text-muted">Diambil dari rata-rata 2 UH.</div>
                            </div>
                            <div class="p-3 bg-white rounded-4 shadow-sm">
                                <span class="badge bg-info px-2 mb-2">20%</span>
                                <div class="small fw-bold">UTS</div>
                                <div class="smaller text-muted">Porsi 1/5 dari nilai akhir.</div>
                            </div>
                            <div class="p-3 bg-white rounded-4 shadow-sm">
                                <span class="badge bg-dark px-2 mb-2">20%</span>
                                <div class="small fw-bold">UAS</div>
                                <div class="smaller text-muted">Porsi 1/5 dari nilai akhir.</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-7 p-4">
                        <h6 class="fw-bold mb-3 text-primary">Instruksi Penggunaan</h6>
                        <ol class="small text-muted ps-3">
                            <li class="mb-3"><b>Input Nilai:</b> Gunakan keyboard numeric. Tekan <code>Tab</code> untuk berpindah antarkolom dengan cepat.</li>
                            <li class="mb-3"><b>Rekap Report:</b> Sistem menghitung rata-rata murni dari kolom yang dipilih:<br>
                                • <span class="text-secondary fw-bold">HARIAN</span>: Rata-rata dari kolom Tugas & UH yang dicentang.<br>
                                • <span class="text-info fw-bold">R. UTS</span>: (Total Harian terpilih + UTS) / (Jumlah kolom + 1).<br>
                                • <span class="text-warning fw-bold">AKHIR</span>: (Total Harian terpilih + UTS + UAS) / (Jumlah kolom + 2).
                            </li>
                            <li class="mb-3"><b>Real-time Preview:</b> Semua rekap nilai akan terupdate otomatis saat anda mengetik angka.</li>
                            <li class="mb-3"><b>Simpan Berkala:</b> Klik tombol <b>Simpan Nilai</b> secara berkala untuk menghindari kehilangan data akibat session timeout.</li>
                            <li><b>Cetak Laporan:</b> Gunakan tombol <b>Print</b> untuk mengunduh rekap nilai dalam format cetak yang sudah dioptimalkan.</li>
                        </ol>
                        <div class="alert alert-warning rounded-4 small py-3 mt-4 border-0">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            Peringatan: Nilai yang diinput akan langsung masuk ke database laporan wali kelas dan rapor siswa.
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 bg-light text-center">
                <button type="button" class="btn btn-dark rounded-pill px-5 fw-bold" data-bs-dismiss="modal">Saya Mengerti</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Photo Preview -->
<div class="modal fade" id="modalPhoto" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
            <div class="modal-body text-center p-5">
                <img src="" id="photoPreview" class="img-fluid rounded-4 shadow-sm mb-4" style="max-height: 400px; width: 300px; object-fit: cover;">
                <h5 class="fw-bold text-dark mb-1" id="photoName"></h5>
                <p class="text-muted small">Potret Resmi Siswa</p>
                <button type="button" class="btn btn-light rounded-pill px-4 mt-3" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Setup Bobot -->
<div class="modal fade" id="modalSetupBobot" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
            <div class="modal-header border-0 p-4" style="background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); color: white;">
                <div class="d-flex align-items-center">
                    <div class="bg-white bg-opacity-20 rounded-3 p-2 me-3">
                        <i class="bi bi-sliders fs-4"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0">Konfigurasi Bobot Penilaian</h5>
                        <small class="text-white-50">Sesuaikan pembobotan & jumlah tugas</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-bold text-primary d-flex justify-content-between">
                            <span>Bobot Tugas (%)</span>
                            <span id="display_tugas" class="badge bg-primary">30%</span>
                        </label>
                        <input type="number" id="bobot_tugas" class="form-control form-control-lg border-primary" min="0" max="100" value="30" step="1">
                        <small class="text-muted d-block mt-1">Bobot untuk nilai rata-rata tugas/praktik</small>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-bold text-success d-flex justify-content-between">
                            <span>Bobot Ulangan Harian (%)</span>
                            <span id="display_uh" class="badge bg-success">30%</span>
                        </label>
                        <input type="number" id="bobot_uh" class="form-control form-control-lg border-success" min="0" max="100" value="30" step="1">
                        <small class="text-muted d-block mt-1">Bobot untuk nilai rata-rata UH</small>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-bold text-info d-flex justify-content-between">
                            <span>Bobot Ujian Semester (%)</span>
                            <span id="display_ujian" class="badge bg-info">40%</span>
                        </label>
                        <input type="number" id="bobot_ujian" class="form-control form-control-lg border-info" min="0" max="100" value="40" step="1">
                        <small class="text-muted d-block mt-1">Bobot untuk nilai rata-rata UTS + UAS</small>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-bold text-warning d-flex justify-content-between">
                            <span>Bobot Sikap/Attitude (%)</span>
                            <span id="display_sikap" class="badge bg-warning">0%</span>
                        </label>
                        <input type="number" id="bobot_sikap" class="form-control form-control-lg border-warning" min="0" max="100" value="0" step="1">
                        <small class="text-muted d-block mt-1">Bobot untuk nilai sikap (opsional, default 0%)</small>
                    </div>
                </div>

                <div class="alert alert-light border-2 rounded-4 p-3 my-4" id="bobotAlert" style="border-color: #10b981;">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-dark">Total Bobot:</span>
                        <span id="bobotTotal" class="badge bg-success fs-6">Total: 100%</span>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-6">
                        <label class="form-label fw-bold">Jumlah Tugas Aktif</label>
                        <select id="jumlah_tugas" class="form-select form-select-sm">
                            <?php for($i=1; $i<=15; $i++): ?>
                                <option value="<?= $i ?>" <?= $i == 4 ? 'selected' : '' ?>><?= $i ?> Tugas</option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-bold">Jumlah UH Aktif</label>
                        <select id="jumlah_uh" class="form-select form-select-sm">
                            <option value="1">1 UH</option>
                            <option value="2" selected>2 UH</option>
                        </select>
                    </div>
                </div>

                <div class="mt-4 p-3 rounded-4 border border-warning-subtle bg-warning bg-opacity-10">
                    <label for="kkm_input" class="form-label fw-bold text-dark mb-1">KKM Kelas Ini</label>
                    <div class="input-group input-group-lg">
                        <input type="number" id="kkm_input" class="form-control border-warning" min="0" max="100" step="1" value="<?= $kkm ?>">
                        <span class="input-group-text bg-warning fw-bold">KKM</span>
                    </div>
                    <small class="text-muted">Disimpan khusus untuk jadwal/mapel ini dan dipakai untuk status tuntas serta deskripsi remedial.</small>
                </div>

                <div class="alert alert-info rounded-4 small py-3 mt-4 border-0">
                    <i class="bi bi-info-circle-fill me-2"></i>
                    <strong>Catatan:</strong> Perubahan konfigurasi akan mempengaruhi perhitungan nilai akhir semua siswa di kelas ini. Pastikan untuk menyimpan setelah perubahan.
                </div>
            </div>
            <div class="modal-footer border-0 p-4 bg-light">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                <button type="button" id="btnSimpanBobot" class="btn btn-primary rounded-pill px-4 fw-bold">
                    <i class="bi bi-check-circle me-2"></i> Simpan Konfigurasi
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        // ========== INISIALISASI VARIABEL GLOBAL ==========
        let bobotConfig = { bobot_tugas: 30, bobot_uh: 30, bobot_ujian: 40, bobot_sikap: 0, jumlah_tugas: 4, jumlah_uh: 2, kkm: <?= $kkm ?> };
        let kkm = <?= $kkm ?>;

        // ========== LOAD COLUMN SELECTION STATE ==========
        $('.col-check').each(function() {
            let col = $(this).data('col');
            let saved = localStorage.getItem('sasti_rekap_col_' + col);
            if (saved !== null) {
                $(this).prop('checked', saved === 'true');
            }
        });
        updateReportLinks();

        // Photo Zoom Handler
        $('.view-photo').click(function () {
            $('#photoPreview').attr('src', $(this).data('foto'));
            $('#photoName').text($(this).data('nama'));
            $('#modalPhoto').modal('show');
        });

        function updateSSPSummary() {
            let totalNilai = 0;
            let jumlahNilai = 0;
            let jumlahNilai90 = 0;

            $('table tbody tr').each(function() {
                let nilaiAkhir = parseFloat($(this).find('[data-na]').attr('data-score'));
                if (!Number.isFinite(nilaiAkhir) || nilaiAkhir <= 0) return;

                totalNilai += nilaiAkhir;
                jumlahNilai++;
                if (nilaiAkhir >= 90) jumlahNilai90++;
            });

            let rerataKelas = jumlahNilai ? totalNilai / jumlahNilai : 0;
            let memenuhiRerata = jumlahNilai > 0 && rerataKelas >= 83;
            let memenuhiJumlahNilai90 = jumlahNilai90 >= 10;
            let statusSiap = jumlahNilai > 0;

            $('#ssp-class-average').text(
                statusSiap
                    ? rerataKelas.toLocaleString('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 1 })
                    : '-'
            );
            $('#ssp-score-coverage').text('Nilai terisi: ' + jumlahNilai + ' dari <?= count($siswa) ?> siswa');
            $('#ssp-score-90-count').text(jumlahNilai90);

            function setSSPBadge(selector, passed, ready, passedText) {
                $(selector)
                    .removeClass('bg-success bg-warning bg-secondary text-dark')
                    .addClass(!ready ? 'bg-secondary' : (passed ? 'bg-success' : 'bg-warning text-dark'))
                    .text(!ready ? 'Menunggu nilai' : (passed ? passedText : 'Belum memenuhi'));
            }

            setSSPBadge('#ssp-average-result', memenuhiRerata, statusSiap, 'Rerata memenuhi');
            setSSPBadge('#ssp-count-result', memenuhiJumlahNilai90, statusSiap, 'Jumlah memenuhi');
            setSSPBadge(
                '#ssp-overall-result',
                memenuhiRerata && memenuhiJumlahNilai90,
                statusSiap,
                'Memenuhi SSP'
            );
        }
        updateSSPSummary();

        // Focus styling
        $('.input-nilai').on('focus', function() {
            $(this).parent().parent().addClass('bg-primary bg-opacity-5');
        }).on('blur', function() {
            $(this).parent().parent().removeClass('bg-primary bg-opacity-5');
        });

        // 1. Matikan Reload saat Enter & Pindah Kolom Otomatis
        $('.input-nilai').on('keydown', function(e) {
            if (e.which === 13) {
                e.preventDefault();
                let inputs = $('.input-nilai');
                let index = inputs.index(this);
                if (index < inputs.length - 1) {
                    inputs.eq(index + 1).focus().select();
                }
            }
        });

        // 2. Pembaharuan Nilai Akhir & Auto-Deskripsi Lanjutan (Real-time)
        function updateSatuBaris(row) {
            let uts = parseFloat(row.find('input[name*="[uts]"]').val()) || 0;
            let uas = parseFloat(row.find('input[name*="[uas]"]').val()) || 0;
            let sikap = parseFloat(row.find('input[name*="[sikap]"]').val()) || 0;

            // Ambil nilai tugas berdasarkan jumlah_tugas aktif
            let val_tugas = [];
            for (let i = 1; i <= bobotConfig.jumlah_tugas; i++) {
                val_tugas.push(parseFloat(row.find('input[name*="[tugas' + i + ']"]').val()) || 0);
            }
            
            // Ambil nilai UH berdasarkan jumlah_uh aktif
            let val_uh = [];
            for (let i = 1; i <= bobotConfig.jumlah_uh; i++) {
                val_uh.push(parseFloat(row.find('input[name*="[uh' + i + ']"]').val()) || 0);
            }

            let avg_tugas = val_tugas.length > 0 ? val_tugas.reduce((a, b) => a + b) / val_tugas.length : 0;
            let avg_uh    = val_uh.length    > 0 ? val_uh.reduce((a, b) => a + b)    / val_uh.length    : 0;
            let avg_ujian = (uts + uas) / 2;

            // Rata-rata harian = (avg_tugas + avg_uh) / 2
            let avg_harian = (avg_tugas + avg_uh) / 2;

            // NILAI AKHIR — pakai bobot persen yang sesungguhnya termasuk sikap
            // na = (avg_tugas × bobot_tugas% + avg_uh × bobot_uh% + avg_ujian × bobot_ujian% + sikap × bobot_sikap%) / 100
            let na = (avg_tugas * bobotConfig.bobot_tugas
                    + avg_uh    * bobotConfig.bobot_uh
                    + avg_ujian * bobotConfig.bobot_ujian
                    + sikap     * bobotConfig.bobot_sikap) / 100;

            // R. UTS = bobot dengan UTS saja (belum ada UAS) termasuk sikap
            let nr_uts = Math.round(
                (avg_tugas * bobotConfig.bobot_tugas
                + avg_uh   * bobotConfig.bobot_uh
                + uts      * bobotConfig.bobot_ujian
                + sikap    * bobotConfig.bobot_sikap) / 100
            );

            // Sumber Deskripsi (UTS atau AKHIR)
            let descSource = $('.desc-source-toggle:checked').val();
            let scoreForDesc = (descSource === 'uts') ? nr_uts : na;

            // Pengolahan Kalimat Topik
            let topik = $('#topikPembelajaran').val().trim();
            let teksTopik = topik !== '' ? ' pada materi ' + topik : ' pada pembelajaran terkait';

            // Elemen yang diubah
            let badgeHarian = row.find('[data-harian]');
            let badgeUTS = row.find('[data-uts-rp]');
            let badgeNA = row.find('[data-na]');
            let desc = row.find('.deskripsi-text');
            badgeNA.attr('data-score', na > 0 ? na : '');

            // Update Harian & UTS RP
            badgeHarian.text(avg_harian > 0 ? avg_harian.toLocaleString('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 1 }) : '-');
            badgeUTS.text(nr_uts > 0 ? nr_uts.toLocaleString('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: 0 }) : '-');

            if (scoreForDesc > 0) {
                badgeNA.text(na > 0 ? na.toLocaleString('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 1 }) : '-');
                badgeNA.removeClass('final-score-high final-score-med final-score-low');

                if (na >= Math.max(85, kkm)) badgeNA.addClass('final-score-high');
                else if (na >= kkm) badgeNA.addClass('final-score-med');
                else if (na > 0) badgeNA.addClass('final-score-low');

                if (scoreForDesc >= Math.max(85, kkm)) {
                    desc.attr('class', 'deskripsi-text fw-medium small text-success').text('Sangat Baik secara keseluruhan, utamanya dalam menguasai' + teksTopik + '.');
                } else if (scoreForDesc >= kkm) {
                    desc.attr('class', 'deskripsi-text fw-medium small text-dark').text('Menunjukkan pemahaman yang Baik secara umum, tetapi masih memerlukan sedikit ketelitian' + teksTopik + '.');
                } else {
                    desc.attr('class', 'deskripsi-text fw-bold small text-danger').html('<i class="bi bi-exclamation-square-fill"></i> Perlu bimbingan dan pendampingan khusus (Remedial)' + teksTopik + '.');
                }
            } else {
                badgeNA.html('<span class="text-muted fw-normal">-</span>');
                badgeNA.removeClass('final-score-high final-score-med final-score-low');
                desc.attr('class', 'deskripsi-text fw-medium small text-muted fst-italic').text('Data capaian belum memadai.');
            }
            updateSSPSummary();
        }

        function updateReportLinks() {
            let cols = [];
            $('.col-check:checked').each(function() {
                cols.push($(this).data('col'));
            });
            let colString = cols.join(',');
            let descSource = $('.desc-source-toggle:checked').val();
            
            let printUrl = "<?= base_url('akademik/print_hasil_nilai/' . $info['id']) ?>?cols=" + colString + "&source=" + descSource;
            let excelUrl = "<?= base_url('akademik/export_excel_nilai/' . $info['id']) ?>?cols=" + colString + "&source=" + descSource;
            
            $('#btn-print-nilai').attr('href', printUrl);
            $('#btn-excel-nilai').attr('href', excelUrl);
        }

        // Listener pada Input Angka
        $('.input-nilai').on('input', function() {
            updateSatuBaris($(this).closest('tr'));
        });

        // Listener saat Checkbox Kolom di-toggle
        $('.col-check').on('change', function() {
            let col = $(this).data('col');
            localStorage.setItem('sasti_rekap_col_' + col, $(this).is(':checked'));
            updateReportLinks();
            
            $('table tbody tr').each(function() {
                updateSatuBaris($(this));
            });
        });

        $('.desc-source-toggle').on('change', function() {
            localStorage.setItem('sasti_rekap_desc_source', $(this).val());
            updateReportLinks();
            $('table tbody tr').each(function() {
                updateSatuBaris($(this));
            });
        });

        // Load Prefs
        let savedSource = localStorage.getItem('sasti_rekap_desc_source');
        if (savedSource) {
            $('.desc-source-toggle[value="' + savedSource + '"]').prop('checked', true);
        }

        // Listener saat Kolom Topik diketik (Update Serentak)
        $('#topikPembelajaran').on('input', function() {
            $('table tbody tr').each(function() {
                updateSatuBaris($(this));
            });
        });

        // Trigger inisialisasi pada saat memuat halaman
        $('table tbody tr').each(function() {
            updateSatuBaris($(this));
        });

        // 3. Toggle Show/Hide Header Logic
        $('#btn-toggle-header').click(function() {
            $('.pengguna-body').toggleClass('header-collapsed');
            
            let isCollapsed = $('.pengguna-body').hasClass('header-collapsed');
            let icon = isCollapsed ? 'bi-chevron-down' : 'bi-chevron-up';
            let text = isCollapsed ? 'BUKA PANEL' : 'TUTUP PANEL';
            
            $(this).find('i').attr('class', 'bi ' + icon + ' me-1');
            $(this).find('span').text(text);
        });

        // ========== SETUP BOBOT MODAL FUNCTIONS ==========
        function loadBobotConfig() {
            let jadwalId = <?= isset($jadwal->id) ? $jadwal->id : 0 ?>;
            fetch('<?= base_url('akademik/get_bobot_jadwal/') ?>' + jadwalId)
                .then(r => r.json())
                .then(data => {
                    if (data.status) {
                        bobotConfig = data.data;
                        kkm = parseInt(bobotConfig.kkm, 10) || 0;
                        $('#kkm_input').val(kkm);
                        $('#bobot_tugas').val(bobotConfig.bobot_tugas);
                        $('#bobot_uh').val(bobotConfig.bobot_uh);
                        $('#bobot_ujian').val(bobotConfig.bobot_ujian);
                        $('#bobot_sikap').val(bobotConfig.bobot_sikap);
                        $('#jumlah_tugas').val(bobotConfig.jumlah_tugas);
                        $('#jumlah_uh').val(bobotConfig.jumlah_uh);
                        updateBobotDisplay();
                        updateHeaderBobot();
                        updateTableColumns();
                        // Hitung ulang semua baris dengan bobot dari server
                        $('table tbody tr').each(function() {
                            updateSatuBaris($(this));
                        });
                    }
                });
        }

        function updateBobotDisplay() {
            let tugas = parseInt($('#bobot_tugas').val()) || 0;
            let uh = parseInt($('#bobot_uh').val()) || 0;
            let ujian = parseInt($('#bobot_ujian').val()) || 0;
            let sikap = parseInt($('#bobot_sikap').val()) || 0;
            let total = tugas + uh + ujian + sikap;

            // Update badges
            $('#display_tugas').text(tugas + '%');
            $('#display_uh').text(uh + '%');
            $('#display_ujian').text(ujian + '%');
            $('#display_sikap').text(sikap + '%');

            // Update total display
            let color = total === 100 ? 'bg-success' : 'bg-danger';
            let icon = total === 100 ? '✓' : '⚠';
            $('#bobotTotal').attr('class', 'badge ' + color + ' fs-6').text('Total: ' + total + '% ' + icon);
            
            // Update alert border color
            let borderColor = total === 100 ? 'border-success' : 'border-danger';
            $('#bobotAlert').attr('class', 'alert alert-light border-2 rounded-4 p-3 my-4 ' + borderColor);
        }

        // Update label persentase di header tabel setelah bobot berubah
        function updateHeaderBobot() {
            let tugas = bobotConfig.bobot_tugas;
            let uh    = bobotConfig.bobot_uh;
            let ujian = bobotConfig.bobot_ujian;
            let sikap = bobotConfig.bobot_sikap;
            $('#th-group-tugas').text('Tugas (' + tugas + '%)');
            $('#th-group-uh').text('UH (' + uh + '%)');
            $('#th-group-ujian').text('Ujian (' + ujian + '%)');
            $('#display-bobot-sikap').text(sikap);
        }

        function autoCalcBobotUjian() {
            let tugas = parseInt($('#bobot_tugas').val()) || 0;
            let uh = parseInt($('#bobot_uh').val()) || 0;
            let sikap = parseInt($('#bobot_sikap').val()) || 0;
            let ujian = 100 - tugas - uh - sikap;
            
            // Pastikan tidak negatif
            if (ujian < 0) ujian = 0;
            if (ujian > 100) ujian = 100;
            
            $('#bobot_ujian').val(ujian);
            updateBobotDisplay();
        }

        function updateTableColumns() {
            let jumlahTugas = parseInt($('#jumlah_tugas').val());
            let jumlahUH = parseInt($('#jumlah_uh').val());

            // Update colspan header grup
            $('#th-group-tugas').attr('colspan', jumlahTugas);
            $('#th-group-uh').attr('colspan', jumlahUH);

            // Hide/show kolom tugas (T1-T4) berdasarkan index
            $('th.th-tugas').each(function() {
                let idx = parseInt($(this).data('tugas-index'));
                let colSelector = 'input[name*="[tugas' + idx + ']"]';
                if (idx > jumlahTugas) {
                    $(this).hide();
                    $('td').has($(colSelector)).hide();
                } else {
                    $(this).show();
                    $('td').has($(colSelector)).show();
                }
            });

            // Hide/show kolom UH (H1-H2) berdasarkan index
            $('th.th-uh').each(function() {
                let idx = parseInt($(this).data('uh-index'));
                let colSelector = 'input[name*="[uh' + idx + ']"]';
                if (idx > jumlahUH) {
                    $(this).hide();
                    $('td').has($(colSelector)).hide();
                } else {
                    $(this).show();
                    $('td').has($(colSelector)).show();
                }
            });

            // Update bobotConfig jumlah
            bobotConfig.jumlah_tugas = jumlahTugas;
            bobotConfig.jumlah_uh    = jumlahUH;
        }

        $('#bobot_tugas, #bobot_uh, #bobot_sikap').on('input', function() {
            autoCalcBobotUjian();
        });

        $('#bobot_ujian').on('input', function() {
            updateBobotDisplay();
        });

        $('#jumlah_tugas, #jumlah_uh').on('change', function() {
            updateTableColumns();
        });

        $('#btnSimpanBobot').click(function() {
            let tugas = parseInt($('#bobot_tugas').val()) || 0;
            let uh = parseInt($('#bobot_uh').val()) || 0;
            let ujian = parseInt($('#bobot_ujian').val()) || 0;
            let sikap = parseInt($('#bobot_sikap').val()) || 0;
            let total = tugas + uh + ujian + sikap;

            // Validasi
            if (total !== 100) {
                alert('⚠️ Total bobot harus = 100%! Saat ini: ' + total + '%');
                return;
            }

            if (tugas < 0 || uh < 0 || ujian < 0 || sikap < 0) {
                alert('⚠️ Bobot tidak boleh negatif!');
                return;
            }

            let jadwalId = <?= isset($jadwal->id) ? $jadwal->id : 0 ?>;
            let formData = new FormData();
            formData.append('jadwal_id', jadwalId);
            formData.append('bobot_tugas', tugas);
            formData.append('bobot_uh', uh);
            formData.append('bobot_ujian', ujian);
            formData.append('bobot_sikap', sikap);
            formData.append('jumlah_tugas', $('#jumlah_tugas').val());
            formData.append('jumlah_uh', $('#jumlah_uh').val());
            formData.append('kkm', $('#kkm_input').val());

            fetch('<?= base_url('akademik/simpan_bobot_jadwal') ?>', {
                method: 'POST',
                body: formData
            })
                .then(r => r.json())
                .then(data => {
                    if (data.status) {
                        alert('✅ Konfigurasi bobot berhasil disimpan!');
                        kkm = parseInt($('#kkm_input').val(), 10) || 0;
                        bobotConfig.kkm = kkm;
                        $('table tbody tr').each(function() { updateSatuBaris($(this)); });
                        bootstrap.Modal.getInstance(document.getElementById('modalSetupBobot')).hide();
                        loadBobotConfig();
                        // Recalculate all rows dengan bobot baru
                        $('table tbody tr').each(function() {
                            updateSatuBaris($(this));
                        });
                    } else {
                        alert('❌ Error: ' + data.message);
                    }
                })
                .catch(err => {
                    alert('❌ Gagal menyimpan: ' + err.message);
                });
        });

        // Load bobot saat halaman dibuka
        loadBobotConfig();
    });

    let hoverTimer;
    let currentHoverNim = null;

    function hoverKedisiplinan(element, nim, nama, rekomendasi) {
        clearTimeout(hoverTimer);
        
        hoverTimer = setTimeout(() => {
            if(currentHoverNim === nim) return; // already showing
            
            currentHoverNim = nim;
            let rect = element.getBoundingClientRect();
            let tooltip = document.getElementById('kedisiplinanTooltip');
            
            document.getElementById('kt_nama').innerText = nama;
            document.getElementById('kt_rekomendasi').innerText = rekomendasi;
            document.getElementById('kt_content').innerHTML = '<div class="text-center py-3"><div class="spinner-border spinner-border-sm text-primary" role="status"></div></div>';
            
            tooltip.classList.remove('d-none');
            
            // Adjust position so it fits on screen
            let topPos = window.scrollY + rect.bottom + 5;
            let leftPos = window.scrollX + rect.left;
            
            tooltip.style.top = topPos + 'px';
            tooltip.style.left = leftPos + 'px';
            
            // Fetch data
            $.post('<?= base_url("akademik/ajax_detail_kedisiplinan") ?>', {nim: nim}, function(res) {
                if(res.status) {
                    let html = '';
                    if(res.prestasi.length > 0) {
                        html += '<div class="fw-bold text-success mb-1 border-bottom pb-1"><i class="bi bi-trophy"></i> Prestasi Tercatat</div><ul class="list-unstyled mb-2 ps-2">';
                        res.prestasi.forEach(p => {
                            let text = p.keterangan || p.reward_nama || 'Prestasi';
                            html += `<li class="mb-1">✅ ${text} <small class="text-muted">(${p.reward_tgl})</small></li>`;
                        });
                        html += '</ul>';
                    }
                    
                    if(res.pelanggaran.length > 0) {
                        html += '<div class="fw-bold text-danger mb-1 border-bottom pb-1"><i class="bi bi-exclamation-triangle"></i> Pelanggaran Tercatat</div><ul class="list-unstyled mb-0 ps-2">';
                        res.pelanggaran.forEach(p => {
                            let text = p.pelanggaran_nama || 'Pelanggaran';
                            html += `<li class="mb-1">❌ ${text} <span class="badge bg-danger ms-1">-${p.pelanggaran_point} Poin</span> <br><small class="text-muted">${p.pelanggaran_tgl}</small></li>`;
                        });
                        html += '</ul>';
                    }
                    
                    if(res.prestasi.length == 0 && res.pelanggaran.length == 0) {
                        html = '<div class="text-muted text-center py-2">Belum ada catatan kedisiplinan atau prestasi.</div>';
                    }
                    
                    document.getElementById('kt_content').innerHTML = html;
                }
            }, 'json');
            
        }, 300); // 300ms hover delay
    }

    function leaveKedisiplinan() {
        clearTimeout(hoverTimer);
        setTimeout(() => {
            let tooltip = document.getElementById('kedisiplinanTooltip');
            if(!tooltip.matches(':hover')) {
                tooltip.classList.add('d-none');
                currentHoverNim = null;
            }
        }, 300);
    }
</script>

<!-- Tooltip Custom Kedisiplinan -->
<div id="kedisiplinanTooltip" class="card shadow border border-secondary d-none" style="position: absolute; z-index: 9999; width: 350px; background: white;" onmouseleave="this.classList.add('d-none'); currentHoverNim = null;">
    <div class="card-header bg-dark text-white p-2 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 text-truncate" id="kt_nama" style="max-width: 300px;">Nama Siswa</h6>
    </div>
    <div class="card-body p-2" style="max-height: 350px; overflow-y: auto; font-size: 0.85rem;">
        <div class="alert alert-warning p-2 mb-2 text-dark shadow-sm" style="background-color: #fffbeb; border-color: #fde68a;">
            Rekomendasi nilai Sikap yang diberikan Sistem adalah <strong id="kt_rekomendasi" class="fs-6">XX</strong>
        </div>
        <div id="kt_content" class="px-1">
            <div class="text-center py-3"><div class="spinner-border spinner-border-sm text-primary" role="status"></div></div>
        </div>
    </div>
</div>
