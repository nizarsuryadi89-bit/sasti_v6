<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CBT - <?= htmlspecialchars($kuis->judul) ?></title>
    <link rel="icon" href="<?= base_url('assets/logo_patas.png') ?>" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f1f5f9;
            color: #1e293b;
            min-height: 100vh;
        }
        .cbt-topbar {
            background: #002366;
            color: #ffffff;
            padding: 14px 20px;
            position: sticky;
            top: 0;
            z-index: 1020;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
        }
        .timer-badge {
            background: rgba(255, 255, 255, 0.15);
            border: 1.5px solid rgba(255, 255, 255, 0.3);
            border-radius: 50px;
            padding: 6px 18px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 1.15rem;
            font-weight: 700;
            letter-spacing: 1px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .timer-warning {
            background: #dc2626 !important;
            border-color: #ef4444 !important;
            animation: pulse 1s infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }
        .soal-card {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            padding: 28px;
            margin-bottom: 24px;
            min-height: 480px;
        }
        .soal-item {
            display: none;
        }
        .soal-item.active {
            display: block;
            animation: fadeIn 0.25s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .opsi-label {
            display: flex;
            align-items: center;
            padding: 14px 18px;
            border-radius: 14px;
            border: 2px solid #e2e8f0;
            margin-bottom: 12px;
            cursor: pointer;
            transition: all 0.2s ease;
            background: #ffffff;
            font-weight: 600;
            font-size: 0.95rem;
        }
        .opsi-label:hover {
            border-color: #002366;
            background: #f8fafc;
        }
        input[type="radio"]:checked + .opsi-label,
        input[type="checkbox"]:checked + .opsi-label {
            border-color: #002366;
            background: #002366;
            color: #ffffff;
            box-shadow: 0 6px 15px rgba(0, 35, 102, 0.25);
        }
        .opsi-circle {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #f1f5f9;
            color: #002366;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 0.85rem;
            margin-right: 14px;
            flex-shrink: 0;
            transition: all 0.2s ease;
        }
        input[type="radio"]:checked + .opsi-label .opsi-circle,
        input[type="checkbox"]:checked + .opsi-label .opsi-circle {
            background: #ffffff;
            color: #002366;
        }
        .btn-nav-number {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1.5px solid #cbd5e1;
            background: #ffffff;
            color: #475569;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .btn-nav-number:hover {
            border-color: #002366;
            color: #002366;
        }
        .btn-nav-number.active {
            border-color: #002366;
            outline: 2px solid #002366;
            outline-offset: 2px;
        }
        .btn-nav-number.answered {
            background: #10b981;
            border-color: #10b981;
            color: #ffffff;
        }
        .btn-nav-number.ragu {
            background: #f59e0b;
            border-color: #f59e0b;
            color: #ffffff;
        }
        .autosave-indicator {
            font-size: 0.75rem;
            color: rgba(255, 255, 255, 0.75);
        }
    </style>
</head>
<body>

<!-- TOPBAR -->
<header class="cbt-topbar">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-3">
            <img src="<?= base_url('assets/logo_patas.png') ?>" alt="Logo SMAN 4" style="height: 38px;">
            <div>
                <h6 class="fw-bold text-white mb-0 text-truncate" style="max-width: 280px;"><?= htmlspecialchars($kuis->judul) ?></h6>
                <small class="text-white-50"><?= htmlspecialchars($peserta->nomor_peserta) ?> &bull; <?= htmlspecialchars($peserta->nama_lengkap) ?></small>
            </div>
        </div>

        <div class="d-flex align-items-center gap-3">
            <div class="autosave-indicator d-none d-md-block" id="saveStatus">
                <i class="bi bi-cloud-check text-success fs-6 me-1"></i> Tersimpan
            </div>
            <div class="timer-badge" id="timerBadge">
                <i class="bi bi-clock-history"></i>
                <span id="countdownTimer">--:--:--</span>
            </div>
        </div>
    </div>
</header>

<main class="container-fluid py-4">
    <div class="row g-4">
        <!-- AREA UTAMA SOAL -->
        <div class="col-lg-8 col-xl-9">
            <form id="formKuis" action="<?= base_url('kuis_umum/submit_kuis') ?>" method="POST">
                <input type="hidden" name="kuis_id" value="<?= $kuis->id ?>">

                <div class="soal-card">
                    <?php 
                    $saved_jawaban = json_decode((string) ($hasil->jawaban_json ?? '[]'), true) ?: [];
                    $total_soal = count($soal);
                    $i = 1;
                    foreach ($soal as $s): 
                        $saved_for_soal = $saved_jawaban[$s->id] ?? null;
                    ?>
                        <div class="soal-item <?= ($i === 1) ? 'active' : '' ?>" id="soal_item_<?= $i ?>" data-soal-id="<?= $s->id ?>">
                            <!-- Header Nomor & Bobot -->
                            <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-primary rounded-pill px-3 py-2 fw-bold" style="font-size: 0.9rem;">
                                        Soal No. <?= $i ?> / <?= $total_soal ?>
                                    </span>
                                    <span class="badge bg-light text-secondary border rounded-pill small">
                                        <?= ucfirst(str_replace('_', ' ', $s->tipe_soal ?: 'Pilihan Ganda')) ?>
                                    </span>
                                </div>
                                <span class="badge bg-light text-dark rounded-pill border small">
                                    Bobot: <?= $s->bobot ?? 1 ?> pt
                                </span>
                            </div>

                            <!-- Teks Pertanyaan -->
                            <div class="fs-6 fw-semibold text-dark mb-4" style="line-height: 1.7;">
                                <?= $s->pertanyaan ?>
                            </div>

                            <!-- Gambar Soal Jika Ada -->
                            <?php if (!empty($s->foto)): ?>
                                <div class="mb-4 text-center">
                                    <img src="<?= base_url('assets/kuis/' . $s->foto) ?>" alt="Gambar Soal" class="img-fluid rounded-4 shadow-sm" style="max-height: 320px;">
                                </div>
                            <?php endif; ?>

                            <!-- Opsi Pilihan Ganda -->
                            <?php if ($s->tipe_soal == 'pilihan_ganda' || empty($s->tipe_soal)): ?>
                                <div class="row g-2">
                                    <?php 
                                    $opsi_list = [];
                                    foreach (['A', 'B', 'C', 'D', 'E'] as $o) {
                                        $field = 'opsi_' . strtolower($o);
                                        if (!empty($s->$field)) {
                                            $opsi_list[] = ['key' => $o, 'text' => $s->$field];
                                        }
                                    }
                                    if (!empty($kuis->random_opsi)) {
                                        shuffle($opsi_list);
                                    }
                                    $letters = ['A', 'B', 'C', 'D', 'E'];
                                    foreach ($opsi_list as $idx => $opt):
                                        $real_key = $opt['key'];
                                        $visual_letter = $letters[$idx];
                                    ?>
                                        <div class="col-12">
                                            <input type="radio" 
                                                   name="jawaban[<?= $s->id ?>]" 
                                                   value="<?= $real_key ?>" 
                                                   id="opt_<?= $s->id ?>_<?= $real_key ?>" 
                                                   class="opsi-input d-none" 
                                                   data-number="<?= $i ?>"
                                                   <?= ($saved_for_soal == $real_key) ? 'checked' : '' ?>>
                                            <label class="opsi-label" for="opt_<?= $s->id ?>_<?= $real_key ?>">
                                                <div class="opsi-circle"><?= $visual_letter ?></div>
                                                <span class="flex-grow-1"><?= htmlspecialchars($opt['text']) ?></span>
                                            </label>
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                            <!-- Opsi Ceklis (Multi Choice) -->
                            <?php elseif ($s->tipe_soal == 'ceklis'): ?>
                                <div class="row g-2">
                                    <?php 
                                    foreach (['A', 'B', 'C', 'D', 'E'] as $o):
                                        $field = 'opsi_' . strtolower($o);
                                        if (empty($s->$field)) continue;
                                    ?>
                                        <div class="col-12">
                                            <input type="checkbox" 
                                                   name="jawaban[<?= $s->id ?>][]" 
                                                   value="<?= $o ?>" 
                                                   id="opt_<?= $s->id ?>_<?= $o ?>" 
                                                   class="opsi-input d-none" 
                                                   data-number="<?= $i ?>"
                                                   <?= (is_array($saved_for_soal) && in_array($o, $saved_for_soal)) ? 'checked' : '' ?>>
                                            <label class="opsi-label" for="opt_<?= $s->id ?>_<?= $o ?>">
                                                <div class="opsi-circle"><?= $o ?></div>
                                                <span class="flex-grow-1"><?= htmlspecialchars($s->$field) ?></span>
                                            </label>
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                            <!-- Opsi Benar / Salah -->
                            <?php elseif ($s->tipe_soal == 'benar_salah'): ?>
                                <div class="row g-3">
                                    <div class="col-6">
                                        <input type="radio" name="jawaban[<?= $s->id ?>]" value="A" id="opt_<?= $s->id ?>_A" class="opsi-input d-none" data-number="<?= $i ?>" <?= $saved_for_soal == 'A' ? 'checked' : '' ?>>
                                        <label class="opsi-label text-center justify-content-center" for="opt_<?= $s->id ?>_A">
                                            <i class="bi bi-check-circle-fill text-success fs-5 me-2"></i> BENAR
                                        </label>
                                    </div>
                                    <div class="col-6">
                                        <input type="radio" name="jawaban[<?= $s->id ?>]" value="B" id="opt_<?= $s->id ?>_B" class="opsi-input d-none" data-number="<?= $i ?>" <?= $saved_for_soal == 'B' ? 'checked' : '' ?>>
                                        <label class="opsi-label text-center justify-content-center" for="opt_<?= $s->id ?>_B">
                                            <i class="bi bi-x-circle-fill text-danger fs-5 me-2"></i> SALAH
                                        </label>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php 
                        $i++;
                    endforeach; 
                    ?>
                </div>

                <!-- Navigasi Bawah (Sebelumnya, Ragu-ragu, Selanjutnya) -->
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <button type="button" class="btn btn-secondary rounded-pill px-4 fw-bold" id="btnPrev" onclick="navigateSoal(-1)">
                        <i class="bi bi-arrow-left me-1"></i> Soal Sebelumnya
                    </button>

                    <div class="form-check form-switch m-0">
                        <input class="form-check-input" type="checkbox" id="chkRagu" onchange="toggleRagu()">
                        <label class="form-check-label small fw-bold text-dark cursor-pointer" for="chkRagu">
                            <i class="bi bi-flag-fill text-warning me-1"></i> Ragu-Ragu
                        </label>
                    </div>

                    <button type="button" class="btn btn-primary rounded-pill px-4 fw-bold" id="btnNext" onclick="navigateSoal(1)">
                        Soal Berikutnya <i class="bi bi-arrow-right ms-1"></i>
                    </button>
                </div>
            </form>
        </div>

        <!-- PALET NOMOR SOAL & SUBMIT -->
        <div class="col-lg-4 col-xl-3">
            <div class="card border-0 rounded-4 shadow-sm p-4 sticky-top" style="top: 80px;">
                <h6 class="fw-bold text-dark mb-3 d-flex align-items-center gap-2">
                    <i class="bi bi-grid-3x3-gap-fill text-primary"></i> Palet Nomor Soal
                </h6>

                <!-- Petunjuk Warna -->
                <div class="d-flex gap-3 mb-3 small" style="font-size: 0.75rem;">
                    <span class="d-flex align-items-center gap-1"><span class="badge bg-success p-1 rounded-circle"></span> Dijawab</span>
                    <span class="d-flex align-items-center gap-1"><span class="badge bg-warning p-1 rounded-circle"></span> Ragu-ragu</span>
                    <span class="d-flex align-items-center gap-1"><span class="badge bg-light border p-1 rounded-circle"></span> Belum</span>
                </div>

                <!-- Grid Tombol Nomor -->
                <div class="d-flex flex-wrap gap-2 mb-4" id="paletNomor">
                    <?php for ($n = 1; $n <= $total_soal; $n++): ?>
                        <button type="button" class="btn-nav-number <?= ($n === 1) ? 'active' : '' ?>" id="btnNav_<?= $n ?>" onclick="goToSoal(<?= $n ?>)">
                            <?= $n ?>
                        </button>
                    <?php endfor; ?>
                </div>

                <!-- Tombol Selesai Ujian -->
                <button type="button" class="btn btn-success w-100 py-3 rounded-4 fw-bold shadow-sm d-flex align-items-center justify-content-center gap-2" onclick="confirmSubmit()">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>Selesai & Kumpulkan</span>
                </button>
            </div>
        </div>
    </div>
</main>

<script>
let currentSoal = 1;
const totalSoal = <?= $total_soal ?>;
let remainingSeconds = <?= (int)$remaining_seconds ?>;
const raguSet = new Set();

// Inisialisasi status jawaban saat awal dimuat
document.addEventListener('DOMContentLoaded', function() {
    updateAllPaletStatus();
    updateNavigationButtons();
    startTimer();

    // Event listener untuk auto-save pada setiap klik pilihan
    document.querySelectorAll('.opsi-input').forEach(input => {
        input.addEventListener('change', function() {
            const no = this.getAttribute('data-number');
            markAnswered(no);
            triggerAutosave();
        });
    });
});

function goToSoal(number) {
    if (number < 1 || number > totalSoal) return;
    
    document.querySelectorAll('.soal-item').forEach(el => el.classList.remove('active'));
    document.querySelectorAll('.btn-nav-number').forEach(el => el.classList.remove('active'));

    const targetItem = document.getElementById('soal_item_' + number);
    const targetNav = document.getElementById('btnNav_' + number);

    if (targetItem) targetItem.classList.add('active');
    if (targetNav) targetNav.classList.add('active');

    currentSoal = number;
    document.getElementById('chkRagu').checked = raguSet.has(currentSoal);
    updateNavigationButtons();
}

function navigateSoal(step) {
    goToSoal(currentSoal + step);
}

function updateNavigationButtons() {
    const btnPrev = document.getElementById('btnPrev');
    const btnNext = document.getElementById('btnNext');

    btnPrev.disabled = (currentSoal === 1);
    btnNext.disabled = (currentSoal === totalSoal);
}

function toggleRagu() {
    const isChecked = document.getElementById('chkRagu').checked;
    const btn = document.getElementById('btnNav_' + currentSoal);

    if (isChecked) {
        raguSet.add(currentSoal);
        if (btn) {
            btn.classList.add('ragu');
            btn.classList.remove('answered');
        }
    } else {
        raguSet.delete(currentSoal);
        if (btn) {
            btn.classList.remove('ragu');
            // Cek apakah ada jawaban terisi
            const item = document.getElementById('soal_item_' + currentSoal);
            const hasChecked = item && item.querySelector('.opsi-input:checked');
            if (hasChecked) {
                btn.classList.add('answered');
            }
        }
    }
}

function markAnswered(number) {
    const btn = document.getElementById('btnNav_' + number);
    if (!btn) return;

    if (!raguSet.has(parseInt(number))) {
        btn.classList.add('answered');
    }
}

function updateAllPaletStatus() {
    for (let n = 1; n <= totalSoal; n++) {
        const item = document.getElementById('soal_item_' + n);
        const hasChecked = item && item.querySelector('.opsi-input:checked');
        if (hasChecked) {
            markAnswered(n);
        }
    }
}

// Timer Countdown
function startTimer() {
    const timerElem = document.getElementById('countdownTimer');
    const timerBadge = document.getElementById('timerBadge');

    const interval = setInterval(function() {
        if (remainingSeconds <= 0) {
            clearInterval(interval);
            timerElem.innerText = "00:00:00";
            Swal.fire({
                icon: 'info',
                title: 'Waktu Ujian Habis!',
                text: 'Sistem otomatis mengumpulkan lembar jawaban Anda.',
                allowOutsideClick: false,
                confirmButtonText: 'OK'
            }).then(() => {
                document.getElementById('formKuis').submit();
            });
            return;
        }

        remainingSeconds--;

        const hours = Math.floor(remainingSeconds / 3600);
        const mins = Math.floor((remainingSeconds % 3600) / 60);
        const secs = remainingSeconds % 60;

        timerElem.innerText = 
            String(hours).padStart(2, '0') + ':' +
            String(mins).padStart(2, '0') + ':' +
            String(secs).padStart(2, '0');

        if (remainingSeconds < 300) { // kurang dari 5 menit
            timerBadge.classList.add('timer-warning');
        }
    }, 1000);
}

// Auto-save via AJAX
let saveTimeout = null;
function triggerAutosave() {
    clearTimeout(saveTimeout);
    const saveStatus = document.getElementById('saveStatus');
    saveStatus.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...';

    saveTimeout = setTimeout(function() {
        $.ajax({
            url: '<?= base_url("kuis_umum/autosave_kuis") ?>',
            type: 'POST',
            data: $('#formKuis').serialize(),
            success: function(res) {
                saveStatus.innerHTML = '<i class="bi bi-cloud-check text-success fs-6 me-1"></i> Tersimpan';
            },
            error: function() {
                saveStatus.innerHTML = '<i class="bi bi-cloud-slash text-danger fs-6 me-1"></i> Gagal simpan';
            }
        });
    }, 400);
}

// Konfirmasi submit
function confirmSubmit() {
    const totalAnswered = document.querySelectorAll('.btn-nav-number.answered').length;
    const totalRagu = raguSet.size;
    const unanswered = totalSoal - totalAnswered - totalRagu;

    let textMsg = `Anda telah menjawab ${totalAnswered} dari ${totalSoal} soal.`;
    if (totalRagu > 0) {
        textMsg += `<br><strong class="text-warning">Masih ada ${totalRagu} soal yang ditandai ragu-ragu!</strong>`;
    }
    if (unanswered > 0) {
        textMsg += `<br><strong class="text-danger">Masih ada ${unanswered} soal yang belum dijawab!</strong>`;
    }
    textMsg += `<br><br>Apakah Anda yakin ingin menyelesaikan kuis ini sekarang?`;

    Swal.fire({
        title: 'Kumpulkan Jawaban?',
        html: textMsg,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#10b981',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Ya, Selesaikan!',
        cancelButtonText: 'Periksa Kembali'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('formKuis').submit();
        }
    });
}
</script>
</body>
</html>

