<?php
// Hitung sisa waktu sesi
$sisa_detik = max(0, strtotime($sesi->waktu_tutup) - time());
$durasi_total = max(1, strtotime($sesi->waktu_tutup) - strtotime($sesi->waktu_buka));
?>
<style>
    :root {
        --qr-primary: #4f46e5;
        --qr-success: #10b981;
        --qr-danger:  #ef4444;
        --qr-warning: #f59e0b;
    }

    .qr-page {
        background: #0f172a;
        min-height: 100vh;
        padding: 2rem 1rem;
        font-family: 'Inter', sans-serif;
    }

    /* Header bar */
    .qr-header {
        background: linear-gradient(135deg, var(--qr-primary), #3730a3);
        border-radius: 20px;
        padding: 1.5rem 2rem;
        margin-bottom: 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
        box-shadow: 0 8px 32px rgba(79,70,229,.35);
    }

    /* Main QR card */
    .qr-card {
        background: white;
        border-radius: 24px;
        padding: 2rem;
        text-align: center;
        box-shadow: 0 20px 60px rgba(0,0,0,.4);
        position: relative;
    }
    .qr-card img {
        border-radius: 16px;
        border: 6px solid #f1f5f9;
        width: 100%;
        max-width: 260px;
        height: auto;
    }

    /* Countdown ring */
    .countdown-wrap {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 1rem;
        margin: 1.5rem 0 1rem;
    }
    .countdown-badge {
        font-size: 2rem;
        font-weight: 800;
        padding: .5rem 1.5rem;
        border-radius: 16px;
        background: #f8fafc;
        border: 2px solid #e2e8f0;
        min-width: 110px;
    }
    .countdown-badge.danger  { background: #fee2e2; border-color: var(--qr-danger);  color: var(--qr-danger); }
    .countdown-badge.warning { background: #fef9c3; border-color: var(--qr-warning); color: var(--qr-warning); }

    /* Progress bar countdown */
    .progress-countdown {
        height: 10px;
        border-radius: 999px;
        background: #e2e8f0;
        overflow: hidden;
        margin: .75rem 0;
    }
    .progress-countdown-bar {
        height: 100%;
        border-radius: 999px;
        background: linear-gradient(90deg, var(--qr-primary), #818cf8);
        transition: width 1s linear, background-color .3s;
    }

    /* Live list card */
    .live-card {
        background: #1e293b;
        border-radius: 20px;
        padding: 1.5rem;
        box-shadow: 0 8px 24px rgba(0,0,0,.3);
    }
    .live-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
    }
    .pulse-dot {
        display: inline-block;
        width: 10px; height: 10px;
        border-radius: 50%;
        background: var(--qr-success);
        box-shadow: 0 0 0 0 rgba(16,185,129,.4);
        animation: pulse 1.5s infinite;
    }
    @keyframes pulse {
        0%   { box-shadow: 0 0 0 0 rgba(16,185,129,.6); }
        70%  { box-shadow: 0 0 0 10px rgba(16,185,129,0); }
        100% { box-shadow: 0 0 0 0 rgba(16,185,129,0); }
    }
    .absen-item {
        display: flex;
        align-items: center;
        gap: .75rem;
        padding: .6rem .75rem;
        border-radius: 12px;
        background: rgba(255,255,255,.05);
        margin-bottom: .5rem;
        animation: slideIn .3s ease;
    }
    @keyframes slideIn {
        from { opacity: 0; transform: translateY(-8px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .absen-avatar {
        width: 36px; height: 36px;
        border-radius: 10px;
        background: linear-gradient(135deg, var(--qr-primary), #818cf8);
        display: flex; align-items: center; justify-content: center;
        color: white; font-weight: 700; font-size: .85rem;
        flex-shrink: 0;
    }
    .stat-row {
        display: flex;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    .stat-box {
        flex: 1;
        background: rgba(255,255,255,.07);
        border-radius: 14px;
        padding: 1rem;
        text-align: center;
        border: 1px solid rgba(255,255,255,.08);
    }
    .stat-box .num { font-size: 1.75rem; font-weight: 800; }
    .stat-box .lbl { font-size: .7rem; text-transform: uppercase; letter-spacing: .05em; opacity: .6; }

    /* Status closed overlay */
    .sesi-closed-overlay {
        background: rgba(239,68,68,.12);
        border: 2px dashed var(--qr-danger);
        border-radius: 20px;
        padding: 2rem;
        text-align: center;
        display: none;
    }

    @media (max-width: 768px) {
        .qr-page { padding: 1rem .75rem; }
        .qr-header { padding: 1.25rem; flex-direction: column; }
        .qr-card img { max-width: 220px; }
    }
</style>

<div class="qr-page">
    <div style="max-width: 1100px; margin: 0 auto;">

        <!-- Header -->
        <div class="qr-header">
            <div>
                <h3 class="text-white fw-bold mb-1">
                    <i class="bi bi-qr-code me-2"></i>
                    Sesi Absensi QR — <?= htmlspecialchars($ekskul->ekskul_nama) ?>
                </h3>
                <div class="d-flex gap-3 flex-wrap" style="font-size:.85rem; color:rgba(255,255,255,.7);">
                    <span><i class="bi bi-clock me-1"></i>Buka: <?= date('H:i', strtotime($sesi->waktu_buka)) ?></span>
                    <span><i class="bi bi-hourglass-split me-1"></i>Tutup: <?= date('H:i', strtotime($sesi->waktu_tutup)) ?></span>
                    <span><i class="bi bi-calendar3 me-1"></i><?= date('d M Y') ?></span>
                </div>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="<?= base_url('ekskul/tutup_sesi/' . $sesi->sesi_id) ?>"
                   class="btn btn-danger fw-semibold rounded-pill px-4"
                   onclick="return confirm('Yakin ingin menutup sesi absensi ini sekarang?')">
                    <i class="bi bi-stop-circle me-1"></i> Tutup Sesi
                </a>
                <a href="<?= base_url('ekskul/monitoring_absen/' . $sesi->ekskul_id) ?>"
                   class="btn btn-light rounded-pill px-4 text-dark">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>

        <div class="row g-4">
            <!-- Kolom QR Code -->
            <div class="col-lg-5">
                <div class="qr-card">
                    <p class="text-muted small fw-semibold text-uppercase mb-2" style="letter-spacing:.05em;">
                        <i class="bi bi-phone me-1"></i> Scan dengan kamera HP
                    </p>

                    <img id="qrImage"
                         src="https://api.qrserver.com/v1/create-qr-code/?data=<?= urlencode($scan_url) ?>&size=300x300&ecc=H&margin=1&color=1e293b&bgcolor=ffffff"
                         alt="QR Absensi <?= htmlspecialchars($ekskul->ekskul_nama) ?>"
                         loading="eager">

                    <!-- Countdown -->
                    <div class="countdown-wrap">
                        <div>
                            <div class="text-muted small mb-1">Sisa Waktu</div>
                            <div class="countdown-badge" id="countdownBadge">--:--</div>
                        </div>
                    </div>
                    <div class="progress-countdown mx-3">
                        <div class="progress-countdown-bar" id="progressBar" style="width:100%"></div>
                    </div>

                    <!-- Status sesi -->
                    <div class="mt-3" id="sesiStatusWrap">
                        <span class="badge bg-success px-3 py-2 fs-6" id="sesiStatusBadge">
                            <span class="pulse-dot me-2"></span>Sesi Aktif
                        </span>
                    </div>

                    <!-- Sesi closed -->
                    <div class="sesi-closed-overlay mt-3" id="sesiClosedMsg">
                        <i class="bi bi-x-octagon-fill text-danger fs-1 d-block mb-2"></i>
                        <h6 class="text-danger fw-bold">Sesi Sudah Berakhir</h6>
                        <p class="text-muted small mb-0">QR Code tidak lagi aktif.</p>
                    </div>

                    <p class="text-muted mt-3 mb-0" style="font-size:.75rem;">
                        <i class="bi bi-shield-lock me-1"></i>
                        Token aman & expire otomatis — tidak bisa dimanipulasi
                    </p>
                </div>
            </div>

            <!-- Kolom Live List -->
            <div class="col-lg-7">
                <!-- Statistik -->
                <div class="stat-row">
                    <div class="stat-box">
                        <div class="num text-white" id="statTotal"><?= $statistik['total_anggota'] ?></div>
                        <div class="lbl text-white">Total Anggota</div>
                    </div>
                    <div class="stat-box">
                        <div class="num" style="color:var(--qr-success)" id="statHadir"><?= $statistik['sudah_absen'] ?></div>
                        <div class="lbl text-white">Sudah Hadir</div>
                    </div>
                    <div class="stat-box">
                        <div class="num" style="color:var(--qr-warning)" id="statBelum"><?= $statistik['belum_absen'] ?></div>
                        <div class="lbl text-white">Belum Absen</div>
                    </div>
                    <div class="stat-box">
                        <div class="num" style="color:#818cf8" id="statPersen"><?= $statistik['persentase'] ?>%</div>
                        <div class="lbl text-white">Kehadiran</div>
                    </div>
                </div>

                <!-- Live absen list -->
                <div class="live-card">
                    <div class="live-header">
                        <div class="d-flex align-items-center gap-2">
                            <span class="pulse-dot"></span>
                            <span class="text-white fw-bold">Daftar Hadir Realtime</span>
                        </div>
                        <span class="text-muted small" id="lastUpdate"><?= date('H:i:s') ?></span>
                    </div>

                    <div id="absenList" style="max-height: 420px; overflow-y: auto;">
                        <?php if (!empty($absen)): ?>
                            <?php foreach ($absen as $a): ?>
                                <div class="absen-item">
                                    <div class="absen-avatar"><?= strtoupper(substr($a->nama, 0, 2)) ?></div>
                                    <div class="flex-grow-1">
                                        <div class="text-white fw-semibold" style="font-size:.9rem;"><?= htmlspecialchars($a->nama) ?></div>
                                        <div class="text-muted" style="font-size:.75rem;"><?= htmlspecialchars($a->rombel_nama) ?> &bull; <?= htmlspecialchars($a->nim) ?></div>
                                    </div>
                                    <div class="badge rounded-pill" style="background:rgba(16,185,129,.15);color:var(--qr-success);font-size:.75rem;">
                                        <i class="bi bi-check2 me-1"></i><?= date('H:i', strtotime($a->waktu_absen)) ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div id="emptyMsg" class="text-center py-4 text-muted">
                                <i class="bi bi-hourglass d-block fs-2 mb-2 opacity-50"></i>
                                Menunggu siswa scan QR...
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    'use strict';

    const sesiId    = <?= $sesi->sesi_id ?>;
    const sisaAwal  = <?= $sisa_detik ?>;
    const durTotal  = <?= $durasi_total ?>;
    const apiUrl    = '<?= base_url('ekskul/get_status_sesi') ?>';

    let sisaDetik   = sisaAwal;
    let sesiAktif   = <?= ($sesi->status == 'aktif' && $sisa_detik > 0) ? 'true' : 'false' ?>;

    // ─── Countdown ───────────────────────────────────────────────
    function updateCountdown() {
        if (!sesiAktif || sisaDetik <= 0) {
            setSesiClosed();
            return;
        }

        const m = String(Math.floor(sisaDetik / 60)).padStart(2, '0');
        const s = String(sisaDetik % 60).padStart(2, '0');
        const badge = document.getElementById('countdownBadge');
        badge.textContent = m + ':' + s;

        // Warna badge
        badge.className = 'countdown-badge';
        if (sisaDetik <= 60)        badge.classList.add('danger');
        else if (sisaDetik <= 300)  badge.classList.add('warning');

        // Progress bar
        const pct = Math.min(100, (sisaDetik / durTotal) * 100);
        const bar = document.getElementById('progressBar');
        bar.style.width = pct + '%';
        if (sisaDetik <= 60)       bar.style.background = 'var(--qr-danger)';
        else if (sisaDetik <= 300) bar.style.background = 'var(--qr-warning)';
        else                       bar.style.background = 'linear-gradient(90deg,var(--qr-primary),#818cf8)';

        sisaDetik--;
    }

    function setSesiClosed() {
        sesiAktif = false;
        document.getElementById('countdownBadge').textContent = '00:00';
        document.getElementById('progressBar').style.width = '0%';
        document.getElementById('sesiStatusBadge').outerHTML =
            '<span class="badge bg-danger px-3 py-2 fs-6" id="sesiStatusBadge"><i class="bi bi-x-circle me-1"></i>Sesi Berakhir</span>';
        const closed = document.getElementById('sesiClosedMsg');
        if (closed) closed.style.display = 'block';
    }

    setInterval(updateCountdown, 1000);
    updateCountdown();

    // ─── Polling data absen ───────────────────────────────────────
    function escHtml(t) {
        return String(t)
            .replace(/&/g,'&amp;').replace(/</g,'&lt;')
            .replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }

    function pollAbsen() {
        fetch(apiUrl + '?sesi_id=' + sesiId)
            .then(r => r.json())
            .then(d => {
                if (!d.success) return;

                // Update sesi status
                if (!d.aktif) setSesiClosed();

                // Sync countdown dari server (anti drift)
                if (d.sisa_detik !== undefined && d.aktif) {
                    sisaDetik = d.sisa_detik;
                }

                // Update stats
                if (d.statistik) {
                    document.getElementById('statHadir').textContent  = d.statistik.sudah_absen  ?? '-';
                    document.getElementById('statBelum').textContent  = d.statistik.belum_absen  ?? '-';
                    document.getElementById('statTotal').textContent  = d.statistik.total_anggota?? '-';
                    document.getElementById('statPersen').textContent = (d.statistik.persentase ?? 0) + '%';
                }

                // Update list
                const list = document.getElementById('absenList');
                if (d.absen && d.absen.length > 0) {
                    const emptyMsg = document.getElementById('emptyMsg');
                    if (emptyMsg) emptyMsg.remove();

                    let html = '';
                    d.absen.forEach(a => {
                        const initials = (a.nama || '??').substring(0,2).toUpperCase();
                        const waktu    = (a.waktu_absen || '').substring(0,5);
                        html += `
                        <div class="absen-item">
                            <div class="absen-avatar">${escHtml(initials)}</div>
                            <div class="flex-grow-1">
                                <div class="text-white fw-semibold" style="font-size:.9rem;">${escHtml(a.nama)}</div>
                                <div class="text-muted" style="font-size:.75rem;">${escHtml(a.rombel_nama)} &bull; ${escHtml(a.nim)}</div>
                            </div>
                            <div class="badge rounded-pill" style="background:rgba(16,185,129,.15);color:var(--qr-success);font-size:.75rem;">
                                <i class="bi bi-check2 me-1"></i>${escHtml(waktu)}
                            </div>
                        </div>`;
                    });
                    list.innerHTML = html;
                }

                // Update timestamp
                const now = new Date();
                document.getElementById('lastUpdate').textContent =
                    String(now.getHours()).padStart(2,'0') + ':' +
                    String(now.getMinutes()).padStart(2,'0') + ':' +
                    String(now.getSeconds()).padStart(2,'0');
            })
            .catch(() => {});
    }

    // Poll setiap 5 detik
    setInterval(pollAbsen, 5000);
})();
</script>
