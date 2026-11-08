<style>
    .timeline-steps {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        margin-top: 30px;
    }
    .timeline-step {
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
        flex: 1;
        z-index: 1;
    }
    .timeline-step:not(:last-child):after {
        content: "";
        display: block;
        position: absolute;
        width: 100%;
        height: 4px;
        background-color: #e9ecef;
        top: 25px;
        left: 50%;
        z-index: -1;
    }
    .timeline-content {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background-color: #fff;
        border: 4px solid #e9ecef;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
    }
    .timeline-step.active .timeline-content {
        background-color: #4f46e5;
        border-color: #4f46e5;
        color: #fff;
        box-shadow: 0 0 0 5px rgba(79, 70, 229, 0.2);
    }
    .timeline-step.done .timeline-content {
        background-color: #10b981;
        border-color: #10b981;
        color: #fff;
    }
    .timeline-step.done:after {
        background-color: #10b981;
    }
    .step-text {
        font-size: 0.75rem;
        font-weight: 700;
        margin-top: 15px;
        text-transform: uppercase;
        color: #6c757d;
    }
    .active .step-text { color: #4f46e5; }
    .done .step-text { color: #10b981; }
</style>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">Detail & Timeline Konseling</h4>
        <a href="<?= base_url('ekonseling/kasus') ?>" class="btn btn-light rounded-pill px-4">Kembali</a>
    </div>

    <div class="row">
        <!-- Info Kasus -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Informasi Siswa</h5>
                    <div class="text-center mb-4">
                        <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                            <i class="bi bi-person fs-1 text-primary"></i>
                        </div>
                        <h6 class="fw-bold mb-1"><?= $kasus->nama ?></h6>
                        <p class="text-muted small"><?= $kasus->nim ?> • <?= $kasus->rombel_nama ?></p>
                    </div>
                    <hr>
                    <h6 class="fw-bold small text-uppercase text-muted">Kasus:</h6>
                    <p class="fw-bold"><?= $kasus->judul_kasus ?></p>
                    <h6 class="fw-bold small text-uppercase text-muted">Kategori:</h6>
                    <p><span class="badge bg-warning bg-opacity-10 text-dark"><?= $kasus->kategori ?></span></p>
                    <h6 class="fw-bold small text-uppercase text-muted">Deskripsi:</h6>
                    <p class="small text-muted"><?= $kasus->deskripsi ?></p>
                </div>
            </div>
            
            <button class="btn btn-primary w-100 rounded-pill py-3 fw-bold shadow" data-bs-toggle="modal" data-bs-target="#modalUpdate">
                <i class="bi bi-plus-circle me-2"></i> Update Tahapan Timeline
            </button>
        </div>

        <!-- Timeline Section -->
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Visualisasi Progress</h5>
                    <div class="timeline-steps">
                        <?php 
                        $stages = ['Teguran', 'SP1', 'SP2', 'SP3', 'Panggilan Orang Tua', 'Home Visit', 'Selesai'];
                        $current_idx = array_search($kasus->status_tahap, $stages);
                        
                        foreach($stages as $idx => $s): 
                            $class = '';
                            if($idx < $current_idx) $class = 'done';
                            elseif($idx == $current_idx) $class = 'active';
                        ?>
                        <div class="timeline-step <?= $class ?>">
                            <div class="timeline-content">
                                <?php if($idx < $current_idx): ?><i class="bi bi-check-lg"></i><?php else: ?><?= $idx + 1 ?><?php endif; ?>
                            </div>
                            <div class="step-text"><?= $s ?></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Log Aktivitas Penanganan</h5>
                    <div class="list-group list-group-flush">
                        <?php foreach($timeline as $t): ?>
                        <div class="list-group-item border-0 ps-0 mb-3">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="fw-bold text-primary mb-1"><?= $t->tahapan ?></h6>
                                <small class="text-muted fw-bold"><?= date('d M Y', strtotime($t->tanggal)) ?></small>
                            </div>
                            <p class="mb-1 text-muted small"><?= $t->keterangan ?></p>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Update -->
<div class="modal fade" id="modalUpdate" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Update Tahapan Konseling</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="formUpdate">
                    <input type="hidden" name="kasus_id" value="<?= $kasus->kasus_id ?>">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih Tahapan Baru</label>
                        <select name="tahapan" class="form-select" required>
                            <?php foreach($stages as $s): ?>
                                <option value="<?= $s ?>" <?= $s == $kasus->status_tahap ? 'selected' : '' ?>><?= $s ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Keterangan Aktivitas</label>
                        <textarea name="keterangan" class="form-control" rows="3" placeholder="Contoh: Orang tua hadir dan menyetujui surat perjanjian." required></textarea>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary rounded-pill py-2 fw-bold" id="btnSubmit">Simpan Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#formUpdate').on('submit', function(e) {
        e.preventDefault();
        const btn = $('#btnSubmit');
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...');

        $.ajax({
            url: '<?= base_url("ekonseling/update_tahap") ?>',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(res) {
                if(res.status == 'success') {
                    Swal.fire('Berhasil!', res.message, 'success').then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('Error!', res.message, 'error');
                    btn.prop('disabled', false).html('Simpan Update');
                }
            },
            error: function() {
                Swal.fire('Error!', 'Terjadi kesalahan sistem.', 'error');
                btn.prop('disabled', false).html('Simpan Update');
            }
        });
    });
});
</script>
