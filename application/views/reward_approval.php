<style>
    .reward-approval-container {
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
    .stat-card {
        border: none;
        border-radius: 12px;
        transition: all 0.3s ease;
        background: white;
        height: 100%;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    .stat-icon-wrapper {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }
    .filter-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        border: 1px solid #e2e8f0;
        margin-bottom: 1.5rem;
        padding: 1.5rem;
    }
    .filter-card .btn-group {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
    }
    .filter-card .btn {
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.3s ease;
        padding: 0.5rem 1rem;
    }
    .filter-card .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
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
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 1rem 1.5rem;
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
        color: white;
    }
    .btn-success {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border: none;
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    .btn-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        color: white;
    }
    .btn-danger {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        border: none;
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    .btn-danger:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
        color: white;
    }
    .btn-group-sm .btn {
        margin: 0.25rem 0;
    }
    @media (max-width: 768px) {
        .reward-approval-container {
            padding: 1rem 0.75rem;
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
        .filter-card .btn-group {
            flex-direction: column;
        }
        .filter-card .btn {
            width: 100%;
        }
        .table thead th,
        .table tbody td {
            font-size: 0.85rem;
            padding: 0.75rem 0.5rem;
        }
    }
</style>

<div class="reward-approval-container">
    <!-- Header -->
    <?php $this->load->view('components/header', [
    'title' => '<i class="bi bi-clipboard-check me-2"></i> Approval Pengajuan Reward',
    'subtitle' => '<i class="bi bi-info-circle me-1"></i> Tinjau dan setujui pengajuan reward dari siswa',
    'actions' => ''
]); ?>

    <!-- Statistik -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4">
            <div class="stat-card" style="background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%); color: white;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon-wrapper me-3" style="background: rgba(255, 255, 255, 0.2);">
                            <i class="bi bi-clock"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1 small" style="opacity: 0.9;">Menunggu Approval</h6>
                            <h4 class="mb-0 fw-bold"><?= number_format($statistik['pending'] ?? 0) ?></h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="stat-card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon-wrapper me-3" style="background: rgba(255, 255, 255, 0.2);">
                            <i class="bi bi-check-circle-fill"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1 small" style="opacity: 0.9;">Disetujui</h6>
                            <h4 class="mb-0 fw-bold"><?= number_format($statistik['approved'] ?? 0) ?></h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="stat-card" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon-wrapper me-3" style="background: rgba(255, 255, 255, 0.2);">
                            <i class="bi bi-x-circle-fill"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1 small" style="opacity: 0.9;">Ditolak</h6>
                            <h4 class="mb-0 fw-bold"><?= number_format($statistik['rejected'] ?? 0) ?></h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter -->
    <div class="filter-card">
        <h6 class="mb-3 fw-semibold">
            <i class="bi bi-funnel me-2 text-primary"></i>Filter Status
        </h6>
        <?php 
            $nim_param = !empty($nim_filter) ? '&nim=' . urlencode($nim_filter) : ''; 
            $nim_param_first = !empty($nim_filter) ? '?nim=' . urlencode($nim_filter) : ''; 
        ?>
        <div class="btn-group" role="group">
            <a href="<?= base_url('reward/approval') . $nim_param_first ?>" 
               class="btn <?= (isset($status_filter) && $status_filter === null) ? 'btn-primary' : 'btn-outline-primary' ?>">
                <i class="bi bi-list-ul me-1"></i>Semua (<?= ($statistik['pending'] ?? 0) + ($statistik['approved'] ?? 0) + ($statistik['rejected'] ?? 0) ?>)
            </a>
            <a href="<?= base_url('reward/approval?status=pending') . $nim_param ?>" 
               class="btn <?= (isset($status_filter) && $status_filter == 'pending') ? 'btn-warning' : 'btn-outline-warning' ?>">
                <i class="bi bi-clock me-1"></i>Menunggu (<?= $statistik['pending'] ?? 0 ?>)
            </a>
            <a href="<?= base_url('reward/approval?status=approved') . $nim_param ?>" 
               class="btn <?= (isset($status_filter) && $status_filter == 'approved') ? 'btn-success' : 'btn-outline-success' ?>">
                <i class="bi bi-check-circle me-1"></i>Disetujui (<?= $statistik['approved'] ?? 0 ?>)
            </a>
            <a href="<?= base_url('reward/approval?status=rejected') . $nim_param ?>" 
               class="btn <?= (isset($status_filter) && $status_filter == 'rejected') ? 'btn-danger' : 'btn-outline-danger' ?>">
                <i class="bi bi-x-circle me-1"></i>Ditolak (<?= $statistik['rejected'] ?? 0 ?>)
            </a>
        </div>
    </div>

    <!-- Daftar Pengajuan -->
    <div class="table-card">
        <div class="card-header">
            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-list-ul me-2 text-primary"></i>
                Daftar Pengajuan Reward
            </h5>
        </div>
        <div class="card-body p-0">
            <?php if (!empty($pengajuan)): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="tablePengajuan">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 50px;">No</th>
                                <th>Siswa</th>
                                <th>Jenis Reward</th>
                                <th>Deskripsi Prestasi</th>
                                <th class="text-center">Tanggal Prestasi</th>
                                <th class="text-center">Tanggal Pengajuan</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($pengajuan as $p): ?>
                                <tr>
                                    <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                                    <td>
                                        <strong><?= htmlspecialchars($p->nama_siswa ?? '-') ?></strong>
                                        <br>
                                        <small class="text-muted">
                                            <code><?= htmlspecialchars($p->nim ?? '-') ?></code> | 
                                            <?= htmlspecialchars($p->rombel_nama ?? '-') ?>
                                        </small>
                                    </td>
                                    <td>
                                        <strong><?= htmlspecialchars($p->reward_nama ?? '-') ?></strong>
                                        <br>
                                        <span class="badge bg-success"><?= number_format($p->reward_point ?? 0) ?> poin</span>
                                    </td>
                                    <td>
                                        <div style="max-width: 300px;">
                                            <?= htmlspecialchars(substr($p->deskripsi_prestasi ?? '', 0, 100)) ?>
                                            <?= strlen($p->deskripsi_prestasi ?? '') > 100 ? '...' : '' ?>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <small><?= !empty($p->tanggal_prestasi) ? date('d M Y', strtotime($p->tanggal_prestasi)) : '-' ?></small>
                                    </td>
                                    <td class="text-center">
                                        <small><?= !empty($p->tanggal_pengajuan) ? date('d M Y H:i', strtotime($p->tanggal_pengajuan)) : '-' ?></small>
                                    </td>
                                    <td class="text-center">
                                        <?php if (isset($p->status) && $p->status == 'pending'): ?>
                                            <span class="badge bg-warning text-dark px-3 py-2">
                                                <i class="bi bi-clock me-1"></i>Menunggu
                                            </span>
                                        <?php elseif (isset($p->status) && $p->status == 'approved'): ?>
                                            <span class="badge bg-success px-3 py-2">
                                                <i class="bi bi-check-circle me-1"></i>Disetujui
                                            </span>
                                            <?php if (!empty($p->nama_guru)): ?>
                                                <br><small class="text-muted mt-1 d-block">Oleh: <?= htmlspecialchars($p->nama_guru) ?></small>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="badge bg-danger px-3 py-2">
                                                <i class="bi bi-x-circle me-1"></i>Ditolak
                                            </span>
                                            <?php if (!empty($p->nama_guru)): ?>
                                                <br><small class="text-muted mt-1 d-block">Oleh: <?= htmlspecialchars($p->nama_guru) ?></small>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group-vertical btn-group-sm" role="group">
                                            <a href="<?= base_url('reward/detail_pengajuan/' . $p->id) ?>" 
                                               class="btn btn-info btn-sm mb-1">
                                                <i class="bi bi-eye me-1"></i>Detail
                                            </a>
                                            <?php if (isset($p->status) && $p->status == 'pending'): ?>
                                                <button type="button" 
                                                        class="btn btn-success btn-sm mb-1" 
                                                        onclick="approvePengajuan(<?= $p->id ?>, '<?= htmlspecialchars(addslashes($p->nama_siswa ?? '')) ?>', '<?= htmlspecialchars(addslashes($p->reward_nama ?? '')) ?>')">
                                                    <i class="bi bi-check-circle me-1"></i>Approve
                                                </button>
                                                <button type="button" 
                                                        class="btn btn-danger btn-sm" 
                                                        onclick="rejectPengajuan(<?= $p->id ?>, '<?= htmlspecialchars(addslashes($p->nama_siswa ?? '')) ?>', '<?= htmlspecialchars(addslashes($p->reward_nama ?? '')) ?>')">
                                                    <i class="bi bi-x-circle me-1"></i>Reject
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <h5 class="mt-3 mb-2">Tidak ada pengajuan reward</h5>
                    <p class="text-muted mb-0">Data pengajuan reward akan muncul di sini</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
(function() {
    'use strict';
    
    // Inisialisasi DataTable
    $(document).ready(function() {
        const table = $('#tablePengajuan');
        if (table.length && $.fn.DataTable) {
            table.DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
                },
                order: [[5, 'desc']], // Urutkan berdasarkan tanggal pengajuan
                pageLength: 25,
                responsive: true,
                stateSave: false
            });
        }
    });

    // Approve pengajuan
    window.approvePengajuan = function(id, nama_siswa, reward_nama) {
        Swal.fire({
            title: 'Setujui Pengajuan?',
            html: 'Yakin ingin menyetujui pengajuan reward dari <strong>' + escapeHtml(nama_siswa) + '</strong> untuk <strong>' + escapeHtml(reward_nama) + '</strong>?<br><br><small class="text-muted">Reward akan langsung ditambahkan ke data reward siswa.</small>',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#10b981',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Setujui',
            cancelButtonText: 'Batal'
        }).then(function(result) {
            if (result.isConfirmed) {
                window.location.href = '<?= base_url('reward/approve_pengajuan/') ?>' + id;
            }
        });
    };

    // Reject pengajuan
    window.rejectPengajuan = function(id, nama_siswa, reward_nama) {
        Swal.fire({
            title: 'Tolak Pengajuan?',
            html: 'Yakin ingin menolak pengajuan reward dari <strong>' + escapeHtml(nama_siswa) + '</strong> untuk <strong>' + escapeHtml(reward_nama) + '</strong>?',
            icon: 'warning',
            input: 'textarea',
            inputPlaceholder: 'Masukkan alasan penolakan...',
            inputAttributes: {
                'aria-label': 'Alasan penolakan'
            },
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Tolak',
            cancelButtonText: 'Batal',
            inputValidator: function(value) {
                if (!value) {
                    return 'Alasan penolakan harus diisi!';
                }
            }
        }).then(function(result) {
            if (result.isConfirmed) {
                // Submit form reject
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '<?= base_url('reward/reject_pengajuan/') ?>' + id;
                
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'alasan_reject';
                input.value = result.value;
                
                form.appendChild(input);
                document.body.appendChild(form);
                form.submit();
            }
        });
    };

    // Helper function untuk escape HTML
    function escapeHtml(text) {
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return (text || '').replace(/[&<>"']/g, function(m) { return map[m]; });
    }
})();
</script>
