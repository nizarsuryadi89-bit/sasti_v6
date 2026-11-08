<style>
    :root {
        --p-primary: #4f46e5;
        --p-success: #10b981;
        --p-danger: #ef4444;
        --p-warning: #f59e0b;
        --p-info: #3b82f6;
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
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        border-radius: 24px;
        padding: 2.5rem;
        color: white;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px -5px rgba(59, 130, 246, 0.2);
    }

    .premium-hero::after {
        content: '';
        position: absolute;
        right: -10%;
        bottom: -20%;
        width: 300px;
        height: 300px;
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

    .p-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px -5px rgba(0, 0, 0, 0.1);
    }

    .stat-pill-nilai {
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

    .badge-trend {
        padding: 0.5rem 0.75rem;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.75rem;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }

    @media (max-width: 768px) {
        .pengguna-body {
            padding: 1rem;
        }

        .premium-hero {
            padding: 1.5rem;
            text-align: center;
        }
    }
</style>

<?php
$sub_std = ['pai', 'ppkn', 'indo', 'mat', 'ing', 'sji', 'pkwu', 'pjok', 'inf', 'seni', 'sun', 'mam', 'bio', 'sos'];
$sub_ext = ['kim', 'inglm', 'indl', 'jer', 'sejm', 'fis', 'eko', 'geo'];
$sub_3_6 = array_merge($sub_std, $sub_ext);

$subject_names = [
    'pai' => 'Pendidikan Agama Islam',
    'ppkn' => 'PPKn',
    'indo' => 'Bahasa Indonesia',
    'mat' => 'Matematika',
    'ing' => 'Bahasa Inggris',
    'sji' => 'Sejarah Indonesia',
    'pkwu' => 'PKWU',
    'pjok' => 'PJOK',
    'inf' => 'Informatika',
    'seni' => 'Seni Budaya',
    'sun' => 'Bahasa Sunda',
    'mam' => 'Matematika (Minat)',
    'bio' => 'Biologi',
    'sos' => 'Sosiologi',
    'kim' => 'Kimia',
    'inglm' => 'Inggris (Lintas Minat)',
    'indl' => 'Indo Lintas Minat',
    'jer' => 'Bahasa Jerman',
    'sejm' => 'Sejarah (Minat)',
    'fis' => 'Fisika',
    'eko' => 'Ekonomi',
    'geo' => 'Geografi'
];

$calc_stats = function ($row, $suffix, $subjects) {
    $sum = 0;
    $count = 0;
    foreach ($subjects as $s) {
        $val = isset($row[$s . '_' . $suffix]) ? (float) $row[$s . '_' . $suffix] : 0;
        if ($val > 0) {
            $sum += $val;
            $count++;
        }
    }
    return ['sum' => $sum, 'count' => $count, 'avg' => ($count > 0 ? $sum / $count : 0)];
};

$max_avg = 0;
$min_avg = 100;
$total_siswa = 0;

if (isset($nilai) && !empty($nilai)) {
    $total_siswa = count($nilai);
    $class_data = [];
    foreach ($nilai as $idx => $n) {
        $rombel = $n['rombel_nama'] ?? 'N/A';
        if (strpos($rombel, 'XII') === 0) {
            $v_rank = $calc_stats($n, '6', $sub_3_6);
        } elseif (strpos($rombel, 'XI') === 0) {
            $v_rank = $calc_stats($n, '4', $sub_3_6);
        } else {
            $v_rank = $calc_stats($n, '2', $sub_3_6);
        }

        if ($v_rank['avg'] > $max_avg)
            $max_avg = $v_rank['avg'];
        if ($v_rank['avg'] > 0 && $v_rank['avg'] < $min_avg)
            $min_avg = $v_rank['avg'];

        $class_data[$rombel][] = ['index' => $idx, 'avg' => $v_rank['avg'], 'sum' => $v_rank['sum']];
    }
    if ($min_avg == 100)
        $min_avg = 0;

    foreach ($class_data as $rombel => $students) {
        usort($students, function ($a, $b) {
            if (abs($b['avg'] - $a['avg']) > 0.001)
                return ($b['avg'] > $a['avg']) ? 1 : -1;
            return ($b['sum'] > $a['sum']) ? 1 : -1;
        });
        foreach ($students as $rank => $data) {
            $nilai[$data['index']]['peringkat'] = ($data['avg'] > 0) ? ($rank + 1) : '-';
            $nilai[$data['index']]['total_peserta'] = count($students);
        }
    }
}
?>

<div class="pengguna-body">
    <!-- Header Section -->
    <?php
    ob_start();
    ?>
    <?php if ($this->session->userdata('level') == 'administrator' || $this->session->userdata('level') == 'guru'): ?>
            <button class="btn btn-premium btn-premium-light shadow-sm" data-bs-toggle="modal" data-bs-target="#modalImport">
                <i class="bi bi-file-earmark-excel"></i> Impor Nilai
            </button>
    <?php endif; ?>
    <button type="button" class="btn btn-premium btn-premium-light shadow-sm" data-bs-toggle="modal" data-bs-target="#modalSOP">
        <i class="bi bi-journal-check"></i> Panduan SOP
    </button>
    <?php
    $header_actions = ob_get_clean();

    $this->load->view('components/header', [
        'title' => 'Daftar Nilai Siswa 📊',
        'subtitle' => 'Monitoring pencapaian akademik, peringkat kelas, dan progres semester secara real-time.',
        'actions' => $header_actions
    ]);
    ?>

    <!-- Statistik Row -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4">
            <div class="p-card stat-pill-nilai">
                <div class="stat-icon-wrapper bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-people"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.7rem;">Total Siswa</small>
                    <span class="fw-bold fs-4"><?= $total_siswa ?> <span class="fs-6 fw-normal text-muted">Siswa</span></span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="p-card stat-pill-nilai">
                <div class="stat-icon-wrapper bg-success bg-opacity-10 text-success">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.7rem;">Rata-rata Tertinggi</small>
                    <span class="fw-bold fs-4"><?= round($max_avg, 1) ?> <span class="fs-6 fw-normal text-muted">Point</span></span>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4 d-none d-md-flex">
            <div class="p-card stat-pill-nilai w-100">
                <div class="stat-icon-wrapper bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-graph-down-arrow"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.7rem;">Rata-rata Terendah</small>
                    <span class="fw-bold fs-4"><?= round($min_avg, 1) ?> <span class="fs-6 fw-normal text-muted">Point</span></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Table -->
    <div class="p-card table-premium shadow-sm mb-4" style="border-top: 4px solid var(--p-info);">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="tabel-nilai" class="table table-hover mb-0" style="width:100%">
                    <thead>
                        <tr>
                            <th rowspan="2" class="align-middle text-center">#</th>
                            <th rowspan="2" class="align-middle text-start">Siswa & Kelas</th>
                            <th colspan="2" class="text-center">Ganjil</th>
                            <th colspan="2" class="text-center">Genap</th>
                            <th rowspan="2" class="align-middle text-center">Peringkat</th>
                            <th rowspan="2" class="align-middle text-center">Trend</th>
                            <th rowspan="2" class="align-middle text-center">Aksi</th>
                        </tr>
                        <tr>
                            <th class="text-center" style="font-size: 0.65rem;">JML</th>
                            <th class="text-center" style="font-size: 0.65rem;">AVG</th>
                            <th class="text-center" style="font-size: 0.65rem;">JML</th>
                            <th class="text-center" style="font-size: 0.65rem;">AVG</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (isset($nilai) && !empty($nilai)): ?>
                                <?php $no = 1;
                                foreach ($nilai as $n): ?>
                                        <?php
                                        $s1 = $calc_stats($n, '1', $sub_3_6);
                                        $s2 = $calc_stats($n, '2', $sub_3_6);
                                        $s3 = $calc_stats($n, '3', $sub_3_6);
                                        $s4 = $calc_stats($n, '4', $sub_3_6);
                                        $s5 = $calc_stats($n, '5', $sub_3_6);
                                        $s6 = $calc_stats($n, '6', $sub_3_6);

                                        $rombel = $n['rombel_nama'] ?? '';
                                        if (strpos($rombel, 'XII') === 0) {
                                            $v1 = $s5;
                                            $v2 = $s6;
                                            $sem_odd = 5;
                                            $sem_even = 6;
                                        } elseif (strpos($rombel, 'XI') === 0) {
                                            $v1 = $s3;
                                            $v2 = $s4;
                                            $sem_odd = 3;
                                            $sem_even = 4;
                                        } else {
                                            $v1 = $s1;
                                            $v2 = $s2;
                                            $sem_odd = 1;
                                            $sem_even = 2;
                                        }

                                        $trend_html = '';
                                        if ($v2['avg'] > $v1['avg'] && $v1['avg'] > 0) {
                                            $trend_html = '<span class="badge-trend bg-success bg-opacity-10 text-success"><i class="bi bi-caret-up-fill"></i> Naik</span>';
                                        } elseif ($v2['avg'] < $v1['avg'] && $v2['avg'] > 0) {
                                            $trend_html = '<span class="badge-trend bg-danger bg-opacity-10 text-danger"><i class="bi bi-caret-down-fill"></i> Turun</span>';
                                        } elseif ($v1['avg'] == $v2['avg'] && $v1['avg'] > 0) {
                                            $trend_html = '<span class="badge-trend bg-warning bg-opacity-10 text-warning"><i class="bi bi-dash"></i> Stabil</span>';
                                        } else {
                                            $trend_html = '<span class="text-muted small">Incomplete</span>';
                                        }
                                        ?>
                                        <tr>
                                            <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                                            <td class="text-start">
                                                <div class="fw-bold text-dark"><?= htmlspecialchars($n['nama_siswa'] ?? '') ?></div>
                                                <span class="badge bg-light text-dark shadow-sm" style="font-size: 0.7rem;"><?= htmlspecialchars($n['rombel_nama'] ?? '') ?></span>
                                            </td>
                                            <td class="text-center fw-semibold text-muted"><?= $v1['sum'] > 0 ? $v1['sum'] : '-' ?></td>
                                            <td class="text-center fw-bold text-primary"><?= $v1['avg'] > 0 ? round($v1['avg'], 1) : '-' ?></td>
                                            <td class="text-center fw-semibold text-muted"><?= $v2['sum'] > 0 ? $v2['sum'] : '-' ?></td>
                                            <td class="text-center fw-bold text-primary"><?= $v2['avg'] > 0 ? round($v2['avg'], 1) : '-' ?></td>
                                            <td class="text-center">
                                                <div class="d-inline-block px-3 py-1 rounded-pill bg-info bg-opacity-10 text-info fw-bold" style="font-size: 0.85rem;">
                                                    #<?= $n['peringkat'] ?> / <?= $n['total_peserta'] ?>
                                                </div>
                                            </td>
                                            <td class="text-center"><?= $trend_html ?></td>
                                            <td class="text-center">
                                                <button class="btn btn-sm btn-outline-info rounded-pill px-3 fw-bold btn-detail"
                                                    data-nama="<?= htmlspecialchars($n['nama_siswa'] ?? '') ?>"
                                                    data-kelas="<?= htmlspecialchars($n['rombel_nama'] ?? '') ?>" 
                                                    data-rank="<?= $n['peringkat'] ?>"
                                                    data-total="<?= $n['total_peserta'] ?>" 
                                                    data-odd="<?= $sem_odd ?>" 
                                                    data-even="<?= $sem_even ?>"
                                                    data-grades='<?= json_encode($n) ?>'>
                                                    <i class="bi bi-eye-fill"></i> Detail
                                                </button>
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

<!-- Modal SOP Guide (Panduan) -->
<div class="modal fade" id="modalSOP" tabindex="-1" aria-labelledby="modalSOPLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
            <div class="modal-header border-0 p-4" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white;">
                <div class="d-flex align-items-center">
                    <div class="bg-white bg-opacity-20 rounded-3 p-2 me-3">
                        <i class="bi bi-journal-check fs-4"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="modalSOPLabel">SOP Manajemen Nilai</h5>
                        <small class="text-white-50">Sistem Akademik & Penilaian</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="row g-0">
                    <div class="col-md-4 border-end bg-light p-4">
                        <div class="nav flex-column nav-pills gap-2" role="tablist">
                            <button class="nav-link active rounded-4 fw-bold py-3 text-start" data-bs-toggle="pill" data-bs-target="#sop-import" type="button"><i class="bi bi-cloud-arrow-up-fill me-2"></i> Impor Data</button>
                            <button class="nav-link rounded-4 fw-bold py-3 text-start" data-bs-toggle="pill" data-bs-target="#sop-ranking" type="button"><i class="bi bi-trophy-fill me-2"></i> Sistem Ranking</button>
                            <button class="nav-link rounded-4 fw-bold py-3 text-start" data-bs-toggle="pill" data-bs-target="#sop-monitor" type="button"><i class="bi bi-graph-up-arrow me-2"></i> Monitoring Progres</button>
                        </div>
                    </div>
                    <div class="col-md-8 p-4">
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="sop-import">
                                <h6 class="fw-bold mb-3 text-primary">Prosedur Impor Nilai</h6>
                                <ol class="small text-muted ps-3">
                                    <li class="mb-2">Download Template CSV yang telah disediakan.</li>
                                    <li class="mb-2">Isi nilai sesuai kolom mata pelajaran (Kode subjek: PAI, INDO, MAT, dsb).</li>
                                    <li class="mb-2">Pilih <b>Semester Target</b> dengan benar sebelum upload.</li>
                                    <li>Pastikan format file tetap <b>.csv</b> agar data terbaca oleh sistem.</li>
                                </ol>
                                <div class="alert alert-info rounded-4 small py-2 mt-3">
                                    <i class="bi bi-info-circle me-2"></i> NIM adalah kunci identifikasi utama siswa.
                                </div>
                            </div>
                            <div class="tab-pane fade" id="sop-ranking">
                                <h6 class="fw-bold mb-3 text-primary">Logika Pemeringkatan</h6>
                                <p class="text-muted small">Peringkat dihitung secara otomatis setiap kali halaman dimuat berdasarkan:</p>
                                <ul class="list-unstyled small text-muted">
                                    <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i> <b>Average Score:</b> Nilai rata-rata seluruh subjek di semester berjalan.</li>
                                    <li><i class="bi bi-check2-circle text-success me-2"></i> <b>Total Score:</b> Digunakan sebagai pemecah seri (tie-breaker) jika rata-rata sama.</li>
                                </ul>
                            </div>
                            <div class="tab-pane fade" id="sop-monitor">
                                <h6 class="fw-bold mb-3 text-primary">Trend & Statistik</h6>
                                <p class="text-muted small">Sistem membandingkan rata-rata semester ganjil vs genap di tahun ajaran yang sama.</p>
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <span class="badge bg-success-subtle text-success">Naik</span>
                                    <span class="small text-muted">Menunjukkan progres positif siswa.</span>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-danger-subtle text-danger">Turun</span>
                                    <span class="small text-muted">Perlu perhatian khusus dari Wali Kelas / Guru BK.</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 bg-light text-center">
                <button type="button" class="btn btn-dark rounded-pill px-5 fw-bold" data-bs-dismiss="modal">Saya Mengerti</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail Nilai (Improved) -->
<div class="modal fade" id="modalDetail" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
            <div class="modal-header border-0 p-4" style="background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%); color: white;">
                <h5 class="modal-title fw-bold mb-0">Rincian Capaian Akademik</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-4 border-start border-4 border-primary">
                            <small class="text-muted text-uppercase fw-bold" style="font-size: 0.65rem;">Nama Lengkap</small>
                            <div class="fw-bold fs-5 text-dark" id="detailNama">-</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-4 border-start border-4 border-info">
                            <small class="text-muted text-uppercase fw-bold" style="font-size: 0.65rem;">Kelas / Rombel</small>
                            <div class="fw-bold fs-5 text-dark" id="detailKelas">-</div>
                        </div>
                    </div>
                </div>
                <div class="table-card border rounded-4 overflow-hidden">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="text-center py-3" style="font-size: 0.7rem; width: 50px;">#</th>
                                <th class="py-3" style="font-size: 0.7rem;">MATA PELAJARAN</th>
                                <th class="text-center py-3" style="font-size: 0.7rem;">GANJIL (S<span class="num-odd"></span>)</th>
                                <th class="text-center py-3" style="font-size: 0.7rem;">GENAP (S<span class="num-even"></span>)</th>
                            </tr>
                        </thead>
                        <tbody id="detailBody" class="small"></tbody>
                        <tfoot class="bg-primary bg-opacity-5">
                            <tr class="fw-bold text-primary">
                                <td colspan="2" class="text-end py-3 px-4">TOTAL SCORE</td>
                                <td class="text-center py-3 fs-5" id="totalOdd">-</td>
                                <td class="text-center py-3 fs-5" id="totalEven">-</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 bg-light">
                <button type="button" class="btn btn-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Import (Improved) -->
<div class="modal fade" id="modalImport" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
            <form action="<?= site_url('nilai/proses_import') ?>" method="post" enctype="multipart/form-data">
                <div class="modal-header border-0 p-4" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-20 rounded-3 p-2 me-3">
                            <i class="bi bi-file-earmark-spreadsheet fs-4"></i>
                        </div>
                        <h5 class="modal-title fw-bold mb-0">Import Nilai CSV</h5>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="alert alert-success bg-opacity-10 border-success border-opacity-20 text-success rounded-4 small mb-4">
                        <i class="bi bi-info-circle-fill me-2"></i> Pastikan file sesuai template agar tidak terjadi error mapping data.
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">Step 1: Download Template</label>
                        <a href="<?= site_url('nilai/download_template') ?>" class="btn btn-outline-success w-100 rounded-pill fw-bold">
                            <i class="bi bi-download me-2"></i> Get CSV Template
                        </a>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">Step 2: Pilih Semester</label>
                        <select class="form-select border-light bg-light py-2 rounded-4" name="semester" required>
                            <option value="" disabled selected>-- Pilih Semester --</option>
                            <?php for ($i = 1; $i <= 6; $i++): ?><option value="<?= $i ?>">Semester <?= $i ?></option><?php endfor; ?>
                        </select>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-bold">Step 3: Upload File</label>
                        <input type="file" class="form-control border-light bg-light py-2 rounded-4" name="file_csv" accept=".csv" required>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 bg-light">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold shadow-sm">
                        <i class="bi bi-cloud-upload me-2"></i> Start Import
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        const subjectNames = <?= json_encode($subject_names) ?>;

        const table = $('#tabel-nilai').DataTable({
            paging: true,
            pageLength: 25,
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Semua"]],
            language: {
                search: "Cari Siswa:",
                lengthMenu: "_MENU_",
                info: "Showing _TOTAL_ students",
                paginate: {
                    previous: "<i class='bi bi-chevron-left'></i>",
                    next: "<i class='bi bi-chevron-right'></i>"
                },
                zeroRecords: "<div class='py-4'><i class='bi bi-search fs-2 opacity-25'></i><br>Data tidak ditemukan</div>"
            },
            responsive: true,
            order: [[6, 'asc']],
            columnDefs: [
                { orderable: false, targets: [8] }
            ]
        });

        $(document).on('click', '.btn-detail', function () {
            const name = $(this).data('nama');
            const klass = $(this).data('kelas');
            const oddNum = $(this).data('odd');
            const evenNum = $(this).data('even');
            const grades = $(this).data('grades');

            $('#detailNama').text(name);
            $('#detailKelas').text(klass);
            $('.num-odd').text(oddNum);
            $('.num-even').text(evenNum);

            let html = '';
            let rowNo = 1;
            let totalOdd = 0;
            let totalEven = 0;
            for (const [key, label] of Object.entries(subjectNames)) {
                const gradeOdd = parseFloat(grades[key + '_' + oddNum]) || 0;
                const gradeEven = parseFloat(grades[key + '_' + evenNum]) || 0;

                if (gradeOdd > 0 || gradeEven > 0) {
                    html += `<tr>
                        <td class="text-center fw-bold text-muted">${rowNo++}</td>
                        <td class="fw-semibold text-dark">${label}</td>
                        <td class="text-center fw-bold text-primary">${gradeOdd > 0 ? gradeOdd : '-'}</td>
                        <td class="text-center fw-bold text-info">${gradeEven > 0 ? gradeEven : '-'}</td>
                    </tr>`;
                    totalOdd += gradeOdd;
                    totalEven += gradeEven;
                }
            }

            if (html === '') {
                html = '<tr><td colspan="4" class="text-center py-5 text-muted opacity-50"><i class="bi bi-inbox fs-1"></i><br>No score data available</td></tr>';
                $('#totalOdd').text('-');
                $('#totalEven').text('-');
            } else {
                $('#totalOdd').text(totalOdd.toFixed(1));
                $('#totalEven').text(totalEven.toFixed(1));
            }

            $('#detailBody').html(html);
            $('#modalDetail').modal('show');
        });
    });
</script>