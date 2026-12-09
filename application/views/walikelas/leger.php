<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<style>
    .tbl-leger th, .tbl-leger td { font-size: 0.8rem; white-space: nowrap; vertical-align: middle; }
    .sticky-col-name { position: sticky; left: 0; background: #fff; z-index: 2; box-shadow: 2px 0 6px rgba(15,23,42,0.05); }
    thead .sticky-col-name { background: #f8fafc !important; z-index: 3; }
    @media print {
        .no-print { display: none !important; }
        body { padding-left: 0 !important; background: #fff !important; }
        .sidebar, .top-header { display: none !important; }
        .card { box-shadow: none !important; border: 1px solid #cbd5e1 !important; }
    }
</style>

<div class="container-fluid px-3 px-md-4 py-4">
    <!-- Header Leger -->
    <div class="card border-0 shadow-sm rounded-4 mb-3 overflow-hidden" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 60%, #2563eb 100%); color: #fff;">
        <div class="card-body p-4 d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="badge bg-warning text-dark rounded-pill px-3 py-1 fw-bold">
                        <i class="bi bi-mortarboard-fill me-1"></i> Kelas <?= htmlspecialchars($rombel->rombel_nama) ?>
                    </span>
                    <span class="badge bg-white bg-opacity-25 text-white rounded-pill px-3 py-1 fw-semibold">
                        Semester <?= (int) $semester ?>
                    </span>
                </div>
                <h3 class="fw-bold mb-1">Leger Nilai Siswa — Semester <?= (int) $semester ?></h3>
                <p class="mb-0 text-white-50 small">Rekapitulasi nilai seluruh mata pelajaran, jumlah, rata-rata, dan peringkat kelas.</p>
            </div>
            <div class="no-print d-flex flex-wrap gap-2">
                <a href="<?= base_url('walikelas') ?>" class="btn btn-outline-light rounded-pill px-3 py-2 fw-semibold">
                    <i class="bi bi-arrow-left me-1"></i> Dashboard
                </a>
                <a href="<?= base_url('walikelas/progress_nilai') ?>" class="btn btn-light text-primary rounded-pill px-3 py-2 fw-bold">
                    <i class="bi bi-graph-up me-1"></i> Progress S1–S6
                </a>
                <button type="button" onclick="window.print()" class="btn btn-warning text-dark rounded-pill px-4 py-2 fw-bold shadow-sm">
                    <i class="bi bi-printer-fill me-1"></i> Cetak Leger
                </button>
            </div>
        </div>
    </div>

    <!-- Pemilih Semester 1 - 6 -->
    <div class="card border-0 shadow-sm rounded-4 mb-3 no-print">
        <div class="card-body p-2 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="d-flex flex-wrap gap-1">
                <?php for ($s = 1; $s <= 6; $s++): ?>
                    <a href="<?= base_url('walikelas/leger/' . $s) ?>"
                       class="btn btn-sm rounded-pill px-3 fw-semibold <?= (int) $semester === $s ? 'btn-primary shadow-sm' : 'btn-light border text-dark' ?>">
                        Semester <?= $s ?>
                    </a>
                <?php endfor; ?>
            </div>
            <div class="small text-muted px-2">
                <span class="fw-bold text-dark"><?= (int) $total_ranked ?></span> dari <?= count($siswa) ?> siswa memiliki nilai di Semester <?= (int) $semester ?>
            </div>
        </div>
    </div>

    <!-- Tabel Leger -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle mb-0 tbl-leger" id="tableLeger">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" width="40">No</th>
                            <th class="sticky-col-name">Nama Siswa &amp; NIS</th>
                            <th class="text-center" width="38">L/P</th>
                            <?php foreach ($active_mapels as $mk => $ml): ?>
                                <th class="text-center" title="<?= htmlspecialchars($ml) ?>"><?= htmlspecialchars($ml) ?></th>
                            <?php endforeach; ?>
                            <th class="text-center bg-primary bg-opacity-10 text-primary">Jumlah</th>
                            <th class="text-center bg-success bg-opacity-10 text-success">Rata2</th>
                            <th class="text-center bg-warning bg-opacity-15 text-dark">Rank</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($siswa as $s): ?>
                            <tr>
                                <td class="text-center text-muted"><?= $no++ ?></td>
                                <td class="sticky-col-name">
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($s->nama) ?></div>
                                    <div class="text-muted" style="font-size: 0.72rem;"><?= htmlspecialchars($s->nim) ?></div>
                                </td>
                                <td class="text-center"><?= strtoupper((string) $s->jenis_kelamin) ?></td>
                                <?php foreach ($active_mapels as $mk => $ml):
                                    $v = $s->nilai_mapel[$mk] ?? 0;
                                    $v_cls = $v >= 90 ? 'text-success fw-bold' : ($v >= 75 ? 'text-dark' : ($v > 0 ? 'text-danger fw-bold' : 'text-muted'));
                                ?>
                                    <td class="text-center <?= $v_cls ?>"><?= $v > 0 ? $v : '-' ?></td>
                                <?php endforeach; ?>
                                <td class="text-center fw-bold text-primary"><?= $s->jumlah_nilai > 0 ? $s->jumlah_nilai : '-' ?></td>
                                <td class="text-center fw-bold text-success"><?= $s->rata_nilai > 0 ? $s->rata_nilai : '-' ?></td>
                                <td class="text-center">
                                    <?php if (!empty($s->peringkat)): ?>
                                        <span class="badge <?= $s->peringkat <= 3 ? 'bg-warning text-dark' : 'bg-light text-dark border' ?> rounded-pill">
                                            #<?= (int) $s->peringkat ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="table-light fw-bold">
                        <tr>
                            <td colspan="3" class="text-end pe-3">RATA-RATA KELAS</td>
                            <?php foreach ($active_mapels as $mk => $ml):
                                $avg_m = ($mapel_counts[$mk] ?? 0) > 0 ? round($mapel_totals[$mk] / $mapel_counts[$mk], 1) : 0;
                            ?>
                                <td class="text-center text-primary"><?= $avg_m > 0 ? $avg_m : '-' ?></td>
                            <?php endforeach; ?>
                            <td colspan="3" class="text-center">-</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
