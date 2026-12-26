<?php defined('BASEPATH') or exit('No direct script access allowed');
$nama_siswa = $siswa['nama'] ?? 'Siswa';
$nim_siswa = $siswa['nim'] ?? '-';
$nisn_siswa = $siswa['nisn'] ?? '-';
$kelas_siswa = $siswa['rombel_nama'] ?? ($siswa['kelas'] ?? '-');
$foto_url = '';
if (!empty($siswa['foto'])) {
    if (file_exists(FCPATH . 'assets/foto_siswa/' . $siswa['foto'])) {
        $foto_url = base_url('assets/foto_siswa/' . $siswa['foto']);
    } elseif (file_exists(FCPATH . 'assets/images/siswa/' . $siswa['foto'])) {
        $foto_url = base_url('assets/images/siswa/' . $siswa['foto']);
    }
}
$total_poin_reward = 0;
foreach ($reward_all as $rw) {
    $total_poin_reward += (int) ($rw->reward_point ?? ($rw->point ?? 0));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio Siswa — <?= htmlspecialchars($nama_siswa) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <style>
        body { background: #f8fafc; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; color: #0f172a; }
        .hero-porto { background: linear-gradient(135deg, #0b1f44 0%, #1e3a8a 60%, #0284c7 100%); color: #fff; border-radius: 18px; }
        .avatar-porto { width: 72px; height: 72px; border-radius: 16px; overflow: hidden; background: rgba(255,255,255,0.16); display: flex; align-items: center; justify-content: center; font-size: 1.75rem; font-weight: 700; flex-shrink: 0; }
        .avatar-porto img { width: 100%; height: 100%; object-fit: cover; }
        .stat-box { background: #fff; border-radius: 14px; border: 1px solid #e2e8f0; padding: 14px 16px; }
        .card-clean { background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; }
        @media print {
            body { background: #fff; padding: 0 !important; }
            .no-print { display: none !important; }
            .card-clean, .stat-box { break-inside: avoid; }
        }
    </style>
</head>
<body class="p-3">

<div class="container-fluid px-1">
    <!-- Hero Identitas Siswa -->
    <div class="hero-porto p-3 p-md-4 mb-3 shadow-sm d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="avatar-porto border border-white border-opacity-25">
                <?php if ($foto_url !== ''): ?>
                    <img src="<?= $foto_url ?>" alt="Foto Siswa">
                <?php else: ?>
                    <?= strtoupper(substr($nama_siswa, 0, 1)) ?>
                <?php endif; ?>
            </div>
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                    <span class="badge bg-warning text-dark rounded-pill fw-bold">PORTOFOLIO AKADEMIK &amp; PRESTASI</span>
                    <span class="badge bg-white bg-opacity-25 text-white rounded-pill">Kelas <?= htmlspecialchars($kelas_siswa) ?></span>
                </div>
                <h4 class="fw-bold mb-1"><?= htmlspecialchars($nama_siswa) ?></h4>
                <div class="small text-white-50">
                    NIS: <strong class="text-white"><?= htmlspecialchars($nim_siswa) ?></strong>
                    &bull; NISN: <strong class="text-white"><?= htmlspecialchars($nisn_siswa) ?></strong>
                    &bull; SMAN 4 Tasikmalaya
                </div>
            </div>
        </div>
        <div class="no-print d-flex flex-wrap gap-2">
            <a href="<?= base_url('walikelas/portofolio') ?>" target="_top" class="btn btn-outline-light btn-sm rounded-pill px-3 fw-semibold">
                <i class="bi bi-collection-fill me-1"></i> Rekap Semua Siswa
            </a>
            <button type="button" onclick="window.print()" class="btn btn-light btn-sm rounded-pill px-3 fw-bold text-primary shadow-sm">
                <i class="bi bi-printer-fill me-1"></i> Cetak Portofolio (PDF)
            </button>
        </div>
    </div>

    <!-- 4 Ringkasan KPI -->
    <div class="row g-2 mb-3">
        <div class="col-6 col-md-3">
            <div class="stat-box shadow-sm h-100">
                <div class="small text-muted fw-semibold">Rata-rata Kumulatif (S1–S6)</div>
                <div class="fs-4 fw-bold text-primary"><?= $overall_avg > 0 ? $overall_avg : '-' ?></div>
                <small class="text-muted"><?= count(array_filter($sem_cnt)) ?> semester terisi</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-box shadow-sm h-100">
                <div class="small text-muted fw-semibold">Tren Perkembangan Nilai</div>
                <div class="fs-4 fw-bold <?= $trend_delta > 0 ? 'text-success' : ($trend_delta < 0 ? 'text-danger' : 'text-secondary') ?>">
                    <?= $trend_delta > 0 ? '+' . $trend_delta : ($trend_delta < 0 ? $trend_delta : 'Stabil') ?>
                </div>
                <small class="text-muted">Perbandingan awal s.d. akhir</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-box shadow-sm h-100">
                <div class="small text-muted fw-semibold">Prestasi &amp; Reward SMAN 4</div>
                <div class="fs-4 fw-bold text-warning"><?= count($reward_all) ?> <span class="fs-6 fw-normal text-muted">catatan</span></div>
                <small class="text-muted">Total <?= $total_poin_reward ?> poin prestasi</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-box shadow-sm h-100">
                <div class="small text-muted fw-semibold">Klaster Potensi Utama</div>
                <?php $best_cluster = !empty($ranked_clusters) ? reset($ranked_clusters) : null; ?>
                <div class="fw-bold text-dark mt-1" style="font-size: 0.92rem;">
                    <?= ($best_cluster && $best_cluster['avg'] > 0) ? htmlspecialchars($best_cluster['nama']) : 'Belum cukup data' ?>
                </div>
                <small class="text-success fw-semibold"><?= ($best_cluster && $best_cluster['avg'] > 0) ? 'Skor ' . $best_cluster['avg'] : '-' ?></small>
            </div>
        </div>
    </div>

    <!-- Grafik Progress S1-S6 & Radar Potensi -->
    <div class="row g-3 mb-3">
        <div class="col-lg-7">
            <div class="card-clean p-3 shadow-sm h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <h6 class="fw-bold mb-0"><i class="bi bi-graph-up-arrow text-primary me-1"></i> Grafik Progress Nilai Semester 1 – 6</h6>
                        <small class="text-muted">Rata-rata nilai rapor per semester</small>
                    </div>
                </div>
                <div style="height: 240px;">
                    <canvas id="chartProgressSem"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card-clean p-3 shadow-sm h-100">
                <h6 class="fw-bold mb-0"><i class="bi bi-bullseye text-info me-1"></i> Peta Potensi Bidang Studi</h6>
                <small class="text-muted d-block mb-2">Kekuatan lintas klaster mata pelajaran</small>
                <div style="height: 240px;">
                    <canvas id="chartRadarPotensi"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Analisis Potensi Kuliah / Karir & Top 5 Mapel -->
    <div class="row g-3 mb-3">
        <div class="col-lg-7">
            <div class="card-clean p-3 shadow-sm h-100">
                <h6 class="fw-bold mb-2"><i class="bi bi-mortarboard-fill text-primary me-1"></i> Rekomendasi Arah Kuliah &amp; Karir (Berdasarkan Capaian Nilai)</h6>
                <?php $has_cluster = false; $c_rank = 1; foreach ($ranked_clusters as $cl):
                    if ($cl['avg'] <= 0) continue;
                    $has_cluster = true;
                    if ($c_rank > 3) break;
                ?>
                    <div class="border rounded-3 p-2 p-md-3 mb-2 <?= $c_rank === 1 ? 'bg-primary bg-opacity-5 border-primary border-opacity-25' : 'bg-light' ?>">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-bold text-dark">
                                #<?= $c_rank ?>. <?= htmlspecialchars($cl['nama']) ?>
                            </span>
                            <span class="badge rounded-pill px-3" style="background: <?= $cl['color'] ?>;">Rata-rata <?= $cl['avg'] ?></span>
                        </div>
                        <div class="small mb-1"><strong><i class="bi bi-bank me-1 text-primary"></i>Rekomendasi Prodi Kuliah:</strong> <?= htmlspecialchars($cl['kuliah']) ?></div>
                        <div class="small text-muted"><strong><i class="bi bi-briefcase me-1 text-success"></i>Potensi Karir / Kerja:</strong> <?= htmlspecialchars($cl['karir']) ?></div>
                    </div>
                <?php $c_rank++; endforeach; ?>
                <?php if (!$has_cluster): ?>
                    <p class="text-muted small mb-0">Data nilai semester belum tersedia untuk memetakan rekomendasi studi &amp; karir.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card-clean p-3 shadow-sm h-100">
                <h6 class="fw-bold mb-2"><i class="bi bi-star-fill text-warning me-1"></i> 5 Mata Pelajaran Unggulan</h6>
                <?php if (empty($top_mapels)): ?>
                    <p class="text-muted small mb-0">Belum ada data nilai mata pelajaran.</p>
                <?php else: ?>
                    <?php $tm_no = 1; foreach ($top_mapels as $tm): ?>
                        <div class="mb-2">
                            <div class="d-flex justify-content-between small fw-semibold mb-1">
                                <span><?= $tm_no++ ?>. <?= htmlspecialchars($tm['label']) ?></span>
                                <span class="text-primary fw-bold"><?= $tm['avg'] ?></span>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar bg-primary" style="width: <?= min(100, $tm['avg']) ?>%;"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <?php if (!empty($ekskul_list)): ?>
                    <hr class="my-3">
                    <h6 class="fw-bold mb-2"><i class="bi bi-award text-success me-1"></i> Aktivitas Ekstrakurikuler</h6>
                    <div class="d-flex flex-wrap gap-1">
                        <?php foreach ($ekskul_list as $eks): ?>
                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-3 py-1">
                                <?= htmlspecialchars($eks->nama_ekskul) ?><?= !empty($eks->jabatan) ? ' (' . htmlspecialchars($eks->jabatan) . ')' : '' ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Prestasi & Penghargaan Selama di SMAN 4 -->
    <div class="card-clean p-3 shadow-sm mb-3">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h6 class="fw-bold mb-0"><i class="bi bi-trophy-fill text-warning me-1"></i> Rekam Jejak Prestasi &amp; Penghargaan di SMAN 4 Tasikmalaya</h6>
            <span class="badge bg-warning text-dark rounded-pill px-3">Total <?= $total_poin_reward ?> Poin</span>
        </div>
        <?php if (empty($reward_all)): ?>
            <p class="text-muted small mb-0">Belum ada catatan prestasi/reward yang tercatat untuk siswa ini.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-sm table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="45" class="text-center">No</th>
                            <th>Nama Prestasi / Reward</th>
                            <th width="130">Tanggal</th>
                            <th width="90" class="text-center">Poin</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $rn = 1; foreach ($reward_all as $rw):
                            $rw_nama = $rw->reward_nama ?? ($rw->nama_reward ?? ($rw->keterangan ?? 'Prestasi Siswa'));
                            $rw_tgl  = $rw->reward_tgl ?? ($rw->tanggal ?? '');
                            $rw_pt   = (int) ($rw->reward_point ?? ($rw->point ?? 0));
                        ?>
                            <tr>
                                <td class="text-center text-muted"><?= $rn++ ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($rw_nama) ?></td>
                                <td class="small text-muted"><?= !empty($rw_tgl) ? date('d M Y', strtotime($rw_tgl)) : '-' ?></td>
                                <td class="text-center"><span class="badge bg-success bg-opacity-10 text-success">+<?= $rw_pt ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <!-- Catatan Pembinaan Wali Kelas (Jika ada) -->
    <?php if (!empty($jurnal_walikelas)): ?>
        <div class="card-clean p-3 shadow-sm mb-3">
            <h6 class="fw-bold mb-2"><i class="bi bi-journal-text text-info me-1"></i> Catatan Pembinaan Wali Kelas</h6>
            <div class="list-group list-group-flush">
                <?php foreach ($jurnal_walikelas as $jw): ?>
                    <div class="list-group-item px-0 py-2">
                        <div class="d-flex justify-content-between small">
                            <strong><?= htmlspecialchars($jw->kategori ?? 'Bimbingan') ?></strong>
                            <span class="text-muted"><?= !empty($jw->tanggal) ? date('d M Y', strtotime($jw->tanggal)) : '' ?></span>
                        </div>
                        <div class="small text-muted"><?= htmlspecialchars($jw->catatan ?? ($jw->keterangan ?? '-')) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
const semLabels = ['Semester 1', 'Semester 2', 'Semester 3', 'Semester 4', 'Semester 5', 'Semester 6'];
const semData = <?= json_encode(array_values($sem_avg)) ?>;

new Chart(document.getElementById('chartProgressSem'), {
    type: 'line',
    data: {
        labels: semLabels,
        datasets: [{
            label: 'Rata-rata Nilai',
            data: semData.map(v => v > 0 ? v : null),
            borderColor: '#2563eb',
            backgroundColor: 'rgba(37, 99, 235, 0.12)',
            borderWidth: 3,
            pointRadius: 5,
            pointBackgroundColor: '#1e3a8a',
            fill: true,
            tension: 0.3,
            spanGaps: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: { min: 60, max: 100, ticks: { stepSize: 5 } }
        }
    }
});

const clusterLabels = <?= json_encode(array_map(function ($c) { return $c['nama']; }, array_values($cluster_scores))) ?>;
const clusterData = <?= json_encode(array_map(function ($c) { return $c['avg']; }, array_values($cluster_scores))) ?>;

new Chart(document.getElementById('chartRadarPotensi'), {
    type: 'radar',
    data: {
        labels: ['Sains & STEM', 'Teknologi & Bisnis', 'Sosial & Ekonomi', 'Bahasa & Seni', 'Karakter & Kepemimpinan'],
        datasets: [{
            label: 'Skor Potensi',
            data: clusterData,
            backgroundColor: 'rgba(14, 165, 233, 0.2)',
            borderColor: '#0284c7',
            borderWidth: 2,
            pointBackgroundColor: '#0284c7'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            r: { min: 0, max: 100, ticks: { stepSize: 20 } }
        }
    }
});
</script>
</body>
</html>
