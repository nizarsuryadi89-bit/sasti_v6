<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ruang Tunggu Kuis - <?= htmlspecialchars($kuis->judul) ?></title>
    <link rel="icon" href="<?= base_url('assets/logo_patas.png') ?>" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #002366 50%, #1e3a8a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            color: #334155;
        }
        .room-card {
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
            max-width: 680px;
            width: 100%;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .room-header {
            background: linear-gradient(135deg, #002366 0%, #0d47a1 100%);
            color: #ffffff;
            padding: 28px 24px;
            position: relative;
        }
        .room-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, #f59e0b, #38bdf8, #10b981);
        }
        .peserta-badge {
            background: #f8fafc;
            border: 1.5px dashed #cbd5e1;
            border-radius: 18px;
            padding: 20px;
        }
        .btn-cbt {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #ffffff;
            border-radius: 14px;
            padding: 16px 24px;
            font-weight: 800;
            font-size: 1.05rem;
            border: none;
            transition: all 0.2s ease;
        }
        .btn-cbt:hover {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(16, 185, 129, 0.4);
        }
    </style>
</head>
<body>

<div class="room-card">
    <div class="room-header text-center">
        <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
                <img src="<?= base_url('assets/logo_patas.png') ?>" alt="Logo SMAN 4" style="height: 40px;">
                <span class="badge bg-warning text-dark rounded-pill fw-bold">CBT SISWA UMUM</span>
            </div>
            <a href="<?= base_url('kuis_umum/logout/' . $kuis->id) ?>" class="btn btn-sm btn-outline-light rounded-pill px-3" onclick="return confirm('Apakah Anda yakin ingin keluar dari sesi ini?')">
                <i class="bi bi-box-arrow-right me-1"></i> Keluar
            </a>
        </div>
        <h4 class="fw-bold text-white mb-1"><?= htmlspecialchars($kuis->judul) ?></h4>
        <p class="small text-white-50 mb-0"><?= htmlspecialchars($kuis->deskripsi ?: 'SMA Negeri 4 Tasikmalaya') ?></p>
    </div>

    <div class="p-4 p-md-5">
        <!-- Flash Alerts -->
        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger rounded-4 border-0 shadow-sm d-flex align-items-center mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill fs-5 me-2 flex-shrink-0"></i>
                <div class="small fw-semibold"><?= $this->session->flashdata('error') ?></div>
            </div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('info')): ?>
            <div class="alert alert-info rounded-4 border-0 shadow-sm d-flex align-items-center mb-4" role="alert">
                <i class="bi bi-info-circle-fill fs-5 me-2 flex-shrink-0"></i>
                <div class="small fw-semibold"><?= $this->session->flashdata('info') ?></div>
            </div>
        <?php endif; ?>

        <!-- Kartu Identitas Peserta -->
        <div class="peserta-badge mb-4">
            <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2 border-bottom pb-2">
                <div class="small fw-bold text-uppercase text-muted">Kartu Identitas Peserta</div>
                <span class="badge bg-primary rounded-pill px-3 py-1 fw-bold"><?= htmlspecialchars($peserta->nomor_peserta) ?></span>
            </div>
            <div class="row g-3">
                <div class="col-sm-6">
                    <small class="text-muted d-block" style="font-size: 0.75rem;">NAMA LENGKAP</small>
                    <strong class="text-dark fs-6"><?= htmlspecialchars($peserta->nama_lengkap) ?></strong>
                </div>
                <div class="col-sm-6">
                    <small class="text-muted d-block" style="font-size: 0.75rem;">ASAL SEKOLAH / INSTANSI</small>
                    <strong class="text-dark fs-6"><?= htmlspecialchars($peserta->asal_sekolah) ?></strong>
                </div>
                <div class="col-sm-6">
                    <small class="text-muted d-block" style="font-size: 0.75rem;">NO. WHATSAPP</small>
                    <span class="text-secondary fw-semibold"><?= htmlspecialchars($peserta->no_wa) ?></span>
                </div>
                <div class="col-sm-6">
                    <small class="text-muted d-block" style="font-size: 0.75rem;">STATUS UJIAN</small>
                    <?php if (!$is_started): ?>
                        <span class="badge bg-warning bg-opacity-25 text-dark border border-warning rounded-pill fw-bold">
                            <i class="bi bi-clock-history me-1"></i> Menunggu Jadwal
                        </span>
                    <?php elseif ($is_ended): ?>
                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger rounded-pill fw-bold">
                            <i class="bi bi-x-circle me-1"></i> Waktu Berakhir
                        </span>
                    <?php elseif ($hasil && $hasil->status == 'proses'): ?>
                        <span class="badge bg-warning text-dark rounded-pill fw-bold">Sedang Mengerjakan</span>
                    <?php else: ?>
                        <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill fw-bold">Siap Mengerjakan</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Jadwal Pelaksanaan Ujian -->
        <div class="card border-0 rounded-4 p-3 mb-4" style="background: #f8fafc; border-left: 4px solid #3b82f6 !important;">
            <div class="row g-2 align-items-center">
                <div class="col-sm-6">
                    <small class="text-muted text-uppercase fw-bold d-block" style="font-size: 0.68rem;">Waktu Mulai Ujian</small>
                    <span class="text-dark fw-bold small">
                        <i class="bi bi-calendar-check text-primary me-1"></i><?= !empty($kuis->waktu_mulai) ? date('d M Y, H:i', strtotime($kuis->waktu_mulai)) . ' WIB' : 'Bebas' ?>
                    </span>
                </div>
                <div class="col-sm-6">
                    <small class="text-muted text-uppercase fw-bold d-block" style="font-size: 0.68rem;">Batas Selesai Ujian</small>
                    <span class="text-dark fw-bold small">
                        <i class="bi bi-calendar-x text-danger me-1"></i><?= !empty($kuis->waktu_selesai) ? date('d M Y, H:i', strtotime($kuis->waktu_selesai)) . ' WIB' : 'Tidak Dibatasi' ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- Kondisi 1: Ujian Belum Dimulai (Countdown Timer) -->
        <?php if (!$is_started): ?>
            <div class="card border-0 rounded-4 shadow-sm mb-4 text-center p-4" style="background: linear-gradient(135deg, #f0fdf4 0%, #e0f2fe 100%); border: 1.5px solid #bae6fd !important;">
                <div class="d-flex align-items-center justify-content-center gap-2 mb-2 text-primary fw-bold text-uppercase" style="letter-spacing: 0.05em; font-size: 0.8rem;">
                    <i class="bi bi-hourglass-split fs-5"></i> Ujian Akan Dibuka Dalam
                </div>
                <div class="d-flex justify-content-center align-items-center gap-2 gap-md-3 my-2" id="countdown-wrapper">
                    <div class="p-2 p-md-3 bg-white rounded-3 shadow-sm text-center" style="min-width: 68px;">
                        <div class="fs-2 fw-bold text-primary lh-1" id="cd-hours">00</div>
                        <small class="text-muted text-uppercase fw-bold" style="font-size: 0.65rem;">Jam</small>
                    </div>
                    <span class="fs-3 fw-bold text-primary opacity-50">:</span>
                    <div class="p-2 p-md-3 bg-white rounded-3 shadow-sm text-center" style="min-width: 68px;">
                        <div class="fs-2 fw-bold text-primary lh-1" id="cd-minutes">00</div>
                        <small class="text-muted text-uppercase fw-bold" style="font-size: 0.65rem;">Menit</small>
                    </div>
                    <span class="fs-3 fw-bold text-primary opacity-50">:</span>
                    <div class="p-2 p-md-3 bg-white rounded-3 shadow-sm text-center" style="min-width: 68px;">
                        <div class="fs-2 fw-bold text-primary lh-1" id="cd-seconds">00</div>
                        <small class="text-muted text-uppercase fw-bold" style="font-size: 0.65rem;">Detik</small>
                    </div>
                </div>
                <div class="small text-secondary mt-2">
                    <i class="bi bi-shield-lock me-1 text-warning"></i> Tombol ujian terkunci dan akan aktif secara otomatis tepat saat jadwal tiba.
                </div>
            </div>

            <!-- Tombol Aksi Terkunci -->
            <button type="button" id="btn-start" class="btn btn-secondary w-100 py-3 rounded-4 fw-bold shadow-sm d-flex align-items-center justify-content-center gap-2" disabled style="opacity: 0.75; cursor: not-allowed;">
                <i class="bi bi-lock-fill fs-5"></i>
                <span id="btn-start-label">Ujian Belum Dibuka (Menunggu Jadwal)</span>
            </button>

        <!-- Kondisi 2: Waktu Ujian Sudah Berakhir -->
        <?php elseif ($is_ended): ?>
            <div class="alert alert-danger border-0 rounded-4 shadow-sm mb-4 d-flex align-items-center p-3">
                <i class="bi bi-x-circle-fill fs-2 me-3 text-danger flex-shrink-0"></i>
                <div>
                    <strong class="d-block mb-1">Waktu Pelaksanaan Ujian Telah Berakhir</strong>
                    <span class="small text-muted">Jadwal ujian ini ditutup pada <strong><?= date('d M Y, H:i', strtotime($kuis->waktu_selesai)) ?> WIB</strong>. Ujian sudah tidak dapat diakses atau dikerjakan lagi.</span>
                </div>
            </div>

            <button type="button" class="btn btn-secondary w-100 py-3 rounded-4 fw-bold shadow-sm" disabled style="opacity: 0.65; cursor: not-allowed;">
                <i class="bi bi-x-circle me-1"></i> Waktu Pelaksanaan Ujian Telah Berakhir
            </button>

        <!-- Kondisi 3: Ujian Sedang Berlangsung (Aktif) -->
        <?php else: ?>
            <!-- Petunjuk Pengerjaan -->
            <div class="card border-0 bg-light rounded-4 p-3 mb-4">
                <h6 class="fw-bold text-dark mb-2 d-flex align-items-center gap-2">
                    <i class="bi bi-info-circle-fill text-primary"></i> Tata Tertib & Ketentuan Pengerjaan
                </h6>
                <ul class="small text-secondary mb-0 ps-3" style="line-height: 1.6;">
                    <li>Durasi ujian adalah <strong><?= $kuis->durasi_menit ?> Menit</strong> untuk <strong><?= $total_soal ?> Butir Soal</strong>.</li>
                    <li>Waktu ujian akan otomatis berjalan dan tidak dapat dijeda (*pause*).</li>
                    <li>Pilihan jawaban Anda otomatis tersimpan (*auto-save*) saat dipilih.</li>
                    <li>Hindari berpindah tab browser atau menutup halaman selama ujian berlangsung.</li>
                    <li>Setelah selesai atau waktu habis, pastikan menekan tombol <strong>"Kirim Jawaban"</strong>.</li>
                </ul>
            </div>

            <!-- Tombol Aksi Mulai Aktif -->
            <a href="<?= base_url('kuis_umum/kerjakan/' . $kuis->id) ?>" class="btn btn-cbt w-100 shadow d-flex align-items-center justify-content-center gap-2">
                <i class="bi bi-play-circle-fill fs-5"></i>
                <span><?= ($hasil && $hasil->status == 'proses') ? 'Lanjutkan Pengerjaan Kuis' : 'Mulai Kerjakan Kuis Sekarang' ?></span>
            </a>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<?php if (!$is_started && !empty($seconds_until_start)): ?>
<script>
    let remainingSeconds = <?= (int)$seconds_until_start ?>;
    const cdHours = document.getElementById('cd-hours');
    const cdMinutes = document.getElementById('cd-minutes');
    const cdSeconds = document.getElementById('cd-seconds');
    const btnStart = document.getElementById('btn-start');
    const btnLabel = document.getElementById('btn-start-label');

    function updateCountdown() {
        if (remainingSeconds <= 0) {
            clearInterval(timerInterval);
            if (btnStart) {
                btnStart.disabled = false;
                btnStart.className = 'btn btn-cbt w-100 shadow d-flex align-items-center justify-content-center gap-2';
                btnStart.style.opacity = '1';
                btnStart.style.cursor = 'pointer';
                btnStart.onclick = function() {
                    window.location.href = "<?= base_url('kuis_umum/kerjakan/' . $kuis->id) ?>";
                };
                btnStart.innerHTML = '<i class="bi bi-play-circle-fill fs-5"></i> <span>Mulai Kerjakan Kuis Sekarang</span>';
            }
            const wrapper = document.getElementById('countdown-wrapper');
            if (wrapper) {
                wrapper.innerHTML = '<div class="alert alert-success w-100 py-2 mb-0 fw-bold"><i class="bi bi-check-circle-fill me-1"></i> Waktu Ujian Telah Tiba! Silakan klik tombol di bawah untuk mulai.</div>';
            }
            setTimeout(() => { window.location.reload(); }, 1200);
            return;
        }

        let h = Math.floor(remainingSeconds / 3600);
        let m = Math.floor((remainingSeconds % 3600) / 60);
        let s = remainingSeconds % 60;

        if (cdHours) cdHours.textContent = String(h).padStart(2, '0');
        if (cdMinutes) cdMinutes.textContent = String(m).padStart(2, '0');
        if (cdSeconds) cdSeconds.textContent = String(s).padStart(2, '0');

        remainingSeconds--;
    }

    updateCountdown();
    const timerInterval = setInterval(updateCountdown, 1000);
</script>
<?php endif; ?>

</body>
</html>
