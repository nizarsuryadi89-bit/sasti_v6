<div class="container-fluid py-4">
    <!-- Header with Breadcrumb-like back button -->
    <div class="mb-4 d-flex align-items-center justify-content-between">
        <div>
            <a href="<?= base_url('jurnal_ramadhan/rekap?rombel_id=' . $siswa['rombel_id']) ?>"
                class="btn btn-light rounded-pill px-4 mb-2">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
            </a>
            <h3 class="fw-bold mb-0">
                <?= $siswa['nama'] ?>
            </h3>
            <p class="text-muted">
                <?= $siswa['rombel_nama'] ?> |
                <?= $siswa['nim'] ?>
            </p>
        </div>
        <div class="d-flex gap-3">
            <div class="bg-white p-3 rounded-4 shadow-sm border text-center" style="min-width: 130px;">
                <h2 class="fw-bold mb-0 text-primary" id="totalScore">
                    <?php
                    $valid_grades = array_filter(array_column($jurnals, 'nilai'));
                    echo !empty($valid_grades) ? number_format(array_sum($valid_grades) / count($valid_grades), 1) : '-';
                    ?>
                </h2>
                <small class="text-uppercase fw-bold text-muted extra-small">Rerata Nilai</small>
            </div>
            <div class="bg-white p-3 rounded-4 shadow-sm border text-center" style="min-width: 180px;">
                <h2 class="fw-bold mb-0 text-success">
                    <span class="fs-6 fw-normal">Rp</span>
                    <?= number_format(array_sum(array_column($jurnals, 'infak')), 0, ',', '.') ?>
                </h2>
                <small class="text-uppercase fw-bold text-muted extra-small">Total Poe Ibu</small>
            </div>
        </div>
    </div>

    <!-- Timeline of Journals -->
    <div class="row">
        <div class="col-12">
            <?php if (empty($jurnals)): ?>
                <div class="text-center py-5 bg-white rounded-4 shadow-sm">
                    <i class="bi bi-journal-x display-1 opacity-25"></i>
                    <p class="mt-3 text-muted">Siswa belum mengisi jurnal sama sekali.</p>
                </div>
            <?php else: ?>
                <?php foreach ($jurnals as $j): ?>
                    <div class="card p-card border-0 shadow-sm rounded-4 mb-4 overflow-hidden journal-card"
                        data-id="<?= $j['id'] ?>">
                        <div class="card-body p-0">
                            <div class="row g-0">
                                <!-- Info Section -->
                                <div class="col-md-4 p-4 bg-light border-end">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div>
                                            <h5 class="fw-bold mb-0">
                                                <?= date('d M Y', strtotime($j['tanggal'])) ?>
                                            </h5>
                                            <small class="text-muted">ID: #
                                                <?= $j['id'] ?>
                                            </small>
                                        </div>
                                        <div id="status-badge-<?= $j['id'] ?>">
                                            <?php if ($j['is_approved']): ?>
                                                <span class="badge bg-success rounded-pill px-3 py-2"><i
                                                        class="bi bi-patch-check me-1"></i>Approved</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning text-dark rounded-pill px-3 py-2">Pending</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <p class="extra-small text-uppercase fw-bold text-muted mb-1">Aksi Ekologi</p>
                                        <div class="d-flex gap-2 flex-wrap">
                                            <?php if ($j['ekologi_menanam']): ?>
                                                <span
                                                    class="badge bg-success-subtle text-success border border-success-subtle px-2">Menanam</span>
                                            <?php endif; ?>
                                            <?php if ($j['ekologi_bersih_lingkungan']): ?>
                                                <span
                                                    class="badge bg-info-subtle text-info border border-info-subtle px-2">Bersih</span>
                                            <?php endif; ?>
                                            <?php if ($j['ekologi_hemat_energi']): ?>
                                                <span
                                                    class="badge bg-warning-subtle text-warning border border-warning-subtle px-2">Hemat</span>
                                            <?php endif; ?>
                                            <?php if (!$j['ekologi_menanam'] && !$j['ekologi_bersih_lingkungan'] && !$j['ekologi_hemat_energi']): ?>
                                                <span class="text-muted italic small">Tidak ada aksi ekologi</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <p class="extra-small text-uppercase fw-bold text-muted mb-1">Infak Poe Ibu</p>
                                        <div class="fw-bold text-primary fs-5">Rp
                                            <?= number_format($j['infak'], 0, ',', '.') ?>
                                        </div>
                                    </div>

                                    <!-- Photos -->
                                    <div class="row g-2 mt-2">
                                        <div class="col-6">
                                            <p class="extra-small text-muted mb-1">Foto Ekologi</p>
                                            <img src="<?= base_url('assets/uploads/jurnal/' . $j['foto_ekologi']) ?>"
                                                class="img-fluid rounded-3 shadow-sm cursor-zoom" alt="Foto Ekologi"
                                                onclick="showLightbox(this.src)">
                                        </div>
                                        <?php if ($j['foto_infak']): ?>
                                            <div class="col-6">
                                                <p class="extra-small text-muted mb-1">Foto Infak</p>
                                                <img src="<?= base_url('assets/uploads/jurnal/' . $j['foto_infak']) ?>"
                                                    class="img-fluid rounded-3 shadow-sm cursor-zoom" alt="Foto Infak"
                                                    onclick="showLightbox(this.src)">
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Review Section -->
                                <div class="col-md-8 p-4 d-flex flex-column">
                                    <div class="flex-grow-1">
                                        <h6 class="fw-bold text-dark mb-2"><i
                                                class="bi bi-chat-left-text me-2 text-primary"></i>Refleksi Siswa:</h6>
                                        <div class="p-3 bg-light rounded-4 italic border-start border-4 border-primary mb-4"
                                            style="font-size: 0.95rem;">
                                            "
                                            <?= nl2br(htmlspecialchars($j['refleksi_cageur'])) ?>"
                                        </div>

                                        <?php if ($j['link_sosmed']): ?>
                                            <div class="mb-4">
                                                <a href="<?= $j['link_sosmed'] ?>" target="_blank"
                                                    class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                                    <i class="bi bi-instagram me-1"></i> Lihat Postingan Sosmed
                                                </a>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Teacher Input Area -->
                                    <div class="teacher-input pt-4 border-top">
                                        <div class="row g-3">
                                            <div class="col-md-3">
                                                <label class="form-label small fw-bold text-muted">Nilai (0-100)</label>
                                                <input type="number"
                                                    class="form-control rounded-3 border-light shadow-sm input-nilai"
                                                    value="<?= $j['nilai'] ?>" placeholder="Score" min="0" max="100">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label small fw-bold text-muted">Catatan Guru
                                                    (Opsional)</label>
                                                <input type="text"
                                                    class="form-control rounded-3 border-light shadow-sm input-keterangan"
                                                    value="<?= $j['keterangan_guru'] ?>" placeholder="Feedback...">
                                            </div>
                                            <div class="col-md-3 d-flex align-items-end">
                                                <button class="btn btn-success w-100 py-2 rounded-3 fw-bold btn-approve"
                                                    onclick="submitApproval(<?= $j['id'] ?>, this)">
                                                    <i class="bi bi-check2-all me-1"></i> Approve
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Lightbox Modal -->
<div class="modal fade" id="lightboxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-body p-0 text-center position-relative">
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3 shadow"
                    data-bs-dismiss="modal"></button>
                <img src="" id="lightboxImg" class="img-fluid rounded-4 shadow-lg border border-white border-2">
            </div>
        </div>
    </div>
</div>

<script>
    function showLightbox(src) {
        const modal = new bootstrap.Modal(document.getElementById('lightboxModal'));
        document.getElementById('lightboxImg').src = src;
        modal.show();
    }

    function submitApproval(id, btn) {
        const card = document.querySelector(`.journal-card[data-id="${id}"]`);
        const nilai = card.querySelector('.input-nilai').value;
        const keterangan = card.querySelector('.input-keterangan').value;
        const statusBadge = document.getElementById(`status-badge-${id}`);

        if (!nilai || nilai < 0 || nilai > 100) {
            Swal.fire('Input Error', 'Silakan masukkan nilai 0-100', 'warning');
            return;
        }

        const originalText = btn.innerHTML;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>...';
        btn.disabled = true;

        $.ajax({
            url: '<?= base_url('jurnal_ramadhan/update_approval_ajax') ?>',
            type: 'POST',
            data: {
                id: id,
                nilai: nilai,
                keterangan: keterangan,
                is_approved: 1
            },
            dataType: 'JSON',
            success: function (response) {
                if (response.status) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Laporan telah disetujui.',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000
                    });

                    statusBadge.innerHTML = '<span class="badge bg-success rounded-pill px-3 py-2"><i class="bi bi-patch-check me-1"></i>Approved</span>';
                    btn.innerHTML = '<i class="bi bi-check2-all me-1"></i> Berhasil';
                    btn.classList.remove('btn-success');
                    btn.classList.add('btn-outline-success');
                } else {
                    Swal.fire('Error', response.message, 'error');
                    btn.innerHTML = originalText;
                }
            },
            error: function () {
                Swal.fire('Error', 'Gagal menghubungi server.', 'error');
                btn.innerHTML = originalText;
            },
            complete: function () {
                btn.disabled = false;
            }
        });
    }
</script>

<style>
    .cursor-zoom {
        cursor: zoom-in;
        transition: 0.2s;
    }

    .cursor-zoom:hover {
        transform: scale(1.05);
    }

    .extra-small {
        font-size: 0.7rem;
    }

    .italic {
        font-style: italic;
    }

    .journal-card {
        transition: 0.3s ease;
        border: 2px solid transparent !important;
    }

    .journal-card:hover {
        border-color: #10b981 !important;
        transform: translateX(5px);
    }
</style>