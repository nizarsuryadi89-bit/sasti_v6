<div class="px-2 pb-5">
    <?php
    $this->load->view('components/header', [
        'title'    => 'Semua Kuis Kelas ⚡',
        'subtitle' => 'Akses cepat seluruh kuis & bank soal di semua kelas tanpa harus membuka rombel satu per satu',
        'actions'  => '<a href="' . base_url('akademik') . '" class="btn btn-premium btn-premium-light shadow-sm"><i class="bi bi-arrow-left me-1"></i> Kembali ke Akademik</a>'
    ]);

    $now = time();
    $total_kuis = count($kuis_list);
    $total_aktif = 0;
    $total_soal_all = 0;
    foreach ($kuis_list as $k) {
        $total_soal_all += (int) ($k->total_soal ?? 0);
        $mulai = !empty($k->waktu_mulai) ? strtotime($k->waktu_mulai) : 0;
        $selesai = !empty($k->waktu_selesai) ? strtotime($k->waktu_selesai) : 0;
        if (($k->status ?? 'aktif') === 'aktif' || ($mulai && $selesai && $now >= $mulai && $now <= $selesai)) {
            $total_aktif++;
        }
    }
    ?>

    <!-- Ringkasan -->
    <div class="row g-3 mb-4">
        <div class="col-4">
            <div class="card border-0 shadow-sm rounded-4 p-3">
                <div class="text-muted small fw-semibold">Total Kuis</div>
                <div class="fs-4 fw-bold text-dark"><?= $total_kuis ?></div>
            </div>
        </div>
        <div class="col-4">
            <div class="card border-0 shadow-sm rounded-4 p-3">
                <div class="text-muted small fw-semibold">Status Aktif</div>
                <div class="fs-4 fw-bold text-success"><?= $total_aktif ?></div>
            </div>
        </div>
        <div class="col-4">
            <div class="card border-0 shadow-sm rounded-4 p-3">
                <div class="text-muted small fw-semibold">Total Butir Soal</div>
                <div class="fs-4 fw-bold text-primary"><?= $total_soal_all ?></div>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="card border-0 shadow-sm rounded-4 p-3 mb-4">
        <div class="row g-2 align-items-center">
            <div class="col-12 col-md-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light border-0"><i class="bi bi-search"></i></span>
                    <input type="text" id="filterSearchKuis" class="form-control bg-light border-0" placeholder="Cari judul kuis, mapel, atau nama guru...">
                </div>
            </div>
            <div class="col-6 col-md-4">
                <select id="filterKelasKuis" class="form-select form-select-sm bg-light border-0">
                    <option value="">Semua Kelas</option>
                    <?php foreach ($kelas_map as $rid => $rnama): ?>
                        <option value="<?= (int) $rid ?>"><?= htmlspecialchars($rnama) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-md-3">
                <select id="filterStatusKuis" class="form-select form-select-sm bg-light border-0">
                    <option value="">Semua Status</option>
                    <option value="berlangsung">Sedang Berlangsung / Aktif</option>
                    <option value="selesai">Selesai / Lewat Jadwal</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Grid Kartu Kuis -->
    <?php if (empty($kuis_list)): ?>
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
            <i class="bi bi-lightning-charge display-4 text-muted opacity-25"></i>
            <p class="text-muted mt-3 mb-0">Belum ada kuis yang dibuat pada kelas Anda.</p>
        </div>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3" id="kuisCardsGrid">
            <?php foreach ($kuis_list as $k): ?>
                <?php
                $mulai = !empty($k->waktu_mulai) ? strtotime($k->waktu_mulai) : 0;
                $selesai = !empty($k->waktu_selesai) ? strtotime($k->waktu_selesai) : 0;
                $is_selesai = ($selesai && $now > $selesai);
                $status_key = $is_selesai ? 'selesai' : 'berlangsung';
                $search_blob = strtolower(($k->judul ?? '') . ' ' . ($k->nama_mapel ?? '') . ' ' . ($k->rombel_nama ?? '') . ' ' . ($k->guru_namalengkap ?? ''));
                ?>
                <div class="col kuis-shortcut-card"
                     data-kelas="<?= (int) $k->rombel_id ?>"
                     data-status="<?= $status_key ?>"
                     data-search="<?= htmlspecialchars($search_blob) ?>">
                    <div class="card h-100 border-0 shadow-sm rounded-4">
                        <div class="card-body p-3 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2 py-1 fw-bold" style="font-size: 0.72rem;">
                                        <?= htmlspecialchars($k->rombel_nama) ?>
                                    </span>
                                    <span class="badge bg-light text-dark border rounded-pill px-2 py-1" style="font-size: 0.72rem;">
                                        <?= htmlspecialchars($k->nama_mapel ?? '-') ?>
                                    </span>
                                </div>
                                <span class="badge <?= $is_selesai ? 'bg-secondary' : 'bg-success' ?> rounded-pill flex-shrink-0" style="font-size: 0.68rem;">
                                    <?= $is_selesai ? 'Selesai' : 'Aktif' ?>
                                </span>
                            </div>

                            <h6 class="fw-bold text-dark mb-1" style="line-height: 1.35;">
                                <?= htmlspecialchars($k->judul) ?>
                            </h6>

                            <?php if ($is_admin_view && !empty($k->guru_namalengkap)): ?>
                                <div class="small text-muted mb-1">
                                    <i class="bi bi-person me-1"></i><?= htmlspecialchars($k->guru_namalengkap) ?>
                                </div>
                            <?php endif; ?>

                            <div class="small text-muted mb-3">
                                <?php if ($mulai && $selesai): ?>
                                    <div><i class="bi bi-calendar-event me-1"></i><?= date('d M Y H:i', $mulai) ?> – <?= date('d M Y H:i', $selesai) ?></div>
                                <?php endif; ?>
                                <div class="mt-1 d-flex gap-3">
                                    <span><i class="bi bi-question-circle me-1 text-primary"></i><strong><?= (int) $k->total_soal ?></strong> Soal</span>
                                    <span><i class="bi bi-people me-1 text-success"></i><strong><?= (int) $k->total_peserta ?></strong> Peserta</span>
                                    <span><i class="bi bi-stopwatch me-1 text-warning"></i><strong><?= (int) ($k->durasi ?? 0) ?></strong> Mnt</span>
                                </div>
                            </div>

                            <div class="row g-2 mt-auto">
                                <div class="col-6">
                                    <a href="<?= base_url('akademik/manage_soal/' . $k->id) ?>" class="btn btn-primary btn-sm w-100 rounded-3 fw-semibold py-2">
                                        <i class="bi bi-pencil-square me-1"></i> Kelola Soal
                                    </a>
                                </div>
                                <div class="col-6">
                                    <a href="<?= base_url('akademik/lihat_hasil_kuis/' . $k->id) ?>" class="btn btn-success btn-sm w-100 rounded-3 fw-semibold py-2">
                                        <i class="bi bi-bar-chart-line me-1"></i> Hasil Kuis
                                    </a>
                                </div>
                                <div class="col-12">
                                    <a href="<?= base_url('akademik/kuis/' . $k->jadwal_id) ?>" class="btn btn-outline-secondary btn-sm w-100 rounded-3 fw-semibold">
                                        <i class="bi bi-box-arrow-up-right me-1"></i> Buka Halaman Kuis Kelas
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    function applyKuisFilter() {
        var q = (document.getElementById('filterSearchKuis').value || '').toLowerCase().trim();
        var kls = document.getElementById('filterKelasKuis').value;
        var st = document.getElementById('filterStatusKuis').value;

        document.querySelectorAll('.kuis-shortcut-card').forEach(function(card) {
            var matchQ = !q || (card.getAttribute('data-search') || '').indexOf(q) !== -1;
            var matchK = !kls || card.getAttribute('data-kelas') === kls;
            var matchS = !st || card.getAttribute('data-status') === st;
            card.style.display = (matchQ && matchK && matchS) ? '' : 'none';
        });
    }

    ['filterSearchKuis', 'filterKelasKuis', 'filterStatusKuis'].forEach(function(id) {
        var el = document.getElementById(id);
        if (el) el.addEventListener(id === 'filterSearchKuis' ? 'input' : 'change', applyKuisFilter);
    });
});
</script>
