<div class="container-fluid px-3 px-md-4 py-4">
    <?php $this->load->view('kurikulum/header_context'); ?>

    <!-- Filter Ruangan & Hari -->
    <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
        <div class="card-body p-3 p-md-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <h5 class="fw-bold text-dark mb-1 outfit">
                        <i class="bi bi-door-open text-primary me-2"></i> Jadwal Pemakaian Ruangan Pembelajaran
                    </h5>
                    <p class="text-muted small mb-0">Lihat okupansi ruangan (Lab, Ruang Teori, Multimedia) untuk mengetahui kelas dan guru yang sedang menggunakan ruang.</p>
                </div>
                <form method="GET" action="<?= base_url('kurikulum/jadwal_ruang') ?>" class="d-flex flex-wrap align-items-center gap-2">
                    <div>
                        <select name="ruangan" class="form-select rounded-pill form-select-sm" style="min-width: 170px;" onchange="this.form.submit()">
                            <?php foreach ($ruangan_list as $rg): ?>
                                <option value="<?= htmlspecialchars($rg) ?>" <?= ($selected_ruang == $rg) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($rg) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <select name="hari" class="form-select rounded-pill form-select-sm" onchange="this.form.submit()">
                            <option value="Semua" <?= ($selected_hari == 'Semua') ? 'selected' : '' ?>>Semua Hari</option>
                            <?php foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $h): ?>
                                <option value="<?= $h ?>" <?= ($selected_hari == $h) ? 'selected' : '' ?>><?= $h ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Info Ruangan Terpilih -->
    <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
        <div class="card-body p-4">
            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center p-3" style="width: 50px; height: 50px;">
                    <i class="bi bi-building fs-4"></i>
                </div>
                <div>
                    <h5 class="fw-bold text-dark mb-0 outfit"><?= htmlspecialchars($selected_ruang) ?></h5>
                    <small class="text-muted">Total <b><?= count($jadwal_ruang) ?></b> sesi pembelajaran terjadwal di ruangan ini.</small>
                </div>
            </div>

            <?php if (empty($jadwal_ruang)): ?>
                <div class="text-center py-5">
                    <div class="rounded-circle bg-light d-inline-flex p-3 mb-3 text-muted">
                        <i class="bi bi-calendar-check fs-1"></i>
                    </div>
                    <h6 class="fw-bold text-dark">Ruangan Kosong / Bebas Jam</h6>
                    <p class="text-muted small mb-0">Tidak ada jadwal KBM yang teralokasi ke ruangan ini pada hari yang dipilih.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="border-0 rounded-start-3 text-secondary small fw-bold">HARI</th>
                                <th class="border-0 text-secondary small fw-bold">WAKTU (JAM)</th>
                                <th class="border-0 text-secondary small fw-bold">KELAS</th>
                                <th class="border-0 text-secondary small fw-bold">MATA PELAJARAN</th>
                                <th class="border-0 text-secondary small fw-bold">GURU PENGAJAR</th>
                                <th class="border-0 rounded-end-3 text-secondary small fw-bold text-end">STATUS OKUPANSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($jadwal_ruang as $row): ?>
                                <tr>
                                    <td>
                                        <span class="badge bg-light text-primary border rounded-pill px-2.5 py-1 fw-bold">
                                            <?= htmlspecialchars($row->hari) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="fw-bold text-dark outfit">
                                            <?= htmlspecialchars($row->jam_mulai ?: '07.00') ?> – <?= htmlspecialchars($row->jam_selesai ?: '08.30') ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary text-white rounded-pill px-2.5 py-1">
                                            Kelas <?= htmlspecialchars($row->rombel_nama) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-dark"><?= htmlspecialchars($row->nama_mapel) ?></div>
                                    </td>
                                    <td>
                                        <div class="small text-secondary">
                                            <i class="bi bi-person me-1"></i> <?= htmlspecialchars($row->nama_guru) ?>
                                        </div>
                                    </td>
                                    <td class="text-end">
                                        <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1 fw-bold">
                                            <i class="bi bi-check-circle-fill me-1"></i> Terpakai
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
