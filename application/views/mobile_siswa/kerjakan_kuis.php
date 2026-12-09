<!-- Import Google Fonts: Outfit for titles, Inter for body -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
    href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&family=Inter:wght@300;400;500;600&family=JetBrains+Mono:wght@700&display=swap"
    rel="stylesheet">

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
    .rich-content img { max-width: 100%; height: auto; border-radius: 12px; margin: 1rem 0; }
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

<!-- Token Verification Screen -->
<?php if (!empty($kuis->token)): ?>
    <div id="token-screen"
        class="position-fixed top-0 start-0 w-100 h-100 bg-white d-flex align-items-center justify-content-center">
        <div class="container" style="max-width: 500px;">
            <div class="text-center reveal">
                <div class="mb-4">
                    <div class="d-inline-flex bg-primary bg-opacity-10 text-primary p-4 rounded-circle mb-3">
                        <i class="bi bi-shield-lock-fill display-3"></i>
                    </div>
                    <h2 class="fw-bold outfit text-dark">Akses Terkunci 🔐</h2>
                    <p class="text-muted">Kuis ini memerlukan Token untuk memulai pengerjaan.</p>
                </div>

                <div class="card border-0 shadow-sm p-4 rounded-5 bg-light mb-4 text-start">
                    <h6 class="fw-bold text-dark small text-uppercase mb-3 letter-spacing-1 text-center">MASUKKAN TOKEN</h6>
                    <input type="text" id="token_input" class="form-control text-center rounded-4 p-3 fw-bold token-input"
                        placeholder="••••••" maxlength="10">
                </div>

                <button type="button" class="btn btn-primary btn-lg rounded-pill w-100 fw-bold py-3 shadow-lg"
                    onclick="prosesVerifikasiToken()">
                    VERIFIKASI & MULAI <i class="bi bi-arrow-right-short"></i>
                </button>
                <p class="small text-muted mt-4">Tanyakan token kepada Guru pengawas Anda jika belum memilikinya.</p>
            </div>
        </div>
    </div>
<?php endif; ?>

<div class="pengguna-body" id="quiz-content" <?php echo !empty($kuis->token) ? 'style="display:none;"' : '' ?>>
    <div class="container py-4">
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
                                    onclick="jumpTo(<?php echo $i ?>)"><?php echo $i + 1 ?></div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content (Questions) -->
            <div class="col-lg-9 order-2 order-lg-1">
                <form id="formKuis" action="<?php echo base_url('home/submit_kuis') ?>" method="post">
                    <input type="hidden" name="kuis_id" value="<?php echo $kuis->id ?>">
                    <input type="hidden" name="is_cheating" id="is_cheating" value="0">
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

                                    <?php elseif ($tipe_soal == 'pilihan_ganda' || (!empty($s->opsi_a))): ?> <!-- Default case for MCQs -->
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
                                                class="form-label fw-bold text-muted small text-uppercase mb-3 d-block">Tuliskan
                                                Jawaban Anda:</label>
                                            <?php if (isset($s->bahasa) && strtolower($s->bahasa) == 'english'): ?>
                                                <div class="bg-light p-4 rounded-4 border border-white mb-4">
                                                    <p class="text-danger fw-bold">Soal bahasa Inggris tidak dapat diunggah.</p>
                                                </div>
                                            <?php else: ?>
                                                <input type="text" name="jawaban[<?php echo $s->id ?>]"
                                                    class="form-control form-control-lg rounded-pill border-0 shadow-sm px-4 py-3 fw-bold isian-input"
                                                    placeholder="Masukkan jawaban..." data-number="<?php echo $i ?>"
                                                    value="<?= htmlspecialchars(is_string($saved_for_soal) ? $saved_for_soal : '') ?>">
                                                <small class="text-muted mt-2 d-block"><i class="bi bi-info-circle me-1"></i>
                                                    Periksa kembali pengetikan Anda (Huruf/Angka).</small>
                                            <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Navigation Footer -->
                        <div class="d-flex justify-content-between align-items-center border-top pt-4 mt-auto">
                            <button type="button" class="btn btn-outline-dark rounded-pill px-4 fw-bold" id="btn-prev"
                                style="display:none; transition: 0.3s;">
                                <i class="bi bi-arrow-left me-2"></i> KEMBALI
                            </button>
                            <div class="ms-auto d-flex gap-3">
                                <button type="button" class="btn btn-primary rounded-pill px-5 fw-bold shadow-lg"
                                    id="btn-next" style="transition: 0.3s; background: #0f172a; border: none;">
                                    LANJUT <i class="bi bi-arrow-right ms-2"></i>
                                </button>
                                <button type="submit" class="btn btn-success rounded-pill px-5 fw-bold shadow-lg"
                                    id="btn-submit" style="display:none; transition: 0.3s;"
                                    onclick="return confirm('Apakah Anda yakin ingin mengakhiri kuis dan mengirimkan jawaban?')">
                                    SELESAI <i class="bi bi-send-fill ms-2"></i>
                                </button>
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

                    <a href="#" target="_blank" id="btnZoomNewTab" class="btn btn-sm btn-outline-light border-white border-opacity-20 rounded-pill px-3 py-1.5 d-none d-md-inline-flex align-items-center gap-1.5 shadow-sm" style="font-size: 0.78rem;" title="Buka gambar di tab baru">
                        <i class="bi bi-box-arrow-up-right"></i>
                        <span>Buka Penuh</span>
                    </a>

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
    let remainingSeconds = <?php echo (int) $remaining_seconds; ?>;
    let currentStep = 0;
    const totalSoal = <?php echo (int) count($soal); ?>;
    let timerStarted = false;
    const autosaveUrl = "<?php echo base_url('home/autosave_kuis') ?>";
    const disqualifyUrl = "<?php echo base_url('home/diskualifikasi_kuis') ?>";
    const cekAksesUrl = "<?php echo base_url('home/cek_akses_kuis') ?>";
    const redirectHomeUrl = "<?php echo base_url('home') ?>";
    const kuisId = <?php echo (int) $kuis->id; ?>;
    let hasUnsavedChanges = false;

    function prosesVerifikasiToken() {
        console.log("Verifying token...");
        const inputEl = document.getElementById('token_input');
        if (!inputEl) return;

        const inputVal = inputEl.value.replace(/\s+/g, '').toUpperCase();
        const actualVal = "<?php echo trim($kuis->token); ?>".replace(/\s+/g, '').toUpperCase();

        if (inputVal !== actualVal) {
            alert("Token Salah! Kode yang Anda masukkan tidak sesuai.");
            return;
        }

        const btn = document.querySelector('button[onclick="prosesVerifikasiToken()"]');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = 'MEMERIKSA AKSES <span class="spinner-border spinner-border-sm ms-2"></span>';
        }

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

    function updateNav() {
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
    }

    function jumpTo(index) { currentStep = index; updateNav(); }
    $('#btn-next').click(function () { if (currentStep < totalSoal - 1) { saveProgress(false); currentStep++; updateNav(); } });
    $('#btn-prev').click(function () { if (currentStep > 0) { saveProgress(false); currentStep--; updateNav(); } });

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

    let autosaveTimer = null;
    function saveProgress(useBeacon = false) {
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

    // Auto-start if no token
    <?php if (empty($kuis->token)): ?>
        window.addEventListener('load', startTimer);
    <?php endif; ?>

    function autoSubmit() {
        window.onbeforeunload = null;
        saveProgress(true);
        document.getElementById('formKuis').submit();
    }

    // --- ANTI-CHEATING LOGIC ---
    let violationCount = 0;
    const maxViolations = 3; // Batas maksimal pindah tab/jendela
    let lastViolationTime = 0; // Tracker untuk mencegah deteksi ganda (pindah tab & blur bersamaan)

    function detectCheating() {
        if (!timerStarted) return; // Hanya deteksi jika ujian sudah dimulai

        // Mencegah deteksi ganda dalam waktu 1 detik (biasanya tab change memicu blur juga)
        let currentTime = new Date().getTime();
        if (currentTime - lastViolationTime < 1000) return;
        
        lastViolationTime = currentTime;
        violationCount++;
        
        if (violationCount >= maxViolations) {
            $('#is_cheating').val(1); // Tandai sebagai kecurangan
            lockQuizAsDisqualified();
            Swal.fire({
                title: 'DISKUALIFIKASI!',
                text: 'Anda terlalu sering meninggalkan halaman ujian. Kuis dihentikan dan jawaban Anda dikirim otomatis.',
                icon: 'error',
                showConfirmButton: false,
                timer: 4000,
                allowOutsideClick: false
            }).then(() => {
                autoSubmit(); 
            });
        } else {
            Swal.fire({
                title: 'PERINGATAN DETEKSI!',
                html: `Terdeteksi meninggalkan halaman ujian!<br>Pelanggaran: <b class="text-danger">${violationCount} dari ${maxViolations}</b><br><br><small>Mohon fokus pada soal. Jika mencapai batas maksimal, kuis akan terkirim secara paksa.</small>`,
                icon: 'warning',
                confirmButtonText: 'KEMBALI KE UJIAN',
                confirmButtonColor: '#0f172a',
                allowOutsideClick: false
            });
        }
    }

    // Deteksi Pindah Tab
    document.addEventListener("visibilitychange", function() {
        if (document.visibilityState === 'hidden') {
            detectCheating();
        }
    });

    // Deteksi Pindah Jendela/Aplikasi (Blur)
    window.addEventListener("blur", function() {
        // Delay sedikit untuk menghindari false positive pada beberapa browser
        setTimeout(() => {
            if (!document.hasFocus()) {
                detectCheating();
            }
        }, 200);
    });
    // --- END ANTI-CHEATING LOGIC ---

    window.addEventListener('load', function () {
        refreshFilledNav();
        renderCountdown();
    });

    window.onbeforeunload = function () {
        if (timerStarted) {
            saveProgress(true);
            return "Kuis sedang berlangsung!";
        }
    };
    document.getElementById('formKuis').onsubmit = function () {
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
                if (e.button !== 0) return;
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
            return;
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
