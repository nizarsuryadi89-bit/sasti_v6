<div class="container-fluid pt-md-4 pb-4" style="background: #f8fafc; min-height: 100vh;">
    <!-- Header Section -->
    <?php
    $title_html = '<a href="' . base_url('walikelas') . '" class="text-white text-decoration-none me-2 opacity-75 hover-opacity-100 transition" title="Kembali ke Dashboard"><i class="bi bi-arrow-left-circle-fill"></i></a> Rekap Kehadiran PPP Kelas ' . $rombel->rombel_nama;

    $this->load->view('components/header', [
        'title' => $title_html,
        'subtitle' => 'Rekapitulasi absensi Pembiasaan Positif Pagi untuk kelas Anda',
        'actions' => ''
    ]);
    ?>

    <div class="card border-0 shadow-sm mt-4" style="border-radius: 15px; overflow: hidden;">
        <div class="card-header bg-white border-bottom p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold text-dark mb-0"><i class="bi bi-table text-primary me-2"></i> Rekap Kelas <?= $rombel->rombel_nama ?></h5>
                    <p class="text-muted small mb-0 mt-1">Total akumulasi data dari awal sampai saat ini.</p>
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
                            <th class="text-center py-3 text-muted text-uppercase" style="font-size:0.75rem;" width="15%">Hadir</th>
                            <th class="text-center py-3 text-muted text-uppercase" style="font-size:0.75rem;" width="15%">Tidak Hadir</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($rekap)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">Belum ada data siswa di kelas ini atau belum ada entri absensi.</td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1; foreach ($rekap as $r): ?>
                                <tr>
                                    <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                                    <td><?= $r->nim ?></td>
                                    <td class="fw-bold text-dark"><?= $r->nama ?></td>
                                    <td class="text-center fw-bold text-dark"><?= $r->hadir ?></td>
                                    <td class="text-center text-dark"><?= $r->tidak_hadir ?></td>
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
