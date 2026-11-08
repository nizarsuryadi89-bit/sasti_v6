<div class="container-fluid py-4" style="background: #f8fafc; min-height: 100vh;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="<?= base_url('absensi_keputrian') ?>" class="btn btn-light rounded-pill shadow-sm fw-bold text-dark">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
        </a>
        <form method="GET" action="" class="d-flex gap-2 align-items-center">
            <label class="fw-bold text-muted mb-0">Pilih Tanggal:</label>
            <input type="date" name="tanggal" class="form-control rounded-pill shadow-sm" style="width: auto;" value="<?= htmlspecialchars($tanggal_ini ?? date('Y-m-d')) ?>" onchange="this.form.submit()">
        </form>
    </div>

    <h2 class="fw-bold mb-4 text-dark"><i class="bi bi-activity me-2" style="color: #ec4899;"></i> Monitoring Input Keputrian (<?= htmlspecialchars($hari_ini) ?>, <?= date('d M Y', strtotime($tanggal_ini ?? date('Y-m-d'))) ?>)</h2>
    
    <?php if(empty($monitoring_hari_ini)): ?>
        <div class="alert alert-light border-0 shadow-sm rounded-4 text-center py-5">
            <i class="bi bi-calendar-x text-muted" style="font-size: 3rem;"></i>
            <h5 class="fw-bold mt-3 text-dark">Tidak Ada Jadwal</h5>
            <p class="text-muted mb-0">Tidak ada jadwal kegiatan Keputrian untuk hari <?= htmlspecialchars($hari_ini) ?>. (Biasanya hanya hari Jumat)</p>
        </div>
    <?php else: 
        $kelas_x = [];
        $kelas_xi = [];
        $kelas_xii = [];
        $kelas_lain = [];

        foreach ($monitoring_hari_ini as $m) {
            if (strpos($m->rombel_nama, 'XII') === 0) {
                $kelas_xii[] = $m;
            } elseif (strpos($m->rombel_nama, 'XI') === 0) {
                $kelas_xi[] = $m;
            } elseif (strpos($m->rombel_nama, 'X') === 0) {
                $kelas_x[] = $m;
            } else {
                $kelas_lain[] = $m;
            }
        }
    ?>
        
        <div class="row g-4">
            <?php 
            // Fungsi helper untuk merender tabel per tingkat
            function render_tabel_tingkat($judul, $data, $bg_class = 'bg-primary') {
                if (empty($data)) return;
            ?>
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-sm h-100" style="border-radius: 16px; overflow: hidden;">
                        <div class="card-header <?= $bg_class ?> text-white text-center py-3 border-0">
                            <h5 class="mb-0 fw-bold"><?= $judul ?></h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0" style="font-size: 0.85rem;">
                                    <thead class="bg-light">
                                        <tr>
                                            <th class="px-3 py-2 border-0 text-muted">Kelas</th>
                                            <th class="px-3 py-2 border-0 text-muted text-end">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($data as $m): ?>
                                        <tr>
                                            <td class="px-3 py-3 text-dark align-middle">
                                                <div class="fw-bold"><?= htmlspecialchars($m->rombel_nama) ?></div>
                                                <div class="text-muted small" style="font-size: 0.7rem;"><?= htmlspecialchars($m->nama_guru ?: 'Belum Ditugaskan') ?></div>
                                            </td>
                                            <td class="px-3 py-3 text-end align-middle">
                                                <?php if($m->sudah_input > 0): ?>
                                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1 border border-success"><i class="bi bi-check-circle-fill"></i> Selesai</span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-1 border border-danger"><i class="bi bi-x-circle-fill"></i> Belum</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            <?php 
            } 
            ?>

            <!-- Render Kelas X (Warna Biru) -->
            <?php render_tabel_tingkat('Tingkat X', $kelas_x, 'bg-primary'); ?>
            
            <!-- Render Kelas XI (Warna Kuning/Orange) -->
            <?php render_tabel_tingkat('Tingkat XI', $kelas_xi, 'bg-warning text-dark'); ?>
            
            <!-- Render Kelas XII (Warna Merah) -->
            <?php render_tabel_tingkat('Tingkat XII', $kelas_xii, 'bg-danger'); ?>

            <!-- Render Kelas Lain jika ada (Warna Abu-abu) -->
            <?php render_tabel_tingkat('Lainnya', $kelas_lain, 'bg-secondary'); ?>
        </div>
        
    <?php endif; ?>
</div>
