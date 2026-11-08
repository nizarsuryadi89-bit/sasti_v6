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
    .header-section h2 {
        margin: 0;
        font-size: 1.5rem;
        font-weight: 600;
    }
    .table-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        border: 1px solid #e2e8f0;
        overflow: hidden;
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
    .badge-status {
        padding: 0.4rem 0.75rem;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 500;
    }
    .badge-status.aktif {
        background-color: #10b981;
        color: white;
    }
    .badge-status.tidak-aktif {
        background-color: #6b7280;
        color: white;
    }
    .btn-primary-custom {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        border: none;
        color: white;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    .btn-primary-custom:hover {
        background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    }
    @media (max-width: 768px) {
        .pengguna-body {
            padding: 1rem;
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

<div class="pengguna-body">
    <!-- Header Section -->
    <?php
    $aktif = null; 
    foreach ($tahunajaran ?? [] as $row) { 
        if (strtolower($row->status) == 'aktif') { 
            $aktif = $row->tahun_ajaran; 
            break; 
        } 
    }
    
    $subtitle = '';
    if ($aktif) {
        $subtitle = '<i class="bi bi-check-circle me-1"></i> Tahun Ajaran Aktif: <strong>' . html_escape($aktif) . '</strong>';
    }

    ob_start();
    ?>
    <button class="btn btn-light shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahTahunAjaran" data-bs-toggle="tooltip" title="Tambah tahun ajaran baru" style="border-radius: 12px; font-weight: 600; padding: 0.6rem 1.25rem;">
        <i class="bi bi-plus-circle me-2"></i>Tambah Tahun Ajaran
    </button>
    <?php
    $header_actions = ob_get_clean();

    $this->load->view('components/header', [
        'title' => '<i class="bi bi-calendar3 me-2"></i> Data Tahun Ajaran',
        'subtitle' => $subtitle,
        'actions' => $header_actions
    ]);
    ?>
    
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center border-0 shadow-sm" role="alert" style="border-radius: 12px;">
            <i class="bi bi-check-circle-fill me-2"></i>
            <?= $this->session->flashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    
    <div class="table-card">
        <div class="table-responsive">
            <table id="tabel-tahunajaran" class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 60px;">No</th>
                        <th>Tahun Ajaran</th>
                        <th class="text-center">Status</th>
                        <th class="text-center" style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($tahunajaran)): ?>
                        <?php $no = 1; foreach ($tahunajaran as $row): ?>
                            <tr>
                                <td class="text-center fw-bold"><?= $no++ ?></td>
                                <td class="fw-semibold">
                                    <i class="bi bi-mortarboard text-primary me-2"></i>
                                    <?= html_escape($row->tahun_ajaran) ?>
                                </td>
                                <td class="text-center">
                                    <?php if (strtolower($row->status) == 'aktif'): ?>
                                        <span class="badge badge-status aktif">
                                            <i class="bi bi-check-circle me-1"></i>Aktif
                                        </span>
                                    <?php else: ?>
                                        <span class="badge badge-status tidak-aktif">
                                            <i class="bi bi-dash-circle me-1"></i>Tidak Aktif
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if (strtolower($row->status) != 'aktif'): ?>
                                        <a href="<?= site_url('tahunajaran/aktifkan/' . $row->tahun_id) ?>" 
                                           class="btn btn-sm btn-primary-custom" 
                                           data-bs-toggle="tooltip" 
                                           title="Aktifkan tahun ajaran ini" 
                                           onclick="return confirm('Aktifkan tahun ajaran ini?')">
                                            <i class="bi bi-toggle-on me-1"></i>Aktifkan
                                        </a>
                                    <?php else: ?>
                                        <button class="btn btn-sm btn-success" disabled data-bs-toggle="tooltip" title="Tahun ajaran sudah aktif">
                                            <i class="bi bi-check2-circle me-1"></i>Sudah Aktif
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <i class="bi bi-inbox" style="font-size: 3rem; opacity: 0.3;"></i>
                                <p class="text-muted mt-3 mb-0">Belum ada data tahun ajaran</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Tahun Ajaran -->
<div class="modal fade" id="modalTambahTahunAjaran" tabindex="-1" aria-labelledby="modalTambahTahunAjaranLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 8px 32px rgba(0,0,0,0.15);">
            <form action="<?= site_url('tahunajaran/tambah') ?>" method="post">
                <div class="modal-header" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; border-radius: 12px 12px 0 0;">
                    <h5 class="modal-title fw-semibold" id="modalTambahTahunAjaranLabel">
                        <i class="bi bi-plus-circle me-2"></i>Tambah Tahun Ajaran
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="tahun_ajaran" class="form-label fw-semibold">
                            Tahun Ajaran <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control" 
                               id="tahun_ajaran" 
                               name="tahun_ajaran" 
                               placeholder="Contoh: 2024/2025" 
                               pattern="[0-9]{4}/[0-9]{4}" 
                               title="Format: 2024/2025" 
                               required
                               style="border-radius: 8px;">
                        <div class="form-text mt-2">
                            <i class="bi bi-info-circle me-1"></i>
                            Masukkan tahun ajaran dengan format <b>YYYY/YYYY</b> (misal: 2024/2025).
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-1"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="bi bi-save me-1"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Initialize DataTables
    $('#tabel-tahunajaran').DataTable({
        paging: true,
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Semua"]],
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ entri",
            info: "Menampilkan _START_ hingga _END_ dari _TOTAL_ entri",
            infoEmpty: "Menampilkan 0 hingga 0 dari 0 entri",
            infoFiltered: "(disaring dari _MAX_ total entri)",
            paginate: {
                previous: "<i class='bi bi-chevron-left'></i>",
                next: "<i class='bi bi-chevron-right'></i>"
            },
            zeroRecords: "Tidak ditemukan data yang cocok"
        },
        responsive: true,
        order: [[1, 'desc']], // Sort by tahun ajaran descending
        columnDefs: [
            { orderable: false, targets: [0, 3] } // Disable sorting on No and Aksi columns
        ]
    });
    
    // Aktifkan tooltip Bootstrap
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Auto-dismiss alert
    setTimeout(function() {
        var alert = document.querySelector('.alert-dismissible');
        if(alert) {
            var bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }
    }, 3500);
});
</script> 