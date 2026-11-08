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
    .stat-icon-wrapper {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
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
    .search-filter-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        border: 1px solid #e2e8f0;
    }
    .search-input-wrapper {
        position: relative;
    }
    .search-input-wrapper .bi-search {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #64748b;
        z-index: 1;
    }
    .search-input-wrapper input {
        padding-left: 2.75rem;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
    }
    .search-input-wrapper input:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.1);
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
    ob_start();
    ?>
    <div class="d-flex gap-2 flex-wrap align-items-center justify-content-md-end">
        <?php if (isset($is_admin) && $is_admin): ?>
            <span class="badge bg-danger px-3 py-2 shadow-sm" style="font-size: 0.875rem; border-radius: 8px;">
                <i class="bi bi-shield-lock me-1"></i> Mode Administrator
            </span>
            <button type="button" class="btn btn-light fw-bold text-primary border shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahPelanggaran" style="border-radius: 12px; padding: 0.6rem 1.25rem;">
                <i class="bi bi-plus-circle-fill me-1"></i> Tambah Pelanggaran
            </button>
        <?php endif; ?>
    </div>
    <?php
    $header_actions = ob_get_clean();

    $this->load->view('components/header', [
        'title' => 'Data Pelanggaran ⚠️',
        'subtitle' => 'Kelola jenis-jenis pelanggaran dan point yang berlaku',
        'actions' => $header_actions
    ]);
    ?>

    <!-- Statistik Dashboard -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white;">
                <div class="card-body text-center py-4">
                    <div class="stat-icon-wrapper mx-auto mb-2" style="background: rgba(255,255,255,0.2);">
                        <i class="bi bi-exclamation-triangle-fill fs-4"></i>
                    </div>
                    <div class="fw-bold fs-4 mb-1"><?= count($pelanggaran) ?></div>
                    <div class="small" style="opacity: 0.9; font-weight: 600; text-transform: uppercase;">Total Jenis Pelanggaran</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%); color: white;">
                <div class="card-body text-center py-4">
                    <div class="stat-icon-wrapper mx-auto mb-2" style="background: rgba(255,255,255,0.2);">
                        <i class="bi bi-star-fill fs-4"></i>
                    </div>
                    <div class="fw-bold fs-4 mb-1"><?= array_sum(array_column($pelanggaran, 'pelanggaran_point')) ?></div>
                    <div class="small" style="opacity: 0.9; font-weight: 600; text-transform: uppercase;">Total Point Tersedia</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
                <div class="card-body text-center py-4">
                    <div class="stat-icon-wrapper mx-auto mb-2" style="background: rgba(255,255,255,0.2);">
                        <i class="bi bi-calendar-check fs-4"></i>
                    </div>
                    <div class="fw-bold fs-4 mb-1"><?= date('d M Y') ?></div>
                    <div class="small" style="opacity: 0.9; font-weight: 600; text-transform: uppercase;">Update Terakhir</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white;">
                <div class="card-body text-center py-4">
                    <div class="stat-icon-wrapper mx-auto mb-2" style="background: rgba(255,255,255,0.2);">
                        <i class="bi bi-shield-check fs-4"></i>
                    </div>
                    <div class="fw-bold fs-4 mb-1"><?= isset($is_admin) && $is_admin ? 'Admin' : 'User' ?></div>
                    <div class="small" style="opacity: 0.9; font-weight: 600; text-transform: uppercase;">Level Akses</div>
                </div>
            </div>
        </div>
    </div>
            
    <!-- Fitur Pencarian dan Filter -->
    <div class="search-filter-card mb-4">
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="search-input-wrapper">
                        <i class="bi bi-search"></i>
                        <input type="text" class="form-control form-control-lg" id="searchInput" placeholder="Cari nama pelanggaran...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select class="form-select form-select-lg" id="filterPoint" style="border-radius: 12px;">
                        <option value="">Semua Point</option>
                        <option value="1-10">1-10 Point</option>
                        <option value="11-25">11-25 Point</option>
                        <option value="26-50">26-50 Point</option>
                        <option value="51-100">51-100 Point</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-outline-primary w-100" id="resetFilter" style="border-radius: 12px;">
                        <i class="bi bi-arrow-clockwise me-1"></i>Reset Filter
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Desktop View -->
    <div class="d-none d-md-block">
        <div class="table-card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table id="tabelPelanggaran" class="table table-hover mb-0" style="width:100%">
                        <thead>
                            <tr>
                                <th class="text-center" width="5%">No</th>
                                <th width="20%">Nama Pelanggaran</th>
                                <th class="text-center" width="10%">Poin I</th>
                                <th class="text-center" width="10%">Poin II</th>
                                <th class="text-center" width="10%">Poin III</th>
                                <th width="15%">Keterangan</th>
                                <th class="text-center" width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($pelanggaran)): ?>
                                <?php $no = 1; foreach ($pelanggaran as $row): ?>
                                    <tr class="data-row" data-point="<?= $row->point_1 ?>">
                                        <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                                        <td>
                                            <div class="d-flex align-items-center mb-1">
                                                <i class="bi bi-exclamation-triangle text-warning me-2"></i>
                                                <strong><?= htmlspecialchars($row->pelanggaran_nama) ?></strong>
                                            </div>
                                            <?php if(isset($row->status) && $row->status == 'nonaktif'): ?>
                                                <span class="badge bg-secondary" style="font-size: 0.65rem;">Nonaktif</span>
                                            <?php else: ?>
                                                <span class="badge bg-success" style="font-size: 0.65rem;">Aktif</span>
                                            <?php endif; ?>
                                            <span class="badge bg-primary ms-1" style="font-size: 0.65rem;">Kode: <?= $row->pelanggaran_id ?></span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-success px-3 py-2"><?= $row->point_1 ?></span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-warning px-3 py-2"><?= $row->point_2 ?></span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-danger px-3 py-2"><?= $row->point_3 ?></span>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                <?= !empty($row->pelanggaran_ket) ? htmlspecialchars($row->pelanggaran_ket) : '-' ?>
                                            </small>
                                        </td>
                                        <td class="text-center">
                                            <?php if (isset($is_admin) && $is_admin): ?>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <button type="button" 
                                                    class="btn btn-outline-warning" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#modalUpdate<?= $row->pelanggaran_id ?>"
                                                    style="border-radius: 8px 0 0 8px;">
                                                    <i class="bi bi-pencil-square"></i>
                                                </button>
                                                <a href="<?= site_url('pelanggaran/hapus_master/'.$row->pelanggaran_id) ?>" 
                                                   class="btn btn-outline-danger" 
                                                   onclick="return confirm('Apakah Anda yakin ingin menghapus pelanggaran ini?')"
                                                   style="border-radius: 0 8px 8px 0;">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </div>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <i class="bi bi-inbox" style="font-size: 3rem; opacity: 0.3;"></i>
                                        <p class="text-muted mt-3 mb-0">Tidak ada data pelanggaran yang tersedia</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- Mobile View -->
    <div class="d-block d-md-none">
        <?php if (!empty($pelanggaran)): ?>
            <?php $no = 1; foreach ($pelanggaran as $row): ?>
                <div class="card mb-3 border-0 shadow-sm" style="border-radius: 12px;">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-dark">#<?= $no++ ?></span>
                            <span class="badge bg-<?= $row->pelanggaran_point <= 10 ? 'success' : ($row->pelanggaran_point <= 25 ? 'warning' : ($row->pelanggaran_point <= 50 ? 'danger' : 'dark')) ?>">
                                <?= $row->pelanggaran_point ?> Point
                            </span>
                        </div>
                        <h5 class="card-title fw-bold mb-2"><?= htmlspecialchars($row->pelanggaran_nama) ?></h5>
                        <?php if(isset($row->status) && $row->status == 'nonaktif'): ?>
                            <span class="badge bg-secondary mb-2">Nonaktif</span>
                        <?php else: ?>
                            <span class="badge bg-success mb-2">Aktif</span>
                        <?php endif; ?>
                        <span class="badge bg-primary mb-2 ms-1">Kode: <?= $row->pelanggaran_id ?></span>
                        <?php if (!empty($row->pelanggaran_ket)): ?>
                        <div class="mb-2">
                            <small class="text-muted"><?= htmlspecialchars($row->pelanggaran_ket) ?></small>
                        </div>
                        <?php endif; ?>
                        <div class="mb-3">
                            <span class="badge bg-info text-dark">Update: <?= date('d-m-Y H:i', strtotime($row->update_at)) ?></span>
                        </div>
                        <div class="d-flex gap-2">
                            <?php if (isset($is_admin) && $is_admin): ?>
                            <button type="button" 
                                class="btn btn-warning flex-fill" 
                                data-bs-toggle="modal" 
                                data-bs-target="#modalUpdate<?= $row->pelanggaran_id ?>"
                                style="border-radius: 8px;">
                                <i class="bi bi-pencil-square me-1"></i>Update
                            </button>
                            <a href="<?= site_url('pelanggaran/hapus_master/'.$row->pelanggaran_id) ?>" 
                               class="btn btn-danger flex-fill" 
                               onclick="return confirm('Apakah Anda yakin ingin menghapus pelanggaran ini?')"
                               style="border-radius: 8px;">
                                <i class="bi bi-trash me-1"></i>Hapus
                            </a>
                            <?php else: ?>
                            <span class="badge bg-secondary w-100 py-2">Hanya Administrator</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-inbox" style="font-size: 3rem; opacity: 0.3;"></i>
                <p class="text-muted mt-3 mb-0">Tidak ada data pelanggaran yang tersedia</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Tambah Pelanggaran Baru -->
<div class="modal fade" id="modalTambahPelanggaran" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 8px 32px rgba(0,0,0,0.15);">
      <form action="<?= site_url('pelanggaran/tambah_pelanggaran') ?>" method="post">
        <div class="modal-header" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; border-radius: 12px 12px 0 0;">
          <h5 class="modal-title fw-semibold" id="modalTambahLabel">
            <i class="bi bi-plus-circle me-2"></i>Tambah Jenis Pelanggaran Baru
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body p-4">
          <div class="mb-3">
            <label for="pelanggaran_nama_baru" class="form-label fw-semibold">
              <i class="bi bi-exclamation-triangle me-1"></i>Nama Pelanggaran <span class="text-danger">*</span>
            </label>
            <input type="text" class="form-control" name="pelanggaran_nama" id="pelanggaran_nama_baru" 
                   placeholder="Contoh: Terlambat masuk kelas" required style="border-radius: 8px;">
          </div>
          
          <div class="row g-2 mb-3">
            <div class="col-4">
              <label class="form-label small fw-bold text-success">Poin I</label>
              <input type="number" class="form-control" name="point_1" placeholder="Ke-1" required>
            </div>
            <div class="col-4">
              <label class="form-label small fw-bold text-warning">Poin II</label>
              <input type="number" class="form-control" name="point_2" placeholder="Ke-2" required>
            </div>
            <div class="col-4">
              <label class="form-label small fw-bold text-danger">Poin III</label>
              <input type="number" class="form-control" name="point_3" placeholder="Ke-3" required>
            </div>
          </div>

          <div class="mb-3">
            <label for="keterangan_pelanggaran" class="form-label fw-semibold">
              <i class="bi bi-info-circle me-1"></i>Keterangan (Opsional)
            </label>
            <textarea class="form-control" name="pelanggaran_ket" id="keterangan_pelanggaran" rows="3" 
                      placeholder="Tambahkan keterangan..." style="border-radius: 8px;"></textarea>
          </div>
        </div>
        <div class="modal-footer border-top">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            <i class="bi bi-x-circle me-1"></i>Batal
          </button>
          <button type="submit" class="btn" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; border: none;">
            <i class="bi bi-check-circle me-1"></i>Simpan Pelanggaran
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php foreach ($pelanggaran as $row): ?>
<div class="modal fade" id="modalUpdate<?= $row->pelanggaran_id ?>" tabindex="-1" aria-labelledby="modalLabel<?= $row->pelanggaran_id ?>" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 8px 32px rgba(0,0,0,0.15);">
      <form action="<?= site_url('pelanggaran/update') ?>" method="post">
        <div class="modal-header" style="background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%); color: white; border-radius: 12px 12px 0 0;">
          <h5 class="modal-title fw-semibold" id="modalLabel<?= $row->pelanggaran_id ?>">
            <i class="bi bi-pencil-square me-2"></i>Update Data Pelanggaran
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body p-4">
          <input type="hidden" name="pelanggaran_id" value="<?= $row->pelanggaran_id ?>">
          <div class="mb-3">
            <label for="pelanggaran_nama<?= $row->pelanggaran_id ?>" class="form-label fw-semibold">Nama Pelanggaran <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="pelanggaran_nama" id="pelanggaran_nama<?= $row->pelanggaran_id ?>" value="<?= htmlspecialchars($row->pelanggaran_nama) ?>" required style="border-radius: 8px;">
          </div>
          
          <div class="row g-2 mb-3">
            <div class="col-4">
              <label class="form-label small fw-bold text-success">Poin I</label>
              <input type="number" class="form-control" name="point_1" value="<?= $row->point_1 ?>" required>
            </div>
            <div class="col-4">
              <label class="form-label small fw-bold text-warning">Poin II</label>
              <input type="number" class="form-control" name="point_2" value="<?= $row->point_2 ?>" required>
            </div>
            <div class="col-4">
              <label class="form-label small fw-bold text-danger">Poin III</label>
              <input type="number" class="form-control" name="point_3" value="<?= $row->point_3 ?>" required>
            </div>
          </div>

          <div class="mb-3">
            <label for="pelanggaran_ket<?= $row->pelanggaran_id ?>" class="form-label fw-semibold">Keterangan</label>
            <textarea class="form-control" name="pelanggaran_ket" id="pelanggaran_ket<?= $row->pelanggaran_id ?>" rows="3" style="border-radius: 8px;"><?= htmlspecialchars(isset($row->pelanggaran_ket) ? $row->pelanggaran_ket : '') ?></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Status Pelanggaran</label>
            <select class="form-select" name="status" style="border-radius: 8px;">
                <option value="aktif" <?= (isset($row->status) && $row->status == 'aktif') ? 'selected' : '' ?>>Aktif (Dapat Digunakan)</option>
                <option value="nonaktif" <?= (isset($row->status) && $row->status == 'nonaktif') ? 'selected' : '' ?>>Nonaktif (Disembunyikan)</option>
            </select>
          </div>
        </div>
        <div class="modal-footer border-top">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            <i class="bi bi-x-circle me-1"></i>Batal
          </button>
          <button type="submit" class="btn" style="background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%); color: white; border: none;">
            <i class="bi bi-check-circle me-1"></i>Simpan Perubahan
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php endforeach; ?>

<!-- Modal Detail Pelanggaran -->
<div class="modal fade" id="modalDetailPelanggaran" tabindex="-1" aria-labelledby="modalDetailLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 8px 32px rgba(0,0,0,0.15);">
      <div class="modal-header" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; border-radius: 12px 12px 0 0;">
        <h5 class="modal-title fw-semibold" id="modalDetailLabel">
          <i class="bi bi-info-circle me-2"></i>Detail Pelanggaran
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body p-4" id="detailContent">
        <!-- Content will be loaded here -->
      </div>
      <div class="modal-footer border-top">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
          <i class="bi bi-x-circle me-1"></i>Tutup
        </button>
      </div>
    </div>
  </div>
</div>

<script>
// Validasi form tambah pelanggaran
document.addEventListener('DOMContentLoaded', function() {
    const formTambah = document.querySelector('form[action*="tambah_pelanggaran"]');
    if (formTambah) {
        formTambah.addEventListener('submit', function(e) {
            const nama = document.getElementById('pelanggaran_nama_baru').value.trim();
            const point = document.getElementById('pelanggaran_point_baru').value;
            
            if (nama.length < 3) {
                e.preventDefault();
                alert('Nama pelanggaran minimal 3 karakter!');
                document.getElementById('pelanggaran_nama_baru').focus();
                return false;
            }
            
            if (point < 1 || point > 100) {
                e.preventDefault();
                alert('Point harus antara 1-100!');
                document.getElementById('pelanggaran_point_baru').focus();
                return false;
            }
        });
    }
    
    // Auto-reset form setelah modal ditutup
    const modalTambah = document.getElementById('modalTambahPelanggaran');
    if (modalTambah) {
        modalTambah.addEventListener('hidden.bs.modal', function() {
            formTambah.reset();
        });
    }

    // Fitur Pencarian
    const searchInput = document.getElementById('searchInput');
    const clearSearch = document.getElementById('clearSearch');
    
    if (searchInput) {
        var searchTimeout;
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(function() {
                filterTable();
            }, 300);
        });
    }
    
    if (clearSearch) {
        clearSearch.addEventListener('click', function() {
            searchInput.value = '';
            filterTable();
        });
    }

    // Fitur Filter Point
    const filterPoint = document.getElementById('filterPoint');
    filterPoint.addEventListener('change', filterTable);

    // Reset Filter
    const resetFilter = document.getElementById('resetFilter');
    resetFilter.addEventListener('click', function() {
        searchInput.value = '';
        filterPoint.value = '';
        filterTable();
    });
});

// Fungsi Filter Tabel
function filterTable() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const pointFilter = document.getElementById('filterPoint').value;
    const rows = document.querySelectorAll('#tabelPelanggaran tbody tr');
    
    rows.forEach(row => {
        const nama = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
        const point = parseInt(row.getAttribute('data-point'));
        let showRow = true;
        
        // Filter berdasarkan pencarian
        if (searchTerm && !nama.includes(searchTerm)) {
            showRow = false;
        }
        
        // Filter berdasarkan point
        if (pointFilter) {
            const [min, max] = pointFilter.split('-').map(Number);
            if (point < min || point > max) {
                showRow = false;
            }
        }
        
        row.style.display = showRow ? '' : 'none';
    });
    
    // Update nomor urut
    updateRowNumbers();
}

// Update nomor urut setelah filter
function updateRowNumbers() {
    const visibleRows = document.querySelectorAll('#tabelPelanggaran tbody tr:not([style*="display: none"])');
    visibleRows.forEach((row, index) => {
        const badge = row.querySelector('td:first-child .badge');
        if (badge) {
            badge.textContent = index + 1;
        }
    });
}

// Fungsi untuk menampilkan detail pelanggaran
function showDetail(pelanggaranId) {
    // Cari baris dengan ID yang sesuai
    const rows = document.querySelectorAll('tr[data-point]');
    let row = null;
    
    // Cari baris yang sesuai dengan ID (gunakan index atau data attribute)
    rows.forEach(function(r) {
        const updateBtn = r.querySelector('button[onclick*="' + pelanggaranId + '"]');
        if (updateBtn) {
            row = r;
        }
    });
    
    if (!row) {
        // Fallback: ambil baris pertama jika tidak ditemukan
        row = document.querySelector('tr[data-point]');
        if (!row) return;
    }
    
    const nama = row.querySelector('td:nth-child(2) strong') ? row.querySelector('td:nth-child(2) strong').textContent : row.querySelector('td:nth-child(2)').textContent.trim();
    const point = row.getAttribute('data-point');
    const keteranganEl = row.querySelector('td:nth-child(4)');
    const keterangan = keteranganEl ? keteranganEl.textContent.trim() : 'Tidak ada keterangan';
    const updateTimeEl = row.querySelector('td:nth-child(5)');
    const updateTime = updateTimeEl ? updateTimeEl.textContent.trim() : '';
    
    // Tampilkan di modal
    const detailContent = document.getElementById('detailContent');
    detailContent.innerHTML = `
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="fw-bold text-muted">Nama Pelanggaran:</label>
                    <p class="fs-5">${nama}</p>
                </div>
                <div class="mb-3">
                    <label class="fw-bold text-muted">Jumlah Point:</label>
                    <p class="fs-5">
                        <span class="badge bg-${point <= 10 ? 'success' : (point <= 25 ? 'warning' : (point <= 50 ? 'danger' : 'dark'))} fs-6">
                            ${point} Point
                        </span>
                    </p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="fw-bold text-muted">Keterangan:</label>
                    <p class="fs-6">${keterangan || 'Tidak ada keterangan'}</p>
                </div>
                <div class="mb-3">
                    <label class="fw-bold text-muted">Update Terakhir:</label>
                    <p class="fs-6">${updateTime}</p>
                </div>
            </div>
        </div>
        <div class="alert alert-info mt-3">
            <i class="bi bi-info-circle me-2"></i>
            <strong>Info:</strong> Pelanggaran dengan point ${point} termasuk dalam kategori 
            <strong>${point <= 10 ? 'Ringan' : (point <= 25 ? 'Sedang' : (point <= 50 ? 'Berat' : 'Sangat Berat'))}</strong>
        </div>
    `;
    
    // Tampilkan modal
    const modal = new bootstrap.Modal(document.getElementById('modalDetailPelanggaran'));
    modal.show();
}
</script>

</style>