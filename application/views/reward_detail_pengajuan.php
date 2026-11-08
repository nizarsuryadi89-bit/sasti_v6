<div class="container-fluid px-3 px-md-4 py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h2 class="mb-1 fw-bold">
                        <i class="bi bi-file-earmark-text me-2"></i>
                        Detail Pengajuan Reward
                    </h2>
                </div>
                <div>
                    <a href="javascript:history.back()" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Detail Pengajuan -->
    <div class="row">
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-info-circle me-2"></i>
                        Informasi Pengajuan
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Nama Siswa:</strong>
                        </div>
                        <div class="col-md-8">
                            <?= html_escape($pengajuan->nama_siswa) ?>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>NIM:</strong>
                        </div>
                        <div class="col-md-8">
                            <?= html_escape($pengajuan->nim) ?>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Kelas:</strong>
                        </div>
                        <div class="col-md-8">
                            <?= html_escape($pengajuan->rombel_nama ?? '-') ?>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Jenis Reward:</strong>
                        </div>
                        <div class="col-md-8">
                            <span class="badge bg-primary fs-6">
                                <?= html_escape($pengajuan->reward_nama) ?> 
                                (<?= number_format($pengajuan->reward_point) ?> poin)
                            </span>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Tanggal Prestasi:</strong>
                        </div>
                        <div class="col-md-8">
                            <?= date('d M Y', strtotime($pengajuan->tanggal_prestasi)) ?>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Deskripsi Prestasi:</strong>
                        </div>
                        <div class="col-md-8">
                            <div class="border rounded p-3 bg-light">
                                <?= nl2br(html_escape($pengajuan->deskripsi_prestasi)) ?>
                            </div>
                        </div>
                    </div>
                    <?php if (!empty($pengajuan->bukti)): ?>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Bukti Prestasi:</strong>
                        </div>
                        <div class="col-md-8">
                            <a href="<?= base_url('assets/bukti_reward/' . $pengajuan->bukti) ?>" 
                               target="_blank" 
                               class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-file-earmark-image me-1"></i> Lihat Bukti
                            </a>
                        </div>
                    </div>
                    <?php endif; ?>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Tanggal Pengajuan:</strong>
                        </div>
                        <div class="col-md-8">
                            <?= date('d M Y H:i:s', strtotime($pengajuan->tanggal_pengajuan)) ?>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Status:</strong>
                        </div>
                        <div class="col-md-8">
                            <?php if ($pengajuan->status == 'pending'): ?>
                                <span class="badge bg-warning text-dark fs-6">
                                    <i class="bi bi-clock me-1"></i>Menunggu Approval
                                </span>
                            <?php elseif ($pengajuan->status == 'approved'): ?>
                                <span class="badge bg-success fs-6">
                                    <i class="bi bi-check-circle me-1"></i>Disetujui
                                </span>
                                <?php if ($pengajuan->tanggal_approve): ?>
                                    <br><small class="text-muted mt-2 d-block">
                                        Disetujui pada: <?= date('d M Y H:i:s', strtotime($pengajuan->tanggal_approve)) ?>
                                    </small>
                                <?php endif; ?>
                                <?php if ($pengajuan->nama_guru): ?>
                                    <br><small class="text-muted">
                                        Oleh: <?= html_escape($pengajuan->nama_guru) ?>
                                    </small>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="badge bg-danger fs-6">
                                    <i class="bi bi-x-circle me-1"></i>Ditolak
                                </span>
                                <?php if ($pengajuan->tanggal_approve): ?>
                                    <br><small class="text-muted mt-2 d-block">
                                        Ditolak pada: <?= date('d M Y H:i:s', strtotime($pengajuan->tanggal_approve)) ?>
                                    </small>
                                <?php endif; ?>
                                <?php if ($pengajuan->nama_guru): ?>
                                    <br><small class="text-muted">
                                        Oleh: <?= html_escape($pengajuan->nama_guru) ?>
                                    </small>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php if ($pengajuan->status == 'rejected' && !empty($pengajuan->alasan_reject)): ?>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Alasan Penolakan:</strong>
                        </div>
                        <div class="col-md-8">
                            <div class="alert alert-danger mb-0">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                <?= nl2br(html_escape($pengajuan->alasan_reject)) ?>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Aksi untuk Guru -->
        <?php if (($this->session->userdata('level') == 'administrator' || $this->session->userdata('level') == 'guru') && $pengajuan->status == 'pending'): ?>
        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm border-primary">
                <div class="card-header bg-primary bg-opacity-10 border-0">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-check-circle me-2"></i>
                        Aksi Approval
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button type="button" 
                                class="btn btn-success btn-lg" 
                                onclick="approvePengajuan(<?= $pengajuan->id ?>, '<?= html_escape($pengajuan->nama_siswa) ?>', '<?= html_escape($pengajuan->reward_nama) ?>')">
                            <i class="bi bi-check-circle me-2"></i>
                            Setujui Pengajuan
                        </button>
                        <button type="button" 
                                class="btn btn-danger btn-lg" 
                                onclick="rejectPengajuan(<?= $pengajuan->id ?>, '<?= html_escape($pengajuan->nama_siswa) ?>', '<?= html_escape($pengajuan->reward_nama) ?>')">
                            <i class="bi bi-x-circle me-2"></i>
                            Tolak Pengajuan
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Approve pengajuan
    function approvePengajuan(id, nama_siswa, reward_nama) {
        Swal.fire({
            title: 'Setujui Pengajuan?',
            html: `Yakin ingin menyetujui pengajuan reward dari <strong>${nama_siswa}</strong> untuk <strong>${reward_nama}</strong>?<br><br>
                   <small class="text-muted">Reward akan langsung ditambahkan ke data reward siswa.</small>`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#198754',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Setujui',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '<?= base_url('reward/approve_pengajuan/') ?>' + id;
            }
        });
    }

    // Reject pengajuan
    function rejectPengajuan(id, nama_siswa, reward_nama) {
        Swal.fire({
            title: 'Tolak Pengajuan?',
            html: `Yakin ingin menolak pengajuan reward dari <strong>${nama_siswa}</strong> untuk <strong>${reward_nama}</strong>?`,
            icon: 'warning',
            input: 'textarea',
            inputPlaceholder: 'Masukkan alasan penolakan...',
            inputAttributes: {
                'aria-label': 'Alasan penolakan'
            },
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Tolak',
            cancelButtonText: 'Batal',
            inputValidator: (value) => {
                if (!value) {
                    return 'Alasan penolakan harus diisi!';
                }
            }
        }).then((result) => {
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
    }
</script>

