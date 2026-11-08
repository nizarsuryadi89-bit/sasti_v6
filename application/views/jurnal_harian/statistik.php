<style>

    .leaderboard-rank {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
    }
    .rank-1 { background: #fef08a; color: #a16207; border: 2px solid #eab308; }
    .rank-2 { background: #f1f5f9; color: #475569; border: 2px solid #94a3b8; }
    .rank-3 { background: #ffedd5; color: #c2410c; border: 2px solid #f97316; }
    .rank-other { background: #e0e7ff; color: #4338ca; }
</style>

<div class="container-fluid py-4 px-3 px-md-4">
    <!-- Header Section -->
    <?php ob_start(); ?>
    <a href="<?= base_url('jurnal_harian') ?>" class="btn btn-light btn-sm fw-bold rounded-pill px-3 text-dark shadow-sm">
        <i class="bi bi-arrow-left me-1"></i> Dashboard
    </a>
    <?php $actions = ob_get_clean(); ?>
    <?php $this->load->view('components/header', [
        'title' => '<i class="bi bi-graph-up-arrow text-primary me-2"></i> Statistik 7 Kebiasaan Anak Hebat',
        'subtitle' => 'Pantau perkembangan pembiasaan karakter seluruh siswa secara real-time.',
        'actions' => $actions
    ]); ?>

    <!-- Filter Tanggal -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <form action="<?= base_url('jurnal_harian/statistik') ?>" method="GET" class="row g-2 align-items-center">
                <div class="col-12 col-md-4">
                    <input type="date" name="start_date" class="form-control rounded-3" value="<?= $filter['start_date'] ?>" placeholder="Tanggal Mulai">
                </div>
                <div class="col-12 col-md-4">
                    <input type="date" name="end_date" class="form-control rounded-3" value="<?= $filter['end_date'] ?>" placeholder="Tanggal Selesai">
                </div>
                <div class="col-12 col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary rounded-pill px-4 flex-grow-1 fw-bold">
                        <i class="bi bi-filter me-1"></i> Filter
                    </button>
                    <a href="<?= base_url('jurnal_harian/statistik') ?>" class="btn btn-outline-secondary rounded-pill">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Stats Ringkasan Kebiasaan -->
    <div class="row g-3 mb-4">
        <?php
        $habits = [
            1 => ['title' => 'Bangun Pagi', 'icon' => 'bi-alarm', 'bg' => 'bg-info'],
            2 => ['title' => 'Beribadah', 'icon' => 'bi-moon-stars', 'bg' => 'bg-primary'],
            3 => ['title' => 'Berolahraga', 'icon' => 'bi-activity', 'bg' => 'bg-success'],
            4 => ['title' => 'Makan Sehat', 'icon' => 'bi-cup-hot', 'bg' => 'bg-warning'],
            5 => ['title' => 'Gemar Membaca', 'icon' => 'bi-book', 'bg' => 'bg-secondary'],
            6 => ['title' => 'Bantu Orang Tua', 'icon' => 'bi-heart', 'bg' => 'bg-danger'],
            7 => ['title' => 'Tidur Tepat Waktu', 'icon' => 'bi-clock-history', 'bg' => 'bg-dark'],
        ];
        foreach ($habits as $k => $h):
            $count = isset($summary['total_k' . $k]) ? (int)$summary['total_k' . $k] : 0;
        ?>
            <div class="col-6 col-md-3 col-lg">
                <div class="card border-0 shadow-sm rounded-4 text-center p-3">
                    <div class="p-2 <?= $h['bg'] ?> bg-opacity-10 rounded-circle d-inline-block mx-auto mb-2" style="width:48px; height:48px;">
                        <i class="bi <?= $h['icon'] ?> fs-4"></i>
                    </div>
                    <h4 class="fw-bold mb-0 text-dark"><?= number_format($count) ?></h4>
                    <small class="text-muted fw-semibold"><?= $h['title'] ?></small>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="row g-4 mb-4">
        <!-- Partisipasi per Kelas -->
        <div class="col-12 col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-pie-chart-fill text-primary me-2"></i>Partisipasi Siswa Per Kelas</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Kelas</th>
                                    <th>Total Siswa</th>
                                    <th>Sudah Mengisi</th>
                                    <th>Aksi Kebiasaan</th>
                                    <th class="pe-4">% Partisipasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($class_stats as $c): ?>
                                    <tr>
                                        <td class="ps-4 fw-bold text-dark"><?= htmlspecialchars($c['rombel_nama']) ?></td>
                                        <td><?= $c['total_siswa'] ?></td>
                                        <td><span class="badge bg-success bg-opacity-10 text-success fw-bold"><?= $c['jumlah_mengisi'] ?></span></td>
                                        <td><?= number_format($c['total_aksi']) ?></td>
                                        <td class="pe-4">
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="progress flex-grow-1" style="height: 8px;">
                                                    <div class="progress-bar bg-primary" role="progressbar" style="width: <?= number_format($c['persen_partisipasi'], 1) ?>%;"></div>
                                                </div>
                                                <span class="fw-bold small"><?= number_format($c['persen_partisipasi'], 0) ?>%</span>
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

        <!-- Top Leaderboard -->
        <div class="col-12 col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 py-3 d-flex align-items-center justify-content-between">
                    <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-trophy-fill text-warning me-2"></i>Top Siswa Anak Hebat</h5>
                    <span class="badge bg-warning text-dark rounded-pill px-3">Top 10</span>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <?php if (empty($leaderboard)): ?>
                            <li class="list-group-item py-4 text-center text-muted">Belum ada data leaderboard.</li>
                        <?php else: ?>
                            <?php foreach ($leaderboard as $idx => $lb): ?>
                                <?php
                                $rank_class = 'rank-other';
                                if ($idx == 0) $rank_class = 'rank-1';
                                elseif ($idx == 1) $rank_class = 'rank-2';
                                elseif ($idx == 2) $rank_class = 'rank-3';
                                ?>
                                <li class="list-group-item d-flex align-items-center justify-content-between py-3 px-4">
                                    <div class="d-flex align-items-center">
                                        <span class="leaderboard-rank <?= $rank_class ?> me-3"><?= $idx + 1 ?></span>
                                        <div>
                                            <h6 class="fw-bold mb-0 text-dark"><?= htmlspecialchars($lb['nama']) ?></h6>
                                            <small class="text-muted"><?= htmlspecialchars($lb['rombel_nama']) ?></small>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-primary bg-opacity-10 text-primary fw-bold rounded-pill px-3">
                                            <?= number_format($lb['point_kebiasaan']) ?> Poin
                                        </span>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
