<style>
    .monitoring-container {
        padding: 1.5rem 1rem;
        max-width: 1400px;
        margin: 0 auto;
    }
    .header-section {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        color: white;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.2);
    }
    .header-section h2 {
        margin: 0;
        font-size: 1.5rem;
        font-weight: 600;
    }
    .header-section p {
        margin: 0.5rem 0 0 0;
        opacity: 0.9;
        font-size: 0.875rem;
    }
    .realtime-badge {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 8px;
        padding: 0.5rem 1rem;
        font-size: 0.95rem;
    }
    .filter-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        border: 1px solid #e2e8f0;
        margin-bottom: 1.5rem;
    }
    .filter-card .card-header {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        border-radius: 12px 12px 0 0;
        padding: 1rem 1.5rem;
    }
    .filter-card .card-body {
        padding: 1.5rem;
    }
    .stat-card {
        border: none;
        border-radius: 12px;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        overflow: hidden;
    }
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    .info-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        border: 1px solid #e2e8f0;
        margin-bottom: 1.5rem;
    }
    .info-card .card-header {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
        border: none;
        border-radius: 12px 12px 0 0;
        padding: 1rem 1.5rem;
    }
    .table-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        border: 1px solid #e2e8f0;
        margin-bottom: 1.5rem;
        overflow: hidden;
    }
    .table-card .card-header {
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #e2e8f0;
    }
    .table-card.success .card-header {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        border: none;
    }
    .table-card.warning .card-header {
        background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
        color: white;
        border: none;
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
    }
    .table tbody tr:hover {
        background-color: #f8fafc;
    }
    .btn-refresh {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        border: none;
        color: white;
        border-radius: 8px;
        transition: all 0.3s ease;
    }
    .btn-refresh:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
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
    @media (max-width: 768px) {
        .monitoring-container {
            padding: 1rem 0.75rem;
        }
        .header-section {
            padding: 1.25rem;
        }
        .header-section h2 {
            font-size: 1.25rem;
        }
        .table thead th,
        .table tbody td {
            font-size: 0.85rem;
            padding: 0.75rem 0.5rem;
        }
    }
</style>

<div class="monitoring-container">
    <!-- Header -->
    <?php ob_start(); ?>
<div>
                <span class="realtime-badge">
                    <i class="bi bi-clock me-1"></i>
                    <span id="realtimeClock"><?= date('H:i:s') ?></span>
                </span>
            </div>
<?php $actions = ob_get_clean(); ?>
<?php $this->load->view('components/header', [
    'title' => '<i class="bi bi-clipboard-data me-2"></i> Monitoring Absensi Ekskul',
    'subtitle' => '<i class="bi bi-info-circle me-1"></i> Pantau kehadiran siswa di ekskul secara realtime',
    'actions' => $actions
]); ?>

    <!-- Filter -->
    <div class="filter-card">
        <div class="card-header">
            <h6 class="mb-0 fw-semibold">
                <i class="bi bi-funnel me-2 text-primary"></i>
                Filter Monitoring
            </h6>
        </div>
        <div class="card-body">
            <form action="<?= base_url('ekskul/monitoring_absen') ?>" method="get" class="row g-3">
                <div class="col-md-5">
                    <label for="ekskul_id" class="form-label fw-semibold">
                        <i class="bi bi-bookmark me-1 text-primary"></i>Pilih Ekskul
                    </label>
                    <select name="ekskul_id" id="ekskul_id" class="form-select" onchange="this.form.submit()" style="border-radius: 8px; <?= count($all_ekskul) <= 1 ? 'pointer-events: none; background-color: #f8fafc;' : '' ?>" <?= count($all_ekskul) <= 1 ? 'tabindex="-1"' : '' ?>>
                        <?php if (count($all_ekskul) > 1): ?>
                            <option value="">-- Pilih Ekskul --</option>
                        <?php endif; ?>
                        <?php foreach ($all_ekskul as $e): ?>
                            <option value="<?= $e->ekskul_id ?>" <?= ($ekskul_id == $e->ekskul_id) ? 'selected' : '' ?>>
                                <?= html_escape($e->ekskul_nama) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="tanggal" class="form-label fw-semibold">
                        <i class="bi bi-calendar me-1 text-primary"></i>Tanggal
                    </label>
                    <input type="date" name="tanggal" id="tanggal" class="form-control" value="<?= $tanggal ?>" onchange="this.form.submit()" style="border-radius: 8px;">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="button" class="btn btn-refresh w-100" onclick="refreshData()">
                        <i class="bi bi-arrow-clockwise me-1"></i> Refresh
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php if ($ekskul_id && isset($ekskul)): ?>
        <!-- Statistik -->
        <div class="row g-3 mb-4">
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card stat-card" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white;">
                    <div class="card-body text-center">
                        <div class="mb-2">
                            <i class="bi bi-people-fill fs-1"></i>
                        </div>
                        <h4 class="mb-1 fw-bold"><?= number_format($statistik['total_anggota']) ?></h4>
                        <small style="opacity: 0.9;">Total Anggota</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card stat-card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
                    <div class="card-body text-center">
                        <div class="mb-2">
                            <i class="bi bi-check-circle-fill fs-1"></i>
                        </div>
                        <h4 class="mb-1 fw-bold"><?= number_format($statistik['sudah_absen']) ?></h4>
                        <small style="opacity: 0.9;">Sudah Absen</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card stat-card" style="background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%); color: white;">
                    <div class="card-body text-center">
                        <div class="mb-2">
                            <i class="bi bi-clock fs-1"></i>
                        </div>
                        <h4 class="mb-1 fw-bold"><?= number_format($statistik['belum_absen']) ?></h4>
                        <small style="opacity: 0.9;">Belum Absen</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card stat-card" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); color: white;">
                    <div class="card-body text-center">
                        <div class="mb-2">
                            <i class="bi bi-percent fs-1"></i>
                        </div>
                        <h4 class="mb-1 fw-bold"><?= number_format($statistik['persentase'], 1) ?>%</h4>
                        <small style="opacity: 0.9;">Tingkat Kehadiran</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Info Ekskul -->
        <div class="info-card">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-info-circle me-2"></i>
                    <?= html_escape($ekskul->ekskul_nama) ?>
                </h5>
                <?php if ($tanggal == date('Y-m-d')): ?>
                    <?php if (isset($sesi_aktif) && $sesi_aktif): ?>
                        <a href="<?= base_url('ekskul/tampil_qr/' . $sesi_aktif->token) ?>" class="btn btn-warning btn-sm fw-bold">
                            <i class="bi bi-qr-code-scan me-1"></i> Lanjut Sesi QR Aktif
                        </a>
                    <?php else: ?>
                        <form action="<?= base_url('ekskul/buka_sesi') ?>" method="post" class="d-inline m-0 p-0">
                            <input type="hidden" name="ekskul_id" value="<?= $ekskul_id ?>">
                            <div class="input-group input-group-sm">
                                <select name="durasi" class="form-select" style="max-width: 100px;">
                                    <option value="15">15 Menit</option>
                                    <option value="30" selected>30 Menit</option>
                                    <option value="60">60 Menit</option>
                                </select>
                                <button type="submit" class="btn" style="background: var(--qr-primary, #4f46e5); color: white; font-weight: bold;">
                                    <i class="bi bi-qr-code me-1"></i> Buka Sesi QR
                                </button>
                            </div>
                        </form>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p class="mb-2">
                            <i class="bi bi-calendar3 me-2 text-primary"></i>
                            <strong>Tanggal:</strong> <?= date('d M Y', strtotime($tanggal)) ?>
                        </p>
                        <?php if (!empty($ekskul->guru_namalengkap)): ?>
                            <p class="mb-2">
                                <i class="bi bi-person-badge me-2 text-primary"></i>
                                <strong>Pembina:</strong> <?= html_escape($ekskul->guru_namalengkap) ?>
                            </p>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-2">
                            <i class="bi bi-arrow-repeat me-2 text-success"></i>
                            <strong>Status Auto-Refresh:</strong> 
                            <span class="badge bg-success" id="refreshStatus">Aktif</span>
                        </p>
                        <p class="mb-0">
                            <i class="bi bi-clock-history me-2 text-primary"></i>
                            <strong>Update Terakhir:</strong> 
                            <span id="lastUpdate"><?= date('H:i:s') ?></span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Daftar Siswa yang Sudah Absen -->
        <div class="table-card success">
            <div class="card-header">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    Siswa yang Sudah Absen (<?= count($absen) ?>)
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="tableSudahAbsen">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 50px;">No</th>
                                <th>Nama Siswa</th>
                                <th>NIM</th>
                                <th>Kelas</th>
                                <th class="text-center">Waktu Absen</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody id="tbodySudahAbsen">
                            <?php if (!empty($absen)): ?>
                                <?php $no = 1; foreach ($absen as $a): ?>
                                    <tr>
                                        <td class="text-center"><?= $no++ ?></td>
                                        <td><?= html_escape($a->nama) ?></td>
                                        <td><?= html_escape($a->nim) ?></td>
                                        <td><?= html_escape($a->rombel_nama) ?></td>
                                        <td class="text-center">
                                            <span class="badge" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);"><?= date('H:i:s', strtotime($a->waktu_absen)) ?></span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-success">Hadir</span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="empty-state">
                                        <i class="bi bi-inbox"></i>
                                        <p class="mb-0">Belum ada siswa yang absen</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Daftar Siswa yang Belum Absen -->
        <?php if (!empty($belum_absen)): ?>
        <div class="table-card warning">
            <div class="card-header">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-clock me-2"></i>
                    Siswa yang Belum Absen (<?= count($belum_absen) ?>)
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 50px;">No</th>
                                <th>Nama Siswa</th>
                                <th>NIM</th>
                                <th>Kelas</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody id="tbodyBelumAbsen">
                            <?php $no = 1; foreach ($belum_absen as $b): ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td><?= html_escape($b->nama) ?></td>
                                    <td><?= html_escape($b->nis) ?></td>
                                    <td><?= html_escape($b->rombel_nama) ?></td>
                                    <td class="text-center">
                                        <span class="badge bg-warning text-dark">Belum Absen</span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="card border-0 shadow-sm" style="border-radius: 12px;">
            <div class="card-body">
                <div class="empty-state">
                    <i class="bi bi-info-circle text-primary"></i>
                    <h5 class="mt-3 mb-2">Pilih Ekskul</h5>
                    <p class="text-muted mb-0">Silakan pilih ekskul untuk melihat monitoring absensi</p>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
(function() {
    'use strict';
    
    let refreshInterval;
    const ekskulId = <?= $ekskul_id ? $ekskul_id : 'null' ?>;
    const tanggal = '<?= $tanggal ?>';

    // Update waktu realtime
    function updateClock() {
        const clockEl = document.getElementById('realtimeClock');
        if (!clockEl) return;
        
        const now = new Date();
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        clockEl.textContent = `${hours}:${minutes}:${seconds}`;
    }
    
    // Start clock update
    setInterval(updateClock, 1000);
    updateClock();

    // Refresh data absensi
    function refreshData() {
        if (!ekskulId) {
            console.warn('Ekskul ID tidak tersedia');
            return;
        }

        const refreshBtn = document.querySelector('.btn-refresh');
        if (refreshBtn) {
            refreshBtn.disabled = true;
            refreshBtn.innerHTML = '<i class="bi bi-arrow-clockwise me-1"></i> Memuat...';
        }

        fetch(`<?= base_url('ekskul/get_absen_realtime') ?>?ekskul_id=${ekskulId}&tanggal=${tanggal}`)
            .then(function(response) {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(function(data) {
                if (data.success) {
                    // Update tabel sudah absen
                    const tbodySudahAbsen = document.getElementById('tbodySudahAbsen');
                    if (tbodySudahAbsen) {
                        tbodySudahAbsen.innerHTML = '';
                        if (data.absen && data.absen.length > 0) {
                            data.absen.forEach(function(a, index) {
                                const row = document.createElement('tr');
                                const waktuAbsen = a.waktu_absen ? a.waktu_absen.split(' ')[1] || a.waktu_absen : '-';
                                row.innerHTML = `
                                    <td class="text-center">${index + 1}</td>
                                    <td>${escapeHtml(a.nama || '')}</td>
                                    <td>${escapeHtml(a.nim || '')}</td>
                                    <td>${escapeHtml(a.rombel_nama || '')}</td>
                                    <td class="text-center">
                                        <span class="badge" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);">${waktuAbsen}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-success">Hadir</span>
                                    </td>
                                `;
                                tbodySudahAbsen.appendChild(row);
                            });
                        } else {
                            tbodySudahAbsen.innerHTML = '<tr><td colspan="6" class="empty-state"><i class="bi bi-inbox"></i><p class="mb-0">Belum ada siswa yang absen</p></td></tr>';
                        }
                    }

                    // Update tabel belum absen
                    const tbodyBelumAbsen = document.getElementById('tbodyBelumAbsen');
                    if (tbodyBelumAbsen && data.belum_absen) {
                        tbodyBelumAbsen.innerHTML = '';
                        if (data.belum_absen.length > 0) {
                            data.belum_absen.forEach(function(b, index) {
                                const row = document.createElement('tr');
                                row.innerHTML = `
                                    <td class="text-center">${index + 1}</td>
                                    <td>${escapeHtml(b.nama || '')}</td>
                                    <td>${escapeHtml(b.nis || '')}</td>
                                    <td>${escapeHtml(b.rombel_nama || '')}</td>
                                    <td class="text-center">
                                        <span class="badge bg-warning text-dark">Belum Absen</span>
                                    </td>
                                `;
                                tbodyBelumAbsen.appendChild(row);
                            });
                        }
                    }

                    // Update timestamp
                    const lastUpdateEl = document.getElementById('lastUpdate');
                    if (lastUpdateEl) {
                        const now = new Date();
                        const hours = String(now.getHours()).padStart(2, '0');
                        const minutes = String(now.getMinutes()).padStart(2, '0');
                        const seconds = String(now.getSeconds()).padStart(2, '0');
                        lastUpdateEl.textContent = `${hours}:${minutes}:${seconds}`;
                    }
                }
            })
            .catch(function(error) {
                console.error('Error refreshing data:', error);
            })
            .finally(function() {
                if (refreshBtn) {
                    refreshBtn.disabled = false;
                    refreshBtn.innerHTML = '<i class="bi bi-arrow-clockwise me-1"></i> Refresh';
                }
            });
    }

    // Escape HTML untuk keamanan
    function escapeHtml(text) {
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return String(text).replace(/[&<>"']/g, function(m) { return map[m]; });
    }

    // Expose refreshData globally untuk onclick
    window.refreshData = refreshData;

    // Auto refresh setiap 5 detik
    if (ekskulId) {
        refreshInterval = setInterval(refreshData, 5000);
    }

    // Cleanup on page unload
    window.addEventListener('beforeunload', function() {
        if (refreshInterval) {
            clearInterval(refreshInterval);
        }
    });
})();
</script>

