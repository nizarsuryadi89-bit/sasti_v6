<div class="container-fluid py-4 animate__animated animate__fadeIn">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h1 class="h3 fw-bold outfit text-dark mb-0">Manajemen Pengumuman</h1>
            <p class="text-muted small mb-0">Kelola informasi dan berita untuk seluruh pengguna aplikasi.</p>
        </div>
        <div class="col-md-6 text-md-end mt-3 mt-md-0">
            <a href="<?= base_url('pengumuman/tambah') ?>" class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-sm">
                <i class="bi bi-plus-circle me-2"></i> Tambah Pengumuman
            </a>
        </div>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            <?= $this->session->flashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <?= $this->session->flashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php
    $total_count = !empty($pengumuman) ? count($pengumuman) : 0;
    $aktif_count = 0;
    $nonaktif_count = 0;
    if (!empty($pengumuman)) {
        foreach ($pengumuman as $item) {
            if (($item['status'] ?? '') === 'aktif') {
                $aktif_count++;
            } else {
                $nonaktif_count++;
            }
        }
    }
    ?>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <!-- Quick Filter & Search Bar -->
        <div class="p-3 bg-white border-bottom d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-sm btn-dark rounded-pill px-3 filter-status-btn active" data-filter="all">
                    Semua <span id="count-all" class="badge bg-light text-dark rounded-pill ms-1"><?= $total_count ?></span>
                </button>
                <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3 filter-status-btn" data-filter="aktif">
                    <i class="bi bi-check-circle-fill me-1"></i> Aktif <span id="count-aktif" class="badge bg-success rounded-pill ms-1"><?= $aktif_count ?></span>
                </button>
                <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3 filter-status-btn" data-filter="nonaktif">
                    <i class="bi bi-x-circle-fill me-1"></i> Nonaktif <span id="count-nonaktif" class="badge bg-danger rounded-pill ms-1"><?= $nonaktif_count ?></span>
                </button>
            </div>
            <div class="d-flex align-items-center" style="max-width: 280px; width: 100%;">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light border-0 ps-3 rounded-start-pill"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" id="searchPengumuman" class="form-control bg-light border-0 py-2 rounded-end-pill" placeholder="Cari judul / isi...">
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tablePengumuman">
                    <thead class="bg-light">
                        <tr class="outfit text-muted small text-uppercase fw-bold">
                            <th class="ps-4 py-3" style="width: 50px;">No</th>
                            <th class="py-3" style="min-width: 200px;">Judul Pengumuman</th>
                            <th class="py-3" style="min-width: 220px;">Isi Singkat</th>
                            <th class="py-3" style="min-width: 120px;">Kategori</th>
                            <th class="py-3" style="min-width: 90px;">Target</th>
                            <th class="py-3 text-center" style="min-width: 170px;">Status</th>
                            <th class="py-3" style="min-width: 140px;">Tanggal</th>
                            <th class="py-3 pe-4 text-center" style="width: 110px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($pengumuman)): ?>
                            <tr id="empty-row">
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-journal-x display-1 opacity-25 d-block mb-3"></i>
                                    Belum ada pengumuman yang dibuat.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1;
                            foreach ($pengumuman as $p): ?>
                                <tr class="pengumuman-row" data-status="<?= htmlspecialchars($p['status'] ?? 'nonaktif') ?>" data-search="<?= strtolower(htmlspecialchars(($p['judul'] ?? '') . ' ' . strip_tags($p['isi'] ?? ''))) ?>">
                                    <td class="ps-4 fw-medium text-muted">
                                        <?= $no++ ?>
                                    </td>
                                    <td class="fw-bold text-dark">
                                        <?= htmlspecialchars($p['judul'] ?? '') ?>
                                    </td>
                                    <td>
                                        <div class="text-truncate" style="max-width: 240px;" title="<?= htmlspecialchars(strip_tags($p['isi'] ?? '')) ?>">
                                            <?= strip_tags($p['isi'] ?? '') ?>
                                        </div>
                                    </td>
                                    <td>
                                        <?php 
                                            $theme = [
                                                'keagamaan' => ['bg' => 'success', 'icon' => 'moon-stars-fill', 'label' => 'Keagamaan'],
                                                'akademik' => ['bg' => 'primary', 'icon' => 'book-half', 'label' => 'Akademik'],
                                                'kesiswa' => ['bg' => 'warning', 'icon' => 'journal-text', 'label' => 'Kesiswaan'],
                                                'sistem' => ['bg' => 'warning', 'icon' => 'gear-wide-connected', 'label' => 'Sistem', 'custom_color' => '#f97316'],
                                            ][$p['tipe'] ?? 'akademik'] ?? ['bg' => 'primary', 'icon' => 'megaphone-fill', 'label' => ucfirst($p['tipe'] ?? 'Umum')];
                                            $colorClass = isset($theme['custom_color']) ? '' : 'text-'.$theme['bg'];
                                            $bgColorClass = isset($theme['custom_color']) ? '' : 'bg-'.$theme['bg'].'-subtle';
                                            $inlineStyle = isset($theme['custom_color']) ? "background: {$theme['custom_color']}15; color: {$theme['custom_color']};" : "";
                                        ?>
                                        <span class="badge rounded-pill <?= $bgColorClass ?> <?= $colorClass ?> px-3 py-1" style="<?= $inlineStyle ?>">
                                            <i class="bi bi-<?= $theme['icon'] ?> me-1"></i> <?= $theme['label'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill bg-info-subtle text-info px-3 py-1">
                                            <?= strtoupper($p['target_level'] ?? 'SEMUA') ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <!-- Interactive Toggle Switch -->
                                        <div class="d-inline-flex align-items-center gap-2">
                                            <div class="form-check form-switch m-0" style="padding-left: 2.5em; min-height: 1.4rem;">
                                                <input class="form-check-input switch-pengumuman" 
                                                    type="checkbox" 
                                                    role="switch"
                                                    id="switch_<?= $p['id'] ?>"
                                                    data-id="<?= $p['id'] ?>"
                                                    data-judul="<?= htmlspecialchars($p['judul'] ?? '', ENT_QUOTES) ?>"
                                                    <?= (($p['status'] ?? '') === 'aktif') ? 'checked' : '' ?>
                                                    title="Klik untuk <?= (($p['status'] ?? '') === 'aktif') ? 'Nonaktifkan' : 'Aktifkan' ?>">
                                            </div>
                                            <span id="badge_status_<?= $p['id'] ?>" 
                                                class="badge rounded-pill status-badge <?= (($p['status'] ?? '') === 'aktif') ? 'bg-success-subtle text-success border border-success border-opacity-25' : 'bg-danger-subtle text-danger border border-danger border-opacity-25' ?> px-2.5 py-1">
                                                <i class="bi <?= (($p['status'] ?? '') === 'aktif') ? 'bi-check-circle-fill' : 'bi-x-circle-fill' ?> me-1"></i>
                                                <span class="status-text"><?= strtoupper($p['status'] ?? 'NONAKTIF') ?></span>
                                            </span>
                                        </div>
                                    </td>
                                    <td class="small text-muted">
                                        <?= !empty($p['created_at']) ? date('d M Y, H:i', strtotime($p['created_at'])) : '-' ?>
                                    </td>
                                    <td class="pe-4 text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="<?= base_url('pengumuman/edit/' . $p['id']) ?>"
                                                class="btn btn-sm btn-outline-primary rounded-pill px-3"
                                                title="Edit Pengumuman">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <button onclick="confirmHapus(<?= $p['id'] ?>)"
                                                class="btn btn-sm btn-outline-danger rounded-pill px-3"
                                                title="Hapus Pengumuman">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .form-switch .form-check-input {
        cursor: pointer;
        width: 2.7em;
        height: 1.35em;
        background-color: #cbd5e1;
        border-color: #94a3b8;
        transition: background-color 0.25s ease, border-color 0.25s ease, background-position 0.25s ease;
    }
    .form-switch .form-check-input:checked {
        background-color: #10b981;
        border-color: #10b981;
    }
    .form-switch .form-check-input:focus {
        border-color: #10b981;
        box-shadow: 0 0 0 0.2rem rgba(16, 185, 129, 0.25);
    }
    .status-badge {
        font-size: 0.72rem;
        letter-spacing: 0.4px;
        min-width: 82px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
    }
    .switch-loading {
        opacity: 0.5;
        pointer-events: none;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // SweetAlert Toast Mixin
    const StatusToast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 2200,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.onmouseenter = Swal.stopTimer;
            toast.onmouseleave = Swal.resumeTimer;
        }
    });

    $(document).ready(function() {
        // Toggle Status via AJAX
        $(document).on('change', '.switch-pengumuman', function() {
            const $switch = $(this);
            const id = $switch.data('id');
            const judul = $switch.data('judul');
            const isChecked = $switch.is(':checked');
            const newStatus = isChecked ? 'aktif' : 'nonaktif';
            const $badge = $('#badge_status_' + id);
            const $row = $switch.closest('tr');

            // Indicate loading
            $switch.addClass('switch-loading').prop('disabled', true);

            $.ajax({
                url: '<?= base_url('pengumuman/toggle_status') ?>',
                type: 'POST',
                data: {
                    id: id,
                    status: newStatus
                },
                dataType: 'json',
                success: function(res) {
                    $switch.removeClass('switch-loading').prop('disabled', false);
                    if (res && res.success) {
                        // Update Row data-status
                        $row.attr('data-status', res.new_status);

                        // Update Badge UI
                        if (res.new_status === 'aktif') {
                            $badge.removeClass('bg-danger-subtle text-danger border-danger')
                                  .addClass('bg-success-subtle text-success border-success');
                            $badge.find('i').removeClass('bi-x-circle-fill').addClass('bi-check-circle-fill');
                            $badge.find('.status-text').text('AKTIF');
                            $switch.attr('title', 'Klik untuk Nonaktifkan');
                        } else {
                            $badge.removeClass('bg-success-subtle text-success border-success')
                                  .addClass('bg-danger-subtle text-danger border-danger');
                            $badge.find('i').removeClass('bi-check-circle-fill').addClass('bi-x-circle-fill');
                            $badge.find('.status-text').text('NONAKTIF');
                            $switch.attr('title', 'Klik untuk Aktifkan');
                        }

                        // Recalculate counts
                        updateStatusCounts();

                        // Fire feedback toast
                        StatusToast.fire({
                            icon: 'success',
                            title: res.message || ('Pengumuman diubah menjadi ' + res.label)
                        });
                    } else {
                        // Revert switch on logical failure
                        $switch.prop('checked', !isChecked);
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: (res && res.message) ? res.message : 'Gagal memperbarui status pengumuman'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    $switch.removeClass('switch-loading').prop('disabled', false);
                    $switch.prop('checked', !isChecked);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error Koneksi',
                        text: 'Terjadi gangguan saat mengubah status pengumuman.'
                    });
                }
            });
        });

        // Quick Filter Tabs (Semua / Aktif / Nonaktif)
        $('.filter-status-btn').on('click', function() {
            $('.filter-status-btn').removeClass('active btn-dark btn-success btn-danger')
                                   .addClass('btn-outline-secondary');
            
            const filter = $(this).data('filter');
            if (filter === 'all') {
                $(this).removeClass('btn-outline-secondary').addClass('active btn-dark');
            } else if (filter === 'aktif') {
                $(this).removeClass('btn-outline-secondary').addClass('active btn-success');
            } else if (filter === 'nonaktif') {
                $(this).removeClass('btn-outline-secondary').addClass('active btn-danger');
            }

            applyFilters();
        });

        // Real-time Search Input
        $('#searchPengumuman').on('input', function() {
            applyFilters();
        });

        function applyFilters() {
            const activeFilter = $('.filter-status-btn.active').data('filter') || 'all';
            const searchTerm = ($('#searchPengumuman').val() || '').toLowerCase().trim();

            $('.pengumuman-row').each(function() {
                const rowStatus = $(this).attr('data-status') || '';
                const rowSearch = $(this).attr('data-search') || '';

                const matchesFilter = (activeFilter === 'all') || (rowStatus === activeFilter);
                const matchesSearch = !searchTerm || rowSearch.indexOf(searchTerm) !== -1;

                if (matchesFilter && matchesSearch) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        }

        function updateStatusCounts() {
            let total = 0;
            let aktif = 0;
            let nonaktif = 0;

            $('.pengumuman-row').each(function() {
                total++;
                const st = $(this).attr('data-status');
                if (st === 'aktif') aktif++;
                else nonaktif++;
            });

            $('#count-all').text(total);
            $('#count-aktif').text(aktif);
            $('#count-nonaktif').text(nonaktif);
        }
    });

    function confirmHapus(id) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Pengumuman yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#f43f5e',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '<?= base_url('pengumuman/hapus/') ?>' + id;
            }
        });
    }
</script>