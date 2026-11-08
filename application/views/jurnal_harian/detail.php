<div class="container-fluid py-4 px-3 px-md-4">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <a href="<?= base_url('jurnal_harian') ?>" class="btn btn-outline-secondary rounded-pill px-3">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
                <h4 class="fw-bold mb-0">Detail Jurnal Harian</h4>
                <span class="badge bg-primary rounded-pill px-3 py-2">
                    <?= date('d F Y', strtotime($jurnal['tanggal'])) ?>
                </span>
            </div>

            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0 text-primary">
                        <i class="bi bi-check2-square me-2"></i>Status 7 Kebiasaan Anak Hebat
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <?php
                        $habits = [
                            1 => 'Bangun Pagi Tepat Waktu (Subuh/Doa Pagi)',
                            2 => 'Beribadah Tepat Waktu',
                            3 => 'Berolahraga & Aktivitas Fisik',
                            4 => 'Makan Makanan Sehat & Bergizi',
                            5 => 'Gemar Membaca & Belajar Mandiri',
                            6 => 'Membantu Orang Tua & Berbuat Kebaikan',
                            7 => 'Tidur Tepat Waktu & Istirahat Cukup'
                        ];

                        foreach ($habits as $idx => $label):
                            $val = $jurnal['kebiasaan_' . $idx];
                        ?>
                            <div class="col-12">
                                <div class="p-3 rounded-3 border d-flex align-items-center justify-content-between <?= $val ? 'bg-success bg-opacity-10 border-success' : 'bg-light border-light' ?>">
                                    <div class="d-flex align-items-center">
                                        <div class="badge rounded-circle <?= $val ? 'bg-success' : 'bg-secondary' ?> p-2 me-3">
                                            <i class="bi <?= $val ? 'bi-check-lg' : 'bi-x-lg' ?> text-white fs-6"></i>
                                        </div>
                                        <span class="fw-semibold text-dark"><?= $label ?></span>
                                    </div>
                                    <span class="badge <?= $val ? 'bg-success' : 'bg-secondary' ?> rounded-pill">
                                        <?= $val ? 'Terlaksana' : 'Belum' ?>
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Catatan Refleksi -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-dark mb-2"><i class="bi bi-journal-text me-2 text-primary"></i>Catatan Refleksi Hari Ini:</h6>
                    <p class="text-secondary bg-light p-3 rounded-3 border mb-0">
                        <?= !empty($jurnal['catatan_refleksi']) ? nl2br(htmlspecialchars($jurnal['catatan_refleksi'])) : '<em class="text-muted">Tidak ada catatan refleksi.</em>' ?>
                    </p>
                </div>
            </div>

            <!-- Teacher Note if any -->
            <?php if ($jurnal['is_approved']): ?>
                <div class="card border-0 bg-success bg-opacity-10 rounded-4 p-4 text-success border-success">
                    <h6 class="fw-bold mb-1"><i class="bi bi-patch-check-fill me-2"></i>Verifikasi Guru:</h6>
                    <p class="mb-0">Nilai: <strong><?= $jurnal['nilai'] ?: 100 ?></strong> | Catatan Guru: <?= htmlspecialchars($jurnal['keterangan_guru'] ?: 'Sangat Baik!') ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
