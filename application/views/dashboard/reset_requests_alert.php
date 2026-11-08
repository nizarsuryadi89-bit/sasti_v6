<?php if (isset($reset_requests) && count($reset_requests) > 0): ?>
    <div class="alert bg-warning-subtle border-warning-subtle shadow-sm rounded-4 mb-4 d-flex align-items-center justify-content-between p-3 reveal" style="animation-delay: 0.1s;">
        <div class="d-flex align-items-center gap-3">
            <div class="bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; flex-shrink: 0;">
                <i class="bi bi-key-fill fs-5"></i>
            </div>
            <div>
                <h6 class="fw-bold text-dark mb-0">Pengajuan Reset Password</h6>
                <p class="text-muted small mb-0">Ada <strong><?= count($reset_requests) ?></strong> pengajuan reset password yang menunggu persetujuan.</p>
            </div>
        </div>
        <button class="btn btn-warning rounded-pill fw-bold px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalResetRequests">
            Lihat Daftar <i class="bi bi-arrow-right ms-1"></i>
        </button>
    </div>

    <!-- Modal Daftar Reset Requests -->
    <div class="modal fade" id="modalResetRequests" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header bg-warning border-0 p-4">
                    <h5 class="modal-title fw-bold text-dark mb-0"><i class="bi bi-key-fill me-2"></i> Daftar Pengajuan Reset Password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-muted small text-uppercase">
                                <tr>
                                    <th class="ps-4">Pemohon</th>
                                    <th>Kategori / Kelas</th>
                                    <th>Waktu Pengajuan</th>
                                    <th class="text-center pe-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($reset_requests as $req): 
                                    $nama_display = !empty($req->nama_siswa) 
                                        ? $req->nama_siswa 
                                        : (!empty($req->guru_namalengkap) ? $req->guru_namalengkap : 'Akun Staff / Pengguna');
                                    $is_guru_req = !empty($req->guru_namalengkap);
                                    $is_siswa_req = !empty($req->nama_siswa);
                                ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-bold text-dark"><?= htmlspecialchars($nama_display) ?></div>
                                            <div class="small text-muted d-flex align-items-center gap-1 mt-0.5">
                                                <?php if ($is_siswa_req): ?>
                                                    <span class="badge bg-primary bg-opacity-10 text-primary" style="font-size:0.65rem;">Siswa</span>
                                                    <span>NIS: <?= htmlspecialchars($req->username) ?></span>
                                                <?php elseif ($is_guru_req): ?>
                                                    <span class="badge bg-warning bg-opacity-15 text-dark fw-bold" style="font-size:0.65rem;">Guru</span>
                                                    <span>NIP: <?= htmlspecialchars($req->username) ?></span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary bg-opacity-10 text-secondary" style="font-size:0.65rem;">Staff</span>
                                                    <span>User: <?= htmlspecialchars($req->username) ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td>
                                            <?php if (!empty($req->rombel_nama)): ?>
                                                <span class="badge bg-light text-dark border"><?= htmlspecialchars($req->rombel_nama) ?></span>
                                            <?php elseif ($is_guru_req): ?>
                                                <span class="badge bg-warning bg-opacity-10 text-warning-emphasis border border-warning-subtle">Tenaga Pendidik</span>
                                            <?php else: ?>
                                                <span class="badge bg-light text-muted border">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <small class="text-muted"><i class="bi bi-clock me-1"></i><?= date('d/m/Y H:i', strtotime($req->created_at)) ?></small>
                                        </td>
                                        <td class="text-center pe-4">
                                            <div class="d-flex gap-2 justify-content-center">
                                                <a href="<?= site_url('auth/approve_reset_request/' . $req->id) ?>" class="btn btn-sm btn-success rounded-pill fw-bold px-3 shadow-sm" onclick="return confirm('Yakin ingin mereset password akun <?= htmlspecialchars(addslashes($nama_display)) ?> menjadi default (patasteratas)?')">
                                                    <i class="bi bi-check-circle me-1"></i> Setujui
                                                </a>
                                                <a href="<?= site_url('auth/reject_reset_request/' . $req->id) ?>" class="btn btn-sm btn-outline-danger rounded-pill fw-bold px-3" onclick="return confirm('Tolak pengajuan reset password ini?')">
                                                    <i class="bi bi-x-circle me-1"></i> Tolak
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
