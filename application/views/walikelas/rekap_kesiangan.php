<div class="container-fluid pt-md-4 pb-4" style="background: #f8fafc; min-height: 100vh;">
    <!-- Header Section -->
    <?php
    $title_html = '<a href="' . base_url('walikelas') . '" class="text-white text-decoration-none me-2 opacity-75 hover-opacity-100 transition" title="Kembali ke Dashboard"><i class="bi bi-arrow-left-circle-fill"></i></a> Rekap Kesiangan Kelas ' . $rombel->rombel_nama;

    $this->load->view('components/header', [
        'title' => $title_html,
        'subtitle' => 'Rekapitulasi data kesiangan siswa untuk kelas Anda',
        'actions' => ''
    ]);
    ?>

    <div class="card border-0 shadow-sm mt-4" style="border-radius: 15px; overflow: hidden;">
        <div class="card-header bg-white border-bottom p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold text-dark mb-0"><i class="bi bi-table text-danger me-2"></i> Rekap Kesiangan Kelas <?= $rombel->rombel_nama ?></h5>
                    <p class="text-muted small mb-0 mt-1">Total akumulasi data kesiangan dari awal sampai saat ini.</p>
                </div>
                <?php if (!empty($rekap)): ?>
                <button class="btn btn-success btn-sm rounded-pill px-3 fw-bold" onclick="window.print()">
                    <i class="bi bi-printer"></i> Cetak
                </button>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="text-center py-3 text-muted text-uppercase" style="font-size:0.75rem;" width="5%">No</th>
                            <th class="py-3 text-muted text-uppercase" style="font-size:0.75rem;" width="15%">NIM</th>
                            <th class="py-3 text-muted text-uppercase" style="font-size:0.75rem;">Nama Siswa</th>
                            <th class="text-center py-3 text-muted text-uppercase" style="font-size:0.75rem;" width="20%">Jumlah Kesiangan</th>
                            <th class="text-center py-3 text-muted text-uppercase" style="font-size:0.75rem;" width="15%">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($rekap)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">Belum ada data siswa di kelas ini.</td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1; foreach ($rekap as $r): ?>
                                <tr>
                                    <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                                    <td><?= $r->nim ?></td>
                                    <td class="fw-bold text-dark"><?= $r->nama ?></td>
                                    <td class="text-center fw-bold text-dark">
                                        <span class="badge <?= $r->jumlah_kesiangan > 0 ? 'bg-danger' : 'bg-success' ?> rounded-pill px-3">
                                            <?= $r->jumlah_kesiangan ?> Kali
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($r->jumlah_kesiangan == 0): ?>
                                            <span class="text-success fw-bold"><i class="bi bi-check-circle-fill"></i> Disiplin</span>
                                        <?php elseif ($r->jumlah_kesiangan <= 5): ?>
                                            <span class="text-warning fw-bold"><i class="bi bi-exclamation-triangle-fill"></i> Ringan</span>
                                        <?php else: ?>
                                            <span class="text-danger fw-bold"><i class="bi bi-exclamation-octagon-fill"></i> Perlu Perhatian</span>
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

<style>
@media print {
    .pengguna-sidebar, .topbar, form, button, .navbar, .header-actions {
        display: none !important;
    }
    .card { border: none !important; box-shadow: none !important; }
    body { background: white !important; }
    .table-responsive { overflow: visible !important; }
}
</style>
