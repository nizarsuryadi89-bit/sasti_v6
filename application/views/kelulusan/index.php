<style>
    .grad-body {
        min-height: 80vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
    }

    .grad-card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.4);
        border-radius: 30px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        padding: 3rem;
        max-width: 600px;
        width: 100%;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .grad-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 6px;
        background: linear-gradient(90deg, #4f46e5, #10b981, #f59e0b);
    }

    .countdown-box {
        background: #f8fafc;
        border-radius: 20px;
        padding: 1.5rem;
        margin: 2rem 0;
        display: flex;
        justify-content: center;
        gap: 1.5rem;
    }

    .count-item {
        display: flex;
        flex-direction: column;
    }

    .count-val {
        font-size: 2.5rem;
        font-weight: 800;
        color: #1e293b;
        line-height: 1;
    }

    .count-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        color: #64748b;
        font-weight: 700;
        letter-spacing: 1px;
    }

    .status-badge {
        font-size: 1.25rem;
        font-weight: 800;
        padding: 1rem 2rem;
        border-radius: 50px;
        display: inline-block;
        margin-bottom: 1.5rem;
    }

    .status-LULUS {
        background: #dcfce7;
        color: #15803d;
        border: 2px solid #bbf7d0;
    }

    .status-TIDAK-LULUS {
        background: #fee2e2;
        color: #b91c1c;
        border: 2px solid #fecaca;
    }

    .status-DITANGGUHKAN {
        background: #fef9c3;
        color: #854d0e;
        border: 2px solid #fef08a;
    }

    .confetti-canvas {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 9999;
    }
</style>

<div class="grad-body">
    <div class="grad-card animate__animated animate__zoomIn">
        <h2 class="fw-bold mb-1">Pengumuman Kelulusan 🎓</h2>
        <p class="text-muted mb-4">Tahun Pelajaran 2024/2025</p>

        <?php if (!$is_open): ?>
            <!-- BEFORE RELEASE -->
            <div class="alert alert-info border-0 rounded-4 p-3 mb-4">
                <i class="bi bi-clock-fill me-2"></i> Pengumuman belum dibuka.
            </div>

            <h5 class="fw-bold mb-0">Dibuka Dalam:</h5>
            <div class="countdown-box shadow-sm" id="countdown">
                <div class="count-item">
                    <span class="count-val" id="days">00</span>
                    <span class="count-label">Hari</span>
                </div>
                <div class="count-item">
                    <span class="count-val" id="hours">00</span>
                    <span class="count-label">Jam</span>
                </div>
                <div class="count-item">
                    <span class="count-val" id="mins">00</span>
                    <span class="count-label">Menit</span>
                </div>
                <div class="count-item">
                    <span class="count-val" id="secs">00</span>
                    <span class="count-label">Detik</span>
                </div>
            </div>

            <p class="small text-muted mb-0">Jadwal Rilis: <br><strong><?= date('d F Y - H:i', strtotime($opening_time)) ?> WIB</strong></p>

        <?php else: ?>
            <!-- AFTER RELEASE -->
            <?php if ($siswa): ?>
                <div class="user-info mb-4">
                    <h4 class="fw-bold mb-0"><?= htmlspecialchars($siswa['nama']) ?></h4>
                    <p class="text-muted"><?= htmlspecialchars($siswa['nim']) ?></p>
                </div>
            <?php endif; ?>

            <?php if ($status): ?>
                <div class="status-badge status-<?= str_replace(' ', '-', $status->status) ?> shadow-sm">
                    <?= $status->status ?>
                </div>
                
                <div class="card border-0 bg-light rounded-4 p-4 mb-4">
                    <p class="mb-0 fst-italic text-secondary">
                        "<?= $status->pesan ?: 'Selamat atas pencapaian Anda selama masa studi di sekolah ini.' ?>"
                    </p>
                </div>

                <?php if ($status->status == 'LULUS'): ?>
                    <div class="alert alert-success border-0 rounded-4 shadow-sm mb-4">
                        <i class="bi bi-award-fill me-2"></i> Selamat! Anda dinyatakan <strong>LULUS</strong>. Tetap semangat menggapai cita-cita!
                    </div>
                    
                    <a href="<?= base_url('kelulusan/cetak') ?>" target="_blank" class="btn btn-success btn-lg rounded-pill px-5 fw-bold shadow-sm mb-3">
                        <i class="bi bi-printer-fill me-2"></i> Cetak Surat Kelulusan
                    </a>
                    <canvas id="confetti" class="confetti-canvas"></canvas>
                <?php elseif ($status->status == 'DITANGGUHKAN'): ?>
                    <div class="alert alert-warning border-0 rounded-4 shadow-sm">
                        <i class="bi bi-pause-circle-fill me-2"></i> Status kelulusan Anda <strong>DITANGGUHKAN</strong>. Silakan hubungi bagian kurikulum untuk informasi lebih lanjut.
                    </div>
                <?php else: ?>
                    <div class="alert alert-danger border-0 rounded-4 shadow-sm">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> Anda dinyatakan <strong>BELUM LULUS</strong>. Silakan hubungi wali kelas untuk informasi lebih lanjut.
                    </div>
                <?php endif; ?>

                <div class="alert alert-info border-0 rounded-4 shadow-sm mt-3 text-start">
                    <div class="d-flex align-items-center">
                        <div class="bg-info bg-opacity-10 text-info rounded-circle p-2 me-3">
                            <i class="bi bi-info-circle-fill"></i>
                        </div>
                        <div class="small">
                            <h6 class="fw-bold mb-1">Informasi Penting:</h6>
                            SKL (Surat Keterangan Lulus) dan Rapor akan dibagikan pada kegiatan Kelulusan tanggal <strong>07 Mei 2026</strong>, diwajibkan semua siswa untuk hadir mengikuti kegiatan tersebut.
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-warning border-0 rounded-4 p-4">
                    <i class="bi bi-question-circle-fill fs-3 d-block mb-2"></i>
                    Data kelulusan Anda belum tersedia atau sedang dalam proses input. Mohon tunggu informasi resmi selanjutnya.
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <div class="mt-5">
            <a href="<?= base_url('home') ?>" class="btn btn-outline-secondary rounded-pill px-4">
                <i class="bi bi-house-door me-2"></i> Kembali ke Beranda
            </a>
        </div>
    </div>
</div>

<?php if (!$is_open && $opening_time): ?>
<script>
    // Calculate time offset between server and client to ensure accurate countdown
    const serverTime = new Date("<?= date('Y-m-d H:i:s') ?>").getTime();
    const localTime = new Date().getTime();
    const timeDiff = serverTime - localTime;

    function updateCountdown() {
        const targetDate = new Date("<?= $opening_time ?>").getTime();
        const now = new Date().getTime() + timeDiff;
        const distance = targetDate - now;

        if (distance <= 0) {
            // Add a small delay and then reload to show results
            setTimeout(() => {
                window.location.reload();
            }, 1000);
            return;
        }

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        const dEl = document.getElementById("days");
        const hEl = document.getElementById("hours");
        const mEl = document.getElementById("mins");
        const sEl = document.getElementById("secs");

        if(dEl) dEl.innerText = days.toString().padStart(2, '0');
        if(hEl) hEl.innerText = hours.toString().padStart(2, '0');
        if(mEl) mEl.innerText = minutes.toString().padStart(2, '0');
        if(sEl) sEl.innerText = seconds.toString().padStart(2, '0');
    }

    setInterval(updateCountdown, 1000);
    updateCountdown();
</script>
<?php endif; ?>

<?php if ($is_open && $status && $status->status == 'LULUS'): ?>
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
<script>
    var end = Date.now() + (5 * 1000);
    var colors = ['#4f46e5', '#10b981', '#f59e0b'];

    (function frame() {
        confetti({
            particleCount: 3,
            angle: 60,
            spread: 55,
            origin: { x: 0 },
            colors: colors
        });
        confetti({
            particleCount: 3,
            angle: 120,
            spread: 55,
            origin: { x: 1 },
            colors: colors
        });

        if (Date.now() < end) {
            requestAnimationFrame(frame);
        }
    }());
</script>
<?php endif; ?>
