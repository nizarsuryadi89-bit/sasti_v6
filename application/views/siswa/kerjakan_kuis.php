<!-- Import Google Fonts: Outfit for titles, Inter for body -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
    href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&family=Inter:wght@300;400;500;600&family=JetBrains+Mono:wght@700&display=swap"
    rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/KaTeX/0.9.0/katex.min.css" rel="stylesheet">

<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        --accent-color: #3b82f6;
        --accent-glow: rgba(59, 130, 246, 0.3);
        --card-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
    }

    body {
        font-family: 'Inter', sans-serif;
        background-color: #f8fafc;
    }

    h1,
    h2,
    h3,
    h4,
    h5,
    h6,
    .outfit {
        font-family: 'Outfit', sans-serif;
    }

    .kerjakan-card {
        border-radius: 30px;
        background: white;
        border: none;
        box-shadow: var(--card-shadow);
        padding: 2.5rem;
        position: relative;
        min-height: 550px;
    }

    .timer-card {
        border-radius: 24px;
        background: var(--primary-gradient);
        color: white;
        padding: 1.5rem;
        text-align: center;
        box-shadow: 0 15px 35px -10px rgba(0, 0, 0, 0.4);
        position: relative;
        overflow: hidden;
    }

    .timer-card::after {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.05) 0%, transparent 70%);
    }

    .timer-val {
        font-size: 2.8rem;
        font-weight: 700;
        font-family: 'JetBrains Mono', monospace;
        line-height: 1;
        position: relative;
        z-index: 1;
    }

    .timer-label {
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: rgba(255, 255, 255, 0.5);
        font-weight: 700;
        position: relative;
        z-index: 1;
    }

    .soal-item {
        display: none;
        animation: slideReveal 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    .soal-item.active {
        display: block;
    }

    .opsi-label {
        display: block;
        padding: 1.25rem 1.5rem;
        border-radius: 18px;
        border: 2px solid #f1f5f9;
        margin-bottom: 0.85rem;
        cursor: pointer;
        transition: 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        background: white;
    }

    .opsi-label:hover {
        border-color: var(--accent-color);
        background: #eff6ff;
        transform: translateX(5px);
    }

    input[type="radio"]:checked+.opsi-label,
    input[type="checkbox"]:checked+.opsi-label {
        border-color: var(--accent-color);
        background: var(--accent-color);
        color: white;
        box-shadow: 0 10px 20px -10px var(--accent-glow);
        transform: scale(1.02);
    }

    input[type="radio"],
    input[type="checkbox"] {
        display: none;
    }

    input[type="radio"]:checked+.label-bs.btn-outline-success {
        background-color: #198754;
        color: #fff;
        box-shadow: 0 4px 15px rgba(25, 135, 84, 0.3);
        transform: scale(1.02);
    }

    input[type="radio"]:checked+.label-bs.btn-outline-danger {
        background-color: #dc3545;
        color: #fff;
        box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
        transform: scale(1.02);
    }

    .mcma-check {
        width: 30px;
        height: 30px;
        border-radius: 9px;
        border: 2px solid #cbd5e1;
        background: #f8fafc;
        color: transparent;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: 0.2s;
    }

    input[type="checkbox"]:checked+.opsi-label .mcma-check {
        background: white;
        border-color: white;
        color: var(--accent-color);
    }

    .soal-foto {
        max-width: 100%;
        border-radius: 20px;
        margin-bottom: 1.5rem;
        border: 4px solid white;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        max-height: 350px;
        object-fit: contain;
        cursor: zoom-in;
        transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.25s ease;
    }

    .soal-foto:hover {
        transform: scale(1.02);
        box-shadow: 0 14px 35px rgba(0, 0, 0, 0.15);
    }

    .zoomable-img,
    .soal-item img,
    .rich-content img {
        cursor: zoom-in !important;
        transition: transform 0.2s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.2s ease;
    }

    .soal-item img:hover,
    .rich-content img:hover {
        transform: scale(1.02);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
    }

    /* Container hint for zoom */
    .image-zoom-trigger {
        position: relative;
        display: inline-block;
        max-width: 100%;
        cursor: zoom-in;
    }

    .image-zoom-badge {
        position: absolute;
        bottom: 14px;
        left: 50%;
        transform: translateX(-50%);
        background: rgba(15, 23, 42, 0.85);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        color: #ffffff;
        font-size: 0.75rem;
        font-weight: 600;
        padding: 5px 14px;
        border-radius: 30px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.25);
        pointer-events: none;
        opacity: 0.9;
        transition: opacity 0.2s, transform 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
        border: 1px solid rgba(255, 255, 255, 0.15);
    }

    .image-zoom-trigger:hover .image-zoom-badge {
        opacity: 1;
        transform: translateX(-50%) translateY(-2px);
        background: #0f172a;
    }

    .image-zoom-badge-sm {
        position: absolute;
        bottom: 4px;
        right: 4px;
        background: rgba(15, 23, 42, 0.85);
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
        color: #ffffff;
        font-size: 0.65rem;
        font-weight: 600;
        padding: 2px 8px;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        pointer-events: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .nav-nomor {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 15px;
    }

    .nomor-btn {
        width: 38px;
        height: 38px;
        border-radius: 12px;
        border: 2px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.85rem;
        cursor: pointer;
        transition: 0.2s;
        background: white;
        color: #64748b;
    }

    .nomor-btn.active {
        background: #0f172a;
        color: white;
        border-color: #0f172a;
        transform: scale(1.1);
    }

    .nomor-btn.filled {
        background: #dcfce7;
        color: #166534;
        border-color: transparent;
    }

    .nomor-btn.filled.active {
        background: #0f172a;
        color: white;
    }

    .nomor-btn.ragu {
        background: #fef3c7;
        color: #92400e;
        border-color: #fcd34d;
    }

    .nomor-btn.ragu.active {
        background: #f59e0b;
        color: white;
        border-color: #f59e0b;
    }

    .nomor-btn.filled.ragu {
        background: #fef3c7;
        color: #92400e;
        border-color: #fcd34d;
    }

    .nomor-btn.filled.ragu.active {
        background: #f59e0b;
        color: white;
        border-color: #f59e0b;
    }

    .btn-ragu {
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.82rem;
        transition: 0.2s;
    }

    .btn-ragu.active-ragu {
        background: #fcd34d !important;
        color: #78350f !important;
        border-color: #f59e0b !important;
    }

    .reveal {
        animation: reveal 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        opacity: 0;
    }

    @keyframes reveal {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes slideReveal {
        from {
            opacity: 0;
            transform: translateX(20px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .matching-select {
        border: 2px solid #f1f5f9;
        border-radius: 15px;
        padding: 0.75rem 1rem;
        font-weight: 600;
        font-size: 0.9rem;
        transition: 0.3s;
        background: #f8fafc;
    }

    .matching-select:focus {
        border-color: var(--accent-color);
        box-shadow: none;
        background: white;
    }

    /* Token Screen Style */
    #token-screen {
        z-index: 10000;
        transition: 0.5s;
    }

    .token-input {
        font-size: 2rem;
        font-family: 'JetBrains Mono', monospace;
        text-transform: uppercase;
        letter-spacing: 5px;
        border: 3px solid #e2e8f0;
    }

    .token-input:focus {
        border-color: var(--accent-color);
        box-shadow: 0 0 0 0.25rem var(--accent-glow);
    }

    @media (max-width: 768px) {
        .kerjakan-card {
            padding: 1.5rem;
            min-height: auto;
            border-radius: 20px;
        }

        .timer-val {
            font-size: 2rem;
        }
    }

    /* Rich Text Support */
    .rich-content { line-height: 1.6; color: #1e293b; font-size: 1.1rem; }
    .rich-content p { margin-bottom: 1rem; }
    .rich-content ul, .rich-content ol { padding-left: 1.5rem; margin-bottom: 1rem; }
    .rich-content table { width: 100%; border-collapse: collapse; margin-bottom: 1rem; border: 1px solid #e2e8f0; }
    .rich-content table td, .rich-content table th { border: 1px solid #e2e8f0; padding: 0.75rem; }
    .rich-content blockquote { border-left: 4px solid #e2e8f0; padding-left: 1rem; color: #64748b; font-style: italic; margin-bottom: 1rem; }
    .rich-content img { max-width: 100%; height: auto; border-radius: 12px; margin: 1rem 0; cursor: zoom-in; }
</style>

<?php
    $saved_jawaban = [];
    if (isset($hasil) && !empty($hasil->jawaban_json)) {
        $saved_jawaban = json_decode((string) $hasil->jawaban_json, true);
        if (!is_array($saved_jawaban)) {
            $saved_jawaban = [];
        }
    }
    $remaining_seconds = isset($remaining_seconds) ? (int) $remaining_seconds : ((int) $kuis->durasi_menit * 60);
?>

<!-- Startup / Verification Screen -->
<?php if (empty($is_preview)): ?>
    <div id="token-screen"
        class="position-fixed top-0 start-0 w-100 h-100 bg-white d-flex align-items-center justify-content-center">
        <div class="container" style="max-width: 500px;">
            <div class="text-center reveal">
                <div class="mb-4">
                    <div class="d-inline-flex bg-primary bg-opacity-10 text-primary p-4 rounded-circle mb-3">
                        <i class="bi bi-shield-lock-fill display-3"></i>
                    </div>
                    <?php if (!empty($kuis->token)): ?>
                        <h2 class="fw-bold outfit text-dark">Akses Terkunci 🔐</h2>
                        <p class="text-muted">Kuis ini memerlukan Token untuk memulai pengerjaan.</p>
                    <?php else: ?>
                        <h2 class="fw-bold outfit text-dark">Persiapan Ujian 📝</h2>
                        <p class="text-muted">Sistem akan mengaktifkan mode Layar Penuh dan Anti-Kecurangan.</p>
                    <?php endif; ?>
                </div>

                <?php if (!empty($kuis->token)): ?>
                <div class="card border-0 shadow-sm p-4 rounded-5 bg-light mb-4 text-start">
                    <h6 class="fw-bold text-dark small text-uppercase mb-3 letter-spacing-1 text-center">MASUKKAN TOKEN</h6>
                    <input type="text" id="token_input" class="form-control text-center rounded-4 p-3 fw-bold token-input"
                        placeholder="••••••" maxlength="10">
                </div>
                <?php endif; ?>

                <button type="button" class="btn btn-primary btn-lg rounded-pill w-100 fw-bold py-3 shadow-lg"
                    onclick="prosesVerifikasiToken()">
                    MULAI UJIAN SEKARANG <i class="bi bi-arrow-right-short"></i>
                </button>
                
                <?php if (!empty($kuis->token)): ?>
                <p class="small text-muted mt-4">Tanyakan token kepada Guru pengawas Anda jika belum memilikinya.</p>
                <?php else: ?>
                <p class="small text-muted mt-4">Dilarang keluar dari mode layar penuh atau <b>split-screen</b> selama ujian berlangsung.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endif; ?>

<div class="pengguna-body" id="quiz-content" <?php echo (empty($is_preview)) ? 'style="display:none;"' : '' ?>>
    <div class="container py-4">
        <?php if (!empty($is_preview)): ?>
            <div class="alert alert-warning border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center justify-content-between p-3">
                <div class="d-flex align-items-center">
                    <div class="bg-warning text-dark p-2 rounded-3 me-3">
                        <i class="bi bi-eye-fill fs-4"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0 text-dark">MODE PREVIEW (SIMULASI TAMPILAN SISWA)</h6>
                        <small class="text-dark opacity-75">Pengaturan limit soal &amp; acak diterapkan. Jawaban Anda tidak akan disimpan ke database.</small>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-dark rounded-pill px-3 fw-bold"
                        onclick="sessionStorage.removeItem('preview_timer_kuis_<?php echo (int) $kuis->id; ?>'); window.location.reload();"
                        title="Muat ulang untuk melihat kombinasi acak baru">
                        <i class="bi bi-shuffle me-1"></i>Acak Ulang
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-bold" onclick="window.close()">
                        <i class="bi bi-x-lg me-1"></i>Tutup Preview
                    </button>
                </div>
            </div>
        <?php endif; ?>
        <div class="row g-4">
            <!-- Sidebar (Timer & Nav) -->
            <div class="col-lg-3 order-1 order-lg-2">
                <div class="sticky-top" style="top: 100px;">
                    <div class="timer-card shadow-lg mb-4 reveal">
                        <div class="timer-label mb-1">WAKTU TERSISA</div>
                        <div id="countdown" class="timer-val">00:00</div>
                    </div>

                    <div class="bg-white p-4 rounded-4 shadow-sm border-0 reveal" style="animation-delay: 0.1s;">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold outfit text-dark mb-0">NAVIGASI</h6>
                            <span class="badge bg-light text-muted fw-normal" id="progress-text">0 /
                                <?php echo count($soal) ?></span>
                        </div>
                        <div class="nav-nomor">
                            <?php foreach ($soal as $i => $s): ?>
                                <div class="nomor-btn <?php echo $i == 0 ? 'active' : '' ?>" id="nav-<?php echo $i ?>"
                                    onclick="jumpTo(<?php echo $i ?>)" title="Soal <?php echo $i + 1 ?>"><?php echo $i + 1 ?></div>
                            <?php endforeach; ?>
                        </div>
                        <!-- Legenda warna navigasi -->
                        <div class="mt-3 pt-3 border-top">
                            <div class="d-flex flex-wrap gap-2">
                                <div class="d-flex align-items-center gap-1">
                                    <div style="width:12px;height:12px;border-radius:4px;background:#dcfce7;border:1px solid #86efac;"></div>
                                    <small class="text-muted" style="font-size:0.65rem;">Dijawab</small>
                                </div>
                                <div class="d-flex align-items-center gap-1">
                                    <div style="width:12px;height:12px;border-radius:4px;background:#fef3c7;border:1px solid #fcd34d;"></div>
                                    <small class="text-muted" style="font-size:0.65rem;">Ragu-ragu</small>
                                </div>
                                <div class="d-flex align-items-center gap-1">
                                    <div style="width:12px;height:12px;border-radius:4px;background:white;border:2px solid #f1f5f9;"></div>
                                    <small class="text-muted" style="font-size:0.65rem;">Belum</small>
                                </div>
                            </div>
                            <div id="ragu-summary" class="mt-2 d-none">
                                <div class="alert alert-warning border-0 rounded-3 py-2 px-3 mb-0" style="font-size:0.75rem;">
                                    <i class="bi bi-question-circle-fill me-1"></i>
                                    <span id="ragu-count">0</span> soal masih ragu-ragu
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content (Questions) -->
            <div class="col-lg-9 order-2 order-lg-1">
                <form id="formKuis" action="<?php echo base_url('home/submit_kuis') ?>" method="post">
                    <input type="hidden" name="kuis_id" value="<?php echo $kuis->id ?>">
                    <input type="hidden" name="is_cheating" id="is_cheating" value="0">
                    <input type="hidden" name="jumlah_pelanggaran" id="jumlah_pelanggaran" value="<?= isset($hasil->jumlah_pelanggaran) ? (int) $hasil->jumlah_pelanggaran : 0 ?>">
                    <div class="kerjakan-card reveal" style="animation-delay: 0.2s;">
                        <div class="d-flex justify-content-between align-items-start mb-5 border-bottom pb-4">
                            <div>
                                <h4 class="fw-bold outfit text-dark mb-1"><?php echo $kuis->judul ?></h4>
                                <div class="d-flex gap-2 align-items-center">
                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3">CAT
                                        Session</span>
                                    <span class="text-muted small">• Terpantau Real-time</span>
                                </div>
                            </div>
                            <div class="text-end d-none d-sm-block">
                                <span class="badge bg-dark rounded-pill px-3 py-2 fw-bold" id="current-info-badge">SOAL
                                    1 DARI <?php echo count($soal) ?></span>
                            </div>
                        </div>

                        <div class="soal-container mb-5">
                            <?php foreach ($soal as $i => $s): 
                                $tipe_soal = strtolower(trim((string)$s->tipe_soal));
                                if (empty($tipe_soal)) {
                                    $tipe_soal = (!empty($s->opsi_a) || !empty($s->opsi_b)) ? 'pilihan_ganda' : 'isian';
                                }
                                // Jika tercatat pilihan_ganda namun opsi A & B kosong, otomatis jadikan isian singkat
                                if ($tipe_soal == 'pilihan_ganda' && empty($s->opsi_a) && empty($s->opsi_b)) {
                                    $tipe_soal = 'isian';
                                }
                                $saved_for_soal = $saved_jawaban[$s->id] ?? ($saved_jawaban[(string) $s->id] ?? null);
                            ?>
                                <div class="soal-item <?php echo $i == 0 ? 'active' : '' ?>" id="soal-<?php echo $i ?>"
                                    data-type="<?php echo $tipe_soal ?>">
                                    <div class="mb-4">
                                        <div class="d-flex gap-3 mb-4">
                                            <span
                                                class="outfit fs-4 fw-bold text-primary opacity-25"><?php echo sprintf('%02d', $i + 1) ?></span>
                                            <div class="rich-content text-dark lh-base pt-1 flex-grow-1"><?php echo $s->pertanyaan ?></div>
                                        </div>

                                        <?php if (!empty($s->foto)): ?>
                                            <div class="text-center mb-4">
                                                <div class="image-zoom-trigger" data-zoom-src="<?php echo base_url('assets/kuis/' . $s->foto) ?>" data-zoom-title="Lampiran Gambar Soal <?php echo sprintf('%02d', $i + 1) ?>">
                                                    <img src="<?php echo base_url('assets/kuis/' . $s->foto) ?>" class="soal-foto zoomable-img"
                                                        alt="Assessment Illustration">
                                                    <span class="image-zoom-badge"><i class="bi bi-arrows-angle-expand me-1"></i> Klik untuk memperbesar</span>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <?php if ($tipe_soal == 'matching'):
                                        $data = json_decode($s->matching_data, true);
                                        $rights = ($data && isset($data['pairs'])) ? array_column($data['pairs'], 'right') : [];
                                        shuffle($rights);
                                        ?>
                                        <div class="bg-light p-4 rounded-4 border border-white">
                                            <p class="extra-small fw-bold text-muted text-uppercase mb-4 letter-spacing-1">
                                                Hubungkan Item Berikut:</p>
                                            <?php if ($data && isset($data['pairs'])): foreach ($data['pairs'] as $index => $p): ?>
                                                <div class="row g-3 mb-4 align-items-center">
                                                    <div class="col-5">
                                                        <div class="p-3 bg-white shadow-sm border-0 rounded-4 fw-bold small">
                                                            <?php echo $p['left'] ?></div>
                                                    </div>
                                                    <div class="col-1 text-center text-muted"> <i class="bi bi-link fs-4"></i>
                                                    </div>
                                                    <div class="col-6">
                                                        <select name="jawaban[<?php echo $s->id ?>][<?php echo $index ?>]"
                                                            class="form-select shadow-sm matching-select matching-input"
                                                            data-number="<?php echo $i ?>" required>
                                                            <option value="">Pilih Pasangan...</option>
                                                            <?php foreach ($rights as $r): ?>
                                                                <option value="<?php echo htmlspecialchars($r) ?>" <?= is_array($saved_for_soal) && isset($saved_for_soal[$index]) && $saved_for_soal[$index] == $r ? 'selected' : '' ?>><?php echo htmlspecialchars($r) ?></option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            <?php endforeach; endif; ?>
                                        </div>

                                    <?php elseif ($tipe_soal == 'essai' || $tipe_soal == 'essay' || $tipe_soal == 'uraian'): ?>
                                        <div class="bg-light p-4 rounded-4 border border-white mb-4">
                                            <label
                                                class="form-label fw-bold text-muted small text-uppercase mb-3 d-block">Jawaban
                                                Essai / Uraian:</label>
                                            <textarea name="jawaban[<?php echo $s->id ?>]"
                                                class="form-control rounded-4 border-0 shadow-sm px-4 py-3 fw-medium isian-input"
                                                rows="5" placeholder="Tuliskan jawaban lengkap Anda di sini..."
                                                data-number="<?php echo $i ?>"><?= htmlspecialchars(is_string($saved_for_soal) ? $saved_for_soal : '') ?></textarea>
                                            <small class="text-muted mt-2 d-block"><i class="bi bi-pencil-square me-1"></i>
                                                Gunakan kalimat yang jelas dan mudah dipahami.</small>
                                        </div>

                                    <?php elseif ($tipe_soal == 'benar_salah'): ?>
                                        <div class="row g-3 mt-1">
                                            <div class="col-6">
                                                <input type="radio" name="jawaban[<?php echo $s->id ?>]" value="A" id="soal_<?php echo $s->id ?>_A" class="opsi-radio d-none" data-number="<?php echo $i ?>" <?= $saved_for_soal == 'A' ? 'checked' : '' ?>>
                                                <label class="btn btn-outline-success w-100 py-3 fw-bold rounded-4 label-bs" for="soal_<?php echo $s->id ?>_A">
                                                    <i class="bi bi-check-lg fs-4 d-block mb-1"></i> BENAR
                                                </label>
                                            </div>
                                            <div class="col-6">
                                                <input type="radio" name="jawaban[<?php echo $s->id ?>]" value="B" id="soal_<?php echo $s->id ?>_B" class="opsi-radio d-none" data-number="<?php echo $i ?>" <?= $saved_for_soal == 'B' ? 'checked' : '' ?>>
                                                <label class="btn btn-outline-danger w-100 py-3 fw-bold rounded-4 label-bs" for="soal_<?php echo $s->id ?>_B">
                                                    <i class="bi bi-x-lg fs-4 d-block mb-1"></i> SALAH
                                                </label>
                                            </div>
                                        </div>
                                    <?php elseif ($tipe_soal == 'ceklis'): ?>
                                        <div class="row g-2">
                                            <?php 
                                            $opsi_list = [];
                                            foreach (['A', 'B', 'C', 'D', 'E'] as $o) {
                                                if (!empty($s->{'opsi_' . strtolower($o)})) {
                                                    $opsi_list[] = ['key' => $o, 'text' => $s->{'opsi_' . strtolower($o)}];
                                                }
                                            }
                                            if (!empty($kuis->random_opsi)) shuffle($opsi_list);
                                            
                                            foreach ($opsi_list as $index => $opt): 
                                                $o = $opt['key'];
                                            ?>
                                                <div class="col-12">
                                                    <input type="checkbox" name="jawaban[<?php echo $s->id ?>][]"
                                                        value="<?php echo $o ?>" id="soal_<?php echo $s->id ?>_<?php echo $o ?>"
                                                        class="opsi-checkbox" data-number="<?php echo $i ?>"
                                                        <?= is_array($saved_for_soal) && in_array($o, $saved_for_soal) ? 'checked' : '' ?>>
                                                    <label class="opsi-label fw-bold d-flex align-items-center"
                                                        for="soal_<?php echo $s->id ?>_<?php echo $o ?>">
                                                        <div class="mcma-check me-3">
                                                            <i class="bi bi-check-lg"></i>
                                                        </div>
                                                        <span
                                                            class="flex-grow-1"><?php echo $opt['text'] ?></span>
                                                    </label>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>

                                    <?php elseif (($tipe_soal == 'pilihan_ganda' || !empty($s->opsi_a)) && (!empty($s->opsi_a) || !empty($s->opsi_b))): ?> <!-- Case for MCQs -->
                                        <div class="row g-2">
                                            <?php 
                                            $opsi_list = [];
                                             foreach (['A', 'B', 'C', 'D', 'E'] as $o) {
                                                 if (!empty($s->{'opsi_' . strtolower($o)})) {
                                                     $opsi = ['key' => $o, 'text' => $s->{'opsi_' . strtolower($o)}];
                                                     if (!empty($s->{'opsi_' . strtolower($o) . '_foto'})) {
                                                         $opsi['foto'] = $s->{'opsi_' . strtolower($o) . '_foto'};
                                                     }
                                                     $opsi_list[] = $opsi;
                                                 }
                                             }
                                             if (!empty($kuis->random_opsi)) shuffle($opsi_list);
                                             
                                             $letters = ['A', 'B', 'C', 'D', 'E'];
                                             foreach ($opsi_list as $index => $opt): 
                                                 $o = $opt['key'];
                                                 $visual_letter = $letters[$index];
                                             ?>
                                                 <div class="col-12">
                                                     <input type="radio" name="jawaban[<?php echo $s->id ?>]"
                                                         value="<?php echo $o ?>" id="soal_<?php echo $s->id ?>_<?php echo $o ?>"
                                                         class="opsi-radio" data-number="<?php echo $i ?>"
                                                         <?= $saved_for_soal == $o ? 'checked' : '' ?>>
                                                     <label class="opsi-label fw-bold d-flex align-items-center"
                                                         for="soal_<?php echo $s->id ?>_<?php echo $o ?>">
                                                         <div class="me-3 bg-light rounded-circle text-center d-flex align-items-center justify-content-center"
                                                             style="width:30px; height:30px; font-size:12px;"><?php echo $visual_letter ?></div>
                                                         <span
                                                             class="flex-grow-1"><?php echo $opt['text'] ?></span>
                                                     </label>
<?php if (!empty($opt['foto'])): ?>
    <div class="mt-2">
        <div class="image-zoom-trigger position-relative d-inline-block" data-zoom-src="<?= base_url('assets/kuis/' . $opt['foto']) ?>" data-zoom-title="Gambar Opsi <?= $visual_letter ?> - Soal <?= sprintf('%02d', $i + 1) ?>">
            <img src="<?= base_url('assets/kuis/' . $opt['foto']) ?>" class="zoomable-img" alt="Option Image" style="max-height: 80px; border-radius: 6px;" loading="lazy" />
            <span class="image-zoom-badge-sm"><i class="bi bi-zoom-in"></i> Zoom</span>
        </div>
    </div>
<?php endif; ?>
                                                 </div>
                                             <?php endforeach; ?>
                                         </div>

                                    <?php else: ?> <!-- Fallback for ALL other cases (treated as ISIAN by default) -->
                                        <div class="bg-light p-4 rounded-4 border border-white mb-4">
                                            <label
                                                class="form-label fw-bold text-muted small text-uppercase mb-3 d-block">
                                                <i class="bi bi-pencil-fill me-1 text-primary"></i> Jawaban Isian Singkat:
                                            </label>
                                            <?php if (isset($s->bahasa) && strtolower($s->bahasa) == 'english'): ?>
                                                <div class="bg-light p-4 rounded-4 border border-white mb-4">
                                                    <p class="text-danger fw-bold">Soal bahasa Inggris tidak dapat diunggah.</p>
                                                </div>
                                            <?php else: ?>
                                                <input type="text" name="jawaban[<?php echo $s->id ?>]"
                                                    class="form-control form-control-lg rounded-pill border-0 shadow-sm px-4 py-3 fw-bold isian-input"
                                                    placeholder="Ketik jawaban singkat / angka di sini..." data-number="<?php echo $i ?>"
                                                    value="<?= htmlspecialchars(is_string($saved_for_soal) ? $saved_for_soal : '') ?>"
                                                    autocomplete="off">
                                                <small class="text-muted mt-2 d-block"><i class="bi bi-info-circle me-1"></i>
                                                    Ketik jawaban Anda secara singkat (huruf atau angka).</small>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Navigation Footer -->
                        <div class="d-flex flex-column gap-3">
                            <div class="d-flex justify-content-between align-items-center border-top pt-4">
                                <button type="button" class="btn btn-outline-dark rounded-pill px-4 fw-bold" id="btn-prev"
                                    style="display:none; transition: 0.3s;">
                                    <i class="bi bi-arrow-left me-2"></i> KEMBALI
                                </button>
                                <div class="d-flex align-items-center gap-2 ms-auto">
                                    <button type="button" class="btn btn-outline-warning btn-ragu rounded-pill px-3 fw-bold" id="btn-ragu"
                                        onclick="toggleRagu()" title="Tandai soal ini sebagai ragu-ragu">
                                        <i class="bi bi-question-circle me-1"></i> Ragu-ragu
                                    </button>
                                    <button type="button" class="btn btn-primary rounded-pill px-5 fw-bold shadow-lg"
                                        id="btn-next" style="transition: 0.3s; background: #0f172a; border: none;">
                                        LANJUT <i class="bi bi-arrow-right ms-2"></i>
                                    </button>
                                    <button type="button" class="btn btn-success rounded-pill px-5 fw-bold shadow-lg"
                                        id="btn-submit" style="display:none; transition: 0.3s;"
                                        onclick="handleSubmit()">
                                        SELESAI <i class="bi bi-send-fill ms-2"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Zoom Gambar Soal (CAT Session) -->
<div class="modal fade" id="modalZoomImage" tabindex="-1" aria-labelledby="modalZoomImageLabel" aria-hidden="true" style="z-index: 99999;">
    <div class="modal-dialog modal-dialog-centered modal-xl modal-fullscreen-md-down" style="max-width: 95vw; max-height: 95vh;">
        <div class="modal-content border-0 shadow-2xl overflow-hidden" style="border-radius: 24px; background: rgba(15, 23, 42, 0.96); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); color: white; border: 1px solid rgba(255, 255, 255, 0.12) !important;">
            
            <!-- Modal Header -->
            <div class="modal-header border-bottom border-white border-opacity-10 py-2.5 px-3 px-md-4 d-flex align-items-center justify-content-between" style="background: rgba(0, 0, 0, 0.25);">
                <div class="d-flex align-items-center gap-2.5 overflow-hidden me-2">
                    <div class="d-flex align-items-center justify-content-center rounded-3 bg-primary bg-opacity-25 text-primary border border-primary border-opacity-25" style="width: 36px; height: 36px; min-width: 36px;">
                        <i class="bi bi-image fs-6 text-info"></i>
                    </div>
                    <div class="text-truncate">
                        <h6 class="modal-title fw-bold text-white text-truncate mb-0" id="modalZoomImageLabel" style="font-size: 0.95rem; letter-spacing: -0.2px;">
                            Pratinjau Gambar Soal
                        </h6>
                        <small class="text-white-50 d-block" style="font-size: 0.72rem;">Klik gambar 2x atau gunakan tombol kontrol untuk memperbesar</small>
                    </div>
                </div>
                
                <!-- Zoom Controls & Close -->
                <div class="d-flex align-items-center gap-2">
                    <!-- Control buttons group -->
                    <div class="btn-group bg-dark bg-opacity-60 p-1 rounded-pill border border-white border-opacity-10 shadow-sm d-none d-sm-inline-flex">
                        <button type="button" class="btn btn-sm btn-outline-light border-0 rounded-pill px-2.5 py-1" onclick="zoomImageDelta(-0.25)" title="Perkecil Zoom (-)">
                            <i class="bi bi-zoom-out"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-light border-0 rounded-pill px-2.5 py-1 fw-bold" onclick="resetZoomImage()" title="Reset Ukuran (100%)">
                            <span id="zoomLevelText" style="font-size: 0.75rem;">100%</span>
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-light border-0 rounded-pill px-2.5 py-1" onclick="zoomImageDelta(0.25)" title="Perbesar Zoom (+)">
                            <i class="bi bi-zoom-in"></i>
                        </button>
                    </div>

                    <!-- Open Original in New Tab -->
                    <a href="#" target="_blank" id="btnZoomNewTab" class="btn btn-sm btn-outline-light border-white border-opacity-20 rounded-pill px-3 py-1.5 d-none d-md-inline-flex align-items-center gap-1.5 shadow-sm" style="font-size: 0.78rem;" title="Buka gambar di tab baru">
                        <i class="bi bi-box-arrow-up-right"></i>
                        <span>Buka Penuh</span>
                    </a>

                    <!-- Close Button -->
                    <button type="button" class="btn btn-sm btn-light rounded-circle d-flex align-items-center justify-content-center shadow-sm" data-bs-dismiss="modal" aria-label="Close" style="width: 34px; height: 34px; margin-left: 2px;">
                        <i class="bi bi-x-lg text-dark fw-bold" style="font-size: 0.9rem;"></i>
                    </button>
                </div>
            </div>

            <!-- Modal Body: Interactive Pan & Zoom Viewport -->
            <div class="modal-body p-0 position-relative d-flex align-items-center justify-content-center" style="min-height: 420px; height: 68vh; overflow: hidden; background: #070a10;">
                
                <div id="zoomImageWrapper" style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden; cursor: grab; user-select: none;">
                    <img id="zoomTargetImage" src="" alt="Zoomed Question Image" style="max-height: 90%; max-width: 90%; object-fit: contain; transition: transform 0.15s ease-out; transform-origin: center center; pointer-events: auto; will-change: transform; border-radius: 8px;">
                </div>

                <!-- Floating Mobile Zoom Controls (visible on small screens) -->
                <div class="position-absolute bottom-0 start-50 translate-middle-x mb-3 d-flex d-sm-none align-items-center gap-2 bg-dark bg-opacity-80 px-3 py-1.5 rounded-pill border border-white border-opacity-25 shadow-lg" style="backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); z-index: 10;">
                    <button type="button" class="btn btn-sm text-white p-1" onclick="zoomImageDelta(-0.25)"><i class="bi bi-zoom-out fs-5"></i></button>
                    <span id="zoomLevelTextMobile" class="text-white px-2 fw-bold" style="font-size: 0.8rem;">100%</span>
                    <button type="button" class="btn btn-sm text-white p-1" onclick="zoomImageDelta(0.25)"><i class="bi bi-zoom-in fs-5"></i></button>
                    <button type="button" class="btn btn-sm text-white-50 p-1 ms-1 border-start border-white border-opacity-25 ps-2" onclick="resetZoomImage()" title="Reset"><i class="bi bi-arrow-counterclockwise fs-6"></i></button>
                </div>

                <!-- Pan Hint Overlay -->
                <div id="zoomPanHint" class="position-absolute top-0 start-50 translate-middle-x mt-3 px-3 py-1 bg-black bg-opacity-60 rounded-pill text-white-50 border border-white border-opacity-10 d-none" style="font-size: 0.72rem; pointer-events: none; z-index: 10;">
                    <i class="bi bi-arrows-move me-1"></i> Klik & seret untuk menggeser gambar
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer border-top border-white border-opacity-10 py-2 px-3 px-md-4 d-flex justify-content-between align-items-center" style="background: rgba(0, 0, 0, 0.35);">
                <div class="text-white-50 d-flex align-items-center gap-2" style="font-size: 0.76rem;">
                    <i class="bi bi-info-circle text-info"></i>
                    <span class="d-none d-md-inline">Gunakan scroll mouse atau cubit layar untuk zoom. Drag/geser untuk memindahkan posisi gambar.</span>
                    <span class="d-inline d-md-none">Cubit layar untuk zoom & geser gambar.</span>
                </div>
                <button type="button" class="btn btn-sm btn-secondary rounded-pill px-4 py-1.5 fw-semibold" data-bs-dismiss="modal" style="font-size: 0.82rem;">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>


<script>
    // Global Quiz Config
    const isPreview = <?php echo !empty($is_preview) ? 'true' : 'false'; ?>;
    const _serverRemaining = <?php echo (int) $remaining_seconds; ?>;
    const _previewStorageKey = 'preview_timer_kuis_<?php echo (int) $kuis->id; ?>';

    // Di preview: pakai sessionStorage agar tidak reset saat reload
    let remainingSeconds;
    if (isPreview) {
        const stored = sessionStorage.getItem(_previewStorageKey);
        remainingSeconds = stored !== null ? parseInt(stored) : _serverRemaining;
    } else {
        remainingSeconds = _serverRemaining;
    }

    let currentStep = 0;
    const totalSoal = <?php echo (int) count($soal); ?>;
    let timerStarted = false;
    const autosaveUrl = "<?php echo base_url('home/autosave_kuis') ?>";
    const disqualifyUrl = "<?php echo base_url('home/diskualifikasi_kuis') ?>";
    const cekAksesUrl = "<?php echo base_url('home/cek_akses_kuis') ?>";
    const redirectHomeUrl = "<?php echo base_url('home') ?>";
    const kuisId = <?php echo (int) $kuis->id; ?>;
    let hasUnsavedChanges = false;

    function enterFullscreen() {
        if (isPreview) return;
        const elem = document.documentElement;
        if (elem.requestFullscreen) {
            elem.requestFullscreen().catch(err => console.log(err));
        } else if (elem.webkitRequestFullscreen) { /* Safari */
            elem.webkitRequestFullscreen().catch(err => console.log(err));
        } else if (elem.msRequestFullscreen) { /* IE11 */
            elem.msRequestFullscreen().catch(err => console.log(err));
        }
    }

    function prosesVerifikasiToken() {
        console.log("Verifying token/access...");
        const inputEl = document.getElementById('token_input');
        
        <?php if (!empty($kuis->token)): ?>
        if (!inputEl) return;
        const inputVal = inputEl.value.replace(/\s+/g, '').toUpperCase();
        const actualVal = "<?php echo trim($kuis->token); ?>".replace(/\s+/g, '').toUpperCase();

        if (inputVal !== actualVal) {
            alert("Token Salah! Kode yang Anda masukkan tidak sesuai.");
            return;
        }
        <?php endif; ?>

        const btn = document.querySelector('button[onclick="prosesVerifikasiToken()"]');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = 'MEMERIKSA AKSES <span class="spinner-border spinner-border-sm ms-2"></span>';
        }

        // Panggil layar penuh harus di dalam event user click (sinkron)
        enterFullscreen();

        $.ajax({
            url: cekAksesUrl,
            type: 'POST',
            dataType: 'json',
            data: { kuis_id: kuisId }
        }).done(function (response) {
            if (!response || response.allowed === false) {
                const message = response && response.message ? response.message : 'Akses kuis ditolak.';
                alert(message);
                window.location.href = redirectHomeUrl;
                return;
            }

            const ts = document.getElementById('token-screen');
            const qc = document.getElementById('quiz-content');

            if (ts) ts.style.setProperty('display', 'none', 'important');
            if (qc) qc.style.setProperty('display', 'block', 'important');

            console.log("Verification success. Starting systems...");
            try {
                startTimer();
                updateNav();
            } catch (err) {
                console.error("Non-critical initialization error:", err);
            }
        }).fail(function () {
            alert('Gagal memeriksa akses kuis. Silakan coba lagi.');
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = 'VERIFIKASI & MULAI <i class="bi bi-arrow-right-short"></i>';
            }
        }).always(function () {
            if (btn && window.location.href === redirectHomeUrl) {
                return;
            }
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = 'VERIFIKASI & MULAI <i class="bi bi-arrow-right-short"></i>';
            }
        });
    }

    $(document).ready(function () {
        $('#token_input').on('keypress', function (e) {
            if (e.which == 13) {
                e.preventDefault();
                prosesVerifikasiToken();
            }
        });
    });



    // --- RAGU-RAGU LOGIC ---
    const raguSet = new Set(); // menyimpan index soal yang ditandai ragu-ragu

    function toggleRagu() {
        if (raguSet.has(currentStep)) {
            raguSet.delete(currentStep);
            $('#btn-ragu').removeClass('active-ragu');
            $('#btn-ragu').html('<i class="bi bi-question-circle me-1"></i> Ragu-ragu');
        } else {
            raguSet.add(currentStep);
            $('#btn-ragu').addClass('active-ragu');
            $('#btn-ragu').html('<i class="bi bi-question-circle-fill me-1"></i> Ditandai Ragu');
        }
        applyRaguClass(currentStep);
        updateRaguSummary();
    }

    function applyRaguClass(index) {
        const navBtn = $('#nav-' + index);
        if (raguSet.has(index)) {
            navBtn.addClass('ragu');
        } else {
            navBtn.removeClass('ragu');
        }
    }

    function updateRaguSummary() {
        const count = raguSet.size;
        if (count > 0) {
            $('#ragu-count').text(count);
            $('#ragu-summary').removeClass('d-none');
        } else {
            $('#ragu-summary').addClass('d-none');
        }
    }
    // --- END RAGU-RAGU LOGIC ---

    function jumpTo(index) {
        currentStep = index;
        updateNav();
    }
    $('#btn-next').click(function () { if (currentStep < totalSoal - 1) { saveProgress(false); currentStep++; updateNav(); } });
    $('#btn-prev').click(function () { if (currentStep > 0) { saveProgress(false); currentStep--; updateNav(); } });

    function updateNav() {
        // override nav to also update ragu button state
        $('.soal-item').removeClass('active');
        const nextSoal = $('#soal-' + currentStep);
        nextSoal.addClass('active');

        $('.nomor-btn').removeClass('active');
        $('#nav-' + currentStep).addClass('active');

        $('#current-info-badge').text('SOAL ' + (currentStep + 1) + ' DARI ' + totalSoal);

        updateProgressText();

        if (currentStep === 0) $('#btn-prev').addClass('invisible'); else $('#btn-prev').removeClass('invisible').show();

        if (currentStep === totalSoal - 1) {
            $('#btn-next').hide();
            $('#btn-submit').show();
        } else {
            $('#btn-next').show();
            $('#btn-submit').hide();
        }

        // Update ragu button state
        if (raguSet.has(currentStep)) {
            $('#btn-ragu').addClass('active-ragu').html('<i class="bi bi-question-circle-fill me-1"></i> Ditandai Ragu');
        } else {
            $('#btn-ragu').removeClass('active-ragu').html('<i class="bi bi-question-circle me-1"></i> Ragu-ragu');
        }
    }

    function updateProgressText() {
        const filledCount = $('.nomor-btn.filled').length;
        $('#progress-text').text(filledCount + ' / ' + totalSoal);
    }

    function refreshFilledNav() {
        $('.soal-item').each(function () {
            const num = $(this).find('[data-number]').first().data('number');
            if (num === undefined) return;

            const hasChecked = $(this).find('input[type="radio"]:checked, input[type="checkbox"]:checked').length > 0;
            const hasText = $(this).find('input[type="text"], textarea').filter(function () {
                return $(this).val().toString().trim() !== '';
            }).length > 0;
            const hasSelect = $(this).find('select').filter(function () {
                return $(this).val() && $(this).val().toString().trim() !== '';
            }).length > 0;

            $('#nav-' + num).toggleClass('filled', hasChecked || hasText || hasSelect);
        });
        updateProgressText();
    }

    function handleSubmit() {
        const raguList = Array.from(raguSet).map(i => i + 1);
        if (raguList.length > 0) {
            Swal.fire({
                title: 'Masih Ada Soal Ragu-ragu!',
                html: `<p class="text-muted mb-3">Anda menandai <b class="text-warning">${raguList.length} soal</b> sebagai ragu-ragu:</p>
                       <div class="d-flex flex-wrap gap-2 justify-content-center mb-3">
                           ${raguList.map(n => `<span class="badge" style="background:#fef3c7;color:#92400e;border:1px solid #fcd34d;font-size:1rem;padding:8px 12px;border-radius:10px;">${n}</span>`).join('')}
                       </div>
                       <p class="text-muted small">Apakah Anda ingin kembali untuk memeriksa, atau tetap selesaikan kuis?</p>`,
                icon: 'warning',
                showDenyButton: true,
                showCancelButton: false,
                confirmButtonText: '<i class="bi bi-send-fill me-1"></i> Ya, Kirim Sekarang',
                denyButtonText: '<i class="bi bi-arrow-left me-1"></i> Kembali Periksa',
                confirmButtonColor: '#16a34a',
                denyButtonColor: '#64748b',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    window.onbeforeunload = null;
                    saveProgress(true);
                    document.getElementById('formKuis').submit();
                } else if (result.isDenied) {
                    // Langsung navigasi ke soal ragu-ragu pertama
                    jumpTo(Array.from(raguSet)[0]);
                }
            });
        } else {
            Swal.fire({
                title: 'Kirim Jawaban?',
                text: 'Apakah Anda yakin ingin mengakhiri kuis dan mengirimkan jawaban?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Kirim!',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#16a34a',
                cancelButtonColor: '#64748b',
            }).then((result) => {
                if (result.isConfirmed) {
                    window.onbeforeunload = null;
                    saveProgress(true);
                    document.getElementById('formKuis').submit();
                }
            });
        }
    }

    let autosaveTimer = null;
    function saveProgress(useBeacon = false) {
        if (isPreview) return;
        const form = document.getElementById('formKuis');
        if (!form) return;
        if (!hasUnsavedChanges && !useBeacon) return;

        const formData = new FormData(form);
        if (useBeacon && navigator.sendBeacon) {
            navigator.sendBeacon(autosaveUrl, formData);
            hasUnsavedChanges = false;
            return;
        }

        fetch(autosaveUrl, {
            method: 'POST',
            body: formData,
            keepalive: useBeacon
        }).then(() => {
            hasUnsavedChanges = false;
        }).catch(() => {});
    }

    function lockQuizAsDisqualified() {
        if (isPreview) return;
        const form = document.getElementById('formKuis');
        if (!form) return;

        const formData = new FormData(form);
        if (navigator.sendBeacon) {
            navigator.sendBeacon(disqualifyUrl, formData);
            return;
        }

        fetch(disqualifyUrl, {
            method: 'POST',
            body: formData,
            keepalive: true
        }).catch(() => {});
    }

    function scheduleAutosave() {
        clearTimeout(autosaveTimer);
        autosaveTimer = setTimeout(() => saveProgress(false), 10000);
    }

    $(document).on('change input', '.opsi-radio, .opsi-checkbox, .matching-input, .isian-input', function () {
        const num = $(this).data('number');
        const soal = $('#soal-' + num);
        const hasChecked = soal.find('input[type="radio"]:checked, input[type="checkbox"]:checked').length > 0;
        const hasText = soal.find('input[type="text"], textarea').filter(function () {
            return $(this).val().toString().trim() !== '';
        }).length > 0;
        const hasSelect = soal.find('select').filter(function () {
            return $(this).val() && $(this).val().toString().trim() !== '';
        }).length > 0;

        $('#nav-' + num).toggleClass('filled', hasChecked || hasText || hasSelect);
        updateProgressText();
        hasUnsavedChanges = true;
        scheduleAutosave();
    });

    function renderCountdown() {
        const displayMin = Math.floor(remainingSeconds / 60).toString().padStart(2, '0');
        const displaySec = (remainingSeconds % 60).toString().padStart(2, '0');
        document.getElementById('countdown').innerText = displayMin + ":" + displaySec;

        if (remainingSeconds <= 60) {
            $('.timer-card').css('background', 'linear-gradient(135deg, #f43f5e 0%, #9f1239 100%)');
        }

        // Simpan ke sessionStorage agar preview tidak reset saat reload
        if (isPreview) {
            sessionStorage.setItem(_previewStorageKey, remainingSeconds);
        }
    }

    function startTimer() {
        if (timerStarted) return;
        timerStarted = true;
        renderCountdown();

        const countdown = setInterval(function () {
            if (remainingSeconds <= 0) {
                clearInterval(countdown);
                Swal.fire({
                    title: 'Waktu Habis!',
                    text: 'Kuis Anda akan otomatis terkirim.',
                    icon: 'warning',
                    timer: 3000,
                    showConfirmButton: false
                }).then(() => { autoSubmit(); });
                return;
            }

            remainingSeconds--;
            renderCountdown();
        }, 1000);
    }

    // Auto-start if no token or in preview mode
    <?php if (empty($kuis->token) || !empty($is_preview)): ?>
        window.addEventListener('load', function() {
            startTimer();
            updateNav();
        });
    <?php endif; ?>

    function autoSubmit() {
        window.onbeforeunload = null;
        saveProgress(true);
        document.getElementById('formKuis').submit();
    }

    // --- ANTI-CHEATING LOGIC ---
    let violationCount = <?= isset($hasil->jumlah_pelanggaran) ? (int) $hasil->jumlah_pelanggaran : 0 ?>;
    const maxViolations = <?= isset($kuis->max_pelanggaran) && (int) $kuis->max_pelanggaran > 0 ? (int) $kuis->max_pelanggaran : 3 ?>; // Batas maksimal pindah tab/jendela (dinamis per kuis)
    let lastViolationTime = 0; // Tracker untuk mencegah deteksi ganda (pindah tab & blur bersamaan)

    function detectCheating(reason) {
        if (isPreview) return;
        if (!timerStarted) return; // Hanya deteksi jika ujian sudah dimulai

        // Mencegah deteksi ganda dalam waktu 1 detik
        let currentTime = new Date().getTime();
        if (currentTime - lastViolationTime < 1000) return;
        
        lastViolationTime = currentTime;
        violationCount++;
        
        let pesanPeringatan = reason || "Terdeteksi meninggalkan halaman ujian!";
        $('#jumlah_pelanggaran').val(violationCount);

        // Simpan catatan pelanggaran ke hasil kuis meskipun belum mencapai batas banned
        $.post('<?= base_url('home/catat_pelanggaran_kuis') ?>', {
            kuis_id: <?= (int) $kuis->id ?>,
            jumlah_pelanggaran: violationCount,
            alasan: pesanPeringatan
        });
        
        if (violationCount >= maxViolations) {
            $('#is_cheating').val(1); // Tandai sebagai kecurangan
            lockQuizAsDisqualified();
            
            <?php if (!isset($kuis->require_guru_izin) || (int)$kuis->require_guru_izin === 1): ?>
            Swal.fire({
                title: 'DISKUALIFIKASI!',
                text: 'Anda terlalu sering melakukan pelanggaran (Split Screen / Pindah Aplikasi). Kuis dihentikan dan jawaban Anda dikirim otomatis.',
                icon: 'error',
                showConfirmButton: false,
                timer: 4000,
                allowOutsideClick: false
            }).then(() => {
                autoSubmit(); 
            });
            <?php else: ?>
            Swal.fire({
                title: 'UJIAN DIHENTIKAN!',
                text: 'Terdeteksi pelanggaran (Split Screen / Pindah Aplikasi). Anda dikeluarkan dari ujian, namun waktu terus berjalan. Silakan masuk kembali dengan token kuis.',
                icon: 'warning',
                confirmButtonText: 'Kembali ke Beranda',
                confirmButtonColor: '#d33',
                allowOutsideClick: false
            }).then(() => {
                window.location.href = "<?= base_url('home') ?>"; 
            });
            <?php endif; ?>
        } else {
            Swal.fire({
                title: 'PERINGATAN DETEKSI!',
                html: `${pesanPeringatan}<br>Pelanggaran: <b class="text-danger">${violationCount} dari ${maxViolations}</b><br><br><small>Mohon fokus pada soal. Jika mencapai batas maksimal, kuis akan terkirim secara paksa.</small>`,
                icon: 'warning',
                confirmButtonText: 'SAYA MENGERTI & KEMBALI',
                confirmButtonColor: '#0f172a',
                allowOutsideClick: false
            }).then(() => {
                // Paksa kembali fullscreen setelah mengerti
                enterFullscreen();
            });
        }
    }

    // Deteksi Pindah Tab
    document.addEventListener("visibilitychange", function() {
        if (document.visibilityState === 'hidden') {
            detectCheating("Terdeteksi pindah tab atau menyembunyikan halaman ujian!");
        }
    });

    // Deteksi Pindah Jendela/Aplikasi (Blur)
    window.addEventListener("blur", function(e) {
        // Abaikan event blur jika pengguna menggunakan iOS (iPhone/iPad)
        // karena Safari di iOS sering memberikan false positive pada event window blur
        // (misalnya saat scroll, address bar mengecil, atau keyboard muncul)
        const isIOS = /iPad|iPhone|iPod/.test(navigator.userAgent) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
        if (isIOS) return;

        setTimeout(() => {
            if (!document.hasFocus()) {
                detectCheating("Terdeteksi pindah aplikasi / jendela lain!");
            }
        }, 200);
    });

    // Deteksi Keluar Fullscreen (Split Screen di HP/PC)
    document.addEventListener("fullscreenchange", function() {
        if (!document.fullscreenElement && timerStarted) {
            detectCheating("Terdeteksi keluar dari mode Layar Penuh / Split Screen!");
        }
    });
    document.addEventListener("webkitfullscreenchange", function() {
        if (!document.webkitFullscreenElement && timerStarted) {
            detectCheating("Terdeteksi keluar dari mode Layar Penuh / Split Screen!");
        }
    });

    // Deteksi Resize Drastis (Jaga-jaga Split Screen tanpa exit fullscreen API)
    let initialWidth = window.innerWidth;
    let initialHeight = window.innerHeight;
    window.addEventListener('resize', function() {
        if (isPreview || !timerStarted) return;
        
        let currentWidth = window.innerWidth;
        let currentHeight = window.innerHeight;
        
        // Cek jika hanya rotasi HP (width dan height saling tertukar kira-kira)
        if ((Math.abs(currentWidth - initialHeight) < 50) && (Math.abs(currentHeight - initialWidth) < 50)) {
            initialWidth = currentWidth;
            initialHeight = currentHeight;
            return;
        }
        
        let widthDiff = Math.abs(initialWidth - currentWidth);
        // Jika lebar berkurang drastis (>20%), kemungkinan split screen
        if (widthDiff > (initialWidth * 0.20)) {
            detectCheating("Terdeteksi melakukan Split Screen / Mengubah ukuran jendela!");
            initialWidth = currentWidth;
            initialHeight = currentHeight;
        }
    });
    // --- END ANTI-CHEATING LOGIC ---

    window.addEventListener('load', function () {
        refreshFilledNav();
        renderCountdown();
    });

    window.onbeforeunload = function () {
        if (isPreview) return;
        if (timerStarted) {
            saveProgress(true);
            return "Kuis sedang berlangsung!";
        }
    };
    document.getElementById('formKuis').onsubmit = function (e) {
        if (isPreview) {
            if (e) e.preventDefault();
            Swal.fire({
                title: 'Simulasi Selesai!',
                text: 'Ini adalah mode preview. Di akun siswa asli, jawaban akan langsung terkirim dan dinilai otomatis.',
                icon: 'success',
                confirmButtonText: 'Tutup Preview',
                confirmButtonColor: '#0f172a'
            }).then(() => {
                window.close();
            });
            return false;
        }
        window.onbeforeunload = null;
        saveProgress(true);
    };

    // ==========================================
    // IMAGE ZOOM MODAL LOGIC (CAT SESSION)
    // ==========================================
    let currentZoomScale = 1.0;
    let panX = 0;
    let panY = 0;
    let isPanning = false;
    let startMouseX = 0;
    let startMouseY = 0;
    let startPanX = 0;
    let startPanY = 0;
    let panHintTimeout = null;

    function openImageZoomModal(src, title) {
        if (!src) return;
        const modalEl = document.getElementById('modalZoomImage');
        if (!modalEl) return;

        const targetImg = document.getElementById('zoomTargetImage');
        const titleEl = document.getElementById('modalZoomImageLabel');
        const newTabBtn = document.getElementById('btnZoomNewTab');

        if (titleEl) {
            titleEl.textContent = title || 'Pratinjau Gambar Soal';
        }
        if (targetImg) {
            targetImg.src = src;
        }
        if (newTabBtn) {
            newTabBtn.href = src;
        }

        // Reset zoom & pan
        resetZoomImage();

        const bsModal = bootstrap.Modal.getOrCreateInstance(modalEl);
        bsModal.show();
    }

    function updateZoomDisplay() {
        const targetImg = document.getElementById('zoomTargetImage');
        const wrapper = document.getElementById('zoomImageWrapper');
        const panHint = document.getElementById('zoomPanHint');
        const percentText = Math.round(currentZoomScale * 100) + '%';

        const txtDesktop = document.getElementById('zoomLevelText');
        const txtMobile = document.getElementById('zoomLevelTextMobile');
        if (txtDesktop) txtDesktop.textContent = percentText;
        if (txtMobile) txtMobile.textContent = percentText;

        if (targetImg) {
            targetImg.style.transform = `translate(${panX}px, ${panY}px) scale(${currentZoomScale})`;
        }
        if (wrapper) {
            wrapper.style.cursor = currentZoomScale > 1.0 ? (isPanning ? 'grabbing' : 'grab') : 'zoom-in';
        }

        // Show pan hint when zoomed in
        if (panHint) {
            if (currentZoomScale > 1.0) {
                panHint.classList.remove('d-none');
                clearTimeout(panHintTimeout);
                panHintTimeout = setTimeout(() => {
                    panHint.classList.add('d-none');
                }, 2200);
            } else {
                panHint.classList.add('d-none');
            }
        }
    }

    function zoomImageDelta(delta) {
        const newScale = Math.min(4.0, Math.max(0.6, Math.round((currentZoomScale + delta) * 100) / 100));
        if (newScale <= 1.0) {
            panX = 0;
            panY = 0;
        }
        currentZoomScale = newScale;
        updateZoomDisplay();
    }

    function resetZoomImage() {
        currentZoomScale = 1.0;
        panX = 0;
        panY = 0;
        updateZoomDisplay();
    }

    // Attach interaction events after DOM load
    document.addEventListener('DOMContentLoaded', function () {
        const wrapper = document.getElementById('zoomImageWrapper');
        const targetImg = document.getElementById('zoomTargetImage');
        const modalEl = document.getElementById('modalZoomImage');

        if (wrapper) {
            // Drag to pan
            wrapper.addEventListener('mousedown', function (e) {
                if (e.button !== 0) return; // Left click only
                isPanning = true;
                startMouseX = e.clientX;
                startMouseY = e.clientY;
                startPanX = panX;
                startPanY = panY;
                wrapper.style.cursor = 'grabbing';
                e.preventDefault();
            });

            window.addEventListener('mousemove', function (e) {
                if (!isPanning) return;
                panX = startPanX + (e.clientX - startMouseX);
                panY = startPanY + (e.clientY - startMouseY);
                updateZoomDisplay();
            });

            window.addEventListener('mouseup', function () {
                if (isPanning) {
                    isPanning = false;
                    if (wrapper) wrapper.style.cursor = currentZoomScale > 1.0 ? 'grab' : 'zoom-in';
                }
            });

            // Wheel zoom
            wrapper.addEventListener('wheel', function (e) {
                e.preventDefault();
                if (e.deltaY < 0) {
                    zoomImageDelta(0.25);
                } else {
                    zoomImageDelta(-0.25);
                }
            }, { passive: false });

            // Touch gestures for mobile/tablet (drag & pinch-zoom)
            let initialPinchDist = null;
            let initialPinchScale = 1.0;
            wrapper.addEventListener('touchstart', function (e) {
                if (e.touches.length === 1) {
                    isPanning = true;
                    startMouseX = e.touches[0].clientX;
                    startMouseY = e.touches[0].clientY;
                    startPanX = panX;
                    startPanY = panY;
                } else if (e.touches.length === 2) {
                    isPanning = false;
                    initialPinchDist = Math.hypot(
                        e.touches[0].clientX - e.touches[1].clientX,
                        e.touches[0].clientY - e.touches[1].clientY
                    );
                    initialPinchScale = currentZoomScale;
                }
            }, { passive: true });

            wrapper.addEventListener('touchmove', function (e) {
                if (e.touches.length === 1 && isPanning && currentZoomScale > 1.0) {
                    panX = startPanX + (e.touches[0].clientX - startMouseX);
                    panY = startPanY + (e.touches[0].clientY - startMouseY);
                    updateZoomDisplay();
                } else if (e.touches.length === 2 && initialPinchDist) {
                    const currentDist = Math.hypot(
                        e.touches[0].clientX - e.touches[1].clientX,
                        e.touches[0].clientY - e.touches[1].clientY
                    );
                    const factor = currentDist / initialPinchDist;
                    currentZoomScale = Math.min(4.0, Math.max(0.6, initialPinchScale * factor));
                    updateZoomDisplay();
                }
            }, { passive: true });

            wrapper.addEventListener('touchend', function (e) {
                if (e.touches.length === 0) {
                    isPanning = false;
                    initialPinchDist = null;
                }
            }, { passive: true });
        }

        // Double click image to toggle zoom
        if (targetImg) {
            targetImg.addEventListener('dblclick', function (e) {
                e.preventDefault();
                if (currentZoomScale > 1.0) {
                    resetZoomImage();
                } else {
                    currentZoomScale = 2.2;
                    updateZoomDisplay();
                }
            });
        }

        // Reset image and scale on modal close
        if (modalEl) {
            modalEl.addEventListener('hidden.bs.modal', function () {
                resetZoomImage();
                if (targetImg) targetImg.src = '';
            });
        }

        // Keyboard navigation when modal is open
        document.addEventListener('keydown', function (e) {
            if (!modalEl || !modalEl.classList.contains('show')) return;
            if (e.key === '+' || e.key === '=') {
                e.preventDefault();
                zoomImageDelta(0.25);
            } else if (e.key === '-' || e.key === '_') {
                e.preventDefault();
                zoomImageDelta(-0.25);
            } else if (e.key === '0' || e.key.toLowerCase() === 'r') {
                e.preventDefault();
                resetZoomImage();
            }
        });
    });

    // Delegated click handler for question images, options, & rich content
    $(document).on('click', '.image-zoom-trigger', function (e) {
        e.preventDefault();
        e.stopPropagation();
        const src = $(this).attr('data-zoom-src') || $(this).find('img').attr('src');
        const title = $(this).attr('data-zoom-title') || 'Pratinjau Gambar Soal';
        openImageZoomModal(src, title);
    });

    $(document).on('click', '.soal-item img, .rich-content img, .zoomable-img', function (e) {
        if ($(this).closest('.image-zoom-trigger').length > 0) {
            return; // Handled by trigger
        }
        e.preventDefault();
        e.stopPropagation();
        const src = $(this).attr('src');
        if (!src) return;

        const soalNum = $(this).closest('.soal-item').find('.outfit.fs-4').text().trim();
        let title = $(this).attr('data-zoom-title') || $(this).attr('alt');
        if (!title || title === 'Assessment Illustration' || title === 'Option Image') {
            title = soalNum ? ('Pratinjau Gambar Soal ' + soalNum) : 'Pratinjau Gambar Soal';
        }
        openImageZoomModal(src, title);
    });
</script>
