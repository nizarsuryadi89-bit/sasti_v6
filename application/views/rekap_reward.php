<style>
    .pengguna-body {
        background: #f8fafc;
        min-height: 100vh;
        padding: 1.5rem;
        font-family: 'Inter', sans-serif;
    }
    .header-section {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        color: white;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.2);
    }
    .header-section h1 {
        margin: 0;
        font-size: 1.5rem;
        font-weight: 600;
    }
    .header-section p {
        margin: 0.5rem 0 0 0;
        font-size: 0.875rem;
        opacity: 0.9;
    }
    .filter-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        border: 1px solid #e2e8f0;
        margin-bottom: 1.5rem;
        padding: 1.5rem;
    }
    .filter-card .form-label {
        font-weight: 600;
        color: #495057;
        margin-bottom: 0.5rem;
    }
    .filter-card .form-select {
        border-radius: 8px;
        border: 1px solid #e2e8f0;
    }
    .filter-card .form-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25);
    }
    .filter-card .btn-primary {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        border: none;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    .filter-card .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    }
    .table-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        border: 1px solid #e2e8f0;
        margin-bottom: 1.5rem;
        overflow: hidden;
    }
    .table-card .card-body {
        padding: 0;
    }
    .table thead th {
        background: #f8fafc;
        color: #1e40af;
        font-weight: 600;
        border-bottom: 2px solid #e2e8f0;
        padding: 1rem;
        font-size: 0.9rem;
    }
    .table tbody td {
        padding: 0.875rem 1rem;
        vertical-align: middle;
        font-size: 0.9rem;
        border-color: #e2e8f0;
    }
    .table tbody tr:hover {
        background-color: #f8fafc;
    }
    .mobile-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        border: 1px solid #e2e8f0;
        margin-bottom: 1rem;
        overflow: hidden;
        transition: all 0.3s ease;
    }
    .mobile-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    .mobile-card .card-header {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
        border: none;
        padding: 1rem;
    }
    .mobile-card .card-body {
        padding: 1.25rem;
    }
    .empty-state {
        text-align: center;
        padding: 3rem 1rem;
        color: #64748b;
    }
    .empty-state i {
        font-size: 3rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }
    .btn-info {
        background: linear-gradient(135deg, #17a2b8 0%, #20c997 100%);
        border: none;
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    .btn-info:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(23, 162, 184, 0.3);
    }
    .btn-warning {
        background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
        border: none;
        border-radius: 8px;
        font-weight: 500;
        color: white;
        transition: all 0.3s ease;
    }
    .btn-warning:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(251, 191, 36, 0.3);
        color: white;
    }
    .badge {
        font-weight: 500;
        padding: 0.5rem 0.75rem;
        border-radius: 8px;
    }
    @media (max-width: 768px) {
        .pengguna-body {
            padding: 1rem;
        }
        .header-section {
            padding: 1.25rem;
        }
        .header-section h1 {
            font-size: 1.25rem;
        }
        .filter-card {
            padding: 1.25rem;
        }
    }
</style>

<div class="pengguna-body">
    <!-- Header Section -->
    <?php
    ob_start();
    ?>
    <div class="d-flex gap-2 flex-wrap justify-content-md-end">
        <?php if($this->session->userdata('level') == 'administrator' || $this->session->userdata('level') == 'guru'): ?>
        <a href="<?= base_url('reward/approval') ?>" class="btn btn-warning fw-bold text-dark shadow-sm" style="border-radius: 12px; padding: 0.6rem 1.25rem;">
            <i class="bi bi-check-circle-fill me-1"></i> Approval Reward
        </a>
        <?php endif; ?>
        <a href="javascript:history.back()" class="btn btn-light fw-bold text-dark border shadow-sm" style="border-radius: 12px; padding: 0.6rem 1.25rem;">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
    <?php
    $header_actions = ob_get_clean();

    $this->load->view('components/header', [
        'title' => 'Rekap Reward Siswa 🏆',
        'subtitle' => 'Daftar lengkap reward siswa berdasarkan total poin',
        'actions' => $header_actions
    ]);
    ?>

    <!-- Filter Form -->
    <div class="filter-card">
        <form action="<?= base_url('reward/rekap_reward') ?>" method="get" class="row g-3 align-items-end">
            <div class="col-md-5">
                <label for="tanggal" class="form-label">
                    <i class="bi bi-calendar3 me-1"></i>Tahun
                </label>
                <select name="tanggal" id="tanggal" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Tahun</option>
                    <?php
                    $start_year = 2023;
                    $current_year = date('Y');
                    for ($i = $current_year; $i >= $start_year; $i--): ?>
                        <option value="<?= $i ?>" <?= (isset($tanggal) && $tanggal == $i) ? 'selected' : '' ?>><?= $i ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-funnel-fill me-1"></i>Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Desktop Table View -->
    <div class="table-card d-none d-md-block">
        <div class="card-header bg-white border-0 py-3">
            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-table me-2 text-primary"></i>
                Daftar Rekap Reward Siswa
                <?php if (isset($tanggal) && !empty($tanggal)): ?>
                    <span class="badge bg-primary ms-2">Tahun <?= htmlspecialchars($tanggal) ?></span>
                <?php endif; ?>
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 50px;">No</th>
                            <th>NIM</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th class="text-center">Total Poin</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($rekap)): ?>
                            <?php $no = 1; foreach ($rekap as $row): ?>
                                <tr>
                                    <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                                    <td>
                                        <code class="text-muted"><?= htmlspecialchars($row->nim) ?></code>
                                    </td>
                                    <td>
                                        <strong><?= htmlspecialchars($row->nama) ?></strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary"><?= htmlspecialchars(isset($row->rombel_nama) ? $row->rombel_nama : '-') ?></span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-success px-3 py-2 fs-6">
                                            <?= number_format(isset($row->total_point) ? $row->total_point : 0) ?> Poin
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="<?= base_url('reward/detail_reward_siswa/' . $row->nim . '?tanggal=' . (isset($tanggal) ? $tanggal : '')) ?>" 
                                               class="btn btn-info" 
                                               title="Lihat Detail">
                                                <i class="bi bi-eye-fill"></i>
                                            </a>
                                            <?php if (isset($row->total_point) && $row->total_point > 100): ?>
                                                <a href="<?= base_url('reward/cetak_sertifikat/' . $row->nim . '?tanggal=' . (isset($tanggal) ? $tanggal : '')) ?>" 
                                                   class="btn btn-warning" 
                                                   target="_blank"
                                                   title="Cetak Sertifikat">
                                                    <i class="bi bi-award-fill"></i>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="empty-state">
                                    <i class="bi bi-inbox"></i>
                                    <h5 class="mt-3 mb-2">Tidak ada data reward</h5>
                                    <p class="text-muted mb-0">
                                        Data reward akan muncul di sini setelah ada siswa yang mendapatkan reward
                                        <?php if (isset($tanggal) && !empty($tanggal)): ?>
                                            pada tahun <?= htmlspecialchars($tanggal) ?>
                                        <?php endif; ?>
                                    </p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Mobile Card View -->
    <div class="d-block d-md-none">
        <?php if (!empty($rekap)): ?>
            <?php $no = 1; foreach ($rekap as $row): ?>
                <div class="mobile-card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span class="fw-bold">#<?= $no++ ?></span>
                        <span class="badge bg-light text-dark"><?= htmlspecialchars(isset($row->rombel_nama) ? $row->rombel_nama : '-') ?></span>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title fw-bold mb-2">
                            <i class="bi bi-person-circle me-2 text-primary"></i>
                            <?= htmlspecialchars($row->nama) ?>
                        </h5>
                        <p class="card-text mb-3">
                            <code class="text-muted"><?= htmlspecialchars($row->nim) ?></code>
                        </p>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-success fs-6 px-3 py-2">
                                <i class="bi bi-star-fill me-1"></i>
                                <?= number_format(isset($row->total_point) ? $row->total_point : 0) ?> Poin
                            </span>
                            <?php if (isset($row->total_point) && $row->total_point > 100): ?>
                                <a href="<?= base_url('reward/cetak_sertifikat/' . $row->nim . '?tanggal=' . (isset($tanggal) ? $tanggal : '')) ?>" 
                                   class="btn btn-warning btn-sm" 
                                   target="_blank">
                                    <i class="bi bi-award-fill me-1"></i>Sertifikat
                                </a>
                            <?php endif; ?>
                        </div>
                        <div class="d-grid">
                            <a href="<?= base_url('reward/detail_reward_siswa/' . $row->nim . '?tanggal=' . (isset($tanggal) ? $tanggal : '')) ?>" 
                               class="btn btn-info btn-sm">
                                <i class="bi bi-eye-fill me-1"></i>Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="alert alert-info text-center" style="border-radius: 12px;">
                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                <h5 class="mb-2">Tidak ada data reward</h5>
                <p class="mb-0">
                    Data reward akan muncul di sini setelah ada siswa yang mendapatkan reward
                    <?php if (isset($tanggal) && !empty($tanggal)): ?>
                        pada tahun <?= htmlspecialchars($tanggal) ?>
                    <?php endif; ?>
                </p>
            </div>
        <?php endif; ?>
    </div>
</div>
