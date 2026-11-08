<div class="container-fluid pt-md-4 pb-4" style="background: #f8fafc; min-height: 100vh;">
    <!-- Header Section -->
    <?php
    $header_actions = '<a href="'.base_url('absensi_ppp/rekap_ranking').'" class="btn btn-warning rounded-pill px-3 fw-bold shadow-sm me-2 text-dark"><i class="bi bi-trophy-fill"></i> Leaderboard</a>';
    $title_html = '<a href="' . base_url('absensi_ppp') . '" class="text-white text-decoration-none me-2 opacity-75 hover-opacity-100 transition" title="Kembali ke Dashboard"><i class="bi bi-arrow-left-circle-fill"></i></a> Rekap Kehadiran PPP';

    $this->load->view('components/header', [
        'title' => $title_html,
        'subtitle' => 'Rekapitulasi absensi Pembiasaan Positif Pagi per kelas',
        'actions' => $header_actions
    ]);
    ?>

    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-body p-4">
                    <form method="get" action="<?= base_url('absensi_ppp/rekap_kehadiran') ?>">
                        <div class="row align-items-end">
                            <div class="col-md-5">
                                <label class="form-label fw-bold text-muted small text-uppercase">Pilih Kelas</label>
                                <select name="rombel_id" class="form-select rounded-3 border-0 bg-light" onchange="this.form.submit()">
                                    <option value="">-- Pilih Kelas --</option>
                                    <?php foreach ($rombel_list as $r): ?>
                                        <option value="<?= $r->rombel_id ?>" <?= (isset($_GET['rombel_id']) && $_GET['rombel_id'] == $r->rombel_id) ? 'selected' : '' ?>>
                                            <?= $r->rombel_nama ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-2 mt-3 mt-md-0">
                                <button type="submit" class="btn btn-primary rounded-3 w-100 fw-bold">
                                    <i class="bi bi-search me-1"></i> Tampilkan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php if ($rombel_terpilih): ?>
        <div class="card border-0 shadow-sm" style="border-radius: 15px; overflow: hidden;">
            <div class="card-header bg-white border-bottom p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold text-dark mb-0"><i class="bi bi-table text-primary me-2"></i> Rekap Kelas <?= $rombel_terpilih->rombel_nama ?></h5>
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
                                    <td colspan="7" class="text-center py-5 text-muted">Belum ada data siswa di kelas ini atau belum ada entri absensi.</td>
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
    <?php endif; ?>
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
