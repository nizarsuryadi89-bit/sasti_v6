<style>
    .portofolio-container {
        padding: 1rem;
        width: 100%;
        font-family: 'Inter', sans-serif;
    }

    .stat-card {
        background: white;
        border-radius: 16px;
        border: 1px solid #f1f5f9;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        transition: 0.2s;
    }
    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
    }
    .main-card {
        background: white;
        border-radius: 16px;
        border: 1px solid #f1f5f9;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        margin-bottom: 1.5rem;
        overflow: hidden;
    }
    .table thead th {
        background-color: #f8fafc;
        color: #475569;
        font-weight: 700;
        border-bottom: 2px solid #f1f5f9;
        padding: 0.75rem 0.5rem;
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        white-space: nowrap;
    }
    .table tbody td {
        padding: 0.6rem 0.5rem;
        vertical-align: middle;
        font-size: 0.85rem;
        border-color: #f1f5f9;
    }
    .badge-uncompleted {
        background-color: #fff1f2;
        color: #e11d48;
        border: 1px solid #fecdd3;
        font-size: 0.65rem;
        font-weight: 700;
    }
    .badge-completed {
        background-color: #f0fdf4;
        color: #16a34a;
        border: 1px solid #dcfce7;
        font-size: 0.65rem;
        font-weight: 700;
    }
    .badge-score {
        font-size: 0.7rem;
        font-weight: 800;
    }
    .filter-btn {
        border-radius: 10px;
        padding: 0.4rem 1rem;
        font-weight: 600;
        font-size: 0.8rem;
        transition: 0.2s;
    }
    .filter-btn.active {
        background-color: #4f46e5;
        color: white;
        border-color: #4f46e5;
        box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.3);
    }
</style>

<div class="portofolio-container">
    <!-- Header -->
    <?php
    $actions = '<a href="' . base_url('akademik') . '" class="btn btn-outline-light shadow-sm fw-bold">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Akademik
    </a>';

    $title_html = '<i class="bi bi-briefcase-fill me-2"></i> Portofolio & Ketuntasan Tugas Kelas';
    $subtitle_html = '<i class="bi bi-info-circle-fill me-1"></i> Matriks pemantauan tugas, kuis, dan kelengkapan nilai siswa - <strong>' . htmlspecialchars($jadwal->nama_mapel) . ' (' . htmlspecialchars($jadwal->rombel_nama) . ')</strong>';

    $this->load->view('components/header', [
        'title' => $title_html,
        'subtitle' => $subtitle_html,
        'actions' => $actions
    ]);
    ?>

    <!-- Quick Stats -->
    <div class="row g-3 mb-3">
        <!-- Total Siswa -->
        <div class="col-12 col-md-4">
            <div class="stat-card p-3 d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted extra-small fw-bold uppercase d-block mb-1">SISWA AKTIF</span>
                    <h5 class="fw-bold mb-0"><?= count($siswa) ?> <small class="text-muted fw-normal" style="font-size: 0.7rem;">Orang</small></h5>
                </div>
                <div class="bg-primary bg-opacity-10 p-2 rounded-3 text-primary">
                    <i class="bi bi-people-fill fs-5"></i>
                </div>
            </div>
        </div>

        <!-- Total Kuis -->
        <div class="col-6 col-md-4">
            <div class="stat-card p-3 d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted extra-small fw-bold uppercase d-block mb-1">KUIS AKTIF</span>
                    <h5 class="fw-bold mb-0"><?= count($kuis) ?> <small class="text-muted fw-normal" style="font-size: 0.7rem;">Quizzes</small></h5>
                </div>
                <div class="bg-danger bg-opacity-10 p-2 rounded-3 text-danger">
                    <i class="bi bi-lightning-charge-fill fs-5"></i>
                </div>
            </div>
        </div>

        <!-- Total Materi -->
        <div class="col-6 col-md-4">
            <div class="stat-card p-3 d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted extra-small fw-bold uppercase d-block mb-1">MATERI/TUGAS</span>
                    <h5 class="fw-bold mb-0"><?= count($materi) ?> <small class="text-muted fw-normal" style="font-size: 0.7rem;">Files</small></h5>
                </div>
                <div class="bg-success bg-opacity-10 p-2 rounded-3 text-success">
                    <i class="bi bi-journal-text fs-5"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Search Controls -->
    <div class="main-card p-3 mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-stretch align-items-md-center gap-3">
            <div class="d-flex gap-2" id="filter-group">
                <button class="btn btn-outline-secondary filter-btn active" data-filter="all">Semua</button>
                <button class="btn btn-outline-secondary filter-btn text-danger" data-filter="incomplete">Belum Tuntas</button>
                <button class="btn btn-outline-secondary filter-btn text-success" data-filter="complete">Tuntas</button>
            </div>
            <div style="max-width: 300px;" class="w-100">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" id="siswa-search" class="form-control border-start-0" placeholder="Cari siswa...">
                </div>
            </div>
        </div>
    </div>

    <!-- Main Matriks Table -->
    <div class="main-card">
        <div class="card-header bg-white border-0 py-2 px-3 d-flex justify-content-between align-items-center border-bottom">
            <h6 class="mb-0 fw-bold"><i class="bi bi-grid-3x3-gap me-2 text-primary"></i>Matriks Ketuntasan</h6>
            <span class="badge bg-light text-dark border extra-small rounded-pill fw-bold">Sync: Realtime</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="matriks-table">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 40px;">No</th>
                            <th style="min-width: 180px;">Nama Siswa</th>
                            <!-- Kuis Columns -->
                            <?php foreach ($kuis as $k): ?>
                                <th class="text-center" style="min-width: 100px;">
                                    <div class="text-truncate mx-auto" style="max-width: 90px;" title="<?= htmlspecialchars($k->judul) ?>">
                                        ⚡ <?= htmlspecialchars($k->judul) ?>
                                    </div>
                                </th>
                            <?php endforeach; ?>
                            <!-- Tugas/Materi Columns -->
                            <?php foreach ($materi as $m): ?>
                                <th class="text-center" style="min-width: 100px;">
                                    <div class="text-truncate mx-auto" style="max-width: 90px;" title="<?= htmlspecialchars($m->judul) ?>">
                                        📝 <?= htmlspecialchars($m->judul) ?>
                                    </div>
                                </th>
                            <?php endforeach; ?>
                            <!-- Rekap Nilai Utama -->
                            <th class="text-center" style="background-color: #fefce8; color: #854d0e; min-width: 100px;">UH 1 / 2</th>
                            <th class="text-center" style="background-color: #fefce8; color: #854d0e; min-width: 120px;">Tugas 1-4</th>
                            <th class="text-center" style="background-color: #fefce8; color: #854d0e; min-width: 90px;">UTS/UAS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($siswa)): ?>
                            <?php $no = 1; foreach ($siswa as $s): ?>
                                <?php
                                $is_tuntas_semua = true;
                                $incomplete_count = 0;
                                
                                // Check if any quiz is uncompleted
                                foreach ($kuis as $k) {
                                    if (!isset($hasil_kuis[$s['nim']][$k->id])) {
                                        $is_tuntas_semua = false;
                                        $incomplete_count++;
                                    }
                                }
                                // Check if any material is uncompleted
                                foreach ($materi as $m) {
                                    if (!isset($hasil_materi[$s['nim']][$m->id])) {
                                        $is_tuntas_semua = false;
                                        $incomplete_count++;
                                    }
                                }
                                ?>
                                <tr class="siswa-row" data-siswa-name="<?= strtolower(htmlspecialchars($s['nama'])) ?>" data-tuntas="<?= $is_tuntas_semua ? 'yes' : 'no' ?>">
                                    <td class="text-center fw-bold text-muted" style="font-size: 0.75rem;"><?= $no++ ?></td>
                                    <td>
                                        <div class="fw-bold text-dark" style="font-size: 0.8rem;"><?= htmlspecialchars($s['nama']) ?></div>
                                        <div class="text-muted" style="font-size: 0.65rem;"><?= htmlspecialchars($s['nim']) ?></div>
                                    </td>
                                    
                                    <!-- Kuis status -->
                                    <?php foreach ($kuis as $k): ?>
                                        <td class="text-center">
                                            <?php if (isset($hasil_kuis[$s['nim']][$k->id])): ?>
                                                <?php $skor = $hasil_kuis[$s['nim']][$k->id]; ?>
                                                <div class="badge-completed d-inline-block px-2 py-1 rounded-pill" style="min-width: 35px;">
                                                    <?= $skor ?>
                                                </div>
                                            <?php else: ?>
                                                <div class="badge-uncompleted d-inline-block px-2 py-1 rounded-pill">
                                                    <i class="bi bi-x"></i>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                    <?php endforeach; ?>

                                    <!-- Materi/Tugas status -->
                                    <?php foreach ($materi as $m): ?>
                                        <td class="text-center">
                                            <?php if (isset($hasil_materi[$s['nim']][$m->id])): ?>
                                                <?php $skor = $hasil_materi[$s['nim']][$m->id]; ?>
                                                <div class="badge-completed d-inline-block px-2 py-1 rounded-pill" title="Terkirim / Skor: <?= $skor ?>">
                                                    <i class="bi bi-check2-all"></i> <?= $skor ?: '' ?>
                                                </div>
                                            <?php else: ?>
                                                <div class="badge-uncompleted d-inline-block px-2 py-1 rounded-pill">
                                                    <i class="bi bi-x"></i>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                    <?php endforeach; ?>

                                    <!-- UH1 / UH2 -->
                                    <td class="text-center" style="background-color: #fffdf5;">
                                        <?php 
                                        $uh1 = isset($nilai_map[$s['nim']]->uh1) ? $nilai_map[$s['nim']]->uh1 : 0;
                                        $uh2 = isset($nilai_map[$s['nim']]->uh2) ? $nilai_map[$s['nim']]->uh2 : 0;
                                        ?>
                                        <div style="font-size: 0.7rem;">
                                            <span class="<?= $uh1 > 0 ? 'text-success fw-bold' : 'text-danger' ?>"><?= $uh1 ?: '-' ?></span> / 
                                            <span class="<?= $uh2 > 0 ? 'text-success fw-bold' : 'text-danger' ?>"><?= $uh2 ?: '-' ?></span>
                                        </div>
                                    </td>

                                    <!-- Tugas 1-4 -->
                                    <td class="text-center" style="background-color: #fffdf5;">
                                        <?php 
                                        $t1 = isset($nilai_map[$s['nim']]->tugas1) ? $nilai_map[$s['nim']]->tugas1 : 0;
                                        $t2 = isset($nilai_map[$s['nim']]->tugas2) ? $nilai_map[$s['nim']]->tugas2 : 0;
                                        $t3 = isset($nilai_map[$s['nim']]->tugas3) ? $nilai_map[$s['nim']]->tugas3 : 0;
                                        $t4 = isset($nilai_map[$s['nim']]->tugas4) ? $nilai_map[$s['nim']]->tugas4 : 0;
                                        ?>
                                        <div style="font-size: 0.65rem;">
                                            <span class="<?= $t1 > 0 ? 'text-success fw-bold' : 'text-danger' ?>"><?= $t1 ?: '-' ?></span> ·
                                            <span class="<?= $t2 > 0 ? 'text-success fw-bold' : 'text-danger' ?>"><?= $t2 ?: '-' ?></span> ·
                                            <span class="<?= $t3 > 0 ? 'text-success fw-bold' : 'text-danger' ?>"><?= $t3 ?: '-' ?></span> ·
                                            <span class="<?= $t4 > 0 ? 'text-success fw-bold' : 'text-danger' ?>"><?= $t4 ?: '-' ?></span>
                                        </div>
                                    </td>

                                    <!-- UTS / UAS -->
                                    <td class="text-center" style="background-color: #fffdf5;">
                                        <?php 
                                        $uts = isset($nilai_map[$s['nim']]->uts) ? $nilai_map[$s['nim']]->uts : 0;
                                        $uas = isset($nilai_map[$s['nim']]->uas) ? $nilai_map[$s['nim']]->uas : 0;
                                        ?>
                                        <div style="font-size: 0.7rem;">
                                            <span class="<?= $uts > 0 ? 'text-success fw-bold' : 'text-danger' ?>"><?= $uts ?: '-' ?></span> / 
                                            <span class="<?= $uas > 0 ? 'text-success fw-bold' : 'text-danger' ?>"><?= $uas ?: '-' ?></span>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="<?= 5 + count($kuis) + count($materi) ?>" class="text-center py-5 text-muted">
                                    <i class="bi bi-people fs-2 d-block mb-2"></i>
                                    Tidak ada data siswa aktif.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Realtime search
    $('#siswa-search').on('keyup', function() {
        applyFilters();
    });

    // Filter Buttons
    $('.filter-btn').on('click', function() {
        $('.filter-btn').removeClass('active');
        $(this).addClass('active');
        applyFilters();
    });

    function applyFilters() {
        var searchQuery = $('#siswa-search').val().toLowerCase();
        var currentFilter = $('.filter-btn.active').data('filter');

        $('.siswa-row').each(function() {
            var row = $(this);
            var studentName = row.data('siswa-name');
            var isTuntas = row.data('tuntas');

            var matchesSearch = studentName.indexOf(searchQuery) > -1;
            var matchesFilter = true;

            if (currentFilter === 'incomplete') {
                matchesFilter = (isTuntas === 'no');
            } else if (currentFilter === 'complete') {
                matchesFilter = (isTuntas === 'yes');
            }

            if (matchesSearch && matchesFilter) {
                row.show();
            } else {
                row.hide();
            }
        });
    }
});
</script>
