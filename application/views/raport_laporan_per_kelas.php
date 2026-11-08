<style>
    .pengguna-body {
        background: #f8fafc;
        min-height: 100vh;
        padding: 1.5rem;
        font-family: 'Inter', sans-serif;
    }
    .raport-laporan-container {
        max-width: 1400px;
        margin: 0 auto;
    }

    .form-select-sm {
        border-radius: 8px;
        border: 1px solid rgba(255, 255, 255, 0.3);
        background: rgba(255, 255, 255, 0.2);
        color: white;
        backdrop-filter: blur(10px);
        min-width: 120px;
    }
    .form-select-sm option {
        background: white;
        color: #1e40af;
    }
    .stat-card {
        border: none;
        border-radius: 12px;
        transition: all 0.3s ease;
        background: white;
        height: 100%;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    .stat-icon-wrapper {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }
    .table-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        border: 1px solid #e2e8f0;
        margin-bottom: 1.5rem;
        overflow: hidden;
    }
    .table-card .card-header {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 1rem 1.5rem;
    }
    .table thead th {
        background: #f8fafc;
        color: #1e40af;
        font-weight: 600;
        border-bottom: 2px solid #e2e8f0;
        padding: 1rem;
        font-size: 0.9rem;
    }
    .table tbody td {
        padding: 0.875rem 1rem;
        vertical-align: middle;
        font-size: 0.9rem;
        border-color: #e2e8f0;
    }
    .table tbody tr:hover {
        background-color: #f8fafc;
    }
    .table tfoot th {
        background: #f8fafc;
        color: #1e40af;
        font-weight: 700;
        border-top: 2px solid #e2e8f0;
    }
    .chart-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        border: 1px solid #e2e8f0;
        overflow: hidden;
    }
    .chart-card.full-width-card {
        margin-left: -1.5rem;
        margin-right: -1.5rem;
        margin-bottom: -1.5rem;
        border-radius: 0;
        border-left: none;
        border-right: none;
        border-bottom: none;
        margin-top: 2rem;
    }
    .chart-card .card-header {
        background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
        color: white;
        border: none;
        padding: 1rem 1.5rem;
    }
    .chart-card .card-body {
        padding: 1.5rem;
        height: 400px;
        position: relative;
    }
    .empty-state {
        text-align: center;
        padding: 3rem 1rem;
        color: #64748b;
    }
    .empty-state i {
        font-size: 3rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }
    @media (max-width: 768px) {
        .pengguna-body {
            padding: 1rem 0.75rem;
        }

        .table thead th,
        .table tbody td {
            font-size: 0.85rem;
            padding: 0.75rem 0.5rem;
        }
    }
</style>

<div class="pengguna-body">
<?php
ob_start();
?>
<form action="<?= base_url('raport/laporan_per_kelas') ?>" method="get" class="d-inline">
    <select name="tahun_id" id="tahun_id" class="form-select form-select-sm" onchange="this.form.submit()">
        <?php if(!empty($tahun_list)): ?>
            <?php foreach($tahun_list as $ta): ?>
                <option value="<?= $ta->tahun_id ?>" <?= ($tahun_id == $ta->tahun_id) ? 'selected' : '' ?>>
                    Tahun Ajaran <?= htmlspecialchars($ta->tahun_ajaran) ?>
                </option>
            <?php endforeach; ?>
        <?php endif; ?>
    </select>
</form>
<?php
$header_actions = ob_get_clean();

$this->load->view('components/header', [
    'title' => '<i class="bi bi-file-earmark-text me-2"></i> Laporan Pelanggaran & Reward per Kelas',
    'subtitle' => '<i class="bi bi-info-circle me-1"></i> Laporan lengkap jumlah pelanggaran dan reward setiap kelas',
    'actions' => $header_actions
]);
?>

<div class="raport-laporan-container">

    <!-- Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon-wrapper me-3" style="background: rgba(255, 255, 255, 0.2);">
                            <i class="bi bi-building"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1 small" style="opacity: 0.9;">Total Kelas</h6>
                            <h4 class="mb-0 fw-bold"><?= number_format($total_kelas ?? 0) ?></h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-6 col-md-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon-wrapper me-3" style="background: rgba(255, 255, 255, 0.2);">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1 small" style="opacity: 0.9;">Total Pelanggaran</h6>
                            <h4 class="mb-0 fw-bold"><?= number_format($total_pelanggaran_all ?? 0) ?></h4>
                            <small style="opacity: 0.9;"><?= number_format($total_poin_pelanggaran_all ?? 0) ?> poin</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-6 col-md-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon-wrapper me-3" style="background: rgba(255, 255, 255, 0.2);">
                            <i class="bi bi-trophy-fill"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1 small" style="opacity: 0.9;">Total Reward</h6>
                            <h4 class="mb-0 fw-bold"><?= number_format($total_reward_all ?? 0) ?></h4>
                            <small style="opacity: 0.9;"><?= number_format($total_poin_reward_all ?? 0) ?> poin</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-6 col-md-3">
            <div class="stat-card" style="background: linear-gradient(135deg, <?= ($total_poin_reward_all - $total_poin_pelanggaran_all) >= 0 ? '#10b981' : '#ef4444' ?> 0%, <?= ($total_poin_reward_all - $total_poin_pelanggaran_all) >= 0 ? '#059669' : '#dc2626' ?> 100%); color: white;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon-wrapper me-3" style="background: rgba(255, 255, 255, 0.2);">
                            <i class="bi bi-calculator-fill"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1 small" style="opacity: 0.9;">Poin Bersih</h6>
                            <h4 class="mb-0 fw-bold">
                                <?= number_format(($total_poin_reward_all ?? 0) - ($total_poin_pelanggaran_all ?? 0)) ?>
                            </h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Laporan -->
    <div class="table-card">
        <div class="card-header">
            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-table me-2 text-primary"></i>
                Detail Laporan per Kelas (Tahun <?= htmlspecialchars($tanggal ?? date('Y')) ?>)
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" id="tableLaporan">
                    <thead>
                                <tr>
                                    <th class="text-center" style="width: 50px;">No</th>
                                    <th>Kelas</th>
                                    <th>Wali Kelas</th>
                                    <th class="text-center">Jumlah Siswa</th>
                                    <th class="text-center">
                                        <span class="text-danger">
                                            <i class="bi bi-exclamation-triangle-fill me-1"></i>
                                            Pelanggaran
                                        </span>
                                    </th>
                                    <th class="text-center">
                                        <span class="text-success">
                                            <i class="bi bi-trophy-fill me-1"></i>
                                            Reward
                                        </span>
                                    </th>
                                    <th class="text-center">Poin Bersih</th>
                                    <th class="text-center">Status / Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($laporan)): ?>
                                    <?php $no = 1; foreach ($laporan as $row): ?>
                                        <tr>
                                            <td class="text-center"><?= $no++ ?></td>
                                            <td>
                                                <strong><?= html_escape($row['rombel_nama']) ?></strong>
                                            </td>
                                            <td><?= html_escape($row['walikelas']) ?></td>
                                            <td class="text-center">
                                                <span class="badge bg-primary"><?= number_format($row['jumlah_siswa']) ?></span>
                                            </td>
                                            <td class="text-center">
                                                <div>
                                                    <span class="badge bg-danger"><?= number_format($row['jumlah_pelanggaran']) ?> kasus</span>
                                                </div>
                                                <small class="text-muted"><?= number_format($row['total_poin_pelanggaran']) ?> poin</small>
                                            </td>
                                            <td class="text-center">
                                                <div>
                                                    <span class="badge bg-success"><?= number_format($row['jumlah_reward']) ?> kasus</span>
                                                </div>
                                                <small class="text-muted"><?= number_format($row['total_poin_reward']) ?> poin</small>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge <?= $row['poin_bersih'] >= 0 ? 'bg-success' : 'bg-danger' ?> fs-6 px-3 py-2">
                                                    <?= number_format($row['poin_bersih']) ?>
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <div class="mb-2">
                                                    <?php if ($row['poin_bersih'] >= 0): ?>
                                                        <span class="badge bg-success bg-opacity-10 text-success border border-success"><i class="bi bi-check-circle me-1"></i> Positif</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger"><i class="bi bi-x-circle me-1"></i> Negatif</span>
                                                    <?php endif; ?>
                                                </div>
                                                <div>
                                                    <a href="<?= base_url('home/cetak_semua?kelas=' . $row['rombel_id']) ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-3" title="Cetak Raport Kelas">
                                                        <i class="bi bi-printer-fill me-1"></i> Cetak
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="empty-state">
                                            <i class="bi bi-inbox"></i>
                                            <h5 class="mt-3 mb-2">Tidak ada data laporan</h5>
                                            <p class="text-muted mb-0">Data laporan akan muncul di sini setelah ada data pelanggaran atau reward</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                            <?php if (!empty($laporan)): ?>
                            <tfoot>
                                <tr>
                                    <th colspan="3" class="text-end">TOTAL:</th>
                                    <th class="text-center">
                                        <span class="badge bg-primary"><?= number_format(array_sum(array_column($laporan, 'jumlah_siswa'))) ?></span>
                                    </th>
                                    <th class="text-center">
                                        <div>
                                            <span class="badge bg-danger"><?= number_format($total_pelanggaran_all) ?> kasus</span>
                                        </div>
                                        <small class="text-muted"><?= number_format($total_poin_pelanggaran_all) ?> poin</small>
                                    </th>
                                    <th class="text-center">
                                        <div>
                                            <span class="badge bg-success"><?= number_format($total_reward_all) ?> kasus</span>
                                        </div>
                                        <small class="text-muted"><?= number_format($total_poin_reward_all) ?> poin</small>
                                    </th>
                                    <th class="text-center">
                                        <span class="badge <?= ($total_poin_reward_all - $total_poin_pelanggaran_all) >= 0 ? 'bg-success' : 'bg-danger' ?> fs-6 px-3 py-2">
                                            <?= number_format($total_poin_reward_all - $total_poin_pelanggaran_all) ?>
                                        </span>
                                    </th>
                                    <th></th>
                                </tr>
                            </tfoot>
                            <?php endif; ?>
                        </table>
                
                </div>
            </div>
    </div>
</div> <!-- End of raport-laporan-container -->

<!-- Grafik Perbandingan -->
<div class="chart-card full-width-card">
        <div class="card-header">
            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-bar-chart-fill me-2"></i>
                Grafik Perbandingan Pelanggaran & Reward per Kelas
            </h5>
        </div>
        <div class="card-body">
            <canvas id="grafikPerbandingan" height="100"></canvas>
        </div>
    </div>
</div> <!-- End of pengguna-body -->

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
(function() {
    'use strict';
    
    // Inisialisasi DataTable
    $(document).ready(function() {
        const table = $('#tableLaporan');
        if (table.length && $.fn.DataTable) {
            table.DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
                },
                order: [[6, 'desc']], // Urutkan berdasarkan poin bersih
                pageLength: 25,
                responsive: true,
                stateSave: false
            });
        }
    });

    // Grafik Perbandingan
    const ctx = document.getElementById('grafikPerbandingan');
    if (ctx) {
        <?php 
        $kelas_data = [];
        $pelanggaran_data = [];
        $reward_data = [];
        if (!empty($laporan) && is_array($laporan)) {
            $kelas_data = array_map(function($r) { return htmlspecialchars($r['rombel_nama'] ?? '-'); }, $laporan);
            $pelanggaran_data = array_map(function($r) { return (int)($r['jumlah_pelanggaran'] ?? 0); }, $laporan);
            $reward_data = array_map(function($r) { return (int)($r['jumlah_reward'] ?? 0); }, $laporan);
        }
        ?>
        const kelas = <?= json_encode($kelas_data) ?>;
        const pelanggaran = <?= json_encode($pelanggaran_data) ?>;
        const reward = <?= json_encode($reward_data) ?>;
        
        if (kelas.length > 0) {
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: kelas,
                    datasets: [
                        {
                            label: 'Pelanggaran',
                            data: pelanggaran,
                            backgroundColor: 'rgba(239, 68, 68, 0.8)',
                            borderColor: 'rgba(239, 68, 68, 1)',
                            borderWidth: 1
                        },
                        {
                            label: 'Reward',
                            data: reward,
                            backgroundColor: 'rgba(16, 185, 129, 0.8)',
                            borderColor: 'rgba(16, 185, 129, 1)',
                            borderWidth: 1
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { 
                            position: 'top',
                            labels: {
                                usePointStyle: true,
                                padding: 15,
                                font: {
                                    size: 13,
                                    weight: '600'
                                }
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.8)',
                            padding: 12,
                            titleFont: {
                                size: 14,
                                weight: 'bold'
                            },
                            bodyFont: {
                                size: 13
                            }
                        }
                    },
                    scales: {
                        y: { 
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            },
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        }
    }
})();
</script>

