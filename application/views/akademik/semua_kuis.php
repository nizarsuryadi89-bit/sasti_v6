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

    .premium-hero {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        border-radius: 24px;
        padding: 2.5rem;
        color: white;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px -5px rgba(245, 158, 11, 0.2);
    }

    .premium-hero::after {
        content: '';
        position: absolute;
        right: -10%;
        bottom: -20%;
        width: 300px;
        height: 300px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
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
        transform: translateY(-5px);
        box-shadow: 0 12px 25px -5px rgba(0, 0, 0, 0.1);
    }

    .stat-pill-kuis {
        display: flex;
        align-items: center;
        padding: 1.5rem;
        gap: 1.25rem;
    }

    .stat-icon-wrapper {
        width: 56px;
        height: 56px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        flex-shrink: 0;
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

    .btn-light-success { background: rgba(16, 185, 129, 0.1); border: none; }
    .btn-light-primary { background: rgba(79, 70, 229, 0.1); border: none; }
    .btn-light-info { background: rgba(14, 165, 233, 0.1); border: none; }

    @media (max-width: 768px) {
        .pengguna-body { padding: 1rem; }
        .premium-hero { padding: 1.5rem; text-align: center; }
    }
</style>

<?php
$total_kuis = count($kuis);
$unique_mapel = array_unique(array_column($kuis, 'nama_mapel'));
$total_mapel = count($unique_mapel);
$today = date('Y-m-d H:i:s');
$active_kuis = 0;
foreach ($kuis as $k) {
    if ($today >= $k->waktu_mulai && $today <= $k->waktu_selesai) {
        $active_kuis++;
    }
}
?>

<div class="pengguna-body">
    <!-- Header Section -->
    <?php
    ob_start();
    ?>
    <a href="<?= base_url('akademik/jadwal') ?>" class="btn btn-premium btn-premium-light shadow-sm">
        <i class="bi bi-calendar-event"></i> Kembali ke Jadwal
    </a>
    <?php
    $header_actions = ob_get_clean();

    $this->load->view('components/header', [
        'title' => 'Bank Seluruh Kuis ⚡️',
        'subtitle' => 'Koleksi seluruh kuis interaktif yang pernah Anda buat di semua kelas.',
        'actions' => $header_actions
    ]);
    ?>

    <!-- Statistik Section -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4">
            <div class="p-card stat-pill-kuis">
                <div class="stat-icon-wrapper bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-lightning-fill"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.7rem;">Total Kuis</small>
                    <span class="fw-bold fs-4"><?= $total_kuis ?> <span class="fs-6 fw-normal text-muted">Items</span></span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="p-card stat-pill-kuis">
                <div class="stat-icon-wrapper bg-success bg-opacity-10 text-success">
                    <i class="bi bi-play-circle-fill"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.7rem;">Kuis Aktif</small>
                    <span class="fw-bold fs-4"><?= $active_kuis ?> <span class="fs-6 fw-normal text-muted">Running</span></span>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4 d-none d-md-flex">
            <div class="p-card stat-pill-kuis w-100">
                <div class="stat-icon-wrapper bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-book"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.7rem;">Mata Pelajaran</small>
                    <span class="fw-bold fs-4"><?= $total_mapel ?> <span class="fs-6 fw-normal text-muted">Mapel</span></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Table -->
    <div class="p-card table-premium shadow-sm mb-4" style="border-top: 4px solid var(--p-warning);">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="tableSemuaKuis" class="table table-hover mb-0" style="width:100%">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 50px;">#</th>
                            <th class="text-start">Judul Kuis</th>
                            <th class="text-start">Mata Pelajaran</th>
                            <th class="text-start">Target Kelas</th>
                            <th class="text-center">Durasi</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($kuis as $k): ?>
                        <tr>
                            <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                            <td class="text-start">
                                <div class="fw-bold text-dark fs-6"><?= htmlspecialchars($k->judul) ?></div>
                                <small class="text-muted"><?= date('d M Y', strtotime($k->waktu_mulai)) ?></small>
                            </td>
                            <td class="text-start">
                                <span class="badge bg-primary bg-opacity-10 text-primary px-3 rounded-pill fw-semibold small">
                                    <?= $k->nama_mapel ?>
                                </span>
                            </td>
                            <td class="text-start">
                                <span class="badge bg-success bg-opacity-10 text-success px-3 rounded-pill fw-bold small">
                                    Kelas <?= $k->rombel_nama ?>
                                </span>
                            </td>
                            <td class="text-center fw-bold text-warning"><?= $k->durasi_menit ?>'</td>
                            <td class="text-center">
                                <div class="d-flex gap-1 justify-content-center">
                                    <a href="<?= base_url('akademik/lihat_hasil_kuis/' . $k->id) ?>" class="btn btn-sm btn-light-success rounded-3" title="Lihat Hasil">
                                        <i class="bi bi-graph-up-arrow text-success"></i>
                                    </a>
                                    <a href="<?= base_url('akademik/manage_soal/' . $k->id) ?>" class="btn btn-sm btn-light-primary rounded-3" title="Kelola Soal">
                                        <i class="bi bi-journal-text text-primary"></i>
                                    </a>
                                    <a href="<?= base_url('akademik/kuis/' . $k->jadwal_id) ?>" class="btn btn-sm btn-light-info rounded-3" title="Buka Detail">
                                        <i class="bi bi-arrow-right-circle text-info"></i>
                                    </a>
                                </div>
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
        $('#tableSemuaKuis').DataTable({
            paging: true,
            pageLength: 25,
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Semua"]],
            language: {
                search: "Cari Kuis:",
                lengthMenu: "_MENU_",
                info: "Total _TOTAL_ kuis ditemukan",
                paginate: {
                    previous: "<i class='bi bi-chevron-left'></i>",
                    next: "<i class='bi bi-chevron-right'></i>"
                }
            },
            responsive: true,
            columnDefs: [
                { orderable: false, targets: [5] }
            ]
        });
    });
</script>
