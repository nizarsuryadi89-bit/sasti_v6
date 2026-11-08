<div class="container-fluid py-4 px-3 px-md-4">
    <!-- Header -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <a href="<?= base_url('jurnal_harian/rekap?rombel_id=' . $siswa['rombel_id']) ?>" class="btn btn-outline-secondary rounded-pill px-4 fw-bold">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Rekap
        </a>
        <h4 class="fw-bold text-dark mb-0">Review Jurnal Siswa</h4>
        <a href="<?= base_url('jurnal_harian/sertifikat/' . $siswa['nim']) ?>" target="_blank" class="btn btn-outline-primary rounded-pill px-4 fw-bold">
            <i class="bi bi-printer me-1"></i> Cetak Sertifikat
        </a>
    </div>

    <!-- Info Student Card -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div class="d-flex align-items-center">
                <div class="p-3 bg-primary bg-opacity-10 text-primary rounded-circle me-3">
                    <i class="bi bi-person-fill fs-2"></i>
                </div>
                <div>
                    <h4 class="fw-bold mb-1 text-dark"><?= htmlspecialchars($siswa['nama']) ?></h4>
                    <span class="badge bg-light text-dark border me-2">NIM/NISN: <?= htmlspecialchars($siswa['nim']) ?></span>
                    <span class="badge bg-primary rounded-pill"><?= htmlspecialchars($siswa['rombel_nama']) ?></span>
                </div>
            </div>
            <div class="text-end">
                <span class="d-block text-muted small fw-semibold">Total Pengisian</span>
                <h3 class="fw-bold text-success mb-0"><?= count($jurnals) ?> Hari</h3>
            </div>
        </div>
    </div>

    <!-- List Jurnal entries -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-0 py-3">
            <h5 class="fw-bold mb-0 text-dark">Daftar Pengisian Jurnal Harian</h5>
        </div>
        <div class="card-body p-0">
            <?php if (empty($jurnals)): ?>
                <div class="text-center py-5">
                    <p class="text-muted fw-bold">Siswa ini belum pernah mengisi jurnal harian.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Tanggal</th>
                                <th>Checklist 7 Kebiasaan</th>
                                <th>Catatan Refleksi</th>
                                <th>Nilai & Status</th>
                                <th class="text-end pe-4">Aksi Verifikasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($jurnals as $j): ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold text-dark"><?= date('d M Y', strtotime($j['tanggal'])) ?></div>
                                        <small class="text-muted"><?= date('l', strtotime($j['tanggal'])) ?></small>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <?php for ($i = 1; $i <= 7; $i++): ?>
                                                <span class="badge rounded-circle p-2 <?= $j['kebiasaan_' . $i] ? 'bg-success' : 'bg-light text-muted border' ?>" title="Kebiasaan <?= $i ?>">
                                                    <?= $i ?>
                                                </span>
                                            <?php endfor; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <small class="text-secondary d-block" style="max-width: 250px;">
                                            <?= !empty($j['catatan_refleksi']) ? htmlspecialchars(substr($j['catatan_refleksi'], 0, 80)) . '...' : '-' ?>
                                        </small>
                                    </td>
                                    <td>
                                        <?php if ($j['is_approved']): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill px-3">
                                                Nilai: <?= $j['nilai'] ?: 100 ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-warning bg-opacity-10 text-warning border border-warning rounded-pill px-3">
                                                Pending Review
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end pe-4">
                                        <button class="btn btn-sm btn-primary rounded-pill px-3" onclick="openApprovalModal(<?= htmlspecialchars(json_encode($j)) ?>)">
                                            <i class="bi bi-pencil-square me-1"></i> Nilai
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal Approval -->
<div class="modal fade" id="modalApproval" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Verifikasi & Penilaian Guru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <input type="hidden" id="modalJurnalId">
                <div class="mb-3">
                    <label class="form-label fw-bold">Status Persetujuan</label>
                    <select id="modalIsApproved" class="form-select rounded-3">
                        <option value="1">Setujui (Approved)</option>
                        <option value="0">Tolak / Pending</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Nilai (0 - 100)</label>
                    <input type="number" id="modalNilai" class="form-control rounded-3" value="100" min="0" max="100">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Catatan Guru / Apresiasi</label>
                    <textarea id="modalKeterangan" class="form-control rounded-3" rows="3" placeholder="Contoh: Hebat! Pertahankan kebiasaan bangun pagi & berolahraga ya!"></textarea>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary rounded-pill px-4 fw-bold" onclick="saveApproval()">Simpan Penilaian</button>
            </div>
        </div>
    </div>
</div>

<script>
    function openApprovalModal(jurnal) {
        document.getElementById('modalJurnalId').value = jurnal.id;
        document.getElementById('modalIsApproved').value = jurnal.is_approved ? 1 : 1;
        document.getElementById('modalNilai').value = jurnal.nilai || 100;
        document.getElementById('modalKeterangan').value = jurnal.keterangan_guru || '';
        new bootstrap.Modal(document.getElementById('modalApproval')).show();
    }

    function saveApproval() {
        const id = document.getElementById('modalJurnalId').value;
        const is_approved = document.getElementById('modalIsApproved').value;
        const nilai = document.getElementById('modalNilai').value;
        const keterangan = document.getElementById('modalKeterangan').value;

        fetch('<?= base_url('jurnal_harian/update_approval_ajax') ?>', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: new URLSearchParams({id, is_approved, nilai, keterangan})
        })
        .then(r => r.json())
        .then(res => {
            if (res.status) {
                Swal.fire('Berhasil!', res.message, 'success').then(() => location.reload());
            } else {
                Swal.fire('Gagal!', res.message, 'error');
            }
        });
    }
</script>
