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
        padding: 1.5rem;
        font-family: 'Inter', sans-serif;
    }

    .border-bottom-dashed {
        border-bottom: 1px dashed #e2e8f0;
    }

    .p-card {
        background: white;
        border-radius: 20px;
        border: none;
        box-shadow: var(--card-shadow);
        transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
    }

    .p-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 25px -5px rgba(0, 0, 0, 0.1);
    }

    .table-premium {
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid #f1f5f9;
        background: white;
    }

    .table-premium thead th {
        background: #f8fafc;
        color: var(--p-dark);
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.025em;
        padding: 1.25rem 1rem;
        border-bottom: 1px solid #f1f5f9;
        text-align: center;
    }

    .btn-premium {
        border-radius: 12px;
        padding: 0.6rem 1.25rem;
        font-weight: 600;
        transition: 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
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

    .stat-pill-info {
        display: flex;
        align-items: center;
        padding: 1.5rem;
        gap: 1.25rem;
    }

    .stat-icon-wrapper {
        width: 50px;
        height: 50px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        flex-shrink: 0;
    }

    @media (max-width: 768px) {
        .pengguna-body { padding: 1rem; }
        .premium-hero { padding: 1.5rem; text-align: center; }
    }
</style>

<div class="pengguna-body">
    <!-- Header Section -->
    <?php
    $header_actions = '
        <a href="' . base_url('akademik/kelompok/' . $info['id']) . '" class="btn btn-outline-light rounded-pill fw-bold shadow-sm px-3" style="font-size: 0.8rem;">
            <i class="bi bi-people-fill me-1"></i> Kelola Kelompok
        </a>
        <a href="' . base_url('akademik/generate_siswa/' . $info['id']) . '" class="btn btn-outline-light rounded-pill fw-bold shadow-sm px-3" style="font-size: 0.8rem;">
            <i class="bi bi-arrow-repeat me-1"></i> Sinkronisasi Siswa
        </a>
    ';

    $title_html = '<a href="' . base_url('akademik/jadwal') . '" class="text-white text-decoration-none me-2 opacity-75 hover-opacity-100 transition" title="Kembali ke Jadwal"><i class="bi bi-arrow-left-circle-fill"></i></a> Detail Kelas & Siswa 📊';

    $this->load->view('components/header', [
        'title' => $title_html,
        'subtitle' => htmlspecialchars($info['mapel']) . ' &bull; ' . htmlspecialchars($info['rombel']),
        'actions' => $header_actions
    ]);
    ?>

    <!-- Info Stats Section -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="p-card stat-pill-info">
                <div class="stat-icon-wrapper bg-info bg-opacity-10 text-info">
                    <i class="bi bi-person-badge-fill"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.7rem;">Guru Pengampu</small>
                    <span class="fw-bold text-dark"><?= $info['guru'] ?></span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-card stat-pill-info">
                <div class="stat-icon-wrapper bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-calendar3"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.7rem;">Waktu Pembelajaran</small>
                    <span class="fw-bold text-dark"><?= $info['hari'] ?>, <?= $info['jam'] ?></span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-card stat-pill-info">
                <div class="stat-icon-wrapper bg-success bg-opacity-10 text-success">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.7rem;">Peserta Terdaftar</small>
                    <span class="fw-bold fs-4 text-dark"><?= count($students) ?> <span class="fs-6 fw-normal text-muted">Siswa</span></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Portofolio Kelas (Detailed Dashboard) -->
    <div class="row g-4 mb-4">
        <!-- Materi & Absensi (Left Column) -->
        <div class="col-md-6">
            <div class="p-card shadow-sm h-100 border-0" style="border-top: 4px solid var(--p-info) !important;">
                <div class="p-3 border-bottom bg-light bg-opacity-50">
                    <h5 class="fw-bold text-dark mb-0"><i class="bi bi-journal-check text-info me-2"></i>Materi yang Sudah Disampaikan</h5>
                </div>
                <div class="card-body p-3">
                    <?php if (!empty($materi_list)): ?>
                        <ul class="list-group list-group-flush">
                            <?php foreach ($materi_list as $m): ?>
                                <li class="list-group-item px-0 py-2 border-0 border-bottom-dashed text-dark">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i> <?= htmlspecialchars($m->judul) ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <div class="text-muted small fst-italic">Belum ada materi yang disampaikan.</div>
                    <?php endif; ?>
                </div>
                
                <div class="p-3 border-bottom border-top bg-light bg-opacity-50 mt-2">
                    <h5 class="fw-bold text-dark mb-0"><i class="bi bi-person-x text-danger me-2"></i>Siswa yang Pernah Absen</h5>
                </div>
                <div class="card-body p-3">
                    <?php if (!empty($absen_list)): ?>
                        <ul class="list-group list-group-flush">
                            <?php foreach ($absen_list as $a): ?>
                                <li class="list-group-item px-0 py-2 border-0 border-bottom-dashed d-flex justify-content-between align-items-center">
                                    <span>
                                        <i class="bi bi-person-fill text-secondary me-2"></i> 
                                        <?= htmlspecialchars($a->nama) ?> 
                                        <span class="text-muted fst-italic ms-1">(<?= htmlspecialchars($a->status) ?>)</span>
                                    </span>
                                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill fw-bold border border-danger border-opacity-25 px-2 py-1"><?= $a->total ?> kali</span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <div class="text-muted small fst-italic">Semua siswa selalu hadir.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Kuis (Right Column) -->
        <div class="col-md-6">
            <div class="p-card shadow-sm h-100 border-0 d-flex flex-column" style="border-top: 4px solid var(--p-warning) !important;">
                <div class="p-3 border-bottom bg-light bg-opacity-50">
                    <h5 class="fw-bold text-dark mb-0"><i class="bi bi-lightning-charge-fill text-warning me-2"></i>Sudah Melaksanakan Kuis</h5>
                </div>
                <div class="card-body p-3 flex-grow-1">
                    <?php if (!empty($kuis_list)): ?>
                        <ul class="list-group list-group-flush mb-3">
                            <?php foreach ($kuis_list as $k): ?>
                                <li class="list-group-item px-0 py-2 border-0 border-bottom-dashed">
                                    <i class="bi bi-patch-check-fill text-primary me-2"></i> <?= htmlspecialchars($k->judul) ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <div class="text-muted small fst-italic mb-3">Belum ada kuis yang dilaksanakan.</div>
                    <?php endif; ?>
                </div>

                <div class="row g-0 mt-auto">
                    <div class="col-md-7 p-3 border-end border-top">
                        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-exclamation-triangle-fill text-danger me-1"></i> Siswa Belum Kuis</h6>
                        <?php if (!empty($belum_kuis)): ?>
                            <ul class="list-group list-group-flush small" style="max-height: 200px; overflow-y: auto;">
                                <?php foreach ($belum_kuis as $b): ?>
                                    <li class="list-group-item px-0 py-1 border-0 text-muted">
                                        - <?= htmlspecialchars($b['nama']) ?> <span class="badge bg-secondary ms-1" style="font-size: 0.6rem;">Missed <?= $b['missed_count'] ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <div class="text-muted small fst-italic">Semua siswa sudah mengerjakan kuis.</div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-5 p-3 border-top bg-light bg-opacity-50 text-center d-flex flex-column justify-content-center">
                        <h6 class="fw-bold text-dark mb-2">Nilai Tertinggi</h6>
                        <h1 class="text-success fw-bold mb-3"><?= number_format($kuis_stats->max_nilai ?? 0, 1) ?></h1>
                        <h6 class="fw-bold text-dark mb-2 border-top border-dark border-opacity-10 pt-3">Nilai Terendah</h6>
                        <h2 class="text-danger fw-bold mb-0"><?= number_format($kuis_stats->min_nilai ?? 0, 1) ?></h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Student List Table -->
    <div class="p-card table-premium shadow-sm mb-4" style="border-top: 4px solid var(--p-info);">
        <div class="card-body p-0">
            <div class="p-4 border-bottom d-flex justify-content-between align-items-center bg-light bg-opacity-50">
                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-list-ul me-2"></i>Daftar Siswa Terdaftar</h5>
                <span class="badge bg-white text-dark border rounded-pill px-3 py-2 fw-bold">Active Class</span>
            </div>
            <div class="table-responsive">
                <table id="tableSiswa" class="table table-hover align-middle mb-0" style="width: 100%;">
                    <thead>
                        <tr>
                            <th class="text-center" width="70px">#</th>
                            <th class="text-start">NIM / NIM</th>
                            <th class="text-start">Identitas Siswa</th>
                            <th class="text-center">Kelas Asal</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($students as $s): ?>
                            <tr>
                                <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                                <td class="text-start">
                                    <div class="fw-bold text-dark"><?= $s->nim ?></div>
                                    <small class="text-muted">NISN: <?= $s->nisn ?></small>
                                </td>
                                <td class="text-start">
                                    <div class="fw-bold text-primary fs-6"><?= htmlspecialchars($s->nama) ?></div>
                                    <div class="small text-muted"><i class="bi bi-gender-ambiguous me-1"></i> Data Terverifikasi</div>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border px-3 rounded-pill fw-semibold">
                                        <?= $s->rombel_nama ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-success bg-opacity-10 text-success px-4 rounded-pill fw-bold">
                                        <i class="bi bi-check-circle-fill me-1"></i> AKTIF
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        $('#tableSiswa').DataTable({
            paging: true,
            pageLength: 25,
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Semua"]],
            language: {
                search: "Cari Siswa:",
                lengthMenu: "_MENU_",
                info: "Total _TOTAL_ siswa ditemukan",
                paginate: {
                    previous: "<i class='bi bi-chevron-left'></i>",
                    next: "<i class='bi bi-chevron-right'></i>"
                }
            },
            responsive: true
        });
    });
</script>