<div class="container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Data Ruangan Sarpras</h3>
            <div class="text-muted">Daftar ruangan aktif yang digunakan pada Live 3D.</div>
        </div>
        <a href="<?= base_url('live?mode=sarana') ?>" class="btn btn-outline-primary rounded-pill px-3">
            <i class="bi bi-boxes me-1"></i> Lihat Peta Live
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-3 p-lg-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                <div>
                    <h5 class="fw-bold mb-1">Daftar Ruangan</h5>
                    <div class="small text-muted"><?= count($rooms) ?> ruangan ditemukan</div>
                </div>
                <form method="get" action="<?= base_url('sarpras') ?>" class="d-flex gap-2">
                    <input type="search" name="q" value="<?= html_escape($search) ?>" class="form-control" placeholder="Cari nama / kode ruangan">
                    <button class="btn btn-primary" aria-label="Cari"><i class="bi bi-search"></i></button>
                </form>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>Kode</th><th>Nama Ruangan</th><th>Jenis</th><th class="text-center">Kapasitas</th><th class="text-center">Jumlah Aset</th><th class="text-end">Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rooms as $room): ?>
                            <tr>
                                <td class="fw-semibold text-nowrap"><?= html_escape($room['kode_ruangan']) ?></td>
                                <td class="fw-semibold"><?= html_escape($room['nama_ruangan']) ?></td>
                                <td><span class="badge bg-light text-secondary border"><?= html_escape($room['jenis_ruangan'] ?: 'Umum') ?></span></td>
                                <td class="text-center"><?= $room['kapasitas'] !== null ? (int)$room['kapasitas'] : '—' ?></td>
                                <td class="text-center"><span class="badge rounded-pill bg-primary-subtle text-primary"><?= (int)$room['jumlah_aset'] ?> aset</span></td>
                                <td class="text-end text-nowrap">
                                    <?php if ($can_manage): ?>
                                        <a class="btn btn-sm btn-primary rounded-pill px-3" href="<?= base_url('sarpras/manage_live?ruangan_id=' . (int)$room['id']) ?>"><i class="bi bi-box-seam me-1"></i>Kelola Aset</a>
                                    <?php else: ?>
                                        <a class="btn btn-sm btn-outline-primary rounded-pill px-3" href="<?= base_url('live?mode=sarana') ?>"><i class="bi bi-eye me-1"></i>Lihat di Live</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($rooms)): ?>
                            <tr><td colspan="6" class="text-center py-5 text-muted">Tidak ada ruangan yang cocok dengan pencarian.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
