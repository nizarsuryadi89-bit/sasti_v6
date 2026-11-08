<div class="content-wrapper p-3 p-md-4">
    <!-- Breadcrumb & Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="<?= base_url('home') ?>" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('kelola_web') ?>" class="text-decoration-none">Manajemen Web</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Moderasi Komentar</li>
                </ol>
            </nav>
            <h3 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                <i class="bi bi-chat-left-quote-fill text-primary"></i> Moderasi & Kelola Komentar Berita
            </h3>
            <p class="text-muted small mb-0">Tinjau, setujui (approve), tolak, atau bersihkan komentar kiriman pengunjung website resmi.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= base_url('kelola_web/berita') ?>" class="btn btn-outline-secondary fw-bold rounded-pill px-3 btn-sm">
                <i class="bi bi-newspaper me-1"></i> Daftar Berita
            </a>
            <a href="<?= base_url('web/berita') ?>" target="_blank" class="btn btn-outline-primary fw-bold rounded-pill px-3 btn-sm">
                <i class="bi bi-box-arrow-up-right me-1"></i> Lihat Berita Web
            </a>
        </div>
    </div>

    <!-- Alert Success / Error -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm d-flex align-items-center mb-4" role="alert">
            <i class="bi bi-check-circle-fill fs-5 me-2"></i>
            <div><?= $this->session->flashdata('success') ?></div>
            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm d-flex align-items-center mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill fs-5 me-2"></i>
            <div><?= $this->session->flashdata('error') ?></div>
            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Filter Khusus Berita Terpilih jika ada -->
    <?php if (!empty($selected_berita)): ?>
        <div class="alert alert-info rounded-4 border-0 shadow-sm d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-filter-circle-fill fs-4 text-info"></i>
                <div>
                    <span class="small text-muted d-block">Menyaring komentar untuk berita:</span>
                    <strong class="text-dark"><?= htmlspecialchars($selected_berita->judul) ?></strong>
                </div>
            </div>
            <a href="<?= base_url('kelola_web/komentar') ?>" class="btn btn-sm btn-light rounded-pill px-3 fw-bold border">
                <i class="bi bi-x-circle me-1"></i> Tampilkan Semua Berita
            </a>
        </div>
    <?php endif; ?>

    <!-- Filter Tabs (Semua, Pending, Approved, Rejected) -->
    <?php
    $berita_param = !empty($berita_id) ? '&berita_id=' . $berita_id : '';
    ?>
    <div class="card border-0 rounded-4 shadow-sm mb-4">
        <div class="card-body p-3">
            <ul class="nav nav-pills gap-2 flex-wrap" id="statusTabs">
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-3 py-2 fw-bold <?= ($current_status == 'all' || empty($current_status)) ? 'active bg-primary' : 'text-secondary' ?>" 
                       href="<?= base_url('kelola_web/komentar?status=all' . $berita_param) ?>">
                        <i class="bi bi-collection me-1"></i> Semua
                        <span class="badge bg-light text-dark rounded-pill ms-1"><?= $count_all ?></span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-3 py-2 fw-bold <?= ($current_status == 'pending') ? 'active bg-warning text-dark' : 'text-secondary' ?>" 
                       href="<?= base_url('kelola_web/komentar?status=pending' . $berita_param) ?>">
                        <i class="bi bi-clock-history me-1"></i> Menunggu Persetujuan
                        <span class="badge <?= ($current_status == 'pending') ? 'bg-dark text-white' : 'bg-warning text-dark' ?> rounded-pill ms-1"><?= $count_pending ?></span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-3 py-2 fw-bold <?= ($current_status == 'approved') ? 'active bg-success' : 'text-secondary' ?>" 
                       href="<?= base_url('kelola_web/komentar?status=approved' . $berita_param) ?>">
                        <i class="bi bi-check2-circle me-1"></i> Disetujui
                        <span class="badge bg-light text-dark rounded-pill ms-1"><?= $count_approved ?></span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-3 py-2 fw-bold <?= ($current_status == 'rejected') ? 'active bg-secondary' : 'text-secondary' ?>" 
                       href="<?= base_url('kelola_web/komentar?status=rejected' . $berita_param) ?>">
                        <i class="bi bi-x-circle me-1"></i> Ditolak
                        <span class="badge bg-light text-dark rounded-pill ms-1"><?= $count_rejected ?></span>
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Main Table Card with Bulk Actions Form -->
    <div class="card border-0 rounded-4 shadow-sm p-4">
        <form action="<?= base_url('kelola_web/bulk_komentar') ?>" method="POST" id="formBulkKomentar">
            <!-- Bulk Action Bar -->
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">
                <div class="d-flex align-items-center gap-2">
                    <select name="bulk_action" id="bulk_action" class="form-select form-select-sm rounded-pill shadow-none" style="width: 220px;" required>
                        <option value="">-- Aksi Massal Terpilih --</option>
                        <option value="approve">✔ Setujui (Approve)</option>
                        <option value="reject">✖ Tolak (Reject)</option>
                        <option value="hapus">🗑 Hapus Permanen</option>
                    </select>
                    <button type="submit" class="btn btn-sm btn-primary rounded-pill px-3 fw-bold" onclick="return confirmBulkAction()">
                        Terapkan
                    </button>
                </div>
                <div class="small text-muted">
                    Menampilkan <strong><?= count($komentar_list) ?></strong> data komentar
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tableKomentar">
                    <thead class="table-light">
                        <tr class="small text-muted">
                            <th style="width: 40px;" class="text-center">
                                <input type="checkbox" class="form-check-input shadow-none" id="checkAll">
                            </th>
                            <th style="width: 220px;">Pengirim</th>
                            <th>Isi Komentar</th>
                            <th style="width: 220px;">Artikel Berita</th>
                            <th style="width: 130px;">Status</th>
                            <th class="text-end" style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($komentar_list)): ?>
                            <?php foreach ($komentar_list as $k): ?>
                                <tr>
                                    <td class="text-center">
                                        <input type="checkbox" name="komentar_ids[]" value="<?= $k->id ?>" class="form-check-input item-check shadow-none">
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="rounded-circle bg-primary bg-opacity-10 text-primary fw-bold d-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px; font-size: 0.95rem;">
                                                <?= strtoupper(substr($k->nama, 0, 1)) ?>
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark small mb-0"><?= htmlspecialchars($k->nama) ?></div>
                                                <div class="text-muted small" style="font-size: 0.75rem;">
                                                    <i class="bi bi-envelope me-1"></i><?= htmlspecialchars($k->email) ?>
                                                </div>
                                                <div class="text-muted" style="font-size: 0.7rem;">
                                                    <i class="bi bi-clock me-1"></i><?= date('d M Y, H:i', strtotime($k->created_at)) ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="p-2 rounded-3 bg-light border-0 small text-dark" style="line-height: 1.5; white-space: pre-wrap; max-width: 480px;"><?= nl2br(htmlspecialchars($k->isi)) ?></div>
                                        <?php if (!empty($k->ip_address)): ?>
                                            <div class="text-muted small mt-1" style="font-size: 0.7rem;">
                                                <i class="bi bi-geo-alt me-1"></i>IP: <?= htmlspecialchars($k->ip_address) ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($k->berita_judul)): ?>
                                            <a href="<?= base_url('web/berita_detail/' . $k->berita_slug) ?>" target="_blank" class="fw-semibold text-primary text-decoration-none small d-block mb-1" title="<?= htmlspecialchars($k->berita_judul) ?>">
                                                <?= htmlspecialchars(word_limiter($k->berita_judul, 8)) ?>
                                                <i class="bi bi-box-arrow-up-right ms-1" style="font-size: 0.7rem;"></i>
                                            </a>
                                            <a href="<?= base_url('kelola_web/komentar?berita_id=' . $k->berita_id) ?>" class="badge bg-light text-muted border text-decoration-none" style="font-size: 0.68rem;">
                                                <i class="bi bi-funnel me-1"></i>Filter Berita Ini
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted small italic">(Berita sudah dihapus)</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($k->status == 'pending'): ?>
                                            <span class="badge bg-warning text-dark rounded-pill px-2 py-1" style="font-size: 0.75rem;">
                                                <i class="bi bi-hourglass-split me-1"></i> Menunggu
                                            </span>
                                        <?php elseif ($k->status == 'approved'): ?>
                                            <span class="badge bg-success rounded-pill px-2 py-1" style="font-size: 0.75rem;">
                                                <i class="bi bi-check2-circle me-1"></i> Disetujui
                                            </span>
                                            <?php if (!empty($k->approved_by)): ?>
                                                <div class="text-muted mt-1" style="font-size: 0.68rem;">
                                                    Oleh: <?= htmlspecialchars($k->approved_by) ?>
                                                </div>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="badge bg-secondary rounded-pill px-2 py-1" style="font-size: 0.75rem;">
                                                <i class="bi bi-x-circle me-1"></i> Ditolak
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm">
                                            <?php if ($k->status != 'approved'): ?>
                                                <a href="<?= base_url('kelola_web/approve_komentar/' . $k->id) ?>" class="btn btn-outline-success" title="Setujui (Tampilkan di Web)">
                                                    <i class="bi bi-check-lg"></i>
                                                </a>
                                            <?php endif; ?>

                                            <?php if ($k->status != 'rejected'): ?>
                                                <a href="<?= base_url('kelola_web/reject_komentar/' . $k->id) ?>" class="btn btn-outline-warning" title="Tolak Komentar">
                                                    <i class="bi bi-x-lg"></i>
                                                </a>
                                            <?php endif; ?>

                                            <a href="<?= base_url('kelola_web/hapus_komentar/' . $k->id) ?>" class="btn btn-outline-danger" onclick="return confirm('Hapus permanen komentar ini?')" title="Hapus Permanen">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="bi bi-chat-square-dots fs-1 d-block mb-2 text-secondary opacity-50"></i>
                                        <p class="mb-0 fw-semibold">Tidak ada komentar dalam kategori ini.</p>
                                        <small>Komentar yang dikirimkan oleh pengunjung website akan tampil di sini untuk dimoderasi.</small>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkAll = document.getElementById('checkAll');
    const itemChecks = document.querySelectorAll('.item-check');

    if (checkAll) {
        checkAll.addEventListener('change', function() {
            itemChecks.forEach(cb => {
                cb.checked = checkAll.checked;
            });
        });
    }

    itemChecks.forEach(cb => {
        cb.addEventListener('change', function() {
            if (!this.checked && checkAll) {
                checkAll.checked = false;
            } else if (checkAll) {
                const allChecked = Array.from(itemChecks).every(c => c.checked);
                checkAll.checked = allChecked;
            }
        });
    });
});

function confirmBulkAction() {
    const action = document.getElementById('bulk_action').value;
    const checkedCount = document.querySelectorAll('.item-check:checked').length;

    if (!action) {
        Swal.fire({
            icon: 'warning',
            title: 'Pilih Aksi',
            text: 'Silakan pilih tindakan aksi massal terlebih dahulu.'
        });
        return false;
    }

    if (checkedCount === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'Pilih Data',
            text: 'Silakan centang minimal satu komentar yang ingin diproses.'
        });
        return false;
    }

    let textConfirm = '';
    if (action === 'approve') {
        textConfirm = `Apakah Anda yakin ingin MENYETUJUI (Approve) ${checkedCount} komentar terpilih agar tampil di website?`;
    } else if (action === 'reject') {
        textConfirm = `Apakah Anda yakin ingin MENOLAK ${checkedCount} komentar terpilih?`;
    } else if (action === 'hapus') {
        textConfirm = `PERINGATAN: Apakah Anda yakin ingin MENGHAPUS PERMANEN ${checkedCount} komentar terpilih?`;
    }

    return confirm(textConfirm);
}
</script>
