<div class="container-fluid py-5">
    <div class="row justify-content-center">
        <div class="col-lg-12">

            <!-- Welcome Section -->
            <div class="card border-0 shadow-sm rounded-4 mb-4"
                style="background: linear-gradient(120deg,rgb(14, 184, 133) 0%,rgb(41, 145, 126) 100%); color: white;">
                <div class="card-body p-4 p-lg-5 position-relative overflow-hidden">
                    <div class="position-relative z-1">
                        <h2 class="fw-bold mb-1">Selamat Datang, Orang Tua <?= $siswa['nama'] ?></h2>
                        <p class="mb-0 opacity-75">Pantau perkembangan akademik dan karakter putra/putri Anda.</p>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Profile Summary -->
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-4 text-center">
                            <div class="mb-3">
                                <?php if ($siswa['foto']): ?>
                                    <img src="<?= base_url('assets/foto_siswa/' . $siswa['foto']) ?>"
                                        class="rounded-circle shadow-sm" width="120" height="120" style="object-fit:cover;">
                                <?php else: ?>
                                    <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center text-secondary"
                                        style="width:120px; height:120px;">
                                        <i class="fas fa-user fa-3x"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <h5 class="fw-bold mb-1"><?= $siswa['nama'] ?></h5>
                            <p class="text-muted mb-3"><?= $siswa['nisn'] ?> / <?= $siswa['rombel_nama'] ?></p>
                            <div class="d-grid gap-2">
                                <button class="btn btn-outline-primary btn-sm rounded-pill">
                                    <i class="fas fa-id-card me-2"></i>Detail Profil
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stats -->
                <div class="col-md-8">
                    <div class="row g-3 mb-4">
                        <div class="col-6 col-md-3">
                            <div class="card border-0 shadow-sm rounded-4 h-100">
                                <div class="card-body p-3 text-center">
                                    <div class="mb-2 text-success">
                                        <i class="fas fa-calendar-check fa-2x"></i>
                                    </div>
                                    <h3 class="fw-bold mb-0"><?= $hadir_bulan_ini ?></h3>
                                    <small class="text-muted">Kehadiran Bulan Ini</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="card border-0 shadow-sm rounded-4 h-100">
                                <div class="card-body p-3 text-center">
                                    <div class="mb-2 text-info">
                                        <i class="fas fa-sun fa-2x"></i>
                                    </div>
                                    <h3 class="fw-bold mb-0"><?= isset($hadir_ppp_bulan_ini) ? $hadir_ppp_bulan_ini : 0 ?></h3>
                                    <small class="text-muted">Kehadiran PPP</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="card border-0 shadow-sm rounded-4 h-100">
                                <div class="card-body p-3 text-center">
                                    <div class="mb-2 text-danger">
                                        <i class="fas fa-exclamation-triangle fa-2x"></i>
                                    </div>
                                    <h3 class="fw-bold mb-0"><?= $total_poin ?></h3>
                                    <small class="text-muted">Total Poin Pelanggaran</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="card border-0 shadow-sm rounded-4 h-100">
                                <div class="card-body p-3 text-center">
                                    <div class="mb-2 text-warning">
                                        <i class="fas fa-star fa-2x"></i>
                                    </div>
                                    <h3 class="fw-bold mb-0"><?= count($recent_reward) ?></h3>
                                    <small class="text-muted">Total Penghargaan</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Activity -->
                    <div class="card border-0 shadow-sm rounded-4">
                        <div
                            class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                            <h6 class="fw-bold mb-0"><i class="fas fa-history me-2 text-primary"></i>Aktivitas Terbaru
                            </h6>
                        </div>
                        <div class="card-body p-0">
                            <ul class="nav nav-tabs nav-justified border-bottom-0" id="activityTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="absen-tab" data-bs-toggle="tab"
                                        data-bs-target="#absen" type="button" role="tab">Absensi</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="absen-ppp-tab" data-bs-toggle="tab"
                                        data-bs-target="#absen-ppp" type="button" role="tab">Absen PPP</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="pelanggaran-tab" data-bs-toggle="tab"
                                        data-bs-target="#pelanggaran" type="button" role="tab">Pelanggaran</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="reward-tab" data-bs-toggle="tab"
                                        data-bs-target="#reward" type="button" role="tab">Reward</button>
                                </li>
                            </ul>
                            <div class="tab-content p-3" id="activityTabContent">
                                <!-- Absensi Tab -->
                                <div class="tab-pane fade show active" id="absen" role="tabpanel">
                                    <?php if (empty($recent_absen)): ?>
                                        <p class="text-center text-muted py-3">Belum ada data absensi.</p>
                                    <?php else: ?>
                                        <div class="table-responsive">
                                            <table class="table table-hover align-middle">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Tanggal</th>
                                                        <th>Jam</th>
                                                        <th>Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach (array_slice($recent_absen, 0, 5) as $ab): ?>
                                                        <tr>
                                                            <td><?= date('d M Y', strtotime($ab->tanggal_absen)) ?></td>
                                                            <td><?= $ab->waktu_absen ?></td>
                                                            <td>
                                                                <?php if ($ab->keterangan_absen == 'Hadir'): ?>
                                                                    <span class="badge bg-success rounded-pill">Hadir</span>
                                                                <?php elseif ($ab->keterangan_absen == 'Terlambat'): ?>
                                                                    <span class="badge bg-warning rounded-pill">Terlambat</span>
                                                                <?php else: ?>
                                                                    <span
                                                                        class="badge bg-secondary rounded-pill"><?= $ab->keterangan_absen ?></span>
                                                                <?php endif; ?>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <!-- Absensi PPP Tab -->
                                <div class="tab-pane fade" id="absen-ppp" role="tabpanel">
                                    <?php if (empty($recent_ppp)): ?>
                                        <p class="text-center text-muted py-3">Belum ada data absensi PPP.</p>
                                    <?php else: ?>
                                        <div class="table-responsive">
                                            <table class="table table-hover align-middle">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Tanggal</th>
                                                        <th>Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach (array_slice($recent_ppp, 0, 5) as $ab_ppp): ?>
                                                        <tr>
                                                            <td><?= date('d M Y', strtotime($ab_ppp->tanggal)) ?></td>
                                                            <td>
                                                                <?php if ($ab_ppp->status == 'Hadir'): ?>
                                                                    <span class="badge bg-success rounded-pill">Hadir</span>
                                                                <?php elseif ($ab_ppp->status == 'Terlambat'): ?>
                                                                    <span class="badge bg-warning rounded-pill">Terlambat</span>
                                                                <?php else: ?>
                                                                    <span
                                                                        class="badge bg-secondary rounded-pill"><?= $ab_ppp->status ?></span>
                                                                <?php endif; ?>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <!-- Pelanggaran Tab -->
                                <div class="tab-pane fade" id="pelanggaran" role="tabpanel">
                                    <?php if (empty($recent_pelanggaran)): ?>
                                        <p class="text-center text-muted py-3"><i
                                                class="fas fa-check-circle text-success me-1"></i> Tidak ada catatan
                                            pelanggaran terbaru.</p>
                                    <?php else: ?>
                                        <div class="list-group list-group-flush">
                                            <?php foreach (array_slice($recent_pelanggaran, 0, 5) as $pel): ?>
                                                <div class="list-group-item px-0">
                                                    <div class="d-flex w-100 justify-content-between">
                                                        <h6 class="mb-1 text-danger"><?= $pel->pelanggaran_nama ?></h6>
                                                        <small
                                                            class="text-muted"><?= date('d M Y', strtotime($pel->pelanggaran_tgl)) ?></small>
                                                    </div>
                                                    <p class="mb-1 small"><?= $pel->keterangan ?></p>
                                                    <small class="text-danger fw-bold">+<?= $pel->pelanggaran_point ?> Poin</small>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <!-- Reward Tab -->
                                <div class="tab-pane fade" id="reward" role="tabpanel">
                                    <?php if (empty($recent_reward)): ?>
                                        <p class="text-center text-muted py-3">Belum ada data penghargaan.</p>
                                    <?php else: ?>
                                        <div class="list-group list-group-flush">
                                            <?php foreach (array_slice($recent_reward, 0, 5) as $rew): ?>
                                                <div class="list-group-item px-0">
                                                    <div class="d-flex w-100 justify-content-between">
                                                        <h6 class="mb-1 text-primary"><?= $rew->reward_nama ?></h6>
                                                        <small
                                                            class="text-muted"><?= date('d M Y', strtotime($rew->reward_tgl)) ?></small>
                                                    </div>
                                                    <p class="mb-1 small"><?= $rew->keterangan ?></p>
                                                    <small class="text-success fw-bold"><?= $rew->reward_point ?> Poin</small>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>