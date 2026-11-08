<?php
// Prepare data for Chart.js
$labels = [];
$sudah_memilih = [];
$belum_memilih = [];
$partisipasi = [];

if (isset($active_classes_stats) && !empty($active_classes_stats)) {
    foreach ($active_classes_stats as $c) {
        $labels[] = $c->rombel_nama ?: 'Tanpa Kelas';
        $sudah_memilih[] = (int)$c->sudah_memilih;
        $belum = $c->total_siswa - $c->sudah_memilih;
        $belum_memilih[] = $belum;
        $partisipasi[] = $c->total_siswa > 0 ? round(($c->sudah_memilih / $c->total_siswa) * 100, 1) : 0;
    }
}
?>

<div class="container-fluid py-4" style="background-color: #f8fafc; min-height: 100vh;">
    <div class="container">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <a href="<?= base_url('pilketos/admin') ?>" class="btn btn-light rounded-pill border shadow-sm px-4 fw-bold text-secondary">
                    <i class="bi bi-arrow-left me-2"></i> Kembali
                </a>
            </div>
            <div class="text-center">
                <h3 class="fw-bold text-primary mb-0"><i class="bi bi-bar-chart-line-fill me-2"></i> Laporan Partisipasi Siswa</h3>
                <p class="text-muted mb-0">Hanya menampilkan Kelas Aktif pada Tahun Ajaran saat ini</p>
            </div>
            <div>
                <button id="fullscreenBtn" class="btn btn-warning rounded-pill border shadow-sm px-4 fw-bold me-2 text-dark">
                    <i class="bi bi-arrows-fullscreen me-2"></i> Layar Penuh
                </button>
                <button onclick="window.print()" class="btn btn-primary rounded-pill border shadow-sm px-4 fw-bold">
                    <i class="bi bi-printer-fill me-2"></i> Cetak Laporan
                </button>
            </div>
        </div>

        <!-- Chart Section -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
            <div class="card-header bg-white py-3 border-bottom-0">
                <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-graph-up text-primary me-2"></i> Grafik Partisipasi Pemilih Per Kelas</h5>
            </div>
            <div class="card-body">
                <div style="height: 400px; width: 100%;">
                    <canvas id="partisipasiChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Table Section -->
        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
            <div class="card-header bg-primary text-white py-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-table me-2"></i> Detail Data Partisipasi Siswa</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="py-3 px-4">Kelas</th>
                                <th class="text-center py-3">Total Siswa</th>
                                <th class="text-center py-3">Sudah Memilih</th>
                                <th class="text-center py-3">Belum Memilih</th>
                                <th class="text-center py-3" style="width: 200px;">Tingkat Partisipasi</th>
                            </tr>
                        </thead>
                        <tbody id="voterTableBody">
                            <?php if(isset($active_classes_stats) && !empty($active_classes_stats)): ?>
                                <?php foreach($active_classes_stats as $k): 
                                    $belum = $k->total_siswa - $k->sudah_memilih;
                                    $persen = $k->total_siswa > 0 ? round(($k->sudah_memilih / $k->total_siswa) * 100, 1) : 0;
                                    $bg_color = $persen == 100 ? 'bg-success' : ($persen >= 50 ? 'bg-info' : 'bg-warning text-dark');
                                ?>
                                <tr>
                                    <td class="px-4 fw-bold text-dark"><?= htmlspecialchars($k->rombel_nama ?: 'Tanpa Kelas') ?></td>
                                    <td class="text-center fw-bold"><?= $k->total_siswa ?></td>
                                    <td class="text-center text-success fw-bold"><?= $k->sudah_memilih ?></td>
                                    <td class="text-center text-danger fw-bold"><?= $belum ?></td>
                                    <td class="text-center px-4">
                                        <div class="d-flex align-items-center justify-content-between gap-2">
                                            <div class="progress flex-grow-1" style="height: 8px;">
                                                <div class="progress-bar <?= $bg_color ?>" role="progressbar" style="width: <?= $persen ?>%" aria-valuenow="<?= $persen ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <span class="badge <?= $bg_color ?>" style="min-width: 50px;"><?= $persen ?>%</span>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="bi bi-folder-x fs-1 mb-2 d-block text-secondary"></i>
                                        Belum ada data siswa untuk tahun ajaran aktif.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
    /* Hide standard dashboard elements for a clean report view */
    .sidebar { display: none !important; }
    .top-header { display: none !important; }
    .mobile-header { display: none !important; }
    body { padding-left: 0 !important; padding-top: 0 !important; background-color: #f8fafc; }
    
    @media print {
        body { background-color: white !important; }
        .container-fluid { background-color: white !important; padding: 0 !important; }
        .btn, .shadow-sm { box-shadow: none !important; }
        .card { border: 1px solid #dee2e6 !important; }
        .btn { display: none !important; }
        a { text-decoration: none !important; }
    }
</style>

<!-- Load Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const ctx = document.getElementById('partisipasiChart').getContext('2d');
    
    // Data PHP to JS
    let labels = <?= json_encode($labels) ?>;
    let dataSudah = <?= json_encode($sudah_memilih) ?>;
    let dataBelum = <?= json_encode($belum_memilih) ?>;

    const partisipasiChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Sudah Memilih',
                    data: dataSudah,
                    backgroundColor: 'rgba(25, 135, 84, 0.8)', // bs-success
                    borderColor: 'rgb(25, 135, 84)',
                    borderWidth: 1,
                    borderRadius: 4
                },
                {
                    label: 'Belum Memilih',
                    data: dataBelum,
                    backgroundColor: 'rgba(220, 53, 69, 0.8)', // bs-danger
                    borderColor: 'rgb(220, 53, 69)',
                    borderWidth: 1,
                    borderRadius: 4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            scales: {
                x: {
                    stacked: true,
                    grid: {
                        display: false
                    },
                    ticks: {
                        autoSkip: false,
                        maxRotation: 45,
                        minRotation: 45
                    }
                },
                y: {
                    stacked: true,
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Jumlah Siswa'
                    }
                }
            },
            plugins: {
                legend: {
                    position: 'top',
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            if (context.parsed.y !== null) {
                                label += context.parsed.y + ' Siswa';
                            }
                            return label;
                        }
                    }
                }
            }
        }
    });

    // Auto Refresh Logic (AJAX) - 10 Detik
    setInterval(() => {
        fetch('<?= base_url('pilketos/get_laporan_pemilih_data') ?>')
            .then(res => res.json())
            .then(data => {
                if(data && !data.error) {
                    let newLabels = [];
                    let newSudah = [];
                    let newBelum = [];
                    let tbodyHtml = '';
                    
                    if (data.length > 0) {
                        data.forEach(k => {
                            let namaKelas = k.rombel_nama ? k.rombel_nama : 'Tanpa Kelas';
                            let totalSiswa = parseInt(k.total_siswa);
                            let sudah = parseInt(k.sudah_memilih);
                            let belum = totalSiswa - sudah;
                            let persen = totalSiswa > 0 ? Math.round((sudah / totalSiswa) * 100) : 0;
                            let bgColor = persen === 100 ? 'bg-success' : (persen >= 50 ? 'bg-info' : 'bg-warning text-dark');
                            
                            newLabels.push(namaKelas);
                            newSudah.push(sudah);
                            newBelum.push(belum);
                            
                            tbodyHtml += `
                                <tr>
                                    <td class="px-4 fw-bold text-dark">${namaKelas}</td>
                                    <td class="text-center fw-bold">${totalSiswa}</td>
                                    <td class="text-center text-success fw-bold">${sudah}</td>
                                    <td class="text-center text-danger fw-bold">${belum}</td>
                                    <td class="text-center px-4">
                                        <div class="d-flex align-items-center justify-content-between gap-2">
                                            <div class="progress flex-grow-1" style="height: 8px;">
                                                <div class="progress-bar ${bgColor}" role="progressbar" style="width: ${persen}%" aria-valuenow="${persen}" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <span class="badge ${bgColor}" style="min-width: 50px;">${persen}%</span>
                                        </div>
                                    </td>
                                </tr>
                            `;
                        });
                    } else {
                        tbodyHtml = `<tr><td colspan="5" class="text-center py-5 text-muted">Belum ada data siswa untuk tahun ajaran aktif.</td></tr>`;
                    }
                    
                    // Update Table
                    document.getElementById('voterTableBody').innerHTML = tbodyHtml;
                    
                    // Update Chart smoothly
                    partisipasiChart.data.labels = newLabels;
                    partisipasiChart.data.datasets[0].data = newSudah;
                    partisipasiChart.data.datasets[1].data = newBelum;
                    partisipasiChart.update();
                }
            })
            .catch(err => console.error('Error fetching live data:', err));
    }, 10000); // 10000 ms = 10 detik

    // Fullscreen Logic
    const fullscreenBtn = document.getElementById('fullscreenBtn');
    const icon = fullscreenBtn.querySelector('i');
    
    fullscreenBtn.addEventListener('click', function() {
        if (!document.fullscreenElement) {
            document.documentElement.requestFullscreen().catch(err => {
                alert(`Gagal memasuki mode layar penuh: ${err.message}`);
            });
            icon.classList.remove('bi-arrows-fullscreen');
            icon.classList.add('bi-fullscreen-exit');
            fullscreenBtn.innerHTML = '<i class="bi bi-fullscreen-exit me-2"></i> Keluar Layar Penuh';
        } else {
            if (document.exitFullscreen) {
                document.exitFullscreen();
                icon.classList.remove('bi-fullscreen-exit');
                icon.classList.add('bi-arrows-fullscreen');
                fullscreenBtn.innerHTML = '<i class="bi bi-arrows-fullscreen me-2"></i> Layar Penuh';
            }
        }
    });
    
    // Listen for escape key or other fullscreen exits
    document.addEventListener('fullscreenchange', (event) => {
        if (!document.fullscreenElement) {
            fullscreenBtn.innerHTML = '<i class="bi bi-arrows-fullscreen me-2"></i> Layar Penuh';
        }
    });
});
</script>
