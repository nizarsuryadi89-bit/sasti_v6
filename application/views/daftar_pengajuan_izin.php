<div class="container mt-4 mb-5">
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="mb-3">
                <i class="bi bi-list-check me-2"></i>Input Izin, Dispen, dll
                <?php if (isset($is_admin) && $is_admin): ?>
                    <span class="badge bg-primary ms-2">Mode Administrator</span>
                <?php endif; ?>
            </h4>
        </div>
    </div>

    <!-- Filter Status -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="btn-group" role="group">
                        <?php 
                            $count_pending = 0;
                            $count_approved = 0;
                            $count_rejected = 0;
                            foreach ($pengajuan as $kelas => $groups) {
                                foreach ($groups as $group) {
                                    $first = $group['items'][0];
                                    if ($first->status_approval == 'pending') $count_pending++;
                                    elseif ($first->status_approval == 'approved') $count_approved++;
                                    elseif ($first->status_approval == 'rejected') $count_rejected++;
                                }
                            }
                        ?>
                        <?php $nim_param = !empty($nim_filter) ? '&nim=' . urlencode($nim_filter) : ''; ?>
                        <a href="<?= site_url('surat/daftar_pengajuan?status=pending' . $nim_param) ?>" 
                           class="btn btn-<?= $status_filter == 'pending' ? 'warning' : 'outline-warning' ?>">
                            <i class="bi bi-clock me-1"></i>Menunggu (<?= $count_pending ?>)
                        </a>
                        <a href="<?= site_url('surat/daftar_pengajuan?status=approved' . $nim_param) ?>" 
                           class="btn btn-<?= $status_filter == 'approved' ? 'success' : 'outline-success' ?>">
                            <i class="bi bi-check-circle me-1"></i>Disetujui (<?= $count_approved ?>)
                        </a>
                        <a href="<?= site_url('surat/daftar_pengajuan?status=rejected' . $nim_param) ?>" 
                           class="btn btn-<?= $status_filter == 'rejected' ? 'danger' : 'outline-danger' ?>">
                            <i class="bi bi-x-circle me-1"></i>Ditolak (<?= $count_rejected ?>)
                        </a>
                        <a href="<?= site_url('surat/daftar_pengajuan?status=all' . $nim_param) ?>" 
                           class="btn btn-<?= $status_filter == 'all' ? 'primary' : 'outline-primary' ?>">
                            <i class="bi bi-list-ul me-1"></i>Semua
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Pengajuan -->
    <div class="row">
        <div class="col-12">
            <?php if (!empty($pengajuan)): ?>
                <?php foreach ($pengajuan as $kelas => $groups): ?>
                    <div class="mb-4">
                        <h5 class="mb-3 text-primary border-bottom pb-2">
                            <i class="bi bi-bookmark-fill me-2"></i>Kelas: <?= htmlspecialchars($kelas) ?>
                        </h5>
                    <?php foreach ($groups as $group_key => $group): ?>
                        <?php 
                            $first_item = $group['items'][0];
                            $status = $first_item->status_approval;
                            $is_batch = $group['is_batch'];
                            $count = count($group['items']);
                        ?>
                    <div class="card border-0 shadow-sm mb-3 border-start border-<?= 
                        $status == 'approved' ? 'success' : 
                        ($status == 'rejected' ? 'danger' : 'warning') 
                    ?> border-4">
                        <div class="card-body">
                            <?php if ($is_batch): ?>
                                <!-- Batch Pengajuan Multiple Siswa -->
                                <div class="mb-3">
                                    <span class="badge bg-info">
                                        <i class="bi bi-people me-1"></i>Pengajuan untuk <?= $count ?> siswa
                                    </span>
                                </div>
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <p class="mb-1">
                                            <i class="bi bi-calendar-event me-1"></i>
                                            <strong>Tanggal:</strong> <?= date('d M Y', strtotime($first_item->tanggal_absen)) ?>
                                        </p>
                                        <p class="mb-1">
                                            <i class="bi bi-info-circle me-1"></i>
                                            <strong>Keterangan:</strong> 
                                            <?= $first_item->keterangan_absen == 'i' ? 'Izin' : 
                                                ($first_item->keterangan_absen == 's' ? 'Sakit' : 'Keluar') ?>
                                        </p>
                                        <p class="mb-2">
                                            <i class="bi bi-chat-left-text me-1"></i>
                                            <strong>Alasan:</strong> <?= htmlspecialchars($first_item->alasan) ?>
                                        </p>
                                        <div class="mb-2">
                                            <strong>Daftar Siswa:</strong>
                                            <ul class="mb-0 mt-2 list-unstyled">
                                                <?php foreach ($group['items'] as $item): ?>
                                                    <li class="d-flex align-items-center mb-2">
                                                        <?php
                                                        $foto_path = 'assets/foto_siswa/' . $item->foto;
                                                        $has_foto = !empty($item->foto) && file_exists(FCPATH . $foto_path);
                                                        if ($has_foto):
                                                        ?>
                                                            <img src="<?= base_url($foto_path) ?>" class="rounded-circle me-2 shadow-sm" style="width: 32px; height: 32px; object-fit: cover;" alt="Foto">
                                                        <?php else: 
                                                            $words = explode(' ', trim($item->nama));
                                                            $initials = strtoupper(substr($words[0], 0, 1)) . (count($words) > 1 ? strtoupper(substr($words[1], 0, 1)) : '');
                                                            $colors = ['bg-primary', 'bg-success', 'bg-danger', 'bg-warning', 'bg-info', 'bg-secondary'];
                                                            $color_class = $colors[strlen($item->nama) % count($colors)];
                                                        ?>
                                                            <div class="rounded-circle me-2 shadow-sm d-flex align-items-center justify-content-center <?= $color_class ?> text-white" style="width: 32px; height: 32px; font-size: 14px; font-weight: bold;">
                                                                <?= $initials ?>
                                                            </div>
                                                        <?php endif; ?>
                                                        <div>
                                                            <?= htmlspecialchars($item->nama) ?> 
                                                            <small class="text-muted">(<?= htmlspecialchars($item->nim) ?>) - <?= htmlspecialchars($item->rombel_nama ?? '-') ?></small>
                                                        </div>
                                                    </li>
                                                <?php endforeach; ?>
                                            </ul>
                                        </div>
                                        <?php if ($status == 'rejected' && !empty($first_item->alasan_reject)): ?>
                                            <div class="alert alert-danger p-2 mt-2 mb-0">
                                                <small><strong>Alasan ditolak:</strong> <?= htmlspecialchars($first_item->alasan_reject) ?></small>
                                            </div>
                                        <?php endif; ?>
                                        <?php if ($status != 'pending' && !empty($first_item->nama_approver)): ?>
                                            <p class="text-muted small mb-0 mt-2">
                                                <i class="bi bi-person-check me-1"></i>
                                                Diproses oleh: 
                                                <strong class="<?= $first_item->level_approver == 'administrator' ? 'text-primary' : '' ?>">
                                                    <?= htmlspecialchars($first_item->nama_approver) ?>
                                                </strong>
                                                <?php if ($first_item->level_approver == 'administrator'): ?>
                                                    <span class="badge bg-primary ms-1">Admin</span>
                                                <?php endif; ?>
                                                <br>
                                                <small>(<?= date('d M Y H:i', strtotime($first_item->tanggal_approval)) ?>)</small>
                                            </p>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-md-4 text-end">
                                        <?php if ($status == 'pending'): ?>
                                            <div class="mb-2">
                                                <span class="badge bg-warning text-dark">
                                                    <i class="bi bi-clock me-1"></i>Menunggu Approval
                                                </span>
                                            </div>
                                            <div class="d-grid gap-2">
                                                <button class="btn btn-success btn-sm" onclick="prosesApproval(<?= $first_item->id ?>, 'approve')">
                                                    <i class="bi bi-check-circle me-1"></i>Setujui Semua (<?= $count ?>)
                                                </button>
                                                <button class="btn btn-danger btn-sm" onclick="prosesApproval(<?= $first_item->id ?>, 'reject')">
                                                    <i class="bi bi-x-circle me-1"></i>Tolak Semua
                                                </button>
                                            </div>
                                        <?php elseif ($status == 'approved'): ?>
                                            <div class="mb-2">
                                                <span class="badge bg-success">
                                                    <i class="bi bi-check-circle me-1"></i>Disetujui
                                                </span>
                                            </div>
                                            <div class="d-grid">
                                                <a href="<?= site_url('surat/cetak_surat_izin_pengajuan_batch/' . urlencode($first_item->batch_id)) ?>" 
                                                   target="_blank" 
                                                   class="btn btn-success btn-sm">
                                                    <i class="bi bi-printer me-1"></i>Cetak Surat Izin (<?= $count ?> siswa)
                                                </a>
                                            </div>
                                        <?php else: ?>
                                            <span class="badge bg-danger">
                                                <i class="bi bi-x-circle me-1"></i>Ditolak
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php else: ?>
                                <!-- Pengajuan Single Siswa -->
                                <?php $p = $first_item; ?>
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <div class="d-flex align-items-start mb-2">
                                            <div class="me-3 text-center">
                                                <?php
                                                $foto_path = 'assets/foto_siswa/' . $p->foto;
                                                $has_foto = !empty($p->foto) && file_exists(FCPATH . $foto_path);
                                                if ($has_foto):
                                                ?>
                                                    <img src="<?= base_url($foto_path) ?>" class="rounded-circle shadow-sm mb-2" style="width: 55px; height: 55px; object-fit: cover;" alt="Foto">
                                                <?php else: 
                                                    $words = explode(' ', trim($p->nama));
                                                    $initials = strtoupper(substr($words[0], 0, 1)) . (count($words) > 1 ? strtoupper(substr($words[1], 0, 1)) : '');
                                                    $colors = ['bg-primary', 'bg-success', 'bg-danger', 'bg-warning', 'bg-info', 'bg-secondary'];
                                                    $color_class = $colors[strlen($p->nama) % count($colors)];
                                                ?>
                                                    <div class="rounded-circle shadow-sm mb-2 d-flex align-items-center justify-content-center <?= $color_class ?> text-white mx-auto" style="width: 55px; height: 55px; font-size: 20px; font-weight: bold;">
                                                        <?= $initials ?>
                                                    </div>
                                                <?php endif; ?>
                                                <span class="badge bg-<?= 
                                                    $p->jenis_izin == 'dispen' ? 'info' : 
                                                    ($p->jenis_izin == 'sakit' ? 'danger' : 'warning') 
                                                ?> text-capitalize d-block" style="font-size: 0.85rem;">
                                                    <?= htmlspecialchars($p->jenis_izin ?? '-') ?>
                                                </span>
                                            </div>
                                            <div>
                                                <h5 class="mb-1"><?= htmlspecialchars($p->nama ?? '-') ?></h5>
                                                <p class="text-muted mb-1 small">
                                                    NIM: <?= htmlspecialchars($p->nim ?? '-') ?> | 
                                                    Kelas: <?= htmlspecialchars($p->rombel_nama ?? '-') ?>
                                                </p>
                                                <p class="mb-1">
                                                    <i class="bi bi-calendar-event me-1"></i>
                                                    <strong>Tanggal:</strong> <?= date('d M Y', strtotime($p->tanggal_absen)) ?>
                                                </p>
                                                <p class="mb-1">
                                                    <i class="bi bi-info-circle me-1"></i>
                                                    <strong>Keterangan:</strong> 
                                                    <?= $p->keterangan_absen == 'i' ? 'Izin' : 
                                                        ($p->keterangan_absen == 's' ? 'Sakit' : 'Keluar') ?>
                                                </p>
                                                <p class="mb-0">
                                                    <i class="bi bi-chat-left-text me-1"></i>
                                                    <strong>Alasan:</strong> <?= htmlspecialchars($p->alasan) ?>
                                                </p>
                                                <?php if ($p->status_approval == 'rejected' && !empty($p->alasan_reject)): ?>
                                                    <div class="alert alert-danger p-2 mt-2 mb-0">
                                                        <small><strong>Alasan ditolak:</strong> <?= htmlspecialchars($p->alasan_reject) ?></small>
                                                    </div>
                                                <?php endif; ?>
                                                <?php if ($p->status_approval != 'pending' && !empty($p->nama_approver)): ?>
                                                    <p class="text-muted small mb-0 mt-2">
                                                        <i class="bi bi-person-check me-1"></i>
                                                        Diproses oleh: 
                                                        <strong class="<?= $p->level_approver == 'administrator' ? 'text-primary' : '' ?>">
                                                            <?= htmlspecialchars($p->nama_approver) ?>
                                                        </strong>
                                                        <?php if ($p->level_approver == 'administrator'): ?>
                                                            <span class="badge bg-primary ms-1">Admin</span>
                                                        <?php endif; ?>
                                                        <br>
                                                        <small>(<?= date('d M Y H:i', strtotime($p->tanggal_approval)) ?>)</small>
                                                    </p>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 text-end">
                                        <?php if ($p->status_approval == 'pending'): ?>
                                            <div class="mb-2">
                                                <span class="badge bg-warning text-dark">
                                                    <i class="bi bi-clock me-1"></i>Menunggu Approval
                                                </span>
                                            </div>
                                            <div class="d-grid gap-2">
                                                <button class="btn btn-success btn-sm" onclick="prosesApproval(<?= $p->id ?>, 'approve')">
                                                    <i class="bi bi-check-circle me-1"></i>Setujui
                                                </button>
                                                <button class="btn btn-danger btn-sm" onclick="prosesApproval(<?= $p->id ?>, 'reject')">
                                                    <i class="bi bi-x-circle me-1"></i>Tolak
                                                </button>
                                            </div>
                                        <?php elseif ($p->status_approval == 'approved'): ?>
                                            <div class="mb-2">
                                                <span class="badge bg-success">
                                                    <i class="bi bi-check-circle me-1"></i>Disetujui
                                                </span>
                                            </div>
                                            <div class="d-grid">
                                                <a href="<?= site_url('surat/cetak_surat_izin_pengajuan/' . $p->id) ?>" 
                                                   target="_blank" 
                                                   class="btn btn-success btn-sm">
                                                    <i class="bi bi-printer me-1"></i>Cetak Surat Izin
                                                </a>
                                            </div>
                                        <?php else: ?>
                                            <span class="badge bg-danger">
                                                <i class="bi bi-x-circle me-1"></i>Ditolak
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                    <h5>Tidak ada data pengajuan</h5>
                    <p>Belum ada pengajuan izin yang masuk saat ini.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal Reject -->
<div class="modal fade" id="modalReject" tabindex="-1" aria-labelledby="modalRejectLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="modalRejectLabel">
                    <i class="bi bi-x-circle me-2"></i>Tolak Pengajuan
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formReject">
                    <input type="hidden" name="id" id="reject_id">
                    <input type="hidden" name="action" value="reject">
                    <div class="mb-3">
                        <label for="alasan_reject" class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="alasan_reject" id="alasan_reject" rows="3" required placeholder="Jelaskan alasan penolakan pengajuan"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" onclick="submitReject()">Tolak Pengajuan</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
let currentId = null;

function prosesApproval(id, action) {
    currentId = id;
    
    if (action == 'approve') {
        Swal.fire({
            title: 'Setujui pengajuan?',
            text: 'Pengajuan ini akan disetujui',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Setujui',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                submitApproval(id, 'approve');
            }
        });
    } else {
        // Show reject modal
        document.getElementById('reject_id').value = id;
        const modal = new bootstrap.Modal(document.getElementById('modalReject'));
        modal.show();
    }
}

function submitReject() {
    const form = document.getElementById('formReject');
    const formData = new FormData(form);
    
    if (!formData.get('alasan_reject').trim()) {
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'Alasan penolakan harus diisi'
        });
        return;
    }
    
    submitApproval(formData.get('id'), 'reject', formData.get('alasan_reject'));
}

function submitApproval(id, action, alasanReject = '') {
    const formData = new FormData();
    formData.append('id', id);
    formData.append('action', action);
    if (alasanReject) {
        formData.append('alasan_reject', alasanReject);
    }
    
    Swal.fire({
        title: 'Memproses...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    fetch('<?= site_url('surat/proses_approval') ?>', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: data.message,
                confirmButtonText: 'OK'
            }).then(() => {
                location.reload();
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: data.message,
                confirmButtonText: 'OK'
            });
        }
    })
    .catch(error => {
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'Terjadi kesalahan saat memproses approval',
            confirmButtonText: 'OK'
        });
    });
}
</script>

