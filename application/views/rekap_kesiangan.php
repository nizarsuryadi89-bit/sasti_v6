<style>
    :root {
        --k-primary: #f59e0b;
        --k-dark: #1e293b;
        --k-light: #f8fafc;
        --k-danger: #ef4444;
        --card-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
    }

    .pengguna-body {
        background: #f8fafc;
        min-height: 100vh;
        padding: 1.5rem;
        font-family: 'Inter', sans-serif;
    }

    .premium-hero {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #334155 100%);
        border-radius: 24px;
        padding: 2.5rem;
        color: white;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px -5px rgba(15, 23, 42, 0.3);
    }

    .premium-hero::after {
        content: '';
        position: absolute;
        right: -5%;
        bottom: -10%;
        width: 250px;
        height: 250px;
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

    .stat-pill {
        display: flex;
        align-items: center;
        padding: 1.25rem;
        gap: 1rem;
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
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
        color: var(--k-dark);
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.025em;
        padding: 1.25rem 1rem;
        border-bottom: 1px solid #f1f5f9;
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

    @media (max-width: 768px) {
        .rekap-body {
            padding: 1rem;
        }

        .premium-hero {
            padding: 1.5rem;
            text-align: center;
        }
    }
</style>

<?php
$total_kesiangan = array_sum(array_column($rekap_kesiangan_per_kelas, 'jumlah_kesiangan'));
$total_kelas = count($rekap_kesiangan_per_kelas);
$kelas_bermasalah = count(array_filter($rekap_kesiangan_per_kelas, function ($item) {
    return $item->jumlah_kesiangan > 0; }));
?>

<div class="pengguna-body">
    <!-- Header Section -->
    <?php
    ob_start();
    ?>
    <button type="button" class="btn btn-outline-primary bg-white shadow-sm fw-bold rounded-pill px-3 me-2" data-bs-toggle="modal" data-bs-target="#modalSOP">
        <i class="bi bi-info-circle-fill me-1"></i> Panduan
    </button>
    <button class="btn btn-warning shadow-sm fw-bold text-dark rounded-pill px-3 me-2" onclick="exportToExcel()">
        <i class="bi bi-file-earmark-excel-fill me-1"></i> Excel
    </button>
    <a href="javascript:history.back()" class="btn btn-dark shadow-sm fw-bold rounded-pill px-3">
        <i class="bi bi-arrow-left-circle me-1"></i> Kembali
    </a>
    <?php
    $header_actions = ob_get_clean();

    $this->load->view('components/header', [
        'title' => 'Monitoring Kesiangan ⏰',
        'subtitle' => 'Analisis data keterlambatan siswa per kelas - Tahun Akademik ' . (isset($tahun) ? $tahun : date('Y')),
        'actions' => $header_actions
    ]);
    ?>

    <!-- Quick Stats -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="p-card stat-pill">
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.65rem;">Total
                        Kesiangan</small>
                    <span class="fw-bold fs-5"><?= number_format($total_kesiangan) ?></span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-card stat-pill">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-building"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.65rem;">Total
                        Kelas</small>
                    <span class="fw-bold fs-5"><?= $total_kelas ?></span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-card stat-pill">
                <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.65rem;">Kelas
                        Bermasalah</small>
                    <span class="fw-bold fs-5"><?= $kelas_bermasalah ?></span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-card stat-pill">
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.65rem;">Periode
                        Aktif</small>
                    <span class="fw-bold fs-5"><?= isset($tahun) ? $tahun : date('Y') ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="row g-4">
        <!-- Main Table & Search -->
        <div class="col-lg-8">
            <div class="p-card mb-4 p-4 border-0">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 mb-4">
                    <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-funnel-fill text-warning me-2"></i>Daftar
                        Kesiangan Per Kelas</h5>
                    <div class="input-group" style="max-width: 300px;">
                        <span class="input-group-text bg-light border-0 ps-3"><i
                                class="bi bi-search text-muted"></i></span>
                        <input type="text" id="searchInput" class="form-control bg-light border-0 py-2 small"
                            placeholder="Cari kelas/wali kelas...">
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="tabel-rekap" class="table table-hover table-premium mb-0">
                        <thead>
                            <tr>
                                <th class="text-center">#</th>
                                <th>Informasi Rombel</th>
                                <th class="text-center">Jumlah</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($rekap_kesiangan_per_kelas)): ?>
                                <?php $no = 1;
                                foreach ($rekap_kesiangan_per_kelas as $row): ?>
                                    <?php
                                    $status = '';
                                    $statusClass = '';
                                    if ($row->jumlah_kesiangan == 0) {
                                        $status = 'Baik';
                                        $statusClass = 'success';
                                    } elseif ($row->jumlah_kesiangan <= 5) {
                                        $status = 'Ringan';
                                        $statusClass = 'warning';
                                    } elseif ($row->jumlah_kesiangan <= 15) {
                                        $status = 'Sedang';
                                        $statusClass = 'danger';
                                    } else {
                                        $status = 'Kritis';
                                        $statusClass = 'dark';
                                    }
                                    ?>
                                    <tr class="data-row" data-kesiangan="<?= $row->jumlah_kesiangan ?>">
                                        <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                                        <td>
                                            <div class="fw-bold text-dark"><?= html_escape($row->rombel_nama) ?></div>
                                            <small class="text-muted"><i class="bi bi-person-badge me-1"></i>
                                                <?= html_escape(isset($row->nama_walikelas) ? $row->nama_walikelas : 'N/A') ?></small>
                                        </td>
                                        <td class="text-center">
                                            <span
                                                class="badge bg-light text-dark border px-3 py-2 fw-bold"><?= $row->jumlah_kesiangan ?>
                                                Siswa</span>
                                        </td>
                                        <td class="text-center">
                                            <span
                                                class="badge bg-<?= $statusClass ?> bg-opacity-10 text-<?= $statusClass ?> rounded-pill px-3 py-2 fw-bold text-uppercase"
                                                style="font-size: 0.65rem;">
                                                <?= $status ?>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sm">
                                                <a href="<?= base_url('surat/detail_kesiangan_kelas/' . $row->rombel_id . '?tahun=' . $tahun . '&semester=' . $semester) ?>"
                                                    class="btn btn-outline-warning px-3 rounded-pill-start">
                                                    <i class="bi bi-eye"></i> Detail
                                                </a>
                                                <button
                                                    onclick="showQuickStats('<?= addslashes($row->rombel_nama) ?>', <?= $row->jumlah_kesiangan ?>, '<?= addslashes(isset($row->nama_walikelas) ? $row->nama_walikelas : 'N/A') ?>')"
                                                    class="btn btn-outline-warning px-3 rounded-pill-end">
                                                    <i class="bi bi-graph-up"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Sidebar: Filter & Trends -->
        <div class="col-lg-4">
            <!-- Filter Card -->
            <div class="p-card mb-4 p-4 bg-light border-0">
                <h6 class="fw-bold mb-3 text-dark"><i class="bi bi-calendar-event text-warning me-2"></i>Filter Periode
                </h6>
                <form action="<?= base_url('surat/rekap_kesiangan') ?>" method="get">
                    <div class="mb-3">
                        <select name="semester" id="semester" class="form-select border-0 shadow-sm"
                            onchange="this.form.submit()">
                            <option value="ganjil" <?= (isset($semester) && $semester == 'ganjil') ? 'selected' : '' ?>>Semester Ganjil (Jul - Des)</option>
                            <option value="genap" <?= (isset($semester) && $semester == 'genap') ? 'selected' : '' ?>>Semester Genap (Jan - Jun)</option>
                        </select>
                    </div>
                </form>
            </div>

            <!-- Trends Card -->
            <div class="p-card p-4 h-100">
                <h6 class="fw-bold mb-4 text-dark"><i class="bi bi-bar-chart-fill text-warning me-2"></i>Tren Bulanan
                </h6>
                <div style="height: 250px;">
                    <canvas id="chartBulanan"></canvas>
                </div>
                <div class="mt-4 border-top pt-3">
                    <div class="alert alert-warning border-0 rounded-4 small">
                        <i class="bi bi-lightbulb me-2"></i> <b>Wawasan:</b> Bulan dengan kesiangan tertinggi memerlukan
                        perhatian khusus dari Guru BK.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal SOP Guide -->
<div class="modal fade" id="modalSOP" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
            <div class="modal-header bg-warning border-0 p-4">
                <h5 class="modal-title fw-bold text-dark"><i class="bi bi-shield-check-fill me-2"></i> SOP Monitoring
                    Kesiangan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-light rounded-4">
                            <i class="bi bi-search fs-1 text-warning mb-2"></i>
                            <h6 class="fw-bold">Pemantauan</h6>
                            <p class="small text-muted mb-0">Lakukan pemantauan rutin terhadap kelas dengan status
                                "Kritis".</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-light rounded-4">
                            <i class="bi bi-journal-text fs-1 text-warning mb-2"></i>
                            <h6 class="fw-bold">Pelaporan</h6>
                            <p class="small text-muted mb-0">Eksport data bulanan untuk dilaporkan dalam rapat
                                kedisiplinan.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-light rounded-4">
                            <i class="bi bi-people fs-1 text-warning mb-2"></i>
                            <h6 class="fw-bold">Pembinaan</h6>
                            <p class="small text-muted mb-0">Gunakan data ini sebagai basis konseling wali kelas &
                                siswa.</p>
                        </div>
                    </div>
                </div>
                <div class="bg-dark text-white p-4 rounded-4 mt-4">
                    <h6 class="fw-bold mb-2"><i class="bi bi-info-circle text-warning me-2"></i> Ambang Batas Status:
                    </h6>
                    <ul class="mb-0 small">
                        <li><b>Ringan (1-5):</b> Monitoring pasif.</li>
                        <li><b>Sedang (6-15):</b> Peringatan lisan wali kelas.</li>
                        <li><b>Kritis (>15):</b> Panggilan khusus BK & Orang Tua.</li>
                    </ul>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 pt-0">
                <button type="button" class="btn btn-warning w-100 py-3 fw-bold rounded-pill shadow"
                    data-bs-dismiss="modal">Saya Mengerti</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Quick Stats -->
<div class="modal fade" id="modalQuickStats" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div id="quickStatsContent" class="modal-body p-0">
                <!-- Loaded via JS -->
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    $(document).ready(function () {
        // Search Functionality
        $("#searchInput").on("keyup", function () {
            var value = $(this).val().toLowerCase();
            $("#tabel-rekap tbody tr").filter(function () {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });

        // Chart initialization
        <?php
        if (isset($semester) && $semester == 'ganjil') {
            $bulan_labels = ['Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
        } else {
            $bulan_labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'];
        }
        $bulan_data = isset($tren_bulanan) ? $tren_bulanan : array_fill(0, 6, 0);
        ?>

        const ctx = document.getElementById('chartBulanan').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?= json_encode($bulan_labels) ?>,
                datasets: [{
                    label: 'Kesiangan',
                    data: <?= json_encode($bulan_data) ?>,
                    borderColor: '#f59e0b',
                    backgroundColor: 'rgba(245, 158, 11, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                    pointBackgroundColor: '#fff',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { display: false } },
                    x: { grid: { display: false } }
                }
            }
        });
    });

    function showQuickStats(namaKelas, jumlahKesiangan, namaWalikelas) {
        let status = ''; let statusClass = ''; let recomend = '';
        if (jumlahKesiangan == 0) { status = 'BAIK'; statusClass = 'success'; recomend = 'Pertahankan disiplin!'; }
        else if (jumlahKesiangan <= 5) { status = 'RINGAN'; statusClass = 'warning'; recomend = 'Pantau perkembangan.'; }
        else if (jumlahKesiangan <= 15) { status = 'SEDANG'; statusClass = 'danger'; recomend = 'Butuh pembinaan BK.'; }
        else { status = 'KRITIS'; statusClass = 'dark'; recomend = 'Tindakan darurat diperlukan!'; }

        const html = `
        <div class="bg-${statusClass} text-white p-4 text-center">
            <h6 class="mb-1 opacity-75">Statistik Cepat</h6>
            <h4 class="fw-bold mb-0">${namaKelas}</h4>
        </div>
        <div class="p-4">
            <div class="row g-3 mb-4 text-center">
                <div class="col-6">
                    <div class="bg-light p-3 rounded-4">
                        <small class="text-muted d-block">Jumlah</small>
                        <h4 class="fw-bold mb-0">${jumlahKesiangan}</h4>
                    </div>
                </div>
                <div class="col-6">
                    <div class="bg-light p-3 rounded-4">
                        <small class="text-muted d-block">Status</small>
                        <h4 class="text-${statusClass} fw-bold mb-0">${status}</h4>
                    </div>
                </div>
            </div>
            <div class="mb-4">
                <small class="text-muted d-block mb-1">Wali Kelas:</small>
                <div class="fw-bold text-dark">${namaWalikelas}</div>
            </div>
            <div class="alert alert-${statusClass} bg-opacity-10 border-0 rounded-4">
                <i class="bi bi-info-circle me-1"></i> ${recomend}
            </div>
            <button class="btn btn-dark w-100 py-3 rounded-pill fw-bold mt-2" data-bs-dismiss="modal">Tutup</button>
        </div>
    `;
        $("#quickStatsContent").html(html);
        const modal = new bootstrap.Modal(document.getElementById('modalQuickStats'));
        modal.show();
    }

    function exportToExcel() {
        alert('Menyiapkan file Excel... Mohon tunggu.');
        window.location.href = '<?= base_url("surat/rekap_kesiangan?export=excel&tahun=$tahun&semester=$semester") ?>';
    }
</script>