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
        padding: 2rem 2.5rem;
        color: white;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px -5px rgba(245, 158, 11 0.15);
    }

    .p-card {
        background: white;
        border-radius: 20px;
        border: none;
        box-shadow: var(--card-shadow);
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
        font-size: 0.7rem;
        letter-spacing: 0.025em;
        padding: 10px 5px;
        border-bottom: 1px solid #f1f5f9;
        text-align: center;
        vertical-align: middle;
    }

    .table-premium tbody td {
        padding: 8px 5px;
        text-align: center;
        font-size: 0.85rem;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .text-left {
        text-align: left !important;
    }

    .status-cell {
        font-weight: bold;
    }
    .status-cell-H { color: var(--p-success); }
    .status-cell-I { color: var(--p-info); }
    .status-cell-S { color: var(--p-warning); }
    .status-cell-A { color: var(--p-danger); }
    .status-cell-empty { color: #cbd5e1; }
</style>

<div class="pengguna-body">
    <!-- Header Section -->
    <div class="premium-hero d-flex flex-column flex-md-row justify-content-between align-items-center gap-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <a href="<?= base_url('kokurikuler/proses_absen/' . $rombel->rombel_id) ?>" class="text-white text-decoration-none small fw-bold">
                    <i class="bi bi-chevron-left"></i> Kembali ke Presensi
                </a>
            </div>
            <h2 class="fw-bold mb-0">Rekap Absensi Ko-Kurikuler: <?= htmlspecialchars($rombel->rombel_nama) ?> 📊</h2>
        </div>
    </div>

    <!-- Attendance Matrix Table -->
    <div class="p-card table-premium shadow-sm p-4" style="border-top: 4px solid var(--p-warning);">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h5 class="fw-bold mb-1 text-dark">Laporan Kehadiran Siswa (Pertemuan 1-20)</h5>
                <p class="text-muted small mb-0">Rekapitulasi total presensi Ko-Kurikuler per siswa.</p>
            </div>
            <button onclick="window.print()" class="btn btn-outline-dark btn-premium shadow-sm">
                <i class="bi bi-printer"></i> Cetak / PDF
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0" style="width: 100%;">
                <thead>
                    <tr class="table-light">
                        <th rowspan="2" style="width: 40px;">No</th>
                        <th rowspan="2" class="text-left" style="min-width: 180px;">Nama Siswa</th>
                        <th rowspan="2" style="width: 60px;">L/P</th>
                        <th colspan="20">Pertemuan Ke-</th>
                        <th colspan="4">Total</th>
                    </tr>
                    <tr class="table-light">
                        <?php for ($i = 1; $i <= 20; $i++): ?>
                        <th style="width: 32px; font-size: 0.65rem;"><?= $i ?></th>
                        <?php endfor; ?>
                        <th style="width: 35px; color: var(--p-success);">H</th>
                        <th style="width: 35px; color: var(--p-warning);">S</th>
                        <th style="width: 35px; color: var(--p-info);">I</th>
                        <th style="width: 35px; color: var(--p-danger);">A</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($students as $s): 
                        $total_h = 0;
                        $total_s = 0;
                        $total_i = 0;
                        $total_a = 0;
                    ?>
                    <tr>
                        <td class="fw-bold text-muted"><?= $no++ ?></td>
                        <td class="text-left fw-semibold text-dark">
                            <?= htmlspecialchars($s['nama']) ?>
                            <div class="extra-small text-muted" style="font-size: 0.7rem; font-weight: normal;">NIM: <?= $s['nim'] ?></div>
                        </td>
                        <td>
                            <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-2 py-1" style="font-size: 0.65rem;">
                                <?= strtoupper($s['jenis_kelamin'] ?? '') ?>
                            </span>
                        </td>
                        <?php for ($i = 1; $i <= 20; $i++): 
                            $status = $s['absensi'][$i];
                            $display = '-';
                            $class = 'status-cell-empty';
                            
                            if ($status == 'Hadir') {
                                $display = 'H';
                                $class = 'status-cell-H';
                                $total_h++;
                            } elseif ($status == 'Sakit') {
                                $display = 'S';
                                $class = 'status-cell-S';
                                $total_s++;
                            } elseif ($status == 'Izin') {
                                $display = 'I';
                                $class = 'status-cell-I';
                                $total_i++;
                            } elseif ($status == 'Alpha') {
                                $display = 'A';
                                $class = 'status-cell-A';
                                $total_a++;
                            }
                        ?>
                        <td class="status-cell <?= $class ?>"><?= $display ?></td>
                        <?php endfor; ?>
                        <td class="fw-bold text-success bg-success bg-opacity-5"><?= $total_h ?></td>
                        <td class="fw-bold text-warning bg-warning bg-opacity-5"><?= $total_s ?></td>
                        <td class="fw-bold text-info bg-info bg-opacity-5"><?= $total_i ?></td>
                        <td class="fw-bold text-danger bg-danger bg-opacity-5"><?= $total_a ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
