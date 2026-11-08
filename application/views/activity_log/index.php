<style>
    .pengguna-body {
        background: #f8fafc;
        min-height: 100vh;
        padding: 1.5rem;
        font-family: 'Inter', sans-serif;
    }
</style>

<div class="pengguna-body">
    <!-- Header Section -->
    <?php
    ob_start();
    ?>
    <?php if ($this->session->userdata('level') === 'admin' || $this->session->userdata('level') === 'operator'): ?>
        <button type="button" class="btn btn-danger rounded-pill px-4 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#clearLogModal">
            <i class="bi bi-trash me-1"></i> Bersihkan Log
        </button>
    <?php endif; ?>
    <?php
    $header_actions = ob_get_clean();

    $this->load->view('components/header', [
        'title' => '<span class="badge bg-primary px-3 py-2 rounded-pill mb-2 d-inline-block"><i class="bi bi-clock-history me-1"></i> Audit Trail</span><br>Riwayat Aktivitas Pengguna',
        'subtitle' => 'Catatan log aktivitas Admin, Guru, Siswa, dan Orang Tua dalam sistem SASTI v5.',
        'actions' => $header_actions
    ]);
    ?>

    <!-- Alert Notifications -->
    <?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i><?= $this->session->flashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm mb-4" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i><?= $this->session->flashdata('error') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <!-- Filter Card -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <form method="GET" action="<?= site_url('activity_log') ?>" id="filterForm">
                <div class="row g-3">
                    <div class="col-md-3 col-sm-6">
                        <label class="form-label small fw-bold text-muted"><i class="bi bi-search me-1"></i>Pencarian</label>
                        <input type="text" name="search" class="form-control rounded-3" placeholder="Cari nama, user, atau aktivitas..." value="<?= htmlspecialchars($search ?? '') ?>">
                    </div>
                    <div class="col-md-2 col-sm-6">
                        <label class="form-label small fw-bold text-muted"><i class="bi bi-person-badge me-1"></i>Role / Level</label>
                        <select name="role" class="form-select rounded-3">
                            <option value="">-- Semua Role --</option>
                            <?php foreach ($roles_list as $r): ?>
                                <option value="<?= htmlspecialchars($r['role']) ?>" <?= ($role_filter === $r['role']) ? 'selected' : '' ?>>
                                    <?= ucfirst(htmlspecialchars($r['role'])) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2 col-sm-6">
                        <label class="form-label small fw-bold text-muted"><i class="bi bi-lightning me-1"></i>Aksi</label>
                        <select name="action" class="form-select rounded-3">
                            <option value="">-- Semua Aksi --</option>
                            <?php foreach ($actions_list as $a): ?>
                                <option value="<?= htmlspecialchars($a['action']) ?>" <?= ($action_filter === $a['action']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($a['action']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2 col-sm-6">
                        <label class="form-label small fw-bold text-muted"><i class="bi bi-calendar-event me-1"></i>Dari Tanggal</label>
                        <input type="date" name="date_start" class="form-control rounded-3" value="<?= htmlspecialchars($date_start ?? '') ?>">
                    </div>
                    <div class="col-md-2 col-sm-6">
                        <label class="form-label small fw-bold text-muted"><i class="bi bi-calendar-event me-1"></i>Sampai Tanggal</label>
                        <input type="date" name="date_end" class="form-control rounded-3" value="<?= htmlspecialchars($date_end ?? '') ?>">
                    </div>
                    <div class="col-md-1 col-sm-12 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary w-100 rounded-3" title="Terapkan Filter">
                            <i class="bi bi-filter me-1"></i>Filter
                        </button>
                    </div>
                </div>
                <?php if (!empty($search) || !empty($role_filter) || !empty($action_filter) || !empty($date_start) || !empty($date_end)): ?>
                <div class="mt-3">
                    <a href="<?= site_url('activity_log') ?>" class="btn btn-sm btn-outline-secondary rounded-pill">
                        <i class="bi bi-arrow-clockwise me-1"></i>Reset Filter
                    </a>
                </div>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <!-- Activity Log Table -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-muted small text-uppercase">
                        <tr>
                            <th class="ps-4 py-3" style="width: 50px;">#</th>
                            <th class="py-3">Waktu</th>
                            <th class="py-3">Pengguna</th>
                            <th class="py-3">Role</th>
                            <th class="py-3">Aksi</th>
                            <th class="py-3">Keterangan / Rincian</th>
                            <th class="pe-4 py-3 text-end">IP & Perangkat</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($logs)): ?>
                            <?php $no = $page + 1; foreach ($logs as $log): ?>
                            <tr>
                                <td class="ps-4 fw-bold text-muted"><?= $no++ ?></td>
                                <td>
                                    <div class="fw-semibold text-dark">
                                        <?= date('d M Y', strtotime($log['created_at'])) ?>
                                    </div>
                                    <small class="text-muted"><i class="bi bi-clock me-1"></i><?= date('H:i:s', strtotime($log['created_at'])) ?></small>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($log['nama_user'] ?? $log['username']) ?></div>
                                    <small class="text-muted">@<?= htmlspecialchars($log['username']) ?></small>
                                </td>
                                <td>
                                    <?php
                                    $role_badge = 'bg-secondary';
                                    $r = strtolower($log['role']);
                                    if (strpos($r, 'admin') !== false) $role_badge = 'bg-danger';
                                    elseif (strpos($r, 'guru') !== false) $role_badge = 'bg-info text-dark';
                                    elseif (strpos($r, 'siswa') !== false) $role_badge = 'bg-success';
                                    elseif (strpos($r, 'orangtua') !== false) $role_badge = 'bg-warning text-dark';
                                    ?>
                                    <span class="badge <?= $role_badge ?> px-3 py-1 rounded-pill fw-semibold">
                                        <?= ucfirst(htmlspecialchars($log['role'])) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php
                                    $action_badge = 'bg-light text-dark border';
                                    $act = strtoupper($log['action']);
                                    if ($act === 'LOGIN') $action_badge = 'bg-primary';
                                    elseif ($act === 'LOGOUT') $action_badge = 'bg-secondary';
                                    elseif ($act === 'LOGIN_FAILED') $action_badge = 'bg-danger';
                                    elseif ($act === 'CETAK_KARTU') $action_badge = 'bg-info text-dark';
                                    elseif (strpos($act, 'CREATE') !== false || strpos($act, 'TAMBAH') !== false) $action_badge = 'bg-success';
                                    elseif (strpos($act, 'DELETE') !== false || strpos($act, 'CLEAR') !== false) $action_badge = 'bg-danger';
                                    ?>
                                    <span class="badge <?= $action_badge ?> px-3 py-1 rounded-3 fw-bold">
                                        <?= htmlspecialchars($log['action']) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="text-secondary"><?= htmlspecialchars($log['description']) ?></span>
                                </td>
                                <td class="pe-4 text-end">
                                    <div class="badge bg-light text-muted border font-monospace"><?= htmlspecialchars($log['ip_address']) ?></div>
                                    <small class="d-block text-muted text-truncate" style="max-width: 180px;" title="<?= htmlspecialchars($log['user_agent']) ?>">
                                        <?= htmlspecialchars($log['user_agent']) ?>
                                    </small>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-journal-x" style="font-size: 3rem; opacity: 0.3;"></i>
                                    <h6 class="mt-3 mb-1">Belum Ada Riwayat Aktivitas</h6>
                                    <p class="small text-muted mb-0">Tidak ada log yang sesuai dengan kriteria filter Anda.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination Bar -->
            <?php if (!empty($pagination)): ?>
            <div class="p-4 border-top">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div class="small text-muted">
                        Menampilkan <strong><?= count($logs) ?></strong> dari <strong><?= number_format($total_rows) ?></strong> log aktivitas.
                    </div>
                    <div>
                        <?= $pagination ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal Clear Log -->
<?php if ($this->session->userdata('level') === 'admin' || $this->session->userdata('level') === 'operator'): ?>
<div class="modal fade" id="clearLogModal" tabindex="-1" aria-labelledby="clearLogModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="clearLogModalLabel"><i class="bi bi-trash text-danger me-2"></i>Bersihkan Log Aktivitas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?= site_url('activity_log/clear') ?>">
                <div class="modal-body py-4">
                    <p class="text-muted">Pilih opsi pembersihan log aktivitas di bawah ini:</p>
                    
                    <div class="form-check p-3 rounded-3 border mb-3">
                        <input class="form-check-input ms-0 me-2" type="radio" name="clear_type" id="clearOld" value="old" checked>
                        <label class="form-check-label fw-bold" for="clearOld">
                            Hapus Log Lama (> 90 Hari)
                            <small class="d-block text-muted fw-normal">Menghapus log yang berumur lebih dari 3 bulan untuk menghemat ruang penyimpanan database.</small>
                        </label>
                    </div>

                    <div class="form-check p-3 rounded-3 border border-danger bg-danger-subtle">
                        <input class="form-check-input ms-0 me-2" type="radio" name="clear_type" id="clearAll" value="all">
                        <label class="form-check-label fw-bold text-danger" for="clearAll">
                            Hapus Seluruh Log (Kosongkan Tabel)
                            <small class="d-block text-danger fw-normal">Menghapus SELURUH riwayat aktivitas tanpa sisa. Tindakan ini tidak dapat dibatalkan.</small>
                        </label>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4">Proses Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>
