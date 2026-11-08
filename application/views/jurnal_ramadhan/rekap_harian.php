<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">Rekap Harian Jurnal</h3>
            <p class="text-muted mb-0">Monitoring partisipasi harian siswa dalam pengisian Jurnal Ramadhan.</p>
        </div>
        <div class="d-flex gap-2">
            <?php if ($selected_rombel): ?>
                <?php
                $print_url = base_url('jurnal_ramadhan/print_rekap_harian/' . $selected_rombel);
                if (!empty($start_date) || !empty($end_date)) {
                    $print_url .= '?' . http_build_query(['start_date' => $start_date, 'end_date' => $end_date]);
                }
                ?>
                <a href="<?= $print_url ?>" target="_blank" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                    <i class="bi bi-printer me-1"></i> Print Rekap Harian
                </a>
            <?php endif; ?>
            <a href="<?= base_url('jurnal_ramadhan/rekap') ?>" class="btn btn-outline-dark rounded-pill px-4 fw-bold">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Rekap Umum
            </a>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <form action="<?= base_url('jurnal_ramadhan/rekap_harian') ?>" method="GET" class="row g-3">
                <div class="col-md-2">
                    <label class="form-label small fw-bold text-muted text-uppercase">Pilih Rombel / Kelas</label>
                    <select name="rombel_id" class="form-select rounded-3 border-light shadow-sm"
                        onchange="this.form.submit()">
                        <option value="">-- Pilih Kelas --</option>
                        <?php if ($is_admin): ?>
                            <option value="all" <?= $selected_rombel == 'all' ? 'selected' : '' ?>>-- Semua Kelas --</option>
                        <?php endif; ?>
                        <?php foreach ($rombel_list as $r): ?>
                            <option value="<?= $r['rombel_id'] ?>" <?= $selected_rombel == $r['rombel_id'] ? 'selected' : '' ?>>
                                <?= $r['rombel_nama'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold text-muted text-uppercase">Mulai Tanggal</label>
                    <input type="date" name="start_date" class="form-select rounded-3 border-light shadow-sm"
                        value="<?= $start_date ?>" onchange="this.form.submit()">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-bold text-muted text-uppercase">Sampai Tanggal</label>
                    <input type="date" name="end_date" class="form-select rounded-3 border-light shadow-sm"
                        value="<?= $end_date ?>" onchange="this.form.submit()">
                </div>
                <div class="col-md-2 d-flex align-items-end justify-content-end">
                    <div
                        class="bg-success bg-opacity-10 p-2 rounded-3 border border-success border-opacity-25 text-end w-100">
                        <small class="text-uppercase fw-bold text-success extra-small d-block mb-1">Total Poe
                            Ibu</small>
                        <h5 class="fw-bold text-success mb-0">
                            Rp
                            <?= number_format(array_sum(array_column($rekap['students'], 'total_infak')), 0, ',', '.') ?>
                        </h5>
                    </div>
                </div>
                <div class="col-md-1 d-flex align-items-end justify-content-end">
                    <div class="d-flex flex-column gap-1 small text-muted text-end">
                        <div class="d-flex align-items-center justify-content-end">
                            <i class="bi bi-check-circle-fill text-success me-1"></i> Sudah
                        </div>
                        <div class="d-flex align-items-center justify-content-end">
                            <i class="bi bi-x-circle text-danger me-1"></i> Belum
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Data Grid -->
    <?php if (empty($rekap['students'])): ?>
        <div class="card border-0 shadow-sm rounded-4 text-center py-5">
            <div class="card-body">
                <i class="bi bi-calendar-x display-1 text-muted opacity-25"></i>
                <h5 class="mt-3 fw-bold text-muted">Silakan pilih kelas untuk melihat data.</h5>
            </div>
        </div>
    <?php else: ?>
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="sticky-col ps-4 py-3" style="min-width: 250px; background: #f8f9fa; z-index: 2;">Nama
                                Siswa</th>
                            <th class="text-center bg-light small py-3" style="min-width: 110px;">Total Poe Ibu</th>
                            <?php foreach ($rekap['dates'] as $date): ?>
                                <th class="text-center small py-3" style="min-width: 60px;">
                                    <?= date('d/m', strtotime($date)) ?>
                                </th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rekap['students'] as $s): ?>
                            <tr>
                                <td class="sticky-col ps-4 fw-bold text-dark" style="background: white; z-index: 1;">
                                    <div class="d-flex align-items-center gap-2">
                                        <?= $s['nama'] ?>
                                        <?php
                                        $filled_count = isset($rekap['entries'][$s['user_id']]) ? count($rekap['entries'][$s['user_id']]) : 0;
                                        $reward = '';
                                        if ($filled_count >= 16)
                                            $reward = '⭐⭐⭐⭐⭐';
                                        elseif ($filled_count >= 14)
                                            $reward = '⭐⭐⭐⭐';
                                        elseif ($filled_count >= 11)
                                            $reward = '⭐⭐⭐';
                                        elseif ($filled_count >= 8)
                                            $reward = '⭐⭐';
                                        elseif ($filled_count >= 5)
                                            $reward = '⭐';
                                        else
                                            $reward = '🙁';
                                        ?>
                                        <span class="small" title="<?= $filled_count ?> Hari Pengisian"
                                            style="cursor: help;"><?= $reward ?></span>
                                    </div>
                                    <div class="small text-muted fw-normal">
                                        <?= $s['nim'] ?>         <?= $selected_rombel == 'all' ? '| ' . $s['rombel_nama'] : '' ?>
                                    </div>
                                </td>
                                <td class="text-center py-3">
                                    <div class="fw-bold text-success small">
                                        Rp <?= number_format(isset($s['total_infak']) ? $s['total_infak'] : 0, 0, ',', '.') ?>
                                    </div>
                                </td>
                                <?php foreach ($rekap['dates'] as $date): ?>
                                    <td class="text-center py-3">
                                        <?php if (isset($rekap['entries'][$s['user_id']][$date])): ?>
                                            <i class="bi bi-check-circle-fill text-success fs-5"></i>
                                        <?php else: ?>
                                            <i class="bi bi-x-circle text-danger opacity-25"></i>
                                        <?php endif; ?>
                                    </td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
    .sticky-col {
        position: sticky;
        left: 0;
        border-right: 2px solid #dee2e6 !important;
    }

    .table-responsive {
        max-height: 75vh;
    }

    .table thead th {
        border-top: none;
    }
</style>