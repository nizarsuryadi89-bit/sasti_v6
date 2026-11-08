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
        background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%);
        border-radius: 24px;
        padding: 2.5rem;
        color: white;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px -5px rgba(79, 70, 229, 0.2);
    }

    .premium-hero::after {
        content: '';
        position: absolute;
        right: -10%;
        bottom: -20%;
        width: 300px;
        height: 300px;
        background: rgba(255, 255, 255, 0.05);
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

    .stat-pill-materi {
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

    .btn-light-info { background: rgba(14, 165, 233, 0.1); color: #0ea5e9; border: none; }
    .btn-light-info:hover { filter: brightness(0.95); }

    @media (max-width: 768px) {
        .pengguna-body { padding: 1rem; }
        .premium-hero { padding: 1.5rem; text-align: center; }
    }
</style>

<?php
// Simple statistics calculation
$total_materi = count($materi);
$unique_mapel = array_unique(array_column($materi, 'nama_mapel'));
$total_mapel = count($unique_mapel);
$unique_kelas = array_unique(array_column($materi, 'rombel_nama'));
$total_kelas = count($unique_kelas);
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
        'title' => 'Bank Seluruh Materi 📚',
        'subtitle' => 'Manajemen koleksi seluruh materi yang telah Anda publikasikan di berbagai kelas.',
        'actions' => $header_actions
    ]);
    ?>

    <!-- Statistik Section -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4">
            <div class="p-card stat-pill-materi">
                <div class="stat-icon-wrapper bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-journals"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.7rem;">Total Materi</small>
                    <span class="fw-bold fs-4"><?= $total_materi ?> <span class="fs-6 fw-normal text-muted">Items</span></span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="p-card stat-pill-materi">
                <div class="stat-icon-wrapper bg-success bg-opacity-10 text-success">
                    <i class="bi bi-book"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.7rem;">Mata Pelajaran</small>
                    <span class="fw-bold fs-4"><?= $total_mapel ?> <span class="fs-6 fw-normal text-muted">Mapel</span></span>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4 d-none d-md-flex">
            <div class="p-card stat-pill-materi w-100">
                <div class="stat-icon-wrapper bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-door-open"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.7rem;">Total Kelas</small>
                    <span class="fw-bold fs-4"><?= $total_kelas ?> <span class="fs-6 fw-normal text-muted">Rombel</span></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Table -->
    <div class="p-card table-premium shadow-sm mb-4" style="border-top: 4px solid var(--p-primary);">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="tableSemuaMateri" class="table table-hover mb-0" style="width:100%">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 50px;">#</th>
                            <th class="text-start">Judul & Deskripsi</th>
                            <th class="text-start">Mata Pelajaran</th>
                            <th class="text-start">Target Kelas</th>
                            <th class="text-center" style="width: 150px;">Aksi & Kelola</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($materi as $m): ?>
                        <tr>
                            <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                            <td class="text-start">
                                <div class="fw-bold text-dark fs-6"><?= htmlspecialchars($m->judul) ?></div>
                                <small class="text-muted text-truncate d-block" style="max-width: 300px;">
                                    <?= strip_tags($m->deskripsi) ?>
                                </small>
                            </td>
                            <td class="text-start">
                                <div class="d-flex align-items-center">
                                    <div class="bg-info bg-opacity-10 text-info p-1 rounded-3 me-2"
                                        style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                                        <i class="bi bi-book-half"></i>
                                    </div>
                                    <span class="fw-semibold small"><?= $m->nama_mapel ?></span>
                                </div>
                            </td>
                            <td class="text-start">
                                <div class="d-flex align-items-center">
                                    <div class="bg-success bg-opacity-10 text-success p-1 rounded-circle me-2"
                                        style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                                        <i class="bi bi-door-open-fill"></i>
                                    </div>
                                    <span class="small fw-bold">Kelas <?= $m->rombel_nama ?></span>
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="d-flex gap-1 justify-content-center">
                                    <?php if ($m->file_path): ?>
                                    <a href="<?= base_url('assets/materi/' . $m->file_path) ?>" target="_blank"
                                        class="btn btn-light-info btn-sm rounded-3" title="View File">
                                        <i class="bi bi-file-earmark-arrow-down text-info"></i>
                                    </a>
                                    <?php endif; ?>
                                    
                                    <?php if ($m->link_video): ?>
                                    <a href="<?= $m->link_video ?>" target="_blank"
                                        class="btn btn-light-danger btn-sm rounded-3" style="background: rgba(239, 68, 68, 0.1);" title="Video">
                                        <i class="bi bi-play-circle text-danger"></i>
                                    </a>
                                    <?php endif; ?>

                                    <a href="<?= base_url('akademik/materi/' . $m->jadwal_id) ?>"
                                        class="btn btn-light-primary btn-sm rounded-3" style="background: rgba(79, 70, 229, 0.1);" title="Buka Detail Kelas">
                                        <i class="bi bi-arrow-right-circle text-primary"></i>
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
        $('#tableSemuaMateri').DataTable({
            paging: true,
            pageLength: 25,
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Semua"]],
            language: {
                search: "Cari Materi:",
                lengthMenu: "_MENU_",
                info: "Total _TOTAL_ materi ditemukan",
                paginate: {
                    previous: "<i class='bi bi-chevron-left'></i>",
                    next: "<i class='bi bi-chevron-right'></i>"
                }
            },
            responsive: true,
            columnDefs: [
                { orderable: false, targets: [4] }
            ]
        });
    });
</script>
