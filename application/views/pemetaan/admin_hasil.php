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
</style>

<div class="pengguna-body">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-end mb-4 border-bottom pb-3">
        <div>
            <h2 class="fw-bold mb-1 text-dark"><?= $title ?></h2>
            <p class="text-muted mb-0">Laporan komprehensif analisis passion, rekomendasi kelas, dan status tes siswa.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= site_url('pemetaan_admin') ?>" class="btn btn-light border shadow-sm">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <a href="<?= site_url('pemetaan_admin/export_laporan') ?>" class="btn btn-success shadow-sm">
                <i class="bi bi-file-earmark-excel-fill"></i> Export Excel
            </a>
        </div>
    </div>

    <?php
    $stat_rekomendasi = ['MIPA (Sains)' => 0, 'IPS (Sosial)' => 0, 'IPS / Bahasa' => 0, 'Campuran / Lintas Minat' => 0, 'Belum Terpetakan' => 0];
    $stat_status = ['Selesai' => 0, 'Mengerjakan' => 0, 'Belum Mulai' => 0];
    $skor_total = ['Literasi' => 0, 'Numerasi' => 0, 'Exact' => 0, 'Bahasa' => 0];
    $count_skor = 0;
    $count_kuesioner = 0;

    if (!empty($laporan)) {
        foreach ($laporan as $row) {
            $rek = $row->rekomendasi_kelas;
            if ($rek) {
                if (isset($stat_rekomendasi[$rek])) $stat_rekomendasi[$rek]++;
                else $stat_rekomendasi[$rek] = 1;
            } else {
                $stat_rekomendasi['Belum Terpetakan']++;
            }
            
            if (!empty($row->minat_mapel)) {
                $count_kuesioner++;
            }

            if ($row->is_selesai == '1') $stat_status['Selesai']++;
            elseif ($row->waktu_mulai) $stat_status['Mengerjakan']++;
            else $stat_status['Belum Mulai']++;

            if ($row->is_selesai == '1') {
                $skor_total['Literasi'] += $row->skor_literasi;
                $skor_total['Numerasi'] += $row->skor_numerasi;
                $skor_total['Exact'] += $row->skor_exact;
                $skor_total['Bahasa'] += $row->skor_bahasa;
                $count_skor++;
            }
        }
    }
    $avg_literasi = $count_skor > 0 ? round($skor_total['Literasi'] / $count_skor, 1) : 0;
    $avg_numerasi = $count_skor > 0 ? round($skor_total['Numerasi'] / $count_skor, 1) : 0;
    $avg_exact = $count_skor > 0 ? round($skor_total['Exact'] / $count_skor, 1) : 0;
    $avg_bahasa = $count_skor > 0 ? round($skor_total['Bahasa'] / $count_skor, 1) : 0;
    
    $total_siswa = count($laporan);
    $sudah_kuesioner = $count_kuesioner;
    $belum_kuesioner = $total_siswa - $sudah_kuesioner;
    ?>

    <!-- Summary Cards -->
    <div class="row mb-4 g-4">
        <div class="col-md-4">
            <div class="p-card p-4 shadow-sm text-center" style="border-left: 5px solid var(--p-info);">
                <div class="text-muted fw-bold mb-2" style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">Total Siswa</div>
                <h2 class="fw-bold text-dark mb-0 display-6"><?= $total_siswa ?></h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-card p-4 shadow-sm text-center" style="border-left: 5px solid var(--p-success);">
                <div class="text-muted fw-bold mb-2" style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">Sudah Isi Kuesioner</div>
                <h2 class="fw-bold text-success mb-0 display-6"><?= $sudah_kuesioner ?></h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-card p-4 shadow-sm text-center" style="border-left: 5px solid var(--p-danger);">
                <div class="text-muted fw-bold mb-2" style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">Belum Isi Kuesioner</div>
                <h2 class="fw-bold text-danger mb-0 display-6"><?= $belum_kuesioner ?></h2>
            </div>
        </div>
    </div>

    <!-- Statistics Section -->
    <div class="row mb-4 g-4">
        <!-- Rekomendasi Kelas -->
        <div class="col-md-4">
            <div class="p-card h-100 p-3 shadow-sm" style="border-top: 4px solid var(--p-primary);">
                <h6 class="fw-bold text-center mb-3">Rekomendasi Kelas</h6>
                <div style="position: relative; height:200px; width:100%">
                    <canvas id="chartRekomendasi"></canvas>
                </div>
            </div>
        </div>
        <!-- Status Tes -->
        <div class="col-md-4">
            <div class="p-card h-100 p-3 shadow-sm" style="border-top: 4px solid var(--p-warning);">
                <h6 class="fw-bold text-center mb-3">Status Tes</h6>
                <div style="position: relative; height:200px; width:100%">
                    <canvas id="chartStatus"></canvas>
                </div>
            </div>
        </div>
        <!-- Rata-rata Skor -->
        <div class="col-md-4">
            <div class="p-card h-100 p-3 shadow-sm" style="border-top: 4px solid var(--p-info);">
                <h6 class="fw-bold text-center mb-3">Rata-rata Skor (Selesai)</h6>
                <div style="position: relative; height:200px; width:100%">
                    <canvas id="chartSkor"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Table -->
    <div class="p-card table-premium shadow-sm mb-4" style="border-top: 4px solid var(--p-success);">
        <div class="card-header bg-white border-bottom-0 py-3">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="input-group shadow-sm" style="border-radius: 12px; overflow: hidden;">
                        <span class="input-group-text bg-white border-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" id="searchSiswa" class="form-control border-0 bg-white" placeholder="Cari Nama atau NIM Siswa..." style="box-shadow: none;">
                    </div>
                </div>
                <div class="col-md-4">
                    <select id="filterKuesioner" class="form-select shadow-sm border-0" style="border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                        <option value="semua">Semua Status Kuesioner</option>
                        <option value="sudah">Sudah Isi Kuesioner</option>
                        <option value="belum">Belum Isi Kuesioner</option>
                    </select>
                </div>
                <div class="col-md-4 text-md-end">
                    <button type="button" class="btn btn-primary rounded-pill shadow-sm fw-bold px-4" onclick="cetakLaporan()">
                        <i class="bi bi-printer-fill me-2"></i> Cetak Daftar Siswa
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" style="width:100%">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 50px;">#</th>
                            <th class="text-start">NIM</th>
                            <th class="text-start">Nama Siswa</th>
                            <th class="text-start">Kuesioner Minat</th>
                            <th class="text-start">Analisis Passion</th>
                            <th class="text-center">Rekomendasi Kelas</th>
                            <th class="text-center">Status Tes</th>
                            <th class="text-center">Literasi</th>
                            <th class="text-center">Numerasi</th>
                            <th class="text-center">Exact</th>
                            <th class="text-center">Bahasa</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($laporan)): ?>
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <i class="bi bi-inbox" style="font-size: 3rem; opacity: 0.2;"></i>
                                <p class="text-muted mt-3 mb-0">Belum ada data pemetaan siswa kelas X.</p>
                            </td>
                        </tr>
                        <?php else: ?>
                            <?php $no=1; foreach($laporan as $row): 
                                $status_kuesioner = !empty($row->minat_mapel) ? 'sudah' : 'belum';
                            ?>
                            <tr class="row-siswa" data-kuesioner="<?= $status_kuesioner ?>">
                                <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                                <td class="text-start"><span class="badge bg-light text-dark shadow-sm"><?= htmlspecialchars($row->nim) ?></span></td>
                                <td class="text-start">
                                    <div class="fw-bold text-dark fs-6"><?= htmlspecialchars($row->nama) ?></div>
                                    <small class="text-muted"><i class="bi bi-person-badge me-1"></i> <?= htmlspecialchars($row->kelas) ?> (<?= strtoupper($row->jenis_kelamin) ?>)</small>
                                </td>
                                <td class="text-start small">
                                    <div class="text-muted mb-1"><i class="bi bi-book me-1"></i> <strong>Mapel:</strong> <span class="text-dark"><?= $row->minat_mapel ? htmlspecialchars($row->minat_mapel) : '-' ?></span></div>
                                    <div class="text-muted mb-1"><i class="bi bi-briefcase me-1"></i> <strong>Cita-cita:</strong> <span class="text-dark"><?= $row->minat_citacita ? htmlspecialchars($row->minat_citacita) : '-' ?></span></div>
                                    <div class="text-muted mb-1"><i class="bi bi-building me-1"></i> <strong>Rencana:</strong> <span class="text-dark"><?= $row->minat_kuliah ? htmlspecialchars($row->minat_kuliah) : '-' ?></span></div>
                                    <?php if($row->jurusan_kuliah): ?>
                                    <div class="text-muted mb-1"><i class="bi bi-mortarboard me-1"></i> <strong>Jurusan:</strong> <span class="text-dark"><?= htmlspecialchars($row->jurusan_kuliah) ?></span></div>
                                    <?php endif; ?>
                                    <?php if($row->peringkat_smp): ?>
                                    <div class="text-muted"><i class="bi bi-award me-1"></i> <strong>10 Besar SMP:</strong> <span class="text-dark"><?= htmlspecialchars($row->peringkat_smp) ?></span></div>
                                    <?php endif; ?>
                                </td>
                                <td class="text-start">
                                    <span class="small fw-bold text-primary"><i class="bi bi-stars me-1"></i> <?= htmlspecialchars($row->passion) ?></span>
                                </td>
                                <td class="text-center align-middle">
                                    <?php if(strpos($row->rekomendasi_kelas, 'MIPA') !== false): ?>
                                        <span class="badge bg-primary rounded-pill px-3 py-2 shadow-sm"><i class="bi bi-calculator me-1"></i> <?= $row->rekomendasi_kelas ?></span>
                                    <?php elseif(strpos($row->rekomendasi_kelas, 'IPS') !== false): ?>
                                        <span class="badge bg-success rounded-pill px-3 py-2 shadow-sm"><i class="bi bi-globe-americas me-1"></i> <?= $row->rekomendasi_kelas ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary rounded-pill px-3 py-2 shadow-sm"><i class="bi bi-bezier2 me-1"></i> <?= $row->rekomendasi_kelas ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center align-middle">
                                    <?php if ($row->is_selesai == '1'): ?>
                                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1 border border-success"><i class="bi bi-check-circle-fill me-1"></i> Selesai</span>
                                    <?php elseif ($row->waktu_mulai): ?>
                                        <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3 py-1 border border-warning"><i class="bi bi-clock-history me-1"></i> Mengerjakan</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 py-1 border border-secondary"><i class="bi bi-dash-circle me-1"></i> Belum Mulai</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center align-middle">
                                    <span class="fw-bold fs-5 <?= $row->skor_literasi > 70 ? 'text-success' : 'text-primary' ?>"><?= $row->skor_literasi ?></span>
                                </td>
                                <td class="text-center align-middle">
                                    <span class="fw-bold fs-5 <?= $row->skor_numerasi > 70 ? 'text-success' : 'text-primary' ?>"><?= $row->skor_numerasi ?></span>
                                </td>
                                <td class="text-center align-middle">
                                    <span class="fw-bold fs-5 <?= $row->skor_exact > 70 ? 'text-success' : 'text-primary' ?>"><?= $row->skor_exact ?? 0 ?></span>
                                </td>
                                <td class="text-center align-middle">
                                    <span class="fs-5 fw-bold <?= $row->skor_bahasa > 50 ? 'text-success' : 'text-primary' ?>"><?= htmlspecialchars($row->skor_bahasa) ?></span>
                                </td>
                                <td class="text-center align-middle">
                                    <?php if ($row->waktu_mulai || $row->minat_kuliah): ?>
                                    <a href="<?= site_url('pemetaan_admin/reset_siswa/'.$row->nim) ?>" class="btn btn-sm btn-outline-danger rounded-pill shadow-sm" onclick="return confirm('Apakah Anda yakin ingin me-reset data pemetaan siswa ini? Siswa harus mengisi kuesioner dan tes dari awal lagi.')">
                                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                                    </a>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Live Search & Filter Logic
    const searchInput = document.getElementById('searchSiswa');
    const filterKuesioner = document.getElementById('filterKuesioner');
    const rows = document.querySelectorAll('.row-siswa');

    function filterTable() {
        const searchTerm = searchInput.value.toLowerCase();
        const kuesionerValue = filterKuesioner.value;

        rows.forEach(row => {
            const nama = row.querySelector('td:nth-child(3)').textContent.toLowerCase();
            const nim = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
            const statusKuesioner = row.getAttribute('data-kuesioner');

            const matchSearch = nim.includes(searchTerm) || nama.includes(searchTerm);
            const matchKuesioner = kuesionerValue === 'semua' || kuesionerValue === statusKuesioner;

            if (matchSearch && matchKuesioner) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    if (searchInput) searchInput.addEventListener('input', filterTable);
    if (filterKuesioner) filterKuesioner.addEventListener('change', filterTable);
});

function cetakLaporan() {
    const filter = document.getElementById('filterKuesioner').value;
    window.open('<?= base_url('pemetaan_admin/cetak_kuesioner?status=') ?>' + filter, '_blank');
}
</script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Data Rekomendasi
    const ctxRek = document.getElementById('chartRekomendasi').getContext('2d');
    new Chart(ctxRek, {
        type: 'doughnut',
        data: {
            labels: ['MIPA (Sains)', 'IPS (Sosial)', 'IPS / Bahasa', 'Campuran / Lintas Minat', 'Belum Terpetakan'],
            datasets: [{
                data: [<?= $stat_rekomendasi['MIPA (Sains)'] ?? 0 ?>, <?= $stat_rekomendasi['IPS (Sosial)'] ?? 0 ?>, <?= $stat_rekomendasi['IPS / Bahasa'] ?? 0 ?>, <?= $stat_rekomendasi['Campuran / Lintas Minat'] ?? 0 ?>, <?= $stat_rekomendasi['Belum Terpetakan'] ?? 0 ?>],
                backgroundColor: ['#4f46e5', '#10b981', '#f59e0b', '#6b7280', '#e5e7eb'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 10 } } }
            }
        }
    });

    // Data Status
    const ctxStat = document.getElementById('chartStatus').getContext('2d');
    new Chart(ctxStat, {
        type: 'pie',
        data: {
            labels: ['Selesai', 'Mengerjakan', 'Belum Mulai'],
            datasets: [{
                data: [<?= $stat_status['Selesai'] ?? 0 ?>, <?= $stat_status['Mengerjakan'] ?? 0 ?>, <?= $stat_status['Belum Mulai'] ?? 0 ?>],
                backgroundColor: ['#10b981', '#f59e0b', '#94a3b8'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 10 } } }
            }
        }
    });

    // Data Skor
    const ctxSkor = document.getElementById('chartSkor').getContext('2d');
    new Chart(ctxSkor, {
        type: 'bar',
        data: {
            labels: ['Literasi', 'Numerasi', 'Exact', 'Bahasa'],
            datasets: [{
                label: 'Rata-rata Skor',
                data: [<?= $avg_literasi ?>, <?= $avg_numerasi ?>, <?= $avg_exact ?>, <?= $avg_bahasa ?>],
                backgroundColor: ['#0ea5e9', '#8b5cf6', '#ec4899', '#f43f5e'],
                borderRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: true, max: 100 }
            }
        }
    });
});
</script>
