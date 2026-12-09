<?php defined('BASEPATH') or exit('No direct script access allowed');
$nilai_arr = is_array($nilai) ? $nilai : [];
$foto_url = (!empty($siswa['foto']) && file_exists(FCPATH . 'assets/images/siswa/' . $siswa['foto']))
    ? base_url('assets/images/siswa/' . $siswa['foto'])
    : '';
$nama_siswa = $siswa['nama'] ?? 'Siswa';
$nim_siswa = $siswa['nim'] ?? '-';
$nisn_siswa = $siswa['nisn'] ?? '-';
$kelas_siswa = $siswa['rombel_nama'] ?? ($siswa['kelas'] ?? '-');

$sem_totals = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0, 6 => 0];
$sem_counts = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0, 6 => 0];
foreach ($mapel_list as $m_key => $m_label) {
    for ($s = 1; $s <= 6; $s++) {
        $v = isset($nilai_arr[$m_key . '_' . $s]) ? (float) $nilai_arr[$m_key . '_' . $s] : 0;
        if ($v > 0) {
            $sem_totals[$s] += $v;
            $sem_counts[$s]++;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transkrip Nilai Semester 1-6 — <?= htmlspecialchars($nama_siswa) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        body { background: #f8fafc; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; color: #0f172a; }
        .hero-card { background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 65%, #2563eb 100%); color: #fff; border-radius: 16px; }
        .avatar-box { width: 58px; height: 58px; border-radius: 14px; overflow: hidden; background: rgba(255,255,255,0.15); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1.4rem; flex-shrink: 0; }
        .avatar-box img { width: 100%; height: 100%; object-fit: cover; }
        .sem-pill { background: #fff; border-radius: 12px; padding: 10px 12px; border: 1px solid #e2e8f0; }
        .tbl-transkrip th { font-size: 0.75rem; text-transform: uppercase; letter-spacing: .03em; background: #f1f5f9; color: #334155; white-space: nowrap; }
        .tbl-transkrip td { font-size: 0.85rem; vertical-align: middle; }
        .grade-badge { display: inline-block; min-width: 38px; padding: 2px 7px; border-radius: 8px; font-weight: 700; font-size: 0.82rem; }
        @media print {
            body { background: #fff; }
            .no-print { display: none !important; }
            .card { box-shadow: none !important; border: 1px solid #cbd5e1 !important; }
        }
    </style>
</head>
<body class="p-3">

<div class="container-fluid px-1">
    <!-- Header Siswa -->
    <div class="hero-card p-3 p-md-4 mb-3 shadow-sm d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="avatar-box border border-white border-opacity-25">
                <?php if ($foto_url !== ''): ?>
                    <img src="<?= $foto_url ?>" alt="Foto">
                <?php else: ?>
                    <?= strtoupper(substr($nama_siswa, 0, 1)) ?>
                <?php endif; ?>
            </div>
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                    <span class="badge bg-white bg-opacity-25 text-white rounded-pill">Kelas <?= htmlspecialchars($kelas_siswa) ?></span>
                    <span class="badge bg-warning text-dark rounded-pill">NIS: <?= htmlspecialchars($nim_siswa) ?></span>
                    <?php if ($nisn_siswa !== '-'): ?>
                        <span class="badge bg-info text-dark rounded-pill">NISN: <?= htmlspecialchars($nisn_siswa) ?></span>
                    <?php endif; ?>
                </div>
                <h5 class="fw-bold mb-0"><?= htmlspecialchars($nama_siswa) ?></h5>
                <small class="text-white-50">Rekap Capaian Nilai Semester 1 s.d. Semester 6</small>
            </div>
        </div>
        <div class="no-print">
            <button type="button" onclick="window.print()" class="btn btn-light btn-sm rounded-pill px-3 fw-bold text-primary shadow-sm">
                <i class="bi bi-printer-fill me-1"></i> Cetak Rekap Nilai
            </button>
        </div>
    </div>

    <!-- Ringkasan Rata-rata Per Semester (S1 - S6) -->
    <div class="row g-2 mb-3">
        <?php for ($s = 1; $s <= 6; $s++):
            $avg = $sem_counts[$s] > 0 ? round($sem_totals[$s] / $sem_counts[$s], 1) : 0;
        ?>
            <div class="col-4 col-md-2">
                <div class="sem-pill text-center shadow-sm h-100">
                    <div class="small text-muted fw-semibold">Semester <?= $s ?></div>
                    <div class="fs-5 fw-bold <?= $avg > 0 ? 'text-primary' : 'text-muted' ?>"><?= $avg > 0 ? $avg : '-' ?></div>
                    <div style="font-size: 0.7rem;" class="text-muted"><?= $sem_counts[$s] ?> mapel</div>
                </div>
            </div>
        <?php endfor; ?>
    </div>

    <!-- Tabel Terpadu Semester 1 - 6 -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle mb-0 tbl-transkrip">
                <thead>
                    <tr>
                        <th class="text-center" width="42">#</th>
                        <th>Mata Pelajaran</th>
                        <th class="text-center" width="80">Smt 1</th>
                        <th class="text-center" width="80">Smt 2</th>
                        <th class="text-center" width="80">Smt 3</th>
                        <th class="text-center" width="80">Smt 4</th>
                        <th class="text-center" width="80">Smt 5</th>
                        <th class="text-center" width="80">Smt 6</th>
                        <th class="text-center bg-primary bg-opacity-10 text-primary" width="90">Rata-rata</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($mapel_list as $m_key => $m_label):
                        $row_sum = 0;
                        $row_cnt = 0;
                    ?>
                        <tr>
                            <td class="text-center text-muted fw-semibold"><?= $no++ ?></td>
                            <td class="fw-semibold text-dark"><?= htmlspecialchars($m_label) ?></td>
                            <?php for ($s = 1; $s <= 6; $s++):
                                $val = isset($nilai_arr[$m_key . '_' . $s]) ? (float) $nilai_arr[$m_key . '_' . $s] : 0;
                                if ($val > 0) {
                                    $row_sum += $val;
                                    $row_cnt++;
                                    $cls = $val >= 90 ? 'bg-success bg-opacity-10 text-success' : ($val >= 75 ? 'bg-primary bg-opacity-10 text-primary' : 'bg-danger bg-opacity-10 text-danger');
                                }
                            ?>
                                <td class="text-center">
                                    <?php if ($val > 0): ?>
                                        <span class="grade-badge <?= $cls ?>"><?= $val ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                            <?php endfor; ?>
                            <?php $row_avg = $row_cnt > 0 ? round($row_sum / $row_cnt, 1) : 0; ?>
                            <td class="text-center fw-bold bg-light">
                                <?= $row_avg > 0 ? $row_avg : '<span class="text-muted fw-normal">-</span>' ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td colspan="2" class="text-end pe-3">TOTAL NILAI</td>
                        <?php for ($s = 1; $s <= 6; $s++): ?>
                            <td class="text-center text-primary"><?= $sem_totals[$s] > 0 ? $sem_totals[$s] : '-' ?></td>
                        <?php endfor; ?>
                        <td class="text-center">-</td>
                    </tr>
                    <tr>
                        <td colspan="2" class="text-end pe-3">RATA-RATA SEMESTER</td>
                        <?php for ($s = 1; $s <= 6; $s++):
                            $avg = $sem_counts[$s] > 0 ? round($sem_totals[$s] / $sem_counts[$s], 1) : 0;
                        ?>
                            <td class="text-center text-success"><?= $avg > 0 ? $avg : '-' ?></td>
                        <?php endfor; ?>
                        <td class="text-center">-</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

</body>
</html>
