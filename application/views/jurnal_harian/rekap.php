<div class="container-fluid py-4 px-3 px-md-4">
    <!-- Header Section -->
    <?php ob_start(); ?>
    <div class="d-flex gap-2 flex-wrap justify-content-end">
        <a href="<?= base_url('jurnal_harian/rekap_harian?rombel_id=' . $selected_rombel) ?>" class="btn btn-light btn-sm fw-bold rounded-pill px-3 text-dark">
            <i class="bi bi-grid-3x3 me-1"></i> Grid Harian
        </a>
        <a href="<?= base_url('jurnal_harian/sertifikat_masal/' . $selected_rombel) ?>" target="_blank" class="btn btn-success btn-sm fw-bold rounded-pill px-3 text-white">
            <i class="bi bi-printer me-1"></i> Cetak Sertifikat Masal
        </a>
    </div>
    <?php $actions = ob_get_clean(); ?>
    <?php $this->load->view('components/header', [
        'title' => 'Rekapitulasi Jurnal Harian Siswa',
        'subtitle' => 'Verifikasi, berikan nilai, dan pantau pengisian 7 Kebiasaan Anak Hebat per rombel.',
        'actions' => $actions
    ]); ?>

    <!-- Filter Card -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <form action="<?= base_url('jurnal_harian/rekap') ?>" method="GET" class="row g-3 align-items-end">
                <div class="col-12 col-md-4">
                    <label class="form-label fw-bold text-dark">Pilih Kelas (Rombel)</label>
                    <select name="rombel_id" class="form-select rounded-3">
                        <?php if ($is_admin): ?>
                            <option value="all" <?= $selected_rombel == 'all' ? 'selected' : '' ?>>-- Semua Kelas --</option>
                        <?php endif; ?>
                        <?php foreach ($rombel_list as $r): ?>
                            <option value="<?= $r['rombel_id'] ?>" <?= $selected_rombel == $r['rombel_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($r['rombel_nama']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label fw-bold text-dark">Status Pengisian</label>
                    <select name="status_isi" class="form-select rounded-3">
                        <option value="">Semua Status</option>
                        <option value="sudah" <?= $selected_status == 'sudah' ? 'selected' : '' ?>>Sudah Mengisi</option>
                        <option value="belum" <?= $selected_status == 'belum' ? 'selected' : '' ?>>Belum Mengisi</option>
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <button type="submit" class="btn btn-primary rounded-pill w-100 fw-bold">
                        <i class="bi bi-search me-1"></i> Tampilkan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Student Table Card -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0 text-dark">Daftar Rekap Siswa</h5>
            <button id="btnBulkApprove" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-bold" onclick="bulkApprove()">
                <i class="bi bi-check-all me-1"></i> Bulk Approve Terpilih
            </button>
        </div>
        <div class="card-body p-0">
            <?php if (empty($students)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-info-circle text-muted display-1 opacity-25"></i>
                    <p class="text-muted fw-bold mt-3">Tidak ada data siswa ditemukan.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width:40px;">
                                    <input type="checkbox" id="checkAll" class="form-check-input" onclick="toggleCheckAll(this)">
                                </th>
                                <th>NISN / NIM</th>
                                <th>Nama Siswa</th>
                                <th>Kelas</th>
                                <th>Total Jurnal</th>
                                <th>Total Poin Kebiasaan</th>
                                <th>Pending Review</th>
                                <th class="text-end pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($students as $s): ?>
                                <tr>
                                    <td class="ps-4">
                                        <input type="checkbox" class="form-check-input student-check" value="<?= $s['nim'] ?>">
                                    </td>
                                    <td class="fw-semibold text-secondary"><?= htmlspecialchars($s['nim']) ?></td>
                                    <td class="fw-bold text-dark"><?= htmlspecialchars($s['nama']) ?></td>
                                    <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($s['rombel_nama']) ?></span></td>
                                    <td>
                                        <span class="badge bg-primary bg-opacity-10 text-primary fw-bold px-3 py-2">
                                            <?= $s['total_isi'] ?> Hari
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-success bg-opacity-10 text-success fw-bold px-3 py-2">
                                            <?= $s['total_kebiasaan'] ?> Centang
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($s['pending_approval'] > 0): ?>
                                            <span class="badge bg-warning text-dark px-3 py-1">
                                                <i class="bi bi-exclamation-circle me-1"></i> <?= $s['pending_approval'] ?> Pending
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-light text-muted border px-3 py-1">Tervalidasi</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end pe-4">
                                        <a href="<?= base_url('jurnal_harian/rekap_siswa/' . $s['nim']) ?>" class="btn btn-sm btn-outline-primary rounded-pill me-1">
                                            <i class="bi bi-eye me-1"></i> Review
                                        </a>
                                        <a href="<?= base_url('jurnal_harian/sertifikat/' . $s['nim']) ?>" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill">
                                            <i class="bi bi-printer"></i>
                                        </a>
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

<script>
    function toggleCheckAll(source) {
        document.querySelectorAll('.student-check').forEach(cb => cb.checked = source.checked);
    }

    function bulkApprove() {
        const selected = Array.from(document.querySelectorAll('.student-check:checked')).map(cb => cb.value);
        if (selected.length === 0) {
            Swal.fire({ icon: 'warning', title: 'Pilih Siswa', text: 'Pilih minimal satu siswa untuk diapprove.' });
            return;
        }

        Swal.fire({
            title: 'Setujui Jurnal Terpilih?',
            text: `Apakah Anda yakin ingin menyetujui seluruh jurnal dari ${selected.length} siswa terpilih?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#10b981',
            confirmButtonText: 'Ya, Setujui'
        }).then(result => {
            if (result.isConfirmed) {
                fetch('<?= base_url('jurnal_harian/approve_bulk_ajax') ?>', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                    body: new URLSearchParams({'nims[]': selected})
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
        });
    }
</script>
