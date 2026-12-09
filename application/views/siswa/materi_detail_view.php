<?php 
$is_simulasi = !empty($is_simulasi);
$user_id = $this->session->userdata('user_id');
$siswa_data = $this->db->select('tbl_siswa.*, tbl_rombel.rombel_nama')
    ->from('tbl_siswa')
    ->join('users', 'users.username = tbl_siswa.nim')
    ->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id', 'left')
    ->where('users.id', $user_id)
    ->get()
    ->row_array();

if ($is_simulasi && empty($siswa_data)) {
    // Look up sample student from the class for realistic preview
    $sample_siswa = null;
    if (!empty($materi->jadwal_id)) {
        $sample_siswa = $this->db->select('tbl_siswa.nama, tbl_siswa.foto, tbl_rombel.rombel_nama')
            ->from('tbl_siswa')
            ->join('tbl_jadwal', 'tbl_jadwal.rombel_id = tbl_siswa.rombel_id')
            ->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id', 'left')
            ->where('tbl_jadwal.id', $materi->jadwal_id)
            ->limit(1)
            ->get()
            ->row_array();
    }
    
    if ($sample_siswa) {
        $siswa_data = [
            'nama' => $sample_siswa['nama'] . ' (Simulasi Siswa)',
            'foto' => $sample_siswa['foto'] ?? 'default.jpg',
            'rombel_nama' => $sample_siswa['rombel_nama'] ?? 'Kelas'
        ];
    } else {
        $nama_guru = $this->session->userdata('nama') ?: 'Guru Pengampu';
        $siswa_data = [
            'nama' => 'Simulasi Siswa (' . $nama_guru . ')',
            'foto' => 'default.jpg',
            'rombel_nama' => 'Pratinjau Layar Siswa'
        ];
    }
}

$tipe_materi = $materi->tipe_materi ?? 'dokumen';
$jenis_lab = $materi->jenis_lab ?? '';
$konten_data = null;
if (!empty($materi->konten_interaktif)) {
    $konten_data = json_decode($materi->konten_interaktif, true);
}
?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&family=Inter:wght@300;400;500;600&family=Fira+Code:wght@400;500;600&display=swap" rel="stylesheet">
<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        --accent-color: #10b981;
        --card-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08);
    }

    body { font-family: 'Inter', sans-serif; background-color: #f8fafc; }
    h1, h2, h3, h4, outfit { font-family: 'Outfit', sans-serif; }

    .student-mobile-wrapper {
        max-width: <?= ($tipe_materi === 'lab' || $tipe_materi === 'interaktif') ? '1020px' : '520px' ?>;
        margin: 0 auto;
        background: #f8fafc;
        min-height: 100vh;
        padding-bottom: 100px;
        position: relative;
        box-shadow: 0 0 40px rgba(0, 0, 0, 0.05);
        transition: max-width 0.3s ease;
    }

    .profile-header-premium {
        background: var(--primary-gradient); padding: 30px 24px 40px;
        border-radius: 0 0 30px 30px; position: relative; overflow: hidden;
    }

    .profile-image-container {
        position: relative; width: 60px; height: 60px; border-radius: 18px;
        padding: 3px; background: linear-gradient(45deg, var(--accent-color), transparent);
    }

    .profile-image-container img {
        width: 100%; height: 100%; object-fit: cover; border-radius: 15px; border: 2px solid #1e293b;
    }

    .jr-card { background: white; border-radius: 24px; padding: 2rem; box-shadow: var(--card-shadow); margin-bottom: 1.5rem; border: none; }
    .ratio-16x9 { border-radius: 18px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); margin-bottom: 2rem; }
    .badge-premium { padding: 0.5rem 1.25rem; border-radius: 100px; font-weight: 600; font-size: 0.8rem; }
    
    /* Python Lab Terminal Styling */
    .terminal-window {
        background: #0f172a;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 15px 35px -5px rgba(0, 0, 0, 0.4);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    .terminal-bar {
        background: #1e293b;
        padding: 10px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }
    .terminal-dots {
        display: flex;
        gap: 6px;
    }
    .terminal-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
    }
    .dot-red { background: #ef4444; }
    .dot-yellow { background: #f59e0b; }
    .dot-green { background: #10b981; }

    .code-editor-area {
        font-family: 'Fira Code', monospace;
        background: #1e1e2e;
        color: #f8fafc;
        border: none;
        padding: 16px;
        font-size: 14px;
        line-height: 1.6;
        width: 100%;
        resize: vertical;
        border-radius: 0;
        tab-size: 4;
    }
    .code-editor-area:focus {
        outline: none;
        background: #181825;
        color: #fff;
    }

    .terminal-output {
        font-family: 'Fira Code', monospace;
        background: #090d16;
        color: #4ade80;
        padding: 16px;
        min-height: 140px;
        max-height: 350px;
        overflow-y: auto;
        font-size: 13px;
        line-height: 1.5;
        white-space: pre-wrap;
        margin: 0;
    }

    /* Guided Learning Stepper */
    .step-badge-indicator {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 14px;
    }

    .quiz-option-card {
        border: 2px solid #e2e8f0;
        border-radius: 14px;
        padding: 12px 16px;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .quiz-option-card:hover {
        border-color: #4f46e5;
        background-color: #f8fafc;
    }
    .quiz-option-card.selected {
        border-color: #4f46e5;
        background-color: #eef2ff;
    }

    @media (max-width: 768px) {
        .profile-header-premium { border-radius: 0 0 24px 24px; padding: 24px 16px 36px; }
        .jr-card { padding: 1.25rem; border-radius: 18px; }
        .code-editor-area { font-size: 12px; }
    }
</style>

<?php 
// Start capturing the main content
ob_start(); 
?>

<!-- ============================================================== -->
<!-- CASE 1: LABORATORIUM DIGITAL / VIRTUAL LAB                     -->
<!-- ============================================================== -->
<?php if ($tipe_materi === 'lab'): ?>
    
    <!-- Virtual Lab Header Card -->
    <div class="jr-card border-0 mb-4">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
            <div class="d-flex align-items-center gap-2">
                <?php if ($jenis_lab === 'coding_python'): ?>
                    <span class="badge bg-dark text-warning px-3 py-2 rounded-pill fw-bold" style="font-size: 0.8rem;">
                        <i class="bi bi-code-slash me-1"></i> Lab Coding Python
                    </span>
                <?php elseif ($jenis_lab === 'phet_sains'): ?>
                    <span class="badge bg-info text-white px-3 py-2 rounded-pill fw-bold" style="font-size: 0.8rem;">
                        <i class="bi bi-radioactive me-1"></i> Lab Sains (PhET Simulator)
                    </span>
                <?php elseif ($jenis_lab === 'geogebra_math'): ?>
                    <span class="badge bg-primary text-white px-3 py-2 rounded-pill fw-bold" style="font-size: 0.8rem;">
                        <i class="bi bi-calculator me-1"></i> Lab Matematika (GeoGebra)
                    </span>
                <?php elseif ($jenis_lab === 'peta_geografi'): ?>
                    <span class="badge bg-success text-white px-3 py-2 rounded-pill fw-bold" style="font-size: 0.8rem;">
                        <i class="bi bi-geo-alt-fill me-1"></i> Lab Geografi &amp; Peta Digital (SIG)
                    </span>
                <?php elseif ($jenis_lab === 'ekonomi_sim'): ?>
                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold" style="font-size: 0.8rem;">
                        <i class="bi bi-graph-up-arrow me-1"></i> Lab Ekonomi &amp; Akuntansi
                    </span>
                <?php elseif ($jenis_lab === 'audio_bahasa'): ?>
                    <span class="badge bg-secondary text-white px-3 py-2 rounded-pill fw-bold" style="font-size: 0.8rem;">
                        <i class="bi bi-headphones me-1"></i> Lab Bahasa &amp; Sastra
                    </span>
                <?php else: ?>
                    <span class="badge bg-success text-white px-3 py-2 rounded-pill fw-bold" style="font-size: 0.8rem;">
                        <i class="bi bi-cpu me-1"></i> Virtual Lab Digital
                    </span>
                <?php endif; ?>
                <span class="badge bg-light text-muted border px-3 py-2 rounded-pill small">Interaktif Siswa</span>
            </div>

            <div class="d-flex gap-2">
                <button onclick="toggleSelesai(<?= $materi->id ?>)" class="btn btn-sm <?= $is_selesai ? 'btn-success' : 'btn-outline-success' ?> rounded-pill px-3 fw-bold">
                    <i class="bi bi-<?= $is_selesai ? 'check-circle-fill' : 'circle' ?> me-1"></i> 
                    <?= $is_selesai ? 'Tuntas' : 'Tandai Selesai' ?>
                </button>
            </div>
        </div>

        <?php if (!empty($materi->kd) || !empty($materi->tp)): ?>
            <div class="d-flex flex-wrap gap-2 mb-3">
                <?php if ($materi->kd): ?>
                    <div class="bg-primary bg-opacity-10 text-primary p-2 px-3 rounded-3 small">
                        <strong>CP:</strong> <?= htmlspecialchars($materi->kd) ?>
                    </div>
                <?php endif; ?>
                <?php if ($materi->tp): ?>
                    <div class="bg-info bg-opacity-10 text-info p-2 px-3 rounded-3 small">
                        <strong>TP:</strong> <?= htmlspecialchars($materi->tp) ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php 
        $lab_instructions = '';
        if ($konten_data && !empty($konten_data['instruksi'])) {
            $lab_instructions = $konten_data['instruksi'];
        } elseif (!empty($materi->deskripsi)) {
            $lab_instructions = strip_tags($materi->deskripsi);
        }
        ?>

        <?php if (!empty($lab_instructions)): ?>
            <div class="p-3 bg-light rounded-4 border mb-4">
                <h6 class="fw-bold text-dark mb-2 d-flex align-items-center">
                    <i class="bi bi-compass text-primary me-2"></i> Petunjuk &amp; Panduan Praktikum Siswa:
                </h6>
                <div class="small text-secondary" style="line-height: 1.7; white-space: pre-line;">
                    <?= htmlspecialchars($lab_instructions) ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- SUB-CASE 1.A: PYTHON CODING LAB -->
        <?php if ($jenis_lab === 'coding_python'): ?>
            <?php 
            $default_code = $konten_data['starter_code'] ?? "# Tulis program Python Anda di sini\nprint('Halo Dunia!')\n";
            ?>
            <div class="terminal-window mb-4">
                <!-- Editor Top Bar -->
                <div class="terminal-bar">
                    <div class="d-flex align-items-center gap-2">
                        <div class="terminal-dots">
                            <span class="terminal-dot dot-red"></span>
                            <span class="terminal-dot dot-yellow"></span>
                            <span class="terminal-dot dot-green"></span>
                        </div>
                        <span class="text-white-50 small font-monospace ms-2" style="font-size: 11px;">main.py — Python 3</span>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm btn-outline-light rounded-pill py-1 px-3 fw-bold" onclick="resetPythonCode()" style="font-size: 11px;">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                        </button>
                        <button type="button" class="btn btn-sm btn-success rounded-pill py-1 px-4 fw-bold shadow-sm" onclick="runPythonCode()" id="btnRunPython" style="font-size: 12px;">
                            <i class="bi bi-play-fill fs-6 me-1"></i> Jalankan Kode (Run)
                        </button>
                    </div>
                </div>

                <!-- Monospace Code Editor -->
                <textarea id="pythonCodeEditor" class="code-editor-area" rows="12" spellcheck="false"><?= htmlspecialchars($default_code) ?></textarea>

                <!-- Terminal Output Header -->
                <div class="terminal-bar bg-dark border-top" style="border-color: rgba(255,255,255,0.05) !important;">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-terminal text-success"></i>
                        <span class="text-white-50 small font-monospace" style="font-size: 11px;">Terminal Output (stdout)</span>
                    </div>
                    <button type="button" class="btn btn-link btn-sm text-white-50 text-decoration-none p-0" onclick="clearTerminalOutput()" style="font-size: 11px;">
                        <i class="bi bi-trash3 me-1"></i> Bersihkan
                    </button>
                </div>

                <!-- Terminal Output Screen -->
                <pre id="pythonOutput" class="terminal-output">Klik tombol "Jalankan Kode (Run)" di atas untuk mengeksekusi program...</pre>
            </div>

            <!-- Hidden canvas for turtle if needed -->
            <div id="turtleCanvas" class="text-center"></div>

            <!-- Tombol Cepat Pengumpulan Hasil Praktikum Python -->
            <div class="card border-0 bg-primary bg-opacity-10 rounded-4 p-3 mb-4 shadow-sm">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 42px; height: 42px; min-width: 42px;">
                            <i class="bi bi-cloud-arrow-up-fill fs-5"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-1" style="font-size: 0.95rem;">Selesai Menulis &amp; Menjalankan Kode?</h6>
                            <p class="text-secondary small mb-0" style="font-size: 0.8rem;">
                                Salin kode Python dan hasil eksekusi terminal ke lembar pengumpulan di bawah untuk diserahkan ke guru.
                            </p>
                        </div>
                    </div>
                    <button type="button" class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-sm" onclick="kumpulkanHasilPython()" style="font-size: 0.85rem;">
                        <i class="bi bi-box-arrow-down me-1"></i> Salin ke Lembar Jawaban &darr;
                    </button>
                </div>
            </div>

        <!-- SUB-CASE 1.B: PHET SIMULATOR / GEOGEBRA / CUSTOM EMBED -->
        <?php else: ?>
            <?php 
            $sim_url = $materi->lab_url ?? ($konten_data['lab_url'] ?? '');
            ?>
            <?php if (!empty($sim_url)): ?>
                <div class="position-relative mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small text-muted fw-bold">
                            <i class="bi bi-display me-1"></i> Simulasi Interaktif Canvas
                        </span>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" onclick="toggleSimFullscreen()" style="font-size: 11px;">
                                <i class="bi bi-arrows-fullscreen me-1"></i> Layar Penuh
                            </button>
                            <a href="<?= htmlspecialchars($sim_url) ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-3" style="font-size: 11px;">
                                <i class="bi bi-box-arrow-up-right me-1"></i> Buka Terpisah
                            </a>
                        </div>
                    </div>

                    <div id="simContainer" class="ratio ratio-16x9 rounded-4 overflow-hidden border shadow-sm" style="min-height: 480px; max-height: 700px; background: #f1f5f9;">
                        <iframe id="simIframe" src="<?= htmlspecialchars($sim_url) ?>" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen style="border: none; width: 100%; height: 100%;"></iframe>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-warning rounded-4 p-4 text-center">
                    <i class="bi bi-exclamation-triangle-fill fs-2 mb-2 d-block text-warning"></i>
                    <h6 class="fw-bold">URL Simulator Belum Dikonfigurasi</h6>
                    <p class="small text-muted mb-0">Guru belum memasukkan tautan simulator untuk laboratorium ini.</p>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

<!-- ============================================================== -->
<!-- CASE 2: MODUL INTERAKTIF BERTAHAP (GUIDED LEARNING)            -->
<!-- ============================================================== -->
<?php elseif ($tipe_materi === 'interaktif'): ?>
    <?php 
    $steps = $konten_data['steps'] ?? [];
    $total_steps = count($steps);
    if ($total_steps === 0) {
        $steps = [
            [
                'step_num' => 1,
                'title' => 'Pengenalan Materi',
                'content' => $materi->deskripsi ?: 'Pelajari materi berikut dengan saksama.',
                'has_quiz' => false
            ]
        ];
        $total_steps = 1;
    }
    ?>

    <div class="jr-card border-0 mb-4">
        <!-- Module Header & Progress -->
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
            <span class="badge bg-primary text-white px-3 py-2 rounded-pill fw-bold" style="font-size: 0.8rem;">
                <i class="bi bi-diagram-3-fill me-1"></i> Modul Pembelajaran Bertahap
            </span>
            <span class="small fw-bold text-muted">
                Tahap <span id="currentStepNumber" class="text-primary fw-bolder">1</span> dari <?= $total_steps ?>
            </span>
        </div>

        <!-- Visual Progress Bar -->
        <div class="progress mb-4" style="height: 10px; border-radius: 10px; background: #e2e8f0;">
            <div id="moduleProgressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-primary" role="progressbar" style="width: <?= round((1 / $total_steps) * 100) ?>%;"></div>
        </div>

        <?php if (!empty($konten_data['intro'])): ?>
            <div class="p-3 bg-light rounded-4 border mb-4">
                <small class="fw-bold text-uppercase text-muted d-block mb-1" style="font-size: 11px;">Pengantar Modul:</small>
                <div class="small text-secondary"><?= htmlspecialchars($konten_data['intro']) ?></div>
            </div>
        <?php endif; ?>

        <!-- Steps Container -->
        <div id="guidedStepsContainer">
            <?php foreach ($steps as $idx => $s): ?>
                <div class="guided-step-item <?= $idx === 0 ? '' : 'd-none' ?>" id="stepItem_<?= $idx ?>" data-step-idx="<?= $idx ?>">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="step-badge-indicator bg-primary text-white shadow-sm">
                            <?= $idx + 1 ?>
                        </div>
                        <h5 class="fw-bold text-dark mb-0 outfit"><?= htmlspecialchars($s['title'] ?? ('Langkah ' . ($idx + 1))) ?></h5>
                    </div>

                    <div class="card border-0 bg-light rounded-4 p-4 mb-4">
                        <div class="text-secondary" style="line-height: 1.8; font-size: 0.95rem;">
                            <?= nl2br(htmlspecialchars($s['content'] ?? '')) ?>
                        </div>
                    </div>

                    <!-- Knowledge-check Quiz if present -->
                    <?php if (!empty($s['has_quiz']) && !empty($s['quiz'])): ?>
                        <?php 
                        $q = $s['quiz'];
                        $options = $q['options'] ?? [];
                        $correct_idx = (int)($q['correct_index'] ?? 0);
                        $explanation = $q['explanation'] ?? '';
                        ?>
                        <div class="p-4 rounded-4 border mb-4 bg-white shadow-sm">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <span class="badge bg-warning bg-opacity-20 text-dark fw-bold px-2 py-1 rounded-pill small">
                                    <i class="bi bi-lightbulb-fill text-warning me-1"></i> Uji Pemahaman Nalar
                                </span>
                            </div>
                            <h6 class="fw-bold text-dark mb-3"><?= htmlspecialchars($q['question'] ?? '') ?></h6>

                            <div class="d-flex flex-column gap-2 mb-3">
                                <?php foreach ($options as $opt_idx => $opt_text): ?>
                                    <?php if (!empty($opt_text)): ?>
                                        <div class="quiz-option-card d-flex align-items-center gap-3" onclick="selectQuizOption(<?= $idx ?>, <?= $opt_idx ?>)" id="opt_<?= $idx ?>_<?= $opt_idx ?>">
                                            <span class="badge bg-light text-dark border rounded-circle d-flex align-items-center justify-content-center" style="width: 28px; height: 28px;">
                                                <?= chr(65 + $opt_idx) ?>
                                            </span>
                                            <span class="small fw-medium text-dark"><?= htmlspecialchars($opt_text) ?></span>
                                        </div>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>

                            <input type="hidden" id="selected_opt_<?= $idx ?>" value="-1">
                            <input type="hidden" id="correct_opt_<?= $idx ?>" value="<?= $correct_idx ?>">
                            <input type="hidden" id="explanation_<?= $idx ?>" value="<?= htmlspecialchars($explanation) ?>">

                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <button type="button" class="btn btn-sm btn-primary rounded-pill px-4 fw-bold" onclick="checkStepQuiz(<?= $idx ?>)">
                                    <i class="bi bi-check2-circle me-1"></i> Cek Jawaban
                                </button>
                                <div id="quizFeedback_<?= $idx ?>" class="small fw-bold"></div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Navigation Controls -->
        <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-3">
            <button type="button" id="btnPrevStep" class="btn btn-light rounded-pill px-4 fw-bold" onclick="navigateStep(-1)" disabled>
                <i class="bi bi-arrow-left me-1"></i> Sebelumnya
            </button>
            <button type="button" id="btnNextStep" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm" onclick="navigateStep(1)">
                Langkah Berikutnya <i class="bi bi-arrow-right ms-1"></i>
            </button>
        </div>
    </div>

<!-- ============================================================== -->
<!-- CASE 3: DOKUMEN & VIDEO STANDAR                                -->
<!-- ============================================================== -->
<?php else: ?>
    
    <!-- Standard Document & Video Card -->
    <div class="jr-card">
        <?php 
        $embedUrl = null;
        if ($materi->link_video) {
            $regExp = '/^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|\&v=)([^#\&\?]*).*/';
            preg_match($regExp, $materi->link_video, $match);
            if ($match && strlen($match[2]) === 11) $embedUrl = "https://www.youtube.com/embed/" . $match[2];
        }
        ?>

        <?php if ($embedUrl): ?>
            <div class="ratio ratio-16x9">
                <iframe src="<?= $embedUrl ?>" title="YouTube video" allowfullscreen></iframe>
            </div>
        <?php endif; ?>

        <?php if (!empty($materi->image_path)): ?>
            <!-- Gambar Materi -->
            <div class="mb-4">
                <div class="position-relative d-inline-block w-100" style="cursor: zoom-in;" onclick="openImageZoomModal('<?= base_url('assets/materi/' . $materi->image_path) ?>', '<?= htmlspecialchars(addslashes($materi->judul)) ?>')">
                    <img src="<?= base_url('assets/materi/' . $materi->image_path) ?>" 
                         alt="Gambar Materi - <?= htmlspecialchars($materi->judul) ?>" 
                         class="img-fluid w-100" 
                         style="border-radius: 16px; object-fit: cover; max-height: 400px; box-shadow: 0 8px 24px rgba(0,0,0,0.08); cursor: zoom-in;">
                    <span class="badge bg-dark bg-opacity-75 text-white position-absolute bottom-0 start-50 translate-middle-x mb-3 px-3 py-1.5 rounded-pill shadow-sm" style="font-size: 0.75rem; pointer-events: none; backdrop-filter: blur(6px);"><i class="bi bi-arrows-angle-expand me-1.5"></i> Klik untuk Zoom Gambar</span>
                </div>
            </div>
        <?php endif; ?>

        <h5 class="fw-bold text-dark mb-3 outfit">Deskripsi / Instruksi:</h5>
        <div class="text-secondary mb-4" style="line-height: 1.7;">
            <?= $materi->deskripsi ?>
        </div>

        <?php if ($materi->kd || $materi->tp): ?>
            <div class="d-flex flex-wrap gap-2 mb-4">
                <?php if ($materi->kd): ?>
                    <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-4 w-100 mb-2">
                        <small class="fw-bold text-uppercase d-block mb-1" style="font-size: 0.65rem; letter-spacing: 1px;">Capaian Pembelajaran (CP)</small>
                        <div class="small"><?= $materi->kd ?></div>
                    </div>
                <?php endif; ?>
                <?php if ($materi->tp): ?>
                    <div class="bg-info bg-opacity-10 text-info p-3 rounded-4 w-100">
                        <small class="fw-bold text-uppercase d-block mb-1" style="font-size: 0.65rem; letter-spacing: 1px;">Tujuan Pembelajaran (TP)</small>
                        <div class="small"><?= $materi->tp ?></div>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="d-flex flex-column gap-3 mb-4">
            <?php if ($materi->file_path): ?>
                <a href="<?= base_url('assets/materi/' . $materi->file_path) ?>" target="_blank" class="btn btn-primary py-3 rounded-pill fw-bold shadow-sm">
                    <i class="bi bi-file-earmark-arrow-down-fill me-2"></i> Unduh File Materi
                </a>
            <?php endif; ?>
            
            <button onclick="toggleSelesai(<?= $materi->id ?>)" class="btn <?= $is_selesai ? 'btn-success' : 'btn-outline-success' ?> py-3 rounded-pill fw-bold border-2">
                <i class="bi bi-<?= $is_selesai ? 'check-circle-fill' : 'circle' ?> me-2"></i> 
                <?= $is_selesai ? 'Selesai (Klik untuk Batal)' : 'Tandai Selesai' ?>
            </button>
        </div>
    </div>

<?php endif; ?>

<!-- ============================================================== -->
<!-- LEMBAR JAWABAN / RESPON & OBSERVASI SISWA                      -->
<!-- ============================================================== -->
<div class="jr-card bg-light border-0">
    <h5 class="fw-bold text-dark mb-3 outfit">
        <i class="bi bi-pencil-square me-2 text-primary"></i> 
        <?= $tipe_materi === 'lab' ? 'Catatan Praktikum &amp; Kesimpulan Observasi' : 'Jawaban / Rangkuman Anda' ?>
    </h5>
    
    <?php if ($respon): ?>
        <div class="badge-premium bg-<?= $respon->skor > 0 ? 'success' : 'primary' ?> bg-opacity-10 text-<?= $respon->skor > 0 ? 'success' : 'primary' ?> mb-3 d-inline-block">
            <?= $respon->skor > 0 ? '<i class="bi bi-stars me-2"></i> Nilai Guru: ' . $respon->skor : '<i class="bi bi-clock-history me-2"></i> Menunggu Penilaian Guru' ?>
        </div>
        <?php if (!empty($respon->feedback)): ?>
            <div class="alert alert-info border-0 rounded-4 p-3 mb-3 small">
                <strong>Catatan Guru:</strong> <?= htmlspecialchars($respon->feedback) ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <div id="materiResponStatus" class="mb-2"></div>
    
    <div class="mb-3">
        <label class="form-label small fw-bold text-secondary">
            <?= $tipe_materi === 'lab' ? 'Hasil Observasi, Nilai Pengukuran, atau Analisis Jawaban:' : 'Jawaban / Rangkuman Pembelajaran:' ?>
        </label>
        <textarea class="materi-jawaban form-control border-0 shadow-sm rounded-4 p-4" rows="5" placeholder="Tuliskan catatan hasil eksperimen, kesimpulan, atau jawaban tugas Anda di sini..."><?= $respon ? $respon->jawaban : '' ?></textarea>
    </div>

    <div class="mb-4">
        <label class="form-label small fw-bold text-secondary">Lampiran File / Screenshot Eksperimen (Opsional):</label>
        <div class="p-3 bg-white rounded-4 border border-dashed text-center" style="border: 2px dashed #e2e8f0;">
            <input type="file" class="materi-file form-control form-control-sm border-0 bg-transparent" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
            <small class="text-muted mt-2 d-block"><i class="bi bi-info-circle me-1"></i> Format: PDF, DOC, Screenshot Gambar (Maks 5MB)</small>
        </div>

        <?php if ($respon && !empty($respon->file_respon)): ?>
            <div class="mt-3 p-3 bg-primary bg-opacity-10 rounded-4 border border-primary border-opacity-10 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <div class="bg-primary text-white p-2 rounded-3 me-3">
                        <i class="bi bi-file-earmark-check fs-5"></i>
                    </div>
                    <div class="text-truncate" style="max-width: 150px;">
                        <small class="fw-bold d-block text-primary">File Terlampir:</small>
                        <small class="text-dark"><?= $respon->file_respon ?></small>
                    </div>
                </div>
                <a href="<?= base_url('assets/materi_respon/' . $respon->file_respon) ?>" target="_blank" class="btn btn-sm btn-primary rounded-pill px-3">
                    <i class="bi bi-eye me-1"></i> Lihat
                </a>
            </div>
        <?php endif; ?>
    </div>
    
    <button class="btn-kirim-respon btn btn-primary btn-lg w-100 rounded-pill fw-bold shadow-sm py-3" onclick="kirimRespon(this)">
        <i class="bi bi-send-fill me-2"></i> <?= $respon ? 'Perbarui Catatan Respon' : 'Kirim Catatan &amp; Respon' ?>
    </button>
</div>

<?php 
$main_content_html = ob_get_clean(); 
?>

<!-- ============================================================== -->
<!-- WRAPPER TAMPILAN SISWA (MOBILE & DESKTOP ADAPTIVE)             -->
<!-- ============================================================== -->
<?php if ($is_simulasi): ?>
<!-- Floating Simulation Toolbar for Teacher / Administrator -->
<div id="simulasiBar" class="py-2 px-3 shadow-lg" style="position: sticky; top: 0; z-index: 1050; background: rgba(15, 23, 42, 0.96); backdrop-filter: blur(12px); border-bottom: 1px solid rgba(255,255,255,0.15); color: #fff;">
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-primary px-3 py-2 rounded-pill fw-bold text-uppercase d-flex align-items-center gap-1 shadow-sm" style="font-size: 0.72rem; letter-spacing: 0.5px;">
                <i class="bi bi-phone-flip fs-6"></i> Mode Simulasi Siswa
            </span>
            <?php if (isset($materi->status) && $materi->status == 0): ?>
                <span class="badge bg-warning text-dark px-2 py-1 rounded-pill small fw-bold"><i class="bi bi-eye-slash"></i> Draft (Hanya Guru)</span>
            <?php else: ?>
                <span class="badge bg-success px-2 py-1 rounded-pill small fw-bold"><i class="bi bi-check-circle"></i> Materi Aktif</span>
            <?php endif; ?>
            <span class="text-white-50 small d-none d-lg-inline">
                &middot; Pratinjau interaktif pengalaman belajar siswa
            </span>
        </div>

        <!-- Device Viewport Switcher -->
        <div class="d-flex align-items-center gap-1 bg-black bg-opacity-40 p-1 rounded-pill border border-white border-opacity-10">
            <button type="button" class="btn btn-sm rounded-pill px-3 py-1 fw-bold text-white transition-all <?= ($tipe_materi === 'lab' || $tipe_materi === 'interaktif') ? 'btn-outline-light border-0' : 'btn-primary' ?>" id="btnModeMobile" onclick="switchSimulasiDevice('mobile')" style="font-size: 0.78rem;">
                <i class="bi bi-phone me-1"></i> HP / Mobile (430px)
            </button>
            <button type="button" class="btn btn-sm rounded-pill px-3 py-1 fw-bold text-white transition-all <?= ($tipe_materi === 'lab' || $tipe_materi === 'interaktif') ? 'btn-primary' : 'btn-outline-light border-0' ?>" id="btnModeDesktop" onclick="switchSimulasiDevice('desktop')" style="font-size: 0.78rem;">
                <i class="bi bi-laptop me-1"></i> Laptop / Desktop (1020px)
            </button>
        </div>

        <!-- Quick Teacher Actions -->
        <div class="d-flex align-items-center gap-2">
            <a href="<?= base_url('akademik/edit_materi/' . $materi->id) ?>" class="btn btn-sm btn-warning rounded-pill px-3 py-1 fw-bold text-dark shadow-sm" style="font-size: 0.78rem;">
                <i class="bi bi-pencil-square me-1"></i> Edit Materi
            </a>
            <a href="<?= base_url('akademik/materi/' . $materi->jadwal_id) ?>" class="btn btn-sm btn-outline-light rounded-pill px-3 py-1 fw-bold" style="font-size: 0.78rem;" title="Tutup Simulasi &amp; Kembali ke Guru">
                <i class="bi bi-x-lg me-1"></i> Tutup Simulasi
            </a>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="py-2">
    <div class="student-mobile-wrapper pb-5" id="studentWrapper">
        <!-- Phone Speaker Notch for Mobile Simulation -->
        <div id="phoneNotch" class="d-none text-center py-2" style="background: #0f172a; border-radius: 36px 36px 0 0;">
            <div style="width: 120px; height: 16px; background: #1e293b; border-radius: 20px; margin: 0 auto; display: flex; align-items: center; justify-content: center; gap: 8px;">
                <span style="width: 8px; height: 8px; background: #334155; border-radius: 50%;"></span>
                <span style="width: 36px; height: 4px; background: #334155; border-radius: 4px;"></span>
            </div>
        </div>

        <div class="profile-header-premium">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="profile-image-container">
                        <img src="<?= base_url('assets/foto_siswa/' . (isset($siswa_data['foto']) ? $siswa_data['foto'] : 'default.jpg'))?>" alt="Profile">
                    </div>
                    <div>
                        <h5 class="text-white fw-bold mb-0 outfit"><?= $siswa_data['nama'] ?? 'LMS SASTI' ?></h5>
                        <p class="text-white-50 small mb-0"><?= htmlspecialchars($materi->judul) ?></p>
                    </div>
                </div>
                <a href="<?= $is_simulasi ? base_url('akademik/materi/'.$materi->jadwal_id) : base_url('home/materi_siswa/'.$materi->jadwal_id) ?>" class="btn btn-premium-light rounded-circle p-2" title="<?= $is_simulasi ? 'Kembali ke Manajemen Materi Guru' : 'Kembali ke Daftar' ?>">
                    <i class="bi bi-arrow-left text-white"></i>
                </a>
            </div>
            <div class="bg-white bg-opacity-10 rounded-4 p-3 border border-white border-opacity-10 d-flex justify-content-between align-items-center">
                <h4 class="text-white fw-bold mb-0 outfit text-truncate"><?= htmlspecialchars($materi->judul) ?></h4>
            </div>
        </div>
        
        <div class="px-3" style="margin-top: -1.5rem;">
            <?= $main_content_html ?>
        </div>
    </div>
</div>

<!-- ============================================================== -->
<!-- INTERACTIVE SCRIPTS: SKULPT PYTHON, GUIDED STEPPER, RESPON     -->
<!-- ============================================================== -->

<!-- Load Skulpt for Python In-Browser Runner (if coding lab) -->
<?php if ($tipe_materi === 'lab' && $jenis_lab === 'coding_python'): ?>
    <script src="https://cdn.jsdelivr.net/npm/skulpt@1.2.0/dist/skulpt.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/skulpt@1.2.0/dist/skulpt-stdlib.js"></script>
    <script>
        const initialPythonCode = <?= json_encode($default_code) ?>;

        function outf(text) {
            const out = document.getElementById("pythonOutput");
            if (out) {
                out.innerText += text;
                out.scrollTop = out.scrollHeight;
            }
        }

        function builtinRead(x) {
            if (Sk.builtinFiles === undefined || Sk.builtinFiles["files"][x] === undefined) {
                throw "File not found: '" + x + "'";
            }
            return Sk.builtinFiles["files"][x];
        }

        function runPythonCode() {
            const codeEditor = document.getElementById("pythonCodeEditor");
            const outputArea = document.getElementById("pythonOutput");
            const btnRun = document.getElementById("btnRunPython");

            if (!codeEditor || !outputArea) return;
            const prog = codeEditor.value;

            outputArea.innerText = "";
            btnRun.disabled = true;
            btnRun.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Menjalankan...';

            Sk.pre = "pythonOutput";
            Sk.configure({
                output: outf,
                read: builtinRead,
                inputfun: function(promptText) {
                    return window.prompt(promptText || "Masukkan input:");
                },
                inputfunTakesPrompt: true
            });

            (Sk.TurtleGraphics || (Sk.TurtleGraphics = {})).target = 'turtleCanvas';

            const myPromise = Sk.misceval.asyncToPromise(function() {
                return Sk.importMainWithBody("<stdin>", false, prog, true);
            });

            myPromise.then(function(mod) {
                btnRun.disabled = false;
                btnRun.innerHTML = '<i class="bi bi-play-fill fs-6 me-1"></i> Jalankan Kode (Run)';
            }, function(err) {
                outputArea.innerText += "\n[Error]: " + err.toString();
                btnRun.disabled = false;
                btnRun.innerHTML = '<i class="bi bi-play-fill fs-6 me-1"></i> Jalankan Kode (Run)';
            });
        }

        function resetPythonCode() {
            if (confirm("Kembalikan kode editor ke template awal?")) {
                const codeEditor = document.getElementById("pythonCodeEditor");
                if (codeEditor) {
                    codeEditor.value = initialPythonCode;
                }
                clearTerminalOutput();
            }
        }

        function clearTerminalOutput() {
            const outputArea = document.getElementById("pythonOutput");
            if (outputArea) {
                outputArea.innerText = "Terminal dibersihkan. Klik 'Jalankan Kode' untuk mengeksekusi kembali...";
            }
        }

        function kumpulkanHasilPython() {
            const editor = document.getElementById("pythonCodeEditor");
            const outputEl = document.getElementById("pythonOutput");
            const textarea = document.querySelector('.materi-jawaban');

            if (!editor || !textarea) {
                alert("Elemen editor atau lembar respon tidak ditemukan.");
                return;
            }

            const code = editor.value.trim();
            let output = outputEl ? outputEl.innerText.trim() : "";
            if (output.includes('Klik tombol "Jalankan Kode (Run)" di atas')) {
                output = '(Program belum dijalankan / Terminal kosong)';
            }

            const payload = `=== HASIL PRAKTIKUM PYTHON ===\n` +
                            `[KODE PROGRAM SAYA]:\n${code}\n\n` +
                            `[HASIL OUTPUT TERMINAL]:\n${output}\n\n` +
                            `[CATATAN & KESIMPULAN OBSERVASI]:\n`;

            if (textarea.value.trim().length > 0 && !textarea.value.includes("=== HASIL PRAKTIKUM PYTHON ===")) {
                textarea.value = payload + textarea.value;
            } else {
                textarea.value = payload;
            }

            const cardRespon = textarea.closest('.jr-card');
            if (cardRespon) {
                cardRespon.scrollIntoView({ behavior: 'smooth', block: 'center' });
                cardRespon.style.transition = 'box-shadow 0.4s ease, border-color 0.4s ease';
                cardRespon.style.boxShadow = '0 0 0 4px rgba(79, 70, 229, 0.35)';
                setTimeout(() => {
                    cardRespon.style.boxShadow = '';
                }, 2500);
            }

            textarea.focus();
        }
    </script>
<?php endif; ?>

<!-- Guided Learning Stepper Scripts -->
<?php if ($tipe_materi === 'interaktif'): ?>
    <script>
        let currentStepIdx = 0;
        const totalSteps = <?= $total_steps ?>;

        function showStep(idx) {
            document.querySelectorAll('.guided-step-item').forEach((el, i) => {
                if (i === idx) {
                    el.classList.remove('d-none');
                } else {
                    el.classList.add('d-none');
                }
            });

            currentStepIdx = idx;
            document.getElementById('currentStepNumber').textContent = idx + 1;

            const progressPct = Math.round(((idx + 1) / totalSteps) * 100);
            const pBar = document.getElementById('moduleProgressBar');
            if (pBar) {
                pBar.style.width = progressPct + '%';
            }

            const btnPrev = document.getElementById('btnPrevStep');
            const btnNext = document.getElementById('btnNextStep');

            if (btnPrev) {
                btnPrev.disabled = (idx === 0);
            }

            if (btnNext) {
                if (idx === totalSteps - 1) {
                    btnNext.innerHTML = '<i class="bi bi-check2-circle me-1"></i> Selesaikan Modul 🎉';
                    btnNext.className = 'btn btn-success rounded-pill px-4 fw-bold shadow-sm';
                } else {
                    btnNext.innerHTML = 'Langkah Berikutnya <i class="bi bi-arrow-right ms-1"></i>';
                    btnNext.className = 'btn btn-primary rounded-pill px-4 fw-bold shadow-sm';
                }
            }
        }

        function navigateStep(direction) {
            const nextIdx = currentStepIdx + direction;
            if (nextIdx >= 0 && nextIdx < totalSteps) {
                showStep(nextIdx);
                window.scrollTo({ top: 120, behavior: 'smooth' });
            } else if (nextIdx >= totalSteps) {
                // Finish module
                toggleSelesai(<?= $materi->id ?>);
            }
        }

        function selectQuizOption(stepIdx, optIdx) {
            document.getElementById(`selected_opt_${stepIdx}`).value = optIdx;
            const container = document.getElementById(`stepItem_${stepIdx}`);
            if (container) {
                container.querySelectorAll('.quiz-option-card').forEach((card, i) => {
                    if (i === optIdx) {
                        card.classList.add('selected');
                    } else {
                        card.classList.remove('selected');
                    }
                });
            }
        }

        function checkStepQuiz(stepIdx) {
            const selected = parseInt(document.getElementById(`selected_opt_${stepIdx}`).value);
            const correct = parseInt(document.getElementById(`correct_opt_${stepIdx}`).value);
            const expl = document.getElementById(`explanation_${stepIdx}`).value;
            const feedbackEl = document.getElementById(`quizFeedback_${stepIdx}`);

            if (selected === -1) {
                alert('Pilih salah satu jawaban terlebih dahulu.');
                return;
            }

            if (selected === correct) {
                feedbackEl.innerHTML = `<span class="text-success"><i class="bi bi-check-circle-fill me-1"></i> Tepat Sekali! ${expl || ''}</span>`;
            } else {
                feedbackEl.innerHTML = `<span class="text-danger"><i class="bi bi-x-circle-fill me-1"></i> Kurang tepat. Coba telaah kembali materinya!</span>`;
            }
        }
    </script>
<?php endif; ?>

<!-- Fullscreen Sim Helper -->
<script>
function toggleSimFullscreen() {
    const elem = document.getElementById('simContainer');
    if (!elem) return;
    if (!document.fullscreenElement) {
        elem.requestFullscreen().catch(err => alert("Tidak dapat beralih ke layar penuh: " + err.message));
    } else {
        document.exitFullscreen();
    }
}

function toggleSelesai(materiId) {
    fetch('<?= base_url("home/tandai_materi_selesai/") ?>' + materiId)
    .then(r => r.json())
    .then(res => {
        if(res.status) {
            window.location.reload();
        }
    });
}

function kirimRespon(btnElement) {
    const container = btnElement.closest('.jr-card');
    const jawaban = container.querySelector('.materi-jawaban').value;
    const fileInput = container.querySelector('.materi-file');
    const file = fileInput.files[0];

    if (!jawaban.trim() && !file) { 
        alert('Harap isi jawaban / catatan praktikum atau lampirkan berkas terlebih dahulu.'); 
        return; 
    }

    const btn = btnElement;
    const oldText = btn.innerHTML;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Mengirim data...';
    btn.disabled = true;

    const formData = new FormData();
    formData.append('materi_id', <?= $materi->id ?>);
    formData.append('jawaban', jawaban);
    if (file) {
        formData.append('file_respon', file);
    }

    fetch('<?= base_url("home/simpan_respon_materi") ?>', {
        method: 'POST',
        body: formData
    })
    .then(async r => {
        const text = await r.text();
        try {
            return JSON.parse(text);
        } catch (e) {
            console.error('Server response was not JSON:', text);
            throw new Error('Terjadi kesalahan pada server. Pastikan database sudah diperbarui.');
        }
    })
    .then(res => {
        if (res.status) {
            alert(res.message);
            window.location.reload();
        } else {
            alert(res.message);
            btn.innerHTML = oldText;
            btn.disabled = false;
        }
    })
    .catch(err => {
        alert(err.message);
        btn.innerHTML = oldText;
        btn.disabled = false;
    });
}

// ===== Simulasi Siswa Device Switcher =====
function switchSimulasiDevice(mode) {
    const wrapper = document.getElementById('studentWrapper');
    const btnMobile = document.getElementById('btnModeMobile');
    const btnDesktop = document.getElementById('btnModeDesktop');
    const notch = document.getElementById('phoneNotch');

    if (!wrapper) return;

    if (mode === 'mobile') {
        wrapper.style.maxWidth = '440px';
        wrapper.style.margin = '20px auto';
        wrapper.style.borderRadius = '36px';
        wrapper.style.boxShadow = '0 25px 60px -15px rgba(0, 0, 0, 0.4), 0 0 0 10px #1e293b, 0 0 0 12px #334155';
        wrapper.style.overflow = 'hidden';
        if (notch) notch.classList.remove('d-none');

        if (btnMobile) {
            btnMobile.className = 'btn btn-sm btn-primary rounded-pill px-3 py-1 fw-bold text-white shadow-sm';
        }
        if (btnDesktop) {
            btnDesktop.className = 'btn btn-sm rounded-pill px-3 py-1 fw-bold text-white btn-outline-light border-0';
        }
    } else {
        wrapper.style.maxWidth = '1020px';
        wrapper.style.margin = '15px auto';
        wrapper.style.borderRadius = '24px';
        wrapper.style.boxShadow = '0 10px 30px rgba(0, 0, 0, 0.08)';
        wrapper.style.overflow = 'visible';
        if (notch) notch.classList.add('d-none');

        if (btnDesktop) {
            btnDesktop.className = 'btn btn-sm btn-primary rounded-pill px-3 py-1 fw-bold text-white shadow-sm';
        }
        if (btnMobile) {
            btnMobile.className = 'btn btn-sm rounded-pill px-3 py-1 fw-bold text-white btn-outline-light border-0';
        }
    }
}

<?php if ($is_simulasi && $tipe_materi !== 'lab' && $tipe_materi !== 'interaktif'): ?>
document.addEventListener('DOMContentLoaded', function() {
    switchSimulasiDevice('mobile');
});
<?php endif; ?>
</script>

<!-- Modal Zoom Gambar Materi -->
<div class="modal fade" id="modalZoomImage" tabindex="-1" aria-labelledby="modalZoomImageLabel" aria-hidden="true" style="z-index: 99999;">
    <div class="modal-dialog modal-dialog-centered modal-xl modal-fullscreen-md-down" style="max-width: 95vw; max-height: 95vh;">
        <div class="modal-content border-0 shadow-2xl overflow-hidden" style="border-radius: 24px; background: rgba(15, 23, 42, 0.96); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); color: white; border: 1px solid rgba(255, 255, 255, 0.12) !important;">
            
            <div class="modal-header border-bottom border-white border-opacity-10 py-2.5 px-3 px-md-4 d-flex align-items-center justify-content-between" style="background: rgba(0, 0, 0, 0.25);">
                <div class="d-flex align-items-center gap-2.5 overflow-hidden me-2">
                    <div class="d-flex align-items-center justify-content-center rounded-3 bg-primary bg-opacity-25 text-primary border border-primary border-opacity-25" style="width: 36px; height: 36px; min-width: 36px;">
                        <i class="bi bi-image fs-6 text-info"></i>
                    </div>
                    <div class="text-truncate">
                        <h6 class="modal-title fw-bold text-white text-truncate mb-0" id="modalZoomImageLabel" style="font-size: 0.95rem; letter-spacing: -0.2px;">
                            Pratinjau Gambar Materi
                        </h6>
                        <small class="text-white-50 d-block" style="font-size: 0.72rem;">Klik gambar 2x atau gunakan kontrol untuk memperbesar</small>
                    </div>
                </div>
                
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

            <div class="modal-body p-0 position-relative d-flex align-items-center justify-content-center" style="min-height: 420px; height: 68vh; overflow: hidden; background: #070a10;">
                <div id="zoomImageWrapper" style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden; cursor: grab; user-select: none;">
                    <img id="zoomTargetImage" src="" alt="Zoomed Image" style="max-height: 90%; max-width: 90%; object-fit: contain; transition: transform 0.15s ease-out; transform-origin: center center; pointer-events: auto; will-change: transform; border-radius: 8px;">
                </div>

                <div class="position-absolute bottom-0 start-50 translate-middle-x mb-3 d-flex d-sm-none align-items-center gap-2 bg-dark bg-opacity-80 px-3 py-1.5 rounded-pill border border-white border-opacity-25 shadow-lg" style="backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); z-index: 10;">
                    <button type="button" class="btn btn-sm text-white p-1" onclick="zoomImageDelta(-0.25)"><i class="bi bi-zoom-out fs-5"></i></button>
                    <span id="zoomLevelTextMobile" class="text-white px-2 fw-bold" style="font-size: 0.8rem;">100%</span>
                    <button type="button" class="btn btn-sm text-white p-1" onclick="zoomImageDelta(0.25)"><i class="bi bi-zoom-in fs-5"></i></button>
                    <button type="button" class="btn btn-sm text-white-50 p-1 ms-1 border-start border-white border-opacity-25 ps-2" onclick="resetZoomImage()" title="Reset"><i class="bi bi-arrow-counterclockwise fs-6"></i></button>
                </div>

                <div id="zoomPanHint" class="position-absolute top-0 start-50 translate-middle-x mt-3 px-3 py-1 bg-black bg-opacity-60 rounded-pill text-white-50 border border-white border-opacity-10 d-none" style="font-size: 0.72rem; pointer-events: none; z-index: 10;">
                    <i class="bi bi-arrows-move me-1"></i> Klik & seret untuk menggeser gambar
                </div>
            </div>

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

        if (titleEl) titleEl.textContent = title || 'Pratinjau Gambar Materi';
        if (targetImg) targetImg.src = src;
        if (newTabBtn) newTabBtn.href = src;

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

    $(document).ready(function () {
        const wrapper = document.getElementById('zoomImageWrapper');
        const targetImg = document.getElementById('zoomTargetImage');
        const modalEl = document.getElementById('modalZoomImage');

        if (wrapper) {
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

            wrapper.addEventListener('wheel', function (e) {
                e.preventDefault();
                if (e.deltaY < 0) {
                    zoomImageDelta(0.25);
                } else {
                    zoomImageDelta(-0.25);
                }
            }, { passive: false });
        }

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

        if (modalEl) {
            modalEl.addEventListener('hidden.bs.modal', function () {
                resetZoomImage();
                if (targetImg) targetImg.src = '';
            });
        }
    });
</script>
