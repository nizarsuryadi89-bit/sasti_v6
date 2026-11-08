<style>
    .detail-body {
        background-color: #f8fafc;
        min-height: 100vh;
        padding: 2rem;
    }
    .profile-card {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        margin-bottom: 2rem;
    }
    .violation-item {
        border-left: 4px solid #ef4444;
        background: white;
        margin-bottom: 1rem;
        padding: 1rem 1.5rem;
        border-radius: 12px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    }
</style>

<div class="detail-body">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0"><i class="bi bi-person-badge-fill me-2 text-primary"></i>Detail Konseling</h3>
        <a href="<?= base_url('ekonseling') ?>" class="btn btn-light rounded-pill px-4">
            <i class="bi bi-arrow-left me-2"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="profile-card text-center">
                <div class="mb-3">
                    <?php if($siswa->foto): ?>
                        <img src="<?= base_url('assets/foto_siswa/'.$siswa->foto) ?>" class="rounded-circle" width="120" height="120" style="object-fit: cover; border: 5px solid #f1f5f9;">
                    <?php else: ?>
                        <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center mx-auto" style="width: 120px; height: 120px;">
                            <i class="bi bi-person fs-1 text-primary"></i>
                        </div>
                    <?php endif; ?>
                </div>
                <h5 class="fw-bold mb-1"><?= $siswa->nama ?></h5>
                <p class="text-muted small mb-3"><?= $siswa->nim ?> • <?= $siswa->rombel ?></p>
                
                <div class="p-3 bg-danger bg-opacity-10 rounded-4">
                    <small class="text-danger fw-bold text-uppercase d-block mb-1" style="font-size: 0.65rem;">Total Poin Pelanggaran</small>
                    <h2 class="fw-bold text-danger mb-0"><?= $total_poin ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <h5 class="fw-bold mb-3">Riwayat Pelanggaran (Tahun <?= $tanggal ?>)</h5>
            <?php if(empty($pelanggaran)): ?>
                <div class="text-center py-5 bg-white rounded-4">
                    <p class="text-muted mb-0">Tidak ada riwayat pelanggaran.</p>
                </div>
            <?php else: ?>
                <?php foreach($pelanggaran as $p): ?>
                    <div class="violation-item">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="fw-bold mb-1"><?= $p->pelanggaran_nama ?></h6>
                                <p class="small text-muted mb-0"><?= date('d M Y', strtotime($p->pelanggaran_tgl)) ?></p>
                                <?php if($p->keterangan): ?>
                                    <p class="mt-2 mb-0 small text-dark fst-italic">"<?= $p->keterangan ?>"</p>
                                <?php endif; ?>
                            </div>
                            <span class="badge bg-danger rounded-pill px-3"><?= $p->pelanggaran_point ?> Pts</span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
