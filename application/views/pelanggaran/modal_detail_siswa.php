<div class="modal-header bg-light">
    <h5 class="modal-title fw-bold" id="detailModalLabel">
        <i class="bi bi-person-lines-fill me-2 text-primary"></i> Detail Rekap Poin
    </h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body p-0">
    <div class="bg-primary bg-opacity-10 p-4 border-bottom border-primary border-opacity-25 text-center">
        <h4 class="fw-bold text-dark mb-1"><?= htmlspecialchars($siswa->nama) ?></h4>
        <div class="text-muted mb-2">NIM: <?= htmlspecialchars($siswa->nim) ?> &nbsp;&bull;&nbsp; Kelas: <?= htmlspecialchars($siswa->rombel_nama) ?></div>
        
        <?php 
            $total_p = 0;
            foreach ($pelanggaran as $p) $total_p += (int)$p->pelanggaran_point;
            
            $total_r = 0;
            foreach ($reward as $r) $total_r += (int)$r->reward_point;
        ?>
        <div class="d-flex justify-content-center gap-3 mt-3">
            <div class="badge bg-danger bg-opacity-10 border border-danger text-danger px-3 py-2 fs-6 rounded-pill">
                <i class="bi bi-exclamation-octagon-fill me-1"></i> Pelanggaran: <?= $total_p ?>
            </div>
            <div class="badge bg-success bg-opacity-10 border border-success text-success px-3 py-2 fs-6 rounded-pill">
                <i class="bi bi-trophy-fill me-1"></i> Reward: <?= $total_r ?>
            </div>
        </div>
    </div>

    <div class="p-4">
        <!-- Nav tabs -->
        <ul class="nav nav-pills nav-fill mb-4" id="detailTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active rounded-pill fw-bold" id="pelanggaran-detail-tab" data-bs-toggle="tab" data-bs-target="#pelanggaran-detail" type="button" role="tab" aria-controls="pelanggaran-detail" aria-selected="true">
                    Riwayat Pelanggaran
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link rounded-pill fw-bold" id="reward-detail-tab" data-bs-toggle="tab" data-bs-target="#reward-detail" type="button" role="tab" aria-controls="reward-detail" aria-selected="false">
                    Riwayat Reward
                </button>
            </li>
        </ul>

        <!-- Tab panes -->
        <div class="tab-content" id="detailTabContent">
            <!-- PELANGGARAN TAB -->
            <div class="tab-pane fade show active" id="pelanggaran-detail" role="tabpanel" aria-labelledby="pelanggaran-detail-tab">
                <?php if (empty($pelanggaran)): ?>
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-shield-check fs-1 opacity-50 mb-2 d-block"></i>
                        Tidak ada riwayat pelanggaran tercatat.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Pelanggaran</th>
                                    <th class="text-center">Poin</th>
                                    <th>Pencatat</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pelanggaran as $p): ?>
                                    <tr>
                                        <td class="text-nowrap text-muted"><small><?= date('d M Y', strtotime($p->pelanggaran_tgl)) ?></small></td>
                                        <td>
                                            <div class="fw-bold text-dark"><?= htmlspecialchars($p->pelanggaran_nama) ?></div>
                                            <?php if (!empty($p->keterangan)): ?>
                                                <small class="text-muted"><?= htmlspecialchars($p->keterangan) ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center"><span class="badge bg-danger rounded-pill"><?= $p->pelanggaran_point ?></span></td>
                                        <td class="text-muted"><small><?= htmlspecialchars($p->guru_nip) ?></small></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- REWARD TAB -->
            <div class="tab-pane fade" id="reward-detail" role="tabpanel" aria-labelledby="reward-detail-tab">
                <?php if (empty($reward)): ?>
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-award fs-1 opacity-50 mb-2 d-block"></i>
                        Tidak ada riwayat reward tercatat.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Reward</th>
                                    <th class="text-center">Poin</th>
                                    <th>Pencatat</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($reward as $r): ?>
                                    <tr>
                                        <td class="text-nowrap text-muted"><small><?= date('d M Y', strtotime($r->reward_tgl)) ?></small></td>
                                        <td>
                                            <div class="fw-bold text-dark"><?= htmlspecialchars($r->reward_nama) ?></div>
                                            <?php if (!empty($r->keterangan)): ?>
                                                <small class="text-muted"><?= htmlspecialchars($r->keterangan) ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center"><span class="badge bg-success rounded-pill"><?= $r->reward_point ?></span></td>
                                        <td class="text-muted"><small><?= htmlspecialchars($r->guru_nip) ?></small></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<div class="modal-footer bg-light">
    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
</div>
