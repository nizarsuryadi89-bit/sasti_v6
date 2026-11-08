<div class="container-fluid py-3 py-md-4">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-9">
            <!-- Header: Back button and Title -->
            <div class="d-flex align-items-center justify-content-between mb-3 mb-md-4">
                <div class="d-flex align-items-center">
                    <a href="<?= base_url('jurnal_ramadhan') ?>"
                        class="btn btn-light rounded-circle me-2 me-md-3 shadow-sm p-2">
                        <i class="bi bi-arrow-left fs-5"></i>
                    </a>
                    <div>
                        <h5 class="fw-bold mb-0 fs-6 fs-md-4">Detail Laporan</h5>
                        <p class="text-secondary mb-0 extra-small fw-bold text-uppercase opacity-75">
                            <?= date('d M Y', strtotime($jurnal['tanggal'])) ?>
                        </p>
                    </div>
                </div>
                <div>
                    <span
                        class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 px-md-3 py-2 rounded-pill extra-small fw-bold">
                        <i class="bi bi-check-circle-fill me-1"></i> <span class="d-none d-md-inline">Tersimpan</span>
                    </span>
                </div>
            </div>

            <div class="row g-3 g-md-4">
                <div class="col-md-7">
                    <!-- Poe Ibu (Infak) Card -->
                    <div class="card card-modern border-0 shadow-sm mb-3 border-start border-4 border-primary">
                        <div class="card-body p-3 p-md-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="fw-bold text-primary mb-1 extra-small text-uppercase letter-spacing-1"><i
                                            class="bi bi-heart-fill me-2"></i>Poe Ibu (Infak)</h6>
                                    <h3 class="fw-bold mb-0 fs-3 fs-md-2 text-dark">Rp
                                        <?= number_format($jurnal['infak'], 0, ',', '.') ?></h3>
                                </div>
                                <div class="bg-primary bg-opacity-10 p-2 p-md-3 rounded-4">
                                    <i class="bi bi-cash-stack text-primary fs-4 fs-md-3"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Laporan Kegiatan Harian -->
                    <div class="card card-modern border-0 shadow-sm mb-3">
                        <div class="card-header bg-white py-3 px-3 px-md-4 border-bottom border-light">
                            <h6 class="fw-bold mb-0 text-dark small text-uppercase letter-spacing-1"><i
                                    class="bi bi-journal-text me-2 text-primary"></i>Kegiatan Harian</h6>
                        </div>
                        <div class="card-body p-3 p-md-4">
                            <?php if (!empty($jurnal['refleksi_cageur'])): ?>
                                <p class="mb-0 text-dark fw-medium lh-base small">
                                    <?= nl2br(htmlspecialchars($jurnal['refleksi_cageur'])) ?>
                                </p>
                            <?php else: ?>
                                <p class="mb-0 text-muted extra-small italic text-center py-2">Tidak ada narasi kegiatan
                                    harian.</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Aksi Ekologi Card -->
                    <div class="card card-modern border-0 shadow-sm mb-3 border-start border-4 border-success">
                        <div class="card-body p-3 p-md-4">
                            <h6 class="fw-bold mb-3 text-success extra-small text-uppercase letter-spacing-1"><i
                                    class="bi bi-tree me-2"></i>Aksi Ekologi</h6>
                            <div class="row g-2">
                                <?php
                                $ecology = [
                                    ['id' => 'menanam', 'label' => 'Menanam', 'icon' => 'bi-flower1', 'val' => $jurnal['ekologi_menanam']],
                                    ['id' => 'bersih', 'label' => 'Bersih', 'icon' => 'bi-trash3', 'val' => $jurnal['ekologi_bersih_lingkungan']],
                                    ['id' => 'hemat', 'label' => 'Hemat', 'icon' => 'bi-droplet', 'val' => $jurnal['ekologi_hemat_energi']],
                                ];
                                foreach ($ecology as $e):
                                    ?>
                                    <div class="col-4">
                                        <div
                                            class="p-2 py-3 rounded-4 text-center border transition-all <?= $e['val'] ? 'bg-success bg-opacity-10 border-success text-success fw-bold' : 'bg-light border-0 opacity-25' ?>">
                                            <i class="bi <?= $e['icon'] ?> fs-4 d-block mb-1"></i>
                                            <span class="extra-small d-block text-uppercase"><?= $e['label'] ?></span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Legacy: Checklist 7 KAIH (Hanya jika ada data lama/legacy) -->
                    <?php
                    $has_checklist = false;
                    for ($i = 1; $i <= 12; $i++) {
                        if ($jurnal['kegiatan_' . $i]) {
                            $has_checklist = true;
                            break;
                        }
                    }
                    if ($has_checklist):
                        ?>
                        <div class="card card-modern border-0 shadow-sm mb-3 bg-light">
                            <div class="card-header bg-transparent py-3 px-3 border-bottom border-light">
                                <h6 class="fw-bold mb-0 text-dark extra-small text-uppercase opacity-75">Checklist Ibadah
                                    (Legacy)</h6>
                            </div>
                            <div class="card-body p-3">
                                <div class="row g-1">
                                    <?php
                                    $kegiatan = [
                                        1 => "Subuh",
                                        2 => "Zhuhur",
                                        3 => "Ashar",
                                        4 => "Maghrib",
                                        5 => "Tarawih",
                                        6 => "Tadarrus",
                                        7 => "Tahfidz",
                                        8 => "Bantu Ortu",
                                        9 => "Bersih",
                                        10 => "Rawatib",
                                        11 => "Dzikir",
                                        12 => "Puasa"
                                    ];
                                    foreach ($kegiatan as $id => $nama): ?>
                                        <div class="col-4 col-md-3">
                                            <div
                                                class="d-flex align-items-center p-2 rounded <?= $jurnal['kegiatan_' . $id] ? 'bg-white text-primary border border-primary border-opacity-25' : 'bg-transparent text-muted opacity-50' ?>">
                                                <i
                                                    class="bi <?= $jurnal['kegiatan_' . $id] ? 'bi-check-circle-fill' : 'bi-dash' ?> me-2 extra-small"></i>
                                                <span class="extra-small fw-bold"><?= $nama ?></span>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="col-md-5">
                    <!-- Documentation -->
                    <div class="card card-modern border-0 shadow-sm mb-3 sticky-top" style="top: 1rem; z-index: 10;">
                        <div class="card-header bg-white py-3 px-3 border-bottom border-light">
                            <h6 class="fw-bold mb-0 text-dark small text-uppercase letter-spacing-1"><i
                                    class="bi bi-camera me-2 text-primary"></i>Dokumentasi</h6>
                        </div>
                        <div class="card-body p-3">
                            <div class="row g-3">
                                <div class="col-6 col-md-12">
                                    <label class="extra-small text-muted mb-2 fw-bold text-uppercase d-block">Bukti Poe
                                        Ibu</label>
                                    <?php if ($jurnal['foto_infak']): ?>
                                        <img src="<?= base_url('assets/uploads/jurnal/' . $jurnal['foto_infak']) ?>"
                                            class="img-fluid rounded-4 shadow-sm border w-100"
                                            style="object-fit:cover; aspect-ratio: 4/3;">
                                    <?php else: ?>
                                        <div class="bg-light rounded-4 p-4 text-center border-dashed d-flex align-items-center justify-content-center h-100"
                                            style="aspect-ratio: 4/3;">
                                            <i class="bi bi-image-fill opacity-25 fs-1"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-6 col-md-12">
                                    <label class="extra-small text-muted mb-2 fw-bold text-uppercase d-block">Aksi
                                        Ekologi</label>
                                    <?php if ($jurnal['foto_ekologi']): ?>
                                        <img src="<?= base_url('assets/uploads/jurnal/' . $jurnal['foto_ekologi']) ?>"
                                            class="img-fluid rounded-4 shadow-sm border w-100"
                                            style="object-fit:cover; aspect-ratio: 4/3;">
                                    <?php else: ?>
                                        <div class="bg-light rounded-4 p-4 text-center border-dashed d-flex align-items-center justify-content-center h-100"
                                            style="aspect-ratio: 4/3;">
                                            <i class="bi bi-image-fill opacity-25 fs-1"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <hr class="my-3 opacity-5">

                            <?php if ($jurnal['link_sosmed']): ?>
                                <a href="<?= $jurnal['link_sosmed'] ?>" target="_blank"
                                    class="btn btn-primary w-100 py-3 rounded-4 fw-bold shadow-sm">
                                    <i class="bi bi-instagram me-2"></i>Link Postingan
                                </a>
                            <?php else: ?>
                                <button class="btn btn-light w-100 py-3 rounded-4 fw-bold extra-small text-muted" disabled>
                                    <i class="bi bi-link-45deg me-2"></i>Link tidak tersedia
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card-modern {
        border-radius: 20px;
    }

    .rounded-4 {
        border-radius: 16px !important;
    }

    .extra-small {
        font-size: 0.7rem;
    }

    .letter-spacing-1 {
        letter-spacing: 0.5px;
    }

    .border-dashed {
        border: 2px dashed #e2e8f0;
    }
</style>