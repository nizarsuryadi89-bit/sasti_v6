<style>

    .stat-badge-card {
        background: white;
        border-radius: 16px;
        padding: 1.25rem;
        border: 1px solid rgba(226, 232, 240, 0.8);
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .stat-badge-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
    }
    .habit-check-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        font-weight: bold;
    }
    .habit-active {
        background-color: #dcfce7;
        color: #16a34a;
    }
    .habit-inactive {
        background-color: #f1f5f9;
        color: #94a3b8;
    }
    .journal-item-card {
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        background: white;
        transition: all 0.2s ease;
    }
    .journal-item-card:hover {
        border-color: #818cf8;
        box-shadow: 0 6px 12px rgba(99, 102, 241, 0.1);
    }
</style>

<div class="container-fluid py-4 px-3 px-md-4">
    <!-- Header Section -->
    <?php ob_start(); ?>
    <div class="d-flex gap-2 flex-wrap justify-content-end">
        <a href="<?= base_url('jurnal_harian/tambah') ?>" class="btn btn-primary btn-sm fw-bold rounded-pill px-3 shadow-sm">
            <i class="bi bi-plus-circle-fill me-1"></i> Isi Jurnal Hari Ini
        </a>
        <a href="<?= base_url('jurnal_harian/statistik') ?>" class="btn btn-light btn-sm fw-bold rounded-pill px-3 text-dark shadow-sm">
            <i class="bi bi-bar-chart-line-fill me-1"></i> Statistik
        </a>
    </div>
    <?php $actions = ob_get_clean(); ?>
    <?php $this->load->view('components/header', [
        'title' => '<i class="bi bi-star-fill text-warning me-2"></i> Jurnal Harian Siswa',
        'subtitle' => 'Catat dan tingkatkan 7 kebiasaan baikmu setiap hari untuk membentuk karakter hebat!',
        'actions' => $actions
    ]); ?>

    <!-- Daily Status Banner -->
    <?php if (isset($already_filled_today) && $already_filled_today): ?>
        <div class="alert alert-success border-0 shadow-sm rounded-4 p-3 mb-4 d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <i class="bi bi-check-circle-fill text-success fs-3 me-3"></i>
                <div>
                    <strong class="d-block text-success">Jurnal Hari Ini Sudah Diisi!</strong>
                    <small class="text-muted">Terima kasih sudah membiasakan karakter hebat hari ini (<?= date('d F Y') ?>).</small>
                </div>
            </div>
            <span class="badge bg-success rounded-pill px-3 py-2">Terverifikasi</span>
        </div>
    <?php else: ?>
        <div class="alert alert-warning border-0 shadow-sm rounded-4 p-3 mb-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill text-warning fs-3 me-3"></i>
                <div>
                    <strong class="d-block text-dark">Jurnal Hari Ini (<?= date('d F Y') ?>) Belum Diisi!</strong>
                    <small class="text-secondary">Jangan lupa untuk mencatat 7 kebiasaan baikmu hari ini.</small>
                </div>
            </div>
            <a href="<?= base_url('jurnal_harian/tambah') ?>" class="btn btn-warning text-dark rounded-pill px-4 fw-bold shadow-sm">
                <i class="bi bi-pencil-square me-1"></i> Isi Sekarang
            </a>
        </div>
    <?php endif; ?>

    <!-- Summary Stats -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="stat-badge-card d-flex align-items-center">
                <div class="p-3 bg-primary bg-opacity-10 text-primary rounded-3 me-3">
                    <i class="bi bi-journal-check fs-3"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-0 text-dark"><?= isset($stats['total_jurnal']) ? $stats['total_jurnal'] : 0 ?></h3>
                    <small class="text-muted fw-semibold">Hari Diisi</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-badge-card d-flex align-items-center">
                <div class="p-3 bg-success bg-opacity-10 text-success rounded-3 me-3">
                    <i class="bi bi-check-circle-fill fs-3"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-0 text-dark"><?= isset($stats['total_kebiasaan']) ? $stats['total_kebiasaan'] : 0 ?></h3>
                    <small class="text-muted fw-semibold">Aksi Kebiasaan</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-badge-card d-flex align-items-center">
                <div class="p-3 bg-warning bg-opacity-10 text-warning rounded-3 me-3">
                    <i class="bi bi-award-fill fs-3"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-0 text-warning"><?= $grade ?></h3>
                    <small class="text-muted fw-semibold">Predikat Karakter</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-badge-card d-flex align-items-center justify-content-between">
                <div>
                    <span class="d-block text-muted small fw-semibold">Sertifikat</span>
                    <a href="<?= base_url('jurnal_harian/sertifikat/' . $nim) ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill mt-1">
                        <i class="bi bi-printer me-1"></i> Cetak
                    </a>
                </div>
                <div class="p-2 bg-info bg-opacity-10 text-info rounded-circle">
                    <i class="bi bi-patch-check-fill fs-3"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- 7 Kebiasaan Overview Bar -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-heart-pulse-fill text-danger me-2"></i>Rincian 7 Kebiasaan Anak Hebat</h5>
            <div class="row g-2">
                <?php
                $habits_info = [
                    1 => ['title' => 'Bangun Pagi', 'icon' => 'bi-alarm', 'bg' => 'bg-info'],
                    2 => ['title' => 'Beribadah', 'icon' => 'bi-moon-stars', 'bg' => 'bg-primary'],
                    3 => ['title' => 'Berolahraga', 'icon' => 'bi-activity', 'bg' => 'bg-success'],
                    4 => ['title' => 'Makan Sehat', 'icon' => 'bi-cup-hot', 'bg' => 'bg-warning'],
                    5 => ['title' => 'Gemar Membaca', 'icon' => 'bi-book', 'bg' => 'bg-purple', 'color' => '#8b5cf6'],
                    6 => ['title' => 'Bantu Orang Tua', 'icon' => 'bi-heart', 'bg' => 'bg-danger'],
                    7 => ['title' => 'Tidur Tepat Waktu', 'icon' => 'bi-clock-history', 'bg' => 'bg-dark'],
                ];
                foreach ($habits_info as $key => $h):
                    $cnt = isset($stats['total_k' . $key]) ? (int)$stats['total_k' . $key] : 0;
                ?>
                    <div class="col-6 col-md">
                        <div class="p-3 rounded-3 text-center border bg-light">
                            <i class="bi <?= $h['icon'] ?> fs-4 mb-1 d-block text-primary"></i>
                            <div class="fw-bold small text-truncate"><?= $h['title'] ?></div>
                            <span class="badge bg-indigo text-primary bg-opacity-10 rounded-pill mt-1"><?= $cnt ?>x</span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Riwayat Jurnal -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0"><i class="bi bi-clock-history me-2 text-primary"></i>Riwayat Pengisian Jurnal</h5>
            <a href="<?= base_url('jurnal_harian/tambah') ?>" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold">
                <i class="bi bi-plus me-1"></i> Tambah
            </a>
        </div>
        <div class="card-body p-0">
            <?php if (empty($jurnal_list)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-journal-x text-muted display-1 opacity-25"></i>
                    <p class="text-muted fw-bold mt-3">Belum ada jurnal harian yang diisi.</p>
                    <a href="<?= base_url('jurnal_harian/tambah') ?>" class="btn btn-primary rounded-pill px-4">Mulai Isi Jurnal Hari Ini</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Tanggal</th>
                                <th>Checklist 7 Kebiasaan</th>
                                <th>Status Verifikasi</th>
                                <th class="text-end pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($jurnal_list as $j): ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold text-dark"><?= date('d M Y', strtotime($j['tanggal'])) ?></div>
                                        <small class="text-muted"><?= date('l', strtotime($j['tanggal'])) ?></small>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1 flex-wrap">
                                            <?php for ($i = 1; $i <= 7; $i++): ?>
                                                <span class="habit-check-icon <?= $j['kebiasaan_' . $i] ? 'habit-active' : 'habit-inactive' ?>" title="Kebiasaan <?= $i ?>">
                                                    <?= $i ?>
                                                </span>
                                            <?php endfor; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if ($j['is_approved'] == 1): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill px-3">
                                                <i class="bi bi-check-circle me-1"></i> Disetujui (<?= $j['nilai'] ?: 100 ?>)
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-warning bg-opacity-10 text-warning border border-warning rounded-pill px-3">
                                                <i class="bi bi-hourglass-split me-1"></i> Menunggu Guru
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end pe-4">
                                        <a href="<?= base_url('jurnal_harian/detail/' . $j['id']) ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                            Detail <i class="bi bi-arrow-right ms-1"></i>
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
</div>
