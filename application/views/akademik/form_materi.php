<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Fira+Code:wght@400;500;600&display=swap');

    :root {
        --p-primary: #4f46e5;
        --p-primary-soft: #eef2ff;
        --p-success: #10b981;
        --p-success-soft: #ecfdf5;
        --p-dark: #0f172a;
        --p-gray: #64748b;
        --card-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.03);
    }

    .form-materi-body {
        background: #f8fafc;
        min-height: 100vh;
        padding: 2rem;
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: var(--p-dark);
    }

    .p-card {
        background: white;
        border-radius: 24px;
        border: 1px solid rgba(226, 232, 240, 0.8);
        box-shadow: var(--card-shadow);
        margin-bottom: 1.5rem;
        overflow: hidden;
    }

    .form-control-premium {
        background: #f8fafc;
        border: 2px solid #e2e8f0;
        border-radius: 14px;
        padding: 0.85rem 1.2rem;
        transition: 0.3s;
        font-weight: 500;
        font-size: 0.95rem;
    }

    .form-control-premium:focus {
        background: white;
        border-color: var(--p-primary);
        box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
    }

    .nav-pills-format .nav-link {
        border-radius: 16px;
        padding: 1rem 1.5rem;
        font-weight: 700;
        font-size: 0.95rem;
        color: var(--p-gray);
        border: 2px solid #e2e8f0;
        background: white;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        text-align: center;
    }

    .nav-pills-format .nav-link:hover {
        border-color: #cbd5e1;
        background: #f8fafc;
        color: var(--p-dark);
    }

    .nav-pills-format .nav-link.active {
        background: var(--p-primary) !important;
        color: white !important;
        border-color: var(--p-primary) !important;
        box-shadow: 0 10px 20px -5px rgba(79, 70, 229, 0.3);
    }

    /* CKEditor Custom Styling */
    .ck-editor__content {
        min-height: 250px;
        border-bottom-left-radius: 14px !important;
        border-bottom-right-radius: 14px !important;
    }

    .ck-toolbar {
        border-top-left-radius: 14px !important;
        border-top-right-radius: 14px !important;
    }

    /* Step Builder Card */
    .step-card {
        border: 2px solid #e2e8f0;
        border-radius: 20px;
        background: white;
        transition: 0.2s ease;
    }

    .step-card:hover {
        border-color: #cbd5e1;
    }

    .step-num-badge {
        width: 34px;
        height: 34px;
        border-radius: 12px;
        background: var(--p-primary);
        color: white;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 0.9rem;
    }

    /* Code Editor Styling */
    .python-code-editor {
        font-family: 'Fira Code', monospace;
        background: #0f172a;
        color: #f8fafc;
        border-radius: 16px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        padding: 1.25rem;
        font-size: 14px;
        line-height: 1.6;
        tab-size: 4;
        width: 100%;
    }

    .python-code-editor:focus {
        outline: none;
        border-color: #10b981;
        box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.15);
    }
</style>

<div class="form-materi-body">
    <div class="container-fluid" style="max-width: 1300px;">

        <!-- Top Header & Navigation -->
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <a href="<?= base_url('akademik/materi/' . $jadwal->id) ?>" class="btn btn-outline-dark btn-sm rounded-pill px-3 py-1 fw-bold">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
                    </a>
                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1 fw-bold">
                        <?= $action == 'edit' ? 'Mode Sunting Materi' : 'Publikasi Materi Baru' ?>
                    </span>
                </div>
                <h3 class="fw-bold mb-0 text-dark">
                    <?= $action == 'edit' ? 'Sesuaikan Materi &amp; Praktikum' : 'Studio Pembuatan Materi &amp; Praktikum Digital' ?>
                </h3>
                <p class="text-muted small mb-0 mt-1">
                    <?= htmlspecialchars($info['mapel']) ?> &middot; Kelas <?= htmlspecialchars($info['rombel']) ?>
                </p>
            </div>

            <div class="d-flex align-items-center gap-2 flex-wrap">
                <a href="<?= base_url('akademik/materi/' . $jadwal->id) ?>" class="btn btn-light rounded-pill px-4 py-2 fw-bold">
                    Batal
                </a>
                <?php if ($action == 'edit'): ?>
                    <a href="<?= base_url('akademik/simulasi_siswa/' . $materi->id) ?>" target="_blank" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-bold" title="Uji Tampilan di Siswa">
                        <i class="bi bi-phone me-1"></i> Simulasi Siswa
                    </a>
                <?php endif; ?>
                <button type="button" class="btn btn-primary rounded-pill px-5 py-2 fw-bold shadow-sm" onclick="document.getElementById('btnSubmitForm').click()">
                    <i class="bi bi-check2-circle me-1"></i> <?= $action == 'edit' ? 'Simpan Perubahan' : 'Publikasikan Sekarang' ?>
                </button>
            </div>
        </div>

        <form action="<?= $action == 'edit' ? base_url('akademik/update_materi') : base_url('akademik/simpan_materi') ?>" method="post" enctype="multipart/form-data" id="formMateriUtama" onsubmit="return handleFormSubmitStudio()">
            <input type="hidden" name="jadwal_id" value="<?= $jadwal->id ?>">
            <?php if ($action == 'edit'): ?>
                <input type="hidden" name="id" value="<?= $materi->id ?>">
            <?php endif; ?>

            <?php 
            $curr_tipe = $materi->tipe_materi ?? 'dokumen';
            $curr_jlab = $materi->jenis_lab ?? 'phet_sains';
            $curr_lab_url = $materi->lab_url ?? '';
            $curr_konten = null;
            if (!empty($materi->konten_interaktif)) {
                $curr_konten = json_decode($materi->konten_interaktif, true);
            }
            ?>
            <input type="hidden" name="tipe_materi" id="studio_tipe_materi" value="<?= htmlspecialchars($curr_tipe) ?>">
            <input type="hidden" name="konten_interaktif" id="studio_konten_interaktif" value="<?= htmlspecialchars($materi->konten_interaktif ?? '') ?>">

            <!-- KARTU 1: FORMAT MODEL PEMBELAJARAN -->
            <div class="p-card p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h5 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-grid-fill text-primary me-2"></i>1. Pilih Format Model Pembelajaran
                    </h5>
                    <span class="text-muted small">Pilih format bahan ajar yang ingin Anda sajikan kepada siswa</span>
                </div>

                <div class="nav nav-pills nav-pills-format nav-fill gap-3" role="tablist">
                    <button type="button" class="nav-link <?= $curr_tipe === 'dokumen' ? 'active' : '' ?>" id="btn-format-dokumen" onclick="pilihFormatPembelajaran('dokumen')">
                        <div class="d-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-file-earmark-richtext fs-4 text-danger"></i>
                            <div class="text-start">
                                <div class="fw-bold">Dokumen &amp; Video Standar</div>
                                <small class="fw-normal text-muted" style="font-size: 11px;">PDF, Word, PPT, &amp; Video YouTube</small>
                            </div>
                        </div>
                    </button>
                    <button type="button" class="nav-link <?= $curr_tipe === 'interaktif' ? 'active' : '' ?>" id="btn-format-interaktif" onclick="pilihFormatPembelajaran('interaktif')">
                        <div class="d-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-diagram-3-fill fs-4 text-primary"></i>
                            <div class="text-start">
                                <div class="fw-bold">Modul Bertahap (Guided)</div>
                                <small class="fw-normal text-muted" style="font-size: 11px;">Teori ➔ Studi Kasus ➔ Kuis Nalar</small>
                            </div>
                        </div>
                    </button>
                    <button type="button" class="nav-link <?= $curr_tipe === 'lab' ? 'active' : '' ?>" id="btn-format-lab" onclick="pilihFormatPembelajaran('lab')">
                        <div class="d-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-cpu-fill fs-4 text-success"></i>
                            <div class="text-start">
                                <div class="fw-bold">Laboratorium Digital (Lab)</div>
                                <small class="fw-normal text-muted" style="font-size: 11px;">PhET Sains, GeoGebra Math, Python Coding</small>
                            </div>
                        </div>
                    </button>
                </div>
            </div>

            <!-- KARTU 2: INFORMASI DASAR (JUDUL & CP/TP) -->
            <div class="p-card p-4">
                <h5 class="fw-bold mb-3 text-dark">
                    <i class="bi bi-card-heading text-primary me-2"></i>2. Informasi Dasar Materi
                </h5>

                <div class="row g-4">
                    <div class="col-12">
                        <label class="form-label fw-bold text-muted small text-uppercase">Judul Materi / Praktikum <span class="text-danger">*</span></label>
                        <input type="text" name="judul" id="studio_judul" class="form-control form-control-premium" required value="<?= htmlspecialchars($materi->judul ?? '') ?>" placeholder="Contoh: Rangkaian Listrik DC &amp; Hukum Ohm / Dasar Logika Python">
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label fw-bold text-muted small text-uppercase mb-0">Capaian Pembelajaran (CP)</label>
                            <a href="<?= base_url('dok_akademik?mapel_id=' . $jadwal->mapel_id) ?>" target="_blank" class="small text-decoration-none fw-semibold">
                                <i class="bi bi-diagram-3 me-1"></i>Kelola CP/ATP/TP
                            </a>
                        </div>
                        <?php if (!empty($cp_resmi)): ?>
                            <select id="picker_cp_resmi" class="form-select form-select-sm mb-2 border-primary-subtle bg-light" onchange="applyCpResmi(this)">
                                <option value="">-- Pilih Cepat dari Bank CP Kementerian / Guru (<?= count($cp_resmi) ?>) --</option>
                                <?php foreach ($cp_resmi as $cpr): ?>
                                    <option value="<?= htmlspecialchars($cpr->deskripsi_cp) ?>" data-cp-id="<?= (int) $cpr->id ?>">
                                        [<?= htmlspecialchars($cpr->fase) ?>] <?= htmlspecialchars($cpr->elemen) ?> — <?= htmlspecialchars(mb_substr($cpr->deskripsi_cp, 0, 75)) ?>...
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        <?php endif; ?>
                        <input type="text" name="kd" id="studio_kd" list="list_cp" class="form-control form-control-premium" value="<?= htmlspecialchars($materi->kd ?? '') ?>" placeholder="Pilih dari referensi atau ketik CP...">
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label fw-bold text-muted small text-uppercase mb-0">Tujuan Pembelajaran (TP)</label>
                            <span class="small text-muted"><?= !empty($tp_resmi) ? count($tp_resmi) . ' TP tersedia' : 'Ketik manual atau tambah di CP/ATP/TP' ?></span>
                        </div>
                        <?php if (!empty($tp_resmi)): ?>
                            <select id="picker_tp_resmi" class="form-select form-select-sm mb-2 border-success-subtle bg-light" onchange="applyTpResmi(this)">
                                <option value="">-- Pilih Cepat dari Bank TP Kementerian / Guru (<?= count($tp_resmi) ?>) --</option>
                                <?php foreach ($tp_resmi as $tpr):
                                    $tp_label = ($tpr->kode_tp ? $tpr->kode_tp . ' — ' : '') . $tpr->deskripsi_tp;
                                ?>
                                    <option value="<?= htmlspecialchars($tp_label) ?>" data-cp-id="<?= (int) ($tpr->cp_id ?? 0) ?>">
                                        [Kls <?= htmlspecialchars($tpr->kelas) ?>/S<?= htmlspecialchars($tpr->semester) ?>] <?= htmlspecialchars(mb_substr($tp_label, 0, 90)) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        <?php endif; ?>
                        <input type="text" name="tp" id="studio_tp" list="list_tp" class="form-control form-control-premium" value="<?= htmlspecialchars($materi->tp ?? '') ?>" placeholder="Pilih dari referensi atau ketik TP...">
                    </div>
                </div>
            </div>

            <!-- ============================================================== -->
            <!-- SECTION FORMAT 1: DOKUMEN & VIDEO STANDAR                      -->
            <!-- ============================================================== -->
            <div id="section-studio-dokumen" class="format-studio-section <?= $curr_tipe === 'dokumen' ? '' : 'd-none' ?>">
                <div class="p-card p-4">
                    <h5 class="fw-bold mb-3 text-dark">
                        <i class="bi bi-file-earmark-text text-danger me-2"></i>3. Konten Dokumen, Video &amp; Petunjuk
                    </h5>

                    <div class="row g-4">
                        <div class="col-12">
                            <label class="form-label fw-bold text-muted small text-uppercase">Isi Materi / Petunjuk Belajar</label>
                            <textarea name="deskripsi" id="editor_studio" class="form-control" rows="8"><?= $materi->deskripsi ?? '' ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small text-uppercase">Berkas Modul / PDF / E-Book</label>
                            <input type="file" name="file_materi" class="form-control form-control-premium" accept=".pdf,.doc,.docx,.ppt,.pptx,.zip">
                            <?php if (!empty($materi->file_path)): ?>
                                <div class="mt-2 small text-muted">
                                    <i class="bi bi-check-circle-fill text-success me-1"></i> File saat ini: 
                                    <a href="<?= base_url('assets/materi/' . $materi->file_path) ?>" target="_blank" class="fw-bold text-primary"><?= htmlspecialchars($materi->file_path) ?></a>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small text-uppercase">Gambar Cover Materi</label>
                            <input type="file" name="image_materi" class="form-control form-control-premium" accept=".jpg,.jpeg,.png,.gif,.webp">
                            <?php if (!empty($materi->image_path)): ?>
                                <div class="mt-2 small text-muted">
                                    <i class="bi bi-image text-success me-1"></i> Cover saat ini: 
                                    <a href="<?= base_url('assets/materi/' . $materi->image_path) ?>" target="_blank" class="fw-bold text-primary"><?= htmlspecialchars($materi->image_path) ?></a>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold text-muted small text-uppercase">Link Video Tambahan (YouTube)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-danger border-end-0"><i class="bi bi-youtube"></i></span>
                                <input type="url" name="link_video" class="form-control form-control-premium border-start-0" value="<?= htmlspecialchars($materi->link_video ?? '') ?>" placeholder="https://www.youtube.com/watch?v=...">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ============================================================== -->
            <!-- SECTION FORMAT 2: MODUL BERTAHAP (GUIDED LEARNING)             -->
            <!-- ============================================================== -->
            <div id="section-studio-interaktif" class="format-studio-section <?= $curr_tipe === 'interaktif' ? '' : 'd-none' ?>">
                <div class="p-card p-4">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
                        <div>
                            <h5 class="fw-bold mb-1 text-dark">
                                <i class="bi bi-diagram-3-fill text-primary me-2"></i>3. Desain Tahapan Modul Belajar
                            </h5>
                            <p class="text-muted small mb-0">Rancang pengalaman belajar terstruktur dengan materi bertingkat dan kuis cek pemahaman nalar di setiap langkahnya.</p>
                        </div>
                        <button type="button" class="btn btn-outline-primary rounded-pill px-4 fw-bold" onclick="loadContohModulStudio()">
                            <i class="bi bi-magic me-1"></i> Muat Template Contoh
                        </button>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted small text-uppercase">Pengantar Singkat Modul</label>
                        <textarea id="studio_deskripsi_interaktif" class="form-control form-control-premium" rows="2" placeholder="Tuliskan gambaran umum materi ini untuk siswa..."><?= htmlspecialchars($curr_konten['intro'] ?? ($materi->deskripsi ?? '')) ?></textarea>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold text-dark mb-0"><i class="bi bi-list-check me-1 text-primary"></i> Daftar Langkah Belajar</h6>
                        <button type="button" class="btn btn-primary btn-sm rounded-pill px-3 fw-bold" onclick="tambahStepRowStudio()">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Langkah
                        </button>
                    </div>

                    <div id="studio_steps_container" class="d-flex flex-column gap-3 mb-4">
                        <!-- Dynamic Steps will be injected by JavaScript -->
                    </div>

                    <button type="button" class="btn btn-outline-primary w-100 py-3 rounded-4 fw-bold border-2 border-dashed" onclick="tambahStepRowStudio()">
                        <i class="bi bi-plus-circle-fill me-2"></i> Tambah Tahap Belajar Baru
                    </button>
                </div>
            </div>

            <!-- ============================================================== -->
            <!-- SECTION FORMAT 3: LABORATORIUM DIGITAL (VIRTUAL LAB)           -->
            <!-- ============================================================== -->
            <div id="section-studio-lab" class="format-studio-section <?= $curr_tipe === 'lab' ? '' : 'd-none' ?>">
                <div class="p-card p-4">
                    <h5 class="fw-bold mb-3 text-dark">
                        <i class="bi bi-cpu-fill text-success me-2"></i>3. Konfigurasi Laboratorium Digital &amp; Praktikum
                    </h5>

                    <!-- Kategori & Preset Picker -->
                    <div class="p-4 bg-light rounded-4 border mb-4">
                        <div class="row g-4 align-items-center">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-dark small text-uppercase mb-1">
                                    <i class="bi bi-sliders me-1"></i> Kategori Laboratorium Digital
                                </label>
                                <select name="jenis_lab" id="studio_jenis_lab" class="form-select form-control-premium" onchange="handleJenisLabChangeStudio()">
                                    <option value="phet_sains" <?= $curr_jlab === 'phet_sains' ? 'selected' : '' ?>>🧪 Sains &amp; MIPA (Fisika, Kimia, Biologi - PhET Simulator)</option>
                                    <option value="geogebra_math" <?= $curr_jlab === 'geogebra_math' ? 'selected' : '' ?>>📐 Matematika (GeoGebra &amp; Desmos)</option>
                                    <option value="coding_python" <?= $curr_jlab === 'coding_python' ? 'selected' : '' ?>>💻 Informatika (Python Coding Lab &amp; Terminal)</option>
                                    <option value="peta_geografi" <?= $curr_jlab === 'peta_geografi' ? 'selected' : '' ?>>🌍 Geografi &amp; Peta Digital (SIG, Windy &amp; Cuaca Global)</option>
                                    <option value="ekonomi_sim" <?= $curr_jlab === 'ekonomi_sim' ? 'selected' : '' ?>>📊 Ekonomi &amp; Akuntansi (Kurva Pasar &amp; Keuangan)</option>
                                    <option value="audio_bahasa" <?= $curr_jlab === 'audio_bahasa' ? 'selected' : '' ?>>🎧 Bahasa (Listening &amp; Vocabulary)</option>
                                    <option value="custom_embed" <?= $curr_jlab === 'custom_embed' ? 'selected' : '' ?>>🌐 Laboratorium Digital Terbuka (URL Iframe Luar)</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold text-dark small text-uppercase mb-1">
                                    <i class="bi bi-lightning-charge-fill text-warning me-1"></i> Preset Cepat Siap Pakai (SMA Kelas X, XI, XII)
                                </label>
                                <select id="studio_preset_select" class="form-select form-control-premium" onchange="applyLabPresetStudio(this.value)">
                                    <option value="">-- Pilih Simulasi Otomatis Semua Mapel (Klik untuk Terapkan) --</option>
                                    
                                    <optgroup label="⚡ Fisika SMA (Kelas X, XI, XII)">
                                        <option value="fisika_x_parabola">[Fisika X] Gerak Parabola &amp; Sudut Elevasi</option>
                                        <option value="fisika_x_vektor">[Fisika X] Penjumlahan Vektor &amp; Resultan Gaya</option>
                                        <option value="fisika_x_newton">[Fisika X] Hukum Newton &amp; Gaya Gesek</option>
                                        <option value="fisika_xi_gas_ideal">[Fisika XI] Teori Kinetik Gas &amp; Termodinamika</option>
                                        <option value="fisika_xi_gelombang">[Fisika XI] Gelombang Tali, Frekuensi &amp; Resonansi</option>
                                        <option value="fisika_xi_fluida">[Fisika XI] Tekanan Hidrostatis &amp; Hukum Pascal</option>
                                        <option value="fisika_xii_listrik_dc">[Fisika XII] Rangkaian Listrik DC &amp; Hukum Kirchhoff</option>
                                        <option value="fisika_xii_hukum_ohm">[Fisika XII] Hukum Ohm (V = I × R)</option>
                                        <option value="fisika_xii_faraday">[Fisika XII] Induksi Elektromagnetik Faraday</option>
                                        <option value="fisika_xii_fotolistrik">[Fisika XII] Efek Fotolistrik &amp; Fisika Kuantum</option>
                                    </optgroup>

                                    <optgroup label="🧪 Kimia SMA (Kelas X, XI, XII)">
                                        <option value="kimia_x_atom">[Kimia X] Membangun Struktur Atom &amp; Isotop</option>
                                        <option value="kimia_x_bentuk_molekul">[Kimia X] Bentuk Geometri Molekul (VSEPR)</option>
                                        <option value="kimia_x_setara_reaksi">[Kimia X] Penyetaraan Reaksi Kimia</option>
                                        <option value="kimia_xi_ph_scale">[Kimia XI] Larutan Asam-Basa &amp; Skala pH</option>
                                        <option value="kimia_xi_konsentrasi">[Kimia XI] Konsentrasi Molaritas &amp; Pengenceran</option>
                                        <option value="kimia_xi_reaksi_pembatas">[Kimia XI] Stoikiometri &amp; Pereaksi Pembatas</option>
                                        <option value="kimia_xii_polaritas">[Kimia XII] Kepolaran Molekul &amp; Gaya Antarmolekul</option>
                                        <option value="kimia_xii_radioaktif">[Kimia XII] Kimia Inti &amp; Peluruhan Radioaktif Alpha</option>
                                    </optgroup>

                                    <optgroup label="🧬 Biologi SMA (Kelas X, XI, XII)">
                                        <option value="biologi_x_seleksi_alam">[Biologi X] Ekosistem, Adaptasi &amp; Seleksi Alam</option>
                                        <option value="biologi_xi_membran_sel">[Biologi XI] Saluran Membran &amp; Transpor Sel</option>
                                        <option value="biologi_xi_penglihatan_mata">[Biologi XI] Fisiologi Sistem Indra &amp; Penglihatan Warna</option>
                                        <option value="biologi_xii_ekspresi_gen">[Biologi XII] Genetika Molekuler &amp; Sintesis Protein</option>
                                    </optgroup>

                                    <optgroup label="📐 Matematika SMA (Kelas X, XI, XII)">
                                        <option value="matematika_x_fungsi_kuadrat">[Matematika X] Grafik Fungsi Kuadrat &amp; Parabola</option>
                                        <option value="matematika_x_trigonometri">[Matematika X] Trigonometri &amp; Lingkaran Satuan</option>
                                        <option value="matematika_xi_lingkaran">[Matematika XI] Geometri Analitik &amp; Persamaan Lingkaran</option>
                                        <option value="matematika_xi_transformasi">[Matematika XI] Transformasi Geometri (Translasi/Rotasi)</option>
                                        <option value="matematika_xi_statistika">[Matematika XI] Statistika Deskriptif, Kuartil &amp; Boxplot</option>
                                        <option value="matematika_xii_dimensi_tiga">[Matematika XII] Geometri Ruang Dimensi Tiga (3D)</option>
                                        <option value="matematika_xii_turunan">[Matematika XII] Kalkulus Turunan &amp; Garis Singgung Kurva</option>
                                        <option value="matematika_xii_integral">[Matematika XII] Kalkulus Integral &amp; Luas Daerah Kurva</option>
                                    </optgroup>

                                    <optgroup label="💻 Informatika &amp; Coding Python (Kelas X, XI, XII)">
                                        <option value="informatika_x_dasar">[Informatika X] Dasar Python: Variabel, Input &amp; Output</option>
                                        <option value="informatika_x_percabangan">[Informatika X] Logika Percabangan (if-elif-else)</option>
                                        <option value="informatika_xi_looping">[Informatika XI] Algoritma Perulangan &amp; Deret (for &amp; while)</option>
                                        <option value="informatika_xi_list">[Informatika XI] Struktur Data List / Array &amp; Olah Nilai</option>
                                        <option value="informatika_xii_fungsi">[Informatika XII] Pemrograman Modular / Fungsi (def)</option>
                                        <option value="informatika_xii_sorting">[Informatika XII] Algoritma Pengurutan (Bubble / Selection Sort)</option>
                                    </optgroup>

                                    <optgroup label="🌍 Geografi SMA (Peta Digital &amp; SIG)">
                                        <option value="geografi_x_peta_topografi">[Geografi X] Pemetaan Wilayah &amp; Peta Topografi Digital (SIG)</option>
                                        <option value="geografi_xi_iklim_windy">[Geografi XI] Dinamika Cuaca, Arah Angin &amp; Iklim Global (Windy)</option>
                                        <option value="geografi_xii_sig_tata_ruang">[Geografi XII] SIG &amp; Analisis Tata Ruang Wilayah</option>
                                    </optgroup>

                                    <optgroup label="📊 Ekonomi &amp; Akuntansi SMA">
                                        <option value="ekonomi_x_permintaan_penawaran">[Ekonomi X] Mekanisme Pasar &amp; Titik Keseimbangan</option>
                                        <option value="ekonomi_xi_pendapatan_nasional">[Ekonomi XI] Perhitungan Pendapatan Nasional &amp; Pajak (Python)</option>
                                        <option value="akuntansi_xii_jurnal_umum">[Akuntansi XII] Siklus Akuntansi &amp; Jurnal Umum Transaksi</option>
                                    </optgroup>

                                    <optgroup label="🏛️ Sejarah &amp; Sosiologi SMA">
                                        <option value="sejarah_x_timeline_nusantara">[Sejarah X] Konsep Kronologis &amp; Garis Waktu Nusantara</option>
                                        <option value="sejarah_xi_pergerakan_nasional">[Sejarah XI] Garis Waktu Pergerakan Nasional &amp; Proklamasi 1945</option>
                                        <option value="sosiologi_xi_stratifikasi">[Sosiologi XI] Piramida Stratifikasi Sosial &amp; Diferensiasi</option>
                                    </optgroup>

                                    <optgroup label="🇮🇩 Bahasa Indonesia SMA">
                                        <option value="bindonesia_x_lho">[B. Indonesia X] Struktur Teks Laporan Hasil Observasi (LHO)</option>
                                        <option value="bindonesia_xi_eksplanasi">[B. Indonesia XI] Kausalitas Teks Eksplanasi Fenomena Alam</option>
                                        <option value="bindonesia_xii_editorial">[B. Indonesia XII] Menulis Teks Editorial &amp; Opini Kritis</option>
                                    </optgroup>

                                    <optgroup label="🇬🇧 Bahasa Inggris SMA">
                                        <option value="binggris_x_descriptive">[B. Inggris X] Descriptive Text &amp; Sensory Details</option>
                                        <option value="binggris_xi_exposition">[B. Inggris XI] Analytical Exposition Text &amp; Arguments</option>
                                        <option value="binggris_xii_job_interview">[B. Inggris XII] Professional Job Interview &amp; Application</option>
                                    </optgroup>

                                    <optgroup label="🏃 PJOK &amp; Fisiologi Olahraga">
                                        <option value="pjok_x_kalkulator_bmi">[PJOK X] Kalkulator BMI &amp; Kebugaran Jasmani (Python)</option>
                                        <option value="pjok_xi_denyut_nadi">[PJOK XI] Analisis Zona Latihan Denyut Nadi Maksimal (Python)</option>
                                    </optgroup>

                                    <optgroup label="🇮🇩 Pendidikan Pancasila / PKn">
                                        <option value="pkn_x_tata_hukum">[Pancasila X] Hierarki Peraturan Perundang-undangan RI</option>
                                    </optgroup>

                                    <optgroup label="🎨 Seni Budaya &amp; Prakarya (PKWU)">
                                        <option value="seni_x_color_wheel">[Seni Budaya X] Lingkaran Teori Warna &amp; Nirmana (Color Wheel)</option>
                                        <option value="pkwu_xii_bmc">[PKWU XII] Business Model Canvas (BMC) Produk Kreatif</option>
                                    </optgroup>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Simulator URL -->
                    <div id="studio_lab_url_wrapper" class="mb-4 <?= $curr_jlab === 'coding_python' ? 'd-none' : '' ?>">
                        <label class="form-label fw-bold text-muted small text-uppercase">URL Embed Simulator / Laboratorium Digital</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-link-45deg"></i></span>
                            <input type="url" name="lab_url" id="studio_lab_url" class="form-control form-control-premium border-start-0" value="<?= htmlspecialchars($curr_lab_url) ?>" placeholder="https://phet.colorado.edu/sims/html/... atau https://www.geogebra.org/...">
                            <button type="button" class="btn btn-outline-secondary px-4 fw-bold" onclick="testSimulatorUrlStudio()">
                                <i class="bi bi-box-arrow-up-right me-1"></i> Tes Buka
                            </button>
                        </div>
                        <small class="text-muted mt-1 d-block">Simulasi akan tampil secara interaktif di layar siswa dengan kontrol layar penuh.</small>
                    </div>

                    <!-- Python Starter Code Editor -->
                    <div id="studio_python_wrapper" class="mb-4 <?= $curr_jlab === 'coding_python' ? '' : 'd-none' ?>">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label fw-bold text-muted small text-uppercase mb-0">
                                <i class="bi bi-code-slash text-success me-1"></i> Template Kode Python Awal (Starter Code)
                            </label>
                            <span class="badge bg-dark text-warning small font-monospace px-3 py-1 rounded-pill">
                                Python 3 (Skulpt In-Browser Runner)
                            </span>
                        </div>
                        <textarea id="studio_python_starter" class="python-code-editor" rows="12" spellcheck="false" placeholder="# Tulis kode Python awal untuk dicoba atau dieksplorasi siswa..."><?= htmlspecialchars($curr_konten['starter_code'] ?? "# Tulis program Python Anda di sini\nprint('Halo Dunia!')\n") ?></textarea>
                    </div>

                    <!-- Petunjuk Praktikum -->
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small text-uppercase">Petunjuk Praktikum &amp; Lembar Eksplorasi Siswa</label>
                        <textarea id="studio_lab_instruksi" class="form-control form-control-premium" rows="5" placeholder="Tulis langkah-langkah praktikum dan instruksi eksperimen yang harus dikerjakan siswa..."><?= htmlspecialchars($curr_konten['instruksi'] ?? ($materi->deskripsi ?? '')) ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Bottom Floating Action Bar -->
            <div class="p-card p-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
                <a href="<?= base_url('akademik/materi/' . $jadwal->id) ?>" class="btn btn-light rounded-pill px-4 py-2 fw-bold">
                    <i class="bi bi-arrow-left me-1"></i> Kembali Tanpa Menyimpan
                </a>
                <div class="d-flex align-items-center gap-2">
                    <?php if ($action == 'edit'): ?>
                        <a href="<?= base_url('akademik/simulasi_siswa/' . $materi->id) ?>" target="_blank" class="btn btn-outline-primary rounded-pill px-4 py-3 fw-bold" title="Uji Tampilan di Siswa">
                            <i class="bi bi-phone me-1"></i> Uji Simulasi Siswa
                        </a>
                    <?php endif; ?>
                    <button type="submit" id="btnSubmitForm" class="btn btn-primary rounded-pill px-5 py-3 fw-bold shadow-sm">
                        <i class="bi bi-check2-circle me-2"></i> <?= $action == 'edit' ? 'Simpan Perubahan Materi' : 'Publikasikan Materi Sekarang' ?>
                    </button>
                </div>
            </div>
        </form>

    </div>
</div>

<datalist id="list_cp">
    <?php if (!empty($cp_resmi)):
        foreach ($cp_resmi as $cpr): ?>
            <option value="<?= htmlspecialchars($cpr->deskripsi_cp) ?>">
        <?php endforeach; endif; ?>
    <?php if (!empty($bank_cp)):
        foreach ($bank_cp as $cp): ?>
            <option value="<?= htmlspecialchars($cp->isi) ?>">
            <?php endforeach; endif; ?>
</datalist>

<datalist id="list_tp">
    <?php if (!empty($tp_resmi)):
        foreach ($tp_resmi as $tpr):
            $tp_val = ($tpr->kode_tp ? $tpr->kode_tp . ' — ' : '') . $tpr->deskripsi_tp; ?>
            <option value="<?= htmlspecialchars($tp_val) ?>">
        <?php endforeach; endif; ?>
    <?php if (!empty($bank_tp)):
        foreach ($bank_tp as $tp): ?>
            <option value="<?= htmlspecialchars($tp->isi) ?>">
            <?php endforeach; endif; ?>
</datalist>

<script>
function applyCpResmi(sel) {
    if (!sel || !sel.value) return;
    const input = document.getElementById('studio_kd');
    if (input) input.value = sel.value;

    const chosenCpId = sel.options[sel.selectedIndex]?.getAttribute('data-cp-id');
    const tpPicker = document.getElementById('picker_tp_resmi');
    if (tpPicker && chosenCpId) {
        Array.from(tpPicker.options).forEach((opt, idx) => {
            if (idx === 0) return;
            const optCpId = opt.getAttribute('data-cp-id');
            opt.hidden = (optCpId && optCpId !== '0' && optCpId !== chosenCpId);
        });
    }
}

function applyTpResmi(sel) {
    if (!sel || !sel.value) return;
    const input = document.getElementById('studio_tp');
    if (input) input.value = sel.value;
}
</script>

<script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>
<script>
    let editorStudio = null;
    ClassicEditor
        .create(document.querySelector('#editor_studio'), {
            toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', 'insertTable', 'undo', 'redo']
        })
        .then(editor => { editorStudio = editor; })
        .catch(error => { console.error(error); });

    // Presets Dictionary
    const STUDIO_PRESETS = {
        // ==========================================
        // ⚡ FISIKA SMA (KELAS X, XI, XII)
        // ==========================================
        "fisika_x_parabola": {
            category: "phet_sains",
            name: "Fisika X: Gerak Parabola & Sudut Elevasi",
            url: "https://phet.colorado.edu/sims/html/projectile-motion/latest/projectile-motion_all.html",
            desc: "<p>Praktikum gerak dua dimensi peluru/parabola. Menghitung pengaruh sudut elevasi (30°, 45°, 60°), kecepatan awal (v0), massa benda, dan hambatan udara terhadap tinggi puncak maksimum (Y maks) dan jarak jangkauan terjauh (X maks).</p>",
            instructions: "1. Atur sudut elevasi meriam pada 30°, 45°, dan 60° dengan kecepatan awal 15 m/s.\n2. Tembakkan proyektil lalu gunakan pita pengukur virtual untuk mencatat tinggi maksimum dan jarak jangkauan terjauh.\n3. Uji apakah sudut 45° selalu menghasilkan jarak terjauh pada kondisi tanpa hambatan udara.\n4. Berikan hambatan udara (air resistance) dan amati perubahan lintasan proyektil.",
            cp: "Menerapkan prinsip kinematika gerak lurus dan gerak parabola dalam pemecahan masalah fisis kontekstual.",
            tp: "Peserta didik mampu menganalisis hubungan sudut elevasi dan kecepatan awal terhadap jarak jangkauan gerak parabola."
        },
        "fisika_x_vektor": {
            category: "phet_sains",
            name: "Fisika X: Penjumlahan Vektor & Resultan Gaya",
            url: "https://phet.colorado.edu/sims/html/vector-addition/latest/vector-addition_all.html",
            desc: "<p>Visualisasi konsep vektor fisis: besar (magnitudo) dan arah vektor. Eksplorasi penjumlahan vektor metode grafis jajar genjang, poligon, serta penguraian analitis ke komponen sumbu horizontal (X) dan vertikal (Y).</p>",
            instructions: "1. Tarik vektor A dan vektor B ke kanvas kisi koordinat Cartesius.\n2. Amati nilai komponen Ax, Ay, Bx, dan By serta sudut theta yang terbentuk.\n3. Centang opsi 'Show Sum' untuk memverifikasi resultan vektor R = A + B secara analitis dan grafis.\n4. Ubah arah salah satu vektor sebesar 180° dan perhatikan perubahan resultannya.",
            cp: "Menganalisis besaran fisis pada vektor dan penerapannya dalam prinsip dinamika gerak.",
            tp: "Peserta didik dapat menguraikan dan menjumlahkan dua atau lebih vektor gaya secara grafis dan analitis."
        },
        "fisika_x_newton": {
            category: "phet_sains",
            name: "Fisika X: Hukum Newton & Gaya Gesek Permukaan",
            url: "https://phet.colorado.edu/sims/html/forces-and-motion-basics/latest/forces-and-motion-basics_all.html",
            desc: "<p>Laboratorium dinamika gerak lurus. Menganalisis pengaruh gaya dorong luar (F), massa benda (m), gaya gesek statis/kinetis (f), dan resultan gaya terhadap percepatan benda (a) sesuai Hukum II Newton (Sigma F = m * a).</p>",
            instructions: "1. Letakkan peti kayu 50 kg di atas lintasan datar bertumpu.\n2. Berikan gaya dorong bertahap dari 50 N hingga 200 N dan amati kapan benda mulai bergerak.\n3. Aktifkan indikator gaya gesek (Friction) dan catat besar gaya gesek maksimum.\n4. Tambahkan beban benda di atas peti dan amati perubahan percepatan geraknya.",
            cp: "Menganalisis hubungan antara gaya, massa, dan gerakan benda pada lintasan lurus.",
            tp: "Peserta didik mampu membuktikan pengaruh resultan gaya dan koefisien gesek terhadap percepatan gerak benda."
        },
        "fisika_xi_gas_ideal": {
            category: "phet_sains",
            name: "Fisika XI: Teori Kinetik Gas & Termodinamika",
            url: "https://phet.colorado.edu/sims/html/gas-properties/latest/gas-properties_all.html",
            desc: "<p>Eksperimen mikroskopis partikel gas ideal di dalam ruang tertutup. Membuktikan hubungan tekanan (P), volume (V), dan suhu mutlak (T) sesuai hukum Boyle, Gay-Lussac, dan persamaan gas ideal (P * V = n * R * T).</p>",
            instructions: "1. Pompa 100 partikel gas berat ke dalam ruang bejana tertutup.\n2. Panaskan bejana menggunakan api di bawahnya, amati perubahan jarum penunjuk tekanan (Pressure gauge).\n3. Kunci parameter Suhu (T konstan), ubah ukuran dinding volume bejana, dan buktikan Hukum Boyle (P1 * V1 = P2 * V2).\n4. Catat kesimpulan hubungan energi kinetik rata-rata partikel terhadap kenaikan suhu.",
            cp: "Menerapkan hukum-hukum termodinamika dan teori kinetik gas dalam proses fisis nyata.",
            tp: "Peserta didik dapat menyelidiki hubungan variabel tekanan, volume, dan suhu pada gas ideal secara eksperimen virtual."
        },
        "fisika_xi_gelombang": {
            category: "phet_sains",
            name: "Fisika XI: Gelombang Tali, Frekuensi & Resonansi",
            url: "https://phet.colorado.edu/sims/html/wave-on-a-string/latest/wave-on-a-string_all.html",
            desc: "<p>Eksplorasi pembentukan gelombang mekanik transversal pada seutas tali. Mengukur panjang gelombang (lambda), frekuensi (f), periode (T), cepat rambat gelombang (v = lambda * f), serta fenomena pantulan gelombang ujung terikat vs ujung bebas.</p>",
            instructions: "1. Pilih mode 'Oscillate' dan atur ujung tali menjadi 'Fixed End' (ujung terikat).\n2. Atur frekuensi pada 1.00 Hz dan redaman (damping) menjadi 'None'.\n3. Gunakan penggaris dan stopwatch virtual untuk mengukur panjang satu gelombang penuh (1 bukit + 1 lembah).\n4. Hitung cepat rambat gelombang dan bandingkan ketika tegangan tali (Tension) diubah ke High vs Low.",
            cp: "Menganalisis karakteristik gelombang mekanik dan gelombang stasioner.",
            tp: "Peserta didik mampu menghitung cepat rambat gelombang mekanik berdasarkan panjang gelombang dan frekuensi osilasi."
        },
        "fisika_xi_fluida": {
            category: "phet_sains",
            name: "Fisika XI: Tekanan Hidrostatis & Hukum Pascal",
            url: "https://phet.colorado.edu/sims/html/under-pressure/latest/under-pressure_all.html",
            desc: "<p>Laboratorium mekanika fluida statis. Mengukur tekanan hidrostatis zat cair pada berbagai kedalaman (Ph = rho * g * h) serta membuktikan prinsip bejana berhubungan dan pengaruh tekanan atmosfer udara luar.</p>",
            instructions: "1. Isi kolam dengan cairan air murni (massa jenis 1000 kg/m^3).\n2. Masukkan sensor tekanan (Pressure Sensor) pada kedalaman 1 meter, 2 meter, dan 3 meter, lalu catat nilai tekanannya.\n3. Ganti fluida dengan madu (densitas lebih besar) atau bensin (densitas lebih kecil), amati perbedaannya.\n4. Matikan tekanan atmosfer bumi dan amati pengaruh tekanan absolut vs tekanan ukur hidrostatis murni.",
            cp: "Menerapkan hukum-hukum fluida statik dan dinamik dalam kehidupan sehari-hari.",
            tp: "Peserta didik mampu menganalisis faktor kedalaman dan massa jenis zat cair terhadap besarnya tekanan hidrostatis."
        },
        "fisika_xii_listrik_dc": {
            category: "phet_sains",
            name: "Fisika XII: Rangkaian Listrik DC & Hukum Kirchhoff",
            url: "https://phet.colorado.edu/sims/html/circuit-construction-kit-dc/latest/circuit-construction-kit-dc_all.html",
            desc: "<p>Laboratorium sirkuit listrik interaktif arus searah (DC). Merangkai baterai, kabel konduktor, sakelar, resistor, dan lampu pijar. Membuktikan Hukum I Kirchhoff (arus cabang) dan Hukum II Kirchhoff (tegangan loop) pada rangkaian seri dan paralel.</p>",
            instructions: "1. Susun rangkaian tertutup dengan 1 baterai 9V dan 2 resistor identik secara seri.\n2. Pasang Voltmeter pada masing-masing resistor dan catat pembagian tegangannya.\n3. Ubah susunan resistor menjadi paralel, lalu pasang Amperemeter pada cabang utama dan masing-masing cabang.\n4. Buktikan bahwa kuat arus masuk percabangan sama dengan kuat arus total yang keluar.",
            cp: "Menerapkan konsep listrik arus searah (DC), hukum Ohm, dan hukum Kirchhoff pada rangkaian listrik.",
            tp: "Peserta didik dapat merancang dan menguji karakteristik arus dan tegangan pada rangkaian seri-paralel."
        },
        "fisika_xii_hukum_ohm": {
            category: "phet_sains",
            name: "Fisika XII: Hukum Ohm & Hambatan Kawat (V = I × R)",
            url: "https://phet.colorado.edu/sims/html/ohms-law/latest/ohms-law_all.html",
            desc: "<p>Laboratorium visualisasi hubungan proporsional antara Beda Potensial (V), Kuat Arus (I), dan Hambatan Listrik (R). Mengamati representasi visual ukuran variabel dan perpindahan elektron.</p>",
            instructions: "1. Geser slider Tegangan baterai (V) dari 1.5 V hingga 9.0 V dan perhatikan ukuran huruf kuat arus (I).\n2. Geser slider Hambatan kawat (R) dari 100 Ohm hingga 1000 Ohm dan amati perubahannya.\n3. Plotkan data V terhadap I pada buku catatan dan buktikan bahwa kemiringan grafik (gradien) menunjukkan nilai resistansi R.",
            cp: "Menganalisis prinsip kerja peralatan listrik searah dalam kehidupan sehari-hari.",
            tp: "Peserta didik mampu membuktikan hubungan berbanding lurus antara tegangan dan arus listrik pada nilai resistansi konstan."
        },
        "fisika_xii_faraday": {
            category: "phet_sains",
            name: "Fisika XII: Induksi Elektromagnetik & Hukum Faraday",
            url: "https://phet.colorado.edu/sims/html/faradays-law/latest/faradays-law_all.html",
            desc: "<p>Eksperimen pembentukan Gaya Gerak Listrik (GGL) induksi menggunakan magnet batang dan kumparan solenoida. Mengamati pengaruh kecepatan gerak magnet, arah kutub magnet, dan jumlah lilitan kumparan terhadap nyala lampu galvanometer.</p>",
            instructions: "1. Gerakkan magnet batang kutub Utara mendekati dan memasuki kumparan kawat.\n2. Perhatikan arah simpangan jarum galvanometer dan terangnya nyala lampu.\n3. Balikkan magnet kutub Selatan dan ulangi gerakan, amati arah arus induksinya (Hukum Lenz).\n4. Bandingkan hasil simpangan galvanometer antara kumparan 2 lilitan vs kumparan 4 lilitan.",
            cp: "Menganalisis fenomena induksi elektromagnetik dan penerapannya dalam teknologi pembangkit energi.",
            tp: "Peserta didik dapat menjelaskan faktor-faktor yang mempengaruhi besar dan arah GGL induksi elektromagnetik."
        },
        "fisika_xii_fotolistrik": {
            category: "phet_sains",
            name: "Fisika XII: Efek Fotolistrik & Fisika Kuantum",
            url: "https://phet.colorado.edu/sims/html/photoelectric/latest/photoelectric_all.html",
            desc: "<p>Laboratorium fisika modern dan dualisme gelombang-partikel cahaya. Meneliti pelepasan elektron foto dari permukaan pelat logam saat disinari foton cahaya dengan frekuensi di atas frekuensi ambang (Hukum Planck & Einstein: E = h * f).</p>",
            instructions: "1. Pilih target logam Natrium (Sodium).\n2. Atur panjang gelombang cahaya pada warna merah (frekuensi rendah), amati apakah elektron terlepas.\n3. Geser spektrum ke arah ultraviolet (frekuensi tinggi) dan amati arus elektron yang mengalir.\n4. Ubah intensitas cahaya dan catat pengaruh intensitas terhadap jumlah elektron yang terlepas vs energi kinetik elektron.",
            cp: "Menganalisis konsep foton, efek fotolistrik, dan radiasi benda hitam dalam perkembangan fisika kuantum.",
            tp: "Peserta didik mampu membuktikan bahwa pelepasan elektron foto bergantung pada frekuensi foton bukan intensitas cahaya."
        },

        // ==========================================
        // 🧪 KIMIA SMA (KELAS X, XI, XII)
        // ==========================================
        "kimia_x_atom": {
            category: "phet_sains",
            name: "Kimia X: Membangun Struktur Atom & Isotop",
            url: "https://phet.colorado.edu/sims/html/build-an-atom/latest/build-an-atom_all.html",
            desc: "<p>Praktikum konstruksi partikel subatomik: proton, neutron, dan elektron untuk menghasilkan unsur stabil, isotop, serta kation positif dan anion negatif pada tabel periodik unsur.</p>",
            instructions: "1. Masukkan proton ke inti atom untuk mengidentifikasi nomor atom dan nama lambang unsur.\n2. Masukkan neutron ke inti atom untuk mengamati kestabilan inti dan nomor massa atom (A = p + n).\n3. Masukkan elektron pada lintasan kulit atom untuk mengamati perbedaan muatan atom netral, kation (+), dan anion (-).\n4. Buka tab 'Symbol' dan periksa notasi nuklida atom yang telah Anda bentuk.",
            cp: "Menganalisis struktur atom, konfigurasi elektron, dan letak unsur dalam tabel periodik.",
            tp: "Peserta didik dapat menentukan jumlah proton, neutron, dan elektron dalam atom netral dan ion bermuatan."
        },
        "kimia_x_bentuk_molekul": {
            category: "phet_sains",
            name: "Kimia X: Bentuk Geometri Molekul (VSEPR)",
            url: "https://phet.colorado.edu/sims/html/molecule-shapes/latest/molecule-shapes_all.html",
            desc: "<p>Eksplorasi tiga dimensi teori tolakan pasangan elektron kulit valensi (VSEPR). Mengamati pengaruh pasangan elektron ikatan (PEI) dan pasangan elektron bebas (PEB) terhadap sudut ikatan dan geometri ruang molekul.</p>",
            instructions: "1. Tambahkan atom ikatan tunggal ke atom pusat dan amati geometri linier (180°).\n2. Tambahkan ikatan hingga berjumlah 3 (trigonal planar, 120°) dan 4 (tetrahedral, 109.5°).\n3. Masukkan pasangan elektron bebas (Lone Pair) dan amati bagaimana PEB menekan sudut ikatan menjadi lebih sempit (contoh: molekul air H2O berbentuk huruf V).\n4. Putar molekul 3D untuk melihat simetri ruangnya dari berbagai sudut pandang.",
            cp: "Menerapkan teori domain elektron (VSEPR) dan hibridisasi dalam memprediksi bentuk molekul.",
            tp: "Peserta didik mampu memprediksi bentuk geometri molekul berdasarkan jumlah pasangan elektron ikatan dan bebas."
        },
        "kimia_x_setara_reaksi": {
            category: "phet_sains",
            name: "Kimia X: Penyetaraan Persamaan Reaksi Kimia",
            url: "https://phet.colorado.edu/sims/html/balancing-chemical-equations/latest/balancing-chemical-equations_all.html",
            desc: "<p>Memahami Hukum Kekekalan Massa (Lavoisier) melalui penyetaraan jumlah atom reaktan sebelum reaksi dan atom produk sesudah reaksi kimia (reaksi pembentukan amonia, pembakaran gas metana, dan penguraian air).</p>",
            instructions: "1. Pilih reaksi pembentukan amonia: N2 + H2 -> NH3.\n2. Naikkan koefisien molekul N2, H2, dan NH3 secara bertahap.\n3. Periksa neraca timbangan atom di bagian atas hingga jumlah atom Nitrogen dan Hidrogen seimbang di ruas kiri dan kanan.\n4. Coba mode permainan 'Game' tingkat 1 s.d 3 untuk menguji kecepatan dan ketepatan penyetaraan reaksi Anda.",
            cp: "Menerapkan hukum-hukum dasar kimia dan stoikiometri dalam persamaan reaksi kimia.",
            tp: "Peserta didik dapat menyetarakan persamaan reaksi kimia berdasarkan prinsip kekekalan jumlah atom."
        },
        "kimia_xi_ph_scale": {
            category: "phet_sains",
            name: "Kimia XI: Larutan Asam-Basa & Skala pH",
            url: "https://phet.colorado.edu/sims/html/ph-scale/latest/ph-scale_all.html",
            desc: "<p>Pengujian derajat keasaman (pH) larutan kimia dan cairan kehidupan sehari-hari (air aki, kopi, sabun mandi, darah, air murni) menggunakan sensor probe digital dan indikator warna.</p>",
            instructions: "1. Pilih sampel cairan yang akan diuji dari menu tabung (misal: Air Aki, Kopi, atau Sabun Tangan).\n2. Celupkan probe sensor pH ke dalam larutan dan catat nilai skalanya (asam jika pH < 7, basa jika pH > 7, netral jika pH = 7).\n3. Tambahkan air keran ke dalam tabung dan perhatikan pergeseran nilai pH larutan akibat pengenceran.\n4. Buka tab 'Micro' untuk melihat rasio konsentrasi ion H3O+ terhadap ion OH-.",
            cp: "Menganalisis sifat larutan berdasarkan konsep asam-basa dan derajat keasaman (pH).",
            tp: "Peserta didik dapat mengidentifikasi sifat asam, basa, atau netral pada larutan berdasarkan nilai pengukuran skala pH."
        },
        "kimia_xi_konsentrasi": {
            category: "phet_sains",
            name: "Kimia XI: Konsentrasi Molaritas & Pengenceran",
            url: "https://phet.colorado.edu/sims/html/concentration/latest/concentration_all.html",
            desc: "<p>Eksperimen larutan homogen dan perhitungan konsentrasi Molaritas (M = mol / volume). Memvisualisasikan perubahan kepekatan warna zat terlarut, efek penambahan pelarut, penguapan (evaporation), dan terbentuknya endapan jenuh.</p>",
            instructions: "1. Pilih zat terlarut Tembaga Sulfat (CuSO4) atau Kalium Permanganat (KMnO4).\n2. Masukkan kristal zat ke dalam air sebanyak 0.5 Liter dan ukur konsentrasinya menggunakan probe detektor konsentrasi.\n3. Tambahkan air hingga 1.0 Liter dan amati perubahan nilai konsentrasi larutan.\n4. Buka kran penguapan air hingga melewati batas kelarutan maksimum, catat apa yang terjadi pada dasar bejana (endapan kristal jenuh).",
            cp: "Menjelaskan konsep larutan, konsentrasi molaritas, dan stoikiometri larutan.",
            tp: "Peserta didik mampu menghitung dan membuktikan pengaruh volume pelarut terhadap molaritas larutan."
        },
        "kimia_xi_reaksi_pembatas": {
            category: "phet_sains",
            name: "Kimia XI: Stoikiometri & Pereaksi Pembatas",
            url: "https://phet.colorado.edu/sims/html/reactants-products-and-leftovers/latest/reactants-products-and-leftovers_all.html",
            desc: "<p>Laboratorium stoikiometri kimia. Mengidentifikasi pereaksi pembatas (limiting reactant) dan zat sisa (leftover) pada reaksi sintesis molekul air (H2O), amonia (NH3), dan reaksi pembakaran hidrokarbon.</p>",
            instructions: "1. Pilih reaksi pembentukan air: 2 H2 + O2 -> 2 H2O.\n2. Masukkan 6 molekul H2 dan 2 molekul O2 pada wadah reaktan.\n3. Amati berapa molekul air yang terbentuk pada wadah produk dan zat manakah yang habis bereaksi lebih dahulu.\n4. Tentukan zat manakah yang berperan sebagai pereaksi pembatas dan berapa jumlah zat yang tersisa.",
            cp: "Menerapkan konsep mol dan pereaksi pembatas dalam perhitungan stoikiometri reaksi kimia.",
            tp: "Peserta didik dapat menentukan pereaksi pembatas dan jumlah produk yang terbentuk dari jumlah reaktan yang diketahui."
        },
        "kimia_xii_polaritas": {
            category: "phet_sains",
            name: "Kimia XII: Kepolaran Molekul & Gaya Antarmolekul",
            url: "https://phet.colorado.edu/sims/html/molecule-polarity/latest/molecule-polarity_all.html",
            desc: "<p>Menganalisis momen dipol, perbedaan keelektronegatifan atom, kerapatan awan elektron, dan interaksi molekul polar dalam medan listrik pelat kapasitor luar.</p>",
            instructions: "1. Buka tab molekul diatomik (dua atom A dan B).\n2. Naikkan nilai keelektronegatifan atom B ke maksimal dan atom A ke minimal.\n3. Perhatikan pergeseran awan elektron parsial positif (delta+) dan parsial negatif (delta-) serta arah tanda panah momen dipol.\n4. Nyalakan medan listrik pelat dan amati bagaimana molekul berputar mensejajarkan diri dengan medan listrik.",
            cp: "Menganalisis sifat kepolaran senyawa kovalen dan pengaruhnya terhadap gaya antarmolekul.",
            tp: "Peserta didik dapat menganalisis hubungan perbedaan keelektronegatifan atom terhadap kepolaran molekul."
        },
        "kimia_xii_radioaktif": {
            category: "phet_sains",
            name: "Kimia XII: Kimia Inti & Peluruhan Radioaktif Alpha",
            url: "https://phet.colorado.edu/sims/html/alpha-decay/latest/alpha-decay_all.html",
            desc: "<p>Eksperimen transmutasi inti atom dan peluruhan radioaktif Polonium-211 menjadi Timbal-207 melalui pemancaran partikel alpha (inti Helium-4) serta konsep waktu paruh (half-life).</p>",
            instructions: "1. Buka tab 'Single Atom' dan amati gaya inti kuat vs gaya tolak Coulomb proton di dalam nukleus.\n2. Buka tab 'Multiple Atoms' dan masukkan 100 atom Polonium-211.\n3. Jalankan simulasi waktu dan catat jumlah atom Polonium yang tersisa setelah melewati 1 waktu paruh, 2 waktu paruh, dan 3 waktu paruh.\n4. Buat grafik peluruhan eksponensial berdasarkan data yang diperoleh.",
            cp: "Menganalisis reaksi inti, radioaktivitas, dan pemanfaatannya dalam bidang teknologi dan medis.",
            tp: "Peserta didik mampu menghitung sisa zat radioaktif setelah selang waktu tertentu berdasarkan konsep waktu paruh."
        },

        // ==========================================
        // 🧬 BIOLOGI SMA (KELAS X, XI, XII)
        // ==========================================
        "biologi_x_seleksi_alam": {
            category: "phet_sains",
            name: "Biologi X: Ekosistem, Adaptasi & Seleksi Alam",
            url: "https://phet.colorado.edu/sims/html/natural-selection/latest/natural-selection_all.html",
            desc: "<p>Eksplorasi genetika populasi dan mekanisme seleksi alam Darwin. Mempelajari bagaimana mutasi genetik (warna bulu kelinci) dan faktor lingkungan (predator serigala, ketersediaan vegetasi rumput, iklim khatulistiwa vs kutub salju) menentukan keberlangsungan hidup spesies.</p>",
            instructions: "1. Mulai dengan sepasang kelinci putih di habitat khatulistiwa.\n2. Tambahkan mutasi genetik dominan berupa bulu cokelat.\n3. Masukkan predator serigala dan amati variasi kelinci mana yang lebih banyak bertahan hidup.\n4. Ubah lingkungan menjadi salju es kutub dan catat pergeseran rasio frekuensi fenotipe kelinci putih vs cokelat.",
            cp: "Menganalisis komponen ekosistem, interaksi antarorganisme, dan mekanisme adaptasi evolutif.",
            tp: "Peserta didik dapat membuktikan peran seleksi alam terhadap perubahan frekuensi fenotipe dalam populasi."
        },
        "biologi_xi_membran_sel": {
            category: "phet_sains",
            name: "Biologi XI: Saluran Membran & Transpor Sel",
            url: "https://phet.colorado.edu/sims/html/membrane-channels/latest/membrane-channels_all.html",
            desc: "<p>Laboratorium sitologi membran sel interaktif. Mengamati struktur lapisan ganda fosfolipid (lipid bilayer) dan mekanisme transpor molekul melintasi membran sel melalui difusi pasif dan saluran protein kanal ion berpintu.</p>",
            instructions: "1. Masukkan ion hijau dan ion biru di luar sel (ekstraseluler).\n2. Amati bahwa ion tidak dapat menembus lapisan fosfolipid secara langsung karena sifat hidrofobik ekor lipid.\n3. Pasang protein kanal ion hijau pada membran dan amati pergerakan difusi terfasilitasi menuruni gradien konsentrasi.\n4. Uji protein gerbang berpintu (gated channels) dengan membuka dan menutup gerbang saluran.",
            cp: "Menganalisis struktur dan fungsi organel sel serta mekanisme transpor membran sel.",
            tp: "Peserta didik mampu membedakan mekanisme difusi sederhana dan difusi terfasilitasi melalui kanal protein membran."
        },
        "biologi_xi_penglihatan_mata": {
            category: "phet_sains",
            name: "Biologi XI: Fisiologi Sistem Indra & Penglihatan Warna",
            url: "https://phet.colorado.edu/sims/html/color-vision/latest/color-vision_all.html",
            desc: "<p>Fisiologi sistem indra penglihatan manusia. Mempelajari bagaimana sel fotoreseptor kerucut (cone cells) merah, hijau, dan biru pada retina mata menerjemahkan kombinasi panjang gelombang cahaya menjadi persepsi spektrum warna di otak.</p>",
            instructions: "1. Buka tab 'RGB Color Bulbs'.\n2. Atur intensitas lampu Merah dan Hijau secara bersamaan, amati persepsi warna yang ditangkap oleh otak subjek (kuning).\n3. Kombinasikan ketiga lampu Merah, Hijau, dan Biru dengan intensitas maksimal dan amati persepsi warna putih.\n4. Buka tab berkas foton untuk melihat cara filter monokromatis menyerap dan melewatkan panjang gelombang cahaya.",
            cp: "Menganalisis hubungan struktur jaringan penyusun organ pada sistem koordinasi (indra) manusia.",
            tp: "Peserta didik dapat menjelaskan mekanisme pembentukan persepsi warna pada sel fotoreseptor retina mata."
        },
        "biologi_xii_ekspresi_gen": {
            category: "phet_sains",
            name: "Biologi XII: Genetika Molekuler & Sintesis Protein",
            url: "https://phet.colorado.edu/sims/html/gene-expression-essentials/latest/gene-expression-essentials_all.html",
            desc: "<p>Eksplorasi dogma sentral biologi molekuler: transkripsi DNA menjadi messenger RNA (mRNA) oleh enzim RNA Polimerase, interaksi faktor transkripsi, serta translasi kodon mRNA menjadi rantai polipeptida protein oleh ribosom.</p>",
            instructions: "1. Tarik faktor transkripsi positif ke wilayah promotor gen pada rantai DNA.\n2. Pasang enzim RNA Polimerase pada untai DNA dan jalankan proses transkripsi menghasilkan pita mRNA.\n3. Tarik ribosom ke pita mRNA untuk memulai translasi menjadi untaian asam amino protein.\n4. Pasang faktor perusak protein (degrader) dan amati bagaimana konsentrasi protein di dalam sel dipertahankan secara dinamis.",
            cp: "Menganalisis proses pembelahan sel, materi genetik, dan sintesis protein dalam pewarisan sifat.",
            tp: "Peserta didik mampu menguraikan tahapan transkripsi dan translasi dalam sintesis protein seluler."
        },

        // ==========================================
        // 📐 MATEMATIKA SMA (KELAS X, XI, XII)
        // ==========================================
        "matematika_x_fungsi_kuadrat": {
            category: "geogebra_math",
            name: "Matematika X: Grafik Fungsi Kuadrat & Parabola",
            url: "https://www.geogebra.org/calculator",
            desc: "<p>Kalkulator grafik dinamis untuk memplot fungsi kuadrat f(x) = ax^2 + bx + c. Menganalisis pengaruh koefisien a (arah buka kurva), b (posisi sumbu simetri), c (titik potong sumbu Y), dan diskriminan D = b^2 - 4ac terhadap titik potong sumbu X.</p>",
            instructions: "1. Ketik rumus fungsi f(x) = x^2 - 4x + 3 pada input bar GeoGebra.\n2. Tentukan titik potong terhadap sumbu X menggunakan perintah 'Roots(f)' dan titik potong sumbu Y menggunakan 'Intersect(f, yAxis)'.\n3. Cari titik puncak parabola menggunakan perintah 'Extremum(f)'.\n4. Ubah konstanta c menjadi 5 dan amati mengapa kurva tidak lagi memotong sumbu X (Diskriminan bernilai negatif D < 0).",
            cp: "Menginterpretasi karakteristik dan pemodelan grafik fungsi kuadrat dalam konteks nyata.",
            tp: "Peserta didik dapat menentukan titik potong, sumbu simetri, dan titik puncak kurva fungsi kuadrat."
        },
        "matematika_x_trigonometri": {
            category: "geogebra_math",
            name: "Matematika X: Trigonometri & Lingkaran Satuan",
            url: "https://www.geogebra.org/geometry",
            desc: "<p>Eksplorasi nilai perbandingan trigonometri dasar (sinus, cosinus, tangen) pada segitiga siku-siku dan visualisasi sudut-sudut istimewa kuadran I, II, III, dan IV pada lingkaran satuan berjari-jari r = 1.</p>",
            instructions: "1. Gambarlah lingkaran berpusat di O(0,0) dengan jari-jari r = 1.\n2. Buat titik P pada keliling lingkaran dan hubungkan ke titik asal O untuk membentuk sudut alpha.\n3. Proyeksikan titik P ke sumbu X untuk membentuk segitiga siku-siku.\n4. Geser titik P sepanjang lingkaran dan buktikan bahwa koordinat X = cos(alpha) dan koordinat Y = sin(alpha) pada semua kuadran.",
            cp: "Menerapkan perbandingan trigonometri pada segitiga siku-siku dan sudut berelasi di berbagai kuadran.",
            tp: "Peserta didik dapat membuktikan nilai perbandingan sinus dan cosinus menggunakan konsep lingkaran satuan."
        },
        "matematika_xi_lingkaran": {
            category: "geogebra_math",
            name: "Matematika XI: Geometri Analitik & Persamaan Lingkaran",
            url: "https://www.geogebra.org/geometry",
            desc: "<p>Kanvas geometri analitik bidang datar. Menentukan bentuk umum persamaan lingkaran (x - a)^2 + (y - b)^2 = r^2, posisi kedudukan titik terhadap lingkaran, dan garis singgung persekutuan lingkaran.</p>",
            instructions: "1. Gunakan alat 'Circle with Center and Radius' untuk membuat lingkaran berpusat di P(2, 3) dengan jari-jari r = 5.\n2. Buat sebuah garis lurus yang memotong lingkaran pada dua titik.\n3. Geser garis lurus tersebut hingga tepat menyinggung lingkaran di satu titik (garis singgung).\n4. Hitung gradien garis singgung dan verifikasi kebenaran persamaannya secara aljabar.",
            cp: "Menganalisis hubungan persamaan lingkaran dan garis singgung lingkaran secara analitik.",
            tp: "Peserta didik mampu merumuskan persamaan lingkaran dan menentukan persamaan garis singgungnya."
        },
        "matematika_xi_transformasi": {
            category: "geogebra_math",
            name: "Matematika XI: Transformasi Geometri (Translasi/Rotasi)",
            url: "https://www.geogebra.org/geometry",
            desc: "<p>Visualisasi pemetaan titik, garis, dan bangun datar menggunakan operasi transformasi geometri: Translasi (pergeseran), Refleksi (pencerminan sumbu X/Y), Rotasi (perputaran), dan Dilatasi (perbesaran faktor skala k).</p>",
            instructions: "1. Buat segitiga ABC menggunakan alat Polygon.\n2. Terapkan alat 'Translate by Vector' dengan vektor v = (3, 4) dan amati koordinat segitiga bayangan A'B'C'.\n3. Terapkan alat 'Reflect about Line' terhadap sumbu Y.\n4. Uji rotasi sebesar 90° berlawanan arah jarum jam berpusat di titik asal O(0,0).",
            cp: "Menganalisis dan membandingkan transformasi dan komposisi transformasi menggunakan matriks.",
            tp: "Peserta didik dapat menentukan bayangan objek geometri hasil translasi, refleksi, dan rotasi."
        },
        "matematika_xi_statistika": {
            category: "geogebra_math",
            name: "Matematika XI: Statistika Deskriptif, Kuartil & Boxplot",
            url: "https://www.geogebra.org/classic#spreadsheet",
            desc: "<p>Pengolahan data kuantitatif dan statistika deskriptif pada lembar kerja spreadsheet GeoGebra. Menghitung ukuran pemusatan (Mean, Median, Modus) dan penyebaran data (Kuartil Q1, Q2, Q3, Jangkauan Interkuartil, Diagram Kotak Garis / Boxplot).</p>",
            instructions: "1. Masukkan sampel 15 data nilai ujian siswa pada kolom A spreadsheet GeoGebra.\n2. Sorot data dan klik ikon 'One Variable Analysis'.\n3. Amati tampilan visual Diagram Kotak Garis (Boxplot) dan Histogram distribusi data.\n4. Catat nilai Mean, Median, Nilai Minimum, Nilai Maksimum, dan Kuartil dari panel statistik.",
            cp: "Mengevaluasi laporan berbasis data statistika dan menampilkan penyajian data yang tepat.",
            tp: "Peserta didik mampu menghitung dan menginterpretasikan ukuran pemusatan dan ukuran penyebaran data."
        },
        "matematika_xii_dimensi_tiga": {
            category: "geogebra_math",
            name: "Matematika XII: Geometri Ruang Dimensi Tiga (3D)",
            url: "https://www.geogebra.org/3d",
            desc: "<p>Eksplorasi ruang koordinat tiga dimensi (X, Y, Z). Membangun model kubus ABCD.EFGH, balok, limas, dan prisma. Menghitung jarak titik ke garis, jarak titik ke bidang, dan sudut antara dua bidang diagonal ruang.</p>",
            instructions: "1. Buat bangun kubus ABCD.EFGH berukuran rusuk 6 satuan dengan perintah 'Cube((0,0,0), (6,0,0))'.\n2. Buat bidang diagonal BDHF dan garis diagonal ruang AG.\n3. Gunakan alat 'Distance or Length' untuk mengukur jarak titik E ke bidang BDHF.\n4. Putar perspektif kubus 3D secara bebas untuk menganalisis proyeksi titik yang tegak lurus terhadap bidang.",
            cp: "Menganalisis kedudukan dan jarak titik, garis, dan bidang dalam ruang dimensi tiga.",
            tp: "Peserta didik mampu menghitung jarak titik ke bidang pada bangun ruang kubus secara tepat."
        },
        "matematika_xii_turunan": {
            category: "geogebra_math",
            name: "Matematika XII: Kalkulus Turunan & Garis Singgung Kurva",
            url: "https://www.geogebra.org/calculator",
            desc: "<p>Konsep dasar kalkulus diferensial. Mengamati garis sekan (tali busur) yang mendekati garis singgung kurva ketika delta x menuju nol (definisi limit turunan). Menentukan gradien garis singgung dan titik stasioner fungsi.</p>",
            instructions: "1. Masukkan fungsi f(x) = x^3 - 3x^2 + 2 pada input bar.\n2. Tulis perintah 'Derivative(f)' untuk menampilkan kurva turunan pertama f'(x) = 3x^2 - 6x.\n3. Letakkan titik P pada kurva f(x) dan buat garis singgung dengan perintah 'Tangent(P, f)'.\n4. Geser titik P ke titik puncak dan titik lembah, amati bahwa gradien garis singgung bernilai nol (f'(x) = 0).",
            cp: "Menganalisis keberlakuan konsep limit dan turunan fungsi aljabar dalam pemecahan masalah gradien dan laju perubahan.",
            tp: "Peserta didik dapat menentukan persamaan garis singgung kurva dan titik stasioner menggunakan turunan pertama."
        },
        "matematika_xii_integral": {
            category: "geogebra_math",
            name: "Matematika XII: Kalkulus Integral & Luas Daerah Kurva",
            url: "https://www.geogebra.org/calculator",
            desc: "<p>Kalkulus integral tentu. Menyelidiki pembuktian teorema dasar kalkulus sebagai luas daerah di bawah kurva fungsi yang dibatasi oleh interval tertutup [a, b] menggunakan pendekatan jumlah persegi panjang Riemann.</p>",
            instructions: "1. Masukkan kurva fungsi kuadrat f(x) = -x^2 + 4x.\n2. Hitung luas daerah di bawah kurva antara x = 0 dan x = 4 dengan perintah 'Integral(f, 0, 4)'.\n3. Bandingkan hasilnya dengan pendekatan jumlahan bawah menggunakan perintah 'LowerSum(f, 0, 4, 10)'.\n4. Naikkan jumlah partisi menjadi 50 dan amati bagaimana nilai jumlahan Riemann semakin mendekati nilai integral eksak.",
            cp: "Menerapkan integral tentu untuk menghitung luas daerah bidang datar dan volume benda putar.",
            tp: "Peserta didik mampu menghitung luas daerah yang dibatasi oleh kurva fungsi menggunakan integral tentu."
        },

        // ==========================================
        // 💻 INFORMATIKA & CODING PYTHON (KELAS X, XI, XII)
        // ==========================================
        "informatika_x_dasar": {
            category: "coding_python",
            name: "Informatika X: Dasar Python - Variabel, Input & Output",
            url: "",
            desc: "<p>Laboratorium coding Python interaktif. Mempelajari tipe data dasar (String, Integer, Float, Boolean), penamaan variabel, operasi aritmatika, fungsi type casting, serta formatting output teks menggunakan terminal emulator Skulpt langsung di browser.</p>",
            starter_code: "# ==========================================\n# LAB INFORMATIKA KELAS X - SASTI PATAS\n# Modul 1: Variabel, Tipe Data & Aritmatika\n# ==========================================\n\nnama_siswa = 'Ahmad Pratama'\nkelas = 'X-MIPA 1'\nnilai_tugas1 = 85\nnilai_tugas2 = 90\nnilai_proyek = 88.5\n\n# Menghitung nilai akhir rata-rata tertimbang\nnilai_akhir = (nilai_tugas1 * 0.3) + (nilai_tugas2 * 0.3) + (nilai_proyek * 0.4)\n\nprint('====================================')\nprint('   RAPOR CAPAIAN BELAJAR SISWA     ')\nprint('====================================')\nprint('Nama Lengkap :', nama_siswa)\nprint('Rombel/Kelas :', kelas)\nprint('Nilai Tugas 1:', nilai_tugas1)\nprint('Nilai Tugas 2:', nilai_tugas2)\nprint('Nilai Proyek :', nilai_proyek)\nprint('------------------------------------')\nprint('Nilai Akhir  :', round(nilai_akhir, 2))\nprint('====================================')\n",
            instructions: "1. Baca dan pelajari deklarasi variabel serta perhitungan rata-rata pada editor kode.\n2. Klik tombol hijau 'Jalankan Kode (Run)' dan perhatikan keluaran pada terminal di bawah.\n3. Ubah nama_siswa dan nilai-nilai tugas dengan angka Anda sendiri, lalu klik Jalankan Kode kembali.\n4. Tambahkan satu variabel baru 'nilai_kehadiran = 95' dan masukkan ke dalam perhitungan nilai akhir.",
            cp: "Menerapkan prinsip berpikir komputasional dan pemrograman prosedural dalam lingkungan Python.",
            tp: "Peserta didik dapat menyusun program sederhana menggunakan variabel, tipe data, dan operasi aritmatika."
        },
        "informatika_x_percabangan": {
            category: "coding_python",
            name: "Informatika X: Logika Percabangan (if-elif-else)",
            url: "",
            desc: "<p>Eksperimen kontrol alur program dengan pengambilan keputusan logis berbasis kondisi majemuk (if, elif, else) serta operator relasional dan logika boolean (and, or, not).</p>",
            starter_code: "# ==========================================\n# LAB INFORMATIKA KELAS X - SASTI PATAS\n# Modul 2: Logika Percabangan (if-elif-else)\n# ==========================================\n\nnama = 'Siti Nurhaliza'\nskor_ujian = 82\npresensi_persen = 90\n\nprint('Nama Siswa      :', nama)\nprint('Skor Ujian Siswa:', skor_ujian)\nprint('Kehadiran Siswa :', str(presensi_persen) + '%')\nprint('------------------------------------')\n\n# Evaluasi kelulusan berbasis syarat majemuk\nif presensi_persen < 75:\n    status = 'TIDAK LULUS (Kehadiran kurang dari 75%)'\n    predikat = 'E'\nelif skor_ujian >= 90:\n    status = 'LULUS DENGAN PUJIAN'\n    predikat = 'A (Sangat Baik)'\nelif skor_ujian >= 78:\n    status = 'LULUS TUNTAS KKM'\n    predikat = 'B (Baik)'\nelif skor_ujian >= 65:\n    status = 'LULUS DENGAN CATATAN'\n    predikat = 'C (Cukup)'\nelse:\n    status = 'PERLU REMEDIAL'\n    predikat = 'D (Kurang)'\n\nprint('Status Evaluasi :', status)\nprint('Predikat Huruf  :', predikat)\n",
            instructions: "1. Jalankan kode di atas dan perhatikan evaluasi kondisi percabangan bersarang.\n2. Uji kondisi jika skor_ujian diubah menjadi 95, 68, dan 50.\n3. Uji kondisi batas jika presensi_persen diubah menjadi 70 (amati apakah siswa tetap lulus atau tidak).\n4. Tuliskan kesimpulan cara kerja operator logika pada lembar respon Anda.",
            cp: "Menerapkan struktur kontrol logika percabangan untuk memecahkan masalah komputasi terstruktur.",
            tp: "Peserta didik dapat merancang struktur pengambilan keputusan menggunakan if-elif-else bersyarat majemuk."
        },
        "informatika_xi_looping": {
            category: "coding_python",
            name: "Informatika XI: Algoritma Perulangan & Deret (for & while)",
            url: "",
            desc: "<p>Algoritma perulangan terstruktur dengan counter for loop (fungsi range) dan conditional while loop. Mempelajari pola deret bilangan aritmatika, akumulator total penjumlahan, dan pembuatan tabel data komputasi.</p>",
            starter_code: "# ==========================================\n# LAB INFORMATIKA KELAS XI - SASTI PATAS\n# Modul 3: Algoritma Perulangan & Deret\n# ==========================================\n\nprint('TABEL PANGKAT DUA DAN DERET AKUMULASI')\nprint('=====================================')\nprint('Angka | Kuadrat | Kubik | Total Akumulasi')\nprint('------+---------+-------+----------------')\n\ntotal_akumulasi = 0\n\nfor i in range(1, 11):\n    kuadrat = i ** 2\n    kubik = i ** 3\n    total_akumulasi += kuadrat\n    print(f'{i:5} | {kuadrat:7} | {kubik:5} | {total_akumulasi:15}')\n\nprint('=====================================')\nprint('Perulangan selesai untuk 10 data.')\n",
            instructions: "1. Jalankan kode dan perhatikan bagaimana nilai variabel 'i' bertambah secara otomatis pada setiap iterasi.\n2. Ubah batas fungsi 'range(1, 11)' menjadi 'range(1, 21)' untuk menampilkan 20 bilangan pertama.\n3. Modifikasi kode agar hanya mencetak bilangan genap saja menggunakan langkah step 'range(2, 21, 2)'.",
            cp: "Menerapkan algoritma perulangan dan struktur data sederhana dalam pengembangan program modular.",
            tp: "Peserta didik mampu merancang algoritma iterasi perulangan for loop untuk pemrosesan deret data bilangan."
        },
        "informatika_xi_list": {
            category: "coding_python",
            name: "Informatika XI: Struktur Data List / Array & Olah Nilai",
            url: "",
            desc: "<p>Manipulasi struktur data koleksi berurut (List/Array). Melakukan operasi penambahan data (append), penghapusan (remove), pencarian nilai ekstrem (min, max), perhitungan rata-rata statistik (sum/len), dan penyaringan data (filtering).</p>",
            starter_code: "# ==========================================\n# LAB INFORMATIKA KELAS XI - SASTI PATAS\n# Modul 4: Pengolahan Struktur Data List\n# ==========================================\n\ndaftar_nilai = [78, 85, 92, 64, 70, 88, 95, 80, 60, 86]\nKKM = 75\n\nprint('Daftar Seluruh Nilai Siswa :', daftar_nilai)\nprint('Banyaknya Siswa yang Ujian  :', len(daftar_nilai))\nprint('-----------------------------------------')\n\n# Menggunakan fungsi bawaan Python\nnilai_tertinggi = max(daftar_nilai)\nnilai_terendah  = min(daftar_nilai)\nrata_rata       = sum(daftar_nilai) / len(daftar_nilai)\n\n# Memisahkan siswa yang tuntas KKM dan remedial\nsiswa_tuntas = [x for x in daftar_nilai if x >= KKM]\nsiswa_remedial = [x for x in daftar_nilai if x < KKM]\n\nprint('Nilai Tertinggi   :', nilai_tertinggi)\nprint('Nilai Terendah    :', nilai_terendah)\nprint('Rata-rata Kelas   :', round(rata_rata, 2))\nprint('Jumlah Tuntas KKM :', len(siswa_tuntas), 'siswa', siswa_tuntas)\nprint('Jumlah Remedial   :', len(siswa_remedial), 'siswa', siswa_remedial)\n",
            instructions: "1. Jalankan kode dan amati ringkasan analisis statistik nilai siswa yang ditampilkan.\n2. Tambahkan 3 nilai baru ke dalam list 'daftar_nilai' dan amati perubahan nilai tertinggi dan rata-ratanya.\n3. Ubah batas KKM menjadi 80 dan amati perubahan jumlah siswa yang tuntas vs remedial.",
            cp: "Menerapkan konsep struktur data linier (list/array) dalam pemecahan masalah algoritma komputasi.",
            tp: "Peserta didik dapat mengolah sekumpulan data numerik menggunakan struktur data list dan list comprehension."
        },
        "informatika_xii_fungsi": {
            category: "coding_python",
            name: "Informatika XII: Pemrograman Modular / Fungsi (def)",
            url: "",
            desc: "<p>Prinsip dekomposisi masalah melalui pemrograman modular. Membuat fungsi buatan sendiri (user-defined function) dengan parameter input argumen, pengembalian nilai (return value), serta pemisahan logika bisnis dari antarmuka tampilan.</p>",
            starter_code: "# ==========================================\n# LAB INFORMATIKA KELAS XII - SASTI PATAS\n# Modul 5: Pemrograman Modular & Fungsi (def)\n# ==========================================\n\ndef konversi_suhu(celcius):\n    reamur = celcius * 0.8\n    fahrenheit = (celcius * 1.8) + 32\n    kelvin = celcius + 273.15\n    return reamur, fahrenheit, kelvin\n\ndef hitung_luas_persegi_panjang(panjang, lebar):\n    return panjang * lebar\n\n# Uji Pemanggilan Fungsi\ntemperatur_c = 30\nr, f, k = konversi_suhu(temperatur_c)\n\nprint('=== HASIL KONVERSI TEMPERATUR ===')\nprint(f'{temperatur_c} derajat Celcius setara dengan:')\nprint(f'-> {r:.1f} derajat Reamur')\nprint(f'-> {f:.1f} derajat Fahrenheit')\nprint(f'-> {k:.2f} Kelvin')\nprint('=================================')\n",
            instructions: "1. Pelajari sintaks pembuatan fungsi 'def' dan cara mengembalikan nilai 'return'.\n2. Panggil fungsi 'hitung_luas_persegi_panjang(12, 8)' dan cetak hasilnya pada terminal.\n3. Buat sebuah fungsi baru 'hitung_diskon(harga, persen)' yang mengembalikan harga setelah dipotong diskon.",
            cp: "Menganalisis prinsip modularisasi, fungsi, dan rekursi dalam perancangan algoritma efisien.",
            tp: "Peserta didik dapat merancang modul fungsi mandiri dengan parameter dan nilai kembali terstruktur."
        },
        "informatika_xii_sorting": {
            category: "coding_python",
            name: "Informatika XII: Algoritma Pengurutan (Bubble Sort)",
            url: "",
            desc: "<p>Analisis algoritma pengurutan data klasik (Bubble Sort). Menelusuri proses perbandingan elemen bersebelahan, proses penukaran nilai (swapping), dan menghitung jumlah iterasi langkah penukaran hingga data terurut sempurna.</p>",
            starter_code: "# ==========================================\n# LAB INFORMATIKA KELAS XII - SASTI PATAS\n# Modul 6: Algoritma Pengurutan (Bubble Sort)\n# ==========================================\n\ndef bubble_sort(arr):\n    data = arr.copy()\n    n = len(data)\n    langkah = 0\n    \n    for i in range(n):\n        for j in range(0, n - i - 1):\n            langkah += 1\n            if data[j] > data[j + 1]:\n                # Menukar posisi elemen\n                data[j], data[j + 1] = data[j + 1], data[j]\n                print(f'Langkah {langkah:2}: Tukar {data[j+1]} dengan {data[j]} -> {data}')\n    return data, langkah\n\ndata_acak = [64, 34, 25, 12, 22, 11, 90]\nprint('Data Sebelum Diurutkan :', data_acak)\nprint('-----------------------------------------')\n\nhasil_urut, total_langkah = bubble_sort(data_acak)\nprint('-----------------------------------------')\nprint('Data Selesai Diurutkan :', hasil_urut)\nprint('Total Langkah Pengecekan:', total_langkah)\n",
            instructions: "1. Jalankan kode dan perhatikan bagaimana angka terbesar bergerak naik ke ujung kanan seperti gelembung air.\n2. Coba ganti urutan menjadi terurut menurun (descending) dengan mengubah tanda operator perbandingan '>' menjadi '<'.\n3. Uji algoritma dengan data angka Anda sendiri dan catat jumlah langkah penukaran yang terjadi.",
            cp: "Menganalisis kompleksitas dan kinerja algoritma pencarian dan pengurutan dalam informatika.",
            tp: "Peserta didik mampu menelusuri alur kerja algoritma Bubble Sort dalam mengurutkan data acak secara bertahap."
        },

        // ==========================================
        // 🌍 GEOGRAFI SMA (PETA DIGITAL & SIG)
        // ==========================================
        "geografi_x_peta_topografi": {
            category: "peta_geografi",
            name: "Geografi X: Pemetaan Wilayah & Peta Topografi Digital (SIG)",
            url: "https://www.openstreetmap.org/export/embed.html?bbox=108.15,-7.40,108.30,-7.30&layer=cyclemap",
            desc: "<p>Praktikum membaca dan menginterpretasikan peta topografi kontur digital wilayah Jawa Barat (Tasikmalaya dan sekitarnya). Menganalisis garis kontur ketinggian elevasi tanah, kelerengan bukit, daerah aliran sungai (DAS), dan jaringan jalan.</p>",
            instructions: "1. Gunakan kontrol zoom (+) dan (-) pada peta interaktif untuk melihat wilayah dari skala mikro hingga makro.\n2. Amati garis-garis kontur cokelat; perhatikan daerah dengan garis kontur rapat (lereng curam) vs garis kontur renggang (dataran landai).\n3. Identifikasi pola aliran sungai dan pemukiman penduduk di sekitar daerah lembah.\n4. Tuliskan 3 unsur interpretasi peta yang Anda temukan pada lembar respon observasi.",
            cp: "Menerapkan prinsip kartografi dasar, proyeksi peta, dan penginderaan jauh untuk kajian fenomena geosfer.",
            tp: "Peserta didik dapat membaca garis kontur dan menganalisis morfologi relief muka bumi pada peta topografi digital."
        },
        "geografi_xi_iklim_windy": {
            category: "peta_geografi",
            name: "Geografi XI: Dinamika Cuaca, Arah Angin & Iklim Global (Windy)",
            url: "https://embed.windy.com/embed2.html?lat=-6.9&lon=107.6&detailLat=-6.9&detailLon=107.6&width=100%&height=450&zoom=5&level=surface&overlay=wind&product=ecmwf&menu=&message=&marker=&calendar=now&pressure=&type=map&location=coordinates&detail=&metricWind=km%2Fh&metricTemp=%C2%B0C&radarRange=-1",
            desc: "<p>Observasi visual fenomena atmosfer dan cuaca global secara real-time. Mempelajari dinamika sirkulasi angin monsun barat dan timur di kepulauan Indonesia, pola pergerakan siklon tropis, anomali suhu muka laut, dan sebaran tekanan isobar atmosfer bumi.</p>",
            instructions: "1. Amati aliran partikel angin yang bergerak di atas kepulauan Nusantara dan samudra sekitarnya.\n2. Klik menu layer di sisi kanan untuk mengganti tampilan antara layer 'Wind' (Angin), 'Rain' (Hujan), dan 'Temperature' (Suhu Udara).\n3. Periksa kecepatan angin pada koordinat wilayah Jawa Barat dan catat besarannya dalam km/jam.\n4. Identifikasi apakah saat ini terjadi pusat tekanan rendah (Low Pressure) yang memicu potensi pembentukan badai.",
            cp: "Menganalisis dinamika litosfer, pedosfer, dan atmosfer serta pengaruhnya terhadap kehidupan manusia.",
            tp: "Peserta didik dapat mengidentifikasi arah pola angin muson dan pengaruhnya terhadap musim hujan/kemarau di Indonesia."
        },
        "geografi_xii_sig_tata_ruang": {
            category: "peta_geografi",
            name: "Geografi XII: SIG & Analisis Tata Ruang Wilayah",
            url: "https://www.openstreetmap.org/export/embed.html?bbox=106.75,-6.35,106.95,-6.15&layer=mapnik",
            desc: "<p>Simulasi pemanfaatan Sistem Informasi Geografis (SIG) untuk analisis perencanaan tata ruang perkotaan dan wilayah (RTRW). Mempelajari tumpang susun (overlay) zonasi permukiman, kawasan industri, jalur transportasi publik, dan kawasan resapan hijau.</p>",
            instructions: "1. Telusuri peta tata ruang kawasan perkotaan pada tampilan interaktif.\n2. Identifikasi pusat kegiatan bisnis (CBD) dan pola jaringan konektivitas transportasi utama.\n3. Analisis ketersediaan ruang terbuka hijau (RTH) di sekitar kawasan padat permukiman.\n4. Rumuskan usulan mitigasi tata ruang untuk mencegah bencana genangan banjir pada lembar respon Anda.",
            cp: "Menerapkan konsep wilayah, tata ruang, dan sistem informasi geografis dalam pembangunan berkelanjutan.",
            tp: "Peserta didik mampu menganalisis kesesuaian lahan dan perencanaan zonasi tata ruang wilayah menggunakan peta digital."
        },

        // ==========================================
        // 📊 EKONOMI & AKUNTANSI SMA
        // ==========================================
        "ekonomi_x_permintaan_penawaran": {
            category: "ekonomi_sim",
            name: "Ekonomi X: Mekanisme Pasar & Titik Keseimbangan",
            url: "https://www.geogebra.org/calculator",
            desc: "<p>Kalkulator kurva ekonomi interaktif. Memplot kurva permintaan Qd = a - bP dan kurva penawaran Qs = -c + dP untuk menemukan titik ekuilibrium pasar (Equilibrium Point: Pe dan Qe) serta menganalisis efek pergeseran kurva akibat perubahan pendapatan konsumen, pajak, dan subsidi.</p>",
            instructions: "1. Masukkan kurva permintaan Qd: y = -2x + 100 dan kurva penawaran Qs: y = 3x - 20 (sumbu X = Kuantitas Q, sumbu Y = Harga P).\n2. Gunakan perintah 'Intersect(f, g)' untuk menentukan titik potong keseimbangan pasar (Qe, Pe).\n3. Simulasikan pengenaan pajak sebesar 10 rupiah per unit dengan menggeser kurva penawaran ke atas (Qs baru: y = 3x - 10).\n4. Catat perubahan harga keseimbangan baru yang harus dibayar konsumen.",
            cp: "Menganalisis konsep kelangkaan, biaya peluang, dan mekanisme pembentukan harga pasar.",
            tp: "Peserta didik dapat menentukan harga dan kuantitas keseimbangan pasar secara matematis dan grafis."
        },
        "ekonomi_xi_pendapatan_nasional": {
            category: "coding_python",
            name: "Ekonomi XI: Perhitungan Pendapatan Nasional & Pajak",
            url: "",
            desc: "<p>Simulasi komputasi makroekonomi: menghitung Produk Domestik Bruto (PDB/GDP) dengan pendekatan pengeluaran (Y = C + I + G + (X - M)), Pendapatan Nasional Neto (NNI), Pendapatan Perseorangan (PI), serta simulasi tarif progresif Pajak Penghasilan (PPh Pasal 21).</p>",
            starter_code: "# ==========================================\n# LAB EKONOMI KELAS XI - SASTI PATAS\n# Modul Makroekonomi: Pendapatan Nasional\n# ==========================================\n\n# Komponen Pengeluaran Makro (dalam Miliar Rupiah)\nkonsumsi_rumah_tangga = 450000   # C\ninvestasi_swasta      = 180000   # I\npengeluaran_pemerintah= 220000   # G\nekspor                = 150000   # X\nimpor                 = 130000   # M\n\n# Perhitungan PDB Pendekatan Pengeluaran\npdb = konsumsi_rumah_tangga + investasi_swasta + pengeluaran_pemerintah + (ekspor - impor)\n\npendapatan_faktor_luar_negeri = -25000\npnb = pdb + pendapatan_faktor_luar_negeri\npenyusutan = 15000\npnn = pnb - penyusutan\n\nprint('=== INDIKATOR PENDAPATAN NASIONAL ===')\nprint('Konsumsi (C)        : Rp', f'{konsumsi_rumah_tangga:,}', 'M')\nprint('Investasi (I)       : Rp', f'{investasi_swasta:,}', 'M')\nprint('Pemerintah (G)      : Rp', f'{pengeluaran_pemerintah:,}', 'M')\nprint('Ekspor Bersih (X-M) : Rp', f'{(ekspor-impor):,}', 'M')\nprint('-------------------------------------')\nprint('PDB / GDP Indonesia : Rp', f'{pdb:,}', 'M')\nprint('PNB / GNP Indonesia : Rp', f'{pnb:,}', 'M')\nprint('PNN / NNI Bersih    : Rp', f'{pnn:,}', 'M')\nprint('=====================================')\n",
            instructions: "1. Jalankan kode untuk melihat hasil komputasi indikator makroekonomi.\n2. Ubah nilai ekspor dan impor sehingga terjadi defisit neraca perdagangan (impor lebih besar dari ekspor), lalu amati dampaknya terhadap PDB.\n3. Tuliskan analisis pengaruh konsumsi rumah tangga terhadap pertumbuhan ekonomi pada lembar respon.",
            cp: "Menganalisis konsep dan metode penghitungan pendapatan nasional dalam konteks pertumbuhan ekonomi.",
            tp: "Peserta didik dapat menghitung besarnya PDB dan PNB menggunakan pendekatan pengeluaran secara tepat."
        },
        "akuntansi_xii_jurnal_umum": {
            category: "ekonomi_sim",
            name: "Akuntansi XII: Siklus Akuntansi & Jurnal Umum Transaksi",
            url: "https://www.geogebra.org/classic#spreadsheet",
            desc: "<p>Praktikum persamaan dasar akuntansi (Aktiva = Kewajiban + Ekuitas) dan penyusunan Jurnal Umum dua kolom (Debet - Kredit) untuk transaksi perusahaan jasa dan dagang.</p>",
            instructions: "1. Buka lembar spreadsheet dan buat tabel kolom: Tanggal, Keterangan Akun, Ref, Debet, Kredit.\n2. Catat transaksi penyetoran modal awal kas Rp 50.000.000 (Kas Debet, Modal Kredit).\n3. Catat transaksi pembelian perlengkapan secara kredit Rp 5.000.000 (Perlengkapan Debet, Utang Usaha Kredit).\n4. Hitung total baris akhir dan buktikan prinsip keseimbangan neraca (Total Debet = Total Kredit).",
            cp: "Menerapkan prinsip dasar akuntansi dan penyusunan siklus akuntansi perusahaan jasa dan dagang.",
            tp: "Peserta didik mampu mencatat transaksi keuangan ke dalam jurnal umum dengan kaidah debet-kredit yang tepat."
        },

        // ==========================================
        // 🏛️ SEJARAH & SOSIOLOGI SMA
        // ==========================================
        "sejarah_x_timeline_nusantara": {
            category: "custom_embed",
            name: "Sejarah X: Konsep Kronologis & Garis Waktu Nusantara",
            url: "https://www.geogebra.org/geometry",
            desc: "<p>Rekonstruksi garis waktu sejarah peradaban Indonesia berdasarkan konsep berpikir diakronis (memanjang dalam waktu, terbatas dalam ruang). Menelusuri era praaksara, kemunculan kerajaan maritim Hindu-Buddha (Sriwijaya, Majapahit), kesultanan Islam, hingga jalur rempah dunia.</p>",
            instructions: "1. Buat garis horizontal panjang sebagai sumbu garis waktu (Timeline) dari tahun 400 M hingga 1600 M.\n2. Petakan tonggak prasasti Yupa Kutai (400 M), kejayaan maritim Sriwijaya (abad ke-7), dan sumpah Palapa Gajah Mada Majapahit (1336 M).\n3. Hubungkan simpul perdagangan jalur rempah rempah pala dan cengkeh dari Maluku ke pelabuhan Banten dan Malaka.\n4. Tuliskan refleksi kontinuitas budaya maritim Indonesia pada lembar respon.",
            cp: "Memahami konsep dasar ilmu sejarah (diakronis, sinkronis, kausalitas, dan periodisasi) dalam sejarah Indonesia.",
            tp: "Peserta didik dapat menyusun kronologi periodisasi sejarah kerajaan maritim nusantara dalam bentuk garis waktu."
        },
        "sejarah_xi_pergerakan_nasional": {
            category: "custom_embed",
            name: "Sejarah XI: Garis Waktu Pergerakan Nasional & Proklamasi 1945",
            url: "https://www.geogebra.org/geometry",
            desc: "<p>Garis waktu kronologi kebangkitan kesadaran nasional Indonesia: berdirinya Budi Utomo (1908), Sarekat Islam, Indische Partij, ikrar Sumpah Pemuda (1928), masa pendudukan Jepang, peristiwa Rengasdengklok, hingga Proklamasi Kemerdekaan 17 Agustus 1945.</p>",
            instructions: "1. Buat sumbu waktu pergerakan nasional kurun waktu 1900 s.d 1945.\n2. Letakkan tonggak peristiwa penting: 1908 (Budi Utomo), 1928 (Sumpah Pemuda), dan 17 Agustus 1945 (Proklamasi).\n3. Identifikasi perubahan corak perjuangan kedaerahan bersenjata fisik menjadi perjuangan diplomasi dan organisasi modern.\n4. Analisis makna peristiwa Rengasdengklok terhadap percepatan deklarasi kemerdekaan.",
            cp: "Menganalisis dinamika pergerakan kebangsaan Indonesia dan peristiwa proklamasi kemerdekaan.",
            tp: "Peserta didik dapat menelaah hubungan kausalitas antarperistiwa pergerakan nasional menuju kemerdekaan 1945."
        },
        "sosiologi_xi_stratifikasi": {
            category: "custom_embed",
            name: "Sosiologi XI: Piramida Stratifikasi Sosial & Diferensiasi",
            url: "https://www.geogebra.org/calculator",
            desc: "<p>Visualisasi struktur pelapisan sosial (stratifikasi sosial tertutup, terbuka, dan campuran) berdasarkan kriteria kekayaan ekonomi, kekuasaan politik, dan kehormatan gelar adat dalam masyarakat multikultural Indonesia.</p>",
            instructions: "1. Gambarlah bangun segitiga piramida pelapisan sosial pada kanvas GeoGebra.\n2. Bagi piramida menjadi tiga tingkatan: Kelas Atas (Upper Class), Kelas Menengah (Middle Class), dan Kelas Bawah (Lower Class).\n3. Berikan contoh profesi dan kedudukan sosial yang menempati masing-masing strata.\n4. Analisis potensi mobilitas sosial vertikal naik (social climbing) melalui saluran pendidikan formal.",
            cp: "Menganalisis pembentukan kelompok sosial, stratifikasi, dan diferensiasi sosial dalam masyarakat majemuk.",
            tp: "Peserta didik mampu mengklasifikasikan dimensi stratifikasi sosial dan dampaknya terhadap kesenjangan sosial."
        },

        // ==========================================
        // 🇮🇩 BAHASA INDONESIA SMA
        // ==========================================
        "bindonesia_x_lho": {
            category: "custom_embed",
            name: "B. Indonesia X: Struktur Teks Laporan Hasil Observasi (LHO)",
            url: "https://www.geogebra.org/classic#spreadsheet",
            desc: "<p>Bedah struktur teks Laporan Hasil Observasi (LHO): Pernyataan Umum / Klasifikasi, Deskripsi Bagian, dan Deskripsi Manfaat serta kaidah kebahasaan (kata nomina, verba relasional, kalimat definisi, dan kalimat deskripsi).</p>",
            instructions: "1. Baca kutipan teks observasi lingkungan sekolah atau flora/fauna yang disajikan.\n2. Identifikasi kalimat definisi (menggunakan konjungsi 'adalah', 'merupakan', 'yaitu').\n3. Bedah paragraf mana yang menjadi Pernyataan Umum, Deskripsi Bagian, dan Deskripsi Manfaat.\n4. Tuliskan 3 fakta objektif hasil observasi yang bebas dari opini subjektif penulis.",
            cp: "Mengevaluasi informasi berupa gagasan, pikiran, dan pesan dari teks laporan hasil observasi.",
            tp: "Peserta didik dapat mengidentifikasi struktur teks dan kaidah kebahasaan pada teks laporan hasil observasi."
        },
        "bindonesia_xi_eksplanasi": {
            category: "custom_embed",
            name: "B. Indonesia XI: Kausalitas Teks Eksplanasi Fenomena Alam",
            url: "https://www.geogebra.org/calculator",
            desc: "<p>Konstruksi teks eksplanasi ilmiah. Menganalisis hubungan sebab-akibat (kronologis dan kausalitas) terjadinya fenomena alam (gerhana bulan, proses tsunami, efek rumah kaca) menggunakan konjungsi kausalitas ('karena', 'sebab', 'akibatnya', 'sehingga').</p>",
            instructions: "1. Susun bagan alir (flowchart) sebab-akibat terjadinya fenomena alam gempa tektonik.\n2. Tuliskan bagian Pernyataan Umum yang mengenalkan fenomena secara komprehensif.\n3. Uraikan Deretan Penjelas yang memaparkan rangkaian proses fisis tahap demi tahap secara ilmiah.\n4. Berikan simpulan reflektif interpretasi pada bagian akhir teks.",
            cp: "Menyusun bagian-bagian pokok teks eksplanasi dan menganalisis hubungan kausalitasnya.",
            tp: "Peserta didik mampu menyusun kerangka teks eksplanasi berbasis pola hubungan kausalitas logis."
        },
        "bindonesia_xii_editorial": {
            category: "custom_embed",
            name: "B. Indonesia XII: Menulis Teks Editorial & Opini Kritis",
            url: "https://www.geogebra.org/geometry",
            desc: "<p>Sistematika penulisan teks editorial redaksi pers dan artikel opini kritis: Pengenalan Isu (Tesis), Penyampaian Argumen berbasis fakta dan data statistik, serta Penegasan Ulang Solusi (Rekomendasi kebijakan).</p>",
            instructions: "1. Pilih satu topik aktual yang sedang hangat di masyarakat (misal: transformasi kecerdasan buatan dalam pendidikan).\n2. Rumuskan kalimat tesis utama sikap redaksi terhadap isu tersebut.\n3. Sertakan minimal 2 argumen pendukung yang dilengkapi data faktual objektif.\n4. Tuliskan saran atau rekomendasi solusi yang konstruktif bagi pemangku kebijakan.",
            cp: "Mengevaluasi informasi, baik fakta maupun opini, dalam sebuah teks editorial secara kritis.",
            tp: "Peserta didik dapat membedakan fakta dan opini serta merancang argumen kritis dalam teks editorial."
        },

        // ==========================================
        // 🇬🇧 BAHASA INGGRIS SMA
        // ==========================================
        "binggris_x_descriptive": {
            category: "audio_bahasa",
            name: "B. Inggris X: Descriptive Text & Sensory Details",
            url: "https://www.geogebra.org/geometry",
            desc: "<p>Identification and description of historical tourism destinations, famous personalities, and iconic architecture. Analyzing text organization: Identification and Description, alongside language features: Simple Present Tense, adjective phrases, and sensory words.</p>",
            instructions: "1. Read the descriptive text about Indonesian cultural heritage (e.g., Borobudur Temple or Raja Ampat).\n2. Highlight the descriptive adjectives that appeal to sight, hearing, and touch.\n3. Identify the Simple Present Tense verbs used to describe permanent facts.\n4. Write a 100-word short descriptive paragraph about your school's library in the response box.",
            cp: "Menganalisis fungsi sosial, struktur teks, dan unsur kebahasaan pada teks deskriptif lisan dan tulis.",
            tp: "Peserta didik mampu mendeskripsikan tempat bersejarah menggunakan kosakata kata sifat dan Simple Present Tense."
        },
        "binggris_xi_exposition": {
            category: "audio_bahasa",
            name: "B. Inggris XI: Analytical Exposition Text & Arguments",
            url: "https://www.geogebra.org/geometry",
            desc: "<p>Academic persuasive writing. Analyzing the communicative purpose and structure of Analytical Exposition Text: Thesis Statement, Series of Arguments, and Reiteration/Conclusion. Practicing causal conjunctions: furthermore, consequently, in addition.</p>",
            instructions: "1. Examine the debate text on 'The Importance of Digital Literacy for High School Students'.\n2. Pinpoint the main thesis statement proposed by the writer in the opening paragraph.\n3. Note down the evidence supporting Argument 1 and Argument 2.\n4. State your personal agreement or counter-argument using formal linking words in the response area.",
            cp: "Menganalisis struktur teks dan unsur kebahasaan teks eksposisi analitis terkait isu aktual.",
            tp: "Peserta didik dapat menyusun argumen logis dan kesimpulan persuasif dalam teks eksposisi analitis."
        },
        "binggris_xii_job_interview": {
            category: "audio_bahasa",
            name: "B. Inggris XII: Professional Job Interview & Application",
            url: "https://www.geogebra.org/geometry",
            desc: "<p>Vocational English communication for career readiness. Structuring formal Application Letters, Curriculum Vitae (CV), and simulating professional Job Interview dialogues (strengths, problem-solving, situational questions).</p>",
            instructions: "1. Study the formal structure of a job application letter (Salutation, Opening, Body Qualifications, Enclosure, Sign-off).\n2. Read the interview simulation questions: 'Tell me about yourself' and 'How do you handle difficult deadlines?'.\n3. Formulate your professional elevator pitch answer highlighting your unique academic strengths.\n4. Write down your formal response in proper professional English tone.",
            cp: "Menyusun teks khusus berupa surat lamaran kerja dan melakukan simulasi interaksi wawancara kerja formal.",
            tp: "Peserta didik mampu menyusun surat lamaran kerja dan merespons pertanyaan wawancara kerja secara profesional."
        },

        // ==========================================
        // 🏃 PJOK & FISIOLOGI OLAHRAGA SMA
        // ==========================================
        "pjok_x_kalkulator_bmi": {
            category: "coding_python",
            name: "PJOK X: Kalkulator BMI & Kebugaran Jasmani",
            url: "",
            desc: "<p>Aplikasi komputasi kebugaran jasmani. Menghitung Indeks Massa Tubuh (Body Mass Index / BMI) dengan rumus standar Kemenkes RI: BMI = Berat Badan (kg) / [Tinggi Badan (m)]^2, mengklasifikasikan kategori berat badan, dan merekomendasikan target kalori harian.</p>",
            starter_code: "# ==========================================\n# LAB PJOK KELAS X - SASTI PATAS\n# Modul: Kalkulator BMI & Kebugaran Jasmani\n# ==========================================\n\ndef hitung_bmi(nama, berat_kg, tinggi_cm):\n    tinggi_m = tinggi_cm / 100\n    bmi = berat_kg / (tinggi_m ** 2)\n    \n    # Standar Klasifikasi BMI Kemenkes RI (Dewasa Asia)\n    if bmi < 18.5:\n        kategori = 'Kurus / Kurang Berat Badan'\n        rekomendasi = 'Tingkatkan asupan kalori bernutrisi dan latihan beban.'\n    elif bmi <= 22.9:\n        kategori = 'Normal / Ideal & Sehat'\n        rekomendasi = 'Pertahankan pola makan bergizi dan olahraga teratur 150 menit/minggu.'\n    elif bmi <= 24.9:\n        kategori = 'Kelebihan Berat Badan (Overweight)'\n        rekomendasi = 'Kurangi gula berlebih dan tingkatkan aktivitas kardio aerobik.'\n    else:\n        kategori = 'Obesitas'\n        rekomendasi = 'Konsultasi pola diet seimbang dan olahraga intensitas sedang secara konsisten.'\n        \n    return bmi, kategori, rekomendasi\n\n# Masukkan Data Anda Sendiri di Bawah Ini:\nnama_siswa = 'Rizky Ramadhan'\nberat      = 65  # dalam kg\ntinggi     = 172 # dalam cm\n\nhasil_bmi, status, saran = hitung_bmi(nama_siswa, berat, tinggi)\n\nprint('=== HASIL EVALUASI KEBUGARAN BMI ===')\nprint('Nama Siswa   :', nama_siswa)\nprint('Berat Badan  :', berat, 'kg')\nprint('Tinggi Badan :', tinggi, 'cm')\nprint('------------------------------------')\nprint('Skor Indeks BMI :', round(hasil_bmi, 2))\nprint('Kategori Fisik  :', status)\nprint('Saran Kesehatan :', saran)\nprint('====================================')\n",
            instructions: "1. Jalankan kode untuk melihat demonstrasi kalkulasi BMI.\n2. Ubah variabel 'berat' dan 'tinggi' sesuai dengan data fisik Anda sendiri.\n3. Klik 'Jalankan Kode' kembali untuk mengetahui status kategori kebugaran fisik Anda.\n4. Catat kesimpulan dan rencana aksi peningkatan kebugaran jasmani Anda.",
            cp: "Menganalisis konsep latihan peningkatan derajat kebugaran jasmani yang terkait dengan kesehatan.",
            tp: "Peserta didik dapat menghitung indeks massa tubuh (BMI) dan menganalisis status kebugaran jasmani mandiri."
        },
        "pjok_xi_denyut_nadi": {
            category: "coding_python",
            name: "PJOK XI: Analisis Zona Latihan Denyut Nadi Maksimal",
            url: "",
            desc: "<p>Kalkulator fisiologi kardiovaskular olahraga. Menghitung Denyut Nadi Maksimal (DNM = 220 - Usia) dan membagi zona intensitas latihan fisik: Zona Pemulihan (50-60%), Zona Pembakaran Lemak (60-70%), Zona Kardio Aerobik (70-80%), dan Zona Anaerobik (>85%).</p>",
            starter_code: "# ==========================================\n# LAB PJOK KELAS XI - SASTI PATAS\n# Modul: Denyut Nadi Maksimal & Zona Latihan\n# ==========================================\n\nusia_siswa = 17\ndenyut_istirahat = 68 # denyut nadi saat bangun tidur (RHR)\n\n# Rumus Standar DNM (Denyut Nadi Maksimal)\ndnm = 220 - usia_siswa\n\nprint(f'Usia Siswa                 : {usia_siswa} tahun')\nprint(f'Denyut Nadi Maksimal (DNM) : {dnm} bpm (denyut per menit)')\nprint('----------------------------------------------------')\nprint('ZONA INTENSITAS LATIHAN KEBUGARAN:')\nprint('----------------------------------------------------')\n\nzona = [\n    ('Zona 1: Pemanasan & Pemulihan (50-60%)', 0.50, 0.60),\n    ('Zona 2: Pembakaran Lemak / Fat Burning (60-70%)', 0.60, 0.70),\n    ('Zona 3: Kardio Aerobik / Daya Tahan (70-80%)', 0.70, 0.80),\n    ('Zona 4: Performa Anaerobik Atlet (80-90%)', 0.80, 0.90)\n]\n\nfor nama_zona, min_pct, max_pct in zona:\n    min_bpm = round(dnm * min_pct)\n    max_bpm = round(dnm * max_pct)\n    print(f'{nama_zona:46}: {min_bpm} - {max_bpm} bpm')\n\nprint('----------------------------------------------------')\nprint('Catatan: Ukur denyut nadi leher/pergelangan selama 15 detik dikalikan 4.')\n",
            instructions: "1. Jalankan kode dan amati rentang denyut nadi untuk setiap target latihan olahraga.\n2. Ukur denyut nadi istirahat Anda sendiri pada pergelangan tangan selama 1 menit.\n3. Masukkan usia Anda ke dalam variabel 'usia_siswa' dan jalankan kembali program.\n4. Tuliskan zona denyut nadi target Anda saat melakukan lari aerobik 20 menit.",
            cp: "Menganalisis prinsip pembebanan latihan fisik dan pemantauan fisiologis denyut nadi latihan.",
            tp: "Peserta didik mampu menghitung denyut nadi maksimal dan menentukan zona latihan kardio yang aman dan efektif."
        },

        // ==========================================
        // 🇮🇩 PENDIDIKAN PANCASILA / PKN SMA
        // ==========================================
        "pkn_x_tata_hukum": {
            category: "custom_embed",
            name: "Pancasila X: Hierarki Peraturan Perundang-undangan RI",
            url: "https://www.geogebra.org/geometry",
            desc: "<p>Visualisasi bagan piramida hierarki tata urutan perundang-undangan di Indonesia menurut UU No. 12 Tahun 2011: 1. UUD NRI 1945, 2. Ketetapan MPR, 3. Undang-Undang / Perppu, 4. Peraturan Pemerintah (PP), 5. Peraturan Presiden (Perpres), 6. Peraturan Daerah Provinsi, 7. Peraturan Daerah Kabupaten/Kota.</p>",
            instructions: "1. Telusuri bagan piramida tata hukum Indonesia dari puncak tertinggi ke dasar.\n2. Pelajari asas hukum 'Lex Superior Derogat Legi Inferiori' (peraturan yang lebih tinggi mengesampingkan peraturan yang lebih rendah).\n3. Tuliskan contoh materi muatan Undang-Undang vs Peraturan Daerah di kota/daerah Anda.\n4. Rumuskan peran Mahkamah Konstitusi dalam menguji keselarasan UU terhadap UUD 1945.",
            cp: "Menganalisis tata urutan peraturan perundang-undangan dalam sistem hukum nasional di Indonesia.",
            tp: "Peserta didik dapat menguraikan hierarki peraturan perundang-undangan di Indonesia dan asas legalitas hukum."
        },

        // ==========================================
        // 🎨 SENI BUDAYA & PRAKARYA (PKWU) SMA
        // ==========================================
        "seni_x_color_wheel": {
            category: "phet_sains",
            name: "Seni Budaya X: Lingkaran Teori Warna & Nirmana (Color Wheel)",
            url: "https://phet.colorado.edu/sims/html/color-vision/latest/color-vision_all.html",
            desc: "<p>Eksplorasi rupa teori warna (Color Theory): warna primer (merah, kuning, biru), warna sekunder (oranye, hijau, ungu), warna tersier, warna komplementer berseberangan, serta pengaruh pencahayaan saturasi dan nilai (value) dalam komposisi karya nirmana visual.</p>",
            instructions: "1. Atur sumber cahaya warna primer merah dan hijau untuk melihat terbentuknya warna sekunder kuning.\n2. Kombinasikan warna merah dan biru untuk menghasilkan warna ungu (magenta).\n3. Pelajari konsep kontras komplementer untuk menarik perhatian fokus karya seni rupa.\n4. Tuliskan rancangan skema palet warna karya lukis/desain Anda pada lembar observasi.",
            cp: "Menganalisis konsep, unsur, prinsip, bahan, dan teknik dalam berkarya seni rupa dua dimensi.",
            tp: "Peserta didik dapat menerapkan prinsip harmoni teori warna komplementer dalam karya desain visual."
        },
        "pkwu_xii_bmc": {
            category: "custom_embed",
            name: "PKWU XII: Business Model Canvas (BMC) Produk Kreatif",
            url: "https://www.geogebra.org/classic#spreadsheet",
            desc: "<p>Perancangan model bisnis kewirausahaan produk kreatif menggunakan framework 9 blok Business Model Canvas (BMC): Customer Segments, Value Propositions, Channels, Customer Relationships, Revenue Streams, Key Activities, Key Resources, Key Partnerships, dan Cost Structure.</p>",
            instructions: "1. Buka lembar spreadsheet dan petakan 9 blok model bisnis untuk produk kreatif karya siswa.\n2. Tentukan proposisi nilai unik (Value Proposition) yang membedakan produk Anda dari kompetitor pasar.\n3. Uraikan segmen konsumen sasaran (Customer Segments) dan saluran distribusi penjualan (Channels).\n4. Hitung rincian struktur biaya (Cost Structure) dan potensi arus pendapatan (Revenue Streams).",
            cp: "Merancang perencanaan usaha produk rekayasa/kerajinan inovatif berbasis potensi sumber daya lokal.",
            tp: "Peserta didik mampu menyusun 9 elemen Business Model Canvas (BMC) untuk produk usaha kreatif secara sistematis."
        },

        // ==========================================
        // PRESET ALIASES (Compatibility dengan preset lama)
        // ==========================================
        "phet_sirkuit_dc": {
            category: "phet_sains",
            name: "Fisika XII: Rangkaian Listrik DC (Circuit Construction Kit)",
            url: "https://phet.colorado.edu/sims/html/circuit-construction-kit-dc/latest/circuit-construction-kit-dc_all.html",
            desc: "<p>Simulasi laboratorium sirkuit listrik interaktif. Siswa dapat merangkai kabel, baterai, sakelar, dan lampu serta mengukur tegangan dan kuat arus listrik secara real-time.</p>",
            instructions: "1. Pasang baterai dan hubungkan ke lampu pijar menggunakan kabel konduktor.\n2. Pasang sakelar untuk membuka/menutup arus listrik.\n3. Ambil Voltmeter untuk mengukur tegangan baterai dan Amperemeter untuk membaca kuat arus.\n4. Ubah nilai resistansi lampu dan amati pengaruhnya terhadap terang nyala lampu."
        },
        "phet_gerak_parabola": {
            category: "phet_sains",
            name: "Fisika X: Gerak Parabola (Projectile Motion)",
            url: "https://phet.colorado.edu/sims/html/projectile-motion/latest/projectile-motion_all.html",
            desc: "<p>Eksperimen peluncuran meriam parabola dengan variasi sudut elevasi, kecepatan awal, massa benda, dan hambatan udara.</p>",
            instructions: "1. Tentukan sudut elevasi peluncuran (misal 30°, 45°, 60°).\n2. Tembakkan proyektil dan gunakan pengukur jarak untuk mencatat jarak jangkauan terjauh (X maks) dan ketinggian puncak (Y maks).\n3. Analisis sudut elevasi manakah yang menghasilkan jarak horizontal terjauh."
        },
        "phet_hukum_ohm": {
            category: "phet_sains",
            name: "Fisika XII: Hukum Ohm (V = I × R)",
            url: "https://phet.colorado.edu/sims/html/ohms-law/latest/ohms-law_all.html",
            desc: "<p>Laboratorium visualisasi hubungan proporsional antara Beda Potensial (V), Kuat Arus (I), dan Hambatan Listrik (R).</p>",
            instructions: "1. Geser slider Tegangan (V) dan perhatikan ukuran huruf kuat arus (I).\n2. Geser slider Hambatan (R) dan amati apa yang terjadi pada aliran arus listrik.\n3. Buktikan keabsahan rumus V = I × R berdasarkan data pengukuran."
        },
        "phet_atom": {
            category: "phet_sains",
            name: "Kimia X: Membangun Struktur Atom (Build an Atom)",
            url: "https://phet.colorado.edu/sims/html/build-an-atom/latest/build-an-atom_all.html",
            desc: "<p>Praktikum konstruksi partikel subatomik: proton, neutron, dan elektron untuk menghasilkan unsur, isotop, dan ion bermuatan.</p>",
            instructions: "1. Masukkan proton ke inti atom untuk melihat nama lambang unsur pada tabel periodik.\n2. Masukkan neutron untuk mengamati kestabilan inti dan nomor massa atom.\n3. Masukkan elektron pada kulit atom untuk mengamati perbedaan muatan netral, kation (+), dan anion (-)."
        },
        "phet_ph_scale": {
            category: "phet_sains",
            name: "Kimia XI: Uji Derajat Keasaman (pH Scale)",
            url: "https://phet.colorado.edu/sims/html/ph-scale/latest/ph-scale_all.html",
            desc: "<p>Pengujian pH larutan bahan kimia dan cairan kehidupan sehari-hari (kopi, darah, sabun, air aki, susu) dengan sensor probe pH digital.</p>",
            instructions: "1. Pilih sampel cairan yang akan diuji derajat keasamannya.\n2. Celupkan probe sensor pH ke dalam tabung larutan dan catat nilai skalanya.\n3. Tambahkan air keran untuk melihat pengaruh pengenceran terhadap pergeseran pH netral."
        },
        "phet_seleksi_alam": {
            category: "phet_sains",
            name: "Biologi X: Seleksi Alam & Mutasi Genetik",
            url: "https://phet.colorado.edu/sims/html/natural-selection/latest/natural-selection_all.html",
            desc: "<p>Eksplorasi adaptasi genetik populasi kelinci terhadap tekanan seleksi predator serigala, ketersediaan vegetasi makanan, dan iklim kutub vs padang rumput.</p>",
            instructions: "1. Berikan mutasi genetik warna bulu cokelat pada populasi kelinci putih.\n2. Masukkan predator serigala pada lingkungan khatulistiwa dan amati warna kelinci yang mampu bertahan hidup.\n3. Bandingkan hasilnya jika lingkungan diubah menjadi iklim salju kutub."
        },
        "geogebra_graphing": {
            category: "geogebra_math",
            name: "Matematika X: Plotting Grafik Fungsi (GeoGebra Graphing)",
            url: "https://www.geogebra.org/calculator",
            desc: "<p>Kalkulator grafik dinamis untuk memplot fungsi linier, fungsi kuadrat, eksponensial, logaritma, dan trigonometri.</p>",
            instructions: "1. Masukkan rumus fungsi kuadrat f(x) = x^2 - 4x + 3 pada input bar.\n2. Amati titik potong sumbu X, titik potong sumbu Y, dan titik puncak kurva parabola.\n3. Uji transformasi grafik dengan mengubah konstanta fungsi."
        },
        "geogebra_geometry": {
            category: "geogebra_math",
            name: "Matematika XI: Eksplorasi Geometri Dinamis & Pythagoras",
            url: "https://www.geogebra.org/geometry",
            desc: "<p>Kanvas konstruksi bangun datar, poligon, sudut, lingkaran dalam/luar, dan pembuktian visual teorema Pythagoras.</p>",
            instructions: "1. Gunakan alat Polygon untuk membentuk segitiga siku-siku ABC.\n2. Ukur panjang ketiga sisinya dengan alat Distance / Length.\n3. Buktikan hubungan a^2 + b^2 = c^2 dengan menggeser titik-titik sudut segitiga."
        },
        "geogebra_3d": {
            category: "geogebra_math",
            name: "Matematika XII: Geometri Ruang Dimensi 3 (GeoGebra 3D)",
            url: "https://www.geogebra.org/3d",
            desc: "<p>Manipulasi bangun ruang kubus, balok, limas, prisma, bola, dan irisan bidang ortogonal 3D.</p>",
            instructions: "1. Buat kubus berukuran rusuk 4 satuan pada ruang koordinat 3D.\n2. Buat bidang diagonal dan garis proyeksi tegak lurus.\n3. Putar perspektif ruang 3D secara bebas untuk melihat kedudukan titik terhadap garis dan bidang."
        },
        "python_dasar": {
            category: "coding_python",
            name: "Informatika X: Membaca Kode & Variabel Python Dasar",
            url: "",
            desc: "<p>Laboratorium coding Python interaktif dengan Skulpt in-browser execution dan terminal interaktif langsung di browser siswa.</p>",
            starter_code: "# Lab Python 3 - SASTI PATAS\n# Eksperimen variabel dan komputasi dasar\n\nnama_siswa = 'Ahmad Pratama'\nnilai_tugas = 85\nnilai_uts = 90\n\nrata_rata = (nilai_tugas + nilai_uts) / 2\n\nprint('=== LAPORAN HASIL BELAJAR ===')\nprint('Nama Siswa      :', nama_siswa)\nprint('Nilai Tugas     :', nilai_tugas)\nprint('Nilai UTS       :', nilai_uts)\nprint('Nilai Rata-rata :', rata_rata)\n",
            instructions: "1. Pelajari susunan kode Python pada editor.\n2. Klik tombol hijau 'Jalankan Kode (Run)' untuk melihat hasil komputasi pada terminal.\n3. Modifikasi nilai variabel nilai_tugas dan nilai_uts, lalu jalankan kembali untuk melihat pembaruan hasilnya!"
        },
        "python_percabangan": {
            category: "coding_python",
            name: "Informatika X: Logika Percabangan (if-elif-else)",
            url: "",
            desc: "<p>Eksperimen pengambilan keputusan dengan logika percabangan kondisional pada bahasa pemrograman Python.</p>",
            starter_code: "# Lab Percabangan Python 3\nskor = 78\n\nif skor >= 90:\n    predikat = 'A (Sangat Memuaskan)'\nelif skor >= 75:\n    predikat = 'B (Baik & Tuntas)'\nelif skor >= 60:\n    predikat = 'C (Cukup)'\nelse:\n    predikat = 'D (Perlu Remedial)'\n\nprint('Evaluasi Capaian Siswa:')\nprint('Skor Ujian :', skor)\nprint('Predikat   :', predikat)\n",
            instructions: "1. Perhatikan evaluasi ekspresi kondisi percabangan `if - elif - else`.\n2. Uji berbagai kemungkinan skor (misal 92, 78, 64, 45) dan amati perubahan predikatnya.\n3. Tambahkan kondisi khusus jika skor bernilai tepat 100!"
        },
        "python_loop": {
            category: "coding_python",
            name: "Informatika XI: Perulangan & Deret Iterasi (for loop)",
            url: "",
            desc: "<p>Eksplorasi iterasi otomatis dengan perulangan for loop dan perhitungan deret kuadrat.</p>",
            starter_code: "# Lab Perulangan & Iterasi Python\nprint('Tabel Kuadrat Bilangan Asli (1 s.d 5):')\nprint('-------------------------------------')\n\nfor i in range(1, 6):\n    kuadrat = i * i\n    print(f'Angka {i} kuadrat adalah -> {kuadrat}')\n\nprint('-------------------------------------')\nprint('Perulangan selesai.')\n",
            instructions: "1. Jalankan kode di atas dan perhatikan pola iterasi fungsi `range(1, 6)`.\n2. Ubah batas atas `range(1, 6)` menjadi `range(1, 11)` untuk menampilkan 10 bilangan pertama.\n3. Tuliskan kesimpulan cara kerja perulangan `for` pada lembar respon Anda."
        }
    };

    function pilihFormatPembelajaran(tipe) {
        document.getElementById('studio_tipe_materi').value = tipe;

        ['dokumen', 'interaktif', 'lab'].forEach(t => {
            const btn = document.getElementById('btn-format-' + t);
            if (btn) {
                if (t === tipe) {
                    btn.classList.add('active');
                } else {
                    btn.classList.remove('active');
                }
            }

            const sec = document.getElementById('section-studio-' + t);
            if (sec) {
                if (t === tipe) {
                    sec.classList.remove('d-none');
                } else {
                    sec.classList.add('d-none');
                }
            }
        });

        if (tipe === 'lab') {
            handleJenisLabChangeStudio();
        }
    }

    function handleJenisLabChangeStudio() {
        const jlab = document.getElementById('studio_jenis_lab').value;
        const urlWrapper = document.getElementById('studio_lab_url_wrapper');
        const pyWrapper = document.getElementById('studio_python_wrapper');

        if (jlab === 'coding_python') {
            if (pyWrapper) pyWrapper.classList.remove('d-none');
            if (urlWrapper) urlWrapper.classList.add('d-none');
        } else {
            if (pyWrapper) pyWrapper.classList.add('d-none');
            if (urlWrapper) urlWrapper.classList.remove('d-none');
        }
    }

    function applyLabPresetStudio(key) {
        if (!key || !STUDIO_PRESETS[key]) return;
        const p = STUDIO_PRESETS[key];

        const judulInput = document.getElementById('studio_judul');
        if (judulInput && (!judulInput.value || confirm('Terapkan judul dari preset ini?'))) {
            judulInput.value = p.name;
        }

        const kdInput = document.getElementById('studio_kd');
        if (kdInput && p.cp && !kdInput.value) {
            kdInput.value = p.cp;
        }

        const tpInput = document.getElementById('studio_tp');
        if (tpInput && p.tp && !tpInput.value) {
            tpInput.value = p.tp;
        }

        const jlabSelect = document.getElementById('studio_jenis_lab');
        if (jlabSelect) {
            jlabSelect.value = p.category;
            handleJenisLabChangeStudio();
        }

        const urlInput = document.getElementById('studio_lab_url');
        if (urlInput) {
            urlInput.value = p.url || '';
        }

        const instruksiInput = document.getElementById('studio_lab_instruksi');
        if (instruksiInput) {
            instruksiInput.value = p.instructions || '';
        }

        if (p.category === 'coding_python' && p.starter_code) {
            const pyInput = document.getElementById('studio_python_starter');
            if (pyInput) {
                pyInput.value = p.starter_code;
            }
        }

        if (editorStudio) {
            editorStudio.setData(p.desc || '');
        }
    }

    function testSimulatorUrlStudio() {
        const url = document.getElementById('studio_lab_url').value;
        if (!url) {
            alert('Silakan isi URL Simulator terlebih dahulu.');
            return;
        }
        window.open(url, '_blank');
    }

    // Dynamic Step Builder for Guided Learning
    let studioStepCounter = 0;

    function tambahStepRowStudio(data = null) {
        studioStepCounter++;
        const num = studioStepCounter;
        const container = document.getElementById('studio_steps_container');
        if (!container) return;

        const titleVal = data ? (data.title || '') : `Langkah ${num}: Konsep Materi`;
        const contentVal = data ? (data.content || '') : '';
        const hasQuiz = data ? (data.has_quiz || false) : false;
        const qVal = data && data.quiz ? (data.quiz.question || '') : '';
        const optA = data && data.quiz && data.quiz.options ? (data.quiz.options[0] || '') : '';
        const optB = data && data.quiz && data.quiz.options ? (data.quiz.options[1] || '') : '';
        const optC = data && data.quiz && data.quiz.options ? (data.quiz.options[2] || '') : '';
        const optD = data && data.quiz && data.quiz.options ? (data.quiz.options[3] || '') : '';
        const correctIdx = data && data.quiz ? (data.quiz.correct_index || 0) : 0;
        const explVal = data && data.quiz ? (data.quiz.explanation || '') : '';

        const card = document.createElement('div');
        card.className = 'step-card p-4 shadow-sm';
        card.id = `studio_step_row_${num}`;
        card.innerHTML = `
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="d-flex align-items-center gap-2 flex-grow-1 me-3">
                    <span class="step-num-badge studio-step-badge">${num}</span>
                    <input type="text" class="form-control form-control-premium fw-bold studio-step-title" value="${htmlspecialchars(titleVal)}" placeholder="Judul Tahap...">
                </div>
                <button type="button" class="btn btn-outline-danger btn-sm rounded-circle p-2" onclick="hapusStepRowStudio(this)" title="Hapus Tahap">
                    <i class="bi bi-trash3"></i>
                </button>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold text-muted text-uppercase">Isi / Penjelasan Tahap Pembelajaran</label>
                <textarea class="form-control form-control-premium studio-step-content" rows="4" placeholder="Tuliskan penjelasan materi, uraian konsep, atau studi kasus nyata untuk langkah ini...">${htmlspecialchars(contentVal)}</textarea>
            </div>
            <div class="p-3 bg-light rounded-4 border">
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input studio-quiz-toggle" type="checkbox" id="toggle_quiz_studio_${num}" ${hasQuiz ? 'checked' : ''} onchange="toggleQuizRowStudio(this, ${num})">
                    <label class="form-check-label fw-bold text-dark small" for="toggle_quiz_studio_${num}">
                        <i class="bi bi-patch-question-fill me-1 text-primary"></i> Sertakan Kuis Pemahaman Nalar pada Langkah Ini
                    </label>
                </div>
                <div class="quiz-details-box ${hasQuiz ? '' : 'd-none'}" id="quiz_box_studio_${num}">
                    <div class="mb-2">
                        <input type="text" class="form-control form-control-premium studio-quiz-q" value="${htmlspecialchars(qVal)}" placeholder="Pertanyaan kuis pemahaman konsep...">
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-md-6">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white fw-bold">A</span>
                                <input type="text" class="form-control studio-quiz-a" value="${htmlspecialchars(optA)}" placeholder="Pilihan A">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white fw-bold">B</span>
                                <input type="text" class="form-control studio-quiz-b" value="${htmlspecialchars(optB)}" placeholder="Pilihan B">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white fw-bold">C</span>
                                <input type="text" class="form-control studio-quiz-c" value="${htmlspecialchars(optC)}" placeholder="Pilihan C">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white fw-bold">D</span>
                                <input type="text" class="form-control studio-quiz-d" value="${htmlspecialchars(optD)}" placeholder="Pilihan D">
                            </div>
                        </div>
                    </div>
                    <div class="row g-2">
                        <div class="col-md-4">
                            <label class="small text-muted fw-bold">Kunci Jawaban Benar:</label>
                            <select class="form-select form-select-sm studio-quiz-correct">
                                <option value="0" ${correctIdx == 0 ? 'selected' : ''}>Pilihan A</option>
                                <option value="1" ${correctIdx == 1 ? 'selected' : ''}>Pilihan B</option>
                                <option value="2" ${correctIdx == 2 ? 'selected' : ''}>Pilihan C</option>
                                <option value="3" ${correctIdx == 3 ? 'selected' : ''}>Pilihan D</option>
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label class="small text-muted fw-bold">Penjelasan / Umpan Balik Kunci:</label>
                            <input type="text" class="form-control form-control-sm studio-quiz-expl" value="${htmlspecialchars(explVal)}" placeholder="Penjelasan mengapa pilihan tersebut benar...">
                        </div>
                    </div>
                </div>
            </div>
        `;
        container.appendChild(card);
    }

    function toggleQuizRowStudio(checkbox, num) {
        const box = document.getElementById(`quiz_box_studio_${num}`);
        if (box) {
            if (checkbox.checked) {
                box.classList.remove('d-none');
            } else {
                box.classList.add('d-none');
            }
        }
    }

    function hapusStepRowStudio(btn) {
        const card = btn.closest('.step-card');
        if (card) {
            card.remove();
            renumberStepBadgesStudio();
        }
    }

    function renumberStepBadgesStudio() {
        const badges = document.querySelectorAll('.studio-step-badge');
        badges.forEach((b, idx) => {
            b.textContent = idx + 1;
        });
    }

    function loadContohModulStudio() {
        const container = document.getElementById('studio_steps_container');
        if (!container) return;
        container.innerHTML = '';
        studioStepCounter = 0;

        const contohSteps = [
            {
                title: "Langkah 1: Konsep & Teori Dasar",
                content: "Di langkah pertama ini, pelajari definisi utama dan latar belakang materi. Pahami hubungan antar variabel atau unsur-unsur pembentuk konsep.",
                has_quiz: true,
                quiz: {
                    question: "Berdasarkan prinsip dasar yang telah dipelajari, manakah pernyataan berikut yang paling tepat?",
                    options: [
                        "Pernyataan hipotesis yang konsisten dengan hukum alam",
                        "Pernyataan yang menolak bukti empiris",
                        "Hanya asumsi teoritis tanpa validasi",
                        "Pernyataan yang bersifat spekulatif"
                    ],
                    correct_index: 0,
                    explanation: "Pilihan A tepat karena konsep ilmiah senantiasa konsisten dengan bukti empiris dan hukum alam."
                }
            },
            {
                title: "Langkah 2: Studi Kasus Nyata dalam Kehidupan",
                content: "Setelah memahami teori dasar, amati contoh penerapan langsung di dunia nyata atau eksperimen laboratorium sederhana untuk memperdalam konteks.",
                has_quiz: false
            },
            {
                title: "Langkah 3: Latihan Cek Nalar & Kesimpulan",
                content: "Tantang pemikiran kritis Anda dengan menganalisis situasi baru berikut ini sebelum menyimpulkan keseluruhan pelajaran.",
                has_quiz: true,
                quiz: {
                    question: "Jika salah satu faktor pendukung mengalami kenaikan 50%, bagaimana dampaknya terhadap output akhir?",
                    options: [
                        "Output akan menurun secara drastis",
                        "Output akan ikut meningkat sebanding",
                        "Output sama sekali tidak terpengaruh",
                        "Output menjadi acak dan tidak terbaca"
                    ],
                    correct_index: 1,
                    explanation: "Hubungan berbanding lurus menyebabkan output meningkat sebanding dengan kenaikan faktor input."
                }
            }
        ];

        contohSteps.forEach(s => tambahStepRowStudio(s));
        const deskripsiInput = document.getElementById('studio_deskripsi_interaktif');
        if (deskripsiInput && !deskripsiInput.value) {
            deskripsiInput.value = "Modul terstruktur bertahap untuk membimbing siswa menguasai kompetensi materi ini secara mandiri dan komprehensif.";
        }
    }

    function htmlspecialchars(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');
    }

    function handleFormSubmitStudio() {
        const tipe = document.getElementById('studio_tipe_materi').value;
        const hiddenJson = document.getElementById('studio_konten_interaktif');

        if (tipe === 'interaktif') {
            const container = document.getElementById('studio_steps_container');
            const stepCards = container ? container.querySelectorAll('.step-card') : [];
            const steps = [];

            stepCards.forEach((card, idx) => {
                const title = card.querySelector('.studio-step-title')?.value.trim() || `Langkah ${idx + 1}`;
                const content = card.querySelector('.studio-step-content')?.value.trim() || '';
                const hasQuiz = card.querySelector('.studio-quiz-toggle')?.checked || false;

                let quizData = null;
                if (hasQuiz) {
                    quizData = {
                        question: card.querySelector('.studio-quiz-q')?.value.trim() || '',
                        options: [
                            card.querySelector('.studio-quiz-a')?.value.trim() || '',
                            card.querySelector('.studio-quiz-b')?.value.trim() || '',
                            card.querySelector('.studio-quiz-c')?.value.trim() || '',
                            card.querySelector('.studio-quiz-d')?.value.trim() || ''
                        ],
                        correct_index: parseInt(card.querySelector('.studio-quiz-correct')?.value || 0),
                        explanation: card.querySelector('.studio-quiz-expl')?.value.trim() || ''
                    };
                }

                steps.push({
                    step_num: idx + 1,
                    title: title,
                    content: content,
                    has_quiz: hasQuiz,
                    quiz: quizData
                });
            });

            const intro = document.getElementById('studio_deskripsi_interaktif')?.value.trim() || '';
            const payload = {
                mode: 'guided_module',
                intro: intro,
                steps: steps
            };
            hiddenJson.value = JSON.stringify(payload);

            if (editorStudio) {
                editorStudio.setData(intro);
            }

        } else if (tipe === 'lab') {
            const jlab = document.getElementById('studio_jenis_lab').value;
            const url = document.getElementById('studio_lab_url').value;
            const instruksi = document.getElementById('studio_lab_instruksi')?.value.trim() || '';
            const starterCode = document.getElementById('studio_python_starter')?.value || '';

            const payload = {
                mode: 'virtual_lab',
                jenis_lab: jlab,
                lab_url: url,
                instruksi: instruksi,
                starter_code: starterCode
            };
            hiddenJson.value = JSON.stringify(payload);

            if (editorStudio) {
                editorStudio.setData(`<p>${instruksi}</p>`);
            }
        } else {
            hiddenJson.value = '';
        }

        return true;
    }

    // Initialize initial steps if edit mode
    document.addEventListener('DOMContentLoaded', function () {
        const initialTipe = "<?= $curr_tipe ?>";
        pilihFormatPembelajaran(initialTipe);

        <?php if ($curr_tipe === 'interaktif' && !empty($curr_konten['steps'])): ?>
            const initialSteps = <?= json_encode($curr_konten['steps']) ?>;
            if (Array.isArray(initialSteps) && initialSteps.length > 0) {
                initialSteps.forEach(s => tambahStepRowStudio(s));
            } else {
                loadContohModulStudio();
            }
        <?php else: ?>
            // Default 1 step if adding new interactive
            if (studioStepCounter === 0) {
                tambahStepRowStudio({
                    title: "Langkah 1: Konsep & Teori Dasar",
                    content: "",
                    has_quiz: false
                });
            }
        <?php endif; ?>
    });
</script>

