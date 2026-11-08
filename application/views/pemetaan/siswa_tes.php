<div class="content-wrapper">
    <div class="content-header pb-0">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-sm-6">
                    <h1 class="m-0 fw-bold text-dark"><?= $title ?></h1>
                </div>
                <div class="col-sm-6 text-end">
                    <div class="badge bg-danger fs-5 px-4 py-2 rounded-pill shadow-sm">
                        <i class="bi bi-clock-history me-2"></i>Sisa Waktu: <span id="timer">--:--</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="content mt-4">
        <div class="container-fluid">
            <?php if(isset($is_simulasi) && $is_simulasi): ?>
                <div class="alert alert-info text-center py-2 mb-4 fs-5 fw-bold shadow-sm">
                    <i class="bi bi-info-circle me-2"></i> MODE SIMULASI ADMIN
                </div>
            <?php endif; ?>
            
            <form action="<?= isset($is_simulasi) && $is_simulasi ? '#' : site_url('pemetaan/submit_tes') ?>" method="post" id="formTes">
                <div class="row justify-content-center">
                    <div class="col-md-10">
                        <?php if (empty($soal)): ?>
                            <div class="alert alert-warning">Belum ada soal yang tersedia. Silakan hubungi admin.</div>
                        <?php else: ?>
                            <?php $no=1; foreach($soal as $s): ?>
                                <div class="card p-card mb-4 border-0 shadow-sm">
                                    <div class="card-header bg-light border-0 py-3">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <h5 class="mb-0 fw-bold">Soal No. <?= $no++ ?></h5>
                                            <span class="badge bg-<?= $s->kategori == 'Literasi' ? 'info' : 'warning' ?>"><?= $s->kategori ?></span>
                                        </div>
                                    </div>
                                    <div class="card-body p-4 fs-5">
                                        <p class="mb-4"><?= nl2br(htmlspecialchars($s->pertanyaan)) ?></p>
                                        
                                        <div class="d-grid gap-3">
                                            <label class="btn btn-outline-primary text-start px-4 py-3 option-label rounded-3">
                                                <div class="d-flex align-items-center">
                                                    <input type="radio" name="jawaban[<?= $s->id_soal ?>]" value="A" class="form-check-input me-3 mt-0" style="transform: scale(1.3);">
                                                    <span><strong>A.</strong> <?= htmlspecialchars($s->opsi_a) ?></span>
                                                </div>
                                            </label>
                                            
                                            <label class="btn btn-outline-primary text-start px-4 py-3 option-label rounded-3">
                                                <div class="d-flex align-items-center">
                                                    <input type="radio" name="jawaban[<?= $s->id_soal ?>]" value="B" class="form-check-input me-3 mt-0" style="transform: scale(1.3);">
                                                    <span><strong>B.</strong> <?= htmlspecialchars($s->opsi_b) ?></span>
                                                </div>
                                            </label>
                                            
                                            <label class="btn btn-outline-primary text-start px-4 py-3 option-label rounded-3">
                                                <div class="d-flex align-items-center">
                                                    <input type="radio" name="jawaban[<?= $s->id_soal ?>]" value="C" class="form-check-input me-3 mt-0" style="transform: scale(1.3);">
                                                    <span><strong>C.</strong> <?= htmlspecialchars($s->opsi_c) ?></span>
                                                </div>
                                            </label>
                                            
                                            <label class="btn btn-outline-primary text-start px-4 py-3 option-label rounded-3">
                                                <div class="d-flex align-items-center">
                                                    <input type="radio" name="jawaban[<?= $s->id_soal ?>]" value="D" class="form-check-input me-3 mt-0" style="transform: scale(1.3);">
                                                    <span><strong>D.</strong> <?= htmlspecialchars($s->opsi_d) ?></span>
                                                </div>
                                            </label>
                                            
                                            <?php if(!empty(trim($s->opsi_e))): ?>
                                            <label class="btn btn-outline-primary text-start px-4 py-3 option-label rounded-3">
                                                <div class="d-flex align-items-center">
                                                    <input type="radio" name="jawaban[<?= $s->id_soal ?>]" value="E" class="form-check-input me-3 mt-0" style="transform: scale(1.3);">
                                                    <span><strong>E.</strong> <?= htmlspecialchars($s->opsi_e) ?></span>
                                                </div>
                                            </label>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        
                        <?php if (!empty($soal)): ?>
                            <div class="text-center mb-5 mt-4">
                                <button type="button" class="btn btn-success btn-lg px-5 py-3 rounded-pill shadow fw-bold" onclick="submitTes()">
                                    <i class="bi bi-check2-circle me-2"></i> Selesai & Kirim Jawaban
                                </button>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </form>
        </div>
    </section>
</div>

<style>
.option-label {
    border: 2px solid #e2e8f0;
    color: #475569;
    transition: all 0.2s ease;
}
.option-label:hover {
    background-color: var(--p-primary-soft);
    border-color: var(--p-primary-light);
}
.form-check-input:checked + span {
    font-weight: bold;
}
</style>

<script>
// Timer Logic
let timeInSecs = <?= $sisa_waktu > 0 ? $sisa_waktu : 0 ?>;
let ticker;

function startTimer() {
    ticker = setInterval(tick, 1000);
}

function tick() {
    let secs = timeInSecs;
    if (secs > 0) {
        timeInSecs--;
    } else {
        clearInterval(ticker);
        // Timeout
        Swal.fire({
            title: 'Waktu Habis!',
            text: 'Waktu pengerjaan tes Anda sudah habis. Jawaban akan disubmit secara otomatis.',
            icon: 'warning',
            allowOutsideClick: false,
            confirmButtonText: 'Oke'
        }).then(() => {
            document.getElementById("formTes").submit();
        });
        return;
    }

    let mins = Math.floor(secs / 60);
    secs %= 60;
    let pretty = (mins < 10 ? "0" : "") + mins + ":" + (secs < 10 ? "0" : "") + secs;
    document.getElementById("timer").innerHTML = pretty;
}

startTimer();

function submitTes() {
    <?php if(isset($is_simulasi) && $is_simulasi): ?>
    Swal.fire({
        title: 'Simulasi Selesai!',
        text: 'Ini adalah mode simulasi. Jawaban tidak akan disimpan ke database.',
        icon: 'info',
        confirmButtonText: 'Tutup Simulasi'
    }).then(() => {
        window.close();
    });
    return;
    <?php endif; ?>
    
    Swal.fire({
        title: 'Yakin Selesai?',
        text: 'Pastikan semua soal telah terjawab. Anda tidak bisa mengulangi tes ini.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Kirim',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById("formTes").submit();
        }
    });
}
</script>
