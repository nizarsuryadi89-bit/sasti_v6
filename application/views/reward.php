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
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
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
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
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
        .reward-container {
            padding: 0;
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
    <div class="d-flex gap-2 flex-wrap">
        <a href="<?= base_url('reward/rekap_reward') ?>" class="btn btn-warning fw-bold text-dark shadow-sm" style="border-radius: 12px; padding: 0.6rem 1.25rem;">
            <i class="bi bi-journal-text me-2"></i> Rekap Reward
        </a>
        <?php if ($this->session->userdata('level') == 'administrator'): ?>
            <button type="button" class="btn btn-light fw-bold text-primary border shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah" style="border-radius: 12px; padding: 0.6rem 1.25rem;">
                <i class="bi bi-plus-circle-fill me-2"></i> Tambah Reward
            </button>
        <?php endif; ?>
    </div>
    <?php
    $header_actions = ob_get_clean();

    $this->load->view('components/header', [
        'title' => 'Data Reward 🏆',
        'subtitle' => 'Kelola jenis-jenis reward dan point yang berlaku',
        'actions' => $header_actions
    ]);
    ?>

    <?php
    $total_reward = !empty($reward) ? count($reward) : 0;
    $total_point = !empty($reward) ? array_sum(array_column($reward, 'reward_point')) : 0;
    ?>

    <!-- Statistik Dashboard -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-4">
            <div class="stat-card" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white;">
                <div class="card-body text-center py-4">
                    <div class="stat-icon-wrapper mx-auto mb-2" style="background: rgba(255,255,255,0.2);">
                        <i class="bi bi-trophy-fill fs-4"></i>
                    </div>
                    <div class="fw-bold fs-4 mb-1"><?= $total_reward ?></div>
                    <div class="small" style="opacity: 0.9; font-weight: 600; text-transform: uppercase;">Total Jenis
                        Reward</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-4">
            <div class="stat-card" style="background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%); color: white;">
                <div class="card-body text-center py-4">
                    <div class="stat-icon-wrapper mx-auto mb-2" style="background: rgba(255,255,255,0.2);">
                        <i class="bi bi-star-fill fs-4"></i>
                    </div>
                    <div class="fw-bold fs-4 mb-1"><?= $total_point ?></div>
                    <div class="small" style="opacity: 0.9; font-weight: 600; text-transform: uppercase;">Total Point
                        Tersedia</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-4">
            <div class="stat-card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
                <div class="card-body text-center py-4">
                    <div class="stat-icon-wrapper mx-auto mb-2" style="background: rgba(255,255,255,0.2);">
                        <i class="bi bi-calendar-check fs-4"></i>
                    </div>
                    <div class="fw-bold fs-4 mb-1"><?= date('d M Y') ?></div>
                    <div class="small" style="opacity: 0.9; font-weight: 600; text-transform: uppercase;">Update
                        Terakhir</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Search/Filter Section -->
    <div class="table-card mb-4">
        <div class="card-body p-4">
            <div class="search-input-wrapper">
                <i class="bi bi-search"></i>
                <input type="text" id="search-reward" class="form-control form-control-lg"
                    placeholder="Cari reward berdasarkan nama atau point..." aria-label="Cari reward">
            </div>
            <small class="text-muted d-block mt-2">
                <i class="bi bi-info-circle me-1"></i>
                Tekan <kbd>Ctrl+F</kbd> untuk fokus ke pencarian
            </small>
        </div>
    </div>

    <!-- Desktop View -->
    <div class="d-none d-md-block">
        <div class="table-card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table id="tabel-reward" class="table table-hover mb-0" style="width:100%">
                        <thead>
                            <tr>
                                <th class="text-center" width="5%">No</th>
                                <th width="15%">Kode</th>
                                <th width="45%">Nama Reward</th>
                                <th class="text-center" width="25%">Jumlah Point</th>
                                <th class="text-center" width="10%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($reward)): ?>
                                <?php $no = 1;
                                foreach ($reward as $row): ?>
                                    <tr class="data-row" data-point="<?= $row->reward_point ?>"
                                        data-kode="<?= htmlspecialchars($row->reward_kode) ?>">
                                        <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                                        <td>
                                            <span
                                                class="badge bg-light text-primary border"><?= htmlspecialchars($row->reward_kode) ?></span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-trophy text-warning me-2"></i>
                                                <strong><?= htmlspecialchars($row->reward_nama) ?></strong>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-success px-3 py-2">
                                                <?= $row->reward_point ?> Point
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <?php if ($this->session->userdata('level') == 'administrator'): ?>
                                                <div class="btn-group gap-1">
                                                    <button type="button" class="btn btn-outline-warning btn-sm btn-action"
                                                        data-bs-toggle="modal" data-bs-target="#modalUpdate<?= $row->reward_id ?>"
                                                        title="Edit Reward" style="border-radius: 6px;">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-outline-danger btn-sm btn-action"
                                                        data-bs-toggle="modal" data-bs-target="#modalDelete<?= $row->reward_id ?>"
                                                        title="Hapus Reward" style="border-radius: 6px;">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        <i class="bi bi-inbox" style="font-size: 3rem; opacity: 0.3;"></i>
                                        <p class="text-muted mt-3 mb-0">Tidak ada data reward yang tersedia</p>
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
        <?php if (!empty($reward)): ?>
            <?php $no = 1;
            foreach ($reward as $row): ?>
                <div class="card mb-3 border-0 shadow-sm" style="border-radius: 12px;">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <span class="badge bg-dark">#<?= $no++ ?></span>
                                <span
                                    class="badge bg-light text-primary border ms-1"><?= htmlspecialchars($row->reward_kode) ?></span>
                            </div>
                            <span class="badge bg-success"><?= $row->reward_point ?> Point</span>
                        </div>
                        <h5 class="card-title fw-bold mb-3">
                            <i class="bi bi-trophy text-warning me-2"></i>
                            <?= htmlspecialchars($row->reward_nama) ?>
                        </h5>
                        <?php if ($this->session->userdata('level') == 'administrator'): ?>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-warning flex-fill btn-action btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#modalUpdate<?= $row->reward_id ?>" style="border-radius: 8px;">
                                    <i class="bi bi-pencil-square me-1"></i>Edit
                                </button>
                                <button type="button" class="btn btn-danger flex-fill btn-action btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#modalDelete<?= $row->reward_id ?>" style="border-radius: 8px;">
                                    <i class="bi bi-trash me-1"></i>Hapus
                                </button>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-inbox" style="font-size: 3rem; opacity: 0.3;"></i>
                <p class="text-muted mt-3 mb-0">Tidak ada data reward yang tersedia</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Update Data Reward -->
<?php if (!empty($reward)): ?>
    <?php foreach ($reward as $row): ?>
        <!-- Modal Update -->
        <div class="modal fade" id="modalUpdate<?= $row->reward_id ?>" tabindex="-1"
            aria-labelledby="modalLabel<?= $row->reward_id ?>" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 8px 32px rgba(0,0,0,0.15);">
                    <form action="<?= site_url('reward/update') ?>" method="post">
                        <div class="modal-header"
                            style="background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%); color: white; border-radius: 12px 12px 0 0;">
                            <h5 class="modal-title fw-semibold" id="modalLabel<?= $row->reward_id ?>">
                                <i class="bi bi-pencil-square me-2"></i>Update Data Reward
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body p-4">
                            <input type="hidden" name="reward_id" value="<?= $row->reward_id ?>">
                            <div class="mb-3">
                                <label for="reward_kode<?= $row->reward_id ?>" class="form-label fw-semibold">Kode Reward <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="reward_kode"
                                    id="reward_kode<?= $row->reward_id ?>" value="<?= htmlspecialchars($row->reward_kode) ?>"
                                    required style="border-radius: 8px;" placeholder="Contoh: R001">
                            </div>
                            <div class="mb-3">
                                <label for="reward_nama<?= $row->reward_id ?>" class="form-label fw-semibold">Nama Reward <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="reward_nama"
                                    id="reward_nama<?= $row->reward_id ?>" value="<?= htmlspecialchars($row->reward_nama) ?>"
                                    required style="border-radius: 8px;">
                            </div>
                            <div class="mb-3">
                                <label for="reward_point<?= $row->reward_id ?>" class="form-label fw-semibold">Jumlah Point
                                    <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" name="reward_point"
                                    id="reward_point<?= $row->reward_id ?>" value="<?= $row->reward_point ?>" min="1" max="500"
                                    required style="border-radius: 8px;">
                            </div>
                        </div>
                        <div class="modal-footer border-top">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                <i class="bi bi-x-circle me-1"></i>Batal
                            </button>
                            <button type="submit" class="btn"
                                style="background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%); color: white; border: none;">
                                <i class="bi bi-check-circle me-1"></i>Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Delete -->
        <div class="modal fade" id="modalDelete<?= $row->reward_id ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-sm">
                <div class="modal-content" style="border-radius: 12px; border: none;">
                    <div class="modal-body text-center p-4">
                        <i class="bi bi-exclamation-triangle text-danger mb-3" style="font-size: 3rem;"></i>
                        <h5 class="fw-bold mb-2">Hapus Reward?</h5>
                        <p class="text-muted small mb-4">Anda yakin ingin menghapus
                            <strong><?= htmlspecialchars($row->reward_nama) ?></strong>? Tindakan ini tidak dapat dibatalkan.
                        </p>
                        <div class="d-grid gap-2">
                            <a href="<?= site_url('reward/delete/' . $row->reward_id) ?>" class="btn btn-danger"
                                style="border-radius: 8px;">Ya, Hapus Data</a>
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal"
                                style="border-radius: 8px;">Batal</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<!-- Modal Tambah Data Reward -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 8px 32px rgba(0,0,0,0.15);">
            <form action="<?= site_url('reward/tambah') ?>" method="post">
                <div class="modal-header"
                    style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; border-radius: 12px 12px 0 0;">
                    <h5 class="modal-title fw-semibold" id="modalTambahLabel">
                        <i class="bi bi-plus-circle-fill me-2"></i>Tambah Reward Baru
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="new_reward_kode" class="form-label fw-semibold">Kode Reward <span
                                class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="reward_kode" id="new_reward_kode"
                            placeholder="Contoh: R001" required style="border-radius: 8px;">
                    </div>
                    <div class="mb-3">
                        <label for="new_reward_nama" class="form-label fw-semibold">Nama Reward <span
                                class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="reward_nama" id="new_reward_nama"
                            placeholder="Contoh: Juara 1 Lomba Debat" required style="border-radius: 8px;">
                    </div>
                    <div class="mb-3">
                        <label for="new_reward_point" class="form-label fw-semibold">Jumlah Point <span
                                class="text-danger">*</span></label>
                        <input type="number" class="form-control" name="reward_point" id="new_reward_point" min="1"
                            max="500" placeholder="0" required style="border-radius: 8px;">
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-1"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-primary"
                        style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); border: none;">
                        <i class="bi bi-check-circle me-1"></i>Simpan Reward
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    (function () {
        'use strict';

        var searchTimeout;

        function initSearch() {
            var searchInput = document.getElementById('search-reward');
            if (!searchInput) return;

            searchInput.addEventListener('input', function () {
                clearTimeout(searchTimeout);
                var query = this.value.toLowerCase().trim();

                searchTimeout = setTimeout(function () {
                    // Filter desktop table
                    var rows = document.querySelectorAll('#tabel-reward tbody tr.data-row');
                    rows.forEach(function (row) {
                        var nama = row.querySelector('td:nth-child(3) strong') ? row.querySelector('td:nth-child(3) strong').textContent.toLowerCase() : '';
                        var kode = row.getAttribute('data-kode') ? row.getAttribute('data-kode').toLowerCase() : '';
                        var point = row.getAttribute('data-point') || '';
                        var matches = nama.includes(query) || kode.includes(query) || point.toString().includes(query);
                        row.style.display = matches ? '' : 'none';
                    });

                    // Filter mobile cards
                    var cards = document.querySelectorAll('.d-block.d-md-none .card');
                    cards.forEach(function (card) {
                        var cardText = card.textContent.toLowerCase();
                        card.style.display = cardText.includes(query) ? '' : 'none';
                    });
                }, 300);
            });
        }

        function initKeyboardShortcut() {
            document.addEventListener('keydown', function (e) {
                if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA' || e.target.tagName === 'SELECT') {
                    return;
                }

                if (e.ctrlKey && e.key === 'f') {
                    e.preventDefault();
                    var searchInput = document.getElementById('search-reward');
                    if (searchInput) {
                        searchInput.focus();
                    }
                }
            });
        }

        // Initialize when DOM is ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', function () {
                initSearch();
                initKeyboardShortcut();
            });
        } else {
            initSearch();
            initKeyboardShortcut();
        }
    })();
</script>