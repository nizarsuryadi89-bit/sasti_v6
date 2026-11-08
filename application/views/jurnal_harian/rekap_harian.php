<div class="container-fluid py-4 px-3 px-md-4">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
        <div>
            <h3 class="fw-bold text-dark mb-1"><i class="bi bi-grid-3x3 text-primary me-2"></i>Matrix Grid Jurnal Harian</h3>
            <p class="text-muted mb-0">Pantau presensi pengisian 7 kebiasaan harian per tanggal secara menyeluruh.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= base_url('jurnal_harian/rekap?rombel_id=' . $selected_rombel) ?>" class="btn btn-outline-secondary rounded-pill px-4 fw-bold">
                <i class="bi bi-list-ul me-1"></i> Rekap Per Siswa
            </a>
            <?php if (!empty($selected_rombel)): ?>
                <a href="<?= base_url('jurnal_harian/print_rekap_harian/' . $selected_rombel . '?start_date=' . $start_date . '&end_date=' . $end_date) ?>" target="_blank" class="btn btn-primary rounded-pill px-4 fw-bold">
                    <i class="bi bi-printer me-1"></i> Cetak Grid Matrix
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Filter Rombel -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <form action="<?= base_url('jurnal_harian/rekap_harian') ?>" method="GET" class="row g-3 align-items-end">
                <div class="col-12 col-md-5">
                    <label class="form-label fw-bold text-dark">Pilih Kelas (Rombel)</label>
                    <select name="rombel_id" class="form-select rounded-3" required>
                        <option value="">-- Pilih Kelas --</option>
                        <?php if ($is_admin): ?>
                            <option value="all" <?= $selected_rombel == 'all' ? 'selected' : '' ?>>-- Semua Kelas --</option>
                        <?php endif; ?>
                        <?php foreach ($rombel_list as $r): ?>
                            <option value="<?= $r['rombel_id'] ?>" <?= $selected_rombel == $r['rombel_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($r['rombel_nama']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label fw-bold text-dark">Dari Tanggal</label>
                    <input type="date" name="start_date" class="form-control rounded-3" value="<?= $start_date ?>">
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label fw-bold text-dark">Sampai Tanggal</label>
                    <input type="date" name="end_date" class="form-control rounded-3" value="<?= $end_date ?>">
                </div>
                <div class="col-12 col-md-1">
                    <button type="submit" class="btn btn-primary rounded-3 w-100 fw-bold">
                        <i class="bi bi-filter"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Grid Matrix Table -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <?php if (empty($rekap['students'])): ?>
                <div class="text-center py-5">
                    <i class="bi bi-grid text-muted display-1 opacity-25"></i>
                    <p class="text-muted fw-bold mt-3">Silakan pilih kelas untuk menampilkan matrix harian.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0 text-center">
                        <thead class="table-light">
                            <tr>
                                <th class="text-start ps-4" style="min-width: 200px;">Nama Siswa</th>
                                <?php if (empty($rekap['dates'])): ?>
                                    <th>Belum Ada Data Pengisian</th>
                                <?php else: ?>
                                    <?php foreach ($rekap['dates'] as $d): ?>
                                        <th class="small py-2" style="min-width: 50px;">
                                            <div><?= date('d/m', strtotime($d)) ?></div>
                                            <small class="text-muted extra-small"><?= date('D', strtotime($d)) ?></small>
                                        </th>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rekap['students'] as $st): ?>
                                <tr>
                                    <td class="text-start ps-4 fw-bold text-dark">
                                        <?= htmlspecialchars($st['nama']) ?>
                                        <small class="d-block text-muted fw-normal"><?= htmlspecialchars($st['nim']) ?></small>
                                    </td>
                                    <?php if (empty($rekap['dates'])): ?>
                                        <td class="text-muted small">-</td>
                                    <?php else: ?>
                                        <?php foreach ($rekap['dates'] as $d): ?>
                                            <?php
                                            $total_centang = isset($rekap['entries'][$st['user_id']][$d]) ? $rekap['entries'][$st['user_id']][$d] : null;
                                            ?>
                                            <td>
                                                <?php if ($total_centang !== null): ?>
                                                    <span class="badge bg-success rounded-circle p-2" title="<?= $total_centang ?> Kebiasaan terlaksana">
                                                        <i class="bi bi-check-lg text-white"></i>
                                                    </span>
                                                <?php else: ?>
                                                    <span class="text-muted opacity-25">
                                                        <i class="bi bi-x-circle-fill"></i>
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
