<div class="py-4 bg-light border-bottom">
    <div class="container-xl">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 small">
                <li class="breadcrumb-item"><a href="<?= base_url('web') ?>" class="text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item"><a href="<?= base_url('web/profil') ?>" class="text-decoration-none">Akademik</a></li>
                <li class="breadcrumb-item active" aria-current="page">Direktori Guru & GTK</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-primary mb-0">Direktori Guru & Tenaga Kependidikan</h2>
    </div>
</div>

<div class="py-5">
    <div class="container-xl">
        <!-- Search Bar -->
        <div class="web-card p-3 p-md-4 mb-4">
            <form action="<?= base_url('web/guru') ?>" method="GET" class="row g-3 align-items-center">
                <div class="col-md-9">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="q" class="form-control border-start-0 shadow-none" placeholder="Cari nama guru, NIP, atau mata pelajaran..." value="<?= htmlspecialchars(!empty($search_keyword) ? $search_keyword : '') ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-primary fw-bold w-100" type="submit">Cari Guru / GTK</button>
                </div>
            </form>
        </div>

        <!-- Teachers Grid -->
        <div class="row g-4 row-cols-2 row-cols-md-3 row-cols-lg-4">
            <?php foreach ($guru_list as $g): ?>
                <div class="col">
                    <div class="web-card text-center p-4 h-100 d-flex flex-column align-items-center">
                        <div class="mb-3 position-relative d-inline-block" style="width: 110px; height: 110px;">
                            <?php 
                            $foto_src = !empty($g->foto) ? 'https://siaga.sman4-tsm.sch.id/assets/foto_guru/' . $g->foto : '';
                            ?>
                            <?php if (!empty($foto_src)): ?>
                                <img src="<?= $foto_src ?>" alt="<?= htmlspecialchars($g->guru_namalengkap) ?>" class="rounded-circle shadow-sm w-100 h-100" style="object-fit: cover; border: 3px solid var(--accent);" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <div class="rounded-circle bg-primary text-white align-items-center justify-content-center fw-bold fs-2 w-100 h-100 shadow-sm border border-3 border-warning" style="display: none;">
                                    <?= strtoupper(substr($g->guru_namalengkap, 0, 1)) ?>
                                </div>
                            <?php else: ?>
                                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold fs-2 w-100 h-100 shadow-sm border border-3 border-warning">
                                    <?= strtoupper(substr($g->guru_namalengkap, 0, 1)) ?>
                                </div>
                            <?php endif; ?>
                            <span class="badge bg-success rounded-circle position-absolute bottom-0 end-0 p-1 border border-2 border-white" style="width: 16px; height: 16px;" title="Aktif"></span>
                        </div>
                        <h6 class="fw-bold mb-1 text-dark flex-grow-1" style="font-size: 0.92rem; line-height: 1.3;">
                            <?= htmlspecialchars($g->guru_namalengkap) ?>
                        </h6>
                        <?php if (!empty($g->guru_nip) && $g->guru_nip != '-'): ?>
                            <small class="text-muted mb-2 d-block" style="font-size: 0.72rem;">NIP. <?= htmlspecialchars($g->guru_nip) ?></small>
                        <?php endif; ?>
                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-1 rounded-pill mt-auto fw-semibold" style="font-size: 0.75rem;">
                            <?= htmlspecialchars(!empty($g->guru_mapel) ? $g->guru_mapel : 'Guru Mata Pelajaran') ?>
                        </span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
